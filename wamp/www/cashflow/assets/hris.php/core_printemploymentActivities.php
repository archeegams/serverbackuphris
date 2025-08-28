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
				echo 'idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'*+*+*'.strtoupper($comp_name).'*+*+*'.$branch_name.'*+*+*'.$getempRate.'*+*+*'.$me_gender.'*+*+*'.$getCivilStatus;
				

			}
			

		}else{
			$employeeCount = 0;
			echo $employeeCount;
		}

	}

	if($master_key === 'getActivitylist'){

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
	                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle img-fluid" alt="user-pic">
	                                </div>';
	                                
	                                
	                                if($ta_remark === "cancelled"){

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
			                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($ta_remark).'</a>
			                                        </div>
			                                </div>';

	                                }else{

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($ta_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $ta_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>';

		                                if($ta_approvedRemark != "pending"){

		                                	if($ta_approvedBy == 0 && $hr_postingBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($ta_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
								                                        </div>';

								                                }else if($ta_approvedRemark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

					                        }else if($hr_postingBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($hr_remark === "approvedwithpay" || $hr_remark === "outright"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
								                                        </div>
								                                        ';

								                                }else if($hr_remark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

			                                }else if($ta_approvedBy != 0){

			                                	echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceAprID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($ta_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($ta_approvedRemark).'</a>
								                                        </div>';

								                                }else if($ta_approvedRemark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
								                                            <a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($ta_approvedRemark).'</a>
								                                        </div>
								                                        ';


							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>';

			                                }

		                                }else{

		                            	

		                                }

		                            }
		                            	
		                                
	                            echo '</div>

	                        </div>
	                    </li>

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
	                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle img-fluid" alt="user-pic">
	                                </div>';
	                                
	                                
	                                if($tuo_remark === "cancelled"){

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
			                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tuo_remark).'</a>
			                                        </div>
			                                </div>';

	                                }else{

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($tuo_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $tuo_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>';

		                                if($tuo_approvedRemark != "pending"){

		                                	if($tuo_approvedBy == 0 && $tuo_postedBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tuo_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>';

								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

					                        }else if($tuo_postedBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tuo_approvedRemark === "approvedwithpay"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        ';

								                                }else if($tuo_approvedRemark === "withdeduction"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.'" class="text-center">
								                                            <a href="#" class="text-danger""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        ';


								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

			                                }else if($tuo_approvedBy != 0){

			                                	echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceAprID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tuo_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($tuo_approvedRemark).'</a>
								                                        </div>';

								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
								                                            <a href="#" class="text-success" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($tuo_approvedRemark).'</a>
								                                        </div>
								                                        ';


							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>';

			                                }

		                                }else{

		                            	echo '<div class="flex-shrink-0">
			                                    <div class="hstack gap-3">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
			                                            <a href="#" class="text-warning" 
			                                            	id="cancel*#*#*'.$tou_id.'*#*#*'.strtoupper($tou_serial).'">
			                                            	 
			                                            	Waiting for Approval
			                                            </a>
			                                        </div>
			                                    </div>
			                                </div>';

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

					$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE confr_hrisid='$hris_EmpID'"; 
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

	                            echo '<p class="text-muted mb-4">'.htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).', '.$tktr_periodDate.'</p>';

	                            echo '<div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-3">
	                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle img-fluid" alt="user-pic">
	                                </div>';
	                                
	                                
	                                if($tktr_remark === "cancelled"){

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
			                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tktr_remark).'</a>
			                                        </div>
			                                </div>';

	                                }else{

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($tktr_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $tktr_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>';

		                                if($tktr_approvedRemark != "pending"){

		                                	if($tktr_approvedBy == 0 && $tktr_hrmodifiedBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tktr_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

					                        }else if($tktr_hrmodifiedBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tktr_approvedRemark === "approvedwithpay"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tktr_approvedRemark).' • '.$tktr_createdAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        ';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tktr_approvedRemark).' • '.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

			                                }else if($tktr_approvedBy != 0){

			                                	echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceAprID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tktr_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$tktr_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($tktr_approvedRemark).'</a>
								                                        </div>';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$tktr_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
								                                            <a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($tktr_approvedRemark).'</a>
								                                        </div>
								                                        ';


							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>';

			                                }

		                                }else{

		                            	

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
	                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle img-fluid" alt="user-pic">
	                                </div>';
	                                
	                                
	                                if($tuo_remark === "cancelled"){

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
			                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tuo_remark).'</a>
			                                        </div>
			                                </div>';

	                                }else{

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($tuo_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $tuo_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>';

		                                if($tuo_approvedRemark != "pending"){

		                                	if($tuo_approvedBy == 0 && $tuo_postedBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tuo_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>';

								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

					                        }else if($tuo_postedBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tuo_approvedRemark === "approvedwithpay"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        ';

								                                }else if($tuo_approvedRemark === "withdeduction"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.'" class="text-center">
								                                            <a href="#" class="text-danger""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        ';


								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tuo_approvedRemark).' • '.$tuo_postedAt.' • '.$tuo_postedNotation.'" class="text-center">
								                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tou_serial.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

			                                }else if($tuo_approvedBy != 0){

			                                	echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceAprID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tuo_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($tuo_approvedRemark).'</a>
								                                        </div>';

								                                }else if($tuo_approvedRemark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
								                                            <a href="#" class="text-success" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($tuo_approvedRemark).'</a>
								                                        </div>
								                                        ';


							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>';

			                                }

		                                }else{

		                            	echo '<div class="flex-shrink-0">
			                                    <div class="hstack gap-3">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
			                                            <a href="#" class="text-warning" 
			                                            	id="cancel*#*#*'.$tou_id.'*#*#*'.strtoupper($tou_serial).'">
			                                            	 
			                                            	Waiting for Approval
			                                            </a>
			                                        </div>
			                                    </div>
			                                </div>';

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

					$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE confr_hrisid='$hris_EmpID'"; 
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

	                            echo '<p class="text-muted mb-4">'.htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).', '.$tktr_periodDate.'</p>';

	                            echo '<div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-3">
	                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle img-fluid" alt="user-pic">
	                                </div>';
	                                
	                                
	                                if($tktr_remark === "cancelled"){

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
			                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tktr_remark).'</a>
			                                        </div>
			                                </div>';

	                                }else{

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($tktr_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $tktr_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>';

		                                if($tktr_approvedRemark != "pending"){

		                                	if($tktr_approvedBy == 0 && $tktr_hrmodifiedBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tktr_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

					                        }else if($tktr_hrmodifiedBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tktr_approvedRemark === "approvedwithpay"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tktr_approvedRemark).' • '.$tktr_createdAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        ';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($tktr_approvedRemark).' • '.$tktr_createdAt.' • '.$tktr_hrNotation.'" class="text-center">
								                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$tktr_serial.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

			                                }else if($tktr_approvedBy != 0){

			                                	echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceAprID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($tktr_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$tktr_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($tktr_approvedRemark).'</a>
								                                        </div>';

								                                }else if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$tktr_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
								                                            <a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($tktr_approvedRemark).'</a>
								                                        </div>
								                                        ';


							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>';

			                                }

		                                }else{

		                            	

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
	                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle img-fluid" alt="user-pic">
	                                </div>';
	                                
	                                
	                                if($ta_remark === "cancelled"){

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
			                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($ta_remark).'</a>
			                                        </div>
			                                </div>';

	                                }else{

	                                	echo '<div class="flex-grow-1 text-muted">
			                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
			                                    if($ta_approvedRemark === "pending"){
			                                    	$ta_ARemark = "Waiting for Approval";
			                                    }else{
			                                    	$ta_ARemark = $ta_remark;
			                                    }
			                                    echo '<p class="mb-0 text-'.$categorycolor.'">'.strtoupper($ta_ARemark).'</p>
			                                </div>';

		                                if($ta_approvedRemark != "pending"){

		                                	if($ta_approvedBy == 0 && $hr_postingBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($ta_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
								                                        </div>';

								                                }else if($ta_approvedRemark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                                	echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

					                        }else if($hr_postingBy != 0){

					                            echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceHrID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameHrID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($hr_remark === "approvedwithpay" || $hr_remark === "outright"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.'" class="text-center">
								                                            <a href="#" class="text-success""><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
								                                        </div>
								                                        ';

								                                }else if($hr_remark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($hr_remark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($hr_remark).' • '.$hr_postingAt.' • '.$hr_particular.'" class="text-center">
								                                            <a href="#" class="text-info"><i class="ri-thumb-up-line align-bottom me-1"></i> '.$mtkr_particular.'</a>
								                                        </div>
								                                        ';

							                                    }
							                                    
							                               		echo '</div>
							                                	</div>
					                                		</div>
					                                    </div>
					                                </div>';

			                                }else if($ta_approvedBy != 0){

			                                	echo '<div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
					                                        <div class="flex-shrink-0 avatar-xs me-1">
							                                    <img src="'.$imagesourceAprID.'" class="rounded-circle img-fluid" alt="user-pic">
							                                </div>
							                                <div class="flex-grow-1 text-muted">
							                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
							                                    <div class="flex-shrink-0">
	                                    							<div class="hstack gap-3">';

							                                    if($ta_approvedRemark === "disapproved"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.ucwords($ta_approvedRemark).'</a>
								                                        </div>';

								                                }else if($ta_approvedRemark === "cancelled"){
											                        
												                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
								                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'</a>
								                                        </div>';

							                                    }else{

							                                    	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
								                                            <a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.ucwords($ta_approvedRemark).'</a>
								                                        </div>
								                                        ';


							                                    }
							                                    
							                                	echo '</div>
	                                							</div>
	                                						</div>
					                                    </div>
					                                </div>';

			                                }

		                                }else{

		                            	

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
	


	include("conn_close.php");
	
 ?>