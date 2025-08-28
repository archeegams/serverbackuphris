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

		$idPeriodStart 	= date('Y-m-d', strtotime(date($_POST["resperiondstart"])));
		$idPeriodEnd 	= date('Y-m-d', strtotime(date($_POST["resperiondend"])));

		$periodDay		= date('d', strtotime(date($_POST["resperiondend"])));

		if($periodDay == 15){
			$payrollDate = date("Y-m-t", strtotime($idPeriodEnd));
		}else{
			$payrollDate = date("Y-m-d", strtotime("+15 days", strtotime($idPeriodEnd)));
		}

		$periodMonth 	= date('m', strtotime(date($_POST["resperiondstart"])));

		$ratetype 		= $_POST["ratetype"];
		$ratebasic 		= $_POST["ratebasic"];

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
				$dtr_createdBy 		= $d_tundertime['dtr_createdBy'];

				if($ratetype === "Daily Rate"){

					$workdays 		= $dtr_dutyhours / 8;
					$times 			= "x";
					$rateamount 	= $dtr_dutyamount;
					$workdays 		= number_format($workdays,2);
					$rateperday 	= round($dtr_amortization / $dtr_workingdays, 2);
					// $ratepermonth 	= round(($rateperday * 313) / 12, 2);
					// $salarypertday 	= number_format($rateperday,2);
					$ratepermonth 	= round(($ratebasic * 313) / 12, 2);
					$salarypertday 	= number_format($ratebasic,2);
					$salarybases 	= 'Monthly : '.number_format($ratepermonth, 2);
					$ratehourly 	= round($rateperday / 8, 2);
					// $salarypertday 	= number_format($dtr_dutyamount/$workdays,2);

				}else if($ratetype === "Package Rate"){

					$workdays 		= "";
					$times 			= "/month";
					$rateamount 	= $ratebasic/2;
					$ratepermonth 	= $dtr_amortization * 2;
					$rateperday 	= round(($ratepermonth / 313) * 12, 2);
					$salarypertday 	= number_format($ratepermonth,2);
					// $salarypertday 	= number_format($ratebasic,2);

					$salarybases 	= 'Daily : '.number_format($rateperday, 2);
					$ratehourly 	= round($rateperday / 8, 2);

				}else if($ratetype === "Hourly Rate"){
					
					$times 			= "x";
					$rateamount 	= number_format($dtr_dutyamount,2);
					$rateperday 	= 0;
					$ratepermonth 	= 0;
					$salarybases 	= 'Hourly : '.number_format($rateamount, 2);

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
	                            '.number_format($rateamount,2).'
	                        </td>
	                    </tr>
					';

					$totalgrosspay 	= $totalgrosspay + $rateamount;
					$prs_totalbasic = round($rateamount, 2);
					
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
	                            '.number_format($rateamount,2).'
	                        </td>
	                    </tr>
					';

					$totalgrosspay = $totalgrosspay + $rateamount;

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
								$totalgrosspay 	= $totalgrosspay + round($tholidaypaid, 2);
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
							$sdayamount 	= $dailyhour * $sdayhours;
							$totalgrosspay 	= $totalgrosspay + $sdayamount;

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
							$tdtrp_amount 		= $prateperHour * $tdtrp_hours;
							$totalgrosspay 		= $totalgrosspay + round($tdtrp_amount, 2);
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
					$totalovertime 	= $otratehourly * $dtr_overtime;
					if($ratetype === "Package Rate"){
						$totalgrosspay = $totalgrosspay + 0;
					}else{
						$totalgrosspay = $totalgrosspay + $totalovertime;
					}

					echo '
						<tr class="">
	                        <td>
	                            OVERTIME
	                        </td> 
	                        <td class="text-end">
	                            '.$otratehourly.'
	                        </td>
	                        <td class="text-end">
	                            x
	                        </td>
	                        <td class="text-end">
	                        	<span class="badge rounded-pill bg-danger">'.$totalovertime.'</span>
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
					$totalgrosspay = $totalgrosspay - $totalundertime;
					
				}


				if($dtr_absent != 0){

					$absentstart 	= $idPeriodStart;
					$absentend 		= $idPeriodEnd;

					$totalabsent 		= $dtr_absent * $rateperday;
					$totalabsentshow 	= number_format($totalabsent,2);
					if($ratetype === "Package Rate"){
						$totalgrosspay 		= $totalgrosspay - $totalabsent;
						$totalabsentshow 	= '('.number_format($totalabsent,2).')';
					}else{
						$totalabsentshow 	= '('.number_format($totalabsent,2).')';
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
					$totalsuspenseshow 	= number_format($totalsuspense,2);
					if($ratetype === "Package Rate"){
						$totalgrosspay 		= $totalgrosspay - $totalsuspense;
						$totalsuspenseshow 	= number_format($totalsuspense,2);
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
					$totallateremaining = 0;
					$prs_totallate 		= $dtr_tardiness;
					$tdtrt_periodYear 	= date('Y', strtotime(date($_POST["resperiondstart"])));
					$tdtrt_periodMonth 	= date('m', strtotime(date($_POST["resperiondstart"])));

					$q_ttardiness 	= "SELECT * FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and tdtrt_periodYear='$tdtrt_periodYear' 
									and tdtrt_periodMonth='$tdtrt_periodMonth' and tdtrt_remarks='open'";
					$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
					$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
					if($d_ttardiness > 0 ){
						while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
							$totallateremaining = $d_ttardiness['tdtrt_remaining'];
						}
					}

					$totallateremaining = $totallateremaining - $dtr_tardiness;
					$lateremaining 		= $totallateremaining;

					if($totallateremaining < 0){
						$totallatenumber 	= $totallateremaining * -1;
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

					$totalgrosspay 	= $totalgrosspay - $totallatepenalty;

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
	                        <td colspan="5" class="text-end">
	                            T-SUMMARY : '.substr($late_notation, 0, -1).'
	                        </td>
	                    </tr>
					';

					
				}else{

					$tdtrt_periodYear 	= date('Y', strtotime(date($_POST["resperiondstart"])));
					$tdtrt_periodMonth 	= date('m', strtotime(date($_POST["resperiondstart"])));

					$q_ttardiness 	= "SELECT * FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and tdtrt_periodYear='$tdtrt_periodYear' 
									and tdtrt_periodMonth='$tdtrt_periodMonth' and tdtrt_remarks='open'";
					$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
					$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
					if($d_ttardiness > 0 ){
						while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
							$totallateremaining = $d_ttardiness['tdtrt_remaining'];
							$lateremaining 		= $totallateremaining;
						}
					}

				}


				if($dtr_blankdays != 0 && $ratetype === "Package Rate"){

					$totalblankDays = $dtr_blankdays * $rateperday;

					if($ratetype === "Package Rate"){
						if($dtr_dutyhours == 0){
							$totalgrosspay 	= $totalgrosspay - $dtr_amortization;
							$totalblankDays = $totalgrosspay;
						}else{
							$totalgrosspay 	= $totalgrosspay - $totalblankDays;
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
				$prs_totalbasic;

			}
		}

	}



	if($master_key === 'showlistofmasterfilegoverment'){

		$EmpID 				= $_POST["EmpID"];
		$EmpName 			= strtoupper($_POST["EmpName"]);
		$insalarypermonth 	= round($_POST["insalarypermonth"], 2);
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

		$q_bccompany 	= "SELECT * FROM benefits_contributioncompany WHERE bcc_EmpID='$EmpID'";
		$r_bccompany 	= mysqli_query($conhris,$q_bccompany) or die(mysql_error());
		$d_bccompany 	= mysqli_num_rows($r_bccompany);
		if($d_bccompany > 0 ){
			while($d_bccompany = mysqli_fetch_assoc($r_bccompany)) {
				$contricompanyID = $d_bccompany['bcc_compID'];
			}	
		}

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
						}else{
							$bagdecolor 		= "primary";
							$passcounter 		= $passcounter + 1;
							$pyc_todeduct 		= 0;
						}

	                    if($pyc_id == 0){
							$pyc_serial 	= 'pyc'.substr(uniqid(), 5, 8);
							$q_inpycontrib 	= "INSERT INTO payroll_contributions VALUES(null,'$pyc_serial','$EmpName','$EmpID','$contricompanyID',
											'$pyc_periodPayroll','$periodMonth','$periodYear','$resperiondstart','$resperiondend','$mgov_id',
											'$insalarypermonth','$pyc_amount','$pyc_todeduct','$pyc_amount','$pyc_category','$createdBy',
											'$createdAt','$createdBy','$createdAt')";
							$r_inpycontrib 	= mysqli_query($conhris,$q_inpycontrib) or die(mysql_error());
							$pyc_id 		= mysqli_insert_id($conhris);
						}else{
							$q_uppycontrib  = "UPDATE payroll_contributions SET pyc_compID='$contricompanyID', pyc_monthly='$insalarypermonth', 
											pyc_amount='$pyc_amount', pyc_employer='$pyc_amount', pyc_todeduct='$pyc_todeduct', 
											pyc_modifiedBy='$createdBy', pyc_modifiedAt='$createdAt' WHERE pyc_id='$pyc_id'";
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
							            		<a href="javascript:void(0)" class="btn btn-primary btn-sm me-1"
							            			id="pass*+*+*'.
							            			$pyc_id.'*+*+*'.
							            			$passcounter.'">
							            			<i class="ri-reply-line align-bottom"></i>
							            		</a>
							            	</div>
							            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Deduct Contribution">
							            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
							            			id="deduct*+*+*'.
							            			$pyc_id.'*+*+*'.
							            			$deductcounter.'">
							            			<i class="ri-subtract-line align-bottom"></i>
							            		</a>
								           	</div>
							            </div>
						           </div>
					           	</td>
					            <td class="text-end" style="width:20%">';

					            	if($pyc_category === "deduct"){
					            		echo '<a href="javascript:void(0)" class="btn btn-'.$bagdecolor.' btn-sm">'.number_format($pyc_todeduct,2).'</a>';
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
							}else{
								$bagdecolor 	= "primary";
								$passcounter 	= $passcounter + 1;
								$pyc_todeduct 	= 0;
							}

		                    if($pyc_id == 0){
								$pyc_serial 	= 'pyc'.substr(uniqid(), 5, 8);
								$q_inpycontrib 	= "INSERT INTO payroll_contributions VALUES(null,'$pyc_serial','$EmpName','$EmpID','$contricompanyID',
												'$pyc_periodPayroll','$periodMonth','$periodYear','$resperiondstart','$resperiondend','$mgov_id',
												'$insalarypermonth','$pyc_amount','$pyc_todeduct','$pyc_employer','$pyc_category','$createdBy',
												'$createdAt','$createdBy','$createdAt')";
								$r_inpycontrib 	= mysqli_query($conhris,$q_inpycontrib) or die(mysql_error());
								$pyc_id 		= mysqli_insert_id($conhris);
							}else{
								$q_uppycontrib  = "UPDATE payroll_contributions SET pyc_compID='$contricompanyID', pyc_monthly='$insalarypermonth', 
												pyc_amount='$pyc_amount', pyc_employer='$pyc_employer', pyc_todeduct='$pyc_todeduct', 
												pyc_modifiedBy='$createdBy', pyc_modifiedAt='$createdAt' WHERE pyc_id='$pyc_id'";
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
								            		<a href="javascript:void(0)" class="btn btn-primary btn-sm me-1"
								            			id="pass*+*+*'.
								            			$pyc_id.'*+*+*'.
								            			$passcounter.'">
								            			<i class="ri-reply-line align-bottom"></i>
								            		</a>
								            	</div>
								            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Deduct Contribution">
								            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
								            			id="deduct*+*+*'.
								            			$pyc_id.'*+*+*'.
								            			$deductcounter.'">
								            			<i class="ri-subtract-line align-bottom"></i>
								            		</a>
									           	</div>
								            </div>
							           </div>
						           	</td>
						            <td class="text-end" style="width:20%">';

						            	if($pyc_category === "deduct"){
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

		echo '*#*#*'.
			$totalcontribution.'*#*#*'.
			number_format($getremainingsalary,2).'*#*#*'.
			$getremainingsalary;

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

		$q_dforout 	= "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE dfo.dfo_mdfoID=mdfo.mdfo_id 
					and dfo.dfo_EmpID='$EmpID' and dfo.dfo_status='ongoing' and dfo.dfo_startedDate<='$pcperiodEnd' and 
					mdfo.mdfo_privilege='hrhealthbenefits' 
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
				
				if($mdfo_abbreviation != ""){
					$mdfo_particular = strtoupper($mdfo_abbreviation);
				}else{
					$mdfo_particular = strtoupper(htmlspecialchars_decode($d_mdeductionio['mdfo_particular'], ENT_QUOTES)).',';
				}

				$passcounter 		= 0;
				$deductcounter 		= 0;

				$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id'";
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

				if($pout_category === "deduct"){
					$bagdecolor 		= "danger";
					$deductcounter 		= $deductcounter + 1;
					$totaldeductforout 	= $totaldeductforout + $pout_deducted;
				}else{
					$bagdecolor 		= "primary";
					$passcounter 		= $passcounter + 1;
				}

                if($pout_id == 0){

					$pout_serial 	= 'pout'.substr(uniqid(), 5, 8);
					$q_inpout 	= "INSERT INTO payroll_deductionsinout VALUES(null,'$pout_serial','$EmpID','$dfo_id','','$pout_periodPayroll',
								'$periodMonth','$periodYear','$resperiondstart','$resperiondend','$dfo_totalDeduct','$pout_deducted',
								'$totalbalance','$pout_category','$createdBy','$createdAt','$createdBy','$createdAt')";
					$r_inpout 	= mysqli_query($conhris,$q_inpout) or die(mysql_error());
					$pout_id 	= mysqli_insert_id($conhris);
					$arnumber 	= strtoupper('AR'.substr(uniqid(), 5, 8)).'-'.$pout_id;

					$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id'";
					$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
					$d_otpout 	= mysqli_fetch_row($r_otpout);
					$totalbalance 	= $dfo_totalAmount - $d_otpout[0];

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_arnumber='$arnumber', pout_balance='$totalbalance' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}else{
					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_deducted='$pout_deducted', pout_balance='$totalbalance', 
								pout_modifiedBy='$createdBy', pout_modifiedAt='$createdAt' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}

				echo '
					<tr class="border-top border-dashed">
			            <td class="">'.$mdfo_particular.' '.$dfo_particular.'</td>
			            <td class="text-end" style="width:15%">'.number_format($dfo_totalDeduct,2).'</td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remaining Balance">
			            		<a href="javascript:void(0)" class="text-dark"
			            			id="balance*+*+*'.
			            			$pout_id.'*+*+*'.
			            			$dfo_id.'">
			            			'.number_format($totalbalance, 2).'
			            		</a>
			            	</div>
			            </td>
			            <td class="text-end" style="width:15%">
				            <div class="flex-shrink-0">
	                            <div class="hstack gap-1 float-end">
					            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Pass Contribution">
					            		<a href="javascript:void(0)" class="btn btn-primary btn-sm me-1"
					            			id="pass*+*+*'.
					            			$pout_id.'*+*+*'.
					            			$passcounter.'*+*+*'.
					            			$totalbalance.'*+*+*'.
					            			$pout_deducted.'">
					            			<i class="ri-reply-line align-bottom"></i>
					            		</a>
					            	</div>
					            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Deduct Contribution">
					            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
					            			id="deduct*+*+*'.
					            			$pout_id.'*+*+*'.
					            			$deductcounter.'*+*+*'.
					            			$totalbalance.'*+*+*'.
					            			$pout_deducted.'">
					            			<i class="ri-subtract-line align-bottom"></i>
					            		</a>
						           	</div>
					            </div>
				           </div>
			           	</td>
			            <td class="text-end" style="width:20%">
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

		$q_dforout 	= "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE dfo.dfo_mdfoID=mdfo.mdfo_id 
					and dfo.dfo_EmpID='$EmpID' and dfo_status='ongoing' and dfo.dfo_startedDate<='$pcperiodEnd' and 
					mdfo.mdfo_category='internal' and mdfo.mdfo_privilege IN ('hrtimekeeping','internalaccounting') 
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
					$mdfo_particular = strtoupper(htmlspecialchars_decode($d_mdeductionio['mdfo_particular'], ENT_QUOTES)).',';
				}

				$passcounter 		= 0;
				$deductcounter 		= 0;

				$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id'";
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

				if($pout_category === "deduct"){
					$bagdecolor 		= "danger";
					$deductcounter 		= $deductcounter + 1;
					$totaldeductforin 	= $totaldeductforin + $pout_deducted;
				}else{
					$bagdecolor 		= "primary";
					$passcounter 		= $passcounter + 1;
				}

                if($pout_id == 0){

					$pout_serial 	= 'pout'.substr(uniqid(), 5, 8);
					$q_inpout 	= "INSERT INTO payroll_deductionsinout VALUES(null,'$pout_serial','$EmpID','$dfo_id','','$pout_periodPayroll',
								'$periodMonth','$periodYear','$resperiondstart','$resperiondend','$dfo_totalDeduct','$pout_deducted',
								'$totalbalance','$pout_category','$createdBy','$createdAt','$createdBy','$createdAt')";
					$r_inpout 	= mysqli_query($conhris,$q_inpout) or die(mysql_error());
					$pout_id 	= mysqli_insert_id($conhris);
					$arnumber 	= strtoupper('AR'.substr(uniqid(), 7, 6)).'-'.$pout_id;

					$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id'";
					$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
					$d_otpout 	= mysqli_fetch_row($r_otpout);
					$totalbalance 	= $dfo_totalAmount - $d_otpout[0];

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_arnumber='$arnumber', pout_balance='$totalbalance' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}else{

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_deducted='$pout_deducted', pout_balance='$totalbalance', 
								pout_modifiedBy='$createdBy', pout_modifiedAt='$createdAt' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}

				echo '
					<tr class="border-top border-dashed">
			            <td class="">'.$mdfo_particular.' '.$dfo_particular.''.$dfo_periodDate.'</td>
			            <td class="text-end" style="width:15%">'.number_format($dfo_totalDeduct,2).'</td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remaining Balance">
			            		<a href="javascript:void(0)" class="text-dark"
			            			id="balance*+*+*'.
			            			$pout_id.'*+*+*'.
			            			$dfo_id.'">
			            			'.number_format($totalbalance, 2).'
			            		</a>
			            	</div>
			            </td>
			            <td class="text-end" style="width:15%">
				            <div class="flex-shrink-0">
	                            <div class="hstack gap-1 float-end">
					            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Pass Contribution">
					            		<a href="javascript:void(0)" class="btn btn-primary btn-sm me-1"
					            			id="pass*+*+*'.
					            			$pout_id.'*+*+*'.
					            			$passcounter.'*+*+*'.
					            			$totalbalance.'*+*+*'.
					            			$pout_deducted.'">
					            			<i class="ri-reply-line align-bottom"></i>
					            		</a>
					            	</div>
					            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Deduct Contribution">
					            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
					            			id="deduct*+*+*'.
					            			$pout_id.'*+*+*'.
					            			$deductcounter.'*+*+*'.
					            			$totalbalance.'*+*+*'.
					            			$pout_deducted.'">
					            			<i class="ri-subtract-line align-bottom"></i>
					            		</a>
						           	</div>
					            </div>
				           </div>
			           	</td>
			            <td class="text-end" style="width:20%">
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

		$q_dforout 	= "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE dfo.dfo_mdfoID=mdfo.mdfo_id 
					and dfo.dfo_EmpID='$EmpID' and dfo_status='ongoing' and dfo.dfo_startedDate<='$pcperiodEnd' and 
					mdfo.mdfo_category='forout' and mdfo.mdfo_privilege='hrpayroll' order by dfo.dfo_periodDate desc";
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
					$mdfo_particular = strtoupper(htmlspecialchars_decode($d_mdeductionio['mdfo_particular'], ENT_QUOTES)).',';
				}

				$passcounter 		= 0;
				$deductcounter 		= 0;

				$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id'";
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

				if($pout_category === "deduct"){
					$bagdecolor 		= "danger";
					$deductcounter 		= $deductcounter + 1;
					$totaldeductforout 	= $totaldeductforout + $pout_deducted;
				}else{
					$bagdecolor 		= "primary";
					$passcounter 		= $passcounter + 1;
				}

                if($pout_id == 0){

					$pout_serial 	= 'pout'.substr(uniqid(), 5, 8);
					$q_inpout 	= "INSERT INTO payroll_deductionsinout VALUES(null,'$pout_serial','$EmpID','$dfo_id','','$pout_periodPayroll',
								'$periodMonth','$periodYear','$resperiondstart','$resperiondend','$dfo_totalDeduct','$pout_deducted',
								'$totalbalance','$pout_category','$createdBy','$createdAt','$createdBy','$createdAt')";
					$r_inpout 	= mysqli_query($conhris,$q_inpout) or die(mysql_error());
					$pout_id 	= mysqli_insert_id($conhris);
					$arnumber 	= strtoupper('AR'.substr(uniqid(), 5, 8)).'-'.$pout_id;

					$q_otpout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id'";
					$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
					$d_otpout 	= mysqli_fetch_row($r_otpout);
					$totalbalance 	= $dfo_totalAmount - $d_otpout[0];

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_arnumber='$arnumber', pout_balance='$totalbalance' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}else{

					$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_deducted='$pout_deducted', pout_balance='$totalbalance', 
								pout_modifiedBy='$createdBy', pout_modifiedAt='$createdAt' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

				}

				echo '
					<tr class="border-top border-dashed">
			            <td class="">'.$mdfo_particular.' '.$dfo_particular.'</td>
			            <td class="text-end" style="width:15%">'.number_format($dfo_totalDeduct,2).'</td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remaining Balance">
			            		<a href="javascript:void(0)" class="text-dark"
			            			id="balance*+*+*'.
			            			$pout_id.'*+*+*'.
			            			$dfo_id.'">
			            			'.number_format($totalbalance, 2).'
			            		</a>
			            	</div>
			            </td>
			            <td class="text-end" style="width:15%">
				            <div class="flex-shrink-0">
	                            <div class="hstack gap-1 float-end">
					            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Pass Contribution">
					            		<a href="javascript:void(0)" class="btn btn-primary btn-sm me-1"
					            			id="pass*+*+*'.
					            			$pout_id.'*+*+*'.
					            			$passcounter.'*+*+*'.
					            			$totalbalance.'*+*+*'.
					            			$pout_deducted.'">
					            			<i class="ri-reply-line align-bottom"></i>
					            		</a>
					            	</div>
					            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Deduct Contribution">
					            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
					            			id="deduct*+*+*'.
					            			$pout_id.'*+*+*'.
					            			$deductcounter.'*+*+*'.
					            			$totalbalance.'*+*+*'.
					            			$pout_deducted.'">
					            			<i class="ri-subtract-line align-bottom"></i>
					            		</a>
						           	</div>
					            </div>
				           </div>
			           	</td>
			            <td class="text-end" style="width:20%">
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

		if($lateremaining < 0){
			$tdtrt_remarks = "close";
		}else{
			$tdtrt_remarks = "open";
		}

		$q_upttardiness = "UPDATE timekeepingdtr_tardiness SET tdtrt_remaining='$lateremaining', tdtrt_remarks='$tdtrt_remarks' 
						WHERE tdtrt_EmpID='$prs_EmpID' and tdtrt_periodYear='$prs_payrollYear' and tdtrt_periodMonth='$prs_payrollMonth'";
		$r_upttardiness = mysqli_query($conhris,$q_upttardiness) or die(mysql_error());

		if($prs_id == 0){

			$q_prsummarycnt = "SELECT COUNT(*) FROM payroll_summary WHERE prs_EmpID='$prs_EmpID' and prs_payrollStart='$prs_payrollStart' 
							and prs_payrollEnd='$prs_payrollEnd'"; 
			$r_prsummarycnt = mysqli_query($conhris,$q_prsummarycnt) or die(mysql_error());
			$d_prsummarycnt = mysqli_fetch_row($r_prsummarycnt);

			if($d_prsummarycnt[0] == 0){
				$q_inprsummary 	= "INSERT INTO payroll_summary VALUES(null,'$prs_serial','$prs_EmpID','$prs_compID',$prs_branchID,
								'$prs_payrollDate','$prs_payrollMonth','$prs_payrollYear','$prs_payrollStart','$prs_payrollEnd',
								'$prs_totalbasic','$prs_totallate','$prs_payroll','$prs_grosspay','$prs_tcontribution','$prs_tgovtloan',
								'$prs_indeduction','$prs_fodeduction','$prs_netpay','closed','$createdBy','$createdAt','$createdBy',
								'$createdAt')";
				$r_inprsummary 	= mysqli_query($conhris,$q_inprsummary) or die(mysql_error());
				echo "success";
			}else{
				echo "duplicate";
			}

		}else{

			$q_upprsummary 	= "UPDATE payroll_summary SET prs_deductlate='$prs_payroll', prs_totallate='$prs_totallate', 
							prs_totalbasic='$prs_totalbasic', prs_grosspay='$prs_grosspay', prs_tcontribution='$prs_tcontribution', 
							prs_tgovtloan='$prs_tgovtloan', prs_indeduction='$prs_indeduction', prs_fodeduction='$prs_fodeduction', 
							prs_netpay='$prs_netpay', prs_status='closed', prs_modifiedBy='$createdBy', prs_modifiedAt='$createdAt' 
							WHERE prs_id='$prs_id'";
			$r_upprsummary 	= mysqli_query($conhris,$q_upprsummary) or die(mysql_error());
			echo "altered";

		}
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

					$tk_remarks = $d_tcurrent['tk_remarks'];
					if($d_tcurrent['tk_status'] === 'active'){
						$numberofattlog = $numberofattlog + 1;
						$tablecolor 	= "success";
					}else{
						$inactiveattlog = $inactiveattlog + 1;
						$tablecolor 	= "danger";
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
						                    	<i class="ri-article-line align-bottom"></i> Tracking
						                    </a>
						                </div>
						            </td>
						        </tr>
							';
						}else if($tk_remarks === 'noinout'){
							echo '
								<tr class="table-warning">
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

						echo '
							<tr class="table-'.$tablecolor.'">
					            <td class="text-center"><i class="ri-delete-bin-2-line text-danger align-bottom"></i></td>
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

		if($tnio_id == 0){

			$periodYear 	= date("Y", strtotime($_POST["noinoutDate"]));
			$q_tnoinoutcnt 	= "SELECT COUNT(*) FROM timekeepingdtr_noinout WHERE tnio_EmpID='$tnio_EmpID' and tnio_periodDate='$tnio_periodDate' 
							and tnio_periodTime='$tnio_periodTime' and tnio_mtnioID='$tnio_mtnioID'";
			$r_tnoinoutcnt 	= mysqli_query($conhris,$q_tnoinoutcnt) or die(mysql_error());
			$d_tnoinoutcnt	= mysqli_fetch_row($r_tnoinoutcnt);
			$tnoinoutcount	= $d_tnoinoutcnt[0];

			if($tnoinoutcount == 0){

				$q_intnoinout 	= "INSERT INTO timekeepingdtr_noinout VALUES(null,'$tnio_serial','$tnio_EmpID','$periodYear','$tnio_periodDate',
								'$tnio_periodTime','$tnio_remark','$tnio_mtnioID','$tnio_penalty','unpaid','$createdBy','$createdAt',
								'$createdBy','$createdAt')";
				$r_intnoinout 	= mysqli_query($conhris,$q_intnoinout) or die(mysql_error());
				$tk_linkid 		= mysqli_insert_id($conhris);

		        $inoutserial 	= 'io'.substr(uniqid(), 5, 8);
		        $q_intcurrent  	= "INSERT INTO timekeepingcurrent VALUES(null,'$inoutserial','$tnio_EmpID','888','$tnio_periodDate',
		        				'$tnio_periodTime','$tk_linkid','noinout','active','$createdBy','$createdAt','$createdBy','$createdAt')";
		        $r_intcurrent 	= mysqli_query($conhris,$q_intcurrent) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uptnoinout  	= "UPDATE timekeepingdtr_noinout SET tnio_periodTime='$tnio_periodTime', tnio_remark='$tnio_remark', 
							tnio_periodYear='$periodYear', tnio_mtnioID='$tnio_mtnioID', tnio_penalty='$tnio_penalty' WHERE tnio_id='$tnio_id'";
			$r_uptnoinout 	= mysqli_query($conhris,$q_uptnoinout) or die(mysql_error());

			$q_uptcurrent 	= "UPDATE timekeepingcurrent SET tk_time='$tnio_periodTime' WHERE tk_linkid='$tnio_id' and tk_emp_id='$tnio_EmpID' 
							and tk_remarks='noinout'";
			$r_uptcurrent 	= mysqli_query($conhris,$q_uptcurrent) or die(mysql_error());
			echo "altered";
		}

	}


	if($master_key === 'modalnologinandoutdeletionconfirm'){

		$tk_id 		= $_POST["tk_id"];
		$tnio_id 	= $_POST["tnio_id"];
		$tk_date 	= $_POST["tk_date"];
		$tk_time 	= $_POST["tk_time"];
		$q_deltcurrent 	= "DELETE FROM timekeepingcurrent WHERE tk_id='$tk_id' and tk_remarks='noinout'";
		$r_deltcurrent 	= mysqli_query($conhris,$q_deltcurrent) or die(mysql_error());
		$q_deltnoinout 	= "DELETE FROM timekeepingdtr_noinout WHERE tnio_id='$tnio_id'";
		$r_deltnoinout 	= mysqli_query($conhris,$q_deltnoinout) or die(mysql_error());
		echo "Successfully Deleted!";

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

		$q_ttardinesscnt 	= "SELECT COUNT(*) FROM timekeepingtardiness WHERE late_timestart='$late_timestart' and late_timesend='$late_timesend' 
							and late_periodDate='$late_periodDate' and late_EmpID='$EmpID' and late_minutes='$late_minutes'";
		$r_ttardinesscnt 	= mysqli_query($conhris,$q_ttardinesscnt) or die(mysql_error());
		$d_ttardinesscnt	= mysqli_fetch_row($r_ttardinesscnt);
		$ttardinesscount	= $d_ttardinesscnt[0];
		if($ttardinesscount == 1){
			echo "duplicate";
		}else{
			$late_serial 	= 'late'.substr(uniqid(), 5, 8);
			$q_inttardiness = "INSERT INTO timekeepingtardiness VALUES(null,'$late_serial','$EmpID','$late_periodYear','$late_periodDate',
							'$late_timestart','$late_timesend','$late_minutes','$createdBy','$createdAt')";
			$r_inttardiness = mysqli_query($conhris,$q_inttardiness) or die(mysql_error());
			echo "success";
		}

	}





	if($master_key === 'modalremovelateconfirmation'){

		$late_id 		= $_POST["late_id"];
		$q_deltardiness = "DELETE FROM timekeepingtardiness WHERE late_id='$late_id'";
		$r_deltardiness = mysqli_query($conhris,$q_deltardiness) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>