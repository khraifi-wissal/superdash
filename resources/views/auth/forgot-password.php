<?php
/**
 * Forgot Password view
 */
$isLogin = false; // Define for the layout
$role    = $role ?? 'instructor';
$csrf    = new \SuperDash\Auth\CsrfService();
ob_start();
?>

<form method="POST" action="/auth/forgot-password">
    <?= $csrf->field() ?>
    <input type="hidden" name="role" value="<?= e($role) ?>">

    <h1>Mot de passe oublié</h1>
    <p class="subtitle">Entrez votre email et nous vous enverrons un lien de réinitialisation.</p>
    
    <label class="label" for="email">Adresse E-mail</label>
    <input type="email" id="email" name="email" placeholder="vous@exemple.com" required autocomplete="email">
    
    <button type="submit" class="btn btn-next" style="width:100%; margin-top: 15px;">Envoyer le lien</button>

    <div style="text-align: center; margin-top: 25px; font-size: 14px;">
        <a href="/auth/login/<?= e($role) ?>" style="color: #4f46e5; text-decoration: none; font-weight: 700;">← Retour à la connexion</a>
    </div>
</form>

<?php
$content = ob_get_clean();
$title   = 'Mot de passe oublié';
require __DIR__ . '/../layouts/auth.php';
