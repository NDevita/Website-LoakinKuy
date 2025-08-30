<?php 
$semuadata=array();
$tgl_mulai = "-";
$tgl_selesai = "-";
if(isset($_POST["proses"]))
{
  $tgl_mulai=$_POST["tgl1"];
  $tgl_selesai=$_POST["tgl2"];
   $ambil=$koneksi->query("SELECT * FROM transaksi_pembelian join faktur_rinci on transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci join barang on transaksi_pembelian.kode_barang=barang.kode_barang WHERE faktur_rinci.tanggal_rinci BETWEEN '$tgl_mulai' AND'$tgl_selesai'");
  while($pecah = $ambil->fetch_assoc())
  {
    $semuadata[]=$pecah;
  }
}
?>

<div class="container-fluid px-4">
<center><h3> TRANSAKSI </h3>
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

      <div class="col-md-1">
        <div class="form-group text-white">
        <label>&nbsp; </label><br>
          <button  name="proses" class="btn btn-primary"><i class="fa fa-play-circle-o"></i>Lihat</button>
        </div>
      </div>  
    </div>
  </form>

    <table id="datatablesSimple" class="table table-bordered border-light text-white">
  <thead class="bg-primary">
    <thead>
        <tr>
        <th>NO</th>
			<th>Tanggal Faktur Rinci</th>
			<th>kode Faktur Rinci</th>
			<th>Nama Barang</th>      
			<th>QTY Barang</th>
			<th>Sub Total</th>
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
?>
  <br>
<?php
   $ambil=mysqli_query($koneksi,"SELECT*FROM transaksi_pembelian join faktur_rinci on transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci join barang on transaksi_pembelian.kode_barang=barang.kode_barang WHERE tanggal_rinci BETWEEN '$tgl_mulai' AND '$tgl_selesai'");
  }
?>
      <?php $total=0; ?>
      <?php $nomor=1; ?>
      <?php while($pecah=mysqli_fetch_array($ambil)){?>     
          <tr>
          <td><?php echo $nomor; ?></td>
      <td><?php echo $pecah['tanggal_rinci']; ?></td>
<td><?php echo $pecah['kode_faktur_rinci']; ?></td>
			<td><?php echo $pecah['nama_barang']; ?></td>
            <td><?php echo $pecah['QTY_barang']; ?></td>
            <td><?php echo $pecah['Subtotal']; ?></td>
          </tr>
          
          <?php $nomor++ ?>
          <?php } ?>
        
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