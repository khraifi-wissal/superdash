<?php
/**
 * Flash alert partial — displays success/error/info messages from session.
 * Consumed automatically by Response::getFlash() — displayed once.
 */
$flash = $flash ?? \SuperDash\Common\Http\Response::getFlash();
?>
<?php if (!empty($flash['success'])): ?>
  <div class="alert-success mb-3" role="alert">
    <i data-lucide="check-circle" style="width:18px;height:18px;flex-shrink:0"></i>
    <span><?= e($flash['success']) ?></span>
  </div>
<?php endif; ?>

<?php if (!empty($flash['error'])): ?>
  <div class="alert-error mb-3" role="alert">
    <i data-lucide="alert-circle" style="width:18px;height:18px;flex-shrink:0"></i>
    <span><?= e($flash['error']) ?></span>
  </div>
<?php endif; ?>

<?php if (!empty($flash['info'])): ?>
  <div class="alert-info mb-3" role="alert">
    <i data-lucide="info" style="width:18px;height:18px;flex-shrink:0"></i>
    <span><?= e($flash['info']) ?></span>
  </div>
<?php endif; ?>
