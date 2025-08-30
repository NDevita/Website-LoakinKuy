
<?php
include 'koneksi.php';

$query= mysqli_query ($koneksi,"SELECT * FROM barang join pedagang ON barang.kode_pedagang=pedagang.kode_pedagang");
?> 
<?php
include ('koneksi.php');
$Kode_Jenis_Barang="";
$Kode_Kelompok_Barang="";
$strq="";
$strw="";
$jmlh=0;



if (isset($_POST['kelompok_barang']))
{
    $Kode_Kelompok_Barang=$_POST['kelompok_barang'];
    $strc[]="barang.kode_kelompok='$Kode_Kelompok_Barang'";
    $jmlh++;
} 
if (isset($_POST['jenis_barang']))
{
    $Kode_Jenis_Barang=$_POST['jenis_barang'];
    $strc[]="kelompok_barang.kode_jenis='$Kode_Jenis_Barang'";
    $jmlh++;
} 
 
$i=1;
if($jmlh>0)
{
    $strw="WHERE ";
    foreach ($strc as $strs)
    {
        $strw .=$strs;
        if($i<$jmlh)
        {
            $strw .=" AND ";
            $i++;
        }
    }
}
$query="SELECT * FROM barang JOIN kelompok_barang ON barang.kode_kelompok=kelompok_barang.kode_kelompok JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang JOIN kota ON pedagang.kota=kota.kode_kota JOIN jenis_barang ON kelompok_barang.kode_jenis=jenis_barang.kode_jenis  
$strw ";
$result=mysqli_query($koneksi,$query);
$resnum=mysqli_num_rows($result);                     
$pecah3=$koneksi->query("SELECT * From kelompok_barang");
$pecah2=$koneksi->query("SELECT * From jenis_barang"); 
?>

      <!-- Content -->
            <div class="">
                        <div class="card-header py-3">
                           <center> <h5 class="m-0 font-weight-bold text-white">LAPORAN DATA PENJUALAN BERDASARKAN KELOMPOK DAN JENIS BARANG</h5></center>
                        </div>
                        </ol>
 <!-- <form class="form-inline" role="search" method="post" action="index2.php?halaman=laporandatapenjual3">
    <div class="form-group">
      <input type="text" class="form-control" name="keyword" placeholder="Masukkan Nama Penjual" autofocus autocomplete="off">
    <div class="text-end">
      <button class="btn btn-primary" name="cari">Cari</button>
    </div>
    </div>
  </form>-->

    <form  method="POST">
    <div class="row">
  <div class="col-md-3">
        <div class="form-group">
        <label>  Jenis Barang  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="jenis_barang" class="form-control" id="jenis_barang">
                        <option selected disabled>-- JENIS BARANG-- </option>
                             <?php while($row = mysqli_fetch_assoc($pecah2)) { ?>
                                <option value="<?php echo $row['kode_jenis']; ?>"> <?php echo $row['nama_jenis']; ?></option>
                             <?php } ?>
                        </select>
                      </div>
                  </div></div>
                  <div class="col-md-3">
        <div class="form-group">
        <label>  Kelompok Barang  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="kelompok_barang" class="form-control" id="kelompok_barang">
                        <option selected disabled>-- KELOMPOK BARANG-- </option>
                             <?php while($row = mysqli_fetch_assoc($pecah3)) { ?>
                                <option value="<?php echo $row['kode_kelompok']; ?>"> <?php echo $row['nama_kelompok']; ?></option>
                             <?php } ?>
                        </select>
                      </div></div></div>

            <div class="col-md-2">
                <br/>
                <input type="submit" class="btn btn-primary mb-4" name="submit" value="Search">
           </div>
      </div>
    <br/>
  </div>
</form>
</div>

<div class="card-body">
<table table class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
                                        <tr>
                                             <th><center>No</th>
                                             <th><center>Nama Penjual</th>
                                             <th><center>Jenis Barang</th>
                                             <th><center>Kelompok Barang</th>
                                             <th><center>Nama Kota</th>
                                        </tr>
                                <tbody>
                               <?php
                                 $nomor=1;
                                 while($db=$result->fetch_assoc()){
                                ?>

                                               <tr>
                                                   <td><center><?php echo $nomor++; ?></td>
                                                   <td><center><?php echo $db['nama_pedagang'];?></td>
                                                   <td><center><?php echo $db['nama_jenis'];?></td>
                                                   <td><center><?php echo $db['nama_kelompok'];?></td>
                                                   <td><center><?php echo $db['nama_kota'];?></td>
                                          
                                            </tr>
                                        <?php } ?> 
                                        </tbody>
                                        <tfoot  class="bg-primary">
              <tr>
                <th colspan="4"><center>Total</th>
                <th><center><?php echo number_format($nomor-1)?></th>
              </tr>
            </tfoot>

                                    </thead>
                                    
                                </table> 
<button  onclick="window.print()"  class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
<span><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='index2.php?halaman=laporandatapenjual'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button>
          </span>
          <section>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js" type="text/javascript"></script>
<script>window.jQuery || document.write('<script src="js/vendor/jquery-1.11.2.min.js"><\/script>')</script>

  <script src="js/vendor/bootstrap.min.js"></script>

  <script src="js/datepicker.js"></script>
  <script src="js/plugins.js"></script>
  <script src="js/main.js"></script>
  <script src="js/jquery.js"></script>
  <script>
    $(document).ready(function() {
      $('#jenis_barang').change(function() {
        var jenis_barang = $(this).val();

$.ajax({
          type: 'POST',
          url: 'metode.php',
          data: 'jenis_barang='+jenis_barang,
          success: function(response) {
            $('#kelompok_barang').html (response);
          }
        });
      })
    });
  </script>
</section>