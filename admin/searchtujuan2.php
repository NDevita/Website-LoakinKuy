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

$query=mysqli_query($koneksi, "SELECT * FROM kota_tujuan WHERE kode_kota_tujuan LIKE '%$keyword%' OR nama_kota_tujuan LIKE '%$keyword%'")


?>
<h2><center> KOTA TUJUAN </center></h2><br>
		<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchtujuan2">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Nama Kota" autofocus autocomplete="off">
			</div>
		</div>
		<div class="col-md-2">
			<label></label>
			<button class="btn btn-primary" name="cari">Cari</button>
		</div>
		</form>


		<br>
<table class="table table-bordered"background="33.jpg">
	<thead>
		<tr>
			<th>NO</th>
			<th>Kode Kota Tujuan</th>
			<th>Nama Kota Tujuan</th>
			<th>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM  kota_tujuan WHERE kode_kota_tujuan LIKE '%$keyword%' OR nama_kota_tujuan LIKE '%$keyword%'"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><?php echo $nomor; ?></td>
			<td><?php echo $pecah['kode_kota_tujuan']; ?></td>
			<td><?php echo $pecah['nama_kota_tujuan']; ?></td>
			<td>
				<a href="index2.php?halaman=hapustujuan2&id=<?php echo $pecah['kode_kota_tujuan']; ?>" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahtujuan2&id=<?php echo $pecah['kode_kota_tujuan']; ?>" class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahtujuan2" class="btn-info btn">Tambah</a>
</td>

