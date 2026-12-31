# Library Management System

A web app for a small library. The admin manages books, members, staff and loans. Members browse the catalogue and request books.

All data in `library_db.sql` is sample data.

## Features
- Admin login and a separate member portal
- Dashboard with totals, overdue books and recent activity
- Books and members: add, view, edit, remove; book cover upload (JPG or PNG under 2 MB)
- Staff records
- Issue and return books, with a late fine of ₹5 per day
- Members request books; the admin approves or declines
- Live search, and card-style tables on phones
- Protected pages redirect to the login page
- Login pauses for 5 minutes after 5 wrong passwords
- Prepared statements, and CSRF tokens on the admin and member forms

## Tech used
PHP, MySQL / MariaDB (mysqli), HTML, CSS, JavaScript, Bootstrap 5

## Screenshots
| Admin login | Dashboard |
|---|---|
| ![Admin login](screenshots/admin-login.png) | ![Dashboard](screenshots/dashboard.png) |

| Books | Member catalogue |
|---|---|
| ![Books](screenshots/books.png) | ![Member catalogue](screenshots/member-catalogue.png) |

Overdue list on a phone:

<img src="screenshots/mobile-overdue.png" alt="Overdue books on a phone" width="280">

## How to run (XAMPP)
1. Copy the project folder into `htdocs` as `library`.
2. Start Apache and MySQL.
3. In phpMyAdmin, create a database named `library_db`, select it and import `library_db.sql`.
4. Create an admin account from inside the project folder: `C:\xampp\php\php.exe create_admin.php`
5. Open http://localhost/library/login.php

The admin sets a password when adding a member, and can change it on the Edit member page. Members can change their own password on the My Account page. The sample members `M001` to `M005` use the demo password shown on the member login page until the admin changes it.

If you imported the database before member passwords were added, run `database_update.sql` once in phpMyAdmin.

## How to host
1. Create a PHP + MySQL site on your host and upload the project files.
2. Import `library_db.sql` in the host's phpMyAdmin.
3. Create `db-config.php` next to `db.php`, using your host's details. It is listed in `.gitignore`; never commit it.
   ```php
   <?php return ['DB_HOST', 'DB_USER', 'DB_PASSWORD', 'DB_NAME'];
   ```
4. To create the admin without a terminal, run this on your own computer with a new strong password:
   `php -r "echo password_hash('YOUR_PASSWORD', PASSWORD_DEFAULT);"`
   Then add a row to the `admins` table with your username and that hash.
