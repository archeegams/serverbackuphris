<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	// $config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mu_createdBy 	= $_SESSION['hris_EmpID'];
	$mu_createdAt 	= date('Y/m/d H:i:s');

	if($master_key === 'searchConfiguration'){

		$idSearchEmployee 	= $_POST['searchKeyword'];

		$q_count = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
		$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
		$d_count = mysqli_fetch_row($r_count);

		if($d_count[0] == 1){

			$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
			$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
			$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
			if($d_selectedbranch > 0 ){
				while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
					$get_branchid = $d_selectedbranch['conreq_compID'];
				}
			}
			$selected_id = $get_branchid;
		}else{
			$get_branchid 	= '';
			$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
			$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
			$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
			if($d_selectedbranch > 0 ){
				while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
					$get_branchid = $get_branchid.', '.$d_selectedbranch['conreq_compID'];
				}
			}
			$get_branch 	= substr($get_branchid, 1);
			$branchid_array = array_map('intval', explode(',', $get_branch));
			$selected_id 	= implode("','", $branchid_array);
		}

		if($configCategory === "superadministrator"){

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
						emps.emps_mesID='1' and me.EmpID<>'702' and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";

		}else{

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_mdepID='7' and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
						emps.emps_mesID='1' and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc";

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

				$q_configuration = "SELECT * FROM masterfile_configuration WHERE mcon_EmpID='$EmpID'";
				$r_configuration = mysqli_query($confinance,$q_configuration) or die(mysql_error());
				$d_configuration 	= mysqli_num_rows($r_configuration);
				if($d_configuration > 0 ){
					while($d_configuration = mysqli_fetch_assoc($r_configuration)) {

						$mcon_status 	= $d_configuration['mcon_status'];
						$mcon_category 	= $d_configuration['mcon_category'];

		        	}
				}else{
					$mcon_status 	= "Unknown";
					$mcon_category 	= "Unknown";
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

                                if($configCategory === "superadministrator"){

                                	if($mes_particular === "Active" || $mes_particular === "Transferred"){

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).', '.ucwords(strtolower($mcon_category)).', '.$mu_recovery.'</div>';

	                                }else{

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).', '.ucwords(strtolower($mcon_category)).', '.$mu_recovery.'</div>';
	                                }

                                }else{

                                	if($mes_particular === "Active" || $mes_particular === "Transferred"){

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).', '.ucwords(strtolower($mcon_category)).'</div>';

	                                }else{

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).', '.ucwords(strtolower($mcon_category)).'</div>';
	                                }
                                }
                                
                            echo '</div>';


                            if($configCategory === "superadministrator"){

                            	echo '

	                        		 <div class="flex-shrink-0 ms-3">
		                                <div class="d-flex align-items-center gap-3">
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Alteration" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="edit*+*+*'.$EmpID.'*+*+*'.
                                                	ucwords($fullname).'*+*+*'.
                                                	$mcon_status.'*+*+*'.
                                                	$mcon_category.'*+*+*'.
                                                	str_replace("-","","$me_companyID").'">
			                                        <i class="ri-pencil-line align-middle text-info"></i>
			                                    </button>
			                                </div>
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Reset Password" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="resetpassword*+*+*'.$EmpID.'*+*+*'.
			                                    	ucwords($fullname).'*+*+*'.
			                                    	$mcon_status.'*+*+*'.
			                                    	$mcon_category.'*+*+*'.
			                                    	str_replace("-","","$me_companyID").'">
			                                        <i class="ri-lock-unlock-line align-middle text-success"></i>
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
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Alteration" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="edit*+*+*'.$EmpID.'*+*+*'.
                                                	ucwords($fullname).'*+*+*'.
                                                	$mcon_status.'*+*+*'.
                                                	$mcon_category.'">
			                                        <i class="ri-pencil-line align-middle text-info"></i>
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

	}

	if($master_key === 'profile_auth'){

		$profile_key 			= $_POST['profile_key'];
		$profile_id 			= $_POST['profile_id'];
		$_SESSION['profile_id'] = $profile_id;
		echo $_SESSION['profile_id'];

	}

	if($master_key === 'idConfigurationList'){

		$auth_key 	= $_POST['auth_key'];
		$auth_id 	= $_POST['auth_id'];

		$q_configuration = "SELECT * FROM masterfile_configuration WHERE mcon_EmpID='$auth_id'";
		$r_configuration = mysqli_query($confinance,$q_configuration) or die(mysql_error());
		$d_configuration 	= mysqli_num_rows($r_configuration);
		if($d_configuration > 0 ){
			while($d_configuration = mysqli_fetch_assoc($r_configuration)) {

				$mcon_status 	= $d_configuration['mcon_status'];
				$mcon_category 	= $d_configuration['mcon_category'];

				echo $mcon_category.'*+*+*'.
					 $mcon_status;
        	}
		}

	}

	if($master_key === 'idConfirmationEvent'){

		$mcon_EmpID 	= $_POST['mcon_EmpID'];
		$mcon_status 	= $_POST['mcon_status'];
		$mcon_category 	= $_POST['mcon_category'];
		$mcon_serial 	= 'mcon'.substr(uniqid(), 5, 8);

		$q_rcount 	= "SELECT COUNT(*) FROM masterfile_configuration WHERE mcon_EmpID='$mcon_EmpID'"; 
		$r_rcount 	= mysqli_query($confinance,$q_rcount) or die(mysql_error());
		$d_rcount 	= mysqli_fetch_row($r_rcount);

		if($d_rcount[0] == 0){

			$q_configuration 	= "INSERT INTO masterfile_configuration VALUES(null,'$mcon_serial','$mcon_EmpID',
								'$mcon_status','$mcon_category','$hris_EmpID','$mu_createdAt')";
			$r_configuration 	= mysqli_query($confinance,$q_configuration) or die(mysql_error());
			echo 'Successfully Transmitted!';

		}else{
			$q_configuration 	= "UPDATE masterfile_configuration SET mcon_status='$mcon_status', 
								mcon_category='$mcon_category' WHERE mcon_EmpID='$mcon_EmpID'";
			$r_configuration 	= mysqli_query($confinance,$q_configuration) or die(mysql_error());
			echo 'Successfully Updated!';
		}
		

		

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

	// if($master_key === 'listofCompany'){

	// 	$conreq_EmpID 		= $_POST['auth_id'];
	// 	$q_configuration 	= "SELECT * FROM masterfile_configuration_request as cr, company as c WHERE 
	// 						cr.conreq_compID=c.comp_id and cr.conreq_EmpID='$conreq_EmpID'";
	// 	$r_configuration 	= mysqli_query($conhris,$q_configuration) or die(mysql_error());
	// 	$d_configuration 	= mysqli_num_rows($r_configuration);
	// 	if($d_configuration > 0 ){
	// 		while($d_configuration = mysqli_fetch_assoc($r_configuration)) {

	// 			$comp_name 	= ucwords($d_configuration['comp_name']);
	// 			$id 		= $d_configuration['id'];

	// 			echo '

	// 				<li class="list-group-item border-bottom border-top border-dashed">
    //                     <div class="d-flex align-middle">
    //                     	<button class="btn btn-sm btn-success" id="remove*+*+*'.$id.'*+*+*'.$comp_name.'">
	//                     		 '.$comp_name.' 
	//                     		 <i class="ri-delete-bin-line align-bottom me-0 text-danger"></i>
	//                     	</button>
    //                     </div>
    //                 </li>

	// 			';
    //     	}
	// 	}

	// }



	// if($master_key === 'idConfigurationRequestSubmit'){

	// 	$mcon_EmpID 	= $_POST['mcon_EmpID'];
	// 	$comp_id 		= $_POST['comp_id'];

	// 	$q_rcount 	= "SELECT COUNT(*) FROM masterfile_configuration_request WHERE conreq_EmpID='$mcon_EmpID' 
	// 				and conreq_compID='$comp_id'"; 
	// 	$r_rcount 	= mysqli_query($conhris,$q_rcount) or die(mysql_error());
	// 	$d_rcount 	= mysqli_fetch_row($r_rcount);
	// 	if($d_rcount[0] == 0){

	// 		$q_crequest = "INSERT INTO configuration_request VALUES(null,'$mcon_EmpID',
	// 					'$comp_id','$mu_createdAt','$mu_createdBy')";
	// 		$r_crequest = mysqli_query($conhris,$q_crequest) or die(mysql_error());
	// 		echo '1';

	// 	}else{

	// 		echo "2";

	// 	}
		

	// }

	// if($master_key === 'idRemoveConfirmationEvent'){

	// 	$idRemoveConfirmationID 	= $_POST['idRemoveConfirmationID'];
	// 	$q_remove 	= "DELETE FROM masterfile_configuration_request WHERE id='$idRemoveConfirmationID'";
	// 	$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());

	// }

	// if($master_key === 'idConfigurationRequest'){

	// 	echo '<option id="0">Select Your Company</option>';

	// 	if($config_area === "mgc"){

	// 		$q_company = "SELECT * FROM company WHERE comp_status='active'";
			
	// 	}else if($config_area === "affiliates"){

	// 		$q_rcount = "SELECT COUNT(*) FROM masterfile_configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
	// 		$r_rcount = mysqli_query($confinance,$q_rcount) or die(mysql_error());
	// 		$d_rcount = mysqli_fetch_row($r_rcount);

	// 		if($d_rcount[0] == 1){

	// 			$q_sbranch = "SELECT * FROM masterfile_configuration_request WHERE conreq_EmpID='$hris_EmpID'";
	// 			$r_sbranch = mysqli_query($confinance,$q_sbranch) or die(mysql_error());
	// 			$d_sbranch = mysqli_num_rows($r_sbranch);
	// 			if($d_sbranch > 0 ){
	// 				while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
	// 					$get_branchid = $d_sbranch['conreq_compID'];
	// 				}
	// 			}
	// 			$selected_id = $get_branchid;

	// 		}else{

	// 			$get_branchid = '';
	// 			$q_sbranch = "SELECT * FROM masterfile_configuration_request WHERE conreq_EmpID='$hris_EmpID'";
	// 			$r_sbranch = mysqli_query($confinance,$q_sbranch) or die(mysql_error());
	// 			$d_sbranch = mysqli_num_rows($r_sbranch);
	// 			if($d_sbranch > 0 ){
	// 				while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
	// 					$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
	// 				}
	// 			}
	// 			$get_branch 	= substr($get_branchid, 1);
	// 			$branchid_array = array_map('intval', explode(',', $get_branch));
	// 			$selected_id 	= implode("','", $branchid_array);

	// 		}

	// 		$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
	// 					comp_status='active'";

	// 	}

	// 	$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
	// 	$d_company = mysqli_num_rows($r_company);
	// 	if($d_company > 0 ){
	// 		while($d_company = mysqli_fetch_assoc($r_company)) {
	// 			echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
	// 		}
	// 	}

	// }


	include("conn_close.php");
	
 ?>