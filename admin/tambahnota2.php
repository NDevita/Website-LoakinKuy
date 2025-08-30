<div class="container">
	<div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
         <div class="row ">
            <div class="col-lg-3 d-lg-block "></div>
            <div class="col-lg-6">   
            <div class="p-5">
			<div class="text-center"><h1 class="h4 text-gray-900 mb-4">TAMBAH FAKTUR BELI</h1></div>
			</div>
			<div class="panel-body">
<form method="post" enctype="multipart/form-data">
	<div class="form-group text-white">
		<label>Kode Faktur Beli</label>
		<input type="text" class="form-control" name="kode_faktur"required>
	</div>
	<div class="form-group text-white">
		<label>Tanggal Pemesanan</label>
		<input type="date" class="form-control" name="tanggalF" required>
	</div>
	<div class="form-group text-white">
		<label>Pembeli</label>
		<select class="form-control" name="kode_pembeli" required>
		<?php $ambil=$koneksi->query("SELECT * FROM pembeli"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_pembeli'] ?>" > <?php echo $pecah['kode_pembeli'] ?> - <?php echo $pecah['nama_pembeli'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>Jasa Pembayaran</label>
		<select class="form-control" name="kode_jasa_pembayaran" required>
		<?php $ambil=$koneksi->query("SELECT * FROM jasa_pembayaran"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_jasa_pembayaran'] ?>" > <?php echo $pecah['kode_jasa_pembayaran'] ?> - <?php echo $pecah['nama_jasa_pembayaran'] ?>
		</option>
        <?php } ?>
        </select>
	</div>
	<div class="form-group text-white">
		<label>ID Status Pembayaran</label>
		<select class="form-control" name="kode_SB" required>
		<?php $ambil=$koneksi->query("SELECT * FROM status_bayar"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<option value="<?php echo $pecah['kode_SB'] ?>" > <?php echo $pecah['kode_SB'] ?> - <?php echo $pecah['keterangan_SB'] ?>
		</option>
        <?php } ?>
        </select>
	</div>

	<div class="form-group text-white">
		<label>Total Barang</label>
		<input type="number" class="form-control" name="total_bayar" required>
	</div>
	<div class="form-group text-white">
		<label>Total Bayar</label>
		<input type="number" class="form-control" name="total_barang"required>
	</div>
	<div class="form-group text-white">
		<label>No Pembayaran</label>
		<input type="number" class="form-control" name="no_pembayaran"required>
	</div>
	<div class="form-group text-white">
		<label>No Rekening</label>
		<input type="number" class="form-control" name="no_rekening" required>
	</div>
	<div class="form=group text-white">
		<label>Bukti Pembayaran</label>
		<input type="file" class="form-control" name="bukti_pembayaran" required>
	</div><br>
	<button class="btn btn-primary" name="Simpan">Simpan</button>
</form>
<?php
	if(isset($_POST['Simpan']))
	{
		
	$nama=$_FILES['bukti_pembayaran']['name'];
	$lokasi=$_FILES['bukti_pembayaran']['tmp_name'];
	move_uploaded_file($lokasi,"../bukti_pembayaran/".$nama);
		$koneksi->query("INSERT INTO faktur
			(kode_faktur,tanggalF,kode_pembeli,kode_jasa_pembayaran,kode_SB,total_barangF,total_bayarF,no_pembayaran,no_rekening)
			VALUES('$_POST[kode_faktur]','$_POST[tanggalF]','$_POST[kode_pembeli]','$_POST[kode_jasa_pembayaran]','$_POST[kode_SB]','$_POST[total_barang]',
			'$_POST[total_bayar]','$_POST[no_pembayaran]','$_POST[no_rekening]')");
		echo "<div class='alert alert-info'>Data Tersimpan </div>";
		echo "<meta http-equiv='refresh' content='1;url=index2.php?halaman=nota2'>";
	}
?>
