<?php
    ob_start();
	session_start();
	if (!isset($_SESSION['username'])) 
	{
		header('Location: ..\index.php');
	}
	include("conn.php");

    $user2=$_SESSION['username'];

    $query_pegawai = mysqli_query($conn,"select * from pegawai where username = '$user2'");
    $fetch_pegawai = mysqli_fetch_array($query_pegawai);
?>
<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title>Poli Umum</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width">
        <script type="text/javascript" src="../ckeditor/ckeditor.js"></script>

       
        <!--base css styles-->
        <link rel="stylesheet" href="../administrator/assets/bootstrap/bootstrap.min.css">
        <link rel="stylesheet" href="../administrator/assets/bootstrap/bootstrap-responsive.min.css">
        <link rel="stylesheet" href="../administrator/assets/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="../administrator/assets/normalize/normalize.css">

<link rel="stylesheet" href="../administrator/assets/prettyPhoto/css/prettyPhoto.css">
        <link rel="stylesheet" type="text/css" href="../administrator/assets/chosen-bootstrap/chosen.min.css" />
        <!--page specific css styles-->
        <link rel="stylesheet" type="text/css" href="../administrator/assets/chosen-bootstrap/chosen.min.css" />
        <link rel="stylesheet" type="text/css" href="../administrator/assets/jquery-tags-input/jquery.tagsinput.css" />
        <link rel="stylesheet" type="text/css" href="../administrator/assets/bootstrap-fileupload/bootstrap-fileupload.css" />
        <link rel="stylesheet" type="text/css" href="../administrator/assets/bootstrap-colorpicker/css/colorpicker.css" />
        <link rel="stylesheet" type="text/css" href="../administrator/assets/bootstrap-timepicker/compiled/timepicker.css" />
        <link rel="stylesheet" type="text/css" href="../administrator/assets/clockface/css/clockface.css" />
        <link rel="stylesheet" type="text/css" href="../administrator/assets/bootstrap-datepicker/css/datepicker.css" />
        <link rel="stylesheet" type="text/css" href="../administrator/assets/bootstrap-daterangepicker/daterangepicker.css" />
        <link rel="stylesheet" type="text/css" href="../administrator/assets/bootstrap-switch/static/stylesheets/bootstrap-switch.css" />
        <link rel="stylesheet" type="text/css" href="../administrator/assets/bootstrap-wysihtml5/bootstrap-wysihtml5.css" />

        <!--flaty css styles-->
        <link rel="stylesheet" href="../administrator/css/flaty.css">
        <link rel="stylesheet" href="../administrator/css/flaty-responsive.css">

        <link rel="shortcut icon" href="../images/favicon2.png">

        <script src="../administrator/assets/modernizr/modernizr-2.6.2.min.js"></script>




     
    </head>
    <body class="skin-orange">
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
                                <img class="nav-user-photo" width="70" height="68" src="../administrator/img/demo/avatar/avatar2.jpg" alt="" />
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

                    
                    
<!--                     <li>
                        <a href="?page=antrian_poli_umum">
                            <i class="icon-globe"></i>
                            <span>Antrian</span>
                        </a>
                    </li> -->
                    
                    <!--li>
                        <a href="?page=penyakit" class="dropdown-toggle">
                            <i class="icon-desktop"></i>
                            <span>Penyakit</span>
                            <b class="arrow icon-angle-right"></b>
                        </a>

                        
                        <ul class="submenu">
                            <li><a href="?page=admin_kelurahan">Kelurahan</a></li>
                            <li><a href="?page=admin_kecamatan">Kecamatan</a></li>
                        </ul>
                        
                    </li-->

                    <li>
                        <a href="?page=data_pemeriksaan" class="dropdown-toggle">
                            <i class="icon-book"></i>
                            <span>Data Pemeriksaan </span>
                            
                        </a>

                    </li>
                    
                    
                    <li>
                        <a href="?page=data_pasien" class="dropdown-toggle">
                            <i class="icon-user"></i>
                            <span>Data Pasien </span>
                            
                        </a>

                    </li>
                    
                    <li>
                        <a href="?page=suratsakit" class="dropdown-toggle">
                            <i class="icon-book"></i>
                            <span>Surat Sakit </span>
                            
                        </a>

                    </li>
                   
                    
                    <li>
                        <a href="#" class="dropdown-toggle">
                            <i class="icon-folder-open-alt"></i>
                            <span>Data Laporan</span>
                            <b class="arrow icon-angle-right"></b>
                        </a>

                        <ul class="submenu">
                            <li><a href="?page=laporan_pemeriksaan">Laporan Pemeriksaan</a></li>
                            <li><a href="?page=kunjungan_pasien">Kunjungan Pasien</a></li>
                            <li><a href="?page=lap_data_pasien">Data Pasien Detail</a></li>
                        </ul>
                        
                    </li>


                    <!--li>
                        <a href="?page=payment" class="dropdown-toggle">
                            <i class="icon-money"></i>
                            <span>Payment Confirmation </span>
                            
                        </a>

                    </li-->

                    
                    
                    
                    <!--li>
                        <a href="?page=gallery">
                            <i class="icon-picture"></i>
                            <span>User Map</span>
                        </a>
                    </li-->
                    

                   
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

                <?php require "content.php"; ?>
                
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
        <script>window.jQuery || document.write('<script src="../administrator/assets/jquery/jquery-1.10.1.min.js"><\/script>')</script>
        <script src="../administrator/assets/bootstrap/bootstrap.min.js"></script>
        <script src="../administrator/assets/nicescroll/jquery.nicescroll.min.js"></script>

        <!--page specific plugin scripts-->
        <script src="../administrator/assets/flot/jquery.flot.js"></script>
        <script src="../administrator/assets/flot/jquery.flot.resize.js"></script>
        <script src="../administrator/assets/flot/jquery.flot.pie.js"></script>
        <script src="../administrator/assets/flot/jquery.flot.stack.js"></script>
        <script src="../administrator/assets/flot/jquery.flot.crosshair.js"></script>
        <script src="../administrator/assets/flot/jquery.flot.tooltip.min.js"></script>
        <script src="../administrator/assets/sparkline/jquery.sparkline.min.js"></script>
        

        <!--page specific plugin scripts-->
        <script type="text/javascript" src="../administrator/assets/jquery-validation/dist/jquery.validate.min.js"></script>
        <script type="text/javascript" src="../administrator/assets/jquery-validation/dist/additional-methods.min.js"></script>

       <!--page specific plugin scripts-->
        <script type="text/javascript" src="../administrator/assets/data-tables/jquery.dataTables.js"></script>
        <script type="text/javascript" src="../administrator/assets/data-tables/DT_bootstrap.js"></script>
        
        <!--page specific plugin scripts-->
        <script type="text/javascript" src="../administrator/assets/chosen-bootstrap/chosen.jquery.min.js"></script>
        <script type="text/javascript" src="../administrator/assets/bootstrap-inputmask/bootstrap-inputmask.min.js"></script>
        <script type="text/javascript" src="../administrator/assets/jquery-tags-input/jquery.tagsinput.min.js"></script>
        <script type="text/javascript" src="../administrator/assets/bootstrap-fileupload/bootstrap-fileupload.min.js"></script>
        <script type="text/javascript" src="../administrator/assets/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
        <script type="text/javascript" src="../administrator/assets/bootstrap-timepicker/js/bootstrap-timepicker.js"></script>
        <script type="text/javascript" src="../administrator/assets/clockface/js/clockface.js"></script>
        <script type="text/javascript" src="../administrator/assets/bootstrap-switch/static/js/bootstrap-switch.js"></script>
        <script type="text/javascript" src="../administrator/assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script type="text/javascript" src="../administrator/assets/bootstrap-daterangepicker/date.js"></script>
        <script src="../administrator/assets/prettyPhoto/js/jquery.prettyPhoto.js"></script>
        <script src="../administrator/assets/chosen-bootstrap/chosen.jquery.min.js"></script>
        
        <script src="../administrator/assets/flot/jquery.flot.js"></script>
        <script src="../administrator/assets/flot/jquery.flot.resize.js"></script>
        <script src="../administrator/assets/flot/jquery.flot.pie.js"></script>
        <script src="../administrator/assets/flot/jquery.flot.stack.js"></script>
        <script src="../administrator/assets/flot/jquery.flot.crosshair.js"></script>

        <!--flaty scripts-->
        <script type="text/javascript" src="../administrator/assets/tableExport/libs/FileSaver/FileSaver.min.js"></script>
        <script type="text/javascript" src="../administrator/assets/tableExport/libs/js-xlsx/xlsx.core.min.js"></script>
        <script type="text/javascript" src="../administrator/assets/tableExport/libs/jsPDF/jspdf.min.js"></script>
        <script type="text/javascript" src="../administrator/assets/tableExport/libs/jsPDF-AutoTable/jspdf.plugin.autotable.js"></script>
        <script type="text/javascript" src="../administrator/assets/tableExport/libs/es6-promise/es6-promise.auto.min.js"></script>
        <script type="text/javascript" src="../administrator/assets/tableExport/libs/html2canvas/html2canvas.min.js"></script>
        <script type="text/javascript" src="../administrator/assets/tableExport/tableExport.min.js"></script>
        <!--flaty scripts-->
        <script src="../administrator/js/flaty.js"></script>
  <script type="text/javaScript">
    $("#table2").dataTable({aLengthMenu:[[10,15,25,50,100,-1],[10,15,25,50,100,"All"]],iDisplayLength:10,oLanguage:{sLengthMenu:"_MENU_ Records per page",sInfo:"_START_ - _END_ of _TOTAL_",sInfoEmpty:"0 - 0 of 0",oPaginate:{sPrevious:"Prev",sNext:"Next"}},aoColumnDefs:[{bSortable:false,aTargets:[0]}]});


    function doExport(selector, params) {
      //alert('test');
      var options = {
        //ignoreRow: [1,11,12,-2],
        //ignoreColumn: [0,-1],
        //pdfmake: {enabled: true},
        tableName: 'Table name'
      };

      jQuery.extend(true, options, params);

      $(selector).tableExport(options);
    }

    /**
     * @return {string}
     */
    function DoOnCellHtmlData(cell, row, col, data) {
      var result = "";
      if (data !== "") {
        var html = $.parseHTML( data );

        $.each( html, function() {
          if ( typeof $(this).html() === 'undefined' )
            result += $(this).text();
          else if ( $(this).is("input") )
            result += $('#'+$(this).attr('id')).val();
          else if ( $(this).is("select") )
            result += $('#'+$(this).attr('id')+" option:selected").text();
          else if ( $(this).hasClass('no_export') !== true )
            result += $(this).html();
        });
      }
      return result;
    }

    function DoOnCsvCellData(cell, row, col, data) {
      var result = data;
      if (result !== "" && row > 0 && col === 0) {
        result = "\x1F" + data;
      }
      return result;
    }

    function DoOnXlsxCellData(cell, row, col, data) {
      var result = data;
      if (result !== "" && (row < 1 || col !== 0)) {
        if ( result === +result )
          result = +result;
      }
      return result;
    }

    /**
     * @return {string}
     */
    function DoOnMsoNumberFormat(cell, row, col) {
      var result = "";
      if (row > 0 && col === 0)
        result = "\\@";
      return result;
    }

  </script>

    </body>
</html>
