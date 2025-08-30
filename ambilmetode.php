<?php 
	require_once "koneksi.php";

$kode_jenis_pembayaran = $_POST['kode_jenis_pembayaran'];

$sql = mysqli_query($koneksi, "SELECT * FROM jasa_pembayaran WHERE kode_jenis_pembayaran = '$kode_jenis_pembayaran' ");
echo '<option>Pilih Metode Pembayaran</option>';
while ($row = mysqli_fetch_array($sql)) {
	echo '<option value="'.$row['kode_jasa_pembayaran'].'">'.$row['nama_jasa_pembayaran'].'</option>';
}

?>

