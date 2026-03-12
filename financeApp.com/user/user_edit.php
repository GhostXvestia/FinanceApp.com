<?php
include 'db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare('SELECT * FROM User WHERE user_id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare('UPDATE User SET name = ?, email = ? WHERE user_id = ?');
    $stmt->execute([$name, $email, $id]);

    header('Location: user_index.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Edit User</h1>
        <form action="user_edit.php?id=<?= $user['user_id'] ?>" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= $user['name'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= $user['email'] ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="user_index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
