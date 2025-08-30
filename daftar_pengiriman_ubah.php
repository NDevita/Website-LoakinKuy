<?php
session_start ();
//echo "<pre>";
//print_r($_SESSION);
//echo "</pre>";
include('koneksi.php');
$kota_penjual = $_GET['nama_kota'];
$kota_tujuan=$_SESSION["pembeli"]['kota'];

?>

<!doctype html>
<html lang="en">
 <head>
    <title>LOAKIN KUY - UBAH PENGIRIMAN</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Amatic+SC:400,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>

  <div class="container" style="margin-top: 5px">
      <div class="row">
        <div class="col-md-8 offset-md-2">
          <div class="card">
            <div class="card-header">
              PILIH OPSI PENGIRIMAN
            </div>
            <div class="card-body">
            <div class="col-md-8"> 
                <?php $noj=$_GET['no'];
                $no=1; ?>
                <?php $nop=0;$ongkir=[]; ?>
        <?php $totalpesanan=0; $totalbarang=0; $totalbelanja=0; ?>
        <?php $totalkeseluruhan = 0; ?>
             <?php $ambil1=$koneksi->query("SELECT * FROM pengiriman JOIN jenis_pengiriman ON pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman 
            JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim JOIN kategori ON pengiriman.kode_kategori=kategori.kode_kategori 
            JOIN kota ON pengiriman.kode_kota_asal=kota.kode_kota WHERE nama_kota= '$kota_penjual'");
                    $ambil2=$koneksi->query("SELECT * FROM pengiriman JOIN kota ON pengiriman.kode_kota_tujuan =kota.kode_kota 
                    WHERE kode_kota_tujuan='$kota_tujuan'  ")?>
                <div class='row'>
                    <?php while ($pecah=$ambil1->fetch_assoc() AND $pecah1=$ambil2->fetch_assoc() ) { ?>
                    <div class="col-md-25">
                    <ul class='thumbnails'>
                    <div class="card mb-15 product-wap rounded-0">
                    <div class="card rounded-12">
                        <h6> 
                           Dari <?php echo  $pecah['nama_kota']?> ke <?php echo $pecah1['nama_kota']?> 
                           ( <?php echo $pecah['nama_kategori']?>-<?php echo $pecah['nama_jasa_kirim']?> <?php echo $pecah['nama_jenis_pengiriman']?>) Rp. <?php echo $pecah['Tarif_Pengiriman']?> </h6>  

                                <a class="btn btn-success text-white mt-2" name="Tarif_Pengiriman" href ="checkoutt.php?Tarif_Pengiriman=<?php echo $pecah['Tarif_Pengiriman']; ?>&kode_pengiriman=<?php echo $pecah['kode_pengiriman']; ?>&no=<?php echo $noj?>"><i class="fas fa-check"></i></a><th> </th> 
                            </ul>
                        </div>
                    </div>
                    </div>
                    </ul>
                    </div>
                
                    <?php }  ;?></div></div> </div></div>
              </div></div> </div> </div>
  
</body>