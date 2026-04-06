<?php

declare(strict_types=1);

namespace SuperDash\Auth;

/**
 * PasswordService — Argon2ID hashing and verification.
 */
class PasswordService
{
    private string|int $algo;
    private array      $options;

    public function __construct()
    {
        $cfg           = require dirname(__DIR__, 2) . '/config/auth.php';
        $this->algo    = $cfg['password_algo']    ?? PASSWORD_ARGON2ID;
        $this->options = $cfg['password_options'] ?? [];
    }

    public function hash(string $plaintext): string
    {
        return password_hash($plaintext, $this->algo, $this->options);
    }

    public function verify(string $plaintext, string $hash): bool
    {
        return password_verify($plaintext, $hash);
    }

    /**
     * Returns true if the stored hash needs to be upgraded
     * (algorithm or option change).
     */
    public function needsRehash(string $hash): bool
    {
        return password_needs_rehash($hash, $this->algo, $this->options);
    }
}
