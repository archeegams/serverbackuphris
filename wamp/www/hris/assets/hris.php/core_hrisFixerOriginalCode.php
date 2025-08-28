<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenow 		= date('Y/m/d H:i:s');
	$dateONLY 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];

	if($master_key === 'EmploymentWorkStatus'){

		$imageIcon 	= "assets/images/hris.icon/hris_dashboard.png";
		echo '

			<div class="card card-secondary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img src="'.$imageIcon.'" alt="" class="avatar-sm rounded-circle" >
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="card-text"><span class="fw-medium">Employment<br/>Work Status Monitoring</p>
                        </div>
                    </div>
                </div>
            </div>

		';

		$UniqueID 	= 0;
		$counter 	= 0;
		$q_EmpWorkStatusUnique 	= "SELECT DISTINCT(empws_appID) as appID FROM employmentworkstatus WHERE empws_status='pending' order by empws_appID";
		// $q_EmpWorkStatusUnique 	= "SELECT DISTINCT(empws_appID) as appID FROM employmentworkstatus order by empws_appID";
		$r_EmpWorkStatusUnique 	= mysqli_query($conhris,$q_EmpWorkStatusUnique) or die(mysql_error());
		$d_EmpWorkStatusUnique 	= mysqli_num_rows($r_EmpWorkStatusUnique);
		if($d_EmpWorkStatusUnique > 0 ){
			while($d_EmpWorkStatusUnique = mysqli_fetch_assoc($r_EmpWorkStatusUnique)) {

				$UniqueID		= $d_EmpWorkStatusUnique['appID'];
				$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id 
							and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and me.me_appID='$UniqueID'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}
						$getName = $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
						$positionName 	= $d_employee['mpos_particular'];
						$me_empwsID 	= $d_employee['me_empwsID'];
						

					}
				}else{
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$getName 		= "Unknown";
					$positionName 	= "No Position";
					$me_empwsID 	= 0;
				}
				// DATE_FORMAT(empws_periodStart,'%Y-%m-%d')<='$dateONLY')
				$q_EmpWorkStatus 	= "SELECT * FROM employmentworkstatus WHERE empws_appID='$UniqueID' and 
									DATE_FORMAT(empws_periodStart,'%Y-%m-%d')<='$dateONLY' order by empws_periodStart asc";
				$r_EmpWorkStatus 	= mysqli_query($conhris,$q_EmpWorkStatus) or die(mysql_error());
				$d_EmpWorkStatus 	= mysqli_num_rows($r_EmpWorkStatus);
				if($d_EmpWorkStatus > 0 ){
					while($d_EmpWorkStatus = mysqli_fetch_assoc($r_EmpWorkStatus)) {
						$empws_id			= $d_EmpWorkStatus['empws_id'];
						$empws_periodStart	= date('Y-m-d', strtotime($d_EmpWorkStatus['empws_periodStart']));
					}
				}else{
					$empws_id 			= "Error";
					$empws_periodStart 	= "Error";
				}
				
				if($me_empwsID != $empws_id){

					$counter = $counter + 1;
					if($empws_id != "Error"){

						$q_UpEmpWorkStatus = "UPDATE employmentworkstatus SET empws_status='active' WHERE empws_id='$empws_id'";
						$r_UpEmpWorkStatus = mysqli_query($conhris,$q_UpEmpWorkStatus) or die(mysql_error());

						$q_UpEmployee = "UPDATE masterfile_employee SET me_empwsID='$empws_id' WHERE me_appID='$UniqueID'";
						$r_UpEmployee = mysqli_query($conhris,$q_UpEmployee) or die(mysql_error());

					}
					
					if($getName === "Unknown"){

						$q_remove 	= "DELETE FROM employmentworkstatus WHERE empws_appID='$UniqueID'";
						$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());

					}

					echo '

						<div class="card card-success">
		                    <div class="card-body">
		                        <div class="d-flex align-items-center">
		                            <div class="flex-shrink-0">
		                                <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
		                            </div>
		                            <div class="flex-grow-1 ms-3">
		                                <p class="card-text"><span class="fw-medium">'.strtoupper($getName).' AppID#'.$UniqueID.'</span><br/>'.$positionName.'</p>
		                            </div>
		                        </div>
		                    </div>
		                    <div class="card-footer">
							    <div class="text-center">
							        <p class="card-text text-light link-light">Effective Date : '.$empws_periodStart.' WS#'.$empws_id.'</p>
							    </div>
							</div>
		                    
		                </div>

					';

				}				
				
			}
		}
		
		if($counter == 0){

			echo '

				<div class="card bg-secondary text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no Employment Work Status Error</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            A person who never made a mistake <cite title="never tried anything new.">never tried anything new.</cite>.
                        </footer>
                    </blockquote>
                </div>

			';

		}
	}

	if($master_key === 'EmploymentStatus'){

		$imageIcon 	= "assets/images/hris.icon/hris_dashboard.png";
		echo '

			<div class="card card-secondary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img src="'.$imageIcon.'" alt="" class="avatar-sm rounded-circle" >
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="card-text"><span class="fw-medium">Employment<br/>Employment Status Monitoring</p>
                        </div>
                    </div>
                </div>
            </div>

		';


		$UniqueID 	= 0;
		$counter 	= 0;
		// $q_EmpWorkStatusUnique 	= "SELECT DISTINCT(emps_appID) as appID FROM employmentstatus WHERE emps_status='pending' order by emps_appID";
		$q_EmpWorkStatusUnique 	= "SELECT DISTINCT(emps_appID) as appID FROM employmentstatus order by emps_appID";
		$r_EmpWorkStatusUnique 	= mysqli_query($conhris,$q_EmpWorkStatusUnique) or die(mysql_error());
		$d_EmpWorkStatusUnique 	= mysqli_num_rows($r_EmpWorkStatusUnique);
		if($d_EmpWorkStatusUnique > 0 ){
			while($d_EmpWorkStatusUnique = mysqli_fetch_assoc($r_EmpWorkStatusUnique)) {

				$UniqueID		= $d_EmpWorkStatusUnique['appID'];
				$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

				$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$UniqueID'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}
						$getName 	= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
						$me_empsID 	= $d_employee['me_empsID'];
						

					}
				}else{
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$getName 		= "Unknown";
					$me_empsID 		= 0;
				}
				// DATE_FORMAT(emps_periodDate,'%Y-%m-%d')<='$dateONLY')
				$q_EmpWorkStatus 	= "SELECT * FROM employmentstatus WHERE emps_appID='$UniqueID' and 
									DATE_FORMAT(emps_periodDate,'%Y-%m-%d')<='$dateONLY' order by emps_periodDate asc";
				$r_EmpWorkStatus 	= mysqli_query($conhris,$q_EmpWorkStatus) or die(mysql_error());
				$d_EmpWorkStatus 	= mysqli_num_rows($r_EmpWorkStatus);
				if($d_EmpWorkStatus > 0 ){
					while($d_EmpWorkStatus = mysqli_fetch_assoc($r_EmpWorkStatus)) {
						$emps_id			= $d_EmpWorkStatus['emps_id'];
						$emps_mesID			= $d_EmpWorkStatus['emps_mesID'];
						$emps_periodDate	= date('Y-m-d', strtotime($d_EmpWorkStatus['emps_periodDate']));
					}
				}else{
					$emps_id 			= "Error";
					$emps_periodDate 	= "Error";
					$emps_mesID			= "Error";
				}


				if($me_empsID != $emps_id){

					$counter = $counter + 1;
					if($emps_id != "Error"){

						if($emps_mesID != "Error"){

							if($emps_mesID == 1){

								$q_UpEmpWorkStatus = "UPDATE employmentstatus SET emps_status='active' WHERE emps_id='$emps_id'";
								$r_UpEmpWorkStatus = mysqli_query($conhris,$q_UpEmpWorkStatus) or die(mysql_error());

								$q_UpEmployee = "UPDATE masterfile_employee SET me_empsID='$emps_id' WHERE me_appID='$UniqueID'";
								$r_UpEmployee = mysqli_query($conhris,$q_UpEmployee) or die(mysql_error());

							}else{

								$q_timeLine = "UPDATE applicanttimeline SET apptl_status='inactive' WHERE apptl_appID='$UniqueID'";
								$r_timeLine = mysqli_query($conhris,$q_timeLine) or die(mysql_error());

								$q_empDesignation = "UPDATE employmentdesignation SET empd_status='inactive' WHERE empd_appID='$UniqueID'";
								$r_empDesignation = mysqli_query($conhris,$q_empDesignation) or die(mysql_error());

								$q_empStatus = "UPDATE employmentstatus SET emps_status='inactive' WHERE emps_appID='$UniqueID'";
								$r_empStatus = mysqli_query($conhris,$q_empStatus) or die(mysql_error());

								$q_empStatus = "UPDATE employmentstatus SET emps_status='inactive' WHERE emps_appID='$UniqueID'";
								$r_empStatus = mysqli_query($conhris,$q_empStatus) or die(mysql_error());

								$q_empWStatus = "UPDATE employmentworkstatus SET empws_status='inactive' WHERE empws_appID='$UniqueID'";
								$r_empWStatus = mysqli_query($conhris,$q_empWStatus) or die(mysql_error());

								$q_empRate = "UPDATE employmentrate SET empr_status='inactive' WHERE empr_appID='$UniqueID'";
								$r_empRate = mysqli_query($conhris,$q_empRate) or die(mysql_error());

								$q_empAllowance = "UPDATE employmentallowances SET empa_status='inactive' WHERE empa_appID='$UniqueID'";
								$r_empAllowance = mysqli_query($conhris,$q_empAllowance) or die(mysql_error());

								$q_UpEmployee = "UPDATE masterfile_employee SET me_empsID='$emps_id' WHERE me_appID='$UniqueID'";
								$r_UpEmployee = mysqli_query($conhris,$q_UpEmployee) or die(mysql_error());

							}

						}

					}

					if($getName === "Unknown"){

						$q_remove 	= "DELETE FROM employmentstatus WHERE emps_appID='$UniqueID'";
						$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());

					}

					echo '

						<div class="card card-success">
		                    <div class="card-body">
		                        <div class="d-flex align-items-center">
		                            <div class="flex-shrink-0">
		                                <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
		                            </div>
		                            <div class="flex-grow-1 ms-3">
		                                <p class="card-text"><span class="fw-medium">'.strtoupper($getName).'</span><br/>AppID#'.$UniqueID.'</p>
		                            </div>
		                        </div>
		                    </div>
		                    <div class="card-footer">
							    <div class="text-center">
							        <p class="card-text text-light link-light">Effective Date : '.$emps_periodDate.' ES#'.$emps_id.' ME#'.$me_empsID.' '.$emps_mesID.'</p>
							    </div>
							</div>
		                    
		                </div>

					';

				}				
				
			}
		}
		
		if($counter == 0){

			echo '

				<div class="card bg-secondary text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no Employment Status Error</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            A person who never made a mistake <cite title="never tried anything new.">never tried anything new.</cite>.
                        </footer>
                    </blockquote>
                </div>

			';

		}


		// $counter 	= 0;
		// $q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
		// 			masterfile_position as mpos, employmentstatus as emps, branch as br, 
		// 			company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id 
		// 			and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
		// 			br.comp_id=com.comp_id order by emps.emps_periodDate desc";
		// $r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		// $d_employee	= mysqli_num_rows($r_employee);
		// if($d_employee > 0 ){
		// 	while($d_employee = mysqli_fetch_assoc($r_employee)) {

		// 		$EmpID 			= $d_employee['EmpID'];
		// 		$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
		// 		$positionName 	= $d_employee['mpos_particular'];
		// 		$me_companyID 	= $d_employee['me_companyID'];
		// 		$me_appID 		= $d_employee['me_appID'];
		// 		$comp_name 		= $d_employee['comp_name'];
		// 		$branch 		= $d_employee['branch_name'];
		// 		$me_empsID 		= $d_employee['me_empsID'];
		// 		$emps_mesID 	= $d_employee['emps_mesID'];
		// 		$branch 		= $d_employee['branch_name'];

		// 		if($d_employee['CallSign'] === '*'){
		// 			$CallSign 	= '';
		// 		}else{
		// 			$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
		// 		}

		// 		$periodHired	= date('Y-m-d', strtotime($d_employee['emps_periodDate']));
		// 		// $q_mempStatus 	= "SELECT * from masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
		// 		// $r_mempStatus 	= mysqli_query($conhris,$q_mempStatus) or die(mysql_error());
		// 		// $d_mempStatus 	= mysqli_num_rows($r_mempStatus);
		// 		// if($d_mempStatus > 0 ){
		// 		// 	while($d_mempStatus = mysqli_fetch_assoc($r_mempStatus)) {
		// 		// 		$gettempid = $d_mempStatus['mes_particular'];
		// 		// 	}
		// 		// }

		// 		$q_empStatus 	= "SELECT * from employmentstatus WHERE emps_appID='$me_appID' order by emps_id desc limit 0,1";
		// 		$r_empStatus 	= mysqli_query($conhris,$q_empStatus) or die(mysql_error());
		// 		$d_empStatus 	= mysqli_num_rows($r_empStatus);
		// 		if($d_empStatus > 0 ){
		// 			while($d_empStatus = mysqli_fetch_assoc($r_empStatus)) {
		// 				$periodIDES = $d_empStatus['emps_id'];
		// 				$emps_mesID = $d_empStatus['emps_mesID'];

		// 				$q_mempStatus 	= "SELECT * from masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
		// 				$r_mempStatus 	= mysqli_query($conhris,$q_mempStatus) or die(mysql_error());
		// 				$d_mempStatus 	= mysqli_num_rows($r_mempStatus);
		// 				if($d_mempStatus > 0 ){
		// 					while($d_mempStatus = mysqli_fetch_assoc($r_mempStatus)) {
		// 						$mes_particular = $d_mempStatus['mes_particular'];
		// 					}
		// 				}else{
		// 					$mes_particular = "Unknown";
		// 				}
		// 				$periodEnd	= date('Y-m-d', strtotime($d_empStatus['emps_periodDate']));
		// 				$periodDetails = $mes_particular.' : '.$periodEnd;
		// 			}
		// 		}else{

		// 			$periodIDES 	= 0;
		// 			$periodDetails 	= 'Unknown : '.$periodHired;

		// 		}

		// 		$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
		// 		if (@getimagesize($src)) {
		// 			$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
		// 		}else{
		// 			$imagesource = "../../motormate_hrms/dist/img/temp.png";
		// 		}

				
		// 		$periodOne 		= date_create($datenow);
		// 		$periodTwo 		= date_create($periodHired);
		// 		$diff 			= date_diff($periodOne,$periodTwo);
		// 		$periodDays  	= $diff->format("%a");

				
		// 		if($periodHired <= $datenow){

		// 			if($emps_mesID == 1 || $emps_mesID == 21){

		// 				$bgcolor = "success";

		// 			}else{

		// 				$bgcolor = "danger";

		// 				$q_timeLine = "UPDATE applicanttimeline SET apptl_status='inactive' WHERE apptl_appID='$me_appID'";
		// 				$r_timeLine = mysqli_query($conhris,$q_timeLine) or die(mysql_error());

		// 				$q_empDesignation = "UPDATE employmentdesignation SET empd_status='inactive' WHERE empd_appID='$me_appID'";
		// 				$r_empDesignation = mysqli_query($conhris,$q_empDesignation) or die(mysql_error());

		// 				$q_empStatus = "UPDATE employmentstatus SET emps_status='inactive' WHERE emps_appID='$me_appID'";
		// 				$r_empStatus = mysqli_query($conhris,$q_empStatus) or die(mysql_error());

		// 				$q_empStatus = "UPDATE employmentstatus SET emps_status='inactive' WHERE emps_appID='$me_appID'";
		// 				$r_empStatus = mysqli_query($conhris,$q_empStatus) or die(mysql_error());

		// 				$q_empWStatus = "UPDATE employmentworkstatus SET empws_status='inactive' WHERE empws_appID='$me_appID'";
		// 				$r_empWStatus = mysqli_query($conhris,$q_empWStatus) or die(mysql_error());

		// 				$q_empRate = "UPDATE employmentrate SET empr_status='inactive' WHERE empr_appID='$me_appID'";
		// 				$r_empRate = mysqli_query($conhris,$q_empRate) or die(mysql_error());

		// 				$q_empAllowance = "UPDATE employmentallowances SET empa_status='inactive' WHERE empa_appID='$me_appID'";
		// 				$r_empAllowance = mysqli_query($conhris,$q_empAllowance) or die(mysql_error());

		// 			}

					

		// 			if($periodIDES === $me_empsID){

		// 				$spancolor = "info";
		// 				if($periodDays > 1){
		// 					$days = "Days";
		// 				}else{
		// 					$days = "Day";
		// 				}

		// 			}else{

		// 				$counter = $counter + 1;

		// 				$spancolor = "danger";
		// 				if($periodDays > 1){
		// 					$days = "Days Error";
		// 				}else{
		// 					$days = "Day Error";
		// 				}

		// 				if($periodIDES > 0){
		// 					$q_employeeInfo = "UPDATE masterfile_employee SET me_empsID='$periodIDES' WHERE me_appID='$me_appID'";
		// 					$r_employeeInfo = mysqli_query($conhris,$q_employeeInfo) or die(mysql_error());
		// 				}

		// 				echo '

		// 					<div class="card card-'.$bgcolor.'">
		// 	                    <div class="card-body">
		// 	                        <div class="d-flex align-items-center">
		// 	                            <div class="flex-shrink-0">
		// 	                                <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
		// 	                            </div>
		// 	                            <div class="flex-grow-1 ms-3">
		// 	                                <p class="card-text"><span class="fw-medium">'.strtoupper($getName).'</span> ('.$positionName.')<br/>started last '.$periodHired.'.</p>
		// 	                            </div>
		// 	                        </div>
		// 	                    </div>
		// 	                    <div class="card-footer">
		// 	                        <div class="text-center">
		// 	                            <h6 class="mb-1 text-light">'.$periodDetails.' <span class="badge bg-'.$spancolor.' align-middle">'.$periodDays.' '.$days.'</span></h6>
		// 	                            <p class="card-text text-light link-light">'.strtoupper($comp_name).', '.ucwords(strtolower($branch)).'</p>
		// 	                        </div>
		// 	                    </div>
		// 	                </div>

		// 				';
						
		// 			}

					
					
					

		// 		}else{

		// 			$counter = $counter + 1;

		// 			echo '

		// 				<div class="card card-info">
		//                     <div class="card-body">
		//                         <div class="d-flex align-items-center">
		//                             <div class="flex-shrink-0">
		//                                 <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
		//                             </div>
		//                             <div class="flex-grow-1 ms-3">
		//                                 <p class="card-text"><span class="fw-medium">'.strtoupper($getName).'</span> ('.$positionName.')<br/>started last '.$periodHired.'.</p>
		//                             </div>
		//                         </div>
		//                     </div>
		//                     <div class="card-footer">
		//                         <div class="text-center">
		//                             <h6 class="mb-1 text-light">'.$periodDetails.' <span class="badge bg-danger align-middle">'.$periodDays.' '.$days.'</span></h6>
		//                             <p class="card-text text-light link-light">'.strtoupper($comp_name).', '.ucwords(strtolower($branch)).'</p>
		//                         </div>
		//                     </div>
		//                 </div>

		// 			';
		// 		}


		// 	}

		// }

		// if($counter == 0){

		// 	echo '

		// 		<div class="card bg-warning text-white text-center p-3">
        //             <blockquote class="card-blockquote m-0">
        //                 <p>You are safe no Employment Status Error</p>
        //                 <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
        //                     A person who never made a mistake <cite title="never tried anything new.">never tried anything new.</cite>.
        //                 </footer>
        //             </blockquote>
        //         </div>

		// 	';

		// }

	}


	if($master_key === 'EmploymentDesignation'){

		$counter 	= 0;
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, branch as br, company as com WHERE me.me_empdID=empd.empd_id 
					and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
					br.comp_id=com.comp_id order by empd.empd_effectiveDate desc";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$positionName 	= $d_employee['mpos_particular'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];
				$comp_name 		= $d_employee['comp_name'];
				$branch 		= $d_employee['branch_name'];
				$me_empdID 		= $d_employee['me_empdID'];
				$branch 		= $d_employee['branch_name'];

				if($d_employee['CallSign'] === '*'){
					$CallSign 	= '';
				}else{
					$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
				}

				$effectiveDate	= date('Y-m-d', strtotime($d_employee['empd_effectiveDate']));
				// $periodHired	= date('Y-m-d', strtotime($d_employee['emps_periodDate']));
				// $q_mempStatus 	= "SELECT * from masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
				// $r_mempStatus 	= mysqli_query($conhris,$q_mempStatus) or die(mysql_error());
				// $d_mempStatus 	= mysqli_num_rows($r_mempStatus);
				// if($d_mempStatus > 0 ){
				// 	while($d_mempStatus = mysqli_fetch_assoc($r_mempStatus)) {
				// 		$gettempid = $d_mempStatus['mes_particular'];
				// 	}
				// }

				$q_empDesignation 	= "SELECT * from employmentdesignation WHERE empd_appID='$me_appID' order by empd_id desc limit 0,1";
				$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
				$d_empDesignation 	= mysqli_num_rows($r_empDesignation);
				if($d_empDesignation > 0 ){
					while($d_empDesignation = mysqli_fetch_assoc($r_empDesignation)) {
						$periodIDES = $d_empDesignation['empd_id'];

						// $q_mempStatus 	= "SELECT * from masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
						// $r_mempStatus 	= mysqli_query($conhris,$q_mempStatus) or die(mysql_error());
						// $d_mempStatus 	= mysqli_num_rows($r_mempStatus);
						// if($d_mempStatus > 0 ){
						// 	while($d_mempStatus = mysqli_fetch_assoc($r_mempStatus)) {
						// 		$mes_particular = $d_mempStatus['mes_particular'];
						// 	}
						// }else{
						// 	$mes_particular = "Unknown";
						// }
						$periodEnd	= date('Y-m-d', strtotime($d_empDesignation['empd_effectiveDate']));
						$periodDetails = 'ReAssigned : '.$periodEnd;
					}
				}else{

					$periodIDES 	= 0;
					$periodDetails 	= 'ReAssigned : Unknown';

				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				
				if($effectiveDate <= $datenow){

					if($periodIDES === $me_empdID){

						// echo '

						// 	<div class="card card-success">
			            //         <div class="card-body">
			            //             <div class="d-flex align-items-center">
			            //                 <div class="flex-shrink-0">
			            //                     <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
			            //                 </div>
			            //                 <div class="flex-grow-1 ms-3">
			            //                     <p class="card-text"><span class="fw-medium">'.strtoupper($getName).'</span> ('.$positionName.')<br/>started last '.$effectiveDate.'.</p>
			            //                 </div>
			            //             </div>
			            //         </div>
			            //         <div class="card-footer">
			            //             <div class="text-center">
			            //                 <h6 class="mb-1 text-light">'.$periodDetails.' <span class="badge bg-dark align-middle">Ok</span></h6>
			            //                 <p class="card-text text-light link-light">'.strtoupper($comp_name).', '.ucwords(strtolower($branch)).'</p>
			            //             </div>
			            //         </div>
			            //     </div>

						// ';

					}else{

						$counter = $counter + 1;

						if($periodIDES > 0){
							$q_employeeInfo = "UPDATE masterfile_employee SET me_empdID='$periodIDES' WHERE me_appID='$me_appID'";
							$r_employeeInfo = mysqli_query($conhris,$q_employeeInfo) or die(mysql_error());
						}

						echo '

							<div class="card card-info">
			                    <div class="card-body">
			                        <div class="d-flex align-items-center">
			                            <div class="flex-shrink-0">
			                                <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
			                            </div>
			                            <div class="flex-grow-1 ms-3">
			                                <p class="card-text"><span class="fw-medium">'.strtoupper($getName).'</span> ('.$positionName.')<br/>started last '.$effectiveDate.'.</p>
			                            </div>
			                        </div>
			                    </div>
			                    <div class="card-footer">
			                        <div class="text-center">
			                            <h6 class="mb-1 text-light">'.$periodDetails.' <span class="badge bg-danger align-middle">Error</span></h6>
			                            <p class="card-text text-light link-light">'.strtoupper($comp_name).', '.ucwords(strtolower($branch)).'</p>
			                        </div>
			                    </div>
			                </div>

						';
						
						
					}

				}

			}

		}

		if($counter == 0){

			echo '

				<div class="card bg-info text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no Employment Reassignment Error</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            A person who never made a mistake <cite title="never tried anything new.">never tried anything new.</cite>.
                        </footer>
                    </blockquote>
                </div>

			';

		}

	}










	include("conn_close.php");
	
 ?>