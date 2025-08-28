<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];

	$idtkaEmpID 		= $_SESSION['idtkaEmpID'];
	$idtkaYear 			= $_SESSION['idtkaYear'];
	$idtkaCategoryID 	= $_SESSION['idtkaCategoryID'];

	function ordinal($i) { // PHP 5.2 and later
		return($i.(($j=abs($i)%100)>10&&$j<14?'th':(($j%=10)>0&&$j<4?['st', 'nd', 'rd'][$j-1]:'th')));
	}

	if($master_key === 'getEmployeeInformation'){

		$employeeCount 		= 0;
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and me.EmpID='$idtkaEmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];

				$lastname 	= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$firstname 	= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$middlename = htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				if($middlename === ""){
					$employeeName = $firstname.' '.$lastname;
				}else{
					$employeeName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
				}
				$employeeName 	= str_replace("-", " - ", $employeeName);
			    $employeeName 	= ucwords(strtolower($employeeName));
				$employeeName 	= str_replace(" - ", "-", $employeeName);
				// $getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= $d_employee['mpos_particular'];
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$comp_name 		= $d_employee['comp_name'];
				$branch_name 	= $d_employee['branch_name'];
				$me_emprID 		= $d_employee['me_emprID'];
				$me_appID 		= $d_employee['me_appID'];
				$me_gender 		= $d_employee['me_gender'];
				$me_mcsID 		= $d_employee['me_mcsID'];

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
							// $getEmpStatus 	= "<span class='badge bg-success'>".
							// 				$d_MEmpStatus['mes_particular']."</span>";
							$getEmpStatus 	= $d_MEmpStatus['mes_particular'];
							$mes_particular = $d_MEmpStatus['mes_particular'];
							$getEmpStatusColor = "success";
						}else{
							// $getEmpStatus 	= "<span class='badge bg-danger'>".
							// 				$d_MEmpStatus['mes_particular']."</span>";
							$getEmpStatus 	= $d_MEmpStatus['mes_particular'];
							$mes_particular = $d_MEmpStatus['mes_particular'];
							$getEmpStatusColor = "danger";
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
						// $getempRate = "<span class='badge bg-success'>".$d_empRate['empr_period']."</span>";
						$getempRate = $d_empRate['empr_period'];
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


				$employeeCount = $employeeCount + 1;
				echo 'idEmployee*+*+*'.$EmpID.'*+*+*'.$employeeName.'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'*+*+*'.strtoupper($comp_name).'*+*+*'.$branch_name.'*+*+*'.$getempRate.'*+*+*'.$me_gender.'*+*+*'.$getCivilStatus.'*+*+*'.$getEmpStatusColor;
				

			}
			

		}else{
			$employeeCount = 0;
			echo $employeeCount;
		}

	}

	if($master_key === 'listofmasterfiletimekeepingactivity'){

		// echo $hris_EmpID;
		$YearSelect = $_SESSION["idtkaYear"];
		$ta_mtkaID 	= $_SESSION["idtkaCategoryID"];
		$EmpID 		= $_SESSION["idtkaEmpID"];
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

				$q_activities 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE 
								ta_mtkaCode IN ('vacation','sick','leavecredit','emergency') 
								and ta_approvedRemark='approved' and ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
				$d_activities 	= mysqli_fetch_row($r_activities);
				if(empty($d_activities[0])){
					$current_acitivies 	= 0;
				}else{
					$current_acitivies 	= $d_activities[0];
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


		if($ta_mtkaID == 0){

			$counter 		= 0;
			$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
							WHERE ta.ta_empID='$EmpID' and ta.ta_mtkaID=mtka.mtka_id and 
							(YEAR(ta.ta_periodStart)='$YearSelect' or YEAR(ta.ta_periodEnd)='$YearSelect') order by ta.ta_periodStart desc";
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
					$ta_particular 	= htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES);
					$ta_approvedRemark 	= ucwords(strtolower($d_activities['ta_approvedRemark']));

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


					if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){

	                	$idPeriodDate 	= date("F d, Y", strtotime($d_activities['ta_periodStart']));

	                }else{

	                	$idPeriodDate 	= date("F d, Y", strtotime($d_activities['ta_periodStart']))
	                					.' - '.date("F d, Y", strtotime($d_activities['ta_periodEnd']));
	                }

	                $mtka_particular 	= $d_activities['mtka_particular'];

					if($ta_approvedRemark === "Pending"){
						$bagdecolor 	= "secondary";
					}else if($ta_approvedRemark === "Approved"){
						$bagdecolor 	= "success";
					}else if($ta_approvedRemark === "Cancelled"){
						$bagdecolor 	= "danger";
					}else{
						$bagdecolor 	= "danger";
					}

					echo '

						<tr>
                            <th scope="row" class="text-center">'.round($d_activities['ta_periodDays'],1).'</th>
                            <td class="text-start">
                                <span class="fw-medium">'.$ta_particular.'</span>
                                <p class="text-muted mb-0">'.$idPeriodDate.'</p>
                            </td>
                            <td>'.$mtka_particular.'</td>
                            <td class="text-end"><span class="badge bg-'.$bagdecolor.'">'.$ta_approvedRemark.'</span></td>
                        </tr>

					';

				}

			}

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
					$tuo_particular 		= htmlspecialchars_decode($d_activities['tuo_particular'], ENT_QUOTES);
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

	                	$idPeriodDate 	= date("F d, Y", strtotime($d_activities['tuo_periodStartDate']))
	                					.' * '.$tuo_periodStartTime.' - '.$tuo_periodEndTime;

	                }else{

	                	$idPeriodDate 	= date("F d, Y", strtotime($d_activities['tuo_periodStartDate']))
	                					.' '.$tuo_periodStartTime.' - '.date("F d, Y", strtotime($d_activities['tuo_periodEndDate']))
	                					.' '.$tuo_periodEndTime;
	                }

					$tuo_consume 			= $d_activities['tuo_consume'];
					$tuo_breakDeduction 	= $d_activities['tuo_breakDeduction'];
					$tuo_remark 			= $d_activities['tuo_remark'];
					$tuo_category 			= $d_activities['tuo_category'];

					$tuo_approvedBy 	= $d_activities['tuo_approvedBy'];
					$tuo_approvedRemark = ucwords(strtolower($d_activities['tuo_approvedRemark']));
					$q_empAprID = "SELECT * FROM masterfile_employee WHERE me_appID='$tuo_approvedBy'";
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

					if($tuo_approvedRemark === "Pending"){
						$bagdecolor 	= "secondary";
					}else if($tuo_approvedRemark === "Approved"){
						$bagdecolor 	= "success";
					}else if($tuo_approvedRemark === "Cancelled"){
						$bagdecolor 	= "danger";
					}else{
						$bagdecolor 	= "danger";
					}

					echo '

						<tr>
                            <th scope="row" class="text-center"><i class="ri-timer-flash-line"></i></th>
                            <td class="text-start">
                                <span class="fw-medium">'.$tuo_particular.'</span>
                                <p class="text-muted mb-0">'.$idPeriodDate.'</p>
                            </td>
                            <td>'.ucwords(strtolower($tuo_category)).'</td>
                            <td class="text-end"><span class="badge bg-'.$bagdecolor.'">'.$tuo_approvedRemark.'</span></td>
                        </tr>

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
					$tktr_periodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tktr_periodDate'])));
					$tktr_mtkthID 		= $d_activities['tktr_mtkthID'];
					$tktr_particular 	= htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES);
					$tktr_remark 		= $d_activities['tktr_remark'];

					// $tuo_periodStartTime 	= $d_activities['tuo_periodStartTime'];
					// $tuo_periodEndTime 		= $d_activities['tuo_periodEndTime'];

					$q_mtktheader 	= "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID'";
					$r_mtktheader 	= mysqli_query($conhris,$q_mtktheader) or die(mysql_error());
					$d_mtktheader 	= mysqli_num_rows($r_mtktheader);
					if($d_mtktheader > 0 ){
						while($d_mtktheader = mysqli_fetch_assoc($r_mtktheader)) {
							if($d_mtktheader['mtkth_attlog'] == 0){
								$attlog = "";
							}else{
								$attlog = $d_mtktheader['mtkth_attlog'].' Attlog';
							}
							$mtkth_particular = $d_mtktheader['mtkth_particular'].' * '.$attlog;
						}
					}else{
						$mtkth_particular = "Unknown";
					}

					$tktr_approvedRemark 	= ucwords(strtolower($d_activities['tktr_approvedRemark']));
					$tktr_approvedBy 		= $d_activities['tktr_approvedBy'];
					$q_empAprID = "SELECT * FROM masterfile_employee WHERE me_appID='$tktr_approvedBy'";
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

					if($tktr_approvedRemark === "Pending"){
						$bagdecolor 	= "secondary";
					}else if($tktr_approvedRemark === "Approved"){
						$bagdecolor 	= "success";
					}else if($tktr_approvedRemark === "Cancelled"){
						$bagdecolor 	= "danger";
					}else{
						$bagdecolor 	= "danger";
					}

					echo '

						<tr>
                            <th scope="row" class="text-center"><i class="ri-article-line"></i></th>
                            <td class="text-start">
                                <span class="fw-medium">'.$tktr_particular.'</span>
                                <p class="text-muted mb-0">'.$tktr_periodDate.' * '.$mtkth_particular.'</p>
                            </td>
                            <td>Tracking</td>
                            <td class="text-end"><span class="badge bg-'.$bagdecolor.'">'.$tktr_approvedRemark.'</span></td>
                        </tr>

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

			$counter 		= 0;
			$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_empID='$EmpID' and YEAR(tuo_periodStartDate)='$YearSelect' 
							and tuo_category='$tuo_category' order by tuo_periodStartDate desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$counter 				= $counter + 1;
					$tou_id 				= $d_activities['tou_id'];
					$tou_empID 				= $d_activities['tou_empID'];
					$tou_serial 			= strtoupper($d_activities['tou_serial']);
					$tuo_particular 		= htmlspecialchars_decode($d_activities['tuo_particular'], ENT_QUOTES);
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

	                	$idPeriodDate 	= date("F d, Y", strtotime($d_activities['tuo_periodStartDate']))
	                					.' * '.$tuo_periodStartTime.' - '.$tuo_periodEndTime;

	                }else{

	                	$idPeriodDate 	= date("F d, Y", strtotime($d_activities['tuo_periodStartDate']))
	                					.' '.$tuo_periodStartTime.' - '.date("F d, Y", strtotime($d_activities['tuo_periodEndDate']))
	                					.' '.$tuo_periodEndTime;
	                }

					$tuo_consume 			= $d_activities['tuo_consume'];
					$tuo_breakDeduction 	= $d_activities['tuo_breakDeduction'];
					$tuo_remark 			= $d_activities['tuo_remark'];
					$tuo_category 			= $d_activities['tuo_category'];

					$tuo_approvedBy 	= $d_activities['tuo_approvedBy'];
					$tuo_approvedRemark = ucwords(strtolower($d_activities['tuo_approvedRemark']));
					$q_empAprID = "SELECT * FROM masterfile_employee WHERE me_appID='$tuo_approvedBy'";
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

					if($tuo_approvedRemark === "Pending"){
						$bagdecolor 	= "secondary";
					}else if($tuo_approvedRemark === "Approved"){
						$bagdecolor 	= "success";
					}else if($tuo_approvedRemark === "Cancelled"){
						$bagdecolor 	= "danger";
					}else{
						$bagdecolor 	= "danger";
					}

					echo '

						<tr>
                            <th scope="row" class="text-center"><i class="ri-timer-flash-line"></i></th>
                            <td class="text-start">
                                <span class="fw-medium">'.$tuo_particular.'</span>
                                <p class="text-muted mb-0">'.$idPeriodDate.'</p>
                            </td>
                            <td>'.ucwords(strtolower($tuo_category)).'</td>
                            <td class="text-end"><span class="badge bg-'.$bagdecolor.'">'.$tuo_approvedRemark.'</span></td>
                        </tr>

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
			


		}else if($ta_mtkaID == 20){

			// suspension here 


		}else if($ta_mtkaID == 10){

			// tracking slip code here
			$counter 		= 0;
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
					$tktr_periodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tktr_periodDate'])));
					$tktr_mtkthID 		= $d_activities['tktr_mtkthID'];
					$tktr_particular 	= htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES);
					$tktr_remark 		= $d_activities['tktr_remark'];

					// $tuo_periodStartTime 	= $d_activities['tuo_periodStartTime'];
					// $tuo_periodEndTime 		= $d_activities['tuo_periodEndTime'];

					$q_mtktheader 	= "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID'";
					$r_mtktheader 	= mysqli_query($conhris,$q_mtktheader) or die(mysql_error());
					$d_mtktheader 	= mysqli_num_rows($r_mtktheader);
					if($d_mtktheader > 0 ){
						while($d_mtktheader = mysqli_fetch_assoc($r_mtktheader)) {
							if($d_mtktheader['mtkth_attlog'] == 0){
								$attlog = "";
							}else{
								$attlog = $d_mtktheader['mtkth_attlog'].' Attlog';
							}
							$mtkth_particular = $d_mtktheader['mtkth_particular'].' * '.$attlog;
						}
					}else{
						$mtkth_particular = "Unknown";
					}

					$tktr_approvedRemark 	= ucwords(strtolower($d_activities['tktr_approvedRemark']));
					$tktr_approvedBy 		= $d_activities['tktr_approvedBy'];
					$q_empAprID = "SELECT * FROM masterfile_employee WHERE me_appID='$tktr_approvedBy'";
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

					if($tktr_approvedRemark === "Pending"){
						$bagdecolor 	= "secondary";
					}else if($tktr_approvedRemark === "Approved"){
						$bagdecolor 	= "success";
					}else if($tktr_approvedRemark === "Cancelled"){
						$bagdecolor 	= "danger";
					}else{
						$bagdecolor 	= "danger";
					}

					echo '

						<tr>
                            <th scope="row" class="text-center"><i class="ri-article-line"></i></th>
                            <td class="text-start">
                                <span class="fw-medium">'.$tktr_particular.'</span>
                                <p class="text-muted mb-0">'.$tktr_periodDate.' * '.$mtkth_particular.'</p>
                            </td>
                            <td>Tracking</td>
                            <td class="text-end"><span class="badge bg-'.$bagdecolor.'">'.$tktr_approvedRemark.'</span></td>
                        </tr>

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

		}else{



			$counter 		= 0;
			$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
							WHERE ta.ta_empID='$EmpID' and ta.ta_mtkaID=mtka.mtka_id and (YEAR(ta.ta_periodStart)='$YearSelect' 
							or YEAR(ta.ta_periodEnd)='$YearSelect') and ta_mtkaID='$ta_mtkaID' order by ta.ta_periodStart desc";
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
					$ta_particular 	= htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES);
					$ta_approvedRemark 	= ucwords(strtolower($d_activities['ta_approvedRemark']));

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


					if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){

	                	$idPeriodDate 	= date("F d, Y", strtotime($d_activities['ta_periodStart']));

	                }else{

	                	$idPeriodDate 	= date("F d, Y", strtotime($d_activities['ta_periodStart']))
	                					.' - '.date("F d, Y", strtotime($d_activities['ta_periodEnd']));
	                }

	                $mtka_particular 	= $d_activities['mtka_particular'];

					if($ta_approvedRemark === "Pending"){
						$bagdecolor 	= "secondary";
					}else if($ta_approvedRemark === "Approved"){
						$bagdecolor 	= "success";
					}else if($ta_approvedRemark === "Cancelled"){
						$bagdecolor 	= "danger";
					}else{
						$bagdecolor 	= "danger";
					}

					echo '

						<tr>
                            <th scope="row" class="text-center">'.round($d_activities['ta_periodDays'],1).'</th>
                            <td class="text-start">
                                <span class="fw-medium">'.$ta_particular.'</span>
                                <p class="text-muted mb-0">'.$idPeriodDate.'</p>
                            </td>
                            <td>'.$mtka_particular.'</td>
                            <td class="text-end"><span class="badge bg-'.$bagdecolor.'">'.$ta_approvedRemark.'</span></td>
                        </tr>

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
			


		}

	}
	


	include("conn_close.php");
	
 ?>