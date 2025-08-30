<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH KELOMPOK BARANG</h1></div>
			</div>
			<div class="panel-body">

<br>
<form method="post" enctype="multipart/form-data">
	<div class="form=group text-white">
		<label>Kode Kelompok</label>
		<input type="text" class="form-control" name="kode_kelompok" required>
	</div>
	<div class="form=group text-white">
		<label>Nama Kelompok</label>
		<input type="text" class="form-control" name="nama_kelompok" required>
	</div>
		<div class="form=group text-white">
		<label>Nama Jenis</label>
		<select class="form-control" name="kode_jenis" required>
		<?php $ambil=$koneksi->query("SELECT * FROM jenis_barang"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_jenis'] ?>" > <?php echo $pecah['kode_jenis'] ?> - <?php echo $pecah['nama_jenis'] ?>
		</option>
        <?php } ?>
	</select>	
	</div>
	<br>
	<button class="btn btn-primary" name="tambah">Tambah </button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['tambah']))
{
	$koneksi->query("INSERT INTO kelompok_barang(kode_kelompok,nama_kelompok,kode_jenis) VALUES('$_POST[kode_kelompok]',
	'$_POST[nama_kelompok]','$_POST[kode_jenis]')");
	
	echo "<script> alert('Data Berhasil Ditambah');</script>";
	echo "<script>location='index3.php?halaman=kelompokbarang3';</script>";
}
?>
	