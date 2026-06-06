<?php
	include("conn.php");

	$nm=$_POST['nm'];
	$irp = $_POST['irp'];

	$df=mysqli_query($conn,"select * from penyakit where deskripsi='$nm'");
	$hsl=mysqli_fetch_array($df);
	

	$mysqlstr = "INSERT INTO riwayat_penyakit_pasien VALUES ('','$hsl[0]','$irp');";
    $mysqlq = mysqli_query($conn,$mysqlstr);
    $data = '';
    include_once('data_penyakit.php');

    die();
?>