-- SQL untuk membuat tabel API keys
-- Jalankan di phpMyAdmin atau MySQL client
CREATE TABLE IF NOT EXISTS `sibandes_api_keys` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `device_id` VARCHAR(255) NOT NULL,
    `api_key` VARCHAR(100) NOT NULL UNIQUE,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `last_used` TIMESTAMP NULL,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_api_key` (`api_key`),
    INDEX `idx_device_id` (`device_id`),
    FOREIGN KEY (`user_id`) REFERENCES `sibandes_users`(`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;