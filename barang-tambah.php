<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assests/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <h1>TAMBAH BARANG</h1>
        <form action="barang-tambah-proses.php" method="post">
            <input class="form-control mb-2" type="text" name="kode" id="" placeholder="Kode Barang" required>
            <input class="form-control mb-2" type="text" name="nama" id="" placeholder="Nama Barang" required>
            <input class="form-control mb-2" type="number" name="stok" id="" placeholder="Stok Barang" required>
            <input class="form-control mb-2" type="number" name="harga" id="" placeholder="Harga Barang" required>
            <input class="btn btn-primary " type="submit" value="Simpan">
        </form>
    </div>
</body>

</html>