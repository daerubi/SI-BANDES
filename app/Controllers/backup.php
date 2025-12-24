<?php
// Simple Backup Logic for SI-BANDES
// IMPORTANT: This script assumes MySQL/MariaDB usage.

// Check Auth
session_start();
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'super_admin'])) {
    die("Akses Ditolak");
}

require_once __DIR__ . '/../../config/database.php';

$action = $_GET['action'] ?? '';
$backupDir = __DIR__ . '/../../backups/';

if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
    // Secure Directory
    file_put_contents($backupDir . '.htaccess', 'Deny from all');
}

if ($action === 'create') {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $tables = [];
        $result = $pdo->query('SHOW TABLES');
        while ($row = $result->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }

        $sql = "-- CMS BANSOS DESA BACKUP\n-- Date: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $result = $pdo->query('SELECT * FROM ' . $table);
            $numFields = $result->columnCount();

            $sql .= "DROP TABLE IF EXISTS $table;\n";
            $row2 = $pdo->query('SHOW CREATE TABLE ' . $table)->fetch(PDO::FETCH_NUM);
            $sql .= "\n" . $row2[1] . ";\n\n";

            for ($i = 0; $i < $numFields; $i++) {
                while ($row = $result->fetch(PDO::FETCH_NUM)) {
                    $sql .= "INSERT INTO $table VALUES(";
                    for ($j = 0; $j < $numFields; $j++) {
                        $row[$j] = addslashes($row[$j]);
                        $row[$j] = str_replace("\n", "\\n", $row[$j]);
                        if (isset($row[$j])) {
                            $sql .= '"' . $row[$j] . '"';
                        } else {
                            $sql .= '""';
                        }
                        if ($j < ($numFields - 1)) {
                            $sql .= ',';
                        }
                    }
                    $sql .= ");\n";
                }
            }
            $sql .= "\n\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $filename = 'backup_' . date('Y-m-d_His') . '.sql';
        file_put_contents($backupDir . $filename, $sql);

        // Redirect Back
        header('Location: ../../index.php?page=settings&tab=database&msg=created');
        exit;

    } catch (Exception $e) {
        die("Backup Error: " . $e->getMessage());
    }
}

if ($action === 'download' && isset($_GET['file'])) {
    $file = basename($_GET['file']);
    $path = $backupDir . $file;
    if (file_exists($path)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($path) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    } else {
        die("File not found.");
    }
}

if ($action === 'delete' && isset($_GET['file'])) {
    $file = basename($_GET['file']);
    $path = $backupDir . $file;
    if (file_exists($path)) {
        unlink($path);
    }
    header('Location: ../../index.php?page=settings&tab=database&msg=deleted');
    exit;
}

if ($action === 'restore' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['sql_file']) && $_FILES['sql_file']['error'] == 0) {
        $file = $_FILES['sql_file']['tmp_name'];
        $sql = file_get_contents($file);
        
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $pdo->exec($sql);
            header('Location: ../../index.php?page=settings&tab=database&msg=restored');
            exit;
        } catch (Exception $e) {
            die("Restore Failed: " . $e->getMessage());
        }
    } else {
        die("Upload Failed code " . $_FILES['sql_file']['error']);
    }
}
?>
