<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];

	if($master_key === 'showlistofmasterfileattlogsummary'){

		$pypccompanyID 		= $_SESSION['pypccompanyID'];
		$pypcbranchID 		= $_SESSION['pypcbranchID'];
		$pypcdepartmentID 	= $_SESSION['pypcdepartmentID'];
		$pypccompanyName 	= $_SESSION['pypccompanyName'];
		$pypcbranchName 	= $_SESSION['pypcbranchName'];
		$pypcdepartmentName = $_SESSION['pypcdepartmentName'];
		$companyID 			= $_SESSION['pypccompanyID'];

		if($pypcdepartmentID == 0){

			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
						and empd.empd_branchID=br.branch_id and br.branch_id='$pypcbranchID' and br.comp_id=com.comp_id and 
						empd.empd_mdepID=mdep.mdep_id and me.me_mecID=1 order by me.lname asc";

		}else{

			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
						and empd.empd_branchID=br.branch_id and br.branch_id='$pypcbranchID' and br.comp_id=com.comp_id and 
						empd.empd_mdepID=mdep.mdep_id and me.me_mecID=1 and mdep.mdep_id='$pypcdepartmentID' order by me.lname asc";

		}

		$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
		$d_memployee 	= mysqli_num_rows($r_memployee);
		if($d_memployee > 0 ){
			while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

				if($d_memployee['MName'] === ""){
					$EmployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
				}else{
					$EmployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
				}
				$EmpID 			= $d_memployee['EmpID'];
				$AppID 			= $d_memployee['me_appID'];
				$hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

				if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
					$CallSign 	= '';
				}else{
					$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
				}

				$idPeriodStart 		= date('Y-m-d', strtotime($_SESSION['pypcpayrollStart']));
				$idPeriodEnd 		= date('Y-m-d', strtotime($_SESSION['pypcpayrollEnd']));
				$pypcpayrollDate 	= date('Y-m-d', strtotime($_SESSION['pypcpayrollDate']));
				$periodYear 		= date('Y', strtotime($_SESSION['pypcpayrollEnd']));

				echo '
					<tr class="table-dark" style="background-color: #16181b !important; color: white !important">
                        <td class="text-center" colspan="15">'.strtoupper($EmployeeName).''.$CallSign.', Hired: '.$hiredTDate.'</td>
                    </tr>
				';

				echo '
					<tr class="table-primary">
                        <td class="text-center" width="9%">DATE</td>
                        <td class="text-center" width="6.17%">IN</td>
                        <td class="text-center" width="6.17%">OUT</td>
                        <td class="text-center" width="6.17%">IN</td>
                        <td class="text-center" width="6.17%">OUT</td>
                        <td class="text-center" width="6.17%">IN</td>
                        <td class="text-center" width="6.17%">OUT</td>
                        <td class="text-center" width="6.17%">IN</td>
                        <td class="text-center" width="6.17%">OUT</td>
                        <td class="text-center" width="6.17%">IN</td>
                        <td class="text-center" width="6.17%">OUT</td>
                        <td class="text-center" width="6.17%">IN</td>
                        <td class="text-center" width="6.17%">OUT</td>
                        <td class="text-end" width="6.17%">DETAILS</td>
                        <td class="text-center" width="9%">HRs</td>
                    </tr>
				';

				$yesterdayHours = 0;
				$regularholiday = 0;
				$regularduty 	= 0;
				$regularsunday 	= 0;
				$regularlates 	= 0;
				$regularabsent 	= 0;
				$regsuspension 	= 0;
				$regularamount 	= 0;
				$totalundertime = 0;
				$totalovertime 	= 0;

				$colacounter 		= 0;
				$workonrestday 		= 0;

				$totalworkingDays 	= 0;
				$totalblankDays 	= 0;

				$tamortization 	= 0;

				$totalprorate 	= 0;

				$regularsummary = "DTR Summary : ";

				$countundertime = 0;
				$countovertime 	= 0;

				$halfpackagerate = 0;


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

					$q_emprate 	= "SELECT empr_period, empr_basic, empr_cola FROM employmentrate WHERE empr_appID='$AppID' and 
								empr_periodDate<='$startDate' order by empr_periodDate desc limit 0,1";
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

					$workingSchedule 	= '('.round(date('h', strtotime($tschedulein))).'-'.round(date('h', strtotime($tscheduleout))).')';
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
								$regularabsent 	= $regularabsent + $ttotaldutyhours;

							}else if($mtka_particular === "Suspension"){

								$tdtrs_salary 	= $salarypertday;
								$tdtrs_amount 	= $salaryperhour * $ttotaldutyhours;
								$regsuspension 	= $regsuspension + $ttotaldutyhours;

							}else if($mtka_particular === "Miscarriage Leave" || $mtka_particular === "Maternity Leave" || $mtka_particular === "Indefinite Leave"){

								if($currentweekday != 0){
									$totalblankDays = $totalblankDays + 1;
								}

							}

							if($mtka_type === "approvedwithpay"){
								$totalwithpay 	= $totalwithpay + 1;
								$totalhoursduty = $totalhoursduty + $ttotaldutyhours;
								$bagdecolor 	= "success";
								$AActivitieshour = $ttotaldutyhours;
							}else{
								$totalwithotpay = $totalwithotpay + 1;
								// $totalhoursduty = $totalhoursduty + 0;
								$bagdecolor 	= "danger";
								$dActivitieshour = $ttotaldutyhours;
							}

							if($currentweekday == 0){

								$notation 	= $notation.'<span class="badge badge-pill bg-'.$bagdecolor.'">'.$mtka_particular.', '.
											$ta_particular.', '.$ta_periodDays.'</span>,';

							}else{

								$notation 	= $notation.'<span class="badge badge-pill bg-'.$bagdecolor.'">'.$mtka_particular.', '.
											$ta_particular.', '.$ta_periodDays.'</span>,';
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

							$notation 	= $notation.'<span class="badge badge-pill bg-'.$bagdecolor.'">'.$tuo_particular.', '.
													$underoverStart.'-'.$underoverEnd.', '.$tuo_consume.'</span>,';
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
						$totalhoursduty = 4;
					}else{
						$totalhoursduty = $totalhoursduty - $dActivitieshour;
					}

					echo '<tr>';

						echo '<td class="text-center">'.$startmonthDay.' *'.$ratecategory.''.$workingSchedule.'</td>';

						$zeroattlog = "";
						$oneattlog 	= "";

						if($d_tcurrentcnt[0] != 0){

							if($ratecola != 0){
								$colacounter = $colacounter + 1;
							}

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

		                                if($dtrdutyHours == 0){

		                                	if($tremarks === "Tracking"){

												$attlogtracking = $attlogtracking + 1;
												echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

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
													$noinouttype 	= "SELECT PENALTY CATEGORY";
												}

												echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

											}else{

												echo strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time'])));

											}

		                                }else{

		                                	if($d_tcurrentcnt[0] == 1){

			                                	echo strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time'])));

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

														// for late trap here
														echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time'])))
															.' </b><span class="badge badge-pill bg-danger">'.$lateminutes.'</span>,';

													}else{


														if($tremarks === "Tracking"){

															$attlogtracking = $attlogtracking + 1;
															echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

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
																$noinouttype 	= "SELECT PENALTY CATEGORY";
															}

															echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

														}else{

															echo strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time'])));

														}


													}

													$oneattlog = date("H:i:s", strtotime($d_tcurrent['tk_time']));

												}else if($attlogcounter == 0){

													if($tremarks === "Tracking"){

														$attlogtracking = $attlogtracking + 1;
														echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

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
															$noinouttype 	= "SELECT PENALTY CATEGORY";
														}
														echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

													}else{

														
														echo strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time'])));

													}

													$zeroattlog = date("H:i", strtotime($d_tcurrent['tk_time']));

												}else if($attlogcounter == 1 and $numberofAttlog >= 3){

													if($numberofAttlog == $d_tcurrentcnt[0]){

														if($tremarks === "Tracking"){

															$attlogtracking = $attlogtracking + 1;
															echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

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
																$noinouttype 	= "SELECT PENALTY CATEGORY";
															}
															echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

														}else{

															echo strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time'])));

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

																echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).' </b><span class="badge badge-pill bg-danger">'.$lateminutes.'</span>,';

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
																	$noinouttype 	= "SELECT PENALTY CATEGORY";
																}
																echo '<b class="text-dark">'.
										                                	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).' </b> 
										                                	<span class="badge badge-pill bg-danger">'.$lateminutes.'</span>,';

															}else{

																echo '<b class="text-dark">'.
										                                	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).' </b> 
										                                	<span class="badge badge-pill bg-danger">'.$lateminutes.'</span>,';

															}
																

														}else{

															$midmorningfrom = date('H:i:s', strtotime('9:00:00'));
															$midmorningend 	= date('H:i:s', strtotime('10:30:00'));
															$midafterfrom 	= date('H:i:s', strtotime('15:00:00'));
															$midafterend 	= date('H:i:s', strtotime('16:00:00'));

															if($zeroattlog > $midmorningfrom && $zeroattlog < $midmorningend || $zeroattlog > $midafterfrom && $zeroattlog < $midafterend){

																if($startmins > 15){

																	$lateminutes = $startmins - 15;
																	echo '<b class="text-dark">'.
											                                	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).' </b> 
											                                	<span class="badge badge-pill bg-danger">'.$lateminutes.'</span>,';

																}else{

																	if($tremarks === "Tracking"){

																		$attlogtracking = $attlogtracking + 1;
																		echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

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
																			$noinouttype 	= "SELECT PENALTY CATEGORY";
																		}
																		echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

																	}else{

																		echo strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time'])));

																	}

																}

															}else{

																if($tremarks === "Tracking"){

																	$attlogtracking = $attlogtracking + 1;
																	echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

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
																		$noinouttype 	= "SELECT PENALTY CATEGORY";
																	}
																	echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

																}else{

																	echo strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time'])));

																}

															}
														}

													}
														
												}else{

													if($tremarks === "Tracking"){

														$attlogtracking = $attlogtracking + 1;
														echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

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
															$noinouttype 	= "SELECT PENALTY CATEGORY";
														}
														echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

													}else{

														echo strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time'])));

													}

												}

											}else{

												if($tremarks === "Tracking"){

													$attlogtracking = $attlogtracking + 1;
													echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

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
														$noinouttype 	= "SELECT PENALTY CATEGORY";
													}
													echo '<b class="text-dark">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'<b/>';

												}else{

													echo strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time'])));

												}

												if($attlogcounter == 0){

													$zeroattlog = date("H:i", strtotime($d_tcurrent['tk_time']));

												}

											}

										}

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
									
									$notation 	= $notation.'<span class="badge badge-pill bg-danger">late: '.
														$late_timesend.', '.$late_minutes.' min(s)</span>';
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
								$notation 	= $notation.'<span class="badge badge-pill bg-primary" data-key="t-hot">'.$tnotation.'</span>,';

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

									$notation 	= $notation.'<span class="badge badge-pill bg-danger" data-key="t-hot">'.$penaltynotation.'</span>,';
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
									$q_mtdholidays 	= "SELECT thold_id FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
													thold_periodDate='$startDate' and thold_type='specialnon'"; 
									$r_mtdholidays 	= mysqli_query($conhris,$q_mtdholidays) or die(mysql_error());
									$d_mtdholidays 	= mysqli_fetch_row($r_mtdholidays);
									$thold_id 		= $d_mtdholidays[0];
									$regularholiday = $regularholiday + 1;

									$notation 	= $notation.'<span class="badge badge-pill bg-'.$spancolor.'" data-key="t-hot">'.
												ucwords('specialnon').','.strtoupper($thold_particular).' +'.$equivalent.''.$getthirtyrate.'</span>,';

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
									$notation 	= $notation.'<span class="badge badge-pill bg-'.$spancolor.'" data-key="t-hot">'.
			                                    ucwords('specialnon').','.strtoupper($thold_particular).' +'.round(8 * $holidaypercent).'</span>,';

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

												$spancolor 		= "success";
												$equivalent 	= "100%";
												$holidaypercent = 1;
												$regularholiday = $regularholiday + 1;
												$holidaycounter = $holidaycounter + 1;

											}else{

												$getthirtyrate 	= "";
												$spancolor 		= "success";
												$equivalent 	= "100%";
												$holidaypercent = 0;
												// $regularholiday = $regularholiday + 1;
												$holidaycounter = $holidaycounter + 1;
												$totalhoursduty = 8;
												
											}

										}else{

											if($d_emprate[0] === "Daily Rate"){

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
													$regularholiday = $regularholiday + 1;
													$holidaycounter = $holidaycounter + 1;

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
														$regularholiday = $regularholiday + 1;
														$holidaycounter = $holidaycounter + 1;

													}else{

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
															$regularholiday = $regularholiday + 1;
															$holidaycounter = $holidaycounter + 1;

														}else if($ttsd_tdhID == 7 && $d_emprate[0] === "Daily Rate"){

															$spancolor 		= "success";
															$equivalent 	= "100%";
															$holidaypercent = 1;

															$thold_salary 	= $salarypertday;
															$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
															$regularholiday = $regularholiday + 1;
															$holidaycounter = $holidaycounter + 1;

														}else{

															$spancolor 		= "danger";
															$equivalent 	= "0%";
															$holidaypercent = 0;
															$holidaycounter = $holidaycounter + 1;

														}

													}

												}

											}else if($d_emprate[0] === "Package Rate"){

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
											$regularholiday = $regularholiday + 1;

										}else{

											$spancolor 		= "secondary";
											$equivalent 	= "0%";
											$holidaypercent = 0;
											if($d_emprate[0] === "Daily Rate"){
												$thold_salary 	= $salarypertday;
												$regularholiday = $regularholiday + 1;
											}else{
												$totalhoursduty = 8;
											}

										}

									}

									$notation 	= $notation.'<span class="badge badge-pill bg-'.$spancolor.'" data-key="t-hot">'.
				                                ucwords($tthol_type).','.strtoupper($thol_particular).' +'.$equivalent.''.$getthirtyrate.'</span>,';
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
											$tdtrs_tamount 	= $tthold_salary * $totalhoursduty;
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

							$notation 	= $notation.'<span class="badge badge-pill bg-success" data-key="t-hot">Sunday</span>,';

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
								// }else if($totalhoursduty >= 7){
								// 	$totalhoursduty = $totalhoursduty - 1;
								// }else if($totalhoursduty >= 5){
								// 	$totalhoursduty = $totalhoursduty - 1;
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
									$totalprorate 	= $totalprorate + $totalhoursduty;

								}
									
							}else{

								$totalhoursduty = $totalhoursduty + 0;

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
								'.$notation.'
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

									$regularduty 	= $regularduty + round($totalhoursduty,2);
									$salaryperday 	= str_replace(",", "", number_format($salaryperhour * round($totalhoursduty),2));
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

						// echo '
						// 	<td class="text-center">'.$tschedulein.' '.$tscheduleout.' '.$salaryperday.'</td>
						// ';
						 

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
						$regularsummary = $regularsummary." Blank : <b class='text-dark'>".$totalblankDays.' days</b>,';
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

				echo '
					<tr class="table-success" style="background-color: #d5f5e3 !important">
						<td class="text-center"  colspan="15">'.$regularsummary.'</td>
			        </tr>
				';

			}
		}

	}

	include("conn_close.php");
	
 ?>