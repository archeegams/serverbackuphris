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
	$mtd_createdBy 	= $_SESSION['hris_EmpID'];
	$mtd_createdAt 	= date('Y/m/d H:i:s');
	$mtd_modifiedBy = $_SESSION['hris_EmpID'];
	$mtd_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idTrainingDevlist'){

		$idSearchTrainingDev 	= $_POST['idSearchTrainingDev'];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_trainingdev WHERE (mtd_particular LIKE '%".$idSearchTrainingDev."%') 
					order by mtd_status asc, mtd_id desc"; 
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

			$q_trainingDev 	= "SELECT * FROM masterfile_trainingdev WHERE (mtd_particular LIKE '%".$idSearchTrainingDev."%') 
							order by mtd_status asc, mtd_id desc";
			$r_trainingDev 	= mysqli_query($conhris,$q_trainingDev) or die(mysql_error());
			$d_trainingDev	= mysqli_num_rows($r_trainingDev);
			if($d_trainingDev > 0 ){
				while($d_trainingDev = mysqli_fetch_assoc($r_trainingDev)) {

					$mtd_id 		= $d_trainingDev['mtd_id'];
					$mtd_serial 	= $d_trainingDev['mtd_serial'];
					$mtd_particular = $d_trainingDev['mtd_particular'];
					$mtd_status 	= $d_trainingDev['mtd_status'];
					$mtd_createdBy 	= $d_trainingDev['mtd_createdBy'];
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mtd_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM employmenttrainingdetails WHERE emptd_mtdID='$mtd_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mtd_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mtd_status === "active"){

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
	                                <a href="#'.$mtd_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mtd_id.'*+*+*'.
	                                	$mtd_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$mtd_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($mtd_serial).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mtd_id.'*+*+*'.
					                            $mtd_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtd_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mtd_id.'*+*+*'.
					                            $mtd_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtd_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mtd_id.'*+*+*'.
					                            $mtd_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtd_status.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchTrainingDev.' in the List.</p>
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

	if($master_key === 'idNewTrainingDevModalConfirmationEvent'){

		$mtd_id 				= $_POST["mtd_id"];
		$mtd_particular 		= $_POST["mtd_particular"];
		$mtd_status 			= $_POST["mtd_status"];
		$mtd_particularTemp 	= strtoupper($_POST["mtd_particular"]);
		$mtd_serial 			= 'mtd'.substr(uniqid(), 5, 8);

		if($mtd_id == 0){

			$q_trainingDevCount = "SELECT COUNT(*) FROM masterfile_trainingdev WHERE Ucase(mtd_particular)='$mtd_particularTemp'"; 
			$r_trainingDevCount = mysqli_query($conhris,$q_trainingDevCount) or die(mysql_error());
			$d_trainingDevCount = mysqli_fetch_row($r_trainingDevCount);

			if($d_trainingDevCount[0] == 0){

				$q_trainingDev 	= "INSERT INTO masterfile_trainingdev VALUES(null,'$mtd_serial','$mtd_particular','$mtd_status',
								'$mtd_createdBy','$mtd_createdAt','$mtd_modifiedBy','$mtd_modifiedAt')";
				$r_trainingDev 	= mysqli_query($conhris,$q_trainingDev) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_trainingDev  = "UPDATE masterfile_trainingdev SET mtd_particular='$mtd_particular', mtd_status='$mtd_status', 
							mtd_modifiedBy='$mtd_modifiedBy', mtd_modifiedAt='$mtd_modifiedAt' WHERE mtd_id='$mtd_id'";
			$r_trainingDev 	= mysqli_query($conhris,$q_trainingDev) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewTrainingDevModalConfirmationRemoveEvent'){

		$mtd_id 		= $_POST["mtd_id"];
		$q_remove 	= "DELETE FROM masterfile_trainingdev WHERE mtd_id='$mtd_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>