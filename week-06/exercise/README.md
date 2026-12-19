# Week 06 — Exercise 06: Database Design

## Task
Design relational schemas for a blog platform and e-commerce store, and normalize a denormalized student-course table to 3NF.

## Files
| File | Purpose |
|---|---|
| `Ex1.sql` | Blog database design with blog_users, categories, posts, comments, tags, and post_tags |
| `Ex2_ecommerce_db.sql` | E-commerce database with self-referencing categories and historical unit_price |
| `Ex3_normalize_3nf.sql` | 3NF normalization of raw_student_courses and JOIN reconstruction query |

## How to run
1. Start MySQL in XAMPP.
2. Run each `.sql` file in phpMyAdmin SQL tab.

## What I built
- Blog M:N tagging schema
- E-commerce order-item price snapshot schema
- 3NF normalized academic schema with reconstruction JOIN

## What I learned
- Why unit_price must be copied into order_items rather than referenced
- Eliminating transitive dependencies in 3NF
- Indexing foreign keys and status columns

## Problems and how I solved them
- Fixed Ex1.sql with DROP DATABASE IF EXISTS and InnoDB/ON DELETE definitions.

## Demo video
https://www.youtube.com/watch?v=gVtJNqsQsw8
