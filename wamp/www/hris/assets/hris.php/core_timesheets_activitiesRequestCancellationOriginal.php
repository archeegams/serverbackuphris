<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime  	= date('Y/m/d H:i:s');
	$date_now 		= date('Y/m/d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$config_category = $_SESSION['config_category'];
	$hris_image 	= $_SESSION['hris_image'];
	$hris_fullname 	= ucwords(strtolower($_SESSION['hris_fullname']));
	$user_branchID 	= $_SESSION['branch_id'];
	$user_PositionID 	= $_SESSION['user_PositionID'];

	if($master_key === 'getPendingActivities'){

		$activityCount 	= 0;
		
		if($config_category === "corporatemanager" 
			|| $config_category === "boardofdirector"
				|| $config_category === "superadministrator"
					|| $config_category === "internalaudithead"
						|| $config_category === "internalaccountinghead"){

			if($config_area === "mgc"){

				$q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
								ntkarca_mposID='$user_PositionID' and ntkarca_confirmBy=0";
			
			}else if($config_area === "affiliates"){

				$q_count = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
				$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
				$d_count = mysqli_fetch_row($r_count);

				if($d_count[0] == 1){

					$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
					$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
					if($d_selectedbranch > 0 ){
						while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
							$get_branchid = $d_selectedbranch['conreq_compID'];
						}
					}

					$selected_id = $get_branchid;

				}else{

					$get_branchid 	= '';
					$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
					$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
					if($d_selectedbranch > 0 ){
						while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
							$get_branchid = $get_branchid.', '.$d_selectedbranch['conreq_compID'];
						}
					}
					$get_branch 	= substr($get_branchid, 1);
					$branchid_array = array_map('intval', explode(',', $get_branch));
					$selected_id 	= implode("','", $branchid_array);

				}

				$q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
								ntkarca_mposID='$user_PositionID' and ntkarca_compID in ('$selected_id') 
								and ntkarca_confirmBy=0";
		 	
			}

			
		}else{

			$q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' 
							and ntkarca_branchID='$user_branchID' and ntkarca_confirmBy=0";

		}

		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		$d_notification = mysqli_num_rows($r_notification);
		if($d_notification > 0 ){
			while($d_notification = mysqli_fetch_assoc($r_notification)) {

				$ntka_taID 			= $d_notification['ntkarca_taID'];
				$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
				$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
				$ntkarca_createdAt 	= strtoupper(date('Y-M-d h:iA', strtotime($d_notification['ntkarca_createdAt'])));

				$q_notificationntap = "UPDATE notification_timekeepingactivitiesrcancellation SET ntkarca_clickBy='$hris_EmpID', 
									ntkarca_clickAt='$datenowtime' WHERE ntkarca_taID='$ntka_taID' and ntkarca_clickBy='0' 
									and ntkarca_mposID='$user_PositionID'";
				$r_notificationntap = mysqli_query($conhris,$q_notificationntap) or die(mysql_error());


				if($ntkarca_mtkaID == 21 || $ntkarca_mtkaID == 22){

					if($ntkarca_mtkaID == 21){

						$tuo_category 	= "undertime";
						$mtkacolor 		= "danger";

					}else if($ntkarca_mtkaID == 22){

						$tuo_category 	= "overtime";
						$mtkacolor 		= "success";

					}

					$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$ntka_taID'";
					$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
					$d_activities 	= mysqli_num_rows($r_activities);
					if($d_activities > 0 ){
						while($d_activities = mysqli_fetch_assoc($r_activities)) {

							$tou_empID 				= $d_activities['tou_empID'];
							$activityID 			= $d_activities['tou_id'];
							$position 				= "unknown";
							$tuo_periodStartDate 	= $d_activities['tuo_periodStartDate'];
							$tuo_periodEndDate 		= $d_activities['tuo_periodEndDate'];
							$tuo_periodStartTime 	= date("h:i A", strtotime($d_activities['tuo_periodStartTime']));
							$tuo_periodEndTime 		= date("h:i A", strtotime($d_activities['tuo_periodEndTime']));

							$comp_id 	= 0;
							$branch_id 	= 0;

							$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
										masterfile_position as mpos, employmentstatus as emps, branch as br, 
										company as com WHERE me.me_empsID=emps.emps_id and 
										me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
										empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
										br.comp_id=com.comp_id and EmpID='$tou_empID'";

							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									$getName 		= $d_employee['FName'].' '.$d_employee['LName'];
									$empWStatusID 	= $d_employee['me_empwsID'];
									$comp_id 		= $d_employee['comp_id'];
									$branch_id 		= $d_employee['branch_id'];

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

							$tuo_consume 	= $d_activities['tuo_consume'];
							$activityCount 	= $activityCount + 1;

			                if($d_activities['tuo_periodStartDate'] === $d_activities['tuo_periodEndDate']){

			                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
			                					.' '.$tuo_periodStartTime.' • '.$tuo_periodEndTime.' ('.$tuo_consume.' hrs)';

			                }else{

			                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
			                					.' '.$tuo_periodStartTime.' • '.strtoupper(date("YMd", strtotime($d_activities['tuo_periodEndDate'])))
			                					.' '.$tuo_periodEndTime.' ('.$tuo_consume.' hrs)';
			                }

			                $tuo_category 	= $d_activities['tuo_category'];
							$mtka_type 		= $d_activities['tuo_remark'];

							echo '

								<li class="list-group-item border-bottom border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($tuo_category).'</div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($d_activities['tuo_createdAt']))).'</p>
			                                </div>
			                            </div>

			                            <p class="text-muted mb-4">'.$d_activities['tuo_particular'].', '.$idPeriodDate.'</p>
			                            <div class="d-flex align-items-start">

			                                <div class="flex-shrink-0 avatar-xs me-3">
			                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
			                                </div>
			                                <div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
			                                    <p class="mb-0">'.$position.'</p>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <div class="hstack gap-3">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Approve">
			                                            <a href="#" class="text-success" 
			                                            	id="Approved*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$tou_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntkarca_mtkaID.'">
			                                            	<i class="ri-thumb-up-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                        <div class="vr"></div>
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Disapprove">
			                                            <a href="#" class="text-danger" 
			                                            	id="Disapproved*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$tou_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntkarca_mtkaID.'">
			                                            	<i class="ri-thumb-down-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                        <div class="vr"></div>
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
			                                            <a href="#" class="text-info" 
			                                            	id="Cancel*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$tou_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntkarca_mtkaID.'">
			                                            	<i class="ri-delete-bin-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                    </div>
			                                </div>
			                            </div>
			                        </div>
			                    </li>

							';

						}
						
					}

				}else if($ntkarca_mtkaID == 10){


				}else{

					$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
									WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$ntka_taID'";
					$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
					$d_activities 	= mysqli_num_rows($r_activities);
					if($d_activities > 0 ){
						while($d_activities = mysqli_fetch_assoc($r_activities)) {

							$ta_empID 	= $d_activities['ta_empID'];
							$activityID = $d_activities['ta_id'];
							$position 	= "unknown";
							$comp_id 	= 0;
							$branch_id 	= 0;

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
									$comp_id 		= $d_employee['comp_id'];
									$branch_id 		= $d_employee['branch_id'];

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
			                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($d_activities['ta_approvedAt']))).'</p>
			                                </div>
			                            </div>

			                            <p class="text-muted mb-1">Particular : '.$d_activities['ta_particular'].', '.$idPeriodDate.'</p>
			                            <p class="text-danger mb-3">Reason : '.$ntkarca_particular.',<br/>Requested Last : '.$ntkarca_createdAt.'</p>
			                            <div class="d-flex align-items-start">

			                                <div class="flex-shrink-0 avatar-xs me-3">
			                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
			                                </div>
			                                <div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
			                                    <p class="mb-0">'.$position.'</p>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <div class="hstack gap-3">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="For Approval">
			                                            <a href="#" class="text-success" 
			                                            	id="Approved*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$ta_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntkarca_mtkaID.'">
			                                            	<i class="ri-thumb-up-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                        <div class="vr"></div>
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="For Disapproval">
			                                            <a href="#" class="text-danger" 
			                                            	id="Disapproved*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$ta_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntkarca_mtkaID.'">
			                                            	<i class="ri-thumb-down-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                        <div class="vr"></div>
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="For Cancellation">
			                                            <a href="#" class="text-danger" 
			                                            	id="Cancel*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$ta_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntkarca_mtkaID.'">
			                                            	<i class="ri-delete-bin-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                    </div>
			                                </div>
			                            </div>
			                        </div>
			                    </li>

							';

						}
						
					}

				}

					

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
			                        <p class="text-muted mb-0">We did not find any Employee Activities for your Approval.</p>
			                    </div>
				            </div>
				        </div>
				    </div>
                </li>

			';

		}

	}


	if($master_key === 'getPendingActivitiesModal'){

		$idActivitiesKey 	= $_POST["idActivitiesKey"];
		$idActivitiesID 	= $_POST["idActivitiesID"];
		$idActivitiesRem 	= $_POST["idActivitiesRem"];

		$q_activities 	= "SELECT * FROM timekeepingactivities as ta, 
						masterfile_timekeepingactivities as mtka 
						WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$idActivitiesID'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				$ta_empID 		= $d_activities['ta_empID'];
				$activityID 	= $d_activities['ta_id'];
				$position 		= "unknown";
				$ta_particular 	= $d_activities['ta_particular'];

				$q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_taID='$activityID' and 
								ntkarca_confirmBy='0'";
				$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				$d_notification = mysqli_num_rows($r_notification);
				if($d_notification > 0 ){
					while($d_notification = mysqli_fetch_assoc($r_notification)) {

						$ntka_taID 			= $d_notification['ntkarca_taID'];
						$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
						$ntkarca_createdAt 	= strtoupper(date('Y-M-d h:iA', strtotime($d_notification['ntkarca_createdAt'])));

					}
				}else{

					$ntka_taID 			= "Error";
					$ntkarca_particular = "Error";
					$ntkarca_createdAt 	= "Error";

				}

				// $q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$ta_empID'";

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
                            <p class="text-muted text-center mb-1">Particular : '.htmlspecialchars_decode($ta_particular, ENT_QUOTES).'</p>
		                    <p class="text-danger text-center mb-3">Reason : '.$ntkarca_particular.',<br/>Requested Last : '.$ntkarca_createdAt.'</p>
                            <div class="d-flex align-items-start">

                                <div class="flex-shrink-0 avatar-xs me-3">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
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
				

			}
			

		}

	}


	if($master_key === 'idActivityApprovedConfirmed'){

		$idActivitiesID = $_POST["idActivitiesID"];
		$ntkarca_mtkaID = $_POST["ntkarca_mtkaID"];
		$idActEmpID 	= $_POST["idActEmpID"];
		$idBranchID 	= $_POST["idBranchID"];
		$idCompanyID 	= $_POST["idCompanyID"];

		// ta_approvedBy='$hris_EmpID', ta_approvedAt='$datenowtime' 

		$q_activities  	= "UPDATE timekeepingactivities SET ta_approvedParticular='The Cancellation Request has been approved', 
						ta_approvedRemark='cancelled', ta_approvedBy='$applicant_id', ta_approvedAt='$datenowtime' WHERE ta_id='$idActivitiesID'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

		$q_actcancellation  = "UPDATE notification_timekeepingactivitiesrcancellation SET ntkarca_confirmBy='$hris_EmpID', 
							ntkarca_confirmAt='$datenowtime' WHERE ntkarca_taID='$idActivitiesID' and ntkarca_confirmBy='0'";
		$r_actcancellation 	= mysqli_query($conhris,$q_actcancellation) or die(mysql_error());

		$ntkae_serial 		= 'ntka'.substr(uniqid(), 5, 8);
		$q_notificationntae = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
							'$idActivitiesID','$ntkarca_mtkaID','$idActEmpID','RCancel','The Cancellation Request has been Approved',
							'Approved','0','0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
		$r_notificationntae = mysqli_query($conhris,$q_notificationntae) or die(mysql_error());

		echo "Successfully Approved Request Cancellation";

	}

	if($master_key === 'idActivityDisapprovedConfirmed'){

		$idActivitiesID 			= $_POST["idActivitiesID"];
		$ntkarca_mtkaID 			= $_POST["ntkarca_mtkaID"];
		$DSta_approvedParticular 	= 'The Cancellation Request has been Disapproved. '.htmlspecialchars($_POST['DSta_approvedParticular'], ENT_QUOTES);
		$idActEmpID 				= $_POST["idActEmpID"];

		// $q_activities  	= "UPDATE timekeepingactivities SET ta_approvedParticular='$DSta_approvedParticular', 
		// 				ta_approvedRemark='disapproved', ta_approvedBy='$applicant_id', ta_approvedAt='$datenowtime' WHERE ta_id='$idActivitiesID'";
		// $r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

		$q_actcancellation  = "UPDATE notification_timekeepingactivitiesrcancellation SET ntkarca_confirmBy='$hris_EmpID', 
							ntkarca_confirmAt='$datenowtime' WHERE ntkarca_taID='$idActivitiesID' and ntkarca_confirmBy='0'";
		$r_actcancellation 	= mysqli_query($conhris,$q_actcancellation) or die(mysql_error());

		$ntkae_serial 		= 'ntka'.substr(uniqid(), 5, 8);
		$q_notificationntae = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
							'$idActivitiesID','$ntkarca_mtkaID','$idActEmpID','RCancel','$DSta_approvedParticular','Disapproved','0',
							'0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
		$r_notificationntae = mysqli_query($conhris,$q_notificationntae) or die(mysql_error());

		echo "Successfully Disapproved Request Cancellation";

	}

	if($master_key === 'idActivityCancellationConfirmed'){

		$idActivitiesID 			= $_POST["idActivitiesID"];
		$ntkarca_mtkaID 			= $_POST["ntkarca_mtkaID"];
		$Cta_approvedParticular 	= 'The Cancellation Request has been Cancelled. '.htmlspecialchars($_POST['Cta_approvedParticular'], ENT_QUOTES);
		$idActEmpID 				= $_POST["idActEmpID"];

		$q_actcancellation  = "UPDATE notification_timekeepingactivitiesrcancellation SET ntkarca_confirmBy='$hris_EmpID', 
							ntkarca_confirmAt='$datenowtime' WHERE ntkarca_taID='$idActivitiesID' and ntkarca_confirmBy='0'";
		$r_actcancellation 	= mysqli_query($conhris,$q_actcancellation) or die(mysql_error());
		
		$ntkae_serial 		= 'ntka'.substr(uniqid(), 5, 8);
		$q_notificationntae = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
							'$idActivitiesID','$ntkarca_mtkaID','$idActEmpID','RCancel','$Cta_approvedParticular','Cancelled','0',
							'0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
		$r_notificationntae = mysqli_query($conhris,$q_notificationntae) or die(mysql_error());

		echo "Successfully Cancelled Request Cancellation";

	}

	include("conn_close.php");
	
 ?>