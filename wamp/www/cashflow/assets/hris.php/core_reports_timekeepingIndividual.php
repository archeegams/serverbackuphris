<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];

	if($master_key === 'generateAttlog'){

		$EmployeeID 					= $_POST["EmployeeID"];
		$EmployeeAppID 					= $_POST["EmployeeAppID"];
		$EmployeePeriodCover 			= $_POST["EmployeePeriodCover"];
		$_SESSION['tkEmployeeID'] 		= $EmployeeID;
		$_SESSION['tkEmployeeAppID'] 	= $EmployeeAppID;
		$_SESSION['EmployeePeriodCover'] = $EmployeePeriodCover;

	}

	include("conn_close.php");
	
 ?>