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
	$atype_createdBy 	= $_SESSION['hris_EmpID'];
	$atype_createdAt 	= date('Y/m/d H:i:s');
	$atype_modifiedBy 	= $_SESSION['hris_EmpID'];
	$atype_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idApplicationTypelist'){

		$idSearchApplicationType 	= $_POST['idSearchApplicationType'];

		$q_appType 	= "SELECT * FROM applicanttype WHERE (atype_particular LIKE '%".$idSearchApplicationType."%') 
					order by atype_status asc, atype_particular asc";
		$r_appType 	= mysqli_query($conhris,$q_appType) or die(mysql_error());
		$d_appType	= mysqli_num_rows($r_appType);
		if($d_appType > 0 ){
			while($d_appType = mysqli_fetch_assoc($r_appType)) {

				$atype_id 			= $d_appType['atype_id'];
				$atype_serial 		= $d_appType['atype_serial'];
				$atype_particular 	= $d_appType['atype_particular'];
				$atype_status 		= $d_appType['atype_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM applicant WHERE app_atypeID='$atype_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($atype_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($atype_status === "active"){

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
                                <a href="#'.$atype_id.'" 
                                	id="idEmployee*+*+*'.$atype_id.'*+*+*'.$atype_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$atype_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($atype_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $atype_id.'*+*+*'.
			                            $atype_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $atype_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $atype_id.'*+*+*'.
			                            $atype_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $atype_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $atype_id.'*+*+*'.
			                            $atype_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $atype_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchApplicationType.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewApplicationTypeModalConfirmationEvent'){

		$atype_id 			= $_POST["atype_id"];
		$atype_particular 	= $_POST["atype_particular"];
		$atype_status 		= $_POST["atype_status"];
		$atype_particularTemp = strtoupper($_POST["atype_particular"]);
		$atype_serial 		= 'appr'.substr(uniqid(), 5, 8);

		if($atype_id == 0){

			$q_appTypeCount = "SELECT COUNT(*) FROM applicanttype WHERE Ucase(atype_particular)='$atype_particularTemp'"; 
			$r_appTypeCount = mysqli_query($conhris,$q_appTypeCount) or die(mysql_error());
			$d_appTypeCount = mysqli_fetch_row($r_appTypeCount);

			if($d_appTypeCount[0] == 0){

				$q_appType 	= "INSERT INTO applicanttype VALUES(null,'$atype_serial','$atype_particular','$atype_status',
								'$atype_createdBy','$atype_createdAt','$atype_modifiedBy','$atype_modifiedAt')";
				$r_appType 	= mysqli_query($conhris,$q_appType) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_appType  	= "UPDATE applicanttype SET atype_particular='$atype_particular', atype_status='$atype_status', 
							atype_modifiedBy='$atype_modifiedBy', atype_modifiedAt='$atype_modifiedAt' WHERE atype_id='$atype_id'";
			$r_appType 	= mysqli_query($conhris,$q_appType) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewApplicationTypeModalConfirmationRemoveEvent'){

		$atype_id 		= $_POST["atype_id"];
		$q_remove 	= "DELETE FROM applicanttype WHERE atype_id='$atype_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>