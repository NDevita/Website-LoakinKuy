<?php

if(isset($_POST['cari']))
{
	$_SESSION['session_pencarian'] = $_POST["keyword"];
	$keyword=$_SESSION['session_pencarian'];
}
else
{
	$keyword=$_SESSION['session_pencarian'];
}

$query=mysqli_query($koneksi, "SELECT * FROM  pengiriman join jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman JOIN kota On pengiriman.kode_kota_asal=kota.kode_kota WHERE kode_pengiriman LIKE '%$keyword%'
 OR nama_jenis_pengiriman LIKE '%$keyword%'OR nama_kota LIKE '%$keyword%' OR nama_kota LIKE '%$keyword%' OR Tarif_Pengiriman LIKE '%$keyword%'");


?><h2><center> PENGIRIMAN </center></h2><br>


		<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchpengiriman2">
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

<table class="table table-bordered border-light text-white">
	<thead>
		<tr>
			<th><center>NO</th>
			<th><center>Kode Pengiriman</th>
			<th><center>Nama Sistem Pengiriman</th>
			<th><center>Nama Kota Asal</th>
			<th><center>Nama Kota Tujuan</th>
			<th><center>Ongkir</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM pengiriman join jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman
		JOIN kota On pengiriman.kode_kota_asal=kota.kode_kota"); ?>
		<?php $ambill=$koneksi->query("SELECT * FROM pengiriman JOIN kota ON pengiriman.kode_kota_tujuan =kota.kode_kota"); ?>
				<?php $ambil=mysqli_query($koneksi, "SELECT * FROM  pengiriman join jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman JOIN kota On pengiriman.kode_kota_asal=kota.kode_kota WHERE kode_pengiriman LIKE '%$keyword%'
 OR nama_jenis_pengiriman LIKE '%$keyword%'OR nama_kota LIKE '%$keyword%' OR nama_kota LIKE '%$keyword%' OR Tarif_Pengiriman LIKE '%$keyword%'");?>
		<?php while($pecah=$ambil->fetch_assoc() and $pecah1=$ambill->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_pengiriman']; ?></td>
			<td><center><?php echo $pecah['nama_jenis_pengiriman']; ?></td>
			<td><center><?php echo $pecah['nama_kota']; ?></td>
			<td><center><?php echo $pecah1['nama_kota']; ?></td>
			<td><center><?php echo number_format ($pecah['Tarif_Pengiriman']); ?></td>
			<td><center>
				<a href="index2.php?halaman=hapuspengiriman2&id=<?php echo $pecah['kode_pengiriman']; ?>" onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahpengiriman2&id=<?php echo $pecah['kode_pengiriman']; ?>" class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahpengiriman2" class="btn-info btn">Tambah</a>
</td>