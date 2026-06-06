<div id="content">
<!-- BEGIN Content -->
            <div class="page-title">
                    <div>
                        <h1><i class="icon-list-ul"></i> Surat Sakit</h1>
                        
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
                        <li>Surat Sakit 
                        
                    </ul>
                </div>
 
    
	<head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">-->
    </head>
    <div class="box box-pink">
    <div class="box-title">
	<h3>Surat Sakit</h3>
	</div>
	<div class="box-content">
    
    <body>
        <div class="container col-lg-5">
            <div class="card mt-4">
                <form action="proses.php" method="post">
                    <div class="card-body">
					<div class="span6">
                        <div class="form-group mb-2">
                            <label for="">Kota</label>
                            <input type="text" name="kota" class="form-control">
                        </div>
					</div>
					<div class="span6">
                        <div class="form-group mb-2">
                            <label for="">Tanggal Surat Dikluarkan</label>
                            <input type="date" name="tanggal" class="form-control">
                        </div>
					</div>
					<div class="span6">
						<div class="form-group mb-2">
                            <label for="">Tanggal Mulai Istirahat</label>
                            <input type="date" name="tanggal1" class="form-control">
                        </div>
					</div>
						<div class="form-group mb-2">
                            <label for="">Tanggal Akhir Istirahat</label>
                            <input type="date" name="tanggal2" class="form-control">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Lama Istirahat</label>
                            <input type="text" name="lama" class="form-control">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Nama Pasien</label>
                            <input type="text" name="nama" class="form-control">
                        </div>
						<div class="span6">
						<div class="form-group mb-2">
                            <label for="">Umur Pasien</label>
                            <input type="text" name="umur" class="form-control">
                        </div>
						</div>
						<div class="form-group mb-2">
                            <label for="">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control">
                        </div>
						<div class="span6">
                        <div class="form-group mb-2">
                            <label for="">Alamat</label>
                           <textarea name="alamat" class="form-control" rows="3"></textarea>
                        </div>
						</div>
                        <div class="form-group mb-2">
                            <label for="">Diagnosa</label>
                            <textarea name="diagnosa" class="form-control" rows="3"></textarea>
                        </div>
						<div class="span6">
                        <div class="form-group mb-2">
                            <label for="">Dokter</label>
                            <input type="text" name="dokter" class="form-control">
                        </div>
						</div>
                        <div class="form-group mb-2">
                            <button type="submit" class="btn btn-success">Kirim</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
	</div>
    </body>
    </html>
	

</div>

<div class="modal hide fade" id="mymodal">
            
</div>

<div class="modal hide fade" id="mymodal12">
            
</div>