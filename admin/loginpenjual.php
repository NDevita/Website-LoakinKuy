<?php
session_start ();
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
                                        <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
                                    </div>
									<div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Loakin Kuy</h1>
                                    </div>
                        <div class="panel panel-default">
                            <div class="panel-body">
                                <form role="form" method="POST">
                                       <br />
                                     <div class="form-group">
                                            <label class="control-label col-md-4">Username</label>
					
							<input type="username" class="form-control" name="username" required>
						
                                        </div><br>
                                    <div class="form-group ">
                                            <label class="control-label col-md-4">Password</label>
					
							<input type="password" class="form-control" name="password" required>
					
                                        </div>
									<br>

											<div class="form-group">
                                            <div class="custom-control custom-checkbox small">
                                                <input type="checkbox" class="custom-control-input" id="customCheck">
                                                <label class="custom-control-label" for="customCheck">Remember Me</label>
                                            </div>
                                        </div><br>
										<center><button class="btn btn-primary" name="login">Login</button>
									<hr />
                                    <div class="text-center">
                                        <a class="small" href="registerpenjual.php">Create an Account!</a>
                                    </div>
                                    </form>
									<?php
if (isset($_POST["login"]))
{
	$username=$_POST["username"];
	$password=$_POST["password"];
	
	$ambil=$koneksi->query("SELECT*FROM pedagang WHERE username_pedagang='$username' AND password_pedagang='$password'");
	
	$akunyangcocok=$ambil->num_rows;
	
	if ($akunyangcocok==1)
	{
	$akun = $ambil->fetch_assoc();
	$_SESSION["pedagang"]=$akun;
	echo "<script>alert('YEAY. LOGIN SUCCESS.');</script>";
	echo "<script>location='index3.php';</script>";
	}
	else 
	{
	echo "<script>alert('LOGIN GAGAL. SILAHKAN PERIKSA KEMBALI.');</script>";
	echo "<script>location='loginpenjual.php';</script>";
	}
}
?>
                            </div>
                           
                        </div>
                    </div>
                
                
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
   
   

</body>
</html>
