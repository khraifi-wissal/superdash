<?php
/**
 * Learner Sidebar Partial
 */
$user = $_SESSION['user'] ?? [];
$name = ($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '');
$name = trim($name) ?: 'Apprenant';
$email = $user['email'] ?? '';
?>
<aside id="sidebar">
    <div class="sidebar-logo-area">
        <div class="logo-box">S</div>
        <span class="fw-900 fs-5 text-dark" style="letter-spacing: -0.5px;">superdash</span>
    </div>

    <div class="nav-menu">
        <div class="sidebar-heading">MON ESPACE</div>
        <div class="nav-link active" onclick="window.location.href='/learner/dashboard'"><i data-lucide="layout-dashboard" size="18"></i> Tableau de bord</div>
        <div class="nav-link" onclick="window.location.href='/learner/learning'"><i data-lucide="book-open" size="18"></i> Mes Cours & Achats</div>
        
        <div class="sidebar-heading">PLANIFICATION</div>
        <div class="nav-link d-flex justify-content-between align-items-center" onclick="window.location.href='/learner/calendar'">
            <div class="d-flex align-items-center gap-3"><i data-lucide="calendar" size="18"></i> Calendrier & Lives</div>
            <span class="nav-badge badge-live">Live ce soir</span>
        </div>

        <div class="sidebar-heading">OUTILS D'AIDE</div>
        <div class="nav-link" onclick="window.location.href='/learner/tutor'">
            <div class="d-flex align-items-center gap-3 flex-grow-1"><i data-lucide="sparkles" size="18"></i> Tutor IA</div>
            <span class="nav-badge badge-ia me-1">IA</span>
        </div>
        <div class="nav-link" onclick="window.location.href='/learner/community'"><i data-lucide="users" size="18"></i> Communauté</div>
        <div class="nav-link" onclick="window.location.href='/learner/messages'"><i data-lucide="message-square" size="18"></i> Messages</div>

        <div class="sidebar-heading">RÉUSSITES</div>
        <div class="nav-link" onclick="window.location.href='/learner/certificates'"><i data-lucide="award" size="18"></i> Mes Certificats</div>

        <div class="flex-grow-1"></div>

        <div class="nav-link" onclick="window.location.href='/learner/settings'"><i data-lucide="settings" size="18"></i> Paramètres Profil</div>

        <div class="user-profile-card">
            <div class="d-flex align-items-center gap-3">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($name) ?>&background=f97316&color=fff" width="36" height="36">
                <div class="d-flex flex-column">
                    <span class="fw-800 text-dark" style="font-size: 13px;"><?= e($name) ?></span>
                    <span class="text-muted fw-600" style="font-size: 11px;"><?= e($email) ?></span>
                </div>
            </div>
            <form action="/auth/logout" method="POST" class="m-0">
                <?= (new \SuperDash\Auth\CsrfService())->field() ?>
                <button type="submit" class="btn p-0 border-0 bg-transparent text-muted">
                    <i data-lucide="log-out" size="16"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
