<?php
include 'koneksi.php';
$ID_Status_Pengiriman="";
$ID_Status_Transfer_Penjual="";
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
if (isset($_POST['ID_Status_Pengiriman']))
{
    $ID_Status_Pengiriman=$_POST['ID_Status_Pengiriman'];
    $strc[]="faktur_rinci.kode_SK='$ID_Status_Pengiriman'";
    $jmlh++;
}
if (isset($_POST['ID_Status_Transfer_Penjual']))
{
    $ID_Status_Transfer_Penjual=$_POST['ID_Status_Transfer_Penjual'];
    $strc[]="faktur_rinci.kode_status_transfer='$ID_Status_Transfer_Penjual'";
    $jmlh++;
}
if (isset($_POST['keyword']))
{
    $Nama_Penjual=$_POST['keyword'];
    $strc[]="pedagang.nama_pedagang LIKE '%$Nama_Penjual%'";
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
$query="SELECT * FROM faktur_rinci JOIN  faktur ON faktur_rinci.kode_faktur=faktur.kode_faktur JOIN status_bayar on faktur.kode_SB=status_bayar.kode_SB
         JOIN status_kirim ON faktur_rinci.kode_SK=status_kirim.kode_SK JOIN pengiriman 
         ON faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman JOIN status_transfer_penjual ON 
         faktur_rinci.kode_status_transfer =status_transfer_penjual.kode_status_transfer JOIN pedagang ON 
         faktur_rinci.kode_pedagang =pedagang.kode_pedagang $strw AND faktur_rinci.tanggal_rinci BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
$result=mysqli_query($koneksi,$query);
$resnum=mysqli_num_rows($result);                   
$pecah2=$koneksi->query("SELECT * From status_transfer_penjual");
$pecah3=$koneksi->query("SELECT * From status_kirim");                                  
?>

<div class="">
                        <div class="card-header py-3">
                           <center> <h5 class="m-0 font-weight-bold text-white">FAKTUR RINCI </h5></center>
                        </div>
                        </ol>
</p> 

<form action="index2.php?halaman=faktur2" method="post" class="form">
    <br/>
    <!--<div class="form-inline">
      <input type="text" class="form-control" name="keyword" placeholder="Masukkan Nama Penjual" autofocus autocomplete="off">
    <div class="text-end">
      <button class="btn btn-primary" name="cari">Cari</button>
    </div>-->
    </div>
    <div class="row">
        <div class="col-md-2">
            <div class="form-group text-white">
                <label>Tanggal Mulai :</label>
                <input type="date" class="form-control" name="tgl_mulai" value="<?php echo $tgl_mulai?>" required >
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group text-white">
                <label>Tanggal Selesai :</label>
                <input type="date" class="form-control" name="tgl_selesai" value="<?php echo $tgl_selesai?>" required >
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group text-white">
                <label>Status Pengiriman :</label>
                <select class="form-control" name="ID_Status_Pengiriman">
                    <option selected disabled>-- PILIH STATUS PENGIRIMAN -- </option>
                    <?php while($row = mysqli_fetch_assoc($pecah3)) { ?>
                        <option value="<?php echo $row['kode_SK']; ?>"> <?php echo $row['ket_SK']; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
       <!-- <div class="col-md-4">
            <div class="form-group">
                <label>Kota :</label>
                <select class="form-control" name="ID_Status_Transfer_Penjual">
                    <option selected disabled>-- PILIH STATUS TRANSFER PENJUAL -- </option>
                    <?php while($row = mysqli_fetch_assoc($pecah2)) { ?>
                        <option value="<?php echo $row['kode_status_transfer']; ?>"> <?php echo $row['ket_status_transfer']; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>-->
        <div class="col-md-2">
            <br/>
            <input type="submit" class="btn btn-primary mb-4" name="submit" value="Search">
        </div>
    </div>
    <br/><br/>
</form>
    
              <div class="card-body">
                            <div class="table-responsive">
							<table  class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
                            <tr>
                                          <th>No</th>
                                          <th>ID Faktur Rinci</th>
                                          <th>ID Faktur Beli</th>
                                          <th>ID Status Pengiriman</th>
                                          <th>Tanggal</th>
                                          <th>Kode Daftar Pengiriman</th>
                                          <th>ID Status Transfer Penjual</th>
                                          <th>ID Penjual</th>
                                          <th>Transfer Uang Penjual</th>
                                          <th>QTY Barang Per Toko</th>
                                          <th>Total Rinci</th>
										  <th>Aksi</th>
                                        </tr>
                        </thead>
    <tbody>
         <?php $nomor=1;?>
         <?php while($pecah=$result->fetch_assoc()){?>
        
            <tr>
            <td><?php echo $nomor?></td>
            <td><?php echo $pecah['kode_faktur_rinci'];?></td>
            <td><?php echo $pecah['kode_faktur'];?></td>
            <td><?php echo $pecah['ket_SK'];?></td>
            <td><?php echo $pecah['tanggal_rinci'];?></td>
            <td><?php echo $pecah['kode_pengiriman'];?></td>
            <td><?php echo $pecah['ket_status_transfer'];?></td>
            <td><?php echo $pecah['nama_pedagang'];?></td>
            <td>Rp.<?php echo number_format( $pecah['transfer_uang_penjual']);?></td>
            <td><?php echo $pecah['QTY_barang_pertoko'];?></td>
            <td><?php echo $pecah['total_rinci'];?></td>
            <td> <?php if (($pecah['ket_SK']=="Sudah Kirim" OR $pecah['ket_SK']=="Barang Diterima" OR $pecah['ket_SK']=="Komplain" )): ?>
			<a href="nota.php?id=<?php echo $pecah['kode_faktur_rinci'];?> "class="btn btn-info" > Detail </i></a><?php endif; ?>
            <a href="fakturrinciubah2.php?id=<?php echo $pecah['kode_faktur_rinci'];?> "class="btn btn-warning" > Ubah </i></a>
			 <div class="btn-group">
				<?php if (($pecah['kode_SK']=="SP01")): ?>
			    <a href="lihatpengiriman2.php?id=<?php echo $pecah['kode_faktur_rinci'];?>" class="btn btn-success" > Lihat Pengiriman </i></a> 
				<?php endif; ?>
			</td>
            
        </tr>
        <?php $nomor++; ?>
        <?php } ?>
    </tbody>
</table>
            <a href="index2.php?halaman=tambahfaktur2" class = "btn btn-primary"> Tambah Data </a>
</div>
</div>
</tbody>