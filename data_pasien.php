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

  if (isset($_POST['inp'])) {
    $nkt = $_POST['nkt'];
    $np = $_POST['np'];
    $alamat = $_POST['alamat'];
    $tl = $_POST['tl'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $konten = $_POST['konten'];
    $poli = $_POST['poli'];
    $jp = $_POST['jp'];

    $kl = mysqli_query($conn, "insert into pasien(ktp,nama_pasien,alamat,tempat_lahir,tanggal_lahir,tanggal_daftar,id_jenis_pasien) values('$nkt','$np','$alamat','$tl','$tgl_lahir',sysdate(),'$jp')");

    $tgl_skrg = date("Y-m-d");

    $antrian = mysqli_query($conn, "select * from riwayat_pasien where date(waktu) = '$tgl_skrg' and poli = '$poli'");
    $fetch_antrian = mysqli_num_rows($antrian);
    $no_antrian = $fetch_antrian + 1;

    $sel = mysqli_query($conn, "select * from pasien where ktp='$nkt' and nama_pasien='$np'");
    $fetch_sel = mysqli_fetch_array($sel);

    $query_riwayat = mysqli_query($conn, "insert into riwayat_pasien(keluhan,poli,waktu,no_antrian,id_pasien) values('$konten','$poli',sysdate(),'$no_antrian','$fetch_sel[0]')");

    if ($kl) {
  ?>
      <div class="alert alert-success" style="font-size: 20px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Selamat !</strong> Pasien baru telah berhasil ditambahkan.
      </div>
    <?php

    } else {
      echo "gagal";
    }
  } elseif (isset($_POST['phj'])) {
    $nk1 = $_POST['nk1'];
    $alamat1 = $_POST['alamat1'];
    $hp1 = $_POST['hp1'];
    $em1 = $_POST['em1'];
    $bag1 = $_POST['bag1'];
    $poli1 = $_POST['poli1'];

    $username = $_POST['username'];
    $pass = md5($_POST['pass']);

    $id1 = $_POST['id1'];


    $gh = mysqli_query($conn, "update pegawai set nama='$nk1', alamat='$alamat1', hp='$hp1', email='$em1', bagian='$bag1', poli='$poli1', username='$username1', password='$pass1' where id_pegawai='$id1'");
    if ($gh) {
    ?>
      <div class="alert alert-success" style="font-size: 20px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Selamat !</strong> Data pegawai telah berhasil diperbarui.
      </div>
    <?php

    } else {
      echo "gagal";
    }
  } elseif (isset($_POST['phd'])) {
    $id1 = $_POST['id1'];


    $gh = mysqli_query($conn, "delete from pasien where id_pasien='$id1'");
    $gh1 = mysqli_query($conn, "delete from riwayat_pasien where id_pasien='$id1'");

    if ($gh) {
    ?>

      <div class="alert alert-error" style="font-size: 20px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Selamat !</strong> Data pasien berhasil dihapus.
      </div>
  <?php

    } else {
      echo "gagal";
    }
  }
  ?>


  <div class="row-fluid">


    <div class="box box-pink">
      <div class="box-title">
        <h3>Tabel Pasien</h3>
      </div>
      <div class="box-content">
        <table class="table table-advance" id="table1">
          <thead>
            <tr>
              <th>No</th>
              <th>No KTP</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>Tempat Tanggal Lahir</th>
              <th>Tgl Daftar</th>
              <th>Jenis Pasien</th>
              <th>Jenis Kelamin</th>
              <th>Jumlah Kunjungan</th>
              <th>Pilihan</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $ty = mysqli_query($conn, "select a.id_pasien, a.ktp, a.nama_pasien, a.alamat, a.tempat_lahir, DATE_FORMAT(a.tanggal_lahir, '%d-%m-%Y'), DATE_FORMAT(a.tanggal_daftar, '%d-%m-%Y'), b.nama_jenis_pasien, a.jenis_kelamin from pasien as a, jenis_pasien as b where a.id_jenis_pasien=b.id_jenis_pasien");
            $y = 1;
            while ($dt = mysqli_fetch_array($ty)) {
              $query_jml_kunjungan = mysqli_query($conn, "select * from riwayat_pasien where id_pasien='$dt[0]'");
              $fetch_jml_kunjungan = mysqli_num_rows($query_jml_kunjungan);
            ?>
              <tr>
                <td><?php echo $y; ?></td>
                <td><?php echo $dt[1]; ?></td>
                <td><?php echo $dt[2]; ?></td>
                <td><?php echo $dt[3]; ?></td>
                <td><?php echo $dt[4] . ", " . $dt[5]; ?></td>
                <td><?php echo $dt[6]; ?></td>
                <td><?php echo $dt[7]; ?></td>
                <td><?php echo $dt[8]; ?></td>
                <td><?php echo $fetch_jml_kunjungan; ?></td>
                <td>

                  <a class="btn btn-small btn-primary show-tooltip" title="Edit" href="?page=detail_pasien&&idp=<?php echo $dt[0]; ?>"><i class="icon-edit"></i> Detail Pasien</a>
                  <a class="btn btn-small btn-danger show-tooltip" href="#myModal<?php echo $y; ?>" role="button" data-toggle="modal" title="Delete"><i class="icon-trash"></i></a>
                </td>

                <div id="myModal<?php echo $y; ?>" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h3 id="myModalLabel">Delete Confirmation</h3>
                  </div>
                  <div class="modal-body">
                    <form action="" method="post">
                      <input type="hidden" name="id1" value="<?php echo $dt[0]; ?>">
                      <p>Apakah anda yakin akan menghapus pasien atas nama <?php echo $dt[2]; ?></p>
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
                    <h3 id="myModalLabel">Kunjungan Baru (<?php echo $dt[2]; ?>)</h3>
                  </div>
                  <div class="modal-body">
                    <form action="" method="post">
                      <input type="hidden" name="id1" value="<?php echo $dt[0]; ?>">

                      <label><b>Deskripsi Keluhan</b></label>
                      <textarea name="keluhan1"><?php echo $dt[2]; ?></textarea>
                      <script type="text/javascript">
                        CKEDITOR.replace('keluhan1');
                      </script>
                      <br><br>



                      <label><b>Poli yang dituju</b></label>
                      <select name="poli1" class="input-xlarge">
                        <option value="0">Pilih Poli : </option>

                        <?php
                        $query_poli = mysqli_query($conn, "select * from poli");
                        while ($fetch_poli = mysqli_fetch_array($query_poli)) {
                        ?>
                          <option value="<?php echo $fetch_poli[0]; ?>"><?php echo $fetch_poli[1]; ?></option>
                        <?php
                        }
                        ?>
                      </select>
                      <br><br>





                  </div>
                  <div class="modal-footer">
                    <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
                    <button class="btn btn-primary" name="phj" value="phj">Tambahkan</button>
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