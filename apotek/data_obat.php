<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-book"></i> Data Obat</h1>
                        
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
                        <li>Data Obat
                        
                    </ul>
                </div>
 <?php
 	include("conn.php");
	
 	if(isset($_POST['inp']))
	{
		$no=$_POST['no'];
    $ko=$_POST['ko'];
    $jml=$_POST['jml'];
    $hg=$_POST['hg'];
    
		
		$kl=mysqli_query($conn,"insert into stok_obat values('','$ko','$no','$hg','$jml',sysdate())");
		if($kl)
		{
?>
	    <div class="alert alert-success">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data obat baru telah berhasil ditambahkan.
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
		$no1=$_POST['no1'];
    $ko1=$_POST['ko1'];
    $jml1=$_POST['jml1'];
    $hg1=$_POST['hg1'];
    
    $id1=$_POST['id1'];
    
		
		$gh=mysqli_query($conn,"update stok_obat set kode_obat='$ko1', nama_obat='$no1', harga='$hg1', jumlah='$jml1' where id_stok_obat='$id1'");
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
		
		
		$gh=mysqli_query($conn,"delete from stok_obat where id_stok_obat='$id1'");
    
		if($gh)
		{
?>
		
      <div class="alert alert-error">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data obat berhasil dihapus.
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
    	<h3>Form Data Obat</h3>
        </div>
    <div class="box-content">
    <form class="form-horizontal" method="post" enctype="multipart/form-data" action="">
    	<div class="control-group">
        <label class="control-label">Kode Obat </label>
        <div class="controls">
        	<input type="text" id="ko" name="ko" class="input-xlarge" required/>
        </div>
    	</div>
      <div class="control-group">
        <label class="control-label">Nama Obat </label>
        <div class="controls">
          <input type="text" id="no" name="no" class="input-xxlarge" required/>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label">Harga </label>
        <div class="controls">
          <input type="text" id="hg" name="hg" class="input-xlarge" required/>
        </div>
      </div>
      <div class="control-group">
        <label class="control-label">Jumlah </label>
        <div class="controls">
          <input type="text" id="jml" name="jml" class="input-xlarge" required/>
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
    	<h3>Tabel Obat</h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
        	<tr>
            	<th>No</th>
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Pilihan</th>
            </tr>
         </thead>
         <tbody>
            <?php
			$ty=mysqli_query($conn,"select * from stok_obat");
			$y=1;
			while($dt=mysqli_fetch_array($ty))
			{
			?>
            <tr>
            	<td><?php echo $y; ?></td>
                <td><?php echo $dt[1]; ?></td>
                <td><?php echo $dt[2]; ?></td>
                <td><?php echo $dt[3]; ?></td>
                <td><?php echo $dt[4]; ?></td>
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
                <p>Apakah anda yakin akan menghapus obat <?php echo $dt[2]; ?></p>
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
                <h3 id="myModalLabel">Update Data Obat</h3>
              </div>
              <div class="modal-body">
              <form action="" method="post">
                <input type="hidden" name="id1" value="<?php echo $dt[0]; ?>">
                <label>Kode Obat</label>
                <input type="text" name="ko1" value="<?php echo $dt[1]; ?>">
                <br><br>
                <label>Nama Obat</label>
                <input type="text" name="no1" value="<?php echo $dt[2]; ?>">
                <br><br>
                <label>Harga</label>
                <input type="text" name="hg1" value="<?php echo $dt[3]; ?>">
                <br><br>
                <label>Jumlah</label>
                <input type="text" name="jml1" value="<?php echo $dt[4]; ?>">
                <br>
                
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