-- Placement Portal Database Schema
-- Drop database if exists and create new one
DROP DATABASE IF EXISTS placement_portal;
CREATE DATABASE placement_portal;
USE placement_portal;

-- Table 1: Admin
CREATE TABLE admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 2: Students
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    roll_no VARCHAR(20) NOT NULL UNIQUE,
    department VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    cgpa DECIMAL(3,2) NOT NULL,
    skills TEXT,
    resume VARCHAR(255),
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 3: Companies
CREATE TABLE companies (
    company_id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    job_role VARCHAR(100) NOT NULL,
    min_cgpa DECIMAL(3,2) NOT NULL,
    skills_required TEXT,
    package VARCHAR(50),
    drive_date DATE NOT NULL,
    password VARCHAR(255) NOT NULL,
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 4: Applications
CREATE TABLE applications (
    application_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    company_id INT NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    applied_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (company_id) REFERENCES companies(company_id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (student_id, company_id)
);

-- Table 5: Notifications
CREATE TABLE notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    message TEXT NOT NULL,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin credentials
-- Username: admin, Password: admin123
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample students for testing
INSERT INTO students (name, roll_no, department, email, phone, cgpa, skills, password) VALUES
('Rahul Sharma', '2021CS001', 'Computer Science', 'rahul@student.com', '9876543210', 8.5, 'Java, Python, Web Development', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Priya Singh', '2021CS002', 'Computer Science', 'priya@student.com', '9876543211', 9.0, 'C++, Machine Learning, Data Science', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Amit Kumar', '2021IT001', 'Information Technology', 'amit@student.com', '9876543212', 7.8, 'JavaScript, React, Node.js', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample companies for testing
INSERT INTO companies (company_name, email, job_role, min_cgpa, skills_required, package, drive_date, password) VALUES
('TechCorp Solutions', 'hr@techcorp.com', 'Software Developer', 7.0, 'Java, Python, SQL', '6-8 LPA', '2026-03-15', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('DataSoft Inc', 'careers@datasoft.com', 'Data Analyst', 7.5, 'Python, R, Machine Learning', '7-9 LPA', '2026-03-20', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample notification
INSERT INTO notifications (message) VALUES
('Welcome to the Placement Portal! Please keep your profiles updated.');

-- Default password for all sample accounts is: password123
