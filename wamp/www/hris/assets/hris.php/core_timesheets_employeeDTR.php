<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$createdBy 		= $_SESSION['hris_EmpID'];
	$createdAt		= date('Y/m/d H:i:s');
	$periodYear 	= date('Y');

	if($master_key === 'showlistofmasterfilebiometric'){

		$EmpID 			= $_POST["EmpID"];
		$AppID 			= $_POST["AppID"];
		$BranchName 	= $_POST["BranchName"];
		$companyID 		= $_POST["companyID"];

		$idPeriodStart 	= $_POST["resperiondstart"];
		$idPeriodEnd 	= $_POST["resperiondend"];
		$aidPeriodStart = $_POST["resperiondstart"];
		$aidPeriodEnd 	= $_POST["resperiondend"];
		$yesterdayHours = 0;
		$regularholiday = 0;
		$regholnoduty 	= 0;
		$regularduty 	= 0;
		$regularsunday 	= 0;
		$regularlates 	= 0;
		$regularabsent 	= 0;
		$regsuspension 	= 0;
		$regularamount 	= 0;
		$totalundertime = 0;
		$totalovertime 	= 0;
		$colacounter 	= 0;
		$workonrestday 	= 0;

		$totalworkingDays 	= 0;
		$totalblankDays 	= 0;

		$tamortization 	= 0;

		$totalprorate 	= 0;
		$totalcharter 	= 0;

		$regularsummary = "DTR Summary : ";

		$countundertime = 0;
		$countovertime 	= 0;

		$halfpackagerate = 0;

		$q_deltholidays = "DELETE FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
						(thold_periodDate BETWEEN '$idPeriodStart' and '$idPeriodEnd')";
		$r_deltholidays = mysqli_query($conhris,$q_deltholidays) or die(mysql_error());

		$q_delsundays 	= "DELETE FROM timekeepingdtr_sunday WHERE tdtrs_EmpID='$EmpID' and 
						(tdtrs_periodDate BETWEEN '$idPeriodStart' and '$idPeriodEnd')";
		$r_delsundays 	= mysqli_query($conhris,$q_delsundays) or die(mysql_error());

		$q_tholidayscnt = "SELECT COUNT(*) FROM timekeepingholidays WHERE tthol_periodDate between '$idPeriodStart' and '$idPeriodEnd'";
		$r_tholidayscnt = mysqli_query($conhris,$q_tholidayscnt) or die(mysql_error());
		$d_tholidayscnt = mysqli_fetch_row($r_tholidayscnt);

		while (strtotime($idPeriodStart) <= strtotime($idPeriodEnd)) {

			$mtka_particular = "";
			$mtka_type 		= "";
			$ratecategory 	= "";
			
			$notation 		= "";

			$salaryperhour 	= 0;
			$salarypertday 	= 0;

			$attlogtracking = 0;
			$attlognoinout 	= 0;

			$holidaypercent = 0;

			$numberofAttlog = 0;
			$totalhoursduty = 0;
			$totalwithpay 	= 0;

			$proratecount 	= 0;
			$chartercount 	= 0;

			$underconsume 	= 0;

			$totalwithotpay = 0;
			$totalcolspan 	= 13;
			$startDate 		= date("Y-m-d", strtotime($idPeriodStart));
			$startmonthDay  = strtoupper(date("M d", strtotime($startDate)));
			$currentweekday = date('w', strtotime($startDate));
			$q_tcurrentcnt 	= "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' and 
							tk_status='active' order by tk_time asc";
			$r_tcurrentcnt 	= mysqli_query($conhris,$q_tcurrentcnt) or die(mysql_error());
			$d_tcurrentcnt 	= mysqli_fetch_row($r_tcurrentcnt);
			$numberofcols 	= $totalcolspan - $d_tcurrentcnt[0];
			$counterattlog 	= $d_tcurrentcnt[0]%2;
			$firstincurrent = "";
			$lastoutcurrent = "";

			$currenttime 	= date('H:i');
			$noinouttype 	= "none";
			$tk_linkid 		= 0;

			$salaryperday 	= 0;
			
			$tk_id 			= 0;
			$equivalent 	= 0;

			$ttotaldutyhours = 0;

			$tschedulein 	= "08:00";
			$tscheduleout 	= "17:00";
			$dtrdutyHours 	= 8;

			$q_emprate 	= "SELECT empr_period, empr_basic, empr_cola FROM employmentrate WHERE empr_appID='$AppID' and empr_periodDate<='$startDate' 
						order by empr_periodDate desc limit 0,1";
			$r_emprate 	= mysqli_query($conhris,$q_emprate) or die(mysql_error());
			$d_emprate 	= mysqli_fetch_row($r_emprate);
			$rateperiod = $d_emprate[0];
			$rateamount = $d_emprate[1];
			$ratecola 	= $d_emprate[2];

			if($d_emprate[0] === "Daily Rate"){
				$salaryperhour 	= $d_emprate[1] / 8;
				$salarypertday 	= $d_emprate[1];
				$ratecategory 	= "DR";
			}else if($d_emprate[0] === "Package Rate"){
				$salaryperhour 	= (($d_emprate[1] / 313) * 12) / 8;
				$salarypertday 	= ($d_emprate[1] / 313) * 12;
				$ratecategory 	= "PR";
			}else if($d_emprate[0] === "Hourly Rate"){
				$salaryperhour 	= $d_emprate[1];
				$salarypertday 	= $d_emprate[1] * 8;
				$ratecategory 	= "HR";
			}

			$salarypertday 	= round($salarypertday,2);

			// $notation = $notation.' salary '.$salarypertday.' '.$d_emprate[0];

			$ttsd_tdhID 	= 0;
			$q_timeschedule = "SELECT * FROM timekeepingtimescheduler WHERE ttsd_EmpID='$EmpID' and 
							('".$startDate."' BETWEEN ttsd_periodStart and ttsd_periodEnd) order by ttsd_periodEnd desc limit 0,1";
			$r_timeschedule = mysqli_query($conhris,$q_timeschedule) or die(mysql_error());
			$d_timeschedule = mysqli_num_rows($r_timeschedule);
			if($d_timeschedule > 0 ){
				while($d_timeschedule = mysqli_fetch_assoc($r_timeschedule)) {
					$ttsd_tdhID 	= $d_timeschedule['ttsd_tdhID'];
					$ttsd_id 		= $d_timeschedule['ttsd_id'];
					// if($currentweekday == 0){
					// 	$tschedulein 	= date('H:i', strtotime("08:00"));
					// 	$tscheduleout 	= date('H:i', strtotime('+9 hours', strtotime($tschedulein)));
					// }else{
						$tschedulein 	= date('H:i', strtotime($d_timeschedule['ttsd_timein']));
						$tscheduleout 	= date('H:i', strtotime($d_timeschedule['ttsd_timeout']));
					// }
					
					if($ttsd_tdhID == 7){
						$totalhoursduty = 8;
						$dtrdutyHours 	= 0;
						if($currentweekday != 0){
							$regularduty 	= $regularduty + $totalhoursduty;
							$regularamount 	= $regularamount + $salarypertday;
						}
					}else{
						$dtrdutyHours 	= $d_timeschedule['ttsd_hours'];
					}
					// $notation = $notation.' ahw '.$tschedulein.'  and '.$tscheduleout;
				}
			}else{

				$q_timeschedule = "SELECT * FROM timekeepingtimescheduler WHERE ttsd_EmpID='$EmpID' and ttsd_tdhID in (1,7) and ttsd_periodDays=1
								order by ttsd_periodEnd limit 0,1";
				$r_timeschedule = mysqli_query($conhris,$q_timeschedule) or die(mysql_error());
				$d_timeschedule = mysqli_num_rows($r_timeschedule);
				if($d_timeschedule > 0 ){
					while($d_timeschedule = mysqli_fetch_assoc($r_timeschedule)) {
						$ttsd_tdhID 	= $d_timeschedule['ttsd_tdhID'];
						$ttsd_id 		= $d_timeschedule['ttsd_id'];
						// if($currentweekday == 0){
						// 	$tschedulein 	= date('H:i', strtotime("08:00"));
						// 	$tscheduleout 	= date('H:i', strtotime('+9 hours', strtotime($tschedulein)));
						// }else{
							$tschedulein 	= date('H:i', strtotime($d_timeschedule['ttsd_timein']));
							$tscheduleout 	= date('H:i', strtotime($d_timeschedule['ttsd_timeout']));
						// }
						
						if($ttsd_tdhID == 7){
							$totalhoursduty = 8;
							$dtrdutyHours 	= 0;
							if($currentweekday != 0){
								$regularduty 	= $regularduty + $totalhoursduty;
								$regularamount 	= $regularamount + $salarypertday;
							}
						}else{
							$dtrdutyHours 	= $d_timeschedule['ttsd_hours'];
						}
						
					}
				}

			}
			// $notation = $notation.' out '.$tscheduleout;
			// echo '<tr><td>'.$ttsd_tdhID.' '.$EmpID.' '.$ttsd_id.' '.$totalhoursduty.'<td/><tr/>';
			$workingSchedule 	= '('.round(date('h', strtotime($tschedulein))).'-'.round(date('h', strtotime($tscheduleout))).')';
			
			$q_tcurrentallcount = "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' and tk_remarks='attlog' 
								order by tk_time asc";
			$r_tcurrentallcount = mysqli_query($conhris,$q_tcurrentallcount) or die(mysql_error());
			$d_tcurrentallcount = mysqli_fetch_row($r_tcurrentallcount);

			if($d_tcurrentallcount[0] != 0){
				
				if($ratecola != 0){
					$colacounter = $colacounter + 1;
				}

				$notation 	= $notation.'
							<div data-bs-toggle="tooltip" data-bs-placement="top" title="list of Attlog">
	                            <a href="#" class="text-success text-end" 
	                            	id="lattlog#*#*#0#*#*#'.
	                            	$startDate.'#*#*#'.
	                            	$d_tcurrentallcount[0].'#*#*#'.
	                            	$d_tcurrentcnt[0].'#*#*#'.
	                            	$currenttime.'#*#*#'.
	                            	$noinouttype.'#*#*#'.
	                            	$tk_linkid.'#*#*#'.
	                            	$salarypertday.'">
	                            	<i class="ri-calendar-line align-bottom me-1"></i>
	                            </a>
	                        </div>
	                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Additional Penalty : No In&Out">
                                <a href="#" class="text-danger"
                                	id="noinout#*#*#'.
                                	$tk_id.'#*#*#'.
                                	$startDate.'#*#*#'.
        							$d_tcurrentallcount[0].'#*#*#'.
        							$d_tcurrentcnt[0].'#*#*#'.
    								$currenttime.'#*#*#'.
    								$noinouttype.'#*#*#'.
    								$tk_linkid.'#*#*#'.
    								$salarypertday.'">
                                	<i class="ri-add-circle-line align-bottom"></i>
                               	</a>
                            </div>';
			}

			$dActivitieshour 	= 0;
			$AActivitieshour 	= 0;

			$q_tactivities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka WHERE ta.ta_mtkaID=mtka.mtka_id 
							and ta.ta_empID='$EmpID' and (ta.ta_approvedRemark='approved' and ta.hr_remark<>'cancelled') and 
							('".$startDate."' BETWEEN ta.ta_periodStart and ta.ta_periodEnd) order by ta.ta_periodStart desc";
			$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
			$d_tactivities 	= mysqli_num_rows($r_tactivities);
			if($d_tactivities > 0 ){
				while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {

					$ta_id 				= $d_tactivities['ta_id'];
					$mtka_type 			= $d_tactivities['mtka_type'];
					$mtka_particular 	= trim($d_tactivities['mtka_particular']);
					$ta_particular 		= $d_tactivities['ta_particular'];
					$ta_periodDays 		= $d_tactivities['ta_periodDays'];
					if($ta_periodDays === "0.5"){
						$ttotaldutyhours = 4;
					}else{
						$ttotaldutyhours = 8;
					}

					if($mtka_particular === "Work on Rest Day"){

						$workonrestday 	= $workonrestday + $ttotaldutyhours;

					}else if($mtka_particular === "Absent"){

						$tdtra_salary 	= $salarypertday;
						$tdtra_amount 	= $salaryperhour * $ttotaldutyhours;
						$q_dtrabsentcnt = "SELECT COUNT(*) FROM timekeepingdtr_absences WHERE tdtra_EmpID='$EmpID' and tdtra_periodDate='$startDate'"; 
						$r_dtrabsentcnt = mysqli_query($conhris,$q_dtrabsentcnt) or die(mysql_error());
						$d_dtrabsentcnt = mysqli_fetch_row($r_dtrabsentcnt);
						if($d_dtrabsentcnt[0] == 0){
							$tdtra_serial 	= 'abs'.substr(uniqid(), 5, 8);
							$q_intdabsences = "INSERT INTO timekeepingdtr_absences VALUES(null,'$tdtra_serial','$EmpID','$periodYear',
											'$startDate','$tdtra_salary','$ttotaldutyhours','$tdtra_amount','$createdBy','$createdAt')";
							$r_intdabsences = mysqli_query($conhris,$q_intdabsences) or die(mysql_error());
						}
						$regularabsent 	= $regularabsent + $ttotaldutyhours;

					}else if($mtka_particular === "Suspension"){

						$tdtrs_salary 	= $salarypertday;
						$tdtrs_amount 	= $salaryperhour * $ttotaldutyhours;
						$q_dtrsuspensioncnt = "SELECT COUNT(*) FROM timekeepingdtr_suspension WHERE tdtrs_EmpID='$EmpID' and tdtrs_periodDate='$startDate'"; 
						$r_dtrsuspensioncnt = mysqli_query($conhris,$q_dtrsuspensioncnt) or die(mysql_error());
						$d_dtrsuspensioncnt = mysqli_fetch_row($r_dtrsuspensioncnt);
						if($d_dtrsuspensioncnt[0] == 0){
							$tdtrs_serial 	= 'sus'.substr(uniqid(), 5, 8);
							$q_intdsuspense = "INSERT INTO timekeepingdtr_absences VALUES(null,'$tdtrs_serial','$EmpID',
											'$periodYear','$startDate','$tdtrs_salary','$ttotaldutyhours','$tdtrs_amount',
											'$createdBy','$createdAt')";
							$r_intdsuspense = mysqli_query($conhris,$q_intdsuspense) or die(mysql_error());
						}
						$regsuspension 	= $regsuspension + $ttotaldutyhours;

					}else if($mtka_particular === "Miscarriage Leave" || $mtka_particular === "Maternity Leave" || $mtka_particular === "Indefinite Leave"){

						if($currentweekday != 0){
							$totalblankDays = $totalblankDays + 1;
							// $notation = $notation.' blank daw ';
						}

					}



					if($mtka_type === "approvedwithpay"){
						$totalwithpay 	= $totalwithpay + 1;
						$AActivitieshour = $ttotaldutyhours;
						$totalhoursduty = $totalhoursduty + $ttotaldutyhours;
						$bagdecolor 	= "success";
					}else{
						$totalwithotpay = $totalwithotpay + 1;
						// $totalhoursduty = $totalhoursduty + 0;
						$bagdecolor 	= "danger";
						$dActivitieshour = $ttotaldutyhours;
					}

					if($currentweekday == 0){

						$notation 	= $notation.'
									<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($mtka_particular).'">
	                                    <a href="#" class="text-white" 
	                                    	id="'.$mtka_particular.'#*#*#'.
	                                    	$ta_id.'#*#*#'.
		                                	$startDate.'#*#*#'.
	                            			$numberofAttlog.'#*#*#'.
	                            			$d_tcurrentcnt[0].'#*#*#'.
	                            			$currenttime.'#*#*#'.
	                            			$noinouttype.'#*#*#'.
	                            			$tk_linkid.'#*#*#'.
	                            			$salarypertday.'">
	                                    	<span class="badge badge-pill bg-'.$bagdecolor.'">'.$mtka_particular.', '.
											$ta_particular.', '.$ta_periodDays.'</span>
	                                    </a>
	                                </div>';

					}else{

						$notation 	= $notation.'
									<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($mtka_particular).'">
	                                    <a href="#" class="text-white" 
	                                    	id="'.$mtka_particular.'#*#*#'.
	                                    	$ta_id.'#*#*#'.
		                                	$startDate.'#*#*#'.
	                            			$numberofAttlog.'#*#*#'.
	                            			$d_tcurrentcnt[0].'#*#*#'.
	                            			$currenttime.'#*#*#'.
	                            			$noinouttype.'#*#*#'.
	                            			$tk_linkid.'#*#*#'.
	                            			$salarypertday.'">
	                                    	<span class="badge badge-pill bg-'.$bagdecolor.'">'.$mtka_particular.', '.
											$ta_particular.', '.$ta_periodDays.'</span>
	                                    </a>
	                                </div>';
					}
				}
			}

			$tuoUndertime	= 0;
			$q_tactivities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_empID='$EmpID' and (tuo_approvedRemark='approved' and 
							tuo_postedRemark<>'cancelled') and ('".$startDate."' BETWEEN tuo_periodStartDate and tuo_periodEndDate) 
							order by tuo_periodStartDate desc";
			$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
			$d_tactivities 	= mysqli_num_rows($r_tactivities);
			if($d_tactivities > 0 ){
				while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {

					$tou_id 		= $d_tactivities['tou_id'];
					$tuo_category 	= ucwords($d_tactivities['tuo_category']);
					$tuo_particular = trim($d_tactivities['tuo_particular']);
					$tuo_consume 	= trim($d_tactivities['tuo_consume']);
					$underoverStart = date('h:i A', strtotime($d_tactivities['tuo_periodStartTime']));
					$underoverEnd 	= date('h:i A', strtotime($d_tactivities['tuo_periodEndTime']));
					
					if($tuo_category === "Overtime"){
						$bagdecolor 	= "success";
						$totalovertime 	= $totalovertime + $tuo_consume;
						$countundertime = $countundertime + 1;

					}else{
						$bagdecolor 	= "danger";
						$totalundertime = $totalundertime + $tuo_consume;
						$underconsume 	= $underconsume + $tuo_consume;
						$countovertime 	= $countovertime + 1;
						$tuoUndertime 	= $tuo_consume;
					}

					$notation 	= $notation.'
								<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($tuo_category).'">
                                    <a href="#" class="text-white" 
                                    	id="'.$tuo_category.'#*#*#'.
                                    	$tou_id.'#*#*#'.
	                                	$startDate.'#*#*#'.
	                            		$numberofAttlog.'#*#*#'.
	                            		$d_tcurrentcnt[0].'#*#*#'.
	                            		$currenttime.'#*#*#'.
	                            		$noinouttype.'#*#*#'.
	                            		$tk_linkid.'#*#*#'.
	                            		$salarypertday.'">
                                    	<span class="badge badge-pill bg-'.$bagdecolor.'">'.$tuo_particular.', '.
										$underoverStart.'-'.$underoverEnd.', '.$tuo_consume.'</span>
                                    </a>
                                </div>';
				}
			}

			if($numberofcols != 0){

				$q_tstartcurrent 	= "SELECT * FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' and tk_status='active' 
									order by tk_time asc limit 0,1";
				$r_tstartcurrent 	= mysqli_query($conhris,$q_tstartcurrent) or die(mysql_error());
				$d_tstartcurrent 	= mysqli_num_rows($r_tstartcurrent);
				if($d_tstartcurrent > 0 ){
					while($d_tstartcurrent = mysqli_fetch_assoc($r_tstartcurrent)) {
						
						$firstincurrent = date("H:i", strtotime($d_tstartcurrent['tk_time']));
						$addoneHour 	= date("H:i", strtotime($tschedulein) + 60*60);
						$tremarks 		= strtoupper($d_tstartcurrent['tk_remarks']);

						if($firstincurrent <= $tschedulein){
							$firstincurrent = $tschedulein;
						}else if($addoneHour >= $firstincurrent){
							$firstincurrent = $tschedulein;
						}
					}
				}

				$q_tlastcurrent = "SELECT * FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' and tk_status='active' 
								order by tk_time desc limit 0,1";
				$r_tlastcurrent = mysqli_query($conhris,$q_tlastcurrent) or die(mysql_error());
				$d_tlastcurrent = mysqli_num_rows($r_tlastcurrent);
				if($d_tlastcurrent > 0 ){
					while($d_tlastcurrent = mysqli_fetch_assoc($r_tlastcurrent)) {
						$lastoutcurrent = date("H:i", strtotime($d_tlastcurrent['tk_time']));
						$tremarks 		= strtoupper($d_tlastcurrent['tk_remarks']);
					}
				}

				if($lastoutcurrent >= $tscheduleout){
					$lastoutcurrent = $tscheduleout;
				}

				$startdateandtime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$firstincurrent));
				$enddateandtime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$lastoutcurrent));
				$start_datetime 	= new DateTime($startdateandtime); 
				$gettotaldifference = $start_datetime->diff(new DateTime($enddateandtime));
				// $renderDutyHours 	= number_format(($gettotaldifference->h * 60 + $gettotaldifference->i) / 60, 2);
				$renderDutyHours 	= number_format(($gettotaldifference->h * 60 + $gettotaldifference->i) / 60, 2);
				if($renderDutyHours >= 5){
					$renderDutyHours = $renderDutyHours - 1;
				}
			}

			$totalhoursduty = $renderDutyHours + $tuoUndertime + $AActivitieshour;
			
			if($totalhoursduty >= 8){
				$totalhoursduty = 8;
			}

			if($dActivitieshour == 8){
				$totalhoursduty = 0;
			}else if($dActivitieshour == 4){
				// if($totalhoursduty == 0){
				// 	$totalhoursduty = 0;
				// 	$regularabsent 	= $regularabsent + $totalhoursduty;
				// }else{
					$totalhoursduty = 4;
				// }
			}else{
				$totalhoursduty = $totalhoursduty - $dActivitieshour;
			}

			echo '<tr>';

				echo '<td class="text-center">'.$startmonthDay.' *'.$ratecategory.''.$workingSchedule.'</td>';

				$zeroattlog = "";
				$oneattlog 	= "";

				if($d_tcurrentcnt[0] != 0){

					if($ttsd_tdhID == 1 || $ttsd_tdhID == 7){
						if($currentweekday != 0){
							$totalhoursduty = 8;
						}
					}

					$q_tcurrent = "SELECT * FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' and tk_status='active' 
								order by tk_time asc";
					$r_tcurrent = mysqli_query($conhris,$q_tcurrent) or die(mysql_error());
					$d_tcurrent = mysqli_num_rows($r_tcurrent);
					if($d_tcurrent > 0 ){
						while($d_tcurrent = mysqli_fetch_assoc($r_tcurrent)) {

							$tk_id 			= $d_tcurrent['tk_id'];
							$tk_linkid 		= $d_tcurrent['tk_linkid'];
							$tremarks 		= ucwords($d_tcurrent['tk_remarks']);
							$numberofAttlog = $numberofAttlog + 1;
							$attlogcounter 	= $numberofAttlog%2;
							$currenttime 	= date("H:i", strtotime($d_tcurrent['tk_time']));
							$noinouttype 	= "none";
							$lateminutes 	= 0;

							echo '
								<td class="text-center" width="9%" style="text-align: center; vertical-align: middle;">
							';	

	                            echo '
	                            	<div class="flex-shrink-0">
	                                    <div class="hstack gap-1">';

		                                    if($dtrdutyHours == 0){

		                                    	if($tremarks === "Tracking"){

													$attlogtracking = $attlogtracking + 1;
													echo '
														<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
							                                <a href="#" class="text-primary"
							                                	id='.$tremarks.'#*#*#'.
							                                	$tk_id.'#*#*#'.
							                                	$startDate.'#*#*#'.
				                            					$numberofAttlog.'#*#*#'.
				                            					$d_tcurrentcnt[0].'#*#*#'.
		                            							$currenttime.'#*#*#'.
		                            							$noinouttype.'#*#*#'.
		                            							$tk_linkid.'#*#*#'.
		                            							$salarypertday.'">
							                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
							                               	</a>
							                            </div>
													';

												}else if($tremarks === "Noinout"){

													$attlognoinout 	= $attlognoinout + 1;
													$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
													$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
													$d_tnoinout = mysqli_num_rows($r_tnoinout);
													if($d_tnoinout > 0 ){
														while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
															$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
														}
													}else{
														$noinouttype 	= "No Available Penalty";
													}

													echo '
														<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
							                                <a href="#" class="text-primary"
							                                	id="noinoutedit#*#*#'.
							                                	$tk_id.'#*#*#'.
							                                	$startDate.'#*#*#'.
				                            					$numberofAttlog.'#*#*#'.
				                            					$d_tcurrentcnt[0].'#*#*#'.
		                            							$currenttime.'#*#*#'.
		                            							$noinouttype.'#*#*#'.
		                            							$tk_linkid.'#*#*#'.
		                            							$salarypertday.'">
							                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
							                               	</a>
							                            </div>
													';

													echo '
														<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
							                                <a href="#" class="text-danger"
							                                	id="noinoutdelete#*#*#'.
							                                	$tk_id.'#*#*#'.
							                                	$startDate.'#*#*#'.
		                            							$numberofAttlog.'#*#*#'.
		                            							$d_tcurrentcnt[0].'#*#*#'.
		                            							$currenttime.'#*#*#'.
		                            							$noinouttype.'#*#*#'.
		                            							$tk_linkid.'#*#*#'.
		                            							$salarypertday.'">
							                                	<i class="ri-delete-bin-2-line align-bottom"></i>
							                               	</a>
							                            </div>
													';

												}else{

													echo '
														<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
							                                <a href="#" class="text-dark"
							                                	id='.$tremarks.'#*#*#'.
							                                	$tk_id.'#*#*#'.
							                                	$startDate.'#*#*#'.
				                            					$numberofAttlog.'#*#*#'.
				                            					$d_tcurrentcnt[0].'#*#*#'.
		                            							$currenttime.'#*#*#'.
		                            							$noinouttype.'#*#*#'.
		                            							$tk_linkid.'#*#*#'.
		                            							$salarypertday.'">
							                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
							                               	</a>		
							                            </div>
													';

												}

		                                    }else{

		                                    	if($d_tcurrentcnt[0] == 1){

		                                        	echo '
		                                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Penalty : No In&Out">
							                                <a href="#" class="text-danger"
							                                	id="noinout#*#*#'.
							                                	$tk_id.'#*#*#'.
							                                	$startDate.'#*#*#'.
		                            							$numberofAttlog.'#*#*#'.
		                            							$d_tcurrentcnt[0].'#*#*#'.
	                            								$currenttime.'#*#*#'.
	                            								$noinouttype.'#*#*#'.
	                            								$tk_linkid.'#*#*#'.
	                            								$salarypertday.'">
							                                	<i class="ri-add-circle-line align-bottom"></i>
							                               	</a>
							                            </div>

														<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
							                                <a href="#" class="text-dark"
							                                	id='.$tremarks.'#*#*#'.
							                                	$tk_id.'#*#*#'.
							                                	$startDate.'#*#*#'.
				                            					$numberofAttlog.'#*#*#'.
				                            					$d_tcurrentcnt[0].'#*#*#'.
		                            							$currenttime.'#*#*#'.
		                            							$noinouttype.'#*#*#'.
		                            							$tk_linkid.'#*#*#'.
                        										$salarypertday.'">
							                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
							                               	</a>		
							                            </div>
													';

												}else if(date("H:i", strtotime($d_tcurrent['tk_time'])) > $tschedulein){

													if($numberofAttlog == 1){

														// $tschedulein 
														// $currenttime

														$datetime_1 = $startDate.' '.$tschedulein; 
														$datetime_2 = $startDate.' '.$currenttime; 
														$start_datetime = new DateTime($datetime_1); 
														$diff = $start_datetime->diff(new DateTime($datetime_2));
														$minutes 	= $diff->i;
														$hours 		= $diff->h * 60;
														$lateminutes = $hours + $minutes;

														if($tschedulein < $currenttime){

															if($tremarks === "Tracking"){

																$attlogtracking = $attlogtracking + 1;
																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
										                                <a href="#" class="text-primary"
										                                	id='.$tremarks.'#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
					                            							$salarypertday.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>
										                            </div>
																';

															}else if($tremarks === "Noinout"){

																$attlognoinout 	= $attlognoinout + 1;
																$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
																$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
																$d_tnoinout = mysqli_num_rows($r_tnoinout);
																if($d_tnoinout > 0 ){
																	while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																		$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																	}
																}else{
																	$noinouttype 	= "No Available Penalty";
																}

																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
										                                <a href="#" class="text-primary"
										                                	id="noinoutedit#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
					                            							$salarypertday.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>
										                            </div>
																';

																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
										                                <a href="#" class="text-danger"
										                                	id="noinoutdelete#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
					                            							$numberofAttlog.'#*#*#'.
					                            							$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
					                            							$salarypertday.'">
										                                	<i class="ri-delete-bin-2-line align-bottom"></i>
										                               	</a>
										                            </div>
																';

															}else{

																// for late trap here
																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Late Penalty">
										                                <a href="#" class="text-dark"
										                                	id="newlate#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$tschedulein.'#*#*#'.
					                            							$lateminutes.'">
										                                	<b class="text-dark">'.
										                                	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).' </b> 
										                                	<span class="badge badge-pill bg-danger">'.$lateminutes.'</span>
										                               	</a>		
										                            </div>
																';

															}

														}else{


															if($tremarks === "Tracking"){

																$attlogtracking = $attlogtracking + 1;
																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
										                                <a href="#" class="text-primary"
										                                	id='.$tremarks.'#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
		                            										$salarypertday.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>
										                            </div>
																';

															}else if($tremarks === "Noinout"){

																$attlognoinout 	= $attlognoinout + 1;
																$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
																$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
																$d_tnoinout = mysqli_num_rows($r_tnoinout);
																if($d_tnoinout > 0 ){
																	while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																		$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																	}
																}else{
																	$noinouttype 	= "No Available Penalty";
																}

																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
										                                <a href="#" class="text-primary"
										                                	id="noinoutedit#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
		                            										$salarypertday.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>
										                            </div>
																';

																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
										                                <a href="#" class="text-danger"
										                                	id="noinoutdelete#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
					                            							$numberofAttlog.'#*#*#'.
					                            							$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
		                            										$salarypertday.'">
										                                	<i class="ri-delete-bin-2-line align-bottom"></i>
										                               	</a>
										                            </div>
																';

															}else{

																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
										                                <a href="#" class="text-dark"
										                                	id='.$tremarks.'#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
		                            										$salarypertday.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>		
										                            </div>
																';

															}


														}

														$oneattlog = date("H:i:s", strtotime($d_tcurrent['tk_time']));

													}else if($attlogcounter == 0){

														if($tremarks === "Tracking"){

															$attlogtracking = $attlogtracking + 1;
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
									                                <a href="#" class="text-primary"
									                                	id='.$tremarks.'#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'#*#*#'.
		                            									$salarypertday.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>
									                            </div>
															';

														}else if($tremarks === "Noinout"){

															$attlognoinout 	= $attlognoinout + 1;
															$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
															$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
															$d_tnoinout = mysqli_num_rows($r_tnoinout);
															if($d_tnoinout > 0 ){
																while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																	$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																}
															}else{
																$noinouttype 	= "No Available Penalty";
															}
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
									                                <a href="#" class="text-primary"
									                                	id="noinoutedit#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'#*#*#'.
		                            									$salarypertday.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>
									                            </div>
															';

															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
									                                <a href="#" class="text-danger"
									                                	id="noinoutdelete#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
				                            							$numberofAttlog.'#*#*#'.
				                            							$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'#*#*#'.
		                            									$salarypertday.'">
									                                	<i class="ri-delete-bin-2-line align-bottom"></i>
									                               	</a>
									                            </div>
															';

														}else{

															
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
									                                <a href="#" class="text-dark"
									                                	id='.$tremarks.'#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'#*#*#'.
		                            									$salarypertday.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>		
									                            </div>
															';

														}

														$zeroattlog = date("H:i", strtotime($d_tcurrent['tk_time']));

													}else if($attlogcounter == 1 and $numberofAttlog >= 3){

														if($numberofAttlog == $d_tcurrentcnt[0]){

															echo '
				                                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Penalty : No In&Out">
									                                <a href="#" class="text-danger"
									                                	id="noinout#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
				                            							$numberofAttlog.'#*#*#'.
				                            							$d_tcurrentcnt[0].'#*#*#'.
			                            								$currenttime.'#*#*#'.
			                            								$noinouttype.'#*#*#'.
			                            								$tk_linkid.'#*#*#'.
			                            								$salarypertday.'">
									                                	<i class="ri-add-circle-line align-bottom"></i>
									                               	</a>
									                            </div>
															';

															if($tremarks === "Tracking"){

																$attlogtracking = $attlogtracking + 1;
																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
										                                <a href="#" class="text-primary"
										                                	id='.$tremarks.'#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
                            												$salarypertday.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>
										                            </div>
																';

															}else if($tremarks === "Noinout"){

																$attlognoinout 	= $attlognoinout + 1;
																$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
																$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
																$d_tnoinout = mysqli_num_rows($r_tnoinout);
																if($d_tnoinout > 0 ){
																	while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																		$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																	}
																}else{
																	$noinouttype 	= "No Available Penalty";
																}
																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
										                                <a href="#" class="text-primary"
										                                	id="noinoutedit#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
                            												$salarypertday.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>
										                            </div>
																';

																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
										                                <a href="#" class="text-danger"
										                                	id="noinoutdelete#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
					                            							$numberofAttlog.'#*#*#'.
					                            							$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
                            												$salarypertday.'">
										                                	<i class="ri-delete-bin-2-line align-bottom"></i>
										                               	</a>
										                            </div>
																';

															}else{

																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
										                                <a href="#" class="text-dark"
										                                	id='.$tremarks.'#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'#*#*#'.
                            												$salarypertday.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>		
										                            </div>
																';

															}

														}else{

															$lcurrenttime = date("H:i:s", strtotime($d_tcurrent['tk_time']));

															$startTime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$zeroattlog));
															$endTime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$lcurrenttime));

															$tstartTime = new DateTime($startTime); 
															$tstartDiff = $tstartTime->diff(new DateTime($endTime));
															$startmins 	= (($tstartDiff->h * 60 + $tstartDiff->i) / 60) * 60;

															if($startmins > 60){
																$lateminutes = $startmins - 60;

																if($tremarks === "Tracking"){

																	$attlogtracking = $attlogtracking + 1;

																	echo '
																		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
											                                <a href="#" class="text-primary"
											                                	id='.$tremarks.'#*#*#'.
											                                	$tk_id.'#*#*#'.
											                                	$startDate.'#*#*#'.
								                            					$numberofAttlog.'#*#*#'.
								                            					$d_tcurrentcnt[0].'#*#*#'.
						                            							$currenttime.'#*#*#'.
						                            							$noinouttype.'#*#*#'.
						                            							$tk_linkid.'#*#*#'.
			                            										$salarypertday.'">
						                            							<b class="text-dark">'.
											                                	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).' </b> 
											                                	<span class="badge badge-pill bg-danger">'.$lateminutes.'</span>
											                               	</a>
											                            </div>
																	';

																}else if($tremarks === "Noinout"){

																	$attlognoinout 	= $attlognoinout + 1;
																	$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
																	$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
																	$d_tnoinout = mysqli_num_rows($r_tnoinout);
																	if($d_tnoinout > 0 ){
																		while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																			$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																		}
																	}else{
																		$noinouttype 	= "No Available Penalty";
																	}
																	echo '
																		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
											                                <a href="#" class="text-primary"
											                                	id="noinoutedit#*#*#'.
											                                	$tk_id.'#*#*#'.
											                                	$startDate.'#*#*#'.
								                            					$numberofAttlog.'#*#*#'.
								                            					$d_tcurrentcnt[0].'#*#*#'.
						                            							$currenttime.'#*#*#'.
						                            							$noinouttype.'#*#*#'.
						                            							$tk_linkid.'#*#*#'.
			                            										$salarypertday.'">
						                            							<b class="text-dark">'.
											                                	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).' </b> 
											                                	<span class="badge badge-pill bg-danger">'.$lateminutes.'</span>
											                               	</a>
											                            </div>
																	';

																	echo '
																		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
											                                <a href="#" class="text-danger"
											                                	id="noinoutdelete#*#*#'.
											                                	$tk_id.'#*#*#'.
											                                	$startDate.'#*#*#'.
						                            							$numberofAttlog.'#*#*#'.
						                            							$d_tcurrentcnt[0].'#*#*#'.
						                            							$currenttime.'#*#*#'.
						                            							$noinouttype.'#*#*#'.
						                            							$tk_linkid.'#*#*#'.
			                            										$salarypertday.'">
											                                	<i class="ri-delete-bin-2-line align-bottom"></i>
											                               	</a>
											                            </div>
																	';

																}else{

																	echo '
																		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Late Penalty">
											                                <a href="#" class="text-dark"
											                                	id="newlate#*#*#'.
											                                	$tk_id.'#*#*#'.
											                                	$startDate.'#*#*#'.
								                            					$numberofAttlog.'#*#*#'.
								                            					$d_tcurrentcnt[0].'#*#*#'.
						                            							$currenttime.'#*#*#'.
						                            							$zeroattlog.'#*#*#'.
						                            							$lateminutes.'">
						                            							<b class="text-dark">'.
											                                	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).' </b> 
											                                	<span class="badge badge-pill bg-danger">'.$lateminutes.'</span>
											                               	</a>		
											                            </div>
																	';

																}
																	

															}else{

																$midmorningfrom = date('H:i:s', strtotime('9:00:00'));
																$midmorningend 	= date('H:i:s', strtotime('10:30:00'));
																$midafterfrom 	= date('H:i:s', strtotime('15:00:00'));
																$midafterend 	= date('H:i:s', strtotime('16:00:00'));

																if($zeroattlog > $midmorningfrom && $zeroattlog < $midmorningend || $zeroattlog > $midafterfrom && $zeroattlog < $midafterend){

																	if($startmins > 15){

																		$lateminutes = $startmins - 15;
																		echo '
																			<div data-bs-toggle="tooltip" data-bs-placement="top" title="Late Penalty">
												                                <a href="#" class="text-dark"
												                                	id="newlate#*#*#'.
												                                	$tk_id.'#*#*#'.
												                                	$startDate.'#*#*#'.
									                            					$numberofAttlog.'#*#*#'.
									                            					$d_tcurrentcnt[0].'#*#*#'.
							                            							$currenttime.'#*#*#'.
							                            							$zeroattlog.'#*#*#'.
							                            							$lateminutes.'">
							                            							<b class="text-dark">'.
												                                	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).' </b> 
												                                	<span class="badge badge-pill bg-danger">'.$lateminutes.'</span>
												                               	</a>		
												                            </div>
																		';

																	}else{

																		if($tremarks === "Tracking"){

																			$attlogtracking = $attlogtracking + 1;
																			echo '
																				<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
													                                <a href="#" class="text-primary"
													                                	id='.$tremarks.'#*#*#'.
													                                	$tk_id.'#*#*#'.
													                                	$startDate.'#*#*#'.
										                            					$numberofAttlog.'#*#*#'.
										                            					$d_tcurrentcnt[0].'#*#*#'.
								                            							$currenttime.'#*#*#'.
								                            							$noinouttype.'#*#*#'.
								                            							$tk_linkid.'#*#*#'.
			                            												$salarypertday.'">
													                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
													                               	</a>
													                            </div>
																			';

																		}else if($tremarks === "Noinout"){

																			$attlognoinout 	= $attlognoinout + 1;
																			$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
																			$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
																			$d_tnoinout = mysqli_num_rows($r_tnoinout);
																			if($d_tnoinout > 0 ){
																				while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																					$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																				}
																			}else{
																				$noinouttype 	= "No Available Penalty";
																			}
																			echo '
																				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
													                                <a href="#" class="text-primary"
													                                	id="noinoutedit#*#*#'.
													                                	$tk_id.'#*#*#'.
													                                	$startDate.'#*#*#'.
										                            					$numberofAttlog.'#*#*#'.
										                            					$d_tcurrentcnt[0].'#*#*#'.
								                            							$currenttime.'#*#*#'.
								                            							$noinouttype.'#*#*#'.
								                            							$tk_linkid.'#*#*#'.
			                            												$salarypertday.'">
													                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
													                               	</a>
													                            </div>
																			';

																			echo '
																				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
													                                <a href="#" class="text-danger"
													                                	id="noinoutdelete#*#*#'.
													                                	$tk_id.'#*#*#'.
													                                	$startDate.'#*#*#'.
								                            							$numberofAttlog.'#*#*#'.
								                            							$d_tcurrentcnt[0].'#*#*#'.
								                            							$currenttime.'#*#*#'.
								                            							$noinouttype.'#*#*#'.
								                            							$tk_linkid.'#*#*#'.
			                            												$salarypertday.'">
													                                	<i class="ri-delete-bin-2-line align-bottom"></i>
													                               	</a>
													                            </div>
																			';

																		}else{

																			echo '
																				<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
													                                <a href="#" class="text-dark"
													                                	id='.$tremarks.'#*#*#'.
													                                	$tk_id.'#*#*#'.
													                                	$startDate.'#*#*#'.
										                            					$numberofAttlog.'#*#*#'.
										                            					$d_tcurrentcnt[0].'#*#*#'.
								                            							$currenttime.'#*#*#'.
								                            							$noinouttype.'#*#*#'.
								                            							$tk_linkid.'#*#*#'.
			                            												$salarypertday.'">
													                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
													                               	</a>		
													                            </div>
																			';

																		}

																	}

																}else{

																	if($tremarks === "Tracking"){

																		$attlogtracking = $attlogtracking + 1;
																		echo '
																			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
												                                <a href="#" class="text-primary"
												                                	id='.$tremarks.'#*#*#'.
												                                	$tk_id.'#*#*#'.
												                                	$startDate.'#*#*#'.
									                            					$numberofAttlog.'#*#*#'.
									                            					$d_tcurrentcnt[0].'#*#*#'.
							                            							$currenttime.'#*#*#'.
							                            							$noinouttype.'#*#*#'.
							                            							$tk_linkid.'#*#*#'.
			                            											$salarypertday.'">
												                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
												                               	</a>
												                            </div>
																		';

																	}else if($tremarks === "Noinout"){

																		$attlognoinout 	= $attlognoinout + 1;
																		$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
																		$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
																		$d_tnoinout = mysqli_num_rows($r_tnoinout);
																		if($d_tnoinout > 0 ){
																			while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																				$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																			}
																		}else{
																			$noinouttype 	= "No Available Penalty";
																		}
																		echo '
																			<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
												                                <a href="#" class="text-primary"
												                                	id="noinoutedit#*#*#'.
												                                	$tk_id.'#*#*#'.
												                                	$startDate.'#*#*#'.
									                            					$numberofAttlog.'#*#*#'.
									                            					$d_tcurrentcnt[0].'#*#*#'.
							                            							$currenttime.'#*#*#'.
							                            							$noinouttype.'#*#*#'.
							                            							$tk_linkid.'#*#*#'.
			                            											$salarypertday.'">
												                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
												                               	</a>
												                            </div>
																		';

																		echo '
																			<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
												                                <a href="#" class="text-danger"
												                                	id="noinoutdelete#*#*#'.
												                                	$tk_id.'#*#*#'.
												                                	$startDate.'#*#*#'.
							                            							$numberofAttlog.'#*#*#'.
							                            							$d_tcurrentcnt[0].'#*#*#'.
							                            							$currenttime.'#*#*#'.
							                            							$noinouttype.'#*#*#'.
							                            							$tk_linkid.'#*#*#'.
			                            											$salarypertday.'">
												                                	<i class="ri-delete-bin-2-line align-bottom"></i>
												                               	</a>
												                            </div>
																		';

																	}else{

																		echo '
																			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
												                                <a href="#" class="text-dark"
												                                	id='.$tremarks.'#*#*#'.
												                                	$tk_id.'#*#*#'.
												                                	$startDate.'#*#*#'.
									                            					$numberofAttlog.'#*#*#'.
									                            					$d_tcurrentcnt[0].'#*#*#'.
							                            							$currenttime.'#*#*#'.
							                            							$noinouttype.'#*#*#'.
							                            							$tk_linkid.'#*#*#'.
			                            											$salarypertday.'">
												                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
												                               	</a>		
												                            </div>
																		';

																	}

																}
															}

														}
															
													}else{

														if($tremarks === "Tracking"){

															$attlogtracking = $attlogtracking + 1;
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
									                                <a href="#" class="text-primary"
									                                	id='.$tremarks.'#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'#*#*#'.
				                            							$salarypertday.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>
									                            </div>
															';

														}else if($tremarks === "Noinout"){

															$attlognoinout 	= $attlognoinout + 1;
															$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
															$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
															$d_tnoinout = mysqli_num_rows($r_tnoinout);
															if($d_tnoinout > 0 ){
																while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																	$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																}
															}else{
																$noinouttype 	= "No Available Penalty";
															}
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
									                                <a href="#" class="text-primary"
									                                	id="noinoutedit#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'#*#*#'.
				                            							$salarypertday.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>
									                            </div>
															';

															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
									                                <a href="#" class="text-danger"
									                                	id="noinoutdelete#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
				                            							$numberofAttlog.'#*#*#'.
				                            							$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'#*#*#'.
		                            									$salarypertday.'">
									                                	<i class="ri-delete-bin-2-line align-bottom"></i>
									                               	</a>
									                            </div>
															';

														}else{

															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
									                                <a href="#" class="text-dark"
									                                	id='.$tremarks.'#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'#*#*#'.
		                            									$salarypertday.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>		
									                            </div>
															';

														}

													}

												}else{

													if($tremarks === "Tracking"){

														$attlogtracking = $attlogtracking + 1;
														echo '
															<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
								                                <a href="#" class="text-primary"
								                                	id='.$tremarks.'#*#*#'.
								                                	$tk_id.'#*#*#'.
								                                	$startDate.'#*#*#'.
					                            					$numberofAttlog.'#*#*#'.
					                            					$d_tcurrentcnt[0].'#*#*#'.
			                            							$currenttime.'#*#*#'.
			                            							$noinouttype.'#*#*#'.
			                            							$tk_linkid.'#*#*#'.
			                            							$salarypertday.'">
								                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
								                               	</a>
								                            </div>
														';

													}else if($tremarks === "Noinout"){

														$attlognoinout 	= $attlognoinout + 1;
														$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
														$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
														$d_tnoinout = mysqli_num_rows($r_tnoinout);
														if($d_tnoinout > 0 ){
															while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
															}
														}else{
															$noinouttype 	= "No Available Penalty";
														}
														echo '
															<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
								                                <a href="#" class="text-primary"
								                                	id="noinoutedit#*#*#'.
								                                	$tk_id.'#*#*#'.
								                                	$startDate.'#*#*#'.
					                            					$numberofAttlog.'#*#*#'.
					                            					$d_tcurrentcnt[0].'#*#*#'.
			                            							$currenttime.'#*#*#'.
			                            							$noinouttype.'#*#*#'.
			                            							$tk_linkid.'#*#*#'.
			                            							$salarypertday.'">
								                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
								                               	</a>
								                            </div>
														';

														echo '
															<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
								                                <a href="#" class="text-danger"
								                                	id="noinoutdelete#*#*#'.
								                                	$tk_id.'#*#*#'.
								                                	$startDate.'#*#*#'.
			                            							$numberofAttlog.'#*#*#'.
			                            							$d_tcurrentcnt[0].'#*#*#'.
			                            							$currenttime.'#*#*#'.
			                            							$noinouttype.'#*#*#'.
			                            							$tk_linkid.'#*#*#'.
			                            							$salarypertday.'">
								                                	<i class="ri-delete-bin-2-line align-bottom"></i>
								                               	</a>
								                            </div>
														';

													}else{

														echo '
															<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
								                                <a href="#" class="text-dark"
								                                	id='.$tremarks.'#*#*#'.
								                                	$tk_id.'#*#*#'.
								                                	$startDate.'#*#*#'.
					                            					$numberofAttlog.'#*#*#'.
					                            					$d_tcurrentcnt[0].'#*#*#'.
			                            							$currenttime.'#*#*#'.
			                            							$noinouttype.'#*#*#'.
			                            							$tk_linkid.'#*#*#'.
			                            							$salarypertday.'">
								                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
								                               	</a>		
								                            </div>
														';

													}
													
													if($attlogcounter == 0){

														$zeroattlog = date("H:i", strtotime($d_tcurrent['tk_time']));

													}

												}

											}
												

	                                   echo '
	                                   </div>
	                                </div>
	                            ';
								

							echo '
								</td>
							';

						}
					}

					$q_ttardiness 	= "SELECT * FROM timekeepingtardiness WHERE late_EmpID='$EmpID' and late_periodDate='$startDate'";
					$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
					$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
					if($d_ttardiness > 0 ){
						while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
							$late_id 		= $d_ttardiness['late_id'];
							$late_minutes 	= trim($d_ttardiness['late_minutes']);
							$late_timestart = date('h:i A', strtotime($d_ttardiness['late_timestart']));
							$late_timesend 	= date('h:i A', strtotime($d_ttardiness['late_timesend']));

							$regularlates 	= $regularlates + $late_minutes;
							
							$notation 	= $notation.'
										<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Penalty">
		                                    <a href="#" class="text-white" 
		                                    	id="removelate#*#*#'.
		                                    	$late_id.'#*#*#'.
			                                	$startDate.'#*#*#'.
			                            		$numberofAttlog.'#*#*#'.
			                            		$d_tcurrentcnt[0].'#*#*#'.
			                            		$late_timestart.'#*#*#'.
			                            		$late_timesend.'#*#*#'.
			                            		$late_minutes.'">
		                                    	<span class="badge badge-pill bg-danger">late: '.
												$late_timesend.', '.$late_minutes.' min(s)</span>
		                                    </a>
		                                </div>';
						}
					}

				}

				$q_ttracking = "SELECT * FROM timekeepingtracking WHERE tktr_periodDate='$startDate' and tktr_empID='$EmpID' and 
							tktr_remark='approvedwithpay' order by tktr_periodDate asc";
				$r_ttracking = mysqli_query($conhris,$q_ttracking) or die(mysql_error());
				$d_ttracking = mysqli_num_rows($r_ttracking);
				if($d_ttracking > 0 ){
					while($d_ttracking = mysqli_fetch_assoc($r_ttracking)) {
						$tktr_id 			= $d_ttracking['tktr_id'];
						$periodDate 		= date('d M, Y',strtotime($startDate));
						$tktr_particular 	= htmlspecialchars_decode($d_ttracking['tktr_particular'], ENT_QUOTES);
						$tktr_startTime 	= date('h:iA', strtotime($d_ttracking['tktr_startTime']));
						$tktr_endTime 		= date('h:iA', strtotime($d_ttracking['tktr_endTime']));
						$altktr_startTime 	= date('H:i', strtotime($d_ttracking['tktr_startTime']));
						$altktr_endTime 	= date('H:i', strtotime($d_ttracking['tktr_endTime']));
						$tktr_mtkthAttlog 	= $d_ttracking['tktr_mtkthAttlog'];
						$tktr_mtkthID 		= $d_ttracking['tktr_mtkthID'];

						if($tktr_mtkthAttlog == 0){
							$timeparticular = "";
						}else if($tktr_mtkthAttlog == 1){
							$timeparticular = ', '.$tktr_startTime;
						}else if($tktr_mtkthAttlog == 2){
							$timeparticular = ', '.$tktr_startTime.' - '.$tktr_endTime;
						}

						$q_trackingcategory = "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID' 
											order by mtkth_particular asc";
						$r_trackingcategory = mysqli_query($conhris,$q_trackingcategory) or die(mysql_error());
						$d_trackingcategory = mysqli_num_rows($r_trackingcategory);
						if($d_trackingcategory > 0 ){
							while($d_trackingcategory = mysqli_fetch_assoc($r_trackingcategory)) {
								if($d_trackingcategory['mtkth_attlog'] == 0){
									$totalLogs = "No";
								}else{
									$totalLogs = $d_trackingcategory['mtkth_attlog'];
								}
								$mtkth_particular 	= $d_trackingcategory['mtkth_particular'];
								$almtkth_particular = strtoupper($d_trackingcategory['mtkth_particular']).', '.$totalLogs.' Attlog';
							}
						}else{
							$mtkth_particular 	= "Error";
							$almtkth_particular = "Error";
						}

						if($mtkth_particular === "Prorate"){
							$proratecount 	= 1;
							$timeparticular = ', '.$tktr_particular;
						}

						if($mtkth_particular === "Charter Day"){
							$chartercount 	= 1;
							$timeparticular = ', '.$tktr_particular;
						}


						$tnotation 	= $mtkth_particular.''.$timeparticular;
						$notation 	= $notation.'
									<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Tracking Slip">
	                                    <a href="#" class="text-white" 
	                                    	id="trackingedit#*#*#'.
			                            	$tktr_id.'#*#*#'.
		                                	$periodDate.'#*#*#'.
		                            		$altktr_startTime.'#*#*#'.
		                            		$altktr_endTime.'#*#*#'.
		                            		$almtkth_particular.'#*#*#'.
		                            		$tktr_mtkthAttlog.'#*#*#'.
		                            		$tktr_particular.'">
	                                    	<span class="badge badge-pill bg-primary" data-key="t-hot">'.$tnotation.'</span>
	                                    </a>
	                                </div>
	                                <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel Tracking Slip">
		                                <a href="#" class="text-danger"
		                                	id="trackingremove#*#*#'.
			                            	$tktr_id.'#*#*#'.
		                                	$startDate.'#*#*#'.
		                            		$mtkth_particular.'#*#*#'.
		                            		$timeparticular.'#*#*#'.
		                            		$currenttime.'#*#*#'.
		                            		$noinouttype.'#*#*#'.
		                            		$tktr_mtkthID.'">
		                                	<i class="ri-delete-bin-2-line align-bottom"></i>
		                               	</a>
		                            </div>';
					}
				}

				if($attlognoinout != 0){

					$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_periodDate='$startDate' and tnio_EmpID='$EmpID' 
								order by tnio_periodTime asc";
					$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
					$d_tnoinout = mysqli_num_rows($r_tnoinout);
					if($d_tnoinout > 0 ){
						while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
							$tnio_id 			= $d_tnoinout['tnio_id'];
							$tnio_remark 		= strtolower($d_tnoinout['tnio_remark']);
							$tnio_periodTime 	= date('h:iA', strtotime($d_tnoinout['tnio_periodTime']));
							$currenttime 		= date('H:i', strtotime($d_tnoinout['tnio_periodTime']));
							$tnio_penalty 		= $d_tnoinout['tnio_penalty'];
							$penaltynotation 	= $tnio_remark.', '.$tnio_periodTime.', *'.$tnio_penalty;

							$notation 	= $notation.'
										<div data-bs-toggle="tooltip" data-bs-placement="top" title="Penalty Noinout">
		                                    <a href="#" class="text-white" 
		                                    	id="showpenalty#*#*#'.
				                            	$tk_id.'#*#*#'.
			                                	$startDate.'#*#*#'.
			                            		$numberofAttlog.'#*#*#'.
			                            		$d_tcurrentcnt[0].'#*#*#'.
			                            		$currenttime.'#*#*#'.
			                            		$noinouttype.'#*#*#'.
			                            		$tnio_id.'">
		                                    	<span class="badge badge-pill bg-danger" data-key="t-hot">'.$penaltynotation.'</span>
		                                    </a>
		                                </div>';
						}
					}

				}


				if($chartercount != 0){

					$arrTemp 		= explode(":", $lastoutcurrent);
					$spancolor 		= "success";
					$equivalent 	= "30%";
					$thold_particular = htmlspecialchars(strtoupper($mtkth_particular), ENT_QUOTES);
					$holidaypercent = 0.3;
					$totalhoursduty = floor($totalhoursduty);

					if($totalhoursduty >= 8){

						if($d_emprate[0] === "Daily Rate"){

							$thold_salary 	= $salarypertday;
							$getthirtyrate 	= ' ('.number_format($thold_salary * 0.3, 2).')';
							$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
											thold_periodDate='$startDate' and thold_type='specialnon'"; 
							$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
							$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
							if($d_tdholidayscnt[0] == 0){
								$thold_serial 	= 'char'.substr(uniqid(), 5, 8);
								$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
												'$periodYear','$startDate','$thold_particular','specialnon','$holidaypercent',
												'$thold_salary','$createdBy','$createdAt')";
								$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
								$thold_id 		= mysqli_insert_id($conhris);
							}else{
								$q_mtdholidays 	= "SELECT thold_id FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
												thold_periodDate='$startDate' and thold_type='specialnon'"; 
								$r_mtdholidays 	= mysqli_query($conhris,$q_mtdholidays) or die(mysql_error());
								$d_mtdholidays 	= mysqli_fetch_row($r_mtdholidays);
								$thold_id 		= $d_mtdholidays[0];
							}
							$regularholiday = $regularholiday + 1;

							$notation 	= $notation.'
										<div data-bs-toggle="tooltip" data-bs-placement="top" title="Charter Season">
		                                    <a href="#" class="text-white" 
		                                    	id="holidayseason">
		                                    	<span class="badge badge-pill bg-'.$spancolor.'" data-key="t-hot">'.
		                                    	ucwords('specialnon').','.strtoupper($thold_particular).' +'.$equivalent.''.$getthirtyrate.'</span>
		                                    </a>
		                                </div>
		                                <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel Tracking Holiday">
			                                <a href="#" class="text-danger"
			                                	id="holidayremove#*#*#'.
				                            	$thold_id.'#*#*#'.
			                                	$thold_id.'#*#*#'.
			                            		$thold_id.'#*#*#'.
			                            		$thold_id.'#*#*#'.
			                            		$thold_id.'#*#*#'.
			                            		$thold_id.'#*#*#'.
			                            		$thold_id.'">
			                                	<i class="ri-delete-bin-2-line align-bottom"></i>
			                               	</a>
			                            </div>';
						}else{

							$totalhoursduty = 8;

						}

					}else{

						if($totalhoursduty < 6){
							$tholidayhours 	= round($totalhoursduty);
						}else{
							$tholidayhours 	= round($totalhoursduty) + round(8 * $holidaypercent);
						}
							
						$totalhoursduty = $tholidayhours;
							$notation 	= $notation.'
										<div data-bs-toggle="tooltip" data-bs-placement="top" title="Charter Season">
		                                    <a href="#" class="text-white" 
		                                    	id="holidayseason">
		                                    	<span class="badge badge-pill bg-'.$spancolor.'" data-key="t-hot">'.
		                                    	ucwords('specialnon').','.strtoupper($thold_particular).' +'.round(8 * $holidaypercent).' hrs</span>
		                                    </a>
		                                </div>';

					}

				}

				$holidaycounter = 0;
				if($d_tholidayscnt[0] != 0){

					$q_tholidays = "SELECT * FROM timekeepingholidays WHERE tthol_periodDate='$startDate' order by tthol_periodDate asc";
					$r_tholidays = mysqli_query($conhris,$q_tholidays) or die(mysql_error());
					$d_tholidays = mysqli_num_rows($r_tholidays);
					if($d_tholidays > 0 ){
						while($d_tholidays = mysqli_fetch_assoc($r_tholidays)) {

							$tthol_mholID 	= $d_tholidays['tthol_mholID'];
							$tthol_type 	= $d_tholidays['tthol_type'];
							$getthirtyrate 	= "";
							$q_mtholidays 	= "SELECT * FROM masterfile_tholidays WHERE thol_id='$tthol_mholID'";
							$r_mtholidays 	= mysqli_query($conhris,$q_mtholidays) or die(mysql_error());
							$d_mtholidays 	= mysqli_num_rows($r_mtholidays);
							if($d_mtholidays > 0 ){
								while($d_mtholidays = mysqli_fetch_assoc($r_mtholidays)) {
									$thol_particular = strtoupper(htmlspecialchars_decode($d_mtholidays['thol_particular'], ENT_QUOTES));
								}
							}else{
								$thol_particular = "Error Holiday";
							}

							if($tthol_type === "regular"){

								if($totalhoursduty != 0 || $yesterdayHours > 0){

									$thold_salary 	= $salarypertday;
									$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';

									if($d_emprate[0] === "Daily Rate"){

										if($ratecola != 0){
											$colacounter = $colacounter + 1;
										}

										$spancolor 		= "success";
										$equivalent 	= "100%";
										$holidaypercent = 1;

										$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
														thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
										$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
										$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
										if($d_tdholidayscnt[0] == 0){
											$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
											$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
											$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
															'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
															'$thold_salary','$createdBy','$createdAt')";
											$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
										}

										$regularholiday = $regularholiday + 1;
										$holidaycounter = $holidaycounter + 1;

									}else{

										$getthirtyrate 	= "";
										$spancolor 		= "success";
										$equivalent 	= "100%";
										$holidaypercent = 0;
										
										// $q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
										// 				thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
										// $r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
										// $d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
										// if($d_tdholidayscnt[0] == 0){
										// 	$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
										// 	$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
										// 	$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
										// 					'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
										// 					'$thold_salary','$createdBy','$createdAt')";
										// 	$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
										// }

										// $regularholiday = $regularholiday + 1;
										$holidaycounter = $holidaycounter + 1;
										$totalhoursduty = 8;
										
									}

								}else{

									// $notation = $notation.' bath '.$totalhoursduty.' '.$ttotaldutyhours;

									if($d_emprate[0] === "Daily Rate"){

										if($ratecola != 0){
											$colacounter = $colacounter + 1;
										}

										$yesthoursduty 	= 0;
										$dyesterDay 	= date('Y-m-d', strtotime("-1 day", strtotime($startDate)));
										$dyesterYear 	= date('Y', strtotime($dyesterDay));
										$dyestertableNm = "timekeeping".$dyesterYear;

										$q_ycurrentcnt 	= "SELECT COUNT(*) from ".$dyestertableNm." WHERE tk_date='$dyesterDay' and tk_emp_id='$EmpID' 
														and tk_status='active'"; 
										$r_ycurrentcnt 	= mysqli_query($conhris,$q_ycurrentcnt) or die(mysql_error());
										$d_ycurrentcnt 	= mysqli_fetch_row($r_ycurrentcnt);

										if($d_ycurrentcnt[0] != 0){

											$q_yeststartcurrent = "SELECT * FROM ".$dyestertableNm." WHERE tk_date='$dyesterDay' and tk_emp_id='$EmpID' 
																and tk_status='active' order by tk_time asc limit 0,1";
											$r_yeststartcurrent = mysqli_query($conhris,$q_yeststartcurrent) or die(mysql_error());
											$d_yeststartcurrent = mysqli_num_rows($r_yeststartcurrent);
											if($d_yeststartcurrent > 0 ){
												while($d_yeststartcurrent = mysqli_fetch_assoc($r_yeststartcurrent)) {
													$firstincurrent = date("H:i", strtotime($d_yeststartcurrent['tk_time']));
													$tremarks 		= strtoupper($d_yeststartcurrent['tk_remarks']);
												}
											}

											$q_yestlastcurrent 	= "SELECT * FROM ".$dyestertableNm." WHERE tk_date='$dyesterDay' and tk_emp_id='$EmpID' 
																and tk_status='active' order by tk_time desc limit 0,1";
											$r_yestlastcurrent 	= mysqli_query($conhris,$q_yestlastcurrent) or die(mysql_error());
											$d_yestlastcurrent 	= mysqli_num_rows($r_yestlastcurrent);
											if($d_yestlastcurrent > 0 ){
												while($d_yestlastcurrent = mysqli_fetch_assoc($r_yestlastcurrent)) {
													$lastoutcurrent = date("H:i", strtotime($d_yestlastcurrent['tk_time']));
													$tremarks 		= strtoupper($d_yestlastcurrent['tk_remarks']);
												}
											}

											$ystartdateandtime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$firstincurrent));
											$yenddateandtime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$lastoutcurrent));
											$yesstart_datetime 	= new DateTime($ystartdateandtime); 
											$yestotaldifference = $yesstart_datetime->diff(new DateTime($yenddateandtime));
											$yesthoursduty 		= number_format(($yestotaldifference->h * 60 + $yestotaldifference->i) / 60, 2);


											$q_yestactivities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
																WHERE ta.ta_mtkaID=mtka.mtka_id and mtka.mtka_type='approvedwithpay' and 
																ta.ta_empID='$EmpID' and (ta.ta_approvedRemark='approved' and ta.hr_remark<>'cancelled') 
																and ('".$dyesterDay."' BETWEEN ta.ta_periodStart and ta.ta_periodEnd) 
																order by ta.ta_periodStart desc";
											$r_yestactivities 	= mysqli_query($conhris,$q_yestactivities) or die(mysql_error());
											$d_yestactivities 	= mysqli_num_rows($r_yestactivities);
											if($d_yestactivities > 0 ){
												while($d_yestactivities = mysqli_fetch_assoc($r_yestactivities)) {
													$ta_periodDays 		= $d_yestactivities['ta_periodDays'];
													if($ta_periodDays === "0.5"){
														$yesthoursduty = $yesthoursduty + 4;
													}else{
														$yesthoursduty = $yesthoursduty + 8;
													}
												}
											}

											$spancolor 		= "success";
											$equivalent 	= "100%";
											$holidaypercent = 1;

											$thold_salary 	= $salarypertday;
											$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
											$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
															thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
											$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
											$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
											if($d_tdholidayscnt[0] == 0){
												$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
												$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
												$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
																'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
																'$thold_salary','$createdBy','$createdAt')";
												$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
											}

											$regularholiday = $regularholiday + 1;
											$holidaycounter = $holidaycounter + 1;

											// $notation = $notation.' gwapo *'.$totalhoursduty.' *'.$yesthoursduty;

											// if($yesthoursduty >= 8){
												
											// }else{
											// 	$spancolor 		= "danger";
											// 	$equivalent 	= "0%";
											// 	$holidaypercent = 0;
											// }
												

										}else{

											$q_yholiday = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
														thold_periodDate='$dyesterDay'"; 
											$r_yholiday = mysqli_query($conhris,$q_yholiday) or die(mysql_error());
											$d_yholiday = mysqli_fetch_row($r_yholiday);

											if($d_yholiday[0] != 0){

												$spancolor 		= "success";
												$equivalent 	= "100%";
												$holidaypercent = 1;

												$thold_salary 	= $salarypertday;
												$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
												$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
																thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
												$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
												$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
												if($d_tdholidayscnt[0] == 0){
													$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
													$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
													$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
																	'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
																	'$thold_salary','$createdBy','$createdAt')";
													$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
												}

												$regularholiday = $regularholiday + 1;
												$holidaycounter = $holidaycounter + 1;

											}else{

												// $notation = $notation.' nerh '.$startDate.' '.$dyesterDay;
												$ttacthours = 0;
												$q_ttactivities = "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
																WHERE ta.ta_mtkaID=mtka.mtka_id and mtka.mtka_type='approvedwithpay' and 
																ta.ta_empID='$EmpID' and (ta.ta_approvedRemark='approved' and ta.hr_remark<>'cancelled') 
																and ('".$dyesterDay."' BETWEEN ta.ta_periodStart and ta.ta_periodEnd) 
																order by ta.ta_periodStart desc";
												$r_ttactivities = mysqli_query($conhris,$q_ttactivities) or die(mysql_error());
												$d_ttactivities = mysqli_num_rows($r_ttactivities);
												if($d_ttactivities > 0 ){
													while($d_ttactivities = mysqli_fetch_assoc($r_ttactivities)) {

														$ta_id 				= $d_ttactivities['ta_id'];
														$mtka_type 			= $d_ttactivities['mtka_type'];
														$mtka_particular 	= trim($d_ttactivities['mtka_particular']);
														$ta_particular 		= $d_ttactivities['ta_particular'];
														$ta_periodDays 		= $d_ttactivities['ta_periodDays'];
														if($ta_periodDays === "0.5"){
															$ttacthours = 4;
														}else{
															$ttacthours = 8;
														}

													}
												}

												if($ttacthours != 0){

													$spancolor 		= "success";
													$equivalent 	= "100%";
													$holidaypercent = 1;

													$thold_salary 	= $salarypertday;
													$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
													$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
																	thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
													$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
													$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
													if($d_tdholidayscnt[0] == 0){
														$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
														$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
														$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
																		'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
																		'$thold_salary','$createdBy','$createdAt')";
														$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
													}

													$regularholiday = $regularholiday + 1;
													$holidaycounter = $holidaycounter + 1;

												}else if($ttsd_tdhID == 7 && $d_emprate[0] === "Daily Rate"){

													$spancolor 		= "success";
													$equivalent 	= "100%";
													$holidaypercent = 1;

													$thold_salary 	= $salarypertday;
													$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
													$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
																	thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
													$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
													$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
													if($d_tdholidayscnt[0] == 0){
														$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
														$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
														$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
																		'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
																		'$thold_salary','$createdBy','$createdAt')";
														$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
													}

													$regularholiday = $regularholiday + 1;
													$holidaycounter = $holidaycounter + 1;

												}else{

													$spancolor 		= "danger";
													$equivalent 	= "0%";
													$holidaypercent = 0;
													$getthirtyrate 	= " (0)";
													$holidaycounter = $holidaycounter + 1;

												}

											}

										}

									}else if($d_emprate[0] === "Package Rate"){

										// $notation = $notation.' ikaw '.$mtka_particular;
										if($mtka_particular === "Indefinite Leave"){

											$spancolor 		= "danger";
											$equivalent 	= "0%";
											$holidaypercent = 0;

											$thold_salary 	= $salarypertday * $holidaypercent;
											$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
											$holidaycounter = $holidaycounter + 0;
											$totalhoursduty = 0;

										}else{

											$spancolor 		= "success";
											$equivalent 	= "100%";
											$holidaypercent = 0;

											$thold_salary 	= $salarypertday;
											$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
											// $q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
											// 				thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
											// $r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
											// $d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
											// if($d_tdholidayscnt[0] == 0){
											// 	$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
											// 	$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
											// 	$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
											// 					'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
											// 					'$thold_salary','$createdBy','$createdAt')";
											// 	$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
											// }
											// $regularholiday = $regularholiday + 1;
											$holidaycounter = $holidaycounter + 1;
											$totalhoursduty = 8;

										}

											

									}else{

										$spancolor 		= "warning";
										$equivalent 	= "0%";
										$holidaypercent = 0;
										$thold_salary 	= 0;
										$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
										$totalhoursduty = 0;

									}

								}
								// $notation = $notation.' ikaw '.$regularholiday;

							}else if($tthol_type === "specialnon"){

								$spancolor 		= "primary";
								$equivalent 	= "30%";
								$holidaypercent = 0.3;
								$totalhoursduty = round($totalhoursduty);
								$tholidayhours 	= round($totalhoursduty) + round(8 * $holidaypercent);

								// $notation = $notation.' ikaw '.$totalhoursduty.' '.$tholidayhours;

								if($totalhoursduty != 0){

									if($d_emprate[0] === "Daily Rate"){

										if($totalhoursduty < 6){

											$totalhoursduty = round($totalhoursduty);
											$equivalent 	= "0%";

										}else if($tholidayhours < 10){

											$totalhoursduty = $tholidayhours;

										}else{

											if($d_tcurrentcnt[0] != 0){

												$thold_salary 	= $salarypertday;
												$getthirtyrate 	= ' ('.number_format($thold_salary * 0.3, 2).')';
												$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
																thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
												$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
												$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
												if($d_tdholidayscnt[0] == 0){
													$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
													$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
													$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
																	'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
																	'$thold_salary','$createdBy','$createdAt')";
													$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
												}
												$regularholiday = $regularholiday + 1;

											}else{

												$equivalent 	= "0%";

											}
												
										}
											
									}else{
										// $totalhoursduty = $tholidayhours;
										$totalhoursduty = 8;
									}

								}else{

									if($mtka_particular === "Indefinite Leave"){

										$totalhoursduty = 0;
										$equivalent 	= "0%";

									}else if($ttsd_tdhID == 7 && $d_emprate[0] === "Daily Rate"){

										$thold_salary 	= $salarypertday;
										$getthirtyrate 	= ' ('.number_format($thold_salary * 0.3, 2).')';
										$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
														thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
										$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
										$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
										if($d_tdholidayscnt[0] == 0){
											$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
											$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
											$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
															'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
															'$thold_salary','$createdBy','$createdAt')";
											$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
										}
										$regularholiday = $regularholiday + 1;

									}else{

										if($d_emprate[0] === "Daily Rate"){
											$totalhoursduty = 0;
											$equivalent 	= "0%";
										}else{
											$totalhoursduty = 8;
										}

									}

								}
									

							}else{

								if($ttsd_tdhID == 7 && $d_emprate[0] === "Daily Rate"){

									$spancolor 		= "success";
									$equivalent 	= "100%";
									$holidaypercent = 1;
									$thold_salary 	= $salarypertday;
									$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
													thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
									$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
									$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
									if($d_tdholidayscnt[0] == 0){
										$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
										$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
										$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
														'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
														'$thold_salary','$createdBy','$createdAt')";
										$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
									}
									$regularholiday = $regularholiday + 1;

								}else{

									$spancolor 		= "secondary";
									$equivalent 	= "0%";
									$holidaypercent = 0;
									if($d_emprate[0] === "Daily Rate"){
										$thold_salary 	= $salarypertday;
										$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
														thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
										$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
										$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
										if($d_tdholidayscnt[0] == 0){
											$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
											$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
											$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
															'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
															'$thold_salary','$createdBy','$createdAt')";
											$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
										}
										$regularholiday = $regularholiday + 1;
									}else{
										$totalhoursduty = 8;
									}

								}

							}

							$notation 	= $notation.'
										<div data-bs-toggle="tooltip" data-bs-placement="top" title="Holiday Season">
		                                    <a href="#" class="text-white" 
		                                    	id="holidayseason#*#*#'.
				                            	$tk_id.'#*#*#'.
			                                	$startDate.'#*#*#'.
			                            		$numberofAttlog.'#*#*#'.
			                            		$d_tcurrentcnt[0].'#*#*#'.
			                            		$currenttime.'#*#*#'.
			                            		$noinouttype.'#*#*#'.
			                            		$equivalent.'">
		                                    	<span class="badge badge-pill bg-'.$spancolor.'" data-key="t-hot">'.
		                                    	ucwords($tthol_type).','.strtoupper($thol_particular).' +'.$equivalent.''.$getthirtyrate.'</span>
		                                    </a>
		                                </div>';
						}
					}

				}


				if($currentweekday == 0){

					if($totalhoursduty != 0){

						if($ttsd_tdhID == 1 || $ttsd_tdhID == 7){

							$totalhoursduty = 8;
							$divisor 		= round($totalhoursduty) / 8;
							$regularduty 	= $regularduty + round($totalhoursduty,2);
							$salaryperday 	= $salarypertday * round($divisor,3);
							$regularamount 	= $regularamount + $salaryperday;

						}else{

							$firstdate 	= date('Y-m-d H:i:s', strtotime($datenow.' '.$firstincurrent));
							$starthours = date("H", strtotime($firstdate));
							$fourhours 	= date("H", strtotime('+4 hours', strtotime($firstdate)));
							$sixhours 	= date("H", strtotime('+7 hours', strtotime($firstdate)));
							$eighthours = date("H", strtotime('+9 hours', strtotime($firstdate)));

							if($lastoutcurrent != ""){
								if($companyID == 8){
									$totalhoursduty = $totalhoursduty + 1;
								}else{
									$getarraysunday = explode(":", $lastoutcurrent);
									if($getarraysunday[0] <= $starthours){
										$totalhoursduty = 0;
									}else if($getarraysunday[0] <= $fourhours){
										$totalhoursduty = 4;
									}else if($getarraysunday[0] <= $sixhours){
										$totalhoursduty = 6;
									}else if($getarraysunday[0] <= $eighthours){
										$totalhoursduty = 8;
									}
								}
							}

							// if($lastoutcurrent != ""){
							// 	if($companyID == 8){
							// 		$totalhoursduty = $totalhoursduty + 1;
							// 	}else{
							// 		$getarraysunday = explode(":", $lastoutcurrent);
							// 		if($getarraysunday[0] <= 07){
							// 			$totalhoursduty = 0;
							// 		}else if($getarraysunday[0] <= 12){
							// 			$totalhoursduty = 4;
							// 		}else if($getarraysunday[0] <= 15){
							// 			$totalhoursduty = 6;
							// 		}else if($getarraysunday[0] <= 17){
							// 			$totalhoursduty = 8;
							// 		}
							// 	}
							// }

							$totalhoursduty = $totalhoursduty + $underconsume;

							if($d_emprate[0] === "Daily Rate"){

								if($totalhoursduty >= 8){

									$regularduty 	= $regularduty + $totalhoursduty;
									$regularamount 	= $regularamount + $salarypertday;

								// }else if($totalhoursduty == 6){
								}else if($totalhoursduty >= 6){

									$totalhoursduty = 8;
									$regularduty 	= $regularduty + 8;
									$regularamount 	= $regularamount + $salarypertday;

								}else{

									$regularsunday 	= $regularsunday + round($totalhoursduty);

									$thold_salary 	= $salarypertday;
									$tthold_salary	= ($thold_salary/8) * 1.3;
									$tdtrs_tamount 	= round($tthold_salary) * $totalhoursduty;
									$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
									$q_dtrsundaycnt = "SELECT COUNT(*) FROM timekeepingdtr_sunday WHERE tdtrs_EmpID='$EmpID' and 
													tdtrs_periodDate='$startDate'"; 
									$r_dtrsundaycnt = mysqli_query($conhris,$q_dtrsundaycnt) or die(mysql_error());
									$d_dtrsundaycnt = mysqli_fetch_row($r_dtrsundaycnt);
									if($d_dtrsundaycnt[0] == 0){
										$tdtrs_serial 	= 'sun'.substr(uniqid(), 5, 8);
										$q_intdsunday 	= "INSERT INTO timekeepingdtr_sunday VALUES(null,'$tdtrs_serial','$EmpID',
														'$periodYear','$startDate','$thold_salary','$totalhoursduty','$tdtrs_tamount',
														'$createdBy','$createdAt')";
										$r_intdsunday 	= mysqli_query($conhris,$q_intdsunday) or die(mysql_error());
									}

								}
									
							}else{

								if($totalhoursduty >= 8){
									$totalhoursduty = 8;
									$regularduty 	= $regularduty + $totalhoursduty;
									$regularamount 	= $regularamount + $salarypertday;
								}else{
									// $totalhoursduty = 8;
									$regularduty 	= $regularduty + $totalhoursduty;
									$regularamount 	= $regularamount + $salarypertday;

								}
								
							}


						}

					}

					$notation 	= $notation.'
								<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
                                    <a href="#" class="text-white" 
                                    	id="sunday#*#*#0#*#*#'.
	                                	$startDate.'#*#*#'.
	                            		$numberofAttlog.'#*#*#'.
	                            		$d_tcurrentcnt[0].'#*#*#'.
	                            		$currenttime.'#*#*#'.
	                            		$noinouttype.'#*#*#'.
	                            		$tk_linkid.'#*#*#'.
	                            		$salarypertday.'">
                                    	<span class="badge badge-pill bg-success" data-key="t-hot">Sunday</span>
                                    </a>
                                </div>';

				}else{

					if($totalhoursduty != 0){
						$getarraydutylogs = explode(":", $lastoutcurrent);
						if($dtrdutyHours == 0){
							$totalhoursduty = 8;
						}else{
							$totalhoursduty = round($totalhoursduty + $underconsume,2);
						}
						if($getarraydutylogs[0] <= 12){
							$totalhoursduty = $totalhoursduty;
							if($totalhoursduty >= 8){
								$totalhoursduty = 8;
							// }else if($totalhoursduty >= 5){
							// 	$totalhoursduty = 4;
							}
						}else if($totalhoursduty >= 8){
							$totalhoursduty = 8;
		
						}

						if($totalwithotpay == 1){
							$getttotalhours = $totalhoursduty + $ttotaldutyhours;
							if($getttotalhours >= 8){
								$totalhoursduty = 8;
							}
							$totalhoursduty =  $totalhoursduty - $ttotaldutyhours;
						}

						if($proratecount == 1){

							if($firstincurrent <= "08:00"){
								$firstincurrent = date('H:i', strtotime($tschedulein));
							}

							$proratetstart 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$firstincurrent));
							$proratend 		= date('Y-m-d H:i:s', strtotime($startDate.' '.$lastoutcurrent));
							$proratetstend 	= new DateTime($proratetstart); 
							$tproratetstend = $proratetstend->diff(new DateTime($proratend));
							$totalhoursduty = number_format(($tproratetstend->h * 60 + $tproratetstend->i) / 60, 2);

							// $notation = $notation.' '.$totalhoursduty;

							if($totalhoursduty >= 5){
								$totalhoursduty = $totalhoursduty - 1;
							}
							
							$tdtrp_salary 	= $salarypertday;
							$tdtrp_amount 	= $salaryperhour * $totalhoursduty;
							$q_tproratecnt 	= "SELECT COUNT(*) FROM timekeepingdtr_prorate WHERE tdtrp_EmpID='$EmpID' and 
											tdtrp_periodDate='$startDate'"; 
							$r_tproratecnt 	= mysqli_query($conhris,$q_tproratecnt) or die(mysql_error());
							$d_tproratecnt 	= mysqli_fetch_row($r_tproratecnt);
							if($d_tproratecnt[0] == 0){
								$totalprorate 	= $totalprorate + $totalhoursduty;
								$tdtrp_serial 	= 'prt'.substr(uniqid(), 5, 8);
								$q_intprorate 	= "INSERT INTO timekeepingdtr_prorate VALUES(null,'$tdtrp_serial','$EmpID',
												'$periodYear','$startDate','$tdtrp_salary','$totalhoursduty','$tdtrp_amount',
												'$createdBy','$createdAt')";
								$r_intprorate 	= mysqli_query($conhris,$q_intprorate) or die(mysql_error());
							}else{
								$totalprorate 	= $totalprorate + $totalhoursduty;
							}

						}
						
					}else{

						if($mtka_type === "approvedwithoutpay"){

						}else{
							if($ttsd_tdhID != 7){
								if($totalhoursduty == 0 && $holidaycounter != 0){}else{
									$totalblankDays = $totalblankDays + 1;
								}
							}
						}

					}

					// addtional code 0530205 1217Pm
					$trapTotalHours = floor($totalhoursduty) + $dActivitieshour;
					if($trapTotalHours >= 8){
						$trapTotalHours = 8;
					}else{
						if($trapTotalHours != 0){
							$addBlankHours 	= $trapTotalHours / 8;
							$getBlankHours 	= 1 - $addBlankHours;
							$totalblankDays = $totalblankDays + $getBlankHours;
						}
					}
					$totalhoursduty 	= floor($totalhoursduty);
					// close addtional code 0530205 1217Pm

					$totalworkingDays 	= $totalworkingDays + 1;
					$tamortization 		= $tamortization + $salarypertday;

				}

				echo '
					<td class="text-end" colspan="'.$numberofcols.'">
						<div class="flex-shrink-0 text-end">
                            <div class="hstack gap-1 text-end">'.$notation.'</div>
                        </div>
                    </td>
				';

				if($totalhoursduty == 0){
					$regularduty 	= $regularduty + round($totalhoursduty,2);
					echo '
						<td class="text-center"></td>
					';

				}else{

					if($currentweekday != 0){

						if($proratecount == 0){

							// new added codes here 06112025
							$divisor 		= round($totalhoursduty) / 8;
							$regularduty 	= $regularduty + round($totalhoursduty,2);
							$salaryperday 	= $salarypertday * round($divisor,3);
							$regularamount 	= $regularamount + $salaryperday;
							echo '
								<td class="text-center">'.round($totalhoursduty,2).'</td>
							';

						}else{

							echo '
								<td class="text-center">'.$totalhoursduty.'</td>
							';

						}

					}else{

						echo '
							<td class="text-center">'.$totalhoursduty.'</td>
						';

					}
					
				}

			echo '</tr>';

			$yesterdayHours = $totalhoursduty;
			$idPeriodStart 	= date ("Y-m-d", strtotime("+1 day", strtotime($idPeriodStart)));

		}

		if($rateperiod === "Package Rate"){
			$tamortization = $rateamount / 2;
		}

		if($regularduty != 0){
			$regulardutyday = $regularduty / 8;
			$regularsummary = $regularsummary."Total Duty : <b class='text-dark'>".round($regulardutyday,3).' days</b>,';
		}else{
			$regularsummary = $regularsummary."Total Duty : <b class='text-dark'>".$regularduty.'</b>,';
		}

		if($colacounter != 0){
			$regularsummary = $regularsummary." Cola: <b class='text-dark'>".$colacounter.'x</b>,';
		}

		if($regularabsent != 0){
			$regularabsent 	= $regularabsent / 8;
			if($regularabsent <= 1){
				$regularsummary = $regularsummary." Absent: <b class='text-dark'>".$regularabsent.' day</b>,';
			}else{
				$regularsummary = $regularsummary." Absent: <b class='text-dark'>".$regularabsent.' days</b>,';
			}
		}

		if($workonrestday != 0){
			$workonrestday 	= $workonrestday / 8;
			if($workonrestday <= 1){
				$regularsummary = $regularsummary." Word: <b class='text-dark'>".$workonrestday.' day</b>,';
			}else{
				$regularsummary = $regularsummary." Word: <b class='text-dark'>".$workonrestday.' days</b>,';
			}
		}

		if($regsuspension != 0){
			$regsuspension = $regsuspension / 8;
			if($regsuspension <= 1){
				$regularsummary = $regularsummary." Suspension: <b class='text-dark'>".$regsuspension.' day</b>,';
			}else{
				$regularsummary = $regularsummary." Suspension: <b class='text-dark'>".$regsuspension.' days</b>,';
			}
		}

		if($totalovertime != 0){
			if($totalovertime <= 1){
				$regularsummary = $regularsummary." Overtime: <b class='text-dark'>".$totalovertime.' hr</b>,';
			}else{
				$regularsummary = $regularsummary." Overtime: <b class='text-dark'>".$totalovertime.' hrs</b>,';
			}
		}

		if($totalundertime != 0){
			if($totalundertime <= 1){
				$regularsummary = $regularsummary." Undertime: <b class='text-dark'>".$totalundertime.' hr</b>,';
			}else{
				$regularsummary = $regularsummary." Undertime: <b class='text-dark'>".$totalundertime.' hrs</b>,';
			}
		}

		if($regularholiday != 0){
			if($regularholiday <= 1){
				$regularsummary = $regularsummary." Holiday: <b class='text-dark'>".$regularholiday.' day</b>,';
			}else{
				$regularsummary = $regularsummary." Holiday: <b class='text-dark'>".$regularholiday.' days</b>,';
			}
		}

		if($regularsunday != 0){
			$regularsummary = $regularsummary." Sunday: <b class='text-dark'>".$regularsunday.' hrs</b>,';
		}

		if($totalprorate != 0){
			$regularsummary = $regularsummary." Prorate: <b class='text-dark'>".$totalprorate.' hrs</b>,';
		}

		if($totalblankDays != 0){
			if($totalblankDays <= 1){
				$regularsummary = $regularsummary." Blank : <b class='text-dark'>".$totalblankDays.' day</b>,';
			}else{
				$regularsummary = $regularsummary." Blank : <b class='text-dark'>".round($totalblankDays,3).' days</b>,';
			}
		}

		if($regularlates != 0){
			if($regularlates <= 1){
				$minutes = "minute";
			}else{
				$minutes = "minutes";
			}
			$regularsummary = $regularsummary." Late: <b class='text-dark'>".$regularlates.'</b> '.$minutes.',';
		}

		echo '*+*+*'.$regularsummary.'*+*+*'.
			$regularduty.'*+*+*'.
			$regularamount.'*+*+*'.
			$regularsunday.'*+*+*'.
			$regularholiday.'*+*+*'.
			$regularabsent.'*+*+*'.
			$regularlates.'*+*+*'.
			$totalundertime.'*+*+*'.
			$totalovertime.'*+*+*'.
			$regsuspension.'*+*+*'.
			$totalprorate.'*+*+*'.
			$tamortization.'*+*+*'.
			$totalworkingDays.'*+*+*'.
			$totalblankDays.'*+*+*'.
			$colacounter.'*+*+*'.
			$workonrestday;

	}


	if($master_key === 'showlistofmasterfileattlogtable'){

		$attlogKey 		= $_POST["attlogKey"];
		$EmpID 			= $_POST["EmpID"];
		$attlogDate 	= $_POST["attlogDate"];
		$numberofattlog = 0;
		$inactiveattlog = 0;

		if($attlogKey === "lattlog"){

			$startDate 	= date("Y-m-d", strtotime($attlogDate));
			$q_tcurrent = "SELECT * FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' order by tk_time asc";
			$r_tcurrent = mysqli_query($conhris,$q_tcurrent) or die(mysql_error());
			$d_tcurrent = mysqli_num_rows($r_tcurrent);
			if($d_tcurrent > 0 ){
				while($d_tcurrent = mysqli_fetch_assoc($r_tcurrent)) {

					$tk_remarks 	= $d_tcurrent['tk_remarks'];
					$tk_bionumber 	= $d_tcurrent['tk_bionumber'];
					if($d_tcurrent['tk_status'] === 'active'){
						$numberofattlog = $numberofattlog + 1;
						$tablecolor 	= "success";
					}else{
						$inactiveattlog = $inactiveattlog + 1;
						$tablecolor 	= "danger";
					}

					$q_mbranch 	= "SELECT * FROM branch WHERE branch_id='$tk_bionumber'";
					$r_mbranch 	= mysqli_query($conhris,$q_mbranch) or die(mysql_error());
					$d_mbranch 	= mysqli_num_rows($r_mbranch);
					if($d_mbranch > 0 ){
						while($d_mbranch = mysqli_fetch_assoc($r_mbranch)) {
							$branchName = strtoupper($d_mbranch['branch_name']);
				    	}
					}else{
						$branchName = "";
					}

					if($d_tcurrent['tk_status'] === 'active'){

						$attlogchecker 	= $numberofattlog%2;
						if($attlogchecker == 1){
							$attlogcategory = "in";
						}else{
							$attlogcategory = "out";
						}

						if($tk_remarks === 'attlog'){

							echo '
								<tr class="table-'.$tablecolor.'">
						            <td>'.$branchName.' * '.$tk_bionumber.'</td>
						            <td class="text-center">'.$attlogcategory.'</td>
						            <td class="text-center">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>
						            <td class="text-end">
						                <div class="hstack gap-3 fs-base">
						                    <a href="javascript:void(0);" class="link-danger" 
						                    	id="inactive*+*+*'.
						                    	$d_tcurrent['tk_id'].'*+*+*'.
						                    	$startDate.'*+*+*'.
						                    	$EmpID.'*+*+*'.
						                    	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'">
						                    	<i class="ri-close-line align-bottom"></i> Inactive
						                    </a>
						                </div>
						            </td>
						        </tr>
							';

						}else if($tk_remarks === 'tracking'){
							echo '
								<tr class="table-primary">
						            <td class="text-center">TRACKING</td>
						            <td class="text-center">'.$attlogcategory.'</td>
						            <td class="text-center">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>
						            <td class="text-end">
						                <div class="hstack gap-3 fs-base">
						                    <a href="javascript:void(0);" class="link-dark" 
						                    	id="'.$tk_remarks.'*+*+*'.
						                    	$d_tcurrent['tk_id'].'*+*+*'.
						                    	$startDate.'*+*+*'.
						                    	$EmpID.'*+*+*'.
						                    	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'">
						                    	<i class="ri-article-line align-bottom"></i> SLIP
						                    </a>
						                </div>
						            </td>
						        </tr>
							';
						}else if($tk_remarks === 'noinout'){
							echo '
								<tr class="table-warning">
						            <td class="text-center">NO-IN-OUT</td>
						            <td class="text-center">no '.$attlogcategory.'</td>
						            <td class="text-center">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>
						            <td class="text-end">
						                <div class="hstack gap-3 fs-base">
						                    <a href="javascript:void(0);" class="link-danger" 
						                    	id="'.$tk_remarks.'*+*+*'.
						                    	$d_tcurrent['tk_id'].'*+*+*'.
						                    	$startDate.'*+*+*'.
						                    	$EmpID.'*+*+*'.
						                    	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'">
						                    	<i class="ri-article-line align-bottom"></i> Penalty
						                    </a>
						                </div>
						            </td>
						        </tr>
							';
						}
						
					}else{

						// <td class="text-center"><i class="ri-delete-bin-2-line text-danger align-bottom"></i></td>
						echo '
							<tr class="table-'.$tablecolor.'">
					            <td>'.$branchName.'</td>
					            <td class="text-center">cancelled</td>
					            <td class="text-center">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>
					            <td class="text-end">
					                <div class="hstack gap-3 fs-base">
					                    <a href="javascript:void(0);" class="link-success" 
					                    	id="active*+*+*'.
					                    	$d_tcurrent['tk_id'].'*+*+*'.
					                    	$startDate.'*+*+*'.
					                    	$EmpID.'*+*+*'.
					                    	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'">
					                    	<i class="ri-add-line align-bottom"></i> Active
					                    </a>
					                </div>
					            </td>
					        </tr>
						';

					}
						
				}
			}

			echo '*#*#*'.$numberofattlog;
			
		}

	}

	if($master_key === 'updateattlog'){

		$attstatus 	= $_POST["attstatus"];
		$attlogID 	= $_POST["attlogID"];
		$attdate 	= date("Y-m-d", strtotime($_POST["attdate"]));
		$EmpID 		= $_POST["EmpID"];

		$q_uptcurrent  	= "UPDATE timekeepingcurrent SET tk_status='$attstatus', tk_modifiedBy='$hris_EmpID', tk_modifiedAt='$datenowtime' 
						WHERE tk_id='$attlogID'";
		$r_uptcurrent 	= mysqli_query($conhris,$q_uptcurrent) or die(mysql_error());
		echo "Successfully Inactive Attlog!";
		

	}


	if($master_key === 'showlistofmasterfileattlognoinout'){

		$EmpID 			= $_POST["EmpID"];
		$noinoutDate 	= date("Y-m-d", strtotime($_POST["noinoutDate"]));

		$q_tcurrentallcount = "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_date='$noinoutDate' and tk_emp_id='$EmpID' and tk_status='active' 
							order by tk_time asc";
		$r_tcurrentallcount = mysqli_query($conhris,$q_tcurrentallcount) or die(mysql_error());
		$d_tcurrentallcount = mysqli_fetch_row($r_tcurrentallcount);
		if($d_tcurrentallcount[0] == 0){

			echo '<tr class="table-primary">';
				echo '<td class="text-center">* no data found *</td>';
		    echo '</tr>';

		}else{

			echo '<tr class="table-primary">';
				echo '<td class="text-center">'.$d_tcurrentallcount[0].' logs</td>';
				$q_tcurrent = "SELECT * FROM timekeepingcurrent WHERE tk_date='$noinoutDate' and tk_emp_id='$EmpID' and tk_status='active' 
							order by tk_time asc";
				$r_tcurrent = mysqli_query($conhris,$q_tcurrent) or die(mysql_error());
				$d_tcurrent = mysqli_num_rows($r_tcurrent);
				if($d_tcurrent > 0 ){
					while($d_tcurrent = mysqli_fetch_assoc($r_tcurrent)) {
						$tk_remarks = $d_tcurrent['tk_remarks'];
						if($tk_remarks === "noinout"){
							echo '<td class="text-center text-primary">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>';
						}else{
							echo '<td class="text-center">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>';
						}
						
					}
				}else{
					echo '<td class="text-center">* no data found *</td>';
				}
		    echo '</tr>';

		}
			

	}


	if($master_key === 'modalnologinandoutconfirm'){

		date_default_timezone_set("Asia/Manila");
		$tnio_id 			= $_POST["tnio_id"];
		$tnio_serial 		= 'io'.substr(uniqid(), 5, 8);
		$tnio_EmpID 		= $_POST["EmpID"];
		$tnio_periodDate 	= date("Y-m-d", strtotime($_POST["noinoutDate"]));
		$tnio_periodTime 	= date("H:i:s", strtotime($_POST["tnio_periodTime"]));
		$tnio_remark 		= strtolower($_POST["tnio_remark"]);
		$tnio_mtnioID 		= $_POST["mtnio_id"];
		$tnio_penalty 		= $_POST["mtnio_penalty"];
		$mtnio_category 	= $_POST["mtnio_category"];
		$wageperday 		= $_POST["wageperday"];
		$tnio_compID 		= $_POST["comp_id"];
		$tnio_branchID 		= $_POST["branch_id"];

		$dfo_particular 	= $tnio_remark;
		if($tnio_penalty == 0.5){
			$tnio_amount = round($tnio_penalty * $wageperday,2);
		}else{
			$tnio_amount = round($tnio_penalty,2);
		}

		if($tnio_id == 0){

			$periodYear 	= date("Y", strtotime($_POST["noinoutDate"]));
			$q_tnoinoutcnt 	= "SELECT COUNT(*) FROM timekeepingdtr_noinout WHERE tnio_EmpID='$tnio_EmpID' and tnio_periodDate='$tnio_periodDate' 
							and tnio_periodTime='$tnio_periodTime' and tnio_mtnioID='$tnio_mtnioID'";
			$r_tnoinoutcnt 	= mysqli_query($conhris,$q_tnoinoutcnt) or die(mysql_error());
			$d_tnoinoutcnt	= mysqli_fetch_row($r_tnoinoutcnt);
			$tnoinoutcount	= $d_tnoinoutcnt[0];

			if($tnoinoutcount == 0){

				$q_intnoinout 	= "INSERT INTO timekeepingdtr_noinout VALUES(null,'$tnio_serial','$tnio_compID','$tnio_branchID','$tnio_EmpID',
								'$periodYear','$tnio_periodDate','$tnio_periodTime','$tnio_remark','$tnio_mtnioID','$tnio_penalty','$tnio_amount',
								'unpaid','$createdBy','$createdAt','$createdBy','$createdAt')";
				$r_intnoinout 	= mysqli_query($conhris,$q_intnoinout) or die(mysql_error());
				$tk_linkid 		= mysqli_insert_id($conhris);

		        $inoutserial 	= 'io'.substr(uniqid(), 5, 8);
		        $q_intcurrent  	= "INSERT INTO timekeepingcurrent VALUES(null,'$inoutserial','$tnio_EmpID','888','$tnio_periodDate',
		        				'$tnio_periodTime','$tk_linkid','noinout','active','$createdBy','$createdAt','$createdBy','$createdAt')";
		        $r_intcurrent 	= mysqli_query($conhris,$q_intcurrent) or die(mysql_error());

		        $dfo_serial 	= 'nio'.substr(uniqid(), 5, 8);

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
				}else{
					$tperiodstart 	= date('Y-m-d');
					$tperiodend 	= date('Y-m-d');
				}
		        $q_imddforout 	= "INSERT INTO deduction_forinout VALUES(null,'$dfo_serial','$tnio_EmpID','14','$tk_linkid','$tnio_periodDate',
								'$tperiodstart','$tperiodend','$dfo_particular','1','$tnio_amount','$tnio_amount',
								'$tnio_amount','ongoing','$createdBy','$createdAt','$createdBy','$createdAt')";
				$r_imddforout 	= mysqli_query($conhris,$q_imddforout) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uptnoinout  	= "UPDATE timekeepingdtr_noinout SET tnio_periodTime='$tnio_periodTime', tnio_remark='$tnio_remark', 
							tnio_periodYear='$periodYear', tnio_mtnioID='$tnio_mtnioID', tnio_penalty='$tnio_penalty', 
							tnio_amount='$tnio_amount' WHERE tnio_id='$tnio_id'";
			$r_uptnoinout 	= mysqli_query($conhris,$q_uptnoinout) or die(mysql_error());

			$q_uptcurrent 	= "UPDATE timekeepingcurrent SET tk_time='$tnio_periodTime' WHERE tk_linkid='$tnio_id' and tk_emp_id='$tnio_EmpID' 
							and tk_remarks='noinout'";
			$r_uptcurrent 	= mysqli_query($conhris,$q_uptcurrent) or die(mysql_error());

			$q_upddforout 	= "UPDATE deduction_forinout SET dfo_periodDate='$tnio_periodDate', dfo_particular='$dfo_particular', 
							dfo_totalAmount='$tnio_amount', dfo_totalDeduct='$tnio_amount',  dfo_balance='$tnio_amount', 
							dfo_modifiedBy='$createdBy', dfo_modifiedAt='$createdAt' WHERE dfo_linkID ='$tnio_id' and dfo_mdfoID='14'";
			$r_upddforout 	= mysqli_query($conhris,$q_upddforout) or die(mysql_error());

			echo "altered";
		}

	}


	if($master_key === 'modalnologinandoutdeletionconfirm'){

		$tk_id 		= $_POST["tk_id"];
		$tnio_id 	= $_POST["tnio_id"];
		$tk_date 	= $_POST["tk_date"];
		$tk_time 	= $_POST["tk_time"];

		$q_uppycdforout = "SELECT dfo_id FROM deduction_forinout WHERE dfo_linkID ='$tnio_id' and dfo_mdfoID='14'";
		$r_uppycdforout = mysqli_query($conhris,$q_uppycdforout) or die(mysql_error());
		$d_uppycdforout	= mysqli_fetch_row($r_uppycdforout);
		$pout_dfoID 	= $d_uppycdforout[0];

		$q_deltcurrent 	= "DELETE FROM timekeepingcurrent WHERE tk_id='$tk_id' and tk_remarks='noinout'";
		$r_deltcurrent 	= mysqli_query($conhris,$q_deltcurrent) or die(mysql_error());
		$q_deltnoinout 	= "DELETE FROM timekeepingdtr_noinout WHERE tnio_id='$tnio_id'";
		$r_deltnoinout 	= mysqli_query($conhris,$q_deltnoinout) or die(mysql_error());
		$q_upddforout 	= "DELETE FROM deduction_forinout WHERE dfo_linkID ='$tnio_id' and dfo_mdfoID='14'";
		$r_upddforout 	= mysqli_query($conhris,$q_upddforout) or die(mysql_error());
		$q_uppydforout 	= "DELETE FROM payroll_deductionsinout WHERE pout_dfoID ='$pout_dfoID'";
		$r_uppydforout 	= mysqli_query($conhris,$q_uppydforout) or die(mysql_error());

		echo "Successfully Deleted!".$pout_dfoID;

	}


	if($master_key === 'modalundertimealterationdetails'){

		$tou_id 		= $_POST["tou_id"];
		$q_tundertime 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$tou_id'";
		$r_tundertime 	= mysqli_query($conhris,$q_tundertime) or die(mysql_error());
		$d_tundertime 	= mysqli_num_rows($r_tundertime);
		if($d_tundertime > 0 ){
			while($d_tundertime = mysqli_fetch_assoc($r_tundertime)) {

				$tuo_periodStartDate 	= date("d M, Y", strtotime($d_tundertime['tuo_periodStartDate']));
				$tuo_particular 		= htmlspecialchars_decode($d_tundertime['tuo_particular'], ENT_QUOTES);
				$tuo_periodStartTime 	= date("H:i", strtotime($d_tundertime['tuo_periodStartTime']));
				$tuo_periodEndTime 		= date("H:i", strtotime($d_tundertime['tuo_periodEndTime']));
				$tuo_consume 			= $d_tundertime['tuo_consume'];
				$tuo_breakDeduction 	= $d_tundertime['tuo_breakDeduction'];

				echo $tuo_periodStartDate.'*+*+*'.
					$tuo_particular.'*+*+*'.
					$tuo_periodStartTime.'*+*+*'.
					$tuo_periodEndTime.'*+*+*'.
					$tuo_consume.'*+*+*'.
					$tuo_breakDeduction;

			}
		}


	}


	if($master_key === 'totalundertimeconsume'){

		date_default_timezone_set("Asia/Manila");
		
		$tuo_breakDeduction 	= $_POST["tuo_breakDeduction"];
		$tuo_periodStartDate 	= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodStartDate"])));
		$tuo_periodStartTime 	= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodStartTime"])));
		$tuo_periodEndTime 		= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodEndTime"])));

		$datetime_1 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
		$datetime_2 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodEndTime));
		 
		$start_datetime 	= new DateTime($datetime_1); 
		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
		$FinalTotalConsume 	= $tempTotalConsume - $tuo_breakDeduction;
		echo number_format($FinalTotalConsume,2);

	}

	if($master_key === 'btnupdateundertimeconfirm'){

		date_default_timezone_set("Asia/Manila");
		$tou_id 			= $_POST["tou_id"];
		$tuo_breakDeduction = $_POST["tuo_breakDeduction"];
		$tuo_periodStartTime = date("H:i:s", strtotime($_POST["tuo_periodStartTime"]));
		$tuo_periodEndTime 	= date("H:i:s", strtotime($_POST["tuo_periodEndTime"]));
		$tuo_consume 		= $_POST["tuo_consume"];

		$q_tundertimecnt 	= "SELECT COUNT(*) FROM timekeepingoverundertime WHERE tuo_breakDeduction='$tuo_breakDeduction' and 
							tuo_periodStartTime='$tuo_periodStartTime' and tuo_periodEndTime='$tuo_periodEndTime' and tou_id='$tou_id'";
		$r_tundertimecnt 	= mysqli_query($conhris,$q_tundertimecnt) or die(mysql_error());
		$d_tundertimecnt	= mysqli_fetch_row($r_tundertimecnt);
		$tnoinoutcount		= $d_tundertimecnt[0];

		if($tnoinoutcount == 1){
			echo "duplicate";
		}else{
			$q_upundertime  = "UPDATE timekeepingoverundertime SET tuo_periodStartTime='$tuo_periodStartTime', tuo_periodEndTime='$tuo_periodEndTime', 
							tuo_consume='$tuo_consume', tuo_breakDeduction='$tuo_breakDeduction' WHERE tou_id='$tou_id'";
			$r_upundertime 	= mysqli_query($conhris,$q_upundertime) or die(mysql_error());
			echo "altered";

		}

	}

	if($master_key === 'btnupdatelateconfirm'){

		date_default_timezone_set("Asia/Manila");
		$EmpID 				= $_POST["EmpID"];
		$late_timestart 	= date("H:i:s", strtotime($_POST["late_timestart"]));
		$late_timesend 		= date("H:i:s", strtotime($_POST["late_timesend"]));
		$late_minutes 		= $_POST["late_minutes"];
		$late_periodDate 	= date('Y-m-d', strtotime($_POST["late_periodDate"]));
		$late_periodYear 	= date('Y', strtotime($_POST["late_periodDate"]));
		$late_compID 		= $_POST["comp_id"];
		$late_branchID 		= $_POST["branch_id"];

		$q_ttardinesscnt 	= "SELECT COUNT(*) FROM timekeepingtardiness WHERE late_timestart='$late_timestart' and late_timesend='$late_timesend' 
							and late_periodDate='$late_periodDate' and late_EmpID='$EmpID' and late_minutes='$late_minutes'";
		$r_ttardinesscnt 	= mysqli_query($conhris,$q_ttardinesscnt) or die(mysql_error());
		$d_ttardinesscnt	= mysqli_fetch_row($r_ttardinesscnt);
		$ttardinesscount	= $d_ttardinesscnt[0];
		if($ttardinesscount == 1){
			echo "duplicate";
		}else{
			$late_serial 	= 'late'.substr(uniqid(), 5, 8);
			$q_inttardiness = "INSERT INTO timekeepingtardiness VALUES(null,'$late_serial','$late_compID','$late_branchID','$EmpID','$late_periodYear',
							'$late_periodDate','$late_timestart','$late_timesend','$late_minutes','$createdBy','$createdAt')";
			$r_inttardiness = mysqli_query($conhris,$q_inttardiness) or die(mysql_error());
			echo "success";
		}

	}


	if($master_key === 'modaldtrpostingconfirmation'){

		$dtr_id 			= $_POST["dtr_id"];
		$dtrlallowance 		= $_POST["dtrlallowance"];
		$dtr_EmpID 			= $_POST["EmpID"];
		$dtr_summary 		= htmlspecialchars($_POST["dtr_summary"], ENT_QUOTES);
		$dtr_periodStart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$dtr_periodEnd 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$dtr_dutyhours 		= $_POST["dtr_dutyhours"];
		$dtr_dutyamount 	= $_POST["dtr_dutyamount"];
		$dtr_sunday 		= $_POST["dtr_sunday"];
		$dtr_holiday 		= $_POST["dtr_holiday"];
		$dtr_absent 		= $_POST["dtr_absent"];
		$dtr_tardiness 		= $_POST["dtr_tardiness"];
		$dtr_overtime 		= $_POST["dtr_overtime"];
		$dtr_undertime 		= $_POST["dtr_undertime"];
		$dtr_suspension 	= $_POST["dtr_suspension"];
		$dtr_prorate 		= $_POST["dtr_prorate"];
		$dtr_amortization 	= $_POST["tamortization"];
		$dtr_blankdays 		= $_POST["dtr_blankdays"];
		$dtr_workingdays 	= $_POST["dtr_workingdays"];
		$dtr_cola 			= $_POST["dtr_cola"];
		$dtr_word 			= $_POST["dtr_word"];
		$dtr_serial 		= 'dtr'.substr(uniqid(), 5, 8);

		// $tdtrt_remaining 	= $dtrlallowance - $dtr_tardiness;
		// $tdtrt_periodYear 	= date('Y', strtotime($_POST["resperiondstart"]));
		// $tdtrt_periodMonth 	= date('m', strtotime($_POST["resperiondstart"]));
		// if($tdtrt_remaining < 0){
		// 	$tdtrt_remarks = "close";
		// }else{
		// 	$tdtrt_remarks = "open";
		// }
		// $q_upttardiness = "UPDATE timekeepingdtr_tardiness SET tdtrt_remaining='$tdtrt_remaining', tdtrt_remarks='$tdtrt_remarks' 
		// 				WHERE tdtrt_EmpID='$dtr_EmpID' and tdtrt_periodYear='$tdtrt_periodYear' and tdtrt_periodMonth='$tdtrt_periodMonth'";
		// $r_upttardiness = mysqli_query($conhris,$q_upttardiness) or die(mysql_error());

		if($dtr_id == 0){

			$q_attendancecnt 	= "SELECT COUNT(*) FROM timekeepingdtr WHERE dtr_EmpID='$dtr_EmpID' and dtr_periodStart='$dtr_periodStart' 
								and dtr_periodEnd='$dtr_periodEnd'"; 
			$r_attendancecnt 	= mysqli_query($conhris,$q_attendancecnt) or die(mysql_error());
			$d_attendancecnt 	= mysqli_fetch_row($r_attendancecnt);

			if($d_attendancecnt[0] == 0){
				$q_inattendance = "INSERT INTO timekeepingdtr VALUES(null,'$dtr_serial','$dtr_EmpID','$dtr_workingdays','$dtr_blankdays',
								'$dtr_summary','$periodYear','$dtr_periodStart','$dtr_periodEnd','$dtr_dutyhours','$dtr_dutyamount',
								'$dtr_amortization','$dtr_sunday','$dtr_holiday','$dtr_absent','$dtr_suspension','$dtr_tardiness',
								'$dtr_overtime','$dtr_undertime','$dtr_prorate','$dtr_cola','$dtr_word','closed','$createdBy','$createdAt',
								'$createdBy','$createdAt')";
				$r_inattendance = mysqli_query($conhris,$q_inattendance) or die(mysql_error());
				echo "success";
			}else{
				echo "duplicate";
			}

		}else{

			$q_upattendance = "UPDATE timekeepingdtr SET dtr_summary='$dtr_summary', dtr_dutyhours='$dtr_dutyhours', dtr_blankdays='$dtr_blankdays',
							dtr_dutyamount='$dtr_dutyamount', dtr_amortization='$dtr_amortization', dtr_sunday='$dtr_sunday', 
							dtr_holiday='$dtr_holiday', dtr_absent='$dtr_absent', dtr_suspension='$dtr_suspension', dtr_tardiness='$dtr_tardiness', 
							dtr_overtime='$dtr_overtime', dtr_undertime='$dtr_undertime', dtr_status='closed', dtr_cola='$dtr_cola', 
							dtr_word='$dtr_word', dtr_prorate='$dtr_prorate', dtr_modifiedBy='$createdBy', dtr_modifiedAt='$createdAt' 
							WHERE dtr_id='$dtr_id'";
			$r_upattendance = mysqli_query($conhris,$q_upattendance) or die(mysql_error());
			echo "altered";

		}
	}


	if($master_key === 'modalremovelateconfirmation'){

		$late_id 		= $_POST["late_id"];
		$q_deltardiness = "DELETE FROM timekeepingtardiness WHERE late_id='$late_id'";
		$r_deltardiness = mysqli_query($conhris,$q_deltardiness) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	if($master_key === 'modaltrackingslipSave'){

		$tktr_id 			= $_POST['tktr_id'];
		$tktr_empID 		= $_POST['tktr_empID'];
		$tktr_periodDate 	= date('Y-m-d', strtotime($_POST['tktr_periodDate']));
		$tktr_startTime 	= date('H:i:s', strtotime($_POST['tktr_startTime']));
		$tktr_endTime 		= date('H:i:s', strtotime($_POST['tktr_endTime']));
		$tktr_particular 	= htmlspecialchars($_POST['tktr_particular'], ENT_QUOTES);
		$tktr_mtkthID 		= $_POST['tktr_mtkthID'];
		$tktr_mtkthAttlog 	= $_POST['tktr_mtkthAttlog'];
		$tktr_countAttlog 	= $_POST['tktr_mtkthAttlog'];
		$tktr_serial 		= 'tktr'.substr(uniqid(), 5, 8);
		$approvedParticular = "update by timekeeping personnel id#".$createdBy;

		$q_deltcurrent 	= "DELETE FROM timekeepingcurrent WHERE tk_linkid='$tktr_id' and tk_remarks='tracking'";
		$r_deltcurrent 	= mysqli_query($conhris,$q_deltcurrent) or die(mysql_error());

		if($tktr_mtkthAttlog != 0){
			if($tktr_startTime === $tktr_endTime){
				$tktr_mtkthAttlog = 1;
			}
		}

		if($tktr_mtkthAttlog == 1){

			date_default_timezone_set("Asia/Manila");
			$periodStart 	= date('H:i:s', strtotime($_POST["tktr_startTime"]));
	        $taserial 		= 'tt'.substr(uniqid(), 5, 8);

	        $q_tcurrentcnt 	= "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_emp_id='$tktr_empID' and tk_date='$tktr_periodDate' and 
	        				tk_time='$periodStart' and tk_linkid='$tktr_id' and tk_remarks='tracking'";
			$r_tcurrentcnt 	= mysqli_query($conhris,$q_tcurrentcnt) or die(mysql_error());
			$d_tcurrentcnt 	= mysqli_fetch_row($r_tcurrentcnt);
			if($d_tcurrentcnt[0] == 0){
				$q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$tktr_empID','10','$tktr_periodDate',
							'$periodStart','$tktr_id','tracking','active','$createdBy','$createdAt','$createdBy','$createdAt')";
		        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());
			}

		}else if($tktr_mtkthAttlog == 2){

			date_default_timezone_set("Asia/Manila");
			$periodStart 	= date('H:i:s', strtotime($_POST["tktr_startTime"]));
	        $taserial 		= 'tt'.substr(uniqid(), 5, 8);

	        $q_tcurrentcnt 	= "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_emp_id='$tktr_empID' and tk_date='$tktr_periodDate' and 
	        				tk_time='$periodStart' and tk_linkid='$tktr_id' and tk_remarks='tracking'";
			$r_tcurrentcnt 	= mysqli_query($conhris,$q_tcurrentcnt) or die(mysql_error());
			$d_tcurrentcnt 	= mysqli_fetch_row($r_tcurrentcnt);
			if($d_tcurrentcnt[0] == 0){
				$q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$tktr_empID','10','$tktr_periodDate',
							'$periodStart','$tktr_id','tracking','active','$createdBy','$createdAt','$createdBy','$createdAt')";
		        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());
			}

	        $periodEnd 	= date('H:i:s', strtotime($_POST["tktr_endTime"]));
	        $taserial 	= 'tt'.substr(uniqid(), 5, 8);
	        $q_tcurrentcnt 	= "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_emp_id='$tktr_empID' and tk_date='$tktr_periodDate' and 
	        				tk_time='$periodEnd' and tk_linkid='$tktr_id' and tk_remarks='tracking'";
			$r_tcurrentcnt 	= mysqli_query($conhris,$q_tcurrentcnt) or die(mysql_error());
			$d_tcurrentcnt 	= mysqli_fetch_row($r_tcurrentcnt);
			if($d_tcurrentcnt[0] == 0){
				$q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$tktr_empID','10','$tktr_periodDate',
							'$periodEnd','$tktr_id','tracking','active','$createdBy','$createdAt','$createdBy','$createdAt')";
		        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());
			}
		     
		}

		$q_upttracking  = "UPDATE timekeepingtracking SET tktr_periodDate='$tktr_periodDate', tktr_mtkthID='$tktr_mtkthID', 
						tktr_mtkthAttlog='$tktr_countAttlog', tktr_startTime='$tktr_startTime', tktr_endTime='$tktr_endTime', 
						tktr_hrRemarks='approvedwithpay', tktr_approvedParticular='$approvedParticular', tktr_hrpostedBy='$createdBy', 
						tktr_hrpostedAt='$createdAt', tktr_hrmodifiedBy='$createdBy', tktr_hrmodifiedAt='$createdAt' WHERE 
						tktr_id='$tktr_id'";
		$r_upttracking 	= mysqli_query($conhris,$q_upttracking) or die(mysql_error());

		$q_uptfiling  	= "UPDATE timekeepingfiling SET tkf_periodStart='$tktr_periodDate', tkf_periodEnd='$tktr_periodDate' 
						WHERE tkf_taID='$tktr_id' and tkf_mtkaID='10'";
		$r_uptfiling 	= mysqli_query($conhris,$q_uptfiling) or die(mysql_error());
		echo "altered";
	}


	if($master_key === 'modaltrackingremoveconfirmation'){

		$tktr_id 		= $_POST["trackingID"];
		$q_deltcurrent 	= "DELETE FROM timekeepingcurrent WHERE tk_linkid='$tktr_id' and tk_remarks='tracking'";
		$r_deltcurrent 	= mysqli_query($conhris,$q_deltcurrent) or die(mysql_error());
		$q_upttracking  = "UPDATE timekeepingtracking SET tktr_remark='cancelled', tktr_approvedRemark='cancelled', 
						tktr_hrRemarks='cancelled', tktr_hrmodifiedBy='$createdBy', tktr_hrmodifiedAt='$createdAt' 
						WHERE tktr_id='$tktr_id'";
		$r_upttracking 	= mysqli_query($conhris,$q_upttracking) or die(mysql_error());
		// $q_delttracking = "DELETE FROM timekeepingtracking WHERE tktr_id='$tktr_id'";
		// $r_delttracking = mysqli_query($conhris,$q_delttracking) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'insertlateallowance'){

		$tdtrt_EmpID 		= $_POST["EmpID"];
		$tdtrt_allowance 	= $_POST["dtrlallowance"];
		$tdtrt_periodYear 	= date("Y", strtotime($_POST["resperiondstart"]));	
		$tdtrt_periodMonth 	= date("m", strtotime($_POST["resperiondstart"]));

		$q_ttardinesscount 	= "SELECT COUNT(*) FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$tdtrt_EmpID' and tdtrt_periodYear='$tdtrt_periodYear' 
							and tdtrt_periodMonth='$tdtrt_periodMonth'"; 
		$r_ttardinesscount 	= mysqli_query($conhris,$q_ttardinesscount) or die(mysql_error());
		$d_ttardinesscount 	= mysqli_fetch_row($r_ttardinesscount);

		if($d_ttardinesscount[0] == 0){
			
			$tdtrt_serial 	= 'all'.substr(uniqid(), 5, 8);
			$q_inttardiness = "INSERT INTO timekeepingdtr_tardiness VALUES(null,'$tdtrt_serial','$tdtrt_EmpID','$tdtrt_periodYear',
							'$tdtrt_periodMonth','$tdtrt_allowance','$tdtrt_allowance','active','$createdBy','$createdAt')";
			$r_inttardiness = mysqli_query($conhris,$q_inttardiness) or die(mysql_error());
			echo "success";

		}else{

			if($tdtrt_allowance == 0){
				$q_upttardiness = "UPDATE timekeepingdtr_tardiness SET tdtrt_allowance='$tdtrt_allowance' WHERE tdtrt_EmpID='$tdtrt_EmpID' 
								and tdtrt_periodYear='$tdtrt_periodYear' and tdtrt_periodMonth='$tdtrt_periodMonth'";
				$r_upttardiness = mysqli_query($conhris,$q_upttardiness) or die(mysql_error());
			}
			echo "duplicate";

		}

	}

	if($master_key === 'btngenerateattendanceperbranch'){

		$_SESSION['pypccompanyID'] 		=  $_POST["comp_id"];
		$_SESSION['pypcbranchID'] 		=  $_POST["branch_id"];
		$_SESSION['pypcdepartmentID'] 	=  $_POST["dep_ID"];
		$_SESSION['pypccompanyName'] 	=  $_POST["compName"];
		$_SESSION['pypcbranchName'] 	=  $_POST["branchName"];
		$_SESSION['pypcdepartmentName'] =  $_POST["depName"];
		$_SESSION['pypcpayrollStart'] 	=  $_POST["payrollStart"];
		$_SESSION['pypcpayrollEnd'] 	=  $_POST["payrollEnd"];
		$_SESSION['pypcpayrollDate'] 	=  $_POST["payrollDate"];
		$_SESSION['headercompID'] 		=  $_POST["comp_id"];
		$_SESSION['headerbranchID'] 	=  $_POST["branch_id"];

		echo "Successfully Printable!";

	}

	if($master_key === 'modalprintindividualattlogconfirmation'){

		$_SESSION['pypcEmployeeID'] 	=  $_POST["EmployeeID"];
		$_SESSION['pypcEmployeeAppID'] 	=  $_POST["EmployeeAppID"];
		$_SESSION['pypcEmployeeName'] 	=  $_POST["EmployeeName"];
		$_SESSION['pypcpayrollStart'] 	=  $_POST["payrollStart"];
		$_SESSION['pypcpayrollEnd'] 	=  $_POST["payrollEnd"];
		$_SESSION['pypcpayrollDate'] 	=  $_POST["payrollDate"];
		$_SESSION['headercompID'] 		=  $_POST["comp_id"];
		$_SESSION['headerbranchID'] 	=  $_POST["branch_id"];
		echo "Successfully Printable!";

	}


	if($master_key === 'two_periodTotal'){

		date_default_timezone_set("Asia/Manila");
		$startDate 		= strtoupper(date('Y-m-d', strtotime($_POST["tktr_periodDate"])));
		$periodStart 	= strtoupper(date('H:i:s', strtotime($_POST["two_startperiodTime"])));
		$periodEnd 		= strtoupper(date('H:i:s', strtotime($_POST["two_endperiodTime"])));

		$startTime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$periodStart));
		$endTime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$periodEnd));

		$tstartTime = new DateTime($startTime); 
		$tstartDiff = $tstartTime->diff(new DateTime($endTime));
		$lateminutes 	= (($tstartDiff->h * 60 + $tstartDiff->i) / 60) * 60;
		echo $lateminutes;

	}

	include("conn_close.php");
	
 ?>