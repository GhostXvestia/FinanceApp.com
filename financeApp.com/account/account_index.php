<?php
include 'db.php';
include 'c:\xampp\htdocs\financeApp.com\navbar.php';
$stmt = $pdo->query('SELECT Account.*, User.name AS user_name FROM Account INNER JOIN User ON Account.user_id = User.user_id');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h1>Account List</h1>
        <a href="account_create.php" class="btn btn-primary mb-3">Add New Account</a>
        <table id="transactionTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Account Name</th>
                    <th>User</th>
                    <th>Balance</th>
                    <th>Account Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch()) : ?>
                    <tr>
                        <td><?= $row['account_id'] ?></td>
                        <td><?= $row['account_name'] ?></td>
                        <td><?= $row['user_name'] ?></td>
                        <td><?= $row['balance'] ?></td>
                        <td><?= $row['account_type'] ?></td>
                        <td>
                            <a href="account_edit.php?id=<?= $row['account_id'] ?>" class="btn btn-warning">Edit</a>
                            <a href="account_delete.php?id=<?= $row['account_id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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