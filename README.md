# Library Management System

PHP, MySQL (mysqli) and Bootstrap project. All data is dummy data.

## Run
1. Copy the project folder into XAMPP `htdocs` as `library`.
2. Start Apache and MySQL.
3. In phpMyAdmin, import `library_db.sql`.
4. Open http://localhost/library/login.php

## Demo login
- Admin: any username (3+ characters) and any password (6+ characters)
- Member: `M001` to `M005`, password `member123`

## Features
- `db.php` holds the mysqli connection
- Add Book, Add Member and Issue Book forms save with prepared statements
- List pages show records from the database
- Success or error message after submit
