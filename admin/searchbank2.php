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

$query=mysqli_query($koneksi, "SELECT * FROM bank WHERE nama_bank LIKE '%$keyword%'
 OR kode_bank LIKE '%$keyword%'")


?>
<h3><center> BANK</center></h3>
<br>

		<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchbank2">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Nama Bank" autofocus autocomplete="off">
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
			<th><center>Kode Bank</th>
			<th><center>Nama BANK</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=mysqli_query($koneksi, "SELECT * FROM bank WHERE nama_bank LIKE '%$keyword%' OR kode_bank LIKE '%$keyword%'");?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_bank']; ?></td>
			<td><center><?php echo $pecah['nama_bank']; ?></td>
			<td><center>
				<a href="index2.php?halaman=hapusbank2&id=<?php echo $pecah['kode_bank']; ?>" 
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahbank2&id=<?php echo $pecah['kode_bank']; ?>" class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahbank2" class="btn-info btn">Tambah</a>
</td>