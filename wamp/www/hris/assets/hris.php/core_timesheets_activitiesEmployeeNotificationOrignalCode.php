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

	if($master_key === 'getPendingActivities'){

		$activityCount 	= 0;
		$q_notification = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE ntkae_empID='$hris_EmpID' and ntkae_clickBy=0";
		// $q_notification = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE ntkae_empID='$hris_EmpID'";
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		$d_notification = mysqli_num_rows($r_notification);
		if($d_notification > 0 ){
			while($d_notification = mysqli_fetch_assoc($r_notification)) {

				$ntkae_particular 	= htmlspecialchars_decode($d_notification['ntkae_particular'], ENT_QUOTES);
				$ntkae_createdAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_notification['ntkae_createdAt'])));
				$ntkae_createdBy 	= $d_notification['ntkae_createdBy'];
				$ntkae_status 	= strtoupper($d_notification['ntkae_status']);
				$ntkae_taID 	= $d_notification['ntkae_taID'];
				$ntkae_mtkaID 	= $d_notification['ntkae_mtkaID'];
				$ntkae_id 		= $d_notification['ntkae_id'];
				$ntkae_notation = $d_notification['ntkae_notation'];

				if($ntkae_status === "DISAPPROVED"){
										                        
                    $textcolor = "danger";

                }else if($ntkae_status === "CANCELLED"){
                    
                    $textcolor = "danger";

                }else{

                	$textcolor = "success";

                }

				if($ntkae_notation === "FResponse"){

					if($ntkae_mtkaID == 21 || $ntkae_mtkaID == 22){

						// overtime and undertime code here

					}else if($ntkae_mtkaID == 20){

						// suspension here 


					}else if($ntkae_mtkaID == 10){

						// tracking slip code here

					}else{

						$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
										WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$ntkae_taID'";
						$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
						$d_activities 	= mysqli_num_rows($r_activities);
						if($d_activities > 0 ){
							while($d_activities = mysqli_fetch_assoc($r_activities)) {

								$ta_empID 	= $d_activities['ta_empID'];
								$activityID = $d_activities['ta_id'];
								$position 	= "unknown";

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

								$ta_createdAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['ta_createdAt'])));
								$ta_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['ta_approvedAt'])));
								$ta_approvedBy 	= $d_activities['ta_approvedBy'];
								$q_empAprID = "SELECT * FROM masterfile_employee WHERE EmpID='$ntkae_createdBy'";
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

								echo '

									<li class="list-group-item border-bottom border-top border-dashed">
				                        <div>
				                            <div class="d-flex align-items-start">
				                                <div class="flex-grow-1">
				                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_activities['mtka_particular']).'</div>
				                                </div>
				                                <div class="flex-shrink-0">
				                                    <p class="text-muted fs-sm">Filed : '.$ta_createdAt.'</p>
				                                </div>
				                            </div>

				                            <p class="text-muted mb-2">Particular : '.$d_activities['ta_particular'].', '.$idPeriodDate.'</p>
				                            <p class="text-'.$textcolor.' mb-4">Notation : '.$ntkae_particular.', '.$ntkae_status.' last '.$ntkae_createdAt.'</p>


				                            <div class="d-flex align-items-start">

				                                <div class="flex-shrink-0 avatar-xs me-3">
				                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
				                                </div>
				                                <div class="flex-grow-1 text-muted">
				                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
				                                    <p class="mb-0">'.$position.'</p>
				                                </div>';

				                                echo '
				                                	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceAprID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
							                                    <div class="flex-shrink-0">
		                                							<div class="hstack gap-3">';

		                                							echo '
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" class="text-center">
								                                            <a href="#" class="text-success"><i class="ri-article-line align-bottom me-1"></i> FILING OF ACTIVITIES</a>
								                                        </div>
								                                   	';

							                                    // if($ntkae_status === "DISAPPROVED"){
											                        
												                //     echo '
								                                //         <div data-bs-toggle="tooltip" data-bs-placement="top" class="text-center">
								                                //             <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$ntkae_status.'</a>
								                                //         </div>
								                                //    	';

								                                // }else if($ntkae_status === "CANCELLED"){
											                        
								                                //     echo '
								                                //         <div data-bs-toggle="tooltip" data-bs-placement="top" class="text-center">
								                                //             <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$ntkae_status.'</a>
								                                //         </div>
								                                //    	';

							                                    // }else{

							                                    // 	echo '
								                                //         <div data-bs-toggle="tooltip" data-bs-placement="top" class="text-center">
								                                //             <a href="#" class="text-success"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$ntkae_status.'</a>
								                                //         </div>
								                                //    	';

							                                    // }
							                                    
							                                	echo '</div>
		                            							</div>
		                            						</div>
					                                    </div>
					                                </div>
							                    ';

				                            echo '</div>
				                        </div>
				                    </li>

								';

							}
							
						}


					}

						



				}else if($ntkae_notation === "RCancel"){

					$q_rCancel 	= "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_taID='$ntkae_taID'";
					$r_rCancel 	= mysqli_query($conhris,$q_rCancel) or die(mysql_error());
					$d_rCancel 	= mysqli_num_rows($r_rCancel);
					if($d_rCancel > 0 ){
						while($d_rCancel = mysqli_fetch_assoc($r_rCancel)) {

							$ntkarca_particular = htmlspecialchars_decode($d_rCancel['ntkarca_particular'], ENT_QUOTES);
							$ntkarca_createdAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_rCancel['ntkarca_createdAt'])));
							$ntkarca_mtkaID 	= $d_rCancel['ntkarca_mtkaID'];
						}
					}else{

						$ntkarca_particular = "Error";
						$ntkarca_createdAt 	= "Error";
						$ntkarca_mtkaID 	= 0;

					}


					if($ntkae_mtkaID == 21 || $ntkae_mtkaID == 22){

						// overtime and undertime code here

					}else if($ntkae_mtkaID == 20){

						// suspension here 


					}else if($ntkae_mtkaID == 10){

						// tracking slip code here

					}else{


						$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
										WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$ntkae_taID'";
						$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
						$d_activities 	= mysqli_num_rows($r_activities);
						if($d_activities > 0 ){
							while($d_activities = mysqli_fetch_assoc($r_activities)) {

								$ta_empID 	= $d_activities['ta_empID'];
								$activityID = $d_activities['ta_id'];
								$position 	= "unknown";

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

								$ta_createdAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['ta_createdAt'])));
								$ta_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['ta_approvedAt'])));
								$ta_approvedBy 	= $d_activities['ta_approvedBy'];
								$q_empAprID = "SELECT * FROM masterfile_employee WHERE EmpID='$ntkae_createdBy'";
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

								echo '

									<li class="list-group-item border-bottom border-top border-dashed">
				                        <div>
				                            <div class="d-flex align-items-start">
				                                <div class="flex-grow-1">
				                                    <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_activities['mtka_particular']).'</div>
				                                </div>
				                                <div class="flex-shrink-0">
				                                    <p class="text-muted fs-sm">Filed : '.$ta_createdAt.'</p>
				                                </div>
				                            </div>

				                            <p class="text-muted mb-2">Particular : '.$d_activities['ta_particular'].', '.$idPeriodDate.'</p>
				                            <p class="text-danger mb-2">Reason Request : '.$ntkarca_particular.',<br/>Requested Last : '.$ntkarca_createdAt.'</p>
				                            <p class="text-'.$textcolor.' mb-4">Reponse : '.$ntkae_particular.', last '.$ntkae_createdAt.'</p>

				                            <div class="d-flex align-items-start">

				                                <div class="flex-shrink-0 avatar-xs me-3">
				                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
				                                </div>
				                                <div class="flex-grow-1 text-muted">
				                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
				                                    <p class="mb-0">'.$position.'</p>
				                                </div>';

				                                echo '
				                                	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceAprID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
							                                    <div class="flex-shrink-0">
		                                							<div class="hstack gap-3">';

		                                							echo '
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-article-line align-bottom me-1"></i> CANCELLATION REQUEST</a>
								                                        </div>
								                                   	';

							                                    // if($ntkae_status === "DISAPPROVED"){
											                        
												                //     echo '
								                                //         <div data-bs-toggle="tooltip" data-bs-placement="top" class="text-center">
								                                //             <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$ntkae_status.'</a>
								                                //         </div>
								                                //    	';

								                                // }else if($ntkae_status === "CANCELLED"){
											                        
								                                //     echo '
								                                //         <div data-bs-toggle="tooltip" data-bs-placement="top" class="text-center">
								                                //             <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$ntkae_status.'</a>
								                                //         </div>
								                                //    	';

							                                    // }else{

							                                    // 	echo '
								                                //         <div data-bs-toggle="tooltip" data-bs-placement="top" class="text-center">
								                                //             <a href="#" class="text-success"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$ntkae_status.'</a>
								                                //         </div>
								                                //    	';

							                                    // }
							                                    
							                                	echo '</div>
		                            							</div>
		                            						</div>
					                                    </div>
					                                </div>
							                    ';

				                            echo '</div>
				                        </div>
				                    </li>

								';

							}
							
						}
						
					}

					


				}else if($ntkae_notation === "RChange"){


					if($ntkae_mtkaID == 21 || $ntkae_mtkaID == 22){

						// overtime and undertime code here

					}else if($ntkae_mtkaID == 20){

						// suspension here 


					}else if($ntkae_mtkaID == 10){

						// tracking slip code here

					}else{


					}


				}

					

			}
		}

		$q_notification = "UPDATE notification_timekeepingactivitiesemployee SET ntkae_clickAt='$datenowtime', 
						ntkae_clickBy='$hris_EmpID' WHERE ntkae_empID='$hris_EmpID' and ntkae_clickBy=0";
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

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

				$ta_empID 	= $d_activities['ta_empID'];
				$activityID = $d_activities['ta_id'];
				$position 	= "unknown";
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
		$idActEmpID 	= $_POST["idActEmpID"];
		$q_activities  	= "UPDATE timekeepingactivities SET ta_approvedRemark='approved', 
						ta_approvedBy='$hris_EmpID', ta_approvedAt='$datenowtime' 
						WHERE ta_id='$idActivitiesID'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

		$q_notify  	= "UPDATE notification_timekeepingactivities SET ntka_confirmAt='$datenowtime', 
					ntka_confirmBy='$hris_EmpID' WHERE ntka_taID='$idActivitiesID'";
		$r_notify 	= mysqli_query($conhris,$q_notify) or die(mysql_error());

		$ntkae_serial 	= 'ntka'.substr(uniqid(), 5, 8);
		$q_notification = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
						'$idActivitiesID','$idActEmpID','','Approved','0','0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

		echo "Successfully Approved";

	}

	if($master_key === 'idActivityDisapprovedConfirmed'){

		$idActivitiesID 			= $_POST["idActivitiesID"];
		$DSta_approvedParticular 	= htmlspecialchars($_POST['DSta_approvedParticular'], ENT_QUOTES);
		$idActEmpID 				= $_POST["idActEmpID"];

		$q_activities  	= "UPDATE timekeepingactivities SET ta_approvedRemark='disapproved', 
						ta_approvedParticular='$DSta_approvedParticular', ta_approvedBy='$hris_EmpID', 
						ta_approvedAt='$datenowtime' WHERE ta_id='$idActivitiesID'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

		$q_notify  	= "UPDATE notification_timekeepingactivities SET ntka_confirmAt='$datenowtime', 
					ntka_confirmBy='$hris_EmpID' WHERE ntka_taID='$idActivitiesID'";
		$r_notify 	= mysqli_query($conhris,$q_notify) or die(mysql_error());

		$ntkae_serial 	= 'ntka'.substr(uniqid(), 5, 8);
		$q_notification = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
						'$idActivitiesID','$idActEmpID','$DSta_approvedParticular','Disapproved','0','0000-00-00 00:00:00',
						'$hris_EmpID','$datenowtime')";
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

		echo "Successfully Disapproved";

	}

	if($master_key === 'idActivityCancellationConfirmed'){

		$idActivitiesID 			= $_POST["idActivitiesID"];
		$Cta_approvedParticular 	= htmlspecialchars($_POST['Cta_approvedParticular'], ENT_QUOTES);
		$idActEmpID 				= $_POST["idActEmpID"];

		$q_activities  	= "UPDATE timekeepingactivities SET ta_approvedRemark='cancelled', 
						ta_approvedParticular='$Cta_approvedParticular', ta_approvedBy='$hris_EmpID', 
						ta_approvedAt='$datenowtime' WHERE ta_id='$idActivitiesID'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

		$q_notify  	= "UPDATE notification_timekeepingactivities SET ntka_confirmAt='$datenowtime', 
					ntka_confirmBy='$hris_EmpID' WHERE ntka_taID='$idActivitiesID'";
		$r_notify 	= mysqli_query($conhris,$q_notify) or die(mysql_error());

		$ntkae_serial 	= 'ntka'.substr(uniqid(), 5, 8);
		$q_notification = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
						'$idActivitiesID','$idActEmpID','$Cta_approvedParticular','Cancelled','0','0000-00-00 00:00:00',
						'$hris_EmpID','$datenowtime')";
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

		echo "Successfully Cancelled";

	}

	include("conn_close.php");
	
 ?>