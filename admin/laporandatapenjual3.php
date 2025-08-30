<?php
include 'koneksi.php';
$id_kota="";
$id_jenis="";
$id_kelompok_barang="";
$strq="";
$strw="";
$jmlh=0;

if (isset($_POST['id_kota']))
{
    $id_kota=$_POST['id_kota'];
    $strc[]="pedagang.kota='$id_kota'";
    $jmlh++;
}
if (isset($_POST['id_kelompok_barang']))
{
    $id_kelompok_barang=$_POST['id_kelompok_barang'];
    $strc[]="barang.kode_kelompok='$id_kelompok_barang'";
    $jmlh++;
} 
if (isset($_POST['id_jenis']))
{
    $id_jenis=$_POST['id_jenis'];
    $strc[]="kelompok_barang.kode_jenis='$id_jenis'";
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
$query="SELECT nama_jenis, count(barang.kode_pedagang) 
AS jumlah FROM barang JOIN kelompok_barang ON barang.kode_kelompok=kelompok_barang.kode_kelompok JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang
JOIN jenis_barang ON kelompok_barang.kode_jenis=jenis_barang.kode_jenis $strw GROUP BY kelompok_barang.kode_jenis";
$query2="SELECT nama_kelompok, count(barang.kode_pedagang) 
AS jumlah FROM barang JOIN kelompok_barang ON barang.kode_kelompok=kelompok_barang.kode_kelompok JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang
JOIN jenis_barang ON kelompok_barang.kode_jenis=jenis_barang.kode_jenis $strw GROUP BY barang.kode_kelompok";
$query3="SELECT *,count(barang.kode_pedagang) AS jumlah FROM barang JOIN kelompok_barang ON barang.kode_kelompok=kelompok_barang.kode_kelompok JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang
JOIN jenis_barang ON kelompok_barang.kode_jenis=jenis_barang.kode_jenis $strw GROUP BY barang.kode_barang";
$result=mysqli_query($koneksi, $query);
$result2=mysqli_query($koneksi, $query2);
$result3=mysqli_query($koneksi, $query3);
$resnum=mysqli_num_rows($result);     
$resnum2=mysqli_num_rows($result2);   
$resnum3=mysqli_num_rows($result3);                
$pecah2=$koneksi->query("SELECT * From kota");                                 
?>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,700' rel='stylesheet' type='text/table/css'>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="table/css/style.css">
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <center> <h5 class="m-0 font-weight-bold text-dark">LAPORAN DATA PENJUALAN PENJUAL</h5></center>
    </div>
    </ol>
</div>
<form action="index2.php?halaman=laporandatapenjual3" method="post" class="form text-white">
                <input type="radio" name="rekap1" value="kelompok"/> Kelompok Barang
                <input type="radio" name="rekap2" value="jenis"/> Jenis Barang
                <input type="radio" name="rekap3" value="barang"/> Barang
<br>
    <div class="row">
        <div class="col-md-4">
            <div class="form-group text-white">
                <label>Kota :</label>
                <select class="form-control" name="id_kota">
                    <option selected disabled>-- PILIH KOTA -- </option>
                    <?php while($row = mysqli_fetch_assoc($pecah2)) { ?>
                        <option value="<?php echo $row['kode_kota']; ?>"> <?php echo $row['nama_kota']; $kota=$row['nama_kota']; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <br/>
            <input type="submit" class="btn btn-primary mb-4" name="submit" value="Search">
        </div>
    </div>
</form>
<h2>
  <div class="card-body">
    <div class="table-wrap">
<table table class="table table-bordered border-light text-white" >
                <?php
                if (isset ( $_POST['submit']) and isset($_POST['rekap1'])){?>
                    <thead class="thead-primary">
                <tr>
                    <th><p style="text-align: center ; ">No</th>
                    <th><p style="text-align: center ; ">Kelompok Barang</th>
                    <th><p style="text-align: center ; ">Jumlah Penjual</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                <?php $nomor=1;
                     $total=0;
                    while($db=$result2->fetch_assoc()){ ?>
                        <tr>
                        <td><?php echo $nomor++; ?></td>
                        <td><?php echo $db['nama_kelompok'];?></td>
                        <td><?php echo $db['jumlah'];?></td>
                        </tr>
                <?php } ?>
                 <?php } 
                 elseif (isset ( $_POST['submit']) and isset($_POST['rekap2'])){?>
                    <thead class="thead-primary">
                <tr>
                    <th><p style="text-align: center ; ">No</th>
                    <th><p style="text-align: center ; ">jenis Barang</th>
                    <th><p style="text-align: center ; ">Jumlah Penjual</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                <?php $nomor=1;
                     $total=0;
                    while($db=$result->fetch_assoc()){ ?>
                        <tr>
                        <td><?php echo $nomor++; ?></td>
                        <td><?php echo $db['nama_jenis'];?></td>
                        <td><?php echo $db['jumlah'];?></td>
                        </tr>
                <?php } ?>
                 <?php } 
                   elseif (isset ( $_POST['submit']) and isset($_POST['rekap3'])){?>
                    <thead class="thead-primary">
                <tr>
                    <th><p style="text-align: center ; ">No</th>
                    <th><p style="text-align: center ; ">Nama Barang</th>
                    <th><p style="text-align: center ; ">Jumlah Penjual</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                <?php $nomor=1;
                     $total=0;
                    while($db=$result3->fetch_assoc()){ ?>
                        <tr>
                        <td><?php echo $nomor++; ?></td>
                        <td><?php echo $db['nama_barang'];?></td>
                        <td><?php echo $db['jumlah'];?></td>
                        </tr>
                <?php } ?>
                 <?php } 
                 else
                 { ?>
                <thead class="thead-primary">
                <tr>
                  <th scope="col"><p style="text-align: center ; ">KOTA</p></th>
                  <th scope="col"><p style="text-align: center ;">Jumlah</p> </th>                
                </tr>
                </thead>
                <tbody>
                <tr>
                <?php
                    $i=0;
                $query1 = mysqli_query($koneksi,"SELECT * FROM kota ");
                $persen= mysqli_num_rows ($query1);
                $sql = "SELECT * FROM kota";
                $query = mysqli_query($koneksi, $sql);
                
                while($data = mysqli_fetch_array($query)){ 
                  echo" <td> $data[nama_kota] </td>";
                  $total=0;
                  $kp = $data["kode_kota"];
                  $sql2 = "SELECT * FROM pedagang";
                  $query2 = mysqli_query($koneksi, $sql2);
                  $data2=mysqli_fetch_array($query2);
                      $st=$data2["kota"];
                    $n = mysqli_query ($koneksi, "SELECT * FROM pedagang where kota='$kp' "); 
                    $jn = mysqli_num_rows ($n);  
                    echo" <td> $jn </td>";
                    $total=$total+$jn;
                echo "</tr>";
                 }
                 }
                ?>
            </tr></tbody></table></div>  
  <script src="js/jquery.min.js"></script>
  <script src="js/popper.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/main.js"></script>