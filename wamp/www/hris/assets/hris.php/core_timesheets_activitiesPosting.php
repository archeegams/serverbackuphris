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

	if($master_key === 'showlistofmasterfilependingactivities'){

		$activityCount 	= 0;

		if($config_area === "mgc"){

			$q_notification = "SELECT * FROM notification_timekeepingactivitiesposting WHERE ntkap_confirmBy='0'";
		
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

			$q_notification = "SELECT * FROM notification_timekeepingactivitiesposting WHERE ntkap_compID in ('$selected_id') and ntkap_confirmBy='0'";
	 	
		}

		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		$d_notification = mysqli_num_rows($r_notification);
		if($d_notification > 0 ){
			while($d_notification = mysqli_fetch_assoc($r_notification)) {

				$ta_empID 		= $d_notification['ntkap_empID'];
				$factivitiesID 	= $d_notification['ntkap_taID'];
				$ntkap_mtkaID 	= $d_notification['ntkap_mtkaID'];
				$ntkap_id 		= $d_notification['ntkap_id'];
				$position 		= "unknown";

				$q_upnotification 	= "UPDATE notification_timekeepingactivitiesposting SET ntkap_clickBy='$hris_EmpID', 
									ntkap_clickAt='$datenowtime' WHERE ntkap_id='$ntkap_id' and ntkap_clickBy='0'";
				$r_upnotification 	= mysqli_query($conhris,$q_upnotification) or die(mysql_error());


				if($ntkap_mtkaID == 21 || $ntkap_mtkaID == 22){

					// overtime and undertime code here

					if($ntkap_mtkaID == 21){

						$tuo_category 	= "undertime";
						$mtkacolor 		= "danger";

					}else if($ntkap_mtkaID == 22){

						$tuo_category 	= "overtime";
						$mtkacolor 		= "success";

					}

					$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$factivitiesID'";
					$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
					$d_activities 	= mysqli_num_rows($r_activities);
					if($d_activities > 0 ){
						while($d_activities = mysqli_fetch_assoc($r_activities)) {

							$activityCount 			= $activityCount + 1;
							$tou_empID 				= $d_activities['tou_empID'];
							$factivitiesID 			= $d_activities['tou_id'];
							$position 				= "unknown";
							$tuo_particular 		= $d_activities['tuo_particular'];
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

									// $getName 		= $d_employee['FName'].' '.$d_employee['LName'];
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

			                if($d_activities['tuo_periodStartDate'] === $d_activities['tuo_periodEndDate']){

			                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodStartDate'])))
			                					.' '.$tuo_periodStartTime.' • '.$tuo_periodEndTime;

			                }else{

			                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodStartDate'])))
			                					.' '.$tuo_periodStartTime.' • '.strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodEndDate'])))
			                					.' '.$tuo_periodEndTime;
			                }

			                $tuo_category 	= $d_activities['tuo_category'];
							$mtka_type 		= $d_activities['tuo_remark'];

							echo '

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($tuo_category).'</div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">APPD : <b class="text-dark">'.strtoupper(date('M d, Y h:i A', strtotime($d_activities['tuo_approvedAt']))).'</b></p>
			                                </div>
			                            </div>
			                            <p class="text-muted mb-3">Filed : <b class="text-dark">'.
			                            	strtoupper(date('M d, Y h:i A', strtotime($d_activities['tuo_createdAt']))).'</b>
			                            	<br/>Particular : <b class="text-dark">'.htmlspecialchars_decode($tuo_particular, ENT_QUOTES).'</b>
			                            	<br/>Range : <b class="text-dark">'.$idPeriodDate.' *'.$tuo_consume.' hr</b>
			                            </p>
			                            <div class="d-flex align-items-start">

			                                <div class="flex-shrink-0 avatar-xs me-1">
			                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
			                                </div>
			                                <div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.strtoupper($memployeeName).'</h5>
			                                    <p class="mb-0">'.$position.'</p>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <div class="hstack gap-3">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Posting">
			                                            <a href="#" class="text-success" 
			                                            	id="posting*+*+*'.
			                                            	$factivitiesID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$ntkap_mtkaID.'">
			                                            	<i class="ri-file-mark-line align-bottom me-1"></i> FOR POSTING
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

				}else if($ntkap_mtkaID == 20){

					// suspension here 

				}else if($ntkap_mtkaID == 10){

					// tracking slip code here

				}else{

					$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
									WHERE ta.ta_id='$factivitiesID' and ta.ta_mtkaID=mtka.mtka_id";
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

									// $getName 	= $d_employee['FName'].' '.$d_employee['LName'];

									if($d_employee['MName'] === ""){
										$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
									}else{
										$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
									}
									$memployeeName 	= str_replace("-", " - ", $memployeeName);
								    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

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
								$numofdays = $d_activities['ta_periodDays'].' day';
							}else{
								$numofdays = $d_activities['ta_periodDays'].' days';
							}

							$activityCount = $activityCount + 1;

							if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){

			                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])))
			                					.' *'.$numofdays;

			                }else{

			                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])))
			                					.' • '.strtoupper(date("M d, Y", strtotime($d_activities['ta_periodEnd'])))
			                					.' *'.$numofdays;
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

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_activities['mtka_particular']).'</div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">APPD : <b class="text-dark">'.strtoupper(date('M d, Y h:i A', strtotime($d_activities['ta_approvedAt']))).'</b></p>
			                                </div>
			                            </div>

			                            <p class="text-muted mb-3">Filed : <b class="text-dark">'.
			                            	strtoupper(date('M d, Y h:i A', strtotime($d_activities['ta_createdAt']))).'</b>
			                            	<br/>Particular : <b class="text-dark">'.
			                            	$d_activities['ta_particular'].', '.$idPeriodDate.'</b></b>
			                            </p>
			                            <div class="d-flex align-items-start">

			                                <div class="flex-shrink-0 avatar-xs me-1">
			                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
			                                </div>
			                                <div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.strtoupper($memployeeName).'</h5>
			                                    <p class="mb-0">'.$position.'</p>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <div class="hstack gap-3">
			                                        
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Posting">
			                                            <a href="#" class="text-success" 
			                                            	id="posting*+*+*'.
			                                            	$factivitiesID.'*+*+*'.
			                                            	$mtka_type.'*+*+*'.
			                                            	$ntkap_mtkaID.'">
			                                            	<i class="ri-file-mark-line align-bottom me-1"></i> FOR POSTING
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
				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                	<div class="text-center p-5">
			                            <div class="ri-search-eye-line text-primary display-5" role="status">
			                                <span class="visually-hidden disable-5">Loading...</span>
			                            </div>
			                            <div class="mt-2">
			                                <h5 class="mt-2" id="searchresultName">" Hooray! "</h5>
                                        	<p class="text-muted mb-0">We did not find any Employee Activities for your Posting.</p>
			                            </div>
			                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
	    	';

		}

		echo '*#*#*'.$activityCount;

	}


	if($master_key === 'idPostingInformation'){

		$idPostKey 		= $_POST["idPostKey"];
		$idPostID 		= $_POST["idPostID"];
		$idPostTac 		= $_POST["idPostTac"];
		$ntka_mtkaID 	= $_POST["idPostmtkaID"];

		if($ntka_mtkaID == 21 || $ntka_mtkaID == 22){

			if($ntka_mtkaID == 21){

				$tuo_category 	= "undertime";
				$mtkacolor 		= "danger";

			}else if($ntka_mtkaID == 22){

				$tuo_category 	= "overtime";
				$mtkacolor 		= "success";

			}

			$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$idPostID'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$tou_empID 				= $d_activities['tou_empID'];
					$tou_id 				= $d_activities['tou_id'];
					$position 				= "unknown";
					$tuo_particular 		= $d_activities['tuo_particular'];
					$tuo_periodStartDate 	= $d_activities['tuo_periodStartDate'];
					$tuo_periodEndDate 		= $d_activities['tuo_periodEndDate'];
					$tuo_periodStartTime 	= date("h:i A", strtotime($d_activities['tuo_periodStartTime']));
					$tuo_periodEndTime 		= date("h:i A", strtotime($d_activities['tuo_periodEndTime']));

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

							// $getName 		= $d_employee['FName'].' '.$d_employee['LName'];

							if($d_employee['MName'] === ""){
								$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$memployeeName 	= str_replace("-", " - ", $memployeeName);
						    $memployeeName 	= strtoupper($memployeeName);
						    $memployeeName 	= str_replace(" - ", "-", $memployeeName);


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

	                if($d_activities['tuo_periodStartDate'] === $d_activities['tuo_periodEndDate']){

	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodStartDate'])))
	                					.', '.$tuo_periodStartTime.' • '.$tuo_periodEndTime;

	                }else{

	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodStartDate'])))
	                					.' '.$tuo_periodStartTime.' • '.strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodEndDate'])))
	                					.' '.$tuo_periodEndTime;
	                }

	                $tuo_category 	= $d_activities['tuo_category'];
					$mtka_type 		= $d_activities['tuo_remark'];

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($tuo_category).'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date('M d, Y h:i A', strtotime($d_activities['tuo_createdAt']))).'</p>
	                                </div>
	                            </div>
	                            <p class="text-muted mb-3">Particular : <b class="text-dark">'.htmlspecialchars_decode($tuo_particular, ENT_QUOTES).'</b><br/>Range : <b class="text-dark">'.$idPeriodDate.'</b></p>
	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-1">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">'.strtoupper($memployeeName).'</h5>
	                                    <p class="mb-0">'.$position.'</p>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <div class="hstack gap-3">
	                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Number of Days">
	                                            <a href="#" class="text-info"><i class="ri-file-mark-line align-bottom me-1"></i> '.$tuo_consume.' hrs</a>
	                                        </div>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </li>

					';

					echo '*+*+*'.
						$tuo_consume.'*+*+*'.
						ucwords($tuo_category).'*+*+*'.
						$mtka_type.'*+*+*'.
						$tou_id.'*+*+*'.
						$ntka_mtkaID;
				}
				
			}

		}else if($ntka_mtkaID == 10){


		}else{

			$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
							WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$idPostID'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$ta_empID 		= $d_activities['ta_empID'];
					$factivitiesID 	= $d_activities['ta_id'];
					$ta_mtkrID 		= $d_activities['ta_mtkrID'];
					$hr_remark 		= $d_activities['hr_remark'];
					$mtka_type 		= $d_activities['mtka_type'];
					$mtka_code 		= strtoupper($d_activities['mtka_code']);
					$mtka_particular 	= ucwords($d_activities['mtka_particular']);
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

	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])));

	                }else{

	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])))
	                					.' • '.strtoupper(date("M d, Y", strtotime($d_activities['ta_periodEnd'])));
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

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_activities['mtka_particular']).'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.$idPeriodDate.'</p>
	                                </div>
	                            </div>

	                            <p class="text-muted mb-3">Particular : <b class="text-dark">'.htmlspecialchars_decode($ta_particular, ENT_QUOTES).'</b></p>

	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-1">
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

					echo '*+*+*'.$mtka_particular;

				}
				

			}

		}


	}


	if($master_key === 'showpostingactivitymodalSave'){

		$factivitiesID 	= $_POST["idActivitiesID"];
		$hr_particular 	= htmlspecialchars($_POST['hr_particular'], ENT_QUOTES);
		$ta_mtkrID 		= $_POST["ta_mtkrID"];
		$hr_remark 		= $_POST["hr_remark"];
		if($hr_particular === ""){
			$hr_particular = "none";
		}
		$q_upactivities = "UPDATE timekeepingactivities SET hr_particular='$hr_particular', ta_mtkrID='$ta_mtkrID', hr_remark='$hr_remark', 
						hr_postingBy='$hris_EmpID', hr_postingAt='$datenowtime' WHERE ta_id='$factivitiesID'";
		$r_upactivities = mysqli_query($conhris,$q_upactivities) or die(mysql_error());
		$q_upnotification 	= "UPDATE notification_timekeepingactivitiesposting SET ntkap_confirmBy='$hris_EmpID', 
							ntkap_confirmAt='$datenowtime' WHERE ntkap_taID='$factivitiesID'";
		$r_upnotification 	= mysqli_query($conhris,$q_upnotification) or die(mysql_error());
		echo "Successfully Posted Activity";

	}

	if($master_key === 'periodTiemConsume'){

		$tuo_breakDeduction = $_POST["tuo_breakDeduction"];
		$tuo_consumeOrig 	= $_POST["tuo_consumeOrig"];
		$FinalTotalConsume 	= $tuo_consumeOrig - $tuo_breakDeduction;
		echo number_format($FinalTotalConsume,2);
		
	}

	if($master_key === 'showpostingoverundertimemodalConfirmationSave'){

		$tou_id 			= $_POST["tou_id"];
		$tou_mtkaID 		= $_POST["tou_mtkaID"];
		$tuo_postedRemark 	= $_POST["tuo_postedRemark"];
		$tuo_consume 		= $_POST["tuo_consume"];
		$tuo_breakDeduction = $_POST["tuo_breakDeduction"];
		$tuo_postedNotation = htmlspecialchars($_POST["tuo_postedNotation"], ENT_QUOTES);
		if($tuo_postedNotation === ""){
			$tuo_postedNotation = "none";
		}
		$q_upactivities = "UPDATE timekeepingoverundertime SET tuo_postedNotation='$tuo_postedNotation', tuo_postedRemark='$tuo_postedRemark', 
						tuo_consume='$tuo_consume', tuo_breakDeduction='$tuo_breakDeduction', tuo_postedBy='$hris_EmpID', 
						tuo_postedAt='$datenowtime' WHERE tou_id='$tou_id'";
		$r_upactivities = mysqli_query($conhris,$q_upactivities) or die(mysql_error());

		$q_upnotification 	= "UPDATE notification_timekeepingactivitiesposting SET ntkap_confirmBy='$hris_EmpID', 
							ntkap_confirmAt='$datenowtime' WHERE ntkap_taID='$tou_id' and ntkap_mtkaID='$tou_mtkaID'";
		$r_upnotification 	= mysqli_query($conhris,$q_upnotification) or die(mysql_error());
		echo "Successfully Posted Activity";

	}

	include("conn_close.php");
	
 ?>