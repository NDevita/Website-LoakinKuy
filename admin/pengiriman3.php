<h2><center> PENGIRIMAN </center></h2><br>
<form class="form-horizontal" role="search" method="post" action="index3.php?halaman=searchpengiriman3">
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
			<th><center>Kode Pengiriman</th>
			<th><center>Nama Jenis Pengiriman</th>
			<th><center>Nama Kota Asal</th>
			<th><center>Nama Kota Tujuan</th>
			<th><center>Kategori Barang</th>
			<th><center>Ongkir</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
	<?php $ambil=$koneksi->query("SELECT * FROM pengiriman JOIN kota ON pengiriman.kode_kota_asal=kota.kode_kota 
	JOIN jenis_pengiriman ON pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman join kategori on pengiriman.kode_kategori=kategori.kode_kategori"); ?>
	 <?php $ambill=$koneksi->query("SELECT * FROM pengiriman JOIN kota ON pengiriman.kode_kota_tujuan =kota.kode_kota"); ?>
		<?php while($pecah=$ambil->fetch_assoc()AND $pecah1=$ambill->fetch_assoc() ){ ?>
			<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_pengiriman']; ?></td>
			<td><center><?php echo $pecah['nama_jenis_pengiriman']; ?></td>
			<td><center><?php echo $pecah['nama_kota']; ?></td>
			<td><center><?php echo $pecah1['nama_kota']; ?></td>
			<td><center><?php echo $pecah['nama_kategori']; ?></td>
			<td><center><?php echo number_format ($pecah['Tarif_Pengiriman']); ?></td>
			<td><center>
				<a href="index3.php?halaman=hapuspengiriman3&id=<?php echo $pecah['kode_pengiriman']; ?>" onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index3.php?halaman=ubahpengiriman3&id=<?php echo $pecah['kode_pengiriman']; ?>" class="btn-warning btn">ubah</a>
			</td>

		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index3.php?halaman=tambahpengiriman3" class="btn-info btn">Tambah</a>
</td>