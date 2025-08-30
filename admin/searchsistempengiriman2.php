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

$query=mysqli_query($koneksi, "SELECT*FROM jenis_pengiriman 
		JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim WHERE nama_jenis_pengiriman LIKE '%$keyword%'
 OR nama_jasa_kirim LIKE '%$keyword%'")



?>
<h2><center> JENIS PENGIRIMAN </center></h2><br>


		<form class="form-horizontal" role="search" method="post" action="index2.php?halaman=searchsistempengiriman2">
		<div class="">
		<div class="form-group">
				<input type="text" class="form-control" name="keyword" placeholder="Masukkan Nama Sistem Pengiriman atau Nama Jasa Kirim" autofocus autocomplete="off">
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
			<th><center>Kode Jenis Pengiriman</th>
			<th><center>Nama Jenis Pengiriman</th>
			<th><center>Nama Jasa Kirim</th>
			<th><center>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
		
	<?php $nomor=1; ?>
	<?php $ambil=$koneksi->query("SELECT*FROM jenis_pengiriman join jasa_kirim on jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim"); ?>
	<?php $ambil=mysqli_query($koneksi, "SELECT*FROM jenis_pengiriman JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim WHERE nama_jenis_pengiriman LIKE '%$keyword%'
 OR nama_jasa_kirim LIKE '%$keyword%'")?>
		<?php while($pecah=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><center><?php echo $nomor; ?></td>
			<td><center><?php echo $pecah['kode_jenis_pengiriman']; ?></td>
			<td><center><?php echo $pecah['nama_jenis_pengiriman']; ?></td>
			<td><center><?php echo $pecah['nama_jasa_kirim']; ?></td>
			<td><center>
				<a href="index2.php?halaman=hapussistempengiriman2&id=<?php echo $pecah['kode_jenis_pengiriman']; ?>" 
				onclick="return confirm('yakin hapus?')"  class="btn-danger btn">hapus</a>
				<a href="index2.php?halaman=ubahsistempengiriman2&id=<?php echo $pecah['kode_jenis_pengiriman']; ?>"
				class="btn-warning btn">ubah</a>
			</td>
		</tr>
		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
</table>
<td>
	<a href="index2.php?halaman=tambahsistempengiriman2" class="btn-info btn">Tambah</a>
</td>