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
	$mtkh_createdBy 	= $_SESSION['hris_EmpID'];
	$mtkh_createdAt 	= date('Y/m/d H:i:s');
	$mtkh_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mtkh_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idHolidaylist'){

		$idSearchHoliday 	= htmlspecialchars($_POST["idSearchHoliday"], ENT_QUOTES);

		$qholidays 	= "SELECT * FROM masterfile_timekeepingholidays WHERE (mtkh_particular LIKE '%".$idSearchHoliday."%') 
						order by mtkh_id desc";
		$rholidays 	= mysqli_query($conhris,$qholidays) or die(mysql_error());
		$dholidays	= mysqli_num_rows($rholidays);
		if($dholidays > 0 ){
			while($dholidays = mysqli_fetch_assoc($rholidays)) {

				$mtkh_id 		= $dholidays['mtkh_id'];
				$mtkh_serial 	= $dholidays['mtkh_serial'];
				$mtkh_type 		= $dholidays['mtkh_type'];
				$mtkh_particular = htmlspecialchars_decode($dholidays['mtkh_particular'], ENT_QUOTES);
				$mtkh_status 	= $dholidays['mtkh_status'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM timekeepingholidays WHERE tkh_mtkh_id='$mtkh_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mtkh_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mtkh_status === "active"){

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
                                <a href="#'.$mtkh_id.'" 
                                	id="idEmployee*+*+*'.$mtkh_id.'*+*+*'.$mtkh_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mtkh_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.ucwords($mtkh_type).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mtkh_id.'*+*+*'.
			                            $mtkh_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtkh_status.'*+*+*'.
			                            $mtkh_type.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mtkh_id.'*+*+*'.
			                            $mtkh_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtkh_status.'*+*+*'.
			                            $mtkh_type.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mtkh_id.'*+*+*'.
			                            $mtkh_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mtkh_status.'*+*+*'.
			                            $mtkh_type.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchHoliday.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewHolidayModalConfirmationEvent'){

		$mtkh_id 			= $_POST["mtkh_id"];
		$mtkh_particular 	= htmlspecialchars($_POST["mtkh_particular"], ENT_QUOTES);
		$mtkh_status 		= $_POST["mtkh_status"];
		$mtkh_type 			= $_POST["mtkh_type"];
		$mtkh_particularTemp = strtoupper(htmlspecialchars($_POST["mtkh_particular"], ENT_QUOTES));
		$mtkh_serial 		= 'mtkh'.substr(uniqid(), 5, 8);

		if($mtkh_id == 0){

			$qholidaysCount = "SELECT COUNT(*) FROM masterfile_timekeepingholidays WHERE Ucase(mtkh_particular)='$mtkh_particularTemp'"; 
			$rholidaysCount = mysqli_query($conhris,$qholidaysCount) or die(mysql_error());
			$dholidaysCount = mysqli_fetch_row($rholidaysCount);

			if($dholidaysCount[0] == 0){

				$qholidays 	= "INSERT INTO masterfile_timekeepingholidays VALUES(null,'$mtkh_serial','$mtkh_particular','$mtkh_type',
							'$mtkh_status','$mtkh_createdBy','$mtkh_createdAt','$mtkh_modifiedBy','$mtkh_modifiedAt')";
				$rholidays 	= mysqli_query($conhris,$qholidays) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$qholidays  = "UPDATE masterfile_timekeepingholidays SET mtkh_particular='$mtkh_particular', mtkh_type='$mtkh_type', 
						mtkh_status='$mtkh_status', mtkh_modifiedBy='$mtkh_modifiedBy', mtkh_modifiedAt='$mtkh_modifiedAt' 
						WHERE mtkh_id='$mtkh_id'";
			$rholidays 	= mysqli_query($conhris,$qholidays) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewHolidayModalConfirmationRemoveEvent'){

		$mtkh_id 		= $_POST["mtkh_id"];
		$q_remove 	= "DELETE FROM masterfile_timekeepingholidays WHERE mtkh_id='$mtkh_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>