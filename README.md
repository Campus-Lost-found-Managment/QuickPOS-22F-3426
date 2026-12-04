# QuickPOS

A responsive PHP marketing landing page for QuickPOS, a fictional point of sale product.
Semester project for CS4002 Fundamentals of Software Project Management, FAST-NUCES CFD, Fall 2026.

## Student

| Name | Roll number | Group |
|---|---|---|
| Abdul Haseeb Ahmad | 22F-3426 | Individual (no group ID) |

## Technologies

PHP 8.3, HTML, CSS and JavaScript. No database is needed.

## Run locally

1. Install PHP 8.1 or newer.
2. From the project folder, run:

   ```
   php -S localhost:8000 -t public
   ```

3. Open http://localhost:8000

## Continuous integration

GitHub Actions runs `.github/workflows/ci.yml` on every push to `main`, `feature/**` and `bugfix/**`, and on every pull request to `main`.
It runs `php -l` on every PHP file and fails if any file has a syntax error.
It also runs the contact form tests and fails if any test fails.

## Tests

```
php tests/contact_test.php
```

The tests check the contact form rules in `src/contact.php`, including an empty name, an invalid email, an empty message and valid input.
