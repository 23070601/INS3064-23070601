-- =============================================================================
-- Week 06 — Exercise C: Normalize This (1NF -> 2NF -> 3NF) (Bonus)
-- Student: Hoang Thu Hang (23070601)
-- Course: INS3064 — Multimedia Design and Web Development
-- =============================================================================
/*
 * Normalization Analysis of `raw_student_courses`:
 * - 1NF: Already satisfied because each column stores a single atomic value.
 * - 2NF: Violated when composite PK is (student_id, course_code) because
 *        student_name/student_email depend only on student_id, and
 *        course_name/instructor_name/instructor_email depend only on course_code.
 * - 3NF: Violated because instructor_email depends transitively on course_code
 *        via instructor_name. Splitting `instructors` removes the transitive dependency.
 */

DROP DATABASE IF EXISTS normalization_db;
CREATE DATABASE normalization_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE normalization_db;

CREATE TABLE students (
    student_id INT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE instructors (
    instructor_id INT AUTO_INCREMENT PRIMARY KEY,
    instructor_name VARCHAR(100) NOT NULL,
    instructor_email VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE courses (
    course_code VARCHAR(10) PRIMARY KEY,
    course_name VARCHAR(150) NOT NULL,
    instructor_id INT NOT NULL,
    CONSTRAINT fk_course_instructor
        FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enrollments (
    student_id INT NOT NULL,
    course_code VARCHAR(10) NOT NULL,
    grade VARCHAR(5) NOT NULL,
    semester VARCHAR(20) NOT NULL,
    PRIMARY KEY (student_id, course_code),
    CONSTRAINT fk_enroll_student
        FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_enroll_course
        FOREIGN KEY (course_code) REFERENCES courses(course_code)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Populate normalized tables with the 5 original enrollment records
INSERT INTO students (student_id, student_name, student_email) VALUES
(1, 'An Nguyen', 'an@vnu.edu.vn'),
(2, 'Binh Tran', 'binh@vnu.edu.vn'),
(3, 'Chi Le', 'chi@vnu.edu.vn');

INSERT INTO instructors (instructor_id, instructor_name, instructor_email) VALUES
(1, 'Dr. Tuan', 'tuan@vnu.edu.vn'),
(2, 'Dr. Lan', 'lan@vnu.edu.vn'),
(3, 'Dr. Hung', 'hung@vnu.edu.vn');

INSERT INTO courses (course_code, course_name, instructor_id) VALUES
('CS101', 'Intro to CS', 1),
('MA201', 'Linear Algebra', 2),
('PH100', 'Physics I', 3);

INSERT INTO enrollments (student_id, course_code, grade, semester) VALUES
(1, 'CS101', 'A', 'Fall2024'),
(1, 'MA201', 'B+', 'Fall2024'),
(2, 'CS101', 'A-', 'Fall2024'),
(3, 'CS101', 'B', 'Fall2024'),
(3, 'PH100', 'A', 'Spr2025');

-- Reconstruct all 5 original denormalized rows via JOIN
SELECT
    s.student_id,
    s.student_name,
    s.student_email,
    c.course_code,
    c.course_name,
    i.instructor_name,
    i.instructor_email,
    e.grade,
    e.semester
FROM enrollments e
JOIN students s ON e.student_id = s.student_id
JOIN courses c ON e.course_code = c.course_code
JOIN instructors i ON c.instructor_id = i.instructor_id
ORDER BY s.student_id, c.course_code;
