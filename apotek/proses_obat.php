<?php
	include("conn.php");

	$nm=$_POST['nm'];
	$irp = $_POST['irp'];
	$jml = $_POST['jml'];

	$df=mysqli_query($conn,"select * from stok_obat where nama_obat='$nm'");
	$hsl=mysqli_fetch_array($df);

	if($jml<=$hsl[4])
	{
		$mysqlstr = "INSERT INTO riwayat_obat_pasien VALUES ('','$hsl[0]','$jml','$irp');";
	    $mysqlq = mysqli_query($conn,$mysqlstr);
	    $query_update_stok = mysqli_query($conn,"UPDATE stok_obat set jumlah = ($hsl[4]-$jml) where id_stok_obat = '$hsl[0]'");
	    $data = 'Data Berhasil';
	    include_once('data_apotek.php');
	}
	else
	{
		$data = 'Data Tidak Berhasil';
	}

    die();
?>
