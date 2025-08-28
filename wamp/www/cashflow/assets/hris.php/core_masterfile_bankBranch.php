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
	$mbb_createdBy 	= $_SESSION['hris_EmpID'];
	$mbb_createdAt 	= date('Y/m/d H:i:s');
	$mbb_modifiedBy = $_SESSION['hris_EmpID'];
	$mbb_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idBankBranchlist'){

		$idSearchBankBranch = $_POST['idSearchBankBranch'];
		$idCompany 			= $_POST['idCompany'];
		$idCompanyName 		= $_POST['idCompanyName'];
		if($idCompany == 0){

			$idCompanyName 	= "";
			$counter 		= 0;
			$height 		= "220";

		}else{

			$q_count 	= "SELECT COUNT(*) FROM branch WHERE comp_id='$idCompany' and branch_status='active' and 
						(branch_name LIKE '%".$idSearchBankBranch."%') order by branch_name asc"; 
			$r_count 	= mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count 	= mysqli_fetch_row($r_count);
			$counter 	= $d_count['0'];

			if($counter == 0){
				$height = "220";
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

			$q_bankbranch 	= "SELECT * FROM branch WHERE comp_id='$idCompany' and branch_status='active' and 
							(branch_name LIKE '%".$idSearchBankBranch."%') order by branch_name asc";
			$r_bankbranch 	= mysqli_query($conhris,$q_bankbranch) or die(mysql_error());
			$d_bankbranch	= mysqli_num_rows($r_bankbranch);
			if($d_bankbranch > 0 ){
				while($d_bankbranch = mysqli_fetch_assoc($r_bankbranch)) {

					$branch_id 		= $d_bankbranch['branch_id'];
					$branch_name 	= $d_bankbranch['branch_name'];

					$q_fbankbranch 	= "SELECT * FROM masterfile_bankbranch as mbb, masterfile_bankname as mbn WHERE 
									mbb.mbb_mbnID=mbn.mbn_id and mbb.mbb_branchID='$branch_id'";
					$r_fbankbranch 	= mysqli_query($confinance,$q_fbankbranch) or die(mysql_error());
					$d_fbankbranch	= mysqli_num_rows($r_fbankbranch);
					if($d_fbankbranch > 0 ){
						while($d_fbankbranch = mysqli_fetch_assoc($r_fbankbranch)) {
							$mbb_id 		= $d_fbankbranch['mbb_id'];
							$mbn_particular = $d_fbankbranch['mbn_particular'];
							$mbb_status 	= $d_fbankbranch['mbb_status'];
							$mbb_modifiedBy = $d_fbankbranch['mbb_modifiedBy'];
						}
					}else{
						$mbb_modifiedBy = 0;
						$mbb_id 		= 0;
						$mbn_particular = "Select Your Bank Name";
						$mbb_status 	= "inactive";
					}

					if($mbb_status === "active"){
						$bgcolor 	= "success";
					}else{
						$mbb_status = "active";
						$bgcolor 	= "danger";
					}

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mbb_modifiedBy'";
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
	                                <a href="#'.$mbb_id.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$branch_name.' • '.$idCompanyName.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> Bank : '.$mbn_particular.'</div>
	                            </div>';

	                            echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="edit*+*+*'.
				                            $mbb_id.'*+*+*'.
				                            strtoupper($mbn_particular).'*+*+*'.
				                            $branch_name.'*+*+*'.
				                            $mbb_status.'*+*+*'.
				                            $branch_id.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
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
	                                        <p class="text-muted mb-0">We did not find any '.$idSearchBankBranch.' in the List.</p>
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

	if($master_key === 'idNewModalBankNameConfirmationEvent'){

		$mbb_id 	= $_POST["mbb_id"];
		$branch_id 	= $_POST["branch_id"];
		$mbb_mbnID 	= $_POST["mbb_mbnID"];
		$mbb_status = $_POST["mbb_status"];
		$mbb_serial = 'mbb'.substr(uniqid(), 5, 8);

		if($mbb_id == 0){

			$q_bankbranch 	= "INSERT INTO masterfile_bankbranch VALUES(null,'$mbb_serial','$branch_id','$mbb_mbnID',
							'$mbb_status','$mbb_createdBy','$mbb_createdAt','$mbb_modifiedBy','$mbb_modifiedAt')";
			$r_bankbranch 	= mysqli_query($confinance,$q_bankbranch) or die(mysql_error());
			echo "success";

		}else{

			$q_bankbranch  	= "UPDATE masterfile_bankbranch SET mbb_mbnID='$mbb_mbnID', mbb_status='$mbb_status', 
							mbb_modifiedBy='$mbb_modifiedBy', mbb_modifiedAt='$mbb_modifiedAt' WHERE mbb_id='$mbb_id'";
			$r_bankbranch 	= mysqli_query($confinance,$q_bankbranch) or die(mysql_error());
			echo "altered";

		}

	}

	if($master_key === 'idNewModalBankNameConfirmationRemoveEvent'){

		$mbb_id 	= $_POST["mbb_id"];
		$q_remove 	= "DELETE FROM masterfile_bankbranch WHERE mbb_id='$mbb_id'";
		$r_remove 	= mysqli_query($confinance,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>