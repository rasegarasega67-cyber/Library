<?php
require 'includes/auth.php';
require 'db.php';
require 'includes/upload.php';

// Delete only by POST, never by opening a link
if ($_SERVER['REQUEST_METHOD'] === 'POST' && token_ok()) {
    try {
        $id = (int) ($_POST['id'] ?? 0);
        $old = run('SELECT photo FROM staff WHERE id = ?', 'i', $id)->get_result()->fetch_assoc();
        $stmt = run('DELETE FROM staff WHERE id = ?', 'i', (int) ($_POST['id'] ?? 0));
        if ($stmt->affected_rows) remove_photo($old['photo'] ?? '');
        if ($stmt->affected_rows) flash('success', 'Staff deleted successfully.');
        else flash('danger', 'Staff not found.');
    } catch (mysqli_sql_exception $ex) {
        flash('danger', 'Could not delete the staff record.');
    }
}
header('Location: staff.php');
exit;
