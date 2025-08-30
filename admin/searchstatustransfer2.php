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

$query=mysqli_query($koneksi, "SELECT * FROM status_transfer_penjual WHERE kode_status_transfer LIKE '%$keyword%'
 OR ket_status_transfer LIKE '%$keyword%'")


?>
<h2><center> STATUS TRANSFER PEDAGANG </center></h2>


		<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchstatustransfer2">
		<div class="col-md-3">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Keterangan Status Treansfer" autofocus autocomplete="off">
			</div>
		</div>
		<div class="col-md-2">
			<label></label>
			<button class="btn btn-primary" name="cari">Cari</button>
		</div>
		</form>
<br>
<table class="table table-bordered"background="31.jpg">
	<thead>
		<tr>
        <th>NO</th>
			<th>Kode Status Transfer</th>
			<th>Keterangan Status tansfer</th>
			<th>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=mysqli_query($koneksi, "SELECT * FROM status_transfer_penjual WHERE kode_status_transfer LIKE '%$keyword%' OR ket_status_transfer LIKE '%$keyword%'");?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
        <td><?php echo $nomor; ?></td>
			<td><?php echo $pecah['kode_status_transfer']; ?></td>
			<td><?php echo $pecah['ket_status_transfer']; ?></td>
			<td>
				<a href="index2.php?halaman=hapusstatustransfer2&id=<?php echo $pecah['kode_status_transfer']; ?>"
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahstatustransfer2&id=<?php echo $pecah['kode_status_transfer']; ?>"
				class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahstatustransfer2" class="btn-info btn">Tambah</a>
</td>