<!-- /# row -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <center> <h5 class="m-0 font-weight-bold text-dark">REKAP BARANG TERLARIS</h5></center>
    </div>
    </ol>
</div>
								  
                                  </div>
                                  <h5> Berdasarkan : </h5>
                                     <form method="post">
                                  <input type="radio" name="rekap1" value="kelompok"/> Kelompok Barang
                                  <input type="radio" name="rekap2" value="jenis"/> Jenis Barang
                                  <input type="radio" name="rekap3" value="kota"/> Kota
                                  <input type="radio" name="rekap4" value="penjual"/> Penjual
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
                  <button type="submit" class="btn btn-primary" value="lihat" name="l4"> Tampil </button>
                </div>
							</form></div></form>

                            <br><br>  <div class="row">
    
                                  
  <div class="table-responsive">
  <?php 
  if (isset ($_POST['l4'])and isset($_POST['rekap1']) and isset($_POST['tgl1']) and isset($_POST['tgl2'])){?>
     <?php $dt1=$_POST['tgl1'];
      $dt2=$_POST['tgl2'];?> 
  <table table class="table table-bordered border-light text-white" >
      <thead class="bg-primary">
        <tr>
        <th>No.</th>
        <th>Nama Kelompok Barang</th>
        <th>Jumlah Terjual</th>
      </tr>
      </thead>
      <tbody>
        <?php $total=0; ?>
        <?php $nomor=1; ?>
        <?php $ambil= mysqli_query ($koneksi,"SELECT nama_kelompok,sum(QTY_barang) AS Jumlah FROM transaksi_pembelian
         LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang 
         LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
         JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
         JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis where tanggal_rinci BETWEEN '$dt1' AND '$dt2' GROUP BY kelompok_barang.kode_kelompok order by Jumlah desc limit 10");?>
        <?php while($row=mysqli_fetch_array($ambil)){?>
        
        <tr>
          <td><?php echo $nomor; ?> </td>
          <td><?php echo $row['nama_kelompok']; ?> </td>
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
    </table><button  onclick="window.print()"  class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
        <span><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='index2.php?halaman=rekapterlaris'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button>
  </span></th></center></th></tr></tfoot></table></div></div></form><?php }; ?>
  
  
  
  
    <?php 
  if (isset ($_POST['l4'])and isset($_POST['rekap2'])and isset($_POST['tgl1']) and isset($_POST['tgl2'])){?>
    <?php $dt1=$_POST['tgl1'];
      $dt2=$_POST['tgl2'];?>
  <table table class="table table-bordered border-light text-white" >
      <thead class="bg-primary">
        <tr>
        <th>No.</th>
        <th>Nama Jenis Barang</th>
        <th>Jumlah Terjual</th>
      </tr>
      </thead>
      <tbody>
        <?php $total=0; ?>
        <?php $nomor=1; ?>
        <?php $ambil= mysqli_query ($koneksi,"SELECT nama_jenis, sum(QTY_barang) AS Jumlah FROM transaksi_pembelian
         LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang 
         LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
         JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
         JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis where tanggal_rinci BETWEEN '$dt1' AND '$dt2'
         GROUP BY jenis_barang.kode_jenis order by Jumlah desc limit 10");?>
        <?php while($row=mysqli_fetch_array($ambil)){?>
        
        <tr>
          <td><?php echo $nomor; ?> </td>
          <td><?php echo $row['nama_jenis']; ?> </td>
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
    </table><button  onclick="window.print()"  class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
        <span><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='index2.php?halaman=rekapterlaris'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button></span></th></center></th></tr></tfoot></table></div></div></form><?php }; ?>
  
  
  
    <?php 
  if (isset ($_POST['l4'])and isset($_POST['rekap3'])and isset($_POST['tgl1']) and isset($_POST['tgl2'])){?>
    <?php $dt1=$_POST['tgl1'];
      $dt2=$_POST['tgl2'];?>
  <table table class="table table-bordered border-light text-white" >
      <thead class="bg-primary">
        <tr>
        <th>No.</th>
        <th>Nama Jenis Barang</th>
        <th>Jumlah Terjual</th>
      </tr>
      </thead>
      <tbody>
        <?php $total=0; ?>
        <?php $nomor=1; ?>
        <?php $ambil= mysqli_query ($koneksi,"SELECT nama_kota,  sum(QTY_barang) AS Jumlah FROM transaksi_pembelian
         LEFT JOIN barang ON transaksi_pembelian.kode_barang = barang.kode_barang 
         LEFT JOIN faktur_rinci ON transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci
         JOIN kelompok_barang on barang.kode_kelompok=kelompok_barang.kode_kelompok
         JOIN jenis_barang On kelompok_barang.kode_jenis=jenis_barang.kode_jenis
      JOIN pedagang on barang.kode_pedagang=pedagang.kode_pedagang
      JOIN kota on pedagang.kota=kota.kode_kota where tanggal_rinci BETWEEN '$dt1' AND '$dt2'
      GROUP BY kota.kode_kota order by Jumlah desc limit 10");?>
        <?php while($row=mysqli_fetch_array($ambil)){?>
        
        <tr>
          <td><?php echo $nomor; ?> </td>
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
    </table><button  onclick="window.print()"  class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
        <span><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='index2.php?halaman=rekapterlaris'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button></span></th></center></th></tr></tfoot></table></div></div></form><?php }; ?>
  
  
  
  
      <?php 
  if (isset ($_POST['l4'])and isset($_POST['rekap4'])and isset($_POST['tgl1']) and isset($_POST['tgl2'])){?>
    <?php $dt1=$_POST['tgl1'];
      $dt2=$_POST['tgl2'];?>
  <table table class="table table-bordered border-light text-white" >
      <thead class="bg-primary">
        <tr>
        <th>No.</th>
        <th>Nama Penjual</th>
        <th>Jumlah Terjual</th>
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
      JOIN kota on pedagang.kota=kota.kode_kota where tanggal_rinci BETWEEN '$dt1' AND '$dt2'
      GROUP BY pedagang.kode_pedagang order by Jumlah desc limit 10");?>
        <?php while($row=mysqli_fetch_array($ambil)){?>
        
        <tr>
          <td><?php echo $nomor; ?> </td>
          <td><?php echo $row['nama_pedagang']; ?> </td>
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
    </table><button  onclick="window.print()"  class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
        <span><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='index2.php?halaman=rekapterlaris'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button></span></th></center></th></tr></tfoot></table></div></div></form><?php }; ?>