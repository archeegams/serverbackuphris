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
	$tdh_createdBy 	= $_SESSION['hris_EmpID'];
	$tdh_createdAt 	= date('Y/m/d H:i:s');
	$tdh_modifiedBy 	= $_SESSION['hris_EmpID'];
	$tdh_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfiledutyhours'){

		$searchschedule 	= htmlspecialchars($_POST["searchschedule"], ENT_QUOTES);

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_tdutyhours WHERE (tdh_particular LIKE '%".$searchschedule."%') 
					order by tdh_privileges asc"; 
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
			$q_tdutyhours 	= "SELECT * FROM masterfile_tdutyhours WHERE (tdh_particular LIKE '%".$searchschedule."%') 
						order by tdh_privileges asc";
			$r_tdutyhours 	= mysqli_query($conhris,$q_tdutyhours) or die(mysql_error());
			$d_tdutyhours	= mysqli_num_rows($r_tdutyhours);
			if($d_tdutyhours > 0 ){
				while($d_tdutyhours = mysqli_fetch_assoc($r_tdutyhours)) {
					
					$tdh_id 		= $d_tdutyhours['tdh_id'];
					$tdh_serial 	= strtoupper($d_tdutyhours['tdh_serial']);
					$tdh_particular = htmlspecialchars_decode($d_tdutyhours['tdh_particular'], ENT_QUOTES);
					$tdh_timein 	= date('h:i A', strtotime($d_tdutyhours['tdh_timein']));
					$tdh_timeout 	= date('h:i A', strtotime($d_tdutyhours['tdh_timeout']));
					$tdh_break 		= $d_tdutyhours['tdh_break'];
					$tdh_hours 		= $d_tdutyhours['tdh_hours'];
					$tdh_status 	= $d_tdutyhours['tdh_status'];
					$tdh_privileges = $d_tdutyhours['tdh_privileges'];
					$tdh_createdBy 	= $d_tdutyhours['tdh_createdBy'];
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$tdh_createdBy'";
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

					$q_history 	= "SELECT COUNT(*) FROM timekeepingscheduler WHERE sched_tdhID='$tdh_id'"; 
					$r_history 	= mysqli_query($conhris,$q_history) or die(mysql_error());
					$d_history 	= mysqli_fetch_row($r_history);
					$historycnt = $d_history[0];

		            if($tdh_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($tdh_status === "active"){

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
	                                <a href="#'.$tdh_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$tdh_id.'*+*+*'.
	                                	$tdh_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$tdh_particular.', '.$tdh_privileges.'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">Break : <b class="text-dark">'.$tdh_break.'</b>, <b class="text-dark">'.
	                                	$tdh_timein.' - '.$tdh_timeout.', '.$tdh_hours.' Hour</b>
	                                </div>
	                            </div>';

	                            echo '

	                           		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="edit*+*+*'.
				                            $tdh_id.'*+*+*'.
				                            $tdh_particular.'*+*+*'.
				                            date('H:i', strtotime($tdh_timein)).'*+*+*'.
				                            date('H:i', strtotime($tdh_timeout)).'*+*+*'.
				                            $tdh_break.'*+*+*'.
				                            $tdh_hours.'*+*+*'.
				                            $tdh_status.'*+*+*'.
				                            $tdh_privileges.'*+*+*'.
				                            $historycnt.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>

	                            ';

	                            if($configCategory === "superadministrator"){

		                        	echo '
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $tdh_id.'*+*+*'.
					                            $tdh_particular.'*+*+*'.
					                            date('H:i', strtotime($tdh_timein)).'*+*+*'.
					                            date('H:i', strtotime($tdh_timeout)).'*+*+*'.
					                            $tdh_break.'*+*+*'.
					                            $tdh_hours.'*+*+*'.
					                            $tdh_status.'*+*+*'.
					                            $tdh_privileges.'*+*+*'.
					                            $historycnt.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';
		                        }	

	                        	echo'
	                        </div>
	                    </li>

					';
					
				}

			}else{

				echo '
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$searchschedule.'</b> in the List.</p>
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

	if($master_key === 'modalmastefiledutyhoursConfirmationEvent'){

		$tdh_id 		= $_POST["tdh_id"];
		$tdh_particular = trim(htmlspecialchars($_POST["tdh_particular"], ENT_QUOTES));
		$tdh_timein 	= $_POST["tdh_timein"];
		$tdh_timeout 	= $_POST["tdh_timeout"];
		$tdh_break 		= $_POST["tdh_break"];
		$tdh_hours 		= $_POST["tdh_hours"];
		$tdh_status 	= $_POST["tdh_status"];
		$tdh_privileges = $_POST["tdh_privileges"];
		$tdh_serial 	= 'tdh'.substr(uniqid(), 5, 8);

		if($tdh_id == 0){

			$q_dutyhourscnt = "SELECT COUNT(*) FROM masterfile_tdutyhours WHERE tdh_timein='$tdh_timein' and tdh_timeout='$tdh_timeout' 
							and tdh_break='$tdh_break' and tdh_privileges='$tdh_privileges' and tdh_particular='$tdh_particular'"; 
			$r_dutyhourscnt = mysqli_query($conhris,$q_dutyhourscnt) or die(mysql_error());
			$d_dutyhourscnt = mysqli_fetch_row($r_dutyhourscnt);

			if($d_dutyhourscnt[0] == 0){

				$q_intdutyhours = "INSERT INTO masterfile_tdutyhours VALUES(null,'$tdh_serial','$tdh_particular','$tdh_timein','$tdh_timeout',
								'$tdh_break','$tdh_hours','$tdh_status','$tdh_privileges','$tdh_createdBy','$tdh_createdAt','$tdh_modifiedBy',
								'$tdh_modifiedAt')";
				$r_intdutyhours = mysqli_query($conhris,$q_intdutyhours) or die(mysql_error());
				echo "success";
			}else{
				echo "duplicate";
			}

		}else{

			$q_uptdutyhours = "UPDATE masterfile_tdutyhours SET tdh_particular='$tdh_particular', tdh_timein='$tdh_timein', 
							tdh_timeout='$tdh_timeout', tdh_break='$tdh_break',  tdh_hours='$tdh_hours', tdh_status='$tdh_status', 
							tdh_privileges='$tdh_privileges', tdh_modifiedBy='$tdh_modifiedBy', tdh_modifiedAt='$tdh_modifiedAt' 
							WHERE tdh_id='$tdh_id'";
			$r_uptdutyhours = mysqli_query($conhris,$q_uptdutyhours) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'modalmastefiledutyhoursConfirmationRemoveEvent'){

		$tdh_id 		= $_POST["tdh_id"];
		$q_deltdutyhours = "DELETE FROM masterfile_tdutyhours WHERE tdh_id='$tdh_id'";
		$r_deltdutyhours = mysqli_query($conhris,$q_deltdutyhours) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'periodtotalhours'){

		date_default_timezone_set("Asia/Manila");
		$periodDate 	= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodStartDate"])));
		$periodtimeIn 	= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodStartTime"])));
		$periodtimeOut 	= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodEndTime"])));
		$tdh_break 		= $_POST["tdh_break"];

		$periodTimeOne 	= date('Y-m-d H:i:s', strtotime($periodDate.' '.$periodtimeIn));
		$periodTimeTwo 	= date('Y-m-d H:i:s', strtotime($periodDate.' '.$periodtimeOut));

		if($periodTimeTwo < $periodTimeOne){

			echo "0";

		}else{
			 
			$start_datetime 	= new DateTime($periodTimeOne); 
			$diff 				= $start_datetime->diff(new DateTime($periodTimeTwo));
			$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2) - $tdh_break;
			if($tempTotalConsume <= 0){
				echo "0";
			}else{
				echo number_format($tempTotalConsume,2);
			}

		}

	}

	include("conn_close.php");
	
 ?>