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
	$config_category = $_SESSION['config_category'];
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

				$comp_id 		= $d_company['comp_id'];

				if($config_category === "corporatemanager" 
					|| $config_category === "boardofdirector" 
						|| $config_category === "boardofdirector"){

					$q_tkActivities = "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka, 
									masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com, employmentposition as epos 
									WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_approvedRemark='approved' and 
									ta.ta_periodEnd >='$dateNow' and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id 
									and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
									and br.comp_id=com.comp_id and me.EmpID=ta.ta_empID and mpos.mpos_id=epos.epos_mposID and 
									(epos.epos_headmposID='$mpos_id' or epos.epos_deputymposID='$mpos_id') and com.comp_id='$comp_id' 
									and emps.emps_mesID='1' and me.me_mecID in (1,4) 
									order by ta.ta_periodEnd asc";

				}else{
					
					$q_tkActivities = "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka, 
									masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com, employmentposition as epos 
									WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_approvedRemark='approved' and 
									ta.ta_periodEnd >='$dateNow' and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id 
									and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
									and br.comp_id=com.comp_id and me.EmpID=ta.ta_empID and mpos.mpos_id=epos.epos_mposID and 
									(epos.epos_headmposID='$mpos_id' or epos.epos_deputymposID='$mpos_id') and com.comp_id='$comp_id' 
									and br.branch_id='$branch_id' and emps.emps_mesID='1' and me.me_mecID in (1,4) 
									order by ta.ta_periodEnd asc";
				}

				$r_tkActivities = mysqli_query($conhris,$q_tkActivities) or die(mysql_error());
				$d_tkActivities = mysqli_num_rows($r_tkActivities);
				if($d_tkActivities > 0 ){
					while($d_tkActivities = mysqli_fetch_assoc($r_tkActivities)) {

						$activityCount	= $activityCount + 1;
						$ta_id 			= $d_tkActivities['ta_id'];
						$ta_empID 		= $d_tkActivities['ta_empID'];
						$ta_remark 		= $d_tkActivities['ta_remark'];
						$ta_approvedBy 	= $d_tkActivities['ta_approvedBy'];
						$getName 		= $d_tkActivities['FName'].' '.$d_tkActivities['LName'];
						$empWStatusID 	= $d_tkActivities['me_empwsID'];
						$comp_id 		= $d_tkActivities['comp_id'];
						$branch_id 		= $d_tkActivities['branch_id'];

						if($d_tkActivities['CallSign'] === '*'){
							$CallSign 	= '';
						}else{
							$CallSign 	= ' ('.strtoupper($d_tkActivities['CallSign']).')';
						}

						$src = "http://127.0.0.1/motormate_hrms/".$d_tkActivities['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_tkActivities['me_imageLink'];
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

						$position = $d_tkActivities['mpos_particular'];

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

							<li class="list-group-item border-top border-dashed">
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
		                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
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

		if($activityCount == 0){

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Activities Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Monitoring Activities in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';



		}
			
		

		echo "*#*#*".$activityCount;


	}


	include("conn_close.php");
	
 ?>