<?php
include 'db.php';

// Ambil budget_id jika disediakan
$budget_id = isset($_GET['id']) ? $_GET['id'] : null;

// Cek apakah form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_id = $_POST['category_id'];
    $amount = $_POST['amount'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Jika budget_id ada, lakukan UPDATE, jika tidak ada maka lakukan INSERT
    if ($budget_id) {
        // Query untuk update data anggaran
        $stmt = $pdo->prepare("UPDATE Budget SET category_id = ?, amount = ?, start_date = ?, end_date = ? WHERE budget_id = ?");
        $stmt->execute([$category_id, $amount, $start_date, $end_date, $budget_id]);
    } else {
        // Query untuk insert data anggaran baru
        $stmt = $pdo->prepare("INSERT INTO Budget (category_id, amount, start_date, end_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$category_id, $amount, $start_date, $end_date]);
    }

    header("Location: budgets.php");
    exit();
}

// Ambil data anggaran saat ini jika budget_id ada
if ($budget_id) {
    $stmt = $pdo->prepare("SELECT Budget.*, Category.name FROM Budget JOIN Category ON Budget.category_id = Category.category_id WHERE budget_id = ?");
    $stmt->execute([$budget_id]);
    $budget = $stmt->fetch();
} else {
    $budget = null;
}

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
    <title><?= $budget_id ? 'Edit' : 'Tambah' ?> Budget</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1><?= $budget_id ? 'Edit' : 'Tambah' ?> Budget</h1>
    <form action="<?= $budget_id ? "edit_budget.php?id=" . $budget_id : 'edit_budget.php' ?>" method="POST">
        <div class="mb-3">
            <label for="category_id" class="form-label">Categories</label>
            <select class="form-control" id="category_id" name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['category_id'] ?>" <?= $budget && $budget['category_id'] == $category['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" class="form-control" id="amount" name="amount" value="<?= $budget ? htmlspecialchars($budget['amount']) : '' ?>" required>
        </div>
        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" class="form-control" id="start_date" name="start_date" value="<?= $budget ? htmlspecialchars($budget['start_date']) : '' ?>" required>
        </div>
        <div class="mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" class="form-control" id="end_date" name="end_date" value="<?= $budget ? htmlspecialchars($budget['end_date']) : '' ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="budgets.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
