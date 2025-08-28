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
	$prof_createdBy 	= $_SESSION['hris_EmpID'];
	$prof_createdAt 	= date('Y/m/d H:i:s');
	$prof_modifiedBy 	= $_SESSION['hris_EmpID'];
	$prof_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idProfilinglist'){

		$idSearchProfiling 	= $_POST['idSearchProfiling'];

		$q_department 	= "SELECT * FROM masterfile_profiling WHERE (prof_particular LIKE '%".$idSearchProfiling."%') 
						order by prof_id asc";
		$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
		$d_department	= mysqli_num_rows($r_department);
		if($d_department > 0 ){
			while($d_department = mysqli_fetch_assoc($r_department)) {

				$prof_id 			= $d_department['prof_id'];
				$prof_serial 		= $d_department['prof_serial'];
				$prof_particular 	= $d_department['prof_particular'];
				$prof_status 		= $d_department['prof_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_mdepID='$prof_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($prof_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($prof_status === "active"){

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
                                <a href="#'.$prof_id.'" 
                                	id="idEmployee*+*+*'.$prof_id.'*+*+*'.$prof_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$prof_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($prof_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $prof_id.'*+*+*'.
			                            $prof_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $prof_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $prof_id.'*+*+*'.
			                            $prof_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $prof_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $prof_id.'*+*+*'.
			                            $prof_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $prof_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchProfiling.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewProfilingModalConfirmationEvent'){

		$prof_id 				= $_POST["prof_id"];
		$prof_particular 		= $_POST["prof_particular"];
		$prof_status 			= $_POST["prof_status"];
		$prof_particularTemp 	= strtoupper($_POST["prof_particular"]);
		$prof_serial 			= 'prof'.substr(uniqid(), 5, 8);

		if($prof_id == 0){

			$q_departmentCount = "SELECT COUNT(*) FROM masterfile_profiling WHERE Ucase(prof_particular)='$prof_particularTemp'"; 
			$r_departmentCount = mysqli_query($conhris,$q_departmentCount) or die(mysql_error());
			$d_departmentCount = mysqli_fetch_row($r_departmentCount);

			if($d_departmentCount[0] == 0){

				$q_department 	= "INSERT INTO masterfile_profiling VALUES(null,'$prof_serial','$prof_particular','$prof_status',
								'$prof_createdBy','$prof_createdAt','$prof_modifiedBy','$prof_modifiedAt')";
				$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_department  	= "UPDATE masterfile_profiling SET prof_particular='$prof_particular', prof_status='$prof_status', 
							prof_modifiedBy='$prof_modifiedBy', prof_modifiedAt='$prof_modifiedAt' WHERE prof_id='$prof_id'";
			$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewProfilingModalConfirmationRemoveEvent'){

		$prof_id 		= $_POST["prof_id"];
		$q_remove 	= "DELETE FROM masterfile_profiling WHERE prof_id='$prof_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>