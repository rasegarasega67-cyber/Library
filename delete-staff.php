<?php
require 'includes/auth.php';
require 'db.php';

// Delete only by POST, never by opening a link
if ($_SERVER['REQUEST_METHOD'] === 'POST' && token_ok()) {
    try {
        $stmt = run('DELETE FROM staff WHERE id = ?', 'i', (int) ($_POST['id'] ?? 0));
        if ($stmt->affected_rows) flash('success', 'Staff deleted successfully.');
        else flash('danger', 'Staff not found.');
    } catch (mysqli_sql_exception $ex) {
        flash('danger', 'Could not delete the staff record.');
    }
}
header('Location: staff.php');
exit;
