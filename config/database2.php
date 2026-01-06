<?php
// Database Configuration
define('DB_HOST', 'sql211.infinityfree.com');
define('DB_PORT', '3306');
define('DB_NAME', 'if0_40693990_bansos_desa');
define('DB_USER', 'if0_40693990');
define('DB_PASS', 'Daerubi1234');
define('DB_PREFIX', '');
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'CMS Bansos Desa');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'production');
define('APP_DEBUG', false);

// Security
define('ENCRYPTION_KEY', 'bd2cea1a1805b089fd5c998a265ac94daa383fbca45327827c94e81626ee8581');
define('SESSION_LIFETIME', 7200);

// Paths
define('BASE_PATH', dirname(__DIR__));
define('STORAGE_PATH', BASE_PATH . '/storage');
define('UPLOAD_PATH', STORAGE_PATH . '/uploads');
define('BACKUP_PATH', STORAGE_PATH . '/backups');
define('LOG_PATH', STORAGE_PATH . '/logs');
define('TEMP_PATH', STORAGE_PATH . '/temp');
