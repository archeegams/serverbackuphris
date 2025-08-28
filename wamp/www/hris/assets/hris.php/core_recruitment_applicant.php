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
	$config_category = $_SESSION['config_category'];

	if($master_key === 'getApplicant'){

		$applicantCount 	= 0;
		$idSearchApplicant 	= htmlspecialchars($_POST["idSearchApplicant"], ENT_QUOTES);

		$q_applicant 	= "SELECT * FROM applicant as appt, company as com WHERE 
						appt.app_appliedCompID=com.comp_id and (appt.app_fname LIKE 
						'%".$idSearchApplicant."%' or appt.app_lname LIKE 
						'%".$idSearchApplicant."%' or appt.app_minitial LIKE 
						'%".$idSearchApplicant."%') order by appt.app_appliedDate desc limit 0,10";

		// if($config_area === "mgc"){

		// 	$q_applicant = "SELECT * FROM applicant as appt, company as com WHERE 
		// 				appt.app_appliedCompID=com.comp_id and (appt.app_fname LIKE 
		// 				'%".$idSearchApplicant."%' or appt.app_lname LIKE 
		// 				'%".$idSearchApplicant."%' or appt.app_minitial LIKE 
		// 				'%".$idSearchApplicant."%') order by appt.app_appliedDate desc limit 0,10";
		
		// }else if($config_area === "affiliates"){

		// 	$q_count = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
		// 	$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
		// 	$d_count = mysqli_fetch_row($r_count);

		// 	if($d_count[0] == 1){

		// 		$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
		// 		$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
		// 		$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
		// 		if($d_selectedbranch > 0 ){
		// 			while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
		// 				$get_branchid = $d_selectedbranch['conreq_compID'];
		// 			}
		// 		}
		// 		$selected_id = $get_branchid;
				
		// 	}else{
		// 		$get_branchid 	= '';
		// 		$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
		// 		$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
		// 		$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
		// 		if($d_selectedbranch > 0 ){
		// 			while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
		// 				$get_branchid = $get_branchid.', '.$d_selectedbranch['conreq_compID'];
		// 			}
		// 		}
		// 		$get_branch 	= substr($get_branchid, 1);
		// 		$branchid_array = array_map('intval', explode(',', $get_branch));
		// 		$selected_id 	= implode("','", $branchid_array);
		// 	}

		// 	$q_applicant = "SELECT * FROM applicant as appt, company as com WHERE 
		// 				appt.app_appliedCompID=com.comp_id and com.comp_id in ('$selected_id') 
		// 				and (appt.app_fname LIKE '%".$idSearchApplicant."%' or appt.app_lname LIKE 
		// 				'%".$idSearchApplicant."%' or appt.app_minitial LIKE 
		// 				'%".$idSearchApplicant."%') order by appt.app_appliedDate desc limit 0,15";
	 	
		// }

		$r_applicant = mysqli_query($conhris,$q_applicant) or die(mysql_error());
		$d_applicant = mysqli_num_rows($r_applicant);
		if($d_applicant > 0 ){
			while($d_applicant = mysqli_fetch_assoc($r_applicant)) {

				$app_id 		= $d_applicant['app_id'];
				$app_fname 		= htmlspecialchars_decode($d_applicant['app_fname'], ENT_QUOTES);
				$app_lname 		= htmlspecialchars_decode($d_applicant['app_lname'], ENT_QUOTES);
				$app_minitial 	= htmlspecialchars_decode($d_applicant['app_minitial'], ENT_QUOTES);
				$appFullname 	= ucwords($app_fname).' '.ucwords($app_lname);
				$app_applyDate 	= date('Y-m-d', strtotime($d_applicant['app_appliedDate']));
				$applicantCount = $applicantCount + 1;
				$app_remark 	= $d_applicant['app_remark'];
				$app_appliedFor = $d_applicant['app_appliedFor'];
				$app_createdBy 	= $d_applicant['app_createdBy'];

				$q_appHireCount = "SELECT count(*) FROM masterfile_employee WHERE me_appID='$app_id'";
				$r_appHireCount = mysqli_query($conhris,$q_appHireCount) or die(mysql_error());
				$d_appHireCount = mysqli_fetch_row($r_appHireCount);

				$q_appTLCount 	= "SELECT count(*) FROM applicanttimeline WHERE apptl_appID='$app_id'";
				$r_appTLCount 	= mysqli_query($conhris,$q_appTLCount) or die(mysql_error());
				$d_appTLCount 	= mysqli_fetch_row($r_appTLCount);

				$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$app_id'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$me_apptlID = $d_employee['me_apptlID'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{

					$me_apptlID 	= 0;
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

				}

				// $q_appRemark = "SELECT * from applicantremark WHERE aremark_particular='$app_remark'";
				// $r_appRemark = mysqli_query($conhris,$q_appRemark) or die(mysql_error());
				// $d_appRemark = mysqli_num_rows($r_appRemark);
				// if($d_appRemark > 0 ){
				// 	while($d_appRemark = mysqli_fetch_assoc($r_appRemark)){
				// 		$aremark_remark = $d_appRemark['aremark_remark'];
				// 		$aremark_icon 	= $d_appRemark['aremark_icon'];
				// 	}
				// }else{
				// 	$aremark_remark = "danger";
				// 	$aremark_icon 	= "bx bx-pin";
				// }

				$q_mposition = "SELECT * from masterfile_position WHERE mpos_id='$app_appliedFor'";
				$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
				$d_mposition = mysqli_num_rows($r_mposition);
				if($d_mposition > 0 ){
					while($d_mposition = mysqli_fetch_assoc($r_mposition)){
						$mpos_particular 	= $d_mposition['mpos_particular'];
						$mpos_id 			= $d_mposition['mpos_id'];
					}
				}else{
					$mpos_particular 	= "Any Available Designation";
					$mpos_id 			= 0;
				}

				$q_employeeStatus 	= "SELECT * FROM masterfile_employee as me, employmentstatus as emps 
									WHERE me.me_appID='$app_id' and me.me_empsID=emps.emps_id";
				$r_employeeStatus 	= mysqli_query($conhris,$q_employeeStatus) or die(mysql_error());
				$d_employeeStatus 	= mysqli_num_rows($r_employeeStatus);
				if($d_employeeStatus > 0 ){
					while($d_employeeStatus = mysqli_fetch_assoc($r_employeeStatus)) {
						if($d_employeeStatus['emps_mesID'] == 1 || $d_employeeStatus['emps_mesID'] == 21){
							$aremark_remark = "info";
							$aremark_icon 	= "bx bx-user-check";
						}else{
							$aremark_remark = "danger";
							$aremark_icon 	= "bx bx-user-x";
						}
			    	}
				}else{
					$aremark_remark = "danger";
					$aremark_icon 	= "bx bx-user-x";
				}

				
				echo '

					<li class="list-group-item list-group-item-'.$aremark_remark.'">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$app_id.'" 
                                	id="idApplicant*+*+*'.
                                	$app_id.'*+*+*'.
                                	$appFullname.'*+*+*'.
                                	$app_applyDate.'*+*+*'.
                                	$mpos_particular.'*+*+*'.
                                	$app_remark.'*+*+*'.
                                	$imagesource.'*+*+*'.
                                	$d_appHireCount[0].'*+*+*'.
                                	$d_appTLCount[0].'*+*+*'.
                                	$mpos_id.'"
                                	class="p-0">
                                	<p class="fw-medium text-truncate mb-0">'.ucwords(strtolower($appFullname)).'</p>
                                </a>
                                <div class="text-muted fs-xs text-truncate"><i class="'.$aremark_icon.' text-'.$aremark_remark.' align-middle"></i> '.strtoupper(date('Y-M-d', strtotime($app_applyDate))).'
                                </div>
                            </div>';
                            
                            if($config_category === "superadministrator" || $app_createdBy === $hris_EmpID){

                            	echo '
		                            <div class="flex-shrink-0 ms-3">
		                                <div class="d-flex align-items-center gap-3">
			                                <div>
			                                    <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="edit*+*+*'.
				                                	$app_id.'*+*+*'.
				                                	$appFullname.'*+*+*'.
				                                	$app_applyDate.'*+*+*'.
				                                	$mpos_particular.'*+*+*'.
				                                	$app_remark.'*+*+*'.
				                                	$imagesource.'*+*+*'.
		                                			$d_appHireCount[0].'*+*+*'.
		                                			$d_appTLCount[0].'*+*+*'.
		                                			$mpos_id.'"
				                                	data-bs-toggle="offcanvas" 
				                                	data-bs-target="#idNewApplicantForm" 
				                                	aria-controls="idNewApplicantForm">
			                                        <i class="ri-pencil-line align-middle text-info"></i>
			                                    </button>
			                                </div>
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="remove*+*+*'.
				                                	$app_id.'*+*+*'.
				                                	$appFullname.'*+*+*'.
				                                	$app_applyDate.'*+*+*'.
				                                	$mpos_particular.'*+*+*'.
				                                	$app_remark.'*+*+*'.
				                                	$imagesource.'*+*+*'.
		                                			$d_appHireCount[0].'*+*+*'.
		                                			$d_appTLCount[0].'*+*+*'.
		                                			$mpos_id.'">
			                                        <i class="ri-delete-bin-line align-middle text-danger"></i>
			                                    </button>
			                                </div>
		                            	</div>
		                            </div>
	                            ';

							}else{

								echo '
		                            <div class="flex-shrink-0 ms-3">
		                                <div class="d-flex align-items-center">
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="remove*+*+*'.
				                                	$app_id.'*+*+*'.
				                                	$appFullname.'*+*+*'.
				                                	$app_applyDate.'*+*+*'.
				                                	$mpos_particular.'*+*+*'.
				                                	$app_remark.'*+*+*'.
				                                	$imagesource.'*+*+*'.
		                                			$d_appHireCount[0].'*+*+*'.
		                                			$d_appTLCount[0].'*+*+*'.
		                                			$mpos_id.'">
			                                        <i class="ri-delete-bin-line align-middle text-danger"></i>
			                                    </button>
			                                </div>
		                            	</div>
		                            </div>
	                            ';

							}

	                            
                        echo '
                        </div>
                    </li>

				';
				

			}
			

		}

		if($applicantCount == 0){

			echo '

		        <div class="acitivity-timeline acitivity-main" 
		        	data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                        	<div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">Sorry! No Applicant Found</h5>
                                        <p class="text-muted mb-0">We did not find any '.$idSearchApplicant.' Applicant for you.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'getApplicantInfo'){

		$idAppID 		= $_POST["idAppID"];
		$q_applicantInfo = "SELECT * from applicant WHERE app_id='$idAppID'";
		$r_applicantInfo = mysqli_query($conhris,$q_applicantInfo) or die(mysql_error());
		$d_applicantInfo = mysqli_num_rows($r_applicantInfo);
		if($d_applicantInfo > 0 ){
			while($d_applicantInfo = mysqli_fetch_assoc($r_applicantInfo)){

				$app_schlID 		= $d_applicantInfo['app_schlID'];
				$app_schdID 		= $d_applicantInfo['app_schdID'];
				$app_schYear 		= $d_applicantInfo['app_schYear'];
				$app_schName 		= htmlspecialchars_decode($d_applicantInfo['app_schName'], ENT_QUOTES);
				$app_mobile 		= $d_applicantInfo['app_mobile'];
				$app_about 			= htmlspecialchars_decode($d_applicantInfo['app_about'], ENT_QUOTES);

				$app_appliedCompID 	= $d_applicantInfo['app_appliedCompID'];
				$app_gender 		= $d_applicantInfo['app_gender'];
				$app_atypeID 		= $d_applicantInfo['app_atypeID'];

				$q_schLevel = "SELECT * from schoollevel WHERE schl_id='$app_schlID'";
				$r_schLevel = mysqli_query($conhris,$q_schLevel) or die(mysql_error());
				$d_schLevel = mysqli_num_rows($r_schLevel);
				if($d_schLevel > 0 ){
					while($d_schLevel = mysqli_fetch_assoc($r_schLevel)){
						$schl_particular = $d_schLevel['schl_particular'];
					}
				}else{
					$schl_particular = "Unknown";
				}

				$q_schDetails 	= "SELECT * from schooldetails WHERE schd_id='$app_schdID'";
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

				$q_appType 	= "SELECT * from applicanttype WHERE atype_id='$app_atypeID'";
				$r_appType 	= mysqli_query($conhris,$q_appType) or die(mysql_error());
				$d_appType 	= mysqli_num_rows($r_appType);
				if($d_appType > 0 ){
					while($d_appType = mysqli_fetch_assoc($r_appType)){
						$atype_particular = $d_appType['atype_particular'];
					}
				}else{
					$atype_particular = "Unknown";
				}

				$q_company 	= "SELECT * from company WHERE comp_id='$app_appliedCompID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$comp_name = $d_company['comp_name'];
					}
				}else{
					$comp_name = "Unknown";
				}

				echo ucwords($schl_particular).'*+*+*'.
					ucwords($schd_particular).'*+*+*'.
					$app_schYear.'*+*+*'.
					ucwords($app_schName).'*+*+*+63 '.
					$app_mobile.'*+*+*'.
					$app_about.'*+*+*'.
					$app_gender.'*+*+*'.
					$atype_particular.'*+*+*'.
					$comp_name;
			}
		}


	}


	if($master_key === 'getTimeline'){

		$idAppID 		= $_POST["idAppID"];
		$tmpPosition 	= $_POST["tmpPosition"];
		$counter 		= 0;
		$me_apptlID 	= 0;
		$designationcnt = 0;

		$q_aemployee 	= "SELECT * FROM masterfile_employee WHERE me_appID='$idAppID'";
		$r_aemployee 	= mysqli_query($conhris,$q_aemployee) or die(mysql_error());
		$d_aemployee 	= mysqli_num_rows($r_aemployee);
		if($d_aemployee > 0 ){
			while($d_aemployee = mysqli_fetch_assoc($r_aemployee)) {

				$me_apptlID = $d_aemployee['me_apptlID'];
				$HiredEmpID = $d_aemployee['EmpID'];

			}
		}else{

			$me_apptlID = 0;
			$HiredEmpID = 0;

		}

		$q_appTimeline 	= "SELECT * from applicanttimeline WHERE apptl_appID='$idAppID' order by apptl_createdAt desc";
		$r_appTimeline 	= mysqli_query($conhris,$q_appTimeline) or die(mysql_error());
		$d_appTimeline 	= mysqli_num_rows($r_appTimeline);
		if($d_appTimeline > 0 ){
			while($d_appTimeline = mysqli_fetch_assoc($r_appTimeline)){

				$apptl_id 			= $d_appTimeline['apptl_id'];
				$apptl_recommendBy 	= $d_appTimeline['apptl_recommendBy'];
				$apptl_status 		= $d_appTimeline['apptl_status'];
				$apptl_createdAt 	= date('Y-M-d h:i A', strtotime($d_appTimeline['apptl_createdAt']));
				$apptl_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_appTimeline['apptl_modifiedAt']));
				$apptl_interviewAt 	= date('M d, Y', strtotime($d_appTimeline['apptl_interviewAt']));
				$alterdate 			= date('d M, Y', strtotime($d_appTimeline['apptl_interviewAt']));
				$dateHired 			= date('Y-m-d', strtotime($d_appTimeline['apptl_interviewAt']));
				$apptl_particular 	= $d_appTimeline['apptl_particular'];
				$apptl_aremarkID 	= $d_appTimeline['apptl_aremarkID'];
				$apptl_createdBy 	= $d_appTimeline['apptl_createdBy'];

				$q_appRemark = "SELECT * from applicantremark WHERE aremark_id='$apptl_aremarkID'";
				$r_appRemark = mysqli_query($conhris,$q_appRemark) or die(mysql_error());
				$d_appRemark = mysqli_num_rows($r_appRemark);
				if($d_appRemark > 0 ){
					while($d_appRemark = mysqli_fetch_assoc($r_appRemark)){
						$aremark_remark 	= "success";
						$aremark_icon 		= "bx bx-message-alt-detail";
						$aremark_particular = $d_appRemark['aremark_particular'];

					}
				}else{

					$aremark_remark 	= "danger";
					$aremark_icon 		= "bx bx-pin";
					$aremark_particular = "Unknown";

				}

				$q_empstatus 	= "SELECT * FROM employmentstatus WHERE emps_periodDate='$dateHired' and emps_appID='$idAppID'";
				$r_empstatus 	= mysqli_query($conhris,$q_empstatus) or die(mysql_error());
				$d_empstatus 	= mysqli_num_rows($r_empstatus);
				if($d_empstatus > 0 ){
					while($d_empstatus = mysqli_fetch_assoc($r_empstatus)) {
						$emps_id 	= $d_empstatus['emps_id'];
					}
				}else{
					$emps_id 		= 0;
				}

				$q_empposition 	= "SELECT * FROM employmentdesignation WHERE empd_effectiveDate='$dateHired' and empd_appID='$idAppID'";
				$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
				$d_empposition 	= mysqli_num_rows($r_empposition);
				if($d_empposition > 0 ){
					while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
						$empd_id 		= $d_empposition['empd_id'];
						$empd_Title 	= ucwords(strtolower($d_empposition['empd_remark']));
						$designationcnt = $designationcnt + 1;
					}
				}else{
					$empd_Title 	= "Welcome to motormategroup of companies";
					$empd_id 		= 0;
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$apptl_recommendBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						if($d_employee['MName'] === ""){
							$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
						}else{
							$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
						}
						$employeeName 	= str_replace("-", " - ", $employeeName);
					    $employeeName 	= ucwords(strtolower($employeeName));
					    $employeeName 	= str_replace(" - ", "-", $employeeName);

						if($d_employee['CallSign'] === '*'){
							$CallSign 	= '';
						}else{
							$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
						}

						$src = "../../../motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../../motormate_hrms/dist/img/temp.png";
						}

					}
				}

				$q_appPosition 	= "SELECT * FROM applicant as app, masterfile_position as mpos 
								WHERE app.app_id='$idAppID' and app.app_appliedFor=mpos.mpos_id";
				$r_appPosition 	= mysqli_query($conhris,$q_appPosition) or die(mysql_error());
				$d_appPosition 	= mysqli_num_rows($r_appPosition);
				if($d_appPosition > 0 ){
					while($d_appPosition = mysqli_fetch_assoc($r_appPosition)) {

						$mpos_id 			= $d_appPosition['mpos_id'];
						$mpos_particular 	= ucwords(strtolower($d_appPosition['mpos_particular']));

					}
				}else{

					$mpos_id 			= 0;
					$mpos_particular 	= "";

				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="chat-user-img flex-shrink-0">
                            <div class="avatar-xs">
					            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="">
					                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
					            </div>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Response from '.$employeeName.'</h6>'; 
                        	if($apptl_status === "active"){
	                        	if($aremark_particular === 'Hired' || $aremark_particular === 'Re-Hired'){

	                        		echo '
	                        			<button data-bs-toggle="tooltip" data-bs-placement="top" title="" class="btn btn-sm btn-success mb-2" 
	                        				id="workstatus*+*+*'.
	                        				$idAppID.'*+*+*'.
	                        				$apptl_id.'*+*+*'.
	                        				$empd_id.'*+*+*'.
	                        				$emps_id.'*+*+*'.
	                        				$aremark_particular.'*+*+*'.
	                        				$alterdate.'*+*+*'.
	                        				$mpos_id.'*+*+*'.
	                        				$mpos_particular.'*+*+*'.
	                        				$designationcnt.'*+*+*'.
	                        				$HiredEmpID.'">
				                    		<i class="ri-user-settings-line align-bottom me-1"></i>Designation Status
				                    	</button>
			                            
	                        		';
	                        	}
	                        }

                            echo '<p class="text-muted mb-1">Remark: <b class="text-dark">'.$aremark_particular.', 
                            '.strtoupper($apptl_interviewAt).'</b></p>
                            <p class="text-muted mb-1">Notation : <b class="text-dark">'.$apptl_particular.'</b></p>
                            <p class="text-muted mb-1">last Updated : <b class="text-dark">'.strtoupper($apptl_modifiedAt).'</b></p>
                        </div>';

                        if($apptl_status === "active"){

                        	if($config_category === "superadministrator"){

                        		echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="edit*+*+*'.$apptl_id.'*+*+*'.$empd_id.'*+*+*'.$emps_id.'*+*+*'.$dateHired.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="remove*+*+*'.$apptl_id.'*+*+*'.$empd_id.'*+*+*'.$emps_id.'*+*+*'.$dateHired.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

                        	}else if($apptl_createdBy === $app_modifiedBy){

                        		echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="edit*+*+*'.$apptl_id.'*+*+*'.$empd_id.'*+*+*'.$emps_id.'*+*+*'.$dateHired.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

                        	}

                        	
                        }
	                        
                    echo '</div>
				';

			}
		}else{

			echo '<div class="card-body">
                    <div class="text-center py-4">
                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                        <h5 class="mt-2">" Sorry! No TimeLine Activity Found "</h5>
                        <p class="text-muted mb-0">We did not find any Activities.</p>
                    </div>
                </div>';

		}

	}


	if($master_key === 'applicanttimelineAlterInformation'){

		$idapptl_id 	= $_POST["idapptl_id"];
		$q_appTimeline 	= "SELECT * from applicanttimeline WHERE apptl_id='$idapptl_id'";
		$r_appTimeline 	= mysqli_query($conhris,$q_appTimeline) or die(mysql_error());
		$d_appTimeline 	= mysqli_num_rows($r_appTimeline);
		if($d_appTimeline > 0 ){
			while($d_appTimeline = mysqli_fetch_assoc($r_appTimeline)){

				$apptl_id 			= $d_appTimeline['apptl_id'];
				$apptl_appID 		= $d_appTimeline['apptl_appID'];
				$apptl_aremarkID 	= $d_appTimeline['apptl_aremarkID'];
				$apptl_particular 	= $d_appTimeline['apptl_particular'];
				$apptl_interviewAt 	= date('d M, Y', strtotime($d_appTimeline['apptl_interviewAt']));
				$apptl_recommendBy 	= $d_appTimeline['apptl_recommendBy'];

				$q_appRemark = "SELECT * from applicantremark WHERE aremark_id='$apptl_aremarkID'";
				$r_appRemark = mysqli_query($conhris,$q_appRemark) or die(mysql_error());
				$d_appRemark = mysqli_num_rows($r_appRemark);
				if($d_appRemark > 0 ){
					while($d_appRemark = mysqli_fetch_assoc($r_appRemark)){
						$aremark_particular = $d_appRemark['aremark_particular'];
					}
				}else{

					$aremark_particular = "Unknown";

				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$apptl_recommendBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$apptl_recommendBy 		= $d_employee['EmpID'];
						$apptl_recommendName 	= $d_employee['LName'].', '.$d_employee['FName'].' '.
												$d_employee['MName'];

					}
				}else{

					$apptl_recommendBy 		= "0";
					$apptl_recommendName 	= "Unknown";

				}

				echo $apptl_appID.'*+*+*'.
					$apptl_interviewAt.'*+*+*'.
					$aremark_particular.'*+*+*'.
					$apptl_particular.'*+*+*'.
					$apptl_recommendBy.'*+*+*'.
					$apptl_recommendName;

			}
		}

	}


	if($master_key === 'getInterviewer'){

		$empInterviewer 		= 0;
		$idSearchInterviewer 	= $_POST["idSearchInterviewer"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id 
					and emps.emps_mesID='1' and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchInterviewer."%' 
					or me.LName LIKE '%".$idSearchInterviewer."%' or me.CallSign LIKE 
					'%".$idSearchInterviewer."%' or me.MName LIKE '%".$idSearchInterviewer."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$LName 			= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$FName 			= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$MName 			= htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				$getName 		= $LName.', '.$FName.' '.$MName;
				$empWStatusID 	= $d_employee['me_empwsID'];

				if($d_employee['CallSign'] === '*'){
					$CallSign 	= '';
				}else{
					$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				$q_WorkStatus 	= "SELECT * FROM employmentworkstatus as empws, 
								masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}


				$empInterviewer = $empInterviewer + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords($getName).'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$empInterviewer = 0;
			echo $empInterviewer;
		}

	}


	if($master_key === 'idConfirmationEvent'){

		$apptl_id 			= $_POST['apptl_id'];
		$idAppID 			= $_POST['idAppID'];
		$empd_id 			= $_POST['empd_id'];
		$apptl_interviewAt 	= date('Y-m-d', strtotime($_POST['apptl_interviewAt']));
		$apptl_hiredDate 	= date('ymd', strtotime($_POST['apptl_interviewAt']));
		$apptl_particular 	= htmlspecialchars($_POST["apptl_particular"], ENT_QUOTES);
		$apptl_recommendBy 	= $_POST['apptl_recommendBy'];
		$apptl_aremarkID 	= $_POST['apptl_aremarkID'];
		$apptl_aremarkIDName 	= $_POST['apptl_aremarkIDName'];
		
		$q_timeLineCount 	= "SELECT COUNT(*) FROM applicanttimeline WHERE apptl_appID='$idAppID' 
							and apptl_aremarkID='$apptl_aremarkID'";
		$r_timeLineCount 	= mysqli_query($conhris,$q_timeLineCount) or die(mysql_error());
		$d_timeLineCount 	= mysqli_fetch_row($r_timeLineCount);

		$q_appHireCount 	= "SELECT COUNT(*) FROM masterfile_employee WHERE me_appID='$idAppID'"; 
		$r_appHireCount 	= mysqli_query($conhris,$q_appHireCount) or die(mysql_error());
		$d_appHireCount 	= mysqli_fetch_row($r_appHireCount);

		if($empd_id != 0){
			$q_upeposition  = "UPDATE employmentdesignation SET empd_effectiveDate='$apptl_interviewAt', empd_modifiedBy='$app_modifiedBy', 
							empd_modifiedAt='$app_modifiedAt' WHERE empd_id='$empd_id'";
			$r_upeposition 	= mysqli_query($conhris,$q_upeposition) or die(mysql_error());
		}
		
		if($apptl_id == 0){

			if($d_timeLineCount[0] >= 1){

				echo "Data-Relation : Not Allowed Duplicate Entry!";

			}else{

				$q_appRemark 	= "INSERT INTO applicanttimeline VALUES(null,'$idAppID',
								'$apptl_aremarkID','$apptl_particular','$apptl_recommendBy',
								'$apptl_interviewAt','active','$hris_EmpID','$datenowtime',
								'$hris_EmpID','$datenowtime')";
				$r_appRemark 	= mysqli_query($conhris,$q_appRemark) or die(mysql_error());
				$app_apptlID 	= mysqli_insert_id($conhris);

				if($apptl_aremarkID == 22){

					if($d_appHireCount[0] == 0){

						$q_applicant 	= "SELECT * FROM applicant WHERE app_id='$idAppID'";
						$r_applicant 	= mysqli_query($conhris,$q_applicant) or die(mysql_error());
						$d_applicant 	= mysqli_num_rows($r_applicant);
						if($d_applicant > 0 ){
							while($d_applicant = mysqli_fetch_assoc($r_applicant)) {

								$app_fname 		= htmlspecialchars_decode($d_applicant['app_fname'], ENT_QUOTES);
								$app_lname 		= htmlspecialchars_decode($d_applicant['app_lname'], ENT_QUOTES);
								$app_gender 	= $d_applicant['app_gender'];
								$app_mobile 	= $d_applicant['app_mobile'];
								$me_serial 		= 'me'.substr(uniqid(), 5, 8);

								$q_inemployee 	= "INSERT INTO masterfile_employee VALUES (null,'$me_serial','*','cash',
												'$app_apptlID','$idAppID','$app_lname','$app_fname','','',
												'','*','*','*','*','*','*','*','*','*','*','*',
												'$app_mobile','0000-00-00','*','1','$app_gender',
												'Filipino','0','*','0','0','newEmployee.png','0','0',
												'0','0','1','allowed','$app_createdBy','$app_createdAt',
												'$app_modifiedBy','$app_modifiedAt')";
								$r_inemployee 	= mysqli_query($conhris,$q_inemployee) or die(mysql_error());
								$NewTempEmpID 	= mysqli_insert_id($conhris);
								$EmpID 			= $apptl_hiredDate.'-'.
												str_pad($NewTempEmpID,6,'0',STR_PAD_LEFT);

								$q_upemployee  	= "UPDATE masterfile_employee SET me_companyID='$EmpID' 
												WHERE EmpID='$NewTempEmpID'";
								$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

								$mu_recovery 	= substr(uniqid(), 5, 8);
								$mu_serial 		= 'aut'.substr(uniqid(), 5, 8);
								$mu_password 	= hash('sha512', $mu_recovery);
								$mu_username 	= str_replace("-","",$EmpID);
								$q_masterUser 	= "INSERT INTO masterfile_user VALUES(null,'$mu_serial',
												'$NewTempEmpID','$mu_username','$mu_password','$mu_recovery',
												'4','active','$app_modifiedAt','$app_modifiedBy')";
								$r_masterUser 	= mysqli_query($conmasterfile,$q_masterUser) or 
												die(mysql_error());

								$conf_serial 	= 'con'.substr(uniqid(), 5, 8);
								$q_configure 	= "INSERT INTO configuration VALUES (null,'$conf_serial',
												'$NewTempEmpID','active','employee','affiliates',
												'$app_modifiedAt','$app_modifiedBy')";
								$r_configure 	= mysqli_query($conhris,$q_configure) or die(mysql_error());

								$q_incaseofEm 	= "INSERT INTO incaseofemergency VALUES (null,'$NewTempEmpID',
												'','','','123456.png','$app_modifiedBy','$app_modifiedAt',
												'$app_modifiedBy','$app_modifiedAt')";
								$r_incaseofEm 	= mysqli_query($conhris,$q_incaseofEm) or die(mysql_error());

							}
						}

						$q_upapplicant  = "UPDATE applicant SET app_remark='$apptl_aremarkIDName', 
										app_apptlID='$app_apptlID' WHERE app_id='$idAppID'";
						$r_upapplicant 	= mysqli_query($conhris,$q_upapplicant) or die(mysql_error());

						$q_EmpStatus 	= "INSERT INTO employmentstatus VALUES(null,'$idAppID',
										'$apptl_interviewAt','1','$apptl_particular','active',
										'$app_createdBy','$app_createdAt','$app_modifiedBy',
										'$app_modifiedAt')";
						$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());
						$emps_id 		= mysqli_insert_id($conhris);

						$q_upemployee 	= "UPDATE masterfile_employee SET me_empsID='$emps_id' WHERE 
										me_appID='$idAppID'";
						$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

						$q_empbenefits 	= "INSERT INTO employmentbenefits VALUES(null,'$idAppID','*','*',
										'*','*','$app_createdBy','$app_createdAt','$app_modifiedBy',
										'$app_modifiedAt')";
						$r_empbenefits 	= mysqli_query($conhris,$q_empbenefits) or die(mysql_error());

					}else{

						$q_upemployee  	= "UPDATE masterfile_employee SET me_apptlID='$app_apptlID' 
										WHERE me_appID='$idAppID'";
						$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

					}

				}else if($apptl_aremarkID == 29){


					$q_upapplicant  = "UPDATE applicant SET app_remark='$apptl_aremarkIDName', 
									app_apptlID='$app_apptlID' WHERE app_id='$idAppID'";
					$r_upapplicant 	= mysqli_query($conhris,$q_upapplicant) or die(mysql_error());

					$q_EmpStatus 	= "INSERT INTO employmentstatus VALUES(null,'$idAppID',
									'$apptl_interviewAt','1','$apptl_particular','active',
									'$app_createdBy','$app_createdAt','$app_modifiedBy',
									'$app_modifiedAt')";
					$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());
					$emps_id 		= mysqli_insert_id($conhris);

					$q_upemployee 	= "UPDATE masterfile_employee SET me_apptlID='$app_apptlID', 
									me_empsID='$emps_id', me_empwsID='0', me_empdID='0', 
									me_modifiedBy='$app_modifiedBy', me_modifiedAt='$app_modifiedAt' 
									WHERE me_appID='$idAppID'";
					$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());


				}else{

					$q_upapplicant  = "UPDATE applicant SET app_remark='$apptl_aremarkIDName', 
									app_apptlID='$app_apptlID' WHERE app_id='$idAppID'";
					$r_upapplicant 	= mysqli_query($conhris,$q_upapplicant) or die(mysql_error());

				}
				echo "1";

			}

		}else{

			$q_appRemark  	= "UPDATE applicanttimeline SET apptl_aremarkID='$apptl_aremarkID', 
							apptl_particular='$apptl_particular', apptl_recommendBy='$apptl_recommendBy', 
							apptl_interviewAt='$apptl_interviewAt', apptl_modifiedBy='$hris_EmpID', 
							apptl_modifiedAt='$datenowtime' WHERE apptl_id='$apptl_id'";
			$r_appRemark 	= mysqli_query($conhris,$q_appRemark) or die(mysql_error());

			if($apptl_aremarkID == 22){

				if($d_appHireCount[0] == 0){

					$q_applicant 	= "SELECT * FROM applicant WHERE app_id='$idAppID'";
					$r_applicant 	= mysqli_query($conhris,$q_applicant) or die(mysql_error());
					$d_applicant 	= mysqli_num_rows($r_applicant);
					if($d_applicant > 0 ){
						while($d_applicant = mysqli_fetch_assoc($r_applicant)) {

							$app_fname 		= $d_applicant['app_fname'];
							$app_lname 		= $d_applicant['app_lname'];
							$app_gender 	= $d_applicant['app_gender'];
							$app_mobile 	= $d_applicant['app_mobile'];
							$me_serial 		= 'me'.substr(uniqid(), 5, 8);

							$q_inemployee 	= "INSERT INTO masterfile_employee VALUES (null,'$me_serial','*','cash',
											'$apptl_id','$idAppID','$app_lname','$app_fname','','',
											'','*','*','*','*','*','*','*','*','*','*','*',
											'$app_mobile','0000-00-00','*','0','$app_gender',
											'Filipino','0','*','0','0','newEmployee.png','0','0',
											'0','0','1','allowed','$app_createdBy','$app_createdAt',
											'$app_modifiedBy','$app_modifiedAt')";
							$r_inemployee 	= mysqli_query($conhris,$q_inemployee) or die(mysql_error());
							$NewTempEmpID 	= mysqli_insert_id($conhris);
							$EmpID 			= $apptl_hiredDate.'-'.
											str_pad($NewTempEmpID,6,'0',STR_PAD_LEFT);

							$q_upemployee  	= "UPDATE masterfile_employee SET me_companyID='$EmpID' 
											WHERE EmpID='$NewTempEmpID'";
							$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

							$mu_recovery 	= substr(uniqid(), 5, 8);
							$mu_serial 		= 'aut'.substr(uniqid(), 5, 8);
							$mu_password 	= hash('sha512', $mu_recovery);
							$mu_username 	= str_replace("-","",$EmpID);
							$q_masterUser 	= "INSERT INTO masterfile_user VALUES(null,'$mu_serial',
											'$NewTempEmpID','$mu_username','$mu_password','$mu_recovery',
											'4','active','$app_modifiedAt','$app_modifiedBy')";
							$r_masterUser 	= mysqli_query($conmasterfile,$q_masterUser) or die(mysql_error());

							$conf_serial 	= 'con'.substr(uniqid(), 5, 8);
							$q_configure 	= "INSERT INTO configuration VALUES (null,'$conf_serial',
											'$NewTempEmpID','active','employee','affiliates',
											'$app_modifiedAt','$app_modifiedBy')";
							$r_configure 	= mysqli_query($conhris,$q_configure) or die(mysql_error());

							$q_incaseofEm 	= "INSERT INTO incaseofemergency VALUES (null,'$NewTempEmpID',
											'','','','123456.png','$app_modifiedBy','$app_modifiedAt',
											'$app_modifiedBy','$app_modifiedAt')";
							$r_incaseofEm 	= mysqli_query($conhris,$q_incaseofEm) or die(mysql_error());

						}
					}

					$q_upapplicant  = "UPDATE applicant SET app_remark='$apptl_aremarkIDName', 
									app_apptlID='$apptl_id' WHERE app_id='$idAppID'";
					$r_upapplicant 	= mysqli_query($conhris,$q_upapplicant) or die(mysql_error());

					$q_EmpStatus 	= "INSERT INTO employmentstatus VALUES(null,'$idAppID',
									'$apptl_interviewAt','1','$apptl_particular','active',
									'$app_createdBy','$app_createdAt','$app_modifiedBy',
									'$app_modifiedAt')";
					$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());
					$emps_id 		= mysqli_insert_id($conhris);

					$q_upemployee 	= "UPDATE masterfile_employee SET me_empsID='$emps_id' WHERE 
									me_appID='$idAppID'";
					$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

					$q_empbenefits 	= "INSERT INTO employmentbenefits VALUES(null,'$idAppID','*','*',
									'*','*','$app_createdBy','$app_createdAt','$app_modifiedBy',
									'$app_modifiedAt')";
					$r_empbenefits 	= mysqli_query($conhris,$q_empbenefits) or die(mysql_error());

				}else{

					$q_EmpStatus  	= "UPDATE employmentstatus SET emps_periodDate='$apptl_interviewAt', 
									emps_modifiedBy='$app_modifiedBy', emps_modifiedAt='$app_modifiedAt' 
									WHERE emps_appID='$idAppID' and emps_status='active' and 
									emps_mesID='1'";
					$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());

				}

			}

			echo "2";

		}

		$q_appHireCount 	= "SELECT COUNT(*) FROM masterfile_employee WHERE me_appID='$idAppID'"; 
		$r_appHireCount 	= mysqli_query($conhris,$q_appHireCount) or die(mysql_error());
		$d_appHireCount 	= mysqli_fetch_row($r_appHireCount);

		$q_memployeeuser 	= "SELECT * FROM masterfile_employee WHERE me_appID='$idAppID'";
		$r_memployeeuser 	= mysqli_query($conhris,$q_memployeeuser) or die(mysql_error());
		$d_memployeeuser 	= mysqli_num_rows($r_memployeeuser);
		if($d_memployeeuser > 0 ){
			while($d_memployeeuser = mysqli_fetch_assoc($r_memployeeuser)) {

				$EmpID 		= $d_memployeeuser['EmpID'];
				$mcompanyID = $d_memployeeuser['me_companyID'];
				$q_musercount 	= "SELECT COUNT(*) FROM masterfile_user WHERE mu_emp_id='$EmpID'";
				$r_musercount 	= mysqli_query($conmasterfile,$q_musercount) or die(mysql_error());
				$d_musercount 	= mysqli_fetch_row($r_musercount);

				if($d_musercount[0] == 0){

					$mu_recovery 	= substr(uniqid(), 5, 8);
					$mu_serial 		= 'aut'.substr(uniqid(), 5, 8);
					$mu_password 	= hash('sha512', $mu_recovery);
					$mu_username 	= str_replace("-","",$mcompanyID);
					$q_masterUser 	= "INSERT INTO masterfile_user VALUES(null,'$mu_serial',
									'$EmpID','$mu_username','$mu_password','$mu_recovery',
									'4','active','$app_modifiedAt','$app_modifiedBy')";
					$r_masterUser 	= mysqli_query($conmasterfile,$q_masterUser) or die(mysql_error());
					
				}

			}
		}



	}


	if($master_key === 'apptl_aremarkID'){

		$q_appRemark 	= "SELECT * FROM applicantremark";
		$r_appRemark 	= mysqli_query($conhris,$q_appRemark) or die(mysql_error());
		$d_appRemark 	= mysqli_num_rows($r_appRemark);
		if($d_appRemark > 0 ){
			while($d_appRemark = mysqli_fetch_assoc($r_appRemark)) {

				$aremark_id 		= $d_appRemark['aremark_id'];
				$aremark_particular = $d_appRemark['aremark_particular'];

				echo '<option id="'.$aremark_id.'">'.$aremark_particular.'</option>';

			}
		}

	}


	if($master_key === 'idConfirmationRemoveEvent'){

		$apptl_id 	= $_POST['apptl_id'];
		$q_remove 	= "DELETE FROM applicanttimeline WHERE apptl_id='$apptl_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	if($master_key === 'idConfirmationRemoveApplicantEvent'){

		$app_id 	= $_POST['idConfirmationRemoveApplicantID'];
		$q_remove 	= "DELETE FROM applicant WHERE app_id='$app_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'idConfirmationRemoveApplicantEdit'){

		$app_id 		= $_POST['idAppID'];
		$q_applicant 	= "SELECT * FROM applicant WHERE app_id='$app_id'";
		$r_applicant 	= mysqli_query($conhris,$q_applicant) or die(mysql_error());
		$d_applicant 	= mysqli_num_rows($r_applicant);
		if($d_applicant > 0 ){
			while($d_applicant = mysqli_fetch_assoc($r_applicant)) {

				$app_id 			= $d_applicant['app_id'];
				$app_fname 	= htmlspecialchars_decode($d_applicant['app_fname'], ENT_QUOTES);
				$app_lname 	= htmlspecialchars_decode($d_applicant['app_lname'], ENT_QUOTES);
				$app_gender 		= $d_applicant['app_gender'];
				$app_schlID 		= $d_applicant['app_schlID'];
				$app_schdID 		= $d_applicant['app_schdID'];
				$app_schYear 		= $d_applicant['app_schYear'];
				$app_schName 		= $d_applicant['app_schName'];
				$app_mobile 		= $d_applicant['app_mobile'];
				$app_appliedFor 	= $d_applicant['app_appliedFor'];
				$app_appliedDate 	= date('d M, Y', strtotime($d_applicant['app_appliedDate']));
				$app_about 			= $d_applicant['app_about'];
				$app_atypeID 		= $d_applicant['app_atypeID'];
				$app_appliedCompID 	= $d_applicant['app_appliedCompID'];

				$q_schoolLevel 	= "SELECT * FROM schoollevel WHERE schl_id='$app_schlID'";
				$r_schoolLevel 	= mysqli_query($conhris,$q_schoolLevel) or die(mysql_error());
				$d_schoolLevel 	= mysqli_num_rows($r_schoolLevel);
				if($d_schoolLevel > 0 ){
					while($d_schoolLevel = mysqli_fetch_assoc($r_schoolLevel)) {
						$schl_particular = $d_schoolLevel['schl_particular'];
			    	}
				}else{
					$schl_particular = "None";
				}

				$q_schoolDetails = "SELECT * FROM schooldetails WHERE schd_id='$app_schdID'";
				$r_schoolDetails = mysqli_query($conhris,$q_schoolDetails) or die(mysql_error());
				$d_schoolDetails = mysqli_num_rows($r_schoolDetails);
				if($d_schoolDetails > 0 ){
					while($d_schoolDetails = mysqli_fetch_assoc($r_schoolDetails)) {

						$schd_particular = htmlspecialchars_decode($d_schoolDetails['schd_particular'], 
											ENT_QUOTES);
					}

				}else{
					$schd_particular = "";
				}

				$q_mPosition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$app_appliedFor'";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				$d_mPosition	= mysqli_num_rows($r_mPosition);
				if($d_mPosition > 0 ){
					while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

						$mpos_particular = htmlspecialchars_decode($d_mPosition['mpos_particular'], 
											ENT_QUOTES);

					}
				}else{
					$mpos_particular = "";
				}

				$q_appType 	= "SELECT * FROM applicanttype WHERE atype_id='$app_atypeID'";
				$r_appType 	= mysqli_query($conhris,$q_appType) or die(mysql_error());
				$d_appType 	= mysqli_num_rows($r_appType);
				if($d_appType > 0 ){
					while($d_appType = mysqli_fetch_assoc($r_appType)) {

						$atype_particular 	= ucwords($d_appType['atype_particular']);

					}
				}else{
					$atype_particular 	= "Unknown";
				}

				echo $app_id.'*+*+*'.
					$app_fname.'*+*+*'.
					$app_lname.'*+*+*'.
					$app_gender.'*+*+*'.
					$app_schlID.'*+*+*'.
					$app_schdID.'*+*+*'.
					$app_schYear.'*+*+*'.
					$app_schName.'*+*+*'.
					$app_mobile.'*+*+*'.
					$app_appliedFor.'*+*+*'.
					$app_appliedDate.'*+*+*'.
					$app_about.'*+*+*'.
					$app_atypeID.'*+*+*'.
					$app_appliedCompID.'*+*+*'.
					$schl_particular.'*+*+*'.
					$schd_particular.'*+*+*'.
					strtoupper($mpos_particular).'*+*+*'.
					$atype_particular;

			}
		}

	}

	if($master_key === 'getHiredPosition'){

		$appPosition 			= 0;
		$comp_id 				= $_POST["comp_id"];
		$idSearchHiredPosition 	= $_POST["idSearchHiredPosition"];
		
		$q_mPosition 	= "SELECT * FROM masterfile_position as mpos, employmentposition as epos WHERE mpos.mpos_id=epos.epos_mposID and 
						epos.epos_compID='$comp_id' and mpos.mpos_particular LIKE '%".$idSearchHiredPosition."%' 
						order by mpos_particular desc limit 0,15";
		$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
		$d_mPosition	= mysqli_num_rows($r_mPosition);
		if($d_mPosition > 0 ){
			while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

				$mpos_id 			= $d_mPosition['mpos_id'];
				$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
				$appPosition 		= $appPosition + 1;
				$epos_confCategory 	= $d_mPosition['epos_confCategory'];

				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mpos_id.'" 
                                	id="idPosition*+*+*'.
                                	$mpos_id.'*+*+*'.
                                	strtoupper($mpos_particular).'*+*+*'.
                                	$epos_confCategory.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.strtoupper($mpos_particular).'</p></a>
                            </div>
                        </div>
                    </li>

				';
				
			}
			
		}else{
			$appPosition = 0;
			echo $appPosition;
		}

	}

	// old codes here ---------------------------------->
	// if($master_key === 'getHiredPosition'){

	// 	$appPosition 			= 0;
	// 	$comp_id 				= $_POST["comp_id"];
	// 	$idSearchHiredPosition 	= $_POST["idSearchHiredPosition"];
		

	// 	$q_mPosition 	= "SELECT * FROM masterfile_position WHERE 
	// 					mpos_particular LIKE '%".$idSearchHiredPosition."%' 
	// 					order by mpos_particular desc limit 0,15";
	// 	$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
	// 	$d_mPosition	= mysqli_num_rows($r_mPosition);
	// 	if($d_mPosition > 0 ){
	// 		while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

	// 			$mpos_id 			= $d_mPosition['mpos_id'];
	// 			$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
	// 			$appPosition 		= $appPosition + 1;

	// 			$q_empPosition 	= "SELECT * FROM employmentposition WHERE epos_compID='$comp_id' and epos_mposID='$mpos_id'";
	// 			$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
	// 			$d_empPosition	= mysqli_num_rows($r_empPosition);
	// 			if($d_empPosition > 0 ){
	// 				while($d_empPosition = mysqli_fetch_assoc($r_empPosition)) {
	// 					$epos_confCategory = $d_empPosition['epos_confCategory'];
	// 				}
	// 			}else{
	// 				$epos_confCategory = "employee";
	// 			}

	// 			echo '

	// 				<li class="list-group-item list-group-item-info">
    //                     <div class="d-flex align-items-center">
    //                         <div class="flex-grow-1 overflow-hidden">
    //                             <a href="#'.$mpos_id.'" 
    //                             	id="idPosition*+*+*'.
    //                             	$mpos_id.'*+*+*'.
    //                             	strtoupper($mpos_particular).'*+*+*'.
    //                             	$epos_confCategory.'" 
    //                             	class="p-0"><p class="fw-medium text-truncate mb-0">
    //                             	'.strtoupper($mpos_particular).'</p></a>
    //                         </div>
    //                     </div>
    //                 </li>

	// 			';
				

	// 		}
			

	// 	}else{
	// 		$appPosition = 0;
	// 		echo $appPosition;
	// 	}

	// }

	if($master_key === 'empd_companyID'){

		echo '<option id="0">Select Your Company</option>';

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

	if($master_key === 'empd_branchID'){

		$comp_id 	= $_POST["comp_id"];
		echo '<option selected id="0">Select Your Branch</option>';
		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active' 
					order by branch_name asc";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch 	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)) {
				
				$branch_id 		= $d_branch['branch_id'];
				$branch_name 	= $d_branch['branch_name'];

				echo '<option id="'.$branch_id.'">'.$branch_name.'</option>';

	    	}

		}

	}

	if($master_key === 'empd_mdepID'){

		echo '<option selected id="0">Select Your Department</option>';
		$q_department 	= "SELECT * FROM masterfile_department WHERE mdep_status='active' order by mdep_particular asc";
		$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
		$d_department 	= mysqli_num_rows($r_department);
		if($d_department > 0 ){
			while($d_department = mysqli_fetch_assoc($r_department)) {
				
				$mdep_id 			= $d_department['mdep_id'];
				$mdep_particular 	= $d_department['mdep_particular'];

				echo '<option id="'.$mdep_id.'">'.$mdep_particular.'</option>';

	    	}

		}

	}

	if($master_key === 'getreportedTo'){

		$empreportedTo 		= 0;
		$idSearchreportedTo = $_POST["idSearchreportedTo"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id 
					and emps.emps_mesID='1' and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchreportedTo."%' 
					or me.LName LIKE '%".$idSearchreportedTo."%' or me.CallSign LIKE 
					'%".$idSearchreportedTo."%' or me.MName LIKE '%".$idSearchreportedTo."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$me_appID 		= $d_employee['me_appID'];
				$LName 			= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$FName 			= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$MName 			= htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				$getName 		= $LName.', '.$FName.' '.$MName;
				$empWStatusID 	= $d_employee['me_empwsID'];

				if($d_employee['CallSign'] === '*'){
					$CallSign 	= '';
				}else{
					$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				$q_WorkStatus 	= "SELECT * FROM employmentworkstatus as empws, 
								masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}


				$empreportedTo = $empreportedTo + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$me_appID.'" 
                                	id="idEmployee*+*+*'.$me_appID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords($getName).'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$empreportedTo = 0;
			echo $empreportedTo;
		}

	}


	if($master_key === 'getreportedTo2'){

		$empreportedTo2 		= 0;
		$idSearchreportedTo2	= $_POST["idSearchreportedTo2"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id 
					and emps.emps_mesID='1' and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
					empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
					(me.FName LIKE '%".$idSearchreportedTo2."%' 
					or me.LName LIKE '%".$idSearchreportedTo2."%' or me.CallSign LIKE 
					'%".$idSearchreportedTo2."%' or me.MName LIKE '%".$idSearchreportedTo2."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$me_appID 		= $d_employee['me_appID'];
				$LName 			= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$FName 			= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$MName 			= htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				$getName 		= $LName.', '.$FName.' '.$MName;
				$empWStatusID 	= $d_employee['me_empwsID'];

				if($d_employee['CallSign'] === '*'){
					$CallSign 	= '';
				}else{
					$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				$q_WorkStatus 	= "SELECT * FROM employmentworkstatus as empws, 
								masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}


				$empreportedTo2 = $empreportedTo2 + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$me_appID.'" 
                                	id="idEmployee*+*+*'.$me_appID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords($getName).'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$empreportedTo2 = 0;
			echo $empreportedTo2;
		}

	}

	if($master_key === 'idNewConfirmationWorkStatusEvent'){

		$empd_appID 		= $_POST["empd_appID"];
		$empd_apptlID 		= $_POST["empd_apptlID"];
		$empd_companyID 	= $_POST["empd_companyID"];
		$empd_branchID 		= $_POST["empd_branchID"];
		$empd_mposID 		= $_POST["empd_mposID"];
		$empd_mdepID 		= $_POST["empd_mdepID"];
		$empd_effectiveDate = date('Y-m-d', strtotime($_POST["empd_effectiveDate"]));
		$empd_remark 		= $_POST["empd_remark"];
		$empd_reportedTo 	= $_POST["empd_reportedTo"];
		$empd_reportedTo2 	= $_POST["empd_reportedTo2"];
		$idUserPrivilege 	= $_POST["idUserPrivilege"];
		$HiredEmpID 		= $_POST["HiredEmpID"];

		$q_empDesignCount 	= "SELECT COUNT(*) FROM employmentdesignation WHERE empd_appID='$empd_appID' 
							and empd_remark='$empd_remark' and empd_status='active'";
		$r_empDesignCount 	= mysqli_query($conhris,$q_empDesignCount) or die(mysql_error());
		$d_empDesignCount 	= mysqli_fetch_row($r_empDesignCount);

		if($d_empDesignCount[0] == 0){

			$q_empDesignation 	= "INSERT INTO employmentdesignation VALUES(null,'$empd_appID',
								'$empd_apptlID','$empd_branchID','$empd_mposID','$empd_mdepID',
								'$empd_effectiveDate','$empd_remark','active','','','$empd_reportedTo',
								0,'$empd_reportedTo2','$app_createdBy','$app_createdAt',
								'$app_modifiedBy','$app_modifiedAt')";
			$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
			$EmpDesignationID 	= mysqli_insert_id($conhris);

			$q_upemployee  	= "UPDATE masterfile_employee SET me_empdID='$EmpDesignationID' 
							WHERE me_appID='$empd_appID'";
			$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

			$q_compCount 	= "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$HiredEmpID' and 
							conreq_compID='$empd_companyID'"; 
			$r_compCount 	= mysqli_query($conhris,$q_compCount) or die(mysql_error());
			$d_compCount 	= mysqli_fetch_row($r_compCount);

			$bcc_serial 	= 'bcc'.substr(uniqid(), 5, 8);
			$q_inbccompany 	= "INSERT INTO benefits_contributioncompany VALUES(null,'$bcc_serial','$HiredEmpID','$empd_companyID',
							'active','$app_createdBy','$app_createdAt','$app_createdBy','$app_createdAt')";
			$r_inbccompany 	= mysqli_query($conhris,$q_inbccompany) or die(mysql_error());

			$atm_serial 	= 'atm'.substr(uniqid(), 5, 8);
			$atm_number 	= 'cash'.$HiredEmpID;
			$q_inpatmNumber = "INSERT INTO payroll_atmnumber VALUES(null,'$atm_serial','$empd_effectiveDate','$HiredEmpID',3,
							'$atm_number','active','$app_createdBy','$app_createdAt','$app_createdBy','$app_createdAt')";
			$r_inpatmNumber = mysqli_query($conhris,$q_inpatmNumber) or die(mysql_error());

			if($d_compCount[0] == 0){

				$q_reqcompany 	= "INSERT INTO configuration_request VALUES(null,'$HiredEmpID',
								'$empd_companyID','$app_createdBy','$app_createdAt')";
				$r_reqcompany 	= mysqli_query($conhris,$q_reqcompany) or die(mysql_error());

			}

			$q_configure  	= "UPDATE configuration SET conf_category='$idUserPrivilege' 
							WHERE conf_hrisid='$HiredEmpID'";
			$r_configure 	= mysqli_query($conhris,$q_configure) or die(mysql_error());

			echo "success";

		}else{

			echo "error";

		}
		
	}

	if($master_key === 'getApplicantEmployeeStatus'){

		$idAppID 			= $_POST["idAppID"];
		$q_employeeStatus 	= "SELECT * FROM masterfile_employee as me, employmentstatus as emps WHERE 
							me.me_appID='$idAppID' and me.me_empsID=emps.emps_id";
		$r_employeeStatus 	= mysqli_query($conhris,$q_employeeStatus) or die(mysql_error());
		$d_employeeStatus 	= mysqli_num_rows($r_employeeStatus);
		if($d_employeeStatus > 0 ){
			while($d_employeeStatus = mysqli_fetch_assoc($r_employeeStatus)) {
				echo $d_employeeStatus['emps_mesID'];
	    	}
		}else{
			echo "0";
		}

	}

	


	// for applicant codes here------------------------------------------->

	if($master_key === 'app_schlID'){

		$q_schoolLevel 	= "SELECT * FROM schoollevel";
		$r_schoolLevel 	= mysqli_query($conhris,$q_schoolLevel) or die(mysql_error());
		$d_schoolLevel 	= mysqli_num_rows($r_schoolLevel);
		if($d_schoolLevel > 0 ){
			while($d_schoolLevel = mysqli_fetch_assoc($r_schoolLevel)) {
				echo '<option id='. $d_schoolLevel['schl_id'] .'>' . $d_schoolLevel['schl_particular'] . '</option>';
	    	}
		}

	}

	if($master_key === 'app_schYear'){

		$year = date('Y');
		for($y=$year; $y>=1900; $y--){
			echo '<option id='.$y.'>'.$y.'</option>';
		}
	}

	if($master_key === 'getAchievement'){

		$appAchievement 		= 0;
		$idSearchAchievement 	= $_POST["idSearchAchievement"];
		$app_schlID 			= $_POST["app_schlID"];
		if($app_schlID != 1 || $app_schlID != 3){
			$app_schlID = 0;
		}

		$q_schoolDetails = "SELECT * FROM schooldetails WHERE schd_schlID='$app_schlID' and 
						schd_particular LIKE '%".$idSearchAchievement."%' 
						order by schd_particular desc limit 0,15";
		$r_schoolDetails = mysqli_query($conhris,$q_schoolDetails) or die(mysql_error());
		$d_schoolDetails	= mysqli_num_rows($r_schoolDetails);
		if($d_schoolDetails > 0 ){
			while($d_schoolDetails = mysqli_fetch_assoc($r_schoolDetails)) {

				$schd_id 			= $d_schoolDetails['schd_id'];
				$schd_particular 	= htmlspecialchars_decode($d_schoolDetails['schd_particular'], ENT_QUOTES);
				$appAchievement 	= $appAchievement + 1;
				echo '

					<li class="list-group-item list-group-item-info">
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


	if($master_key === 'getPosition'){

		$appPosition 		= 0;
		$idSearchPosition 	= $_POST["idSearchPosition"];

		$q_mPosition 	= "SELECT DISTINCT(mpos_particular) as mpos_particular, mpos_id FROM masterfile_position as mpos, 
						employmentposition as epos WHERE mpos.mpos_id=epos.epos_mposID and 
						mpos.mpos_particular LIKE '%".$idSearchPosition."%' order by mpos_particular desc limit 0,15";
		$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
		$d_mPosition	= mysqli_num_rows($r_mPosition);
		if($d_mPosition > 0 ){
			while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

				$mpos_id 			= $d_mPosition['mpos_id'];
				$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
				$appPosition 		= $appPosition + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mpos_id.'" 
                                	id="idPosition*+*+*'.$mpos_id.'*+*+*'.strtoupper($mpos_particular).'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.strtoupper($mpos_particular).'</p></a>
                            </div>
                        </div>
                    </li>

				';
				
			}
			
		}else{
			$appPosition = 0;
			echo $appPosition;
		}

	}

	// old codes here --------------------------------->
	// if($master_key === 'getPosition'){

	// 	$appPosition 		= 0;
	// 	$idSearchPosition 	= $_POST["idSearchPosition"];

	// 	$q_mPosition 	= "SELECT * FROM masterfile_position WHERE 
	// 					mpos_particular LIKE '%".$idSearchPosition."%' 
	// 					order by mpos_particular desc limit 0,15";
	// 	$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
	// 	$d_mPosition	= mysqli_num_rows($r_mPosition);
	// 	if($d_mPosition > 0 ){
	// 		while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

	// 			$mpos_id 			= $d_mPosition['mpos_id'];
	// 			$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
	// 			$appPosition 		= $appPosition + 1;
	// 			echo '

	// 				<li class="list-group-item list-group-item-info">
    //                     <div class="d-flex align-items-center">
    //                         <div class="flex-grow-1 overflow-hidden">
    //                             <a href="#'.$mpos_id.'" 
    //                             	id="idPosition*+*+*'.$mpos_id.'*+*+*'.strtoupper($mpos_particular).'" 
    //                             	class="p-0"><p class="fw-medium text-truncate mb-0">
    //                             	'.strtoupper($mpos_particular).'</p></a>
    //                         </div>
    //                     </div>
    //                 </li>

	// 			';
				

	// 		}
			

	// 	}else{
	// 		$appPosition = 0;
	// 		echo $appPosition;
	// 	}

	// }

	if($master_key === 'app_atypeID'){

		$q_appType 	= "SELECT * FROM applicanttype order by atype_particular asc";
		$r_appType 	= mysqli_query($conhris,$q_appType) or die(mysql_error());
		$d_appType 	= mysqli_num_rows($r_appType);
		if($d_appType > 0 ){
			while($d_appType = mysqli_fetch_assoc($r_appType)) {

				$atype_id 			= $d_appType['atype_id'];
				$atype_particular 	= $d_appType['atype_particular'];
				echo '<option id="'.$atype_id.'">'.ucwords($atype_particular).'</option>';

			}
		}

	}

	if($master_key === 'idConfirmationUpdateApplicantEvent'){

		$app_id 				= $_POST['app_id'];
		$app_fname 				= htmlspecialchars($_POST["app_fname"], ENT_QUOTES);
		$app_lname 				= htmlspecialchars($_POST["app_lname"], ENT_QUOTES);
		$app_gender 			= $_POST['app_gender'];
		$app_schlID 			= $_POST['app_schlID'];
		$app_schdID 			= $_POST['app_schdID'];
		$app_schYear 			= $_POST['app_schYear'];

		$idSearchAchievement 	= htmlspecialchars(ucwords(strtolower($_POST["idSearchAchievement"])), 
								ENT_QUOTES);
		$idSearchAchievementTem = strtoupper($_POST['idSearchAchievement']);
		$app_schName 			= htmlspecialchars($_POST["app_schName"], ENT_QUOTES);
		$app_mobile 			= $_POST['app_mobile'];
		$app_appliedDate 		= date("Y-m-d", strtotime($_POST["app_appliedDate"]));
		$app_appliedFor 		= $_POST['app_appliedFor'];
		$idSearchPosition 		= $_POST['idSearchPosition'];
		$app_atypeID 			= $_POST['app_atypeID'];
		// echo $_POST['app_atypeID'];
		$app_about 				= htmlspecialchars($_POST["app_about"], ENT_QUOTES);
		// $app_appliedCompID 		= $_POST['app_appliedCompID'];
		$app_appliedCompID 		= '1';
		$app_minitial 			= '';

		if($app_schdID == 0){

			$q_schoolDetails = "SELECT * FROM schooldetails WHERE 
							ucase(schd_particular)='$idSearchAchievementTem'";
			$r_schoolDetails = mysqli_query($conhris,$q_schoolDetails) or die(mysql_error());
			$d_schoolDetails	= mysqli_num_rows($r_schoolDetails);
			if($d_schoolDetails > 0 ){
				while($d_schoolDetails = mysqli_fetch_assoc($r_schoolDetails)) {

					$app_schdID = $d_schoolDetails['schd_id'];

				}

			}else{

				if($app_schlID != 1 || $app_schlID != 3){
					$app_schlIDTemp = 0;
				}else{
					$app_schlIDTemp = $app_schlID;
				}
				
				$q_insertDetails 	= "INSERT INTO schooldetails VALUES(null,'$app_schlIDTemp',
									'$idSearchAchievement')";
				$r_insertDetails 	= mysqli_query($conhris,$q_insertDetails) or die(mysql_error());
				$app_schdID 		= mysqli_insert_id($conhris);

			}

		}

		if($app_id == 0){

			$app_fnameTemp 	= htmlspecialchars(strtoupper($_POST["app_fname"]), ENT_QUOTES);
			$app_lnameTemp 	= htmlspecialchars(strtoupper($_POST["app_lname"]), ENT_QUOTES);

			$q_AppCount = "SELECT count(*) FROM applicant WHERE Ucase(app_fname)='$app_fnameTemp' 
						and Ucase(app_lname)='$app_lnameTemp'";
			$r_AppCount = mysqli_query($conhris,$q_AppCount) or die(mysql_error());
			$d_AppCount = mysqli_fetch_row($r_AppCount);

			if($d_AppCount[0] == 0){

				$q_applicant 	= "INSERT INTO applicant VALUES(null,'$app_fname','$app_lname',
								'$app_minitial','$app_gender','$app_schlID','$app_schdID','$app_schYear',
								'$app_schName','$app_mobile','$app_appliedFor','$app_appliedDate',
								'$app_about','0','pending','$app_atypeID','$app_appliedCompID',
								'$app_createdBy','$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
				$r_applicant 	= mysqli_query($conhris,$q_applicant) or die(mysql_error());
				echo "Successfully Transmitted";

			}else{
				echo "2";
			}

		}else{

			$q_applicant  	= "UPDATE applicant SET app_fname='$app_fname', app_lname='$app_lname', 
							app_gender='$app_gender', app_schlID='$app_schlID', app_schdID='$app_schdID', 
							app_schYear='$app_schYear', app_schName='$app_schName', 
							app_mobile='$app_mobile', app_appliedFor='$app_appliedFor', 
							app_appliedDate='$app_appliedDate', app_about='$app_about', 
							app_atypeID='$app_atypeID', app_appliedCompID='$app_appliedCompID', 
							app_modifiedBy='$app_modifiedBy', app_modifiedAt='$app_modifiedAt'
							WHERE app_id='$app_id'";
			$r_applicant 	= mysqli_query($conhris,$q_applicant) or die(mysql_error());
			echo "Successfully Altered";

		}
		
	}

	include("conn_close.php");
	
 ?>