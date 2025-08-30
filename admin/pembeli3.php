<h2><center> Pembeli <?php echo $_SESSION["pedagang"]["nama_pedagang"]?></center></h2>
<form class="form-horizontal" role="search" method="post" action="index3.php?halaman=searchpembeli3">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Nama atau Alamat Pembeli" autofocus autocomplete="off">
			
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
			<th><center>Kode Pembeli</th>
			<th><center>Nama Pembeli</th>
			<th><center>Jenis Pembeli</th>
			<th><center>Alamat Pembeli</th>
			<th><center>Kota Pembeli</th>
			<th><center>Telepon Pembeli</th>
		</tr>
	</thead>
	<tbody>
	<?php $id_customer = $_SESSION["pedagang"]["kode_pedagang"];?>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM pembeli join jenis_pembeli on pembeli.kode_jenis_pembeli=jenis_pembeli.kode_jenis_pembeli  join kota on pembeli.kota=kota.kode_kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_pembeli']; ?></td>
			<td><center><?php echo $pecah['nama_pembeli']; ?></td>
			<td><center><?php echo $pecah['keterangan_pembeli']; ?></td>
			<td><center><?php echo $pecah['alamat_pembeli']; ?></td>
			<td><center><?php echo $pecah['nama_kota']; ?></td>
			<td><center><?php echo $pecah['telepon_pembeli']; ?></td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>