
<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH PENGIRIMAN</h1></div>
			</div>
			<div class="panel-body">

<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Pengiriman</label>
		<input type="text" class="form-control" name="kode_pengiriman"required>
	</div>
	<div class="form=group text-white">
		<label>Nama Jenis Pengiriman</label>
		<select class="form-control" name="kode_jenis_pengiriman" required>
		<?php $ambil=$koneksi->query("SELECT * FROM jenis_pengiriman"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_jenis_pengiriman'] ?>" > <?php echo $pecah['kode_jenis_pengiriman'] ?> - <?php echo $pecah['nama_jenis_pengiriman'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form=group text-white">
		<label>Kota Asal</label>
		<select class="form-control" name="kode_kota_asal" required>
		<?php $ambil=$koneksi->query("SELECT * FROM kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_kota'] ?>" > <?php echo $pecah['kode_kota'] ?> - <?php echo $pecah['nama_kota'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form=group text-white">
		<label>Kota Tujuan</label>
		<select class="form-control" name="kode_kota_tujuan" required >
		<?php $ambil=$koneksi->query("SELECT * FROM kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_kota'] ?>" > <?php echo $pecah['kode_kota'] ?> - <?php echo $pecah['nama_kota'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	</div>
		<div class="form=group text-white">
		<label>Kategori Barang</label>
		<select class="form-control" name="kode_kategori" required>
		<?php $ambil=$koneksi->query("SELECT * FROM kategori"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_kategori'] ?>" > <?php echo $pecah['kode_kategori'] ?> - <?php echo $pecah['nama_kategori'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>Ongkir</label>
		<input type="text" class="form-control" name="ongkir" required>
	</div>
	
	<br>
	<button class="btn btn-primary" name="Simpan">Simpan</button>
</form></div></div></div></div></div></div>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO pengiriman
			(kode_pengiriman,kode_jenis_pengiriman,kode_kota_asal,kode_kota_tujuan,kode_kategori,Tarif_Pengiriman) VALUES('$_POST[kode_pengiriman]','$_POST[kode_jenis_pengiriman]','$_POST[kode_kota_asal]','$_POST[kode_kota_tujuan]','$_POST[kode_kategori]','$_POST[ongkir]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=pengiriman2'>";
	}
?>
