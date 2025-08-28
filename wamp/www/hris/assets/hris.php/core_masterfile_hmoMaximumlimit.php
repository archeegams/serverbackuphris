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
	$lim_createdBy 	= $_SESSION['hris_EmpID'];
	$lim_createdAt 	= date('Y/m/d H:i:s');
	$lim_modifiedBy = $_SESSION['hris_EmpID'];
	$lim_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfilemaxlimit'){

		$searchhmoamount 	= $_POST['searchhmoamount'];

		$q_hmolimitcnt 	= "SELECT COUNT(*) FROM masterfile_benefitshmolimit WHERE (lim_particular LIKE '%".$searchhmoamount."%') 
						order by lim_id asc"; 
		$r_hmolimitcnt 	= mysqli_query($conhris,$q_hmolimitcnt) or die(mysql_error());
		$d_hmolimitcnt 	= mysqli_fetch_row($r_hmolimitcnt);
		$hmolimitcount 	= $d_hmolimitcnt[0];

		if($hmolimitcount == 0){
			$height = "225";
		}else if($hmolimitcount <= 10){
			$height = $hmolimitcount * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_hmolimit = "SELECT * FROM masterfile_benefitshmolimit WHERE (lim_particular LIKE '%".$searchhmoamount."%') 
						order by lim_id asc";
			$r_hmolimit = mysqli_query($conhris,$q_hmolimit) or die(mysql_error());
			$d_hmolimit	= mysqli_num_rows($r_hmolimit);
			if($d_hmolimit > 0 ){
				while($d_hmolimit = mysqli_fetch_assoc($r_hmolimit)) {

					$lim_id 		= $d_hmolimit['lim_id'];
					$lim_serial 	= $d_hmolimit['lim_serial'];
					$lim_particular = $d_hmolimit['lim_particular'];
					$lim_status 	= $d_hmolimit['lim_status'];
					$lim_createdBy 	= $d_hmolimit['lim_createdBy'];
					$employeeName 	= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$lim_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM employmentstatus WHERE emps_mesID='$lim_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($lim_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($lim_status === "active"){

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
	                                <a href="#'.$lim_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$lim_id.'*+*+*'.
	                                	$lim_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$lim_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($lim_serial).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $lim_id.'*+*+*'.
					                            $lim_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $lim_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $lim_id.'*+*+*'.
					                            $lim_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $lim_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $lim_id.'*+*+*'.
					                            $lim_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $lim_status.'">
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
	                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">_'.$searchhmoamount.'</b> in the List.</p>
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

	if($master_key === 'modalhmomaximumlimitConfirmationEvent'){

		$lim_id 		= $_POST["lim_id"];
		$lim_particular = $_POST["lim_particular"];
		$lim_status 	= $_POST["lim_status"];
		$lim_serial 	= 'lim'.substr(uniqid(), 5, 8);

		if($lim_id == 0){

			$q_hmolimitcnt = "SELECT COUNT(*) FROM masterfile_benefitshmolimit WHERE Ucase(lim_particular)='$lim_particular'"; 
			$r_hmolimitcnt = mysqli_query($conhris,$q_hmolimitcnt) or die(mysql_error());
			$d_hmolimitcnt = mysqli_fetch_row($r_hmolimitcnt);

			if($d_hmolimitcnt[0] == 0){

				$q_inhmolimit 	= "INSERT INTO masterfile_benefitshmolimit VALUES(null,'$lim_serial','$lim_particular','$lim_status',
								'$lim_createdBy','$lim_createdAt','$lim_modifiedBy','$lim_modifiedAt')";
				$r_inhmolimit 	= mysqli_query($conhris,$q_inhmolimit) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uphmolimit  	= "UPDATE masterfile_benefitshmolimit SET lim_particular='$lim_particular', lim_status='$lim_status', 
							lim_modifiedBy='$lim_modifiedBy', lim_modifiedAt='$lim_modifiedAt' WHERE lim_id='$lim_id'";
			$r_uphmolimit 	= mysqli_query($conhris,$q_uphmolimit) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'modalhmomaximumlimitConfirmationRemoveEvent'){

		$lim_id 		= $_POST["lim_id"];
		$q_delhmolimit 	= "DELETE FROM masterfile_benefitshmolimit WHERE lim_id='$lim_id'";
		$r_delhmolimit 	= mysqli_query($conhris,$q_delhmolimit) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>