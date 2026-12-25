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
function check_book($fields, $categories, &$data, &$errors) {
    // 1. No empty values
    foreach ($fields as $key => [$label]) {
        $value = $_POST[$key] ?? '';
        $data[$key] = is_string($value) ? trim($value) : '';
        if ($data[$key] === '') {
            $errors[$key] = "$label is required.";
        }
    }

    // 2. Field checks
    if (!isset($errors['isbn']) && !preg_match('/^[0-9-]{10,17}$/', $data['isbn'])) {
        $errors['isbn'] = 'ISBN must be 10 to 17 digits or hyphens.';
    }
    if (!isset($errors['category']) && !in_array($data['category'], $categories, true)) {
        $errors['category'] = 'Choose a category from the list.';
    }
    if (!isset($errors['quantity']) && filter_var($data['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $errors['quantity'] = 'Copies must be 1 or more.';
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
