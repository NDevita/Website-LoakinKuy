<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH PEDAGANG</h1></div>
			</div>
			<div class="panel-body">


<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Pedagang</label>
		<input type="text" class="form-control" name="kode_pedagang" required>
	</div>
	<div class="form-group text-white">
		<label>Nama Pedagang</label>
		<input type="text" class="form-control" name="nama_pedagang" required>
	</div>
	<div class="form-group text-white">
		<label>Telepon Pedagang</label>
		<input type="text" class="form-control" name="telepon_pedagang"required>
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
	<div class="form=group text-white">
		<label>Kode Bank</label>
		<select class="form-control" name="kode_bank" >
		<?php $ambil=$koneksi->query("SELECT * FROM bank"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_bank'] ?>" > <?php echo $pecah['kode_bank'] ?> - <?php echo $pecah['nama_bank'] ?>
		</option>
        <?php } ?>
        </select>
	</div><br>
	<button class="btn btn-primary" name="Simpan">Simpan</button>
</form></div></div></div></div></div></div>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO pedagang 
			(kode_pedagang,nama_pedagang,telepon_pedagang,kota,kode_bank) VALUES('$_POST[kode_pedagang]','$_POST[nama_pedagang]','$_POST[telepon_pedagang]','$_POST[kode_kota]', '$_POST[kode_bank]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=penjual2'>";
	}
?>
