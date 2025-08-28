<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mbn_createdBy 	= $_SESSION['hris_EmpID'];
	$mbn_createdAt 	= date('Y/m/d H:i:s');
	$mbn_modifiedBy = $_SESSION['hris_EmpID'];
	$mbn_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idbankNamelist'){

		$idSearchbankName 	= $_POST['idSearchbankName'];

		$q_count 	= "SELECT COUNT(*) FROM masterfile_bankname WHERE (mbn_particular LIKE '%".$idSearchbankName."%') 
					order by mbn_status asc, mbn_particular asc limit 0,30"; 
		$r_count 	= mysqli_query($confinance,$q_count) or die(mysql_error());
		$d_count 	= mysqli_fetch_row($r_count);
		$counter 	= $d_count[0];

		if($counter == 0){
			$height = "230";
		}else if($counter <= 8){
			$height = $counter * 58;
		}else{
			$height = "464";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_bankName = "SELECT * FROM masterfile_bankname WHERE (mbn_particular LIKE '%".$idSearchbankName."%') 
						order by mbn_status asc, mbn_particular asc limit 0,30";
			$r_bankName = mysqli_query($confinance,$q_bankName) or die(mysql_error());
			$d_bankName	= mysqli_num_rows($r_bankName);
			if($d_bankName > 0 ){
				while($d_bankName = mysqli_fetch_assoc($r_bankName)) {

					$mbn_id 			= $d_bankName['mbn_id'];
					$mbn_serial 		= $d_bankName['mbn_serial'];
					$mbn_abbreviation 	= $d_bankName['mbn_abbreviation'];
					$mbn_particular 	= $d_bankName['mbn_particular'];
					$mbn_status 		= $d_bankName['mbn_status'];
					$mbn_createdBy 		= $d_bankName['mbn_createdBy'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mbn_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM masterfile_bankname WHERE mbn_id='$mbn_id'"; 
					$r_rcount = mysqli_query($confinance,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mbn_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mbn_status === "active"){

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
	                                <a href="#'.$mbn_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mbn_id.'*+*+*'.
	                                	$mbn_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$mbn_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.
	                                	strtoupper($mbn_serial).' • '.$mbn_abbreviation.'
	                                </div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mbn_id.'*+*+*'.
					                            $mbn_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mbn_status.'*+*+*'.
					                            $mbn_abbreviation.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mbn_id.'*+*+*'.
					                            $mbn_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mbn_status.'*+*+*'.
					                            $mbn_abbreviation.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mbn_id.'*+*+*'.
					                            $mbn_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mbn_status.'*+*+*'.
					                            $mbn_abbreviation.'">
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
	                                        <p class="text-muted mb-0">We did not find any '.$idSearchbankName.' in the List.</p>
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

	if($master_key === 'idModelBankConfirmationEvent'){

		$mbn_id 				= $_POST["mbn_id"];
		$mbn_abbreviation 		= $_POST["mbn_abbreviation"];
		$mbn_particular 		= $_POST["mbn_particular"];
		$mbn_status 			= $_POST["mbn_status"];
		$mbn_abbreviationTemp 	= strtoupper($_POST["mbn_abbreviation"]);
		$mbn_particularTemp 	= strtoupper($_POST["mbn_particular"]);
		$mbn_serial 			= 'mbn'.substr(uniqid(), 5, 8);

		if($mbn_id == 0){

			$q_bankNameCount 	= "SELECT COUNT(*) FROM masterfile_bankname WHERE Ucase(mbn_particular)='$mbn_particularTemp' or 
								Ucase(mbn_abbreviation)='$mbn_abbreviationTemp'"; 
			$r_bankNameCount 	= mysqli_query($confinance,$q_bankNameCount) or die(mysql_error());
			$d_bankNameCount 	= mysqli_fetch_row($r_bankNameCount);

			if($d_bankNameCount[0] == 0){

				$q_bankName = "INSERT INTO masterfile_bankname VALUES(null,'$mbn_serial','$mbn_abbreviation','$mbn_particular','$mbn_status',
							'$mbn_createdBy','$mbn_createdAt','$mbn_modifiedBy','$mbn_modifiedAt')";
				$r_bankName = mysqli_query($confinance,$q_bankName) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_bankName = "UPDATE masterfile_bankname SET mbn_abbreviation='$mbn_abbreviation', mbn_particular='$mbn_particular', mbn_status='$mbn_status', 
						mbn_modifiedBy='$mbn_modifiedBy', mbn_modifiedAt='$mbn_modifiedAt' WHERE mbn_id='$mbn_id'";
			$r_bankName = mysqli_query($confinance,$q_bankName) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idModelBankConfirmationRemoveEvent'){

		$mbn_id 	= $_POST["mbn_id"];
		$q_remove 	= "DELETE FROM masterfile_bankname WHERE mbn_id='$mbn_id'";
		$r_remove 	= mysqli_query($confinance,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>