<?php
include 'koneksi.php'; 
if(isset($_GET['ubah']))
{
	$dulu1 = $_GET['dulu'];
	$noresi=$_GET['resi'];
	$kirim = $_GET['kirim'];
	$hasil=$koneksi->query("UPDATE faktur_rinci,faktur SET kode_SK='$kirim', no_resi='$noresi' WHERE faktur_rinci.kode_faktur=faktur.kode_faktur and kode_faktur_rinci='$dulu1'");
	echo "<script>alert('Status Kirim Sukses Diupdate');</script>";
	echo "<script>location='index3.php?halaman=faktur3';</script>";

}?>