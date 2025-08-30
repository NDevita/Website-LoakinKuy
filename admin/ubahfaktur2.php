<?php
include 'koneksi.php';
$id_nota=$_GET['id']; 
$ambil=$koneksi->query("SELECT * FROM faktur_rinci join status_transfer_penjual on faktur_rinci.kode_status_transfer=status_transfer_penjual.kode_status_transfer inner join pengiriman on faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman inner join 
	pedagang on faktur_rinci.kode_pedagang=pedagang.kode_pedagang inner join status_kirim on faktur_rinci.kode_SK=status_kirim.kode_SK join faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
						WHERE kode_faktur_rinci='$id_nota'") ;
$pecah=$ambil->fetch_assoc();
$dulu=$pecah['kode_faktur_rinci'];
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
        <div class="row text-center pt-6">
            <div class="col-lg-6 m-auto">
                <h1 class="h1"><strong> Status Pengiriman Barang </h1></strong>
				<br><br>
            </div>
		</div>
		<div class="row">
		<div class="col-md-6">
		<br><br>
			<table class="table">
				<tr>
					<th> Nama </th>
					<td><?php echo $pecah['nama_pedagang'] ?></td>
				</tr>
				<tr>
					<th> Jenis Pengiriman </th>
					<td><?php echo $pecah['kode_pengiriman'] ?> </td>
				</tr>
				<tr>
					<th> Tanggal </th>
					<td> <?php echo $pecah['tanggal_rinci'] ?></td>
				</tr>
				<tr>
					<th> Jumlah Pembayaran </th>
					<td> Rp <?php echo number_format($pecah['total_rinci']) ?></td>
				</tr>
			</table>
		</div>
		</div>
<form class="form-horizontal" method="post" action="prosesfaktur2.php" >
	<table>
	<input type="hidden" name="dulu" value="<?php echo $dulu; ?>">
		<tr>
			<td>Proses Kirim</td>
			<td>
			<select name="kirim">
			<option selected disabled>-- PILIH STATUS KIRIM -- </option>
			 <option value="SK01">Belum Dikirim </option> 
			 <option value="SK02">Sudah Dikirim </option> 
			 <option value="SP01">Sedang Diproses </option> 
		  </select>
			</td>
		</tr>
		<tr>
			<td> No Resi</td><td> <input type="text" name="resi" ></td>
		</tr>
		<input type="hidden" name="dulu" value="<?php echo $dulu; ?>">
		<tr>
			<td>Proses Transfer</td>
			<td>
			<select name="transfer">
			<option selected disabled>-- PILIH STATUS TRANSFER -- </option>
			 <option value="S01">Sudah Transfer </option> 
			 <option value="S02">Belum Transfer</option> 
		  </select>
			</td>
		</tr>
		<tr><td><input type="submit" name="ubah" class="btn btn-success glyphicon glyphicon-save" value="Simpan"></td></input></tr>
	</table>
</form>

	</section>


</body>
</html>