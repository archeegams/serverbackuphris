<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mcomp_createdBy 	= $_SESSION['hris_EmpID'];
	$mcomp_createdAt 	= date('Y/m/d H:i:s');
	$mcomp_modifiedBy = $_SESSION['hris_EmpID'];
	$mcomp_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'listofmasterfilecompany'){

		$searchmasterfilecompany = $_POST['searchmasterfilecompany'];
		$q_mcompanycnt = "SELECT COUNT(*) FROM masterfile_company WHERE (mcomp_particular LIKE '%".$searchmasterfilecompany."%') 
						order by mcomp_status asc, mcomp_particular asc limit 0,30"; 
		$r_mcompanycnt = mysqli_query($confinance,$q_mcompanycnt) or die(mysql_error());
		$d_mcompanycnt = mysqli_fetch_row($r_mcompanycnt);
		$mcompanycount = $d_mcompanycnt[0];

		if($mcompanycount == 0){
			$height = "230";
		}else if($mcompanycount <= 10){
			$height = $mcompanycount * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_mcompany = "SELECT * FROM masterfile_company WHERE (mcomp_particular LIKE '%".$searchmasterfilecompany."%') 
						order by mcomp_status asc, mcomp_particular asc limit 0,30";
			$r_mcompany = mysqli_query($confinance,$q_mcompany) or die(mysql_error());
			$d_mcompany	= mysqli_num_rows($r_mcompany);
			if($d_mcompany > 0 ){
				while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {

					$mcomp_id 			= $d_mcompany['mcomp_id'];
					$mcomp_serial 		= $d_mcompany['mcomp_serial'];
					$mcomp_particular 	= $d_mcompany['mcomp_particular'];
					$mcomp_status 		= $d_mcompany['mcomp_status'];
					$mcomp_createdBy 	= $d_mcompany['mcomp_createdBy'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mcomp_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM masterfile_passbook WHERE mpb_mcompID='$mcomp_id'"; 
					$r_rcount = mysqli_query($confinance,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mcomp_status === "inactive"){
		            	$bgcolor 	= "danger";
		            }else if($mcomp_status === "active"){
		            	$bgcolor 	= "success";
		            }

		            // strtoupper($mcomp_serial).' • '.$mcomp_id.'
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
	                                <a href="#'.$mcomp_id.'" class="p-0"
	                                	id="idEmployee*+*+*'.
	                                	$mcomp_id.'*+*+*'.
			                            $mcomp_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mcomp_status.'">
	                                	<p class="fw-medium text-truncate mb-0">'.$mcomp_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate"><i class="ri-bank-line align-bottom text-info"></i> '.
	                                	strtoupper($mcomp_serial).'
	                                </div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mcomp_id.'*+*+*'.
					                            $mcomp_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mcomp_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mcomp_id.'*+*+*'.
					                            $mcomp_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mcomp_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mcomp_id.'*+*+*'.
					                            $mcomp_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mcomp_status.'">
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
	                                        <p class="text-muted mb-0">We did not find any '.$searchmasterfilecompany.' in the List.</p>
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

	if($master_key === 'showmasterfilecompanymodalConfirmationEvent'){

		$mcomp_id 			= $_POST["mcomp_id"];
		$mcomp_particular 	= $_POST["mcomp_particular"];
		$mcomp_status 		= $_POST["mcomp_status"];
		$mcomp_tparticular 	= strtoupper($_POST["mcomp_particular"]);
		$mcomp_serial 		= 'comp'.substr(uniqid(), 5, 8);

		if($mcomp_id == 0){

			$q_mcompanycnr = "SELECT COUNT(*) FROM masterfile_company WHERE Ucase(mcomp_particular)='$mcomp_tparticular'"; 
			$r_mcompanycnr = mysqli_query($confinance,$q_mcompanycnr) or die(mysql_error());
			$d_mcompanycnr = mysqli_fetch_row($r_mcompanycnr);

			if($d_mcompanycnr[0] == 0){

				$q_inmcompany 	= "INSERT INTO masterfile_company VALUES(null,'$mcomp_serial','$mcomp_particular','$mcomp_status',
								'$mcomp_createdBy','$mcomp_createdAt','$mcomp_modifiedBy','$mcomp_modifiedAt')";
				$r_inmcompany 	= mysqli_query($confinance,$q_inmcompany) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upmcompany 	= "UPDATE masterfile_company SET mcomp_particular='$mcomp_particular', mcomp_status='$mcomp_status', 
							mcomp_modifiedBy='$mcomp_modifiedBy', mcomp_modifiedAt='$mcomp_modifiedAt' WHERE mcomp_id='$mcomp_id'";
			$r_upmcompany 	= mysqli_query($confinance,$q_upmcompany) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'showmasterfilecompanymodalConfirmationRemoveEvent'){

		$mcomp_id 		= $_POST["mcomp_id"];
		$q_delmcompany = "DELETE FROM masterfile_company WHERE mcomp_id='$mcomp_id'";
		$r_delmcompany = mysqli_query($confinance,$q_delmcompany) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>