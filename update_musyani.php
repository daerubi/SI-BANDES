<?php
require_once __DIR__ . '/config/database.php';
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);

    echo "Updating MUSYANI category...\n";
    $pdo->exec("UPDATE usulan_bantuan SET kategori_bantuan='ekonomi' WHERE nama_lengkap='MUSYANI'");

    echo "Done.\n";
} catch (Exception $e) {
    echo $e->getMessage();
}
