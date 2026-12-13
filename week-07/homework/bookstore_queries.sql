-- =============================================================================
-- FILE        : bookstore_queries.sql
-- NAME        : Hoang Thu Hang
-- STUDENT ID  : 23070601
-- COURSE      : INS3064 — Multimedia Design and Web Development
-- ASSIGNMENT  : Homework 07 — Advanced SQL Queries
-- DATE        : December 13, 2026
-- DESCRIPTION : 10 advanced SQL queries executing against the Online Bookstore
--               database (`bookstore`) created in Homework 06. Covers multi-table
--               JOINs, GROUP BY / HAVING aggregations, subqueries, a VIEW, and
--               a combined monthly revenue report.
-- =============================================================================

USE bookstore;

-- =============================================================================
-- JOIN QUERIES (1-3)
-- =============================================================================

-- Query 1: List all books with their authors (one row per book-author pair).
SELECT
    b.title AS book_title,
    b.isbn,
    CONCAT(a.first_name, ' ', a.last_name) AS author_name,
    ba.role AS author_role
FROM books b
INNER JOIN book_authors ba ON b.book_id = ba.book_id
INNER JOIN authors a ON ba.author_id = a.author_id
ORDER BY b.book_id, ba.role;
/*
 * +---------------------------------------------------------------+-------------------+---------------+-------------+
 * | book_title                                                    | isbn              | author_name   | author_role |
 * +---------------------------------------------------------------+-------------------+---------------+-------------+
 * | The Pragmatic Programmer: Your Journey to Mastery             | 978-0-13-595705-9 | Andrew Hunt   | primary     |
 * | The Pragmatic Programmer: Your Journey to Mastery             | 978-0-13-595705-9 | David Thomas  | co-author   |
 * | Clean Code: A Handbook of Agile Software Craftsmanship        | 978-0-13-235088-4 | Robert Martin | primary     |
 * | The Art of Computer Programming, Vol. 1                       | 978-0-20-188919-2 | Donald Knuth  | primary     |
 * | Python Crash Course                                           | 978-1-71-850196-5 | Andrew Hunt   | primary     |
 * | Clean Architecture: A Craftsman's Guide to Software Structure | 978-0-13-468599-1 | Robert Martin | primary     |
 * | Sapiens: A Brief History of Humankind                         | 978-0-06-231610-4 | Yuval Harari  | primary     |
 * | Homo Deus: A Brief History of Tomorrow                        | 978-0-06-246431-5 | Yuval Harari  | primary     |
 * | Harry Potter and the Philosopher's Stone                      | 978-0-74-757301-6 | J.K. Rowling  | primary     |
 * +---------------------------------------------------------------+-------------------+---------------+-------------+
 * (9 rows)
 */

-- Query 2: List all order line details ordered by order date descending.
SELECT
    o.order_id,
    o.order_date,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    b.title AS book_title,
    oi.quantity,
    oi.unit_price,
    (oi.quantity * oi.unit_price) AS line_total
FROM orders o
INNER JOIN customers c ON o.customer_id = c.customer_id
INNER JOIN order_items oi ON o.order_id = oi.order_id
INNER JOIN books b ON oi.book_id = b.book_id
ORDER BY o.order_date DESC, oi.item_id ASC;
/*
 * +----------+---------------------+-----------------+---------------------------------------------------------------+----------+------------+------------+
 * | order_id | order_date          | customer_name   | book_title                                                    | quantity | unit_price | line_total |
 * +----------+---------------------+-----------------+---------------------------------------------------------------+----------+------------+------------+
 * |        6 | 2024-06-18 08:55:00 | Hoang Minh Em   | Homo Deus: A Brief History of Tomorrow                        |        1 |      17.99 |      17.99 |
 * |        6 | 2024-06-18 08:55:00 | Hoang Minh Em   | Harry Potter and the Philosopher's Stone                      |        1 |      12.99 |      12.99 |
 * |        5 | 2024-05-03 10:20:00 | Le Thi Dung     | Sapiens: A Brief History of Humankind                         |        1 |      18.99 |      18.99 |
 * ...
 * |        1 | 2024-01-10 09:15:00 | Nguyen Van An   | Clean Code: A Handbook of Agile Software Craftsmanship        |        1 |      44.99 |      44.99 |
 * +----------+---------------------+-----------------+---------------------------------------------------------------+----------+------------+------------+
 * (13 rows)
 */

-- Query 3: List each book's title, publisher name, and assigned category names (4-table JOIN).
SELECT
    b.title AS book_title,
    p.name AS publisher_name,
    GROUP_CONCAT(cat.name ORDER BY cat.name SEPARATOR ', ') AS categories
FROM books b
INNER JOIN publishers p ON b.publisher_id = p.publisher_id
INNER JOIN book_categories bc ON b.book_id = bc.book_id
INNER JOIN categories cat ON bc.category_id = cat.category_id
GROUP BY b.book_id, b.title, p.name
ORDER BY b.book_id;
/*
 * +---------------------------------------------------------------+----------------------+-------------------------+
 * | book_title                                                    | publisher_name       | categories              |
 * +---------------------------------------------------------------+----------------------+-------------------------+
 * | The Pragmatic Programmer: Your Journey to Mastery             | Pearson Education    | Programming, Technology |
 * | Clean Code: A Handbook of Agile Software Craftsmanship        | Pearson Education    | Programming, Technology |
 * | The Art of Computer Programming, Vol. 1                       | Pearson Education    | Programming, Technology |
 * | Python Crash Course                                           | No Starch Press      | Programming, Technology |
 * | Clean Architecture: A Craftsman's Guide to Software Structure | Pearson Education    | Programming, Technology |
 * | Sapiens: A Brief History of Humankind                         | Penguin Random House | History & Society       |
 * | Homo Deus: A Brief History of Tomorrow                        | Penguin Random House | History & Society       |
 * | Harry Potter and the Philosopher's Stone                      | Penguin Random House | Fiction                 |
 * +---------------------------------------------------------------+----------------------+-------------------------+
 * (8 rows)
 */

-- =============================================================================
-- AGGREGATE QUERIES WITH GROUP BY (4-5)
-- =============================================================================

-- Query 4: Show total quantity sold and total revenue for each book, ordered by revenue descending.
SELECT
    b.book_id,
    b.title AS book_title,
    COALESCE(SUM(oi.quantity), 0) AS total_quantity_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM books b
LEFT JOIN order_items oi ON b.book_id = oi.book_id
GROUP BY b.book_id, b.title
ORDER BY total_revenue DESC, b.book_id ASC;
/*
 * +---------+---------------------------------------------------------------+---------------------+---------------+
 * | book_id | book_title                                                    | total_quantity_sold | total_revenue |
 * +---------+---------------------------------------------------------------+---------------------+---------------+
 * |       1 | The Pragmatic Programmer: Your Journey to Mastery             |                   2 |         89.98 |
 * |       3 | The Art of Computer Programming, Vol. 1                       |                   1 |         79.99 |
 * |       5 | Clean Architecture: A Craftsman's Guide to Software Structure |                   1 |         47.99 |
 * |       2 | Clean Code: A Handbook of Agile Software Craftsmanship        |                   1 |         44.99 |
 * |       4 | Python Crash Course                                           |                   1 |         39.99 |
 * |       8 | Harry Potter and the Philosopher's Stone                      |                   3 |         36.98 |
 * |       7 | Homo Deus: A Brief History of Tomorrow                        |                   2 |         35.98 |
 * |       6 | Sapiens: A Brief History of Humankind                         |                   2 |         30.98 |
 * +---------+---------------------------------------------------------------+---------------------+---------------+
 * (8 rows)
 */

-- Query 5: Summarize total orders placed and total amount spent per customer (including zero orders).
SELECT
    c.customer_id,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    COUNT(o.order_id) AS orders_placed,
    COALESCE(SUM(o.total_amount), 0.00) AS total_spent
FROM customers c
LEFT JOIN orders o ON c.customer_id = o.customer_id
GROUP BY c.customer_id, customer_name
ORDER BY total_spent DESC, c.customer_id ASC;
/*
 * +-------------+-----------------+---------------+-------------+
 * | customer_id | customer_name   | orders_placed | total_spent |
 * +-------------+-----------------+---------------+-------------+
 * |           1 | Nguyen Van An   |             2 |      142.97 |
 * |           4 | Le Thi Dung     |             1 |       89.96 |
 * |           2 | Tran Thi Bich   |             1 |       79.99 |
 * |           3 | Pham Quoc Cuong |             1 |       62.98 |
 * |           5 | Hoang Minh Em   |             1 |       30.98 |
 * +-------------+-----------------+---------------+-------------+
 * (5 rows)
 */

-- =============================================================================
-- SUBQUERIES (6-7)
-- =============================================================================

-- Query 6: List all books whose price is strictly above the average book price.
SELECT
    b.title AS book_title,
    b.price
FROM books b
WHERE b.price > (
    SELECT AVG(price)
    FROM books
)
ORDER BY b.price DESC;
/*
 * +---------------------------------------------------------------+-------+
 * | book_title                                                    | price |
 * +---------------------------------------------------------------+-------+
 * | The Art of Computer Programming, Vol. 1                       | 79.99 |
 * | The Pragmatic Programmer: Your Journey to Mastery             | 49.99 |
 * | Clean Architecture: A Craftsman's Guide to Software Structure | 47.99 |
 * | Clean Code: A Handbook of Agile Software Craftsmanship        | 44.99 |
 * | Python Crash Course                                           | 39.99 |
 * +---------------------------------------------------------------+-------+
 * (5 rows)
 */

-- Query 7: Find the best-selling author(s) by total quantity sold using a subquery (no LIMIT) to handle ties.
SELECT
    a.author_id,
    CONCAT(a.first_name, ' ', a.last_name) AS author_name,
    SUM(oi.quantity) AS total_quantity_sold
FROM authors a
INNER JOIN book_authors ba ON a.author_id = ba.author_id
INNER JOIN order_items oi ON ba.book_id = oi.book_id
GROUP BY a.author_id, author_name
HAVING SUM(oi.quantity) = (
    SELECT MAX(author_sales.qty_sold)
    FROM (
        SELECT SUM(oi2.quantity) AS qty_sold
        FROM book_authors ba2
        INNER JOIN order_items oi2 ON ba2.book_id = oi2.book_id
        GROUP BY ba2.author_id
    ) AS author_sales
);
/*
 * +-----------+--------------+---------------------+
 * | author_id | author_name  | total_quantity_sold |
 * +-----------+--------------+---------------------+
 * |         5 | Yuval Harari |                   4 |
 * +-----------+--------------+---------------------+
 * (1 row)
 */

-- =============================================================================
-- HAVING CLAUSE (8)
-- =============================================================================

-- Query 8: Find customers who wrote more than 2 reviews with a rating of 3 or higher.
SELECT
    c.customer_id,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    COUNT(r.review_id) AS qualifying_reviews,
    ROUND(AVG(r.rating), 2) AS avg_rating_given
FROM customers c
INNER JOIN reviews r ON c.customer_id = r.customer_id
WHERE r.rating >= 3
GROUP BY c.customer_id, customer_name
HAVING COUNT(r.review_id) > 2
ORDER BY qualifying_reviews DESC, avg_rating_given DESC;
/*
 * +-------------+-----------------+--------------------+------------------+
 * | customer_id | customer_name   | qualifying_reviews | avg_rating_given |
 * +-------------+-----------------+--------------------+------------------+
 * |           4 | Le Thi Dung     |                  3 |             4.67 |
 * |           3 | Pham Quoc Cuong |                  3 |             4.67 |
 * +-------------+-----------------+--------------------+------------------+
 * (2 rows)
 */

-- =============================================================================
-- VIEW CREATION (9)
-- =============================================================================

-- Query 9: Create a reusable summary view of book sales and customer review statistics, then query it.
CREATE OR REPLACE VIEW v_book_sales_summary AS
SELECT
    b.book_id,
    b.title AS book_title,
    b.isbn,
    p.name AS publisher_name,
    COALESCE(sales.total_quantity_sold, 0) AS total_quantity_sold,
    COALESCE(sales.total_revenue, 0.00) AS total_revenue,
    rev.avg_rating AS average_review_rating,
    COALESCE(rev.review_count, 0) AS number_of_reviews
FROM books b
INNER JOIN publishers p ON b.publisher_id = p.publisher_id
LEFT JOIN (
    SELECT
        book_id,
        SUM(quantity) AS total_quantity_sold,
        SUM(quantity * unit_price) AS total_revenue
    FROM order_items
    GROUP BY book_id
) AS sales ON b.book_id = sales.book_id
LEFT JOIN (
    SELECT
        book_id,
        ROUND(AVG(rating), 2) AS avg_rating,
        COUNT(review_id) AS review_count
    FROM reviews
    GROUP BY book_id
) AS rev ON b.book_id = rev.book_id;

SELECT
    book_title,
    isbn,
    publisher_name,
    total_quantity_sold,
    total_revenue,
    average_review_rating,
    number_of_reviews
FROM v_book_sales_summary
ORDER BY total_revenue DESC, book_title ASC;
/*
 * +---------------------------------------------------------------+-------------------+----------------------+---------------------+---------------+-----------------------+-------------------+
 * | book_title                                                    | isbn              | publisher_name       | total_quantity_sold | total_revenue | average_review_rating | number_of_reviews |
 * +---------------------------------------------------------------+-------------------+----------------------+---------------------+---------------+-----------------------+-------------------+
 * | The Pragmatic Programmer: Your Journey to Mastery             | 978-0-13-595705-9 | Pearson Education    |                   2 |         89.98 |                  5.00 |                 1 |
 * | The Art of Computer Programming, Vol. 1                       | 978-0-20-188919-2 | Pearson Education    |                   1 |         79.99 |                  4.00 |                 1 |
 * | Clean Architecture: A Craftsman's Guide to Software Structure | 978-0-13-468599-1 | Pearson Education    |                   1 |         47.99 |                  NULL |                 0 |
 * | Clean Code: A Handbook of Agile Software Craftsmanship        | 978-0-13-235088-4 | Pearson Education    |                   1 |         44.99 |                  5.00 |                 1 |
 * | Python Crash Course                                           | 978-1-71-850196-5 | No Starch Press      |                   1 |         39.99 |                  5.00 |                 1 |
 * | Harry Potter and the Philosopher's Stone                      | 978-0-74-757301-6 | Penguin Random House |                   3 |         36.98 |                  5.00 |                 2 |
 * | Homo Deus: A Brief History of Tomorrow                        | 978-0-06-246431-5 | Penguin Random House |                   2 |         35.98 |                  3.50 |                 2 |
 * | Sapiens: A Brief History of Humankind                         | 978-0-06-231610-4 | Penguin Random House |                   2 |         30.98 |                  4.50 |                 2 |
 * +---------------------------------------------------------------+-------------------+----------------------+---------------------+---------------+-----------------------+-------------------+
 * (8 rows)
 */

-- =============================================================================
-- COMBINED COMPLEX QUERY (10)
-- =============================================================================

-- Query 10: Monthly revenue report across all 12 months for the latest order year (including zero-revenue months).
SELECT
    m.month_num AS month_number,
    MONTHNAME(STR_TO_DATE(CONCAT('2024-', m.month_num, '-01'), '%Y-%m-%d')) AS month_name,
    COUNT(DISTINCT o.order_id) AS number_of_orders,
    COALESCE(SUM(oi.quantity), 0) AS total_items_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM (
    SELECT 1 AS month_num UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL
    SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL
    SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9 UNION ALL
    SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12
) AS m
LEFT JOIN orders o
    ON MONTH(o.order_date) = m.month_num
    AND YEAR(o.order_date) = (SELECT MAX(YEAR(order_date)) FROM orders)
LEFT JOIN order_items oi
    ON o.order_id = oi.order_id
GROUP BY m.month_num
ORDER BY m.month_num;
/*
 * +--------------+------------+------------------+------------------+---------------+
 * | month_number | month_name | number_of_orders | total_items_sold | total_revenue |
 * +--------------+------------+------------------+------------------+---------------+
 * |            1 | January    |                1 |                2 |         94.98 |
 * |            2 | February   |                1 |                1 |         79.99 |
 * |            3 | March      |                1 |                3 |         62.98 |
 * |            4 | April      |                1 |                1 |         47.99 |
 * |            5 | May        |                1 |                4 |         89.96 |
 * |            6 | June       |                1 |                2 |         30.98 |
 * |            7 | July       |                0 |                0 |          0.00 |
 * |            8 | August     |                0 |                0 |          0.00 |
 * |            9 | September  |                0 |                0 |          0.00 |
 * |           10 | October    |                0 |                0 |          0.00 |
 * |           11 | November   |                0 |                0 |          0.00 |
 * |           12 | December   |                0 |                0 |          0.00 |
 * +--------------+------------+------------------+------------------+---------------+
 * (12 rows)
 */
