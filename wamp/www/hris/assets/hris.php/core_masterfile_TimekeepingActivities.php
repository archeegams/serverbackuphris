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
	$mtka_createdBy 	= $_SESSION['hris_EmpID'];
	$mtka_createdAt 	= date('Y/m/d H:i:s');
	$mtka_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mtka_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idActivitieslist'){

		$idSearchActivities 	= htmlspecialchars($_POST["idSearchActivities"], ENT_QUOTES);

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_timekeepingactivities WHERE (mtka_particular LIKE '%".$idSearchActivities."%') 
					order by mtka_id desc"; 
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

			$q_activities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE (mtka_particular LIKE '%".$idSearchActivities."%') 
							order by mtka_id desc";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			$d_activities	= mysqli_num_rows($r_activities);
			if($d_activities > 0 ){
				while($d_activities = mysqli_fetch_assoc($r_activities)) {

					$mtka_id 			= $d_activities['mtka_id'];
					$mtka_serial 		= $d_activities['mtka_serial'];
					$mtka_type 			= $d_activities['mtka_type'];
					$mtka_code 			= $d_activities['mtka_code'];
					$mtka_privileges 	= $d_activities['mtka_privileges'];
					$mtka_status 		= $d_activities['mtka_status'];
					$mtka_numdays 		= $d_activities['mtka_numdays'];
					$mtka_createdBy 	= $d_activities['mtka_createdBy'];
					$mtka_particular 	= htmlspecialchars_decode($d_activities['mtka_particular'], ENT_QUOTES);
					$employeeName 		= "Admin";
					$imagesource 		= "../../motormate_hrms/dist/img/temp.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mtka_createdBy'";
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

							if($d_employee['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_rcount = "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_mtkaID='$mtka_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mtka_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mtka_status === "active"){

		            	$bgcolor 	= "success";
		            }

		            if($mtka_numdays == 0){
		            	$numberofDays = "";
		            }else{
		            	if($mtka_numdays <= 1){
		            		$numberofDays = '('.$mtka_numdays.' Day)';
		            	}else{
		            		$numberofDays = '('.$mtka_numdays.' Days)';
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
	                                <a href="#'.$mtka_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mtka_id.'*+*+*'.
	                                	$mtka_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$mtka_particular.' '.$numberofDays.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.ucwords($mtka_type).' • '.strtoupper($mtka_code).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mtka_id.'*+*+*'.
					                            $mtka_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtka_status.'*+*+*'.
					                            $mtka_type.'*+*+*'.
					                            $mtka_code.'*+*+*'.
					                            $mtka_privileges.'*+*+*'.
					                            $mtka_numdays.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mtka_id.'*+*+*'.
					                            $mtka_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtka_status.'*+*+*'.
					                            $mtka_type.'*+*+*'.
					                            $mtka_code.'*+*+*'.
					                            $mtka_privileges.'*+*+*'.
					                            $mtka_numdays.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mtka_id.'*+*+*'.
					                            $mtka_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtka_status.'*+*+*'.
					                            $mtka_type.'*+*+*'.
					                            $mtka_code.'*+*+*'.
					                            $mtka_privileges.'*+*+*'.
					                            $mtka_numdays.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchActivities.' in the List.</p>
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

	if($master_key === 'idNewActivitiesModalConfirmationEvent'){

		$mtka_id 			= $_POST["mtka_id"];
		$mtka_particular 	= htmlspecialchars($_POST["mtka_particular"], ENT_QUOTES);
		$mtka_status 		= $_POST["mtka_status"];
		$mtka_type 			= $_POST["mtka_type"];
		$particularTemp 	= strtoupper(htmlspecialchars($_POST["mtka_particular"], ENT_QUOTES));
		$mtka_serial 		= 'dep'.substr(uniqid(), 5, 8);
		$mtka_code 			= $_POST["mtka_code"];
		$mtka_privileges 	= $_POST["mtka_privileges"];
		$mtka_numdays 		= $_POST["mtka_numdays"];
		

		if($mtka_id == 0){

			$q_cntActivities = "SELECT COUNT(*) FROM masterfile_timekeepingactivities WHERE Ucase(mtka_particular)='$particularTemp'"; 
			$r_cntActivities = mysqli_query($conhris,$q_cntActivities) or die(mysql_error());
			$d_cntActivities = mysqli_fetch_row($r_cntActivities);

			if($d_cntActivities[0] == 0){

				$q_inActivities = "INSERT INTO masterfile_timekeepingactivities VALUES(null,'$mtka_serial','$mtka_code','$mtka_particular','$mtka_numdays',
								'$mtka_type','$mtka_privileges','$mtka_privileges','$mtka_status','$mtka_createdBy','$mtka_createdAt','$mtka_modifiedBy',
								'$mtka_modifiedAt')";
				$r_inActivities = mysqli_query($conhris,$q_inActivities) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upActivties  = "UPDATE masterfile_timekeepingactivities SET mtka_particular='$mtka_particular', mtka_type='$mtka_type', 
							mtka_status='$mtka_status', mtka_code='$mtka_code', mtka_particular='$mtka_particular', mtka_numdays='$mtka_numdays', 
							mtka_modifiedBy='$mtka_modifiedBy', mtka_modifiedAt='$mtka_modifiedAt' WHERE mtka_id='$mtka_id'";
			$r_upActivties 	= mysqli_query($conhris,$q_upActivties) or die(mysql_error());
			echo "altered";

		}
	}


	if($master_key === 'idNewActivitiesModalConfirmationRemoveEvent'){

		$mtka_id 		= $_POST["mtka_id"];
		$q_delActivties = "DELETE FROM masterfile_timekeepingactivities WHERE mtka_id='$mtka_id'";
		$r_delActivties = mysqli_query($conhris,$q_delActivties) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	include("conn_close.php");
	
 ?>