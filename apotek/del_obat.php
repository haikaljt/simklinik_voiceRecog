<?php
	include("conn.php");
	$id=$_GET['id_obat'];
	$idp=$_GET['id_rp'];
	$query_data = mysqli_query($conn, "select * from riwayat_obat_pasien where id_riwayat_obat_pasien = '$id'");
	$fetch_data = mysqli_fetch_array($query_data);

	$query_obat = mysqli_query($conn,"select * from stok_obat where id_stok_obat = '$fetch_data[1]'");
	$fetch_obat = mysqli_fetch_array($query_obat);

	$query_baru = mysqli_query($conn,"update stok_obat set jumlah = ('$fetch_obat[4]'+'$fetch_data[2]') where id_stok_obat='$fetch_data[1]'");

	$fg=mysqli_query($conn,"delete from riwayat_obat_pasien where id_riwayat_obat_pasien='$id'") or die ("tetoott");

?>
<html>
<body>
<meta http-equiv="refresh" content="0;url=home.php?page=pembelian_pasien&&idp=<?php echo $idp; ?>" />

</body>
</html>