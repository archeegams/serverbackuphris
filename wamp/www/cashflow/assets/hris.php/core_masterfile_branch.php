<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	// $config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mbr_createdBy 	= $_SESSION['hris_EmpID'];
	$mbr_createdAt 	= date('Y/m/d H:i:s');
	$mbr_modifiedBy = $_SESSION['hris_EmpID'];
	$mbr_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idBranchlist'){

		$idSearchBranchName = $_POST['idSearchBranchName'];
		$idCompany 			= $_POST['idCompany'];
		$idCompanyName 		= $_POST['idCompanyName'];

		if($idCompany == 0){

			$idCompanyName 	= "";
			$counter 		= 0;
			$height 		= "230";

		}else{

			$q_brcount 	= "SELECT COUNT(*) FROM branch WHERE comp_id='$idCompany' and branch_status='active' and 
						(branch_name LIKE '%".$idSearchBranchName."%') order by branch_name asc"; 
			$r_brcount 	= mysqli_query($conhris,$q_brcount) or die(mysql_error());
			$d_brcount 	= mysqli_fetch_row($r_brcount);
			$counter 	= $d_brcount[0];

			if($counter == 0){
				$height = "230";
			}else if($counter <= 8){
				$height = $counter * 58;
			}else{
				$height = "464";
			}
			
		}

		echo '

			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">

		';

			$q_branchName 	= "SELECT * FROM branch WHERE comp_id='$idCompany' and branch_status='active' and 
							(branch_name LIKE '%".$idSearchBranchName."%') order by branch_name asc";
			$r_branchName 	= mysqli_query($conhris,$q_branchName) or die(mysql_error());
			$d_branchName	= mysqli_num_rows($r_branchName);
			if($d_branchName > 0 ){
				while($d_branchName = mysqli_fetch_assoc($r_branchName)) {

					$branch_id 		= $d_branchName['branch_id'];
					$comp_id 		= $d_branchName['comp_id'];
					$branch_name 	= $d_branchName['branch_name'];

					$q_mbranch 	= "SELECT * FROM masterfile_branch WHERE mbr_branchID='$branch_id'";
					$r_mbranch 	= mysqli_query($confinance,$q_mbranch) or die(mysql_error());
					$d_mbranch	= mysqli_num_rows($r_mbranch);
					if($d_mbranch > 0 ){
						while($d_mbranch = mysqli_fetch_assoc($r_mbranch)) {
							$mbr_id 		= $d_mbranch['mbr_id'];
							$mbr_serial 	= $d_mbranch['mbr_serial'];
							$mbr_branchID 	= $d_mbranch['mbr_branchID'];
							$mbr_status 	= $d_mbranch['mbr_status'];
							$mbr_modifiedBy = $d_mbranch['mbr_modifiedBy'];
						}
					}else{
						$mbr_id 		= 0;
						$mbr_branchID 	= 0;
						$mbr_serial 	= 'pending';
						$mbr_status 	= 'pending';
						$mbr_modifiedBy = 0;
					}

					if($mbr_status === "active"){

						$bgcolor 	= "success";

					}else if($mbr_status === "inactive"){

						$bgcolor 	= "primary";

					}else{

						$mbr_status = "pending";
						$bgcolor 	= "danger";

					}

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mbr_modifiedBy'";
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
						$EmpName 		= "Admin";
						$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					}

					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                        	<div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$mbr_id.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$branch_name.' • '.$idCompanyName.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.
	                                	strtoupper($mbr_serial).' • '.strtoupper($mbr_status).'</div>
	                            </div>';

	                            if($mbr_status === "pending"){

	                            	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Register '.$branch_name.'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="pending*+*+*'.
					                            $mbr_id.'*+*+*'.
					                            $branch_name.'*+*+*'.
					                            $comp_id.'*+*+*'.
					                            $mbr_status.'*+*+*'.
					                            $branch_id.'">
				                            	<i class="ri-add-circle-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';

	                            }else if($mbr_status === "active"){

	                            	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Deactivate '.$branch_name.'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="active*+*+*'.
					                            $mbr_id.'*+*+*'.
					                            $branch_name.'*+*+*'.
					                            $comp_id.'*+*+*'.
					                            $mbr_status.'*+*+*'.
					                            $branch_id.'">
				                            	<i class="ri-toggle-fill text-success align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';

			                    }else if($mbr_status === "inactive"){

	                            	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Activate '.$branch_name.'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="inactive*+*+*'.
					                            $mbr_id.'*+*+*'.
					                            $branch_name.'*+*+*'.
					                            $comp_id.'*+*+*'.
					                            $mbr_status.'*+*+*'.
					                            $branch_id.'">
				                            	<i class="ri-toggle-line text-info align-bottom me-1"></i>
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
	                                        <p class="text-muted mb-0">We did not find any '.$idSearchBranchName.' in the List.</p>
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

			

		// echo '#*#*#'.$counter;

	}

	if($master_key === 'idBranchlistpending'){

		$branchID 		= $_POST["branchID"];
		$branchcompID 	= $_POST["branchcompID"];
		$mbr_serial 	= 'mbr'.substr(uniqid(), 5, 8);

		$q_branchName 	= "INSERT INTO masterfile_branch VALUES(null,'$mbr_serial','$branchcompID','$branchID','active','$mbr_createdBy',
						'$mbr_createdAt','$mbr_modifiedBy','$mbr_modifiedAt')";
		$r_branchName 	= mysqli_query($confinance,$q_branchName) or die(mysql_error());

	}

	if($master_key === 'idBranchlistactive'){

		$branchID 		= $_POST["branchID"];
		$branch_mbrID 	= $_POST["branch_mbrID"];
		$mbr_serial 	= 'mbr'.substr(uniqid(), 5, 8);

		$q_branchName  	= "UPDATE masterfile_branch SET mbr_status='inactive', mbr_modifiedBy='$mbr_modifiedBy', mbr_modifiedAt='$mbr_modifiedAt' 
						WHERE mbr_id='$branch_mbrID'";
		$r_branchName 	= mysqli_query($confinance,$q_branchName) or die(mysql_error());

	}

	if($master_key === 'idBranchlistinactive'){

		$branchID 		= $_POST["branchID"];
		$branch_mbrID 	= $_POST["branch_mbrID"];
		$mbr_serial 	= 'mbr'.substr(uniqid(), 5, 8);

		$q_branchName  	= "UPDATE masterfile_branch SET mbr_status='active', mbr_modifiedBy='$mbr_modifiedBy', mbr_modifiedAt='$mbr_modifiedAt' 
						WHERE mbr_id='$branch_mbrID'";
		$r_branchName 	= mysqli_query($confinance,$q_branchName) or die(mysql_error());

	}































	if($master_key === 'idNewModalBankNameConfirmationEvent'){

		$mbr_id 	= $_POST["mbr_id"];
		$branch_id 	= $_POST["branch_id"];
		$mbr_mbnID 	= $_POST["mbr_mbnID"];
		$mbr_status = $_POST["mbr_status"];
		$mbr_serial = 'mbr'.substr(uniqid(), 5, 8);

		if($mbr_id == 0){

			$q_branchName 	= "INSERT INTO masterfile_branch VALUES(null,'$mbr_serial','$branch_id','$mbr_mbnID',
							'$mbr_status','$mbr_createdBy','$mbr_createdAt','$mbr_modifiedBy','$mbr_modifiedAt')";
			$r_branchName 	= mysqli_query($confinance,$q_branchName) or die(mysql_error());
			echo "success";

		}else{

			$q_branchName  	= "UPDATE masterfile_branch SET mbr_mbnID='$mbr_mbnID', mbr_status='$mbr_status', 
							mbr_modifiedBy='$mbr_modifiedBy', mbr_modifiedAt='$mbr_modifiedAt' WHERE mbr_id='$mbr_id'";
			$r_branchName 	= mysqli_query($confinance,$q_branchName) or die(mysql_error());
			echo "altered";

		}

	}

	if($master_key === 'idNewModalBankNameConfirmationRemoveEvent'){

		$mbr_id 	= $_POST["mbr_id"];
		$q_remove 	= "DELETE FROM masterfile_branch WHERE mbr_id='$mbr_id'";
		$r_remove 	= mysqli_query($confinance,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	include("conn_close.php");
	
 ?>