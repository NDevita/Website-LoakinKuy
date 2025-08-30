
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

$kelompok ="";
$strw = "";
$jmlget =0;
if(isset($_GET['pedagang'])){
  $penjual = $_GET['pedagang'];
  $strc[] = "barang.kode_pedagang= '$penjual'";
  $jmlget++;
}
if(isset($_GET['kelompok'])){
  $kelompok = $_GET['kelompok'];
  $strc[] = "barang.kode_pedagang= '$kelompok'";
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
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
        $strw";
    $result=mysqli_query($koneksi,$query);
    $resnum = mysqli_num_rows($result);
  
    $query_kelompok  = "SELECT * FROM pedagang";
    $result_kelompok = mysqli_query($koneksi,$query_kelompok);

?>


      <!-- Content -->
      <div class="container-fluid px-4">
                        <h3 class="mt-4">LAPORAN PRODUK TERLARIS</h3>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index2.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">LAPORAN PRODUK TERLARIS</li>
                        </ol>


    <form  method="POST">
    <div class="row">
      <div class="col-md-3">
        <div class="form-group">
          <label>Tanggal Mulai</label>
          <input type="date" class="form-control" name="tgl1">
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label>  Tanggal Selesai  </label>
          <input type="date" class="form-control" name="tgl2">
        </div>
      </div>
 <div class="col-md-3">
        <label>  Penjual  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="kelompok" class="form-control">
                        <option selected disabled>-- PENJUAL -- </option>
                             <?php while($row = mysqli_fetch_assoc($result_kelompok)) { ?>
                                <option value="<?php echo $row['nama_pedagang']; ?>"> <?php echo $row['nama_pedagang']; ?></option>
                             <?php } ?>
                        </select>
                      </div></div>
    <div class="col-md-2">
        <div class="form-group">
        <label>&nbsp; </label><br>
          <button  name="proses" class="btn btn-primary"><i class="fa fa-play-circle-o"></i> Lihat</button>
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
    JOIN faktur ON faktur_rinci.kode_faktur=faktur.kode_faktur
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
              
    where  (tanggal_rinci BETWEEN '$dt1' AND '$dt2') GROUP BY pedagang.kode_pedagang order by QTY desc limit 10");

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
              
    where nama_pedagang ='$kelompok' GROUP BY pedagang.kode_pedagang order by QTY desc limit 10");
}

if(!empty($_POST['kelompok']) && !empty($dt1) && !empty($dt2))
{
    $kelompok=$_POST['kelompok'];
    $ambil= mysqli_query ($koneksi,"SELECT *, sum(QTY_barang) AS Qty FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN faktur ON faktur_rinci.kode_faktur=faktur.kode_faktur
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
              
    where (tanggal_rinci BETWEEN '$dt1' AND '$dt2' AND nama_pedagang= '$kelompok') 
    GROUP BY pedagang.kode_pedagang order by QTY desc limit 10");
}
  }
?>

</p> 

  <table table class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
      <tr>
      <th><center>No.</th>
      <th><center> Nama Penjual</th>
      <th><center>Jumlah Terjual</th>
    </tr>
    </thead>
    <tbody>
      <?php $nomor=1; ?>
      <?php while($row=mysqli_fetch_array($ambil)){?>
      
      <tr>
        <td><center><?php echo $nomor; ?> </td>
        <td><center><?php echo $row['nama_barang']; ?></td>
        <td><center><?php echo $row['Qty']; ?> </td>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>

  </table>



    <table>
      <tr>
                <td colspan="8" align="center"> 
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
           onclick="location.href='index2.php?halaman=laporanbarang2'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button>
          </span>
      <?php endif ?>

  
  </div>
    </div>
