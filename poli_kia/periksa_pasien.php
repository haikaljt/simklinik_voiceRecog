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

<script type="text/javascript">
$(document).ready(function() {
    $('#result1').load("data_obat.php?id=<?php echo $idp; ?>");
    $('#myForm1').submit(function() {
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                $('#result1').load("data_obat.php?id=<?php echo $idp; ?>");
                document.getElementById("negara1").value = "";
                document.getElementById("ket1").value = "";
                document.getElementById("jml1").value = "";
            }
        })
        return false;
    });
})
</script>

<script type="text/javascript">
$(document).ready(function() {
    $('#result2').load("data_tindakan.php?id=<?php echo $idp; ?>");
    $('#myForm2').submit(function() {
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                $('#result2').load("data_tindakan.php?id=<?php echo $idp; ?>");
                document.getElementById("negara2").value = "";
                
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

<script type="text/javascript">
 
/*autocomplete muncul setelah user mengetikan minimal2 karakter */
    $(function() {  
        $( "#negara1" ).autocomplete({
         source: "source_data_resep.php",  
           minLength:2, 
        });
    });
    </script>

<script type="text/javascript">
 
/*autocomplete muncul setelah user mengetikan minimal2 karakter */
    $(function() {  
        $( "#negara2" ).autocomplete({
         source: "source_data_tindakan.php",  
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
    {   $KIH=$_POST['KIH'];
        $ao = $_POST['ao'];
        $am = $_POST['am'];
        $rp = $_POST['rp'];
        $uk =$_POST['uk'];
        $tf =$_POST['tf'];
        

        $tb = $_POST['tb'];
        $bb = $_POST['bb'];
        $td = $_POST['td'];
        $nadi = $_POST['nadi'];
        $gd = $_POST['gd'];

        $suhu = $_POST['suhu'];
        $napas = $_POST['napas'];

        $antrian_apotek = mysqli_query($conn,"select * from riwayat_pasien where date(waktu) = '$tgl_skrg' and antrian_apotek > 0");
        $fetch_antrian_apotek = mysqli_num_rows($antrian_apotek);
        $no_antrian_apotek = $fetch_antrian_apotek + 1; 

        $query_tindakan = mysqli_query($conn,"update riwayat_pasien set tinggi_fundus='$tf',  umur_kehamilan='$uk', riwayat_penyakit='$rp' ,alergi_makanan='$am', alergi_obat='$ao', kesehatan_ibu='$KIH', id_pegawai='$fetch_pegawai[0]', antrian_apotek='$no_antrian_apotek', tinggi_badan='$tb', berat_badan='$bb', tekanan_darah='$td', nadi ='$nadi', suhu='$suhu', napas='$napas', Golongan_Darah='$gd' where id_riwayat_pasien='$idp'");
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
        <label class="control-label">Golongan Darah  </label>
        <div class="controls">
          
          <select name="gd" class="input-xxlarge">

            <?php
              $bt = ""; $gA=""; $gB = ""; $gAB = ""; $gO = "";
              if($fetch_rp[20] == "Belum Tahu")
              {
                  $bt = "selected";
              }
              elseif($fetch_rp[20] == "A")
              {
                  $gA = "selected";
              }
               elseif($fetch_rp[20] == "B")
              {
                  $gB = "selected";
              }
               elseif($fetch_rp[20] == "AB")
              {
                  $gAB = "selected";
              }
              elseif($fetch_rp[20] == "O")
              {
                  $gO = "selected";
              }
            ?>
              <option value="No Value">Pilih Golongan Darah :</option>
              <option value="Belum Tahu">Belum Tahu</option>
              <option value="A" <?php echo $gA; ?>>A</option>
              <option value="B" <?php echo $gB; ?>>B</option>
              <option value="AB" <?php echo $gAB; ?>>AB</option>
              <option value="O" <?php echo $gO; ?>>O</option>
          </select>
        </div>
      </div>

      <div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label">Tinggi Badan (cm)  </label>
            <div class="controls">
              <input type="text" name="tb" class="input-xlarge" value="<?php echo $fetch_rp[11]; ?>" required/>
            </div>
          </div>
        </div>

        <div class="span6">
          <div class="control-group">
            <label class="control-label">Berat Badan (kg)  </label>
            <div class="controls">
              <input type="text" name="bb" class="input-xlarge" value="<?php echo $fetch_rp[12]; ?>" required/>
            </div>
          </div>
        </div>
      </div>

      <div>
        <div class="span6">
          <div class="control-group">
            <label class="control-label">Tekanan Darah (mm/Hg)  </label>
            <div class="controls">
              <input type="text" name="td" class="input-xlarge" value="<?php echo $fetch_rp[13]; ?>" required/>
            </div>
          </div>
        </div>

        <div class="span6">
          <div class="control-group">
            <label class="control-label">Nadi (menit) </label>
            <div class="controls">
              <input type="text" name="nadi" class="input-xlarge" value="<?php echo $fetch_rp[14]; ?>" required/>
            </div>
          </div>
        </div>
      </div>

      <div class="control-group">
        
        <div class="controls">
          
        </div>
      </div>

      <div>
        <div class="span6">

           <div class="control-group">
        <label class="control-label">Pernapasan (menit) </label>
        <div class="controls">
          <input type="text" name="napas" class="input-xlarge" value="<?php echo $fetch_rp[16]; ?>" required/>
        </div>
      </div>


         
        </div>

        <div class="span6">
          <div class="control-group">
        <label class="control-label">Suhu (Celsius) </label>
        <div class="controls">
          <input type="text" name="suhu" class="input-xlarge" value="<?php echo $fetch_rp[15]; ?>" required/>
        </div>
      </div>
        </div>
      </div>

      
<div class="control-group">
        
        <div class="controls">
          
        </div>
      </div>
      

      <div class="control-group">
        <label class="control-label">Kesehatan Ibu Hamil</label>
        <div class="controls">
          <textarea name="KIH" class="input-xlarge"><?php echo $fetch_rp[33]; ?></textarea>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'KIH' );
          </script>
        </div>
      </div>

       <div class="control-group">
        <label class="control-label">Alergi Obat</label>
        <div class="controls">
          <textarea name="ao" class="input-xlarge"><?php echo $fetch_rp[17]; ?></textarea>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'ao' );
          </script>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Alergi Makanan</label>
        <div class="controls">
          <textarea name="am" class="input-xlarge"><?php echo $fetch_rp[18]; ?></textarea>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'am' );
          </script>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Riwayat Penyakit</label>
        <div class="controls">
          <textarea name="rp" class="input-xlarge"><?php echo $fetch_rp[19]; ?></textarea>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'rp' );
          </script>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Umur Kehamilan (minggu)  </label>
        <div class="controls">
          <input type="text" name="uk" class="input-xxlarge" value="<?php echo $fetch_rp[34]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Tinggi Fundus (cm)  </label>
        <div class="controls">
          <input type="text" name="tf" class="input-xxlarge" value="<?php echo $fetch_rp[35]; ?>" required/>
        </div>
      </div>

       <div class="control-group">
        <label class="control-label">Keluhan Pasien</label>
        <div class="controls">
          <textarea name="konten" class="input-xlarge"><?php echo $fetch_rp[1]; ?></textarea>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'konten' );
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

    <div id="result2" ></div>

  <form id="myForm2" class="form-horizontal" method="post" action="proses_tindakan.php">
      <div class="control-group">
        <label class="control-label">Tindakan </label>
        <div class="controls ui-widget">
          <input type="text" id="negara2" name="nt" class="input-xxlarge" required/>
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

  <div id="result1" ></div>

  <form id="myForm1" class="form-horizontal" method="post" action="proses_resep.php">
      <div class="control-group">
        <label class="control-label">Nama Resep </label>
        <div class="controls ui-widget">
          <input type="text" id="negara1" name="nmr" class="input-xxlarge" required/>
          <input type="hidden" name="irp" value="<?php echo $idp; ?>">
        </div>
      </div>
       <div class="control-group">
        <label class="control-label">Jumlah </label>
        <div class="controls ui-widget">
          <input type="text" name="jml" id="jml1" class="input-xlarge" required/>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label">Keterangan </label>
        <div class="controls ui-widget">
          <textarea name="ket" id="ket1" class="input-xxlarge"></textarea>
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
          $query_tindakan = mysqli_query($conn,"select * from tindakan_pasien where id_riwayat_pasien = '$dt[0]'");
          $jml_tindakan = mysqli_num_rows($query_tindakan);

          if($jml_tindakan==0)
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
                <label><?php 
                    $query_tindakan1 = mysqli_query($conn,"select a.id_tindakan, b.nama_tindakan from tindakan_pasien as a, tindakan as b where a.id_riwayat_pasien = '$dt[0]' and a.id_tindakan = b.id_tindakan");
                  while($fetch_tindakan1=mysqli_fetch_array($query_tindakan1))
                  {
                      echo $fetch_tindakan1[1]."<br>";
                  } 
                   ?>
                 </label>
                <br>

                <label><b>Resep</b></label>
                <label><?php echo $dt[7]; ?></label>
                <br>

                 <label><b>Diagnosa</b></label>
                <?php
                  $query_penyakit1 = mysqli_query($conn,"select a.kode_penyakit, b.deskripsi from riwayat_penyakit_pasien as a, penyakit as b where a.id_riwayat_pasien = '$dt[0]' and a.kode_penyakit = b.kode_penyakit");
                  while($fetch_penyakit1=mysqli_fetch_array($query_penyakit1))
                  {
                ?>
                <label><?php echo $fetch_penyakit1[0]." - ".$fetch_penyakit1[1]; ?></label>
                <?php
                  }
                ?>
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