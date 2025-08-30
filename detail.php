<?php session_start(); ?>
<?php include 'koneksi.php'; ?>
<?php
$ID_Barang=$_GET["id"];
$ambil=$koneksi->query("SELECT *FROM barang WHERE kode_barang='$ID_Barang'");
$detail=$ambil->fetch_assoc();
 ?>
<!DOCTYPE html>
<html>
 <head>
    <title>LOAKIN KUY - DETAIL</title>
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
	      </div>
	   
	 
    <!-- END nav -->
	<hr class="sidebar-divider">
	<form action="pencarian.php" method="get" class="navbar-form navbar-right">
		<input type="text" class="form-control" name="keyword">
		<button class="btn btn-primary">Search</button>
	</form>
	</div>
	 </div>
</nav>
<section class="konten">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<img src="foto_barang/<?php echo $detail["foto_barang"]; ?>"  width="400" alt="">
			<div class="col-md-6"></div>
			<h2><?php echo $detail["nama_barang"] ?></h2>
			<h2>Stok : <?php echo $detail["stok"] ?></h2>
			<h3>Deskripsi Barang : <?php echo $detail["deskripsi_barang"] ?></h3>
			<h2>Harga : Rp.<?php echo number_format($detail["harga_barang"]); ?></h2>			
			<form method="post">
				<div class="form-group">
					<div class="input-group">
					<input type="number" min="1" max='<?php echo $detail["stok"] ?>' class="form-control" name="qty">
					<div class="input-group-btn">
						<button class="btn btn-primary" name="beli">Beli</button>
					</div>
					</div>
				</div>
			</form>
							</div>	
			<?php
			if (isset($_POST["beli"]))
			{
				$qty=$_POST["qty"];
				$_SESSION["keranjang"][$ID_Barang]=$qty;
				
				echo "<script>alert('Produk telah dimasukkan ke keranjang');</script>";
				echo "<script>location='keranjang.php';</script>";
			}	
					
					
			?>
	</div>	
		
</section>
  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="js/jquery.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/bootstrap-datepicker.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>

</body>
</html>