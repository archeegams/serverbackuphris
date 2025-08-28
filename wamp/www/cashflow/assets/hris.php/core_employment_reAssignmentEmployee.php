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
	$empd_createdBy = $_SESSION['hris_EmpID'];
	$empd_createdAt	= date('Y/m/d H:i:s');
	$empd_modifiedBy = $_SESSION['hris_EmpID'];
	$empd_modifiedAt = date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'getEmployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["idSearchEmployee"];
		$empd_empraID 		= $_POST["empd_empraID"];

		if($config_area === "mgc"){

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID=1 or emps.emps_mesID=21) and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";
		
		}else if($config_area === "affiliates"){

			$q_count = "SELECT COUNT(*) FROM configuration_request WHERE confr_hrisid='$hris_EmpID'"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);

			if($d_count[0] == 1){

				$q_selectedbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $d_selectedbranch['confr_request'];
					}
				}
				$selected_id = $get_branchid;
				
			}else{
				$get_branchid 	= '';
				$q_selectedbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $get_branchid.', '.$d_selectedbranch['confr_request'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);
			}

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID=1 or emps.emps_mesID=21) and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
						and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";

	 	
		}

		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= $d_employee['mpos_particular'];
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];

				$q_count = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_empraID='$empd_empraID' and empd_appID='$me_appID'"; 
				$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
				$d_count = mysqli_fetch_row($r_count);

				if($d_employee['CallSign'] === '*'){
					$CallSign 	= '';
				}else{
					$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				$q_WorkStatus 	= "SELECT * FROM employmentworkstatus as empws, 
								masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}

				$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
				$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
				$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
				if($d_MEmpStatus > 0 ){
					while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {
						$mes_id = $d_MEmpStatus['mes_id'];
						if($mes_id == 1 || $mes_id == 21){
							$getEmpStatus 	= "<span class='badge bg-success'>".
											$d_MEmpStatus['mes_particular']."</span>";
							$mes_particular = $d_MEmpStatus['mes_particular'];
						}else{
							$getEmpStatus 	= "<span class='badge bg-danger'>".
											$d_MEmpStatus['mes_particular']."</span>";
							$mes_particular = $d_MEmpStatus['mes_particular'];
						}


			    	}
				}else{
					$getEmpStatus 	= "Unknown";
					$mes_particular = "Unknown";
				}


				$employeeCount = $employeeCount + 1;
				// id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'" class="p-0">
				echo '
				
					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="idEmployee*+*+*'.
                                	$EmpID.'*+*+*'.
                                	$me_appID.'*+*+*'.
                                	strtoupper($getName).'*+*+*'.
                                	$imagesource.'*+*+*'.
                                	$d_count[0].'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.ucwords(strtolower($getName)).'</p>
                                </a>';

                                if($mes_particular === "Active" || $mes_particular === "Transferred"){

                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';

                                }else{

                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';
                                }
                                
                            echo '</div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$employeeCount = 0;
			
			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any '.$idSearchEmployee.' in Employee List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'getEmployeeOldDesignation'){

		$me_appID 	= $_POST["appID"];
		$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$me_appID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$me_empdID 		= $d_employee['me_empdID'];
				$q_raEmployee 	= "SELECT * FROM employmentdesignation WHERE empd_id='$me_empdID' order by empd_effectiveDate desc";
				$r_raEmployee 	= mysqli_query($conhris,$q_raEmployee) or die(mysql_error());
				$d_raEmployee	= mysqli_num_rows($r_raEmployee);
				if($d_raEmployee > 0 ){
					while($d_raEmployee = mysqli_fetch_assoc($r_raEmployee)) {

						$empd_branchID 		= $d_raEmployee['empd_branchID'];
						$empd_mposID 		= $d_raEmployee['empd_mposID'];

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

						echo ucwords(strtolower($mpos_particular)).' of '.$branchcompany;
					}
				}
			}

		}else{

			echo "Error : No old Designation";

		}

	}



	if($master_key === 'listofEmployeeReassign'){

		$empd_empraID 	= $_POST["empd_empraID"];
		$q_raEmployee 	= "SELECT * FROM employmentdesignation WHERE empd_empraID='$empd_empraID' order by empd_effectiveDate desc";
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

						$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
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
									$msal_particular = $d_salutation['msal_particular'].'.';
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
									$msal_particular = $d_salutation['msal_particular'].'.';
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
					<div class="card">
                        <div class="card-body">
							<div class="acitivity-item py-2 d-flex">
								<div class="d-flex position-relative">
                                	<img src="'.$imagesource.'" class="flex-shrink-0 me-3 avatar-xl rounded" alt="" style="border: gray 1px; border-style:dashed">
                                <div>
                                    <h5 class="mt-0">'.$EmpName.'</h5>
                                    <p>	From : '.$empd_branchFrom.'<br/>
                                    	To : <b>'.$mpos_particular.' of '.$branchcompany.'</b><br/>
                                    	<i class="ri-check-line text-success align-bottom me-1"></i> '.$empd_remark.' Effective <span class="badge bg-success">'.$empd_effectiveDate.'</span> '.$empd_dparticular.' '.$reportedToName.'</p>
                                    	
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3"></div>';

                        if($configCategory === "superadministrator"){

                        	echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $empd_empraID.'*+*+*'.
		                            strtoupper($EmpName).'*+*+*'.
		                            $empd_appID.'*+*+*'.
		                            $d_count[0].'*+*+*'.
		                            $empd_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="remove*+*+*'.
		                            $empd_empraID.'*+*+*'.
		                            strtoupper($EmpName).'*+*+*'.
		                            $empd_appID.'*+*+*'.
		                            $d_count[0].'*+*+*'.
		                            $empd_id.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';

                        }else{

                        	echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.
		                            $empd_empraID.'*+*+*'.
		                            strtoupper($EmpName).'*+*+*'.
		                            $empd_appID.'*+*+*'.
		                            $d_count[0].'*+*+*'.
		                            $empd_id.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="remove*+*+*'.
		                            $empd_empraID.'*+*+*'.
		                            strtoupper($EmpName).'*+*+*'.
		                            $empd_appID.'*+*+*'.
		                            $d_count[0].'*+*+*'.
		                            $empd_id.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

	                    	';

                        }

                		echo '</div>
                		</div>
                	</div>
				';


			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Employee ReAssignment "</h5>
                                        <p class="text-muted mb-0">We did not find any ReAssignment for you.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}


	if($master_key === 'getCompanyBranch'){

		$empCompanyBranch 		= 0;
		$idSearchCompanyBranch 	= $_POST["idSearchCompanyBranch"];

		// if($config_area === "mgc"){

		// 	$q_company = "SELECT * FROM company WHERE comp_status='active'";
			
		// }else if($config_area === "affiliates"){

		// 	$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE confr_hrisid='$hris_EmpID'"; 
		// 	$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
		// 	$d_rcount = mysqli_fetch_row($r_rcount);

		// 	if($d_rcount[0] == 1){

		// 		$q_sbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
		// 		$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
		// 		$d_sbranch = mysqli_num_rows($r_sbranch);
		// 		if($d_sbranch > 0 ){
		// 			while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
		// 				$get_branchid = $d_sbranch['confr_request'];
		// 			}
		// 		}
		// 		$selected_id = $get_branchid;

		// 	}else{

		// 		$get_branchid = '';
		// 		$q_sbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
		// 		$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
		// 		$d_sbranch = mysqli_num_rows($r_sbranch);
		// 		if($d_sbranch > 0 ){
		// 			while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
		// 				$get_branchid = $get_branchid.', '.$d_sbranch['confr_request'];
		// 			}
		// 		}
		// 		$get_branch 	= substr($get_branchid, 1);
		// 		$branchid_array = array_map('intval', explode(',', $get_branch));
		// 		$selected_id 	= implode("','", $branchid_array);

		// 	}

		// 	$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
		// 				comp_status='active'";

		// }
		
		$q_company = "SELECT * FROM company WHERE comp_status='active'";
		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				$comp_id 	= $d_company['comp_id'];
				$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active' 
							and branch_name LIKE '%".$idSearchCompanyBranch."%' order by branch_name asc";
				$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
				$d_branch 	= mysqli_num_rows($r_branch);
				if($d_branch > 0 ){
					while($d_branch = mysqli_fetch_assoc($r_branch)) {
						
						$branch_id 		= $d_branch['branch_id'];
						$branch_name 	= $d_branch['branch_name'];
						$empCompanyBranch = $empCompanyBranch + 1;
						$compbranch = strtoupper($d_company['comp_name']).', '.ucwords(strtolower($branch_name));
						echo '

							<li class="list-group-item list-group-item-info">
		                        <div class="d-flex align-items-center">
		                            <div class="chat-user-img flex-shrink-0 me-2">
		                                <div class="avatar-xs">
		                                    <img src="../assets/images/hris.icon/hris.branch.png" class="rounded-circle img-fluid" alt="">
		                                </div>
		                            </div>
		                            <div class="flex-grow-1 overflow-hidden">
		                                <a href="#'.$branch_id.'" 
		                                	id="idBranch*+*+*'.
		                                	$branch_id.'*+*+*'.
		                                	$compbranch.'*+*+*'.
		                                	$comp_id.'" 
		                                	class="p-0"><p class="fw-medium text-truncate mb-0">
		                                	'.ucwords(strtolower($branch_name)).'</p></a>
		                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-building text-success"></i> '.strtoupper($d_company['comp_name']).'</div>
		                            </div>
		                        </div>
		                    </li>

						';

			    	}

				}
				
			}
		}else{
			$empCompanyBranch = 0;
			echo $empCompanyBranch;
		}

	}

	if($master_key === 'getHiredPosition'){

		$appPosition 		= 0;
		$idSearchHiredPosition 	= $_POST["idSearchHiredPosition"];

		$q_mPosition 	= "SELECT * FROM masterfile_position WHERE 
						mpos_particular LIKE '%".$idSearchHiredPosition."%' 
						order by mpos_particular desc limit 0,15";
		$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
		$d_mPosition	= mysqli_num_rows($r_mPosition);
		if($d_mPosition > 0 ){
			while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

				$mpos_id 			= $d_mPosition['mpos_id'];
				$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
				$appPosition 		= $appPosition + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mpos_id.'" 
                                	id="idPosition*+*+*'.
                                	$mpos_id.'*+*+*'.
                                	strtoupper($mpos_particular).'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.strtoupper($mpos_particular).'</p></a>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$appPosition = 0;
			echo $appPosition;
		}

	}


	if($master_key === 'empd_mdepID'){

		echo '<option selected id="0">Select Your Department</option>';
		$q_department 	= "SELECT * FROM masterfile_department WHERE mdep_status='active' 
						order by mdep_particular asc";
		$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
		$d_department 	= mysqli_num_rows($r_department);
		if($d_department > 0 ){
			while($d_department = mysqli_fetch_assoc($r_department)) {
				
				$mdep_id 			= $d_department['mdep_id'];
				$mdep_particular 	= $d_department['mdep_particular'];

				echo '<option id="'.$mdep_id.'">'.$mdep_particular.'</option>';

	    	}

		}

	}

	if($master_key === 'getreportedTo'){

		$empreportedTo 		= 0;
		$idSearchreportedTo 	= $_POST["idSearchreportedTo"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id 
					and emps.emps_mesID='1' and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchreportedTo."%' 
					or me.LName LIKE '%".$idSearchreportedTo."%' or me.CallSign LIKE 
					'%".$idSearchreportedTo."%' or me.MName LIKE '%".$idSearchreportedTo."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$me_appID 		= $d_employee['me_appID'];
				$LName 			= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$FName 			= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$MName 			= htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				$getName 		= $LName.', '.$FName.' '.$MName;
				$empWStatusID 	= $d_employee['me_empwsID'];

				if($d_employee['CallSign'] === '*'){
					$CallSign 	= '';
				}else{
					$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				$q_WorkStatus 	= "SELECT * FROM employmentworkstatus as empws, 
								masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}


				$empreportedTo = $empreportedTo + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$me_appID.'" 
                                	id="idEmployee*+*+*'.$me_appID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords($getName).'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$empreportedTo = 0;
			echo $empreportedTo;
		}

	}


	if($master_key === 'getreportedTo2'){

		$empreportedTo2 		= 0;
		$idSearchreportedTo2	= $_POST["idSearchreportedTo2"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id 
					and emps.emps_mesID='1' and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
					empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
					(me.FName LIKE '%".$idSearchreportedTo2."%' 
					or me.LName LIKE '%".$idSearchreportedTo2."%' or me.CallSign LIKE 
					'%".$idSearchreportedTo2."%' or me.MName LIKE '%".$idSearchreportedTo2."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$me_appID 		= $d_employee['me_appID'];
				$LName 			= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$FName 			= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$MName 			= htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				$getName 		= $LName.', '.$FName.' '.$MName;
				$empWStatusID 	= $d_employee['me_empwsID'];

				if($d_employee['CallSign'] === '*'){
					$CallSign 	= '';
				}else{
					$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				$q_WorkStatus 	= "SELECT * FROM employmentworkstatus as empws, 
								masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}

				$empreportedTo2 = $empreportedTo2 + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$me_appID.'" 
                                	id="idEmployee*+*+*'.$me_appID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords($getName).'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$empreportedTo2 = 0;
			echo $empreportedTo2;
		}

	}

	if($master_key === 'idNewReassignmentDesignationConfirmationEvent'){

		$empd_id 			= $_POST['empd_id'];
		$empd_Empid 		= $_POST['empd_Empid'];
		$empd_appID 		= $_POST['empd_appID'];
		$empd_empraID 		= $_POST['empd_empraID'];
		$empd_branchID 		= $_POST['empd_branchID'];
		$empd_mposID 		= $_POST['empd_mposID'];
		$empd_mdepID 		= $_POST['empd_mdepID'];
		$empd_dparticular 	= htmlspecialchars($_POST["empd_dparticular"], ENT_QUOTES);
		$empd_reportedTo 	= $_POST['empd_reportedTo'];
		$empd_reportedTo2 	= $_POST['empd_reportedTo2'];
		$empd_remark 		= $_POST['empd_remark'];
		$empd_effectiveDate = date('Y-m-d', strtotime($_POST["empd_effectiveDate"]));
		$empd_branchFrom 	= $_POST['empd_branchFrom'];

		// $q_appHireCount 	= "SELECT COUNT(*) FROM masterfile_employee WHERE me_appID='$idAppID'"; 
		// $r_appHireCount 	= mysqli_query($conhris,$q_appHireCount) or die(mysql_error());
		// $d_appHireCount 	= mysqli_fetch_row($r_appHireCount);

		if($empd_id == 0){

			if($empd_effectiveDate <= $datenow){

				$q_designation 	= "INSERT INTO employmentdesignation VALUES(null,'$empd_appID','0',
								'$empd_branchID','$empd_mposID','$empd_mdepID','$empd_effectiveDate',
								'$empd_remark','active','$empd_branchFrom','$empd_dparticular',
								'$empd_reportedTo','$empd_empraID','$empd_reportedTo2','$empd_createdBy',
								'$empd_createdAt','$empd_modifiedBy','$empd_modifiedAt')";
				$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());

				$q_company 	= "SELECT * from branch as br, company as comp WHERE 
							br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$empd_companyID = $d_company['comp_id'];
					}
				}else{
					$empd_companyID = 0;
				}

				$q_empPosition 	= "SELECT * from employmentposition WHERE epos_compID='$empd_companyID' and epos_mposID='$empd_mposID'";
				$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
				$d_empPosition 	= mysqli_num_rows($r_empPosition);
				if($d_empPosition > 0 ){
					while($d_empPosition = mysqli_fetch_assoc($r_empPosition)){
						$epos_confCategory = $d_empPosition['epos_confCategory'];
					}
				}else{
					$epos_confCategory = "error";
				}

				$q_configuration  	= "UPDATE configuration SET conf_category='$epos_confCategory', conf_createdAt='$datenowtime' 
									WHERE conf_hrisid='$empd_Empid'";
				$r_configuration 	= mysqli_query($conhris,$q_configuration) or die(mysql_error());

			}else{

				$q_designation 	= "INSERT INTO employmentdesignation VALUES(null,'$empd_appID','0',
								'$empd_branchID','$empd_mposID','$empd_mdepID','$empd_effectiveDate',
								'$empd_remark','pending','$empd_branchFrom','$empd_dparticular',
								'$empd_reportedTo','$empd_empraID','$empd_reportedTo2','$empd_createdBy',
								'$empd_createdAt','$empd_modifiedBy','$empd_modifiedAt')";
				$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());

			}
			
			// $app_apptlID 	= mysqli_insert_id($conhris);
			echo "success";

		}else{

			
			if($empd_effectiveDate <= $datenow){

				$q_designation  = "UPDATE employmentdesignation SET empd_branchID='$empd_branchID', empd_mposID='$empd_mposID', 
								empd_mdepID='$empd_mdepID', empd_effectiveDate='$empd_effectiveDate', empd_remark='$empd_remark', 
								empd_status='active', empd_dparticular='$empd_dparticular', empd_reportedTo='$empd_reportedTo', 
								empd_reportedTo2='$empd_reportedTo2', empd_modifiedBy='$empd_modifiedBy', 
								empd_modifiedAt='$empd_modifiedAt' WHERE empd_id='$empd_id'";
				$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());

				$q_company 	= "SELECT * from branch as br, company as comp WHERE 
							br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$empd_companyID = $d_company['comp_id'];
					}
				}else{
					$empd_companyID = 0;
				}

				$q_empPosition 	= "SELECT * from employmentposition WHERE epos_compID='$empd_companyID' and epos_mposID='$empd_mposID'";
				$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
				$d_empPosition 	= mysqli_num_rows($r_empPosition);
				if($d_empPosition > 0 ){
					while($d_empPosition = mysqli_fetch_assoc($r_empPosition)){
						$epos_confCategory = $d_empPosition['epos_confCategory'];
					}
				}else{
					$epos_confCategory = "error";
				}

				$q_configuration  	= "UPDATE configuration SET conf_category='$epos_confCategory', conf_createdAt='$datenowtime' 
									WHERE conf_hrisid='$empd_Empid'";
				$r_configuration 	= mysqli_query($conhris,$q_configuration) or die(mysql_error());

			}else{

				$q_designation  = "UPDATE employmentdesignation SET empd_branchID='$empd_branchID', empd_mposID='$empd_mposID', 
								empd_mdepID='$empd_mdepID', empd_effectiveDate='$empd_effectiveDate', empd_remark='$empd_remark', 
								empd_status='pending', empd_dparticular='$empd_dparticular', empd_reportedTo='$empd_reportedTo', 
								empd_reportedTo2='$empd_reportedTo2', empd_modifiedBy='$empd_modifiedBy', 
								empd_modifiedAt='$empd_modifiedAt' WHERE empd_id='$empd_id'";
				$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());
				
			}
			
			echo "alter";

		}


	}


	if($master_key === 'listofEmployeeReassignEdit'){

		$empReassignEmpdID 	= $_POST['empReassignEmpdID'];
		$q_empDesignation 	= "SELECT * FROM employmentdesignation WHERE empd_id='$empReassignEmpdID'";
		$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
		$d_empDesignation 	= mysqli_num_rows($r_empDesignation);
		if($d_empDesignation > 0 ){
			while($d_empDesignation = mysqli_fetch_assoc($r_empDesignation)) {

				$empd_id 			= $d_empDesignation['empd_id'];
				$empd_appID 		= $d_empDesignation['empd_appID'];
				$empd_dparticular 	= htmlspecialchars_decode($d_empDesignation['empd_dparticular'], ENT_QUOTES);
				$empd_branchFrom 	= htmlspecialchars_decode($d_empDesignation['empd_branchFrom'], ENT_QUOTES);

				$empd_branchID 		= $d_empDesignation['empd_branchID'];
				$empd_mposID 		= $d_empDesignation['empd_mposID'];
				$empd_mdepID 		= $d_empDesignation['empd_mdepID'];
				$empd_effectiveDate = date('d M, Y', strtotime($d_empDesignation['empd_effectiveDate']));

				$empd_remark 		= $d_empDesignation['empd_remark'];
				$empd_reportedTo 	= $d_empDesignation['empd_reportedTo'];
				$empd_reportedTo2 	= $d_empDesignation['empd_reportedTo2'];

				$q_empReassign = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_appID'";
				$r_empReassign = mysqli_query($conhris,$q_empReassign) or die(mysql_error());
				$d_empReassign	= mysqli_num_rows($r_empReassign);
				if($d_empReassign > 0 ){
					while($d_empReassign = mysqli_fetch_assoc($r_empReassign)) {
						$employeeID = $d_empReassign['EmpID'];
					}
				}else{
					$employeeID = "Error";
				}

				$q_company 	= "SELECT * from branch as br, company as comp WHERE 
							br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$branchcompany 	= strtoupper($d_company['comp_name']).', '.ucwords(strtolower($d_company['branch_name']));
						$empd_branchID 	= $d_company['branch_id'];
						$empd_companyID = $d_company['comp_id'];
					}
				}else{
					$branchcompany 	= "Unknown";
					$empd_branchID 	= 0;
					$empd_companyID = 0;
				}

				$q_position = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
				$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
				$d_position = mysqli_num_rows($r_position);
				if($d_position > 0 ){
					while($d_position = mysqli_fetch_assoc($r_position)){
						$empd_mposID 	= $d_position['mpos_id'];
						$positionName 	= $d_position['mpos_particular'];
						
					}
				}else{
					$empd_mposID 	= 0;
					$positionName 	= "Any Vacant Position";
				}

				$q_department 	= "SELECT * from masterfile_department WHERE mdep_id='$empd_mdepID'";
				$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
				$d_department 	= mysqli_num_rows($r_department);
				if($d_department > 0 ){
					while($d_department = mysqli_fetch_assoc($r_department)){
						$deparmentName	= $d_department['mdep_particular'];
					}
				}else{

					$deparmentName	= "Select Your Department";

				}

				if($empd_reportedTo == 0){

					$editReportedTo 	= 0;
					$editReportedName 	= "";

				}else{

					$editReportedTo 	= $empd_reportedTo;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$editReportedName 	= strtoupper($d_employee['LName'].', '.
												$d_employee['FName'].' '.$d_employee['MName']);
						}
					}

				}

				if($empd_reportedTo2 == 0){
					$editReportedTo2 	= 0;
					$editReportedName2 	= "";

				}else{

					$editReportedTo2 	= $empd_reportedTo2;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo2'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$editReportedName2 	= strtoupper($d_employee['LName'].', '.
												$d_employee['FName'].' '.$d_employee['MName']);
						}
					}

				}

				echo $empd_id.'*+*+*'.
					$empd_branchFrom.'*+*+*'.
					$empd_effectiveDate.'*+*+*'.
					$empd_remark.'*+*+*'.
					$empd_branchID.'*+*+*'.
					$empd_companyID.'*+*+*'.
					$branchcompany.'*+*+*'.
					$empd_mposID.'*+*+*'.
					$positionName.'*+*+*'.
					$deparmentName.'*+*+*'.
					$empd_dparticular.'*+*+*'.
					$editReportedTo.'*+*+*'.
					$editReportedName.'*+*+*'.
					$editReportedTo2.'*+*+*'.
					$editReportedName2.'*+*+*'.
					$employeeID;

			}
		}

		// echo "archee";
	}


	if($master_key === 'listofEmployeeReassignRemove'){

		$empd_id 	= $_POST["empd_id"];
		$q_remove 	= "DELETE FROM employmentdesignation WHERE empd_id='$empd_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

















	include("conn_close.php");
	
 ?>