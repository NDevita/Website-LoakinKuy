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

$query=mysqli_query($koneksi, "SELECT * FROM status_bayar WHERE kode_SB LIKE '%$keyword%'
 OR keterangan_SB LIKE '%$keyword%'")


?>
<h3><center> Status Pembayaran </center></h3>


		<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchstatuspembayaran2">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode Jenis atau Keterangan Status Pembayaran" autofocus autocomplete="off">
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
			<th><center>Kode Status Pembayaran</th>
			<th><center>Keterangan Status Pembayaran</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=mysqli_query($koneksi, "SELECT * FROM status_bayar WHERE kode_SB LIKE '%$keyword%' OR keterangan_SB LIKE '%$keyword%'");?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
			<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_SB']; ?></td>
			<td><center><?php echo $pecah['keterangan_SB']; ?></td>
			<td><center>
				<a href="index2.php?halaman=hapusstatuspembayaran2&id=<?php echo $pecah['kode_SB']; ?>"
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahstatuspembayaran2&id=<?php echo $pecah['kode_SB']; ?>"
				class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahstatuspembayaran2" class="btn-info btn">Tambah</a>
</td>