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
	$app_createdBy 	= $_SESSION['hris_EmpID'];
	$app_createdAt	= date('Y/m/d H:i:s');
	$app_modifiedBy = $_SESSION['hris_EmpID'];
	$app_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'getEmployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["idSearchEmployee"];

		if($config_area === "mgc"){

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and 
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
						and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and 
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
				$me_emprID 		= $d_employee['me_emprID'];
				$me_birthDate 	= date('Y-M-d', strtotime($d_employee['me_birthDate']));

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
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'*+*+*'.$me_emprID.'*+*+*'.strtoupper($me_birthDate).'" class="p-0">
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
			echo $employeeCount;
		}

	}

	if($master_key === 'idRecentDisciplinary'){

		$EmpID 		= $_POST["EmpID"];
		$EmpAppID 	= $_POST["EmpAppID"];

		$q_empDiscipline = "SELECT * from employmentdiscipline WHERE emd_EmpID='$EmpID' order by emd_periodDate desc";
		$r_empDiscipline = mysqli_query($conhris,$q_empDiscipline) or die(mysql_error());
		$d_empDiscipline = mysqli_num_rows($r_empDiscipline);
		if($d_empDiscipline > 0 ){
			while($d_empDiscipline = mysqli_fetch_assoc($r_empDiscipline)){

				$emd_id 		= $d_empDiscipline['emd_id'];
				$emd_mdtID 		= $d_empDiscipline['emd_mdtID'];
				$emd_detail 	= $d_empDiscipline['emd_detail'];
				$emd_periodDate = date('Y-M-d', strtotime($d_empDiscipline['emd_periodDate']));
				$emd_particular = $d_empDiscipline['emd_particular'];
				$emd_mdoID 		= $d_empDiscipline['emd_mdoID'];
				$emd_mdvID 		= $d_empDiscipline['emd_mdvID'];
				$emd_createdBy 	= $d_empDiscipline['emd_createdBy'];
				$emd_modifiedBy = $d_empDiscipline['emd_modifiedBy'];

				$q_disciplineType = "SELECT * FROM masterfile_disciplinetype WHERE mdt_id='$emd_mdtID'";
				$r_disciplineType = mysqli_query($conhris,$q_disciplineType) or die(mysql_error());
				$d_disciplineType = mysqli_num_rows($r_disciplineType);
				if($d_disciplineType > 0 ){
					while($d_disciplineType = mysqli_fetch_assoc($r_disciplineType)) {
						$mdt_particular = strtoupper($d_disciplineType['mdt_particular']);
					}
				}else{
					$mdt_particular = "Unknown";
				}

				$q_disciplineOffense = "SELECT * FROM masterfile_disciplineoffense WHERE mdo_id='$emd_mdoID'";
				$r_disciplineOffense = mysqli_query($conhris,$q_disciplineOffense) or die(mysql_error());
				$d_disciplineOffense = mysqli_num_rows($r_disciplineOffense);
				if($d_disciplineOffense > 0 ){
					while($d_disciplineOffense = mysqli_fetch_assoc($r_disciplineOffense)) {
						$mdo_particular = strtoupper($d_disciplineOffense['mdo_particular']);
					}
				}else{
					$mdo_particular = "Unknown";
				}

				$q_disciplineVerdict = "SELECT * FROM masterfile_disciplineverdict WHERE mdv_id='$emd_mdvID'";
				$r_disciplineVerdict = mysqli_query($conhris,$q_disciplineVerdict) or die(mysql_error());
				$d_disciplineVerdict = mysqli_num_rows($r_disciplineVerdict);
				if($d_disciplineVerdict > 0 ){
					while($d_disciplineVerdict = mysqli_fetch_assoc($r_disciplineVerdict)) {
						$mdv_particular = strtoupper($d_disciplineVerdict['mdv_particular']);
					}

				}else{
					$mdv_particular = "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$emd_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				
				echo '

					<li class="list-group-item border-bottom border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mdo_particular.' • '.$mdv_particular.'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-muted fs-sm">Posted : '.strtoupper($emd_periodDate).'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                                <div class="flex-shrink-0 avatar-xs me-3">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="user-pic">
                                </div>
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">'.$mdt_particular.'</h5>';

                                    if($emd_particular === ""){
                                    	echo '<p class="mb-0">Details : '.$emd_detail.'</p>';
                                    }else{
                                    	echo '<p class="mb-0">Details : '.$emd_detail.'<br/>Remarks : '.$emd_particular.'</p>';
                                    }

                                    
                                echo '</div>';
                                echo'<div class="flex-shrink-0">
		                               	<div class="hstack gap-2">';

		                               	if($emd_mdvID == 1){
	                               			echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="Suspension Date Range">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="suspension*+*+*'.$emd_id.'">
						                            	<i class="ri-calendar-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>';
	                               		}

		                               	if($configCategory === "superadministrator"){

											echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="print*+*+*'.$emd_id.'">
						                            	<i class="ri-printer-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>';
			                                echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="edit*+*+*'.$emd_id.'">
						                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>';
							                echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="remove*+*+*'.$emd_id.'">
						                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
						                            </a>
						                        </div>';

								        }else{
		                                	
		                                	echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="print*+*+*'.$emd_id.'">
							                            	<i class="ri-printer-line text-info align-bottom me-1"></i>
							                            </a>
							                        </div>';
			                                echo '<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="edit*+*+*'.$emd_id.'">
						                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>';

		                                }

                                	echo '</div>
                                </div>';

                            echo' </div>
                        </div>
                    </li>

				';


			}

		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" 
					data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Disciplinary Action Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Trouble.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idRecentDisciplinaryEdit'){

		$idEmdID 			= $_POST["idEmdID"];
		$q_empDiscipline 	= "SELECT * FROM employmentdiscipline WHERE emd_id='$idEmdID'";
		$r_empDiscipline 	= mysqli_query($conhris,$q_empDiscipline) or die(mysql_error());
		$d_empDiscipline 	= mysqli_num_rows($r_empDiscipline);
		if($d_empDiscipline > 0 ){
			while($d_empDiscipline = mysqli_fetch_assoc($r_empDiscipline)) {

				$emd_id 		= $d_empDiscipline['emd_id'];
				$emd_mdtID 		= $d_empDiscipline['emd_mdtID'];
				$emd_detail 	= $d_empDiscipline['emd_detail'];
				$emd_periodDate = date('d M, Y', strtotime($d_empDiscipline['emd_periodDate']));
				$emd_particular = $d_empDiscipline['emd_particular'];
				$emd_mdoID 		= $d_empDiscipline['emd_mdoID'];
				$emd_mdvID 		= $d_empDiscipline['emd_mdvID'];
				$emd_createdBy 	= $d_empDiscipline['emd_createdBy'];
				$emd_modifiedBy = $d_empDiscipline['emd_modifiedBy'];

				$q_disciplineType = "SELECT * FROM masterfile_disciplinetype WHERE mdt_id='$emd_mdtID'";
				$r_disciplineType = mysqli_query($conhris,$q_disciplineType) or die(mysql_error());
				$d_disciplineType = mysqli_num_rows($r_disciplineType);
				if($d_disciplineType > 0 ){
					while($d_disciplineType = mysqli_fetch_assoc($r_disciplineType)) {
						$mdt_particular = strtoupper($d_disciplineType['mdt_particular']);
					}
				}else{
					$mdt_particular = "Unknown";
				}

				$q_disciplineOffense = "SELECT * FROM masterfile_disciplineoffense WHERE mdo_id='$emd_mdoID'";
				$r_disciplineOffense = mysqli_query($conhris,$q_disciplineOffense) or die(mysql_error());
				$d_disciplineOffense = mysqli_num_rows($r_disciplineOffense);
				if($d_disciplineOffense > 0 ){
					while($d_disciplineOffense = mysqli_fetch_assoc($r_disciplineOffense)) {
						$mdo_particular = strtoupper($d_disciplineOffense['mdo_particular']);
					}
				}else{
					$mdo_particular = "Unknown";
				}

				$q_disciplineVerdict = "SELECT * FROM masterfile_disciplineverdict WHERE mdv_id='$emd_mdvID'";
				$r_disciplineVerdict = mysqli_query($conhris,$q_disciplineVerdict) or die(mysql_error());
				$d_disciplineVerdict = mysqli_num_rows($r_disciplineVerdict);
				if($d_disciplineVerdict > 0 ){
					while($d_disciplineVerdict = mysqli_fetch_assoc($r_disciplineVerdict)) {
						$mdv_particular = strtoupper($d_disciplineVerdict['mdv_particular']);
					}

				}else{
					$mdv_particular = "Unknown";
				}
				echo $emd_id.'*+*+*'.
					$mdt_particular.'*+*+*'.
					$emd_detail.'*+*+*'.
					$emd_periodDate.'*+*+*'.
					$mdo_particular.'*+*+*'.
					$mdv_particular.'*+*+*'.
					$emd_particular;

			}
		}

	}

	if($master_key === 'idModalDisciplineConfirmationEvent'){

		$EmpID 			= $_POST["EmpID"];
		$EmpAppID 		= $_POST["EmpAppID"];
		$emd_id 		= $_POST["emd_id"];
		$emd_mdtID 		= $_POST["emd_mdtID"];
		$emd_detail 	= $_POST["emd_detail"];
		$emd_periodDate = date('Y-m-d', strtotime($_POST["emd_periodDate"]));
		$emd_mdoID 		= $_POST["emd_mdoID"];
		$emd_mdvID 		= $_POST["emd_mdvID"];
		$emd_particular = $_POST["emd_particular"];

		if($emd_id == 0){

			$q_suspensionCount 	= "SELECT COUNT(*) FROM employmentdiscipline WHERE emd_EmpID='$EmpID' 
								and emd_mdtID='$emd_mdtID' and emd_periodDate='$emd_periodDate'"; 
			$r_suspensionCount 	= mysqli_query($conhris,$q_suspensionCount) or die(mysql_error());
			$d_suspensionCount 	= mysqli_fetch_row($r_suspensionCount);

			if($d_suspensionCount[0] == 0){

				$q_suspension 	= "INSERT INTO employmentdiscipline VALUES(null,'$EmpID','$emd_mdtID','$emd_detail',
								'$emd_periodDate','$emd_particular','$emd_mdoID','$emd_mdvID','$app_createdBy',
								'$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
				$r_suspension = mysqli_query($conhris,$q_suspension) or die(mysql_error());
				// $emd_id 		= mysqli_insert_id($conhris);

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_suspension 	= "UPDATE employmentdiscipline SET emd_mdtID='$emd_mdtID', emd_detail='$emd_detail', 
							emd_periodDate='$emd_periodDate', emd_particular='$emd_particular', emd_mdoID='$emd_mdoID', 
							emd_mdvID='$emd_mdvID', emd_modifiedBy='$app_modifiedBy', emd_modifiedAt='$app_modifiedAt' 
							WHERE emd_id='$emd_id'";
			$r_empAllowance = mysqli_query($conhris,$q_suspension) or die(mysql_error());

			echo "altered";

		}
	}












































	

	if($master_key === 'getRecentAllowances'){

		$empr_appID = $_POST["empr_appID"];
		$me_emprID 	= $_POST["me_emprID"];

		$q_allowances 	= "SELECT * FROM employmentdiscipline as empa, masterfile_allowancestype as mac WHERE empa.empa_macID=mac.mac_ID and 
						empa_appID='$empr_appID' order by empa_periodStart desc";
		$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());
		$d_allowances 	= mysqli_num_rows($r_allowances);
		if($d_allowances > 0 ){
			while($d_allowances = mysqli_fetch_assoc($r_allowances)){

				$emd_id 			= $d_allowances['emd_id'];
				$empa_status 		= $d_allowances['empa_status'];
				$mac_particular 	= $d_allowances['mac_particular'];
				$empa_amount 		= number_format($d_allowances['empa_amount'], 2);
				$empa_periodStart 	= date('Y-M-d', strtotime($d_allowances['empa_periodStart']));
				$empa_periodEnd 	= date('Y-M-d', strtotime($d_allowances['empa_periodEnd']));
				$empa_status 		= $d_allowances['empa_status'];
				$empa_modifiedBy 	= $d_allowances['empa_modifiedBy'];

				if($empa_periodStart === $empa_periodEnd){
					$empa_periodDate = strtoupper($empa_periodStart).' • PRESENT';
				}else{
					$empa_periodDate = strtoupper($empa_periodStart).' • '.strtoupper($empa_periodEnd);
				}

				// $q_mrateType = "SELECT * FROM masterfile_ratetype WHERE mrt_id='$empr_mrtID'";
				// $r_mrateType = mysqli_query($conhris,$q_mrateType) or die(mysql_error());
				// $d_mrateType = mysqli_num_rows($r_mrateType);
				// if($d_mrateType > 0 ){
				// 	while($d_mrateType = mysqli_fetch_assoc($r_mrateType)) {
				// 		$mrt_particular 	= strtoupper($d_mrateType['mrt_particular']);
				// 	}
				// }else{
				// 	$mrt_particular 	= "Unknown";
				// }

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empa_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}
				if($empa_status === "active"){
					$bgcolor = "success";
				}else{
					$bgcolor = "danger";
				}

				echo '

					<li class="list-group-item border-bottom border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.ucwords($empa_status).'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-muted fs-sm">Effective '.$empa_periodDate.'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                                <div class="flex-shrink-0 avatar-xs me-3">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="user-pic">
                                </div>
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">'.$mac_particular.'</h5>
                                    <p class="mb-0">Amount : '.$empa_amount.'</p>
                                </div>';

                                if($configCategory === "superadministrator"){

                                	echo'<div class="flex-shrink-0">
		                                    <div class="hstack gap-2">
		                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="edit*+*+*'.$emd_id.'">
						                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>
						                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="remove*+*+*'.$emd_id.'">
						                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
						                            </a>
						                        </div>
		                                    </div>
		                                </div>';

                                }else{

                                	echo'<div class="flex-shrink-0">
		                                    <div class="hstack gap-2">
		                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="edit*+*+*'.$emd_id.'">
						                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>
		                                    </div>
		                                </div>';
                                	

						                        // <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
						                        //     <a href="#" class="d-block text-body p-1 px-2" 
						                        //     id="remove*+*+*'.$emd_id.'">
						                        //     	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
						                        //     </a>
						                        // </div>
                                }
	                                


                            echo' </div>
                        </div>
                    </li>

				';


			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" 
					data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Allowances Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Allowances.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'masterfile_ratetype'){

		$q_mrateType = "SELECT * FROM masterfile_ratetype WHERE emprt_status='active'";
		$r_mrateType = mysqli_query($conhris,$q_mrateType) or die(mysql_error());
		$d_mrateType = mysqli_num_rows($r_mrateType);
		if($d_mrateType > 0 ){
			while($d_mrateType = mysqli_fetch_assoc($r_mrateType)) {

				$mrt_id 			= $d_mrateType['mrt_id'];
				$mrt_particular 	= $d_mrateType['mrt_particular'];
				echo '<option id="'.$mrt_id.'">'.$mrt_particular.'</option>';

			}
		}

	}

	

	if($master_key === 'getRecentSalarySetDefault'){

		$idEmdID 	= $_POST["idEmdID"];
		$q_empDiscipline 	= "SELECT * FROM employmentdiscipline WHERE emd_id='$idEmdID'";
		$r_empDiscipline 	= mysqli_query($conhris,$q_empDiscipline) or die(mysql_error());
		$d_empDiscipline 	= mysqli_num_rows($r_empDiscipline);
		if($d_empDiscipline > 0 ){
			while($d_empDiscipline = mysqli_fetch_assoc($r_empDiscipline)) {

				$emd_id 			= $d_empDiscipline['emd_id'];
				$empr_appID 		= $d_empDiscipline['empr_appID'];
				$empr_period 		= $d_empDiscipline['empr_period'];
				$empr_basic 		= $d_empDiscipline['empr_basic'];
				$empr_cola 			= $d_empDiscipline['empr_cola'];
				$empr_periodDate 	= date('d M, Y', strtotime($d_empDiscipline['empr_periodDate']));
				$empr_mrtID 		= $d_empDiscipline['empr_mrtID'];

				$q_mrateType = "SELECT * FROM masterfile_ratetype WHERE mrt_id='$empr_mrtID'";
				$r_mrateType = mysqli_query($conhris,$q_mrateType) or die(mysql_error());
				$d_mrateType = mysqli_num_rows($r_mrateType);
				if($d_mrateType > 0 ){
					while($d_mrateType = mysqli_fetch_assoc($r_mrateType)) {
						$mrt_particular 	= strtoupper($d_mrateType['mrt_particular']);
					}
				}else{
					$mrt_particular 	= "Unknown";
				}

				echo $emd_id.'*+*+*'.
					$empr_period.' : '.number_format($empr_basic,2).'<br/>Cola : '.number_format($empr_cola,2).'<br/> is Ready to Set as Default';

			}
		}

	}

	if($master_key === 'modalidRecentSalarySetDefaultEvent'){

		$EmpID 		= $_POST["EmpID"];
		$me_emprID 	= $_POST["me_emprID"];
		$q_employee = "UPDATE masterfile_employee SET me_emprID='$me_emprID' WHERE EmpID='$EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		echo "Successfully set as Default!";

	}


	if($master_key === 'modalidRecentSalaryConfirmationEvent'){

		$EmpID 				= $_POST["EmpID"];
		$EmpAppID 			= $_POST["EmpAppID"];
		$emd_id 			= $_POST["emd_id"];
		$empr_period 		= $_POST["empr_period"];
		$empr_periodDate 	= date('Y-m-d', strtotime($_POST["empr_periodDate"]));
		$empr_basic 		= $_POST["empr_basic"];
		$empr_cola 			= $_POST["empr_cola"];
		$empr_mrtID 		= $_POST["empr_mrtID"];

		if($emd_id == 0){

			$q_empDisciplineCount = "SELECT COUNT(*) FROM employmentdiscipline WHERE emd_id='$emd_id' 
							and empr_mrtID='$empr_mrtID' and empr_periodDate='$empr_periodDate' and empr_status='active'"; 
			$r_empDisciplineCount = mysqli_query($conhris,$q_empDisciplineCount) or die(mysql_error());
			$d_empDisciplineCount = mysqli_fetch_row($r_empDisciplineCount);

			if($d_empDisciplineCount[0] == 0){

				$q_empDiscipline 	= "INSERT INTO employmentdiscipline VALUES(null,'$EmpAppID',
							'$empr_period','$empr_basic','$empr_cola','$empr_periodDate',
							'$empr_mrtID','active','$app_createdBy','$app_createdAt',
							'$app_modifiedBy','$app_modifiedAt')";
				$r_empDiscipline 	= mysqli_query($conhris,$q_empDiscipline) or die(mysql_error());
				$me_emprID 	= mysqli_insert_id($conhris);

				if($empr_periodDate <= $datenow){

					$q_upemployee  	= "UPDATE masterfile_employee SET me_emprID='$me_emprID' 
									WHERE EmpID='$EmpID'";
					$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

				}

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_employeeStatus  	= "UPDATE employmentdiscipline SET empr_periodDate='$empr_periodDate', 
								empr_period='$empr_period', empr_basic='$empr_basic', empr_cola='$empr_cola', 
								empr_mrtID='$empr_mrtID', empr_modifiedBy='$app_modifiedBy', 
								empr_modifiedAt='$app_modifiedAt' WHERE emd_id='$emd_id'";
			$r_employeeStatus 	= mysqli_query($conhris,$q_employeeStatus) or die(mysql_error());

			if($empr_periodDate <= $datenow){

				$q_upemployee  	= "UPDATE masterfile_employee SET me_emprID='$emd_id' 
								WHERE EmpID='$EmpID'";
				$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

			}

			echo "altered";

		}
	}

	
	if($master_key === 'modalidRecentAllowancesConfirmationEvent'){

		$EmpID 				= $_POST["EmpID"];
		$EmpAppID 			= $_POST["EmpAppID"];
		$emd_id 			= $_POST["emd_id"];
		$empws_periodStart 	= date('Y-m-d', strtotime($_POST["empws_periodStart"]));
		$empws_periodEnd 	= date('Y-m-d', strtotime($_POST["empws_periodEnd"]));
		$empa_amount 		= $_POST["empa_amount"];
		$empa_macID 		= $_POST["empa_macID"];

		if($emd_id == 0){

			$q_suspensionCount 	= "SELECT COUNT(*) FROM employmentdiscipline WHERE empa_appID='$EmpAppID' 
								and empa_macID='$empa_macID' and empa_periodStart='$empws_periodStart' and 
								empa_periodEnd='$empws_periodEnd'"; 
			$r_suspensionCount 	= mysqli_query($conhris,$q_suspensionCount) or die(mysql_error());
			$d_suppensionCount 	= mysqli_fetch_row($r_suspensionCount);

			if($d_suppensionCount[0] == 0){

				if($empws_periodStart === $empws_periodEnd){
					$empa_status = 'active';
				}else{
					$empa_status = 'inactive';
				}

				$q_suspension = "INSERT INTO employmentdiscipline VALUES(null,'$EmpAppID',
								'$empa_macID','$empa_amount','$empws_periodStart','$empws_periodEnd',
								'$empa_status','$app_createdBy','$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
				$r_empAllowance = mysqli_query($conhris,$q_suspension) or die(mysql_error());
				// $emd_id 		= mysqli_insert_id($conhris);

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			if($empws_periodStart === $empws_periodEnd){
				$empa_status = 'active';
			}else{
				$empa_status = 'inactive';
			}

			$q_suspension = "UPDATE employmentdiscipline SET empa_macID='$empa_macID', 
							empa_amount='$empa_amount', empa_periodStart='$empws_periodStart', 
							empa_periodEnd='$empws_periodEnd', empa_status='$empa_status', 
							empa_modifiedBy='$app_modifiedBy', empa_modifiedAt='$app_modifiedAt' 
							WHERE emd_id='$emd_id'";
			$r_empAllowance = mysqli_query($conhris,$q_suspension) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idRecentAllowancesEdit'){

		$idEmpaID 	= $_POST["idEmpaID"];
		$q_empDiscipline 	= "SELECT * FROM employmentdiscipline WHERE emd_id='$idEmpaID'";
		$r_empDiscipline 	= mysqli_query($conhris,$q_empDiscipline) or die(mysql_error());
		$d_empDiscipline 	= mysqli_num_rows($r_empDiscipline);
		if($d_empDiscipline > 0 ){
			while($d_empDiscipline = mysqli_fetch_assoc($r_empDiscipline)) {

				$emd_id 			= $d_empDiscipline['emd_id'];
				$empa_appID 		= $d_empDiscipline['empa_appID'];
				$empa_amount 		= $d_empDiscipline['empa_amount'];
				$empa_periodStart 	= date('d M, Y', strtotime($d_empDiscipline['empa_periodStart']));
				$empa_periodEnd 	= date('d M, Y', strtotime($d_empDiscipline['empa_periodEnd']));
				$empa_macID 		= $d_empDiscipline['empa_macID'];

				$q_mallowanceType = "SELECT * FROM masterfile_allowancestype WHERE mac_id='$empa_macID'";
				$r_mallowanceType = mysqli_query($conhris,$q_mallowanceType) or die(mysql_error());
				$d_mallowanceType = mysqli_num_rows($r_mallowanceType);
				if($d_mallowanceType > 0 ){
					while($d_mallowanceType = mysqli_fetch_assoc($r_mallowanceType)) {
						$mac_particular 	= strtoupper($d_mallowanceType['mac_particular']);
					}
				}else{
					$mac_particular 	= "Unknown";
				}

				echo $emd_id.'*+*+*'.
					$empa_appID.'*+*+*'.
					$empa_amount.'*+*+*'.
					$empa_periodStart.'*+*+*'.
					$empa_periodEnd.'*+*+*'.
					$mac_particular;

			}
		}

	}

	if($master_key === 'modalidRecentAllowancesRemoveConfirmationEvent'){

		$idEmpaID 	= $_POST["idEmpaID"];
		$q_remove 	= "DELETE FROM employmentdiscipline WHERE emd_id='$idEmpaID'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	include("conn_close.php");
	
 ?>