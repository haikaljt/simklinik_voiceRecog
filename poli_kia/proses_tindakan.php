<?php
	include("conn.php");

	$nt=$_POST['nt'];
	$irp = $_POST['irp'];
	

	$df=mysqli_query($conn,"select * from tindakan where nama_tindakan='$nt'");
	$hsl=mysqli_fetch_array($df);
	

	$mysqlstr = "INSERT INTO tindakan_pasien VALUES ('','$hsl[0]','$irp');";
    $mysqlq = mysqli_query($conn,$mysqlstr);
    $data = '';
    include_once('data_tindakan.php');

    die();
?>