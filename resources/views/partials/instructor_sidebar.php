<?php
/**
 * Instructor Sidebar Partial
 */
$user = $_SESSION['user'] ?? [];
$name = $user['username'] ?? $user['first_name'] ?? 'Utilisateur';
$email = $user['email'] ?? '';
?>
<aside id="sidebar">
    <div class="sidebar-logo-area">
        <div class="logo-box">S</div>
        <span class="fw-900 fs-5 text-dark" style="letter-spacing: -0.5px;">superdash</span>
    </div>

    <div class="nav-menu">
        <div class="sidebar-heading">PRINCIPAL</div>
        <div class="nav-link active" onclick="window.location.href='/instructor/dashboard'"><i data-lucide="layout-dashboard" size="18"></i> Tableau de bord</div>

        <div class="sidebar-heading">PRODUITS</div>
        <div class="nav-link" onclick="window.location.href='/instructor/products'"><i data-lucide="package" size="18"></i> Produits</div>

        <div class="sidebar-heading">ÉVÉNEMENTS</div>
        <div class="nav-link d-flex justify-content-between align-items-center" onclick="window.location.href='/instructor/events'">
            <div class="d-flex align-items-center gap-3"><i data-lucide="calendar" size="18"></i> Événements</div>
            <span class="nav-badge badge-live">Live</span>
        </div>

        <div class="sidebar-heading">OUTILS</div>
        <div class="nav-link" onclick="window.location.href='/instructor/mentor'">
            <div class="d-flex align-items-center gap-3 flex-grow-1"><i data-lucide="sparkles" size="18"></i> Mentor IA</div>
            <span class="nav-badge badge-ia me-1">IA</span>
            <i data-lucide="chevron-right" size="16"></i>
        </div>
        <div class="nav-link" onclick="window.location.href='/instructor/community'"><i data-lucide="users" size="18"></i> Communauté</div>
        <div class="nav-link" onclick="window.location.href='/instructor/messages'"><i data-lucide="message-square" size="18"></i> Messages</div>
        <div class="nav-link" onclick="window.location.href='/instructor/marketing'"><i data-lucide="mail" size="18"></i> Email Marketing</div>

        <div class="sidebar-heading">ANALYSES</div>
        <div class="nav-link" onclick="window.location.href='/instructor/analytics'"><i data-lucide="bar-chart-2" size="18"></i> Analytiques</div>

        <div class="sidebar-heading">COMPTE</div>
        <div class="nav-link" onclick="window.location.href='/instructor/settings'">
            <div class="d-flex align-items-center gap-3 flex-grow-1"><i data-lucide="settings" size="18"></i> Paramètres & Ab...</div>
            <i data-lucide="chevron-right" size="16"></i>
        </div>
        
        <div class="flex-grow-1"></div>

        <div class="pro-plan-card">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i data-lucide="zap" size="16" style="color: #4f46e5;"></i>
                <span class="fw-800" style="font-size: 13.5px; color: #4f46e5;">Plan Pro actif</span>
            </div>
            <div class="text-muted fw-600" style="font-size: 11.5px; line-height: 1.5;">
                Email marketing, sessions illimitées & analytiques avancées
            </div>
        </div>

        <div class="user-profile-card">
            <div class="d-flex align-items-center gap-3">
                <div class="position-relative">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($name) ?>&background=random" width="36" height="36">
                    <span class="position-absolute bottom-0 end-0 bg-success border border-white" style="width:10px;height:10px; border-width: 2px !important; right: -2px !important; bottom: -2px !important;"></span>
                </div>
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
