<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH KOTA</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT * FROM kota WHERE kode_kota='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<form method="post" enctype="multipart/form-data">
	<div class="form=group">
		<label>Kode Kota</label>
		<input type="text" class="form-control" name="kode_kota" value="<?php echo $pecah['kode_kota'];?>"required>
	</div>
	<div class="form=group">
		<label>Nama Kota</label>
		<input type="text" class="form-control" name="nama_kota" value="<?php echo $pecah['nama_kota'];?>"required>
	</div>
	<br>
	<button class="btn btn-primary" name="ubah"">Ubah </button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE kota SET kode_kota='$_POST[kode_kota]',
	nama_kota='$_POST[nama_kota]' WHERE kode_kota='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=kota2';</script>";
}
?>
	