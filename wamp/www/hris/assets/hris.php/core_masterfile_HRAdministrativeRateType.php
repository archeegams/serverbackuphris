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
	$mrt_createdBy 	= $_SESSION['hris_EmpID'];
	$mrt_createdAt 	= date('Y/m/d H:i:s');
	$mrt_modifiedBy = $_SESSION['hris_EmpID'];
	$mrt_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idRateTypelist'){

		$idSearchRateType 	= $_POST['idSearchRateType'];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_ratetype WHERE (mrt_particular LIKE '%".$idSearchRateType."%') order by mrt_status asc"; 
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

			$q_rateType = "SELECT * FROM masterfile_ratetype WHERE (mrt_particular LIKE '%".$idSearchRateType."%') order by mrt_status asc";
			$r_rateType = mysqli_query($conhris,$q_rateType) or die(mysql_error());
			$d_rateType	= mysqli_num_rows($r_rateType);
			if($d_rateType > 0 ){
				while($d_rateType = mysqli_fetch_assoc($r_rateType)) {

					$mrt_id 		= $d_rateType['mrt_id'];
					$mrt_serial 	= $d_rateType['mrt_serial'];
					$mrt_particular = $d_rateType['mrt_particular'];
					$mrt_status 	= $d_rateType['mrt_status'];
					$mrt_createdBy 	= $d_rateType['mrt_createdBy'];
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mrt_createdBy'";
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


					$q_rcount = "SELECT COUNT(*) FROM employmentstatus WHERE emps_mesID='$mrt_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mrt_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mrt_status === "active"){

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
	                                <a href="#'.$mrt_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mrt_id.'*+*+*'.
	                                	$mrt_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$mrt_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($mrt_serial).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mrt_id.'*+*+*'.
					                            $mrt_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mrt_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mrt_id.'*+*+*'.
					                            $mrt_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mrt_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mrt_id.'*+*+*'.
					                            $mrt_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mrt_status.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchRateType.' in the List.</p>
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

	if($master_key === 'idNewRateTypeModalConfirmationEvent'){

		$mrt_id 				= $_POST["mrt_id"];
		$mrt_particular 		= $_POST["mrt_particular"];
		$mrt_status 			= $_POST["mrt_status"];
		$mrt_particularTemp 	= strtoupper($_POST["mrt_particular"]);
		$mrt_serial 			= 'mrt'.substr(uniqid(), 5, 8);

		if($mrt_id == 0){

			$q_rateTypeCount = "SELECT COUNT(*) FROM masterfile_ratetype WHERE Ucase(mrt_particular)='$mrt_particularTemp'"; 
			$r_rateTypeCount = mysqli_query($conhris,$q_rateTypeCount) or die(mysql_error());
			$d_rateTypeCount = mysqli_fetch_row($r_rateTypeCount);

			if($d_rateTypeCount[0] == 0){

				$q_rateType 	= "INSERT INTO masterfile_ratetype VALUES(null,'$mrt_serial','$mrt_particular','$mrt_status',
								'$mrt_createdBy','$mrt_createdAt','$mrt_modifiedBy','$mrt_modifiedAt')";
				$r_rateType 	= mysqli_query($conhris,$q_rateType) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_rateType  	= "UPDATE masterfile_ratetype SET mrt_particular='$mrt_particular', mrt_status='$mrt_status', 
							mrt_modifiedBy='$mrt_modifiedBy', mrt_modifiedAt='$mrt_modifiedAt' WHERE mrt_id='$mrt_id'";
			$r_rateType 	= mysqli_query($conhris,$q_rateType) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewRateTypeModalConfirmationRemoveEvent'){

		$mrt_id 	= $_POST["mrt_id"];
		$q_remove 	= "DELETE FROM masterfile_ratetype WHERE mrt_id='$mrt_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>