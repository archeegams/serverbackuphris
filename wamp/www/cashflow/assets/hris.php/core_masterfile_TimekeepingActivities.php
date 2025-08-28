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
	$mtka_createdBy 	= $_SESSION['hris_EmpID'];
	$mtka_createdAt 	= date('Y/m/d H:i:s');
	$mtka_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mtka_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idActivitieslist'){

		$idSearchActivities 	= htmlspecialchars($_POST["idSearchActivities"], ENT_QUOTES);

		$q_activities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE (mtka_particular LIKE '%".$idSearchActivities."%') 
						order by mtka_id desc";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				$mtka_id 		= $d_activities['mtka_id'];
				$mtka_serial 	= $d_activities['mtka_serial'];
				$mtka_type 		= $d_activities['mtka_type'];
				$mtka_code 		= $d_activities['mtka_code'];
				$mtka_privileges 	= $d_activities['mtka_privileges'];
				$mtka_status 	= $d_activities['mtka_status'];
				$mtka_particular = htmlspecialchars_decode($d_activities['mtka_particular'], ENT_QUOTES);
				$mtka_status 	= $d_activities['mtka_status'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_mtkaID='$mtka_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mtka_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mtka_status === "active"){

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
                                <a href="#'.$mtka_id.'" 
                                	id="idEmployee*+*+*'.$mtka_id.'*+*+*'.$mtka_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mtka_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.ucwords($mtka_type).' • '.strtoupper($mtka_code).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mtka_id.'*+*+*'.
			                            $mtka_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtka_status.'*+*+*'.
			                            $mtka_type.'*+*+*'.
			                            $mtka_code.'*+*+*'.
			                            $mtka_privileges.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mtka_id.'*+*+*'.
			                            $mtka_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtka_status.'*+*+*'.
			                            $mtka_type.'*+*+*'.
			                            $mtka_code.'*+*+*'.
			                            $mtka_privileges.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mtka_id.'*+*+*'.
			                            $mtka_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtka_status.'*+*+*'.
			                            $mtka_type.'*+*+*'.
			                            $mtka_code.'*+*+*'.
			                            $mtka_privileges.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchActivities.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewActivitiesModalConfirmationEvent'){

		$mtka_id 			= $_POST["mtka_id"];
		$mtka_particular 	= htmlspecialchars($_POST["mtka_particular"], ENT_QUOTES);
		$mtka_status 		= $_POST["mtka_status"];
		$mtka_type 			= $_POST["mtka_type"];
		$mtka_particularTemp = strtoupper(htmlspecialchars($_POST["mtka_particular"], ENT_QUOTES));
		$mtka_serial 		= 'dep'.substr(uniqid(), 5, 8);
		$mtka_code 			= $_POST["mtka_code"];
		$mtka_privileges 	= $_POST["mtka_privileges"];

		if($mtka_id == 0){

			$q_activitiesCount = "SELECT COUNT(*) FROM masterfile_timekeepingactivities WHERE Ucase(mtka_particular)='$mtka_particularTemp'"; 
			$r_activitiesCount = mysqli_query($conhris,$q_activitiesCount) or die(mysql_error());
			$d_activitiesCount = mysqli_fetch_row($r_activitiesCount);

			if($d_activitiesCount[0] == 0){

				$q_activities 	= "INSERT INTO masterfile_timekeepingactivities VALUES(null,'$mtka_serial','$mtka_code','$mtka_particular',
								'$mtka_type','$mtka_privileges','$mtka_privileges','$mtka_status','$mtka_createdBy','$mtka_createdAt','$mtka_modifiedBy',
								'$mtka_modifiedAt')";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_activities  	= "UPDATE masterfile_timekeepingactivities SET mtka_particular='$mtka_particular', mtka_type='$mtka_type', 
							mtka_status='$mtka_status', mtka_code='$mtka_code', mtka_particular='$mtka_particular', 
							mtka_modifiedBy='$mtka_modifiedBy', mtka_modifiedAt='$mtka_modifiedAt' WHERE mtka_id='$mtka_id'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewActivitiesModalConfirmationRemoveEvent'){

		$mtka_id 	= $_POST["mtka_id"];
		$q_remove 	= "DELETE FROM masterfile_timekeepingactivities WHERE mtka_id='$mtka_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>