# Library Management System

PHP, MySQL (mysqli) and Bootstrap project. All data is dummy data.

## Run
1. Copy the project folder into XAMPP `htdocs` as `library`.
2. Start Apache and MySQL.
3. In phpMyAdmin, create a database named `library_db`, select it, then import `library_db.sql`. If it was imported earlier, import only `admins.sql`.
4. Open http://localhost/library/login.php

## Demo login
- Admin: no default account. Create one with `C:\xampp\php\php.exe create_admin.php` (run inside the project folder)
- Member: `M001` to `M005`, password `member123`

## Features
- Overdue books list with days late and fine (`overdue.php`)
- Books and Members: add, list, view, edit, delete
- Delete works only by POST, after a confirmation
- Prepared statements for insert, update and delete
- Records with issue or request history cannot be deleted
- Book search on the Books page with fetch and PHP (`search.php`), without reloading
- Book cover upload: JPG or PNG under 2 MB, saved in `uploads/covers/`
- Search and upload require admin login (`includes/auth.php`)
