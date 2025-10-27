<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('location:login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Barang</title>
    <link rel="stylesheet" href="asset/css/bootstrap.css">
    <style>
    body {
        background: #f8f9fa;
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #0d6efd;
        font-weight: bold;
    }

    nav {
        margin-bottom: 30px;
    }

    form.search-form {
        max-width: 500px;
        margin: 20px auto;
        padding: 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    form.search-form input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    form.search-form input[type="submit"] {
        width: 100%;
        padding: 10px;
        background: #0d6efd;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
    }

    form.search-form input[type="submit"]:hover {
        background: #084298;
    }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-primary" href="#">YONO SHOP</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link active" aria-current="page" href="cari-barang.php">Transaksi</a>
                    <a class="nav-link" href="barang.php">Barang</a>
                    <a class="nav-link text-danger" href="login.php">LOGOUT</a>
                </div>
            </div>
        </div>
    </nav>

    <h2>Form Pencarian Barang</h2>

    <!-- Form Pencarian -->
    <form method="get" action="cari-proses.php" class="search-form">
        <input type="text" name="kode" placeholder="Masukkan nama atau kode barang">
        <input type="submit" value="Cari Barang">
    </form>
</body>

</html>