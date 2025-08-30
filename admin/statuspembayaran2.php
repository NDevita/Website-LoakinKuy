<h2><center> STATUS PEMBAYARAN </center></h2>
<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchstatuspembayaran2">
		<div class="col-md-3">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Keterangan Status Pembayaran" autofocus autocomplete="off">
			
			</div>
		</div>
		<div class="col-md-2">
			<label></label>
			<button class="btn btn-primary" name="cari">Cari</button>
		</div>
		</form>
 <br>
<table class="table table-bordered"background="30.jpg">
	<thead>
		<tr>
			<th>NO</th>
			<th>Kode Status Pembayaran</th>
			<th>Keterangan Status Pembayaran</th>
			<th>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM status_bayar"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><?php echo $nomor; ?></td>
			<td><?php echo $pecah['kode_SB']; ?></td>
			<td><?php echo $pecah['keterangan_SB']; ?></td>
			<td>
				<a href="index2.php?halaman=hapusstatuspembayaran2&id=<?php echo $pecah['kode_SB']; ?>"
				onclick="return confirm('yakin hapus?')"class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahstatuspembayaran2&id=<?php echo $pecah['kode_SB']; ?>"
				class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahstatuspembayaran2" class="btn-info btn">Tambah</a>
</td>