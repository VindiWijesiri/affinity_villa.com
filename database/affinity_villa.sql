-- Affinity Villa Database Schema & Seed Data
-- Compatible with MySQL / MariaDB (phpMyAdmin)

CREATE DATABASE IF NOT EXISTS `affinity_villa`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `affinity_villa`;

-- 1. Users table (Guests & Admins)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('guest', 'admin') NOT NULL DEFAULT 'guest',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Password Resets table
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(150) NOT NULL,
  `token` VARCHAR(128) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reset_email` (`email`),
  KEY `idx_reset_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Villas table (single Affinity Villa Dikoya property)
CREATE TABLE IF NOT EXISTS `villas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `bedrooms` INT NOT NULL DEFAULT 4,
  `bathrooms` INT NOT NULL DEFAULT 4,
  `max_guests` INT NOT NULL DEFAULT 12,
  `price_per_night` DECIMAL(10,2) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_villa_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bookings table
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_ref` VARCHAR(20) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `villa_id` INT UNSIGNED NOT NULL,
  `check_in` DATE NOT NULL,
  `check_out` DATE NOT NULL,
  `guests` INT NOT NULL DEFAULT 2,
  `guest_identity_no` VARCHAR(60) NOT NULL DEFAULT '',
  `total_nights` INT NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `special_requests` TEXT DEFAULT NULL,
  `status` ENUM('pending', 'confirmed', 'cancelled', 'completed') NOT NULL DEFAULT 'confirmed',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_booking_ref` (`booking_ref`),
  KEY `idx_booking_dates` (`villa_id`, `check_in`, `check_out`, `status`),
  CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bookings_villa` FOREIGN KEY (`villa_id`) REFERENCES `villas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Testimonials / Guest Feedbacks table
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `guest_name` VARCHAR(120) NOT NULL,
  `guest_location` VARCHAR(120) NOT NULL DEFAULT 'Sri Lanka',
  `rating` TINYINT NOT NULL DEFAULT 5,
  `stay_type` VARCHAR(80) NOT NULL DEFAULT 'Family Getaway',
  `message` TEXT NOT NULL,
  `is_approved` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_testimonials_approved` (`is_approved`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Contact Messages table
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `subject` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Homepage Hero Banners (exactly 3 rotatable slides)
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

-- 8. Bank Accounts table (for booking invoices)
CREATE TABLE IF NOT EXISTS `bank_accounts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `bank_name` VARCHAR(120) NOT NULL,
  `branch` VARCHAR(120) NOT NULL DEFAULT '',
  `account_name` VARCHAR(150) NOT NULL,
  `account_number` VARCHAR(60) NOT NULL,
  `swift_code` VARCHAR(40) NOT NULL DEFAULT '',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Invoices table (sent to booked guests as PDF)
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_number` VARCHAR(30) NOT NULL,
  `booking_id` INT UNSIGNED NOT NULL,
  `guest_name` VARCHAR(150) NOT NULL,
  `guest_email` VARCHAR(150) NOT NULL,
  `guest_contact` VARCHAR(40) NOT NULL DEFAULT '',
  `guest_identity_no` VARCHAR(60) NOT NULL DEFAULT '',
  `adults` INT UNSIGNED NOT NULL DEFAULT 1,
  `kids` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `advance_amount` DECIMAL(10,2) NOT NULL,
  `balance_amount` DECIMAL(10,2) NOT NULL,
  `payment_due_hours` INT UNSIGNED NOT NULL DEFAULT 24,
  `bank_account_ids` TEXT DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `sent_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_invoice_number` (`invoice_number`),
  KEY `idx_invoices_booking` (`booking_id`),
  CONSTRAINT `fk_invoices_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Admin & Demo Guest User
-- Admin password: Admin@123 | Guest password: Guest@123
INSERT INTO `users` (`full_name`, `email`, `phone`, `password_hash`, `role`) VALUES
('Affinity Villa Admin', 'admin@affinityvilla.com', '+94 77 755 4542', '$2y$10$BJauNldKWxyRuXk7slcEN.okIjWBacUHn3xiGUXJz53Igq6aSclAW', 'admin'),
('Kasun Perera', 'guest@affinityvilla.com', '+94 71 234 5678', '$2y$10$faqwAHNHUMKKCNvApKMH6eLvLFVCU3N81JaqS2C4j/IP7dv7neEea', 'guest')
ON DUPLICATE KEY UPDATE `full_name` = VALUES(`full_name`);

-- Seed single Affinity Villa Dikoya property
INSERT INTO `villas` (`name`, `slug`, `tagline`, `description`, `bedrooms`, `bathrooms`, `max_guests`, `price_per_night`, `image_path`, `is_active`) VALUES
('Affinity Villa Dikoya', 'affinity-villa-dikoya', 'Mountain-View Villa Retreat in Dickoya, Sri Lanka', 'Nestled in Dickoya''s mystic hill country at Mandakini Lands, 53, Ottery Road, Affinity Villa Dikoya is a single exclusive sanctuary with mountain-view rooms, furnished balconies, a shared kitchen, garden terraces, free Wi-Fi, free private parking, and chef service on request. Close to Christ Church Warleigh and Castlereagh Reservoir.', 4, 4, 12, 45000.00, 'assets/images/villa/gallery-07.jpg', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `tagline` = VALUES(`tagline`), `description` = VALUES(`description`), `max_guests` = VALUES(`max_guests`), `image_path` = VALUES(`image_path`), `is_active` = 1;

-- Seed 3 Homepage Hero Banners
INSERT INTO `banners` (`slot`, `title`, `image_path`, `is_active`) VALUES
(1, 'Affinity Villa Dikoya', 'assets/images/villa/gallery-07.jpg', 1),
(2, 'Twilight Terraces', 'assets/images/villa/gallery-04.jpg', 1),
(3, 'Mountain-View Bedroom', 'assets/images/villa/gallery-01.jpg', 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `image_path` = VALUES(`image_path`);

-- Seed Sample Testimonials
INSERT INTO `testimonials` (`guest_name`, `guest_location`, `rating`, `stay_type`, `message`, `is_approved`) VALUES
('Nadeesha & Family', 'Colombo, Sri Lanka', 5, 'Family Getaway', 'An unforgettable retreat in Dickoya! The misty mountain views from the veranda every morning were magical, and the in-house chef prepared the most delicious Sri Lankan breakfast. Spotlessly clean and very welcoming.', 1),
('Oliver Bennett', 'London, UK', 5, 'Group Retreat', 'We booked two villas for our group of 14 before hiking Adam''s Peak. Four attached bathrooms per villa made it effortless, hot water 24/7 was a blessing after the trek, and the BBQ night was the highlight of our trip!', 1),
('Dilshan Jayasuriya', 'Kandy, Sri Lanka', 5, 'Weekend Escape', 'Peaceful, private, and remarkably affordable for the luxury it offers. Castlereagh Reservoir is just a short drive away, and coming back to a warm living room with Netflix and mountain mist felt just like home.', 1),
('Priya & Friends', 'Galle, Sri Lanka', 5, 'Friends Reunion', 'Everything from the Wi-Fi and kitchen amenities to the daily housekeeping exceeded our expectations. Affinity Villa truly delivers warmth and tranquility in the heart of Hatton.', 1);
