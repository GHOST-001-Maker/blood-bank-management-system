-- ============================================================
-- LifeBank Blood Bank Database Export
-- Generated: 2026-05-06 14:54:01
-- Database:  SQLite -> MySQL compatible SQL
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- Table: `users`  (3 rows)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR NOT NULL,
  `email` VARCHAR NOT NULL,
  `email_verified_at` DATE NULL,
  `password` VARCHAR NOT NULL,
  `remember_token` VARCHAR NULL,
  `created_at` DATE NULL,
  `updated_at` DATE NULL,
  `role` VARCHAR NOT NULL DEFAULT 'donor',
  `phone` VARCHAR NULL,
  `blood_type` VARCHAR NULL,
  `address` VARCHAR NULL,
  `is_active` BIGINT UNSIGNED NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`, `blood_type`, `address`, `is_active`) VALUES
(1, 'Admin User', 'admin@bloodbank.com', NULL, '$2y$12$AUzykxPs4SCHQXiWiIlTi.Z3laVICJegWa32iWln.DKo.Z.unl62S', NULL, '2026-04-28 10:39:19', '2026-04-28 10:39:19', 'admin', '0800000000', 'O+', NULL, 1),
(2, 'John Donor', 'donor@bloodbank.com', NULL, '$2y$12$WyLhwLSqKqy/JDCwNT2qY.pxqsifv7RSF./.Ovuxj/ovhhz2wATUC', NULL, '2026-04-28 10:39:19', '2026-04-28 10:39:19', 'donor', '0811111111', 'A+', NULL, 1),
(3, 'Jane Receiver', 'receiver@bloodbank.com', NULL, '$2y$12$OY2NS40K65DQrP7YdhHywurs031aLKDsJEvgPLgkE3lqXTEfX3vpi', NULL, '2026-04-28 10:39:19', '2026-04-28 10:39:19', 'receiver', '0822222222', 'B+', NULL, 1);

-- ------------------------------------------------------------
-- Table: `donors`  (1 rows)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `donors`;
CREATE TABLE `donors` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `blood_type` VARCHAR NOT NULL,
  `last_donation_date` DATE NULL,
  `medical_conditions` VARCHAR NULL,
  `age` BIGINT UNSIGNED NULL,
  `gender` VARCHAR NULL,
  `city` VARCHAR NULL,
  `is_available` BIGINT UNSIGNED NOT NULL DEFAULT '1',
  `created_at` DATE NULL,
  `updated_at` DATE NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `donors` (`id`, `user_id`, `blood_type`, `last_donation_date`, `medical_conditions`, `age`, `gender`, `city`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 2, 'A+', NULL, NULL, 28, 'male', 'Lagos', 1, '2026-04-28 10:39:19', '2026-04-28 10:39:19');

-- ------------------------------------------------------------
-- Table: `blood_inventory`  (8 rows)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `blood_inventory`;
CREATE TABLE `blood_inventory` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `blood_type` VARCHAR NOT NULL,
  `units_available` BIGINT UNSIGNED NOT NULL DEFAULT '0',
  `units_reserved` BIGINT UNSIGNED NOT NULL DEFAULT '0',
  `created_at` DATE NULL,
  `updated_at` DATE NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `blood_inventory` (`id`, `blood_type`, `units_available`, `units_reserved`, `created_at`, `updated_at`) VALUES
(1, 'A+', 31, 0, '2026-04-28 10:39:19', '2026-04-28 10:39:19'),
(2, 'A-', 36, 3, '2026-04-28 10:39:19', '2026-04-28 10:39:19'),
(3, 'B+', 3, 1, '2026-04-28 10:39:19', '2026-04-28 11:22:52'),
(4, 'B-', 50, 4, '2026-04-28 10:39:19', '2026-04-28 10:39:19'),
(5, 'AB+', 34, 1, '2026-04-28 10:39:19', '2026-04-28 10:39:19'),
(6, 'AB-', 32, 5, '2026-04-28 10:39:19', '2026-04-28 10:39:19'),
(7, 'O+', 18, 0, '2026-04-28 10:39:19', '2026-04-28 10:39:19'),
(8, 'O-', 26, 4, '2026-04-28 10:39:19', '2026-04-28 10:39:19');

-- ------------------------------------------------------------
-- Table: `blood_requests`  (0 rows)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `blood_requests`;
CREATE TABLE `blood_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `blood_type` VARCHAR NOT NULL,
  `units_needed` BIGINT UNSIGNED NOT NULL DEFAULT '1',
  `urgency` VARCHAR NOT NULL DEFAULT 'normal',
  `hospital` VARCHAR NULL,
  `city` VARCHAR NULL,
  `notes` TEXT NULL,
  `status` VARCHAR NOT NULL DEFAULT 'pending',
  `approved_by` BIGINT UNSIGNED NULL,
  `approved_at` DATE NULL,
  `created_at` DATE NULL,
  `updated_at` DATE NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- (no data)

-- ------------------------------------------------------------
-- Table: `sessions`  (1 rows)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL,
  `ip_address` VARCHAR NULL,
  `user_agent` TEXT NULL,
  `payload` TEXT NOT NULL,
  `last_activity` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1AvJ9r7OOR1k2wm5qGkTVxl59oxkFwbe4X0e26eg', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYXkzRll0S3QzTjEwbUZyV295d0RmSDRzRDlvanphNUs2Q0hjemtacyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWNlaXZlci9yZXF1ZXN0IjtzOjU6InJvdXRlIjtzOjIzOiJyZWNlaXZlci5yZXF1ZXN0LmNyZWF0ZSI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==', 1778078809);

-- ------------------------------------------------------------
-- Table: `password_reset_tokens`  (0 rows)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `token` VARCHAR NOT NULL,
  `created_at` DATE NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- (no data)

-- ------------------------------------------------------------
-- Table: `jobs`  (0 rows)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR NOT NULL,
  `payload` TEXT NOT NULL,
  `attempts` BIGINT UNSIGNED NOT NULL,
  `reserved_at` BIGINT UNSIGNED NULL,
  `available_at` BIGINT UNSIGNED NOT NULL,
  `created_at` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- (no data)

-- ------------------------------------------------------------
-- Table: `cache`  (0 rows)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `value` TEXT NOT NULL,
  `expiration` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- (no data)

SET FOREIGN_KEY_CHECKS = 1;

-- End of export
