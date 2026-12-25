<?php
// View, Edit, Delete buttons for one row. $type is 'book' or 'member'
function action_buttons($type, $id, $details) {
    $id = (int) $id;
    // json_encode makes the text safe inside JavaScript, even with quotes in a name
    $message = json_encode("$details will be permanently deleted. Continue?");
    ?>
    <div class="d-flex gap-1">
      <a class="btn btn-sm btn-outline-primary" href="view-<?= $type ?>.php?id=<?= $id ?>">View</a>
      <a class="btn btn-sm btn-outline-secondary" href="edit-<?= $type ?>.php?id=<?= $id ?>">Edit</a>
      <form method="post" action="delete-<?= $type ?>.php" onsubmit="return confirm(<?= htmlspecialchars($message) ?>)">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']) ?>">
        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
      </form>
    </div>
    <?php
}
