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
		
<h4 class="text-center mb-4">Pembayaran <?php echo $_SESSION["pembeli"]["nama_pembeli"]?></h4>
<div class="col-md-12">
 	<div class="col-md-12">
	<div class="table-wrap">
			</div>
		</div>

		<table class="table">
				<tr>
					<th><center>No</th>
					<th><center>Kode Faktur Beli</th>
					<th><center>Tanggal Faktur Beli</th>
					<th><center>Status Pembayaran</th>
					<th><center>Metode Pembayaran</th>
					<th><center>Jenis Pembayaran</th>
					<th><center>No Pembayaran</th>
					<th><center>Rekening Pembayaran</th>
					<th><center>Total</th>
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
					  JOIN status_bayar ON faktur.kode_SB = status_bayar.kode_SB WHERE kode_pembeli='$id_customer'");
					while ($pecah = $ambil->fetch_assoc()) {
				?>
				
				<tr>
					<td><?php echo $nomor;?></td>
					<td><?php echo $pecah["kode_faktur"]; ?></td>
					<td><?php echo date("d F Y",strtotime($pecah["tanggalF"])); ?></td>
					<td><?php echo $pecah["keterangan_SB"]; ?></td>
					<td><?php echo $pecah['nama_jenis_pembayaran'] ?></td>
					<td><?php echo $pecah['nama_jasa_pembayaran'] ?></td>
					<td><?php echo $pecah['no_pembayaran'] ?></td>
					<td><?php echo $pecah['no_rekening'] ?></td>
					<td>Rp. <?php echo number_format($pecah['total_bayarF']); ?> </td>
					<td>
						

						<?php if ($pecah['keterangan_SB']=="Belum Bayar"): ?>
						<a href="pembayaran.php?id=<?php echo $pecah["kode_faktur"]; ?>" class="btn btn-success">Input Pembayaran</a>
						<a href="batal.php?id=<?php echo $pecah["kode_faktur"]; ?>" class="btn btn-warning">Batalkan Pesanan</a>

						
						<?php elseif(($pecah['keterangan_SB']=="Sudah Bayar" OR $pecah['keterangan_SB']=="Sedang Diverifikasi" )): ?>
							<a href="faktur.php?id=<?php echo $pecah["kode_faktur"]; ?>" class="btn btn-info">Faktur</a>
						<a href="lihatpembayaran.php?id=<?php echo $pecah["kode_faktur"]; ?>" class="btn btn-primary">Lihat Pembayaran</a>
						
	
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