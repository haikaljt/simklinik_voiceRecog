<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-globe"></i> Antrian Apotek</h1>
                        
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
                        <li>Antrian Apotek
                        
                    </ul>
                </div>
            
                
                
                <div class="row-fluid">

 <?php
  include("conn.php");
  date_default_timezone_set('Asia/Jakarta');
    $hari_ini = date("Y-m-d");
    $hari = date("d-m-Y");
    $query_jml = mysqli_query($conn,"select * from riwayat_pasien where date(waktu) = '$hari_ini' and tindakan != ''");
    $jml = mysqli_num_rows($query_jml);

?>
        <div class="box box-pink">
    <div class="box-title">
      <h3>Antrian Apotek Tanggal <?php echo $hari; ?></h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
          <tr>
              <th>No Antrian</th>
                <th>Nama Pasien</th>
                <th>Waktu Datang</th>
                <th>Poli</th>
                <th>Status Resep</th>
                <th>Status Apotek</th>
                <th>Tindakan</th>
            </tr>
         </thead>
         <tbody>
            <?php
      $ty=mysqli_query($conn,"select a.antrian_apotek, a.waktu, b.nama_pasien, c.nama_poli, a.tindakan, b.id_pasien, a.id_riwayat_pasien, a.resep from riwayat_pasien as a, pasien as b, poli as c where a.id_pasien = b.id_pasien and a.poli = c.id_poli and date(waktu) = '$hari_ini' order by a.antrian_apotek");
      $y=1;
      while($dt=mysqli_fetch_array($ty))
      {
          $query_status = mysqli_query($conn,"select * from resep_obat where id_riwayat_pasien='$dt[6]'");
          $fetch_status = mysqli_num_rows($query_status);

          if($fetch_status==0)
          {
             
              $btn = "btn-danger";
              $teks = "Tidak Ada Resep";
          }
          else
          {
             

              $btn = "btn-success";
              $teks = "Ada Resep";
          }

          $query_status1 = mysqli_query($conn,"select * from riwayat_obat_pasien where id_riwayat_pasien='$dt[6]'");
          $fetch_status1 = mysqli_num_rows($query_status1);

          if($fetch_status1==0)
          {
               $btn1 = "btn-danger";
              $teks1 = "Belum Dilayani";

          }
          else
          {
               $btn1 = "btn-success";
              $teks1 = "Sudah Dilayani";
          }
      ?>
            <tr>
              <td><?php echo $dt[0]; ?></td>
              <td><?php echo $dt[2]; ?></td>
                <td><?php echo $dt[1]; ?></td>
                
              <td><?php echo $dt[3]; ?></td>
                
                <td>
                
                
                <a class="btn btn-small <?php echo $btn; ?> show-tooltip"><?php echo $teks; ?></a></td>

                <td>
                
                
                <a class="btn btn-small <?php echo $btn1; ?> show-tooltip"><?php echo $teks1; ?></a></td>

                <td>
                
                
                <a class="btn btn-small btn-primary show-tooltip" href="?page=pembelian_pasien&&idp=<?php echo $dt[6]; ?>">Pembelian</a></td>
                
            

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