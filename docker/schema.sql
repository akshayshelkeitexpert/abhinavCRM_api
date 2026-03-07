-- Abhinav MEP CRM - Database: abhinavmep_db
-- Tables: users (login/signup), contacts, quotes

CREATE DATABASE IF NOT EXISTS `abhinavmep_db` DEFAULT CHARACTER SET utf8mb4;
USE `abhinavmep_db`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- users: login & signup (roles 1=SA, 2=A, 3=T, 4=ORG, 5=NU)
-- user_id PK, user_name, user_company_name, user_email, user_phone, user_username, user_password, user_address, status, user_role, is_user_verified, user_otp, otp_expiry, created_date, updated_date
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_name` varchar(255) DEFAULT NULL,
  `user_company_name` varchar(255) DEFAULT NULL,
  `user_email` varchar(255) DEFAULT NULL,
  `user_phone` varchar(50) DEFAULT NULL,
  `user_username` varchar(100) DEFAULT NULL,
  `user_password` varchar(255) DEFAULT NULL,
  `user_address` text,
  `status` tinyint DEFAULT 1,
  `user_role` tinyint DEFAULT 4,
  `is_user_verified` tinyint DEFAULT 0,
  `user_otp` varchar(20) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_active` tinyint DEFAULT 1,
  PRIMARY KEY (`user_id`),
  KEY `status` (`status`),
  KEY `user_role` (`user_role`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample users (passwords are plain text for demo; use email or username to login)
-- Roles: 1=SA, 2=A, 3=T, 4=ORG, 5=NU
INSERT INTO `users` (
  `user_name`, `user_company_name`, `user_email`, `user_phone`, `user_username`, `user_password`, `user_address`,
  `status`, `user_role`, `is_user_verified`, `created_date`, `updated_date`, `is_active`
) VALUES
  ('Admin User', 'Abhinav MEP', 'admin@abhinavmep.com', '+91 9876543210', 'admin', 'admin123', 'Mumbai, India', 1, 1, 1, NOW(), NOW(), 1),
  ('John Doe', 'ABC Builders', 'john@abcbuilders.com', '+91 9123456789', 'johndoe', 'password123', 'Pune, India', 1, 4, 1, NOW(), NOW(), 1),
  ('Jane Smith', 'Metro Infra', 'jane@metroinfra.in', '+91 9988776655', 'janesmith', 'password123', 'Delhi, India', 1, 4, 1, NOW(), NOW(), 1);

-- contacts: from contact form (name, email, subject, message)
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(500) DEFAULT NULL,
  `message` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `is_active` tinyint DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `email` (`email`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- quotes: from quote form (name, email, phone, type, timeline, budget, message)
CREATE TABLE IF NOT EXISTS `quotes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL COMMENT 'residential|commercial|renovation|extension|infrastructure|other',
  `timeline` varchar(50) DEFAULT NULL COMMENT 'asap|1-3months|3-6months|6-12months|planning',
  `budget` varchar(100) DEFAULT NULL,
  `message` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `is_active` tinyint DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `email` (`email`),
  KEY `type` (`type`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
