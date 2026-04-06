<?php

declare(strict_types=1);

namespace SuperDash\Auth;

/**
 * RateLimiter — brute-force protection using PHP sessions.
 * For production with multiple servers, swap storage to Redis or PostgreSQL.
 */
class RateLimiter
{
    private int $maxAttempts;
    private int $lockoutSeconds;

    public function __construct()
    {
        $cfg = require dirname(__DIR__, 2) . '/config/auth.php';
        $this->maxAttempts    = $cfg['login_max_attempts']    ?? 5;
        $this->lockoutSeconds = ($cfg['login_lockout_minutes'] ?? 15) * 60;
    }

    /**
     * Check if this IP is currently locked out.
     */
    public function isLocked(string $ip): bool
    {
        $key = $this->key($ip);
        if (!isset($_SESSION[$key])) {
            return false;
        }
        $data = $_SESSION[$key];

        if ($data['attempts'] >= $this->maxAttempts) {
            if ((time() - $data['last_attempt']) < $this->lockoutSeconds) {
                return true;
            }
            // Lock expired — reset
            $this->reset($ip);
        }
        return false;
    }

    /**
     * Record a failed login attempt.
     */
    public function increment(string $ip): void
    {
        $key = $this->key($ip);
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['attempts' => 0, 'last_attempt' => time()];
        }
        $_SESSION[$key]['attempts']++;
        $_SESSION[$key]['last_attempt'] = time();
    }

    /**
     * Clear failed attempts after a successful login.
     */
    public function reset(string $ip): void
    {
        unset($_SESSION[$this->key($ip)]);
    }

    public function remainingAttempts(string $ip): int
    {
        $data = $_SESSION[$this->key($ip)] ?? ['attempts' => 0];
        return max(0, $this->maxAttempts - $data['attempts']);
    }

    public function retryAfterSeconds(string $ip): int
    {
        $data = $_SESSION[$this->key($ip)] ?? ['last_attempt' => 0];
        return max(0, $this->lockoutSeconds - (time() - $data['last_attempt']));
    }

    private function key(string $ip): string
    {
        return '_rl_' . hash('sha256', $ip);
    }
}
