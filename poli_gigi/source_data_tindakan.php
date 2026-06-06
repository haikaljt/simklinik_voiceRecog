<?php
//connect to your database
  include("conn.php");
//harus selalu gunakan variabel term saat memakai autocomplete,
//jika variable term tidak bisa, gunakan variabel q
$term = trim(strip_tags($_GET['term']));
 
$qstring = "SELECT * FROM tindakan WHERE nama_tindakan LIKE '%".$term."%' or id_tindakan LIKE '%".$term."%'";
//query database untuk mengecek tabel Country 
$result = mysqli_query($conn,$qstring);
 
while ($row = mysqli_fetch_array($result))
{
    $row['value']=htmlentities(stripslashes($row[1]));
    $row['id']=(int)$row[0];
//buat array yang nantinya akan di konversi ke json
    $row_set[] = $row;
}
//data hasil query yang dikirim kembali dalam format json
echo json_encode($row_set);
?>