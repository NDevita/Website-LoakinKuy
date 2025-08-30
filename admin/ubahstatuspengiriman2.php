<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH STATUS PENGIRIMAN</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT * FROM status_kirim WHERE kode_SK='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<form method="post" enctype="multipart/form-data">
	<div class="form=group text-white">
		<label>ID Status Pengiriman</label>
		<input type="text" class="form-control" name="kode_SK" value="<?php echo $pecah['kode_SK'];?>">
	</div>
	<div class="form=group text-white">
		<label>Nama Jasa Kirim </label>
		<input type="text" class="form-control" name="ket_SK" value="<?php echo $pecah['ket_SK'];?>">
	</div>
	<br>
	<button class="btn btn-primary" name="ubah"">Ubah </button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE status_kirim SET kode_SK='$_POST[kode_SK]',
	ket_SK='$_POST[ket_SK]' WHERE kode_SK='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=statuspengiriman2';</script>";
}
?>
	