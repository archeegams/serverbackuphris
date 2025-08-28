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

		$activecounter 		= 0;
		$contributionTotal 	= 0;
		$q_pycontributions 	= "SELECT * FROM payroll_contributions as pyc, masterfile_employee as me WHERE pyc.pyc_EmpID=me.EmpID 
							and pyc.pyc_compID='$pcontricompID' and pyc.pyc_mgovID='$pcontricompgovID' and pyc.pyc_category IN ('deduct','admin','pass') 
							and pyc.pyc_status='active' and (pyc.pyc_periodPayroll BETWEEN '$firstDay' and '$lastDay') 
							order by me.LName asc, me.FName asc";
		$r_pycontributions 	= mysqli_query($conhris,$q_pycontributions) or die(mysql_error());
		$d_pycontributions 	= mysqli_num_rows($r_pycontributions);
		if($d_pycontributions > 0 ){
			while($d_pycontributions = mysqli_fetch_assoc($r_pycontributions)) {

				$activecounter 	= $activecounter + 1;
				$empcontriTotal = 0;
				$EmpID 			= $d_pycontributions['EmpID'];
				$AppID 			= $d_pycontributions['me_appID'];
				$pyc_serial 	= strtoupper($d_pycontributions['pyc_serial']);
				if($d_pycontributions['MName'] === ""){
					$employeeName = $d_pycontributions['LName'].' '.$d_pycontributions['FName'];
				}else{
					$employeeName = $d_pycontributions['LName'].', '.$d_pycontributions['FName'].' '.$d_pycontributions['MName'];
				}
				$employeeName 	= str_replace("-", " - ", $employeeName);
				$employeeName 	= str_replace(" - ", "-", $employeeName);

				$pyc_periodPayroll 	= strtoupper(date('M d, Y', strtotime($d_pycontributions['pyc_periodPayroll'])));
				$pyc_monthly 		= $d_pycontributions['pyc_monthly'];
				$pyc_todeduct 		= $d_pycontributions['pyc_todeduct'];
				$pyc_employer 		= $d_pycontributions['pyc_employer'];
				$pyc_category 		= $d_pycontributions['pyc_category'];
				if($pyc_category === "deduct" || $pyc_category === "admin"){
					$empcontriTotal 	= $pyc_todeduct + $pyc_employer;
				}else{
					$pyc_todeduct 		= 0;
					$pyc_employer 		= 0;
					$empcontriTotal 	= 0;
				}

				$contributionTotal 	= $contributionTotal + $empcontriTotal;

				$q_egovtnumber 	= "SELECT * FROM employmentgovernment_number WHERE egovn_EmpID='$EmpID' and egovn_mgovID='$pcontricompgovID'";
				$r_egovtnumber 	= mysqli_query($conhris,$q_egovtnumber) or die(mysql_error());
				$d_egovtnumber 	= mysqli_num_rows($r_egovtnumber);
				if($d_egovtnumber > 0 ){
					while($d_egovtnumber = mysqli_fetch_assoc($r_egovtnumber)) {
						$egovn_particular 	= $d_egovtnumber['egovn_particular'];
					}
				}else{
					$egovn_particular 	= "*";
				}

				$q_mgovernment = "SELECT * FROM masterfile_government WHERE mgov_id='$pcontricompgovID'";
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

						// <td>'.strtoupper($fgovpattern).'</td>

				if($empcontriTotal == 0){

					echo '
						<tr style="background-color: #ff6c6c !important">
							<td class="text-center">'.$activecounter.'</td>
							<td class="">'.$fgovpattern.'</td>
							<td>'.strtoupper($employeeName).'</td>
							<td class="text-center">'.$pyc_periodPayroll.'</td>
							<td class="text-end">'.number_format($pyc_monthly,2).'</td>
							<td class="text-end">'.number_format($pyc_todeduct,2).'</td>
							<td class="text-end">'.number_format($pyc_employer,2).'</td>
							<td class="text-end">'.number_format($empcontriTotal,2).'</td>
			            </tr>
					';

				}else{

					echo '
						<tr>
							<td class="text-center">'.$activecounter.'</td>
							<td class="">'.$fgovpattern.'</td>
							<td>'.strtoupper($employeeName).'</td>
							<td class="text-center">'.$pyc_periodPayroll.'</td>
							<td class="text-end">'.number_format($pyc_monthly,2).'</td>
							<td class="text-end">'.number_format($pyc_todeduct,2).'</td>
							<td class="text-end">'.number_format($pyc_employer,2).'</td>
							<td class="text-end">'.number_format($empcontriTotal,2).'</td>
			            </tr>
					';

				}

			}

		}

		echo '
			<tr>
				<td colspan="7">TOTAL</td>
				<td class="text-end">'.number_format($contributionTotal,2).'</td>
	        </tr>
		';

		// $q_pycontributions 	= "SELECT * FROM benefits_contributioncompany as pyc, masterfile_employee as me WHERE pyc.pyc_EmpID=me.EmpID 
		// 				and pyc.pyc_compID='$pcontricompID' and pyc.pyc_status='active' order by me.LName asc";
		// $r_pycontributions 	= mysqli_query($conhris,$q_pycontributions) or die(mysql_error());
		// $d_pycontributions 	= mysqli_num_rows($r_pycontributions);
		// if($d_pycontributions > 0 ){
		// 	while($d_pycontributions = mysqli_fetch_assoc($r_pycontributions)) {

		// 		$activecounter 	= $activecounter + 1;
		// 		$EmpID 			= $d_pycontributions['EmpID'];
		// 		$AppID 			= $d_pycontributions['me_appID'];
		// 		if($d_pycontributions['MName'] === ""){
		// 			$employeeName = $d_pycontributions['FName'].' '.$d_pycontributions['LName'];
		// 		}else{
		// 			$employeeName = $d_pycontributions['FName'].' '.substr($d_pycontributions['MName'],0,1).'. '.$d_pycontributions['LName'];
		// 		}
		// 		$employeeName 	= str_replace("-", " - ", $employeeName);
		// 		$employeeName 	= str_replace(" - ", "-", $employeeName);

		// 		$q_egovtnumber 	= "SELECT * FROM payroll_contributions WHERE pyc_EmpID='$EmpID' and 
		// 						pyc_mgovID='$pcontricompgovID' and (pyc_periodPayroll BETWEEN '$firstDay' and '$lastDay')";
		// 		$r_egovtnumber 	= mysqli_query($conhris,$q_egovtnumber) or die(mysql_error());
		// 		$d_egovtnumber 	= mysqli_num_rows($r_egovtnumber);
		// 		if($d_egovtnumber > 0 ){
		// 			while($d_egovtnumber = mysqli_fetch_assoc($r_egovtnumber)) {
		// 				$pyc_todeduct 	= number_format($d_egovtnumber['pyc_todeduct']);
		// 			}
		// 		}else{
		// 			$pyc_todeduct = "*";
		// 		}


		// 		echo '
		// 			<tr>
		// 				<td class="text-center">'.$activecounter.'.</td>
		// 				<td>'.strtoupper($employeeName).'</td>
		// 				<td>'.$pyc_todeduct.'</td>
		//             </tr>
		// 		';



		// 	}
		// }else{

		// 	echo '
		// 		<tr>
		// 			<td colspan="9" class="text-center">* no data found *</td>
		//         </tr>
		// 	';

		// }

	}


	include("conn_close.php");
	
 ?>