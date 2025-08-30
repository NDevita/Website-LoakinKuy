<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH FAKTUR RINCI</h1></div>
			</div>
			<div class="panel-body">
<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Faktur Rinci</label>
		<input type="text" class="form-control" name="kode_faktur_rinci">
	</div>
	<div class="form-group text-white">
		<label>Tanggal</label>
		<input type="date" class="form-control" name="tanggal_rinci">
	</div>
	
	<div class="form-group text-white">
		<label>Kode Faktur Beli</label>
		<select class="form-control" name="faktur" >
		<?php $ambil=$koneksi->query("SELECT * FROM faktur"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_faktur'] ?>" > <?php echo $pecah['kode_faktur'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>Pengiriman</label>
		<select class="form-control" name="pengiriman" >
		<?php $ambil=$koneksi->query("SELECT * FROM pengiriman"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_pengiriman'] ?>" > <?php echo $pecah['kode_pengiriman'] ?> 
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label> Status Pengiriman</label>
		<select class="form-control" name="kode_SK" >
		<?php $ambil=$koneksi->query("SELECT * FROM status_kirim"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_SK'] ?>" > <?php echo $pecah['kode_SK'] ?> - <?php echo $pecah['ket_SK'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	
	<div class="form-group text-white">
		<label>Status Transfer</label>
		<select class="form-control" name="status_transfer" >
		<?php $ambil=$koneksi->query("SELECT * FROM status_transfer_penjual"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_status_transfer'] ?>" > <?php echo $pecah['kode_status_transfer'] ?> - <?php echo $pecah['ket_status_transfer'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>Total Transfer</label>
		<input type="number" class="form-control" name="Totalb">
	</div>
	<div class="form-group text-white">
		<label>Pedagang</label>
		<select class="form-control" name="kode_pedagang" >
		<?php $ambil=$koneksi->query("SELECT * FROM pedagang"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_pedagang'] ?>" > <?php echo $pecah['nama_pedagang'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>QTY Pertoko</label>
		<input type="number" class="form-control" name="qty">
	</div>
	<div class="form-group text-white">
		<label>Total Rinci</label>
		<input type="number" class="form-control" name="Total">
	</div>
	<div class="form-group text-white">
		<label>Penilaian</label>
		<input type="text" class="form-control" name="penilaian">
	</div>
<br>
	<button class="btn btn-primary" name="Simpan">Simpan</button>
</form></div></div></div></div></div></div>
<?php
	if(isset($_POST['Simpan']))
	{
		$koneksi->query("INSERT INTO faktur_rinci
			(kode_faktur_rinci,tanggal_rinci,no_resi,kode_faktur,kode_pengiriman,kode_SK,kode_status_transfer,transfer_uang_penjual,kode_pedagang,QTY_barang_pertoko,total_rinci,penilaian)
			VALUES('$_POST[kode_faktur_rinci]','$_POST[tanggal]','$_POST[noresi]','$_POST[faktur]','$_POST[pengiriman]',
			'$_POST[kode_SK]','$_POST[status_transfer]','$_POST[Totalb]','$_POST[kode_pedagang]','$_POST[qty]','$_POST[Total]','$_POST[penilaian]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=faktur2'>";
	}
?>
