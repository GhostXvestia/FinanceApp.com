<?php
// Include file koneksi database
include 'db.php';
session_start(); // Tambahkan ini

// Ambil nilai enum dari database
$query = $pdo->query("SHOW COLUMNS FROM Category LIKE 'type'");
$row = $query->fetch(PDO::FETCH_ASSOC);
$typeEnum = $row['Type'];
preg_match("/^enum\(\'(.*)\'\)$/", $typeEnum, $matches);
$enumValues = explode("','", $matches[1]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $type = $_POST['type'];

    // Query untuk insert data ke tabel Category
    $stmt = $pdo->prepare("INSERT INTO Category (name, type) VALUES (?, ?)");
    $stmt->execute([$name, $type]);

    // Set session success message
    $_SESSION['success'] = "Kategori berhasil ditambahkan!";
    header("Location: create_category.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- Tambahkan ini -->
</head>
<body>
<div class="container mt-5">
    <h1>Add Categories</h1>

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

    <form action="create_category.php" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Categories Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select class="form-select" id="type" name="type" required>
                <?php foreach ($enumValues as $value): ?>
                    <option value="<?= $value ?>"><?= ucfirst($value) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="categories.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
