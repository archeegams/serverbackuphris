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

	if($master_key === 'showlistofpayrollsummaryoverview'){

		$counter 			= 0;
		$totalAmount 		= 0;
		$tmmciprovincial 	= 0;
		$payrollperiodStart = date('Y-m-d', strtotime($_SESSION['payrollperiodStart']));
		$payrollperiodEnd 	= date('Y-m-d', strtotime($_SESSION['payrollperiodEnd']));
		$payrollcompanyID 	= $_SESSION['payrollcompanyID'];
		$payrollcompanyName = $_SESSION['payrollcompanyName'];
		$payrollcompanyctgy = $_SESSION['payrollcompanyctgy'];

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

						$compID 		= $d_company['comp_id'];
						$compCategory 	= $d_company['comp_category'];
						$compName 		= strtoupper($d_company['comp_name']);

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
															prs.prs_status='closed' and prs.prs_payrollStart='$payrollperiodStart' and 
															prs.prs_payrollEnd='$payrollperiodEnd' and atm.atm_mbnID='$atm_mbnID'";
											$r_pycsummary 	= mysqli_query($conhris,$q_pycsummary) or die(mysql_error());
											$d_pycsummary 	= mysqli_fetch_row($r_pycsummary);
											$summaryTotal 	= round($d_pycsummary[0],2);
											$totalAmount 	= $totalAmount + $summaryTotal;
											if($summaryTotal == 0){
												echo '
													<td class="text-center">
														<p class="fw-medium text-truncate mb-0 text-dark"></p>
													</td>
												';
											}else{
												echo '
													<td class="text-center">
														<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($summaryTotal,2).'</p>
													</td>
												';
											}

										}
									}
									

									$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo, 
												masterfile_deductionout as mdfo WHERE mdfo.mdfo_id=dfo.dfo_mdfoID and dfo.dfo_id=pout.pout_dfoID and 
												pout.pout_branchID IN ('$selected_id') and mdfo.mdfo_category='forout' and pout.pout_category NOT IN ('pass') and 
												pout.pout_status='active' and pout.pout_periodStart='$payrollperiodStart' and pout.pout_periodEnd='$payrollperiodEnd'";
									$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
									$d_otpout 	= mysqli_fetch_row($r_otpout);
									if($d_otpout[0] == 0){
										echo '
											<td class="text-center">
												<p class="fw-medium text-truncate mb-0 text-dark"></p>
											</td>
										';
									}else{
										echo '
											<td class="text-center">
												<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($d_otpout[0],2).'</p>
											</td>
										';
									}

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
											$q_pycsummary 	= "SELECT IFNULL(SUM(prs_netpay),0) FROM payroll_summary as prs, payroll_atmnumber as atm WHERE 
															prs.prs_converteratmID=atm.atm_id and prs.prs_EmpID!=0 and prs.prs_branchID IN ('$selected_id') and 
															prs.prs_status='closed' and prs.prs_payrollStart='$payrollperiodStart' and 
															prs.prs_payrollEnd='$payrollperiodEnd' and atm.atm_mbnID='$atm_mbnID'";
											$r_pycsummary 	= mysqli_query($conhris,$q_pycsummary) or die(mysql_error());
											$d_pycsummary 	= mysqli_fetch_row($r_pycsummary);
											$summaryTotal 	= round($d_pycsummary[0],2);
											$totalAmount 	= $totalAmount + $summaryTotal;
											if($summaryTotal == 0){
												echo '
													<td class="text-center">
														<p class="fw-medium text-truncate mb-0 text-dark"></p>
													</td>
												';
											}else{
												echo '
													<td class="text-center">
														<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($summaryTotal,2).'</p>
													</td>
												';
											}

										}
									}
									

									$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo, 
												masterfile_deductionout as mdfo WHERE mdfo.mdfo_id=dfo.dfo_mdfoID and dfo.dfo_id=pout.pout_dfoID and 
												pout.pout_branchID IN ('$selected_id') and mdfo.mdfo_category='forout' and pout.pout_category NOT IN ('pass') and 
												pout.pout_status='active' and pout.pout_periodStart='$payrollperiodStart' and pout.pout_periodEnd='$payrollperiodEnd'";
									$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
									$d_otpout 	= mysqli_fetch_row($r_otpout);

									if($d_otpout[0] == 0){
										echo '
											<td class="text-center">
												<p class="fw-medium text-truncate mb-0 text-dark"></p>
											</td>
										';
									}else{
										echo '
											<td class="text-center">
												<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($d_otpout[0],2).'</p>
											</td>
										';
									}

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
											$q_pycsummary 	= "SELECT IFNULL(SUM(prs_netpay),0) FROM payroll_summary as prs, payroll_atmnumber as atm WHERE 
															prs.prs_converteratmID=atm.atm_id and prs.prs_EmpID!=0 and prs.prs_branchID IN ('$selected_id') and 
															prs.prs_status='closed' and prs.prs_payrollStart='$payrollperiodStart' and 
															prs.prs_payrollEnd='$payrollperiodEnd' and atm.atm_mbnID='$atm_mbnID'";
											$r_pycsummary 	= mysqli_query($conhris,$q_pycsummary) or die(mysql_error());
											$d_pycsummary 	= mysqli_fetch_row($r_pycsummary);
											$summaryTotal 	= round($d_pycsummary[0],2);
											$totalAmount 	= $totalAmount + $summaryTotal;

											if($atm_mbnID == 3){
												$tmmciprovincial = $summaryTotal;
											}

											if($summaryTotal == 0){
												echo '
													<td class="text-center">
														<p class="fw-medium text-truncate mb-0 text-dark"></p>
													</td>
												';
											}else{
												echo '
													<td class="text-center">
														<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($summaryTotal,2).'</p>
													</td>
												';
											}

										}
									}
									

									$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo, 
												masterfile_deductionout as mdfo WHERE mdfo.mdfo_id=dfo.dfo_mdfoID and dfo.dfo_id=pout.pout_dfoID and 
												pout.pout_branchID IN ('$selected_id') and mdfo.mdfo_category='forout' and pout.pout_category NOT IN ('pass') and 
												pout.pout_status='active' and pout.pout_periodStart='$payrollperiodStart' and pout.pout_periodEnd='$payrollperiodEnd'";
									$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
									$d_otpout 	= mysqli_fetch_row($r_otpout);

									if($d_otpout[0] == 0){
										echo '
											<td class="text-center">
												<p class="fw-medium text-truncate mb-0 text-dark"></p>
											</td>
										';
									}else{
										echo '
											<td class="text-center">
												<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($d_otpout[0],2).'</p>
											</td>
										';
									}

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
															prs.prs_status='closed' and prs.prs_payrollStart='$payrollperiodStart' and 
															prs.prs_payrollEnd='$payrollperiodEnd' and atm.atm_mbnID='$atm_mbnID'";
											$r_pycsummary 	= mysqli_query($conhris,$q_pycsummary) or die(mysql_error());
											$d_pycsummary 	= mysqli_fetch_row($r_pycsummary);
											$summaryTotal 	= round($d_pycsummary[0],2);
											$totalAmount 	= $totalAmount + $summaryTotal;
											if($summaryTotal == 0){
												echo '
													<td class="text-center">
														<p class="fw-medium text-truncate mb-0 text-dark"></p>
													</td>
												';
											}else{
												echo '
													<td class="text-center">
														<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($summaryTotal,2).'</p>
													</td>
												';
											}

										}
									}
									

									$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo, 
												masterfile_deductionout as mdfo WHERE mdfo.mdfo_id=dfo.dfo_mdfoID and dfo.dfo_id=pout.pout_dfoID and 
												pout.pout_compID='$compID' and mdfo.mdfo_category='forout' and pout.pout_category NOT IN ('pass') and 
												pout.pout_status='active' and pout.pout_periodStart='$payrollperiodStart' and pout.pout_periodEnd='$payrollperiodEnd'";
									$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
									$d_otpout 	= mysqli_fetch_row($r_otpout);
									if($d_otpout[0] == 0){
										echo '
											<td class="text-center">
												<p class="fw-medium text-truncate mb-0 text-dark"></p>
											</td>
										';
									}else{
										echo '
											<td class="text-center">
												<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($d_otpout[0],2).'</p>
											</td>
										';
									}

					        echo '</tr>';

						}

					}
				}

				echo '
					<tr>
						<td>TOTAL</td>';
						$getTotal 		= 0;
						$q_mconverter 	= "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_id asc";
						$r_mconverter 	= mysqli_query($conhris,$q_mconverter) or die(mysql_error());
						$d_mconverter 	= mysqli_num_rows($r_mconverter);
						if($d_mconverter > 0 ){
							while($d_mconverter = mysqli_fetch_assoc($r_mconverter)) {

								$atm_mbnID 	= $d_mconverter['mbn_id'];
								$getTotal 	= 0;
								if($config_area === "mgc"){

									$q_company 	= "SELECT * FROM company WHERE comp_status='active' order by comp_id asc";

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

									$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and comp_status='active' order by comp_id asc";

								}

								$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
								$d_company = mysqli_num_rows($r_company);
								if($d_company > 0 ){
									while($d_company = mysqli_fetch_assoc($r_company)) {

										$compID 		= $d_company['comp_id'];
										$q_pycsummary 	= "SELECT IFNULL(SUM(prs_netpay),0) FROM payroll_summary as prs, payroll_atmnumber as atm 
														WHERE prs.prs_converteratmID=atm.atm_id and prs.prs_EmpID!=0 and prs.prs_compID='$compID' 
														and prs.prs_status='closed' and prs.prs_payrollStart='$payrollperiodStart' and 
														prs.prs_payrollEnd='$payrollperiodEnd' and atm.atm_mbnID='$atm_mbnID'";
										$r_pycsummary 	= mysqli_query($conhris,$q_pycsummary) or die(mysql_error());
										$d_pycsummary 	= mysqli_fetch_row($r_pycsummary);
										$summaryTotal 	= round($d_pycsummary[0],2);
										$getTotal 		= $getTotal + $summaryTotal;
										
									}
								}

								if($atm_mbnID == 3){
									$getTotal = $getTotal - $tmmciprovincial;
								}

								echo '
									<td class="text-center">
										<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($getTotal,2).'</p>
									</td>
								';
								// echo '<td class="text-center"  style="vertical-align:middle, width:15%">'.strtoupper($d_mconverter['mbn_code']).'</td>';
							}
						}


						$getForout 	= 0;
						if($config_area === "mgc"){

							$q_company 	= "SELECT * FROM company WHERE comp_status='active' order by comp_id asc";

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

							$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and comp_status='active' order by comp_id asc";

						}

						$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
						$d_company = mysqli_num_rows($r_company);
						if($d_company > 0 ){
							while($d_company = mysqli_fetch_assoc($r_company)) {

								$compID 	= $d_company['comp_id'];
								$q_otpout 	= "SELECT IFNULL(SUM(pout_deducted),0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo, 
											masterfile_deductionout as mdfo WHERE mdfo.mdfo_id=dfo.dfo_mdfoID and dfo.dfo_id=pout.pout_dfoID and 
											pout.pout_compID='$compID' and mdfo.mdfo_category='forout' and pout.pout_category NOT IN ('pass') and 
											pout.pout_status='active' and pout.pout_periodStart='$payrollperiodStart' and 
											pout.pout_periodEnd='$payrollperiodEnd'";
								$r_otpout 	= mysqli_query($conhris,$q_otpout) or die(mysql_error());
								$d_otpout 	= mysqli_fetch_row($r_otpout);
								$summaryTotal 	= round($d_otpout[0],2);
								$getForout 		= $getForout + $summaryTotal;
							}
						}

						echo '
							<td class="text-center">
								<p class="fw-medium text-truncate mb-0 text-dark">'.number_format($getForout,2).'</p>
							</td>
						';
				echo '</tr>';

		echo '</tbody>';

		echo '*+*+*';

		$q_dmbankname 	= "SELECT DISTINCT(mbn_type) FROM masterfile_bankname WHERE mbn_status='active' order by mbn_type desc";
		$r_dmbankname 	= mysqli_query($conhris,$q_dmbankname) or die(mysql_error());
		$d_dmbankname	= mysqli_num_rows($r_dmbankname);
		if($d_dmbankname > 0 ){
			while($d_dmbankname = mysqli_fetch_assoc($r_dmbankname)) {

				$toverall 	= 0;
				$mbn_tname 	= strtoupper($d_dmbankname['mbn_type']);
				$mbn_type 	= $d_dmbankname['mbn_type'];
				$q_mbankname 	= "SELECT * FROM masterfile_bankname WHERE mbn_type='$mbn_type' and mbn_status='active' order by mbn_type desc";
				$r_mbankname 	= mysqli_query($conhris,$q_mbankname) or die(mysql_error());
				$d_mbankname	= mysqli_num_rows($r_mbankname);
				if($d_mbankname > 0 ){
					while($d_mbankname = mysqli_fetch_assoc($r_mbankname)) {

						$atm_mbnID 	= $d_mbankname['mbn_id'];
						if($config_area === "mgc"){

							$q_company 	= "SELECT * FROM company WHERE comp_status='active' order by comp_id asc";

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

							$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and comp_status='active' order by comp_id asc";

						}

						$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
						$d_company = mysqli_num_rows($r_company);
						if($d_company > 0 ){
							while($d_company = mysqli_fetch_assoc($r_company)) {

								$compID 		= $d_company['comp_id'];
								$q_pycsummary 	= "SELECT IFNULL(SUM(prs_netpay),0) FROM payroll_summary as prs, payroll_atmnumber as atm 
												WHERE prs.prs_converteratmID=atm.atm_id and prs.prs_EmpID!=0 and prs.prs_compID='$compID' 
												and prs.prs_status='closed' and prs.prs_payrollStart='$payrollperiodStart' and 
												prs.prs_payrollEnd='$payrollperiodEnd' and atm.atm_mbnID='$atm_mbnID'";
								$r_pycsummary 	= mysqli_query($conhris,$q_pycsummary) or die(mysql_error());
								$d_pycsummary 	= mysqli_fetch_row($r_pycsummary);
								$summaryTotal 	= round($d_pycsummary[0],2);
								$toverall 		= $toverall + $summaryTotal;
								
							}
						}

					}
				}

				if($mbn_type === "paycash"){
					$toverall = $toverall - $tmmciprovincial;
				}

				if($toverall != 0){

					echo '
			            <tr class="border-bottom border-bottom-dashed fs-15">
			                <td scope="row">TOTAL '.$mbn_tname.'</td>
			                <th class="text-end">'.number_format($toverall,2).'</th>
			            </tr>
			        ';

				}

			}
		}
		
        echo '*+*+*'.strtoupper(date('F d, Y', strtotime($payrollDate)));
        echo '*+*+*'.date('Ymd', strtotime($payrollDate));

	}

	include("conn_close.php");
	
 ?>