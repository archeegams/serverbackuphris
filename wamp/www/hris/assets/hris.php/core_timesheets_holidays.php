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
	$tthol_createdBy 	= $_SESSION['hris_EmpID'];
	$tthol_createdAt 	= date('Y/m/d H:i:s');
	$tthol_modifiedBy 	= $_SESSION['hris_EmpID'];
	$tthol_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfileholidays'){

		$getYear 		= $_POST["getYear"];
		$q_tholidayscnt = "SELECT COUNT(*) FROM timekeepingholidays WHERE tthol_year='$getYear'"; 
		$r_tholidayscnt = mysqli_query($conhris,$q_tholidayscnt) or die(mysql_error());
		$d_tholidayscnt = mysqli_fetch_row($r_tholidayscnt);
		$tholidayscount = $d_tholidayscnt[0];

		if($tholidayscount == 0){
			$height = "262";
		}else if($tholidayscount <= 10){
			$height = $tholidayscount * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_tholidays 	= "SELECT * FROM timekeepingholidays WHERE tthol_year='$getYear' order by tthol_periodDate asc";
			$r_tholidays 	= mysqli_query($conhris,$q_tholidays) or die(mysql_error());
			$d_tholidays	= mysqli_num_rows($r_tholidays);
			if($d_tholidays > 0 ){
				while($d_tholidays = mysqli_fetch_assoc($r_tholidays)) {

					$tthol_id 			= $d_tholidays['tthol_id'];
					$tthol_serial 		= strtoupper($d_tholidays['tthol_serial']);
					$tthol_periodDate 	= date('M d, Y', strtotime($d_tholidays['tthol_periodDate']));
					$edit_periodDate 	= date('d M, Y', strtotime($d_tholidays['tthol_periodDate']));
					$tthol_mholID 		= $d_tholidays['tthol_mholID'];
					$tthol_type 		= $d_tholidays['tthol_type'];
					$tthol_status 		= $d_tholidays['tthol_status'];
					$tthol_createdBy 	= $d_tholidays['tthol_createdBy'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_mtholidays 	= "SELECT * FROM masterfile_tholidays WHERE thol_id='$tthol_mholID'";
					$r_mtholidays 	= mysqli_query($conhris,$q_mtholidays) or die(mysql_error());
					$d_mtholidays 	= mysqli_num_rows($r_mtholidays);
					if($d_mtholidays > 0 ){
						while($d_mtholidays = mysqli_fetch_assoc($r_mtholidays)) {
							$thol_particular = strtoupper(htmlspecialchars_decode($d_mtholidays['thol_particular'], ENT_QUOTES));
						}
					}else{
						$thol_particular = "ERROR HOLIDAY";
					}

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$tthol_createdBy'";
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
						$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					}

		            if($tthol_status === "inactive"){
		            	$bgcolor 	= "danger";
		            }else if($tthol_status === "active"){
		            	if($tthol_type === "regular"){
		            		$bgcolor 	= "success";
		            	}else{
		            		$bgcolor 	= "primary";	
		            	}
		            	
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
	                                <a href="#" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$thol_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($tthol_periodDate).', '.strtoupper($tthol_type).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $tthol_id.'*+*+*'.
					                            $thol_particular.'*+*+*'.
					                            $tthol_type.'*+*+*'.
					                            $edit_periodDate.'*+*+*'.
					                            $tthol_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $tthol_id.'*+*+*'.
					                            $thol_particular.'*+*+*'.
					                            $tthol_type.'*+*+*'.
					                            $edit_periodDate.'*+*+*'.
					                            $tthol_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $tthol_id.'*+*+*'.
					                            $thol_particular.'*+*+*'.
					                            $tthol_type.'*+*+*'.
					                            $edit_periodDate.'*+*+*'.
					                            $tthol_status.'">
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
	                                	<div class="text-center p-5">
				                            <div class="ri-search-eye-line text-primary display-5" role="status">
				                                <span class="visually-hidden disable-5">Loading...</span>
				                            </div>
				                            <div class="mt-2">
				                                <h5 class="mt-2" id="searchresultName">" Hooray! "</h5>
	                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">'.$getYear.' Holiday Season</b>.</p>
				                            </div>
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

	if($master_key === 'modalmastefileholdayConfirmationEvent'){

		$tthol_id 			= $_POST["tthol_id"];
		$tthol_mholID 		= $_POST["tthol_mholID"];
		$tthol_type 		= $_POST["tthol_type"];
		$tthol_status 		= $_POST["tthol_status"];
		$tthol_periodDate 	= date('Y-m-d', strtotime($_POST["tthol_periodDate"]));
		$tthol_year 		= date('Y', strtotime($_POST["tthol_periodDate"]));
		$tthol_serial 		= 'thol'.substr(uniqid(), 5, 8);

		if($tthol_id == 0){

			$q_tholidayscnt = "SELECT COUNT(*) FROM timekeepingholidays WHERE tthol_mholID='$tthol_mholID' and tthol_periodDate='$tthol_periodDate'"; 
			$r_tholidayscnt = mysqli_query($conhris,$q_tholidayscnt) or die(mysql_error());
			$d_tholidayscnt = mysqli_fetch_row($r_tholidayscnt);

			if($d_tholidayscnt[0] == 0){

				$q_intholidays 	= "INSERT INTO timekeepingholidays VALUES(null,'$tthol_serial','$tthol_periodDate','$tthol_year','$tthol_mholID',
								'$tthol_type','$tthol_status','$tthol_createdBy','$tthol_createdAt','$tthol_modifiedBy','$tthol_modifiedAt')";
				$r_intholidays 	= mysqli_query($conhris,$q_intholidays) or die(mysql_error());
				echo "success";
			}else{
				echo "duplicate";
			}

		}else{

			$q_uptholidays  = "UPDATE timekeepingholidays SET tthol_mholID='$tthol_mholID', tthol_periodDate='$tthol_periodDate', 
							tthol_year='$tthol_year', tthol_type='$tthol_type', tthol_status='$tthol_status', 
							tthol_modifiedBy='$tthol_modifiedBy', tthol_modifiedAt='$tthol_modifiedAt' WHERE tthol_id='$tthol_id'";
			$r_uptholidays 	= mysqli_query($conhris,$q_uptholidays) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'modalmastefileholdayConfirmationRemoveEvent'){

		$tthol_id 		= $_POST["tthol_id"];
		$q_deltholidays = "DELETE FROM timekeepingholidays WHERE tthol_id='$tthol_id'";
		$r_deltholidays = mysqli_query($conhris,$q_deltholidays) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>