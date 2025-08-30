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

$query=mysqli_query($koneksi, "SELECT * FROM kelompok_barang join jenis_barang on kelompok_barang.kode_jenis=jenis_barang.kode_jenis WHERE nama_kelompok LIKE '%$keyword%'
 OR kode_kelompok LIKE '%$keyword%' OR nama_jenis LIKE '%$keyword%'")
?>
<h3><center>KELOMPOK BARANG </center></h3>


		<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=carikelompok2">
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

<table class="table table-bordered"background="22.jpg">
	<thead>
		<tr>
			<th>NO</th>
			<th>Kode Kelompok</th>
			<th>Nama Kelompok</th>
			<th>Nama Jenis</th>
			<th>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<tr>
			<?php $ambil=$koneksi->query("SELECT*FROM kelompok_barang JOIN jenis_barang ON kelompok_barang.kode_jenis=jenis_barang.kode_jenis"); 
	?>
		<?php $ambil=mysqli_query($koneksi,"SELECT * FROM kelompok_barang JOIN jenis_barang ON kelompok_barang.kode_jenis=jenis_barang.kode_jenis WHERE nama_kelompok LIKE '%$keyword%'
 OR kode_kelompok LIKE '%$keyword%' OR nama_jenis LIKE '%$keyword%'");?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><?php echo $nomor; ?></td>
			<td><?php echo $pecah['kode_kelompok']; ?></td>
			<td><?php echo $pecah['nama_kelompok']; ?></td>
			<td><?php echo $pecah['nama_jenis']; ?></td>
			<td>
				<a href="index2.php?halaman=hapuskelompok2&id=<?php echo $pecah['kode_kelompok']; ?>"
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahkelompok2&id=<?php echo $pecah['kode_kelompok']; ?>"
				class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahkelompok2" class="btn-info btn">Tambah</a>
</td>