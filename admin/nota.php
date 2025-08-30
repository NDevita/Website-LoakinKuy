<?php

session_start ();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Loakin Kuy</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- END nav -->
	<hr class="sidebar-divider">
<section class="konten">
	<div class="container">
	
<h2><center>Detail Faktur Rinci </center></h2>
<br>
<?php
$ambil=$koneksi->query("SELECT * FROM faktur JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
join faktur_rinci on faktur_rinci.kode_faktur=faktur.kode_faktur WHERE faktur_rinci.kode_faktur='$_GET[id]' ");

?>

<?php
$ambilll=$koneksi->query("SELECT * FROM faktur JOIN jasa_pembayaran on faktur.kode_jasa_pembayaran=jasa_pembayaran.kode_jasa_pembayaran WHERE faktur.kode_faktur='$_GET[id]' ");
$detailll=$ambilll->fetch_assoc();
?>
<?php
$ambilllll= $koneksi->query("SELECT * FROM faktur JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
						   WHERE faktur.kode_faktur='$_GET[id]'");
$detailllll = $ambilllll->fetch_assoc();
?>
<?php 
$ambill= $koneksi->query("SELECT * FROM faktur_rinci 
					JOIN pengiriman ON faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman 
					JOIN kota ON pengiriman.kode_kota_tujuan=kota.kode_kota
					JOIN jenis_pengiriman ON pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman
					JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim
					JOIN kategori ON pengiriman.kode_kategori=kategori.kode_kategori join pedagang on faktur_rinci.kode_pedagang=pedagang.kode_pedagang
						WHERE faktur_rinci.kode_faktur_rinci='$_GET[id]'");
					
$detaill = $ambill->fetch_assoc();
?>
<?php
$ambillll= $koneksi->query("SELECT * FROM faktur_rinci JOIN status_kirim on faktur_rinci.kode_SK= status_kirim.kode_SK
						   WHERE faktur_rinci.kode_faktur_rinci='$_GET[id]'");
$detaillll = $ambillll->fetch_assoc();
?>
<div class="row">
	<div class="col-md-6">
	<h3><strong>Pembelian</strong></h3>
<h4>  
Kode Nota			: <?php echo $_GET['id']; ?> <br>
Tanggal    			: <?php echo date("d F Y",strtotime($detaill['tanggal_rinci'])); ?> <br>
	</div>
	<div class="col-md-6">
		<h3><strong>Penjual</strong></h3>
	<h4>  
	Nama 			: <?php echo $detaill['nama_pedagang']; ?> <br>
	Alamat Lengkap	: <?php echo $detaill['alamat_pedagang'];?> <br>
	No HP 			: <?php echo $detaill['telepon_pedagang'];?> <br>	 </h4>
	</div>
</P>
</br>
</br>
<table class="table border-light text-white">
		<thead class="thead-primary">
		<tr>
			<th><center> No</th>
			<th><center> Penjual </th>
			<th><center> Barang </th>
			<th><center> Harga </th>
			<th><center> QTY </th>
			<th><center> Sub Harga</th> 
			<th><center> Jasa Kirim</th>
			<th><center> Jenis Pengiriman</th>
		</tr>
		</thead>
	<tbody>
	<?php $nomor=1;?>
	<?php $totalbelanja=0;?>
		<?php $ambil=$koneksi->query("SELECT * FROM transaksi_pembelian JOIN barang ON transaksi_pembelian.kode_barang=barang.kode_barang join faktur_rinci on transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci 
		join pedagang on barang.kode_pedagang=pedagang.kode_pedagang join pengiriman on faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman
		join jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman join jasa_kirim on jenis_pengiriman.kode_jasa_kirim = jasa_kirim.kode_jasa_kirim 
		WHERE faktur_rinci.kode_faktur_rinci='$_GET[id]' "); ?>
		<?php while($pecah=$ambil->fetch_assoc()){?>
		<tr>
			<td><center><?php echo $nomor ?></td>
			<td><center><?php echo $pecah['nama_pedagang']; ?></td>
			<td><center><?php echo $pecah['nama_barang']; ?></td>
			<td><center><?php echo number_format ($pecah['harga_barang']); ?></td>
			<td><center><?php echo $pecah['QTY_barang']; ?></td>
			<td><center><?php echo number_format ($pecah['harga_barang']*$pecah['QTY_barang']);?></td>	
			<td><center><?php echo $pecah['nama_jasa_kirim'];?></td>
			<td><center><?php echo $pecah['nama_jenis_pengiriman'];?></td>
		</tr>
		<?php $nomor++; ?>
		<?php $totalbelanja+=($pecah['harga_barang']*$pecah['QTY_barang']); ?>
		<?php } ?>
	</tbody>
	<tfoot>
		<tr>
			<th colspan="5"> Total Belanja </th>
			<th>Rp. <?php echo number_format ($totalbelanja) ?>
		</tr>
		<tr>
			<th colspan="5"> Biaya Pengiriman</th>
			<th>Rp. <?php echo number_format ($detaill["Tarif_Pengiriman"]); ?>
		</tr>
		<tr>
			<th colspan="5"> Total Bayar</th>
			<th>Rp. <?php echo number_format ($detaill["Tarif_Pengiriman"] + $totalbelanja ); ?>
		</tr>
</table>
	</div>
</section>
</body>
</html>