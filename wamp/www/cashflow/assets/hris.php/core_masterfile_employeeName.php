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
	$mec_modifiedBy 	= $_SESSION['hris_EmpID'];
	$emptd_createdAt	= date('Y/m/d H:i:s');
	$emptd_modifiedBy 	= $_SESSION['hris_EmpID'];
	$emptd_modifiedAt 	= date('Y/m/d H:i:s');
	$configCategory 	= $_SESSION['config_category'];


	if($master_key === 'memployeeCategory'){

		$counter = 0;
		$q_count = "SELECT COUNT(*) FROM masterfile_employeecategory WHERE mec_status='active'"; 
		$r_count = mysqli_query($mgcservice,$q_count) or die(mysql_error());
		$d_count = mysqli_fetch_row($r_count);

		$q_EmpCategory 	= "SELECT * FROM masterfile_employeecategory WHERE mec_status='active'";
		$r_EmpCategory 	= mysqli_query($mgcservice,$q_EmpCategory) or die(mysql_error());
		$d_EmpCategory 	= mysqli_num_rows($r_EmpCategory);
		if($d_EmpCategory > 0 ){
			while($d_EmpCategory = mysqli_fetch_assoc($r_EmpCategory)) {

				$counter 			= $counter +  1;
				$mec_id 			= $d_EmpCategory['mec_id'];
				$mec_serial 		= strtoupper($d_EmpCategory['mec_serial']);
				$mec_particular 	= $d_EmpCategory['mec_particular'];
				$mec_modifiedBy 	= $d_EmpCategory['mec_modifiedBy'];
				$mec_modifiedAt 	= strtoupper(date('Y-M-d', strtotime($d_EmpCategory['mec_modifiedAt'])));


				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mec_modifiedBy'";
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
					$EmpName 		= "Administrator";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				if($d_count[0] == $counter){

					$mec_particular = '<i class="ri-user-settings-line text-success align-bottom me-1"></i> '.$mec_particular.' <b id="total_activities" class="text-primary-emphasis">0</b>';

				}else{

					$mec_particular = '<i class="ri-user-settings-line text-success align-bottom me-1"></i> '.$mec_particular.' <b id="total_activities" class="text-primary-emphasis">0</b>  •  ';

				}
				echo $mec_particular;

			}
		}else{

			$mec_particular = '<i class="ri-user-settings-line text-success align-bottom me-1"></i> NO AVAILABLE CATEGORY';
		}

	}




















	if($master_key === 'emptd_mtdID'){

		$q_mtrainingdev = "SELECT * FROM masterfile_trainingdev WHERE mtd_status='active' 
						order by mtd_id desc";
		$r_mtrainingdev = mysqli_query($conhris,$q_mtrainingdev) or die(mysql_error());
		$d_mtrainingdev = mysqli_num_rows($r_mtrainingdev);
		if($d_mtrainingdev > 0 ){
			while($d_mtrainingdev = mysqli_fetch_assoc($r_mtrainingdev)) {
				echo '<option id="'.$d_mtrainingdev['mtd_id'].'">'.$d_mtrainingdev['mec_particular'].'</option>';
			}
		}

	}


	if($master_key === 'memployeeCategoryModalConfirmationEvent'){

		$emptd_id 			= $_POST["emptd_id"];
		$emptd_mtdID 		= $_POST["emptd_mtdID"];
		$mec_modifiedAt 	= date('Y-m-d', strtotime($_POST["mec_modifiedAt"]));
		$emptd_periodEnd 	= date('Y-m-d', strtotime($_POST["emptd_periodEnd"]));
		$emptd_scope 		= $_POST["emptd_scope"];
		$emptd_speaker 		= $_POST["emptd_speaker"];
		$emptd_address 		= $_POST["emptd_address"];
		$emptd_status 		= $_POST["emptd_status"];
		$emptd_serial 		= 'td'.substr(uniqid(), 0, 11);

		if($emptd_id == 0){

			$q_EmpCategoryCount = "SELECT COUNT(*) FROM memployeeCategory WHERE emptd_mtdID='$emptd_mtdID' 
								and mec_modifiedAt='$mec_modifiedAt' and emptd_periodEnd='$emptd_periodEnd'"; 
			$r_EmpCategoryCount = mysqli_query($conhris,$q_EmpCategoryCount) or die(mysql_error());
			$d_EmpCategoryCount = mysqli_fetch_row($r_EmpCategoryCount);

			if($d_EmpCategoryCount[0] == 0){

				$q_EmpCategory 	= "INSERT INTO memployeeCategory VALUES(null,'$emptd_serial',
								'$emptd_mtdID','$emptd_scope','$mec_modifiedAt','$emptd_periodEnd',
								'$emptd_speaker','$emptd_address','$emptd_status','$mec_modifiedBy',
								'$emptd_createdAt','$emptd_modifiedBy','$emptd_modifiedAt')";
				$r_EmpCategory 	= mysqli_query($conhris,$q_EmpCategory) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_EmpCategory  = "UPDATE memployeeCategory SET emptd_mtdID='$emptd_mtdID', 
							emptd_scope='$emptd_scope', mec_modifiedAt='$mec_modifiedAt', 
							emptd_periodEnd='$emptd_periodEnd', emptd_speaker='$emptd_speaker', 
							emptd_address='$emptd_address', emptd_status='$emptd_status', 
							emptd_modifiedBy='$emptd_modifiedBy', emptd_modifiedAt='$emptd_modifiedAt' 
							WHERE emptd_id='$emptd_id'";
			$r_EmpCategory 	= mysqli_query($conhris,$q_EmpCategory) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'memployeeCategoryEdit'){

		$emptd_id 		= $_POST["emptd_id"];
		$q_EmpCategory 	= "SELECT * FROM memployeeCategory WHERE emptd_id='$emptd_id'";
		$r_EmpCategory 	= mysqli_query($conhris,$q_EmpCategory) or die(mysql_error());
		$d_EmpCategory 	= mysqli_num_rows($r_EmpCategory);
		if($d_EmpCategory > 0 ){
			while($d_EmpCategory = mysqli_fetch_assoc($r_EmpCategory)) {

				$emptd_id 			= $d_EmpCategory['emptd_id'];
				$emptd_mtdID 		= $d_EmpCategory['emptd_mtdID'];
				$empwe_scope 		= $d_EmpCategory['emptd_scope'];
				$mec_modifiedAt 	= date('d M, Y', strtotime($d_EmpCategory['mec_modifiedAt']));
				$emptd_periodEnd 	= date('d M, Y', strtotime($d_EmpCategory['emptd_periodEnd']));
				$emptd_speaker 		= $d_EmpCategory['emptd_speaker'];
				$emptd_address 		= $d_EmpCategory['emptd_address'];
				$emptd_status 		= $d_EmpCategory['emptd_status'];

				$q_mtrainingdev = "SELECT * FROM masterfile_trainingdev WHERE mtd_id='$emptd_mtdID'";
				$r_mtrainingdev = mysqli_query($conhris,$q_mtrainingdev) or die(mysql_error());
				$d_mtrainingdev = mysqli_num_rows($r_mtrainingdev);
				if($d_mtrainingdev > 0 ){
					while($d_mtrainingdev = mysqli_fetch_assoc($r_mtrainingdev)) {
						$mtrainingdev = $d_mtrainingdev['mec_particular'];
					}
				}else{
					$mtrainingdev = "Unknown";
				}

				echo $emptd_id.'*+*+*'.
					$mtrainingdev.'*+*+*'.
					$empwe_scope.'*+*+*'.
					$mec_modifiedAt.'*+*+*'.
					$emptd_periodEnd.'*+*+*'.
					$emptd_speaker.'*+*+*'.
					$emptd_address.'*+*+*'.
					$emptd_status;

			}
		}

	}

	if($master_key === 'memployeeCategoryRemove'){

		$emptd_id 	= $_POST['emptd_id'];
		$q_remove 	= "DELETE FROM memployeeCategory WHERE emptd_id='$emptd_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}



	if($master_key === 'listofRegEmployee'){

		$trainingdevCount 	= 0;
		$emptp_emptdID 	= $_POST['emptp_emptdID'];
		$q_EmpCategory 	= "SELECT * FROM employmenttrainingparticipants WHERE emptp_emptdID='$emptp_emptdID'";
		$r_EmpCategory 	= mysqli_query($conhris,$q_EmpCategory) or die(mysql_error());
		$d_EmpCategory 	= mysqli_num_rows($r_EmpCategory);
		if($d_EmpCategory > 0 ){
			while($d_EmpCategory = mysqli_fetch_assoc($r_EmpCategory)) {

				$trainingdevCount 	= $trainingdevCount + 1;
				$emptp_id 			= $d_EmpCategory['emptp_id'];
				$emptp_emptdID 		= $d_EmpCategory['emptp_emptdID'];
				$emptp_appID 		= $d_EmpCategory['emptp_appID'];
				$emptp_remarks 		= $d_EmpCategory['emptp_remarks'];

				$q_mtrainingdev = "SELECT * FROM masterfile_trainingdev as mtd, memployeeCategory as emptd 
								WHERE mtd.mtd_id=emptd.emptd_mtdID and emptd.emptd_id='$emptp_emptdID'";
				$r_mtrainingdev = mysqli_query($conhris,$q_mtrainingdev) or die(mysql_error());
				$d_mtrainingdev = mysqli_num_rows($r_mtrainingdev);
				if($d_mtrainingdev > 0 ){
					while($d_mtrainingdev = mysqli_fetch_assoc($r_mtrainingdev)) {
						$mtrainingdev = $d_mtrainingdev['mec_particular'];
					}
				}else{
					$mtrainingdev = "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$emptp_appID'";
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
					$EmpName 		= "Administrator";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$emptp_id.'" 
                                	id="categoryName*+*+*'.
                                	$emptp_id.'*+*+*'.
                                	$emptp_appID.'*+*+*'.
                                	$mtrainingdev.'*+*+*'.
                                	strtoupper($EmpName).'*+*+*'.
                                	$imagesource.'*+*+*'.
                                	$emptp_remarks.'"
                                	class="p-0">
                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($EmpName).'</p>
                                </a>
                                <div class="text-muted fs-xs text-truncate"><i class="ri-calendar-event-line text-success align-bottom"></i> '.$emptp_remarks.'
                                </div>
                            </div>';


                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		 <div class="flex-shrink-0 ms-3">
		                                <div class="d-flex align-items-center gap-3">
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Change from '.$emptp_remarks.'" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="edit*+*+*'.
				                                	$emptp_id.'*+*+*'.
		                                			$emptp_appID.'*+*+*'.
		                                			$mtrainingdev.'*+*+*'.
		                                			strtoupper($EmpName).'*+*+*'.
		                                			$imagesource.'*+*+*'.
		                                			$emptp_remarks.'">
			                                        <i class="ri-pencil-line align-middle text-info"></i>
			                                    </button>
			                                </div>
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="cancel*+*+*'.
				                                	$emptp_id.'*+*+*'.
		                                			$emptp_appID.'*+*+*'.
		                                			$mtrainingdev.'*+*+*'.
		                                			strtoupper($EmpName).'*+*+*'.
		                                			$imagesource.'*+*+*'.
		                                			$emptp_remarks.'">
			                                        <i class="ri-delete-bin-2-line align-middle text-warning"></i>
			                                    </button>
			                                </div>
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Forever" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="remove*+*+*'.
				                                	$emptp_id.'*+*+*'.
		                                			$emptp_appID.'*+*+*'.
		                                			$mtrainingdev.'*+*+*'.
		                                			strtoupper($EmpName).'*+*+*'.
		                                			$imagesource.'*+*+*'.
		                                			$emptp_remarks.'">
			                                        <i class="ri-delete-bin-line align-middle text-danger"></i>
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
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Change from '.$emptp_remarks.'" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="edit*+*+*'.
				                                	$emptp_id.'*+*+*'.
		                                			$emptp_appID.'*+*+*'.
		                                			$mtrainingdev.'*+*+*'.
		                                			strtoupper($EmpName).'*+*+*'.
		                                			$imagesource.'*+*+*'.
		                                			$emptp_remarks.'">
			                                        <i class="ri-pencil-line align-middle text-info"></i>
			                                    </button>
			                                </div>
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="cancel*+*+*'.
				                                	$emptp_id.'*+*+*'.
		                                			$emptp_appID.'*+*+*'.
		                                			$mtrainingdev.'*+*+*'.
		                                			strtoupper($EmpName).'*+*+*'.
		                                			$imagesource.'*+*+*'.
		                                			$emptp_remarks.'">
			                                        <i class="ri-delete-bin-2-line align-middle text-warning"></i>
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
		}

		if($trainingdevCount == 0){

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Employee Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Employee for this Category</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}


	if($master_key === 'getEmployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["idSearchEmployee"];

		// if($config_area === "mgc"){

		// 	$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
		// 				masterfile_position as mpos, employmentstatus as emps, branch as br, 
		// 				company as com WHERE me.me_empsID=emps.emps_id 
		// 				and (emps.emps_mesID=1 or emps.emps_mesID=21) and me.me_empdID=empd.empd_id and 
		// 				empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
		// 				and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
		// 				or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
		// 				'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
		// 				or me.me_companyID LIKE '%".$idSearchEmployee."%') 
		// 				order by emps.emps_periodDate desc limit 0,15";
		
		// }else if($config_area === "affiliates"){

		// 	$q_count = "SELECT COUNT(*) FROM configuration_request WHERE confr_hrisid='$hris_EmpID'"; 
		// 	$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
		// 	$d_count = mysqli_fetch_row($r_count);

		// 	if($d_count[0] == 1){

		// 		$q_selectedbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
		// 		$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
		// 		$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
		// 		if($d_selectedbranch > 0 ){
		// 			while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
		// 				$get_branchid = $d_selectedbranch['confr_request'];
		// 			}
		// 		}
		// 		$selected_id = $get_branchid;
				
		// 	}else{
		// 		$get_branchid 	= '';
		// 		$q_selectedbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
		// 		$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
		// 		$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
		// 		if($d_selectedbranch > 0 ){
		// 			while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
		// 				$get_branchid = $get_branchid.', '.$d_selectedbranch['confr_request'];
		// 			}
		// 		}
		// 		$get_branch 	= substr($get_branchid, 1);
		// 		$branchid_array = array_map('intval', explode(',', $get_branch));
		// 		$selected_id 	= implode("','", $branchid_array);
		// 	}

		// 	$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
		// 				masterfile_position as mpos, employmentstatus as emps, branch as br, 
		// 				company as com WHERE me.me_empsID=emps.emps_id 
		// 				and (emps.emps_mesID=1 or emps.emps_mesID=21) and me.me_empdID=empd.empd_id and 
		// 				empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
		// 				and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
		// 				and (me.FName LIKE '%".$idSearchEmployee."%' 
		// 				or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
		// 				'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
		// 				or me.me_companyID LIKE '%".$idSearchEmployee."%') 
		// 				order by emps.emps_periodDate desc limit 0,15";

	 	
		// }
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
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.$me_appID.'*+*+*'.strtoupper($getName).'*+*+*'.$imagesource.'" class="p-0">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchEmployee.' in Participant List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'employeeParticipantModalConfirmationEvent'){

		$emptp_appID 		= $_POST["emptp_appID"];
		$emptp_emptdID 		= $_POST["emptp_emptdID"];
		$emptp_serial 		= 'etp'.substr(uniqid(), 0, 11);
		$notl_serial 		= 'ntl'.substr(uniqid(), 0, 11);

		$q_EmpCategorycount = "SELECT COUNT(*) FROM employmenttrainingparticipants WHERE emptp_appID='$emptp_appID' 
							and emptp_emptdID='$emptp_emptdID'"; 
		$r_EmpCategorycount = mysqli_query($conhris,$q_EmpCategorycount) or die(mysql_error());
		$d_EmpCategorycount = mysqli_fetch_row($r_EmpCategorycount);

		if($d_EmpCategorycount[0] == 0){

			$q_EmpCategory 	= "INSERT INTO employmenttrainingparticipants VALUES(null,'$emptp_serial',
							'$emptp_emptdID','$emptp_appID','Participant','attend',
							'$mec_modifiedBy','$emptd_createdAt','$emptd_modifiedBy','$emptd_modifiedAt')";
			$r_EmpCategory 	= mysqli_query($conhris,$q_EmpCategory) or die(mysql_error());
			// $emptp_id 		= mysqli_insert_id($conhris);

			$q_notiflogs 	= "INSERT INTO notificationlogs VALUES(null,'$notl_serial','$emptp_appID','TrainingDev',
							'$emptp_emptdID','0','0000-00-00 00:00:00','pending','0000-00-00 00:00:00','$emptd_modifiedBy',
							'$emptd_modifiedAt')";
			$r_notiflogs 	= mysqli_query($conhris,$q_notiflogs) or die(mysql_error());

			echo "success";

		}else{

			echo "duplicate";

		}

	}


	if($master_key === 'employeeParticipantModalConfirmationRemoveEvent'){

		$emptp_id 	= $_POST['emptp_id'];
		$q_remove 	= "DELETE FROM employmenttrainingparticipants WHERE emptp_id='$emptp_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}






	include("conn_close.php");
	
 ?>