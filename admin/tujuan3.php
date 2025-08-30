<h2><center> KOTA TUJUAN </center></h2>
<form class="form-horizontal" role="search" method="post" action="index3.php?halaman=searchtujuan3">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Nama Kota" autofocus autocomplete="off">
			
			</div>
		</div>
		<div class="col-md-2">
			<label></label>
			<button class="btn btn-primary" name="cari">Cari</button>
		</div>
		</div>
		</form>

<br>
<table class="table table-bordered"background="33.jpg">
	<thead>
		<tr>
			<th>NO</th>
			<th>KodeTujuan</th>
			<th>Nama Kota</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><?php echo $nomor; ?></td>
			<td><?php echo $pecah['kode_kota_tujuan']; ?></td>
			<td><?php echo $pecah['nama_kota_tujuan']; ?></td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
