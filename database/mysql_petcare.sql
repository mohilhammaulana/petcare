-- PetCare MySQL schema for the existing Laravel project (M1, M2, M3, T1, T2, T3).
-- Intended for a new, empty database. Does not create demo user accounts.
CREATE DATABASE IF NOT EXISTS `petcare` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `petcare`;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `name` VARCHAR(50) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL, `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL, `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL, `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL, `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL, PRIMARY KEY (`id`), UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `animal_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `code` VARCHAR(30) NOT NULL,
  `name` VARCHAR(100) NOT NULL, `description` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL, `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `animal_types_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `care_packages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `animal_type_id` BIGINT UNSIGNED NOT NULL,
  `code` VARCHAR(30) NOT NULL, `name` VARCHAR(150) NOT NULL, `daily_price` DECIMAL(14,2) NOT NULL,
  `facilities` TEXT NOT NULL, `description` TEXT NULL, `image` VARCHAR(255) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1, `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL, PRIMARY KEY (`id`), UNIQUE KEY `care_packages_code_unique` (`code`),
  KEY `care_packages_animal_type_id_foreign` (`animal_type_id`),
  CONSTRAINT `care_packages_animal_type_id_foreign` FOREIGN KEY (`animal_type_id`) REFERENCES `animal_types` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rooms` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `animal_type_id` BIGINT UNSIGNED NOT NULL,
  `code` VARCHAR(30) NOT NULL, `name` VARCHAR(150) NOT NULL, `capacity` INT UNSIGNED NOT NULL DEFAULT 1,
  `status` VARCHAR(30) NOT NULL DEFAULT 'available', `description` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL, `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `rooms_code_unique` (`code`), KEY `rooms_animal_type_id_foreign` (`animal_type_id`),
  CONSTRAINT `rooms_animal_type_id_foreign` FOREIGN KEY (`animal_type_id`) REFERENCES `animal_types` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bookings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `booking_code` VARCHAR(50) NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL, `room_id` BIGINT UNSIGNED NOT NULL,
  `start_date` DATE NOT NULL, `end_date` DATE NOT NULL, `total_price` DECIMAL(14,2) NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'pending', `reviewed_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `reviewed_at` TIMESTAMP NULL DEFAULT NULL, `checked_in_at` TIMESTAMP NULL DEFAULT NULL,
  `checked_in_by` BIGINT UNSIGNED NULL DEFAULT NULL, `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL, PRIMARY KEY (`id`), UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  KEY `bookings_user_id_foreign` (`user_id`),
  KEY `bookings_room_id_status_start_date_end_date_index` (`room_id`, `status`, `start_date`, `end_date`),
  KEY `bookings_reviewed_by_foreign` (`reviewed_by`), KEY `bookings_checked_in_by_foreign` (`checked_in_by`),
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bookings_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bookings_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bookings_checked_in_by_foreign` FOREIGN KEY (`checked_in_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `booking_details` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `booking_id` BIGINT UNSIGNED NOT NULL,
  `care_package_id` BIGINT UNSIGNED NOT NULL, `pet_name` VARCHAR(150) NOT NULL,
  `pet_age` INT UNSIGNED NULL DEFAULT NULL, `daily_price` DECIMAL(14,2) NOT NULL,
  `duration` INT UNSIGNED NOT NULL, `subtotal` DECIMAL(14,2) NOT NULL,
  `special_notes` TEXT NULL, `initial_condition` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL, `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `booking_details_booking_id_foreign` (`booking_id`),
  KEY `booking_details_care_package_id_foreign` (`care_package_id`),
  CONSTRAINT `booking_details_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `booking_details_care_package_id_foreign` FOREIGN KEY (`care_package_id`) REFERENCES `care_packages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL, `token` VARCHAR(255) NOT NULL, `created_at` TIMESTAMP NULL DEFAULT NULL, PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` VARCHAR(255) NOT NULL, `user_id` BIGINT UNSIGNED NULL DEFAULT NULL, `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL, `payload` LONGTEXT NOT NULL, `last_activity` INT NOT NULL, PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`), KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` VARCHAR(255) NOT NULL, `value` MEDIUMTEXT NOT NULL, `expiration` INT NOT NULL, PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` VARCHAR(255) NOT NULL, `owner` VARCHAR(255) NOT NULL, `expiration` INT NOT NULL, PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `queue` VARCHAR(255) NOT NULL, `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL, `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
  `available_at` INT UNSIGNED NOT NULL, `created_at` INT UNSIGNED NOT NULL, PRIMARY KEY (`id`), KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` VARCHAR(255) NOT NULL, `name` VARCHAR(255) NOT NULL, `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL, `failed_jobs` INT NOT NULL, `failed_job_ids` LONGTEXT NOT NULL,
  `options` MEDIUMTEXT NULL, `cancelled_at` INT NULL, `created_at` INT NOT NULL,
  `finished_at` INT NULL, PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `uuid` VARCHAR(255) NOT NULL, `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL, `payload` LONGTEXT NOT NULL, `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`), UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `migration` VARCHAR(255) NOT NULL, `batch` INT NOT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `migrations_migration_unique` (`migration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table',1),('0001_01_01_000001_create_cache_table',1),
('0001_01_01_000002_create_jobs_table',1),('2026_12_07_000300_create_animal_types_table',2),
('2026_12_07_114655_create_roles_table',2),('2026_12_07_115100_add_role_id_to_users_table',2),
('2026_12_07_121808_create_care_packages_table',2),('2026_12_07_121900_create_rooms_table',2),
('2026_12_07_122100_create_bookings_table',2),('2026_12_07_170909_create_booking_details_table',2),
('2026_12_09_000001_add_review_and_checkin_fields',3);

INSERT IGNORE INTO `roles` (`name`, `created_at`, `updated_at`) VALUES
('admin',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),('pengguna',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),('keeper',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP);
INSERT IGNORE INTO `animal_types` (`code`, `name`, `description`, `created_at`, `updated_at`) VALUES
('CAT','Kucing','Penitipan kucing.',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
('DOG','Anjing','Penitipan anjing.',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
('RBT','Kelinci','Penitipan kelinci.',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP);

CREATE OR REPLACE VIEW `vw_booking_details` AS
SELECT b.`id` AS `booking_id`, b.`booking_code`, b.`user_id`, u.`name` AS `customer_name`,
       r.`id` AS `room_id`, r.`code` AS `room_code`, r.`name` AS `room_name`, r.`capacity` AS `room_capacity`,
       r.`status` AS `room_status`, b.`start_date`, b.`end_date`, DATEDIFF(b.`end_date`,b.`start_date`) AS `nights`,
       b.`status`, b.`reviewed_by`, reviewer.`name` AS `reviewed_by_name`, b.`reviewed_at`,
       b.`checked_in_by`, keeper.`name` AS `checked_in_by_name`, b.`checked_in_at`,
       bd.`id` AS `booking_detail_id`, bd.`pet_name`, cp.`name` AS `care_package_name`,
       at.`name` AS `animal_type_name`, bd.`initial_condition`
FROM `bookings` b JOIN `users` u ON u.`id`=b.`user_id JOIN `rooms` r ON r.`id`=b.`room_id
JOIN `booking_details` bd ON bd.`booking_id`=b.`id JOIN `care_packages` cp ON cp.`id`=bd.`care_package_id
JOIN `animal_types` at ON at.`id`=cp.`animal_type_id
LEFT JOIN `users` reviewer ON reviewer.`id`=b.`reviewed_by
LEFT JOIN `users` keeper ON keeper.`id`=b.`checked_in_by;

CREATE OR REPLACE VIEW `vw_room_occupancy_today` AS
SELECT r.`id` AS `room_id`, r.`code` AS `room_code`, r.`name` AS `room_name`,
       at.`name` AS `animal_type_name`, r.`capacity`, r.`status` AS `room_status`,
       COUNT(bd.`id`) AS `reserved_animals_today`,
       GREATEST(r.`capacity`-COUNT(bd.`id`),0) AS `remaining_capacity`,
       CASE WHEN r.`status`='maintenance' THEN 'maintenance'
            WHEN COUNT(bd.`id`)>=r.`capacity` THEN 'full'
            WHEN COUNT(bd.`id`)>0 OR r.`status`='occupied' THEN 'occupied'
            ELSE 'available' END AS `availability_today`
FROM `rooms` r JOIN `animal_types` at ON at.`id`=r.`animal_type_id
LEFT JOIN `bookings` b ON b.`room_id`=r.`id` AND b.`status` IN ('pending','confirmed','checked_in')
  AND b.`start_date`<=CURRENT_DATE() AND b.`end_date`>CURRENT_DATE()
LEFT JOIN `booking_details` bd ON bd.`booking_id`=b.`id`
GROUP BY r.`id`,r.`code`,r.`name`,at.`name`,r.`capacity`,r.`status`;

DROP FUNCTION IF EXISTS `fn_booking_nights`;
DELIMITER $$
CREATE FUNCTION `fn_booking_nights`(p_start_date DATE,p_end_date DATE)
RETURNS INT DETERMINISTIC NO SQL
BEGIN
  IF p_start_date IS NULL OR p_end_date IS NULL OR p_end_date<=p_start_date THEN RETURN 0; END IF;
  RETURN DATEDIFF(p_end_date,p_start_date);
END$$

DROP PROCEDURE IF EXISTS `sp_confirm_booking`$$
CREATE PROCEDURE `sp_confirm_booking`(IN p_booking_id BIGINT UNSIGNED,IN p_admin_id BIGINT UNSIGNED)
MODIFIES SQL DATA
BEGIN
  DECLARE v_status VARCHAR(30) DEFAULT NULL;
  DECLARE v_room_id BIGINT UNSIGNED DEFAULT NULL;
  DECLARE v_start DATE DEFAULT NULL; DECLARE v_end DATE DEFAULT NULL;
  DECLARE v_room_status VARCHAR(30) DEFAULT NULL; DECLARE v_capacity INT DEFAULT 0;
  DECLARE v_own INT DEFAULT 0; DECLARE v_other INT DEFAULT 0; DECLARE v_mismatch INT DEFAULT 0;
  DECLARE v_role VARCHAR(50) DEFAULT NULL;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
  START TRANSACTION;
  SELECT `status`,`room_id`,`start_date`,`end_date` INTO v_status,v_room_id,v_start,v_end FROM `bookings` WHERE `id`=p_booking_id FOR UPDATE;
  IF v_status IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Pemesanan tidak ditemukan.'; END IF;
  IF v_status<>'pending' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Pemesanan sudah diproses.'; END IF;
  SELECT `status`,`capacity` INTO v_room_status,v_capacity FROM `rooms` WHERE `id`=v_room_id FOR UPDATE;
  IF v_room_status IS NULL OR v_room_status='maintenance' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kamar tidak tersedia.'; END IF;
  SELECT ro.`name` INTO v_role FROM `roles` ro JOIN `users` u ON u.`role_id`=ro.`id` WHERE u.`id`=p_admin_id FOR UPDATE;
  IF v_role IS NULL OR v_role<>'admin' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Aksi hanya dapat dilakukan oleh admin.'; END IF;
  SELECT COUNT(*) INTO v_own FROM `booking_details` WHERE `booking_id`=p_booking_id;
  SELECT COUNT(*) INTO v_other FROM `booking_details` bd JOIN `bookings` b ON b.`id`=bd.`booking_id`
   WHERE b.`room_id`=v_room_id AND b.`id`<>p_booking_id AND b.`status` IN ('pending','confirmed','checked_in')
     AND b.`start_date`<v_end AND b.`end_date`>v_start;
  SELECT COUNT(*) INTO v_mismatch FROM `booking_details` bd JOIN `care_packages` cp ON cp.`id`=bd.`care_package_id`
   JOIN `rooms` r ON r.`id`=v_room_id WHERE bd.`booking_id`=p_booking_id AND cp.`animal_type_id`<>r.`animal_type_id`;
  IF v_own=0 OR v_own+v_other>v_capacity OR v_mismatch>0 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kapasitas atau jenis hewan kamar tidak sesuai.'; END IF;
  UPDATE `bookings` SET `status`='confirmed',`reviewed_by`=p_admin_id,`reviewed_at`=CURRENT_TIMESTAMP,`updated_at`=CURRENT_TIMESTAMP WHERE `id`=p_booking_id;
  COMMIT;
END$$

DROP PROCEDURE IF EXISTS `sp_reject_booking`$$
CREATE PROCEDURE `sp_reject_booking`(IN p_booking_id BIGINT UNSIGNED,IN p_admin_id BIGINT UNSIGNED)
MODIFIES SQL DATA
BEGIN
  DECLARE v_status VARCHAR(30) DEFAULT NULL; DECLARE v_role VARCHAR(50) DEFAULT NULL;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
  START TRANSACTION;
  SELECT `status` INTO v_status FROM `bookings` WHERE `id`=p_booking_id FOR UPDATE;
  IF v_status IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Pemesanan tidak ditemukan.'; END IF;
  IF v_status<>'pending' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Pemesanan sudah diproses.'; END IF;
  SELECT ro.`name` INTO v_role FROM `roles` ro JOIN `users` u ON u.`role_id`=ro.`id` WHERE u.`id`=p_admin_id FOR UPDATE;
  IF v_role IS NULL OR v_role<>'admin' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Aksi hanya dapat dilakukan oleh admin.'; END IF;
  UPDATE `bookings` SET `status`='rejected',`reviewed_by`=p_admin_id,`reviewed_at`=CURRENT_TIMESTAMP,`updated_at`=CURRENT_TIMESTAMP WHERE `id`=p_booking_id;
  COMMIT;
END$$

DROP PROCEDURE IF EXISTS `sp_check_in_booking`$$
CREATE PROCEDURE `sp_check_in_booking`(IN p_booking_id BIGINT UNSIGNED,IN p_keeper_id BIGINT UNSIGNED,IN p_conditions JSON)
MODIFIES SQL DATA
BEGIN
  DECLARE v_status VARCHAR(30) DEFAULT NULL; DECLARE v_room_id BIGINT UNSIGNED DEFAULT NULL;
  DECLARE v_start DATE DEFAULT NULL; DECLARE v_end DATE DEFAULT NULL; DECLARE v_room_status VARCHAR(30) DEFAULT NULL;
  DECLARE v_capacity INT DEFAULT 0; DECLARE v_own INT DEFAULT 0; DECLARE v_other INT DEFAULT 0;
  DECLARE v_role VARCHAR(50) DEFAULT NULL; DECLARE v_input_count INT DEFAULT 0; DECLARE v_match_count INT DEFAULT 0;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
  START TRANSACTION;
  SELECT `status`,`room_id`,`start_date`,`end_date` INTO v_status,v_room_id,v_start,v_end FROM `bookings` WHERE `id`=p_booking_id FOR UPDATE;
  IF v_status IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Pemesanan tidak ditemukan.'; END IF;
  IF v_status<>'confirmed' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Hanya pemesanan terkonfirmasi yang dapat di-check-in.'; END IF;
  IF p_conditions IS NULL OR JSON_TYPE(p_conditions)<>'ARRAY' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kondisi awal wajib dicatat untuk setiap hewan.'; END IF;
  SELECT ro.`name` INTO v_role FROM `roles` ro JOIN `users` u ON u.`role_id`=ro.`id` WHERE u.`id`=p_keeper_id FOR UPDATE;
  IF v_role IS NULL OR v_role<>'keeper' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Aksi hanya dapat dilakukan oleh keeper.'; END IF;
  SELECT `status`,`capacity` INTO v_room_status,v_capacity FROM `rooms` WHERE `id`=v_room_id FOR UPDATE;
  IF v_room_status IS NULL OR v_room_status NOT IN ('available','occupied') THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kamar sedang tidak dapat digunakan.'; END IF;
  SELECT COUNT(*) INTO v_own FROM `booking_details` WHERE `booking_id`=p_booking_id;
  SELECT COUNT(*) INTO v_input_count FROM JSON_TABLE(p_conditions,'$[*]' COLUMNS(detail_id BIGINT PATH '$.detail_id',condition_text VARCHAR(2000) PATH '$.condition')) jt;
  SELECT COUNT(*) INTO v_match_count FROM `booking_details` bd JOIN JSON_TABLE(p_conditions,'$[*]' COLUMNS(detail_id BIGINT PATH '$.detail_id',condition_text VARCHAR(2000) PATH '$.condition')) jt ON jt.detail_id=bd.`id` WHERE bd.`booking_id`=p_booking_id;
  IF v_own=0 OR v_input_count<>v_own OR v_match_count<>v_own THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kondisi awal harus tepat satu kali untuk setiap hewan.'; END IF;
  SELECT COUNT(*) INTO v_other FROM `booking_details` bd JOIN `bookings` b ON b.`id`=bd.`booking_id`
   WHERE b.`room_id`=v_room_id AND b.`id`<>p_booking_id AND b.`status` IN ('pending','confirmed','checked_in')
     AND b.`start_date`<v_end AND b.`end_date`>v_start;
  IF v_own+v_other>v_capacity THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kapasitas kamar penuh pada jadwal ini.'; END IF;
  UPDATE `booking_details` bd JOIN JSON_TABLE(p_conditions,'$[*]' COLUMNS(detail_id BIGINT PATH '$.detail_id',condition_text VARCHAR(2000) PATH '$.condition')) jt ON jt.detail_id=bd.`id`
   SET bd.`initial_condition`=jt.condition_text,bd.`updated_at`=CURRENT_TIMESTAMP WHERE bd.`booking_id`=p_booking_id;
  UPDATE `bookings` SET `status`='checked_in',`checked_in_by`=p_keeper_id,`checked_in_at`=CURRENT_TIMESTAMP,`updated_at`=CURRENT_TIMESTAMP WHERE `id`=p_booking_id;
  COMMIT;
END$$

DROP TRIGGER IF EXISTS `trg_bookings_validate_insert`$$
CREATE TRIGGER `trg_bookings_validate_insert` BEFORE INSERT ON `bookings` FOR EACH ROW
BEGIN
  IF NEW.`end_date`<=NEW.`start_date` THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Tanggal keluar harus setelah tanggal masuk.'; END IF;
  IF NEW.`status`<>'pending' OR NEW.`reviewed_by` IS NOT NULL OR NEW.`reviewed_at` IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Pemesanan baru harus berstatus pending.'; END IF;
END$$

DROP TRIGGER IF EXISTS `trg_booking_details_validate_insert`$$
CREATE TRIGGER `trg_booking_details_validate_insert` BEFORE INSERT ON `booking_details` FOR EACH ROW
BEGIN
  DECLARE v_room_id BIGINT UNSIGNED DEFAULT NULL; DECLARE v_type BIGINT UNSIGNED DEFAULT NULL;
  DECLARE v_package_type BIGINT UNSIGNED DEFAULT NULL; DECLARE v_capacity INT DEFAULT 0;
  DECLARE v_room_status VARCHAR(30) DEFAULT NULL; DECLARE v_start DATE DEFAULT NULL; DECLARE v_end DATE DEFAULT NULL;
  DECLARE v_count INT DEFAULT 0;
  SELECT b.`room_id`,b.`start_date`,b.`end_date`,r.`animal_type_id`,r.`capacity`,r.`status`
   INTO v_room_id,v_start,v_end,v_type,v_capacity,v_room_status
   FROM `bookings` b JOIN `rooms` r ON r.`id`=b.`room_id` WHERE b.`id`=NEW.`booking_id` AND b.`status`='pending';
  IF v_room_id IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detail hanya dapat ditambahkan ke pemesanan pending.'; END IF;
  IF v_room_status='maintenance' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kamar sedang dalam perawatan.'; END IF;
  SELECT `animal_type_id` INTO v_package_type FROM `care_packages` WHERE `id`=NEW.`care_package_id`;
  IF v_package_type IS NULL OR v_package_type<>v_type THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Jenis hewan paket tidak sesuai dengan kamar.'; END IF;
  SELECT COUNT(*) INTO v_count FROM `booking_details` bd JOIN `bookings` b ON b.`id`=bd.`booking_id`
   WHERE b.`room_id`=v_room_id AND b.`status` IN ('pending','confirmed','checked_in') AND b.`start_date`<v_end AND b.`end_date`>v_start;
  IF v_count+1>v_capacity THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kapasitas kamar telah penuh.'; END IF;
END$$

DROP TRIGGER IF EXISTS `trg_bookings_validate_update`$$
CREATE TRIGGER `trg_bookings_validate_update` BEFORE UPDATE ON `bookings` FOR EACH ROW
BEGIN
  DECLARE v_admin_role VARCHAR(50) DEFAULT NULL; DECLARE v_keeper_role VARCHAR(50) DEFAULT NULL;
  DECLARE v_room_type BIGINT UNSIGNED DEFAULT NULL; DECLARE v_capacity INT DEFAULT 0;
  DECLARE v_room_status VARCHAR(30) DEFAULT NULL; DECLARE v_own INT DEFAULT 0;
  DECLARE v_other INT DEFAULT 0; DECLARE v_mismatch INT DEFAULT 0; DECLARE v_missing INT DEFAULT 0;
  IF NEW.`end_date`<=NEW.`start_date` THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Tanggal keluar harus setelah tanggal masuk.'; END IF;
  IF OLD.`status`='pending' AND NEW.`status` NOT IN ('pending','confirmed','rejected') THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Pemesanan pending hanya dapat dikonfirmasi atau ditolak.'; END IF;
  IF OLD.`status`='rejected' AND NEW.`status`<>'rejected' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Pemesanan ditolak tidak dapat diproses ulang.'; END IF;
  IF OLD.`status`='confirmed' AND NEW.`status` NOT IN ('confirmed','checked_in','checked_out','completed') THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Perubahan status pemesanan tidak valid.'; END IF;
  IF NEW.`status` IN ('confirmed','rejected') THEN
    IF NEW.`reviewed_by` IS NULL OR NEW.`reviewed_at` IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Admin dan waktu tindakan wajib dicatat.'; END IF;
    SELECT ro.`name` INTO v_admin_role FROM `users` u JOIN `roles` ro ON ro.`id`=u.`role_id` WHERE u.`id`=NEW.`reviewed_by`;
    IF v_admin_role IS NULL OR v_admin_role<>'admin' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Pemeriksa harus ber-role admin.'; END IF;
  END IF;
  IF NEW.`status` IN ('confirmed','checked_in') THEN
    IF NEW.`room_id` IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kamar wajib ditetapkan.'; END IF;
    SELECT `animal_type_id`,`capacity`,`status` INTO v_room_type,v_capacity,v_room_status FROM `rooms` WHERE `id`=NEW.`room_id` FOR UPDATE;
    IF v_room_type IS NULL OR v_room_status NOT IN ('available','occupied') THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kamar sedang tidak dapat digunakan.'; END IF;
    SELECT COUNT(*) INTO v_own FROM `booking_details` WHERE `booking_id`=NEW.`id`;
    SELECT COUNT(*) INTO v_other FROM `booking_details` bd JOIN `bookings` b ON b.`id`=bd.`booking_id`
     WHERE b.`room_id`=NEW.`room_id` AND b.`id`<>NEW.`id` AND b.`status` IN ('pending','confirmed','checked_in')
       AND b.`start_date`<NEW.`end_date` AND b.`end_date`>NEW.`start_date`;
    SELECT COUNT(*) INTO v_mismatch FROM `booking_details` bd JOIN `care_packages` cp ON cp.`id`=bd.`care_package_id`
     WHERE bd.`booking_id`=NEW.`id` AND cp.`animal_type_id`<>v_room_type;
    IF v_own=0 OR v_own+v_other>v_capacity OR v_mismatch>0 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kapasitas atau jenis hewan kamar tidak sesuai.'; END IF;
  END IF;
  IF NEW.`status`='checked_in' THEN
    IF NEW.`checked_in_at` IS NULL OR NEW.`checked_in_by` IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Keeper dan waktu check-in wajib dicatat.'; END IF;
    SELECT ro.`name` INTO v_keeper_role FROM `users` u JOIN `roles` ro ON ro.`id`=u.`role_id` WHERE u.`id`=NEW.`checked_in_by`;
    IF v_keeper_role IS NULL OR v_keeper_role<>'keeper' THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Pencatat harus ber-role keeper.'; END IF;
    SELECT COUNT(*) INTO v_missing FROM `booking_details` WHERE `booking_id`=NEW.`id` AND (`initial_condition` IS NULL OR CHAR_LENGTH(TRIM(`initial_condition`))=0);
    IF v_missing>0 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Kondisi awal setiap hewan wajib dicatat.'; END IF;
  END IF;
END$$

DROP TRIGGER IF EXISTS `trg_bookings_mark_room_occupied`$$
CREATE TRIGGER `trg_bookings_mark_room_occupied` AFTER UPDATE ON `bookings` FOR EACH ROW
BEGIN
  IF OLD.`status`<>'checked_in' AND NEW.`status`='checked_in' THEN
    UPDATE `rooms` SET `status`='occupied',`updated_at`=CURRENT_TIMESTAMP WHERE `id`=NEW.`room_id`;
  END IF;
END$$
DELIMITER ;
