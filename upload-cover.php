<?php
// Changes the cover of one book (used by the popup on books.php)
require 'includes/auth.php';
require 'db.php';
require 'includes/upload.php';
header('Content-Type: application/json');

function fail($message, $status = 400) {
    http_response_code($status);
    exit(json_encode(['error' => $message]));
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Use POST.', 405);
// PHP empties $_POST when the upload is larger than post_max_size
if (!$_POST && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) fail('The picture must be smaller than 2 MB.');
if (!token_ok()) fail('Session expired. Reload the page.', 403);

$file = $_FILES['cover'] ?? null;
if (!cover_chosen($file)) fail('Choose a picture.');
$error = '';
$ext = check_cover($file, $error);
if (!$ext) fail($error);

$id = (int) ($_POST['id'] ?? 0);
$book = run('SELECT img FROM books WHERE id = ?', 'i', $id)->get_result()->fetch_assoc();
if (!$book) fail('Book not found.', 404);
$path = save_cover($file, $ext);
if (!$path) fail('Could not save the picture.', 500);
run('UPDATE books SET img = ? WHERE id = ?', 'si', $path, $id);

// Remove the old picture file, if there was one
if (preg_match('#^uploads/covers/[0-9a-f]+\.(jpg|png)$#', (string) $book['img'])) @unlink(__DIR__ . '/' . $book['img']);
echo json_encode(['img' => $path]);
