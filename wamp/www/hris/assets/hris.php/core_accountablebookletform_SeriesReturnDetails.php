<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configcategory 	= $_SESSION['config_category'];
	$snrt_createdBy 	= $_SESSION['hris_EmpID'];
	$snrt_createdAt 	= date('Y/m/d H:i:s');
	$snrt_modifiedBy 	= $_SESSION['hris_EmpID'];
	$snrt_modifiedAt 	= date('Y/m/d H:i:s');
	$sn_compID 			= $_SESSION['idDetailsBoxCompID'];
	$snbx_id 			= $_SESSION['idDetailsBoxID'];
	// $snrt_modifiedBy 	= $_SESSION['hris_EmpID'];
	// $snrt_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'sn_branchID'){

		echo '<option selected id="0">Select Your Branch</option>';
		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$sn_compID' order by branch_name asc";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch 	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)) {
				
				$branch_id 	= $d_branch['branch_id'];
				$branchName = strtoupper($d_branch['branch_name']);

				echo '<option id="'.$branch_id.'">'.$branchName.'</option>';

	    	}

		}

	}

	if($master_key === 'idSerialNumberHeader'){

		$q_cartoon 	= "SELECT * FROM seriesbox WHERE snbx_id='$snbx_id'";
		$r_cartoon 	= mysqli_query($conaccountform,$q_cartoon) or die(mysql_error());
		$d_cartoon 	= mysqli_num_rows($r_cartoon);
		if($d_cartoon > 0 ){
			while($d_cartoon = mysqli_fetch_assoc($r_cartoon)) {
				$ctName 		= '<span class="counter-value">'.$d_cartoon['snbx_particular'].'</span>';
				$snbx_year 		= $d_cartoon['snbx_year'];
				$snbx_createdBy = $d_cartoon['snbx_createdBy'];
				$q_empAudit 	= "SELECT * FROM masterfile_employee WHERE EmpID='$snbx_createdBy'";
				$r_empAudit 	= mysqli_query($conhris,$q_empAudit) or die(mysql_error());
				$d_empAudit 	= mysqli_num_rows($r_empAudit);
				if($d_empAudit > 0 ){
					while($d_empAudit = mysqli_fetch_assoc($r_empAudit)) {

						$empAuditName 	= $d_empAudit['FName'].' '.$d_empAudit['LName'];

					}
				}else{
					$empAuditName 		= "None";
				}
				$ctName = $ctName.' <span class="text-muted fw-normal fs-sm"><span class="text-success fw-medium"><i class="bi bi-arrow-up"></i> '.$snbx_year.'</span> AuditedBy : '.$empAuditName.'</span>';
			}
		}else{
			$ctName 	= '<span class="counter-value">UNKNOWN</span>';
		}

		echo $ctName;

	}

	if($master_key === 'idSeriesNumberList'){
		
		$idSNSearch 	= $_POST['idSNSearch'];
		$q_seriesNumber = "SELECT * FROM seriesnumber as sn, seriesreturn as snrt, seriesbox as snbx WHERE sn.sn_id=snrt.snrt_snID and snrt.snrt_snbxID=snbx.snbx_id 
						and snrt.snrt_snbxID='$snbx_id' and sn.sn_compID='$sn_compID' and 
						(sn.sn_seriesStart LIKE '%".$idSNSearch."%' or sn.sn_seriesEnd LIKE '%".$idSNSearch."%') 
						order by sn.sn_seriesStart desc, sn.sn_maID asc";

						// order by snrt.snrt_createdAt desc
		// $q_seriesNumber = "SELECT * FROM seriesnumber WHERE sn_mcID='$snbx_id' and sn_compID='$sn_compID' and sn_returnremark='yes' and 
		// 				(sn_seriesStart LIKE '%".$idSNSearch."%' or sn_seriesEnd LIKE '%".$idSNSearch."%') order by snbx_createdAt desc limit 0,50";
		$r_seriesNumber = mysqli_query($conaccountform,$q_seriesNumber) or die(mysql_error());
		$d_seriesNumber	= mysqli_num_rows($r_seriesNumber);
		if($d_seriesNumber > 0 ){
			while($d_seriesNumber = mysqli_fetch_assoc($r_seriesNumber)) {

				$sn_id 				= $d_seriesNumber['sn_id'];
				$sn_serial 			= $d_seriesNumber['sn_serial'];
				$sn_periodDate 		= date('Y-M-d', strtotime($d_seriesNumber['sn_periodDate']));
				$sn_seriesPrefix 	= $d_seriesNumber['sn_seriesPrefix'];
				$sn_seriesStart 	= $d_seriesNumber['sn_seriesStart'];
				$sn_seriesEnd 		= $d_seriesNumber['sn_seriesEnd'];
				$sn_compID 			= $d_seriesNumber['sn_compID'];
				$sn_branchID 		= $d_seriesNumber['sn_branchID'];
				$sn_maID 			= $d_seriesNumber['sn_maID'];
				$sn_returnremark 	= $d_seriesNumber['sn_returnremark'];
				$sn_notation 		= $d_seriesNumber['sn_notation'];
				$sn_createdBy 		= $d_seriesNumber['sn_createdBy'];
				$snbx_auditedBy 	= $d_seriesNumber['snbx_auditedBy'];
				$snbx_createdAt 	= date('Y-M-d h:iA', strtotime($d_seriesNumber['snbx_createdAt']));

				$q_mbranch = "SELECT * FROM branch WHERE branch_id='$sn_branchID'";
				$r_mbranch = mysqli_query($conhris,$q_mbranch) or die(mysql_error());
				$d_mbranch = mysqli_num_rows($r_mbranch);
				if($d_mbranch > 0 ){
					while($d_mbranch = mysqli_fetch_assoc($r_mbranch)) {
						$branch_name = $d_mbranch['branch_name'];
					}
				}else{

					$branch_name = "Unknown";
				}

				$q_accountableForm 	= "SELECT * FROM masterfile_accountableform WHERE ma_id='$sn_maID'";
				$r_accountableForm 	= mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());
				$d_accountableForm 	= mysqli_num_rows($r_accountableForm);
				if($d_accountableForm > 0 ){
					while($d_accountableForm = mysqli_fetch_assoc($r_accountableForm)) {
						$ma_particular = strtoupper($d_accountableForm['ma_particular']).' ('.strtoupper($d_accountableForm['ma_code']).')';
					}
				}else{
					$ma_particular = "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$sn_createdBy'";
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

				$q_empAudit = "SELECT * FROM masterfile_employee WHERE EmpID='$snbx_auditedBy'";
				$r_empAudit = mysqli_query($conhris,$q_empAudit) or die(mysql_error());
				$d_empAudit = mysqli_num_rows($r_empAudit);
				if($d_empAudit > 0 ){
					while($d_empAudit = mysqli_fetch_assoc($r_empAudit)) {

						$empAuditName 	= $d_empAudit['FName'].' '.$d_empAudit['LName'];

					}
				}else{
					$empAuditName 		= "None";
					// $imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				// $q_rcount = "SELECT COUNT(*) FROM seriesnumber WHERE sn_mcID='$sn_id'"; 
				// $r_rcount = mysqli_query($conaccountform,$q_rcount) or die(mysql_error());
				// $d_rcount = mysqli_fetch_row($r_rcount);

				$q_cntMissCancel = "SELECT COUNT(*) FROM seriesremark WHERE snrm_snID='$sn_id'"; 
				$r_cntMissCancel = mysqli_query($conaccountform,$q_cntMissCancel) or die(mysql_error());
				$d_cntMissCancel = mysqli_fetch_row($r_cntMissCancel);

	            if($sn_returnremark === "no"){
	            	$bgcolor 	= "danger";
	            	$ctName 	= "Not Yet Return";
	            }else if($sn_returnremark === "yes"){
	            	$bgcolor 	= "success";

	            	$q_cartoon 	= "SELECT * FROM seriesbox WHERE snbx_id='$snbx_id'";
					$r_cartoon 	= mysqli_query($conaccountform,$q_cartoon) or die(mysql_error());
					$d_cartoon 	= mysqli_num_rows($r_cartoon);
					if($d_cartoon > 0 ){
						while($d_cartoon = mysqli_fetch_assoc($r_cartoon)) {
							$ctName = $d_cartoon['snbx_particular'].' ('.$d_cartoon['snbx_year'].')';
						}
					}else{
						$ctName 	= "Unknown";
					}
	            }

	            if($sn_seriesPrefix === ""){
	            	$sn_seriesPrefix = "";
	            }else{
	            	$sn_seriesPrefix = ' ('.$sn_seriesPrefix.')';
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
                                <a href="#'.$sn_id.'" 
                                	id="idSerialNumber*+*+*'.
                                	$sn_id.'*+*+*'.
                                	$d_cntMissCancel[0].'*+*+*'.
                                	$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.'" class="p-0"> 
                                	<p class="fw-medium text-truncate mb-0">'.
                                		$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.' • '.strtoupper($branch_name).'
                                	</p>
                                </a>
                                <div class="text-secondary fs-xs text-truncate"><i class="ri-archive-line align-middle text-info"></i> '.
                                	strtoupper($sn_periodDate).' • '.strtoupper($ma_particular).'
                                </div>
                            </div>';

                            if($d_cntMissCancel[0] == 0){

                            	echo '

	                            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Unreturned">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="unreturned*+*+*'.
			                            	$sn_id.'*+*+*'.
			                            	$d_cntMissCancel[0].'*+*+*'.
                                			$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.'">
			                            	<i class="ri-reply-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="New Missing/Cancelled">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="missingcancel*+*+*'.
			                            	$sn_id.'*+*+*'.
			                            	$d_cntMissCancel[0].'*+*+*'.
                                			$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.'">
			                            	<i class="ri-zoom-out-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

                            }else{

                            	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="New Missing/Cancelled">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="missingcancel*+*+*'.
			                            	$sn_id.'*+*+*'.
			                            	$d_cntMissCancel[0].'*+*+*'.
                                			$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.'">
			                            	<i class="ri-zoom-out-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

                            }	

                            if($d_cntMissCancel[0] != 0){

                            	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Details Missing/Cancelled">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="missingcanceldetails*+*+*'.
			                            	$sn_id.'*+*+*'.
			                            	$d_cntMissCancel[0].'*+*+*'.
	                            			$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.'">
			                            	<i class="ri-contacts-book-upload-line text-primary align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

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
                                <div class="card-body text-center p-5">
                                	<div class="spinner-border text-success" role="status">
		                                <span class="visually-hidden">Loading...</span>
		                            </div>
		                            <div class="mt-4">
		                                <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Series Number <b class="text-dark">_'.$idSNSearch.'</b> Boxes Details.</p>
		                            </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}



	if($master_key === 'idNoSeriesNumberList'){

		$sn_seriesPrefix 	= $_POST['sn_seriesPrefix'];
		$sn_branchID 		= $_POST['sn_branchID'];
		$sn_maID 			= $_POST['sn_maID'];
		$idModalSNSearch 	= $_POST['idModalSNSearch'];
		
		// echo $sn_seriesPrefix.' '.$sn_branchID.' '.$sn_maID.' '.$idModalSNSearch.' ';
		$q_seriesNumber = "SELECT * FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_branchID='$sn_branchID' and 
						sn_maID='$sn_maID' and sn_returnremark='no' and (sn_seriesStart LIKE '%".$idModalSNSearch."%' or 
						sn_seriesEnd LIKE '%".$idModalSNSearch."%') order by sn_seriesStart desc limit 0,20";
		$r_seriesNumber = mysqli_query($conaccountform,$q_seriesNumber) or die(mysql_error());
		$d_seriesNumber	= mysqli_num_rows($r_seriesNumber);
		if($d_seriesNumber > 0 ){
			while($d_seriesNumber = mysqli_fetch_assoc($r_seriesNumber)) {

				$sn_id 				= $d_seriesNumber['sn_id'];
				$sn_serial 			= $d_seriesNumber['sn_serial'];
				$sn_periodDate 		= date('Y-M-d', strtotime($d_seriesNumber['sn_periodDate']));
				$sn_seriesPrefix 	= $d_seriesNumber['sn_seriesPrefix'];
				$sn_seriesStart 	= $d_seriesNumber['sn_seriesStart'];
				$sn_seriesEnd 		= $d_seriesNumber['sn_seriesEnd'];
				$sn_compID 			= $d_seriesNumber['sn_compID'];
				$sn_branchID 		= $d_seriesNumber['sn_branchID'];
				$sn_maID 			= $d_seriesNumber['sn_maID'];
				$sn_returnremark 	= $d_seriesNumber['sn_returnremark'];
				$sn_notation 		= $d_seriesNumber['sn_notation'];
				$sn_createdBy 		= $d_seriesNumber['sn_createdBy'];
				$sn_createdAt 		= date('Y-M-d h:iA', strtotime($d_seriesNumber['sn_createdAt']));

				$q_mbranch = "SELECT * FROM branch WHERE branch_id='$sn_branchID'";
				$r_mbranch = mysqli_query($conhris,$q_mbranch) or die(mysql_error());
				$d_mbranch = mysqli_num_rows($r_mbranch);
				if($d_mbranch > 0 ){
					while($d_mbranch = mysqli_fetch_assoc($r_mbranch)) {
						$branch_name = $d_mbranch['branch_name'];
					}
				}else{

					$branch_name = "Unknown";
				}

				$q_accountableForm 	= "SELECT * FROM masterfile_accountableform WHERE ma_id='$sn_maID'";
				$r_accountableForm 	= mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());
				$d_accountableForm 	= mysqli_num_rows($r_accountableForm);
				if($d_accountableForm > 0 ){
					while($d_accountableForm = mysqli_fetch_assoc($r_accountableForm)) {
						$ma_particular = strtoupper($d_accountableForm['ma_particular']).' ('.strtoupper($d_accountableForm['ma_code']).')';
					}
				}else{
					$ma_particular = "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$sn_createdBy'";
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

				// $q_empAudit = "SELECT * FROM masterfile_employee WHERE EmpID='$snbx_auditedBy'";
				// $r_empAudit = mysqli_query($conhris,$q_empAudit) or die(mysql_error());
				// $d_empAudit = mysqli_num_rows($r_empAudit);
				// if($d_empAudit > 0 ){
				// 	while($d_empAudit = mysqli_fetch_assoc($r_empAudit)) {

				// 		$empAuditName 	= $d_empAudit['FName'].' '.$d_empAudit['LName'];

				// 	}
				// }else{
				// 	$empAuditName 		= "None";
				// }

	            if($sn_seriesPrefix === ""){
	            	$sn_seriesPrefix = "";
	            }else{
	            	$sn_seriesPrefix = ' ('.$sn_seriesPrefix.')';
	            }
				echo '
				
					<li class="list-group-item list-group-item-danger">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
						            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
						                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
						            </div>
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden" data-bs-toggle="tooltip" data-bs-placement="top" title="Click Series Number to Return">
                                <a href="#'.$sn_id.'" 
                                	id="snreturn*+*+*'.
                                	$sn_id.'*+*+*'.
                                	$snbx_id.'" class="p-0"> 
                                	<p class="fw-medium text-truncate mb-0">'.
                                		$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.' <span class="badge bg-success">'.strtoupper($branch_name).'</span>
                                	</p>
                                </a>
                                <div class="text-secondary fs-xs text-truncate"><i class="ri-archive-line align-bottom text-info"></i> '.
                                	strtoupper($sn_periodDate).' • '.$ma_particular.'
                                </div>
                            </div>
                        </div>
                    </li>

				';

			}

		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">

                                <div class="card-body text-center p-5">
                                	<div class="spinner-border text-success" role="status">
		                                <span class="visually-hidden">Loading...</span>
		                            </div>
		                            <div class="mt-4">
		                                <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any <b class="text-dark">_'.$idModalSNSearch.'</b> in Series Number.</p>
		                            </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNoSeriesNumberListReturn'){

		$idNoSNListKey 		= $_POST["idNoSNListKey"];
		$idNoSNListID 		= $_POST["idNoSNListID"];
		$idNoSNListBoxID 	= $_POST["idNoSNListBoxID"];
		$snrt_serial 		= 'snrt'.substr(uniqid(), 5, 8);

		if($idNoSNListKey === "snreturn"){

			$q_returnCount 	= "SELECT COUNT(*) FROM seriesreturn WHERE snrt_snID='$idNoSNListID'"; 
			$r_returnCount 	= mysqli_query($conaccountform,$q_returnCount) or die(mysql_error());
			$d_returnCount 	= mysqli_fetch_row($r_returnCount);

			if($d_returnCount[0] == 0){

				$q_snReturn = "INSERT INTO seriesreturn VALUES(null,'$snrt_serial','$idNoSNListID','$idNoSNListBoxID',
							'$snrt_createdBy','$snrt_createdAt')";
				$r_snReturn = mysqli_query($conaccountform,$q_snReturn) or die(mysql_error());

				$q_upReturn = "UPDATE seriesnumber SET sn_returnremark='yes' WHERE sn_id='$idNoSNListID'";
				$r_upReturn = mysqli_query($conaccountform,$q_upReturn) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}

	}



	if($master_key === 'listofseriesremark'){

		$counter 		= 0;
		$snrm_snumber 	= $_POST['idSNInformation'];
		$snrm_snID 		= $_POST['snrm_snID'];
		$q_seriesRemark = "SELECT * FROM seriesremark WHERE snrm_snID='$snrm_snID' order by snrm_number asc";
		$r_seriesRemark = mysqli_query($conaccountform,$q_seriesRemark) or die(mysql_error());
		$d_seriesRemark = mysqli_num_rows($r_seriesRemark);
		if($d_seriesRemark > 0 ){
			while($d_seriesRemark = mysqli_fetch_assoc($r_seriesRemark)) {
				
				$snrm_id 		= $d_seriesRemark['snrm_id'];
				$snrm_snID 		= $d_seriesRemark['snrm_snID'];
				$snrm_remark 	= $d_seriesRemark['snrm_remark'];
				$snrm_number 	= $d_seriesRemark['snrm_number'];
				$snrm_notation 	= $d_seriesRemark['snrm_notation'];
				$snrm_createdBy = $d_seriesRemark['snrm_createdBy'];
				$snrm_createdAt = date('Y-M-d h:i A', strtotime($d_seriesRemark['snrm_createdAt']));
				$counter 		= $counter + 1;
				$totalcounter	= $counter / 2;

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$snrm_createdBy'";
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
					$EmpName 		= "Unknown Employee";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				if($snrm_remark === "cancelled"){
					$textprimary = "danger";
				}else{
					$textprimary = "primary";
				}

	            echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="chat-user-img flex-shrink-0">
                            <div class="avatar-xs">
					            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
					                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
					            </div>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md"><span class="badge bg-'.$textprimary.'">'.strtoupper($snrm_remark).'#</span> '.$snrm_number.'</h6>
                        	<p class="text-muted mb-1">Notation : '.$snrm_notation.'</p>
                            <p class="text-muted mb-1">'.strtoupper($snrm_createdAt).'</p>
                        </div>';

                        if($configcategory === "superadministrator" || $configcategory === "internalaudithead"){

                    		echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="javascript:void(0);" class="d-block text-body p-1 px-2" 
			                            id="snrmEdit*+*+*'.
					                	$snrm_id.'*+*+*'.
					                	$snrm_number.'*+*+*'.
					                	$snrm_notation.'*+*+*'.
					                	$snrm_remark.'*+*+*'.
					                	$snrm_snumber.'*+*+*'.
					                	$snrm_snID.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="javascript:void(0);" class="d-block text-body p-1 px-2" 
		                            	id="snrmRemove*+*+*'.
					                	$snrm_id.'*+*+*'.
					                	$snrm_number.'*+*+*'.
					                	$snrm_notation.'*+*+*'.
					                	$snrm_remark.'*+*+*'.
					                	$snrm_snumber.'*+*+*'.
					                	$snrm_snID.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';

                    	}else if($snrm_createdBy === $hris_EmpID ){

                    		echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="javascript:void(0);" class="d-block text-body p-1 px-2" 
			                            id="snrmEdit*+*+*'.
					                	$snrm_id.'*+*+*'.
					                	$snrm_number.'*+*+*'.
					                	$snrm_notation.'*+*+*'.
					                	$snrm_remark.'*+*+*'.
					                	$snrm_snumber.'*+*+*'.
					                	$snrm_snID.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';

                    	}
	                        
                echo '</div>';

	    	}

		}else{

			echo '

				<div class="card rounded-0 border-0 border-top border-dashed shadow-none mb-0">
                    <div class="card-body">
                        <div class="text-center py-4">
                            <div class="spinner-border text-success" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <div class="mt-4">
                                <h4 class="mb-3">Please Wait!</h4>
                                <p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}


	if($master_key === 'idModalUnreturnConfirmed'){

		$snrt_snID 	= $_POST["snrt_snID"];
		$q_unreturn = "DELETE FROM seriesreturn WHERE snrt_snID='$snrt_snID'";
		$r_unreturn = mysqli_query($conaccountform,$q_unreturn) or die(mysql_error());

		$q_sNumber  = "UPDATE seriesnumber SET sn_returnremark='no' WHERE sn_id='$snrt_snID'";
		$r_sNumber 	= mysqli_query($conaccountform,$q_sNumber) or die(mysql_error());

		echo "Successfully Unreturned Series Number!";

	}



	if($master_key === 'idModalMissingCancelledRemoveSave'){

		$snrm_id 		= $_POST["snrm_id"];
		$snrm_number 	= $_POST["snrm_number"];
		$snrm_snID 		= $_POST["snrm_snID"];

		$q_seriesRemark = "SELECT * FROM seriesremark WHERE snrm_id='$snrm_id'";
		$r_seriesRemark = mysqli_query($conaccountform,$q_seriesRemark) or die(mysql_error());
		$d_seriesRemark = mysqli_num_rows($r_seriesRemark);
		if($d_seriesRemark > 0 ){
			while($d_seriesRemark = mysqli_fetch_assoc($r_seriesRemark)) {
				
				$snrm_id 		= $d_seriesRemark['snrm_id'];
				$snrm_snID 		= $d_seriesRemark['snrm_snID'];
				$snrm_number 	= $d_seriesRemark['snrm_number'];
				$snrm_remark 	= $d_seriesRemark['snrm_remark'];
				$snrm_notation 	= $d_seriesRemark['snrm_notation'];
				$snrml_serial  	= 'snrml'.substr(uniqid(), 5, 8);

				$snrml_snrmNotation = $snrm_remark.' #'.$snrm_number.', '.$snrm_notation;
				$q_snrmlogs 	= "INSERT INTO seriesremarklogs VALUES(null,'$snrml_serial','$snrm_snID','$snrml_snrmNotation',
								'remove','$snrt_createdBy','$snrt_createdAt')";
				$r_snrmlogs 	= mysqli_query($conaccountform,$q_snrmlogs) or die(mysql_error());

			}
		}

		$q_snremarks  	= "DELETE FROM seriesremark WHERE snrm_id='$snrm_id'";
		$r_snremarks 	= mysqli_query($conaccountform,$q_snremarks) or die(mysql_error());

		echo "Successfully Deleted Number ".$snrm_number;

	}


	if($master_key === 'idModalMissingCancelledConfirmSave'){

		$snrm_id 		= $_POST["snrm_id"];
		$snrm_snID 		= $_POST["snrm_snID"];
		$snrm_remark 	= $_POST["snrm_remark"];
		$snrm_number 	= $_POST["snrm_number"];
		$snrm_notation 	= $_POST["snrm_notation"];

		if($snrm_id == 0){

			$q_snremarksCount = "SELECT COUNT(*) FROM seriesremark WHERE snrm_number='$snrm_number' and snrm_snID='$snrm_snID'"; 
			$r_snremarksCount = mysqli_query($conaccountform,$q_snremarksCount) or die(mysql_error());
			$d_snremarksCount = mysqli_fetch_row($r_snremarksCount);

			if($d_snremarksCount[0] == 0){

				$q_snremarks 	= "INSERT INTO seriesremark VALUES(null,'$snrm_snID','$snrm_number','$snrm_remark',
								'$snrm_notation','$snrt_createdBy','$snrt_createdAt','$snrt_modifiedBy','$snrt_modifiedAt')";
				$r_snremarks 	= mysqli_query($conaccountform,$q_snremarks) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_snremarks  	= "UPDATE seriesremark SET snrm_number='$snrm_number', snrm_remark='$snrm_remark', 
							snrm_notation='$snrm_notation', snrm_modifiedBy='$snrt_modifiedBy', snrm_modifiedAt='$snrt_modifiedAt' 
							WHERE snrm_id='$snrm_id'";
			$r_snremarks 	= mysqli_query($conaccountform,$q_snremarks) or die(mysql_error());

			echo "altered";

		}
	}






















































	// if($master_key === 'idSeriesNumberCount'){

	// 	$sn_seriesPrefix 	= $_POST['sn_seriesPrefix'];
	// 	$sn_branchID 		= $_POST['sn_branchID'];
	// 	$sn_maID 			= $_POST['sn_maID'];
	// 	$sn_returnremark 			= 'yes';
	// 	$idSNSearch 		= $_POST['idSNSearch'];

	// 	$q_seriesNumber = "SELECT COUNT(*) FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_compID='$sn_compID' and 
	// 					sn_branchID='$sn_branchID' and sn_maID='$sn_maID' and sn_returnremark='$sn_returnremark' and 
	// 					(sn_seriesStart LIKE '%".$idSNSearch."%' or sn_seriesEnd LIKE '%".$idSNSearch."%')";
	// 	$r_seriesNumber = mysqli_query($conaccountform,$q_seriesNumber) or die(mysql_error());
	// 	$d_seriesNumber = mysqli_fetch_row($r_seriesNumber);

	// 	echo $d_seriesNumber[0];

	// }


	// if($master_key === 'idSeriesNumberCountZero'){

	// 	$idSeriesNumberCount 	= $_POST['idSeriesNumberCount'];
	// 	$idSNSearch 			= $_POST['idSNSearch'];

	// 	echo '

	// 		<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
    //             <div>
    //                 <div class="card rounded-0 border-bottom border-top border-dashed">
    //                     <div class="card rounded-0 border-0 shadow-none mb-0">
    //                         <div class="card-body">
    //                             <div class="text-center py-5">
    //                                 <i class="ph-magnifying-glass fs-1 text-primary"></i>
    //                                 <h5 class="mt-2">" Uh oh, No Search Found "</h5>
    //                                 <p class="text-muted mb-0">We did not find any Series Number '.$idSNSearch.' Boxes Details.</p>
    //                             </div>
    //                         </div>
    //                     </div>
    //                 </div>
    //             </div>
    //         </div>

	// 	';

	// }

	// if($master_key === 'idSeriesNumberList'){

	// 	$sn_seriesPrefix 		= $_POST['sn_seriesPrefix'];
	// 	$sn_branchID 			= $_POST['sn_branchID'];
	// 	$sn_maID 				= $_POST['sn_maID'];
	// 	$sn_returnremark 				= 'yes';
	// 	$idSNSearch 			= $_POST['idSNSearch'];
	// 	$idSeriesNumberCount 	= $_POST['idSeriesNumberCount'];
	// 	$sn_maName 				= $_POST['sn_maName'];
		
		
	// 	$q_seriesNumber = "SELECT * FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_compID='$sn_compID' and 
	// 					sn_branchID='$sn_branchID' and sn_maID='$sn_maID' and sn_returnremark='$sn_returnremark' and 
	// 					(sn_seriesStart LIKE '%".$idSNSearch."%' or sn_seriesEnd LIKE '%".$idSNSearch."%') order by sn_seriesStart desc";
	// 	$r_seriesNumber = mysqli_query($conaccountform,$q_seriesNumber) or die(mysql_error());
	// 	$d_seriesNumber	= mysqli_num_rows($r_seriesNumber);
	// 	if($d_seriesNumber > 0 ){
	// 		while($d_seriesNumber = mysqli_fetch_assoc($r_seriesNumber)) {

	// 			$sn_id 				= $d_seriesNumber['sn_id'];
	// 			$sn_serial 			= $d_seriesNumber['sn_serial'];
	// 			$sn_periodDate 		= date('Y-M-d', strtotime($d_seriesNumber['sn_periodDate']));
	// 			$sn_seriesPrefix 	= $d_seriesNumber['sn_seriesPrefix'];
	// 			$sn_seriesStart 	= $d_seriesNumber['sn_seriesStart'];
	// 			$sn_seriesEnd 		= $d_seriesNumber['sn_seriesEnd'];
	// 			$sn_compID 			= $d_seriesNumber['sn_compID'];
	// 			$sn_branchID 		= $d_seriesNumber['sn_branchID'];
	// 			$sn_maID 			= $d_seriesNumber['sn_maID'];
	// 			$sn_returnremark 			= $d_seriesNumber['sn_returnremark'];
	// 			$sn_notation 		= $d_seriesNumber['sn_notation'];
	// 			$snbx_id 			= $d_seriesNumber['sn_mcID'];
	// 			$sn_createdBy 		= $d_seriesNumber['sn_createdBy'];
	// 			$snbx_auditedBy 		= $d_seriesNumber['snbx_auditedBy'];
	// 			$snbx_createdAt 		= date('Y-M-d h:iA', strtotime($d_seriesNumber['snbx_createdAt']));

	// 			$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$sn_createdBy'";
	// 			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
	// 			$d_employee = mysqli_num_rows($r_employee);
	// 			if($d_employee > 0 ){
	// 				while($d_employee = mysqli_fetch_assoc($r_employee)) {

	// 					$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
	// 					$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
	// 					if (@getimagesize($src)) {
	// 						$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
	// 					}else{
	// 						$imagesource = "../../motormate_hrms/dist/img/temp.png";
	// 					}

	// 				}
	// 			}else{
	// 				$EmpName 		= "Error";
	// 				$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
	// 			}

	// 			$q_empAudit = "SELECT * FROM masterfile_employee WHERE EmpID='$snbx_auditedBy'";
	// 			$r_empAudit = mysqli_query($conhris,$q_empAudit) or die(mysql_error());
	// 			$d_empAudit = mysqli_num_rows($r_empAudit);
	// 			if($d_empAudit > 0 ){
	// 				while($d_empAudit = mysqli_fetch_assoc($r_empAudit)) {

	// 					$empAuditName 	= $d_empAudit['FName'].' '.$d_empAudit['LName'];

	// 				}
	// 			}else{
	// 				$empAuditName 		= "None";
	// 				// $imagesource 	= "../../motormate_hrms/dist/img/temp.png";
	// 			}

	// 			$q_rcount = "SELECT COUNT(*) FROM seriesnumber WHERE sn_mcID='$sn_id'"; 
	// 			$r_rcount = mysqli_query($conaccountform,$q_rcount) or die(mysql_error());
	// 			$d_rcount = mysqli_fetch_row($r_rcount);

	//             if($sn_returnremark === "no"){
	//             	$bgcolor 	= "danger";
	//             	$ctName 	= "Not Yet Return";
	//             }else if($sn_returnremark === "yes"){
	//             	$bgcolor 	= "success";

	//             	$q_cartoon 	= "SELECT * FROM seriesbox WHERE snbx_id='$snbx_id'";
	// 				$r_cartoon 	= mysqli_query($conaccountform,$q_cartoon) or die(mysql_error());
	// 				$d_cartoon 	= mysqli_num_rows($r_cartoon);
	// 				if($d_cartoon > 0 ){
	// 					while($d_cartoon = mysqli_fetch_assoc($r_cartoon)) {
	// 						$ctName = $d_cartoon['snbx_particular'].' ('.$d_cartoon['snbx_year'].')';
	// 					}
	// 				}else{
	// 					$ctName 	= "Unknown";
	// 				}
	//             }

	//             if($sn_seriesPrefix === ""){
	//             	$sn_seriesPrefix = "";
	//             }else{
	//             	$sn_seriesPrefix = ' ('.$sn_seriesPrefix.')';
	//             }
	// 			echo '
				
	// 				<li class="list-group-item list-group-item-'.$bgcolor.'">
    //                     <div class="d-flex align-items-center">
    //                         <div class="chat-user-img flex-shrink-0 me-2">
    //                             <div class="avatar-xs">
	// 					            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
	// 					                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
	// 					            </div>
    //                             </div>
    //                         </div>
    //                         <div class="flex-grow-1 overflow-hidden" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ctName.' • AuditedBy : '.$empAuditName.'">
    //                             <a href="#'.$sn_id.'" id="idSerialNumber*+*+*'.$sn_id.'" class="p-0" > 
    //                             	<p class="fw-medium text-truncate mb-0">'.
    //                             		$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.'
    //                             	</p>
    //                             </a>
    //                             <div class="text-secondary fs-xs text-truncate"><i class="ri-archive-line align-bottom text-info"></i> '.
    //                             	strtoupper($sn_periodDate).' • '.$sn_maName.'
    //                             </div>
    //                         </div>';

    //                         if($sn_returnremark === "no"){

	// 			            	echo '

	// 	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Cartoon">
	// 		                            <a href="#" class="d-block text-body p-1 px-2" 
	// 		                            	id="edit*+*+*'.
	// 			                            $sn_id.'">
	// 		                            	<i class="ri-archive-line text-info align-bottom me-1"></i>
	// 		                            </a>
	// 		                        </div>

	// 	                    	';

	// 			            }else if($sn_returnremark === "yes"){
				            	
	// 			            	echo '

	//                         		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Missing">
	// 		                            <a href="#" class="d-block text-body p-1 px-2" 
	// 		                            	id="edit*+*+*'.
	// 		                            	$sn_id.'">
	// 		                            	<i class="ri-zoom-out-line text-info align-bottom me-1"></i>
	// 		                            </a>
	// 		                        </div>
	// 		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancellation">
	// 		                            <a href="#" class="d-block text-body p-1 px-2" 
	// 		                            	id="remove*+*+*'.
	// 		                            	$sn_id.'">
	// 		                            	<i class="ri-delete-bin-3-line text-danger align-bottom me-1"></i>
	// 		                            </a>
	// 		                        </div>

	//                         	';

	// 			            }

    //                     echo'</div>
    //                 </li>

	// 			';
				
	// 		}

	// 	}else{
			
	// 		echo '

	// 			<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
    //                 <div>
    //                     <div class="card rounded-0 border-bottom border-top border-dashed">
    //                         <div class="card rounded-0 border-0 shadow-none mb-0">
    //                             <div class="card-body">
    //                                 <div class="text-center py-5">
    //                                     <i class="ph-magnifying-glass fs-1 text-primary"></i>
    //                                     <h5 class="mt-2">" Uh oh, No Search Found "</h5>
    //                                     <p class="text-muted mb-0">We did not find any Series Number '.$idSNSearch.' Boxes Details.</p>
    //                                 </div>
    //                             </div>
    //                         </div>
    //                     </div>
    //                 </div>
    //             </div>

	// 		';

	// 	}

	// }


















	


	if($master_key === 'idNewSeriesBoxesModalConfirmationRemoveEvent'){

		$sn_id 		= $_POST["sn_id"];
		$q_remove 	= "DELETE FROM seriesbox WHERE sn_id='$sn_id'";
		$r_remove 	= mysqli_query($conaccountform,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>