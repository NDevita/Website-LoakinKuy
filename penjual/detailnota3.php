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
<h2> DETAIL PEMBELIAN </h2>
<?php 
$ambil= $koneksi->query("SELECT * FROM faktur JOIN pembeli 
						ON faktur.kode_pembeli=pembeli.kode_pembeli 
						WHERE faktur.kode_faktur='$_GET[id]'");
$detail = $ambil->fetch_assoc();
?>
<strong><?php echo $detail['nama_pembeli'];?></strong><br> 
Kode Faktur : <strong><?php echo $detail['kode_faktur'];?></strong><br> 
Alamat Pembeli : <?php echo $detail['alamat_pembeli']?> <br>
<?php 
$ambill= $koneksi->query("SELECT * FROM faktur_rinci JOIN pengiriman 
						ON faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman 
						WHERE faktur_rinci.kode_faktur_rinci='$_GET[id]'");
$detaill = $ambill->fetch_assoc();
?>
<?php 
$ambil= $koneksi->query("SELECT * FROM faktur JOIN status_bayar
						ON faktur.kode_SB=status_bayar.kode_SB 
						WHERE faktur.kode_faktur='$_GET[id]'");
$detail = $ambil->fetch_assoc();
?>
<p>
	Tanggal	: <?php echo $detail['tanggalF']; ?> <br>
</p>
<table class="table table-bordered">
	<thead>
		<tr>
			<th> No </th>
			<th> Nama Barang </th>
			<th> Harga </th>
			<th> Jumlah Barang </th>
			<th> Total Harga </th>
		</tr>
	</thead>
	<tbody>
		<?php $nomor=1; ?>
		<?php $totalbelanja=0;?>
		<?php $ambil=$koneksi->query("SELECT * FROM transaksi_pembelian JOIN barang ON transaksi_pembelian.kode_barang=barang.kode_barang WHERE transaksi_pembelian.kode_faktur_rinci='$_GET[id]'");?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><?php echo $nomor; ?> </td>
			<td><?php echo $pecah['nama_barang']; ?> </td>
			<td> Rp.<?php echo number_format ($pecah['harga_barang']); ?></td>
			<td><?php echo $pecah['QTY']; ?></td>
			<td> 
				Rp.<?php echo number_format($pecah['harga_barang']*$pecah['QTY']); ?> </td>
			</td>
		</tr>
		<?php $totalbelanja+=($pecah['harga_barang']*$pecah['QTY']);?>
		
		<?php $nomor++ ?>
		<?php } ?>
	</tbody>
	<tfoot>
				<tr>
					<th colspan="4"> Total Belanja</th>
					<th>Rp.<?php echo number_format( $totalbelanja)?>
				</tr>
				<tr>
					<th colspan="4"> Biaya Pengiriman</th>
					<th>Rp.<?php echo number_format( $detaill["Ongkir"]); ?> 
				</tr>
						<?php $total_bayar=$totalbelanja + $detaill["Ongkir"]; ?>

				<tr>
					<th colspan="4"> Total Bayar</th>
					<th>Rp. <?php echo number_format ($total_bayar);?></th>
				</tr>
			</tfoot>
</table>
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