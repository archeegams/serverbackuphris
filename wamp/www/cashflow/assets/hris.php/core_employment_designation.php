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
	$epos_createdBy 	= $_SESSION['hris_EmpID'];
	$epos_createdAt 	= date('Y/m/d H:i:s');
	$epos_modifiedBy 	= $_SESSION['hris_EmpID'];
	$epos_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idDesignationlist'){

		$idSearchDesignation 	= $_POST['idSearchDesignation'];
		$epos_compID 			= $_POST['epos_compID'];
		if($epos_compID == 0){

			$q_empPosition 	= "SELECT * FROM masterfile_position as mpos, employmentposition as epos, company as comp WHERE 
							mpos.mpos_id=epos.epos_mposID and epos.epos_compID=comp.comp_id and 
							(mpos.mpos_particular LIKE '%".$idSearchDesignation."%') order by epos.epos_status asc, mpos.mpos_particular asc";

		}else{

			$q_empPosition 	= "SELECT * FROM masterfile_position as mpos, employmentposition as epos, company as comp WHERE 
							mpos.mpos_id=epos.epos_mposID and epos.epos_compID=comp.comp_id and comp.comp_id='$epos_compID' and 
							(mpos.mpos_particular LIKE '%".$idSearchDesignation."%') order by epos.epos_status asc, mpos.mpos_particular asc";

		}
		
		$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
		$d_empPosition	= mysqli_num_rows($r_empPosition);
		if($d_empPosition > 0 ){
			while($d_empPosition = mysqli_fetch_assoc($r_empPosition)) {

				$epos_id 			= $d_empPosition['epos_id'];
				$comp_id 			= $d_empPosition['comp_id'];
				$mpos_id 			= $d_empPosition['mpos_id'];
				$epos_serial 		= $d_empPosition['epos_serial'];
				$mpos_particular 	= $d_empPosition['mpos_particular'];
				$epos_status 		= $d_empPosition['epos_status'];
				$epos_profID 		= $d_empPosition['epos_profID'];
				$epos_mpostID 		= $d_empPosition['epos_mpostID'];
				$epos_confCategory 	= $d_empPosition['epos_confCategory'];
				// $epos_mdivID 		= $d_empPosition['epos_mdivID'];
				$comp_name 			= $d_empPosition['comp_name'];
				$imagesource 		= "../assets/images/hris.icon/hris.company.png";

				$q_profiling = "SELECT * FROM masterfile_profiling WHERE prof_id='$epos_profID'";
				$r_profiling = mysqli_query($conhris,$q_profiling) or die(mysql_error());
				$d_profiling = mysqli_num_rows($r_profiling);
				if($d_profiling > 0 ){
					while($d_profiling = mysqli_fetch_assoc($r_profiling)) {
						$epos_profName = ucwords(strtolower($d_profiling['prof_particular']));
					}
				}else{
					$epos_profName = "Unknown";
				}

				$q_positionType = "SELECT * FROM masterfile_positiontype WHERE mpost_id='$epos_mpostID'";
				$r_positionType = mysqli_query($conhris,$q_positionType) or die(mysql_error());
				$d_positionType = mysqli_num_rows($r_positionType);
				if($d_positionType > 0 ){
					while($d_positionType = mysqli_fetch_assoc($r_positionType)) {
						$mpost_particular = strtoupper($d_positionType['mpost_particular']);
					}
				}else{
					$mpost_particular = "Unknown";
				}

				$q_rcount = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_mposID='$mpos_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

	            if($epos_status === "inactive"){

	            	$bgcolor 	= "danger";

	            }else if($epos_status === "active"){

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
                                <a href="#'.$epos_id.'" 
                                	id="idEmployee*+*+*'.$epos_id.'*+*+*'.$mpos_particular.'" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$mpos_particular.' • '.$epos_profName.'</p>
                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> 
                                	'.strtoupper($comp_name).' • '.$mpost_particular.' • '.strtoupper($epos_confCategory).'</div>
                            </div>';

                            if($configCategory === "superadministrator"){

	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $epos_id.'*+*+*'.
			                            strtoupper($mpos_particular).'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $epos_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $epos_id.'*+*+*'.
			                            strtoupper($mpos_particular).'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $epos_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                        }else{

	                        	echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $epos_id.'*+*+*'.
			                            strtoupper($mpos_particular).'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $epos_status.'">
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
                                        <p class="text-muted mb-0">We did not find any <b class="text-danger">'.$idSearchDesignation.'</b> Designation in the List.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewDesignationModalConfirmationEvent'){

		$epos_id 			= $_POST['epos_id'];
		$epos_compID 		= $_POST['epos_compID'];
		$epos_mposID 		= $_POST['epos_mposID'];
		$epos_profID 		= $_POST['epos_profID'];
		$epos_mpostID 		= $_POST['epos_mpostID'];
		$epos_status 		= $_POST['epos_status'];
		$epos_headmposID 	= $_POST['epos_headmposID'];
		$epos_deputymposID 	= $_POST['epos_deputymposID'];
		$epos_confCategory 	= $_POST['epos_confCategory'];
		$epos_serial 		= 'epos'.substr(uniqid(), 5, 8);

		if($epos_id == 0){

			$q_posCount = "SELECT count(*) FROM employmentposition WHERE epos_compID='$epos_compID' 
						and epos_mposID='$epos_mposID'";
			$r_posCount = mysqli_query($conhris,$q_posCount) or die(mysql_error());
			$d_posCount = mysqli_fetch_row($r_posCount);

			if($d_posCount[0] == 0){

				$q_empPosition 	= "INSERT INTO employmentposition VALUES(null,'$epos_serial','$epos_compID',
								'$epos_mposID','$epos_profID','$epos_mpostID','$epos_headmposID',
								'$epos_deputymposID','$epos_confCategory','$epos_status','$epos_createdBy',
								'$epos_createdAt','$epos_modifiedBy','$epos_modifiedAt')";
				$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";
				
			}

		}else{

			$q_empPosition  = "UPDATE employmentposition SET epos_profID='$epos_profID', epos_mpostID='$epos_mpostID', 
							epos_headmposID='$epos_headmposID', epos_deputymposID='$epos_deputymposID', 
							epos_confCategory='$epos_confCategory', epos_status='$epos_status', 
							epos_modifiedBy='$epos_modifiedBy', epos_modifiedAt='$epos_modifiedAt' WHERE epos_id='$epos_id'";
			$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
			echo "altered";

		}

		
	}

	if($master_key === 'idDesignationlistEdit'){

		$epos_id 		= $_POST['epos_id'];
		$q_empPosition 	= "SELECT * FROM employmentposition WHERE epos_id='$epos_id'";
		$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
		$d_empPosition	= mysqli_num_rows($r_empPosition);
		if($d_empPosition > 0 ){
			while($d_empPosition = mysqli_fetch_assoc($r_empPosition)) {

				$epos_id 			= $d_empPosition['epos_id'];
				$epos_compID 		= $d_empPosition['epos_compID'];
				$epos_mposID 		= $d_empPosition['epos_mposID'];
				$epos_profID 		= $d_empPosition['epos_profID'];
				$epos_mpostID 		= $d_empPosition['epos_mpostID'];
				$epos_headmposID 	= $d_empPosition['epos_headmposID'];
				$epos_deputymposID 	= $d_empPosition['epos_deputymposID'];
				$epos_status 		= $d_empPosition['epos_status'];
				$epos_confCategory 	= $d_empPosition['epos_confCategory'];

				$q_profiling = "SELECT * FROM masterfile_profiling WHERE prof_id='$epos_profID'";
				$r_profiling = mysqli_query($conhris,$q_profiling) or die(mysql_error());
				$d_profiling = mysqli_num_rows($r_profiling);
				if($d_profiling > 0 ){
					while($d_profiling = mysqli_fetch_assoc($r_profiling)) {
						$epos_profName = strtoupper($d_profiling['prof_particular']);
					}
				}

				$q_positionType = "SELECT * FROM masterfile_positiontype WHERE mpost_id='$epos_mpostID'";
				$r_positionType = mysqli_query($conhris,$q_positionType) or die(mysql_error());
				$d_positionType = mysqli_num_rows($r_positionType);
				if($d_positionType > 0 ){
					while($d_positionType = mysqli_fetch_assoc($r_positionType)) {
						$mpost_particular = strtoupper($d_positionType['mpost_particular']);
					}
				}else{
					$mpost_particular = "Unknown";
				}

				$q_company 	= "SELECT * from company WHERE comp_id='$epos_compID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$comp_name = strtoupper($d_company['comp_name']);
					}
				}else{
					$comp_name = "Select Your Company";
				}

				$q_mPosition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$epos_mposID'";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				$d_mPosition	= mysqli_num_rows($r_mPosition);
				if($d_mPosition > 0 ){
					while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {
						$epos_mposName = $d_mPosition['mpos_particular'];
					}
				}else{
					$epos_mposName = "";
				}

				$q_mPosition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$epos_headmposID'";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				$d_mPosition	= mysqli_num_rows($r_mPosition);
				if($d_mPosition > 0 ){
					while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {
						$epos_headmposName = $d_mPosition['mpos_particular'];
					}
				}else{
					$epos_headmposName = "";
				}

				$q_mPosition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$epos_deputymposID'";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				$d_mPosition	= mysqli_num_rows($r_mPosition);
				if($d_mPosition > 0 ){
					while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {
						$epos_deputymposName = $d_mPosition['mpos_particular'];
					}
				}else{
					$epos_deputymposName = "";
				}

				echo $epos_id.'*+*+*'.
					$epos_mposID.'*+*+*'.
					$epos_mposName.'*+*+*'.
					$comp_name.'*+*+*'.
					$epos_profName.'*+*+*'.
					$epos_status.'*+*+*'.
					$epos_headmposID.'*+*+*'.
					$epos_headmposName.'*+*+*'.
					$epos_deputymposID.'*+*+*'.
					$epos_deputymposName.'*+*+*'.
					$mpost_particular.'*+*+*'.
					$epos_confCategory;
			}
		}

	}

	if($master_key === 'idNewDesignationModalConfirmationRemoveEvent'){

		$epos_id 	= $_POST["epos_id"];
		$q_remove 	= "DELETE FROM employmentposition WHERE epos_id='$epos_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>