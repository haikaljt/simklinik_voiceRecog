 <table class="table table-advance" id="table1">
        <thead>
          <tr>
              <th>No</th>
                <th>Waktu Pemeriksaan</th>
                <th>Nama</th>
                <th>Poli</th>
                <th>Status</th>
                <th>Keluhan</th>
                <th>Tindakan</th>
                <th>Resep</th>
            </tr>
         </thead>
         <tbody>
            <?php
            include("conn.php");
            
      $ty=mysqli_query($conn,"select a.id_riwayat_pasien, a.waktu, b.nama_pasien, c.nama_poli, a.keluhan, a.tindakan, a.no_antrian, a.resep from riwayat_pasien as a, pasien as b, poli as c where a.id_pasien = b.id_pasien and a.poli = c.id_poli and a.waktu >= '$tglm' and a.waktu <= '$tgls' and a.poli = 4 order by a.waktu desc");
      $y=1;
       while($dt=mysqli_fetch_array($ty))
      {
          if($dt[5]=='')
          {
              $btn = "btn-danger";
              $teks = "Belum Diperiksa";
          }
          else
          {
              $btn = "btn-success";
              $teks = "Sudah Diperiksa";
          }
      ?>
            <tr>
              <td><?php echo $y; ?></td>
              <td><?php echo $dt[1]; ?></td>
              <td><?php echo $dt[2]; ?></td>
                <td><?php echo $dt[3]; ?></td>
                <td><?php echo $teks; ?></td>

                 <td><?php echo $dt[4]; ?></td>
              <td><?php echo $dt[5]; ?></td>
                <td><?php echo $dt[7]; ?></td>
                

            </tr>
            <?php
          $y++;
        }
      ?>
        </tbody>
    </table>