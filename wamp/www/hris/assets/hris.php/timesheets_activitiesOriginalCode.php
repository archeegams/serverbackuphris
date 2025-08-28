<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime 	= date('Y/m/d H:i:s');
	$datenow 		= date('Y/m/d H:i:s');
	$date_now 		= date('Y/m/d');
	$timekeepindate = date('Y/m/d', strtotime($date_now. '-3 days'));

	// echo $timekeepindate;
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$hris_category 	= $_SESSION['config_category'];
	$hris_image 	= $_SESSION['hris_image'];
	$ta_serial 		= 'ta'.substr(uniqid(), 0, 11);
	$hris_fullname 	= ucwords(strtolower($_SESSION['hris_fullname']));

	if($master_key === 'getEmployee'){

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id 
					and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and me.EmpID='$hris_EmpID'";
		
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= $d_employee['mpos_particular'];
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$comp_name 		= $d_employee['comp_name'];
				$branch_name 	= $d_employee['branch_name'];
				$company_id 	= $d_employee['comp_id'];
				$branch_id 		= $d_employee['branch_id'];
				$me_emprID 		= $d_employee['me_emprID'];
				$me_appID 		= $d_employee['me_appID'];
				$me_gender 		= $d_employee['me_gender'];
				$me_mcsID 		= $d_employee['me_mcsID'];
				$mpos_id 		= $d_employee['mpos_id'];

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
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}

				$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
				$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
				$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
				if($d_MEmpStatus > 0 ){
					while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {
						$mes_id = $d_MEmpStatus['mes_id'];
						if($mes_id == 1 || $mes_id == 21){
							$getEmpStatus 	= "<span class='badge bg-success'>".
											$d_MEmpStatus['mes_particular']."</span>";
							$mes_particular = $d_MEmpStatus['mes_particular'];
						}else{
							$getEmpStatus 	= "<span class='badge bg-danger'>".
											$d_MEmpStatus['mes_particular']."</span>";
							$mes_particular = $d_MEmpStatus['mes_particular'];
						}


			    	}
				}else{
					$getEmpStatus 	= "Unknown";
					$mes_particular = "Unknown";
				}

				$q_empRate 	= "SELECT * FROM employmentrate WHERE empr_id='$me_emprID'";
				$r_empRate 	= mysqli_query($conhris,$q_empRate) or die(mysql_error());
				$d_empRate 	= mysqli_num_rows($r_empRate);
				if($d_empRate > 0 ){
					while($d_empRate = mysqli_fetch_assoc($r_empRate)) {
						$getempRate = "<span class='badge bg-success'>".$d_empRate['empr_period']."</span>";
			    	}
				}else{
					$getempRate = "Unknown";
				}


				$q_empCivilStatus 	= "SELECT * FROM masterfile_civilstatus WHERE mcs_id='$me_mcsID'";
				$r_empCivilStatus 	= mysqli_query($conhris,$q_empCivilStatus) or die(mysql_error());
				$d_empCivilStatus 	= mysqli_num_rows($r_empCivilStatus);
				if($d_empCivilStatus > 0 ){
					while($d_empCivilStatus = mysqli_fetch_assoc($r_empCivilStatus)) {
						$getCivilStatus = $d_empCivilStatus['mcs_particular'];
			    	}
				}else{
					$getCivilStatus = "Single";
				}
				
				$q_empPosition 	= "SELECT * FROM employmentposition WHERE epos_mposID='$mpos_id' and epos_status='active'";
				$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
				$d_empPosition 	= mysqli_num_rows($r_empPosition);
				if($d_empPosition > 0 ){
					while($d_empPosition = mysqli_fetch_assoc($r_empPosition)) {
						$epos_headmposID 	= $d_empPosition['epos_headmposID'];
						$epos_deputymposID 	= $d_empPosition['epos_deputymposID'];
			    	}
				}else{
					$epos_headmposID 	= 0;
					$epos_deputymposID 	= 0;
				}


				echo 'idEmployee*+*+*'.
					$EmpID.'*+*+*'.
					strtoupper($getName).'*+*+*'.
					$getwrkstatus.'*+*+*'.
					$imagesource.'*+*+*'.
					$positionName.'*+*+*'.
					$getEmpStatus.'*+*+*'.
					$me_companyID.'*+*+*'.
					$me_appID.'*+*+*'.
					$mes_particular.'*+*+*'.
					strtoupper($comp_name).'*+*+*'.
					$branch_name.'*+*+*'.
					$getempRate.'*+*+*'.
					$me_gender.'*+*+*'.
					$getCivilStatus.'*+*+*'.
					$epos_headmposID.'*+*+*'.
					$epos_deputymposID.'*+*+*'.
					$branch_id.'*+*+*'.
					$company_id;

				// echo '

				// 	<li class="list-group-item list-group-item-info">
                //         <div class="d-flex align-items-center">
                //             <div class="chat-user-img flex-shrink-0 me-2">
                //                 <div class="avatar-xs">
                //                     <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                //                 </div>
                //             </div>
                //             <div class="flex-grow-1 overflow-hidden">
                //                 <a href="#'.$EmpID.'" 
                //                 	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'*+*+*'.strtoupper($comp_name).'*+*+*'.$branch_name.'*+*+*'.$getempRate.'*+*+*'.$me_gender.'*+*+*'.$getCivilStatus.'" class="p-0">
                //                 	<p class="fw-medium text-truncate mb-0">
                //                 	'.ucwords(strtolower($getName)).'</p>
                //                 </a>';

                //                 if($mes_particular === "Active" || $mes_particular === "Transferred"){

                //                 	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';

                //                 }else{

                //                 	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';
                //                 }
                                
                //             echo '</div>
                //         </div>
                //     </li>

				// ';
				

			}

		}

	}

	if($master_key === 'get_authEmpID'){

		// echo $hris_EmpID;
		$YearSelect 	= $_POST["YearSelect"];
		$ta_mtkaID 		= $_POST["ta_mtkaID"];
		$EmpID 			= $_POST["EmpID"];
		$me_appID 		= $_POST["me_appID"];
		
		$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$q_employee = mysqli_num_rows($r_employee);
		if($q_employee > 0 ){
			while($q_employee = mysqli_fetch_assoc($r_employee)) {

				$empWStatusID 	= $q_employee['me_empwsID'];
				$empStatusID 	= $q_employee['me_empsID'];

				$q_empstatus 	= "SELECT * from employmentstatus as emps, 
								masterfile_employmentstatus as mes WHERE emps.emps_mesID=mes.mes_id 
								and emps.emps_id='$empStatusID'";
				$r_empstatus 	= mysqli_query($conhris,$q_empstatus) or die(mysql_error());
				$d_empstatus 	= mysqli_num_rows($r_empstatus);
				if($d_empstatus > 0 ){
					while($d_empstatus = mysqli_fetch_assoc($r_empstatus)) {
						$gettempid = $d_empstatus['mes_particular'];
						$empstatus_description 	= ucwords(strtolower($d_empstatus['mes_particular']));
						$empstatus_date 		= date("Y-m-d", strtotime($d_empstatus['emps_periodDate']));
						$empstatus_year 		= date("Y", strtotime($d_empstatus['emps_periodDate']));
					}
				}else{

					$empstatus_description 	= "Unknown";
					$empstatus_date 		= "Unknown";
					$empstatus_year 		= "Unknown";

				}

				$getdatehired 	= $empstatus_date;
				$getyearhired 	= $empstatus_year;
				$gettodayyear 	= date('Y');

				// additonal codes
				$todaysDate 	= date('Y-m-d');
				$lastyerenddate = date('Y-m-d', strtotime(date('Y').'-12-25'));
				if($todaysDate >= $lastyerenddate){
					$gettodayyear = date('Y', strtotime("+1 months", strtotime($lastyerenddate)));
				}else{
					$gettodayyear = date('Y');
				}

				$q_WorkStatus 	= "SELECT * FROM employmentworkstatus as empws, 
								masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_WorkStatus = mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus = mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}

				// if($empstatus_description === 'Active'){

				// 	$YearSelect = date('Y');

				// }else{

				// 	$YearSelect = $empstatus_year;
				// }

				if($gettodayyear === $YearSelect){

					$getend 	= date_create(date('Y-m-d'));

				}else{

					$getendtemp	= date("Y-m-d",strtotime($YearSelect.'-12-31'));
					$getend 	= date_create($getendtemp);

				}

				$getactive 	= date_create($getdatehired);
				$diff 		= date_diff($getend,$getactive);
				$totalsilvldays  = $diff->format("%a");

				if($getwrkstatus === 'Unknown' 
						|| $getwrkstatus != 'Regular' 
							|| $getyearhired === $YearSelect){

					$totalsilvl = 0;

				}else{

					$gettotalsilvlyear_divide = $totalsilvldays / 365;

					if(is_int($gettotalsilvlyear_divide)){

						$gettotalsilvlyear = $gettotalsilvlyear_divide;

					}else{

						$gettotalsilvlyear_temp = explode(".",$gettotalsilvlyear_divide);
						$gettotalsilvlyear = $gettotalsilvlyear_temp[0];

					}

					if($YearSelect >= 2020){
						
				        if($gettotalsilvlyear >= 1 && $gettotalsilvlyear <= 5){
							$totalsilvl = 5;
						}else if($gettotalsilvlyear >= 6 && $gettotalsilvlyear <= 8){
							$totalsilvl = 8;
						}else if($gettotalsilvlyear >= 9 && $gettotalsilvlyear <= 11){
							$totalsilvl = 11;
						}else if($gettotalsilvlyear >= 12 && $gettotalsilvlyear <= 14){
							$totalsilvl = 14;
						}else if($gettotalsilvlyear >= 15 && $gettotalsilvlyear <= 20){
							$totalsilvl = 17;
						}else if($gettotalsilvlyear >= 21){
							$totalsilvl = 20;
						}else if($gettotalsilvlyear == 0){
							$totalsilvl = 0;
						}

					}else{

						$hiredplusone = date('Y-m-d', strtotime('+1 year', strtotime($getdatehired)));

						if($date_now >= $hiredplusone){

							if($getyearhired >= 1991 && $getyearhired <= 2001){
								$totalsilvl = 16;
							}else if($getyearhired >= 2002 && $getyearhired <= 2006){
								$totalsilvl = 12;
							}else if($getyearhired >= 2007 && $getyearhired <= 2010){
								$totalsilvl = 10;
							}else if($getyearhired >= 2011 && $getyearhired <= 2014){
								$totalsilvl = 8;
							}else if($getyearhired >= 2015){
								$totalsilvl = 5;
							}

			          	}else{

			          		$totalsilvl = 0;

			          	}
			          	
			        }

				}

				$q_activities 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities 
								WHERE ta_mtkaCode IN('vacation','sick') and 
								(hr_remark='approvedwithpay' or hr_remark='outright') and ta_empID='$EmpID' and 
								YEAR(ta_periodStart)='$YearSelect'";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
				$d_activities 	= mysqli_fetch_row($r_activities);
				if(empty($d_activities[0])){
					$current_acitivies = 0;
				}else{
					$current_acitivies = $d_activities[0];
				}

				$remaining_activities = $totalsilvl - $current_acitivies;

				// echo $getwrkstatus.' '.$YearSelect.' '.$totalsilvldays.' '.$totalsilvl.' '.$current_acitivies.' '.$remaining_activities;
				echo number_format($totalsilvl,1).'*+*+*'.number_format($current_acitivies,1).'*+*+*'.number_format($remaining_activities,1).'*+*+*';

				$q_birthday = "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE 
							ta_mtkaCode='birthday' and (hr_remark='approvedwithpay' or hr_remark='outright') 
							and ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				$r_birthday = mysqli_query($conhris,$q_birthday) or die(mysql_error());
				$d_birthday = mysqli_fetch_row($r_birthday);
				if(empty($d_birthday[0])){
					$current_birthday = 0;
				}else{
					$current_birthday = $d_birthday[0];
				}
				echo number_format($current_birthday,1).'*+*+*';

				$q_anniversary = "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE 
							ta_mtkaCode='anniversary' and (hr_remark='approvedwithpay' or hr_remark='outright') 
							and ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				$r_anniversary = mysqli_query($conhris,$q_anniversary) or die(mysql_error());
				$d_anniversary = mysqli_fetch_row($r_anniversary);
				if(empty($d_anniversary[0])){
					$current_anniversary = 0;
				}else{
					$current_anniversary = $d_anniversary[0];
				}
				echo number_format($current_anniversary,1).'*+*+*';

	    	}
		}

		$idPeriodStart 	= date('Y-m-d', strtotime($_POST["idPeriodStart"]));
		$latestDate 	= date('Y-m-d');

		if($ta_mtkaID == 0){

			$counter 		= 0;
			$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
							WHERE ta.ta_empID='$EmpID' and ta.ta_mtkaID=mtka.mtka_id and 
							(YEAR(ta.ta_periodStart)='$YearSelect' or YEAR(ta.ta_periodEnd)='$YearSelect') 
							order by ta.ta_periodStart desc, ta.ta_createdAt desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$counter 		= $counter + 1;
					$idEmpID 		= $d_activities['ta_empID'];
					$ta_id 			= $d_activities['ta_id'];
					$ta_mtkrID 		= $d_activities['ta_mtkrID'];
					$ta_remark 		= $d_activities['ta_remark'];
					$ta_mtkrID 		= $d_activities['ta_mtkrID'];
					$hr_remark 		= $d_activities['hr_remark'];
					$ta_serial 		= $d_activities['ta_serial'];
					$ta_mtkaID 		= $d_activities['ta_mtkaID'];
					$position 		= "unknown";
					$ta_approvedBy 	= $d_activities['ta_approvedBy'];
					$hr_postingBy 	= $d_activities['hr_postingBy'];
					$hr_particular 	= htmlspecialchars_decode($d_activities['hr_particular'], ENT_QUOTES);

					$hr_postingAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['hr_postingAt'])));

					$ta_approvedRemark 		= $d_activities['ta_approvedRemark'];
					$ta_approvedParticular 	= $d_activities['ta_approvedParticular'];
					$ta_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['ta_approvedAt'])));


					$q_actremark 	= "SELECT * FROM masterfile_timekeepingremarks WHERE mtkr_id='$ta_mtkrID'";
					$r_actremark 	= mysqli_query($conhris,$q_actremark) or die(mysql_error());
					$d_actremark 	= mysqli_num_rows($r_actremark);
					if($d_actremark > 0 ){
						while($d_actremark = mysqli_fetch_assoc($r_actremark)) {
							$mtkr_particular = $d_actremark['mtkr_particular'];
						}
					}else{
						$mtkr_particular = "System Generated";
					}

					$q_empEmpID = "SELECT * FROM masterfile_employee WHERE EmpID='$idEmpID'";
					$r_empEmpID = mysqli_query($conhris,$q_empEmpID) or die(mysql_error());
					$d_empEmpID = mysqli_num_rows($r_empEmpID);
					if($d_empEmpID > 0 ){
						while($d_empEmpID = mysqli_fetch_assoc($r_empEmpID)) {

							$getName 	= $d_empEmpID['FName'].' '.$d_empEmpID['LName'];
							if($d_empEmpID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empEmpID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empEmpID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceEmpID = "../../motormate_hrms/".$d_empEmpID['me_imageLink'];
							}else{
								$imagesourceEmpID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_empAprID = "SELECT * FROM masterfile_employee WHERE EmpID='$ta_approvedBy'";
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

					$q_empHrID = "SELECT * FROM masterfile_employee WHERE EmpID='$hr_postingBy'";
					$r_empHrID = mysqli_query($conhris,$q_empHrID) or die(mysql_error());
					$d_empHrID = mysqli_num_rows($r_empHrID);
					if($d_empHrID > 0 ){
						while($d_empHrID = mysqli_fetch_assoc($r_empHrID)) {

							$getNameHrID 	= $d_empHrID['FName'].' '.$d_empHrID['LName'];
							if($d_empHrID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empHrID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empHrID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceHrID = "../../motormate_hrms/".$d_empHrID['me_imageLink'];
							}else{
								$imagesourceHrID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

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

	                $latestDate 		= date('Y-m-d', strtotime($d_activities['ta_periodStart']));

	                $mtka_particular 	= $d_activities['mtka_particular'];
					$mtka_type 			= $d_activities['mtka_type'];
					if($mtka_type === "approvedwithpay" || $mtka_type === "withadditional"){
						$categorycolor 	= "success";
					}else if($mtka_type === "approvedwithoutpay" || $mtka_type === "withdeduction"){
						$categorycolor 	= "danger";
					}else if($mtka_type === "bothwithandwithout"){
						$categorycolor 	= "info";
					}else{
						$categorycolor 	= "warning";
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
	                                    <div class="badge bg-'.$categorycolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_activities['mtka_particular']).'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($d_activities['ta_createdAt']))).'</p>
	                                </div>
	                            </div>

	                            <p class="text-muted mb-4">'.htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES).', '.$idPeriodDate.'</p>
	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-3">
	                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>';
	                                
	                                
	                                if($ta_remark === "cancelled"){

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
			                                    	<div class="flex-shrink-0">
	                                    				<div class="hstack gap-3">';
				                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
				                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($ta_remark).'
				                                            </a>
				                                        </div>
				                                    </div>
				                                </div>
			                                </div>

			                                <div class="flex-shrink-0">
			                                    <div class="hstack gap-1">
					                                <div class="flex-grow-1 text-muted">
					                                    <div class="flex-shrink-0">
                                							<div class="hstack gap-3">
                                								<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
						                                            <a href="#" class="text-info" 
						                                            	id="Print*#*#*'.
						                                            	$ta_id.'*#*#*'.
						                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
						                                            	$ta_mtkaID.'">
						                                            	<i class="ri-printer-line align-bottom me-1"></i>
						                                            	PRINT
						                                           	</a>
						                                        </div>
						                                    </div>
						                                </div>
						                            </div>
						                        </div>
						                    </div>

			                            ';

	                                }else{

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($ta_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $ta_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>
			                            ';

		                                if($ta_approvedRemark != "pending"){

		                                	if($ta_approvedBy == 0 && $hr_postingBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($ta_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$mtkr_particular.'
								                                            </a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                           	</a>
								                                        </div>
								                                    ';

								                                }else if($ta_approvedRemark === "cancelled"){

								                                
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$mtkr_particular.'
								                                            </a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                           	</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	if($idPeriodStart > $latestDate){

							                                    		echo '
								                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.'" class="text-center">
									                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
									                                            </a>
									                                        </div>
									                                        <div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
									                                            <a href="#" class="text-info" 
									                                            	id="Print*#*#*'.
									                                            	$ta_id.'*#*#*'.
									                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
									                                            	$ta_mtkaID.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i>
									                                           	</a>
									                                        </div>
									                                    ';
							                                    		

							                                    	}else{

							                                    		if($d_rcancelCount[0] != 0){

							                                    			echo '
							                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
										                                            <a href="#" class="text-danger" 
										                                            	id="cancel*#*#*'.$ta_id.'*#*#*'.strtoupper($ta_serial).'">
										                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
										                                            	REQUEST FOR CANCELLATION
										                                            </a>
										                                        </div>
							                                    			';

							                                    		}else{

							                                    			echo '
									                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.'" class="text-center">
										                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
										                                           	</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Change Date">
										                                            <a href="#" class="text-info" 
										                                            	id="Rchange*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-exchange-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
										                                            <a href="#" class="text-danger" 
										                                            	id="Rcancel*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-delete-bin-2-line me-1"></i>
										                                           	</a>
										                                        </div>
										                                    ';
							                                    			
							                                    		}

							                                    		
							                                    	}


							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                            ';

					                        }else if($hr_postingBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($hr_remark === "approvedwithpay" || $hr_remark === "outright"){

							                                    	if($idPeriodStart > $latestDate){

							                                    		echo '
													                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.'" class="text-center">
									                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
									                                           	</a>
									                                        </div>
									                                        <div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
									                                            <a href="#" class="text-info" 
									                                            	id="Print*#*#*'.
									                                            	$ta_id.'*#*#*'.
									                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
									                                            	$ta_mtkaID.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i>
									                                           	</a>
									                                        </div>
									                                    ';

							                                    		

							                                    	}else{

							                                    		if($d_rcancelCount[0] != 0){

							                                    			echo '
							                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
										                                            <a href="#" class="text-danger" 
										                                            	id="cancel*#*#*'.$ta_id.'*#*#*'.strtoupper($ta_serial).'">
										                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
										                                            	REQUEST FOR CANCELLATION
										                                            </a>
										                                        </div>
							                                    			';

							                                    		}else{


								                                    		echo '
														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.'" class="text-center">
										                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Change Date">
										                                            <a href="#" class="text-info" 
										                                            	id="Rchange*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-exchange-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
										                                            <a href="#" class="text-danger" 
										                                            	id="Rcancel*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-delete-bin-2-line me-1"></i>
										                                           	</a>
										                                        </div>
										                                    ';

										                                }

							                                    	}
											                        


								                                }else if($hr_remark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'
								                                            </a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                           	</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	if($idPeriodStart > $latestDate){

							                                    		echo '
								                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
									                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
									                                            </a>
									                                        </div>
									                                        <div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
									                                            <a href="#" class="text-info" 
									                                            	id="Print*#*#*'.
									                                            	$ta_id.'*#*#*'.
									                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
									                                            	$ta_mtkaID.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i>
									                                            </a>
									                                        </div>
									                                    ';

							                                    	}else{

							                                    		if($d_rcancelCount[0] != 0){

							                                    			echo '
							                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
										                                            <a href="#" class="text-danger" 
										                                            	id="cancel*#*#*'.$ta_id.'*#*#*'.strtoupper($ta_serial).'">
										                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
										                                            	REQUEST FOR CANCELLATION
										                                            </a>
										                                        </div>
							                                    			';

							                                    		}else{

								                                    		echo '
									                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
										                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Change Date">
										                                            <a href="#" class="text-info" 
										                                            	id="Rchange*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-exchange-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
										                                            <a href="#" class="text-danger" 
										                                            	id="Rcancel*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-delete-bin-2-line me-1"></i>
										                                           	</a>
										                                        </div>
										                                    ';
										                                }
							                                    	}

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

			                                }else if($ta_approvedBy != 0){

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

							                                    if($ta_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($ta_approvedRemark).'
								                                            </a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                           	</a>
								                                        </div>
								                                    ';

								                                }else if($ta_approvedRemark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'
								                                            </a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                           	</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	if($idPeriodStart > $latestDate){

							                                    		echo '
							                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
								                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($ta_approvedRemark).'</a>
									                                        </div>
									                                        <div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
									                                            <a href="#" class="text-info" 
									                                            id="Print*#*#*'.
									                                            	$ta_id.'*#*#*'.
									                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
									                                            	$ta_mtkaID.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i></a>
									                                        </div>
								                                        ';
							                                    		

							                                    	}else{

							                                    		if($d_rcancelCount[0] != 0){

							                                    			echo '
							                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
										                                            <a href="#" class="text-danger" 
										                                            	id="cancel*#*#*'.$ta_id.'*#*#*'.strtoupper($ta_serial).'">
										                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
										                                            	REQUEST FOR CANCELLATION
										                                            </a>
										                                        </div>
							                                    			';

							                                    		}else{

								                                    		echo '
								                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
									                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($ta_approvedRemark).'</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Change Date">
										                                            <a href="#" class="text-info" 
										                                            	id="Rchange*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-exchange-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
										                                            <a href="#" class="text-danger" 
										                                            	id="Rcancel*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-delete-bin-2-line me-1"></i>
										                                           	</a>
										                                        </div>
									                                        ';

									                                    }
							                                    	}

							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>
					                            ';

			                                }

		                                }else{


		                                	// <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
	                                        //     <a href="#" class="text-info" 
	                                        //     id="Edit*#*#*'.
	                                        //     	$ta_id.'*#*#*'.
	                                        //     	ucwords($d_activities['mtka_particular']).'*#*#*'.
	                                        //     	$ta_mtkaID.'">
	                                        //     	<i class="ri-pencil-line align-bottom me-1"></i></a>
	                                        // </div>
	                                        // <div class="vr"></div>
			                            	echo '
			                            		<div class="flex-shrink-0">
				                                    <div class="hstack gap-3">
				                                    	
				                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
				                                            <a href="#" class="text-danger" 
				                                            	id="cancel*#*#*'.$ta_id.'*#*#*'.strtoupper($ta_serial).'">
				                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
				                                            	FOR SELF-CANCELLATION
				                                            </a>
				                                        </div>
				                                    </div>
				                                </div>
				                            ';

		                                }

		                            }
		                            	
		                                
	                            echo '</div>

	                        </div>
	                    </li>

					';

				}

			}


			// undertime over time

			$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_empID='$EmpID' and YEAR(tuo_periodStartDate)='$YearSelect' 
							order by tuo_periodStartDate desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$counter 				= $counter + 1;
					$tou_id 				= $d_activities['tou_id'];
					$tou_empID 				= $d_activities['tou_empID'];
					$tou_serial 			= strtoupper($d_activities['tou_serial']);
					$tuo_particular 		= $d_activities['tuo_particular'];
					$tuo_periodStartDate 	= $d_activities['tuo_periodStartDate'];
					$tuo_periodEndDate 		= $d_activities['tuo_periodEndDate'];
					$tuo_periodStartTime 	= date("h:i A", strtotime($d_activities['tuo_periodStartTime']));
					$tuo_periodEndTime 		= date("h:i A", strtotime($d_activities['tuo_periodEndTime']));
					$tuo_consume 			= number_format($d_activities['tuo_consume']);
					$tuo_category 			= $d_activities['tuo_category'];

					if($tuo_category = "undertime"){

						$categorycolor 	= "danger";
						$ta_mtkaID 		= 21;

					}else if($tuo_category 	= "overtime"){

						$categorycolor 	= "success";
						$ta_mtkaID 		= 22;

					}

					if($d_activities['tuo_periodStartDate'] === $d_activities['tuo_periodEndDate']){

	                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
	                					.' '.$tuo_periodStartTime.' • '.$tuo_periodEndTime;

	                }else{

	                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
	                					.' '.$tuo_periodStartTime.' • '.strtoupper(date("YMd", strtotime($d_activities['tuo_periodEndDate'])))
	                					.' '.$tuo_periodEndTime;
	                }

					$tuo_consume 			= $d_activities['tuo_consume'];
					$tuo_breakDeduction 	= $d_activities['tuo_breakDeduction'];
					$tuo_remark 			= $d_activities['tuo_remark'];
					$tuo_category 			= $d_activities['tuo_category'];

					$tuo_createdBy 	= $d_activities['tuo_createdBy'];
					$q_empEmpID = "SELECT * FROM masterfile_employee WHERE EmpID='$tou_empID'";
					$r_empEmpID = mysqli_query($conhris,$q_empEmpID) or die(mysql_error());
					$d_empEmpID = mysqli_num_rows($r_empEmpID);
					if($d_empEmpID > 0 ){
						while($d_empEmpID = mysqli_fetch_assoc($r_empEmpID)) {

							$getName 	= $d_empEmpID['FName'].' '.$d_empEmpID['LName'];
							if($d_empEmpID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empEmpID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empEmpID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceEmpID = "../../motormate_hrms/".$d_empEmpID['me_imageLink'];
							}else{
								$imagesourceEmpID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}
					$tuo_createdAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tuo_createdAt'])));

					
					$tuo_approvedRemark = $d_activities['tuo_approvedRemark'];
					$tuo_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tuo_approvedAt'])));
					$tuo_approvedBy 	= $d_activities['tuo_approvedBy'];
					$q_empAprID = "SELECT * FROM masterfile_employee WHERE EmpID='$tuo_approvedBy'";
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


					$tuo_postedNotation 	= htmlspecialchars_decode($d_activities['tuo_postedNotation'], ENT_QUOTES);
					$tuo_postedRemark 		= $d_activities['tuo_postedRemark'];
					$tuo_postedBy 			= $d_activities['tuo_postedBy'];
					$tuo_postedAt 			= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tuo_postedAt'])));
					$q_empHrID = "SELECT * FROM masterfile_employee WHERE EmpID='$tuo_postedBy'";
					$r_empHrID = mysqli_query($conhris,$q_empHrID) or die(mysql_error());
					$d_empHrID = mysqli_num_rows($r_empHrID);
					if($d_empHrID > 0 ){
						while($d_empHrID = mysqli_fetch_assoc($r_empHrID)) {

							$getNameHrID 	= $d_empHrID['FName'].' '.$d_empHrID['LName'];
							if($d_empHrID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empHrID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empHrID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceHrID = "../../motormate_hrms/".$d_empHrID['me_imageLink'];
							}else{
								$imagesourceHrID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					// echo $tou_serial.'<br/>';

					echo '

						<li class="list-group-item border-bottom border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$categorycolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($tuo_category).'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($tuo_createdAt))).'</p>
	                                </div>
	                            </div>

	                            <p class="text-muted mb-4">'.htmlspecialchars_decode($d_activities['tuo_particular'], ENT_QUOTES).', '.$idPeriodDate.' ('.$tuo_consume.' hrs)</p>
	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-3">
	                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>';
	                                
	                                
	                                if($tuo_remark === "cancelled"){

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    echo '
			                                    	<div data-bs-toggle="tooltip" data-bs-placement="top">
			                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tuo_remark).'</a>
			                                        </div>
			                                </div>';

	                                }else{

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($tuo_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $tuo_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>
			                           	';

		                                if($tuo_approvedRemark != "pending"){

		                                	if($tuo_approvedBy == 0 && $tuo_postedBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tuo_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                    ';

								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tou_id.'*#*#*'.
								                                            	ucwords($tuo_category).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                            ';

					                        }else if($tuo_postedBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tuo_approvedRemark === "approvedwithpay"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tou_id.'*#*#*'.
								                                            	ucwords($tuo_category).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

								                                }else if($tuo_approvedRemark === "withdeduction"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.'" class="text-center">
								                                            <a href="#" class="text-danger""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tou_id.'*#*#*'.
								                                            	ucwords($tuo_category).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';


								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tou_id.'*#*#*'.
								                                            	ucwords($tuo_category).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                            ';

			                                }else if($tuo_approvedBy != 0){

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

							                                    if($tuo_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($tuo_approvedRemark).'</a>
								                                        </div>
								                                    ';

								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '

							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
								                                            <a href="#" class="text-success" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($tuo_approvedRemark).'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tou_id.'*#*#*'.
								                                            	ucwords($tuo_category).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';


							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>
					                            ';

			                                }

		                                }else{

			                            	echo '
			                            		<div class="flex-shrink-0">
				                                    <div class="hstack gap-3">
				                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
				                                            <a href="#" class="text-warning" 
				                                            	id="cancel*#*#*'.$tou_id.'*#*#*'.strtoupper($tou_serial).'">
				                                            	<i class="ri-pencil-line align-bottom me-1"></i> 
				                                            	FOR SELF-CANCELLATION
				                                            </a>
				                                        </div>
				                                    </div>
				                                </div>
				                            ';

		                                }

		                            }
		                            	
		                                
	                            echo '</div>

	                        </div>
	                    </li>

					';


				}

			}

			$q_activities 	= "SELECT * FROM timekeepingtracking WHERE tktr_empID='$EmpID' and YEAR(tktr_periodDate)='$YearSelect' 
							order by tktr_periodDate desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$counter 			= $counter + 1;
					$ta_mtkaID 			= 10;
					$tktr_id 			= $d_activities['tktr_id'];
					$tktr_empID 		= $d_activities['tktr_empID'];
					$tktr_serial 		= strtoupper($d_activities['tktr_serial']);
					$tktr_periodDate 	= strtoupper(date("YMd", strtotime($d_activities['tktr_periodDate'])));
					$tktr_mtkthID 		= $d_activities['tktr_mtkthID'];
					$tktr_particular 	= htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES);
					$tktr_remark 		= $d_activities['tktr_remark'];

					$q_mtktheader 	= "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID'";
					$r_mtktheader 	= mysqli_query($conhris,$q_mtktheader) or die(mysql_error());
					$d_mtktheader 	= mysqli_num_rows($r_mtktheader);
					if($d_mtktheader > 0 ){
						while($d_mtktheader = mysqli_fetch_assoc($r_mtktheader)) {
							$mtkth_particular = $d_mtktheader['mtkth_particular'].' • '.$d_mtktheader['mtkth_attlog'].' Attlog';
						}
					}else{
						$mtkth_particular = "Unknown";
					}

					$tktr_createdBy 	= $d_activities['tktr_createdBy'];
					$q_empEmpID = "SELECT * FROM masterfile_employee WHERE EmpID='$tktr_empID'";
					$r_empEmpID = mysqli_query($conhris,$q_empEmpID) or die(mysql_error());
					$d_empEmpID = mysqli_num_rows($r_empEmpID);
					if($d_empEmpID > 0 ){
						while($d_empEmpID = mysqli_fetch_assoc($r_empEmpID)) {

							$getName 	= $d_empEmpID['FName'].' '.$d_empEmpID['LName'];
							if($d_empEmpID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empEmpID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empEmpID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceEmpID = "../../motormate_hrms/".$d_empEmpID['me_imageLink'];
							}else{
								$imagesourceEmpID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$tktr_approvedRemark = $d_activities['tktr_approvedRemark'];
					$tktr_createdAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tktr_createdAt'])));
					$tktr_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tktr_approvedAt'])));
					$tktr_approvedBy 	= $d_activities['tktr_approvedBy'];
					$q_empAprID = "SELECT * FROM masterfile_employee WHERE EmpID='$tktr_approvedBy'";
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


					$tktr_hrNotation 	= htmlspecialchars_decode($d_activities['tktr_hrNotation'], ENT_QUOTES);
					$tktr_hrRemarks 	= $d_activities['tktr_hrRemarks'];
					$tktr_hrmodifiedBy 	= $d_activities['tktr_hrmodifiedBy'];
					$tktr_hrmodifiedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tktr_hrmodifiedAt'])));
					$q_empHrID = "SELECT * FROM masterfile_employee WHERE EmpID='$tktr_hrmodifiedBy'";
					$r_empHrID = mysqli_query($conhris,$q_empHrID) or die(mysql_error());
					$d_empHrID = mysqli_num_rows($r_empHrID);
					if($d_empHrID > 0 ){
						while($d_empHrID = mysqli_fetch_assoc($r_empHrID)) {

							$getNameHrID 	= $d_empHrID['FName'].' '.$d_empHrID['LName'];
							if($d_empHrID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empHrID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empHrID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceHrID = "../../motormate_hrms/".$d_empHrID['me_imageLink'];
							}else{
								$imagesourceHrID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);
			
					if($tktr_hrRemarks === "cancelled" || $tktr_hrRemarks === "disapproved"){
						$categorycolor = "danger";
					}else{
						$categorycolor = "success";
					}

					// echo $tou_serial.'<br/>';

					echo '

						<li class="list-group-item border-bottom border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$categorycolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>Tracking • '.$mtkth_particular.'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($tktr_createdAt))).'</p>
	                                </div>
	                            </div>';

	                            echo '
	                            	<p class="text-muted mb-4">'.htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).', '.$tktr_periodDate.' <a href="#" class="text-info"><i class="ri-add-circle-line align-bottom me-1"></i></a> <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i></a></p>
	                            ';

	                            echo '
	                            	<div class="d-flex align-items-start">

		                                <div class="flex-shrink-0 avatar-xs me-3">
		                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
		                                </div>
	                            ';
	                                
	                                
	                                if($tktr_remark === "cancelled"){

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
			                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tktr_remark).'</a>
			                                        </div>
			                                </div>
			                            ';

	                                }else{

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($tktr_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $tktr_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>
			                            ';

		                                if($tktr_approvedRemark != "pending"){

		                                	if($tktr_approvedBy == 0 && $tktr_hrmodifiedBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tktr_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                    ';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	$tktr_mtkthID.'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                            ';

					                        }else if($tktr_hrmodifiedBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tktr_approvedRemark === "approvedwithpay"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tktr_approvedRemark).' • '.$tktr_createdAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	$tktr_mtkthID.'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tktr_approvedRemark).' • '.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	$tktr_mtkthID.'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                            ';

			                                }else if($tktr_approvedBy != 0){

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

							                                    if($tktr_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$tktr_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($tktr_approvedRemark).'</a>
								                                        </div>
								                                    ';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$tktr_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
								                                            <a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($tktr_approvedRemark).'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	$tktr_mtkthID.'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>
					                            ';

			                                }

		                                }else{

			                            	echo '
			                            		<div class="flex-shrink-0">
				                                    <div class="hstack gap-3">
				                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
				                                            <a href="#" class="text-warning" 
				                                            	id="cancel*#*#*'.$tktr_id.'*#*#*'.strtoupper($tktr_serial).'">
				                                            	<i class="ri-pencil-line align-bottom me-1"></i> 
				                                            	FOR SELF-CANCELLATION
				                                            </a>
				                                        </div>
				                                    </div>
				                                </div>
				                            ';

		                                }

		                            }
		                            	
		                                
	                            echo '</div>

	                        </div>
	                    </li>

					';


				}

			}

			if($counter == 0){


				echo '
					<li class="list-group-item border-bottom border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body">
				                    <div class="text-center py-5">
				                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
				                        <h5 class="mt-2">" Hooray! No Activity Found "</h5>
				                        <p class="text-muted mb-0">We did not find any Employee Activities.</p>
				                    </div>
					            </div>
					        </div>
					    </div>
	                </li>

				';

			}





		}else if($ta_mtkaID == 21 || $ta_mtkaID == 22){

			// undertime and overtime here
			if($ta_mtkaID == 21){

				$tuo_category 	= "undertime";
				$categorycolor 	= "danger";

			}else if($ta_mtkaID == 22){

				$tuo_category 	= "overtime";
				$categorycolor 	= "success";

			}

			$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_empID='$EmpID' and YEAR(tuo_periodStartDate)='$YearSelect' 
							and tuo_category='$tuo_category' order by tuo_periodStartDate desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$tou_id 				= $d_activities['tou_id'];
					$tou_empID 				= $d_activities['tou_empID'];
					$tou_serial 			= strtoupper($d_activities['tou_serial']);
					$tuo_particular 		= $d_activities['tuo_particular'];
					$tuo_periodStartDate 	= $d_activities['tuo_periodStartDate'];
					$tuo_periodEndDate 		= $d_activities['tuo_periodEndDate'];
					$tuo_periodStartTime 	= date("h:i A", strtotime($d_activities['tuo_periodStartTime']));
					$tuo_periodEndTime 		= date("h:i A", strtotime($d_activities['tuo_periodEndTime']));
					$tuo_consume 			= number_format($d_activities['tuo_consume']);

					if($d_activities['tuo_periodStartDate'] === $d_activities['tuo_periodEndDate']){

	                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
	                					.' '.$tuo_periodStartTime.' • '.$tuo_periodEndTime;

	                }else{

	                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
	                					.' '.$tuo_periodStartTime.' • '.strtoupper(date("YMd", strtotime($d_activities['tuo_periodEndDate'])))
	                					.' '.$tuo_periodEndTime;
	                }

					$tuo_consume 			= $d_activities['tuo_consume'];
					$tuo_breakDeduction 	= $d_activities['tuo_breakDeduction'];
					$tuo_remark 			= $d_activities['tuo_remark'];
					$tuo_category 			= $d_activities['tuo_category'];

					$tuo_createdBy 	= $d_activities['tuo_createdBy'];
					$q_empEmpID = "SELECT * FROM masterfile_employee WHERE EmpID='$tou_empID'";
					$r_empEmpID = mysqli_query($conhris,$q_empEmpID) or die(mysql_error());
					$d_empEmpID = mysqli_num_rows($r_empEmpID);
					if($d_empEmpID > 0 ){
						while($d_empEmpID = mysqli_fetch_assoc($r_empEmpID)) {

							$getName 	= $d_empEmpID['FName'].' '.$d_empEmpID['LName'];
							if($d_empEmpID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empEmpID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empEmpID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceEmpID = "../../motormate_hrms/".$d_empEmpID['me_imageLink'];
							}else{
								$imagesourceEmpID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}
					$tuo_createdAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tuo_createdAt'])));

					
					$tuo_approvedRemark = $d_activities['tuo_approvedRemark'];
					$tuo_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tuo_approvedAt'])));
					$tuo_approvedBy 	= $d_activities['tuo_approvedBy'];
					$q_empAprID = "SELECT * FROM masterfile_employee WHERE EmpID='$tuo_approvedBy'";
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


					$tuo_postedNotation 	= htmlspecialchars_decode($d_activities['tuo_postedNotation'], ENT_QUOTES);
					$tuo_postedRemark 		= $d_activities['tuo_postedRemark'];
					$tuo_postedBy 			= $d_activities['tuo_postedBy'];
					$tuo_postedAt 			= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tuo_postedAt'])));
					$q_empHrID = "SELECT * FROM masterfile_employee WHERE EmpID='$tuo_postedBy'";
					$r_empHrID = mysqli_query($conhris,$q_empHrID) or die(mysql_error());
					$d_empHrID = mysqli_num_rows($r_empHrID);
					if($d_empHrID > 0 ){
						while($d_empHrID = mysqli_fetch_assoc($r_empHrID)) {

							$getNameHrID 	= $d_empHrID['FName'].' '.$d_empHrID['LName'];
							if($d_empHrID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empHrID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empHrID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceHrID = "../../motormate_hrms/".$d_empHrID['me_imageLink'];
							}else{
								$imagesourceHrID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					// echo $tou_serial.'<br/>';

					echo '

						<li class="list-group-item border-bottom border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$categorycolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($tuo_category).'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($tuo_createdAt))).'</p>
	                                </div>
	                            </div>

	                            <p class="text-muted mb-4">'.htmlspecialchars_decode($d_activities['tuo_particular'], ENT_QUOTES).', '.$idPeriodDate.' ('.$tuo_consume.' hrs)</p>
	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-3">
	                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>';
	                                
	                                
	                                if($tuo_remark === "cancelled"){

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
			                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tuo_remark).'</a>
			                                        </div>
			                                </div>
			                            ';

	                                }else{

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($tuo_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $tuo_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>
			                           	';

		                                if($tuo_approvedRemark != "pending"){

		                                	if($tuo_approvedBy == 0 && $tuo_postedBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tuo_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                    ';

								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tou_id.'*#*#*'.
								                                            	ucwords($tuo_category).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                           	';

					                        }else if($tuo_postedBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tuo_approvedRemark === "approvedwithpay"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tou_id.'*#*#*'.
								                                            	ucwords($tuo_category).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

								                                }else if($tuo_approvedRemark === "withdeduction"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.'" class="text-center">
								                                            <a href="#" class="text-danger""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tou_id.'*#*#*'.
								                                            	ucwords($tuo_category).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';


								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tou_id.'*#*#*'.
								                                            	ucwords($tuo_category).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                   	';

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                            ';

			                                }else if($tuo_approvedBy != 0){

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

							                                    if($tuo_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($tuo_approvedRemark).'</a>
								                                        </div>
								                                    ';

								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
								                                            <a href="#" class="text-success" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($tuo_approvedRemark).'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tou_id.'*#*#*'.
								                                            	ucwords($tuo_category).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                   	';

							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>
					                            ';

			                                }

		                                }else{

			                            	echo '
			                            		<div class="flex-shrink-0">
				                                    <div class="hstack gap-3">
				                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
				                                            <a href="#" class="text-warning" 
				                                            	id="cancel*#*#*'.$tou_id.'*#*#*'.strtoupper($tou_serial).'">
				                                            	<i class="ri-pencil-line align-bottom me-1"></i> 
				                                            	FOR SELF-CANCELLATION
				                                            </a>
				                                        </div>
				                                    </div>
				                                </div>
				                            ';

		                                }

		                            }
		                            	
		                                
	                            echo '</div>

	                        </div>
	                    </li>

					';

				}

			}else{


				echo '
					<li class="list-group-item border-bottom border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body">
				                    <div class="text-center py-5">
				                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
				                        <h5 class="mt-2">" Hooray! No Activity Found "</h5>
				                        <p class="text-muted mb-0">We did not find any Employee Activities.</p>
				                    </div>
					            </div>
					        </div>
					    </div>
	                </li>

				';

			}


		}else if($ta_mtkaID == 20){

			// suspension here 


		}else if($ta_mtkaID == 10){

			// tracking slip code here

			$q_activities 	= "SELECT * FROM timekeepingtracking WHERE tktr_empID='$EmpID' and YEAR(tktr_periodDate)='$YearSelect' 
							order by tktr_periodDate desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$tktr_id 			= $d_activities['tktr_id'];
					$tktr_empID 		= $d_activities['tktr_empID'];
					$tktr_serial 		= strtoupper($d_activities['tktr_serial']);
					$tktr_periodDate 	= strtoupper(date("YMd", strtotime($d_activities['tktr_periodDate'])));
					$tktr_mtkthID 		= $d_activities['tktr_mtkthID'];
					$tktr_particular 	= htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES);
					$tktr_remark 		= $d_activities['tktr_remark'];

					$q_mtktheader 	= "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID'";
					$r_mtktheader 	= mysqli_query($conhris,$q_mtktheader) or die(mysql_error());
					$d_mtktheader 	= mysqli_num_rows($r_mtktheader);
					if($d_mtktheader > 0 ){
						while($d_mtktheader = mysqli_fetch_assoc($r_mtktheader)) {
							$mtkth_particular = $d_mtktheader['mtkth_particular'].' • '.$d_mtktheader['mtkth_attlog'].' Attlog';
						}
					}else{
						$mtkth_particular = "Unknown";
					}

					$tktr_createdBy 	= $d_activities['tktr_createdBy'];
					$q_empEmpID = "SELECT * FROM masterfile_employee WHERE EmpID='$tktr_empID'";
					$r_empEmpID = mysqli_query($conhris,$q_empEmpID) or die(mysql_error());
					$d_empEmpID = mysqli_num_rows($r_empEmpID);
					if($d_empEmpID > 0 ){
						while($d_empEmpID = mysqli_fetch_assoc($r_empEmpID)) {

							$getName 	= $d_empEmpID['FName'].' '.$d_empEmpID['LName'];
							if($d_empEmpID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empEmpID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empEmpID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceEmpID = "../../motormate_hrms/".$d_empEmpID['me_imageLink'];
							}else{
								$imagesourceEmpID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}
					$tktr_createdAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tktr_createdAt'])));

					
					$tktr_approvedRemark = $d_activities['tktr_approvedRemark'];
					$tktr_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tktr_approvedAt'])));
					$tktr_approvedBy 	= $d_activities['tktr_approvedBy'];
					$q_empAprID = "SELECT * FROM masterfile_employee WHERE EmpID='$tktr_approvedBy'";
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


					$tktr_hrNotation 	= htmlspecialchars_decode($d_activities['tktr_hrNotation'], ENT_QUOTES);
					$tktr_hrRemarks 	= $d_activities['tktr_hrRemarks'];
					$tktr_hrmodifiedBy 	= $d_activities['tktr_hrmodifiedBy'];
					$tktr_hrmodifiedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tktr_hrmodifiedAt'])));
					$q_empHrID = "SELECT * FROM masterfile_employee WHERE EmpID='$tktr_hrmodifiedBy'";
					$r_empHrID = mysqli_query($conhris,$q_empHrID) or die(mysql_error());
					$d_empHrID = mysqli_num_rows($r_empHrID);
					if($d_empHrID > 0 ){
						while($d_empHrID = mysqli_fetch_assoc($r_empHrID)) {

							$getNameHrID 	= $d_empHrID['FName'].' '.$d_empHrID['LName'];
							if($d_empHrID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empHrID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empHrID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceHrID = "../../motormate_hrms/".$d_empHrID['me_imageLink'];
							}else{
								$imagesourceHrID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);
			
					if($tktr_hrRemarks === "cancelled" || $tktr_hrRemarks === "disapproved"){
						$categorycolor = "danger";
					}else{
						$categorycolor = "success";
					}

					// echo $tou_serial.'<br/>';

					echo '

						<li class="list-group-item border-bottom border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$categorycolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>Tracking • '.$mtkth_particular.'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($tktr_createdAt))).'</p>
	                                </div>
	                            </div>';

	                            echo '
	                            	`<p class="text-muted mb-4">'.htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).', '.$tktr_periodDate.' <a href="#" class="text-info"><i class="ri-add-circle-line align-bottom me-1"></i></a> <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i></a></p>
	                           	';

	                            echo '
	                            	<div class="d-flex align-items-start">

		                                <div class="flex-shrink-0 avatar-xs me-3">
		                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
		                                </div>
	                            ';
	                                
	                                
	                                if($tktr_remark === "cancelled"){

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
			                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tktr_remark).'</a>
			                                        </div>
			                                </div>
			                            ';

	                                }else{

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($tktr_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $tktr_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>
			                           	';

		                                if($tktr_approvedRemark != "pending"){

		                                	if($tktr_approvedBy == 0 && $tktr_hrmodifiedBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tktr_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                    ';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                   	';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	$tktr_mtkthID.'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                            ';

					                        }else if($tktr_hrmodifiedBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tktr_approvedRemark === "approvedwithpay"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tktr_approvedRemark).' • '.$tktr_createdAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	$tktr_mtkthID.'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tktr_approvedRemark).' • '.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	$tktr_mtkthID.'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                            ';

			                                }else if($tktr_approvedBy != 0){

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

							                                    if($tktr_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$tktr_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($tktr_approvedRemark).'</a>
								                                        </div>
								                                    ';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$tktr_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	echo '
							                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
								                                            <a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($tktr_approvedRemark).'</a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                                            <a href="#" class="text-info" 
								                                            id="Edit*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	$tktr_mtkthID.'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-pencil-line align-bottom me-1"></i></a>
								                                        </div>
								                                    ';

							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>
					                            ';

			                                }

		                                }else{

			                            	echo '
			                            		<div class="flex-shrink-0">
				                                    <div class="hstack gap-3">
				                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
				                                            <a href="#" class="text-warning" 
				                                            	id="cancel*#*#*'.$tktr_id.'*#*#*'.strtoupper($tktr_serial).'">
				                                            	<i class="ri-pencil-line align-bottom me-1"></i> 
				                                            	FOR SELF-CANCELLATION
				                                            </a>
				                                        </div>
				                                    </div>
				                                </div>
				                            ';

		                                }

		                            }
		                            	
		                                
	                            echo '</div>

	                        </div>
	                    </li>

					';


				}

			}else{


				echo '
					<li class="list-group-item border-bottom border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body">
				                    <div class="text-center py-5">
				                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
				                        <h5 class="mt-2">" Hooray! No Tracking Found "</h5>
				                        <p class="text-muted mb-0">We did not find any Employee Tracking.</p>
				                    </div>
					            </div>
					        </div>
					    </div>
	                </li>

				';

			}



		}else{

			$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
							WHERE ta.ta_empID='$EmpID' and ta.ta_mtkaID=mtka.mtka_id and 
							(YEAR(ta.ta_periodStart)='$YearSelect' or YEAR(ta.ta_periodEnd)='$YearSelect') and ta_mtkaID='$ta_mtkaID' 
							order by ta.ta_periodStart desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$idEmpID 		= $d_activities['ta_empID'];
					$ta_id 			= $d_activities['ta_id'];
					$ta_mtkrID 		= $d_activities['ta_mtkrID'];
					$ta_remark 		= $d_activities['ta_remark'];
					$ta_mtkrID 		= $d_activities['ta_mtkrID'];
					$hr_remark 		= $d_activities['hr_remark'];
					$ta_serial 		= $d_activities['ta_serial'];
					$position 		= "unknown";
					$ta_approvedBy 	= $d_activities['ta_approvedBy'];
					$hr_postingBy 	= $d_activities['hr_postingBy'];
					$hr_particular 	= htmlspecialchars_decode($d_activities['hr_particular'], ENT_QUOTES);

					$hr_postingAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['hr_postingAt'])));

					$ta_approvedRemark 		= $d_activities['ta_approvedRemark'];
					$ta_approvedParticular 	= $d_activities['ta_approvedParticular'];
					$ta_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['ta_approvedAt'])));


					$q_actremark 	= "SELECT * FROM masterfile_timekeepingremarks WHERE mtkr_id='$ta_mtkrID'";
					$r_actremark 	= mysqli_query($conhris,$q_actremark) or die(mysql_error());
					$d_actremark 	= mysqli_num_rows($r_actremark);
					if($d_actremark > 0 ){
						while($d_actremark = mysqli_fetch_assoc($r_actremark)) {
							$mtkr_particular = $d_actremark['mtkr_particular'];
						}
					}else{
						$mtkr_particular = "System Generated";
					}

					$q_empEmpID = "SELECT * FROM masterfile_employee WHERE EmpID='$idEmpID'";
					$r_empEmpID = mysqli_query($conhris,$q_empEmpID) or die(mysql_error());
					$d_empEmpID = mysqli_num_rows($r_empEmpID);
					if($d_empEmpID > 0 ){
						while($d_empEmpID = mysqli_fetch_assoc($r_empEmpID)) {

							$getName 	= $d_empEmpID['FName'].' '.$d_empEmpID['LName'];
							if($d_empEmpID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empEmpID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empEmpID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceEmpID = "../../motormate_hrms/".$d_empEmpID['me_imageLink'];
							}else{
								$imagesourceEmpID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_empAprID = "SELECT * FROM masterfile_employee WHERE EmpID='$ta_approvedBy'";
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

					$q_empHrID = "SELECT * FROM masterfile_employee WHERE EmpID='$hr_postingBy'";
					$r_empHrID = mysqli_query($conhris,$q_empHrID) or die(mysql_error());
					$d_empHrID = mysqli_num_rows($r_empHrID);
					if($d_empHrID > 0 ){
						while($d_empHrID = mysqli_fetch_assoc($r_empHrID)) {

							$getNameHrID 	= $d_empHrID['FName'].' '.$d_empHrID['LName'];
							if($d_empHrID['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_empHrID['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_empHrID['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesourceHrID = "../../motormate_hrms/".$d_empHrID['me_imageLink'];
							}else{
								$imagesourceHrID = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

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

	                $latestDate 		= date('Y-m-d', strtotime($d_activities['ta_periodStart']));

	                $mtka_particular 	= $d_activities['mtka_particular'];
					$mtka_type 			= $d_activities['mtka_type'];
					if($mtka_type === "approvedwithpay" || $mtka_type === "withadditional"){
						$categorycolor 	= "success";
					}else if($mtka_type === "approvedwithoutpay" || $mtka_type === "withdeduction"){
						$categorycolor 	= "danger";
					}else if($mtka_type === "bothwithandwithout"){
						$categorycolor 	= "info";
					}else{
						$categorycolor 	= "warning";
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
	                                    <div class="badge bg-'.$categorycolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_activities['mtka_particular']).'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($d_activities['ta_createdAt']))).'</p>
	                                </div>
	                            </div>

	                            <p class="text-muted mb-4">'.htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES).', '.$idPeriodDate.'</p>
	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-3">
	                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>';
	                                
	                                
	                                if($ta_remark === "cancelled"){

	                                	// echo '
	                                	// 	<div class="flex-grow-1 text-muted">
			                            //         <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                            //         echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
			                            //                 <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($ta_remark).'</a>
			                            //             </div>
			                            //     </div>
			                            // ';

			                            echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
			                                    	<div class="flex-shrink-0">
	                                    				<div class="hstack gap-3">';
				                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
				                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($ta_remark).'
				                                            </a>
				                                        </div>
				                                    </div>
				                                </div>
			                                </div>

			                                <div class="flex-shrink-0">
			                                    <div class="hstack gap-1">
					                                <div class="flex-grow-1 text-muted">
					                                    <div class="flex-shrink-0">
                                							<div class="hstack gap-3">
                                								<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
						                                            <a href="#" class="text-info" 
						                                            	id="Print*#*#*'.
						                                            	$ta_id.'*#*#*'.
						                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
						                                            	$ta_mtkaID.'">
						                                            	<i class="ri-printer-line align-bottom me-1"></i>
						                                            	PRINT
						                                           	</a>
						                                        </div>
						                                    </div>
						                                </div>
						                            </div>
						                        </div>
						                    </div>

			                            ';

	                                }else{

	                                	echo '
	                                		<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($ta_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $ta_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>
			                            ';

		                                if($ta_approvedRemark != "pending"){

		                                	if($ta_approvedBy == 0 && $hr_postingBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($ta_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$mtkr_particular.'
								                                            </a>
								                                        </div>
								                                    ';

								                                }else if($ta_approvedRemark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$mtkr_particular.'
								                                            </a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                           	</a>
								                                        </div>

								                                    ';

							                                    }else{

							                                    	if($idPeriodStart > $latestDate){

							                                    		echo '
								                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.'" class="text-center">
									                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
									                                            </a>
									                                        </div>
									                                        <div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
									                                            <a href="#" class="text-info" 
									                                            	id="Print*#*#*'.
									                                            	$ta_id.'*#*#*'.
									                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
									                                            	$ta_mtkaID.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i>
									                                           	</a>
									                                        </div>
									                                    ';

							                                    	}else{

							                                    		if($d_rcancelCount[0] != 0){

							                                    			echo '
							                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
										                                            <a href="#" class="text-danger" 
										                                            	id="cancel*#*#*'.$ta_id.'*#*#*'.strtoupper($ta_serial).'">
										                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
										                                            	REQUEST FOR CANCELLATION
										                                            </a>
										                                        </div>
							                                    			';

							                                    		}else{

								                                    		echo '
									                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.'" class="text-center">
										                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Change Date">
										                                            <a href="#" class="text-info" 
										                                            	id="Rchange*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-exchange-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
										                                            <a href="#" class="text-danger" 
										                                            	id="Rcancel*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-delete-bin-2-line me-1"></i>
										                                           	</a>
										                                        </div>
										                                    ';
										                                }
							                                    	}

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                            ';

					                        }else if($hr_postingBy != 0){

					                            echo '
					                            	<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle header-profile-user" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($hr_remark === "approvedwithpay" || $hr_remark === "outright"){
											                        
											                        if($idPeriodStart > $latestDate){

											                        	echo '
													                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.'" class="text-center">
									                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
									                                            </a>
									                                        </div>
									                                        <div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
									                                            <a href="#" class="text-info" 
									                                            	id="Print*#*#*'.
									                                            	$ta_id.'*#*#*'.
									                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
									                                            	$ta_mtkaID.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i>
									                                            </a>
									                                        </div>
									                                    ';


							                                    	}else{

							                                    		if($d_rcancelCount[0] != 0){

							                                    			echo '
							                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
										                                            <a href="#" class="text-danger" 
										                                            	id="cancel*#*#*'.$ta_id.'*#*#*'.strtoupper($ta_serial).'">
										                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
										                                            	REQUEST FOR CANCELLATION
										                                            </a>
										                                        </div>
							                                    			';

							                                    		}else{

								                                    		echo '
														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.'" class="text-center">
										                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Change Date">
										                                            <a href="#" class="text-info" 
										                                            	id="Rchange*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-exchange-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
										                                            <a href="#" class="text-danger" 
										                                            	id="Rcancel*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-delete-bin-2-line me-1"></i>
										                                           	</a>
										                                        </div>
										                                    ';
										                                }
							                                    	} 

								                                }else if($hr_remark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'
								                                            </a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                           	</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	if($idPeriodStart > $latestDate){

							                                    		echo '
								                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
									                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
									                                            </a>
									                                        </div>
									                                        <div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
									                                            <a href="#" class="text-info" 
									                                            	id="Print*#*#*'.
									                                            	$ta_id.'*#*#*'.
									                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
									                                            	$ta_mtkaID.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i>
									                                            </a>
									                                        </div>
									                                    ';

							                                    	}else{

							                                    		if($d_rcancelCount[0] != 0){

							                                    			echo '
							                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
										                                            <a href="#" class="text-danger" 
										                                            	id="cancel*#*#*'.$ta_id.'*#*#*'.strtoupper($ta_serial).'">
										                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
										                                            	REQUEST FOR CANCELLATION
										                                            </a>
										                                        </div>
							                                    			';

							                                    		}else{

								                                    		echo '
									                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
										                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Change Date">
										                                            <a href="#" class="text-info" 
										                                            	id="Rchange*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-exchange-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
										                                            <a href="#" class="text-danger" 
										                                            	id="Rcancel*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-delete-bin-2-line me-1"></i>
										                                           	</a>
										                                        </div>
										                                    ';
										                                }
							                                    	} 

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>
					                            ';

			                                }else if($ta_approvedBy != 0){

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

							                                    if($ta_approvedRemark === "disapproved"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($ta_approvedRemark).'</a>
								                                        </div>
								                                    ';

								                                }else if($ta_approvedRemark === "cancelled"){
											                        
												                    echo '
												                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'
								                                            </a>
								                                        </div>
								                                        <div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
								                                            	$ta_mtkaID.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                           	</a>
								                                        </div>
								                                    ';

							                                    }else{

							                                    	if($idPeriodStart > $latestDate){

							                                    		echo '
								                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
									                                            <a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($ta_approvedRemark).'
									                                            </a>
									                                        </div>
									                                        <div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($d_activities['mtka_particular']).'">
									                                            <a href="#" class="text-info" 
									                                            	id="Print*#*#*'.
									                                            	$ta_id.'*#*#*'.
									                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
									                                            	$ta_mtkaID.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i>
									                                            </a>
									                                        </div>
									                                    ';

							                                    	}else{

							                                    		if($d_rcancelCount[0] != 0){

							                                    			echo '
							                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
										                                            <a href="#" class="text-danger" 
										                                            	id="cancel*#*#*'.$ta_id.'*#*#*'.strtoupper($ta_serial).'">
										                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
										                                            	REQUEST FOR CANCELLATION
										                                            </a>
										                                        </div>
							                                    			';

							                                    		}else{

								                                    		echo '
									                                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
										                                            <a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($ta_approvedRemark).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Change Date">
										                                            <a href="#" class="text-info" 
										                                            	id="Rchange*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-exchange-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
										                                            <a href="#" class="text-danger" 
										                                            	id="Rcancel*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($d_activities['mtka_particular']).'*#*#*'.
										                                            	$ta_mtkaID.'">
										                                            	<i class="ri-delete-bin-2-line me-1"></i>
										                                           	</a>
										                                        </div>
										                                    ';
									                                    }
							                                    	}

							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>
					                            ';

			                                }

		                                }else{

			                            	echo '
			                            		<div class="flex-shrink-0">
				                                    <div class="hstack gap-3">
				                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
				                                            <a href="#" class="text-warning" 
				                                            	id="cancel*#*#*'.$ta_id.'*#*#*'.strtoupper($ta_serial).'">
				                                            	<i class="ri-pencil-line align-bottom me-1"></i> 
				                                            	FOR SELF-CANCELLATION
				                                            </a>
				                                        </div>
				                                    </div>
				                                </div>
				                            ';

		                                }

		                            }
		                            	
		                                
	                            echo '</div>

	                        </div>
	                    </li>

					';

				}
				
			}else{


				echo '
					<li class="list-group-item border-bottom border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body">
				                    <div class="text-center py-5">
				                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
				                        <h5 class="mt-2">" Hooray! No Activity Found "</h5>
				                        <p class="text-muted mb-0">We did not find any Employee Activities.</p>
				                    </div>
					            </div>
					        </div>
					    </div>
	                </li>

				';

			}


		}

	}


	if($master_key === 'get_hiredYear'){

		$EmpID 		= $_POST["EmpID"];
		$me_appID 	= $_POST["me_appID"];

		$q_empStatusStart 	= "SELECT * FROM employmentstatus WHERE emps_appID='$me_appID' and emps_mesID='1' 
							order by emps_periodDate desc limit 0,1";
		$r_empStatusStart 	= mysqli_query($conhris,$q_empStatusStart) or die(mysql_error());
		$d_empStatusStart 	= mysqli_num_rows($r_empStatusStart);
		if($d_empStatusStart > 0 ){
			while($d_empStatusStart = mysqli_fetch_assoc($r_empStatusStart)) {

				$emps_periodStart 	= date('Y', strtotime($d_empStatusStart['emps_periodDate']));

			}
		}

		$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$me_appID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$me_empsID 	= $d_employee['me_empsID'];

				$q_empStatus 	= "SELECT * FROM employmentstatus WHERE emps_id='$me_empsID'";
				$r_empStatus 	= mysqli_query($conhris,$q_empStatus) or die(mysql_error());
				$d_empStatus 	= mysqli_num_rows($r_empStatus);
				if($d_empStatus > 0 ){
					while($d_empStatus = mysqli_fetch_assoc($r_empStatus)) {

						$emps_mesID 		= $d_empStatus['emps_mesID'];
						if($emps_mesID == 1){
							// $emps_periodEnd 	= date('Y');
							$todaysDate 	= date('Y-m-d');
							$lastyerenddate = date('Y-m-d', strtotime(date('Y').'-12-25'));
							if($todaysDate >= $lastyerenddate){
								$emps_periodEnd = date('Y', strtotime("+1 months", strtotime($lastyerenddate)));
							}else{
								$emps_periodEnd = date('Y');
							}
							
						}else{
							$emps_periodEnd 	= date('Y', strtotime($d_empStatus['emps_periodDate']));
						}
						
					}
				}else{

					$emps_mesID 		= 0;
					$emps_periodEnd 	= date('Y');

				}

			}
		}

		for($spanyears=$emps_periodEnd; $spanyears>=$emps_periodStart; $spanyears--){

			echo '<option id="'.$spanyears.'">'.$spanyears.'</option>';

		}

	}

	if($master_key === 'idActivitiesDropDown'){

		$me_gender 		= $_POST['me_gender'];
		$getCivilStatus = $_POST['getCivilStatus'];
		$idRemaining	= $_POST['idRemainingActivities'];
		$idBirthday		= $_POST['idRemainingBirthday'];
		$idAnniversary	= $_POST['idRemainingAnniversary'];
	
		// echo '<option id="all*+*+*0*+*+*all">Select Activities</option>';
		// if($me_gender === "Female"){

		// 	$mtka_privileges = "hriswomen";

		// }else if($me_gender === "Male" && $getCivilStatus === "Married"){

		// 	$mtka_privileges = "hrismenmarried";

		// }else{

		// 	$mtka_privileges = "hrisall";

		// }

		if($me_gender === "Female"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hriswomen') and 
									mtka_status='active' and mtka_id NOT IN (10,20,21,22)";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {

					$mtka_id 		= $d_timekeepingActivities['mtka_id'];
					$mtka_code 		= $d_timekeepingActivities['mtka_code'];
					$mtka_type 		= $d_timekeepingActivities['mtka_type'];
					$mtka_particular = $d_timekeepingActivities['mtka_particular'];

					if($d_timekeepingActivities['mtka_privileges'] === "hrisall"){

						if($idRemaining === "0.0" && $mtka_code === "sick" || 
							$idRemaining === "0.0" && $mtka_code === "vacation"){

						}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
							$idAnniversary === "1.0" && $mtka_code === "anniversary"){

						}else{
							echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';
						}
							
					}else if($d_timekeepingActivities['mtka_privileges'] === "hriswomen"){

						echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';

					}

				}
			}

		}else if($me_gender === "Male" && $getCivilStatus === "Married"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hrismenmarried') 
									and mtka_status='active' and mtka_id NOT IN (10,20,21,22)";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					
					$mtka_id 		= $d_timekeepingActivities['mtka_id'];
					$mtka_code 		= $d_timekeepingActivities['mtka_code'];
					$mtka_type 		= $d_timekeepingActivities['mtka_type'];
					$mtka_particular = $d_timekeepingActivities['mtka_particular'];

					if($d_timekeepingActivities['mtka_privileges'] === "hrisall"){

						if($idRemaining === "0.0" && $mtka_code === "sick" || 
							$idRemaining === "0.0" && $mtka_code === "vacation"){

						}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
							$idAnniversary === "1.0" && $mtka_code === "anniversary"){

						}else{
							echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';
						}
							
					}else if($d_timekeepingActivities['mtka_privileges'] === "hrismenmarried"){

						echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';

					}
				}
			}

		}else if($me_gender === "Male" || $me_gender === "LGBT"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall') and 
									mtka_status='active' and mtka_id NOT IN (10,20,21,22)";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					
					$mtka_id 		= $d_timekeepingActivities['mtka_id'];
					$mtka_code 		= $d_timekeepingActivities['mtka_code'];
					$mtka_type 		= $d_timekeepingActivities['mtka_type'];
					$mtka_particular = $d_timekeepingActivities['mtka_particular'];

					if($d_timekeepingActivities['mtka_privileges'] === "hrisall"){

						if($idRemaining === "0.0" && $mtka_code === "sick" || 
							$idRemaining === "0.0" && $mtka_code === "vacation"){

						}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
							$idAnniversary === "1.0" && $mtka_code === "anniversary"){

						}else{
							echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';
						}

					}

				}
			}

		}
		
		// $q_activities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_status='active' 
		// 				order by mtka_particular asc";
		// $r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		// $d_activities 	= mysqli_num_rows($r_activities);
		// if($d_activities > 0 ){
		// 	while($d_activities = mysqli_fetch_assoc($r_activities)) {

		// 		$mtka_id 		= $d_activities['mtka_id'];
		// 		$mtka_code 		= $d_activities['mtka_code'];
		// 		$mtka_type 		= $d_activities['mtka_type'];
		// 		$mtka_particular = $d_activities['mtka_particular'];

		// 		if($d_activities['mtka_privileges'] === "hrisall"){

		// 			if($idRemaining === "0.0" && $mtka_code === "sick" || 
		// 				$idRemaining === "0.0" && $mtka_code === "vacation"){

		// 			}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
		// 				$idAnniversary === "1.0" && $mtka_code === "anniversary"){

		// 			}else{
		// 				echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">
		// 					'.$mtka_particular.'</option>';
		// 			}
						
		// 		}else if($d_activities['mtka_privileges'] === $mtka_privileges){

		// 			echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">
		// 					'.$mtka_particular.'</option>';

		// 		}

		// 	}
		// }

		// if($hris_category === "employee" 
		// 	|| $hris_category === "hrtimekeeping" 
		// 		|| $hris_category === "hrstaff"){

			

		// // }else if($hris_category === "superadministrator"){

		// // 	$q_activities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_status='active' 
		// // 					order by mtka_particular asc";
		// // 	$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		// // 	$d_activities 	= mysqli_num_rows($r_activities);
		// // 	if($d_activities > 0 ){
		// // 		while($d_activities = mysqli_fetch_assoc($r_activities)) {

		// // 			$mtka_id 		= $d_activities['mtka_id'];
		// // 			$mtka_code 		= $d_activities['mtka_code'];
		// // 			$mtka_particular = $d_activities['mtka_particular'];
		// // 			$mtka_type 	= $d_activities['mtka_type'];
					
		// // 			if($idRemaining === "0.0" && $mtka_code === "sick" || 
		// // 				$idRemaining === "0.0" && $mtka_code === "vacation"){

		// // 			}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
		// // 				$idAnniversary === "1.0" && $mtka_code === "anniversary"){

		// // 			}else{
		// // 				echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">
		// // 					'.$mtka_particular.'</option>';
		// // 			}

		// // 		}
		// // 	}


		// }


	}

	if($master_key === 'ta_periodStart'){

		$ta_periodStart = date('Y-m-d', strtotime($_POST['ta_periodStart']));
		echo $ta_periodStart;

	}

	if($master_key === 'idConfirmationEvent'){

		$ta_id 			= $_POST['ta_id'];
		$idEmpID 		= $_POST['idEmpID'];
		$ta_periodStart = date('Y-m-d', strtotime($_POST['ta_periodStart']));
		$ta_periodEnd 	= date('Y-m-d', strtotime($_POST['ta_periodEnd']));
		$ta_periodDays 	= $_POST['ta_periodDays'];
		$ta_particular 	= htmlspecialchars($_POST['ta_particular'], ENT_QUOTES);
		$ta_address 	= htmlspecialchars($_POST['ta_address'], ENT_QUOTES);
		$ta_mtkaCode 	= $_POST['ta_mtkaCode'];
		$ta_mtkaID 		= $_POST['ta_mtkaID'];
		$ta_remark 		= $_POST['ta_remark'];

		$epos_headmposID 	= $_POST['epos_headmposID'];
		$epos_deputymposID 	= $_POST['epos_deputymposID'];
		$branch_id 			= $_POST['branch_id'];
		$company_id 		= $_POST['company_id'];

		// $ta_approvedBy 	= $_POST['ta_approvedBy'];
		// $ta_mtkrID 		= $_POST['ta_mtkrID'];
		// $hr_remark 		= $_POST['hr_remark'];
		// $hr_particular 	= htmlspecialchars($_POST['hr_particular'], ENT_QUOTES);
		$ta_serial 		= 'ta'.substr(uniqid(), 5, 8);

		if($ta_id == 0){

			$q_tactivitiesCount = "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_empID='$idEmpID' 
								and ta_mtkaID='$ta_mtkaID' and ta_periodStart='$ta_periodStart' and 
								ta_periodEnd='$ta_periodEnd' and ta_remark<>'cancelled'"; 
			$r_tactivitiesCount = mysqli_query($conhris,$q_tactivitiesCount) or die(mysql_error());
			$d_tactivitiesCount = mysqli_fetch_row($r_tactivitiesCount);

			if($d_tactivitiesCount[0] == 0){

				$q_tactivities 	= "INSERT INTO timekeepingactivities VALUES(null,'$ta_serial',
								'$idEmpID','$ta_periodStart','$ta_periodEnd','$ta_periodDays',
								'$ta_particular','$ta_address','0','$ta_mtkaID',
								'$ta_mtkaCode','$ta_remark','$idEmpID','$datenow','pending','','0',
								'0000-00-00 00:00:00','','pending','0','0000-00-00 00:00:00')";
				$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
				$ntka_taID 		= mysqli_insert_id($conhris);

				if($epos_headmposID != 0){
					$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
					$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial',
									'$ntka_taID','$epos_headmposID','$company_id','$branch_id','0','0000-00-00 00:00:00',
									'0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
					$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				}

				if($epos_deputymposID != 0){
					$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
					$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial',
									'$ntka_taID','$epos_deputymposID','$company_id','$branch_id','0','0000-00-00 00:00:00',
									'0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
					$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				}
				
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_tactivities  = "UPDATE timekeepingactivities SET ta_periodStart='$ta_periodStart', ta_mtkaID='$ta_mtkaID', 
							ta_mtkaCode='$ta_mtkaCode', ta_periodEnd='$ta_periodEnd', ta_periodDays='$ta_periodDays', 
							ta_remark='$ta_remark', ta_particular='$ta_particular', ta_address='$ta_address' WHERE ta_id='$ta_id'";
			$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
			// hr_postingBy='$hris_EmpID', hr_postingAt='$datenow' 
			echo "altered";

		}
	}


	if($master_key === 'idCancelConfirmationEvent'){

		$idCancelActivityID = $_POST["idCancelActivityID"];
		$q_acount 	= "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_id='$idCancelActivityID' 
					and ta_approvedRemark='pending'"; 
		$r_acount 	= mysqli_query($conhris,$q_acount) or die(mysql_error());
		$d_acount 	= mysqli_fetch_row($r_acount);
		if($d_acount[0] == 1){

			$q_activities  	= "UPDATE timekeepingactivities SET ta_remark='cancelled' 
							WHERE ta_id='$idCancelActivityID'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

			$q_notificationnta  = "UPDATE notification_timekeepingactivities SET ntka_confirmAt='$datenowtime', 
								ntka_confirmBy='$hris_EmpID' WHERE ntka_taID='$idCancelActivityID'";
			$r_notificationnta 	= mysqli_query($conhris,$q_notificationnta) or die(mysql_error());

			echo "1";

		}else{

			echo "2";

		}

	}


	if($master_key === 'timesheetactivitiesEdit'){

		$ta_id 			= $_POST["ta_id"];
		$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$ta_id'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				$ta_periodStart = date("d M, Y", strtotime($d_activities['ta_periodStart']));
				$ta_periodEnd 	= date("d M, Y", strtotime($d_activities['ta_periodEnd']));

				$ta_periodDays 	= $d_activities['ta_periodDays'];

				$ta_particular 	= htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES);
				$ta_address 	= htmlspecialchars_decode($d_activities['ta_address'], ENT_QUOTES);
				$ta_mtkaCode 	= $d_activities['ta_mtkaCode'];
				$ta_remark 		= $d_activities['ta_remark'];

				$ta_mtkaID 		= $d_activities['ta_mtkaID'];
				// $q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id='$ta_mtkaID'";
				// $r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
				// $d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
				// if($d_timekeepingActivities > 0 ){
				// 	while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
				// 		$mtka_particular = strtoupper($d_timekeepingActivities['mtka_particular']);
				// 	}
				// }else{
				// 	$mtka_particular = "ERROR";
				// }

				$ta_mtkrID 		= $d_activities['ta_mtkrID'];
				$q_timekeepingRemark = "SELECT * FROM masterfile_timekeepingremarks WHERE mtkr_id='$ta_mtkrID'";
				$r_timekeepingRemark = mysqli_query($conhris,$q_timekeepingRemark) or die(mysql_error());
				$d_timekeepingRemark = mysqli_num_rows($r_timekeepingRemark);
				if($d_timekeepingRemark > 0 ){
					while($d_timekeepingRemark = mysqli_fetch_assoc($r_timekeepingRemark)) {
						$mtkr_particular = strtoupper($d_timekeepingRemark['mtkr_particular']);
					}
				}else{
					$mtkr_particular = "PERSONAL MATTERS";
				}

				$hr_particular 	= htmlspecialchars_decode($d_activities['hr_particular'], ENT_QUOTES);
				$hr_remark 		= $d_activities['hr_remark'];
				$ta_approvedBy 	= $d_activities['ta_approvedBy'];
				if($ta_approvedBy == 0){

					$ApprovalEmpID 		= 0;
					$ApprovalEmpName 	= "";

				}else{

					$ApprovalEmpID 	= $ta_approvedBy;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$ta_approvedBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$ApprovalEmpName 	= strtoupper($d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName']);
						}
					}else{

						$ApprovalEmpID 		= 0;
						$ApprovalEmpName 	= "";

					}

				}

				echo $ta_particular.'*+*+*'.
					$ta_periodStart.'*+*+*'.
					$ta_periodEnd.'*+*+*'.
					$ta_periodDays.'*+*+*'.
					$ta_address.'*+*+*'.
					$ApprovalEmpID.'*+*+*'.
					$ApprovalEmpName.'*+*+*'.
					$mtkr_particular.'*+*+*'.
					$hr_remark.'*+*+*'.
					$hr_particular.'*+*+*'.
					$ta_mtkaCode.'*+*+*'.
					$ta_mtkaID.'*+*+*'.
					$ta_remark;
					// $mtka_particular;


			}
		}


	}

	// Undertime and Overtime Information here

	if($master_key === 'tuo_category'){

		// echo '<option id="all*+*+*0*+*+*all">Select Activities</option>';
		$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id IN (21,22) and mtka_status='active'";
		$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
		$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
		if($d_timekeepingActivities > 0 ){
			while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {

				$mtka_id 		= $d_timekeepingActivities['mtka_id'];
				$mtka_code 		= $d_timekeepingActivities['mtka_code'];
				$mtka_type 		= $d_timekeepingActivities['mtka_type'];
				$mtka_particular = $d_timekeepingActivities['mtka_particular'];

				echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';

			}
		}

	}

	if($master_key === 'periodTiemConsume'){

		date_default_timezone_set("Asia/Manila");
		
		$tuo_breakDeduction 	= $_POST["tuo_breakDeduction"];
		$tuo_periodStartDate 	= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodStartDate"])));
		$tuo_periodStartTime 	= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodStartTime"])));
		$tuo_periodEndDate 		= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodEndDate"])));
		$tuo_periodEndTime 		= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodEndTime"])));

		$datetime_1 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
		$datetime_2 = date('Y-m-d H:i:s', strtotime($tuo_periodEndDate.' '.$tuo_periodEndTime));
		 
		$start_datetime 	= new DateTime($datetime_1); 
		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
		$FinalTotalConsume 	= $tempTotalConsume - $tuo_breakDeduction;

		// if($datetime_1 > $datetime_2){
		// 	echo 0;
		// }else{
			echo number_format($FinalTotalConsume,2);
		// }

		

	}


	if($master_key === 'idConfirmationUTOEvent'){

		$tou_id 				= $_POST['tou_id'];
		$idEmpID 				= $_POST['idEmpID'];
		$tuo_particular 		= htmlspecialchars($_POST['tuo_particular'], ENT_QUOTES);
		$tuo_categoryEventName 	= $_POST['tuo_categoryEventName'];
		$tuo_categoryID 		= $_POST['tuo_categoryID'];
		$tuo_categoryCode 		= $_POST['tuo_categoryCode'];
		$tuo_postedRemark 		= $_POST['tuo_postedRemark'];
		$tuo_periodStartDate 	= date('Y-m-d', strtotime($_POST['tuo_periodStartDate']));
		$tuo_periodEndDate 		= date('Y-m-d', strtotime($_POST['tuo_periodEndDate']));
		$tuo_periodStartTime 	= date('H:i:s', strtotime($_POST['tuo_periodStartTime']));
		$tuo_periodEndTime 		= date('H:i:s', strtotime($_POST['tuo_periodEndTime']));
		$tuo_consume 			= number_format($_POST['tuo_consume'],2);
		$tuo_breakDeduction 	= $_POST['tuo_breakDeduction'];
		$tuo_approvedBy 		= $_POST['tuo_approvedBy'];
		$tuo_postedNotation 	= htmlspecialchars($_POST['tuo_postedNotation'], ENT_QUOTES);
		$tou_serial 			= 'tou'.substr(uniqid(), 5, 8);
		// echo $tou_id.' • '.$idEmpID.' • '.$tuo_particular.' • '.$tuo_categoryEventName.' • '.$tuo_categoryID.' • '.$tuo_categoryCode.' • '.$tuo_postedRemark.' • '.$tuo_periodStartDate.' • '.$tuo_periodEndDate.' • '.$tuo_periodStartTime.' • '.$tuo_periodEndTime.' • '.$tuo_consume.' • '.$tuo_breakDeduction.' • '.$tuo_approvedBy.' • '.$tuo_postedNotation.' • '.$tou_serial.' • '.$datenow.' • '.$hris_EmpID;

		$datetime_1 		= date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
		$datetime_2 		= date('Y-m-d H:i:s', strtotime($tuo_periodEndDate.' '.$tuo_periodEndTime));
		$start_datetime 	= new DateTime($datetime_1); 
		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
		$FinalTotalConsume 	= $tempTotalConsume - $tuo_breakDeduction;
		$tuo_consume 		= number_format($FinalTotalConsume,2);

		if($tou_id == 0){

			$q_tactivitiesCount = "SELECT COUNT(*) FROM timekeepingoverundertime WHERE tou_empID='$idEmpID' 
								and tuo_periodStartDate='$tuo_periodStartDate' and tuo_periodEndDate='$tuo_periodEndDate' and 
								tuo_periodStartTime='$tuo_periodStartTime' and tuo_periodEndTime='$tuo_periodEndTime'"; 
			$r_tactivitiesCount = mysqli_query($conhris,$q_tactivitiesCount) or die(mysql_error());
			$d_tactivitiesCount = mysqli_fetch_row($r_tactivitiesCount);

			if($d_tactivitiesCount[0] == 0){

				$q_tactivities 	= "INSERT INTO timekeepingoverundertime VALUES(null,'$tou_serial','$idEmpID','$tuo_particular',
								'$tuo_periodStartDate','$tuo_periodEndDate','$tuo_periodStartTime','$tuo_periodEndTime','$tuo_consume',
								'$tuo_breakDeduction','$tuo_postedRemark','$tuo_categoryCode','$idEmpID','$datenow','$tuo_postedRemark',
								'$tuo_approvedBy','$datenow','$tuo_postedNotation','$tuo_postedRemark','$hris_EmpID','$datenow')";
				$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_tactivities  = "UPDATE timekeepingoverundertime SET tuo_particular='$tuo_particular', tuo_periodStartDate='$tuo_periodStartDate', 
							tuo_periodEndDate='$tuo_periodEndDate', tuo_periodStartTime='$tuo_periodStartTime', tuo_periodEndTime='$tuo_periodEndTime', 
							tuo_category='$tuo_categoryCode', tuo_consume='$tuo_consume', tuo_breakDeduction='$tuo_breakDeduction', 
							tuo_approvedBy='$tuo_approvedBy', tuo_postedNotation='$tuo_postedNotation', 
							tuo_postedRemark='$tuo_postedRemark'  WHERE tou_id='$tou_id'";
			$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
			// hr_postingBy='$hris_EmpID', hr_postingAt='$datenow' 
			echo "altered";

		}
	}

	if($master_key === 'timesheetactivitiesUOTEdit'){

		$tou_id 		= $_POST["tou_id"];
		$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$tou_id'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				$tuo_particular 		= htmlspecialchars_decode($d_activities['tuo_particular'], ENT_QUOTES);
				$tuo_periodStartDate 	= date("d M, Y", strtotime($d_activities['tuo_periodStartDate']));
				$tuo_periodEndDate 		= date("d M, Y", strtotime($d_activities['tuo_periodEndDate']));
				$tuo_periodStartTime 	= date("H:i", strtotime($d_activities['tuo_periodStartTime']));
				$tuo_periodEndTime 		= date("H:i", strtotime($d_activities['tuo_periodEndTime']));

				$tuo_consume 			= $d_activities['tuo_consume'];
				$tuo_breakDeduction 	= $d_activities['tuo_breakDeduction'];
				$tuo_category 			= $d_activities['tuo_category'];

				$tuo_postedNotation 	= htmlspecialchars_decode($d_activities['tuo_postedNotation'], ENT_QUOTES);
				$tuo_postedRemark 		= $d_activities['tuo_postedRemark'];

				$tuo_approvedBy 		= $d_activities['tuo_approvedBy'];
				if($tuo_approvedBy == 0){

					$ApprovalEmpID 		= 0;
					$ApprovalEmpName 	= "";

				}else{

					$ApprovalEmpID 	= $tuo_approvedBy;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$tuo_approvedBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$ApprovalEmpName 	= strtoupper($d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName']);
						}
					}else{

						$ApprovalEmpID 		= 0;
						$ApprovalEmpName 	= "";

					}

				}

				echo $tuo_particular.'*+*+*'.
					$tuo_periodStartDate.'*+*+*'.
					$tuo_periodEndDate.'*+*+*'.
					$tuo_periodStartTime.'*+*+*'.
					$tuo_periodEndTime.'*+*+*'.
					$tuo_consume.'*+*+*'.
					$tuo_breakDeduction.'*+*+*'.
					$tuo_category.'*+*+*'.
					$tuo_postedNotation.'*+*+*'.
					$tuo_postedRemark.'*+*+*'.
					$ApprovalEmpID.'*+*+*'.
					$ApprovalEmpName.'*+*+*'.
					ucwords($tuo_category);



			}
		}


	}



	// Tracking Slip Information here

	if($master_key === 'idConfirmationTrackingEvent'){

		$tktr_id 			= $_POST['tktr_id'];
		$idEmpID 			= $_POST['idEmpID'];
		$tktr_periodDate 	= date('Y-m-d', strtotime($_POST['tktr_periodDate']));
		$tktr_mtkthID 		= $_POST['tktr_mtkthID'];
		$tktr_particular 	= htmlspecialchars($_POST['tktr_particular'], ENT_QUOTES);
		$tktr_approvedBy 	= $_POST['tktr_approvedBy'];
		$tktr_hrRemarks 	= $_POST['tktr_hrRemarks'];
		$tktr_hrNotation 	= htmlspecialchars($_POST['tktr_hrNotation'], ENT_QUOTES);
		$tktr_serial 		= 'tktr'.substr(uniqid(), 5, 8);
		// echo $tou_id.' • '.$idEmpID.' • '.$tuo_particular.' • '.$tuo_categoryEventName.' • '.$tuo_categoryID.' • '.$tuo_categoryCode.' • '.$tuo_postedRemark.' • '.$tuo_periodStartDate.' • '.$tuo_periodEndDate.' • '.$tuo_periodStartTime.' • '.$tuo_periodEndTime.' • '.$tuo_consume.' • '.$tuo_breakDeduction.' • '.$tuo_approvedBy.' • '.$tuo_postedNotation.' • '.$tou_serial.' • '.$datenow.' • '.$hris_EmpID;

		if($tktr_id == 0){

			$q_tactivitiesCount = "SELECT COUNT(*) FROM timekeepingtracking WHERE tktr_empID='$idEmpID' 
								and tktr_periodDate='$tktr_periodDate'"; 
			$r_tactivitiesCount = mysqli_query($conhris,$q_tactivitiesCount) or die(mysql_error());
			$d_tactivitiesCount = mysqli_fetch_row($r_tactivitiesCount);

			if($d_tactivitiesCount[0] == 0){

				$q_tactivities 	= "INSERT INTO timekeepingtracking VALUES(null,'$tktr_serial','$idEmpID','$tktr_periodDate',
								'$tktr_mtkthID','$tktr_particular','$tktr_hrRemarks','$idEmpID','$datenow','','$tktr_hrRemarks','$tktr_approvedBy',
								'$datenow','$tktr_hrNotation','$tktr_hrRemarks','$hris_EmpID','$datenow','$hris_EmpID','$datenow')";
				$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_tactivities  = "UPDATE timekeepingtracking SET tktr_periodDate='$tktr_periodDate', tktr_mtkthID='$tktr_mtkthID', 
							tktr_particular='$tktr_particular', tktr_hrNotation='$tktr_hrNotation', tktr_hrRemarks='$tktr_hrRemarks', 
							tktr_approvedBy='$tktr_approvedBy', tktr_hrmodifiedBy='$hris_EmpID', tktr_hrmodifiedAt='$datenow' 
							WHERE tktr_id='$tktr_id'";
			$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
			// hr_postingBy='$hris_EmpID', hr_postingAt='$datenow' 
			echo "altered";

		}
	}

	if($master_key === 'timesheetactivitiesTrackingSlipEdit'){

		$tktr_id 		= $_POST["tktr_id"];
		$q_activities 	= "SELECT * FROM timekeepingtracking WHERE tktr_id='$tktr_id'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				$tktr_particular 	= htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES);
				$tktr_periodDate 	= date("d M, Y", strtotime($d_activities['tktr_periodDate']));
				$tktr_hrRemarks 	= $d_activities['tktr_hrRemarks'];
				$tktr_hrNotation 	= htmlspecialchars_decode($d_activities['tktr_hrNotation'], ENT_QUOTES);
				$tktr_approvedBy 	= $d_activities['tktr_approvedBy'];
				if($tktr_approvedBy == 0){

					$ApprovalEmpID 		= 0;
					$ApprovalEmpName 	= "";

				}else{

					$ApprovalEmpID 	= $tktr_approvedBy;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$tktr_approvedBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$ApprovalEmpName 	= strtoupper($d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName']);
						}
					}else{

						$ApprovalEmpID 		= 0;
						$ApprovalEmpName 	= "";

					}

				}

				echo $tktr_particular.'*+*+*'.
					$tktr_hrRemarks.'*+*+*'.
					$tktr_hrNotation.'*+*+*'.
					$ApprovalEmpID.'*+*+*'.
					$ApprovalEmpName.'*+*+*'.
					$tktr_periodDate;



			}
		}


	}

	// request for cancellation --------------->

	if($master_key === 'idActivitiesRequestCancel'){

		
		$ta_id 			= $_POST["ta_id"];
		$q_activities 	= "SELECT * FROM timekeepingactivities as ta, 
						masterfile_timekeepingactivities as mtka 
						WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$ta_id'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				$ta_empID 	= $d_activities['ta_empID'];
				$activityID = $d_activities['ta_id'];
				$ta_mtkrID 	= $d_activities['ta_mtkrID'];
				$hr_remark 	= $d_activities['hr_remark'];
				$mtka_type 	= $d_activities['mtka_type'];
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

                            <p class="text-muted mb-4">Particular : '.htmlspecialchars_decode($ta_particular, ENT_QUOTES).'</p>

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

			}
			

		}

	}


	if($master_key === 'idActivitiesRequestCancelConfirmationSave'){

		$ntkarca_taID 		= $_POST["idActivitiesID"];
		$idCanlceParticular = htmlspecialchars($_POST['idCanlceParticular'], ENT_QUOTES);
		$epos_headmposID 	= $_POST["epos_headmposID"];
		$epos_deputymposID 	= $_POST["epos_deputymposID"];
		$branch_id 			= $_POST["branch_id"];
		$company_id 		= $_POST["company_id"];

		if($epos_headmposID != 0){

			$ntkarca_serial = 'ntkarca'.substr(uniqid(), 5, 8);
			$q_notification = "INSERT INTO notification_timekeepingactivitiesrcancellation VALUES(null,'$ntkarca_serial',
							'$ntkarca_taID','$epos_headmposID','$company_id','$branch_id','$idCanlceParticular',
							'0','0000-00-00 00:00:00','0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

		}

		if($epos_deputymposID != 0){

			$ntkarca_serial = 'ntkarca'.substr(uniqid(), 5, 8);
			$q_notification = "INSERT INTO notification_timekeepingactivitiesrcancellation VALUES(null,'$ntkarca_serial',
							'$ntkarca_taID','$epos_deputymposID','$company_id','$branch_id','$idCanlceParticular',
							'0','0000-00-00 00:00:00','0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

		}

		// $q_activities  	= "UPDATE timekeepingactivities SET ta_approvedRemark='cancelled', 
		// 				ta_approvedParticular='$Cta_approvedParticular', ta_approvedBy='$hris_EmpID', 
		// 				ta_approvedAt='$datenowtime' WHERE ta_id='$idActivitiesID'";
		// $r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

		// $q_notificationnta  = "UPDATE notification_timekeepingactivities SET ntka_confirmAt='$datenowtime', 
		// 					ntka_confirmBy='$hris_EmpID' WHERE ntka_taID='$idActivitiesID'";
		// $r_notificationnta 	= mysqli_query($conhris,$q_notificationnta) or die(mysql_error());

		// $ntkae_serial 		= 'ntka'.substr(uniqid(), 5, 8);
		// $q_notificationntae = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
		// 					'$idActivitiesID','$idActEmpID','$Cta_approvedParticular','Cancelled','0','0000-00-00 00:00:00',
		// 					'$hris_EmpID','$datenowtime')";
		// $r_notificationntae = mysqli_query($conhris,$q_notificationntae) or die(mysql_error());

		echo "Successfully Transmitted Request";

	}


	include("conn_close.php");
	
 ?>