<?php
include 'db.php';

$id = $_GET['id'];

// Ambil data account
$stmt = $pdo->prepare('SELECT * FROM Account WHERE account_id = ?');
$stmt->execute([$id]);
$account = $stmt->fetch();

// Ambil data user untuk dropdown
$users = $pdo->query('SELECT * FROM User')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $account_name = $_POST['account_name'];
    $user_id = $_POST['user_id'];
    $balance = $_POST['balance'];
    $account_type = $_POST['account_type'];

    $stmt = $pdo->prepare('UPDATE Account SET account_name = ?, user_id = ?, balance = ?, account_type = ? WHERE account_id = ?');
    $stmt->execute([$account_name, $user_id, $balance, $account_type, $id]);

    header('Location: account_index.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Edit Account</h1>
        <form action="account_edit.php?id=<?= $account['account_id'] ?>" method="POST">
            <div class="mb-3">
                <label for="account_name" class="form-label">Account Name</label>
                <input type="text" class="form-control" id="account_name" name="account_name" value="<?= $account['account_name'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="user_id" class="form-label">User</label>
                <select class="form-control" id="user_id" name="user_id" required>
                    <?php foreach ($users as $user) : ?>
                        <option value="<?= $user['user_id'] ?>" <?= $user['user_id'] == $account['user_id'] ? 'selected' : '' ?>>
                            <?= $user['name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="balance" class="form-label">Balance</label>
                <input type="number" class="form-control" id="balance" name="balance" step="0.01" value="<?= $account['balance'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="account_type" class="form-label">Account Type</label>
                <select class="form-control" id="account_type" name="account_type" required>
                    <option value="savings" <?= $account['account_type'] == 'savings' ? 'selected' : '' ?>>Savings</option>
                    <option value="checking" <?= $account['account_type'] == 'checking' ? 'selected' : '' ?>>Checking</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="account_index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
