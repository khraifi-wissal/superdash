<?php

declare(strict_types=1);

namespace SuperDash\Auth;

use SuperDash\Common\Security\Sanitizer;

/**
 * AuthService — orchestrates login, registration, password operations.
 * Controllers call services; services call repositories.
 */
class AuthService
{
    private AuthRepository  $repo;
    private PasswordService $passwords;
    private TokenService    $tokens;
    private RateLimiter     $limiter;

    public function __construct()
    {
        $this->repo      = new AuthRepository();
        $this->passwords = new PasswordService();
        $this->tokens    = new TokenService();
        $this->limiter   = new RateLimiter();
    }

    // ─── Login ────────────────────────────────────────────────────────────

    /**
     * Attempt login. Returns user data array or throws on failure.
     * @throws \RuntimeException with user-friendly message
     */
    public function attempt(string $email, string $password, string $ip, ?string $ua): array
    {
        if ($this->limiter->isLocked($ip)) {
            $wait = ceil($this->limiter->retryAfterSeconds($ip) / 60);
            throw new \RuntimeException("Trop de tentatives. Réessayez dans {$wait} min.");
        }

        $email = Sanitizer::email($email);
        $user  = $this->repo->findByEmail($email);

        if (!$user || !$this->passwords->verify($password, $user['password_hash'])) {
            $this->limiter->increment($ip);
            $remaining = $this->limiter->remainingAttempts($ip);
            throw new \RuntimeException(
                "Email ou mot de passe incorrect. {$remaining} tentative(s) restante(s)."
            );
        }

        // Rehash if algorithm upgraded
        if ($this->passwords->needsRehash($user['password_hash'])) {
            $this->repo->updatePasswordHash($user['id'], $this->passwords->hash($password));
        }

        $this->limiter->reset($ip);

        $roles = $this->repo->getUserRoles($user['id']);
        
        // Set session
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user']    = [
            'id'         => $user['id'],
            'email'      => $user['email'],
            'first_name' => $user['first_name'],
            'last_name'  => $user['last_name'],
            'username'   => $user['username'] ?? null,
            'avatar_url' => $user['avatar_url'],
            'roles'      => $roles,
            'role'       => $roles[0] ?? 'learner', // Primary role
        ];
        $_SESSION['roles']   = $roles;
        $_SESSION['logged_at'] = time();

        // Issue refresh token cookie
        $this->tokens->issueRefreshToken($user['id'], $ip, $ua);

        return $_SESSION['user'];
    }

    // ─── Register ─────────────────────────────────────────────────────────

    /**
     * Create a new user with a given role. Returns the new user ID.
     * @throws \RuntimeException
     */
    public function register(array $data, string $role): string
    {
        $email = Sanitizer::email($data['email']);

        if ($this->repo->emailExists($email)) {
            throw new \RuntimeException('Cette adresse email est déjà utilisée.');
        }

        $userId = $this->repo->createUser([
            'email'         => $email,
            'password_hash' => $this->passwords->hash($data['password']),
            'first_name'    => Sanitizer::clean($data['first_name'] ?? ''),
            'last_name'     => Sanitizer::clean($data['last_name']  ?? ''),
            'username'      => Sanitizer::clean($data['username']   ?? null),
        ]);

        $this->repo->assignRole($userId, $role);

        // Role-specific profile data
        if ($role === 'instructor') {
            $this->repo->createMentorProfile($userId, [
                'specialty'        => $data['specialty']        ?? null,
                'experience_years' => $data['experience_years'] ?? null,
                'bio'              => $data['bio']              ?? null,
                'teaching_style'   => $data['teaching_style']   ?? null,
                'plan_type'        => $data['plan_type']        ?? 'free',
            ], $data['categories'] ?? []);
        } elseif ($role === 'learner') {
            $this->repo->createLearnerProfile($userId, [
                'main_goal'           => $data['main_goal']           ?? null,
                'current_level'       => $data['current_level']       ?? null,
                'weekly_availability' => $data['weekly_availability'] ?? null,
            ], $data['interests'] ?? []);
        }

        // Queue email verification (scaffold — implement mailer in Phase 2)
        $cfg  = require dirname(__DIR__, 2) . '/config/auth.php';
        $hash = hash('sha256', bin2hex(random_bytes(32)));
        $this->repo->saveEmailVerificationToken($userId, $hash, $cfg['email_verify_ttl']);

        return $userId;
    }

    // ─── Logout ───────────────────────────────────────────────────────────

    public function logout(string $rawRefreshToken): void
    {
        $this->tokens->revokeCurrentToken($rawRefreshToken);
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public function logoutAll(string $userId): void
    {
        $this->tokens->revokeAllTokens($userId);
        $_SESSION = [];
        session_destroy();
    }

    // ─── Password reset scaffold ──────────────────────────────────────────

    public function initiatePasswordReset(string $email): void
    {
        $email = Sanitizer::email($email);
        $user  = $this->repo->findByEmail($email);
        if (!$user) return; // Silent — don't reveal if email exists

        $cfg   = require dirname(__DIR__, 2) . '/config/auth.php';
        $raw   = bin2hex(random_bytes(32));
        $hash  = hash('sha256', $raw);
        $this->repo->savePasswordResetToken($email, $hash, $cfg['password_reset_ttl']);

        // TODO Phase 2: Mail::send($email, 'reset', ['token' => $raw]);
    }

    public function resetPassword(string $rawToken, string $newPassword): bool
    {
        $hash = hash('sha256', $rawToken);
        $row  = $this->repo->findValidPasswordReset($hash);
        if (!$row) return false;

        $user = $this->repo->findByEmail($row['email']);
        if (!$user) return false;

        $this->repo->updatePasswordHash($user['id'], $this->passwords->hash($newPassword));
        $this->repo->markPasswordResetUsed($hash);
        // Revoke all refresh tokens for security
        $this->tokens->revokeAllTokens($user['id']);
        return true;
    }
}
