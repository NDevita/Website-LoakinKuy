
<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH STATUS TRANSFER</h1></div>
			</div>
			<div class="panel-body">
<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Status Transfer</label>
		<input type="text" class="form-control" name="kode_status_transfer">
	</div>
	<div class="form-group text-white">
		<label>Keterangan Status Transfer</label>
		<input type="text" class="form-control" name="ket_status_transfer">
	</div>
	<br>
	<button class="btn btn-primary" name="Simpan">Simpan</button>
</form></div></div></div></div></div></div>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO status_transfer_penjual
			(kode_status_transfer,ket_status_transfer) VALUES('$_POST[kode_status_transfer]','$_POST[ket_status_transfer]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=statustransfer2 '>";
	}
?>
