<?php
/**
 * Database Connection & Auto-Bootstrap (PDO / MySQL)
 * Connects to XAMPP MySQL / phpMyAdmin database `affinity_villa`.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'affinity_villa');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Returns a singleton PDO instance.
 * Automatically creates & seeds `affinity_villa` if the MySQL server is running
 * and the database has not been imported yet.
 */
function getDB(): ?PDO {
    static $pdo = null;
    static $attempted = false;

    if ($pdo !== null) {
        return $pdo;
    }
    if ($attempted) {
        return null;
    }
    $attempted = true;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // If database doesn't exist yet (Unknown database 1049), auto-bootstrap from schema file
        if (str_contains($e->getMessage(), '1049') || (int)$e->getCode() === 1049) {
            try {
                $rootPdo = new PDO(
                    sprintf('mysql:host=%s;charset=%s', DB_HOST, DB_CHARSET),
                    DB_USER,
                    DB_PASS,
                    $options
                );
                $sqlFile = dirname(__DIR__) . '/database/affinity_villa.sql';
                if (file_exists($sqlFile)) {
                    $sql = file_get_contents($sqlFile);
                    $rootPdo->exec($sql);
                }
                $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                return $pdo;
            } catch (PDOException $inner) {
                error_log('Affinity Villa DB bootstrap error: ' . $inner->getMessage());
                return null;
            }
        }
        error_log('Affinity Villa DB connection error: ' . $e->getMessage());
        return null;
    }
}
