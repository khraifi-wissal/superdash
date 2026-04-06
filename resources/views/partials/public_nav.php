<nav class="public-nav">
    <div class="d-flex align-items-center gap-2 me-lg-2" style="cursor: pointer;" onclick="window.location.href='/'">
        <div class="text-white d-flex align-items-center justify-content-center fw-900" style="background-color: #4f46e5; width: 32px; height: 32px; font-size: 18px; border-radius: 6px;">S</div>
        <h3 class="m-0 fw-900 d-none d-sm-block" style="color: #0b0f19; letter-spacing: -0.5px;">superdash</h3>
    </div>
    
    <div class="nav-links d-none d-xl-flex align-items-center">
        <a href="/" class="<?= ($_SERVER['REQUEST_URI'] === '/' ? 'active' : '') ?>">Accueil</a>
        <a href="/discover" class="<?= ($_SERVER['REQUEST_URI'] === '/discover' ? 'active' : '') ?>">Découvrir</a>
        <a href="/features" class="<?= ($_SERVER['REQUEST_URI'] === '/features' ? 'active' : '') ?>">Fonctionnalités</a>
        <a href="/pricing" class="<?= ($_SERVER['REQUEST_URI'] === '/pricing' ? 'active' : '') ?>">Tarifs</a>
    </div>
    
    <div class="search-bar d-none d-md-flex mx-auto">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" placeholder="Rechercher des cours, mentors...">
    </div>
    
    <div class="d-flex align-items-center gap-3 ms-auto">
        <div class="position-relative d-none d-sm-block me-2" style="cursor: pointer;">
            <i class="fa-solid fa-cart-shopping" style="color: #0b0f19; font-size: 18px;"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: #4f46e5; font-size: 9px; padding: 3px 5px; color: white;">2</span>
        </div>

        <?php if (isset($_SESSION['user'])): ?>
            <a href="/<?= e($_SESSION['user']['role'] ?? 'learner') ?>/dashboard"><button class="btn btn-primary">Mon Compte</button></a>
        <?php else: ?>
            <a href="/auth/role?mode=register"><button class="btn btn-primary">S'inscrire</button></a>
            <a href="/auth/role?mode=login"><button class="btn btn-light">Se connecter</button></a>
        <?php endif; ?>
    </div>
</nav>