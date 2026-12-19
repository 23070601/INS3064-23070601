# Week 02 — Homework 02: Student Grade Calculator

## Task
Process student score arrays to compute averages, min/max scores, letter grades, and rank students in descending order.

## Files
| File | Purpose |
|---|---|
| `grade_calculator.php` | Single-file PHP grade calculator with custom functions, sorting, and color-coded table |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23070601/week-02/homework/grade_calculator.php`.

## What I built
- calculateAverage() using a for loop and assignGrade() using if/elseif/else
- Descending sort with usort()
- Edge-case dataset covering 100s, 0s, identical scores, and exact 90.0 boundary

## What I learned
- Working with nested associative and indexed arrays
- Using PHP match() expressions for badge CSS classes
- Testing boundary values explicitly

## Problems and how I solved them
- Used spaceship operator (<=>) inside usort() to keep descending average sorting concise.

## Demo video
https://www.youtube.com/watch?v=7m_2pe6dQYI
