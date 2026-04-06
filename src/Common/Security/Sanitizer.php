<?php

declare(strict_types=1);

namespace SuperDash\Common\Security;

class Sanitizer
{
    /**
     * Escape output for HTML contexts (prevent XSS).
     */
    public static function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Strip tags and trim whitespace from input.
     */
    public static function clean(?string $value): string
    {
        return trim(strip_tags($value ?? ''));
    }

    /**
     * Sanitize an email address.
     */
    public static function email(?string $value): string
    {
        return strtolower(trim(filter_var($value ?? '', FILTER_SANITIZE_EMAIL)));
    }

    /**
     * Sanitize an integer.
     */
    public static function int(mixed $value, int $default = 0): int
    {
        $filtered = filter_var($value, FILTER_SANITIZE_NUMBER_INT);
        return $filtered !== false ? (int)$filtered : $default;
    }

    /**
     * Remove all non-alphanumeric characters (safe for slugs, tokens).
     */
    public static function slug(?string $value): string
    {
        return preg_replace('/[^a-zA-Z0-9\-_]/', '', $value ?? '');
    }
}
