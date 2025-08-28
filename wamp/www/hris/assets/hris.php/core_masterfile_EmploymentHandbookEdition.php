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
	$hbe_createdBy 	= $_SESSION['hris_EmpID'];
	$hbe_createdAt 	= date('Y/m/d H:i:s');
	$hbe_modifiedBy = $_SESSION['hris_EmpID'];
	$hbe_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idHandbookEditionlist'){

		$idHandbookEditionSearch 	= $_POST['idHandbookEditionSearch'];

		$q_mhbeditioncnt 	= "SELECT COUNT(*) FROM masterfile_handbookedition WHERE (hbe_particular LIKE '%".$idHandbookEditionSearch."%') 
							order by hbe_status asc, hbe_particular asc"; 
		$r_mhbeditioncnt 	= mysqli_query($conhris,$q_mhbeditioncnt) or die(mysql_error());
		$d_mhbeditioncnt 	= mysqli_fetch_row($r_mhbeditioncnt);
		$counter 	= $d_mhbeditioncnt[0];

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

			$q_mhbedition 	= "SELECT * FROM masterfile_handbookedition WHERE (hbe_particular LIKE '%".$idHandbookEditionSearch."%') 
							order by hbe_status asc, hbe_particular asc";
			$r_mhbedition 	= mysqli_query($conhris,$q_mhbedition) or die(mysql_error());
			$d_mhbedition	= mysqli_num_rows($r_mhbedition);
			if($d_mhbedition > 0 ){
				while($d_mhbedition = mysqli_fetch_assoc($r_mhbedition)) {
					$hbe_id 		= $d_mhbedition['hbe_id'];
					$hbe_serial 	= $d_mhbedition['hbe_serial'];
					$hbe_particular = $d_mhbedition['hbe_particular'];
					$hbe_status 	= $d_mhbedition['hbe_status'];
					$hbe_createdBy 	= $d_mhbedition['hbe_createdBy'];
					$employeeName 	= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$hbe_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM monitoring_id WHERE mid_ID='$hbe_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($hbe_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($hbe_status === "active"){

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
	                                <a href="#'.$hbe_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$hbe_id.'*+*+*'.
	                                	$hbe_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">Edition: '.$hbe_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($hbe_serial).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $hbe_id.'*+*+*'.
					                            $hbe_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $hbe_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $hbe_id.'*+*+*'.
					                            $hbe_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $hbe_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $hbe_id.'*+*+*'.
					                            $hbe_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $hbe_status.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$idHandbookEditionSearch.' in the List.</p>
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

	if($master_key === 'idHandbookEditionModalConfirmationEvent'){

		$hbe_id 			= $_POST["hbe_id"];
		$hbe_particular 	= $_POST["hbe_particular"];
		$hbe_status 		= $_POST["hbe_status"];
		$hbe_particularTemp = strtoupper($_POST["hbe_particular"]);
		$hbe_serial 		= 'hbe'.substr(uniqid(), 5, 8);

		if($hbe_id == 0){

			$q_mhbeditioncnt = "SELECT COUNT(*) FROM masterfile_handbookedition WHERE Ucase(hbe_particular)='$hbe_particularTemp'"; 
			$r_mhbeditioncnt = mysqli_query($conhris,$q_mhbeditioncnt) or die(mysql_error());
			$d_mhbeditioncnt = mysqli_fetch_row($r_mhbeditioncnt);

			if($d_mhbeditioncnt[0] == 0){

				$q_inmhbedition = "INSERT INTO masterfile_handbookedition VALUES(null,'$hbe_serial','$hbe_particular','$hbe_status',
								'$hbe_createdBy','$hbe_createdAt','$hbe_modifiedBy','$hbe_modifiedAt')";
				$r_inmhbedition = mysqli_query($conhris,$q_inmhbedition) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upmhbedition = "UPDATE masterfile_handbookedition SET hbe_particular='$hbe_particular', hbe_status='$hbe_status', 
							hbe_modifiedBy='$hbe_modifiedBy', hbe_modifiedAt='$hbe_modifiedAt' WHERE hbe_id='$hbe_id'";
			$r_upmhbedition = mysqli_query($conhris,$q_upmhbedition) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idHandbookEditionModalRemoveEvent'){

		$hbe_id 			= $_POST["hbe_id"];
		$q_delmhbedition 	= "DELETE FROM masterfile_handbookedition WHERE hbe_id='$hbe_id'";
		$r_delmhbedition 	= mysqli_query($conhris,$q_delmhbedition) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>