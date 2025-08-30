<?php
include 'koneksi.php';
$ID_Status_Pembayaran="";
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
if (isset($_POST['kode_SB']))
{
    $ID_Status_Pembayaran=$_POST['kode_SB'];
    $strc[]="faktur.kode_SB='$ID_Status_Pembayaran'";
    $jmlh++;
}
if (isset($_POST['keyword']))
{
    $Nama_Pembeli=$_POST['keyword'];
    $strc[]="pembeli.nama_pembeli LIKE '%$Nama_Pembeli%'";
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
$query="SELECT *FROM faktur  JOIN pembeli ON faktur.kode_pembeli=pembeli.kode_pembeli 
        inner JOIN jasa_pembayaran ON faktur.kode_jasa_pembayaran=jasa_pembayaran.kode_jasa_pembayaran 
        inner JOIN status_bayar ON faktur.kode_SB=status_bayar.kode_SB $strw AND tanggalF BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
$result=mysqli_query($koneksi,$query);
$resnum=mysqli_num_rows($result);                   
$pecah2=$koneksi->query("SELECT * From status_bayar");                                  
?>

<div class="">
                        <div class="card-header py-3">
                           <center> <h5 class="m-0 font-weight-bold text-white">FAKTUR BELI </h5></center>
                        </div>
                        </ol>
</p> 

<form action="index2.php?halaman=nota2" method="post" class="form">
    <br/>
    <!--<div class="form-inline">
      <input type="text" class="form-control" name="keyword" placeholder="Masukkan Nama Pembeli" autofocus autocomplete="off">
    <div class="text-end">
      <button class="btn btn-primary" name="cari">Cari</button>
    </div>-->
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group text-white">
                <label>Tanggal Mulai :</label>
                <input type="date" class="form-control" name="tgl_mulai" value="<?php echo $tgl_mulai?>" required >
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group text-white">
                <label>Tanggal Selesai :</label>
                <input type="date" class="form-control" name="tgl_selesai" value="<?php echo $tgl_selesai?>" required >
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group text-white">
                <label>Status Pembayaran</label>
                <select class="form-control" name="kode_SB">
                    <option selected disabled>-- PILIH STATUS PEMBAYARAN -- </option>
                    <?php while($row = mysqli_fetch_assoc($pecah2)) { ?>
                        <option value="<?php echo $row['kode_SB']; ?>"> <?php echo $row['keterangan_SB']; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <br/>
            <input type="submit" class="btn btn-primary mb-4" name="submit" value="Search">
        </div>
    </div>
    <br/><br/>
</form>
    

            <div class="">
              <!-- /.card-header -->
               <div class="card-body">
                            <div class="table-responsive">
							<table table class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
                            <tr>
                                <th> No. </th>
                                <th> ID Faktur Beli </th>
                                <th> Tanggal </th>
                                <th> Nama Pembeli </th>
                                <th> Status Pembayaran </th>
                                <th> Jasa Pembayaran </th>
                                <th> Total Barang </th>
                                <th> Total Bayar </th>
                                <th> QTY </th>
                                <th> No Rekening Pembeli </th>
                                <th> No Pembayaran </th>
                                <th><center> Aksi </th>
                            </tr>
                        </thead>
    <tbody>
        <?php $nomor=1;?>
        <?php while($pecah=$result->fetch_assoc()){ 
            ?>
        <tr>
            <td><?php echo $nomor; ?></td>
            <td> <?php echo $pecah['kode_faktur']; ?></td>
            <td><?php echo $pecah['tanggalF']; ?></td>
            <td> <?php echo $pecah['nama_pembeli']; ?></td>
            <td><?php echo $pecah['keterangan_SB']; ?></td>
            <td><?php echo $pecah['nama_jasa_pembayaran']; ?></td>
            <td><?php echo $pecah['total_barangF']; ?></td>
            <td>Rp.<?php echo number_format ($pecah['total_bayarF']); ?></td>
            <td><?php echo $pecah['qty']; ?></td>
            <td><?php echo $pecah['rekening_pembeli']; ?></td>
            <td><?php echo $pecah['no_pembayaran']; ?></td>
            <td> 
               <a href="index2.php?halaman=hapusnota2&id=<?php echo $pecah['kode_faktur']; ?>"
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">Hapus</a>        
        <a href="index2.php?halaman=fakturubah2&id=<?php echo $pecah['kode_faktur']; ?>"class="btn-warning btn"> Ubah </a> 
        <div class="btn-group">
			<a href="nota1.php?id=<?php echo $pecah['kode_faktur'];?> "class="btn btn-info" > Detail </i></a>
			 <div class="btn-group">
			<?php if ( ($pecah['kode_SB']=="SB3")): ?>
			<a href="lihatpembayaran2.php?id=<?php echo $pecah['kode_faktur'];?>" class="btn btn-success" > Lihat Pembayaran </i></a> 
			<?php endif ?>
			</td></td>
            </td>
        </tr>
        <?php $nomor++; ?>
        <?php } ?>
    </tbody>
</table>
            <a href="index2.php?halaman=tambahnota2" class = "btn btn-primary"> Tambah Data </a>
</div>
</div>
</tbody>