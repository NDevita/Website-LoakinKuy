<?php
	include 'koneksi.php';
	$id=$_GET['id'];
	$diambil=$koneksi->query("SELECT * FROM faktur_rinci join status_transfer_penjual on faktur_rinci.kode_status_transfer=status_transfer_penjual.kode_status_transfer inner join pengiriman on faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman inner join 
	pedagang on faktur_rinci.kode_pedagang=pedagang.kode_pedagang inner join status_kirim on faktur_rinci.kode_SK=status_kirim.kode_SK join faktur on faktur_rinci.kode_faktur=faktur.kode_faktur join pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
	where kode_faktur_rinci='$id'");
	$pecah=$diambil->fetch_assoc();
?>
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
<div class="alert alert-danger">
		Pembeli atas nama <strong> <?php echo $pecah['nama_pembeli']?>  </strong> dengan nomor nota  <strong> <?php echo $pecah['kode_faktur_rinci']?> </strong> telah mengkomplain pesanan pada tanggal  <strong><?php echo $pecah['tanggal_rinci']?> </strong> <br>
		Silakan hubungi nomor  <strong><?php echo $pecah['telepon_pedagang']?> </strong>
		</div>
		<center><a href="index2.php?halaman=faktur2" class="btn-primary btn"> Kembali </a></center></button>
