<?php
$ambil=$koneksi->query("SELECT*FROM diskon WHERE kode_diskon='$_GET[id]'");
$pecah=$ambil->fetch_assoc();

$koneksi->query("DELETE FROM diskon WHERE kode_diskon='$_GET[id]'");

echo "<script> alert('Data Berhasil Dihapus');</script>";
echo "<script> location='index2.php?halaman=diskon2';</script>";
?>