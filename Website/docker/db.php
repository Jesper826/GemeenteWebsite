<?php

$host = getenv('DB_HOST') ?: 'database';
$database = getenv('DB_NAME') ?: 'waterland';
$username = getenv('DB_USER') ?: 'waterland';
$password = getenv('DB_PASSWORD') ?: 'waterland';

$dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    http_response_code(503);
    exit('De database is momenteel niet beschikbaar.');
}
