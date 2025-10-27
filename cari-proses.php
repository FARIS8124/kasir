<?php session_start(); if (!isset($_SESSION['username'])) { header('location:login.php'); exit; } include 'lib/koneksi.php'; if (!isset($_GET['kode']) || empty(trim($_GET['kode']))) { echo '<script>alert("⚠ Field pencarian tidak boleh kosong!"); window.location.href="cari-barang.php";</script>'; exit; } $kode = $_GET['kode']; $sql = "SELECT * FROM barang WHERE kode ='$kode'"; $result = mysqli_query($conn, $sql); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian</title>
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

    a {
        display: inline-block;
        margin-bottom: 15px;
        color: #0d6efd;
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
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
    }

    table td {
        text-align: center;
        vertical-align: middle;
    }

    h3 {
        margin-top: 30px;
        text-align: center;
        font-weight: bold;
        color: #333;
    }

    form.belanja-form {
        max-width: 400px;
        margin: 20px auto;
        padding: 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    form.belanja-form input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    form.belanja-form input[type="submit"] {
        width: 100%;
        padding: 10px;
        background: #0d6efd;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
    }

    form.belanja-form input[type="submit"]:hover {
        background: #084298;
    }
    </style>
</head>

<body>
    <h2>Hasil Pencarian Barang ATK</h2> <a href="cari-barang.php">← Kembali ke Form Pencarian</a>
    <table class="table table-bordered table-striped">
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Total Bayar</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_array($result)) { echo "<tr> <td>$no</td> <td>{$row['kode']}</td> <td>{$row['nama']}</td> <td>{$row['stok']}</td> <td>{$row['harga']}</td> </tr>"; $no++; } ?>
    </table> <?php if ($_GET['kode'] == '1234567890') { ?> <h3>Input Jumlah Barang</h3>
    <form action="belanja-proses.php" method="post" class="belanja-form"> <input type="hidden" name="kode"
            value="<?php echo $_GET['kode']; ?>"> <input type="text" name="jumlah" placeholder="Jumlah Barang"> <input
            type="submit" value="Hitung"> </form> <?php } ?>
</body>

</html>