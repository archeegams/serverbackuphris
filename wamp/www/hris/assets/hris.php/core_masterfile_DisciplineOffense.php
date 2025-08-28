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
	$mdo_createdBy 	= $_SESSION['hris_EmpID'];
	$mdo_createdAt 	= date('Y/m/d H:i:s');
	$mdo_modifiedBy = $_SESSION['hris_EmpID'];
	$mdo_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idDisciplineOffenselist'){

		$idSearchDisciplineOffense 	= $_POST['idSearchDisciplineOffense'];

		$q_disciplineOffense 	= "SELECT * FROM masterfile_disciplineoffense WHERE (mdo_particular LIKE '%".$idSearchDisciplineOffense."%') 
								order by mdo_id asc";
		$r_disciplineOffense 	= mysqli_query($conhris,$q_disciplineOffense) or die(mysql_error());
		$d_disciplineOffense	= mysqli_num_rows($r_disciplineOffense);
		if($d_disciplineOffense > 0 ){
			while($d_disciplineOffense = mysqli_fetch_assoc($r_disciplineOffense)) {

				$mdo_id 			= $d_disciplineOffense['mdo_id'];
				$mdo_serial 		= $d_disciplineOffense['mdo_serial'];
				$mdo_particular 	= $d_disciplineOffense['mdo_particular'];
				$mdo_status 		= $d_disciplineOffense['mdo_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentdiscipline WHERE emd_mdoID='$mdo_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mdo_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mdo_status === "active"){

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
                                <a href="#'.$mdo_id.'" 
                                	id="idEmployee*+*+*'.$mdo_id.'*+*+*'.$mdo_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mdo_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mdo_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mdo_id.'*+*+*'.
			                            $mdo_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdo_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $mdo_id.'*+*+*'.
			                            $mdo_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdo_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mdo_id.'*+*+*'.
			                            $mdo_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mdo_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchDisciplineOffense.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewDisciplineOffenseModalConfirmationEvent'){

		$mdo_id 				= $_POST["mdo_id"];
		$mdo_particular 		= $_POST["mdo_particular"];
		$mdo_status 			= $_POST["mdo_status"];
		$mdo_particularTemp 	= strtoupper($_POST["mdo_particular"]);
		$mdo_serial 			= 'mdo'.substr(uniqid(), 5, 8);

		if($mdo_id == 0){

			$q_disciplineOffenseCount = "SELECT COUNT(*) FROM masterfile_disciplineoffense WHERE Ucase(mdo_particular)='$mdo_particularTemp'"; 
			$r_disciplineOffenseCount = mysqli_query($conhris,$q_disciplineOffenseCount) or die(mysql_error());
			$d_disciplineOffenseCount = mysqli_fetch_row($r_disciplineOffenseCount);

			if($d_disciplineOffenseCount[0] == 0){

				$q_disciplineOffense 	= "INSERT INTO masterfile_disciplineoffense VALUES(null,'$mdo_serial','$mdo_particular','$mdo_status',
								'$mdo_createdBy','$mdo_createdAt','$mdo_modifiedBy','$mdo_modifiedAt')";
				$r_disciplineOffense 	= mysqli_query($conhris,$q_disciplineOffense) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_disciplineOffense  	= "UPDATE masterfile_disciplineoffense SET mdo_particular='$mdo_particular', mdo_status='$mdo_status', 
								mdo_modifiedBy='$mdo_modifiedBy', mdo_modifiedAt='$mdo_modifiedAt' WHERE mdo_id='$mdo_id'";
			$r_disciplineOffense 	= mysqli_query($conhris,$q_disciplineOffense) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewDisciplineOffenseModalConfirmationRemoveEvent'){

		$mdo_id 	= $_POST["mdo_id"];
		$q_remove 	= "DELETE FROM masterfile_disciplineoffense WHERE mdo_id='$mdo_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>