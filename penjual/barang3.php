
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
<h2><center>Barang <?php echo $_SESSION["pedagang"]["nama_pedagang"]?></center></h2>
<hr class="sidebar-divider">

<form class="form-horizontal" role="search" method="post" action="index3.php?halaman=searchbarang3">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Nama Barang atau Nama Penjual atau Jenis Barang" autofocus autocomplete="off">
			
			</div>
		</div>
		<div class="col-md-2">
			<label></label>
			<button class="btn btn-primary" name="cari">Cari</button>
		</div>
		</form>
 <br>
<table class="table table-bordered border-light text-white">
	<thead>
		<tr>
			<th><center>NO</th>
			<th><center>Kode</th>
			<th><center>Nama Barang</th>
			<th><center>Deskripsi Barang</th>
			<th><center>Foto</th>
			<th><center>Harga</th>
			<th><center>Stok</th>
			<th><center>Nama Kelompok</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
<?php
$id_customer = $_SESSION["pedagang"]["kode_pedagang"];
 $ambil=$koneksi->query("SELECT*FROM barang 
		JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang
		join kelompok_barang On barang.kode_kelompok=kelompok_barang.kode_kelompok WHERE barang.kode_pedagang='$id_customer'"); ?>
		<?php while($detail=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $detail['kode_barang']; ?></td>
			<td><center><?php echo $detail['nama_barang']; ?></td>
			<td><center><?php echo $detail['deskripsi_barang']; ?></td>
			<td><center>
				<img src="../foto_barang/<?php echo $detail['foto_barang']; ?>" width="100"></td>
			<td><center><?php echo $detail['harga_barang']; ?></td>
			<td><center><?php echo $detail['stok']; ?></td>
			<td><center><?php echo $detail['nama_kelompok']; ?></td>
			<td><center>
				<a href="index3.php?halaman=hapusbarang3&id=<?php echo $detail['kode_barang']; ?>"
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index3.php?halaman=ubahbarang3&id=<?php echo $detail['kode_barang']; ?>"
				class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index3.php?halaman=tambahbarang3" class="btn-info btn">Tambah</a>
</td>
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