<?php
    ob_start();
	session_start();
	if (!isset($_SESSION['username'])) 
	{
		header('Location: index.php');
	}
	include("conn.php");

    $user2=$_SESSION['username'];

    $query_pegawai_admin = mysqli_query($conn,"select * from pegawai_administrasi where username = '$user2'");
    $fetch_pegawai_admin = mysqli_fetch_array($query_pegawai_admin);
?>
<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title>Pendaftaran</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width">

        <!-- Place favicon.ico and apple-touch-icon.png in the root directory -->
        <script type="text/javascript" src="ckeditor/ckeditor.js"></script>
        <!--base css styles-->
        <link rel="stylesheet" href="administrator/assets/bootstrap/bootstrap.min.css">
        <link rel="stylesheet" href="administrator/assets/bootstrap/bootstrap-responsive.min.css">
        <link rel="stylesheet" href="administrator/assets/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="administrator/assets/normalize/normalize.css">

<link rel="stylesheet" href="administrator/assets/prettyPhoto/css/prettyPhoto.css">
        <link rel="stylesheet" type="text/css" href="administrator/assets/chosen-bootstrap/chosen.min.css" />
        <!--page specific css styles-->
        <link rel="stylesheet" type="text/css" href="administrator/assets/chosen-bootstrap/chosen.min.css" />
        <link rel="stylesheet" type="text/css" href="administrator/assets/jquery-tags-input/jquery.tagsinput.css" />
        <link rel="stylesheet" type="text/css" href="administrator/assets/bootstrap-fileupload/bootstrap-fileupload.css" />
        <link rel="stylesheet" type="text/css" href="administrator/assets/bootstrap-colorpicker/css/colorpicker.css" />
        <link rel="stylesheet" type="text/css" href="administrator/assets/bootstrap-timepicker/compiled/timepicker.css" />
        <link rel="stylesheet" type="text/css" href="administrator/assets/clockface/css/clockface.css" />
        <link rel="stylesheet" type="text/css" href="administrator/assets/bootstrap-datepicker/css/datepicker.css" />
        <link rel="stylesheet" type="text/css" href="administrator/assets/bootstrap-daterangepicker/daterangepicker.css" />
        <link rel="stylesheet" type="text/css" href="administrator/assets/bootstrap-switch/static/stylesheets/bootstrap-switch.css" />
        <link rel="stylesheet" type="text/css" href="administrator/assets/bootstrap-wysihtml5/bootstrap-wysihtml5.css" />

        <!--flaty css styles-->
        <link rel="stylesheet" href="administrator/css/flaty.css">
        <link rel="stylesheet" href="administrator/css/flaty-responsive.css">

        <link rel="shortcut icon" href="../images/favicon2.png">

        <script src="administrator/assets/modernizr/modernizr-2.6.2.min.js"></script>




     
    </head>
    <?php 
    if (($_SESSION['jns_user'])=='1') {
      ?>
      <body class="skin-green">
      <?php
    }  
    elseif (($_SESSION['jns_user'])=='3') {      
    ?>
      <body class="skin-blue">
      <?php
    }
    ?>    

        <!--[if lt IE 7]>
            <p class="chromeframe">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> or <a href="http://www.google.com/chromeframe/?redirect=true">activate Google Chrome Frame</a> to improve your experience.</p>
        <![endif]-->

        <!-- BEGIN Theme Setting -->
        <div id="theme-setting">
            <a href="#"><i class="icon-gears icon-2x"></i></a>
            <ul>
                <li>
                    <span>Skin</span>
                    <ul class="colors" data-target="body" data-prefix="skin-">
                        <li class="active"><a class="blue" href="#"></a></li>
                        <li><a class="red" href="#"></a></li>
                        <li><a class="green" href="#"></a></li>
                        <li><a class="orange" href="#"></a></li>
                        <li><a class="yellow" href="#"></a></li>
                        <li><a class="pink" href="#"></a></li>
                        <li><a class="magenta" href="#"></a></li>
                        <li><a class="gray" href="#"></a></li>
                        <li><a class="black" href="#"></a></li>
                    </ul>
                </li>
                <li>
                    <span>Navbar</span>
                    <ul class="colors" data-target="#navbar" data-prefix="navbar-">
                        <li class="active"><a class="blue" href="#"></a></li>
                        <li><a class="red" href="#"></a></li>
                        <li><a class="green" href="#"></a></li>
                        <li><a class="orange" href="#"></a></li>
                        <li><a class="yellow" href="#"></a></li>
                        <li><a class="pink" href="#"></a></li>
                        <li><a class="magenta" href="#"></a></li>
                        <li><a class="gray" href="#"></a></li>
                        <li><a class="black" href="#"></a></li>
                    </ul>
                </li>
                <li>
                    <span>Sidebar</span>
                    <ul class="colors" data-target="#main-container" data-prefix="sidebar-">
                        <li class="active"><a class="blue" href="#"></a></li>
                        <li><a class="red" href="#"></a></li>
                        <li><a class="green" href="#"></a></li>
                        <li><a class="orange" href="#"></a></li>
                        <li><a class="yellow" href="#"></a></li>
                        <li><a class="pink" href="#"></a></li>
                        <li><a class="magenta" href="#"></a></li>
                        <li><a class="gray" href="#"></a></li>
                        <li><a class="black" href="#"></a></li>
                    </ul>
                </li>
                <li>
                    <span></span>
                    <a data-target="navbar" href="#"><i class="icon-check-empty"></i> Fixed Navbar</a>
                    <a class="pull-right visible-desktop" data-target="sidebar" href="#"><i class="icon-check-empty"></i> Fixed Sidebar</a>
                </li>
            </ul>
        </div>
        <!-- END Theme Setting -->

        <!-- BEGIN Navbar -->
        <div id="navbar" class="navbar">
            <div class="navbar-inner">
                <div class="container-fluid">
                    <!-- BEGIN Brand -->
                    <a href="#" class="brand">
                        <small>
                            <i class="icon-book"></i>
                            <?php
                              if (isset($_SESSION['nmjns_user'])) 
                              {
                                echo "Jns user: ".$_SESSION['nmjns_user']." (".$_SESSION['jns_user'].")";
                              }
                            ?>  
                        </small>
                    </a>
                    <!-- END Brand -->

                    <!-- BEGIN Responsive Sidebar Collapse -->
                    <a href="#" class="btn-navbar collapsed" data-toggle="collapse" data-target=".nav-collapse">
                        <i class="icon-reorder"></i>
                    </a>
                    <!-- END Responsive Sidebar Collapse -->

                    <!-- BEGIN Navbar Buttons -->
                    <ul class="nav flaty-nav pull-right">
                       

                        

                        <!-- BEGIN Button User -->
                        <li class="user-profile">
                            <a data-toggle="dropdown" href="#" class="user-menu dropdown-toggle">
                                <img class="nav-user-photo" width="70" height="68" src="administrator/img/demo/avatar/avatar2.jpg" alt="" />
                                <span class="hidden-phone" id="user_info">
                            <?php
                              if (isset($_SESSION['namauser'])) 
                              {
                                echo $_SESSION['namauser'];
                              }
                            ?>  
                                </span>
                                <i class="icon-caret-down"></i>
                            </a>

                            <!-- BEGIN User Dropdown -->
                            <ul class="dropdown-menu dropdown-navbar" id="user_menu">
                                
                                <li>
                                    <a href="logout.php">
                                        <i class="icon-off"></i>
                                        Logout
                                    </a>
                                </li>
                            </ul>
                            <!-- BEGIN User Dropdown -->
                        </li>
                        <!-- END Button User -->
                    </ul>
                    <!-- END Navbar Buttons -->
                </div><!--/.container-fluid-->
            </div><!--/.navbar-inner-->
        </div>
        <!-- END Navbar -->

        <!-- BEGIN Container -->
        <div class="container-fluid" id="main-container">
            <!-- BEGIN Sidebar -->
            <div id="sidebar" class="nav-collapse">
                <!-- BEGIN Navlist -->
                <ul class="nav nav-list">
                    <!-- BEGIN Search Form -->
                    <li>
                        <form target="#" method="GET" class="search-form">
                            <span class="search-pan">
                                
                            </span>
                        </form>
                    </li>
                    <!-- END Search Form -->
                    <li>
                        <a href="home.php">
                            <i class="icon-dashboard"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <?php
                    if (($_SESSION['jns_user'])=='1') {
                      ?>

                    <li>
                        <a href="#" class="dropdown-toggle">
                            <i class="icon-list-ul"></i>
                            <span>Registrasi</span>
                            <b class="arrow icon-angle-right"></b>
                        </a>

                        <!-- BEGIN Submenu -->
                        <ul class="submenu">
                            <li><a href="?page=pasien_baru">Pasien Baru</a></li>
                            <li><a href="?page=data_pasien">Data Pasien</a></li>
                          
                        </ul>
                        <!-- END Submenu -->
                    </li>
                    
<!--                     <li>
                        <a href="?page=antrian">
                            <i class="icon-globe"></i>
                            <span>Antrian Poli</span>
                        </a>
                    </li> -->
                      <?php
                    }
                    ?>


                    

                   
                </ul>
                <!-- END Navlist -->

                <!-- BEGIN Sidebar Collapse Button -->
                <div id="sidebar-collapse" class="visible-desktop">
                    <i class="icon-double-angle-left"></i>
                </div>
                <!-- END Sidebar Collapse Button -->
            </div>
            <!-- END Sidebar -->

            <!-- BEGIN Content -->
            <div id="main-content">
                <!-- BEGIN Page Title -->
                
                <!-- END Breadcrumb -->
                <?php 
                if (($_SESSION['jns_user'])=='1') {
                  require "content.php";
                }  
                elseif (($_SESSION['jns_user'])=='3') {      
                  require "administrator\content.php";
                }
                ?> 

                
                <footer>
                    <p>Copyright Ti_Art © SIMPUS. All Right Reserved</p>
                </footer>

                <a id="btn-scrollup" class="btn btn-circle btn-large" href="#"><i class="icon-chevron-up"></i></a>
            </div>
            <!-- END Content -->
        </div>
        <!-- END Container -->


        <!--basic scripts-->
        <!--<script src="//ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>-->
        <script>window.jQuery || document.write('<script src="administrator/assets/jquery/jquery-1.10.1.min.js"><\/script>')</script>
        <script src="administrator/assets/bootstrap/bootstrap.min.js"></script>
        <script src="administrator/assets/nicescroll/jquery.nicescroll.min.js"></script>

        <!--page specific plugin scripts-->
        <script src="administrator/assets/flot/jquery.flot.js"></script>
        <script src="administrator/assets/flot/jquery.flot.resize.js"></script>
        <script src="administrator/assets/flot/jquery.flot.pie.js"></script>
        <script src="administrator/assets/flot/jquery.flot.stack.js"></script>
        <script src="administrator/assets/flot/jquery.flot.crosshair.js"></script>
        <script src="administrator/assets/flot/jquery.flot.tooltip.min.js"></script>
        <script src="administrator/assets/sparkline/jquery.sparkline.min.js"></script>
        

        <!--page specific plugin scripts-->
        <script type="text/javascript" src="administrator/assets/jquery-validation/dist/jquery.validate.min.js"></script>
        <script type="text/javascript" src="administrator/assets/jquery-validation/dist/additional-methods.min.js"></script>

       <!--page specific plugin scripts-->
        <script type="text/javascript" src="administrator/assets/data-tables/jquery.dataTables.js"></script>
        <script type="text/javascript" src="administrator/assets/data-tables/DT_bootstrap.js"></script>
        
        <!--page specific plugin scripts-->
        <script type="text/javascript" src="administrator/assets/chosen-bootstrap/chosen.jquery.min.js"></script>
        <script type="text/javascript" src="administrator/assets/bootstrap-inputmask/bootstrap-inputmask.min.js"></script>
        <script type="text/javascript" src="administrator/assets/jquery-tags-input/jquery.tagsinput.min.js"></script>
        <script type="text/javascript" src="administrator/assets/bootstrap-fileupload/bootstrap-fileupload.min.js"></script>
        <script type="text/javascript" src="administrator/assets/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
        <script type="text/javascript" src="administrator/assets/bootstrap-timepicker/js/bootstrap-timepicker.js"></script>
        <script type="text/javascript" src="administrator/assets/clockface/js/clockface.js"></script>
        <script type="text/javascript" src="administrator/assets/bootstrap-switch/static/js/bootstrap-switch.js"></script>
        <script type="text/javascript" src="administrator/assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script type="text/javascript" src="administrator/assets/bootstrap-daterangepicker/date.js"></script>
        <script src="administrator/assets/prettyPhoto/js/jquery.prettyPhoto.js"></script>
        <script src="administrator/assets/chosen-bootstrap/chosen.jquery.min.js"></script>
        
        <script src="administrator/assets/flot/jquery.flot.js"></script>
        <script src="administrator/assets/flot/jquery.flot.resize.js"></script>
        <script src="administrator/assets/flot/jquery.flot.pie.js"></script>
        <script src="administrator/assets/flot/jquery.flot.stack.js"></script>
        <script src="administrator/assets/flot/jquery.flot.crosshair.js"></script>

        <!--flaty scripts-->
        <script src="administrator/js/flaty.js"></script>

    </body>
</html>
