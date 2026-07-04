-- =====================================================================
-- SECR4483 SECURE PROGRAMMING: ALTERNATIVE ASSESSMENT
-- DB SCHEMA & INITIALIZATION SCRIPT: medic_vault_db
-- =====================================================================
CREATE DATABASE IF NOT EXISTS `medic_vault_db` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `medic_vault_db`;

-- ---------------------------------------------------------------------
-- TABLE STRUCTURE FOR: patient_records
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `patient_records`;
CREATE TABLE `patient_records` (
 `id` INT AUTO_INCREMENT PRIMARY KEY,
 `name` VARCHAR(255) NOT NULL,
 `illness_history` TEXT NOT NULL,
 `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- TABLE STRUCTURE FOR: staff_credentials
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `staff_credentials`;
CREATE TABLE `staff_credentials` (
 `id` INT AUTO_INCREMENT PRIMARY KEY,
 `username` VARCHAR(100) NOT NULL UNIQUE,
 `auth_key_hash` VARCHAR(255) NOT NULL,
 `role` VARCHAR(50) NOT NULL,
 `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- SEED DATA: REFACTORED SECURE PRODUCTION RECORDS (Argon2id Hashed)
-- ---------------------------------------------------------------------
INSERT INTO `patient_records` (`name`, `illness_history`) VALUES 
('John Doe', 'DIAGNOSIS: Stage-2 Carcinoma. TREATMENT: Chemotherapy cycle 1. STATUS: Critical.'),
('Jane Smith', 'DIAGNOSIS: Stage-2 Carcinoma. TREATMENT: Radiation therapy. STATUS: Stable.'),
('Robert Thorne', 'DIAGNOSIS: Acute Type-2 Diabetes. TREATMENT: Insulin regimen. STATUS: Managed.'),
('Siti Aminah', 'DIAGNOSIS: Acute Type-2 Diabetes. TREATMENT: Metformin regimen. STATUS: Monitored.');

-- Refactored Argon2id hashes for staff credentials
INSERT INTO `staff_credentials` (`username`, `auth_key_hash`, `role`) VALUES 
('dr_faizal', '$argon2id$v=19$m=65536,t=4,p=1$Z3p5T3p2T3p2T3p2T3p2Tw$5xR8qZ2mK7vP9xT3vZ1wY4uI6oO0pA3sD5fG7hJ9kL0', 'Consultant Physician'),
('dr_sharifah', '$argon2id$v=19$m=65536,t=4,p=1$WDF2WDF2WDF2WDF2WDF2Ww$9yS9rA3nL8wQ0yU4wA2xZ5vJ7pP1qB4tE6gH8iK1mM1', 'Chief Medical Officer');
