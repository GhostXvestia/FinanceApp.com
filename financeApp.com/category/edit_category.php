<?php
include 'db.php';

$category_id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $type = $_POST['type'];

    // Query untuk update data kategori
    $stmt = $pdo->prepare("UPDATE Category SET name = ?, type = ? WHERE category_id = ?");
    $stmt->execute([$name, $type, $category_id]);

    header("Location: categories.php");
    exit();
}

// Ambil data kategori saat ini
$stmt = $pdo->prepare("SELECT * FROM Category WHERE category_id = ?");
$stmt->execute([$category_id]);
$category = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Edit Categories</h1>
    <form action="edit_category.php?id=<?= $category['category_id']; ?>" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Name Categories</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= $category['name']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select class="form-select" id="type" name="type" required>
                <option value="income" <?= $category['type'] == 'income' ? 'selected' : ''; ?>>income</option>
                <option value="expense" <?= $category['type'] == 'expense' ? 'selected' : ''; ?>>expense</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="categories.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
