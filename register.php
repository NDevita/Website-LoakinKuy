<?php
session_start();
$db_host="localhost";
$db_user="root";
$db_pass="";
$db_name="loakin_kuy";

$koneksi=mysqli_connect($db_host,$db_user, $db_pass,$db_name);

if($koneksi&&$db_name)
{}
else 
{echo "Gagal Koneksi";}
?>

<!DOCTYPE html>
<html>
	<head>
    <title>LOAKIN KUY - REGISTER</title>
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


<section class="container py-1">
	    <div class="row text-center pt-5">
            <div class="col-lg-4 m-auto">
                <h1 class="h1"><strong>Registrasi</h1></strong>
				<br> <br>
            </div>
        </div>
		
		
		
		<?php 
			$query=mysqli_query($koneksi, "SELECT max(kode_pembeli) as kodeTerbesar FROM pembeli");
			$data=mysqli_fetch_array($query);
			$ID_Pembeli=$data['kodeTerbesar'];
			$urutan=(int) substr($ID_Pembeli,2,3);
			$urutan++;
			$huruf="P";
			$ID_Pembeli = $huruf . sprintf("%03s", $urutan);
		?>
			
			
<form method = "post" enctype ="multipart/form-data">
	<div class="form-group">
		<label> ID Pengguna </label>
		<input type="text" class="form-control" name="kode_pembeli">
	</div>
	<div class="form-group">
		<label> Nama Pengguna </label>
		<input type="text" class="form-control" name="nama_pembeli">
	</div>
	<div class="form-group">
                        <label> ID Kota </label>
                        <select class="form-control" name="ID_Kota_Pembeli" required>
                        <?php $ambildata=$koneksi->query("SELECT * FROM kota ");?>
                        <?php while($pecah=$ambildata->fetch_assoc()){?>
                    <option value="<?php echo $pecah['kode_kota'] ?>" > <?php echo $pecah['kode_kota'] ?>--<?php echo $pecah['nama_kota'] ?></option>
                        <?php } ?>
                        </select>
    </div>
	<div class="form-group">
		<label> Alamat </label>
		<input type="text" class="form-control" name="Alamat_Pembeli">
	</div>
	<div class="form-group">
		<label> No Telpon </label>
		<input type="text" class="form-control" name="No_Handphone_Pembeli">
	</div>
	<div class="form-group">
		<label> Username </label>
		<input type="text" class="form-control" name="Username_Pembeli">
	</div>
	<div class="form-group">
		<label> Password </label>
		<input type="password" class="form-control" name="Password_Pembeli">
	</div>
	<div class="form-group">
		<label> No Rekening </label>
		<input type="text" class="form-control" name="No_Rekening_Pembeli">
	</div>
	<br>
	<center><button class="btn btn-primary" name="save"> Simpan </button></center>
	<br> <br>
</form>

<?php
if (isset($_POST['save']))
{
	$ID_Pembeli=$_POST["kode_pembeli"];
	$Nama_Pembeli=$_POST["nama_pembeli"];
	$ID_Kota_Pembeli=$_POST["ID_Kota_Pembeli"];
	$Alamat_Pembeli=$_POST["Alamat_Pembeli"];
	$No_Handphone_Pembeli=$_POST["No_Handphone_Pembeli"];
	$Username_Pembeli=$_POST["Username_Pembeli"];
	$Password_Pembeli=$_POST["Password_Pembeli"];
	$No_Rekening_Pembeli=$_POST["No_Rekening_Pembeli"];
	$Kode_Jenis_Pembeli ="P101";
	$ambil=$koneksi->query("SELECT * FROM pembeli JOIN jenis_pembeli ON pembeli.kode_jenis_pembeli=jenis_pembeli.kode_jenis_pembeli JOIN kota ON pembeli.kota=kota.kode_kota WHERE username_pembeli='$Username_Pembeli'");
	$cocok=$ambil->num_rows;
	if($cocok==1)
	{
		echo "<script>alert('Pendaftaran GAGAL, Username sudah digunakan');</script>";
		echo "<meta http-equiv='refresh' content='1;url=register.php?'>";
	}
	else 
	{
		$koneksi->query("INSERT INTO pembeli (kode_pembeli,nama_pembeli,kota,alamat_pembeli,telepon_pembeli,username_pembeli,password_pembeli,rekening_pembeli,kode_jenis_pembeli) 
				  VALUES ('$ID_Pembeli','$Nama_Pembeli','$ID_Kota_Pembeli','$Alamat_Pembeli','$No_Handphone_Pembeli','$Username_Pembeli','$Password_Pembeli','$No_Rekening_Pembeli','$Kode_Jenis_Pembeli')");
		echo "<script>alert('Pendaftaran Berhasil, Silahkan Login');</script>";
		echo "<meta http-equiv='refresh' content='1;url=login.php?'>";	
	}
	
}
?>
</section>

</body>