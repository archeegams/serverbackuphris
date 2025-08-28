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
	$EmpIDinactive 	= $_SESSION['EmpIDinactive'];
	$Startinactive 	= date('Y-m-d', strtotime($_SESSION['Startinactive']));
	$Endinactive 	= date('Y-m-d', strtotime($_SESSION['Endinactive']));
	$periodYear 	= date('Y', strtotime($_SESSION['Startinactive']));
	$perioddatabase = "timekeeping".$periodYear;


	if($master_key === 'EmployeePeriodCover'){

		echo strtoupper(date('M d, Y', strtotime($Startinactive))).'*+*+*'.strtoupper(date('M d, Y', strtotime($Endinactive)));
		
	}

	if($master_key === 'EmployeeAttlogSummary'){

		// $totalnumHours 	= 0;
		// $cntRecentAct 	= 0;

		// $numworkingdays 	= 0; //ok
		// $numworkinghrs 		= 0; //ok

		// $numofsunday 		= 0; //ok
		// $numofsundayhrs 	= 0; //ok

		// $numofworkonrd 		= 0; //ok
		// $numofworkonrdhrs 	= 0; //ok

		// $numofundertime 	= 0;
		// $numofundertimemins = 0;

		// $numofabsent 		= 0; //ok
		// $numofabsenthrs 	= 0; //ok

		// $numofreduction 	= 0; //ok
		// $numofreductionhrs 	= 0; //ok

		// $otherswithpay 		= 0; //ok
		// $otherswithpayhrs 	= 0; //ok

		// $otherswithoutpay 	= 0; //ok
		// $otherswithoutpayhrs = 0; //ok

		// $numofvacation 		= 0; //ok
		// $numofvacationhrs 	= 0; //ok

		// $numofsick 			= 0; //ok
		// $numofsickhrs 		= 0; //ok

		// $numoftardiness 	= 0; //ok
		// $numoftardinessmins = 0; //ok

		// $numofontrip 		= 0; //ok
		// $numofontriphrs 	= 0; //ok

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentstatus as emps WHERE me.EmpID='$EmpIDinactive' and me.me_empsID=emps.emps_id";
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

		// echo $Startinactive.'*+*+*'.$Endinactive;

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

    	while (strtotime($Startinactive) <= strtotime($Endinactive)) {

			$tnumberOfHours 	= 0;
			$attlogcount 		= 0;
			$currentdate    	= date("Y-m-d", strtotime($Startinactive));
			$currentmonthday    = strtoupper(date("M-d", strtotime($Startinactive)));
			$attlogstart 		= "";
			$attlogend 			= "";
			$sunattlogstart 	= "";
			$sunattlogend 		= "";
			$biofirst 			= "";
			$biolast 			= "";
			$biototal 			= "";

			$q_biocount = "SELECT count(*) FROM $perioddatabase WHERE tk_date='$currentdate' 
						and tk_emp_id='$EmpIDinactive' and tk_status='active' order by tk_time asc";
			$r_biocount = mysqli_query($conhris,$q_biocount) or die(mysql_error());
			$d_biocount = mysqli_fetch_row($r_biocount);
			$colspan 	= 10 - $d_biocount[0];

			echo '<tr>';
				echo '<td class="text-center">'.$currentmonthday.'</td>';

				$q_biometric 	= "SELECT * FROM $perioddatabase WHERE tk_date='$currentdate' 
								and tk_emp_id='$EmpIDinactive' and tk_status='active' 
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


				$echoActivities = "";
				$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_empID='$EmpIDinactive' 
								and ta_approvedRemark='approved' and hr_remark<>'cancelled' and 
								('".$currentdate."' BETWEEN ta_periodStart and ta_periodEnd) 
								order by ta_periodStart desc";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
				$d_activities 	= mysqli_num_rows($r_activities);
				if($d_activities > 0 ){
					while($d_activities = mysqli_fetch_assoc($r_activities)) {

						$ta_mtkaCode 	= $d_activities['ta_mtkaCode'];
						$ta_particular 	= $d_activities['ta_particular'];
						$ta_periodDays 	= $d_activities['ta_periodDays'];
						$echoActivities = $echoActivities.''.strtoupper($d_activities['ta_mtkaCode']).', '.
										$d_activities['ta_particular'].' ('.$ta_periodDays.')  • ';


			    	}
				}

				$q_actUOT 	= "SELECT * FROM timekeepingoverundertime WHERE tou_empID='$EmpIDinactive' and tuo_approvedRemark='approved' 
							and tuo_postedRemark<>'cancelled' and ('".$currentdate."' BETWEEN tuo_periodStartDate and tuo_periodEndDate) 
							order by tuo_periodStartDate asc";
				$r_actUOT 	= mysqli_query($conhris,$q_actUOT) or die(mysql_error());
				$d_actUOT 	= mysqli_num_rows($r_actUOT);
				if($d_actUOT > 0 ){
					while($d_actUOT = mysqli_fetch_assoc($r_actUOT)) {

						$tuo_category 	= $d_actUOT['tuo_category'];
						$tuo_particular = $d_actUOT['tuo_particular'];
						$tuo_consume 	= $d_actUOT['tuo_consume'];
						$echoActivities = $echoActivities.''.ucwords($d_actUOT['tuo_category']).', '.
										$d_actUOT['tuo_particular'].' '.date('h:iA', strtotime($d_actUOT['tuo_periodStartTime'])).' - '.
										date('h:iA', strtotime($d_actUOT['tuo_periodEndTime'])).' ('.$tuo_consume.')  • ';


			    	}
				}

				if($colspan == 10){

					if($weekDay == 0){
						
						echo '<td class="text-end" colspan="'.$colspan.'">
								'.$echoActivities.'
								<span class="badge badge-pill bg-success" data-key="t-hot">Sunday
								</span>
                            </td>';

    				}else{

    					echo '<td class="text-end" colspan="'.$colspan.'">'.$echoActivities.'</td>';

    				}

				}else{

					if($weekDay == 0){

						echo '<td class="text-end" colspan="'.$colspan.'">
								'.$echoActivities.'
								<span class="badge badge-pill bg-success" data-key="t-hot">Sunday</span>
                        	</td>'; 


    				}else{

    					echo '<td class="text-end" colspan="'.$colspan.'">
									'.$echoActivities.'
                                </td>';

    					
    				}

				}

				// echo '<td class="text-center">0</td>';

			echo '</tr>';

			$Startinactive = date ("Y-m-d", strtotime("+1 day", strtotime($Startinactive)));

		}

		
	}


	include("conn_close.php");
	
 ?>