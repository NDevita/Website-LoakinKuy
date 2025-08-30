<?php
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
	<section class="container py-1">
	    <div class="row text-center pt-5">
            <div class="col-lg-8 m-auto">
                <center><h1 class="h1"><strong>Nota Pembelian</h1></strong></center>
				<br> <br>
            </div>
        </div>
	<table>
		 <?php 
			$ambil=$koneksi->query("SELECT * FROM faktur_rinci join status_transfer_penjual on faktur_rinci.kode_status_transfer=status_transfer_penjual.kode_status_transfer inner join pengiriman on faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman inner join 
	pedagang on faktur_rinci.kode_pedagang=pedagang.kode_pedagang inner join status_kirim on faktur_rinci.kode_SK=status_kirim.kode_SK join faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
				WHERE faktur_rinci.kode_faktur_rinci='$_GET[id]'"); 
			$detail=$ambil->fetch_assoc();
	
		?>
	<ul style="list-style: none;">
		<li class="span4">
			<div class="col-md-3">
				<h4> Data Pembelian </h4>
				Kode : <?php echo $detail['kode_faktur_rinci']; ?> <br>
				<p>
					Tanggal : <?php echo $detail['tanggal_rinci']; ?> <br>
					Total Pembayaran : Rp <?php echo number_format($detail['total_rinci']); ?> <br>
				</p>
			</div></li>
		</ul>
		<br>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th> <center> No</th></center>
					<th><center> Kode Faktur</th></center>
					<th><center> Nama Menu </th></center>
					<th> <center>Harga Satuan</th></center>
					<th><center> Jumlah </th></center>
					<th><center> Sub Total</th></center>
				</tr>
			</thead>
			<tbody>
				<?php $nomor=1; ?>
				<?php $ambil=$koneksi->query("SELECT * FROM faktur_rinci join status_transfer_penjual on faktur_rinci.kode_status_transfer=status_transfer_penjual.kode_status_transfer inner join pengiriman on faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman inner join 
	pedagang on faktur_rinci.kode_pedagang=pedagang.kode_pedagang inner join status_kirim on faktur_rinci.kode_SK=status_kirim.kode_SK join faktur on faktur_rinci.kode_faktur=faktur.kode_faktur WHERE faktur_rinci.kode_faktur_rinci='$_GET[id]'"); ?>	
				<?php while($pecah=$ambil->fetch_assoc()){ ?>
					<tr>
						<td> <?php echo $nomor;?> </td>
						<td> <?php echo $pecah['kode_faktur_rinci']?> </td>
						<td> <?php echo $pecah['nama_barang']?> </td>
						<td> Rp <?php echo number_format($pecah['harga_barang'])?> </td>
						<td> <?php echo $pecah['QTY_barang']?> </td>
						<td><center> Rp <?php echo number_format($pecah['harga_barang']*$pecah['QTY_barang']);?> </td> </center>
					</tr>
				<?php $nomor++; ?>
				<?php } ?>
			</tbody>
			<tfoot>
					<tr>
						<th colspan="5"><center> Total Bayar </th></center>
						<th><center> Rp <?php echo number_format($pecah['total_rinci']) ?> </th></center>
					</tr>
			</tfoot>
		</table>
					<center><a href="index2.php?halaman=faktur2" class="btn-primary btn"> Kembali </a></center></button>
		</div>
	</section>	
