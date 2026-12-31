<?php
require 'includes/auth.php';
require 'db.php';
require 'includes/upload.php';

// Delete only by POST, never by opening a link
if ($_SERVER['REQUEST_METHOD'] === 'POST' && token_ok()) {
    try {
        $id = (int) ($_POST['id'] ?? 0);
        $old = run('SELECT img FROM books WHERE id = ?', 'i', $id)->get_result()->fetch_assoc();
        $stmt = run('DELETE FROM books WHERE id = ?', 'i', (int) ($_POST['id'] ?? 0));
        if ($stmt->affected_rows) remove_photo($old['img'] ?? '');
        if ($stmt->affected_rows) flash('success', 'Book deleted successfully.');
        else flash('danger', 'Book not found.');
    } catch (mysqli_sql_exception $ex) {
        // 1451 = other tables still point to this record (foreign key)
        flash('danger', $ex->getCode() === 1451 ? 'Cannot delete: this book has issue or request records.' : 'Could not delete the book.');
    }
}
header('Location: books.php');
exit;
