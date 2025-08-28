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
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$tkEmployeeID 		= $_SESSION['tkEmployeeID'];
	$tkEmployeeAppID 	= $_SESSION['tkEmployeeAppID'];
	$EmployeePeriodCover 	= $_SESSION['EmployeePeriodCover'];
	$EmployeePCTemp 	= explode(" • ",$EmployeePeriodCover);
	$PeriodCoverStart 	= date('Y-m-d', strtotime($EmployeePCTemp[0]));
	$PeriodCoverEnd 	= date('Y-m-d', strtotime($EmployeePCTemp[1]));


	if($master_key === 'EmployeePeriodCover'){

		echo $PeriodCoverStart.'*+*+*'.$PeriodCoverEnd;
		
	}

	if($master_key === 'EmployeeAttlogSummary'){

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentstatus as emps WHERE me.EmpID='$tkEmployeeID' and me.me_empsID=emps.emps_id";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$emps_mesID 	= $d_employee['emps_mesID'];
				$emps_periodDate = strtoupper(date("Y-M-d", strtotime($d_employee['emps_periodDate'])));
				$q_mempStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
				$r_mempStatus 	= mysqli_query($conhris,$q_mempStatus) or die(mysql_error());
				$f_mempStatus 	= mysqli_num_rows($r_mempStatus);
				if($f_mempStatus > 0 ){
					while($f_mempStatus = mysqli_fetch_assoc($r_mempStatus)) {
						$mes_id = $f_mempStatus['mes_id'];
						if($mes_id == 1 || $mes_id == 21){
							$getmempStatus 	= "<span class='badge bg-success'>".
											$f_mempStatus['mes_particular']."</span>";
							$mes_particular = $f_mempStatus['mes_particular'];
						}else{
							$getmempStatus 	= "<span class='badge bg-danger'>".
											$f_mempStatus['mes_particular']."</span>";
							$mes_particular = $f_mempStatus['mes_particular'];
						}
			    	}
				}else{

					$getmempStatus 	= "Unknown";
					$mes_particular = "Unknown";

				}

				$getName = $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
				$getmempStatus = $getmempStatus.' • '.$emps_periodDate;
				
	    	}
		}else{
			$getName 		= "Unknown";
			$$getmempStatus = "Unknown";
		}

		// echo $PeriodCoverStart.'*+*+*'.$PeriodCoverEnd;

		echo '
			<thead>
                <tr>
                    <th class="text-center" colspan="6">'.strtoupper($getName).'</th>
                    <th class="text-center" colspan="5">'.$getmempStatus.'</th>
                </tr>
            </thead>
			<thead>
                <tr style="background-color: #eef0f7 !important;">
                    <th class="text-center" width="10%">DATE</th>
                    <th class="text-center" width="9%">IN</th>
                    <th class="text-center" width="9%">OUT</th>
                    <th class="text-center" width="9%">IN</th>
                    <th class="text-center" width="9%">OUT</th>
                    <th class="text-center" width="9%">IN</th>
                    <th class="text-center" width="9%">OUT</th>
                    <th class="text-center" width="9%">IN</th>
                    <th class="text-center" width="9%">OUT</th>
                    <th class="text-center" width="9%">IN</th>
                    <th class="text-center" width="9%">OUT</th>
                </tr>
            </thead>';

    	while (strtotime($PeriodCoverStart) <= strtotime($PeriodCoverEnd)) {

			$tnumberOfHours 	= 0;
			$attlogcount 		= 0;
			$currentdate    	= date("Y-m-d", strtotime($PeriodCoverStart));
			$currentmonthday    = strtoupper(date("M-d", strtotime($PeriodCoverStart)));
			$attlogstart 		= "";
			$attlogend 			= "";
			$sunattlogstart 	= "";
			$sunattlogend 		= "";
			$biofirst 			= "";
			$biolast 			= "";
			$biototal 			= "";

			$q_biocount = "SELECT count(*) FROM timekeepingcurrent WHERE tk_date='$currentdate' 
						and tk_emp_id='$tkEmployeeID' and tk_status='active' order by tk_time asc";
			$r_biocount = mysqli_query($conhris,$q_biocount) or die(mysql_error());
			$d_biocount = mysqli_fetch_row($r_biocount);
			$colspan 	= 10 - $d_biocount[0];

			echo '<tr>';
				echo '<td class="text-center">'.$currentmonthday.'</td>';

				$q_biometric 	= "SELECT * FROM timekeepingcurrent WHERE tk_date='$currentdate' 
								and tk_emp_id='$tkEmployeeID' and tk_status='active' 
								order by tk_time asc";
				$r_biometric 	= mysqli_query($conhris,$q_biometric) or die(mysql_error());
				$d_biometric 	= mysqli_num_rows($r_biometric);
				if($d_biometric > 0 ){
					while($d_biometric = mysqli_fetch_assoc($r_biometric)) {

						$tk_remarks 	= $d_biometric['tk_remarks'];
						$tk_linkid 		= $d_biometric['tk_linkid'];
						$attlogcount 	= $attlogcount + 1;
						$countlog 		= $attlogcount%2;
						$staticattlog 	= date('H:i', strtotime($d_biometric['tk_time']));
						$tnio_pTime 	= date('H:i:s', strtotime($d_biometric['tk_time']));

						echo '<td class="text-center" width="9%">
							'.strtoupper(date("h:i A", 
								strtotime($d_biometric['tk_time']))).'
						</td>';

					}
				}

				if($biofirst === "" || $biolast === ""){

					$biototal = 0;

				}else{

					$t1 = strtotime($biofirst);
					$t2 = strtotime($biolast);
					$biototal = floor(($t2 - $t1)/3600);   //$hours = 1.7

					if($biototal >= 8){
						$biototal = 8;
					}else if($biototal >= 6){
						$biototal = 6;
					}else if($biototal >= 4){
						$biototal = 4;
					}else if($biototal >= 2){
						$biototal = 2;
					}

				}

				$weekDay = date('w', strtotime($currentdate));

				$actParticular 	= "";
				$q_ttactivities = "SELECT * FROM timekeepingactivities WHERE ta_empID='$tkEmployeeID' and ta_approvedRemark='approved' 
								and ('".$currentdate."' BETWEEN ta_periodStart and ta_periodEnd) order by ta_periodStart desc";
				$r_ttactivities = mysqli_query($conhris,$q_ttactivities) or die(mysql_error());
				$d_ttactivities = mysqli_num_rows($r_ttactivities);
				if($d_ttactivities > 0 ){
					while($d_ttactivities = mysqli_fetch_assoc($r_ttactivities)) {

						$ta_mtkaCode 	= $d_ttactivities['ta_mtkaCode'];
						$ta_particular 	= $d_ttactivities['ta_particular'];
						$ta_periodDays 	= $d_ttactivities['ta_periodDays'];
						$actParticular 	= $actParticular.''.strtoupper($d_ttactivities['ta_mtkaCode']).', '.
										$d_ttactivities['ta_particular'].' ('.$ta_periodDays.')  • ';
			    	}
				}

				$q_ttoutime = "SELECT * FROM timekeepingoverundertime WHERE tou_empID='$tkEmployeeID' and tuo_approvedRemark='approved' 
							and ('".$currentdate."' BETWEEN tuo_periodStartDate and tuo_periodEndDate) order by tuo_periodStartDate asc";
				$r_ttoutime = mysqli_query($conhris,$q_ttoutime) or die(mysql_error());
				$d_ttoutime = mysqli_num_rows($r_ttoutime);
				if($d_ttoutime > 0 ){
					while($d_ttoutime = mysqli_fetch_assoc($r_ttoutime)) {

						$tuo_category 	= $d_ttoutime['tuo_category'];
						$tuo_particular = $d_ttoutime['tuo_particular'];
						$tuo_consume 	= $d_ttoutime['tuo_consume'];
						$actParticular 	= $actParticular.''.ucwords($d_ttoutime['tuo_category']).', '.
										$d_ttoutime['tuo_particular'].' '.date('h:iA', strtotime($d_ttoutime['tuo_periodStartTime'])).' - '.
										date('h:iA', strtotime($d_ttoutime['tuo_periodEndTime'])).' ('.$tuo_consume.')  • ';

			    	}
				}


				$q_tttracking 	= "SELECT * FROM timekeepingtracking WHERE tktr_empID='$tkEmployeeID' and tktr_approvedRemark='approved' and 
								tktr_periodDate='$currentdate' order by tktr_periodDate asc";
				$r_tttracking 	= mysqli_query($conhris,$q_tttracking) or die(mysql_error());
				$d_tttracking 	= mysqli_num_rows($r_tttracking);
				if($d_tttracking > 0 ){
					while($d_tttracking = mysqli_fetch_assoc($r_tttracking)) {

						$tktr_mtkthID 	= $d_tttracking['tktr_mtkthID'];
						if($tktr_mtkthID == 0){

							$mtkth_particular = "Unknown";

						}else{

							$q_mttheader = "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID'";
							$r_mttheader = mysqli_query($conhris,$q_mttheader) or die(mysql_error());
							$d_mttheader = mysqli_num_rows($r_mttheader);
							if($d_mttheader > 0 ){
								while($d_mttheader = mysqli_fetch_assoc($r_mttheader)) {
									$mtkth_particular 	= $d_mttheader['mtkth_particular'];
								}
							}else{
								$mtkth_particular = "Unknown";
							}

						}

						$actParticular = $actParticular.'TRACKING : '.$mtkth_particular.' '.$tktr_mtkthID.', '.$d_tttracking['tktr_particular'].' • ';

			    	}
				}

				if($colspan == 10){

					if($weekDay == 0){
						
						echo '
							<td class="text-end" colspan="'.$colspan.'">'.$actParticular.'
								<span class="badge badge-pill bg-success" data-key="t-hot">Sunday</span>
                            </td>
                        ';

    				}else{

    					echo '<td class="text-end" colspan="'.$colspan.'">'.$actParticular.'</td>';

    				}

				}else{

					if($weekDay == 0){

						echo '
							<td class="text-end" colspan="'.$colspan.'">'.$actParticular.'
								<span class="badge badge-pill bg-success" data-key="t-hot">Sunday</span>
                        	</td>
                        '; 

    				}else{

    					echo '<td class="text-end" colspan="'.$colspan.'">'.$actParticular.'</td>';

    				}

				}

			echo '</tr>';

			$PeriodCoverStart = date ("Y-m-d", strtotime("+1 day", strtotime($PeriodCoverStart)));

		}

		
	}


	include("conn_close.php");
	
 ?>