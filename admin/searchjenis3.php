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

$query=mysqli_query($koneksi, "SELECT * FROM jenis_barang WHERE nama_jenis LIKE '%$keyword%'
 OR kode_jenis LIKE '%$keyword%'")


?>
<h3><center> Jenis Barang </center></h3>


		<form class="form-horizontal" role="search" method="post" action="index3.php?halaman=searchjenis3">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode Jenis atau Nama Jenis" autofocus autocomplete="off">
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
			<th><center>Kode Jenis</th>
			<th><center>Nama Jenis</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=mysqli_query($koneksi, "SELECT * FROM jenis_barang WHERE nama_jenis LIKE '%$keyword%' OR kode_jenis LIKE '%$keyword%'");?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_jenis']; ?></td>
			<td><center><?php echo $pecah['nama_jenis']; ?></td>
			<td><center>
				<a href="index3.php?halaman=hapusjenisbarang3&id=<?php echo $pecah['kode_jenis']; ?>"
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index3.php?halaman=ubahjenisbarang3&id=<?php echo $pecah['kode_jenis']; ?>"
				class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index3.php?halaman=tambahjenisbarang3" class="btn-info btn">Tambah</a>
</td>