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

		$qtrackingHeader 	= "SELECT * FROM masterfile_timekeepingtrackingheader WHERE (mtkth_particular LIKE '%".$idSearchTrackingHeader."%') 
							order by mtkth_id desc";
		$rtrackingHeader 	= mysqli_query($conhris,$qtrackingHeader) or die(mysql_error());
		$dtrackingHeader	= mysqli_num_rows($rtrackingHeader);
		if($dtrackingHeader > 0 ){
			while($dtrackingHeader = mysqli_fetch_assoc($rtrackingHeader)) {

				$mtkth_id 		= $dtrackingHeader['mtkth_id'];
				$mtkth_serial 	= $dtrackingHeader['mtkth_serial'];
				$mtkth_attlog 	= $dtrackingHeader['mtkth_attlog'];
				$mtkth_particular = htmlspecialchars_decode($dtrackingHeader['mtkth_particular'], ENT_QUOTES);
				$mtkth_status 	= $dtrackingHeader['mtkth_status'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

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
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mtkth_id.'" 
                                	id="idEmployee*+*+*'.$mtkth_id.'*+*+*'.$mtkth_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mtkth_particular.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.ucwords($mtkth_attlog).' Attlog(s)</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $mtkth_id.'*+*+*'.
			                            $mtkth_particular.'*+*+*'.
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

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any '.$idSearchTrackingHeader.' in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewTrackingHeaderModalConfirmationEvent'){

		$mtkth_id 			= $_POST["mtkth_id"];
		$mtkth_particular 	= htmlspecialchars($_POST["mtkth_particular"], ENT_QUOTES);
		$mtkth_status 		= $_POST["mtkth_status"];
		$mtkth_attlog 		= $_POST["mtkth_attlog"];
		$mtkth_particularTemp = strtoupper(htmlspecialchars($_POST["mtkth_particular"], ENT_QUOTES));
		$mtkth_serial 		= 'mtkth'.substr(uniqid(), 5, 8);

		if($mtkth_id == 0){

			$qtrackingHeaderCount = "SELECT COUNT(*) FROM masterfile_timekeepingtrackingheader WHERE Ucase(mtkth_particular)='$mtkth_particularTemp'"; 
			$rtrackingHeaderCount = mysqli_query($conhris,$qtrackingHeaderCount) or die(mysql_error());
			$dtrackingHeaderCount = mysqli_fetch_row($rtrackingHeaderCount);

			if($dtrackingHeaderCount[0] == 0){

				$qtrackingHeader 	= "INSERT INTO masterfile_timekeepingtrackingheader VALUES(null,'$mtkth_serial','$mtkth_particular','$mtkth_attlog',
									'$mtkth_status','$mtkth_createdBy','$mtkth_createdAt','$mtkth_modifiedBy','$mtkth_modifiedAt')";
				$rtrackingHeader 	= mysqli_query($conhris,$qtrackingHeader) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$qtrackingHeader  = "UPDATE masterfile_timekeepingtrackingheader SET mtkth_particular='$mtkth_particular', mtkth_attlog='$mtkth_attlog', 
						mtkth_status='$mtkth_status', mtkth_modifiedBy='$mtkth_modifiedBy', mtkth_modifiedAt='$mtkth_modifiedAt' 
						WHERE mtkth_id='$mtkth_id'";
			$rtrackingHeader 	= mysqli_query($conhris,$qtrackingHeader) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idNewTrackingHeaderModalConfirmationRemoveEvent'){

		$mtkth_id 		= $_POST["mtkth_id"];
		$q_remove 	= "DELETE FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$mtkth_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>