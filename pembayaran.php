<?php
	session_start();
	include 'koneksi.php';

	if(!isset($_SESSION["pembeli"]))
	{
		echo "<script>alert('Silahkan Login');</script>";
		echo "<script>location='login.php';</script>";
	}

	
?>

<?php
$idpem = $_GET["id"];
$ambil=$koneksi->query("SELECT * FROM faktur JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
 JOIN status_bayar ON faktur.kode_SB=status_bayar.kode_SB join faktur_rinci on faktur_rinci.kode_faktur=faktur.kode_faktur join pengiriman on faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman WHERE faktur.kode_faktur='$_GET[id]' ");
$detail=$ambil->fetch_assoc();
$ambill= $koneksi->query("SELECT * FROM faktur_rinci 
					JOIN pengiriman ON faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman 
					JOIN kota ON pengiriman.kode_kota_tujuan=kota.kode_kota
					JOIN jenis_pengiriman ON pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman
					JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim
					JOIN kategori ON pengiriman.kode_kategori=kategori.kode_kategori
						WHERE faktur_rinci.kode_faktur='$_GET[id]'");
					
$detaill = $ambill->fetch_assoc();
?>
<!--/. <pre><?php print_r($detail) ?></pre> -->

<!-- if pembeli != yg login THEN dilarikan ke riwayat.php -->
<!-- pembeli harus yg login -->
<?php 
	//mendapatkan id pelanggan yg beli
	$id_beli = $detail["kode_pembeli"];

	//mendapatkan id yg login
	$id_login = $_SESSION["pembeli"]["kode_pembeli"];

	if ($id_beli!==$id_login) 
	{
		echo "<script>alert('Maaf, anda tidak dapat mengakses data orang lain');</script>";
		echo "<script>location='riwayat.php'</script>";
		exit();
	}
?>


<!DOCTYPE html>
<html>
		<head>
    <title>LOAKIN KUY - KONFIRMASI PEMBAYARAN</title>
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
	          <li class="nav-item cta cta-colored"><a href="chakeoutt.php" class="nav-link"><span class="icon-shopping_cart"></span></a></li>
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
	<div class="container" >
		<h2>Konfirmasi Pembayaran</h2>
		<p>Kirim bukti pembayaran anda disini!</p>
		<div class="alert alert-info">Total tagihan Anda :<strong> Rp. <?php echo number_format($detail["total_bayarF"]) ?></strong>
		<?php
		$ambilll=$koneksi->query("SELECT * FROM faktur JOIN jasa_pembayaran on faktur.kode_jasa_pembayaran=jasa_pembayaran.kode_jasa_pembayaran WHERE faktur.kode_faktur='$_GET[id]' ");
		$detailll=$ambilll->fetch_assoc();
		?>
			<?php if (empty($detail["info"])): ?>
			<div class="row">
				<div class="col-md-7">
						<p>Silahkan melakukan pembayaran Ke </br>
						<strong><?php echo $detailll['nama_jasa_pembayaran']; ?> : <?php echo $detailll['no_pembayaran']; ?> Loakin Kuy</strong></p>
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
		
		<form method="post" enctype="multipart/form-data">
			<div class="form-group">
				<label>Nama Pembeli</label>
				<input type="text" name="nama" class="form-control" readonly value ="<?php echo $_SESSION["pembeli"]["nama_pembeli"] ?>">
			</div>
			<div class="form-group">
				<label>Foto Bukti</label>
				<input type="file" name="bukti" class="form-control" required>
			</div>
			<button class="btn btn-primary" name="kirim">Kirim</button>
		</form>
		

	</div>

	<?php 
		if(isset($_POST["kirim"]))
		{
			$namabukti=$_FILES["bukti"]["name"];
			$lokasibukti=$_FILES["bukti"]["tmp_name"];
			$namafiks = date("YmdHis").$namabukti;
			move_uploaded_file($lokasibukti, "bukti_pembayaran/$namafiks");
			$tanggal = date("Y-m-d");

			$koneksi->query("UPDATE faktur SET bukti_pembayaran='$namafiks',tanggalF='$tanggal' WHERE kode_faktur='$idpem'");

			$koneksi->query("UPDATE faktur SET kode_SB='SB3' WHERE kode_faktur='$idpem'");
		
			//$koneksi->query("UPDATE faktur_rinci SET kode_SK='SP01' WHERE faktur_rinci.kode_faktur='$idpem'");
			echo "<script>alert('Terimakasih sudah melakukan pembayaran ');</script>";
			echo "<script>location='pembayarann.php';</script>";
		}
	?>

</body>
</html>