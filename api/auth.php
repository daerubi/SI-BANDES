<?php
// API Authentication Endpoint
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-API-Key');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Database connection
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Validate API Key
function validateApiKey($apiKey, $pdo)
{
    if (empty($apiKey)) {
        return false;
    }

    $stmt = $pdo->prepare('SELECT id, user_id, is_active FROM ' . DB_PREFIX . 'api_keys WHERE api_key = ? AND is_active = 1');
    $stmt->execute([$apiKey]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        // Update last used timestamp
        $updateStmt = $pdo->prepare('UPDATE ' . DB_PREFIX . 'api_keys SET last_used = NOW() WHERE id = ?');
        $updateStmt->execute([$result['id']]);
        return $result;
    }

    return false;
}

// Generate new API Key
function generateApiKey($userId, $deviceId, $pdo)
{
    // Check if device already has an API key
    $stmt = $pdo->prepare('SELECT api_key FROM ' . DB_PREFIX . 'api_keys WHERE user_id = ? AND device_id = ? AND is_active = 1');
    $stmt->execute([$userId, $deviceId]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        return $existing['api_key'];
    }

    // Generate unique API key
    $apiKey = 'sbds_' . bin2hex(random_bytes(32));

    $insertStmt = $pdo->prepare('INSERT INTO ' . DB_PREFIX . 'api_keys (user_id, device_id, api_key, created_at, last_used) VALUES (?, ?, ?, NOW(), NOW())');
    $insertStmt->execute([$userId, $deviceId, $apiKey]);

    return $apiKey;
}

// Handle API requests
$method = $_SERVER['REQUEST_METHOD'];
$endpoint = $_GET['endpoint'] ?? '';

switch ($endpoint) {
    case 'login':
        if ($method !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';
        $deviceId = $input['device_id'] ?? '';

        if (empty($username) || empty($password) || empty($deviceId)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Missing required fields']);
            exit;
        }

        try {
            $stmt = $pdo->prepare('SELECT * FROM ' . DB_PREFIX . 'users WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password_hash'])) {
                // Generate API key
                $apiKey = generateApiKey($user['id'], $deviceId, $pdo);

                // Update last login
                $pdo->prepare('UPDATE ' . DB_PREFIX . 'users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Login successful',
                    'data' => [
                        'api_key' => $apiKey,
                        'user' => [
                            'id' => $user['id'],
                            'username' => $user['username'],
                            'nama_lengkap' => $user['nama_lengkap'],
                            'role' => $user['role'],
                            'nomor_wa' => $user['nomor_wa']
                        ]
                    ]
                ]);
            } else {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error']);
        }
        break;

    case 'validate':
        $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
        $result = validateApiKey($apiKey, $pdo);

        if ($result) {
            echo json_encode(['success' => true, 'valid' => true, 'user_id' => $result['user_id']]);
        } else {
            http_response_code(401);
            echo json_encode(['success' => false, 'valid' => false, 'message' => 'Invalid API key']);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Endpoint not found']);
        break;
}
