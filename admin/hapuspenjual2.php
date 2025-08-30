<?php
$ambil=$koneksi->query("SELECT*FROM pedagang WHERE kode_pedagang='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM pedagang WHERE kode_pedagang='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=penjual2';</script>";
?>