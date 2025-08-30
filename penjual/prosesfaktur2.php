<?php
include 'koneksi.php'; 
if(isset($_POST['ubah']))
{
	$dulu = $_POST['dulu'];
	$kirim= $_POST['kirim'];
	$transfer= $_POST['transfer'];
	$resi= $_POST['resi'];
	$hasil=$koneksi->query("UPDATE `faktur_rinci` SET `kode_status_transfer` = '$transfer', `kode_SK` = '$kirim' WHERE `faktur_rinci`.`kode_faktur_rinci` = '$dulu'; ");
	echo "<script>alert('Status Pengiriman Sukses Diupdate');</script>";
	echo "<script>location='index2.php?halaman=faktur2';</script>";

}?>