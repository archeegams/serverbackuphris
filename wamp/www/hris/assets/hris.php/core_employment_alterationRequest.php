<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mu_createdBy 	= $_SESSION['hris_EmpID'];
	$mu_createdAt 	= date('Y/m/d H:i:s');

	if($master_key === 'idEmployeelist'){

		$idSearchEmployee 	= $_POST['idSearchEmployee'];

		if($config_area === "mgc"){

			$q_mtransactioncnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by me.me_forAlteration asc, me.LName asc limit 0,30";
				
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

			$q_mtransactioncnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
						(me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by me.me_forAlteration asc, me.LName asc limit 0,30";


		}

		$r_mtransactioncnt 	= mysqli_query($conhris,$q_mtransactioncnt) or die(mysql_error());
		$d_mtransactioncnt 	= mysqli_fetch_row($r_mtransactioncnt);
		$counter 			= $d_mtransactioncnt[0];

		if($counter == 0){
			$height = "230";
		}else if($counter <= 10){
			$height = $counter * 58;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
							'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
							or me.me_companyID LIKE '%".$idSearchEmployee."%') 
							order by me.me_forAlteration asc, me.LName asc limit 0,30";
					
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
							(me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
							'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
							or me.me_companyID LIKE '%".$idSearchEmployee."%') 
							order by me.me_forAlteration asc, me.LName asc limit 0,30";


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
					$me_forAlteration 	= $d_employee['me_forAlteration'];

					$fullname 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
					$allname 	= strtoUpper($fullname);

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

					$q_configuration = "SELECT * FROM configuration WHERE conf_hrisid='$EmpID'";
					$r_configuration = mysqli_query($conhris,$q_configuration) or die(mysql_error());
					$d_configuration 	= mysqli_num_rows($r_configuration);
					if($d_configuration > 0 ){
						while($d_configuration = mysqli_fetch_assoc($r_configuration)) {

							$conf_status 	= $d_configuration['conf_status'];
							$conf_category 	= $d_configuration['conf_category'];
							$conf_area 		= $d_configuration['conf_area'];

			        	}
					}else{
						$conf_status 	= "Unknown";
						$conf_category 	= "Unknown";
						$conf_area 		= "Unknown";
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

					$q_masterfileUser = "SELECT * FROM masterfile_user WHERE mu_emp_id='$EmpID'";
					$r_masterfileUser = mysqli_query($conmasterfile,$q_masterfileUser) or die(mysql_error());
					$d_masterfileUser = mysqli_num_rows($r_masterfileUser);
					if($d_masterfileUser > 0 ){
						while($d_masterfileUser = mysqli_fetch_assoc($r_masterfileUser)) {

							$mu_recovery 	= $d_masterfileUser['mu_recovery'];

			        	}
					}else{
						$mu_recovery 	= "Error";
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
					

		            // if($mes_particular === "Active" || $mes_particular === "Transferred"){

		            // 	$bgcolor = "success";

		            // }else{

		            // 	$bgcolor = "danger";
		            // }

		            if($me_forAlteration === "notallowed"){

		            	$activation = "Activate Alteration";
		            	$bgcolor 	= "danger";

		            }else if($me_forAlteration === "allowed"){

		            	$activation = "Deactivate Alteration";
		            	$bgcolor 	= "info";
		            }

					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$EmpID.'" 
	                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.$me_appID.'*+*+*'.strtoupper($getName).'*+*+*'.$imagesource.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.ucwords(strtolower($getName)).'</p>
	                                </a>';

	                                if($mes_particular === "Active" || $mes_particular === "Transferred"){

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper($mes_particular).' • '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';

	                                }else{

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper($mes_particular).' • '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';
	                                }
	                                
	                            echo '</div>';

	                            if($activation === "Activate Alteration"){

	                            	echo '

		                        		<div class="flex-shrink-0 ms-3">
			                                <div class="d-flex align-items-center gap-3">
				                                <div>
				                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$activation.'" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
				                                    	id="'.$me_forAlteration.'*+*+*'.$EmpID.'*+*+*'.
	                                                	ucwords($fullname).'*+*+*'.
	                                                	$conf_status.'*+*+*'.
	                                                	$conf_category.'*+*+*'.
	                                                	$conf_area.'*+*+*'.
	                                                	$me_forAlteration.'*+*+*'.
	                                                	$imagesource.'">
				                                        <i class="ri-checkbox-circle-line align-middle text-success"></i>
				                                    </button>
				                                </div>
				                                <div>
				                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Print Profile" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
				                                    	id="printable*+*+*'.$EmpID.'*+*+*'.
	                                                	ucwords($fullname).'*+*+*'.
	                                                	$conf_status.'*+*+*'.
	                                                	$conf_category.'*+*+*'.
	                                                	$conf_area.'*+*+*'.
	                                                	$me_forAlteration.'*+*+*'.
	                                                	$imagesource.'">
				                                        <i class="ri-printer-line align-middle text-info"></i>
				                                    </button>
				                                </div>
			                            	</div>
			                            </div>

		                        	';

	                            }else{

	                            	echo '

		                        		<div class="flex-shrink-0 ms-3">
			                                <div class="d-flex align-items-center gap-3">
				                                <div>
				                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$activation.'" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
				                                    	id="'.$me_forAlteration.'*+*+*'.$EmpID.'*+*+*'.
	                                                	ucwords($fullname).'*+*+*'.
	                                                	$conf_status.'*+*+*'.
	                                                	$conf_category.'*+*+*'.
	                                                	$conf_area.'*+*+*'.
	                                                	$me_forAlteration.'*+*+*'.
	                                                	$imagesource.'">
				                                        <i class="ri-close-circle-line align-middle text-danger"></i>
				                                    </button>
				                                </div>
				                                <div>
				                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Print Profile" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
				                                    	id="printable*+*+*'.$EmpID.'*+*+*'.
	                                                	ucwords($fullname).'*+*+*'.
	                                                	$conf_status.'*+*+*'.
	                                                	$conf_category.'*+*+*'.
	                                                	$conf_area.'*+*+*'.
	                                                	$me_forAlteration.'*+*+*'.
	                                                	$imagesource.'">
				                                        <i class="ri-printer-line align-middle text-info"></i>
				                                    </button>
				                                </div>
			                            	</div>
			                            </div>

		                        	';

	                            }

	                        echo'</div>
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
	                                        <p class="text-muted mb-0">We did not find any '.$idSearchEmployee.' in the List.</p>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

				';

			}

		echo '
        		</ul>
        	</div>
        ';
	}

	
	if($master_key === 'EmployeeRequestAlterButton'){

		$EmpID 				= $_POST['EmployeeRequestAlterID'];
		$me_forAlteration 	= $_POST['EmployeeRequestAlterCat'];
		$q_employee 		= "UPDATE masterfile_employee SET me_forAlteration='$me_forAlteration' WHERE EmpID='$EmpID'";
		$r_employee 		= mysqli_query($conhris,$q_employee) or die(mysql_error());
		if($me_forAlteration === "notallowed"){

			echo 'Successfully Deactivated Alteration!';
		}else if($me_forAlteration === "allowed"){

			echo 'Successfully Activated Alteration!';
		}
		

	}

	if($master_key === 'printable'){

		$auth_id 									= $_POST['auth_id'];
		$_SESSION['repEmployeeInformation_Empid'] 	= $auth_id;

	}

	include("conn_close.php");
	
 ?>