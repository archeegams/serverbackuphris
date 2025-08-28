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
	$empra_id 		= $_SESSION['reAssignmentempra_id'];

	if($master_key === 'idEmploymentReAssignment'){

		$q_raEmployee 	= "SELECT * FROM employmentdesignation WHERE empd_empraID='$empra_id' order by empd_effectiveDate desc";
		$r_raEmployee 	= mysqli_query($conhris,$q_raEmployee) or die(mysql_error());
		$d_raEmployee	= mysqli_num_rows($r_raEmployee);
		if($d_raEmployee > 0 ){
			while($d_raEmployee = mysqli_fetch_assoc($r_raEmployee)) {

				$empd_id 			= $d_raEmployee['empd_id'];
				$empd_remark 		= ucwords($d_raEmployee['empd_remark']);
				$empd_branchFrom 	= $d_raEmployee['empd_branchFrom'];
				$empd_dparticular 	= trim(htmlspecialchars_decode($d_raEmployee['empd_dparticular'], ENT_QUOTES));
				$empd_branchID 		= $d_raEmployee['empd_branchID'];
				$empd_mposID 		= $d_raEmployee['empd_mposID'];
				$empd_mdepID 		= $d_raEmployee['empd_mdepID'];
				$empd_reportedTo 	= $d_raEmployee['empd_reportedTo'];
				$empd_reportedTo2 	= $d_raEmployee['empd_reportedTo2'];
				
				$empd_effectiveDate = date('M-d-Y', strtotime($d_raEmployee['empd_effectiveDate']));

				$q_count = "SELECT COUNT(*) FROM masterfile_employee WHERE me_empdID='$empd_id'"; 
				$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
				$d_count = mysqli_fetch_row($r_count);

				$empd_appID = $d_raEmployee['empd_appID'];
				$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_appID'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$employeeID = $d_employee['EmpID'];
						$lastname 	= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
						$firstname 	= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
						$middlename = htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
						if($middlename === ""){
							$empreassign = $firstname.' '.$lastname;
						}else{
							$empreassign = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
						}
						$empreassign 	= str_replace("-", " - ", $empreassign);
						$empreassign 	= str_replace(" - ", "-", $empreassign);

						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$employeeID 	= 0;
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$empreassign 	= "UKNOWN EMPLOYEE";

				}

				$q_emprebranchcnt 	= "SELECT COUNT(*) FROM employmentreassignment_branch WHERE emprb_EmpID='$employeeID' and 
									emprb_empraID='$empra_id'"; 
				$r_emprebranchcnt 	= mysqli_query($conhris,$q_emprebranchcnt) or die(mysql_error());
				$d_emprebranchcnt 	= mysqli_fetch_row($r_emprebranchcnt);

				// $q_position = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
				// $r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
				// $d_position = mysqli_num_rows($r_position);
				// if($d_position > 0 ){
				// 	while($d_position = mysqli_fetch_assoc($r_position)){
				// 		$mpos_particular = ucwords(strtolower($d_position['mpos_particular']));
				// 	}
				// }else{
				// 	$mpos_particular 	= "Unknown Designation";
				// }

				$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$empd_companyID = $d_company['comp_id'];
						$branchcompany 	= $d_company['comp_name'].' '.ucwords(strtolower($d_company['branch_name']));
					}
				}else{
					$branchcompany 	= "Unknow Company Branch";
					$empd_companyID = 0;
				}


				$q_mPosition 	= "SELECT * FROM masterfile_position as mpos, employmentposition as epos WHERE mpos.mpos_id=epos.epos_mposID and 
								epos.epos_compID='$empd_companyID' and mpos.mpos_id='$empd_mposID'";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				$d_mPosition	= mysqli_num_rows($r_mPosition);
				if($d_mPosition > 0 ){
					while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {
						
						$mpos_particular 	= strtoupper(htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES));
						$epos_confCategory 	= $d_mPosition['epos_confCategory'];

					}
				}else{
					$mpos_particular 	= "UKNOWN DESIGNATION";
					$epos_confCategory 	= "employee";
				}

				$q_department = "SELECT * from masterfile_department WHERE mdep_id='$empd_mdepID'";
				$r_department = mysqli_query($conhris,$q_department) or die(mysql_error());
				$d_department = mysqli_num_rows($r_department);
				if($d_department > 0 ){
					while($d_department = mysqli_fetch_assoc($r_department)){
						$mdep_particular = ucwords(strtolower($d_department['mdep_particular']));
					}
				}else{
					$mdep_particular 	= "Unknown Department";
				}
				

				$reportedToName = "";
				if($empd_reportedTo <> 0 && $empd_reportedTo2 <> 0){

					$q_employeeto 	= "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo'";
					$r_employeeto 	= mysqli_query($conhris,$q_employeeto) or die(mysql_error());
					$d_employeeto 	= mysqli_num_rows($r_employeeto);
					if($d_employeeto > 0 ){
						while($d_employeeto = mysqli_fetch_assoc($r_employeeto)) {
							$me_salutation 	= $d_employeeto['me_salutation'];
							$lastname 		= htmlspecialchars_decode($d_employeeto['LName'], ENT_QUOTES);
							$firstname 		= htmlspecialchars_decode($d_employeeto['FName'], ENT_QUOTES);
							$middlename 	= htmlspecialchars_decode($d_employeeto['MName'], ENT_QUOTES);
							if($middlename === ""){
								$employeetoName = $firstname.' '.$lastname;
							}else{
								$employeetoName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
							}
							$employeetoName = str_replace("-", " - ", $employeetoName);
							$employeetoName = str_replace(" - ", "-", $employeetoName);

							$q_salutation = "SELECT * from masterfile_salutation WHERE msal_id='$me_salutation'";
							$r_salutation = mysqli_query($conhris,$q_salutation) or die(mysql_error());
							$d_salutation = mysqli_num_rows($r_salutation);
							if($d_salutation > 0 ){
								while($d_salutation = mysqli_fetch_assoc($r_salutation)){
									$msal_particular = $d_salutation['msal_particular'].'. ';
								}
							}else{
								$msal_particular 	= "";
							}
							$reportedToName = 'And will be directly reporting to '.$msal_particular.' '.strtoupper($employeetoName);
						}
					}

					$q_employeeto2 	= "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo2'";
					$r_employeeto2 	= mysqli_query($conhris,$q_employeeto2) or die(mysql_error());
					$d_employeeto2 	= mysqli_num_rows($r_employeeto2);
					if($d_employeeto2 > 0 ){
						while($d_employeeto2 = mysqli_fetch_assoc($r_employeeto2)) {

							$me_salutation 	= $d_employeeto2['me_salutation'];
							$q_salutation = "SELECT * from masterfile_salutation WHERE msal_id='$me_salutation'";
							$r_salutation = mysqli_query($conhris,$q_salutation) or die(mysql_error());
							$d_salutation = mysqli_num_rows($r_salutation);
							if($d_salutation > 0 ){
								while($d_salutation = mysqli_fetch_assoc($r_salutation)){
									$msal_particular = $d_salutation['msal_particular'].'. ';
								}
							}else{
								$msal_particular 	= "";
							}

							$lastname 		= htmlspecialchars_decode($d_employeeto2['LName'], ENT_QUOTES);
							$firstname 		= htmlspecialchars_decode($d_employeeto2['FName'], ENT_QUOTES);
							$middlename 	= htmlspecialchars_decode($d_employeeto2['MName'], ENT_QUOTES);
							if($middlename === ""){
								$employeeto2Name = $firstname.' '.$lastname;
							}else{
								$employeeto2Name = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
							}
							$employeeto2Name = str_replace("-", " - ", $employeeto2Name);
							$employeeto2Name = str_replace(" - ", "-", $employeeto2Name);
							
							$reportedToName = $reportedToName.' and '.$msal_particular.' '.strtoupper($employeeto2Name).'.';

						}
					}


				}else if($empd_reportedTo <> 0){

					$q_employeeto 	= "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo'";
					$r_employeeto 	= mysqli_query($conhris,$q_employeeto) or die(mysql_error());
					$d_employeeto 	= mysqli_num_rows($r_employeeto);
					if($d_employeeto > 0 ){
						while($d_employeeto = mysqli_fetch_assoc($r_employeeto)) {
							$me_salutation 	= $d_employeeto['me_salutation'];
							$q_salutation = "SELECT * from masterfile_salutation WHERE msal_id='$me_salutation'";
							$r_salutation = mysqli_query($conhris,$q_salutation) or die(mysql_error());
							$d_salutation = mysqli_num_rows($r_salutation);
							if($d_salutation > 0 ){
								while($d_salutation = mysqli_fetch_assoc($r_salutation)){
									$msal_particular = $d_salutation['msal_particular'].'.';
								}
							}else{
								$msal_particular 	= "";
							}

							$lastname 		= htmlspecialchars_decode($d_employeeto['LName'], ENT_QUOTES);
							$firstname 		= htmlspecialchars_decode($d_employeeto['FName'], ENT_QUOTES);
							$middlename 	= htmlspecialchars_decode($d_employeeto['MName'], ENT_QUOTES);
							if($middlename === ""){
								$employeetoName = $firstname.' '.$lastname;
							}else{
								$employeetoName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
							}
							$employeetoName = str_replace("-", " - ", $employeetoName);
							$employeetoName = str_replace(" - ", "-", $employeetoName);

							$reportedToName = 'And will be directly reporting to '.$msal_particular.' '.strtoupper($employeetoName).'.';

						}
					}
					
				}

				if($d_emprebranchcnt[0] != 0){

					$branchlist 	= "BRANCH LIST ";
                	$company_tname 	= "";
                	$q_mcompbranch 	= "SELECT * FROM company as comp, branch as br, employmentreassignment_branch as emprb WHERE 
									comp.comp_id=br.comp_id and br.branch_id=emprb.emprb_branchID and emprb.emprb_EmpID='$employeeID' 
									and emprb.emprb_empraID='$empra_id' order by comp.comp_id asc, br.branch_name asc";
					$r_mcompbranch 	= mysqli_query($conhris,$q_mcompbranch) or die(mysql_error());
					$d_mcompbranch 	= mysqli_num_rows($r_mcompbranch);
					if($d_mcompbranch > 0 ){
						while($d_mcompbranch = mysqli_fetch_assoc($r_mcompbranch)) {

							$company_name 	= strtoupper($d_mcompbranch['comp_name']);
							$branch_name 	= strtoupper($d_mcompbranch['branch_name']);

							if($company_tname != $company_name){
								$branchlist = $branchlist.'* '.$company_name.' : '.$branch_name.', ';
							}else{
								$branchlist = $branchlist.''.$branch_name.', ';
							}

							$company_tname = $company_name;
						}
					}else{
						$branchlist = "UNKNOWN, ";
					}

					// $branchlist 	= "BRANCH LIST ";
                	// $company_tname 	= "";
                	// $q_emprabranch 	= "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$employeeID' and 
                	// 				emprb_empraID='$empra_id'";
					// $r_emprabranch 	= mysqli_query($conhris,$q_emprabranch) or die(mysql_error());
					// $d_emprabranch 	= mysqli_num_rows($r_emprabranch);
					// if($d_emprabranch > 0 ){
					// 	while($d_emprabranch = mysqli_fetch_assoc($r_emprabranch)) {

					// 		$emprb_id 		= $d_emprabranch['emprb_id'];
					// 		$emprb_branchID = $d_emprabranch['emprb_branchID'];
					// 		$emprb_status 	= $d_emprabranch['emprb_status'];
					// 		$q_mcompbranch 	= "SELECT * FROM company as comp, branch as br WHERE comp.comp_id=br.comp_id and 
					// 						br.branch_id='$emprb_branchID' order by comp.comp_id asc, branch_name asc";
					// 		$r_mcompbranch 	= mysqli_query($conhris,$q_mcompbranch) or die(mysql_error());
					// 		$d_mcompbranch 	= mysqli_num_rows($r_mcompbranch);
					// 		if($d_mcompbranch > 0 ){
					// 			while($d_mcompbranch = mysqli_fetch_assoc($r_mcompbranch)) {
					// 				$company_name 	= strtoupper($d_mcompbranch['comp_name']);
					// 				$branch_name 	= strtoupper($d_mcompbranch['branch_name']);
					// 			}
					// 		}else{
					// 			$company_name 	= "Error";
					// 			$branch_name 	= "Error";
					// 		}
					// 		if($company_tname != $company_name){
					// 			$branchlist = $branchlist.'* '.$company_name.' : '.$branch_name.', ';
					// 		}else{
					// 			$branchlist = $branchlist.''.$branch_name.', ';
					// 		}

					// 		$company_tname = $company_name;
							
					// 	}
					// }

                }else{

                	$branchlist 	= "";

                }

				if($empd_remark === "Retained"){

					echo '

						<li class="mt-2">
							<div >
			                    <div class="hstack">
			                        <div class="flex-grow-1">
			                            <h6 class="fs-md mb-0"><u>';

	                                        for ($i=0; $i < 40; $i++) { 
	                                            echo "&nbsp;";
	                                        }                                       

			                            	echo '
			                            	</u>&nbsp;'.strtoupper($empreassign).'
			                            <h6>
			                        </div>
			                        <div class="flex-shrink-0">
			                            <p class="text-dark mb-0">Effective: '.strtoupper($empd_effectiveDate).'</p>
			                        </div>
			                    </div>
			                    <p class="review-desc mb-0">'.$empd_remark.' as <b>'.$mpos_particular.' of '.$mdep_particular.', '.$branchcompany.'</b>. '.
			                    	$empd_dparticular.' '.$reportedToName.'<br/>'.$branchlist.'
			                    </p>
			                </div>

		                </li>
		                

					';


				}else{


					echo '

						<li class="mt-2">
							<div >
			                    <div class="hstack">
			                        <div class="flex-grow-1">
			                            <h6 class="fs-md mb-0"><u>';

	                                        for ($i=0; $i < 40; $i++) { 
	                                            echo "&nbsp;";
	                                        }

			                            echo '
			                            </u>&nbsp;'.strtoupper($empreassign).'<h6>
			                        </div>
			                        <div class="flex-shrink-0">
			                            <p class="text-dark mb-0">Effective: '.strtoupper($empd_effectiveDate).'</p>
			                        </div>
			                    </div>
			                    <p class="review-desc mb-0">'.$empd_remark.', from : '.$empd_branchFrom.' to <b>'.$mpos_particular.' of '.$mdep_particular.', '.$branchcompany.'</b>. '.$empd_dparticular.' '.$reportedToName.' '.$branchlist.'</p>
			                </div>

		                </li>
		                

					';


				}
				
			

				// <li class="d-flex mt-1" style="width:auto">
                //     <div class="d-flex gap-2" >
	            //         <div class="flex-grow-1" style="width:auto">
	            //             <span class="text-muted clearfix float-end">Eff : '.strtoupper($empd_effectiveDate).'</span>
	            //             <h6 class="fs-md mb-1">__________ '.strtoupper($employeeName).'<h6>
	            //             <p class="review-desc mb-0">'.$empd_remark.', from : '.$empd_branchFrom.' to <b>'.$mpos_particular.' of '.$branchcompany.'</b>.'.$empd_dparticular.' '.$reportedToName.'</p>
	            //         </div>
	            //     </div>
                // </li>

                // <li class="d-flex mt-1">
                //     <div class="flex-grow-1">
                //     	<h6 class="fs-md mb-1" id="billing-name">__________ '.strtoupper($employeeName).'</h6>
                //         <p class="text-muted">
                //         '.$empd_remark.', from : '.$empd_branchFrom.' to <b>'.$mpos_particular.' of '.$branchcompany.'</b>.'.$empd_dparticular.' '.$reportedToName.'</p>
                //     </div>
                //     <div class="flex-shrink-0">
                //         <div class="form-check form-switch">
                //             Eff : '.strtoupper($empd_effectiveDate).'
                //         </div>
                //     </div>
                // </li>

				

			}

		}

	}

	if($master_key === 'idEmploymentReAssignmentHeader'){

		$q_reAssignmentHeader = "SELECT * FROM employmentreassignment WHERE empra_id='$empra_id'";
		$r_reAssignmentHeader = mysqli_query($conhris,$q_reAssignmentHeader) or die(mysql_error());
		$d_reAssignmentHeader = mysqli_num_rows($r_reAssignmentHeader);
		if($d_reAssignmentHeader > 0 ){
			while($d_reAssignmentHeader = mysqli_fetch_assoc($r_reAssignmentHeader)) {

				$empra_serial 			= strtoupper($d_reAssignmentHeader['empra_serial']);
				$empra_localserial 	= $d_reAssignmentHeader['empra_localserial'];
				$empra_periodDate 		= strtoupper(date('MdY', strtotime($d_reAssignmentHeader['empra_periodDate'])));
				$empra_preparedBy 		= $d_reAssignmentHeader['empra_preparedBy'];
				$empra_notedBy 			= $d_reAssignmentHeader['empra_notedBy'];

				// echo $empra_preparedBy.' '.$empra_notedBy;
				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd WHERE me.me_empdID=empd.empd_id and me.EmpID='$empra_preparedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$EmpNamePrep 	= $d_employee['FName'].' '.strtoupper(substr($d_employee['MName'], 0, 1)).'. '.$d_employee['LName'];
						$empd_mposID 	= $d_employee['empd_mposID'];
						$q_position = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
						$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
						$d_position = mysqli_num_rows($r_position);
						if($d_position > 0 ){
							while($d_position = mysqli_fetch_assoc($r_position)){
								$mpos_particularPrep = ucwords(strtolower($d_position['mpos_particular']));
							}
						}

					}
				}else{

					$EmpNamePrep 			= "Unknown";
					$mpos_particularPrep 	= "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd WHERE me.me_empdID=empd.empd_id 
							and me.EmpID='$empra_notedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$EmpNameNoted 	= $d_employee['FName'].' '.strtoupper(substr($d_employee['MName'], 0, 1)).'. '.$d_employee['LName'];
						$empd_mposID 	= $d_employee['empd_mposID'];
						$q_position = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
						$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
						$d_position = mysqli_num_rows($r_position);
						if($d_position > 0 ){
							while($d_position = mysqli_fetch_assoc($r_position)){
								$mpos_particularNoted = ucwords(strtolower($d_position['mpos_particular']));
							}
						}

					}
				}else{

					$EmpNameNoted 			= "Unknown";
					$mpos_particularNoted 	= "Unknown";
				}

				echo 'HRIS#'.$empra_serial.'*+*+*HRD#'.
					$empra_localserial.'*+*+*'.
					$empra_periodDate.'*+*+*'.
					$EmpNamePrep.'*+*+*'.
					$mpos_particularPrep.'*+*+*'.
					$EmpNameNoted.'*+*+*'.
					$mpos_particularNoted;

			}

		}

	}


	include("conn_close.php");
	
 ?>