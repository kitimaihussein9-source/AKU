-- AKU Equipment Management System: complete MySQL/MariaDB schema.
-- Safe to import more than once. Existing records are retained.
CREATE DATABASE IF NOT EXISTS aku_equipment CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aku_equipment;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    role ENUM('admin', 'student', 'lecturer', 'it_coordinator') NOT NULL DEFAULT 'student',
    department VARCHAR(100) DEFAULT 'ICT OFFICE',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    serial_number VARCHAR(100) NOT NULL UNIQUE,
    type VARCHAR(100) NOT NULL,
    make_model VARCHAR(200),
    department VARCHAR(100) DEFAULT 'ICT OFFICE',
    location VARCHAR(100) DEFAULT 'THIRD FLOOR',
    value DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('available', 'issued', 'lost', 'under_repair') NOT NULL DEFAULT 'available',
    lost_at TIMESTAMP NULL DEFAULT NULL,
    lost_notes TEXT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_equipment_status (status),
    INDEX idx_equipment_department (department)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS equipment_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipment_id INT NOT NULL,
    user_id INT NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'returned') NOT NULL DEFAULT 'pending',
    active_request TINYINT GENERATED ALWAYS AS (
        CASE WHEN status IN ('pending', 'approved') THEN 1 ELSE NULL END
    ) STORED,
    comment TEXT,
    admin_reply TEXT,
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL,
    processed_by INT NULL,
    INDEX idx_requests_status_date (status, requested_at),
    INDEX idx_requests_user (user_id),
    UNIQUE KEY uq_request_active_equipment_user (equipment_id, user_id, active_request),
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS maintenance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipment_id INT NOT NULL,
    description TEXT NOT NULL,
    status ENUM('scheduled', 'in_progress', 'completed') NOT NULL DEFAULT 'scheduled',
    reported_by INT NOT NULL,
    assigned_to INT NULL,
    start_date DATE,
    end_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE,
    FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS software_licenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    license_key VARCHAR(255),
    vendor VARCHAR(100),
    expiry_date DATE,
    seats INT DEFAULT 1,
    assigned_to INT NULL,
    status ENUM('active', 'expired', 'revoked') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_audit_created (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_notifications_user_read (user_id, is_read),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Upgrade databases created before lost-item tracking was included.
SET @has_lost_at = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'equipment' AND COLUMN_NAME = 'lost_at'
);
SET @sql = IF(@has_lost_at = 0,
    'ALTER TABLE equipment ADD COLUMN lost_at TIMESTAMP NULL DEFAULT NULL',
    'DO 0');
PREPARE migration_stmt FROM @sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @has_lost_notes = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'equipment' AND COLUMN_NAME = 'lost_notes'
);
SET @sql = IF(@has_lost_notes = 0,
    'ALTER TABLE equipment ADD COLUMN lost_notes TEXT NULL',
    'DO 0');
PREPARE migration_stmt FROM @sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

-- Allow repeat requests after rejection or return, but only one pending/approved
-- request for the same equipment and user at a time.
SET @has_active_request = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'equipment_requests' AND COLUMN_NAME = 'active_request'
);
SET @sql = IF(@has_active_request = 0,
    'ALTER TABLE equipment_requests ADD COLUMN active_request TINYINT GENERATED ALWAYS AS (CASE WHEN status IN (''pending'', ''approved'') THEN 1 ELSE NULL END) STORED',
    'DO 0');
PREPARE migration_stmt FROM @sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @has_active_request_index = (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'equipment_requests'
      AND INDEX_NAME = 'uq_request_active_equipment_user'
);
SET @sql = IF(@has_active_request_index = 0,
    'ALTER TABLE equipment_requests ADD UNIQUE INDEX uq_request_active_equipment_user (equipment_id, user_id, active_request)',
    'DO 0');
PREPARE migration_stmt FROM @sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @has_legacy_request_index = (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'equipment_requests'
      AND INDEX_NAME = 'uq_request_equipment_user_status'
);
SET @sql = IF(@has_legacy_request_index > 0,
    'ALTER TABLE equipment_requests DROP INDEX uq_request_equipment_user_status',
    'DO 0');
PREPARE migration_stmt FROM @sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

-- Demo accounts use the password hash for "password". Inserts are idempotent.
INSERT IGNORE INTO users (username, password, full_name, email, role, department) VALUES
('AKU_TZ', '$2y$12$cKEQe8Q41i0sgLa0rspcZuyQyo0EWe.fuHhJH5Gh98mG2ViOOjdRm', 'Admin User', 'admin@aku.ac.tz', 'admin', 'ICT OFFICE'),
('student1', '$2y$12$cKEQe8Q41i0sgLa0rspcZuyQyo0EWe.fuHhJH5Gh98mG2ViOOjdRm', 'Kitimai', 'kitimai@student.aku.ac.tz', 'student', 'ICT OFFICE'),
('lecturer1', '$2y$12$cKEQe8Q41i0sgLa0rspcZuyQyo0EWe.fuHhJH5Gh98mG2ViOOjdRm', 'Dr. Hassan', 'hassan@aku.ac.tz', 'lecturer', 'COMPUTER SCIENCE'),
('it_coord', '$2y$12$cKEQe8Q41i0sgLa0rspcZuyQyo0EWe.fuHhJH5Gh98mG2ViOOjdRm', 'IT Coordinator', 'it@aku.ac.tz', 'it_coordinator', 'ICT OFFICE');

INSERT IGNORE INTO equipment
    (name, serial_number, type, make_model, department, location, value, status, lost_at, lost_notes)
VALUES
('MOUSE', '2120LZXDQYU8', 'HP MOUSE', 'LOGITECH MR0087 M185 WIRELESS', 'ICT OFFICE', 'THIRD FLOOR', 2.00, 'available', NULL, NULL),
('LAPTOP', 'TSONAM 00833', 'HP', 'ISSUE CORE i5(8THgeneration)', 'Finance', 'FIRST FLOOR', 1.00, 'issued', NULL, NULL),
('LAPTOP', 'DLX9876543210', 'DELL LAPTOP', 'DELL LATITUDE 5520', 'ICT OFFICE', 'SECOND FLOOR', 850.00, 'issued', NULL, NULL),
('TABLET', 'TAB2024LOST01', 'SAMSUNG TABLET', 'SAMSUNG GALAXY TAB A8', 'ICT OFFICE', 'FIRST FLOOR', 320.00, 'lost', '2026-01-15 10:30:00', 'Not returned after semester — last issued to student.');

INSERT INTO equipment_requests (equipment_id, user_id, status, comment)
SELECT e.id, u.id, 'pending', 'for teaching access'
FROM equipment e JOIN users u ON u.username = 'student1'
WHERE e.serial_number = '2120LZXDQYU8'
  AND NOT EXISTS (SELECT 1 FROM equipment_requests er WHERE er.equipment_id = e.id AND er.user_id = u.id);
