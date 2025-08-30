<?php
session_start();
require_once("koneksi.php");
$kode_faktur = isset($_GET['id']) ? $_GET['id'] : '';
$sql = "SELECT * FROM faktur JOIN pembeli ON faktur.kode_pembeli=pembeli.kode_pembeli JOIN jasa_pembayaran ON faktur.kode_jasa_pembayaran=jasa_pembayaran.kode_jasa_pembayaran JOIN status_bayar ON faktur.kode_SB=status_bayar.kode_SB";

$hasil=mysqli_query($koneksi, $sql);
if (mysqli_num_rows($hasil) > 0) 
{
	while ($data=mysqli_fetch_array($hasil))
	{
		$sql=$koneksi->query("UPDATE faktur SET kode_SB='SB8' WHERE kode_faktur='$kode_faktur'");
		$sql=$koneksi->query("UPDATE faktur_rinci SET kode_SK='SK04', kode_status_transfer='S03' WHERE faktur_rinci.kode_faktur='$kode_faktur'");
		echo "<script>alert('Batalkan Pesanan');location='pembayarann.php';</script>";
	}
}
else
{
	echo "<script>alert('Proses gagal');  location='pembayarann.php';</script>";
}
?>