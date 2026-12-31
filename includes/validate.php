<?php
date_default_timezone_set('Asia/Kolkata');
$posted = $_SERVER['REQUEST_METHOD'] === 'POST';
$errors = [];

// Trimmed POST value (arrays are treated as empty)
function post($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
function e($text) { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
function valid_date($text) {
    $date = DateTime::createFromFormat('Y-m-d', $text);
    return $date && $date->format('Y-m-d') === $text;
}
function valid_phone($text) { return preg_match('/^[6-9][0-9]{9}$/', str_replace(' ', '', $text)) === 1; }

// Collects "field is required" errors and returns the values
function required($fields) {
    global $errors;
    $data = [];
    foreach ($fields as $key => $label) {
        $data[$key] = post($key);
        if ($data[$key] === '') $errors[$key] = "$label is required.";
    }
    return $data;
}
// Error list, or the submitted data after success
function show_result($fields, $data) {
    global $posted, $errors;
    if (!$posted) return;
    if ($errors) {
        echo '<div class="alert alert-danger"><ul class="mb-0">';
        foreach ($errors as $message) echo '<li>' . e($message) . '</li>';
        echo '</ul></div>';
        return;
    }
    echo '<div class="alert alert-success"><strong>Submitted successfully</strong>';
    foreach ($fields as $key => $label) echo '<div class="text-break">' . e($label) . ': ' . e($data[$key]) . '</div>';
    echo '</div>';
}

// Adds "already exists" errors for an email or phone saved for someone else.
// $table is 'members' or 'staff'; $id is the record being edited (0 when adding)
function check_taken($table, $who, $data, $id = 0) {
    global $errors;
    $checks = ['email' => ['email = ?', 'Email'], 'phone' => ["REPLACE(phone, ' ', '') = ?", 'Phone number']];
    foreach ($checks as $key => [$match, $label]) {
        if (isset($errors[$key])) continue;
        try {
            if (run("SELECT 1 FROM $table WHERE $match AND id <> ?", 'si', $data[$key], $id)->get_result()->fetch_row())
                $errors[$key] = "$label already exists for another $who.";
        } catch (mysqli_sql_exception $ex) {
            $errors['db'] = 'Could not check the database. Check that MySQL is running.';
        }
    }
}
