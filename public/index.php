<?php
declare(strict_types=1);

// Smoke-test entry point: verifies that Nginx → PHP-FPM → MySQL stack is alive.
// Will be replaced by the real router/bootstrap once the framework layer lands.

header('Content-Type: text/html; charset=utf-8');

echo '<h1>Blogy stack check</h1>';
echo '<p>PHP version: <strong>' . PHP_VERSION . '</strong></p>';

$dbHost = getenv('DB_HOST') ?: 'mysql';
$dbName = getenv('DB_NAME') ?: 'blogy';
$dbUser = getenv('DB_USER') ?: 'blogy';
$dbPass = getenv('DB_PASS') ?: 'secret';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $version = $pdo->query('SELECT VERSION()')->fetchColumn();
    echo '<p>MySQL connection: <strong style="color:green">OK</strong> (server ' . htmlspecialchars((string) $version) . ')</p>';
} catch (Throwable $e) {
    echo '<p>MySQL connection: <strong style="color:red">FAIL</strong></p>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
