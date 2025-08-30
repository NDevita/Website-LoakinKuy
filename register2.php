<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
	<head>
    <title>LOAKIN KUY - REGISTER PEMBELI</title>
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
<body background="1.jpg">
    <div class="container">
	<div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
                            <div class="col-lg-6">   
                  <div class="p-5">

									<div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">LOAKIN KUY</h1>
                                    </div>
			<div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">REGISTER PEDAGANG</h1>
           </div>
			
			</div>
			<div class="panel-body">
				<form method="post" class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-md-4">Nama</label>
						<div class="">
							<input type="text" class="form-control" name="nama_pedagang" required>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-md-4">NO HP</label>
						<div class="">
							<input type="text" class="form-control" name="telepon_pedagang" required>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-md-4">Alamat</label>
						<div class="">
							<input type="text" class="form-control" name="alamat_pedagang" required>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-md-4">Username</label>
						<div class="">
							<input type="text" class="form-control" name="username_pedagang" required>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-md-4">Password</label>
						<div class="">
							<input type="text" class="form-control" name="password_pedagang" required>
						</div>
					</div>
		<div class="form=group">
			<label>Kode Bank</label>
			<select class="form-control" name="kode_bank">
			<?php $ambil=$koneksi->query("SELECT * FROM bank"); ?>
			<?php while($pecah=$ambil->fetch_assoc()){ ?>
			<option value="<?php echo $pecah['kode_bank'] ?>" > <?php echo $pecah['kode_bank'] ?> - <?php echo $pecah['nama_bank'] ?>
			</option>
        	<?php } ?>
			</select>	
		</div>
		<div class="form-group">
						<label class="control-label col-md-4">No Rekening</label>
						<div class="">
							<input type="number" class="form-control" name="rekening_pedagang" required>
						</div>
					</div>
		<hr class="sidebar-divider">
					<div class="text-center">
						
							<button class="btn btn-primary" name="register">Register</button>
					
					</div>
					
				</form>
				<?php if (isset($_POST["register"]))
				{
					
					$Nama_Penjual=$_POST["nama_pedagang"];
					$No_Penjual=$_POST["telepon_pedagang"];
					$username_penjual=$_POST["username_pedagang"];
					$password_penjual=$_POST["password_pedagang"];
					$X='PB';
					$Y=$username_penjual;
					$ID_Penjual=$X.$Y;
					$ambil=$koneksi->query("SELECT*FROM pedagang WHERE username_pedagang='$username_penjual'");
					$yangcocok=$ambil->num_rows;
					if($yangcocok==1)
					{
						echo"<script>alert('PROSES REGISTRASI GAGAL. Username sudah digunakan.');</script>";
						echo "<script>location='register2.php';</script>";
					}
					else
					{
						$koneksi->query("INSERT INTO pedagang (kode_pedagang,nama_pedagang,telepon_pedagang,alamat_pedagang,username_pedagang,password_pedagang,kode_bank,rekening_pedagang)
						VALUES('$ID_Penjual','$Nama_Penjual','$No_Penjual','$_POST[alamat_pedagang]','$username_penjual','$password_penjual','$_POST[kode_bank]', '$_POST[rekening_pedagang]')");
						echo"<script>alert('PROSES REGISTRASI SUKSES. Silahkan login.');</script>";
						echo "<script>location='login2.php';</script>";
					}
				
				}
				?>
				
			<div>
							
</section>
</body>
</html>