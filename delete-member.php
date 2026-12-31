<?php
require 'includes/auth.php';
require 'db.php';
require 'includes/upload.php';

// Delete only by POST, never by opening a link
if ($_SERVER['REQUEST_METHOD'] === 'POST' && token_ok()) {
    try {
        $id = (int) ($_POST['id'] ?? 0);
        $old = run('SELECT photo FROM members WHERE id = ?', 'i', $id)->get_result()->fetch_assoc();
        $stmt = run('DELETE FROM members WHERE id = ?', 'i', (int) ($_POST['id'] ?? 0));
        if ($stmt->affected_rows) remove_photo($old['photo'] ?? '');
        if ($stmt->affected_rows) flash('success', 'Member deleted successfully.');
        else flash('danger', 'Member not found.');
    } catch (mysqli_sql_exception $ex) {
        // 1451 = other tables still point to this record (foreign key)
        flash('danger', $ex->getCode() === 1451 ? 'Cannot delete: this member has issue or request records.' : 'Could not delete the member.');
    }
}
header('Location: members.php');
exit;
