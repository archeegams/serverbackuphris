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
	$pcontricompID 		= $_SESSION['printcontributioncompID'];
	$pcontricompName 	= $_SESSION['printcontributioncompName'];
	$pcontricompStatus 	= $_SESSION['printcontributioncompStatus'];
	$pcontricompgovID 	= $_SESSION['printcontributioncompgovID'];
	$pcontricomppcYear 	= $_SESSION['printcontributioncomppcYear'];
	$pcontricomppcMonth = $_SESSION['printcontributioncomppcMonth'];
	$firstDay 	= date("Y-m-01", strtotime($pcontricomppcYear.'-'.$pcontricomppcMonth.'-01'));
	$lastDay 	= date("Y-m-t", strtotime($firstDay));

	if($master_key === 'showlistofmasterfilecontribution'){

		$activecounter 	= 0;
		$q_bccompany 	= "SELECT * FROM benefits_contributioncompany as bcc, masterfile_employee as me WHERE bcc.bcc_EmpID=me.EmpID 
						and bcc.bcc_compID='$pcontricompID' and bcc.bcc_status='active' order by me.LName asc";
		$r_bccompany 	= mysqli_query($conhris,$q_bccompany) or die(mysql_error());
		$d_bccompany 	= mysqli_num_rows($r_bccompany);
		if($d_bccompany > 0 ){
			while($d_bccompany = mysqli_fetch_assoc($r_bccompany)) {

				$activecounter 	= $activecounter + 1;
				$EmpID 			= $d_bccompany['EmpID'];
				$AppID 			= $d_bccompany['me_appID'];
				if($d_bccompany['MName'] === ""){
					$employeeName = $d_bccompany['FName'].' '.$d_bccompany['LName'];
				}else{
					$employeeName = $d_bccompany['FName'].' '.substr($d_bccompany['MName'],0,1).'. '.$d_bccompany['LName'];
				}
				$employeeName 	= str_replace("-", " - ", $employeeName);
				$employeeName 	= str_replace(" - ", "-", $employeeName);

				$q_egovtnumber 	= "SELECT * FROM payroll_contributions WHERE pyc_EmpID='$EmpID' and 
								pyc_mgovID='$pcontricompgovID' and (pyc_periodPayroll BETWEEN '$firstDay' and '$lastDay')";
				$r_egovtnumber 	= mysqli_query($conhris,$q_egovtnumber) or die(mysql_error());
				$d_egovtnumber 	= mysqli_num_rows($r_egovtnumber);
				if($d_egovtnumber > 0 ){
					while($d_egovtnumber = mysqli_fetch_assoc($r_egovtnumber)) {
						$pyc_todeduct 	= number_format($d_egovtnumber['pyc_todeduct']);
					}
				}else{
					$pyc_todeduct = "*";
				}

				// $q_egovtnumber 	= "SELECT * FROM employmentgovernment_number WHERE egovn_EmpID='$EmpID' and egovn_mgovID='$pcontricompgovID'";
				// $r_egovtnumber 	= mysqli_query($conhris,$q_egovtnumber) or die(mysql_error());
				// $d_egovtnumber 	= mysqli_num_rows($r_egovtnumber);
				// if($d_egovtnumber > 0 ){
				// 	while($d_egovtnumber = mysqli_fetch_assoc($r_egovtnumber)) {
				// 		$egovn_particular 	= $d_egovtnumber['egovn_particular'];
				// 	}
				// }else{
				// 	$egovn_particular 	= "*";
				// }

				// $q_mgovernment = "SELECT * FROM masterfile_government WHERE mgov_id='$pcontricompgovID'";
				// $r_mgovernment = mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
				// $d_mgovernment = mysqli_num_rows($r_mgovernment);
				// if($d_mgovernment > 0 ){
				// 	while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
				// 		$mgov_patternID  = $d_mgovernment['mgov_patternID'];
				// 		$pattern 	= $d_mgovernment['mgov_patternID'];
				// 		if($egovn_particular != "*"){
				// 			$number 	= $egovn_particular;
				// 			$egovresult = "";
				// 			$counter 	= 0;
				// 			$array 		= explode("-", $pattern);
				// 			for ($i=0; $i < count($array); $i++) {
				// 				$counter 	= $counter + $array[$i];
				// 				if($i == 0){
				// 					$getitem 	= substr($number, 0, $array[$i]);
				// 					$retainname = substr($number, $array[$i]);
				// 				}else{
				// 					$getitem 	= substr($retainname, 0, $array[$i]);
				// 					$retainname = substr($retainname, $array[$i]);
				// 				}
				// 				$egovresult = $egovresult.''.$getitem.'-';
				// 			}
				// 			$fgovpattern = substr($egovresult, 0, -1);
				// 		}else{
				// 			$fgovpattern = "*";
				// 		}
				// 	}
				// }else{
				// 	$fgovpattern 	 = $egovn_particular;
				// }

				// $q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
				// 			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 and 
				// 			me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
				// 			and br.comp_id=com.comp_id and me.me_mecID IN (1) and me.EmpID='$EmpID' order by me.EmpID asc";
				// $r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
				// $d_memployee = mysqli_num_rows($r_memployee);
				// if($d_memployee > 0 ){
				// 	while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

						

				// 		if($d_memployee['CallSign'] === '*'){
				// 			$CallSign 	= '';
				// 		}else{
				// 			$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
				// 		}

				// 		$emps_mesID 	= $d_memployee['emps_mesID'];
				// 		$comp_name 		= $d_memployee['comp_name'].', '.$d_memployee['branch_name'];
				// 		$pos_particular = $d_memployee['mpos_particular'];
						
			
				// 	}
				// }else{
				// 	$emps_mesID 	= 0;
				// 	$comp_name 		= "Unknown";
				// 	$pos_particular = "Unknown";
				// }

				echo '
					<tr>
						<td class="text-center">'.$activecounter.'.</td>
						<td>'.strtoupper($employeeName).'</td>
						<td>'.$pyc_todeduct.'</td>
		            </tr>
				';


				// if($pcontricompgovID == 1){
				// 	//SSS
				// 	$overAllTotal 	= 0;
				// 	$q_mledgersss 	= "SELECT * FROM payrollmasterledger_sss WHERE '$salarypermonth' BETWEEN 
				// 					pmsss_amountStart and pmsss_amountTo";
				// 	$r_mledgersss 	= mysqli_query($conhris,$q_mledgersss) or die(mysql_error());
				// 	$d_mledgersss 	= mysqli_num_rows($r_mledgersss);
				// 	if($d_mledgersss > 0 ){
				// 		while($d_mledgersss = mysqli_fetch_assoc($r_mledgersss)) {
				// 			$eeshareamount 	= $d_mledgersss['pmsss_employeeTotal'];
				// 			$ershareamount 	= $d_mledgersss['pmsss_employerTotal'];
				// 		}
				// 	}else{
				// 		$eeshareamount 	= 0;
				// 		$ershareamount 	= 0;
				// 	}
				// 	$overAllTotal = $eeshareamount + $ershareamount;
				// 	if($salarypermonth == 0 || $egovn_particular === "*"){
				// 		echo '
				// 			<tr class="table-danger">
				// 				<td class="text-center">'.$activecounter.'.</td>
				// 				<td>'.strtoupper($employeeName).'</td>
				//                 <td>'.strtoupper($comp_name).'</td>
				//                 <td>'.strtoupper($pos_particular).'</td>
				//                 <td class="text-center">'.strtoupper($fgovpattern).'</td>
	 			// 				<td class="text-end">'.number_format($salarypermonth,2).'</td>
	 			// 				<td class="text-end">'.number_format($ershareamount,2).'</td>
				//                 <td class="text-end">'.number_format($eeshareamount,2).'</td>
				//                 <td class="text-end">'.number_format($overAllTotal,2).'</td>
				//             </tr>
				// 		';
				// 	}else{
				// 		echo '
				// 			<tr class="">
				// 				<td class="text-center">'.$activecounter.'.</td>
				// 				<td>'.strtoupper($employeeName).'</td>
				//                 <td>'.strtoupper($comp_name).'</td>
				//                 <td>'.strtoupper($pos_particular).'</td>
				//                 <td class="text-center">'.strtoupper($fgovpattern).'</td>
	 			// 				<td class="text-end">'.number_format($salarypermonth,2).'</td>
	 			// 				<td class="text-end">'.number_format($ershareamount,2).'</td>
				//                 <td class="text-end">'.number_format($eeshareamount,2).'</td>
				//                 <td class="text-end">'.number_format($overAllTotal,2).'</td>
				//             </tr>
				// 		';
				// 	}

				// }else if($pcontricompgovID == 2){
				// 	//Pag-IBIG

				// 	if($salarypermonth >= 15000){
				// 		$eeshareamount = 220;
				// 		$ershareamount = 220;
				// 	}else{
				// 		$eeshareamount = 200;
				// 		$ershareamount = 220;
				// 	}

				// 	$overAllTotal = $eeshareamount + $ershareamount;

				// 	if($salarypermonth == 0 || $egovn_particular === "*"){
				// 		echo '
				// 			<tr class="table-danger">
				// 				<td class="text-center">'.$activecounter.'.</td>
				// 				<td>'.strtoupper($employeeName).'</td>
				//                 <td>'.strtoupper($comp_name).'</td>
				//                 <td>'.strtoupper($pos_particular).'</td>
				//                 <td class="text-center">'.strtoupper($fgovpattern).'</td>
	 			// 				<td class="text-end">'.number_format($salarypermonth,2).'</td>
	 			// 				<td class="text-end">'.number_format($ershareamount,2).'</td>
				//                 <td class="text-end">'.number_format($eeshareamount,2).'</td>
				//                 <td class="text-end">'.number_format($overAllTotal,2).'</td>
				//             </tr>
				// 		';
				// 	}else{
				// 		echo '
				// 			<tr class="">
				// 				<td class="text-center">'.$activecounter.'.</td>
				// 				<td>'.strtoupper($employeeName).'</td>
				//                 <td>'.strtoupper($comp_name).'</td>
				//                 <td>'.strtoupper($pos_particular).'</td>
				//                 <td class="text-center">'.strtoupper($fgovpattern).'</td>
	 			// 				<td class="text-end">'.number_format($salarypermonth,2).'</td>
	 			// 				<td class="text-end">'.number_format($ershareamount,2).'</td>
				//                 <td class="text-end">'.number_format($eeshareamount,2).'</td>
				//                 <td class="text-end">'.number_format($overAllTotal,2).'</td>
				//             </tr>
				// 		';
				// 	}
						


				// }else if($pcontricompgovID == 3){

				// 	// PhilHealth
				// 	$checkerdoctor 	= 0;
				// 	$q_pmphilhealth = "SELECT * FROM masterfile_ledgerphilhealth WHERE '$salarypermonth' BETWEEN pmphl_amountStart and pmphl_amountTo";
				// 	$r_pmphilhealth = mysqli_query($conhris,$q_pmphilhealth) or die(mysql_error());
				// 	$d_pmphilhealth = mysqli_num_rows($r_pmphilhealth);
				// 	if($d_pmphilhealth > 0 ){
				// 		while($d_pmphilhealth = mysqli_fetch_assoc($r_pmphilhealth)) {
				// 			$pmphl_salarycreditTotal 	= $d_pmphilhealth['pmphl_salarycreditTotal'];
				// 			$pmphl_employeeTotal 		= $d_pmphilhealth['pmphl_employeeTotal'];
				// 			if($pmphl_salarycreditTotal >= 15000){
				// 				$eeshareamount 	= $pmphl_employeeTotal;
				// 				$q_bcdoctorate 	= "SELECT * FROM benefits_contributiondoctorate WHERE bcd_EmpID='$EmpID' and 
				// 								bcd_mgovID='$pcontricompgovID'";
				// 				$r_bcdoctorate 	= mysqli_query($conhris,$q_bcdoctorate) or die(mysql_error());
				// 				$d_bcdoctorate 	= mysqli_num_rows($r_bcdoctorate);
				// 				if($d_bcdoctorate > 0 ){
				// 					while($d_bcdoctorate = mysqli_fetch_assoc($r_bcdoctorate)) {
				// 						$checkerdoctor 	= $checkerdoctor + 1;
				// 						$eeshareamount 	= $d_bcdoctorate['bcd_amount'];
				// 						$ershareamount 	= $d_bcdoctorate['bcd_amount'];
				// 					}
				// 				}else{
				// 					$eeshareamount = $pmphl_employeeTotal;
				// 					$ershareamount = $pmphl_employeeTotal;
				// 				}

				// 			}else{
				// 				$eeshareamount = $pmphl_employeeTotal;
				// 				$ershareamount = $pmphl_employeeTotal;
				// 			}
				// 		}
				// 	}else{
				// 		$eeshareamount = 0;
				// 		$ershareamount = 0;
				// 	}

				// 	$overAllTotal = $eeshareamount + $ershareamount;

				// 	if($checkerdoctor == 1){
				// 		echo '
				// 			<tr class="table-primary">
				// 				<td class="text-center">'.$activecounter.'.</td>
				// 				<td>'.strtoupper($employeeName).'</td>
				//                 <td>'.strtoupper($comp_name).'</td>
				//                 <td>'.strtoupper($pos_particular).'</td>
				//                 <td class="text-center">'.strtoupper($fgovpattern).'</td>
	 			// 				<td class="text-end">'.number_format($salarypermonth,2).'</td>
	 			// 				<td class="text-end">'.number_format($ershareamount,2).'</td>
				//                 <td class="text-end">'.number_format($eeshareamount,2).'</td>
				//                 <td class="text-end">'.number_format($overAllTotal,2).'</td>
				//             </tr>
				// 		';
				// 	}else if($overAllTotal == 0 || $egovn_particular === "*"){
				// 		echo '
				// 			<tr class="table-danger">
				// 				<td class="text-center">'.$activecounter.'.</td>
				// 				<td>'.strtoupper($employeeName).'</td>
				//                 <td>'.strtoupper($comp_name).'</td>
				//                 <td>'.strtoupper($pos_particular).'</td>
				//                 <td class="text-center">'.strtoupper($fgovpattern).'</td>
	 			// 				<td class="text-end">'.number_format($salarypermonth,2).'</td>
	 			// 				<td class="text-end">'.number_format($ershareamount,2).'</td>
				//                 <td class="text-end">'.number_format($eeshareamount,2).'</td>
				//                 <td class="text-end">'.number_format($overAllTotal,2).'</td>
				//             </tr>
				// 		';
				// 	}else{
				// 		echo '
				// 			<tr class="">
				// 				<td class="text-center">'.$activecounter.'.</td>
				// 				<td>'.strtoupper($employeeName).'</td>
				//                 <td>'.strtoupper($comp_name).'</td>
				//                 <td>'.strtoupper($pos_particular).'</td>
				//                 <td class="text-center">'.strtoupper($fgovpattern).'</td>
	 			// 				<td class="text-end">'.number_format($salarypermonth,2).'</td>
	 			// 				<td class="text-end">'.number_format($ershareamount,2).'</td>
				//                 <td class="text-end">'.number_format($eeshareamount,2).'</td>
				//                 <td class="text-end">'.number_format($overAllTotal,2).'</td>
				//             </tr>
				// 		';
				// 	}


				// }else{

				// 	echo '
				// 		<tr class="">
				// 			<td class="text-center">'.$activecounter.'.</td>
				// 			<td>'.strtoupper($employeeName).'</td>
			    //             <td>'.strtoupper($comp_name).'</td>
			    //             <td>'.strtoupper($pos_particular).'</td>
			    //             <td colspan="5" class="text-end">-</td>
			    //         </tr>
				// 	';

				// }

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