<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-list-ul"></i> 5 Besar Tindakan</h1>
                        
                    </div>
                </div>
                <!-- END Page Title -->

                <!-- BEGIN Breadcrumb -->
                <div id="breadcrumbs">
                    <ul class="breadcrumb">
                        <li>
                            <i class="icon-home"></i>
                            <a href="home.php">Home</a>
                            <span class="divider"><i class="icon-angle-right"></i></span>
                        </li>
                        <li>5 Besar Tindakan
                        
                    </ul>
                </div>
 <?php
 	include("conn.php");
	
 ?>              
  <div class="box box-red">
      <div class="box-title">
      <h3>Tanggal Laporan</h3>
        </div>
    <div class="box-content">
    <form class="form-horizontal" method="post" enctype="multipart/form-data" action="">
      
      <div class="control-group">
                                      <label class="control-label">Tanggal Mulai</label>
                                      <div class="controls">
                                         <div class="input-append date date-picker" data-date="12-02-2012" data-date-format="yyyy-mm-dd" data-date-viewmode="years">
                                            <input class="date-picker" name="tgl_mulai" size="16" type="text" required/><span class="add-on"><i class="icon-calendar"></i></span>
                                         </div>
                                      </div>
                                   </div>
      <div class="control-group">
                                      <label class="control-label">Tanggal Selesai</label>
                                      <div class="controls">
                                         <div class="input-append date date-picker" data-date="12-02-2012" data-date-format="yyyy-mm-dd" data-date-viewmode="years">
                                            <input class="date-picker" name="tgl_selesai" size="16" type="text" required/><span class="add-on"><i class="icon-calendar"></i></span>
                                         </div>
                                      </div>
                                   </div>

      
        
        <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="inp" value="inp"><i class="icon-ok"></i> Proses</button>
        </div>
        </div>
    </form>
    </div>
  </div> 
 <?php
  $query_ty='';
  if(isset($_POST['inp']))
  {
    
    $tglm = $_POST['tgl_mulai'];
    $tgls = $_POST['tgl_selesai'];

    $dates = new DateTime($tgls);
    $tgl_akhir = $dates->format('d-m-Y');

    $datem = new DateTime($tglm);
    $tgl_awal = $datem->format('d-m-Y');

//    $query_jml = mysqli_query($conn,"select * from riwayat_pasien where waktu >= '$tglm' and waktu <= '$tgls'");
    $query_ty = mysqli_query($conn,"SELECT
tindakan_pasien.id_tindakan_pasien,
tindakan_pasien.id_tindakan,
tindakan_pasien.id_riwayat_pasien,
riwayat_pasien.waktu,
Count(tindakan_pasien.id_tindakan) AS jml,
tindakan.nama_tindakan
FROM
tindakan_pasien
INNER JOIN riwayat_pasien ON tindakan_pasien.id_riwayat_pasien = riwayat_pasien.id_riwayat_pasien
INNER JOIN tindakan ON tindakan_pasien.id_tindakan = tindakan.id_tindakan
WHERE
riwayat_pasien.waktu >= '$tglm' AND
riwayat_pasien.waktu <= '$tgls'
GROUP BY
tindakan_pasien.id_tindakan
ORDER BY
jml DESC
    
    ");
    $ty = mysqli_num_rows($query_ty);
  
?> 

                
                <div class="row-fluid">
	
    
    <div class="box box-pink">
    <div class="box-title">
    	<h3>Tabel 5 Besar Tindakan pada Tgl. <?php echo $tgl_awal." s/d ".$tgl_akhir;  ?></h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
        	<tr>
            	<th>No</th>
                <th>Tindakan</th>
                
                <th>Jumlah</th>
            </tr>
         </thead>
         <tbody>
            <?php
			// $ty=mysqli_query($conn,"SELECT DISTINCT(a.id_tindakan), b.nama_tindakan, COUNT(a.id_tindakan) as jml from tindakan_pasien as a, tindakan as b where a.id_tindakan = b.id_tindakan group by a.id_tindakan order by jml desc limit 5");
			$y=1;
			while($dt=mysqli_fetch_array($query_ty))
			{
			?>
            <tr>
            	<td><?php echo $y; ?></td>
                <td><?php echo $dt['nama_tindakan']; ?></td>
                <td><?php echo $dt['jml']; ?></td>
                
            </tr>
            <?php
					$y++;
				}
			?>
        </tbody>
    </table>
    </div>
    </div>
    
</div>
</div>

<?php
    if($ty == 0)
    {
?>
      <div class="alert alert-success">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Maaf !</strong> Data Kosong.
    </div>
<?php
    
    }
    else
    {

        //header("Location: export_excel.php?tgl_mulai=$tglm&&tgl_selesai=$tgls");

    }
  }

?>