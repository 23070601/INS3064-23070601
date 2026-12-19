# Week 01 — Homework 01: Personal Portfolio

## Task
Build a self-contained personal portfolio page in PHP displaying bio, education, skills, hobbies, and a dynamic last-updated timestamp.

## Files
| File | Purpose |
|---|---|
| `portfolio.php` | Complete personal portfolio page with embedded CSS card layout and PHP variables |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23070601/week-01/homework/portfolio.php`.

## What I built
- Header with avatar placeholder and student ID
- Education, skills, and hobbies sections driven by PHP arrays
- Dynamic Last updated footer via date('d M Y, H:i')

## What I learned
- Separating data variables at the top of a PHP file from HTML markup
- String concatenation and interpolation
- Card-based responsive CSS without frameworks

## Problems and how I solved them
- Escaped all rendered array items with htmlspecialchars() to keep HTML valid.

## Demo video
https://www.youtube.com/watch?v=S-8o7_-vk2g
