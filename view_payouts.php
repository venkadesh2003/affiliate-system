<?php
require "db.php";
$query = "
    SELECT p.*, u.name AS receiver_name
    FROM payouts p
    JOIN users u ON p.receiver_user_id = u.id
    ORDER BY p.id DESC
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payouts</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container mt-3 mt-md-5">
<div class="card shadow p-3 p-md-4">
<h3 class="text-center mb-4">Affiliate Payouts</h3>
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Sale ID</th>
    <th>Receiver</th>
    <th>Level</th>
    <th>Amount</th>
    <th>Date</th>
</tr>
</thead>
<tbody>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['sale_id'] ?></td>
    <td><?= $row['receiver_name'] ?></td>
    <td><?= $row['level'] ?></td>
    <td><?= $row['commission_amount'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</html>
