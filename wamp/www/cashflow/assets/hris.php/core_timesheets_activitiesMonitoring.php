<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime 	= date('Y/m/d H:i:s');
	$date_now 		= date('Y/m/d');
	$dateNow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$hris_category 	= $_SESSION['config_category'];
	$hris_image 	= $_SESSION['hris_image'];
	$hris_position 	= $_SESSION['hris_position'];
	$comp_id 		= $_SESSION['company_id'];
	$branch_id 		= $_SESSION['branch_id'];
	$mpos_id 		= $_SESSION['user_PositionID'];
	$hris_fullname 	= ucwords(strtolower($_SESSION['hris_fullname']));

	if($master_key === 'getActiveActivities'){

		$activityCount 	= 0;

		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";
			
		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE confr_hrisid='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['confr_request'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['confr_request'];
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

				$comp_id 		= $d_company['comp_id'];
				$q_tkActivities = "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
								WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_periodEnd >= '$dateNow' order by ta.ta_periodEnd asc";
				$r_tkActivities = mysqli_query($conhris,$q_tkActivities) or die(mysql_error());
				$d_tkActivities = mysqli_num_rows($r_tkActivities);
				if($d_tkActivities > 0 ){
					while($d_tkActivities = mysqli_fetch_assoc($r_tkActivities)) {

						$ta_id 			= $d_tkActivities['ta_id'];
						$ta_empID 		= $d_tkActivities['ta_empID'];
						$ta_remark 		= $d_tkActivities['ta_remark'];
						$ta_approvedBy 	= $d_tkActivities['ta_approvedBy'];

						$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
									masterfile_position as mpos, employmentstatus as emps, branch as br, 
									company as com, employmentposition as epos WHERE me.me_empsID=emps.emps_id and 
									me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
									br.comp_id=com.comp_id and EmpID='$ta_empID' and mpos.mpos_id=epos.epos_mposID and 
									(epos.epos_headmposID='$mpos_id' or epos.epos_deputymposID='$mpos_id') and com.comp_id='$comp_id'";
						$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
						$d_employee = mysqli_num_rows($r_employee);
						if($d_employee > 0 ){
							while($d_employee = mysqli_fetch_assoc($r_employee)) {

								$activityCount	= $activityCount + 1;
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

								$q_empAprID = "SELECT * FROM masterfile_employee WHERE me_appID='$ta_approvedBy'";
								$r_empAprID = mysqli_query($conhris,$q_empAprID) or die(mysql_error());
								$d_empAprID = mysqli_num_rows($r_empAprID);
								if($d_empAprID > 0 ){
									while($d_empAprID = mysqli_fetch_assoc($r_empAprID)) {

										$getNameAprID 	= $d_empAprID['FName'].' '.$d_empAprID['LName'];
										if($d_empAprID['CallSign'] === '*'){
											$CallSign 	= '';
										}else{
											$CallSign 	= ' ('.strtoupper($d_empAprID['CallSign']).')';
										}

										$src = "http://127.0.0.1/motormate_hrms/".$d_empAprID['me_imageLink'];
										if (@getimagesize($src)) {
											$imagesourceAprID = "../../motormate_hrms/".$d_empAprID['me_imageLink'];
										}else{
											$imagesourceAprID = "../../motormate_hrms/dist/img/temp.png";
										}

									}
								}

								$position = $d_employee['mpos_particular'];

								if($d_tkActivities['ta_periodDays'] == 0.5){
									$numofdays = "Half Day";
								}else{
									$numofdays = $d_tkActivities['ta_periodDays'].' Days';
								}

								if($d_tkActivities['ta_periodStart'] === $d_tkActivities['ta_periodEnd']){

				                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_tkActivities['ta_periodStart'])))
				                					.' ('.$numofdays.')';

				                }else{

				                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_tkActivities['ta_periodStart'])))
				                					.' • '.strtoupper(date("YMd", strtotime($d_tkActivities['ta_periodEnd'])))
				                					.' ('.$numofdays.')';
				                }

				                $mtka_particular 	= $d_tkActivities['mtka_particular'];
								$mtka_type 			= $d_tkActivities['mtka_type'];
								if($mtka_type === "approvedwithpay" || $mtka_type === "withadditional"){
									$mtkacolor 	= "success";
								}else if($mtka_type === "approvedwithoutpay" || $mtka_type === "withdeduction"){
									$mtkacolor 	= "danger";
								}else if($mtka_type === "bothwithandwithout"){
									$mtkacolor 	= "info";
								}else{
									$mtkacolor 	= "warning";
								}

								$q_rcancelCount = "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE 
												ntkarca_taID='$ta_id' and ntkarca_confirmBy=0"; 
								$r_rcancelCount = mysqli_query($conhris,$q_rcancelCount) or die(mysql_error());
								$d_rcancelCount = mysqli_fetch_row($r_rcancelCount);

								echo '

									<li class="list-group-item border-bottom border-top border-dashed">
				                        <div>
				                            <div class="d-flex align-items-start">
				                                <div class="flex-grow-1">
				                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_tkActivities['mtka_particular']).'</div>
				                                </div>
				                                <div class="flex-shrink-0">
				                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($d_tkActivities['ta_createdAt']))).'</p>
				                                </div>
				                            </div>

				                            <p class="text-muted mb-4">'.$d_tkActivities['ta_particular'].', '.$idPeriodDate.'</p>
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
				                                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_tkActivities['mtka_particular']).'">
				                                            <a href="#" class="text-success" 
				                                            	id="Print*+*+*'.
				                                            	$ta_id.'*+*+*'.
				                                            	$mtka_type.'*+*+*'.
				                                            	$ta_empID.'*+*+*'.
				                                            	$comp_id.'*+*+*'.
				                                            	$branch_id.'">
				                                            	<i class="ri-printer-line align-bottom me-1"></i> PRINT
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
		}

		echo "*#*#*".$activityCount;


	}


	include("conn_close.php");
	
 ?>