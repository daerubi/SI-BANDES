-- SQL to create usulan_desil table
-- Run this manually in phpMyAdmin or MySQL client
CREATE TABLE IF NOT EXISTS `sibandes_usulan_desil` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `nama` VARCHAR(191) NOT NULL,
    `nik` VARCHAR(20) NOT NULL,
    `no_kk` VARCHAR(50) NOT NULL,
    `alamat` TEXT NOT NULL,
    `rt` VARCHAR(5) NOT NULL,
    `rw` VARCHAR(5) NOT NULL,
    `status_bangunan` VARCHAR(100) NOT NULL,
    `fasilitas_bab` VARCHAR(50) NOT NULL,
    `bahan_bakar_masak` VARCHAR(100) NOT NULL,
    `sumber_air_minum` VARCHAR(100) NOT NULL,
    `jarak_limbah` VARCHAR(100) NOT NULL,
    `sumber_penerangan` VARCHAR(100) NOT NULL,
    `aset` TEXT NOT NULL,
    `foto_kk` VARCHAR(255) NOT NULL,
    `foto_rumah_depan` VARCHAR(255) NOT NULL,
    `foto_rumah_dalam` VARCHAR(255) NOT NULL,
    `status` ENUM('pending', 'disetujui', 'ditolak') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_nik` (`nik`),
    INDEX `idx_status` (`status`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;