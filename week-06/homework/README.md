# Week 06 — Homework 06: Online Bookstore ERD & Schema

## Task
Create a 3NF Entity-Relationship Diagram and full MySQL schema with realistic sample data for an Online Bookstore.

## Files
| File | Purpose |
|---|---|
| `bookstore_erd.md` | Text-based ERD documenting all 10 tables, keys, and cardinalities |
| `bookstore_db.sql` | 3NF normalization notes, DDL constraints, and populated sample dataset |

## How to run
1. Start MySQL in XAMPP.
2. Run `bookstore_db.sql` in phpMyAdmin or via `mysql -u root < bookstore_db.sql`.

## What I built
- 10-table bookstore schema with M:N junctions (book_authors, book_categories)
- Full ERD and 3NF explanation

## What I learned
- Representing M:N and self-referencing hierarchies cleanly
- Validating realistic historical values against column data types

## Problems and how I solved them
- Changed publishers.founded_year from YEAR to SMALLINT because MySQL YEAR only supports 1901-2155 while Pearson Education was founded in 1844.

## Demo video
https://www.youtube.com/watch?v=el1NjO4MUkU
