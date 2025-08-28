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
	$mbh_createdBy 	= $_SESSION['hris_EmpID'];
	$mbh_createdAt 	= date('Y/m/d H:i:s');
	$mbh_modifiedBy = $_SESSION['hris_EmpID'];
	$mbh_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idBenefitsHMOlist'){

		$idSearchBenefitsHMO 	= $_POST['idSearchBenefitsHMO'];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_benefitshmo WHERE (mbh_particular LIKE '%".$idSearchBenefitsHMO."%') 
					order by mbh_id asc"; 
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

			$q_benefitsHMO 	= "SELECT * FROM masterfile_benefitshmo WHERE (mbh_particular LIKE '%".$idSearchBenefitsHMO."%') 
							order by mbh_id asc";
			$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());
			$d_benefitsHMO	= mysqli_num_rows($r_benefitsHMO);
			if($d_benefitsHMO > 0 ){
				while($d_benefitsHMO = mysqli_fetch_assoc($r_benefitsHMO)) {

					$mbh_id 		= $d_benefitsHMO['mbh_id'];
					$mbh_serial 	= $d_benefitsHMO['mbh_serial'];
					$mbh_particular = $d_benefitsHMO['mbh_particular'];
					$mbh_status 	= $d_benefitsHMO['mbh_status'];
					$mbh_createdBy 	= $d_benefitsHMO['mbh_createdBy'];
					$employeeName 	= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mbh_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM employmentstatus WHERE emps_mesID='$mbh_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mbh_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mbh_status === "active"){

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
	                                <a href="#'.$mbh_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mbh_id.'*+*+*'.
	                                	$mbh_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$mbh_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($mbh_serial).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mbh_id.'*+*+*'.
					                            $mbh_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mbh_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mbh_id.'*+*+*'.
					                            $mbh_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mbh_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mbh_id.'*+*+*'.
					                            $mbh_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mbh_status.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchBenefitsHMO.' in the List.</p>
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

	if($master_key === 'idNewBenefitsHMOModalConfirmationEvent'){

		$mbh_id 				= $_POST["mbh_id"];
		$mbh_particular 		= $_POST["mbh_particular"];
		$mbh_status 			= $_POST["mbh_status"];
		$mbh_particularTemp 	= strtoupper($_POST["mbh_particular"]);
		$mbh_serial 			= 'mbh'.substr(uniqid(), 5, 8);

		if($mbh_id == 0){

			$q_benefitsHMOCount = "SELECT COUNT(*) FROM masterfile_benefitshmo WHERE Ucase(mbh_particular)='$mbh_particularTemp'"; 
			$r_benefitsHMOCount = mysqli_query($conhris,$q_benefitsHMOCount) or die(mysql_error());
			$d_benefitsHMOCount = mysqli_fetch_row($r_benefitsHMOCount);

			if($d_benefitsHMOCount[0] == 0){

				$q_benefitsHMO 	= "INSERT INTO masterfile_benefitshmo VALUES(null,'$mbh_serial','$mbh_particular','$mbh_status',
								'$mbh_createdBy','$mbh_createdAt','$mbh_modifiedBy','$mbh_modifiedAt')";
				$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_benefitsHMO  	= "UPDATE masterfile_benefitshmo SET mbh_particular='$mbh_particular', mbh_status='$mbh_status', 
							mbh_modifiedBy='$mbh_modifiedBy', mbh_modifiedAt='$mbh_modifiedAt' WHERE mbh_id='$mbh_id'";
			$r_benefitsHMO 	= mysqli_query($conhris,$q_benefitsHMO) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewBenefitsHMOModalConfirmationRemoveEvent'){

		$mbh_id 	= $_POST["mbh_id"];
		$q_remove 	= "DELETE FROM masterfile_benefitshmo WHERE mbh_id='$mbh_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>