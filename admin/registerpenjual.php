<?php
$db_host="localhost";
$db_user="root";
$db_pass="";
$db_name="loakin_kuy";

$koneksi=mysqli_connect($db_host,$db_user,$db_pass,$db_name);

?>
<!DOCTYPE html>
<html lang="en"">
<head>
    <meta charset="utf-8">
    <title>Loakin Kuy</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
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
                                        <h1 class="h4 text-gray-900 mb-4">Loakin Kuy</h1>
                                    </div>
			<div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">REGISTER PENJUAL</h1>
           </div>
			
			</div>
			<div class="panel-body">
				<form method="post" class="form-horizontal">
					<div class="form-group">
						<label class="control-label col-md-4">Tanggal</label>
						<div class="">
							<input type="date" class="form-control" name="Tanggal" required>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-md-4">ID Penjual</label>
						<div class="">
							<input type="text" class="form-control" name="ID_Penjual" required>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-md-4">Nama</label>
						<div class="">
							<input type="text" class="form-control" name="Nama_Penjual" required>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-md-4">Nomor Handphone</label>
						<div class="">
							<input type="text" class="form-control" name="No_Handphone_Penjual" required>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-md-4">Username</label>
						<div class="">
							<input type="text" class="form-control" name="Username_Penjual" required>
						</div>
					</div>
					<div class="form-group">
						<label class="control-label col-md-4">Password</label>
						<div class="">
							<input type="password" class="form-control" name="Password_Penjual" required>
						</div>
					</div>

					<div class="form-group">
                        <label> ID Kota </label>
                        <select class="form-control" name="ID_Kota_Penjual" required>
                        <?php $ambildata=$koneksi->query("SELECT * FROM kota ");?>
                        <?php while($pecah=$ambildata->fetch_assoc()){?>
                    <option value="<?php echo $pecah['kode_kota'] ?>" > <?php echo $pecah['kode_kota'] ?>--<?php echo $pecah['nama_kota'] ?></option>
                        <?php } ?>
                        </select>
                    </div>

					<div class="form-group">
						<label class="control-label col-md-4">Alamat</label>
						<div class="">
							<input type="text" class="form-control" name="Alamat_Penjual" required>
						</div>
					</div>
					<div class="form-group">
                        <label>ID Bank </label>
                        <select class="form-control" name="ID_Bank" required>
                        <?php $ambildata=$koneksi->query("SELECT * FROM bank");?>
                        <?php while($pecah=$ambildata->fetch_assoc()){?>
                    <option value="<?php echo $pecah['kode_bank'] ?>" > <?php echo $pecah['kode_bank'] ?>--<?php echo $pecah['nama_bank'] ?></option>
                        <?php } ?>
                        </select>
                    </div>
					<div class="form-group">
						<label class="control-label col-md-4">Nomor Rekening</label>
						<div class="">
							<input type="text" class="form-control" name="No_Rekening_Penjual" required>
						</div>
					</div><br>
					<div class="text-center">
						
							<button class="btn btn-primary" name="register">Register</button>
					
					</div>
					
				</form>
				           <?php if (isset($_POST["register"]))
                {
                    
                    $Username_Penjual=$_POST["Username_Penjual"];
                    $Password_Penjual=$_POST["Password_Penjual"];
                    $Tanggal=$_POST["Tanggal"];
                    $ID_Penjual=$_POST["ID_Penjual"];
                    $Nama_Penjual=$_POST["Nama_Penjual"];
                    $No_Handphone_Penjual=$_POST["No_Handphone_Penjual"];
                    $ID_Kota_Penjual=$_POST["ID_Kota_Penjual"];
                    $Alamat_Penjual=$_POST["Alamat_Penjual"];
                    $ID_Bank=$_POST["ID_Bank"];
                    $No_Rekening_Penjual=$_POST["No_Rekening_Penjual"];
                    $ambil=$koneksi->query("SELECT *FROM pedagang WHERE username_pedagang='$Username_Penjual'");
                    $yangcocok=$ambil->num_rows;
                    if($yangcocok==1)
                    {
                        echo"<script>alert('PROSES REGISTRASI GAGAL. Username sudah digunakan.');</script>";
                        echo "<script>location='register.php';</script>";
                    }
                    else
                    {
                        $koneksi->query("INSERT INTO pedagang (username_pedagang,password_pedagang,nama_pedagang,Tanggal,kode_pedagang,telepon_pedagang,kota,alamat_pedagang,kode_bank,rekening_pedagang)
                        VALUES('$Username_Penjual','$Password_Penjual','$Nama_Penjual','$Tanggal','$ID_Penjual','$No_Handphone_Penjual','$ID_Kota_Penjual','$Alamat_Penjual','$ID_Bank','$No_Rekening_Penjual')");
                        echo"<script>alert('PROSES REGISTRASI SUKSES. Silahkan login.');</script>";
                        echo "<script>location='loginpenjual.php';</script>";
                    }
                
                }
                ?>
				
			<div>
							
</section>
</body>
</html>