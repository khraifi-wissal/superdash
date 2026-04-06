<?php
/**
 * Auth Layout — split-screen shell for login/register pages.
 * Re-designed to match the new high-fidelity sidebar pattern.
 */
$title = $title ?? 'Connexion';
$role  = $role  ?? 'instructor';
$csrf  = $csrf  ?? new \SuperDash\Auth\CsrfService();

$isMentor = $role === 'instructor';
$cssFile  = $isMentor ? ($isLogin ? 'se connecter_mentor.css' : 'inscription_mentor.css') 
                      : ($isLogin ? 'connexion-apprenant.css' : 'inscription_apprenant.css');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — SuperDash</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/<?= e($cssFile) ?>">
    <meta name="csrf-token" content="<?= e($csrf->token()) ?>">
</head>
<body>

<div class="layout">
    <aside class="sidebar">
        <div class="logo" style="cursor:pointer" onclick="window.location.href='/'">superdash</div>
        <div class="sidebar-card">
            <?php if ($isMentor): ?>
                <h3><?= $isLogin ? 'Heureux de vous revoir 👋' : 'Devenez Créateur 🚀' ?></h3>
                <p><?= $isLogin ? 'Votre communauté vous attend.' : 'Partagez votre savoir et monétisez votre expertise.' ?></p>
            <?php else: ?>
                <h3><?= $isLogin ? 'Heureux de vous revoir 👋' : 'Prêt à apprendre ? 🚀' ?></h3>
                <p><?= $isLogin ? "Vos cours n'attendent plus que vous." : 'Développez vos compétences dès aujourd\'hui.' ?></p>
            <?php endif; ?>
        </div>

        <?php if ($isMentor): ?>
            <div class="feat-item"><span class="icon-check-box">✓</span> Connexion sécurisée SSL</div>
            <div class="feat-item"><span class="icon-check-box">✓</span> Accès à votre espace en 1 clic</div>
            <div class="feat-item"><span class="icon-check-box">✓</span> Disponible partout, sur tous vos appareils</div>
        <?php else: ?>
            <div class="feat-item"><span class="icon-check-box">✓</span> Accès à +340 formations expertes</div>
            <div class="feat-item"><span class="icon-check-box">✓</span> Suivi de progression en temps réel</div>
            <div class="feat-item"><span class="icon-check-box">✓</span> Certifications reconnues incluses</div>
        <?php endif; ?>
        
        <div class="members-active">
            <div class="avatars">
                <div style="background: url('https://i.pravatar.cc/100?img=<?= $isMentor ? 1 : 4 ?>') center/cover;"></div>
                <div style="background: url('https://i.pravatar.cc/100?img=<?= $isMentor ? 2 : 5 ?>') center/cover;"></div>
                <div style="background: url('https://i.pravatar.cc/100?img=<?= $isMentor ? 3 : 6 ?>') center/cover;"></div>
            </div>
            +12 400 membres actifs aujourd'hui
        </div>
    </aside>

    <main class="main-content">
        <div class="top-nav">
            <a class="nav-link" href="<?= $isLogin ? '/auth/role' : ($isMentor ? '/auth/login/instructor' : '/auth/login/learner') ?>">← Retour</a>
            <div style="background: #F0F2FF; color: #4f46e5; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                🎓 Parcours <?= $isMentor ? 'Éducateur' : 'Apprenant' ?>
            </div>
        </div>

        <div class="form-container">
            <?php require __DIR__ . '/../partials/alerts.php'; ?>
            <?= $content ?? '' ?>
        </div>
    </main>
</div>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
