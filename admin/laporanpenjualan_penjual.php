<?php

$db_host="localhost";
$db_user="root";
$db_pass="";
$db_name="loakin_kuy";

$koneksi=mysqli_connect($db_host,$db_user,$db_pass,$db_name);


  $semuadata=array();
  $tgl_mulai = "-";
  $tgl_selesai = "-";
?>
<?php
$jenis ="";
$kelompok ="";
$penjual ="";
$kota ="";
$strw = "";
$jmlget =0;
    if(isset($_GET['kota'])){
      $kota = $_GET['kota'];
      $strc[] = "pedagang.kota= '$kota'";
      $jmlget++;
    }
  
  $i = 1;
    if($jmlget > 0){
      $strw = "WHERE ";
      foreach($strc as $strs){
        $strw .= $strs;
        if($i < $jmlget){
          $strw .= " AND ";
          $i++;
        }
      }
    }
$query = "SELECT * FROM `barang`  
              join kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok 
              join jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis 
        $strw";
    $result=mysqli_query($koneksi,$query);
    $resnum = mysqli_num_rows($result);

    $query_kota = "SELECT * FROM kota";
    $result_kota = mysqli_query($koneksi,$query_kota);
?>


<div class="container-fluid px-4">
                        <h3 class="mt-4">LAPORAN PENJUALAN BERDASARKAN PENJUAL</h3>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index2.php?halaman=laporanpenjualan2">Dashboard</a></li>
                            <li class="breadcrumb-item active">LAPORAN PENJUALAN BERDASARKAN PENJUAL</li>
                        </ol>
                <br>
                                <i><b><h5> Berdasarkan : </h5></b></i>
                <form method="post">
                <input type="radio" name="rekap3" value="barang"/> Barang
                <input type="radio" name="rekap1" value="kelompok"/> Kelompok Barang
                <input type="radio" name="rekap2" value="jenis"/> Jenis Barang
<br>
                 <!--   <div class="row">
      <div class="col-md-3"> 
        <div class="form-group">
          <label>Tanggal Mulai</label>
          <input type="date" class="form-control" name="tgl1" required>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label>  Tanggal Selesai  </label>
          <input type="date" class="form-control" name="tgl2" required>
        </div>
      </div>
      <div class="col-md-3">
                <label>  Kota  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="kota" class="form-control">
                        <option selected disabled>-- KOTA -- </option>
                             <?php while($row = mysqli_fetch_assoc($result_kota)) { ?>
                                <option value="<?php echo $row['nama_kota']; ?>"> <?php echo $row['nama_kota']; ?></option>
                             <?php } ?>
                        </select>
                      </div></div>-->

                <div class="col-md-3">
                  <button type="submit" class="btn btn-primary" value="lihat" name="l4"> Tampil </button>
                </div>
              </form></div></form>

       <hr>         
<div class="table-responsive"> 
<?php 
if (isset ($_POST['l4'])and isset($_POST['rekap1']) and isset($_POST['tgl1']) and isset($_POST['tgl2'])){?>
      <?php $dt1=$_POST['tgl1'];
      $dt2=$_POST['tgl2'];
      $kota=$_POST['kota'];
      echo "<b>Informasi : </b><i> Pencarian <b>kelompok barang</b> terlaris berdasarkan $kota </i>";?>
<table table class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
      <tr>
      <th><center>No.</th>
      <th><center>Nama Penjual</th>
      <th><center>Jumlah Terjual</th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php $ambil= mysqli_query ($koneksi,"SELECT nama_pedagang,sum(QTY_barang) AS Jumlah FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
     where tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND nama_kota= '$kota' GROUP BY barang.kode_pedagang order by Jumlah desc limit 10");?>
      <?php while($row=mysqli_fetch_array($ambil)){?>
      
      <tr>
        <td><center><?php echo $nomor; ?> </td>
        <td><center><?php echo $row['nama_pedagang']; ?> </td>
        <td><center><?php echo $row['Jumlah']; ?></td>
      </tr>
      <?php $total+=($row['Jumlah']);?>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>
  <tfoot>
    <tr>
      <th colspan="2"><center> Total </th>
      <th><center><?php echo number_format( $total)?>
    </tr>
    </tfoot>
  </table><?php }; ?>




  <?php 
if (isset ($_POST['l4'])and isset($_POST['rekap2']) and isset($_POST['tgl1']) and isset($_POST['tgl2'])){?>
   <?php $dt1=$_POST['tgl1'];
         $dt2=$_POST['tgl2'];
         $kota=$_POST['kota'];
         echo "<b>Informasi : <i></b> Pencarian <b>jenis barang</b> terlaris berdasarkan $kota </i>";?>
<table table class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
      <tr>
      <th><center>No.</th>
      <th><center>Nama Penjual</th>
      <th><center>Jumlah Terjual</th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php $ambil= mysqli_query ($koneksi,"SELECT nama_pedagang,sum(QTY_barang) AS Jumlah FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
     where tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND nama_kota= '$kota' GROUP BY barang.kode_pedagang order by Jumlah desc limit 10");?>
      <?php while($row=mysqli_fetch_array($ambil)){?>
      
      <tr>
        <td><center><?php echo $nomor; ?> </td>
        <td><center><?php echo $row['nama_pedagang']; ?> </td>
        <td><center><?php echo $row['Jumlah']; ?></td>
      </tr>
      <?php $total+=($row['Jumlah']);?>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>
  <tfoot>
    <tr>
      <th colspan="2"><center> Total </th>
      <th><center><?php echo number_format( $total)?>
    </tr>
    </tfoot>
  </table><?php }; ?>



  <?php 
if (isset ($_POST['l4'])and isset($_POST['rekap3'])and isset($_POST['tgl1']) and isset($_POST['tgl2'])){?>
  <?php $dt1=$_POST['tgl1'];
         $dt2=$_POST['tgl2'];
         $kota=$_POST['kota'];
         echo "<b>Informasi : </b><i>Pencarian <b>barang</b> terlaris berdasarkan $kota </i>";?>
<table table class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
      <tr>
      <th><center>No.</th>
      <th><center>Nama Penjual</th>
      <th><center>Jumlah Terjual</th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php $ambil= mysqli_query ($koneksi,"SELECT nama_pedagang,  sum(QTY_barang) AS Jumlah FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
     where tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND nama_kota= '$kota' GROUP BY barang.kode_pedagang order by Jumlah desc limit 10");?>
      <?php while($row=mysqli_fetch_array($ambil)){?>
      
      <tr>
        <td><center><?php echo $nomor; ?> </td>
        <td><center><?php echo $row['nama_pedagang']; ?> </td>
        <td><center><?php echo $row['Jumlah']; ?></td>
      </tr>
      <?php $total+=($row['Jumlah']);?>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>
  <tfoot>
    <tr>
      <th colspan="2"><center> Total </th>
      <th><center><?php echo number_format( $total)?>
    </tr>
    </tfoot>
  </table><?php }; ?>

  <?php 
if (isset ($_POST['l4'])  and !isset($_POST['rekap1'])  and !isset($_POST['rekap2']) and !isset($_POST['rekap3'])and isset($_POST['tgl1']) and isset($_POST['tgl2'])){?>
  <?php $dt1=$_POST['tgl1'];
         $dt2=$_POST['tgl2'];
         $kota=$_POST['kota'];
         echo "<b>Informasi : </b><i>Pencarian <b>barang</b> terlaris berdasarkan $kota </i>";?>
<table table class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
      <tr>
      <th><center>No.</th>
      <th><center>Nama Penjual</th>
      <th><center>Jumlah Terjual</th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php $ambil= mysqli_query ($koneksi,"SELECT nama_pedagang,  sum(QTY_barang) AS Jumlah FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
     where tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND nama_kota= '$kota' GROUP BY barang.kode_pedagang order by Jumlah desc limit 10");?>
      <?php while($row=mysqli_fetch_array($ambil)){?>
      
      <tr>
        <td><center><?php echo $nomor; ?> </td>
        <td><center><?php echo $row['nama_pedagang']; ?> </td>
        <td><center><?php echo $row['Jumlah']; ?></td>
      </tr>
      <?php $total+=($row['Jumlah']);?>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>
  <tfoot>
    <tr>
      <th colspan="2"><center> Total </th>
      <th><center><?php echo number_format( $total)?>
    </tr>
    </tfoot>
  </table><?php }; ?>

<button  onclick="window.print()"  class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
        <span><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='index2.php?halaman=laporan'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button>