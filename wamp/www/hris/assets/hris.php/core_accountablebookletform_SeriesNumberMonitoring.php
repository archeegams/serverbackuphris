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

	if($master_key === 'sn_branchID'){

		$comp_id 	= $_POST["comp_id"];
		echo '<option selected id="0">Select Your Branch</option>';
		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' order by branch_name asc";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch 	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)) {
				
				$branch_id 	= $d_branch['branch_id'];
				$branch 	= strtoupper($d_branch['branch_name']);

				echo '<option id="'.$branch_id.'">'.$branch.'</option>';

	    	}

		}

	}


	if($master_key === 'idSeriesNumberCount'){

		$sn_seriesPrefix 	= $_POST['sn_seriesPrefix'];
		$sn_compID 			= $_POST['sn_compID'];
		$sn_branchID 		= $_POST['sn_branchID'];
		$sn_maID 			= $_POST['sn_maID'];
		$sn_returnremark 	= $_POST['sn_returnremark'];
		$idSNSearch 		= $_POST['idSNSearch'];

		if($sn_returnremark === "all"){

			$q_seriesNumber = "SELECT COUNT(*) FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_compID='$sn_compID' and 
							sn_branchID='$sn_branchID' and sn_maID='$sn_maID' and (sn_seriesStart LIKE '%".$idSNSearch."%' or 
							sn_seriesEnd LIKE '%".$idSNSearch."%') order by sn_seriesStart desc limit 0, 20";

		}else{

			$q_seriesNumber = "SELECT COUNT(*) FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_compID='$sn_compID' and 
							sn_branchID='$sn_branchID' and sn_maID='$sn_maID' and sn_returnremark='$sn_returnremark' and 
							(sn_seriesStart LIKE '%".$idSNSearch."%' or sn_seriesEnd LIKE '%".$idSNSearch."%') order by sn_seriesStart desc limit 0, 20";

		}

		$r_seriesNumber = mysqli_query($conaccountform,$q_seriesNumber) or die(mysql_error());
		$d_seriesNumber = mysqli_fetch_row($r_seriesNumber);

		echo $d_seriesNumber[0];

	}

	if($master_key === 'idSeriesNumberCountZero'){

		$idSeriesNumberCount 	= $_POST['idSeriesNumberCount'];
		$idSNSearch 			= $_POST['idSNSearch'];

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
                                    	<p class="text-muted mb-0">We did not find any Series Number '.$idSNSearch.' Monitoring.</p>
		                            </div>
		                        </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

		';

	}

	if($master_key === 'idSeriesNumberList'){

		$sn_seriesPrefix 		= $_POST['sn_seriesPrefix'];
		$sn_compID 				= $_POST['sn_compID'];
		$sn_branchID 			= $_POST['sn_branchID'];
		$sn_maID 				= $_POST['sn_maID'];
		$sn_returnremark 		= $_POST['sn_returnremark'];
		$idSNSearch 			= $_POST['idSNSearch'];
		$idSeriesNumberCount 	= $_POST['idSeriesNumberCount'];
		$sn_maName 				= $_POST['sn_maName'];
		

		if($sn_returnremark === "all"){

			$q_snrmcount 	= "SELECT COUNT(*) FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_compID='$sn_compID' and 
							sn_branchID='$sn_branchID' and sn_maID='$sn_maID' and (sn_seriesStart LIKE '%".$idSNSearch."%' or 
							sn_seriesEnd LIKE '%".$idSNSearch."%') order by sn_seriesStart desc limit 0, 20";

		}else{

			$q_snrmcount 	= "SELECT COUNT(*) FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_compID='$sn_compID' and 
							sn_branchID='$sn_branchID' and sn_maID='$sn_maID' and sn_returnremark='$sn_returnremark' and 
							(sn_seriesStart LIKE '%".$idSNSearch."%' or sn_seriesEnd LIKE '%".$idSNSearch."%') order by sn_seriesStart desc limit 0, 20";

		}

		$r_snrmcount 	= mysqli_query($conaccountform,$q_snrmcount) or die(mysql_error());
		$d_snrmcount 	= mysqli_fetch_row($r_snrmcount);
		$totalsnrmcount = $d_snrmcount[0];

		if($totalsnrmcount == 0){
			$height = "230";
		}else if($totalsnrmcount <= 10){
			$height = $totalsnrmcount * 58.1;
		}else{
			$height = "585";
		}

		echo '

			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">

		';

			if($sn_returnremark === "all"){

				$q_seriesNumber = "SELECT * FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_compID='$sn_compID' and 
								sn_branchID='$sn_branchID' and sn_maID='$sn_maID' and (sn_seriesStart LIKE '%".$idSNSearch."%' or 
								sn_seriesEnd LIKE '%".$idSNSearch."%') order by sn_seriesStart desc limit 0, 20";

			}else{

				$q_seriesNumber = "SELECT * FROM seriesnumber WHERE sn_seriesPrefix='$sn_seriesPrefix' and sn_compID='$sn_compID' and 
								sn_branchID='$sn_branchID' and sn_maID='$sn_maID' and sn_returnremark='$sn_returnremark' and 
								(sn_seriesStart LIKE '%".$idSNSearch."%' or sn_seriesEnd LIKE '%".$idSNSearch."%') order by sn_seriesStart desc limit 0, 20";

			}

			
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
					// $sn_mcID 			= $d_seriesNumber['sn_mcID'];
					$sn_createdBy 		= $d_seriesNumber['sn_createdBy'];
					// $snbx_auditedBy 		= $d_seriesNumber['snbx_auditedBy'];
					$empAuditName 		= "None";
					// $sn_auditedAt 		= date('Y-M-d h:iA', strtotime($d_seriesNumber['sn_auditedAt']));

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

					

					$q_rcount = "SELECT COUNT(*) FROM seriesreturn WHERE snrt_snID='$sn_id'"; 
					$r_rcount = mysqli_query($conaccountform,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

					$q_cntMissCancel = "SELECT COUNT(*) FROM seriesremark WHERE snrm_snID='$sn_id'"; 
					$r_cntMissCancel = mysqli_query($conaccountform,$q_cntMissCancel) or die(mysql_error());
					$d_cntMissCancel = mysqli_fetch_row($r_cntMissCancel);

		            if($sn_returnremark === "no"){

		            	$bgcolor 	= "danger";
		            	$boxesName 	= "Not Yet Return";

		            }else if($sn_returnremark === "yes"){

		            	$bgcolor 	= "success";

		            	$q_mboxes 	= "SELECT * FROM seriesbox as snbx, seriesreturn as snrt WHERE snbx.snbx_id=snrt.snrt_snbxID and snrt_snID='$sn_id'";
						$r_mboxes 	= mysqli_query($conaccountform,$q_mboxes) or die(mysql_error());
						$d_mboxes 	= mysqli_num_rows($r_mboxes);
						if($d_mboxes > 0 ){
							while($d_mboxes = mysqli_fetch_assoc($r_mboxes)) {
								$boxesName 		= $d_mboxes['snbx_particular'].' ('.$d_mboxes['snbx_year'].')';
								$snbx_auditedBy = $d_mboxes['snbx_auditedBy'];
							}
						}else{
							$boxesName 		= "Unknown";
							$snbx_auditedBy = 0;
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
	                            </div>';

	                            // if($sn_returnremark === "no"){

					            // 	echo '<div class="flex-grow-1 overflow-hidden">';

					            // }else if($sn_returnremark === "yes"){
					            // 	echo '<div class="flex-grow-1 overflow-hidden" data-bs-toggle="tooltip" data-bs-placement="top" title="Box : '.$boxesName.' • AuditedBy : '.$empAuditName.'">';
					            // }

	                            echo '<div class="flex-grow-1 overflow-hidden">';

	                            echo '<a href="#'.$sn_id.'" id="idEmployee*+*+*'.$sn_id.'" class="p-0" > 
	                                	<p class="fw-medium text-truncate mb-0">'.
	                                		$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.' • '.strtoupper($branch_name).'
	                                	</p>
	                                </a>
	                                <div class="text-secondary fs-xs text-truncate"><i class="ri-archive-line align-bottom text-info"></i> '.
	                                	strtoupper($sn_periodDate).' • '.$sn_maName.'
	                                </div>
	                            </div>';

	                            if($sn_returnremark === "no"){

	                            	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top">
				                            <i class="ri-archive-line text-danger align-bottom me-1"></i> Not Yet Return
				                        </div>

			                    	';

					            	// echo '

			                    	// 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Box">
				                    //         <a href="#" class="d-block text-body p-1 px-2" 
				                    //         	id="edit*+*+*'.
					                //             $sn_id.'">
				                    //         	<i class="ri-archive-line text-info align-bottom me-1"></i>
				                    //         </a>
				                    //     </div>

			                    	// ';

					            }else if($sn_returnremark === "yes"){
					            		
					            	echo '

					            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Box : '.$boxesName.' • AuditedBy : '.$empAuditName.'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="boxesDetails*+*+*'.
					                            $sn_id.'">
				                            	<i class="ri-archive-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        	if($d_cntMissCancel[0] != 0){

		                        		echo '

				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Details Missing/Cancelled">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="missingcanceldetails*+*+*'.
				                            	$sn_id.'*+*+*'.
	                                			$sn_seriesStart.' - '.$sn_seriesEnd.''.$sn_seriesPrefix.'">
				                            	<i class="ri-contacts-book-upload-line text-primary align-bottom me-1"></i>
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
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                	<div class="text-center py-5">
				                            <div class="spinner-border text-success" role="status">
				                                <span class="visually-hidden">Loading...</span>
				                            </div>
				                            <div class="mt-4">
				                                <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        	<p class="text-muted mb-0">We did not find any Series Number <b class="text-dark">'.$idSNSearch.'</b> Monitoring.</p>
				                            </div>
				                        </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

				';

			}

		echo '
        		</ul>
        	</div>
        ';

	}


	if($master_key === 'listofseriesremark'){

		$counter 		= 0;
		$snrm_snID 		= $_POST['snrm_snID'];

		$q_snrmcount 	= "SELECT COUNT(*) FROM seriesremark WHERE snrm_snID='$snrm_snID'"; 
		$r_snrmcount 	= mysqli_query($conaccountform,$q_snrmcount) or die(mysql_error());
		$d_snrmcount 	= mysqli_fetch_row($r_snrmcount);
		$totalsnrmcount = $d_snrmcount[0];

		if($totalsnrmcount == 0){
			$height = "230";
		}else if($totalsnrmcount <= 8){
			$height = $totalsnrmcount * 58;
		}else{
			$height = "464";
		}

		echo '

			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">

		';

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
					$snrm_createdAt = date('Y-M-d', strtotime($d_seriesRemark['snrm_createdAt']));
					// snrm_createdAt = date('Y-M-d h:i A', strtotime($d_seriesRemark['snrm_createdAt']));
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
						$bgcolor = "danger";
					}else{
						$bgcolor = "primary";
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
	                            	<a href="#'.$snrm_id.'" id="mcid*+*+*'.$snrm_id.'" class="p-0" > 
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($snrm_remark).' #</span>'.$snrm_number.'</p>
	                                </a>
	                                <div class="text-secondary fs-xs text-truncate">Notation : '.
	                                	$snrm_notation.'
	                                </div>
	                            </div>
	                            <div data-bs-toggle="tooltip" data-bs-placement="top">
				                    <i class="ri-archive-line text-danger align-bottom me-1"></i> '.strtoupper($snrm_createdAt).'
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
				                            <div class="spinner-border text-success" role="status">
				                                <span class="visually-hidden">Loading...</span>
				                            </div>
				                            <div class="mt-4">
				                                <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        	<p class="text-muted mb-0">We did not find any Cancellation and Missing Number</p>
				                            </div>
				                        </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

				';


			}

		echo '
        		</ul>
        	</div>
        ';

	}






	include("conn_close.php");
	
 ?>