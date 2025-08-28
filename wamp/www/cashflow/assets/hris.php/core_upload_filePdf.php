<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$idSerial 		= date('YHmids');
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$idEmpID 		= $_SESSION['idEmpID'];
	$atCounter  	= 0;

	if($_FILES["file"]["name"] != ''){

		$filename 	= $_FILES['file']['name'];
		$filesize 	= $_FILES['file']['size'];
		$filetemp 	= $_FILES['file']['tmp_name'];

		$file 		= explode(".", $filename);
		$file_ext 	= end($file);
		$ext 		= array("pdf");

		if(in_array($file_ext, $ext)){

			$location = "../../../motormate_hrms/dist/pdf/".$idEmpID.''.$filename;
			if(move_uploaded_file($filetemp, $location)){
				$q_update 	= "INSERT INTO uploadpdffile_history VALUES(null,'$idSerial','$idEmpID',
							'$location','$datenowtime','$hris_EmpID')";
				$r_update 	= mysqli_query($conhris,$q_update) or die(mysql_error());
				echo "1";
			}

		}else{

			echo "Only PDF File Allowed!";

		}

	}

	include("conn_close.php");
	
 ?>