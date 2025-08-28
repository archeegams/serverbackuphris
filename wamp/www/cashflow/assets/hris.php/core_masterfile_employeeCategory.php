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
	$mec_createdBy 	= $_SESSION['hris_EmpID'];
	$mec_createdAt 	= date('Y/m/d H:i:s');
	$mec_modifiedBy = $_SESSION['hris_EmpID'];
	$mec_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idEmpCategorylist'){

		$idSearchEmpCategory 	= $_POST['idSearchEmpCategory'];

		$q_EmpCategory 	= "SELECT * FROM masterfile_employeecategory WHERE (mec_particular LIKE '%".$idSearchEmpCategory."%') 
						order by mec_status asc, mec_particular asc";
		$r_EmpCategory 	= mysqli_query($mgcservice,$q_EmpCategory) or die(mysql_error());
		$d_EmpCategory	= mysqli_num_rows($r_EmpCategory);
		if($d_EmpCategory > 0 ){
			while($d_EmpCategory = mysqli_fetch_assoc($r_EmpCategory)) {

				$mec_id 		= $d_EmpCategory['mec_id'];
				$mec_serial 	= $d_EmpCategory['mec_serial'];
				$mec_particular = $d_EmpCategory['mec_particular'];
				$mec_status 	= $d_EmpCategory['mec_status'];
				$mec_modifiedBy = $d_EmpCategory['mec_modifiedBy'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mec_modifiedBy'";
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

				$q_rcount = "SELECT COUNT(*) FROM masterfile_employeecategory WHERE mec_id='$mec_id'"; 
				$r_rcount = mysqli_query($mgcservice,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mec_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mec_status === "active"){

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
                                <a href="#'.$mec_id.'" 
                                	id="idEmployee*+*+*'.$mec_id.'*+*+*'.$mec_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mec_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mec_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mec_id.'*+*+*'.
			                            $mec_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mec_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mec_id.'*+*+*'.
			                            $mec_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mec_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mec_id.'*+*+*'.
			                            $mec_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mec_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchEmpCategory.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewEmpCategoryModalConfirmationEvent'){

		$mec_id 			= $_POST["mec_id"];
		$mec_particular 	= $_POST["mec_particular"];
		$mec_status 		= $_POST["mec_status"];
		$mec_particularTemp = strtoupper($_POST["mec_particular"]);
		$mec_serial 		= 'mec'.substr(uniqid(), 5, 8);

		if($mec_id == 0){

			$q_EmpCategoryCount = "SELECT COUNT(*) FROM masterfile_employeecategory WHERE Ucase(mec_particular)='$mec_particularTemp'"; 
			$r_EmpCategoryCount = mysqli_query($mgcservice,$q_EmpCategoryCount) or die(mysql_error());
			$d_EmpCategoryCount = mysqli_fetch_row($r_EmpCategoryCount);

			if($d_EmpCategoryCount[0] == 0){

				$q_EmpCategory 	= "INSERT INTO masterfile_employeecategory VALUES(null,'$mec_serial','$mec_particular','$mec_status',
								'$mec_createdBy','$mec_createdAt','$mec_modifiedBy','$mec_modifiedAt')";
				$r_EmpCategory 	= mysqli_query($mgcservice,$q_EmpCategory) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_EmpCategory  	= "UPDATE masterfile_employeecategory SET mec_particular='$mec_particular', mec_status='$mec_status', 
							mec_modifiedBy='$mec_modifiedBy', mec_modifiedAt='$mec_modifiedAt' WHERE mec_id='$mec_id'";
			$r_EmpCategory 	= mysqli_query($mgcservice,$q_EmpCategory) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewEmpCategoryModalConfirmationRemoveEvent'){

		$mec_id 		= $_POST["mec_id"];
		$q_remove 	= "DELETE FROM masterfile_employeecategory WHERE mec_id='$mec_id'";
		$r_remove 	= mysqli_query($mgcservice,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>