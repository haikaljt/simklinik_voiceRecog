<?php
ob_start();
include("conn.php");

session_start();
if (isset($_SESSION['username2'])) {
    header('Location: home.php');
}

?>
<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js"> <!--<![endif]-->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <title>SIMPUS</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width">

    <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->

    <!--base css styles-->
    <link rel="stylesheet" href="administrator/assets/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="administrator/assets/bootstrap/bootstrap-responsive.min.css">
    <link rel="stylesheet" href="administrator/assets/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="administrator/assets/normalize/normalize.css">

    <!--page specific css styles-->

    <!--flaty css styles-->
    <link rel="stylesheet" href="administrator/css/flaty.css">
    <link rel="stylesheet" href="administrator/css/flaty-responsive.css">

    <link rel="shortcut icon" href="../images/favicon2.png">

    <script src="administrator/assets/modernizr/modernizr-2.6.2.min.js"></script>

</head>

<body class="login-page">
    <!--[if lt IE 7]>
            <p class="chromeframe">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">activate Google Chrome Frame</a> to improve your experience.</p>
        <![endif]-->

    <!-- BEGIN Main Content -->
    <div class="login-wrapper">
        <?php
        if (isset($_POST['test'])) {
            $user = $_POST['username'];
            $pass = md5($_POST['password']);

            $log = mysqli_query($conn, "select username,password,nama_pegawai,bagian from pegawai_administrasi where (username='$user' and password='$pass')");
            if (mysqli_num_rows($log) == 1) {
                $_SESSION['username'] = $_POST['username'];
                $fetch_qry = mysqli_fetch_array($log);
                if ($fetch_qry["bagian"] == 1) {
                    $bag1 = "Administrasi Pendaftaran";
                    $folder_kerja = '';
                    header('Location: home.php');
                } elseif ($fetch_qry["bagian"] == 2) {
                    $bag1 = "Administrasi Apotek";
                    $folder_kerja = '';
                    header('Location: apotek\home.php');
                } elseif ($fetch_qry["bagian"] == 3) {
                    $bag1 = "Administrator";
                    $folder_kerja = 'administrator';
                    header('Location: administrator\home.php');
                }

                $_SESSION['namauser'] = $fetch_qry["nama_pegawai"];
                $_SESSION['nmjns_user'] = $bag1;
                $_SESSION['jns_user'] = $fetch_qry["bagian"];
                $_SESSION['folder_kerja'] = $folder_kerja;
            } else {
                $log2 = mysqli_query($conn, "select username,password,poli,nama from pegawai where (username='$user' and password='$pass')");
                if (mysqli_num_rows($log2) == 1) {
                    $fetch_qry2 = mysqli_fetch_array($log2);
                    if ($fetch_qry2["poli"] == 1) {
                        $bag1 = "Poli Umum";
                        header('Location: poli_umum\home.php');
                    } elseif ($fetch_qry2["poli"] == 2) {
                        $bag1 = "Poli Gigi";
                        header('Location: poli_gigi\home.php');
                    } elseif ($fetch_qry2["poli"] == 3) {
                        $bag1 = "Poli P2";
                        header('Location: poli_p2\home.php');
                    } elseif ($fetch_qry2["poli"] == 4) {
                        $bag1 = "Poli KB";
                        header('Location: poli_kb\home.php');
                    } elseif ($fetch_qry2["poli"] == 5) {
                        $bag1 = "Poli KIA";
                        header('Location: poli_kia\home.php');
                    }
                    $_SESSION['username'] = $_POST['username'];
                    $_SESSION['namauser'] = $fetch_qry2["nama"];
                    $_SESSION['nmjns_user'] = $bag1;
                    $_SESSION['jns_user'] = '4';
                    $_SESSION['folder_kerja'] = '';
                } else {

        ?>
                    <div class="alert alert-error" style="margin-left:30%; margin-right:30%; font-size: 20px;">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <h3>Maaf.!!</h3>
                        <h4>Username dan Password yang Anda Inputkan Salah...!! ^_^... </h4>
                    </div>
        <?php
                }
            }
        }
        ?>
        <!-- BEGIN Login Form -->
        <form id="form-login" action="" method="post">
            <div align="center">
                <img src="administrator/img/Logo_hospital.png">
                <h3><strong>SIMPUS</strong></h3>
            </div>
            <hr />
            <div class="control-group">
                <div class="controls">
                    <input type="text" id="username" name="username" placeholder="Username" class="input-block-level" />
                </div>
            </div>
            <div class="control-group">
                <div class="controls">
                    <input type="password" id="password" name="password" placeholder="Password" class="input-block-level" />
                </div>
            </div>

            <div class="control-group">
                <div class="controls">
                    <button type="submit" class="btn btn-primary input-block-level" name="test" value="test">Sign In</button>
                </div>
            </div>

            <p class="clearfix">
                <!--a href="../" class="goto-login pull-left">← Back to Mechanicopy</a-->
            </p>
        </form>
        <!-- END Login Form -->



    </div>
    <!-- END Main Content -->

    <!--basic scripts-->
    <!--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>-->
    <script>
        window.jQuery || document.write('<script src="administrator/assets/jquery/jquery-1.10.1.min.js"><\/script>')
    </script>
    <script src="administrator/assets/bootstrap/bootstrap.min.js"></script>

    <script type="text/javascript">
        function goToForm(form) {
            $('.login-wrapper > form:visible').fadeOut(500, function() {
                $('#form-' + form).fadeIn(500);
            });
        }
        $(function() {
            $('.goto-login').click(function() {
                goToForm('login');
            });
            $('.goto-forgot').click(function() {
                goToForm('forgot');
            });
            $('.goto-register').click(function() {
                goToForm('register');
            });
        });
    </script>



</body>

</html>