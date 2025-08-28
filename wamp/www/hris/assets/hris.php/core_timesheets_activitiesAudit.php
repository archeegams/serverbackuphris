<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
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

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["idSearchEmployee"];

		if($config_area === "mgc"){

			// $q_employee = "SELECT * FROM masterfile_employee as me, employmentstatus as emps 
			// 			WHERE me.me_empsID=emps.emps_id and (me.FName LIKE '%".$idSearchEmployee."%' 
			// 			or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
			// 			'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%') 
			// 			order by emps.emps_periodDate desc limit 0,15";

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";
		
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

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
						and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";

	 	
		}
		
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


				$employeeCount = $employeeCount + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'*+*+*'.strtoupper($comp_name).'*+*+*'.$branch_name.'*+*+*'.$getempRate.'*+*+*'.$me_gender.'*+*+*'.$getCivilStatus.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.ucwords(strtolower($getName)).'</p>
                                </a>';

                                if($mes_particular === "Active" || $mes_particular === "Transferred"){

                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';

                                }else{

                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';
                                }
                                
                            echo '</div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$employeeCount = 0;
			echo $employeeCount;
		}

	}

	if($master_key === 'get_authEmpID'){

		// echo $hris_EmpID;
		$YearSelect = $_POST["YearSelect"];
		$ta_mtkaID 	= $_POST["ta_mtkaID"];
		$EmpID 		= $_POST["EmpID"];
		$me_appID 	= $_POST["me_appID"];
		$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$q_employee = mysqli_num_rows($r_employee);
		if($q_employee > 0 ){
			while($q_employee = mysqli_fetch_assoc($r_employee)) {

				$empWStatusID 	= $q_employee['me_empwsID'];
				$empStatusID 	= $q_employee['me_empsID'];
				$emps_appID 	= $q_employee['me_appID'];

				// $q_empstatus 	= "SELECT * from employmentstatus as emps, 
				// 				masterfile_employmentstatus as mes WHERE emps.emps_mesID=mes.mes_id 
				// 				and emps.emps_id='$empStatusID'";
				// $r_empstatus 	= mysqli_query($conhris,$q_empstatus) or die(mysql_error());
				// $d_empstatus 	= mysqli_num_rows($r_empstatus);
				// if($d_empstatus > 0 ){
				// 	while($d_empstatus = mysqli_fetch_assoc($r_empstatus)) {
				// 		$gettempid = $d_empstatus['mes_particular'];
				// 		$empstatus_description 	= ucwords(strtolower($d_empstatus['mes_particular']));
				// 		$empstatus_date 		= date("Y-m-d", strtotime($d_empstatus['emps_periodDate']));
				// 		$empstatus_year 		= date("Y", strtotime($d_empstatus['emps_periodDate']));
				// 	}
				// }else{

				// 	$empstatus_description 	= "Unknown";
				// 	$empstatus_date 		= "Unknown";
				// 	$empstatus_year 		= "Unknown";

				// }

				$q_empstatus 	= "SELECT * from employmentstatus WHERE emps_appID='$emps_appID' and emps_mesID='1' 
								order by emps_periodDate desc limit 0,1";
				$r_empstatus 	= mysqli_query($conhris,$q_empstatus) or die(mysql_error());
				$d_empstatus 	= mysqli_num_rows($r_empstatus);
				if($d_empstatus > 0 ){
					while($d_empstatus = mysqli_fetch_assoc($r_empstatus)) {
						$empstatus_date = date("Y-m-d", strtotime($d_empstatus['emps_periodDate']));
						$empstatus_year = date("Y", strtotime($d_empstatus['emps_periodDate']));
					}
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
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}

				if($gettodayyear === $YearSelect){

					$getend 	= date_create(date('Y-m-d'));
					$getendtemp	= date('Y-m-d');

				}else{

					$getendtemp	= date("Y-m-d",strtotime($YearSelect.'-12-31'));
					$getend 	= date_create($getendtemp);

				}

				$getactive 		= date_create($getdatehired);
				$diff 			= date_diff($getend,$getactive);
				$totalsilvldays = $diff->format("%a");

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
						$gettotalsilvlyear 		= $gettotalsilvlyear_temp[0];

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
			          		// $totalsilvl = 0;

			          	}
			          	
			        }

				}

				$q_activities 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities 
								WHERE ta_mtkaCode IN('vacation','sick') and ta_approvedRemark='approved' and 
								ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
				$d_activities 	= mysqli_fetch_row($r_activities);
				if(empty($d_activities[0])){
					$current_acitivies 	= 0;
				}else{
					$current_acitivies 	= $d_activities[0];
				}

				$remaining_activities 	= $totalsilvl - $current_acitivies;

				echo number_format($totalsilvl,1).'*+*+*'.number_format($current_acitivies,1).'*+*+*'.number_format($remaining_activities,1).'*+*+*';

				$q_birthday 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE 
								ta_mtkaCode='birthday' and ta_approvedRemark='approved' and 
								ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				$r_birthday 	= mysqli_query($conhris,$q_birthday) or die(mysql_error());
				$d_birthday 	= mysqli_fetch_row($r_birthday);
				if(empty($d_birthday[0])){
					$current_birthday = 0;
				}else{
					$current_birthday = $d_birthday[0];
				}
				echo number_format($current_birthday,1).'*+*+*';

				$q_anniversary 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE 
								ta_mtkaCode='anniversary' and ta_approvedRemark='approved' and 
								ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				$r_anniversary 	= mysqli_query($conhris,$q_anniversary) or die(mysql_error());
				$d_anniversary 	= mysqli_fetch_row($r_anniversary);
				if(empty($d_anniversary[0])){
					$current_anniversary = 0;
				}else{
					$current_anniversary = $d_anniversary[0];
				}
				echo number_format($current_anniversary,1).'*+*+*';

	    	}
		}

		// $idPeriodStart 		= date('Y-m-d', strtotime($_POST["idPeriodStart"]));
		// $trapPeriodEnd 		= date('Y-m-d', strtotime($_POST["trapPeriodEnd"]));
		// $trapPeriodStart 	= date('Y-m-d', strtotime($_POST["trapPeriodStart"]));
		$latestDate 		= date('Y-m-d');
		
		$counter 		= 0;

		if($ta_mtkaID == 0){

			$q_tkfiling = "SELECT * FROM timekeepingfiling WHERE tkf_empID='$EmpID' and 
						(YEAR(tkf_periodStart)='$YearSelect' or YEAR(tkf_periodEnd)='$YearSelect') 
						order by tkf_periodStart desc";

		}else{

			$q_tkfiling = "SELECT * FROM timekeepingfiling WHERE tkf_empID='$EmpID' and tkf_mtkaID='$ta_mtkaID' and 
						(YEAR(tkf_periodStart)='$YearSelect' or YEAR(tkf_periodEnd)='$YearSelect') 
						order by tkf_periodStart desc";
			
		}
		
		$r_tkfiling = mysqli_query($conhris,$q_tkfiling) or die(mysql_error());
		$d_tkfiling = mysqli_num_rows($r_tkfiling);
		if($d_tkfiling > 0 ){
			while($d_tkfiling = mysqli_fetch_assoc($r_tkfiling)) {

				$tkf_id 	= $d_tkfiling['tkf_id'];
				$tkf_taID 	= $d_tkfiling['tkf_taID'];
				$tkf_mtkaID = $d_tkfiling['tkf_mtkaID'];

				$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id='$tkf_mtkaID'";
				$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
				$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
				if($d_timekeepingActivities > 0 ){
					while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
						$mtka_particular 	= $d_timekeepingActivities['mtka_particular'];
						$mtka_type 			= $d_timekeepingActivities['mtka_type'];
						$mtka_id 			= $d_timekeepingActivities['mtka_id'];
						if($mtka_type === "approvedwithpay" || $mtka_type === "withadditional"){
							$headercolor 	= "success";
						}else if($mtka_type === "approvedwithoutpay" || $mtka_type === "withdeduction"){
							$headercolor 	= "danger";
						}else if($mtka_type === "bothwithandwithout"){
							$headercolor 	= "info";
						}else{
							$headercolor 	= "warning";
						}
					}
				}else{
					$mtka_particular 	= "Error Activity";
					$headercolor 		= "warning";
					$mtka_id 			= "Error";
				}

				$counter = $counter + 1;

				if($mtka_id == 21 || $mtka_id == 22){
					// undertime and overtime here
					// echo $tkf_taID.' '.$mtka_id.' '.$mtka_particular.'<br/>';

					if($mtka_id == 21){

						$tuo_category 	= "undertime";
						$headercolor 	= "danger";

					}else if($mtka_id == 22){

						$tuo_category 	= "overtime";
						$headercolor 	= "success";

					}

					$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_empID='$EmpID' and YEAR(tuo_periodStartDate)='$YearSelect' 
									and tuo_category='$tuo_category' and tou_id='$tkf_taID' order by tuo_periodStartDate desc";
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
							$tuo_postedBy 			= $d_activities['tuo_postedBy'];
							$tuo_postedNotation 	= $d_activities['tuo_postedNotation'];
							
							if($d_activities['tuo_periodStartDate'] === $d_activities['tuo_periodEndDate']){

			                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
			                					.' '.$tuo_periodStartTime.' • '.$tuo_periodEndTime;

			                }else{

			                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
			                					.' '.$tuo_periodStartTime.' • '.strtoupper(date("YMd", strtotime($d_activities['tuo_periodEndDate'])))
			                					.' '.$tuo_periodEndTime;
			                }

			                $trapPeriodStartDate 	= date('Y-m-d', strtotime($d_activities['tuo_periodStartDate']));
							$tuo_consume 			= $d_activities['tuo_consume'];
							$tuo_breakDeduction 	= $d_activities['tuo_breakDeduction'];
							$tuo_remark 			= $d_activities['tuo_remark'];
							$tuo_category 			= $d_activities['tuo_category'];

							$tuo_createdBy 	= $d_activities['tuo_createdBy'];
							$q_empEmpID 	= "SELECT * FROM masterfile_employee WHERE EmpID='$tou_empID'";
							$r_empEmpID 	= mysqli_query($conhris,$q_empEmpID) or die(mysql_error());
							$d_empEmpID 	= mysqli_num_rows($r_empEmpID);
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

							$tuo_createdAt 		= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tuo_createdAt'])));
							$tuo_approvedRemark = $d_activities['tuo_approvedRemark'];
							$tuo_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tuo_approvedAt'])));
							$tuo_approvedBy 	= $d_activities['tuo_approvedBy'];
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


							$q_rcancelCount = "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE 
											ntkarca_taID='$tou_id' and ntkarca_mtkaID='$mtka_id' and ntkarca_confirmBy=0"; 
							$r_rcancelCount = mysqli_query($conhris,$q_rcancelCount) or die(mysql_error());
							$d_rcancelCount = mysqli_fetch_row($r_rcancelCount);

							echo '

								<li class="list-group-item border-bottom border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$headercolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.
			                                    	ucwords($tuo_category).'
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($tuo_createdAt))).'</p>
			                                </div>
			                            </div>

			                            <p class="text-muted mb-2">'.htmlspecialchars_decode($d_activities['tuo_particular'], ENT_QUOTES).', '.
			                            	$idPeriodDate.' ('.$tuo_consume.' hrs)
			                            </p>';

			                            $q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
			                            				ntkarca_taID='$tou_id' and ntkarca_mtkaID='$mtka_id' limit 0,1";
										$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
										$d_notification = mysqli_num_rows($r_notification);
										if($d_notification > 0 ){
											while($d_notification = mysqli_fetch_assoc($r_notification)) {

												$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
												$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
												$ntkarca_createdAt 	= strtoupper(date('Y-M-d h:iA', strtotime($d_notification['ntkarca_createdAt'])));
												// if($d_rcancelCount[0] == 0){
												// 	echo '<p class="text-danger mb-3">Reason : '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'<br/>Notation : Waiting for Approval</p>';
												// }else{

													echo '<p class="text-danger mb-2">Reason : '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'</p>';


													$q_notificationEmployee = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE 
						                            						ntkae_empID='$EmpID' and ntkae_taID='$tou_id' and ntkae_mtkaID='$mtka_id' 
						                            						and ntkae_notation='RCancel'";
													$r_notificationEmployee = mysqli_query($conhris,$q_notificationEmployee) or die(mysql_error());
													$d_notificationEmployee = mysqli_num_rows($r_notificationEmployee);
													if($d_notificationEmployee > 0 ){
														while($d_notificationEmployee = mysqli_fetch_assoc($r_notificationEmployee)) {
															$ntkae_createdAt = strtoupper(date('Y-M-d h:iA', strtotime($d_notificationEmployee['ntkae_createdAt'])));
															$ntkae_particular = htmlspecialchars_decode($d_notificationEmployee['ntkae_particular'], ENT_QUOTES).', Last '.$ntkae_createdAt;
															echo '<p class="text-success mb-2">Notation : '.$ntkae_particular.'</p>';

														}
													}else{


														echo '<p class="text-info mb-2">Notation : Waiting for Approval</p>';
													}

												// }

											}
										}
			                                
			                            echo '<div class="d-flex align-items-start">';

		                                if($tuo_remark === "cancelled"){

		                                	echo '
			                                	<div class="flex-shrink-0 avatar-xs me-3">
				                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
				                                </div>
		                                		<div class="flex-grow-1 text-muted">
				                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
				                                    	<div class="flex-shrink-0">
		                                    				<div class="hstack gap-3">';
					                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
					                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tuo_remark).'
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
	                                								<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
							                                            <a href="#" class="text-info" 
							                                            	id="Print*#*#*'.
							                                            	$tou_id.'*#*#*'.
							                                            	ucwords($tuo_category).'*#*#*'.
							                                            	$mtka_id.'*#*#*'.
							                                            	$tkf_id.'">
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

		                                	// echo '
		                                	// 	<div class="flex-grow-1 text-muted">
				                            //         <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
				                            //         if($tuo_approvedRemark === "pending"){
				                            //         	$ta_ARemark = "Waiting for Approval";
				                            //         }else{
				                            //         	$ta_ARemark = $tuo_remark;
				                            //         }
				                            //         echo '<p class="mb-0 text-'.$headercolor.'">'.strtoupper($ta_ARemark).'</p>
				                            //     </div>
				                           	// ';

				                           	echo '
		                                		<div class="flex-shrink-0 avatar-xs me-3"></div>
		                                		<div class="flex-grow-1 text-muted">
				                                    <h5 class="fs-md mb-0"></h5>
				                                    <p class="mb-0 text-'.$headercolor.'"></p>
				                                </div>
				                            ';

				                            if($tuo_approvedRemark != "pending"){

			                                	if($tuo_approvedBy != 0){
			                                		// <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
				                                	echo '
				                                		<div class="flex-shrink-0">
						                                    <div class="hstack gap-1">
								                                <div class="chat-user-img flex-shrink-0 me-2">
									                                <div class="avatar-xs">
															            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($getNameAprID)).'">
															                <img src="'.$imagesourceAprID.'" alt="" class="rounded-circle header-profile-user">
															            </div>
									                                </div>
									                            </div>
								                                <div class="flex-grow-1 text-muted">
								                                    
								                                    <div class="flex-shrink-0">
		                                    							<div class="hstack gap-3">';

										                                    if($tuo_approvedRemark === "disapproved"){

											                                    echo '

															                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.' • '.$tuo_approvedRemark.'" class="text-center">
											                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'
											                                            </a>
											                                        </div>
											                                        <div class="vr"></div>
											                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
											                                            <a href="#" class="text-info" 
											                                            	id="Print*#*#*'.
											                                            	$tou_id.'*#*#*'.
											                                            	ucwords($tuo_category).'*#*#*'.
											                                            	$mtka_id.'*#*#*'.
											                                            	$tkf_id.'">
											                                            	<i class="ri-printer-line align-bottom me-1"></i>
											                                           	</a>
											                                        </div>

											                                    ';

											                                }else if($tuo_approvedRemark === "cancelled"){
														                        
											                                    echo '

															                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.' • '.$tuo_approvedRemark.'" class="text-center">
											                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'
											                                            </a>
											                                        </div>
											                                        <div class="vr"></div>
											                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
											                                            <a href="#" class="text-info" 
											                                            	id="Print*#*#*'.
											                                            	$tou_id.'*#*#*'.
											                                            	ucwords($tuo_category).'*#*#*'.
											                                            	$mtka_id.'*#*#*'.
											                                            	$tkf_id.'">
											                                            	<i class="ri-printer-line align-bottom me-1"></i>
											                                           	</a>
											                                        </div>

											                                    ';

										                                    }else{

										                                    	if($d_rcancelCount[0] != 0){

									                                    		}else{

										                                    		echo '
										                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.'" class="text-center">
											                                            	<a href="#" class="text-success" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
												                                            <a href="#" class="text-info" 
												                                            	id="Print*#*#*'.
												                                            	$tou_id.'*#*#*'.
												                                            	ucwords($tuo_category).'*#*#*'.
												                                            	$mtka_id.'*#*#*'.
												                                            	$tkf_id.'">
												                                            	<i class="ri-printer-line align-bottom me-1"></i>
												                                            </a>
												                                        </div>

											                                        ';

											                                    }

										                                    }
								                                    
								                                	echo '</div>
		                                							</div>
		                                						</div>
						                                    </div>
						                                </div>
						                            ';

						                        }else{

						                        	$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$tuo_postedBy'";
													$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
													$d_employee = mysqli_num_rows($r_employee);
													if($d_employee > 0 ){
														while($d_employee = mysqli_fetch_assoc($r_employee)) {

															$EmpNameHR 	= $d_employee['FName'].' '.$d_employee['LName'];
															$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
															if (@getimagesize($src)) {
																$imagesourceHR = "../../motormate_hrms/".$d_employee['me_imageLink'];
															}else{
																$imagesourceHR = "../../motormate_hrms/dist/img/temp.png";
															}

														}
													}else{
														$EmpNameHR 		= "Error";
														$imagesourceHR 	= "../../motormate_hrms/dist/img/temp.png";
													}

				                                	echo '
				                                		<div class="flex-shrink-0">
						                                    <div class="hstack gap-1">

						                                    	<div class="chat-user-img flex-shrink-0 me-2">
									                                <div class="avatar-xs">
															            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpNameHR.'">
															                <img src="'.$imagesourceHR.'" alt="" class="rounded-circle header-profile-user">
															            </div>
									                                </div>
									                            </div>
								                                <div class="flex-grow-1 text-muted">
								                                    <div class="flex-shrink-0">
		                                    							<div class="hstack gap-3">
		                                    								<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedNotation.'" class="text-center">
								                                            	<a href="#" class="text-success" 
								                                            		id="notation*#*#*'.
								                                            		$tou_id.'">
								                                            		<i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'
								                                            	</a>
									                                        </div>
		                                    								<div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
									                                            <a href="#" class="text-info" 
									                                            	id="Print*#*#*'.
									                                            	$tou_id.'*#*#*'.
									                                            	ucwords($tuo_category).'*#*#*'.
									                                            	$mtka_id.'*#*#*'.
									                                            	$tkf_id.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i>
									                                           	</a>
									                                        </div>
								                                    	</div>
									                                </div>
									                            </div>
									                       	</div>
									                    </div>

									               	';

						                        }

			                                }

			                            }
				                            	
				                                
			                            echo '</div>

			                        </div>
			                    </li>

							';

						}

					}

				}else if($mtka_id == 20){
					// suspension here 
					// echo $tkf_taID.' '.$mtka_id.' '.$mtka_particular.'<br/>';

				}else if($mtka_id == 10){
					// tracking slip code here
					// echo $tkf_taID.' '.$mtka_id.' '.$mtka_particular.'<br/>';
					$q_activities 	= "SELECT * FROM timekeepingtracking WHERE tktr_empID='$EmpID' and YEAR(tktr_periodDate)='$YearSelect' 
									and tktr_id='$tkf_taID' order by tktr_periodDate desc";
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
							$tktr_hrpostedBy 	= $d_activities['tktr_hrpostedBy'];
							$tktr_hrRemarks 	= $d_activities['tktr_hrRemarks'];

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

							$trapPeriodStartDate 	= date('Y-m-d', strtotime($d_activities['tktr_periodDate']));

							$tktr_approvedRemark 	= $d_activities['tktr_approvedRemark'];
							$tktr_createdAt 		= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tktr_createdAt'])));
							$tktr_approvedAt 		= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tktr_approvedAt'])));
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


							$q_rcancelCount = "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE 
											ntkarca_taID='$tktr_id' and ntkarca_mtkaID='$mtka_id' and ntkarca_confirmBy=0"; 
							$r_rcancelCount = mysqli_query($conhris,$q_rcancelCount) or die(mysql_error());
							$d_rcancelCount = mysqli_fetch_row($r_rcancelCount);
					
							if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
								$headercolor = "danger";
							}else{
								$headercolor = "success";
							}

							echo '

								<li class="list-group-item border-bottom border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$headercolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>Tracking • '.
			                                    	$mtkth_particular.'
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">
			                                    	'.strtoupper(date('Y-M-d h:iA', strtotime($tktr_createdAt))).'
			                                    </p>
			                                </div>
			                            </div>';

			                            echo '
			                            	<p class="text-muted mb-2">'.htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).', '.$tktr_periodDate.' <a href="#" class="text-info"><i class="ri-add-circle-line align-bottom me-1"></i></a> <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i></a></p>
			                            ';

			                            // echo '
			                            // 	<div class="d-flex align-items-start">

				                        //         <div class="flex-shrink-0 avatar-xs me-3">
				                        //             <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
				                        //         </div>
			                            // ';
			                                
			                           	echo '<div class="d-flex align-items-start">';

			                                if($tktr_remark === "cancelled"){

			                                	echo '
				                                	<div class="flex-shrink-0 avatar-xs me-3">
					                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
					                                </div>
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
		                                								<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	ucwords($mtka_particular).'*#*#*'.
								                                            	$mtka_id.'*#*#*'.
								                                            	$tkf_id.'">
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

			                                	// echo '
			                                	// 	<div class="flex-grow-1 text-muted">
					                            //         <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
					                            //         if($tktr_approvedRemark === "pending"){
					                            //         	$ta_ARemark = "Waiting for Approval";
					                            //         }else{
					                            //         	$ta_ARemark = $tktr_remark;
					                            //         }
					                            //         echo '<p class="mb-0 text-'.$headercolor.'">'.strtoupper($ta_ARemark).'</p>
					                            //     </div>
					                            // ';

					                            echo '
			                                		<div class="flex-shrink-0 avatar-xs me-3"></div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0"></h5>
					                                    <p class="mb-0 text-'.$headercolor.'"></p>
					                                </div>
					                            ';

				                                if($tktr_approvedRemark != "pending"){

				                                	if($tktr_approvedBy != 0){
				                                		// <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
					                                	echo '
					                                		<div class="flex-shrink-0">
							                                    <div class="hstack gap-1">

							                                    	<div class="chat-user-img flex-shrink-0 me-2">
										                                <div class="avatar-xs">
																            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($getNameAprID)).'">
																                <img src="'.$imagesourceAprID.'" alt="" class="rounded-circle header-profile-user">
																            </div>
										                                </div>
										                            </div>
									                                <div class="flex-grow-1 text-muted">
									                                    
									                                    <div class="flex-shrink-0">
			                                    							<div class="hstack gap-3">';

									                                    if($tktr_approvedRemark === "disapproved"){

										                                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$tktr_approvedParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="Print*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

										                                }else if($tktr_approvedRemark === "cancelled"){

										                                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$tktr_approvedParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="Print*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

									                                    }else{

										                                    if($d_rcancelCount[0] != 0){

								                                    		}else{

									                                    		echo '
									                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
										                                            	<a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
											                                        </div>
											                                        <div class="vr"></div>
											                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
											                                            <a href="#" class="text-info" 
											                                            	id="Print*#*#*'.
											                                            	$tktr_id.'*#*#*'.
											                                            	ucwords($mtka_particular).'*#*#*'.
											                                            	$mtka_id.'*#*#*'.
											                                            	$tkf_id.'">
											                                            	<i class="ri-printer-line align-bottom me-1"></i>
											                                            </a>
											                                        </div>
										                                        ';

										                                    }

									                                    }
									                                    
									                                	echo '</div>
			                                							</div>
			                                						</div>
							                                    </div>
							                                </div>
							                            ';

					                                }else{

					                                	$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$tktr_hrpostedBy'";
														$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
														$d_employee = mysqli_num_rows($r_employee);
														if($d_employee > 0 ){
															while($d_employee = mysqli_fetch_assoc($r_employee)) {

																$EmpNameHR 	= $d_employee['FName'].' '.$d_employee['LName'];
																$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
																if (@getimagesize($src)) {
																	$imagesourceHR = "../../motormate_hrms/".$d_employee['me_imageLink'];
																}else{
																	$imagesourceHR = "../../motormate_hrms/dist/img/temp.png";
																}

															}
														}else{
															$EmpNameHR 		= "Error";
															$imagesourceHR 	= "../../motormate_hrms/dist/img/temp.png";
														}

					                                	echo '
					                                		<div class="flex-shrink-0">
							                                    <div class="hstack gap-1">

							                                    	<div class="chat-user-img flex-shrink-0 me-2">
										                                <div class="avatar-xs">
																            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpNameHR.'">
																                <img src="'.$imagesourceHR.'" alt="" class="rounded-circle header-profile-user">
																            </div>
										                                </div>
										                            </div>
									                                <div class="flex-grow-1 text-muted">
									                                    
									                                    <div class="flex-shrink-0">
			                                    							<div class="hstack gap-3">
			                                    								<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_hrRemarks.'" class="text-center">
									                                            	<a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
										                                        </div>
			                                    								<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            id="Print*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i></a>
										                                        </div>
										                                    </div>
										                                </div>
										                            </div>
										                       	</div>
										                    </div>

										               	';
					                                }

				                                }

				                            }
				                            	
				                                
			                            echo '</div>

			                        </div>
			                    </li>

							';


						}

					}


				}else{

					// echo $tkf_taID.' '.$mtka_id.' '.$mtka_particular.'<br/>';

					$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$tkf_taID' and ta_mtkaID='$mtka_id' 
									order by ta_periodStart desc, ta_createdAt desc";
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

			                $trapPeriodStartDate 	= date('Y-m-d', strtotime($d_activities['ta_periodStart']));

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

							$q_rcancelCount = "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE 
											ntkarca_taID='$ta_id' and ntkarca_mtkaID='$mtka_id' and ntkarca_confirmBy=0"; 
							$r_rcancelCount = mysqli_query($conhris,$q_rcancelCount) or die(mysql_error());
							$d_rcancelCount = mysqli_fetch_row($r_rcancelCount);

							echo '

								<li class="list-group-item border-bottom border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$headercolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.
			                                    	ucwords($mtka_particular).'
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">'.
			                                    	strtoupper(date('Y-M-d h:iA', strtotime($d_activities['ta_createdAt']))).'
			                                    </p>
			                                </div>
			                            </div>';

			                            echo '<p class="text-muted mb-2">'.htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES).', '.$idPeriodDate.'</p>';

			                            $q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
			                            				ntkarca_taID='$ta_id' and ntkarca_mtkaID='$mtka_id' limit 0,1";
										$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
										$d_notification = mysqli_num_rows($r_notification);
										if($d_notification > 0 ){
											while($d_notification = mysqli_fetch_assoc($r_notification)) {

												$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
												$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
												$ntkarca_createdAt 	= strtoupper(date('Y-M-d h:iA', strtotime($d_notification['ntkarca_createdAt'])));
												// if($d_rcancelCount[0] == 0){
												// 	echo '<p class="text-danger mb-3">Reason : '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'<br/>Notation : Waiting for Approval</p>';
												// }else{

													echo '<p class="text-danger mb-2">Reason : '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'</p>';


													$q_notificationEmployee = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE 
						                            						ntkae_empID='$EmpID' and ntkae_taID='$ta_id' and ntkae_mtkaID='$mtka_id' 
						                            						and ntkae_notation='RCancel'";
													$r_notificationEmployee = mysqli_query($conhris,$q_notificationEmployee) or die(mysql_error());
													$d_notificationEmployee = mysqli_num_rows($r_notificationEmployee);
													if($d_notificationEmployee > 0 ){
														while($d_notificationEmployee = mysqli_fetch_assoc($r_notificationEmployee)) {
															$ntkae_createdAt = strtoupper(date('Y-M-d h:iA', strtotime($d_notificationEmployee['ntkae_createdAt'])));
															$ntkae_particular = htmlspecialchars_decode($d_notificationEmployee['ntkae_particular'], ENT_QUOTES).', Last '.$ntkae_createdAt;
															echo '<p class="text-success mb-2">Notation : '.$ntkae_particular.'</p>';

														}
													}else{


														echo '<p class="text-info mb-2">Notation : Waiting for Approval</p>';
													}

												// }

											}
										}

			                            echo '<div class="d-flex align-items-start">';
			                                
			                                
			                                if($ta_remark === "cancelled"){

			                                	echo '
			                                		<div class="flex-shrink-0 avatar-xs me-3">
					                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
					                                </div>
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
		                                								<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($mtka_particular).'*#*#*'.
								                                            	$mtka_id.'*#*#*'.
								                                            	$tkf_id.'">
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

			                                	// echo '

			                                	// 	<div class="flex-shrink-0 avatar-xs me-3">
					                            //         <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
					                            //     </div>
			                                	// 	<div class="flex-grow-1 text-muted">
					                            //         <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
					                            //         if($ta_approvedRemark === "pending"){
					                            //         	$ta_ARemark = "Waiting for Approval";
					                            //         }else{
					                            //         	$ta_ARemark = $ta_remark;
					                            //         }
					                            //         echo '<p class="mb-0 text-'.$headercolor.'">'.strtoupper($ta_ARemark).'</p>
					                            //     </div>
					                            // ';

					                            echo '

			                                		<div class="flex-shrink-0 avatar-xs me-3"></div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0"></h5>
					                                    <p class="mb-0 text-'.$headercolor.'"></p>
					                                </div>
					                            ';

				                                if($ta_approvedRemark != "pending"){
				                                	// <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
				                                	if($ta_approvedBy != 0){

					                                	echo '
					                                		<div class="flex-shrink-0">
							                                    <div class="hstack gap-1">
									                                <div class="chat-user-img flex-shrink-0 me-2">
										                                <div class="avatar-xs">
																            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($getNameAprID)).'">
																                <img src="'.$imagesourceAprID.'" alt="" class="rounded-circle header-profile-user">
																            </div>
										                                </div>
										                            </div>
									                                <div class="flex-grow-1 text-muted">
									                                    
									                                    <div class="flex-shrink-0">
			                                    							<div class="hstack gap-3">';

									                                    if($ta_approvedRemark === "disapproved"){
													                        
														                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="Print*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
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
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="Print*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

									                                    }else{

									                                    	if($d_rcancelCount[0] != 0){

								                                    		}else{

									                                    		echo '
									                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
										                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'</a>
											                                        </div>
											                                        <div class="vr"></div>
											                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
											                                            <a href="#" class="text-info" 
											                                            	id="Print*#*#*'.
											                                            	$ta_id.'*#*#*'.
											                                            	ucwords($mtka_particular).'*#*#*'.
											                                            	$mtka_id.'*#*#*'.
											                                            	$tkf_id.'">
											                                            	<i class="ri-printer-line align-bottom me-1"></i>
											                                            </a>
											                                        </div>
										                                        ';

										                                    }


									                                    }
									                                    
									                                	echo '</div>
			                                							</div>
			                                						</div>
							                                    </div>
							                                </div>
							                            ';

							                        }else{

					                                	$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$hr_postingBy'";
														$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
														$d_employee = mysqli_num_rows($r_employee);
														if($d_employee > 0 ){
															while($d_employee = mysqli_fetch_assoc($r_employee)) {

																$EmpNameHR 	= $d_employee['FName'].' '.$d_employee['LName'];
																$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
																if (@getimagesize($src)) {
																	$imagesourceHR = "../../motormate_hrms/".$d_employee['me_imageLink'];
																}else{
																	$imagesourceHR = "../../motormate_hrms/dist/img/temp.png";
																}

															}
														}else{
															$EmpNameHR 		= "Error";
															$imagesourceHR 	= "../../motormate_hrms/dist/img/temp.png";
														}

					                                	echo '
					                                		<div class="flex-shrink-0">
							                                    <div class="hstack gap-1">

							                                    	<div class="chat-user-img flex-shrink-0 me-2">
										                                <div class="avatar-xs">
																            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpNameHR.'">
																                <img src="'.$imagesourceHR.'" alt="" class="rounded-circle header-profile-user">
																            </div>
										                                </div>
										                            </div>
									                                <div class="flex-grow-1 text-muted">
									                                    
									                                    <div class="flex-shrink-0">
			                                    							<div class="hstack gap-3">
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_particular.'" class="text-center">
									                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'</a>
										                                        </div>
			                                    								<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            id="Print*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i></a>
										                                        </div>
										                                    </div>
										                                </div>
										                            </div>
										                       	</div>
										                    </div>

										               	';

					                                }

				                                }

				                            }
				                            	
				                                
			                            echo '</div>

			                        </div>
			                    </li>

							';

						}

					}



				}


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
							$emps_periodEnd 	= date('Y');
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

	// if($master_key === 'idActivitiesDropDown'){

	// 	$hris_gender 	= $_SESSION['hris_gender'];
	// 	$hris_marital 	= $_SESSION['hris_marital'];
	// 	$idRemaining	= $_POST['idRemainingActivities'];
	// 	$idBirthday		= $_POST['idRemainingBirthday'];
	// 	$idAnniversary	= $_POST['idRemainingAnniversary'];
	
	// 	echo '<option id="all*+*+*0*+*+*all">All Activities</option>';
	// 	$q_activities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_status='active' 
	// 					order by mtka_particular asc";
	// 	$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
	// 	$d_activities 	= mysqli_num_rows($r_activities);
	// 	if($d_activities > 0 ){
	// 		while($d_activities = mysqli_fetch_assoc($r_activities)) {

	// 			$mtka_id 		= $d_activities['mtka_id'];
	// 			$mtka_code 		= $d_activities['mtka_code'];
	// 			$mtka_particular = $d_activities['mtka_particular'];
	// 			$mtka_type 		= $d_activities['mtka_type'];
				
	// 			if($idRemaining === "0.0" && $mtka_code === "sick" || 
	// 				$idRemaining === "0.0" && $mtka_code === "vacation"){

	// 			}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
	// 				$idAnniversary === "1.0" && $mtka_code === "anniversary"){

	// 			}else{
	// 				echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">
	// 					'.$mtka_particular.'</option>';
	// 			}

	// 		}
	// 	}


	// }





	include("conn_close.php");
	
 ?>