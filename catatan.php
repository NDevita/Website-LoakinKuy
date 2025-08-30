difaktur 
<?php if (empty($detail["info"])): ?>
			<div class="row">
				<div class="col-md-12">
					<div class="alert alert-info">
						<p>Silahkan melakukan pembayaran <strong>Rp. <?php echo number_format($detaill["ongkir"] + $totalbelanja); ?></strong> ke</p>
						<strong><?php echo $detailll['nama_jasa_pembayaran']; ?> : <?php echo $detailll['no_rek_pembayaran']; ?>   AN.Nur Devita Azzahra</strong></p>
					</div>
				</div>
			</div>
<?php elseif (isset($detail["info"])): ?>
			<div class="row">
				<div class="col-md-7">
					<div class="alert alert-info">
						<?php echo $detail['info']; ?>
					</div>
				</div>
			</div>
<?php endif ?>
search nota
elseif(!empty(($_POST["status_pembayaran"]) AND ($_POST["status_order"]))):
				$stts="(keterangan_SB='$_POST[status_pembayaran]' AND ket_status_order='$_POST[status_order]' AND tanggalF BETWEEN '$tgl_mulai' AND '$tgl_selesai')";
			

RIWAYAR BELANJA
<?php
session_start ();
include 'koneksi.php';

if(empty($_SESSION["pembeli"]) OR !isset($_SESSION["pembeli"]))
{
		echo "<script>alert(' silahkan login dahulu ^-^');</script>";
		echo "<script>location='login.php';</script>";
		exit();
}
?>
<!DOCTYPE html>
<html>
	<head>
    <title>LOAKIN KUY - RIWAYAT BELANJA</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Amatic+SC:400,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>

<body>

 <div class="slider-item" style="background-image: url(images/);">
  <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="index.php">Loakin Kuy</a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item active"><a href="index1.php" class="nav-link">Home</a></li>
			  <li class="nav-item active"><a href="keranjang.php" class="nav-link">Keranjang</a></li>
			  <?php if(isset($_SESSION["pembeli"])):?>
			  <li class="nav-item active"><a href="logout.php" class="nav-link">Log Out</a></li>
			  <li class="nav-item active"><a href="Pembayarann.php" class="nav-link">Pembayaran</a></li>
			  <li class="nav-item active"><a href="riwayat.php" class="nav-link">Riwayat Belanja</a></li>
			<?php else: ?>
			<li class="nav-item active"><a href="login.php" class="nav-link">Login</a></li>
			<li class="nav-item active"><a href="register.php" class="nav-link">Daftar</a></li>
			<?php endif ?>
	          <li class="nav-item cta cta-colored"><a href="checkoutt.php" class="nav-link"><span class="icon-shopping_cart"></span></a></li>
	        </ul>
			<form action="pencarian.php" method="get" class="navbar-form navbar-right">
		<input type="text" class="form-control" name="keyword">
		<button class="btn btn-primary">Search</button>
	</form>
	      </div>
	    </div>
	  </nav>
    <!-- END nav -->
	<hr class="sidebar-divider">
		
<h4 class="text-center mb-4">Riwayat Belanja <?php echo $_SESSION["pembeli"]["nama_pembeli"]?></h4>
<div class="col-md-12">
 	<div class="col-md-12">
	<div class="table-wrap">
			</div>
		</div>

		<table class="table">
				<tr>
					<th><center>No</th>
					<th><center>Kode Faktur</th>
					<th><center>Tanggal</th>
					<th><center>Status Pembayaran</th>
					<th><center>Metode Pembayaran</th>
					<th><center>Jenis Pembayaran</th>
					<th><center>Status Order</th>
					<th><center>Status Kirim</th>
					<th><center>Total</th>
					<th><center>Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php $nomor=1;?>
				<?php
					//mendapatkan id pelanggan yg login dari session
					$id_customer = $_SESSION["pembeli"]["kode_pembeli"];
					$ambil = $koneksi->query("SELECT * FROM faktur JOIN jasa_pembayaran ON faktur.kode_jasa_pembayaran = jasa_pembayaran.kode_jasa_pembayaran
											JOIN jenis_pembayaran ON jasa_pembayaran.kode_jenis_pembayaran=jenis_pembayaran.kode_jenis_pembayaran
											JOIN status_bayar ON faktur.kode_SB = status_bayar.kode_SB join faktur_rinci on faktur_rinci.kode_faktur=faktur.kode_faktur 
											JOIN status_kirim ON faktur_rinci.kode_SK = status_kirim.kode_SK 
											JOIN status_order ON faktur_rinci.kode_status_order = status_order.kode_status_order WHERE kode_pembeli='$id_customer'");
					
					while ($pecah = $ambil->fetch_assoc()) {
				?>
				
				<tr>
					<td><?php echo $nomor;?></td>
					<td><?php echo $pecah["kode_faktur_rinci"]; ?></td>
					<td><?php echo date("d F Y",strtotime($pecah["tanggal"])); ?></td>

					<td>
						<?php echo $pecah["keterangan_SB"]; ?>
					</td>
					<td><?php echo $pecah['nama_jenis_pembayaran'] ?></td>
					<td><?php echo $pecah['nama_jasa_pembayaran'] ?></td>
					<td><?php echo $pecah["ket_status_order"]; ?></td>
					<td><?php echo $pecah["ket_SK"]; ?></td>
					<td>Rp. <?php echo number_format($pecah['total_bayarF']); ?> </td>
					<td>
						<a href="faktur.php?id=<?php echo $pecah["kode_faktur"]; ?>" class="btn btn-info">Faktur</a>

						<?php if ($pecah['keterangan_SB']=="Belum Bayar"): ?>
						<a href="pembayaran.php?id=<?php echo $pecah["kode_faktur_rinci"]; ?>" class="btn btn-success">Input Pembayaran</a>

						<?php elseif($pecah['keterangan_SB']=="Sudah Bayar" AND $pecah['ket_status_order']=="Dalam Perjalanan" AND $pecah['ket_SK']=="Sudah Dikirim"): ?>
						<a href="terima.php?id=<?php echo $pecah["kode_faktur"]; ?> && kode_faktur_rinci=<?php echo $pecah["kode_faktur_rinci"]; ?>" class="btn btn-primary">Konfirmasi</a>
						
						<?php elseif(($pecah['keterangan_SB']=="Sudah Bayar" OR $pecah['keterangan_SB']=="Sedang Diverifikasi" ) AND $pecah['kode_status_order']=="05"): ?>
						<a href="lihatpembayaran.php?id=<?php echo $pecah["kode_faktur_rinci"]; ?>" class="btn btn-primary">Lihat Pembayaran</a>
						
					
						<?php elseif($pecah['keterangan_SB']=="Sudah Bayar" OR $pecah['keterangan_SB']=="Sedang Diverifikasi" ): ?>
						<a></a>


						<?php else: ?>
						<a href="lihatpembayaran.php?id=<?php echo $pecah["kode_faktur_rinci"]; ?>" class="btn btn-warning">Lihat Pembayaran</a>	
						<?php endif ?>

					</td>
				</tr>
				<?php $nomor++; ?>
				<?php } ?>
			</tbody>
		</table>

	</div>
</section>
	</body>
</html>
$ambil = $koneksi->query("SELECT pembeli, COUNT(faktur.kode_faktur) FROM pembeli,faktur,jenis_pembayaran,jasa_pembayaran,status_bayar WHERE faktur.kode_pembeli=pembeli.kode_pembeli AND faktur.kode_jasa_pembayaran = jasa_pembayaran.kode_jasa_pembayaran 
					AND jasa_pembayaran.kode_jenis_pembayaran=jenis_pembayaran.kode_jenis_pembayaran AND faktur.kode_SB = status_bayar.kode_SB AND  faktur_rinci.kode_faktur=faktur.kode_faktur  GROUP BY faktur.kode_pembeli");
					
					<?php
session_start();
if(!isset($_SESSION["pembeli"]))
{
	echo "<script>alert('Silahkan login');</script>";
	echo "<script>location='login.php';</script>";
}

if(empty($_SESSION["keranjang"]) OR !isset($_SESSION["keranjang"]))
{
		echo "<script>alert('Keranjang belum diisi, silahkan belanja dahulu ^-^');</script>";
		echo "<script>location='index1.php';</script>";
}
include('koneksi.php');
?>
<!doctype html>
<html lang="en">
 <head>
    <title>LOAKIN KUY - CHECKOUT</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Amatic+SC:400,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>
<body>
<div class="slider-item" style="background-image: url(images/);">
  <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="index.php">Loakin Kuy</a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item active"><a href="index1.php" class="nav-link">Home</a></li>
			  <li class="nav-item active"><a href="keranjang.php" class="nav-link">Keranjang</a></li>
			  <?php if(isset($_SESSION["pembeli"])):?>
			  <li class="nav-item active"><a href="logout.php" class="nav-link">Log Out</a></li>
			  <li class="nav-item active"><a href="riwayat.php" class="nav-link">Riwayat Belanja</a></li>
			<?php else: ?>
			<li class="nav-item active"><a href="login.php" class="nav-link">Login</a></li>
			<li class="nav-item active"><a href="register.php" class="nav-link">Daftar</a></li>
			<?php endif ?>
	          <li class="nav-item cta cta-colored"><a href="checkoutt.php" class="nav-link"><span class="icon-shopping_cart"></span></a></li>
	        </ul>
	      </div>
	    </div>
	  </nav>
    <!-- END nav -->
<!--table Keranjang -->
<section class="konten">
<br/>
	<h4 class="text-center mb-4"> CHECKOUT</h4>
<div class="col-md-12">
 	<div class="col-md-12">
	<div class="table-wrap">


			<?php $penjual=[]; $noo=0;?>
			<?php foreach ($_SESSION['keranjang'] as $id_barang => $qty): ?>
			<?php $ambil=$koneksi->query("SELECT * FROM barang JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang 
			JOIN kota ON pedagang.kota=kota.kode_kota WHERE kode_barang='$id_barang' "); 
			  $pecah=$ambil->fetch_assoc(); ?>
			<?php 
			if ($noo == 0) { $penjual[]=$pecah['kode_pedagang']; $noo++;}
			else {$tc=0;$tcc=0;
				foreach($penjual as $id)
					if($id==$pecah['kode_pedagang']) {$tcc++;}
					if($tc==$tcc){$penjual[]=$pecah['kode_pedagang']; $noo++;}
					$tc++;
				}
				 endforeach; 
			
			?>
<?php foreach ($penjual as $id): ?>	
<?php 
		$barang=[];
		$qtyy=[];
		foreach ($_SESSION['keranjang'] as $id_barang => $qty):
		$ambil=$koneksi->query("SELECT * FROM barang JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang JOIN kota ON pedagang.kota=kota.kode_kota 
		WHERE kode_barang='$id_barang' AND pedagang.kode_pedagang='$id'"); 
			  $pecah=$ambil->fetch_assoc();
			  if(empty($pecah['kode_barang'])){;}
			  else{$barang[]=$pecah['kode_barang'];
			  $qtyy[]=$qty;}
			  endforeach;
		?>
		<table class="table">
		<thead class="thead-primary">
		<tr>
			<th> No</th>
			<th> Penjual </th>
			<th> Barang </th>
			<th> Harga </th>
			<th> Berat </th>
			<th> QTY </th>
			<th> Sub Harga</th> 
		</tr>
		</thead>
		<tbody class="tbody-primary">
		<?php $no=1; ?>
		<?php $totalbelanja=0; ?>
		<?php $berat_ttl=0; ?>
		<?php foreach ($barang as $id_barang ): ?>
			<!--Menampilkan Produk yang diperulangkan dari id produk line 64-->
		<?php $ambil=$koneksi->query("SELECT * FROM barang JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang 
		JOIN kota ON pedagang.kota=kota.kode_kota WHERE kode_barang='$id_barang' AND pedagang.kode_pedagang='$id'"); 
			  $pecah=$ambil->fetch_assoc();
			  $subharga= (int)$pecah['harga_barang']*(int)$qty;
			  $Berat_Barang=(int)$pecah['berat_barang']*(int)$qty;
		?>
		
			<tr>
				<td><?php echo $no?></td>
				<td><?php echo $pecah['nama_pedagang']?></td>
				<td><?php echo $pecah['nama_barang']?></td>
				<td>Rp.<?php echo number_format($pecah['harga_barang']); ?></td>
				<td><?php echo number_format($pecah['berat_barang']); ?>gram</td>
				<td><?php echo $qty ?></td>
				<td>Rp.<?php echo number_format($subharga); ?></td>
			</tr>
		<?php $no++; ?>
		<?php $totalbelanja+=$subharga; ?>
		<?php $berat_ttl+=$Berat_Barang; ?>
		<?php $kota_penjual= $pecah['nama_kota']; ?>
		<?php endforeach; ?>
		</tbody>
		<tfoot>
			<?php $ambil1=$koneksi->query("SELECT * FROM barang JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang 
			JOIN kota ON pedagang.kota=kota.kode_kota WHERE kode_barang='$id_barang' ") ?>
			<?php while($pecahh=$ambil1->fetch_assoc()){ ?>
			 <?php $_SESSION ['kota'] = $pecahh ?>
				</div>
				<div class="col-md-4">
				<label>Kota Penjual</label>
				<div class="form-group"> 
				<input type="text" readonly value="<?php  echo $pecahh['nama_kota'] ?>"class="form-control">
			</div>
				</div>
				
		<?php $kota_penjual= $pecahh['nama_kota']; ?>
			<?php } ?>
			
		</tfoot>
		<tfoot>
			<tr> 
				<th colspan='6' > Berat Total </th>
				<th>  <?php  echo number_format($berat_ttl) ?> gram </th>
			</tr>
			<tr> 
				<th colspan='6' > Total Belanja </th>
				<th> Rp. <?php echo number_format($totalbelanja) ?>  </th>
			</tr>
		</tfoot>
		</table>
		<?php endforeach; ?>
		<form method="post"> 
			
			<div class="row">
			
				<div class="col-md-4">
				<label>Nama Pembeli</label>
				<div class="form-group"> 
				<input type="text" readonly value="<?php echo $_SESSION["pembeli"]['nama_pembeli']
				?>"class="form-control">
			</div>
				</div>
				<div class="col-md-4">
				<label>Alamat</label>
				<div class="form-group"> 
				<input type="text" readonly value="<?php echo $_SESSION["pembeli"]['alamat_pembeli']
				?>"class="form-control">
			</div>
				</div>
				<div class="col-md-4">
				<label>No Handphone Pembeli</label>
				<div class="form-group"> 
				<input type="text" readonly value="<?php echo $_SESSION["pembeli"]['telepon_pembeli']
				?>"class="form-control">
			</div></div>

				<div class="col-md-4">
					<label>Metode Pembayaran</label>
					<select class="form-control" name="Kode_Pembayaran" required>
						<option value="">Pilih Metode Pembayaran</option>
						<?php 
							$ambil = $koneksi->query("SELECT * FROM jasa_pembayaran");
							while($permetode = $ambil->fetch_assoc()) { 
						?>
						<option value="<?php echo $permetode["kode_jasa_pembayaran"] ?>">
						<?php echo $permetode['nama_jasa_pembayaran'] ?>
						</option>
						<?php } ?>
					</select>
				</div>
				<div class="col-md-4">
					<label>Kategori Pengiriman</label>
					<select class="form-control" name="Kode_kategori" required>
						<option value="">Pilih Kategori</option>
						<?php 
							$ambil = $koneksi->query("SELECT * FROM kategori");
							while($permetode = $ambil->fetch_assoc()) { 
						?>
						<option value="<?php echo $permetode["kode_kategori"] ?>">
						<?php echo $permetode['nama_kategori'] ?>
						</option>
						<?php } ?>
					</select>
				</div>

</form>		
				
				
				<form action="checkoutt.php" method="post">		
    <div class="col-md-4">
        <label for="sel1">Kota Tujuan</label>
        <select class="form-control" name="tujuan">
		<option value="">Pilih 	Kota Tujuan</option>
            <?php
            include "koneksi.php";
            //Perintah sql untuk menampilkan semua data pada tabel jurusan
            $sql="select * from kota ";

            $hasil=mysqli_query($koneksi,$sql);
            $no=0;
            while ($data = mysqli_fetch_array($hasil)) {
            $no++;

            $ket="";
            if (isset($_POST['kota'])) {
                $jurusan = trim($_POST['kota']);

                if ($jurusan==$data['kode_kota'])
                {
                    $ket="selected";
                }
            }
            ?>
            <option <?php echo $ket; ?> value="<?php echo $data['kode_kota'];?>"><?php echo $data['nama_kota'];?></option>
            <?php
	}
  ?>
  </form>
				
				
				
				
				
	<form method="post">
  <div class="form-group">
        <input type="submit" class="btn btn-info" value="Pilih">
    </div>
        </select>
		<div class="col-md-4">
				<label>Metode Pengiriman</label>
				<select class=form-control name="Kode_Pengriman" > 
					<option value="">Pilih Ongkos Kirim</option>
		<?php
        if (isset($_POST['kota'])) 
		{
            $tujuan=trim($_POST['kota']);
            $sql="select * from pengiriman JOIN jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman
			JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim
			where kode_kota='$tujuan' order by kode_pengiriman asc";
        }
		else 
		{
            $sql="select * from pengiriman JOIN jenis_pengiriman on pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman
			JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim
			order by kode_pengiriman asc";
			
        }
        $hasil=mysqli_query($koneksi,$sql);
        $no=0;
        while ($data = mysqli_fetch_array($hasil)) {
            $no++;
            ?>
		<option value="<?php echo $data["kode_pengiriman"] ?>">
						-> <?php echo $data['nama_jasa_kirim']?> (<?php echo $data['nama_jenis_pengiriman']?>) - 
						 Rp. <?php echo number_format($data['ongkir'])?>
					</option>
            <?php
        }
        ?>
					<pre><?php //print_r($tujuan)?> </pre>
				</select>
			</div>			
				
		  <div class="col-md-12">
				<div class="form-group">
					<label>Alamat Lengkap</label>
					<input type="text" class="form-control" name="alamat_lengkap" >
				</div>
				</div> 
							
				
<br><button class="btn btn-primary" name="checkout"><a href="faktur.php">Checkout</a></button>
	</div>
</div>
<br/>

<br><br>


<!--Ended table Keranjang -->


  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="js/jquery.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/bootstrap-datepicker.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>
<!--<pre><?php //print_r($_SESSION['konsumen'])?> </pre>
<pre><?php //print_r($_SESSION['keranjang'])?> </pre> -->
</body>
</html>
difaktur
<div class="col-md-3">
			<div class="form-group">
				<label>Status Transfer</label>
				<select class="form-control" name="status_transfer">
					<option value="">Pilih status</option>
					<option value="Belum Transfer">Belum Transfer</option>
					<option value="Sudah Transfer">Sudah Transfer</option>
				</select>
			</div>
		</div>
		diinput
		<p>Kirim bukti pembayaran anda disini!</p>
		<div class="alert alert-info">Total tagihan Anda :<strong> Rp. <?php echo number_format($detail["total_bayarF"]+$detaill['Tarif_Pengiriman']) ?></strong>
		<?php
session_start();
echo "<pre>";
echo  print_r($_SESSION);
echo "</pre>";
if(!isset($_SESSION["pembeli"]))
{
	echo "<script>alert('Silahkan login');</script>";
	echo "<script>location='login.php';</script>";
}
include('koneksi.php');

if(!isset($_SESSION["keranjang"]))
{
	echo "<script>alert('Silahkan belanja dulu');</script>";
	echo "<script>location='index1.php';</script>";
}
if(!isset($_SESSION["login"]['kota']))
{
	
}
if(!isset($_GET["no"]))
{
	
}
else
{
	$nol=$_GET["no"];
	$_SESSION["ongkir"][$nol]=$_GET["Tarif_Pengiriman"];
	$_SESSION["tarif"][$nol]=$_GET['kode_pengiriman'];
	echo $_SESSION["ongkir"][$nol];
}
?>
<!doctype html>
<html lang="en">
 <head>
    <title>LOAKIN KUY - CHECKOUT</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Amatic+SC:400,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>
<!--table Keranjang -->
<section class="konten">
	<h4 class="text-center mb-4"> CHECKOUT</h4>
	<div class="col-md-12">
 	<div class="col-md-12">
	<br>
	<div class="row">
		<div class="col-md-4">
		<label>Nama Pembeli</label>
			<div class="form-group"> 
				<input type="text" readonly value="<?php echo $_SESSION["pembeli"]['nama_pembeli']?>"class="form-control">
			</div>
		</div>
		<div class="col-md-4">
		<label>Alamat</label>
			<div class="form-group"> 
			<input type="text" readonly value="<?php echo $_SESSION["pembeli"]['alamat_pembeli']?>"class="form-control">
			</div>
		</div>
		<div class="col-md-2">
			<label>No Handphone Pembeli</label>
			<div class="form-group"> 
				<input type="text" readonly value="<?php echo $_SESSION["pembeli"]['telepon_pembeli']
				?>"class="form-control">
			</div>
		</div>
		<div class="col-md-2">
			<label>Kota Pembeli</label>
			<div class="form-group"> 
				<?php $kota_tujuan=$_SESSION["pembeli"]['kota'];
				$ambilll=$koneksi->query("SELECT * FROM pembeli join kota on pembeli.kota=kota.kode_kota WHERE kota='$kota_tujuan' "); 
					$pecahhh=$ambilll->fetch_assoc();
				 ?>
				<input type="text" readonly value="<?php echo $pecahhh['nama_kota'] ?>"class="form-control">
			</div>
		</div>
	</div>

	<br/>
	<div class="table-wrap">


			<?php $penjual=[]; $noo=0;?> <?php $totalkeseluruhan = 0; $subtotal=0; $totalbarang=0; ?>
			<?php foreach ($_SESSION['keranjang'] as $id_barang => $qty): ?>
			<?php $ambil=$koneksi->query("SELECT * FROM barang JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang JOIN kota ON pedagang.kota=kota.kode_kota WHERE kode_barang='$id_barang' "); 
			  $pecah=$ambil->fetch_assoc(); ?>
			<?php 
			if ($noo == 0) { $penjual[]=$pecah['kode_pedagang']; $noo++;}
			else {$tc=0;$tcc=0;
				foreach($penjual as $id)
					if($id==$pecah['kode_pedagang']) {$tcc++;}
					if($tc==$tcc){$penjual[]=$pecah['kode_pedagang']; $noo++;}
					$tc++;
				}
				 endforeach; 
			
			?>
<?php $nop=0; $nopp=1; $ongkir=[]; $tot_sub=[]; $tarif=[]; $tot_barang=[];?>
<?php foreach ($penjual as $id): ?>	
	<?php 
		$barang=[];
		$qtyy=[]; 
		foreach ($_SESSION['keranjang'] as $id_barang => $qty): 
		$ambil=$koneksi->query("SELECT * FROM barang JOIN  pedagang ON barang.kode_pedagang=pedagang.kode_pedagang JOIN kota ON pedagang.kota=kota.kode_kota WHERE kode_barang='$id_barang' AND pedagang.kode_pedagang ='$id'"); 
		$pecah=$ambil->fetch_assoc();
		if (empty($pecah['kode_barang'])) {;}
		else{$barang[]= $pecah['kode_barang'];
			 $qtyy[]= $qty;}

	endforeach;
	//print_r($barang);
	?>
		<table class="table">
		<thead class="thead-primary">
		<tr>
			<th> No</th>
			<th> Penjual </th>
			<th> Kota Penjual </th>
			<th> Barang </th>
			<th> Harga </th>
			<th> Berat </th>
			<th> QTY </th>
			<th> Sub Harga</th> 
		</tr>
		</thead>
		<tbody class="tbody-primary">
		<?php $no=1; ?>
		<?php $totalpesanan=0; $totalbelanja=0; $noj=0 ?>
		<?php $berat_ttl=0; ?>
		<?php foreach ($barang as $id_barang): ?>
			<!--Menampilkan Produk yang diperulangkan dari id produk line 64-->
		<?php $ambil=$koneksi->query("SELECT * FROM barang JOIN pedagang ON barang.kode_pedagang=pedagang.kode_pedagang JOIN kota ON pedagang.kota=kota.kode_kota WHERE kode_barang='$id_barang' AND pedagang.kode_pedagang ='$id'"); 
			  $pecah=$ambil->fetch_assoc();
			  $subharga= $pecah['harga_barang']*$qtyy[$no-1];
			  $Berat_Barang=$pecah['berat_barang']*$qtyy[$no-1];
			  $tot_barang[]+=$qtyy[$no-1];
			  $kota_penjual=$pecah['nama_kota'];
			  $totalbelanja+= $subharga;  
			  //print_r($kota_penjual);
		?>
		
			<tr>
				<td><?php echo $no?></td>
				<td><?php echo $pecah['nama_pedagang']?></td>
				<td><?php echo $pecah['nama_kota']?></td>
				<td><?php echo $pecah['nama_barang']?></td>
				<td>Rp.<?php echo number_format($pecah['harga_barang']); ?></td>
				<td><?php echo number_format($pecah['berat_barang']); ?> gram</td>
				<td><?php echo $qtyy[$no-1] ?></td>
				<td>Rp.<?php echo number_format($subharga); ?></td>
			</tr>
		<?php $no++; ?>
		<?php $totalpesanan+=$subharga; ?>
		<?php $berat_ttl+=$Berat_Barang;?>
		<?php $kota_penjual= $pecah['nama_kota']; ?>
		<?php endforeach; ?>
		</tbody>
		<tfoot>
			<tr> 
				<th colspan='7' > Berat Total </th>
				<th>  <?php  echo number_format($berat_ttl) ?> gram </th>
			</tr>
			<tr> 
				<?php $ambil1=$koneksi->query("SELECT * FROM pengiriman JOIN jenis_pengiriman ON pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman 
			JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim JOIN kategori ON pengiriman.kode_kategori=kategori.kode_kategori 
			JOIN kota ON pengiriman.kode_kota_asal=kota.kode_kota WHERE nama_kota= '$kota_penjual'");
			$ambil3=$koneksi->query("SELECT * FROM pengiriman JOIN jenis_pengiriman ON pengiriman.kode_jenis_pengiriman=jenis_pengiriman.kode_jenis_pengiriman
			JOIN jasa_kirim ON jenis_pengiriman.kode_jasa_kirim=jasa_kirim.kode_jasa_kirim JOIN kategori ON pengiriman.kode_kategori=kategori.kode_kategori 
			JOIN kota ON pengiriman.kode_kota_asal=kota.kode_kota");

					$ambil2=$koneksi->query("SELECT * FROM  pengiriman JOIN kota ON pengiriman.kode_kota_tujuan =kota.kode_kota 
					WHERE kode_kota_tujuan='$kota_tujuan'  ")?>
			<?php $pecah=$ambil1->fetch_assoc() AND $pecah1=$ambil2->fetch_assoc() and $pecah1=$ambil3->fetch_assoc() ?>
			<tr> 
				<th> Pengiriman </th>
				<th colspan='5' >  <?php echo $pecah1['nama_kota']?>-<?php echo $pecah['nama_kategori']?>-<?php echo $pecah['nama_jasa_kirim']?>  </th>
				<th>  Rp.  <?php  if (!isset($_GET['Tarif_Pengiriman'])){ ?>
                        <?php $_SESSION["ongkir"][$nop]=$pecah['Tarif_Pengiriman'];
                        	  $_SESSION["tarif"][$nop]=$pecah['kode_pengiriman'];
						echo $_SESSION["ongkir"][$nop]; ?> 
                        <?php } 
                        else if ($nop==$nol){ ?>
						<?php echo $_SESSION["ongkir"][$nop] ;?>
                        <?php } 
						else { 
                         echo $_SESSION["ongkir"][$nop];?>
                        <?php } ?>
				<td>  <a href ="daftar_pengiriman_ubah.php?nama_kota=<?php echo $pecah['nama_kota']?>&no=<?php echo $nop?>" class="btn btn- btn-light"> UBAH</a> </td>
			</tr>
			</tr>
			<tr> 
				<th colspan='7' > Total Pesanan </th>
				<th> Rp. <?php  $total_seluruh[] = $totalpesanan +$_SESSION["ongkir"][$nop];
				echo number_format($total_seluruh[$nop])?>  </th>  
				<th>  </th>  
			</tr>
		</tfoot>
		</table> 
		<?php $totalbarang+= $tot_barang[$nop];?>
		<?php $tot_sub[]=$subharga; $subtotal+=$tot_sub[$nop]?>
		<?php $totalkeseluruhan += $total_seluruh[$nop]; ?>
		<?php $nop++; $nopp++; endforeach; //print_r($totalbarang)?>	
		<form method="POST">
		<div class="row">
					<div class="col-md-4">
						<label>Jenis Pembayaran :</label>
						<select class="form-control" name="kode_jenis_pembayaran" id="kode_jenis_pembayaran" required>
							<option value="">Pilih Pembayaran</option>
							<?php
							$ambil=$koneksi->query("SELECT * FROM jenis_pembayaran");
							while($pembayaran=$ambil->fetch_assoc()){
								?>
								<option value="<?php echo $pembayaran['kode_jenis_pembayaran']; ?>">
									<?php echo $pembayaran['nama_jenis_pembayaran'];?>
								</option>
							<?php }?>
						</select>
					</div>
					<div class="col-md-4">
						<label>Metode Pembayaran :</label>
						<select class="form-control" name="kode_jasa_pembayaran" id="kode_jasa_pembayaran" required>
							<option value="">Pilih Metode Pembayaran</option>
							<option></option>
						</select>
					</div>
		</div>
    <p style="text-align: right;" ><b> Subtotal Untuk Produk: Rp. <?php  echo number_format($subtotal) ?> </b></p>	
		<p style="text-align: right;" ><b> Total Belanja: Rp. <?php  echo number_format($totalkeseluruhan) ?> </b></p>
		<button class="btn btn-primary" name="checkout"> Check Out </button>
	</form>
</div></div></div>
<!--Ended table Keranjang -->

<?php
if (isset ( $_POST['checkout']))
{
			$id_pembeli=$_SESSION["pembeli"]["kode_pembeli"];
			$no_rekening=$_SESSION["pembeli"]["rekening_pembeli"];
			$tanggal=date("Y-m-d");

			//KODE FAKTUR
    // mengambil data Faktur Rinci dengan kode paling besar
    $query1 = mysqli_query($koneksi, "SELECT max(kode_faktur) as kodeTerbesar FROM faktur");
    $data1 = mysqli_fetch_array($query1);
    $id_faktur_beli = $data1['kodeTerbesar'];
 
    // mengambil angka dari kode Faktur Rinci terbesar, menggunakan fungsi substr
    // dan diubah ke integer dengan (int)
    $urutan = (int) substr($id_faktur_beli, 6, 3);
 
    // bilangan yang diambil ini ditambah 1 untuk menentukan nomor urut berikutnya
    $urutan++;
 
    // membentuk kode Faktur Rinci baru
    // perintah sprintf("%03s", $urutan); berguna untuk membuat string menjadi 3 karakter
    // misalnya perintah sprintf("%03s", 15); maka akan menghasilkan '015'
    // angka yang diambil tadi digabungkan dengan kode huruf yang kita inginkan, misalnya BRG 
    $huruf = "NOTABel";
    $id_faktur_beli = $huruf . sprintf("%03s", $urutan);

    //Nomor_Pembayaran 
    $query1 = mysqli_query($koneksi, "SELECT max(no_pembayaran) as kodeTerbesar FROM faktur");
    $data1 = mysqli_fetch_array($query1);
    $no_pembayaran = $data1['kodeTerbesar'];
 
    // mengambil angka dari kode Faktur Rinci terbesar, menggunakan fungsi substr
    // dan diubah ke integer dengan (int)
    $urutan = (int) substr($no_pembayaran, 6, 3);
 
    // bilangan yang diambil ini ditambah 1 untuk menentukan nomor urut berikutnya
    $urutan++;
 
    // membentuk kode Faktur Rinci baru
    // perintah sprintf("%03s", $urutan); berguna untuk membuat string menjadi 3 karakter
    // misalnya perintah sprintf("%03s", 15); maka akan menghasilkan '015'
    // angka yang diambil tadi digabungkan dengan kode huruf yang kita inginkan, misalnya BRG 
    $huruf = "VCSHUI"; 
    $no_pembayaran = $huruf . sprintf("%03s", $urutan) ;


			//untuk diskon
		 $id_status_pembayaran="SB2";
		 $id_diskon= "DIPEB101";
 
    $koneksi->query("INSERT INTO faktur (kode_faktur, kode_jasa_pembayaran, kode_diskon, kode_pembeli, kode_SB, total_barangF, total_bayarF, qty, tanggalF, no_pembayaran, no_rekening) VALUES ('$id_faktur_beli', '$_POST[kode_jasa_pembayaran]', '$id_diskon', '$id_pembeli', '$id_status_pembayaran', '$totalbarang', '$totalkeseluruhan','$totalbarang','$tanggal', '$no_pembayaran', '$no_rekening')");
		

	//Faktur Rinci 
    // mengambil data Faktur Rinci dengan kode paling besar
    $query1 = mysqli_query($koneksi, "SELECT max(kode_faktur_rinci) as kodeTerbesar FROM faktur_rinci");
    $data1 = mysqli_fetch_array($query1);
    $id_faktur_rinci = $data1['kodeTerbesar'];
 
    // mengambil angka dari kode Faktur Rinci terbesar, menggunakan fungsi substr
    // dan diubah ke integer dengan (int)
    $urutan = (int) substr($id_faktur_rinci, 6, 3);
 
    // bilangan yang diambil ini ditambah 1 untuk menentukan nomor urut berikutnya
    $urutan++;
 
    // membentuk kode Faktur Rinci baru
    // perintah sprintf("%03s", $urutan); berguna untuk membuat string menjadi 3 karakter
    // misalnya perintah sprintf("%03s", 15); maka akan menghasilkan '015'
    // angka yang diambil tadi digabungkan dengan kode huruf yang kita inginkan, misalnya BRG 
    $huruf = "FKRNI";
    $nota_faktur=[];
    foreach ($_SESSION["keranjang"] as $id_barang=>$qty)
    {
    	$nota_faktur[] = $huruf . sprintf("%03s", $urutan);
    	$urutan++;
    }
    
		$tarifff=[]; $nof=0; $nor=0;
		$id_status_pengiriman="SK01";//Belum Bayar ("I8B2")
		$id_status_transfer_penjual="S01";
		$id_status_order="01";
		$transfer_penjual="0";
		$nota_beli=$id_faktur_beli;

		foreach ($_SESSION["keranjang"] as $id_barang=>$qtyyy)
			{
			 $ambilll=$koneksi->query("SELECT * FROM barang WHERE kode_barang='$id_barang'");
			 $pecah2=$ambilll->fetch_assoc();
			 $id_penjual=$pecah2['kode_pedagang'];
			 $harga_barang=$pecah2['harga_barang'];
			 $subtotal_barang=$qtyyy*$harga_barang;
			 $tarifff[]=$_SESSION["tarif"][$nor];


			$koneksi->query("INSERT INTO faktur_rinci (kode_faktur_rinci, kode_faktur, kode_pengiriman, tanggal, kode_status_transfer, kode_pedagang, transfer_uang_penjual, QTY_barang_pertoko, total_rinci)
			VALUES ('$nota_faktur[$nor]','$nota_beli','$id_status_pengiriman', '$tarifff[$nor]','$tanggal', '$id_status_transfer_penjual', '$id_penjual', '$transfer_penjual', '$qtyyy', '$subtotal_barang' )");

			$koneksi->query("INSERT INTO transaksi_pembelian (kode_faktur_rinci, kode_barang, QTY, Subtotal)
			VALUES ('$nota_faktur[$nor]', '$id_barang1', '$qty', '$subtotal_barang')");
			$nor++;
			}

			foreach ($_SESSION["keranjang"] as $id_barang=>$qtyyy)
			{
			 $ambilll=$koneksi->query("SELECT * FROM barang WHERE kode_barang='$id_barang'");
			 $pecah2=$ambilll->fetch_assoc();
			 $id_barang1=$pecah2['kode_barang'];
			 $id_penjual=$pecah2['kode_pedagang'];
			 $harga_barang=$pecah2['harga_barang'];
			 $subtotal_barang=$qtyyy*$harga_barang;

			$koneksi->query("INSERT INTO transaksi_pembelian (kode_faktur_rinci, kode_barang, QTY, Subtotal)
			VALUES ('$nota_faktur[$nor]', '$id_barang1', '$qtyyy', '$subtotal_barang')");
			$nor++;
			 //skrip update stok
			 $koneksi->query("UPDATE barang SET stok=stok-$qtyyy WHERE kode_barang='$id_barang'");
  
			}

			//mengosongkan keranjang belanja & ongkir
            unset($_SESSION['keranjang'], $_SESSION['ongkir'], $_SESSION['tarif'] );
           	echo "<script>alert('Pembelian Sukses');</script>";
            echo "<script>location='faktur_beli_co.php?id=$id_faktur_beli';</script>";
		}
		?>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js" type="text/javascript"></script>
<script>window.jQuery || document.write('<script src="js/vendor/jquery-1.11.2.min.js"><\/script>')</script>

  <script src="js/vendor/bootstrap.min.js"></script>

  <script src="js/datepicker.js"></script>
  <script src="js/plugins.js"></script>
  <script src="js/main.js"></script>
  <script src="js/jquery.js"></script>
		<script>
				$(document).ready(function() {
					$('#kode_jenis_pembayaran').change(function() {
						var kode_jenis_pembayaran = $(this).val();
		
						$.ajax({
							type: 'POST',
							url: 'ambilmetode.php',
							data: 'kode_jenis_pembayaran='+kode_jenis_pembayaran,
							success: function(response) {
								$('#kode_jasa_pembayaran').html (response);
							}
						});
					})
				});
		</script>

		//co yg benar