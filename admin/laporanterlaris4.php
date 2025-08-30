<?php

$db_host="localhost";
$db_user="root";
$db_pass="";
$db_name="loakin_kuy";

$koneksi=mysqli_connect($db_host,$db_user,$db_pass,$db_name);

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
      $strc[] = "pedagang.kode_kota= '$kota'";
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


<div class="container-fluid px-4 text-white">
                        <h3 class="mt-4">LAPORAN BARANG TERLARIS BERDASARKAN KOTA</h3>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index2.php">Dashboard</a></li>
                            <li class="breadcrumb-item active text-white">LAPORAN BARANG BERDASARKAN KOTA</li>
                        </ol>
                <br>
                                <i><b><h5> Berdasarkan : </h5></b></i>
                <form method="post">
                <input type="radio" name="rekap3" value="barang"/> Barang
                <input type="radio" name="rekap1" value="kelompok"/> Kelompok Barang
                <input type="radio" name="rekap2" value="jenis"/> Jenis Barang

                    <div class="row">
      <div class="col-md-3"> 
        <div class="form-group text-white">
          <label>Tanggal Mulai</label>
          <input type="date" class="form-control" name="tgl1" required>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group text-white">
          <label>  Tanggal Selesai  </label>
          <input type="date" class="form-control" name="tgl2" required>
        </div>
      </div>

                <div class="col-md-3">
                  <button type="submit" class="btn btn-primary" value="lihat" name="l4"> Tampil </button>
                </div>
              </form></div></form><br><br>

                
<div class="table-responsive"> 
<?php 
if (isset ($_POST['l4']) and isset($_POST['rekap3']) and isset($_POST['tgl1']) and isset($_POST['tgl2'])){
    $dt1=$_POST['tgl1'];
    $dt2=$_POST['tgl2'];
    ?>

<table table class="table table-bordered border-dark text-white" >
    <thead >
      <tr>
      <th>No.</th>
      <th>Nama Barang</th>
      <th>Nama Kota</th>
      <th>Jumlah Terjual</th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php $ambil1= mysqli_query ($koneksi,"SELECT nama_barang, nama_kota, SUM(transaksi_pembelian.QTY_barang) AS Jumlah 
      FROM transaksi_pembelian join barang on transaksi_pembelian.kode_barang=barang.kode_barang join kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok 
      JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang JOIN kota on pedagang.kota=kota.kode_kota JOIN jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis 
      JOIN faktur_rinci on transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci join status_kirim on faktur_rinci.kode_SK=status_kirim.kode_SK join faktur on faktur_rinci.kode_faktur=faktur.kode_faktur join status_bayar on faktur.kode_SB=status_bayar.kode_SB
                where faktur_rinci.tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND faktur.kode_SB='SB2'  GROUP BY barang.kode_pedagang order by jumlah desc limit 10 ");?>
      <?php echo $kota; $ambil1 ; while($row=mysqli_fetch_array($ambil1)){?>
      
      <tr>
        <td><?php echo $nomor; ?> </td>
        <td><?php echo $row['nama_barang']; ?> </td>
        <td><?php echo $row['nama_kota']; ?> </td>
        <td><?php echo $row['Jumlah']; ?></td>
      </tr>
      <?php $total+=($row['Jumlah']);?>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>
  <tfoot>
    <tr>
      <th colspan="3"><center> Total </th>
      <th><?php echo number_format( $total)?>
    </tr>
    </tfoot>
  </table>
<?php }
else if (isset ($_POST['l4']) and isset($_POST['rekap2']) and isset($_POST['tgl1']) and isset($_POST['tgl2']) and isset($_POST['rekap2'])){
    $dt1=$_POST['tgl1'];
    $dt2=$_POST['tgl2'];
    ?>

<table table class="table table-bordered border-dark text-white" >
    <thead >
      <tr>
      <th>No.</th>
      <th>Nama Jenis Barang</th>
      <th>Nama Kota</th>
      <th>Jumlah Terjual</th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php $ambil1= mysqli_query ($koneksi,"SELECT nama_jenis, nama_kota, SUM(transaksi_pembelian.QTY_barang) AS Jumlah 
      FROM transaksi_pembelian join barang on transaksi_pembelian.kode_barang=barang.kode_barang join kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok 
      JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang JOIN kota on pedagang.kota=kota.kode_kota JOIN jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis 
      JOIN faktur_rinci on transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci  join status_kirim on faktur_rinci.kode_SK=status_kirim.kode_SK join faktur on faktur_rinci.kode_faktur=faktur.kode_faktur join status_bayar on faktur.kode_SB=status_bayar.kode_SB
                where faktur_rinci.tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND faktur.kode_SB='SB2' GROUP BY barang.kode_barang order by Jumlah desc limit 10 ");?>
      <?php echo $kota; $ambil1 ; while($row=mysqli_fetch_array($ambil1)){?>
      
      <tr>
        <td><?php echo $nomor; ?> </td>
        <td><?php echo $row['nama_jenis']; ?> </td>
        <td><?php echo $row['nama_kota']; ?> </td>
        <td><?php echo $row['Jumlah']; ?></td>
      </tr>
      <?php $total+=($row['Jumlah']);?>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>
  <tfoot>
    <tr>
      <th colspan="3"><center> Total </th>
      <th><?php echo number_format( $total)?>
    </tr>
    </tfoot>
  </table>
<?php }
else if (isset ($_POST['l4']) and isset($_POST['rekap2']) and isset($_POST['tgl1']) and isset($_POST['tgl2']) and isset($_POST['rekap1'])){
    $dt1=$_POST['tgl1'];
    $dt2=$_POST['tgl2'];
    ?>

<table table class="table table-bordered border-dark text-white" >
    <thead >
      <tr>
      <th>No.</th>
      <th>Nama Jenis Barang</th>
      <th>Nama Kota</th>
      <th>Jumlah Terjual</th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php $ambil1= mysqli_query ($koneksi,"SELECT nama_jenis, nama_kota, SUM(transaksi_pembelian.QTY_barang) AS Jumlah 
      FROM transaksi_pembelian join barang on transaksi_pembelian.kode_barang=barang.kode_barang join kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok 
      JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang JOIN kota on pedagang.kota=kota.kode_kota JOIN jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis 
      JOIN faktur_rinci on transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci join status_kirim on faktur_rinci.kode_SK=status_kirim.kode_SK join faktur on faktur_rinci.kode_faktur=faktur.kode_faktur join status_bayar on faktur.kode_SB=status_bayar.kode_SB
                where faktur_rinci.tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND faktur.kode_SB='SB2' GROUP BY jenis_barang.kode_jenis order by jumlah desc limit 10 ");?>
      <?php echo $kota; $ambil1 ; while($row=mysqli_fetch_array($ambil1)){?>
      
      <tr>
        <td><?php echo $nomor; ?> </td>
        <td><?php echo $row['nama_jenis']; ?> </td>
        <td><?php echo $row['nama_kota']; ?> </td>
        <td><?php echo $row['Jumlah']; ?></td>
      </tr>
      <?php $total+=($row['Jumlah']);?>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>
  <tfoot>
    <tr>
      <th colspan="2"><center> Total </th>
      <th><?php echo number_format( $total)?>
    </tr>
    </tfoot>
  </table>
<?php }
else if (isset ($_POST['l4']) and isset($_POST['rekap1']) and isset($_POST['tgl1']) and isset($_POST['tgl2']) and isset($_POST['rekap1'])){
    $dt1=$_POST['tgl1'];
    $dt2=$_POST['tgl2'];
    ?>

<table table class="table table-bordered border-dark text-white" >
    <thead >
      <tr>
      <th>No.</th>
      <th>Nama Kelompok Barang</th>
      <th>Nama Kota</th>
      <th>Jumlah Terjual</th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php $ambil1= mysqli_query ($koneksi,"SELECT nama_kelompok, nama_kota, SUM(transaksi_pembelian.QTY_barang) AS Jumlah 
      FROM transaksi_pembelian join barang on transaksi_pembelian.kode_barang=barang.kode_barang join kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok 
      JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang JOIN kota on pedagang.kota=kota.kode_kota JOIN jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis 
      JOIN faktur_rinci on transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci join status_kirim on faktur_rinci.kode_SK=status_kirim.kode_SK join faktur on faktur_rinci.kode_faktur=faktur.kode_faktur join status_bayar on faktur.kode_SB=status_bayar.kode_SB
                where faktur_rinci.tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND faktur.kode_SB='SB2' GROUP BY kelompok_barang.kode_kelompok order by jumlah desc limit 10 ");?>
      <?php echo $kota; $ambil1 ; while($row=mysqli_fetch_array($ambil1)){?>
      
      <tr>
        <td><?php echo $nomor; ?> </td>
        <td><?php echo $row['nama_kelompok']; ?> </td>
        <td><?php echo $row['nama_kota']; ?> </td>
        <td><?php echo $row['Jumlah']; ?></td>
      </tr>
      <?php $total+=($row['Jumlah']);?>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>
  <tfoot>
    <tr>
      <th colspan="3"><center> Total </th>
      <th><?php echo number_format( $total)?>
    </tr>
    </tfoot>
  </table> <?php } ?>

<button  onclick="window.print()"  class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
        <span><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='index2.php?halaman=laporanterlaris'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button>