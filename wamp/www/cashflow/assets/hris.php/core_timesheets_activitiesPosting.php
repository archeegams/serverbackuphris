<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime 	= date('Y/m/d H:i:s');
	$date_now 		= date('Y/m/d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$hris_category 	= $_SESSION['config_category'];
	$hris_image 	= $_SESSION['hris_image'];
	$hris_fullname 	= ucwords(strtolower($_SESSION['hris_fullname']));

	if($master_key === 'masterfile_timekeepingremarks'){

		echo '<option id="0">Select Activity Remark</option>';
		$q_actremark 	= "SELECT * FROM masterfile_timekeepingremarks WHERE mtkr_status='active'";
		$r_actremark 	= mysqli_query($conhris,$q_actremark) or die(mysql_error());
		$d_actremark 	= mysqli_num_rows($r_actremark);
		if($d_actremark > 0 ){
			while($d_actremark = mysqli_fetch_assoc($r_actremark)) {
				$mtkr_id 			= $d_actremark['mtkr_id'];
				$mtkr_particular 	= $d_actremark['mtkr_particular'];
				echo '<option id="'.$mtkr_id.'">'.$mtkr_particular.'</option>';
			}
		}

	}

	if($master_key === 'getPendingActivities'){

		$activityCount 	= 0;

		if($config_area === "mgc"){

			$q_notificationtap 	= "SELECT * FROM notification_timekeepingactivitiesposting WHERE ntkap_confirmBy='0'";
		
		}else if($config_area === "affiliates"){

			$q_count = "SELECT COUNT(*) FROM configuration_request WHERE confr_hrisid='$hris_EmpID'"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);

			if($d_count[0] == 1){

				$q_selectedbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $d_selectedbranch['confr_request'];
					}
				}
				$selected_id = $get_branchid;
				
			}else{
				$get_branchid 	= '';
				$q_selectedbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $get_branchid.', '.$d_selectedbranch['confr_request'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);
			}

			$q_notificationtap 	= "SELECT * FROM notification_timekeepingactivitiesposting WHERE 
								ntkap_compID in ('$selected_id') and ntkap_confirmBy='0'";
	 	
		}

		// $q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
		// 				WHERE ta.hr_postingBy=0 and ta.hr_postingAt='0000-00-00 00:00:00' 
		// 				and ta.ta_approvedRemark='approved' and ta.ta_mtkaID=mtka.mtka_id";

		$r_notificationtap 	= mysqli_query($conhris,$q_notificationtap) or die(mysql_error());
		$d_notificationtap 	= mysqli_num_rows($r_notificationtap);
		if($d_notificationtap > 0 ){
			while($d_notificationtap = mysqli_fetch_assoc($r_notificationtap)) {

				$ta_empID 	= $d_notificationtap['ntkap_empID'];
				$activityID = $d_notificationtap['ntkap_taID'];
				$ntkap_id 	= $d_notificationtap['ntkap_id'];
				$position 	= "unknown";

				$q_notificationntap = "UPDATE notification_timekeepingactivitiesposting SET ntkap_clickBy='$hris_EmpID', 
									ntkap_clickAt='$datenowtime' WHERE ntkap_id='$ntkap_id' and ntkap_clickBy='0'";
				$r_notificationntap = mysqli_query($conhris,$q_notificationntap) or die(mysql_error());

				$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
								WHERE ta.ta_id='$activityID' and ta.ta_mtkaID=mtka.mtka_id";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
				$d_activities 	= mysqli_num_rows($r_activities);
				if($d_activities > 0 ){
					while($d_activities = mysqli_fetch_assoc($r_activities)) {

						$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
									masterfile_position as mpos, employmentstatus as emps, branch as br, 
									company as com WHERE me.me_empsID=emps.emps_id and 
									me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
									empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
									br.comp_id=com.comp_id and EmpID='$ta_empID'";
						$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
						$d_employee = mysqli_num_rows($r_employee);
						if($d_employee > 0 ){
							while($d_employee = mysqli_fetch_assoc($r_employee)) {

								$getName 	= $d_employee['FName'].' '.$d_employee['LName'];
								$empWStatusID = $d_employee['me_empwsID'];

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
												empws.empws_metID=met.met_id and 
												empws.empws_id='$empWStatusID'";
								$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
								$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
								if($d_WorkStatus > 0 ){
									while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
										$getWorkStatus = $d_WorkStatus['met_particular'];
							    	}
								}else{
									$getWorkStatus = "Unknown";
								}

								$position = $d_employee['mpos_particular'];


							}
						}

						if($d_activities['ta_periodDays'] == 0.5){
							$numofdays = "Half Day";
						}else if($d_activities['ta_periodDays'] == 1.0){
							$numofdays = $d_activities['ta_periodDays'].' Day';
						}else{
							$numofdays = $d_activities['ta_periodDays'].' Days';
						}

						$activityCount = $activityCount + 1;

						if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){

		                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['ta_periodStart'])))
		                					.' ('.$numofdays.')';

		                }else{

		                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['ta_periodStart'])))
		                					.' • '.strtoupper(date("YMd", strtotime($d_activities['ta_periodEnd'])))
		                					.' ('.$numofdays.')';
		                }

		                $mtka_particular 	= $d_activities['mtka_particular'];
						$mtka_type 			= $d_activities['mtka_type'];
						if($mtka_type === "approvedwithpay" || $mtka_type === "withadditional"){
							$mtkacolor 	= "success";
						}else if($mtka_type === "approvedwithoutpay" || $mtka_type === "withdeduction"){
							$mtkacolor 	= "danger";
						}else if($mtka_type === "bothwithandwithout"){
							$mtkacolor 	= "info";
						}else{
							$mtkacolor 	= "warning";
						}

						echo '

							<li class="list-group-item border-bottom border-top border-dashed">
		                        <div>
		                            <div class="d-flex align-items-start">
		                                <div class="flex-grow-1">
		                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_activities['mtka_particular']).'</div>
		                                </div>
		                                <div class="flex-shrink-0">
		                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($d_activities['ta_createdAt']))).'</p>
		                                </div>
		                            </div>

		                            <p class="text-muted mb-4">'.$d_activities['ta_particular'].', '.$idPeriodDate.'</p>
		                            <div class="d-flex align-items-start">

		                                <div class="flex-shrink-0 avatar-xs me-3">
		                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="user-pic">
		                                </div>
		                                <div class="flex-grow-1 text-muted">
		                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
		                                    <p class="mb-0">'.$position.'</p>
		                                </div>
		                                <div class="flex-shrink-0">
		                                    <div class="hstack gap-3">
		                                        
		                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Posting">
		                                            <a href="#" class="text-success" 
		                                            	id="posting*+*+*'.$activityID.'*+*+*'.$mtka_type.'"><i class="ri-file-mark-line align-bottom me-1"></i> FOR POSTING</a>
		                                        </div>
		                                    </div>
		                                </div>
		                            </div>
		                        </div>
		                    </li>

						';

					}

				}
						
						// <div class="vr"></div>
		                // <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
		                //     <a href="#" class="text-danger" 
		                //     	id="cancel*+*+*'.$activityID.'*+*+*'.$mtka_type.'"><i class="ri-delete-bin-line align-bottom me-1"></i></a>
		                // </div>
			}

		}

		if($activityCount == 0){

			echo '
				<li class="list-group-item border-bottom border-top border-dashed">
                    <div>
						<div class="card rounded-0 border-0 shadow-none mb-0">
		                    <div class="card-body">
			                    <div class="text-center py-5">
			                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
			                        <h5 class="mt-2">" Hooray! No Activity Found "</h5>
			                        <p class="text-muted mb-0">We did not find any Employee Activities for your Posting.</p>
			                    </div>
				            </div>
				        </div>
				    </div>
                </li>

			';

		}

		echo '*#*#*'.$activityCount;

	}


	if($master_key === 'idNewPostingActivitiesModal'){

		$idPostKey 	= $_POST["idPostKey"];
		$idPostID 	= $_POST["idPostID"];
		$idPostTac 	= $_POST["idPostTac"];

		$q_activities 	= "SELECT * FROM timekeepingactivities as ta, 
						masterfile_timekeepingactivities as mtka 
						WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$idPostID'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				$ta_empID 	= $d_activities['ta_empID'];
				$activityID = $d_activities['ta_id'];
				$ta_mtkrID 	= $d_activities['ta_mtkrID'];
				$hr_remark 	= $d_activities['hr_remark'];
				$mtka_type 	= $d_activities['mtka_type'];
				$hr_particular 	= $d_activities['hr_particular'];
				$ta_particular 	= $d_activities['ta_particular'];
				
				$position 	= "unknown";
				// $q_employee = "SELECT * FROM tblemployeemasterfile WHERE EmpID='$ta_empID'";

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and 
							me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and EmpID='$ta_empID'";

				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$getName 		= $d_employee['FName'].' '.$d_employee['LName'];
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
										empws.empws_metID=met.met_id and 
										empws.empws_id='$empWStatusID'";
						$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
						$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
						if($d_WorkStatus > 0 ){
							while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
								$getWorkStatus = $d_WorkStatus['met_particular'];
					    	}
						}else{
							$getWorkStatus = "Unknown";
						}

						$position = $d_employee['mpos_particular'];


					}
				}

				if($d_activities['ta_periodDays'] == 0.5){
					$numofdays = "Half Day";
				}else if($d_activities['ta_periodDays'] == 1.0){
					$numofdays = $d_activities['ta_periodDays'].' Day';
				}else{
					$numofdays = $d_activities['ta_periodDays'].' Days';
				}

				if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){

                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['ta_periodStart'])));

                }else{

                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['ta_periodStart'])))
                					.' • '.strtoupper(date("YMd", strtotime($d_activities['ta_periodEnd'])));
                }

                $mtka_particular 	= $d_activities['mtka_particular'];
				$mtka_type 			= $d_activities['mtka_type'];
				if($mtka_type === "approvedwithpay" || $mtka_type === "withadditional"){
					$mtkacolor 	= "success";
				}else if($mtka_type === "approvedwithoutpay" || $mtka_type === "withdeduction"){
					$mtkacolor 	= "danger";
				}else if($mtka_type === "bothwithandwithout"){
					$mtkacolor 	= "info";
				}else{
					$mtkacolor 	= "warning";
				}

				echo '

					<li class="list-group-item border-bottom border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_activities['mtka_particular']).'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-muted fs-sm">'.$idPeriodDate.'</p>
                                </div>
                            </div>

                            <p class="text-muted mb-4">Particular : '.htmlspecialchars_decode($ta_particular, ENT_QUOTES).'</p>

                            <div class="d-flex align-items-start">

                                <div class="flex-shrink-0 avatar-xs me-3">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="user-pic">
                                </div>
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
                                    <p class="mb-0">'.$position.'</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">
                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Number of Days">
                                            <a href="#" class="text-info"><i class="ri-file-mark-line align-bottom me-1"></i> '.$numofdays.'</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

				';
				$mtkr_particular = "Select Activity Remark";
				$q_actremark 	= "SELECT * FROM masterfile_timekeepingremarks WHERE mtkr_id='$ta_mtkrID'";
				$r_actremark 	= mysqli_query($conhris,$q_actremark) or die(mysql_error());
				$d_actremark 	= mysqli_num_rows($r_actremark);
				if($d_actremark > 0 ){
					while($d_actremark = mysqli_fetch_assoc($r_actremark)) {
						$mtkr_particular = $d_actremark['mtkr_particular'];
					}
				}

				echo '*+*+*'.$ta_mtkrID.'*+*+*'.$hr_remark.'*+*+*'.$hr_particular.'*+*+*'.$mtkr_particular;
				echo '*+*+*';
				if($mtka_type === "bothwithandwithout"){
					echo '<option value="approvedwithpay">Approved with Pay</option>
                        <option value="approvedwithoutpay">Approved without Pay</option>
                        <option value="outright">Outright</option>';
                }else if($mtka_type === "approvedwithpay"){
                	echo '<option value="approvedwithpay">Approved with Pay</option>
                        <option value="outright">Outright</option>';
				}else if($mtka_type === "approvedwithoutpay"){ 
					echo '<option value="approvedwithoutpay">Approved without Pay</option>
                        <option value="outright">Outright</option>';
				}

			}
			

		}

	}


	if($master_key === 'idNewPostingActivitiesConfirm'){

		$idActivitiesID = $_POST["idActivitiesID"];
		$hr_particular 	= $_POST["hr_particular"];
		$ta_mtkrID 		= $_POST["ta_mtkrID"];
		$hr_remark 		= $_POST["hr_remark"];

		$q_activities  	= "UPDATE timekeepingactivities SET hr_particular='$hr_particular', 
						ta_mtkrID='$ta_mtkrID', hr_remark='$hr_remark', hr_postingBy='$hris_EmpID', 
						hr_postingAt='$datenowtime' WHERE ta_id='$idActivitiesID'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

		$q_notificationntap = "UPDATE notification_timekeepingactivitiesposting SET ntkap_confirmBy='$hris_EmpID', 
							ntkap_confirmAt='$datenowtime' WHERE ntkap_taID='$idActivitiesID'";
		$r_notificationntap = mysqli_query($conhris,$q_notificationntap) or die(mysql_error());

		echo "Successfully Transmitted";

	}

	if($master_key === 'idNewPostingActivitiesCancel'){

		$idActivitiesID = $_POST["idActivitiesID"];
		$hr_particular 	= $_POST["hr_particular"];

		$q_activities  	= "UPDATE timekeepingactivities SET hr_particular='$hr_particular', 
						hr_remark='cancelled', hr_postingBy='$hris_EmpID', 
						hr_postingAt='$datenowtime' WHERE ta_id='$idActivitiesID'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		echo "Successfully Transmitted";

	}
	









	include("conn_close.php");
	
 ?>