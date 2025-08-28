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
	$dcontricompID 		= $_SESSION['printdcontricompID'];
	$dcontricompName 	= $_SESSION['printdcontricompName'];
	$dcontrimgovID 		= $_SESSION['printdcontrimgovID'];
	$dcontrimgovName 	= $_SESSION['printdcontrimgovName'];

	if($master_key === 'showlistofmasterfilecontribution'){

		$activecounter 	= 0;

		$q_bccompany 	= "SELECT * FROM benefits_contributioncompany as bcc, masterfile_employee as me WHERE bcc.bcc_EmpID=me.EmpID 
						and bcc.bcc_compID='$dcontricompID' and bcc.bcc_status='active' order by me.LName asc";
		$r_bccompany 	= mysqli_query($conhris,$q_bccompany) or die(mysql_error());
		$d_bccompany 	= mysqli_num_rows($r_bccompany);
		if($d_bccompany > 0 ){
			while($d_bccompany = mysqli_fetch_assoc($r_bccompany)) {

				$EmpID 		= $d_bccompany['EmpID'];
				$AppID 		= $d_bccompany['me_appID'];

				$salarypermonth = 0;
				$salaryperday 	= 0;
				$salaryperhour 	= 0;

				$q_egovtnumber 	= "SELECT * FROM employmentgovernment_number WHERE egovn_EmpID='$EmpID' and egovn_mgovID='$dcontrimgovID'";
				$r_egovtnumber 	= mysqli_query($conhris,$q_egovtnumber) or die(mysql_error());
				$d_egovtnumber 	= mysqli_num_rows($r_egovtnumber);
				if($d_egovtnumber > 0 ){
					while($d_egovtnumber = mysqli_fetch_assoc($r_egovtnumber)) {
						$egovn_particular 	= $d_egovtnumber['egovn_particular'];
					}
				}else{
					$egovn_particular 	= "*";
				}

				$q_mgovernment = "SELECT * FROM masterfile_government WHERE mgov_id='$dcontrimgovID'";
				$r_mgovernment = mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
				$d_mgovernment = mysqli_num_rows($r_mgovernment);
				if($d_mgovernment > 0 ){
					while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
						$mgov_patternID  = $d_mgovernment['mgov_patternID'];
						$pattern 	= $d_mgovernment['mgov_patternID'];
						if($egovn_particular != "*"){
							$number 	= $egovn_particular;
							$egovresult = "";
							$counter 	= 0;
							$array 		= explode("-", $pattern);
							for ($i=0; $i < count($array); $i++) {
								$counter 	= $counter + $array[$i];
								if($i == 0){
									$getitem 	= substr($number, 0, $array[$i]);
									$retainname = substr($number, $array[$i]);
								}else{
									$getitem 	= substr($retainname, 0, $array[$i]);
									$retainname = substr($retainname, $array[$i]);
								}
								$egovresult = $egovresult.''.$getitem.'-';
							}
							$fgovpattern = substr($egovresult, 0, -1);
						}else{
							$fgovpattern = "*";
						}
					}
				}else{
					$fgovpattern 	 = $egovn_particular;
				}
					

				$q_emprate 	= "SELECT * FROM employmentrate WHERE empr_appID='$AppID' and empr_periodDate<='$datenow' 
							order by empr_periodDate desc limit 0,1";
				$r_emprate 	= mysqli_query($conhris,$q_emprate) or die(mysql_error());
				$d_emprate 	= mysqli_num_rows($r_emprate);
				if($d_emprate > 0 ){
					while($d_emprate = mysqli_fetch_assoc($r_emprate)) {
						$empr_period 	= $d_emprate['empr_period'];
						$empr_basic 	= $d_emprate['empr_basic'];
					}
				}else{
					$empr_period 	= "Daily Rate";
					$empr_basic 	= 0;
				}

				if($empr_period === "Daily Rate"){
					$salarypermonth = ($empr_basic * 313) / 12;
				}else if($empr_period === "Package Rate"){
					$salarypermonth = $empr_basic;
				}else if($empr_period === "Hourly Rate"){
					$salaryperday 	= $empr_basic * 8;
					$salarypermonth = ($salaryperday * 313) / 12;
				}

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,21) and 
							me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and me.me_mecID IN (1,5) and me.EmpID='$EmpID' order by me.EmpID asc";
				$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
				$d_memployee = mysqli_num_rows($r_memployee);
				if($d_memployee > 0 ){
					while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

						// if($d_memployee['MName'] === ""){
						// 	$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
						// }else{
						// 	$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
						// }
						if($d_memployee['MName'] === ""){
							$employeeName = $d_memployee['LName'].' '.$d_memployee['FName'];
						}else{
							$employeeName = $d_memployee['LName'].', '.$d_memployee['FName'].' '.$d_memployee['MName'];
						}

						$employeeName 	= str_replace("-", " - ", $employeeName);
					    $employeeName 	= str_replace(" - ", "-", $employeeName);

						if($d_memployee['CallSign'] === '*'){
							$CallSign 	= '';
						}else{
							$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
						}
						$emps_workID 	= $d_memployee['me_empwsID'];
						$emps_mesID 	= $d_memployee['emps_mesID'];
						$comp_name 		= $d_memployee['comp_name'].', '.$d_memployee['branch_name'];
						$pos_particular = $d_memployee['mpos_particular'];
			
					}
				}else{
					$emps_workID 	= 0;
					$emps_mesID 	= 0;
					$comp_name 		= "Unknown";
					$pos_particular = "Unknown";
				}


				$q_workStatus 	= "SELECT * FROM employmentworkstatus WHERE empws_id='$emps_workID'";
				$r_workStatus 	= mysqli_query($conhris,$q_workStatus) or die(mysql_error());
				$d_workStatus 	= mysqli_num_rows($r_workStatus);
				if($d_workStatus > 0 ){
					while($d_workStatus = mysqli_fetch_assoc($r_workStatus)) {
						$empws_metID = $d_workStatus['empws_metID'];
					}
				}else{
					$empws_metID = 0;
				}

				if($empws_metID == 5 || $empws_metID == 7){
					$workidStatus = 0;
				}else{
					$workidStatus = $empws_metID;
				}

				if($emps_mesID != 0 && $workidStatus != 0){
					
					$activecounter 	= $activecounter + 1;

					if($dcontrimgovID == 1){
						//SSS
						$overAllTotal 	= 0;
						$q_mledgersss 	= "SELECT * FROM payrollmasterledger_sss WHERE '$salarypermonth' BETWEEN 
										pmsss_amountStart and pmsss_amountTo";
						$r_mledgersss 	= mysqli_query($conhris,$q_mledgersss) or die(mysql_error());
						$d_mledgersss 	= mysqli_num_rows($r_mledgersss);
						if($d_mledgersss > 0 ){
							while($d_mledgersss = mysqli_fetch_assoc($r_mledgersss)) {
								$eeshareamount 	= $d_mledgersss['pmsss_employeeTotal'];
								$ershareamount 	= $d_mledgersss['pmsss_employerTotal'];
							}
						}else{
							$eeshareamount 	= 0;
							$ershareamount 	= 0;
						}
						$overAllTotal = $eeshareamount + $ershareamount;
						if($salarypermonth == 0 || $egovn_particular === "*"){
							echo '
								<tr class="table-danger">
									<td class="text-center">'.$activecounter.'.</td>
									<td>'.strtoupper($employeeName).'</td>
					                <td>'.strtoupper($comp_name).'</td>
					                <td>'.strtoupper($pos_particular).'</td>
					                <td class="text-center">'.strtoupper($fgovpattern).'</td>
		 							<td class="text-end">'.number_format($salarypermonth,2).'</td>
		 							<td class="text-end">'.number_format($ershareamount,2).'</td>
					                <td class="text-end">'.number_format($eeshareamount,2).'</td>
					                <td class="text-end">'.number_format($overAllTotal,2).'</td>
					            </tr>
							';
						}else{
							echo '
								<tr class="">
									<td class="text-center">'.$activecounter.'.</td>
									<td>'.strtoupper($employeeName).'</td>
					                <td>'.strtoupper($comp_name).'</td>
					                <td>'.strtoupper($pos_particular).'</td>
					                <td class="text-center">'.strtoupper($fgovpattern).'</td>
		 							<td class="text-end">'.number_format($salarypermonth,2).'</td>
		 							<td class="text-end">'.number_format($ershareamount,2).'</td>
					                <td class="text-end">'.number_format($eeshareamount,2).'</td>
					                <td class="text-end">'.number_format($overAllTotal,2).'</td>
					            </tr>
							';
						}

					}else if($dcontrimgovID == 2){
						//Pag-IBIG

						if($salarypermonth >= 15000){
							$eeshareamount = 220;
							$ershareamount = 220;
						}else{
							$eeshareamount = 200;
							$ershareamount = 200;
						}

						$overAllTotal = $eeshareamount + $ershareamount;

						if($salarypermonth == 0 || $egovn_particular === "*"){
							echo '
								<tr class="table-danger">
									<td class="text-center">'.$activecounter.'.</td>
									<td>'.strtoupper($employeeName).'</td>
					                <td>'.strtoupper($comp_name).'</td>
					                <td>'.strtoupper($pos_particular).'</td>
					                <td class="text-center">'.strtoupper($fgovpattern).'</td>
		 							<td class="text-end">'.number_format($salarypermonth,2).'</td>
		 							<td class="text-end">'.number_format($ershareamount,2).'</td>
					                <td class="text-end">'.number_format($eeshareamount,2).'</td>
					                <td class="text-end">'.number_format($overAllTotal,2).'</td>
					            </tr>
							';
						}else{
							echo '
								<tr class="">
									<td class="text-center">'.$activecounter.'.</td>
									<td>'.strtoupper($employeeName).'</td>
					                <td>'.strtoupper($comp_name).'</td>
					                <td>'.strtoupper($pos_particular).'</td>
					                <td class="text-center">'.strtoupper($fgovpattern).'</td>
		 							<td class="text-end">'.number_format($salarypermonth,2).'</td>
		 							<td class="text-end">'.number_format($ershareamount,2).'</td>
					                <td class="text-end">'.number_format($eeshareamount,2).'</td>
					                <td class="text-end">'.number_format($overAllTotal,2).'</td>
					            </tr>
							';
						}
							


					}else if($dcontrimgovID == 3){

						// PhilHealth
						$checkerdoctor 	= 0;
						$q_pmphilhealth = "SELECT * FROM masterfile_ledgerphilhealth WHERE '$salarypermonth' BETWEEN pmphl_amountStart and pmphl_amountTo";
						$r_pmphilhealth = mysqli_query($conhris,$q_pmphilhealth) or die(mysql_error());
						$d_pmphilhealth = mysqli_num_rows($r_pmphilhealth);
						if($d_pmphilhealth > 0 ){
							while($d_pmphilhealth = mysqli_fetch_assoc($r_pmphilhealth)) {
								$pmphl_salarycreditTotal 	= $d_pmphilhealth['pmphl_salarycreditTotal'];
								$pmphl_employeeTotal 		= $d_pmphilhealth['pmphl_employeeTotal'];
								if($pmphl_salarycreditTotal >= 15000){
									$eeshareamount 	= $pmphl_employeeTotal;
									$q_bcdoctorate 	= "SELECT * FROM benefits_contributiondoctorate WHERE bcd_EmpID='$EmpID' and 
													bcd_mgovID='$dcontrimgovID'";
									$r_bcdoctorate 	= mysqli_query($conhris,$q_bcdoctorate) or die(mysql_error());
									$d_bcdoctorate 	= mysqli_num_rows($r_bcdoctorate);
									if($d_bcdoctorate > 0 ){
										while($d_bcdoctorate = mysqli_fetch_assoc($r_bcdoctorate)) {
											$checkerdoctor 	= $checkerdoctor + 1;
											$eeshareamount 	= $d_bcdoctorate['bcd_amount'];
											$ershareamount 	= $d_bcdoctorate['bcd_amount'];
										}
									}else{
										$eeshareamount = $pmphl_employeeTotal;
										$ershareamount = $pmphl_employeeTotal;
									}

								}else{
									$eeshareamount = $pmphl_employeeTotal;
									$ershareamount = $pmphl_employeeTotal;
								}
							}
						}else{
							$eeshareamount = 0;
							$ershareamount = 0;
						}

						$overAllTotal = $eeshareamount + $ershareamount;

						if($checkerdoctor == 1){
							echo '
								<tr class="table-primary">
									<td class="text-center">'.$activecounter.'.</td>
									<td>'.strtoupper($employeeName).'</td>
					                <td>'.strtoupper($comp_name).'</td>
					                <td>'.strtoupper($pos_particular).'</td>
					                <td class="text-center">'.strtoupper($fgovpattern).'</td>
		 							<td class="text-end">'.number_format($salarypermonth,2).'</td>
		 							<td class="text-end">'.number_format($ershareamount,2).'</td>
					                <td class="text-end">'.number_format($eeshareamount,2).'</td>
					                <td class="text-end">'.number_format($overAllTotal,2).'</td>
					            </tr>
							';
						}else if($overAllTotal == 0 || $egovn_particular === "*"){
							echo '
								<tr class="table-danger">
									<td class="text-center">'.$activecounter.'.</td>
									<td>'.strtoupper($employeeName).'</td>
					                <td>'.strtoupper($comp_name).'</td>
					                <td>'.strtoupper($pos_particular).'</td>
					                <td class="text-center">'.strtoupper($fgovpattern).'</td>
		 							<td class="text-end">'.number_format($salarypermonth,2).'</td>
		 							<td class="text-end">'.number_format($ershareamount,2).'</td>
					                <td class="text-end">'.number_format($eeshareamount,2).'</td>
					                <td class="text-end">'.number_format($overAllTotal,2).'</td>
					            </tr>
							';
						}else{
							echo '
								<tr class="">
									<td class="text-center">'.$activecounter.'.</td>
									<td>'.strtoupper($employeeName).'</td>
					                <td>'.strtoupper($comp_name).'</td>
					                <td>'.strtoupper($pos_particular).'</td>
					                <td class="text-center">'.strtoupper($fgovpattern).'</td>
		 							<td class="text-end">'.number_format($salarypermonth,2).'</td>
		 							<td class="text-end">'.number_format($ershareamount,2).'</td>
					                <td class="text-end">'.number_format($eeshareamount,2).'</td>
					                <td class="text-end">'.number_format($overAllTotal,2).'</td>
					            </tr>
							';
						}


					}else{

						echo '
							<tr class="">
								<td class="text-center">'.$activecounter.'.</td>
								<td>'.strtoupper($employeeName).'</td>
				                <td>'.strtoupper($comp_name).'</td>
				                <td>'.strtoupper($pos_particular).'</td>
				                <td colspan="5" class="text-end">-</td>
				            </tr>
						';

					}
					

				}
			}
		}else{

			echo '
				<tr>
					<td colspan="9" class="text-center">* no data found *</td>
		        </tr>
			';

		}

	}


	include("conn_close.php");
	
 ?>