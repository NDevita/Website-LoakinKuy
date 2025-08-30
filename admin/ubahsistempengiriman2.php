<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH JENIS PENGIRIMAN</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT*FROM jenis_pengiriman WHERE kode_jenis_pengiriman='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>

<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Jenis Pengiriman</label>
		<input type="text" class="form-control" name="kode_jenis_pengiriman" value="<?php echo $pecah['kode_jenis_pengiriman'];?>">
	</div>
	<div class="form-group text-white">
		<label>Nama Jenis Pengiriman</label>
		<input type="text" class="form-control" name="nama_jenis_pengiriman" value="<?php echo $pecah['nama_jenis_pengiriman'];?>">
	</div> 
	<div class="form-group text-white">
		<label>Jasa Kirim</label>
		<select class="form-control" name="kode_jasa_kirim" >
		<?php $ambil=$koneksi->query("SELECT * FROM jasa_kirim"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_jasa_kirim'] ?>" > <?php echo $pecah['kode_jasa_kirim'] ?> - <?php echo $pecah['nama_jasa_kirim'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<br>
	<button class="btn btn-primary" name="ubah"">Ubah </button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE jenis_pengiriman SET kode_jenis_pengiriman='$_POST[kode_jenis_pengiriman]',
	nama_jenis_pengiriman='$_POST[nama_jenis_pengiriman]',kode_jasa_kirim='$_POST[kode_jasa_kirim]'WHERE kode_jenis_pengiriman='$_GET[id]'");
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=sistempengiriman2';</script>";
}
?>