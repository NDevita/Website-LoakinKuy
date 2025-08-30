<h2><center> JASA KIRIM </center></h2>
<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchjasakirim2">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Nama Jasa Kirim" autofocus autocomplete="off">
			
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
			<th><center>Kode Jasa Kirim</th>
			<th><center>Nama Jasa Kirim</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM jasa_kirim"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_jasa_kirim']; ?></td>
			<td><center><?php echo $pecah['nama_jasa_kirim']; ?></td>
			<td><center>
				<a href="index2.php?halaman=hapusjasakirim2&id=<?php echo $pecah['kode_jasa_kirim']; ?>" 
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahjasakirim2&id=<?php echo $pecah['kode_jasa_kirim']; ?>" class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahjasakirim2" class="btn-info btn">Tambah</a>
</td>