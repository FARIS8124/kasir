<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belanja Proses</title>
</head>

<body>
    <h1>TOTAL BELANJA</h1>
    <table border="1" cellpadding=3 cellspacing=0>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Total Bayar</th>
        </tr>
        <tr>
            <td>1</td>
            <td>1234567890</td>
            <td>Pulpen Pilot</td>
            <td><?php echo $_POST['jumlah'];?></td>
            <td><?php echo $_POST['jumlah']*5000;?></td>
        </tr>
    </table>

    <h3>Hitung Kembalian</h3>
    <form action="pembayaran-proses.php" method="post">
        <input type="text" name="jumlah_uang" id="" placeholder="Masukkan Jumlah Uang">
        <input type="hidden" name="total_belanja" value="<?php echo $_POST['jumlah']*5000;?>">
        <input type="submit" value="Hitung">
    </form>
</body>

</html>