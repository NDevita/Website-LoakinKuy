

<?php
include 'koneksi.php';
$ambil=$koneksi->query("SELECT * FROM faktur_rinci WHERE kode_faktur_rinci='$_GET[id]'");
$pecah=$ambil->fetch_assoc ();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Loakin Kuy</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>
<div class="container" style="margin-top: 5px">
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <div class="card">
            <div class="card-header">
              TAMBAH FAKTUR BELI
            </div>
            <div class="card-body">
<form method="post" enctype="multipart/form-data">
	<div class="form=group">
		<label>Id Faktur Rinci </label>
		<input type="text" class="form-control" name="id_faktur_rinci" value="<?php echo $pecah['kode_faktur_rinci'];?>">
	</div> <br/>

	<div class="form=group">
		<label>Tanggal Rinci </label>
		<input type="date" class="form-control" name="tgl_rinci" value="<?php echo $pecah['tanggal_rinci'];?>">
	</div> <br/>

	<div class="form=group">
		<label>Transfer Uang Penjual</label>
		<input type="text" class="form-control" name="transfer_uang_penjual" value="<?php echo $pecah['transfer_uang_penjual'];?>">
	</div> <br/>

	<div class="form=group">
		<label> QTY Barang Per-Toko</label>
		<input type="text" class="form-control" name="qty_barang_per_toko" value="<?php echo $pecah['QTY_barang_pertoko'];?>">
	</div> <br/>

	<div class="form=group">
		<label> Total Bayar </label>
		<input type="text" class="form-control" name="total_bayar" value="<?php echo $pecah['total_rinci'];?>">
	</div> <br/>

	<div class="form=group">
		<label> Id Status Pengiriman </label>
		<select class="form-control" name="id_status_pengiriman" required>
			<option value = "---">
		<?php $ambil1=$koneksi->query("SELECT * FROM status_kirim");?>
		<?php while($pecah=$ambil1->fetch_assoc()){?>
		<option value="<?php echo $pecah['kode_SK']?>"> <?php echo $pecah['kode_SK']?> --- <?php echo $pecah['ket_SK']?></option>
		<?php } ?>
		</select>
	</div><br/>

	<div class="form=group">
		<label> Id Status Transfer Penjual </label>
		<select class="form-control" name="id_status_transfer_penjual" required>
			<option value = "---">
		<?php $ambil1=$koneksi->query("SELECT * FROM status_transfer_penjual");?>
		<?php while($pecah=$ambil1->fetch_assoc()){?>
		<option value="<?php echo $pecah['kode_status_transfer']?>"> <?php echo $pecah['kode_status_transfer']?> --- <?php echo $pecah['ket_status_transfer']?></option>
		<?php } ?>
		</select>
	</div><br/>

	<div class="form=group">
		<label> Id Penjual </label>
		<select class="form-control" name="id_penjual" required>
			<option value = "---">
		<?php $ambil1=$koneksi->query("SELECT * FROM pedagang");?>
		<?php while($pecah=$ambil1->fetch_assoc()){?>
		<option value="<?php echo $pecah['kode_pedagang']?>"> <?php echo $pecah['kode_pedagang']?> --- <?php echo $pecah['nama_pedagang']?></option>
		<?php } ?>
		</select>
	</div><br/>

	<div class="form=group">
		<label> Id Daftar Pengiriman </label>
		<select class="form-control" name="id_daftar_pengiriman" required>
			<option value = "---">
		<?php $ambil1=$koneksi->query("SELECT * FROM pengiriman");?>
		<?php while($pecah=$ambil1->fetch_assoc()){?>
		<option value="<?php echo $pecah['kode_pengiriman']?>"> <?php echo $pecah['kode_pengiriman']?></option>
		<?php } ?>
		</select>
	</div><br/>

	<div class="form=group">
		<label> Id Faktur Beli </label>
		<select class="form-control" name="id_faktur_beli" required>
			<option value = "---">
		<?php $ambil1=$koneksi->query("SELECT * FROM faktur");?>
		<?php while($pecah=$ambil1->fetch_assoc()){?>
		<option value="<?php echo $pecah['kode_faktur']?>"> <?php echo $pecah['kode_faktur']?></option>
		<?php } ?>
		</select>
	</div><br/>
	
	<button class="btn btn-primary" name="ubah">Ubah </button>
</form>
</div> </div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE faktur_rinci SET kode_faktur_rinci='$_POST[id_faktur_rinci]', kode_faktur='$_POST[id_faktur_beli]',
		kode_SK='$_POST[id_status_pengiriman]',
	 tanggal_rinci='$_POST[tgl_rinci]', 
	 kode_pengiriman='$_POST[id_daftar_pengiriman]', 
	 kode_status_transfer='$_POST[id_status_transfer_penjual]',
     kode_pedagang='$_POST[id_penjual]', 
	  transfer_uang_penjual='$_POST[transfer_uang_penjual]', QTY_barang_pertoko='$_POST[qty_barang_per_toko]', total_rinci='$_POST[total_bayar]'
	 WHERE kode_faktur_rinci='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil di Ubah');</script>";
	echo "<script>location='index2.php?halaman=faktur2';</script>";
}
?>