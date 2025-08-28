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
	$mac_createdBy 	= $_SESSION['hris_EmpID'];
	$mac_createdAt 	= date('Y/m/d H:i:s');
	$mac_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mac_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idAllowancelist'){

		$idSearchAllowance 	= $_POST['idSearchAllowance'];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_allowancestype WHERE (mac_particular LIKE '%".$idSearchAllowance."%') 
					order by mac_status asc, mac_particular asc limit 0,50"; 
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

			$q_allowances 	= "SELECT * FROM masterfile_allowancestype WHERE (mac_particular LIKE '%".$idSearchAllowance."%') 
							order by mac_status asc, mac_particular asc limit 0,50";
			$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());
			$d_allowances	= mysqli_num_rows($r_allowances);
			if($d_allowances > 0 ){
				while($d_allowances = mysqli_fetch_assoc($r_allowances)) {

					$mac_id 		= $d_allowances['mac_id'];
					$mac_serial 	= $d_allowances['mac_serial'];
					$mac_type 		= $d_allowances['mac_type'];
					$mac_particular = $d_allowances['mac_particular'];
					$mac_status 	= $d_allowances['mac_status'];
					$mac_createdBy 	= $d_allowances['mac_createdBy'];
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mac_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM employmentallowances WHERE empa_macID='$mac_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mac_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mac_status === "active"){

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
	                                <a href="#'.$mac_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mac_id.'*+*+*'.
	                                	$mac_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$mac_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">Type : '.ucwords($mac_type).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mac_id.'*+*+*'.
					                            $mac_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mac_status.'*+*+*'.
					                            $mac_type.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mac_id.'*+*+*'.
					                            $mac_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mac_status.'*+*+*'.
					                            $mac_type.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mac_id.'*+*+*'.
					                            $mac_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mac_status.'*+*+*'.
					                            $mac_type.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchAllowance.' in the List.</p>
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

	if($master_key === 'idNewAllowanceModalConfirmationEvent'){

		$mac_id 			= $_POST["mac_id"];
		$mac_particular 	= $_POST["mac_particular"];
		$mac_status 		= $_POST["mac_status"];
		$mac_type 			= $_POST["mac_type"];
		$mac_particularTemp = strtoupper($_POST["mac_particular"]);
		$mac_serial 		= 'mac'.substr(uniqid(), 5, 8);

		if($mac_id == 0){

			$q_allowancesCount = "SELECT COUNT(*) FROM masterfile_allowancestype WHERE Ucase(mac_particular)='$mac_particularTemp'"; 
			$r_allowancesCount = mysqli_query($conhris,$q_allowancesCount) or die(mysql_error());
			$d_allowancesCount = mysqli_fetch_row($r_allowancesCount);

			if($d_allowancesCount[0] == 0){

				$q_allowances 	= "INSERT INTO masterfile_allowancestype VALUES(null,'$mac_serial','$mac_particular','$mac_type',
								'$mac_status','$mac_createdBy','$mac_createdAt','$mac_modifiedBy','$mac_modifiedAt')";
				$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_allowances  	= "UPDATE masterfile_allowancestype SET mac_particular='$mac_particular', mac_type='$mac_type', 
							mac_status='$mac_status', mac_modifiedBy='$mac_modifiedBy', mac_modifiedAt='$mac_modifiedAt' 
							WHERE mac_id='$mac_id'";
			$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewAllowanceModalConfirmationRemoveEvent'){

		$mac_id 		= $_POST["mac_id"];
		$q_remove 	= "DELETE FROM masterfile_allowancestype WHERE mac_id='$mac_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>