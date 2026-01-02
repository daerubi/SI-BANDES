<?php
session_start();

// 1. Autoloader & Core Setup
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0)
        return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file))
        require $file;
});

clearstatcache();
if (!file_exists(__DIR__ . '/config/database.php')) {
    header('Location: install/installer.php');
    exit;
}

require_once __DIR__ . '/config/database.php';
// Load App Config
if (file_exists(__DIR__ . '/config/app.php')) {
    require_once __DIR__ . '/config/app.php';
} else {
    // Generate default if not exists
    define('APP_NAME', 'SI-BANDES');
    define('APP_VERSION', '1.0.0');
}

// 2. Database Connection (Global)
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo '<div style=\'padding:50px; text-align:center; font-family:sans-serif;\'>
            <h2 style="color:#dc3545;">Koneksi Database Terputus</h2>
            <p>Sistem mengalami kendala teknis saat menghubungkan ke pusat data. Silakan hubungi tim IT atau periksa file konfigurasi database Anda.</p>
            <a href="install/installer.php" style="display:inline-block; margin-top:20px; padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;">Konfigurasi Ulang</a>
          </div>';
    exit;
}

// 3. Auth & Routing Setup
$isLoggedIn = isset($_SESSION['user']);
$userRole = $_SESSION['user']['role'] ?? 'guest';
// Direct guest to login, active user to dashboard as default
$page = $_GET['page'] ?? ($isLoggedIn ? 'dashboard' : 'login');
$action = $_GET['action'] ?? 'index';

// 4. Access Control
$guestPages = ['login', 'register', 'verify_otp', 'cek_bansos', 'captcha', 'berita', 'galeri', 'kontak', 'info'];

// Redirect guest who tries to access protected pages
if (!$isLoggedIn && !in_array($page, $guestPages)) {
    header('Location: index.php?page=login');
    exit;
}

// Redirect logged in user who tries to access login or register
if ($isLoggedIn && in_array($page, ['login', 'register'])) {
    header('Location: index.php?page=dashboard');
    exit;
}

// SECURITY HEADERS
header('X-XSS-Protection: 1; mode=block');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

// CSRF TOKEN GENERATION
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// 5. Auth Helper Functions
function checkRole($allowedRoles)
{
    global $userRole;
    $userRole = $_SESSION['user']['role'] ?? 'guest';
    if (!in_array($userRole, $allowedRoles)) {
        header('Location: index.php?page=dashboard&error=unauthorized');
        exit;
    }
}

// Logout action
if ($page === 'logout') {
    session_destroy();
    header('Location: index.php?page=login&msg=logout');
    exit;
}

// 6. Login Logic
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $captcha = $_POST['captcha'] ?? '';

    // Validate Captcha
    if (!isset($_SESSION['captcha_text']) || $captcha !== $_SESSION['captcha_text']) {
        $error = 'Kode Captcha salah!';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT * FROM ' . DB_PREFIX . 'users WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user'] = $user;
                // Update Last Login
                $pdo->prepare('UPDATE ' . DB_PREFIX . 'users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);
                header('Location: ?page=dashboard');
                exit;
            } else {
                $error = 'Username atau password salah!';
            }
        } catch (PDOException $e) {
            // Log error internally if needed, but show safe message to user
            $error = 'Terjadi kesalahan sistem saat mencoba masuk. Silakan coba beberapa saat lagi.';
        }
    }
}

// 6. Registration Logic (Handled in view)
// if ($page === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
//     require __DIR__ . '/app/Controllers/auth_register.php';
// }

// 7. Usulan Logic
if ($page === 'usulan' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/app/Controllers/usulan_process.php';
}

// 8. Render Views
switch ($page) {
    case 'login':
        include __DIR__ . '/app/Views/login.php';
        break;
    case 'register':
        include __DIR__ . '/app/Views/register.php';
        break;
    case 'cek_bansos':
        include __DIR__ . '/app/Views/cek_bansos.php';
        break;
    case 'dashboard':
        $role = $_SESSION['user']['role'] ?? 'guest';
        if ($role === 'user') {
            include __DIR__ . '/app/Views/dashboard_user.php';
        } else {
            include __DIR__ . '/app/Views/dashboard_admin.php';
        }
        break;
    case 'penduduk':
        checkRole(['super_admin', 'admin', 'operator']);
        include __DIR__ . '/app/Views/penduduk.php';
        break;
    case 'fasilitas':  // New Feature
        checkRole(['super_admin', 'admin', 'operator']);
        include __DIR__ . '/app/Views/fasilitas.php';
        break;
    case 'bantuan':  // For Admin/Operator to view all suggestions
        checkRole(['super_admin', 'admin', 'operator']);
        include __DIR__ . '/app/Views/bantuan.php';
        break;
    case 'usulan':  // For User to submit suggestions
        include __DIR__ . '/app/Views/usulan.php';
        break;
    case 'laporan':
        checkRole(['super_admin', 'admin']);
        include __DIR__ . '/app/Views/laporan.php';
        break;
    case 'pesan':
        checkRole(['super_admin', 'admin']);
        include __DIR__ . '/app/Views/pesan.php';
        break;
    case 'settings':
        checkRole(['super_admin', 'admin']);
        include __DIR__ . '/app/Views/settings.php';
        break;
    case 'system_update':
        checkRole(['super_admin']);
        include __DIR__ . '/app/Views/system_update.php';
        break;
    case 'verify_otp':
        include __DIR__ . '/app/Views/verify_otp.php';
        break;
    case 'berita':
        include __DIR__ . '/app/Views/berita.php';
        break;
    case 'berita_admin':
        checkRole(['super_admin', 'admin', 'operator']);
        include __DIR__ . '/app/Views/berita_admin.php';
        break;
    case 'galeri':
        include __DIR__ . '/app/Views/galeri.php';
        break;
    case 'kontak':
        include __DIR__ . '/app/Views/kontak.php';
        break;
    case 'laporan_usulan':
        checkRole(['super_admin', 'admin', 'operator']);
        include __DIR__ . '/app/Views/laporan_usulan.php';
        break;
    case 'info':
        include __DIR__ . '/app/Views/info.php';
        break;
    case 'dokumentasi':
        include __DIR__ . '/app/Views/dokumentasi.php';
        break;
    case 'dokumentasi_registrasi_cetak':
        include __DIR__ . '/app/Views/dokumentasi_registrasi_cetak.php';
        break;
    case 'profile':
        include __DIR__ . '/app/Views/profile.php';
        break;
    case 'captcha':
        include __DIR__ . '/app/Controllers/captcha.php';
        break;
    default:
        include __DIR__ . '/app/Views/404.php';
}
