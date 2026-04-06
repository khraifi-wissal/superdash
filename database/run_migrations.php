#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Database Migration Runner
 * Usage: php database/run_migrations.php
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';

use Dotenv\Dotenv;
use SuperDash\Common\Database\DB;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$migrationsDir = __DIR__ . '/migrations';
$files = glob($migrationsDir . '/*.sql');
sort($files);

echo "═══════════════════════════════\n";
echo "  SuperDash — Migration Runner \n";
echo "═══════════════════════════════\n\n";

// Create migrations tracking table
DB::statement("
    CREATE TABLE IF NOT EXISTS migrations (
        id         SERIAL       PRIMARY KEY,
        filename   VARCHAR(255) UNIQUE NOT NULL,
        ran_at     TIMESTAMPTZ  NOT NULL DEFAULT NOW()
    )
");

$ranCount = 0;
foreach ($files as $file) {
    $name = basename($file);
    $already = DB::selectOne(
        'SELECT 1 FROM migrations WHERE filename = :name',
        [':name' => $name]
    );

    if ($already) {
        echo "  [skip] {$name}\n";
        continue;
    }

    $sql = file_get_contents($file);
    DB::connection()->exec($sql);
    DB::statement(
        'INSERT INTO migrations (filename) VALUES (:name)',
        [':name' => $name]
    );

    echo "  [✓]    {$name}\n";
    $ranCount++;
}

echo "\n" . ($ranCount > 0 ? "✓ {$ranCount} migration(s) applied." : "Nothing to migrate.") . "\n";
