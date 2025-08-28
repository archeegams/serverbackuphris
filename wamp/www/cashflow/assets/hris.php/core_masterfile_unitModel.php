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
	$mum_createdBy 	= $_SESSION['hris_EmpID'];
	$mum_createdAt 	= date('Y/m/d H:i:s');
	$mum_modifiedBy = $_SESSION['hris_EmpID'];
	$mum_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idUnitModellist'){

		$idSearchUnitModel 	= htmlspecialchars($_POST["idSearchUnitModel"], ENT_QUOTES);

		$q_unitModel 	= "SELECT * FROM masterfile_unitmodel WHERE mum_particular LIKE '%".$idSearchUnitModel."%' order by mum_id desc limit 0,30";
		$r_unitModel 	= mysqli_query($mgcservice,$q_unitModel) or die(mysql_error());
		$d_unitModel	= mysqli_num_rows($r_unitModel);
		if($d_unitModel > 0 ){
			while($d_unitModel = mysqli_fetch_assoc($r_unitModel)) {

				$mum_id 		= $d_unitModel['mum_id'];
				$mum_serial 	= strtoupper($d_unitModel['mum_serial']);
				$mum_mucID 		= $d_unitModel['mum_mucID'];
				$mum_mubID 		= $d_unitModel['mum_mubID'];
				$mum_particular = htmlspecialchars_decode($d_unitModel['mum_particular'], ENT_QUOTES);
				$mum_status 	= $d_unitModel['mum_status'];
				$mum_createdBy 	= $d_unitModel['mum_createdBy'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mum_createdBy'";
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

				$q_unitCategory = "SELECT * FROM masterfile_unitcategory WHERE muc_id='$mum_mucID'";
				$r_unitCategory = mysqli_query($mgcservice,$q_unitCategory) or die(mysql_error());
				$d_unitCategory = mysqli_num_rows($r_unitCategory);
				if($d_unitCategory > 0 ){
					while($d_unitCategory = mysqli_fetch_assoc($r_unitCategory)) {
						$muc_particular = $d_unitCategory['muc_particular'];
					}
				}else{
					$muc_particular = "Error";
				}

				$q_unitBrand = "SELECT * FROM masterfile_unitbrand WHERE mub_id='$mum_mubID'";
				$r_unitBrand = mysqli_query($mgcservice,$q_unitBrand) or die(mysql_error());
				$d_unitBrand = mysqli_num_rows($r_unitBrand);
				if($d_unitBrand > 0 ){
					while($d_unitBrand = mysqli_fetch_assoc($r_unitBrand)) {
						$mub_particular = $d_unitBrand['mub_particular'];
					}
				}else{
					$mub_particular = "Error";
				}

				$q_rcount = "SELECT COUNT(*) FROM masterfile_unitmodel WHERE mum_id='$mum_id'"; 
				$r_rcount = mysqli_query($mgcservice,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mum_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mum_status === "active"){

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
                                <a href="#'.$mum_id.'" 
                                	id="idEmployee*+*+*'.$mum_id.'*+*+*'.$mum_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mum_particular.' • '.$mub_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.$mum_serial.', '.$muc_particular.'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mum_id.'*+*+*'.
			                            $mum_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mum_status.'*+*+*'.
			                            strtoupper($mub_particular).'*+*+*'.
			                            strtoupper($muc_particular).'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mum_id.'*+*+*'.
			                            $mum_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mum_status.'*+*+*'.
			                            strtoupper($mub_particular).'*+*+*'.
			                            strtoupper($muc_particular).'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mum_id.'*+*+*'.
			                            $mum_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mum_status.'*+*+*'.
			                            strtoupper($mub_particular).'*+*+*'.
			                            strtoupper($muc_particular).'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchUnitModel.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewUnitModelModalConfirmationEvent'){

		$mum_id 			= $_POST["mum_id"];
		$mum_particular 	= htmlspecialchars($_POST["mum_particular"], ENT_QUOTES);
		$mum_status 		= $_POST["mum_status"];
		$mum_mubID 			= $_POST["mum_mubID"];
		$mum_mucID 			= $_POST["mum_mucID"];
		$mum_particularTemp = strtoupper(htmlspecialchars($_POST["mum_particular"], ENT_QUOTES));
		$mum_serial 		= 'mum'.substr(uniqid(), 5, 8);

		if($mum_id == 0){

			$q_unitModelCount = "SELECT COUNT(*) FROM masterfile_unitmodel WHERE Ucase(mum_particular)='$mum_particularTemp'"; 
			$r_unitModelCount = mysqli_query($mgcservice,$q_unitModelCount) or die(mysql_error());
			$d_unitModelCount = mysqli_fetch_row($r_unitModelCount);

			if($d_unitModelCount[0] == 0){

				$q_unitModel 	= "INSERT INTO masterfile_unitmodel VALUES(null,'$mum_serial','$mum_mucID','$mum_mubID','$mum_particular',
								'$mum_status','$mum_createdBy','$mum_createdAt','$mum_modifiedBy','$mum_modifiedAt')";
				$r_unitModel 	= mysqli_query($mgcservice,$q_unitModel) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_unitModel  	= "UPDATE masterfile_unitmodel SET mum_particular='$mum_particular', mum_mubID='$mum_mubID', mum_mucID='$mum_mucID', 
							mum_status='$mum_status', mum_modifiedBy='$mum_modifiedBy', mum_modifiedAt='$mum_modifiedAt' 
							WHERE mum_id='$mum_id'";
			$r_unitModel 	= mysqli_query($mgcservice,$q_unitModel) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewUnitModelModalConfirmationRemoveEvent'){

		$mum_id 		= $_POST["mum_id"];
		$q_remove 	= "DELETE FROM masterfile_unitmodel WHERE mum_id='$mum_id'";
		$r_remove 	= mysqli_query($mgcservice,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>