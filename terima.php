<?php
session_start();
require_once("koneksi.php");
//echo "<script>alert('Ubah Status Menjadi (Sudah Bayar)?')</script>";
$id_faktur_rinci = isset($_GET['id']) ? $_GET['id'] : '';
$ambil=$koneksi->query("SELECT * FROM faktur_rinci JOIN faktur ON faktur_rinci.kode_faktur=faktur.kode_faktur JOIN status_kirim ON faktur_rinci.kode_SK=status_kirim.kode_SK JOIN pengiriman ON faktur_rinci.kode_pengiriman =pengiriman.kode_pengiriman JOIN status_transfer_penjual ON faktur_rinci.kode_status_transfer=status_transfer_penjual.kode_status_transfer JOIN pedagang ON faktur_rinci.kode_pedagang=pedagang.kode_pedagang");
$pecah=$ambil->fetch_assoc();
$sql = "SELECT * FROM faktur_rinci JOIN faktur ON faktur_rinci.kode_faktur=faktur.kode_faktur JOIN status_kirim ON faktur_rinci.kode_SK=status_kirim.kode_SK JOIN pengiriman ON faktur_rinci.kode_pengiriman =pengiriman.kode_pengiriman JOIN status_transfer_penjual ON faktur_rinci.kode_status_transfer=status_transfer_penjual.kode_status_transfer JOIN pedagang ON faktur_rinci.kode_pedagang=pedagang.kode_pedagang";
$hasil=mysqli_query($koneksi, $sql);
if (mysqli_num_rows($hasil) > 0) 
{
	while ($data=mysqli_fetch_array($hasil))
	{
		$sql=$koneksi->query("UPDATE faktur_rinci SET kode_SK='SK08'  WHERE faktur_rinci.kode_faktur_rinci='$id_faktur_rinci'");
		echo "<script>alert('Barang/Produk Sudah di Terima');location='riwayat.php';</script>";
	}
}
else
{
	//echo "<script>alert('Proses gagal'); location='index2.php?halaman=nota2';</script>";
}
?>