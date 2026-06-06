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
    $('#result').load("data_apotek.php?id=<?php echo $idp; ?>");
    $('#myForm').submit(function() {
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function(data) {
                $('#result').load("data_apotek.php?id=<?php echo $idp; ?>");
                document.getElementById("negara").value = "";
                document.getElementById("jml1").value = "";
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
    date_default_timezone_set('Asia/Jakarta');
    $hari_ini = date("Y-m-d");
    $hari = date("d-m-Y");
    $tgl_skrg = date("Y-m-d");
    
    if(isset($_POST['inp']))
    {
        $resep = $_POST['resep'];
        $tindakan = $_POST['tindakan'];

        $antrian_apotek = mysqli_query($conn,"select * from riwayat_pasien where date(waktu) = '$tgl_skrg' and antrian_apotek > 0");
        $fetch_antrian_apotek = mysqli_num_rows($antrian_apotek);
        $no_antrian_apotek = $fetch_antrian_apotek + 1; 

        $query_tindakan = mysqli_query($conn,"update riwayat_pasien set tindakan='$tindakan', resep='$resep', id_pegawai='$fetch_pegawai[0]', antrian_apotek='$no_antrian_apotek' where id_riwayat_pasien='$idp'");
        if($query_tindakan)
        {
    ?>
        <div class="alert alert-success">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data pemeriksaan selesai diperbarui.
    </div>
    <?php
        }
    }

?>

 <?php
        if(isset($_POST['stj']))
        {
            $ir = $_POST['ir'];
            $query_rsp = mysqli_query($conn,"select * from resep_obat where id_riwayat_pasien = '$ir'");

            while($fetch_rsp = mysqli_fetch_array($query_rsp))
            {
                $query_obat = mysqli_query($conn,"insert into riwayat_obat_pasien values('','$fetch_rsp[2]','$fetch_rsp[4]','$ir')");

                if($query_obat)
                {
                    ?>
                          <div class="alert alert-success">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strongh> Obat berhasil disediakan.
    </div>
    

                    <?php
                }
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
        <label class="control-label">Keluhan Pasien</label>
        <div class="controls">
          <textarea name="konten" class="input-xlarge"><?php echo $fetch_rp[1]; ?></textarea>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'konten' );
          </script>
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label">Perkiraan Penyakit</label>
        <div class="controls">
            <ul>
                <?php
                  $query_penyakit = mysqli_query($conn,"select b.deskripsi from riwayat_penyakit_pasien as a, penyakit as b where a.kode_penyakit = b.kode_penyakit and a.id_riwayat_pasien = '$idp'");
                  while($fetch_penyakit=mysqli_fetch_array($query_penyakit))
                  { 
                ?>
                    <ol><label><b><?php echo $fetch_penyakit['deskripsi']; ?></b></label></ol>
                <?php
                  }
                ?>
            </ul>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Resep</label>
        <div class="controls">
          <table class="table">
              <tr>
                  <th>No</th>
                  <th>Obat</th>
                  <th>Jumlah</th>
                  <th>Keterangan</th>
                  <th>Harga</th>
                  <th>Total</th>
              </tr>
          <?php 
              $y = 1;
              $tt = 0;
              $query_resep = mysqli_query($conn, "select a.keterangan, a.jumlah, b.nama_obat, b.harga from resep_obat as a inner join stok_obat as b on a.id_stok_obat = b.id_stok_obat where a.id_riwayat_pasien = '$idp'");
              while($fetch_resep = mysqli_fetch_array($query_resep))
              {
          ?>
              <tr>
                  <td><?php echo $y; ?></td>
                  <td><?php echo $fetch_resep[2]; ?></td>
                  <td><?php echo $fetch_resep[1]; ?></td>
                  <td><?php echo $fetch_resep[0]; ?></td>
                  <td><?php echo $fetch_resep[3]; ?></td>
                  <td><?php $tot = $fetch_resep[1]*$fetch_resep[3]; echo $tot; $tt = $tt + $tot; ?></td>
              </tr>

          <?php
                 $y++;
              }
          ?>
            <tr>
                <td></td>
                <td colspan="4"><b>Total Keseluruhan</b></td>
                <td><?php echo $tt; ?></td>
            </tr>
          </table>
          
          <script type="text/javascript">
            CKEDITOR.replace( 'resep' );
          </script>
        </div>
      </div>

    </form>

    <br>

<!--div id="result" ></div-->
    <?php
        if(isset($_POST['stj']))
        {
            $ir = $_POST['ir'];
            $query_rsp = mysqli_query($conn,"select * from resep_obat where id_riwayat_pasien = '$ir'");

            while($fetch_rsp = mysqli_fetch_array($query_rsp))
            {
                $query_obat = mysqli_query($conn,"insert into riwayat_obat_pasien values('','$fetch_rsp[2]','$fetch_rsp[4]','$ir')");

                if($query_obat)
                {
                    echo "ok";
                }
            }
        }

    ?>

    <form class="form-horizontal" method="post" action="">
      
        <input type="hidden" name="ir" value="<?php echo $idp; ?>">
        <div class="control-group">
        <div class="controls">
          <button type="submit" name="stj" value="stj" class="btn btn-primary"><i class="icon-ok"></i> Setujui</button>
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