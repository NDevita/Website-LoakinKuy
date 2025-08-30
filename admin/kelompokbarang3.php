<h2><center> KELOMPOK BARANG </center></h2>
<form class="form-horizontal" role="search" method="post" action="index3.php?halaman=carikelompok3">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Cari disini..." autofocus autocomplete="off">
			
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
			<th><center>Kode Kelompok</th>
			<th><center>Nama Kelompok</th>
			<th><center>Nama Jenis</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; 
	?>
		<?php $ambil=$koneksi->query("SELECT*FROM kelompok_barang join jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_kelompok']; ?></td>
			<td><center><?php echo $pecah['nama_kelompok']; ?></td>
			<td><center><?php echo $pecah['nama_jenis']; ?></td>
			<td><center>
				<a href="index3.php?halaman=hapuskelompok3&id=<?php echo $pecah['kode_kelompok']; ?>"
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index3.php?halaman=ubahkelompok3&id=<?php echo $pecah['kode_kelompok']; ?>"
				class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index3.php?halaman=tambahkelompok3" class="btn-info btn">Tambah</a>
</td>