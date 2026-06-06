<table class="table table-advance" id="table1">
        <thead>
          <tr>
              <th>No</th>
                <th>Waktu Pemeriksaan</th>
                <th>Nama</th>
                <th>Poli</th>
                <th>Penyakit</th>
                <th>Status</th>
                <th>Resep</th>
                <th>Obat</th>
                <th>Total Pembelian</th>
                
            </tr>
         </thead>
         <tbody>
            <?php
          include("conn.php");
      $ty=mysqli_query($conn,"select a.id_riwayat_pasien, a.waktu, b.nama_pasien, c.nama_poli, a.keluhan, a.tindakan, a.antrian_apotek, a.resep from riwayat_pasien as a, pasien as b, poli as c where a.id_pasien = b.id_pasien and a.poli = c.id_poli and a.waktu >= '$tglm' and a.waktu <= '$tgls' order by a.waktu desc");
      $y=1;
       while($dt=mysqli_fetch_array($ty))
      {
           $query_total = mysqli_query($conn,"select sum(a.jumlah*b.harga) from riwayat_obat_pasien as a, stok_obat as b where a.kode_obat = b.id_stok_obat and a.id_riwayat_pasien='$dt[0]'");
                $fetch_total = mysqli_fetch_array($query_total);


          if($dt[7]=='')
          {
              $btn = "btn-danger";
              $teks = "Tidak Ada Resep";
          }
          else
          {
              $btn = "btn-success";
              $teks = "Ada Resep";
          }

          
      ?>
            <tr>
              <td><?php echo $y; ?></td>
              <td><?php echo $dt[1]; ?></td>
              <td><?php echo $dt[2]; ?></td>
                <td><?php echo $dt[3]; ?></td>
                
              <td>
              <?php
                $query_penyakit = mysqli_query($conn,"select b.deskripsi from riwayat_penyakit_pasien as a, penyakit as b where a.kode_penyakit = b.kode_penyakit and a.id_riwayat_pasien = '$dt[0]'");
                while($fetch_penyakit = mysqli_fetch_array($query_penyakit))
                {
                    echo $fetch_penyakit[0]."<br>";
                }
              ?>
              </td>
                
                <td>
                
                
                <?php echo $teks; ?></td>
                 <td><?php echo $dt[7]; ?></td>

                <td><?php $query_obat = mysqli_query($conn, "select b.nama_obat, a.jumlah from riwayat_obat_pasien as a, stok_obat as b where a.kode_obat = b.id_stok_obat and a.id_riwayat_pasien = '$dt[0]'");
                       while($fetch_obat = mysqli_fetch_array($query_obat))
                       {
                          echo $fetch_obat[0]." (".$fetch_obat[1].")<br>";
                       }

                 ?>
                   

                 </td>
                 <td><?php echo $fetch_total[0]; ?></td>
                <td>
                
                
                
                
                 

            </tr>
            <?php
          $y++;
        }
      ?>
        </tbody>
    </table>