<?php
declare(strict_types=1);

$env = parse_ini_file(__DIR__ . '/../.env');

function db(): PDO
{
    static $pdo = null;

    global $env;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = $env['DB_HOST'];
    $name = $env['DB_NAME'];
    $user = $env['DB_USER'];
    $pass = $env['DB_PASS'];

    $dsn = "mysql:host=$host;dbname=$name;charset=utf8mb4";

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}