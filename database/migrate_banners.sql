-- Run this in phpMyAdmin if your affinity_villa database already exists.
USE `affinity_villa`;

CREATE TABLE IF NOT EXISTS `banners` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slot` TINYINT UNSIGNED NOT NULL,
  `title` VARCHAR(120) NOT NULL DEFAULT '',
  `image_path` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_banner_slot` (`slot`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `banners` (`slot`, `title`, `image_path`, `is_active`) VALUES
(1, 'Affinity Villa Dikoya', 'assets/images/villa/gallery-07.jpg', 1),
(2, 'Twilight Terraces', 'assets/images/villa/gallery-04.jpg', 1),
(3, 'Mountain-View Bedroom', 'assets/images/villa/gallery-01.jpg', 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `image_path` = VALUES(`image_path`);
