<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH DISKON</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT*FROM diskon WHERE kode_diskon='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>

<form method="post" enctype="multipart/form-data">
	<div class="form=group">
		<label>Kode Diskon</label>
		<input type="text" class="form-control" name="kode_diskon" value="<?php echo $pecah['kode_diskon'];?>"required>
	</div>
	<div class="form=group">
		<label>Jenis Diskon</label>
		<input type="text" class="form-control" name="jenis_diskon" value="<?php echo $pecah['jenis_diskon'];?>"required>
	</div>
    <div class="form=group">
		<label>Total Diskon</label>
		<input type="text" class="form-control" name="jumlah_diskon" value="<?php echo $pecah['harga_diskon'];?>"required>
	</div>
    <br>
	<button class="btn btn-primary" name="ubah">Ubah </button>
</form>
</div></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE diskon SET kode_diskon='$_POST[kode_diskon]',jenis_diskon='$_POST[jenis_diskon]',harga_diskon='$_POST[jumlah_diskon]' WHERE kode_diskon='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=diskon2';</script>";
}
?>