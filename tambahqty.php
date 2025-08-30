<?php
session_start();

$koneksi=new mysqli("localhost","root","","loakin_kuy");

if(empty($_SESSION["keranjang"]) OR !isset($_SESSION["keranjang"]))
{
	echo "<script>alert('Belum ada barang yang Anda masukkan, silahkan diisi terlebih dahulu!');</script>";
	echo "<script>location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Keranjang Belanja</title>
	<link rel="stylesheet" href="admin/css/bootstrap.css">
</head>
<body>
<body background="6.jpg">
<nav class="navbar navbar-default">
	<div class="container">
	<ul class="nav navbar-nav">
		<li><a href="index.php">Home</a></li>
		<li><a href="keranjang.php">Keranjang</a></li>
		
		<?php if(isset($_SESSION["pembeli"])): ?>
<li><a href="riwayat.php">Riwayat Belanja</a></li>
				<li><a href="logout.php">Logout</a></li>
				<?php else: ?>
		<li><a href="register.php">Register</a></li>
		<li><a href="login.php">Login</a></li>
		<?php endif ?>
		<li><a href="checkout.php">Checkout</a></li>
	</ul>
	<form action="pencarian.php" method="get" class="navbar-form navbar-right">
		<input type="text" class="form-control" name="keyword">
		<button class="btn btn-primary">Search</button>
	</form>
	</div>
</nav>

<section class="konten">
	<div class="container">
		<h1>Keranjang Belanja</h1>
		<hr>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th>NO</th>
					<th>Nama Barang</th>
					<th>Harga</th>
					<th>QTY</th>
					<th>Total Harga</th>
					<th>Edit</th>
				</tr>
			</thead>
			<tbody>
				<?php $nomor=1; ?>
				<?php foreach ($_SESSION["keranjang"] as $ID_Barang=>$qty): ?>
				<?php
				$ambil=$koneksi->query("SELECT*FROM barang WHERE kode_barang='$ID_Barang'");
				$pecah=$ambil->fetch_assoc();
				$Total_Harga=$pecah["harga_barang"]*$qty;
				?>
				<tr>
					<td><?php echo $nomor; ?></td>
					<td><?php echo $pecah['nama_barang']; ?></td>
					<td>Rp<?php echo number_format($pecah['harga_barang']); ?></td>
					<td>
							<input type="number" min="1" max='<?php echo $pecah["stok"] ?>' class="form-control" name="qty" value="<?php echo $qty ; ?>">
					</td>
					<td>Rp<?php echo number_format($Total_Harga); ?></td>
					<td>
						<a href="hapuskeranjang.php?id=<?php echo $ID_Barang ?>" class="btn btn-danger btn-xs">hapus</a>
					</td>
					<td><?php echo number_format(($qty)+1); ?> <a href="tambahqty.php?id=<?php echo $ID_Barang ?>" class="btn btn-warning btn-xs">+</a>
					<a href="kurangqty.php?id=<?php echo $ID_Barang ?>" class="btn btn-warning btn-xs">-</a></td>
				</tr>
				<?php $nomor++; ?>
				<?php endforeach ?>
		</table>
		<a href="index.php" class="btn btn-info" >Lanjut Belanja</a>
		<a href="checkout.php" class="btn btn-success">Checkout</a>
	</div>
</section>
</body>
</html>