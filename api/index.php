<?php

/**
 * CMS Bansos Desa - REST API
 * Version: 1.0.0
 *
 * RESTful API untuk Web & Mobile App
 */

// CORS headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH');
header('Access-Control-Max-Age: 3600');
header('Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With, X-API-Key');

// Handle preflight requests
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/api_errors.log');

// Load configuration
require_once __DIR__ . '/../config/database.php';

/**
 * API Response Helper
 */
class ApiResponse
{
    public static function success($data = null, $message = 'Success', $code = 200)
    {
        http_response_code($code);
        echo json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => time()
        ], JSON_PRETTY_PRINT);
        exit;
    }

    public static function error($message = 'Error', $code = 400, $errors = null)
    {
        http_response_code($code);
        echo json_encode([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => time()
        ], JSON_PRETTY_PRINT);
        exit;
    }

    public static function validationError($errors)
    {
        self::error('Validation failed', 422, $errors);
    }

    public static function unauthorized($message = 'Unauthorized')
    {
        self::error($message, 401);
    }

    public static function forbidden($message = 'Forbidden')
    {
        self::error($message, 403);
    }

    public static function notFound($message = 'Not found')
    {
        self::error($message, 404);
    }
}

/**
 * Database Connection
 */
class Database
{
    private static $instance = null;
    private $connection;

    private function __construct()
    {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $this->connection = new PDO($dsn, DB_USER, DB_PASS);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            ApiResponse::error('Database connection failed', 500);
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->connection;
    }
}

/**
 * JWT Helper
 */
class JWT
{
    private static $secret = ENCRYPTION_KEY;

    public static function encode($payload)
    {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode($payload);

        $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

        $signature = hash_hmac('sha256', $base64UrlHeader . '.' . $base64UrlPayload, self::$secret, true);
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

        return $base64UrlHeader . '.' . $base64UrlPayload . '.' . $base64UrlSignature;
    }

    public static function decode($jwt)
    {
        $tokenParts = explode('.', $jwt);
        if (count($tokenParts) !== 3) {
            return false;
        }

        $header = base64_decode($tokenParts[0]);
        $payload = base64_decode($tokenParts[1]);
        $signatureProvided = $tokenParts[2];

        $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

        $signature = hash_hmac('sha256', $base64UrlHeader . '.' . $base64UrlPayload, self::$secret, true);
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

        if ($base64UrlSignature !== $signatureProvided) {
            return false;
        }

        return json_decode($payload, true);
    }

    public static function verify($jwt)
    {
        $payload = self::decode($jwt);
        if (!$payload) {
            return false;
        }

        if (isset($payload['exp']) && $payload['exp'] < time()) {
            return false;
        }

        return $payload;
    }
}

/**
 * Authentication Middleware
 */
class Auth
{
    public static function check()
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';

        if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            ApiResponse::unauthorized('Token not provided');
        }

        $token = $matches[1];
        $payload = JWT::verify($token);

        if (!$payload) {
            ApiResponse::unauthorized('Invalid or expired token');
        }
        return $payload;
    }

    public static function user()
    {
        $payload = self::check();
        return $payload['user_id'] ?? null;
    }

    public static function role()
    {
        $payload = self::check();
        return $payload['role'] ?? null;
    }
}

/**
 * API Router
 */
class ApiRouter
{
    private $routes = [];
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function get($pattern, $handler)
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post($pattern, $handler)
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    public function put($pattern, $handler)
    {
        $this->addRoute('PUT', $pattern, $handler);
    }

    public function delete($pattern, $handler)
    {
        $this->addRoute('DELETE', $pattern, $handler);
    }

    private function addRoute($method, $pattern, $handler)
    {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }

    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = $_GET['endpoint'] ?? '';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = '#^' . preg_replace('/\{([a-z_]+)\}/', '(?P<$1>[^/]+)', $route['pattern']) . '$#i';

            if (preg_match($pattern, $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                call_user_func($route['handler'], $params);
                return;
            }
        }

        ApiResponse::notFound('Endpoint not found');
    }
}

// Initialize router
$router = new ApiRouter();

// ============================================
// PUBLIC ROUTES
// ============================================

// Health check
$router->get('', function () {
    ApiResponse::success([
        'app' => 'CMS Bansos Desa API',
        'version' => '1.0.0',
        'status' => 'running'
    ]);
});

$router->get('health', function () {
    $db = Database::getInstance();
    try {
        $db->query('SELECT 1');
        ApiResponse::success(['database' => 'connected']);
    } catch (Exception $e) {
        ApiResponse::error('Database connection failed', 500);
    }
});

// Get desa info
$router->get('desa', function () {
    $db = Database::getInstance();
    $stmt = $db->query('SELECT * FROM ' . DB_PREFIX . 'desa_info LIMIT 1');
    $desa = $stmt->fetch();

    if (!$desa) {
        ApiResponse::notFound('Desa info not found');
    }

    // Remove sensitive data
    unset($desa['config_json']);

    ApiResponse::success($desa);
});

// ============================================
// AUTHENTICATION ROUTES
// ============================================

// Login
$router->post('auth/login', function () {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['username']) || !isset($data['password'])) {
        ApiResponse::validationError(['username' => 'Username required', 'password' => 'Password required']);
    }

    $db = Database::getInstance();
    $stmt = $db->prepare('SELECT * FROM ' . DB_PREFIX . "users WHERE username = ? AND status = 'active'");
    $stmt->execute([$data['username']]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($data['password'], $user['password_hash'])) {
        // Update login attempts
        if ($user) {
            $stmt = $db->prepare('UPDATE ' . DB_PREFIX . 'users SET login_attempts = login_attempts + 1, last_attempt = NOW() WHERE id = ?');
            $stmt->execute([$user['id']]);
        }

        ApiResponse::error('Invalid credentials', 401);
    }

    // Check if account is locked
    if ($user['login_attempts'] >= 5) {
        $lastAttempt = strtotime($user['last_attempt']);
        $lockoutTime = 15 * 60;  // 15 minutes

        if (time() - $lastAttempt < $lockoutTime) {
            ApiResponse::error('Account temporarily locked. Try again later.', 403);
        }
    }

    // Reset login attempts
    $stmt = $db->prepare('UPDATE ' . DB_PREFIX . 'users SET login_attempts = 0, last_login = NOW() WHERE id = ?');
    $stmt->execute([$user['id']]);

    // Generate JWT token
    $payload = [
        'user_id' => $user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
        'desa_id' => $user['desa_id'],
        'exp' => time() + SESSION_LIFETIME
    ];

    $token = JWT::encode($payload);

    ApiResponse::success([
        'token' => $token,
        'user' => [
            'id' => $user['id'],
            'uuid' => $user['uuid'],
            'username' => $user['username'],
            'nama_lengkap' => $user['nama_lengkap'],
            'role' => $user['role'],
            'avatar' => $user['avatar_path']
        ]
    ], 'Login successful');
});

// Register
$router->post('auth/register', function () {
    $data = json_decode(file_get_contents('php://input'), true);

    // Validation
    $required = ['username', 'password', 'nama_lengkap', 'nomor_wa'];
    $errors = [];

    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
        }
    }

    if (!empty($errors)) {
        ApiResponse::validationError($errors);
    }

    // Check password length
    if (strlen($data['password']) < 8) {
        ApiResponse::validationError(['password' => 'Password must be at least 8 characters']);
    }

    $db = Database::getInstance();

    // Check if username exists
    $stmt = $db->prepare('SELECT id FROM ' . DB_PREFIX . 'users WHERE username = ?');
    $stmt->execute([$data['username']]);
    if ($stmt->fetch()) {
        ApiResponse::validationError(['username' => 'Username already exists']);
    }

    // Check if nomor_wa exists
    $stmt = $db->prepare('SELECT id FROM ' . DB_PREFIX . 'users WHERE nomor_wa = ?');
    $stmt->execute([$data['nomor_wa']]);
    if ($stmt->fetch()) {
        ApiResponse::validationError(['nomor_wa' => 'WhatsApp number already registered']);
    }

    // Generate OTP
    $otpCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $otpExpires = date('Y-m-d H:i:s', time() + 600);  // 10 minutes

    // Hash password
    $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

    // Insert user
    $stmt = $db->prepare('
        INSERT INTO ' . DB_PREFIX . "users 
        (username, password_hash, nama_lengkap, nomor_wa, email, otp_code, otp_expires, role, status, desa_id) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'user', 'pending', 1)
    ");

    $stmt->execute([
        $data['username'],
        $passwordHash,
        $data['nama_lengkap'],
        $data['nomor_wa'],
        $data['email'] ?? null,
        $otpCode,
        $otpExpires
    ]);

    $userId = $db->lastInsertId();

    // TODO: Send OTP via WhatsApp
    // For now, return OTP in response (remove in production)

    ApiResponse::success([
        'user_id' => $userId,
        'otp_sent' => true,
        'otp_code' => $otpCode  // Remove this in production
    ], 'Registration successful. Please verify OTP.', 201);
});

// Verify OTP
$router->post('auth/verify-otp', function () {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['user_id']) || !isset($data['otp_code'])) {
        ApiResponse::validationError(['user_id' => 'User ID required', 'otp_code' => 'OTP code required']);
    }

    $db = Database::getInstance();
    $stmt = $db->prepare('SELECT * FROM ' . DB_PREFIX . 'users WHERE id = ?');
    $stmt->execute([$data['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        ApiResponse::notFound('User not found');
    }

    if ($user['otp_verified']) {
        ApiResponse::error('OTP already verified');
    }

    if ($user['otp_code'] !== $data['otp_code']) {
        ApiResponse::error('Invalid OTP code', 400);
    }

    if (strtotime($user['otp_expires']) < time()) {
        ApiResponse::error('OTP code expired', 400);
    }

    // Update user
    $stmt = $db->prepare('UPDATE ' . DB_PREFIX . "users SET otp_verified = 1, status = 'active', otp_code = NULL WHERE id = ?");
    $stmt->execute([$user['id']]);

    ApiResponse::success(null, 'OTP verified successfully');
});

// ============================================
// USULAN BANTUAN ROUTES (Protected)
// ============================================

// Get all usulan
$router->get('usulan', function () {
    Auth::check();

    $db = Database::getInstance();
    $userId = Auth::user();
    $role = Auth::role();

    // Admin can see all, user can only see their own
    if (in_array($role, ['super_admin', 'admin', 'operator'])) {
        $stmt = $db->query('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan ORDER BY tanggal_usulan DESC');
    } else {
        $stmt = $db->prepare('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan WHERE user_id = ? ORDER BY tanggal_usulan DESC');
        $stmt->execute([$userId]);
    }

    $usulan = $stmt->fetchAll();

    ApiResponse::success($usulan);
});

// Get single usulan
$router->get('usulan/{id}', function ($params) {
    Auth::check();

    $db = Database::getInstance();
    $stmt = $db->prepare('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan WHERE id = ?');
    $stmt->execute([$params['id']]);
    $usulan = $stmt->fetch();

    if (!$usulan) {
        ApiResponse::notFound('Usulan not found');
    }

    // Check permission
    $userId = Auth::user();
    $role = Auth::role();

    if (!in_array($role, ['super_admin', 'admin', 'operator']) && $usulan['user_id'] != $userId) {
        ApiResponse::forbidden('Access denied');
    }

    ApiResponse::success($usulan);
});

// Create usulan
$router->post('usulan', function () {
    Auth::check();

    $data = $_POST;
    $files = $_FILES;

    // Validation
    $required = ['nama_lengkap', 'nik', 'no_kk', 'jenis_kelamin', 'alamat_lengkap', 'kategori_bantuan'];
    $errors = [];

    foreach ($required as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
        }
    }

    if (!empty($errors)) {
        ApiResponse::validationError($errors);
    }

    // File validation
    $requiredFiles = ['file_ktp', 'file_kk', 'foto_rumah_depan'];
    foreach ($requiredFiles as $fileField) {
        if (!isset($files[$fileField]) || $files[$fileField]['error'] !== UPLOAD_ERR_OK) {
            $errors[$fileField] = ucfirst(str_replace('_', ' ', $fileField)) . ' is required';
        }
    }

    if (!empty($errors)) {
        ApiResponse::validationError($errors);
    }

    // Generate kode usulan
    $kodeUsulan = 'USB-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));

    // Process file uploads
    $uploadedFiles = [];
    $uploadDir = UPLOAD_PATH . '/usulan/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    foreach ($files as $field => $file) {
        if ($file['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = $data['nik'] . '_' . $field . '_' . time() . '.' . $ext;
            $filepath = $uploadDir . $filename;

            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $uploadedFiles[$field] = 'uploads/usulan/' . $filename;
            }
        }
    }

    $db = Database::getInstance();
    $userId = Auth::user();

    // Check for duplicate usulan
    $checkStmt = $db->prepare('SELECT id FROM ' . DB_PREFIX . 'usulan_bantuan WHERE nik = ? AND nama_lengkap = ? AND no_kk = ? LIMIT 1');
    $checkStmt->execute([$data['nik'], $data['nama_lengkap'], $data['no_kk']]);
    if ($checkStmt->fetch()) {
        ApiResponse::error('Usulan dengan NIK, Nama, dan KK tersebut sudah pernah diajukan.', 409);
    }

    // Insert usulan
    $stmt = $db->prepare('
        INSERT INTO ' . DB_PREFIX . "usulan_bantuan 
        (kode_usulan, user_id, nama_lengkap, nik, no_kk, jenis_kelamin, alamat_lengkap, 
         kategori_bantuan, sub_kategori, deskripsi_kebutuhan, file_ktp, file_kk, 
         foto_rumah_depan, foto_rumah_dalam, gps_latitude, gps_longitude, gps_accuracy,
         status, desa_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 1)
    ");

    $stmt->execute([
        $kodeUsulan,
        $userId,
        $data['nama_lengkap'],
        $data['nik'],
        $data['no_kk'],
        $data['jenis_kelamin'],
        $data['alamat_lengkap'],
        $data['kategori_bantuan'],
        $data['sub_kategori'] ?? null,
        $data['deskripsi_kebutuhan'] ?? null,
        $uploadedFiles['file_ktp'],
        $uploadedFiles['file_kk'],
        $uploadedFiles['foto_rumah_depan'],
        $uploadedFiles['foto_rumah_dalam'] ?? null,
        $data['gps_latitude'] ?? null,
        $data['gps_longitude'] ?? null,
        $data['gps_accuracy'] ?? null
    ]);

    $usulanId = $db->lastInsertId();

    ApiResponse::success([
        'id' => $usulanId,
        'kode_usulan' => $kodeUsulan
    ], 'Usulan created successfully', 201);
});

// Update usulan status (Admin only)
$router->put('usulan/{id}/status', function ($params) {
    $user = Auth::check();
    $role = Auth::role();

    if (!in_array($role, ['super_admin', 'admin', 'operator'])) {
        ApiResponse::forbidden('Only admin can update status');
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['status'])) {
        ApiResponse::validationError(['status' => 'Status is required']);
    }

    $db = Database::getInstance();
    $stmt = $db->prepare('UPDATE ' . DB_PREFIX . 'usulan_bantuan SET status = ?, catatan_admin = ? WHERE id = ?');
    $stmt->execute([$data['status'], $data['catatan_admin'] ?? null, $params['id']]);

    ApiResponse::success(null, 'Status updated successfully');
});

// ============================================
// MOBILE APP ROUTES
// ============================================

// Upload location (Mobile)
$router->post('mobile/location', function () {
    Auth::check();

    $data = json_decode(file_get_contents('php://input'), true);

    // TODO: Save to MongoDB
    // For now, just acknowledge

    ApiResponse::success(null, 'Location saved');
});

// Upload photo (Mobile)
$router->post('mobile/photo', function () {
    Auth::check();

    // Handle photo upload with GPS data
    // TODO: Implement photo upload with GPS tagging

    ApiResponse::success(null, 'Photo uploaded');
});

// ============================================
// STATISTICS ROUTES (Admin)
// ============================================

$router->get('stats/dashboard', function () {
    $user = Auth::check();
    $role = Auth::role();

    if (!in_array($role, ['super_admin', 'admin', 'operator'])) {
        ApiResponse::forbidden('Admin access required');
    }

    $db = Database::getInstance();

    // Total usulan
    $stmt = $db->query('SELECT COUNT(*) as total FROM ' . DB_PREFIX . 'usulan_bantuan');
    $totalUsulan = $stmt->fetch()['total'];

    // Usulan by status
    $stmt = $db->query('SELECT status, COUNT(*) as count FROM ' . DB_PREFIX . 'usulan_bantuan GROUP BY status');
    $byStatus = $stmt->fetchAll();

    // Total users
    $stmt = $db->query('SELECT COUNT(*) as total FROM ' . DB_PREFIX . 'users');
    $totalUsers = $stmt->fetch()['total'];

    // Recent usulan
    $stmt = $db->query('SELECT * FROM ' . DB_PREFIX . 'usulan_bantuan ORDER BY tanggal_usulan DESC LIMIT 10');
    $recentUsulan = $stmt->fetchAll();

    ApiResponse::success([
        'total_usulan' => $totalUsulan,
        'by_status' => $byStatus,
        'total_users' => $totalUsers,
        'recent_usulan' => $recentUsulan
    ]);
});

// Run router
try {
    $router->run();
} catch (Exception $e) {
    error_log('API Error: ' . $e->getMessage());
    // echo "Error: " . $e->getMessage();
    ApiResponse::error('Internal server error', 500);
}
