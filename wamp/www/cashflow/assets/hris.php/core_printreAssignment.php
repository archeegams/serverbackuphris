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
				$empd_dparticular 	= $d_raEmployee['empd_dparticular'];
				$empd_branchID 		= $d_raEmployee['empd_branchID'];
				$empd_mposID 		= $d_raEmployee['empd_mposID'];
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

						$EmpName 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{

					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$EmpName 		= "System Generated";

				}

				$q_position = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
				$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
				$d_position = mysqli_num_rows($r_position);
				if($d_position > 0 ){
					while($d_position = mysqli_fetch_assoc($r_position)){
						$mpos_particular = ucwords(strtolower($d_position['mpos_particular']));
					}
				}else{
					$mpos_particular 	= "Unknown Designation";
				}

				$q_company 	= "SELECT * from branch as br, company as comp WHERE 
							br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$branchcompany 	= $d_company['comp_name'].' '.ucwords(strtolower($d_company['branch_name']));
					}
				}else{
					$branchcompany 	= "Unknow Company Branch";
				}

				$reportedToName = "";
				if($empd_reportedTo <> 0 && $empd_reportedTo2 <> 0){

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
									$msal_particular = $d_salutation['msal_particular'].'. ';
								}
							}else{
								$msal_particular 	= "";
							}

							$reportedToName = 'And will be directly reporting to '.$msal_particular.''.$d_employeeto['FName'].' '.$d_employeeto['LName'];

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
							$reportedToName = $reportedToName.' and '.$msal_particular.''.$d_employeeto2['FName'].' '.$d_employeeto2['LName'].'.';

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
							$reportedToName = 'And will be directly reporting to '.$msal_particular.''.$d_employeeto['FName'].' '.$d_employeeto['LName'].'.';

						}
					}
					
				}

					
				
			echo '

				<li class="d-flex mt-2">
					<div >
	                    <div class="hstack">
	                        <div class="flex-grow-1">
	                            <h6 class="fs-md mb-0">__________ '.strtoupper($EmpName).'<h6>
	                        </div>
	                        <div class="flex-shrink-0">
	                            <p class="text-muted mb-0">Eff : '.strtoupper($empd_effectiveDate).'</p>
	                        </div>
	                    </div>
	                    <p class="review-desc mb-0">'.$empd_remark.', from : '.$empd_branchFrom.' to <b>'.$mpos_particular.' of '.$branchcompany.'</b>.'.$empd_dparticular.' '.$reportedToName.'</p>
	                </div>

                </li>
                

				';


				// <li class="d-flex mt-1" style="width:auto">
                //     <div class="d-flex gap-2" >
	            //         <div class="flex-grow-1" style="width:auto">
	            //             <span class="text-muted clearfix float-end">Eff : '.strtoupper($empd_effectiveDate).'</span>
	            //             <h6 class="fs-md mb-1">__________ '.strtoupper($EmpName).'<h6>
	            //             <p class="review-desc mb-0">'.$empd_remark.', from : '.$empd_branchFrom.' to <b>'.$mpos_particular.' of '.$branchcompany.'</b>.'.$empd_dparticular.' '.$reportedToName.'</p>
	            //         </div>
	            //     </div>
                // </li>

                // <li class="d-flex mt-1">
                //     <div class="flex-grow-1">
                //     	<h6 class="fs-md mb-1" id="billing-name">__________ '.strtoupper($EmpName).'</h6>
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
				$empra_localhrdSerial 	= $d_reAssignmentHeader['empra_localhrdSerial'];
				$empra_periodDate 		= date('M-d-Y', strtotime($d_reAssignmentHeader['empra_periodDate']));
				$empra_preparedBy 		= $d_reAssignmentHeader['empra_preparedBy'];
				$empra_notedBy 			= $d_reAssignmentHeader['empra_notedBy'];

				echo $empra_preparedBy.' '.$empra_notedBy;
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

				echo 'HRIS#'.$empra_serial.'*+*+*'.
					$empra_localhrdSerial.'*+*+*'.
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