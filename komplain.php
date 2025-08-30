<?php
	session_start ();
	include 'koneksi.php';

	if(!isset($_SESSION["pembeli"]))
	{
		echo "<script>alert('Silahkan Login');</script>";
		echo "<script>location='login.php';</script>";
	}

	//mendapatkan kode nota dari url
	$idpem = $_GET["id"];
	$kode_faktur_rinci=$_GET['kode_faktur_rinci'];
	$ambil = $koneksi->query("SELECT * FROM faktur JOIN pembeli on faktur.kode_pembeli = pembeli.kode_pembeli join faktur_rinci on faktur_rinci.kode_faktur=faktur.kode_faktur join status_transfer_penjual ON faktur_rinci.kode_status_transfer=status_transfer_penjual.kode_status_transfer WHERE faktur_rinci.kode_faktur='$idpem'");
	$detpem = $ambil->fetch_assoc();

	//medapatkan id pembeli
	$id_cus = $detpem["kode_pembeli"];
	//mendapatka id yg login
	$id_log = $_SESSION["pembeli"]["kode_pembeli"];

	if ($id_log !== $id_cus) 
	{
		echo "<script>alert('Anda tidak diizinkan melihat data orang lain');</script>";
		echo "<script>location='riwayat.php';</script>";
	}
?>

<!DOCTYPE html>
<html>
			<head>
    <title>LOAKIN KUY -KOMPLAIN</title>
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

	<div class="container">
		<h3>Komplain Barang</h3>
			<div class="col-md-6">
			<div class="alert alert-info"> <strong>Silahkan Hubungi 089341447467 untuk Melakukan Retur Barang..</strong> 
			</div>
			</div>
			
			<div class="col-md-6">
				<form method="post" enctype="multipart/form-data">
						<div class="form-group">
				
						<div class="form-group">
				<label>Foto Bukti</label>
				<input type="file" name="bukti" class="form-control" required>
			</div>
			<label>Silahkan Berikan Komplain Anda</label>
							<textarea class="form-control" name="nilai" placeholder="Berikan Komplain Anda untuk Produk kami" rows="3" required></textarea>
						</div>

					<button class="btn btn-primary" name="konfirmasi">Konfirmasi</button>
					<a href="riwayat.php?id=<?php echo $detpem["kode_faktur"]; ?>" class="btn btn-success">Kembali</a>
				</form>
			</div>
		</div>
		<?php 
			if(isset($_POST["konfirmasi"]))
			{
				$namabukti=$_FILES["bukti"]["name"];
			$lokasibukti=$_FILES["bukti"]["tmp_name"];
			$namafiks = date("YmdHis").$namabukti;
			move_uploaded_file($lokasibukti, "bukti_pembayaran/$namafiks");

				$nilai =$_POST["nilai"];
				
				$koneksi->query("UPDATE faktur_rinci SET  rating='1', komplain='$nilai', kode_SK='SK06' WHERE faktur_rinci.kode_faktur_rinci='$kode_faktur_rinci'");
			
				echo "<script>alert('Terimakasih atas komplain anda :) ');</script>";
				echo "<script>location='riwayat.php';</script>";
			}
		?>
	</div>
</body>
</html>