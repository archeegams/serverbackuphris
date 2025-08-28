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
		$remittanceTotal 	= 0;
		// $q_pycontributions 	= "SELECT * FROM payroll_contributions as pyc, masterfile_employee as me WHERE pyc.pyc_EmpID=me.EmpID 
		// 					and pyc.pyc_compID='$pcontricompID' and pyc.pyc_mgovID='$pcontricompgovID' and pyc.pyc_status='active' and 
		// 					(pyc.pyc_periodPayroll BETWEEN '$firstDay' and '$lastDay') order by me.LName asc";

		echo '

			<thead class="table-dark">
                <tr>
                	<td class="text-center" width="2%">#</td>
                    <td class="" width="6%">MONTHLY</td>
                    <td width="18%">EMPLOYEE NAME</td>
                    ';

                    $q_mgovtheader = "SELECT * FROM masterfile_government WHERE mgov_status='active' and mgov_day!=0 order by mgov_id asc";
					$r_mgovtheader = mysqli_query($conhris,$q_mgovtheader) or die(mysql_error());
					$d_mgovtheader = mysqli_num_rows($r_mgovtheader);
					if($d_mgovtheader > 0 ){
						while($d_mgovtheader = mysqli_fetch_assoc($r_mgovtheader)) {
							$mgov_code 	= strtoupper($d_mgovtheader['mgov_code']);
							echo '
			                    <td class="text-center" width="8%">'.$mgov_code.' #</td>
			                    <td class="text-end" width="5%">EESHARE</td>
			                    <td class="text-end" width="5%">ERSHARE</td>
			                    <td class="text-end" width="5%">AMOUNT</td>
							';
						}
					}
                    
          	echo '
                </tr>
            </thead>
            <tbody>
		';


		$q_pycontributions 	= "SELECT DISTINCT(me.EmpID) FROM payroll_contributions as pyc, masterfile_employee as me WHERE 
							pyc.pyc_EmpID=me.EmpID and pyc.pyc_compID='$pcontricompID' and pyc.pyc_status='active' and 
							(pyc.pyc_periodPayroll BETWEEN '$firstDay' and '$lastDay') order by me.LName asc";
		$r_pycontributions 	= mysqli_query($conhris,$q_pycontributions) or die(mysql_error());
		$d_pycontributions 	= mysqli_num_rows($r_pycontributions);
		if($d_pycontributions > 0 ){
			while($d_pycontributions = mysqli_fetch_assoc($r_pycontributions)) {

				$activecounter 	= $activecounter + 1;
				$EmpID 		= $d_pycontributions['EmpID'];
				// $Monthly 	= $d_pycontributions['pyc_monthly'];
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$EmpID'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						if($d_employee['MName'] === ""){
							$employeeName = $d_employee['LName'].', '.$d_employee['FName'];
						}else{
							$employeeName = $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
						}
						$employeeName 	= str_replace("-", " - ", $employeeName);
					    $employeeName 	= strtoupper(strtolower($employeeName));
					    $employeeName 	= str_replace(" - ", "-", $employeeName);
					}
				}

				$q_mcontributions 	= "SELECT * FROM payroll_contributions WHERE pyc_EmpID='$EmpID' and 
									(pyc_periodPayroll BETWEEN '$firstDay' and '$lastDay') order by pyc_id asc limit 0,1";
				$r_mcontributions 	= mysqli_query($conhris,$q_mcontributions) or die(mysql_error());
				$d_mcontributions 	= mysqli_num_rows($r_mcontributions);
				if($d_mcontributions > 0 ){
					while($d_mcontributions = mysqli_fetch_assoc($r_mcontributions)) {
						$Monthly = $d_mcontributions['pyc_monthly'];
					}
				}else{
					$Monthly = 0;
				}

				echo '
					<tr>
						<td class="text-center">'.$activecounter.'</td>
						<td>'.number_format($Monthly,2).'</td>
						<td>'.$employeeName.'</td>
					';

					$q_mgovernment = "SELECT * FROM masterfile_government WHERE mgov_status='active' and mgov_day!=0 order by mgov_id asc";
					$r_mgovernment = mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
					$d_mgovernment = mysqli_num_rows($r_mgovernment);
					if($d_mgovernment > 0 ){
						while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
							$mgov_id 		= $d_mgovernment['mgov_id'];
							$mgov_patternID = $d_mgovernment['mgov_patternID'];
							$pattern 		= $d_mgovernment['mgov_patternID'];

							$q_egovtnumber 	= "SELECT * FROM employmentgovernment_number WHERE egovn_EmpID='$EmpID' and egovn_mgovID='$mgov_id'";
							$r_egovtnumber 	= mysqli_query($conhris,$q_egovtnumber) or die(mysql_error());
							$d_egovtnumber 	= mysqli_num_rows($r_egovtnumber);
							if($d_egovtnumber > 0 ){
								while($d_egovtnumber = mysqli_fetch_assoc($r_egovtnumber)) {
									$egovn_particular 	= $d_egovtnumber['egovn_particular'];
								}
							}else{
								$egovn_particular 	= "*";
							}

							// echo '<td>'.$egovn_particular.'</td>';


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

							echo '<td class="text-center">'.strtoupper($fgovpattern).'</td>';

							$q_pycontriindi = "SELECT * FROM payroll_contributions WHERE pyc_EmpID='$EmpID' and pyc_mgovID='$mgov_id' and 
											pyc_status='active' and (pyc_periodPayroll BETWEEN '$firstDay' and '$lastDay')";
							$r_pycontriindi = mysqli_query($conhris,$q_pycontriindi) or die(mysql_error());
							$d_pycontriindi = mysqli_num_rows($r_pycontriindi);
							if($d_pycontriindi > 0 ){
								while($d_pycontriindi = mysqli_fetch_assoc($r_pycontriindi)) {

									$pyc_todeduct 		= $d_pycontriindi['pyc_todeduct'];
									$pyc_employer 		= $d_pycontriindi['pyc_employer'];
									$pyc_category 		= $d_pycontriindi['pyc_category'];
									if($pyc_category === "deduct" || $pyc_category === "admin"){
										$empcontriTotal 	= $pyc_todeduct + $pyc_employer;
									}else{
										$empcontriTotal 	= 0;
									}

									$contributionTotal 	= $contributionTotal + $empcontriTotal;
									$remittanceTotal 	= $remittanceTotal + $empcontriTotal;

									echo '
										<td class="text-end">'.number_format($pyc_todeduct,2).'</td>
										<td class="text-end">'.number_format($pyc_employer,2).'</td>
										<td class="text-end">'.number_format($empcontriTotal,2).'</td>
									';

								}
							}else{
								echo '
									<td class="text-end">'.number_format(0,2).'</td>
									<td class="text-end">'.number_format(0,2).'</td>
									<td class="text-end">'.number_format(0,2).'</td>
								';
							}

						}
					}

				echo '
		        	</tr>
				';

			}

		}
		

		echo '
			<tr>
				<td colspan="2">TOTAL</td>
				<td class="text-end">'.number_format($remittanceTotal,2).'</td>
			';

			$q_mgovttotal = "SELECT * FROM masterfile_government WHERE mgov_status='active' and mgov_day!=0 order by mgov_id asc";
			$r_mgovttotal = mysqli_query($conhris,$q_mgovttotal) or die(mysql_error());
			$d_mgovttotal = mysqli_num_rows($r_mgovttotal);
			if($d_mgovttotal > 0 ){
				while($d_mgovttotal = mysqli_fetch_assoc($r_mgovttotal)) {
					$mgov_code 	= strtoupper($d_mgovttotal['mgov_code']);
					$mgov_id 	= $d_mgovttotal['mgov_id'];

					$q_pycontrisum 	= "SELECT IFNULL(SUM(pyc_todeduct+pyc_employer), 0) FROM payroll_contributions WHERE pyc_compID='$pcontricompID' and 
									pyc_category IN ('deduct','admin','pass') and pyc_mgovID='$mgov_id' and 
									(pyc_periodPayroll BETWEEN '$firstDay' and '$lastDay') and pyc_status='active'"; 
					$r_pycontrisum 	= mysqli_query($conhris,$q_pycontrisum) or die(mysql_error());
					$d_pycontrisum 	= mysqli_fetch_row($r_pycontrisum);
					$pycontritotal 	= $d_pycontrisum[0];
					echo '
	                    <td class="text-center" width="6%">'.$mgov_code.' TOTAL</td>
	                    <td colspan="3" class="text-end" width="6%">'.number_format($pycontritotal,2).'</td>
					';
				}
			}


				// <td class="text-end">'.number_format($contributionTotal,2).'</td>
	    echo '
	    	</tr>
	        </tbody>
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