<?php
session_start ();
//koneksi ke database
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
		<head>
    <title>LOAKIN KUY</title>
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
	          <li class="nav-item active"><a href="index2.php" class="nav-link">Home</a></li>
			  <?php if(isset($_SESSION["pedagang"])):?>
			  <li class="nav-item active"><a href="logout2.php" class="nav-link">Log Out</a></li>
			  <li class="nav-item active"><a href="tambahbarang3.php" class="nav-link">Tambah Barang</a></li>
			<?php else: ?>
			<li class="nav-item active"><a href="login2.php" class="nav-link">Login</a></li>
			<li class="nav-item active"><a href="register2.php" class="nav-link">Daftar</a></li>
			<?php endif ?>
	     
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

<!--konten-->
<section class="konten">
	<div class="container">
		<h1><center> Produk Kami </center></h1>
			<div class="row">
			<?php $ambil=$koneksi->query("SELECT * FROM barang "); ?>
			<?php while($perproduk=$ambil->fetch_assoc()){ ?>
			<div class="col-md-3">
			<div class="thumbnail">
				<img src="foto_barang/<?php echo $perproduk['foto_barang']; ?>" style="width:200x; height:150px;">
				<div class="caption">
					<h3> <?php echo $perproduk['nama_barang']; ?></h3>
					<h4>Stok : <?php echo $perproduk['stok']; ?></h4>
					<h5>Rp. <?php echo number_format($perproduk['harga_barang']); ?></h5>
						<a href="detail.php?id=<?php echo $perproduk['kode_barang']; ?>" class="btn btn-success">Detail</a>
				</div>
			</div>
			</div>
			<?php } ?>
			</div>
	</div>
</section>
</body>

</body>
</html>