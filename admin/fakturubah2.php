
<?php
$ambil=$koneksi->query("SELECT * FROM faktur WHERE kode_faktur='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<div class="container" style="margin-top: 5px">
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <div class="card">
            <div class="card-header">
              UBAH FAKTUR BELI
            </div>
            <div class="card-body">
<form method="post" enctype="multipart/form-data">
	<div class="form=group">
		<label>Id Faktur Beli </label>
		<input type="text" class="form-control" name="id_faktur_beli" value="<?php echo $pecah['kode_faktur'];?>">
	</div> <br/>

	<div class="form=group">
		<label>Total Bayar </label>
		<input type="text" class="form-control" name="tot_bayar" value="<?php echo $pecah['total_bayarF'];?>">
	</div> <br/>

	<div class="form=group">
		<label>Total Barang </label>
		<input type="text" class="form-control" name="tot_barang" value="<?php echo $pecah['total_barangF'];?>">
	</div> <br/>

	<div class="form=group">
		<label> QTY </label>
		<input type="text" class="form-control" name="qty" value="<?php echo $pecah['qty'];?>">
	</div> <br/>

	<div class="form=group">
		<label> No Pembayaran </label>
		<input type="text" class="form-control" name="no_pembayaran" value="<?php echo $pecah['no_pembayaran'];?>">
	</div> <br/>

	<div class="form=group">
		<label> No Rekening Pembeli </label>
		<input type="text" class="form-control" name="no_rekening" value="<?php echo $pecah['no_rekening'];?>">
	</div> <br/>

	<div class="form=group">
		<label>Tanggal Pembayaran </label>
		<input type="date" class="form-control" name="tgl" value="<?php echo $pecah['tanggalF'];?>">
	</div><br/>

	<div class="form=group">
		<label> Id Jasa Pembayaran </label>
		<select class="form-control" name="id_jasa_pembayaran" required>
			<option value = "---">
		<?php $ambil1=$koneksi->query("SELECT * FROM jasa_pembayaran");?>
		<?php while($pecah=$ambil1->fetch_assoc()){?>
		<option value="<?php echo $pecah['kode_jasa_pembayaran']?>"> <?php echo $pecah['kode_jasa_pembayaran']?> --- <?php echo $pecah['nama_jasa_pembayaran']?></option>
		<?php } ?>
		</select>
	</div><br/>

	<div class="form=group">
		<label> Id Pembeli </label>
		<select class="form-control" name="id_pembeli" required>
			<option value = "---">
		<?php $ambil1=$koneksi->query("SELECT * FROM pembeli");?>
		<?php while($pecah=$ambil1->fetch_assoc()){?>
		<option value="<?php echo $pecah['kode_pembeli']?>"> <?php echo $pecah['kode_pembeli']?> --- <?php echo $pecah['nama_pembeli']?></option>
		<?php } ?>
		</select>
	</div><br/>

	<div class="form=group">
		<label> Id Status Pembayaran </label>
		<select class="form-control" name="id_status_pembayaran" required>
			<option value = "---">
		<?php $ambil1=$koneksi->query("SELECT * FROM status_bayar");?>
		<?php while($pecah=$ambil1->fetch_assoc()){?>
		<option value="<?php echo $pecah['kode_SB']?>"> <?php echo $pecah['kode_SB']?> --- <?php echo $pecah['keterangan_SB']?></option>
		<?php } ?>
		</select>
	</div><br/>

	
	<button class="btn btn-primary" name="ubah">Ubah </button>
</form>
</div> </div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE faktur SET kode_faktur='$_POST[id_faktur_beli]', kode_jasa_pembayaran='$_POST[id_jasa_pembayaran]', kode_pembeli='$_POST[id_pembeli]', kode_SB='$_POST[id_status_pembayaran]', total_barangF='$_POST[tot_barang]', total_bayarF='$_POST[tot_bayar]', qty='$_POST[qty]', tanggalF='$_POST[tgl]', no_pembayaran='$_POST[no_pembayaran]', no_rekening='$_POST[no_rekening]'
	 WHERE kode_faktur='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil di Ubah');</script>";
	echo "<script>location='index2.php?halaman=nota2';</script>";
}
?>