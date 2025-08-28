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
	$pafEmpID 			= $_SESSION['pafEmpID'];
	$pafAppID 			= $_SESSION['pafAppID'];

	if($master_key === 'getPAFinformation'){
		
		$overAllTotal = 0;
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com, employmentworkstatus as empws WHERE emps.emps_mesID IN (1,21) and 
					me.me_empsID=emps.emps_id and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
					and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4,5) and 
					empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and me.EmpID='$pafEmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$empName 		= strtoupper($d_employee['FName'].' '.substr($d_employee['MName'], 0,1).'. '.$d_employee['LName']);
				$empHiredDate 	= strtoupper(date("M d, Y", strtotime($d_employee['emps_periodDate'])));
				$me_empdID 		= $d_employee['me_empdID'];
				$me_empwsID 	= $d_employee['me_empwsID'];
				$me_appID 		= $d_employee['me_appID'];

				$q_designation 	= "SELECT * from employmentdesignation WHERE empd_id='$me_empdID'";
				$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());
				$d_designation 	= mysqli_num_rows($r_designation);
				if($d_designation > 0 ){
					while($d_designation = mysqli_fetch_assoc($r_designation)) {

						$empd_branchID 	= $d_designation['empd_branchID'];
						$empd_mposID 	= $d_designation['empd_mposID'];
						$empd_mdepID 	= $d_designation['empd_mdepID'];
						$reAssignDate 	= strtoupper(date("M d, Y", strtotime($d_employee['empd_effectiveDate'])));

						$q_branch 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id 
									and br.branch_id='$empd_branchID'";
						$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
						$d_branch 	= mysqli_num_rows($r_branch);
						if($d_branch > 0 ){
							while($d_branch = mysqli_fetch_assoc($r_branch)) {

								$comp_pafEmpID 	= $d_branch['comp_pafEmpID'];
								$nameCompID 	= $d_branch['comp_id'];
								$nameBranch 	= strtoupper($d_branch['comp_name'].' '.$d_branch['branch_name']);

							}
						}else{

							$comp_pafEmpID 	= 0;
							$nameCompID 	= 0;
							$nameBranch 	= "-";

						}

						$q_position = "SELECT * from employmentposition as epos, masterfile_position as mpos WHERE epos.epos_mposID=mpos.mpos_id 
									and epos.epos_mposID='$empd_mposID' and epos.epos_compID='$nameCompID'";
						$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
						$d_position = mysqli_num_rows($r_position);
						if($d_position > 0 ){
							while($d_position = mysqli_fetch_assoc($r_position)) {
								$nameAppovalmposID 	= $d_position['epos_headmposID'];
								$nameDirectmposID 	= $d_position['epos_deputymposID'];
								$namePosition 		= strtoupper($d_position['mpos_particular']);
							}
						}else{
							$nameAppovalmposID = 0;
							$nameDirectmposID = 0;
							$namePosition = "-";
						}

						$q_department 	= "SELECT * from employmentdepartment as edep, masterfile_department as mdep WHERE edep.edep_mdepID=mdep.mdep_id 
										and edep.edep_mdepID='$empd_mdepID' and edep.edep_compID='$nameCompID'";
						$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
						$d_department 	= mysqli_num_rows($r_department);
						if($d_department > 0 ){
							while($d_department = mysqli_fetch_assoc($r_department)) {
								$nameDepartment = strtoupper($d_department['mdep_particular']);
							}
						}else{
							$nameDepartment = "-";
						}

						if($nameAppovalmposID != 0 && $nameCompID !=0){

							$q_empApproval 	= "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
											masterfile_position as mpos, employmentstatus as emps, branch as br, 
											company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) and 
											me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
											empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
											br.comp_id=com.comp_id and br.branch_id='$empd_branchID' and com.comp_id='$nameCompID' 
											and mpos.mpos_id='$nameAppovalmposID'";
							$r_empApproval 	= mysqli_query($conhris,$q_empApproval) or die(mysql_error());
							$d_empApproval 	= mysqli_num_rows($r_empApproval);
							if($d_empApproval > 0 ){
								while($d_empApproval = mysqli_fetch_assoc($r_empApproval)) {

									$q_approvalDeptID 	= $d_empApproval['empd_mdepID'];
									$empApprovalName 	= strtoupper($d_empApproval['FName'].' '.substr($d_empApproval['MName'], 0,1).'. '.
														$d_empApproval['LName']);
									$empApprovalPosition 	= strtoupper($d_empApproval['mpos_particular']);

									$q_approvalDept = "SELECT * from masterfile_department WHERE mdep_id='$q_approvalDeptID'";
									$r_approvalDept = mysqli_query($conhris,$q_approvalDept) or die(mysql_error());
									$d_approvalDept = mysqli_num_rows($r_approvalDept);
									if($d_approvalDept > 0 ){
										while($d_approvalDept = mysqli_fetch_assoc($r_approvalDept)) {
											$empApprovalDept = strtoupper($d_approvalDept['mdep_particular']);
										}
									}else{
										$empApprovalDept = "-";
									}

								}
							}else{

								$empApprovalName 		= "-";
								$empApprovalPosition 	= "-";
								$empApprovalDept 		= "-";

							}

						}else{
							$empApprovalName 		= "-";
							$empApprovalPosition 	= "-";
							$empApprovalDept 		= "-";
						}


						if($comp_pafEmpID !=0){

							$q_empSignatory = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
											masterfile_position as mpos, employmentstatus as emps, branch as br, 
											company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) and 
											me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
											empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
											br.comp_id=com.comp_id and me.EmpID='$comp_pafEmpID'";
							$r_empSignatory = mysqli_query($conhris,$q_empSignatory) or die(mysql_error());
							$d_empSignatory = mysqli_num_rows($r_empSignatory);
							if($d_empSignatory > 0 ){
								while($d_empSignatory = mysqli_fetch_assoc($r_empSignatory)) {

									$empSignatoryName 		= strtoupper($d_empSignatory['FName'].' '.substr($d_empSignatory['MName'], 0,1).'. '.
															$d_empSignatory['LName']);
									$empSignatoryPosition 	= strtoupper($d_empSignatory['mpos_particular']);

								}
							}else{

								$empSignatoryName 		= "-";
								$empSignatoryPosition 	= "-";

							}

						}else{
							$empSignatoryName 		= "-";
							$empSignatoryPosition 	= "-";
						}


						if($nameDirectmposID !=0){

							$q_empDirectSig = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
											employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and 
											emps.emps_mesID IN (1,5) and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
											empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
											br.comp_id=com.comp_id and mpos.mpos_id='$nameDirectmposID' and com.comp_id='$nameCompID'";
							$r_empDirectSig = mysqli_query($conhris,$q_empDirectSig) or die(mysql_error());
							$d_empDirectSig = mysqli_num_rows($r_empDirectSig);
							if($d_empDirectSig > 0 ){
								while($d_empDirectSig = mysqli_fetch_assoc($r_empDirectSig)) {

									$empDirectName 	= strtoupper($d_empDirectSig['FName'].' '.substr($d_empDirectSig['MName'], 0,1).'. '.
														$d_empDirectSig['LName']);
									$empDirectPosition 	= strtoupper($d_empDirectSig['mpos_particular']);

								}
							}else{

								$empDirectName 		= "-";
								$empDirectPosition 	= "-";

							}

						}else{
							$empDirectName 		= "-";
							$empDirectPosition 	= "-";
						}

					}
				}else{

					$reAssignDate 			= "-";
					$nameBranch 			= "-";
					$namePosition 			= "-";
					$nameDepartment 		= "-";
					$empApprovalName 		= "-";
					$empApprovalPosition 	= "-";
					$empApprovalDept 		= "-";
					$empSignatoryName 		= "-";
					$empSignatoryPosition 	= "-";
					$empDirectName 			= "-";
					$empDirectPosition 		= "-";

				}

				$q_workStatus 	= "SELECT * from employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$me_empwsID' and met.met_status='active'";
				$r_workStatus 	= mysqli_query($conhris,$q_workStatus) or die(mysql_error());
				$d_workStatus 	= mysqli_num_rows($r_workStatus);
				if($d_workStatus > 0 ){
					while($d_workStatus = mysqli_fetch_assoc($r_workStatus)) {
						$nameWorkStatus 	= strtoupper($d_workStatus['met_particular']);
						$namewsPeriodDate 	= strtoupper(date("M d, Y", strtotime($d_workStatus['empws_periodStart'])));
					}
				}else{
					$nameWorkStatus 	= "-";
					$namewsPeriodDate 	= "-";
				}


				$q_PAFCounter = "SELECT COUNT(*) FROM employmentrate WHERE empr_appID='$me_appID'"; 
				$r_PAFCounter = mysqli_query($conhris,$q_PAFCounter) or die(mysql_error());
				$d_PAFCounter = mysqli_fetch_row($r_PAFCounter);

				$pafStatusCounter 	= 0;
				$empRatePeriodCover = "-";
				if($d_PAFCounter[0] == 0){

					$empRatePrevious 		= "-";
					$empRatePreviousDate 	= "-";
					$empRatePreviousSalary 	= 0;
					$empRatePresent 		= "-";
					$empRatePresentDate 	= "-";
					$empRatePresentSalary 	= 0;
					$empRateCategory 		= "-";
					

				}else if($d_PAFCounter[0] == 1){

					$empRatePrevious 	= "-";
					$q_pafStatus 	= "SELECT * from employmentrate as empr, masterfile_ratetype as mrt WHERE empr.empr_mrtID=mrt.mrt_id 
									and empr.empr_appID='$me_appID' order by empr.empr_periodDate desc";
					$r_pafStatus 	= mysqli_query($conhris,$q_pafStatus) or die(mysql_error());
					$d_pafStatus 	= mysqli_num_rows($r_pafStatus);
					if($d_pafStatus > 0 ){
						while($d_pafStatus = mysqli_fetch_assoc($r_pafStatus)) {
							$empRatePrevious 		= "-";
							$empRatePreviousDate 	= "-";
							$empRatePresent 		= strtoupper(date("M d, Y", strtotime($d_pafStatus['empr_periodDate'])));
							$empRatePresentDate 	= date("Y-m-d", strtotime($d_pafStatus['empr_periodDate']));
							$empRateCategory 		= strtoupper($d_pafStatus['mrt_particular']);
							$empRatePreviousSalary 	= 0;
							$empRatePresentSalary	= $d_pafStatus['empr_basic'];
						
							$empRatePeriodCover 	= $d_pafStatus['empr_period'];
						}
					}else{
						$empRatePrevious 		= "-";
						$empRatePreviousDate 	= "-";
						$empRatePresent 		= "-";
						$empRatePresentDate 	= "-";
						$empRateCategory 		= "-";
						$empRatePreviousSalary 	= 0;
						$empRatePresentSalary 	= 0;
						
					}

				}else{

					$q_pafStatus 	= "SELECT * from employmentrate as empr, masterfile_ratetype as mrt WHERE empr.empr_mrtID=mrt.mrt_id 
									and empr.empr_appID='$me_appID' order by empr.empr_periodDate desc limit 0,2";
					$r_pafStatus 	= mysqli_query($conhris,$q_pafStatus) or die(mysql_error());
					$d_pafStatus 	= mysqli_num_rows($r_pafStatus);
					if($d_pafStatus > 0 ){
						while($d_pafStatus = mysqli_fetch_assoc($r_pafStatus)) {
							$pafStatusCounter = $pafStatusCounter + 1;

							if($pafStatusCounter == 1){
								$empRatePresent 		= strtoupper(date("M d, Y", strtotime($d_pafStatus['empr_periodDate'])));
								$empRatePresentDate 	= date("Y-m-d", strtotime($d_pafStatus['empr_periodDate']));
								$empRatePresentSalary 	= $d_pafStatus['empr_basic'];
								$empRateCategory 		= strtoupper($d_pafStatus['mrt_particular']);
							
								$empRatePeriodCover 	= $d_pafStatus['empr_period'];
							}else if($pafStatusCounter == 2){
								$empRatePrevious 		= strtoupper(date("M d, Y", strtotime($d_pafStatus['empr_periodDate'])));
								$empRatePreviousDate 	= date("Y-m-d", strtotime($d_pafStatus['empr_periodDate']));
								$empRatePreviousSalary 	= $d_pafStatus['empr_basic'];
							}
							
						}
					}else{
						$empRatePrevious 		= "-";
						$empRatePreviousDate 	= "-";
						$empRatePreviousSalary 	= 0;
						$empRatePresent 		= "-";
						$empRatePresentDate 	= "-";
						$empRatePresentSalary 	= 0;
						$empRateCategory 		= "-";
						
					}

				}

				


				// echo $empRatePreviousDate.' '.$empRatePresentDate;
				echo $empName.'*+*+*'.
					$empHiredDate.'*+*+*'.
					$namePosition.'*+*+*'.
					$reAssignDate.'*+*+*'.
					$nameDepartment.'*+*+*'.
					$nameBranch.'*+*+*'.
					$nameWorkStatus.'*+*+*'.
					$namewsPeriodDate.'*+*+*'.
					$empApprovalName.'*+*+*'.
					$empApprovalPosition.'*+*+*'.
					$empApprovalDept.'*+*+*'.
					$empSignatoryName.'*+*+*'.
					$empSignatoryPosition.'*+*+*'.
					$empRatePrevious.'*+*+*'.
					$empRatePresent.'*+*+*'.
					$empRateCategory.'*+*+*'.
					number_format($empRatePreviousSalary,2).'*+*+*'.
					number_format($empRatePresentSalary,2).'*+*+*0*+*+*';

					$totalAllowance = 0;
					$q_allowances 	= "SELECT * from employmentallowances as empa, masterfile_allowancestype as mac WHERE 
									empa.empa_appID='$me_appID' and empa.empa_status='active' and empa.empa_macID=mac.mac_ID 
									and mac.mac_type='allowances' order by empa.empa_periodStart desc";
					$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());
					$d_allowances 	= mysqli_num_rows($r_allowances);
					if($d_allowances > 0 ){
						while($d_allowances = mysqli_fetch_assoc($r_allowances)) {

							echo '
								<tr>
                                    <th colspan="2" width="50%">
                                        <div class="text-center">
                                            <b id="">'.$d_allowances['mac_particular'].'</b>
                                        </div>
                                    </th>
                                    <th width="25%">
                                        <div class="text-center">
                                            <b id="">'.number_format($d_allowances['empa_amount'],2).'</b>
                                        </div>
                                    </th>
                                    <th width="25%">
                                        <div class="text-center">
                                            <b id="">'.strtoupper(date("M d, Y", strtotime($d_allowances['empa_periodStart']))).'</b>
                                        </div>
                                    </th>
                                </tr>
                            ';
							$totalAllowance = $totalAllowance + $d_allowances['empa_amount'];
						}
					}else{

						echo '
							<tr>
                                <th colspan="2" width="50%">
                                    <div class="text-center">
                                        <b id="">-</b>
                                    </div>
                                </th>
                                <th width="25%">
                                    <div class="text-center">
                                        <b id="">-</b>
                                    </div>
                                </th>
                                <th width="25%">
                                    <div class="text-center">
                                        <b id="">-</b>
                                    </div>
                                </th>
                            </tr>
                        ';
					}
					echo '*+*+*';
					$q_allowances 	= "SELECT * from employmentallowances as empa, masterfile_allowancestype as mac WHERE 
									empa.empa_appID='$me_appID' and empa.empa_status='active' and empa.empa_macID=mac.mac_ID 
									and mac.mac_type='liquidation' order by empa.empa_periodStart desc";
					$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());
					$d_allowances 	= mysqli_num_rows($r_allowances);
					if($d_allowances > 0 ){
						while($d_allowances = mysqli_fetch_assoc($r_allowances)) {

							echo '
								<tr>
                                    <th colspan="2" width="50%">
                                        <div class="text-center">
                                            <b id="">'.$d_allowances['mac_particular'].'</b>
                                        </div>
                                    </th>
                                    <th width="25%">
                                        <div class="text-center">
                                            <b id="">'.number_format($d_allowances['empa_amount'],2).'</b>
                                        </div>
                                    </th>
                                    <th width="25%">
                                        <div class="text-center">
                                            <b id="">'.strtoupper(date("M d, Y", strtotime($d_allowances['empa_periodStart']))).'</b>
                                        </div>
                                    </th>
                                </tr>
                            ';
							$totalAllowance = $totalAllowance + $d_allowances['empa_amount'];
						}
					}else{

						echo '
							<tr>
                                <th colspan="2" width="50%">
                                    <div class="text-center">
                                        <b id="">-</b>
                                    </div>
                                </th>
                                <th width="25%">
                                    <div class="text-center">
                                        <b id="">-</b>
                                    </div>
                                </th>
                                <th width="25%">
                                    <div class="text-center">
                                        <b id="">-</b>
                                    </div>
                                </th>
                            </tr>
                        ';
					}

					$totalRate = 0;
					if($empRatePeriodCover === "Daily Rate"){

						$totalRate = ($empRatePresentSalary * 313) / 12;

					}else if($empRatePeriodCover === "Package Rate"){

						$totalRate = $empRatePresentSalary;

					}else if($empRatePeriodCover === "Hourly Rate"){

						$totalRate = (($empRatePresentSalary * 8) * 313) / 12;
					}

					$overAllTotal = $totalRate + $totalAllowance;

					if($nameCompID == 3 || $nameCompID == 17){
						$headerLink = "../../../motormate_hrms/dist/printHeader/header_cdo2cycles.png";
					}else if($nameCompID == 15){
						$headerLink = "../../../motormate_hrms/dist/printHeader/header_mbc.png";
					}else{
						$headerLink = "../../../motormate_hrms/dist/printHeader/header_motormate.png";
					}

					echo '*+*+*'.
						number_format($overAllTotal,2).'*+*+*'.
						$headerLink.'*+*+*'.
						$empDirectName.'*+*+*'.
						$empDirectPosition;
				// $me_empsID 		= $d_employee['me_empsID'];
				// $me_empwsID 	= $d_employee['me_empwsID'];
				// $activeid 		= $d_employee['emps_mesID'];
				// $profileid 		= $d_employee['EmpID'];
				// $applicantid 	= $d_employee['me_appID'];
				// $me_companyID 	= $d_employee['me_companyID'];
				// $mecID 			= $d_employee['me_mecID'];


				// $q_empCategory 	= "SELECT * from masterfile_employmentcategory WHERE mec_id='$mecID'";
				// $r_empCategory 	= mysqli_query($conhris,$q_empCategory) or die(mysql_error());
				// $d_empCategory 	= mysqli_num_rows($r_empCategory);
				// if($d_empCategory > 0 ){
				// 	while($d_empCategory = mysqli_fetch_assoc($r_empCategory)) {
				// 		$EmploymentCategory = $d_empCategory['mec_particular'];
				// 	}
				// }else{

				// 	$EmploymentCategory = "-";
				// }

				// $q_designation 	= "SELECT * from employmentdesignation as empd, masterfile_position as mpos WHERE empd.empd_mposID=mpos.mpos_id and 
				// 				empd.empd_id='$me_empdID'";
				// $r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());
				// $d_designation 	= mysqli_num_rows($r_designation);
				// if($d_designation > 0 ){
				// 	while($d_designation = mysqli_fetch_assoc($r_designation)) {
				// 		$DesignationPosition = $d_designation['mpos_particular'];
				// 	}
				// }else{

				// 	$DesignationPosition = "-";
				// }

				// $q_workStatus 	= "SELECT * from employmentworkstatus as empws, masterfile_employmenttype as met WHERE empws.empws_metID=met.met_id and 
				// 				empws.empws_id='$me_empwsID' and met.met_status='active'";
				// $r_workStatus 	= mysqli_query($conhris,$q_workStatus) or die(mysql_error());
				// $d_workStatus 	= mysqli_num_rows($r_workStatus);
				// if($d_workStatus > 0 ){
				// 	while($d_workStatus = mysqli_fetch_assoc($r_workStatus)) {
				// 		$workStatusType = strtoupper($d_workStatus['met_particular']);
				// 	}
				// }else{

				// 	$workStatusType = "-";
				// }

				// $q_compBranch 	= "SELECT * from employmentdesignation as empd, branch as ba, company as comp WHERE empd.empd_branchID=ba.branch_id 
				// 				and ba.comp_id=comp.comp_id and empd.empd_id='$me_empdID'";
				// $r_compBranch 	= mysqli_query($conhris,$q_compBranch) or die(mysql_error());
				// $d_compBranch 	= mysqli_num_rows($r_compBranch);
				// if($d_compBranch > 0 ){
				// 	while($d_compBranch = mysqli_fetch_assoc($r_compBranch)) {
				// 		$CompanyBranch = $d_compBranch['comp_name'].'<br/>'.$d_compBranch['branch_name'];
				// 	}
				// }else{

				// 	$CompanyBranch = "-";
				// }

				// $q_empstat 	= "SELECT mes.mes_particular from employmentstatus as emps, 
				// 			masterfile_employmentstatus as mes WHERE emps.emps_mesID=mes.mes_id and 
				// 			emps.emps_id='$me_empsID'";
				// $r_empstat 	= mysqli_query($conhris,$q_empstat) or die(mysql_error());
				// $d_empstat 	= mysqli_num_rows($r_empstat);
				// if($d_empstat > 0 ){
				// 	while($d_empstat = mysqli_fetch_assoc($r_empstat)) {
				// 		$gettempid = $d_empstat['mes_particular'];
				// 	}
				// }

				// if($gettempid === 'Active' || $gettempid === 'Transferred'){

				// 	$empstatus = '<span class="badge bg-success">'.$gettempid.'</span><br/>'.strtoupper(date("M d, Y", strtotime($d_employee['emps_periodDate'])));

				// }

				// if($d_employee['CallSign'] === '*'){

				// 	$CallSign = ' ';

				// }else{

				// 	$CallSign = strtoupper($d_employee['CallSign']);

				// }

				


	    	}

		}	

	}


	include("conn_close.php");
	
 ?>