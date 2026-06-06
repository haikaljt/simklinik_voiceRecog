<?php
	include("conn.php");
	$id=$_GET['id_tindakan_pasien'];
	$idp=$_GET['id_rp'];
	$fg=mysqli_query($conn,"delete from tindakan_pasien where id_tindakan_pasien='$id'") or die ("tetoott");

?>
<html>
<body>
<meta http-equiv="refresh" content="0;url=home.php?page=periksa_pasien&&idp=<?php echo $idp; ?>" />

</body>
</html>