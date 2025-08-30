<?php
if(isset($_POST['cari']))
{
  $_SESSION['session_pencarian'] = $_POST["keyword"];
  $keyword=$_SESSION['session_pencarian'];
}
else
{
  $keyword=$_SESSION['session_pencarian'];
}
$query= mysqli_query ($koneksi,"SELECT * FROM pedagang
where nama_pedagang LIKE '%$keyword%'");
?>

<?php

$db_host="localhost";
$db_user="root";
$db_pass="";
$db_name="Loakin_kuy";

$koneksi=mysqli_connect($db_host,$db_user,$db_pass,$db_name);


  $semuadata=array();
  $tgl_mulai = "-";
  $tgl_selesai = "-";
?>

      <!-- Content -->
      <div class="container-fluid px-4">
                        <h3 class="mt-4">LAPORAN STOK BARANG</h3>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index2.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">LAPORAN STOK BARANG</li>
                        </ol>


  <table table class="table table-bordered border-dark" >
    <thead class="bg-primary">
      <tr>
      <th> No. </th>
      <th> Tanggal Masuk Barang </th> 
      <th> Kode Barang </th>
      <th> Nama Penjual </th>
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
      <?php $ambil=$koneksi->query("SELECT * FROM`barang`  
              join kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok 
              join jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis 
              join pedagang on barang.kode_pedagang=pedagang.kode_pedagang
      JOIN kota on pedagang.kota=kota.kode_kota 
      
      WHERE nama_pedagang LIKE '%$keyword%' GROUP BY barang.kode_barang ");
      while($row=mysqli_fetch_array($ambil)){?>
      
      <tr>
        <td><?php echo $nomor; ?></td>
        <td><?php echo $row['tanggal_stok']; ?></td>
        <td><?php echo $row['kode_barang']; ?></td>
        <td><?php echo $row['nama_pedagang']; ?></td>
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

        <button  onclick="window.print()"  class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
        <span><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='index2.php?halaman=laporanstok2'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button>
          </span>

  
  </div>
    </div>
