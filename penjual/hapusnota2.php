<?php
$ambil=$koneksi->query("SELECT*FROM faktur WHERE kode_faktur='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM faktur WHERE kode_faktur='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=nota2';</script>";
?>