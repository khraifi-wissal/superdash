<?php
/**
 * Dashboard Layout — shared shell for instructor and learner dashboards.
 */
$title = $title ?? 'Dashboard';
$role  = $role  ?? 'instructor';
$csrf  = new \SuperDash\Auth\CsrfService();
$sidebarPartial = $role === 'learner'
    ? __DIR__ . '/../partials/learner_sidebar.php'
    : __DIR__ . '/../partials/instructor_sidebar.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — SuperDash</title>
    <meta name="csrf-token" content="<?= e($csrf->token()) ?>">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Quill Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <!-- SuperDash Dashboard Specific CSS -->
    <link rel="stylesheet" href="/assets/css/<?= $role === 'learner' ? 'user_dashboard.css' : 'dashboard.css' ?>">
    <!-- Global app CSS -->
    <link rel="stylesheet" href="/assets/css/app.css">
    
    <style>
        /* Force split-screen layout */
        body {
            margin: 0;
            padding: 0;
            overflow: hidden; /* Sidebar and main scroll independently */
            display: flex;
            height: 100vh;
            background-color: #f8fafc;
        }
        #sidebar {
            width: 280px;
            height: 100vh;
            flex-shrink: 0;
            overflow-y: auto;
            border-right: 1px solid #e2e8f0;
            background: #fff;
            z-index: 100;
        }
        #main-wrapper {
            flex-grow: 1;
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .app-view {
            padding: 2rem;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }
        /* Topbar fixed at top of main-wrapper */
        .top-nav {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            z-index: 90;
            padding: 1rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <?php require $sidebarPartial; ?>

    <!-- Main Content Area -->
    <div id="main-wrapper">
        
        <!-- Topbar -->
        <?php require __DIR__ . '/../partials/topbar.php'; ?>

        <!-- Flash Alerts -->
        <div class="px-4 pt-3">
            <?php require __DIR__ . '/../partials/alerts.php'; ?>
        </div>

        <!-- Page Content -->
        <main class="app-view">
            <?= $content ?? '' ?>
        </main>

    </div>

    <!-- Modals / Overlays from original HTML could go here -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script> 
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
    <!-- Dashboard Specific JS -->
    <script src="/assets/js/<?= $role === 'learner' ? 'user_dashboard.js' : 'dashboard.js' ?>"></script>
</body>
</html>
