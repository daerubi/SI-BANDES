-- SQL Update untuk Hosting - SiBansos Plus
-- Digunakan untuk memperbaiki tabel yang kurang dan kolom Map Zoom
SET FOREIGN_KEY_CHECKS = 0;
-- 1. Tambah kolom map_zoom ke desa_info jika belum ada
ALTER TABLE `desa_info`
ADD COLUMN IF NOT EXISTS `map_zoom` INT(2) DEFAULT 15
AFTER `longitude`;
-- 2. Pastikan Tabel Berita ada
CREATE TABLE IF NOT EXISTS `berita` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `judul` varchar(255) NOT NULL,
    `slug` varchar(255) NOT NULL,
    `konten` text NOT NULL,
    `ringkasan` varchar(500) DEFAULT NULL,
    `gambar_utama` varchar(255) DEFAULT NULL,
    `kategori` enum('pengumuman', 'kegiatan', 'informasi', 'bantuan') DEFAULT 'informasi',
    `penulis_id` int(11) DEFAULT NULL,
    `status` enum('draft', 'published', 'archived') DEFAULT 'draft',
    `is_featured` tinyint(1) DEFAULT 0,
    `views` int(11) DEFAULT 0,
    `published_at` datetime DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `slug` (`slug`),
    KEY `idx_status` (`status`),
    KEY `idx_kategori` (`kategori`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- 3. Pastikan Tabel Galeri ada
CREATE TABLE IF NOT EXISTS `galeri` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `judul` varchar(255) NOT NULL,
    `deskripsi` text DEFAULT NULL,
    `foto` varchar(255) NOT NULL,
    `kategori` enum(
        'kegiatan',
        'infrastruktur',
        'bantuan',
        'lainnya'
    ) DEFAULT 'kegiatan',
    `tanggal_foto` date DEFAULT NULL,
    `lokasi` varchar(255) DEFAULT NULL,
    `uploaded_by` int(11) DEFAULT NULL,
    `status` enum('draft', 'published') DEFAULT 'published',
    `views` int(11) DEFAULT 0,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- 4. Pastikan Tabel Kontak Saran ada
CREATE TABLE IF NOT EXISTS `kontak_saran` (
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
    PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- 5. Update data Desa Kronjo Default
UPDATE `desa_info`
SET `nama_desa` = 'Desa Kronjo',
    `kecamatan` = 'Kronjo',
    `kabupaten` = 'Tangerang',
    `provinsi` = 'Banten',
    `latitude` = -6.076643,
    `longitude` = 106.4288088,
    `map_zoom` = 15
WHERE `id` = 1;
SET FOREIGN_KEY_CHECKS = 1;