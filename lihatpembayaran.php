<?php
	session_start ();
	include 'koneksi.php';

	//mendapatkan kode nota dari url
	$No_Nota = $_GET["id"];

	//mendapatkan data pembayaran berdasarkan kode nota
	$ambil = $koneksi->query("SELECT * FROM faktur INNER JOIN pembeli ON kode_faktur = '$No_Nota' AND faktur.kode_pembeli = pembeli.kode_pembeli
							JOIN status_bayar ON faktur.kode_SB = status_bayar.kode_SB");
	$detbay = $ambil->fetch_assoc();

	// echo "<pre>";
	// print_r($detbay);
	// echo "</pre>";

	//jika blum ad data pembyaran
	if ($detbay["keterangan_SB"]=="Belum Bayar" OR empty($detbay))
	{
		echo "<script>alert('Anda belum ada data pembayaran');</script>";
		echo "<script>location='riwayat.php';</script>";
		exit();
	}

	//jika customer yg bayar != login
	// echo "<pre>";
	// print_r($_SESSION);
	// echo "</pre>";

	if ($_SESSION["pembeli"]["kode_pembeli"] !== $detbay["kode_pembeli"]) 
	{
		echo "<script>alert('Anda tidak berhak melihat pembayaran orang lain');</script>";
		echo "<script>location='riwayat.php';</script>";
		exit();
	}
?>

<!DOCTYPE html>
<html>
		<head>
    <title>LOAKIN KUY - LIHAT PEMBAYARAN</title>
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
	<section class="container py-1">
        <div class="row text-center pt-6">
            <div class="col-lg-6 m-auto">
                <h1 class="h1"><strong> Lihat Pembayaran </h1></strong>
				<br><br>
            </div>
		</div>
		<div class="row">
			<div class="col-md-6">
				<table class="table">
					<tr>
						<th>No Faktur</th>
						<td><?php echo $detbay["kode_faktur"]; ?></td>
					</tr>
					<tr>
						<th>Nama</th>
						<td><?php echo $detbay["nama_pembeli"]; ?></td>
					</tr>
					<tr>
						<th>Tanggal</th>
						<td><?php echo  date("d F Y",strtotime($detbay["tanggalF"])); ?></td>
					</tr>					
					<tr>
						<th>Jumlah</th>
						<td>Rp. <?php echo number_format($detbay["total_bayarF"]); ?></td>
					</tr>
					<tr>
						<th>Status Pembayaran</th>
						<td><?php echo $detbay["keterangan_SB"]; ?></td>

					</tr>
					<tr>
				<td><img src="bukti_pembayaran/<?php echo $detbay["bukti_pembayaran"]; ?>" alt="" class="img-responsive" height="300" width="300"><td>
			
					</tr>
				
			</div></div>
		</div>
		</table>
		<a href="pembayarann.php" class="btn btn-primary"><--- Kembali</a>
	</div>
	</section>	
</body>
</html>