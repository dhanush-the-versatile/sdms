-- =========================================
-- LENDI SDMS DATABASE DUMP
-- Skill Development Management System
-- =========================================

CREATE DATABASE IF NOT EXISTS lendi_sdms;
USE lendi_sdms;

-- =========================================
-- DEPARTMENTS TABLE
-- =========================================

CREATE TABLE departments (
    dept_id INT AUTO_INCREMENT PRIMARY KEY,
    dept_name VARCHAR(100) NOT NULL,
    dept_code VARCHAR(20) NOT NULL UNIQUE,
    hod_user_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO departments (dept_name, dept_code) VALUES

('Computer Science Engineering', 'CSE'),
('Computer Science & Systems Engineering', 'CSSE'),
('Computer Science & Information Technology', 'CSIT'),
('Computer Science & Machine Learning', 'CSM'),
('Mechanical Engineering', 'MECH'),
('Electronics & Communication Engineering', 'ECE'),
('Electrical & Electronics Engineering', 'EEE'),
('Science & Humanities', 'S&H');

-- =========================================
-- USERS TABLE
-- =========================================

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM(
        'Student',
        'Faculty',
        'HOD',
        'Dean',
        'Admin'
    ) NOT NULL,
    department_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (department_id)
    REFERENCES departments(dept_id)
    ON DELETE SET NULL
);

-- =========================================
-- STUDENT PROFILE
-- =========================================

CREATE TABLE student_profile (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    roll_no VARCHAR(50) UNIQUE,
    year INT,
    section VARCHAR(10),

    FOREIGN KEY (user_id)
    REFERENCES users(user_id)
    ON DELETE CASCADE
);

-- =========================================
-- FACULTY PROFILE
-- =========================================

CREATE TABLE faculty_profile (
    faculty_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    designation VARCHAR(100),
    qualification VARCHAR(100),
    experience INT,

    FOREIGN KEY (user_id)
    REFERENCES users(user_id)
    ON DELETE CASCADE
);

-- =========================================
-- EVENTS TABLE
-- =========================================

CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255),
    event_type ENUM(
        'Internship',
        'Hackathon',
        'FDP',
        'Workshop',
        'Conference'
    ),
    authority ENUM(
        'HOD',
        'Dean'
    ),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- TICKETS TABLE
-- =========================================

CREATE TABLE tickets (
    ticket_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT,
    department_id INT,

    event_name VARCHAR(255),
    event_type VARCHAR(100),

    start_date DATE,
    end_date DATE,

    status ENUM(
        'Pending Approval',
        'Approved',
        'Returned',
        'Rejected',
        'Completion Pending',
        'Closed'
    ) DEFAULT 'Pending Approval',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(user_id)
    ON DELETE CASCADE,

    FOREIGN KEY (department_id)
    REFERENCES departments(dept_id)
);

-- =========================================
-- APPROVALS TABLE
-- =========================================

CREATE TABLE approvals (
    approval_id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    approved_by INT,
    remarks TEXT,

    status ENUM(
        'Approved',
        'Returned',
        'Rejected'
    ),

    approved_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (ticket_id)
    REFERENCES tickets(ticket_id)
    ON DELETE CASCADE,

    FOREIGN KEY (approved_by)
    REFERENCES users(user_id)
);

-- =========================================
-- DOCUMENTS TABLE
-- =========================================

CREATE TABLE documents (
    document_id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,

    file_type ENUM(
        'certificate',
        'photo',
        'report'
    ),

    file_path VARCHAR(255),

    uploaded_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (ticket_id)
    REFERENCES tickets(ticket_id)
    ON DELETE CASCADE
);

-- =========================================
-- ATTENDANCE TABLE
-- =========================================

CREATE TABLE attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,

    generated_status ENUM(
        'Pending',
        'Generated'
    ) DEFAULT 'Pending',

    generated_at TIMESTAMP NULL,

    FOREIGN KEY (ticket_id)
    REFERENCES tickets(ticket_id)
    ON DELETE CASCADE
);

-- =========================================
-- EMAIL LOGS TABLE
-- =========================================

CREATE TABLE email_logs (
    email_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    subject VARCHAR(255),
    message TEXT,

    sent_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(user_id)
);

-- =========================================
-- DEFAULT USERS (LOGIN READY)
-- =========================================

-- Passwords hashed using password_hash()

INSERT INTO users
(name,email,password,role,department_id)

VALUES

(
'System Admin',
'admin@college.edu.in',
'$2y$10$6wH9Cqz0D4lQ3xVj7v9bIu0r8lBvWzv9W8r6Hn3j2x1q8u0k1m9h2',
'Admin',
NULL
),

(
'Dean IIC',
'dean@college.edu.in',
'$2y$10$6wH9Cqz0D4lQ3xVj7v9bIu0r8lBvWzv9W8r6Hn3j2x1q8u0k1m9h2',
'Dean',
NULL
),

(
'HOD CSE',
'hod_cse@college.edu.in',
'$2y$10$6wH9Cqz0D4lQ3xVj7v9bIu0r8lBvWzv9W8r6Hn3j2x1q8u0k1m9h2',
'HOD',
1
),

(
'Faculty CSE',
'faculty_cse@college.edu.in',
'$2y$10$6wH9Cqz0D4lQ3xVj7v9bIu0r8lBvWzv9W8r6Hn3j2x1q8u0k1m9h2',
'Faculty',
1
),

(
'Student One',
'student1@college.edu.in',
'$2y$10$6wH9Cqz0D4lQ3xVj7v9bIu0r8lBvWzv9W8r6Hn3j2x1q8u0k1m9h2',
'Student',
1
);

-- =========================================
-- LINK HOD TO DEPARTMENT
-- =========================================

UPDATE departments
SET hod_user_id = 3
WHERE dept_id = 1;

-- =========================================
-- END OF DATABASE
-- =========================================