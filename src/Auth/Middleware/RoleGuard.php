<?php

declare(strict_types=1);

namespace SuperDash\Auth\Middleware;

use SuperDash\Common\Http\Request;
use SuperDash\Common\Http\Response;

/**
 * RoleGuard — requires the authenticated user to have a specific role.
 * Must be used after AuthGuard.
 */
class RoleGuard
{
    public function __construct(private readonly string|array $roles) {}

    public function handle(Request $request, callable $next): void
    {
        $required   = (array)$this->roles;
        $userRoles  = $_SESSION['roles'] ?? [];

        $hasAccess = !empty(array_intersect($required, $userRoles));

        if (!$hasAccess) {
            Response::abort(403, 'Accès non autorisé.');
        }

        $next();
    }
}
