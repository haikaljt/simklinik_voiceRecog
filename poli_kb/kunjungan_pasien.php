<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-list-ul"></i> Kunjungan Pasien</h1>
                        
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
                        <li>Kunjungan Pasien
                        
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

//    $query_jml = mysqli_query($conn,"select * from riwayat_pasien where waktu >= '$tglm' and waktu <= '$tgls'");
    $query_ty = mysqli_query($conn,"
    SELECT
DATE_FORMAT(riwayat_pasien.waktu, '%d-%m-%Y') AS tgl,
Count(riwayat_pasien.id_riwayat_pasien) AS jml,
poli.nama_poli
FROM
riwayat_pasien
INNER JOIN pasien ON riwayat_pasien.id_pasien = pasien.id_pasien
INNER JOIN poli ON riwayat_pasien.poli = poli.id_poli
WHERE
riwayat_pasien.waktu >= '$tglm' AND
riwayat_pasien.waktu <= '$tgls' AND
riwayat_pasien.poli = 4
GROUP BY
riwayat_pasien.poli,
date(riwayat_pasien.waktu)
ORDER BY date(riwayat_pasien.waktu)
");
    $ty = mysqli_num_rows($query_ty);
  
?>    
  <div class="row-fluid">
    <div class="box box-pink">
    <div class="box-title">
      <h3>Rekapitulasi Tabel Kunjungan Pasien</h3>
    </div>
    <div class="box-content">
      <div class="btn-toolbar pull-right">
        <div class="btn-group">
        <!-- <a class="btn btn-circle show-tooltip" title="Print" href="#"><i class="icon-print"></i></a> -->
        <a class="btn btn-circle show-tooltip" title="Export to PDF" href="#" onClick="doExport('#table2',
                      {fileName: 'export_kunjungan_pasien',
                        type: 'pdf',
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {tableWidth: 'auto'}}});"><i class="icon-file-text"></i></a>
        <a class="btn btn-circle show-tooltip" title="Export to Excel" href="#" onClick="doExport('#table2',
                      {fileName: 'export_kunjungan_pasien',
                        type: 'xlsx',
                        });"><i class="icon-table"></i></a>
        </div>
      </div> 
<br/><br/>
<div class="clearfix"></div>
<div class="table-responsive" style="border:0">

<table class="table table-advance" id="table2" data-tableexport-value="export title">
<!-- <table id="countries" class="table-striped"> -->
<caption>LAPORAN DATA KUNJUNGAN PASIEN</caption>  
        <thead>
          <tr>
              <th>No</th>
                <th>Poli</th>
                <th>Tgl.</th>
<!--                 <th>Umum</th>
                <th>BPJS</th> -->
                <th>Jumlah</th>
            </tr>
         </thead>
         <tbody>
            <?php
            $y=1;
            $total_pi=0;
      while($dt=mysqli_fetch_array($query_ty))
      {
        $total_pi += $dt['jml'];      
      ?>
            <tr>
              <td><?php echo $y; ?></td>
                <td><?php echo $dt['nama_poli']; ?></td>
                <td><?php echo $dt['tgl']; ?></td>
<!--                 <td><?php echo $dt['jml']; ?></td>
                <td><?php echo $dt['jml']; ?></td> -->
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
<div class="row-fluid">
    <div class="box box-black">
    <div class="box-title">
      <h3>Total Kunjungan Pasien pada Tgl. <?php echo $tglm." s/d ".$tgls." = ".$total_pi." transaksi";  ?></h3>
    </div>
    </div>
    
</div>

<?php
//detail tabel kunjungan

    $query_ty = mysqli_query($conn,"
    SELECT
riwayat_pasien.id_pasien,
pasien.nama_pasien,
poli.nama_poli,
riwayat_pasien.keluhan,
riwayat_pasien.tindakan,
riwayat_pasien.resep,
riwayat_pasien.waktu,
riwayat_pasien.tinggi_badan,
riwayat_pasien.berat_badan,
riwayat_pasien.tekanan_darah,
riwayat_pasien.nadi,
riwayat_pasien.suhu,
riwayat_pasien.napas,
riwayat_pasien.alergi_obat,
riwayat_pasien.alergi_makanan,
riwayat_pasien.riwayat_penyakit,
riwayat_pasien.Golongan_Darah,
riwayat_pasien.Occulsi,
riwayat_pasien.torus_palatinus,
riwayat_pasien.palatum,
riwayat_pasien.supermumerary,
riwayat_pasien.diastema,
riwayat_pasien.gigi_anomali,
riwayat_pasien.cara_kb,
riwayat_pasien.haid_terakhir,
riwayat_pasien.dugaan_hamil,
riwayat_pasien.jumlah_gpa,
riwayat_pasien.menyusui,
riwayat_pasien.diagnosis,
riwayat_pasien.kesehatan_ibu,
riwayat_pasien.umur_kehamilan,
riwayat_pasien.tinggi_fundus,
riwayat_pasien.partus,
riwayat_pasien.abortus
FROM
riwayat_pasien
INNER JOIN pasien ON riwayat_pasien.id_pasien = pasien.id_pasien
INNER JOIN poli ON riwayat_pasien.poli = poli.id_poli
WHERE
riwayat_pasien.waktu >= '$tglm' AND
riwayat_pasien.waktu <= '$tgls' AND
riwayat_pasien.poli = 4
ORDER BY
date(riwayat_pasien.waktu) ASC,
riwayat_pasien.poli ASC
");
    $ty = mysqli_num_rows($query_ty);
  
?>    
  <div class="row-fluid">
    <div class="box box-blue">
    <div class="box-title">
      <h3>Detail Tabel Kunjungan Pasien</h3>
    </div>
    <div class="box-content">
      <div class="btn-toolbar pull-right">
        <div class="btn-group">
        <!-- <a class="btn btn-circle show-tooltip" title="Print" href="#"><i class="icon-print"></i></a> -->
        <a class="btn btn-circle show-tooltip" title="Export to PDF" href="#" onClick="doExport('#table1',
                      {fileName: 'export_detail_kunjungan_pasien',
                        type: 'pdf',
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {tableWidth: 'auto'}}});"><i class="icon-file-text"></i></a>
        <a class="btn btn-circle show-tooltip" title="Export to Excel" href="#" onClick="doExport('#table1',
                      {fileName: 'export_detail_kunjungan_pasien',
                        type: 'xlsx',
                        });"><i class="icon-table"></i></a>
        </div>
      </div> 
<br/><br/>
<div class="clearfix"></div>
<div class="table-responsive" style="border:0">

<table class="table table-advance" id="table1" data-tableexport-value="export title">
<!-- <table id="countries" class="table-striped"> -->
<caption>LAPORAN DETAIL DATA KUNJUNGAN PASIEN</caption>  
        <thead>
          <tr>
              <th>No</th>
                <th>Poli</th>
                <th>Tgl.</th>
                <th>Nama Pasien</th>
                <th>Keluhan</th>
                <th>Tindakan</th>
                <th>Resep</th>
                <th>tinggi_badan</th>
                <th>berat_badan</th>
                <th>tekanan_darah</th>
                <th>nadi</th>
                <th>alergi_obat</th>
                <th>alergi_makanan</th>
                <th>riwayat_penyakit</th>
                <th>Golongan_Darah</th>
            </tr>
         </thead>
         <tbody>
            <?php
            $y=1;
            $total_pi=0;
      while($dt=mysqli_fetch_array($query_ty))
      {
        //$total_pi += $dt['jml'];      
      ?>
            <tr>
              <td><?php echo $y; ?></td>
                <td><?php echo $dt['nama_poli']; ?></td>
                <td><?php echo $dt['waktu']; ?></td>
                <td><?php echo $dt['nama_pasien']; ?></td>
                <td><?php echo $dt['keluhan']; ?></td>    
                <td><?php echo $dt['tindakan']; ?></td>    
                <td><?php echo $dt['resep']; ?></td>    
                <td><?php echo $dt['tinggi_badan']; ?></td>    
                <td><?php echo $dt['berat_badan']; ?></td>    
                <td><?php echo $dt['tekanan_darah']; ?></td>    
                <td><?php echo $dt['nadi']; ?></td>    
                <td><?php echo $dt['alergi_obat']; ?></td>    
                <td><?php echo $dt['alergi_makanan']; ?></td>    
                <td><?php echo $dt['riwayat_penyakit']; ?></td>    
                <td><?php echo $dt['Golongan_Darah']; ?></td>    
                           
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



<!--                 <div class="row-fluid">
	
    
    <div class="box box-pink">
    <div class="box-title">
    	<h3>Tabel Rekap Seluruh Kunjungan Pasien</h3>
    </div>
    <div class="box-content"> -->
                                 
           

<!--     <table class="table table-advance display" id="table2" data-show-export="true" data-export-types="['excel', 'doc']" data-pagination="true" data-search="true" style="width:100%">
        <thead>
        	<tr>
            	<th>No</th>
                <th>Poli</th>
                <th>Umum</th>
                <th>BPJS</th>
                <th>Jumlah</th>
            </tr>
         </thead>
         <tbody>
            
            <tr>
            	<td>1</td>
                <td>Poli Umum</td>
                <td>
                <?php 
                    $query_pu_umum = mysqli_query($conn,"SELECT count(a.id_riwayat_pasien) as jml FROM `riwayat_pasien` as a, pasien as b WHERE a.id_pasien = b.id_pasien and b.id_jenis_pasien = 1 and a.poli = 1");
                    $fetch_pu_umum = mysqli_fetch_array($query_pu_umum);
                    echo $fetch_pu_umum[0];
                ?>
                </td>
                <td>
                <?php 
                    $query_pu_bpjs = mysqli_query($conn,"SELECT count(a.id_riwayat_pasien) as jml FROM `riwayat_pasien` as a, pasien as b WHERE a.id_pasien = b.id_pasien and b.id_jenis_pasien = 2 and a.poli = 1");
                    $fetch_pu_bpjs = mysqli_fetch_array($query_pu_bpjs);
                    echo $fetch_pu_bpjs[0];
                ?>
                </td>

                <td><?php $total_pu = $fetch_pu_umum[0] + $fetch_pu_bpjs[0]; echo $total_pu; ?></td>
                
            </tr>

            <tr>
                <td>2</td>
                <td>Poli Gigi</td>
                <td>
                <?php 
                    $query_pg_umum = mysqli_query($conn,"SELECT count(a.id_riwayat_pasien) as jml FROM `riwayat_pasien` as a, pasien as b WHERE a.id_pasien = b.id_pasien and b.id_jenis_pasien = 1 and a.poli = 2");
                    $fetch_pg_umum = mysqli_fetch_array($query_pg_umum);
                    echo $fetch_pg_umum[0];
                ?>
                </td>
                <td>
                <?php 
                    $query_pg_bpjs = mysqli_query($conn,"SELECT count(a.id_riwayat_pasien) as jml FROM `riwayat_pasien` as a, pasien as b WHERE a.id_pasien = b.id_pasien and b.id_jenis_pasien = 2 and a.poli = 2");
                    $fetch_pg_bpjs = mysqli_fetch_array($query_pg_bpjs);
                    echo $fetch_pg_bpjs[0];
                ?>
                </td>

                <td><?php $total_pg = $fetch_pg_umum[0] + $fetch_pg_bpjs[0]; echo $total_pg; ?></td>
                
            </tr>

            <tr>
                <td>3</td>
                <td>Poli P2</td>
                <td>
                <?php 
                    $query_pp_umum = mysqli_query($conn,"SELECT count(a.id_riwayat_pasien) as jml FROM `riwayat_pasien` as a, pasien as b WHERE a.id_pasien = b.id_pasien and b.id_jenis_pasien = 1 and a.poli = 3");
                    $fetch_pp_umum = mysqli_fetch_array($query_pp_umum);
                    echo $fetch_pp_umum[0];
                ?>
                </td>
                <td>
                <?php 
                    $query_pp_bpjs = mysqli_query($conn,"SELECT count(a.id_riwayat_pasien) as jml FROM `riwayat_pasien` as a, pasien as b WHERE a.id_pasien = b.id_pasien and b.id_jenis_pasien = 2 and a.poli = 3");
                    $fetch_pp_bpjs = mysqli_fetch_array($query_pp_bpjs);
                    echo $fetch_pp_bpjs[0];
                ?>
                </td>

                <td><?php $total_pp = $fetch_pp_umum[0] + $fetch_pp_bpjs[0]; echo $total_pp; ?></td>
                
            </tr>

            <tr>
                <td>4</td>
                <td>Poli KB</td>
                <td>
                <?php 
                    $query_pk_umum = mysqli_query($conn,"SELECT count(a.id_riwayat_pasien) as jml FROM `riwayat_pasien` as a, pasien as b WHERE a.id_pasien = b.id_pasien and b.id_jenis_pasien = 1 and a.poli = 4");
                    $fetch_pk_umum = mysqli_fetch_array($query_pk_umum);
                    echo $fetch_pk_umum[0];
                ?>
                </td>
                <td>
                <?php 
                    $query_pk_bpjs = mysqli_query($conn,"SELECT count(a.id_riwayat_pasien) as jml FROM `riwayat_pasien` as a, pasien as b WHERE a.id_pasien = b.id_pasien and b.id_jenis_pasien = 2 and a.poli = 4");
                    $fetch_pk_bpjs = mysqli_fetch_array($query_pk_bpjs);
                    echo $fetch_pk_bpjs[0];
                ?>
                </td>

                <td><?php $total_pk = $fetch_pk_umum[0] + $fetch_pk_bpjs[0]; echo $total_pk; ?></td>
                
            </tr>

            <tr>
                <td>5</td>
                <td>Poli KIA</td>
                <td>
                <?php 
                    $query_pi_umum = mysqli_query($conn,"SELECT count(a.id_riwayat_pasien) as jml FROM `riwayat_pasien` as a, pasien as b WHERE a.id_pasien = b.id_pasien and b.id_jenis_pasien = 1 and a.poli = 5");
                    $fetch_pi_umum = mysqli_fetch_array($query_pi_umum);
                    echo $fetch_pi_umum[0];
                ?>
                </td>
                <td>
                <?php 
                    $query_pi_bpjs = mysqli_query($conn,"SELECT count(a.id_riwayat_pasien) as jml FROM `riwayat_pasien` as a, pasien as b WHERE a.id_pasien = b.id_pasien and b.id_jenis_pasien = 2 and a.poli = 5");
                    $fetch_pi_bpjs = mysqli_fetch_array($query_pi_bpjs);
                    echo $fetch_pi_bpjs[0];
                ?>
                </td>

                <td><?php $total_pi = $fetch_pi_umum[0] + $fetch_pi_bpjs[0]; echo $total_pi; ?></td>
                
            </tr>
          
        </tbody>
    </table> -->
    
    </div>
    
</div>
</div>


<!-- <link href="https://cdn.datatables.net/1.10.12/css/jquery.dataTables.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/buttons/1.2.2/css/buttons.dataTables.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.4.2/js/buttons.html5.min.js"></script> -->

        <!-- <script src="https://code.jquery.com/jquery-3.3.1.js"></script> -->
<!--         <script type="text/javascript" src="assets/DataTables/jQuery-1.12.4/jquery-1.12.4.js"></script>
        <script type="text/javascript" src="assets/DataTables/DataTables-1.10.18/js/jquery.dataTables.js"></script>
        <script src="assets/DataTables/JSZip-2.5.0/jszip.min.js"></script>        
        <script type="text/javascript" src="assets/DataTables/Buttons-1.5.4/js/dataTables.buttons.js"></script>
        <script type="text/javascript" src="assets/DataTables/pdfmake-0.1.36/pdfmake.min.js"></script>
        <script type="text/javascript" src="assets/DataTables/pdfmake-0.1.36/vfs_fonts.js"></script>
        <script type="text/javascript" src="assets/DataTables/Buttons-1.5.4/js/buttons.html5.min.js"></script> -->
                


<!-- $("#table1").dataTable({aLengthMenu:[[10,15,25,50,100,-1],[10,15,25,50,100,"All"]],iDisplayLength:10,oLanguage:{sLengthMenu:"_MENU_ Records per page",sInfo:"_START_ - _END_ of _TOTAL_",sInfoEmpty:"0 - 0 of 0",oPaginate:{sPrevious:"Prev",sNext:"Next"}},aoColumnDefs:[{bSortable:false,aTargets:[0]}]}) -->