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

	if($master_key === 'idConfigurationRequest'){

		echo '<option id="0">Select Your Company</option>';

		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";
			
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

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_status='active'";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}

	}

	if($master_key === 'searchConfiguration'){

		$idSearchEmployee 	= htmlspecialchars($_POST["searchKeyword"], ENT_QUOTES);

		if($configCategory === "superadministrator"){

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and emps.emps_mesID in (1,5) and me.me_mecID in (1,5,7) and 
						(me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";

		}else{

			if($config_area === "mgc"){

				$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and emps.emps_mesID in (1,5) and me.EmpID<>'702' and 
							me.me_mecID in (1,5,7) and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
							'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
							or me.me_companyID LIKE '%".$idSearchEmployee."%') 
							order by emps.emps_periodDate desc limit 0,15";
				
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

				$q_counter = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and emps.emps_mesID in (1,5) 
							and me.EmpID<>'702' and me.me_mecID in (1,5,7) and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
							'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
							or me.me_companyID LIKE '%".$idSearchEmployee."%') 
							order by emps.emps_periodDate desc limit 0,15";

			}

		}

		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "225";
		}else if($counter <= 10){
			$height = $counter * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($configCategory === "superadministrator"){

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and emps.emps_mesID in (1,5) and me.me_mecID in (1,5,7) and 
							(me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
							'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
							or me.me_companyID LIKE '%".$idSearchEmployee."%') 
							order by emps.emps_periodDate desc limit 0,15";

			}else{

				if($config_area === "mgc"){

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
								masterfile_position as mpos, employmentstatus as emps, branch as br, 
								company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
								empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
								and br.comp_id=com.comp_id and emps.emps_mesID in (1,5) and me.EmpID<>'702' and 
								me.me_mecID in (1,5,7) and (me.FName LIKE '%".$idSearchEmployee."%' 
								or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
								'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
								or me.me_companyID LIKE '%".$idSearchEmployee."%') 
								order by emps.emps_periodDate desc limit 0,15";
					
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
								and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and emps.emps_mesID in (1,5) 
								and me.EmpID<>'702' and me.me_mecID in (1,5,7) and (me.FName LIKE '%".$idSearchEmployee."%' 
								or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
								'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
								or me.me_companyID LIKE '%".$idSearchEmployee."%') 
								order by emps.emps_periodDate desc limit 0,15";

				}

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
							if($mes_id == 1 || $mes_id == 5){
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
					

		            if($mes_particular === "Active" || $mes_particular === "Transferred"){

		            	$bgcolor = "success";

		            }else{

		            	$bgcolor = "danger";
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

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('M d, Y', strtotime($d_employee['emps_periodDate']))).', '.ucwords(strtolower($conf_category)).', <b class="text-dark">'.$mu_recovery.'</b></div>';

	                                }else{

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('M d, Y', strtotime($d_employee['emps_periodDate']))).', '.ucwords(strtolower($conf_category)).', <b class="text-dark">'.$mu_recovery.'</b></div>';
	                                }
	                                
	                      echo '</div>';


	                            if($configCategory === "superadministrator"){

	                            	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $EmpID.'*+*+*'.
					                            ucwords($fullname).'*+*+*'.
					                            $conf_status.'*+*+*'.
					                            $conf_category.'*+*+*'.
					                            $conf_area.'*+*+*'.
					                            str_replace("-","","$me_companyID").'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Company">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="company*+*+*'.
					                            $EmpID.'*+*+*'.
					                            ucwords($fullname).'*+*+*'.
					                            $conf_status.'*+*+*'.
					                            $conf_category.'*+*+*'.
					                            $conf_area.'*+*+*'.
					                            str_replace("-","","$me_companyID").'">
				                            	<i class="ri-building-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Reset Password">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="resetpassword*+*+*'.
					                            $EmpID.'*+*+*'.
					                            ucwords($fullname).'*+*+*'.
					                            $conf_status.'*+*+*'.
					                            $conf_category.'*+*+*'.
					                            $conf_area.'*+*+*'.
					                            str_replace("-","","$me_companyID").'">
				                            	<i class="ri-lock-unlock-line text-success align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

	                            }else if($conf_category != "employee" && $conf_area === "affiliates"){

	                            	// <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                        //     <a href="#" class="d-block text-body p-1 px-2" 
				                    //         id="edit*+*+*'.
				                    //         $EmpID.'*+*+*'.
				                    //         ucwords($fullname).'*+*+*'.
				                    //         $conf_status.'*+*+*'.
				                    //         $conf_category.'*+*+*'.
				                    //         $conf_area.'*+*+*'.
				                    //         str_replace("-","","$me_companyID").'">
			                        //     	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                        //     </a>
			                        // </div>

	                            	echo '

				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Company">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="company*+*+*'.
					                            $EmpID.'*+*+*'.
					                            ucwords($fullname).'*+*+*'.
					                            $conf_status.'*+*+*'.
					                            $conf_category.'*+*+*'.
					                            $conf_area.'*+*+*'.
					                            str_replace("-","","$me_companyID").'">
				                            	<i class="ri-building-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';


	                            }else{

	                            	// <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                        //     <a href="#" class="d-block text-body p-1 px-2" 
				                    //         id="edit*+*+*'.
				                    //         $EmpID.'*+*+*'.
				                    //         ucwords($fullname).'*+*+*'.
				                    //         $conf_status.'*+*+*'.
				                    //         $conf_category.'*+*+*'.
				                    //         $conf_area.'*+*+*'.
				                    //         str_replace("-","","$me_companyID").'">
			                        //     	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                        //     </a>
			                        // </div>

	                            	echo '
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Company">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="company*+*+*'.
					                            $EmpID.'*+*+*'.
					                            ucwords($fullname).'*+*+*'.
					                            $conf_status.'*+*+*'.
					                            $conf_category.'*+*+*'.
					                            $conf_area.'*+*+*'.
					                            str_replace("-","","$me_companyID").'">
				                            	<i class="ri-building-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

	                            }

	                        echo'
	                        </div>
	                    </li>
					';
				}

			}else{

				echo '
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchEmployee.' in the List.</p>
	                                </div>
	                            </div>
					        </div>
					    </div>
	                </li>

				';

			}

		echo '
        		</ul>
        	</div>
        ';

	}

	if($master_key === 'profile_auth'){

		$profile_key 			= $_POST['profile_key'];
		$profile_id 			= $_POST['profile_id'];
		$_SESSION['profile_id'] = $profile_id;
		echo $_SESSION['profile_id'];

	}

	if($master_key === 'showlistofconfiguration'){

		$auth_key 	= $_POST['auth_key'];
		$auth_id 	= $_POST['auth_id'];

		$q_configuration = "SELECT * FROM configuration WHERE conf_hrisid='$auth_id'";
		$r_configuration = mysqli_query($conhris,$q_configuration) or die(mysql_error());
		$d_configuration 	= mysqli_num_rows($r_configuration);
		if($d_configuration > 0 ){
			while($d_configuration = mysqli_fetch_assoc($r_configuration)) {

				$conf_status 	= $d_configuration['conf_status'];
				$conf_category 	= $d_configuration['conf_category'];
				$conf_area 		= $d_configuration['conf_area'];

				echo $conf_category.'*+*+*'.
					 $conf_status.'*+*+*'.
					 $conf_area;
        	}
		}

	}

	if($master_key === 'idConfirmationEvent'){

		$conf_hrisid 	= $_POST['conf_hrisid'];
		$conf_status 	= $_POST['conf_status'];
		$conf_category 	= $_POST['conf_category'];
		$conf_area 		= $_POST['conf_area'];
		$conf_serial 	= 'con'.substr(uniqid(), 5, 8);

		$q_rcount 	= "SELECT COUNT(*) FROM configuration WHERE conf_hrisid='$conf_hrisid'"; 
		$r_rcount 	= mysqli_query($conhris,$q_rcount) or die(mysql_error());
		$d_rcount 	= mysqli_fetch_row($r_rcount);

		if($d_rcount[0] == 0){

			$q_configuration 	= "INSERT INTO configuration VALUES(null,'$conf_serial','$conf_hrisid',
								'$conf_status','$conf_category','$conf_area','$mu_createdAt','$hris_EmpID')";
			$r_configuration 	= mysqli_query($conhris,$q_configuration) or die(mysql_error());
			echo 'Successfully Transmitted!';

		}else{
			$q_configuration 	= "UPDATE configuration SET conf_status='$conf_status', 
								conf_category='$conf_category', conf_area='$conf_area' 
								WHERE conf_hrisid='$conf_hrisid'";
			$r_configuration 	= mysqli_query($conhris,$q_configuration) or die(mysql_error());
			echo 'Successfully Updated!';
		}
		

		

	}

	if($master_key === 'listofCompany'){

		$conreq_EmpID 		= $_POST['auth_id'];
		$q_configuration 	= "SELECT * FROM configuration_request as cr, company as c WHERE 
							cr.conreq_compID=c.comp_id and cr.conreq_EmpID='$conreq_EmpID'";
		$r_configuration 	= mysqli_query($conhris,$q_configuration) or die(mysql_error());
		$d_configuration 	= mysqli_num_rows($r_configuration);
		if($d_configuration > 0 ){
			while($d_configuration = mysqli_fetch_assoc($r_configuration)) {

				$comp_name 	= ucwords($d_configuration['comp_name']);
				$id 		= $d_configuration['conreq_id'];

				echo '

					<li class="list-group-item border-top border-dashed">
                        <div class="d-flex align-middle">
                        	<button class="btn btn-sm btn-success" id="remove*+*+*'.$id.'*+*+*'.$comp_name.'">
	                    		 '.$comp_name.' 
	                    		 <i class="ri-delete-bin-line align-bottom me-0 text-danger"></i>
	                    	</button>
                        </div>
                    </li>

				';
        	}
		}

	}

	if($master_key === 'idConfigurationRequestSubmit'){

		$conf_hrisid 	= $_POST['conf_hrisid'];
		$comp_id 		= $_POST['comp_id'];

		$q_rcount 	= "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$conf_hrisid' 
					and conreq_compID='$comp_id'"; 
		$r_rcount 	= mysqli_query($conhris,$q_rcount) or die(mysql_error());
		$d_rcount 	= mysqli_fetch_row($r_rcount);
		if($d_rcount[0] == 0){

			$q_crequest = "INSERT INTO configuration_request VALUES(null,'$conf_hrisid',
						'$comp_id','$mu_createdBy','$mu_createdAt')";
			$r_crequest = mysqli_query($conhris,$q_crequest) or die(mysql_error());
			echo '1';

		}else{

			echo "2";

		}
		

	}

	if($master_key === 'idRemoveConfirmationEvent'){

		$idRemoveConfirmationID 	= $_POST['idRemoveConfirmationID'];
		$q_remove 	= "DELETE FROM configuration_request WHERE conreq_id='$idRemoveConfirmationID'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());

	}


	if($master_key === 'idResetPasswordButton'){

		$mu_emp_id 		= $_POST['idResetPasswordID'];
		$mu_username 	= $_POST['idResetUsername'];
		$mu_recovery 	= substr(uniqid(), 5, 8);
		$mu_password 	= hash('sha512', $mu_recovery);
		$mu_serial 		= 'aut'.substr(uniqid(), 5, 8);

		$q_rcount 	= "SELECT COUNT(*) FROM masterfile_user WHERE mu_emp_id='$mu_emp_id'"; 
		$r_rcount 	= mysqli_query($conmasterfile,$q_rcount) or die(mysql_error());
		$d_rcount 	= mysqli_fetch_row($r_rcount);

		if($d_rcount[0] == 0){

			$q_configuration 	= "INSERT INTO masterfile_user VALUES(null,'$mu_serial','$mu_emp_id',
								'$mu_username','$mu_password','$mu_recovery','4','active','$mu_createdAt',
								'$mu_createdBy')";
			$r_configuration 	= mysqli_query($conmasterfile,$q_configuration) or die(mysql_error());
			echo 'Successfully Transmitted & Reset!';

		}else{

			$q_masterfileUser 	= "UPDATE masterfile_user SET mu_password='$mu_password', mu_recovery='$mu_recovery', 
								mu_createdAt='$mu_createdAt', mu_createdBy='$mu_createdBy' WHERE mu_emp_id='$mu_emp_id'";
			$r_masterfileUser 	= mysqli_query($conmasterfile,$q_masterfileUser) or die(mysql_error());
			echo 'Successfully Reset!';

		}
		

	}


	include("conn_close.php");
	
 ?>