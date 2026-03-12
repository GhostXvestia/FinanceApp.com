<?php
// Include file koneksi database
include 'db.php';
// untuk mengambil navbar
include 'c:\xampp\htdocs\financeApp.com\navbar.php';
// Query untuk mendapatkan semua data kategori
$stmt = $pdo->query("SELECT * FROM Category");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h1>Categories List</h1>
    <a href="create_category.php" class="btn btn-success mb-3">Add category</a>
    <table id="transactionTable" class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Categories Name</th>
            <th>Type</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= htmlspecialchars($category['category_id']); ?></td>
                <td><?= htmlspecialchars($category['name']); ?></td>
                <td><?= htmlspecialchars($category['type']); ?></td>
                <td>
                    <a href="edit_category.php?id=<?= $category['category_id']; ?>" class="btn btn-warning">Edit</a>
                    <a href="delete_category.php?id=<?= $category['category_id']; ?>" class="btn btn-danger">Delete</a>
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