<?php
$totalbelanja=0;
$ambilll=$koneksi->query("SELECT * FROM faktur_rinci JOIN  faktur ON faktur_rinci.kode_faktur=faktur.kode_faktur JOIN
	status_kirim ON faktur_rinci.kode_SK=status_kirim.kode_SK JOIN pengiriman 
	ON faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman JOIN status_transfer_penjual ON 
	faktur_rinci.kode_status_transfer =status_transfer_penjual.kode_status_transfer
	JOIN jasa_pembayaran ON faktur.kode_jasa_pembayaran=jasa_pembayaran.kode_jasa_pembayaran JOIN  
	pedagang ON faktur_rinci.kode_pedagang =pedagang.kode_pedagang WHERE faktur_rinci.kode_faktur_rinci='$_GET[id]' ");
$detailll=$ambilll->fetch_assoc();

$ambil=$koneksi->query("SELECT * FROM transaksi_pembelian JOIN barang ON transaksi_pembelian.kode_barang=barang.kode_barang join faktur_rinci on transaksi_pembelian.kode_faktur_rinci=faktur_rinci.kode_faktur_rinci join pedagang ON faktur_rinci.kode_pedagang =pedagang.kode_pedagang WHERE faktur_rinci.kode_faktur_rinci='$_GET[id]' "); 
$pecah=$ambil->fetch_assoc();

$totalbelanja+=($pecah['harga_barang']*$pecah['QTY_barang']);
?>

<section class="container py-1">
	<div class="row text-center pt-5">
		<div class="col-lg-6 m-auto">
			<h1 class="h1 text-success"><strong>Transfer Uang Penjual</h1></strong>
			<h5 class="h5 text-success">Silahkan Kirim Uang Ke Penjual disini</h5>
		</div>
	</div>

	<div class="alert alert-info">Total Kirim :<strong> Rp. <?php echo number_format($totalbelanja) ?></strong>
		
		<?php if (empty($detail["info"])): ?>
			<div class="row">
				<div class="col-md-7">
					<p>Silahkan melakukan pembayaran Ke </br>
						<strong><?php echo $detailll['nama_jasa_pembayaran']; ?> : <?php echo $detailll['rekening_pedagang']; ?> A.N <?php echo $detailll['nama_pedagang']; ?> </strong></p>
					</div>
				</div>
			<?php elseif (isset($detail["info"])): ?>
				<div class="row">
					<div class="col-md-7">
						<div class="alert alert-info">
							<?php echo $detail['info']; ?>
						</div>
					</div>
				</div>
			<?php endif ?>

		</div>
		
		<form method="post" enctype="multipart/form-data">
			<div class="form-group">
				<label>Nama Penjual</label>
				<input type="text" name="nama" class="form-control" readonly value ="<?php echo $detailll['nama_pedagang']; ?>">
			</div>
			<div class="form-group">
				<label>Foto Bukti</label>
				<input type="file" name="Bukti_Pembayaran" class="form-control" required>
			</div><br>
			<button class="btn btn-primary" name="kirim">Kirim</button>
		</form>
		

	</div>

	<?php 
	if(isset($_POST["kirim"]))
	{
		$a=$totalbelanja;
		$namabukti=$_FILES["Bukti_Pembayaran"]["name"];
		$lokasibukti=$_FILES["Bukti_Pembayaran"]["tmp_name"];
		$namafiks = date("YmdHis").$namabukti;
		move_uploaded_file($lokasibukti, "../bukti_pembayaran/$namafiks");
		$Tanggal_Faktur_Beli = date("Y-m-d");

		
		$koneksi->query("UPDATE faktur_rinci SET kode_status_transfer='S01', transfer_uang_penjual='$a' WHERE faktur_rinci.kode_faktur_rinci='$_GET[id]'");
		echo "<script>alert('Terimakasih sudah melakukan pembayaran ');</script>";
		echo "<script>location='index2.php?halaman=faktur2';</script>";
	}
	?>

</div>	

</section>