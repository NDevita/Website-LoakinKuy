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

$query=mysqli_query($koneksi, "SELECT * FROM pengiriman join jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman JOIN kota On pengiriman.kode_kota_asal=kota.kode_kota WHERE kode_pengiriman LIKE '%$keyword%'
 OR nama_jenis_pengiriman LIKE '%$keyword%'OR nama_kota LIKE '%$keyword%' OR nama_kota LIKE '%$keyword%' OR ongkir LIKE '%$keyword%'");


?>
<h3><center> Pengiriman </center></h3><hr>


		<form class="form-horizontal" role="search" method="post" action="index3.php?halaman=searchpengiriman3">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode Jenis atau Nama Kota" autofocus autocomplete="off">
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
			<th><center>Kode Jenis Pengiriman</th>
			<th><center>Nama Kota Asal</th>
			<th><center>Nama Kota Tujuan</th>
			<th><center>Ongkir</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM pengiriman join jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman
		JOIN kota On pengiriman.kode_kota_asal=kota.kode_kota
		"); ?>
		
				<?php $ambil=mysqli_query($koneksi, "SELECT * FROM  pengiriman join jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman JOIN kota On pengiriman.kode_kota_asal=kota.kode_kota WHERE kode_pengiriman LIKE '%$keyword%'
 OR nama_jenis_pengiriman LIKE '%$keyword%'OR nama_kota LIKE '%$keyword%' OR nama_kota LIKE '%$keyword%' OR ongkir LIKE '%$keyword%'");?>

		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_pengiriman']; ?></td>
			<td><center><?php echo $pecah['nama_jenis_pengiriman']; ?></td>
			<td><center><?php echo $pecah['nama_kota']; ?></td>
			<td><center><?php echo $pecah['nama_kota']; ?></td>
			<td><center><?php echo number_format ($pecah['ongkir']); ?></td>
			<td><center>
				<a href="index3.php?halaman=hapuspengiriman3&id=<?php echo $pecah['kode_pengiriman']; ?>" onclick="return confirm('yakin hapus?')"  class="btn-danger btn">hapus</a>
				<a href="index3.php?halaman=ubahpengiriman3&id=<?php echo $pecah['kode_pengiriman']; ?>" class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index3.php?halaman=tambahpengiriman3" class="btn-info btn">Tambah</a>
</td>