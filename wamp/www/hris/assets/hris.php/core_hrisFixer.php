<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y-m-d H:i:s');
	$dateONLY 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];

	if($master_key === 'EmploymentRate'){

		$imageIcon 	= "assets/images/hris.icon/hris_dashboard.png";
		echo '

			<div class="card card-secondary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img src="'.$imageIcon.'" alt="" class="avatar-sm rounded-circle" >
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="card-text"><span class="fw-medium">Employment<br/>Rate Monitoring</p>
                        </div>
                    </div>
                </div>
            </div>

		';

		$UniqueID 	= 0;
		$counter 	= 0;
		$q_EmpWorkStatusUnique 	= "SELECT DISTINCT(empr_appID) as appID FROM employmentrate WHERE empr_status='pending' order by empr_appID";
		// $q_EmpWorkStatusUnique 	= "SELECT DISTINCT(empr_appID) as appID FROM employmentrate order by empr_appID";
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
						$me_emprID 	= $d_employee['me_emprID'];
						

					}
				}else{
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$getName 		= "Unknown";
					$me_emprID 		= 0;
				}

				// DATE_FORMAT(empr_periodDate,'%Y-%m-%d')<='$dateONLY')
				$q_EmpWorkStatus 	= "SELECT * FROM employmentrate WHERE empr_appID='$UniqueID' and 
									DATE_FORMAT(empr_periodDate,'%Y-%m-%d')<='$dateONLY' order by empr_periodDate asc";
				$r_EmpWorkStatus 	= mysqli_query($conhris,$q_EmpWorkStatus) or die(mysql_error());
				$d_EmpWorkStatus 	= mysqli_num_rows($r_EmpWorkStatus);
				if($d_EmpWorkStatus > 0 ){
					while($d_EmpWorkStatus = mysqli_fetch_assoc($r_EmpWorkStatus)) {
						$empr_id			= $d_EmpWorkStatus['empr_id'];
						$empr_periodDate	= date('Y-m-d', strtotime($d_EmpWorkStatus['empr_periodDate']));
						$empr_basic			= number_format($d_EmpWorkStatus['empr_basic'],2);

					}
				}else{
					$empr_id 			= 0;
					$empr_periodDate 	= "Error";
					$empr_basic			= "Error";
				}

				if($me_emprID != $empr_id){

					if($empr_id != 0){

						$counter = $counter + 1;
						$q_UpEmpWorkStatus 	= "UPDATE employmentrate SET empr_status='active' WHERE empr_id='$empr_id'";
						$r_UpEmpWorkStatus 	= mysqli_query($conhris,$q_UpEmpWorkStatus) or die(mysql_error());

						$q_UpEmployee 	= "UPDATE masterfile_employee SET me_emprID='$empr_id' WHERE me_appID='$UniqueID'";
						$r_UpEmployee 	= mysqli_query($conhris,$q_UpEmployee) or die(mysql_error());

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
								        <p class="card-text text-light link-light">Effective Date : '.$empr_periodDate.' RID#'.$empr_id.' '.
								        $empr_basic.'</p>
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

				<div class="card bg-success text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no Employment Rate Error</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            A person who never made a mistake <cite title="never tried anything new.">never tried anything new.</cite>.
                        </footer>
                    </blockquote>
                </div>

			';

		}
	}

	if($master_key === 'TimekeepingPeriodCover'){

		$imageIcon 	= "assets/images/hris.icon/hris_dashboard.png";
		date_default_timezone_set("Asia/Manila");
		// $getYear 		= date('Y');
		$getFirstDay 	= date("Y-m-01", strtotime($dateONLY));
		$getfifthDay 	= date("Y-m-15", strtotime($dateONLY));
		$getSixthDay 	= date("Y-m-16", strtotime($dateONLY));
		$getLastDay 	= date("Y-m-t", strtotime($dateONLY));
		$getYear 		= date("Y");

		$q_mtyearcnt 	= "SELECT COUNT(*) FROM masterfile_timekeepingyear WHERE mtky_year='$getYear'"; 
		$r_mtyearcnt 	= mysqli_query($conhris,$q_mtyearcnt) or die(mysql_error());
		$d_mtyearcnt 	= mysqli_fetch_row($r_mtyearcnt);

		if($d_mtyearcnt[0] == 0){

			$mtkyserial = 'mt'.substr(uniqid(), 5, 8);
			$tableName 	= 'timekeeping'.$getYear;
			$q_inmtyear = "INSERT INTO masterfile_timekeepingyear VALUES(null,'$mtkyserial','$getYear',
						'$tableName','pending','702','$createdAt','702','$createdAt')";
			$r_inmtyear = mysqli_query($conhris,$q_inmtyear) or die(mysql_error());

			$sql = "CREATE TABLE IF NOT EXISTS `".$tableName."` (
				  `tk_id` bigint(50) NOT NULL AUTO_INCREMENT,
				  `tk_serial` varchar(200) NOT NULL,
				  `tk_emp_id` bigint(50) NOT NULL,
				  `tk_bionumber` bigint(50) NOT NULL,
				  `tk_date` date NOT NULL,
				  `tk_time` time NOT NULL,
				  `tk_linkid` bigint(20) NOT NULL,
				  `tk_remarks` varchar(100) NOT NULL,
				  `tk_status` varchar(10) NOT NULL,
				  `tk_createdBy` bigint(20) NOT NULL,
				  `tk_createdAt` datetime NOT NULL,
				  `tk_modifiedBy` bigint(20) NOT NULL,
				  `tk_modifiedAt` datetime NOT NULL,
				  PRIMARY KEY (`tk_id`)
				) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;";

			// create table and check result
			if (mysqli_query($conhris, $sql)) {

				$q_upmtyear = "UPDATE masterfile_timekeepingyear SET mtky_status='successful', mtky_modifiedBy='702', 
							mtky_modifiedAt='$createdAt' WHERE mtky_year='$getYear'";
				$r_upmtyear = mysqli_query($conhris,$q_upmtyear) or die(mysql_error());
			    echo "Table created successfully";

			} else {

			    echo "Could not create table. Error: " . mysqli_error($conhris);

			}

		}

		echo '

			<div class="card card-secondary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img src="'.$imageIcon.'" alt="" class="avatar-sm rounded-circle" >
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="card-text"><span class="fw-medium">Timekeeping Period Cover<br/>Date '.date("Y-m-d").'</p>
                        </div>
                    </div>
                </div>
            </div>

		';

		if($dateONLY >= $getFirstDay && $dateONLY <= $getfifthDay){

			$previousLastDay 	= date("Y-m-t", strtotime('last day of previous month'));
			$previousSixthDay 	= date("Y-m-16", strtotime($previousLastDay));
			$previousYear 		= date("Y", strtotime($previousLastDay));
			$tkc_periodCover 	= $previousSixthDay.' '.$previousLastDay;

			$periodDay		= date('d', strtotime($previousLastDay));

			if($periodDay == 15){
				$payrollDate = date("Y-m-t", strtotime($previousLastDay));
			}else{
				$payrollDate = date("Y-m-d", strtotime("+15 days", strtotime($previousLastDay)));
			}

			$weeknumber 	= date('w', strtotime($payrollDate));
			if($weeknumber == 0){
				$payrollDate = date('Y-m-d', strtotime('last Saturday', strtotime($payrollDate)));
			}else{
				$payrollDate = date('Y-m-d', strtotime($payrollDate));
			}

		}else if($dateONLY >= $getSixthDay && $dateONLY <= $getLastDay){

			$previousYear 		= date("Y", strtotime($getFirstDay));
			$tkc_periodCover 	= $getFirstDay.' '.$getfifthDay;

			$periodDay		= date('d', strtotime($getfifthDay));

			if($periodDay == 15){
				$payrollDate = date("Y-m-t", strtotime($getfifthDay));
			}else{
				$payrollDate = date("Y-m-d", strtotime("+15 days", strtotime($getfifthDay)));
			}

			$weeknumber 	= date('w', strtotime($payrollDate));
			if($weeknumber == 0){
				$payrollDate = date('Y-m-d', strtotime('last Saturday', strtotime($payrollDate)));
			}else{
				$payrollDate = date('Y-m-d', strtotime($payrollDate));
			}
			// echo $getFirstDay.' '.$getfifthDay;

		}

		$q_count = "SELECT COUNT(*) FROM timekeepingperiodcover WHERE tkc_periodCover='$tkc_periodCover'"; 
		$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
		$d_count = mysqli_fetch_row($r_count);
		$newschedule = 0;

		if($d_count[0] == 0){

			$q_uptperiodcover = "UPDATE timekeepingperiodcover SET tkc_status='closed' WHERE tkc_status='open'";
			$r_uptperiodcover = mysqli_query($conhris,$q_uptperiodcover) or die(mysql_error());

			$tkc_serial 	= 'pc'.substr(uniqid(), 5, 8);
			$q_tperiodCover = "INSERT INTO timekeepingperiodcover VALUES(null,'$tkc_serial','$tkc_periodCover','$payrollDate',
							'$previousYear','open','702','$createdAt')";
			$r_tperiodCover = mysqli_query($conhris,$q_tperiodCover) or die(mysql_error());


			// $q_employee = "SELECT * FROM masterfile_employee as me, employmentstatus as emps WHERE me.me_appID=emps.emps_appID and 
			// 			emps_mesID=1 order by emps_periodDate asc";
			// $r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			// $d_employee = mysqli_num_rows($r_employee);
			// if($d_employee > 0 ){
			// 	while($d_employee = mysqli_fetch_assoc($r_employee)) {

			// 		$sched_EmpID 		= $d_employee['EmpID'];
			// 		$sched_periodDate 	= date("Y-m-d", strtotime($d_employee['emps_periodDate']));
			// 		$sched_serial 		= 'duty'.substr(uniqid(), 5, 8);
			// 		$sched_tdhID 		= 1;

			// 		$q_newscheduler = "SELECT COUNT(*) FROM timekeepingscheduler WHERE sched_EmpID='$sched_EmpID' and 
			// 						sched_periodDate='$sched_periodDate'";
			// 		$r_newscheduler = mysqli_query($conhris,$q_newscheduler) or die(mysql_error());
			// 		$d_newscheduler = mysqli_fetch_row($r_newscheduler);
			// 		if($d_newscheduler[0] == 0){
			// 			$newschedule 	= newschedule + 1;
			// 			$q_tscheduler  	= "INSERT INTO timekeepingscheduler VALUES(null,'$sched_serial','$sched_EmpID','$sched_periodDate',
			// 							'$sched_tdhID','active',702,'$datenowtime',702,'$datenowtime')";
			//         	$r_tscheduler 	= mysqli_query($conhris,$q_tscheduler) or die(mysql_error());
			// 		}
					
			// 	}
			// }

		}

		$q_pysummary = "DELETE FROM payroll_summary WHERE prs_EmpID='0'";
		$r_pysummary = mysqli_query($conhris,$q_pysummary) or die(mysql_error());


		$bmh_month 		= date('m') + 1;
		if($bmh_month == 13){
			$bmh_year 	= date('Y') + 1;
			$bmh_month 	= "1";
		}else{
			$bmh_year 	= date('Y');
		}
		$forapprovalcnt = 0;
		$q_bsignatory = "SELECT * FROM budget_signatory WHERE bsign_status='active'";
		$r_bsignatory = mysqli_query($confinance,$q_bsignatory) or die(mysql_error());
		$d_bsignatory = mysqli_num_rows($r_bsignatory);
		if($d_bsignatory > 0 ){
			while($d_bsignatory = mysqli_fetch_assoc($r_bsignatory)) {

				$bsign_compID 	= $d_bsignatory['bsign_compID'];
				$bsign_cutoff 	= $d_bsignatory['bsign_cutoff'];
				$cutoffdate 	= date('Y-m-d', strtotime(date('Y-m-').$bsign_cutoff));

				if($cutoffdate < $dateONLY){

					$q_bhmonth 	= "SELECT * FROM budget_monthheader WHERE bmh_status='pending' and 
								bmh_compID='$bsign_compID' and bmh_month='$bmh_month' and bmh_year='$bmh_year'";
					$r_bhmonth 	= mysqli_query($confinance,$q_bhmonth) or die(mysql_error());
					$d_bhmonth 	= mysqli_num_rows($r_bhmonth);
					if($d_bhmonth > 0 ){
						while($d_bhmonth = mysqli_fetch_assoc($r_bhmonth)) {

							$bmh_id 	= $d_bhmonth['bmh_id'];
							$EmpID 		= $d_bhmonth['bmh_modifiedBy'];
							$compID 	= $d_bhmonth['bmh_compID'];
							$branchID 	= $d_bhmonth['bmh_branchID'];
							$depID 		= $d_bhmonth['bmh_depID'];

							$q_lbtotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id'"; 
							$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
							$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);
							$totalalloc = round($d_lbtotal[0],2);

							$q_upbmonth = "UPDATE budget_monthheader SET bmh_status='published' WHERE bmh_id='$bmh_id'";
							$r_upbmonth = mysqli_query($confinance,$q_upbmonth) or die(mysql_error());

							$mbpn_serial 	= 'mbpn'.substr(uniqid(), 5, 8);
							$q_notification = "INSERT INTO notification_monthlybudgetproposal VALUES(null,'$mbpn_serial','$compID',
											'$branchID','$depID','$bmh_id','$totalalloc','0','$createdAt','0','$createdAt','$EmpID',
											'$createdAt')";
							$r_notification = mysqli_query($confinance,$q_notification) or die(mysql_error());
							$forapprovalcnt = $forapprovalcnt + 1;

						}
					}

				}
			
			}
		}
		
		echo '

			<div class="card bg-danger text-white text-center p-3">
                <blockquote class="card-blockquote m-0">
                    <p>Period Cover Count : '.$d_count[0].'</p>
                    <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                        '.$tkc_periodCover.' • Year : '.$d_mtyearcnt[0].' • New Schedule : '.$newschedule.' • A-Budget : '.$forapprovalcnt.'</cite>
                    </footer>
                </blockquote>
            </div>

		';

				
	}


	// if($master_key === 'TechnicalTeamTarget'){

	// 	$counteremplist = 0;
	// 	$imageIcon 		= "assets/images/hris.icon/hris_dashboard.png";

	// 	echo '

	// 		<div class="card card-secondary">
    //             <div class="card-body">
    //                 <div class="d-flex align-items-center">
    //                     <div class="flex-shrink-0">
    //                         <img src="'.$imageIcon.'" alt="" class="avatar-sm rounded-circle" >
    //                     </div>
    //                     <div class="flex-grow-1 ms-3">
    //                         <p class="card-text"><span class="fw-medium">Technical Team Target<br/>Month : '.date("F, Y").'</p>
    //                     </div>
    //                 </div>
    //             </div>
    //         </div>

	// 	';

	// 	date_default_timezone_set("Asia/Manila");
	// 	$getYear 		= date('Y');
	// 	$getMonth 		= date('m');
	// 	$getFirstDay 	= date("Y-m", strtotime($dateONLY));
	// 	$getfifthDay 	= date("Y-m-15", strtotime($dateONLY));
	// 	$getSixthDay 	= date("Y-m-16", strtotime($dateONLY));
	// 	$getLastDay 	= date("Y-m-t", strtotime($dateONLY));

	// 	$q_employee = "SELECT * FROM masterfile_employee WHERE me_status='active' order by me_EmpName asc";
	// 	$r_employee = mysqli_query($mgcservice,$q_employee) or die(mysql_error());
	// 	$d_employee	= mysqli_num_rows($r_employee);
	// 	if($d_employee > 0 ){
	// 		while($d_employee = mysqli_fetch_assoc($r_employee)) {

	// 			$me_EmpID 	= $d_employee['me_EmpID'];
	// 			$me_target 	= $d_employee['me_target'];
	// 			$me_mecID 	= $d_employee['me_mecID'];
	// 			$me_EmpName = strtoupper($d_employee['me_EmpName']);

	// 			$q_counter 	= "SELECT COUNT(*) FROM transaction_quota WHERE tq_empID='$me_EmpID' and tq_mecID='$me_mecID' and 
	// 						tq_month='$getMonth' and tq_year='$getYear'"; 
	// 			$r_counter 	= mysqli_query($mgcservice,$q_counter) or die(mysql_error());
	// 			$d_counter 	= mysqli_fetch_row($r_counter);

	// 			if($d_counter[0] == 0){

	// 				$tq_serial 	= 'tq'.substr(uniqid(), 5, 8);
	// 				$q_eTarget 	= "INSERT INTO transaction_quota VALUES(null,'$tq_serial','$me_EmpID','$me_mecID','$getMonth','$getYear',
	// 							'$me_target','702','$createdAt','702','$createdAt')";
	// 				$r_eTarget 	= mysqli_query($mgcservice,$q_eTarget) or die(mysql_error());

	// 				echo '

	// 					<div class="card bg-success text-white text-center p-3">
	// 		                <blockquote class="card-blockquote m-0">
	// 		                    <p>Employee ID : '.$me_EmpID.'</p>
	// 		                    <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
	// 		                        '.$me_EmpName.' ('.number_format($me_target,2).'), '.$getMonth.', '.$getYear.'</cite>.
	// 		                    </footer>
	// 		                </blockquote>
	// 		            </div>

	// 				';

	// 				$counteremplist = $counteremplist + 1;

	// 			}

	// 		}
	// 	}

	// 	if($counteremplist == 0){

	// 		echo '

	// 			<div class="card bg-danger text-white text-center p-3">
	//                 <blockquote class="card-blockquote m-0">
	//                     <p>Employee Count : 0</p>
	//                     <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
	//                         No Employee Found '.$getMonth.', '.$getYear.'</cite>.
	//                     </footer>
	//                 </blockquote>
	//             </div>

	// 		';

	// 	}


				
	// }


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
						$me_empwsID = $d_employee['me_empwsID'];
						

					}
				}else{
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$getName 		= "Unknown";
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
					$empws_id 			= 0;
					$empws_periodStart 	= "Error";
				}

				if($me_empwsID != $empws_id){

					$counter = $counter + 1;
					if($empws_id != 0){

						$q_UpEmpWorkStatus = "UPDATE employmentworkstatus SET empws_status='active' WHERE empws_id='$empws_id'";
						$r_UpEmpWorkStatus = mysqli_query($conhris,$q_UpEmpWorkStatus) or die(mysql_error());

						$q_UpEmployee = "UPDATE masterfile_employee SET me_empwsID='$empws_id' WHERE me_appID='$UniqueID'";
						$r_UpEmployee = mysqli_query($conhris,$q_UpEmployee) or die(mysql_error());

					}
					
					// if($getName === "Unknown"){

					// 	$q_remove 	= "DELETE FROM employmentworkstatus WHERE empws_appID='$UniqueID'";
					// 	$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());

					// }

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

				<div class="card bg-danger text-white text-center p-3">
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
		$EmpID 		= 0;
		$q_EmpWorkStatusUnique 	= "SELECT DISTINCT(emps_appID) as appID FROM employmentstatus WHERE emps_status='pending' order by emps_appID";
		// $q_EmpWorkStatusUnique 	= "SELECT DISTINCT(emps_appID) as appID FROM employmentstatus order by emps_appID";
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
						$EmpID 		= $d_employee['EmpID'];
					}
				}else{
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$getName 		= "Unknown";
					$me_empsID 		= 0;
					$EmpID 			= 0;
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
					$emps_id 			= 0;
					$emps_periodDate 	= "Error";
					$emps_mesID			= 0;
				}


				if($me_empsID != $emps_id){

					$counter = $counter + 1;
					if($emps_id != 0){

						if($emps_mesID != 0){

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

								// $q_empStatus = "UPDATE employmentstatus SET emps_status='inactive' WHERE emps_appID='$UniqueID'";
								// $r_empStatus = mysqli_query($conhris,$q_empStatus) or die(mysql_error());

								$q_empWStatus = "UPDATE employmentworkstatus SET empws_status='inactive' WHERE empws_appID='$UniqueID'";
								$r_empWStatus = mysqli_query($conhris,$q_empWStatus) or die(mysql_error());

								$q_empRate = "UPDATE employmentrate SET empr_status='inactive' WHERE empr_appID='$UniqueID'";
								$r_empRate = mysqli_query($conhris,$q_empRate) or die(mysql_error());

								$q_empAllowance = "UPDATE employmentallowances SET empa_status='inactive' WHERE empa_appID='$UniqueID'";
								$r_empAllowance = mysqli_query($conhris,$q_empAllowance) or die(mysql_error());

								$q_UpEmployee = "UPDATE masterfile_employee SET me_empsID='$emps_id' WHERE me_appID='$UniqueID'";
								$r_UpEmployee = mysqli_query($conhris,$q_UpEmployee) or die(mysql_error());

								$q_upbccompany 	= "UPDATE benefits_contributioncompany SET bcc_status='inactive', bcc_modifiedBy='702', 
												bcc_modifiedAt='$createdAt' WHERE bcc_EmpID ='$EmpID'";
								$r_upbccompany 	= mysqli_query($conhris,$q_upbccompany) or die(mysql_error());

							}

						}

					}

					// if($getName === "Unknown"){

					// 	$q_remove 	= "DELETE FROM employmentstatus WHERE emps_appID='$UniqueID'";
					// 	$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());

					// }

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

				<div class="card bg-warning text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no Employment Status Error</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            A person who never made a mistake <cite title="never tried anything new.">never tried anything new.</cite>.
                        </footer>
                    </blockquote>
                </div>

			';

		}

	}


	if($master_key === 'EmploymentDesignation'){

		$imageIcon 	= "assets/images/hris.icon/hris_dashboard.png";
		echo '

			<div class="card card-secondary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img src="'.$imageIcon.'" alt="" class="avatar-sm rounded-circle" >
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="card-text"><span class="fw-medium">Reassignment<br/>Designation Monitoring</p>
                        </div>
                    </div>
                </div>
            </div>

		';

		$UniqueID 	= 0;
		$counter 	= 0;
		$q_EmpWorkStatusUnique 	= "SELECT DISTINCT(empd_appID) as appID FROM employmentdesignation WHERE empd_status='pending' order by empd_appID";
		// $q_EmpWorkStatusUnique 	= "SELECT DISTINCT(empd_appID) as appID FROM employmentdesignation order by empd_appID";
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
						$me_empdID 	= $d_employee['me_empdID'];

					}
				}else{
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$getName 		= "Unknown";
					$me_empdID 		= 0;
				}

				$q_EmpWorkStatus 	= "SELECT * FROM employmentdesignation WHERE empd_appID='$UniqueID' and 
									DATE_FORMAT(empd_effectiveDate,'%Y-%m-%d')<='$dateONLY' order by empd_effectiveDate asc";
				$r_EmpWorkStatus 	= mysqli_query($conhris,$q_EmpWorkStatus) or die(mysql_error());
				$d_EmpWorkStatus 	= mysqli_num_rows($r_EmpWorkStatus);
				if($d_EmpWorkStatus > 0 ){
					while($d_EmpWorkStatus = mysqli_fetch_assoc($r_EmpWorkStatus)) {
						$empd_id			= $d_EmpWorkStatus['empd_id'];
						$empd_branchID		= $d_EmpWorkStatus['empd_branchID'];
						$empd_mposID		= $d_EmpWorkStatus['empd_mposID'];
						$empd_effectiveDate	= date('Y-m-d', strtotime($d_EmpWorkStatus['empd_effectiveDate']));
					}
				}else{
					$empd_id 			= 0;
					$empd_branchID		= "Error";
					$empd_mposID		= "Error";
					$empd_effectiveDate = "Error";
				}

				$q_empReassign = "SELECT * FROM masterfile_employee WHERE me_appID='$UniqueID'";
				$r_empReassign = mysqli_query($conhris,$q_empReassign) or die(mysql_error());
				$d_empReassign	= mysqli_num_rows($r_empReassign);
				if($d_empReassign > 0 ){
					while($d_empReassign = mysqli_fetch_assoc($r_empReassign)) {
						$employeeID = $d_empReassign['EmpID'];
					}
				}else{
					$employeeID = "Error";
				}

				if($me_empdID != $empd_id){

					$counter = $counter + 1;
					if($empd_id != 0){

						$q_UpEmpWorkStatus = "UPDATE employmentdesignation SET empd_status='active' WHERE empd_id='$empd_id'";
						$r_UpEmpWorkStatus = mysqli_query($conhris,$q_UpEmpWorkStatus) or die(mysql_error());

						$q_UpEmployee = "UPDATE masterfile_employee SET me_empdID='$empd_id' WHERE me_appID='$UniqueID'";
						$r_UpEmployee = mysqli_query($conhris,$q_UpEmployee) or die(mysql_error());

						$q_company 	= "SELECT * from branch as br, company as comp WHERE 
									br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
						$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
						$d_company 	= mysqli_num_rows($r_company);
						if($d_company > 0 ){
							while($d_company = mysqli_fetch_assoc($r_company)){
								$empd_companyID = $d_company['comp_id'];
							}
						}else{
							$empd_companyID = 0;
						}

						$q_empPosition 	= "SELECT * from employmentposition WHERE epos_compID='$empd_companyID' and epos_mposID='$empd_mposID'";
						$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
						$d_empPosition 	= mysqli_num_rows($r_empPosition);
						if($d_empPosition > 0 ){
							while($d_empPosition = mysqli_fetch_assoc($r_empPosition)){
								$epos_confCategory = $d_empPosition['epos_confCategory'];
							}
						}else{
							$epos_confCategory = "error";
						}

						if($epos_confCategory === "rohdivisionmanager"){

							$q_uprabranchinactive = "UPDATE employmentreassignment_branch SET emprb_status='inactive' WHERE emprb_EmpID='$employeeID' and emprb_status='active'";
							$r_uprabranchinactive = mysqli_query($conhris,$q_uprabranchinactive) or die(mysql_error());

							$q_uprabranchactive = "UPDATE employmentreassignment_branch SET emprb_status='active' WHERE emprb_EmpID='$employeeID' and DATE_FORMAT(emprb_effectiveDate,'%Y-%m-%d')<='$dateONLY'";
							$r_uprabranchactive = mysqli_query($conhris,$q_uprabranchactive) or die(mysql_error());

						}


						$q_configuration  	= "UPDATE configuration SET conf_category='$epos_confCategory', conf_createdAt='$createdAt' 
											WHERE conf_hrisid='$employeeID'";
						$r_configuration 	= mysqli_query($conhris,$q_configuration) or die(mysql_error());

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
							        <p class="card-text text-light link-light">Effective Date : '.$empd_effectiveDate.' RD#'.$empd_id.'</p>
							    </div>
							</div>
		                    
		                </div>

					';

				}				
				
			}
		}
		
		if($counter == 0){

			echo '

				<div class="card bg-info text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no Reassignment Error</p>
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