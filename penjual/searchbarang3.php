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

$query=mysqli_query($koneksi, "SELECT*FROM barang 
		JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang
		join kelompok_barang On barang.kode_kelompok=kelompok_barang.kode_kelompok WHERE kode_barang LIKE '%$keyword%'
 OR nama_barang LIKE '%$keyword%' OR harga_barang LIKE '%$keyword%' OR stok LIKE '%$keyword%'
  OR nama_pedagang LIKE '%$keyword%' OR nama_kelompok LIKE '%$keyword%'")


?>
<h3><center>Barang</center></h3>
<hr class="sidebar-divider">

		<form class="form-horizontal" role="search" method="post" action="index3.php?halaman=searchbarang3">
		<div class="col-md-3">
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
			<th><center>Kode</th>
			<th><center>Nama Barang</th>
			<th><center>Foto</th>
			<th><center>Harga</th>
			<th><center>Stok</th>
			<th><center>Nama Pedagang</th>
			<th><center>Nama Kelompok</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM barang JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang
		join kelompok_barang On barang.kode_kelompok=kelompok_barang.kode_kelompok"); 
	?>
		
<?php $ambil=mysqli_query($koneksi, "SELECT*FROM barang 
		JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang
		join kelompok_barang On barang.kode_kelompok=kelompok_barang.kode_kelompok WHERE kode_barang LIKE '%$keyword%'
 OR nama_barang LIKE '%$keyword%' OR harga_barang LIKE '%$keyword%' OR stok LIKE '%$keyword%'
  OR nama_pedagang LIKE '%$keyword%' OR nama_kelompok LIKE '%$keyword%'");?>
<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_barang']; ?></td>
			<td><center><?php echo $pecah['nama_barang']; ?></td>
			<td><center>
				<img src="../foto_barang/<?php echo $pecah['foto_barang']; ?>" width="100"></td>
			<td><center><?php echo $pecah['harga_barang']; ?></td>
			<td><center><?php echo $pecah['stok']; ?></td>
			<td><center><?php echo $pecah['nama_pedagang']; ?></td>
			<td><center><?php echo $pecah['nama_kelompok']; ?></td>
			<td><center>
				<a href="index3.php?halaman=hapusbarang3&id=<?php echo $pecah['kode_barang']; ?>" onclick="return confirm('yakin hapus?')"
				class="btn-danger btn">hapus</a>
				<a href="index3.php?halaman=ubahbarang3&id=<?php echo $pecah['kode_barang']; ?>"
				class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index3.php?halaman=tambahbarang3" class="btn-info btn">Tambah</a>
</td>