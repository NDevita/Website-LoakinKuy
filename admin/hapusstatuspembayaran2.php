<?php
$ambil=$koneksi->query("SELECT*FROM status_bayar WHERE kode_SB='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM status_bayar WHERE kode_SB='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=statuspembayaran2';</script>";
?>