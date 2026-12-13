-- =============================================================================
-- Week 04 — Exercise A: Student Management Database
-- Student: Hoang Thu Hang (23070601)
-- Course: INS3064 — Multimedia Design and Web Development
-- =============================================================================

DROP DATABASE IF EXISTS student_management;
CREATE DATABASE student_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_management;

-- Parent table: classes
CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    class_code VARCHAR(20) NOT NULL UNIQUE,
    class_name VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Child table: students (references classes)
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    date_of_birth DATE,
    class_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_student_class
        FOREIGN KEY (class_id) REFERENCES classes(class_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Verify table structures
DESCRIBE classes;
DESCRIBE students;

-- Bonus: Insert 2 classes and 5 students
INSERT INTO classes (class_code, class_name, department, academic_year) VALUES
('INS3064-01', 'Multimedia Design & Web Dev', 'Information Systems', '2026-2027'),
('MIS2024-02', 'Management Information Systems', 'Information Systems', '2026-2027');

INSERT INTO students (student_code, full_name, email, gender, date_of_birth, class_id) VALUES
('23070601', 'Hoang Thu Hang', '23070601@vnu.edu.vn', 'Female', '2005-05-15', 1),
('23070602', 'Nguyen Van An', 'an.nv@vnu.edu.vn', 'Male', '2005-02-10', 1),
('23070603', 'Tran Thi Bich', 'bich.tt@vnu.edu.vn', 'Female', '2005-08-22', 1),
('23070604', 'Le Minh Duc', 'duc.lm@vnu.edu.vn', 'Male', '2005-11-03', 2),
('23070605', 'Pham Khanh Linh', 'linh.pk@vnu.edu.vn', 'Other', '2005-04-19', 2);

SELECT * FROM classes;
SELECT * FROM students;
