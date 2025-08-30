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

$query=mysqli_query($koneksi, "SELECT * FROM jenis_pembeli WHERE kode_jenis_pembeli LIKE '%$keyword%' OR keterangan_pembeli LIKE '%$keyword%'")


?>
<h2><center> JENIS PEMBELI </center></h2>
<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchjenispembeli2">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Keterangan Pembeli" autofocus autocomplete="off">
			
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
			<th><center>Kode Jenis Pembeli</th>
			<th><center>Keterangan Pembeli</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=$koneksi->query("SELECT*FROM jenis_pembeli WHERE kode_jenis_pembeli LIKE '%$keyword%' OR keterangan_pembeli LIKE '%$keyword%'"); ?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_jenis_pembeli']; ?></td>
			<td><center><?php echo $pecah['keterangan_pembeli']; ?></td>
			<td><center>
				<a href="index.php?halaman=hapusjenispembeli&id=<?php echo $pecah['kode_jenis_pembeli']; ?>"
				onclick="return confirm('yakin hapus?')"  class="btn-danger btn">hapus</a>
				<a href="index.php?halaman=ubahjenispembeli&id=<?php echo $pecah['kode_jenis_pembeli']; ?>"
				class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahjenispembeli2" class="btn-info btn">Tambah</a>
</td>
