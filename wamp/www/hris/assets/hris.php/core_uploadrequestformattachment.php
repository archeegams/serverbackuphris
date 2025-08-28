<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$brfha_createdBy 	= $_SESSION['hris_EmpID'];
	$brfha_createdAt	= date('Y-m-d H:i:s');
	$brfha_modifiedBy 	= $_SESSION['hris_EmpID'];
	$brfha_modifiedAt	= date('Y-m-d H:i:s');
	$brfha_brfhID 		= $_SESSION['brfha_brfhID'];
	$brfha_expiredAt	= date('Y-m-d', strtotime("+2 months", strtotime($brfha_modifiedAt)));
	$brfha_serial 		= 'brfha'.substr(uniqid(), 5, 8);

	if($_FILES["file"]["name"] != ''){

		$filename 	= $_FILES['file']['name'];
		$filesize 	= $_FILES['file']['size'];
		$filetemp 	= $_FILES['file']['tmp_name'];

		$file 		= explode(".", $filename);
		$file_ext 	= end($file);
		$ext 		= array("png", "jpg", "jpeg");

		if(in_array($file_ext, $ext)){

			$location 	= "../../../motormate_hrms/dist/budgetattachment/".$brfha_brfhID.'_'.$brfha_serial.'.'.$file_ext;
			$brfha_link = "dist/budgetattachment/".$brfha_brfhID."_".$brfha_serial.".".$file_ext;
			// $q_delete = "SELECT * FROM masterfile_employee WHERE EmpID='$brfha_brfhID'";
			// $r_delete = mysqli_query($conhris,$q_delete) or die(mysql_error());
			// $d_delete = mysqli_num_rows($r_delete);
			// if($d_delete > 0 ){
			// 	while($d_delete = mysqli_fetch_assoc($r_delete)) {
			// 		$src = "../../../motormate_hrms/".$d_delete['me_imageLink'];
			// 		if (@getimagesize($src)) {
			// 			unlink($src);
			// 		}
		    // 	}
			// }

			if(move_uploaded_file($filetemp, $location)){

				// $q_update 	= "UPDATE masterfile_employee SET me_imageLink='$imagelnk' WHERE Empid='$brfha_brfhID'";
				// $r_update 	= mysqli_query($conhris,$q_update) or die(mysql_error());
				$q_inimage 	= "INSERT INTO budget_rfheaderattachment VALUES(null,'$brfha_serial','$brfha_brfhID','$brfha_link',
							'$brfha_expiredAt','$brfha_createdBy','$brfha_createdAt','$brfha_modifiedBy','$brfha_modifiedAt')";
				$r_inimage 	= mysqli_query($confinance,$q_inimage) or die(mysql_error());
				echo "success";

			}

		}else{

			echo "duplicate";

		}

	}

	include("conn_close.php");
	
 ?>