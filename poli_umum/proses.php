<?php

        // mengambil data dari yang dikirim dari form suratsakit.php 
        $kota       = $_POST['kota'];
        $tanggal    = $_POST['tanggal'];
		$tanggal1   = $_POST['tanggal1'];
		$tanggal2   = $_POST['tanggal2'];
		$lama       = $_POST['lama'];
		$nama       = $_POST['nama'];
        $umur       = $_POST['umur'];
        $pekerjaan  = $_POST['pekerjaan'];
        $alamat     = $_POST['alamat'];
        $diagnosa   = $_POST['diagnosa'];
        $dokter     = $_POST['dokter'];
    
    
        //mengambil dokumen surat
        $document = file_get_contents("SURAT.rtf");
     
    
        //mereplace semua kata yang ada di file dengan variabel
        $document = str_replace("#KOTA", $kota, $document);
        $document = str_replace("#TANGGAL",$tanggal, $document);
		$document = str_replace("#TANGGAL1", $tanggal1, $document);
		$document = str_replace("#TANGGAL2", $tanggal2, $document);
		$document = str_replace("#LAMA", $lama, $document);
		$document = str_replace("#NAMA", $nama, $document);
        $document = str_replace("#UMUR", $umur, $document); 
        $document = str_replace("#PEKERJAAN", $pekerjaan, $document);
        $document = str_replace("#ALAMAT", $alamat, $document);
        $document = str_replace("#DIAGNOSA", $diagnosa, $document);
        $document = str_replace("#DOKTER", $dokter, $document);
     
    
        // header untuk membuka file yang dihasilkan dengna aplikasi Ms. Word
        // nama file yang dihasilkan adalah surat izin.docx
        header("Content-type: application/msword");
        header("Content-disposition: inline; filename=surat.doc");
        header("Content-length: " . strlen($document));
        echo $document;
    ?>