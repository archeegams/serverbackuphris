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
	$mfr_createdBy 	= $_SESSION['hris_EmpID'];
	$mfr_createdAt 	= date('Y/m/d H:i:s');
	$mfr_modifiedBy = $_SESSION['hris_EmpID'];
	$mfr_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idFamilyRelationlist'){

		$idSearchFamilyRelation 	= $_POST['idSearchFamilyRelation'];

		$q_famRelation 	= "SELECT * FROM masterfile_familyrelation WHERE (mfr_particular LIKE '%".$idSearchFamilyRelation."%') 
					order by mfr_status asc, mfr_particular asc";
		$r_famRelation 	= mysqli_query($conhris,$q_famRelation) or die(mysql_error());
		$d_famRelation	= mysqli_num_rows($r_famRelation);
		if($d_famRelation > 0 ){
			while($d_famRelation = mysqli_fetch_assoc($r_famRelation)) {

				$mfr_id 			= $d_famRelation['mfr_id'];
				$mfr_serial 		= $d_famRelation['mfr_serial'];
				$mfr_particular 	= $d_famRelation['mfr_particular'];
				$mfr_status 		= $d_famRelation['mfr_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentfamilytree WHERE empft_mfrID='$mfr_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mfr_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mfr_status === "active"){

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
                                <a href="#'.$mfr_id.'" 
                                	id="idEmployee*+*+*'.$mfr_id.'*+*+*'.$mfr_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mfr_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mfr_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mfr_id.'*+*+*'.
			                            $mfr_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mfr_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mfr_id.'*+*+*'.
			                            $mfr_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mfr_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mfr_id.'*+*+*'.
			                            $mfr_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mfr_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchFamilyRelation.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewFamilyRelationModalConfirmationEvent'){

		$mfr_id 			= $_POST["mfr_id"];
		$mfr_particular 	= $_POST["mfr_particular"];
		$mfr_status 		= $_POST["mfr_status"];
		$mfr_particularTemp = strtoupper($_POST["mfr_particular"]);
		$mfr_serial 		= 'mfr'.substr(uniqid(), 5, 8);

		if($mfr_id == 0){

			$q_famRelationCount = "SELECT COUNT(*) FROM masterfile_familyrelation WHERE Ucase(mfr_particular)='$mfr_particularTemp'"; 
			$r_famRelationCount = mysqli_query($conhris,$q_famRelationCount) or die(mysql_error());
			$d_famRelationCount = mysqli_fetch_row($r_famRelationCount);

			if($d_famRelationCount[0] == 0){

				$q_famRelation 	= "INSERT INTO masterfile_familyrelation VALUES(null,'$mfr_serial','$mfr_particular','$mfr_status',
								'$mfr_createdBy','$mfr_createdAt','$mfr_modifiedBy','$mfr_modifiedAt')";
				$r_famRelation 	= mysqli_query($conhris,$q_famRelation) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_famRelation  = "UPDATE masterfile_familyrelation SET mfr_particular='$mfr_particular', mfr_status='$mfr_status', 
							mfr_modifiedBy='$mfr_modifiedBy', mfr_modifiedAt='$mfr_modifiedAt' WHERE mfr_id='$mfr_id'";
			$r_famRelation 	= mysqli_query($conhris,$q_famRelation) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewFamilyRelationModalConfirmationRemoveEvent'){

		$mfr_id 		= $_POST["mfr_id"];
		$q_remove 	= "DELETE FROM masterfile_familyrelation WHERE mfr_id='$mfr_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>