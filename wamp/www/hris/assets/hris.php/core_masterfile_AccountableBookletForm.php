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
	$ma_createdBy 	= $_SESSION['hris_EmpID'];
	$ma_createdAt 	= date('Y/m/d H:i:s');
	$ma_modifiedBy = $_SESSION['hris_EmpID'];
	$ma_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idBookletFormlist'){

		$idSearchBookletForm 	= $_POST['idSearchBookletForm'];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_accountableform WHERE (ma_particular LIKE '%".$idSearchBookletForm."%') 
					order by ma_id desc limit 0,20"; 
		$r_counter 	= mysqli_query($conaccountform,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "225";
		}else if($counter <= 10){
			$height = $counter * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_accountableForm 	= "SELECT * FROM masterfile_accountableform WHERE (ma_particular LIKE '%".$idSearchBookletForm."%') 
								order by ma_id desc limit 0,20";
			$r_accountableForm 	= mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());
			$d_accountableForm	= mysqli_num_rows($r_accountableForm);
			if($d_accountableForm > 0 ){
				while($d_accountableForm = mysqli_fetch_assoc($r_accountableForm)) {

					$ma_id 			= $d_accountableForm['ma_id'];
					$ma_serial 		= $d_accountableForm['ma_serial'];
					$ma_code 		= $d_accountableForm['ma_code'];
					$ma_particular 	= $d_accountableForm['ma_particular'];
					$ma_status 		= $d_accountableForm['ma_status'];
					$ma_category 	= $d_accountableForm['ma_category'];
					$ma_createdBy 	= $d_accountableForm['ma_createdBy'];

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$ma_createdBy'";
					$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							if($d_employee['MName'] === ""){
								$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$employeeName 	= str_replace("-", " - ", $employeeName);
						    $employeeName 	= ucwords(strtolower($employeeName));
						    $EmpName 		= str_replace(" - ", "-", $employeeName);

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

					$q_rcount = "SELECT COUNT(*) FROM seriesnumber WHERE sn_maID='$ma_id'"; 
					$r_rcount = mysqli_query($conaccountform,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

					if($ma_category === "repeat"){

						$bgcolor 	= "primary";
						if($ma_status === "inactive"){
			            	$bgcolor 	= "danger";
			            }

					}else if($ma_category === "original"){

						$bgcolor 	= "success";
						if($ma_status === "inactive"){
			            	$bgcolor 	= "danger";
			            }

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
	                                <a href="#'.$ma_id.'" 
	                                	id="idEmployee*+*+*'.$ma_id.'*+*+*'.$ma_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.strtoupper($ma_particular).'</p>
	                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.strtoupper($ma_serial).' • '.$ma_code.'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $ma_id.'*+*+*'.
					                            $ma_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $ma_status.'*+*+*'.
					                            $ma_code.'*+*+*'.
					                            $ma_category.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $ma_id.'*+*+*'.
					                            $ma_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $ma_status.'*+*+*'.
					                            $ma_code.'*+*+*'.
					                            $ma_category.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $ma_id.'*+*+*'.
					                            $ma_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $ma_status.'*+*+*'.
					                            $ma_code.'*+*+*'.
					                            $ma_category.'">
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
	                                        <p class="text-muted mb-0">We did not find any '.$idSearchBookletForm.' in the List.</p>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

				';

			}

	}

	if($master_key === 'idNewBookletFormModalConfirmationEvent'){

		$ma_id 				= $_POST["ma_id"];
		$ma_code 			= strtoupper($_POST["ma_code"]);
		$ma_particular 		= $_POST["ma_particular"];
		$ma_status 			= $_POST["ma_status"];
		$ma_category 		= $_POST["ma_category"];
		$ma_particularTemp 	= strtoupper($_POST["ma_particular"]);
		$ma_serial 			= 'ma'.substr(uniqid(), 5, 8);

		if($ma_id == 0){

			$q_accountableFormCount = "SELECT COUNT(*) FROM masterfile_accountableform WHERE Ucase(ma_particular)='$ma_particularTemp'"; 
			$r_accountableFormCount = mysqli_query($conaccountform,$q_accountableFormCount) or die(mysql_error());
			$d_accountableFormCount = mysqli_fetch_row($r_accountableFormCount);

			if($d_accountableFormCount[0] == 0){

				$q_accountableForm 	= "INSERT INTO masterfile_accountableform VALUES(null,'$ma_serial','$ma_code','$ma_particular','$ma_category',
									'$ma_status','$ma_createdBy','$ma_createdAt','$ma_modifiedBy','$ma_modifiedAt')";
				$r_accountableForm 	= mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_accountableForm  = "UPDATE masterfile_accountableform SET ma_particular='$ma_particular', ma_code='$ma_code', ma_category='$ma_category', 
								ma_status='$ma_status', ma_modifiedBy='$ma_modifiedBy', ma_modifiedAt='$ma_modifiedAt' WHERE ma_id='$ma_id'";
			$r_accountableForm 	= mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewBookletFormModalConfirmationRemoveEvent'){

		$ma_id 		= $_POST["ma_id"];
		$q_remove 	= "DELETE FROM masterfile_accountableform WHERE ma_id='$ma_id'";
		$r_remove 	= mysqli_query($conaccountform,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>