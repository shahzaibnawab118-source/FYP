-- Prescripto Database Schema
-- MySQL Database for Healthcare Management System

-- Create database
CREATE DATABASE IF NOT EXISTS prescripto;
USE prescripto;

-- Drop tables in correct order (respecting foreign key constraints)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS medical_attachments;
DROP TABLE IF EXISTS referrals;
DROP TABLE IF EXISTS medical_history;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS doctors;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Users table (Patients)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    image VARCHAR(255) DEFAULT 'default_patient.png',
    address_line1 VARCHAR(255) DEFAULT '',
    address_line2 VARCHAR(255) DEFAULT '',
    gender ENUM('male', 'female', 'other') DEFAULT 'other',
    dob DATE DEFAULT NULL,
    phone VARCHAR(20) DEFAULT '0000000000',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Doctors table
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,
    speciality VARCHAR(100) NOT NULL,
    degree VARCHAR(100) NOT NULL,
    experience VARCHAR(50) NOT NULL,
    about TEXT NOT NULL,
    fees DECIMAL(10,2) NOT NULL,
    address_line1 VARCHAR(255) NOT NULL,
    address_line2 VARCHAR(255) NOT NULL,
    available TINYINT(1) DEFAULT 1,
    slots_booked TEXT DEFAULT '{}',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 3. Admins table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Appointments table
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_id INT NOT NULL,
    slot_date DATE NOT NULL,
    slot_time VARCHAR(20) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    cancelled TINYINT(1) DEFAULT 0,
    payment TINYINT(1) DEFAULT 0,
    payment_id VARCHAR(100) DEFAULT '',
    is_completed TINYINT(1) DEFAULT 0,
    is_referred TINYINT(1) DEFAULT 0,
    referral_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- 5. Medical History table
CREATE TABLE medical_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_id INT NOT NULL,
    diagnosis TEXT NOT NULL,
    symptoms TEXT NOT NULL,
    prescription TEXT NOT NULL,
    notes TEXT DEFAULT '',
    follow_up_date DATE DEFAULT NULL,
    is_referred TINYINT(1) DEFAULT 0,
    referred_to INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
);

-- 6. Referrals table
CREATE TABLE referrals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_doctor_id INT NOT NULL,
    to_doctor_id INT NOT NULL,
    user_id INT NOT NULL,
    appointment_id INT NOT NULL,
    medical_history_id INT NOT NULL,
    reason TEXT NOT NULL,
    notes TEXT DEFAULT '',
    status ENUM('pending', 'accepted', 'rejected', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (from_doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (to_doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (medical_history_id) REFERENCES medical_history(id) ON DELETE CASCADE
);

-- 7. Medical Attachments table
CREATE TABLE medical_attachments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medical_history_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (medical_history_id) REFERENCES medical_history(id) ON DELETE CASCADE
);

-- Insert default admin (password: admin123)
INSERT INTO admins (name, email, password) VALUES 
('Admin', 'admin@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample doctors
INSERT INTO doctors (name, email, password, image, speciality, degree, experience, about, fees, address_line1, address_line2, available) VALUES 
('Dr. Sarah Johnson', 'sarah.johnson@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doc1.png', 'General Physician', 'MBBS, MD', '5 Years', 'Experienced general physician providing comprehensive healthcare services with a focus on preventive care and chronic disease management.', 500.00, '123 Medical Center, New York', 'Suite 101', 1),
('Dr. Michael Chen', 'michael.chen@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doc2.png', 'Cardiologist', 'MBBS, MD (Cardiology)', '8 Years', 'Specialized cardiologist with expertise in interventional cardiology and heart disease management.', 800.00, '456 Heart Institute, New York', 'Floor 3', 1),
('Dr. Emily Davis', 'emily.davis@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doc3.png', 'Dermatologist', 'MBBS, MD (Dermatology)', '6 Years', 'Expert dermatologist specializing in skin conditions, cosmetic procedures, and skin cancer screening.', 400.00, '789 Skin Clinic, New York', 'Room 5', 1),
('Dr. James Wilson', 'james.wilson@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doc4.png', 'Pediatrician', 'MBBS, MD (Pediatrics)', '7 Years', 'Caring pediatrician dedicated to childrens health from infancy through adolescence.', 350.00, '321 Children Hospital, New York', 'Wing B', 1),
('Dr. Lisa Anderson', 'lisa.anderson@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doc5.png', 'Neurologist', 'MBBS, MD (Neurology)', '10 Years', 'Board-certified neurologist specializing in stroke, epilepsy, and movement disorders.', 900.00, '654 Neuro Center, New York', 'Floor 2', 1),
('Dr. Robert Taylor', 'robert.taylor@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doc6.png', 'Gastroenterologist', 'MBBS, MD (Gastroenterology)', '9 Years', 'Expert in digestive health, endoscopy, and liver diseases.', 750.00, '987 Digestive Care, New York', 'Suite 3', 1),
('Dr. Jennifer Brown', 'jennifer.brown@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doc7.png', 'Gynecologist', 'MBBS, MD (Gynecology)', '6 Years', 'Comprehensive womens health specialist including prenatal care and gynecological surgery.', 450.00, '234 Womens Health, New York', 'Floor 1', 1),
('Dr. David Martinez', 'david.martinez@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doc8.png', 'General Physician', 'MBBS, MD', '4 Years', 'Dedicated general physician with expertise in family medicine and preventive care.', 450.00, '567 Family Care, New York', 'Room 2', 1),
('Dr. Amanda White', 'amanda.white@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doc9.png', 'Cardiologist', 'MBBS, MD (Cardiology)', '7 Years', 'Specialized in cardiac imaging and preventive cardiology.', 850.00, '890 Heart Care, New York', 'Floor 4', 1),
('Dr. Christopher Lee', 'christopher.lee@prescripto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doc10.png', 'Dermatologist', 'MBBS, MD (Dermatology)', '5 Years', 'Expert in cosmetic dermatology and laser treatments.', 420.00, '123 Skin Care, New York', 'Suite 2', 1);

-- Create indexes for better performance
CREATE INDEX idx_appointments_user_id ON appointments(user_id);
CREATE INDEX idx_appointments_doctor_id ON appointments(doctor_id);
CREATE INDEX idx_appointments_date ON appointments(slot_date);
CREATE INDEX idx_medical_history_user_id ON medical_history(user_id);
CREATE INDEX idx_medical_history_doctor_id ON medical_history(doctor_id);
CREATE INDEX idx_referrals_from_doctor ON referrals(from_doctor_id);
CREATE INDEX idx_referrals_to_doctor ON referrals(to_doctor_id);
CREATE INDEX idx_referrals_status ON referrals(status);
