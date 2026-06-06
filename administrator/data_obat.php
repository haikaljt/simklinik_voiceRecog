<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-book"></i> Data Obat</h1>
                        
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
                        <li>Data Obat
                        
                    </ul>
                </div>
 <?php
 	include("conn.php");
	
?>             

 
                
                <div class="row-fluid">
    
    <div class="box box-pink">
    <div class="box-title">
    	<h3>Tabel Obat</h3>
    </div>
    <div class="box-content">
      <div class="btn-toolbar pull-right">
        <div class="btn-group">
        <!-- <a class="btn btn-circle show-tooltip" title="Print" href="#"><i class="icon-print"></i></a> -->
        <a class="btn btn-circle show-tooltip" title="Export to PDF" href="#" onClick="doExport('#table1',
                      {fileName: 'data_stok_obat',
                        type: 'pdf',
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {tableWidth: 'auto'}}});"><i class="icon-file-text"></i></a>
        <a class="btn btn-circle show-tooltip" title="Export to Excel" href="#" onClick="doExport('#table1',
                      {fileName: 'data_stok_obat',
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
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th>Harga</th>
                <th>Jumlah</th>
                
            </tr>
         </thead>
         <tbody>
            <?php
			$ty=mysqli_query($conn,"select * from stok_obat");
			$y=1;
			while($dt=mysqli_fetch_array($ty))
			{
			?>
            <tr>
            	<td><?php echo $y; ?></td>
                <td><?php echo $dt[1]; ?></td>
                <td><?php echo $dt[2]; ?></td>
                <td><?php echo $dt[3]; ?></td>
                <td><?php echo $dt[4]; ?></td>
                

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

