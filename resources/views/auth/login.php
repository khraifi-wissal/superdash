<?php
/**
 * Login view — rendered inside layouts/auth.php
 */
$role      = $role  ?? 'instructor';
$csrf      = $csrf  ?? new \SuperDash\Auth\CsrfService();
$isMentor  = $role === 'instructor';
$isLogin   = true;

ob_start();
?>

<form method="POST" action="/auth/login" novalidate>
    <?= $csrf->field() ?>
    <input type="hidden" name="role" value="<?= e($role) ?>">

    <h1>Bienvenue à nouveau 👋</h1>
    <p class="subtitle">Connectez-vous à votre espace <?= $isMentor ? 'SuperDash' : "d'apprentissage" ?>.</p>
    
    <label class="label" for="email">Adresse E-mail</label>
    <input type="email" id="email" name="email" placeholder="vous@exemple.com" required autocomplete="email">
    
    <label class="label" for="password">Mot de passe</label>
    <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
    
    <div style="text-align: right; margin: -10px 0 25px;">
        <a href="/auth/forgot-password" style="font-size: 12px; color: #4f46e5; text-decoration: none; font-weight: 700;">Mot de passe oublié ?</a>
    </div>
    
    <button type="submit" class="btn btn-next" style="width:100%">Se connecter</button>
    
    <div style="display: flex; align-items: center; color: #D1D5DB; margin: 25px 0; font-size: 14px;">
        <div style="flex: 1; height: 1px; background: #e5e7eb;"></div>
        <span style="margin: 0 15px;">ou</span>
        <div style="flex: 1; height: 1px; background: #e5e7eb;"></div>
    </div>
    
    <button type="button" class="btn btn-prev" style="width:100%; justify-content:center; color: #111827;">
        <img src="https://www.gstatic.com/images/branding/product/1x/gsa_512dp.png" width="18" alt="Google"> Continuer avec Google
    </button>

    <div style="text-align: center; margin-top: 25px; font-size: 14px;">
        Pas encore de compte ? <a href="/auth/register/<?= e($role) ?>" style="color: #4f46e5; text-decoration: none; font-weight: 700;">Créer un compte</a>
    </div>
</form>

<?php
$content = ob_get_clean();
$title   = 'Connexion';
require __DIR__ . '/../layouts/auth.php';
