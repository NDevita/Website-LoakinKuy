<?php
include 'koneksi.php';
//jika belum login
if(!isset($_SESSION["pedagang"]))
{
	echo "<script>alert('Silahkan login');</script>";
	echo "<script>location='loginpenjual.php';</script>";
}
?>

<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH BARANG</h1></div>
			</div>
			<div class="panel-body">
	<form method="post" enctype="multipart/form-data">
	<div class="form=group text-white">
		<label>Kode Barang</label>
		<input type="text" class="form-control" name="kode_barang" required>
	</div>
	<div class="form=group text-white">
		<label>Tanggal Stok</label>
		<input type="date" class="form-control" name="tgl" required>
	</div>
	<div class="form=group text-white">
		<label>Nama Barang </label>
		<input type="text" class="form-control" name="nama_barang" required>
	</div>
	<div class="form=group text-white">
		<label>Deskripsi Barang </label>
		<input type="text" class="form-control" name="deskripsi_barang"required>
	</div>
	<div class="form=group text-white">
		<label>Foto</label>
		<input type="file" class="form-control" name="foto_barang" required>
	</div>
	<div class="form=group text-white">
		<label>Harga (Rp) </label>
		<input type="number" class="form-control" name="harga_barang" required>
	</div>
	<div class="form=group text-white">
		<label>Stok</label>
		<input type="number" class="form-control" name="stok" required>
	</div>
		<div class="form=group text-white">
		<label>Berat</label>
		<input type="number" class="form-control" name="berat_barang" required>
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
	<button class="btn btn-primary" name="simpan">Simpan </button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['simpan']))
{
	$nama=$_FILES['foto_barang']['name'];
		$lokasi=$_FILES['foto_barang']['tmp_name'];
		move_uploaded_file($lokasi,"../foto_barang/".$nama);
	$koneksi->query("INSERT INTO barang (kode_barang,tanggal_stok,nama_barang,deskripsi_barang,foto_barang,harga_barang,stok,berat_barang,kode_pedagang,kode_kelompok)VALUES('$_POST[kode_barang]',
	'$_POST[tgl]','$_POST[nama_barang]','$_POST[deskripsi_barang]','$nama','$_POST[harga_barang]','$_POST[stok]','$_POST[barat_barang]','$_POST[kode_pedagang]','$_POST[kode_kelompok]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index3.php?halaman=barang3'>";
	}
	?>