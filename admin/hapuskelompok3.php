<?php
$ambil=$koneksi->query("SELECT*FROM kelompok_barang WHERE kode_kelompok='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM kelompok_barang WHERE kode_kelompok='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index3.php?halaman=kelompokbarang3';</script>";
?>