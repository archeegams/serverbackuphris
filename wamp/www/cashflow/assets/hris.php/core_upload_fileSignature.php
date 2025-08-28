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
		$ext 		= array("png", "jpg", "jpeg");
		// $ext 		= array("png");
		if(in_array($file_ext, $ext)){
			$location = "../../../motormate_hrms/dist/signature/".$idEmpID.'_'.$idSerial.'.'.$file_ext;
			$imagelnk = "dist/signature/".$idEmpID."_".$idSerial.".".$file_ext;

			$q_delete = "SELECT * FROM incaseofemergency WHERE ice_emp_id='$idEmpID'";
			$r_delete = mysqli_query($conhris,$q_delete) or die(mysql_error());
			$d_delete = mysqli_num_rows($r_delete);
			if($d_delete > 0 ){
				while($d_delete = mysqli_fetch_assoc($r_delete)) {
					$src = "../../../motormate_hrms/".$d_delete['ice_signature'];
					// echo $src;
					if (@getimagesize($src)) {
						unlink($src);
					}
		    	}
			}

			if(move_uploaded_file($filetemp, $location)){
				// $_SESSION['employeeid'] = "";
				$q_update 	= "UPDATE incaseofemergency SET ice_signature='$imagelnk' WHERE 
							ice_emp_id='$idEmpID'";
				$r_update 	= mysqli_query($conhris,$q_update) or die(mysql_error());
				$q_insert 	= "INSERT INTO uploadsignature_history VALUES(null,'$idSerial','$idEmpID',
							'$location','$datenowtime','$hris_EmpID')";
				$r_insert 	= mysqli_query($conhris,$q_insert) or die(mysql_error());
				echo "Upload File is Successfully Copied and Saved!";
			}
		}else{
			echo "Only PNG Image Allowed!";
		}

	}

	include("conn_close.php");
	
 ?>