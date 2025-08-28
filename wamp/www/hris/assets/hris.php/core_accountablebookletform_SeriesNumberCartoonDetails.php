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
	$mc_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mc_modifiedAt	= date('Y/m/d H:i:s');
	$sn_compID 		= $_SESSION['idDetailsCTCompID'];
	$sn_mcID 		= $_SESSION['idDetailsCartoonID'];

	if($master_key === 'sn_branchID'){

		echo '<option selected id="0">Select Your Branch</option>';
		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$sn_compID' order by branch_name asc";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch 	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)) {
				
				$branch_id 	= $d_branch['branch_id'];
				$branch 	= $d_branch['branch_name'];

				echo '<option id="'.$branch_id.'">'.$branch.'</option>';

	    	}

		}

	}

	if($master_key === 'idSerialNumberHeader'){

		$q_cartoon 	= "SELECT * FROM masterfile_cartoon WHERE mc_id='$sn_mcID'";
		$r_cartoon 	= mysqli_query($conaccountform,$q_cartoon) or die(mysql_error());
		$d_cartoon 	= mysqli_num_rows($r_cartoon);
		if($d_cartoon > 0 ){
			while($d_cartoon = mysqli_fetch_assoc($r_cartoon)) {
				$ctName 		= '<span class="counter-value">'.$d_cartoon['mc_particular'].'</span>';
				$mc_year 		= $d_cartoon['mc_year'];
				$mc_createdBy 	= $d_cartoon['mc_createdBy'];
				$q_empAudit = "SELECT * FROM masterfile_employee WHERE EmpID='$mc_createdBy'";
				$r_empAudit = mysqli_query($conhris,$q_empAudit) or die(mysql_error());
				$d_empAudit = mysqli_num_rows($r_empAudit);
				if($d_empAudit > 0 ){
					while($d_empAudit = mysqli_fetch_assoc($r_empAudit)) {

						$empAuditName 	= $d_empAudit['FName'].' '.$d_empAudit['LName'];

					}
				}else{
					$empAuditName 		= "None";
				}
				$ctName = $ctName.' <span class="text-muted fw-normal fs-sm"><span class="text-success fw-medium"><i class="bi bi-arrow-up"></i> '.$mc_year.'</span> AuditedBy : '.$empAuditName.'</span>';
			}
		}else{
			$ctName 	= '<span class="counter-value">UNKNOWN</span>';
		}

		echo $ctName;

	}

	if($master_key === 'idSeriesNumberList'){
		
		$idSNSearch 	= $_POST['idSNSearch'];
		$q_seriesNumber = "SELECT * FROM seriesnumber WHERE sn_mcID='$sn_mcID' and sn_compID='$sn_compID' and sn_remark='yes' and 
						(sn_seriesStart LIKE '%".$idSNSearch."%' or sn_seriesEnd LIKE '%".$idSNSearch."%') order by sn_auditedAt desc limit 0,50";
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
				$sn_remark 			= $d_seriesNumber['sn_remark'];
				$sn_notation 		= $d_seriesNumber['sn_notation'];
				$sn_mcID 			= $d_seriesNumber['sn_mcID'];
				$sn_createdBy 		= $d_seriesNumber['sn_createdBy'];
				$sn_auditedBy 		= $d_seriesNumber['sn_auditedBy'];
				$sn_auditedAt 		= date('Y-M-d h:iA', strtotime($d_seriesNumber['sn_auditedAt']));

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

				$q_empAudit = "SELECT * FROM masterfile_employee WHERE EmpID='$sn_auditedBy'";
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

				$q_rcount = "SELECT COUNT(*) FROM seriesnumber WHERE sn_mcID='$sn_id'"; 
				$r_rcount = mysqli_query($conaccountform,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

				$q_cntMissCancel = "SELECT COUNT(*) FROM seriesremark WHERE sr_snID='$sn_id'"; 
				$r_cntMissCancel = mysqli_query($conaccountform,$q_cntMissCancel) or die(mysql_error());
				$d_cntMissCancel = mysqli_fetch_row($r_cntMissCancel);

	            if($sn_remark === "no"){
	            	$bgcolor 	= "danger";
	            	$ctName 	= "Not Yet Return";
	            }else if($sn_remark === "yes"){
	            	$bgcolor 	= "success";

	            	$q_cartoon 	= "SELECT * FROM masterfile_cartoon WHERE mc_id='$sn_mcID'";
					$r_cartoon 	= mysqli_query($conaccountform,$q_cartoon) or die(mysql_error());
					$d_cartoon 	= mysqli_num_rows($r_cartoon);
					if($d_cartoon > 0 ){
						while($d_cartoon = mysqli_fetch_assoc($r_cartoon)) {
							$ctName = $d_cartoon['mc_particular'].' ('.$d_cartoon['mc_year'].')';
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
                                		$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.'
                                	</p>
                                </a>
                                <div class="text-secondary fs-xs text-truncate"><i class="ri-archive-line align-bottom text-info"></i> '.
                                	strtoupper($sn_periodDate).' • '.$ma_particular.'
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
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Series Number '.$idSNSearch.' Cartoon Details.</p>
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
						sn_maID='$sn_maID' and sn_remark='no' and (sn_seriesStart LIKE '%".$idModalSNSearch."%' or 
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
				$sn_remark 			= $d_seriesNumber['sn_remark'];
				$sn_notation 		= $d_seriesNumber['sn_notation'];
				$sn_mcID 			= $d_seriesNumber['sn_mcID'];
				$sn_createdBy 		= $d_seriesNumber['sn_createdBy'];
				$sn_auditedBy 		= $d_seriesNumber['sn_auditedBy'];
				$sn_auditedAt 		= date('Y-M-d h:iA', strtotime($d_seriesNumber['sn_auditedAt']));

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

				$q_empAudit = "SELECT * FROM masterfile_employee WHERE EmpID='$sn_auditedBy'";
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

				$q_rcount = "SELECT COUNT(*) FROM seriesnumber WHERE sn_mcID='$sn_id'"; 
				$r_rcount = mysqli_query($conaccountform,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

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
                            <div class="flex-grow-1 overflow-hidden" data-bs-toggle="tooltip" data-bs-placement="top" title="Select to Return">
                                <a href="#'.$sn_id.'" id="idSerialNumber*+*+*'.$sn_id.'" class="p-0" > 
                                	<p class="fw-medium text-truncate mb-0">'.
                                		$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.'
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
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any '.$idModalSNSearch.' in Series Number.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}


	if($master_key === 'listofmissingandcancel'){

		$counter 		= 0;
		$sr_snID 		= $_POST['sr_snID'];
		$q_misscancel 	= "SELECT * FROM seriesremark WHERE sr_snID='$sr_snID' order by sr_snNumber asc";
		$r_misscancel 	= mysqli_query($conaccountform,$q_misscancel) or die(mysql_error());
		$d_misscancel 	= mysqli_num_rows($r_misscancel);
		if($d_misscancel > 0 ){
			while($d_misscancel = mysqli_fetch_assoc($r_misscancel)) {
				
				$sr_remark 		= $d_misscancel['sr_remark'];
				$sr_snNumber 	= $d_misscancel['sr_snNumber'];
				$sr_notation 	= $d_misscancel['sr_notation'];
				$counter 		= $counter + 1;
				$totalcounter	= $counter / 2;

				if($sr_remark === "cancelled"){
					$textprimary = "text-danger";
				}else{
					$textprimary = "text-primary";
				}

				if(is_int($totalcounter)){

					echo '

						<li class="bg-light-subtle p-2 rounded">
	                        <i class="ri-checkbox-blank-circle-fill '.$textprimary.' align-bottom me-1"></i> '.$sr_snNumber.' <span class="float-end">15,364</span>
	                    </li>

					';

				}else{

					echo '

						<li class="p-2 rounded" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$sr_notation.'">
	                        <i class="ri-checkbox-blank-circle-fill '.$textprimary.' align-bottom me-1"></i> '.$sr_snNumber.' <span class="float-end"><a href="#"  data-bs-toggle="tooltip" data-bs-placement="top" title="'.$sr_notation.'">12,387</a></span>
	                    </li>

					';

				}
				// echo '<option id="'.$branch_id.'">'.$branch.'</option>';

	    	}

		}

	}






















































	// if($master_key === 'idSeriesNumberCount'){

	// 	$sn_seriesPrefix 	= $_POST['sn_seriesPrefix'];
	// 	$sn_branchID 		= $_POST['sn_branchID'];
	// 	$sn_maID 			= $_POST['sn_maID'];
	// 	$sn_remark 			= 'yes';
	// 	$idSNSearch 		= $_POST['idSNSearch'];

	// 	$q_seriesNumber = "SELECT COUNT(*) FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_compID='$sn_compID' and 
	// 					sn_branchID='$sn_branchID' and sn_maID='$sn_maID' and sn_remark='$sn_remark' and 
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
    //                                 <p class="text-muted mb-0">We did not find any Series Number '.$idSNSearch.' Cartoon Details.</p>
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
	// 	$sn_remark 				= 'yes';
	// 	$idSNSearch 			= $_POST['idSNSearch'];
	// 	$idSeriesNumberCount 	= $_POST['idSeriesNumberCount'];
	// 	$sn_maName 				= $_POST['sn_maName'];
		
		
	// 	$q_seriesNumber = "SELECT * FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_compID='$sn_compID' and 
	// 					sn_branchID='$sn_branchID' and sn_maID='$sn_maID' and sn_remark='$sn_remark' and 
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
	// 			$sn_remark 			= $d_seriesNumber['sn_remark'];
	// 			$sn_notation 		= $d_seriesNumber['sn_notation'];
	// 			$sn_mcID 			= $d_seriesNumber['sn_mcID'];
	// 			$sn_createdBy 		= $d_seriesNumber['sn_createdBy'];
	// 			$sn_auditedBy 		= $d_seriesNumber['sn_auditedBy'];
	// 			$sn_auditedAt 		= date('Y-M-d h:iA', strtotime($d_seriesNumber['sn_auditedAt']));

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

	// 			$q_empAudit = "SELECT * FROM masterfile_employee WHERE EmpID='$sn_auditedBy'";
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

	//             if($sn_remark === "no"){
	//             	$bgcolor 	= "danger";
	//             	$ctName 	= "Not Yet Return";
	//             }else if($sn_remark === "yes"){
	//             	$bgcolor 	= "success";

	//             	$q_cartoon 	= "SELECT * FROM masterfile_cartoon WHERE mc_id='$sn_mcID'";
	// 				$r_cartoon 	= mysqli_query($conaccountform,$q_cartoon) or die(mysql_error());
	// 				$d_cartoon 	= mysqli_num_rows($r_cartoon);
	// 				if($d_cartoon > 0 ){
	// 					while($d_cartoon = mysqli_fetch_assoc($r_cartoon)) {
	// 						$ctName = $d_cartoon['mc_particular'].' ('.$d_cartoon['mc_year'].')';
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

    //                         if($sn_remark === "no"){

	// 			            	echo '

	// 	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Cartoon">
	// 		                            <a href="#" class="d-block text-body p-1 px-2" 
	// 		                            	id="edit*+*+*'.
	// 			                            $sn_id.'">
	// 		                            	<i class="ri-archive-line text-info align-bottom me-1"></i>
	// 		                            </a>
	// 		                        </div>

	// 	                    	';

	// 			            }else if($sn_remark === "yes"){
				            	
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
    //                                     <p class="text-muted mb-0">We did not find any Series Number '.$idSNSearch.' Cartoon Details.</p>
    //                                 </div>
    //                             </div>
    //                         </div>
    //                     </div>
    //                 </div>
    //             </div>

	// 		';

	// 	}

	// }


















	if($master_key === 'idNewBookletCartoonModalConfirmationEvent'){

		$sn_id 				= $_POST["sn_id"];
		$mc_year 			= strtoupper($_POST["mc_year"]);
		$mc_particular 		= $_POST["mc_particular"];
		$mc_status 			= $_POST["mc_status"];
		$mc_particularTemp 	= strtoupper($_POST["mc_particular"]);
		$mc_serial 			= 'mc'.substr(uniqid(), 5, 8);

		if($sn_id == 0){

			$q_accountableFormCount = "SELECT COUNT(*) FROM masterfile_cartoon WHERE Ucase(mc_particular)='$mc_particularTemp'"; 
			$r_seriesNumberCount = mysqli_query($conaccountform,$q_accountableFormCount) or die(mysql_error());
			$d_seriesNumberCount = mysqli_fetch_row($r_seriesNumberCount);

			if($d_seriesNumberCount[0] == 0){

				$q_accountableForm 	= "INSERT INTO masterfile_cartoon VALUES(null,'$mc_serial','$mc_year','$mc_particular',
									'$mc_status','$mc_createdBy','$mc_createdAt','$mc_modifiedBy','$mc_modifiedAt')";
				$r_seriesNumber 	= mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_accountableForm  = "UPDATE masterfile_cartoon SET mc_particular='$mc_particular', mc_year='$mc_year', 
								mc_status='$mc_status', mc_modifiedBy='$mc_modifiedBy', mc_modifiedAt='$mc_modifiedAt' WHERE sn_id='$sn_id'";
			$r_seriesNumber 	= mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewBookletCartoonModalConfirmationRemoveEvent'){

		$sn_id 		= $_POST["sn_id"];
		$q_remove 	= "DELETE FROM masterfile_cartoon WHERE sn_id='$sn_id'";
		$r_remove 	= mysqli_query($conaccountform,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>