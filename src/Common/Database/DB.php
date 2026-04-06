<?php

declare(strict_types=1);

namespace SuperDash\Common\Database;

use PDO;
use PDOStatement;
use RuntimeException;

/**
 * Lightweight PDO wrapper.
 * All queries use prepared statements — no raw value interpolation allowed.
 */
class DB
{
    private static ?PDO $connection = null;

    // ─── Connection ───────────────────────────────────────────────────────

    public static function connection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $cfg = require dirname(__DIR__, 3) . '/config/database.php';

        $dsn = "pgsql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['database']}";

        self::$connection = new PDO(
            $dsn,
            $cfg['username'],
            $cfg['password'],
            $cfg['options'],
        );

        return self::$connection;
    }

    // ─── Query builders ───────────────────────────────────────────────────

    /**
     * Execute a prepared statement and return all rows.
     * @param array<string,mixed> $bindings
     * @return array<int,array<string,mixed>>
     */
    public static function select(string $sql, array $bindings = []): array
    {
        $stmt = self::prepare($sql, $bindings);
        return $stmt->fetchAll();
    }

    /**
     * Fetch a single row or null.
     * @param array<string,mixed> $bindings
     * @return array<string,mixed>|null
     */
    public static function selectOne(string $sql, array $bindings = []): ?array
    {
        $stmt = self::prepare($sql, $bindings);
        $row  = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Execute INSERT / UPDATE / DELETE and return affected row count.
     * @param array<string,mixed> $bindings
     */
    public static function statement(string $sql, array $bindings = []): int
    {
        $stmt = self::prepare($sql, $bindings);
        return $stmt->rowCount();
    }

    /**
     * Execute INSERT and return the inserted row's UUID (PostgreSQL RETURNING id).
     * Usage: DB::insert("INSERT INTO users ... RETURNING id", [...])
     * @param array<string,mixed> $bindings
     */
    public static function insert(string $sql, array $bindings = []): string
    {
        $stmt = self::prepare($sql, $bindings);
        $row  = $stmt->fetch();
        return $row['id'] ?? '';
    }

    public static function beginTransaction(): void { self::connection()->beginTransaction(); }
    public static function commit(): void           { self::connection()->commit(); }
    public static function rollback(): void         { self::connection()->rollBack(); }

    // ─── Internals ────────────────────────────────────────────────────────

    private static function prepare(string $sql, array $bindings): PDOStatement
    {
        $stmt = self::connection()->prepare($sql);
        $stmt->execute($bindings);
        return $stmt;
    }
}
