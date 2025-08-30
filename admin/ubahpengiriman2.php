<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH PENGIRIMAN</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT*FROM pengiriman WHERE kode_pengiriman='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>

<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Pengiriman</label>
		<input type="text" class="form-control" name="kode_pengiriman" value="<?php echo $pecah['kode_pengiriman'];?>" required>
	</div>
	<div class="form-group text-white">
		<label>Kode Jenis Pengiriman</label>
		<select class="form-control" name="kode_jenis_pengiriman" required>
		<?php $ambil=$koneksi->query("SELECT * FROM jenis_pengiriman"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_jenis_pengiriman'] ?>" > <?php echo $pecah['kode_jenis_pengiriman'] ?> - <?php echo $pecah['kode_jenis_pengiriman'] ?> - <?php echo $pecah['nama_jenis_pengiriman'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>Kota Asal</label>
		<select class="form-control" name="kode_kota_asal" required>
		<?php $ambil=$koneksi->query("SELECT * FROM kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_kota'] ?>" > <?php echo $pecah['kode_kota'] ?> - <?php echo $pecah['nama_kota'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>Kota Tujuan</label>
		<select class="form-control" name="kode_kota_tujuan" required>
		<?php $ambil=$koneksi->query("SELECT * FROM kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_kota'] ?>" > <?php echo $pecah['kode_kota'] ?> - <?php echo $pecah['nama_kota'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>Kategori Barang</label>
		<select class="form-control" name="kode_kategori" required>
		<?php $ambil=$koneksi->query("SELECT * FROM kategori"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_kategori'] ?>" > <?php echo $pecah['kode_kategori'] ?> - <?php echo $pecah['nama_kategori'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>Ongkir</label>
		<input type="text" class="form-control" name="ongkir" required>
	</div>

	<button class="btn btn-primary" name="ubah">Ubah</button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE pengiriman SET kode_pengiriman='$_POST[kode_pengiriman]', kode_kategori='$_POST[kode_kategori]',
	kode_jenis_pengiriman='$_POST[kode_jenis_pengiriman]',kode_kota_asal='$_POST[kode_kota_asal]',kode_kota_tujuan='$_POST[kode_kota_tujuan]',Tarif_Pengiriman='$_POST[ongkir]' WHERE kode_pengiriman='$_GET[id]'");
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=pengiriman2';</script>";
}
?>