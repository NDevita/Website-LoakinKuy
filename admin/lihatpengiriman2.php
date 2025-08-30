<?php
session_start();
include 'koneksi.php';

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
<?php
$id_nota=$_GET['id']; 
$ambil=$koneksi->query("SELECT * FROM faktur join pembeli on faktur.kode_pembeli=pembeli.kode_pembeli join
						jasa_pembayaran on faktur.kode_jasa_pembayaran = jasa_pembayaran.kode_jasa_pembayaran join faktur_rinci on faktur_rinci.kode_faktur=faktur.kode_faktur join status_kirim on faktur_rinci.kode_SK=status_kirim.KODE_SK
						WHERE kode_faktur_rinci='$id_nota'") ;
$pecah=$ambil->fetch_assoc();
$dulu=$pecah['kode_faktur'];
$dulu1=$pecah['kode_faktur_rinci'];
?>
	<section class="container py-1">
        <div class="card text-center pt-6">
            <div class="col-lg-6 m-auto">
                <h1 class="h1"><strong> Pengiriman</h1></strong>
				<br><br>
            </div>
		</div>
		<div class="row">
		<div class="col-md-6">
		<br><br>
			<table class="table">
				<tr>
					<th> Nama </th>
					<td><?php echo $pecah['nama_pembeli'] ?></td>
				</tr>
				<tr>
					<th> Alamat </th>
					<td><?php echo $pecah['alamat_pembeli'] ?></td>
				</tr>
				<tr>
					<th> Jenis Pembayaran </th>
					<td><?php echo $pecah['nama_jasa_pembayaran'] ?> </td>
				</tr>
				<tr>
					<th> Tanggal </th>
					<td> <?php echo $pecah['tanggal_rinci'] ?></td>
				</tr>
				<tr>
					<th> Jumlah Pembayaran </th>
					<td> Rp <?php echo number_format($pecah['total_rinci']) ?></td>
				</tr>
				
				<tr>
					<th> status_kirim</th>
					<td> Rp <?php echo $pecah['ket_SK'] ?></td>
				</tr>
			</table>
		</div></div>
<br>
	<td><a href="index2.php?halaman=faktur2" class="btn-warning btn">Kembali</a><td></div></div>
	</section>
	<br><br><br>



</body>
</html>
