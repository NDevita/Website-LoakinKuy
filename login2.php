<?php
session_start ();
include 'koneksi.php';

?>

<!DOCTYPE html>
<html lang="en"">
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
                                    </div>
                                    <div class="form-group ">
                                        <label class="control-label col-md-4">Password</label>
										<input type="password" class="form-control" name="password" required>
									</div>
									<div class="form-group">
                                        <div class="custom-control custom-checkbox small">
                                        	<input type="checkbox" class="custom-control-input" id="customCheck">
                                        	<label class="custom-control-label" for="customCheck">Remember Me</label>
                                    	</div>
                                    </div>
										<button class="btn btn-primary" name="login">Login</button>
									<hr />
                                    <div class="text-center">
                                        <a class="small" href="register.php">Create an Account!</a>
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
	echo "<script>location='index2.php';</script>";
	}
	else 
	{
	echo "<script>alert('LOGIN GAGAL. SILAHKAN PERIKSA KEMBALI.');</script>";
	echo "<script>location='login2.php';</script>";
	}
}
?>
                            </div>
                           
                        </div>
                    </div>
                
					</div>     
        </div>
    </div>
  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="js/jquery.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/bootstrap-datepicker.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>


</body>
</html>
