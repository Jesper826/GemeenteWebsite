<?php
declare(strict_types=1);

$envFile = dirname(__DIR__) . '/.env';
$env = is_file($envFile) ? parse_ini_file($envFile) : [];
$env = is_array($env) ? $env : [];

$dbHost = getenv('DB_HOST') ?: ($env['DB_HOST'] ?? '127.0.0.1');
$dbName = getenv('DB_NAME') ?: ($env['DB_NAME'] ?? '');
$dbUser = getenv('DB_USERNAME') ?: ($env['DB_USERNAME'] ?? '');
$dbPassword = getenv('DB_PASSWORD') ?: ($env['DB_PASSWORD'] ?? '');

if ($dbName === '' || $dbUser === '') {
    http_response_code(503);
    exit(($_GET['lang'] ?? 'nl') === 'en'
        ? 'The database is not configured.'
        : 'De database is niet geconfigureerd.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $connection = @new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
    $connection->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(503);
    exit(($_GET['lang'] ?? 'nl') === 'en'
        ? 'The database is temporarily unavailable.'
        : 'De database is tijdelijk niet beschikbaar.');
}
