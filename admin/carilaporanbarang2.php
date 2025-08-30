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
$db_name="loakin_kuy";

$koneksi=mysqli_connect($db_host,$db_user,$db_pass,$db_name);


  $semuadata=array();
  $tgl_mulai = "-";
  $tgl_selesai = "-";
?>

<div class="container-fluid px-4">
                        <h1 class="mt-4">LAPORAN PRODUK TERLARIS</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index2.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">LAPORAN PRODUK TERLARIS</li>
                        </ol>
</p> 

  <table table class="table table-bordered border-dark" >
    <thead class="bg-primary">
      <tr>
      <th>No.</th>
      <th>Nama Barang</th>
      <th>Jenis Barang</th>
      <th>Kelompok Barang</th>
      <th>Penjual</th>
      <th>Kota</th>
      <th>Harga </th>
      <th>Jumlah Terjual</th>
      <th>Total Harga Produk</th>
    </tr>
    </thead>
    <tbody>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      
      <?php $ambil= mysqli_query ($koneksi,"SELECT *, sum(QTY_barang) AS Qty FROM transaksi_pembelian 
    LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang
    LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
    JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
    JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
    JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
    JOIN kota on pedagang.kota=kota.kode_kota
	JOIN faktur on faktur_rinci.kode_faktur=faktur.kode_faktur
	JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
	JOIN pembeli on faktur.kode_pembeli=pembeli.kode_pembeli
      
      WHERE nama_pedagang LIKE '%$keyword%' GROUP BY pedagang.kode_pedagang order by QTY desc limit 10");?>
      <?php while($row=mysqli_fetch_array($ambil)){?>
        <tr>
        <td><?php echo $nomor; ?> </td>
        <td><?php echo $row['nama_barang']; ?> </td>
        <td><?php echo $row['nama_jenis']; ?> </td>
        <td><?php echo $row['nama_kelompok']; ?> </td>
        <td><?php echo $row['nama_pedagang']; ?> </td>
        <td><?php echo $row['nama_kota']; ?> </td>
        <td>Rp. <?php echo number_format ($row['harga_barang']); ?></td>
        <td><?php echo $row['QTY_barang']; ?></td>
        <td>Rp. <?php echo number_format($row['harga_barang']*$row['QTY_barang']); ?> </td>
      </tr>
      <?php $total+=($row['harga_barang']*$row['QTY_barang']);?>
      <?php $nomor++ ?>
      <?php } ?>
    </tbody>
  <tfoot>
    <tr>
      <th colspan="8"><center> Total </th>
      <th>Rp.<?php echo number_format( $total)?>
    </tr>
    </tfoot>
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
           onclick="location.href='index2.php?halaman=laporanbarang2'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembal
          </button>
          </span>

  
  </div>
    </div>