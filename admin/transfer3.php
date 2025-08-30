<?php
include 'koneksi.php'; 
if(isset($_POST['ubah']))
{
    $id_nota = $_POST['dulu'];
	$transfer= $_POST['transfer'];
	$hasil=$koneksi->query("UPDATE `faktur_rinci` SET `kode_status_transfer` = '$transfer' WHERE `faktur_rinci`.`kode_faktur` = ' $id_nota'; ");
	echo "<script>alert('Status Transfer Sukses Diupdate');</script>";
	echo "<script>location='index2.php?halaman=faktur2';</script>";

}?>