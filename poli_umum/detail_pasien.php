<div id="content">
  <!-- BEGIN Content -->
  <div class="page-title">
    <div>
      <h1><i class="icon-list-ul"></i> Detail Pasien</h1>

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
      <li>Detail Pasien

    </ul>
  </div>
  <?php
  include("conn.php");

  $idp = $_GET['idp'];

  $query_pas = mysqli_query($conn, "select * from pasien as a, jenis_pasien as b where a.id_pasien = '$idp' and a.id_jenis_pasien=b.id_jenis_pasien");
  $fetch_pas = mysqli_fetch_array($query_pas);

  if (isset($_POST['inp'])) {
    $nkt = $_POST['nkt'];
    $np = $_POST['np'];
    $alamat = $_POST['alamat'];
    $tl = $_POST['tl'];
    $jk = $_POST['jk'];
    $tgl_lahir = $_POST['tgl_lahir'];

    $jp = $_POST['jp'];

    $kl = mysqli_query($conn, "insert into pasien(ktp,nama_pasien,jenis_kelamin,alamat,tempat_lahir,tanggal_lahir,tanggal_daftar,id_jenis_pasien) values('$nkt','$np','$jk','$alamat','$tl','$tgl_lahir',sysdate(),'$jp')");



    $sel = mysqli_query($conn, "select * from pasien where ktp='$nkt' and nama_pasien='$np'");
    $fetch_sel = mysqli_fetch_array($sel);



    if ($kl) {
  ?>
      <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Selamat !</strong> Pasien baru telah berhasil ditambahkan.
      </div>
    <?php

    } else {
      echo "gagal";
    }
  } elseif (isset($_POST['inp1'])) {
    $konten = $_POST['konten'];
    $poli = $_POST['poli'];

    $tgl_skrg = date("Y-m-d");

    $antrian = mysqli_query($conn, "select * from riwayat_pasien where date(waktu) = '$tgl_skrg' and poli = '$poli'");
    $fetch_antrian = mysqli_num_rows($antrian);
    $no_antrian = $fetch_antrian + 1;

    $query_riwayat = mysqli_query($conn, "insert into riwayat_pasien(keluhan,poli,waktu,no_antrian,id_pasien) values('$konten','$poli',sysdate(),'$no_antrian','$idp')");

    if ($query_riwayat) {
    ?>
      <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Selamat !</strong> Riwayat pasien baru telah berhasil ditambahkan.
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
      <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Selamat !</strong> Data pegawai telah berhasil diperbarui.
      </div>
    <?php

    } else {
      echo "gagal";
    }
  } elseif (isset($_POST['phd'])) {
    $id1 = $_POST['id1'];


    $gh = mysqli_query($conn, "delete from pegawai where id_pegawai='$id1'");

    if ($gh) {
    ?>

      <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Selamat !</strong> Data pegawai berhasil dihapus.
      </div>
  <?php

    } else {
      echo "gagal";
    }
  }
  ?>


  <div class="row-fluid">
    <div class="box box-red">
      <div class="box-title">
        <h3>Detail Data Pasien</h3>
      </div>
      <div class="box-content">
        <form class="form-horizontal" method="post" enctype="multipart/form-data" action="">
          <div class="control-group">
            <label class="control-label">No KTP </label>
            <div class="controls">
              <input type="text" id="nkt" name="nkt" class="input-xxlarge" value="<?php echo $fetch_pas[1]; ?>" disabled />
            </div>
          </div>
          <div class="control-group">
            <label class="control-label">Nama Pasien </label>
            <div class="controls">
              <input type="text" id="np" name="np" class="input-xxlarge" value="<?php echo $fetch_pas[2]; ?>" disabled />
            </div>
          </div>
          <div class="control-group">
            <label class="control-label">Jenis Kelamin </label>
            <div class="controls">
              <input type="text" name="jk" class="input-xlarge" value="<?php echo $fetch_pas[3]; ?>" disabled />
            </div>
          </div>
          <div class="control-group">
            <label class="control-label">Alamat </label>
            <div class="controls">
              <textarea class="input-xlarge" name="alamat" disabled><?php echo $fetch_pas[4]; ?></textarea>
            </div>
          </div>

          <div class="control-group">
            <label class="control-label">Tempat Lahir </label>
            <div class="controls">
              <input type="text" name="tl" class="input-xlarge" value="<?php echo $fetch_pas[5]; ?>" disabled />
            </div>
          </div>

          <div class="control-group">
            <label class="control-label">Tanggal Lahir</label>
            <div class="controls">
              <div class="input-append date date-picker" data-date="12-02-2012" data-date-format="yyyy-mm-dd" data-date-viewmode="years">
                <input class="date-picker" name="tgl_lahir" size="16" type="text" value="<?php echo $fetch_pas[6]; ?>" disabled /><span class="add-on"><i class="icon-calendar"></i></span>
              </div>
            </div>
          </div>

          <div class="control-group">
            <label class="control-label">Tanggal Daftar</label>
            <div class="controls">
              <div class="input-append date date-picker" data-date="12-02-2012" data-date-format="yyyy-mm-dd" data-date-viewmode="years">
                <input class="date-picker" name="tgl_lahir" size="16" type="text" value="<?php echo $fetch_pas[7]; ?>" disabled /><span class="add-on"><i class="icon-calendar"></i></span>
              </div>
            </div>
          </div>

          <div class="control-group">
            <label class="control-label">Jenis Pasien </label>
            <div class="controls">
              <input type="text" name="tl" class="input-xlarge" value="<?php echo $fetch_pas[17]; ?>" disabled />
            </div>
          </div>

        </form>
      </div>
    </div>

    <div class="box box-pink">
      <div class="box-title">
        <h3>Data Pemeriksaan Pasien</h3>
      </div>
      <div class="box-content">
        <table class="table table-advance" id="table1">
          <thead>
            <tr>
              <th>No</th>
              <th>Waktu Pemeriksaan</th>
              <th>Poli</th>
              <th>Status</th>
              <th>Pilihan</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $ty = mysqli_query($conn, "select a.id_riwayat_pasien, a.waktu, b.nama_pasien, c.nama_poli, a.keluhan, a.tindakan, a.no_antrian, a.resep,a.tinggi_badan,a.berat_badan,a.tekanan_darah,a.nadi,a.suhu,a.napas,a.alergi_obat,a.alergi_makanan
      ,a.riwayat_penyakit,a.Golongan_Darah from riwayat_pasien as a, pasien as b, poli as c where a.id_pasien = b.id_pasien and a.poli = c.id_poli and a.id_pasien='$idp' order by a.waktu desc");
            $y = 1;
            while ($dt = mysqli_fetch_array($ty)) {
              if ($dt[5] == '') {
                $btn = "btn-danger";
                $teks = "Belum Diperiksa";
              } else {
                $btn = "btn-success";
                $teks = "Sudah Diperiksa";
              }
            ?>
              <tr>
                <td><?php echo $y; ?></td>
                <td><?php echo $dt[1]; ?></td>
                <td><?php echo $dt[3]; ?></td>



                <td>


                  <a class="btn btn-small <?php echo $btn; ?> show-tooltip"><?php echo $teks; ?></a>
                </td>

                <td>


                  <a class="btn btn-small btn-primary show-tooltip" title="Lihat" href="#myModal12<?php echo $y; ?>" role="button" data-toggle="modal"><i class="icon-edit"></i> Resume Medis</a>
                  <a class="btn btn-small btn-primary show-tooltip" title="Tambah Detail" href="?page=diagnosis_pasien&&idp=<?php echo $idp; ?>&amp;ri=<?php echo $dt[0]; ?>"><i class="icon-edit"></i> Tambah Detail</a>
                </td>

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

                      <label><b>Tinggi Badan</b></label>
                      <label><?php echo $dt['tinggi_badan']; ?></label>
                      <br>

                      <label><b>Berat Badan</b></label>
                      <label><?php echo $dt['berat_badan']; ?></label>
                      <br>

                      <label><b>Tekanan Darah</b></label>
                      <label><?php echo $dt['tekanan_darah']; ?></label>
                      <br>

                      <label><b>Nadi</b></label>
                      <label><?php echo $dt['nadi']; ?></label>
                      <br>

                      <label><b>Suhu</b></label>
                      <label><?php echo $dt['suhu']; ?></label>
                      <br>

                      <label><b>Pernapasan</b></label>
                      <label><?php echo $dt['napas']; ?></label>
                      <br>

                      <label><b>Alergi Obat</b></label>
                      <label><?php echo $dt['alergi_obat']; ?></label>
                      <br>

                      <label><b>Alergi Makanan</b></label>
                      <label><?php echo $dt['alergi_makanan']; ?></label>
                      <br>

                      <label><b>Riwayat Penyakit</b></label>
                      <label><?php echo $dt['riwayat_penyakit']; ?></label>
                      <br>

                      <label><b>Keluhan</b></label>
                      <label><?php echo $dt[4]; ?></label>
                      <br>

                      <label><b>Tindakan</b></label>
                      <label><?php echo $dt[5]; ?></label>
                      <br>

                      <label><b>Resep</b></label>
                      <label><?php echo $dt[7]; ?></label>
                      <br>

                  </div>
                  <div class="modal-footer">
                    <!--<button class="btn btn-primary" data-dismiss="modal" aria-hidden="true">Close</button>-->

                    <div class="btn-toolbar pull-right">
                      <div class="btn-group">
                        <!--<a class="btn btn-circle show-tooltip" title="Print" href="#"><i class="icon-print"></i></a>-->
                        <a class="btn btn-circle show-tooltip" title="Export to PDF" href="#<?php echo $y; ?>" onClick="doExport('#<?php echo $y; ?>',
                      {fileName: 'export_Resume_Medis',
                        type: 'pdf',
                        jspdf: {orientation: 'l',
                          margins: {right: 10, left: 10, top: 40, bottom: 40},
                          autotable: {tableWidth: 'auto'}}});"><i class="icon-file-text"></i></a>

                        <!--< <a class="btn btn-circle show-tooltip" title="Export to Excel" href="#" onClick="doExport('#table1',
                      {fileName: 'export_resume_medis',
                        type: 'xlsx',
                        });"><i class="icon-table"></i></a>-->
                      </div>
                    </div>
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