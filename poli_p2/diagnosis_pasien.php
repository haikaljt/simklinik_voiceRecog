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
  $id_riwayat = isset($_GET['ri']) ? $_GET['ri'] : '';
  $edit_id = isset($_GET['edit']) ? $_GET['edit'] : '';
  $edit_data = null;

  $query_pas = mysqli_query($conn, "select * from pasien as a, jenis_pasien as b where a.id_pasien = '$idp' and a.id_jenis_pasien=b.id_jenis_pasien");
  $fetch_pas = mysqli_fetch_array($query_pas);

  if ($edit_id != '') {
    $query_edit = mysqli_query($conn, "select * from riwayat_pasien where id_riwayat_pasien = '$edit_id' and id_pasien = '$idp'");
    if ($query_edit) {
      $edit_data = mysqli_fetch_array($query_edit);
    }
  }

  if (isset($_POST['inp'])) {
    $nkt = $_POST['nkt'];
    $np = $_POST['np'];
    $alamat = $_POST['alamat'];
    $tl = $_POST['tl'];
    $jk = $_POST['jk'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $jp = $_POST['jp'];

    $kl = mysqli_query($conn, "insert into pasien(ktp,nama_pasien,jenis_kelamin,alamat,tempat_lahir,tanggal_lahir,tanggal_daftar,id_jenis_pasien) values('$nkt','$np','$jk','$alamat','$tl','$tgl_lahir',sysdate(),'$jp')");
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
    $konten = $_POST['konten_keluhan'];
    $diagnosis = isset($_POST['konten_diagnosis']) ? $_POST['konten_diagnosis'] : '';
    $poli = $_POST['poli'];
    $edit_form_id = isset($_POST['edit_id']) ? $_POST['edit_id'] : '';

    if ($edit_form_id != '') {
      $query_riwayat = mysqli_query($conn, "update riwayat_pasien set keluhan='$konten', poli='$poli', diagnosis='$diagnosis' where id_riwayat_pasien='$edit_form_id' and id_pasien='$idp'");
      if ($query_riwayat) {
      ?>
        <div class="alert alert-success">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Selamat !</strong> Riwayat berhasil diperbarui.
        </div>
      <?php
      } else {
      ?>
        <div class="alert alert-error">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Gagal !</strong> Riwayat gagal diperbarui.
        </div>
      <?php
      }
    } else {
      $tgl_skrg = date("Y-m-d");
      $antrian = mysqli_query($conn, "select * from riwayat_pasien where date(waktu) = '$tgl_skrg' and poli = '$poli'");
      $fetch_antrian = mysqli_num_rows($antrian);
      $no_antrian = $fetch_antrian + 1;
      $query_riwayat = mysqli_query($conn, "insert into riwayat_pasien(keluhan,poli,waktu,no_antrian,id_pasien,diagnosis) values('$konten','$poli',sysdate(),'$no_antrian','$idp','$diagnosis')");
      if ($query_riwayat) {
      ?>
        <div class="alert alert-success">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Selamat !</strong> Riwayat pasien baru telah berhasil ditambahkan.
        </div>
      <?php
      } else {
      ?>
        <div class="alert alert-error">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Gagal !</strong> Riwayat pasien gagal ditambahkan.
        </div>
      <?php
      }
    }
  } elseif (isset($_POST['delete_riwayat_id'])) {
    $hapus_id = $_POST['delete_riwayat_id'];
    $delete_query = mysqli_query($conn, "delete from riwayat_pasien where id_riwayat_pasien='$hapus_id' and id_pasien='$idp'");
    if ($delete_query) {
      ?>
      <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Selamat !</strong> Riwayat berhasil dihapus.
      </div>
    <?php
    } else {
    ?>
      <div class="alert alert-error">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong>Gagal !</strong> Riwayat tidak bisa dihapus.
      </div>
    <?php
    }
    $edit_data = null;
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
        <h3>Riwayat Pasien</h3>
      </div>
      <div class="box-content">

        <form class="form-horizontal" method="post" enctype="multipart/form-data" action="">
          <div class="control-group">
            <label class="control-label">Keluhan Baru </label>
            <div class="controls">
              <textarea id="konten_keluhan" class="input-xlarge" name="konten_keluhan"><?php echo $edit_data ? $edit_data['keluhan'] : ''; ?></textarea>
              <div id="voice-status-keluhan" style="margin-top:6px;color:#555;font-size:0.9em;">Tekan tombol mic pada toolbar untuk mulai rekaman.</div>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label">Diagnosis </label>
            <div class="controls">
              <textarea id="konten_diagnosis" class="input-xxlarge" name="konten_diagnosis"><?php echo $edit_data ? $edit_data['diagnosis'] : ''; ?></textarea>
              <div id="voice-status-diagnosis" style="margin-top:6px;color:#555;font-size:0.9em;">Tekan tombol mic pada toolbar untuk mulai rekaman.</div>
            </div>
          </div>

          <div class="control-group">
            <label class="control-label">Poli yang dituju </label>
            <div class="controls">
              <select name="poli" class="input-xlarge">
                <option value="0">Pilih Poli : </option>

                <?php
                $query_poli = mysqli_query($conn, "select * from poli");
                while ($fetch_poli = mysqli_fetch_array($query_poli)) {
                  $selected = $edit_data && $edit_data['poli'] == $fetch_poli[0] ? 'selected' : '';
                ?>
                  <option value="<?php echo $fetch_poli[0]; ?>" <?php echo $selected; ?>><?php echo $fetch_poli[1]; ?></option>
                <?php
                }
                ?>
              </select>
            </div>
          </div>

          <input type="hidden" name="edit_id" value="<?php echo $edit_data ? $edit_data['id_riwayat_pasien'] : ''; ?>">
          <div class="control-group">
            <div class="controls">
              <button type="submit" class="btn btn-primary" name="inp1" value="inp1"><i class="icon-ok"></i> <?php echo $edit_data ? 'Update' : 'Simpan'; ?></button>
              <?php if ($edit_data) { ?>
                <a href="?idp=<?php echo $idp; ?>" class="btn">Batal</a>
              <?php } ?>
            </div>
          </div>

        </form>


        <table class="table table-advance" id="table1">
          <thead>
            <tr>
              <th>No</th>

              <th>Tanggal</th>
              <th>Poli</th>
              <th>Keluhan</th>
              <th>Diagnosis</th>
              <th>Admin Pendaftaran</th>
              <th>Tindakan</th>
              <th>Resep</th>
              <th>Pilihan</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $ty = mysqli_query($conn, "select a.id_riwayat_pasien, a.waktu, a.keluhan, b.nama_poli, a.diagnosis, coalesce(c.nama_pegawai, '-') as nama_pegawai, a.tindakan, a.resep from riwayat_pasien as a left join poli as b on a.poli = b.id_poli left join pegawai_administrasi c on a.id_pegawai_administrasi = c.id_pegawai_administrasi where a.id_pasien='$idp'");
            $y = 1;
            while ($dt = mysqli_fetch_array($ty)) {

            ?>
              <tr>
                <td><?php echo $y; ?></td>
                <td><?php echo $dt[1]; ?></td>
                <td><?php echo $dt[3]; ?></td>
                <td><?php echo $dt[2]; ?></td>
                <td><?php echo $dt[4]; ?></td>
                <td><?php echo $dt[5]; ?></td>


                <td><?php $query_tindakan = mysqli_query($conn, "select b.nama_tindakan from tindakan_pasien as a, tindakan as b where a.id_tindakan = b.id_tindakan and a.id_riwayat_pasien = '$dt[0]'");
                    while ($dust = mysqli_fetch_array($query_tindakan)) {
                      echo $dust[0] . "<br>";
                    } ?></td>
                <td><?php $query_resep = mysqli_query($conn, "select b.nama_obat, a.keterangan from resep_obat as a, stok_obat as b where a.id_stok_obat = b.id_stok_obat and a.id_riwayat_pasien = '$dt[0]'");
                    while ($dust_resep = mysqli_fetch_array($query_resep)) {
                      echo $dust_resep[0] . "<br>";
                    } ?></td>
                <td>
                  <a href="home.php?page=edit_riwayat_diagnosis&idp=<?php echo $idp; ?>&edit=<?php echo $dt[0]; ?>" class="btn btn-mini btn-warning">Edit</a>
                  <form method="post" style="display:inline;" onsubmit="return confirm('Hapus riwayat ini?');">
                    <input type="hidden" name="delete_riwayat_id" value="<?php echo $dt[0]; ?>">
                    <button type="submit" class="btn btn-mini btn-danger">Hapus</button>
                  </form>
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

<script type="text/javascript">
  function setStatus(statusId, text) {
    const el = document.getElementById(statusId);
    if (el) {
      el.textContent = text;
    }
  }

  if (!CKEDITOR.plugins.registered.voiceinput) {
    CKEDITOR.plugins.add('voiceinput', {

      init: function(editor) {

        editor.addCommand('voiceInput', {
          exec: function(editor) {

            const statusId =
              editor.name === 'konten_diagnosis' ?
              'voice-status-diagnosis' :
              'voice-status-keluhan';

            const rstate = getRecognitionState(editor);

            if (rstate.recognizing) {
              stopSpeechRecognition(editor, statusId);
            } else {
              startSpeechRecognition(editor, statusId);
            }
          }
        });

        editor.ui.addButton('VoiceInput', {
          label: 'Mic',
          command: 'voiceInput',
          toolbar: 'tools',
          icon: false
        });

        // ==========================
        // Speech Recognition Functions
        // ==========================

        function getRecognitionState(editor) {
          if (!editor._recogState) {
            editor._recogState = {
              recognizing: false,
              stableText: ''
            };
          }
          return editor._recogState;
        }

        function setEditorPreview(editor, stable, interim) {
          const preview =
            (stable || '') +
            (stable && interim ? ' ' : '') +
            (interim || '');

          editor.setData(preview);
        }

        function startSpeechRecognition(editor, statusId) {

          const Rec =
            window.SpeechRecognition ||
            window.webkitSpeechRecognition;

          if (!Rec) {
            setStatus(
              statusId,
              'Browser tidak mendukung SpeechRecognition.'
            );
            return;
          }

          const rstate = getRecognitionState(editor);

          rstate.stableText = editor.getData() || '';

          const r = new Rec();

          r.lang = 'id-ID';
          r.continuous = true;
          r.interimResults = true;

          rstate.recognizing = true;
          rstate.recognition = r;

          r.onstart = function() {
            setStatus(
              statusId,
              'Mendengarkan...'
            );
          };

          r.onresult = function(ev) {

            let interim = '';

            for (
              let i = ev.resultIndex; i < ev.results.length;
              ++i
            ) {

              const res = ev.results[i];

              if (res.isFinal) {

                rstate.stableText =
                  (rstate.stableText ?
                    rstate.stableText + ' ' :
                    '') +
                  res[0].transcript.trim();

              } else {

                interim += res[0].transcript;
              }
            }

            setEditorPreview(
              editor,
              rstate.stableText,
              interim
            );
          };

          r.onerror = function() {

            setStatus(
              statusId,
              'SpeechRecognition error'
            );
          };

          r.onend = function() {

            rstate.recognizing = false;
            rstate.recognition = null;

            editor.setData(
              rstate.stableText || ''
            );

            setStatus(
              statusId,
              'Realtime selesai.'
            );
          };

          r.start();
        }

        function stopSpeechRecognition(editor, statusId) {

          const rstate =
            getRecognitionState(editor);

          rstate.recognizing = false;

          if (rstate.recognition) {

            rstate.recognition.stop();
            rstate.recognition = null;
          }

          editor.setData(
            rstate.stableText ||
            editor.getData()
          );

          setStatus(
            statusId,
            'Realtime selesai.'
          );
        }

        // ===================================
        // PINDAHKAN TOMBOL MIC KE SEBELAH ?
        // ===================================

        editor.on('instanceReady', function() {

          setTimeout(function() {

            const aboutButton =
              editor.container.findOne('.cke_button__about');

            const voiceButton =
              editor.container.findOne('.cke_button__voiceinput');

            if (!aboutButton || !voiceButton)
              return;

            // Buat separator seperti tombol CKEditor
            const separator =
              new CKEDITOR.dom.element('span');

            separator.addClass('cke_toolbar_separator');

            separator.insertAfter(aboutButton);
            voiceButton.insertAfter(separator);

            // Paksa tampilkan emoji
            voiceButton.setHtml(`
    <span style="
        font-size:16px;cursor:default;
        display:inline-block;
        line-height:16px;
    ">🎤</span>
`);

          }, 300);

        });

      }
    });
  }

  function replaceEditor(fieldName) {
    CKEDITOR.replace(fieldName, {
      extraPlugins: 'voiceinput',
    });
  }

  document.addEventListener('DOMContentLoaded', function() {
    replaceEditor('konten_keluhan');
    replaceEditor('konten_diagnosis');
  });
</script>

<div class="modal hide fade" id="mymodal">

</div>

<div class="modal hide fade" id="mymodal12">

</div>