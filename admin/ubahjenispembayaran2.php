<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH JENIS PEMBAYARAN</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT * FROM jenis_pembayaran WHERE kode_jenis_pembayaran='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<form method="post" enctype="multipart/form-data">
	<div class="form=group">
		<label>Kode Jenis Pembayaran</label>
		<input type="text" class="form-control" name="kode_jenis_pembayaran" value="<?php echo $pecah['kode_jenis_pembayaran'];?>"required>
	</div>
	<div class="form=group">
		<label>Nama Jenis Pembayaran</label>
		<input type="text" class="form-control" name="nama_jenis_pembayaran" value="<?php echo $pecah['nama_jenis_pembayaran'];?>"required>
	</div>
	<br>
	<button class="btn btn-primary" name="ubah"">Ubah </button>
</form></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE jenis_pembayaran SET kode_jenis_pembayaran='$_POST[kode_jenis_pembayaran]',
	nama_jenis_pembayaran='$_POST[nama_jenis_pembayaran]' WHERE kode_jenis_pembayaran='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=jenispembayaran2';</script>";
}
?>
	