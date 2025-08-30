
<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH JENIS PENGIRIMAN</h1></div>
			</div>
			<div class="panel-body">

<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Jenis Pengiriman</label>
		<input type="text" class="form-control" name="kode_jenis_pengiriman"required>
	</div>
	<div class="form-group text-white">
		<label>Nama Jenis Pengiriman</label>
		<input type="text" class="form-control" name="nama_jenis_pengiriman"required>
	</div>
	<div class="form-group text-white">
		<label>Jasa Kirim</label>
		<select class="form-control" name="kode_jasa_kirim" >
		<?php $ambil=$koneksi->query("SELECT * FROM jasa_kirim"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_jasa_kirim'] ?>" > <?php echo $pecah['kode_jasa_kirim'] ?> - <?php echo $pecah['nama_jasa_kirim'] ?>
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
		$koneksi->query("INSERT INTO jenis_pengiriman 
			(kode_jenis_pengiriman,nama_jenis_pengiriman,kode_jasa_kirim) VALUES('$_POST[kode_jenis_pengiriman]','$_POST[nama_jenis_pengiriman]','$_POST[kode_jasa_kirim]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=sistempengiriman2'>";
	}
?>