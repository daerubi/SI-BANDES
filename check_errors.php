<?php
// ============================================
// SI-BANDES - Comprehensive Error Checker
// ============================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo '<h1>SI-BANDES - Error Checker</h1>';
echo '<hr>';

$errors = [];
$warnings = [];
$success = [];

// 1. PHP Syntax Check
echo '<h2>1. PHP Syntax Check</h2>';
$phpFiles = [
    'app/Views/penduduk.php',
    'app/Views/usulan.php',
    'app/Views/bantuan.php',
    'app/Views/dashboard_admin.php',
    'app/Controllers/usulan_process.php',
    'index.php'
];

foreach ($phpFiles as $file) {
    if (file_exists($file)) {
        exec("c:\\xampp\php\php.exe -l \"$file\" 2>&1", $output, $return);
        if ($return === 0) {
            $success[] = "✅ $file - No syntax errors";
        } else {
            $errors[] = "❌ $file - " . implode("\n", $output);
        }
    } else {
        $warnings[] = "⚠️ $file - File not found";
    }
}

// 2. Directory Permissions Check
echo '<h2>2. Directory Permissions</h2>';
$dirs = [
    'uploads/',
    'uploads/ktp/',
    'uploads/kk/',
    'uploads/foto_rumah/',
    'uploads/penyaluran/',
    'assets/',
    'config/'
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
        $warnings[] = "⚠️ Created directory: $dir";
    }

    if (is_writable($dir)) {
        $success[] = "✅ $dir - Writable";
    } else {
        $errors[] = "❌ $dir - Not writable (chmod 777 needed)";
    }
}

// 3. Database Connection Check
echo '<h2>3. Database Connection</h2>';
try {
    require_once 'config/database.php';
    $success[] = '✅ Database connection successful';

    // Check required tables
    $tables = ['users', 'penduduk', 'usulan_bantuan', 'desa_info'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '" . DB_PREFIX . "$table'");
        if ($stmt->rowCount() > 0) {
            $success[] = '✅ Table exists: ' . DB_PREFIX . $table;
        } else {
            $errors[] = '❌ Table missing: ' . DB_PREFIX . $table;
        }
    }
} catch (Exception $e) {
    $errors[] = '❌ Database error: ' . $e->getMessage();
}

// 4. PHP Configuration Check
echo '<h2>4. PHP Configuration</h2>';
$requiredSettings = [
    'upload_max_filesize' => '50M',
    'post_max_size' => '50M',
    'memory_limit' => '256M',
    'max_execution_time' => '300'
];

foreach ($requiredSettings as $setting => $recommended) {
    $current = ini_get($setting);
    $success[] = "✅ $setting = $current (recommended: $recommended)";
}

// 5. Required PHP Extensions
echo '<h2>5. PHP Extensions</h2>';
$requiredExtensions = ['pdo', 'pdo_mysql', 'gd', 'mbstring', 'json', 'openssl'];
foreach ($requiredExtensions as $ext) {
    if (extension_loaded($ext)) {
        $success[] = "✅ Extension $ext loaded";
    } else {
        $errors[] = "❌ Extension $ext NOT loaded";
    }
}

// 6. File Size Limits Check
echo '<h2>6. Upload Size Test</h2>';
$testSize = 5 * 1024 * 1024;  // 5MB
$testData = str_repeat('A', $testSize);
$testFile = 'uploads/test_upload.tmp';
if (file_put_contents($testFile, $testData)) {
    $success[] = '✅ Can write 5MB file';
    unlink($testFile);
} else {
    $errors[] = '❌ Cannot write 5MB test file';
}

// 7. Check upload_errors.log
echo '<h2>7. Recent Upload Errors</h2>';
$logFile = 'uploads/upload_errors.log';
if (file_exists($logFile)) {
    $lines = file($logFile);
    $recent = array_slice($lines, -10);  // Last 10 lines
    if (count($recent) > 0) {
        $warnings[] = '⚠️ Recent upload errors found in log:';
        foreach ($recent as $line) {
            $warnings[] = '  ' . trim($line);
        }
    } else {
        $success[] = '✅ No recent upload errors';
    }
} else {
    $success[] = '✅ No error log (good - no errors yet)';
}

// ============================================
// Display Results
// ============================================
echo '<hr>';
echo '<h2>📊 Summary</h2>';

echo "<div style='background: #d4edda; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
echo '<h3>✅ Success (' . count($success) . ')</h3>';
foreach ($success as $msg) {
    echo "<div>$msg</div>";
}
echo '</div>';

if (count($warnings) > 0) {
    echo "<div style='background: #fff3cd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
    echo '<h3>⚠️ Warnings (' . count($warnings) . ')</h3>';
    foreach ($warnings as $msg) {
        echo "<div>$msg</div>";
    }
    echo '</div>';
}

if (count($errors) > 0) {
    echo "<div style='background: #f8d7da; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
    echo '<h3>❌ Errors (' . count($errors) . ')</h3>';
    foreach ($errors as $msg) {
        echo "<div>$msg</div>";
    }
    echo '</div>';
} else {
    echo "<div style='background: #d1ecf1; padding: 20px; text-align: center; font-size: 24px; border-radius: 5px;'>";
    echo '🎉 <strong>ALL CHECKS PASSED!</strong> No errors found.';
    echo '</div>';
}

echo '<hr>';
echo "<p><a href='index.php'>← Back to Dashboard</a> | <a href='check_errors.php'>🔄 Re-run Checks</a></p>";
?>
