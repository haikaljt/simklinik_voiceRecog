 <?php
    include("conn.php");
    $idp = $_GET['id'];
?>
 <div class="box box-pink">
    <div class="box-title">
    	<h3>Tabel Resep</h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
        	<tr>
            	<th>No</th>
                <th>Kode</th>
                <th>Nama Obat</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Pilihan</th>
            </tr>
         </thead>
         <tbody>
            <?php
			$ty=mysqli_query($conn,"select b.nama_obat, a.id_resep_obat, a.id_riwayat_pasien, b.kode_obat, a.keterangan, a.jumlah from resep_obat as a, stok_obat as b where a.id_stok_obat=b.id_stok_obat and a.id_riwayat_pasien='$idp'");
            
			$y=1;
			while($dt=mysqli_fetch_array($ty))
			{
			?>
            <tr>
            	<td><?php echo $y; ?></td>
                <td><?php echo $dt[3]; ?></td>
                <td><?php echo $dt[0]; ?></td>
                <td><?php echo $dt[5]; ?></td>
                <td><?php echo $dt[4]; ?></td>
                
                <td>
                
               
                <a class="btn btn-small btn-danger show-tooltip" href="del_resep.php?id_resep_obat=<?php echo $dt[1]; ?>&&id_rp=<?php echo $dt[2]; ?>" title="Delete"><i class="icon-trash"></i></a></td>
            </tr>
            <?php
					$y++;
				}
			?>
            
        </tbody>

    </table>
    </div>
    </div>