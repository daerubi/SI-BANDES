<?php
session_start();

// 1. Check if installed
clearstatcache();
if (!file_exists(__DIR__ . '/config/database.php')) {
    header('Location: install/');
    exit;
}

require_once __DIR__ . '/config/database.php';

// 2. Simple Router
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// 3. Database Connection (Global)
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "<div style='padding:50px; text-align:center; font-family:sans-serif;'>
            <h2 style='color:#dc3545;'>Koneksi Database Gagal</h2>
            <p>Sistem tidak dapat terhubung ke database. Silakan periksa file <code>config/database.php</code> anda.</p>
            <p style='color:#6c757d; font-size:0.9em;'>Error: " . $e->getMessage() . "</p>
            <a href='install/' style='display:inline-block; margin-top:20px; padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;'>Jalankan Ulang Installer</a>
          </div>";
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

// 4. Auth Check & Helper Functions
$isLoggedIn = isset($_SESSION['user']);
$userRole = $_SESSION['user']['role'] ?? 'guest';

function checkRole($allowedRoles)
{
    global $userRole;
    if (!in_array($userRole, $allowedRoles)) {
        header('Location: ?page=dashboard&error=unauthorized');
        exit;
    }
}

// Logout action
if ($page === 'logout') {
    session_destroy();
    header('Location: ?page=login');
    exit;
}

// Redirect to login if not authenticated (except login/register)
if (!$isLoggedIn && !in_array($page, ['login', 'register', 'cek_bansos', 'captcha'])) {
    header('Location: ?page=login');
    exit;
}

// 5. Login Logic
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $captcha = $_POST['captcha'] ?? '';

    // Validate Captcha
    if (!isset($_SESSION['captcha_text']) || $captcha !== $_SESSION['captcha_text']) {
        $error = 'Kode Captcha salah!';
    } else {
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
    case 'info':
        include __DIR__ . '/app/Views/info.php';
        break;
    case 'dokumentasi':
        include __DIR__ . '/app/Views/dokumentasi.php';
        break;
    case 'profile':
        include __DIR__ . '/app/Views/profile.php';
        break;
    case 'captcha':
        include __DIR__ . '/app/Controllers/captcha.php';
        break;
    default:
        echo "<div style='padding:20px; text-align:center;'><h3>404 Halaman Tidak Ditemukan</h3><a href='?page=dashboard'>Kembali ke Dashboard</a></div>";
}
