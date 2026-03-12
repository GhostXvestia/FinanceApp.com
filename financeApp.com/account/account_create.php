<?php
include 'db.php';
session_start();

// Ambil data user untuk dropdown
$users = $pdo->query('SELECT * FROM User')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $account_name = $_POST['account_name'];
    $user_id = $_POST['user_id'];
    $balance = $_POST['balance'];
    $account_type = $_POST['account_type'];

    $stmt = $pdo->prepare('INSERT INTO Account (account_name, user_id, balance, account_type) VALUES (?, ?, ?, ?)');
    $stmt->execute([$account_name, $user_id, $balance, $account_type]);

    // Set success message and redirect
    $_SESSION['success'] = "Akun berhasil ditambahkan!";
    header('Location: account_create.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- Tambahkan SweetAlert -->
</head>
<body>
    <div class="container mt-5">
        <h1>Add New Account</h1>

        <!-- Tampilkan pesan sukses menggunakan SweetAlert -->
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

        <form action="account_create.php" method="POST">
            <div class="mb-3">
                <label for="account_name" class="form-label">Account Name</label>
                <input type="text" class="form-control" id="account_name" name="account_name" required>
            </div>
            <div class="mb-3">
                <label for="user_id" class="form-label">User</label>
                <select class="form-control" id="user_id" name="user_id" required>
                    <option value="">-- Select User --</option>
                    <?php foreach ($users as $user) : ?>
                        <option value="<?= $user['user_id'] ?>"><?= $user['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="balance" class="form-label">Balance</label>
                <input type="number" class="form-control" id="balance" name="balance" step="0.01" required>
            </div>
            <div class="mb-3">
                <label for="account_type" class="form-label">Account Type</label>
                <select class="form-control" id="account_type" name="account_type" required>
                    <option value="savings">Savings</option>
                    <option value="checking">Checking</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="account_index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
