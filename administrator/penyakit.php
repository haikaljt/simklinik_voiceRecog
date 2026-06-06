<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-book"></i> Penyakit</h1>
                        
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
                        <li>Penyakit
                        
                    </ul>
                </div>
 <?php
 	include("conn.php");
	
 	if(isset($_POST['inp']))
	{
		$nk=$_POST['nk'];
    $des=$_POST['des'];
    
		
		$kl=mysqli_query($conn,"insert into penyakit values('$nk','$des')");
		if($kl)
		{
?>
	    <div class="alert alert-success" style="font-size: 20px;">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Penyakit baru telah berhasil ditambahkan.
    </div>
<?php
		
		}
		else
		{
      //echo "gagal";
      ?>
      <div class="alert alert-error" style="font-size: 20px;">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Maaf !</strong> Kode Penyakit baru GAGAL ditambahkan.... karena Kode Penyakit sudah ada, isikan yg lain
      </div>
      <?php  
		}
	}
	elseif(isset($_POST['phj']))
	{
		$nk1=$_POST['nk1'];
    
    $id1=$_POST['id1'];

    $des1=$_POST['des1'];
    
		
		$gh=mysqli_query($conn,"update penyakit set kode_penyakit='$nk1', deskripsi='$des1' where kode_penyakit='$id1'");
		if($gh)
		{
?>
		<div class="alert alert-success" style="font-size: 20px;">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data penyakit telah berhasil diperbarui.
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
		
		
		$gh=mysqli_query($conn,"delete from penyakit where kode_penyakit='$id1'");
    
		if($gh)
		{
?>
		
      <div class="alert alert-error" style="font-size: 20px;">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data penyakit berhasil dihapus.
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
    	<h3>Form Penyakit</h3>
        </div>
    <div class="box-content">
    <form class="form-horizontal" method="post" enctype="multipart/form-data" action="">
    	<div class="control-group">
        <label class="control-label">Kode Penyakit  </label>
        <div class="controls">
        	<input type="text" id="nk" name="nk" class="input-xlarge" required/>
        </div>
    	</div>

      <div class="control-group">
        <label class="control-label">Deskripsi  </label>
        <div class="controls">
          <textarea name="des" class="input-xlarge" required></textarea>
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
    	<h3>Tabel Penyakit</h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
        	<tr>
            	<th>Kode Penyakit</th>
                <th>Deskripsi</th>
                
                
                <th>Pilihan</th>
            </tr>
         </thead>
         <tbody>
            <?php
			$ty=mysqli_query($conn,"select * from penyakit");
			$y=1;
			while($dt=mysqli_fetch_array($ty))
			{
			?>
            <tr>
            	<td><?php echo $dt[0]; ?></td>
                <td><?php echo $dt[1]; ?></td>
                
              
                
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
                <p>Apakah anda yakin akan menghapus penyakit dengan kode <?php echo $dt[0]; ?></p>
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
                <h3 id="myModalLabel">Update Penyakit</h3>
              </div>
              <div class="modal-body">
              <form action="" method="post">
                <input type="hidden" name="id1" value="<?php echo $dt[0]; ?>">
                <label>Kode Penyakit</label>
                <input type="text" name="nk1" value="<?php echo $dt[0]; ?>">
                <br><br>

                <label>Deskripsi Penyakit</label>
                <textarea name="des1" class="input-xlarge"><?php echo $dt[1]; ?></textarea>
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