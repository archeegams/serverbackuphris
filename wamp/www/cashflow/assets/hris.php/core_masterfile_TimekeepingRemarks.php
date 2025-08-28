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
	$mtkr_createdBy 	= $_SESSION['hris_EmpID'];
	$mtkr_createdAt 	= date('Y/m/d H:i:s');
	$mtkr_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mtkr_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idRemarkslist'){

		$idSearchRemarks 	= $_POST['idSearchRemarks'];

		$q_tRemarks = "SELECT * FROM masterfile_timekeepingremarks WHERE (mtkr_particular LIKE '%".$idSearchRemarks."%') 
					order by mtkr_status asc, mtkr_particular asc";
		$r_tRemarks = mysqli_query($conhris,$q_tRemarks) or die(mysql_error());
		$d_tRemarks	= mysqli_num_rows($r_tRemarks);
		if($d_tRemarks > 0 ){
			while($d_tRemarks = mysqli_fetch_assoc($r_tRemarks)) {

				$mtkr_id 			= $d_tRemarks['mtkr_id'];
				$mtkr_serial 		= $d_tRemarks['mtkr_serial'];
				$mtkr_particular 	= $d_tRemarks['mtkr_particular'];
				$mtkr_status 		= $d_tRemarks['mtkr_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_mdepID='$mtkr_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mtkr_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mtkr_status === "active"){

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
                                <a href="#'.$mtkr_id.'" 
                                	id="idEmployee*+*+*'.$mtkr_id.'*+*+*'.$mtkr_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mtkr_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mtkr_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mtkr_id.'*+*+*'.
			                            $mtkr_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtkr_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mtkr_id.'*+*+*'.
			                            $mtkr_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtkr_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mtkr_id.'*+*+*'.
			                            $mtkr_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtkr_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchRemarks.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewRemarksModalConfirmationEvent'){

		$mtkr_id 				= $_POST["mtkr_id"];
		$mtkr_particular 		= $_POST["mtkr_particular"];
		$mtkr_status 			= $_POST["mtkr_status"];
		$mtkr_particularTemp 	= strtoupper($_POST["mtkr_particular"]);
		$mtkr_serial 			= 'mtkr'.substr(uniqid(), 5, 8);

		if($mtkr_id == 0){

			$q_tRemarksCount = "SELECT COUNT(*) FROM masterfile_timekeepingremarks WHERE Ucase(mtkr_particular)='$mtkr_particularTemp'"; 
			$r_tRemarksCount = mysqli_query($conhris,$q_tRemarksCount) or die(mysql_error());
			$d_tRemarksCount = mysqli_fetch_row($r_tRemarksCount);

			if($d_tRemarksCount[0] == 0){

				$q_tRemarks 	= "INSERT INTO masterfile_timekeepingremarks VALUES(null,'$mtkr_serial','$mtkr_particular','$mtkr_status',
								'$mtkr_createdBy','$mtkr_createdAt','$mtkr_modifiedBy','$mtkr_modifiedAt')";
				$r_tRemarks 	= mysqli_query($conhris,$q_tRemarks) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_tRemarks  	= "UPDATE masterfile_timekeepingremarks SET mtkr_particular='$mtkr_particular', mtkr_status='$mtkr_status', 
							mtkr_modifiedBy='$mtkr_modifiedBy', mtkr_modifiedAt='$mtkr_modifiedAt' WHERE mtkr_id='$mtkr_id'";
			$r_tRemarks 	= mysqli_query($conhris,$q_tRemarks) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewRemarksModalConfirmationRemoveEvent'){

		$mtkr_id 		= $_POST["mtkr_id"];
		$q_remove 	= "DELETE FROM masterfile_timekeepingremarks WHERE mtkr_id='$mtkr_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>