<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'mysba_portal');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', '/mysba_portal/');  // Important: leading and trailing slash
define('SITE_NAME', 'MySBA');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$pdo->exec("SET time_zone = '+05:30'"); // India time

// Load functions
require_once __DIR__ . '/../includes/functions.php';
?>