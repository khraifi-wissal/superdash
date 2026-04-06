<?php
/**
 * Dashboard Topbar Partial
 */
$user = $_SESSION['user'] ?? [];
$name = $user['username'] ?? ($user['first_name'] ?? 'Utilisateur');
$role = $role ?? 'instructor';
$isInstructor = $role === 'instructor';
?>
<header class="top-nav">
    <span id="view-title" class="fw-900 text-dark fs-5"><?= e($title ?? 'Tableau de bord') ?></span>
    
    <div class="d-flex align-items-center justify-content-end gap-3" style="flex: 1;">
        <div class="position-relative" style="max-width: 350px; width: 100%;">
            <i data-lucide="search" class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" size="16"></i>
            <input type="text" class="form-control bg-white border-0 shadow-sm ps-5 py-2 fw-500 text-muted" placeholder="<?= $isInstructor ? 'Rechercher cours, membres, ressources...' : 'Rechercher une leçon, un cours...' ?>" style="font-size: 13.5px;">
        </div>

        <?php if ($isInstructor): ?>
        <div class="dropdown">
            <button class="btn btn-primary fw-700 d-flex align-items-center gap-2 px-3 py-2" data-bs-toggle="dropdown"><i data-lucide="plus" size="16"></i> Créer</button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2" style="min-width: 200px;">
                <li><span class="dropdown-header fw-800 text-uppercase text-muted mb-1" style="font-size: 10px; letter-spacing: 0.5px;">Création</span></li>
                <li><a class="dropdown-item py-2 fw-700 cursor-pointer" style="font-size:13.5px;"><i data-lucide="book-open" size="16" class="me-2 text-primary"></i> Nouveau Cours</a></li>
                <li><a class="dropdown-item py-2 fw-700 cursor-pointer" style="font-size:13.5px;"><i data-lucide="file-archive" size="16" class="me-2 text-info"></i> Nouveau Produit Digital</a></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li><a class="dropdown-item py-2 fw-700 cursor-pointer" style="font-size:13.5px;"><i data-lucide="calendar-plus" size="16" class="me-2 text-danger"></i> Nouvel Événement</a></li>
                <li><a class="dropdown-item py-2 fw-700 cursor-pointer" style="font-size:13.5px;"><i data-lucide="phone-call" size="16" class="me-2 text-success"></i> Session Coaching</a></li>
            </ul>
        </div>
        <?php endif; ?>
        
        <button class="btn btn-light bg-transparent border-0 p-1 text-muted position-relative">
            <i data-lucide="bell" size="20"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge bg-danger border border-white" style="font-size: 9px; padding: 3px 5px;">3</span>
        </button>
        
        <button class="btn btn-light bg-transparent border-0 p-1 text-muted">
            <i data-lucide="moon" size="20"></i>
        </button>

        <div class="position-relative ms-2">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($name) ?>&background=random" width="36" height="36" style="border: 2px solid <?= $isInstructor ? '#22c55e' : '#4f46e5' ?>; border-radius: 50%;">
        </div>
    </div>
</header>
