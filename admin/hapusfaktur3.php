<?php
$ambil=$koneksi->query("SELECT*FROM faktur_rinci WHERE kode_faktur_rinci='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM faktur_rinci WHERE kode_faktur_rinci='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index3.php?halaman=faktur3';</script>";
?>