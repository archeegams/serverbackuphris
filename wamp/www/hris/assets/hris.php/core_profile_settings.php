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
	$app_createdBy 	= $_SESSION['hris_EmpID'];
	$app_createdAt	= date('Y/m/d H:i:s');
	$app_modifiedBy = $_SESSION['hris_EmpID'];
	$app_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'employeeAlterationStatus'){

		$q_employee 	= "SELECT * FROM masterfile_employee WHERE EmpID='$hris_EmpID'";
		$r_employee 	= mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee 	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$me_forAlteration = $d_employee['me_forAlteration'];
				echo $me_forAlteration;

			}
		}

	}

	if($master_key === 'employmentbenefits'){

		$EmpID 			= $_SESSION['hris_EmpID'];
		$EmpAppID 		= $_SESSION['applicant_id'];
		$q_empBenefits 	= "SELECT * FROM employmentbenefits WHERE eben_appID='$EmpAppID'";
		$r_empBenefits 	= mysqli_query($conhris,$q_empBenefits) or die(mysql_error());
		$d_empBenefits 	= mysqli_num_rows($r_empBenefits);
		if($d_empBenefits > 0 ){
			while($d_empBenefits = mysqli_fetch_assoc($r_empBenefits)) {

				$eben_tin 			= $d_empBenefits['eben_tin'];
				$eben_health 		= $d_empBenefits['eben_health'];
				$eben_pagibig 		= $d_empBenefits['eben_pagibig'];
				$eben_sss 			= $d_empBenefits['eben_sss'];

				echo $eben_tin.'*+*+*'.
					$eben_health.'*+*+*'.
					$eben_pagibig.'*+*+*'.
					$eben_sss;

			}
		}

	}

	if($master_key === 'employmenteducation'){

		$EmpID 			= $_SESSION['hris_EmpID'];
		$EmpAppID 		= $_SESSION['applicant_id'];
		$q_empEducation = "SELECT * from employmenteducation WHERE emped_appID='$EmpAppID' 
						order by emped_id desc";
		$r_empEducation = mysqli_query($conhris,$q_empEducation) or die(mysql_error());
		$d_empEducation = mysqli_num_rows($r_empEducation);
		if($d_empEducation > 0 ){
			while($d_empEducation = mysqli_fetch_assoc($r_empEducation)){

				$emped_id 			= $d_empEducation['emped_id'];
				$emped_schlID 		= $d_empEducation['emped_schlID'];
				$emped_schdID 		= $d_empEducation['emped_schdID'];
				$emped_name 		= $d_empEducation['emped_name'];
				$emped_address 		= $d_empEducation['emped_address'];
				$emped_achievement 	= $d_empEducation['emped_achievement'];
				$emped_periodStart 	= $d_empEducation['emped_periodStart'];
				$emped_periodEnd 	= $d_empEducation['emped_periodEnd'];
				$emped_modifiedBy 	= $d_empEducation['emped_modifiedBy'];

				if($d_empEducation['emped_modifiedAt'] === "0000-00-00 00:00:00"){
					$emped_modifiedAt 	= "System Generated";
				}else{
					$emped_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empEducation['emped_modifiedAt']));
				}

				$q_schoolLevel 	= "SELECT * FROM schoollevel WHERE schl_id='$emped_schlID'";
				$r_schoolLevel 	= mysqli_query($conhris,$q_schoolLevel) or die(mysql_error());
				$d_schoolLevel 	= mysqli_num_rows($r_schoolLevel);
				if($d_schoolLevel > 0 ){
					while($d_schoolLevel = mysqli_fetch_assoc($r_schoolLevel)) {
						$schl_particular = $d_schoolLevel['schl_particular'];
			    	}
				}else{
					$schl_particular = "Unknown";
				}

				$q_schoolDetails = "SELECT * FROM schooldetails WHERE schd_id='$emped_schdID'";
				$r_schoolDetails = mysqli_query($conhris,$q_schoolDetails) or die(mysql_error());
				$d_schoolDetails = mysqli_num_rows($r_schoolDetails);
				if($d_schoolDetails > 0 ){
					while($d_schoolDetails = mysqli_fetch_assoc($r_schoolDetails)) {

						$schd_particular = htmlspecialchars_decode($d_schoolDetails['schd_particular'], 
											ENT_QUOTES);
					}

				}else{
					$schd_particular = "Unknown";
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$emped_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Notation from '.$Empfullname.'</h6>
                        	<h6 class="fs-md">'.$schd_particular.'</h6>
                            <div class="d-flex align-items-center mb-2 gap-3">
                                <p class="mb-0">
                                    <i class="bi bi-calendar align-baseline me-1"></i> '.$emped_periodStart.' - '.$emped_periodEnd.'
                                </p>
                                <p class="mb-0">
                                    <i class="bi bi-buildings align-baseline me-1"></i> '.$emped_name.' • '.$emped_address.'
                                </p>
                            </div>
                            <p class="text-muted mb-1">Achievement : '.$emped_achievement.'</p>';
                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($emped_modifiedAt).'</span>
                            </p>
                        </div>';

                        if($configCategory === "superadministrator"){

                        	echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $emped_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="remove*+*+*'.
		                            $emped_id.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';

                        }else{

                        	echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $emped_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>

	                    	';

                        }

	                    	

                echo '</div>
				';

			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Education Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Education Attainment.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}

	if($master_key === 'employmentfamilytree'){

		$EmpID 				= $_SESSION['hris_EmpID'];
		$EmpAppID 			= $_SESSION['applicant_id'];
		$q_empFamilyTree 	= "SELECT * from employmentfamilytree WHERE empft_appID='$EmpAppID' 
							order by empft_appID desc";
		$r_empFamilyTree 	= mysqli_query($conhris,$q_empFamilyTree) or die(mysql_error());
		$d_empFamilyTree 	= mysqli_num_rows($r_empFamilyTree);
		if($d_empFamilyTree > 0 ){
			while($d_empFamilyTree = mysqli_fetch_assoc($r_empFamilyTree)){

				$empft_id 			= $d_empFamilyTree['empft_id'];
				$empft_Name 		= $d_empFamilyTree['empft_Name'];
				$empft_mfrID 		= $d_empFamilyTree['empft_mfrID'];
				$empft_schlID 		= $d_empFamilyTree['empft_schlID'];
				$empft_occupation 	= $d_empFamilyTree['empft_occupation'];
				$empft_modifiedBy 	= $d_empFamilyTree['empft_modifiedBy'];
				if($d_empFamilyTree['empft_dateBirth'] === "0000-00-00"){
					$empft_dateBirth 	= "Unknown";
				}else{
					$empft_dateBirth 	= date('Y-M-d', strtotime($d_empFamilyTree['empft_dateBirth']));
				}

				if($d_empFamilyTree['empft_modifiedAt'] === "0000-00-00 00:00:00"){
					$empft_modifiedAt 	= "System Generated";
				}else{
					$empft_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empFamilyTree['empft_modifiedAt']));
				}

				$q_schoolLevel 	= "SELECT * FROM schoollevel WHERE schl_id='$empft_schlID'";
				$r_schoolLevel 	= mysqli_query($conhris,$q_schoolLevel) or die(mysql_error());
				$d_schoolLevel 	= mysqli_num_rows($r_schoolLevel);
				if($d_schoolLevel > 0 ){
					while($d_schoolLevel = mysqli_fetch_assoc($r_schoolLevel)) {
						$schl_particular = $d_schoolLevel['schl_particular'];
			    	}
				}else{
					$schl_particular = "Unknown";
				}

				$q_mfamilyRelation 	= "SELECT * FROM masterfile_familyrelation WHERE mfr_id='$empft_mfrID'";
				$r_mfamilyRelation 	= mysqli_query($conhris,$q_mfamilyRelation) or die(mysql_error());
				$d_mfamilyRelation 	= mysqli_num_rows($r_mfamilyRelation);
				if($d_mfamilyRelation > 0 ){
					while($d_mfamilyRelation = mysqli_fetch_assoc($r_mfamilyRelation)) {
						$mfr_particular = $d_mfamilyRelation['mfr_particular'];
			    	}
				}else{
					$mfr_particular = "Unknown";
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empft_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">'.$mfr_particular.' Name : '.ucwords(strtolower($empft_Name)).'</h6>'; 
                            echo '<p class="text-muted mb-1">Birth Date : <span class="badge bg-info">'.strtoupper($empft_dateBirth).'</span></p>';
                            echo '<p class="text-muted mb-1">School Level : <span class="badge bg-info">'.$schl_particular.'</span></p>';
                            echo '<p class="text-muted mb-1">Occupation : <span class="badge bg-info">'.$empft_occupation.'</span></p>';

                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($empft_modifiedAt).'</span>
                            </p>
                        </div>';


                        if($configCategory === "superadministrator"){

                        	echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $empft_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="remove*+*+*'.
		                            $empft_id.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';

                        }else{

                        	echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $empft_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>

	                    	';

                        }

	                    	

                echo '</div>
				';

			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Family Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Family Tree.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}


	}

	if($master_key === 'employmentlicense'){

		$EmpID 			= $_SESSION['hris_EmpID'];
		$EmpAppID 		= $_SESSION['applicant_id'];
		$q_empLicense 	= "SELECT * from employmentlicense WHERE empl_appID='$EmpAppID' 
						order by empl_id asc";
		$r_empLicense 	= mysqli_query($conhris,$q_empLicense) or die(mysql_error());
		$d_empLicense 	= mysqli_num_rows($r_empLicense);
		if($d_empLicense > 0 ){
			while($d_empLicense = mysqli_fetch_assoc($r_empLicense)){

				$empl_id 			= $d_empLicense['empl_id'];
				$empl_type 			= $d_empLicense['empl_type'];
				$empl_detail 		= $d_empLicense['empl_detail'];
				$empl_periodDate 	= date('Y-M-d', strtotime($d_empLicense['empl_periodDate']));
				$empl_rating 		= $d_empLicense['empl_rating'];
				$empl_modifiedBy 	= $d_empLicense['empl_modifiedBy'];

				if($d_empLicense['empl_modifiedAt'] === "0000-00-00 00:00:00"){
					$empl_modifiedAt 	= "System Generated";
				}else{
					$empl_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empLicense['empl_modifiedAt']));
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empl_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				// <h6 class="fs-md">Notation from '.$Empfullname.'</h6>
				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	
                        	<h6 class="fs-md">'.$empl_type.', '.strtoupper($empl_periodDate).'</h6>
                            <p class="text-muted mb-1">Details : '.$empl_detail.'</p>
                            <p class="text-muted mb-1">Ratings : '.$empl_rating.'</p>';
                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($empl_modifiedAt).'</span>
                            </p>
                        </div>';

                        if($configCategory === "superadministrator"){

                        	echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $empl_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="remove*+*+*'.
		                            $empl_id.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';

                        }else{

                        	echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $empl_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>

	                    	';

                        }

                echo '</div>
				';

			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Licenses Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Licenses.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}

	if($master_key === 'employmentworkexperience'){

		$EmpID 			= $_SESSION['hris_EmpID'];
		$EmpAppID 		= $_SESSION['applicant_id'];
		$q_empWorkExp 	= "SELECT * from employmentworkexperience WHERE empwe_appID='$EmpAppID' 
						order by empwe_periodStart desc";
		$r_empWorkExp 	= mysqli_query($conhris,$q_empWorkExp) or die(mysql_error());
		$d_empWorkExp 	= mysqli_num_rows($r_empWorkExp);
		if($d_empWorkExp > 0 ){
			while($d_empWorkExp = mysqli_fetch_assoc($r_empWorkExp)){

				$empwe_id 			= $d_empWorkExp['empwe_id'];
				$empwe_periodStart 	= date('Y-M-d', strtotime($d_empWorkExp['empwe_periodStart']));
				$empwe_periodEnd 	= date('Y-M-d', strtotime($d_empWorkExp['empwe_periodEnd']));
				$empwe_company 		= $d_empWorkExp['empwe_company'];
				$empwe_position 	= $d_empWorkExp['empwe_position'];
				$empwe_status 		= $d_empWorkExp['empwe_status'];
				$empwe_scope 		= $d_empWorkExp['empwe_scope'];
				$empwe_modifiedBy 	= $d_empWorkExp['empwe_modifiedBy'];

				if($d_empWorkExp['empwe_modifiedAt'] === "0000-00-00 00:00:00"){
					$empwe_modifiedAt 	= "System Generated";
				}else{
					$empwe_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empWorkExp['empwe_modifiedAt']));
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empwe_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}
				// <h6 class="fs-md">Notation from '.$Empfullname.'</h6>
				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	
                        	<h6 class="fs-md">'.strtoupper($empwe_company).', '.ucwords(strtolower($empwe_position)).'</h6>
                            <div class="d-flex align-items-center mb-2 gap-3">
                                <p class="mb-0">
                                    <i class="bi bi-calendar align-baseline me-1"></i> '.strtoupper($empwe_periodStart).' • '.strtoupper($empwe_periodEnd).'
                                </p>
                                <p class="mb-0">
                                    <i class="bi bi-buildings align-baseline me-1"></i> '.$empwe_status.' • '.$empwe_scope.'
                                </p>
                            </div>';
                            echo '<p class="text-muted mb-0"><span class="badge bg-success">
                            	'.strtoupper($empwe_modifiedAt).'</span>
                            </p>
                        </div>';

                    	if($configCategory === "superadministrator"){

                        	echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $empwe_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="remove*+*+*'.
		                            $empwe_id.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';

                        }else{

                        	echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $empwe_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>

	                    	';

                        }

                echo '</div>
				';

			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Experience Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Employee Experience.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}

	if($master_key === 'employmentorganization'){

		$EmpID 				= $_SESSION['hris_EmpID'];
		$EmpAppID 			= $_SESSION['applicant_id'];
		$q_empOrganization 	= "SELECT * from employmentorganization WHERE empo_appID='$EmpAppID' 
							order by empo_periodDate desc";
		$r_empOrganization 	= mysqli_query($conhris,$q_empOrganization) or die(mysql_error());
		$d_empOrganization 	= mysqli_num_rows($r_empOrganization);
		if($d_empOrganization > 0 ){
			while($d_empOrganization = mysqli_fetch_assoc($r_empOrganization)){

				$empo_id 			= $d_empOrganization['empo_id'];
				$empo_particular 	= $d_empOrganization['empo_particular'];
				$empo_rank 			= $d_empOrganization['empo_rank'];
				$empo_periodDate 	= date('Y-M-d', strtotime($d_empOrganization['empo_periodDate']));
				$empo_modifiedBy 	= $d_empOrganization['empo_modifiedBy'];

				if($d_empOrganization['empo_modifiedAt'] === "0000-00-00 00:00:00"){
					$empo_modifiedAt 	= "System Generated";
				}else{
					$empo_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empOrganization['empo_modifiedAt']));
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empo_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Notation from '.$Empfullname.'</h6>
                        	<h6 class="fs-md">'.strtoupper($empo_particular).', '.strtoupper($empo_periodDate).'</h6>
                            <p class="text-muted mb-1">Rank : '.$empo_rank.'</p>';
                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($empo_modifiedAt).'</span>
                            </p>
                        </div>';

                        if($configCategory === "superadministrator"){

                        	echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $empo_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="remove*+*+*'.
		                            $empo_id.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';

                        }else{

                        	echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $empo_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>

	                    	';

                        }

                echo '</div>
				';

			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Organization Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Organization.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}

	if($master_key === 'employmentincaseofEmergency'){

		$EmpID 					= $_SESSION['hris_EmpID'];
		$EmpAppID 				= $_SESSION['applicant_id'];
		$q_empincaseofEmergency = "SELECT * from incaseofemergency WHERE ice_EmpID='$EmpID'";
		$r_empincaseofEmergency = mysqli_query($conhris,$q_empincaseofEmergency) or die(mysql_error());
		$d_empincaseofEmergency = mysqli_num_rows($r_empincaseofEmergency);
		if($d_empincaseofEmergency > 0 ){
			while($d_empincaseofEmergency = mysqli_fetch_assoc($r_empincaseofEmergency)){

				$ice_id 		= $d_empincaseofEmergency['ice_id'];
				$ice_name 		= $d_empincaseofEmergency['ice_name'];
				$ice_address 	= $d_empincaseofEmergency['ice_address'];
				$ice_mobile 	= '+63 '.$d_empincaseofEmergency['ice_mobile'];
				$ice_createdBy 	= $d_empincaseofEmergency['ice_createdBy'];

				if($d_empincaseofEmergency['ice_modifiedAt'] === "0000-00-00 00:00:00"){
					$ice_modifiedAt 	= "System Generated";
				}else{
					$ice_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empincaseofEmergency['ice_modifiedAt']));
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$ice_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Notation from '.$Empfullname.'</h6>
                        	<h6 class="fs-md">'.strtoupper($ice_name).', '.strtoupper($ice_mobile).'</h6>
                            <p class="text-muted mb-1">Address : '.$ice_address.'</p>';
                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($ice_modifiedAt).'</span>
                            </p>
                        </div>';

                        if($configCategory === "superadministrator"){

                        	echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $ice_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';

                        }else{

                        	echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $ice_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>

	                    	';

                        }

                echo '</div>
				';

			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Organization Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Organization.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}


	if($master_key === 'employmentDetails'){

		$EmpID 		= $_SESSION['hris_EmpID'];
		$EmpAppID 	= $_SESSION['applicant_id'];
		$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				$me_atmNumber 		= $d_employee['me_atmNumber'];
				$FName 				= $d_employee['FName'];
				$MName 				= $d_employee['MName'];
				$LName 				= $d_employee['LName'];
				$MaidenName 		= $d_employee['MaidenName'];
				$CallSign 			= $d_employee['CallSign'];
				$P_AddressBlkSt 	= $d_employee['P_AddressBlkSt'];
				$P_AddressBrgy 		= $d_employee['P_AddressBrgy'];
				$P_AddressCityTown 	= $d_employee['P_AddressCityTown'];
				$P_AddressProvince 	= $d_employee['P_AddressProvince'];

				$C_AddressBlkSt 	= $d_employee['C_AddressBlkSt'];
				$C_AddressBrgy 		= $d_employee['C_AddressBrgy'];
				$C_AddressCityTown 	= $d_employee['C_AddressCityTown'];
				$C_AddressProvince 	= $d_employee['C_AddressProvince'];
				$me_mobileNumber 	= $d_employee['me_mobileNumber'];
				if($d_employee['me_birthDate'] === "0000-00-00"){
					$me_birthDate 		= "";
				}else{
					$me_birthDate 		= date('m-d-Y', strtotime($d_employee['me_birthDate']));
				}
				
				$me_birthPlace 		= $d_employee['me_birthPlace'];
				$me_gender 			= $d_employee['me_gender'];
				$me_citizenship 	= $d_employee['me_citizenship'];
				$me_height 			= $d_employee['me_height'];





				$me_mcsID 		= $d_employee['me_mcsID'];
				$q_civilstatus 	= "SELECT * FROM masterfile_civilstatus WHERE mcs_id='$me_mcsID'";
				$r_civilstatus 	= mysqli_query($conhris,$q_civilstatus) or die(mysql_error());
				$d_civilstatus 	= mysqli_num_rows($r_civilstatus);
				if($d_civilstatus > 0 ){
					while($d_civilstatus = mysqli_fetch_assoc($r_civilstatus)) {

						$mcs_particular 	= $d_civilstatus['mcs_particular'];

					}
				}else{

					$mcs_particular = "Select Your Civil Status";
				}

				$me_mregID 	= $d_employee['me_mregID'];
				$q_religion = "SELECT * FROM masterfile_religion WHERE mreg_id='$me_mregID'";
				$r_religion = mysqli_query($conhris,$q_religion) or die(mysql_error());
				$d_religion = mysqli_num_rows($r_religion);
				if($d_religion > 0 ){
					while($d_religion = mysqli_fetch_assoc($r_religion)) {

						$mreg_particular 	= $d_religion['mreg_particular'];

					}
				}else{
					$mreg_particular = "Select Your Religion";
				}

				$me_salutation 		= $d_employee['me_salutation'];
				$q_salutation 	= "SELECT * FROM masterfile_salutation WHERE msal_id='$me_salutation'";
				$r_salutation 	= mysqli_query($conhris,$q_salutation) or die(mysql_error());
				$d_salutation 	= mysqli_num_rows($r_salutation);
				if($d_salutation > 0 ){
					while($d_salutation = mysqli_fetch_assoc($r_salutation)) {

						$msal_particular 	= $d_salutation['msal_particular'];

					}
				}else{

					$msal_particular = "Select Your Salutation";
				}

				$me_mbtypeID = $d_employee['me_mbtypeID'];
				$q_bloodType = "SELECT * FROM masterfile_bloodtype WHERE mbtype_id='$me_mbtypeID'";
				$r_bloodType = mysqli_query($conhris,$q_bloodType) or die(mysql_error());
				$d_bloodType = mysqli_num_rows($r_bloodType);
				if($d_bloodType > 0 ){
					while($d_bloodType = mysqli_fetch_assoc($r_bloodType)) {

						$mbtype_code 		= $d_bloodType['mbtype_code'];
						$mbtype_particular 	= $d_bloodType['mbtype_particular'];
						$mbtype_particular 	= $mbtype_particular.' ('.$mbtype_code.')';

					}
				}else{

					$mbtype_particular 	= "Select Your Blood Type";

				}


				$me_mecID 			= $d_employee['me_mecID'];
				$q_empCategory = "SELECT * FROM masterfile_employmentcategory WHERE mec_id='$me_mecID'";
				$r_empCategory = mysqli_query($conhris,$q_empCategory) or die(mysql_error());
				$d_empCategory = mysqli_num_rows($r_empCategory);
				if($d_empCategory > 0 ){
					while($d_empCategory = mysqli_fetch_assoc($r_empCategory)) {

						$mec_particular = $d_empCategory['mec_particular'];

					}
				}else{

					$mec_particular = "Inhouse";

				}




				echo $me_atmNumber.'*+*+*'.
					$FName.'*+*+*'.
					$MName.'*+*+*'.
					$LName.'*+*+*'.
					$MaidenName.'*+*+*'.
					$CallSign.'*+*+*'.
					$P_AddressBlkSt.'*+*+*'.
					$P_AddressBrgy.'*+*+*'.
					$P_AddressCityTown.'*+*+*'.
					$P_AddressProvince.'*+*+*'.
					$C_AddressBlkSt.'*+*+*'.
					$C_AddressBrgy.'*+*+*'.
					$C_AddressCityTown.'*+*+*'.
					$C_AddressProvince.'*+*+*'.
					$me_mobileNumber.'*+*+*'.
					$me_birthDate.'*+*+*'.
					$me_birthPlace.'*+*+*'.
					$me_gender.'*+*+*'.
					$me_citizenship.'*+*+*'.
					$me_height.'*+*+*'.
					$mcs_particular.'*+*+*'.
					$mreg_particular.'*+*+*'.
					$msal_particular.'*+*+*'.
					$mbtype_particular.'*+*+*'.
					$mec_particular;

			}
		// }else{
		// 	$Empfullname = "Admin";
		// 	$imagesource = "../../motormate_hrms/dist/img/temp.png";
		}



	}



	if($master_key === 'getSalutation'){

		echo '<option id="0">Select Your Salutation</option>';
		$q_salutation 	= "SELECT * FROM masterfile_salutation WHERE msal_status='active'";
		$r_salutation 	= mysqli_query($conhris,$q_salutation) or die(mysql_error());
		$d_salutation 	= mysqli_num_rows($r_salutation);
		if($d_salutation > 0 ){
			while($d_salutation = mysqli_fetch_assoc($r_salutation)) {

				$msal_id 			= $d_salutation['msal_id'];
				$msal_particular 	= $d_salutation['msal_particular'];
				echo '<option id="'.$msal_id.'">'.$msal_particular.'</option>';

			}
		}

	}

	if($master_key === 'schoollevel'){

		$q_schoolLevel 	= "SELECT * FROM schoollevel";
		$r_schoolLevel 	= mysqli_query($conhris,$q_schoolLevel) or die(mysql_error());
		$d_schoolLevel 	= mysqli_num_rows($r_schoolLevel);
		if($d_schoolLevel > 0 ){
			while($d_schoolLevel = mysqli_fetch_assoc($r_schoolLevel)) {

				$schl_id 			= $d_schoolLevel['schl_id'];
				$schl_particular 	= $d_schoolLevel['schl_particular'];
				echo '<option id="'.$schl_id.'">'.$schl_particular.'</option>';

			}
		}

	}

	if($master_key === 'getReligion'){

		echo '<option id="0">Select Your Religion</option>';
		$q_religion = "SELECT * FROM masterfile_religion WHERE mreg_status='active'";
		$r_religion = mysqli_query($conhris,$q_religion) or die(mysql_error());
		$d_religion = mysqli_num_rows($r_religion);
		if($d_religion > 0 ){
			while($d_religion = mysqli_fetch_assoc($r_religion)) {

				$mreg_id 			= $d_religion['mreg_id'];
				$mreg_particular 	= $d_religion['mreg_particular'];
				echo '<option id="'.$mreg_id.'">'.$mreg_particular.'</option>';

			}
		}

	}


	if($master_key === 'getMaritalStatus'){

		echo '<option id="0">Select Your Civil Status</option>';
		$q_civilstatus = "SELECT * FROM masterfile_civilstatus WHERE mcs_status='active'";
		$r_civilstatus = mysqli_query($conhris,$q_civilstatus) or die(mysql_error());
		$d_civilstatus = mysqli_num_rows($r_civilstatus);
		if($d_civilstatus > 0 ){
			while($d_civilstatus = mysqli_fetch_assoc($r_civilstatus)) {

				$mcs_id 			= $d_civilstatus['mcs_id'];
				$mcs_particular 	= $d_civilstatus['mcs_particular'];
				echo '<option id="'.$mcs_id.'">'.$mcs_particular.'</option>';

			}
		}

	}

	if($master_key === 'getBloodType'){

		echo '<option id="0">Select Your Blood Type</option>';
		$q_bloodType = "SELECT * FROM masterfile_bloodtype WHERE mbtype_status='active'";
		$r_bloodType = mysqli_query($conhris,$q_bloodType) or die(mysql_error());
		$d_bloodType = mysqli_num_rows($r_bloodType);
		if($d_bloodType > 0 ){
			while($d_bloodType = mysqli_fetch_assoc($r_bloodType)) {

				$mbtype_id 			= $d_bloodType['mbtype_id'];
				$mbtype_code 		= $d_bloodType['mbtype_code'];
				$mbtype_particular 	= $d_bloodType['mbtype_particular'];
				echo '<option id="'.$mbtype_id.'">'.$mbtype_particular.' ('.$mbtype_code.')</option>';

			}
		}

	}

	if($master_key === 'getEmploymentCategory'){

		// echo '<option id="0">Select Your Emp Category</option>';
		$q_empCategory = "SELECT * FROM masterfile_employmentcategory WHERE mec_status='active'";
		$r_empCategory = mysqli_query($conhris,$q_empCategory) or die(mysql_error());
		$d_empCategory = mysqli_num_rows($r_empCategory);
		if($d_empCategory > 0 ){
			while($d_empCategory = mysqli_fetch_assoc($r_empCategory)) {

				$mec_id 		= $d_empCategory['mec_id'];
				$mec_particular = $d_empCategory['mec_particular'];
				echo '<option id="'.$mec_id.'">'.$mec_particular.'</option>';

			}
		}

	}


	if($master_key === 'getCityandProvince'){

		echo '<option id="0">Select Your City & Province</option>';
		$q_cityProvince = "SELECT * FROM cities as cit, provinces as prov WHERE 
						cit.mcities_mprovID=prov.mprov_id order by cit.mcities_particular asc";
		$r_cityProvince = mysqli_query($conhris,$q_cityProvince) or die(mysql_error());
		$d_cityProvince = mysqli_num_rows($r_cityProvince);
		if($d_cityProvince > 0 ){
			while($d_cityProvince = mysqli_fetch_assoc($r_cityProvince)) {

				$mcities_id 		= $d_cityProvince['mcities_id'];
				$mprov_id 			= $d_cityProvince['mprov_id'];
				$mcities_particular = $d_cityProvince['mcities_particular'];
				$mprov_particular 	= $d_cityProvince['mprov_particular'];
				echo '<option id="'.$mcities_id.'*+*+*'.$mprov_id.'">'.ucwords(strtolower($mcities_particular)).', '.ucwords(strtolower($mprov_particular)).'</option>';

			}
		}

	}

	if($master_key === 'masterfile_familyrelation'){

		$q_famRelation = "SELECT * FROM masterfile_familyrelation";
		$r_famRelation = mysqli_query($conhris,$q_famRelation) or die(mysql_error());
		$d_famRelation = mysqli_num_rows($r_famRelation);
		if($d_famRelation > 0 ){
			while($d_famRelation = mysqli_fetch_assoc($r_famRelation)) {

				$mfr_id 			= $d_famRelation['mfr_id'];
				$mfr_particular 	= $d_famRelation['mfr_particular'];
				echo '<option id="'.$mfr_id.'">'.$mfr_particular.'</option>';

			}
		}

	}

	if($master_key === 'masterfileEmployeeSaveConfirmationEvent'){

		$EmpID 				= $_POST['EmpID'];
		$me_salutation 		= $_POST['me_salutation'];
		$FName 				= $_POST['FName'];
		$MName 				= $_POST['MName'];
		$LName 				= $_POST['LName'];
		$me_gender 			= $_POST['me_gender'];
		$me_height 			= $_POST['me_height'];
		$me_mobileNumber 	= $_POST['me_mobileNumber'];
		$me_birthDate 		= date('Y-m-d', strtotime($_POST["me_birthDate"]));
		$me_birthPlace 		= $_POST['me_birthPlace'];
		$CallSign 			= $_POST['CallSign'];
		$me_citizenship 	= $_POST['me_citizenship'];
		$me_mregID 			= $_POST['me_mregID'];
		$me_mcsID 			= $_POST['me_mcsID'];
		$MaidenName 		= $_POST['MaidenName'];
		$me_mbtypeID 		= $_POST['me_mbtypeID'];
		// $me_mecID 			= $_POST['me_mecID'];
		$C_AddressBlkSt 	= $_POST['C_AddressBlkSt'];
		$C_AddressBrgy 		= $_POST['C_AddressBrgy'];
		$C_AddressCityTown 	= $_POST['C_AddressCityTown'];
		$C_AddressProvince 	= $_POST['C_AddressProvince'];
		$P_AddressBlkSt 	= $_POST['P_AddressBlkSt'];
		$P_AddressBrgy 		= $_POST['P_AddressBrgy'];
		$P_AddressCityTown 	= $_POST['P_AddressCityTown'];
		$P_AddressProvince 	= $_POST['P_AddressProvince'];

		// me_forAlteration='notallowed', 
					
		$q_employee = "UPDATE masterfile_employee SET LName='$LName', FName='$FName', MName='$MName', 
					MaidenName='$MaidenName', CallSign='$CallSign', P_AddressBlkSt='$P_AddressBlkSt', 
					P_AddressBrgy='$P_AddressBrgy', P_AddressCityTown='$P_AddressCityTown', 
					P_AddressProvince='$P_AddressProvince', C_AddressBlkSt='$C_AddressBlkSt', 
					C_AddressBrgy='$C_AddressBrgy', C_AddressCityTown='$C_AddressCityTown', 
					C_AddressProvince='$C_AddressProvince', me_mobileNumber='$me_mobileNumber', 
					me_birthDate='$me_birthDate', me_birthPlace='$me_birthPlace', 
					me_mcsID='$me_mcsID', me_gender='$me_gender', me_citizenship='$me_citizenship', 
					me_mregID='$me_mregID', me_height='$me_height', me_salutation='$me_salutation', 
					me_mbtypeID='$me_mbtypeID', me_modifiedBy='$app_modifiedBy', me_modifiedAt='$app_modifiedAt' 
					WHERE EmpID='$EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		echo "Successfully Altered!";
	}

	// ----------- employment government number ---------------

	if($master_key === 'employmentbenefitsSaveConfirmationEvent'){

		$EmpID 			= $_POST['EmpID'];
		$EmpAppID 		= $_POST['EmpAppID'];
		$eben_tin 		= $_POST['eben_tin'];
		$eben_sss 		= $_POST['eben_sss'];
		$eben_pagibig 	= $_POST['eben_pagibig'];
		$eben_health 	= $_POST['eben_health'];

		$q_empBenefits 	= "UPDATE employmentbenefits SET eben_tin='$eben_tin', eben_health='$eben_health', 
						eben_pagibig='$eben_pagibig', eben_sss='$eben_sss', 
						eben_modifiedBy='$app_modifiedBy', eben_modifiedAt='$app_modifiedAt' 
						WHERE eben_appID='$EmpAppID'";
		$r_empBenefits 	= mysqli_query($conhris,$q_empBenefits) or die(mysql_error());
		echo "Successfully Altered!";

	}

	//  ----------- employment status ---------------
	
	if($master_key === 'masterfile_employmentstatus'){

		// echo '<option id="0">Select Your Emp Category</option>';
		$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id NOT IN (1,21) 
						and mes_status='active' order by mes_particular asc";
		$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
		$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
		if($d_MEmpStatus > 0 ){
			while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {

				$mes_id 		= $d_MEmpStatus['mes_id'];
				$mes_particular = $d_MEmpStatus['mes_particular'];
				echo '<option id="'.$mes_id.'">'.$mes_particular.'</option>';

			}
		}

	}

	if($master_key === 'modalNewEmploymentStatusConfirmationEvent'){

		$EmpID 				= $_SESSION['hris_EmpID'];
		$EmpAppID 			= $_SESSION['applicant_id'];
		$emps_id 			= $_POST["emps_id"];
		$emps_appID 		= $_POST["emps_appID"];
		$emps_periodDate 	= date('Y-m-d', strtotime($_POST["emps_periodDate"]));
		$emps_mesID 		= $_POST["emps_mesID"];
		$emps_particular 	= $_POST["emps_particular"];

		if($emps_id == 0){

			$q_empStatusCount 	= "SELECT COUNT(*) FROM employmentstatus WHERE emps_appID='$emps_appID' 
								and emps_mesID='$emps_mesID' and emps_status='active'"; 
			$r_empStatusCount 	= mysqli_query($conhris,$q_empStatusCount) or die(mysql_error());
			$d_empStatusCount 	= mysqli_fetch_row($r_empStatusCount);

			if($d_empStatusCount[0] == 0){

				$q_employeeStatus 	= "INSERT INTO employmentstatus VALUES(null,'$emps_appID',
									'$emps_periodDate','$emps_mesID','$emps_particular','active',
									'$app_createdBy','$app_createdAt','$app_modifiedBy',
									'$app_modifiedAt')";
				$r_employeeStatus 	= mysqli_query($conhris,$q_employeeStatus) or die(mysql_error());
				$me_empsID 			= mysqli_insert_id($conhris);

				if($emps_periodDate <= $datenow){

					$q_upemployee  	= "UPDATE masterfile_employee SET me_empsID='$me_empsID' 
									WHERE EmpID='$EmpID'";
					$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

					$q_uempStatus  	= "UPDATE employmentstatus SET emps_status='inactive', 
									emps_modifiedBy='$app_modifiedBy', emps_modifiedAt='$app_modifiedAt' 
									WHERE emps_appID='$EmpAppID' and emps_status='active'";
					$r_uempStatus 	= mysqli_query($conhris,$q_uempStatus) or die(mysql_error());

					$q_uempposition = "UPDATE employmentdesignation SET empd_status='inactive', 
									empd_modifiedBy='$app_modifiedBy', empd_modifiedAt='$app_modifiedAt' 
									WHERE empd_appID='$EmpAppID' and empd_status='active'";
					$r_uempposition = mysqli_query($conhris,$q_uempposition) or die(mysql_error());

					$q_uempworkStat = "UPDATE employmentworkstatus SET empws_status='inactive', 
									empws_modifiedBy='$app_modifiedBy', empws_modifiedAt='$app_modifiedAt' 
									WHERE empws_appID='$EmpAppID' and empws_status='active'";
					$r_uempworkStat = mysqli_query($conhris,$q_uempworkStat) or die(mysql_error());

				}

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_employeeStatus  	= "UPDATE employmentstatus SET emps_periodDate='$emps_periodDate', 
								emps_mesID='$emps_mesID', emps_particular='$emps_particular', 
								emps_modifiedBy='$app_modifiedBy', emps_modifiedAt='$app_modifiedAt' 
								WHERE emps_id='$emps_id'";
			$r_employeeStatus 	= mysqli_query($conhris,$q_employeeStatus) or die(mysql_error());

			if($emps_periodDate <= $datenow){

				$q_upemployee  	= "UPDATE masterfile_employee SET me_empsID='$emps_id' 
								WHERE EmpID='$EmpID'";
				$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

				$q_uempStatus  	= "UPDATE employmentstatus SET emps_status='inactive', 
								emps_modifiedBy='$app_modifiedBy', emps_modifiedAt='$app_modifiedAt' 
								WHERE emps_appID='$EmpAppID' and emps_status='active'";
				$r_uempStatus 	= mysqli_query($conhris,$q_uempStatus) or die(mysql_error());

				$q_uempposition = "UPDATE employmentdesignation SET empd_status='inactive', 
								empd_modifiedBy='$app_modifiedBy', empd_modifiedAt='$app_modifiedAt' 
								WHERE empd_appID='$EmpAppID' and empd_status='active";
				$r_uempposition = mysqli_query($conhris,$q_uempposition) or die(mysql_error());

				$q_uempworkStat = "UPDATE employmentworkstatus SET empws_status='inactive', 
								empws_modifiedBy='$app_modifiedBy', empws_modifiedAt='$app_modifiedAt' 
								WHERE empws_appID='$EmpAppID' and empws_status='active'";
				$r_uempworkStat = mysqli_query($conhris,$q_uempworkStat) or die(mysql_error());

			}

			echo "altered";

		}
	}


	if($master_key === 'modalNewEmploymentStatusConfirmationRemoveEvent'){

		$idEmpsID 	= $_POST["idEmpsID"];
		$q_remove 	= "DELETE FROM employmentstatus WHERE emps_id='$idEmpsID'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	//  ----------- Employment Work Status ---------------


	if($master_key === 'masterfile_employmenttype'){
		
		$EmpCategory 	= $_POST["EmpCategory"];

		if($EmpCategory === "Inhouse"){

			$q_empType 	= "SELECT * FROM masterfile_employmenttype WHERE met_status='active' 
						order by met_id asc";
			$r_empType 	= mysqli_query($conhris,$q_empType) or die(mysql_error());
			$d_empType 	= mysqli_num_rows($r_empType);
			if($d_empType > 0 ){
				while($d_empType = mysqli_fetch_assoc($r_empType)) {

					$met_id 		= $d_empType['met_id'];
					$met_particular = $d_empType['met_particular'];
					echo '<option id="'.$met_id.'">'.$met_particular.'</option>';

				}
			}
		}else{

			$q_empType 	= "SELECT * FROM masterfile_employmenttype WHERE met_status='active' 
						and met_id='7' order by met_id asc";
			$r_empType 	= mysqli_query($conhris,$q_empType) or die(mysql_error());
			$d_empType 	= mysqli_num_rows($r_empType);
			if($d_empType > 0 ){
				while($d_empType = mysqli_fetch_assoc($r_empType)) {

					$met_id 		= $d_empType['met_id'];
					$met_particular = $d_empType['met_particular'];
					echo '<option id="'.$met_id.'">'.$met_particular.'</option>';

				}
			}

		}
			

	}

	if($master_key === 'modalEmpWorkStatusConfirmationEvent'){

		$EmpID 				= $_SESSION['hris_EmpID'];
		$EmpAppID 			= $_SESSION['applicant_id'];
		$empws_id 			= $_POST["empws_id"];
		$empws_periodStart 	= date('Y-m-d', strtotime($_POST["empws_periodStart"]));
		$empws_periodEnd 	= date('Y-m-d', strtotime($_POST["empws_periodEnd"]));
		$empws_metID 		= $_POST["empws_metID"];
		$empws_mecID 		= $_POST["empws_mecID"];
		$empws_particular 	= $_POST["empws_particular"];

		if($empws_id == 0){

			$q_empWStatusCount 	= "SELECT COUNT(*) FROM employmentworkstatus WHERE empws_appID='$EmpAppID' 
								and empws_metID='$empws_metID' and empws_mecID='$empws_mecID' 
								and empws_status='active'"; 
			$r_empWStatusCount 	= mysqli_query($conhris,$q_empWStatusCount) or die(mysql_error());
			$d_empWStatusCount 	= mysqli_fetch_row($r_empWStatusCount);

			if($d_empWStatusCount[0] == 0){

				$q_EmpWorkStatus 	= "INSERT INTO employmentworkstatus VALUES(null,'$EmpAppID',
									'$empws_mecID','$empws_metID','$empws_periodStart','$empws_periodEnd',
									'$empws_particular','active','$app_createdBy','$app_createdAt',
									'$app_modifiedBy','$app_modifiedAt')";
				$r_EmpWorkStatus 	= mysqli_query($conhris,$q_EmpWorkStatus) or die(mysql_error());
				$me_empwsID 		= mysqli_insert_id($conhris);

				if($empws_periodStart <= $datenow){

					$q_inactiveWStatus 	= "SELECT COUNT(*) FROM employmentworkstatus WHERE 
										empws_appID='$EmpAppID' and empws_status='active'"; 
					$r_inactiveWStatus 	= mysqli_query($conhris,$q_inactiveWStatus) or die(mysql_error());
					$d_inactiveWStatus 	= mysqli_fetch_row($r_inactiveWStatus);

					$q_upemployee  	= "UPDATE masterfile_employee SET me_empwsID='$me_empwsID', 
									me_mecID='$empws_mecID' WHERE EmpID='$EmpID'";
					$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

					if($d_inactiveWStatus[0] > 1){

						$inactiveCount 	= $d_inactiveWStatus[0];
						$idPeriodEnd 	= date ("Y-m-d", strtotime("-1 day", strtotime($empws_periodStart)));
						$q_WorkStatus 	= "SELECT * FROM employmentworkstatus WHERE empws_status='active' 
										and empws_appID='$EmpAppID' order by empws_periodStart desc";
						$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
						$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
						if($d_WorkStatus > 0 ){
							while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
								$empws_idServer = $d_WorkStatus['empws_id'];

								if($inactiveCount == 0){

									$q_EmpWStatus  	= "UPDATE employmentworkstatus SET 
													empws_periodEnd='$idPeriodEnd', 
													empws_modifiedBy='$app_modifiedBy', 
													empws_modifiedAt='$app_modifiedAt' 
													WHERE empws_id='$empws_idServer'";
									$r_EmpWStatus 	= mysqli_query($conhris,$q_EmpWStatus) or die(mysql_error());

								}

								if($me_empwsID == $empws_idServer){
									$inactiveCount 	= 0;
								}else{
									$inactiveCount 	= $inactiveCount + 1;
								}

					    	}
						}

					}
					

				}

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_employeeStatus  	= "UPDATE employmentworkstatus SET empws_periodStart='$empws_periodStart', 
								empws_periodEnd='$empws_periodEnd', empws_mecID='$empws_mecID', 
								empws_metID='$empws_metID', empws_particular='$empws_particular', 
								empws_modifiedBy='$app_modifiedBy', empws_modifiedAt='$app_modifiedAt' 
								WHERE empws_id='$empws_id'";
			$r_employeeStatus 	= mysqli_query($conhris,$q_employeeStatus) or die(mysql_error());

			if($empws_periodStart <= $datenow){

				$q_inactiveWStatus 	= "SELECT COUNT(*) FROM employmentworkstatus WHERE 
									empws_appID='$EmpAppID' and empws_status='active'"; 
				$r_inactiveWStatus 	= mysqli_query($conhris,$q_inactiveWStatus) or die(mysql_error());
				$d_inactiveWStatus 	= mysqli_fetch_row($r_inactiveWStatus);

				$q_upemployee  	= "UPDATE masterfile_employee SET me_empwsID='$empws_id', 
								me_mecID='$empws_mecID' WHERE EmpID='$EmpID'";
				$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

				// echo $d_inactiveWStatus[0];

				if($d_inactiveWStatus[0] > 1){

					$inactiveCount 	= $d_inactiveWStatus[0];
					$idPeriodEnd 	= date ("Y-m-d", strtotime("-1 day", strtotime($empws_periodStart)));
					$q_WorkStatus 	= "SELECT * FROM employmentworkstatus WHERE empws_status='active' 
									and empws_appID='$EmpAppID' order by empws_periodStart desc";
					$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
					$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
					if($d_WorkStatus > 0 ){
						while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
							$empws_idServer = $d_WorkStatus['empws_id'];
							if($inactiveCount == 0){

								$q_EmpWStatus  	= "UPDATE employmentworkstatus SET 
												empws_periodEnd='$idPeriodEnd', 
												empws_modifiedBy='$app_modifiedBy', 
												empws_modifiedAt='$app_modifiedAt' 
												WHERE empws_id='$empws_idServer'";
								$r_EmpWStatus 	= mysqli_query($conhris,$q_EmpWStatus) or die(mysql_error());

							}
							if($empws_id === $empws_idServer){
								$inactiveCount 	= 0;
							}else{
								$inactiveCount 	= $inactiveCount + 1;
							}

				    	}
					}



				}

			}

			echo "altered";

		}
	}


	if($master_key === 'modalEmpWorkStatusConfirmationRemoveEvent'){

		$empws_id 	= $_POST["empws_id"];
		$q_remove 	= "DELETE FROM employmentworkstatus WHERE empws_id='$empws_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}



	//  ----------- Employment Work Experience ---------------

	if($master_key === 'modelEmploymentworkExperienceConfirmationEvent'){

		$EmpID 				= $_SESSION['hris_EmpID'];
		$EmpAppID 			= $_SESSION['applicant_id'];
		$empwe_id 			= $_POST["empwe_id"];
		$empwe_periodStart 	= date('Y-m-d', strtotime($_POST["empwe_periodStart"]));
		$empwe_periodEnd 	= date('Y-m-d', strtotime($_POST["empwe_periodEnd"]));
		$empwe_company 		= $_POST["empwe_company"];
		$empwe_position 	= $_POST["empwe_position"];
		$empwe_status 		= $_POST["empwe_status"];
		$empwe_scope 		= $_POST["empwe_scope"];

		if($empwe_id == 0){

			$q_empWorkExpCount 	= "SELECT COUNT(*) FROM employmentworkexperience WHERE empwe_company='$empwe_company' 
								and empwe_position='$empwe_position'"; 
			$r_empWorkExpCount 	= mysqli_query($conhris,$q_empWorkExpCount) or die(mysql_error());
			$d_empWorkExpCount 	= mysqli_fetch_row($r_empWorkExpCount);

			if($d_empWorkExpCount[0] == 0){

				$q_empWorkExperience 	= "INSERT INTO employmentworkexperience VALUES(null,'$EmpAppID',
										'$empwe_periodStart','$empwe_periodEnd','$empwe_company','$empwe_position',
										'$empwe_status','$empwe_scope','$app_createdBy','$app_createdAt',
										'$app_modifiedBy','$app_modifiedAt')";
				$r_empWorkExperience 	= mysqli_query($conhris,$q_empWorkExperience) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_empWorkExperience  	= "UPDATE employmentworkexperience SET empwe_periodStart='$empwe_periodStart', 
									empwe_periodEnd='$empwe_periodEnd', empwe_company='$empwe_company', 
									empwe_position='$empwe_position', empwe_status='$empwe_status', empwe_scope='$empwe_scope', 
									empwe_modifiedBy='$app_modifiedBy', empwe_modifiedAt='$app_modifiedAt' 
									WHERE empwe_id='$empwe_id'";
			$r_empWorkExperience 	= mysqli_query($conhris,$q_empWorkExperience) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'employmentworkexperienceEdit'){

		$empwe_id 			= $_POST["empwe_id"];
		$q_empWorkExperience = "SELECT * FROM employmentworkexperience WHERE empwe_id='$empwe_id'";
		$r_empWorkExperience = mysqli_query($conhris,$q_empWorkExperience) or die(mysql_error());
		$d_empWorkExperience = mysqli_num_rows($r_empWorkExperience);
		if($d_empWorkExperience > 0 ){
			while($d_empWorkExperience = mysqli_fetch_assoc($r_empWorkExperience)) {

				$empwe_id 			= $d_empWorkExperience['empwe_id'];
				$empwe_appID 		= $d_empWorkExperience['empwe_appID'];
				$empwe_periodStart 	= date('d M, Y', strtotime($d_empWorkExperience['empwe_periodStart']));
				$empwe_periodEnd 	= date('d M, Y', strtotime($d_empWorkExperience['empwe_periodEnd']));
				$empwe_company 		= $d_empWorkExperience['empwe_company'];
				$empwe_position 	= $d_empWorkExperience['empwe_position'];
				$empwe_status 		= $d_empWorkExperience['empwe_status'];
				$empwe_scope 		= $d_empWorkExperience['empwe_scope'];

				echo $empwe_id.'*+*+*'.
					$empwe_appID.'*+*+*'.
					$empwe_periodStart.'*+*+*'.
					$empwe_periodEnd.'*+*+*'.
					$empwe_company.'*+*+*'.
					$empwe_position.'*+*+*'.
					$empwe_status.'*+*+*'.
					$empwe_scope;

			}
		}

	}

	if($master_key === 'employmentworkexperienceRemove'){

		$empwe_id 	= $_POST['empwe_id'];
		$q_remove 	= "DELETE FROM employmentworkexperience WHERE empwe_id='$empwe_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	//  ----------- Employment Family Tree ---------------

	if($master_key === 'modalemploymentfamilytreeConfirmationEvent'){

		$EmpID 				= $_SESSION['hris_EmpID'];
		$EmpAppID 			= $_SESSION['applicant_id'];
		$empft_id 			= $_POST["empft_id"];
		$empft_mfrID 		= $_POST["empft_mfrID"];
		$empft_dateBirthTem = $_POST["empft_dateBirth"];
		if($empft_dateBirthTem === "0000-00-00"){
			$empft_dateBirth 	= "0000-00-00";
		}else{
			$empft_dateBirth 	= date('Y-m-d', strtotime($_POST["empft_dateBirth"]));
		}
		$empft_Name 		= $_POST["empft_Name"];
		$empft_NameTemp 	= strtoupper($_POST["empft_Name"]);
		$empft_schlID 		= $_POST["empft_schlID"];
		$empft_occupation 	= $_POST["empft_occupation"];

		if($empft_id == 0){

			$q_empFamilyCount 	= "SELECT COUNT(*) FROM employmentfamilytree WHERE empft_mfrID='$empft_mfrID' 
								and UCASE(empft_Name)='$empft_NameTemp' and empft_appID='$EmpAppID'"; 
			$r_empFamilyCount 	= mysqli_query($conhris,$q_empFamilyCount) or die(mysql_error());
			$d_empFamilyCount 	= mysqli_fetch_row($r_empFamilyCount);

			if($d_empFamilyCount[0] == 0){

				// echo $empft_dateBirth;
				$q_empFamilyTree 	= "INSERT INTO employmentfamilytree VALUES(null,'$EmpAppID',
									'$empft_Name','$empft_mfrID','$empft_dateBirth','$empft_schlID',
									'$empft_occupation','$app_createdBy','$app_createdAt',
									'$app_modifiedBy','$app_modifiedAt')";
				$r_empFamilyTree 	= mysqli_query($conhris,$q_empFamilyTree) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_empFamilyTree  	= "UPDATE employmentfamilytree SET empft_Name='$empft_Name', 
								empft_mfrID='$empft_mfrID', empft_dateBirth='$empft_dateBirth', 
								empft_schlID='$empft_schlID', empft_occupation='$empft_occupation', 
								empft_modifiedBy='$app_modifiedBy', empft_modifiedAt='$app_modifiedAt' 
								WHERE empft_id='$empft_id'";
			$r_empFamilyTree 	= mysqli_query($conhris,$q_empFamilyTree) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'employmentfamilytreeEdit'){

		$empft_id 			= $_POST["empft_id"];
		$q_empFamilyTree = "SELECT * FROM employmentfamilytree WHERE empft_id='$empft_id'";
		$r_empFamilyTree = mysqli_query($conhris,$q_empFamilyTree) or die(mysql_error());
		$d_empFamilyTree = mysqli_num_rows($r_empFamilyTree);
		if($d_empFamilyTree > 0 ){
			while($d_empFamilyTree = mysqli_fetch_assoc($r_empFamilyTree)) {

				$empft_id 			= $d_empFamilyTree['empft_id'];
				$empft_appID 		= $d_empFamilyTree['empft_appID'];
				$empft_Name 		= $d_empFamilyTree['empft_Name'];
				$empft_mfrID 		= $d_empFamilyTree['empft_mfrID'];
				$empft_dateBirth 	= $d_empFamilyTree['empft_dateBirth'];

				if($empft_dateBirth === "0000-00-00"){
					$empft_dateBirth 	= "";
				}else{
					$empft_dateBirth 	= date('m-d-Y', strtotime($d_empFamilyTree['empft_dateBirth']));
				}

				$empft_schlID 		= $d_empFamilyTree['empft_schlID'];
				$empft_occupation 	= $d_empFamilyTree['empft_occupation'];

				$q_schoolLevel 	= "SELECT * FROM schoollevel WHERE schl_id='$empft_schlID'";
				$r_schoolLevel 	= mysqli_query($conhris,$q_schoolLevel) or die(mysql_error());
				$d_schoolLevel 	= mysqli_num_rows($r_schoolLevel);
				if($d_schoolLevel > 0 ){
					while($d_schoolLevel = mysqli_fetch_assoc($r_schoolLevel)) {
						$schl_particular = $d_schoolLevel['schl_particular'];
			    	}
				}else{
					$schl_particular = "Unknown";
				}

				$q_mfamilyRelation 	= "SELECT * FROM masterfile_familyrelation WHERE mfr_id='$empft_mfrID'";
				$r_mfamilyRelation 	= mysqli_query($conhris,$q_mfamilyRelation) or die(mysql_error());
				$d_mfamilyRelation 	= mysqli_num_rows($r_mfamilyRelation);
				if($d_mfamilyRelation > 0 ){
					while($d_mfamilyRelation = mysqli_fetch_assoc($r_mfamilyRelation)) {
						$mfr_particular = $d_mfamilyRelation['mfr_particular'];
			    	}
				}else{
					$mfr_particular = "Unknown";
				}

				echo $empft_id.'*+*+*'.
					$empft_appID.'*+*+*'.
					$empft_Name.'*+*+*'.
					$mfr_particular.'*+*+*'.
					$empft_dateBirth.'*+*+*'.
					$schl_particular.'*+*+*'.
					$empft_occupation;

			}
		}

	}

	if($master_key === 'employmentfamilytreeRemove'){

		$empft_id 	= $_POST['empft_id'];
		$q_remove 	= "DELETE FROM employmentfamilytree WHERE empft_id='$empft_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	//  ----------- Employment License ---------------

	if($master_key === 'modalemploymentlicenseConfirmationEvent'){

		$EmpID 				= $_SESSION['hris_EmpID'];
		$EmpAppID 			= $_SESSION['applicant_id'];
		$empl_id 			= $_POST["empl_id"];
		$empl_periodDateTem = $_POST["empl_periodDate"];
		if($empl_periodDateTem === "0000-00-00"){
			$empl_periodDate 	= "0000-00-00";
		}else{
			$empl_periodDate 	= date('Y-m-d', strtotime($_POST["empl_periodDate"]));
		}
		$empl_type 		= $_POST["empl_type"];
		$empl_typeTemp 	= strtoupper($_POST["empl_type"]);
		$empl_detail 	= $_POST["empl_detail"];
		$empl_rating 	= $_POST["empl_rating"];

		if($empl_id == 0){

			$q_empLicenseCount 	= "SELECT COUNT(*) FROM employmentlicense WHERE empl_periodDate='$empl_periodDate' 
								and UCASE(empl_type)='$empl_typeTemp' and empl_appID='$EmpAppID'"; 
			$r_empLicenseCount 	= mysqli_query($conhris,$q_empLicenseCount) or die(mysql_error());
			$d_empLicenseCount 	= mysqli_fetch_row($r_empLicenseCount);

			if($d_empLicenseCount[0] == 0){

				$q_empLicense 	= "INSERT INTO employmentlicense VALUES(null,'$EmpAppID',
								'$empl_type','$empl_detail','$empl_periodDate','$empl_rating',
								'$app_createdBy','$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
				$r_empLicense 	= mysqli_query($conhris,$q_empLicense) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_empLicense  	= "UPDATE employmentlicense SET empl_type='$empl_type', 
							empl_detail='$empl_detail', empl_periodDate='$empl_periodDate', 
							empl_rating='$empl_rating', empl_modifiedBy='$app_modifiedBy', 
							empl_modifiedAt='$app_modifiedAt' WHERE empl_id='$empl_id'";
			$r_empLicense 	= mysqli_query($conhris,$q_empLicense) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'employmentlicenseEdit'){

		$empl_id 		= $_POST["empl_id"];
		$q_empLicense 	= "SELECT * FROM employmentlicense WHERE empl_id='$empl_id'";
		$r_empLicense 	= mysqli_query($conhris,$q_empLicense) or die(mysql_error());
		$d_empLicense 	= mysqli_num_rows($r_empLicense);
		if($d_empLicense > 0 ){
			while($d_empLicense = mysqli_fetch_assoc($r_empLicense)) {

				$empl_id 			= $d_empLicense['empl_id'];
				$empl_appID 		= $d_empLicense['empl_appID'];
				$empl_type 			= $d_empLicense['empl_type'];
				$empl_rating 		= $d_empLicense['empl_rating'];
				$empl_detail 		= $d_empLicense['empl_detail'];
				$empl_periodDate 	= $d_empLicense['empl_periodDate'];

				if($empl_periodDate === "0000-00-00"){
					$empl_periodDate 	= "";
				}else{
					$empl_periodDate 	= date('m-d-Y', strtotime($d_empLicense['empl_periodDate']));
				}

				echo $empl_id.'*+*+*'.
					$empl_appID.'*+*+*'.
					$empl_type.'*+*+*'.
					$empl_rating.'*+*+*'.
					$empl_detail.'*+*+*'.
					$empl_periodDate;

			}
		}

	}

	if($master_key === 'employmentlicenseRemove'){

		$empl_id 	= $_POST['empl_id'];
		$q_remove 	= "DELETE FROM employmentlicense WHERE empl_id='$empl_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	//  ----------- Employment New Organization ---------------

	if($master_key === 'modalemploymentorganizationConfirmationEvent'){

		$EmpID 				= $_SESSION['hris_EmpID'];
		$EmpAppID 			= $_SESSION['applicant_id'];
		$empo_id 			= $_POST["empo_id"];
		$empo_periodDateTem = $_POST["empo_periodDate"];
		if($empo_periodDateTem === "0000-00-00"){
			$empo_periodDate 	= "0000-00-00";
		}else{
			$empo_periodDate 	= date('Y-m-d', strtotime($_POST["empo_periodDate"]));
		}
		$empo_particular 		= $_POST["empo_particular"];
		$empo_particularTemp 	= strtoupper($_POST["empo_particular"]);
		$empo_rank 				= $_POST["empo_rank"];

		if($empo_id == 0){

			$q_empOrgCount 	= "SELECT COUNT(*) FROM employmentorganization WHERE empo_periodDate='$empo_periodDate' 
							and UCASE(empo_particular)='$empo_particularTemp' and empo_appID='$EmpAppID'"; 
			$r_empOrgCount 	= mysqli_query($conhris,$q_empOrgCount) or die(mysql_error());
			$d_empOrgCount 	= mysqli_fetch_row($r_empOrgCount);

			if($d_empOrgCount[0] == 0){

				$q_empOrganization 	= "INSERT INTO employmentorganization VALUES(null,'$EmpAppID',
									'$empo_particular','$empo_rank','$empo_periodDate','$app_createdBy',
									'$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
				$r_empOrganization 	= mysqli_query($conhris,$q_empOrganization) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_empOrganization  = "UPDATE employmentorganization SET empo_particular='$empo_particular', 
								empo_rank='$empo_rank', empo_rank='$empo_rank', 
								empo_modifiedBy='$app_modifiedBy', empo_modifiedAt='$app_modifiedAt' 
								WHERE empo_id='$empo_id'";
			$r_empOrganization 	= mysqli_query($conhris,$q_empOrganization) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'employmentorganizationEdit'){

		$empo_id 			= $_POST["empo_id"];
		$q_empOrganization 	= "SELECT * FROM employmentorganization WHERE empo_id='$empo_id'";
		$r_empOrganization 	= mysqli_query($conhris,$q_empOrganization) or die(mysql_error());
		$d_empOrganization 	= mysqli_num_rows($r_empOrganization);
		if($d_empOrganization > 0 ){
			while($d_empOrganization = mysqli_fetch_assoc($r_empOrganization)) {

				$empo_id 			= $d_empOrganization['empo_id'];
				$empo_appID 		= $d_empOrganization['empo_appID'];
				$empo_particular 	= $d_empOrganization['empo_particular'];
				$empo_rank 			= $d_empOrganization['empo_rank'];
				$empo_periodDate 	= $d_empOrganization['empo_periodDate'];

				if($empo_periodDate === "0000-00-00"){
					$empo_periodDate 	= "";
				}else{
					$empo_periodDate 	= date('m-d-Y', strtotime($d_empOrganization['empo_periodDate']));
				}

				echo $empo_id.'*+*+*'.
					$empo_appID.'*+*+*'.
					$empo_particular.'*+*+*'.
					$empo_rank.'*+*+*'.
					$empo_periodDate;

			}
		}

	}

	if($master_key === 'employmentorganizationRemove'){

		$empo_id 	= $_POST['empo_id'];
		$q_remove 	= "DELETE FROM employmentorganization WHERE empo_id='$empo_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	//  ----------- Employment New Incase of Emergency ---------------

	if($master_key === 'modalemploymentincaseofEmergencyConfirmationEvent'){

		$EmpID 			= $_SESSION['hris_EmpID'];
		$EmpAppID 		= $_SESSION['applicant_id'];
		$ice_id 		= $_POST["ice_id"];
		$iceFullName 	= strtoupper($_POST["iceFullName"]);
		$incaseNumber 	= $_POST["incaseNumber"];
		$iceAddress 	= $_POST["iceAddress"];

		if($ice_id == 0){

			$q_empincaseofEmergency = "INSERT INTO incaseofemergency VALUES(null,'$EmpID','$iceFullName','$iceAddress',
									'$incaseNumber','123456.png','$app_createdBy','$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
			$r_empincaseofEmergency = mysqli_query($conhris,$q_empincaseofEmergency) or die(mysql_error());
			echo "success";

		}else{

			$q_empincaseofEmergency  = "UPDATE incaseofemergency SET ice_name='$iceFullName', ice_address='$iceAddress', ice_mobile='$incaseNumber', 
									ice_modifiedBy='$app_modifiedBy', ice_modifiedAt='$app_modifiedAt' WHERE ice_id='$ice_id'";
			$r_empincaseofEmergency = mysqli_query($conhris,$q_empincaseofEmergency) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'employmentincaseofEmergencyEdit'){

		$ice_id 				= $_POST["ice_id"];
		$q_empincaseofEmergency = "SELECT * FROM incaseofemergency WHERE ice_id='$ice_id'";
		$r_empincaseofEmergency = mysqli_query($conhris,$q_empincaseofEmergency) or die(mysql_error());
		$d_empincaseofEmergency = mysqli_num_rows($r_empincaseofEmergency);
		if($d_empincaseofEmergency > 0 ){
			while($d_empincaseofEmergency = mysqli_fetch_assoc($r_empincaseofEmergency)) {

				$ice_id 		= $d_empincaseofEmergency['ice_id'];
				$ice_EmpID 		= $d_empincaseofEmergency['ice_EmpID'];
				$ice_name 		= $d_empincaseofEmergency['ice_name'];
				$ice_address 	= $d_empincaseofEmergency['ice_address'];
				$ice_mobile 	= $d_empincaseofEmergency['ice_mobile'];

				echo $ice_id.'*+*+*'.
					$ice_EmpID.'*+*+*'.
					$ice_name.'*+*+*'.
					$ice_mobile.'*+*+*'.
					$ice_address;

			}
		}

	}

	if($master_key === 'employmentincaseofEmergencyRemove'){

		$empo_id 	= $_POST['empo_id'];
		$q_remove 	= "DELETE FROM incaseofemergency WHERE empo_id='$empo_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	//  ----------- Employment Education Attaintment ---------------

	if($master_key === 'modalemploymenteducationConfirmationEvent'){

		$EmpID 				= $_SESSION['hris_EmpID'];
		$EmpAppID 			= $_SESSION['applicant_id'];
		$emped_id 			= $_POST["emped_id"];
		$emped_schlID 		= $_POST["emped_schlID"];
		$emped_schdID 		= $_POST["emped_schdID"];
		$emped_name 		= $_POST["emped_name"];
		$emped_nameTemp 	= strtoupper($_POST["emped_name"]);
		$emped_address 		= $_POST["emped_address"];
		$emped_achievement 	= $_POST["emped_achievement"];
		$emped_periodStart 	= $_POST["emped_periodStart"];
		$emped_periodEnd 	= $_POST["emped_periodEnd"];
		
		// echo $EmpID.' - '.$EmpAppID.' - '.$emped_id.' - '.$emped_schlID.' - '.$emped_schdID.' - '.$emped_name.' - '.
		// 	$emped_nameTemp.' - '.$emped_address.' - '.$emped_achievement.' - '.$emped_periodStart.' - '.$emped_periodEnd;

		if($emped_id == 0){

			

			$q_educationCount 	= "SELECT COUNT(*) FROM employmenteducation WHERE emped_schdID='$emped_schdID' 
								and UCASE(emped_name)='$emped_nameTemp' and emped_appID='$EmpAppID'"; 
			$r_educationCount 	= mysqli_query($conhris,$q_educationCount) or die(mysql_error());
			$d_educationCount 	= mysqli_fetch_row($r_educationCount);

			if($d_educationCount[0] == 0){

				$q_empEducation = "INSERT INTO employmenteducation VALUES(null,'$EmpAppID',
								'$emped_schlID','$emped_schdID','$emped_name','$emped_address',
								'$emped_achievement','$emped_periodStart','$emped_periodEnd',
								'$app_createdBy','$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
				$r_empEducation = mysqli_query($conhris,$q_empEducation) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_empEducation = "UPDATE employmenteducation SET emped_schlID='$emped_schlID', 
							emped_schdID='$emped_schdID', emped_name='$emped_name', emped_address='$emped_address', 
							emped_achievement='$emped_achievement', emped_periodStart='$emped_periodStart', 
							emped_periodEnd='$emped_periodEnd', emped_modifiedBy='$app_modifiedBy', 
							emped_modifiedAt='$app_modifiedAt' WHERE emped_id='$emped_id'";
			$r_empEducation = mysqli_query($conhris,$q_empEducation) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'employmenteducationEdit'){

		$emped_id 			= $_POST["emped_id"];
		$q_empEducation 	= "SELECT * FROM employmenteducation WHERE emped_id='$emped_id'";
		$r_empEducation 	= mysqli_query($conhris,$q_empEducation) or die(mysql_error());
		$d_empEducation 	= mysqli_num_rows($r_empEducation);
		if($d_empEducation > 0 ){
			while($d_empEducation = mysqli_fetch_assoc($r_empEducation)) {

				$emped_id 			= $d_empEducation['emped_id'];
				$emped_appID 		= $d_empEducation['emped_appID'];
				$emped_schlID 		= $d_empEducation['emped_schlID'];
				$emped_schdID 		= $d_empEducation['emped_schdID'];
				$emped_name 		= $d_empEducation['emped_name'];
				$emped_address 		= $d_empEducation['emped_address'];
				$emped_achievement 	= $d_empEducation['emped_achievement'];
				$emped_periodStart 	= $d_empEducation['emped_periodStart'];
				$emped_periodEnd 	= $d_empEducation['emped_periodEnd'];

				$q_schLevel = "SELECT * from schoollevel WHERE schl_id='$emped_schlID'";
				$r_schLevel = mysqli_query($conhris,$q_schLevel) or die(mysql_error());
				$d_schLevel = mysqli_num_rows($r_schLevel);
				if($d_schLevel > 0 ){
					while($d_schLevel = mysqli_fetch_assoc($r_schLevel)){
						$schl_particular = $d_schLevel['schl_particular'];
					}
				}else{
					$schl_particular = "Unknown";
				}

				$q_schDetails 	= "SELECT * from schooldetails WHERE schd_id='$emped_schdID'";
				$r_schDetails 	= mysqli_query($conhris,$q_schDetails) or die(mysql_error());
				$d_schDetails 	= mysqli_num_rows($r_schDetails);
				if($d_schDetails > 0 ){
					while($d_schDetails = mysqli_fetch_assoc($r_schDetails)){
						$schd_particular = htmlspecialchars_decode($d_schDetails['schd_particular'], 
										ENT_QUOTES);

					}
				}else{
					$schd_particular = "Unknown";
				}

				echo $emped_id.'*+*+*'.
					$emped_appID.'*+*+*'.
					$emped_schlID.'*+*+*'.
					$emped_schdID.'*+*+*'.
					$emped_name.'*+*+*'.
					$emped_address.'*+*+*'.
					$emped_achievement.'*+*+*'.
					$emped_periodStart.'*+*+*'.
					$emped_periodEnd.'*+*+*'.
					$schl_particular.'*+*+*'.
					$schd_particular;

			}
		}

	}

	if($master_key === 'employmenteducationRemove'){

		$emped_id 	= $_POST['emped_id'];
		$q_remove 	= "DELETE FROM employmenteducation WHERE emped_id='$emped_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	if($master_key === 'getEducatuionAttaintment'){

		$appAchievement 		= 0;
		$idSearchAttaintment 	= $_POST["idSearchAttaintment"];
		$emped_schlID 			= $_POST["emped_schlID"];
		if($emped_schlID != 1 || $emped_schlID != 3){
			$emped_schlID = 0;
		}

		$q_schoolDetails = "SELECT * FROM schooldetails WHERE schd_schlID='$emped_schlID' and 
						schd_particular LIKE '%".$idSearchAttaintment."%' 
						order by schd_particular desc limit 0,15";
		$r_schoolDetails = mysqli_query($conhris,$q_schoolDetails) or die(mysql_error());
		$d_schoolDetails	= mysqli_num_rows($r_schoolDetails);
		if($d_schoolDetails > 0 ){
			while($d_schoolDetails = mysqli_fetch_assoc($r_schoolDetails)) {

				$schd_id 			= $d_schoolDetails['schd_id'];
				$schd_particular 	= htmlspecialchars_decode($d_schoolDetails['schd_particular'], ENT_QUOTES);
				$appAchievement 	= $appAchievement + 1;
				echo '

					<li class="list-group-item list-group-item-warning">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$schd_id.'" 
                                	id="idSchoolDetails*+*+*'.$schd_id.'*+*+*'.ucwords($schd_particular).'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords($schd_particular).'</p></a>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$appAchievement = 0;
			echo $appAchievement;
		}

	}




	include("conn_close.php");
	
 ?>