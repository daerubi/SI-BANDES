<?php

/**
 * System Verification Script
 * Checks all files, links, and functionality
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

$results = [
    'files' => [],
    'links' => [],
    'database' => [],
    'errors' => []
];

echo "<!DOCTYPE html>\n";
echo "<html><head><title>System Verification</title>\n";
echo '<style>
body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
.section { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.success { color: #28a745; }
.error { color: #dc3545; }
.warning { color: #ffc107; }
h1, h2 { color: #333; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
th { background: #f8f9fa; font-weight: bold; }
.badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
.badge-success { background: #28a745; color: white; }
.badge-error { background: #dc3545; color: white; }
.badge-warning { background: #ffc107; color: black; }
</style></head><body>
';

echo "<h1>🔍 SI-BANDES System Verification</h1>\n";
echo '<p>Generated: ' . date('Y-m-d H:i:s') . "</p>\n";

// 1. Check Critical Files
echo "<div class='section'>\n";
echo "<h2>📁 Critical Files Check</h2>\n";
echo "<table>\n";
echo "<tr><th>File</th><th>Status</th><th>Size</th><th>Permissions</th></tr>\n";

$criticalFiles = [
    'index.php',
    'config/database.php',
    'app/Views/login.php',
    'app/Views/register.php',
    'app/Views/verify_otp.php',
    'app/Views/dashboard_admin.php',
    'app/Views/dashboard_user.php',
    'app/Controllers/captcha.php',
    'app/Controllers/usulan_process.php',
    'app/Helpers/whatsapp_helper.php',
    'install/installer.php'
];

foreach ($criticalFiles as $file) {
    $fullPath = __DIR__ . '/' . $file;
    $exists = file_exists($fullPath);
    $size = $exists ? filesize($fullPath) : 0;
    $readable = $exists ? is_readable($fullPath) : false;

    echo "<tr>\n";
    echo '<td>' . htmlspecialchars($file) . "</td>\n";
    echo '<td>' . ($exists ? "<span class='badge badge-success'>✓ EXISTS</span>" : "<span class='badge badge-error'>✗ MISSING</span>") . "</td>\n";
    echo '<td>' . ($exists ? number_format($size) . ' bytes' : 'N/A') . "</td>\n";
    echo '<td>' . ($readable ? "<span class='success'>✓ Readable</span>" : "<span class='error'>✗ Not Readable</span>") . "</td>\n";
    echo "</tr>\n";

    if (!$exists) {
        $results['errors'][] = "Missing file: $file";
    }
}

echo "</table>\n";
echo "</div>\n";

// 2. Check Database Connection
echo "<div class='section'>\n";
echo "<h2>🗄️ Database Connection</h2>\n";

try {
    if (file_exists(__DIR__ . '/config/database.php')) {
        require_once __DIR__ . '/config/database.php';

        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        echo "<p class='success'>✓ Database connection successful</p>\n";
        echo "<ul>\n";
        echo '<li><strong>Host:</strong> ' . DB_HOST . ':' . DB_PORT . "</li>\n";
        echo '<li><strong>Database:</strong> ' . DB_NAME . "</li>\n";
        echo '<li><strong>Prefix:</strong> ' . DB_PREFIX . "</li>\n";
        echo "</ul>\n";

        // Check tables
        echo "<h3>Database Tables</h3>\n";
        echo "<table>\n";
        echo "<tr><th>Table Name</th><th>Rows</th><th>Status</th></tr>\n";

        $expectedTables = [
            'users', 'usulan_bantuan', 'penduduk', 'desa_info',
            'system_config', 'file_uploads', 'notifications',
            'activity_logs', 'api_keys', 'captcha_sessions',
            'cek_bansos_logs', 'cloud_integrations', 'rumah_ibadah'
        ];

        foreach ($expectedTables as $table) {
            $tableName = DB_PREFIX . $table;
            try {
                $stmt = $pdo->query("SELECT COUNT(*) FROM `$tableName`");
                $count = $stmt->fetchColumn();
                echo "<tr>\n";
                echo '<td>' . htmlspecialchars($tableName) . "</td>\n";
                echo '<td>' . number_format($count) . "</td>\n";
                echo "<td><span class='badge badge-success'>✓ OK</span></td>\n";
                echo "</tr>\n";
            } catch (PDOException $e) {
                echo "<tr>\n";
                echo '<td>' . htmlspecialchars($tableName) . "</td>\n";
                echo "<td>N/A</td>\n";
                echo "<td><span class='badge badge-error'>✗ MISSING</span></td>\n";
                echo "</tr>\n";
                $results['errors'][] = "Missing table: $tableName";
            }
        }

        echo "</table>\n";
    } else {
        echo "<p class='error'>✗ Database configuration file not found</p>\n";
        $results['errors'][] = 'Database configuration file missing';
    }
} catch (PDOException $e) {
    echo "<p class='error'>✗ Database connection failed: " . htmlspecialchars($e->getMessage()) . "</p>\n";
    $results['errors'][] = 'Database connection error: ' . $e->getMessage();
}

echo "</div>\n";

// 3. Check PHP Extensions
echo "<div class='section'>\n";
echo "<h2>🔧 PHP Extensions</h2>\n";
echo "<table>\n";
echo "<tr><th>Extension</th><th>Required</th><th>Status</th></tr>\n";

$requiredExtensions = [
    'mysqli' => true,
    'pdo' => true,
    'pdo_mysql' => true,
    'gd' => true,
    'json' => true,
    'mbstring' => true,
    'openssl' => true,
    'curl' => true,
    'zip' => true,
    'fileinfo' => true,
    'exif' => false
];

foreach ($requiredExtensions as $ext => $required) {
    $loaded = extension_loaded($ext);
    echo "<tr>\n";
    echo '<td>' . htmlspecialchars($ext) . "</td>\n";
    echo '<td>' . ($required ? "<span class='badge badge-error'>Required</span>" : "<span class='badge badge-warning'>Optional</span>") . "</td>\n";
    echo '<td>' . ($loaded ? "<span class='badge badge-success'>✓ Loaded</span>" : "<span class='badge badge-error'>✗ Missing</span>") . "</td>\n";
    echo "</tr>\n";

    if ($required && !$loaded) {
        $results['errors'][] = "Missing required extension: $ext";
    }
}

echo "</table>\n";
echo "</div>\n";

// 4. Check Directory Permissions
echo "<div class='section'>\n";
echo "<h2>📂 Directory Permissions</h2>\n";
echo "<table>\n";
echo "<tr><th>Directory</th><th>Exists</th><th>Writable</th></tr>\n";

$directories = [
    'storage',
    'storage/uploads',
    'storage/backups',
    'storage/logs',
    'storage/temp',
    'config'
];

foreach ($directories as $dir) {
    $fullPath = __DIR__ . '/' . $dir;
    $exists = file_exists($fullPath);
    $writable = $exists ? is_writable($fullPath) : false;

    echo "<tr>\n";
    echo '<td>' . htmlspecialchars($dir) . "</td>\n";
    echo '<td>' . ($exists ? "<span class='badge badge-success'>✓ Exists</span>" : "<span class='badge badge-error'>✗ Missing</span>") . "</td>\n";
    echo '<td>' . ($writable ? "<span class='badge badge-success'>✓ Writable</span>" : "<span class='badge badge-error'>✗ Not Writable</span>") . "</td>\n";
    echo "</tr>\n";

    if (!$exists) {
        $results['errors'][] = "Missing directory: $dir";
    } elseif (!$writable) {
        $results['errors'][] = "Directory not writable: $dir";
    }
}

echo "</table>\n";
echo "</div>\n";

// 5. Check View Files
echo "<div class='section'>\n";
echo "<h2>👁️ View Files</h2>\n";
echo "<table>\n";
echo "<tr><th>View File</th><th>Status</th><th>Size</th></tr>\n";

$viewFiles = glob(__DIR__ . '/app/Views/*.php');
foreach ($viewFiles as $file) {
    $basename = basename($file);
    $size = filesize($file);
    echo "<tr>\n";
    echo '<td>' . htmlspecialchars($basename) . "</td>\n";
    echo "<td><span class='badge badge-success'>✓ OK</span></td>\n";
    echo '<td>' . number_format($size) . " bytes</td>\n";
    echo "</tr>\n";
}

echo "</table>\n";
echo "</div>\n";

// 6. Summary
echo "<div class='section'>\n";
echo "<h2>📊 Summary</h2>\n";

$errorCount = count($results['errors']);

if ($errorCount === 0) {
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px;'>\n";
    echo "<h3 style='margin: 0 0 10px 0;'>✅ All Checks Passed!</h3>\n";
    echo "<p style='margin: 0;'>The system is properly configured and ready to use.</p>\n";
    echo "</div>\n";
} else {
    echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 5px;'>\n";
    echo "<h3 style='margin: 0 0 10px 0;'>⚠️ Found " . $errorCount . " Issue(s)</h3>\n";
    echo "<ul style='margin: 10px 0 0 0;'>\n";
    foreach ($results['errors'] as $error) {
        echo '<li>' . htmlspecialchars($error) . "</li>\n";
    }
    echo "</ul>\n";
    echo "</div>\n";
}

echo "</div>\n";

// 7. System Info
echo "<div class='section'>\n";
echo "<h2>ℹ️ System Information</h2>\n";
echo "<ul>\n";
echo '<li><strong>PHP Version:</strong> ' . PHP_VERSION . "</li>\n";
echo '<li><strong>Server Software:</strong> ' . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "</li>\n";
echo '<li><strong>Document Root:</strong> ' . $_SERVER['DOCUMENT_ROOT'] . "</li>\n";
echo '<li><strong>Script Path:</strong> ' . __DIR__ . "</li>\n";
echo '<li><strong>Memory Limit:</strong> ' . ini_get('memory_limit') . "</li>\n";
echo '<li><strong>Upload Max Filesize:</strong> ' . ini_get('upload_max_filesize') . "</li>\n";
echo '<li><strong>Post Max Size:</strong> ' . ini_get('post_max_size') . "</li>\n";
echo '<li><strong>Max Execution Time:</strong> ' . ini_get('max_execution_time') . " seconds</li>\n";
echo "</ul>\n";
echo "</div>\n";

echo "</body></html>\n";
?>
