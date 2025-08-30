<?php
session_start();
require_once("koneksi.php");
echo "<script>alert('Ubah Status Menjadi (Sudah Bayar)?')</script>";
$kode_faktur = isset($_GET['kode_faktur']) ? $_GET['kode_faktur'] : '';
$sql = "SELECT * FROM faktur JOIN pembeli ON faktur.kode_pembeli=pembeli.kode_pembeli join faktur_rinci on faktur_rinci.kode_faktur=faktur.kode_faktur join status_transfer_penjual on faktur_rinci.kode_status_transfer=status_transfer_penjual.kode_status_transfer"; 
$hasil=mysqli_query($koneksi, $sql);
if (mysqli_num_rows($hasil) > 0) 
{
	while ($data=mysqli_fetch_array($hasil))
	{
		$sql=$koneksi->query("UPDATE faktur SET kode_SB='SB2' WHERE kode_faktur='$kode_faktur'");
		$sql=$koneksi->query("UPDATE faktur_rinci SET kode_SK='SP01',kode_status_transfer='S01', transfer_uang_penjual='$data[total_rinci]' WHERE faktur_rinci.kode_faktur='$kode_faktur'");
		echo "<script>alert('Status Pembayaran Diubah');location='index2.php?halaman=nota2';</script>";
	}
}
else
{
	echo "<script>alert('Proses gagal'); location='index2.php?halaman=nota2';</script>";
}
?>

		<!---->