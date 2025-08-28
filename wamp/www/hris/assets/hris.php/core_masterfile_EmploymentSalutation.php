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
	$msal_createdBy 	= $_SESSION['hris_EmpID'];
	$msal_createdAt 	= date('Y/m/d H:i:s');
	$msal_modifiedBy = $_SESSION['hris_EmpID'];
	$msal_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idSalutationlist'){

		$idSearchSalutation 	= $_POST['idSearchSalutation'];

		$q_empSalutation 	= "SELECT * FROM masterfile_salutation WHERE (msal_particular LIKE '%".$idSearchSalutation."%') 
							order by msal_status asc, msal_particular asc";
		$r_empSalutation 	= mysqli_query($conhris,$q_empSalutation) or die(mysql_error());
		$d_empSalutation	= mysqli_num_rows($r_empSalutation);
		if($d_empSalutation > 0 ){
			while($d_empSalutation = mysqli_fetch_assoc($r_empSalutation)) {

				$msal_id 			= $d_empSalutation['msal_id'];
				$msal_serial 		= $d_empSalutation['msal_serial'];
				$msal_particular 	= $d_empSalutation['msal_particular'];
				$msal_status 		= $d_empSalutation['msal_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM masterfile_employee WHERE me_salutation='$msal_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($msal_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($msal_status === "active"){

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
                                <a href="#'.$msal_id.'" 
                                	id="idEmployee*+*+*'.$msal_id.'*+*+*'.$msal_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$msal_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($msal_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $msal_id.'*+*+*'.
			                            $msal_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $msal_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $msal_id.'*+*+*'.
			                            $msal_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $msal_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $msal_id.'*+*+*'.
			                            $msal_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $msal_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchSalutation.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewSalutationModalConfirmationEvent'){

		$msal_id 				= $_POST["msal_id"];
		$msal_particular 		= $_POST["msal_particular"];
		$msal_status 			= $_POST["msal_status"];
		$msal_particularTemp 	= strtoupper($_POST["msal_particular"]);
		$msal_serial 			= 'msal'.substr(uniqid(), 5, 8);

		if($msal_id == 0){

			$q_empSalutationCount = "SELECT COUNT(*) FROM masterfile_salutation WHERE Ucase(msal_particular)='$msal_particularTemp'"; 
			$r_empSalutationCount = mysqli_query($conhris,$q_empSalutationCount) or die(mysql_error());
			$d_empSalutationCount = mysqli_fetch_row($r_empSalutationCount);

			if($d_empSalutationCount[0] == 0){

				$q_empSalutation 	= "INSERT INTO masterfile_salutation VALUES(null,'$msal_serial','$msal_particular','$msal_status',
								'$msal_createdBy','$msal_createdAt','$msal_modifiedBy','$msal_modifiedAt')";
				$r_empSalutation 	= mysqli_query($conhris,$q_empSalutation) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_empSalutation  = "UPDATE masterfile_salutation SET msal_particular='$msal_particular', msal_status='$msal_status', 
							msal_modifiedBy='$msal_modifiedBy', msal_modifiedAt='$msal_modifiedAt' WHERE msal_id='$msal_id'";
			$r_empSalutation 	= mysqli_query($conhris,$q_empSalutation) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewSalutationModalConfirmationRemoveEvent'){

		$msal_id 		= $_POST["msal_id"];
		$q_remove 	= "DELETE FROM masterfile_salutation WHERE msal_id='$msal_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>