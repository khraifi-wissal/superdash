<?php

declare(strict_types=1);

namespace SuperDash\Auth\Middleware;

use SuperDash\Common\Http\Request;
use SuperDash\Auth\TokenService;

/**
 * AuthGuard — requires an authenticated session.
 * If session expired, attempts refresh via HttpOnly cookie.
 */
class AuthGuard
{
    public function handle(Request $request, callable $next): void
    {
        // Already authenticated via session
        if (isset($_SESSION['user_id'])) {
            $next();
            return;
        }

        // Attempt refresh via cookie
        $rawToken = $request->cookie('refresh_token');
        if ($rawToken) {
            $tokenService = new TokenService();
            $user = $tokenService->rotateRefreshToken($rawToken, $request->ip(), $request->server('HTTP_USER_AGENT'));
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user']    = $user;
                $_SESSION['roles']   = $tokenService->getUserRoles($user['id']);
                $next();
                return;
            }
            // Invalid/expired token — clear the cookie
            $tokenService->clearRefreshCookie();
        }

        // Store intended URL for post-login redirect
        $_SESSION['intended_url'] = $request->path();

        \SuperDash\Common\Http\Response::flash('error', 'Veuillez vous connecter pour continuer.');
        \SuperDash\Common\Http\Response::redirect('/auth/login/instructor');
    }
}
