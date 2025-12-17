<?php
session_start();
ini_set('display_errors', 0);
define('ROOT_PATH', __DIR__);

// Handle actions
$action = $_GET['action'] ?? 'index';
$message = '';

if ($action === 'generate_zip') {
    $dbHost = $_POST['db_host'] ?? 'localhost';
    $dbUser = $_POST['db_user'] ?? '';
    $dbPass = $_POST['db_pass'] ?? '';
    $dbName = $_POST['db_name'] ?? '';
    $appUrl = $_POST['app_url'] ?? 'http://your-domain.com';

    // 1. Create temporary config file
    $configContent = "<?php\n";
    $configContent .= "// KONFIGURASI PRODUCTION UNTUK HOSTING GRATIS\n";
    $configContent .= "define('DB_HOST', '$dbHost');\n";
    $configContent .= "define('DB_PORT', '3306');\n";
    $configContent .= "define('DB_NAME', '$dbName');\n";
    $configContent .= "define('DB_USER', '$dbUser');\n";
    $configContent .= "define('DB_PASS', '$dbPass');\n";
    $configContent .= "define('DB_PREFIX', 'kb_');\n";
    $configContent .= "define('DB_CHARSET', 'utf8mb4');\n\n";
    $configContent .= "define('APP_NAME', 'CMS Bansos Desa');\n";
    $configContent .= "define('APP_VERSION', '1.0.0');\n";
    $configContent .= "define('APP_ENV', 'production');\n";
    $configContent .= "define('APP_DEBUG', false);\n\n";
    $configContent .= "// Security Keys (Generated Automatically)\n";
    $configContent .= "define('ENCRYPTION_KEY', '" . bin2hex(random_bytes(32)) . "');\n";
    $configContent .= "define('SESSION_LIFETIME', 7200);\n\n";
    $configContent .= "// Paths\n";
    $configContent .= "define('BASE_PATH', dirname(__DIR__));\n";
    $configContent .= "define('UPLOAD_PATH', BASE_PATH . '/uploads');\n";
    $configContent .= "define('BACKUP_PATH', BASE_PATH . '/backups');\n";
    $configContent .= "define('LOG_PATH', BASE_PATH . '/logs');\n";

    // 2. Create ZIP
    $zipName = 'siap-online-' . date('Ymd-His') . '.zip';
    $zipPath = ROOT_PATH . '/' . $zipName;
    
    $zip = new ZipArchive();
    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
        
        // Add custom config
        $zip->addFromString('config/database.php', $configContent);
        
        // Add index.php (and ensure it's not the install one if different)
        // We use the root index.php
        
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(ROOT_PATH, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        $excludes = [
            '.git', '.agent', '.vscode', 'node_modules', 
            'siapkan_online.php', 'create_deploy_zip.php',
            'composer.phar', 'composer.lock', 'package.json',
            '.env', '.env.example', 'deploy.bat', 'deploy.ps1',
            'tests', 'install' // We exclude install folder for safety in production!
        ];

        foreach ($files as $name => $file) {
            if (!$file->isFile()) continue;

            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen(ROOT_PATH) + 1);
            $relativePath = str_replace('\\', '/', $relativePath);

            // Skip if matches excludes
            $skip = false;
            foreach ($excludes as $exc) {
                if (stripos($relativePath, $exc) !== false) {
                    $skip = true;
                    break;
                }
            }
            if (basename($filePath) == $zipName) $skip = true;
            
            // Skip config/database.php because we added a custom one
            if ($relativePath === 'config/database.php') $skip = true;

            if (!$skip) {
                $zip->addFile($filePath, $relativePath);
            }
        }
        
        // Ensure uploads folder exists but is empty (except .gitkeep)
        $zip->addEmptyDir('uploads');
        $zip->addFromString('uploads/.gitkeep', '');

        $zip->close();
        
        $downloadLink = $zipName;
        $message = "File berhasil dibuat! Silakan download <a href='$downloadLink' class='fw-bold'>$zipName</a>";
    } else {
        $message = "Gagal membuat ZIP file.";
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siapkan Online - Helper Hosting Gratis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .hero { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 3rem 0; margin-bottom: 2rem; }
        .step-card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: transform 0.2s; height: 100%; }
        .step-card:hover { transform: translateY(-5px); }
        .icon-box { width: 60px; height: 60px; background: #e3f2fd; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; color: #1e88e5; font-size: 1.5rem; }
    </style>
</head>
<body>

<div class="hero text-center">
    <div class="container">
        <h1><i class="fas fa-rocket me-2"></i> Siapkan Online</h1>
        <p class="lead">Panduan & Tools untuk Hosting Gratis (InfinityFree, ByteHost, dll)</p>
    </div>
</div>

<div class="container pb-5">

    <?php if($message): ?>
    <div class="alert alert-success shadow-sm mb-4">
        <i class="fas fa-check-circle me-2"></i> <?php echo $message; ?>
    </div>
    <?php endif; ?>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="step-card card p-4">
                <div class="icon-box"><i class="fas fa-database"></i></div>
                <h5>1. Buat Database di Hosting</h5>
                <p class="text-muted small">Login ke Panel Hosting Anda (cPanel/VistaPanel) dan buat database MySQL baru.</p>
                <div class="alert alert-info py-2 small">
                    <strong>Catat:</strong><br>
                    - MySQL Host (misal: sql302.epizy.com)<br>
                    - MySQL User (misal: epiz_33000_...)<br>
                    - MySQL Pass (password akun hosting)<br>
                    - MySQL DB Name (misal: epiz_33000_bansos)
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="step-card card p-4">
                <div class="icon-box"><i class="fas fa-file-archive"></i></div>
                <h5>2. Generate File Project</h5>
                <p class="text-muted small">Gunakan form di bawah ini untuk membuat file ZIP yang sudah terkonfigurasi otomatis.</p>
                <a href="#generate" class="btn btn-primary btn-sm w-100 mt-auto">Mulai Generate</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="step-card card p-4">
                <div class="icon-box"><i class="fas fa-upload"></i></div>
                <h5>3. Upload & Import</h5>
                <p class="text-muted small">Upload file ZIP ke folder <code>htdocs</code> dan import database SQL via phpMyAdmin.</p>
            </div>
        </div>
    </div>

    <div class="row justify-content-center" id="generate">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-white p-4 border-bottom-0">
                    <h4 class="mb-0">Konfigurasi & Download</h4>
                </div>
                <div class="card-body p-4 pt-0">
                    <form method="POST" action="?action=generate_zip">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Database Host (Dari Hosting)</label>
                                <input type="text" name="db_host" class="form-control" placeholder="cth: sql302.infinityfree.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Database User</label>
                                <input type="text" name="db_user" class="form-control" placeholder="cth: epiz_34289123" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Database Name</label>
                                <input type="text" name="db_name" class="form-control" placeholder="cth: epiz_34289123_bansos" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Database Password</label>
                                <input type="text" name="db_pass" class="form-control" placeholder="Password hosting Anda" required>
                                <div class="form-text text-muted">Password ini akan disimpan langsung ke dalam file config di dalam ZIP.</div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-download me-2"></i> Download Siap Upload (.zip)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <h4>Apa yang harus dilakukan setelah download?</h4>
        <div class="accordion" id="accordionExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        Langkah 1: Upload File
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Buka File Manager (atau FileZilla) di hosting Anda. Masuk ke folder <code>htdocs</code>. Hapus semua file bawaan (jika ada), lalu <strong>Upload</strong> file ZIP yang baru saja Anda download. Kemudian <strong>Ekstrak</strong> file tersebut disana.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                        Langkah 2: Import Database
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Buka menu <strong>phpMyAdmin</strong> di panel hosting. Pilih database yang sudah Anda buat. Klik tab <strong>Import</strong>, lalu upload file SQL database Anda (Anda perlu export database lokal Anda dulu dari phpMyAdmin lokal ke file .sql).
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
