<?php 
	require_once "koneksi.php";

$jenis_barang = $_POST['jenis_barang'];

$sql = mysqli_query($koneksi, "SELECT * FROM kelompok_barang WHERE kode_jenis = '$jenis_barang' ");
echo '<option>Kelompok Barang</option>';
while ($row = mysqli_fetch_array($sql)) {
	echo '<option value="'.$row['kode_kelompok'].'">'.$row['nama_kelompok'].'</option>';
}

?>