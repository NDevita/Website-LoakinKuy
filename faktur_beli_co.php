<?php

session_start ();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>LOAKIN KUY - FAKTUR</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Amatic+SC:400,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>

<body>

 <div class="slider-item" style="background-image: url(images/);">
  <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="index.php">Loakin Kuy</a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item active"><a href="index1.php" class="nav-link">Home</a></li>
			  <li class="nav-item active"><a href="keranjang.php" class="nav-link">Keranjang</a></li>
			  <?php if(isset($_SESSION["pembeli"])):?>
			  <li class="nav-item active"><a href="logout.php" class="nav-link">Log Out</a></li>
			  <li class="nav-item active"><a href="Pembayarann.php" class="nav-link">Pembayaran</a></li>
			  <li class="nav-item active"><a href="riwayat.php" class="nav-link">Riwayat Belanja</a></li>
			<?php else: ?>
			<li class="nav-item active"><a href="login.php" class="nav-link">Login</a></li>
			<li class="nav-item active"><a href="register.php" class="nav-link">Daftar</a></li>
			<?php endif ?>
	          <li class="nav-item cta cta-colored"><a href="checkoutt.php" class="nav-link"><span class="icon-shopping_cart"></span></a></li>
	        </ul>
			<form action="pencarian.php" method="get" class="navbar-form navbar-right">
		<input type="text" class="form-control" name="keyword">
		<button class="btn btn-primary">Search</button>
	</form>
	      </div>
	    </div>
	  </nav>
    <!-- END nav -->
	<hr class="sidebar-divider">
<section class="konten">
	<div class="container">
	
<h2><center>Detail Faktur Beli </center></h2>
<br>
<?php
$ambil=$koneksi->query("SELECT * FROM faktur JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
 WHERE faktur.kode_faktur='$_GET[id]' ");
$detail=$ambil->fetch_assoc();
?>
<!--/. <pre><?php print_r($detail) ?></pre> -->

<!-- if pembeli != yg login THEN dilarikan ke riwayat.php -->
<!-- pembeli harus yg login -->
<?php 
	//mendapatkan id pelanggan yg beli
	//$id_beli = $detail["kode_pembeli"];

	//mendapatkan id yg login
	//$id_login = $_SESSION["pembeli"]["kode_pembeli"];

	//if ($id_beli!==$id_login) 
	//{
	//	echo "<script>alert('Maaf, anda tidak dapat mengakses data orang lain');</script>";
	//	echo "<script>location='riwayat.php';</script>";
	//	exit();
	//}
?>

<p>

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
					JOIN kategori ON pengiriman.kode_kategori=kategori.kode_kategori
						WHERE faktur_rinci.kode_faktur='$_GET[id]'");
					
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
Kode Nota			: <?php echo $detailll['kode_faktur']; ?> <br>
Tanggal    			: <?php echo date("d F Y",strtotime($detailll['tanggalF'])); ?> <br>
Jenis Pembayaran 	: <?php echo $detailll['nama_jasa_pembayaran'];?> <br> </h4>
	</div>
	<div class="col-md-6">
		<h3><strong>Pembeli</strong></h3>
	<h4>  
	Nama 			: <?php echo $detail['nama_pembeli']; ?> <br>
	Alamat Lengkap	: <?php echo $detail['alamat_pembeli'];?> <br>
	No HP 			: <?php echo $detail['telepon_pembeli'];?> <br>	 </h4>
</div>
	
</P>
</br>
</br>
<table class="table">
		<thead class="thead-primary">
		<tr>
			<th> No</th>
			<th> Penjual </th>
			<th> Barang </th>
			<th> Harga </th>
			<th> QTY </th>
			<th> Sub Harga</th> 
			<th> Jasa Kirim</th>
			<th> Jenis Pengiriman</th>
		</tr>
		</thead>
	<tbody>
	<?php $nomor=1;?>
	<?php $totalbelanja=0;?>
	<?php $totalongkir=0; ?>
		<?php $ambil=$koneksi->query("SELECT * FROM transaksi_pembelian JOIN barang ON transaksi_pembelian.kode_barang=barang.kode_barang 
		join faktur_rinci on transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci join pedagang on barang.kode_pedagang=pedagang.kode_pedagang 
		join pengiriman on faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman
		join jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman join jasa_kirim on jenis_pengiriman.kode_jasa_kirim = jasa_kirim.kode_jasa_kirim 
		WHERE faktur_rinci.kode_faktur='$_GET[id]' "); ?>
		<?php while($pecah=$ambil->fetch_assoc()){?>
		<tr>
			<td><?php echo $nomor ?></td>
			<td><?php echo $pecah['nama_pedagang']; ?></td>
			<td><?php echo $pecah['nama_barang']; ?></td>
			<td><?php echo number_format ($pecah['harga_barang']); ?></td>
			<td><?php echo $pecah['QTY_barang']; ?></td>
			<td><?php echo number_format ($pecah['harga_barang']*$pecah['QTY_barang']);?></td>	
			<td><?php echo $pecah['nama_jasa_kirim'];?></td>
			<td><?php echo $pecah['nama_jenis_pengiriman'];?></td>
		</tr>
		<?php $nomor++; ?>
		<?php $totalongkir += $pecah['Tarif_Pengiriman'];  ?>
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
			<th>Rp. <?php echo number_format ($totalongkir); ?>
		</tr>
		<tr>
			<th colspan="5"> Total Bayar</th>
			<th>Rp. <?php echo number_format ($totalongkir + $totalbelanja ); ?>
		</tr>
</table>
	</div>
    <?php if (empty($detail["info"])): ?>
			<div class="row">
				<div class="col-md-12">
					<div class="alert alert-info">
						<p>Silahkan melakukan pembayaran <strong>Rp. <?php echo number_format($totalongkir + $totalbelanja); ?></strong> ke</p>
						<strong><?php echo $detailll['nama_jasa_pembayaran']; ?> : <?php echo $detailll['no_pembayaran']; ?> </strong></p>
					</div>
				</div>
			</div>
<?php elseif (isset($detail["info"])): ?>
			<div class="row">
				<div class="col-md-7">
					<div class="alert alert-info">
						<?php echo $detail['info']; ?>
					</div>
				</div>
			</div>
<?php endif ?>
	</div>
	</div>
	<center><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='pembayarann.php'" data-toggle="tooltip" data-placement="top" title="Selanjutnya">
          Selanjutnya
          </button></center>
</section>
</body>
</html>