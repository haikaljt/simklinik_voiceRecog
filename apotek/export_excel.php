<?php
	$tglm = $_GET['tgl_mulai'];
    $tgls = $_GET['tgl_selesai'];
	// Fungsi header dengan mengirimkan raw data excel
	header("Content-type: application/vnd-ms-excel");
	 
	// Mendefinisikan nama file ekspor "hasil-export.xls"
	header("Content-Disposition: attachment; filename=matriks-export.xls");
	 
	// Tambahkan table
	include 'tabel_penjualan.php';
?>