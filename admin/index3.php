<?php
session_start ();
//koneksi ke database
$koneksi= new mysqli("localhost","root","","loakin_kuy");
if (!isset($_SESSION["pedagang"]))
{
	echo "<script>location='loginpenjual.php';</script>";
	header('location:loginpenjual.php');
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
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class=""></i>
</div>
            </a>
            <!-- Divider -->
            <hr class="sidebar-divider my-0">
            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index3.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <!-- Divider -->
            <hr class="sidebar-divider">
            <!-- Heading -->
            <div class="sidebar-heading">
            </div>
			
            <!-- Nav Item - Barang -->
            <li class="nav-item">
                <a class="nav-link" href="index3.php?halaman=barang3">
                    <i class="fas fa-life-ring"></i>
                    <span>Barang</span></a>
            </li>
			<!-- Nav Item - Jenis Barang -->
            <li class="nav-item">
                <a class="nav-link" href="index3.php?halaman=jenisbarang3">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Jenis Barang</span></a>
            </li>
		<!--	<li class="nav-item">
                <a class="nav-link" href="index3.php?halaman=kelompokbarang3">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Kelompok Barang</span></a>
            </li>-->
			<hr class="sidebar-divider">
			
			<li class="nav-item">
                <a class="nav-link" href="index3.php?halaman=faktur3">
                    <i class="fas fa-fw Example of microchip fa-microchip"></i>
                    <span>Faktur Rinci</span></a>
            </li>

			<li class="nav-item">
                <a class="nav-link" href="index3.php?halaman=nota3">
                    <i class="fas fa-fw Example of microchip fa-microchip"></i>
                    <span>Faktur Beli</span></a>
            </li>
			
			<hr class="sidebar-divider">
			 
<li class="nav-item">
                <a class="nav-link" href="logout3.php">
                    <i class="fas fa-fw fa-th"></i>
                    <span>Keluar</span></a>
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
                <a href="index3.php" class="navbar-brand d-flex d-lg-none me-4">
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
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Pedagang</span>
								<span class="mr-2 d-none d-lg-inline text-gray-600 small"><strong><?php echo $_SESSION["pedagang"]["username_pedagang"]?></strong></span>

                                <img class="img-profile rounded-circle"
                                    src="">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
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
							if($_GET['halaman']=="barang3")
							{
								include 'barang3.php';
							}
							if($_GET['halaman']=="nota3")
							{
								include 'nota3.php';
							}
							
							elseif($_GET['halaman']=="jasakirim3")
							{
								include 'jasakirim3.php';
							}
							elseif($_GET['halaman']=="kelompokbarang3")
							{
								include 'kelompokbarang3.php';
							}
							elseif($_GET['halaman']=="hapuskelompok3")
							{
								include 'hapuskelompok3.php';
							}
							elseif($_GET['halaman']=="carilaporanstok3")
							{
								include 'carilaporanstok3.php';
							}
							elseif($_GET['halaman']=="tambahkelompok3")
							{
								include 'tambahkelompok3.php';
							}
							elseif($_GET['halaman']=="searchfaktur3")
							{
								include 'searchfaktur3.php';
							}
							elseif($_GET['halaman']=="ubahkelompok3")
							{
								include 'ubahkelompok3.php';
							}
							elseif($_GET['halaman']=="carikelompok3")
							{
								include 'carikelompok3.php';
							}
							elseif($_GET['halaman']=="fakturrinciubah3")
							{
								include 'fakturrinciubah3.php';
							}
							elseif($_GET['halaman']=="faktur3")
							{
								include 'faktur3.php';
							}
							elseif($_GET['halaman']=="jenisbarang3")
							{
								include 'jenisbarang3.php';
							}
							elseif($_GET['halaman']=="kategorijasa3")
							{
								include 'kategorijasa3.php';
							}
							elseif($_GET['halaman']=="nota")
							{
								include 'nota.php';
							}
							elseif($_GET['halaman']=="tambahfaktur3")
							{
								include 'tambahfaktur3.php';
							}
							elseif($_GET['halaman']=="lihatpengiriman3")
							{
								include 'lihatpengiriman3.php';
							}
							elseif($_GET['halaman']=="nota")
							{
								include 'nota.php';
							}
							elseif($_GET['halaman']=="semuanota3")
							{
								include 'semuanota3.php';
							}
							elseif($_GET['halaman']=="pembayaran3")
							{
								include 'pembayaran3.php';
							}
							elseif($_GET['halaman']=="pembeli3")
							{
								include 'pembeli3.php';
							}
							
							elseif($_GET['halaman']=="pengiriman3")
							{
								include 'pengiriman3.php';
							}
							elseif($_GET['halaman']=="penjual3")
							{
								include 'penjual3.php';
							}
							elseif($_GET['halaman']=="laporanstok3")
							{
								include 'laporanstok3.php';
							}
							elseif($_GET['halaman']=="searchstok3")
							{
								include 'searchstok3.php';
							}
							elseif($_GET['halaman']=="pencarianstok3")
							{
								include 'pencarianstok3.php';
							}
							elseif($_GET['halaman']=="sistempengiriman3")
							{
								include 'sistempengiriman3.php';
							}
							elseif($_GET['halaman']=="statuspembayaran3")
							{
								include 'statuspembayaran3.php';
							}
							elseif($_GET['halaman']=="statuspengiriman3")
							{
								include 'statuspengiriman3.php';
							}
							elseif($_GET['halaman']=="tagihan3")
							{
								include 'tagihan3.php';
							}
							elseif($_GET['halaman']=="tarikdana3")
							{
								include 'tarikdana3.php';
							}
							elseif($_GET['halaman']=="pembayarann3")
							{
								include 'pembayarann3.php';
							}
							elseif($_GET['halaman']=="penilaian3")
							{
								include 'penilaian3.php';
							}
							elseif($_GET['halaman']=="transaksi3")
							{
								include 'transaksi3.php';
							}
							elseif($_GET['halaman']=="tujuan3")
							{
								include 'tujuan3.php';
							}
							elseif($_GET['halaman']=="laporanpenjualan3")
							{
								include 'laporanpenjualan3.php';
							}elseif($_GET['halaman']=="laporanbarang3")
							{
								include 'laporanbarang3.php';
							}
							elseif($_GET['halaman']=="search3")
							{
								include 'search3.php';
							}
							elseif($_GET['halaman']=="detailnota3")
							{
								include 'detailnota3.php';
							}
							elseif($_GET['halaman']=="detailtagihan3")
							{
								include 'detailtagihan3.php';
							}
							elseif($_GET['halaman']=="tambahbarang3")
							{
								include 'tambahbarang3.php';
							}
							elseif($_GET['halaman']=="tambahjenisbarang3")
							{
								include 'tambahjenisbarang3.php';
							}
							elseif($_GET['halaman']=="tambahpembeli3")
							{
								include 'tambahpembeli3.php';
							}
							elseif($_GET['halaman']=="tambahpenjual3")
							{
								include 'tambahpenjual3.php';
							}
							elseif($_GET['halaman']=="tambahnota3")
							{
								include 'tambahnota3.php';
							}
							elseif($_GET['halaman']=="tambahjasakirim3")
							{
								include 'tambahjasakirim3.php';
							}
							elseif($_GET['halaman']=="tambahkategorijasa3")
							{
								include 'tambahkategorijasa3.php';
							}
							elseif($_GET['halaman']=="tambahpembayaran3")
							{
								include 'tambahpembayaran3.php';
							}
							elseif($_GET['halaman']=="tambahstatuspembayaran3")
							{
								include 'tambahstatuspembayaran3.php';
							}
							elseif($_GET['halaman']=="tambahstatuspengiriman3")
							{
								include 'tambahstatuspengiriman3.php';
							}
							elseif($_GET['halaman']=="tambahsistempengiriman3")
							{
								include 'tambahsistempengiriman3.php';
							}
							elseif($_GET['halaman']=="tambahpengiriman3")
							{
								include 'tambahpengiriman3.php';
							}
							elseif($_GET['halaman']=="tambahtagihan3")
							{
								include 'tambahtagihan3.php';
							}
							elseif($_GET['halaman']=="tambahtujuan3")
							{
								include 'tambahtujuan3.php';
							}
							elseif($_GET['halaman']=="hapusjasakirim3")
							{
								include 'hapusjasakirim3.php';
							}
							elseif($_GET['halaman']=="ubahbarang3")
							{
								include 'ubahbarang3.php';
							}
							elseif($_GET['halaman']=="ubahjasakirim3")
							{
								include 'ubahjasakirim3.php';
							}
							else if ($_GET['halaman']=="hapuspembayaran3")
							{
								include 'hapuspembayaran3.php';
							}
							else if ($_GET['halaman']=="ubahpembayaran3")
							{
								include 'ubahpembayaran3.php';
							}
							else if ($_GET['halaman']=="hapusjenisbarang3")
							{
								include 'hapusjenisbarang3.php';
							}
							else if ($_GET['halaman']=="ubahjenisbarang3")
							{
								include 'ubahjenisbarang3.php';
							}
							else if ($_GET['halaman']=="ubahpenjual3")
							{
								include 'ubahpenjual3.php';
							}
							else if ($_GET['halaman']=="hapuspenjual3")
							{
								include 'hapuspenjual3.php';
							}
							else if ($_GET['halaman']=="ubahpembeli3")
							{
								include 'ubahpembeli3.php';
							}
							else if ($_GET['halaman']=="hapuspembeli3")
							{
								include 'hapuspembeli3.php';
							}
							else if ($_GET['halaman']=="ubahkategorijasa3")
							{
								include 'ubahkategorijasa3.php';
							}
							else if ($_GET['halaman']=="hapuskategorijasa3")
							{
								include 'hapuskategorijasa3.php';
							}
							else if ($_GET['halaman']=="ubahtujuan3")
							{
								include 'ubahtujuan3.php';
							}
							else if ($_GET['halaman']=="searchtujuan3")
							{
								include 'searchtujuan3.php';
							}
							else if ($_GET['halaman']=="hapustujuan3")
							{
								include 'hapustujuan3.php';
							}
							else if ($_GET['halaman']=="ubahtagihan3")
							{
								include 'ubahtagihan3.php';
							}
							else if ($_GET['halaman']=="hapustagihan3")
							{
								include 'hapustagihan3.php';
							}
							else if ($_GET['halaman']=="ubahsistempengiriman3")
							{
								include 'ubahsistempengiriman3.php';
							}
							else if ($_GET['halaman']=="ubahpengiriman3")
							{
								include 'ubahpengiriman3.php';
							}
							else if ($_GET['halaman']=="ubahstatuspengiriman3")
							{
								include 'ubahstatuspengiriman3.php';
							}
							else if ($_GET['halaman']=="hapusstatuspengiriman3")
							{
								include 'hapusstatuspengiriman3.php';
							}
							else if ($_GET['halaman']=="ubahstatuspembayaran3")
							{
								include 'ubahstatuspembayaran3.php';
							}
							else if ($_GET['halaman']=="hapusstatuspembayaran3")
							{
								include 'hapusstatuspembayaran3.php';
							}
							else if ($_GET['halaman']=="hapusbarang3")
							{
								include 'hapusbarang3.php';
							}
							else if ($_GET['halaman']=="ubahnota3")
							{
								include 'ubahnota3.php';
							}
							else if ($_GET['halaman']=="hapusnota3")
							{
								include 'hapusnota3.php';
							}
							else if ($_GET['halaman']=="hapuspengiriman3")
							{
								include 'hapuspengiriman3.php';
							}
							else if ($_GET['halaman']=="hapussistempengiriman3")
							{
								include 'hapussistempengiriman3.php';
							}
							else if ($_GET['halaman']=="searchjenis3")
							{
								include 'searchjenis3.php';
							}
							else if ($_GET['halaman']=="searchjasakirim3")
							{
								include 'searchjasakirim3.php';
							}
							else if ($_GET['halaman']=="searchkategorijasa3")
							{
								include 'searchkategorijasa3.php';
							}
							else if ($_GET['halaman']=="searchpembayaran3")
							{
								include 'searchpembayaran3.php';
							}
							else if ($_GET['halaman']=="searchstatuspembayaran3")
							{
								include 'searchstatuspembayaran3.php';
							}
							else if ($_GET['halaman']=="searchpengiriman3")
							{
								include 'searchpengiriman3.php';
							}
							else if ($_GET['halaman']=="searchstatuspengiriman3")
							{
								include 'searchstatuspengiriman3.php';
							}
							else if ($_GET['halaman']=="searchsistempengiriman3")
							{
								include 'searchsistempengiriman3.php';
							}
							else if ($_GET['halaman']=="searchpembeli3")
							{
								include 'searchpembeli3.php';
							}
							else if ($_GET['halaman']=="searchpenjual3")
							{
								include 'searchpenjual3.php';
							}
							else if ($_GET['halaman']=="searchbarang3")
							{
								include 'searchbarang3.php';
							}
						}
						else
						{
							include 'dashboard3.php';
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