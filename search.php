<?php
// Search for every admin list page: search.php?type=books&q=word returns matching ids as JSON
require 'includes/auth.php';
require 'db.php';
header('Content-Type: application/json');

$joined = 'JOIN members m ON m.id = x.member_id JOIN books b ON b.id = x.book_id';
// type => [id column and table, columns to search]
$types = [
    'books'    => ['id FROM books', ['title', 'author', 'isbn', 'category', 'shelf']],
    'members'  => ['id FROM members', ['name', 'email', 'phone']],
    'staff'    => ['id FROM staff', ['name', 'role', 'email', 'phone']],
    'issues'   => ["x.id FROM issues x $joined", ['m.name', 'b.title']],
    'requests' => ["x.id FROM requests x $joined", ['m.name', 'b.title', 'x.state']],
];
$type = $_GET['type'] ?? '';
if (!is_string($type) || !isset($types[$type])) { http_response_code(400); exit('{}'); }
[$from, $columns] = $types[$type];

$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$like = '%' . addcslashes($q, '%_\\') . '%';   // % and _ are searched as normal letters
$where = implode(' OR ', array_map(fn($c) => "$c LIKE ?", $columns));

try {
    $result = run("SELECT $from WHERE $where", str_repeat('s', count($columns)), ...array_fill(0, count($columns), $like))->get_result();
    $ids = [];
    foreach ($result as $row) $ids[] = (int) $row['id'];
    echo json_encode(['ids' => $ids]);
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    echo '{}';
}
