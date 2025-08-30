<h2><center> JENIS PEMBELI </center></h2><br>
<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchjenispembeli2">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Keterangan Pembeli" autofocus autocomplete="off">
			
			</div>
		</div>
		<div class="col-md-2">
			<label></label>
			<button class="btn btn-primary" name="cari">Cari</button>
		</div>
		</form>
 <br>

<table class="table table-bordered border-light text-white">
	<thead>
		<tr>
			<th><center>NO</th>
			<th><center>Kode Jenis Pembeli</th>
			<th><center>Keterangan Pembeli</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM jenis_pembeli"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_jenis_pembeli']; ?></td>
			<td><center><?php echo $pecah['keterangan_pembeli']; ?></td>
			<td><center>
				<a href="index2.php?halaman=hapusjenispembeli2&id=<?php echo $pecah['kode_jenis_pembeli']; ?>" onclick="return confirm('yakin hapus?')"
				class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahjenispembeli2&id=<?php echo $pecah['kode_jenis_pembeli']; ?>"
				class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahjenispembeli2" class="btn-info btn">Tambah</a>
</td>