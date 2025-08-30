<?php
include 'koneksi.php'; 
if(isset($_POST['ubah']))
{
	$dulu = $_POST['dulu'];
	$bayar= $_POST['bayar'];
	$hasil=$koneksi->query("UPDATE `faktur_rinci` SET `kode_status_order` = '$bayar' WHERE `faktur_rinci`.`kode_faktur` = '$dulu'; ");
	echo "<script>alert('Status Pengiriman Sukses Diupdate');</script>";
	echo "<script>location='index3.php?halaman=faktur3';</script>";

}?>