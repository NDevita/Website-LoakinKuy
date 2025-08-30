
<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center text-white"><h1 class="h4 text-gray-900 mb-4">UBAH BARANG</h1></div>
			</div>
			<div class="panel-body">

<br/>
<?php
$ambil=$koneksi->query("SELECT*FROM barang join kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok WHERE kode_barang='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>

<form method="post" enctype="multipart/form-data">
	<div class="form=group text-white">
		<label>Kode Barang</label>
		<input type="text" class="form-control" name="kode_barang" value="<?php echo $pecah['kode_barang'];?>"required>
	</div>
	<div class="form=group text-white">
		<label>Nama Barang</label>
		<input type="text" class="form-control" name="nama_barang" value="<?php echo $pecah['nama_barang'];?>"required>
	</div>
	<div class="form=group text-white">
		<label>Deskripsi Barang</label>
		<input type="text" class="form-control" name="deskripsi_barang" value="<?php echo $pecah['deskripsi_barang'];?>"required>
	</div>
	<div class="form=group text-white">
		<label>Foto</label>
		<input type="file" class="form-control" name="foto_barang"required>
	</div>
	<div class="form=group text-white">
		<label>Harga</label>
		<input type="text" class="form-control" name="harga_barang" value="<?php echo $pecah['harga_barang'];?>"required>
	</div>
	<div class="form=group text-white">
		<label>Stok</label>
		<input type="text" class="form-control" name="stok" value="<?php echo $pecah['stok'];?>"required>
	</div>
	<div class="form=group text-white">
		<label>Berat</label>
		<input type="text" class="form-control" name="berat" value="<?php echo $pecah['berat_barang'];?>"required>
	</div>
	<div class="form=group text-white">
		<label>Nama Pedagang</label>
		<select class="form-control" name="kode_pedagang" required>
		<?php $ambil=$koneksi->query("SELECT * FROM pedagang"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_pedagang'] ?>" > <?php echo $pecah['kode_pedagang'] ?> - <?php echo $pecah['nama_pedagang'] ?>
		</option>
        <?php } ?>
        </select>
		</div>
	<div class="form=group text-white">
		<label>Nama Kelompok</label>
		<select class="form-control" name="kode_kelompok" required>
		<?php $ambil=$koneksi->query("SELECT * FROM kelompok_barang"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_kelompok'] ?>" > <?php echo $pecah['kode_kelompok'] ?> - <?php echo $pecah['nama_kelompok'] ?>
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
	$nama=$_FILES['foto_barang']['name'];
		$lokasi=$_FILES['foto_barang']['tmp_name'];
		move_uploaded_file($lokasi,"../foto_barang/".$nama);
	$koneksi->query("UPDATE barang SET kode_barang='$_POST[kode_barang]',nama_barang='$_POST[nama_barang]',deskripsi_barang='$_POST[deskripsi_barang]',harga_barang='$_POST[harga_barang]',
	foto_barang='$nama',stok='$_POST[stok]',berat_barang='$_POST[berat_barang]', kode_pedagang='$_POST[kode_pedagang]',kode_kelompok='$_POST[kode_kelompok]' WHERE kode_barang='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=barang2';</script>";
}
?>