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
	$mdt_createdBy 	= $_SESSION['hris_EmpID'];
	$mdt_createdAt 	= date('Y/m/d H:i:s');
	$mdt_modifiedBy = $_SESSION['hris_EmpID'];
	$mdt_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idDisciplineCodelist'){

		$idSearchDisciplineCode 	= $_POST['idSearchDisciplineCode'];

		$q_disciplineCode 	= "SELECT * FROM masterfile_disciplinetype WHERE (mdt_particular LIKE '%".$idSearchDisciplineCode."%') 
							order by mdt_id asc";
		$r_disciplineCode 	= mysqli_query($conhris,$q_disciplineCode) or die(mysql_error());
		$d_disciplineCode	= mysqli_num_rows($r_disciplineCode);
		if($d_disciplineCode > 0 ){
			while($d_disciplineCode = mysqli_fetch_assoc($r_disciplineCode)) {

				$mdt_id 			= $d_disciplineCode['mdt_id'];
				$mdt_serial 		= $d_disciplineCode['mdt_serial'];
				$mdt_particular 	= $d_disciplineCode['mdt_particular'];
				$mdt_status 		= $d_disciplineCode['mdt_status'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_rcount = "SELECT COUNT(*) FROM employmentdiscipline WHERE emd_mdtID='$mdt_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($mdt_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($mdt_status === "active"){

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
                                <a href="#'.$mdt_id.'" 
                                	id="idEmployee*+*+*'.$mdt_id.'*+*+*'.$mdt_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mdt_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-middle text-info"></i> '.strtoupper($mdt_serial).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="edit*+*+*'.
				                            $mdt_id.'*+*+*'.
				                            $mdt_particular.'*+*+*'.
				                            $d_rcount[0].'*+*+*'.
				                            $mdt_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="remove*+*+*'.
				                            $mdt_id.'*+*+*'.
				                            $mdt_particular.'*+*+*'.
				                            $d_rcount[0].'*+*+*'.
				                            $mdt_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="edit*+*+*'.
				                            $mdt_id.'*+*+*'.
				                            $mdt_particular.'*+*+*'.
				                            $d_rcount[0].'*+*+*'.
				                            $mdt_status.'">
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
                                        <p class="text-muted mb-0">We did not find any '.$idSearchDisciplineCode.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewDisciplineCodeModalConfirmationEvent'){

		$mdt_id 				= $_POST["mdt_id"];
		$mdt_particular 		= $_POST["mdt_particular"];
		$mdt_status 			= $_POST["mdt_status"];
		$mdt_particularTemp 	= strtoupper($_POST["mdt_particular"]);
		$mdt_serial 			= 'mdt'.substr(uniqid(), 5, 8);

		if($mdt_id == 0){

			$q_disciplineCodeCount = "SELECT COUNT(*) FROM masterfile_disciplinetype WHERE Ucase(mdt_particular)='$mdt_particularTemp'"; 
			$r_disciplineCodeCount = mysqli_query($conhris,$q_disciplineCodeCount) or die(mysql_error());
			$d_disciplineCodeCount = mysqli_fetch_row($r_disciplineCodeCount);

			if($d_disciplineCodeCount[0] == 0){

				$q_disciplineCode 	= "INSERT INTO masterfile_disciplinetype VALUES(null,'$mdt_serial','$mdt_particular','$mdt_status',
								'$mdt_createdBy','$mdt_createdAt','$mdt_modifiedBy','$mdt_modifiedAt')";
				$r_disciplineCode 	= mysqli_query($conhris,$q_disciplineCode) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_disciplineCode  	= "UPDATE masterfile_disciplinetype SET mdt_particular='$mdt_particular', mdt_status='$mdt_status', 
								mdt_modifiedBy='$mdt_modifiedBy', mdt_modifiedAt='$mdt_modifiedAt' WHERE mdt_id='$mdt_id'";
			$r_disciplineCode 	= mysqli_query($conhris,$q_disciplineCode) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewDisciplineCodeModalConfirmationRemoveEvent'){

		$mdt_id 	= $_POST["mdt_id"];
		$q_remove 	= "DELETE FROM masterfile_disciplinetype WHERE mdt_id='$mdt_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>