    <?php
    // Include file koneksi database
    include 'db.php';
    // untuk mengambil navbar
    include 'c:\xampp\htdocs\financeApp.com\navbar.php';
    // Query untuk mendapatkan semua data transaksi
    $stmt = $pdo->query("SELECT * FROM Transaction");
    $transactions = $stmt->fetchAll();
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>
</head>

<body>
<div class="container mt-5">
    <h1>transaction list</h1>
    <a href="create_transaction.php" class="btn btn-success mb-3">Add Transaction</a>
    <table id="transactionTable" class="table table-striped">
        <thead>
        <tr>
            <th>ID</th>
            <th>Account</th>
            <th>Date</th>
            <th>amount</th>
            <th>Type</th>
            <th>Categories</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($transactions as $transaction): ?>
            <tr>
                <td><?= htmlspecialchars($transaction['transaction_id']); ?></td>
                <td><?= htmlspecialchars($transaction['account_id']); ?></td>
                <td><?= htmlspecialchars($transaction['date']); ?></td>
                <td><?= htmlspecialchars($transaction['amount']); ?></td>
                <td><?= htmlspecialchars($transaction['transaction_type']); ?></td>
                <td><?= htmlspecialchars($transaction['category_id']); ?></td>
                <td><?= htmlspecialchars($transaction['description']); ?></td>
                <td>
                    <a href="edit_transaction.php?id=<?= $transaction['transaction_id']; ?>" class="btn btn-warning">Edit</a>
                    <a href="delete_transaction.php?id=<?= $transaction['transaction_id']; ?>" class="btn btn-danger">Delete</a>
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

<!-- Tambahkan Script di bawah ini -->
<script>
    // Ambil parameter dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');

    // Tampilkan alert berdasarkan status
    if (status === 'sukses') {
        alert('Data berhasil ditambahkan!');
    } else if (status === 'gagal') {
        alert('Gagal menambahkan data.');
    }
</script>

</body>
</html>
<?php
        include 'c:\xampp\htdocs\financeApp.com\footer.php';
?>