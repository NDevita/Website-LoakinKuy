<?php
$ambil=$koneksi->query("SELECT*FROM jenis_pembayaran WHERE kode_jenis_pembayaran='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM jenis_pembayaran WHERE kode_jenis_pembayaran='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=jenispembayaran2';</script>";
?>