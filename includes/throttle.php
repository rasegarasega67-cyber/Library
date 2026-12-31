<?php
// Five wrong passwords for one account from one address pause that login for 5 minutes
const MAX_TRIES = 5;
const PAUSE_SECONDS = 300;

function attempt_key($kind, $name) {
    return sha1($kind . '|' . strtolower($name) . '|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
}
// Counts this attempt first, then says whether the password may be checked
function may_try($key) {
    $now = time();
    run('INSERT INTO login_attempts (id, tries, last_try) VALUES (?, 1, ?)
        ON DUPLICATE KEY UPDATE tries = IF(last_try <= ?, 1, tries + 1), last_try = IF(tries > ?, last_try, ?)',
        'siiii', $key, $now, $now - PAUSE_SECONDS, MAX_TRIES, $now);
    return run('SELECT tries FROM login_attempts WHERE id = ?', 's', $key)->get_result()->fetch_assoc()['tries'] <= MAX_TRIES;
}
function clear_tries($key) { run('DELETE FROM login_attempts WHERE id = ?', 's', $key); }
