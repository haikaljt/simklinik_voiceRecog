<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-globe"></i> Data Pemeriksaan</h1>
                        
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
                        <li>Data Pemeriksaan
                        
                    </ul>
                </div>
            
                
                
                <div class="row-fluid">

 <?php
  include("conn.php");
  
  if(isset($_POST['inp']))
  {
    
    $tglm = $_POST['tgl_mulai'];
    $tgls = $_POST['tgl_selesai'];

    $query_jml = mysqli_query($conn,"select * from riwayat_pasien where waktu >= '$tglm' and waktu <= '$tgls' and poli = 2");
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

        header("Location: export_excel.php?tgl_mulai=$tglm&&tgl_selesai=$tgls");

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
      <h3>Tanggal Pemeriksaan</h3>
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