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
	$mga_createdBy 	= $_SESSION['hris_EmpID'];
	$mga_createdAt 	= date('Y/m/d H:i:s');
	$mga_modifiedBy = $_SESSION['hris_EmpID'];
	$mga_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idAgeGenerationlist'){

		$idSearchAgeGeneration 	= $_POST['idSearchAgeGeneration'];

		$q_genAge 	= "SELECT * FROM masterfile_generationage WHERE (mga_particular LIKE '%".$idSearchAgeGeneration."%') 
						order by mga_id asc";
		$r_genAge 	= mysqli_query($conhris,$q_genAge) or die(mysql_error());
		$d_genAge	= mysqli_num_rows($r_genAge);
		if($d_genAge > 0 ){
			while($d_genAge = mysqli_fetch_assoc($r_genAge)) {

				$mga_id 			= $d_genAge['mga_id'];
				$mga_serial 		= $d_genAge['mga_serial'];
				$mga_particular 	= $d_genAge['mga_particular'];
				$mga_yearStart 		= $d_genAge['mga_yearStart'];
				$mga_yearEnd 		= $d_genAge['mga_yearEnd'];
				$mga_status 		= $d_genAge['mga_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentstatus WHERE emps_mesID='$mga_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mga_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mga_status === "active"){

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
                                <a href="#'.$mga_id.'" 
                                	id="idEmployee*+*+*'.$mga_id.'*+*+*'.$mga_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mga_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.$mga_yearStart.' • '.$mga_yearEnd.'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mga_id.'*+*+*'.
			                            $mga_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mga_status.'*+*+*'.
			                            $mga_yearStart.'*+*+*'.
			                            $mga_yearEnd.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mga_id.'*+*+*'.
			                            $mga_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mga_status.'*+*+*'.
			                            $mga_yearStart.'*+*+*'.
			                            $mga_yearEnd.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mga_id.'*+*+*'.
			                            $mga_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mga_status.'*+*+*'.
			                            $mga_yearStart.'*+*+*'.
			                            $mga_yearEnd.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchAgeGeneration.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewAgeGenerationModalConfirmationEvent'){

		$mga_id 				= $_POST["mga_id"];
		$mga_particular 		= $_POST["mga_particular"];
		$mga_status 			= $_POST["mga_status"];
		$mga_yearStart 			= $_POST["mga_yearStart"];
		$mga_yearEnd 			= $_POST["mga_yearEnd"];
		$mga_particularTemp 	= strtoupper($_POST["mga_particular"]);
		$mga_serial 			= 'mga'.substr(uniqid(), 5, 8);

		if($mga_id == 0){

			$q_genAgeCount = "SELECT COUNT(*) FROM masterfile_generationage WHERE Ucase(mga_particular)='$mga_particularTemp'"; 
			$r_genAgeCount = mysqli_query($conhris,$q_genAgeCount) or die(mysql_error());
			$d_genAgeCount = mysqli_fetch_row($r_genAgeCount);

			if($d_genAgeCount[0] == 0){

				$q_genAge 	= "INSERT INTO masterfile_generationage VALUES(null,'$mga_serial','$mga_particular','$mga_yearStart',
							'$mga_yearEnd','$mga_status','$mga_createdBy','$mga_createdAt','$mga_modifiedBy','$mga_modifiedAt')";
				$r_genAge 	= mysqli_query($conhris,$q_genAge) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_genAge  	= "UPDATE masterfile_generationage SET mga_particular='$mga_particular', mga_yearStart='$mga_yearStart', 
						mga_yearEnd='$mga_yearEnd', mga_status='$mga_status', mga_modifiedBy='$mga_modifiedBy', 
						mga_modifiedAt='$mga_modifiedAt' WHERE mga_id='$mga_id'";
			$r_genAge 	= mysqli_query($conhris,$q_genAge) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewAgeGenerationModalConfirmationRemoveEvent'){

		$mga_id 	= $_POST["mga_id"];
		$q_remove 	= "DELETE FROM masterfile_generationage WHERE mga_id='$mga_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>