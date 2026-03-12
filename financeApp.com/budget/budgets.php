<?php
// Include file koneksi database
include 'db.php';
// untuk mengambil navbar
include 'c:\xampp\htdocs\financeApp.com\navbar.php';
// Query untuk mendapatkan semua data anggaran
$stmt = $pdo->query("SELECT * FROM Budget");
$budgets = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h1>Budget List</h1>
    <a href="create_budget.php" class="btn btn-success mb-3">Add Budget</a>
    <table id="transactionTable" class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Categories</th>
            <th>Amount</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($budgets as $budget): ?>
            <tr>
                <td><?= htmlspecialchars($budget['budget_id']); ?></td>
                <td><?= htmlspecialchars($budget['category_id']); ?></td>
                <td><?= htmlspecialchars($budget['amount']); ?></td>
                <td><?= htmlspecialchars($budget['start_date']); ?></td>
                <td><?= htmlspecialchars($budget['end_date']); ?></td>
                <td>
                    <a href="edit_budget.php?id=<?= $budget['budget_id']; ?>" class="btn btn-warning">Edit</a>
                    <a href="delete_budget.php?id=<?= $budget['budget_id']; ?>" class="btn btn-danger">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function () {
        $('#transactionTable').DataTable({
            "initComplete": function(settings, json) {
                // Menambahkan kelas untuk meratakan elemen-elemen search dan pagination ke kanan
                $('#transactionTable_filter').addClass('text-end');
                $('#transactionTable_paginate').addClass('text-end');
            }
        });
    });
</script>
</body>
</html>
<?php
    include 'c:\xampp\htdocs\financeApp.com\footer.php';
?>