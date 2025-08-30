<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH KELOMPOK BARANG</h1></div>
			</div>
			<div class="panel-body">

<br>
<?php
$ambil=$koneksi->query("SELECT * FROM kelompok_barang WHERE kode_kelompok='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<form method="post" enctype="multipart/form-data">
	<div class="form=group">
		<label>Kode Kelompok</label>
		<input type="text" class="form-control" name="kode_kelompok" value="<?php echo $pecah['kode_kelompok'];?>"required>
	</div>
	<div class="form=group">
		<label>Nama Kelompok</label>
		<input type="text" class="form-control" name="nama_kelompok" value="<?php echo $pecah['nama_kelompok'];?>"required>
	</div>
		<div class="form=group">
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
	<button class="btn btn-primary" name="ubah">Ubah </button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE kelompok_barang SET kode_kelompok='$_POST[kode_kelompok]',
	nama_kelompok='$_POST[nama_kelompok]',kode_jenis='$_POST[kode_jenis]' WHERE kode_kelompok='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index3.php?halaman=kelompokbarang3';</script>";
}
?>
	