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
	$mjc_createdBy 	= $_SESSION['hris_EmpID'];
	$mjc_createdAt 	= date('Y/m/d H:i:s');
	$mjc_modifiedBy = $_SESSION['hris_EmpID'];
	$mjc_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idjoCategorylist'){

		$idSearchjoCategory 	= $_POST['idSearchjoCategory'];

		$q_joCategory 	= "SELECT * FROM masterfile_jobordercategory WHERE (mjc_particular LIKE '%".$idSearchjoCategory."%') 
						order by mjc_status asc, mjc_particular asc";
		$r_joCategory 	= mysqli_query($mgcservice,$q_joCategory) or die(mysql_error());
		$d_joCategory	= mysqli_num_rows($r_joCategory);
		if($d_joCategory > 0 ){
			while($d_joCategory = mysqli_fetch_assoc($r_joCategory)) {

				$mjc_id 		= $d_joCategory['mjc_id'];
				$mjc_serial 	= $d_joCategory['mjc_serial'];
				$mjc_particular = $d_joCategory['mjc_particular'];
				$mjc_status 	= $d_joCategory['mjc_status'];
				$mjc_modifiedBy = $d_joCategory['mjc_modifiedBy'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mjc_modifiedBy'";
				$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$EmpName 		= "Error";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				$q_rcount = "SELECT COUNT(*) FROM masterfile_jobordercategory WHERE mjc_id='$mjc_id'"; 
				$r_rcount = mysqli_query($mgcservice,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mjc_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mjc_status === "active"){

	            	$bgcolor 	= "success";
	            }

				echo '
				
					<li class="list-group-item list-group-item-'.$bgcolor.'">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
						            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
						                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
						            </div>
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mjc_id.'" 
                                	id="idEmployee*+*+*'.$mjc_id.'*+*+*'.$mjc_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mjc_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mjc_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mjc_id.'*+*+*'.
			                            $mjc_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mjc_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mjc_id.'*+*+*'.
			                            $mjc_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mjc_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mjc_id.'*+*+*'.
			                            $mjc_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mjc_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchjoCategory.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewjoCategoryModalConfirmationEvent'){

		$mjc_id 			= $_POST["mjc_id"];
		$mjc_particular 	= $_POST["mjc_particular"];
		$mjc_status 		= $_POST["mjc_status"];
		$mjc_particularTemp = strtoupper($_POST["mjc_particular"]);
		$mjc_serial 		= 'mjc'.substr(uniqid(), 5, 8);

		if($mjc_id == 0){

			$q_joCategoryCount = "SELECT COUNT(*) FROM masterfile_jobordercategory WHERE Ucase(mjc_particular)='$mjc_particularTemp'"; 
			$r_joCategoryCount = mysqli_query($mgcservice,$q_joCategoryCount) or die(mysql_error());
			$d_joCategoryCount = mysqli_fetch_row($r_joCategoryCount);

			if($d_joCategoryCount[0] == 0){

				$q_joCategory 	= "INSERT INTO masterfile_jobordercategory VALUES(null,'$mjc_serial','$mjc_particular','$mjc_status',
								'$mjc_createdBy','$mjc_createdAt','$mjc_modifiedBy','$mjc_modifiedAt')";
				$r_joCategory 	= mysqli_query($mgcservice,$q_joCategory) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_joCategory  	= "UPDATE masterfile_jobordercategory SET mjc_particular='$mjc_particular', mjc_status='$mjc_status', 
							mjc_modifiedBy='$mjc_modifiedBy', mjc_modifiedAt='$mjc_modifiedAt' WHERE mjc_id='$mjc_id'";
			$r_joCategory 	= mysqli_query($mgcservice,$q_joCategory) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewjoCategoryModalConfirmationRemoveEvent'){

		$mjc_id 		= $_POST["mjc_id"];
		$q_remove 	= "DELETE FROM masterfile_jobordercategory WHERE mjc_id='$mjc_id'";
		$r_remove 	= mysqli_query($mgcservice,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>