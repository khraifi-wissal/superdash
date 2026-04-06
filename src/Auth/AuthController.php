<?php

declare(strict_types=1);

namespace SuperDash\Auth;

use SuperDash\Common\Http\Request;
use SuperDash\Common\Http\Response;
use SuperDash\Common\Validation\Validator;
use SuperDash\Common\Security\Sanitizer;

class AuthController
{
    private AuthService $auth;
    private CsrfService $csrf;

    public function __construct()
    {
        $this->auth = new AuthService();
        $this->csrf = new CsrfService();
    }

    // ─── Role selection ───────────────────────────────────────────────────

    public function roleSelect(Request $request): void
    {
        view('auth/role_select', ['csrf' => $this->csrf]);
    }

    // ─── Login ────────────────────────────────────────────────────────────

    public function loginForm(Request $request): void
    {
        $role  = $request->param('role') ?? 'instructor';
        $flash = Response::getFlash();
        view('auth/login', ['role' => $role, 'csrf' => $this->csrf, 'flash' => $flash]);
    }

    public function login(Request $request): void
    {
        // CSRF check
        if (!$this->csrf->verify($request->input('_csrf', ''))) {
            Response::flash('error', 'Requête invalide, veuillez réessayer.');
            Response::redirect('/auth/login/instructor');
        }

        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:8',
            'role'     => 'required|in:instructor,learner',
        ]);

        if ($validator->fails()) {
            Response::flash('error', $validator->firstError());
            Response::redirect('/auth/login/' . Sanitizer::slug($request->input('role', 'instructor')));
        }

        try {
            $user = $this->auth->attempt(
                $request->input('email'),
                $request->input('password'),
                $request->ip(),
                $request->server('HTTP_USER_AGENT')
            );

            $this->csrf->regenerate();

            // Redirect to intended URL or role dashboard
            $intended = $_SESSION['intended_url'] ?? null;
            unset($_SESSION['intended_url']);

            if ($intended) {
                Response::redirect($intended);
            }

            $roles = $_SESSION['roles'] ?? [];
            if (in_array('instructor', $roles, true)) {
                Response::redirect('/instructor/dashboard');
            } elseif (in_array('admin', $roles, true)) {
                Response::redirect('/admin/dashboard');
            } else {
                Response::redirect('/learner/dashboard');
            }
        } catch (\RuntimeException $e) {
            Response::flash('error', $e->getMessage());
            Response::redirect('/auth/login/' . Sanitizer::slug($request->input('role', 'instructor')));
        }
    }

    // ─── Register ─────────────────────────────────────────────────────────

    public function registerForm(Request $request): void
    {
        $role  = $request->param('role') ?? 'instructor';
        $flash = Response::getFlash();
        view('auth/register', ['role' => $role, 'csrf' => $this->csrf, 'flash' => $flash]);
    }

    public function register(Request $request): void
    {
        // CSRF check
        if (!$this->csrf->verify($request->input('_csrf', ''))) {
            Response::flash('error', 'Requête invalide, veuillez réessayer.');
            Response::redirect('/auth/role');
        }

        $role = $request->input('role', 'learner');

        $rules = [
            'email'    => 'required|email',
            'password' => 'required|min:8',
            'role'     => 'required|in:instructor,learner',
        ];

        if ($role === 'instructor') {
            $rules['username'] = 'required|min:3';
        } else {
            $rules['first_name'] = 'required|min:2';
            $rules['last_name']  = 'required|min:2';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            Response::flash('error', $validator->firstError());
            Response::redirect('/auth/register/' . $role);
        }

        try {
            $this->auth->register($request->all(), $role);
            Response::flash('success', 'Compte créé avec succès ! Connectez-vous pour commencer.');
            Response::redirect('/auth/login/' . $role);
        } catch (\RuntimeException $e) {
            Response::flash('error', $e->getMessage());
            Response::redirect('/auth/register/' . $role);
        }
    }

    // ─── Logout ───────────────────────────────────────────────────────────

    public function logout(Request $request): void
    {
        if (!$this->csrf->verify($request->input('_csrf', ''))) {
            Response::redirect('/');
        }
        $rawToken = $request->cookie('refresh_token') ?? '';
        $this->auth->logout($rawToken);
        Response::redirect('/');
    }

    public function logoutAll(Request $request): void
    {
        if (!$this->csrf->verify($request->input('_csrf', ''))) {
            Response::redirect('/');
        }
        $userId = $_SESSION['user_id'] ?? null;
        if ($userId) {
            $this->auth->logoutAll($userId);
        }
        Response::redirect('/');
    }

    // ─── Forgot password ──────────────────────────────────────────────────

    public function forgotForm(Request $request): void
    {
        $flash = Response::getFlash();
        view('auth/forgot_password', ['csrf' => $this->csrf, 'flash' => $flash]);
    }

    public function forgot(Request $request): void
    {
        if (!$this->csrf->verify($request->input('_csrf', ''))) {
            Response::redirect('/auth/forgot-password');
        }

        $validator = Validator::make($request->all(), ['email' => 'required|email']);
        if ($validator->fails()) {
            Response::flash('error', $validator->firstError());
            Response::redirect('/auth/forgot-password');
        }

        // Always show success — never reveal whether email exists
        $this->auth->initiatePasswordReset($request->input('email'));
        Response::flash('success', 'Si cet email existe, un lien de réinitialisation vous a été envoyé.');
        Response::redirect('/auth/forgot-password');
    }

    // ─── Reset password ───────────────────────────────────────────────────

    public function resetForm(Request $request): void
    {
        $token = $request->query('token', '');
        $flash = Response::getFlash();
        view('auth/reset_password', ['token' => $token, 'csrf' => $this->csrf, 'flash' => $flash]);
    }

    public function reset(Request $request): void
    {
        if (!$this->csrf->verify($request->input('_csrf', ''))) {
            Response::redirect('/auth/forgot-password');
        }

        $validator = Validator::make($request->all(), [
            'token'    => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            Response::flash('error', $validator->firstError());
            Response::redirect('/auth/reset-password?token=' . urlencode($request->input('token', '')));
        }

        $ok = $this->auth->resetPassword(
            $request->input('token'),
            $request->input('password')
        );

        if ($ok) {
            Response::flash('success', 'Mot de passe réinitialisé. Vous pouvez vous connecter.');
            Response::redirect('/auth/login/instructor');
        } else {
            Response::flash('error', 'Lien invalide ou expiré.');
            Response::redirect('/auth/forgot-password');
        }
    }

    // ─── Email verification ───────────────────────────────────────────────

    public function verify(Request $request): void
    {
        $repo  = new AuthRepository();
        $token = $request->query('token', '');
        $hash  = hash('sha256', $token);
        $ok    = $repo->verifyEmail($hash);

        if ($ok) {
            Response::flash('success', 'Email vérifié avec succès !');
        } else {
            Response::flash('error', 'Lien de vérification invalide ou expiré.');
        }

        $roles = $_SESSION['roles'] ?? [];
        Response::redirect(in_array('instructor', $roles, true) ? '/instructor/dashboard' : '/learner/dashboard');
    }
}
