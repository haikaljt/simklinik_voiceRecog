<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-dashboard"></i> Dashboard</h1>
                        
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
                        <li class="active">Dashboard</li>
                    </ul>
                </div>
<div class="row-fluid">
	<div class="box">
    	<div class="box-title">
    	<h3>Dashboard</h3>
        </div>
    
    <div class="box-content">
    <div align="center">
        <!-- <img src="img/logors.jpg" width="30%"> -->
<!--         <h1>Selamat Datang Administrator</h1>
        <h2>Sistem Informasi Rawat Jalan</h2> -->
           <!-- <canvas id="chart-area" height="300" width="300"></canvas> -->
        <div id="container" style="min-width: 310px; max-width: 800px; height: 400px; margin: 0 auto"></div>
    </div>
    
    
    </div>
    </div>
</div>
</div>
<?php
$base_url="http://".$_SERVER['SERVER_NAME'].dirname($_SERVER["REQUEST_URI"].'?').'/';
//echo $base_url;
            

//deteksi bulan aktif 
$date = new DateTime('now');
$date->modify('last day of this month');
//echo $date->format('Y-m-d');

$bulan = date('Y-m-d');
$tgl_awal_filter = date('Y-m-').'1';
$tgl_akhir_filter = $date->format('Y-m-d');

$tgl_awal = '1'.date('-m-Y');
$tgl_akhir = $date->format('d-m-Y');
//echo $bulan;
//DATE_FORMAT(riwayat_pasien.waktu, '%d-%m-%Y') as tgl,
  
  $sql_rekap="SELECT
DATE_FORMAT(riwayat_pasien.waktu, '%d') as tgl,
count(riwayat_pasien.id_riwayat_pasien) as jml
FROM
riwayat_pasien
INNER JOIN pasien ON riwayat_pasien.id_pasien = pasien.id_pasien
WHERE
riwayat_pasien.waktu >= '$tgl_awal_filter' AND
riwayat_pasien.waktu <= '$tgl_akhir_filter'
    GROUP BY
    date(riwayat_pasien.waktu) ORDER BY riwayat_pasien.waktu";

  $res = mysqli_query($conn,$sql_rekap);
  $fetch_res = mysqli_fetch_array($res);
  //echo $fetch_res[1];


?>

<script src="assets/highchart/code/highcharts.js"></script>
<script src="assets/highchart/code/modules/exporting.js"></script>
<script src="assets/highchart/code/modules/export-data.js"></script>


<!-- bar chart -->
<script type="text/javascript">
Highcharts.setOptions({
    lang: {
        decimalPoint: ',',
        thousandsSep: '.'
    }
});      
Highcharts.chart('container', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Data Rekap Kunjungan Pasien Tanggal : <?php echo $tgl_awal.' s/d '.$tgl_akhir;?>'
    },
    subtitle: {
        text: 'Source: Data Kunjungan Pasien tiap bulan'
    },
    xAxis: {
        categories: [
            'Tanggal'
        ],
        title: { text: 'Rekap' },
        crosshair: true
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Jml Tagihan'
        }
    },
    tooltip: {
        headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
            '<td style="padding:0"><b>{point.y:,.0f}</b></td></tr>',
        footerFormat: '</table>',
        shared: true,
        useHTML: true
    },
    plotOptions: {
        column: {
            
            pointPadding: 20,
            borderWidth: 0,
            dataLabels: {
              enabled: true,
              crop: false,
              overflow: 'none'
            }             
        },
        series: {
            pointWidth: 20,
            pointPadding: 0
            
        }

    },
    series: [
    <?php
      while($r = $res->fetch_array(MYSQLI_ASSOC)):
        $tgl= $r['tgl'];
        $jumlah = $r['jml'];        
        ?>
          {
            name: '<?php echo $tgl; ?>',
            data: [<?php echo $jumlah; ?>]
          },
        <?php  

      endwhile 
    ?>
    ]
});
    </script>





    <script type="text/javascript">

Highcharts.chart('container2', {
    chart: {
        type: 'bar'
    },
    title: {
        text: 'Historic World Population by Region'
    },
    subtitle: {
        text: 'Source: <a href="https://en.wikipedia.org/wiki/World_population">Wikipedia.org</a>'
    },
    xAxis: {
        categories: ['Africa', 'America', 'Asia', 'Europe', 'Oceania'],
        title: {
            text: null
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Population (millions)',
            align: 'high'
        },
        labels: {
            overflow: 'justify'
        }
    },
    tooltip: {
        valueSuffix: ' millions'
    },
    plotOptions: {
        bar: {
            dataLabels: {
                enabled: true
            }
        }
    },
    legend: {
        layout: 'vertical',
        align: 'right',
        verticalAlign: 'top',
        x: -40,
        y: 80,
        floating: true,
        borderWidth: 1,
        backgroundColor: ((Highcharts.theme && Highcharts.theme.legendBackgroundColor) || '#FFFFFF'),
        shadow: true
    },
    credits: {
        enabled: false
    },
    series: [{
        name: 'Year 1800',
        data: [107, 31, 635, 203, 2]
    }, {
        name: 'Year 1900',
        data: [133, 156, 947, 408, 6]
    }, {
        name: 'Year 2000',
        data: [814, 841, 3714, 727, 31]
    }, {
        name: 'Year 2016',
        data: [1216, 1001, 4436, 738, 40]
    }]
});
    </script>