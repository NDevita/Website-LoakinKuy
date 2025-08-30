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

$query=mysqli_query($koneksi, "SELECT * FROM jasa_pembayaran join jenis_pembayaran on jasa_pembayaran.kode_jenis_pembayaran=jenis_pembayaran.kode_jenis_pembayaran WHERE kode_jasa_pembayaran LIKE '%$keyword%'
 OR nama_jasa_pembayaran LIKE '%$keyword%'  OR nama_jenis_pembayaran LIKE '%$keyword%'")

?>
<h3><center> Jasa Pembayaran </center></h3>
<br>

		<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchpembayaran2">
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
        <th><center>Nama Jenis Pembayaran</th>
        <th><center>Nama Jasa Pembayaran</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
	<?php $ambil=$koneksi->query("SELECT*FROM jasa_pembayaran JOIN jenis_pembayaran ON jasa_pembayaran.kode_jenis_pembayaran=jenis_pembayaran.kode_jenis_pembayaran"); ?>
		<?php $ambil=mysqli_query($koneksi, "SELECT * FROM jasa_pembayaran JOIN jenis_pembayaran ON jasa_pembayaran.kode_jenis_pembayaran=jenis_pembayaran.kode_jenis_pembayaran WHERE kode_jasa_pembayaran LIKE '%$keyword%' OR nama_jasa_pembayaran LIKE '%$keyword%'  OR nama_jenis_pembayaran LIKE '%$keyword%'");?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
		<td><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_jasa_pembayaran'];?></td>
            <td><center><?php echo $pecah['nama_jenis_pembayaran'];?></td>
            <td><center><?php echo $pecah['nama_jasa_pembayaran'];?></td>
			<td><center>
			<a href="index2.php?halaman=hapuspembayaran2&id=<?php echo $pecah['kode_jasa_pembayaran']; ?>" onclick="return confirm('yakin hapus?')"  class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahpembayaran2&id=<?php echo $pecah['kode_jasa_pembayaran']; ?>" class="btn-warning btn">ubah</a>
			</td>

		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahpembayaran2" class="btn-info btn">Tambah</a>
</td>