<?php

declare(strict_types=1);

namespace SuperDash\Auth;

use SuperDash\Common\Database\DB;

/**
 * Manages refresh token lifecycle:
 * - Issue (store hashed token in DB, set HttpOnly cookie)
 * - Rotate (revoke old, issue new on valid use)
 * - Revoke (current or all devices)
 */
class TokenService
{
    private int $ttlDays;
    private bool $secureCookie;

    public function __construct()
    {
        $this->ttlDays      = (int)($_ENV['REFRESH_TOKEN_TTL_DAYS'] ?? 30);
        $this->secureCookie = ($_ENV['SESSION_SECURE_COOKIE'] ?? 'false') === 'true';
    }

    // ─── Issue ────────────────────────────────────────────────────────────

    public function issueRefreshToken(string $userId, string $ip, ?string $userAgent): string
    {
        $raw        = bin2hex(random_bytes(64));   // 128-char hex token
        $hash       = hash('sha256', $raw);
        $expiresAt  = (new \DateTime())->modify("+{$this->ttlDays} days")->format('Y-m-d H:i:s');
        $deviceHint = $this->buildDeviceHint($ip, $userAgent);

        DB::statement(
            'INSERT INTO refresh_tokens (user_id, token_hash, expires_at, device_hint)
             VALUES (:user_id, :token_hash, :expires_at, :device_hint)',
            [
                ':user_id'     => $userId,
                ':token_hash'  => $hash,
                ':expires_at'  => $expiresAt,
                ':device_hint' => $deviceHint,
            ]
        );

        $this->setRefreshCookie($raw);
        return $raw;
    }

    // ─── Rotate (use + new) ───────────────────────────────────────────────

    /**
     * Validate the raw token from cookie, revoke it, issue a new one.
     * Returns the user row on success, null on failure.
     */
    public function rotateRefreshToken(string $rawToken, string $ip, ?string $userAgent): ?array
    {
        $hash = hash('sha256', $rawToken);

        $row = DB::selectOne(
            'SELECT rt.*, u.id as user_id, u.email, u.first_name, u.last_name, u.avatar_url
             FROM refresh_tokens rt
             JOIN users u ON u.id = rt.user_id
             WHERE rt.token_hash = :hash
               AND rt.revoked_at IS NULL
               AND rt.expires_at > NOW()',
            [':hash' => $hash]
        );

        if (!$row) {
            return null;
        }

        // Revoke the used token
        DB::statement(
            'UPDATE refresh_tokens SET revoked_at = NOW() WHERE token_hash = :hash',
            [':hash' => $hash]
        );

        // Issue a fresh token
        $this->issueRefreshToken($row['user_id'], $ip, $userAgent);

        return [
            'id'         => $row['user_id'],
            'email'      => $row['email'],
            'first_name' => $row['first_name'],
            'last_name'  => $row['last_name'],
            'avatar_url' => $row['avatar_url'],
        ];
    }

    // ─── Revoke ───────────────────────────────────────────────────────────

    public function revokeCurrentToken(string $rawToken): void
    {
        $hash = hash('sha256', $rawToken);
        DB::statement(
            'UPDATE refresh_tokens SET revoked_at = NOW() WHERE token_hash = :hash',
            [':hash' => $hash]
        );
        $this->clearRefreshCookie();
    }

    public function revokeAllTokens(string $userId): void
    {
        DB::statement(
            'UPDATE refresh_tokens SET revoked_at = NOW() WHERE user_id = :uid AND revoked_at IS NULL',
            [':uid' => $userId]
        );
        $this->clearRefreshCookie();
    }

    // ─── Cookie helpers ───────────────────────────────────────────────────

    private function setRefreshCookie(string $rawToken): void
    {
        setcookie('refresh_token', $rawToken, [
            'expires'  => time() + ($this->ttlDays * 86400),
            'path'     => '/',
            'domain'   => '',
            'secure'   => $this->secureCookie,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
    }

    public function clearRefreshCookie(): void
    {
        setcookie('refresh_token', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $this->secureCookie,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
    }

    // ─── User roles ───────────────────────────────────────────────────────

    public function getUserRoles(string $userId): array
    {
        $rows = DB::select(
            'SELECT r.name FROM roles r
             JOIN user_roles ur ON ur.role_id = r.id
             WHERE ur.user_id = :uid',
            [':uid' => $userId]
        );
        return array_column($rows, 'name');
    }

    // ─── Internals ────────────────────────────────────────────────────────

    private function buildDeviceHint(string $ip, ?string $userAgent): string
    {
        return substr(($userAgent ?? 'unknown') . ' | ' . $ip, 0, 255);
    }
}
