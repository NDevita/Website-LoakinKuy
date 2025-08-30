<?php
$ambil=$koneksi->query("SELECT*FROM status_transfer_penjual WHERE kode_status_transfer='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM status_transfer_penjual WHERE kode_status_transfer='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=statustransfer2';</script>";
?>