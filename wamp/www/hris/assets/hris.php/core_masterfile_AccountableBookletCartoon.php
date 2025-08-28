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
	$mc_createdBy 	= $_SESSION['hris_EmpID'];
	$mc_createdAt 	= date('Y/m/d H:i:s');
	$mc_modifiedBy = $_SESSION['hris_EmpID'];
	$mc_modifiedAt	= date('Y/m/d H:i:s');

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

	if($master_key === 'idBookletCartoonlist'){

		$idSearchBookletCartoon 	= $_POST['idSearchBookletCartoon'];

		$q_accountableForm 	= "SELECT * FROM masterfile_cartoon WHERE (mc_particular LIKE '%".$idSearchBookletCartoon."%') 
							order by mc_id desc limit 0,15";
		$r_accountableForm 	= mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());
		$d_accountableForm	= mysqli_num_rows($r_accountableForm);
		if($d_accountableForm > 0 ){
			while($d_accountableForm = mysqli_fetch_assoc($r_accountableForm)) {

				$mc_id 			= $d_accountableForm['mc_id'];
				$mc_serial 		= $d_accountableForm['mc_serial'];
				$mc_year 		= $d_accountableForm['mc_year'];
				$mc_particular 	= $d_accountableForm['mc_particular'];
				$mc_status 		= $d_accountableForm['mc_status'];
				$mc_createdBy 	= $d_accountableForm['mc_createdBy'];
				$mc_compID 		= $d_accountableForm['mc_compID'];
				$imagesource 	= "../assets/images/accountableForm/af.booklet.png";

				$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mc_createdBy'";
				$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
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

				$q_rcount = "SELECT COUNT(*) FROM seriesnumber WHERE sn_mcID='$mc_id'"; 
				$r_rcount = mysqli_query($conaccountform,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mc_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mc_status === "active"){

	            	$bgcolor 	= "success";
	            }else{
	            	$bgcolor 	= "danger";
	            }

	            $q_company 	= "SELECT * FROM company WHERE comp_id='$mc_compID'";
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
                                <a href="#'.$mc_id.'" 
                                	id="idEmployee*+*+*'.$mc_id.'*+*+*'.$mc_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.strtoupper($mc_particular).'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.strtoupper($mc_serial).' • '.$mc_year.' • '.$compName.'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Details">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="details*+*+*'.
				                            $mc_id.'*+*+*'.
				                            $mc_particular.'*+*+*'.
				                            $d_rcount[0].'*+*+*'.
				                            $mc_status.'*+*+*'.
				                            $mc_year.'*+*+*'.
				                            $compName.'*+*+*'.
				                            $mc_compID.'">
			                            	<i class="ri-stack-line text-success align-bottom me-1"></i>
			                            </a>
			                        </div>
	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="edit*+*+*'.
				                            $mc_id.'*+*+*'.
				                            $mc_particular.'*+*+*'.
				                            $d_rcount[0].'*+*+*'.
				                            $mc_status.'*+*+*'.
				                            $mc_year.'*+*+*'.
				                            $compName.'*+*+*'.
				                            $mc_compID.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="remove*+*+*'.
				                            $mc_id.'*+*+*'.
				                            $mc_particular.'*+*+*'.
				                            $d_rcount[0].'*+*+*'.
				                            $mc_status.'*+*+*'.
				                            $mc_year.'*+*+*'.
				                            $compName.'*+*+*'.
				                            $mc_compID.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="print*+*+*'.
				                            $mc_id.'*+*+*'.
				                            $mc_particular.'*+*+*'.
				                            $d_rcount[0].'*+*+*'.
				                            $mc_status.'*+*+*'.
				                            $mc_year.'*+*+*'.
				                            $compName.'*+*+*'.
				                            $mc_compID.'">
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
					                            $mc_id.'*+*+*'.
					                            $mc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mc_status.'*+*+*'.
					                            $mc_year.'*+*+*'.
					                            $compName.'*+*+*'.
				                            	$mc_compID.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mc_id.'*+*+*'.
					                            $mc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mc_status.'*+*+*'.
					                            $mc_year.'*+*+*'.
					                            $compName.'*+*+*'.
				                            	$mc_compID.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';

	                        	}else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Details">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="details*+*+*'.
					                            $mc_id.'*+*+*'.
					                            $mc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mc_status.'*+*+*'.
					                            $mc_year.'*+*+*'.
					                            $compName.'*+*+*'.
				                            	$mc_compID.'">
				                            	<i class="ri-stack-line text-success align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="print*+*+*'.
					                            $mc_id.'*+*+*'.
					                            $mc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mc_status.'*+*+*'.
					                            $mc_year.'*+*+*'.
					                            $compName.'*+*+*'.
				                            	$mc_compID.'">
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
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any '.$idSearchBookletCartoon.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewBookletCartoonModalConfirmationEvent'){

		$mc_id 				= $_POST["mc_id"];
		$mc_year 			= strtoupper($_POST["mc_year"]);
		$mc_particular 		= $_POST["mc_particular"];
		$mc_status 			= $_POST["mc_status"];
		$mc_compID 			= $_POST["mc_compID"];
		$mc_particularTemp 	= strtoupper($_POST["mc_particular"]);
		$mc_serial 			= 'mc'.substr(uniqid(), 5, 8);

		if($mc_id == 0){

			$q_accountableFormCount = "SELECT COUNT(*) FROM masterfile_cartoon WHERE Ucase(mc_particular)='$mc_particularTemp'"; 
			$r_accountableFormCount = mysqli_query($conaccountform,$q_accountableFormCount) or die(mysql_error());
			$d_accountableFormCount = mysqli_fetch_row($r_accountableFormCount);

			if($d_accountableFormCount[0] == 0){

				$q_accountableForm 	= "INSERT INTO masterfile_cartoon VALUES(null,'$mc_serial','$mc_year','$mc_compID','$mc_particular',
									'$mc_status','$mc_createdBy','$mc_createdAt','$mc_modifiedBy','$mc_modifiedAt')";
				$r_accountableForm 	= mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_accountableForm  = "UPDATE masterfile_cartoon SET mc_particular='$mc_particular', mc_year='$mc_year', mc_compID='$mc_compID', 
								mc_status='$mc_status', mc_modifiedBy='$mc_modifiedBy', mc_modifiedAt='$mc_modifiedAt' WHERE mc_id='$mc_id'";
			$r_accountableForm 	= mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewBookletCartoonModalConfirmationRemoveEvent'){

		$mc_id 		= $_POST["mc_id"];
		$q_remove 	= "DELETE FROM masterfile_cartoon WHERE mc_id='$mc_id'";
		$r_remove 	= mysqli_query($conaccountform,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'idBookletCartoonlistDetails'){

		$_SESSION['idDetailsCartoonID'] = $_POST["mc_id"];
		$_SESSION['idDetailsCTCompID'] 	= $_POST["mc_compID"];
		$_SESSION['idDetailsCTCompN'] 	= $_POST["mc_compName"];
		

	}

	if($master_key === 'idBookletCartoonlistPrint'){

		$_SESSION['idPrintCartoonID'] 	= $_POST["mc_id"];
		$_SESSION['idPrintCTCompID'] 	= $_POST["mc_compID"];
		$_SESSION['idPrintCTCompN'] 	= $_POST["mc_compName"];

	}


	include("conn_close.php");
	
 ?>