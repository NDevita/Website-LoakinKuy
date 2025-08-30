<?php
$ambil=$koneksi->query("SELECT*FROM jenis_pengiriman WHERE kode_jenis_pengiriman='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM jenis_pengiriman WHERE kode_jenis_pengiriman='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=sistempengiriman2';</script>";
?>