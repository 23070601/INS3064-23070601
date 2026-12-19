# Week 05 — Exercise 05: Introduction to SQL

## Task
Practice SQL CRUD operations, filtering, pagination, and summary reporting on a product inventory database.

## Files
| File | Purpose |
|---|---|
| `Ex1.sql` | Database initialization and basic CRUD queries on store_db.products |
| `Ex2.sql` | Top-N sorting, LIKE search, category counts, and LIMIT/OFFSET pagination |
| `Ex3.sql` | Inventory valuation, low-stock alerts, DENSE_RANK(), and summary metrics |

## How to run
1. Start MySQL in XAMPP.
2. Run `Ex1.sql` first, then run `Ex2.sql` and `Ex3.sql` in phpMyAdmin.

## What I built
- 10-product seed script and CRUD statements
- Pagination and search queries
- Reporting queries including DENSE_RANK()

## What I learned
- Using LIMIT/OFFSET for pagination
- Calculating total inventory value with SUM(price * stock)
- Applying window functions for price ranking

## Problems and how I solved them
- Added USE store_db; to Ex2.sql and Ex3.sql so each script targets the right database independently.

## Demo video
https://www.youtube.com/watch?v=KBev7auMTLI
