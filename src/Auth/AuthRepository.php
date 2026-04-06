<?php

declare(strict_types=1);

namespace SuperDash\Auth;

use SuperDash\Common\Database\DB;

/**
 * AuthRepository — all DB queries related to users and auth tokens.
 * Zero raw interpolation — 100% prepared statements via DB wrapper.
 */
class AuthRepository
{
    public function findByEmail(string $email): ?array
    {
        return DB::selectOne(
            'SELECT * FROM users WHERE email = :email AND is_active = TRUE LIMIT 1',
            [':email' => $email]
        );
    }

    public function findById(string $id): ?array
    {
        return DB::selectOne(
            'SELECT * FROM users WHERE id = :id AND is_active = TRUE LIMIT 1',
            [':id' => $id]
        );
    }

    public function createUser(array $data): string
    {
        return DB::insert(
            'INSERT INTO users (email, password_hash, first_name, last_name, username)
             VALUES (:email, :password_hash, :first_name, :last_name, :username)
             RETURNING id',
            [
                ':email'         => $data['email'],
                ':password_hash' => $data['password_hash'],
                ':first_name'    => $data['first_name'] ?? null,
                ':last_name'     => $data['last_name']  ?? null,
                ':username'      => $data['username']   ?? null,
            ]
        );
    }

    public function createMentorProfile(string $userId, array $profile, array $categories): void
    {
        DB::insert(
            'INSERT INTO mentor_profiles (user_id, specialty, experience_years, bio, teaching_style, plan_type)
             VALUES (:uid, :spec, :exp, :bio, :style, :plan)',
            [
                ':uid'   => $userId,
                ':spec'  => $profile['specialty'] ?? null,
                ':exp'   => $profile['experience_years'] ?? null,
                ':bio'   => $profile['bio'] ?? null,
                ':style' => $profile['teaching_style'] ?? null,
                ':plan'  => $profile['plan_type'] ?? 'free',
            ]
        );

        foreach ($categories as $cat) {
            DB::statement(
                'INSERT INTO mentor_categories (user_id, category_name) VALUES (:uid, :cat) ON CONFLICT DO NOTHING',
                [':uid' => $userId, ':cat' => $cat]
            );
        }
    }

    public function createLearnerProfile(string $userId, array $profile, array $interests): void
    {
        DB::insert(
            'INSERT INTO learner_profiles (user_id, main_goal, current_level, weekly_availability)
             VALUES (:uid, :goal, :lvl, :avail)',
            [
                ':uid'   => $userId,
                ':goal'  => $profile['main_goal'] ?? null,
                ':lvl'   => $profile['current_level'] ?? null,
                ':avail' => $profile['weekly_availability'] ?? null,
            ]
        );

        foreach ($interests as $interest) {
            DB::statement(
                'INSERT INTO learner_interests (user_id, interest_name) VALUES (:uid, :interest) ON CONFLICT DO NOTHING',
                [':uid' => $userId, ':interest' => $interest]
            );
        }
    }

    public function assignRole(string $userId, string $roleName): void
    {
        $role = DB::selectOne(
            'SELECT id FROM roles WHERE name = :name LIMIT 1',
            [':name' => $roleName]
        );
        if (!$role) {
            return;
        }
        DB::statement(
            'INSERT INTO user_roles (user_id, role_id)
             VALUES (:uid, :rid)
             ON CONFLICT DO NOTHING',
            [':uid' => $userId, ':rid' => $role['id']]
        );
    }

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

    public function emailExists(string $email): bool
    {
        $row = DB::selectOne(
            'SELECT 1 FROM users WHERE email = :email LIMIT 1',
            [':email' => $email]
        );
        return $row !== null;
    }

    public function updatePasswordHash(string $userId, string $hash): void
    {
        DB::statement(
            'UPDATE users SET password_hash = :hash, updated_at = NOW() WHERE id = :id',
            [':hash' => $hash, ':id' => $userId]
        );
    }

    // ─── Password reset ───────────────────────────────────────────────────

    public function savePasswordResetToken(string $email, string $tokenHash, int $ttlHours): void
    {
        // Invalidate any existing unused tokens for this email
        DB::statement(
            'UPDATE password_reset_tokens SET used_at = NOW()
             WHERE email = :email AND used_at IS NULL',
            [':email' => $email]
        );

        $expiresAt = (new \DateTime())->modify("+{$ttlHours} hours")->format('Y-m-d H:i:s');
        DB::statement(
            'INSERT INTO password_reset_tokens (email, token_hash, expires_at)
             VALUES (:email, :token_hash, :expires_at)',
            [':email' => $email, ':token_hash' => $tokenHash, ':expires_at' => $expiresAt]
        );
    }

    public function findValidPasswordReset(string $tokenHash): ?array
    {
        return DB::selectOne(
            'SELECT * FROM password_reset_tokens
             WHERE token_hash = :hash AND used_at IS NULL AND expires_at > NOW() LIMIT 1',
            [':hash' => $tokenHash]
        );
    }

    public function markPasswordResetUsed(string $tokenHash): void
    {
        DB::statement(
            'UPDATE password_reset_tokens SET used_at = NOW() WHERE token_hash = :hash',
            [':hash' => $tokenHash]
        );
    }

    // ─── Email verification ───────────────────────────────────────────────

    public function saveEmailVerificationToken(string $userId, string $tokenHash, int $ttlHours): void
    {
        $expiresAt = (new \DateTime())->modify("+{$ttlHours} hours")->format('Y-m-d H:i:s');
        DB::statement(
            'INSERT INTO email_verifications (user_id, token_hash, expires_at)
             VALUES (:uid, :token_hash, :expires_at)',
            [':uid' => $userId, ':token_hash' => $tokenHash, ':expires_at' => $expiresAt]
        );
    }

    public function verifyEmail(string $tokenHash): bool
    {
        $row = DB::selectOne(
            'SELECT * FROM email_verifications
             WHERE token_hash = :hash AND verified_at IS NULL AND expires_at > NOW() LIMIT 1',
            [':hash' => $tokenHash]
        );
        if (!$row) return false;

        DB::statement(
            'UPDATE email_verifications SET verified_at = NOW() WHERE token_hash = :hash',
            [':hash' => $tokenHash]
        );
        DB::statement(
            'UPDATE users SET email_verified_at = NOW() WHERE id = :uid',
            [':uid' => $row['user_id']]
        );
        return true;
    }
}
