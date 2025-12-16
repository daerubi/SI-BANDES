<?php
/**
 * CMS BANSOS DESA - PREMIUM INSTALLER
 * Automatic Wizard Installer with Requirements Check
 * Version: 1.0.0
 */

// Start session at the very beginning
session_start();

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/installer_errors.log');

// Configuration
define('INSTALLER_VERSION', '1.0.0');
define('MIN_PHP_VERSION', '7.4.0');
define('BASE_PATH', dirname(__DIR__));

// Helper Functions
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

function checkRequirements()
{
    $requirements = [];

    // PHP Version
    $requirements[] = [
        'name' => 'PHP Version',
        'required' => true,
        'passed' => version_compare(PHP_VERSION, MIN_PHP_VERSION, '>='),
        'current' => PHP_VERSION,
        'expected' => MIN_PHP_VERSION . '+',
        'message' => version_compare(PHP_VERSION, MIN_PHP_VERSION, '>=')
            ? 'PHP version is compatible'
            : 'PHP version too old. Please upgrade to ' . MIN_PHP_VERSION . ' or higher'
    ];

    // Required Extensions
    $extensions = [
        'mysqli' => ['MySQL Database Support', true],
        'gd' => ['Image Processing (GD)', true],
        'json' => ['JSON Support', true],
        'mbstring' => ['Multibyte String Support', true],
        'openssl' => ['OpenSSL for Encryption', true],
        'curl' => ['cURL for HTTP Requests', true],
        'zip' => ['ZIP Archive Support', true],
        'fileinfo' => ['File Information', true],
        'exif' => ['EXIF Data Support', false]
    ];

    foreach ($extensions as $ext => $info) {
        $loaded = extension_loaded($ext);
        $requirements[] = [
            'name' => $info[0],
            'required' => $info[1],
            'passed' => $loaded || !$info[1],
            'current' => $loaded ? 'Installed' : 'Not Installed',
            'expected' => $info[1] ? 'Required' : 'Optional',
            'message' => $loaded ? 'Extension is available' : ($info[1] ? 'Required extension missing' : 'Optional extension not installed')
        ];
    }

    // Folder Permissions
    $folders = ['uploads', 'backups', 'logs', 'temp', 'config'];
    foreach ($folders as $folder) {
        $path = BASE_PATH . '/' . $folder;
        $exists = file_exists($path);

        if (!$exists) {
            @mkdir($path, 0755, true);
            $exists = file_exists($path);
        }

        $writable = $exists && is_writable($path);

        $requirements[] = [
            'name' => 'Folder: ' . $folder,
            'required' => true,
            'passed' => $writable,
            'current' => $writable ? 'Writable' : ($exists ? 'Not Writable' : 'Not Exists'),
            'expected' => 'Writable (755)',
            'message' => $writable ? 'Folder is writable' : 'Folder must be writable (chmod 755)'
        ];
    }

    // PHP Settings
    $memoryLimit = ini_get('memory_limit');
    $memoryBytes = return_bytes($memoryLimit);
    $requirements[] = [
        'name' => 'PHP Memory Limit',
        'required' => false,
        'passed' => $memoryBytes >= 128 * 1024 * 1024,
        'current' => $memoryLimit,
        'expected' => '128M+',
        'message' => $memoryBytes >= 128 * 1024 * 1024 ? 'Memory limit is sufficient' : 'Recommended to increase memory_limit to 128M'
    ];

    $uploadMax = ini_get('upload_max_filesize');
    $uploadBytes = return_bytes($uploadMax);
    $requirements[] = [
        'name' => 'Upload Max Filesize',
        'required' => false,
        'passed' => $uploadBytes >= 10 * 1024 * 1024,
        'current' => $uploadMax,
        'expected' => '10M+',
        'message' => $uploadBytes >= 10 * 1024 * 1024 ? 'Upload limit is sufficient' : 'Recommended to increase upload_max_filesize to 10M'
    ];

    $postMax = ini_get('post_max_size');
    $postBytes = return_bytes($postMax);
    $requirements[] = [
        'name' => 'POST Max Size',
        'required' => false,
        'passed' => $postBytes >= 10 * 1024 * 1024,
        'current' => $postMax,
        'expected' => '10M+',
        'message' => $postBytes >= 10 * 1024 * 1024 ? 'POST size is sufficient' : 'Recommended to increase post_max_size to 10M'
    ];

    // GD Library Capabilities
    if (extension_loaded('gd')) {
        $gdInfo = gd_info();
        $requirements[] = [
            'name' => 'GD JPEG Support',
            'required' => true,
            'passed' => isset($gdInfo['JPEG Support']) && $gdInfo['JPEG Support'],
            'current' => (isset($gdInfo['JPEG Support']) && $gdInfo['JPEG Support']) ? 'Supported' : 'Not Supported',
            'expected' => 'Required',
            'message' => (isset($gdInfo['JPEG Support']) && $gdInfo['JPEG Support']) ? 'JPEG support available' : 'GD library must support JPEG'
        ];

        $requirements[] = [
            'name' => 'GD PNG Support',
            'required' => true,
            'passed' => isset($gdInfo['PNG Support']) && $gdInfo['PNG Support'],
            'current' => (isset($gdInfo['PNG Support']) && $gdInfo['PNG Support']) ? 'Supported' : 'Not Supported',
            'expected' => 'Required',
            'message' => (isset($gdInfo['PNG Support']) && $gdInfo['PNG Support']) ? 'PNG support available' : 'GD library must support PNG'
        ];
    }

    return $requirements;
}

function testDatabaseConnection($host, $port, $user, $pass)
{
    try {
        $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return ['success' => true, 'message' => 'Database connection successful'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function createDatabase($host, $port, $user, $pass, $dbname)
{
    try {
        $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        return ['success' => true, 'message' => 'Database created successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function importSchema($host, $port, $user, $pass, $dbname, $prefix = '')
{
    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $schemaFile = BASE_PATH . '/database/schema_mysql.sql';
        if (!file_exists($schemaFile)) {
            return ['success' => false, 'message' => 'Schema file not found'];
        }

        $sql = file_get_contents($schemaFile);

        // Replace table prefix if provided
        if ($prefix) {
            $sql = str_replace('CREATE TABLE `', 'CREATE TABLE `' . $prefix, $sql);
            $sql = str_replace('REFERENCES `', 'REFERENCES `' . $prefix, $sql);
            $sql = str_replace('INSERT INTO `', 'INSERT INTO `' . $prefix, $sql);
        }

        // Execute SQL
        $pdo->exec($sql);

        return ['success' => true, 'message' => 'Database schema imported successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function createConfigFile($config)
{
    $configContent = "<?php\n";
    $configContent .= "/**\n";
    $configContent .= " * CMS BANSOS DESA - Database Configuration\n";
    $configContent .= " * Auto-generated by installer\n";
    $configContent .= " * Date: " . date('Y-m-d H:i:s') . "\n";
    $configContent .= " */\n\n";
    $configContent .= "// Database Configuration\n";
    $configContent .= "define('DB_HOST', '{$config['host']}');\n";
    $configContent .= "define('DB_PORT', '{$config['port']}');\n";
    $configContent .= "define('DB_NAME', '{$config['name']}');\n";
    $configContent .= "define('DB_USER', '{$config['user']}');\n";
    $configContent .= "define('DB_PASS', '{$config['pass']}');\n";
    $configContent .= "define('DB_PREFIX', '{$config['prefix']}');\n";
    $configContent .= "define('DB_CHARSET', 'utf8mb4');\n\n";
    $configContent .= "// Application Configuration\n";
    $configContent .= "define('APP_NAME', 'CMS Bansos Desa');\n";
    $configContent .= "define('APP_VERSION', '1.0.0');\n";
    $configContent .= "define('APP_ENV', 'production');\n";
    $configContent .= "define('APP_DEBUG', false);\n\n";
    $configContent .= "// Security\n";
    $configContent .= "define('ENCRYPTION_KEY', '" . bin2hex(random_bytes(32)) . "');\n";
    $configContent .= "define('SESSION_LIFETIME', 7200);\n\n";
    $configContent .= "// Paths\n";
    $configContent .= "define('BASE_PATH', dirname(__DIR__));\n";
    $configContent .= "define('UPLOAD_PATH', BASE_PATH . '/uploads');\n";
    $configContent .= "define('BACKUP_PATH', BASE_PATH . '/backups');\n";
    $configContent .= "define('LOG_PATH', BASE_PATH . '/logs');\n";

    $configFile = BASE_PATH . '/config/database.php';
    return file_put_contents($configFile, $configContent) !== false;
}

// Get current step
$step = $_GET['step'] ?? 'welcome';
$steps = ['welcome', 'requirements', 'database', 'admin', 'desa', 'settings', 'complete'];
$currentIndex = array_search($step, $steps);
$progress = (($currentIndex + 1) / count($steps)) * 100;

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step === 'database') {
        $dbConfig = [
            'host' => $_POST['db_host'] ?? 'localhost',
            'port' => $_POST['db_port'] ?? '3306',
            'name' => $_POST['db_name'] ?? 'bansos_desa',
            'user' => $_POST['db_user'] ?? 'root',
            'pass' => $_POST['db_pass'] ?? '',
            'prefix' => $_POST['db_prefix'] ?? ''
        ];

        // Test connection
        $testResult = testDatabaseConnection($dbConfig['host'], $dbConfig['port'], $dbConfig['user'], $dbConfig['pass']);

        if ($testResult['success']) {
            // Create database
            $createResult = createDatabase($dbConfig['host'], $dbConfig['port'], $dbConfig['user'], $dbConfig['pass'], $dbConfig['name']);

            if ($createResult['success']) {
                // Import schema
                if (isset($_POST['create_tables'])) {
                    $importResult = importSchema($dbConfig['host'], $dbConfig['port'], $dbConfig['user'], $dbConfig['pass'], $dbConfig['name'], $dbConfig['prefix']);

                    if (!$importResult['success']) {
                        $_SESSION['error'] = $importResult['message'];
                    }
                }

                // Save config
                $_SESSION['db_config'] = $dbConfig;
                createConfigFile($dbConfig);

                header('Location: ?step=admin');
                exit;
            } else {
                $_SESSION['error'] = $createResult['message'];
            }
        } else {
            $_SESSION['error'] = $testResult['message'];
        }
    }

    if ($step === 'admin') {
        // Validate admin data
        $errors = [];

        if (empty($_POST['username']) || strlen($_POST['username']) < 4) {
            $errors[] = 'Username must be at least 4 characters';
        }

        if (empty($_POST['password']) || strlen($_POST['password']) < 8) {
            $errors[] = 'Password must be at least 8 characters';
        }

        if ($_POST['password'] !== $_POST['password_confirm']) {
            $errors[] = 'Passwords do not match';
        }

        if (empty($errors)) {
            $_SESSION['admin_data'] = [
                'username' => $_POST['username'],
                'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'nama_lengkap' => $_POST['nama_lengkap'],
                'nomor_wa' => $_POST['nomor_wa'],
                'email' => $_POST['email'] ?? null
            ];

            header('Location: ?step=desa');
            exit;
        } else {
            $_SESSION['error'] = implode('<br>', $errors);
        }
    }

    if ($step === 'desa') {
        $_SESSION['desa_data'] = [
            'kode_desa' => $_POST['kode_desa'],
            'nama_desa' => $_POST['nama_desa'],
            'kecamatan' => $_POST['kecamatan'],
            'kabupaten' => $_POST['kabupaten'],
            'provinsi' => $_POST['provinsi'],
            'kode_pos' => $_POST['kode_pos'] ?? null,
            'alamat_kantor' => $_POST['alamat_kantor'] ?? null,
            'telepon' => $_POST['telepon'] ?? null,
            'email' => $_POST['email'] ?? null,
            'website' => $_POST['website'] ?? null
        ];

        header('Location: ?step=settings');
        exit;
    }

    if ($step === 'settings') {
        $_SESSION['settings_data'] = [
            'password_min_length' => $_POST['password_min_length'] ?? 8,
            'max_login_attempts' => $_POST['max_login_attempts'] ?? 5,
            'captcha_enabled' => isset($_POST['captcha_enabled']) ? 1 : 0,
            'file_max_size' => ($_POST['file_max_size_mb'] ?? 5) * 1024 * 1024,
            'compression_quality' => $_POST['compression_quality'] ?? 85,
            'whatsapp_enabled' => isset($_POST['whatsapp_enabled']) ? 1 : 0,
            'email_enabled' => isset($_POST['email_enabled']) ? 1 : 0
        ];

        // Finalize installation
        finalizeInstallation();

        header('Location: ?step=complete');
        exit;
    }
}

function finalizeInstallation()
{
    if (!isset($_SESSION['db_config']))
        return;

    $dbConfig = $_SESSION['db_config'];
    $dsn = "mysql:host={$dbConfig['host']};port={$dbConfig['port']};dbname={$dbConfig['name']};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $prefix = $dbConfig['prefix'];

        // Insert admin user
        if (isset($_SESSION['admin_data'])) {
            $admin = $_SESSION['admin_data'];
            $stmt = $pdo->prepare("
                INSERT INTO {$prefix}users 
                (username, password_hash, nama_lengkap, nomor_wa, email, otp_verified, role, status, desa_id) 
                VALUES (?, ?, ?, ?, ?, 1, 'super_admin', 'active', 1)
            ");
            $stmt->execute([
                $admin['username'],
                $admin['password'],
                $admin['nama_lengkap'],
                $admin['nomor_wa'],
                $admin['email']
            ]);
        }

        // Update desa info
        if (isset($_SESSION['desa_data'])) {
            $desa = $_SESSION['desa_data'];
            $stmt = $pdo->prepare("
                UPDATE {$prefix}desa_info SET
                kode_desa = ?, nama_desa = ?, kecamatan = ?, kabupaten = ?, provinsi = ?,
                kode_pos = ?, alamat_kantor = ?, telepon = ?, email = ?, website = ?
                WHERE id = 1
            ");
            $stmt->execute([
                $desa['kode_desa'],
                $desa['nama_desa'],
                $desa['kecamatan'],
                $desa['kabupaten'],
                $desa['provinsi'],
                $desa['kode_pos'],
                $desa['alamat_kantor'],
                $desa['telepon'],
                $desa['email'],
                $desa['website']
            ]);
        }

        // Update system config
        if (isset($_SESSION['settings_data'])) {
            $settings = $_SESSION['settings_data'];
            foreach ($settings as $key => $value) {
                $stmt = $pdo->prepare("UPDATE {$prefix}system_config SET config_value = ? WHERE config_key = ?");
                $stmt->execute([$value, $key]);
            }
        }

        // Create .env file
        if (!file_exists(BASE_PATH . '/.env')) {
            copy(BASE_PATH . '/.env.example', BASE_PATH . '/.env');
        }

    } catch (PDOException $e) {
        $_SESSION['error'] = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalasi CMS Bansos Desa - Wizard Installer</title>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            padding: 2rem 1rem;
        }

        .install-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            margin-bottom: 2rem;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .install-header {
            text-align: center;
            color: white;
            margin-bottom: 3rem;
        }

        .install-logo {
            width: 100px;
            height: 100px;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            border: 3px solid var(--glass-border);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .install-logo i {
            font-size: 3rem;
            color: white;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .progress {
            height: 8px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.2);
            margin-bottom: 2rem;
        }

        .progress-bar {
            background: linear-gradient(90deg, var(--success), #34d399);
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin: 2rem 0;
            position: relative;
            padding: 0 1rem;
        }

        .step-indicator::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(255, 255, 255, 0.2);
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
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin: 0 auto 10px;
            color: white;
            transition: all 0.3s;
        }

        .step.active .step-number {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-color: white;
            transform: scale(1.15);
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.5);
        }

        .step.completed .step-number {
            background: var(--success);
            border-color: white;
        }

        .step-name {
            font-size: 0.85rem;
            color: white;
            font-weight: 500;
            opacity: 0.8;
        }

        .step.active .step-name {
            opacity: 1;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            padding: 0.75rem;
        }

        .form-control:focus,
        .form-select:focus {
            background: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-label {
            color: white;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .btn-custom {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.6);
            color: white;
        }

        .btn-secondary-custom {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-secondary-custom:hover {
            background: white;
            color: var(--primary);
        }

        .requirements-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }

        .requirements-table th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            font-weight: 600;
            padding: 1rem;
        }

        .requirements-table td {
            padding: 0.75rem 1rem;
        }

        .badge-success {
            background: var(--success);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.85rem;
        }

        .badge-danger {
            background: var(--danger);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.85rem;
        }

        .badge-warning {
            background: var(--warning);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.85rem;
        }

        .alert-custom {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            color: white;
            padding: 1.5rem;
        }

        @media (max-width: 768px) {
            .step-name {
                font-size: 0.7rem;
            }

            .step-number {
                width: 40px;
                height: 40px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>
    <div class="install-container">
        <!-- Header -->
        <div class="install-header" data-aos="fade-down">
            <div class="install-logo">
                <i class="fas fa-hands-helping"></i>
            </div>
            <h1>CMS Bansos Desa</h1>
            <p class="subtitle">Wizard Installer v<?php echo INSTALLER_VERSION; ?></p>
        </div>

        <!-- Progress Bar -->
        <div class="progress" data-aos="fade-up">
            <div class="progress-bar" style="width: <?php echo $progress; ?>%"></div>
        </div>

        <!-- Step Indicator -->
        <div class="step-indicator" data-aos="fade-up" data-aos-delay="100">
            <?php
            $stepNames = [
                'welcome' => 'Welcome',
                'requirements' => 'Check',
                'database' => 'Database',
                'admin' => 'Admin',
                'desa' => 'Desa',
                'settings' => 'Settings',
                'complete' => 'Done'
            ];

            $i = 0;
            foreach ($steps as $s) {
                $isActive = ($s === $step);
                $isCompleted = array_search($s, $steps) < $currentIndex;
                $class = $isActive ? 'active' : ($isCompleted ? 'completed' : '');

                echo '<div class="step ' . $class . '">';
                echo '<div class="step-number">';
                if ($isCompleted) {
                    echo '<i class="fas fa-check"></i>';
                } else {
                    echo ($i + 1);
                }
                echo '</div>';
                echo '<div class="step-name">' . $stepNames[$s] . '</div>';
                echo '</div>';
                $i++;
            }
            ?>
        </div>

        <!-- Error Messages -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-custom" data-aos="fade-up">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Content -->
        <?php
        switch ($step) {
            case 'welcome':
                include 'steps/welcome.php';
                break;
            case 'requirements':
                include 'steps/requirements.php';
                break;
            case 'database':
                include 'steps/database.php';
                break;
            case 'admin':
                include 'steps/admin.php';
                break;
            case 'desa':
                include 'steps/desa.php';
                break;
            case 'settings':
                include 'steps/settings.php';
                break;
            case 'complete':
                include 'steps/complete.php';
                break;
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out',
            once: true
        });
    </script>
</body>

</html>