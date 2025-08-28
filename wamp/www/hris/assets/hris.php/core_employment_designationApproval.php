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
	$epos_createdBy = $_SESSION['hris_EmpID'];
	$epos_createdAt	= date('Y/m/d H:i:s');
	$epos_modifiedBy = $_SESSION['hris_EmpID'];
	$epos_modifiedAt = date('Y/m/d H:i:s');

	if($master_key === 'getDesignationPosition'){

		$positionCount 		= 0;
		$idSearchPosition 	= $_POST["idSearchPosition"];

		$q_position = "SELECT * FROM masterfile_position WHERE mpos_status='active' and mpos_particular LIKE 
					'%".$idSearchPosition."%' order by mpos_modifiedAt desc limit 0,20";
		$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
		$d_position = mysqli_num_rows($r_position);
		if($d_position > 0 ){
			while($d_position = mysqli_fetch_assoc($r_position)) {

				$positionCount 	= $positionCount + 1;
				$mpos_id 		= $d_position['mpos_id'];
				$mpos_serial 	= $d_position['mpos_serial'];
				$mpos_status 	= $d_position['mpos_status'];
				$mpos_particular = $d_position['mpos_particular'];

				$q_empDesignation = "SELECT count(*) FROM employmentdesignation WHERE empd_mposID='$mpos_id'";
				$r_empDesignation = mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
				$d_empDesignation = mysqli_fetch_row($r_empDesignation);

				if($mpos_status === "active"){
					$badge = "success";
				}else{
					$badge = "danger";
				}

				echo '

					<li class="list-group-item list-group-item-'.$badge.'">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="../assets/images/hris.icon/hris.company.png" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mpos_id.'" 
                                	id="idPositionName*+*+*'.
                                	$mpos_id.'*+*+*'.
                                	$mpos_particular.'*+*+*'.
                                	strtoupper($mpos_serial).'*+*+*'.
                                	$mpos_status.'"
                                	class="p-0">
                                	<p class="fw-medium text-truncate mb-0">'.$mpos_particular.'</p>
                                </a>
                                <div class="text-muted fs-xs text-truncate"><i class="ri-qr-scan-2-line text-'.$badge.' align-middle"></i> '.strtoupper($mpos_serial).'
                                </div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}

		if($positionCount == 0){

			echo '

		        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                        <div>
                            <div class="card rounded-0 border-bottom border-top border-dashed">
                                <div class="card rounded-0 border-0 shadow-none mb-0">
                                    <div class="card-body">
                                        <div class="text-center py-5">
                                            <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                            <h5 class="mt-2">" Uh oh, No Position Found "</h5>
                                            <p class="text-muted mb-0">We did not find any '.$idSearchPosition.'.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

			';

		}

	}


	if($master_key === 'idEmploymentDesignation'){

		$employeePosCount 	= 0;
		$idPosID 			= $_POST["idPosID"];

		$q_epcount 	= "SELECT count(*) FROM employmentposition WHERE epos_mposID='$idPosID'";
		$r_epcount 	= mysqli_query($conhris,$q_epcount) or die(mysql_error());
		$d_epcount 	= mysqli_fetch_row($r_epcount);

		$q_empDesignation 	= "SELECT * FROM employmentposition WHERE epos_mposID='$idPosID'";
		$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
		$d_empDesignation 	= mysqli_num_rows($r_empDesignation);
		if($d_empDesignation > 0 ){
			while($d_empDesignation = mysqli_fetch_assoc($r_empDesignation)) {

				$employeePosCount 	= $employeePosCount + 1;
				$epos_id 			= $d_empDesignation['epos_id'];
				$epos_serial 		= $d_empDesignation['epos_serial'];
				$epos_compID 		= $d_empDesignation['epos_compID'];
				$epos_headmposID 	= $d_empDesignation['epos_headmposID'];
				$epos_deputymposID 	= $d_empDesignation['epos_deputymposID'];
				$epos_createdBy 	= $d_empDesignation['epos_createdBy'];


				$q_company 	= "SELECT * FROM company WHERE comp_id='$epos_compID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$companyName 	= $d_company['comp_name'];
					}
				}else{
					$companyName 	= "{err}";
				}

				if($epos_headmposID == 0){
					$headPosition 	= "none";
				}else{
					$q_position = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_headmposID'";
					$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
					$d_position = mysqli_num_rows($r_position);
					if($d_position > 0 ){
						while($d_position = mysqli_fetch_assoc($r_position)) {

							$headPosition 	= $d_position['mpos_particular'];
						}
					}else{
						$headPosition 	= "{err}";
					}
				}

				if($epos_deputymposID == 0){

					$DeputyPosition 	= "none";

				}else{

					$q_position = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_deputymposID'";
					$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
					$d_position = mysqli_num_rows($r_position);
					if($d_position > 0 ){
						while($d_position = mysqli_fetch_assoc($r_position)) {

							$DeputyPosition 	= $d_position['mpos_particular'];
						}
					}else{
						$DeputyPosition 	= "{err}";
					}

				}

				if($d_epcount[0] == 1){
					$divsize = "12";
				}else{
					$divsize = "6";
				}
				echo '

					<div class="col-lg-'.$divsize.'">
                        <div class="card border border-dashed">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="flex-grow-1 me-3">
                                        <div class="badge bg-success-subtle text-secondary">'.
                                        strtoupper($epos_serial).'</div>
                                    </div>
                                </div>
                                <h6 class="fs-md text-truncate"><a href="#" class="text-reset">'.
                                	strtoupper($companyName).'</a></h6>
                                <p class="text-muted fs-sm text-truncate">
                                	Approval : <span class="fw-semibold text-reset">
                                	'.$headPosition.'</span><br/>
                                	Deputy : <span class="fw-semibold text-reset">
                                	'.$DeputyPosition.'</span>
                                </p>
                                <div class="progress progress-sm">
                                    <div class="progress-bar-striped progress-bar-animated bg-success" role="progressbar" aria-valuenow="23" aria-valuemin="0" aria-valuemax="100" style="width: 23%; visibility: visible; animation-name: animationProgress;">
                                    </div>
                                </div>
                                <div class="d-flex mt-3 align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-group">';

	                                            $q_employee = "SELECT * FROM masterfile_employee 
															WHERE EmpID='$epos_createdBy'";
												$r_employee = mysqli_query($conhris,$q_employee) or 
															die(mysql_error());
												$d_employee	= mysqli_num_rows($r_employee);
												if($d_employee > 0 ){
													while($d_employee = mysqli_fetch_assoc($r_employee)) {

														$EmpName 	= $d_employee['FName'].' '.
																	$d_employee['LName'];
														$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
														if (@getimagesize($src)) {
															$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
														}else{
															$imagesource = "../../motormate_hrms/dist/img/temp.png";
														}

														echo '

														<a href="#!" class="avatar-group-item">
		                                                    <div class="avatar-xxs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
		                                                        <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
		                                                    </div>
		                                                </a>

														';

													}

												}
                                                
                                            echo '</div>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 hstack">
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="edit*+*+*'.$epos_id.'" data-bs-toggle="offcanvas" 
		                                		data-bs-target="#idNewDesignation" 
		                                		aria-controls="idNewDesignation">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="remove*+*+*'.$epos_id.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

				';
					

				


				// $q_empDesignation 	= "SELECT count(*) FROM employmentdesignation WHERE 
				// 					empd_mposID='$idPosID'";
				// $r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
				// $d_empDesignation 	= mysqli_fetch_row($r_empDesignation);

				// $q_epcount 	= "SELECT count(*) FROM employmentposition WHERE 
				// 					epos_mposID='$idPosID'";
				// $r_epcount 	= mysqli_query($conhris,$q_epcount) or die(mysql_error());
				// $d_epcount 	= mysqli_fetch_row($r_epcount);

				
				

				
				

			}
			

		}

		if($employeePosCount == 0){

			echo '

			        

			';

			echo '
				<div class="col-lg-12">
			        <div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                        <div>
                            <div class="card rounded-0 border-bottom border-top border-dashed">
                                <div class="card rounded-0 border-0 shadow-none mb-0">
                                    <div class="card-body">
                                        <div class="text-center py-5">
                                            <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                            <h5 class="mt-2">" Uh oh, No Designation Found "</h5>
                                            <p class="text-muted mb-0">We did not find any Designation for you.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
			    </div>

			';

		}

	}



	if($master_key === 'epos_compID'){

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

	if($master_key === 'epos_profID'){

		// echo '<option id="0">Select Your Profiling</option>';
		$q_profiling = "SELECT * FROM masterfile_profiling WHERE prof_status='active' 
						order by prof_id desc";
		$r_profiling = mysqli_query($conhris,$q_profiling) or die(mysql_error());
		$d_profiling = mysqli_num_rows($r_profiling);
		if($d_profiling > 0 ){
			while($d_profiling = mysqli_fetch_assoc($r_profiling)) {
				echo '<option id="'.$d_profiling['prof_id'].'">'.strtoupper($d_profiling['prof_particular']).'</option>';
			}
		}

	}

	if($master_key === 'getApprovalPosition'){

		$appApprovalPos 			= 0;
		$idSearchApprovalPosition 	= $_POST["idSearchApprovalPosition"];

		$q_mPosition 	= "SELECT * FROM masterfile_position WHERE 
						mpos_particular LIKE '%".$idSearchApprovalPosition."%' 
						order by mpos_particular desc limit 0,15";
		$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
		$d_mPosition	= mysqli_num_rows($r_mPosition);
		if($d_mPosition > 0 ){
			while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

				$mpos_id 			= $d_mPosition['mpos_id'];
				$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
				$appApprovalPos 	= $appApprovalPos + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mpos_id.'" 
                                	id="idPosition*+*+*'.$mpos_id.'*+*+*'.strtoupper($mpos_particular).'" 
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


	if($master_key === 'getDeputyPosition'){

		$appApprovalPos 			= 0;
		$idSearchDeputyPosition 	= $_POST["idSearchDeputyPosition"];

		$q_mPosition 	= "SELECT * FROM masterfile_position WHERE 
						mpos_particular LIKE '%".$idSearchDeputyPosition."%' 
						order by mpos_particular desc limit 0,15";
		$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
		$d_mPosition	= mysqli_num_rows($r_mPosition);
		if($d_mPosition > 0 ){
			while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

				$mpos_id 			= $d_mPosition['mpos_id'];
				$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
				$appApprovalPos 	= $appApprovalPos + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mpos_id.'" 
                                	id="idPosition*+*+*'.$mpos_id.'*+*+*'.strtoupper($mpos_particular).'" 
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


	if($master_key === 'idNewDesignationSaveConfirmationEvent'){

		$epos_id 			= $_POST['epos_id'];
		$epos_mposID 		= $_POST['epos_mposID'];
		$epos_headmposID 	= $_POST['epos_headmposID'];
		$epos_deputymposID 	= $_POST['epos_deputymposID'];
		$epos_compID 		= $_POST['epos_compID'];
		$epos_profID 		= $_POST['epos_profID'];
		$epos_status 		= $_POST['epos_status'];
		$epos_serial 		= 'ep'.substr(uniqid(), 5, 8);

		if($epos_id == 0){

			$q_posCount = "SELECT count(*) FROM employmentposition WHERE epos_compID='$epos_compID' 
						and epos_mposID='$epos_mposID'";
			$r_posCount = mysqli_query($conhris,$q_posCount) or die(mysql_error());
			$d_posCount = mysqli_fetch_row($r_posCount);

			if($d_posCount[0] == 0){

				$q_empPosition 	= "INSERT INTO employmentposition VALUES(null,'$epos_serial',
								'$epos_compID','$epos_mposID','$epos_profID','$epos_headmposID',
								'$epos_deputymposID','$epos_status','$epos_createdBy',
								'$epos_createdAt','$epos_modifiedBy','$epos_modifiedAt')";
				$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";
				
			}

		}else{

			$q_empPosition  = "UPDATE employmentposition SET epos_profID='$epos_profID', 
							epos_headmposID='$epos_headmposID', epos_deputymposID='$epos_deputymposID', 
							epos_status='$epos_status', epos_modifiedBy='$epos_modifiedBy', 
							epos_modifiedAt='$epos_modifiedAt' WHERE epos_id='$epos_id'";
			$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
			echo "altered";

		}

		
	}

	if($master_key === 'idEmploymentDesignationEdit'){

		$epos_id 		= $_POST['idPosID'];
		$q_empPosition 	= "SELECT * FROM employmentposition WHERE epos_id='$epos_id'";
		$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
		$d_empPosition	= mysqli_num_rows($r_empPosition);
		if($d_empPosition > 0 ){
			while($d_empPosition = mysqli_fetch_assoc($r_empPosition)) {

				$epos_id 			= $d_empPosition['epos_id'];
				$epos_compID 		= $d_empPosition['epos_compID'];
				$epos_mposID 		= $d_empPosition['epos_mposID'];
				$epos_profID 		= $d_empPosition['epos_profID'];
				$epos_headmposID 	= $d_empPosition['epos_headmposID'];
				$epos_deputymposID 	= $d_empPosition['epos_deputymposID'];
				$epos_status 		= $d_empPosition['epos_status'];

				$q_profiling = "SELECT * FROM masterfile_profiling WHERE prof_id='$epos_profID'";
				$r_profiling = mysqli_query($conhris,$q_profiling) or die(mysql_error());
				$d_profiling = mysqli_num_rows($r_profiling);
				if($d_profiling > 0 ){
					while($d_profiling = mysqli_fetch_assoc($r_profiling)) {
						$epos_profName = strtoupper($d_profiling['prof_particular']);
					}
				}

				$q_company 	= "SELECT * from company WHERE comp_id='$epos_compID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$comp_name = strtoupper($d_company['comp_name']);
					}
				}else{
					$comp_name = "Select Your Company";
				}

				$q_mPosition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$epos_mposID'";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				$d_mPosition	= mysqli_num_rows($r_mPosition);
				if($d_mPosition > 0 ){
					while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {
						$epos_mposName = $d_mPosition['mpos_particular'];
					}
				}else{
					$epos_mposName = "";
				}

				$q_mPosition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$epos_headmposID'";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				$d_mPosition	= mysqli_num_rows($r_mPosition);
				if($d_mPosition > 0 ){
					while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {
						$epos_headmposName = $d_mPosition['mpos_particular'];
					}
				}else{
					$epos_headmposName = "";
				}

				$q_mPosition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$epos_deputymposID'";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				$d_mPosition	= mysqli_num_rows($r_mPosition);
				if($d_mPosition > 0 ){
					while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {
						$epos_deputymposName = $d_mPosition['mpos_particular'];
					}
				}else{
					$epos_deputymposName = "";
				}

				echo $epos_id.'*+*+*'.
					$epos_mposID.'*+*+*'.
					$epos_mposName.'*+*+*'.
					$comp_name.'*+*+*'.
					$epos_profName.'*+*+*'.
					$epos_status.'*+*+*'.
					$epos_headmposID.'*+*+*'.
					$epos_headmposName.'*+*+*'.
					$epos_deputymposID.'*+*+*'.
					$epos_deputymposName;
			}
		}

	}


	if($master_key === 'getDesignationPositionEdit'){

		$mpos_id 		= $_POST['idPosID'];
		$q_mposition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$mpos_id'";
		$r_mposition 	= mysqli_query($conhris,$q_mposition) or die(mysql_error());
		$d_mposition	= mysqli_num_rows($r_mposition);
		if($d_mposition > 0 ){
			while($d_mposition = mysqli_fetch_assoc($r_mposition)) {

				$mpos_id 			= $d_mposition['mpos_id'];
				$mpos_particular 	= $d_mposition['mpos_particular'];
				$mpos_profID 		= $d_mposition['mpos_profID'];
				$mpos_type 			= $d_mposition['mpos_type'];
				$mpos_status 		= $d_mposition['mpos_status'];

				$q_profiling = "SELECT * FROM masterfile_profiling WHERE prof_id='$mpos_profID'";
				$r_profiling = mysqli_query($conhris,$q_profiling) or die(mysql_error());
				$d_profiling = mysqli_num_rows($r_profiling);
				if($d_profiling > 0 ){
					while($d_profiling = mysqli_fetch_assoc($r_profiling)) {
						$mpos_profName = strtoupper($d_profiling['prof_particular']);
					}
				}

				echo $mpos_id.'*+*+*'.
					$mpos_particular.'*+*+*'.
					$mpos_profName.'*+*+*'.
					$mpos_type.'*+*+*'.
					$mpos_status;
			}
		}

	}

	if($master_key === 'getDesignationPositionRemove'){

		$mpos_id 	= $_POST['mpos_id'];
		$q_remove 	= "DELETE FROM masterfile_position WHERE mpos_id='$mpos_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'idNewMasterfilePositionModalSaveModalEvent'){

		$mpos_id 			= $_POST["mpos_id"];
		$mpos_particular 	= $_POST["mpos_particular"];
		$mpos_profID 		= $_POST["mpos_profID"];
		$mpos_type 			= $_POST["mpos_type"];
		$mpos_status 		= $_POST["mpos_status"];
		$mpos_particularT 	= strtoupper($_POST["mpos_particular"]);
		$mpos_serial 		= 'mp'.substr(uniqid(), 5, 8);

		$q_mpcount 	= "SELECT COUNT(*) FROM masterfile_position WHERE 
					Ucase(mpos_particular)='$mpos_particularT'";
		$r_mpcount 	= mysqli_query($conhris,$q_mpcount) or die(mysql_error());
		$d_mpcount 	= mysqli_fetch_row($r_mpcount);

		if($mpos_id == 0){
			if($d_mpcount[0] == 0){

				$q_mPosition 	= "INSERT INTO masterfile_position VALUES(null,'$mpos_serial',
								'$mpos_particular','$mpos_profID','$mpos_type','$mpos_status',
								'$epos_createdBy','$epos_createdAt','$epos_modifiedBy','$epos_modifiedAt')";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}
		}else{

			$q_mPosition  	= "UPDATE masterfile_position SET mpos_particular='$mpos_particular', 
							mpos_profID='$mpos_profID', mpos_type='$mpos_type', 
							mpos_status='$mpos_status', mpos_modifiedBy='$epos_modifiedBy', 
							mpos_modifiedAt='$epos_modifiedAt' WHERE mpos_id='$mpos_id'";
			$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
			echo "altered";

		}
			
		
	}














































































































	if($master_key === 'getPositionInfo'){

		$idAppID 		= $_POST["idAppID"];
		$q_positionInfo = "SELECT * from position WHERE mpos_id='$idAppID'";
		$r_positionInfo = mysqli_query($conhris,$q_positionInfo) or die(mysql_error());
		$d_positionInfo = mysqli_num_rows($r_positionInfo);
		if($d_positionInfo > 0 ){
			while($d_positionInfo = mysqli_fetch_assoc($r_positionInfo)){

				$app_schlID 		= $d_positionInfo['app_schlID'];
				$app_schdID 		= $d_positionInfo['app_schdID'];
				$app_schYear 		= $d_positionInfo['app_schYear'];
				$app_schName 		= htmlspecialchars_decode($d_positionInfo['app_schName'], ENT_QUOTES);
				$app_mobile 		= $d_positionInfo['app_mobile'];
				$app_about 			= htmlspecialchars_decode($d_positionInfo['app_about'], ENT_QUOTES);

				$app_appliedCompID 	= $d_positionInfo['app_appliedCompID'];
				$app_gender 		= $d_positionInfo['app_gender'];
				$app_atypeID 		= $d_positionInfo['app_atypeID'];

				$q_schLevel = "SELECT * from schoollevel WHERE schl_id='$app_schlID'";
				$r_schLevel = mysqli_query($conhris,$q_schLevel) or die(mysql_error());
				$d_schLevel = mysqli_num_rows($r_schLevel);
				if($d_schLevel > 0 ){
					while($d_schLevel = mysqli_fetch_assoc($r_schLevel)){
						$schl_particular = $d_schLevel['schl_particular'];
					}
				}else{
					$schl_particular = "Unknown";
				}

				$q_schDetails 	= "SELECT * from schooldetails WHERE schd_id='$app_schdID'";
				$r_schDetails 	= mysqli_query($conhris,$q_schDetails) or die(mysql_error());
				$d_schDetails 	= mysqli_num_rows($r_schDetails);
				if($d_schDetails > 0 ){
					while($d_schDetails = mysqli_fetch_assoc($r_schDetails)){
						$schd_particular = htmlspecialchars_decode($d_schDetails['schd_particular'], 
										ENT_QUOTES);

					}
				}else{
					$schd_particular = "Unknown";
				}

				$q_appType 	= "SELECT * from positiontype WHERE atype_id='$app_atypeID'";
				$r_appType 	= mysqli_query($conhris,$q_appType) or die(mysql_error());
				$d_appType 	= mysqli_num_rows($r_appType);
				if($d_appType > 0 ){
					while($d_appType = mysqli_fetch_assoc($r_appType)){
						$atype_particular = $d_appType['atype_particular'];
					}
				}else{
					$atype_particular = "Unknown";
				}

				$q_company 	= "SELECT * from company WHERE comp_id='$app_appliedCompID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$comp_name = $d_company['comp_name'];
					}
				}else{
					$comp_name = "Unknown";
				}

				echo ucwords($schl_particular).'*+*+*'.
					ucwords($schd_particular).'*+*+*'.
					$app_schYear.'*+*+*'.
					ucwords($app_schName).'*+*+*+63 '.
					$app_mobile.'*+*+*'.
					$app_about.'*+*+*'.
					$app_gender.'*+*+*'.
					$atype_particular.'*+*+*'.
					$comp_name;
			}
		}


	}


	if($master_key === 'getTimeline'){

		$idAppID 		= $_POST["idAppID"];
		$counter 		= 0;
		$me_apptlID 	= 0;
		$q_aemployee = "SELECT * FROM masterfile_employee WHERE me_appID='$idAppID'";
		$r_aemployee = mysqli_query($conhris,$q_aemployee) or die(mysql_error());
		$d_aemployee = mysqli_num_rows($r_aemployee);
		if($d_aemployee > 0 ){
			while($d_aemployee = mysqli_fetch_assoc($r_aemployee)) {

				$me_apptlID = $d_aemployee['me_apptlID'];
				$me_empdID 	= $d_aemployee['me_empdID'];

			}
		}else{

			$me_apptlID = 0;
			$me_empdID 	= 0;

		}

		$q_appTimeline 	= "SELECT * from positiontimeline WHERE apptl_appID='$idAppID' 
						order by apptl_createdAt desc";
		$r_appTimeline 	= mysqli_query($conhris,$q_appTimeline) or die(mysql_error());
		$d_appTimeline 	= mysqli_num_rows($r_appTimeline);
		if($d_appTimeline > 0 ){
			while($d_appTimeline = mysqli_fetch_assoc($r_appTimeline)){

				$apptl_id 			= $d_appTimeline['apptl_id'];
				$apptl_recommendBy 	= $d_appTimeline['apptl_recommendBy'];
				$apptl_status 		= $d_appTimeline['apptl_status'];
				$apptl_createdAt 	= date('Y-M-d h:i A', strtotime($d_appTimeline['apptl_createdAt']));
				$apptl_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_appTimeline['apptl_modifiedAt']));
				$apptl_interviewAt 	= date('Y-M-d', strtotime($d_appTimeline['apptl_interviewAt']));
				$apptl_particular 	= $d_appTimeline['apptl_particular'];
				$apptl_aremarkID 	= $d_appTimeline['apptl_aremarkID'];

				$q_appRemark = "SELECT * from positionremark WHERE aremark_id='$apptl_aremarkID'";
				$r_appRemark = mysqli_query($conhris,$q_appRemark) or die(mysql_error());
				$d_appRemark = mysqli_num_rows($r_appRemark);
				if($d_appRemark > 0 ){
					while($d_appRemark = mysqli_fetch_assoc($r_appRemark)){
						$aremark_remark 	= $d_appRemark['aremark_remark'];
						$aremark_icon 		= $d_appRemark['aremark_icon'];
						$aremark_particular = $d_appRemark['aremark_particular'];
					}
				}else{

					$aremark_remark 	= "danger";
					$aremark_icon 		= "bx bx-pin";
					$aremark_particular = "Unknown";

				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$apptl_recommendBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$postedName = $d_employee['LName'].', '.$d_employee['FName'];

						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{

					$postedName 	= "Unknown";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

				}

				$counter = $counter + 1;
				// if($apptl_id === $me_apptlID){
				// 	$me_apptlID = $apptl_id;
				// }else{
				// 	$me_apptlID = 0;
				// }

				$q_empDesignation 	= "SELECT * FROM employmentdesignation WHERE empd_appID='$idAppID' 
									and empd_status='active' order by empd_effectiveDate asc";
				$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
				$d_empDesignation 	= mysqli_num_rows($r_empDesignation);
				if($d_empDesignation > 0 ){
					while($d_empDesignation = mysqli_fetch_assoc($r_empDesignation)) {

						$empd_apptlID 	= $d_empDesignation['empd_apptlID'];
						$empd_remark 	= $d_empDesignation['empd_remark'];
						$empd_Title 	= ucwords(strtolower($d_empDesignation['empd_remark']));

					}
				}else{

					$empd_apptlID 	= 0;
					$empd_Title 	= "Welcome to motormategroup of companies";
					$empd_remark 	= "Welcome to motormategroup of companies";

				}

				$q_empDesignCount 	= "SELECT COUNT(*) FROM employmentdesignation WHERE empd_appID='$idAppID' 
									and empd_remark='$empd_remark' and empd_status='active'";
				$r_empDesignCount 	= mysqli_query($conhris,$q_empDesignCount) or die(mysql_error());
				$d_empDesignCount 	= mysqli_fetch_row($r_empDesignCount);

				$q_appPosition 	= "SELECT * FROM position as app, masterfile_position as mpos 
								WHERE app.mpos_id='$idAppID' and app.app_appliedFor=mpos.mpos_id";
				$r_appPosition 	= mysqli_query($conhris,$q_appPosition) or die(mysql_error());
				$d_appPosition 	= mysqli_num_rows($r_appPosition);
				if($d_appPosition > 0 ){
					while($d_appPosition = mysqli_fetch_assoc($r_appPosition)) {

						$mpos_id 			= $d_appPosition['mpos_id'];
						$mpos_particular 	= ucwords(strtolower($d_appPosition['mpos_particular']));
						$mpos_type 			= $d_appPosition['mpos_type'];

					}
				}else{

					$mpos_id 			= 0;
					$mpos_particular 	= "";
					$mpos_type 			= "";

				}


				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Response from '.$postedName.'</h6>'; 
                        	if($apptl_status === "active"){
	                        	if($aremark_particular === 'Hired' || $aremark_particular === 'Re-Hired'){
	                        		echo '

	                        			<button data-bs-toggle="tooltip" data-bs-placement="top" title="'.$empd_Title.'" class="btn btn-sm btn-success" 
	                        				id="workstatus*+*+*'.
	                        				$idAppID.'*+*+*'.
	                        				$apptl_id.'*+*+*'.
	                        				$empd_apptlID.'*+*+*'.
	                        				$empd_Title.'*+*+*'.
	                        				strtoupper($apptl_interviewAt).'*+*+*'.
	                        				$mpos_id.'*+*+*'.
	                        				$mpos_particular.'*+*+*'.
	                        				$mpos_type.'*+*+*'.
	                        				$aremark_particular.'*+*+*'.
	                        				$me_empdID.'*+*+*'.
	                        				$d_empDesignCount[0].'">
				                    		<i class="ri-user-settings-line align-bottom me-1"></i>Work Status
				                    	</button>
			                            
	                        		';
	                        	}
	                        }

                            echo '<p class="text-muted mb-1">Application Remark: '.$aremark_particular.', 
                            '.strtoupper($apptl_interviewAt).'</p>
                            <p class="text-muted mb-1">Notation : '.$apptl_particular.'</p>
                            <p class="text-muted mb-1">'.strtoupper($apptl_modifiedAt).'</p>
                        </div>';

                        if($apptl_status === "active"){

                        	echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="edit*+*+*'.$apptl_id.'*+*+*'.$me_apptlID.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="remove*+*+*'.$apptl_id.'*+*+*'.$me_apptlID.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';
                        }
	                        
                    echo '</div>
				';

			}
		}

		if($counter == 0){

			echo '<div class="card-body">
                    <div class="text-center py-4">
                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                        <h5 class="mt-2">" Sorry! No TimeLine Activity Found "</h5>
                        <p class="text-muted mb-0">We did not find any Activities.</p>
                    </div>
                </div>';
		}

	}


	if($master_key === 'positiontimelineAlterInformation'){

		$idapptl_id 	= $_POST["idapptl_id"];
		$q_appTimeline 	= "SELECT * from positiontimeline WHERE apptl_id='$idapptl_id'";
		$r_appTimeline 	= mysqli_query($conhris,$q_appTimeline) or die(mysql_error());
		$d_appTimeline 	= mysqli_num_rows($r_appTimeline);
		if($d_appTimeline > 0 ){
			while($d_appTimeline = mysqli_fetch_assoc($r_appTimeline)){

				$apptl_id 			= $d_appTimeline['apptl_id'];
				$apptl_appID 		= $d_appTimeline['apptl_appID'];
				$apptl_aremarkID 	= $d_appTimeline['apptl_aremarkID'];
				$apptl_particular 	= $d_appTimeline['apptl_particular'];
				$apptl_interviewAt 	= date('d M, Y', strtotime($d_appTimeline['apptl_interviewAt']));
				$apptl_recommendBy 	= $d_appTimeline['apptl_recommendBy'];

				$q_appRemark = "SELECT * from positionremark WHERE aremark_id='$apptl_aremarkID'";
				$r_appRemark = mysqli_query($conhris,$q_appRemark) or die(mysql_error());
				$d_appRemark = mysqli_num_rows($r_appRemark);
				if($d_appRemark > 0 ){
					while($d_appRemark = mysqli_fetch_assoc($r_appRemark)){
						$aremark_remark 	= $d_appRemark['aremark_remark'];
						$aremark_icon 		= $d_appRemark['aremark_icon'];
						$aremark_particular = $d_appRemark['aremark_particular'];
					}
				}else{

					$aremark_remark 	= "danger";
					$aremark_icon 		= "bx bx-pin";
					$aremark_particular = "Unknown";

				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$apptl_recommendBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$apptl_recommendBy 		= $d_employee['EmpID'];
						$apptl_recommendName 	= $d_employee['LName'].', '.$d_employee['FName'].' '.
												$d_employee['MName'];

					}
				}else{

					$apptl_recommendBy 		= "0";
					$apptl_recommendName 	= "Unknown";

				}

				echo $apptl_appID.'*+*+*'.
					$apptl_interviewAt.'*+*+*'.
					$aremark_particular.'*+*+*'.
					$apptl_particular.'*+*+*'.
					$apptl_recommendBy.'*+*+*'.
					$apptl_recommendName;

			}
		}

	}


	if($master_key === 'getInterviewer'){

		$empInterviewer 		= 0;
		$idSearchInterviewer 	= $_POST["idSearchInterviewer"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id 
					and emps.emps_mesID='1' and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchInterviewer."%' 
					or me.LName LIKE '%".$idSearchInterviewer."%' or me.CallSign LIKE 
					'%".$idSearchInterviewer."%' or me.MName LIKE '%".$idSearchInterviewer."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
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


				$empInterviewer = $empInterviewer + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords($getName).'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$empInterviewer = 0;
			echo $empInterviewer;
		}

	}


	if($master_key === 'idConfirmationEvent'){

		$apptl_id 			= $_POST['apptl_id'];
		$idAppID 			= $_POST['idAppID'];
		$apptl_interviewAt 	= date('Y-m-d', strtotime($_POST['apptl_interviewAt']));
		$apptl_hiredDate 	= date('ymd', strtotime($_POST['apptl_interviewAt']));
		$apptl_particular 	= htmlspecialchars($_POST["apptl_particular"], ENT_QUOTES);
		$apptl_recommendBy 	= $_POST['apptl_recommendBy'];
		$apptl_aremarkID 	= $_POST['apptl_aremarkID'];
		$apptl_aremarkIDName 	= $_POST['apptl_aremarkIDName'];
		
		// $q_timeLineCount 	= "SELECT COUNT(*) FROM positiontimeline WHERE apptl_appID='$idAppID' 
		// 					and apptl_aremarkID='$apptl_aremarkID' and 
		// 					apptl_recommendBy='$apptl_recommendBy'";
		$q_timeLineCount 	= "SELECT COUNT(*) FROM positiontimeline WHERE apptl_appID='$idAppID' 
							and apptl_aremarkID='$apptl_aremarkID'";
		$r_timeLineCount 	= mysqli_query($conhris,$q_timeLineCount) or die(mysql_error());
		$d_timeLineCount 	= mysqli_fetch_row($r_timeLineCount);

		$q_appHireCount 	= "SELECT COUNT(*) FROM masterfile_employee WHERE me_appID='$idAppID'"; 
		$r_appHireCount 	= mysqli_query($conhris,$q_appHireCount) or die(mysql_error());
		$d_appHireCount 	= mysqli_fetch_row($r_appHireCount);

		
		if($apptl_id == 0){

			if($d_timeLineCount[0] >= 1){

				echo "Data-Relation : Not Allowed Duplicate Entry!";

			}else{

				$q_appRemark 	= "INSERT INTO positiontimeline VALUES(null,'$idAppID',
								'$apptl_aremarkID','$apptl_particular','$apptl_recommendBy',
								'$apptl_interviewAt','active','$hris_EmpID','$datenowtime',
								'$hris_EmpID','$datenowtime')";
				$r_appRemark 	= mysqli_query($conhris,$q_appRemark) or die(mysql_error());
				$app_apptlID 	= mysqli_insert_id($conhris);

				if($apptl_aremarkID == 22){

					if($d_appHireCount[0] == 0){

						$q_position 	= "SELECT * FROM position WHERE mpos_id='$idAppID'";
						$r_position 	= mysqli_query($conhris,$q_position) or die(mysql_error());
						$d_position 	= mysqli_num_rows($r_position);
						if($d_position > 0 ){
							while($d_position = mysqli_fetch_assoc($r_position)) {

								$app_fname 	= $d_position['app_fname'];
								$app_lname 	= $d_position['app_lname'];
								$app_gender = $d_position['app_gender'];
								$app_mobile = $d_position['app_mobile'];

								$q_inemployee 	= "INSERT INTO masterfile_employee VALUES (null,'*','cash',
												'$app_apptlID','$idAppID','$app_lname','$app_fname','','',
												'','*','*','*','*','*','*','*','*','*','*','*',
												'$app_mobile','0000-00-00','*','0','$app_gender',
												'Filipino','0','*','Mr.','0','newEmployee.png','0','0',
												'0','0','1','allowed','$app_createdBy','$app_createdAt',
												'$app_modifiedBy','$app_modifiedAt')";
								$r_inemployee 	= mysqli_query($conhris,$q_inemployee) or die(mysql_error());
								$NewTempEmpID 	= mysqli_insert_id($conhris);
								$EmpID 			= $apptl_hiredDate.'-'.
												str_pad($NewTempEmpID,6,'0',STR_PAD_LEFT);

								$q_upemployee  	= "UPDATE masterfile_employee SET me_companyID='$EmpID' 
												WHERE EmpID='$NewTempEmpID'";
								$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

								$mu_recovery 	= substr(uniqid(), 5, 8);
								$mu_serial 		= 'aut'.substr(uniqid(), 5, 8);
								$mu_password 	= hash('sha512', $mu_recovery);
								$mu_username 	= str_replace("-","",$EmpID);
								$q_masterUser 	= "INSERT INTO masterfile_user VALUES(null,'$mu_serial',
												'$NewTempEmpID','$mu_username','$mu_password','$mu_recovery',
												'4','active','$app_modifiedAt','$app_modifiedBy')";
								$r_masterUser 	= mysqli_query($conmasterfile,$q_masterUser) or 
												die(mysql_error());

								$conf_serial 	= 'con'.substr(uniqid(), 5, 8);
								$q_configure 	= "INSERT INTO configuration VALUES (null,'$conf_serial',
												'$NewTempEmpID','active','employee','affiliates',
												'$app_modifiedAt','$app_modifiedBy')";
								$r_configure 	= mysqli_query($conhris,$q_configure) or die(mysql_error());

							}
						}

						$q_upposition  = "UPDATE position SET app_remark='$apptl_aremarkIDName', 
										app_apptlID='$app_apptlID' WHERE mpos_id='$idAppID'";
						$r_upposition 	= mysqli_query($conhris,$q_upposition) or die(mysql_error());

						$q_EmpStatus 	= "INSERT INTO employmentstatus VALUES(null,'$idAppID',
										'$apptl_interviewAt','1','$apptl_particular','active',
										'$app_createdBy','$app_createdAt','$app_modifiedBy',
										'$app_modifiedAt')";
						$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());
						$emps_id 		= mysqli_insert_id($conhris);

						$q_upemployee 	= "UPDATE masterfile_employee SET me_empsID='$emps_id' WHERE 
										me_appID='$idAppID'";
						$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

						$q_empbenefits 	= "INSERT INTO employmentbenefits VALUES(null,'$idAppID','*','*',
										'*','*','$app_createdBy','$app_createdAt','$app_modifiedBy',
										'$app_modifiedAt')";
						$r_empbenefits 	= mysqli_query($conhris,$q_empbenefits) or die(mysql_error());

					}else{

						$q_upemployee  	= "UPDATE masterfile_employee SET me_apptlID='$app_apptlID' 
										WHERE me_appID='$idAppID'";
						$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

						$q_empDesignation  	= "UPDATE employmentdesignation SET 
											empd_effectiveDate='$apptl_interviewAt' WHERE 
											empd_appID='$idAppID' and empd_remark='Hired'";
						$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());

					}

				}else if($apptl_aremarkID == 29){


					$q_upposition  = "UPDATE position SET app_remark='$apptl_aremarkIDName', 
									app_apptlID='$app_apptlID' WHERE mpos_id='$idAppID'";
					$r_upposition 	= mysqli_query($conhris,$q_upposition) or die(mysql_error());

					$q_EmpStatus 	= "INSERT INTO employmentstatus VALUES(null,'$idAppID',
									'$apptl_interviewAt','1','$apptl_particular','active',
									'$app_createdBy','$app_createdAt','$app_modifiedBy',
									'$app_modifiedAt')";
					$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());
					$emps_id 		= mysqli_insert_id($conhris);

					$q_upemployee 	= "UPDATE masterfile_employee SET me_apptlID='$app_apptlID', 
									me_empsID='$emps_id', me_empwsID='0', me_empdID='0', 
									me_modifiedBy='$app_modifiedBy', me_modifiedAt='$app_modifiedAt' 
									WHERE me_appID='$idAppID'";
					$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

					// $q_empDesignation  	= "UPDATE employmentdesignation SET 
					// 					empd_effectiveDate='$apptl_interviewAt' WHERE 
					// 					empd_appID='$idAppID' and empd_remark='Re-Hired'";
					// $r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());


				}else{

					$q_upposition  = "UPDATE position SET app_remark='$apptl_aremarkIDName', 
									app_apptlID='$app_apptlID' WHERE mpos_id='$idAppID'";
					$r_upposition 	= mysqli_query($conhris,$q_upposition) or die(mysql_error());

				}
				echo "1";

			}

		}else{

			$q_appRemark  	= "UPDATE positiontimeline SET apptl_aremarkID='$apptl_aremarkID', 
							apptl_particular='$apptl_particular', apptl_recommendBy='$apptl_recommendBy', 
							apptl_interviewAt='$apptl_interviewAt', apptl_modifiedBy='$hris_EmpID', 
							apptl_modifiedAt='$datenowtime' WHERE apptl_id='$apptl_id'";
			$r_appRemark 	= mysqli_query($conhris,$q_appRemark) or die(mysql_error());

			if($apptl_aremarkID == 22){

				if($d_appHireCount[0] == 0){

					$q_position 	= "SELECT * FROM position WHERE mpos_id='$idAppID'";
					$r_position 	= mysqli_query($conhris,$q_position) or die(mysql_error());
					$d_position 	= mysqli_num_rows($r_position);
					if($d_position > 0 ){
						while($d_position = mysqli_fetch_assoc($r_position)) {

							$app_fname 	= $d_position['app_fname'];
							$app_lname 	= $d_position['app_lname'];
							$app_gender = $d_position['app_gender'];
							$app_mobile = $d_position['app_mobile'];

							$q_inemployee 	= "INSERT INTO masterfile_employee VALUES (null,'*','cash',
											'$apptl_id','$idAppID','$app_lname','$app_fname','','',
											'','*','*','*','*','*','*','*','*','*','*','*',
											'$app_mobile','0000-00-00','*','0','$app_gender',
											'Filipino','0','*','Mr.','0','newEmployee.png','0','0',
											'0','0','1','allowed','$app_createdBy','$app_createdAt',
											'$app_modifiedBy','$app_modifiedAt')";
							$r_inemployee 	= mysqli_query($conhris,$q_inemployee) or die(mysql_error());
							$NewTempEmpID 	= mysqli_insert_id($conhris);
							$EmpID 			= $apptl_hiredDate.'-'.
											str_pad($NewTempEmpID,6,'0',STR_PAD_LEFT);

							$q_upemployee  	= "UPDATE masterfile_employee SET me_companyID='$EmpID' 
											WHERE EmpID='$NewTempEmpID'";
							$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

							$mu_recovery 	= substr(uniqid(), 5, 8);
							$mu_serial 		= 'aut'.substr(uniqid(), 5, 8);
							$mu_password 	= hash('sha512', $mu_recovery);
							$mu_username 	= str_replace("-","",$EmpID);
							$q_masterUser 	= "INSERT INTO masterfile_user VALUES(null,'$mu_serial',
											'$NewTempEmpID','$mu_username','$mu_password','$mu_recovery',
											'4','active','$app_modifiedAt','$app_modifiedBy')";
							$r_masterUser 	= mysqli_query($conmasterfile,$q_masterUser) or die(mysql_error());

							$conf_serial 	= 'con'.substr(uniqid(), 5, 8);
							$q_configure 	= "INSERT INTO configuration VALUES (null,'$conf_serial',
											'$NewTempEmpID','active','employee','affiliates',
											'$app_modifiedAt','$app_modifiedBy')";
							$r_configure 	= mysqli_query($conhris,$q_configure) or die(mysql_error());

						}
					}

					$q_upposition  = "UPDATE position SET app_remark='$apptl_aremarkIDName', 
									app_apptlID='$apptl_id' WHERE mpos_id='$idAppID'";
					$r_upposition 	= mysqli_query($conhris,$q_upposition) or die(mysql_error());

					$q_EmpStatus 	= "INSERT INTO employmentstatus VALUES(null,'$idAppID',
									'$apptl_interviewAt','1','$apptl_particular','active',
									'$app_createdBy','$app_createdAt','$app_modifiedBy',
									'$app_modifiedAt')";
					$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());
					$emps_id 		= mysqli_insert_id($conhris);

					$q_upemployee 	= "UPDATE masterfile_employee SET me_empsID='$emps_id' WHERE 
									me_appID='$idAppID'";
					$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

					$q_empbenefits 	= "INSERT INTO employmentbenefits VALUES(null,'$idAppID','*','*',
									'*','*','$app_createdBy','$app_createdAt','$app_modifiedBy',
									'$app_modifiedAt')";
					$r_empbenefits 	= mysqli_query($conhris,$q_empbenefits) or die(mysql_error());

				}else{

					$q_empDesignation  	= "UPDATE employmentdesignation SET 
										empd_effectiveDate='$apptl_interviewAt', 
										empd_modifiedBy='$app_modifiedBy', 
										empd_modifiedAt='$app_modifiedAt' WHERE 
										empd_appID='$idAppID' and empd_remark='Hired' and 
										empd_status='active'";
					$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());

					$q_EmpStatus  	= "UPDATE employmentstatus SET emps_periodDate='$apptl_interviewAt', 
									emps_modifiedBy='$app_modifiedBy', emps_modifiedAt='$app_modifiedAt' 
									WHERE emps_appID='$idAppID' and emps_status='active' and 
									emps_mesID='1'";
					$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());

				}

			}

			echo "2";

		}


	}


	if($master_key === 'apptl_aremarkID'){

		$q_appRemark 	= "SELECT * FROM positionremark";
		$r_appRemark 	= mysqli_query($conhris,$q_appRemark) or die(mysql_error());
		$d_appRemark 	= mysqli_num_rows($r_appRemark);
		if($d_appRemark > 0 ){
			while($d_appRemark = mysqli_fetch_assoc($r_appRemark)) {

				$aremark_id 		= $d_appRemark['aremark_id'];
				$aremark_particular = $d_appRemark['aremark_particular'];

				echo '<option id="'.$aremark_id.'">'.$aremark_particular.'</option>';

			}
		}

	}


	if($master_key === 'idConfirmationRemoveEvent'){

		$apptl_id 	= $_POST['apptl_id'];
		$q_remove 	= "DELETE FROM positiontimeline WHERE apptl_id='$apptl_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	if($master_key === 'idConfirmationRemovePositionEvent'){

		$mpos_id 	= $_POST['idConfirmationRemovePositionID'];
		$q_remove 	= "DELETE FROM position WHERE mpos_id='$mpos_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'idConfirmationRemovePositionEdit'){

		$mpos_id 		= $_POST['idAppID'];
		$q_position 	= "SELECT * FROM position WHERE mpos_id='$mpos_id'";
		$r_position 	= mysqli_query($conhris,$q_position) or die(mysql_error());
		$d_position 	= mysqli_num_rows($r_position);
		if($d_position > 0 ){
			while($d_position = mysqli_fetch_assoc($r_position)) {

				$mpos_id 			= $d_position['mpos_id'];
				$app_fname 	= htmlspecialchars_decode($d_position['app_fname'], ENT_QUOTES);
				$app_lname 	= htmlspecialchars_decode($d_position['app_lname'], ENT_QUOTES);
				$app_gender 		= $d_position['app_gender'];
				$app_schlID 		= $d_position['app_schlID'];
				$app_schdID 		= $d_position['app_schdID'];
				$app_schYear 		= $d_position['app_schYear'];
				$app_schName 		= $d_position['app_schName'];
				$app_mobile 		= $d_position['app_mobile'];
				$app_appliedFor 	= $d_position['app_appliedFor'];
				$app_appliedDate 	= date('d M, Y', strtotime($d_position['app_appliedDate']));
				$app_about 			= $d_position['app_about'];
				$app_atypeID 		= $d_position['app_atypeID'];
				$app_appliedCompID 	= $d_position['app_appliedCompID'];

				$q_schoolLevel 	= "SELECT * FROM schoollevel WHERE schl_id='$app_schlID'";
				$r_schoolLevel 	= mysqli_query($conhris,$q_schoolLevel) or die(mysql_error());
				$d_schoolLevel 	= mysqli_num_rows($r_schoolLevel);
				if($d_schoolLevel > 0 ){
					while($d_schoolLevel = mysqli_fetch_assoc($r_schoolLevel)) {
						$schl_particular = $d_schoolLevel['schl_particular'];
			    	}
				}

				$q_schoolDetails = "SELECT * FROM schooldetails WHERE schd_id='$app_schdID'";
				$r_schoolDetails = mysqli_query($conhris,$q_schoolDetails) or die(mysql_error());
				$d_schoolDetails = mysqli_num_rows($r_schoolDetails);
				if($d_schoolDetails > 0 ){
					while($d_schoolDetails = mysqli_fetch_assoc($r_schoolDetails)) {

						$schd_particular = htmlspecialchars_decode($d_schoolDetails['schd_particular'], 
											ENT_QUOTES);
					}

				}

				$q_mPosition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$app_appliedFor'";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				$d_mPosition	= mysqli_num_rows($r_mPosition);
				if($d_mPosition > 0 ){
					while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

						$mpos_particular = htmlspecialchars_decode($d_mPosition['mpos_particular'], 
											ENT_QUOTES);

					}
				}

				$q_appType 	= "SELECT * FROM positiontype WHERE atype_id='$app_atypeID'";
				$r_appType 	= mysqli_query($conhris,$q_appType) or die(mysql_error());
				$d_appType 	= mysqli_num_rows($r_appType);
				if($d_appType > 0 ){
					while($d_appType = mysqli_fetch_assoc($r_appType)) {

						$atype_particular 	= ucwords($d_appType['atype_particular']);

					}
				}

				echo $mpos_id.'*+*+*'.
					$app_fname.'*+*+*'.
					$app_lname.'*+*+*'.
					$app_gender.'*+*+*'.
					$app_schlID.'*+*+*'.
					$app_schdID.'*+*+*'.
					$app_schYear.'*+*+*'.
					$app_schName.'*+*+*'.
					$app_mobile.'*+*+*'.
					$app_appliedFor.'*+*+*'.
					$app_appliedDate.'*+*+*'.
					$app_about.'*+*+*'.
					$app_atypeID.'*+*+*'.
					$app_appliedCompID.'*+*+*'.
					$schl_particular.'*+*+*'.
					$schd_particular.'*+*+*'.
					strtoupper($mpos_particular).'*+*+*'.
					$atype_particular;

			}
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
				$mpos_type 			= $d_mPosition['mpos_type'];
				$appPosition 		= $appPosition + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mpos_id.'" 
                                	id="idPosition*+*+*'.
                                	$mpos_id.'*+*+*'.
                                	strtoupper($mpos_particular).'*+*+*'.
                                	$mpos_type.'" 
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

	if($master_key === 'empd_branchID'){

		$comp_id 	= $_POST["comp_id"];
		echo '<option selected id="0">Select Your Branch</option>';
		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_stat='active' 
					order by branch asc";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch 	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)) {
				
				$branch_id 	= $d_branch['branch_id'];
				$branch 	= $d_branch['branch'];

				echo '<option id="'.$branch_id.'">'.$branch.'</option>';

	    	}

		}

	}

	if($master_key === 'empd_mdepID'){

		$idPosType 	= $_POST["idPosType"];
		echo '<option selected id="0">Select Your Department</option>';
		$q_department 	= "SELECT * FROM masterfile_department WHERE mdep_status='active' and 
						mdep_type='$idPosType' order by mdep_particular asc";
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

				$EmpID 			= $d_employee['EmpID'];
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
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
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

				$EmpID 			= $d_employee['EmpID'];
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
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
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

	if($master_key === 'idNewConfirmationWorkStatusEvent'){

		$empd_appID 		= $_POST["empd_appID"];
		$empd_apptlID 		= $_POST["empd_apptlID"];
		$empd_branchID 		= $_POST["empd_branchID"];
		$empd_mposID 		= $_POST["empd_mposID"];
		$empd_mdepID 		= $_POST["empd_mdepID"];
		$empd_effectiveDate = date('Y-m-d', strtotime($_POST["empd_effectiveDate"]));
		$empd_remark 		= $_POST["empd_remark"];
		$empd_reportedTo 	= $_POST["empd_reportedTo"];
		$empd_reportedTo2 	= $_POST["empd_reportedTo2"];

		$q_empDesignCount 	= "SELECT COUNT(*) FROM employmentdesignation WHERE empd_appID='$empd_appID' 
							and empd_remark='$empd_remark' and empd_status='active'";
		$r_empDesignCount 	= mysqli_query($conhris,$q_empDesignCount) or die(mysql_error());
		$d_empDesignCount 	= mysqli_fetch_row($r_empDesignCount);

		if($d_empDesignCount[0] == 0){

			$q_empDesignation 	= "INSERT INTO employmentdesignation VALUES(null,'$empd_appID',
								'$empd_apptlID','$empd_branchID','$empd_mposID','$empd_mdepID',
								'$empd_effectiveDate','$empd_remark','active','','','','$empd_reportedTo',
								0,'$empd_reportedTo2','$app_createdBy','$app_createdAt',
								'$app_modifiedBy','$app_modifiedAt')";
			$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
			$EmpDesignationID 	= mysqli_insert_id($conhris);

			$q_upemployee  	= "UPDATE masterfile_employee SET me_empdID='$EmpDesignationID' 
							WHERE me_appID='$empd_appID'";
			$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

			echo "success";

		}else{

			echo "error";

		}
		
	}

	if($master_key === 'getPositionEmployeeStatus'){

		$idAppID 			= $_POST["idAppID"];
		$q_employeeStatus 	= "SELECT * FROM masterfile_employee as me, employmentstatus as emps WHERE 
							me.me_appID='$idAppID' and me.me_empsID=emps.emps_id";
		$r_employeeStatus 	= mysqli_query($conhris,$q_employeeStatus) or die(mysql_error());
		$d_employeeStatus 	= mysqli_num_rows($r_employeeStatus);
		if($d_employeeStatus > 0 ){
			while($d_employeeStatus = mysqli_fetch_assoc($r_employeeStatus)) {
				echo $d_employeeStatus['emps_mesID'];
	    	}
		}else{
			echo "0";
		}

	}

	


	// for position codes here------------------------------------------->

	if($master_key === 'app_schlID'){

		$q_schoolLevel 	= "SELECT * FROM schoollevel";
		$r_schoolLevel 	= mysqli_query($conhris,$q_schoolLevel) or die(mysql_error());
		$d_schoolLevel 	= mysqli_num_rows($r_schoolLevel);
		if($d_schoolLevel > 0 ){
			while($d_schoolLevel = mysqli_fetch_assoc($r_schoolLevel)) {
				echo '<option id='. $d_schoolLevel['schl_id'] .'>' . $d_schoolLevel['schl_particular'] . '</option>';
	    	}
		}

	}

	if($master_key === 'app_schYear'){

		$year = date('Y');
		for($y=$year; $y>=1900; $y--){
			echo '<option id='.$y.'>'.$y.'</option>';
		}
	}

	if($master_key === 'getAchievement'){

		$appAchievement 		= 0;
		$idSearchAchievement 	= $_POST["idSearchAchievement"];
		$app_schlID 			= $_POST["app_schlID"];
		if($app_schlID != 1 || $app_schlID != 3){
			$app_schlID = 0;
		}

		$q_schoolDetails = "SELECT * FROM schooldetails WHERE schd_schlID='$app_schlID' and 
						schd_particular LIKE '%".$idSearchAchievement."%' 
						order by schd_particular desc limit 0,15";
		$r_schoolDetails = mysqli_query($conhris,$q_schoolDetails) or die(mysql_error());
		$d_schoolDetails	= mysqli_num_rows($r_schoolDetails);
		if($d_schoolDetails > 0 ){
			while($d_schoolDetails = mysqli_fetch_assoc($r_schoolDetails)) {

				$schd_id 			= $d_schoolDetails['schd_id'];
				$schd_particular 	= htmlspecialchars_decode($d_schoolDetails['schd_particular'], ENT_QUOTES);
				$appAchievement 	= $appAchievement + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$schd_id.'" 
                                	id="idSchoolDetails*+*+*'.$schd_id.'*+*+*'.ucwords($schd_particular).'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords($schd_particular).'</p></a>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$appAchievement = 0;
			echo $appAchievement;
		}

	}

	

	if($master_key === 'app_atypeID'){

		$q_appType 	= "SELECT * FROM positiontype order by atype_particular asc";
		$r_appType 	= mysqli_query($conhris,$q_appType) or die(mysql_error());
		$d_appType 	= mysqli_num_rows($r_appType);
		if($d_appType > 0 ){
			while($d_appType = mysqli_fetch_assoc($r_appType)) {

				$atype_id 			= $d_appType['atype_id'];
				$atype_particular 	= $d_appType['atype_particular'];
				echo '<option id="'.$atype_id.'">'.ucwords($atype_particular).'</option>';

			}
		}

	}

	if($master_key === 'idConfirmationUpdatePositionEvent'){

		$mpos_id 				= $_POST['mpos_id'];
		$app_fname 				= htmlspecialchars($_POST["app_fname"], ENT_QUOTES);
		$app_lname 				= htmlspecialchars($_POST["app_lname"], ENT_QUOTES);
		$app_gender 			= $_POST['app_gender'];
		$app_schlID 			= $_POST['app_schlID'];
		$app_schdID 			= $_POST['app_schdID'];
		$app_schYear 			= $_POST['app_schYear'];

		$idSearchAchievement 	= htmlspecialchars(ucwords(strtolower($_POST["idSearchAchievement"])), 
								ENT_QUOTES);
		$idSearchAchievementTem = strtoupper($_POST['idSearchAchievement']);
		$app_schName 			= htmlspecialchars($_POST["app_schName"], ENT_QUOTES);
		$app_mobile 			= $_POST['app_mobile'];
		$app_appliedDate 		= date("Y-m-d", strtotime($_POST["app_appliedDate"]));
		$app_appliedFor 		= $_POST['app_appliedFor'];
		$idSearchPosition 		= $_POST['idSearchPosition'];
		$app_atypeID 			= $_POST['app_atypeID'];
		// echo $_POST['app_atypeID'];
		$app_about 				= htmlspecialchars($_POST["app_about"], ENT_QUOTES);
		// $app_appliedCompID 		= $_POST['app_appliedCompID'];
		$app_appliedCompID 		= '1';
		$app_minitial 			= '';

		if($app_schdID == 0){

			$q_schoolDetails = "SELECT * FROM schooldetails WHERE 
							ucase(schd_particular)='$idSearchAchievementTem'";
			$r_schoolDetails = mysqli_query($conhris,$q_schoolDetails) or die(mysql_error());
			$d_schoolDetails	= mysqli_num_rows($r_schoolDetails);
			if($d_schoolDetails > 0 ){
				while($d_schoolDetails = mysqli_fetch_assoc($r_schoolDetails)) {

					$app_schdID = $d_schoolDetails['schd_id'];

				}

			}else{

				if($app_schlID != 1 || $app_schlID != 3){
					$app_schlIDTemp = 0;
				}else{
					$app_schlIDTemp = $app_schlID;
				}
				
				$q_insertDetails 	= "INSERT INTO schooldetails VALUES(null,'$app_schlIDTemp',
									'$idSearchAchievement')";
				$r_insertDetails 	= mysqli_query($conhris,$q_insertDetails) or die(mysql_error());
				$app_schdID 		= mysqli_insert_id($conhris);

			}

		}

		if($mpos_id == 0){

			$app_fnameTemp 	= htmlspecialchars(strtoupper($_POST["app_fname"]), ENT_QUOTES);
			$app_lnameTemp 	= htmlspecialchars(strtoupper($_POST["app_lname"]), ENT_QUOTES);

			$q_AppCount = "SELECT count(*) FROM position WHERE Ucase(app_fname)='$app_fnameTemp' 
						and Ucase(app_lname)='$app_lnameTemp'";
			$r_AppCount = mysqli_query($conhris,$q_AppCount) or die(mysql_error());
			$d_AppCount = mysqli_fetch_row($r_AppCount);

			if($d_AppCount[0] == 0){

				$q_position 	= "INSERT INTO position VALUES(null,'$app_fname','$app_lname',
								'$app_minitial','$app_gender','$app_schlID','$app_schdID','$app_schYear',
								'$app_schName','$app_mobile','$app_appliedFor','$app_appliedDate',
								'$app_about','0','pending','$app_atypeID','$app_appliedCompID',
								'$app_createdBy','$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
				$r_position 	= mysqli_query($conhris,$q_position) or die(mysql_error());
				echo "Successfully Transmitted";

			}else{
				echo "2";
			}

		}else{

			$q_position  	= "UPDATE position SET app_fname='$app_fname', app_lname='$app_lname', 
							app_gender='$app_gender', app_schlID='$app_schlID', app_schdID='$app_schdID', 
							app_schYear='$app_schYear', app_schName='$app_schName', 
							app_mobile='$app_mobile', app_appliedFor='$app_appliedFor', 
							app_appliedDate='$app_appliedDate', app_about='$app_about', 
							app_atypeID='$app_atypeID', app_appliedCompID='$app_appliedCompID', 
							app_modifiedBy='$app_modifiedBy', app_modifiedAt='$app_modifiedAt'
							WHERE mpos_id='$mpos_id'";
			$r_position 	= mysqli_query($conhris,$q_position) or die(mysql_error());
			echo "Successfully Altered";

		}

		

		
	}

	include("conn_close.php");
	
 ?>