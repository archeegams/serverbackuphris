<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$createdBy 		= $_SESSION['hris_EmpID'];
	$createdAt		= date('Y/m/d H:i:s');
	$periodYear 	= date('Y');

	if($master_key === 'selectlistofmasterfilecompanyonlyfirstresult'){

		if($config_area === "mgc"){

			$q_company 	= "SELECT * FROM company WHERE comp_category IN ('admin','standalone') and comp_status='active' 
						order by comp_id asc limit 0,1";

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_mcompany = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_mcompany = mysqli_query($conhris,$q_mcompany) or die(mysql_error());
				$d_mcompany = mysqli_num_rows($r_mcompany);
				if($d_mcompany > 0 ){
					while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
						$getcompID = $d_mcompany['conreq_compID'];
					}
				}
				$selected_id = $getcompID;

			}else{

				$getcompID 	= '';
				$q_mcompany = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_mcompany = mysqli_query($conhris,$q_mcompany) or die(mysql_error());
				$d_mcompany = mysqli_num_rows($r_mcompany);
				if($d_mcompany > 0 ){
					while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
						$getcompID = $getcompID.', '.$d_mcompany['conreq_compID'];
					}
				}
				$get_branch 	= substr($getcompID, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and comp_category IN ('admin','standalone') and 
						comp_status='active' order by comp_id asc limit 0,1";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo $d_company['comp_id'].'*+*+*'.$d_company['comp_category'];
			}
		}else{
			echo 0;
		}

	}

	if($master_key === 'selectlistofmasterfilecompanyonly'){

		if($config_area === "mgc"){

			$q_company 	= "SELECT * FROM company WHERE comp_category IN ('admin','standalone') and comp_status='active' 
						order by comp_id asc";

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_mcompany = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_mcompany = mysqli_query($conhris,$q_mcompany) or die(mysql_error());
				$d_mcompany = mysqli_num_rows($r_mcompany);
				if($d_mcompany > 0 ){
					while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
						$getcompID = $d_mcompany['conreq_compID'];
					}
				}
				$selected_id = $getcompID;

			}else{

				$getcompID = '';
				$q_mcompany = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_mcompany = mysqli_query($conhris,$q_mcompany) or die(mysql_error());
				$d_mcompany = mysqli_num_rows($r_mcompany);
				if($d_mcompany > 0 ){
					while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
						$getcompID = $getcompID.', '.$d_mcompany['conreq_compID'];
					}
				}
				$get_branch 	= substr($getcompID, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and comp_category IN ('admin','standalone') 
						and comp_status='active' order by comp_id asc";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'*+*+*'.$d_company['comp_category'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}else{
			echo '<option id="0*+*+*error">No Available Company</option>';

		}

	}


	if($master_key === 'showlistofforoutdeductionsummary'){

		$counter 			= 0;
		$totalAmount 		= 0;
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));

		echo '<thead class="table-dark">
				<tr>
					<td>DESCRIPTION</td>
					<td class="text-end">AMOUNT</td>';
		echo '</tr>
			</thead>
			<tbody class="list">';

				$getcompID 	= '';

				if($config_area === "mgc"){

					$q_mcompany = "SELECT * FROM company order by comp_id asc";
					$r_mcompany = mysqli_query($conhris,$q_mcompany) or die(mysql_error());
					$d_mcompany = mysqli_num_rows($r_mcompany);
					if($d_mcompany > 0 ){
						while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
							$getcompID = $getcompID.','.$d_mcompany['comp_id'];
						}
					}

				}else if($config_area === "affiliates"){

					$q_mcompany = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID' order by conreq_compID asc";
					$r_mcompany = mysqli_query($conhris,$q_mcompany) or die(mysql_error());
					$d_mcompany = mysqli_num_rows($r_mcompany);
					if($d_mcompany > 0 ){
						while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
							$getcompID = $getcompID.','.$d_mcompany['conreq_compID'];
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

								$memployeeName 	= $memployeeName.''.$CallSign;
							}
						}else{
							$memployeeName 	= "Unknown Payee";
						}

						$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo 
									WHERE dfo.dfo_mdfoID='$mdfo_id' and dfo.dfo_id=pout.pout_dfoID and pout.pout_compID IN ('$selected_id') 
									and pout.pout_category IN ('deduct','admin') and pout.pout_status='active' and 
									pout.pout_periodStart='$resperiondstart' and pout.pout_periodEnd='$resperiondend'";
						$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
						$d_otpout 	= mysqli_fetch_row($r_otpout);
						$totalAmount 	= $totalAmount + round($d_otpout[0],2);

						if($d_otpout[0] != 0){

							$counter = $counter + 1;
							echo '<tr>';
								echo '<td class="price">'.strtoupper($mdfo_particular).'</td>';
								echo '<td class="text-end">
										<a href="#'.str_replace(" ", "", $mdfo_particular).'" class="p-0"
											id="foroutgeneration*+*+*'.
											$selected_id.'*+*+*'.
											$resperiondstart.'*+*+*'.
											$resperiondend.'*+*+*'.
											$mdfo_id.'*+*+*'.
											$mdfo_particular.'*+*+*'.
											$d_otpout[0].'*+*+*'.
											$memployeeName.'">
											<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($d_otpout[0],2).'</p>
										</a>
									</td>';
							echo '</tr>';

						}

					}
				}


				if($counter == 0){
					echo '<tr>';
						echo '<td class="text-center" colspan="2">No Available For out Deductions</td>';
					echo '</tr>';
				}

		echo '</tbody>';

		echo '#*#*#'.number_format($totalAmount,2);
	}

	if($master_key === 'deductionsummaryoverviewbydetails'){

		$_SESSION['deductioncompID'] 	=  $_POST["deductioncompID"];
		$_SESSION['payrollperiodStart'] =  $_POST["payrollStart"];
		$_SESSION['payrollperiodEnd'] 	=  $_POST["payrollEnd"];
		$_SESSION['deductionID'] 		=  $_POST["deductionID"];
		$_SESSION['deductionDesc'] 		=  $_POST["deductionDesc"];
		$_SESSION['deducitonAmount'] 	=  $_POST["deducitonAmount"];
		$_SESSION['deductionpayeeName'] =  $_POST["memployeeName"];
		$_SESSION['headercompID'] 		=  $_SESSION["company_id"];
		echo "successdeductionsummaryoverviewbydetails";

	}

	if($master_key === 'payrollforoutsummaryoverview'){

		$_SESSION['payrollperiodStart'] =  $_POST["resperiondstart"];
		$_SESSION['payrollperiodEnd'] 	=  $_POST["resperiondend"];
		$_SESSION['headercompID'] 		=  $_SESSION["company_id"];
		echo "successpayrollforoutsummaryoverview";

	}

	include("conn_close.php");
	
 ?>