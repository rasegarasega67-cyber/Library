<?php
// Catalogue search for members: returns matching book ids as JSON
require 'includes/auth.php';
require_member();
require '../db.php';
header('Content-Type: application/json');

$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$like = '%' . addcslashes($q, '%_\\') . '%';
try {
    $result = run('SELECT id FROM books WHERE title LIKE ? OR author LIKE ? OR category LIKE ?', 'sss', $like, $like, $like)->get_result();
    $ids = [];
    foreach ($result as $row) $ids[] = (int) $row['id'];
    echo json_encode(['ids' => $ids]);
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo '{}';
}
