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
if (isset($_POST['ID_Kota']))
{
	$ID_Kota=$_POST['ID_Kota'];
	$strc[]="pedagang.kota='$ID_Kota'";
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
$query="SELECT  * FROM pedagang 
INNER JOIN kota ON pedagang.kota=kota.kode_kota $strw AND Tanggal BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
$result=mysqli_query($koneksi,$query);
$resnum=mysqli_num_rows($result);					
$pecah2=$koneksi->query("SELECT * From kota");									
?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <center> <h5 class="m-0 font-weight-bold text-dark">LAPORAN DATA PENJUAL BERDASARKAN TANGGAL DAFTAR</h5></center>
    </div>
    </ol>
</div>

<form action="index2.php?halaman=laporandatapenjual2" method="post" class="form">
	<br/>
	<div class="row">
        <div class="col-md-2">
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
		<div class="col-sm-3">
			<div class="form-group text-white">
				<label>Kota :</label>
				<select class="form-control" name="ID_Kota">
					<option selected disabled>-- PILIH KOTA -- </option>
					<?php while($row = mysqli_fetch_assoc($pecah2)) { ?>
						<option value="<?php echo $row['kode_kota']; ?>"> <?php echo $row['nama_kota']; ?></option>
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
<table table class="table table-bordered border-light text-white" >
    <thead class="bg-primary">
		<tr>
			<th><center>No</th>
			<th><center>Tanggal Daftar</th>
			<th><center>Nama Penjual</th>
			<th><center>Kota Penjual</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$nomor=1;
		$total=0;
		while($db=$result->fetch_assoc()){
			?>
			<tr>
				<td><center><?php echo $nomor?></td>
				<td><center><?php echo $db['Tanggal'];?></td>
				<td><center><?php echo $db['nama_pedagang'];?></td>
				<td><center><?php echo $db['nama_kota'];?></td>
				</tr>
			<?php $nomor++;} ?>
		</tbody>
	</table>
               
	
<button  onclick="window.print()"  class="btn btn-success"><i class="fa fa-print"></i> Cetak</button>
<span><button type="button" class="btn btn-success btn-rounded btn-fw" 
           onclick="location.href='index2.php?halaman=laporandatapenjual'" data-toggle="tooltip" data-placement="top" title="Kembali">
          Kembali
          </button>
          </span>