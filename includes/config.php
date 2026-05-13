<?php
declare(strict_types=1);

session_start();

define('APP_NAME', 'Library Management System');
define('BASE_URL', '/LibarySystem');
define('MAX_BORROW_LIMIT', 3);
define('LOAN_DAYS', 14);
define('FINE_PER_DAY', 10);

$dbHost = 'localhost';
$dbName = 'librarydb';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Import database/schema.sql and check includes/config.php.');
}
