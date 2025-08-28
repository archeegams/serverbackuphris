<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configCategory 	= $_SESSION['config_category'];
	$ediv_createdBy 	= $_SESSION['hris_EmpID'];
	$ediv_createdAt 	= date('Y/m/d H:i:s');
	$ediv_modifiedBy 	= $_SESSION['hris_EmpID'];
	$ediv_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfiledivision'){

		$searchdivision = $_POST['searchdivision'];
		$comp_id 		= $_POST['comp_id'];
		$q_mdivisioncnt = "SELECT COUNT(*) FROM masterfile_division as mdiv, employmentdivision as ediv WHERE mdiv.mdiv_id=ediv.ediv_mdivID and 
						ediv.ediv_compID='$comp_id' and (mdiv.mdiv_particular LIKE '%".$searchdivision."%') order by mdiv.mdiv_particular asc"; 
		$r_mdivisioncnt = mysqli_query($conhris,$q_mdivisioncnt) or die(mysql_error());
		$d_mdivisioncnt = mysqli_fetch_row($r_mdivisioncnt);
		$mdivisioncount = $d_mdivisioncnt[0];
		if($mdivisioncount == 0){
			$height = "225";
		}else if($mdivisioncount <= 10){
			$height = $mdivisioncount * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			$q_mdivision 	= "SELECT * FROM masterfile_division as mdiv, employmentdivision as ediv WHERE mdiv.mdiv_id=ediv.ediv_mdivID and 
							ediv.ediv_compID='$comp_id' and (mdiv.mdiv_particular LIKE '%".$searchdivision."%') order by mdiv.mdiv_particular asc";
			$r_mdivision 	= mysqli_query($conhris,$q_mdivision) or die(mysql_error());
			$d_mdivision	= mysqli_num_rows($r_mdivision);
			if($d_mdivision > 0 ){
				while($d_mdivision = mysqli_fetch_assoc($r_mdivision)) {

					$ediv_id 			= $d_mdivision['ediv_id'];
					$mdiv_id 			= $d_mdivision['mdiv_id'];
					$ediv_serial 		= $d_mdivision['ediv_serial'];
					$mdiv_particular 	= strtoupper(trim($d_mdivision['mdiv_particular']));
					$ediv_status 		= $d_mdivision['ediv_status'];
					$ediv_createdBy 	= $d_mdivision['ediv_createdBy'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$ediv_createdBy'";
					$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
					$d_memployee = mysqli_num_rows($r_memployee);
					if($d_memployee > 0 ){
						while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

							if($d_memployee['MName'] === ""){
								$memployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
							}else{
								$memployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
							}
							$memployeeName 	= str_replace("-", " - ", $memployeeName);
						    $memployeeName 	= ucwords(strtolower($memployeeName));
						    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

							if($d_memployee['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_memployee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_memployee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_empdepartmentcnt = "SELECT COUNT(*) FROM employmentdepartment WHERE edep_mdivID='$mdiv_id' and edep_compID='$comp_id'"; 
					$r_empdepartmentcnt = mysqli_query($conhris,$q_empdepartmentcnt) or die(mysql_error());
					$d_empdepartmentcnt = mysqli_fetch_row($r_empdepartmentcnt);

		            if($ediv_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($ediv_status === "active"){

		            	$bgcolor 	= "success";
		            }

					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$memployeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$ediv_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$ediv_id.'*+*+*'.
	                                	$mdiv_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($mdiv_particular).'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">#'.strtoupper($ediv_serial).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $ediv_id.'*+*+*'.
					                           	$mdiv_particular.'*+*+*'.
					                            $d_empdepartmentcnt[0].'*+*+*'.
					                            $ediv_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $ediv_id.'*+*+*'.
					                            $mdiv_particular.'*+*+*'.
					                            $d_empdepartmentcnt[0].'*+*+*'.
					                            $ediv_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $ediv_id.'*+*+*'.
					                            $mdiv_particular.'*+*+*'.
					                            $d_empdepartmentcnt[0].'*+*+*'.
					                            $ediv_status.'">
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
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
								<div class="text-center py-5">
                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">_'.$searchdivision.'</b> department in the List.</p>
                                </div>
					        </div>
					    </div>
	                </li>
				';

			}

		echo '
        		</ul>
        	</div>
        ';

	}

	if($master_key === 'modallistofmasterfiledivisionConfirmationEvent'){

		$ediv_id 		= $_POST["ediv_id"];
		$comp_id 		= $_POST["comp_id"];
		$divisionID 	= $_POST["divisionID"];
		$ediv_status 	= $_POST["ediv_status"];
		
		$ediv_serial 	= 'ediv'.substr(uniqid(), 5, 8);

		if($ediv_id == 0){

			$q_empdivisioncnt = "SELECT COUNT(*) FROM employmentdivision WHERE ediv_mdivID='$divisionID' and ediv_compID='$comp_id'"; 
			$r_empdivisioncnt = mysqli_query($conhris,$q_empdivisioncnt) or die(mysql_error());
			$d_empdivisioncnt = mysqli_fetch_row($r_empdivisioncnt);

			if($d_empdivisioncnt[0] == 0){

				$q_inempdisivion 	= "INSERT INTO employmentdivision VALUES(null,'$ediv_serial','$comp_id','$divisionID','$ediv_status',
									'$ediv_createdBy','$ediv_createdAt','$ediv_modifiedBy','$ediv_modifiedAt')";
				$r_inempdisivion 	= mysqli_query($conhris,$q_inempdisivion) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upempdisivion  	= "UPDATE employmentdivision SET ediv_status='$ediv_status', ediv_modifiedBy='$ediv_modifiedBy', 
								ediv_modifiedAt='$ediv_modifiedAt' WHERE ediv_id='$ediv_id'";
			$r_upempdisivion 	= mysqli_query($conhris,$q_upempdisivion) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'modallistofmasterfiledivisionConfirmationRemoveEvent'){

		$ediv_id 			= $_POST["ediv_id"];
		$q_delempdisivion 	= "DELETE FROM employmentdivision WHERE ediv_id='$ediv_id'";
		$r_delempdisivion 	= mysqli_query($conhris,$q_delempdisivion) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>