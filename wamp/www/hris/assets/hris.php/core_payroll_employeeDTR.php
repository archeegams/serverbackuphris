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
	$pcperiodEnd 	= $_SESSION['timekeepingpdend'];

	if($master_key === 'showlistofmasterfiledtrsummary'){

		$EmpID 			= $_POST["EmpID"];
		$AppID 			= $_POST["AppID"];

		$idPeriodStart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$idPeriodEnd 	= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$periodDay		= date('d', strtotime($_POST["resperiondend"]));

		if($periodDay == 15){
			$payrollDate = date("Y-m-t", strtotime($idPeriodEnd));
		}else{
			$payrollDate = date("Y-m-d", strtotime("+15 days", strtotime($idPeriodEnd)));
		}

		$periodMonth 	= date('m', strtotime($_POST["resperiondstart"]));

		$ratetype 		= $_POST["ratetype"];
		$ratebasic 		= $_POST["ratebasic"];
		$ratecola 		= $_POST["ratecola"];

		$forthirteenth 	= 0;
		$totalblankDays = 0;
		$trapblankDays 	= 0;
		
		$totalcola 		= 0;
		$totalword 		= 0;

		$totalgrosspay 	= 0;

		$ratehourly 	= 0;
		$rateperday 	= 0;
		$ratepermonth 	= 0;

		$totalabsent 	= 0;
		$totalsuspense 	= 0;

		$salarybases 	= "";

		$lateremaining 	= 0;
		$prs_totallate 	= 0;

		$totallatenumber 	= 0;

		$prs_totalbasic = 0;

		$q_tholidayscnt = "SELECT COUNT(*) FROM timekeepingholidays WHERE tthol_periodDate BETWEEN '$idPeriodStart' and '$idPeriodEnd'";
		$r_tholidayscnt = mysqli_query($conhris,$q_tholidayscnt) or die(mysql_error());
		$d_tholidayscnt = mysqli_fetch_row($r_tholidayscnt);

		$q_tundertime 	= "SELECT * FROM timekeepingdtr WHERE dtr_EmpID='$EmpID' and dtr_periodStart='$idPeriodStart' and dtr_periodEnd='$idPeriodEnd'";
		$r_tundertime 	= mysqli_query($conhris,$q_tundertime) or die(mysql_error());
		$d_tundertime 	= mysqli_num_rows($r_tundertime);
		if($d_tundertime > 0 ){
			while($d_tundertime = mysqli_fetch_assoc($r_tundertime)) {
				
				$dtr_summary 		= htmlspecialchars_decode($d_tundertime['dtr_summary'], ENT_QUOTES);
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
	                        <td class="text-end" style="width:20%">
	                            '.number_format($totalBasicpay,2).'
	                        </td>
	                    </tr>
					';

					$totalgrosspay 	= $totalgrosspay + round($totalBasicpay,2);
					$prs_totalbasic = round($totalBasicpay, 2);
					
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
	                        <td class="text-end" style="width:20%">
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
			                        <td class="text-end" style="width:20%">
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
							$sdayamount 	= $dailyhour * round($sdayhours);
							$totalgrosspay 	= $totalgrosspay + round($sdayamount,2);

							echo '
								<tr class="">
			                        <td>
			                            SUNDAY
			                        </td> 
			                        <td class="text-end">
			                        	'.number_format($dailyhour,2).'
			                        </td>
			                        <td class="text-end">
			                        	x
			                        </td>
			                        <td class="text-end">
			                        	<span class="badge rounded-pill bg-success">'.$sdayhours.'</span>
			                        </td>
			                        <td class="text-end">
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
					$totalgrosspay = $totalgrosspay + round($totalovertime,2);
					// if($ratetype === "Package Rate"){
					// 	$totalgrosspay = $totalgrosspay + round($totalovertime,2);
					// }else{
					// 	$totalgrosspay = $totalgrosspay + round($totalovertime,2);
					// }

					echo '
						<tr class="">
	                        <td>
	                            OVERTIME
	                        </td> 
	                        <td class="text-end">
	                            '.number_format($otratehourly,2).'
	                        </td>
	                        <td class="text-end">
	                            x
	                        </td>
	                        <td class="text-end">
	                        	<span class="badge rounded-pill bg-success">'.$dtr_overtime.'</span>
	                        </td>
	                        <td class="text-end">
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
	                        <td class="text-end">
	                            '.$ratehourly.'
	                        </td>
	                        <td class="text-end">
	                            x
	                        </td>
	                        <td class="text-end">
	                        	<span class="badge rounded-pill bg-danger">'.$dtr_undertime.'</span>
	                        </td>
	                        <td class="text-end">
	                            ('.number_format($totalundertime,2).')
	                        </td>
	                    </tr>
					';
					$totalgrosspay = $totalgrosspay - number_format($totalundertime,2);
					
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
					if($dtr_absent <= 1){

						while ($absentstart <= $absentend) {

							$q_tactivities 	= "SELECT * FROM timekeepingactivities WHERE ta_mtkaID='3' and ta_empID='$EmpID' and 
											(ta_approvedRemark='approved' and hr_remark<>'cancelled') and 
											('".$absentstart."' BETWEEN ta_periodStart and ta_periodEnd) order by ta_periodStart desc";
							$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
							$d_tactivities 	= mysqli_num_rows($r_tactivities);
							if($d_tactivities > 0 ){
								while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
									$absentdate 	= $absentdate.''.strtoupper(date('M d, Y', strtotime($absentstart))).', ';
								}
							}
						    
						    $absentstart 	= date('Y-m-d', strtotime($absentstart . ' +1 day'));
						}

						echo '
							<tr class="">
		                        <td>
		                            ABSENT ('.$absentdate.')
		                        </td> 
		                        <td class="text-end">
		                            '.number_format($rateperday,2).'
		                        </td>
		                        <td class="text-end">
		                            x
		                        </td>
		                        <td class="text-end">
		                        	<span class="badge rounded-pill bg-danger">'.$dtr_absent.'</span>
		                        </td>
		                        <td class="text-end">
		                            '.$totalabsentshow.'
		                        </td>
		                    </tr>
						';


					}else{

						echo '
							<tr class="">
		                        <td>
		                            ABSENT
		                        </td> 
		                        <td class="text-end">
		                            '.number_format($rateperday,2).'
		                        </td>
		                        <td class="text-end">
		                            x
		                        </td>
		                        <td class="text-end">
		                        	<span class="badge rounded-pill bg-danger">'.$dtr_absent.'</span>
		                        </td>
		                        <td class="text-end">
		                            '.$totalabsentshow.'
		                        </td>
		                    </tr>
						';

						while ($absentstart <= $absentend) {

							$q_tactivities 	= "SELECT * FROM timekeepingactivities WHERE ta_mtkaID='3' and ta_empID='$EmpID' and 
											(ta_approvedRemark='approved' and hr_remark<>'cancelled') and 
											('".$absentstart."' BETWEEN ta_periodStart and ta_periodEnd) order by ta_periodStart desc";
							$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
							$d_tactivities 	= mysqli_num_rows($r_tactivities);
							if($d_tactivities > 0 ){
								while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
									$ta_periodDays 	= $d_tactivities['ta_periodDays'];
									$absentdate 	= $absentdate.' '.strtoupper(date('M d, Y', strtotime($absentstart))).'<span class="badge rounded-pill bg-danger">'.$ta_periodDays.'</span>,';
								}
							}
						    
						    $absentstart 	= date('Y-m-d', strtotime($absentstart . ' +1 day'));
						}

						echo '
							<tr class="table-primary">
		                        <td colspan="5" class="text-end">
		                            ABSENCES :'.substr($absentdate, 0, -1).'
		                        </td>
		                    </tr>
						';


					}

					
				}


				if($dtr_suspension != 0){

					$suspensionstart 	= $idPeriodStart;
					$suspensionend 		= $idPeriodEnd;

					$totalsuspense 		= $dtr_suspension * $rateperday;

					if($ratetype === "Package Rate"){
						$totalgrosspay 		= $totalgrosspay - round($totalsuspense,2);
						$totalsuspenseshow 	= number_format($totalsuspense,2);
					}else{
						$totalsuspenseshow 	= '*'.number_format($totalsuspense,2);
					}

					$suspensiondate = "";
					if($dtr_suspension <= 1){

						while ($suspensionstart <= $suspensionend) {

							$q_tactivities 	= "SELECT * FROM timekeepingactivities WHERE ta_mtkaID='20' and ta_empID='$EmpID' and 
											(ta_approvedRemark='approved' and hr_remark<>'cancelled') and 
											('".$suspensionstart."' BETWEEN ta_periodStart and ta_periodEnd) order by ta_periodStart desc";
							$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
							$d_tactivities 	= mysqli_num_rows($r_tactivities);
							if($d_tactivities > 0 ){
								while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
									$suspensiondate = $suspensiondate.''.strtoupper(date('M d, Y', strtotime($suspensionstart)));
								}
							}
						    
						    $suspensionstart 	= date('Y-m-d', strtotime($suspensionstart . ' +1 day'));
						}

						echo '
							<tr class="">
		                        <td>
		                            SUSPENSION ('.$suspensiondate.')
		                        </td> 
		                        <td class="text-end">
		                            '.number_format($rateperday,2).'
		                        </td>
		                        <td class="text-end">
		                            x
		                        </td>
		                        <td class="text-end">
		                        	<span class="badge rounded-pill bg-danger">'.$dtr_suspension.'</span>
		                        </td>
		                        <td class="text-end">
		                            ('.$totalsuspenseshow.')
		                        </td>
		                    </tr>
						';

					}else{

						echo '
							<tr class="">
		                        <td>
		                            SUSPENSION
		                        </td> 
		                        <td class="text-end">
		                            '.number_format($rateperday,2).'
		                        </td>
		                        <td class="text-end">
		                            x
		                        </td>
		                        <td class="text-end">
		                        	<span class="badge rounded-pill bg-danger">'.$dtr_suspension.'</span>
		                        </td>
		                        <td class="text-end">
		                            ('.$totalsuspenseshow.')
		                        </td>
		                    </tr>
						';

						while ($suspensionstart <= $suspensionend) {

							$q_tactivities 	= "SELECT * FROM timekeepingactivities WHERE ta_mtkaID='20' and ta_empID='$EmpID' and 
											(ta_approvedRemark='approved' and hr_remark<>'cancelled') and 
											('".$suspensionstart."' BETWEEN ta_periodStart and ta_periodEnd) order by ta_periodStart desc";
							$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
							$d_tactivities 	= mysqli_num_rows($r_tactivities);
							if($d_tactivities > 0 ){
								while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {
									$ta_periodDays 	= $d_tactivities['ta_periodDays'];
									$suspensiondate = $suspensiondate.' '.strtoupper(date('M d, Y', strtotime($suspensionstart))).'<span class="badge rounded-pill bg-danger">'.$ta_periodDays.'</span>,';
								}
							}
						    
						    $suspensionstart 	= date('Y-m-d', strtotime($suspensionstart . ' +1 day'));
						}

						echo '
							<tr class="table-primary">
		                        <td colspan="5" class="text-end">
		                            SUSPENSION :'.substr($suspensiondate, 0, -1).'
		                        </td>
		                    </tr>
						';


					}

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
					if($periodDay == 15){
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
					if($periodDay == 15){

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

					$totalgrosspay 	= $totalgrosspay - round($totallatepenalty,2);

					$late_notation 	= "";
					$q_sttardiness 	= "SELECT DISTINCT(late_periodDate) as lateperioddate FROM timekeepingtardiness WHERE late_EmpID='$EmpID' 
									and late_periodDate BETWEEN '$idPeriodStart' and '$idPeriodEnd' order by late_periodDate asc";
					$r_sttardiness 	= mysqli_query($conhris,$q_sttardiness) or die(mysql_error());
					$d_sttardiness 	= mysqli_num_rows($r_sttardiness);
					if($d_sttardiness > 0 ){
						while($d_sttardiness = mysqli_fetch_assoc($r_sttardiness)) {
							$totaltardiness 	= 0;
							$late_periodDate 	= date('M d', strtotime($d_sttardiness['lateperioddate']));
							$lateperiodDate 	= date('Y-m-d', strtotime($d_sttardiness['lateperioddate']));
						
							$q_tttardiness 	= "SELECT * FROM timekeepingtardiness WHERE late_EmpID='$EmpID' 
											and late_periodDate='$lateperiodDate' order by late_periodDate asc";
							$r_tttardiness 	= mysqli_query($conhris,$q_tttardiness) or die(mysql_error());
							$d_tttardiness 	= mysqli_num_rows($r_tttardiness);
							if($d_tttardiness > 0 ){
								while($d_tttardiness = mysqli_fetch_assoc($r_tttardiness)) {
									$totaltardiness = $totaltardiness + $d_tttardiness['late_minutes'];
								}
							}

							$late_notation 	= $late_notation.'*'.strtoupper($late_periodDate).' <span class="badge rounded-pill bg-danger">'.$totaltardiness.'</span> ';
						}
					}else{
						$late_notation 	= "err";
					}

					echo '
						<tr class="table-primary">
	                        <td colspan="5" class="text-end">'.$tardinessInfo.'Summary : '.substr($late_notation, 0, -1).'
	                        </td>
	                    </tr>
					';

					
				}else{

					$tdtrt_periodYear 	= date('Y', strtotime(date($_POST["resperiondstart"])));
					$tdtrt_periodMonth 	= date('m', strtotime(date($_POST["resperiondstart"])));

					$q_ttardiness 	= "SELECT * FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and tdtrt_periodYear='$tdtrt_periodYear' 
									and tdtrt_periodMonth='$tdtrt_periodMonth' and tdtrt_remarks='active'";
					$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
					$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
					if($d_ttardiness > 0 ){
						while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
							$totaltardallowance = $d_ttardiness['tdtrt_remaining'];
							$lateremaining 		= $totaltardallowance;
						}
					}

				}


				if($dtr_blankdays != 0 && $ratetype === "Package Rate"){

					$totalblankDays = $dtr_blankdays * $rateperday;

					if($ratetype === "Package Rate"){
						if($dtr_dutyhours == 0){
							$totalgrosspay 	= $totalgrosspay - round($dtr_amortization,2);
							$totalblankDays = $totalgrosspay;
							$trapblankDays 	= round($dtr_amortization,2);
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
	                        	<span class="badge rounded-pill bg-danger">'.$dtr_blankdays.'</span>
	                        </td>
	                        <td class="text-end" style="width:20%">
	                            ('.number_format($totalblankDays,2).')
	                        </td>
	                    </tr>
					';

				}

				if($ratetype === "Package Rate"){
					$standardBasic = round($totalBasicpay, 2);
					$standardDeduc = round($trapblankDays,2) + round($totalsuspense,2) + round($totalabsent,2);
					$forthirteenth = $standardBasic - $standardDeduc;
				}else{
					$forthirteenth = round($totalBasicpay, 2);
				}

				if($totalgrosspay < 0){
					$totalgrosspayshow 	= "0.00";
					$tablecolor 		= "dark";
				}else{
					$totalgrosspayshow 	= number_format($totalgrosspay,2);
					$tablecolor 		= "success";
				}

				echo '
					<tr class="table-'.$tablecolor.'">
						<td>GROSS PAY</td> 
                        <td colspan="4" class="text-end">'.$totalgrosspayshow.'</td>
                    </tr>
				';
				
				echo '*+*+*'.
				substr($dtr_summary, 0, -1).'*+*+*'.
				$salarybases.'*+*+*'.
				round($totalgrosspay, 2).'*+*+*'.
				number_format($ratepermonth, 2).'*+*+*'.
				round($ratepermonth, 2).'*+*+*'.
				$lateremaining.'*+*+*'.
				$dtr_tardiness.'*+*+*'.
				$totallatenumber.'*+*+*'.
				$prs_totalbasic.'*+*+*'.
				$forthirteenth;

			}
		}

	}

	if($master_key === 'showlistofpayrolladdback'){

		$EmpID 				= $_POST["EmpID"];
		$EmpName 			= strtoupper($_POST["EmpName"]);
		$insalarypermonth 	= round($_POST["insalarypermonth"]);
		$insalarygrosstotal = round($_POST["insalarygrosstotal"], 2);
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$pyc_periodPayroll 	= date('Y-m-d', strtotime($_POST["payrollDate"]));
		$totalcontribution 	= 0;
		$contricompanyID 	= 0;
		$workType 			= $_POST["workType"];
		$mmecID 			= $_POST["mmecID"];
		$totaladdback 		= 0;
		$tkc_periodCover 	= $resperiondstart.' '.$resperiondend;

		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_periodCover='$tkc_periodCover'";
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
			            <td class="">'.strtoupper($padd_category.', '.$padd_particular).'</td>
			            <td class="text-end" style="width:15%">'.number_format($padd_amount,2).'</td>
					</tr>
				';

	        }

	    }

		echo '
			<tr class="table-dark">
	            <td class="">TOTAL</td>
	            <td class="text-end" colspan="4">'.number_format($totaladdback,2).'</td>
	        </tr>
		';

		$getremainingsalary = $insalarygrosstotal + $totaladdback;

		echo '*#*#*'.
			$totaladdback.'*#*#*'.
			number_format($getremainingsalary,2).'*#*#*'.
			$getremainingsalary;

	}

	if($master_key === 'showlistofmasterfilegoverment'){

		$EmpID 				= $_POST["EmpID"];
		$EmpName 			= strtoupper($_POST["EmpName"]);
		$insalarypermonth 	= round($_POST["insalarypermonth"]);
		$insalarygrosstotal = round($_POST["insalarygrosstotal"], 2);
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$resperiondday 		= date('d', strtotime($_POST["resperiondend"]));
		$currentday 		= date('d');
		$periodYear 		= date('Y', strtotime($_POST["resperiondend"]));
		$periodMonth 		= date('m', strtotime($_POST["resperiondend"]));
		$pyc_periodPayroll 	= date('Y-m-d', strtotime($_POST["payrollDate"]));
		$totalcontribution 	= 0;
		$contricompanyID 	= 0;
		$workType 			= $_POST["workType"];
		$mmecID 			= $_POST["mmecID"];

		$q_bccompany 	= "SELECT * FROM benefits_contributioncompany WHERE bcc_EmpID='$EmpID'";
		$r_bccompany 	= mysqli_query($conhris,$q_bccompany) or die(mysql_error());
		$d_bccompany 	= mysqli_num_rows($r_bccompany);
		if($d_bccompany > 0 ){
			while($d_bccompany = mysqli_fetch_assoc($r_bccompany)) {
				$contricompanyID = $d_bccompany['bcc_compID'];
			}	
		}else{
			$contricompanyID = 1;
		}

		// $q_pygovtcontri = "DELETE FROM payroll_contributions WHERE pyc_EmpID='$EmpID' and pyc_periodStart='$resperiondstart' 
		// 				and pyc_periodEnd='$resperiondend'";
		// $r_pygovtcontri = mysqli_query($conhris,$q_pygovtcontri) or die(mysql_error());

		// if($workType == 7 || $workType == 5){

		if($workType == 7){

			$getremainingsalaryshow = "0.00";
			$tablecolor 			= "dark";
			$getremainingsalary 	= $insalarygrosstotal - $totalcontribution;

			echo '
				<tr class="table-'.$tablecolor.'">
		            <td class="">TOTAL</td>
		            <td class="text-end" colspan="4">'.$getremainingsalaryshow.'</td>
		        </tr>
			';

			echo '*#*#*'.
				$getremainingsalaryshow.'*#*#*'.
				number_format($getremainingsalary,2).'*#*#*'.
				$getremainingsalary;

		}else{

			$q_mgovernment = "SELECT * FROM masterfile_government WHERE mgov_day!=0";
			$r_mgovernment = mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
			$d_mgovernment = mysqli_num_rows($r_mgovernment);
			if($d_mgovernment > 0 ){
				while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
					
					$mgov_id 			= $d_mgovernment['mgov_id'];
					$mgov_day 			= $d_mgovernment['mgov_day'];
					$mgov_particular 	= strtoupper($d_mgovernment['mgov_particular']);
					$mgov_code 			= strtoupper($d_mgovernment['mgov_code']);
					$pyc_amount 		= 0;
					$pyc_todeduct 		= 0;
					$passcounter 		= 0;
					$deductcounter 		= 0;
					$admincounter 		= 0;

					if($currentday <= 15){
						if($mgov_day == 15){

							if($mgov_code === "PAG-IBIG"){

								if($insalarypermonth >= 15000){
									$pyc_amount = 220;
								}else{
									$pyc_amount = 200;
								}

							}else if($mgov_code === "PHILHEALTH"){
								
								$q_pmphilhealth = "SELECT * FROM masterfile_ledgerphilhealth WHERE '$insalarypermonth' BETWEEN 
												pmphl_amountStart and pmphl_amountTo";
								$r_pmphilhealth = mysqli_query($conhris,$q_pmphilhealth) or die(mysql_error());
								$d_pmphilhealth = mysqli_num_rows($r_pmphilhealth);
								if($d_pmphilhealth > 0 ){
									while($d_pmphilhealth = mysqli_fetch_assoc($r_pmphilhealth)) {
										$pmphl_salarycreditTotal 	= $d_pmphilhealth['pmphl_salarycreditTotal'];
										$pmphl_employeeTotal 		= $d_pmphilhealth['pmphl_employeeTotal'];
										$pmphl_employerTotal 		= $d_pmphilhealth['pmphl_employerTotal'];

										if($pmphl_salarycreditTotal >= 15000){
											$pyc_amount = $pmphl_employeeTotal;
											$q_bcdoctorate 	= "SELECT * FROM benefits_contributiondoctorate WHERE bcd_EmpID='$EmpID' and 
															bcd_mgovID='$mgov_id'";
											$r_bcdoctorate 	= mysqli_query($conhris,$q_bcdoctorate) or die(mysql_error());
											$d_bcdoctorate 	= mysqli_num_rows($r_bcdoctorate);
											if($d_bcdoctorate > 0 ){
												while($d_bcdoctorate = mysqli_fetch_assoc($r_bcdoctorate)) {
													$pyc_amount = $d_bcdoctorate['bcd_amount'];
												}
											}else{
												$pyc_amount = $pmphl_employeeTotal;
											}

										}else{
											$pyc_amount = $pmphl_employeeTotal;
										}
									}
								}else{
									$pyc_amount = 0;
								}
							}

							$pyc_id = 0;
							if($mmecID == 5){
								$pyc_category 	= "admin";
							}else{
								$pyc_category 	= "deduct";
							}

							$q_pycontribute = "SELECT * FROM payroll_contributions WHERE pyc_EmpID='$EmpID' and pyc_mgovID='$mgov_id' and 
		                    				pyc_periodStart='$resperiondstart' and pyc_periodEnd='$resperiondend'";
							$r_pycontribute = mysqli_query($conhris,$q_pycontribute) or die(mysql_error());
							$d_pycontribute = mysqli_num_rows($r_pycontribute);
							if($d_pycontribute > 0 ){
								while($d_pycontribute = mysqli_fetch_assoc($r_pycontribute)) {
									$pyc_id 		= $d_pycontribute['pyc_id'];
									$pyc_category 	= $d_pycontribute['pyc_category'];
								}
							}

							if($pyc_category === "deduct"){
								$bagdecolor 		= "danger";
								$deductcounter 		= $deductcounter + 1;
								$totalcontribution 	= $totalcontribution + $pyc_amount;
								$pyc_todeduct 		= $pyc_amount;
							}else if($pyc_category === "pass"){
								$bagdecolor 		= "primary";
								$passcounter 		= $passcounter + 1;
								$pyc_todeduct 		= 0;
							}else if($pyc_category === "admin"){
								$bagdecolor 		= "dark";
								$admincounter 		= $admincounter + 1;
								$pyc_todeduct 		= $pyc_amount;
							}

		                    if($pyc_id == 0){
								$pyc_serial 	= 'pyc'.substr(uniqid(), 5, 8);
								$q_inpycontrib 	= "INSERT INTO payroll_contributions VALUES(null,'$pyc_serial','$EmpName','$EmpID','$contricompanyID',
												'$pyc_periodPayroll','$periodMonth','$periodYear','$resperiondstart','$resperiondend','$mgov_id',
												'$insalarypermonth','$pyc_amount','$pyc_todeduct','$pyc_amount','$pyc_category','inactive','$createdBy',
												'$createdAt','$createdBy','$createdAt')";
								$r_inpycontrib 	= mysqli_query($conhris,$q_inpycontrib) or die(mysql_error());
								$pyc_id 		= mysqli_insert_id($conhris);
							}else{
								$q_uppycontrib  = "UPDATE payroll_contributions SET pyc_category='$pyc_category', pyc_compID='$contricompanyID', 
												pyc_monthly='$insalarypermonth', pyc_amount='$pyc_amount', pyc_employer='$pyc_amount', 
												pyc_todeduct='$pyc_todeduct', pyc_modifiedBy='$createdBy', pyc_modifiedAt='$createdAt' 
												WHERE pyc_id='$pyc_id'";
								$r_uppycontrib 	= mysqli_query($conhris,$q_uppycontrib) or die(mysql_error());
							}

							echo '
								<tr class="border-top border-dashed">
						            <td class="">'.$mgov_code.'</td>
						            <td class="text-end" style="width:15%">'.number_format($pyc_amount,2).'</td>
						            <td class="text-end" style="width:15%">'.$mgov_day.'th</td>
						            <td class="text-end" style="width:15%">
							            <div class="flex-shrink-0">
				                            <div class="hstack gap-1 float-end">';
								            	echo '
									            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Pass Contribution">
									            		<a href="javascript:void(0)" class="btn btn-primary btn-sm"
									            			id="pass*+*+*'.
									            			$pyc_id.'*+*+*'.
									            			$passcounter.'*+*+*'.
									            			$mgov_code.'">
									            			<i class="ri-reply-line align-bottom"></i>
									            		</a>
									            	</div>
									            ';
									            echo '
									           		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Personal Contribution">
									            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
									            			id="deduct*+*+*'.
									            			$pyc_id.'*+*+*'.
									            			$deductcounter.'*+*+*'.
									            			$mgov_code.'">
									            			<i class="ri-subtract-line align-bottom"></i>
									            		</a>
										           	</div>
										        ';

										        if($mmecID == 5){

										        	echo '
										        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Admin Contribution">
										            		<a href="javascript:void(0)" class="btn btn-dark btn-sm"
										            			id="admin*+*+*'.
										            			$pyc_id.'*+*+*'.
										            			$admincounter.'*+*+*'.
										            			$mgov_code.'">
										            			<i class="ri-at-line align-bottom"></i>
										            		</a>
											           	</div>

										        	';
										        }
										           	
								            echo '
								            </div>
							           </div>
						           	</td>
						            <td class="text-end" style="width:20%">';

						            	if($pyc_category === "deduct" || $pyc_category === "admin"){
						            		echo '<a href="javascript:void(0)" class="btn btn-'.$bagdecolor.' btn-sm">'.
						            				number_format($pyc_todeduct,2).'</a>';
						            	}else{
						            		echo '<a href="javascript:void(0)" class="text-dark">'.number_format($pyc_todeduct,2).'</a>';
						            	}
						            	
						            echo '
						            </td>
						        </tr>
							';
							
						}
					}else{

						if($mgov_day != 15){
							if($mgov_code === "SSS"){

			                    $pyc_todeduct 	= 0;
								$q_pmlsss   = "SELECT pmsss_employeeTotal, pmsss_employerTotal FROM masterfile_ledgersss WHERE 
											'$insalarypermonth' BETWEEN pmsss_amountStart and pmsss_amountTo"; 
			                    $r_pmlsss   = mysqli_query($conhris,$q_pmlsss) or die(mysql_error());
			                    $d_pmlsss   = mysqli_fetch_row($r_pmlsss);
			                    $pyc_amount 	= $d_pmlsss[0];
			                    $pyc_employer 	= $d_pmlsss[1];

			                    $pyc_id = 0;
								if($mmecID == 5){
									$pyc_category 	= "admin";
								}else{
									$pyc_category 	= "deduct";
								}

								$q_pycontribute = "SELECT * FROM payroll_contributions WHERE pyc_EmpID='$EmpID' and pyc_mgovID='$mgov_id' and 
			                    				pyc_periodStart='$resperiondstart' and pyc_periodEnd='$resperiondend'";
								$r_pycontribute = mysqli_query($conhris,$q_pycontribute) or die(mysql_error());
								$d_pycontribute = mysqli_num_rows($r_pycontribute);
								if($d_pycontribute > 0 ){
									while($d_pycontribute = mysqli_fetch_assoc($r_pycontribute)) {
										$pyc_id 		= $d_pycontribute['pyc_id'];
										$pyc_category 	= $d_pycontribute['pyc_category'];
									}
								}else{
									$pyc_id 		= 0;
									$pyc_category 	= "deduct";
								}

								if($pyc_category === "deduct"){
									$bagdecolor 		= "danger";
									$deductcounter 		= $deductcounter + 1;
									$totalcontribution 	= $totalcontribution + $pyc_amount;
									$pyc_todeduct 		= $pyc_amount;
								}else if($pyc_category === "pass"){
									$bagdecolor 		= "primary";
									$passcounter 		= $passcounter + 1;
									$pyc_todeduct 		= 0;
								}else if($pyc_category === "admin"){
									$bagdecolor 		= "dark";
									$admincounter 		= $admincounter + 1;
									$pyc_todeduct 		= $pyc_amount;	
								}

			                    if($pyc_id == 0){
									$pyc_serial 	= 'pyc'.substr(uniqid(), 5, 8);
									$q_inpycontrib 	= "INSERT INTO payroll_contributions VALUES(null,'$pyc_serial','$EmpName','$EmpID','$contricompanyID',
													'$pyc_periodPayroll','$periodMonth','$periodYear','$resperiondstart','$resperiondend','$mgov_id',
													'$insalarypermonth','$pyc_amount','$pyc_todeduct','$pyc_employer','$pyc_category','inactive',
													'$createdBy','$createdAt','$createdBy','$createdAt')";
									$r_inpycontrib 	= mysqli_query($conhris,$q_inpycontrib) or die(mysql_error());
									$pyc_id 		= mysqli_insert_id($conhris);
								}else{
									$q_uppycontrib  = "UPDATE payroll_contributions SET pyc_category='$pyc_category', pyc_compID='$contricompanyID', 
													pyc_monthly='$insalarypermonth', pyc_amount='$pyc_amount', pyc_employer='$pyc_employer', 
													pyc_todeduct='$pyc_todeduct', pyc_modifiedBy='$createdBy', pyc_modifiedAt='$createdAt' 
													WHERE pyc_id='$pyc_id'";
									$r_uppycontrib 	= mysqli_query($conhris,$q_uppycontrib) or die(mysql_error());
								}

								echo '
									<tr class="border-top border-dashed">
							            <td class="">'.$mgov_code.'</td>
							            <td class="text-end" style="width:15%">'.number_format($pyc_amount,2).'</td>
							            <td class="text-end" style="width:15%">'.$mgov_day.'th</td>
							            <td class="text-end" style="width:15%">
								            <div class="flex-shrink-0">
					                            <div class="hstack gap-1 float-end">
									            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Pass Contribution">
									            		<a href="javascript:void(0)" class="btn btn-primary btn-sm"
									            			id="pass*+*+*'.
									            			$pyc_id.'*+*+*'.
									            			$passcounter.'">
									            			<i class="ri-reply-line align-bottom"></i>
									            		</a>
									            	</div>
									            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Personal Contribution">
									            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
									            			id="deduct*+*+*'.
									            			$pyc_id.'*+*+*'.
									            			$deductcounter.'">
									            			<i class="ri-subtract-line align-bottom"></i>
									            		</a>
										           	</div>';

										           	if($mmecID == 5){

											        	echo '
											        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Admin Contribution">
											            		<a href="javascript:void(0)" class="btn btn-dark btn-sm"
											            			id="admin*+*+*'.
											            			$pyc_id.'*+*+*'.
											            			$admincounter.'">
											            			<i class="ri-at-line align-bottom"></i>
											            		</a>
												           	</div>

											        	';
											        }
												           	
									            echo '
									            </div>
								           </div>
							           	</td>
							            <td class="text-end" style="width:20%">';

							            	if($pyc_category === "deduct"){
							            		echo '<a href="javascript:void(0)" class="btn btn-'.$bagdecolor.' btn-sm">'.number_format($pyc_todeduct,2).'</a>';
							            	}else if($pyc_category === "admin"){
							            		echo '<a href="javascript:void(0)" class="btn btn-'.$bagdecolor.' btn-sm">'.number_format($pyc_todeduct,2).'</a>';
							            	}else{
							            		echo '<a href="javascript:void(0)" class="text-dark">'.number_format($pyc_todeduct,2).'</a>';
							            	}
							            	
							            echo '
							            </td>
							        </tr>
								';

								// $insalarygrosstotal = $insalarygrosstotal - $pyc_amount;
							}

						}

					}

				}
			}

			

			if($mmecID == 5){

				// $getremainingsalary = $getremainingsalary + $totalcontribution;

				$getremainingsalary = $insalarygrosstotal - $totalcontribution;

				if($totalcontribution == 0){
					$getremainingsalaryshow = "0.00";
					$tablecolor 			= "dark";
				}else{
					$getremainingsalaryshow = '('.number_format($totalcontribution,2).')';
					$tablecolor 			= "danger";
				}

				echo '
					<tr class="table-dark">
			            <td class="">TOTAL</td>
			            <td class="text-end" colspan="4">+'.number_format($totalcontribution,2).'</td>
			        </tr>
				';

			}else{

				$getremainingsalary = $insalarygrosstotal - $totalcontribution;

				if($totalcontribution == 0){
					$getremainingsalaryshow = "0.00";
					$tablecolor 			= "dark";
				}else{
					$getremainingsalaryshow = '('.number_format($totalcontribution,2).')';
					$tablecolor 			= "danger";
				}

				echo '
					<tr class="table-'.$tablecolor.'">
			            <td class="">TOTAL</td>
			            <td class="text-end" colspan="4">'.$getremainingsalaryshow.'</td>
			        </tr>
				';

			}

			echo '*#*#*'.
				$totalcontribution.'*#*#*'.
				number_format($getremainingsalary,2).'*#*#*'.
				$getremainingsalary;

		}
			

	}


	if($master_key === 'modalcontributionconfirmationEvent'){

		$EmpID 			= $_POST["EmpID"];
		$pyc_id 		= $_POST["pyc_id"];
		$pyc_category 	= $_POST["pyc_category"];
		$q_uppycontrib  = "UPDATE payroll_contributions SET pyc_category='$pyc_category', pyc_modifiedBy='$createdBy', pyc_modifiedAt='$createdAt' 
						WHERE pyc_id='$pyc_id'";
		$r_uppycontrib 	= mysqli_query($conhris,$q_uppycontrib) or die(mysql_error());
		echo "altered";

	}

	if($master_key === 'showlistofmasterfileloanassistance'){

		$EmpID 				= $_POST["EmpID"];
		$insalary 			= $_POST["insalaryremaining"];
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$periodYear 		= date('Y', strtotime($_POST["resperiondend"]));
		$periodMonth 		= date('m', strtotime($_POST["resperiondend"]));
		$totaldeductforout 	= 0;
		$totalbalance 		= 0;
		$pout_periodPayroll = date('Y-m-d', strtotime($_POST["payrollDate"]));
		$mmecID 			= $_POST["mmecID"];
		$prs_compID 		= $_POST["prs_compID"];
		$prs_branchID 		= $_POST["prs_branchID"];
		
		$q_bccompany 	= "SELECT * FROM benefits_contributioncompany WHERE bcc_EmpID='$EmpID'";
		$r_bccompany 	= mysqli_query($conhris,$q_bccompany) or die(mysql_error());
		$d_bccompany 	= mysqli_num_rows($r_bccompany);
		if($d_bccompany > 0 ){
			while($d_bccompany = mysqli_fetch_assoc($r_bccompany)) {
				$pout_compID = $d_bccompany['bcc_compID'];
			}	
		}else{
			$pout_compID = 1;
		}

		$q_dforout 	= "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE dfo.dfo_mdfoID=mdfo.mdfo_id 
					and dfo.dfo_EmpID='$EmpID' and dfo.dfo_status='ongoing' and dfo.dfo_startedDate<='$pcperiodEnd' and 
					mdfo.mdfo_privilege='hrhealthbenefits' 
					order by dfo.dfo_mdfoID asc";
		$r_dforout 	= mysqli_query($conhris,$q_dforout) or die(mysql_error());
		$d_dforout 	= mysqli_num_rows($r_dforout);
		if($d_dforout > 0 ){
			while($d_dforout = mysqli_fetch_assoc($r_dforout)) {

				$dfo_id 			= $d_dforout['dfo_id'];
				$dfo_mdfoID 		= $d_dforout['dfo_mdfoID'];
				$dfo_totalAmount 	= $d_dforout['dfo_totalAmount'];
				$mdfo_abbreviation 	= strtoupper($d_dforout['mdfo_abbreviation']);
				$dfo_particular 	= strtoupper($d_dforout['dfo_particular']);
				$dfo_totalDeduct 	= $d_dforout['dfo_totalDeduct'];
				$dfo_startedDate 	= $d_dforout['dfo_startedDate'];
				
				if($mdfo_abbreviation != ""){
					$mdfo_particular = strtoupper($mdfo_abbreviation);
				}else{
					$mdfo_particular = strtoupper(htmlspecialchars_decode($d_dforout['mdfo_particular'], ENT_QUOTES)).',';
				}

				if($dfo_mdfoID == 7 || $dfo_mdfoID == 11){

				}else{
					$pout_compID = $prs_compID;
				}

				$passcounter 		= 0;
				$deductcounter 		= 0;
				$admincounter 		= 0;

				$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' 
							and pout_category NOT IN ('pass') and pout_status='active'";
				$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
				$d_otpout 	= mysqli_fetch_row($r_otpout);
				$totalbalance 	= $dfo_totalAmount - $d_otpout[0];

				$q_poutdeductions 	= "SELECT * FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' and 
                					pout_periodStart='$resperiondstart' and pout_periodEnd='$resperiondend'";
				$r_poutdeductions 	= mysqli_query($conhris,$q_poutdeductions) or die(mysql_error());
				$d_poutdeductions 	= mysqli_num_rows($r_poutdeductions);
				if($d_poutdeductions > 0 ){
					while($d_poutdeductions = mysqli_fetch_assoc($r_poutdeductions)) {
						$pout_id 		= $d_poutdeductions['pout_id'];
						$pout_category 	= $d_poutdeductions['pout_category'];
						$pout_deducted 	= $d_poutdeductions['pout_todeduct'];
					}
				}else{
					$pout_id 			= 0;
					if($mmecID == 5){
						$pout_category 	= "admin";
						$pout_deducted 	= $dfo_totalDeduct;
					}else{
						$pout_category 	= "deduct";
						$pout_deducted 	= $dfo_totalDeduct;
					}
				}

				if($totalbalance <= $dfo_totalDeduct){
					$dfo_totalDeduct = $totalbalance;
					$pout_deducted 	= $totalbalance;
					$totalbalance 	= 0;
				}

				if($pout_category === "deduct"){
					$bagdecolor 		= "danger";
					$deductcounter 		= $deductcounter + 1;
					$totaldeductforout 	= $totaldeductforout + $pout_deducted;
				}else if($pout_category === "pass"){
					$bagdecolor 		= "primary";
					$passcounter 		= $passcounter + 1;
				}else if($pout_category === "admin"){
					$bagdecolor 		= "dark";
					$admincounter 		= $admincounter + 1;
				}

                if($pout_id == 0){

					$pout_serial 	= 'pout'.substr(uniqid(), 5, 8);
					$q_inpout 	= "INSERT INTO payroll_deductionsinout VALUES(null,'$pout_serial','$pout_compID','$prs_branchID','$EmpID','$dfo_id',
								'','$pout_periodPayroll','$periodMonth','$periodYear','$resperiondstart','$resperiondend','$dfo_totalDeduct',
								'$pout_deducted','$totalbalance','$pout_category','inactive','$createdBy','$createdAt','$createdBy',
								'$createdAt')";
					$r_inpout 	= mysqli_query($conhris,$q_inpout) or die(mysql_error());
					$pout_id 	= mysqli_insert_id($conhris);
					$arnumber 	= strtoupper('AR'.substr(uniqid(), 5, 8)).'-'.$pout_id;

					$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' 
								and pout_category NOT IN ('pass') and pout_status='active'";
					$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
					$d_otpout 	= mysqli_fetch_row($r_otpout);
					$totalbalance 	= round($dfo_totalAmount,2) - round($d_otpout[0],2);

					if($totalbalance < 0.5){
						$totalbalance 	= 0;
					}

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_arnumber='$arnumber', pout_balance='$totalbalance' WHERE 
								pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}else{

					$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' 
								and pout_category NOT IN ('pass') and pout_status='active'";
					$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
					$d_otpout 	= mysqli_fetch_row($r_otpout);
					$totalbalance 	= round($dfo_totalAmount,2) - round($d_otpout[0],2);

					if($totalbalance < 0.5){
						$totalbalance 	= 0;
					}

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_compID='$pout_compID', pout_branchID='$prs_branchID', 
								pout_todeduct='$dfo_totalDeduct', pout_deducted='$dfo_totalDeduct', pout_balance='$totalbalance', 
								pout_modifiedBy='$createdBy', pout_modifiedAt='$createdAt' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}

				$remainBalance 	= 0;
				$q_tempotpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' 
								and pout_category NOT IN ('pass')";
				$r_tempotpout 	= mysqli_query($conhris,$q_tempotpout) or die(mysql_error());
				$d_tempotpout 	= mysqli_fetch_row($r_tempotpout);
				$remainBalance 	= round($dfo_totalAmount,2) - round($d_tempotpout[0],2);

				echo '
					<tr class="border-top border-dashed">
			            <td class="">'.$mdfo_particular.' '.$dfo_particular.', '.date('mdY',strtotime($dfo_startedDate)).'</td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="to deduct">
			            		<a href="javascript:void(0)" class="text-dark"
			            			id="todeductamount*+*+*'.
			            			$pout_id.'*+*+*'.
			            			$dfo_id.'">
			            			'.number_format($dfo_totalDeduct,2).'
			            		</a>
			            	</div>
			            </td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remaining Balance">
			            		<a href="javascript:void(0)" class="text-dark"
			            			id="balance*+*+*'.
			            			$pout_id.'*+*+*'.
			            			$dfo_id.'">
			            			'.number_format($remainBalance, 2).'
			            		</a>
			            	</div>
			            </td>
			            <td class="text-end" style="width:15%">
				            <div class="flex-shrink-0">
	                            <div class="hstack gap-1 float-end">';
					            	echo '
					            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Pass Govt Loan">
						            		<a href="javascript:void(0)" class="btn btn-primary btn-sm"
						            			id="pass*+*+*'.
						            			$pout_id.'*+*+*'.
						            			$passcounter.'*+*+*'.
						            			$remainBalance.'*+*+*'.
						            			$pout_deducted.'">
						            			<i class="ri-reply-line align-bottom"></i>
						            		</a>
						            	</div>
						            ';
						            echo '
						            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Personal Deduction">
						            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
						            			id="deduct*+*+*'.
						            			$pout_id.'*+*+*'.
						            			$deductcounter.'*+*+*'.
						            			$remainBalance.'*+*+*'.
						            			$pout_deducted.'">
						            			<i class="ri-subtract-line align-bottom"></i>
						            		</a>
							           	</div>
							        ';

							        if($mmecID == 5){
						           		echo '
						           			<div data-bs-toggle="tooltip" data-bs-placement="top" title="Admin Deduction">
							            		<a href="javascript:void(0)" class="btn btn-dark btn-sm"
							            			id="admin*+*+*'.
							            			$pout_id.'*+*+*'.
							            			$admincounter.'*+*+*'.
							            			$remainBalance.'*+*+*'.
							            			$pout_deducted.'">
							            			<i class="ri-at-line align-bottom"></i>
							            		</a>
								           	</div>
							           	';
						           	}
					            echo '
					            </div>
				           </div>
			           	</td>
			            <td class="text-end" style="width:15%">
			            	<a href="javascript:void(0)" class="btn btn-'.$bagdecolor.' btn-sm">'.number_format($dfo_totalDeduct,2).'</a>
			            </td>
			            
			        </tr>
				';
			}
		}

		if($totaldeductforout == 0){
			$totaldeductforoutshow 	= "0.00";
			$tablecolor 			= "dark";
		}else{
			$totaldeductforoutshow 	= '('.number_format($totaldeductforout,2).')';
			$tablecolor 			= "danger";
		}
		$insalary = $insalary - round($totaldeductforout, 2);
		echo '
			<tr class="table-'.$tablecolor.'">
	            <td class="">TOTAL</td>
	            <td class="text-end" colspan="4">'.$totaldeductforoutshow.'</td>
	        </tr>
		';
		echo '*#*#*'.
		number_format($insalary,2).'*#*#*'.
		$insalary.'*#*#*'.
		$totaldeductforout;

	}

	if($master_key === 'modalgovtloanconfirmationEvent'){

		$EmpID 			= $_POST["EmpID"];
		$pout_id 		= $_POST["pout_id"];
		$pout_category 	= $_POST["pout_category"];
		$pout_amount 	= $_POST["pout_amount"];
		$pout_deduct 	= $_POST["pout_deduct"];
		if($pout_category === "pass"){
			$pout_balance 	= $pout_amount + $pout_deduct;
			$pout_deducted 	= 0;
		}else if($pout_category === "deduct"){
			$pout_balance 	= $pout_amount - $pout_deduct;
			$pout_deducted 	= $pout_deduct;
		}else if($pout_category === "admin"){
			$pout_balance 	= $pout_amount - $pout_deduct;
			$pout_deducted 	= $pout_deduct;
		}		
		// echo $pout_balance.' '.$pout_deducted;
		$q_upddinout  	= "UPDATE payroll_deductionsinout SET pout_category='$pout_category', pout_deducted='$pout_deducted', 
						pout_balance='$pout_balance', pout_modifiedBy='$createdBy', pout_modifiedAt='$createdAt' 
						WHERE pout_id='$pout_id'";
		$r_upddinout 	= mysqli_query($conhris,$q_upddinout) or die(mysql_error());
		echo "altered";

	}

	if($master_key === 'showlistofmasterfileforinternaldeduction'){

		$EmpID 				= $_POST["EmpID"];
		$insalary 			= $_POST["insalaryremaining"];
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$periodYear 		= date('Y', strtotime($_POST["resperiondend"]));
		$periodMonth 		= date('m', strtotime($_POST["resperiondend"]));
		$totaldeductforin 	= 0;
		$totalbalance 		= 0;
		$pout_periodPayroll = date('Y-m-d', strtotime($_POST["payrollDate"]));
		$mmecID 			= $_POST["mmecID"];
		$pout_compID 		= $_POST["pout_compID"];
		$prs_branchID 		= $_POST["prs_branchID"];
		
		$q_dforout 	= "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE dfo.dfo_mdfoID=mdfo.mdfo_id 
					and dfo.dfo_EmpID='$EmpID' and dfo_status='ongoing' and dfo.dfo_startedDate<='$pcperiodEnd' and 
					mdfo.mdfo_category='internal' and mdfo.mdfo_privilege IN ('hrtimekeeping','internalaccounting','hrmanager') 
					order by dfo.dfo_periodDate desc";
		$r_dforout 	= mysqli_query($conhris,$q_dforout) or die(mysql_error());
		$d_dforout 	= mysqli_num_rows($r_dforout);
		if($d_dforout > 0 ){
			while($d_dforout = mysqli_fetch_assoc($r_dforout)) {

				$dfo_id 			= $d_dforout['dfo_id'];
				$dfo_mdfoID 		= $d_dforout['dfo_mdfoID'];
				$dfo_totalAmount 	= $d_dforout['dfo_totalAmount'];
				$mdfo_abbreviation 	= strtoupper($d_dforout['mdfo_abbreviation']);
				$dfo_particular 	= strtoupper($d_dforout['dfo_particular']);
				$dfo_totalDeduct 	= $d_dforout['dfo_totalDeduct'];
				$dfo_periodDate 	= ', '.date('mdY', strtotime($d_dforout['dfo_periodDate']));

				if($mdfo_abbreviation != ""){
					$mdfo_particular = strtoupper($mdfo_abbreviation);
				}else{
					$mdfo_particular = strtoupper(htmlspecialchars_decode($d_dforout['mdfo_particular'], ENT_QUOTES)).',';
				}

				$passcounter 		= 0;
				$deductcounter 		= 0;
				$admincounter 		= 0;

				$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' 
							and pout_category NOT IN ('pass') and pout_status='active'";
				$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
				$d_otpout 	= mysqli_fetch_row($r_otpout);
				$totalbalance 	= $dfo_totalAmount - $d_otpout[0];

				$q_poutdeductions 	= "SELECT * FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' and 
                					pout_periodStart='$resperiondstart' and pout_periodEnd='$resperiondend'";
				$r_poutdeductions 	= mysqli_query($conhris,$q_poutdeductions) or die(mysql_error());
				$d_poutdeductions 	= mysqli_num_rows($r_poutdeductions);
				if($d_poutdeductions > 0 ){
					while($d_poutdeductions = mysqli_fetch_assoc($r_poutdeductions)) {
						$pout_id 		= $d_poutdeductions['pout_id'];
						$pout_category 	= $d_poutdeductions['pout_category'];
						$pout_deducted 	= $d_poutdeductions['pout_todeduct'];
					}
				}else{
					$pout_id 		= 0;
					if($mmecID == 5){
						$pout_category 	= "admin";
						$pout_deducted 	= $dfo_totalDeduct;
					}else{
						$pout_category 	= "deduct";
						$pout_deducted 	= $dfo_totalDeduct;
					}
						
				}

				if($totalbalance <= $dfo_totalDeduct){
					$dfo_totalDeduct = $totalbalance;
					$pout_deducted 	= $totalbalance;
					$totalbalance 	= 0;
				}

				if($pout_category === "deduct"){
					$bagdecolor 		= "danger";
					$deductcounter 		= $deductcounter + 1;
					$totaldeductforin 	= $totaldeductforin + $pout_deducted;
				}else if($pout_category === "pass"){
					$bagdecolor 		= "primary";
					$passcounter 		= $passcounter + 1;
				}else if($pout_category === "admin"){
					$bagdecolor 		= "dark";
					$admincounter 		= $admincounter + 1;
				}

                if($pout_id == 0){

					$pout_serial 	= 'pout'.substr(uniqid(), 5, 8);
					$q_inpout 	= "INSERT INTO payroll_deductionsinout VALUES(null,'$pout_serial','$pout_compID','$prs_branchID','$EmpID','$dfo_id',
								'','$pout_periodPayroll','$periodMonth','$periodYear','$resperiondstart','$resperiondend','$dfo_totalDeduct',
								'$pout_deducted','$totalbalance','$pout_category','inactive','$createdBy','$createdAt','$createdBy','$createdAt')";
					$r_inpout 	= mysqli_query($conhris,$q_inpout) or die(mysql_error());
					$pout_id 	= mysqli_insert_id($conhris);
					$arnumber 	= strtoupper('AR'.substr(uniqid(), 7, 6)).'-'.$pout_id;

					$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' 
								and pout_category NOT IN ('pass') and pout_status='active'";
					$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
					$d_otpout 	= mysqli_fetch_row($r_otpout);
					$totalbalance 	= $dfo_totalAmount - $d_otpout[0];

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_arnumber='$arnumber', pout_balance='$totalbalance' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}else{

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_compID='$pout_compID', pout_deducted='$pout_deducted', 
								pout_balance='$totalbalance', pout_modifiedBy='$createdBy', pout_modifiedAt='$createdAt' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}

				$remainBalance 	= 0;
				$q_tempotpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' 
							and pout_category NOT IN ('pass')";
				$r_tempotpout 	= mysqli_query($conhris,$q_tempotpout) or die(mysql_error());
				$d_tempotpout 	= mysqli_fetch_row($r_tempotpout);
				$remainBalance 	= round($dfo_totalAmount,2) - round($d_tempotpout[0],2);

				echo '
					<tr class="border-top border-dashed">
			            <td class="">'.$mdfo_particular.' '.$dfo_particular.''.$dfo_periodDate.'</td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="to deduct">
			            		<a href="javascript:void(0)" class="text-dark"
			            			id="todeductamount*+*+*'.
			            			$pout_id.'*+*+*'.
			            			$dfo_id.'">
			            			'.number_format($dfo_totalDeduct,2).'
			            		</a>
			            	</div>
			            </td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remaining Balance">
			            		<a href="javascript:void(0)" class="text-dark"
			            			id="balance*+*+*'.
			            			$pout_id.'*+*+*'.
			            			$dfo_id.'">
			            			'.number_format($remainBalance, 2).'
			            		</a>
			            	</div>
			            </td>
			            <td class="text-end" style="width:15%">
				            <div class="flex-shrink-0">
	                            <div class="hstack gap-1 float-end">';
					            	echo '
						            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Pass Internal Deduction">
						            		<a href="javascript:void(0)" class="btn btn-primary btn-sm"
						            			id="pass*+*+*'.
						            			$pout_id.'*+*+*'.
						            			$passcounter.'*+*+*'.
						            			$remainBalance.'*+*+*'.
						            			$pout_deducted.'*+*+*'.
						            			strtolower($dfo_particular).'">
						            			<i class="ri-reply-line align-bottom"></i>
						            		</a>
						            	</div>
						            ';
					            	echo '
					            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Internal Personal Deduction">
						            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
						            			id="deduct*+*+*'.
						            			$pout_id.'*+*+*'.
						            			$deductcounter.'*+*+*'.
						            			$remainBalance.'*+*+*'.
						            			$pout_deducted.'*+*+*'.
						            			strtolower($dfo_particular).'">
						            			<i class="ri-subtract-line align-bottom"></i>
						            		</a>
							           	</div>
						           	';

						           	if($mmecID == 5){
						           		echo '
						            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Admin Deduction">
							            		<a href="javascript:void(0)" class="btn btn-dark btn-sm"
							            			id="admin*+*+*'.
							            			$pout_id.'*+*+*'.
							            			$admincounter.'*+*+*'.
							            			$remainBalance.'*+*+*'.
							            			$pout_deducted.'*+*+*'.
							            			strtolower($dfo_particular).'">
							            			<i class="ri-at-line align-bottom"></i>
							            		</a>
								           	</div>
							           	';
						           	}
					            echo '
					            </div>
				           </div>
			           	</td>
			            <td class="text-end" style="width:15%">
			            	<a href="javascript:void(0)" class="btn btn-'.$bagdecolor.' btn-sm">'.number_format($dfo_totalDeduct,2).'</a>
			            </td>
			            
			        </tr>
				';


			}
		}

		if($totaldeductforin == 0){
			$totaldeductforinshow 	= "0.00";
			$tablecolor 			= "dark";
		}else{
			$totaldeductforinshow 	= '('.number_format($totaldeductforin,2).')';
			$tablecolor 			= "danger";
		}
		$insalary = $insalary - round($totaldeductforin, 2);
		echo '
			<tr class="table-'.$tablecolor.'">
	            <td class="">TOTAL</td>
	            <td class="text-end" colspan="4">'.$totaldeductforinshow.'</td>
	        </tr>
		';
		echo '*#*#*'.
		number_format($insalary,2).'*#*#*'.
		$insalary.'*#*#*'.
		$totaldeductforin;

	}

	if($master_key === 'modalinternaldeductionconfirmationEvent'){

		$EmpID 			= $_POST["EmpID"];
		$pout_id 		= $_POST["pout_id"];
		$pout_category 	= $_POST["pout_category"];
		$pout_amount 	= $_POST["pout_amount"];
		$pout_deduct 	= $_POST["pout_deduct"];
		if($pout_category === "pass"){
			$pout_balance 	= $pout_amount + $pout_deduct;
			$pout_deducted 	= 0;
		}else if($pout_category === "deduct"){
			$pout_balance 	= $pout_amount - $pout_deduct;
			$pout_deducted 	= $pout_deduct;
		}else if($pout_category === "admin"){
			$pout_balance 	= $pout_amount - $pout_deduct;
			$pout_deducted 	= $pout_deduct;
		}		
		// echo $pout_balance.' '.$pout_deducted;
		$q_upddinout  	= "UPDATE payroll_deductionsinout SET pout_category='$pout_category', pout_deducted='$pout_deducted', 
						pout_balance='$pout_balance', pout_modifiedBy='$createdBy', pout_modifiedAt='$createdAt' 
						WHERE pout_id='$pout_id'";
		$r_upddinout 	= mysqli_query($conhris,$q_upddinout) or die(mysql_error());
		echo "altered";

	}

	if($master_key === 'showlistofmasterfileforoutdeduction'){

		$EmpID 				= $_POST["EmpID"];
		$insalary 			= $_POST["insalaryremaining"];
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$periodYear 		= date('Y', strtotime($_POST["resperiondend"]));
		$periodMonth 		= date('m', strtotime($_POST["resperiondend"]));
		$totaldeductforout 	= 0;
		$totalbalance 		= 0;
		$pout_periodPayroll = date('Y-m-d', strtotime($_POST["payrollDate"]));
		$mmecID 			= $_POST["mmecID"];
		$pout_compID 		= $_POST["pout_compID"];
		$prs_branchID 		= $_POST["prs_branchID"];
		
		$q_dforout 	= "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE dfo.dfo_mdfoID=mdfo.mdfo_id 
					and dfo.dfo_EmpID='$EmpID' and dfo_status='ongoing' and dfo.dfo_startedDate<='$pcperiodEnd' and 
					mdfo.mdfo_category='forout' and mdfo.mdfo_privilege IN ('hrpayroll','hrmanager') order by dfo.dfo_periodDate desc";
		$r_dforout 	= mysqli_query($conhris,$q_dforout) or die(mysql_error());
		$d_dforout 	= mysqli_num_rows($r_dforout);
		if($d_dforout > 0 ){
			while($d_dforout = mysqli_fetch_assoc($r_dforout)) {

				$dfo_id 			= $d_dforout['dfo_id'];
				$dfo_mdfoID 		= $d_dforout['dfo_mdfoID'];
				$dfo_totalAmount 	= $d_dforout['dfo_totalAmount'];
				$mdfo_abbreviation 	= strtoupper($d_dforout['mdfo_abbreviation']);
				$dfo_particular 	= strtoupper($d_dforout['dfo_particular']);
				$dfo_totalDeduct 	= $d_dforout['dfo_totalDeduct'];

				if($mdfo_abbreviation != ""){
					$mdfo_particular = strtoupper($mdfo_abbreviation);
				}else{
					$mdfo_particular = strtoupper(htmlspecialchars_decode($d_dforout['mdfo_particular'], ENT_QUOTES)).',';
				}

				$passcounter 		= 0;
				$deductcounter 		= 0;
				$admincounter 		= 0;

				$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' 
							and pout_category NOT IN ('pass') and pout_status='active'";
				$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
				$d_otpout 	= mysqli_fetch_row($r_otpout);
				$totalbalance 	= $dfo_totalAmount - $d_otpout[0];

				$q_poutdeductions 	= "SELECT * FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' and 
                					pout_periodStart='$resperiondstart' and pout_periodEnd='$resperiondend'";
				$r_poutdeductions 	= mysqli_query($conhris,$q_poutdeductions) or die(mysql_error());
				$d_poutdeductions 	= mysqli_num_rows($r_poutdeductions);
				if($d_poutdeductions > 0 ){
					while($d_poutdeductions = mysqli_fetch_assoc($r_poutdeductions)) {
						$pout_id 		= $d_poutdeductions['pout_id'];
						$pout_category 	= $d_poutdeductions['pout_category'];
						$pout_deducted 	= $d_poutdeductions['pout_todeduct'];
					}
				}else{
					$pout_id 		= 0;
					$pout_category 	= "deduct";
					$pout_deducted 	= $dfo_totalDeduct;
				}

				if($totalbalance <= $dfo_totalDeduct){
					$dfo_totalDeduct = $totalbalance;
					$pout_deducted 	= $totalbalance;
					$totalbalance 	= 0;
				}

				if($pout_category === "deduct"){
					$bagdecolor 		= "danger";
					$deductcounter 		= $deductcounter + 1;
					$totaldeductforout 	= $totaldeductforout + $pout_deducted;
					$taggledescriptions = "Deducted for out Deductions";
				}else if($pout_category === "pass"){
					$bagdecolor 		= "primary";
					$passcounter 		= $passcounter + 1;
					$taggledescriptions = "Pass for out Deductions";
				}else if($pout_category === "admin"){
					$bagdecolor 		= "dark";
					$admincounter 		= $admincounter + 1;
					$taggledescriptions = "Admin for out Deductions";
				}

                if($pout_id == 0){

					$pout_serial 	= 'pout'.substr(uniqid(), 5, 8);
					$q_inpout 	= "INSERT INTO payroll_deductionsinout VALUES(null,'$pout_serial','$pout_compID','$prs_branchID','$EmpID','$dfo_id',
								'','$pout_periodPayroll','$periodMonth','$periodYear','$resperiondstart','$resperiondend','$dfo_totalDeduct',
								'$pout_deducted','$totalbalance','$pout_category','inactive','$createdBy','$createdAt','$createdBy','$createdAt')";
					$r_inpout 	= mysqli_query($conhris,$q_inpout) or die(mysql_error());
					$pout_id 	= mysqli_insert_id($conhris);
					$arnumber 	= strtoupper('AR'.substr(uniqid(), 5, 8)).'-'.$pout_id;

					$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' 
								and pout_category NOT IN ('pass') and pout_status='active'";
					$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
					$d_otpout 	= mysqli_fetch_row($r_otpout);
					$totalbalance 	= $dfo_totalAmount - $d_otpout[0];

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_arnumber='$arnumber', pout_balance='$totalbalance' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}else{

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_compID='$pout_compID', pout_todeduct='$dfo_totalDeduct', 
								pout_deducted='$pout_deducted', pout_balance='$totalbalance', pout_modifiedBy='$createdBy', 
								pout_modifiedAt='$createdAt' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}

				$remainBalance 	= 0;
				$q_tempotpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' 
							and pout_category NOT IN ('pass')";
				$r_tempotpout 	= mysqli_query($conhris,$q_tempotpout) or die(mysql_error());
				$d_tempotpout 	= mysqli_fetch_row($r_tempotpout);
				$remainBalance 	= round($dfo_totalAmount,2) - round($d_tempotpout[0],2);

				echo '
					<tr class="border-top border-dashed">
			            <td class="">'.$mdfo_particular.' '.$dfo_particular.'</td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="to deduct">
			            		<a href="javascript:void(0)" class="text-dark"
			            			id="balance*+*+*'.
			            			$pout_id.'*+*+*'.
			            			$dfo_id.'">
			            			'.number_format($dfo_totalDeduct,2).'
			            		</a>
			            	</div>
			            </td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remaining Balance">
			            		<a href="javascript:void(0)" class="text-dark"
			            			id="balance*+*+*'.
			            			$pout_id.'*+*+*'.
			            			$dfo_id.'">
			            			'.number_format($remainBalance, 2).'
			            		</a>
			            	</div>
			            </td>
			            <td class="text-end" style="width:15%">
				            <div class="flex-shrink-0">
	                            <div class="hstack gap-1 float-end">';
					            	echo '
						            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Pass for out Deductions">
						            		<a href="javascript:void(0)" class="btn btn-primary btn-sm"
						            			id="pass*+*+*'.
						            			$pout_id.'*+*+*'.
						            			$passcounter.'*+*+*'.
						            			$remainBalance.'*+*+*'.
						            			$pout_deducted.'">
						            			<i class="ri-reply-line align-bottom"></i>
						            		</a>
						            	</div>
						            ';
						            echo '
						            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="For out Personal Deduction">
						            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
						            			id="deduct*+*+*'.
						            			$pout_id.'*+*+*'.
						            			$deductcounter.'*+*+*'.
						            			$remainBalance.'*+*+*'.
						            			$pout_deducted.'">
						            			<i class="ri-subtract-line align-bottom"></i>
						            		</a>
							           	</div>
							        ';

							        if($mmecID == 5){

							        	echo '
							            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Admin for out Deductions">
							            		<a href="javascript:void(0)" class="btn btn-dark btn-sm"
							            			id="admin*+*+*'.
							            			$pout_id.'*+*+*'.
							            			$admincounter.'*+*+*'.
							            			$remainBalance.'*+*+*'.
							            			$pout_deducted.'">
							            			<i class="ri-at-line align-bottom"></i>
							            		</a>
								           	</div>
								        ';
						           	}
					            echo '
					            </div>
				           </div>
			           	</td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$taggledescriptions.'">
			            		<a href="javascript:void(0)" class="btn btn-'.$bagdecolor.' btn-sm"
			            			id="deduct*+*+*'.
			            			$pout_id.'*+*+*'.
			            			$deductcounter.'*+*+*'.
			            			$remainBalance.'*+*+*'.
			            			$pout_deducted.'">
			            			'.number_format($dfo_totalDeduct,2).'
			            		</a>
				           	</div>
			            </td>
			            
			        </tr>
				';


			}
		}

		if($totaldeductforout == 0){
			$totaldeductforoutshow 	= "0.00";
			$tablecolor 			= "dark";
		}else{
			$totaldeductforoutshow 	= '('.number_format($totaldeductforout,2).')';
			$tablecolor 			= "danger";
		}

		$insalary = $insalary - round($totaldeductforout, 2);

		echo '
			<tr class="table-'.$tablecolor.'">
	            <td class="">TOTAL</td>
	            <td class="text-end" colspan="4">'.$totaldeductforoutshow.'</td>
	        </tr>
		';

		echo '*#*#*'.
		number_format($insalary,2).'*#*#*'.
		$insalary.'*#*#*'.
		$totaldeductforout;

	}


	if($master_key === 'modalforoutdeductionconfirmationEvent'){

		$EmpID 			= $_POST["EmpID"];
		$pout_id 		= $_POST["pout_id"];
		$pout_category 	= $_POST["pout_category"];
		$pout_amount 	= $_POST["pout_amount"];
		$pout_deduct 	= $_POST["pout_deduct"];
		if($pout_category === "pass"){
			$pout_balance 	= $pout_amount + $pout_deduct;
			$pout_deducted 	= 0;
		}else if($pout_category === "deduct"){
			$pout_balance 	= $pout_amount - $pout_deduct;
			$pout_deducted 	= $pout_deduct;
		}else if($pout_category === "admin"){
			$pout_balance 	= $pout_amount - $pout_deduct;
			$pout_deducted 	= $pout_deduct;
		}		
		// echo $pout_balance.' '.$pout_deducted;
		$q_upddinout  	= "UPDATE payroll_deductionsinout SET pout_category='$pout_category', pout_deducted='$pout_deducted', 
						pout_balance='$pout_balance', pout_modifiedBy='$createdBy', pout_modifiedAt='$createdAt' 
						WHERE pout_id='$pout_id'";
		$r_upddinout 	= mysqli_query($conhris,$q_upddinout) or die(mysql_error());
		echo "altered";

	}


	if($master_key === 'modaldtrpostingconfirmation'){

		$prs_id 			= $_POST["prs_id"];
		$prs_EmpID 			= $_POST["EmpID"];
		$prs_branchID 		= $_POST["prs_branchID"];
		$prs_compID 		= $_POST["prs_compID"];
		$prs_payrollDate 	= date('Y-m-d', strtotime($_POST["payrollDate"]));
		$prs_payrollMonth 	= date('m', strtotime($_POST["resperiondstart"]));
		$prs_payrollYear 	= date('Y', strtotime($_POST["resperiondstart"]));
		$prs_payrollStart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$prs_payrollEnd 	= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$prs_grosspay 		= $_POST["prs_grosspay"];
		$prs_tcontribution 	= $_POST["prs_tcontribution"];
		$prs_tgovtloan 		= $_POST["prs_tgovtloan"];
		$prs_indeduction 	= $_POST["prs_indeduction"];
		$prs_fodeduction 	= $_POST["prs_fodeduction"];
		$prs_netpay 		= $_POST["prs_netpay"];
		$lateremaining 		= $_POST["lateremaining"];
		$prs_totallate 		= $_POST["prs_totallate"];
		$prs_payroll 		= $_POST["prs_payroll"];
		$prs_totalbasic 	= $_POST["prs_totalbasic"];
		$prs_serial 		= 'prs'.substr(uniqid(), 5, 8);
		$converteratmID 	= $_POST["converteratmID"];
		$mpositionID 		= $_POST["mpositionID"];
		
		
		$forthirteenth 		= round($_POST["forthirteenth"],2);
		$pmbs_serial 		= '13'.substr(uniqid(), 5, 8);


		// if($lateremaining < 0){
		// 	$tdtrt_remarks = "close";
		// }else{
		// 	$tdtrt_remarks = "open";
		// }

		$q_pycontributions 	= "UPDATE payroll_contributions SET pyc_status='active' WHERE pyc_EmpID='$prs_EmpID' and 
							pyc_periodStart='$prs_payrollStart' and pyc_periodEnd='$prs_payrollEnd'";
		$r_pycontributions 	= mysqli_query($conhris,$q_pycontributions) or die(mysql_error());

		$q_pydeductionsiout = "UPDATE payroll_deductionsinout SET pout_status='active' WHERE pout_EmpID='$prs_EmpID' and 
							pout_periodStart='$prs_payrollStart' and pout_periodEnd='$prs_payrollEnd'";
		$r_pydeductionsiout = mysqli_query($conhris,$q_pydeductionsiout) or die(mysql_error());

		if($prs_id == 0){

			$q_prsummarycnt = "SELECT COUNT(*) FROM payroll_summary WHERE prs_EmpID='$prs_EmpID' and prs_payrollStart='$prs_payrollStart' 
							and prs_payrollEnd='$prs_payrollEnd'"; 
			$r_prsummarycnt = mysqli_query($conhris,$q_prsummarycnt) or die(mysql_error());
			$d_prsummarycnt = mysqli_fetch_row($r_prsummarycnt);

			if($d_prsummarycnt[0] == 0){
				$q_inprsummary 	= "INSERT INTO payroll_summary VALUES(null,'$prs_serial','$prs_EmpID','$prs_compID','$prs_branchID','$mpositionID',
								'$prs_payrollDate','$prs_payrollMonth','$prs_payrollYear','$prs_payrollStart','$prs_payrollEnd','$prs_totalbasic',
								'$prs_totallate','$prs_payroll','$prs_grosspay','$prs_tcontribution','$prs_tgovtloan','$prs_indeduction',
								'$prs_fodeduction','$prs_netpay','$converteratmID','closed','$createdBy','$createdAt','$createdBy','$createdAt')";
				$r_inprsummary 	= mysqli_query($conhris,$q_inprsummary) or die(mysql_error());

				$pmbs_prsID 	= mysqli_insert_id($conhris);
				$q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,'$pmbs_serial','$prs_EmpID','$pmbs_prsID',
								'$prs_payrollDate','$prs_payrollMonth','$prs_payrollYear','$forthirteenth','closed','$createdBy',
								'$createdAt','$createdBy','$createdAt')";
				$r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());
				echo "success";
			}else{
				echo "duplicate";
			}

		}else{

			$q_upprsummary 	= "UPDATE payroll_summary SET prs_deductlate='$prs_payroll', prs_totallate='$prs_totallate', 
							prs_totalbasic='$prs_totalbasic', prs_grosspay='$prs_grosspay', prs_tcontribution='$prs_tcontribution', 
							prs_tgovtloan='$prs_tgovtloan', prs_indeduction='$prs_indeduction', prs_fodeduction='$prs_fodeduction', 
							prs_netpay='$prs_netpay', prs_converteratmID='$converteratmID', prs_status='closed', prs_modifiedBy='$createdBy', 
							prs_modifiedAt='$createdAt', prs_positionID='$mpositionID' WHERE prs_id='$prs_id'";
			$r_upprsummary 	= mysqli_query($conhris,$q_upprsummary) or die(mysql_error());

			$q_thirtheencnt = "SELECT COUNT(*) FROM payroll_monthlybasicsalary WHERE pmbs_prsID='$prs_id'"; 
			$r_thirtheencnt = mysqli_query($conhris,$q_thirtheencnt) or die(mysql_error());
			$d_thirtheencnt = mysqli_fetch_row($r_thirtheencnt);

			if($d_thirtheencnt[0] == 0){
				$q_inthirteenth = "INSERT INTO payroll_monthlybasicsalary VALUES(null,'$pmbs_serial','$prs_EmpID','$prs_id',
								'$prs_payrollDate','$prs_payrollMonth','$prs_payrollYear','$forthirteenth','closed','$createdBy',
								'$createdAt','$createdBy','$createdAt')";
				$r_inthirteenth = mysqli_query($conhris,$q_inthirteenth) or die(mysql_error());
			}else{
				$q_upthirteenth = "UPDATE payroll_monthlybasicsalary SET pmbs_amount='$forthirteenth', pmbs_status='closed', 
								pmbs_modifiedBy='$createdBy', pmbs_modifiedAt='$createdAt' WHERE pmbs_prsID='$prs_id'";
				$r_upthirteenth = mysqli_query($conhris,$q_upthirteenth) or die(mysql_error());
			}
				
			echo "altered";

		}
	}


	include("conn_close.php");
	
 ?>