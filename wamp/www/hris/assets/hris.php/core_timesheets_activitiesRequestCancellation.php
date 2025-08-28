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

	if($master_key === 'showlistofmasterfilependingactivities'){
		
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

				$q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' and 
								ntkarca_compID in ('$selected_id') and ntkarca_confirmBy=0";
		 	
			}

		}else if($config_category === "rohdivisionmanager"){

			$q_count = "SELECT COUNT(*) FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID'"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);

			if($d_count[0] == 1){

				$q_selectedbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $d_selectedbranch['emprb_branchID'];
					}
				}

				$selected_id = $get_branchid;

			}else{

				$get_branchid 	= '';
				$q_selectedbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $get_branchid.', '.$d_selectedbranch['emprb_branchID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' and 
							ntkarca_branchID in ('$selected_id') and ntkarca_confirmBy=0";

		}else{

			$q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' 
							and ntkarca_branchID='$user_branchID' and ntkarca_confirmBy=0";

		}

		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		$d_notification = mysqli_num_rows($r_notification);
		if($d_notification > 0 ){
			while($d_notification = mysqli_fetch_assoc($r_notification)) {

				$ntka_taID 			= $d_notification['ntkarca_taID'];
				$q_notificationntap = "UPDATE notification_timekeepingactivitiesrcancellation SET ntkarca_clickBy='$hris_EmpID', 
									ntkarca_clickAt='$datenowtime' WHERE ntkarca_taID='$ntka_taID' and ntkarca_clickBy='0' 
									and ntkarca_mposID='$user_PositionID'";
				$r_notificationntap = mysqli_query($conhris,$q_notificationntap) or die(mysql_error());
				$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
				$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
				$ntkarca_createdAt 	= strtoupper(date('M d,Y h:iA', strtotime($d_notification['ntkarca_createdAt'])));
				$ntkarca_createdBy 	= $d_notification['ntkarca_createdBy'];

				
				$q_tactivities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id='$ntkarca_mtkaID'";
				$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
				$d_tactivities 	= mysqli_num_rows($r_tactivities);
				if($d_tactivities > 0 ){
					while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
						$mtka_particular = strtoupper($d_tactivities['mtka_particular']);
					}
				}else{
					$mtka_particular = "ERROR";
				}

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 and 
							me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and EmpID='$ntkarca_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {
						$lastname 	= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
						$firstname 	= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
						$middlename = htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
						if($middlename === ""){
							$employeeName = $firstname.' '.$lastname;
						}else{
							$employeeName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
						}
						$employeeName 	= str_replace("-", " - ", $employeeName);
						$employeeName 	= str_replace(" - ", "-", $employeeName);
						$me_empwsID 	= $d_employee['me_empwsID'];
						$comp_id 		= $d_employee['comp_id'];
						$branch_id 		= $d_employee['branch_id'];

						$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$branch_id'";
						$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
						$d_company 	= mysqli_num_rows($r_company);
						if($d_company > 0 ){
							while($d_company = mysqli_fetch_assoc($r_company)){
								$branchname = $d_company['branch_name'];
								$compname 	= $d_company['comp_name'];
							}
						}else{
							$branchname = "UNKNOWN";
							$compname 	= "UNKNOWN";
						}

						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}
						$positionName = strtoupper($d_employee['mpos_particular']);
					}
				}


				if($ntkarca_mtkaID == 21 || $ntkarca_mtkaID == 22){

					$q_mactivities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$ntka_taID'";
					$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());
					$d_mactivities 	= mysqli_num_rows($r_mactivities);
					if($d_mactivities > 0 ){
						while($d_mactivities = mysqli_fetch_assoc($r_mactivities)) {
							$EmpID 					= $d_mactivities['tou_empID'];
							$filingActivityID 		= $d_mactivities['tou_id'];
							$activitytparticular 	= $d_mactivities['tuo_particular'];
							$activityperiodStart 	= date("h:i A", strtotime($d_mactivities['tuo_periodStartTime']));
							$activityperiodEnd 		= date("h:i A", strtotime($d_mactivities['tuo_periodEndTime']));
							$activityperiodDate 	= date('Y-m-d', strtotime($d_mactivities['tuo_periodStartDate']));
			                $totalconsume 			= $d_mactivities['tuo_consume'].'HRs';
							$idPeriodDate 			= strtoupper(date("M d, Y", strtotime($d_mactivities['tuo_periodStartDate'])))
	                								.', '.$activityperiodStart.' - '.$activityperiodEnd;
			                $activitycreated 		= date('M d, Y h:iA', strtotime($d_mactivities['tuo_createdAt']));
							$activityparticular 	= 'Particular: '.htmlspecialchars_decode($activitytparticular, ENT_QUOTES).', <b class="text-dark">'.
													$idPeriodDate.', *'.$totalconsume.'</b>';
							$filingActivityType 	= $d_mactivities['tuo_remark'];
							$trackingcount 			= 0;
						}
					}

				}else if($ntkarca_mtkaID == 10){

					$q_mactivities 	= "SELECT * FROM timekeepingtracking WHERE tktr_id='$ntka_taID'";
					$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());
					$d_mactivities 	= mysqli_num_rows($r_mactivities);
					if($d_mactivities > 0 ){
						while($d_mactivities = mysqli_fetch_assoc($r_mactivities)) {
							$tktr_mtkthID 	= $d_mactivities['tktr_mtkthID'];
							$q_mtktheader 	= "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID'";
							$r_mtktheader 	= mysqli_query($conhris,$q_mtktheader) or die(mysql_error());
							$d_mtktheader 	= mysqli_num_rows($r_mtktheader);
							if($d_mtktheader > 0 ){
								while($d_mtktheader = mysqli_fetch_assoc($r_mtktheader)) {
									$trackingcount 	= $d_mtktheader['mtkth_attlog'];
									if($trackingcount == 0){
										$attlogresult = "No Attlog";
									}else{
										$attlogresult = $trackingcount." Attlog";
									}
									$mtkth_particular 	= strtoupper($d_mtktheader['mtkth_particular']).' *'.$attlogresult.'*';
								}
							}else{
								$mtkth_particular 	= "Unknown";
								$trackingcount 		= 0;
							}

							date_default_timezone_set("Asia/Manila");
							$activityperiodDate 	= strtoupper(date('Y-m-d', strtotime($d_mactivities["tktr_periodDate"])));
							$activityperiodStart 	= strtoupper(date('H:i:s', strtotime($d_mactivities["tktr_startTime"])));
							$activityperiodEnd 		= strtoupper(date('H:i:s', strtotime($d_mactivities["tktr_endTime"])));

							$datetime_1 	= date('Y-m-d H:i:s', strtotime($activityperiodDate.' '.$activityperiodStart));
							$datetime_2 	= date('Y-m-d H:i:s', strtotime($activityperiodDate.' '.$activityperiodEnd));
							 
							$start_datetime 	= new DateTime($datetime_1); 
							$diff 				= $start_datetime->diff(new DateTime($datetime_2));
							$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);

							$tktr_periodDate 	= strtoupper(date("M d, Y", strtotime($d_mactivities['tktr_periodDate'])));
							$tktr_startTime 	= date('h:iA',strtotime($d_mactivities['tktr_startTime']));
							$tktr_endTime 		= date('h:iA',strtotime($d_mactivities['tktr_endTime']));

							if($trackingcount == 0){
								$timeparticular = "";
								$totalconsume 	= "";
							}else if($trackingcount == 1){
								$timeparticular = ', '.$tktr_startTime;
								$totalconsume 	= "";
							}else if($trackingcount == 2){
								$timeparticular = ', '.$tktr_startTime.' - '.$tktr_endTime;
								$totalconsume 	= number_format($tempTotalConsume,2).'HRs';
							}

							$EmpID 					= $d_mactivities['tktr_empID'];
							$filingActivityID 		= $d_mactivities['tktr_id'];
							$activitytparticular 	= $d_mactivities['tktr_particular'];
							$activitycreated 		= date('M d, Y h:iA', strtotime($d_mactivities['tktr_createdAt']));
							$activityparticular 	= 'Particular: '.$mtkth_particular.', '.htmlspecialchars_decode($activitytparticular, ENT_QUOTES).', 
													<b class="text-dark">'.$tktr_periodDate.''.$timeparticular.', *'.$totalconsume.'</b>';
							$filingActivityType 	= $d_mactivities['tktr_remark'];
						}
					}

				}else{

					$q_mactivities 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$ntka_taID'";
					$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());
					$d_mactivities 	= mysqli_num_rows($r_mactivities);
					if($d_mactivities > 0 ){
						while($d_mactivities = mysqli_fetch_assoc($r_mactivities)) {

							$EmpID 				= $d_mactivities['ta_empID'];
							$filingActivityID 	= $d_mactivities['ta_id'];
							$ta_particular 		= $d_mactivities['ta_particular'];

							if($d_mactivities['ta_periodDays'] == 0.5){
								$totalconsume 	= "HALF DAY";
							}else if($d_mactivities['ta_periodDays'] == 1.0){
								$totalconsume 	= $d_mactivities['ta_periodDays'].' DAY';
							}else{
								$totalconsume 	= $d_mactivities['ta_periodDays'].' DAYs';
							}

							if($d_mactivities['ta_periodStart'] === $d_mactivities['ta_periodEnd']){
			                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_mactivities['ta_periodStart'])));
			                }else{
			                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_mactivities['ta_periodStart'])))
			                					.' - '.strtoupper(date("M d, Y", strtotime($d_mactivities['ta_periodEnd'])));
			                }
			                $activityperiodStart 	= date("Y-m-d", strtotime($d_mactivities['ta_periodStart']));
							$activityperiodEnd 		= date("Y-m-d", strtotime($d_mactivities['ta_periodEnd']));
							$activityperiodDate 	= date('Y-m-d', strtotime($d_mactivities['ta_periodEnd']));

			                $activitytparticular 	= $d_mactivities['ta_particular'];
			                $activitycreated 		= date('M d, Y h:iA', strtotime($d_mactivities['ta_createdAt']));
							$activityparticular 	= 'Particular: '.htmlspecialchars_decode($activitytparticular, ENT_QUOTES).', <b class="text-dark">'.
													$idPeriodDate.', *'.$totalconsume.'</b>';
							$filingActivityType 	= $d_mactivities['ta_remark'];

						}
						
					}

				}

				echo '
					<li class="list-group-item border-bottom border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-primary bg-gradient mb-2"><i class="mdi mdi-star"></i>'.strtoupper($mtka_particular).'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-muted fs-sm"><b class="text-dark">FILED: '.strtoupper($ntkarca_createdAt).'</b></p>
                                </div>
                            </div>
                            <p class="card-text mb-2">'.$activityparticular.'</p>
                            <p class="text-danger mb-2">Request Reason: '.$ntkarca_particular.'</p>

                            <div class="d-flex align-items-start">
								<div class="flex-shrink-0 avatar-xs me-1">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
                                </div>
                                <div class="flex-grow-1 text-muted">
                                    <h6 class="card-text mb-0">'.strtoupper($employeeName).'</h6>
                                    <p class="mb-0">'.$positionName.', <b class="text-dark">'.$compname.' '.$branchname.'</b></p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">
                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="For Approval">
                                            <a href="#" class="text-success" 
                                            	id="Approved*+*+*'.
                                            	$filingActivityID.'*+*+*'.
                                            	$filingActivityType.'*+*+*'.
                                            	$EmpID.'*+*+*'.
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
                                            	$filingActivityID.'*+*+*'.
                                            	$filingActivityType.'*+*+*'.
                                            	$EmpID.'*+*+*'.
                                            	$comp_id.'*+*+*'.
                                            	$branch_id.'*+*+*'.
                                            	$ntkarca_mtkaID.'">
                                            	<i class="ri-thumb-down-line align-bottom me-1"></i>
                                            </a>
                                        </div>
                                    </div>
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
                                	<div class="text-center p-5">
			                            <div class="ri-search-eye-line text-primary display-5" role="status">
			                                <span class="visually-hidden disable-5">Loading...</span>
			                            </div>
			                            <div class="mt-2">
			                                <h5 class="mt-2" id="searchresultName">" Hooray! "</h5>
                                        	<p class="text-muted mb-0">We did not find any pending for Approval.</p>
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




	if($master_key === 'showapprovingactivitiesdetails'){

		$comp_id 			= 0;
		$branch_id 			= 0;
		$filingActivityID 	= $_POST["filingActivityID"];
		$filingEmpID 		= $_POST["filingEmpID"];
		$ntka_mtkaID 		= $_POST["ntkarca_mtkaID"];

		$q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
        				ntkarca_taID='$filingActivityID' and ntkarca_mtkaID='$ntka_mtkaID' limit 0,1";
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		$d_notification = mysqli_num_rows($r_notification);
		if($d_notification > 0 ){
			while($d_notification = mysqli_fetch_assoc($r_notification)) {

				$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
				$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
				$ntkarca_createdAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_notification['ntkarca_createdAt'])));
			}
		}

		$q_tactivities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id='$ntka_mtkaID'";
		$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
		$d_tactivities 	= mysqli_num_rows($r_tactivities);
		if($d_tactivities > 0 ){
			while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
				$mtka_particular = strtoupper($d_tactivities['mtka_particular']);
			}
		}else{
			$mtka_particular = "ERROR";
		}

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
					br.comp_id=com.comp_id and EmpID='$filingEmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {
				$lastname 	= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$firstname 	= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$middlename = htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				if($middlename === ""){
					$employeeName = $firstname.' '.$lastname;
				}else{
					$employeeName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
				}
				$employeeName 	= str_replace("-", " - ", $employeeName);
				$employeeName 	= str_replace(" - ", "-", $employeeName);
				$me_empwsID 	= $d_employee['me_empwsID'];
				$comp_id 		= $d_employee['comp_id'];
				$branch_id 		= $d_employee['branch_id'];
				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}
				$positionName = strtoupper($d_employee['mpos_particular']);
			}
		}

		if($ntka_mtkaID == 21 || $ntka_mtkaID == 22){

			$q_mactivities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$filingActivityID'";
			$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());
			$d_mactivities 	= mysqli_num_rows($r_mactivities);
			if($d_mactivities > 0 ){
				while($d_mactivities = mysqli_fetch_assoc($r_mactivities)) {

					$tuo_particular 		= $d_mactivities['tuo_particular'];
					$tuo_periodStartDate 	= $d_mactivities['tuo_periodStartDate'];
					$tuo_periodStartTime 	= date("h:iA", strtotime($d_mactivities['tuo_periodStartTime']));
					$tuo_periodEndTime 		= date("h:iA", strtotime($d_mactivities['tuo_periodEndTime']));
					$totalconsume 			= $d_mactivities['tuo_consume'].' HRs';
					$idPeriodDate 			= strtoupper(date("M d, Y", strtotime($tuo_periodStartDate)))
	                						.', '.$tuo_periodStartTime.' - '.$tuo_periodEndTime;
					$activitycreated 		= date('M d, Y h:iA', strtotime($d_mactivities['tuo_createdAt']));
					$activityparticular 	= 'Particular: '.htmlspecialchars_decode($tuo_particular, ENT_QUOTES).'<br/>Notation: <b class="text-dark">'.
											$idPeriodDate.'</b>';
				}
				
			}

		}else if($ntka_mtkaID == 10){

			$q_activities 	= "SELECT * FROM timekeepingtracking WHERE tktr_id='$filingActivityID'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$tktr_mtkthID 	= $d_activities['tktr_mtkthID'];
					$q_mtktheader 	= "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID'";
					$r_mtktheader 	= mysqli_query($conhris,$q_mtktheader) or die(mysql_error());
					$d_mtktheader 	= mysqli_num_rows($r_mtktheader);
					if($d_mtktheader > 0 ){
						while($d_mtktheader = mysqli_fetch_assoc($r_mtktheader)) {
							$mtkth_attlog 		= $d_mtktheader['mtkth_attlog'];
							if($mtkth_attlog == 0){
								$attlogresult = "No Attlog";
							}else{
								$attlogresult = $mtkth_attlog." Attlog";
							}
							$mtkth_particular 	= strtoupper($d_mtktheader['mtkth_particular']).' * '.$attlogresult;
						}
					}else{
						$mtkth_particular 	= "Unknown";
						$mtkth_attlog 		= 0;
					}

					date_default_timezone_set("Asia/Manila");
					$ttperiodDate 	= strtoupper(date('Y-m-d', strtotime($d_activities["tktr_periodDate"])));
					$ttperiodstart 	= strtoupper(date('H:i:s', strtotime($d_activities["tktr_startTime"])));
					$ttperiodend 	= strtoupper(date('H:i:s', strtotime($d_activities["tktr_endTime"])));

					$datetime_1 	= date('Y-m-d H:i:s', strtotime($ttperiodDate.' '.$ttperiodstart));
					$datetime_2 	= date('Y-m-d H:i:s', strtotime($ttperiodDate.' '.$ttperiodend));
					 
					$start_datetime 	= new DateTime($datetime_1); 
					$diff 				= $start_datetime->diff(new DateTime($datetime_2));
					$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);

					$tktr_periodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tktr_periodDate'])));
					$tktr_startTime 	= date('h:iA',strtotime($d_activities['tktr_startTime']));
					$tktr_endTime 		= date('h:iA',strtotime($d_activities['tktr_endTime']));

					if($mtkth_attlog == 0){
						$timeparticular = "";
						$totalconsume 	= "";
					}else if($mtkth_attlog == 1){
						$timeparticular = ', '.$tktr_startTime;
						$totalconsume 	= "";
					}else if($mtkth_attlog == 2){
						$timeparticular = ', '.$tktr_startTime.' - '.$tktr_endTime;
						$totalconsume 	= number_format($tempTotalConsume,2).' HRs';
					}
					$activityparticular = 'Category: '.$mtkth_particular.'<br/>Particular: <b class="text-dark">'.
										htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).'</b><br/>
										Notation: <b class="text-dark">'.$tktr_periodDate.''.$timeparticular.'</b>';
					$activitycreated 	= date("M d, Y h:iA", strtotime($d_activities['tktr_createdAt']));
					

				}
			}

		}else{

			$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$filingActivityID'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					if($d_activities['ta_periodDays'] == 0.5){
						$totalconsume 	= "HALF DAY";
					}else if($d_activities['ta_periodDays'] == 1.0){
						$totalconsume 	= $d_activities['ta_periodDays'].' DAY';
					}else{
						$totalconsume 	= $d_activities['ta_periodDays'].' DAYs';
					}

					if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){
	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])));
	                }else{
	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])))
	                					.' - '.strtoupper(date("M d, Y", strtotime($d_activities['ta_periodEnd'])));
	                }
	                $activitycreated 	= date('M d, Y h:iA', strtotime($d_activities['ta_createdAt']));
					$activityparticular = 'Particular: '.htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES).'<br/>Notation: <b class="text-dark">'.
										$idPeriodDate.'</b>';

				}
			}

		}

		echo '

			<li class="list-group-item border-top border-bottom border-dashed">
                <div>
                    <div class="d-flex align-items-start">
                        <div class="flex-grow-1">
                            <div class="badge bg-primary bg-gradient mb-2"><i class="mdi mdi-star"></i>'.$mtka_particular.'</div>
                        </div>
                        <div class="flex-shrink-0">
                            <p class="text-muted fs-sm"><b class="text-dark">FILED: '.strtoupper($ntkarca_createdAt).'</b></p>
                        </div>
                    </div>
                    <p class="card-text mb-3">'.$activityparticular.'</p>
                    <p class="text-center text-danger mb-3">Request Reason: '.$ntkarca_particular.'</p>
                   	<div class="d-flex align-items-start">
                        <div class="flex-shrink-0 avatar-xs me-1">
                            <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="card-text mb-0">'.strtoupper($employeeName).'</h6>
                            <p class="text-dark mb-0">'.$positionName.'</p>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="hstack gap-3">
                                <div data-bs-toggle="tooltip" data-bs-placement="top" title="Number of Days">
                                    <a href="#" class="text-dark">'.$totalconsume.'</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </li>

		';

	}


	if($master_key === 'modalapprovingactivitiesconfirmation'){

		$filingActivityID 	= $_POST["filingActivityID"];
		$ntkarca_mtkaID 	= $_POST["ntkarca_mtkaID"];
		$filingEmpID 		= $_POST["filingEmpID"];
		$idBranchID 		= $_POST["idBranchID"];
		$idCompanyID 		= $_POST["idCompanyID"];

		if($ntkarca_mtkaID == 21 || $ntkarca_mtkaID == 22){

			$q_upmactivities  	= "UPDATE timekeepingoverundertime SET tuo_approvedParticular='The Cancellation Request has been approved', 
								tuo_approvedRemark='cancelled', tuo_postedRemark='cancelled', tuo_approvedBy='$applicant_id', 
								tuo_approvedAt='$datenowtime' WHERE tou_id='$filingActivityID'";
			$r_upmactivities 	= mysqli_query($conhris,$q_upmactivities) or die(mysql_error());

		}else if($ntkarca_mtkaID == 10){

			$q_upmactivities  	= "UPDATE timekeepingtracking SET tktr_approvedParticular='The Cancellation Request has been approved', 
								tktr_approvedRemark='cancelled', tktr_hrRemarks='cancelled', tktr_approvedBy='$applicant_id', 
								tktr_approvedAt='$datenowtime' WHERE tktr_id='$filingActivityID'";
			$r_upmactivities 	= mysqli_query($conhris,$q_upmactivities) or die(mysql_error());

			$q_tkeepingcurrent 	= "UPDATE timekeepingcurrent SET tk_status='inactive', tk_modifiedAt='$datenowtime', tk_modifiedBy='$hris_EmpID' WHERE 
								tk_emp_id='$filingEmpID' and tk_linkid='$filingActivityID' and tk_remarks='tracking'";
			$r_tkeepingcurrent 	= mysqli_query($conhris,$q_tkeepingcurrent) or die(mysql_error());

		}else{

			$q_upmactivities  	= "UPDATE timekeepingactivities SET ta_approvedParticular='The Cancellation Request has been approved', 
								ta_approvedRemark='cancelled', hr_remark='cancelled', ta_approvedBy='$applicant_id', ta_approvedAt='$datenowtime' 
								WHERE ta_id='$filingActivityID'";
			$r_upmactivities 	= mysqli_query($conhris,$q_upmactivities) or die(mysql_error());

		}
		
		$q_actcancellation  = "UPDATE notification_timekeepingactivitiesrcancellation SET ntkarca_confirmBy='$hris_EmpID', 
							ntkarca_confirmAt='$datenowtime' WHERE ntkarca_taID='$filingActivityID' and ntkarca_confirmBy='0'";
		$r_actcancellation 	= mysqli_query($conhris,$q_actcancellation) or die(mysql_error());

		$ntkae_serial 		= 'ntka'.substr(uniqid(), 5, 8);
		$q_notificationntae = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial','$filingActivityID','$ntkarca_mtkaID',
							'$filingEmpID','RCancel','The Cancellation Request has been Approved','Approved','0','0000-00-00 00:00:00','$hris_EmpID',
							'$datenowtime')";
		$r_notificationntae = mysqli_query($conhris,$q_notificationntae) or die(mysql_error());

		echo "Successfully Approved Request Cancellation";

	}

	if($master_key === 'modaldisapprovingactivitiesConfirmationSave'){

		$filingActivityID 	= $_POST["filingActivityID"];
		$ntkarca_mtkaID 	= $_POST["ntkarca_mtkaID"];
		$dapproveparticular = 'The Cancellation Request has been Disapproved. '.htmlspecialchars($_POST['dapproveparticular'], ENT_QUOTES);
		$filingEmpID 		= $_POST["filingEmpID"];
		$q_actcancellation  = "UPDATE notification_timekeepingactivitiesrcancellation SET ntkarca_confirmBy='$hris_EmpID', 
							ntkarca_confirmAt='$datenowtime' WHERE ntkarca_taID='$filingActivityID' and ntkarca_confirmBy='0'";
		$r_actcancellation 	= mysqli_query($conhris,$q_actcancellation) or die(mysql_error());

		$ntkae_serial 		= 'ntka'.substr(uniqid(), 5, 8);
		$q_notificationntae = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial','$filingActivityID','$ntkarca_mtkaID',
							'$filingEmpID','RCancel','$dapproveparticular','Disapproved','0','0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
		$r_notificationntae = mysqli_query($conhris,$q_notificationntae) or die(mysql_error());

		echo "Successfully Disapproved Request Cancellation";

	}

	// if($master_key === 'idActivityCancellationConfirmed'){

	// 	$filingActivityID 			= $_POST["filingActivityID"];
	// 	$ntkarca_mtkaID 			= $_POST["ntkarca_mtkaID"];
	// 	$Cta_approvedParticular 	= 'The Cancellation Request has been Cancelled. '.htmlspecialchars($_POST['Cta_approvedParticular'], ENT_QUOTES);
	// 	$filingEmpID 				= $_POST["filingEmpID"];

	// 	$q_actcancellation  = "UPDATE notification_timekeepingactivitiesrcancellation SET ntkarca_confirmBy='$hris_EmpID', 
	// 						ntkarca_confirmAt='$datenowtime' WHERE ntkarca_taID='$filingActivityID' and ntkarca_confirmBy='0'";
	// 	$r_actcancellation 	= mysqli_query($conhris,$q_actcancellation) or die(mysql_error());
		
	// 	$ntkae_serial 		= 'ntka'.substr(uniqid(), 5, 8);
	// 	$q_notificationntae = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
	// 						'$filingActivityID','$ntkarca_mtkaID','$filingEmpID','RCancel','$Cta_approvedParticular','Cancelled','0',
	// 						'0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
	// 	$r_notificationntae = mysqli_query($conhris,$q_notificationntae) or die(mysql_error());

	// 	echo "Successfully Cancelled Request Cancellation";

	// }

	include("conn_close.php");
	
 ?>