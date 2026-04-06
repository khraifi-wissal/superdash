<?php

declare(strict_types=1);

/**
 * SuperDash Web Routes
 * All routes are registered here against the $router instance
 * provided by bootstrap/app.php.
 */

use SuperDash\Auth\AuthController;
use SuperDash\Auth\Middleware\AuthGuard;
use SuperDash\Auth\Middleware\GuestGuard;
use SuperDash\Auth\Middleware\RoleGuard;

// ─── Public Pages ─────────────────────────────────────────────────────────────

$router->get('/', function () {
    view('public/home');
});

$router->get('/discover', function () {
    view('public/discover');
});

$router->get('/features', function () {
    view('public/features');
});

$router->get('/pricing', function () {
    view('public/pricing');
});

// ─── Auth — Guest-only ────────────────────────────────────────────────────────

$router->group(['middleware' => [GuestGuard::class]], function ($r) {
    // Role selection
    $r->get('/auth/role', [AuthController::class, 'roleSelect']);

    // Login
    $r->get('/auth/login/{role}', [AuthController::class, 'loginForm']);
    $r->post('/auth/login', [AuthController::class, 'login']);

    // Register
    $r->get('/auth/register/{role}', [AuthController::class, 'registerForm']);
    $r->post('/auth/register', [AuthController::class, 'register']);

    // Password reset
    $r->get('/auth/forgot-password', [AuthController::class, 'forgotForm']);
    $r->post('/auth/forgot-password', [AuthController::class, 'forgot']);
    $r->get('/auth/reset-password', [AuthController::class, 'resetForm']);
    $r->post('/auth/reset-password', [AuthController::class, 'reset']);
});

// ─── Auth — Requires session ──────────────────────────────────────────────────

$router->group(['middleware' => [AuthGuard::class]], function ($r) {
    $r->post('/auth/logout', [AuthController::class, 'logout']);
    $r->post('/auth/logout-all', [AuthController::class, 'logoutAll']);
    $r->get('/auth/verify-email', [AuthController::class, 'verify']);
});

// ─── Instructor Dashboard ────────────────────────────────────────────────────

$router->group(['middleware' => [AuthGuard::class, new RoleGuard('instructor')]], function ($r) {
    $r->get('/instructor/dashboard', function () {
        $user = $_SESSION['user'] ?? [];
        $roles = $_SESSION['roles'] ?? [];
        view('instructor/dashboard', compact('user', 'roles'));
    });
});

// ─── Learner Dashboard ───────────────────────────────────────────────────────

$router->group(['middleware' => [AuthGuard::class, new RoleGuard('learner')]], function ($r) {
    $r->get('/learner/dashboard', function () {
        $user = $_SESSION['user'] ?? [];
        $roles = $_SESSION['roles'] ?? [];
        view('learner/dashboard', compact('user', 'roles'));
    });
});

// ─── Admin Dashboard (scaffold) ──────────────────────────────────────────────

$router->group(['middleware' => [AuthGuard::class, new RoleGuard('admin')]], function ($r) {
    $r->get('/admin/dashboard', function () {
        $user = $_SESSION['user'] ?? [];
        view('admin/dashboard', compact('user'));
    });
});
