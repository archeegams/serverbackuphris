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
	$mtkr_createdBy 	= $_SESSION['hris_EmpID'];
	$mtkr_createdAt 	= date('Y/m/d H:i:s');
	$mtkr_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mtkr_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idRemarkslist'){

		$idSearchRemarks 	= $_POST['idSearchRemarks'];
		$q_counter 	= "SELECT COUNT(*) FROM masterfile_timekeepingremarks WHERE (mtkr_particular LIKE '%".$idSearchRemarks."%') 
					order by mtkr_status asc, mtkr_particular asc"; 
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

			$q_tRemarks = "SELECT * FROM masterfile_timekeepingremarks WHERE (mtkr_particular LIKE '%".$idSearchRemarks."%') 
						order by mtkr_status asc, mtkr_particular asc";
			$r_tRemarks = mysqli_query($conhris,$q_tRemarks) or die(mysql_error());
			$d_tRemarks	= mysqli_num_rows($r_tRemarks);
			if($d_tRemarks > 0 ){
				while($d_tRemarks = mysqli_fetch_assoc($r_tRemarks)) {

					$mtkr_id 			= $d_tRemarks['mtkr_id'];
					$mtkr_serial 		= $d_tRemarks['mtkr_serial'];
					$mtkr_particular 	= $d_tRemarks['mtkr_particular'];
					$mtkr_status 		= $d_tRemarks['mtkr_status'];
					$mtkr_createdBy 	= $d_tRemarks['mtkr_createdBy'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mtkr_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_mdepID='$mtkr_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mtkr_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mtkr_status === "active"){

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
	                                <a href="#'.$mtkr_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mtkr_id.'*+*+*'.
	                                	$mtkr_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$mtkr_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($mtkr_serial).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mtkr_id.'*+*+*'.
					                            $mtkr_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtkr_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mtkr_id.'*+*+*'.
					                            $mtkr_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtkr_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mtkr_id.'*+*+*'.
					                            $mtkr_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtkr_status.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchRemarks.' in the List.</p>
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

	if($master_key === 'idNewRemarksModalConfirmationEvent'){

		$mtkr_id 				= $_POST["mtkr_id"];
		$mtkr_particular 		= $_POST["mtkr_particular"];
		$mtkr_status 			= $_POST["mtkr_status"];
		$mtkr_particularTemp 	= strtoupper($_POST["mtkr_particular"]);
		$mtkr_serial 			= 'mtkr'.substr(uniqid(), 5, 8);

		if($mtkr_id == 0){

			$q_tRemarksCount = "SELECT COUNT(*) FROM masterfile_timekeepingremarks WHERE Ucase(mtkr_particular)='$mtkr_particularTemp'"; 
			$r_tRemarksCount = mysqli_query($conhris,$q_tRemarksCount) or die(mysql_error());
			$d_tRemarksCount = mysqli_fetch_row($r_tRemarksCount);

			if($d_tRemarksCount[0] == 0){

				$q_tRemarks 	= "INSERT INTO masterfile_timekeepingremarks VALUES(null,'$mtkr_serial','$mtkr_particular','$mtkr_status',
								'$mtkr_createdBy','$mtkr_createdAt','$mtkr_modifiedBy','$mtkr_modifiedAt')";
				$r_tRemarks 	= mysqli_query($conhris,$q_tRemarks) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_tRemarks  	= "UPDATE masterfile_timekeepingremarks SET mtkr_particular='$mtkr_particular', mtkr_status='$mtkr_status', 
							mtkr_modifiedBy='$mtkr_modifiedBy', mtkr_modifiedAt='$mtkr_modifiedAt' WHERE mtkr_id='$mtkr_id'";
			$r_tRemarks 	= mysqli_query($conhris,$q_tRemarks) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewRemarksModalConfirmationRemoveEvent'){

		$mtkr_id 		= $_POST["mtkr_id"];
		$q_remove 	= "DELETE FROM masterfile_timekeepingremarks WHERE mtkr_id='$mtkr_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>