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

	if($master_key === 'showlistofmasterfileemployeeconverter'){

		$conpayrollStart 	= date('Y-m-d', strtotime($_SESSION['conpayrollStart']));
		$conpayrollEnd 		= date('Y-m-d', strtotime($_SESSION['conpayrollEnd']));
		$conpayrollcompID 	= $_SESSION['conpayrollcompID'];
		$conpayrollcompName = $_SESSION['conpayrollcompName'];
		$conpayrollconverID = $_SESSION['conpayrollconverID'];
		$conpyconverterName = $_SESSION['conpyconverterName'];

		$resperiondDay		= date('d', strtotime($conpayrollEnd));
		if($resperiondDay == 15){
			$resperiondpyDate = date("Y-m-t", strtotime($conpayrollEnd));
		}else{
			$resperiondpyDate = date("Y-m-d", strtotime("+15 days", strtotime($conpayrollEnd)));
		}
		$weeknumber 	= date('w', strtotime($resperiondpyDate));
		if($conpayrollconverID == 3){
			if($weeknumber == 0){
				$payrollDate = date('Y-m-d', strtotime('last Saturday', strtotime($resperiondpyDate)));
			}else{
				$payrollDate = date('Y-m-d', strtotime($resperiondpyDate));
			}
		}else{
			if($weeknumber == 0 || $weeknumber == 6){
				$payrollDate = date('Y-m-d', strtotime('last Friday', strtotime($resperiondpyDate)));
			}else{
				$payrollDate = date('Y-m-d', strtotime($resperiondpyDate));
			}
		}

		if($conpayrollconverID != 0){

			$q_mconverter 	= "SELECT * FROM masterfile_bankname WHERE mbn_id='$conpayrollconverID'";
			$r_mconverter 	= mysqli_query($conhris,$q_mconverter) or die(mysql_error());
			$d_mconverter 	= mysqli_num_rows($r_mconverter);
			if($d_mconverter > 0 ){
				while($d_mconverter = mysqli_fetch_assoc($r_mconverter)) {
					$mbn_format = $d_mconverter['mbn_format'];
				}
			}else{
				$mbn_format = "Unknown";
			}

		}else{

			$mbn_format = "separatelf";

		}

		echo '<thead class="table-dark">
                <tr>
                    <td width="2%" class="text-center">#</td>';

					if($mbn_format === "setfulllf"){
					   	echo '
					   		<td>EMPLOYEE NAME</td>
					   	';
					}else if($mbn_format === "separatelf"){
						echo '
					   		<td>LAST NAME</td>
					   		<td>FIRST NAME</td>
					   	';
					}else if($mbn_format === "setfullfl"){
						echo '
					   		<td>EMPLOYEE NAME</td>
					   	';
					}else if($mbn_format === "separatefl"){
					   	echo '
					   		<td>LAST NAME</td>
					   		<td>FIRST NAME</td>
					   	';
					}else{
						echo '
					   		<td>UNKNOWN</td>
					   	';
					}
                    echo '
                    <td class="text-center" width="15%">ACCOUNT #</td>
                    <td class="text-end" width="15%">SALARY</td>
                </tr>
            </thead>
            <tbody>';

		$totalAmount 	= 0;
		$counter 		= 0;

		if($config_area === "mgc"){

			if($conpayrollconverID != 0){

				$q_prysummary 	= "SELECT * FROM payroll_summary as prs, payroll_atmnumber as atm, masterfile_employee as me WHERE 
								prs.prs_converteratmID=atm.atm_id and atm.atm_mbnID='$conpayrollconverID' and prs.prs_EmpID=me.EmpID and 
								prs.prs_payrollStart='$conpayrollStart' and prs.prs_payrollEnd='$conpayrollEnd' 
								and prs.prs_status='closed' order by me.LName asc, me.FName asc";
			}else{

				$q_prysummary 	= "SELECT * FROM payroll_summary as prs, payroll_atmnumber as atm, masterfile_employee as me WHERE 
								prs.prs_converteratmID=atm.atm_id and prs.prs_EmpID=me.EmpID and prs.prs_payrollStart='$conpayrollStart' and 
								prs.prs_payrollEnd='$conpayrollEnd' and prs.prs_status='closed' order by me.LName asc, me.FName asc";

			}
			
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

			if($conpayrollconverID != 0){

				$q_prysummary 	= "SELECT * FROM payroll_summary as prs, payroll_atmnumber as atm, masterfile_employee as me WHERE 
								prs.prs_converteratmID=atm.atm_id and atm.atm_mbnID='$conpayrollconverID' and prs.prs_EmpID=me.EmpID and 
								prs.prs_compID IN ('$selected_id') and prs.prs_payrollStart='$conpayrollStart' and prs.prs_payrollEnd='$conpayrollEnd' 
								and prs.prs_status='closed' order by me.LName asc, me.FName asc";
			}else{

				$q_prysummary 	= "SELECT * FROM payroll_summary as prs, payroll_atmnumber as atm, masterfile_employee as me WHERE 
								prs.prs_converteratmID=atm.atm_id and prs.prs_EmpID=me.EmpID and prs.prs_compID IN ('$selected_id') and 
								prs.prs_payrollStart='$conpayrollStart' and prs.prs_payrollEnd='$conpayrollEnd' and prs.prs_status='closed' 
								order by me.LName asc, me.FName asc";

			}

				

		}

		$r_prysummary 	= mysqli_query($conhris,$q_prysummary) or die(mysql_error());
		$d_prysummary 	= mysqli_num_rows($r_prysummary);
		if($d_prysummary > 0 ){
			while($d_prysummary = mysqli_fetch_assoc($r_prysummary)) {

				$prs_EmpID 	= $d_prysummary['prs_EmpID'];
				$prs_atmNM 	= strtoupper($d_prysummary['atm_number']);
				$getfchar 	= substr($prs_atmNM, 0, 1);
					
				if($getfchar == 0){
					$prs_atmNM = htmlspecialchars_decode("'".$prs_atmNM, ENT_QUOTES);
				}

				$prs_atmID 	= $d_prysummary['prs_converteratmID'];
				$prs_netpay = round($d_prysummary['prs_netpay'],2);
				$totalAmount = $totalAmount + $prs_netpay;

				if($prs_netpay > 0){

					if($conpayrollconverID == 2){
						$counter = "D";
					}else{
						$counter = $counter + 1 .'.';
					}

					echo '
						<tr class="table-light">
							<td class="text-center">'.$counter.'</td>';

							$q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$prs_EmpID'";
							$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
							$d_memployee = mysqli_num_rows($r_memployee);
							if($d_memployee > 0 ){
								while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

									if($mbn_format === "setfulllf"){
									   	echo '
									   		<td>'.strtoupper($d_memployee['LName'].' '.$d_memployee['FName']).'</td>
									   	';
									}else if($mbn_format === "separatelf"){
										echo '
									   		<td>'.strtoupper($d_memployee['LName']).'</td>
									   		<td>'.strtoupper($d_memployee['FName']).'</td>
									   	';
									}else if($mbn_format === "setfullfl"){
										echo '
									   		<td>'.strtoupper($d_memployee['FName'].' '.$d_memployee['LName']).'</td>
									   	';
									}else if($mbn_format === "separatefl"){
									   	echo '
									   		<td>'.strtoupper($d_memployee['FName']).'</td>
									   		<td>'.strtoupper($d_memployee['LName']).'</td>
									   	';
									}else{
										echo '
									   		<td>UNKNOWN</td>
									   	';
									}
									
								}
							}
						echo '<td class="text-center">'.$prs_atmNM.'</td>';
						echo '<td class="text-end">'.str_replace(",", "", number_format($prs_netpay,2)).'</td>';

			                echo '
			            </tr>
					';
				}
					
				
			}
		}

		echo '</tbody>';
		echo '*+*+*';
		echo '
            <tr class="border-top border-top-dashed fs-15">
                <td scope="row">TOTAL AMOUNT</td>
                <th class="text-end">'.number_format($totalAmount,2).'</th>
            </tr>
        ';
        echo '*+*+*'.strtoupper(date('F d, Y', strtotime($payrollDate)));
        echo '*+*+*'.date('Ymd', strtotime($payrollDate));

	}

	include("conn_close.php");
	
 ?>