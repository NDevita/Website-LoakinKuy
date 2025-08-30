<?php
$ambil=$koneksi->query("SELECT*FROM jasa_pembayaran WHERE kode_jasa_pembayaran='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM jasa_pembayaran WHERE kode_jasa_pembayaran='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=jasapembayaran2';</script>";
?>