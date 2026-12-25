# Library Management System

PHP, MySQL (mysqli) and Bootstrap project. All data is dummy data.

## Run
1. Copy the project folder into XAMPP `htdocs` as `library`.
2. Start Apache and MySQL.
3. In phpMyAdmin, create a database named `library_db`, select it, then import `library_db.sql`.
4. Open http://localhost/library/login.php

## Demo login
- Admin: any username (3+ characters) and any password (6+ characters)
- Member: `M001` to `M005`, password `member123`

## Features
- Books and Members: add, list, view, edit, delete
- Delete works only by POST, after a confirmation
- Prepared statements for insert, update and delete
- Records with issue or request history cannot be deleted
