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
	$mcs_createdBy 	= $_SESSION['hris_EmpID'];
	$mcs_createdAt 	= date('Y/m/d H:i:s');
	$mcs_modifiedBy = $_SESSION['hris_EmpID'];
	$mcs_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idMaritalStatuslist'){

		$idSearchMaritalStatus 	= $_POST['idSearchMaritalStatus'];

		$q_benefitsHMO 	= "SELECT * FROM masterfile_civilstatus WHERE (mcs_particular LIKE '%".$idSearchMaritalStatus."%') 
						order by mcs_id asc";
		$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());
		$d_benefitsHMO	= mysqli_num_rows($r_benefitsHMO);
		if($d_benefitsHMO > 0 ){
			while($d_benefitsHMO = mysqli_fetch_assoc($r_benefitsHMO)) {

				$mcs_id 			= $d_benefitsHMO['mcs_id'];
				$mcs_serial 		= $d_benefitsHMO['mcs_serial'];
				$mcs_particular 	= $d_benefitsHMO['mcs_particular'];
				$mcs_status 		= $d_benefitsHMO['mcs_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentstatus WHERE emps_mesID='$mcs_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mcs_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mcs_status === "active"){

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
                                <a href="#'.$mcs_id.'" 
                                	id="idEmployee*+*+*'.$mcs_id.'*+*+*'.$mcs_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mcs_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mcs_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mcs_id.'*+*+*'.
			                            $mcs_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mcs_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mcs_id.'*+*+*'.
			                            $mcs_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mcs_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mcs_id.'*+*+*'.
			                            $mcs_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mcs_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchMaritalStatus.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewMaritalStatusModalConfirmationEvent'){

		$mcs_id 				= $_POST["mcs_id"];
		$mcs_particular 		= $_POST["mcs_particular"];
		$mcs_status 			= $_POST["mcs_status"];
		$mcs_particularTemp 	= strtoupper($_POST["mcs_particular"]);
		$mcs_serial 			= 'mcs'.substr(uniqid(), 5, 8);

		if($mcs_id == 0){

			$q_benefitsHMOCount = "SELECT COUNT(*) FROM masterfile_civilstatus WHERE Ucase(mcs_particular)='$mcs_particularTemp'"; 
			$r_benefitsHMOCount = mysqli_query($conhris,$q_benefitsHMOCount) or die(mysql_error());
			$d_benefitsHMOCount = mysqli_fetch_row($r_benefitsHMOCount);

			if($d_benefitsHMOCount[0] == 0){

				$q_benefitsHMO 	= "INSERT INTO masterfile_civilstatus VALUES(null,'$mcs_serial','$mcs_particular','$mcs_status',
								'$mcs_createdBy','$mcs_createdAt','$mcs_modifiedBy','$mcs_modifiedAt')";
				$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_benefitsHMO  	= "UPDATE masterfile_civilstatus SET mcs_particular='$mcs_particular', mcs_status='$mcs_status', 
							mcs_modifiedBy='$mcs_modifiedBy', mcs_modifiedAt='$mcs_modifiedAt' WHERE mcs_id='$mcs_id'";
			$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewMaritalStatusModalConfirmationRemoveEvent'){

		$mcs_id 	= $_POST["mcs_id"];
		$q_remove 	= "DELETE FROM masterfile_civilstatus WHERE mcs_id='$mcs_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>