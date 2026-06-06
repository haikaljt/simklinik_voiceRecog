<?php
  
    include("conn.php");

    $idp = $_GET['idp'];

    $query_riwayat_pasien = mysqli_query($conn,"select * from riwayat_pasien where id_riwayat_pasien='$idp'");
    $fetch_rp = mysqli_fetch_array($query_riwayat_pasien);

    $query_pasien = mysqli_query($conn,"select * from pasien where id_pasien='$fetch_rp[6]'");
    $fetch_pasien =mysqli_fetch_array($query_pasien);

 ?>


 <script type="text/javascript" src="../administrator/assets/jquery/jquery-1.10.1.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#result').load("data_penyakit.php?id=<?php echo $idp; ?>");
    $('#myForm').submit(function() {
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                $('#result').load("data_penyakit.php?id=<?php echo $idp; ?>");
                document.getElementById("negara").value = "";
            }
        })
        return false;
    });
})
</script>

<link rel="stylesheet" href="../js/jquery-ui.css">
<script src="../js/jquery1-8-3.js"></script>
<script src="../js/jquery-ui.js"></script>
<script type="text/javascript">
 
/*autocomplete muncul setelah user mengetikan minimal2 karakter */
    $(function() {  
        $( "#negara" ).autocomplete({
         source: "sourcedata.php",  
           minLength:2, 
        });
    });
    </script>




<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-user"></i> <?php echo $fetch_pasien[2]; ?></h1>
                        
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
                        <li>Antrian
                        
                    </ul>
                </div>
            
                
                
                <div class="row-fluid">

 <?php

    $hari_ini = date("Y-m-d");
    $hari = date("d-m-Y");
    $tgl_skrg = date("Y-m-d");
    
    if(isset($_POST['inp']))
    {   $na=$_POST['na'];
        $ni=$_POST['ni'];
        $anak=$_POST['anak'];
        $tb=$_POST['tb'];
        $bb=$_POST['bb'];
        $td=$_POST['td'];
        $nadi=$_POST['nadi'];
        $suhu=$_POST['suhu'];
        $pernapasan=$_POST['pernapasan'];
        $dg = $_POST['dg'];
        $tindakan = $_POST['tindakan'];
        $resep = $_POST['resep'];
        $nasehat = $_POST['nasehat'];

        
        $antrian_apotek = mysqli_query($conn,"select * from riwayat_pasien where date(waktu) = '$tgl_skrg' and antrian_apotek > 0");
        $fetch_antrian_apotek = mysqli_num_rows($antrian_apotek);
        $no_antrian_apotek = $fetch_antrian_apotek + 1; 

        $query_tindakan = mysqli_query($conn,"insert riwayat_pasien set  nama_ayah='$na' ,nama_ibu='$ni', anak_ke='$anak', tinggi_badan='$tb', berat_badan='$bb',tekanan_darah='$td', nadi='$nadi', suhu='$suhu', pernapasan='$pernapasan', diagnosa='$dg', tindakan='$tindakan',resep='$resep',nasihat='$nasehat', id_pegawai='$fetch_pegawai[0]', antrian_apotek='$no_antrian_apotek' where id_riwayat_pasien='$idp'");
        if($query_tindakan)
        {
    ?>
        <div class="alert alert-success" style="margin-left:30%; margin-right:30%; font-size: 20px;">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data pemeriksaan selesai diperbarui.
    </div>
    <?php
        }
    }

?>

<div class="box box-red">
      <div class="box-title">
      <h3>Data Pasien</h3>
        </div>
    <div class="box-content">
    <form class="form-horizontal" method="post" enctype="multipart/form-data" action="">

     <div class="control-group">
        <label class="control-label">Nama Ayah </label>
        <div class="controls">
          <input type="text" name="na" class="input-xxlarge" value="<?php echo $fetch_rp[1]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Nama Ibu </label>
        <div class="controls">
          <input type="text" name="ni" class="input-xxlarge" value="<?php echo $fetch_rp[2]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Anak ke </label>
        <div class="controls">
          <input type="text" name="anak" class="input-xxlarge" value="<?php echo $fetch_rp[3]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Tinggi Badan (cm) </label>
        <div class="controls">
          <input type="text" name="tb" class="input-xxlarge" value="<?php echo $fetch_rp[4]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Berat Badan (kg) </label>
        <div class="controls">
          <input type="text" name="bb" class="input-xxlarge" value="<?php echo $fetch_rp[5]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Tekanan Darah (mm/Hg) </label>
        <div class="controls">
          <input type="text" name="td" class="input-xxlarge" value="<?php echo $fetch_rp[6]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Nadi (menit) </label>
        <div class="controls">
          <input type="text" name="nadi" class="input-xxlarge" value="<?php echo $fetch_rp[7]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Suhu (Celcius) </label>
        <div class="controls">
          <input type="text" name="suhu" class="input-xxlarge" value="<?php echo $fetch_rp[8]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Pernapasan (menit) </label>
        <div class="controls">
          <input type="text" name="pernapasan" class="input-xxlarge" value="<?php echo $fetch_rp[9]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Diagnosa</label>
        <div class="controls">
          <textarea name="dg" class="input-xlarge"><?php echo $fetch_rp[10]; ?></textarea>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'dg' );
          </script>
        </div>
      </div>

       <div class="control-group">
        <label class="control-label">Tindakan</label>
        <div class="controls">
          <textarea name="tindakan" class="input-xlarge"><?php echo $fetch_rp[11]; ?></textarea>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'tindakan' );
          </script>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Resep</label>
        <div class="controls">
          <textarea name="resep" class="input-xlarge"><?php echo $fetch_rp[12]; ?></textarea>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'resep' );
          </script>
        </div>
      </div>

           <div class="control-group">
        <label class="control-label">Nasehat</label>
        <div class="controls">
          <textarea name="nasehat" class="input-xlarge"><?php echo $fetch_rp[13]; ?></textarea>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'nasehat' );
          </script>
        </div>
      </div>
  
        <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="inp" value="inp"><i class="icon-ok"></i> Simpan</button>
        </div>
        </div>
    </form>

    <br>

<div id="result" ></div>

    <form id="myForm" class="form-horizontal" method="post" action="proses_penyakit.php">
      <div class="control-group">
        <label class="control-label">Nama Penyakit </label>
        <div class="controls ui-widget">
          <input type="text" id="negara" name="nm" class="input-xxlarge" required/>
          <input type="hidden" name="irp" value="<?php echo $idp; ?>">
        </div>
      </div>


        
        <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary"><i class="icon-ok"></i> Tambahkan</button>
          <!--a class="btn btn-info" target="_blank" href="struk.php?total=<?php echo $hjm1[0]; ?>"><i class="icon-print"></i> Cetak Struk </a-->
        </div>
        </div>
    </form>

  </div>
    </div>

    


        <div class="box box-pink">
    <div class="box-title">
      <h3>Data Pemeriksaan Pasien <?php echo $fetch_pasien[2]; ?></h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
          <tr>
              <th>No</th>
                <th>Waktu Pemeriksaan</th>
                <th>Poli</th>
                <th>Dokter / Perawat</th>
                <th>Status</th>
                
                <th>Pilihan</th>
            </tr>
         </thead>
         <tbody>
            <?php
      $ty=mysqli_query($conn,"select a.id_riwayat_pasien, a.waktu, b.nama_pasien, c.nama_poli, a.keluhan, a.tindakan, a.no_antrian, a.resep, d.nama from riwayat_pasien as a, pasien as b, poli as c, pegawai d where a.id_pasien = b.id_pasien and a.poli = c.id_poli and a.id_pasien='$fetch_pasien[0]' and a.id_pegawai = d.id_pegawai order by a.waktu desc");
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
                <td><?php echo $dt[3]; ?></td>
                <td><?php echo $dt[8]; ?></td>
              
                
                <td>
                
                
                <a class="btn btn-small <?php echo $btn; ?> show-tooltip"><?php echo $teks; ?></a></td>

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


    
  
    
</div>
</div>

<div class="modal hide fade" id="mymodal">
            
</div>

<div class="modal hide fade" id="mymodal12">
            
</div>