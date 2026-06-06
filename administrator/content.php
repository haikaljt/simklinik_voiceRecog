<?php
if(isset($_GET['page'])){
	$page=$_GET['page'];	
	$file="$page.php";
  //echo "poliX=".$_GET['poli'];

	if (!file_exists($file)){
    if(isset($_GET['poli'])){
      $poli=$_GET['poli'];
      $file="../".$poli."/$page.php";
      //echo "<br>".$file;

      if (!file_exists($file)){
        include ("dashboard.php");
      }else{
        include ("$file");
      }    
    }

		//include ("dashboard.php");
	}else{
		include ("$page.php");
	}
}else{
  //echo "poliY=".$_GET['poli'];

  if(isset($_GET['poli'])){
    $poli=$_GET['poli'];
    $file="../".$poli."$page.php";
    
    if (!file_exists($file)){
      include ("dashboard.php");
    }else{
      include ("$page.php");
    }    
  } else {
    include ("dashboard.php");
  }
	
}
?>
