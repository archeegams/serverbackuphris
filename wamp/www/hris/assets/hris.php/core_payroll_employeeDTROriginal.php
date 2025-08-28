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

	if($master_key === 'showlistofmasterfiledtrsummary'){

		$EmpID 			= $_POST["EmpID"];
		$AppID 			= $_POST["AppID"];
		$BranchName 	= $_POST["BranchName"];
		$dtrdutyHours 	= $_POST["dtrdutyHours"];

		$idPeriodStart 	= date('Y-m-d', strtotime(date($_POST["resperiondstart"])));
		$idPeriodEnd 	= date('Y-m-d', strtotime(date($_POST["resperiondend"])));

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

		$q_tholidayscnt = "SELECT COUNT(*) FROM timekeepingholidays WHERE tthol_periodDate BETWEEN '$idPeriodStart' and '$idPeriodEnd'";
		$r_tholidayscnt = mysqli_query($conhris,$q_tholidayscnt) or die(mysql_error());
		$d_tholidayscnt = mysqli_fetch_row($r_tholidayscnt);

		$q_tundertime 	= "SELECT * FROM timekeepingdtr WHERE tdtr_EmpID='$EmpID' and tdtr_periodStart='$idPeriodStart' and tdtr_periodEnd='$idPeriodEnd'";
		$r_tundertime 	= mysqli_query($conhris,$q_tundertime) or die(mysql_error());
		$d_tundertime 	= mysqli_num_rows($r_tundertime);
		if($d_tundertime > 0 ){
			while($d_tundertime = mysqli_fetch_assoc($r_tundertime)) {
				
				$tdtr_summary 		= $d_tundertime['tdtr_summary'];
				$tdtr_dutyhours 	= $d_tundertime['tdtr_dutyhours'];
				$tdtr_dutyamount 	= $d_tundertime['tdtr_dutyamount'];

				$tdtr_workingdays 	= $d_tundertime['tdtr_workingdays'];
				$tdtr_amortization 	= $d_tundertime['tdtr_amortization'];
				
				$tdtr_blankdays 	= $d_tundertime['tdtr_blankdays'];

				$tdtr_sunday 		= $d_tundertime['tdtr_sunday'];	

				$tdtr_holiday 		= $d_tundertime['tdtr_holiday'];
				$tdtr_absent 		= $d_tundertime['tdtr_absent'];
				$tdtr_suspension 	= $d_tundertime['tdtr_suspension'];
				$tdtr_tardiness 	= $d_tundertime['tdtr_tardiness'];
				$tdtr_overtime 		= $d_tundertime['tdtr_overtime'];
				$tdtr_undertime 	= $d_tundertime['tdtr_undertime'];
				$tdtr_prorate 		= $d_tundertime['tdtr_prorate'];
				$tdtr_createdBy 	= $d_tundertime['tdtr_createdBy'];

				if($ratetype === "Daily Rate"){

					$workdays 		= $tdtr_dutyhours / 8;
					$times 			= "x";
					$rateamount 	= $tdtr_dutyamount;
					$workdays 		= number_format($workdays,2);
					$rateperday 	= round($tdtr_amortization / $tdtr_workingdays, 2);
					$ratepermonth 	= round(($rateperday * 313) / 12, 2);
					$salarypertday 	= number_format($rateperday,2);
					$salarybases 	= 'Monthly : '.number_format($ratepermonth, 2);
					$ratehourly 	= round($rateperday / 8, 2);
					// $salarypertday 	= number_format($tdtr_dutyamount/$workdays,2);

				}else if($ratetype === "Package Rate"){

					$workdays 		= "";
					$times 			= "/month";
					$rateamount 	= $ratebasic/2;
					$ratepermonth 	= $tdtr_amortization * 2;
					$rateperday 	= round(($ratepermonth / 313) * 12, 2);
					$salarypertday 	= number_format($ratepermonth,2);
					// $salarypertday 	= number_format($ratebasic,2);

					$salarybases 	= 'Daily : '.number_format($rateperday, 2);
					$ratehourly 	= round($rateperday / 8, 2);

				}else if($ratetype === "Hourly Rate"){
					
					$times 			= "x";
					$rateamount 	= number_format($tdtr_dutyamount,2);
					$rateperday 	= 0;
					$ratepermonth 	= 0;
					$salarybases 	= 'Hourly : '.number_format($rateamount, 2);

				}

				if($tdtr_dutyhours != 0){

					echo '
						<tr class="table-primary">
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
					
				}else{

					echo '
						<tr class="table-primary">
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

				if($tdtr_holiday != 0){

					echo '
						<tr class="border-top border-dashed">
	                        <td>
	                            <div class="d-flex gap-2 align-items-center">
                                    <div class="flex-shrink-0">
                                        <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle" />
                                    </div>
                                    <div class="flex-grow-1">
                                        HOLIDAY
                                    </div>
                                </div>
	                        </td> 
	                        <td class="click text-end">
	                            640
	                        </td>
	                        <td class="pageviews text-end">
	                            '.$tdtr_holiday.'
	                        </td>
	                    </tr>
					';

					// $totalgrosspay = $totalgrosspay + $rateamount;
					
				}


				// if($tdtr_dutyamount != 0){

				// 	echo '
				// 		<tr class="border-top border-bottom border-dashed">
	            //             <td>
	            //                 <div class="d-flex gap-2 align-items-center">
                //                     <div class="flex-shrink-0">
                //                         <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle" />
                //                     </div>
                //                     <div class="flex-grow-1">
                //                         AMOUNT
                //                     </div>
                //                 </div>
	            //             </td>
	            //             <td class="click text-center">
	            //                 640
	            //             </td>
	            //             <td class="pageviews text-center">
	            //                 '.$tdtr_dutyamount.'
	            //             </td>
	            //         </tr>
				// 	';
					
				// }

				// if($tdtr_amortization != 0){

				// 	echo '
				// 		<tr class="border-top border-dashed">
	            //             <td>
	            //                 <div class="d-flex gap-2 align-items-center">
                //                     <div class="flex-shrink-0">
                //                         <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle" />
                //                     </div>
                //                     <div class="flex-grow-1">
                //                         AMORTIZATION
                //                     </div>
                //                 </div>
	            //             </td> 
	            //             <td class="click text-center">
	            //                 640
	            //             </td>
	            //             <td class="pageviews text-center">
	            //                 '.$tdtr_amortization.'
	            //             </td>
	            //         </tr>
				// 	';
					
				// }

				if($tdtr_sunday != 0){

					$q_tsunday 	= "SELECT DISTINCT(tdtrs_salary) as dailyrate FROM timekeepingdtr_sunday WHERE tdtrs_EmpID='$EmpID' and 
									tdtrs_periodDate BETWEEN '$idPeriodStart' and '$idPeriodEnd'";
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

							// if($sdayhours <= 1){
							// 	$sundayhours = "Hr";
							// }else{
							// 	$sundayhours = "Hrs";
							// }

							echo '
								<tr class="table-success">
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
			                            '.$sdayhours.'
			                        </td>
			                        <td class="text-end">
			                           '.number_format($sdayamount,2).'
			                        </td>
			                    </tr>
							';

						}
					}
					
				}

				if($tdtr_prorate != 0){

					echo '
						<tr class="border-top border-dashed">
	                        <td>
	                            <div class="d-flex gap-2 align-items-center">
                                    <div class="flex-shrink-0">
                                        <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle" />
                                    </div>
                                    <div class="flex-grow-1">
                                        PRORATE
                                    </div>
                                </div>
	                        </td> 
	                        <td class="click text-end">
	                            640
	                        </td>
	                        <td class="pageviews text-end">
	                            '.$tdtr_prorate.'
	                        </td>
	                    </tr>
					';
					
				}

				if($tdtr_overtime != 0){

					echo '
						<tr class="border-top border-dashed">
	                        <td>
	                            <div class="d-flex gap-2 align-items-center">
                                    <div class="flex-shrink-0">
                                        <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle" />
                                    </div>
                                    <div class="flex-grow-1">
                                        OVERTIME
                                    </div>
                                </div>
	                        </td>
	                        <td class="click text-end">
	                            640
	                        </td>
	                        <td class="pageviews text-end">
	                            '.$tdtr_overtime.'
	                        </td>
	                    </tr>
					';

					// $totalgrosspay 	= $totalgrosspay + $sdayamount;
					
				}

				if($tdtr_undertime != 0){

					$totalundertime = $ratehourly * $tdtr_undertime;
					// if($tdtr_undertime <= 1){
					// 	$udertimehours = "Hr";
					// }else{
					// 	$udertimehours = "Hrs";
					// }
					echo '
						<tr class="table-danger">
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
	                            '.$tdtr_undertime.'
	                        </td>
	                        <td class="text-end">
	                            '.number_format($totalundertime,2).'
	                        </td>
	                    </tr>
					';
					$totalgrosspay = $totalgrosspay + $totalundertime;
					
				}

				if($tdtr_absent != 0){

					$totalabsent = $tdtr_absent * $rateperday;

					if($ratetype === "Package Rate"){

						$totalgrosspay 	= $totalgrosspay - $rateperday;

					}

					echo '
						<tr class="table-danger">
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
	                            '.$tdtr_absent.'
	                        </td>
	                        <td class="text-end">
	                            '.number_format($totalabsent,2).'
	                        </td>
	                    </tr>
					';
					
				}

				if($tdtr_suspension != 0){

					$totalsuspense = $tdtr_suspension * $rateperday;

					if($ratetype === "Package Rate"){

						$totalgrosspay 	= $totalgrosspay - $totalsuspense;

					}

					echo '
						<tr class="table-danger">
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
	                            '.$tdtr_suspension.'
	                        </td>
	                        <td class="text-end">
	                            '.number_format($totalsuspense,2).'
	                        </td>
	                    </tr>
					';

				}

				if($tdtr_tardiness != 0){

					$penaltyperminute 	= 15;
					$totallatenumber 	= 0;
					$totallatepenalty 	= 0;
					$totallateremaining = 0;
					$tdtrt_periodYear 	= date('Y', strtotime(date($_POST["resperiondstart"])));
					$tdtrt_periodMonth 	= date('m', strtotime(date($_POST["resperiondstart"])));

					$q_ttardiness 	= "SELECT * FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and tdtrt_periodYear='$tdtrt_periodYear' 
									and tdtrt_periodMonth='$tdtrt_periodMonth' and tdtrt_remarks='open'";
					$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
					$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
					if($d_ttardiness > 0 ){
						while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
							$tdtrt_remaining 	= $d_ttardiness['tdtrt_remaining'];
						}
					}else{
						$tdtrt_remaining 	= 0;
					}

					if($tdtrt_remaining == 0){
						$totallateremaining = $totallateremaining - $tdtr_tardiness;
					}else{
						$totallateremaining = $tdtrt_remaining - $tdtr_tardiness;
					}

					if($totallateremaining < 0){
						$totallatenumber 	= $totallateremaining * -1;
						$tablecolor 		= "danger";
						$lateexcess 		= 'excess* '.$totallatenumber;
					}else{
						$totallatenumber 	= 0;
						$tablecolor 		= "success";
						$lateexcess 		= $tdtr_tardiness;
					}

					// $tdtrt_remaining 	= $dtrlallowance - $tdtr_tardiness;
					// if($tdtrt_remaining < 0){
					// 	$tdtrt_remarks = "close";
					// }else{
					// 	$tdtrt_remarks = "open";
					// }
					// $q_upttardiness = "UPDATE timekeepingdtr_tardiness SET tdtrt_remaining='$tdtrt_remaining', tdtrt_remarks='$tdtrt_remarks' 
					// 				WHERE tdtrt_EmpID='$tdtr_EmpID' and tdtrt_periodYear='$tdtrt_periodYear' and tdtrt_periodMonth='$tdtrt_periodMonth'";
					// $r_upttardiness = mysqli_query($conhris,$q_upttardiness) or die(mysql_error());

					$totallatepenalty = $penaltyperminute * $totallatenumber;
					echo '
						<tr class="table-'.$tablecolor.'">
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
	                           '.number_format($totallatepenalty,2).'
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
							$late_periodDate 	= date('M d', strtotime($d_sttardiness['lateperioddate']));
							$late_notation 		= $late_notation.''.$late_periodDate.', ';
						}
					}else{
						$late_notation 	= "err";
					}

					echo '
						<tr class="table-primary">
	                        <td colspan="5" class="text-end">
	                            T-SUMMARY : '.strtoupper($late_notation).'
	                        </td>
	                    </tr>
					';

					
				}

				if($tdtr_blankdays != 0){

					$totalblankDays = $tdtr_blankdays * $rateperday;

					if($ratetype === "Package Rate"){

						$totalgrosspay 	= $totalgrosspay - $totalblankDays;

					}

					echo '
						<tr class="table-primary">
	                        <td>
	                            BLANK
	                        </td> 
	                        <td class="text-end" style="width:15%">
	                            '.number_format($rateperday,2).'
	                        </td>
	                        <td class="text-end" style="width:15%">
	                            x
	                        </td>
	                        <td class="text-end" style="width:15%">
	                            '.$tdtr_blankdays.'
	                        </td>
	                        <td class="text-end" style="width:20%">
	                            '.number_format($totalblankDays,2).'
	                        </td>
	                    </tr>
					';

					
				}

				echo '
					<tr class="table-success">
						<td>
                            GROSS PAY
                        </td> 
                        <td colspan="4" class="text-end">
                            '.number_format($totalgrosspay,2).'
                        </td>
                    </tr>
				';
				
				echo '*+*+*'.
				$tdtr_summary.'*+*+*'.
				$salarybases.'*+*+*'.
				round($totalgrosspay, 2).'*+*+*'.
				number_format($ratepermonth, 2).'*+*+*'.
				round($ratepermonth, 2).'*+*+*';

			}
		}


	}



	if($master_key === 'showlistofmasterfilegoverment'){

		$EmpID 				= $_POST["EmpID"];
		$insalarypermonth 	= round($_POST["insalarypermonth"], 2);
		$insalarygrosstotal = round($_POST["insalarygrosstotal"], 2);
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$resperiondday 		= date('d', strtotime($_POST["resperiondend"]));
		$currentday 		= date('d');
		$periodYear 		= date('Y', strtotime($_POST["resperiondend"]));
		$periodMonth 		= date('m', strtotime($_POST["resperiondend"]));
		$totalcontribution 	= 0;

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
							
							$q_pmphilhealth = "SELECT * FROM payrollmasterledger_philhealth WHERE '$insalarypermonth' BETWEEN 
											pmphl_amountStart and pmphl_amountTo";
							$r_pmphilhealth = mysqli_query($conhris,$q_pmphilhealth) or die(mysql_error());
							$d_pmphilhealth = mysqli_num_rows($r_pmphilhealth);
							if($d_pmphilhealth > 0 ){
								while($d_pmphilhealth = mysqli_fetch_assoc($r_pmphilhealth)) {
									$pmphl_salarycreditTotal 	= $d_pmphilhealth['pmphl_salarycreditTotal'];
									$pmphl_employeeTotal 		= $d_pmphilhealth['pmphl_employeeTotal'];
									$pmphl_employerTotal 		= $d_pmphilhealth['pmphl_employerTotal'];

									if($pmphl_salarycreditTotal >= 15000){
										$pyc_amount = $pmphl_employerTotal;
									}else{
										$pyc_amount = $pmphl_employeeTotal;
									}
								}
							}else{
								$pyc_amount = 0;
							}
						}

						$q_pycontribute = "SELECT * FROM payrollcontributions WHERE pyc_EmpID='$EmpID' and pyc_mgovID='$mgov_id' and 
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
						}else{
							$bagdecolor 		= "primary";
							$passcounter 		= $passcounter + 1;
						}

	                    if($pyc_id == 0){
							$pyc_serial 	= 'pyc'.substr(uniqid(), 5, 8);
							$q_inpycontrib 	= "INSERT INTO payrollcontributions VALUES(null,'$pyc_serial','$EmpID','$periodMonth','$periodYear',
											'$resperiondstart','$resperiondend','$mgov_id','$pyc_amount','$pyc_category','$createdBy',
											'$createdAt','$createdBy','$createdAt')";
							$r_inpycontrib 	= mysqli_query($conhris,$q_inpycontrib) or die(mysql_error());
							$pyc_id 		= mysqli_insert_id($conhris);
						}else{
							$q_uppycontrib  = "UPDATE payrollcontributions SET pyc_amount='$pyc_amount', pyc_modifiedBy='$createdBy', 
											pyc_modifiedAt='$createdAt' WHERE pyc_id='$pyc_id'";
							$r_uppycontrib 	= mysqli_query($conhris,$q_uppycontrib) or die(mysql_error());
						}

						echo '
							<tr class="table-primary">
					            <td class="">'.$mgov_particular.' ('.$mgov_code.')</td>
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
					            <td class="text-end" style="width:20%">
					            	<a href="javascript:void(0)" class="btn btn-'.$bagdecolor.' btn-sm">'.number_format($pyc_amount,2).'</a>
					            </td>
					            
					        </tr>
						';

						
					}
				}else{

					if($mgov_day != 15){
						if($mgov_code === "SSS"){

							$q_pmlsss   = "SELECT pmsss_employeeTotal FROM payrollmasterledger_sss WHERE '$insalarypermonth' BETWEEN 
										pmsss_amountStart and pmsss_amountTo"; 
		                    $r_pmlsss   = mysqli_query($conhris,$q_pmlsss) or die(mysql_error());
		                    $d_pmlsss   = mysqli_fetch_row($r_pmlsss);
		                    $pyc_amount = $d_pmlsss[0];

							$q_pycontribute = "SELECT * FROM payrollcontributions WHERE pyc_EmpID='$EmpID' and pyc_mgovID='$mgov_id' and 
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
							}else{
								$bagdecolor 		= "primary";
								$passcounter 		= $passcounter + 1;
							}

		                    if($pyc_id == 0){
								$pyc_serial 	= 'pyc'.substr(uniqid(), 5, 8);
								$q_inpycontrib 	= "INSERT INTO payrollcontributions VALUES(null,'$pyc_serial','$EmpID','$periodMonth','$periodYear',
												'$resperiondstart','$resperiondend','$mgov_id','$pyc_amount','$pyc_category','$createdBy',
												'$createdAt','$createdBy','$createdAt')";
								$r_inpycontrib 	= mysqli_query($conhris,$q_inpycontrib) or die(mysql_error());
								$pyc_id 		= mysqli_insert_id($conhris);
							}else{
								$q_uppycontrib  = "UPDATE payrollcontributions SET pyc_amount='$pyc_amount', pyc_modifiedBy='$createdBy', 
												pyc_modifiedAt='$createdAt' WHERE pyc_id='$pyc_id'";
								$r_uppycontrib 	= mysqli_query($conhris,$q_uppycontrib) or die(mysql_error());
							}

							echo '
								<tr class="table-primary">
						            <td class="">'.$mgov_particular.' ('.$mgov_code.')</td>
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
						            <td class="text-end" style="width:20%">
						            	<a href="javascript:void(0)" class="btn btn-'.$bagdecolor.' btn-sm">'.number_format($pyc_amount,2).'</a>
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

		echo '
			<tr class="table-danger">
	            <td class="">TOTAL CONTRIBUTION</td>
	            <td class="text-end" colspan="4">('.number_format($totalcontribution,2).')</td>
	        </tr>
		';

		echo '*#*#*'.
			$totalcontribution.'*#*#*'.
			number_format($getremainingsalary,2).'*#*#*'.
			$getremainingsalary;

	}


	if($master_key === 'modalcontributionconfirmationconfirmation'){

		$EmpID 			= $_POST["EmpID"];
		$pyc_id 		= $_POST["pyc_id"];
		$pyc_category 	= $_POST["pyc_category"];

		$q_uppycontrib  = "UPDATE payrollcontributions SET pyc_category='$pyc_category', pyc_modifiedBy='$createdBy', pyc_modifiedAt='$createdAt' 
						WHERE pyc_id='$pyc_id'";
		$r_uppycontrib 	= mysqli_query($conhris,$q_uppycontrib) or die(mysql_error());
		echo "altered";

	}


	if($master_key === 'showlistofmasterfilededuction'){

		$EmpID 				= $_POST["EmpID"];
		$insalary 			= $_POST["insalaryremaining"];
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$periodYear 		= date('Y', strtotime($_POST["resperiondend"]));
		$periodMonth 		= date('m', strtotime($_POST["resperiondend"]));
		$totaldeductforout 	= 0;
		$totalbalance 		= 0;

		$q_dforout 	= "SELECT * FROM deduction_forinout WHERE dfo_EmpID='$EmpID' and dfo_status='ongoing'";
		$r_dforout 	= mysqli_query($conhris,$q_dforout) or die(mysql_error());
		$d_dforout 	= mysqli_num_rows($r_dforout);
		if($d_dforout > 0 ){
			while($d_dforout = mysqli_fetch_assoc($r_dforout)) {

				$dfo_id 			= $d_dforout['dfo_id'];
				$dfo_mdfoID 		= $d_dforout['dfo_mdfoID'];
				$dfo_totalAmount 	= $d_dforout['dfo_totalAmount'];
				$dfo_particular 	= strtoupper($d_dforout['dfo_particular']);
				$dfo_totalDeduct 	= $d_dforout['dfo_totalDeduct'];
				$passcounter 		= 0;
				$deductcounter 		= 0;

				$q_pouttotal 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id'";
				$r_pouttotal 	= mysqli_query($conhris,$q_pouttotal) or die(mysql_error());
				$d_pouttotal 	= mysqli_fetch_row($r_pouttotal);
				$totalbalance 	= $dfo_totalAmount - $d_pouttotal[0];

				$q_mdeductout 	= "SELECT * FROM masterfile_deductionout WHERE mdfo_id='$dfo_mdfoID'";
				$r_mdeductout 	= mysqli_query($conhris,$q_mdeductout) or die(mysql_error());
				$d_mdeductout 	= mysqli_num_rows($r_mdeductout);
				if($d_mdeductout > 0 ){
					while($d_mdeductout = mysqli_fetch_assoc($r_mdeductout)) {
						$mdfo_particular = strtoupper(htmlspecialchars_decode($d_mdeductout['mdfo_particular'], ENT_QUOTES));
					}
				}else{
					$mdfo_particular = "ERROR";
				}

				$q_poutdeductions 	= "SELECT * FROM payroll_deductionsout WHERE pout_EmpID='$EmpID' and pout_dfoID='$dfo_id' and 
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
					$q_inpout 	= "INSERT INTO payroll_deductionsout VALUES(null,'$pout_serial','$EmpID','$dfo_id','','$periodMonth',
								'$periodYear','$resperiondstart','$resperiondend','$dfo_totalDeduct','$pout_deducted','$totalbalance',
								'$pout_category','$createdBy','$createdAt','$createdBy','$createdAt')";
					$r_inpout 	= mysqli_query($conhris,$q_inpout) or die(mysql_error());
					$pout_id 	= mysqli_insert_id($conhris);
					$arnumber 	= strtoupper('ARO'.date('Y-md')).'-'.$pout_id;
					$q_uppout  	= "UPDATE payroll_deductionsout SET pout_arnumber='$arnumber' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());
				}else{
					$q_uppout  	= "UPDATE payroll_deductionsout SET pout_deducted='$pout_deducted', pout_balance='$totalbalance', 
								pout_modifiedBy='$createdBy', pout_modifiedAt='$createdAt' WHERE pout_id='$pout_id'";
					$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());
				}

				echo '
					<tr class="table-primary">
			            <td class="">'.$mdfo_particular.' *'.$dfo_particular.'</td>
			            <td class="text-end" style="width:15%">'.number_format($dfo_totalDeduct,2).'</td>
			            <td class="text-end" style="width:15%">
			            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remaining Balance">
			            		<a href="javascript:void(0)" class="text-dark"
			            			id="balance*+*+*'.
			            			$dfo_id.'*+*+*'.
			            			$dfo_mdfoID.'">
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
					            			$dfo_id.'*+*+*'.
					            			$dfo_mdfoID.'">
					            			<i class="ri-reply-line align-bottom"></i>
					            		</a>
					            	</div>
					            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Deduct Contribution">
					            		<a href="javascript:void(0)" class="btn btn-danger btn-sm"
					            			id="deduct*+*+*'.
					            			$dfo_id.'*+*+*'.
					            			$dfo_mdfoID.'">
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

		echo '
			<tr class="table-danger">
	            <td class="">TOTAL</td>
	            <td class="text-end" colspan="4">('.number_format($totaldeductforout,2).')</td>
	        </tr>
		';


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


	if($master_key === 'modaldtrpostingconfirmation'){

		$tdtr_id 			= $_POST["tdtr_id"];
		$tdtr_EmpID 		= $_POST["EmpID"];
		$tdtr_summary 		= htmlspecialchars($_POST["tdtr_summary"], ENT_QUOTES);
		$tdtr_periodStart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$tdtr_periodEnd 	= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$tdtr_dutyhours 	= $_POST["tdtr_dutyhours"];
		$tdtr_dutyamount 	= $_POST["tdtr_dutyamount"];
		$tdtr_sunday 		= $_POST["tdtr_sunday"];
		$tdtr_holiday 		= $_POST["tdtr_holiday"];
		$tdtr_absent 		= $_POST["tdtr_absent"];
		$tdtr_tardiness 	= $_POST["tdtr_tardiness"];
		$tdtr_overtime 		= $_POST["tdtr_overtime"];
		$tdtr_undertime 	= $_POST["tdtr_undertime"];
		$tdtr_suspension 	= $_POST["tdtr_suspension"];
		$tdtr_prorate 		= $_POST["tdtr_prorate"];
		$tdtr_amortization 	= $_POST["tamortization"];
		$tdtr_serial 		= 'dtr'.substr(uniqid(), 5, 8);

		if($tdtr_id == 0){

			$q_attendancecnt 	= "SELECT COUNT(*) FROM timekeepingdtr WHERE tdtr_EmpID='$tdtr_EmpID' and tdtr_periodStart='$tdtr_periodStart' 
								and tdtr_periodEnd='$tdtr_periodEnd'"; 
			$r_attendancecnt 	= mysqli_query($conhris,$q_attendancecnt) or die(mysql_error());
			$d_attendancecnt 	= mysqli_fetch_row($r_attendancecnt);

			if($d_attendancecnt[0] == 0){
				$q_inattendance = "INSERT INTO timekeepingdtr VALUES(null,'$tdtr_serial','$tdtr_EmpID','$tdtr_summary','$periodYear',
								'$tdtr_periodStart','$tdtr_periodEnd','$tdtr_dutyhours','$tdtr_dutyamount','$tdtr_amortization','$tdtr_sunday',
								'$tdtr_holiday','$tdtr_absent','$tdtr_suspension','$tdtr_tardiness','$tdtr_overtime','$tdtr_undertime',
								'$tdtr_prorate','closed','$createdBy','$createdAt','$createdBy','$createdAt')";
				$r_inattendance = mysqli_query($conhris,$q_inattendance) or die(mysql_error());
				echo "success";
			}else{
				echo "duplicate";
			}

		}else{

			$q_upattendance = "UPDATE timekeepingdtr SET tdtr_summary='$tdtr_summary', tdtr_dutyhours='$tdtr_dutyhours', 
							tdtr_dutyamount='$tdtr_dutyamount', tdtr_amortization='$tdtr_amortization', tdtr_sunday='$tdtr_sunday', 
							tdtr_holiday='$tdtr_holiday', tdtr_absent='$tdtr_absent', tdtr_suspension='$tdtr_suspension', 
							tdtr_tardiness='$tdtr_tardiness', tdtr_overtime='$tdtr_overtime', tdtr_undertime='$tdtr_undertime', 
							tdtr_status='closed', tdtr_prorate='$tdtr_prorate', tdtr_modifiedBy='$createdBy', tdtr_modifiedAt='$createdAt' 
							WHERE tdtr_id='$tdtr_id'";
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


	include("conn_close.php");
	
 ?>