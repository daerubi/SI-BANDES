<?php
session_start();
clearstatcache();

// 1. Security Check: Prevent re-running installer if already configured
if (file_exists(__DIR__ . '/../config/database.php')) {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sistem Terkunci - SIBANDES</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
            .locked-card { max-width: 500px; width: 100%; border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
            .icon-box { width: 80px; height: 80px; background: #fff5f5; color: #e53e3e; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2.5rem; }
        </style>
    </head>
    <body>
        <div class="card locked-card p-5 text-center">
            <div class="icon-box">
                <i class="fas fa-lock"></i>
            </div>
            <h3 class="fw-bold text-danger">Instalasi Terkunci</h3>
            <p class="text-muted">Aplikasi <strong>SIBANDES</strong> sudah terinstall di server ini.</p>
            <div class="alert alert-warning border-warning">
                <i class="fas fa-exclamation-triangle me-2"></i> <strong>Demi Keamanan:</strong><br>
                Silakan hapus atau ganti nama folder <code>install/</code> di direktori utama website Anda untuk melanjutkan penggunaan aplikasi.
            </div>
            <hr>
            <div class="d-grid gap-2">
                <a href="../" class="btn btn-primary btn-lg rounded-pill shadow-sm">Ke Halaman Dashboard</a>
                <p class="small text-muted mt-3">Sistem terdeteksi melalui file <code>config/database.php</code></p>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

ini_set('display_errors', 0);
error_reporting(0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalasi Premium CMS Bansos Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.3);
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-color: #10b981;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            color: #333;
            background: var(--primary-gradient);
            position: relative;
            overflow-x: hidden;
            padding-bottom: 3rem;
        }

        .bg-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
        }

        .install-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1rem;
            position: relative;
            z-index: 1;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .card-header {
            background: var(--primary-gradient) !important;
            color: white;
            padding: 1.5rem;
            border: none;
        }

        .install-logo {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            color: var(--primary);
            font-size: 3rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
            50% { transform: scale(1.05); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
            100% { transform: scale(1); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin: 2.5rem 0;
            position: relative;
            padding: 0 1rem;
        }

        .step-indicator::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 0;
            right: 0;
            height: 3px;
            background: rgba(255, 255, 255, 0.3);
            z-index: 0;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 1;
            flex: 1;
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: white;
            border: 3px solid rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin: 0 auto 10px;
            color: var(--primary);
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .step.active .step-number {
            background: white;
            border-color: var(--success);
            color: var(--success);
            transform: scale(1.2);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
        }

        .step.completed .step-number {
            background: var(--success);
            border-color: white;
            color: white;
        }

        .step-name {
            font-size: 0.85rem;
            color: white;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s;
            height: 100%;
        }

        .feature-item:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .feature-item i {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            display: block;
        }

        .progress {
            height: 12px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
        }

        .progress-bar {
            background: linear-gradient(90deg, #10b981, #34d399);
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.5);
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.5);
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 0.8rem 1.2rem;
            border: 2px solid #eee;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.1);
        }

        .install-footer {
            text-align: center;
            color: white;
            margin-top: 3rem;
            opacity: 0.8;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="bg-wrapper"></div>
    <div class="install-container">
        <?php
        // Installation steps
        $steps = [
            'welcome' => 'Selamat Datang',
            'requirements' => 'Pengecekan Sistem',
            'database' => 'Konfigurasi Database',
            'admin' => 'Buat Admin',
            'desa' => 'Info Desa',
            'settings' => 'Pengaturan',
            'complete' => 'Selesai'
        ];

        $currentStep = $_GET['step'] ?? 'welcome';
        $currentIndex = array_search($currentStep, array_keys($steps));
        $progress = (($currentIndex + 1) / count($steps)) * 100;

        // Progress bar
        echo '<div class="progress mb-4">';
        echo '<div class="progress-bar" style="width: ' . $progress . '%"></div>';
        echo '</div>';

        // Step indicator
        echo '<div class="step-indicator">';
        $i = 0;
        foreach ($steps as $key => $name) {
            $isActive = ($key === $currentStep);
            $isCompleted = array_search($key, array_keys($steps)) < $currentIndex;
            $class = $isActive ? 'active' : ($isCompleted ? 'completed' : '');

            echo '<div class="step ' . $class . '">';
            echo '<div class="step-number">';
            if ($isCompleted) {
                echo '<i class="fas fa-check"></i>';
            } else {
                echo ($i + 1);
            }
            echo '</div>';
            echo '<div class="step-name">' . $name . '</div>';
            echo '</div>';
            $i++;
        }
        echo '</div>';

        // Render current step
        switch ($currentStep) {
            case 'welcome':
                renderWelcome();
                break;
            case 'requirements':
                renderRequirements();
                break;
            case 'database':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    // Sanitize Inputs
                    $_POST = array_map(function ($v) {
                        return is_string($v) ? trim(strip_tags($v)) : $v;
                    }, $_POST);
                    processDatabase();
                    return;
                }
                renderDatabase();
                break;
            case 'admin':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $_POST = array_map(function ($v) {
                        return is_string($v) ? trim(strip_tags($v)) : $v;
                    }, $_POST);
                    processAdmin();
                    return;
                }
                renderAdmin();
                break;
            case 'desa':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $_POST = array_map(function ($v) {
                        return is_string($v) ? trim(strip_tags($v)) : $v;
                    }, $_POST);
                    processDesa();
                    return;
                }
                renderDesa();
                break;
            case 'settings':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    // Specific sanitization for settings
                    processSettings();
                    return;
                }
                renderSettings();
                break;
            case 'complete':
                renderComplete();
                break;
            case 'manual_config':
                renderManualConfig();
                break;
            default:
                renderWelcome();
        }

        // Functions for each step
        function renderWelcome()
        {
            ?>
            <div class="glass-card" data-aos="fade-up">
                <div class="card-body text-center py-5">
                    <div class="install-logo mb-4">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h1 class="display-4 fw-bold mb-3 text-primary">SiBansos Desa Plus</h1>
                    <p class="lead text-muted mb-5">Sistem Pendataan Bantuan Sosial Berbasis Web & Mobile<br><span class="badge bg-primary px-3 rounded-pill mt-2">v1.0.0 Premium Edition</span></p>

                    <div class="row g-4 text-start">
                        <div class="col-md-4">
                            <div class="feature-item" data-aos="zoom-in" data-aos-delay="100">
                                <i class="fas fa-user-shield text-info"></i>
                                <h5>Keamanan Tinggi</h5>
                                <p class="small opacity-75">Registrasi OTP WhatsApp & Verifikasi Captcha 6 digit untuk login.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-item" data-aos="zoom-in" data-aos-delay="200">
                                <i class="fas fa-map-marked-alt text-success"></i>
                                <h5>GPS Tagging</h5>
                                <p class="small opacity-75">Foto rumah usulan dilengkapi koordinat latitude & longitude otomatis.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-item" data-aos="zoom-in" data-aos-delay="300">
                                <i class="fas fa-cloud-upload-alt text-warning"></i>
                                <h5>Multi Storage</h5>
                                <p class="small opacity-75">Integrasi hingga 10 provider cloud storage populer.</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 col-md-6 mx-auto mt-5">
                        <a href="?step=requirements" class="btn btn-primary btn-lg rounded-pill px-5">
                            <i class="fas fa-rocket me-2"></i> MULAI INSTALASI SEKARANG
                        </a>
                    </div>
                    
                    <div class="mt-4 small text-muted">
                        <i class="fas fa-info-circle me-1"></i> Proses instalasi memerlukan waktu sekitar 2-5 menit.
                    </div>
                </div>
            </div>
            <?php
        }

        function renderRequirements()
        {
            $requirements = checkRequirements();
            $allPassed = true;

            foreach ($requirements as $req) {
                if (!$req['passed'] && $req['required']) {
                    $allPassed = false;
                }
            }
            ?>
            <div class="glass-card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-clipboard-check me-2"></i> Pengecekan Requirements</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="40%">Komponen</th>
                                    <th width="15%">Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($requirements as $req):
                                    $rowClass = $req['passed'] ? 'table-success' : ($req['required'] ? 'table-danger' : 'table-warning');
                                    ?>
                                    <tr class="requirement-row <?php echo $rowClass; ?>">
                                        <td>
                                            <strong><?php echo $req['name']; ?></strong>
                                            <?php if ($req['required']): ?>
                                                <span class="badge bg-danger ms-2">Wajib</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($req['passed']): ?>
                                                <span class="badge bg-success"><i class="fas fa-check"></i> OK</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><i class="fas fa-times"></i> Gagal</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $req['message']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!$allPassed): ?>
                        <div class="alert alert-danger mt-3">
                            <h5><i class="fas fa-exclamation-triangle"></i> Requirements Tidak Terpenuhi</h5>
                            <p class="mb-0">Beberapa komponen wajib belum terpenuhi. Silakan hubungi administrator server untuk
                                menginstall komponen yang diperlukan.</p>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="?step=welcome" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                        <?php if ($allPassed): ?>
                            <a href="?step=database" class="btn btn-primary">
                                Lanjut <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        <?php else: ?>
                            <button class="btn btn-danger" disabled>
                                <i class="fas fa-ban me-2"></i> Tidak Dapat Melanjutkan
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php
        }

        function checkRequirements()
        {
            $requirements = [];

            // PHP Version
            $requirements[] = [
                'name' => 'PHP Version',
                'required' => true,
                'passed' => version_compare(PHP_VERSION, '7.4', '>='),
                'message' => 'Minimal PHP 7.4 (Saat ini: ' . PHP_VERSION . ')'
            ];

            // Extensions
            $extensions = [
                'mysqli' => ['MySQL Database', true],
                'gd' => ['Image Processing', true],
                'json' => ['JSON Support', true],
                'mbstring' => ['Multibyte String', true],
                'openssl' => ['Encryption', true],
                'curl' => ['HTTP Requests', true],
                'zip' => ['Zip Archive', true],
                'fileinfo' => ['File Information', true],
                'exif' => ['EXIF Data', false]
            ];

            foreach ($extensions as $ext => $info) {
                $requirements[] = [
                    'name' => 'Extension: ' . $info[0],
                    'required' => $info[1],
                    'passed' => extension_loaded($ext),
                    'message' => $ext . ' extension ' . (extension_loaded($ext) ? 'terinstall' : 'tidak ditemukan')
                ];
            }

            // Write permissions
            $folders = ['../storage/uploads', '../storage/backups', '../storage/logs', '../storage/temp', '../config'];
            foreach ($folders as $folder) {
                $path = __DIR__ . '/' . $folder;
                $exists = file_exists($path);
                $isWritable = $exists ? is_writable($path) : is_writable(dirname($path));

                $requirements[] = [
                    'name' => 'Permission: ' . basename($folder),
                    'required' => true,
                    'passed' => $isWritable,
                    'message' => 'Folder ' . basename($folder) . ($isWritable ? ' writable' : ' tidak writable')
                ];
            }

            // GD capabilities
            if (extension_loaded('gd')) {
                $gdInfo = gd_info();
                $requirements[] = [
                    'name' => 'GD JPEG Support',
                    'required' => true,
                    'passed' => isset($gdInfo['JPEG Support']) && $gdInfo['JPEG Support'],
                    'message' => 'GD library ' . (isset($gdInfo['JPEG Support']) && $gdInfo['JPEG Support'] ? 'mendukung' : 'tidak mendukung') . ' JPEG'
                ];

                $requirements[] = [
                    'name' => 'GD PNG Support',
                    'required' => true,
                    'passed' => isset($gdInfo['PNG Support']) && $gdInfo['PNG Support'],
                    'message' => 'GD library ' . (isset($gdInfo['PNG Support']) && $gdInfo['PNG Support'] ? 'mendukung' : 'tidak mendukung') . ' PNG'
                ];
            }

            // Memory limit
            $memoryLimit = ini_get('memory_limit');
            $memoryBytes = return_bytes($memoryLimit);
            $requirements[] = [
                'name' => 'PHP Memory Limit',
                'required' => false,
                'passed' => $memoryBytes >= 128 * 1024 * 1024,
                'message' => 'Memory limit: ' . $memoryLimit . ' (Rekomendasi: 128M)'
            ];

            // Upload max filesize
            $uploadMax = ini_get('upload_max_filesize');
            $uploadBytes = return_bytes($uploadMax);
            $requirements[] = [
                'name' => 'Upload Max Filesize',
                'required' => false,
                'passed' => $uploadBytes >= 10 * 1024 * 1024,
                'message' => 'Upload max: ' . $uploadMax . ' (Rekomendasi: 10M)'
            ];

            return $requirements;
        }

        function return_bytes($val)
        {
            $val = trim($val);
            $last = strtolower($val[strlen($val) - 1]);
            $val = (int) $val;
            switch ($last) {
                case 'g':
                    $val *= 1024;
                case 'm':
                    $val *= 1024;
                case 'k':
                    $val *= 1024;
            }
            return $val;
        }

        function renderDatabase()
        {
            ?>
            <div class="glass-card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-database me-2"></i> Konfigurasi Database</h4>
                </div>
                <div class="card-body">
                    <form method="POST" id="databaseForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Database Host *</label>
                                <input type="text" name="db_host" class="form-control" value="localhost" required>
                                <div class="form-text">Biasanya localhost atau 127.0.0.1</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Port Database</label>
                                <input type="number" name="db_port" class="form-control" value="3306">
                                <div class="form-text">Default: 3306 untuk MySQL</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nama Database *</label>
                                <input type="text" name="db_name" class="form-control" value="bansos_desa" required>
                                <div class="form-text">Database harus sudah dibuat</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Prefix Tabel</label>
                                <input type="text" name="db_prefix" class="form-control" value="">
                                <div class="form-text">Opsional, untuk multiple instalasi</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Username Database *</label>
                                <input type="text" name="db_user" class="form-control" value="root" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Password Database</label>
                                <input type="password" name="db_pass" class="form-control">
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <h6><i class="fas fa-info-circle"></i> Informasi Database</h6>
                            <p class="mb-0">Pastikan Anda telah membuat database terlebih dahulu melalui phpMyAdmin atau
                                command line.</p>
                        </div>

                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="create_tables" id="createTables" checked>
                            <label class="form-check-label" for="createTables">
                                Buat tabel database otomatis
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="insert_sample" id="insertSample">
                            <label class="form-check-label" for="insertSample">
                                Masukkan data contoh (untuk testing)
                            </label>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="?step=requirements" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary" id="testDbBtn">
                                <i class="fas fa-database me-2"></i> Test & Lanjut
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                document.getElementById('databaseForm').addEventListener('submit', function (e) {
                    const btn = document.getElementById('testDbBtn');
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Testing...';
                });
            </script>
            <?php
        }

        function processDatabase()
        {
            $dbHost = $_POST['db_host'];
            $dbPort = $_POST['db_port'] ?? '3306';
            $dbName = $_POST['db_name'];
            $dbUser = $_POST['db_user'];
            $dbPass = $_POST['db_pass'];
            $dbPrefix = $_POST['db_prefix'] ?? '';

            try {
                // Render Layout Header manually since we are intercepting the response
                ?>
                <!DOCTYPE html>
                <html lang="id">

                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Instalasi Database - CMS Bansos Desa</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
                    <style>
                        body {
                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            min-height: 100vh;
                            padding: 2rem;
                            font-family: sans-serif;
                        }

                        .card {
                            border-radius: 15px;
                            border: none;
                            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
                        }

                        .log-container {
                            height: 300px;
                            overflow-y: auto;
                            background: #f8f9fa;
                            border-radius: 5px;
                            padding: 10px;
                            font-family: monospace;
                            font-size: 0.9em;
                            border: 1px solid #e9ecef;
                        }

                        .log-item {
                            margin-bottom: 5px;
                            border-bottom: 1px solid #eee;
                            padding-bottom: 3px;
                        }

                        .log-success {
                            color: #198754;
                        }

                        .log-error {
                            color: #dc3545;
                        }

                        .log-info {
                            color: #0d6efd;
                        }
                    </style>
                </head>

                <body>
                    <div class="container" style="max-width: 800px;">
                        <div class="glass-card">
                            <div class="card-header bg-primary text-white p-3">
                                <h4 class="mb-0"><i class="fas fa-cog fa-spin me-2"></i> Menginstall Database...</h4>
                            </div>
                            <div class="card-body p-4">
                                <div class="progress mb-3" style="height: 25px;">
                                    <div id="db-progress" class="progress-bar progress-bar-striped progress-bar-animated"
                                        role="progressbar" style="width: 0%">0%</div>
                                </div>
                                <div id="status-text" class="mb-3 fw-bold text-center text-secondary">Menghubungkan ke
                                    database...</div>
                                <div id="install-log" class="log-container"></div>
                            </div>
                        </div>
                    </div>

                    <script>
                        function log(msg, type = 'info', percent = null) {
                            const list = document.getElementById("install-log");
                            const div = document.createElement("div");
                            div.className = "log-item log-" + type;
                            div.innerHTML = '<i class="fas fa-' + (type == 'success' ? 'check' : 'info-circle') + ' me-2"></i>' + msg;
                            list.appendChild(div);
                            list.scrollTop = list.scrollHeight;

                            if (percent !== null) {
                                document.getElementById("db-progress").style.width = percent + "%";
                                document.getElementById("db-progress").innerText = Math.round(percent) + "%";
                            }
                            if (msg) document.getElementById("status-text").innerText = msg;
                        }
                    </script>
                    <?php
                // Disable buffering and compression
                if (function_exists('apache_setenv')) {
                    @apache_setenv('no-gzip', 1);
                }
                @ini_set('output_buffering', 0);
                @ini_set('zlib.output_compression', 0);
                @ini_set('implicit_flush', 1);

                // Content type header is crucial
                header('Content-Type: text/html; charset=utf-8');
                header('Cache-Control: no-cache, must-revalidate');
                header('X-Accel-Buffering: no');  // Nginx

                while (ob_get_level() > 0) {
                    ob_end_flush();
                }
                ob_implicit_flush(1);

                // Helper for flushing - sends enough data to overflow buffer
                function stream_flush()
                {
                    echo str_pad('<!-- flush -->', 4096);
                    if (function_exists('ob_flush'))
                        @ob_flush();
                    flush();
                }

                stream_flush();  // Initial flush

                // Test connection
                $dsn = "mysql:host=$dbHost;port=$dbPort;charset=utf8mb4";
                $pdo = new PDO($dsn, $dbUser, $dbPass);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                echo "<script>log('Koneksi berhasil!', 'success', 10);</script>";
                stream_flush();

                // Create database if not exists
                echo "<script>log('Membuat database `$dbName`...', 'info', 15);</script>";
                stream_flush();

                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $pdo->exec("USE `$dbName`");

                // Store config in session
                $_SESSION['db_config'] = [
                    'host' => $dbHost,
                    'port' => $dbPort,
                    'name' => $dbName,
                    'user' => $dbUser,
                    'pass' => $dbPass,
                    'prefix' => $dbPrefix
                ];

                // Create tables if requested
                $errorCount = 0;
                if (isset($_POST['create_tables'])) {
                    $errorCount = createTables($pdo, $dbPrefix, true);
                }

                if ($errorCount === 0) {
                    echo "<script>
                                    log('Instalasi Database Selesai!', 'success', 100);
                                    document.getElementById('status-text').innerText = 'Dialihkan ke langkah selanjutnya...';
                                    setTimeout(function(){ window.location = '?step=admin'; }, 2000);
                                </script>";
                } else {
                    echo "<script>
                                    log('Terdapat ' + $errorCount + ' kesalahan saat instalasi. Silakan periksa log di atas.', 'error', 100);
                                    document.getElementById('status-text').innerText = 'Instalasi Selesai dengan Error';
                                    document.getElementById('db-progress').classList.remove('bg-primary');
                                    document.getElementById('db-progress').classList.add('bg-danger');
                                </script>";
                    echo '<div class="alert alert-danger m-3 text-center">
                                    <h4><i class="fas fa-exclamation-triangle"></i> Terjadi Kesalahan</h4>
                                    <p>Terdapat ' . $errorCount . ' error saat membuat tabel database. Silakan periksa log untuk detailnya.</p>
                                    <a href="?step=database" class="btn btn-danger"><i class="fas fa-redo"></i> Ulangi Konfigurasi Database</a>
                                </div>';
                }
                echo '</body></html>';
                exit;
            } catch (Exception $e) {
                // If we are in the middle of streaming, we show error in the stream
                echo "<script>log('ERROR: " . addslashes($e->getMessage()) . "', 'error'); alert('Terjadi kesalahan: " . addslashes($e->getMessage()) . "');</script>";
                echo '<div class="alert alert-danger m-3">' . $e->getMessage() . ' <a href="?step=database" class="btn btn-sm btn-danger">Coba Lagi</a></div>';
                echo '</body></html>';
                exit;
            }
        }

        function createTables($pdo, $prefix, $verbose = false)
        {
            $errors = 0;
            $sqlFile = __DIR__ . '/../app/Database/schema_mysql.sql';
            if (!file_exists($sqlFile)) {
                throw new Exception('File schema_mysql.sql tidak ditemukan di app/Database');
            }

            $sql = file_get_contents($sqlFile);

            // Replace table prefix if provided
            if ($prefix) {
                $sql = str_replace('CREATE TABLE `', 'CREATE TABLE `' . $prefix, $sql);
                $sql = str_replace('REFERENCES `', 'REFERENCES `' . $prefix, $sql);
            }

            // Disable foreign key checks for bulk execution
            $pdo->exec('SET FOREIGN_KEY_CHECKS=0');

            // Split SQL into individual statements
            $statements = explode(';', $sql);
            $total = count($statements);
            $count = 0;

            foreach ($statements as $statement) {
                $statement = trim($statement);
                if (!empty($statement)) {
                    $tableName = '';
                    // Improved regex to handle IF NOT EXISTS and different spacing
                    if (preg_match('/CREATE TABLE\s+(?:IF NOT EXISTS\s+)?`?(\w+)`?/i', $statement, $matches)) {
                        $tableName = $matches[1];
                    }

                    try {
                        $pdo->exec($statement);

                        // Log success if it was a CREATE TABLE statement
                        if ($verbose && $tableName) {
                            $count++;
                            $percent = 15 + (($count / $total) * 85);
                            echo "<script>log('Berhasil membuat tabel: <b>" . $tableName . "</b>', 'success', " . $percent . ');</script>';
                            stream_flush();
                            usleep(50000);
                        }
                        // Optional: Log other statements too for full transparency
                        // else if ($verbose) {
                        //    echo "<script>log('Menjalankan query...', 'info');</script>";
                        //    stream_flush();
                        // }
                    } catch (PDOException $e) {
                        $errors++;
                        // Always log errors in verbose mode
                        if ($verbose) {
                            $errorMsg = $tableName ? "Gagal membuat tabel <b>$tableName</b>" : 'Gagal menjalankan query';
                            $detail = addslashes($e->getMessage());
                            // Capture snippet of query for context
                            $snippet = addslashes(substr($statement, 0, 100));
                            echo "<script>log('$errorMsg: $detail <br><small class=\"text-muted\">$snippet...</small>', 'error');</script>";
                            stream_flush();
                        }
                    }
                }
            }

            // Re-enable foreign key checks
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
            return $errors;
        }

        function renderAdmin()
        {
            ?>
                <div class="glass-card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-user-shield me-2"></i> Buat Akun Administrator</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Nama Lengkap *</label>
                                    <input type="text" name="nama_lengkap" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Username *</label>
                                    <input type="text" name="username" class="form-control" value="Admin" required minlength="4">
                                    <div class="form-text">Default: Admin</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Nomor WhatsApp *</label>
                                    <input type="text" name="nomor_wa" class="form-control" required pattern="[0-9]{10,15}">
                                    <div class="form-text">Format: 628123456789</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Password *</label>
                                    <input type="text" name="password" class="form-control" value="Admin123" required minlength="8"
                                        id="password">
                                    <div class="form-text">Default: Admin123 (Harap ubah setelah login)</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Konfirmasi Password *</label>
                                    <input type="text" name="password_confirm" class="form-control" value="Admin123" required
                                        minlength="8" id="password_confirm">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Email (Opsional)</label>
                                    <input type="email" name="email" class="form-control">
                                </div>
                            </div>

                            <div class="alert alert-warning mt-4">
                                <h6><i class="fas fa-exclamation-triangle"></i> Penting!</h6>
                                <p class="mb-0">Simpan username dan password dengan aman. Anda akan menggunakan kredensial
                                    ini
                                    untuk login sebagai Super Admin.</p>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="?step=database" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Lanjut <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <script>
                    document.querySelector('form').addEventListener('submit', function (e) {
                        const password = document.getElementById('password').value;
                        const confirm = document.getElementById('password_confirm').value;

                        if (password !== confirm) {
                            e.preventDefault();
                            alert('Password dan konfirmasi password tidak cocok!');
                        }
                    });
                </script>
                <?php
        }

        function processAdmin()
        {
            try {
                $dbConfig = $_SESSION['db_config'];
                $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['name']};charset=utf8mb4";
                $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $username = $_POST['username'];
                $password = $_POST['password'];
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $namaLengkap = $_POST['nama_lengkap'];
                $nomorWa = $_POST['nomor_wa'];
                $email = $_POST['email'] ?? null;

                $prefix = $dbConfig['prefix'];

                // Check for duplicate username or email first to show friendly error
                $check = $pdo->prepare("SELECT id FROM {$prefix}users WHERE username = ? OR email = ?");
                $check->execute([$username, $email]);
                if ($check->rowCount() > 0) {
                    throw new Exception('Username atau Email sudah terdaftar! Gunakan yang lain.');
                }

                $stmt = $pdo->prepare("
                    INSERT INTO {$prefix}users 
                    (username, password_hash, nama_lengkap, nomor_wa, email, otp_verified, role, status, desa_id) 
                    VALUES (?, ?, ?, ?, ?, 1, 'super_admin', 'active', 1)
                ");

                $stmt->execute([$username, $passwordHash, $namaLengkap, $nomorWa, $email]);

                $_SESSION['admin_created'] = true;
                echo "<script>window.location.href = '?step=desa';</script>";
                exit;
            } catch (Exception $e) {
                showError('Gagal Membuat Admin', $e->getMessage());
            }
        }

        function renderDesa()
        {
            ?>
                <div class="glass-card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-map-marked-alt me-2"></i> Informasi Desa</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Desa *</label>
                                    <input type="text" name="nama_desa" class="form-control" value="Desa Kronjo" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Kode Desa *</label>
                                    <input type="text" name="kode_desa" class="form-control" value="DESA001" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Kecamatan *</label>
                                    <input type="text" name="kecamatan" class="form-control" value="Kronjo" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Kabupaten *</label>
                                    <input type="text" name="kabupaten" class="form-control" value="Tangerang" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Provinsi *</label>
                                    <input type="text" name="provinsi" class="form-control" value="Banten" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Kode Pos</label>
                                    <input type="text" name="kode_pos" class="form-control" value="15550" pattern="[0-9]{5}">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Alamat Kantor Desa</label>
                                    <textarea name="alamat_kantor" class="form-control" rows="2">Jl. Masjid Baiturrahah No.01 Desa Kronjo</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Telepon</label>
                                    <input type="text" name="telepon" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="pemdeskronjo@gmail.com">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Website</label>
                                    <input type="url" name="website" class="form-control">
                                </div>
                            </div>

                            <div class="alert alert-info mt-4">
                                <h6><i class="fas fa-info-circle"></i> Informasi</h6>
                                <p class="mb-0">Data ini akan digunakan untuk integrasi dengan cekbansos.kemensos.go.id dan
                                    ditampilkan pada dokumen resmi.</p>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="?step=admin" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Lanjut <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php
        }

        function processDesa()
        {
            try {
                $dbConfig = $_SESSION['db_config'];
                $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['name']};charset=utf8mb4";
                $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $prefix = $dbConfig['prefix'];

                // Update desa info
                $stmt = $pdo->prepare("
                    UPDATE {$prefix}desa_info SET
                    kode_desa = ?,
                    nama_desa = ?,
                    kecamatan = ?,
                    kabupaten = ?,
                    provinsi = ?,
                    kode_pos = ?,
                    alamat_kantor = ?,
                    telepon = ?,
                    email = ?,
                    website = ?
                    WHERE id = 1
                ");

                $stmt->execute([
                    $_POST['kode_desa'],
                    $_POST['nama_desa'],
                    $_POST['kecamatan'],
                    $_POST['kabupaten'],
                    $_POST['provinsi'],
                    $_POST['kode_pos'] ?? null,
                    $_POST['alamat_kantor'] ?? null,
                    $_POST['telepon'] ?? null,
                    $_POST['email'] ?? null,
                    $_POST['website'] ?? null
                ]);

                $_SESSION['desa_configured'] = true;
                echo "<script>window.location.href = '?step=settings';</script>";
                exit;
            } catch (Exception $e) {
                showError('Gagal Menyimpan Data Desa', $e->getMessage());
            }
        }

        function renderSettings()
        {
            ?>
                <div class="glass-card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-cog me-2"></i> Pengaturan Sistem</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <h5 class="mb-3">Pengaturan Keamanan</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Panjang Minimum Password</label>
                                    <input type="number" name="password_min_length" class="form-control" value="8" min="6"
                                        max="20">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Maksimum Percobaan Login</label>
                                    <input type="number" name="max_login_attempts" class="form-control" value="5" min="3"
                                        max="10">
                                </div>

                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="captcha_enabled"
                                            id="captchaEnabled" checked>
                                        <label class="form-check-label" for="captchaEnabled">
                                            Aktifkan CAPTCHA pada login
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <h5 class="mb-3">Pengaturan Upload</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Ukuran Maksimum File (MB)</label>
                                    <input type="number" name="file_max_size_mb" class="form-control" value="5" min="1"
                                        max="50">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Kualitas Kompresi Gambar (%)</label>
                                    <input type="number" name="compression_quality" class="form-control" value="85" min="50"
                                        max="100">
                                </div>
                            </div>

                            <h5 class="mb-3">Pengaturan Notifikasi</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-12 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="whatsapp_enabled"
                                            id="whatsappEnabled">
                                        <label class="form-check-label" for="whatsappEnabled">
                                            Aktifkan notifikasi WhatsApp
                                        </label>
                                    </div>
                                    <input type="text" name="whatsapp_api_token" class="form-control mt-2" placeholder="Token Fonnte (Opsional)">
                                </div>

                                <div class="col-md-12 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="sms_enabled"
                                            id="smsEnabled">
                                        <label class="form-check-label" for="smsEnabled">
                                            Aktifkan Jalur SMS
                                        </label>
                                    </div>
                                    <input type="text" name="sms_api_key" class="form-control mt-2" placeholder="API Key SMS (Zenziva/Lainnya - Opsional)">
                                </div>

                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="email_enabled"
                                            id="emailEnabled">
                                        <label class="form-check-label" for="emailEnabled">
                                            Aktifkan notifikasi Email
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle"></i> Catatan</h6>
                                <p class="mb-0">Pengaturan ini dapat diubah kapan saja melalui dashboard admin.</p>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="?step=desa" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Selesaikan Instalasi <i class="fas fa-check ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php
        }

        function processSettings()
        {
            try {
                $dbConfig = $_SESSION['db_config'];
                $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['name']};charset=utf8mb4";
                $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $prefix = $dbConfig['prefix'];

                // Update system config
                $configs = [
                    'password_min_length' => $_POST['password_min_length'],
                    'max_login_attempts' => $_POST['max_login_attempts'],
                    'captcha_enabled' => isset($_POST['captcha_enabled']) ? '1' : '0',
                    'file_max_size' => $_POST['file_max_size_mb'] * 1024 * 1024,
                    'compression_quality' => $_POST['compression_quality'],
                    'whatsapp_api_enabled' => isset($_POST['whatsapp_enabled']) ? '1' : '0',
                    'whatsapp_api_token' => $_POST['whatsapp_api_token'] ?? '',
                    'sms_api_key' => $_POST['sms_api_key'] ?? '',
                    'email_enabled' => isset($_POST['email_enabled']) ? '1' : '0'
                ];

                foreach ($configs as $key => $value) {
                    $stmt = $pdo->prepare("
                        UPDATE {$prefix}system_config 
                        SET config_value = ? 
                        WHERE config_key = ?
                    ");
                    $stmt->execute([$value, $key]);
                }

                // Create config file
                if (!createConfigFile($dbConfig)) {
                    // If failed to write, go to manual config step
                    $contents = generateConfigContent($dbConfig);
                    $_SESSION['manual_config_db'] = $contents['db'];
                    $_SESSION['manual_config_app'] = $contents['app'];
                    echo "<script>window.location.href = '?step=manual_config';</script>";
                    exit;
                }

                $_SESSION['installation_complete'] = true;
                echo "<script>window.location.href = '?step=complete';</script>";
                exit;
            } catch (Exception $e) {
                showError('Gagal Menyimpan Pengaturan', $e->getMessage());
            }
        }

        function generateConfigContent($dbConfig)
        {
            $dbContent = "<?php\n";
            $dbContent .= "// Database Configuration\n";
            $dbContent .= "define('DB_HOST', '{$dbConfig['host']}');\n";
            $dbContent .= "define('DB_PORT', '{$dbConfig['port']}');\n";
            $dbContent .= "define('DB_NAME', '{$dbConfig['name']}');\n";
            $dbContent .= "define('DB_USER', '{$dbConfig['user']}');\n";
            $dbContent .= "define('DB_PASS', '{$dbConfig['pass']}');\n";
            $dbContent .= "define('DB_PREFIX', '{$dbConfig['prefix']}');\n";
            $dbContent .= "define('DB_CHARSET', 'utf8mb4');\n\n";

            $appContent = "<?php\n";
            $appContent .= "// Application Configuration\n";
            $appContent .= "define('APP_NAME', 'SI-BANDES');\n";
            $appContent .= "define('APP_VERSION', '1.0.0');\n";
            $appContent .= "define('APP_URL', 'http://' . \$_SERVER['HTTP_HOST'] . str_replace('/install/installer.php', '', \$_SERVER['PHP_SELF']));\n";
            $appContent .= "define('APP_ENV', 'production');\n";
            $appContent .= "define('APP_DEBUG', false);\n\n";
            $appContent .= "define('ENCRYPTION_KEY', '" . bin2hex(random_bytes(32)) . "');\n";
            $appContent .= "define('SESSION_LIFETIME', 7200);\n\n";
            $appContent .= "define('BASE_PATH', dirname(__DIR__));\n";
            $appContent .= "define('STORAGE_PATH', BASE_PATH . '/storage');\n";
            $appContent .= "define('UPLOAD_PATH', STORAGE_PATH . '/uploads');\n";
            $appContent .= "define('BACKUP_PATH', STORAGE_PATH . '/backups');\n";
            $appContent .= "define('LOG_PATH', STORAGE_PATH . '/logs');\n";
            $appContent .= "define('TEMP_PATH', STORAGE_PATH . '/temp');\n";

            return ['db' => $dbContent, 'app' => $appContent];
        }

        function createConfigFile($dbConfig)
        {
            $contents = generateConfigContent($dbConfig);
            $dbOk = @file_put_contents(__DIR__ . '/../config/database.php', $contents['db']) !== false;
            $appOk = @file_put_contents(__DIR__ . '/../config/app.php', $contents['app']) !== false;
            return $dbOk && $appOk;
        }

        function renderManualConfig()
        {
            ?>
            <div class="glass-card">
                <div class="card-header bg-warning text-dark">
                     <h4 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i> Konfigurasi Manual Diperlukan</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <p class="mb-0">Sistem <strong>gagal membuat file konfigurasi otomatis</strong> karena masalah perizinan (permission) folder pada hosting Anda.</p>
                    </div>
                    
                    <p>Silakan ikuti langkah berikut:</p>
                    <ol>
                        <li>Buka <strong>File Manager</strong> di hosting Anda.</li>
                        <li>Masuk ke folder <code>config</code>.</li>
                        <li>Buat file <code>database.php</code> dan paste kode ini:</li>
                    </ol>
                    <textarea class="form-control font-monospace mb-3" rows="8" readonly onclick="this.select()"><?php echo htmlspecialchars($_SESSION['manual_config_db'] ?? ''); ?></textarea>
                    
                    <ol start="4">
                        <li>Buat file <code>app.php</code> dan paste kode ini:</li>
                    </ol>
                    <textarea class="form-control font-monospace mb-4" rows="8" readonly onclick="this.select()"><?php echo htmlspecialchars($_SESSION['manual_config_app'] ?? ''); ?></textarea>
                    
                    <div class="d-flex justify-content-center">
                        <a href="../" class="btn btn-success btn-lg shadow-sm">
                            <i class="fas fa-check-circle me-2"></i> Saya Sudah Membuat File Tersebut
                        </a>
                    </div>
                </div>
            </div>
            <?php
        }

        function renderComplete()
        {
            ?>
                <div class="glass-card">
                    <div class="card-body text-center py-5">
                        <div class="install-logo mb-4">
                            <i class="fas fa-check"></i>
                        </div>
                        <h1 class="display-5 fw-bold mb-3 text-success">Instalasi Berhasil!</h1>
                        <p class="lead text-muted">CMS Bansos Desa telah berhasil diinstall dan siap digunakan.</p>

                        <div class="alert alert-success mt-4 text-start">
                            <h5><i class="fas fa-info-circle"></i> Informasi Penting</h5>
                            <ul class="mb-0">
                                <li>Database telah dikonfigurasi dan tabel telah dibuat</li>
                                <li>Akun administrator telah dibuat</li>
                                <li>Informasi desa telah disimpan</li>
                                <li>Pengaturan sistem telah dikonfigurasi</li>
                                <li class="text-danger fw-bold">PENTING: Segera ubah password default (Admin123) setelah login!</li>
                            </ul>
                        </div>

                        <div class="alert alert-warning mt-3 text-start">
                            <h5><i class="fas fa-exclamation-triangle"></i> Langkah Selanjutnya</h5>
                            <ol class="mb-0">
                                <li><strong>Hapus folder install</strong> untuk keamanan</li>
                                <li>Login menggunakan kredensial administrator yang telah dibuat</li>
                                <li>Konfigurasi cloud storage (Google Drive, TeraBox, dll)</li>
                                <li>Setup WhatsApp API untuk notifikasi</li>
                                <li>Download dan install aplikasi Android</li>
                            </ol>
                        </div>

                        <div class="row mt-4 g-3">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6><i class="fas fa-desktop"></i> Web Dashboard</h6>
                                        <a href="../" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-sign-in-alt me-2"></i> Login ke Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6><i class="fas fa-mobile-alt"></i> Android App</h6>
                                        <a href="../downloads/app-release.apk" class="btn btn-success btn-sm mt-2">
                                            <i class="fas fa-download me-2"></i> Download APK
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <p class="text-muted">
                                <i class="fas fa-book me-2"></i>
                                Butuh bantuan? Baca <a href="../documentation/" target="_blank">dokumentasi lengkap</a>
                            </p>
                        </div>
                    </div>
                </div>
                <?php
        }

        function showError($title, $message)
        {
            ?>
                <div class="alert alert-danger mt-3 text-start">
                    <?php echo nl2br(htmlspecialchars($message)); ?>
                </div>
                <a href="?step=<?php echo htmlspecialchars($_GET['step'] ?? 'database'); ?>" class="btn btn-primary mt-3">
                    <i class="fas fa-redo me-2"></i> Coba Lagi
                </a>
        </div>
        </div>
        <?php
        }
        ?>
    </div>

    <div class="install-footer">
        <p>SiBansos Desa Plus &copy; 2025 - Premium Installation Wizard</p>
        <p class="small opacity-50">Sistem Pendataan Bantuan Sosial Desa Terpadu</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
</body>

</html>
