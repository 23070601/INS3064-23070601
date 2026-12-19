# Week 03 — Exercise 03: Dynamic Websites and Forms

## Task
Build interactive PHP forms for contact validation, arithmetic calculation, and session-based login attempt lockout.

## Files
| File | Purpose |
|---|---|
| `contact.php` | Contact form validating name, email, 10-11 digit phone, and message |
| `calculator.php` | Four-operation calculator with numeric validation and divide-by-zero protection |
| `login.php` | Login form locking out after 3 failed attempts using PHP sessions |
| `style.css` | Shared stylesheet for Week 03 exercise forms |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23070601/week-03/exercise/contact.php`, `calculator.php`, and `login.php`.

## What I built
- Server-side validation with inline errors
- Calculator outputting full equation format
- Session-backed login attempt counter with lockout and Reset link

## What I learned
- Using filter_var() and preg_match() for input validation
- Sticky form values on failed POST
- Managing session state and lockout flags

## Problems and how I solved them
- Added explicit disabled attributes and ?reset=1 redirect handling so lockout persists across refreshes until reset.

## Demo video
https://www.youtube.com/watch?v=4AXBk-EI7sw
