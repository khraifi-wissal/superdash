<?php

declare(strict_types=1);

/**
 * SuperDash Application Entrypoint
 * All HTTP requests are routed through this single file via Nginx.
 */

// ─── Autoloader ──────────────────────────────────────────────────────────────
require_once dirname(__DIR__) . '/vendor/autoload.php';

// ─── Bootstrap ───────────────────────────────────────────────────────────────
require_once dirname(__DIR__) . '/bootstrap/app.php';
