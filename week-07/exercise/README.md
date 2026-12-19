# Week 07 — Exercise 07: Advanced SQL

## Task
Write JOIN, aggregate reporting, and complex analytical SQL queries against the Week 07 shop_db dataset.

## Files
| File | Purpose |
|---|---|
| `session07_exercise.sql` | Setup script plus Exercises A (JOINs), B (Aggregates), and C (CTE/LAG & Division) |

## How to run
1. Start MySQL in XAMPP.
2. Run `session07_exercise.sql` in phpMyAdmin SQL tab.

## What I built
- 6 JOIN queries including anti-joins
- 5 aggregate business reports
- 2 complex queries (MoM growth with LAG and relational division)

## What I learned
- Using LEFT JOIN + IS NULL to find unmatched rows
- Computing per-order totals in a derived table before averaging per customer
- Applying CTEs with LAG() and double NOT EXISTS for division queries

## Problems and how I solved them
- Tested all queries top-to-bottom in MySQL to confirm clean execution without errors.

## Demo video
https://www.youtube.com/watch?v=OMEvK29eaNY
