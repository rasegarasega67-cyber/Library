<?php
// MySQL connection (XAMPP defaults) and the data used by the pages
if (!function_exists('db')) {
    function db() {
        static $conn = null;
        if (!$conn) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            // Live hosting: put the real details in db-config.php (never pushed to GitHub)
            $c = is_file(__DIR__ . '/db-config.php') ? require __DIR__ . '/db-config.php'
                : ['localhost', 'root', '', 'library_db'];
            $conn = new mysqli($c[0], $c[1], $c[2], $c[3], 3306);
            $conn->set_charset('utf8mb4');
        }
        return $conn;
    }
    // Prepared statement helper
    function run($sql, $types = '', ...$values) {
        $stmt = db()->prepare($sql);
        if ($types !== '') $stmt->bind_param($types, ...$values);
        $stmt->execute();
        return $stmt;
    }
    // 'B001' <-> 1
    function code($letter, $id) { return $letter . str_pad($id, 3, '0', STR_PAD_LEFT); }
    function num($code) { return (int) substr((string) $code, 1); }

    // False once the admin has removed or deleted the member
    function member_active($code) {
        return (bool) run('SELECT 1 FROM members WHERE id = ? AND removed = 0', 'i', num($code))->get_result()->fetch_row();
    }

    // Members get no other member's contact details or requests
    function load_data($member = null) {
        $data = ['books' => [], 'members' => [], 'issues' => [], 'requests' => []];
        foreach (run('SELECT * FROM books ORDER BY id')->get_result() as $r) {
            $data['books'][] = ['id' => code('B', $r['id']), 'title' => $r['title'], 'author' => $r['author'], 'cat' => $r['category'], 'total' => (int) $r['quantity'],
                'removed' => (bool) $r['removed'], 'fav' => (bool) $r['fav'], 'rating' => (int) $r['rating'], 'img' => (string) $r['img']];
        }
        foreach (run('SELECT * FROM members ORDER BY id')->get_result() as $r) {
            $own = !$member || code('M', $r['id']) === $member;
            $data['members'][] = ['id' => code('M', $r['id']), 'name' => $r['name'], 'email' => $own ? $r['email'] : '', 'phone' => $own ? $r['phone'] : '',
                'joined' => $r['joined'], 'removed' => (bool) $r['removed']];
        }
        foreach (run('SELECT * FROM issues ORDER BY issued, id')->get_result() as $r) {
            $data['issues'][] = ['id' => (int) $r['id'], 'm' => code('M', $r['member_id']), 'b' => code('B', $r['book_id']), 'issued' => $r['issued'], 'due' => $r['due'], 'returned' => (string) $r['returned']];
        }
        foreach (run('SELECT * FROM requests ORDER BY id')->get_result() as $r) {
            if ($member && code('M', $r['member_id']) !== $member) continue;
            $data['requests'][] = ['id' => (int) $r['id'], 'm' => code('M', $r['member_id']), 'b' => code('B', $r['book_id']), 'date' => $r['requested'], 'state' => $r['state'],
                'issued' => (string) $r['issued'], 'due' => (string) $r['due']];
        }
        return $data;
    }
    // Prints the database records for app.js
    function data_script($member = null) {
        try {
            echo '<script>window.DB = ' . json_encode(load_data($member), JSON_HEX_TAG | JSON_HEX_AMP) . ';</script>';
        } catch (mysqli_sql_exception $ex) {
            echo '<div class="alert alert-danger m-3">Database error. Start MySQL and import library_db.sql.</div>';
        }
    }
}
