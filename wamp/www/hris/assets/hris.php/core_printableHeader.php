<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$currentdate 	= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$headercompID 	= $_SESSION['headercompID'];

	if($master_key === 'printableHeader'){

		if($headercompID == null){

			$headerLink = "../../../motormate_hrms/dist/header/1.png";

		}else{
			
			$src = "../../../motormate_hrms/dist/header/".$headercompID.".png";
			if (@getimagesize($src)) {
				$headerLink = "../../../motormate_hrms/dist/header/".$headercompID.".png";
			}else{
				$headerLink = "../../../motormate_hrms/dist/header/1.png";
			}

		}
			
		echo $headerLink;
	}

	include("conn_close.php");
	
 ?>