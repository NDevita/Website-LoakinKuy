<?php
session_start();
if(!isset($_SESSION["pembeli"]))
{
	echo "<script>alert('Silahkan login');</script>";
	echo "<script>location='login.php';</script>";
}
include('koneksi.php');

if(!isset($_SESSION["keranjang"]))
{
	echo "<script>alert('Silahkan belanja dulu');</script>";
	echo "<script>location='index1.php';</script>";
}
if(!isset($_SESSION["login"]['kota']))
{
 
}
include('koneksi.php');

if(!isset($_SESSION["keranjang"]))
{
 
}
if(!isset($_GET["no"]))
{
 
}
else
{
 $nol=$_GET["no"];
 $_SESSION["ongkir"][$nol]=$_GET["Tarif_Pengiriman"];
 $_SESSION["tarif"][$nol]=$_GET['kode_pengiriman'];
 echo $_SESSION["ongkir"][$nol];
 
}
?>
<!doctype html>
<html lang="en">
 <head>
    <title>LOAKIN KUY - CHECKOUT</title>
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

<body>
 <br>
<section class="konten">
 <h4 class="text-center mb-4"> CHECKOUT</h4>
 <div class="col-md-12">
  <div class="col-md-12">
 <br>
 <div class="row">
  <div class="col-md-4">
  <label>Nama Pembeli</label>
   <div class="form-group"> 
    <input type="text" readonly value="<?php echo $_SESSION["pembeli"]['nama_pembeli']?>"class="form-control">
   </div>
  </div>
  <div class="col-md-4">
  <label>Alamat</label>
   <div class="form-group"> 
   <input type="text" readonly value="<?php echo $_SESSION["pembeli"]['alamat_pembeli']?>"class="form-control">
   </div>
  </div>
  <div class="col-md-2">
   <label>No Handphone Pembeli</label>
   <div class="form-group"> 
    <input type="text" readonly value="<?php echo $_SESSION["pembeli"]['telepon_pembeli']
    ?>"class="form-control">
   </div>
  </div>
  <div class="col-md-2">
   <label>Kota Pembeli</label>
   <div class="form-group"> 
    <?php $kota_pembeli=$_SESSION["pembeli"]['kota'];
    $ambilll=$koneksi->query("SELECT * FROM pembeli join kota on pembeli.kota=kota.kode_kota WHERE kota='$kota_pembeli' "); 
     $pecahhh=$ambilll->fetch_assoc();
     ?>
    <input type="text" readonly value="<?php echo $pecahhh['nama_kota'] ?>"class="form-control">
   </div>
  </div>
 </div>

 <br/>
 <div class="table-wrap">


   <?php $penjual=[]; $noo=0;?>
   <?php $totalkeseluruhan = 0; $Sub_Total=0; $Total_Barang=0; ?>
   <?php foreach ($_SESSION['keranjang'] as $Kode_Barang => $QTY): ?>
   <?php $ambil=$koneksi->query("SELECT * FROM barang JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang JOIN kota ON pedagang.kota=kota.kode_kota WHERE kode_barang='$Kode_Barang' "); 
     $pecah=$ambil->fetch_assoc(); ?>
   <?php 
   if ($noo == 0) { $penjual[]=$pecah['kode_pedagang']; $noo++;}
   else {$tc=0;$tcc=0;
    foreach($penjual as $id)
     if($id==$pecah['kode_pedagang']) {$tcc++;}
     if($tc==$tcc){$penjual[]=$pecah['kode_pedagang']; $noo++;}
     $tc++;
    }
     endforeach; 
   
   ?>
<?php $nop=0; $nopp=1; $ongkir=[]; $tarif=[]; $tot_sub=[]; $totalbarang=[];?>
<?php foreach ($penjual as $id): ?> 
 <?php 
  $barang=[];
  $qtyy=[];
  foreach ($_SESSION['keranjang'] as $Kode_Barang => $QTY): 
  $ambil=$koneksi->query("SELECT * FROM barang JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang JOIN kota ON pedagang.kota=kota.kode_kota WHERE kode_barang='$Kode_Barang' AND pedagang.kode_pedagang='$id'"); 
  $pecah=$ambil->fetch_assoc();
  if (empty($pecah['kode_barang'])) {;}
  else{$barang[]= $pecah['kode_barang'];
    $qtyy[]= $QTY;}
endforeach;
 ?>
  <p><p><p>
  <table class="table">
  <thead class="thead-primary">
  <tr>
   <th> No</th>
   <th> Penjual </th>
   <th> Kota Penjual </th>
   <th> Barang </th>
   <th> Harga </th>
   <th> Berat </th>
   <th> QTY </th>
   <th> Sub Harga</th> 
   <th></th> 
  </tr>
  </thead>
  <tbody class="tbody-primary">
  <?php $no=1; ?>
  <?php $totalpesanan=0; $totalbelanja=0; $noj=0?>
  <?php $berat_ttl=0; ?>
  <?php foreach ($barang as $Kode_Barang): ?>
   <!--Menampilkan Produk yang diperulangkan dari id produk line 64-->
  <?php $ambil=$koneksi->query("SELECT * FROM barang JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang JOIN kota ON pedagang.kota=kota.kode_kota WHERE kode_barang='$Kode_Barang' AND pedagang.kode_pedagang='$id'"); 
     $pecah=$ambil->fetch_assoc();
     $subharga= $pecah['harga_barang']*$qtyy[$no-1];
     $Berat_Barang=$pecah['berat_barang']*$qtyy[$no-1];
     $totalbarang[]+=$qtyy[$no-1];
     $kota_penjual=$pecah['nama_kota'];
     $totalbelanja+= $subharga; 
  ?>
  
   <tr>
    <td><?php echo $no?></td>
    <td><?php echo $pecah['nama_pedagang']?></td>
    <td><?php echo $pecah['nama_kota']?></td>
    <td><?php echo $pecah['nama_barang']?></td>
    <td>Rp.<?php echo number_format($pecah['harga_barang']); ?></td>
    <td><?php echo number_format($pecah['berat_barang']); ?> kg</td>
    <td><?php echo $qtyy[$no-1] ?></td>
    <td>Rp.<?php echo number_format($subharga); ?></td>
    <td></td>
   </tr>
  <?php $no++; ?>
  <?php $totalpesanan+=$subharga; ?>
  <?php $berat_ttl+=$Berat_Barang;?>
  <?php $kota_penjual= $pecah['nama_kota']; ?>
  <?php endforeach; ?>
  </tbody>
  <tfoot>
   <tr> 
    <th colspan='7' > Berat Total </th>
    <th>  <?php  echo number_format($berat_ttl) ?> gram </th>
    <th>  </th>
   </tr>
   <?php $ambil1=$koneksi->query("SELECT * FROM pengiriman JOIN jenis_pengiriman ON pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman 
			JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim JOIN kategori ON pengiriman.kode_kategori=kategori.kode_kategori 
			JOIN kota ON pengiriman.kode_kota_asal=kota.kode_kota WHERE nama_kota= '$kota_penjual'");
     $ambil2=$koneksi->query("SELECT * FROM pengiriman JOIN kota ON pengiriman.kode_kota_tujuan =kota.kode_kota 
	 WHERE kode_kota_tujuan='$kota_pembeli'  ")?>
   <?php $pecah=$ambil1->fetch_assoc() AND $pecah1=$ambil2->fetch_assoc() ?>
   <tr> 
   <th> Pengiriman </th>
   <?php if(isset($_GET['Tarif_Pengiriman']) AND isset($_GET['kode_pengiriman']) ){
    $id_tarif=$_SESSION["tarif"][$nop];
    $ambil4=$koneksi->query("SELECT * FROM pengiriman JOIN jenis_pengiriman ON pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman 
			JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim JOIN kategori ON pengiriman.kode_kategori=kategori.kode_kategori 
			JOIN kota ON pengiriman.kode_kota_asal=kota.kode_kota WHERE nama_kota= '$kota_penjual' AND kode_pengiriman='$id_tarif' ");
      $pecah4=$ambil4->fetch_assoc()?>
      
				<th colspan='5' >  <?php echo $pecah1['nama_kota']?>-<?php echo $pecah4['nama_kategori']?>-<?php echo $pecah4['nama_jasa_kirim']?>  </th>
        <?php } else{?>
          <th colspan='5' >  <?php echo $pecah1['nama_kota']?>-<?php echo $pecah['nama_kategori']?>-<?php echo $pecah['nama_jasa_kirim']?>  </th>
          <?php }?>
				<th>  Rp.  <?php  if (!isset($_GET['Tarif_Pengiriman'])){ ?>
                        <?php $_SESSION["ongkir"][$nop]=$pecah['Tarif_Pengiriman'];
                        	  $_SESSION["tarif"][$nop]=$pecah['kode_pengiriman'];
						echo $_SESSION["ongkir"][$nop]; ?> 
                        <?php } 
                        else if ($nop==$nol){ ?>
      <?php echo $_SESSION["ongkir"][$nop] ;?>
                        <?php } 
      else { 
                         echo $_SESSION["ongkir"][$nop];?>
                        <?php } ?> 
      
    <td>  <a href ="daftar_pengiriman_ubah.php?nama_kota=<?php echo $pecah['nama_kota']?>&no=<?php echo $nop?>" class="btn btn- btn-light"> UBAH</a> </td>
   </tr>
   <tr> 
    <th colspan='7' > Total Pesanan </th>
    <?php $total_seluruh[] = $totalpesanan +$_SESSION["ongkir"][$nop]; ?>
    <th> Rp. <?php echo number_format($total_seluruh[$nop]) ?>  </th>  
    <th>  </th>  
   </tr>
  </tfoot>
  </table> 
  <table>
  <tr><p></tr>
  <tr><p></tr>
  <tr><p></tr>
  </table>
  <?php $Total_Barang+= $totalbarang[$nop];?>
  <?php $tot_sub[]=$subharga; $Sub_Total+=$tot_sub[$nop]?>
  <?php $totalkeseluruhan += $total_seluruh[$nop]; ?>
  
  <?php $nop++; $nopp++; endforeach; ?>


<p style="text-align: right;" ><b> Subtotal Untuk Produk: Rp. <?php  echo number_format($Sub_Total) ?> </b></p> 
 <p style="text-align: right;" ><b> Total Belanja : Rp. <?php  echo number_format($totalkeseluruhan) ?> </b></p> 

</select></div></form></div></div>

<form method="post"> 
<div class="row">

   </div>

<!--UNTUK Benefit Pengguna-->
   <!-- div  class="col-md-4"-->
    <!--label class="control-label">Benefit Pengguna :</label-->
    <!--input type="text" name="Benefit" value="<!-?php 
    $ID_Pengguna=$_SESSION['login']["ID_Pembeli"];
    $ambily=$koneksi->query("SELECT * FROM pembeli join jenis_pembeli on pembeli.Kode_Jenis_Pembeli = jenis_pembeli.Kode_Jenis_Pembeli
    JOIN kota on pembeli.ID_Kota_Pembeli=kota.ID_Kota WHERE ID_Pembeli='$ID_Pengguna'");
    $arraypengguna=$ambily->fetch_assoc();
    $Jenis=$arraypengguna['Nama_Jenis_Pembeli'];
    $benefit=$arraypengguna['Jumlah_Potongan'];
    echo "$Jenis       $benefit %";
   ?>" class="form-control" readonly-->
  <!--/div-->

  <!--UNTUK Metode Pembayaran-->
 <!--UNTUK Metode Pembayaran-->
 <div class="row">
 <div class="col-md-4">
            <label> Jenis Pembayaran :</label>
            <select class="form-control" name="kode_jenis_pembayaran" id="kode_jenis_pembayaran" required>
              <option value="">Pilih Pembayaran</option>
              <?php
              $ambil=$koneksi->query("SELECT * FROM jenis_pembayaran");
              while($pembayaran=$ambil->fetch_assoc()){
                ?>
                <option value="<?php echo $pembayaran['kode_jenis_pembayaran']; ?>">
                  <?php echo $pembayaran['nama_jenis_pembayaran'];?>
                </option>
              <?php }?>
            </select>
          </div>
          <div class="col-md-4">
            <label>Metode Pembayaran :</label>
            <select class="form-control" name="kode_jasa_pembayaran" id="kode_jasa_pembayaran" required>
              <option value="">Pilih Metode Pembayaran</option>
              <option></option>
            </select>
          </div>
		
	<div class="form-group">	
	<button class="btn btn-primary" name="checkout" > Check Out</button>
</div>
</form></form>
		</div></div></div></div><br><br>
		<section>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js" type="text/javascript"></script>
<script>window.jQuery || document.write('<script src="js/vendor/jquery-1.11.2.min.js"><\/script>')</script>

  <script src="js/vendor/bootstrap.min.js"></script>

  <script src="js/datepicker.js"></script>
  <script src="js/plugins.js"></script>
  <script src="js/main.js"></script>
  <script src="js/jquery.js"></script>
  <script>
    $(document).ready(function() {
      $('#kode_jenis_pembayaran').change(function() {
        var kode_jenis_pembayaran = $(this).val();

        $.ajax({
          type: 'POST',
          url: 'ambilmetode.php',
          data: 'kode_jenis_pembayaran='+kode_jenis_pembayaran,
          success: function(response) {
            $('#kode_jasa_pembayaran').html (response);
          }
        });
      })
    });
  </script>
</section>

<!--Ended table Keranjang -->
<?php
if (isset ( $_POST['checkout']))
{
   $ID_Pembeli=$_SESSION["pembeli"]["kode_pembeli"];
   $No_Rekening=$_SESSION["pembeli"]["rekening_pembeli"];
   $Tanggal_Faktur_Beli=date("Y-m-d");
   $ID_Jasa_Pembayaran=$_POST["kode_jasa_pembayaran"];
    $totalkeseluruhan=$totalkeseluruhan;

      $a="NOTA";
   $b=$ID_Pembeli;
   
   $c="NPSD";

   $ID_Faktur_Beli=$a.$b.rand(100,999);
   $No_Pembayaran=$c.rand(100,999);


  
   $ID_Status_Pembayaran="SB1";
 
 
    $koneksi->query("INSERT INTO faktur (kode_faktur, kode_jasa_pembayaran, kode_pembeli, kode_SB, total_barangF, total_bayarF, qty, tanggalF, no_pembayaran, no_rekening) VALUES ('$ID_Faktur_Beli', '$ID_Jasa_Pembayaran', '$ID_Pembeli', '$ID_Status_Pembayaran', '$Total_Barang', '$totalkeseluruhan','$Total_Barang','$Tanggal_Faktur_Beli', '$No_Pembayaran', '$No_Rekening')");
  





      $f="FRNCI";
   $ID_Faktur_Rinci=$f.rand(100,999);
         $nota_faktur=[];
    foreach ($_SESSION["keranjang"] as $Kode_Barang=>$qty)
    {
     $nota_faktur[] = $ID_Faktur_Rinci=$f.rand(100,999);
    }
    
  $tarifff=[]; $nof=0; $nor=0;
  $ID_status_Pengiriman="SK01";//Belum Bayar ("I8B2")
  $ID_Status_Transfer_Penjual="S02";
  $Transfer_Uang_Penjual="0";
  $nota_beli=$ID_Faktur_Beli; 

  foreach ($_SESSION["keranjang"] as $Kode_Barang=>$qtyyy)
   {
    $ambilll=$koneksi->query("SELECT * FROM barang WHERE kode_barang='$Kode_Barang'");
    $pecah2=$ambilll->fetch_assoc();
    $ID_Penjual=$pecah2['kode_pedagang'];
    $Harga_Barang=$pecah2['harga_barang'];
    $Sub_Total=$qtyyy*$Harga_Barang;
    $tarifff[]=$_SESSION["tarif"][$nor];


   $koneksi->query("INSERT INTO faktur_rinci (kode_faktur_rinci, kode_faktur, kode_SK, tanggal_rinci, kode_pengiriman, kode_status_transfer, kode_pedagang, transfer_uang_penjual, QTY_barang_pertoko, total_rinci)
   VALUES ('$nota_faktur[$nor]','$nota_beli','$ID_status_Pengiriman', '$Tanggal_Faktur_Beli','$tarifff[$nor]', '$ID_Status_Transfer_Penjual', '$ID_Penjual', '$Transfer_Uang_Penjual', '$qtyyy', '$Sub_Total' )");

   $koneksi->query("INSERT INTO transaksi_pembelian (kode_faktur_rinci, kode_barang, QTY_barang, Subtotal)
   VALUES ('$nota_faktur[$nor]', '$Kode_Barang', '$qtyyy', '$Sub_Total')");
   $nor++;

   //skrip update stok
          $koneksi->query("UPDATE barang SET stok=stok-$qtyyy WHERE kode_barang='$Kode_Barang'");
   }

   //mengosongkan keranjang belanja & ongkir
            unset($_SESSION['keranjang'], $_SESSION['ongkir'], $_SESSION['tarif'] );
            echo "<script>alert('Pembelian Sukses');</script>";
            echo "<script>location='faktur_beli_co.php?id=$ID_Faktur_Beli';</script>";
}
?>
