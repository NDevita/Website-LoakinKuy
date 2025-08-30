<h2><center> STATUS PENGIRIMAN </center></h2>
<form class="form-horizontal" role="search" method="post" action="index.php?halaman=searchstatuspengiriman">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Keterangan Status Pengiriman" autofocus autocomplete="off">
			
			</div>
		</div>
		<div class="col-md-2">
			<label></label>
			<button class="btn btn-primary" name="cari">Cari</button>
		</div>
		</form>
 <br>
<table class="table table-bordered"background="31.jpg">
	<thead>
		<tr>
			<th>NO</th>
			<th>Kode Status Pengiriman</th>
			<th>Keterangan Status Pengiriman</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM status_kirim"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><?php echo $nomor; ?></td>
			<td><?php echo $pecah['kode_SK']; ?></td>
			<td><?php echo $pecah['ket_SK']; ?></td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>