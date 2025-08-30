<h2><center> DETAIL TAGIHAN </center></h2>
<?php 
$ambill= $koneksi->query("SELECT * FROM faktur_rinci JOIN pengiriman 
						ON faktur_rinci.kode_pengiriman=pengiriman.kode_pengiriman 
						WHERE faktur_rinci.kode_faktur_rinci='$_GET[id]'");
$detaill = $ambill->fetch_assoc();
?>
<h2> DETAIL PEMBELIAN </h2>

<table class="table table-bordered"background="34.jpg">
	<thead>
		<tr>
			<th>NO</th>
			<th>Kode Faktur Rinci</th>
			<th>Kode Barang</th>
			<th>QTY</th>
			<th>Total Harga</th>
			<th>Edit</th>
		</tr>
	</thead>
	<tbody>
	<?php $nomor=1; ?>
			<?php $totalbelanja=0;?>

		<?php $ambil=$koneksi->query("SELECT*FROM transaksi_pembelian"); ?>
		<?php while($spech=$ambil->fetch_assoc()){ ?>
		<tr>
			<td><?php echo $nomor; ?></td>
			<td><?php echo $spech['kode_faktur_rinci']; ?></td>
			<td><?php echo $spech['kode_barang']; ?></td>
			<td><?php echo $spech['QTY']; ?></td>
			<td><?php echo $spech['sub_total']; ?></td>
			<td>
				<a href="" class="btn-danger btn">hapus</a>
				<a href="" class="btn-warning btn">ubah</a>
			</td>
		</tr>
				<?php $totalbelanja+=$spech['sub_total'];?>

		<?php $nomor++; ?>
		<?php } ?>
	</tbody>
	<tfoot>
				<tr>
					<th colspan="4"> Total Belanja</th>
					<th>Rp.<?php echo number_format( $totalbelanja)?>
				</tr>

			</tfoot>
</table>
<td>
	<a href="" class="btn-info btn">tambah</a>
</td>