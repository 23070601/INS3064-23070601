# Week 04 — Exercise 04: Introduction to MySQL

## Task
Design and execute SQL DDL scripts for student management, e-commerce products, and library borrowing databases.

## Files
| File | Purpose |
|---|---|
| `Ex1_student_management.sql` | Student management database (classes and students) |
| `Ex2_shop_db.sql` | E-commerce product database (categories and products) |
| `Ex3_library_db.sql` | Library management database (books, members, and borrowings) |

## How to run
1. Start MySQL in XAMPP.
2. Import or run each `.sql` file in phpMyAdmin SQL tab.

## What I built
- Three clean relational schemas with foreign keys
- CHECK and UNIQUE constraints
- Sample INSERT data for verification

## What I learned
- Ordering CREATE TABLE statements so parent tables precede child tables
- Choosing ON DELETE SET NULL vs RESTRICT
- Using ENUM and TINYINT(1) appropriately

## Problems and how I solved them
- Added DROP DATABASE IF EXISTS headers so scripts re-run cleanly from top to bottom.

## Demo video
https://www.youtube.com/watch?v=szKGPsNBb7o
