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
	$mpost_createdBy 	= $_SESSION['hris_EmpID'];
	$mpost_createdAt 	= date('Y/m/d H:i:s');
	$mpost_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mpost_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idDesignationlist'){

		$idSearchDesignation 	= $_POST['idSearchDesignation'];

		$q_department 	= "SELECT * FROM masterfile_positiontype WHERE (mpost_particular LIKE '%".$idSearchDesignation."%') 
						order by mpost_status asc, mpost_particular asc";
		$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
		$d_department	= mysqli_num_rows($r_department);
		if($d_department > 0 ){
			while($d_department = mysqli_fetch_assoc($r_department)) {

				$mpost_id 			= $d_department['mpost_id'];
				$mpost_serial 		= $d_department['mpost_serial'];
				$mpost_particular 	= $d_department['mpost_particular'];
				$mpost_status 		= $d_department['mpost_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentposition WHERE epos_mpostID='$mpost_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mpost_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mpost_status === "active"){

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
                                <a href="#'.$mpost_id.'" 
                                	id="idEmployee*+*+*'.$mpost_id.'*+*+*'.$mpost_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mpost_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mpost_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mpost_id.'*+*+*'.
			                            $mpost_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mpost_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mpost_id.'*+*+*'.
			                            $mpost_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mpost_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mpost_id.'*+*+*'.
			                            $mpost_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mpost_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchDesignation.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewDesignationModalConfirmationEvent'){

		$mpost_id 				= $_POST["mpost_id"];
		$mpost_particular 		= $_POST["mpost_particular"];
		$mpost_status 			= $_POST["mpost_status"];
		$mpost_particularTemp 	= strtoupper($_POST["mpost_particular"]);
		$mpost_serial 			= 'mpost'.substr(uniqid(), 5, 8);

		if($mpost_id == 0){

			$q_departmentCount = "SELECT COUNT(*) FROM masterfile_positiontype WHERE Ucase(mpost_particular)='$mpost_particularTemp'"; 
			$r_departmentCount = mysqli_query($conhris,$q_departmentCount) or die(mysql_error());
			$d_departmentCount = mysqli_fetch_row($r_departmentCount);

			if($d_departmentCount[0] == 0){

				$q_department 	= "INSERT INTO masterfile_positiontype VALUES(null,'$mpost_serial','$mpost_particular','$mpost_status',
								'$mpost_createdBy','$mpost_createdAt','$mpost_modifiedBy','$mpost_modifiedAt')";
				$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_department  	= "UPDATE masterfile_positiontype SET mpost_particular='$mpost_particular', mpost_status='$mpost_status', 
							mpost_modifiedBy='$mpost_modifiedBy', mpost_modifiedAt='$mpost_modifiedAt' WHERE mpost_id='$mpost_id'";
			$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewDesignationModalConfirmationRemoveEvent'){

		$mpost_id 		= $_POST["mpost_id"];
		$q_remove 	= "DELETE FROM masterfile_positiontype WHERE mpost_id='$mpost_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>