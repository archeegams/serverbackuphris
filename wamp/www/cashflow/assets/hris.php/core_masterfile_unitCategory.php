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
	$muc_createdBy 	= $_SESSION['hris_EmpID'];
	$muc_createdAt 	= date('Y/m/d H:i:s');
	$muc_modifiedBy = $_SESSION['hris_EmpID'];
	$muc_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idUnitCategorylist'){

		$idSearchUnitCategory 	= $_POST['idSearchUnitCategory'];

		$q_unitCategory = "SELECT * FROM masterfile_unitcategory WHERE (muc_particular LIKE '%".$idSearchUnitCategory."%') 
						order by muc_status asc, muc_particular asc";
		$r_unitCategory = mysqli_query($mgcservice,$q_unitCategory) or die(mysql_error());
		$d_unitCategory	= mysqli_num_rows($r_unitCategory);
		if($d_unitCategory > 0 ){
			while($d_unitCategory = mysqli_fetch_assoc($r_unitCategory)) {

				$muc_id 		= $d_unitCategory['muc_id'];
				$muc_serial 	= $d_unitCategory['muc_serial'];
				$muc_particular = $d_unitCategory['muc_particular'];
				$muc_status 	= $d_unitCategory['muc_status'];
				$muc_modifiedBy = $d_unitCategory['muc_modifiedBy'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$muc_modifiedBy'";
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
				
				$q_rcount = "SELECT COUNT(*) FROM masterfile_unitcategory WHERE muc_id='$muc_id'"; 
				$r_rcount = mysqli_query($mgcservice,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($muc_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($muc_status === "active"){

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
                                <a href="#'.$muc_id.'" 
                                	id="idEmployee*+*+*'.$muc_id.'*+*+*'.$muc_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$muc_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($muc_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $muc_id.'*+*+*'.
			                            $muc_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $muc_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $muc_id.'*+*+*'.
			                            $muc_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $muc_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $muc_id.'*+*+*'.
			                            $muc_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $muc_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchUnitCategory.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewUnitCategoryModalConfirmationEvent'){

		$muc_id 			= $_POST["muc_id"];
		$muc_particular 	= $_POST["muc_particular"];
		$muc_status 		= $_POST["muc_status"];
		$muc_particularTemp = strtoupper($_POST["muc_particular"]);
		$muc_serial 		= 'muc'.substr(uniqid(), 5, 8);

		if($muc_id == 0){

			$q_unitCategoryCount = "SELECT COUNT(*) FROM masterfile_unitcategory WHERE Ucase(muc_particular)='$muc_particularTemp'"; 
			$r_unitCategoryCount = mysqli_query($mgcservice,$q_unitCategoryCount) or die(mysql_error());
			$d_unitCategoryCount = mysqli_fetch_row($r_unitCategoryCount);

			if($d_unitCategoryCount[0] == 0){

				$q_unitCategory 	= "INSERT INTO masterfile_unitcategory VALUES(null,'$muc_serial','$muc_particular','$muc_status',
								'$muc_createdBy','$muc_createdAt','$muc_modifiedBy','$muc_modifiedAt')";
				$r_unitCategory 	= mysqli_query($mgcservice,$q_unitCategory) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_unitCategory  	= "UPDATE masterfile_unitcategory SET muc_particular='$muc_particular', muc_status='$muc_status', 
							muc_modifiedBy='$muc_modifiedBy', muc_modifiedAt='$muc_modifiedAt' WHERE muc_id='$muc_id'";
			$r_unitCategory 	= mysqli_query($mgcservice,$q_unitCategory) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewUnitCategoryModalConfirmationRemoveEvent'){

		$muc_id 		= $_POST["muc_id"];
		$q_remove 	= "DELETE FROM masterfile_unitcategory WHERE muc_id='$muc_id'";
		$r_remove 	= mysqli_query($mgcservice,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>