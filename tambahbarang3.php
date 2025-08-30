<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
		<head>
    <title>LOAKIN KUY - TAMBAH BARANG</title>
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
<h2><center> TAMBAH BARANG </center></h2>
</br>
	<form method="post" enctype="multipart/form-data">
	<div class="form=group">
		<label>Kode Barang</label>
		<input type="text" class="form-control" name="kode_barang" required>
	</div>
	<div class="form=group">
		<label>Nama Barang </label>
		<input type="text" class="form-control" name="nama_barang" required>
	</div>
	<div class="form=group">
		<label>Deskripsi Barang </label>
		<input type="text" class="form-control" name="deskripsi_barang" required>
	</div>
	<div class="form=group">
		<label>Foto</label>
		<input type="file" class="form-control" name="foto_barang" required>
	</div>
	<div class="form=group">
		<label>Harga (Rp) </label>
		<input type="number" class="form-control" name="harga_barang" required>
	</div>
	<div class="form=group">
		<label>Stok</label>
		<input type="number" class="form-control" name="stok" required>
	</div>
	<div class="form=group">
		<label>Nama Pedagang</label>
		<select class="form-control" name="kode_pedagang" required>
		<?php $ambil=$koneksi->query("SELECT * FROM pedagang"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_pedagang'] ?>" > <?php echo $pecah['kode_pedagang'] ?> - <?php echo $pecah['nama_pedagang'] ?>
		</option>
        <?php } ?>
        </select>
		</div>
	<div class="form=group">
		<label>Nama Jenis</label>
		<select class="form-control" name="kode_jenis" required>
		<?php $ambil=$koneksi->query("SELECT * FROM jenis_barang"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_jenis'] ?>" > <?php echo $pecah['kode_jenis'] ?> - <?php echo $pecah['nama_jenis'] ?>
		</option>
        <?php } ?>
	</select>	
	</div>
	<br/>
	<button class="btn btn-primary" name="simpan">Simpan </button>
</form>
<?php
if(isset ($_POST['simpan']))
{
	$nama=$_FILES['foto']['name'];
		$lokasi=$_FILES['foto']['tmp_name'];
		move_uploaded_file($lokasi,"foto_barang/".$nama);
	$koneksi->query("INSERT INTO barang (kode_barang,nama_barang,deskripsi_barang,foto_barang,harga_barang,stok,kode_pedagang,kode_jenis)VALUES('$_POST[kode_barang]',
	'$_POST[nama_barang]','$_POST[deskripsi_barang]','$nama','$_POST[harga_barang]','$_POST[stok]','$_POST[kode_pedagang]','$_POST[kode_jenis]')");
	
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=barang2'>";
	}
	?>
	</html>