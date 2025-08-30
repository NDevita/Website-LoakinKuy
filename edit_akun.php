<?php
session_start ();
include 'koneksi.php';

if(empty($_SESSION["pembeli"]) OR !isset($_SESSION["pembeli"]))
{
		echo "<script>alert(' silahkan login dahulu ^-^');</script>";
		echo "<script>location='login.php';</script>";
		exit();
}

    $ambil = $koneksi->query("SELECT * FROM pembeli  JOIN  jenis_pembeli ON pembeli.kode_jenis_pembeli =jenis_pembeli.kode_jenis_pembeli ");
    $detpem = $ambil->fetch_assoc();

    //medapatkan id pembeli
    $id_cus = $detpem["kode_pembeli"];
    //mendapatka id yg login
    $id_log = $_SESSION["pembeli"]["kode_pembeli"];

    if ($id_log !== $id_cus) 
    {
        
    }
?>
<!DOCTYPE html>
<html>
	<head>
    <title>LOAKIN KUY - AKUN</title>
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

<div class="container" style="margin-top: 80px">
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <div class="card">
            <div class="card-header">
              EDIT PROFIL
            </div>
            <div class="card-body">
              <form method="post" enctype="multipart/form-data">
                
                    <div class="form-group">
                        <label> ID Pembeli </label>
                        <select readonly type class="form-control" name="ID_Pembeli" required>
                        <?php $ambildata=$koneksi->query("SELECT * FROM pembeli");?>
                        <?php while($pecah=$ambildata->fetch_assoc()){?>
                    <option value="<?php echo $pecah['kode_pembeli'] ?>" > <?php echo $pecah['kode_pembeli'] ?>--<?php echo $pecah['nama_pembeli'] ?></option>
                        <?php } ?>
                        </select>
                    </div>    

                    <div class="form-group">
                    <label> ID Pembeli </label>
                    <input type="text" class="form-control" name="ID_Pembeli"required>
                    </div>

                    <div class="form-group">
                    <label> Nama Pembeli </label>
                    <input type="text" class="form-control" name="Nama_Pembeli"required>
                    </div>

                    <div class="form-group">
                    <label> Alamat Pembeli </label>
                    <input type="text" class="form-control" name="Alamat_Pembeli"required>
                    </div>

                    <div class="form-group">
                    <label> Nomor Handphone Pembeli </label>
                    <input type="text" class="form-control" name="No_Handphone_Pembeli"required>
                    </div>                

                    <div class="form-group">
                    <label> Nomor Rekening Pembeli</label>
                    <input type="text" class="form-control" name="No_Rekening_Pembeli"required>
                    </div>

                    <div class="form-group">
                    <label> Username Pembeli </label>
                    <input type="text" class="form-control" name="Username_Pembeli"required>
                    </div>

                    <div class="form-group">
                    <label> Password Pembeli </label>
                    <input type="text" class="form-control" name="Password_Pembeli"required>
                    </div>

	<button class="btn btn-primary" name="ubah">Ubah </button>
</form>
</div>
          </div>
        </div>
      </div>
    </div>
<?php
if(isset ($_POST['ubah']))
{
	
	$koneksi->query("UPDATE pembeli SET kode_pembeli='$_POST[ID_Pembeli]', 
	nama_pembeli='$_POST[Nama_Pembeli]', 
	alamat_pembeli='$_POST[Alamat_Pembeli]', 
	telepon_pembeli='$_POST[No_Handphone_Pembeli]', 
    rekening_pembeli='$_POST[No_Rekening_Pembeli]', 
    username_pembeli='$_POST[Username_Pembeli]', 
    password_pembeli='$_POST[Password_Pembeli]' 
    WHERE kode_pembeli='$_GET[ID_Pembeli]'");
		
	echo "<script> alert(' Data pembeli Berhasil Diubah');</script>";
	echo "<script>location='index1.php?halaman=pembeli';</script>";
}
?>
	 </body>
</html>