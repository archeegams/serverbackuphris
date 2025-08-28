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
	$sh_createdBy 	= $_SESSION['hris_EmpID'];
	$sh_createdAt 	= date('Y/m/d H:i:s');
	$sh_modifiedBy = $_SESSION['hris_EmpID'];
	$sh_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idSeriesHeaderlist'){

		if($config_area === "mgc"){

			$q_seriesHeader = "SELECT * FROM seriesheader WHERE sh_remarks='publish'";
			
		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}
			
			$q_seriesHeader = "SELECT * FROM seriesheader WHERE sh_remarks='publish' and sh_compID in ('$selected_id')";

		}

		// $q_seriesHeader = "SELECT * FROM seriesheader WHERE sh_remarks='publish'";
		$r_seriesHeader = mysqli_query($conaccountform,$q_seriesHeader) or die(mysql_error());
		$d_seriesHeader	= mysqli_num_rows($r_seriesHeader);
		if($d_seriesHeader > 0 ){
			while($d_seriesHeader = mysqli_fetch_assoc($r_seriesHeader)) {

				$sh_id 			= $d_seriesHeader['sh_id'];
				$sh_serial 		= strtoupper($d_seriesHeader['sh_serial']);
				$sh_periodDate 	= strtoupper(date('YMd', strtotime($d_seriesHeader['sh_periodDate'])));
				$sh_compID 		= $d_seriesHeader['sh_compID'];
				$sh_branchID 	= $d_seriesHeader['sh_branchID'];
				$sh_remarks 	= $d_seriesHeader['sh_remarks'];
				$sh_createdBy 	= $d_seriesHeader['sh_createdBy'];
				$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

				$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$sh_createdBy'";
				$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$EmpName 		= "Error";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				$q_company 	= "SELECT * FROM company as comp, branch as br WHERE comp.comp_id='$sh_compID' 
							and br.branch_id='$sh_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)) {
						$comp_name = strtoupper($d_company['comp_name']).', '.$d_company['branch_name'];
					}
				}

				$q_rcount = "SELECT COUNT(*) FROM seriesheaderdetails WHERE shd_shID='$sh_id'"; 
				$r_rcount = mysqli_query($conaccountform,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);


				echo '
				
					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
						            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
						                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
						            </div>
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$sh_id.'" 
                                	id="idEmployee*+*+*" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$comp_name.'</p>
                                </a><div class="text-muted fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.$sh_serial.' • '.$sh_periodDate.' • TM#'.str_pad($sh_id, 10, '0', STR_PAD_LEFT).'</div>
                            </div>';

                            echo '

		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Confirmation">
		                            <button class="btn btn-sm btn-info" 
		                            	id="confirmation*+*+*'.
			                            $sh_id.'*+*+*'.
			                            $d_rcount[0].'*+*+*TM#'.str_pad($sh_id, 10, '0', STR_PAD_LEFT).'">
			                    		<i class="ri-user-smile-line align-bottom me-1"></i>Confirmation
			                    	</button>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Unlock to Alter">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="unlock*+*+*'.
			                            $sh_id.'*+*+*'.
			                            $d_rcount[0].'*+*+*TM#'.str_pad($sh_id, 10, '0', STR_PAD_LEFT).'">
		                            	<i class="ri-lock-unlock-line text-success align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        
                        	';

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
                                        <p class="text-muted mb-0">We did not find any Transmittal for Approval</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'idNewSeriesHeaderModalUnlockSave'){

		$sh_id 		= $_POST["sh_id"];
		$q_cancel  	= "UPDATE seriesheader SET sh_remarks='pending', sh_modifiedBy='$sh_modifiedBy', 
					sh_modifiedAt='$sh_modifiedAt', sh_publishBy='0', sh_publishAt='0000-00-00 00:00:00' 
					WHERE sh_id='$sh_id'";
		$r_cancel 	= mysqli_query($conaccountform,$q_cancel) or die(mysql_error());
		echo "Successfully Unlock!";
		
	}

	if($master_key === 'idSeriesHeaderlistConfirmation'){

		$shID 							= $_POST["shID"];
		$_SESSION['shIDConfirmation'] 	= $shID;
		echo "Successfully Add Session!";

	}


	include("conn_close.php");
	
 ?>