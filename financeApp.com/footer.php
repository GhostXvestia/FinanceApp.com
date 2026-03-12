<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Mengatur agar konten memenuhi layar dan footer di bawah */
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        /* Container utama menggunakan flex-grow untuk membuat halaman full height */
        .content {
            flex: 1;
        }

        /* Pastikan footer tetap di bawah */
        footer {
            background-color: #434343; /* Warna biru sesuai dengan tema home */
            color: white;
            padding: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Konten halaman -->
    <div class="content">
        <div class="container">
        </div>
    </div>

    <!-- Footer -->
    <footer>
        © 2024 Personal Finance. All rights reserved.
        Leo Rhamanata 
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
