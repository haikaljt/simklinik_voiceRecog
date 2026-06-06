<?php
	include("conn.php");

	$nmr=$_POST['nmr'];
	$irp = $_POST['irp'];
	$ket = $_POST['ket'];
	$jml = $_POST['jml'];

	$df=mysqli_query($conn,"select * from stok_obat where nama_obat='$nmr'");
	$hsl=mysqli_fetch_array($df);

	if($jml<=$hsl[4])
	{
		$mysqlstr = "INSERT INTO resep_obat VALUES ('','$irp','$hsl[0]','$ket','$jml');";
	    $mysqlq = mysqli_query($conn,$mysqlstr);
	    $query_update_stok = mysqli_query($conn,"UPDATE stok_obat set jumlah = ($hsl[4]-$jml) where id_stok_obat = '$hsl[0]'");
    	$data = '';
    	include_once('data_obat.php');
    }
    else
    {

    }

    die();
?>