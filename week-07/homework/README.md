# Week 07 — Homework 07: Bookstore Advanced SQL Queries

## Task
Write 10 advanced SQL queries against Homework 06's bookstore database covering JOINs, aggregations, subqueries, HAVING, a View, and monthly reporting.

## Files
| File | Purpose |
|---|---|
| `bookstore_queries.sql` | 10 commented SQL queries with verified expected output tables |

## How to run
1. Ensure `week-06/homework/bookstore_db.sql` has been executed.
2. Run `bookstore_queries.sql` in phpMyAdmin.

## What I built
- Multi-table JOINs and GROUP_CONCAT category listing
- Subquery tie-handling for best-selling author
- v_book_sales_summary view and 12-month revenue report

## What I learned
- Handling ties in top-N queries using nested MAX() subqueries without LIMIT
- Combining pre-aggregated derived tables inside a VIEW to avoid row multiplication
- Generating 12-month reports including zero-revenue months

## Problems and how I solved them
- Avoided Cartesian multiplication between order_items and reviews by aggregating sales and reviews in separate subqueries before joining in v_book_sales_summary.

## Demo video
https://www.youtube.com/watch?v=vSGt5q5u5To
