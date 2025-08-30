<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH KOTA TUJUAN</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT * FROM kota_tujuan WHERE kode_kota_tujuan='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<form method="post" enctype="multipart/form-data">
	<div class="form=group">
		<label>Kode Kota Tujuan</label>
		<input type="text" class="form-control" name="kode_kota_tujuan" value="<?php echo $pecah['kode_kota_tujuan'];?>">
	</div>
	<div class="form=group">
		<label>Nama Kota Tujuan</label>
		<input type="text" class="form-control" name="nama_kota_tujuan" value="<?php echo $pecah['nama_kota_tujuan'];?>">
	</div>
	<br>
	<button class="btn btn-primary" name="ubah"">Ubah </button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE kota_tujuan SET kode_kota_tujuan='$_POST[kode_kota_tujuan]',
	nama_kota_tujuan='$_POST[nama_kota_tujuan]' WHERE kode_kota_tujuan='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=tujuan2';</script>";
}
?>
	