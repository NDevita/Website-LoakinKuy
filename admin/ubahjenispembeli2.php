<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH JENIS PEMBELI</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT * FROM jenis_pembeli WHERE kode_jenis_pembeli='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<form method="post" enctype="multipart/form-data">
	<div class="form=group">
		<label>Kode Jenis Pembeli</label>
		<input type="text" class="form-control" name="kode_jenis_pembeli" value="<?php echo $pecah['kode_jenis_pembeli'];?>"required>
	</div>
	<div class="form=group">
		<label>Keterangan Pembeli </label>
		<input type="text" class="form-control" name="keterangan_pembeli" value="<?php echo $pecah['keterangan_pembeli'];?>"required>
	</div>
	<br>
	<button class="btn btn-primary" name="ubah"">Ubah </button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE jenis_pembeli SET kode_jenis_pembeli='$_POST[kode_jenis_pembeli]',
	keterangan_pembeli='$_POST[keterangan_pembeli]' WHERE kode_jenis_pembeli='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=jenispembeli2';</script>";
}
?>
	