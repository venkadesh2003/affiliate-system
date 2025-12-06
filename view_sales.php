<?php
require "db.php";
$query = "
    SELECT s.*, u.name AS user_name
    FROM sales s
    JOIN users u ON s.user_id = u.id
    ORDER BY s.id DESC
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Sales</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-3 mt-md-5">
<div class="card shadow p-3 p-md-4">
<h3 class="text-center mb-4">Sales Records</h3>
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Amount</th>
    <th>Date</th>
</tr>
</thead>
<tbody>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['user_name'] ?></td>
    <td><?= $row['amount'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
