<?php
session_start();
require_once("koneksi.php");
echo "<script>alert('Ubah Status Menjadi (Ditolak)?')</script>";
$kode_faktur = isset($_GET['kode_faktur']) ? $_GET['kode_faktur'] : '';
$sql = "SELECT * FROM faktur JOIN pembeli ON faktur.kode_pembeli=pembeli.kode_pembeli";
$hasil=mysqli_query($koneksi, $sql);
if (mysqli_num_rows($hasil) > 0) 
{
	while ($data=mysqli_fetch_array($hasil))
	{
		$sql=$koneksi->query("UPDATE faktur SET kode_SB='SB4' WHERE kode_faktur='$kode_faktur'");
		$sql=$koneksi->query("UPDATE faktur_rinci SET kode_SK='SK04' WHERE faktur_rinci.kode_faktur='$kode_faktur'");
		echo "<script>alert('Status Pembayaran Ditolak');location='index2.php?halaman=nota2';</script>";
	}
}
else
{
	echo "<script>alert('Proses gagal');  location='index2.php?halaman=nota2';</script>";
}
?>