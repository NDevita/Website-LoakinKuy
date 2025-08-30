<?php
session_start();

$koneksi=new mysqli("localhost","root","","loaki_kuy");

if(empty($_SESSION["keranjang"]) OR !isset($_SESSION["keranjang"]))
{
	echo "<script>alert('Belum ada barang yang Anda masukkan, silahkan diisi terlebih dahulu!');</script>";
	echo "<script>location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
		<head>
    <title>LOAKIN KUY - KERANJANG BELANJA</title>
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
	<hr class="sidebar-divider">

<section class="konten">
	<div class="container">
		<h1>Keranjang Belanja</h1>
		<hr>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th>NO</th>
					<th>Nama Barang</th>
					<th>Harga</th>
					<th>QTY</th>
					<th>Total Harga</th>
					<th>Edit</th>
				</tr>
			</thead>
			<tbody>
				<?php $nomor=1; ?>
				<?php foreach ($_SESSION["keranjang"] as $ID_Barang=>$qty): ?>
				<?php
				$ambil=$koneksi->query("SELECT*FROM barang WHERE kode_barang='$ID_Barang'");
				$pecah=$ambil->fetch_assoc();
				$Total_Harga=$pecah["harga_barang"]*$qty;
				?>
				<tr>
					<td><?php echo $nomor; ?></td>
					<td><?php echo $pecah['nama_barang']; ?></td>
					<td>Rp<?php echo number_format($pecah['harga_barang']); ?></td>
					<td>
							<input type="number" min="1" max='<?php echo $pecah["stok"] ?>' class="form-control" name="qty" value="<?php echo $qty ; ?>">
					</td>
					<td>Rp<?php echo number_format($Total_Harga); ?></td>
					<td>
						<a href="hapuskeranjang.php?id=<?php echo $ID_Barang ?>" class="btn btn-danger btn-xs">hapus</a>
					</td>
					<td><?php echo number_format(($qty)-1); ?> <a href="tambahqty.php?id=<?php echo $ID_Barang ?>" class="btn btn-warning btn-xs">+</a>
					<a href="kurangqty.php?id=<?php echo $ID_Barang ?>" class="btn btn-warning btn-xs">-</a></td>
				</tr>
				<?php $nomor++; ?>
				<?php endforeach ?>
		</table>
		<a href="index1.php" class="btn btn-info" >Lanjut Belanja</a>
		<a href="checkout.php" class="btn btn-success">Checkout</a>
	</div>
</section>
</body>
</html>