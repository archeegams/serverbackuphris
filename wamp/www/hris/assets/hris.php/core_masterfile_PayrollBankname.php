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
	$mbn_createdBy 	= $_SESSION['hris_EmpID'];
	$mbn_createdAt 	= date('Y/m/d H:i:s');
	$mbn_modifiedBy = $_SESSION['hris_EmpID'];
	$mbn_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idbankNamelist'){

		$idSearchbankName 	= $_POST['idSearchbankName'];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_bankname WHERE (mbn_particular LIKE '%".$idSearchbankName."%') 
					order by mbn_status asc, mbn_particular asc"; 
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

			$q_bankName = "SELECT * FROM masterfile_bankname WHERE (mbn_particular LIKE '%".$idSearchbankName."%') 
						order by mbn_status asc, mbn_particular asc";
			$r_bankName = mysqli_query($conhris,$q_bankName) or die(mysql_error());
			$d_bankName	= mysqli_num_rows($r_bankName);
			if($d_bankName > 0 ){
				while($d_bankName = mysqli_fetch_assoc($r_bankName)) {

					$mbn_id 		= $d_bankName['mbn_id'];
					$mbn_serial 	= $d_bankName['mbn_serial'];
					$mbn_particular = $d_bankName['mbn_particular'];
					$mbn_code 		= $d_bankName['mbn_code'];
					$mbn_type 		= $d_bankName['mbn_type'];
					$mbn_status 	= $d_bankName['mbn_status'];
					$mbn_format 	= $d_bankName['mbn_format'];
					$mbn_createdBy 	= $d_bankName['mbn_createdBy'];
					$employeeName 	= "Admin";
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mbn_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM payroll_atmnumber WHERE atm_mbnID='$mbn_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mbn_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mbn_status === "active"){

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
	                                <a href="#'.$mbn_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mbn_id.'*+*+*'.
	                                	$mbn_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$mbn_particular.', '.strtoupper($mbn_type).'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($mbn_serial).' * '.strtoupper($mbn_format).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mbn_id.'*+*+*'.
					                            $mbn_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mbn_status.'*+*+*'.
					                            $mbn_code.'*+*+*'.
					                            $mbn_format.'*+*+*'.
					                            $mbn_type.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mbn_id.'*+*+*'.
					                            $mbn_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mbn_status.'*+*+*'.
					                            $mbn_code.'*+*+*'.
					                            $mbn_format.'*+*+*'.
					                            $mbn_type.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mbn_id.'*+*+*'.
					                            $mbn_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mbn_status.'*+*+*'.
					                            $mbn_code.'*+*+*'.
					                            $mbn_format.'*+*+*'.
					                            $mbn_type.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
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
					<li class="list-group-item border-bottom border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$idSearchbankName.'</b> in the List.</p>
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

	if($master_key === 'idNewbankNameModalConfirmationEvent'){

		$mbn_id 			= $_POST["mbn_id"];
		$mbn_particular 	= $_POST["mbn_particular"];
		$mbn_status 		= $_POST["mbn_status"];
		$mbn_code 			= $_POST["mbn_code"];
		$mbn_type 			= $_POST["mbn_type"];
		$mbn_particularTemp = strtoupper($_POST["mbn_particular"]);
		$mbn_format 		= $_POST["mbn_format"];
		$mbn_serial 		= 'mbn'.substr(uniqid(), 5, 8);

		if($mbn_id == 0){

			$q_banknamecnt = "SELECT COUNT(*) FROM masterfile_bankname WHERE Ucase(mbn_particular)='$mbn_particularTemp'"; 
			$r_banknamecnt = mysqli_query($conhris,$q_banknamecnt) or die(mysql_error());
			$d_banknamecnt = mysqli_fetch_row($r_banknamecnt);

			if($d_banknamecnt[0] == 0){

				$q_bankName = "INSERT INTO masterfile_bankname VALUES(null,'$mbn_serial','$mbn_code','$mbn_particular','$mbn_format','$mbn_type',
							'$mbn_status','$mbn_createdBy','$mbn_createdAt','$mbn_modifiedBy','$mbn_modifiedAt')";
				$r_bankName = mysqli_query($conhris,$q_bankName) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_bankName = "UPDATE masterfile_bankname SET mbn_code='$mbn_code', mbn_particular='$mbn_particular', mbn_format='$mbn_format', 
						mbn_type='$mbn_type', mbn_status='$mbn_status', mbn_modifiedBy='$mbn_modifiedBy', mbn_modifiedAt='$mbn_modifiedAt' 
						WHERE mbn_id='$mbn_id'";
			$r_bankName = mysqli_query($conhris,$q_bankName) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewbankNameModalConfirmationRemoveEvent'){

		// $q_remove 	= "DELETE FROM masterfile_bankname WHERE mbn_id='$mbn_id'";
		// $r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		$mbn_id 	= $_POST["mbn_id"];
		$q_bankName = "UPDATE masterfile_bankname SET mbn_status='inactive', mbn_modifiedBy='$mbn_modifiedBy', mbn_modifiedAt='$mbn_modifiedAt' 
					WHERE mbn_id='$mbn_id'";
		$r_bankName = mysqli_query($conhris,$q_bankName) or die(mysql_error());
		echo "Successfully Inactive!";

	}


	include("conn_close.php");
	
 ?>