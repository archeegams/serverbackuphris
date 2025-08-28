<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mpbt_createdBy 	= $_SESSION['hris_EmpID'];
	$mpbt_createdAt 	= date('Y/m/d H:i:s');
	$mpbt_modifiedBy = $_SESSION['hris_EmpID'];
	$mpbt_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'listofmasterfilePassbooktype'){

		$mpbttypesearch = $_POST['mpbttypesearch'];
		$q_mpbttypecnt = "SELECT COUNT(*) FROM masterfile_passbooktype WHERE (mpbt_particular LIKE '%".$mpbttypesearch."%') 
						order by mpbt_status asc, mpbt_particular asc limit 0,30"; 
		$r_mpbttypecnt = mysqli_query($confinance,$q_mpbttypecnt) or die(mysql_error());
		$d_mpbttypecnt = mysqli_fetch_row($r_mpbttypecnt);
		$mpbttypecount = $d_mpbttypecnt[0];

		if($mpbttypecount == 0){
			$height = "230";
		}else if($mpbttypecount <= 10){
			$height = $mpbttypecount * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_mpbttype = "SELECT * FROM masterfile_passbooktype WHERE (mpbt_particular LIKE '%".$mpbttypesearch."%') 
						order by mpbt_status asc, mpbt_particular asc limit 0,30";
			$r_mpbttype = mysqli_query($confinance,$q_mpbttype) or die(mysql_error());
			$d_mpbttype	= mysqli_num_rows($r_mpbttype);
			if($d_mpbttype > 0 ){
				while($d_mpbttype = mysqli_fetch_assoc($r_mpbttype)) {

					$mpbt_id 			= $d_mpbttype['mpbt_id'];
					$mpbt_serial 		= $d_mpbttype['mpbt_serial'];
					$mpbt_particular 	= $d_mpbttype['mpbt_particular'];
					$mpbt_status 		= $d_mpbttype['mpbt_status'];
					$mpbt_createdBy 	= $d_mpbttype['mpbt_createdBy'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mpbt_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM masterfile_passbooktype WHERE mpbt_id='$mpbt_id'"; 
					$r_rcount = mysqli_query($confinance,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mpbt_status === "inactive"){
		            	$bgcolor 	= "danger";
		            }else if($mpbt_status === "active"){
		            	$bgcolor 	= "success";
		            }

		            // strtoupper($mpbt_serial).' • '.$mpbt_id.'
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
	                                <a href="#'.$mpbt_id.'" class="p-0"
	                                	id="idEmployee*+*+*'.
	                                	$mpbt_id.'*+*+*'.
			                            $mpbt_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mpbt_status.'">
	                                	<p class="fw-medium text-truncate mb-0">'.$mpbt_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate"><i class="ri-bank-line align-bottom text-info"></i> '.
	                                	strtoupper($mpbt_serial).'
	                                </div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mpbt_id.'*+*+*'.
					                            $mpbt_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpbt_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mpbt_id.'*+*+*'.
					                            $mpbt_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpbt_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mpbt_id.'*+*+*'.
					                            $mpbt_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpbt_status.'">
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
	                                        <p class="text-muted mb-0">We did not find any '.$mpbttypesearch.' in the List.</p>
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

	if($master_key === 'idmpassbooktypeModalConfirmationEvent'){

		$mpbt_id 			= $_POST["mpbt_id"];
		$mpbt_particular 	= $_POST["mpbt_particular"];
		$mpbt_status 		= $_POST["mpbt_status"];
		$mpbt_tparticular 	= strtoupper($_POST["mpbt_particular"]);
		$mpbt_serial 		= 'mpbt'.substr(uniqid(), 5, 8);

		if($mpbt_id == 0){

			$q_mpbttypecnr = "SELECT COUNT(*) FROM masterfile_passbooktype WHERE Ucase(mpbt_particular)='$mpbt_tparticular'"; 
			$r_mpbttypecnr = mysqli_query($confinance,$q_mpbttypecnr) or die(mysql_error());
			$d_mpbttypecnr = mysqli_fetch_row($r_mpbttypecnr);

			if($d_mpbttypecnr[0] == 0){

				$q_inmpbttype 	= "INSERT INTO masterfile_passbooktype VALUES(null,'$mpbt_serial','$mpbt_particular','$mpbt_status',
								'$mpbt_createdBy','$mpbt_createdAt','$mpbt_modifiedBy','$mpbt_modifiedAt')";
				$r_inmpbttype 	= mysqli_query($confinance,$q_inmpbttype) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upmpbttype 	= "UPDATE masterfile_passbooktype SET mpbt_particular='$mpbt_particular', mpbt_status='$mpbt_status', 
							mpbt_modifiedBy='$mpbt_modifiedBy', mpbt_modifiedAt='$mpbt_modifiedAt' WHERE mpbt_id='$mpbt_id'";
			$r_upmpbttype 	= mysqli_query($confinance,$q_upmpbttype) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idmpassbooktypeModalConfirmationRemoveEvent'){

		$mpbt_id 		= $_POST["mpbt_id"];
		$q_delmpbttype = "DELETE FROM masterfile_passbooktype WHERE mpbt_id='$mpbt_id'";
		$r_delmpbttype = mysqli_query($confinance,$q_delmpbttype) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>