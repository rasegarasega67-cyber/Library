<?php
require 'includes/auth.php';
// Open http://localhost/library/check.php to see which files are really running. Delete after use.
$rows = ['Folder' => __DIR__, 'PHP version' => PHP_VERSION];
$rows['includes/validate.php'] = is_file(__DIR__ . '/includes/validate.php') ? 'OK' : 'MISSING';
foreach (['login', 'add-book', 'members', 'issue-return'] as $page) {
    $code = @file_get_contents(__DIR__ . "/$page.php");
    $rows["$page.php"] = $code !== false && strpos($code, 'method="post"') !== false ? 'OK (new)' : 'OLD or MISSING';
}
$js = (string) @file_get_contents(__DIR__ . '/app.js');
$rows['app.js'] = $js !== '' && !preg_match('/(bookForm|memberForm|issueForm)"\)\.onsubmit|\$\("bookForm"\)/', $js) ? 'OK (new)' : 'OLD or MISSING';
echo '<h2>Library check</h2><table border="1" cellpadding="8">';
foreach ($rows as $name => $value) echo '<tr><th>' . htmlspecialchars($name) . '</th><td>' . htmlspecialchars($value) . '</td></tr>';
echo '</table>';
