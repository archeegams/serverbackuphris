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
	$bsign_createdBy 	= $_SESSION['hris_EmpID'];
	$bsign_createdAt 	= date('Y/m/d H:i:s');
	$bsign_modifiedBy 	= $_SESSION['hris_EmpID'];
	$bsign_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idlistofBudgetSignatory'){

		$idSearchCompany 	= $_POST['idSearchCompany'];

		if($config_area === "mgc"){

			$q_mcounter = "SELECT COUNT(*) FROM company WHERE (comp_name LIKE '%".$idSearchCompany."%') and comp_status='active'
						order by comp_id asc"; 
			$q_company 	= "SELECT * FROM company WHERE (comp_name LIKE '%".$idSearchCompany."%') and comp_status='active'
						order by comp_id asc";
				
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

			$q_mcounter = "SELECT COUNT(*) FROM company WHERE comp_id in ('$selected_id') and 
						(comp_name LIKE '%".$idSearchCompany."%') and comp_status='active' order by comp_id asc"; 
			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						(comp_name LIKE '%".$idSearchCompany."%') and comp_status='active' order by comp_id asc";

		}

		$r_mcounter = mysqli_query($conhris,$q_mcounter) or die(mysql_error());
		$d_mcounter = mysqli_fetch_row($r_mcounter);
		$mncounter 	= $d_mcounter[0];

		if($mncounter == 0){
			$height = "230";
		}else if($mncounter <= 10){
			$height = $mncounter * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
			$d_company	= mysqli_num_rows($r_company);
			if($d_company > 0 ){
				while($d_company = mysqli_fetch_assoc($r_company)) {

					$comp_id 			= $d_company['comp_id'];
					$comp_serial 		= $d_company['comp_serial'];
					$comp_name 			= strtoupper($d_company['comp_name']);
					$comp_status 		= $d_company['comp_status'];
					$comp_createdBy 	= $d_company['comp_createdBy'];

					$q_bsignatory 	= "SELECT * FROM budget_signatory WHERE bsign_compID='$comp_id'";
					$r_bsignatory 	= mysqli_query($confinance,$q_bsignatory) or die(mysql_error());
					$d_bsignatory 	= mysqli_num_rows($r_bsignatory);
					if($d_bsignatory > 0 ){
						while($d_bsignatory = mysqli_fetch_assoc($r_bsignatory)) {
							$bsign_id 			= $d_bsignatory['bsign_id'];
							$bsign_serial 		= strtoupper($d_bsignatory['bsign_serial']);
							$bsign_createdBy 	= $d_bsignatory['bsign_createdBy'];
							$bsign_cutoff 		= $d_bsignatory['bsign_cutoff'];
							$bsign_signEmpID 	= $d_bsignatory['bsign_signEmpID'];
							$bsign_status 		= $d_bsignatory['bsign_status'];
						}
					}else{
						$bsign_id 			= 0;
						$bsign_serial 		= strtoupper($comp_serial);
						$bsign_createdBy 	= $comp_createdBy;
						$bsign_cutoff 		= "No Cut-off Day";
						$bsign_signEmpID 	= 0;
						$bsign_status 		= "inactive";
					}

					if($bsign_cutoff == 0){
						$bsign_cutoff 	= "No Cut-off Day";
					}

					$q_nsignatory 	= "SELECT * FROM masterfile_employee WHERE EmpID='$bsign_signEmpID'";
					$r_nsignatory 	= mysqli_query($conhris,$q_nsignatory) or die(mysql_error());
					$d_nsignatory	= mysqli_num_rows($r_nsignatory);
					if($d_nsignatory > 0 ){
						while($d_nsignatory = mysqli_fetch_assoc($r_nsignatory)) {
							$tempName 		= $d_nsignatory['FName'].' '.strtoupper(substr($d_nsignatory['MName'], 0, 1)).'. '.$d_nsignatory['LName'];
							$SignatoryName 	= ' • Signatory : '.strtoupper($tempName);
							$tempNameTest 	= $d_nsignatory['FName'].' '.$d_nsignatory['MName'].' '.$d_nsignatory['LName'];
							$SignatoryTest 	= $tempNameTest;
						}
					}else{
						$SignatoryName 	= " • Not Configure";
						$SignatoryTest 	= "Select Company Signatory";
					}

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$bsign_createdBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							$employeeName 	= $d_employee['FName'].' '.$d_employee['LName'];
							$linksource 	= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($linksource)) {
								$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}else{
						$employeeName 	= "Error";
						$imagesource 	= "../assets/images/hris.icon/hris.company.png";
					}


					$q_rcount = "SELECT COUNT(*) FROM branch WHERE comp_id='$comp_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($bsign_status === "inactive"){

		            	$bgroundColor 	= "danger";

		            }else if($bsign_status === "active"){

		            	$bgroundColor 	= "success";
		            		
		            }

					echo '
					
						<li class="list-group-item list-group-item-'.$bgroundColor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
						                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
						            </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$comp_id.'" 
	                                	id="idEmployee*+*+*'.$comp_id.'*+*+*'.$comp_name.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$comp_name.'</p>
	                                </a><div class="text-muted fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-'.$bgroundColor.'"></i> '.strtoupper($bsign_serial).''.$SignatoryName.'</div>
	                            </div>';

	                            echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="edit*+*+*'.
				                            $comp_id.'*+*+*'.
				                            $comp_name.'*+*+*'.
				                            $bsign_status.'*+*+*'.
				                            $bsign_id.'*+*+*'.
				                            $SignatoryTest.'*+*+*'.
				                            trim($bsign_cutoff).'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>

		                    	';

	                            // if($configCategory === "superadministrator"){

		                        // 	echo '

		                        // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                //             <a href="#" class="d-block text-body p-1 px-2" 
					            //                 id="edit*+*+*'.
					            //                 $comp_id.'*+*+*'.
					            //                 $comp_name.'*+*+*'.
					            //                 $comp_status.'*+*+*'.
					            //                 $d_rcount[0].'*+*+*'.
					            //                 $SignatoryTest.'">
				                //             	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                //             </a>
				                //         </div>
				                //         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                //             <a href="#" class="d-block text-body p-1 px-2" 
					            //                 id="remove*+*+*'.
					            //                 $comp_id.'*+*+*'.
					            //                 $comp_name.'*+*+*'.
					            //                 $comp_status.'*+*+*'.
					            //                 $d_rcount[0].'*+*+*'.
					            //                 $SignatoryTest.'">
				                //             	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                //             </a>
				                //         </div>

		                        // 	';

		                        // }else{

		                        	

		                        // }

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
	                                        <p class="text-muted mb-0">We did not find any '.$idSearchCompany.' in the List.</p>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

				';

			}

		echo '
        		</ul>
        	</div>
        ';

	}

	if($master_key === 'idNewBudgetSignatoryConfirmationEvent'){

		$bsign_id 			= $_POST["bsign_id"];
		$bsign_compID 		= $_POST["bsign_compID"];
		$bsign_cutoff 		= $_POST["bsign_cutoff"];
		$bsign_signEmpID 	= $_POST["bsign_signEmpID"];
		$bsign_status 		= $_POST["bsign_status"];
		$bsign_serial 		= 'bsign'.substr(uniqid(), 5, 8);

		if($bsign_id == 0){

			$q_inbsignatory = "INSERT INTO budget_signatory VALUES(null,'$bsign_serial','$bsign_compID','$bsign_cutoff','$bsign_signEmpID',
							'$bsign_status','$bsign_createdBy','$bsign_createdAt','$bsign_modifiedBy','$bsign_modifiedAt')";
			$r_inbsignatory = mysqli_query($confinance,$q_inbsignatory) or die(mysql_error());
			echo "success";

		}else{

			$q_upbsignatory = "UPDATE budget_signatory SET bsign_cutoff='$bsign_cutoff', bsign_status='$bsign_status', 
							bsign_signEmpID='$bsign_signEmpID', bsign_modifiedBy='$bsign_modifiedBy', bsign_modifiedAt='$bsign_modifiedAt' 
							WHERE bsign_id='$bsign_id'";
			$r_upbsignatory = mysqli_query($confinance,$q_upbsignatory) or die(mysql_error());
			echo "altered";

		}
	}




	// if($master_key === 'idNewBudgetSignatoryConfirmationRemoveEvent'){

	// 	$comp_id 	= $_POST["comp_id"];
	// 	$q_remove 	= "DELETE FROM company WHERE comp_id='$comp_id'";
	// 	$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
	// 	echo "Successfully Deleted!";

	// }


	include("conn_close.php");
	
 ?>