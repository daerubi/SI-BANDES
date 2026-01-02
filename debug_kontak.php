<?php
// debug_kontak.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/database.php';
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Mock session and variables
    $userRole = 'admin';  // Testing as admin
    if (!defined('DB_PREFIX'))
        define('DB_PREFIX', '');

    echo "Testing kontak_controller.php...\n";
    include __DIR__ . '/app/Controllers/kontak_controller.php';
    echo "Controller loaded successfully.\n";

    echo 'isAdmin: ' . ($isAdmin ? 'TRUE' : 'FALSE') . "\n";
    echo 'kontakItems count: ' . count($kontakItems) . "\n";

    // Test public view variables
    $userRole = 'guest';
    include __DIR__ . '/app/Controllers/kontak_controller.php';
    echo "Public view values check...\n";
    echo 'isAdmin: ' . ($isAdmin ? 'TRUE' : 'FALSE') . "\n";
} catch (Exception $e) {
    echo 'CRASH: ' . $e->getMessage() . "\n";
    echo 'File: ' . $e->getFile() . ' Line: ' . $e->getLine() . "\n";
}
