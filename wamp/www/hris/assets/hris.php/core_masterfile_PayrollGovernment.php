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
	$mgov_createdBy 	= $_SESSION['hris_EmpID'];
	$mgov_createdAt 	= date('Y/m/d H:i:s');
	$mgov_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mgov_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'listofmasterfileGovernement'){

		$idmGovernmentSearch 	= $_POST['idmGovernmentSearch'];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_government WHERE (mgov_particular LIKE '%".$idmGovernmentSearch."%') 
					order by mgov_id asc"; 
		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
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

			$q_mgovernment 	= "SELECT * FROM masterfile_government WHERE (mgov_particular LIKE '%".$idmGovernmentSearch."%') 
							order by mgov_id asc";
			$r_mgovernment 	= mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
			$d_mgovernment	= mysqli_num_rows($r_mgovernment);
			if($d_mgovernment > 0 ){
				while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {

					$mgov_id 			= $d_mgovernment['mgov_id'];
					$mgov_serial 		= $d_mgovernment['mgov_serial'];
					$mgov_particular 	= $d_mgovernment['mgov_particular'];
					$mgov_status 		= $d_mgovernment['mgov_status'];
					$mgov_patternID 	= $d_mgovernment['mgov_patternID'];
					$mgov_code 			= $d_mgovernment['mgov_code'];
					$mgov_day 			= $d_mgovernment['mgov_day'];
					$mgov_createdBy 	= $d_mgovernment['mgov_createdBy'];
					$mgov_category 		= $d_mgovernment['mgov_category'];
					
					$memployeeName 		= "Admin";
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$mgov_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_mdepID='$mgov_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mgov_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mgov_status === "active"){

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
	                                <a href="#'.$mgov_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mgov_id.'*+*+*'.
	                                	$mgov_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$mgov_particular.', '.strtoupper($mgov_code).'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">Category : '.strtoupper($mgov_category).', '.$mgov_patternID.'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mgov_id.'*+*+*'.
					                            $mgov_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mgov_status.'*+*+*'.
					                            $mgov_patternID.'*+*+*'.
					                            $mgov_code.'*+*+*'.
					                            $mgov_day.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mgov_id.'*+*+*'.
					                            $mgov_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mgov_status.'*+*+*'.
					                            $mgov_patternID.'*+*+*'.
					                            $mgov_code.'*+*+*'.
					                            $mgov_day.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mgov_id.'*+*+*'.
					                            $mgov_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mgov_status.'*+*+*'.
					                            $mgov_patternID.'*+*+*'.
					                            $mgov_code.'*+*+*'.
					                            $mgov_day.'">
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
					<li class="list-group-item border-bottom border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any '.$idmGovernmentSearch.' in the List.</p>
	                                </div>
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

	if($master_key === 'idmGovernmentModalConfirmationEvent'){

		$mgov_id 			= $_POST["mgov_id"];
		$mgov_particular 	= $_POST["mgov_particular"];
		$mgov_status 		= $_POST["mgov_status"];
		$mgov_category 		= $_POST["mgov_category"];
		$mgov_patternID 	= $_POST["mgov_patternID"];
		$mgov_code 			= $_POST["mgov_code"];
		$mgov_day 			= $_POST["mgov_day"];
		$mgov_particularT 	= strtoupper($_POST["mgov_particular"]);
		$mgov_serial 		= 'gov'.substr(uniqid(), 5, 8);

		if($mgov_id == 0){

			$q_mgovernmentcnt 	= "SELECT COUNT(*) FROM masterfile_government WHERE Ucase(mgov_particular)='$mgov_particularT'"; 
			$r_mgovernmentcnt 	= mysqli_query($conhris,$q_mgovernmentcnt) or die(mysql_error());
			$d_mgovernmentcnt 	= mysqli_fetch_row($r_mgovernmentcnt);

			if($d_mgovernmentcnt[0] == 0){

				$q_inmgovernment 	= "INSERT INTO masterfile_government VALUES(null,'$mgov_serial','$mgov_code','$mgov_particular',
									'$mgov_patternID','$mgov_category','$mgov_day','$mgov_status','$mgov_createdBy','$mgov_createdAt',
									'$mgov_modifiedBy','$mgov_modifiedAt')";
				$r_inmgovernment 	= mysqli_query($conhris,$q_inmgovernment) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upmgovernment  	= "UPDATE masterfile_government SET mgov_particular='$mgov_particular', mgov_status='$mgov_status', 
								mgov_category='$mgov_category', mgov_code='$mgov_code', mgov_day='$mgov_day', 
								mgov_patternID='$mgov_patternID', mgov_modifiedBy='$mgov_modifiedBy', 
								mgov_modifiedAt='$mgov_modifiedAt' WHERE mgov_id='$mgov_id'";
			$r_upmgovernment 	= mysqli_query($conhris,$q_upmgovernment) or die(mysql_error());
			echo "altered";

		}
	}


	if($master_key === 'idmGovernmentModalConfirmationRemoveEvent'){

		$mgov_id 			= $_POST["mgov_id"];
		$q_delmgovernment 	= "DELETE FROM masterfile_government WHERE mgov_id='$mgov_id'";
		$r_delmgovernment 	= mysqli_query($conhris,$q_delmgovernment) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>