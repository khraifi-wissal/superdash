<?php

declare(strict_types=1);

namespace SuperDash\Auth;

/**
 * CsrfService — synchronizer token pattern.
 *
 * Token is stored in the session and sent to the client inside
 * a hidden form field or a meta tag (for JS-driven requests via X-CSRF-Token header).
 */
class CsrfService
{
    private const SESSION_KEY = '_csrf_token';
    private int $length;

    public function __construct()
    {
        $this->length = (int)(require dirname(__DIR__, 2) . '/config/auth.php')['csrf_token_length'];
    }

    /**
     * Return the current CSRF token, generating one if missing.
     */
    public function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes($this->length));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Verify a token supplied by the request.
     */
    public function verify(string $suppliedToken): bool
    {
        $stored = $_SESSION[self::SESSION_KEY] ?? '';
        return hash_equals($stored, $suppliedToken);
    }

    /**
     * Regenerate the CSRF token (call after successful form submissions).
     */
    public function regenerate(): void
    {
        $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes($this->length));
    }

    /**
     * Render a hidden HTML input field for use inside forms.
     */
    public function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($this->token()) . '">';
    }
}
