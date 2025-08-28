<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	// $config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mpn_createdBy 	= $_SESSION['hris_EmpID'];
	$mpn_createdAt 	= date('Y/m/d H:i:s');
	$mpn_modifiedBy = $_SESSION['hris_EmpID'];
	$mpn_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idOverallGenarate'){

		$_SESSION['idNotedBy'] 			= $_POST['idNotedBy'];
		$_SESSION['idSubmittedTo'] 		= $_POST['idSubmittedTo'];
		$_SESSION['idSelectYear'] 		= $_POST['idSelectYear'];
		$_SESSION['idSelectMonth'] 		= $_POST['idSelectMonth'];
		$_SESSION['idSelectCategory'] 	= $_POST['idSelectCategory'];

	}


	include("conn_close.php");
	
 ?>