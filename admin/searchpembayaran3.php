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

$query=mysqli_query($koneksi, "SELECT * FROM jasa_pembayaran WHERE kode_jasa_pembayaran LIKE '%$keyword%'
 OR nama_jasa_pembayaran LIKE '%$keyword%'")


?>
<h3> Jasa Pembayaran</h3>


		<form class="form-horizontal" role="search" method="post" action="index3.php?halaman=searchpembayaran3">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Kode atau Nama Pembayaran" autofocus autocomplete="off">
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
		<th><center>No</th>
        <th><center>Kode Jasa Pembayaran</th>
        <th><center>Kode Jenis Pembayaran</th>
        <th><center>Nama Jasa Pembayaran</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		<?php $ambil=mysqli_query($koneksi, "SELECT * FROM jasa_pembayaran WHERE kode_jasa_pembayaran LIKE '%$keyword%' OR nama_jasa_pembayaran LIKE '%$keyword%'");?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
		<td><?php echo $nomor; ?></td>
			<td><center><?php echo $db['kode_jasa_pembayaran'];?></td>
            <td><center><?php echo $db['kode_jenis_pembayaran'];?></td>
            <td><center><?php echo $db['nama_jasa_pembayaran'];?></td>
			<td><center>
				<a href="index3.php?halaman=hapuspembayaran3&id=<?php echo $pecah['kode_pembayaran'];?>"
				onclick="return confirm('yakin hapus?')" class="btn-danger btn">hapus</a>
				<a href="index3.php?halaman=ubahpembayaran3&id=<?php echo $pecah['kode_pembayaran'];?>"
				class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index3.php?halaman=tambahpembayaran3" class="btn-info btn">Tambah</a>
</td>