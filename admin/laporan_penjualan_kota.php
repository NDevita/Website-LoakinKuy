  <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,700' rel='stylesheet' type='text/table/css'>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="table/css/style.css">
<?php
include 'koneksi.php';
$id_kota="";
$strq="";
$strw="";
$jmlh=0;
$tgl_mulai="";
$tgl_selesai="";


if (isset($_POST['tgl_mulai']))
{
    $tgl_mulai=$_POST['tgl_mulai'];
} 
if (isset($_POST['tgl_selesai']))
{
    $tgl_selesai=$_POST['tgl_selesai'];
} 
if (isset($_POST['id_kota']))
{
    $id_kota=$_POST['id_kota'];
    $strc[]="penjual.kota='$id_kota'";
    $jmlh++;
}
if (isset($_POST['id_jenis']))
{
    $id_jenis=$_POST['id_jenis'];
    $strc[]="jenis_barang.id_jenis='$id_jenis'";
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
$query="SELECT * FROM transaksi INNER Join barang On transaksi.id_barang=barang.id_barang JOIN kelompok_barang ON barang.id_kelompok_barang= kelompok_barang.id_kelompok_barang join jenis_barang on kelompok_barang.id_jenis=jenis_barang.id_jenis Join penjual On barang.id_penjual=penjual.id_penjual Join kota On penjual.kota=kota.id_kota JOIN faktur_rinci ON transaksi.id_faktur_rinci=faktur_rinci.id_faktur_rinci JOIN faktur_beli ON faktur_rinci.id_faktur_beli=faktur_beli.id_faktur_beli $strw AND tgl_rinci BETWEEN '$tgl_mulai' AND '$tgl_selesai'";

$result=mysqli_query($koneksi,$query);
$resnum=mysqli_num_rows($result);                   
$pecah2=$koneksi->query("SELECT * From kota");
$pecah21=$koneksi->query("SELECT * From jenis_barang");                                  
?>

<div class="card shadow mb-4">
                        <div class="card-header py-3">
                           <center> <h5 class="m-0 font-weight-bold text-dark">LAPORAN PENJUALAN BERDASARKAN KOTA & JENIS BARANG</h5></center>
                        </div>
                        </ol>
</p> 

<form action="index.php?halaman=laporan_penjualan_kota" method="post" class="form">
    <br/>
    <div class="row">
        <div class="col-md-2">
            <div class="form-group">
                <label>Tanggal Mulai :</label>
                <input type="date" class="form-control" name="tgl_mulai" value="<?php echo $tgl_mulai?>" required >
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label>Tanggal Selesai :</label>
                <input type="date" class="form-control" name="tgl_selesai" value="<?php echo $tgl_selesai?>" required >
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label>Kota :</label>
                <select class="form-control" name="id_kota">
                    <option selected disabled>-- PILIH KOTA -- </option>
                    <?php while($row = mysqli_fetch_assoc($pecah2)) { ?>
                        <option value="<?php echo $row['id_kota']; ?>"> <?php echo $row['nm_kota']; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label>Jenis Barang :</label>
                <select class="form-control" name="id_jenis">
                    <option selected disabled>-- PILIH JENIS -- </option>
                    <?php while($row = mysqli_fetch_assoc($pecah21)) { ?>
                        <option value="<?php echo $row['id_jenis']; ?>"> <?php echo $row['nm_jns_brg']; ?></option>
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
<div class="card-body">
    <table class="table">
     <thead class="thead-primary">
        <tr>
        <th>Nomor</th>
        <th>Tanggal Penjualan</th>
        <th>Kota </th>
        <th>Kelompok Barang </th>
        <th>Jenis Barang </th>
        <th>Nama Barang </th>
        <th>JUMLAH </th>
    </thead>
    <tbody>
        <?php
        $nomor=1;
        while($perproduk=$result->fetch_assoc()){
            ?>
            <tr>
                <th><?php echo $nomor++; ?></th>
                <th><?php echo $perproduk['tgl_rinci']; ?></th>
                <th><?php echo $perproduk['nm_kota']; ?></th>
                <th><?php echo $perproduk['nm_kelompok_barang']; ?></th>
                <th><?php echo $perproduk['nm_jns_brg']; ?></th>
                <th><?php echo $perproduk['nm_barang']; ?></th>
                <th><?php echo number_format($perproduk['qty_barang']);?> Kg</th>
            </tr>
        <?php $total=($perproduk['qty_barang']*$perproduk['harga']); ?>
        <?php } ?>
    </tbody>
</table>