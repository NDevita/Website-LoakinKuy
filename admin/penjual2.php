<h2><center> PEDAGANG </center> </h2><br>
<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchpenjual2">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Nama atau Nomor Penjual" autofocus autocomplete="off">
			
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
			<th><center>Kode Pedagang</th>
			<th><center>Nama Pedagang</th>
			<th><center>Telepon Pedagang</th>
			<th><center>Kota Pedagang</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM pedagang join kota on pedagang.kota=kota.kode_kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_pedagang']; ?></td>
			<td><center><?php echo $pecah['nama_pedagang']; ?></td>
			<td><center><?php echo $pecah['telepon_pedagang']; ?></td>
			<td><center><?php echo $pecah['nama_kota']; ?></td>
			<td><center>
				<a href="index2.php?halaman=hapuspenjual2&id=<?php echo $pecah['kode_pedagang']; ?>" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahpenjual2&id=<?php echo $pecah['kode_pedagang']; ?>" class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahpenjual2" class="btn-info btn">Tambah</a>
</td>