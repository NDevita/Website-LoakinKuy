<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">UBAH STATUS PEMBAYARAN</h1></div>
			</div>
			<div class="panel-body">
<?php
$ambil=$koneksi->query("SELECT * FROM status_bayar WHERE kode_SB='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<form method="post" enctype="multipart/form-data">
	<div class="form=group text-white">
		<label>Kode Status Pembayaran</label>
		<input type="text" class="form-control" name="kode_SB" value="<?php echo $pecah['kode_SB'];?>">
	</div>
	<div class="form=group text-white">
		<label>Keterangan Status Pembayaran</label>
		<input type="text" class="form-control" name="keterangan_SB" value="<?php echo $pecah['keterangan_SB'];?>">
	</div>
	<br>
	<button class="btn btn-primary" name="ubah"">Ubah </button>
</form></div></div></div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE status_bayar SET kode_SB='$_POST[kode_SB]',
	keterangan_SB='$_POST[keterangan_SB]' WHERE kode_SB='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil Diubah');</script>";
	echo "<script>location='index2.php?halaman=statuspembayaran2';</script>";
}
?>
	