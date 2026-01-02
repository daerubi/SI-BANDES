<?php
// Enhanced Backup Logic for SI-BANDES
// Supports: Database Only (.sql) and Full Application (.zip)

session_start();
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'super_admin'])) {
    die('Akses Ditolak');
}

require_once __DIR__ . '/../../config/database.php';

$action = $_GET['action'] ?? '';
$backupDir = __DIR__ . '/../../backups/';

if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
    file_put_contents($backupDir . '.htaccess', 'Deny from all');
}

// Function to generate SQL backup string
function getDatabaseDump($pdo)
{
    $tables = [];
    $result = $pdo->query('SHOW TABLES');
    while ($row = $result->fetch(PDO::FETCH_NUM)) {
        $tables[] = $row[0];
    }

    $sql = "-- SI-BANDES DATABASE BACKUP\n-- Date: " . date('Y-m-d H:i:s') . "\n\n";
    $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

    foreach ($tables as $table) {
        $res = $pdo->query('SELECT * FROM ' . $table);
        $numFields = $res->columnCount();

        $sql .= "DROP TABLE IF EXISTS $table;\n";
        $row2 = $pdo->query('SHOW CREATE TABLE ' . $table)->fetch(PDO::FETCH_NUM);
        $sql .= "\n" . $row2[1] . ";\n\n";

        while ($row = $res->fetch(PDO::FETCH_NUM)) {
            $sql .= "INSERT INTO $table VALUES(";
            for ($j = 0; $j < $numFields; $j++) {
                if (isset($row[$j])) {
                    $val = addslashes($row[$j]);
                    $val = str_replace("\n", '\n', $val);
                    $sql .= '"' . $val . '"';
                } else {
                    $sql .= 'NULL';
                }
                if ($j < ($numFields - 1)) {
                    $sql .= ',';
                }
            }
            $sql .= ");\n";
        }
        $sql .= "\n\n";
    }
    $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
    return $sql;
}

if ($action === 'create' || $action === 'full') {
    set_time_limit(300);  // 5 minutes for large files
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = getDatabaseDump($pdo);

        if ($action === 'create') {
            $filename = 'db_backup_' . date('Y-m-d_His') . '.sql';
            file_put_contents($backupDir . $filename, $sql);
            header('Location: ../../index.php?page=settings&tab=database&msg=created');
        } else {
            // FULL BACKUP (ZIP)
            if (!class_exists('ZipArchive')) {
                die('Error: ZipArchive extension tidak aktif di hosting ini.');
            }

            $zipName = 'full_backup_' . date('Y-m-d_His') . '.zip';
            $zipPath = $backupDir . $zipName;
            $zip = new ZipArchive();

            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                $rootPath = realpath(__DIR__ . '/../../');

                // 1. Add DB Dump
                $zip->addFromString('database_dump.sql', $sql);

                // 2. Add Files
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($rootPath),
                    RecursiveIteratorIterator::LEAVES_ONLY
                );

                foreach ($files as $name => $file) {
                    if (!$file->isDir()) {
                        $filePath = $file->getRealPath();
                        $relativePath = substr($filePath, strlen($rootPath) + 1);

                        // Exclude backups, .git, and current zip being created
                        if (strpos($relativePath, 'backups') === 0 ||
                                strpos($relativePath, '.git') === 0 ||
                                $relativePath === $zipName) {
                            continue;
                        }

                        $zip->addFile($filePath, $relativePath);
                    }
                }
                $zip->close();
                header('Location: ../../index.php?page=settings&tab=database&msg=full_created');
            } else {
                throw new Exception('Gagal membuat file ZIP.');
            }
        }
        exit;
    } catch (Exception $e) {
        die('Backup Error: ' . $e->getMessage());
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
        die('File tidak ditemukan.');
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
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $pdo->exec($sql);
            header('Location: ../../index.php?page=settings&tab=database&msg=restored');
            exit;
        } catch (Exception $e) {
            die('Restore Failed: ' . $e->getMessage());
        }
    } else {
        die('Upload Failed code ' . $_FILES['sql_file']['error']);
    }
}
?>
