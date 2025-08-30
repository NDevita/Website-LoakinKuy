<?php
include 'koneksi.php';
$id_nota=$_GET['id']; 
$ambil=$koneksi->query("SELECT faktur_rinci.*, jasa_pembayaran.nama_jasa_pembayaran, pembeli.nama_pembeli, f2.kode_faktur FROM faktur_rinci join faktur f2 on faktur_rinci.kode_faktur=f2.kode_faktur join faktur join pembeli on faktur.kode_pembeli=pembeli.kode_pembeli join
						jasa_pembayaran on faktur.kode_jasa_pembayaran = jasa_pembayaran.kode_jasa_pembayaran
						WHERE faktur_rinci.kode_faktur='$id_nota'") ;
$pecah=$ambil->fetch_assoc();
?>
   <!DOCTYPE html>
<html lang="en">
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
<hr class="sidebar-divider">
	<div class="container" >
		<h2>Konfirmasi Transfer</h2>
		<p>Kirim bukti Transfer!</p>
		<div class="alert alert-info">Total Transfer :<strong> Rp. <?php echo number_format($pecah["total_bayarF"]) ?></strong>
		
		</div>
<form method="post" enctype="multipart/form-data">
			<div class="form-group">
				<label>Foto Bukti</label>
				<input type="file" name="bukti" class="form-control" required>
			</div><br>
			<button class="btn btn-primary" name="kirim">Kirim</button>
		</form>
		

	</div></div></div></div></div>

	<?php 
		if(isset($_POST["kirim"]))
		{
			$namabukti=$_FILES["bukti"]["name"];
			$lokasibukti=$_FILES["bukti"]["tmp_name"];
			$namafiks = date("YmdHis").$namabukti;
			move_uploaded_file($lokasibukti, "../bukti_pembayaran/$namafiks");
			$tanggal = date("Y-m-d");

			$koneksi->query("UPDATE faktur_rinci SET bukti_transfer='$namafiks' WHERE kode_faktur_rinci='$id_nota'");
		
			//$koneksi->query("UPDATE faktur_rinci SET kode_SK='SP01' WHERE faktur_rinci.kode_faktur='$idpem'");
			echo "<script>alert('Status Transfer Diubah ');</script>";
			echo "<script>location='index2.php?halaman=faktur2';</script>";
		}
	?>


</body>
</html>