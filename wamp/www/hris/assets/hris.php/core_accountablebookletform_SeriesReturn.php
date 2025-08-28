<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$snbx_createdBy 	= $_SESSION['hris_EmpID'];
	$snbx_createdAt 	= date('Y/m/d H:i:s');
	$snbx_modifiedBy = $_SESSION['hris_EmpID'];
	$snbx_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idCompany'){

		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";
			

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_status='active'";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}

	}

	if($master_key === 'idSeriesBoxeslist'){

		$idSearchSeriesBoxes = $_POST['idSearchSeriesBoxes'];

		if($config_area === "mgc"){

			$q_seriesBox 	= "SELECT * FROM seriesbox WHERE (snbx_particular LIKE '%".$idSearchSeriesBoxes."%') 
							order by snbx_id desc limit 0,15";

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_seriesBox 	= "SELECT * FROM seriesbox WHERE snbx_compID in ('$selected_id') and (snbx_particular LIKE '%".$idSearchSeriesBoxes."%') 
								order by snbx_id desc limit 0,15";

		}

		// $q_seriesBox 	= "SELECT * FROM seriesbox WHERE (snbx_particular LIKE '%".$idSearchSeriesBoxes."%') 
		// 					order by snbx_id desc limit 0,15";
		$r_seriesBox 	= mysqli_query($conaccountform,$q_seriesBox) or die(mysql_error());
		$d_seriesBox	= mysqli_num_rows($r_seriesBox);
		if($d_seriesBox > 0 ){
			while($d_seriesBox = mysqli_fetch_assoc($r_seriesBox)) {

				$snbx_id 			= $d_seriesBox['snbx_id'];
				$snbx_serial 		= $d_seriesBox['snbx_serial'];
				$snbx_year 			= $d_seriesBox['snbx_year'];
				$snbx_particular 	= $d_seriesBox['snbx_particular'];
				$snbx_status 		= $d_seriesBox['snbx_status'];
				$snbx_createdBy 	= $d_seriesBox['snbx_createdBy'];
				$snbx_auditedBy 	= $d_seriesBox['snbx_auditedBy'];
				$snbx_compID 		= $d_seriesBox['snbx_compID'];
				$imagesource 		= "../assets/images/seriesBox/af.booklet.png";

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$snbx_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$EmpName 		= "Error";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				$q_mAuditor = "SELECT * FROM masterfile_employee WHERE EmpID='$snbx_auditedBy'";
				$r_mAuditor = mysqli_query($conhris,$q_mAuditor) or die(mysql_error());
				$d_mAuditor = mysqli_num_rows($r_mAuditor);
				if($d_mAuditor > 0 ){
					while($d_mAuditor = mysqli_fetch_assoc($r_mAuditor)) {
						$AuditorName 	= $d_mAuditor['FName'].' '.$d_mAuditor['MName'].' '.$d_mAuditor['LName'];
					}
				}else{
					$AuditorName 	= "Error";
				}

				$q_snReturncount 	= "SELECT COUNT(*) FROM seriesreturn WHERE snrt_snbxID='$snbx_id'"; 
				$r_snReturncount 	= mysqli_query($conaccountform,$q_snReturncount) or die(mysql_error());
				$d_snReturncount 	= mysqli_fetch_row($r_snReturncount);

	            if($snbx_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($snbx_status === "active"){

	            	$bgcolor 	= "success";
	            }else{
	            	$bgcolor 	= "danger";
	            }

	            $q_company 	= "SELECT * FROM company WHERE comp_id='$snbx_compID'";
				$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company = mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)) {
						$compName = strtoupper($d_company['comp_name']);
					}
				}else{
					$compName = "Unknown";
				}

				echo '
				
					<li class="list-group-item list-group-item-'.$bgcolor.'">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
						            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
						                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
						            </div>
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$snbx_id.'" 
                                	id="idEmployee*+*+*'.$snbx_id.'*+*+*'.$snbx_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.strtoupper($snbx_particular).'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.strtoupper($snbx_serial).' • '.$snbx_year.' • '.$compName.' ('.strtoupper($AuditorName).')</div>
                            </div>';

                            if($configCategory === "superadministrator" || $configCategory === "internalaudithead"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Details">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="details*+*+*'.
				                            $snbx_id.'*+*+*'.
				                            $snbx_particular.'*+*+*'.
				                            $d_snReturncount[0].'*+*+*'.
				                            $snbx_status.'*+*+*'.
				                            $snbx_year.'*+*+*'.
				                            $compName.'*+*+*'.
				                            $snbx_compID.'*+*+*'.
				                            strtoupper($AuditorName).'">
			                            	<i class="ri-stack-line text-success align-bottom me-1"></i>
			                            </a>
			                        </div>
	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="edit*+*+*'.
				                            $snbx_id.'*+*+*'.
				                            $snbx_particular.'*+*+*'.
				                            $d_snReturncount[0].'*+*+*'.
				                            $snbx_status.'*+*+*'.
				                            $snbx_year.'*+*+*'.
				                            $compName.'*+*+*'.
				                            $snbx_compID.'*+*+*'.
				                            strtoupper($AuditorName).'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="remove*+*+*'.
				                            $snbx_id.'*+*+*'.
				                            $snbx_particular.'*+*+*'.
				                            $d_snReturncount[0].'*+*+*'.
				                            $snbx_status.'*+*+*'.
				                            $snbx_year.'*+*+*'.
				                            $compName.'*+*+*'.
				                            $snbx_compID.'*+*+*'.
				                            strtoupper($AuditorName).'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="print*+*+*'.
				                            $snbx_id.'*+*+*'.
				                            $snbx_particular.'*+*+*'.
				                            $d_snReturncount[0].'*+*+*'.
				                            $snbx_status.'*+*+*'.
				                            $snbx_year.'*+*+*'.
				                            $compName.'*+*+*'.
				                            $snbx_compID.'*+*+*'.
				                            strtoupper($AuditorName).'">
			                            	<i class="ri-printer-line text-success align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	if($d_rcount[0] == 0){

	                        		echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $snbx_id.'*+*+*'.
					                            $snbx_particular.'*+*+*'.
					                            $d_snReturncount[0].'*+*+*'.
					                            $snbx_status.'*+*+*'.
					                            $snbx_year.'*+*+*'.
					                            $compName.'*+*+*'.
				                            	$snbx_compID.'*+*+*'.
				                            	strtoupper($AuditorName).'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $snbx_id.'*+*+*'.
					                            $snbx_particular.'*+*+*'.
					                            $d_snReturncount[0].'*+*+*'.
					                            $snbx_status.'*+*+*'.
					                            $snbx_year.'*+*+*'.
					                            $compName.'*+*+*'.
				                            	$snbx_compID.'*+*+*'.
				                            	strtoupper($AuditorName).'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';

	                        	}else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Details">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="details*+*+*'.
					                            $snbx_id.'*+*+*'.
					                            $snbx_particular.'*+*+*'.
					                            $d_snReturncount[0].'*+*+*'.
					                            $snbx_status.'*+*+*'.
					                            $snbx_year.'*+*+*'.
					                            $compName.'*+*+*'.
				                            	$snbx_compID.'*+*+*'.
				                            	strtoupper($AuditorName).'">
				                            	<i class="ri-stack-line text-success align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="print*+*+*'.
					                            $snbx_id.'*+*+*'.
					                            $snbx_particular.'*+*+*'.
					                            $d_snReturncount[0].'*+*+*'.
					                            $snbx_status.'*+*+*'.
					                            $snbx_year.'*+*+*'.
					                            $compName.'*+*+*'.
				                            	$snbx_compID.'*+*+*'.
				                            	strtoupper($AuditorName).'">
				                            	<i class="ri-printer-line text-success align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';

	                        	}

	                        }

                        echo'</div>
                    </li>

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
                                        <div class="spinner-border text-success" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <div class="mt-4">
                                            <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                            <p class="text-muted mb-0">We did not find any '.$idSearchSeriesBoxes.' in the List.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewSeriesBoxesModalConfirmationEvent'){

		$snbx_id 				= $_POST["snbx_id"];
		$snbx_year 				= strtoupper($_POST["snbx_year"]);
		$snbx_particular 		= $_POST["snbx_particular"];
		$snbx_status 			= $_POST["snbx_status"];
		$snbx_compID 			= $_POST["snbx_compID"];
		$snbx_auditedBy 		= $_POST["snbx_auditedBy"];
		$snbx_particularTemp 	= strtoupper($_POST["snbx_particular"]);
		$snbx_serial 			= 'mc'.substr(uniqid(), 5, 8);

		if($snbx_id == 0){

			$q_seriesBoxCount 	= "SELECT COUNT(*) FROM seriesbox WHERE Ucase(snbx_particular)='$snbx_particularTemp' and snbx_compID='$snbx_compID'"; 
			$r_seriesBoxCount 	= mysqli_query($conaccountform,$q_seriesBoxCount) or die(mysql_error());
			$d_seriesBoxCount 	= mysqli_fetch_row($r_seriesBoxCount);

			if($d_seriesBoxCount[0] == 0){

				$q_seriesBox 	= "INSERT INTO seriesbox VALUES(null,'$snbx_serial','$snbx_year','$snbx_compID','$snbx_particular','$snbx_auditedBy',
								'$snbx_status','$snbx_createdBy','$snbx_createdAt','$snbx_modifiedBy','$snbx_modifiedAt')";
				$r_seriesBox 	= mysqli_query($conaccountform,$q_seriesBox) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_seriesBox  	= "UPDATE seriesbox SET snbx_particular='$snbx_particular', snbx_year='$snbx_year', snbx_compID='$snbx_compID', 
							snbx_auditedBy='$snbx_auditedBy', snbx_status='$snbx_status', snbx_modifiedBy='$snbx_modifiedBy', 
							snbx_modifiedAt='$snbx_modifiedAt' WHERE snbx_id='$snbx_id'";
			$r_seriesBox 	= mysqli_query($conaccountform,$q_seriesBox) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewSeriesBoxesModalConfirmationRemoveEvent'){

		$snbx_id 	= $_POST["snbx_id"];
		$q_remove 	= "DELETE FROM seriesbox WHERE snbx_id='$snbx_id'";
		$r_remove 	= mysqli_query($conaccountform,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'idSeriesBoxeslistDetails'){

		$_SESSION['idDetailsBoxID'] 	= $_POST["snbx_id"];
		$_SESSION['idDetailsBoxCompID'] = $_POST["snbx_compID"];
		$_SESSION['idDetailsBoxCompN'] 	= $_POST["snbx_compName"];
		

	}

	if($master_key === 'idSeriesBoxeslistPrint'){

		$_SESSION['idPrintBoxID'] 		= $_POST["snbx_id"];
		$_SESSION['idPrintBoxCompID'] 	= $_POST["snbx_compID"];
		$_SESSION['idPrintBoxCompN'] 	= $_POST["snbx_compName"];

	}


	include("conn_close.php");
	
 ?>