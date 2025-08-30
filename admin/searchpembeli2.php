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

$query=mysqli_query($koneksi, "SELECT * FROM pembeli join jenis_pembeli on pembeli.kode_jenis_pembeli=jenis_pembeli.kode_jenis_pembeli join kota on pembeli.kota=kota.kode_kota WHERE nama_kota LIKE '%$keyword%' OR kode_pembeli LIKE '%$keyword%' OR nama_pembeli LIKE '%$keyword%' OR alamat_pembeli LIKE '%$keyword%'")


?>
<h3><center> Pembeli </center></h3>


		<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchpembel2">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Cari disini.." autofocus autocomplete="off">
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
			<th><center>Jenis Pembeli</th>
			<th><center>Kode Pembeli</th>
			<th><center>Nama Pembeli</th>
			<th><center>Alamat Pembeli</th>
			<th><center>Kota Pembeli</th>
			<th><center>Telepon Pembeli</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
	<?php $ambil=$koneksi->query("SELECT*FROM pembeli join jenis_pembeli on pembeli.kode_jenis_pembeli=jenis_pembeli.kode_jenis_pembeli join kota on pembeli.kota=kota.kode_kota"); ?>
		
		<?php $ambil=mysqli_query($koneksi, "SELECT * FROM pembeli join jenis_pembeli on pembeli.kode_jenis_pembeli=jenis_pembeli.kode_jenis_pembeli join kota on pembeli.kota=kota.kode_kota WHERE nama_kota LIKE '%$keyword%' OR kode_pembeli LIKE '%$keyword%' OR nama_pembeli LIKE '%$keyword%' OR  alamat_pembeli LIKE '%$keyword%'");?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
		<td><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['keterangan_pembeli']; ?></td>
			<td><center><?php echo $pecah['kode_pembeli']; ?></td>
			<td><center><?php echo $pecah['nama_pembeli']; ?></td>
			<td><center><?php echo $pecah['alamat_pembeli']; ?></td>
			<td><center><?php echo $pecah['nama_kota']; ?></td>
			<td><center><?php echo $pecah['telepon_pembeli']; ?></td>
			<td><center>
				<a href="index2.php?halaman=hapuspembeli&id=<?php echo $pecah['kode_pembeli']; ?>" onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahpembeli&id=<?php echo $pecah['kode_pembeli']; ?>" class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahpembeli" class="btn-info btn">Tambah</a>
</td>