<?php 
$semuadata=array();
$tgl_mulai = "-";
$tgl_selesai = "-";
if(isset($_POST["proses"]))
{
  $tgl_mulai=$_POST["tgl1"];
  $tgl_selesai=$_POST["tgl2"];
   $ambil=$koneksi->query("SELECT *, sum(transaksi_pembelian.QTY_barang) AS total_transaksi FROM transaksi_pembelian INNER JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_Rinci JOIN kelompok_barang on barang.kode_kelompok= kelompok_barang.kode_kelompok
   Join pedagang on barang.kode_pedagang=pedagang.kode_pedagang
   JOIN jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis WHERE faktur_rinci.tanggal_rinci BETWEEN '$tgl_mulai' AND'$tgl_selesai'");
  while($pecah = $ambil->fetch_assoc())
  {
    $semuadata[]=$pecah;
  }
}
?>

<div class="container-fluid px-4">
<center><h3> LAPORAN PENJUALAN PENJUAL BERDASARKAN KELOMPOK BARANG </h3>
</center><hr>
  <form method="post">
    <div class="row">
      <div class="col-md-3">
        <div class="form-group text-white">
          <label> Dari Tanggal </label>
          <input type="date" class="form-control" name="tgl1" value="<?php echo $tgl_mulai?>">
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group text-white">
          <label> Sampai Tanggal </label>
          <input type="date" class="form-control" name="tgl2" value="<?php echo $tgl_selesai?>">
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group text-white">
          <label>Kelompok Barang</label>
          <select class="form-control" name="kode_kelompok">
            <option value="kelompok_barang">--Pilih Kelompok Barang--</option>
            <?php $ambil=$koneksi->query("SELECT * FROM kelompok_barang ");
                while($percabangbank=$ambil->fetch_assoc()){?>
                <option value="<?php echo $percabangbank['nama_kelompok']; ?>"><?php echo $percabangbank['nama_kelompok'];?>
                </option>
              <?php }?>
          </select>
        </div>
      </div>
      <div class="col-md-1">
        <div class="form-group text-white">
        <label>&nbsp; </label><br>
          <button  name="proses" class="btn btn-primary"><i class="fa fa-play-circle-o"></i>Lihat</button>
        </div>
      </div>  
    </div>
  </form>
    <i>
      <b>Informasi : </b> 
        Hasil pencarian data berdasarkan periode Tanggal 
        <b>
          <?php echo $tgl_mulai?>
        </b> 
          s/d 
        <b>
          <?php echo $tgl_selesai?>
        </b>
    </i><br>
    <table id="datatablesSimple" class="table table-bordered border-light text-white">
  <thead class="bg-primary">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kelompok Barang</th>
            <th>Jumlah Terjual</th>
        </tr>
    </thead>
    <tbody>

<?php
    //proses jika sudah klik tombol pencarian data
    if(isset($_POST['proses']))
    {
      //menangkap nilai form
      $dt1=$_POST['tgl1'];
      $dt2=$_POST['tgl2'];
      $Kode_Kelompok_Barang=$_POST['kode_kelompok'];
  if(empty($dt1) || empty($dt2))
  {
    //jika data tanggal kosong
?>
  <script language="JavaScript">
        alert('Tanggal Awal dan Tanggal Akhir Harap di Isi!');
        document.location='index2.php?halaman=laporanpenjualan2';
    </script> 

<?php
    }
    else
    {
?>
  <br>
<?php
   $ambil=mysqli_query($koneksi,"SELECT *, sum(transaksi_pembelian.QTY_barang) AS total_transaksi FROM transaksi_pembelian INNER JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_Rinci JOIN kelompok_barang on barang.kode_kelompok= kelompok_barang.kode_kelompok
   Join pedagang on barang.kode_pedagang=pedagang.kode_pedagang
   JOIN jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis WHERE nama_kelompok='$_POST[kode_kelompok]' AND faktur_rinci.tanggal_rinci BETWEEN '$dt1' AND'$dt2' GROUP BY  pedagang.kode_pedagang ORDER BY QTY_barang DESC LIMIT 5");
  }
?>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php while($pecah=mysqli_fetch_array($ambil)){?>     
          <tr>
            <td><?php echo $nomor;?></td>
            <td><?php echo $pecah['nama_pedagang'];?></td>  
            <td><?php echo $pecah['total_transaksi'];?> </td>
          </tr>
          <?php $total+=$pecah['total_transaksi'];?>
          <?php $nomor++ ?>
          <?php } ?>
          <tfoot>
    <tr>
      <th colspan="2"><center> Total </th>
      <th><?php echo number_format( $total)?>
    </tr>
    </tfoot>
      </tbody>
    </table>
  <?php if (isset($_POST['proses'])): ?>
      <?php endif ?>  
    <tr>
            <td colspan="4" align="center"> 
            <?php
              //jika pencarian data tidak ditemukan
              if(mysqli_num_rows($ambil)==0)
              {
               echo "<font color=red><blink>Pencarian data tidak ditemukan!</blink></font>";
              }
          ?>
            </td>
        </tr> 
<?php
    }
    else
    {
        unset($_POST['proses']);
    }
?>