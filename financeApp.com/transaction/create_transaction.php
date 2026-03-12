<?php
// Include file koneksi database
include 'db.php';
session_start(); // Tambahkan ini

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $account_id = $_POST['account_id'];
    $date = $_POST['date'];
    $amount = $_POST['amount'];
    $transaction_type = $_POST['transaction_type'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];

    try {
        // Query untuk insert data ke tabel Transaction
        $stmt = $pdo->prepare("INSERT INTO Transaction (account_id, date, amount, transaction_type, category_id, description) 
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$account_id, $date, $amount, $transaction_type, $category_id, $description]);

        // Set session sukses
        $_SESSION['success'] = "Transaksi berhasil ditambahkan!";
        header("Location: create_transaction.php");
        exit();
    } catch (Exception $e) {
        // Set session gagal
        $_SESSION['error'] = "Gagal menambahkan transaksi!";
        header("Location: create_transaction.php");
        exit();
    }
}

// Query untuk mengambil data akun dari tabel Account
$stmt_accounts = $pdo->query("SELECT account_id, account_name FROM Account");

// Query untuk mengambil data kategori dari tabel Category
$stmt_categories = $pdo->query("SELECT category_id, name FROM Category");

// Query untuk mendapatkan nilai ENUM dari kolom transaction_type
$stmt_enum = $pdo->query("SHOW COLUMNS FROM Transaction LIKE 'transaction_type'");
$row = $stmt_enum->fetch();
preg_match("/^enum\(\'(.*)\'\)$/", $row['Type'], $matches);
$enum_values = explode("','", $matches[1]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- Tambahkan ini -->
</head>
<body>
<div class="container mt-5">
    <h1>Add Transaction</h1>

    <!-- Tampilkan SweetAlert jika ada pesan sukses atau error -->
    <?php if (isset($_SESSION['success'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '<?= $_SESSION['success']; ?>',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
        <?php unset($_SESSION['success']); // Hapus pesan setelah ditampilkan ?>
    <?php elseif (isset($_SESSION['error'])): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '<?= $_SESSION['error']; ?>',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
        <?php unset($_SESSION['error']); // Hapus pesan setelah ditampilkan ?>
    <?php endif; ?>

    <form action="create_transaction.php" method="POST">
        <div class="mb-3">
            <label for="account_id" class="form-label">Account</label>
            <select class="form-select" id="account_id" name="account_id" required>
                <option value="">Select Account</option>
                <?php while ($row = $stmt_accounts->fetch()) { ?>
                    <option value="<?= $row['account_id'] ?>"><?= htmlspecialchars($row['account_name']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" required>
        </div>
        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" class="form-control" id="amount" name="amount" required>
        </div>
        <div class="mb-3">
            <label for="transaction_type" class="form-label">Transaction Type</label>
            <select class="form-select" id="transaction_type" name="transaction_type" required>
                <option value="">Select Type</option>
                <?php foreach ($enum_values as $value) { ?>
                    <option value="<?= $value ?>"><?= ucfirst($value) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="">Select Category</option>
                <?php while ($row = $stmt_categories->fetch()) { ?>
                    <option value="<?= $row['category_id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="transactions.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
