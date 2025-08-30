<?php
session_start ();
include 'koneksi.php';

if(empty($_SESSION["pembeli"]) OR !isset($_SESSION["pembeli"]))
{
		echo "<script>alert(' silahkan login dahulu ^-^');</script>";
		echo "<script>location='login.php';</script>";
		exit();
}
?>
<!DOCTYPE html>
<html>
	<head>
    <title>LOAKIN KUY - RIWAYAT BELANJA</title>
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
			  <li class="nav-item cta cta-colored"><a href="akun.php" class="nav-link"><span class="icon-user"></span></a></li>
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
		
<h4 class="text-center mb-4">Riwayat Belanja <?php echo $_SESSION["pembeli"]["nama_pembeli"]?></h4>
<div class="col-md-12">
 	<div class="col-md-12">
	<div class="table-wrap">
			</div>
		</div>

		<table class="table">
				<tr>
					<th><center>No</th>
					<th><center>Kode Faktur Beli</th>
					<th><center>Kode Faktur Rinci</th>
					<th><center>Tanggal</th>
					<th><center>Penjual</th>
					<th><center>Jasa Kirim</th>
					<th><center>Jenis Pengiriman</th>
					<th><center>Kategori</th>
					<th><center>SUb Harga</th>
					<th><center>Status Kirim</th>
					<th><center>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php $nomor=1;?>
				<?php
					//mendapatkan id pelanggan yg login dari session
					$id_customer = $_SESSION["pembeli"]["kode_pembeli"];
					$ambil = $koneksi->query("SELECT * FROM faktur JOIN jasa_pembayaran ON faktur.kode_jasa_pembayaran = jasa_pembayaran.kode_jasa_pembayaran
											JOIN jenis_pembayaran ON jasa_pembayaran.kode_jenis_pembayaran=jenis_pembayaran.kode_jenis_pembayaran
											JOIN status_bayar ON faktur.kode_SB = status_bayar.kode_SB join faktur_rinci on faktur_rinci.kode_faktur=faktur.kode_faktur 
											JOIN status_kirim ON faktur_rinci.kode_SK = status_kirim.kode_SK join pedagang on faktur_rinci.kode_pedagang=pedagang.kode_pedagang 
										    join pengiriman on faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman join kategori on pengiriman.kode_kategori=kategori.kode_kategori
											join jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman join jasa_kirim on jenis_pengiriman.kode_jasa_kirim = jasa_kirim.kode_jasa_kirim
											WHERE kode_pembeli='$id_customer'");
					
					while ($pecah = $ambil->fetch_assoc()) {
				?>
				
				<tr>
					<td><?php echo $nomor;?></td>
					<td><?php echo $pecah["kode_faktur"]; ?></td>
					<td><?php echo $pecah["kode_faktur_rinci"]; ?></td>
					<td><?php echo date("d F Y",strtotime($pecah["tanggal_rinci"])); ?></td>
					<td><?php echo $pecah["nama_pedagang"]; ?></td>
					<td><?php echo $pecah['nama_jasa_kirim'];?></td>
					<td><?php echo $pecah['nama_jenis_pengiriman'];?></td>
					<td><?php echo $pecah['nama_kategori'];?></td>
					<td><?php echo $pecah['total_rinci'];?></td>
					<td><?php echo $pecah["ket_SK"]; ?></td>
					<td>
					
						
						
						<?php if($pecah['keterangan_SB']=="Sudah Bayar" AND $pecah['ket_SK']=="Komplain" OR $pecah['ket_SK']=="Barang Diterima"): ?>
							<a href="fakturr.php?id=<?php echo $pecah["kode_faktur_rinci"]; ?>" class="btn btn-info">Faktur</a>
							<?php elseif($pecah['keterangan_SB']=="Sudah Bayar" AND $pecah['ket_SK']=="Sudah Dikirim" ): ?>
								<a href="fakturr.php?id=<?php echo $pecah["kode_faktur_rinci"]; ?>" class="btn btn-info">Faktur</a>
						<a href="terima.php?id=<?php echo $pecah["kode_faktur_rinci"]; ?>" class="btn btn-primary">Barang Diterima</a>
						<a href="komplain.php?id=<?php echo $pecah["kode_faktur"]; ?> && kode_faktur_rinci=<?php echo $pecah["kode_faktur_rinci"]; ?>" class="btn btn-danger">Komplain</a>
						<?php endif ?>
						<?php if($pecah['kode_SK']=="SK08" AND $pecah['rating']=="0"): ?>
						<a href="barang_diterima.php?id=<?php echo $pecah["kode_faktur"]; ?> && kode_faktur_rinci=<?php echo $pecah["kode_faktur_rinci"]; ?>" class="btn btn-success">Penilaian Anda</a>
						
						<?php endif ?>

					</td>
				</tr>
				<?php $nomor++; ?>
				<?php } ?>
			</tbody>
		</table>

	</div>
</section>
	</body>
</html>