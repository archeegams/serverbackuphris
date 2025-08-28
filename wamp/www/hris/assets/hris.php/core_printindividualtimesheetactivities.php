<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime			= date('Y/m/d H:i:s');
	$datenow 				= date('Y-m-d');
	$master_key 			= $_POST["master_key"];
	$applicant_id 			= $_SESSION['applicant_id'];
	$config_area 			= $_SESSION['config_area'];
	$hris_EmpID 			= $_SESSION['hris_EmpID'];
	$sheetactivitiestransID = $_SESSION['sheetactivitiestransID'];
	$sheetactivitiesmtkaID 	= $_SESSION['sheetactivitiesmtkaID'];
	$sheetactivitiesmtkaNm 	= $_SESSION['sheetactivitiesmtkaNm'];
	$sheetactivitiesEmpID 	= $_SESSION['sheetactivitiesEmpID'];

	if($master_key === 'printsheetactivitiesdetails'){

		$approvedBy = 0;
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and me.EmpID='$sheetactivitiesEmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$idCompName 	= $d_employee['comp_name'].', '.$d_employee['branch_name'];
				$iddateHired 	= strtoupper(date('M d, Y', strtotime($d_employee['emps_periodDate'])));

			}
		}else{
			$idCompName 	= "-";
			$iddateHired 	= "-";
		}
		
		if($sheetactivitiesmtkaID == 21 || $sheetactivitiesmtkaID == 22){

			if($sheetactivitiesmtkaID == 21){
				$tuo_category 	= "undertime";
			}else if($mtka_id == 22){
				$tuo_category 	= "overtime";
			}

			$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_empID='$sheetactivitiesEmpID' and 
							tuo_category='$tuo_category' and tou_id='$sheetactivitiestransID' order by tuo_periodStartDate desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$tou_serial 			= strtoupper($d_activities['tou_serial']);
					$idparticular 		= $d_activities['tuo_particular'];
					$tuo_periodStartDate 	= $d_activities['tuo_periodStartDate'];
					$tuo_periodEndDate 		= $d_activities['tuo_periodEndDate'];
					$tuo_periodStartTime 	= date("h:i A", strtotime($d_activities['tuo_periodStartTime']));
					$tuo_periodEndTime 		= date("h:i A", strtotime($d_activities['tuo_periodEndTime']));
					$tuo_consume 			= number_format($d_activities['tuo_consume']);

					if($d_activities['tuo_periodStartDate'] === $d_activities['tuo_periodEndDate']){
	                	$idDateRange 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
	                					.' '.$tuo_periodStartTime.' • '.$tuo_periodEndTime.' ('.$tuo_consume.' hrs)';
	                }else{
	                	$idDateRange 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
	                					.' '.$tuo_periodStartTime.' • '.strtoupper(date("YMd", strtotime($d_activities['tuo_periodEndDate'])))
	                					.' '.$tuo_periodEndTime.' ('.$tuo_consume.' hrs)';
	                }

					$createdAt 	= strtoupper(date("M d, Y h:iA", strtotime($d_activities['tuo_createdAt'])));
	                $approvedAt = strtoupper(date("M d, Y h:iA", strtotime($d_activities['tuo_approvedAt'])));
					$approvedBy = $d_activities['tuo_approvedBy'];

				}
			}


		}else if($sheetactivitiesmtkaID == 20){
			// suspension here 
			echo $tkf_taID.' '.$sheetactivitiesmtkaID.' '.$mtka_particular.'<br/>';

		}else if($sheetactivitiesmtkaID == 10){

			$q_activities 	= "SELECT * FROM timekeepingtracking WHERE tktr_empID='$sheetactivitiesEmpID' and 
							tktr_id='$sheetactivitiestransID' order by tktr_periodDate desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {
					$timeparticular 	= "";
					$tktr_serial 		= strtoupper($d_activities['tktr_serial']);
					$idDateRange 		= strtoupper(date("YMd", strtotime($d_activities['tktr_periodDate'])));
					$tktr_mtkthID 		= $d_activities['tktr_mtkthID'];
					$tktr_remark 		= $d_activities['tktr_remark'];
					$tktr_hrpostedBy 	= $d_activities['tktr_hrpostedBy'];
					$tktr_hrRemarks 	= $d_activities['tktr_hrRemarks'];
					$tktr_startTime 	= date('h:iA', strtotime($d_activities['tktr_startTime']));
					$tktr_endTime 		= date('h:iA', strtotime($d_activities['tktr_endTime']));

					$q_mtktheader 	= "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID'";
					$r_mtktheader 	= mysqli_query($conhris,$q_mtktheader) or die(mysql_error());
					$d_mtktheader 	= mysqli_num_rows($r_mtktheader);
					if($d_mtktheader > 0 ){
						while($d_mtktheader = mysqli_fetch_assoc($r_mtktheader)) {
							$mtkth_particular 	= $d_mtktheader['mtkth_particular'];
							$mtkth_attlog 		= $d_mtktheader['mtkth_attlog'];
						}
					}else{
						$mtkth_particular 	= "UNKNOWN";
						$mtkth_attlog 		= 0;
					}

					if($mtkth_attlog == 0){

					}else if($mtkth_attlog == 1){
						$timeparticular = " (".$tktr_startTime.')';
					}else if($mtkth_attlog == 2){
						$timeparticular = " (".$tktr_startTime.'-'.$tktr_endTime.')';
					}

					$idparticular 	= htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).', '.$mtkth_particular.''.$timeparticular;
					$createdAt 	= strtoupper(date("M d, Y h:iA", strtotime($d_activities['tktr_createdAt'])));
					$approvedAt = strtoupper(date("M d, Y h:iA", strtotime($d_activities['tktr_approvedAt'])));
					$approvedBy = $d_activities['tktr_approvedBy'];

				}
			}


		}else{
			// all leave filing

			$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_empID='$sheetactivitiesEmpID' and ta_id='$sheetactivitiestransID' 
							and ta_mtkaID='$sheetactivitiesmtkaID' order by ta_periodStart desc, ta_createdAt desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$ta_serial 		= $d_activities['ta_serial'];
					$idparticular 	= htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES).', address while on '.strtolower($_SESSION['sheetactivitiesmtkaNm']).': '.htmlspecialchars_decode($d_activities['ta_address'], ENT_QUOTES);

					if($d_activities['ta_periodDays'] == 0.5){
						$numofdays = "half day";
					}else if($d_activities['ta_periodDays'] == 1){
						$numofdays = "1 day";
					}else{
						$numofdays = $d_activities['ta_periodDays'].' days';
					}

					if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){
	                	$idDateRange 	= strtoupper(date("YMd", strtotime($d_activities['ta_periodStart'])))
	                					.' ('.$numofdays.')';
	                }else{
	                	$idDateRange 	= strtoupper(date("YMd", strtotime($d_activities['ta_periodStart'])))
	                					.' • '.strtoupper(date("YMd", strtotime($d_activities['ta_periodEnd'])))
	                					.' ('.$numofdays.')';
	                }

	                $createdAt 	= strtoupper(date("M d, Y h:iA", strtotime($d_activities['ta_createdAt'])));
					$approvedAt = strtoupper(date("M d, Y h:iA", strtotime($d_activities['ta_approvedAt'])));
	                $approvedBy = $d_activities['ta_approvedBy'];

				}
			}

		}

		$q_memployee = "SELECT * FROM masterfile_employee WHERE me_appID='$approvedBy'";
		$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
		$d_memployee = mysqli_num_rows($r_memployee);
		if($d_memployee > 0 ){
			while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

				if($d_memployee['MName'] === ""){
					$memployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
				}else{
					$memployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
				}
				$memployeeName 	= str_replace("-", " - ", $memployeeName);
			    $memployeeName 	= ucwords(strtolower($memployeeName));
			    $memployeeName 	= str_replace(" - ", "-", $memployeeName).', '.$approvedAt;

			}
		}else{
			$memployeeName 	= '<hr style="height: 2px; width: 250px; border: solid black 1px;">';
		}

		echo $createdAt.'*+*+*'.
			$idDateRange.'*+*+*'.
			$idparticular.'*+*+*'.
			$memployeeName.'*+*+*'.
			$idCompName.'*+*+*'.
			$iddateHired;

	}

	include("conn_close.php");
	
 ?>