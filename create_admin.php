<?php
// Run from the terminal only:  php create_admin.php
// The password is typed here and only its hash is saved. Nothing is written to a file.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/db.php';

echo 'Admin username: ';
$username = trim((string) fgets(STDIN));
echo 'Admin password (8+ characters): ';
$password = trim((string) fgets(STDIN));

if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $username)) exit("Username needs 3 or more letters or numbers.\n");
if (strlen($password) < 8) exit("Password needs at least 8 characters.\n");

$hash = password_hash($password, PASSWORD_DEFAULT);
// Running it again with the same username changes that admin's password
run('INSERT INTO admins (username, password_hash) VALUES (?, ?) ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)', 'ss', $username, $hash);
echo "Admin saved.\n";
