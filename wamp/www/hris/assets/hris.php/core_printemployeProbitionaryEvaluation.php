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
	$evaluationEmpID 	= $_SESSION['evaluationEmpID'];
	$evaluationStart 	= $_SESSION['evaluationStart'];
	$evaluationEnd 		= $_SESSION['evaluationEnd'];

	if($master_key === 'showlistofactivityevaluation'){
		$existinghirsRecord = 0;

		$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$evaluationEmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {
				if($d_employee['MName'] === ""){
					$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
				}else{
					$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
				}
				$employeeName 	= str_replace("-", " - ", $employeeName);
			    $employeeName 	= ucwords(strtolower($employeeName));
			    $employeeName 	= str_replace(" - ", "-", $employeeName);
			    $companyID = $d_employee['me_companyID'];
			}
		}else{
			$employeeName 	= "Admin";
			$employeeName 	= "Unknown";
		}

		echo $employeeName.'*+*+*'.$companyID.'*+*+*';
		//absences
		$q_tactivitiescnt 	= "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_empID='$evaluationEmpID' and ta_approvedRemark='approved' 
							and (ta_periodEnd BETWEEN '$evaluationStart' and '$evaluationEnd') and ta_mtkaID=3"; 
		$r_tactivitiescnt 	= mysqli_query($conhris,$q_tactivitiescnt) or die(mysql_error());
		$d_tactivitiescnt 	= mysqli_fetch_row($r_tactivitiescnt);
		$tactivitiescount 	= $d_tactivitiescnt[0];
		$existinghirsRecord = $existinghirsRecord + $tactivitiescount;

		if($tactivitiescount != 0){
			// echo $tactivitiescount;

			echo '
				<thead>
					<tr class="table-danger">
                        <td colspan="3" class="text-center">SUMMARY OF ABSENCES</td>
                    </tr>
                    <tr class="table-dark">
                        <td width="25%" class="text-center">DATE</td>
                        <td class="text-center">DETAILS</td>
                        <td class="text-end" width="20%">DAYS</td>
                    </tr>
                </thead>
                <tbody>
			';

			$totalAbsent 	= 0;
			$q_dtactivities = "SELECT * FROM timekeepingactivities WHERE ta_empID='$evaluationEmpID' and ta_approvedRemark='approved' 
							and (ta_periodEnd BETWEEN '$evaluationStart' and '$evaluationEnd') and ta_mtkaID=3 order by ta_periodStart asc";
			$r_dtactivities = mysqli_query($conhris,$q_dtactivities) or die(mysql_error());
			$d_dtactivities = mysqli_num_rows($r_dtactivities);
			if($d_dtactivities > 0 ){
				while($d_dtactivities = mysqli_fetch_assoc($r_dtactivities)) {
					$totalAbsent 	= $totalAbsent + $d_dtactivities['ta_periodDays'];
					$ta_periodStart = $d_dtactivities['ta_periodStart'];
					$ta_periodEnd 	= $d_dtactivities['ta_periodEnd'];
					$ta_periodDays 	= $d_dtactivities['ta_periodDays'];
					$ta_particular 	= htmlspecialchars_decode($d_dtactivities['ta_particular'], ENT_QUOTES);

					if($ta_periodStart === $ta_periodEnd){
						$periodDate = date('M d, Y', strtotime($ta_periodStart));
					}else{
						$periodDate = date('M d, Y', strtotime($ta_periodStart)).' - '.date('M d, Y', strtotime($ta_periodEnd));
					}

					echo '
						<tr>
							<td class="text-center">'.strtoupper($periodDate).'</td>
							<td class="text-center">'.$ta_particular.'</td>
							<td class="text-end"><b class="text-dark">'.round($ta_periodDays,0).'</b></td>
			            </tr>
					';
				}
			}

			echo '
					<tr>
						<td class="text-center">TOTAL ABSENCES</td>
						<td></td>
						<td class="text-end"><b class="text-dark">'.$totalAbsent.'</b></td>
			        </tr>
		        </tbody>
			';


		}


		//tardiness
		$q_ttardinescnt = "SELECT COUNT(*) FROM timekeepingtardiness WHERE late_EmpID='$evaluationEmpID' and 
						(late_periodDate BETWEEN '$evaluationStart' and '$evaluationEnd')"; 
		$r_ttardinescnt = mysqli_query($conhris,$q_ttardinescnt) or die(mysql_error());
		$d_ttardinescnt = mysqli_fetch_row($r_ttardinescnt);
		$ttardinescount = $d_ttardinescnt[0];
		$existinghirsRecord = $existinghirsRecord + $ttardinescount;

		if($ttardinescount != 0){
			// echo $ttardinescount;

			echo '
				<thead>
					<tr class="table-danger">
                        <td colspan="3" class="text-center">SUMMARY OF TARDINESS</td>
                    </tr>
                    <tr class="table-dark">
                        <td width="25%" class="text-center">DATE</td>
                        <td class="text-center">DETAILS</td>
                        <td class="text-end" width="10%">MINUTES</td>
                    </tr>
                </thead>
                <tbody>
			';

			$totaltardiness = 0;
			$q_dttardiness 	= "SELECT * FROM timekeepingtardiness WHERE late_EmpID='$evaluationEmpID' and 
							(late_periodDate BETWEEN '$evaluationStart' and '$evaluationEnd') order by late_periodDate asc";
			$r_dttardiness 	= mysqli_query($conhris,$q_dttardiness) or die(mysql_error());
			$d_dttardiness 	= mysqli_num_rows($r_dttardiness);
			if($d_dttardiness > 0 ){
				while($d_dttardiness = mysqli_fetch_assoc($r_dttardiness)) {
					$totaltardiness =  $totaltardiness + $d_dttardiness['late_minutes'];
					echo '
						<tr>
							<td class="text-center">'.strtoupper(date('M d, Y', strtotime($d_dttardiness['late_periodDate']))).'</td>
							<td class="text-center">'.date('h:i A', strtotime($d_dttardiness['late_timestart'])).' - '.
								date('h:i A', strtotime($d_dttardiness['late_timesend'])).'</td>
							<td class="text-end"><b class="text-dark">'.$d_dttardiness['late_minutes'].'</b></td>
			            </tr>
					';
				}
			}

			echo '
					<tr>
						<td class="text-center">TOTAL TARDINESS</td>
						<td></td>
						<td class="text-end"><b class="text-dark">'.$totaltardiness.'</b></td>
			        </tr>
		        </tbody>
			';
			

		}


		//tardiness
		$q_tdtrnoinoutcnt 	= "SELECT COUNT(*) FROM timekeepingdtr_noinout WHERE tnio_EmpID='$evaluationEmpID' and 
							(tnio_periodDate BETWEEN '$evaluationStart' and '$evaluationEnd')"; 
		$r_tdtrnoinoutcnt 	= mysqli_query($conhris,$q_tdtrnoinoutcnt) or die(mysql_error());
		$d_tdtrnoinoutcnt 	= mysqli_fetch_row($r_tdtrnoinoutcnt);
		$tdtrnoinoutcount 	= $d_tdtrnoinoutcnt[0];
		$existinghirsRecord = $existinghirsRecord + $tdtrnoinoutcount;

		if($tdtrnoinoutcount != 0){
			echo $tdtrnoinoutcount;

			echo '
				<thead>
					<tr class="table-danger">
                        <td colspan="3" class="text-center">SUMMARY OF NO IN & OUT</td>
                    </tr>
                    <tr class="table-dark">
                        <td width="25%" class="text-center">DATE</td>
                        <td class="text-center">DETAILS</td>
                        <td class="text-end" width="10%">PENALTY</td>
                    </tr>
                </thead>
                <tbody>
			';

			$totalnoinnout 	= 0;
			$q_dtnoinandout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_EmpID='$evaluationEmpID' and 
							(tnio_periodDate BETWEEN '$evaluationStart' and '$evaluationEnd') order by tnio_periodDate asc";
			$r_dtnoinandout = mysqli_query($conhris,$q_dtnoinandout) or die(mysql_error());
			$d_dtnoinandout = mysqli_num_rows($r_dtnoinandout);
			if($d_dtnoinandout > 0 ){
				while($d_dtnoinandout = mysqli_fetch_assoc($r_dtnoinandout)) {
					$totalnoinnout 	=  $totalnoinnout + $d_dtnoinandout['tnio_amount'];
					$tnio_remark 	= htmlspecialchars_decode($d_dtnoinandout['tnio_remark'], ENT_QUOTES);
					echo '
						<tr>
							<td class="text-center">'.strtoupper(date('M d, Y', strtotime($d_dtnoinandout['tnio_periodDate']))).'</td>
							<td class="text-center">'.date('h:i A', strtotime($d_dtnoinandout['tnio_periodTime'])).', '.strtolower($tnio_remark).'</td>
							<td class="text-end"><b class="text-dark">'.number_format($d_dtnoinandout['tnio_amount'],2).'</b></td>
			            </tr>
					';
				}
			}

			echo '
					<tr>
						<td class="text-center">TOTAL PENALTY</td>
						<td></td>
						<td class="text-end"><b class="text-dark">'.number_format($totalnoinnout,2).'</b></td>
			        </tr>
		        </tbody>
			';
			

		}

		//violation
		$q_empdisciplinecnt = "SELECT COUNT(*) FROM employmentdiscipline WHERE dnc_EmpID='$evaluationEmpID' and 
							(dnc_periodDate BETWEEN '$evaluationStart' and '$evaluationEnd')"; 
		$r_empdisciplinecnt = mysqli_query($conhris,$q_empdisciplinecnt) or die(mysql_error());
		$d_empdisciplinecnt = mysqli_fetch_row($r_empdisciplinecnt);
		$empdisciplinecount = $d_empdisciplinecnt[0];
		$existinghirsRecord = $existinghirsRecord + $empdisciplinecount;

		if($empdisciplinecount != 0){
			echo $empdisciplinecount;

			echo '
				<thead>
					<tr class="table-danger">
                        <td colspan="3" class="text-center">SUMMARY OF DISCIPLINARY</td>
                    </tr>
                    <tr class="table-dark">
                        <td width="25%" class="text-center">DATE</td>
                        <td class="text-center">DETAILS</td>
                        <td class="text-end" width="10%">PARTICULAR</td>
                    </tr>
                </thead>
                <tbody>
			';

			

			$q_empdiscipline = "SELECT * FROM employmentdiscipline WHERE dnc_EmpID='$evaluationEmpID' and 
							(dnc_periodDate BETWEEN '$evaluationStart' and '$evaluationEnd') order by dnc_periodDate asc";
			$r_empdiscipline = mysqli_query($conhris,$q_empdiscipline) or die(mysql_error());
			$d_empdiscipline = mysqli_num_rows($r_empdiscipline);
			if($d_empdiscipline > 0 ){
				while($d_empdiscipline = mysqli_fetch_assoc($r_empdiscipline)) {
					$periodDate 	= date('M d, Y', strtotime($d_empdiscipline['dnc_periodDate']));
					$dnc_detail 	= htmlspecialchars_decode($d_empdiscipline['dnc_detail'], ENT_QUOTES);
					$dnc_particular = htmlspecialchars_decode($d_empdiscipline['dnc_particular'], ENT_QUOTES);
					$dnc_mdoID 		= $d_empdiscipline['dnc_mdoID'];
					$dnc_mdvID 		= $d_empdiscipline['dnc_mdvID'];

					$q_mdoffense = "SELECT * FROM masterfile_disciplineoffense WHERE mdo_id='$dnc_mdoID'";
					$r_mdoffense = mysqli_query($conhris,$q_mdoffense) or die(mysql_error());
					$d_mdoffense = mysqli_num_rows($r_mdoffense);
					if($d_mdoffense > 0 ){
						while($d_mdoffense = mysqli_fetch_assoc($r_mdoffense)) {
							$mdo_particular = htmlspecialchars_decode($d_mdoffense['mdo_particular'], ENT_QUOTES);
						}
					}else{
						$mdo_particular = "Offense";
					}

					$q_mdverdict = "SELECT * FROM masterfile_disciplineverdict WHERE mdv_id='$dnc_mdvID'";
					$r_mdverdict = mysqli_query($conhris,$q_mdverdict) or die(mysql_error());
					$d_mdverdict = mysqli_num_rows($r_mdverdict);
					if($d_mdverdict > 0 ){
						while($d_mdverdict = mysqli_fetch_assoc($r_mdverdict)) {
							$mdv_particular = htmlspecialchars_decode($d_mdverdict['mdv_particular'], ENT_QUOTES);
						}
					}else{
						$mdv_particular = "Verdict";
					}

					$dnc_particular = $mdo_particular.': '.$mdv_particular.'<br/>'.$dnc_particular;

					echo '
						<tr>
							<td class="text-center">'.strtoupper($periodDate).'</td>
							<td class="text-center">'.$dnc_detail.'</td>
							<td class="text-end"><b class="text-dark">'.$dnc_particular.'</b></td>
			            </tr>
					';
				}
			}else{
				echo '

					<tr>
						<td colspan="3" class="text-center"> * No Disciplinary Found *</td>
			        </tr>

				';
			}

			echo '
		        </tbody>
			';
			

		}


		if($existinghirsRecord == 0){

			echo '

				<thead class="table-dark">
                    <tr>
                        <td class="text-center">HRIS RECORD SUMMARY</td>
                    </tr>
                </thead>
                <tbody>
                	<td class="text-center">Result : PASSED</td>
                </tbody>

			';

		}

	}


	include("conn_close.php");
	
 ?>