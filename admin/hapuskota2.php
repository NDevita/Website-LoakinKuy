<?php
$ambil=$koneksi->query("SELECT*FROM  kota WHERE  kode_kota='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM kota WHERE  kode_kota='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=kota2';</script>";
?>