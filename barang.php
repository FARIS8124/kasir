<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang</title>
    <link rel="stylesheet" href="asset/css/bootstrap.min.css">
    <style>
    body {
        background: #f8f9fa;
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    nav {
        margin-bottom: 30px;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #0d6efd;
        font-weight: bold;
    }

    table {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    table th {
        background: #0d6efd;
        color: #fff;
        text-align: center;
        vertical-align: middle;
    }

    table td {
        text-align: center;
        vertical-align: middle;
    }

    .btn {
        border-radius: 6px;
        font-weight: bold;
    }

    .btn-warning {
        color: #fff;
    }

    .btn-danger {
        color: #fff;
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
                    <a class="nav-link" href="barang.php">barang</a>
                    <a class="nav-link text-danger" href="login.php">LOGOUT</a>
                </div>
            </div>
        </div>
    </nav>

    <h2>Daftar Barang</h2>
    <a class="btn btn-info mb-2 float-end" href="barang-tambah.php">Tambah
        Barang</a>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Total Bayar</th>
            <th>Aksi</th>
        </tr>
        <?php
        include 'lib/koneksi.php';
        $sql = "SELECT * FROM `barang`";
        $result = mysqli_query($conn, $sql);
        $no = 1;
        while ($row = mysqli_fetch_array($result)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['kode']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['stok']; ?></td>
            <td><?php echo $row['harga']; ?></td>
            <td>
                <a class="btn btn-warning btn-sm" href="barang-edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a class="btn btn-danger btn-sm" href="barang-delete.php?id=<?php echo $row['id']; ?>"
                    onclick="return confirm('Yakin ingin menghapus barang ini?');">Delete</a>

            </td>
        </tr>
        <?php
        }
        ?>
    </table>

</body>

</html>