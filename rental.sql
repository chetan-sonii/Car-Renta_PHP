-- rental_seed.sql
-- Creates database, tables (if not exists), and inserts demo data

-- 1) Create database
CREATE DATABASE IF NOT EXISTS `rental`
  CHARACTER SET = utf8mb4
  COLLATE = utf8mb4_general_ci;
USE `rental`;

-- 2) Users table
CREATE TABLE IF NOT EXISTS `user` (
                                      `id` INT NOT NULL AUTO_INCREMENT,
                                      `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL, -- demo: plaintext / placeholder; replace with password_hash in production
    `phone` VARCHAR(30) DEFAULT NULL,
    `role` ENUM('user','admin') NOT NULL DEFAULT 'user',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3) Car table
CREATE TABLE IF NOT EXISTS `car` (
                                     `car_id` INT NOT NULL AUTO_INCREMENT,
                                     `car_name` VARCHAR(200) NOT NULL,
    `car_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `car_img` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`car_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4) Bike table
CREATE TABLE IF NOT EXISTS `bike` (
                                      `bike_id` INT NOT NULL AUTO_INCREMENT,
                                      `bike_name` VARCHAR(200) NOT NULL,
    `bike_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `bike_img` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`bike_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5) Bookings table
CREATE TABLE IF NOT EXISTS `bookings` (
                                          `id` INT NOT NULL AUTO_INCREMENT,
                                          `user_id` INT DEFAULT NULL,
                                          `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(30) DEFAULT NULL,
    `starting_city` VARCHAR(100) DEFAULT NULL,
    `end_city` VARCHAR(100) DEFAULT NULL,
    `vehicle_type` ENUM('car','bike') DEFAULT 'car',
    `car_id` INT DEFAULT NULL,
    `bike_id` INT DEFAULT NULL,
    `car_name` VARCHAR(200) DEFAULT NULL,   -- denormalized for history/readability
    `price` DECIMAL(10,2) NOT NULL DEFAULT 1000.00,
    `status` ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
    `message` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX (`user_id`),
    INDEX (`car_id`),
    INDEX (`bike_id`),
    CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_bookings_car` FOREIGN KEY (`car_id`) REFERENCES `car`(`car_id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_bookings_bike` FOREIGN KEY (`bike_id`) REFERENCES `bike`(`bike_id`) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6) Seed data
-- Use INSERT IGNORE so re-running this script does not duplicate identical rows.
SET FOREIGN_KEY_CHECKS=0;

-- Users
INSERT IGNORE INTO `user` (id, name, email, password, phone, role, created_at) VALUES
(1, 'Admin User',      'admin@rental.example',  'password123', '+91-9876543210', 'admin', '2025-12-01 09:00:00'),
(2, 'Alice Kumar',     'alice.kumar@example.com','password123', '+91-9123456780', 'user', '2026-01-05 11:20:00'),
(3, 'Rajesh Patel',    'rajesh.patel@example.com','password123', '+91-9988776655', 'user', '2026-01-15 14:00:00'),
(4, 'Sneha Rao',       'sneha.rao@example.com', 'password123', '+91-9012345678', 'user', '2026-02-02 16:10:00'),
(5, 'Vikram Singh',    'vikram.singh@example.com','password123', '+91-9554433221', 'user', '2026-02-10 08:30:00');

-- Cars
INSERT IGNORE INTO `car` (car_id, car_name, car_price, car_img, created_at) VALUES
(1, 'Toyota Camry',      4500.00, 'uploads/cars/toyota_camry.jpg', '2025-11-30 10:00:00'),
(2, 'Honda Accord',      4200.00, 'uploads/cars/honda_accord.jpg', '2025-12-15 12:30:00'),
(3, 'Ford Mustang',      7500.00, 'uploads/cars/ford_mustang.jpg', '2025-12-20 09:40:00'),
(4, 'Tesla Model 3',     9800.00, 'uploads/cars/tesla_model3.jpg', '2026-01-02 15:00:00'),
(5, 'Hyundai Sonata',    3800.00, 'uploads/cars/hyundai_sonata.jpg', '2026-01-10 13:15:00'),
(6, 'BMW 3 Series',      8600.00, 'uploads/cars/bmw_3.jpg', '2026-01-22 11:55:00'),
(7, 'Mercedes C-Class',  9100.00, 'uploads/cars/mercedes_c.jpg', '2026-01-25 10:22:00'),
(8, 'Toyota RAV4',       5000.00, 'uploads/cars/toyota_rav4.jpg', '2026-02-01 09:10:00');

-- Bikes
INSERT IGNORE INTO `bike` (bike_id, bike_name, bike_price, bike_img, created_at) VALUES
(1, 'Royal Enfield Classic 350', 800.00, 'uploads/bikes/re_classic350.jpg', '2025-12-05 10:15:00'),
(2, 'Bajaj Pulsar 150',          400.00, 'uploads/bikes/pulsar_150.jpg', '2025-12-18 11:05:00'),
(3, 'Honda CB Shine',            350.00, 'uploads/bikes/cb_shine.jpg', '2026-01-07 09:30:00'),
(4, 'TVS Apache RTR 160',        420.00, 'uploads/bikes/apache_rtr.jpg', '2026-01-12 14:05:00'),
(5, 'KTM Duke 200',              950.00, 'uploads/bikes/ktm_duke200.jpg', '2026-02-03 13:20:00'),
(6, 'Hero Splendor Plus',        320.00, 'uploads/bikes/splendor_plus.jpg', '2026-02-11 08:45:00');

-- Bookings
-- Mix of car and bike bookings, realistic timestamps and differing prices
INSERT IGNORE INTO `bookings`
(id, user_id, name, email, phone, starting_city, end_city, vehicle_type, car_id, bike_id, car_name, price, status, message, created_at)
VALUES
(1, 2, 'Alice Kumar',  'alice.kumar@example.com',  '+91-9123456780', 'Mumbai', 'Pune',   'car', 1, NULL, 'Toyota Camry', 4500.00, 'confirmed', 'Need child seat', '2026-02-01 09:15:00'),
(2, 3, 'Rajesh Patel', 'rajesh.patel@example.com', '+91-9988776655', 'Delhi', 'Agra',    'car', 5, NULL, 'Hyundai Sonata', 3800.00, 'confirmed', 'Pickup at airport', '2026-02-03 12:40:00'),
(3, 4, 'Sneha Rao',    'sneha.rao@example.com',    '+91-9012345678', 'Chennai','Bangalore','car', 8, NULL, 'Toyota RAV4', 5000.00, 'pending', 'No luggage', '2026-02-05 08:20:00'),
(4, 5, 'Vikram Singh', 'vikram.singh@example.com', '+91-9554433221', 'Pune', 'Mumbai',  'car', 2, NULL, 'Honda Accord', 4200.00, 'confirmed', NULL, '2026-02-07 17:05:00'),
(5, 2, 'Alice Kumar',  'alice.kumar@example.com',  '+91-9123456780', 'Mumbai','Lonavala','bike', NULL, 1, 'Royal Enfield Classic 350', 800.00, 'confirmed', 'Helmet required', '2026-02-08 09:50:00'),
(6, 3, 'Rajesh Patel', 'rajesh.patel@example.com', '+91-9988776655', 'Bangalore','Mysore','bike', NULL, 5, 'KTM Duke 200', 950.00, 'pending', NULL, '2026-02-09 11:12:00'),
(7, 4, 'Sneha Rao',    'sneha.rao@example.com',    '+91-9012345678', 'Hyderabad','Vijayawada','car', 4, NULL, 'Tesla Model 3', 9800.00, 'cancelled', 'Changed plans', '2026-02-11 14:30:00'),
(8, 5, 'Vikram Singh', 'vikram.singh@example.com', '+91-9554433221', 'Mumbai','Goa', 'car', 3, NULL, 'Ford Mustang', 7500.00, 'confirmed', 'Two drivers', '2026-02-12 07:45:00'),
(9, 2, 'Alice Kumar',  'alice.kumar@example.com',  '+91-9123456780', 'Ahmedabad','Surat', 'car', 1, NULL, 'Toyota Camry', 4500.00, 'confirmed', NULL, '2026-02-13 10:30:00'),
(10,3, 'Rajesh Patel', 'rajesh.patel@example.com', '+91-9988776655', 'Pune','Nagpur',    'car', 8, NULL, 'Toyota RAV4', 5000.00, 'pending', NULL, '2026-02-14 15:05:00'),
(11,4, 'Sneha Rao',    'sneha.rao@example.com',    '+91-9012345678', 'Indore','Bhopal',  'bike', NULL, 2, 'Bajaj Pulsar 150', 400.00, 'confirmed', 'Self-drive', '2026-02-15 09:20:00'),
(12,5, 'Vikram Singh', 'vikram.singh@example.com', '+91-9554433221', 'Kanpur','Lucknow', 'car', 6, NULL, 'BMW 3 Series', 8600.00, 'confirmed', NULL, '2026-02-16 18:00:00');

SET FOREIGN_KEY_CHECKS=1;

-- 7) Useful quick checks (optional)
-- SELECT COUNT(*) FROM user;
-- SELECT COUNT(*) FROM car;
-- SELECT COUNT(*) FROM bike;
-- SELECT COUNT(*) FROM bookings;
-- SELECT SUM(price) AS total_revenue FROM bookings WHERE status = 'confirmed';

-- End of script