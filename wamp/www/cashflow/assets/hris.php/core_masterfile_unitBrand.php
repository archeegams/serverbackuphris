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
	$mub_createdBy 	= $_SESSION['hris_EmpID'];
	$mub_createdAt 	= date('Y/m/d H:i:s');
	$mub_modifiedBy = $_SESSION['hris_EmpID'];
	$mub_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idUnitBrandlist'){

		$idSearchUnitBrand 	= $_POST['idSearchUnitBrand'];

		$q_unitBrand 	= "SELECT * FROM masterfile_unitbrand WHERE (mub_particular LIKE '%".$idSearchUnitBrand."%') 
						order by mub_status asc, mub_particular asc";
		$r_unitBrand 	= mysqli_query($mgcservice,$q_unitBrand) or die(mysql_error());
		$d_unitBrand	= mysqli_num_rows($r_unitBrand);
		if($d_unitBrand > 0 ){
			while($d_unitBrand = mysqli_fetch_assoc($r_unitBrand)) {

				$mub_id 		= $d_unitBrand['mub_id'];
				$mub_serial 	= $d_unitBrand['mub_serial'];
				$mub_particular = $d_unitBrand['mub_particular'];
				$mub_status 	= $d_unitBrand['mub_status'];
				$mub_createdBy = $d_unitBrand['mub_createdBy'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mub_createdBy'";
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
				
				$q_rcount = "SELECT COUNT(*) FROM masterfile_unitbrand WHERE mub_id='$mub_id'"; 
				$r_rcount = mysqli_query($mgcservice,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mub_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mub_status === "active"){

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
                                <a href="#'.$mub_id.'" 
                                	id="idEmployee*+*+*'.$mub_id.'*+*+*'.$mub_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mub_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mub_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mub_id.'*+*+*'.
			                            $mub_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mub_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mub_id.'*+*+*'.
			                            $mub_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mub_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mub_id.'*+*+*'.
			                            $mub_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mub_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchUnitBrand.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewUnitBrandModalConfirmationEvent'){

		$mub_id 			= $_POST["mub_id"];
		$mub_particular 	= $_POST["mub_particular"];
		$mub_status 		= $_POST["mub_status"];
		$mub_particularTemp = strtoupper($_POST["mub_particular"]);
		$mub_serial 		= 'mub'.substr(uniqid(), 5, 8);

		if($mub_id == 0){

			$q_unitBrandCount = "SELECT COUNT(*) FROM masterfile_unitbrand WHERE Ucase(mub_particular)='$mub_particularTemp'"; 
			$r_unitBrandCount = mysqli_query($mgcservice,$q_unitBrandCount) or die(mysql_error());
			$d_unitBrandCount = mysqli_fetch_row($r_unitBrandCount);

			if($d_unitBrandCount[0] == 0){

				$q_unitBrand 	= "INSERT INTO masterfile_unitbrand VALUES(null,'$mub_serial','$mub_particular','$mub_status',
								'$mub_createdBy','$mub_createdAt','$mub_modifiedBy','$mub_modifiedAt')";
				$r_unitBrand 	= mysqli_query($mgcservice,$q_unitBrand) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_unitBrand  	= "UPDATE masterfile_unitbrand SET mub_particular='$mub_particular', mub_status='$mub_status', 
							mub_modifiedBy='$mub_modifiedBy', mub_modifiedAt='$mub_modifiedAt' WHERE mub_id='$mub_id'";
			$r_unitBrand 	= mysqli_query($mgcservice,$q_unitBrand) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewUnitBrandModalConfirmationRemoveEvent'){

		$mub_id 		= $_POST["mub_id"];
		$q_remove 	= "DELETE FROM masterfile_unitbrand WHERE mub_id='$mub_id'";
		$r_remove 	= mysqli_query($mgcservice,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>