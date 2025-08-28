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
	$mreg_createdBy 	= $_SESSION['hris_EmpID'];
	$mreg_createdAt 	= date('Y/m/d H:i:s');
	$mreg_modifiedBy = $_SESSION['hris_EmpID'];
	$mreg_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idReligionlist'){

		$idSearchReligion 	= $_POST['idSearchReligion'];

		$q_religion 	= "SELECT * FROM masterfile_religion WHERE (mreg_particular LIKE '%".$idSearchReligion."%') 
					order by mreg_status asc, mreg_particular asc";
		$r_religion 	= mysqli_query($conhris,$q_religion) or die(mysql_error());
		$d_religion	= mysqli_num_rows($r_religion);
		if($d_religion > 0 ){
			while($d_religion = mysqli_fetch_assoc($r_religion)) {

				$mreg_id 			= $d_religion['mreg_id'];
				$mreg_serial 		= $d_religion['mreg_serial'];
				$mreg_particular 	= $d_religion['mreg_particular'];
				$mreg_status 		= $d_religion['mreg_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM masterfile_employee WHERE me_mregID='$mreg_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mreg_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mreg_status === "active"){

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
                                <a href="#'.$mreg_id.'" 
                                	id="idEmployee*+*+*'.$mreg_id.'*+*+*'.$mreg_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mreg_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mreg_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mreg_id.'*+*+*'.
			                            $mreg_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mreg_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mreg_id.'*+*+*'.
			                            $mreg_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mreg_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mreg_id.'*+*+*'.
			                            $mreg_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mreg_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchReligion.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewReligionModalConfirmationEvent'){

		$mreg_id 				= $_POST["mreg_id"];
		$mreg_particular 		= $_POST["mreg_particular"];
		$mreg_status 			= $_POST["mreg_status"];
		$mreg_particularTemp 	= strtoupper($_POST["mreg_particular"]);
		$mreg_serial 			= 'mreg'.substr(uniqid(), 5, 8);

		if($mreg_id == 0){

			$q_religionCount = "SELECT COUNT(*) FROM masterfile_religion WHERE Ucase(mreg_particular)='$mreg_particularTemp'"; 
			$r_religionCount = mysqli_query($conhris,$q_religionCount) or die(mysql_error());
			$d_religionCount = mysqli_fetch_row($r_religionCount);

			if($d_religionCount[0] == 0){

				$q_religion 	= "INSERT INTO masterfile_religion VALUES(null,'$mreg_serial','$mreg_particular','$mreg_status',
								'$mreg_createdBy','$mreg_createdAt','$mreg_modifiedBy','$mreg_modifiedAt')";
				$r_religion 	= mysqli_query($conhris,$q_religion) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_religion  = "UPDATE masterfile_religion SET mreg_particular='$mreg_particular', mreg_status='$mreg_status', 
							mreg_modifiedBy='$mreg_modifiedBy', mreg_modifiedAt='$mreg_modifiedAt' WHERE mreg_id='$mreg_id'";
			$r_religion 	= mysqli_query($conhris,$q_religion) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewReligionModalConfirmationRemoveEvent'){

		$mreg_id 		= $_POST["mreg_id"];
		$q_remove 	= "DELETE FROM masterfile_religion WHERE mreg_id='$mreg_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>