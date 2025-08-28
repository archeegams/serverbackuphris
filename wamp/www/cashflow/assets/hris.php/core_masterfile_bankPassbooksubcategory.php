<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mpbsc_createdBy 	= $_SESSION['hris_EmpID'];
	$mpbsc_createdAt 	= date('Y/m/d H:i:s');
	$mpbsc_modifiedBy = $_SESSION['hris_EmpID'];
	$mpbsc_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'listofmasterfilepassbooksubcategory'){

		$mpbcID 			= $_POST['mpbcID'];
		$mpbtID 			= $_POST['mpbtID'];
		$mpbscategorysearch = $_POST['mpbscategorysearch'];

		if($mpbcID != 0 && $mpbtID != 0){
			$q_mpbscategorycnt 	= "SELECT COUNT(*) FROM masterfile_passbooksubcategory WHERE (mpbsc_particular LIKE '%".$mpbscategorysearch."%') 
								and mpbsc_mpbcID='$mpbcID' and mpbsc_mpbtID='$mpbtID' order by mpbsc_id desc limit 0,30"; 
		}else{
			$q_mpbscategorycnt 	= "SELECT COUNT(*) FROM masterfile_passbooksubcategory WHERE (mpbsc_particular LIKE '%".$mpbscategorysearch."%') 
								order by mpbsc_id desc limit 0,30"; 
		}
		
		
		$r_mpbscategorycnt 	= mysqli_query($confinance,$q_mpbscategorycnt) or die(mysql_error());
		$d_mpbscategorycnt 	= mysqli_fetch_row($r_mpbscategorycnt);
		$mpbscategorycount 	= $d_mpbscategorycnt[0];

		if($mpbscategorycount == 0){
			$height = "230";
		}else if($mpbscategorycount <= 10){
			$height = $mpbscategorycount * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($mpbcID != 0 && $mpbtID != 0){
				$q_mpbscategory = "SELECT * FROM masterfile_passbooksubcategory WHERE (mpbsc_particular LIKE '%".$mpbscategorysearch."%') 
								and mpbsc_mpbcID='$mpbcID' and mpbsc_mpbtID='$mpbtID' order by mpbsc_id desc limit 0,30"; 
			}else{
				$q_mpbscategory = "SELECT * FROM masterfile_passbooksubcategory WHERE (mpbsc_particular LIKE '%".$mpbscategorysearch."%') 
								order by mpbsc_id desc limit 0,30"; 
			}

			// $q_mpbscategory 	= "SELECT * FROM masterfile_passbooksubcategory WHERE (mpbsc_particular LIKE '%".$mpbscategorysearch."%') 
			// 				order by mpbsc_status asc, mpbsc_particular asc limit 0,30";
			$r_mpbscategory = mysqli_query($confinance,$q_mpbscategory) or die(mysql_error());
			$d_mpbscategory	= mysqli_num_rows($r_mpbscategory);
			if($d_mpbscategory > 0 ){
				while($d_mpbscategory = mysqli_fetch_assoc($r_mpbscategory)) {

					$mpbsc_id 			= $d_mpbscategory['mpbsc_id'];
					$mpbsc_serial 		= $d_mpbscategory['mpbsc_serial'];
					$mpbsc_particular 	= htmlspecialchars_decode($d_mpbscategory['mpbsc_particular'], ENT_QUOTES);			
					$mpbsc_status 		= $d_mpbscategory['mpbsc_status'];
					$mpbsc_createdBy 	= $d_mpbscategory['mpbsc_createdBy'];
					$mpbsc_mpbcID 		= $d_mpbscategory['mpbsc_mpbcID'];
					$mpbsc_mpbtID 		= $d_mpbscategory['mpbsc_mpbtID'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_mpbCategory = "SELECT * FROM masterfile_passbookcategory WHERE mpbc_id='$mpbsc_mpbcID'";
					$r_mpbCategory = mysqli_query($confinance,$q_mpbCategory) or die(mysql_error());
					$d_mpbCategory = mysqli_num_rows($r_mpbCategory);
					if($d_mpbCategory > 0 ){
						while($d_mpbCategory = mysqli_fetch_assoc($r_mpbCategory)) {
							$mpbc_particular = strtoupper($d_mpbCategory['mpbc_particular']);
						}
					}else{
						$mpbc_particular = "Unknown";
					}

					$q_mpbType = "SELECT * FROM masterfile_passbooktype WHERE mpbt_id='$mpbsc_mpbtID'";
					$r_mpbType = mysqli_query($confinance,$q_mpbType) or die(mysql_error());
					$d_mpbType = mysqli_num_rows($r_mpbType);
					if($d_mpbType > 0 ){
						while($d_mpbType = mysqli_fetch_assoc($r_mpbType)) {
							$mpbt_particular = strtoupper($d_mpbType['mpbt_particular']);
						}
					}else{
						$mpbt_particular = "Unknown";
					}


					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mpbsc_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM masterfile_passbooksubcategory WHERE mpbsc_id='$mpbsc_id'"; 
					$r_rcount = mysqli_query($confinance,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mpbsc_status === "inactive"){
		            	$bgcolor 	= "danger";
		            }else if($mpbsc_status === "active"){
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
	                                <a href="#'.$mpbsc_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mpbsc_id.'*+*+*'.
	                                	$mpbsc_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$mpbsc_particular.'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate"><i class="ri-bank-line align-bottom text-info"></i> '.
	                                	$mpbc_particular.' • '.$mpbt_particular.' 
	                                </div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mpbsc_id.'*+*+*'.
					                            $mpbsc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpbsc_status.'*+*+*'.
					                            $mpbc_particular.'*+*+*'.
					                            $mpbt_particular.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mpbsc_id.'*+*+*'.
					                            $mpbsc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpbsc_status.'*+*+*'.
					                            $mpbc_particular.'*+*+*'.
					                            $mpbt_particular.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mpbsc_id.'*+*+*'.
					                            $mpbsc_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpbsc_status.'*+*+*'.
					                            $mpbc_particular.'*+*+*'.
					                            $mpbt_particular.'">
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
	                                        <p class="text-muted mb-0">We did not find any '.$mpbscategorysearch.' in the List.</p>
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

	if($master_key === 'idmpassbooksubcategoryModalConfirmationEvent'){

		$mpbsc_id 			= $_POST["mpbsc_id"];
		$mpbsc_particular 	= strtoupper(htmlspecialchars(trim($_POST["mpbsc_particular"]), ENT_QUOTES));
		$mpbsc_status 		= $_POST["mpbsc_status"];
		$mpbsc_mpbcID 		= $_POST["mpbsc_mpbcID"];
		$mpbsc_mpbtID 		= $_POST["mpbsc_mpbtID"];
		$mpbsc_tparticular 	= strtoupper(htmlspecialchars(trim($_POST["mpbsc_particular"]), ENT_QUOTES));
		$mpbsc_serial 		= 'mpbsc'.substr(uniqid(), 5, 8);

		if($mpbsc_id == 0){

			$q_mpbscategorycnt 	= "SELECT COUNT(*) FROM masterfile_passbooksubcategory WHERE Ucase(mpbsc_particular)='$mpbsc_tparticular' and 
								mpbsc_mpbcID='$mpbsc_mpbcID' and mpbsc_mpbtID='$mpbsc_mpbtID'"; 
			$r_mpbscategorycnt 	= mysqli_query($confinance,$q_mpbscategorycnt) or die(mysql_error());
			$d_mpbscategorycnt 	= mysqli_fetch_row($r_mpbscategorycnt);

			if($d_mpbscategorycnt[0] == 0){

				$q_inmpbscategory 	= "INSERT INTO masterfile_passbooksubcategory VALUES(null,'$mpbsc_serial','$mpbsc_particular','$mpbsc_mpbcID',
									'$mpbsc_mpbtID','$mpbsc_status','$mpbsc_createdBy','$mpbsc_createdAt','$mpbsc_modifiedBy','$mpbsc_modifiedAt')";
				$r_inmpbscategory 	= mysqli_query($confinance,$q_inmpbscategory) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upmpbscategory 	= "UPDATE masterfile_passbooksubcategory SET mpbsc_particular='$mpbsc_particular', mpbsc_mpbcID='$mpbsc_mpbcID', 
								mpbsc_mpbtID='$mpbsc_mpbtID', mpbsc_status='$mpbsc_status', mpbsc_modifiedBy='$mpbsc_modifiedBy', 
								mpbsc_modifiedAt='$mpbsc_modifiedAt' WHERE mpbsc_id='$mpbsc_id'";
			$r_upmpbscategory 	= mysqli_query($confinance,$q_upmpbscategory) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idmpassbooksubcategoryModalConfirmationRemoveEvent'){

		$mpbsc_id 			= $_POST["mpbsc_id"];
		$q_delmpbscategory 	= "DELETE FROM masterfile_passbooksubcategory WHERE mpbsc_id='$mpbsc_id'";
		$r_delmpbscategory 	= mysqli_query($confinance,$q_delmpbscategory) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	include("conn_close.php");
	
 ?>