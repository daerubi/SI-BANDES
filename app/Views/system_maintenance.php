<?php
// app/Views/system_maintenance.php
// System Maintenance, Consistency, and Reliability Tools
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(dirname(__DIR__)));
}

$message = '';
$results = [];

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $prefix = defined('DB_PREFIX') ? DB_PREFIX : '';

    if ($action === 'fix_database') {
        // 1. Database Repair & Schema Migration
        try {
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0;');

            $tables = [
                "{$prefix}desa_info" => "CREATE TABLE IF NOT EXISTS `{$prefix}desa_info` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `kode_desa` VARCHAR(10) UNIQUE NOT NULL,
                    `nama_desa` VARCHAR(100) NOT NULL,
                    `kecamatan` VARCHAR(100) NOT NULL,
                    `kabupaten` VARCHAR(100) NOT NULL,
                    `provinsi` VARCHAR(100) NOT NULL,
                    `kode_pos` VARCHAR(10),
                    `alamat_kantor` TEXT,
                    `telepon` VARCHAR(20),
                    `email` VARCHAR(100),
                    `website` VARCHAR(100),
                    `logo_path` VARCHAR(255),
                    `latitude` DECIMAL(10, 8),
                    `longitude` DECIMAL(11, 8),
                    `map_zoom` INT(2) DEFAULT 15,
                    `config_json` JSON,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    INDEX idx_kode_desa (`kode_desa`)
                ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;",
                "{$prefix}system_config" => "CREATE TABLE IF NOT EXISTS `{$prefix}system_config` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
                  `config_key` varchar(100) NOT NULL,
                  `config_value` text DEFAULT NULL,
                  `config_type` ENUM('string','integer','boolean','json','array','file') DEFAULT 'string',
                  `category` VARCHAR(50) DEFAULT 'general',
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `config_key` (`config_key`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
                "{$prefix}users" => "CREATE TABLE IF NOT EXISTS `{$prefix}users` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
                    `username` VARCHAR(50) UNIQUE NOT NULL,
                    `email` VARCHAR(100) UNIQUE,
                    `password_hash` VARCHAR(255) NOT NULL,
                    `nama_lengkap` VARCHAR(150) NOT NULL,
                    `nomor_wa` VARCHAR(20) UNIQUE NOT NULL,
                    `otp_code` VARCHAR(6),
                    `otp_expires` DATETIME,
                    `otp_verified` TINYINT(1) DEFAULT 0,
                    `role` ENUM('super_admin', 'admin', 'operator', 'user') DEFAULT 'user',
                    `status` ENUM('active', 'inactive', 'suspended', 'pending') DEFAULT 'pending',
                    `desa_id` INT(11),
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    INDEX idx_username (`username`),
                    INDEX idx_nomor_wa (`nomor_wa`),
                    INDEX idx_status (`status`)
                ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;",
                "{$prefix}berita" => "CREATE TABLE IF NOT EXISTS `{$prefix}berita` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `judul` varchar(255) NOT NULL,
                  `slug` varchar(255) NOT NULL,
                  `konten` text NOT NULL,
                  `ringkasan` varchar(500) DEFAULT NULL,
                  `gambar_utama` varchar(255) DEFAULT NULL,
                  `kategori` enum('pengumuman','kegiatan','informasi','bantuan') DEFAULT 'informasi',
                  `penulis_id` int(11) DEFAULT NULL,
                  `status` enum('draft','published','archived') DEFAULT 'draft',
                  `is_featured` tinyint(1) DEFAULT 0,
                  `views` int(11) DEFAULT 0,
                  `published_at` datetime DEFAULT NULL,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                  PRIMARY KEY (`id`),
                  UNIQUE KEY `slug` (`slug`),
                  KEY `idx_status` (`status`),
                  KEY `idx_kategori` (`kategori`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
                "{$prefix}galeri" => "CREATE TABLE IF NOT EXISTS `{$prefix}galeri` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `judul` varchar(255) NOT NULL,
                  `deskripsi` text DEFAULT NULL,
                  `foto` varchar(255) NOT NULL,
                  `kategori` enum('kegiatan','infrastruktur','bantuan','lainnya') DEFAULT 'kegiatan',
                  `tanggal_foto` date DEFAULT NULL,
                  `lokasi` varchar(255) DEFAULT NULL,
                  `uploaded_by` int(11) DEFAULT NULL,
                  `status` enum('draft','published') DEFAULT 'published',
                  `views` int(11) DEFAULT 0,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                  PRIMARY KEY (`id`),
                  KEY `idx_status` (`status`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
                "{$prefix}kontak_saran" => "CREATE TABLE IF NOT EXISTS `{$prefix}kontak_saran` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `nama` varchar(255) NOT NULL,
                  `email` varchar(255) DEFAULT NULL,
                  `nomor_hp` varchar(20) DEFAULT NULL,
                  `jenis` enum('saran','kritik','pertanyaan','pengaduan','lainnya') DEFAULT 'saran',
                  `subjek` varchar(255) NOT NULL,
                  `pesan` text NOT NULL,
                  `status` enum('baru','dibaca','diproses','selesai') DEFAULT 'baru',
                  `balasan` text DEFAULT NULL,
                  `dibalas_oleh` int(11) DEFAULT NULL,
                  `dibalas_pada` datetime DEFAULT NULL,
                  `ip_address` varchar(45) DEFAULT NULL,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  PRIMARY KEY (`id`),
                  FOREIGN KEY (`dibalas_oleh`) REFERENCES `{$prefix}users`(`id`) ON DELETE SET NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
            ];

            foreach ($tables as $tbl => $sql) {
                $pdo->exec($sql);
                $results[] = "Verifikasi/Perbaikan Schema Tabel: <b>$tbl</b> - [OK]";
            }

            // Ensure initial data for Desa Kronjo (Default Map)
            $stmtDesa = $pdo->prepare("INSERT IGNORE INTO {$prefix}desa_info (id, kode_desa, nama_desa, kecamatan, kabupaten, provinsi, latitude, longitude, map_zoom) VALUES (1, 'DESA01', 'Desa Kronjo', 'Kronjo', 'Tangerang', 'Banten', ?, ?, ?)");
            $stmtDesa->execute(['-6.076643', '106.4288088', 15]);

            // Critical configs ensure
            $configs = [
                'enable_otp' => '1',
                'enable_otp_wa' => '1',
                'enable_otp_sms' => '1',
                'otp_provider' => 'fonnte',
                'app_name' => 'SI-BANDES PLUS'
            ];
            foreach ($configs as $k => $v) {
                $stmt = $pdo->prepare("INSERT IGNORE INTO {$prefix}system_config (config_key, config_value) VALUES (?, ?)");
                $stmt->execute([$k, $v]);
            }

            $pdo->exec('SET FOREIGN_KEY_CHECKS = 1;');
            $message = '<div class="alert alert-success border-0 shadow rounded-4 p-3 animate__animated animate__fadeIn"><i class="fas fa-check-circle me-2"></i> <b>Database & Schema Selesai Diperbaiki!</b> Default Map Desa Kronjo telah diatur.</div>';
        } catch (Exception $e) {
            $message = '<div class="alert alert-danger border-0 shadow rounded-4 p-3"><b>Gagal!</b> Error: ' . $e->getMessage() . '</div>';
        }
    } elseif ($action === 'fix_consistency') {
        // 2. Folder & File Consistency Check
        $folders = [
            'storage/uploads/berita',
            'storage/uploads/galeri',
            'storage/uploads/usulan',
            'storage/backups',
            'storage/logs',
            'storage/temp',
            'app/Helpers',
            'app/Views',
            'config'
        ];

        foreach ($folders as $dir) {
            $path = BASE_PATH . '/' . $dir;
            if (!file_exists($path)) {
                if (mkdir($path, 0777, true)) {
                    $results[] = "Memulihkan Folder Hilang: <b>$dir</b>";
                }
            } else {
                $results[] = "Folder Ditemukan: <b>$dir</b>";
            }
        }

        $message = '<div class="alert alert-success border-0 shadow rounded-4 p-3 animate__animated animate__fadeIn"><i class="fas fa-folder-check me-2"></i> <b>Integrasi File & Folder Selesai!</b></div>';
    }
}

include __DIR__ . '/layout_header.php';
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-body p-4 p-md-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold text-dark mb-2">Pusat Pemeliharaan Sistem</h2>
                            <p class="text-muted lead mb-0">Kelola kesehatan database, default map Kronjo, dan optimasi performa aplikasi.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="?page=settings" class="btn btn-white border shadow-sm rounded-pill px-4 py-2 text-dark">
                                <i class="fas fa-cog me-2"></i> Pengaturan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <?php echo $message; ?>
        </div>

        <!-- Action Cards -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift transition-all">
                <div class="card-body p-4 text-center">
                    <div class="icon-shape bg-soft-primary text-primary mb-4 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: #eef2ff;">
                        <i class="fas fa-database fa-2x"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Repair Database & Default Map</h4>
                    <p class="text-muted mb-4 small">Memperbaiki tabel, sinkronisasi schema, dan mengatur ulang default map ke wilayah Desa Kronjo.</p>
                    <form method="POST">
                        <input type="hidden" name="action" value="fix_database">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                            <i class="fas fa-hammer me-2"></i> Jalankan Reparasi Database
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift transition-all">
                <div class="card-body p-4 text-center">
                    <div class="icon-shape bg-soft-success text-success mb-4 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: #ecfdf5;">
                        <i class="fas fa-shield-check fa-2x"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Integrasi File & Folder</h4>
                    <p class="text-muted mb-4 small">Memeriksa konsistensi folder penyimpanan dan file inti sistem untuk memastikan kelancaran fitur aplikasi.</p>
                    <form method="POST">
                        <input type="hidden" name="action" value="fix_consistency">
                        <button type="submit" class="btn btn-success w-100 rounded-pill py-3 fw-bold shadow-sm">
                            <i class="fas fa-check-double me-2"></i> Verifikasi Keutuhan Sistem
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Progress Log -->
        <?php if (!empty($results)): ?>
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-terminal me-2"></i> Log Aktivitas</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($results as $res): ?>
                        <li class="list-group-item d-flex align-items-center py-2 border-0">
                            <i class="fas fa-check-circle text-success me-3"></i>
                            <span><?php echo $res; ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.hover-lift:hover { transform: translateY(-5px); }
.transition-all { transition: all 0.3s ease; }
.bg-soft-primary { background-color: #eef2ff; color: #6366f1; }
.bg-soft-success { background-color: #ecfdf5; color: #10b981; }
.btn-white { background: #fff; color: #333; }
</style>

<?php include __DIR__ . '/layout_footer.php'; ?>
