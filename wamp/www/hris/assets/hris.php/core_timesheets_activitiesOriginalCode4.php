<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime 	= date('Y/m/d H:i:s');
	$datenow 		= date('Y/m/d H:i:s');
	$date_now 		= date('Y/m/d');
	$timekeepindate = date('Y/m/d', strtotime($date_now. '-3 days'));
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$hris_category 	= $_SESSION['config_category'];
	$tdaysinservice = $_SESSION['totaldaysinservice'];
	$hris_image 	= $_SESSION['hris_image'];
	$ta_serial 		= 'ta'.substr(uniqid(), 0, 11);
	$hris_fullname 	= ucwords(strtolower($_SESSION['hris_fullname']));

	if($master_key === 'getEmployee'){

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, employmentstatus as emps, 
					branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and me.EmpID='$hris_EmpID'";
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

				$q_empwrkstatus = "SELECT * FROM employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_empwrkstatus 	= mysqli_query($conhris,$q_empwrkstatus) or die(mysql_error());
				$d_empwrkstatus 	= mysqli_num_rows($r_empwrkstatus);
				if($d_empwrkstatus > 0 ){
					while($d_empwrkstatus = mysqli_fetch_assoc($r_empwrkstatus)) {
						$getwrkstatus = $d_empwrkstatus['met_particular'];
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
				
				$q_empPosition 	= "SELECT * FROM employmentposition WHERE epos_mposID='$mpos_id' and epos_status='active' and epos_compID='$company_id'";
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

			}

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

				$q_empstatus 	= "SELECT * from employmentstatus as emps, masterfile_employmentstatus as mes WHERE 
								emps.emps_mesID=mes.mes_id and emps.emps_id='$empStatusID'";
				$r_empstatus 	= mysqli_query($conhris,$q_empstatus) or die(mysql_error());
				$d_empstatus 	= mysqli_num_rows($r_empstatus);
				if($d_empstatus > 0 ){
					while($d_empstatus = mysqli_fetch_assoc($r_empstatus)) {
						$gettempid 				= $d_empstatus['mes_particular'];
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
				$lastyerenddate = date('Y-m-d', strtotime(date('Y').'-12-01'));
				// if($todaysDate >= $lastyerenddate){
				// 	$gettodayyear = date('Y', strtotime("+1 months", strtotime($lastyerenddate)));
				// }else{
					$gettodayyear = date('Y');
				// }

				$q_empwrkstatus 	= "SELECT * FROM employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_empwrkstatus 	= mysqli_query($conhris,$q_empwrkstatus) or die(mysql_error());
				$d_empwrkstatus 	= mysqli_num_rows($r_empwrkstatus);
				if($d_empwrkstatus > 0 ){
					while($d_empwrkstatus = mysqli_fetch_assoc($r_empwrkstatus)) {
						$getwrkstatus = $d_empwrkstatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}

				// if($empstatus_description === 'Active'){

				// 	$YearSelect = date('Y');

				// }else{

				// 	$YearSelect = $empstatus_year;
				// }

				if($gettodayyear < $YearSelect){

					$getendtemp	= date("Y-m-d",strtotime($YearSelect.'-01-01'));
					$getend 	= date_create($getendtemp);

				}else if($gettodayyear === $YearSelect){

					$getend 	= date_create(date('Y-m-d'));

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

			          		$totalsilvl 	= 0;
			          		$hiredplusone 	= 0;

			          	}
			          	
			        }

				}

				$q_activities 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE ta_mtkaCode IN 
								('vacation','sick','leavecredit','emergency') and ta_approvedRemark='approved' and ta_empID='$EmpID' 
								and YEAR(ta_periodStart)='$YearSelect'";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
				$d_activities 	= mysqli_fetch_row($r_activities);
				if(empty($d_activities[0])){
					$current_acitivies 	= 0;
				}else{
					$current_acitivies 	= $d_activities[0];
				}

				$q_splcount = "SELECT COUNT(*) FROM timekeepingsoloparentrenewal WHERE tspr_appID='$me_appID' and tspr_year='$YearSelect'"; 
				$r_splcount = mysqli_query($conhris,$q_splcount) or die(mysql_error());
				$d_splcount = mysqli_fetch_row($r_splcount);

				if($d_splcount[0] != 0){

					$q_soloparent 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE ta_mtkaCode IN ('spl') and 
									ta_approvedRemark='approved' and ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
					$r_soloparent 	= mysqli_query($conhris,$q_soloparent) or die(mysql_error());
					$d_soloparent 	= mysqli_fetch_row($r_soloparent);
					if(empty($d_soloparent[0])){
						$current_soloparent = 7;
						$used_soloparent 	= 0;
					}else{
						$current_soloparent = 7 - $d_soloparent[0];
						$used_soloparent 	= $d_soloparent[0];
					}

				}else{

					$current_soloparent = 0;
					$used_soloparent 	= 7;

				}

				$remaining_activities 	= $totalsilvl - $current_acitivies;

				// echo $getwrkstatus.' '.$YearSelect.' '.$totalsilvldays.' '.$totalsilvl.' '.$current_acitivies.' '.$remaining_activities;

				if($d_splcount[0] == 0){

					echo number_format($totalsilvl,1).'*+*+*'.number_format($current_acitivies,1).'*+*+*'.number_format($remaining_activities,1).'*+*+*';

				}else{

					$totalleave = $totalsilvl + 7;
					$totalused 	= $current_acitivies + $used_soloparent;
					echo number_format($totalleave,1).'*+*+*'.number_format($totalused,1).'*+*+*'.number_format($remaining_activities,1).' + '.number_format($current_soloparent,1).' SPL*+*+*';

				}

				echo number_format($remaining_activities,1).'*+*+*'.number_format($current_soloparent,1).'*+*+*';

				$q_birthday = "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE ta_mtkaCode='birthday' and ta_approvedRemark='approved' 
							and ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				$r_birthday = mysqli_query($conhris,$q_birthday) or die(mysql_error());
				$d_birthday = mysqli_fetch_row($r_birthday);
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

		$counter 	= 0;
		$q_empEmpID = "SELECT * FROM masterfile_employee WHERE EmpID='$EmpID'";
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

		
		$tperiodStart 	= date('Y-m-d');
		$tperiodend 	= date('Y-m-d');
		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='open' order by tkc_id desc limit 0,1";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				$tperiodcover 	= $d_tperiodcover['tkc_periodCover'];
				$arrperiodcover = explode(" ",$tperiodcover);
				$tperiodstart 	= date('Y-m-d', strtotime($arrperiodcover[0]));
				$tperiodend 	= date('Y-m-d', strtotime($arrperiodcover[1]));
	    	}
		}

		$idPeriodStart 	= date('Y-m-d', strtotime($tperiodStart));
		$trapPeriodEnd 	= date('Y-m-d', strtotime($tperiodend));
		$latestDate 	= date('Y-m-d');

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

			                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodStartDate'])))
			                					.', '.$tuo_periodStartTime.' • '.$tuo_periodEndTime;

			                }else{

			                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodStartDate'])))
			                					.', '.$tuo_periodStartTime.' • '.strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodEndDate']))).', '.$tuo_periodEndTime;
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

							$tuo_createdAt 		= strtoupper(date("M d, Y h:iA", strtotime($d_activities['tuo_createdAt'])));
							$tuo_approvedRemark = $d_activities['tuo_approvedRemark'];
							$tuo_approvedAt 	= strtoupper(date("M d, Y h:iA", strtotime($d_activities['tuo_approvedAt'])));
							$tuo_approvedBy 	= $d_activities['tuo_approvedBy'];


							$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$tuo_approvedBy'";
							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									if($d_employee['MName'] === ""){
										$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
									}else{
										$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
									}
									$employeeName 	= str_replace("-", " - ", $employeeName);
								    $employeeName 	= ucwords(strtolower($employeeName));
								    $empnameapproved 	= str_replace(" - ", "-", $employeeName);
									$imgsource 	= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
									if (@getimagesize($imgsource)) {
										$imagesourceapproved = "../../motormate_hrms/".$d_employee['me_imageLink'];
									}else{
										$imagesourceapproved = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}else{
								$employeeName 	= "Error";
								$imagesourceapproved 	= "../../motormate_hrms/dist/img/temp.png";
							}


							$q_cancelnotification 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE 
													ntkarca_taID='$tou_id' and ntkarca_mtkaID='$mtka_id' and ntkarca_confirmBy=0"; 
							$r_cancelnotification 	= mysqli_query($conhris,$q_cancelnotification) or die(mysql_error());
							$d_cancelnotification 	= mysqli_fetch_row($r_cancelnotification);

							echo '

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$headercolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.
			                                    	ucwords($tuo_category).'
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">Filed : '.strtoupper(date('M d, Y h:iA', strtotime($tuo_createdAt))).'</p>
			                                </div>
			                            </div>

			                            <p class="text-muted mb-1">Particular: <b class="text-dark">'.
			                            	htmlspecialchars_decode($d_activities['tuo_particular'], ENT_QUOTES).', '.
			                            	$idPeriodDate.', '.$tuo_consume.' HR</b>
			                            </p>';

			                            $q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
			                            				ntkarca_taID='$tou_id' and ntkarca_mtkaID='$mtka_id' limit 0,1";
										$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
										$d_notification = mysqli_num_rows($r_notification);
										if($d_notification > 0 ){
											while($d_notification = mysqli_fetch_assoc($r_notification)) {

												$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
												$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
												$ntkarca_createdAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_notification['ntkarca_createdAt'])));
												// if($d_cancelnotification[0] == 0){
												// 	echo '<p class="text-danger mb-3">Reason: '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'<br/>Notation: Waiting for Approval</p>';
												// }else{

													echo '<p class="text-danger mb-2">Reason: '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'</p>';


													$q_notificationEmployee = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE 
						                            						ntkae_empID='$EmpID' and ntkae_taID='$tou_id' and ntkae_mtkaID='$mtka_id' 
						                            						and ntkae_notation='RCancel'";
													$r_notificationEmployee = mysqli_query($conhris,$q_notificationEmployee) or die(mysql_error());
													$d_notificationEmployee = mysqli_num_rows($r_notificationEmployee);
													if($d_notificationEmployee > 0 ){
														while($d_notificationEmployee = mysqli_fetch_assoc($r_notificationEmployee)) {
															$ntkae_createdAt = strtoupper(date('M d, Y h:iA', strtotime($d_notificationEmployee['ntkae_createdAt'])));
															$ntkae_particular = htmlspecialchars_decode($d_notificationEmployee['ntkae_particular'], ENT_QUOTES).', Last '.$ntkae_createdAt;
															echo '<p class="text-success mb-1">Notation: '.$ntkae_particular.'</p>';

														}
													}else{
														echo '<p class="text-info mb-1">Notation: Waiting for Approval</p>';
													}

												// }

											}
										}
			                                
			                            echo '<div class="d-flex align-items-start">';

		                                if($tuo_remark === "cancelled"){

		                                	echo '
			                                	<div class="flex-shrink-0 avatar-xs me-2">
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
							                                            	id="print*#*#*'.
							                                            	$tou_id.'*#*#*'.
							                                            	ucwords($tuo_category).'*#*#*'.
							                                            	$mtka_id.'">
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
		                                		<div class="flex-shrink-0 avatar-xs me-2"></div>
		                                		<div class="flex-grow-1 text-muted">
				                                    <h5 class="fs-md mb-0"></h5>
				                                    <p class="mb-0 text-'.$headercolor.'"></p>
				                                </div>
				                            ';

				                            if($tuo_approvedRemark != "pending"){

			                                	if($tuo_approvedBy != 0){
			                                		// <h5 class="fs-md mb-0">'.ucwords(strtolower($empnameapproved)).'</h5>
				                                	echo '
				                                		<div class="flex-shrink-0">
						                                    <div class="hstack gap-1">
								                                <div class="chat-user-img flex-shrink-0 me-2">
									                                <div class="avatar-xs">
															            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($empnameapproved)).'">
															                <img src="'.$imagesourceapproved.'" alt="" class="rounded-circle header-profile-user">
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
											                                            	id="print*#*#*'.
											                                            	$tou_id.'*#*#*'.
											                                            	ucwords($tuo_category).'*#*#*'.
											                                            	$mtka_id.'">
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
											                                            	id="print*#*#*'.
											                                            	$tou_id.'*#*#*'.
											                                            	ucwords($tuo_category).'*#*#*'.
											                                            	$mtka_id.'">
											                                            	<i class="ri-printer-line align-bottom me-1"></i>
											                                           	</a>
											                                        </div>

											                                    ';

										                                    }else{

										                                    	if($trapPeriodEnd < $trapPeriodStartDate){

										                                    		if($d_cancelnotification[0] != 0){

										                                    			echo '
										                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
													                                            <a href="#" class="text-danger" 
													                                            	id="RcancelNotation*#*#*'.
													                                            	$tou_id.'*#*#*'.
													                                            	strtoupper($tou_serial).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
													                                            	REQUEST FOR CANCELLATION
													                                            </a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title=" Notation: Please take a screenshot and send it to the Viber or Messenger account of your Approval Managing Head so that they can be validated right away. ">
													                                            <a href="#" class="text-info" 
													                                            	id="details*#*#*'.
													                                            	$tou_id.'*#*#*'.
													                                            	strtoupper($tou_serial).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-fullscreen-line me-1"></i>
													                                           	</a>
													                                        </div>
										                                    			';

										                                    		}else{

											                                    		echo '
											                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.'" class="text-center">
												                                            	<a href="#" class="text-success" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
													                                            <a href="#" class="text-danger" 
													                                            	id="Rcancel*#*#*'.
													                                            	$tou_id.'*#*#*'.
													                                            	ucwords($tuo_category).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-delete-bin-2-line me-1"></i>
													                                           	</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
													                                            <a href="#" class="text-info" 
													                                            	id="print*#*#*'.
													                                            	$tou_id.'*#*#*'.
													                                            	ucwords($tuo_category).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-printer-line align-bottom me-1"></i>
													                                            </a>
													                                        </div>

												                                        ';

												                                    }

											                                    }else{

											                                    	if($trapPeriodStartDate < $idPeriodStart || $trapPeriodEnd < $latestDate){

											                                    		echo '
											                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.'" class="text-center">
												                                            	<a href="#" class="text-success" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
													                                            <a href="#" class="text-info" 
													                                            	id="print*#*#*'.
													                                            	$tou_id.'*#*#*'.
													                                            	ucwords($tuo_category).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-printer-line align-bottom me-1"></i>
													                                            </a>
													                                        </div>
												                                        ';

											                                    	}else{

											                                    		if($d_cancelnotification[0] != 0){

											                                    			echo '
											                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
														                                            <a href="#" class="text-danger" 
														                                            	id="RcancelNotation*#*#*'.
														                                            	$tou_id.'*#*#*'.
														                                            	strtoupper($tou_serial).'*#*#*'.
														                                            	$mtka_id.'">
														                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
														                                            	REQUEST FOR CANCELLATION
														                                            </a>
														                                        </div>
														                                        <div class="vr"></div>
														                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title=" Notation: Please take a screenshot and send it to the Viber or Messenger account of your Approval Managing Head so that they can be validated right away. ">
														                                            <a href="#" class="text-info" 
														                                            	id="details*#*#*'.
														                                            	$tou_id.'*#*#*'.
														                                            	strtoupper($tou_serial).'*#*#*'.
														                                            	$mtka_id.'">
														                                            	<i class="ri-fullscreen-line me-1"></i>
														                                           	</a>
														                                        </div>
											                                    			';

											                                    		}else{

												                                    		echo '
												                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.'" class="text-center">
													                                            	<a href="#" class="text-success" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
														                                        </div>
														                                        <div class="vr"></div>
														                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
														                                            <a href="#" class="text-danger" 
														                                            	id="Rcancel*#*#*'.
														                                            	$tou_id.'*#*#*'.
														                                            	ucwords($tuo_category).'*#*#*'.
														                                            	$mtka_id.'">
														                                            	<i class="ri-delete-bin-2-line me-1"></i>
														                                           	</a>
														                                        </div>
														                                        <div class="vr"></div>
														                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
														                                            <a href="#" class="text-info" 
														                                            	id="print*#*#*'.
														                                            	$tou_id.'*#*#*'.
														                                            	ucwords($tuo_category).'*#*#*'.
														                                            	$mtka_id.'">
														                                            	<i class="ri-printer-line align-bottom me-1"></i>
														                                            </a>
														                                        </div>

													                                        ';

													                                    }

											                                    	}

											                                    }


										                                    }
								                                    
								                                	echo '
								                                		</div>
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
									                                            	id="print*#*#*'.
									                                            	$tou_id.'*#*#*'.
									                                            	ucwords($tuo_category).'*#*#*'.
									                                            	$mtka_id.'">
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

			                                }else{

				                            	echo '
				                            		<div class="flex-shrink-0">
					                                    <div class="hstack gap-3">
					                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
					                                            <a href="#" class="text-danger" 
					                                            	id="cancel*#*#*'.
					                                            	$tou_id.'*#*#*'.
					                                            	strtoupper($tou_serial).'*#*#*'.
					                                            	$mtka_id.'*#*#*'.
					                                            	ucwords($mtka_particular).'">
					                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
					                                            	FOR SELF-CANCELLATION
					                                            </a>
					                                        </div>
					                                        <div class="vr"></div>
					                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title=" Notation: Please take a screenshot and send it to the Viber or Messenger account of your Approval Managing Head so that they can be validated right away. ">
					                                            <a href="#" class="text-info" 
					                                            	id="details*#*#*'.
					                                            	$tou_id.'*#*#*'.
					                                            	strtoupper($tou_serial).'*#*#*'.
					                                            	$mtka_id.'*#*#*'.
					                                            	ucwords($mtka_particular).'">
					                                            	<i class="ri-fullscreen-line me-1"></i>
					                                           	</a>
					                                        </div>
					                                        <div class="vr"></div>
					                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
					                                            <a href="#" class="text-info" 
					                                            	id="print*#*#*'.
					                                            	$tou_id.'*#*#*'.
					                                            	ucwords($tuo_category).'*#*#*'.
					                                            	$mtka_id.'*#*#*'.
					                                            	ucwords($mtka_particular).'">
					                                            	<i class="ri-printer-line align-bottom me-1"></i>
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

				}else if($mtka_id == 20){
					// suspension here 
					echo $tkf_taID.' '.$mtka_id.' '.$mtka_particular.'<br/>';

				}else if($mtka_id == 10){
					// tracking slip code here
					$mtkth_attlog 	= 0;
					$timeparticular = "";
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
							$tktr_periodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tktr_periodDate'])));
							$tktr_mtkthID 		= $d_activities['tktr_mtkthID'];
							$tktr_particular 	= htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES);
							$tktr_remark 		= $d_activities['tktr_remark'];
							$tktr_hrmodifiedBy 	= $d_activities['tktr_hrmodifiedBy'];
							$tktr_hrRemarks 	= $d_activities['tktr_hrRemarks'];
							$aprParticular 		= htmlspecialchars_decode($d_activities['tktr_approvedParticular'], ENT_QUOTES);

							$tktr_startTime 	= date('h:iA',strtotime($d_activities['tktr_startTime']));
							$tktr_endTime 		= date('h:iA',strtotime($d_activities['tktr_endTime']));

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
								$timeparticular = ', '.$tktr_startTime;
							}else if($mtkth_attlog == 2){
								$timeparticular = ', '.$tktr_startTime.' - '.$tktr_endTime;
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

							$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$tktr_hrmodifiedBy'";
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

							$trapPeriodStartDate 	= date('M d, Y', strtotime($d_activities['tktr_periodDate']));

							$tktr_approvedRemark 	= $d_activities['tktr_approvedRemark'];
							$tktr_createdAt 		= strtoupper(date("M d, Y h:iA", strtotime($d_activities['tktr_createdAt'])));
							$tktr_approvedAt 		= strtoupper(date("M d, Y h:iA", strtotime($d_activities['tktr_approvedAt'])));
							$tktr_approvedBy 		= $d_activities['tktr_approvedBy'];

							$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$tktr_approvedBy'";
							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									if($d_employee['MName'] === ""){
										$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
									}else{
										$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
									}
									$employeeName 	= str_replace("-", " - ", $employeeName);
								    $employeeName 	= ucwords(strtolower($employeeName));
								    $empnameapproved 	= str_replace(" - ", "-", $employeeName);
									$imgsource 	= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
									if (@getimagesize($imgsource)) {
										$imagesourceapproved = "../../motormate_hrms/".$d_employee['me_imageLink'];
									}else{
										$imagesourceapproved = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}else{
								$employeeName 	= "Error";
								$imagesourceapproved 	= "../../motormate_hrms/dist/img/temp.png";
							}

							$q_cancelnotification 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE 
													ntkarca_taID='$tktr_id' and ntkarca_mtkaID='$mtka_id' and ntkarca_confirmBy=0"; 
							$r_cancelnotification 	= mysqli_query($conhris,$q_cancelnotification) or die(mysql_error());
							$d_cancelnotification 	= mysqli_fetch_row($r_cancelnotification);
					
							if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
								$headercolor = "danger";
							}else{
								$headercolor = "success";
							}

							echo '

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$headercolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>Tracking • '.
			                                    	$mtkth_particular.'
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">'.strtoupper(date('M d, Y h:iA', strtotime($tktr_createdAt))).'</p>
			                                </div>
			                            </div>
			                            ';

			                            echo '
			                            	<p class="text-muted mb-1">Particular: <b class="text-dark">'.
			                            		htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).', '.
			                            		$tktr_periodDate.''.$timeparticular.'</b>
			                            	</p>
			                            ';

			                                
			                           	echo '<div class="d-flex align-items-start">';

			                                if($tktr_remark === "cancelled"){

			                                	echo '
				                                	<div class="flex-shrink-0 avatar-xs me-2">
					                                    <img src="'.$imagesourceHR.'" class="rounded-circle header-profile-user" alt="user-pic">
					                                </div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($EmpNameHR)).'</h5>
					                                    	<div class="flex-shrink-0">
			                                    				<div class="hstack gap-3">';
						                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
						                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> HR-'.strtoupper($tktr_remark).'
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
								                                            	$mtka_id.'">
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

			                                }else if($tktr_remark === "cancelled"){

			                                	echo '
				                                	<div class="flex-shrink-0 avatar-xs me-2">
					                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
					                                </div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
					                                    	<div class="flex-shrink-0">
			                                    				<div class="hstack gap-3">';
						                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
						                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-CANCELLED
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
								                                            	id="print*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	ucwords($mtka_particular).'*#*#*'.
								                                            	$mtka_id.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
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
			                                		<div class="flex-shrink-0 avatar-xs me-2"></div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0"></h5>
					                                    <p class="mb-0 text-'.$headercolor.'"></p>
					                                </div>
					                            ';

				                                if($tktr_approvedRemark != "pending"){

				                                	if($tktr_approvedBy != 0){

					                                	echo '
					                                		<div class="flex-shrink-0">
							                                    <div class="hstack gap-1">

							                                    	<div class="chat-user-img flex-shrink-0 me-2">
										                                <div class="avatar-xs">
																            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($empnameapproved)).'">
																                <img src="'.$imagesourceapproved.'" alt="" class="rounded-circle header-profile-user">
																            </div>
										                                </div>
										                            </div>
									                                <div class="flex-grow-1 text-muted">
									                                    
									                                    <div class="flex-shrink-0">
			                                    							<div class="hstack gap-3">';

									                                    if($tktr_approvedRemark === "disapproved"){

										                                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$aprParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="print*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

										                                }else if($tktr_approvedRemark === "cancelled"){

										                                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$aprParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="print*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

									                                    }else{


										                                    if($trapPeriodEnd < $trapPeriodStartDate){

										                                    	if($d_cancelnotification[0] != 0){

									                                    			echo '
									                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
												                                            <a href="#" class="text-danger" 
												                                            	id="RcancelNotation*#*#*'.
												                                            	$tktr_id.'*#*#*'.
												                                            	strtoupper($tktr_serial).'*#*#*'.
												                                            	$mtka_id.'">
												                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
												                                            	REQUEST FOR CANCELLATION
												                                            </a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title=" Notation: Please take a screenshot and send it to the Viber or Messenger account of your Approval Managing Head so that they can be validated right away. ">
												                                            <a href="#" class="text-info" 
												                                            	id="details*#*#*'.
												                                            	$tktr_id.'*#*#*'.
												                                            	strtoupper($tktr_serial).'*#*#*'.
												                                            	$mtka_id.'">
												                                            	<i class="ri-fullscreen-line me-1"></i>
												                                           	</a>
												                                        </div>
									                                    			';

									                                    		}else{

										                                    		echo '
										                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
											                                            	<a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
												                                            <a href="#" class="text-danger" 
												                                            	id="Rcancel*#*#*'.
												                                            	$tktr_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'">
												                                            	<i class="ri-delete-bin-2-line me-1"></i>
												                                           	</a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
												                                            <a href="#" class="text-info" 
												                                            	id="print*#*#*'.
												                                            	$tktr_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'">
												                                            	<i class="ri-printer-line align-bottom me-1"></i>
												                                            </a>
												                                        </div>
											                                        ';

											                                    }

										                                    }else{

										                                    	if($trapPeriodStartDate < $idPeriodStart || $trapPeriodEnd < $latestDate){

										                                    		echo '
										                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
											                                            	<a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
												                                            <a href="#" class="text-info" 
												                                            id="print*#*#*'.
												                                            	$tktr_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'">
												                                            	<i class="ri-printer-line align-bottom me-1"></i></a>
												                                        </div>
											                                        ';

										                                    	}else{

										                                    		if($d_cancelnotification[0] != 0){

										                                    			echo '
										                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
													                                            <a href="#" class="text-danger" 
													                                            	id="RcancelNotation*#*#*'.
													                                            	$tktr_id.'*#*#*'.
													                                            	strtoupper($tktr_serial).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
													                                            	REQUEST FOR CANCELLATION
													                                            </a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title=" Notation: Please take a screenshot and send it to the Viber or Messenger account of your Approval Managing Head so that they can be validated right away. ">
													                                            <a href="#" class="text-info" 
													                                            	id="details*#*#*'.
													                                            	$tktr_id.'*#*#*'.
													                                            	strtoupper($tktr_serial).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-fullscreen-line me-1"></i>
													                                           	</a>
													                                        </div>
										                                    			';

										                                    		}else{


											                                    		echo '
											                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
												                                            	<a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
													                                            <a href="#" class="text-danger" 
													                                            	id="Rcancel*#*#*'.
													                                            	$tktr_id.'*#*#*'.
													                                            	ucwords($mtka_particular).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-delete-bin-2-line me-1"></i>
													                                           	</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
													                                            <a href="#" class="text-info" 
													                                            	id="print*#*#*'.
													                                            	$tktr_id.'*#*#*'.
													                                            	ucwords($mtka_particular).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-printer-line align-bottom me-1"></i>
													                                            </a>
													                                        </div>
												                                        ';

												                                    }

										                                    	}

										                                    }


									                                    }
									                                    
									                                	echo '</div>
			                                							</div>
			                                						</div>
							                                    </div>
							                                </div>
							                            ';

					                                }else{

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
										                                            id="print*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i></a>
										                                        </div>
										                                    </div>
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
						                                            <a href="#" class="text-danger" 
						                                            	id="cancel*#*#*'.
						                                            	$tktr_id.'*#*#*'.
						                                            	strtoupper($tktr_serial).'*#*#*'.
						                                            	$mtka_id.'*#*#*'.
					                                            		ucwords($mtka_particular).'">
						                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
						                                            	FOR SELF-CANCELLATION
						                                            </a>
						                                        </div>
						                                        <div class="vr"></div>
						                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title=" Notation: Please take a screenshot and send it to the Viber or Messenger account of your Approval Managing Head so that they can be validated right away. ">
						                                            <a href="#" class="text-info" 
						                                            	id="details*#*#*'.
						                                            	$tktr_id.'*#*#*'.
						                                            	strtoupper($tktr_serial).'*#*#*'.
						                                            	$mtka_id.'*#*#*'.
					                                            		ucwords($mtka_particular).'">
						                                            	<i class="ri-fullscreen-line me-1"></i>
						                                           	</a>
						                                        </div>
						                                        <div class="vr"></div>
						                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
						                                            <a href="#" class="text-info" 
						                                            	id="print*#*#*'.
						                                            	$tktr_id.'*#*#*'.
						                                            	ucwords($mtka_particular).'*#*#*'.
						                                            	$mtka_id.'*#*#*'.
					                                            		ucwords($mtka_particular).'">
						                                            	<i class="ri-printer-line align-bottom me-1"></i>
						                                           	</a>
						                                        </div>
						                                    </div>
						                                </div>
						                            ';

				                                }

				                            }
				                            	
				                                
			                            echo '
			                            </div>
			                        </div>
			                    </li>

							';


						}

					}


				}else{
					// all leave filing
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

							$aprRemarks 	= $d_activities['ta_approvedRemark'];
							$aprParticular 	= $d_activities['ta_approvedParticular'];
							$ta_approvedAt 	= strtoupper(date("M d, Y h:iA", strtotime($d_activities['ta_approvedAt'])));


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
								$numofdays = "HALF DAY";
							}else if($d_activities['ta_periodDays'] == 1){
								$numofdays = $d_activities['ta_periodDays'].' DAY';
							}else{
								$numofdays = $d_activities['ta_periodDays'].' DAYS';
							}

							if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){

			                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])))
			                					.', '.$numofdays;

			                }else{

			                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])))
			                					.' • '.strtoupper(date("M d, Y", strtotime($d_activities['ta_periodEnd'])))
			                					.', '.$numofdays;
			                }

			                $trapPeriodStartDate 	= date('Y-m-d', strtotime($d_activities['ta_periodStart']));

			                $q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$ta_approvedBy'";
							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									if($d_employee['MName'] === ""){
										$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
									}else{
										$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
									}
									$employeeName 	= str_replace("-", " - ", $employeeName);
								    $employeeName 	= ucwords(strtolower($employeeName));
								    $empnameapproved 	= str_replace(" - ", "-", $employeeName);
									$imgsource 	= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
									if (@getimagesize($imgsource)) {
										$imagesourceapproved = "../../motormate_hrms/".$d_employee['me_imageLink'];
									}else{
										$imagesourceapproved = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}else{
								$employeeName 	= "Error";
								$imagesourceapproved 	= "../../motormate_hrms/dist/img/temp.png";
							}

			                // $q_empAprID = "SELECT * FROM masterfile_employee WHERE me_appID='$ta_approvedBy'";
							// $r_empAprID = mysqli_query($conhris,$q_empAprID) or die(mysql_error());
							// $d_empAprID = mysqli_num_rows($r_empAprID);
							// if($d_empAprID > 0 ){
							// 	while($d_empAprID = mysqli_fetch_assoc($r_empAprID)) {

							// 		$empnameapproved 	= $d_empAprID['FName'].' '.$d_empAprID['LName'];
							// 		if($d_empAprID['CallSign'] === '*'){
							// 			$CallSign 	= '';
							// 		}else{
							// 			$CallSign 	= ' ('.strtoupper($d_empAprID['CallSign']).')';
							// 		}

							// 		$src = "http://127.0.0.1/motormate_hrms/".$d_empAprID['me_imageLink'];
							// 		if (@getimagesize($src)) {
							// 			$imagesourceapproved = "../../motormate_hrms/".$d_empAprID['me_imageLink'];
							// 		}else{
							// 			$imagesourceapproved = "../../motormate_hrms/dist/img/temp.png";
							// 		}

							// 	}
							// }

							$q_cancelnotification 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE 
													ntkarca_taID='$ta_id' and ntkarca_mtkaID='$mtka_id' and ntkarca_confirmBy=0"; 
							$r_cancelnotification 	= mysqli_query($conhris,$q_cancelnotification) or die(mysql_error());
							$d_cancelnotification 	= mysqli_fetch_row($r_cancelnotification);

							echo '

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$headercolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.
			                                    	ucwords($mtka_particular).' '.$idPeriodStart.' '.$trapPeriodEnd.' '.$latestDate.' '.$tperiodend.'
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">Filed : '.
			                                    	strtoupper(date('M d, Y h:iA', strtotime($d_activities['ta_createdAt']))).'
			                                    </p>
			                                </div>
			                            </div>';

			                            echo '
			                            	<p class="text-muted mb-1">Particular: <b class="text-dark">'.
			                            		htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES).', '.$idPeriodDate.'</b>
			                            	</p>
			                            ';

			                            $q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
			                            				ntkarca_taID='$ta_id' and ntkarca_mtkaID='$mtka_id' limit 0,1";
										$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
										$d_notification = mysqli_num_rows($r_notification);
										if($d_notification > 0 ){
											while($d_notification = mysqli_fetch_assoc($r_notification)) {

												$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
												$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
												$ntkarca_createdAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_notification['ntkarca_createdAt'])));

													echo '<p class="text-danger mb-2">Reason: '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'</p>';

													$q_notificationEmployee = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE 
						                            						ntkae_empID='$EmpID' and ntkae_taID='$ta_id' and ntkae_mtkaID='$mtka_id' 
						                            						and ntkae_notation='RCancel'";
													$r_notificationEmployee = mysqli_query($conhris,$q_notificationEmployee) or die(mysql_error());
													$d_notificationEmployee = mysqli_num_rows($r_notificationEmployee);
													if($d_notificationEmployee > 0 ){
														while($d_notificationEmployee = mysqli_fetch_assoc($r_notificationEmployee)) {
															$ntkae_createdAt = strtoupper(date('M d, Y h:iA', strtotime($d_notificationEmployee['ntkae_createdAt'])));
															$ntkae_particular = htmlspecialchars_decode($d_notificationEmployee['ntkae_particular'], ENT_QUOTES).', Last '.$ntkae_createdAt;
															echo '<p class="text-success mb-1">Notation: '.$ntkae_particular.'</p>';

														}
													}else{


														echo '<p class="text-info mb-1">Notation: Waiting for Approval</p>';
													}

												// }

											}
										}

			                            echo '<div class="d-flex align-items-start">';
			                                
			                                
			                                if($ta_remark === "cancelled"){

			                                	echo '
			                                		<div class="flex-shrink-0 avatar-xs me-2">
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
								                                            	id="print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($mtka_particular).'*#*#*'.
								                                            	$mtka_id.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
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

			                                		<div class="flex-shrink-0 avatar-xs me-2"></div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0"></h5>
					                                    <p class="mb-0 text-'.$headercolor.'"></p>
					                                </div>
					                            ';

				                                if($aprRemarks != "pending"){
				                                	// <h5 class="fs-md mb-0">'.ucwords(strtolower($empnameapproved)).'</h5>
				                                	if($ta_approvedBy != 0){

					                                	echo '
					                                		<div class="flex-shrink-0">
							                                    <div class="hstack gap-1">
									                                <div class="chat-user-img flex-shrink-0 me-2">
										                                <div class="avatar-xs">
																            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($empnameapproved)).'">
																                <img src="'.$imagesourceapproved.'" alt="" class="rounded-circle header-profile-user">
																            </div>
										                                </div>
										                            </div>
									                                <div class="flex-grow-1 text-muted">
									                                    
									                                    <div class="flex-shrink-0">
			                                    							<div class="hstack gap-3">';

									                                    if($aprRemarks === "disapproved"){
													                        
														                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$aprParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.strtoupper($aprRemarks).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="print*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

										                                }else if($aprRemarks === "cancelled"){
													                        
														                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$aprParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($aprRemarks).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="print*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

									                                    }else{

									                                    	
									                                    	if($trapPeriodEnd < $trapPeriodStartDate){

									                                    		if($d_cancelnotification[0] != 0){

									                                    			echo '
									                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
												                                            <a href="#" class="text-danger" 
												                                            	id="RcancelNotation*#*#*'.
												                                            	$ta_id.'*#*#*'.
												                                            	strtoupper($ta_serial).'*#*#*'.
												                                            	$mtka_id.'">
												                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
												                                            	REQUEST FOR CANCELLATION
												                                            </a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title=" Notation: Please take a screenshot and send it to the Viber or Messenger account of your Approval Managing Head so that they can be validated right away. ">
												                                            <a href="#" class="text-info" 
												                                            	id="details*#*#*'.
												                                            	$ta_id.'*#*#*'.
												                                            	strtoupper($ta_serial).'*#*#*'.
												                                            	$mtka_id.'">
												                                            	<i class="ri-fullscreen-line me-1"></i>
												                                           	</a>
												                                        </div>
									                                    			';

									                                    		}else{

										                                    		echo '
										                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
											                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($aprRemarks).'</a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
												                                            <a href="#" class="text-danger" 
												                                            	id="Rcancel*#*#*'.
												                                            	$ta_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'">
												                                            	<i class="ri-delete-bin-2-line me-1"></i>
												                                           	</a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
												                                            <a href="#" class="text-info" 
												                                            	id="print*#*#*'.
												                                            	$ta_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'">
												                                            	<i class="ri-printer-line align-bottom me-1"></i>
												                                            </a>
												                                        </div>
											                                        ';

											                                    }

									                                    	}else{

									                                    		if($trapPeriodStartDate < $idPeriodStart || $trapPeriodEnd < $latestDate){

									                                    			echo '
										                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
											                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($aprRemarks).'
											                                            	</a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
												                                            <a href="#" class="text-info" 
												                                            	id="print*#*#*'.
												                                            	$ta_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'">
												                                            	<i class="ri-printer-line align-bottom me-1"></i>
												                                           	</a>
												                                        </div>
											                                        ';

									                                    		}else{


								                                    				if($d_cancelnotification[0] != 0){

										                                    			echo '
										                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
													                                            <a href="#" class="text-danger" 
													                                            	id="RcancelNotation*#*#*'.
													                                            	$ta_id.'*#*#*'.
													                                            	strtoupper($ta_serial).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
													                                            	REQUEST FOR CANCELLATION
													                                            </a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title=" Notation: Please take a screenshot and send it to the Viber or Messenger account of your Approval Managing Head so that they can be validated right away. ">
													                                            <a href="#" class="text-info" 
													                                            	id="details*#*#*'.
													                                            	$ta_id.'*#*#*'.
													                                            	strtoupper($ta_serial).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-fullscreen-line me-1"></i>
													                                           	</a>
													                                        </div>
										                                    			';

										                                    		}else{

											                                    		echo '
											                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
												                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($aprRemarks).'</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request for Cancellation">
													                                            <a href="#" class="text-danger" 
													                                            	id="Rcancel*#*#*'.
													                                            	$ta_id.'*#*#*'.
													                                            	ucwords($mtka_particular).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-delete-bin-2-line me-1"></i>
													                                           	</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
													                                            <a href="#" class="text-info" 
													                                            	id="print*#*#*'.
													                                            	$ta_id.'*#*#*'.
													                                            	ucwords($mtka_particular).'*#*#*'.
													                                            	$mtka_id.'">
													                                            	<i class="ri-printer-line align-bottom me-1"></i>
													                                            </a>
													                                        </div>
												                                        ';

												                                    }
										                                    			

									                                    		}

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
									                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($aprRemarks).'</a>
										                                        </div>
			                                    								<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            id="print*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i></a>
										                                        </div>
										                                    </div>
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
						                                            <a href="#" class="text-danger" 
						                                            	id="cancel*#*#*'.
						                                            	$ta_id.'*#*#*'.
						                                            	strtoupper($ta_serial).'*#*#*'.
						                                            	$mtka_id.'*#*#*'.
					                                            		ucwords($mtka_particular).'">
						                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
						                                            	FOR SELF-CANCELLATION
						                                            </a>
						                                        </div>
						                                        <div class="vr"></div>
						                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title=" Notation: Please take a screenshot and send it to the Viber or Messenger account of your Approval Managing Head so that they can be validated right away. ">
						                                            <a href="#" class="text-info" 
						                                            	id="details*#*#*'.
						                                            	$ta_id.'*#*#*'.
						                                            	strtoupper($ta_serial).'*#*#*'.
						                                            	$mtka_id.'*#*#*'.
					                                            		ucwords($mtka_particular).'">
						                                            	<i class="ri-fullscreen-line me-1"></i>
						                                           	</a>
						                                        </div>
						                                        <div class="vr"></div>
						                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
						                                            <a href="#" class="text-info" 
						                                            	id="print*#*#*'.
						                                            	$ta_id.'*#*#*'.
						                                            	ucwords($mtka_particular).'*#*#*'.
						                                            	$mtka_id.'*#*#*'.
					                                            		ucwords($mtka_particular).'">
						                                            	<i class="ri-printer-line align-bottom me-1"></i>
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




				}

			}
			
		}else{

			echo '
				<li class="list-group-item border-top border-dashed">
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

				$me_empsID 		= $d_employee['me_empsID'];

				$q_empStatus 	= "SELECT * FROM employmentstatus WHERE emps_id='$me_empsID'";
				$r_empStatus 	= mysqli_query($conhris,$q_empStatus) or die(mysql_error());
				$d_empStatus 	= mysqli_num_rows($r_empStatus);
				if($d_empStatus > 0 ){
					while($d_empStatus = mysqli_fetch_assoc($r_empStatus)) {

						$emps_mesID = $d_empStatus['emps_mesID'];
						if($emps_mesID == 1){
							// $emps_periodEnd 	= date('Y');
							$todaysDate 	= date('Y-m-d');
							$lastyerenddate = date('Y-m-d', strtotime(date('Y').'-12-01'));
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
		$EmpID 			= $_POST['EmpID'];
		$me_appID 		= $_POST['me_appID'];
		$YearSelect 	= $_POST['YearSelect'];
		
		$idRemaining	= number_format($_POST['idRemainingActivities'],1);
		$idBirthday		= number_format($_POST['idRemainingBirthday'],1);
		$idAnniversary	= number_format($_POST['idRemainingAnniversary'],1);
		$idSoloparent	= number_format($_POST['idRemaining_soloparent'],1);

		$q_splcount 	= "SELECT COUNT(*) FROM timekeepingsoloparentrenewal WHERE tspr_appID='$me_appID' and tspr_year='$YearSelect'"; 
		$r_splcount 	= mysqli_query($conhris,$q_splcount) or die(mysql_error());
		$d_splcount 	= mysqli_fetch_row($r_splcount);

		if($d_splcount[0] != 0){

			$q_soloparent 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE ta_mtkaCode IN ('spl') and 
							ta_approvedRemark='approved' and ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
			$r_soloparent 	= mysqli_query($conhris,$q_soloparent) or die(mysql_error());
			$d_soloparent 	= mysqli_fetch_row($r_soloparent);
			if(empty($d_soloparent[0])){

				$current_soloparent = 7;
				$unused_soloparent 	= 7;

			}else{

				$current_soloparent = 7 - $d_soloparent[0];
				$unused_soloparent 	= $d_soloparent[0];
				
			}

		}else{

			$current_soloparent = 0;
			$unused_soloparent 	= 0;

		}
	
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
									mtka_status='active' and mtka_id NOT IN (10,20,21,22) order by mtka_particular asc";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {

					$mtka_id 			= $d_timekeepingActivities['mtka_id'];
					$mtka_code 			= $d_timekeepingActivities['mtka_code'];
					$mtka_type 			= $d_timekeepingActivities['mtka_type'];
					$mtka_particular 	= strtoupper($d_timekeepingActivities['mtka_particular']);
					$mtka_numdays 		= $d_timekeepingActivities['mtka_numdays'];

					if($d_timekeepingActivities['mtka_privileges'] === "hrisall"){

						if($idRemaining < 0 && $mtka_code === "sick" || 
							$idRemaining < 0 && $mtka_code === "vacation" || 
							$idRemaining < 0 && $mtka_code === "leavecredit" || 
							$idRemaining < 0 && $mtka_code === "emergency"){

						}else if($unused_soloparent < 0 && $mtka_code === "spl"){

						}else if($current_soloparent == 0 && $mtka_code === "spl"){

						}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
							$idAnniversary === "1.0" && $mtka_code === "anniversary"){

						}else{

							if($mtka_id == 4 || $mtka_id == 5){
								if($idBirthday === "0.0" || $idAnniversary === "0.0"){
									if($mtka_id == 4 || $mtka_id == 5){
										if($tdaysinservice >= 334){
											echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'*+*+*'.$mtka_numdays.'">'.$mtka_particular.'</option>';
										}
									}
								}
							}else{
								echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'*+*+*'.$mtka_numdays.'">'.$mtka_particular.'</option>';
							}
							
						}
							
					}else if($d_timekeepingActivities['mtka_privileges'] === "hriswomen"){

						echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'*+*+*'.$mtka_numdays.'">'.$mtka_particular.'</option>';

					}

				}
			}

		}else if($me_gender === "Male" && $getCivilStatus === "Married"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hrismenmarried') 
									and mtka_status='active' and mtka_id NOT IN (10,20,21,22) order by mtka_particular asc";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					
					$mtka_id 			= $d_timekeepingActivities['mtka_id'];
					$mtka_code 			= $d_timekeepingActivities['mtka_code'];
					$mtka_type 			= $d_timekeepingActivities['mtka_type'];
					$mtka_particular 	= strtoupper($d_timekeepingActivities['mtka_particular']);
					$mtka_numdays 		= $d_timekeepingActivities['mtka_numdays'];

					if($d_timekeepingActivities['mtka_privileges'] === "hrisall"){

						if($idRemaining < 0 && $mtka_code === "sick" || 
							$idRemaining < 0 && $mtka_code === "vacation" || 
							$idRemaining < 0 && $mtka_code === "leavecredit" || 
							$idRemaining < 0 && $mtka_code === "emergency"){

						}else if($unused_soloparent < 0 && $mtka_code === "spl"){

						}else if($current_soloparent == 0 && $mtka_code === "spl"){

						}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
							$idAnniversary === "1.0" && $mtka_code === "anniversary"){

						}else{

							if($mtka_id == 4 || $mtka_id == 5){
								if($idBirthday === "0.0" || $idAnniversary === "0.0"){
									if($mtka_id == 4 || $mtka_id == 5){
										if($tdaysinservice >= 334){
											echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'*+*+*'.$mtka_numdays.'">'.$mtka_particular.'</option>';
										}
									}
								}
							}else{
								echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'*+*+*'.$mtka_numdays.'">'.$mtka_particular.'</option>';
							}
							// echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';
						}
							
					}else if($d_timekeepingActivities['mtka_privileges'] === "hrismenmarried"){

						echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'*+*+*'.$mtka_numdays.'">'.$mtka_particular.'</option>';

					}
				}
			}

		}else if($me_gender === "Male" || $me_gender === "LGBT"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall') and 
									mtka_status='active' and mtka_id NOT IN (10,20,21,22) order by mtka_particular asc";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					
					$mtka_id 			= $d_timekeepingActivities['mtka_id'];
					$mtka_code 			= $d_timekeepingActivities['mtka_code'];
					$mtka_type 			= $d_timekeepingActivities['mtka_type'];
					$mtka_particular 	= strtoupper($d_timekeepingActivities['mtka_particular']);
					$mtka_numdays 		= $d_timekeepingActivities['mtka_numdays'];

					if($d_timekeepingActivities['mtka_privileges'] === "hrisall"){

						if($idRemaining < 0 && $mtka_code === "sick" || 
							$idRemaining < 0 && $mtka_code === "vacation" || 
							$idRemaining < 0 && $mtka_code === "leavecredit" || 
							$idRemaining < 0 && $mtka_code === "emergency"){

						}else if($unused_soloparent < 0 && $mtka_code === "spl"){

						}else if($current_soloparent == 0 && $mtka_code === "spl"){
							
						}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
							$idAnniversary === "1.0" && $mtka_code === "anniversary"){

						}else{
							if($mtka_id == 4 || $mtka_id == 5){
								if($idBirthday === "0.0" || $idAnniversary === "0.0"){
									if($mtka_id == 4 || $mtka_id == 5){
										if($tdaysinservice >= 334){
											echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'*+*+*'.$mtka_numdays.'">'.$mtka_particular.'</option>';
										}
									}
								}
							}else{
								echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'*+*+*'.$mtka_numdays.'">'.$mtka_particular.'</option>';
							}
							// echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';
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

	if($master_key === 'idConfirmationActivitySave'){

		$ta_id 				= $_POST['ta_id'];
		$idEmpID 			= $_POST['idEmpID'];
		$ta_periodStart 	= date('Y-m-d', strtotime($_POST['ta_periodStart']));
		$ta_periodEnd 		= date('Y-m-d', strtotime($_POST['ta_periodEnd']));
		$ta_periodDays 		= $_POST['ta_periodDays'];
		$ta_particular 		= htmlspecialchars($_POST['ta_particular'], ENT_QUOTES);
		$ta_address 		= htmlspecialchars($_POST['ta_address'], ENT_QUOTES);
		$ta_mtkaCode 		= $_POST['ta_mtkaCode'];
		$ta_mtkaID 			= $_POST['ta_mtkaID'];
		$ta_remark 			= $_POST['ta_remark'];
		$epos_headmposID 	= $_POST['epos_headmposID'];
		$epos_deputymposID 	= $_POST['epos_deputymposID'];
		$branch_id 			= $_POST['branch_id'];
		$company_id 		= $_POST['company_id'];

		// $ta_approvedBy 	= $_POST['ta_approvedBy'];
		// $ta_mtkrID 		= $_POST['ta_mtkrID'];
		// $hr_remark 		= $_POST['hr_remark'];
		// $hr_particular 	= htmlspecialchars($_POST['hr_particular'], ENT_QUOTES);
		$ta_serial 			= 'ta'.substr(uniqid(), 5, 8);

		if($ta_id == 0){

			$q_tactivitiesCount = "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_empID='$idEmpID' and ta_mtkaID='$ta_mtkaID' and 
								ta_periodStart='$ta_periodStart' and ta_periodEnd='$ta_periodEnd' and ta_approvedRemark IN ('pending','approved')";
			$r_tactivitiesCount = mysqli_query($conhris,$q_tactivitiesCount) or die(mysql_error());
			$d_tactivitiesCount = mysqli_fetch_row($r_tactivitiesCount);

			if($d_tactivitiesCount[0] == 0){

				$q_tactivities 	= "INSERT INTO timekeepingactivities VALUES(null,'$ta_serial','0',
								'$idEmpID','$ta_periodStart','$ta_periodEnd','$ta_periodDays',
								'$ta_particular','$ta_address','0','$ta_mtkaID',
								'$ta_mtkaCode','$ta_remark','$idEmpID','$datenow','pending','','0',
								'0000-00-00 00:00:00','','pending','0','0000-00-00 00:00:00')";
				$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
				$ntka_taID 		= mysqli_insert_id($conhris);

				$q_tkfiling = "INSERT INTO timekeepingfiling VALUES(null,'$ta_serial','$idEmpID',
							'$ntka_taID','$ta_mtkaID','$ta_periodStart','$ta_periodEnd','$idEmpID','$datenow')";
				$r_tkfiling = mysqli_query($conhris,$q_tkfiling) or die(mysql_error());

				if($epos_headmposID != 0){
					$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
					$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial',
									'$ntka_taID','$ta_mtkaID','$epos_headmposID','$company_id','$branch_id',
									'0','0000-00-00 00:00:00','0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
					$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				}

				if($epos_deputymposID != 0){
					$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
					$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial',
									'$ntka_taID','$ta_mtkaID','$epos_deputymposID','$company_id','$branch_id',
									'0','0000-00-00 00:00:00','0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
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

			$q_notification = "UPDATE notification_timekeepingactivities SET ntka_mtkaID='$ta_mtkaID', ntka_compID='$company_id', 
							ntka_branchID='$branch_id' WHERE ntka_taID='$ta_id'";
			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idCancelConfirmationEvent'){

		$idCancel_ActivityID 	= $_POST["idCancelConfirmationID"];
		$idCancel_mtkaID 		= $_POST["idCancelConfirmation_mtkaID"];

		if($idCancel_mtkaID == 21 || $idCancel_mtkaID == 22){

			$q_cntactivities 	= "SELECT COUNT(*) FROM timekeepingoverundertime WHERE tou_id='$idCancel_ActivityID' 
								and tuo_approvedRemark='approved'"; 
			$r_cntactivities 	= mysqli_query($conhris,$q_cntactivities) or die(mysql_error());
			$d_cntactivities 	= mysqli_fetch_row($r_cntactivities);

			if($d_cntactivities[0] == 0){
				$q_activities  	= "UPDATE timekeepingoverundertime SET tuo_remark='cancelled', tuo_approvedRemark='cancelled' 
								WHERE tou_id='$idCancel_ActivityID'";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

				$q_notification = "UPDATE notification_timekeepingactivities SET ntka_clickBy='$hris_EmpID', ntka_clickAt='$datenowtime', 
								ntka_confirmBy='$hris_EmpID', ntka_confirmAt='$datenowtime' WHERE ntka_taID='$idCancel_ActivityID' and 
								ntka_mtkaID='$idCancel_mtkaID'";
				$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				echo "success";
			}else{
				echo "approved";
			}

		}else if($idCancel_mtkaID == 20){

		}else if($idCancel_mtkaID == 10){

			$q_cntactivities 	= "SELECT COUNT(*) FROM timekeepingtracking WHERE tktr_id='$idCancel_ActivityID' 
								and tktr_approvedRemark='approved'"; 
			$r_cntactivities 	= mysqli_query($conhris,$q_cntactivities) or die(mysql_error());
			$d_cntactivities 	= mysqli_fetch_row($r_cntactivities);

			if($d_cntactivities[0] == 0){
				$q_activities  	= "UPDATE timekeepingtracking SET tktr_remark='cancelled', tktr_approvedRemark='cancelled' 
								WHERE tktr_id='$idCancel_ActivityID'";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

				$q_notification = "UPDATE notification_timekeepingactivities SET ntka_clickBy='$hris_EmpID', ntka_clickAt='$datenowtime', 
								ntka_confirmBy='$hris_EmpID', ntka_confirmAt='$datenowtime' WHERE ntka_taID='$idCancel_ActivityID' and 
								ntka_mtkaID='$idCancel_mtkaID'";
				$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				echo "success";
			}else{
				echo "approved";
			}

		}else{

			$q_cntactivities 	= "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_id='$idCancel_ActivityID' 
								and ta_approvedRemark='approved'"; 
			$r_cntactivities 	= mysqli_query($conhris,$q_cntactivities) or die(mysql_error());
			$d_cntactivities 	= mysqli_fetch_row($r_cntactivities);

			if($d_cntactivities[0] == 0){
				$q_activities  	= "UPDATE timekeepingactivities SET ta_remark='cancelled', ta_approvedRemark='cancelled' 
								WHERE ta_id='$idCancel_ActivityID'";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

				$q_notification = "UPDATE notification_timekeepingactivities SET ntka_clickBy='$hris_EmpID', ntka_clickAt='$datenowtime', 
								ntka_confirmBy='$hris_EmpID', ntka_confirmAt='$datenowtime' WHERE ntka_taID='$idCancel_ActivityID' and 
								ntka_mtkaID='$idCancel_mtkaID'";
				$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				echo "success";
			}else{
				echo "approved";
			}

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
					$mtka_id.'*+*+*'.
					$ta_remark;
					// $mtka_particular;


			}
		}


	}

	// Undertime and Overtime Information here


	if($master_key === 'periodtimeconsume'){

		date_default_timezone_set("Asia/Manila");
		$tuo_periodStartDate 	= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodStartDate"])));
		$tuo_periodStartTime 	= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodStartTime"])));
		$tuo_periodEndTime 		= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodEndTime"])));

		$datetime_1 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
		$datetime_2 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodEndTime));
		 
		$start_datetime 	= new DateTime($datetime_1); 
		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
		echo number_format($tempTotalConsume,2);

	}

	// original code
	// if($master_key === 'periodtimeconsume'){

	// 	date_default_timezone_set("Asia/Manila");
		
	// 	// $tuo_breakDeduction 	= $_POST["tuo_breakDeduction"];
	// 	$tuo_periodStartDate 	= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodStartDate"])));
	// 	$tuo_periodStartTime 	= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodStartTime"])));
	// 	$tuo_periodEndDate 		= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodEndDate"])));
	// 	$tuo_periodEndTime 		= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodEndTime"])));

	// 	$datetime_1 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
	// 	$datetime_2 = date('Y-m-d H:i:s', strtotime($tuo_periodEndDate.' '.$tuo_periodEndTime));
		 
	// 	$start_datetime 	= new DateTime($datetime_1); 
	// 	$diff 				= $start_datetime->diff(new DateTime($datetime_2));
	// 	$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
	// 	// $FinalTotalConsume 	= $tempTotalConsume - $tuo_breakDeduction;

	// 	// if($datetime_1 > $datetime_2){
	// 	// 	echo 0;
	// 	// }else{
	// 		echo number_format($tempTotalConsume,2);
	// 	// }

	// }


	if($master_key === 'idConfirmationUTOEvent'){

		$tou_id 				= $_POST['tou_id'];
		$idEmpID 				= $_POST['idEmpID'];
		$tuo_particular 		= htmlspecialchars($_POST['tuo_particular'], ENT_QUOTES);
		$tuo_categoryEventName 	= $_POST['tuo_categoryEventName'];
		$tkf_mtkaID 			= $_POST['tuo_categoryID'];
		$tuo_categoryCode 		= $_POST['tuo_categoryCode'];
		$tuo_remark 			= $_POST['tuo_remark'];
		$tuo_periodStartDate 	= date('Y-m-d', strtotime($_POST['tuo_periodStartDate']));
		$tuo_periodEndDate 		= date('Y-m-d', strtotime($_POST['tuo_periodStartDate']));
		// $tuo_periodEndDate 		= date('Y-m-d', strtotime($_POST['tuo_periodEndDate']));
		$tuo_periodStartTime 	= date('H:i:s', strtotime($_POST['tuo_periodStartTime']));
		$tuo_periodEndTime 		= date('H:i:s', strtotime($_POST['tuo_periodEndTime']));
		$tuo_consume 			= number_format($_POST['tuo_consume'],2);
		$tou_serial 			= 'tou'.substr(uniqid(), 5, 8);
		$epos_headmposID 		= $_POST['epos_headmposID'];
		$epos_deputymposID 		= $_POST['epos_deputymposID'];
		$branch_id 				= $_POST['branch_id'];
		$company_id 			= $_POST['company_id'];

		



		// echo $tou_id.' • '.$idEmpID.' • '.$tuo_particular.' • '.$tuo_categoryEventName.' • '.$tuo_categoryID.' • '.$tuo_categoryCode.' • '.$tuo_postedRemark.' • '.$tuo_periodStartDate.' • '.$tuo_periodEndDate.' • '.$tuo_periodStartTime.' • '.$tuo_periodEndTime.' • '.$tuo_consume.' • '.$tuo_breakDeduction.' • '.$tuo_approvedBy.' • '.$tuo_postedNotation.' • '.$tou_serial.' • '.$datenow.' • '.$hris_EmpID;

		$datetime_1 		= date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
		$datetime_2 		= date('Y-m-d H:i:s', strtotime($tuo_periodEndDate.' '.$tuo_periodEndTime));
		$start_datetime 	= new DateTime($datetime_1); 
		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
		$FinalTotalConsume 	= $tempTotalConsume;
		$tuo_consume 		= number_format($FinalTotalConsume,2);

		if($tou_id == 0){

			$q_tactivitiesCount = "SELECT COUNT(*) FROM timekeepingoverundertime WHERE tou_empID='$idEmpID' 
								and tuo_periodStartDate='$tuo_periodStartDate' and tuo_periodEndDate='$tuo_periodEndDate' and 
								tuo_periodStartTime='$tuo_periodStartTime' and tuo_periodEndTime='$tuo_periodEndTime' and 
								tuo_approvedRemark IN ('pending','approved')"; 
			$r_tactivitiesCount = mysqli_query($conhris,$q_tactivitiesCount) or die(mysql_error());
			$d_tactivitiesCount = mysqli_fetch_row($r_tactivitiesCount);

			if($d_tactivitiesCount[0] == 0){

				$q_tactivities 	= "INSERT INTO timekeepingoverundertime VALUES(null,'$tou_serial','$idEmpID','$tuo_particular',
								'$tuo_periodStartDate','$tuo_periodEndDate','$tuo_periodStartTime','$tuo_periodEndTime',
								'$tuo_consume','0','$tuo_remark','$tuo_categoryCode','$idEmpID','$datenow','','pending',
								'0','0000-00-00 00:00:00','','pending','0','0000-00-00 00:00:00')";
				$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
				$tkf_taID 		= mysqli_insert_id($conhris);

				$q_tkfiling = "INSERT INTO timekeepingfiling VALUES(null,'$tou_serial','$idEmpID',
							'$tkf_taID','$tkf_mtkaID','$tuo_periodStartDate','$tuo_periodEndDate','$idEmpID','$datenow')";
				$r_tkfiling = mysqli_query($conhris,$q_tkfiling) or die(mysql_error());

				if($epos_headmposID != 0){
					$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
					$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial',
									'$tkf_taID','$tkf_mtkaID','$epos_headmposID','$company_id','$branch_id',
									'0','0000-00-00 00:00:00','0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
					$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				}

				if($epos_deputymposID != 0){
					$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
					$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial',
									'$tkf_taID','$tkf_mtkaID','$epos_deputymposID','$company_id','$branch_id',
									'0','0000-00-00 00:00:00','0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
					$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				}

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
				$tuo_periodEndDate 		= date("d M, Y", strtotime($d_activities['tuo_periodStartDate']));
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
					$tuo_periodStartDate.'*+*+*'.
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

	// if($master_key === 'periodtimeconsume'){

	// 	date_default_timezone_set("Asia/Manila");
	// 	$tuo_periodStartDate 	= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodStartDate"])));
	// 	$tuo_periodStartTime 	= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodStartTime"])));
	// 	$tuo_periodEndTime 		= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodEndTime"])));

	// 	$datetime_1 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
	// 	$datetime_2 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodEndTime));
		 
	// 	$start_datetime 	= new DateTime($datetime_1); 
	// 	$diff 				= $start_datetime->diff(new DateTime($datetime_2));
	// 	$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
	// 	echo number_format($tempTotalConsume,2);

	// }


	if($master_key === 'two_periodTotal'){

		date_default_timezone_set("Asia/Manila");
		$tktr_periodDate 		= strtoupper(date('Y-m-d', strtotime($_POST["tktr_periodDate"])));
		$two_startperiodTime 	= strtoupper(date('H:i:s', strtotime($_POST["two_startperiodTime"])));
		$two_endperiodTime 		= strtoupper(date('H:i:s', strtotime($_POST["two_endperiodTime"])));

		$datetime_1 = date('Y-m-d H:i:s', strtotime($tktr_periodDate.' '.$two_startperiodTime));
		$datetime_2 = date('Y-m-d H:i:s', strtotime($tktr_periodDate.' '.$two_endperiodTime));
		 
		$start_datetime 	= new DateTime($datetime_1); 
		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
		echo number_format($tempTotalConsume,2);

	}

	if($master_key === 'idConfirmationTrackingEvent'){

		$tktr_id 			= $_POST['tktr_id'];
		$tktr_empID 		= $_POST['idEmpID'];
		$tktr_periodDate 	= date('Y-m-d', strtotime($_POST['tktr_periodDate']));
		$tktr_mtkthID 		= $_POST['tktr_mtkthID'];
		$tktr_particular 	= htmlspecialchars($_POST['tktr_particular'], ENT_QUOTES);
		$tktr_startTime 	= date('H:i:s', strtotime($_POST['tktr_startTime']));
		$tktr_endTime 		= date('H:i:s', strtotime($_POST['tktr_endTime']));
		$tktr_mtkthID 		= $_POST['tktr_mtkthID'];
		$tktr_mtkthAttlog 	= $_POST['tktr_mtkthAttlog'];
		$tktr_serial 		= 'tktr'.substr(uniqid(), 5, 8);

		$epos_headmposID 	= $_POST['epos_headmposID'];
		$epos_deputymposID 	= $_POST['epos_deputymposID'];
		$branch_id 			= $_POST['branch_id'];
		$company_id 		= $_POST['company_id'];

		if($tktr_id == 0){

			$q_ttrackingcnt = "SELECT COUNT(*) FROM timekeepingtracking WHERE tktr_empID='$tktr_empID' and tktr_periodDate='$tktr_periodDate' 
							and tktr_mtkthID='$tktr_mtkthID' and tktr_approvedRemark!='cancelled'"; 
			$r_ttrackingcnt = mysqli_query($conhris,$q_ttrackingcnt) or die(mysql_error());
			$d_ttrackingcnt = mysqli_fetch_row($r_ttrackingcnt);

			if($d_ttrackingcnt[0] == 0){

				$q_inttracking 	= "INSERT INTO timekeepingtracking VALUES(null,'$tktr_serial','$tktr_empID','$tktr_periodDate','$tktr_mtkthID',
								'$tktr_particular','$tktr_mtkthAttlog','$tktr_startTime','$tktr_endTime','approvedwithpay','$tktr_empID',
								'$datenow','','pending','0','0000-00-00 00:00:00','','pending','0','0000-00-00 00:00:00','0','0000-00-00 00:00:00')";
				$r_inttracking 	= mysqli_query($conhris,$q_inttracking) or die(mysql_error());
				$filing_transID = mysqli_insert_id($conhris);
				$filing_mtkaID 	= 10;

				$q_intfiling 	= "INSERT INTO timekeepingfiling VALUES(null,'$tktr_serial','$tktr_empID','$filing_transID','$filing_mtkaID',
								'$tktr_periodDate','$tktr_periodDate','$tktr_empID','$datenow')";
				$r_intfiling 	= mysqli_query($conhris,$q_intfiling) or die(mysql_error());

				if($epos_headmposID != 0){
					$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
					$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial',
									'$filing_transID','$filing_mtkaID','$epos_headmposID','$company_id','$branch_id',
									'0','0000-00-00 00:00:00','0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
					$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				}

				if($epos_deputymposID != 0){
					$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
					$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial',
									'$filing_transID','$filing_mtkaID','$epos_deputymposID','$company_id','$branch_id',
									'0','0000-00-00 00:00:00','0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
					$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
				}

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			// $q_upttracking  = "UPDATE timekeepingtracking SET tktr_periodDate='$tktr_periodDate', tktr_mtkthID='$tktr_mtkthID', 
			// 				tktr_particular='$tktr_particular', tktr_hrNotation='$tktr_hrNotation', tktr_hrRemarks='$tktr_hrRemarks', 
			// 				tktr_approvedBy='$tktr_approvedBy', tktr_hrmodifiedBy='$hris_EmpID', tktr_hrmodifiedAt='$datenow' 
			// 				WHERE tktr_id='$tktr_id'";
			// $r_upttracking 	= mysqli_query($conhris,$q_upttracking) or die(mysql_error());
			// echo "altered";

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

	if($master_key === 'modalcancellationrequest'){

		$comp_id 		= 0;
		$branch_id 		= 0;
		$ntka_id 		= $_POST["ntka_id"];
		$ntka_mtkaID 	= $_POST["ntka_mtkaID"];

		$q_tactivities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id='$ntka_mtkaID'";
		$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
		$d_tactivities 	= mysqli_num_rows($r_tactivities);
		if($d_tactivities > 0 ){
			while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
				$mtka_particular = strtoupper($d_tactivities['mtka_particular']);
			}
		}else{
			$mtka_particular = "ERROR";
		}

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
					br.comp_id=com.comp_id and EmpID='$hris_EmpID'";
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
				$me_empwsID 	= $d_employee['me_empwsID'];
				$comp_id 		= $d_employee['comp_id'];
				$branch_id 		= $d_employee['branch_id'];
				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}
				$positionName = strtoupper($d_employee['mpos_particular']);
			}
		}

		if($ntka_mtkaID == 21 || $ntka_mtkaID == 22){

			$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$ntka_id'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$tuo_particular 		= $d_activities['tuo_particular'];
					$tuo_periodStartDate 	= $d_activities['tuo_periodStartDate'];
					$tuo_periodStartTime 	= date("h:iA", strtotime($d_activities['tuo_periodStartTime']));
					$tuo_periodEndTime 		= date("h:iA", strtotime($d_activities['tuo_periodEndTime']));
					$totalconsume 			= $d_activities['tuo_consume'].' HRs';
					$idPeriodDate 			= strtoupper(date("M d, Y", strtotime($tuo_periodStartDate)))
	                						.', '.$tuo_periodStartTime.' - '.$tuo_periodEndTime;
					$activitycreated 		= date('M d, Y h:iA', strtotime($d_activities['tuo_createdAt']));
					$activityparticular 	= 'Particular: '.htmlspecialchars_decode($tuo_particular, ENT_QUOTES).'<br/>Notation: <b class="text-dark">'.
											$idPeriodDate.'</b>';
				}
				
			}

		}else if($ntka_mtkaID == 10){

			$q_activities 	= "SELECT * FROM timekeepingtracking WHERE tktr_id='$ntka_id'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$tktr_mtkthID 	= $d_activities['tktr_mtkthID'];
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
							$mtkth_particular 	= strtoupper($d_mtktheader['mtkth_particular']).' * '.$attlogresult;

						}
					}else{
						$mtkth_particular 	= "Unknown";
						$mtkth_attlog 		= 0;
					}

					date_default_timezone_set("Asia/Manila");
					$ttperiodDate 	= strtoupper(date('Y-m-d', strtotime($d_activities["tktr_periodDate"])));
					$ttperiodstart 	= strtoupper(date('H:i:s', strtotime($d_activities["tktr_startTime"])));
					$ttperiodend 	= strtoupper(date('H:i:s', strtotime($d_activities["tktr_endTime"])));

					$datetime_1 	= date('Y-m-d H:i:s', strtotime($ttperiodDate.' '.$ttperiodstart));
					$datetime_2 	= date('Y-m-d H:i:s', strtotime($ttperiodDate.' '.$ttperiodend));
					 
					$start_datetime 	= new DateTime($datetime_1); 
					$diff 				= $start_datetime->diff(new DateTime($datetime_2));
					$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);

					$tktr_periodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tktr_periodDate'])));
					$tktr_startTime 	= date('h:iA',strtotime($d_activities['tktr_startTime']));
					$tktr_endTime 		= date('h:iA',strtotime($d_activities['tktr_endTime']));

					if($mtkth_attlog == 0){
						$timeparticular = "";
						$totalconsume 	= "";
					}else if($mtkth_attlog == 1){
						$timeparticular = ', '.$tktr_startTime;
						$totalconsume 	= "";
					}else if($mtkth_attlog == 2){
						$timeparticular = ', '.$tktr_startTime.' - '.$tktr_endTime;
						$totalconsume 	= number_format($tempTotalConsume,2).' HRs';
					}
					
					$activityparticular = 'Category: '.$mtkth_particular.'<br/>Particular: <b class="text-dark">'.
										htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).'</b><br/>
										Notation: <b class="text-dark">'.$tktr_periodDate.''.$timeparticular.'</b>';
					$activitycreated 	= date("M d, Y h:iA", strtotime($d_activities['tktr_createdAt']));
					

				}
			}

		}else{

			$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$ntka_id'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					if($d_activities['ta_periodDays'] == 0.5){
						$totalconsume 	= "HALF DAY";
					}else if($d_activities['ta_periodDays'] == 1.0){
						$totalconsume 	= $d_activities['ta_periodDays'].' DAY';
					}else{
						$totalconsume 	= $d_activities['ta_periodDays'].' DAYs';
					}

					if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){
	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])));
	                }else{
	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])))
	                					.' - '.strtoupper(date("M d, Y", strtotime($d_activities['ta_periodEnd'])));
	                }
	                $activitycreated 	= date('M d, Y h:iA', strtotime($d_activities['ta_createdAt']));
					$activityparticular = 'Particular: '.htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES).'<br/>Notation: <b class="text-dark">'.
										$idPeriodDate.'</b>';

				}
			}
		}

		echo '

			<li class="list-group-item border-top border-bottom border-dashed">
                <div>
                    <div class="d-flex align-items-start">
                        <div class="flex-grow-1">
                            <div class="badge bg-primary bg-gradient mb-2"><i class="mdi mdi-star"></i>'.$mtka_particular.'</div>
                        </div>
                        <div class="flex-shrink-0">
                            <p class="text-muted fs-sm"><b class="text-dark">FILED: '.strtoupper($activitycreated).'</b></p>
                        </div>
                    </div>
                    <p class="card-text mb-2">'.$activityparticular.'</p>';

                    $q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
                    				ntkarca_taID='$ntka_id' and ntkarca_mtkaID='$ntka_mtkaID' limit 0,1";
					$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
					$d_notification = mysqli_num_rows($r_notification);
					if($d_notification > 0 ){
						while($d_notification = mysqli_fetch_assoc($r_notification)) {

							$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
							$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
							$ntkarca_createdAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_notification['ntkarca_createdAt'])));
							echo '<p class="text-danger mb-2">Reason: '.
									$ntkarca_particular.',<br/>Requested Date : '.
									$ntkarca_createdAt.'</p>';

							$q_notificationEmployee = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE 
                            						ntkae_empID='$hris_EmpID' and ntkae_taID='$ntka_id' and ntkae_mtkaID='$ntka_mtkaID' 
                            						and ntkae_notation='RCancel'";
							$r_notificationEmployee = mysqli_query($conhris,$q_notificationEmployee) or die(mysql_error());
							$d_notificationEmployee = mysqli_num_rows($r_notificationEmployee);
							if($d_notificationEmployee > 0 ){
								while($d_notificationEmployee = mysqli_fetch_assoc($r_notificationEmployee)) {
									$ntkae_createdAt = strtoupper(date('M d, Y h:iA', strtotime($d_notificationEmployee['ntkae_createdAt'])));
									$ntkae_particular = htmlspecialchars_decode($d_notificationEmployee['ntkae_particular'], ENT_QUOTES).', Last '.$ntkae_createdAt;
									echo '<p class="text-success mb-3">Notation: '.$ntkae_particular.'</p>';
								}
							}else{
								echo '<p class="text-info mb-3">Notation: Waiting for Request Cancellation Approval</p>';
							}

						}
					}

                echo '

                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 avatar-xs me-2">
                            <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="card-text mb-0">'.strtoupper($employeeName).'</h6>
                            <p class="text-dark mb-0">'.$positionName.'</p>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="hstack gap-3">
                                <div data-bs-toggle="tooltip" data-bs-placement="top" title="Number of Days">
                                    <a href="#" class="text-dark">'.$totalconsume.'</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </li>

		';
		

	}


	if($master_key === 'modalcancellationrequestConfirmationSave'){

		$ntkarca_taID 		= $_POST["idActivitiesID"];
		$ntkarca_mtkaID 	= $_POST["ntkarca_mtkaID"];
		$idCanlceParticular = htmlspecialchars($_POST['idCanlceParticular'], ENT_QUOTES);
		$epos_headmposID 	= $_POST["epos_headmposID"];
		$epos_deputymposID 	= $_POST["epos_deputymposID"];
		$branch_id 			= $_POST["branch_id"];
		$company_id 		= $_POST["company_id"];

		if($epos_headmposID != 0){

			$ntkarca_serial = 'ntkarca'.substr(uniqid(), 5, 8);
			$q_notification = "INSERT INTO notification_timekeepingactivitiesrcancellation VALUES(null,'$ntkarca_serial',
							'$ntkarca_taID','$ntkarca_mtkaID','$epos_headmposID','$company_id','$branch_id','$idCanlceParticular',
							'0','0000-00-00 00:00:00','0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

		}

		if($epos_deputymposID != 0){

			$ntkarca_serial = 'ntkarca'.substr(uniqid(), 5, 8);
			$q_notification = "INSERT INTO notification_timekeepingactivitiesrcancellation VALUES(null,'$ntkarca_serial',
							'$ntkarca_taID','$ntkarca_mtkaID','$epos_deputymposID','$company_id','$branch_id','$idCanlceParticular',
							'0','0000-00-00 00:00:00','0','0000-00-00 00:00:00','$hris_EmpID','$datenow')";
			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

		}

		echo "Successfully Filed Request";

	}


	// request for change of Information --------------->

	// if($master_key === 'idActivitiesRequestChange'){

	// 	$ntka_id 		= $_POST["ntka_id"];
	// 	$ntka_mtkaID 	= $_POST["ntka_mtkaID"];
	// 	if($ntka_mtkaID == 21 || $ntka_mtkaID == 22){

	// 		if($ntka_mtkaID == 21){

	// 			$tuo_category 	= "undertime";
	// 			$mtkacolor 		= "danger";

	// 		}else if($ntka_mtkaID == 22){

	// 			$tuo_category 	= "overtime";
	// 			$mtkacolor 		= "success";

	// 		}

	// 		$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$ntka_id'";
	// 		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
	// 		$d_activities 	= mysqli_num_rows($r_activities);
	// 		if($d_activities > 0 ){
	// 			while($d_activities = mysqli_fetch_assoc($r_activities)) {

	// 				$tou_empID 				= $d_activities['tou_empID'];
	// 				$activityID 			= $d_activities['tou_id'];
	// 				$position 				= "unknown";
	// 				$tuo_particular 		= $d_activities['tuo_particular'];
	// 				$tuo_periodStartDate 	= $d_activities['tuo_periodStartDate'];
	// 				$tuo_periodEndDate 		= $d_activities['tuo_periodEndDate'];
	// 				$tuo_periodStartTime 	= date("h:i A", strtotime($d_activities['tuo_periodStartTime']));
	// 				$tuo_periodEndTime 		= date("h:i A", strtotime($d_activities['tuo_periodEndTime']));

	// 				$comp_id 	= 0;
	// 				$branch_id 	= 0;

	// 				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
	// 							masterfile_position as mpos, employmentstatus as emps, branch as br, 
	// 							company as com WHERE me.me_empsID=emps.emps_id and 
	// 							me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
	// 							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
	// 							br.comp_id=com.comp_id and EmpID='$tou_empID'";

	// 				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
	// 				$d_employee = mysqli_num_rows($r_employee);
	// 				if($d_employee > 0 ){
	// 					while($d_employee = mysqli_fetch_assoc($r_employee)) {

	// 						$getName 		= $d_employee['FName'].' '.$d_employee['LName'];
	// 						$empWStatusID 	= $d_employee['me_empwsID'];
	// 						$comp_id 		= $d_employee['comp_id'];
	// 						$branch_id 		= $d_employee['branch_id'];

	// 						if($d_employee['CallSign'] === '*'){
	// 							$CallSign 	= '';
	// 						}else{
	// 							$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
	// 						}

	// 						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
	// 						if (@getimagesize($src)) {
	// 							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
	// 						}else{
	// 							$imagesource = "../../motormate_hrms/dist/img/temp.png";
	// 						}

	// 						$q_empwrkstatus 	= "SELECT * FROM employmentworkstatus as empws, 
	// 										masterfile_employmenttype as met WHERE 
	// 										empws.empws_metID=met.met_id and 
	// 										empws.empws_id='$empWStatusID'";
	// 						$r_empwrkstatus 	= mysqli_query($conhris,$q_empwrkstatus) or die(mysql_error());
	// 						$d_empwrkstatus 	= mysqli_num_rows($r_empwrkstatus);
	// 						if($d_empwrkstatus > 0 ){
	// 							while($d_empwrkstatus = mysqli_fetch_assoc($r_empwrkstatus)) {
	// 								$getWorkStatus = $d_empwrkstatus['met_particular'];
	// 					    	}
	// 						}else{
	// 							$getWorkStatus = "Unknown";
	// 						}

	// 						$position = $d_employee['mpos_particular'];

	// 					}
	// 				}

	// 				$tuo_consume 	= $d_activities['tuo_consume'];

	//                 if($d_activities['tuo_periodStartDate'] === $d_activities['tuo_periodEndDate']){

	//                 	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodStartDate'])))
	//                 					.' '.$tuo_periodStartTime.' • '.$tuo_periodEndTime;

	//                 }else{

	//                 	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodStartDate'])))
	//                 					.' '.$tuo_periodStartTime.' • '.strtoupper(date("M d, Y", strtotime($d_activities['tuo_periodEndDate'])))
	//                 					.' '.$tuo_periodEndTime;
	//                 }

	//                 $tuo_category 	= $d_activities['tuo_category'];
	// 				$mtka_type 		= $d_activities['tuo_remark'];

	// 				echo '

	// 					<li class="list-group-item border-top border-dashed">
	//                         <div>
	//                             <div class="d-flex align-items-start">
	//                                 <div class="flex-grow-1">
	//                                     <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($tuo_category).'</div>
	//                                 </div>
	//                                 <div class="flex-shrink-0">
	//                                     <p class="text-muted fs-sm">'.strtoupper(date('M d, Y h:iA', strtotime($d_activities['tuo_createdAt']))).'</p>
	//                                 </div>
	//                             </div>
	                            
	//                             <div class="d-flex align-items-start">
	//                                 <div class="flex-grow-1 text-muted">
	// 	                            	<p class="text-muted mb-1">Particular: '.htmlspecialchars_decode($tuo_particular, ENT_QUOTES).'<br/>Range : '.$idPeriodDate.'</p>
	//                                 </div>
	//                                 <div class="flex-shrink-0">
	//                                     <div class="hstack gap-3">
	//                                         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Number of Days">
	//                                             <a href="#" class="text-dark"><i class="ri-file-mark-line align-bottom me-1"></i> '.$tuo_consume.' hrs</a>
	//                                         </div>
	//                                     </div>
	//                                 </div>
	//                             </div>
	//                         </div>
	//                     </li>

	// 				';
	// 			}
				
	// 		}

	// 	}else if($ntka_mtkaID == 10){


	// 	}else{

	// 		$q_activities 	= "SELECT * FROM timekeepingactivities as ta, 
	// 						masterfile_timekeepingactivities as mtka 
	// 						WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_id='$ntka_id'";
	// 		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
	// 		$d_activities 	= mysqli_num_rows($r_activities);
	// 		if($d_activities > 0 ){
	// 			while($d_activities = mysqli_fetch_assoc($r_activities)) {

	// 				$ta_empID 		= $d_activities['ta_empID'];
	// 				$activityID 	= $d_activities['ta_id'];
	// 				$position 		= "unknown";
	// 				$ta_particular 	= $d_activities['ta_particular'];
	// 				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
	// 							masterfile_position as mpos, employmentstatus as emps, branch as br, 
	// 							company as com WHERE me.me_empsID=emps.emps_id and 
	// 							me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
	// 							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
	// 							br.comp_id=com.comp_id and EmpID='$ta_empID'";

	// 				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
	// 				$d_employee = mysqli_num_rows($r_employee);
	// 				if($d_employee > 0 ){
	// 					while($d_employee = mysqli_fetch_assoc($r_employee)) {

	// 						$getName 	= $d_employee['FName'].' '.$d_employee['LName'];
	// 						$empWStatusID = $d_employee['me_empwsID'];

	// 						if($d_employee['CallSign'] === '*'){
	// 							$CallSign 	= '';
	// 						}else{
	// 							$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
	// 						}

	// 						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
	// 						if (@getimagesize($src)) {
	// 							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
	// 						}else{
	// 							$imagesource = "../../motormate_hrms/dist/img/temp.png";
	// 						}

	// 						$q_empwrkstatus 	= "SELECT * FROM employmentworkstatus as empws, 
	// 										masterfile_employmenttype as met WHERE 
	// 										empws.empws_metID=met.met_id and 
	// 										empws.empws_id='$empWStatusID'";
	// 						$r_empwrkstatus 	= mysqli_query($conhris,$q_empwrkstatus) or die(mysql_error());
	// 						$d_empwrkstatus 	= mysqli_num_rows($r_empwrkstatus);
	// 						if($d_empwrkstatus > 0 ){
	// 							while($d_empwrkstatus = mysqli_fetch_assoc($r_empwrkstatus)) {
	// 								$getWorkStatus = $d_empwrkstatus['met_particular'];
	// 					    	}
	// 						}else{
	// 							$getWorkStatus = "Unknown";
	// 						}

	// 						$position = $d_employee['mpos_particular'];

	// 					}
	// 				}

	// 				if($d_activities['ta_periodDays'] == 0.5){
	// 					$numofdays = "Half Day";
	// 				}else{
	// 					$numofdays = $d_activities['ta_periodDays'].' Days';
	// 				}

	// 				if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){

	//                 	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])));

	//                 }else{

	//                 	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])))
	//                 					.' • '.strtoupper(date("M d, Y", strtotime($d_activities['ta_periodEnd'])));
	//                 }

	//                 $mtka_particular 	= $d_activities['mtka_particular'];
	// 				$mtka_type 			= $d_activities['mtka_type'];
	// 				if($mtka_type === "approvedwithpay" || $mtka_type === "withadditional"){
	// 					$mtkacolor 	= "success";
	// 				}else if($mtka_type === "approvedwithoutpay" || $mtka_type === "withdeduction"){
	// 					$mtkacolor 	= "danger";
	// 				}else if($mtka_type === "bothwithandwithout"){
	// 					$mtkacolor 	= "info";
	// 				}else{
	// 					$mtkacolor 	= "warning";
	// 				}

	// 				// <div class="flex-shrink-0 avatar-xs me-2">
    //                 //     <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
    //                 // </div>
    //                 // <div class="flex-grow-1 text-muted">
    //                 //     <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
    //                 //     <p class="mb-0">'.$position.'</p>
    //                 // </div>
	// 				$ta_periodStart = date("d M, Y", strtotime($d_activities['ta_periodStart']));
	// 				$ta_periodEnd 	= date("d M, Y", strtotime($d_activities['ta_periodEnd']));
	// 				$ta_periodDays 	= $d_activities['ta_periodDays'];
	// 				if($ta_periodDays == 0.5){
	// 					$numofdays = "Half Day";
	// 				}else{
	// 					$numofdays = "Whole Day";
	// 				}

	// 				echo '

	// 					<li class="list-group-item border-top border-dashed">
	//                         <div>
	//                             <div class="d-flex align-items-start">
	//                                 <div class="flex-grow-1">
	//                                     <div class="badge bg-'.$mtkacolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.ucwords($d_activities['mtka_particular']).'</div>
	//                                 </div>
	//                                 <div class="flex-shrink-0">
	//                                     <p class="text-muted fs-sm">'.$idPeriodDate.'</p>
	//                                 </div>
	//                             </div>
	                            
	//                             <div class="d-flex align-items-start">
	//                                 <div class="flex-grow-1 text-muted">
	//                                     <p class="text-muted mb-1">Particular: '.htmlspecialchars_decode($ta_particular, ENT_QUOTES).'</p>
	//                                 </div>
	//                                 <div class="flex-shrink-0">
	//                                     <div class="hstack gap-3">
	//                                         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Number of Days">
	//                                             <a href="#" class="text-dark"><i class="ri-file-mark-line align-bottom me-1"></i> '.$numofdays.'</a>
	//                                         </div>
	//                                     </div>
	//                                 </div>
	//                             </div>
	//                         </div>
	//                     </li>

	// 				';

	// 				echo '*+*+*'.
	// 					$ta_periodStart.'*+*+*'.
	// 					$ta_periodEnd.'*+*+*'.
	// 					$ta_periodDays.'*+*+*'.
	// 					$numofdays;
					

	// 			}
				

	// 		}

	// 	}
		

	// }






















	if($master_key === 'showactivitydetails'){

		$comp_id 		= 0;
		$branch_id 		= 0;
		$ntka_id 		= $_POST["ntka_id"];
		$ntka_mtkaID 	= $_POST["ntka_mtkaID"];

		$q_tactivities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id='$ntka_mtkaID'";
		$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
		$d_tactivities 	= mysqli_num_rows($r_tactivities);
		if($d_tactivities > 0 ){
			while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
				$mtka_particular = strtoupper($d_tactivities['mtka_particular']);
			}
		}else{
			$mtka_particular = "ERROR";
		}

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
					br.comp_id=com.comp_id and EmpID='$hris_EmpID'";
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
				$me_empwsID 	= $d_employee['me_empwsID'];
				$comp_id 		= $d_employee['comp_id'];
				$branch_id 		= $d_employee['branch_id'];
				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}
				$positionName = strtoupper($d_employee['mpos_particular']);
			}
		}

		if($ntka_mtkaID == 21 || $ntka_mtkaID == 22){

			$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$ntka_id'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$tuo_particular 		= $d_activities['tuo_particular'];
					$tuo_periodStartDate 	= $d_activities['tuo_periodStartDate'];
					$tuo_periodStartTime 	= date("h:iA", strtotime($d_activities['tuo_periodStartTime']));
					$tuo_periodEndTime 		= date("h:iA", strtotime($d_activities['tuo_periodEndTime']));
					$totalconsume 			= $d_activities['tuo_consume'].' HRs';
					$idPeriodDate 			= strtoupper(date("M d, Y", strtotime($tuo_periodStartDate)))
	                						.', '.$tuo_periodStartTime.' - '.$tuo_periodEndTime;
					$activitycreated 		= date('M d, Y h:iA', strtotime($d_activities['tuo_createdAt']));
					$activityparticular 	= 'Particular: '.htmlspecialchars_decode($tuo_particular, ENT_QUOTES).'<br/>Notation: <b class="text-dark">'.
											$idPeriodDate.'</b>';
				}
				
			}

		}else if($ntka_mtkaID == 10){

			$q_activities 	= "SELECT * FROM timekeepingtracking WHERE tktr_id='$ntka_id'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$tktr_mtkthID 	= $d_activities['tktr_mtkthID'];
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
							$mtkth_particular 	= strtoupper($d_mtktheader['mtkth_particular']).' * '.$attlogresult;

						}
					}else{
						$mtkth_particular 	= "Unknown";
						$mtkth_attlog 		= 0;
					}

					date_default_timezone_set("Asia/Manila");
					$ttperiodDate 	= strtoupper(date('Y-m-d', strtotime($d_activities["tktr_periodDate"])));
					$ttperiodstart 	= strtoupper(date('H:i:s', strtotime($d_activities["tktr_startTime"])));
					$ttperiodend 	= strtoupper(date('H:i:s', strtotime($d_activities["tktr_endTime"])));

					$datetime_1 	= date('Y-m-d H:i:s', strtotime($ttperiodDate.' '.$ttperiodstart));
					$datetime_2 	= date('Y-m-d H:i:s', strtotime($ttperiodDate.' '.$ttperiodend));
					 
					$start_datetime 	= new DateTime($datetime_1); 
					$diff 				= $start_datetime->diff(new DateTime($datetime_2));
					$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);

					$tktr_periodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['tktr_periodDate'])));
					$tktr_startTime 	= date('h:iA',strtotime($d_activities['tktr_startTime']));
					$tktr_endTime 		= date('h:iA',strtotime($d_activities['tktr_endTime']));

					if($mtkth_attlog == 0){
						$timeparticular = "";
						$totalconsume 	= "";
					}else if($mtkth_attlog == 1){
						$timeparticular = ', '.$tktr_startTime;
						$totalconsume 	= "";
					}else if($mtkth_attlog == 2){
						$timeparticular = ', '.$tktr_startTime.' - '.$tktr_endTime;
						$totalconsume 	= number_format($tempTotalConsume,2).' HRs';
					}
					
					$activityparticular = 'Category: '.$mtkth_particular.'<br/>Particular: <b class="text-dark">'.
										htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).'</b><br/>
										Notation: <b class="text-dark">'.$tktr_periodDate.''.$timeparticular.'</b>';
					$activitycreated 	= date("M d, Y h:iA", strtotime($d_activities['tktr_createdAt']));
					

				}
			}

		}else{

			$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$ntka_id'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities 	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					if($d_activities['ta_periodDays'] == 0.5){
						$totalconsume 	= "HALF DAY";
					}else if($d_activities['ta_periodDays'] == 1.0){
						$totalconsume 	= $d_activities['ta_periodDays'].' DAY';
					}else{
						$totalconsume 	= $d_activities['ta_periodDays'].' DAYs';
					}

					if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){
	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])));
	                }else{
	                	$idPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_activities['ta_periodStart'])))
	                					.' - '.strtoupper(date("M d, Y", strtotime($d_activities['ta_periodEnd'])));
	                }
	                $activitycreated 	= date('M d, Y h:iA', strtotime($d_activities['ta_createdAt']));
					$activityparticular = 'Particular: '.htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES).'<br/>Notation: <b class="text-dark">'.
										$idPeriodDate.'</b>';

				}
			}
		}

		echo '

			<li class="list-group-item border-top border-bottom border-dashed">
                <div>
                    <div class="d-flex align-items-start">
                        <div class="flex-grow-1">
                            <div class="badge bg-primary bg-gradient mb-2"><i class="mdi mdi-star"></i>'.$mtka_particular.'</div>
                        </div>
                        <div class="flex-shrink-0">
                            <p class="text-muted fs-sm"><b class="text-dark">FILED: '.strtoupper($activitycreated).'</b></p>
                        </div>
                    </div>
                    <p class="card-text mb-2">'.$activityparticular.'</p>';

                    $q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
                    				ntkarca_taID='$ntka_id' and ntkarca_mtkaID='$ntka_mtkaID' limit 0,1";
					$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
					$d_notification = mysqli_num_rows($r_notification);
					if($d_notification > 0 ){
						while($d_notification = mysqli_fetch_assoc($r_notification)) {

							$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
							$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
							$ntkarca_createdAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_notification['ntkarca_createdAt'])));
							echo '<p class="text-danger mb-2">Reason: '.
									$ntkarca_particular.',<br/>Requested Date : '.
									$ntkarca_createdAt.'</p>';

							$q_notificationEmployee = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE 
                            						ntkae_empID='$hris_EmpID' and ntkae_taID='$ntka_id' and ntkae_mtkaID='$ntka_mtkaID' 
                            						and ntkae_notation='RCancel'";
							$r_notificationEmployee = mysqli_query($conhris,$q_notificationEmployee) or die(mysql_error());
							$d_notificationEmployee = mysqli_num_rows($r_notificationEmployee);
							if($d_notificationEmployee > 0 ){
								while($d_notificationEmployee = mysqli_fetch_assoc($r_notificationEmployee)) {
									$ntkae_createdAt = strtoupper(date('M d, Y h:iA', strtotime($d_notificationEmployee['ntkae_createdAt'])));
									$ntkae_particular = htmlspecialchars_decode($d_notificationEmployee['ntkae_particular'], ENT_QUOTES).', Last '.$ntkae_createdAt;
									echo '<p class="text-success mb-1">Notation: '.$ntkae_particular.'</p>';
								}
							}else{
								echo '<p class="text-info mb-3">Notation: Waiting for Request Cancellation Approval</p>';
							}

						}
					}

                echo '

                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 avatar-xs me-2">
                            <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="card-text mb-0">'.strtoupper($employeeName).'</h6>
                            <p class="text-dark mb-0">'.$positionName.'</p>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="hstack gap-3">
                                <div data-bs-toggle="tooltip" data-bs-placement="top" title="Number of Days">
                                    <a href="#" class="text-dark">'.$totalconsume.'</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </li>

		';

	}

	if($master_key === 'printsheetactivitiesdetails'){

		$_SESSION['sheetactivitiestransID'] =  $_POST["transID"];
		$_SESSION['sheetactivitiesmtkaID'] 	=  $_POST["mtkaID"];
		$_SESSION['sheetactivitiesmtkaNm'] 	=  $_POST["mtkaNm"];
		$_SESSION['sheetactivitiesEmpID'] 	=  $_POST["EmpID"];
		$_SESSION['sheetactivitiesremleav'] =  $_POST["remleav"];
		
		echo "publish session";

	}

	include("conn_close.php");
	
 ?>