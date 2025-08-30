<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH PEDAGANG</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT * FROM pedagang WHERE kode_pedagang='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<form method="post" enctype="multipart/form-data">
	<div class="form=group text-white">
		<label>Kode Pedagang</label>
		<input type="text" class="form-control" name="kode_pedagang" value="<?php echo $pecah['kode_pedagang'];?>">
	</div>
	<div class="form=group text-white">
		<label>Nama Pedagang</label>
		<input type="text" class="form-control" name="nama_pedagang" value="<?php echo $pecah['nama_pedagang'];?>">
	</div>
	<div class="form=group text-white">
		<label>Telepon Pedagang</label>
		<input type="text" class="form-control" name="telepon_pedagang" value="<?php echo $pecah['telepon_pedagang'];?>">
	</div>
	<div class="form=group text-white">
		<label>Kota</label>
		<select class="form-control" name="kode_kota" required>
		<?php $ambil=$koneksi->query("SELECT * FROM kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_kota'] ?>" > <?php echo $pecah['kode_kota'] ?> - <?php echo $pecah['nama_kota'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form=group text-white">
		<label>Kode Bank</label>
		<select class="form-control" name="kode_bank" >
		<?php $ambil=$koneksi->query("SELECT * FROM bank"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_bank'] ?>" > <?php echo $pecah['kode_bank'] ?> - <?php echo $pecah['nama_bank'] ?>
		</option>
        <?php } ?>
        </select>
	</div><br>
	<button class="btn btn-primary" name="ubah"">Ubah </button>
</form>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE pedagang SET kode_pedagang='$_POST[kode_pedagang]',
	nama_pedagang='$_POST[nama_pedagang]',telepon_pedagang='$_POST[telepon_pedagang]',kota='$_POST[kode_kota]',kode_bank='$_POST[kode_bank]' WHERE kode_pedagang='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=penjual2';</script>";
}
?>	