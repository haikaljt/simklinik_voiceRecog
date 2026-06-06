<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-user"></i> Pegawai Administrasi</h1>
                        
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
                        <li>Pegawai Administrasi
                        
                    </ul>
                </div>
 <?php
 	include("conn.php");
	
 	if(isset($_POST['inp']))
	{
		$nk=$_POST['nk'];
    $alamat=$_POST['alamat'];
    $hp=$_POST['hp'];
    $em=$_POST['em'];
    $bag=$_POST['bag'];

    $username=$_POST['username'];
    $pass=md5($_POST['pass']);
    
     if($bag == 0)
    {
?>
        <div class="alert alert-danger" style="font-size: 20px;">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Warning !</strong> Pilih bagian terlebih dahulu.
        </div>
  
<?php

    }
		else
    {
    		$kl=mysqli_query($conn,"insert into pegawai_administrasi values('','$nk','$alamat','$hp','$em','$bag','$username','$pass')");
    		if($kl)
    		{
    ?>
    	    <div class="alert alert-success" style="font-size: 20px;">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Selamat !</strong> Pegawai baru telah berhasil ditambahkan.
        </div>
    <?php
    		
    		}
    		else
    		{
          //echo "gagal";
          ?>
          <div class="alert alert-error" style="font-size: 20px;">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Maaf !</strong> Data pegawai baru GAGAL ditambahkan.... karena Username sudah ada, isikan yg lain
          </div>
          <?php 
    		}
    }
	}
	elseif(isset($_POST['phj']))
	{
		$nk1=$_POST['nk1'];
    $alamat1=$_POST['alamat1'];
    $hp1=$_POST['hp1'];
    $em1=$_POST['em1'];
    $bag1=$_POST['bag1'];


    $username1=$_POST['username1'];
    $pass1=md5($_POST['pass1']);
    
    $id1=$_POST['id1'];
    
		
		$gh=mysqli_query($conn,"update pegawai_administrasi set nama_pegawai='$nk1', alamat='$alamat1', hp='$hp1', email='$em1', bagian='$bag1', username='$username1', password='$pass1' where id_pegawai_administrasi='$id1'");
    
    if($bag1 == 0)
    {
?>
        <div class="alert alert-danger" style="font-size: 20px;">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Warning !</strong> Pilih bagian terlebih dahulu.
        </div>
  
<?php

    }
    else
    {
    		if($gh)
    		{
    ?>
    		<div class="alert alert-success" style="font-size: 20px;">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Selamat !</strong> Data pegawai administrasi telah berhasil diperbarui.
        </div>
    <?php
    		
    		}
    		else
    		{
    			          //echo "gagal";
          ?>
          <div class="alert alert-error" style="font-size: 20px;">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Maaf !</strong> Data pegawai baru GAGAL ditambahkan.... karena Username sudah ada, isikan yg lain
          </div>
          <?php 
    		}
    }
	}
	elseif(isset($_POST['phd']))
	{
		$id1=$_POST['id1'];
		
		
		$gh=mysqli_query($conn,"delete from pegawai_administrasi where id_pegawai_administrasi='$id1'");
    
		if($gh)
		{
?>
		
      <div class="alert alert-error" style="font-size: 20px;">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data pegawai administrasi berhasil dihapus.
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
    	<h3>Form Pegawai</h3>
        </div>
    <div class="box-content">
    <form class="form-horizontal" method="post" enctype="multipart/form-data" action="">
    	<div class="control-group">
        <label class="control-label">Nama Pegawai  </label>
        <div class="controls">
        	<input type="text" id="nk" name="nk" class="input-xxlarge" required/>
        </div>
    	</div>

      <div class="control-group">
        <label class="control-label">Alamat  </label>
        <div class="controls">
          <textarea class="input-xlarge" name="alamat"></textarea>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">No HP  </label>
        <div class="controls">
          <input type="text" name="hp" class="input-xlarge" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Email </label>
        <div class="controls">
          <input type="text" name="em" class="input-xlarge" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Bagian  </label>
        <div class="controls">
          <select name="bag" class="input-xlarge">
            <option value="0">Pilih Bagian : </option>
              <option value="1">Administrasi Pendaftaran</option>
              <option value="2">Administrasi Apotek</option>
              <option value="3">Administrator</option>
          </select>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Username </label>
        <div class="controls">
          <input type="text" name="username" class="input-xlarge" required/>
        </div>
      </div>

      <div class="control-group">
        <label class="control-label">Password </label>
        <div class="controls">
          <input type="password" name="pass" class="input-xlarge" required/>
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
    
    <div class="box box-pink">
    <div class="box-title">
    	<h3>Tabel Pegawai</h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
        	<tr>
            	<th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Bagian</th>
                <th>Username</th>
                <th>Pilihan</th>
            </tr>
         </thead>
         <tbody>
            <?php
			$ty=mysqli_query($conn,"select * from pegawai_administrasi");
			$y=1;
			while($dt=mysqli_fetch_array($ty))
			{
          if($dt[5]==1)
          {
              $bag1 = "Administrasi Pendaftaran";
          }
          elseif($dt[5]==2)
          {
              $bag1 = "Administrasi Apotek";
          }
          elseif($dt[5]==3)
          {
              $bag1 = "Administrator";
          }
          
			?>
            <tr>
            	<td><?php echo $y; ?></td>
                <td><?php echo $dt[1]; ?></td>
                <td><?php echo $dt[2]; ?></td>
                <td><?php echo $dt[3]; ?></td>
                <td><?php echo $dt[4]; ?></td>
                <td><?php echo $bag1; ?></td>
                <td><?php echo $dt[6]; ?></td>

                <td>
                
                <a class="btn btn-small btn-primary show-tooltip" title="Edit" href="#myModal12<?php echo $y; ?>" role="button" data-toggle="modal"><i class="icon-edit"></i></a>
                <a class="btn btn-small btn-danger show-tooltip" href="#myModal<?php echo $y; ?>" role="button" data-toggle="modal" title="Delete"><i class="icon-trash"></i></a></td>
                
              <div id="myModal<?php echo $y; ?>" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="myModalLabel">Delete Confirmation</h3>
              </div>
              <div class="modal-body">
              <form action="" method="post">
                <input type="hidden" name="id1" value="<?php echo $dt[0]; ?>">
                <p>Apakah anda yakin akan menghapus pegawai atas nama <?php echo $dt[1]; ?></p>
              </div>
              <div class="modal-footer">
                <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
                <button class="btn btn-danger" name="phd" value="phd">Delete</button>
              </form>
              </div>
            </div>

            <div id="myModal12<?php echo $y; ?>" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="myModalLabel">Update Pegawai Administrasi</h3>
              </div>
              <div class="modal-body">
              <form action="" method="post">
                <input type="hidden" name="id1" value="<?php echo $dt[0]; ?>">
                <label>Nama Pegawai Administrasi</label>
                <input type="text" name="nk1" value="<?php echo $dt[1]; ?>">
                <br><br>

                <label>Alamat</label>
                <textarea name="alamat1"><?php echo $dt[2]; ?></textarea>
                <br><br>

                <label>No HP</label>
                <input type="text" name="hp1" value="<?php echo $dt[3]; ?>">
                <br><br>

                <label>Email</label>
                <input type="text" name="em1" value="<?php echo $dt[4]; ?>">
                <br><br>

                <label>Bagian</label>
                <select name="bag1" class="input-xlarge">
                  <option value="0">Pilih Bagian : </option>
                    <option value="1">Administrasi Pendaftaran</option>
                    <option value="2">Administrasi Apotek</option>
                </select>
                <br><br>

                <label>Username</label>
                <input type="text" name="username1" value="<?php echo $dt[6]; ?>">
                <br><br>

                <label>Password</label>
                <input type="text" name="pass1">
                <br><br>


                
              </div>
              <div class="modal-footer">
                <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
                <button class="btn btn-primary" name="phj" value="phj">Update</button>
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