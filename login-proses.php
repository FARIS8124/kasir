<?php
if ($_POST['username']== "admin" && $_POST['password'] == "admin123") {
    //echo "Login Berhasil";
    session_start();
    $_SESSION['username'] = $_POST['username']; 
    header('location:cari-barang.php');

}
else{
    //echo "Login Gagal";
    header('location:login.php');
}
?>