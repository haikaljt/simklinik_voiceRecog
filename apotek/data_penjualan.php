<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-book"></i> Data Penjualan</h1>
                        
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
                        <li>Data Penjualan
                        
                    </ul>
                </div>
            
                
                
                <div class="row-fluid">

 <?php
  include("conn.php");
  
  if(isset($_POST['inp']))
  {
    
    $tglm = $_POST['tgl_mulai'];
    $tgls = $_POST['tgl_selesai'];

    $query_jml = mysqli_query($conn,"select * from riwayat_pasien where waktu >= '$tglm' and waktu <= '$tgls'");
    $jml = mysqli_num_rows($query_jml);

    if($jml == 0)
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
?>
        <div class="box box-pink">
    <div class="box-title">
      <h3>Data Penjualan Tanggal <?php echo $tglm; ?> Sampai <?php echo $tgls; ?></h3>
    </div>
    <div class="box-content">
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
                <th>Pilihan</th>
            </tr>
         </thead>
         <tbody>
            <?php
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
                
                
                <a class="btn btn-small <?php echo $btn; ?> show-tooltip"><?php echo $teks; ?></a></td>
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
                
                
                <a class="btn btn-small btn-primary show-tooltip" title="Edit" href="#myModal12<?php echo $y; ?>" role="button" data-toggle="modal"><i class="icon-edit"></i> Detail</a></td>
                
                 <div id="myModal12<?php echo $y; ?>" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="myModalLabel">Data Pemeriksaan Pasien</h3>
              </div>
              <div class="modal-body">
              <form action="" method="post">
                
                <label><b>Nama Pasien</b></label>
                <label><?php echo $dt[2]; ?></label>
                <br>

                <label><b>Waktu Pemeriksaan</b></label>
                <label><?php echo $dt[1]; ?></label>
                <br>

                <label><b>Jenis Poli</b></label>
                <label><?php echo $dt[3]; ?></label>
                <br>

                <label><b>Keluhan</b></label>
                <label><?php echo $dt[4]; ?></label>
                <br>

                <label><b>Tindakan</b></label>
                <label><?php echo $dt[5]; ?></label>
                <br>

                <label><b>Resep</b></label>
                <label><?php echo $dt[7]; ?></label>
                <br>
                
              </div>
              <div class="modal-footer">
                <button class="btn btn-primary" data-dismiss="modal" aria-hidden="true">Close</button>
                
              </form>
              </div>
            </div>

            </tr>
            <?php
          $y++;
        }
      ?>
        </tbody>
    </table>
    </div>
    </div>
<?php
    }
  }
  elseif(isset($_POST['phj']))
  {
    $nk1=$_POST['nk1'];
    
    $id1=$_POST['id1'];
    
    
    $gh=mysqli_query($conn,"update jenis_pasien set nama_jenis_pasien='$nk1' where id_jenis_pasien='$id1'");
    if($gh)
    {
?>
    <div class="alert alert-success">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data jenis pasien telah berhasil diperbarui.
    </div>
<?php
    
    }
    else
    {
      echo "gagal";
    }
  }
  elseif(isset($_POST['phd']))
  {
    $id1=$_POST['id1'];
    
    
    $gh=mysqli_query($conn,"delete from jenis_pasien where id_jenis_pasien='$id1'");
    
    if($gh)
    {
?>
    
      <div class="alert alert-error">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data jenis pasien berhasil dihapus.
    </div>
<?php
    
    }
    else
    {
      echo "gagal";
    }
  }
 ?>  


  <div class="box box-red">
      <div class="box-title">
      <h3>Tanggal Penjualan</h3>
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
          <button type="submit" class="btn btn-primary" name="inp" value="inp"><i class="icon-ok"></i> Simpan</button>
        </div>
        </div>
    </form>
  </div>
    </div>
    
  
    
</div>
</div>

<div class="modal hide fade" id="mymodal">
            
</div>

<div class="modal hide fade" id="mymodal12">
            
</div>