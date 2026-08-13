-- AKU Equipment Management System Database Schema
CREATE DATABASE IF NOT EXISTS aku_equipment;
USE aku_equipment;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    role ENUM('admin', 'student', 'lecturer', 'it_coordinator') NOT NULL DEFAULT 'student',
    department VARCHAR(100) DEFAULT 'ICT OFFICE',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE equipment (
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
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE equipment_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipment_id INT NOT NULL,
    user_id INT NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'returned') NOT NULL DEFAULT 'pending',
    comment TEXT,
    admin_reply TEXT,
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL,
    processed_by INT NULL,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE maintenance (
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
);

CREATE TABLE software_licenses (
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
);

CREATE TABLE audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Default users (password: password123 for all)
INSERT INTO users (username, password, full_name, email, role, department) VALUES
('AKU_TZ', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', 'admin@aku.ac.tz', 'admin', 'ICT OFFICE'),
('student1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kitimai', 'kitimai@student.aku.ac.tz', 'student', 'ICT OFFICE'),
('lecturer1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Hassan', 'hassan@aku.ac.tz', 'lecturer', 'COMPUTER SCIENCE'),
('it_coord', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'IT Coordinator', 'it@aku.ac.tz', 'it_coordinator', 'ICT OFFICE');

-- Sample equipment
INSERT INTO equipment (name, serial_number, type, make_model, department, location, value, status, lost_at, lost_notes) VALUES
('MOUSE', '2120LZXDQYU8', 'HP MOUSE', 'LOGITECH MR0087 M185 WIRELESS', 'ICT OFFICE', 'THIRD FLOOR', 2.00, 'available', NULL, NULL),
('LAPTOP', 'DLX9876543210', 'DELL LAPTOP', 'DELL LATITUDE 5520', 'ICT OFFICE', 'SECOND FLOOR', 850.00, 'issued', NULL, NULL),
('TABLET', 'TAB2024LOST01', 'SAMSUNG TABLET', 'SAMSUNG GALAXY TAB A8', 'ICT OFFICE', 'FIRST FLOOR', 320.00, 'lost', '2026-01-15 10:30:00', 'Not returned after semester — last issued to student.');

-- Sample request
INSERT INTO equipment_requests (equipment_id, user_id, status, comment, admin_reply, processed_at, processed_by) VALUES
(1, 2, 'pending', 'for teaching access', NULL, NULL, NULL);

-- Sample audit log
INSERT INTO audit_log (user_id, action, details) VALUES
(1, 'System initialized', 'AKU Equipment Management System started'),
(1, 'Equipment added', 'Added MOUSE (2120LZXDQYU8)');
