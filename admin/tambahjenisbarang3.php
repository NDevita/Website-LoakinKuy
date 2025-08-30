
<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH JENIS BARANG</h1></div>
			</div>
			<div class="panel-body">

<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Jenis</label>
		<input type="text" class="form-control" name="kode_jenis" required>
	</div>
	<div class="form-group text-white">
		<label>Nama Jenis</label>
		<input type="text" class="form-control" name="nama_jenis"required>
	</div>
	<br><button class="btn btn-success" name="Simpan">Simpan</button>
</form></div></div></div></div></div></div>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO jenis_barang 
			(kode_jenis,nama_jenis) VALUES('$_POST[kode_jenis]','$_POST[nama_jenis]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index3.php?halaman=jenisbarang3'>";
	}
?>