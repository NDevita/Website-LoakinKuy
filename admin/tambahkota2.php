<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH KOTA</h1></div>
			</div>
			<div class="panel-body">

<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Kota</label>
		<input type="text" class="form-control" name="ID_Tujuan" required>
	</div>
	<div class="form-group text-white">
		<label>Nama Kota</label>
		<input type="text" class="form-control" name="Nama_Kota" required>
	</div><br>
	<button class="btn btn-primary" name="Simpan">Simpan</button>
</form></div></div></div></div></div></div>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO kota
			(kode_kota,nama_kota) VALUES('$_POST[ID_Tujuan]','$_POST[Nama_Kota]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=kota2'>";
	}
?>
