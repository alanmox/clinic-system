-- ClinicCare Database Schema
-- MySQL 8.0+ / MariaDB 10.5+

CREATE DATABASE IF NOT EXISTS `clinic_db`
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE `clinic_db`;

-- ─── Users ────────────────────────────────────────────────
CREATE TABLE `users` (
    `id`            INT             NOT NULL AUTO_INCREMENT,
    `username`      VARCHAR(50)     NOT NULL,
    `email`         VARCHAR(100)    NOT NULL,
    `password_hash` VARCHAR(255)    NOT NULL,
    `role`          ENUM('patient','admin') NOT NULL DEFAULT 'patient',
    `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_username` (`username`),
    UNIQUE KEY `uk_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Patients ─────────────────────────────────────────────
CREATE TABLE `patients` (
    `id`        INT          NOT NULL AUTO_INCREMENT,
    `user_id`   INT          NOT NULL,
    `full_name` TEXT         NOT NULL COMMENT 'AES-256-CBC encrypted',
    `phone`     VARCHAR(255) NOT NULL COMMENT 'AES-256-CBC encrypted',
    `address`   TEXT         DEFAULT NULL COMMENT 'AES-256-CBC encrypted',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_user_id` (`user_id`),
    CONSTRAINT `fk_patients_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Doctors ──────────────────────────────────────────────
CREATE TABLE `doctors` (
    `id`              INT          NOT NULL AUTO_INCREMENT,
    `full_name`       VARCHAR(100) NOT NULL,
    `specialization`  VARCHAR(100) NOT NULL,
    `available_days`  VARCHAR(100) NOT NULL COMMENT 'e.g. Mon,Wed,Fri',
    `phone`           VARCHAR(50)  NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Appointments ─────────────────────────────────────────
CREATE TABLE `appointments` (
    `id`         INT      NOT NULL AUTO_INCREMENT,
    `patient_id` INT      NOT NULL,
    `doctor_id`  INT      NOT NULL,
    `date`       DATE     NOT NULL,
    `time`       TIME     NOT NULL,
    `reason`     TEXT     NOT NULL COMMENT 'AES-256-CBC encrypted',
    `status`     ENUM('pending','approved','cancelled','completed') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_patient_id` (`patient_id`),
    KEY `idx_doctor_id`  (`doctor_id`),
    KEY `idx_date`       (`date`),
    KEY `idx_status`     (`status`),
    CONSTRAINT `fk_appointments_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_appointments_doctor`  FOREIGN KEY (`doctor_id`)  REFERENCES `doctors`  (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Seed: default admin (password: admin123) ─────────────
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`) VALUES
('admin', 'admin@cliniccare.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- ^ password hash is for "admin123" (production: change immediately)

-- ─── Seed: sample doctors ─────────────────────────────────
INSERT INTO `doctors` (`full_name`, `specialization`, `available_days`, `phone`) VALUES
('Dr. Alice Mushi',      'Pediatrics',    'Mon, Wed, Fri', '+255-712-100001'),
('Dr. Bob Selemani',     'Cardiology',    'Tue, Thu, Sat', '+255-713-100002'),
('Dr. Clara John',       'Dermatology',   'Mon, Tue, Wed', '+255-714-100003'),
('Dr. David Nkya',       'Gynecology',    'Wed, Thu, Fri', '+255-715-100004'),
('Dr. Esther Mwangi',    'Ophthalmology', 'Mon, Thu, Sat', '+255-716-100005');
