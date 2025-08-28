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
	$mcc_createdBy 	= $_SESSION['hris_EmpID'];
	$mcc_createdAt 	= date('Y/m/d H:i:s');
	$mcc_modifiedBy = $_SESSION['hris_EmpID'];
	$mcc_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idCertificateList'){

		$idSearchCertificate 	= $_POST['idSearchCertificate'];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_certificatecategory WHERE (mcc_particular LIKE '%".$idSearchCertificate."%') 
					order by mcc_status asc, mcc_particular asc"; 
		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "205";
		}else if($counter <= 10){
			$height = $counter * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_Certificate 	= "SELECT * FROM masterfile_certificatecategory WHERE (mcc_particular LIKE '%".$idSearchCertificate."%') 
							order by mcc_status asc, mcc_particular asc";
			$r_Certificate 	= mysqli_query($conhris,$q_Certificate) or die(mysql_error());
			$d_Certificate	= mysqli_num_rows($r_Certificate);
			if($d_Certificate > 0 ){
				while($d_Certificate = mysqli_fetch_assoc($r_Certificate)) {

					$mcc_id 		= $d_Certificate['mcc_id'];
					$mcc_serial 	= $d_Certificate['mcc_serial'];
					$mcc_particular = $d_Certificate['mcc_particular'];
					$mcc_status 	= $d_Certificate['mcc_status'];
					$mcc_createdBy 	= $d_Certificate['mcc_createdBy'];
					$mcc_initial 	= htmlspecialchars_decode($d_Certificate['mcc_initial'], ENT_QUOTES);
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mcc_createdBy'";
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
						$EmpName 		= "Admin";
						$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					}

					$q_rcount = "SELECT COUNT(*) FROM employmentcertificate WHERE coe_mccID='$mcc_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mcc_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mcc_status === "active"){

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
	                                <a href="#'.$mcc_id.'" 
	                                	id="idEmployee*+*+*'.$mcc_id.'*+*+*'.$mcc_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$mcc_particular.'</p>
	                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.strtoupper($mcc_serial).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mcc_id.'*+*+*'.
					                            $mcc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mcc_status.'*+*+*'.
					                            $mcc_initial.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mcc_id.'*+*+*'.
					                            $mcc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mcc_status.'*+*+*'.
					                            $mcc_initial.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mcc_id.'*+*+*'.
					                            $mcc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mcc_status.'*+*+*'.
					                            $mcc_initial.'">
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
	                                <div class="card-body text-center p-5">
		                                <div class="spinner-border text-success" role="status">
		                                    <span class="visually-hidden">Loading...</span>
		                                </div>
		                                <div class="mt-4">
		                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any data : <strong>'.$idSearchCertificate.'</strong> in the List.</p>
		                                </div>
		                            </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

				';

			}

		echo '
        		</ul>
        	</div>
        ';

	}

	if($master_key === 'idNewCertificateModalConfirmationEvent'){

		$mcc_id 				= $_POST["mcc_id"];
		$mcc_particular 		= $_POST["mcc_particular"];
		$mcc_status 			= $_POST["mcc_status"];
		$mcc_initial 			= htmlspecialchars($_POST["mcc_initial"], ENT_QUOTES);
		$mcc_particularTemp 	= strtoupper($_POST["mcc_particular"]);
		$mcc_serial 			= 'mcc'.substr(uniqid(), 5, 8);

		if($mcc_id == 0){

			$q_CertificateCount = "SELECT COUNT(*) FROM masterfile_certificatecategory WHERE Ucase(mcc_particular)='$mcc_particularTemp'"; 
			$r_CertificateCount = mysqli_query($conhris,$q_CertificateCount) or die(mysql_error());
			$d_CertificateCount = mysqli_fetch_row($r_CertificateCount);

			if($d_CertificateCount[0] == 0){

				$q_Certificate 	= "INSERT INTO masterfile_certificatecategory VALUES(null,'$mcc_serial','$mcc_particular','$mcc_initial',
								'$mcc_status','$mcc_createdBy','$mcc_createdAt','$mcc_modifiedBy','$mcc_modifiedAt')";
				$r_Certificate 	= mysqli_query($conhris,$q_Certificate) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_Certificate  = "UPDATE masterfile_certificatecategory SET mcc_particular='$mcc_particular', mcc_status='$mcc_status', 
							mcc_initial='$mcc_initial', mcc_modifiedBy='$mcc_modifiedBy', mcc_modifiedAt='$mcc_modifiedAt' WHERE mcc_id='$mcc_id'";
			$r_Certificate 	= mysqli_query($conhris,$q_Certificate) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewCertificateModalConfirmationRemoveEvent'){

		$mcc_id 		= $_POST["mcc_id"];
		$q_remove 	= "DELETE FROM masterfile_certificatecategory WHERE mcc_id='$mcc_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>