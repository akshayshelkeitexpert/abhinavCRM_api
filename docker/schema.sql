-- Abhinav CRM - MySQL schema for local/Docker
-- Database 'cms' is created by MYSQL_DATABASE in docker-compose

CREATE DATABASE IF NOT EXISTS `cms` DEFAULT CHARACTER SET utf8mb4;
USE `cms`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- users: roles 1=SA, 2=A, 3=T(technician), 4=ORG(company), 5=NU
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
  PRIMARY KEY (`user_id`),
  KEY `user_role` (`user_role`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- complaint_master: company_id references users.user_id (company role)
CREATE TABLE IF NOT EXISTS `complaint_master` (
  `complaint_id` int unsigned NOT NULL AUTO_INCREMENT,
  `complaint_date` datetime DEFAULT NULL,
  `complaint_desc` text,
  `company_id` int unsigned DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(50) DEFAULT NULL,
  `customer_address` text,
  `status` tinyint DEFAULT 1,
  `updated_date` datetime DEFAULT NULL,
  `updated_by` int unsigned DEFAULT NULL,
  PRIMARY KEY (`complaint_id`),
  KEY `company_id` (`company_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- solutions_master: technician_id references users.user_id (technician role)
CREATE TABLE IF NOT EXISTS `solutions_master` (
  `complaint_id` int unsigned NOT NULL,
  `technician_id` int unsigned DEFAULT 0,
  `complaint_status` varchar(50) DEFAULT NULL,
  `solution` text,
  `material` text,
  `status` tinyint DEFAULT 1,
  `assined_date` datetime DEFAULT NULL,
  `solution_date` datetime DEFAULT NULL,
  PRIMARY KEY (`complaint_id`),
  KEY `technician_id` (`technician_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- Optional: one admin user for testing (password: admin123 - change in production)
-- INSERT INTO `users` (`user_name`,`user_company_name`,`user_email`,`user_phone`,`user_username`,`user_password`,`user_address`,`status`,`user_role`,`created_date`,`updated_date`) VALUES
-- ('Admin','','admin@local.test','','admin','admin123','',1,1,now(),now());
