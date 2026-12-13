# Week 04 — Homework 04: University Course Registration Database

## Task
Design and populate a relational university database supporting departments, instructors, students, courses, semesters, and enrollments.

## Files
| File | Purpose |
|---|---|
| `university_db.sql` | Complete idempotent schema and sample dataset for university_db |

## How to run
1. Start MySQL in XAMPP.
2. Run `university_db.sql` in phpMyAdmin or via `mysql -u root < university_db.sql`.

## What I built
- Normalized university schema with foreign key constraints
- Realistic sample dataset across departments and enrollments

## What I learned
- Modeling academic entities and enrollment relationships
- Writing idempotent SQL setup scripts

## Problems and how I solved them
- Verified dependency ordering of tables and foreign keys so the script runs cleanly in one pass.

## Demo video
https://www.youtube.com/watch?v=0Wkz4MhEkSE
