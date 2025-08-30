
<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH PEMBELI</h1></div>
			</div>
			<div class="panel-body">

<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Pembeli</label>
		<input type="text" class="form-control" name="kode_pembeli"required>
	</div>
	<div class="form-group text-white">
		<label>Nama Pembeli</label>
		<input type="text" class="form-control" name="nama_pembeli"required>
	</div>
	<div class="form-group text-white">
		<label>Alamat Pembeli</label>
		<input type="text" class="form-control" name="alamat_pembeli"required>
	</div>
	<div class="form=group text-white">
		<label>Kota</label>
		<select class="form-control" name="kode_kota" required>
		<?php $ambil=$koneksi->query("SELECT * FROM kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_kota'] ?>" > <?php echo $pecah['kode_kota'] ?> - <?php echo $pecah['nama_kota'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>Telepon Pembeli</label>
		<input type="number" class="form-control" name="telepon_pembeli"required>
	</div>
	<div class="form=group text-white">
		<label>Jenis Pembeli</label>
		<select class="form-control" name="kode_jenis_pembeli" required>
		<?php $ambil=$koneksi->query("SELECT * FROM jenis_pembeli"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_jenis_pembeli'] ?>" > <?php echo $pecah['kode_jenis_pembeli'] ?> - <?php echo $pecah['keterangan_pembeli'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<br>
	<button class="btn btn-primary" name="Simpan">Simpan</button>
</form></div></div></div></div></div></div>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO pembeli
			(kode_pembeli,nama_pembeli,alamat_pembeli,kota,telepon_pembeli,kode_jenis_pembeli) VALUES('$_POST[kode_pembeli]','$_POST[nama_pembeli]','$_POST[alamat_pembeli]','$_POST[kode_kota]','$_POST[telepon_pembeli]','$_POST[kode_jenis_pembeli]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=pembeli2'>";
	}
?>
