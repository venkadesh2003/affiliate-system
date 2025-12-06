<?php
require "functions/user_functions.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = addUser($_POST['name'], $_POST['email'], $_POST['parent_id'] ?: null);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-3 mt-md-5">
    <div class="card shadow p-3 p-md-4">
        <h3 class="text-center">Add New User</h3>
        <?php if (!empty($result)) { ?>
            <div class="alert alert-<?php echo $result['status'] ? 'success' : 'danger'; ?>">
                <?= $result['status'] ? "User Added Successfully (ID: {$result['user_id']})" : "Failed to add user" ?>
            </div>
        <?php } ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Parent ID (optional)</label>
                <input type="number" name="parent_id" class="form-control">
            </div>
            <button class="btn btn-primary w-100 mt-3">Add User</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
