<?php
// Include file koneksi database
include 'db.php';
session_start(); // Tambahkan ini

// Ambil data kategori dari tabel Category
$stmt_categories = $pdo->prepare("SELECT category_id, name FROM Category");
$stmt_categories->execute();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_id = $_POST['category_id'];
    $amount = $_POST['amount'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Query untuk insert data ke tabel Budget
    $stmt = $pdo->prepare("INSERT INTO Budget (category_id, amount, start_date, end_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$category_id, $amount, $start_date, $end_date]);

    // Set session success message
    $_SESSION['success'] = "Budget berhasil ditambahkan!";
    header("Location: create_budget.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Budget</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container mt-5">
    <h1>Add Budget</h1>

    <!-- Tampilkan SweetAlert jika ada pesan sukses -->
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
    <?php endif; ?>

    <form action="create_budget.php" method="POST">
        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="">Categories Select</option>
                <?php while ($row = $stmt_categories->fetch()) { ?>
                    <option value="<?= $row['category_id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" class="form-control" id="amount" name="amount" required>
        </div>
        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" class="form-control" id="start_date" name="start_date" required>
        </div>
        <div class="mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" class="form-control" id="end_date" name="end_date" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="budgets.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
