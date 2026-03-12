<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Personal Finance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            padding-left: 60px; /* Sesuaikan dengan lebar sidebar yang tertutup */
            overflow-x: hidden; /* Hindari scroll horizontal */
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }
        body.sidebar-expanded {
            padding-left: 250px; /* Sesuaikan dengan lebar sidebar yang terbuka */
        }
        /* Styling untuk sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 250px;
            background: linear-gradient(180deg, #000000, #434343); /* Ubah warna menjadi gradient hitam */
            padding-top: 20px;
            transition: all 0.3s ease;
        }
        .sidebar.closed {
            width: 60px;
        }
        /* Styling untuk link dalam sidebar */
        .sidebar .nav-link {
            color: #f8f9fa;
            margin: 10px 20px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover {
            background-color: #2980b9;
            color: #fff;
        }
        /* Styling untuk ikon dalam sidebar */
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 18px;
        }
        .sidebar.closed .nav-link i {
            margin-right: 0;
        }
        .sidebar.closed .nav-link span {
            display: none;
        }
        /* Warna untuk brand/logo */
        .sidebar .navbar-brand {
            color: #f8f9fa;
            font-size: 1.4rem;
            margin-bottom: 30px;
            padding: 0 20px;
            display: block;
            font-weight: bold;
        }
        .sidebar.closed .navbar-brand {
            font-size: 1.2rem;
            text-align: center;
        }
        /* Transition untuk hover yang lebih smooth */
        .sidebar .nav-link:hover i {
            transform: scale(1.2);
            color: #f8f9fa;
        }
        /* Toggle button */
        .toggle-btn {
            position: fixed;
            top: 20px;
            left: 15px;
            z-index: 100;
            background-color: #2980b9;
            color: #434343;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            padding: 10px 15px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .toggle-btn:hover {
            background-color: #434343;
        }
    </style>
</head>
<body>
    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
    <div class="sidebar closed" id="sidebar">
        <a class="navbar-brand px-3 mb-4" href="#">__</a>
        <ul class="navbar-nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="/financeApp.com/home.php">
                    <i class="fas fa-home"></i> <span>Home</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/financeApp.com/account/account_index.php">
                    <i class="fas fa-wallet"></i> <span>Account</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/financeApp.com/budget/budgets.php">
                    <i class="fas fa-piggy-bank"></i> <span>Budget</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/financeApp.com/category/categories.php">
                    <i class="fas fa-list"></i> <span>Category</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/financeApp.com/transaction/transactions.php">
                    <i class="fas fa-exchange-alt"></i> <span>Transaction</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/financeApp.com/user/user_index.php">
                    <i class="fas fa-users"></i> <span>User</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/financeApp.com/tentang/tentang.php">
                    <i class="fas fa-info-circle"></i> <span>About This Website</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/financeApp.com/logout.php">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const body = document.body;
            sidebar.classList.toggle('closed');
            body.classList.toggle('sidebar-expanded');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
