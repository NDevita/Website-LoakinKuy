<?php
$ambil=$koneksi->query("SELECT*FROM jenis_barang WHERE kode_jenis='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM jenis_barang WHERE kode_jenis='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index3.php?halaman=jenisbarang3';</script>";
?>