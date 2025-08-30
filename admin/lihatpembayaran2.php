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
$ambil=$koneksi->query("SELECT * FROM faktur join pembeli on faktur.kode_pembeli=pembeli.kode_pembeli join jasa_pembayaran on faktur.kode_jasa_pembayaran = jasa_pembayaran.kode_jasa_pembayaran 
						join faktur_rinci on faktur_rinci.kode_faktur=faktur.kode_faktur 
						WHERE faktur.kode_faktur='$id_nota'") ;
$pecah=$ambil->fetch_assoc();
$dulu=$pecah['kode_faktur'];
?>
	<section class="container py-1">
        <div class="row text-center pt-6">
            <div class="col-lg-6 m-auto">
                <h1 class="h1"><strong> Bukti Pembayaran </h1></strong>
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
					<th> Jenis Pembayaran </th>
					<td><?php echo $pecah['nama_jasa_pembayaran'] ?> </td>
				</tr>
				<tr>
					<th> Tanggal </th>
					<td> <?php echo $pecah['tanggalF'] ?></td>
				</tr>
				<tr>
					<th> Jumlah Pembayaran </th>
					<td> Rp <?php echo number_format($pecah['total_rinci']) ?></td>
				</tr>
			</table>
		</div>
		<div class="col-md-6">
		<img src="../bukti_pembayaran/<?php echo $pecah['bukti_pembayaran']; ?>" width="250" height="250" class="img-responsif">
		</div>
		</div>
<form class="form-horizontal" method="GET" action="editlihatpembayaran3.php" >
	<table>
	<input type="hidden" name="dulu" value="<?php echo $dulu; ?>">
		<tr>
			<td>Pembayaran</td>
		</tr>
		<tr>
			
			<td><a href="terima2.php?kode_faktur=<?php echo $pecah['kode_faktur']?>" class="btn btn-success glyphicon glyphicon-save">Pembayaran Diterima</a></td>
			<td><a href="tolak.php?kode_faktur=<?php echo $pecah['kode_faktur']?>" class="btn btn-success glyphicon glyphicon-save">Ditolak</a></td>
		</tr>
	</table>
</form>
			

	</section>
	<br><br><br>



</body>
</html>
