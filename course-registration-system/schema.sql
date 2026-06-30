-- =========================================
-- DATABASE: course_registration
-- =========================================

CREATE DATABASE IF NOT EXISTS course_registration;
USE course_registration;

-- =========================================
-- 1. STUDENTS TABLE
-- =========================================
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(50) NOT NULL,
    department VARCHAR(100),
    level VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- 2. COURSES TABLE
-- =========================================
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_title VARCHAR(150) NOT NULL,
    credit_unit INT DEFAULT 2,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- 3. TIMETABLE TABLE
-- (Defines schedule for each course)
-- =========================================
CREATE TABLE timetable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    day VARCHAR(20) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,

    FOREIGN KEY (course_id) REFERENCES courses(id)
    ON DELETE CASCADE
);

-- =========================================
-- 4. REGISTRATIONS TABLE
-- (Student course selections)
-- =========================================
CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    course_id INT NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (course_id) REFERENCES courses(id)
    ON DELETE CASCADE
);

-- =========================================
-- INDEXES (for performance)
-- =========================================
CREATE INDEX idx_username ON registrations(username);
CREATE INDEX idx_course_id ON registrations(course_id);
CREATE INDEX idx_timetable_course ON timetable(course_id);