<h2> TAMBAH JASA PEMBAYARAN </h2>

<form method="post" enctype="multipart/form-data">
	<div class="form-group">
		<label>Kode Jasa Pembayaran</label>
		<input type="text" class="form-control" name="kode_jasa_pembayaran"required>
	</div>
	<div class="form-group">
		<label>Nama Jasa Pembayaran</label>
		<input type="text" class="form-control" name="nama_jasa_pembayaran"required>
	</div>
	<div class="form=group">
		<label>Nama Jenis Pembayaran</label>
		<select class="form-control" name="kode_jenis_pembayaran" required>
		<?php $ambil=$koneksi->query("SELECT * FROM jenis_pembayaran"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_jenis_pembayaran'] ?>" > <?php echo $pecah['kode_jenis_pembayaran'] ?> - <?php echo $pecah['nama_jenis_pembayaran'] ?>
		</option>
        <?php } ?>
        </select>
		</div>
	<div class="form-group">
		<label>No Rekening Pembayaran</label>
		<input type="text" class="form-control" name="no_rek_pembayaran"required>
	</div>
	<button class="btn btn-primary" name="Simpan">Simpan</button>
</form>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO jasa_pembayaran 
			(kode_jasa_pembayaran,nama_jasa_pembayaran,kode_jenis_pembayaran,no_rek_pembayaran) VALUES('$_POST[kode_jasa_pembayaran]','$_POST[nama_jasa_pembayaran]','$_POST[kode_jenis_pembayaran]','$_POST[no_rek_pembayaran]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index3.php?halaman=pembayaran3'>";
	}
?>