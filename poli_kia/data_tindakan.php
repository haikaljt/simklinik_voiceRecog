 <?php
    include("conn.php");
    $idp = $_GET['id'];
?>
 <div class="box box-pink">
    <div class="box-title">
    	<h3>Tabel Tindakan</h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
        	<tr>
            	<th>No</th>
                <th>Tindakan</th>
                <th>Pilihan</th>
            </tr>
         </thead>
         <tbody>
            <?php
			$ty=mysqli_query($conn,"select b.nama_tindakan, a.id_tindakan_pasien, a.id_riwayat_pasien, b.id_tindakan from tindakan_pasien as a, tindakan as b where a.id_tindakan=b.id_tindakan and a.id_riwayat_pasien='$idp'");
            
			$y=1;
			while($dt=mysqli_fetch_array($ty))
			{
			?>
            <tr>
            	<td><?php echo $y; ?></td>
              
                <td><?php echo $dt[0]; ?></td>
             
                
                <td>
                
               
                <a class="btn btn-small btn-danger show-tooltip" href="del_tindakan.php?id_tindakan_pasien=<?php echo $dt[1]; ?>&&id_rp=<?php echo $dt[2]; ?>" title="Delete"><i class="icon-trash"></i></a></td>
            </tr>
            <?php
					$y++;
				}
			?>
            
        </tbody>

    </table>
    </div>
    </div>