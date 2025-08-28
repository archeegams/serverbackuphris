<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt  		= date('Y/m/d H:i:s');
	$date_now 			= date('Y/m/d');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$config_category 	= $_SESSION['config_category'];
	$hris_image 		= $_SESSION['hris_image'];
	$hris_fullname 		= ucwords(strtolower($_SESSION['hris_fullname']));
	$user_branchID 		= $_SESSION['branch_id'];
	$user_PositionID 	= $_SESSION['user_PositionID'];

	if($master_key === 'showlistofmasterfilependingactivities'){

		$activityCount 	= 0;
		if($config_category === "corporatemanager" 
			|| $config_category === "boardofdirector"
				|| $config_category === "superadministrator"
					|| $config_category === "internalaudithead"
						|| $config_category === "internalaccountinghead" 
							|| $config_category === "rohdivisionmanager"){
			
			if($config_area === "mgc"){

				$q_notification = "SELECT * FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' 
								and ntka_confirmBy=0";
			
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

				$q_notification = "SELECT * FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' and 
								ntka_compID in ('$selected_id') and ntka_confirmBy=0";
		 	
			}

		}else{

			$q_notification = "SELECT * FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' and 
							ntka_branchID='$user_branchID' and ntka_confirmBy=0"; 

		}
		
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		$d_notification = mysqli_num_rows($r_notification);
		if($d_notification > 0 ){
			while($d_notification = mysqli_fetch_assoc($r_notification)) {

				$ntka_taID 		= $d_notification['ntka_taID'];
				$ntka_mtkaID 	= $d_notification['ntka_mtkaID'];

				if($ntka_mtkaID == 21 || $ntka_mtkaID == 22){

					if($ntka_mtkaID == 21){

						$tuo_category 	= "undertime";
						$mtkacolor 		= "danger";

					}else if($ntka_mtkaID == 22){

						$tuo_category 	= "overtime";
						$mtkacolor 		= "success";

					}

					$q_mactivities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$ntka_taID'";
					$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());
					$d_mactivities 	= mysqli_num_rows($r_mactivities);
					if($d_mactivities > 0 ){
						while($d_mactivities = mysqli_fetch_assoc($r_mactivities)) {

							$activityCount 			= $activityCount + 1;
							$tou_empID 				= $d_mactivities['tou_empID'];
							$activityID 			= $d_mactivities['tou_id'];
							$position 				= "unknown";
							$tuo_periodStartDate 	= $d_mactivities['tuo_periodStartDate'];
							$tuo_periodEndDate 		= $d_mactivities['tuo_periodEndDate'];
							$tuo_periodStartTime 	= date("h:i A", strtotime($d_mactivities['tuo_periodStartTime']));
							$tuo_periodEndTime 		= date("h:i A", strtotime($d_mactivities['tuo_periodEndTime']));

							$comp_id 	= 0;
							$branch_id 	= 0;

							$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
										employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 
										and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
										br.comp_id=com.comp_id and EmpID='$tou_empID'";
							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									if($d_employee['MName'] === ""){
										$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
									}else{
										$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
									}
									$memployeeName 	= str_replace("-", " - ", $memployeeName);
								    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

									$empWStatusID 	= $d_employee['me_empwsID'];
									$comp_id 		= $d_employee['comp_id'];
									$branch_id 		= $d_employee['branch_id'];

									$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$branch_id'";
									$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
									$d_company 	= mysqli_num_rows($r_company);
									if($d_company > 0 ){
										while($d_company = mysqli_fetch_assoc($r_company)){
											$branchname = $d_company['branch_name'];
										}
									}else{
										$branchname = "UNKNOWN";
									}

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

									$q_empwrkstatus = "SELECT * FROM employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
													empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
									$r_empwrkstatus = mysqli_query($conhris,$q_empwrkstatus) or die(mysql_error());
									$d_empwrkstatus = mysqli_num_rows($r_empwrkstatus);
									if($d_empwrkstatus > 0 ){
										while($d_empwrkstatus = mysqli_fetch_assoc($r_empwrkstatus)) {
											$getWorkStatus = $d_empwrkstatus['met_particular'];
								    	}
									}else{
										$getWorkStatus = "Unknown";
									}

									$position = $d_employee['mpos_particular'];

								}
							}

							$tuo_consume 	= $d_mactivities['tuo_consume'];

			                if($d_mactivities['tuo_periodStartDate'] === $d_mactivities['tuo_periodEndDate']){

			                	$idPeriodDate 	= '<b class="text-dark">'.strtoupper(date("M d, Y", strtotime($d_mactivities['tuo_periodStartDate'])))
			                					.', '.$tuo_periodStartTime.' • '.$tuo_periodEndTime.' ('.$tuo_consume.' HR)</b>';

			                }else{

			                	$idPeriodDate 	= '<b class="text-dark">'.strtoupper(date("M d, Y", strtotime($d_mactivities['tuo_periodStartDate'])))
			                					.', '.$tuo_periodStartTime.' • '.strtoupper(date("M d, Y", strtotime($d_mactivities['tuo_periodEndDate'])))
			                					.', '.$tuo_periodEndTime.' ('.$tuo_consume.' HR)</b>';
			                }

			                $tuo_category 	= $d_mactivities['tuo_category'];
							$mtka_type 		= $d_mactivities['tuo_remark'];

							echo '

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($tuo_category).'</div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">'.strtoupper(date('M d, Y h:i A', strtotime($d_mactivities['tuo_createdAt']))).'</p>
			                                </div>
			                            </div>

			                            <p class="text-muted mb-3">Particular : <b class="text-dark">'.
			                            	$d_mactivities['tuo_particular'].'</b>, '.$idPeriodDate.'</p>
			                            <div class="d-flex align-items-start">

			                                <div class="flex-shrink-0 avatar-xs me-3">
			                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
			                                </div>
			                                <div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.$memployeeName.'</h5>
			                                    <p class="mb-0">'.$position.', <b class="text-dark">'.$branchname.'</b></p>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <div class="hstack gap-3">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Approved">
			                                            <a href="#" class="text-success" 
			                                            	id="Approved*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$tou_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntka_mtkaID.'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['tuo_periodStartDate'])).'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['tuo_periodEndDate'])).'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['tuo_periodEndDate'])).'*+*+*0">
			                                            	<i class="ri-thumb-up-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                        <div class="vr"></div>
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Disapproved">
			                                            <a href="#" class="text-danger" 
			                                            	id="Disapproved*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$tou_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntka_mtkaID.'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['tuo_periodStartDate'])).'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['tuo_periodEndDate'])).'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['tuo_periodEndDate'])).'*+*+*0">
			                                            	<i class="ri-thumb-down-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                        
			                                    </div>
			                                </div>
			                            </div>
			                        </div>
			                    </li>

							';

							// <div class="vr"></div>
                            // <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
                            //     <a href="#" class="text-info" 
                            //     	id="Cancel*+*+*'.
                            //     	$activityID.'*+*+*'.
                            //     	$mtka_type.'*+*+*'.
                            //     	$tou_empID.'*+*+*'.
                            //     	$comp_id.'*+*+*'.
                            //     	$branch_id.'*+*+*'.
                            //     	$ntka_mtkaID.'*+*+*'.
                            //     	date("Y-m-d", strtotime($d_mactivities['tuo_periodStartDate'])).'*+*+*'.
                            //     	date("Y-m-d", strtotime($d_mactivities['tuo_periodEndDate'])).'">
                            //     	<i class="ri-delete-bin-line align-bottom me-1"></i>
                            //     </a>
                            // </div>

						}
						
					}

				}else if($ntka_mtkaID == 10){

					$q_mactivities 	= "SELECT * FROM timekeepingtracking WHERE tktr_id='$ntka_taID'";
					$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());
					$d_mactivities 	= mysqli_num_rows($r_mactivities);
					if($d_mactivities > 0 ){
						while($d_mactivities = mysqli_fetch_assoc($r_mactivities)) {

							$activityCount 		= $activityCount + 1;
							$activityID 		= $d_mactivities['tktr_id'];
							$tktr_id 			= $d_mactivities['tktr_id'];
							$tktr_empID 		= $d_mactivities['tktr_empID'];
							$tktr_serial 		= strtoupper($d_mactivities['tktr_serial']);
							$tktr_periodDate 	= strtoupper(date("M d, Y", strtotime($d_mactivities['tktr_periodDate'])));
							$tktr_mtkthID 		= $d_mactivities['tktr_mtkthID'];
							$tktr_mtkthAttlog 	= $d_mactivities['tktr_mtkthAttlog'];
							$tktr_particular 	= htmlspecialchars_decode($d_mactivities['tktr_particular'], ENT_QUOTES);
							$tktr_remark 		= $d_mactivities['tktr_remark'];
							$tktr_hrpostedBy 	= $d_mactivities['tktr_hrpostedBy'];
							$tktr_hrRemarks 	= $d_mactivities['tktr_hrRemarks'];

							$tktr_startTime 	= date('h:i A',strtotime($d_mactivities['tktr_startTime']));
							$tktr_endTime 		= date('h:i A',strtotime($d_mactivities['tktr_endTime']));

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
									$mtkth_particular 	= $d_mtktheader['mtkth_particular'].' • '.$attlogresult;
								}
							}else{
								$mtkth_particular 	= "Unknown";
								$mtkth_attlog 		= 0;
							}

							if($mtkth_attlog == 0){
								$timeparticular = "";
							}else if($mtkth_attlog == 1){
								$timeparticular = ', <b class="text-dark">'.$tktr_periodDate.', '.$tktr_startTime.'</b>';
							}else if($mtkth_attlog == 2){
								$timeparticular = ', <b class="text-dark">'.$tktr_periodDate.', '.$tktr_startTime.' • '.$tktr_endTime.'</b>';
							}

							$comp_id 	= 0;
							$branch_id 	= 0;

							$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
										employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 
										and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
										br.comp_id=com.comp_id and EmpID='$tktr_empID'";
							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									if($d_employee['MName'] === ""){
										$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
									}else{
										$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
									}
									$memployeeName 	= str_replace("-", " - ", $memployeeName);
								    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

									$empWStatusID 	= $d_employee['me_empwsID'];
									$comp_id 		= $d_employee['comp_id'];
									$branch_id 		= $d_employee['branch_id'];

									$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$branch_id'";
									$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
									$d_company 	= mysqli_num_rows($r_company);
									if($d_company > 0 ){
										while($d_company = mysqli_fetch_assoc($r_company)){
											$branchname = $d_company['branch_name'];
										}
									}else{
										$branchname = "UNKNOWN";
									}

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

									$q_empwrkstatus = "SELECT * FROM employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
													empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
									$r_empwrkstatus = mysqli_query($conhris,$q_empwrkstatus) or die(mysql_error());
									$d_empwrkstatus = mysqli_num_rows($r_empwrkstatus);
									if($d_empwrkstatus > 0 ){
										while($d_empwrkstatus = mysqli_fetch_assoc($r_empwrkstatus)) {
											$getWorkStatus = $d_empwrkstatus['met_particular'];
								    	}
									}else{
										$getWorkStatus = "Unknown";
									}

									$position = $d_employee['mpos_particular'];

								}
							}

							$trapPeriodStartDate 	= date('Y-m-d', strtotime($d_mactivities['tktr_periodDate']));
							$tktr_createdAt 		= strtoupper(date("M d, Y h:i A", strtotime($d_mactivities['tktr_createdAt'])));


							echo '

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i>Tracking • '.
			                                    	$mtkth_particular.'
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">'.strtoupper(date('M d, Y h:i A', strtotime($tktr_createdAt))).'</p>
			                                </div>
			                            </div>
			                            <p class="text-muted mb-3">Particular : <b class="text-dark">'.
		                            		htmlspecialchars_decode($d_mactivities['tktr_particular'], ENT_QUOTES).'</b> '.$timeparticular.'
		                            	</p>

		                            	<div class="d-flex align-items-start">

			                                <div class="flex-shrink-0 avatar-xs me-3">
			                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
			                                </div>
			                                <div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.strtoupper($memployeeName).'</h5>
			                                    <p class="mb-0">'.$position.', <b class="text-dark">'.$branchname.'</b></p>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <div class="hstack gap-3">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Approved">
			                                            <a href="#" class="text-success" 
			                                            	id="Approved*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$tktr_remark.'*+*+*'.
			                                            	$tktr_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntka_mtkaID.'*+*+*'.
			                                            	date("H:i:s", strtotime($d_mactivities['tktr_startTime'])).'*+*+*'.
			                                            	date("H:i:s", strtotime($d_mactivities['tktr_endTime'])).'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['tktr_periodDate'])).'*+*+*'.
			                                            	$tktr_mtkthAttlog.'">
			                                            	<i class="ri-thumb-up-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                        <div class="vr"></div>
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Disapproved">
			                                            <a href="#" class="text-danger" 
			                                            	id="Disapproved*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$tktr_remark.'*+*+*'.
			                                            	$tktr_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntka_mtkaID.'*+*+*'.
			                                            	date("H:i:s", strtotime($d_mactivities['tktr_startTime'])).'*+*+*'.
			                                            	date("H:i:s", strtotime($d_mactivities['tktr_endTime'])).'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['tktr_periodDate'])).'*+*+*'.
			                                            	$tktr_mtkthAttlog.'">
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
					}



				}else{

					$q_mactivities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
									WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$ntka_taID'";
					$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());
					$d_mactivities 	= mysqli_num_rows($r_mactivities);
					if($d_mactivities > 0 ){
						while($d_mactivities = mysqli_fetch_assoc($r_mactivities)) {

							$comp_id 		= 0;
							$branch_id 		= 0;
							$ta_empID 		= $d_mactivities['ta_empID'];
							$activityID 	= $d_mactivities['ta_id'];
							$position 		= "unknown";
							$activityCount 	= $activityCount + 1;

							$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
										employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 
										and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
										br.comp_id=com.comp_id and EmpID='$ta_empID'";
							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									if($d_employee['MName'] === ""){
										$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
									}else{
										$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
									}
									$memployeeName 	= str_replace("-", " - ", $memployeeName);
								    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

									$empWStatusID 	= $d_employee['me_empwsID'];
									$comp_id 		= $d_employee['comp_id'];
									$branch_id 		= $d_employee['branch_id'];

									$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$branch_id'";
									$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
									$d_company 	= mysqli_num_rows($r_company);
									if($d_company > 0 ){
										while($d_company = mysqli_fetch_assoc($r_company)){
											$branchname = $d_company['branch_name'];
										}
									}else{
										$branchname = "UNKNOWN";
									}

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

									$q_empwrkstatus = "SELECT * FROM employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
													empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
									$r_empwrkstatus = mysqli_query($conhris,$q_empwrkstatus) or die(mysql_error());
									$d_empwrkstatus = mysqli_num_rows($r_empwrkstatus);
									if($d_empwrkstatus > 0 ){
										while($d_empwrkstatus = mysqli_fetch_assoc($r_empwrkstatus)) {
											$getWorkStatus = $d_empwrkstatus['met_particular'];
								    	}
									}else{
										$getWorkStatus = "Unknown";
									}

									$position = $d_employee['mpos_particular'];

								}
							}

							if($d_mactivities['ta_periodDays'] == 0.5){
								$numofdays = "HALF DAY";
							}else if($d_mactivities['ta_periodDays'] == 1){
								$numofdays = $d_mactivities['ta_periodDays'].' DAY';
							}else{
								$numofdays = $d_mactivities['ta_periodDays'].' DAYS';
							}


							if($d_mactivities['ta_periodStart'] === $d_mactivities['ta_periodEnd']){

			                	$idPeriodDate 	= '<b class="text-dark">'.strtoupper(date("M d, Y", strtotime($d_mactivities['ta_periodStart'])))
			                					.' ('.$numofdays.')</b>';

			                }else{

			                	$idPeriodDate 	= '<b class="text-dark">'.strtoupper(date("M d, Y", strtotime($d_mactivities['ta_periodStart'])))
			                					.' • '.strtoupper(date("M d, Y", strtotime($d_mactivities['ta_periodEnd'])))
			                					.' ('.$numofdays.')</b>';
			                }

			                $mtka_particular 	= $d_mactivities['mtka_particular'];
							$mtka_type 			= $d_mactivities['mtka_type'];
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

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_mactivities['mtka_particular']).'</div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">'.strtoupper(date('M d, Y h:i A', strtotime($d_mactivities['ta_createdAt']))).'</p>
			                                </div>
			                            </div>

			                            <p class="text-muted mb-3">Particular : <b class="text-dark">'.$d_mactivities['ta_particular'].'</b>, '.$idPeriodDate.'</p>
			                            <div class="d-flex align-items-start">

			                                <div class="flex-shrink-0 avatar-xs me-3">
			                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
			                                </div>
			                                <div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.strtoupper($memployeeName).'</h5>
			                                    <p class="mb-0">'.$position.', <b class="text-dark">'.$branchname.'</b></p>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <div class="hstack gap-3">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Approved">
			                                            <a href="#" class="text-success" 
			                                            	id="Approved*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$ta_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntka_mtkaID.'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['ta_periodStart'])).'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['ta_periodEnd'])).'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['ta_periodEnd'])).'*+*+*0">
			                                            	<i class="ri-thumb-up-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                        <div class="vr"></div>
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Disapproved">
			                                            <a href="#" class="text-danger" 
			                                            	id="Disapproved*+*+*'.
			                                            	$activityID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$ta_empID.'*+*+*'.
			                                            	$comp_id.'*+*+*'.
			                                            	$branch_id.'*+*+*'.
			                                            	$ntka_mtkaID.'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['ta_periodStart'])).'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['ta_periodEnd'])).'*+*+*'.
			                                            	date("Y-m-d", strtotime($d_mactivities['ta_periodEnd'])).'*+*+*0">
			                                            	<i class="ri-thumb-down-line align-bottom me-1"></i>
			                                            </a>
			                                        </div>
			                                    </div>
			                                </div>
			                            </div>
			                        </div>
			                    </li>

							';

							// <div class="vr"></div>
                            // <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
                            //     <a href="#" class="text-info" 
                            //     	id="Cancel*+*+*'.
                            //     	$activityID.'*+*+*'.
                            //     	$mtka_type.'*+*+*'.
                            //     	$ta_empID.'*+*+*'.
                            //     	$comp_id.'*+*+*'.
                            //     	$branch_id.'*+*+*'.
                            //     	$ntka_mtkaID.'*+*+*'.
                            //     	date("Y-m-d", strtotime($d_mactivities['ta_periodStart'])).'*+*+*'.
                            //     	date("Y-m-d", strtotime($d_mactivities['ta_periodEnd'])).'">
                            //     	<i class="ri-delete-bin-line align-bottom me-1"></i>
                            //     </a>
                            // </div>

						}
						
					}


				}
					

			}
		}			

		if($activityCount == 0){

			echo '

				<li class="list-group-item border-top border-dashed">
                    <div>
                        <div class="card rounded-0 border-0 shadow-none mb-0">
                            <div class="card-body text-center p-5">
                                <div class="spinner-border text-success" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="mt-4">
                                    <h5 class="mt-2">" Hooray! No Available Event "</h5>
                                    <p class="text-muted mb-0">We did not find any Employee Activities for your Approval</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

			';

		}

	}


	if($master_key === 'showapprovingactivitiesdetails'){

		$activity_Key 		= $_POST["activity_Key"];
		$factivitiesID 		= $_POST["factivityID"];
		$factivityrmark 	= $_POST["factivityrmark"];
		$ntka_mtkaID 		= $_POST["ntka_mtkaID"];

		if($ntka_mtkaID == 21 || $ntka_mtkaID == 22){

			if($ntka_mtkaID == 21){

				$tuo_category 	= "undertime";
				$mtkacolor 		= "danger";

			}else if($ntka_mtkaID == 22){

				$tuo_category 	= "overtime";
				$mtkacolor 		= "success";

			}

			$q_mactivities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$factivitiesID'";
			$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());
			$d_mactivities 	= mysqli_num_rows($r_mactivities);
			if($d_mactivities > 0 ){
				while($d_mactivities = mysqli_fetch_assoc($r_mactivities)) {

					$tou_empID 				= $d_mactivities['tou_empID'];
					$activityID 			= $d_mactivities['tou_id'];
					$position 				= "unknown";
					$tuo_particular 		= $d_mactivities['tuo_particular'];
					$tuo_periodStartDate 	= $d_mactivities['tuo_periodStartDate'];
					$tuo_periodEndDate 		= $d_mactivities['tuo_periodEndDate'];
					$tuo_periodStartTime 	= date("h:i A", strtotime($d_mactivities['tuo_periodStartTime']));
					$tuo_periodEndTime 		= date("h:i A", strtotime($d_mactivities['tuo_periodEndTime']));

					$comp_id 	= 0;
					$branch_id 	= 0;

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 
								and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
								br.comp_id=com.comp_id and EmpID='$tou_empID'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							if($d_employee['MName'] === ""){
								$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$memployeeName 	= str_replace("-", " - ", $memployeeName);
						    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

							$empWStatusID 	= $d_employee['me_empwsID'];
							$comp_id 		= $d_employee['comp_id'];
							$branch_id 		= $d_employee['branch_id'];

							$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$branch_id'";
							$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
							$d_company 	= mysqli_num_rows($r_company);
							if($d_company > 0 ){
								while($d_company = mysqli_fetch_assoc($r_company)){
									$branchname = $d_company['branch_name'];
								}
							}else{
								$branchname = "UNKNOWN";
							}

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

							$q_empwrkstatus = "SELECT * FROM employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
											empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
							$r_empwrkstatus = mysqli_query($conhris,$q_empwrkstatus) or die(mysql_error());
							$d_empwrkstatus = mysqli_num_rows($r_empwrkstatus);
							if($d_empwrkstatus > 0 ){
								while($d_empwrkstatus = mysqli_fetch_assoc($r_empwrkstatus)) {
									$getWorkStatus = $d_empwrkstatus['met_particular'];
						    	}
							}else{
								$getWorkStatus = "Unknown";
							}

							$position = $d_employee['mpos_particular'];

						}
					}

					$tuo_consume 	= $d_mactivities['tuo_consume'];

	                if($d_mactivities['tuo_periodStartDate'] === $d_mactivities['tuo_periodEndDate']){

	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_mactivities['tuo_periodStartDate'])))
	                					.' '.$tuo_periodStartTime.' • '.$tuo_periodEndTime;

	                }else{

	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_mactivities['tuo_periodStartDate'])))
	                					.' '.$tuo_periodStartTime.' • '.strtoupper(date("M d, Y", strtotime($d_mactivities['tuo_periodEndDate'])))
	                					.' '.$tuo_periodEndTime;
	                }

	                $tuo_category 	= $d_mactivities['tuo_category'];
					$mtka_type 		= $d_mactivities['tuo_remark'];

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($tuo_category).'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date('M d, Y h:i A', strtotime($d_mactivities['tuo_createdAt']))).'</p>
	                                </div>
	                            </div>
	                            <p class="text-muted mb-3">Particular : <b class="text-dark">'.
	                            	htmlspecialchars_decode($tuo_particular, ENT_QUOTES).'</b><br/>Range : <b class="text-dark">'.$idPeriodDate.'</b></p>
	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-3">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">'.strtoupper($memployeeName).'</h5>
	                                    <p class="mb-0">'.$position.', <b class="text-dark">'.$branchname.'</b></p>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <div class="hstack gap-3">
	                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Number of Days">
	                                            <a href="#" class="text-info"><i class="ri-file-mark-line align-bottom me-1"></i> '.$tuo_consume.' HR</a>
	                                        </div>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </li>

					';
				}
				
			}

		}else if($ntka_mtkaID == 10){

			$q_mactivities 	= "SELECT * FROM timekeepingtracking WHERE tktr_id='$factivitiesID'";
			$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());
			$d_mactivities 	= mysqli_num_rows($r_mactivities);
			if($d_mactivities > 0 ){
				while($d_mactivities = mysqli_fetch_assoc($r_mactivities)) {

					$activityID 		= $d_mactivities['tktr_id'];
					$tktr_id 			= $d_mactivities['tktr_id'];
					$tktr_empID 		= $d_mactivities['tktr_empID'];
					$tktr_serial 		= strtoupper($d_mactivities['tktr_serial']);
					$tktr_periodDate 	= strtoupper(date("M d, Y", strtotime($d_mactivities['tktr_periodDate'])));
					$tktr_mtkthID 		= $d_mactivities['tktr_mtkthID'];
					$tktr_particular 	= htmlspecialchars_decode($d_mactivities['tktr_particular'], ENT_QUOTES);
					$tktr_remark 		= $d_mactivities['tktr_remark'];
					$tktr_hrpostedBy 	= $d_mactivities['tktr_hrpostedBy'];
					$tktr_hrRemarks 	= $d_mactivities['tktr_hrRemarks'];

					$tktr_startTime 	= date('h:i A',strtotime($d_mactivities['tktr_startTime']));
					$tktr_endTime 		= date('h:i A',strtotime($d_mactivities['tktr_endTime']));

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
							$mtkth_particular 	= $d_mtktheader['mtkth_particular'].' • '.$attlogresult;
						}
					}else{
						$mtkth_particular 	= "Unknown";
						$mtkth_attlog 		= 0;
					}

					if($mtkth_attlog == 0){
						$timeparticular = "";
					}else if($mtkth_attlog == 1){
						$timeparticular = ', <b class="text-dark">'.$tktr_periodDate.', '.$tktr_startTime.'</b>';
					}else if($mtkth_attlog == 2){
						$timeparticular = ', <b class="text-dark">'.$tktr_periodDate.', '.$tktr_startTime.' • '.$tktr_endTime.'</b>';
					}

					$comp_id 	= 0;
					$branch_id 	= 0;

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 
								and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
								br.comp_id=com.comp_id and EmpID='$tktr_empID'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							if($d_employee['MName'] === ""){
								$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$memployeeName 	= str_replace("-", " - ", $memployeeName);
						    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

							$empWStatusID 	= $d_employee['me_empwsID'];
							$comp_id 		= $d_employee['comp_id'];
							$branch_id 		= $d_employee['branch_id'];

							$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$branch_id'";
							$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
							$d_company 	= mysqli_num_rows($r_company);
							if($d_company > 0 ){
								while($d_company = mysqli_fetch_assoc($r_company)){
									$branchname = $d_company['branch_name'];
								}
							}else{
								$branchname = "UNKNOWN";
							}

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

							$q_empwrkstatus = "SELECT * FROM employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
											empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
							$r_empwrkstatus = mysqli_query($conhris,$q_empwrkstatus) or die(mysql_error());
							$d_empwrkstatus = mysqli_num_rows($r_empwrkstatus);
							if($d_empwrkstatus > 0 ){
								while($d_empwrkstatus = mysqli_fetch_assoc($r_empwrkstatus)) {
									$getWorkStatus = $d_empwrkstatus['met_particular'];
						    	}
							}else{
								$getWorkStatus = "Unknown";
							}

							$position = $d_employee['mpos_particular'];

						}
					}

					$trapPeriodStartDate 	= date('Y-m-d', strtotime($d_mactivities['tktr_periodDate']));
					$tktr_createdAt 		= strtoupper(date("M d, Y h:i A", strtotime($d_mactivities['tktr_createdAt'])));

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i>Tracking • '.$mtkth_particular.'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date('M d, Y h:i A', strtotime($tktr_createdAt))).'</p>
	                                </div>
	                            </div>
	                            <p class="text-muted mb-3">Particular : <b class="text-dark">'.
                            		htmlspecialchars_decode($d_mactivities['tktr_particular'], ENT_QUOTES).'</b> '.$timeparticular.'
                            	</p>
                            	<div class="d-flex align-items-start">
	                                <div class="flex-shrink-0 avatar-xs me-3">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">'.strtoupper($memployeeName).'</h5>
	                                    <p class="mb-0">'.$position.', <b class="text-dark">'.$branchname.'</b></p>
	                                </div>
	                            </div>

	                        </div>
	                    </li>

					';

				}
			}

		}else{

			$q_mactivities 	= "SELECT * FROM timekeepingactivities as ta, 
							masterfile_timekeepingactivities as mtka 
							WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$factivitiesID'";
			$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());
			$d_mactivities 	= mysqli_num_rows($r_mactivities);
			if($d_mactivities > 0 ){
				while($d_mactivities = mysqli_fetch_assoc($r_mactivities)) {

					$ta_empID 		= $d_mactivities['ta_empID'];
					$activityID 	= $d_mactivities['ta_id'];
					$position 		= "unknown";
					$ta_particular 	= $d_mactivities['ta_particular'];

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 
								and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
								br.comp_id=com.comp_id and EmpID='$ta_empID'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							if($d_employee['MName'] === ""){
								$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$memployeeName 	= str_replace("-", " - ", $memployeeName);
						    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

							$empWStatusID 	= $d_employee['me_empwsID'];
							$comp_id 		= $d_employee['comp_id'];
							$branch_id 		= $d_employee['branch_id'];

							$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$branch_id'";
							$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
							$d_company 	= mysqli_num_rows($r_company);
							if($d_company > 0 ){
								while($d_company = mysqli_fetch_assoc($r_company)){
									$branchname = $d_company['branch_name'];
								}
							}else{
								$branchname = "UNKNOWN";
							}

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

							$q_empwrkstatus = "SELECT * FROM employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
											empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
							$r_empwrkstatus = mysqli_query($conhris,$q_empwrkstatus) or die(mysql_error());
							$d_empwrkstatus = mysqli_num_rows($r_empwrkstatus);
							if($d_empwrkstatus > 0 ){
								while($d_empwrkstatus = mysqli_fetch_assoc($r_empwrkstatus)) {
									$getWorkStatus = $d_empwrkstatus['met_particular'];
						    	}
							}else{
								$getWorkStatus = "Unknown";
							}

							$position = $d_employee['mpos_particular'];

						}
					}

					if($d_mactivities['ta_periodDays'] == 0.5){
						$numofdays = "HALF DAY";
					}else if($d_mactivities['ta_periodDays'] == 1){
						$numofdays = $d_mactivities['ta_periodDays'].' DAY';
					}else{
						$numofdays = $d_mactivities['ta_periodDays'].' DAYS';
					}

					if($d_mactivities['ta_periodStart'] === $d_mactivities['ta_periodEnd']){

	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_mactivities['ta_periodStart'])));

	                }else{

	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_mactivities['ta_periodStart'])))
	                					.' • '.strtoupper(date("M d, Y", strtotime($d_mactivities['ta_periodEnd'])));
	                }

	                $mtka_particular 	= $d_mactivities['mtka_particular'];
					$mtka_type 			= $d_mactivities['mtka_type'];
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

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_mactivities['mtka_particular']).'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.$idPeriodDate.'</p>
	                                </div>
	                            </div>
	                            <p class="text-muted mb-3">Particular : <b class="text-dark">'.htmlspecialchars_decode($ta_particular, ENT_QUOTES).'</b></p>
	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-3">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">'.strtoupper($memployeeName).'</h5>
	                                    <p class="mb-0">'.$position.', <b class="text-dark">'.$branchname.'</b></p>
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

	}


	if($master_key === 'showapprovingactivitiesmodalConfirmation'){

		$factivitiesID 	= $_POST["factivityID"];
		$ntka_mtkaID 	= $_POST["ntka_mtkaID"];
		$factivityEmpID = $_POST["factivityEmpID"];
		$fbranchID 		= $_POST["fbranchID"];
		$fcompanyID 	= $_POST["fcompanyID"];
		$idParticular 	= $_POST["idParticular"];
		$periodDate 	= date('Y-m-d', strtotime($_POST["periodDate"]));
		$periodStart 	= $_POST["periodStart"];
		$periodEnd 		= $_POST["periodEnd"];
		$periodAttlog 	= $_POST["periodAttlog"];

		if($periodAttlog == 1){
			$periodStart 	= date('H:i:s', strtotime($_POST["periodStart"]));
			$periodEnd 		= date('H:i:s', strtotime($_POST["periodEnd"]));
		}else if($periodAttlog == 2){
			$periodStart 	= date('H:i:s', strtotime($_POST["periodStart"]));
			$periodEnd 		= date('H:i:s', strtotime($_POST["periodEnd"]));
		}else{
			$periodStart 	= date('Y-m-d', strtotime($_POST["periodStart"]));
			$periodEnd 		= date('Y-m-d', strtotime($_POST["periodEnd"]));
		}
	
		if($idParticular === ""){
			$idParticular = "none";
		}
		
		if($ntka_mtkaID == 21 || $ntka_mtkaID == 22){

			$q_mactivities  = "UPDATE timekeepingoverundertime SET tuo_approvedRemark='approved', tuo_approvedBy='$applicant_id', 
							tuo_approvedAt='$createdAt' WHERE tou_id='$factivitiesID'";
			$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());

		}else if($ntka_mtkaID == 10){

			$q_mactivities  = "UPDATE timekeepingtracking SET tktr_approvedRemark='approved', tktr_approvedBy='$applicant_id', 
							tktr_approvedAt='$createdAt' WHERE tktr_id='$factivitiesID'";
			$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());

			if($periodAttlog != 0){
				if($periodStart === $periodEnd){
					$periodAttlog = 1;
				}
			}

			if($periodAttlog == 1){

				date_default_timezone_set("Asia/Manila");
				$periodStart = date('H:i:s', strtotime($_POST["periodStart"]));
		        $taserial 	= 'tt'.substr(uniqid(), 5, 8);
		        $q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$factivityEmpID','$ntka_mtkaID',
		        			'$periodDate','$periodStart',$factivitiesID,'tracking','active','$hris_EmpID','$createdAt',
		        			'$hris_EmpID','$createdAt')";
		        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());

			}else if($periodAttlog == 2){

				date_default_timezone_set("Asia/Manila");
				$periodStart = date('H:i:s', strtotime($_POST["periodStart"]));
		        $taserial 	= 'tt'.substr(uniqid(), 5, 8);
		        $q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$factivityEmpID','$ntka_mtkaID',
		        			'$periodDate','$periodStart',$factivitiesID,'tracking','active','$hris_EmpID','$createdAt',
		        			'$hris_EmpID','$createdAt')";
		        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());

		        $periodEnd 	= date('H:i:s', strtotime($_POST["periodEnd"]));
		        $taserial 	= 'tt'.substr(uniqid(), 5, 8);
		        $q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$factivityEmpID','$ntka_mtkaID',
		        			'$periodDate','$periodEnd',$factivitiesID,'tracking','active','$hris_EmpID','$createdAt',
		        			'$hris_EmpID','$createdAt')";
		        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());

			}

		}else{

			$q_mactivities  = "UPDATE timekeepingactivities SET ta_approvedParticular='$idParticular', ta_approvedRemark='approved', 
							ta_approvedBy='$applicant_id', ta_approvedAt='$createdAt' WHERE ta_id='$factivitiesID'";
			$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());

			if($ntka_mtkaID == 18){

				$q_wfhcheck = "UPDATE timekeepingworkfromhome SET wfhd_status='cancel' WHERE wfhd_wfhID='$factivitiesID' and wfhd_empID='$factivityEmpID'";
				$r_wfhcheck = mysqli_query($conhris,$q_wfhcheck) or die(mysql_error());

				while (strtotime($periodStart) <= strtotime($periodEnd)) {

					$currentdate    = date("Y-m-d", strtotime($periodStart));
					$q_wfhschedule 	= "SELECT count(*) FROM timekeepingworkfromhome WHERE wfhd_periodDate='$currentdate' 
									and wfhd_empID='$factivityEmpID' and wfhd_status='active' and wfhd_wfhID='$factivitiesID'";
					$r_wfhschedule 	= mysqli_query($conhris,$q_wfhschedule) or die(mysql_error());
					$d_wfhschedule 	= mysqli_fetch_row($r_wfhschedule);
					if($d_wfhschedule[0] == 0){
						$wfhd_serial 	= 'wfh'.substr(uniqid(), 5, 8);
						$q_inwfromhome 	= "INSERT INTO timekeepingworkfromhome VALUES(null,'$wfhd_serial','$factivitiesID',
										'$factivityEmpID','$currentdate','active','$hris_EmpID','$createdAt')";
						$r_inwfromhome 	= mysqli_query($conhris,$q_inwfromhome) or die(mysql_error());
					}
					$periodStart = date ("Y-m-d", strtotime("+1 day", strtotime($periodStart)));

				}

			}

		}

		$q_actnotification  = "UPDATE notification_timekeepingactivities SET ntka_confirmAt='$createdAt', 
							ntka_confirmBy='$hris_EmpID' WHERE ntka_taID='$factivitiesID' and ntka_mtkaID='$ntka_mtkaID'";
		$r_actnotification 	= mysqli_query($conhris,$q_actnotification) or die(mysql_error());
		$ntkae_serial 		= 'ntkae'.substr(uniqid(), 5, 8);
		$q_empnotification 	= "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
							'$factivitiesID','$ntka_mtkaID','$factivityEmpID','FResponse','$idParticular',
							'Approved','0','0000-00-00 00:00:00','$hris_EmpID','$createdAt')";
		$r_empnotification 	= mysqli_query($conhris,$q_empnotification) or die(mysql_error());
		$ntkap_serial 		= 'ntkap'.substr(uniqid(), 5, 8);
		$q_postnotification = "INSERT INTO notification_timekeepingactivitiesposting VALUES(null,'$ntkap_serial','$factivitiesID',
							'$ntka_mtkaID','$factivityEmpID','$fcompanyID','$fbranchID','0','0000-00-00 00:00:00','0','0000-00-00 00:00:00',
							'$hris_EmpID','$createdAt')";
		$r_postnotification = mysqli_query($conhris,$q_postnotification) or die(mysql_error());
		echo "Successfully Approved Activity";

	}

	if($master_key === 'showdisapprovingactivitiesmodalConfirmationSave'){

		$factivitiesID 			= $_POST["factivityID"];
		$ntka_mtkaID			= $_POST["ntka_mtkaID"];
		$disapprovedparticular 	= htmlspecialchars($_POST['disapprovedparticular'], ENT_QUOTES);
		$factivityEmpID 		= $_POST["factivityEmpID"];
		
		if($ntka_mtkaID == 21 || $ntka_mtkaID == 22){

			$q_mactivities  = "UPDATE timekeepingoverundertime SET tuo_approvedRemark='disapproved', 
							tuo_approvedParticular='$disapprovedparticular', tuo_approvedBy='$applicant_id', 
							tuo_approvedAt='$createdAt' WHERE tou_id='$factivitiesID'";
			$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());

		}else if($ntka_mtkaID == 10){

			$q_mactivities  = "UPDATE timekeepingtracking SET tktr_approvedRemark='disapproved', 
							tktr_approvedParticular='$disapprovedparticular', tktr_approvedBy='$applicant_id', 
							tktr_approvedAt='$createdAt' WHERE tktr_id='$factivitiesID'";
			$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());

		}else{

			$q_mactivities  = "UPDATE timekeepingactivities SET ta_approvedRemark='disapproved', 
							ta_approvedParticular='$disapprovedparticular', ta_approvedBy='$applicant_id', 
							ta_approvedAt='$createdAt' WHERE ta_id='$factivitiesID'";
			$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());

		}

		$q_actnotification  = "UPDATE notification_timekeepingactivities SET ntka_confirmAt='$createdAt', 
							ntka_confirmBy='$hris_EmpID' WHERE ntka_taID='$factivitiesID' and ntka_mtkaID='$ntka_mtkaID'";
		$r_actnotification 	= mysqli_query($conhris,$q_actnotification) or die(mysql_error());
		$ntkae_serial 		= 'ntkae'.substr(uniqid(), 5, 8);
		$q_empnotification 	= "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial','$factivitiesID',
							'$ntka_mtkaID','$factivityEmpID','FResponse','$disapprovedparticular','Disapproved','0','0000-00-00 00:00:00',
							'$hris_EmpID','$createdAt')";
		$r_empnotification 	= mysqli_query($conhris,$q_empnotification) or die(mysql_error());
		echo "Successfully Disapproved Activity";

	}

	// if($master_key === 'showcancelledactivitiesmodallationConfirmed'){

	// 	$factivitiesID 			= $_POST["factivityID"];
	// 	$ntka_mtkaID			= $_POST["ntka_mtkaID"];
	// 	$cancelledparticular 	= htmlspecialchars($_POST['cancelledparticular'], ENT_QUOTES);
	// 	$factivityEmpID 		= $_POST["factivityEmpID"];

	// 	if($ntka_mtkaID == 21 || $ntka_mtkaID == 22){

	// 		$q_mactivities  = "UPDATE timekeepingtracking SET tuo_approvedRemark='cancelled', 
	// 						tuo_approvedParticular='$cancelledparticular', tuo_approvedBy='$applicant_id', 
	// 						tuo_approvedAt='$createdAt' WHERE tou_id='$factivitiesID'";
	// 		$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());

	// 	}else if($ntka_mtkaID == 10){

	// 		$q_mactivities  = "UPDATE timekeepingactivities SET tktr_approvedRemark='cancelled', 
	// 						tktr_approvedParticular='$cancelledparticular', tktr_approvedBy='$applicant_id', 
	// 						tktr_approvedAt='$createdAt' WHERE tktr_id='$factivitiesID'";
	// 		$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());

	// 	}else{

	// 		$q_mactivities  = "UPDATE timekeepingtracking SET ta_approvedRemark='cancelled', 
	// 						ta_approvedParticular='$cancelledparticular', ta_approvedBy='$applicant_id', 
	// 						ta_approvedAt='$createdAt' WHERE ta_id='$factivitiesID'";
	// 		$r_mactivities 	= mysqli_query($conhris,$q_mactivities) or die(mysql_error());

	// 	}

	// 	$q_actnotification  = "UPDATE notification_timekeepingactivities SET ntka_confirmAt='$createdAt', 
	// 						ntka_confirmBy='$hris_EmpID' WHERE ntka_taID='$factivitiesID' and ntka_mtkaID='$ntka_mtkaID'";
	// 	$r_actnotification 	= mysqli_query($conhris,$q_actnotification) or die(mysql_error());

	// 	$ntkae_serial 		= 'ntkae'.substr(uniqid(), 5, 8);
	// 	$q_empnotification = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
	// 						'$factivitiesID','$ntka_mtkaID','$factivityEmpID','FResponse','$cancelledparticular','Cancelled',
	// 						'0','0000-00-00 00:00:00','$hris_EmpID','$createdAt')";
	// 	$r_empnotification = mysqli_query($conhris,$q_empnotification) or die(mysql_error());

	// 	echo "Successfully File Cancelled";

	// }

	include("conn_close.php");
	
 ?>