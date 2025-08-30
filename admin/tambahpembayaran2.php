
<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH JASA PEMBAYARAN</h1></div>
			</div>
			<div class="panel-body">

<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Jasa Pembayaran</label>
		<input type="text" class="form-control" name="kode_jasa_pembayaran"required>
	</div>
	<div class="form-group text-white">
		<label>Nama Jasa Pembayaran</label>
		<input type="text" class="form-control" name="nama_jasa_pembayaran"required>
	</div>
	<div class="form=group text-white">
		<label>Nama Jenis Pembayaran</label>
		<select class="form-control" name="kode_jenis_pembayaran" required>
		<?php $ambil=$koneksi->query("SELECT * FROM jenis_pembayaran"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_jenis_pembayaran'] ?>" > <?php echo $pecah['kode_jenis_pembayaran'] ?> - <?php echo $pecah['nama_jenis_pembayaran'] ?>
		</option>
        <?php } ?>
        </select>
		</div>
	<hr class="sidebar-divider">
	<button class="btn btn-primary" name="Simpan">Simpan</button>
</form></div></div></div></div></div></div>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO jasa_pembayaran 
			(kode_jasa_pembayaran,nama_jasa_pembayaran,kode_jenis_pembayaran) VALUES('$_POST[kode_jasa_pembayaran]','$_POST[nama_jasa_pembayaran]','$_POST[kode_jenis_pembayaran]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=jasapembayaran2'>";
	}
?>