<?php include 'koneksi.php'
?>
<?php 
$keyword=$_GET["keyword"];
$semuadata=array();
$ambil=$koneksi->query("SELECT*FROM barang 
		JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang
		join kelompok_barang On barang.kode_kelompok=kelompok_barang.kode_kelompok join jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis WHERE kode_barang LIKE '%$keyword%'
 OR nama_barang LIKE '%$keyword%' OR harga_barang LIKE '%$keyword%' OR stok LIKE '%$keyword%'
  OR nama_pedagang LIKE '%$keyword%' OR nama_jenis LIKE '%$keyword%' OR nama_kelompok LIKE '%$keyword%'");
while($pecah=$ambil->fetch_assoc())
{
	$semuadata[]=$pecah;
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
<section class="konten">
<div class="container">
	<div class="row">
	<h3> Hasil Pencarian : <?php echo $keyword ?></h3>
	<?php if (empty($semuadata)): ?>
		<div class="alert alert-danger"><strong><?php echo $keyword ?></strong> Tidak Ditemukan</div>
		<?php endif ?>
	<?php foreach ($semuadata as $key => $value): ?>
	<div class="col-md-3">
		<div class="thumbnail">
			<img src="foto_barang/<?php echo $value["foto_barang"] ?>" alt="" class="img-responsive">
			<div class="caption">
			<h3><?php echo $value["nama_barang"] ?></h3>
			<h5>Rp<?php echo number_format ($value["harga_barang"]); ?></h5>
			<a href="beli.php?id=<?php echo $value['kode_barang']; ?>" class="btn btn-primary">Beli</a>
			<a href="detail.php?id=<?php echo $value['kode_barang']; ?>" class="btn btn-success">Detail</a>
			
			</div>
		</div>
	</div>
	<?php endforeach ?>
	</div>
	</div>
	</section>
</body>
</html>