<?php
/**
 * Public Layout — wraps all public-facing pages.
 * Requires: $title (string), $bodyClass (string, optional)
 */
$title     = $title     ?? 'SuperDash';
$bodyClass = $bodyClass ?? '';
$hideNav   = $hideNav   ?? false;
$hideFooter = $hideFooter ?? false;
$csrf = new \SuperDash\Auth\CsrfService();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> — SuperDash</title>
  <meta name="description" content="SuperDash — La plateforme e-learning qui connecte instructeurs et apprenants.">
  <meta name="csrf-token" content="<?= e($csrf->token()) ?>">
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <!-- SuperDash compiled CSS (Tailwind + design tokens) -->
  <link rel="stylesheet" href="/assets/css/app.css">
  <!-- Favicon -->
  <link rel="icon" href="/assets/images/favicon.ico" type="image/x-icon">
</head>
<body class="<?= e($bodyClass) ?>">

<?php if (!$hideNav): ?>
    <?php require __DIR__ . '/../partials/public_nav.php'; ?>
<?php endif; ?>

<?php /* ── Page content injected here ── */ ?>
<?= $content ?? '' ?>

<?php if (!$hideFooter): ?>
    <?php require __DIR__ . '/../partials/public_footer.php'; ?>
<?php endif; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script>lucide.createIcons();</script>
</body>
</html>
