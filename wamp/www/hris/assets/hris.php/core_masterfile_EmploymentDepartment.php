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
	$mdep_createdBy 	= $_SESSION['hris_EmpID'];
	$mdep_createdAt 	= date('Y/m/d H:i:s');
	$mdep_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mdep_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idDeparmentlist'){

		$idSearchDepartment 	= $_POST['idSearchDepartment'];

		$q_department 	= "SELECT * FROM masterfile_department WHERE (mdep_particular LIKE '%".$idSearchDepartment."%') 
						order by mdep_status asc, mdep_particular asc";
		$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
		$d_department	= mysqli_num_rows($r_department);
		if($d_department > 0 ){
			while($d_department = mysqli_fetch_assoc($r_department)) {

				$mdep_id 			= $d_department['mdep_id'];
				$mdep_serial 		= $d_department['mdep_serial'];
				$mdep_particular 	= $d_department['mdep_particular'];
				$mdep_status 		= $d_department['mdep_status'];
				$mdep_createdBy 	= $d_department['mdep_createdBy'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mdep_createdBy'";
				$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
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
					$EmpName 		= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				$q_rcount = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_mdepID='$mdep_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mdep_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mdep_status === "active"){

	            	$bgcolor 	= "success";
	            }

				echo '
				
					<li class="list-group-item list-group-item-'.$bgcolor.'">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
						            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
						                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
						            </div>
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mdep_id.'" 
                                	id="idEmployee*+*+*'.$mdep_id.'*+*+*'.$mdep_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mdep_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.strtoupper($mdep_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mdep_id.'*+*+*'.
			                            $mdep_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdep_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mdep_id.'*+*+*'.
			                            $mdep_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdep_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mdep_id.'*+*+*'.
			                            $mdep_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdep_status.'">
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

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any '.$idSearchDepartment.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewDepartmentModalConfirmationEvent'){

		$mdep_id 				= $_POST["mdep_id"];
		$mdep_particular 		= $_POST["mdep_particular"];
		$mdep_status 			= $_POST["mdep_status"];
		$mdep_particularTemp 	= strtoupper($_POST["mdep_particular"]);
		$mdep_serial 			= 'dep'.substr(uniqid(), 5, 8);

		if($mdep_id == 0){

			$q_departmentCount = "SELECT COUNT(*) FROM masterfile_department WHERE Ucase(mdep_particular)='$mdep_particularTemp'"; 
			$r_departmentCount = mysqli_query($conhris,$q_departmentCount) or die(mysql_error());
			$d_departmentCount = mysqli_fetch_row($r_departmentCount);

			if($d_departmentCount[0] == 0){

				$q_department 	= "INSERT INTO masterfile_department VALUES(null,'$mdep_serial','$mdep_particular','$mdep_status',
								'$mdep_createdBy','$mdep_createdAt','$mdep_modifiedBy','$mdep_modifiedAt')";
				$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_department  	= "UPDATE masterfile_department SET mdep_particular='$mdep_particular', mdep_status='$mdep_status', 
							mdep_modifiedBy='$mdep_modifiedBy', mdep_modifiedAt='$mdep_modifiedAt' WHERE mdep_id='$mdep_id'";
			$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewDepartmentModalConfirmationRemoveEvent'){

		$mdep_id 		= $_POST["mdep_id"];
		$q_remove 	= "DELETE FROM masterfile_department WHERE mdep_id='$mdep_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>