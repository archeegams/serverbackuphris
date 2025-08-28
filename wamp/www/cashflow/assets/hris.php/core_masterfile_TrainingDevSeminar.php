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
	$mtd_createdBy 	= $_SESSION['hris_EmpID'];
	$mtd_createdAt 	= date('Y/m/d H:i:s');
	$mtd_modifiedBy = $_SESSION['hris_EmpID'];
	$mtd_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idTrainingDevlist'){

		$idSearchTrainingDev 	= $_POST['idSearchTrainingDev'];

		$q_trainingDev 	= "SELECT * FROM masterfile_trainingdev WHERE (mtd_particular LIKE '%".$idSearchTrainingDev."%') 
					order by mtd_status asc, mtd_particular asc";
		$r_trainingDev 	= mysqli_query($conhris,$q_trainingDev) or die(mysql_error());
		$d_trainingDev	= mysqli_num_rows($r_trainingDev);
		if($d_trainingDev > 0 ){
			while($d_trainingDev = mysqli_fetch_assoc($r_trainingDev)) {

				$mtd_id 			= $d_trainingDev['mtd_id'];
				$mtd_serial 		= $d_trainingDev['mtd_serial'];
				$mtd_particular 	= $d_trainingDev['mtd_particular'];
				$mtd_status 		= $d_trainingDev['mtd_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmenttrainingdetails WHERE emptd_mtdID='$mtd_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mtd_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mtd_status === "active"){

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
                                <a href="#'.$mtd_id.'" 
                                	id="idEmployee*+*+*'.$mtd_id.'*+*+*'.$mtd_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mtd_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mtd_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mtd_id.'*+*+*'.
			                            $mtd_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtd_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mtd_id.'*+*+*'.
			                            $mtd_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtd_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mtd_id.'*+*+*'.
			                            $mtd_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtd_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchTrainingDev.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewTrainingDevModalConfirmationEvent'){

		$mtd_id 				= $_POST["mtd_id"];
		$mtd_particular 		= $_POST["mtd_particular"];
		$mtd_status 			= $_POST["mtd_status"];
		$mtd_particularTemp 	= strtoupper($_POST["mtd_particular"]);
		$mtd_serial 			= 'mtd'.substr(uniqid(), 5, 8);

		if($mtd_id == 0){

			$q_trainingDevCount = "SELECT COUNT(*) FROM masterfile_trainingdev WHERE Ucase(mtd_particular)='$mtd_particularTemp'"; 
			$r_trainingDevCount = mysqli_query($conhris,$q_trainingDevCount) or die(mysql_error());
			$d_trainingDevCount = mysqli_fetch_row($r_trainingDevCount);

			if($d_trainingDevCount[0] == 0){

				$q_trainingDev 	= "INSERT INTO masterfile_trainingdev VALUES(null,'$mtd_serial','$mtd_particular','$mtd_status',
								'$mtd_createdBy','$mtd_createdAt','$mtd_modifiedBy','$mtd_modifiedAt')";
				$r_trainingDev 	= mysqli_query($conhris,$q_trainingDev) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_trainingDev  = "UPDATE masterfile_trainingdev SET mtd_particular='$mtd_particular', mtd_status='$mtd_status', 
							mtd_modifiedBy='$mtd_modifiedBy', mtd_modifiedAt='$mtd_modifiedAt' WHERE mtd_id='$mtd_id'";
			$r_trainingDev 	= mysqli_query($conhris,$q_trainingDev) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewTrainingDevModalConfirmationRemoveEvent'){

		$mtd_id 		= $_POST["mtd_id"];
		$q_remove 	= "DELETE FROM masterfile_trainingdev WHERE mtd_id='$mtd_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>