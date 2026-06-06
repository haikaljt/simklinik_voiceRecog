 <?php
    include("conn.php");
    $idp = $_GET['id'];
?>
 <div class="box box-pink">
    <div class="box-title">
    	<h3>Tabel Pembelian Obat</h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
        	<tr>
            	<th>No</th>
                <th>Obat</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total</th>
                <th>Pilihan</th>
            </tr>
         </thead>
         <tbody>
            <?php
			$ty=mysqli_query($conn,"select b.nama_obat, b.harga, a.id_riwayat_obat_pasien, a.id_riwayat_pasien, a.jumlah from riwayat_obat_pasien as a, stok_obat as b where a.kode_obat=b.id_stok_obat and a.id_riwayat_pasien='$idp'");
            
			$y=1;
			while($dt=mysqli_fetch_array($ty))
			{
			?>
            <tr>
            	<td><?php echo $y; ?></td>
                <td><?php echo $dt[0]; ?></td>
                <td><?php echo $dt[4]; ?></td>
                <td><?php echo $dt[1]; ?></td>
                <td><?php echo ($dt[1]*$dt[4]); ?></td>
                <td>
                
               
                <a class="btn btn-small btn-danger show-tooltip" href="del_obat.php?id_obat=<?php echo $dt[2]; ?>&&id_rp=<?php echo $dt[3]; ?>" title="Delete"><i class="icon-trash"></i></a></td>
            </tr>
            <?php
					$y++;
				}
                $query_total = mysqli_query($conn,"select sum(a.jumlah*b.harga) from riwayat_obat_pasien as a, stok_obat as b where a.kode_obat = b.id_stok_obat and a.id_riwayat_pasien='$idp'");
                $fetch_total = mysqli_fetch_array($query_total);
			?>
            <tr>
                <th></th>
                <th>Total Keseluruhan</th>
                <th></th>
                <th></th>
                <th><?php echo $fetch_total[0]; ?></th>
                <th></th>
            </tr>
        </tbody>

    </table>
    </div>
    </div>