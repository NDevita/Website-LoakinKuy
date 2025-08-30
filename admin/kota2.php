<h2><center> KOTA </center></h2><br>
<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchkota2">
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
<table class="table table-bordered border-light text-white">
	<thead>
		<tr>
			<th><center>NO</th>
			<th><center>Kode Asal</th>
			<th><center>Nama Kota</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_kota']; ?></td>
			<td><center><?php echo $pecah['nama_kota']; ?></td>
			<td><center>
				<a href="index2.php?halaman=hapuskota2&id=<?php echo $pecah['kode_kota']; ?>" onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahkota2&id=<?php echo $pecah['kode_kota']; ?>" class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahkota2" class="btn-info btn">Tambah</a>
</td>