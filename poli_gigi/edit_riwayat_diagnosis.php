<?php
include("conn.php");

$idp = isset($_REQUEST['idp']) ? $_REQUEST['idp'] : '';
$edit_id = isset($_REQUEST['edit']) ? $_REQUEST['edit'] : (isset($_REQUEST['ri']) ? $_REQUEST['ri'] : '');

$diagnosis_url = rtrim(dirname($_SERVER['PHP_SELF']), "\\/") . '/home.php?page=diagnosis_pasien&idp=' . rawurlencode($idp);

$patient = null;
$riwayat = null;

if ($idp != '') {
  $q = mysqli_query($conn, "select * from pasien as a, jenis_pasien as b where a.id_pasien = '$idp' and a.id_jenis_pasien=b.id_jenis_pasien");
  if ($q) $patient = mysqli_fetch_array($q);
}

// keep compatibility with templates that expect $fetch_pas numeric indexes
if ($patient) $fetch_pas = $patient;

if ($edit_id != '') {
  $qr = mysqli_query($conn, "select * from riwayat_pasien where id_riwayat_pasien = '$edit_id' and id_pasien = '$idp'");
  if ($qr) $riwayat = mysqli_fetch_array($qr);
}

if (isset($_POST['save_diag'])) {
  $konten = $_POST['konten_keluhan'];
  $diagnosis = isset($_POST['konten_diagnosis']) ? $_POST['konten_diagnosis'] : '';
  $poli = $_POST['poli'];
  $edit_form_id = $_POST['edit_id'];

  if ($edit_form_id != '') {
    $upd = mysqli_query($conn, "update riwayat_pasien set keluhan='$konten', diagnosis='$diagnosis', poli='$poli' where id_riwayat_pasien='$edit_form_id' and id_pasien='$idp'");
    if ($upd) {
      header('Location: ' . $diagnosis_url);
      exit;
    } else {
      $error = 'Gagal memperbarui riwayat.';
    }
  }
}
?>

<div id="content">
  <div class="page-title">
    <div>
      <h1><i class="icon-list-ul"></i> Edit Diagnosa</h1>
    </div>
  </div>

  <div id="breadcrumbs">
    <ul class="breadcrumb">
      <li>
        <i class="icon-home"></i>
        <a href="home.php">Home</a>
        <span class="divider"><i class="icon-angle-right"></i></span>
      </li>
      <li>Edit Diagnosa
    </ul>
  </div>

  <?php if (!empty($error)) { ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
  <?php } ?>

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
        <h3>Edit Riwayat</h3>
      </div>
      <div class="box-content">
        <form method="post" action="" class="form-horizontal">
          <div class="control-group">
            <label class="control-label">Keluhan</label>
            <div class="controls">
              <textarea id="konten_keluhan" name="konten_keluhan"><?php echo $riwayat ? $riwayat['keluhan'] : ''; ?></textarea>
              <div id="voice-status-keluhan" style="margin-top:6px;color:#555;font-size:0.9em;">Tekan tombol mic pada toolbar untuk mulai rekaman.</div>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label">Diagnosis</label>
            <div class="controls">
              <textarea id="konten_diagnosis" name="konten_diagnosis"><?php echo $riwayat ? $riwayat['diagnosis'] : ''; ?></textarea>
              <div id="voice-status-diagnosis" style="margin-top:6px;color:#555;font-size:0.9em;">Tekan tombol mic pada toolbar untuk mulai rekaman.</div>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label">Poli</label>
            <div class="controls">
              <select name="poli" class="input-xlarge">
                <option value="0">Pilih Poli : </option>
                <?php
                $qp = mysqli_query($conn, "select * from poli");
                while ($fp = mysqli_fetch_array($qp)) {
                  $sel = ($riwayat && $riwayat['poli'] == $fp[0]) ? 'selected' : '';
                  echo "<option value=\"$fp[0]\" $sel>$fp[1]</option>";
                }
                ?>
              </select>
            </div>
          </div>

          <input type="hidden" name="edit_id" value="<?php echo $riwayat ? $riwayat['id_riwayat_pasien'] : $edit_id; ?>">
          <input type="hidden" name="idp" value="<?php echo $idp; ?>">

          <div class="control-group">
            <div class="controls">
              <button type="submit" name="save_diag" class="btn btn-primary">Simpan Perubahan</button>
              <a href="<?php echo $diagnosis_url; ?>" class="btn">Batal</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  function setStatus(statusId, text) {
    const el = document.getElementById(statusId);
    if (el) el.textContent = text;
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

        function getRecognitionState(editor) {
          if (!editor._recogState) editor._recogState = {
            recognizing: false,
            stableText: ''
          };
          return editor._recogState;
        }

        function setEditorPreview(editor, stable, interim) {
          editor.setData((stable || '') + (stable && interim ? ' ' : '') + (interim || ''));
        }

        function startSpeechRecognition(editor, statusId) {
          const Rec = window.SpeechRecognition || window.webkitSpeechRecognition;
          if (!Rec) {
            setStatus(statusId, 'Browser tidak mendukung SpeechRecognition.');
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
            setStatus(statusId, 'Mendengarkan...');
          };
          r.onresult = function(ev) {
            let interim = '';
            for (let i = ev.resultIndex; i < ev.results.length; ++i) {
              const res = ev.results[i];
              if (res.isFinal) {
                rstate.stableText = (rstate.stableText ? rstate.stableText + ' ' : '') + res[0].transcript.trim();
              } else {
                interim += res[0].transcript;
              }
            }
            setEditorPreview(editor, rstate.stableText, interim);
          };
          r.onerror = function() {
            setStatus(statusId, 'SpeechRecognition error');
          };
          r.onend = function() {
            rstate.recognizing = false;
            rstate.recognition = null;
            editor.setData(rstate.stableText || '');
            setStatus(statusId, 'Realtime selesai.');
          };
          r.start();
        }

        function stopSpeechRecognition(editor, statusId) {
          const rstate = getRecognitionState(editor);
          rstate.recognizing = false;
          if (rstate.recognition) {
            rstate.recognition.stop();
            rstate.recognition = null;
          }
          editor.setData(rstate.stableText || editor.getData());
          setStatus(statusId, 'Realtime selesai.');
        }
        editor.on('instanceReady', function() {
          setTimeout(function() {
            const aboutButton = editor.container.findOne('.cke_button__about');
            const voiceButton = editor.container.findOne('.cke_button__voiceinput');
            if (!aboutButton || !voiceButton) return;
            const separator = new CKEDITOR.dom.element('span');
            separator.addClass('cke_toolbar_separator');
            separator.insertAfter(aboutButton);
            voiceButton.insertAfter(separator);
            voiceButton.setHtml('<span style="font-size:16px;cursor:default;display:inline-block;line-height:16px;">🎤</span>');
          }, 300);
        });
      }
    });
  }

  function replaceEditor(fieldName) {
    CKEDITOR.replace(fieldName, {
      extraPlugins: 'voiceinput'
    });
  }
  document.addEventListener('DOMContentLoaded', function() {
    replaceEditor('konten_keluhan');
    replaceEditor('konten_diagnosis');
  });
</script>