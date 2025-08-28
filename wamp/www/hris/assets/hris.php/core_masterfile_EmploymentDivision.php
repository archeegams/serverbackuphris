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
	$mdiv_createdBy 	= $_SESSION['hris_EmpID'];
	$mdiv_createdAt 	= date('Y/m/d H:i:s');
	$mdiv_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mdiv_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idDeparmentlist'){

		$idSearchDivision 	= $_POST['idSearchDivision'];

		$q_department 	= "SELECT * FROM masterfile_division WHERE (mdiv_particular LIKE '%".$idSearchDivision."%') 
						order by mdiv_status asc, mdiv_particular asc";
		$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
		$d_department	= mysqli_num_rows($r_department);
		if($d_department > 0 ){
			while($d_department = mysqli_fetch_assoc($r_department)) {

				$mdiv_id 			= $d_department['mdiv_id'];
				$mdiv_serial 		= $d_department['mdiv_serial'];
				$mdiv_particular 	= $d_department['mdiv_particular'];
				$mdiv_status 		= $d_department['mdiv_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_mdepID='$mdiv_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mdiv_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mdiv_status === "active"){

	            	$bgcolor 	= "success";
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
                                <a href="#'.$mdiv_id.'" 
                                	id="idEmployee*+*+*'.$mdiv_id.'*+*+*'.$mdiv_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mdiv_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mdiv_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mdiv_id.'*+*+*'.
			                            $mdiv_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdiv_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mdiv_id.'*+*+*'.
			                            $mdiv_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdiv_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mdiv_id.'*+*+*'.
			                            $mdiv_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdiv_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchDivision.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewDivisionModalConfirmationEvent'){

		$mdiv_id 				= $_POST["mdiv_id"];
		$mdiv_particular 		= $_POST["mdiv_particular"];
		$mdiv_status 			= $_POST["mdiv_status"];
		$mdiv_particularTemp 	= strtoupper($_POST["mdiv_particular"]);
		$mdiv_serial 			= 'div'.substr(uniqid(), 5, 8);

		if($mdiv_id == 0){

			$q_departmentCount = "SELECT COUNT(*) FROM masterfile_division WHERE Ucase(mdiv_particular)='$mdiv_particularTemp'"; 
			$r_departmentCount = mysqli_query($conhris,$q_departmentCount) or die(mysql_error());
			$d_departmentCount = mysqli_fetch_row($r_departmentCount);

			if($d_departmentCount[0] == 0){

				$q_department 	= "INSERT INTO masterfile_division VALUES(null,'$mdiv_serial','$mdiv_particular','$mdiv_status',
								'$mdiv_createdBy','$mdiv_createdAt','$mdiv_modifiedBy','$mdiv_modifiedAt')";
				$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_department  	= "UPDATE masterfile_division SET mdiv_particular='$mdiv_particular', mdiv_status='$mdiv_status', 
							mdiv_modifiedBy='$mdiv_modifiedBy', mdiv_modifiedAt='$mdiv_modifiedAt' WHERE mdiv_id='$mdiv_id'";
			$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewDivisionModalConfirmationRemoveEvent'){

		$mdiv_id 		= $_POST["mdiv_id"];
		$q_remove 	= "DELETE FROM masterfile_division WHERE mdiv_id='$mdiv_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>