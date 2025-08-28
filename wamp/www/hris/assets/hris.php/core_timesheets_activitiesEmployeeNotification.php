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
	$hris_category 	= $_SESSION['config_category'];
	$hris_image 	= $_SESSION['hris_image'];
	$hris_fullname 	= ucwords(strtolower($_SESSION['hris_fullname']));
	$user_branchID 	= $_SESSION['branch_id'];
	$user_PositionID 	= $_SESSION['user_PositionID'];

	if($master_key === 'showlistofnotificationsnotation'){

		$q_notification = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE ntkae_empID='$hris_EmpID' and ntkae_clickBy=0 order by ntkae_createdAt desc";
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		$d_notification = mysqli_num_rows($r_notification);
		if($d_notification > 0 ){
			while($d_notification = mysqli_fetch_assoc($r_notification)) {

				$ntkae_particular 	= htmlspecialchars_decode($d_notification['ntkae_particular'], ENT_QUOTES);
				$ntkae_createdAt 	= strtoupper(date("M d, Y h:iA", strtotime($d_notification['ntkae_createdAt'])));
				$ntkae_createdBy 	= $d_notification['ntkae_createdBy'];
				$ntkae_status 		= strtoupper($d_notification['ntkae_status']);
				$ntkae_taID 		= $d_notification['ntkae_taID'];
				$ntkae_mtkaID 		= $d_notification['ntkae_mtkaID'];
				$ntkae_id 			= $d_notification['ntkae_id'];
				$ntkae_notation 	= $d_notification['ntkae_notation'];

				$q_tactivities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id='$ntkae_mtkaID'";
				$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
				$d_tactivities 	= mysqli_num_rows($r_tactivities);
				if($d_tactivities > 0 ){
					while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
						$mtka_particular = strtoupper($d_tactivities['mtka_particular']);
					}
				}else{
					$mtka_particular = "ERROR";
				}

				if($ntkae_status === "DISAPPROVED"){         
                    $textcolor = "danger";
                }else if($ntkae_status === "CANCELLED"){
                    $textcolor = "danger";
                }else{
                	$textcolor = "success";
                }

                $q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$ntkae_createdBy'";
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
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}
					}
				}

				if($ntkae_notation === "FResponse"){

					if($ntkae_mtkaID == 21 || $ntkae_mtkaID == 22){

						$q_mactivities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$ntkae_taID'";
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

					}else if($ntkae_mtkaID == 20){
						// suspension here 
					}else if($ntkae_mtkaID == 10){

						$q_mactivities 	= "SELECT * FROM timekeepingtracking WHERE tktr_id='$ntkae_taID'";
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

						$q_mactivities 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$ntkae_taID'";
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
								$trackingcount 			= 0;
							}
						}

					}

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$textcolor.' bg-gradient mb-2"><i class="ri-article-line align-bottom"></i> '.strtoupper($mtka_particular).'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm"><b class="text-dark">'.$ntkae_status.': '.strtoupper($ntkae_createdAt).'</b></p>
	                                </div>
	                            </div>
	                            <p class="card-text mb-2">'.$activityparticular.'</p>
	                            <p class="text-'.$textcolor.' mb-0">Response : '.strtoupper($ntkae_particular).'</p>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-shrink-0 avatar-xs me-1"></div>
	                                <div class="flex-grow-1 text-muted"></div>
                                	<div class="flex-shrink-0">
	                                    <div class="hstack gap-1">
			                                <div class="chat-user-img flex-shrink-0 me-1">
				                                <div class="avatar-xs">
										            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="">
										                <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
										            </div>
				                                </div>
				                            </div>
			                                <div class="flex-grow-1 text-muted">
			                                    <h6 class="card-text mb-0">'.strtoupper($employeeName).'</h6>
			                                    <p class="mb-0 text-muted">Authorized By</p>
			                                </div>
	                                    </div>
	                                </div>
		                       	</div>

	                        </div>
	                    </li>

					';


				}else if($ntkae_notation === "RCancel"){

					$q_rCancel 	= "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_taID='$ntkae_taID'";
					$r_rCancel 	= mysqli_query($conhris,$q_rCancel) or die(mysql_error());
					$d_rCancel 	= mysqli_num_rows($r_rCancel);
					if($d_rCancel > 0 ){
						while($d_rCancel = mysqli_fetch_assoc($r_rCancel)) {

							$ntkarca_particular = htmlspecialchars_decode($d_rCancel['ntkarca_particular'], ENT_QUOTES);
							$ntkarca_createdAt 	= strtoupper(date("M d, Y h:iA", strtotime($d_rCancel['ntkarca_createdAt'])));
							$ntkarca_mtkaID 	= $d_rCancel['ntkarca_mtkaID'];
						}
					}else{

						$ntkarca_particular = "Error";
						$ntkarca_createdAt 	= "Error";
						$ntkarca_mtkaID 	= 0;

					}


					if($ntkae_mtkaID == 21 || $ntkae_mtkaID == 22){

						$q_mactivities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$ntkae_taID'";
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

					}else if($ntkae_mtkaID == 20){

						// suspension here 

					}else if($ntkae_mtkaID == 10){

						$q_mactivities 	= "SELECT * FROM timekeepingtracking WHERE tktr_id='$ntkae_taID'";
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

						$q_mactivities 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$ntkae_taID'";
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
								$trackingcount 			= 0;
							}
						}

						$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
										WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$ntkae_taID'";
						$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
						$d_activities 	= mysqli_num_rows($r_activities);
						if($d_activities > 0 ){
							while($d_activities = mysqli_fetch_assoc($r_activities)) {

								$ta_empID 	= $d_activities['ta_empID'];
								$activityID = $d_activities['ta_id'];

								if($d_activities['ta_periodDays'] == 0.5){
									$numofdays = "Half Day";
								}else{
									$numofdays = $d_activities['ta_periodDays'].' Days';
								}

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

								$ta_createdAt 	= strtoupper(date("M d, Y h:iA", strtotime($d_activities['ta_createdAt'])));
								$ta_approvedAt 	= strtoupper(date("M d, Y h:iA", strtotime($d_activities['ta_approvedAt'])));
								$ta_approvedBy 	= $d_activities['ta_approvedBy'];

								$q_memployeeApprove = "SELECT * FROM masterfile_employee WHERE EmpID='$ntkae_createdBy'";
								$r_memployeeApprove = mysqli_query($conhris,$q_memployeeApprove) or die(mysql_error());
								$d_memployeeApprove = mysqli_num_rows($r_memployeeApprove);
								if($d_memployeeApprove > 0 ){
									while($d_memployeeApprove = mysqli_fetch_assoc($r_memployeeApprove)) {

										$memployeeApprove 	= $d_memployeeApprove['FName'].' '.$d_memployeeApprove['LName'];
										if($d_memployeeApprove['CallSign'] === '*'){
											$CallSign 	= '';
										}else{
											$CallSign 	= ' ('.strtoupper($d_memployeeApprove['CallSign']).')';
										}

										$src = "http://127.0.0.1/motormate_hrms/".$d_memployeeApprove['me_imageLink'];
										if (@getimagesize($src)) {
											$imagesourceApprove = "../../motormate_hrms/".$d_memployeeApprove['me_imageLink'];
										}else{
											$imagesourceApprove = "../../motormate_hrms/dist/img/temp.png";
										}

									}
								}

							}
							
						}

					}

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$textcolor.' bg-gradient mb-2"><i class="ri-article-line align-bottom"></i> '.strtoupper($mtka_particular).'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm"><b class="text-dark">'.$ntkae_status.': '.strtoupper($ntkae_createdAt).'</b></p>
	                                </div>
	                            </div>
	                            <p class="card-text mb-2">'.$activityparticular.'</p>
	                            <p class="text-danger mb-2">Reason Request : '.$ntkarca_particular.',<br/>Requested Last : '.$ntkarca_createdAt.'</p>
	                            <p class="text-'.$textcolor.' mb-0">Response : '.strtoupper($ntkae_particular).', last '.$ntkae_createdAt.'</p>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-shrink-0 avatar-xs me-1"></div>
	                                <div class="flex-grow-1 text-muted"></div>
                                	<div class="flex-shrink-0">
	                                    <div class="hstack gap-1">
			                                <div class="chat-user-img flex-shrink-0 me-1">
				                                <div class="avatar-xs">
										            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="">
										                <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
										            </div>
				                                </div>
				                            </div>
			                                <div class="flex-grow-1 text-muted">
			                                    <h6 class="card-text mb-0">'.strtoupper($employeeName).'</h6>
			                                    <p class="mb-0 text-muted">Authorized By</p>
			                                </div>
	                                    </div>
	                                </div>
		                       	</div>

	                        </div>
	                    </li>

					';

					


				// }else if($ntkae_notation === "RChange"){


				// 	if($ntkae_mtkaID == 21 || $ntkae_mtkaID == 22){

				// 		// overtime and undertime code here

				// 	}else if($ntkae_mtkaID == 20){

				// 		// suspension here 


				// 	}else if($ntkae_mtkaID == 10){

				// 		// tracking slip code here

				// 	}else{


				// 	}


				}

					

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
			                                <h5 class="mt-2">" Hooray! "</h5>
                                        	<p class="text-muted mb-0">We did not find any Notification for you!</p>
			                            </div>
			                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
	    	';

		}

		$q_notification = "UPDATE notification_timekeepingactivitiesemployee SET ntkae_clickAt='$datenowtime', 
						ntkae_clickBy='$hris_EmpID' WHERE ntkae_empID='$hris_EmpID' and ntkae_clickBy=0";
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

		// if($activityCount == 0){

		// 	echo '

		// 		<li class="list-group-item border-top border-dashed">
        //             <div>
        //                 <div class="card rounded-0 border-0 shadow-none mb-0">
        //                     <div class="card-body text-center p-5">
        //                         <div class="spinner-border text-success" role="status">
        //                             <span class="visually-hidden">Loading...</span>
        //                         </div>
        //                         <div class="mt-4">
        //                             <h5 class="mt-2">" Hooray! No Notification Found "</h5>
        //                             <p class="text-muted mb-0">We did not find any Notification for you!</p>
        //                         </div>
        //                     </div>
        //                 </div>
        //             </div>
        //         </li>

		// 	';

		// }

	}


	
	include("conn_close.php");
	
 ?>