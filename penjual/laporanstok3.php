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
$stok="";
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
  
    $query_kelompok  = "SELECT * FROM kelompok_barang";
    $result_kelompok = mysqli_query($koneksi,$query_kelompok);

    $query_jenis  = "SELECT * FROM jenis_barang";
    $result_jenis = mysqli_query($koneksi,$query_jenis);

?>


      <!-- Content -->
      <div class="container-fluid px-4 text-white">
                        <h3 class="mt-4">LAPORAN STOK BARANG</h3>
                        <h6><i><b>Penjual :</b><?php echo $_SESSION["pedagang"]["nama_pedagang"]?></i></h6>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index3.php">Dashboard</a></li>
                            <li class="breadcrumb-item active text-white">LAPORAN STOK BARANG</li>
                        </ol>

    <form  method="POST">
    <div class="row">
      <div class="col-md-3">
        <div class="form-group text-white">
          <label>Tanggal Mulai</label>
          <input type="date" class="form-control" name="tgl1">
        </div>
      </div>
      <div class="col-md-3 text-white">
        <div class="form-group">
          <label>  Tanggal Selesai  </label>
          <input type="date" class="form-control" name="tgl2">
        </div>
      </div>

      <div class="col-md-3 text-white">
      <label>  Stok Barang  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="stok" class="form-control">
                      <option selected disabled>-- STOK BARANG-- </option>
                      <option value="100">>50</option>
                      <option value="50">21-50</option>
                      <option value="20">1-20</option>
                      <option value="Habis">stok habis</option>
                      <option value="semua">semua</option>
                        </select>
                      </div></div>
      
    <!--  <div class="col-md-3">
	  <label>  Jenis Barang  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="jenis" class="form-control">
                        <option selected disabled>-- JENIS BARANG-- </option>
                             <?php while($row = mysqli_fetch_assoc($result_jenis)) { ?>
                                <option value="<?php echo $row['nama_jenis']; ?>"> <?php echo $row['nama_jenis']; ?></option>
                             <?php } ?>
                        </select>
                      </div></div>-->

                       <div class="col-md-3 text-white">
        <label>  Kelompok Barang  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="kelompok" class="form-control">
                        <option selected disabled>-- KELOMPOK BARANG-- </option>
                             <?php while($row = mysqli_fetch_assoc($result_kelompok)) { ?>
                                <option value="<?php echo $row['nama_kelompok']; ?>"> <?php echo $row['nama_kelompok']; ?></option>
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
if(!empty($_POST['stok']) && $_POST['stok']=="semua")
{
    $ambil=$koneksi->query("SELECT * FROM barang 
	JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
	JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
	JOIN jenis_barang on kelompok_barang.kode_jenis = jenis_barang.kode_jenis
	JOIN kota on pedagang.kota=kota.kode_kota  
      
      WHERE nama_pedagang='$penjual'GROUP BY barang.kode_barang ");
}
if(!empty($_POST['stok']) && $_POST['stok']=="100")
{
    $ambil=$koneksi->query("SELECT * FROM barang 
	JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
	JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
	JOIN jenis_barang on kelompok_barang.kode_jenis = jenis_barang.kode_jenis
	JOIN kota on pedagang.kota=kota.kode_kota 
      
      WHERE nama_pedagang='$penjual' AND stok>51 GROUP BY barang.kode_barang ");
}
if(!empty($_POST['stok']) && $_POST['stok']=="50")
{
    $ambil=$koneksi->query("SELECT * FROM barang 
	JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
	JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
	JOIN jenis_barang on kelompok_barang.kode_jenis = jenis_barang.kode_jenis
	JOIN kota on pedagang.kota=kota.kode_kota 
      
      WHERE nama_pedagang='$penjual' AND stok>21 AND stok<50 GROUP BY barang.kode_barang ");
}
if(!empty($_POST['stok']) && $_POST['stok']=="20")
{
    $ambil=$koneksi->query("SELECT * FROM barang 
	JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
	JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
	JOIN jenis_barang on kelompok_barang.kode_jenis = jenis_barang.kode_jenis
	JOIN kota on pedagang.kota=kota.kode_kota 
      
      WHERE nama_pedagang='$penjual' AND stok>1 AND stok<20 GROUP BY barang.kode_barang ");
}
if(!empty($_POST['stok']) && $_POST['stok']=="Habis")
{
    $ambil=$koneksi->query("SELECT * FROM barang 
	JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
	JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
	JOIN jenis_barang on kelompok_barang.kode_jenis = jenis_barang.kode_jenis
	JOIN kota on pedagang.kota=kota.kode_kota 
      
      WHERE nama_pedagang='$penjual' AND stok=0 GROUP BY barang.kode_barang ");
}
if(!empty($dt1) && !empty($dt2))
{
    $ambil= mysqli_query ($koneksi,"SELECT * FROM barang 
	JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
	JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
	JOIN jenis_barang on kelompok_barang.kode_jenis = jenis_barang.kode_jenis
	JOIN kota on pedagang.kota=kota.kode_kota 
              
    where  (nama_pedagang='$penjual' AND  tanggal_stok BETWEEN '$dt1' AND '$dt2') GROUP BY barang.kode_barang ");

}
if(!empty($_POST['kelompok']))
{
    $kelompok=$_POST['kelompok'];
    echo "<i><b>Informasi : </b> Pencarian berdasarkan $kelompok </i>";
    $ambil= mysqli_query ($koneksi,"SELECT * FROM barang 
	JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
	JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
	JOIN jenis_barang on kelompok_barang.kode_jenis = jenis_barang.kode_jenis
	JOIN kota on pedagang.kota=kota.kode_kota 
              
    where nama_pedagang='$penjual' AND  nama_kelompok= '$kelompok' GROUP BY barang.kode_barang ");
}
if(!empty($_POST['jenis']))
{
    $jenis=$_POST['jenis'];
    echo "<i><b>Informasi : </b> Pencarian berdasarkan $jenis </i>";
    $ambil= mysqli_query ($koneksi,"SELECT * FROM barang 
	JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
	JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
	JOIN jenis_barang on kelompok_barang.kode_jenis = jenis_barang.kode_jenis
	JOIN kota on pedagang.kota=kota.kode_kota 
              
    where nama_pedagang='$penjual' AND nama_jenis '$jenis' GROUP BY kelompok_barang.kode_kelompok ");
}
if(!empty($_POST['kelompok']) && !empty($dt1) && !empty($dt2))
{
    $kelompok=$_POST['kelompok'];
    $ambil= mysqli_query ($koneksi,"SELECT * FROM barang 
	JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
	JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
	JOIN jenis_barang on kelompok_barang.kode_jenis = jenis_barang.kode_jenis
	JOIN kota on pedagang.kota=kota.kode_kota 

    where (nama_pedagang='$penjual' AND tanggal_stok BETWEEN '$dt1' AND '$dt2' AND nama_kelompok= '$kelompok') 
    GROUP BY barang.kode_barang ");
}
if(!empty($_POST['jenis']) && !empty($dt1) && !empty($dt2))
{
    $jenis=$_POST['jenis'];
    $ambil= mysqli_query ($koneksi,"SELECT * FROM barang 
	JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
	JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
	JOIN jenis_barang on kelompok_barang.kode_jenis = jenis_barang.kode_jenis
	JOIN kota on pedagang.kota=kota.kode_kota 
              
    where (nama_pedagang='$penjual' AND tanggal_stok BETWEEN '$dt1' AND '$dt2' AND nama_jenis= '$jenis') 
    GROUP BY kelompok_barang.kode_kelompok");
}
if(!empty($_POST['jenis']) && !empty($_POST['kelompok']))
{
    echo "<div class='alert alert-info'>Pilih salah satu antara jenis dan kelompok barang!</div>";
}
  }
?>


</p> 

<table table class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
      <tr>
      <th> No. </th>
      <th> Tanggal Masuk Barang </th> 
      <th> Kode Barang </th>
      <th> Nama Barang </th>
      <th> Nama Jenis Barang </th>
      <th> Kelompok_Barang  </th>
      <th> Foto Barang </th>
      <th> Harga Barang </th>
      <th> Stok Barang </th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php $penjual = $_SESSION["pedagang"]["nama_pedagang"];
      while($row=mysqli_fetch_array($ambil)){?>
      
      <tr>
        <td><?php echo $nomor; ?></td>
		<td><?php echo $row['tanggal_stok']; ?></td>
        <td><?php echo $row['kode_barang']; ?></td>
        <td><?php echo $row['nama_barang']; ?></td>
        <td><?php echo $row['nama_jenis']; ?></td>
        <td><?php echo $row['nama_kelompok']; ?></td>
        <td> 
        <img src="../foto_barang/<?php echo $row['foto_barang'];?>" width="100">
      </td>
      <td> <?php echo $row['harga_barang']; ?></td>
      <td> <?php echo $row['stok']; ?> buah</td>
      </tr>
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
           onclick="location.href='index3.php?halaman=laporanstok3'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button>
          </span>
      <?php endif ?>

  
  </div>
    </div>
