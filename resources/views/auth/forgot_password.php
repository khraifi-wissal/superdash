<?php
/**
 * Forgot password view
 */
$csrf  = $csrf  ?? new \SuperDash\Auth\CsrfService();
$flash = $flash ?? [];

ob_start();
?>

<div class="mb-4">
  <a href="/auth/login/instructor" style="display:inline-flex;align-items:center;gap:6px;color:#64748b;text-decoration:none;font-size:0.875rem;margin-bottom:1rem;">
    <i data-lucide="arrow-left" style="width:16px;"></i> Retour à la connexion
  </a>
  <h1 style="font-size:1.5rem;font-weight:800;color:#1e293b;margin-bottom:0.25rem;">Mot de passe oublié</h1>
  <p style="color:#64748b;font-size:0.875rem;">Entrez votre email et nous vous enverrons un lien de réinitialisation.</p>
</div>

<?php if (!empty($flash['error'])): ?>
  <div class="alert-error mb-4">
    <i data-lucide="alert-circle" style="width:16px;flex-shrink:0"></i>
    <span><?= e($flash['error']) ?></span>
  </div>
<?php endif; ?>
<?php if (!empty($flash['success'])): ?>
  <div class="alert-success mb-4">
    <i data-lucide="check-circle" style="width:16px;flex-shrink:0"></i>
    <span><?= e($flash['success']) ?></span>
  </div>
<?php endif; ?>

<form method="POST" action="/auth/forgot-password" novalidate>
  <?= $csrf->field() ?>
  <div class="mb-4">
    <label for="email" style="font-size:0.875rem;font-weight:600;color:#374151;display:block;margin-bottom:0.4rem;">Adresse email</label>
    <input type="email" id="email" name="email" class="form-input" placeholder="vous@exemple.com" autocomplete="email" required>
  </div>
  <button type="submit" class="btn-primary w-100 py-3" style="font-size:0.95rem;">
    <i data-lucide="send" style="width:18px;"></i>
    Envoyer le lien
  </button>
</form>

<?php
$content = ob_get_clean();
$title   = 'Mot de passe oublié';
require __DIR__ . '/../layouts/auth.php';
