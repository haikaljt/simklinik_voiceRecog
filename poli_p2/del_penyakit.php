<?php
	include("conn.php");
	$id=$_GET['id_penyakit'];
	$idp=$_GET['id_rp'];
	$fg=mysqli_query($conn,"delete from riwayat_penyakit_pasien where id_riwayat_penyakit_pasien='$id'") or die ("tetoott");

?>
<html>
<body>
<meta http-equiv="refresh" content="0;url=home.php?page=periksa_pasien&&idp=<?php echo $idp; ?>" />

</body>
</html>