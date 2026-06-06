<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-list-ul"></i> Detail Data Pasien</h1>
                        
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
                        <li>Detail Data Pasien
                        
                    </ul>
                </div>
 <?php
 	include("conn.php");
?>	



  <div class="row-fluid">
	
    
    <div class="box box-pink">
    <div class="box-title">
    	<h3>Tabel Detail Pasien</h3>
    </div>
    <div class="box-content">
      <div class="btn-toolbar pull-right">
        <div class="btn-group">
        <!-- <a class="btn btn-circle show-tooltip" title="Print" href="#"><i class="icon-print"></i></a> -->
        <a class="btn btn-circle show-tooltip" title="Export to PDF" href="#" onClick="doExport('#table1',
                      {fileName: 'data_pasien',
                        type: 'pdf',
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {tableWidth: 'auto'}}});"><i class="icon-file-text"></i></a>
        <a class="btn btn-circle show-tooltip" title="Export to Excel" href="#" onClick="doExport('#table1',
                      {fileName: 'data_pasien',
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
                <th>No KTP</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Tempat Tanggal Lahir</th>
                <th>Tgl Daftar</th>
                <th>Jenis Pasien</th>
                <th>Jenis Kelamin</th>
                <th>Status</th>
                <th>Pekerjaan</th>
                <th>Pendidikan</th>
            </tr>
         </thead>
         <tbody>
            <?php
			$ty=mysqli_query($conn,"select a.id_pasien, a.status, a.pekerjaan, a.pendidikan, a.ktp, a.nama_pasien, a.alamat, a.tempat_lahir, DATE_FORMAT(a.tanggal_lahir, '%d-%m-%Y') as tgl_lhr, DATE_FORMAT(a.tanggal_daftar, '%d-%m-%Y') as tgl_daftar, b.nama_jenis_pasien, a.jenis_kelamin from pasien as a, jenis_pasien as b where a.id_jenis_pasien=b.id_jenis_pasien");
			$y=1;
			while($dt=mysqli_fetch_array($ty))
			{
          $query_jml_kunjungan = mysqli_query($conn,"select * from riwayat_pasien where id_pasien='$dt[0]'");
          $fetch_jml_kunjungan = mysqli_num_rows($query_jml_kunjungan);
			?>
            <tr>
            	<td><?php echo $y; ?></td>
                <td><?php echo $dt['ktp']; ?></td>
                <td><?php echo $dt['nama_pasien']; ?></td>
                <td><?php echo $dt['alamat']; ?></td>
                <td><?php echo $dt['tempat_lahir'].", ".$dt['tgl_lhr']; ?></td>
                <td><?php echo $dt['tgl_daftar']; ?></td>
                <td><?php echo $dt['nama_jenis_pasien']; ?></td>
               <td><?php echo $dt['jenis_kelamin']; ?></td>
                <td><?php echo $dt['status']; ?></td>
                <td><?php echo $dt['pekerjaan']; ?></td>
                <td><?php echo $dt['pendidikan']; ?></td>                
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

<div class="modal hide fade" id="mymodal">
            
</div>

<div class="modal hide fade" id="mymodal12">
            
</div>