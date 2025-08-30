
<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH STATUS PENGIRIMAN</h1></div>
			</div>
			<div class="panel-body">
<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Status Pengiriman</label>
		<input type="text" class="form-control" name="kode_sk" required>
	</div>
	<div class="form-group text-white">
		<label>Keterangan Status Pengiriman</label>
		<input type="text" class="form-control" name="Ket_Sk" required>
	</div>
	<br>
	<button class="btn btn-primary" name="Simpan">Simpan</button>
</form></div></div></div></div></div></div>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO status_kirim
			(kode_SK,ket_SK) VALUES('$_POST[kode_sk]','$_POST[Ket_Sk]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=statuspengiriman2 '>";
	}
?>
