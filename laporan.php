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
$strw = "";
$jmlget =0;
    if(isset($_GET['kota'])){
      $kota = $_GET['kota'];
      $strc[] = "penjual.ID_Kota= '$kota'";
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


<div class="container-fluid px-4">
                        <h3 class="mt-4">LAPORAN KOTA DENGAN PENJUALAN TERBANYAK</h3>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index2.php?halaman=laporanpenjualan2">Dashboard</a></li>
                            <li class="breadcrumb-item active">LAPORAN PRODUK TERLARIS</li>
                        </ol>
                <br>
<br>
                    <div class="row">
      <div class="col-md-3"> 
        <div class="form-group">
          <label>Tanggal Mulai</label>
          <input type="date" class="form-control" name="tgl1" required>
        </div>
      </div>
      <div class="col-md-3">
        <div class="form-group">
          <label>  Tanggal Selesai  </label>
          <input type="date" class="form-control" name="tgl2" required>
        </div>
      </div>
      <div class="col-md-3">
                <label>  Kota  </label>
                <div class="products-sort-by mt-2 mt-lg-0" width="15">
                      <select name="kota" class="form-control">
                        <option selected disabled>-- KOTA -- </option>
                             <?php while($row = mysqli_fetch_assoc($result_kota)) { ?>
                                <option value="<?php echo $row['nama_kota']; ?>"> <?php echo $row['nama_kota']; ?></option>
                             <?php } ?>
                        </select>
                      </div></div>

                <div class="col-md-3">
                  <button type="submit" class="btn btn-primary" value="lihat" name="l4"> Tampil </button>
                </div>
              </form></div></form>
			<h5>Jumlah Surat yang diterima dari tanggal -<?php echo $tgl_mulai ?> sampai -<?php echo $tgl_selesai?></h5>
 <table class="table" border="1">
			        <thead> 
			          <tr>
                  <th scope="col">Kota / Status Pengiriman</th>
                  <?php
				  include "koneksi.php";
					$sql = "SELECT * FROM kota";
                $query = mysqli_query($koneksi, $sql); 
                while($data = mysqli_fetch_array($query)){ 
				echo "<th> $data[ID_kota] </th>";} 
				  ?>
				  
				  <th scope="col">Total </th>
				 
								</tr>
							</thead>
              <tbody>
			  <tr>
                <?php
								
				if(!isset($_POST['submit'])){
				$i=0;
				$query1 = mysqli_query($koneksi,"select * from kota ");
				$persen= mysqli_num_rows ($query1);
                $sql = "SELECT * FROM status_kirim";
                $query = mysqli_query($koneksi, $sql);
				
                while($data = mysqli_fetch_array($query)){ 
                  echo" <td> $data[status_kirim] </td>";
				  $total=0;
                  $kp = $data["kode_SK"];
				  $sql2 = "SELECT * FROM status_surat";
				  $query2 = mysqli_query($koneksi, $sql2);
				  while($data2=mysqli_fetch_array($query2)){
					  $st=$data2["id_status"];
					$n = mysqli_query ($koneksi, "select * from surat  where id_status='$st' AND id_jenis_surat='$kp'"); 
					$jn = mysqli_num_rows ($n);  
					echo" <td> $jn </td>";
					$total=$total+$jn;
				}
				echo" <td> $total </td> </tr>";
				}
				
				}
				
				else if(isset($_POST['submit']) AND isset($_POST['id_jenis_surat'])){
				$i=0;
				$query1 = mysqli_query($koneksi,"select * from surat ");
				$persen= mysqli_num_rows ($query1);
                $sql = "SELECT * FROM surat inner join jenis_surat on surat.id_jenis_surat=jenis_surat.id_jenis_surat where tanggal_masuk BETWEEN '$tgl_mulai' AND '$tgl_selesai' and surat.id_jenis_surat='$id' group by jenis_surat.id_jenis_surat  ";
                $query = mysqli_query($koneksi, $sql);
				
                while($data = mysqli_fetch_array($query)){ 
                  echo" <td> $data[jenis_surat] </td>";
				  $total=0;
                  $kp = $data["id_jenis_surat"];
				  $sql2 = "SELECT * FROM status_surat";
				  $query2 = mysqli_query($koneksi, $sql2);
				  while($data2=mysqli_fetch_array($query2)){
					  $st=$data2["id_status"];
					$n = mysqli_query ($koneksi, "select * from surat  where id_status='$st' AND id_jenis_surat='$kp' and tanggal_masuk BETWEEN '$tgl_mulai' AND '$tgl_selesai'"); 
					$jn = mysqli_num_rows ($n);  
					echo" <td> $jn </td>";
					$total=$total+$jn;
				}
				echo" <td> $total </td> </tr>";
				}
				
				}
                ?>
                  </tr>
                    
				
              
                            <!-- /# card -->
                        </div>
                        <!-- /# column -->
                    </div>
                    <!-- /# row -->

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="footer">
                                <p></a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>