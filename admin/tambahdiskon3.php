
<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH DISKON</h1></div>
			</div>
			<div class="panel-body">
<form method="post" enctype="multipart/form-data">
	<div class="form-group">
		<label class="control-label col-md-4">Kode Diskon</label>
		<input type="text" class="form-control" name="kode_diskon" required>
	</div>
	<div class="form-group">
		<label>Jenis Diskon</label>
		<input type="text" class="form-control" name="jenis_diskon" required>
	</div>
    <div class="form-group">
		<label>Total Diskon</label>
		<input type="text" class="form-control" name="harga_diskon" required>
	</div>
	<br><button class="btn btn-primary" name="Simpan">Simpan</button>
</form>
</div></div></div></div></div></div>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO diskon
			(kode_diskon,jenis_diskon,harga_diskon) VALUES('$_POST[kode_diskon]','$_POST[jenis_diskon]','$_POST[harga_diskon]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index3.php?halaman=diskon3'>";
	}
?>
