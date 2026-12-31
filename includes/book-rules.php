<?php
// Book form fields and checks, shared by add-book.php and edit-book.php
// field => [label, input type, column class]
$fields = [
    'title'     => ['Book title', 'text', 'col-md-6'],
    'author'    => ['Author', 'text', 'col-md-6'],
    'isbn'      => ['ISBN', 'text', 'col-md-6'],
    'category'  => ['Category', 'select', 'col-md-6'],
    'publisher' => ['Publisher', 'text', 'col-md-4'],
    'quantity'  => ['Number of copies', 'number', 'col-md-4'],
    'shelf'     => ['Shelf number', 'text', 'col-md-4'],
    'added_on'  => ['Date added', 'date', 'col-md-6'],
    'phone'     => ['Supplier phone', 'tel', 'col-md-6'],
];
$categories = ['Programming', 'Database', 'Web', 'Computer Science', 'Biography', 'Other'];

// Fills $data and $errors from the submitted form
function check_book($fields, $categories, &$data, &$errors, $id = 0) {
    // 1. No empty values
    foreach ($fields as $key => [$label]) {
        $value = $_POST[$key] ?? '';
        $data[$key] = is_string($value) ? trim($value) : '';
        if ($data[$key] === '') {
            $errors[$key] = "$label is required.";
        }
    }

    // 2. Field checks
    foreach (['title' => 150, 'author' => 100, 'publisher' => 100, 'shelf' => 20] as $key => $max) {
        if (!isset($errors[$key]) && mb_strlen($data[$key]) > $max) $errors[$key] = $fields[$key][0] . " can have at most $max characters.";
    }
    if (!isset($errors['isbn']) && (!preg_match('/^[0-9-]{10,17}$/', $data['isbn']) || strlen(str_replace('-', '', $data['isbn'])) < 10)) {
        $errors['isbn'] = 'ISBN must be 10 to 17 digits or hyphens.';
    }
    if (!isset($errors['isbn'])) {
        require_once __DIR__ . '/../db.php';
        try {
            if (run("SELECT 1 FROM books WHERE REPLACE(isbn, '-', '') = ? AND id <> ?", 'si', str_replace('-', '', $data['isbn']), $id)->get_result()->fetch_row())
                $errors['isbn'] = 'A book with this ISBN already exists.';
        } catch (mysqli_sql_exception $ex) {
            $errors['isbn'] = 'Could not check the database. Check that MySQL is running.';
        }
    }
    if (!isset($errors['category']) && !in_array($data['category'], $categories, true)) {
        $errors['category'] = 'Choose a category from the list.';
    }
    if (!isset($errors['quantity']) && filter_var($data['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10000]]) === false) {
        $errors['quantity'] = 'Copies must be from 1 to 10000.';
    }
    if (!isset($errors['phone']) && !preg_match('/^[6-9][0-9]{9}$/', $data['phone'])) {
        $errors['phone'] = 'Enter a valid 10-digit mobile number.';
    }
    if (!isset($errors['added_on'])) {
        date_default_timezone_set('Asia/Kolkata');
        $date = DateTime::createFromFormat('Y-m-d', $data['added_on']);
        if (!$date || $date->format('Y-m-d') !== $data['added_on'] || $data['added_on'] > date('Y-m-d')) {
            $errors['added_on'] = 'Enter a valid date that is not in the future.';
        }
    }
}
