<h2><center> DISKON </center></h2>
<form class="form-horizontal" role="search" method="post" action="index3.php?halaman=searchdiskon3">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode, Jenis atau Jumlah Diskon" autofocus autocomplete="off">
			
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
			<th><center>No</th>
			<th><center>Kode Diskon</th>
			<th><center>Jenis Diskon</th>
            <th><center> Diskon</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM diskon"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_diskon']; ?></td>
			<td><center><?php echo $pecah['jenis_diskon']; ?></td>
            <td><center><?php echo $pecah['harga_diskon']; ?></td>
			<td><center>
				<a href="index3.php?halaman=hapusdiskon3&id=<?php echo $pecah['kode_diskon']; ?>" 
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index3.php?halaman=ubahdiskon3&id=<?php echo $pecah['kode_diskon']; ?>" class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index3.php?halaman=tambahdiskon3" class="btn-info btn">Tambah</a>
</td>