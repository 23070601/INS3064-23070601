-- =============================================================================
-- Week 04 — Exercise C: Library Management Database (Bonus)
-- Student: Hoang Thu Hang (23070601)
-- Course: INS3064 — Multimedia Design and Web Development
-- =============================================================================

DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE library_db;

-- Books table
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    publication_year YEAR,
    total_copies INT NOT NULL DEFAULT 1,
    available_copies INT NOT NULL DEFAULT 1,
    CONSTRAINT chk_total_copies CHECK (total_copies >= 0),
    CONSTRAINT chk_available_copies CHECK (available_copies >= 0 AND available_copies <= total_copies)
) ENGINE=InnoDB;

-- Members table
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20),
    join_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Borrowings junction/transaction table
CREATE TABLE borrowings (
    borrowing_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    borrow_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    CONSTRAINT fk_borrowing_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_borrowing_member
        FOREIGN KEY (member_id) REFERENCES members(member_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT chk_due_date CHECK (due_date >= borrow_date),
    CONSTRAINT chk_return_date CHECK (return_date IS NULL OR return_date >= borrow_date)
) ENGINE=InnoDB;

-- Bonus: Insert 5 books, 3 members, and 5 borrowings
INSERT INTO books (title, author, isbn, publication_year, total_copies, available_copies) VALUES
('Clean Code', 'Robert C. Martin', '978-0132350884', 2008, 4, 3),
('The Pragmatic Programmer', 'Andrew Hunt & David Thomas', '978-0135957059', 2019, 3, 2),
('Learning PHP, MySQL & JavaScript', 'Robin Nixon', '978-1492093824', 2021, 5, 4),
('Database Design for Mere Mortals', 'Michael J. Hernandez', '978-0321884497', 2013, 2, 2),
('Designing Data-Intensive Applications', 'Martin Kleppmann', '978-1449373320', 2017, 3, 2);

INSERT INTO members (full_name, email, phone, join_date, is_active) VALUES
('Hoang Thu Hang', 'hang.ht@vnu.edu.vn', '0901234567', '2026-09-01', 1),
('Nguyen Minh Tuan', 'tuan.nm@vnu.edu.vn', '0912345678', '2026-09-05', 1),
('Tran Bao Ngoc', 'ngoc.tb@vnu.edu.vn', '0923456789', '2026-09-10', 1);

INSERT INTO borrowings (book_id, member_id, borrow_date, due_date, return_date, status) VALUES
(1, 1, '2026-09-15', '2026-09-29', '2026-09-25', 'returned'),
(2, 1, '2026-10-01', '2026-10-15', NULL, 'borrowed'),
(3, 2, '2026-09-10', '2026-09-24', NULL, 'overdue'),
(5, 2, '2026-10-05', '2026-10-19', NULL, 'borrowed'),
(1, 3, '2026-09-20', '2026-10-04', '2026-10-02', 'returned');

SELECT * FROM books;
SELECT * FROM members;
SELECT * FROM borrowings;
