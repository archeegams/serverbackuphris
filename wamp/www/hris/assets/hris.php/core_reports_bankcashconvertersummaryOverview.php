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


	if($master_key === 'showlistofbankcashconvertersummary'){

		$counter 			= 0;
		$totalAmount 		= 0;
		$compID 			= $_POST["compID"];
		$compCategory 		= $_POST["compCategory"];
		
		$compName 			= $_POST["compName"];
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));

		echo '<thead class="table-dark">
				<tr>
					<td>DESCRIPTION</td>';
					$q_mconverter 	= "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_id asc";
					$r_mconverter 	= mysqli_query($conhris,$q_mconverter) or die(mysql_error());
					$d_mconverter 	= mysqli_num_rows($r_mconverter);
					if($d_mconverter > 0 ){
						while($d_mconverter = mysqli_fetch_assoc($r_mconverter)) {
							echo '<td class="text-center"  style="vertical-align:middle, width:15%">'.strtoupper($d_mconverter['mbn_code']).'</td>';
						}
					}
			echo '<td class="text-center">FOR-OUT</td>';
		echo '</tr>
			</thead>
			<tbody class="list">';

			if($compCategory === "admin"){

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM company WHERE comp_id='$compID' or comp_linkID='$compID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {

						$comp_id 	= $d_sbranch['comp_id'];
						$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_category IN ('main','affiliateadmin') and 
									branch_baID='1' and branch_status='active' order by branch_id asc";
						$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
						$d_branch 	= mysqli_num_rows($r_branch);
						if($d_branch > 0 ){
							while($d_branch = mysqli_fetch_assoc($r_branch)) {
								$get_branchid = $get_branchid.', '.$d_branch['branch_id'];
					    	}
						}
						// $get_branchid = $get_branchid.', '.$d_sbranch['comp_id'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);
				$companyName 	= $compName.', ADMIN';

				echo '
					<tr>
		                <td class="price">'.strtoupper($companyName).'</td>';

		                $q_mconverter 	= "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_id asc";
						$r_mconverter 	= mysqli_query($conhris,$q_mconverter) or die(mysql_error());
						$d_mconverter 	= mysqli_num_rows($r_mconverter);
						if($d_mconverter > 0 ){
							while($d_mconverter = mysqli_fetch_assoc($r_mconverter)) {

								$atm_mbnID 		= $d_mconverter['mbn_id'];
								$mbn_particular = strtoupper($d_mconverter['mbn_particular']);
								$q_pycsummary 	= "SELECT IFNULL(SUM(prs_netpay),0) FROM payroll_summary as prs, payroll_atmnumber as atm WHERE 
												prs.prs_converteratmID=atm.atm_id and prs.prs_EmpID!=0 and prs.prs_branchID IN ('$selected_id') and 
												prs.prs_status='closed' and prs.prs_payrollStart='$resperiondstart' and 
												prs.prs_payrollEnd='$resperiondend' and atm.atm_mbnID='$atm_mbnID'";
								$r_pycsummary 	= mysqli_query($conhris,$q_pycsummary) or die(mysql_error());
								$d_pycsummary 	= mysqli_fetch_row($r_pycsummary);
								$summaryTotal 	= round($d_pycsummary[0],2);
								$totalAmount 	= $totalAmount + $summaryTotal;
								echo '
									<td class="text-center">
										<a href="#'.$compID.''.$atm_mbnID.'" class="p-0"
											id="bankgeneration*+*+*'.
											$compID.'*+*+*'.
											$companyName.'*+*+*'.
											$resperiondstart.'*+*+*'.
											$resperiondend.'*+*+*'.
											$atm_mbnID.'*+*+*'.
											$mbn_particular.'*+*+*'.
											$compCategory.'*+*+*'.
											$summaryTotal.'*+*+*admin">
											<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($summaryTotal,2).'</p>
										</a>
									</td>
								';

							}
						}
						

						$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo, 
									masterfile_deductionout as mdfo WHERE mdfo.mdfo_id=dfo.dfo_mdfoID and dfo.dfo_id=pout.pout_dfoID and 
									pout.pout_branchID IN ('$selected_id') and mdfo.mdfo_category='forout' and pout.pout_category NOT IN ('pass') and 
									pout.pout_status='active' and pout.pout_periodStart='$resperiondstart' and pout.pout_periodEnd='$resperiondend'";
						$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
						$d_otpout 	= mysqli_fetch_row($r_otpout);
						$totalAmount 	= $totalAmount + round($d_otpout[0],2);
						echo '
							<td class="text-center">
								<a href="#'.$compID.''.$atm_mbnID.'" class="p-0"
									id="payrollforout*+*+*'.
									$compID.'*+*+*'.
									$companyName.'*+*+*'.
									$resperiondstart.'*+*+*'.
									$resperiondend.'*+*+*'.
									$atm_mbnID.'*+*+*forout*+*+*'.
									$compCategory.'*+*+*'.
									round($d_otpout[0],2).'*+*+*admin">
									<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($d_otpout[0],2).'</p>
								</a>
							</td>
						';

		        echo '</tr>';

		        $get_branchid = '';
				$q_sbranch = "SELECT * FROM company WHERE comp_id='$compID' or comp_linkID='$compID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {

						$comp_id 	= $d_sbranch['comp_id'];
						$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_category IN ('branch') and 
									branch_baID='1' and branch_status='active' order by branch_id asc";
						$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
						$d_branch 	= mysqli_num_rows($r_branch);
						if($d_branch > 0 ){
							while($d_branch = mysqli_fetch_assoc($r_branch)) {
								$get_branchid = $get_branchid.', '.$d_branch['branch_id'];
					    	}
						}
						// $get_branchid = $get_branchid.', '.$d_sbranch['comp_id'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);
				$companyName 	= $compName.', CDO BRANCHES';

		        echo '
					<tr>
		                <td class="price">'.strtoupper($companyName).'</td>';

		                $q_mconverter 	= "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_id asc";
						$r_mconverter 	= mysqli_query($conhris,$q_mconverter) or die(mysql_error());
						$d_mconverter 	= mysqli_num_rows($r_mconverter);
						if($d_mconverter > 0 ){
							while($d_mconverter = mysqli_fetch_assoc($r_mconverter)) {

								$atm_mbnID 		= $d_mconverter['mbn_id'];
								$mbn_particular = strtoupper($d_mconverter['mbn_particular']);
								$q_pycsummary 	= "SELECT IFNULL(SUM(prs_netpay),0) FROM payroll_summary as prs, payroll_atmnumber as atm WHERE 
												prs.prs_converteratmID=atm.atm_id and prs.prs_EmpID!=0 and prs.prs_branchID IN ('$selected_id') and 
												prs.prs_status='closed' and prs.prs_payrollStart='$resperiondstart' and 
												prs.prs_payrollEnd='$resperiondend' and atm.atm_mbnID='$atm_mbnID'";
								$r_pycsummary 	= mysqli_query($conhris,$q_pycsummary) or die(mysql_error());
								$d_pycsummary 	= mysqli_fetch_row($r_pycsummary);
								$summaryTotal 	= round($d_pycsummary[0],2);
								$totalAmount 	= $totalAmount + $summaryTotal;
								echo '
									<td class="text-center">
										<a href="#'.$compID.''.$atm_mbnID.'" class="p-0"
											id="bankgeneration*+*+*'.
											$compID.'*+*+*'.
											$companyName.'*+*+*'.
											$resperiondstart.'*+*+*'.
											$resperiondend.'*+*+*'.
											$atm_mbnID.'*+*+*'.
											$mbn_particular.'*+*+*'.
											$compCategory.'*+*+*'.
											$summaryTotal.'*+*+*cdobranch">
											<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($summaryTotal,2).'</p>
										</a>
									</td>
								';

							}
						}
						

						$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo, 
									masterfile_deductionout as mdfo WHERE mdfo.mdfo_id=dfo.dfo_mdfoID and dfo.dfo_id=pout.pout_dfoID and 
									pout.pout_branchID IN ('$selected_id') and mdfo.mdfo_category='forout' and pout.pout_category NOT IN ('pass') and 
									pout.pout_status='active' and pout.pout_periodStart='$resperiondstart' and pout.pout_periodEnd='$resperiondend'";
						$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
						$d_otpout 	= mysqli_fetch_row($r_otpout);
						$totalAmount 	= $totalAmount + round($d_otpout[0],2);
						echo '
							<td class="text-center">
								<a href="#'.$compID.''.$atm_mbnID.'" class="p-0"
									id="payrollforout*+*+*'.
									$compID.'*+*+*'.
									$companyName.'*+*+*'.
									$resperiondstart.'*+*+*'.
									$resperiondend.'*+*+*'.
									$atm_mbnID.'*+*+*forout*+*+*'.
									$compCategory.'*+*+*'.
									round($d_otpout[0],2).'*+*+*cdobranch">
									<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($d_otpout[0],2).'</p>
								</a>
							</td>
						';

		        echo '</tr>';

		        $get_branchid = '';
				$q_sbranch = "SELECT * FROM company WHERE comp_id='$compID' or comp_linkID='$compID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {

						$comp_id 	= $d_sbranch['comp_id'];
						$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_category IN ('branch') and 
									branch_baID!=1 and branch_status='active' order by branch_id asc";
						$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
						$d_branch 	= mysqli_num_rows($r_branch);
						if($d_branch > 0 ){
							while($d_branch = mysqli_fetch_assoc($r_branch)) {
								$get_branchid = $get_branchid.', '.$d_branch['branch_id'];
					    	}
						}
						// $get_branchid = $get_branchid.', '.$d_sbranch['comp_id'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);
				$companyName 	= $compName.', PROVINCIAL BRANCH';

				echo '
					<tr>
		                <td class="price">'.strtoupper($companyName).'</td>';

		                $q_mconverter 	= "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_id asc";
						$r_mconverter 	= mysqli_query($conhris,$q_mconverter) or die(mysql_error());
						$d_mconverter 	= mysqli_num_rows($r_mconverter);
						if($d_mconverter > 0 ){
							while($d_mconverter = mysqli_fetch_assoc($r_mconverter)) {

								$atm_mbnID 		= $d_mconverter['mbn_id'];
								$mbn_particular = strtoupper($d_mconverter['mbn_particular']);
								$q_pycsummary 	= "SELECT IFNULL(SUM(prs_netpay),0) FROM payroll_summary as prs, payroll_atmnumber as atm WHERE 
												prs.prs_converteratmID=atm.atm_id and prs.prs_EmpID!=0 and prs.prs_branchID IN ('$selected_id') and 
												prs.prs_status='closed' and prs.prs_payrollStart='$resperiondstart' and 
												prs.prs_payrollEnd='$resperiondend' and atm.atm_mbnID='$atm_mbnID'";
								$r_pycsummary 	= mysqli_query($conhris,$q_pycsummary) or die(mysql_error());
								$d_pycsummary 	= mysqli_fetch_row($r_pycsummary);
								$summaryTotal 	= round($d_pycsummary[0],2);
								$totalAmount 	= $totalAmount + $summaryTotal;
								echo '
									<td class="text-center">
										<a href="#'.$compID.''.$atm_mbnID.'" class="p-0"
											id="bankgeneration*+*+*'.
											$compID.'*+*+*'.
											$companyName.'*+*+*'.
											$resperiondstart.'*+*+*'.
											$resperiondend.'*+*+*'.
											$atm_mbnID.'*+*+*'.
											$mbn_particular.'*+*+*'.
											$compCategory.'*+*+*'.
											$summaryTotal.'*+*+*provincialbranch">
											<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($summaryTotal,2).'</p>
										</a>
									</td>
								';

							}
						}
						

						$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo, 
									masterfile_deductionout as mdfo WHERE mdfo.mdfo_id=dfo.dfo_mdfoID and dfo.dfo_id=pout.pout_dfoID and 
									pout.pout_branchID IN ('$selected_id') and mdfo.mdfo_category='forout' and pout.pout_category NOT IN ('pass') and 
									pout.pout_status='active' and pout.pout_periodStart='$resperiondstart' and pout.pout_periodEnd='$resperiondend'";
						$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
						$d_otpout 	= mysqli_fetch_row($r_otpout);
						$totalAmount 	= $totalAmount + round($d_otpout[0],2);
						echo '
							<td class="text-center">
								<a href="#'.$compID.''.$atm_mbnID.'" class="p-0"
									id="payrollforout*+*+*'.
									$compID.'*+*+*'.
									$companyName.'*+*+*'.
									$resperiondstart.'*+*+*'.
									$resperiondend.'*+*+*'.
									$atm_mbnID.'*+*+*forout*+*+*'.
									$compCategory.'*+*+*'.
									round($d_otpout[0],2).'*+*+*provincialbranch">
									<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($d_otpout[0],2).'</p>
								</a>
							</td>
						';

		        echo '</tr>';

			}else{

				echo '
					<tr>
		                <td class="price">'.strtoupper($compName).'</td>';

		                $q_mconverter 	= "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_id asc";
						$r_mconverter 	= mysqli_query($conhris,$q_mconverter) or die(mysql_error());
						$d_mconverter 	= mysqli_num_rows($r_mconverter);
						if($d_mconverter > 0 ){
							while($d_mconverter = mysqli_fetch_assoc($r_mconverter)) {

								$atm_mbnID 		= $d_mconverter['mbn_id'];
								$mbn_particular = strtoupper($d_mconverter['mbn_particular']);
								$q_pycsummary 	= "SELECT IFNULL(SUM(prs_netpay),0) FROM payroll_summary as prs, payroll_atmnumber as atm WHERE 
												prs.prs_converteratmID=atm.atm_id and prs.prs_EmpID!=0 and prs.prs_compID='$compID' and 
												prs.prs_status='closed' and prs.prs_payrollStart='$resperiondstart' and 
												prs.prs_payrollEnd='$resperiondend' and atm.atm_mbnID='$atm_mbnID'";
								$r_pycsummary 	= mysqli_query($conhris,$q_pycsummary) or die(mysql_error());
								$d_pycsummary 	= mysqli_fetch_row($r_pycsummary);
								$summaryTotal 	= round($d_pycsummary[0],2);
								$totalAmount 	= $totalAmount + $summaryTotal;
								echo '
									<td class="text-center">
										<a href="#'.$compID.''.$atm_mbnID.'" class="p-0"
											id="bankgeneration*+*+*'.
											$compID.'*+*+*'.
											$compName.'*+*+*'.
											$resperiondstart.'*+*+*'.
											$resperiondend.'*+*+*'.
											$atm_mbnID.'*+*+*'.
											$mbn_particular.'*+*+*'.
											$compCategory.'*+*+*'.
											$summaryTotal.'*+*+*'.
											$compCategory.'">
											<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($summaryTotal,2).'</p>
										</a>
									</td>
								';

							}
						}
						

						$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo, 
									masterfile_deductionout as mdfo WHERE mdfo.mdfo_id=dfo.dfo_mdfoID and dfo.dfo_id=pout.pout_dfoID and 
									pout.pout_compID='$compID' and mdfo.mdfo_category='forout' and pout.pout_category NOT IN ('pass') and 
									pout.pout_status='active' and pout.pout_periodStart='$resperiondstart' and pout.pout_periodEnd='$resperiondend'";
						$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
						$d_otpout 	= mysqli_fetch_row($r_otpout);
						$totalAmount 	= $totalAmount + round($d_otpout[0],2);
						echo '
							<td class="text-center">
								<a href="#'.$compID.''.$atm_mbnID.'" class="p-0"
									id="payrollforout*+*+*'.
									$compID.'*+*+*'.
									$compName.'*+*+*'.
									$resperiondstart.'*+*+*'.
									$resperiondend.'*+*+*'.
									$atm_mbnID.'*+*+*forout*+*+*'.
									$compCategory.'*+*+*'.
									round($d_otpout[0],2).'*+*+*'.
									$compCategory.'">
									<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($d_otpout[0],2).'</p>
								</a>
							</td>
						';

		        echo '</tr>';

			}

		echo '</tbody>';

		echo '#*#*#'.number_format($totalAmount,2);
	}

	if($master_key === 'payrollsummaryoverviewbydetails'){

		$_SESSION['payrollcompanyID'] 		=  $_POST["payrollCompID"];

		$_SESSION['payrollperiodStart'] =  $_POST["payrollStart"];
		$_SESSION['payrollperiodEnd'] 	=  $_POST["payrollEnd"];
		$_SESSION['payrollcompanyName'] =  $_POST["payrollCompName"];
		$_SESSION['payrollpaymentID'] 	=  $_POST["payrollbankID"];
		$_SESSION['payrollpaymentDesc'] =  $_POST["payrollbankNm"];
		$_SESSION['payrollcompanyctgy'] =  $_POST["companycategory"];
		$_SESSION['payrollAmount'] 		=  $_POST["payrollAmount"];
		$_SESSION['payrollCategory'] 	=  $_POST["payrollCategory"];

		$_SESSION['headercompID'] 		=  $_POST["payrollCompID"];

		echo "successpayrollsummaryoverviewbydetails";

	}

	if($master_key === 'payrollsummaryoverviewallcompany'){

		$_SESSION['payrollperiodStart'] =  $_POST["pylperiodStart"];
		$_SESSION['payrollperiodEnd'] 	=  $_POST["pylperiodEnd"];
		$_SESSION['payrollcompanyID'] 	=  $_POST["companyID"];
		$_SESSION['payrollcompanyctgy'] =  $_POST["companyCategory"];
		$_SESSION['payrollcompanyName'] =  $_POST["companyName"];
		$_SESSION['headercompID'] 		=  $_POST["companyID"];
		echo "successpayrollsummaryoverviewallcompany";

	}

	if($master_key === 'payrollsummaryoverviewpercompany'){

		$_SESSION['payrollperiodStart'] =  $_POST["pylperiodStart"];
		$_SESSION['payrollperiodEnd'] 	=  $_POST["pylperiodEnd"];
		$_SESSION['payrollcompanyID'] 	=  $_POST["companyID"];
		$_SESSION['payrollcompanyctgy'] =  $_POST["companyCategory"];
		$_SESSION['payrollcompanyName'] =  $_POST["companyName"];
		$_SESSION['headercompID'] 		=  $_POST["companyID"];
		echo "successpayrollsummaryoverviewpercompany";

	}

	include("conn_close.php");
	
 ?>