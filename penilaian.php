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
	$ambil = $koneksi->query("SELECT * FROM faktur_rinci join faktur on faktur_rinci.kode_faktur=faktur.kode_faktur JOIN pembeli on faktur.kode_pembeli = pembeli.kode_pembeli WHERE kode_faktur='$idpem'");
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
</nav>	</head>

	<div class="container">
		<h3>Penilaian Barang</h3>
		<div class="row">
			<div class="col-md-6">
				<table class="table">
					<tr>
						<th>No Nota</th>
						<td><?php echo $detpem["kode_faktur_rinci"]; ?></td>
					</tr>
					<tr>
						<th>Nama</th>
						<td><?php echo $detpem["nama_pembeli"]; ?></td>
					</tr>
					<tr>
						<th>Tanggal Pembayaran</th>
						<td><?php echo  date("d F Y",strtotime($detpem["tanggal_rinci"])); ?></td>
					</tr>					
					<tr>
						<th>Jumlah</th>
						<td>Rp. <?php echo number_format($detpem["total_rinci"]); ?></td>
					</tr>

				</table>
				</br>
			</div>
			
			<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
    <form method="post">

    <div class="form-group">
			<label>Penilaian Anda</label>
			<textarea class="form-control" name="nilai" placeholder="Berikan Penilaian Anda" rows="3" required></textarea>
			</div>

         <div class="rateyo" id= "rating"
         data-rateyo-rating="4"
         data-rateyo-num-stars="5"
         data-rateyo-score="3">
         </div>

    <span class='result'>0</span>
    <input type="hidden" name="rating">

    </div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>
<script>


    $(function () {
        $(".rateyo").rateYo().on("rateyo.change", function (e, data) {
            var rating = data.rating;
            $(this).parent().find('.score').text('score :'+ $(this).attr('data-rateyo-score'));
            $(this).parent().find('.result').text('rating :'+ rating);
            $(this).parent().find('input[name=rating]').val(rating); //add rating value to input field
        });
    });

</script>
			<div class="col-md-5">
			<div class="alert alert-info"> <strong>Terimakasih telah berbelanja di toko kami! Dengan mengisi penilaian ini dan klik konfirmasi, itu artinya Anda
			telah mengkonfirmasi bahwa barang telah sampai</strong> </div>
			</div>		

					<button class="btn btn-primary" name="konfirmasi">Konfirmasi</button>
					<a href="riwayat.php?id=<?php echo $detpem["kode_faktur"]; ?>" class="btn btn-success">Kembali</a>
				</form>
			</div>
		</div>
		</div>
</div>
</div>
		<?php 
			if(isset($_POST["konfirmasi"]))
			{
				$nilai =$_POST["nilai"];
				$Kode_Statkirim="SK08";
				$rating=$_POST["rating"];
				$koneksi->query("UPDATE faktur_rinci SET kode_SK='$Kode_Statkirim',penilaian='$nilai', rating='$rating' WHERE faktur_rinci.kode_faktur_rinci='$idpem'");
			
				echo "<script>alert('Terimakasih atas penilaian anda :) ');</script>";
				echo "<script>location='riwayat.php';</script>";
			}
		?>
	</div>
	</section>

</body>
</html>