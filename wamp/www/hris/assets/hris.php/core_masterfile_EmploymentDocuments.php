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
	$mds_createdBy 	= $_SESSION['hris_EmpID'];
	$mds_createdAt 	= date('Y/m/d H:i:s');
	$mds_modifiedBy = $_SESSION['hris_EmpID'];
	$mds_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idDocumentslist'){

		$idSearchDocuments 	= $_POST['idSearchDocuments'];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_documents WHERE (mds_particular LIKE '%".$idSearchDocuments."%') 
					order by mds_status asc, mds_id desc"; 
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

			$q_Documents 	= "SELECT * FROM masterfile_documents WHERE (mds_particular LIKE '%".$idSearchDocuments."%') 
							order by mds_status asc, mds_id desc";
			$r_Documents 	= mysqli_query($conhris,$q_Documents) or die(mysql_error());
			$d_Documents	= mysqli_num_rows($r_Documents);
			if($d_Documents > 0 ){
				while($d_Documents = mysqli_fetch_assoc($r_Documents)) {

					$mds_id 		= $d_Documents['mds_id'];
					$mds_serial 	= $d_Documents['mds_serial'];
					$mds_particular = $d_Documents['mds_particular'];
					$mds_status 	= $d_Documents['mds_status'];
					$mds_createdBy 	= $d_Documents['mds_createdBy'];
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mds_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM employmentdocuments WHERE empdocs_mdsID='$mds_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mds_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mds_status === "active"){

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
	                                <a href="#'.$mds_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mds_id.'*+*+*'.
	                                	$mds_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$mds_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($mds_serial).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mds_id.'*+*+*'.
					                            $mds_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mds_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mds_id.'*+*+*'.
					                            $mds_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mds_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mds_id.'*+*+*'.
					                            $mds_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mds_status.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchDocuments.' in the List.</p>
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

	if($master_key === 'idNewDocumentsModalConfirmationEvent'){

		$mds_id 			= $_POST["mds_id"];
		$mds_particular 	= $_POST["mds_particular"];
		$mds_status 		= $_POST["mds_status"];
		$mds_particularTemp = strtoupper($_POST["mds_particular"]);
		$mds_serial 		= 'mds'.substr(uniqid(), 5, 8);

		if($mds_id == 0){

			$q_cntDocuments = "SELECT COUNT(*) FROM masterfile_documents WHERE Ucase(mds_particular)='$mds_particularTemp'"; 
			$r_cntDocuments = mysqli_query($conhris,$q_cntDocuments) or die(mysql_error());
			$d_cntDocuments = mysqli_fetch_row($r_cntDocuments);

			if($d_cntDocuments[0] == 0){

				$q_inDocuments 	= "INSERT INTO masterfile_documents VALUES(null,'$mds_serial','$mds_particular','$mds_status',
								'$mds_createdBy','$mds_createdAt','$mds_modifiedBy','$mds_modifiedAt')";
				$r_inDocuments 	= mysqli_query($conhris,$q_inDocuments) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upDocuments  = "UPDATE masterfile_documents SET mds_particular='$mds_particular', mds_status='$mds_status', 
							mds_modifiedBy='$mds_modifiedBy', mds_modifiedAt='$mds_modifiedAt' WHERE mds_id='$mds_id'";
			$r_upDocuments 	= mysqli_query($conhris,$q_upDocuments) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewDocumentsModalConfirmationRemoveEvent'){

		$mds_id 		= $_POST["mds_id"];
		$q_delDocuments = "DELETE FROM masterfile_documents WHERE mds_id='$mds_id'";
		$r_delDocuments = mysqli_query($conhris,$q_delDocuments) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>