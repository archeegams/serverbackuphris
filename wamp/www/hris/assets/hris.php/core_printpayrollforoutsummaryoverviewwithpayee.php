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

	if($master_key === 'showlistofforoutdeductionsummary'){

		$counter 			= 0;
		$totalAmount 		= 0;
		$payrollperiodStart = date('Y-m-d', strtotime($_SESSION['payrollperiodStart']));
		$payrollperiodEnd 	= date('Y-m-d', strtotime($_SESSION['payrollperiodEnd']));

		$resperiondDay		= date('d', strtotime($payrollperiodEnd));
		if($resperiondDay == 15){
			$resperiondpyDate = date("Y-m-t", strtotime($payrollperiodEnd));
		}else{
			$resperiondpyDate = date("Y-m-d", strtotime("+15 days", strtotime($payrollperiodEnd)));
		}

		$weeknumber 	= date('w', strtotime($resperiondpyDate));
		if($weeknumber == 0){
			$payrollDate = date('Y-m-d', strtotime('last Saturday', strtotime($resperiondpyDate)));
		}else{
			$payrollDate = date('Y-m-d', strtotime($resperiondpyDate));
		}

		echo '<thead class="table-dark">
				<tr>
					<td>DESCRIPTION</td>
					<td class="text-end" style="width:15%">AMOUNT</td>';
		echo '</tr>
			</thead>
			<tbody id="products-list">';

				$getcompID 	= '';

				if($config_area === "mgc"){

					$q_mcompany = "SELECT * FROM company";
					$r_mcompany = mysqli_query($conhris,$q_mcompany) or die(mysql_error());
					$d_mcompany = mysqli_num_rows($r_mcompany);
					if($d_mcompany > 0 ){
						while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
							$getcompID = $getcompID.', '.$d_mcompany['comp_id'];
						}
					}

				}else if($config_area === "affiliates"){

					$q_mcompany = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_mcompany = mysqli_query($conhris,$q_mcompany) or die(mysql_error());
					$d_mcompany = mysqli_num_rows($r_mcompany);
					if($d_mcompany > 0 ){
						while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
							$getcompID = $getcompID.', '.$d_mcompany['conreq_compID'];
						}
					}
				}

				$get_branch 	= substr($getcompID, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);
				
				$q_fodeductions = "SELECT * FROM masterfile_deductionout WHERE mdfo_category='forout' order by mdfo_particular asc";
				$r_fodeductions = mysqli_query($conhris,$q_fodeductions) or die(mysql_error());
				$d_fodeductions = mysqli_num_rows($r_fodeductions);
				if($d_fodeductions > 0 ){
					while($d_fodeductions = mysqli_fetch_assoc($r_fodeductions)) {

						$mdfo_id 			= $d_fodeductions['mdfo_id'];
						$mdfo_particular 	= $d_fodeductions['mdfo_particular'];
						$mdfo_payeeID 		= $d_fodeductions['mdfo_payeeID'];

						$q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$mdfo_payeeID'";
						$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
						$d_memployee = mysqli_num_rows($r_memployee);
						if($d_memployee > 0 ){
							while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

								if($d_memployee['MName'] === ""){
									$memployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
								}else{
									$memployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
								}
								$memployeeName 	= str_replace("-", " - ", $memployeeName);
							    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

								if($d_memployee['CallSign'] === '*'){
									$CallSign 	= '';
								}else{
									$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
								}

								$memployeeName = $memployeeName.''.$CallSign;
							}
						}else{
							$memployeeName = "* none *";
						}

						$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo 
									WHERE dfo.dfo_mdfoID='$mdfo_id' and dfo.dfo_id=pout.pout_dfoID and pout.pout_compID IN ('$selected_id') 
									and pout.pout_category IN ('deduct','admin') and pout.pout_status='active' and 
									pout.pout_periodStart='$payrollperiodStart' and pout.pout_periodEnd='$payrollperiodEnd'";
						$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
						$d_otpout 	= mysqli_fetch_row($r_otpout);
						$totalAmount 	= $totalAmount + round($d_otpout[0],2);

						if($d_otpout[0] != 0){

							$counter = $counter + 1;

							echo '
								<tr>
                                    <td class="text-start">
                                        <span class="fw-medium">'.strtoupper($mdfo_particular).'</span>
                                        <p class="text-muted mb-0">'.strtoupper($memployeeName).'</p>
                                    </td>
                                    <td class="text-end">'.number_format($d_otpout[0],2).'</td>
                                </tr>
							';

						}

					}
				}

				if($counter == 0){
					echo '<tr>';
						echo '<td class="text-center" colspan="2">No Available For out Deductions</td>';
					echo '</tr>';
				}

		echo '</tbody>';

		echo '*+*+*';

		echo '
            <tr class="border-bottom border-bottom-dashed fs-15">
                <td scope="row">TOTAL DEDUCTIONS</td>
                <th class="text-end">'.number_format($totalAmount,2).'</th>
            </tr>
        ';
		
        echo '*+*+*'.strtoupper(date('F d, Y', strtotime($payrollDate)));
        echo '*+*+*'.date('Ymd', strtotime($payrollDate));

	}

	include("conn_close.php");
	
 ?>