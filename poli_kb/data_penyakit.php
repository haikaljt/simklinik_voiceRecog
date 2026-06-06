 <?php
    include("conn.php");
    $idp = $_GET['id'];
?>
 <div class="box box-pink">
    <div class="box-title">
    	<h3>Tabel Penyakit</h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
        	<tr>
            	<th>No</th>
                <th>Kode</th>
                <th>Penyakit</th>
                
                <th>Pilihan</th>
            </tr>
         </thead>
         <tbody>
            <?php
			$ty=mysqli_query($conn,"select b.deskripsi, a.id_riwayat_penyakit_pasien, a.id_riwayat_pasien, b.kode_penyakit from riwayat_penyakit_pasien as a, penyakit as b where a.kode_penyakit=b.kode_penyakit and a.id_riwayat_pasien='$idp'");
            
			$y=1;
			while($dt=mysqli_fetch_array($ty))
			{
			?>
            <tr>
            	<td><?php echo $y; ?></td>
                <td><?php echo $dt[3]; ?></td>
                <td><?php echo $dt[0]; ?></td>
                
                <td>
                
               
                <a class="btn btn-small btn-danger show-tooltip" href="del_penyakit.php?id_penyakit=<?php echo $dt[1]; ?>&&id_rp=<?php echo $dt[2]; ?>" title="Delete"><i class="icon-trash"></i></a></td>
            </tr>
            <?php
					$y++;
				}
			?>
            
        </tbody>

    </table>
    </div>
    </div>