-- ============================================
-- CMS PENDATAAN BANTUAN SOSIAL DESA
-- Database Schema - MySQL/MariaDB
-- Version: 1.0.0
-- ============================================
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
-- ============================================
-- DESA INFORMATION
-- ============================================
CREATE TABLE `desa_info` (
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
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- USERS & AUTHENTICATION
-- ============================================
CREATE TABLE `users` (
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
  `last_login` DATETIME,
  `login_attempts` INT DEFAULT 0,
  `last_attempt` DATETIME,
  `avatar_path` VARCHAR(255),
  `desa_id` INT(11),
  `permissions_json` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`desa_id`) REFERENCES `desa_info`(`id`) ON DELETE
  SET NULL,
    INDEX idx_username (`username`),
    INDEX idx_nomor_wa (`nomor_wa`),
    INDEX idx_status (`status`),
    INDEX idx_role (`role`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- PENDUDUK DATA
-- ============================================
CREATE TABLE `penduduk` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
  `nik` VARCHAR(16) UNIQUE NOT NULL,
  `no_kk` VARCHAR(16) NOT NULL,
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `tempat_lahir` VARCHAR(100),
  `tanggal_lahir` DATE,
  `jenis_kelamin` ENUM('L', 'P') NOT NULL,
  `agama` ENUM(
    'islam',
    'kristen',
    'katolik',
    'hindu',
    'buddha',
    'konghucu',
    'lainnya'
  ),
  `status_perkawinan` ENUM(
    'belum_kawin',
    'kawin',
    'cerai_hidup',
    'cerai_mati'
  ),
  `pendidikan` VARCHAR(50),
  `pekerjaan` VARCHAR(100),
  `alamat` TEXT NOT NULL,
  `rt` VARCHAR(3),
  `rw` VARCHAR(3),
  `disabilitas` TINYINT(1) DEFAULT 0,
  `jenis_disabilitas` VARCHAR(100),
  `lansia` TINYINT(1) DEFAULT 0,
  `usia` INT(3),
  `guru_ngaji` TINYINT(1) DEFAULT 0,
  `pengalaman_ngaji` INT(3),
  `status_warga` ENUM('penduduk', 'pendatang', 'sementara') DEFAULT 'penduduk',
  `desa_id` INT(11) NOT NULL,
  `created_by` INT(11),
  `updated_by` INT(11),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`desa_id`) REFERENCES `desa_info`(`id`),
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`),
  FOREIGN KEY (`updated_by`) REFERENCES `users`(`id`),
  INDEX idx_nik (`nik`),
  INDEX idx_no_kk (`no_kk`),
  INDEX idx_nama (`nama_lengkap`),
  INDEX idx_desa (`desa_id`),
  INDEX idx_disabilitas (`disabilitas`),
  INDEX idx_lansia (`lansia`),
  INDEX idx_guru_ngaji (`guru_ngaji`),
  INDEX idx_status_warga (`status_warga`),
  UNIQUE KEY uk_nik_desa (`nik`, `desa_id`),
  FULLTEXT KEY ft_search (`nama_lengkap`, `alamat`, `nik`, `no_kk`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- USULAN BANTUAN
-- ============================================
CREATE TABLE `usulan_bantuan` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
  `kode_usulan` VARCHAR(20) UNIQUE NOT NULL,
  `user_id` INT(11) NOT NULL,
  `penduduk_id` INT(11),
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `nik` VARCHAR(16) NOT NULL,
  `no_kk` VARCHAR(16) NOT NULL,
  `jenis_kelamin` ENUM('L', 'P') NOT NULL,
  `alamat_lengkap` TEXT NOT NULL,
  `kategori_bantuan` ENUM(
    'disabilitas',
    'lansia',
    'rumah_ibadah',
    'guru_ngaji',
    'fisik_umum',
    'bencana_alam',
    'kesehatan',
    'pendidikan',
    'ekonomi',
    'sosial',
    'lainnya'
  ) NOT NULL,
  `sub_kategori` VARCHAR(100),
  `deskripsi_kebutuhan` TEXT,
  `file_ktp` VARCHAR(255) NOT NULL,
  `file_kk` VARCHAR(255) NOT NULL,
  `foto_rumah_depan` VARCHAR(255) NOT NULL,
  `foto_rumah_dalam` VARCHAR(255),
  `dokumen_pendukung` JSON,
  `latitude` DECIMAL(10, 8),
  `longitude` DECIMAL(11, 8),
  `gps_accuracy` DECIMAL(10, 2),
  `status` ENUM(
    'draft',
    'pending',
    'diproses',
    'diverifikasi',
    'disetujui',
    'ditolak',
    'selesai',
    'dibatalkan'
  ) DEFAULT 'pending',
  `prioritas` ENUM('rendah', 'sedang', 'tinggi', 'darurat') DEFAULT 'sedang',
  `catatan_admin` TEXT,
  `verified_by` INT(11),
  `approved_by` INT(11),
  `tanggal_usulan` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `tanggal_verifikasi` DATETIME,
  `tanggal_approval` DATETIME,
  `tanggal_selesai` DATETIME,
  `notifikasi_terkirim` TINYINT(1) DEFAULT 0,
  `metadata_json` JSON,
  `desa_id` INT(11) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`penduduk_id`) REFERENCES `penduduk`(`id`),
  FOREIGN KEY (`verified_by`) REFERENCES `users`(`id`),
  FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`),
  FOREIGN KEY (`desa_id`) REFERENCES `desa_info`(`id`),
  INDEX idx_kode_usulan (`kode_usulan`),
  INDEX idx_nik (`nik`),
  INDEX idx_status (`status`),
  INDEX idx_prioritas (`prioritas`),
  INDEX idx_tanggal_usulan (`tanggal_usulan`),
  INDEX idx_desa (`desa_id`),
  FULLTEXT KEY ft_search_usulan (
    `nama_lengkap`,
    `alamat_lengkap`,
    `deskripsi_kebutuhan`
  )
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- RUMAH IBADAH
-- ============================================
CREATE TABLE `rumah_ibadah` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
  `jenis` ENUM(
    'masjid',
    'mushola',
    'gereja',
    'pura',
    'vihara',
    'klenteng',
    'langgar'
  ) NOT NULL,
  `nama_tempat` VARCHAR(150) NOT NULL,
  `alamat` TEXT NOT NULL,
  `rt` VARCHAR(3),
  `rw` VARCHAR(3),
  `luas_bangunan` DECIMAL(10, 2),
  `luas_tanah` DECIMAL(10, 2),
  `tahun_bangun` YEAR(4),
  `kondisi` ENUM(
    'baik',
    'rusak_ringan',
    'rusak_berat',
    'butuh_renovasi'
  ),
  `kapasitas` INT(5),
  `pengurus` VARCHAR(150),
  `kontak_pengurus` VARCHAR(20),
  `foto_depan` VARCHAR(255),
  `foto_dalam` VARCHAR(255),
  `dokumentasi` JSON,
  `status` ENUM('aktif', 'tidak_aktif', 'renovasi') DEFAULT 'aktif',
  `desa_id` INT(11) NOT NULL,
  `created_by` INT(11),
  `updated_by` INT(11),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`desa_id`) REFERENCES `desa_info`(`id`),
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`),
  FOREIGN KEY (`updated_by`) REFERENCES `users`(`id`),
  INDEX idx_jenis (`jenis`),
  INDEX idx_kondisi (`kondisi`),
  FULLTEXT KEY ft_search_ibadah (`nama_tempat`, `alamat`, `pengurus`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- FILE UPLOADS
-- ============================================
CREATE TABLE `file_uploads` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
  `original_name` VARCHAR(255) NOT NULL,
  `stored_name` VARCHAR(255) NOT NULL,
  `file_type` VARCHAR(100) NOT NULL,
  `file_size` BIGINT NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `cloud_path` VARCHAR(500),
  `mime_type` VARCHAR(100) NOT NULL,
  `md5_hash` VARCHAR(32) UNIQUE NOT NULL,
  `uploaded_by` INT(11),
  `related_table` VARCHAR(50),
  `related_id` INT(11),
  `is_compressed` TINYINT(1) DEFAULT 0,
  `compression_ratio` DECIMAL(5, 2),
  `cloud_provider` VARCHAR(50),
  `cloud_status` ENUM('pending', 'uploaded', 'failed', 'synced') DEFAULT 'pending',
  `access_count` INT DEFAULT 0,
  `last_accessed` DATETIME,
  `expires_at` DATETIME,
  `metadata_json` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`),
  INDEX idx_related (`related_table`, `related_id`),
  INDEX idx_md5_hash (`md5_hash`),
  INDEX idx_cloud_status (`cloud_status`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- CLOUD INTEGRATIONS
-- ============================================
CREATE TABLE `cloud_integrations` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
  `provider` ENUM(
    'google_drive',
    'terabox',
    'mega',
    'yandex',
    'dropbox',
    'onedrive',
    'aws_s3',
    'wasabi',
    'backblaze',
    'local'
  ) NOT NULL,
  `display_name` VARCHAR(100),
  `api_key` TEXT,
  `api_secret` TEXT,
  `access_token` TEXT,
  `refresh_token` TEXT,
  `token_expires` DATETIME,
  `bucket_name` VARCHAR(255),
  `folder_id` VARCHAR(255),
  `root_path` VARCHAR(500),
  `is_default` TINYINT(1) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 0,
  `quota_used` BIGINT DEFAULT 0,
  `quota_total` BIGINT DEFAULT 0,
  `last_sync` DATETIME,
  `sync_status` ENUM('idle', 'syncing', 'error') DEFAULT 'idle',
  `error_log` TEXT,
  `config_json` JSON,
  `desa_id` INT(11) NOT NULL,
  `created_by` INT(11),
  `updated_by` INT(11),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`desa_id`) REFERENCES `desa_info`(`id`),
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`),
  INDEX idx_provider (`provider`),
  INDEX idx_is_active (`is_active`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- ACTIVITY LOGS
-- ============================================
CREATE TABLE `activity_logs` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
  `user_id` INT(11),
  `action` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `table_name` VARCHAR(50),
  `record_id` INT(11),
  `old_values` JSON,
  `new_values` JSON,
  `ip_address` VARCHAR(45),
  `user_agent` TEXT,
  `location` VARCHAR(255),
  `browser` VARCHAR(100),
  `platform` VARCHAR(50),
  `device` VARCHAR(50),
  `desa_id` INT(11) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`desa_id`) REFERENCES `desa_info`(`id`),
  INDEX idx_action (`action`),
  INDEX idx_table (`table_name`, `record_id`),
  INDEX idx_created_at (`created_at`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- NOTIFICATIONS
-- ============================================
CREATE TABLE `notifications` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
  `user_id` INT(11) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `type` ENUM(
    'info',
    'success',
    'warning',
    'error',
    'system',
    'whatsapp',
    'email'
  ) NOT NULL,
  `channel` ENUM('web', 'whatsapp', 'email', 'sms', 'all') DEFAULT 'web',
  `icon` VARCHAR(50),
  `action_url` VARCHAR(500),
  `action_label` VARCHAR(50),
  `is_read` TINYINT(1) DEFAULT 0,
  `read_at` DATETIME,
  `scheduled_at` DATETIME,
  `sent_at` DATETIME,
  `metadata_json` JSON,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  INDEX idx_user (`user_id`),
  INDEX idx_is_read (`is_read`),
  INDEX idx_type (`type`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- CAPTCHA SESSIONS
-- ============================================
CREATE TABLE `captcha_sessions` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `session_id` VARCHAR(50) UNIQUE NOT NULL,
  `captcha_text` VARCHAR(10) NOT NULL,
  `captcha_image` TEXT,
  `attempts` INT DEFAULT 0,
  `is_used` TINYINT(1) DEFAULT 0,
  `expires_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX idx_session_id (`session_id`),
  INDEX idx_expires_at (`expires_at`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- SYSTEM CONFIGURATION
-- ============================================
CREATE TABLE `system_config` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
  `config_key` VARCHAR(100) UNIQUE NOT NULL,
  `config_value` TEXT,
  `config_type` ENUM(
    'string',
    'integer',
    'boolean',
    'json',
    'array',
    'file'
  ) DEFAULT 'string',
  `category` VARCHAR(50) DEFAULT 'general',
  `label` VARCHAR(150),
  `description` TEXT,
  `options_json` JSON,
  `validation_rules` VARCHAR(255),
  `is_public` TINYINT(1) DEFAULT 0,
  `is_required` TINYINT(1) DEFAULT 0,
  `sort_order` INT DEFAULT 0,
  `created_by` INT(11),
  `updated_by` INT(11),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX idx_category (`category`),
  INDEX idx_config_key (`config_key`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- API KEYS
-- ============================================
CREATE TABLE `api_keys` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
  `api_key` VARCHAR(64) UNIQUE NOT NULL,
  `api_secret` VARCHAR(64) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `user_id` INT(11),
  `permissions` JSON,
  `rate_limit` INT DEFAULT 1000,
  `is_active` TINYINT(1) DEFAULT 1,
  `last_used` DATETIME,
  `expires_at` DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  INDEX idx_api_key (`api_key`),
  INDEX idx_is_active (`is_active`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- CEK BANSOS LOGS
-- ============================================
CREATE TABLE `cek_bansos_logs` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(36) UNIQUE NOT NULL DEFAULT (UUID()),
  `user_id` INT(11),
  `nama_pencari` VARCHAR(150) NOT NULL,
  `nik` VARCHAR(16),
  `no_kk` VARCHAR(16),
  `captcha_input` VARCHAR(10),
  `captcha_session` VARCHAR(50),
  `hasil_pencarian` JSON,
  `status` ENUM('success', 'failed', 'pending', 'captcha_error') NOT NULL,
  `error_message` TEXT,
  `ip_address` VARCHAR(45),
  `user_agent` TEXT,
  `desa_id` INT(11) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`desa_id`) REFERENCES `desa_info`(`id`),
  INDEX idx_created_at (`created_at`),
  INDEX idx_nik (`nik`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- KONTAK & SARAN
-- ============================================
CREATE TABLE `kontak_saran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `jenis` enum(
    'saran',
    'kritik',
    'pertanyaan',
    'pengaduan',
    'lainnya'
  ) DEFAULT 'saran',
  `subjek` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('baru', 'dibaca', 'diproses', 'selesai') DEFAULT 'baru',
  `balasan` text DEFAULT NULL,
  `dibalas_oleh` int(11) DEFAULT NULL,
  `dibalas_pada` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`dibalas_oleh`) REFERENCES `users`(`id`) ON DELETE
  SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- ============================================
-- DEFAULT DATA
-- ============================================
-- Insert default desa info
INSERT INTO `desa_info` (
    `kode_desa`,
    `nama_desa`,
    `kecamatan`,
    `kabupaten`,
    `provinsi`,
    `kode_pos`,
    `alamat_kantor`,
    `email`,
    `latitude`,
    `longitude`,
    `map_zoom`
  )
VALUES (
    'DESA001',
    'Desa Kronjo',
    'Kronjo',
    'Tangerang',
    'Banten',
    '15550',
    'Jl. Masjid Baiturrahah No.01 Desa Kronjo',
    'pemdeskronjo@gmail.com',
    -6.076643,
    106.4288088,
    15
  );
-- Insert default system configurations
INSERT INTO `system_config` (
    `config_key`,
    `config_value`,
    `config_type`,
    `category`,
    `label`,
    `description`
  )
VALUES (
    'app_name',
    'CMS Bansos Desa',
    'string',
    'general',
    'Nama Aplikasi',
    'Nama aplikasi yang ditampilkan'
  ),
  (
    'app_version',
    '1.0.0',
    'string',
    'general',
    'Versi Aplikasi',
    'Versi aplikasi saat ini'
  ),
  (
    'password_min_length',
    '8',
    'integer',
    'security',
    'Panjang Minimum Password',
    'Minimal karakter password'
  ),
  (
    'max_login_attempts',
    '5',
    'integer',
    'security',
    'Maksimum Percobaan Login',
    'Maksimal percobaan login sebelum diblokir'
  ),
  (
    'captcha_enabled',
    '1',
    'boolean',
    'security',
    'Aktifkan CAPTCHA',
    'Mengaktifkan CAPTCHA pada login'
  ),
  (
    'file_max_size',
    '5242880',
    'integer',
    'upload',
    'Ukuran Maksimum File',
    'Ukuran maksimum file upload (bytes)'
  ),
  (
    'compression_quality',
    '85',
    'integer',
    'upload',
    'Kualitas Kompresi',
    'Kualitas kompresi gambar (1-100)'
  ),
  (
    'backup_enabled',
    '1',
    'boolean',
    'backup',
    'Aktifkan Backup',
    'Mengaktifkan backup otomatis'
  ),
  (
    'whatsapp_api_enabled',
    '0',
    'boolean',
    'notification',
    'Aktifkan WhatsApp API',
    'Mengaktifkan notifikasi WhatsApp'
  ),
  (
    'whatsapp_api_token',
    'zqn3pND6wgbbDQh8j8Kf',
    'string',
    'notification',
    'Token WhatsApp API',
    'Token dari provider Fonnte'
  ),
  (
    'sms_api_key',
    '',
    'string',
    'notification',
    'SMS API Key',
    'API Key untuk layanan SMS Gateway'
  ),
  (
    'email_enabled',
    '0',
    'boolean',
    'notification',
    'Aktifkan Email',
    'Mengaktifkan notifikasi email'
  );
SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
-- ============================================
-- END OF SCHEMA
-- ============================================