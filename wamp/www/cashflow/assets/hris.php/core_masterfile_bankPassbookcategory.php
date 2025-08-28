<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mpbc_createdBy 	= $_SESSION['hris_EmpID'];
	$mpbc_createdAt 	= date('Y/m/d H:i:s');
	$mpbc_modifiedBy = $_SESSION['hris_EmpID'];
	$mpbc_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'listofmasterfilepassbookcategory'){

		$mpbcategorysearch 	= $_POST['mpbcategorysearch'];
		$q_mpbcategorycnt 	= "SELECT COUNT(*) FROM masterfile_passbookcategory WHERE (mpbc_particular LIKE '%".$mpbcategorysearch."%') 
							order by mpbc_status asc, mpbc_particular asc limit 0,30"; 
		$r_mpbcategorycnt 	= mysqli_query($confinance,$q_mpbcategorycnt) or die(mysql_error());
		$d_mpbcategorycnt 	= mysqli_fetch_row($r_mpbcategorycnt);
		$mpbcategorycount 	= $d_mpbcategorycnt[0];

		if($mpbcategorycount == 0){
			$height = "230";
		}else if($mpbcategorycount <= 10){
			$height = $mpbcategorycount * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_mpbcategory 	= "SELECT * FROM masterfile_passbookcategory WHERE (mpbc_particular LIKE '%".$mpbcategorysearch."%') 
							order by mpbc_status asc, mpbc_particular asc limit 0,30";
			$r_mpbcategory 	= mysqli_query($confinance,$q_mpbcategory) or die(mysql_error());
			$d_mpbcategory	= mysqli_num_rows($r_mpbcategory);
			if($d_mpbcategory > 0 ){
				while($d_mpbcategory = mysqli_fetch_assoc($r_mpbcategory)) {

					$mpbc_id 			= $d_mpbcategory['mpbc_id'];
					$mpbc_serial 		= $d_mpbcategory['mpbc_serial'];
					$mpbc_particular 	= $d_mpbcategory['mpbc_particular'];
					$mpbc_status 		= $d_mpbcategory['mpbc_status'];
					$mpbc_createdBy 	= $d_mpbcategory['mpbc_createdBy'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mpbc_createdBy'";
					$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
							$imgsource 	= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($imgsource)) {
								$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}else{
						$EmpName 		= "Error";
						$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					}

					$q_rcount = "SELECT COUNT(*) FROM masterfile_passbookcategory WHERE mpbc_id='$mpbc_id'"; 
					$r_rcount = mysqli_query($confinance,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mpbc_status === "inactive"){
		            	$bgcolor 	= "danger";
		            }else if($mpbc_status === "active"){
		            	$bgcolor 	= "success";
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
	                                <a href="#'.$mpbc_id.'" class="p-0"
	                                	id="idEmployee*+*+*'.
	                                	$mpbc_id.'*+*+*'.
			                            $mpbc_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mpbc_status.'">
	                                	<p class="fw-medium text-truncate mb-0">'.$mpbc_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate"><i class="ri-bank-line align-bottom text-info"></i> '.
	                                	strtoupper($mpbc_serial).'
	                                </div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mpbc_id.'*+*+*'.
					                            $mpbc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpbc_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mpbc_id.'*+*+*'.
					                            $mpbc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpbc_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mpbc_id.'*+*+*'.
					                            $mpbc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpbc_status.'">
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
	                                        <p class="text-muted mb-0">We did not find any '.$mpbcategorysearch.' in the List.</p>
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

	if($master_key === 'idmpassbookcategoryModalConfirmationEvent'){

		$mpbc_id 			= $_POST["mpbc_id"];
		$mpbc_particular 	= $_POST["mpbc_particular"];
		$mpbc_status 		= $_POST["mpbc_status"];
		$mpbc_tparticular 	= strtoupper($_POST["mpbc_particular"]);
		$mpbc_serial 		= 'mpbc'.substr(uniqid(), 5, 8);

		if($mpbc_id == 0){

			$q_mpbcategorycnr = "SELECT COUNT(*) FROM masterfile_passbookcategory WHERE Ucase(mpbc_particular)='$mpbc_tparticular'"; 
			$r_mpbcategorycnr = mysqli_query($confinance,$q_mpbcategorycnr) or die(mysql_error());
			$d_mpbcategorycnr = mysqli_fetch_row($r_mpbcategorycnr);

			if($d_mpbcategorycnr[0] == 0){

				$q_inmpbcategory = "INSERT INTO masterfile_passbookcategory VALUES(null,'$mpbc_serial','$mpbc_particular','$mpbc_status',
								'$mpbc_createdBy','$mpbc_createdAt','$mpbc_modifiedBy','$mpbc_modifiedAt')";
				$r_inmpbcategory = mysqli_query($confinance,$q_inmpbcategory) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upmpbcategory 	= "UPDATE masterfile_passbookcategory SET mpbc_particular='$mpbc_particular', mpbc_status='$mpbc_status', 
								mpbc_modifiedBy='$mpbc_modifiedBy', mpbc_modifiedAt='$mpbc_modifiedAt' WHERE mpbc_id='$mpbc_id'";
			$r_upmpbcategory 	= mysqli_query($confinance,$q_upmpbcategory) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idmpassbookcategoryModalConfirmationRemoveEvent'){

		$mpbc_id 			= $_POST["mpbc_id"];
		$q_delmpbcategory 	= "DELETE FROM masterfile_passbookcategory WHERE mpbc_id='$mpbc_id'";
		$r_delmpbcategory 	= mysqli_query($confinance,$q_delmpbcategory) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	include("conn_close.php");
	
 ?>