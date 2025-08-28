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
	$mbh_createdBy 	= $_SESSION['hris_EmpID'];
	$mbh_createdAt 	= date('Y/m/d H:i:s');
	$mbh_modifiedBy = $_SESSION['hris_EmpID'];
	$mbh_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idBenefitsHMOlist'){

		$idSearchBenefitsHMO 	= $_POST['idSearchBenefitsHMO'];

		$q_benefitsHMO 	= "SELECT * FROM masterfile_benefitshmo WHERE (mbh_particular LIKE '%".$idSearchBenefitsHMO."%') 
						order by mbh_id asc";
		$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());
		$d_benefitsHMO	= mysqli_num_rows($r_benefitsHMO);
		if($d_benefitsHMO > 0 ){
			while($d_benefitsHMO = mysqli_fetch_assoc($r_benefitsHMO)) {

				$mbh_id 			= $d_benefitsHMO['mbh_id'];
				$mbh_serial 		= $d_benefitsHMO['mbh_serial'];
				$mbh_particular 	= $d_benefitsHMO['mbh_particular'];
				$mbh_status 		= $d_benefitsHMO['mbh_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentstatus WHERE emps_mesID='$mbh_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mbh_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mbh_status === "active"){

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
                                <a href="#'.$mbh_id.'" 
                                	id="idEmployee*+*+*'.$mbh_id.'*+*+*'.$mbh_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mbh_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mbh_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mbh_id.'*+*+*'.
			                            $mbh_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mbh_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mbh_id.'*+*+*'.
			                            $mbh_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mbh_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mbh_id.'*+*+*'.
			                            $mbh_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mbh_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchBenefitsHMO.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewBenefitsHMOModalConfirmationEvent'){

		$mbh_id 				= $_POST["mbh_id"];
		$mbh_particular 		= $_POST["mbh_particular"];
		$mbh_status 			= $_POST["mbh_status"];
		$mbh_particularTemp 	= strtoupper($_POST["mbh_particular"]);
		$mbh_serial 			= 'mbh'.substr(uniqid(), 5, 8);

		if($mbh_id == 0){

			$q_benefitsHMOCount = "SELECT COUNT(*) FROM masterfile_benefitshmo WHERE Ucase(mbh_particular)='$mbh_particularTemp'"; 
			$r_benefitsHMOCount = mysqli_query($conhris,$q_benefitsHMOCount) or die(mysql_error());
			$d_benefitsHMOCount = mysqli_fetch_row($r_benefitsHMOCount);

			if($d_benefitsHMOCount[0] == 0){

				$q_benefitsHMO 	= "INSERT INTO masterfile_benefitshmo VALUES(null,'$mbh_serial','$mbh_particular','$mbh_status',
								'$mbh_createdBy','$mbh_createdAt','$mbh_modifiedBy','$mbh_modifiedAt')";
				$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_benefitsHMO  	= "UPDATE masterfile_benefitshmo SET mbh_particular='$mbh_particular', mbh_status='$mbh_status', 
							mbh_modifiedBy='$mbh_modifiedBy', mbh_modifiedAt='$mbh_modifiedAt' WHERE mbh_id='$mbh_id'";
			$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewBenefitsHMOModalConfirmationRemoveEvent'){

		$mbh_id 	= $_POST["mbh_id"];
		$q_remove 	= "DELETE FROM masterfile_benefitshmo WHERE mbh_id='$mbh_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>