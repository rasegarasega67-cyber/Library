<?php
// Book cover upload: only JPG or PNG, smaller than 2 MB
const MAX_COVER = 2 * 1024 * 1024;

// True when the user chose a file
function cover_chosen($file) {
    return is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
}

// Checks the file and returns its extension, or '' with $error filled
function check_cover($file, &$error) {
    $code = $file['error'];
    if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE || ($code === UPLOAD_ERR_OK && $file['size'] >= MAX_COVER)) {
        $error = 'The picture must be smaller than 2 MB.';
        return '';
    }
    if ($code !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        $error = 'The upload failed. Please try again.';
        return '';
    }
    // Both the name and the real content must be JPG or PNG
    $name = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $info = @getimagesize($file['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'];
    if (!in_array($name, ['jpg', 'jpeg', 'png'], true) || !$info || !isset($types[$info[2]])) {
        $error = 'Only JPG and PNG pictures are allowed.';
        return '';
    }
    return $types[$info[2]];
}

// Saves a checked file under a random name and returns its path, or '' on failure
function save_cover($file, $ext, $folder = 'covers') {
    $dir = __DIR__ . "/../uploads/$folder";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $path = "uploads/$folder/" . bin2hex(random_bytes(12)) . '.' . $ext;
    return move_uploaded_file($file['tmp_name'], __DIR__ . '/../' . $path) ? $path : '';
}

// Checks the optional photo of a form: returns its extension, or '' when none or wrong
function read_photo($field, &$errors) {
    $file = $_FILES[$field] ?? null;
    if (cover_chosen($file)) {
        $error = '';
        $ext = check_cover($file, $error);
        if (!$ext) $errors[$field] = $error;
        return $ext;
    }
    // PHP empties $_POST when the upload is larger than post_max_size
    if (!$_POST && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) $errors[$field] = 'The picture must be smaller than 2 MB.';
    return '';
}
function remove_photo($path) {
    if (preg_match('#^uploads/[a-z]+/[0-9a-f]+\.(jpg|png)$#', (string) $path)) @unlink(__DIR__ . '/../' . $path);
}
function photo_input($label = 'Photo') { ?>
      <div class="col-12">
        <label class="form-label" for="photo"><?= $label ?> (JPG or PNG, under 2 MB)</label>
        <input class="form-control" type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png">
      </div>
<?php }
// Large uncropped picture for the side of a page
function side_photo($path, $alt) {
    if ($path) echo '<img src="' . htmlspecialchars($path) . '" alt="' . htmlspecialchars($alt) . '" class="side-photo img-fluid rounded shadow-sm">';
}
function photo_img($path, $size = 40) {
    if ($path) echo '<img src="' . htmlspecialchars($path) . '" alt="" class="rounded me-2" style="width:' . $size . 'px;height:' . $size . 'px;object-fit:cover">';
}
