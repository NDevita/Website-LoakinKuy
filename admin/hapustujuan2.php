<?php
$ambil=$koneksi->query("SELECT*FROM  kota_tujuan WHERE  kode_kota_tujuan='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM kota_tujuan WHERE  kode_kota_tujuan='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=tujuan2';</script>";
?>