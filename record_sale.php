<?php
require "functions/sale_functions.php";
require "db.php";
$users = $conn->query("SELECT id, name FROM users");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = recordSale($_POST['user_id'], $_POST['amount']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Record Sale</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-3 mt-md-5">
    <div class="card shadow p-3 p-md-4">
        <h3 class="text-center">Record Sale</h3>
        <?php if (!empty($result)) { ?>
            <div class="alert alert-<?php echo $result['status'] ? 'success' : 'danger'; ?>">
                <?= $result['status'] ? "Sale Recorded (ID: {$result['sale_id']})" : "Failed to record sale" ?>
            </div>
        <?php } ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Select User</label>
                <select name="user_id" class="form-control" required>
                    <option value="">Choose User</option>
                    <?php while ($u = $users->fetch_assoc()) { ?>
                        <option value="<?= $u['id'] ?>"><?= $u['name'] ?> (<?= $u['id'] ?>)</option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Sale Amount</label>
                <input type="number" name="amount" class="form-control" required>
            </div>
            <button class="btn btn-success w-100 mt-3">Record Sale</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
