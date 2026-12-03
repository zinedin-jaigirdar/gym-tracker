# Gym Tracker - by Zidane

5CS045 Full Stack Development, Task 2.
A PHP + MySQL website where users register, log in and keep a log of their gym workouts.

## How to run it (XAMPP)

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Install Twig in this folder (only once):
   ```powershell
   Set-Location C:\xampp\htdocs\gym-tracker
   php -r "copy('https://getcomposer.org/installer','composer-setup.php');"
   php composer-setup.php
   Remove-Item composer-setup.php
   php composer.phar require "twig/twig:^3.0"
   ```
3. Create the database: open http://localhost/phpmyadmin, click **Import**, import
   `database/schema.sql`, then import `database/sample-data.sql`.
4. Open http://localhost/gym-tracker and log in with **demo / Demo1234!**

## Moving to mi-linux

1. Edit `db.php` on the server only: your uni MySQL user, password and database name.
2. In phpMyAdmin on mi-linux, import `schema.sql` **without its first two lines**
   (`CREATE DATABASE` and `USE`), because you must use your own uni database. Then import `sample-data.sql`.
3. Install Twig in `public_html` like Workshop 07 (setup.php looks for `../vendor` automatically).
4. Upload the files with FileZilla into `public_html/gym-tracker`, set permissions to 755.

## Files

| File | What it does |
|------|--------------|
| `setup.php` | Included by every page: security headers, session, database, Twig |
| `db.php` | Database connection. The only file with database settings |
| `functions.php` | Helpers: login check, CSRF token, flash messages, captcha check, input filtering |
| `index.php` | **Read**: list of my workouts |
| `view.php` | **Read**: one workout in detail |
| `add.php` | **Create**: add a workout |
| `edit.php` | **Update**: change a workout |
| `delete.php` | **Delete**: "Are you sure?" then delete |
| `search.php` | Search on several criteria at the same time |
| `register.php` / `login.php` / `logout.php` | Accounts and sessions |
| `captcha.php` | Draws the captcha image (PHP GD) |
| `ajax/autocomplete.php` | Ajax: exercise name suggestions (JSON) |
| `ajax/check-username.php` | Ajax: is this username free? (JSON) |
| `js/app.js` | JavaScript: fetch() calls for both Ajax features + captcha refresh |
| `css/style.css` | Extra styles on top of Bootstrap |
| `templates/` | All Twig templates (HTML only, no PHP) |
| `database/` | `schema.sql` (tables) and `sample-data.sql` (demo data) |

## How each mark is covered

| Rubric | Where |
|--------|-------|
| CRUD (4/4) | add.php, index.php + view.php, edit.php, delete.php |
| Input filtering | `read_workout_form()` and `get_id()` in functions.php: whitelists, ranges, regex, `filter_var` |
| Output escaping | Twig auto-escaping on every `{{ }}`; `textContent` in app.js |
| Sessions protect pages | `require_login()` at the top of every workout page; users only see their own rows |
| Captcha | captcha.php image, checked on login and register |
| Passwords encrypted | `password_hash()` in register.php, `password_verify()` in login.php |
| SQL injection | Every query is a prepared statement with `bind_param` |
| Extra security | CSRF tokens on all forms, HttpOnly/SameSite cookies, `session_regenerate_id`, CSP and X-Frame-Options headers |
| Search (several criteria at once) | search.php: exercise + category + difficulty + date range + minimum weight |
| Ajax | Autocomplete on exercise name; live username check on register |
| Template engine | Twig on every page; all pages extend `templates/base.html` |
