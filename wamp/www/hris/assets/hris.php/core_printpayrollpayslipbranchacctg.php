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

	if($master_key === 'showlistofpayrollpayslipdetails'){

		$counter 			= 0;
		$comp_id 			= $_SESSION['pysumCompanyID'];
		$branch_id 			= $_SESSION['pysumBranchID'];
		$branch_name 		= $_SESSION['pysumBranchName'];
		$dep_ID 			= $_SESSION['pysumDepartmentID'];
		$resperiondstart 	= date('Y-m-d', strtotime($_SESSION['pysumPeriodStart']));
		$resperiondend 		= date('Y-m-d', strtotime($_SESSION['pysumPeriodEnd']));
		$resperiondDay		= date('d', strtotime($resperiondend));
		if($resperiondDay == 15){
			$resperiondpyDate = date("Y-m-t", strtotime($resperiondend));
		}else{
			$resperiondpyDate = date("Y-m-d", strtotime("+15 days", strtotime($resperiondend)));
		}

		if($dep_ID == 0){

			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
						WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
						and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
						empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
						pys.prs_payrollEnd='$resperiondend' order by me.lname asc";

		}else{

			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
						WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
						and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
						empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
						pys.prs_payrollEnd='$resperiondend' and mdep.mdep_id='$dep_ID' order by me.lname asc";

		}

		$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
		$d_memployee 	= mysqli_num_rows($r_memployee);
		if($d_memployee > 0 ){
			while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

				$counter = $counter + 1;
				if($d_memployee['MName'] === ""){
					$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
				}else{
					$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
				}
				$EmpID 	= $d_memployee['EmpID'];
				$AppID 	= $d_memployee['me_appID'];
				$mmecID = $d_memployee['me_mecID'];
				$mpos_particular= strtoupper($d_memployee['mpos_particular']);
				
				$employeeName 	= str_replace("-", " - ", $employeeName);
			    $employeeName 	= str_replace(" - ", "-", $employeeName);
			    $hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

				if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
					$CallSign 	= '';
				}else{
					$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
				}

				

				$q_pyconverter 	= "SELECT * FROM payroll_atmnumber as patm, masterfile_bankname as mbn WHERE patm.atm_mbnID=mbn.mbn_id and 
								patm.atm_EmpID='$EmpID' order by patm.atm_effectiveDate desc limit 0,1";
				$r_pyconverter 	= mysqli_query($conhris,$q_pyconverter) or die(mysql_error());
				$d_pyconverter 	= mysqli_num_rows($r_pyconverter);
				if($d_pyconverter > 0 ){
					while($d_pyconverter = mysqli_fetch_assoc($r_pyconverter)) {
						$atm_id 	= $d_pyconverter['atm_id'];
						$atm_number = $d_pyconverter['atm_number'];
						$mbn_code 	= $d_pyconverter['mbn_code'];
						$pysubject 	= $mbn_code.' #'.$atm_number;
					}
				}else{
					$atm_id 	= 0;
					$atm_number = $EmpID;
					$mbn_code 	= "CASH";
					$pysubject 	= $mbn_code.' #'.$atm_number;
				}

				// echo '

                //     <div class="mt-3">
                //         <p class="text-muted mb-1">Subject : <b class="text-dark">'.strtoupper($pysubject).', PAYSLIP</b></p>
                //         <p class="text-muted mb-1">Payout Date : <b class="text-dark">'.strtoupper(date('M d, Y', strtotime($resperiondpyDate))).'</b></p>
                //         <p class="text-muted mb-1">Period Cover : <b class="text-dark">'.strtoupper(date('M d', strtotime($resperiondstart))).' - '.strtoupper(date('M d, Y', strtotime($resperiondend))).'</b></p>
                //     </div>

				// ';

				$idPeriodStart 	= $resperiondstart;
				$idPeriodEnd 	= $resperiondend;
				$prs_netpay 	= 0;
				$prs_totallate 	= 0;
				$prs_deductlate = 0;

				$q_pysummary 	= "SELECT * FROM payroll_summary WHERE prs_EmpID='$EmpID' and prs_payrollStart='$idPeriodStart' and 
								prs_payrollEnd='$idPeriodEnd'";
				$r_pysummary 	= mysqli_query($conhris,$q_pysummary) or die(mysql_error());
				$d_pysummary 	= mysqli_num_rows($r_pysummary);
				if($d_pysummary > 0 ){
					while($d_pysummary = mysqli_fetch_assoc($r_pysummary)) {
						$payrollDate 	= strtoupper(date('M d, Y', strtotime($d_pysummary['prs_payrollDate'])));
						$prs_netpay 	= $d_pysummary['prs_netpay'];
						$prs_totallate 	= $d_pysummary['prs_totallate'];
						$prs_deductlate = $d_pysummary['prs_deductlate'];
						$prs_createdBy 	= $d_pysummary['prs_createdBy'];
						$prsserial 		= strtoupper($d_pysummary['prs_serial']);
						$prs_positionID = $d_pysummary['prs_positionID'];
					}
				}else{
					$prs_createdBy 	= 702;
					$prsserial 		= strtoupper('prs'.substr(uniqid(), 5, 8));
					$prs_positionID = 0;
				}

				$q_mposition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$prs_positionID'";
				$r_mposition 	= mysqli_query($conhris,$q_mposition) or die(mysql_error());
				$d_mposition	= mysqli_num_rows($r_mposition);
				if($d_mposition > 0 ){
					while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
						$mpos_particular 	= htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
					}
				}else{
					$mpos_particular 	= "No Designation";
				}

				$q_pyemployee = "SELECT * FROM masterfile_employee WHERE EmpID='$prs_createdBy'";
				$r_pyemployee = mysqli_query($conhris,$q_pyemployee) or die(mysql_error());
				$d_pyemployee = mysqli_num_rows($r_pyemployee);
				if($d_pyemployee > 0 ){
					while($d_pyemployee = mysqli_fetch_assoc($r_pyemployee)) {

						if($d_pyemployee['MName'] === ""){
							$pyemployeeName = $d_pyemployee['FName'].' '.$d_pyemployee['LName'];
						}else{
							$pyemployeeName = $d_pyemployee['FName'].' '.substr($d_pyemployee['MName'],0,1).'. '.$d_pyemployee['LName'];
						}
						$pyemployeeName 	= str_replace("-", " - ", $pyemployeeName);
					    $pyemployeeName 	= ucwords(strtolower($pyemployeeName));
					    $pyemployeeName 	= str_replace(" - ", "-", $pyemployeeName);
					}
				}


				$q_emprate 	= "SELECT empr_period, empr_basic, empr_cola FROM employmentrate WHERE empr_appID='$AppID' and 
							empr_periodDate<='$idPeriodStart' order by empr_periodDate desc limit 0,1";
				$r_emprate 	= mysqli_query($conhris,$q_emprate) or die(mysql_error());
				$d_emprate 	= mysqli_fetch_row($r_emprate);
				$ratetype 	= $d_emprate[0];
				$ratebasic 	= $d_emprate[1];
				$ratecola 	= $d_emprate[2];

				$totalcola 		= 0;
				$totalword 		= 0;

				$totalgrosspay 	= 0;

				$ratehourly 	= 0;
				$rateperday 	= 0;
				$ratepermonth 	= 0;

				$totalabsent 	= 0;
				$totalsuspense 	= 0;
				$totallatepenalty 	= 0;

				$salarybases 	= "";

				echo '

					<div class="table-responsive mt-2">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr class="table-dark">
                                    <td colspan="5" class="">
                                        '.strtoupper($employeeName).' * '.strtoupper($mpos_particular).' * '.strtoupper($pysubject).' *  '.strtoupper(date('M d', strtotime($resperiondstart))).' - '.strtoupper(date('M d, Y', strtotime($resperiondend))).' * '.$_SESSION['pysumCompanyName'].', '.$_SESSION['pysumBranchName'].'
                                    </td>
                                </tr>
                            </thead>
                            <tbody>

                            ';

					$q_tholidayscnt = "SELECT COUNT(*) FROM timekeepingholidays WHERE tthol_periodDate BETWEEN '$idPeriodStart' and '$idPeriodEnd'";
					$r_tholidayscnt = mysqli_query($conhris,$q_tholidayscnt) or die(mysql_error());
					$d_tholidayscnt = mysqli_fetch_row($r_tholidayscnt);

					$q_tundertime 	= "SELECT * FROM timekeepingdtr WHERE dtr_EmpID='$EmpID' and dtr_periodStart='$idPeriodStart' and dtr_periodEnd='$idPeriodEnd'";
					$r_tundertime 	= mysqli_query($conhris,$q_tundertime) or die(mysql_error());
					$d_tundertime 	= mysqli_num_rows($r_tundertime);
					if($d_tundertime > 0 ){
						while($d_tundertime = mysqli_fetch_assoc($r_tundertime)) {
							
							$dtr_summary 		= $d_tundertime['dtr_summary'];
							$dtr_dutyhours 		= $d_tundertime['dtr_dutyhours'];
							$dtr_dutyamount 	= $d_tundertime['dtr_dutyamount'];

							$dtr_workingdays 	= $d_tundertime['dtr_workingdays'];
							$dtr_amortization 	= $d_tundertime['dtr_amortization'];
							
							$dtr_blankdays 		= $d_tundertime['dtr_blankdays'];

							$dtr_sunday 		= $d_tundertime['dtr_sunday'];	

							$dtr_holiday 		= $d_tundertime['dtr_holiday'];
							$dtr_absent 		= $d_tundertime['dtr_absent'];
							$dtr_suspension 	= $d_tundertime['dtr_suspension'];
							$dtr_tardiness 		= $d_tundertime['dtr_tardiness'];
							$dtr_overtime 		= $d_tundertime['dtr_overtime'];
							$dtr_undertime 		= $d_tundertime['dtr_undertime'];
							$dtr_prorate 		= $d_tundertime['dtr_prorate'];
							$dtr_cola 			= $d_tundertime['dtr_cola'];
							$dtr_word 			= $d_tundertime['dtr_word'];
							$dtr_createdBy 		= $d_tundertime['dtr_createdBy'];

							if($ratetype === "Daily Rate"){

								$workdays 		= $dtr_dutyhours / 8;
								$times 			= "x";
								$rateamount 	= $dtr_dutyamount;
								$workdays 		= round($workdays,3);
								$rateperday 	= round($dtr_amortization / $dtr_workingdays, 2);
								$ratepermonth 	= round(($ratebasic * 313) / 12, 2);
								$salarypertday 	= number_format($ratebasic,2);
								$salarybases 	= 'Monthly : '.number_format($ratepermonth, 2);
								$ratehourly 	= round($rateperday / 8, 2);
								$totalBasicpay 	= $workdays * round($ratebasic,2);
								// $totalBasicpay 	= round($rateamount,2);

							}else if($ratetype === "Package Rate"){

								$workdays 		= "";
								$times 			= "/month";
								$rateamount 	= $ratebasic/2;
								$ratepermonth 	= $dtr_amortization * 2;
								$rateperday 	= round(($ratepermonth / 313) * 12, 2);
								$salarypertday 	= number_format($ratepermonth,2);
								$totalBasicpay 	= round($rateamount,2);
								$salarybases 	= 'Daily : '.number_format($rateperday, 2);
								$ratehourly 	= round($rateperday / 8, 2);

							}else if($ratetype === "Hourly Rate"){
								
								$times 			= "x";
								$rateamount 	= number_format($dtr_dutyamount,2);
								$rateperday 	= 0;
								$ratepermonth 	= 0;
								$salarybases 	= 'Hourly : '.number_format($rateamount, 2);
								$totalBasicpay 	= round($dtr_dutyamount,2);

							}

							if($dtr_dutyhours != 0){

								echo '
									<tr class="border-top border-dashed">
				                        <td>
				                            BASIC PAY
				                        </td> 
				                        <td class="text-end" style="width:15%">
				                            '.$salarypertday.'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            '.$times.'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            '.$workdays.'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            '.number_format($totalBasicpay,2).'
				                        </td>
				                    </tr>
								';

								$totalgrosspay = $totalgrosspay + round($totalBasicpay,2);
								
							}else{

								echo '
									<tr class="border-top border-dashed">
				                        <td>
				                            BASIC PAY
				                        </td> 
				                        <td class="text-end" style="width:15%">
				                            '.$salarypertday.'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            '.$times.'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            '.$workdays.'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            '.number_format($totalBasicpay,2).'
				                        </td>
				                    </tr>
								';

								$totalgrosspay = $totalgrosspay + round($totalBasicpay,2);

							}

							if($dtr_cola != 0){

								$totalcola 	= round($ratecola,2) * $dtr_cola;
								if($ratetype === "Package Rate"){
									$totalgrosspay = $totalgrosspay + 0;
								}else{
									$totalgrosspay = $totalgrosspay + round($totalcola,2);
								}

								echo '
									<tr class="">
				                        <td>
				                            COLA
				                        </td> 
				                        <td class="text-end">
				                            '.number_format($ratecola,2).'
				                        </td>
				                        <td class="text-end">
				                            x
				                        </td>
				                        <td class="text-end">
				                        	<span class="badge rounded-pill bg-success">'.$dtr_cola.'</span>
				                        </td>
				                        <td class="text-end">
				                            + '.number_format($totalcola,2).'
				                        </td>
				                    </tr>
								';
								
							}

							if($dtr_word != 0){

								$totalword 	= round($rateperday,2) * $dtr_word;
								if($ratetype === "Package Rate"){
									$totalgrosspay = $totalgrosspay + round($totalword,2);
								}else{
									$totalgrosspay = $totalgrosspay + 0;
								}
								
								echo '
									<tr class="">
				                        <td>
				                            WORD
				                        </td> 
				                        <td class="text-end">
				                            '.number_format($rateperday,2).'
				                        </td>
				                        <td class="text-end">
				                            x
				                        </td>
				                        <td class="text-end">
				                        	<span class="badge rounded-pill bg-success">'.$dtr_word.'</span>
				                        </td>
				                        <td class="text-end">
				                            + '.number_format($totalword,2).'
				                        </td>
				                    </tr>
								';
								
							}

							if($dtr_holiday != 0){

								
								$q_tholiday = "SELECT * FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and thold_periodDate 
											BETWEEN '$idPeriodStart' and '$idPeriodEnd' order by thold_periodDate asc";
								$r_tholiday = mysqli_query($conhris,$q_tholiday) or die(mysql_error());
								$d_tholiday = mysqli_num_rows($r_tholiday);
								if($d_tholiday > 0 ){
									while($d_tholiday = mysqli_fetch_assoc($r_tholiday)) {

										$thold_particular 	= $d_tholiday['thold_particular'];
										$thold_percent 		= $d_tholiday['thold_percent'];
										$thold_salary 		= $d_tholiday['thold_salary'];
										$thold_type 		= $d_tholiday['thold_type'];

										if($thold_percent == 0){
											$hpercentage = "0%";
										}else if($thold_percent == 0.3){
											$hpercentage = "+ 30%";
										}else if($thold_percent == 1){
											$hpercentage = "+ 100%";
										}

										if($ratetype === "Package Rate"){
											$tholidaypaid 	= round(0, 2);
											$totalgrosspay 	= $totalgrosspay + 0;
										}else{
											$tholidaypaid 	= $thold_percent * $thold_salary;
											$totalgrosspay 	= $totalgrosspay + round($tholidaypaid,2);
										}

										echo '
											<tr class="border-top border-dashed">
						                        <td>
						                            '.strtoupper($thold_particular).' *'.strtoupper($thold_type).'
						                        </td> 
						                        <td class="text-end" style="width:15%">
						                            '.number_format($thold_salary,2).'
						                        </td>
						                        <td class="text-end" style="width:15%">
						                            x
						                        </td>
						                        <td class="text-end" style="width:15%">
						                            '.$hpercentage.'
						                        </td>
						                        <td class="text-end" style="width:15%">
						                            +'.number_format($tholidaypaid,2).'
						                        </td>
						                    </tr>
										';

									}
								}
								
							}


							if($dtr_sunday != 0){

								$q_tsunday 	= "SELECT DISTINCT(tdtrs_salary) as dailyrate FROM timekeepingdtr_sunday WHERE tdtrs_EmpID='$EmpID' 
											and tdtrs_periodDate BETWEEN '$idPeriodStart' and '$idPeriodEnd' order by tdtrs_periodDate asc";
								$r_tsunday 	= mysqli_query($conhris,$q_tsunday) or die(mysql_error());
								$d_tsunday 	= mysqli_num_rows($r_tsunday);
								if($d_tsunday > 0 ){
									while($d_tsunday = mysqli_fetch_assoc($r_tsunday)) {

										$dailyrate 	= $d_tsunday['dailyrate'];
										$dailyhour 	= ($d_tsunday['dailyrate'] * 1.3) /8;
										$sdayamount = 0;
										$sdayhours 	= 0;
										$q_dtrtsunday 	= "SELECT * FROM timekeepingdtr_sunday WHERE tdtrs_EmpID='$EmpID' and tdtrs_salary='$dailyrate' and 
														(tdtrs_periodDate BETWEEN '$idPeriodStart' and '$idPeriodEnd')";
										$r_dtrtsunday 	= mysqli_query($conhris,$q_dtrtsunday) or die(mysql_error());
										$d_dtrtsunday 	= mysqli_num_rows($r_dtrtsunday);
										if($d_dtrtsunday > 0 ){
											while($d_dtrtsunday = mysqli_fetch_assoc($r_dtrtsunday)) {
												$sdayhours 	= $sdayhours + $d_dtrtsunday['tdtrs_hours'];
											}
										}
										$sdayamount 	= $dailyhour * $sdayhours;
										$totalgrosspay 	= $totalgrosspay + round($sdayamount,2);

										echo '
											<tr class="">
						                        <td>
						                            SUNDAY
						                        </td> 
						                        <td class="text-end" style="width:15%">
						                        	'.number_format($dailyhour,2).'
						                        </td>
						                        <td class="text-end" style="width:15%">
						                        	x
						                        </td>
						                        <td class="text-end" style="width:15%">
						                        	<span class="badge rounded-pill bg-success">'.$sdayhours.'</span>
						                        </td>
						                        <td class="text-end" style="width:15%">
						                           +'.number_format($sdayamount,2).'
						                        </td>
						                    </tr>
										';

									}
								}
								
							}

							if($dtr_prorate != 0){
								// $dtr_prorate
								$q_tprorate = "SELECT * FROM timekeepingdtr_prorate WHERE tdtrp_EmpID='$EmpID' and tdtrp_periodDate 
											BETWEEN '$idPeriodStart' and '$idPeriodEnd' order by tdtrp_periodDate asc";
								$r_tprorate = mysqli_query($conhris,$q_tprorate) or die(mysql_error());
								$d_tprorate = mysqli_num_rows($r_tprorate);
								if($d_tprorate > 0 ){
									while($d_tprorate = mysqli_fetch_assoc($r_tprorate)) {

										$tdtrp_periodDate 	= date('mdY', strtotime($d_tprorate['tdtrp_periodDate']));
										$tdtrp_salary 		= $d_tprorate['tdtrp_salary'];
										$prateperHour 		= $d_tprorate['tdtrp_salary'] / 8;
										$tdtrp_hours 		= $d_tprorate['tdtrp_hours'];
										$tdtrp_amount 		= round($prateperHour,3) * $tdtrp_hours;
										$totalgrosspay 		= $totalgrosspay + round($tdtrp_amount,2);
										// $tdtrp_amount 		= round($d_tprorate['tdtrp_amount'],2);

										echo '
											<tr class="border-top border-dashed">
						                        <td>
						                            PRORATE, '.strtoupper($tdtrp_periodDate).'
						                        </td> 
						                        <td class="text-end" style="width:15%">
						                            '.number_format($prateperHour,2).'
						                        </td>
						                        <td class="text-end" style="width:15%">
						                            x
						                        </td>
						                        <td class="text-end" style="width:15%">
						                            '.$tdtrp_hours.' hrs
						                        </td>
						                        <td class="text-end" style="width:20%">
						                            +'.number_format($tdtrp_amount,2).'
						                        </td>
						                    </tr>
										';

									}
								}
								
							}

							if($dtr_overtime != 0){

								$otratehourly 	= $ratehourly * 1.25;
								$totalovertime 	= round($otratehourly,2) * $dtr_overtime;
								if($ratetype === "Package Rate"){
									$totalgrosspay = $totalgrosspay + 0;
								}else{
									$totalgrosspay = $totalgrosspay + round($totalovertime,2);
								}

								echo '
									<tr class="">
				                        <td>
				                            OVERTIME
				                        </td> 
				                        <td class="text-end" style="width:15%">
				                            '.number_format($otratehourly,2).'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            x
				                        </td>
				                        <td class="text-end" style="width:15%">
				                        	<span class="badge rounded-pill bg-success">'.$dtr_overtime.'</span>
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            + '.number_format($totalovertime,2).'
				                        </td>
				                    </tr>
								';
								
							}


							if($dtr_undertime != 0){

								$totalundertime = $ratehourly * $dtr_undertime;
								echo '
									<tr class="">
				                        <td>
				                            UNDERTIME
				                        </td> 
				                        <td class="text-end" style="width:15%">
				                            '.$ratehourly.'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            x
				                        </td>
				                        <td class="text-end" style="width:15%">
				                        	<span class="badge rounded-pill bg-danger">'.$dtr_undertime.'</span>
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            ('.number_format($totalundertime,2).')
				                        </td>
				                    </tr>
								';
								$totalgrosspay = $totalgrosspay - round($totalundertime,2);
								
							}


							if($dtr_absent != 0){

								$absentstart 	= $idPeriodStart;
								$absentend 		= $idPeriodEnd;

								$totalabsent 		= $dtr_absent * $rateperday;
								$totalabsentshow 	= number_format($totalabsent,2);
								if($ratetype === "Package Rate"){
									$totalgrosspay 		= $totalgrosspay - round($totalabsent,2);
									$totalabsentshow 	= '('.number_format($totalabsent,2).')';
								}else{
									$totalabsentshow 	= '*'.number_format($totalabsent,2);
								}

								$absentdate = "";

								while ($absentstart <= $absentend) {

									$q_tactivities 	= "SELECT * FROM timekeepingactivities WHERE ta_mtkaID='3' and ta_empID='$EmpID' and 
													(ta_approvedRemark='approved' and hr_remark<>'cancelled') and 
													('".$absentstart."' BETWEEN ta_periodStart and ta_periodEnd) order by ta_periodStart desc";
									$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
									$d_tactivities 	= mysqli_num_rows($r_tactivities);
									if($d_tactivities > 0 ){
										while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
											$absentdate 	= $absentdate.''.strtoupper(date('d', strtotime($absentstart))).',';
										}
									}
								    
								    $absentstart 	= date('Y-m-d', strtotime($absentstart . ' +1 day'));
								}

								echo '
									<tr class="">
				                        <td>
				                            ABSENT * '.substr($absentdate, 0, -1).'
				                        </td> 
				                        <td class="text-end" style="width:15%">
				                            '.number_format($rateperday,2).'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            x
				                        </td>
				                        <td class="text-end" style="width:15%">
				                        	<span class="badge rounded-pill bg-danger">'.$dtr_absent.'</span>
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            '.$totalabsentshow.'
				                        </td>
				                    </tr>
								';
								
							}


							if($dtr_suspension != 0){

								$suspensionstart 	= $idPeriodStart;
								$suspensionend 		= $idPeriodEnd;

								$totalsuspense 		= $dtr_suspension * $rateperday;
								$totalsuspenseshow 	= number_format($totalsuspense,2);
								if($ratetype === "Package Rate"){
									$totalgrosspay 		= $totalgrosspay - round($totalsuspense,2);
									$totalsuspenseshow 	= number_format($totalsuspense,2);
								}

								$suspensiondate = "";

								while ($suspensionstart <= $suspensionend) {

									$q_tactivities 	= "SELECT * FROM timekeepingactivities WHERE ta_mtkaID='20' and ta_empID='$EmpID' and 
													(ta_approvedRemark='approved' and hr_remark<>'cancelled') and 
													('".$suspensionstart."' BETWEEN ta_periodStart and ta_periodEnd) order by ta_periodStart desc";
									$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
									$d_tactivities 	= mysqli_num_rows($r_tactivities);
									if($d_tactivities > 0 ){
										while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
											$suspensiondate = $suspensiondate.''.strtoupper(date('d', strtotime($suspensionstart))).',';
										}
									}
								    
								    $suspensionstart 	= date('Y-m-d', strtotime($suspensionstart . ' +1 day'));
								}


								echo '
									<tr class="">
				                        <td>
				                            SUSPENSION * '.substr($suspensiondate, 0, -1).'
				                        </td> 
				                        <td class="text-end" style="width:15%">
				                            '.number_format($rateperday,2).'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            x
				                        </td>
				                        <td class="text-end" style="width:15%">
				                        	<span class="badge rounded-pill bg-danger">'.$dtr_suspension.'</span>
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            ('.$totalsuspenseshow.')
				                        </td>
				                    </tr>
								';

							}

							if($dtr_tardiness != 0){

								$penaltyperminute 	= 15;
								$totallatenumber 	= 0;
								$totallatepenalty 	= 0;
								$prs_totallate 		= $dtr_tardiness;
								$tdtrt_periodYear 	= date('Y', strtotime($idPeriodEnd));
								$tdtrt_periodMonth 	= date('m', strtotime($idPeriodEnd));
								$overallTardiness 	= 0;
								
								$totaltardallowance = 0;
								$q_ttotalAllowance 	= "SELECT * FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and 
													tdtrt_periodYear='$tdtrt_periodYear' and tdtrt_periodMonth='$tdtrt_periodMonth'";
								$r_ttotalAllowance 	= mysqli_query($conhris,$q_ttotalAllowance) or die(mysql_error());
								$d_ttotalAllowance 	= mysqli_num_rows($r_ttotalAllowance);
								if($d_ttotalAllowance > 0 ){
									while($d_ttotalAllowance = mysqli_fetch_assoc($r_ttotalAllowance)) {
										$totaltardallowance = $d_ttotalAllowance['tdtrt_allowance'];
									}
								}

								$totaltardiness = 0;
								$q_ttardiness 	= "SELECT * FROM timekeepingtardiness WHERE late_EmpID='$EmpID' and 
												(late_periodDate BETWEEN '$idPeriodStart' and '$idPeriodEnd')";
								$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
								$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
								if($d_ttardiness > 0 ){
									while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
										$totaltardiness = $totaltardiness + $d_ttardiness['late_minutes'];
									}
								}

								$prevtotaltardiness = 0;
								$tardinessInfo 		= "";
								if($resperiondDay == 15){
									$tardinessInfo 	= 'Allowance : '.$totaltardallowance.', ';
									$getperiodStart = date('Y-m-d', strtotime($tdtrt_periodYear.'-'.$tdtrt_periodMonth.'-16'));
									$getperiodEnd 	= date('Y-m-t', strtotime($getperiodStart));
								}else{

									$getperiodStart = date('Y-m-d', strtotime($tdtrt_periodYear.'-'.$tdtrt_periodMonth.'-01'));
									$getperiodEnd 	= date('Y-m-d', strtotime($tdtrt_periodYear.'-'.$tdtrt_periodMonth.'-15'));
									$q_pttardiness 	= "SELECT * FROM timekeepingtardiness WHERE late_EmpID='$EmpID' and 
													(late_periodDate BETWEEN '$getperiodStart' and '$getperiodEnd')";
									$r_pttardiness 	= mysqli_query($conhris,$q_pttardiness) or die(mysql_error());
									$d_pttardiness 	= mysqli_num_rows($r_pttardiness);
									if($d_pttardiness > 0 ){
										while($d_pttardiness = mysqli_fetch_assoc($r_pttardiness)) {
											$prevtotaltardiness = $prevtotaltardiness + $d_pttardiness['late_minutes'];
										}
									}
									$rAllowances 	= $totaltardallowance - $prevtotaltardiness;

									if($rAllowances <= 0){
										$tardinessInfo 	= 'R-Allowance : <span class="badge rounded-pill bg-warning">0</span> * ';
									}else{
										$tardinessInfo 	= 'R-Allowance : <span class="badge rounded-pill bg-success">'.$rAllowances.'</span> * ';
									}
									
								}

								// addon codes -- may 15, 2025 11:22am
								if($resperiondDay == 15){

									$overallTardiness 	= $totaltardiness + $prevtotaltardiness;
									$totaltardallowance = $totaltardallowance - $overallTardiness;
									$lateremaining 		= $totaltardallowance;

								}else{
									
									if($totaltardallowance < $prevtotaltardiness){
										$totaltardallowance = $totaltardiness * -1;
										$lateremaining 		= 0;
									}else{
										$overallTardiness 	= $totaltardiness + $prevtotaltardiness;
										$totaltardallowance = $totaltardallowance - $overallTardiness;
										$lateremaining 		= $totaltardallowance;
									}

								}

								if($totaltardallowance < 0){
									$totallatenumber 	= $totaltardallowance * -1;
									$tablecolor 		= "danger";
									$lateexcess 		= 'excess* <span class="badge rounded-pill bg-danger">'.$totallatenumber.'</span>';
								}else{
									$totallatenumber 	= 0;
									$tablecolor 		= "success";
									$lateexcess 		= 'waive* <span class="badge rounded-pill bg-success">'.$dtr_tardiness.'</span>';
								}

								$totallatepenalty = $penaltyperminute * $totallatenumber;
								if($totallatepenalty == 0){
									$latepenaltyshow = number_format($totallatepenalty, 2);
								}else{
									$latepenaltyshow = '('.number_format($totallatepenalty,2).')';
								}

								echo '
									<tr class="">
				                        <td>
				                            TARDINESS
				                        </td> 
				                        <td class="text-end">
				                        	'.number_format($penaltyperminute,2).'
				                        </td>
				                        <td class="text-end">
				                        	x
				                        </td>
				                        <td class="text-end">
				                            '.$lateexcess.'
				                        </td>
				                        <td class="text-end">
				                           '.$latepenaltyshow.'
				                        </td>
				                    </tr>
								';

								// $pnltyperminute = 15;

								// if($prs_deductlate < 0){
								// 	$excesslate = $prs_deductlate;
								// 	$tablecolor = "danger";
								// 	$lateexcess = 'excess* <span class="badge rounded-pill bg-danger">'.$prs_deductlate.'</span>';
								// }else{
								// 	$excesslate = 0;
								// 	$tablecolor = "success";
								// 	$lateexcess = 'waive* <span class="badge rounded-pill bg-success">'.$prs_totallate.'</span>';
								// }

								// $tlatepenalty = $pnltyperminute * $excesslate;
								// if($excesslate == 0){
								// 	$latepenaltyshow = number_format($tlatepenalty, 2);
								// }else{
								// 	$latepenaltyshow = '('.number_format($tlatepenalty,2).')';
								// }
								// echo '
								// 	<tr class="">
				                //         <td>
				                //             TARDINESS
				                //         </td> 
				                //         <td class="text-end" style="width:15%">
				                //         	'.number_format($pnltyperminute,2).'
				                //         </td>
				                //         <td class="text-end" style="width:15%">
				                //         	x
				                //         </td>
				                //         <td class="text-end" style="width:15%">
				                //             '.$lateexcess.'
				                //         </td>
				                //         <td class="text-end" style="width:15%">
				                //            '.$latepenaltyshow.'
				                //         </td>
				                //     </tr>
								// ';

							}


							if($dtr_blankdays != 0){

								$totalblankDays = $dtr_blankdays * $rateperday;

								if($ratetype === "Package Rate"){
									if($dtr_dutyhours == 0){
										$totalgrosspay 	= $totalgrosspay - round($dtr_amortization,2);
										$totalblankDays = $totalgrosspay;
									}else{
										$totalgrosspay 	= $totalgrosspay - round($totalblankDays,2);
									}
								}

								echo '
									<tr class="table-primary">
				                        <td>
				                            BLANK DAYS
				                        </td> 
				                        <td class="text-end" style="width:15%">
				                            '.number_format($rateperday,2).'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            x
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            '.$dtr_blankdays.'
				                        </td>
				                        <td class="text-end" style="width:15%">
				                            '.number_format($totalblankDays,2).'
				                        </td>
				                    </tr>
								';

							}

							if($totalgrosspay < 0){
								$totalgrosspayshow 	= "0.00";
								$tablecolor 		= "dark";
							}else{
								$totalgrosspay 		= $totalgrosspay - round($totallatepenalty,2);
								$totalgrosspayshow 	= round($totalgrosspay,2);
								$tablecolor 		= "success";
							}

							echo '
								<tr class="table-'.$tablecolor.'">
									<td>GROSS PAY</td> 
			                        <td colspan="4" class="text-end">'.number_format($totalgrosspayshow,2).'</td>
			                    </tr>
							';

							$totaladdback 	= 0;
							$payrollcover 	= $idPeriodStart.' '.$idPeriodEnd;
							$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_periodCover='$payrollcover'";
							$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
							$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
							if($d_tperiodcover > 0 ){
								while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
									$tkc_id = $d_tperiodcover['tkc_id'];
						    	}
							}else{
								$tkc_id = 0;
							}

							$q_pyadback = "SELECT * FROM payroll_addback WHERE padd_curpycoverID='$tkc_id' and padd_EmpID='$EmpID' and padd_status='active' 
										order by padd_createdAt asc"; 
						    $r_pyadback = mysqli_query($conhris,$q_pyadback) or die(mysql_error());
						    $d_pyadback = mysqli_num_rows($r_pyadback);
						    if($d_pyadback > 0 ){
						        while($d_pyadback = mysqli_fetch_assoc($r_pyadback)) {

						            $padd_id 			= $d_pyadback['padd_id'];
						            $padd_amount 		= $d_pyadback['padd_amount'];
						            $padd_category 		= $d_pyadback['padd_category'];
						            $padd_particular 	= trim(htmlspecialchars_decode($d_pyadback['padd_particular'], ENT_QUOTES));
						            $totaladdback 		= $totaladdback + round($padd_amount,2);
						            echo '
										<tr class="border-top border-dashed">
								            <td colspan="4">AddBack, '.strtoupper($padd_category.', '.$padd_particular).'</td>
								            <td class="text-end" style="width:15%">+ '.number_format($padd_amount,2).'</td>
										</tr>
									';

						        }
						    }

							$totalcontributions = 0;
							$q_pycontributions 	= "SELECT * FROM payroll_contributions WHERE pyc_EmpID='$EmpID' and pyc_periodStart='$idPeriodStart' 
												and pyc_periodEnd='$idPeriodEnd'";
							$r_pycontributions 	= mysqli_query($conhris,$q_pycontributions) or die(mysql_error());
							$d_pycontributions 	= mysqli_num_rows($r_pycontributions);
							if($d_pycontributions > 0 ){
								while($d_pycontributions = mysqli_fetch_assoc($r_pycontributions)) {

									$pyc_mgovID 	= $d_pycontributions['pyc_mgovID'];
									$pyc_amount 	= $d_pycontributions['pyc_amount'];
									$pyc_todeduct 	= $d_pycontributions['pyc_todeduct'];
									$pyc_category 	= $d_pycontributions['pyc_category'];

									$q_mgovernment 	= "SELECT * FROM masterfile_government WHERE mgov_id='$pyc_mgovID'";
									$r_mgovernment 	= mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
									$d_mgovernment 	= mysqli_num_rows($r_mgovernment);
									if($d_mgovernment > 0 ){
										while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
											$mgov_particular 	= $d_mgovernment['mgov_particular'];
											$mgov_day 			= 'every '.$d_mgovernment['mgov_day'].'th';
										}
									}else{
										$mgov_particular 	= "Unknown";
										$mgov_day 			= "err";
									}

									$q_egovnumber 	= "SELECT * FROM employmentgovernment_number WHERE egovn_mgovID='$pyc_mgovID' and egovn_EmpID='$EmpID'";
									$r_egovnumber 	= mysqli_query($conhris,$q_egovnumber) or die(mysql_error());
									$d_egovnumber 	= mysqli_num_rows($r_egovnumber);
									if($d_egovnumber > 0 ){
										while($d_egovnumber = mysqli_fetch_assoc($r_egovnumber)) {
											$egovn_particular 	= ' #'.$d_egovnumber['egovn_particular'];
										}
									}else{
										$egovn_particular 	= "";
									}

									echo '
										<tr class="border-top border-dashed">
								            <td class="">'.strtoupper($mgov_particular).' '.$egovn_particular.'</td>
								            <td class="text-end" style="width:15%">'.number_format($pyc_amount,2).'</td>
								            ';

								            if($pyc_category === "pass"){

								            	echo '
								            		<td class="text-end" style="width:15%">'.strtoupper($pyc_category).'</td>
								            		<td class="text-end" style="width:15%"></td>
								            		<td class="text-end" style="width:15%">*'.number_format($pyc_todeduct,2).'</td>
								            	';

								            }else if($pyc_category === "admin"){

								            	echo '
								            		<td class="text-end" style="width:15%">'.$mgov_day.'</td>
								            		<td class="text-end" style="width:15%"></td>
								            		<td class="text-end text-dark" style="width:15%">'.number_format($pyc_todeduct,2).' A</td>
								            	';

								            }else if($pyc_category === "deduct"){

								            	$totalcontributions = $totalcontributions + $pyc_todeduct;
								            	echo '
								            		<td class="text-end" style="width:15%">'.$mgov_day.'</td>
								            		<td class="text-end" style="width:15%"></td>
								            		<td class="text-end text-danger" style="width:15%">('.number_format($pyc_todeduct,2).')</td>
								            	';

								            }

								            echo '
								        </tr>
									';

								}
							}

							$totaldeductions 	= 0;
							$q_pydeductioninout = "SELECT * FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_periodStart='$idPeriodStart' 
												and pout_periodEnd='$idPeriodEnd'";
							$r_pydeductioninout = mysqli_query($conhris,$q_pydeductioninout) or die(mysql_error());
							$d_pydeductioninout = mysqli_num_rows($r_pydeductioninout);
							if($d_pydeductioninout > 0 ){
								while($d_pydeductioninout = mysqli_fetch_assoc($r_pydeductioninout)) {
									
									$pout_dfoID 	= $d_pydeductioninout['pout_dfoID'];
									$pout_deducted 	= $d_pydeductioninout['pout_deducted'];
									$pout_balance 	= $d_pydeductioninout['pout_balance'];
									$pout_category 	= $d_pydeductioninout['pout_category'];

									$q_ddforinout = "SELECT * FROM deduction_forinout WHERE dfo_id='$pout_dfoID'";
									$r_ddforinout = mysqli_query($conhris,$q_ddforinout) or die(mysql_error());
									$d_ddforinout = mysqli_num_rows($r_ddforinout);
									if($d_ddforinout > 0 ){
										while($d_ddforinout = mysqli_fetch_assoc($r_ddforinout)) {
											$dfo_particular = trim(strtoupper($d_ddforinout['dfo_particular']));
											$dfo_mdfoID 	= $d_ddforinout['dfo_mdfoID'];
											
											// $startedYear 	= date('mdY', strtotime($d_ddforinout['dfo_startedDate']));
											$startedYear 	= date('mdY', strtotime($d_ddforinout['dfo_periodDate']));

											$q_mdeductionio = "SELECT * FROM masterfile_deductionout WHERE mdfo_id='$dfo_mdfoID'";
											$r_mdeductionio = mysqli_query($conhris,$q_mdeductionio) or die(mysql_error());
											$d_mdeductionio = mysqli_num_rows($r_mdeductionio);
											if($d_mdeductionio > 0 ){
												while($d_mdeductionio = mysqli_fetch_assoc($r_mdeductionio)) {
													$mdfo_abbreviation 	= $d_mdeductionio['mdfo_abbreviation'];
													if($mdfo_abbreviation != ""){
														$mdfo_particular = strtoupper($mdfo_abbreviation);
													}else{
														$mdfo_particular = strtoupper(htmlspecialchars_decode($d_mdeductionio['mdfo_particular'], ENT_QUOTES)).',';
													}
												}
											}else{
												$mdfo_particular = "Unknown";
											}

											$deductiondetails = $mdfo_particular.' '.$dfo_particular.', '.$startedYear;
										}
									}else{

										$deductiondetails = "Unknown";
									}

									echo '
										<tr class="border-top border-dashed">
								            <td class="">'.$deductiondetails.'</td>';

								            if($pout_category === "pass"){
								            	echo '
								            		<td class="text-end" style="width:15%">P.BAL: '.number_format($pout_balance,2).'</td>
								            		<td class="text-end" style="width:15%">'.strtoupper($pout_category).'</td>
								            		<td class="text-end" style="width:15%">R.BAL: '.number_format($pout_balance,2).'</td>
								            		<td class="text-end" style="width:15%">'.number_format($pout_deducted,2).' P</td>
								            	';
								            }else if($pout_category === "admin"){

								            	$getbeforebalance 	= $pout_balance + $pout_deducted;
								            	echo '
								            		<td class="text-end" style="width:15%">P.BAL: '.number_format($getbeforebalance,2).'</td>
								            		<td class="text-end" style="width:15%">'.number_format($pout_deducted,2).'</td>
								            		<td class="text-end" style="width:15%">R.BAL: '.number_format($pout_balance,2).'</td>
								            		<td class="text-end text-dark" style="width:15%">'.number_format($pout_deducted,2).' A</td>
								            	';

								            }else if($pout_category === "deduct"){

								            	$getbeforebalance 	= $pout_balance + $pout_deducted;
								            	$totaldeductions 	= $totaldeductions + $pout_deducted;
								            	echo '
								            		<td class="text-end" style="width:15%">P.BAL: '.number_format($getbeforebalance,2).'</td>
								            		<td class="text-end" style="width:15%">'.number_format($pout_deducted,2).'</td>
								            		<td class="text-end" style="width:15%">R.BAL: '.number_format($pout_balance,2).'</td>
								            		<td class="text-end text-danger" style="width:15%">('.number_format($pout_deducted,2).')</td>
								            	';

								            }

								echo '</tr>';

								}
							}

							$totalgrosspayshow 			= $totalgrosspayshow + $totaladdback;
							$totaldeductionaftergross 	= round($totalcontributions,2) + round($totaldeductions,2);
							$prs_netpay 				= $totalgrosspayshow - $totaldeductionaftergross;

							echo '
								<tr class="table-success">
									<td colspan="4">NET PAY</td>
			                        <td class="text-end" style="width:15%">'.number_format($prs_netpay,2).'</td>
			                    </tr>
							';

						}
					}

							echo '

                            </tbody>
                        </table>
                    </div>

				';

				// echo '

				// 	<div class="mt-4 pt-2">
                //         <div class="row g-3">
                //             <div class="col-6">
                //                 <p class="text-muted text-uppercase mb-4">Prepared By</p>
                //                 <h6 class="fs-md" id="payrollincharge">'.strtoupper($pyemployeeName).'</h6>
                //                 <p class="text-muted mb-0">Payroll In-charge</p>
                //             </div>

                //             <div class="col-6">
                //                 <p class="text-muted text-uppercase mb-4">Signature</p>
                //                 <h6 class="fs-md">'.strtoupper($employeeName).'</h6>
                //                 <p class="text-muted mb-0">Employee</p>
                //             </div>

                //         </div>
                //     </div>

				// ';

				// echo "<hr>";

			}

		}else{

			echo '
				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                	<div class="text-center p-5">
			                            <div class="ri-search-eye-line text-primary display-5" role="status">
			                                <span class="visually-hidden disable-5">Loading...</span>
			                            </div>
			                            <div class="mt-2">
			                                <h5 class="mt-2" id="searchresultName">" Oops...! Something went Wrong ! "</h5>
                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">'.$branch_name.' Payslip</b>.</p>
			                            </div>
			                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
	    	';

		}

	}

	include("conn_close.php");
	
 ?>