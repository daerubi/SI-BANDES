<?php
// integrity.php - Advanced Diagnostic Tool for SiBansos
session_start();

define('BASE_PATH', __DIR__);
$errors = [];
$warnings = [];
$success = [];

// 1. Check Directory & Permissions
$directories = [
    'app' => false,
    'assets' => false,
    'config' => true,
    'storage/uploads' => true,
    'storage/logs' => true,
    'storage/backups' => true,
    'storage/temp' => true,
    'api' => false
];

foreach ($directories as $dir => $mustBeWritable) {
    if (!is_dir(BASE_PATH . '/' . $dir)) {
        $errors[] = "Folder MISSING: <strong>$dir</strong>";
    } elseif ($mustBeWritable && !is_writable(BASE_PATH . '/' . $dir)) {
        $warnings[] = "Folder NOT WRITABLE: <strong>$dir</strong> (CHMOD 755 or 777 required)";
    } else {
        $success[] = "Folder OK: $dir";
    }
}

// 2. Check PHP extensions
$extensions = ['mysqli', 'pdo_mysql', 'gd', 'json', 'mbstring', 'curl', 'zip', 'fileinfo'];
foreach ($extensions as $ext) {
    if (!extension_loaded($ext)) {
        $errors[] = "PHP Extension MISSING: <strong>$ext</strong>";
    } else {
        $success[] = "PHP Extension OK: $ext";
    }
}

// 3. Check Critical Files
$files = ['index.php', 'install/installer.php', '.htaccess'];
foreach ($files as $file) {
    if (!file_exists(BASE_PATH . '/' . $file)) {
        $errors[] = "Critical File MISSING: <strong>$file</strong>";
    }
}

// 4. Check Config & Database
$isInstalled = file_exists(BASE_PATH . '/config/database.php');
if ($isInstalled) {
    require_once BASE_PATH . '/config/database.php';
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_TIMEOUT => 5]);
        $success[] = 'Database Connection: <strong>CONNECTED</strong>';
    } catch (PDOException $e) {
        $errors[] = 'Database Configuration Error: <strong>' . $e->getMessage() . '</strong>';
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Integrity Check - SiBansos Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; padding: 40px 0; }
        .card { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .success-item { color: #198754; font-size: 0.9em; }
        .warning-item { color: #fd7e14; }
        .error-item { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
<div class="container" style="max-width: 800px;">
    <div class="card">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">System Integrity Diagnostics</h4>
            <span class="badge <?php echo $isInstalled ? 'bg-success' : 'bg-warning'; ?>">
                <?php echo $isInstalled ? 'Installed' : 'Ready to Install'; ?>
            </span>
        </div>
        <div class="card-body">
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <h5><i class="fas fa-times-circle"></i> Masalah Ditemukan (Kritis)</h5>
                    <ul class="mb-0">
                        <?php foreach ($errors as $err) echo "<li class='error-item'>$err</li>"; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (!empty($warnings)): ?>
                <div class="alert alert-warning">
                    <h5><i class="fas fa-exclamation-triangle"></i> Peringatan</h5>
                    <ul class="mb-0">
                        <?php foreach ($warnings as $warn) echo "<li class='warning-item'>$warn</li>"; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (empty($errors) && empty($warnings)): ?>
                <div class="alert alert-success">
                    <h5 class="mb-0"><i class="fas fa-check-circle"></i> Sistem Sempurna! Semua pengecekan integritas berhasil.</h5>
                </div>
            <?php endif; ?>

            <div class="mt-4">
                <h6>Detail Pengecekan Berhasil:</h6>
                <div class="p-3 bg-light rounded" style="max-height: 200px; overflow-y: auto;">
                    <?php foreach ($success as $msg) echo "<div class='success-item'><i class='fas fa-check me-2'></i> $msg</div>"; ?>
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <?php if ($isInstalled): ?>
                    <a href="index.php" class="btn btn-primary btn-lg">Buka Website</a>
                <?php else: ?>
                    <a href="install/installer.php" class="btn btn-success btn-lg">Mulai Instalasi Baru</a>
                <?php endif; ?>
                <button onclick="window.location.reload()" class="btn btn-outline-secondary btn-sm">Refresh Diagnostik</button>
            </div>
        </div>
        <div class="card-footer text-center text-muted small">
            PHP <?php echo PHP_VERSION; ?> | <?php echo $_SERVER['SERVER_SOFTWARE']; ?>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
