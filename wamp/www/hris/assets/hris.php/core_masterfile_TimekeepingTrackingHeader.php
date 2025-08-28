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
	$mtkth_createdBy 	= $_SESSION['hris_EmpID'];
	$mtkth_createdAt 	= date('Y/m/d H:i:s');
	$mtkth_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mtkth_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idTrackingHeaderlist'){

		$idSearchTrackingHeader 	= htmlspecialchars($_POST["idSearchTrackingHeader"], ENT_QUOTES);

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_timekeepingtrackingheader WHERE (mtkth_particular LIKE '%".$idSearchTrackingHeader."%') 
					order by mtkth_status asc"; 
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

			$qtrackingHeader 	= "SELECT * FROM masterfile_timekeepingtrackingheader WHERE (mtkth_particular LIKE '%".$idSearchTrackingHeader."%') 
								order by mtkth_status asc";
			$rtrackingHeader 	= mysqli_query($conhris,$qtrackingHeader) or die(mysql_error());
			$dtrackingHeader	= mysqli_num_rows($rtrackingHeader);
			if($dtrackingHeader > 0 ){
				while($dtrackingHeader = mysqli_fetch_assoc($rtrackingHeader)) {

					$mtkth_id 			= $dtrackingHeader['mtkth_id'];
					$mtkth_serial 		= $dtrackingHeader['mtkth_serial'];
					$mtkth_attlog 		= $dtrackingHeader['mtkth_attlog'];
					$mtkth_privileges 	= $dtrackingHeader['mtkth_privileges'];
					$mtkth_particular 	= htmlspecialchars_decode($dtrackingHeader['mtkth_particular'], ENT_QUOTES);
					$mtkth_status 		= $dtrackingHeader['mtkth_status'];
					$mtkth_createdBy 	= $dtrackingHeader['mtkth_createdBy'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mtkth_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM timekeepingtracking WHERE tktr_mtkthID='$mtkth_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mtkth_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mtkth_status === "active"){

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
	                                <a href="#'.$mtkth_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mtkth_id.'*+*+*'.
	                                	$mtkth_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$mtkth_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.ucwords($mtkth_attlog).' Logs, '.$mtkth_privileges.'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mtkth_id.'*+*+*'.
					                            $mtkth_particular.'*+*+*'.
					                            $mtkth_privileges.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtkth_status.'*+*+*'.
					                            $mtkth_attlog.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mtkth_id.'*+*+*'.
					                            $mtkth_particular.'*+*+*'.
					                            $mtkth_privileges.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtkth_status.'*+*+*'.
					                            $mtkth_attlog.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mtkth_id.'*+*+*'.
					                            $mtkth_particular.'*+*+*'.
					                            $mtkth_privileges.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mtkth_status.'*+*+*'.
					                            $mtkth_attlog.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchTrackingHeader.' in the List.</p>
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

	if($master_key === 'idNewTrackingHeaderModalConfirmationEvent'){

		$mtkth_id 			= $_POST["mtkth_id"];
		$mtkth_particular 	= htmlspecialchars($_POST["mtkth_particular"], ENT_QUOTES);
		$mtkth_status 		= $_POST["mtkth_status"];
		$mtkth_attlog 		= $_POST["mtkth_attlog"];
		$mtkth_privileges 	= $_POST["mtkth_privileges"];
		$mtkth_tparticular 	= strtoupper(htmlspecialchars($_POST["mtkth_particular"], ENT_QUOTES));
		$mtkth_serial 		= 'mtkth'.substr(uniqid(), 5, 8);

		if($mtkth_id == 0){

			$q_theadercnt = "SELECT COUNT(*) FROM masterfile_timekeepingtrackingheader WHERE Ucase(mtkth_particular)='$mtkth_tparticular'"; 
			$r_theadercnt = mysqli_query($conhris,$q_theadercnt) or die(mysql_error());
			$d_theadercnt = mysqli_fetch_row($r_theadercnt);

			if($d_theadercnt[0] == 0){

				$q_intheader 	= "INSERT INTO masterfile_timekeepingtrackingheader VALUES(null,'$mtkth_serial','$mtkth_particular','$mtkth_attlog',
								'$mtkth_privileges','$mtkth_status','$mtkth_createdBy','$mtkth_createdAt','$mtkth_modifiedBy','$mtkth_modifiedAt')";
				$r_intheader 	= mysqli_query($conhris,$q_intheader) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uptheader  	= "UPDATE masterfile_timekeepingtrackingheader SET mtkth_particular='$mtkth_particular', mtkth_attlog='$mtkth_attlog', 
							mtkth_privileges='$mtkth_privileges', mtkth_status='$mtkth_status', mtkth_modifiedBy='$mtkth_modifiedBy', 
							mtkth_modifiedAt='$mtkth_modifiedAt' WHERE mtkth_id='$mtkth_id'";
			$r_uptheader 	= mysqli_query($conhris,$q_uptheader) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewTrackingHeaderModalConfirmationRemoveEvent'){

		$mtkth_id 		= $_POST["mtkth_id"];
		$q_deltheader 	= "DELETE FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$mtkth_id'";
		$r_deltheader 	= mysqli_query($conhris,$q_deltheader) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>