-- ============================================================
-- Doctor Appointment Booking System - Database Schema
-- ============================================================
-- HOW TO USE:
-- 1. Open phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Click "New" to create a database named: doctor_appointment_db
-- 3. Click on that database, then click the "SQL" tab
-- 4. Copy everything below and paste it, then click "Go"
-- ============================================================

CREATE DATABASE IF NOT EXISTS doctor_appointment_db;
USE doctor_appointment_db;

-- -------------------------------------------------------
-- TABLE: users
-- Stores patients who register on the website
-- -------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,         -- Unique number for each user
    full_name VARCHAR(100) NOT NULL,           -- Patient's full name
    email VARCHAR(100) NOT NULL UNIQUE,        -- Email (must be unique - no duplicates)
    password VARCHAR(255) NOT NULL,            -- Encrypted password
    phone VARCHAR(20),                         -- Phone number
    date_of_birth DATE,                        -- Birthday
    gender ENUM('male','female','other'),       -- Gender selection
    address TEXT,                              -- Home address
    role ENUM('patient','admin') DEFAULT 'patient', -- Role: patient or admin
    profile_image VARCHAR(255) DEFAULT NULL,   -- Profile photo filename
    is_active TINYINT(1) DEFAULT 1,            -- 1 = active, 0 = banned
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- -------------------------------------------------------
-- TABLE: doctors
-- Stores doctors registered on the system
-- -------------------------------------------------------
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    specialization VARCHAR(100) NOT NULL,      -- e.g., Cardiologist, Dentist
    qualification VARCHAR(200),                -- e.g., MBBS, MD
    experience_years INT DEFAULT 0,            -- Years of experience
    bio TEXT,                                  -- Short description about doctor
    consultation_fee DECIMAL(10,2) DEFAULT 0.00,
    profile_image VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,            -- Admin can deactivate doctors
    is_approved TINYINT(1) DEFAULT 0,          -- Admin must approve doctor first
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- -------------------------------------------------------
-- TABLE: doctor_schedules
-- Stores what days/times each doctor is available
-- -------------------------------------------------------
CREATE TABLE doctor_schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT NOT NULL,                    -- Which doctor this schedule belongs to
    day_of_week ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
    start_time TIME NOT NULL,                  -- e.g., 09:00:00
    end_time TIME NOT NULL,                    -- e.g., 17:00:00
    slot_duration INT DEFAULT 30,              -- Each appointment slot in minutes
    is_available TINYINT(1) DEFAULT 1,         -- Doctor can mark day off
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- TABLE: appointments
-- Stores all appointment bookings
-- -------------------------------------------------------
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,                   -- Which patient booked
    doctor_id INT NOT NULL,                    -- Which doctor was booked
    appointment_date DATE NOT NULL,            -- Date of appointment
    appointment_time TIME NOT NULL,            -- Time of appointment
    status ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
    symptoms TEXT,                             -- What patient wrote about their issue
    notes TEXT,                                -- Doctor's notes after appointment
    cancellation_reason TEXT,                  -- Reason if cancelled
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- TABLE: notifications
-- Simple notification system for users
-- -------------------------------------------------------
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,                               -- Patient ID (NULL if for doctor)
    doctor_id INT,                             -- Doctor ID (NULL if for patient)
    message TEXT NOT NULL,                     -- Notification message
    is_read TINYINT(1) DEFAULT 0,              -- 0 = unread, 1 = read
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- INSERT DEFAULT ADMIN USER
-- Username: admin@hospital.com | Password: admin123
-- -------------------------------------------------------
INSERT INTO users (full_name, email, password, role) VALUES 
('System Admin', 'admin@hospital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- NOTE: The password above is bcrypt hash of "password"
-- We will change this in the setup guide

-- -------------------------------------------------------
-- INSERT SAMPLE DOCTORS (for testing)
-- -------------------------------------------------------
INSERT INTO doctors (full_name, email, password, phone, specialization, qualification, experience_years, bio, consultation_fee, is_approved) VALUES
('Dr. Sarah Johnson', 'sarah@hospital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01711000001', 'Cardiology', 'MBBS, MD (Cardiology)', 12, 'Expert cardiologist with 12 years of experience in heart diseases.', 800.00, 1),
('Dr. Rahim Uddin', 'rahim@hospital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01711000002', 'Neurology', 'MBBS, MD (Neurology)', 8, 'Specialized in brain and nervous system disorders.', 1000.00, 1),
('Dr. Fatima Begum', 'fatima@hospital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01711000003', 'Pediatrics', 'MBBS, DCH', 6, 'Dedicated children\'s health specialist.', 600.00, 1);

-- -------------------------------------------------------
-- INSERT SAMPLE SCHEDULES FOR DOCTORS
-- -------------------------------------------------------
INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time, slot_duration) VALUES
(1, 'Monday', '09:00:00', '17:00:00', 30),
(1, 'Wednesday', '09:00:00', '17:00:00', 30),
(1, 'Friday', '09:00:00', '13:00:00', 30),
(2, 'Tuesday', '10:00:00', '18:00:00', 30),
(2, 'Thursday', '10:00:00', '18:00:00', 30),
(3, 'Monday', '08:00:00', '14:00:00', 30),
(3, 'Tuesday', '08:00:00', '14:00:00', 30),
(3, 'Wednesday', '08:00:00', '14:00:00', 30),
(3, 'Saturday', '09:00:00', '12:00:00', 30);

-- -------------------------------------------------------
-- INSERT SAMPLE PATIENT (for testing)
-- Email: patient@test.com | Password: password
-- -------------------------------------------------------
INSERT INTO users (full_name, email, password, phone, gender, role) VALUES
('John Patient', 'patient@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01800000001', 'male', 'patient');
