<?php
include 'db.php';
session_start(); // Tambahkan session

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare('INSERT INTO User (name, email, password) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $password]);

        // Set session untuk pesan sukses
        $_SESSION['success'] = 'Pengguna baru berhasil ditambahkan!';
        header('Location: user_create.php');
        exit();
    } catch (Exception $e) {
        // Set session untuk pesan gagal
        $_SESSION['error'] = 'Gagal menambahkan pengguna baru!';
        header('Location: user_create.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- Tambahkan ini -->
</head>
<body>
    <div class="container mt-5">
        <h1>Add New User</h1>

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

        <form action="user_create.php" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="user_index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
