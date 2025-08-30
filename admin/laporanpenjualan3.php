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
$status ="";
$strw = "";
$jmlget =0;
if(isset($_GET['kelompok'])){
	$kelompok = $_GET['kelompok'];
	$strc[] = "barang.kode_kelompok= '$kelompok'";
	$jmlget++;
  }
   if(isset($_GET['jenis'])){
	$jenis = $_GET['jenis'];
	$strc[] = "kelompok_barang.kode_jenis= '$jenis'";
	$jmlget++;
  }
 if(isset($_GET['status'])){
      $status = $_GET['status'];
      $strc[] = "faktur.kode_SB= '$status'";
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
$query = "SELECT * FROM  transaksi_pembelian 
LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
JOIN kota on pedagang.kota=kota.kode_kota
	JOIN faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
	JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
	JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
        $strw";
    $result=mysqli_query($koneksi,$query);
    $resnum = mysqli_num_rows($result);
  
    $query_kelompok  = "SELECT * FROM kelompok_barang";
    $result_kelompok = mysqli_query($koneksi,$query_kelompok);

    $query_jenis  = "SELECT * FROM jenis_barang";
    $result_jenis = mysqli_query($koneksi,$query_jenis);
    
    $query_penjual = "SELECT * FROM pedagang";
    $result_penjual = mysqli_query($koneksi,$query_penjual);

    $query_kota = "SELECT * FROM kota";
    $result_kota = mysqli_query($koneksi,$query_kota);
	
	$query_status = "SELECT * FROM status_bayar";
    $result_status = mysqli_query($koneksi,$query_status);

?>


      <!-- Content -->
      <div class="container-fluid px-4">
                        <h3 class="mt-4">LAPORAN PENJUALAN </h3>
                        <h6><i><b>Penjual :</b><?php echo $_SESSION["pedagang"]["nama_pedagang"]?></i></h6>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index3.php">Dashboard</a></li>
                            <li class="breadcrumb-item active text-white">LAPORAN PENJUALAN</li>
                        </ol>

    <form  method="POST">
    <div class="row">
      <div class="col-md-3">
        <div class="form-group text-white">
          <label>Tanggal Mulai</label>
          <input type="date" class="form-control" name="tgl1">
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group text-white">
          <label>  Tanggal Selesai  </label>
          <input type="date" class="form-control" name="tgl2">
        </div>
      </div>
	  <div class="col-md-3 text-white">
      <label>  Jenis Barang  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="jenis" class="form-control">
                        <option selected disabled>-- JENIS BARANG-- </option>
                             <?php while($row = mysqli_fetch_assoc($result_jenis)) { ?>
                                <option value="<?php echo $row['nama_jenis']; ?>"> <?php echo $row['nama_jenis']; ?></option>
                             <?php } ?>
                        </select>
                      </div></div>

                     <!--  <div class="col-md-3">
        <label>  Kelompok Barang  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="kelompok" class="form-control">
                        <option selected disabled>-- KELOMPOK BARANG-- </option>
                             <?php while($row = mysqli_fetch_assoc($result_kelompok)) { ?>
                                <option value="<?php echo $row['nama_kelompok']; ?>"> <?php echo $row['nama_kelompok']; ?></option>
                             <?php } ?>
                        </select>
                      </div></div>               
					  
				<div class="col-md-3">
                <label>  Status Pembayaran  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="status" class="form-control">
                        <option selected disabled>-- STATUS PEMBAYARAN -- </option>
                             <?php while($row = mysqli_fetch_assoc($result_status)) { ?>
                                <option value="<?php echo $row['keterangan_SB']; ?>"> <?php echo $row['keterangan_SB']; ?></option>
                             <?php } ?>
                        </select>
                      </div></div>-->
      
      <div class="col-md-2">
        <div class="form-group">
        <label>&nbsp; </label><br>
          <button  name="proses" class="btn btn-info"><i class="fa fa-play-circle-o"></i> Lihat</button>
        </div>
      </div>
    </div>
  </form>
  
  <?php
    //proses jika sudah klik tombol pencarian data
    if(isset($_POST['proses']))
    {
      //menangkap nilai form
      $dt1=$_POST['tgl1'];
      $dt2=$_POST['tgl2'];
      $penjual = $_SESSION["pedagang"]["nama_pedagang"];
  if((!empty($dt1) && empty($dt2)) || (empty($dt1) && !empty($dt2)))
  {
    //jika data tanggal kosong
?>
  
      
<?php
    }
    else
    {
?>

  <br>
    <i>
      <b>Informasi : </b> 
        Hasil pencarian data berdasarkan periode Tanggal 
        <b>
          <?php echo $_POST['tgl1']?>
        </b> 
          s/d 
          <b>
            <?php echo $_POST['tgl2']?>
          </b>
    </i>
<br>
    
<?php
if(!empty($dt1) && !empty($dt2))
{
    $ambil= mysqli_query ($koneksi,"SELECT *, sum(QTY_barang) AS Qty FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
	JOIN faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
	JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
	JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
              
    where  (nama_pedagang='$penjual' AND tanggal_rinci BETWEEN '$dt1' AND '$dt2') GROUP BY barang.kode_barang order by QTY desc limit 10");

}
if(!empty($_POST['kelompok']))
{
    $kelompok=$_POST['kelompok'];
    echo "<i><b>Informasi : </b> Pencarian berdasarkan $kelompok </i>";
    $ambil= mysqli_query ($koneksi,"SELECT *, sum(QTY_barang) AS Qty FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
	JOIN faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
	JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
	JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
              
    where nama_pedagang='$penjual' AND nama_kelompok= '$kelompok' GROUP BY barang.kode_barang order by QTY desc limit 10");
}
if(!empty($_POST['jenis']))
{
    $jenis=$_POST['jenis'];
    echo "<i><b>Informasi : </b> Pencarian berdasarkan $jenis </i>";
    $ambil= mysqli_query ($koneksi,"SELECT *, sum(QTY_barang) AS Qty FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
	JOIN faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
	JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
	JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
              
    where nama_pedagang='$penjual' AND nama_jenis= '$jenis' GROUP BY barang.kode_barang order by QTY desc limit 10");
}

if(!empty($_POST['status']))
{
    $status=$_POST['status'];
    echo "<i><b>Informasi : </b> Pencarian berdasarkan $status </i>";
    $ambil= mysqli_query ($koneksi,"SELECT *, sum(QTY_barang) AS Qty FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
	JOIN faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
	JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
	JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
              
    where nama_pedagang='$penjual' AND keterangan_SB= '$status' GROUP BY barang.kode_barang order by QTY desc limit 10");
}
if(!empty($_POST['kelompok']) && !empty($dt1) && !empty($dt2))
{
    $kelompok=$_POST['kelompok'];
    $ambil= mysqli_query ($koneksi,"SELECT *, sum(QTY_barang) AS Qty FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
	JOIN faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
	JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
	JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
    where (nama_pedagang='$penjual' AND tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND nama_kelompok= '$kelompok') 
    GROUP BY kelompok_barang.kode_kelompok order by QTY desc limit 10");
}
if(!empty($_POST['jenis']) && !empty($dt1) && !empty($dt2))
{
    $jenis=$_POST['jenis'];
    $ambil= mysqli_query ($koneksi,"SELECT *,sum(QTY_barang) AS Qty FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
	JOIN faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
	JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
	JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
              
    where (nama_pedagang='$penjual' AND tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND nama_jenis= '$jenis') 
    GROUP BY barang.kode_barang order by QTY desc limit 10");
}

if(!empty($_POST['status']) && !empty($dt1) && !empty($dt2))
{
    $status=$_POST['status'];
    $ambil= mysqli_query ($koneksi,"SELECT *, sum(QTY_barang) AS Qty FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
	JOIN faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
	JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
	JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
              
    where (nama_pedagang='$penjual' AND tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND keterangan_SB= '$status') 
    GROUP BY barang.kode_barang order by QTY desc limit 10");
}
if(!empty($_POST['jenis']) && !empty($_POST['kelompok']))
{
    echo "<div class='alert alert-info'>Pilih salah satu antara jenis dan kelompok barang!</div>";
    echo "<meta http-equiv='refresh' content='1;url=index3.php?halaman=laporanpenjualan3'>";
}

if( empty($dt1) && empty($dt2) && empty($_POST['status']) && empty($_POST['jenis']))
{
    $ambil= mysqli_query ($koneksi,"SELECT *, sum(QTY_barang) AS Qty FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
	JOIN faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
	JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
	JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
              
    where (nama_pedagang='$penjual') 
    GROUP BY barang.kode_barang order by QTY desc limit 10");
}
  }
?>

</p> 

<table table class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
      <tr>
      <th>No.</th>
      <th>Nama Barang</th>
      <th>Jenis Barang</th>
      <th>Kelompok Barang</th>
      <th>Harga Barang</th>
      <th>Jumlah Terjual</th>
      <th>Total Harga Produk</th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php $penjual = $_SESSION["pedagang"]["nama_pedagang"];
      while($row=mysqli_fetch_array($ambil)){?>
      
      <tr>
        <td><?php echo $nomor; ?> </td>
        <td><?php echo $row['nama_barang']; ?> </td>
        <td><?php echo $row['nama_jenis']; ?> </td>
        <td><?php echo $row['nama_kelompok']; ?> </td>
        <td><?php echo $row['harga_barang']; ?> </td>
        <td><?php echo $row['QTY_barang']; ?></td>
        <td><?php echo ($row['QTY_barang']*$row['harga_barang']); ?></td>
      </tr>
      <?php $total+=($row['QTY_barang']*$row['harga_barang']);?>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>
  <tfoot>
    <tr>
      <th colspan="6"><center> Total </th>
      <th><?php echo number_format( $total)?>
    </tr>
    </tfoot>
  </table>



    <table>
      <tr>
                <td colspan="6" align="center"> 
                <?php
                  //jika pencarian data tidak ditemukan
                  if(mysqli_num_rows($ambil)==0)
                  {
                    echo "<font color=red><blink>Pencarian data tidak ditemukan!</blink></font>";
                  }
              ?>
                </td>
            </tr> 
        </table>
<?php
    }
    else
    {
        unset($_POST['proses']);
    
    }
?>
<?php if (isset($_POST['proses'])): ?>
        <button  onclick="window.print()"  class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
        <span><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='index3.php?halaman=laporanpenjualan3'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button>
          </span>
      <?php endif ?>

  
  </div>
    </div>
