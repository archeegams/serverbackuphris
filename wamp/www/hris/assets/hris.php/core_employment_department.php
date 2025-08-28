<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configCategory 	= $_SESSION['config_category'];
	$edep_createdBy 	= $_SESSION['hris_EmpID'];
	$edep_createdAt 	= date('Y/m/d H:i:s');
	$edep_modifiedBy 	= $_SESSION['hris_EmpID'];
	$edep_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfiledepartment'){

		$searchdepartment 	= $_POST['searchdepartment'];
		$comp_id 			= $_POST['comp_id'];
		$q_mdepartmentcnt 	= "SELECT COUNT(*) FROM employmentdepartment as edep, masterfile_department as mdep WHERE edep.edep_mdepID=mdep.mdep_id 
							and edep.edep_compID='$comp_id' and (mdep.mdep_particular LIKE '%".$searchdepartment."%') order by mdep.mdep_particular asc";
		$r_mdepartmentcnt 	= mysqli_query($conhris,$q_mdepartmentcnt) or die(mysql_error());
		$d_mdepartmentcnt 	= mysqli_fetch_row($r_mdepartmentcnt);
		$mdepartmentcount 	= $d_mdepartmentcnt[0];

		if($mdepartmentcount == 0){
			$height = "225";
		}else if($mdepartmentcount <= 10){
			$height = $mdepartmentcount * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			$q_mdepartment 	= "SELECT * FROM employmentdepartment as edep, masterfile_department as mdep WHERE edep.edep_mdepID=mdep.mdep_id 
							and edep.edep_compID='$comp_id' and (mdep.mdep_particular LIKE '%".$searchdepartment."%') order by mdep.mdep_particular asc";
			$r_mdepartment 	= mysqli_query($conhris,$q_mdepartment) or die(mysql_error());
			$d_mdepartment	= mysqli_num_rows($r_mdepartment);
			if($d_mdepartment > 0 ){
				while($d_mdepartment = mysqli_fetch_assoc($r_mdepartment)) {

					$edep_id 			= $d_mdepartment['edep_id'];
					$mdep_id 			= $d_mdepartment['mdep_id'];
					$edep_serial 		= strtoupper($d_mdepartment['edep_serial']);
					$mdep_particular 	= trim($d_mdepartment['mdep_particular']);
					$edep_status 		= $d_mdepartment['edep_status'];
					$edep_mdivID 		= $d_mdepartment['edep_mdivID'];
					$edep_createdBy 	= $d_mdepartment['edep_createdBy'];
					$employeeName 		= "Admin";
					$imagesource 		= "../../motormate_hrms/dist/img/temp.png";

					$q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$edep_createdBy'";
					$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
					$d_memployee = mysqli_num_rows($r_memployee);
					if($d_memployee > 0 ){
						while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

							if($d_memployee['MName'] === ""){
								$memployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
							}else{
								$memployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
							}
							$memployeeName 	= str_replace("-", " - ", $memployeeName);
						    $memployeeName 	= ucwords(strtolower($memployeeName));
						    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

							if($d_memployee['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_memployee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_memployee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_mdivision = "SELECT * FROM masterfile_division WHERE mdiv_id='$edep_mdivID'";
					$r_mdivision = mysqli_query($conhris,$q_mdivision) or die(mysql_error());
					$d_mdivision = mysqli_num_rows($r_mdivision);
					if($d_mdivision > 0 ){
						while($d_mdivision = mysqli_fetch_assoc($r_mdivision)) {
							$mdiv_particular = strtoupper($d_mdivision['mdiv_particular']);
						}
					}else{
						$mdiv_particular = "DIVISION";
					}

					$q_empdesignationcnt 	= "SELECT COUNT(*) FROM employmentdesignation as empd, company as com, branch as br WHERE 
											empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id' and 
											empd.empd_mdepID='$mdep_id'"; 
					$r_empdesignationcnt 	= mysqli_query($conhris,$q_empdesignationcnt) or die(mysql_error());
					$d_empdesignationcnt 	= mysqli_fetch_row($r_empdesignationcnt);

					$q_empposemployeecnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
											employmentstatus as emps, branch as br, company as com WHERE me.me_empdID=empd.empd_id and 
											me.me_empsID=emps.emps_id and emps.emps_mesID='1' and empd.empd_branchID=br.branch_id and 
											empd.empd_mdepID='$mdep_id' and br.comp_id=com.comp_id and com.comp_id='$comp_id'";
					$r_empposemployeecnt 	= mysqli_query($conhris,$q_empposemployeecnt) or die(mysql_error());
					$d_empposemployeecnt 	= mysqli_fetch_row($r_empposemployeecnt);

					 // || $d_empposemployeecnt[0] == 0
		            if($edep_status === "inactive"){
		            	$bgcolor 	= "danger";
		            	$edep_status = "inactive";
		            }else if($edep_status === "active" || $d_empposemployeecnt[0] != 0){
		            	$bgcolor 	= "success";
		            	$edep_status = "active";
		            }
		            
					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$memployeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$edep_id.'"  class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($mdep_particular).'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">#'.strtoupper($edep_serial).', '.$mdiv_particular.'</div>
	                            </div>';

	                            if($d_empposemployeecnt[0] == 0){
	                            	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="tally*+*+*'.
					                            $edep_id.'*+*+*'.
					                            trim(strtoupper($mdep_particular)).'*+*+*'.
					                            trim(strtoupper($mdiv_particular)).'*+*+*'.
					                            $d_empdesignationcnt[0].'*+*+*'.
					                            $edep_status.'">
				                            </a>
				                        </div>

			                    	';
	                            }else{
	                            	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Tally">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="tally*+*+*'.
					                            $edep_id.'*+*+*'.
					                            trim(strtoupper($mdep_particular)).'*+*+*'.
					                            trim(strtoupper($mdiv_particular)).'*+*+*'.
					                            $d_empdesignationcnt[0].'*+*+*'.
					                            $edep_status.'">
				                            	<span class="badge rounded-pill bg-success text-white status">'.$d_empposemployeecnt[0].'</span>
				                            </a>
				                        </div>

			                    	';
	                            }

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $edep_id.'*+*+*'.
					                            trim(strtoupper($mdep_particular)).'*+*+*'.
					                            trim(strtoupper($mdiv_particular)).'*+*+*'.
					                            $d_empdesignationcnt[0].'*+*+*'.
					                            $edep_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $edep_id.'*+*+*'.
					                            trim(strtoupper($mdep_particular)).'*+*+*'.
					                            trim(strtoupper($mdiv_particular)).'*+*+*'.
					                            $d_empdesignationcnt[0].'*+*+*'.
					                            $edep_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $edep_id.'*+*+*'.
					                            trim(strtoupper($mdep_particular)).'*+*+*'.
					                            trim(strtoupper($mdiv_particular)).'*+*+*'.
					                            $d_empdesignationcnt[0].'*+*+*'.
					                            $edep_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';

		                        }

	                        echo'</div>
	                    </li>

					';
					
				}

			}else{
					
				echo '
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
								<div class="text-center py-5">
                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">_'.$searchdepartment.'</b> department in the List.</p>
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

	if($master_key === 'modalmasterfiledepartmentConfirmationEvent'){

		$edep_id 		= $_POST["edep_id"];
		$companyID 		= $_POST["companyID"];
		$departmentID 	= $_POST["departmentID"];
		$divisionID 	= $_POST["divisionID"];
		$edep_status 	= $_POST["edep_status"];
		$edep_serial 	= 'edep'.substr(uniqid(), 5, 8);

		if($edep_id == 0){

			$q_empdepartmentcnt = "SELECT COUNT(*) FROM employmentdepartment WHERE edep_mdepID='$departmentID' and edep_compID='$companyID'"; 
			$r_empdepartmentcnt = mysqli_query($conhris,$q_empdepartmentcnt) or die(mysql_error());
			$d_empdepartmentcnt = mysqli_fetch_row($r_empdepartmentcnt);

			if($d_empdepartmentcnt[0] == 0){

				$q_inempdepartment 	= "INSERT INTO employmentdepartment VALUES(null,'$edep_serial','$companyID','$departmentID','$divisionID',
									'$edep_status','$edep_createdBy','$edep_createdAt','$edep_modifiedBy','$edep_modifiedAt')";
				$r_inempdepartment 	= mysqli_query($conhris,$q_inempdepartment) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upempdepartment 	= "UPDATE employmentdepartment SET edep_mdivID='$divisionID', edep_status='$edep_status', 
								edep_modifiedBy='$edep_modifiedBy', edep_modifiedAt='$edep_modifiedAt' WHERE edep_id='$edep_id'";
			$r_upempdepartment 	= mysqli_query($conhris,$q_upempdepartment) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'modalmasterfiledepartmentConfirmationRemoveEvent'){

		$edep_id 			= $_POST["edep_id"];
		$q_delempdepartment = "DELETE FROM employmentdepartment WHERE edep_id='$edep_id'";
		$r_delempdepartment = mysqli_query($conhris,$q_delempdepartment) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	include("conn_close.php");
	
 ?>