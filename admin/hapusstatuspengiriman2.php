<?php
$ambil=$koneksi->query("SELECT*FROM status_kirim WHERE kode_SK='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM status_kirim WHERE kode_SK='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=statuspengiriman2';</script>";
?>