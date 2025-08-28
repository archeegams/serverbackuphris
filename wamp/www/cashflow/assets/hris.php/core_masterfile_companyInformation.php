<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configCategory 	= $_SESSION['config_category'];
	$mgov_createdBy 	= $_SESSION['hris_EmpID'];
	$mgov_createdAt 	= date('Y/m/d H:i:s');
	$mgov_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mgov_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idCompanyInformation'){

		$q_companyInformation 	= "SELECT * FROM masterfile_company";
		$r_companyInformation 	= mysqli_query($mgcservice,$q_companyInformation) or die(mysql_error());
		$d_companyInformation	= mysqli_num_rows($r_companyInformation);
		if($d_companyInformation > 0 ){
			while($d_companyInformation = mysqli_fetch_assoc($r_companyInformation)) {

				$mc_id 			= $d_companyInformation['mc_id'];
				$mc_compID 		= $d_companyInformation['mc_compID'];
				$mc_branchID 	= $d_companyInformation['mc_branchID'];
				$mc_database 	= $d_companyInformation['mc_database'];
				$mc_status 		= $d_companyInformation['mc_status'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$q_company 		= "SELECT * FROM company as comp, branch as br WHERE comp.comp_id=br.comp_id and br.branch_id='$mc_branchID'";
				$r_company 		= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company		= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)) {

						$companyName 	= $d_company['comp_name'];
						$brancName 		= $d_company['branch_name'];

					}
				}else{

					$companyName 	= "Unknown";
					$brancName 		= "Unknown";

				}

				echo $mc_id.'*+*+*'.
				$companyName.'*+*+*<i class="ri-building-4-line align-bottom me-1"></i>'.
				$brancName.'*+*+*<i class="ri-database-2-line align-bottom me-1"></i>'.
				$mc_database;

			}
		}

	}



























	if($master_key === 'idNewCompanyModalConfirmationEvent'){

		$mgov_id 				= $_POST["mgov_id"];
		$mgov_particular 		= $_POST["mgov_particular"];
		$mgov_status 			= $_POST["mgov_status"];
		$mgov_particularTemp 	= strtoupper($_POST["mgov_particular"]);
		$mgov_serial 			= 'div'.substr(uniqid(), 5, 8);

		if($mgov_id == 0){

			$q_companyInformationCount = "SELECT COUNT(*) FROM masterfile_companyInformation WHERE Ucase(mgov_particular)='$mgov_particularTemp'"; 
			$r_companyInformationCount = mysqli_query($conhris,$q_companyInformationCount) or die(mysql_error());
			$d_companyInformationCount = mysqli_fetch_row($r_companyInformationCount);

			if($d_companyInformationCount[0] == 0){

				$q_companyInformation 	= "INSERT INTO masterfile_companyInformation VALUES(null,'$mgov_serial','$mgov_particular','$mgov_status',
								'$mgov_createdBy','$mgov_createdAt','$mgov_modifiedBy','$mgov_modifiedAt')";
				$r_companyInformation 	= mysqli_query($conhris,$q_companyInformation) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_companyInformation  	= "UPDATE masterfile_companyInformation SET mgov_particular='$mgov_particular', mgov_status='$mgov_status', 
							mgov_modifiedBy='$mgov_modifiedBy', mgov_modifiedAt='$mgov_modifiedAt' WHERE mgov_id='$mgov_id'";
			$r_companyInformation 	= mysqli_query($conhris,$q_companyInformation) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewCompanyModalConfirmationRemoveEvent'){

		$mgov_id 		= $_POST["mgov_id"];
		$q_remove 	= "DELETE FROM masterfile_companyInformation WHERE mgov_id='$mgov_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>