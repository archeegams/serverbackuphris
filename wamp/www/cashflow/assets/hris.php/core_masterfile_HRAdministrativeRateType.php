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
	$mrt_createdBy 	= $_SESSION['hris_EmpID'];
	$mrt_createdAt 	= date('Y/m/d H:i:s');
	$mrt_modifiedBy = $_SESSION['hris_EmpID'];
	$mrt_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idRateTypelist'){

		$idSearchRateType 	= $_POST['idSearchRateType'];

		$q_benefitsHMO 	= "SELECT * FROM masterfile_ratetype WHERE (mrt_particular LIKE '%".$idSearchRateType."%') 
						order by mrt_status asc";
		$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());
		$d_benefitsHMO	= mysqli_num_rows($r_benefitsHMO);
		if($d_benefitsHMO > 0 ){
			while($d_benefitsHMO = mysqli_fetch_assoc($r_benefitsHMO)) {

				$mrt_id 			= $d_benefitsHMO['mrt_id'];
				$mrt_serial 		= $d_benefitsHMO['mrt_serial'];
				$mrt_particular 	= $d_benefitsHMO['mrt_particular'];
				$mrt_status 		= $d_benefitsHMO['mrt_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentstatus WHERE emps_mesID='$mrt_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mrt_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mrt_status === "active"){

	            	$bgcolor 	= "success";
	            }

				echo '
				
					<li class="list-group-item list-group-item-'.$bgcolor.'">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mrt_id.'" 
                                	id="idEmployee*+*+*'.$mrt_id.'*+*+*'.$mrt_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mrt_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mrt_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mrt_id.'*+*+*'.
			                            $mrt_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mrt_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mrt_id.'*+*+*'.
			                            $mrt_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mrt_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mrt_id.'*+*+*'.
			                            $mrt_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mrt_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchRateType.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewRateTypeModalConfirmationEvent'){

		$mrt_id 				= $_POST["mrt_id"];
		$mrt_particular 		= $_POST["mrt_particular"];
		$mrt_status 			= $_POST["mrt_status"];
		$mrt_particularTemp 	= strtoupper($_POST["mrt_particular"]);
		$mrt_serial 			= 'mrt'.substr(uniqid(), 5, 8);

		if($mrt_id == 0){

			$q_benefitsHMOCount = "SELECT COUNT(*) FROM masterfile_ratetype WHERE Ucase(mrt_particular)='$mrt_particularTemp'"; 
			$r_benefitsHMOCount = mysqli_query($conhris,$q_benefitsHMOCount) or die(mysql_error());
			$d_benefitsHMOCount = mysqli_fetch_row($r_benefitsHMOCount);

			if($d_benefitsHMOCount[0] == 0){

				$q_benefitsHMO 	= "INSERT INTO masterfile_ratetype VALUES(null,'$mrt_serial','$mrt_particular','$mrt_status',
								'$mrt_createdBy','$mrt_createdAt','$mrt_modifiedBy','$mrt_modifiedAt')";
				$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_benefitsHMO  	= "UPDATE masterfile_ratetype SET mrt_particular='$mrt_particular', mrt_status='$mrt_status', 
							mrt_modifiedBy='$mrt_modifiedBy', mrt_modifiedAt='$mrt_modifiedAt' WHERE mrt_id='$mrt_id'";
			$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewRateTypeModalConfirmationRemoveEvent'){

		$mrt_id 	= $_POST["mrt_id"];
		$q_remove 	= "DELETE FROM masterfile_ratetype WHERE mrt_id='$mrt_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>