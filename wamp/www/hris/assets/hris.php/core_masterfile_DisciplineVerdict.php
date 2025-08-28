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
	$mdv_createdBy 	= $_SESSION['hris_EmpID'];
	$mdv_createdAt 	= date('Y/m/d H:i:s');
	$mdv_modifiedBy = $_SESSION['hris_EmpID'];
	$mdv_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idDisciplineVerdictlist'){

		$idSearchDisciplineVerdict 	= $_POST['idSearchDisciplineVerdict'];

		$q_disciplineVerdict 	= "SELECT * FROM masterfile_disciplineverdict WHERE (mdv_particular LIKE '%".$idSearchDisciplineVerdict."%') 
								order by mdv_id asc";
		$r_disciplineVerdict 	= mysqli_query($conhris,$q_disciplineVerdict) or die(mysql_error());
		$d_disciplineVerdict	= mysqli_num_rows($r_disciplineVerdict);
		if($d_disciplineVerdict > 0 ){
			while($d_disciplineVerdict = mysqli_fetch_assoc($r_disciplineVerdict)) {

				$mdv_id 			= $d_disciplineVerdict['mdv_id'];
				$mdv_serial 		= $d_disciplineVerdict['mdv_serial'];
				$mdv_particular 	= $d_disciplineVerdict['mdv_particular'];
				$mdv_status 		= $d_disciplineVerdict['mdv_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentdiscipline WHERE emd_mdvID='$mdv_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mdv_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mdv_status === "active"){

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
                                <a href="#'.$mdv_id.'" 
                                	id="idEmployee*+*+*'.$mdv_id.'*+*+*'.$mdv_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mdv_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mdv_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mdv_id.'*+*+*'.
			                            $mdv_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdv_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mdv_id.'*+*+*'.
			                            $mdv_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdv_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mdv_id.'*+*+*'.
			                            $mdv_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdv_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchDisciplineVerdict.' Verdict in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewDisciplineVerdictModalConfirmationEvent'){

		$mdv_id 				= $_POST["mdv_id"];
		$mdv_particular 		= $_POST["mdv_particular"];
		$mdv_status 			= $_POST["mdv_status"];
		$mdv_particularTemp 	= strtoupper($_POST["mdv_particular"]);
		$mdv_serial 			= 'mdv'.substr(uniqid(), 5, 8);

		if($mdv_id == 0){

			$q_disciplineVerdictCount = "SELECT COUNT(*) FROM masterfile_disciplineverdict WHERE Ucase(mdv_particular)='$mdv_particularTemp'"; 
			$r_disciplineVerdictCount = mysqli_query($conhris,$q_disciplineVerdictCount) or die(mysql_error());
			$d_disciplineVerdictCount = mysqli_fetch_row($r_disciplineVerdictCount);

			if($d_disciplineVerdictCount[0] == 0){

				$q_disciplineVerdict 	= "INSERT INTO masterfile_disciplineverdict VALUES(null,'$mdv_serial','$mdv_particular','$mdv_status',
										'$mdv_createdBy','$mdv_createdAt','$mdv_modifiedBy','$mdv_modifiedAt')";
				$r_disciplineVerdict 	= mysqli_query($conhris,$q_disciplineVerdict) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_disciplineVerdict  	= "UPDATE masterfile_disciplineverdict SET mdv_particular='$mdv_particular', mdv_status='$mdv_status', 
								mdv_modifiedBy='$mdv_modifiedBy', mdv_modifiedAt='$mdv_modifiedAt' WHERE mdv_id='$mdv_id'";
			$r_disciplineVerdict 	= mysqli_query($conhris,$q_disciplineVerdict) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewDisciplineVerdictModalConfirmationRemoveEvent'){

		$mdv_id 	= $_POST["mdv_id"];
		$q_remove 	= "DELETE FROM masterfile_disciplineverdict WHERE mdv_id='$mdv_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>