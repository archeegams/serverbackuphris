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
	$premitcompID 		= $_SESSION['printremittancecompID'];
	$premitcompName 	= $_SESSION['printremittancecompName'];
	$premitcompStatus 	= $_SESSION['printremittancecompStatus'];
	$premitcompgovID 	= $_SESSION['printremittancecompgovID'];
	$premitcomppcYear 	= $_SESSION['printremittancecomppcYear'];
	$premitcomppcMonth 	= $_SESSION['printremittancecomppcMonth'];
	$premitcompdpyroll 	= $_SESSION['printremittancecompdpyroll'];

	if($premitcompdpyroll === "all"){
		$firstDay 	= date("Y-m-01", strtotime($premitcomppcYear.'-'.$premitcomppcMonth.'-01'));
		$lastDay 	= date("Y-m-t", strtotime($firstDay));
	}else if($premitcompdpyroll == 15){
		$firstDay 	= date("Y-m-01", strtotime($premitcomppcYear.'-'.$premitcomppcMonth.'-01'));
		$lastDay 	= date("Y-m-15", strtotime($firstDay));
	}else{
		$firstDay 	= date("Y-m-16", strtotime($premitcomppcYear.'-'.$premitcomppcMonth.'-16'));
		$lastDay 	= date("Y-m-t", strtotime($firstDay));
	}

	if($master_key === 'showlistofemployeeremittance'){

		$selected_id 		= 0;
		$activecounter 		= 0;
		$remitbutionTotal 	= 0;
		$remitquencinaTotal = 0;
		$remitlastdayTotal 	= 0;

		if($config_area === "mgc"){

			// $q_company = "SELECT * FROM company WHERE comp_status='active'";

			$q_pygvtremittance 	= "SELECT DISTINCT(me.EmpID), me.LName, me.FName, me.MName FROM payroll_deductionsinout as pout, 
								deduction_forinout as dfo, masterfile_employee as me WHERE pout.pout_dfoID=dfo.dfo_id and 
								me.EmpID=dfo.dfo_EmpID and dfo.dfo_mdfoID='$premitcompgovID' and pout.pout_category IN ('deduct','admin','pass') 
								and (pout.pout_periodPayroll BETWEEN '$firstDay' and '$lastDay') order by me.LName asc, me.FName asc";

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			// $q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and comp_status='active'";

			$q_pygvtremittance 	= "SELECT DISTINCT(me.EmpID), me.LName, me.FName, me.MName FROM payroll_deductionsinout as pout, 
								deduction_forinout as dfo, masterfile_employee as me WHERE pout.pout_dfoID=dfo.dfo_id and 
								me.EmpID=dfo.dfo_EmpID and dfo.dfo_mdfoID='$premitcompgovID' and pout.pout_compID in ('$selected_id') and 
								pout.pout_category IN ('deduct','admin','pass') and (pout.pout_periodPayroll BETWEEN '$firstDay' and '$lastDay') 
								order by me.LName asc, me.FName asc";

		}

		// $r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		// $d_company = mysqli_num_rows($r_company);
		// if($d_company > 0 ){
		// 	while($d_company = mysqli_fetch_assoc($r_company)) {

		// 		echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
		// 	}
		// }else{

		// 	echo '
		// 		<tr>
		// 			<td colspan="4">TOTAL</td>
		// 			<td class="text-end">0.00</td>
		//         </tr>
		// 	';

		// }

		$r_pygvtremittance 	= mysqli_query($conhris,$q_pygvtremittance) or die(mysql_error());
		$d_pygvtremittance 	= mysqli_num_rows($r_pygvtremittance);
		if($d_pygvtremittance > 0 ){
			while($d_pygvtremittance = mysqli_fetch_assoc($r_pygvtremittance)) {

				$EmpID 			= $d_pygvtremittance['EmpID'];
				if($d_pygvtremittance['MName'] === ""){
					$employeeName = $d_pygvtremittance['LName'].' '.$d_pygvtremittance['FName'];
				}else{
					$employeeName = $d_pygvtremittance['LName'].', '.$d_pygvtremittance['FName'].' '.$d_pygvtremittance['MName'];
				}
				$employeeName 	= str_replace("-", " - ", $employeeName);
				$employeeName 	= str_replace(" - ", "-", $employeeName);

				$q_pyiodistinct = "SELECT DISTINCT(pout_dfoID), dfo_particular, dfo_startedDate, dfo_endedDate, dfo_periodDate, dfo_mdfoID FROM 
								payroll_deductionsinout as pout, deduction_forinout as dfo WHERE pout.pout_dfoID=dfo.dfo_id and 
								dfo.dfo_EmpID='$EmpID' and dfo.dfo_mdfoID='$premitcompgovID' and pout.pout_category IN ('deduct','admin','pass') 
								and (pout.pout_periodPayroll BETWEEN '$firstDay' and '$lastDay') order by dfo_startedDate desc, dfo_particular asc";
				$r_pyiodistinct = mysqli_query($conhris,$q_pyiodistinct) or die(mysql_error());
				$d_pyiodistinct = mysqli_num_rows($r_pyiodistinct);
				if($d_pyiodistinct > 0 ){
					while($d_pyiodistinct = mysqli_fetch_assoc($r_pyiodistinct)) {

						$pout_dfoID 	= $d_pyiodistinct['pout_dfoID'];
						$dfo_mdfoID 	= $d_pyiodistinct['dfo_mdfoID'];

						if($dfo_mdfoID == 14){
							$dfo_periodDate = date('M d, Y', strtotime($d_pyiodistinct['dfo_periodDate']));
							$tparticular 	= $dfo_periodDate;
						}else{
							$dfo_startDate 	= date('M d, Y', strtotime($d_pyiodistinct['dfo_startedDate']));
							$dfo_endedDate 	= date('M d, Y', strtotime($d_pyiodistinct['dfo_endedDate']));
							$tparticular 	= $dfo_startDate.' - '.$dfo_endedDate;
						}
							
						$dfo_particular = htmlspecialchars_decode($d_pyiodistinct['dfo_particular'], ENT_QUOTES);

						$q_remitcount 	= "SELECT COUNT(*) FROM payroll_deductionsinout WHERE pout_dfoID='$pout_dfoID' and 
										pout_category IN ('deduct','admin','pass') and (pout_periodPayroll BETWEEN '$firstDay' and '$lastDay') 
										order by pout_periodPayroll asc"; 
						$r_remitcount 	= mysqli_query($conhris,$q_remitcount) or die(mysql_error());
						$d_remitcount 	= mysqli_fetch_row($r_remitcount);
						$iocounter 		= $d_remitcount[0];

						echo '
							<tr>
								<td>'.strtoupper($employeeName).'</td>
								<td>'.strtoupper($dfo_particular).', '.strtoupper($tparticular).'</td>
							';
							// $loopcount 	= 0;
							$ginvideducted 	= 0;
							$q_pyremit 	= "SELECT * FROM payroll_deductionsinout WHERE pout_dfoID='$pout_dfoID' and 
										pout_category IN ('deduct','admin','pass') and (pout_periodPayroll BETWEEN '$firstDay' and '$lastDay') 
										order by pout_periodPayroll asc";
							$r_pyremit 	= mysqli_query($conhris,$q_pyremit) or die(mysql_error());
							$d_pyremit 	= mysqli_num_rows($r_pyremit);
							if($d_pyremit > 0 ){
								while($d_pyremit = mysqli_fetch_assoc($r_pyremit)) {
									// $loopcount 		= $loopcount + 1;
									$periodPayroll 	= date('d', strtotime($d_pyremit['pout_periodPayroll']));
									$pout_deducted 	= round($d_pyremit['pout_deducted'],2);
									$pout_category 	= $d_pyremit['pout_category'];
									if($pout_category != "pass"){
										$ginvideducted 		= $ginvideducted + $pout_deducted;
										$remitbutionTotal 	= $remitbutionTotal + $pout_deducted;

										if($periodPayroll == 15){

											$remitquencinaTotal = $remitquencinaTotal + round($pout_deducted,2);
											echo '
												<td class="text-end">'.number_format($pout_deducted,2).'</td>
											';
											if($iocounter == 1){
												echo '
													<td class="text-end"></td>
												';
											}
											
										}else{

											$remitlastdayTotal = $remitlastdayTotal + round($pout_deducted,2);
											if($iocounter == 1){
												echo '
													<td class="text-end"></td>
												';
											}
											echo '
												<td class="text-end">'.number_format($pout_deducted,2).'</td>
											';
										}

									}else{

										if($iocounter == 1){

											if($periodPayroll == 15){

												echo '
													<td class="text-end">PASS</td>
													<td class="text-end"></td>
												';

											}else{

												echo '
													<td class="text-end"></td>
													<td class="text-end">PASS</td>
												';

											}
										}else{
											echo '
												<td class="text-end">PASS</td>
											';
										}

											
									}
										
								}
							}

							echo '
								<td class="text-end">'.number_format($ginvideducted,2).'</td>
							</tr>
						';

						
					}
				}

			}

		}

		echo '
			<tr>
				<td colspan="2">TOTAL</td>
				<td class="text-end">'.number_format($remitquencinaTotal,2).'</td>
				<td class="text-end">'.number_format($remitlastdayTotal,2).'</td>
				<td class="text-end">'.number_format($remitbutionTotal,2).'</td>
	        </tr>
		';

	}

	include("conn_close.php");
	
 ?>