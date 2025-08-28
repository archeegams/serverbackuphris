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

	$branchID 		= $_SESSION['tardinessbranchID'];
	$branchName 	= $_SESSION['tardinessbranchName'];
	$compID 		= $_SESSION['tardinesscompID'];
	$compName 		= $_SESSION['tardinesscompName'];
	$dateFirstDay 	= $_SESSION['tardinessdateFirstDay'];
	$dateLastDay 	= $_SESSION['tardinessdateLastDay'];
	$getYear 		= date('Y', strtotime($dateFirstDay));
	$getMonth 		= date('m', strtotime($dateFirstDay));

	if($master_key === 'showlistofmasterfiletardinessbranch'){

		$empcounter 	= 0;

		$q_ttardines 	= "SELECT DISTINCT(tt.late_EmpID) FROM timekeepingtardiness as tt, masterfile_employee as me WHERE tt.late_EmpID=me.EmpID 
						and tt.late_branchID='$branchID' and (tt.late_periodDate BETWEEN '$dateFirstDay' and '$dateLastDay') 
						order by me.LName asc, me.FName asc";
		$r_ttardines 	= mysqli_query($conhris,$q_ttardines) or die(mysql_error());
		$d_ttardines 	= mysqli_num_rows($r_ttardines);
		if($d_ttardines > 0 ){
			while($d_ttardines = mysqli_fetch_assoc($r_ttardines)) {

				$EmpID 		= $d_ttardines['late_EmpID'];
				$empcounter = $empcounter + 1;
				$tardinessExcess = 0;
				$q_allttardiness = "SELECT * FROM timekeepingdtr_tardiness WHERE tdtrt_periodYear='$getYear' and tdtrt_periodMonth='$getMonth' 
								and tdtrt_EmpID='$EmpID'";
				$r_allttardiness = mysqli_query($conhris,$q_allttardiness) or die(mysql_error());
				$d_allttardiness = mysqli_num_rows($r_allttardiness);
				if($d_allttardiness > 0 ){
					while($d_allttardiness = mysqli_fetch_assoc($r_allttardiness)) {
						$tardinessAllowance = $d_allttardiness['tdtrt_allowance'];
					}
				}else{
					$tardinessAllowance = 0;
				}

				$q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$EmpID'";
				$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
				$d_memployee = mysqli_num_rows($r_memployee);
				if($d_memployee > 0 ){
					while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

						if($d_memployee['MName'] === ""){
							$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
						}else{
							$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
						}
						$employeeName 	= str_replace("-", " - ", $employeeName);
					    $employeeName 	= str_replace(" - ", "-", $employeeName);

						if($d_memployee['CallSign'] === '*'){
							$CallSign 	= '';
						}else{
							$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
						}
						
						$employeeName 	= $employeeName.''.$CallSign;
					}
				}else{
					$employeeName 	= "Unknown";
				}
				$listoftardiness = "";
				$totaltardiness = 0;
				$q_dttardiness 	= "SELECT * FROM timekeepingtardiness WHERE late_EmpID='$EmpID' and 
								(late_periodDate BETWEEN '$dateFirstDay' and '$dateLastDay') order by late_periodDate asc";
				$r_dttardiness 	= mysqli_query($conhris,$q_dttardiness) or die(mysql_error());
				$d_dttardiness 	= mysqli_num_rows($r_dttardiness);
				if($d_dttardiness > 0 ){
					while($d_dttardiness = mysqli_fetch_assoc($r_dttardiness)) {
						$listoftardiness = $listoftardiness.date('M d, Y', strtotime($d_dttardiness['late_periodDate'])).' * '.date('h:iA', strtotime($d_dttardiness['late_timestart'])).' - '.date('h:iA', strtotime($d_dttardiness['late_timesend'])).', <b class="text-dark">'.$d_dttardiness['late_minutes'].'</b></br>';
						$totaltardiness = $totaltardiness + $d_dttardiness['late_minutes'];
					}
				}else{
					$listoftardiness = "";
				}

				$tardinessExcess = $tardinessAllowance - $totaltardiness;
				if($tardinessExcess < 0){
					$tardinessExcess =  $tardinessExcess * -1;
					$tableColor 	= "#ffc4c4";
				}else{
					$tardinessExcess =  "";
					$tableColor 	= "white";
				}
				echo '
					<tr style="background-color : '.$tableColor.' !important">
						<td class="text-center">'.$empcounter.'.</td>
						<td>'.strtoupper($employeeName).'</td>
						<td class="text-center">'.strtoupper($listoftardiness).'</td>
						<td class="text-center">'.$totaltardiness.'</td>
						<td class="text-center">'.$tardinessAllowance.'</td>
						<td class="text-center">'.$tardinessExcess.'</td>
		            </tr>
				';

			}
		}else{

			echo '
				<tr>
					<td colspan="6" class="text-center">* no data found *</td>
		        </tr>
			';

		}

	}


	include("conn_close.php");
	
 ?>