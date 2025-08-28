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
	$thol_createdBy 	= $_SESSION['hris_EmpID'];
	$thol_createdAt 	= date('Y/m/d H:i:s');
	$thol_modifiedBy 	= $_SESSION['hris_EmpID'];
	$thol_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfileholidays'){

		$searchholidays 	= htmlspecialchars($_POST["searchholidays"], ENT_QUOTES);

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_tholidays WHERE (thol_particular LIKE '%".$searchholidays."%') 
					order by thol_id desc"; 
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
			$q_tholidays 	= "SELECT * FROM masterfile_tholidays WHERE (thol_particular LIKE '%".$searchholidays."%') 
						order by thol_id desc";
			$r_tholidays 	= mysqli_query($conhris,$q_tholidays) or die(mysql_error());
			$d_tholidays	= mysqli_num_rows($r_tholidays);
			if($d_tholidays > 0 ){
				while($d_tholidays = mysqli_fetch_assoc($r_tholidays)) {
					
					$thol_id 			= $d_tholidays['thol_id'];
					$thol_serial 		= strtoupper($d_tholidays['thol_serial']);
					$thol_particular 	= htmlspecialchars_decode($d_tholidays['thol_particular'], ENT_QUOTES);
					$thol_status 		= $d_tholidays['thol_status'];
					$thol_createdBy 	= $d_tholidays['thol_createdBy'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$thol_createdBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							if($d_employee['MName'] === ""){
								$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$employeeName 	= str_replace("-", " - ", $employeeName);
						    $employeeName 	= ucwords(strtolower($employeeName));
						    $employeeName 	= str_replace(" - ", "-", $employeeName);
							$imagesource 	= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($imagesource)) {
								$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}else{
						$employeeName 	= "Error";
						$imagesource 		= "../../motormate_hrms/dist/img/temp.png";
					}

					$q_rcount = "SELECT COUNT(*) FROM timekeepingholidays WHERE tthol_mholID='$thol_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($thol_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($thol_status === "active"){

		            	$bgcolor 	= "success";
		            }

					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$thol_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$thol_id.'*+*+*'.
	                                	$thol_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$thol_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.$thol_serial.'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $thol_id.'*+*+*'.
					                            $thol_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $thol_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $thol_id.'*+*+*'.
					                            $thol_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $thol_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $thol_id.'*+*+*'.
					                            $thol_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $thol_status.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$searchholidays.' in the List.</p>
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

	if($master_key === 'modalmastefileholdayConfirmationEvent'){

		$thol_id 			= $_POST["thol_id"];
		$thol_particular 	= trim(htmlspecialchars($_POST["thol_particular"], ENT_QUOTES));
		$thol_status 		= $_POST["thol_status"];
		$thol_particularTemp = trim(strtoupper(htmlspecialchars($_POST["thol_particular"], ENT_QUOTES)));
		$thol_serial 		= 'thol'.substr(uniqid(), 5, 8);

		if($thol_id == 0){

			$q_tholidaysCount = "SELECT COUNT(*) FROM masterfile_tholidays WHERE Ucase(thol_particular)='$thol_particularTemp'"; 
			$r_tholidaysCount = mysqli_query($conhris,$q_tholidaysCount) or die(mysql_error());
			$d_tholidaysCount = mysqli_fetch_row($r_tholidaysCount);

			if($d_tholidaysCount[0] == 0){

				$q_intholidays 	= "INSERT INTO masterfile_tholidays VALUES(null,'$thol_serial','$thol_particular','$thol_status',
								'$thol_createdBy','$thol_createdAt','$thol_modifiedBy','$thol_modifiedAt')";
				$r_intholidays 	= mysqli_query($conhris,$q_intholidays) or die(mysql_error());
				echo "success";
			}else{
				echo "duplicate";
			}

		}else{

			$q_uptholidays  = "UPDATE masterfile_tholidays SET thol_particular='$thol_particular', thol_status='$thol_status', 
							thol_modifiedBy='$thol_modifiedBy', thol_modifiedAt='$thol_modifiedAt' WHERE thol_id='$thol_id'";
			$r_uptholidays 	= mysqli_query($conhris,$q_uptholidays) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'modalmastefileholdayConfirmationRemoveEvent'){

		$thol_id 		= $_POST["thol_id"];
		$q_deltholidays = "DELETE FROM masterfile_tholidays WHERE thol_id='$thol_id'";
		$r_deltholidays = mysqli_query($conhris,$q_deltholidays) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>