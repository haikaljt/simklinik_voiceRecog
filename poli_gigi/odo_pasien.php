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
    {
        $masalah = $_POST['masalah'];
        $tindakan = $_POST['tindakan'];
        $odo = $_POST['odo'];

        $query_tindakan = mysqli_query($conn,"insert into odontogram values('','$odo','$masalah','$tindakan','$fetch_pasien[0]',sysdate())");
        if($query_tindakan)
        {
    ?>
        <div class="alert alert-success" style="margin-left:0%; margin-right:50%; font-size: 20px;>
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data odontogram berhasil ditambahkan.
    </div>
    <?php
        }
    }
    elseif(isset($_POST['rm']))
    {
        $ids = $_POST['ids'];

        $qd = mysqli_query($conn,"delete from odontogram where id_odontogram = '$ids'");
        if($qd)
        {
           ?>
        <div class="alert alert-success" style="margin-left:0%; margin-right:50%; font-size: 20px;>
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Selamat !</strong> Data odontogram berhasil dihapus.
    </div>
    <?php
        }
    }

?>

<div class="box box-red">
      <div class="box-title">
      <h3>Odontogram Pasien</h3>
        </div>
    <div class="box-content">
    <form class="form-horizontal" method="post" enctype="multipart/form-data" action="">
      <div align="center"><h3>Rahang Atas Dewasa</h3></div>
      <table class="table" border="1" id="table1">
          <tr>
              <td><input type="radio" name="odo" value="18"> 18</td>
              <td><input type="radio" name="odo" value="17"> 17</td>
              <td><input type="radio" name="odo" value="16"> 16</td>
              <td><input type="radio" name="odo" value="15"> 15</td>
              <td><input type="radio" name="odo" value="14"> 14</td>
              <td><input type="radio" name="odo" value="13"> 13</td>
              <td><input type="radio" name="odo" value="12"> 12</td>
              <td><input type="radio" name="odo" value="11"> 11</td>
              <td><input type="radio" name="odo" value="21"> 21</td>
              <td><input type="radio" name="odo" value="22"> 22</td>
              <td><input type="radio" name="odo" value="23"> 23</td>
              <td><input type="radio" name="odo" value="24"> 24</td>
              <td><input type="radio" name="odo" value="25"> 25</td>
              <td><input type="radio" name="odo" value="26"> 26</td>
              <td><input type="radio" name="odo" value="27"> 27</td>
              <td><input type="radio" name="odo" value="28"> 28</td>
          </tr>
      </table>
      <div align="center"><h3>Rahang Atas Anak-Anak</h3></div>
      <table class="table table-bordered" border="1" id="table1">
          <tr>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="18" disabled> 00</td>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="17" disabled> 00</td>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="16" disabled> 00</td>
              <td><input type="radio" name="odo" value="55"> 55</td>
              <td><input type="radio" name="odo" value="54"> 54</td>
              <td><input type="radio" name="odo" value="53"> 53</td>
              <td><input type="radio" name="odo" value="52"> 52</td>
              <td><input type="radio" name="odo" value="51"> 51</td>
              <td><input type="radio" name="odo" value="61"> 61</td>
              <td><input type="radio" name="odo" value="62"> 62</td>
              <td><input type="radio" name="odo" value="63"> 63</td>
              <td><input type="radio" name="odo" value="64"> 64</td>
              <td><input type="radio" name="odo" value="65"> 65</td>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="26" disabled> 00</td>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="27" disabled> 00</td>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="28" disabled> 00</td>
          </tr>
      </table>
      <div align="center"><h3>Rahang Bawah Anak-Anak</h3></div>
      <table class="table table-bordered" border="1" id="table1">
          <tr>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="18" disabled> 00</td>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="17" disabled> 00</td>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="16" disabled> 00</td>
              <td><input type="radio" name="odo" value="85"> 85</td>
              <td><input type="radio" name="odo" value="84"> 84</td>
              <td><input type="radio" name="odo" value="83"> 83</td>
              <td><input type="radio" name="odo" value="82"> 82</td>
              <td><input type="radio" name="odo" value="81"> 81</td>
              <td><input type="radio" name="odo" value="71"> 71</td>
              <td><input type="radio" name="odo" value="72"> 72</td>
              <td><input type="radio" name="odo" value="73"> 73</td>
              <td><input type="radio" name="odo" value="74"> 74</td>
              <td><input type="radio" name="odo" value="75"> 75</td>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="26" disabled> 00</td>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="27" disabled> 00</td>
              <td style="border: solid 3; background-color: #000;"><input type="radio" name="odo" value="28" disabled> 00</td>
          </tr>
      </table>
      <div align="center"><h3>Rahang Bawah Dewasa</h3></div>
      <table class="table" border="1" id="table1">
          <tr>
              <td><input type="radio" name="odo" value="48"> 48</td>
              <td><input type="radio" name="odo" value="47"> 47</td>
              <td><input type="radio" name="odo" value="46"> 46</td>
              <td><input type="radio" name="odo" value="45"> 45</td>
              <td><input type="radio" name="odo" value="44"> 44</td>
              <td><input type="radio" name="odo" value="43"> 43</td>
              <td><input type="radio" name="odo" value="42"> 42</td>
              <td><input type="radio" name="odo" value="41"> 41</td>
              <td><input type="radio" name="odo" value="31"> 31</td>
              <td><input type="radio" name="odo" value="32"> 32</td>
              <td><input type="radio" name="odo" value="33"> 33</td>
              <td><input type="radio" name="odo" value="34"> 34</td>
              <td><input type="radio" name="odo" value="35"> 35</td>
              <td><input type="radio" name="odo" value="36"> 36</td>
              <td><input type="radio" name="odo" value="37"> 37</td>
              <td><input type="radio" name="odo" value="38"> 38</td>
          </tr>
      </table>
      <br><br>
      <div class="control-group">
        <label class="control-label">Masalah</label>
        <div class="controls">
          <textarea name="masalah" class="input-xlarge"></textarea>
          
         
        </div>
      </div>
      
      <div class="control-group">
        <label class="control-label">Tindakan</label>
        <div class="controls">
          <textarea name="tindakan" class="input-xlarge"></textarea>
          
          
        </div>
      </div>

      

      
        
        <div class="control-group">
        <div class="controls">
          <button type="submit" class="btn btn-primary" name="inp" value="inp"><i class="icon-ok"></i> Simpan</button>
        </div>
        </div>
    </form>

    <br>

  </div>
    </div>


    <div class="box box-pink">
    <div class="box-title">
      <h3>Data Odontogram <?php echo $fetch_pasien[2]; ?></h3>
    </div>
    <div class="box-content">
    <table class="table table-advance" id="table1">
        <thead>
          <tr>
              <th>No</th>
                <th>Tgl. Periksa</th>
                <th>Gigi</th>
                <th>Masalah</th>
                <th>Tindakan</th>
                
                <th>Pilihan</th>
            </tr>
         </thead>
         <tbody>
            <?php
      $ty=mysqli_query($conn,"select * from odontogram where id_pasien = '$fetch_pasien[0]'");
      $y=1;
      while($dt=mysqli_fetch_array($ty))
      {
      ?>
            <tr>
              <td><?php echo $y; ?></td>
              <td><?php echo $dt['tgl']; ?></td>
              <td><?php echo $dt[1]; ?></td>
                <td><?php echo $dt[2]; ?></td>
                <td><?php echo $dt[3]; ?></td>
              

                <td>
                
                
                <a class="btn btn-small btn-danger show-tooltip" title="Edit" href="#myModal12<?php echo $y; ?>" role="button" data-toggle="modal"><i class="icon-trash"></i> Delete</a></td>
                
                 <div id="myModal12<?php echo $y; ?>" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h3 id="myModalLabel">Delete Confirmation</h3>
              </div>
              <div class="modal-body">
              <form action="" method="post">
                <input type="hidden" name="ids" value="<?php echo $dt[0]; ?>">
                <label>Apakah anda yakin untuk menghapus ? </label>
              
                
              </div>
              <div class="modal-footer">
                <button class="btn btn-primary" data-dismiss="modal" aria-hidden="true">Close</button>
                <button class="btn btn-danger" type="submit" name="rm" value="rm">Remove</button>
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