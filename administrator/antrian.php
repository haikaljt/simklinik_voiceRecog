<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-globe"></i> Antrian Poli</h1>
                        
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
                        <li>Antrian Poli
                        
                    </ul>
                </div>
            
                
                
                <div class="row-fluid">

 <?php
  include("conn.php");
  date_default_timezone_set('Asia/Jakarta');
  $hari = date("d-m-Y");
  if(isset($_POST['inp']))
  {
    $poli=$_POST['poli'];
    $hari_ini = date("Y-m-d");
    
    $query_jml = mysqli_query($conn,"select * from riwayat_pasien where date(waktu) = '$hari_ini' and poli='$poli'");
    $jml = mysqli_num_rows($query_jml);

    if($jml == 0)
    {
?>
      <div class="alert alert-success" style="font-size: 20px;">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Maaf !</strong> Antrian Kosong.
    </div>
<?php
    
    }
    else
    {
?>
        <div class="box box-pink">
    <div class="box-title">
      <h3>Urutan Antrian Poli Tanggal <?php echo $hari; ?></h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
          <tr>
              <th>No Antrian</th>
                <th>Nama Pasien</th>
                <th>Waktu Datang</th>
                <th>Poli</th>
               
            </tr>
         </thead>
         <tbody>
            <?php
      $ty=mysqli_query($conn,"select a.no_antrian, a.waktu, b.nama_pasien, c.nama_poli from riwayat_pasien as a, pasien as b, poli as c where a.id_pasien = b.id_pasien and a.poli = c.id_poli and a.poli = '$poli' and date(waktu) = '$hari_ini' order by a.no_antrian");
      $y=1;
      while($dt=mysqli_fetch_array($ty))
      {
      ?>
            <tr>
              <td><?php echo $dt[0]; ?></td>
              <td><?php echo $dt[2]; ?></td>
                <td><?php echo $dt[1]; ?></td>
                
              <td><?php echo $dt[3]; ?></td>
                
             
            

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
    <div class="alert alert-success" style="font-size: 20px;">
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
    
      <div class="alert alert-error" style="font-size: 20px;">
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
      <h3>Poli (<?php echo $hari; ?>)</h3>
        </div>
    <div class="box-content">
    <form class="form-horizontal" method="post" enctype="multipart/form-data" action="">
      
      <div class="control-group">
        <label class="control-label">Nama Poli</label>
        <div class="controls">
          <select name="poli" class="input-xlarge">
            <option value="0">Pilih Poli : </option>
              
              <?php
                $query_poli = mysqli_query($conn,"select * from poli");
                while($fetch_poli=mysqli_fetch_array($query_poli))
                {
              ?>
                  <option value="<?php echo $fetch_poli[0]; ?>"><?php echo $fetch_poli[1]; ?></option>
              <?php
                }
              ?>
          </select>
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