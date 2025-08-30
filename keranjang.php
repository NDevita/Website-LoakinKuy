<?php
 include 'koneksi.php';
 session_start();
 if(empty($_SESSION["keranjang"]))
{
	echo "<script>alert('Keranjang Anda Kosong');</script>";
	echo "<script>location='index1.php'; </script>";
}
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
	          <li class="nav-item cta cta-colored"><a href="checkourtt.php" class="nav-link"><span class="icon-shopping_cart"></span></a></li>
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
	<table class="table table-bordered table-condensed">
             <thead>
				<tr>
				<th><center> No </th></center>
				<th><center> Produk </th></center>
				<th><center> Menu </th></center>
				<th><center> Qty </th></center>
				<th><center> Harga </th></center>
				<th><center> Sub Harga </th> </center>
				<th><center> Aksi </th> </center>
					
				</tr>
			</thead>
              <tbody>
                <?php $nomor=1; ?>
				<?php foreach ($_SESSION["keranjang"] as $id_menu=>$jumlah): ?>
				<?php 
					$ambil=$koneksi->query("SELECT * FROM barang WHERE kode_barang='$id_menu'");
					$pecah=$ambil->fetch_assoc();
					$subharga=(int)$pecah["harga_barang"]*(int)$jumlah;
				?>
				<tr>
				<th> <?php echo $nomor?> </th>
				<th> <img src="foto_barang/<?php echo $pecah['foto_barang']; ?>" style="width:100x; height:100px;"> </th>
				<th> <?php echo $pecah["nama_barang"]; ?> </th>
				<th> <?php echo $jumlah;?> </th>
				<th> Rp <?php echo number_format($pecah["harga_barang"]); ?> </th>
				<th> Rp <?php echo number_format($subharga); ?> </th>
				<th><div class="btn-group">
					<a href ="hapuskeranjang.php?id=<?php echo $id_menu ?>" class="btn-danger btn"> Hapus </a>
					<a href ="keranjang.php?id=<?php echo $id_menu ?>" class="btn btn-secondary"> - </a>
					<a href ="keranjang.php?kode=<?php echo $id_menu ?>" class="btn btn-secondary"> + </a>
			</div>
				<th>
				</tr>
				<?php $nomor++; ?>
				<?php endforeach ?>
				</tbody>
           </table>
			<a href="index1.php" class="btn btn-default">Lanjutkan Belanja</a>
			<a href="checkoutt.php" class="btn btn-succes"><button class="btn btn-success" name="checkout">Checkout</button></a>
		</div>
			<?php if(isset($_GET['id'])):
				$id_menu=$_GET['id'];
				$_SESSION["keranjang"][$id_menu]-=1;
				if ($_SESSION["keranjang"][$id_menu]==0):
					unset($_SESSION["keranjang"][$id_menu]);
				endif;
				echo "<script>location='keranjang.php';</script>";
			elseif (isset($_GET['kode'])):
				(int)$id_menu=$_GET['kode'];
				$_SESSION["keranjang"][$id_menu]+=1;
				if ($_SESSION["keranjang"][$id_menu]>$pecah['stok']):
					$_SESSION["keranjang"][$id_menu]-=1;
					echo "<script>alert('Maaf Qty Melebihi Stok');</script>";
				endif;
				echo "<script>location='keranjang.php';</script>";
			else :
			endif ?>

<a href="#" class="gotop"><i class="icon-double-angle-up"></i></a>
