<?php
include 'db.php';
// untuk mengambil navbar
include 'c:\xampp\htdocs\financeApp.com\navbar.php';
$stmt = $pdo->query('SELECT * FROM User');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h1>User List</h1>
        <a href="user_create.php" class="btn btn-primary mb-3">Add New User</a>
        <table id="transactionTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch()) : ?>
                    <tr>
                        <td><?= $row['user_id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td>
                            <a href="user_edit.php?id=<?= $row['user_id'] ?>" class="btn btn-warning">Edit</a>
                            <a href="user_delete.php?id=<?= $row['user_id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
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