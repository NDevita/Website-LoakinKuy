<?php
session_start ();
//koneksi ke database
$koneksi= new mysqli("localhost","root","","loakin_kuy");

if (!isset($_SESSION["admin"]))
{
	echo "<script>location='login.php';</script>";
	header('location:login.php');
	exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Loakin Kuy</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-danger sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index2.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class=""></i>
                </div>
                <div class="">Loakin Kuy</sup></div>
            </a>
            <!-- Divider -->
            <hr class="sidebar-divider my-0">
            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index2.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

  <!-- Divider -->
  <hr class="sidebar-divider">
            <!-- Nav Item - Barang -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=barang2">
                    <i class="fas fa-life-ring"></i>
                    <span>Barang</span></a>
            </li>
            <!-- Nav Item - Jenis Barang -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=jenisbarang2">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Jenis Barang</span></a>
            </li>
			<!-- Nav Item - Jenis Barang -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=kelompokbarang2">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Kelompok Barang</span></a>
            </li>
			<hr class="sidebar-divider">
			<!-- Nav Item - Jasa Kirim -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=jasakirim2">
                    <i class="fas fa-fw  fa-map-signs"></i>
                    <span>Jasa Kirim</span></a>
            </li>
			
			<hr class="sidebar-divider">
			<!-- Nav Item - Nota -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=nota2">
                    <i class="fas fa-fw Example of microchip fa-microchip"></i>
                    <span>Faktur Beli</span></a>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=faktur2">
                    <i class="fas fa-fw Example of microchip fa-microchip"></i>
                    <span>Faktur Rinci</span></a>
            </li>
			<hr class="sidebar-divider">
			<!-- Nav Item - Pembayaran -->
			
			<li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=jasapembayaran2">
                    <i class="fas fa-fw fa-credit-card"></i>
                    <span>Jasa Pembayaran</span></a>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=jenispembayaran2">
                    <i class="fas fa-fw fa-credit-card"></i>
                    <span>Jenis Pembayaran</span></a>
            </li>
			<!-- Nav Item - Status Pembayaran -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=statuspembayaran2">
                    <i class="fas fa-fw fa-clipboard"></i>
                    <span>Status Bayar</span></a>
            </li>
			<!-- Nav Item - Tagihan -->
          

			<hr class="sidebar-divider">
			<!-- Nav Item - Pembeli -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=pembeli2">
                    <i class="fas fa-users"></i>
                    <span>Pembeli</span></a>
			<!-- Nav Item - Pembeli -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=jenispembeli2">
                    <i class="fas fa-users"></i>
                    <span>Jenis Pembeli</span></a>
			<hr class="sidebar-divider">
			<li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=bank2">
                    <i class="fas fa-fw fa-tags"></i>
                    <span>Bank</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=penjual2">
                    <i class="fas fa-user"></i>
                    <span>Pedagang</span></a>
            </li>
			<hr class="sidebar-divider">
			
			<li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=statustransfer2">
                    <i class="fas fa-fw fa-credit-card"></i>
                    <span>Status Transfer Penjual</span></a>
            </li>
			<hr class="sidebar-divider">
			<!-- Nav Item - Pengiriman -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=pengiriman2">
                    <i class="fas fa-truck"></i>
                    <span>Pengiriman</span></a>
            </li>
			<!-- Nav Item - Sistem Pengiriman -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=sistempengiriman2">
                    <i class="fas fa-cubes"></i>
                    <span>Jenis Pengiriman</span></a>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=kota2">
                    <i class="fas fa-fw fa-location-arrow"></i>
                    <span>Kota</span></a>
            </li>

			<!-- Nav Item - Status Pengiriman -->
            <li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=statuspengiriman2">
                    <i class="fas Example of bullseye fa-bullseye"></i>
                    <span>Status Pengiriman</span></a>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="index2.php?halaman=transaksi">
                    <i class="fas Example of bullseye fa-bullseye"></i>
                    <span>Transaksi</span></a>
            </li>
					
        </ul>
        <!-- End of Sidebar -->
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
			<div class="content">
            <!-- Navbar Start -->
						
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="index2.php" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-user-edit"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
				</a>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown"> </div>
                    <div class="nav-item dropdown"></div>
                    <!-- Nav Item - User Information -->
					<li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Super Admin</span>
								<span class="mr-2 d-none d-lg-inline text-gray-600 small"><strong><?php echo $_SESSION["admin"]["username_admin"]?></strong></span>

                                <img class="img-profile rounded-circle"
                                    src="">
                           
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
</a>
                            </div>
                        </li>
					</li>
                </div>
            </nav>
            <!-- Navbar End -->
				<div id="page-wrapper">
					<div id="page-inner">
						<?php
						if (isset($_GET['halaman']))
						{
							if($_GET['halaman']=="barang2")
							{
								include 'barang2.php';
							}
							elseif($_GET['halaman']=="jasakirim2")
							{
								include 'jasakirim2.php';
							}
							elseif($_GET['halaman']=="searchbank2")
							{
								include 'searchbank2.php';
							}
							elseif($_GET['halaman']=="ubahbank2")
							{
								include 'ubahbank2.php';
							}
							elseif($_GET['halaman']=="hapusbank2")
							{
								include 'hapusbank2.php';
							}
							elseif($_GET['halaman']=="laporan")
							{
								include 'laporan.php';
							}
							elseif($_GET['halaman']=="laporandatapenjual")
							{
								include 'laporandatapenjual.php';
							}
							elseif($_GET['halaman']=="laporanpenjualan")
							{
								include 'laporanpenjualan.php';
							}
							elseif($_GET['halaman']=="laporandatapenjual2")
							{
								include 'laporandatapenjual2.php';
							}
							elseif($_GET['halaman']=="laporandatapenjual1")
							{
								include 'laporandatapenjual1.php';
							}
							elseif($_GET['halaman']=="laporanpenjualan_penjual")
							{
								include 'laporanpenjualan_penjual.php';
							}
							elseif($_GET['halaman']=="laporandatapenjual3")
							{
								include 'laporandatapenjual3.php';
							}
							elseif($_GET['halaman']=="laporanpenjualan1")
							{
								include 'laporanpenjualan1.php';
							}
							elseif($_GET['halaman']=="laporanpenjualan3")
							{
								include 'laporanpenjualan3.php';
							}
							elseif($_GET['halaman']=="faktur")
							{
								include 'faktur.php';
							}
							elseif($_GET['halaman']=="transaksi")
							{
								include 'transaksi.php';
							}
							elseif($_GET['halaman']=="nota1")
							{
								include 'nota1.php';
							}
							elseif($_GET['halaman']=="laporanpenjualan4")
							{
								include 'laporanpenjualan4.php';
							}
							elseif($_GET['halaman']=="tambahbank2")
							{
								include 'tambahbank2.php';
							}
							
							elseif($_GET['halaman']=="laporanterlaris1")
							{
								include 'laporanterlaris1.php';
							}
							elseif($_GET['halaman']=="laporanterlaris2")
							{
								include 'laporanterlaris2.php';
							}
							elseif($_GET['halaman']=="laporanterlaris3")
							{
								include 'laporanterlaris3.php';
							}
							elseif($_GET['halaman']=="laporanterlaris4")
							{
								include 'laporanterlaris4.php';
							}
							elseif($_GET['halaman']=="laporanterlaris5")
							{
								include 'laporanterlaris5.php';
							}
							elseif($_GET['halaman']=="faktur2")
							{
								include 'faktur2.php';
							}
							elseif($_GET['halaman']=="searchfaktur2")
							{
								include 'searchfaktur2.php';
							}
							elseif($_GET['halaman']=="fakturubah2")
							{
								include 'fakturubah2.php';
							}
							elseif($_GET['halaman']=="fakturrinciubah2")
							{
								include 'fakturrinciubah2.php';
							}
							elseif($_GET['halaman']=="tambahfaktur2")
							{
								include 'tambahfaktur2.php';
							}
							elseif($_GET['halaman']=="jasapembayaran2")
							{
								include 'jasapembayaran2.php';
							}
							elseif($_GET['halaman']=="rekapterlaris")
							{
								include 'rekapterlaris.php';
							}
							elseif($_GET['halaman']=="laporanpenjualan_jenis")
							{
								include 'laporanpenjualan_jenis.php';
							}
							elseif($_GET['halaman']=="laporanpenjualan_kelompok")
							{
								include 'laporanpenjualan_kelompok.php';
							}
							elseif($_GET['halaman']=="laporanpenjualan")
							{
								include 'laporanpenjualan.php';
							}
							elseif($_GET['halaman']=="searchjenispembayaran2")
							{
								include 'searchjenispembayaran2.php';
							}
							elseif($_GET['halaman']=="ubahjenispembayaran2")
							{
								include 'ubahjenispembayaran2.php';
							}
							elseif($_GET['halaman']=="hapusjenispembayaran2")
							{
								include 'hapusjenispembayaran2.php';
							}
							elseif($_GET['halaman']=="tambahjenispembayaran2")
							{
								include 'tambahjenispembayaran2.php';
							}
							elseif($_GET['halaman']=="jenispembayaran2")
							{
								include 'jenispembayaran2.php';
							}
							elseif($_GET['halaman']=="jenispembeli2")
							{
								include 'jenispembeli2.php';
							}
							elseif($_GET['halaman']=="searchjenispembeli2")
							{
								include 'searchjenispembeli2.php';
							}
							elseif($_GET['halaman']=="hapusjenispembeli2")
							{
								include 'hapusjenispembeli2.php';
							}
							elseif($_GET['halaman']=="ubahjenispembeli2")
							{
								include 'ubahjenispembeli2.php';
							}
							elseif($_GET['halaman']=="tambahjenispembeli2")
							{
								include 'tambahjenispembeli2.php';
							}
							elseif($_GET['halaman']=="bank2")
							{
								include 'bank2.php';
							}
							
							elseif($_GET['halaman']=="statustransfer2")
							{
								include 'statustransfer2.php';
							}
							elseif($_GET['halaman']=="hapusstatustransfer2")
							{
								include 'hapusstatustransfer2.php';
							}
							elseif($_GET['halaman']=="ubahstatustransfer2")
							{
								include 'ubahstatustransfer2.php';
							}
							elseif($_GET['halaman']=="tambahstatustransfer2")
							{
								include 'tambahstatustransfer2.php';
							}
							elseif($_GET['halaman']=="searchstatustransfer2")
							{
								include 'searchstatustransfer2.php';
							}
							elseif($_GET['halaman']=="carilaporanstok2")
							{
								include 'carilaporanstok2.php';
							}
							elseif($_GET['halaman']=="carilaporanpenjualan2")
							{
								include 'carilaporanpenjualan2.php';
							}
							elseif($_GET['halaman']=="carilaporanbarang2")
							{
								include 'carilaporanbarang2.php';
							}
							elseif($_GET['halaman']=="order2")
							{
								include 'order2.php';
							}
							elseif($_GET['halaman']=="searchorder2")
							{
								include 'searchorder2.php';
							}
							elseif($_GET['halaman']=="nota")
							{
								include 'nota.php';
							}
							elseif($_GET['halaman']=="searchnota2")
							{
								include 'searchnota2.php';
							}
							elseif($_GET['halaman']=="tambahorder2")
							{
								include 'tambahorder2.php';
							}
							elseif($_GET['halaman']=="logout2")
							{
								include 'logout2.php';
							}
							elseif($_GET['halaman']=="hapusorder2")
							{
								include 'hapusorder2.php';
							}
							elseif($_GET['halaman']=="ubahorder2")
							{
								include 'ubahorder2.php';
							}
							elseif($_GET['halaman']=="kota2")
							{
								include 'kota2.php';
							}
							elseif($_GET['halaman']=="searchkota2")
							{
								include 'searchkota2.php';
							}
							elseif($_GET['halaman']=="tambahkota2")
							{
								include 'tambahkota2.php';
							}
							elseif($_GET['halaman']=="ubahkota2")
							{
								include 'ubahkota2.php';
							}
							elseif($_GET['halaman']=="hapuskota2")
							{
								include 'hapuskota2.php';
							}
							elseif($_GET['halaman']=="tujuan2")
							{
								include 'tujuan2.php';
							}
							elseif($_GET['halaman']=="dataadmin")
							{
								include 'dataadmin.php';
							}
							elseif($_GET['halaman']=="jenisbarang2")
							{
								include 'jenisbarang2.php';
							}
							elseif($_GET['halaman']=="kelompokbarang2")
							{
								include 'kelompokbarang2.php';
							}
							elseif($_GET['halaman']=="hapuskelompok2")
							{
								include 'hapuskelompok2.php';
							}
							elseif($_GET['halaman']=="tambahkelompok2")
							{
								include 'tambahkelompok2.php';
							}
							elseif($_GET['halaman']=="ubahkelompok2")
							{
								include 'ubahkelompok2.php';
							}
							elseif($_GET['halaman']=="carikelompok2")
							{
								include 'carikelompok2.php';
							}
							elseif($_GET['halaman']=="kategorijasa2")
							{
								include 'kategorijasa2.php';
							}
							elseif($_GET['halaman']=="nota2")
							{
								include 'nota2.php';
							}
							elseif($_GET['halaman']=="semuanota2")
							{
								include 'semuanota2.php';
							}
							elseif($_GET['halaman']=="pembayaran2")
							{
								include 'pembayaran2.php';
							}
							elseif($_GET['halaman']=="pembayarann2")
							{
								include 'pembayarann2.php';
							}
							elseif($_GET['halaman']=="penilaian2")
							{
								include 'penilaian2.php';
							}
							elseif($_GET['halaman']=="pembeli2")
							{
								include 'pembeli2.php';
							}
							elseif($_GET['halaman']=="pengiriman2")
							{
								include 'pengiriman2.php';
							}
							elseif($_GET['halaman']=="penjual2")
							{
								include 'penjual2.php';
							}
							else if ($_GET['halaman']=="searchstok2")
							{
								include 'searchstok2.php';
							}else if ($_GET['halaman']=="laporanstok2")
							{
								include 'laporanstok2.php';
							}
							else if ($_GET['halaman']=="searchtujuan2")
							{
								include 'searchtujuan2.php';
							}
							else if ($_GET['halaman']=="pencarianstok2")
							{
								include 'pencarianstok2.php';
							}
							elseif($_GET['halaman']=="sistempengiriman2")
							{
								include 'sistempengiriman2.php';
							}
							elseif($_GET['halaman']=="statuspembayaran2")
							{
								include 'statuspembayaran2.php';
							}
							elseif($_GET['halaman']=="statuspengiriman2")
							{
								include 'statuspengiriman2.php';
							}
							elseif($_GET['halaman']=="tagihan2")
							{
								include 'tagihan2.php';
							}
							elseif($_GET['halaman']=="transaksi2")
							{
								include 'transaksi2.php';
							}
							elseif($_GET['halaman']=="tujuan2")
							{
								include 'tujuan2.php';
							}
							elseif($_GET['halaman']=="laporanpenjualan2")
							{
								include 'laporanpenjualan2.php';
							}
							elseif($_GET['halaman']=="laporanbarang2")
							{
								include 'laporanbarang2.php';
							}
							elseif($_GET['halaman']=="searchlaporanbarang2")
							{
								include 'searchlaporanbarang2.php';
							}
							elseif($_GET['halaman']=="search2")
							{
								include 'search2.php';
							}
							elseif($_GET['halaman']=="detailnota2")
							{
								include 'detailnota2.php';
							}
							elseif($_GET['halaman']=="detailtagihan2")
							{
								include 'detailtagihan2.php';
							}
							elseif($_GET['halaman']=="tambahbarang2")
							{
								include 'tambahbarang2.php';
							}
							elseif($_GET['halaman']=="tambahjenisbarang2")
							{
								include 'tambahjenisbarang2.php';
							}
							elseif($_GET['halaman']=="tambahpembeli2")
							{
								include 'tambahpembeli2.php';
							}
							elseif($_GET['halaman']=="tambahpenjual2")
							{
								include 'tambahpenjual2.php';
							}
							elseif($_GET['halaman']=="tambahnota2")
							{
								include 'tambahnota2.php';
							}
							elseif($_GET['halaman']=="searchlaporanpenjualan2")
							{
								include 'searchlaporanpenjualan2.php';
							}
							elseif($_GET['halaman']=="tambahjasakirim2")
							{
								include 'tambahjasakirim2.php';
							}
							elseif($_GET['halaman']=="tambahkategorijasa2")
							{
								include 'tambahkategorijasa2.php';
							}
							elseif($_GET['halaman']=="tambahpembayaran2")
							{
								include 'tambahpembayaran2.php';
							}
							elseif($_GET['halaman']=="tambahstatuspembayaran2")
							{
								include 'tambahstatuspembayaran2.php';
							}
							elseif($_GET['halaman']=="tambahstatuspengiriman2")
							{
								include 'tambahstatuspengiriman2.php';
							}
							elseif($_GET['halaman']=="tambahsistempengiriman2")
							{
								include 'tambahsistempengiriman2.php';
							}
							elseif($_GET['halaman']=="tambahpengiriman2")
							{
								include 'tambahpengiriman2.php';
							}
							elseif($_GET['halaman']=="tambahtagihan2")
							{
								include 'tambahtagihan2.php';
							}
							elseif($_GET['halaman']=="tambahtujuan2")
							{
								include 'tambahtujuan2.php';
							}
							elseif($_GET['halaman']=="hapusjasakirim2")
							{
								include 'hapusjasakirim2.php';
							}
							elseif($_GET['halaman']=="ubahbarang2")
							{
								include 'ubahbarang2.php';
							}
							elseif($_GET['halaman']=="ubahjasakirim2")
							{
								include 'ubahjasakirim2.php';
							}
							else if ($_GET['halaman']=="hapuspembayaran2")
							{
								include 'hapuspembayaran2.php';
							}
							else if ($_GET['halaman']=="ubahpembayaran2")
							{
								include 'ubahpembayaran2.php';
							}
							else if ($_GET['halaman']=="hapusjenisbarang2")
							{
								include 'hapusjenisbarang2.php';
							}
							else if ($_GET['halaman']=="ubahjenisbarang2")
							{
								include 'ubahjenisbarang2.php';
							}
							else if ($_GET['halaman']=="ubahpenjual2")
							{
								include 'ubahpenjual2.php';
							}
							else if ($_GET['halaman']=="hapuspenjual2")
							{
								include 'hapuspenjual2.php';
							}
							else if ($_GET['halaman']=="ubahpembeli2")
							{
								include 'ubahpembeli2.php';
							}
							else if ($_GET['halaman']=="hapuspembeli2")
							{
								include 'hapuspembeli2.php';
							}
							else if ($_GET['halaman']=="ubahkategorijasa2")
							{
								include 'ubahkategorijasa2.php';
							}
							else if ($_GET['halaman']=="hapuskategorijasa2")
							{
								include 'hapuskategorijasa2.php';
							}
							else if ($_GET['halaman']=="ubahtujuan2")
							{
								include 'ubahtujuan2.php';
							}
							else if ($_GET['halaman']=="hapustujuan2")
							{
								include 'hapustujuan2.php';
							}
							else if ($_GET['halaman']=="ubahtagihan2")
							{
								include 'ubahtagihan2.php';
							}
							else if ($_GET['halaman']=="hapustagihan2")
							{
								include 'hapustagihan2.php';
							}
							else if ($_GET['halaman']=="ubahsistempengiriman2")
							{
								include 'ubahsistempengiriman2.php';
							}
							else if ($_GET['halaman']=="ubahpengiriman2")
							{
								include 'ubahpengiriman2.php';
							}
							else if ($_GET['halaman']=="ubahstatuspengiriman2")
							{
								include 'ubahstatuspengiriman2.php';
							}
							else if ($_GET['halaman']=="hapusstatuspengiriman2")
							{
								include 'hapusstatuspengiriman2.php';
							}
							else if ($_GET['halaman']=="ubahstatuspembayaran2")
							{
								include 'ubahstatuspembayaran2.php';
							}
							else if ($_GET['halaman']=="hapusstatuspembayaran2")
							{
								include 'hapusstatuspembayaran2.php';
							}
							else if ($_GET['halaman']=="hapusbarang2")
							{
								include 'hapusbarang2.php';
							}
							else if ($_GET['halaman']=="ubahnota2")
							{
								include 'ubahnota2.php';
							}
							else if ($_GET['halaman']=="hapusnota2")
							{
								include 'hapusnota2.php';
							}
							else if ($_GET['halaman']=="hapuspengiriman2")
							{
								include 'hapuspengiriman2.php';
							}
							else if ($_GET['halaman']=="hapussistempengiriman2")
							{
								include 'hapussistempengiriman2.php';
							}
							else if ($_GET['halaman']=="searchjenis2")
							{
								include 'searchjenis2.php';
							}
							else if ($_GET['halaman']=="searchjasakirim2")
							{
								include 'searchjasakirim2.php';
							}
							else if ($_GET['halaman']=="searchkategorijasa2")
							{
								include 'searchkategorijasa2.php';
							}
							else if ($_GET['halaman']=="searchpembayaran2")
							{
								include 'searchpembayaran2.php';
							}
							else if ($_GET['halaman']=="lihatpembayaran2")
							{
								include 'lihatpembayaran2.php';
							}
							else if ($_GET['halaman']=="searchstatuspembayaran2")
							{
								include 'searchstatuspembayaran2.php';
							}
							else if ($_GET['halaman']=="searchpengiriman2")
							{
								include 'searchpengiriman2.php';
							}
							else if ($_GET['halaman']=="searchstatuspengiriman2")
							{
								include 'searchstatuspengiriman2.php';
							}
							else if ($_GET['halaman']=="searchsistempengiriman2")
							{
								include 'searchsistempengiriman2.php';
							}
							else if ($_GET['halaman']=="searchpembeli2")
							{
								include 'searchpembeli2.php';
							}
							else if ($_GET['halaman']=="searchpenjual2")
							{
								include 'searchpenjual2.php';
							}
							else if ($_GET['halaman']=="searchbarang2")
							{
								include 'searchbarang2.php';
							}
						}
						else
						{
							include 'dashboard2.php';
						}
						?>						
					</div>
					 <!-- /.PAGE INNER -->
				</div>
				 <!-- /.PAGE WRAPPER -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.php">Logout</a>
                </div>
            </div>
        </div>
    </div>
    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>
</html>