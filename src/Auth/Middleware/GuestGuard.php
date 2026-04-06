<?php

declare(strict_types=1);

namespace SuperDash\Auth\Middleware;

use SuperDash\Common\Http\Request;
use SuperDash\Common\Http\Response;

/**
 * GuestGuard — redirects already-authenticated users away from guest-only pages.
 */
class GuestGuard
{
    public function handle(Request $request, callable $next): void
    {
        if (isset($_SESSION['user_id'])) {
            $roles = $_SESSION['roles'] ?? [];
            if (in_array('instructor', $roles, true)) {
                Response::redirect('/instructor/dashboard');
            } elseif (in_array('learner', $roles, true)) {
                Response::redirect('/learner/dashboard');
            } elseif (in_array('admin', $roles, true)) {
                Response::redirect('/admin/dashboard');
            } else {
                Response::redirect('/');
            }
        }

        $next();
    }
}
