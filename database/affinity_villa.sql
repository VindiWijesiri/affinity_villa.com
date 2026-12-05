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

-- 3. Villas table (Up to 3 exclusive villas available)
CREATE TABLE IF NOT EXISTS `villas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `bedrooms` INT NOT NULL DEFAULT 4,
  `bathrooms` INT NOT NULL DEFAULT 4,
  `max_guests` INT NOT NULL DEFAULT 10,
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

-- Seed Admin & Demo Guest User
-- Admin password: Admin@123 | Guest password: Guest@123
INSERT INTO `users` (`full_name`, `email`, `phone`, `password_hash`, `role`) VALUES
('Affinity Villa Admin', 'admin@affinityvilla.com', '+94 77 755 4542', '$2y$10$BJauNldKWxyRuXk7slcEN.okIjWBacUHn3xiGUXJz53Igq6aSclAW', 'admin'),
('Kasun Perera', 'guest@affinityvilla.com', '+94 71 234 5678', '$2y$10$faqwAHNHUMKKCNvApKMH6eLvLFVCU3N81JaqS2C4j/IP7dv7neEea', 'guest')
ON DUPLICATE KEY UPDATE `full_name` = VALUES(`full_name`);

-- Seed 3 Affinity Villas (matching the up-to-3-villas exclusive retreat)
INSERT INTO `villas` (`name`, `slug`, `tagline`, `description`, `bedrooms`, `bathrooms`, `max_guests`, `price_per_night`, `image_path`, `is_active`) VALUES
('Affinity Villa — Emerald Peak', 'emerald-peak', 'Flagship 4-Bedroom A-Frame Mountain Sanctuary', 'Our signature A-frame villa featuring four spacious bedrooms with attached bathrooms, expansive veranda, dining hall, fully equipped family kitchen, Netflix, Wi-Fi, BBQ machine, and breathtaking panoramic views of Dickoya.', 4, 4, 10, 45000.00, 'assets/images/hero-villa.jpg', 1),
('Affinity Villa — Tea Mist Residence', 'tea-mist-residence', 'Serene Hill-Country Retreat for Families & Groups', 'Cradled amidst lush tea estates in Dickoya, offering four serene bedrooms, four attached modern bathrooms, cozy living lounge, in-house chef service, 24/7 hot water, and private mountain-view balconies.', 4, 4, 10, 42000.00, 'assets/images/villa-aerial.jpg', 1),
('Affinity Villa — Highland Crest', 'highland-crest', 'Private Ridge Villa with Panoramic Veranda', 'Ideal for extended family gatherings and group retreats. Features four bedrooms, four attached bathrooms, indoor dining, BBQ terrace, daily housekeeping, and seamless access to Hatton and Nuwara Eliya.', 4, 4, 10, 42000.00, 'assets/images/villa-interior.jpg', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Seed Sample Testimonials
INSERT INTO `testimonials` (`guest_name`, `guest_location`, `rating`, `stay_type`, `message`, `is_approved`) VALUES
('Nadeesha & Family', 'Colombo, Sri Lanka', 5, 'Family Getaway', 'An unforgettable retreat in Dickoya! The misty mountain views from the veranda every morning were magical, and the in-house chef prepared the most delicious Sri Lankan breakfast. Spotlessly clean and very welcoming.', 1),
('Oliver Bennett', 'London, UK', 5, 'Group Retreat', 'We booked two villas for our group of 14 before hiking Adam''s Peak. Four attached bathrooms per villa made it effortless, hot water 24/7 was a blessing after the trek, and the BBQ night was the highlight of our trip!', 1),
('Dilshan Jayasuriya', 'Kandy, Sri Lanka', 5, 'Weekend Escape', 'Peaceful, private, and remarkably affordable for the luxury it offers. Castlereigh Reservoir is just a short drive away, and coming back to a warm living room with Netflix and mountain mist felt just like home.', 1),
('Priya & Friends', 'Galle, Sri Lanka', 5, 'Friends Reunion', 'Everything from the Wi-Fi and kitchen amenities to the daily housekeeping exceeded our expectations. Affinity Villa truly delivers warmth and tranquility in the heart of Hatton.', 1);
