<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-list-ul"></i> 10 Besar Penyakit</h1>
                        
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
                        <li>10 Besar Penyakit
                        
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
riwayat_penyakit_pasien.kode_penyakit,
riwayat_penyakit_pasien.id_riwayat_pasien,
riwayat_pasien.waktu,
Count(riwayat_penyakit_pasien.kode_penyakit) AS jml,
penyakit.deskripsi
FROM
riwayat_penyakit_pasien
INNER JOIN riwayat_pasien ON riwayat_penyakit_pasien.id_riwayat_pasien = riwayat_pasien.id_riwayat_pasien
INNER JOIN penyakit ON riwayat_penyakit_pasien.kode_penyakit = penyakit.kode_penyakit
WHERE
riwayat_pasien.waktu >= '$tglm' AND
riwayat_pasien.waktu <= '$tgls'
GROUP BY
riwayat_penyakit_pasien.kode_penyakit
order by jml desc limit 10
   
    ");
    $ty = mysqli_num_rows($query_ty);
  
?>                  
                <div class="row-fluid">
	
    
    <div class="box box-pink">
    <div class="box-title">
    	<h3>Tabel 10 Besar Penyakit pada Tgl. <?php echo $tgl_awal." s/d ".$tgl_akhir;  ?></h3>
    </div>
    <div class="box-content">
      <div class="btn-toolbar pull-right">
        <div class="btn-group">
        <!-- <a class="btn btn-circle show-tooltip" title="Print" href="#"><i class="icon-print"></i></a> -->
        <a class="btn btn-circle show-tooltip" title="Export to PDF" href="#" onClick="doExport('#table1',
                      {fileName: 'export_10_Besar_Penyakit',
                        type: 'pdf',
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {tableWidth: 'auto'}}});"><i class="icon-file-text"></i></a>
        <a class="btn btn-circle show-tooltip" title="Export to Excel" href="#" onClick="doExport('#table1',
                      {fileName: 'export_10_Besar_Penyakit',
                        type: 'xlsx',
                        });"><i class="icon-table"></i></a>
        </div>
      </div> 
<br/><br/>
<div class="clearfix"></div>
<div class="table-responsive" style="border:0">      
    <table class="table table-advance" id="table1">
        <thead>
        	<tr>
            	<th>No</th>
                <th>Kode Penyakit</th>
                <th>Deskripsi</th>
                
                <th>Jumlah Kasus</th>
            </tr>
         </thead>
         <tbody>
            <?php
			//$ty=mysqli_query($conn,"SELECT DISTINCT(a.kode_penyakit), b.deskripsi, COUNT(a.kode_penyakit) as jml from riwayat_penyakit_pasien as a, penyakit as b where a.kode_penyakit = b.kode_penyakit group by a.kode_penyakit order by jml desc limit 10");
			$y=1;
			while($dt=mysqli_fetch_array($query_ty))
			{
			?>
            <tr>
            	<td><?php echo $y; ?></td>
                <td><?php echo $dt['kode_penyakit']; ?></td>
                <td><?php echo $dt['deskripsi']; ?></td>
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