<?php
declare(strict_types=1);

/**
 * Load environment file safely
 */
$envPath = __DIR__ . '/../.env';

if (!file_exists($envPath)) {
    die("❌ .env file not found");
}

$env = parse_ini_file($envPath);

if ($env === false) {
    die("❌ Invalid .env file format");
}

/**
 * Database Connection (Singleton)
 */
function db(): PDO
{
    static $pdo = null;
    global $env;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = $env['DB_HOST'] ?? null;
    $name = $env['DB_NAME'] ?? null;
    $user = $env['DB_USER'] ?? null;
    $pass = $env['DB_PASS'] ?? null;

    if (!$host || !$name || !$user) {
        die("❌ Missing DB configuration in .env");
    }

    $dsn = "mysql:host=$host;dbname=$name;charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        // In production, don't show real error
        die("❌ Database connection failed");
    }

    return $pdo;
}