<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-list-ul"></i> Data Pasien</h1>
                        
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
                        <li>Data Pasien
                        
                    </ul>
                </div>
 <?php
 	include("conn.php");
	
 	if(isset($_POST['inp']))
	{
		$nkt=$_POST['nkt'];
    $np=$_POST['np'];
    $alamat=$_POST['alamat'];
    $tl=$_POST['tl'];
    $jk = $_POST['jk'];
    $tgl_lahir=$_POST['tgl_lahir'];
   
    $jp=$_POST['jp'];

    $nrm=$_POST['nrm'];
    $gd=$_POST['gd'];
    $pekerjaan=$_POST['pekerjaan'];
    $ntelp=$_POST['ntelp'];
    $pd=$_POST['pd'];
    $st=$_POST['st'];
    $nkk=$_POST['nkk'];
    $idpp = $_POST['idpp'];
		
    
    		$kl=mysqli_query($conn,"update pasien set ktp = '$nkt', nama_pasien = '$np',jenis_kelamin = '$jk', alamat = '$alamat', tempat_lahir = '$tl', tanggal_lahir = '$tgl_lahir', id_jenis_pasien = '$jp', no_rm = '$nrm', pekerjaan = '$pekerjaan', pendidikan = '$pd', nama_kk = '$nkk', status = '$st', telp = '$ntelp', golongan_darah = '$gd' where id_pasien = '$idpp'");

    		if($kl)
    		{
    ?>
    	    <div class="alert alert-success" style="font-size: 20px;">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Selamat !</strong> Data pasien telah berhasil diperbarui.
        </div>
    <?php
    		
    		}
    		else
    		{
    			echo "gagal";
    		}
    
	}
	elseif(isset($_POST['phj']))
	{
		$nk1=$_POST['nk1'];
    $alamat1=$_POST['alamat1'];
    $hp1=$_POST['hp1'];
    $em1=$_POST['em1'];
    $bag1=$_POST['bag1'];
    $poli1=$_POST['poli1'];

    $username=$_POST['username'];
    $pass=md5($_POST['pass']);
    
    $id1=$_POST['id1'];
    
		
		$gh=mysqli_query($conn,"update pegawai set nama='$nk1', alamat='$alamat1', hp='$hp1', email='$em1', bagian='$bag1', poli='$poli1', username='$username1', password='$pass1' where id_pegawai='$id1'");
		if($gh)
		{
?>
		<div class="alert alert-success" style="font-size: 20px;">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data pegawai telah berhasil diperbarui.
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
		
		
		$gh=mysqli_query($conn,"delete from pegawai where id_pegawai='$id1'");
    
		if($gh)
		{
?>
		
      <div class="alert alert-error" style="font-size: 20px;">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data pegawai berhasil dihapus.
    </div>
<?php
		
		}
		else
		{
			echo "gagal";
		}
	}
 ?>              
                
                
                <div class="row-fluid">
	<div class="box box-red">
    	<div class="box-title">
    	<h3>Data Pasien</h3>
        </div>
    <?php
      $idm = $_GET['idm'];
      $query_pasienlama = mysqli_query($conn,"select * from pasien where id_pasien = '$idm'");
      $fetch_pasien_lama = mysqli_fetch_array($query_pasienlama);
    ?>
    <div class="box-content">
    <form class="form-horizontal" method="post" enctype="multipart/form-data" action="">
    <div class="control-group">
        <input type="hidden" name="idpp" value="<?php echo $fetch_pasien_lama[0]; ?>">
        <label class="control-label">No KTP  </label>
        <div class="controls">
          <input type="text" id="nkt" name="nkt" class="input-xxlarge" value="<?php echo $fetch_pasien_lama[1]; ?>" required/>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label">No RM  </label>
        <div class="controls">
          <input type="text" id="nrm" name="nrm" class="input-xxlarge" value="<?php echo $fetch_pasien_lama[9]; ?>" required/>
        </div>
      </div>
    	<div class="control-group">
        <label class="control-label">Nama Pasien  </label>
        <div class="controls">
        	<input type="text" id="np" name="np" class="input-xxlarge" value="<?php echo $fetch_pasien_lama[2]; ?>" required/>
        </div>
    	</div>
      <div class="control-group">
        <label class="control-label">Jenis Kelamin  </label>
        <div class="controls">
          <select name="jk" class="input-xlarge">
          <?php
            $fl = "";
            $fps = "";
            if($fetch_pasien_lama[3] == "Laki-Laki")
            {
                $fl = "selected";
            }
            else
            {
                $fps = "selected";
            }
          ?>
              <option value="No Value">Pilih Jenis Kelamin :</option>
              <option value="Laki-Laki" <?php echo $fl; ?>>Laki-Laki</option>
              <option value="Perempuan" <?php echo $fps; ?>>Perempuan</option>
          </select>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label">Alamat  </label>
        <div class="controls">
          <textarea class="input-xlarge" name="alamat"><?php echo $fetch_pasien_lama[4]; ?></textarea>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Pendidikan </label>
        <div class="controls">
          <select name="pd" class="input-xlarge">
          <?php
          $sd = ""; $smp = ""; $sma = ""; $pt = ""; $tt = "";
            if($fetch_pasien_lama[11] == "SD")
            {
                $sd = "selected";
            }
            elseif($fetch_pasien_lama[11] == "SMP")
            {
                $smp = "selected";
            }
            elseif($fetch_pasien_lama[11] == "SMA")
            {
                $sma = "selected";
            }
            elseif($fetch_pasien_lama[11] == "Perguruan Tinggi")
            {
                $pt = "selected";
            }
            else
            {
                $tt = "selected";
            }
          ?>
              <option value="No Value">Pilih Pendidikan :</option>
              <option value="SD" <?php echo $sd; ?>>SD</option>
              <option value="SMP" <?php echo $smp; ?>>SMP</option>
              <option value="SMA" <?php echo $sma; ?>>SMA</option>
              <option value="Perguruan Tinggi" <?php echo $pt; ?>>Perguruan Tinggi</option>
              <option value="Tidak Tamat" <?php echo $tt; ?>>Tidak Tamat</option>
          </select>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Status </label>
        <div class="controls">
          <select name="st" class="input-xlarge">
            <?php
                $ms = ""; $mi = ""; $cm = ""; $ch = ""; $bm = "";
                 if($fetch_pasien_lama[13] == "Menikah (Suami)")
                  {
                      $ms = "selected";
                  }
                  elseif($fetch_pasien_lama[13] == "Menikah (Istri)")
                  {
                      $mi = "selected";
                  }
                  elseif($fetch_pasien_lama[13] == "Cerai Mati")
                  {
                      $cm = "selected";
                  }
                  elseif($fetch_pasien_lama[13] == "Cerai Hidup")
                  {
                      $ch = "selected";
                  }
                  else
                  {
                      $bm = "selected";
                  }
            ?>
              <option value="No Value">Pilih Status :</option>
              <option value="Menikah (Suami)" <?php echo $ms; ?>>Menikah (Suami)</option>
              <option value="Menikah (Istri)" <?php echo $mi; ?>>Menikah (Istri)</option>
              <option value="Cerai Mati" <?php echo $cm; ?>>Cerai Mati</option>
              <option value="Cerai Hidup" <?php echo $ch; ?>>Cerai Hidup</option>
              <option value="Belum Menikah" <?php echo $bm; ?>>Belum Menikah</option>
          </select>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Pekerjaan  </label>
        <div class="controls">
          <input type="text" id="pekerjaan
          " name="pekerjaan" class="input-xxlarge" value="<?php echo $fetch_pasien_lama[10]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">No Telp  </label>
        <div class="controls">
          <input type="text" id="ntelp" name="ntelp" class="input-xxlarge" value="<?php echo $fetch_pasien_lama[14]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Tempat Lahir </label>
        <div class="controls">
          <input type="text" name="tl" class="input-xlarge" value="<?php echo $fetch_pasien_lama[5]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
                                      <label class="control-label">Tanggal Lahir</label>
                                      <div class="controls">
                                         <div class="input-append date date-picker" data-date="12-02-2012" data-date-format="yyyy-mm-dd" data-date-viewmode="years">
                                            <input class="date-picker" name="tgl_lahir" size="16" type="text" value="<?php echo $fetch_pasien_lama[6]; ?>" required/><span class="add-on"><i class="icon-calendar"></i></span>
                                         </div>
                                      </div>
                                   </div>

      <div class="control-group">
        <label class="control-label">Nama Kepala Keluarga  </label>
        <div class="controls">
          <input type="text" id="nkk" name="nkk" class="input-xxlarge" value="<?php echo $fetch_pasien_lama[12]; ?>" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Golongan Darah </label>
        <div class="controls">
          <select name="gd" class="input-xlarge">

            <?php
              $bt = ""; $gA=""; $gB = ""; $gAB = ""; $gO = "";
              if($fetch_pasien_lama[15] == "Belum Tahu")
              {
                  $bt = "selected";
              }
              elseif($fetch_pasien_lama[15] == "A")
              {
                  $gA = "selected";
              }
               elseif($fetch_pasien_lama[15] == "B")
              {
                  $gB = "selected";
              }
               elseif($fetch_pasien_lama[15] == "AB")
              {
                  $gAB = "selected";
              }
              else
              {
                  $gO = "selected";
              }
            ?>
              <option value="No Value">Pilih Golongan Darah :</option>
              <option value="Belum Tahu" <?php echo $bt; ?>>Belum Tahu</option>
              <option value="A" <?php echo $gA; ?>>A</option>
              <option value="B" <?php echo $gB; ?>>B</option>
              <option value="AB" <?php echo $gAB; ?>>AB</option>
              <option value="O" <?php echo $gO; ?>>O</option>
          </select>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Jenis Pasien </label>
        <div class="controls">
          <select name="jp" class="input-xlarge">
            <option value="0">Pilih Jenis Pasien : </option>
              
              <?php
                $query_pasien = mysqli_query($conn,"select * from jenis_pasien");
                while($fetch_pasien=mysqli_fetch_array($query_pasien))
                {
                    if($fetch_pasien[0] == $fetch_pasien_lama[8])
                    {
                        $fpp = "selected";
                    }
                    else
                    {
                        $fpp = "";
                    }
              ?>
                  <option value="<?php echo $fetch_pasien[0]; ?>" <?php echo $fpp; ?>><?php echo $fetch_pasien[1]; ?></option>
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