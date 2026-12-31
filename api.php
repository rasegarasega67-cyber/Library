<?php
// Returns the records (GET) and saves button actions (POST) with prepared statements
session_start();
require 'db.php';
date_default_timezone_set('Asia/Kolkata');
header('Content-Type: application/json');
$admin = ($_GET['as'] ?? '') === 'admin';
$me = $_SESSION['member'] ?? null;
if ($admin ? empty($_SESSION['admin']) : !$me) { http_response_code(403); exit('{}'); }

try {
    if (!$admin && !member_active($me)) { unset($_SESSION['member']); http_response_code(403); exit('{}'); }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) { http_response_code(400); exit('{}'); }
        $in = json_decode(file_get_contents('php://input'), true);
        if (!is_array($in)) { http_response_code(400); exit('{}'); }
        db()->begin_transaction();
        if ($admin) {
            foreach ($in['books'] as $b) run('UPDATE books SET removed = ?, fav = ?, rating = ? WHERE id = ?', 'iiii', (int) !empty($b['removed']), (int) !empty($b['fav']), (int) ($b['rating'] ?? 0), num($b['id']));
            foreach ($in['members'] as $m) run('UPDATE members SET removed = ? WHERE id = ?', 'ii', (int) !empty($m['removed']), num($m['id']));
            foreach ($in['issues'] as $i) run('INSERT INTO issues (id, member_id, book_id, issued, due, returned) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE returned = COALESCE(returned, VALUES(returned))',
                'iiisss', (int) $i['id'], num($i['m']), num($i['b']), $i['issued'], $i['due'], $i['returned'] ?: null);
            foreach ($in['requests'] ?? [] as $r) run("UPDATE requests SET state = ?, issued = ?, due = ? WHERE id = ? AND state = 'Pending'",
                'sssi', $r['state'], ($r['issued'] ?? '') ?: null, ($r['due'] ?? '') ?: null, (int) $r['id']);
        } else {
            // A member can only send or cancel their own requests
            foreach ($in['requests'] ?? [] as $r) {
                if ($r['m'] !== $me) continue;
                if ($r['state'] === 'Pending') run("INSERT IGNORE INTO requests (id, member_id, book_id, requested, state) SELECT ?, ?, id, ?, 'Pending' FROM books WHERE id = ? AND removed = 0
                    AND NOT EXISTS (SELECT 1 FROM requests WHERE member_id = ? AND book_id = ? AND state = 'Pending')", 'iisiii', (int) $r['id'], num($me), date('Y-m-d'), num($r['b']), num($me), num($r['b']));
                if ($r['state'] === 'Cancelled') run("UPDATE requests SET state = 'Cancelled' WHERE id = ? AND member_id = ? AND state = 'Pending'", 'ii', (int) $r['id'], num($me));
            }
        }
        db()->commit();
    }
    echo json_encode(load_data($admin ? null : $me));
} catch (Throwable $ex) {
    http_response_code(500);
    echo '{}';
}
