<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$ta_createdBy 	= $_SESSION['hris_EmpID'];
	$ta_createdAt	= date('Y/m/d H:i:s');
	$ta_modifiedBy 	= $_SESSION['hris_EmpID'];
	$ta_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'listofemploymentsuspension'){

		$ta_tamID 	= $_SESSION['suspensiondnc_id'];
		$q_counter 	= "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_tamID='$ta_tamID' and ta_mtkaID='20' order by ta_periodStart asc"; 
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

			$q_ttactivities = "SELECT * FROM timekeepingactivities WHERE ta_tamID='$ta_tamID' and ta_mtkaID='20' order by ta_periodStart asc";
			$r_ttactivities = mysqli_query($conhris,$q_ttactivities) or die(mysql_error());
			$d_ttactivities	= mysqli_num_rows($r_ttactivities);
			if($d_ttactivities > 0 ){
				while($d_ttactivities = mysqli_fetch_assoc($r_ttactivities)) {

					$ta_id 			= $d_ttactivities['ta_id'];
					$ta_serial 		= strtoupper($d_ttactivities['ta_serial']);
					$ta_periodStart = date('d M, Y', strtotime($d_ttactivities['ta_periodStart']));
					$ta_periodEnd 	= date('d M, Y', strtotime($d_ttactivities['ta_periodEnd']));
					$disperiodStart = date('M d, Y', strtotime($d_ttactivities['ta_periodStart']));
					$disperiodEnd 	= date('M d, Y', strtotime($d_ttactivities['ta_periodEnd']));
					$ta_periodDays 	= $d_ttactivities['ta_periodDays'];
					$hr_postingBy 	= $d_ttactivities['hr_postingBy'];
					$particularmark = $d_ttactivities['ta_approvedRemark'];
					$memployeeName 	= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$particularDate = "";

					if($ta_periodStart === $ta_periodEnd){
						$particularDate = ' '.$disperiodStart.', '.$ta_periodDays.' day';
					}else{
						$particularDate = ' Start: '.$disperiodStart.' until: '.$disperiodEnd.', '.$ta_periodDays.' days';
					}

					$q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$hr_postingBy'";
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

							$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
							}else{
								$imagesource = "../../../motormate_hrms/dist/img/temp.png";
							}

						}
					}


		            if($particularmark === "cancelled"){
		            	$bgcolor 	= "danger";
		            }else{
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
	                                <a href="#'.$ta_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$ta_id.'*+*+*'.
	                                	$particularDate.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($particularDate).'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($ta_serial).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator" || $configCategory === "hrmanager" || $configCategory === "hrdiscipline"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $ta_id.'*+*+*'.
					                            $ta_periodStart.'*+*+*'.
					                            $ta_periodEnd.'*+*+*'.
					                            $ta_periodDays.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $ta_id.'*+*+*'.
					                            $ta_periodStart.'*+*+*'.
					                            $ta_periodEnd.'*+*+*'.
					                            $ta_periodDays.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $ta_id.'*+*+*'.
					                            $ta_periodStart.'*+*+*'.
					                            $ta_periodEnd.'*+*+*'.
					                            $ta_periodDays.'">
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
	                                    <p class="text-muted mb-0">We did not find any Suspension Date in the List.</p>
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

	if($master_key === 'employmentsuspensionModalConfirmationEvent'){
		
		$ta_id 			= $_POST["ta_id"];
		$ta_empID 		= $_POST["ta_empID"];
		$ta_tamID 		= $_POST["ta_tamID"];
		$ta_mtkaID 		= $_POST["ta_mtkaID"];
		$ta_particular 	= htmlspecialchars($_POST["ta_particular"], ENT_QUOTES);
		$ta_periodStart = date('Y-m-d', strtotime($_POST["ta_periodStart"]));
		$ta_periodEnd 	= date('Y-m-d', strtotime($_POST["ta_periodEnd"]));
		$ta_periodDays 	= $_POST["ta_periodDays"];
		$ta_serial 		= 'dnc'.substr(uniqid(), 5, 8);
		$appParticular 	= "entry by timekeeping personnel id#".$hris_EmpID;

		if($ta_id == 0){

			$q_tkactivitiescnt 	= "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_empID='$ta_empID' and ta_mtkaID='$ta_mtkaID' and 
								ta_periodStart='$ta_periodStart' and ta_periodEnd='$ta_periodEnd' and ta_remark<>'cancelled'";
			$r_tkactivitiescnt 	= mysqli_query($conhris,$q_tkactivitiescnt) or die(mysql_error());
			$d_tkactivitiescnt 	= mysqli_fetch_row($r_tkactivitiescnt);

			if($d_tkactivitiescnt[0] == 0){

				$q_inttactivities 	= "INSERT INTO timekeepingactivities VALUES(null,'$ta_serial','$ta_tamID','$ta_empID','$ta_periodStart',
									'$ta_periodEnd','$ta_periodDays','$ta_particular','','8','$ta_mtkaID','suspension','approvedwithoutpay',
									'$ta_empID','$ta_createdAt','approved','$appParticular','$ta_createdBy','$ta_createdAt','',
									'approvedwithoutpay','$ta_createdBy','$ta_createdAt')";
				$r_inttactivities 	= mysqli_query($conhris,$q_inttactivities) or die(mysql_error());
				// $ntkae_taID 	= mysqli_insert_id($conhris);
				echo "success";
			}else{
				echo "duplicate";
			}
		}else{

			$q_upttactivities  	= "UPDATE timekeepingactivities SET ta_periodStart='$ta_periodStart', ta_periodEnd='$ta_periodEnd', 
								ta_periodDays='$ta_periodDays', ta_approvedRemark='approved', hr_particular='$appParticular' WHERE 
								ta_id='$ta_id'";
			$r_upttactivities 	= mysqli_query($conhris,$q_upttactivities) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'employmentsuspensionModalConfirmationRemoveEvent'){

		$ta_id 				= $_POST["ta_id"];
		$q_upttactivities  	= "UPDATE timekeepingactivities SET ta_approvedRemark='cancelled' WHERE ta_id='$ta_id'";
		$r_upttactivities 	= mysqli_query($conhris,$q_upttactivities) or die(mysql_error());
		// $q_delttactivities 	= "DELETE FROM timekeepingactivities WHERE ta_id='$ta_id'";
		// $r_delttactivities 	= mysqli_query($conhris,$q_delttactivities) or die(mysql_error());
		echo "Successfully Cancelled!";

	}



	if($master_key === 'employmentDisciplineprint'){

		$_SESSION['suspensiondnc_id']			= $_POST["dnc_id"];
		$_SESSION['suspensionmdt_particular']	= $_POST["mdt_particular"];
		$_SESSION['suspensiondnc_detail']		= $_POST["dnc_detail"];
		$_SESSION['suspensiondnc_periodDate']	= $_POST["dnc_periodDate"];
		$_SESSION['suspensiondnc_particular']	= $_POST["dnc_particular"];
		$_SESSION['suspensionmdo_particular']	= $_POST["mdo_particular"];
		$_SESSION['suspensionmdv_particular']	= $_POST["mdv_particular"];
		$_SESSION['suspensionEmpID']			= $_POST["EmpID"];
		$_SESSION['suspensionidEmpFullName']	= $_POST["idEmpFullName"];
		$_SESSION['suspensionidEmpPosition']	= $_POST["idEmpPosition"];

	}


	include("conn_close.php");
	
 ?>