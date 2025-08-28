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
	$firstDay 	= date("Y-m-01", strtotime($premitcomppcYear.'-'.$premitcomppcMonth.'-01'));
	$lastDay 	= date("Y-m-t", strtotime($firstDay));

	if($master_key === 'showlistofemployeeremittance'){

		$activecounter 		= 0;
		$remitbutionTotal 	= 0;
		$q_pygvtremittance 	= "SELECT DISTINCT(me.EmpID), me.LName, me.FName, me.MName, dfo.dfo_particular FROM payroll_deductionsinout as pout, 
							deduction_forinout as dfo, masterfile_employee as me WHERE pout.pout_dfoID=dfo.dfo_id and me.EmpID=dfo.dfo_EmpID 
							and dfo.dfo_mdfoID='$premitcompgovID' and pout.pout_compID='$premitcompID' and 
							pout.pout_category IN ('deduct','admin','pass') and (pout.pout_periodPayroll BETWEEN '$firstDay' and '$lastDay') 
							order by me.LName asc, me.FName asc";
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
				$dfo_particular = htmlspecialchars_decode($d_pygvtremittance['dfo_particular'], ENT_QUOTES);

				// $q_remitcount 	= "SELECT COUNT(*) FROM payroll_deductionsinout as pout, deduction_forinout as dfo WHERE pout.pout_dfoID=dfo.dfo_id 
				// 				and dfo.dfo_EmpID='$EmpID' and dfo.dfo_mdfoID='$premitcompgovID' and pout.pout_compID='$premitcompID' and 
				// 				pout.pout_category IN ('deduct','admin','pass') and (pout.pout_periodPayroll BETWEEN '$firstDay' and '$lastDay')"; 
				// $r_remitcount 	= mysqli_query($conhris,$q_remitcount) or die(mysql_error());
				// $d_remitcount 	= mysqli_fetch_row($r_remitcount);
				// $remitcounter 	= $d_remitcount[0];

				echo '
					<tr>
						<td>'.strtoupper($employeeName).'</td>
						<td>'.strtoupper($dfo_particular).'</td>';
		          	
		          	$ginvideducted 	= 0;
		          	$inloopCounter 	= 0;
					$q_pyremit 	= "SELECT * FROM payroll_deductionsinout as pout, deduction_forinout as dfo WHERE pout.pout_dfoID=dfo.dfo_id 
								and dfo.dfo_EmpID='$EmpID' and dfo.dfo_mdfoID='$premitcompgovID' and pout.pout_compID='$premitcompID' and 
								pout.pout_category IN ('deduct','admin','pass') and (pout.pout_periodPayroll BETWEEN '$firstDay' and '$lastDay')";
					$r_pyremit 	= mysqli_query($conhris,$q_pyremit) or die(mysql_error());
					$d_pyremit 	= mysqli_num_rows($r_pyremit);
					if($d_pyremit > 0 ){
						while($d_pyremit = mysqli_fetch_assoc($r_pyremit)) {
							$inloopCounter 	= $inloopCounter + 1;
							$pout_deducted 	= round($d_pyremit['pout_deducted'],2);
							$pout_dfoID 	= $d_pyremit['pout_dfoID'];
							$pout_category 	= $d_pyremit['pout_category'];
							if($pout_category != "pass"){
								$ginvideducted 		= $ginvideducted + $pout_deducted;
								$remitbutionTotal 	= $remitbutionTotal + $pout_deducted;
								echo '
									<td class="text-end">'.number_format($pout_deducted,2).'</td>
								';
							}else{
								echo '
									<td class="text-end">PASS</td>
								';
							}
							
						}
					}

					if($inloopCounter == 1){
						echo '
							<td class="text-end">PASS</td>
						';
					}

				echo '
						<td class="text-end">'.number_format($ginvideducted,2).'</td>
					</tr>
				';


			}

		}

		echo '
			<tr>
				<td colspan="4">TOTAL</td>
				<td class="text-end">'.number_format($remitbutionTotal,2).'</td>
	        </tr>
		';

	}

	include("conn_close.php");
	
 ?>