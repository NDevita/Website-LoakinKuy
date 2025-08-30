<h2><center> Ubah Faktur Rinci </h2>
<br/>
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
             <center> UBAH FAKTUR Rinci
            </div>
            <div class="card-body">
<form method="post" enctype="multipart/form-data">	
	<div class="form=group">
		<label> Status Pengiriman </label>
		<select class="form-control" name="id_status_pengiriman" required>
			<option value = "---">
		<?php $ambil1=$koneksi->query("SELECT * FROM status_kirim");?>
		<?php while($pecah=$ambil1->fetch_assoc()){?>
		<option value="<?php echo $pecah['kode_SK']?>"> <?php echo $pecah['kode_SK']?> --- <?php echo $pecah['ket_SK']?></option>
		<?php } ?>
		</select>
	</div><br/>
	<button class="btn btn-primary" name="ubah">Ubah </button>
</form>
</div> </div></div></div></div>
<?php
if(isset ($_POST['ubah']))
{
	$koneksi->query("UPDATE faktur_rinci SET 
		kode_SK='$_POST[id_status_pengiriman]'
	 WHERE kode_faktur_rinci='$_GET[id]'");
	
	echo "<script> alert('Data Berhasil di Ubah');</script>";
	echo "<script>location='index3.php?halaman=faktur3';</script>";
}
?>