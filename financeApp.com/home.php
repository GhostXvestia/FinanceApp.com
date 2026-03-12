<?php
session_start();
include 'db.php';

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Mendapatkan informasi pengguna dari database
$stmt_user = $pdo->prepare('SELECT name FROM User WHERE user_id = ?');
$stmt_user->execute([$_SESSION['user_id']]);
$user = $stmt_user->fetch();

// Cek apakah $user ada atau null
if (!$user) {
    echo "Error: Pengguna tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Personal Finance</title>

    <!-- Link Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        /* General styling */
        body {
            background: #f5f6fa;
            color: #333;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
        }

        /* Header styling */
        .header {
            background-color: #2f3640;
            color: #fff;
            padding: 20px;
            text-align: center;
            border-bottom: 5px solid #e1b12c;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .header h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 0;
        }

        /* Container styling */
        .container {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
        }

        /* Dashboard card styling */
        .dashboard {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }

        .card-custom {
            background: #fff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            padding: 30px;
            min-width: 250px;
            max-width: 300px;
            text-align: center;
            position: relative;
        }

        .card-custom i {
            font-size: 3rem;
            color: #2f3640;
            margin-bottom: 20px;
        }

        .card-custom h5 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .card-custom p {
            color: #7f8fa6;
        }

        .card-custom .btn {
            background-color: #e1b12c;
            color: #fff;
            margin-top: 10px;
            border-radius: 25px;
            padding: 10px 20px;
            transition: background-color 0.3s ease;
        }

        .card-custom .btn:hover {
            background-color: #d8a731;
        }

        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
        }

        /* Footer styling */
        footer {
            background-color: #2f3640;
            color: #fff;
            padding: 20px;
            text-align: center;
            width: 100%;
        }

        footer a {
            color: #e1b12c;
            text-decoration: none;
        }

        footer a:hover {
            color: #fff;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .card-custom {
                max-width: 100%;
                margin-bottom: 20px;
            }

            .header h1 {
                font-size: 2rem;
            }
        }
        /* General styling */
        body {
            background: url('#') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
        }

    </style>
</head>

<body>

    <div class="header">
        <h1>Finance Dashboard</h1>
        <p>Welcome, <?= htmlspecialchars($user['name']) ?>!</p>
    </div>

    <div class="container">
        <div class="dashboard">
            <!-- Total Akun -->
            <div class="card-custom">
                <i class="fas fa-wallet"></i>
                <h5>Total Accounts</h5>
                <p>View your account information and current balance.</p>
                <a href="account/account_index.php" class="btn">View Account</a>
            </div>
            <!-- Transaksi Terakhir -->
            <div class="card-custom">
                <i class="fas fa-exchange-alt"></i>
                <h5>Last Transaction</h5>
                <p>Keep track of your recent transactions.</p>
                <a href="transaction/transactions.php" class="btn">View Transaction</a>
            </div>
            <!-- Anggaran -->
            <div class="card-custom">
                <i class="fas fa-piggy-bank"></i>
                <h5>Budget</h5>
                <p>Manage a budget to keep your expenses in check.</p>
                <a href="budget/budgets.php" class="btn">Manage Budget</a>
            </div>
            <!-- Kategori -->
            <div class="card-custom">
                <i class="fas fa-list"></i>
                <h5>Category</h5>
                <p>Manage your transaction categories.</p>
                <a href="category/categories.php" class="btn">Manage Categories</a>
            </div>
            <!-- Tambah Transaksi -->
            <div class="card-custom">
                <i class="fas fa-plus-circle"></i>
                <h5>Add Transaction</h5>
                <p>Add a new transaction.</p>
                <a href="transaction/create_transaction.php" class="btn">Add Transaction</a>
            </div>
            <!-- Pengguna -->
            <div class="card-custom">
                <i class="fas fa-users"></i>
                <h5>User</h5>
                <p>View the list of users.</p>
                <a href="user/user_index.php" class="btn">View User</a>
            </div>
            <!-- Keluar -->
            <div class="card-custom">
                <i class="fas fa-sign-out-alt"></i>
                <h5>Logout</h5>
                <p>End your session safely.</p>
                <a href="logout.php" class="btn">Exit</a>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2024 Personal Finance. All rights reserved. | Leo Rhamanata |
            <a href="tentang/tentang.php">Privacy Policy</a> |
            <a href="tentang/tentang.php">About</a>
        </p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript to detect tab close and logout -->
    <!-- <script>
        window.addEventListener("beforeunload", function (e) {
            navigator.sendBeacon('logout.php');
        });
    </script> -->

</body>

</html>
