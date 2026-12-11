<?php
/**
 * TechVerse - Database Configuration & PDO Instance
 *
 * Provides a secure, configured PDO database connection with
 * prepared statements and exception handling.
 */

// Parse .env file if present
$envFile = file_exists(dirname(__DIR__) . '/.env') ? dirname(__DIR__) . '/.env' : dirname(__DIR__, 2) . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#'))
            continue;
        if (str_contains($line, '=')) {
            [$k, $v] = explode('=', $line, 2);
            $k = trim($k);
            $v = trim($v, " \t\n\r\0\x0B\"'");
            if (!isset($_ENV[$k]) && !isset($_SERVER[$k])) {
                $_ENV[$k] = $v;
                putenv("$k=$v");
            }
        }
    }
}

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_port = (int) (getenv('DB_PORT') ?: 3306);
$db_name = getenv('DB_NAME') ?: 'techverse';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

$dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    if (php_sapi_name() === 'cli') {
        fwrite(STDERR, "Database connection failed: " . $e->getMessage() . PHP_EOL);
        exit(1);
    }
    http_response_code(500);
    echo '<!DOCTYPE html><html><head><title>Database Error</title><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body class="bg-light p-5"><div class="container" style="max-width:540px"><div class="card shadow-sm p-4"><h3 class="text-danger mb-3">Service Unavailable</h3><p class="text-secondary">Could not establish database connection. Please verify that MySQL is running.</p></div></div></body></html>';
    exit;
}
