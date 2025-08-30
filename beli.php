
<?php
include 'koneksi.php';
session_start();
$id_menu = $_GET['id'];
$ambil=$koneksi->query("SELECT * FROM barang WHERE kode_barang='$id_menu'");
$pecah=$ambil->fetch_assoc();
if(isset($_SESSION['keranjang'][$id_menu]))
{
	$_SESSION['keranjang'][$id_menu]+=1;
	if($_SESSION['keranjang'][$id_menu]>$pecah['stok'])
	{
		$_SESSION['keranjang'][$id_menu]-=1;
		echo "<script>alert('Stok barang ini telah maksimum dikeranjang');</script>";
		echo "<script>location='index1.php';</script>";
	}
	else
	{
		echo "<script>alert('Barang telah masuk keranjang');</script>";
		echo "<script>location='keranjang.php';</script>";
	}
}
else
{
	$_SESSION['keranjang'][$id_menu]=1;
	echo "<script>alert('Barang telah masuk keranjang');</script>";
	echo "<script>location='keranjang.php';</script>";
}
?>