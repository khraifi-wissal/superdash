<?php
/**
 * Role selection page — replaces choix-profil.html
 */
$mode = $_GET['mode'] ?? 'register';
$isLogin = $mode === 'login';
$baseRoute = $isLogin ? '/auth/login' : '/auth/register';

ob_start();
?>
<link rel="stylesheet" href="/assets/css/choix-profil.css">

<main class="main-content">
    <h1 class="page-title">Qui êtes-vous ?</h1>
    <p class="page-subtitle"><?= $isLogin ? 'Connectez-vous à votre espace personnalisé.' : 'Choisissez votre profil pour accéder à une expérience personnalisée et commencer votre parcours.' ?></p>

    <div class="cards-grid">
        
        <div class="profile-card card-edu" onclick="window.location.href='<?= $baseRoute ?>/instructor'">
            <div class="card-image-wrapper">
                <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?q=80&w=800" alt="Éducateur">
            </div>
            <div class="card-content">
                <h3 class="card-title">Je suis Éducateur</h3>
                <p class="card-desc">Je crée des cours, j'enseigne en live, je vends mes connaissances et je développe ma communauté.</p>
                
                <ul class="feature-list">
                    <li><span class="icon-check">✓</span> Cours live et enregistrés</li>
                    <li><span class="icon-check">✓</span> Produits digitaux</li>
                    <li><span class="icon-check">✓</span> Email marketing</li>
                    <li><span class="icon-check">✓</span> Analytiques avancées</li>
                </ul>

                <div class="card-footer">
                    <span><?= $isLogin ? 'Se connecter' : 'Commencer gratuitement' ?></span>
                    <div class="cta-btn">→</div>
                </div>
            </div>
        </div>

        <div class="profile-card card-app" onclick="window.location.href='<?= $baseRoute ?>/learner'">
            <div class="card-image-wrapper">
                <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=800" alt="Apprenant">
            </div>
            <div class="card-content">
                <h3 class="card-title">Je suis Apprenant</h3>
                <p class="card-desc">Je veux apprendre, obtenir des certifications, progresser et trouver de nouvelles opportunités.</p>
                
                <ul class="feature-list">
                    <li><span class="icon-check">✓</span> Accès à +340 formations</li>
                    <li><span class="icon-check">✓</span> Certifications reconnues</li>
                    <li><span class="icon-check">✓</span> Communauté active</li>
                    <li><span class="icon-check">✓</span> Assistance IA</li>
                </ul>

                <div class="card-footer">
                    <span><?= $isLogin ? 'Se connecter' : 'Commencer gratuitement' ?></span>
                    <div class="cta-btn">→</div>
                </div>
            </div>
        </div>

    </div>

    <p class="footer-terms">
        En créant un compte, vous acceptez nos <a href="/terms">Conditions d'utilisation</a> et notre <a href="/privacy">Politique de confidentialité</a>.
    </p>
</main>

<?php
$content = ob_get_clean();
$title   = 'Choisir mon profil';
$hideNav = true;
$hideFooter = true;
require __DIR__ . '/../layouts/public.php';
