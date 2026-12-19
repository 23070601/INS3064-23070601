# Week 03 — Homework 03: Multi-page Registration & Survey

## Task
Create a 3-page registration, developer survey, and summary workflow persisting validated input across pages via PHP sessions.

## Files
| File | Purpose |
|---|---|
| `register.php` | Page 1: Registration form with server-side validation and session storage |
| `survey.php` | Page 2: Developer preferences survey guarded by registration session |
| `summary.php` | Page 3: Final summary page with Start Over session reset |
| `style.css` | Consistent styling across all three workflow pages |

## How to run
1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23070601/week-03/homework/register.php`.

## What I built
- Three-step guarded session workflow
- Checkbox array validation and radio/dropdown state retention
- Clean Start Over reset destroying the session

## What I learned
- Running PHP validation before HTML output so header('Location: ...') succeeds
- Guarding multi-step routes against direct URL access
- Sanitizing array values before rendering

## Problems and how I solved them
- Filtered submitted checkbox values against an allowlist to prevent tampered form options.

## Demo video
https://www.youtube.com/watch?v=vnndwg3H8P4
