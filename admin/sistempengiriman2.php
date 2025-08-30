<h2><center> JENIS PENGIRIMAN </center></h2><br>
<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchsistempengiriman2">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan ID atau Nama Jasa Kirim atau Nama Kategori" autofocus autocomplete="off">
			
			</div>
		</div>
		<div class="col-md-2">
			<label></label>
			<button class="btn btn-primary" name="cari">Cari</button>
		</div>
		</div>
		</form>

<br>
<table class="table table-bordered"background="26.jpg">
	<thead>
		<tr>
			<th>NO</th>
			<th>Kode Jenis Pengiriman</th>
			<th>Nama Jenis Pengiriman</th>
			<th>Nama Jasa Kirim</th>
			<th>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
	<?php $ambil=$koneksi->query("SELECT*FROM jenis_pengiriman join jasa_kirim on jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><?php echo $nomor; ?></td>
			<td><?php echo $pecah['kode_jenis_pengiriman']; ?></td>
			<td><?php echo $pecah['nama_jenis_pengiriman']; ?></td>
			<td><?php echo $pecah['nama_jasa_kirim']; ?></td>
			<td>
				<a href="index2.php?halaman=hapussistempengiriman2&id=<?php echo $pecah['kode_jenis_pengiriman']; ?>" 
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahsistempengiriman2&id=<?php echo $pecah['kode_jenis_pengiriman']; ?>"
				class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahsistempengiriman2" class="btn-info btn">Tambah</a>
</td>