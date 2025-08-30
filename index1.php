<?php
session_start ();
include 'koneksi.php';


$jenis_barang = "";
$kelompok_barang = "";
$penjual = "";
$kota = "";
$strq = "";
$strw = "";
$jmlget = 0;

if(isset($_GET['kelompok_barang'])){
      $kelompok_barang = $_GET['kelompok_barang'];
	  $strc[] = "barang.kode_kelompok= '$kelompok_barang'";
      $jmlget++;
    }
	if(isset($_GET['jenis_barang'])){
      $jenis_barang = $_GET['jenis_barang'];
      $strc[] = "kelompok_barang.kode_jenis = '$jenis_barang'";
      $jmlget++;
    }

	if(isset($_GET['kota'])){
		$kota = $_GET['kota'];
		$strc[] = "pedagang.kota = '$kota'";
		$jmlget++;
	  }
    // susun string
    $i = 1;
    if($jmlget > 0){
      $strw = "WHERE ";
      foreach($strc as $strs){
        $strw .= $strs;
        if($i < $jmlget){
          $strw .= " AND ";
          $i++;
        }
      }
    }

    $query = "SELECT * FROM barang inner join kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
			 inner join pedagang on barang.kode_pedagang=pedagang.kode_pedagang join jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis join kota on pedagang.kota=kota.kode_kota $strw";
    $result=mysqli_query($koneksi,$query);
    $resnum = mysqli_num_rows($result);


	$query_jen  = "SELECT * FROM jenis_barang";
	$result_jen = mysqli_query($koneksi,$query_jen);
	
	$query_kel  = "SELECT * FROM kelompok_barang";
	$result_kel = mysqli_query($koneksi,$query_kel);

	$query_kota = "SELECT * FROM kota";
    $result_kota = mysqli_query($koneksi,$query_kota);

    $title = "LOAKIN KUY";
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
  <div class="container-fluid" style="max-width:1366px; padding-left:40px; padding-right:40px;">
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
  </div>
</nav>

	   
	 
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
	<div class="container" style="max-width:1366px;">
	<hr><form action="index1.php" method="GET">
	<div class="row">
		 <div class="col-md-12 col-lg-3 products-number-sort">
				<div class="products-sort-by mt-2 mt-lg-0">
					  <select name="jenis_barang" class="form-control" id="jenis_barang">
						<option selected disabled>-- JENIS BARANG-- </option>
							 <?php while($row = mysqli_fetch_assoc($result_jen)) { ?>
								<option value="<?php echo $row['kode_jenis']; ?>"> <?php echo $row['nama_jenis']; ?></option>
							 <?php } ?>
						</select>
                      </div></div>
					   <div class="col-md-12 col-lg-3 products-number-sort">
				<div class="products-sort-by mt-2 mt-lg-0">
					  <select name="kelompok_barang" class="form-control" id="kelompok_barang">
						<option selected disabled>-- KELOMPOK BARANG -- </option>
							 <?php while($row = mysqli_fetch_assoc($result_kel)) { ?>
								<option value="<?php echo $row['kode_kelompok']; ?>"> <?php echo $row['nama_kelompok']; ?></option>
							 <?php } ?>
						</select>
                      </div></div>
				<div class="col-md-12 col-lg-3 products-number-sort">
				<div class="products-sort-by mt-2 mt-lg-0">
					  <select name="kota" class="form-control">
						<option selected disabled>-- Kota -- </option>
							 <?php while($row = mysqli_fetch_assoc($result_kota)) { ?>
								<option value="<?php echo $row['kode_kota']; ?>"> <?php echo $row['nama_kota']; ?></option>
							 <?php } ?>
						</select>
                      </div></div>
			<br><div class="row">
					<div class="col-sm">
						<input type="submit" class="btn btn-primary mb-4" name="submit" value="Search">
						<a href="index1.php" class="btn btn-success mb-4" ><i class="fa fa-refresh"></i> Refresh</a> 
					</div> 
					</div>
			</div>
			</form>
			</div>

	<?php if($resnum == 0){ ?>
          <div class="row">
            <div class="col-sm">
			</br>
             <center> <p> Maaf, Menu Tidak Tersedia</p> </center>
            </div>
          </div>
     <?php } ?>
		
</form>
</section>
<!--konten-->
<section class="konten">
	<div class="container">
		<hr><h1><center> Produk Kami </center></h1>
			<div class="row">
		
				<?php while($row = mysqli_fetch_assoc($result)) { ?>
			<div class="col-md-3">
			<div class="thumbnail">
				<img src="foto_barang/<?php echo $row['foto_barang']; ?>" style="width:200x; height:150px;">
				<div class="caption">
					<h3> <?php echo $row['nama_barang']; ?></h3>
					<h5>Rp. <?php echo number_format($row['harga_barang']); ?></h5>
					<a href="beli.php?id=<?php echo $row['kode_barang']; ?>" class="btn btn-danger">Beli</a>
						<a href="detail.php?id=<?php echo $row['kode_barang']; ?>" class="btn btn-success">Detail</a>
				</div>
			</div>
			</div>
			
			<?php } ?>
			</div>
	</div>
</section>
<section>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js" type="text/javascript"></script>
<script>window.jQuery || document.write('<script src="js/vendor/jquery-1.11.2.min.js"><\/script>')</script>

  <script src="js/vendor/bootstrap.min.js"></script>

  <script src="js/datepicker.js"></script>
  <script src="js/plugins.js"></script>
  <script src="js/main.js"></script>
  <script src="js/jquery.js"></script>
  <script>
    $(document).ready(function() {
      $('#jenis_barang').change(function() {
        var jenis_barang = $(this).val();

$.ajax({
          type: 'POST',
          url: 'metode.php',
          data: 'jenis_barang='+jenis_barang,
          success: function(response) {
            $('#kelompok_barang').html (response);
          }
        });
      })
    });
  </script>
</section>
</body>

</html>