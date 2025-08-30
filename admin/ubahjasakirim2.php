
<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH JASA KIRIM</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT * FROM jasa_kirim WHERE kode_jasa_kirim='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<form method="post" enctype="multipart/form-data">
	<div class="form=group">
		<label>Kode Jasa Kirim</label>
		<input type="text" class="form-control" name="kode_jasa_kirim" value="<?php echo $pecah['kode_jasa_kirim'];?>"required>
	</div>
	<div class="form=group">
		<label>Nama Jasa Kirim </label>
		<input type="text" class="form-control" name="nama_jasa_kirim" value="<?php echo $pecah['nama_jasa_kirim'];?>"required>
	</div>
	<br>
	<button class="btn btn-primary" name="ubah"">Ubah </button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE jasa_kirim SET kode_jasa_kirim='$_POST[kode_jasa_kirim]',
	nama_jasa_kirim='$_POST[nama_jasa_kirim]' WHERE kode_jasa_kirim='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=jasakirim2';</script>";
}
?>
	