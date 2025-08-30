<?php
session_start();
require_once("koneksi.php"); 
$dulu = $_GET['dulu'];
$bayar= $_GET['bayar'];
$sql = "SELECT * FROM faktur JOIN pembeli ON faktur.kode_pembeli=pembeli.kode_pembeli";
$hasil=mysqli_query($koneksi, $sql);
if(mysqli_num_rows($hasil)>0)
{
	while($data=mysqli_fetch_array($hasil))
	{
	if($bayar=="Pembayaran Diterima" AND 'kode_status_order'=="01")
	{
	$sql=$koneksi->query("UPDATE faktur SET kode_SB='$bayar' WHERE kode_faktur='$dulu'");
	echo "<script>alert('Status Pembayaran Diubah')</script>";
	}
	else
	{
	$sql=$koneksi->query("UPDATE faktur SET kode_SB='$bayar' WHERE kode_faktur='$dulu'");
	echo "<script>alert('Status Pembayaran Dibatalkan')</script>";
	}
	echo "<script>alert('Status Pembayaran Sukses Diupdate');</script>";
	echo "<script>location='index2.php?halaman=nota2';</script>";
	}

}?>