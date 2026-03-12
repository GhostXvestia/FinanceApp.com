<?php
include 'db.php';

// Ambil transaction_id jika disediakan
$transaction_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $account_id = $_POST['account_id'];
    $date = $_POST['date'];
    $amount = $_POST['amount'];
    $transaction_type = $_POST['transaction_type'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];

    // Jika transaction_id ada, lakukan UPDATE, jika tidak ada maka lakukan INSERT
    if ($transaction_id) {
        // Query untuk update data transaksi
        $stmt = $pdo->prepare("UPDATE Transaction SET account_id = ?, date = ?, amount = ?, transaction_type = ?, category_id = ?, description = ? WHERE transaction_id = ?");
        $stmt->execute([$account_id, $date, $amount, $transaction_type, $category_id, $description, $transaction_id]);
    } else {
        // Query untuk insert data transaksi baru
        $stmt = $pdo->prepare("INSERT INTO Transaction (account_id, date, amount, transaction_type, category_id, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$account_id, $date, $amount, $transaction_type, $category_id, $description]);
    }

    header("Location: transactions.php");
    exit();
}

// Ambil data transaksi saat ini jika transaction_id ada
if ($transaction_id) {
    $stmt = $pdo->prepare("SELECT Transaction.*, Account.account_name, Category.name 
                           FROM Transaction 
                           JOIN Account ON Transaction.account_id = Account.account_id 
                           JOIN Category ON Transaction.category_id = Category.category_id 
                           WHERE transaction_id = ?");
    $stmt->execute([$transaction_id]);
    $transaction = $stmt->fetch();
} else {
    $transaction = null;
}

// Ambil semua akun untuk dropdown
$accounts_stmt = $pdo->prepare("SELECT * FROM Account");
$accounts_stmt->execute();
$accounts = $accounts_stmt->fetchAll();

// Ambil semua kategori untuk dropdown
$categories_stmt = $pdo->prepare("SELECT * FROM Category");
$categories_stmt->execute();
$categories = $categories_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $transaction_id ? 'Edit' : 'Tambah' ?> Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1><?= $transaction_id ? 'Edit' : 'Tambah' ?> Transaction</h1>
    <form action="<?= $transaction_id ? "edit_transaction.php?id=" . $transaction_id : 'edit_transaction.php' ?>" method="POST">
        <div class="mb-3">
            <label for="account_id" class="form-label">Account</label>
            <select class="form-select" id="account_id" name="account_id" required>
                <?php foreach ($accounts as $account): ?>
                    <option value="<?= $account['account_id'] ?>" <?= $transaction && $transaction['account_id'] == $account['account_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($account['account_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" value="<?= $transaction ? htmlspecialchars($transaction['date']) : '' ?>" required>
        </div>
        <div class="mb-3">
            <label for="amount" class="form-label">amount</label>
            <input type="number" class="form-control" id="amount" name="amount" value="<?= $transaction ? htmlspecialchars($transaction['amount']) : '' ?>" required>
        </div>
        <div class="mb-3">
            <label for="transaction_type" class="form-label">Transaction Type</label>
            <select class="form-select" id="transaction_type" name="transaction_type" required>
                <option value="income" <?= $transaction && $transaction['transaction_type'] == 'income' ? 'selected' : ''; ?>>income</option>
                <option value="expense" <?= $transaction && $transaction['transaction_type'] == 'expense' ? 'selected' : ''; ?>>expense</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Categories</label>
            <select class="form-select" id="category_id" name="category_id">
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['category_id'] ?>" <?= $transaction && $transaction['category_id'] == $category['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3"><?= $transaction ? htmlspecialchars($transaction['description']) : '' ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="transactions.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
