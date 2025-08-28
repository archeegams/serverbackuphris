<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$uprivileges 	= $_SESSION['config_category'];
	$createdBy 		= $_SESSION['hris_EmpID'];
	$createdAt 		= date('Y/m/d H:i:s');
	$modifiedBy 	= $_SESSION['hris_EmpID'];
	$modifiedAt		= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfilehmoquotation'){

		$searchquotation 	= $_POST['searchquotation'];

		$q_mhmoqoutecnt = "SELECT COUNT(*) FROM masterfile_benefitshmoquote WHERE (quo_particular LIKE '%".$searchquotation."%' or 
						quo_particular LIKE '%".$searchquotation."%') order by quo_id asc"; 
		$r_mhmoqoutecnt = mysqli_query($conhris,$q_mhmoqoutecnt) or die(mysql_error());
		$d_mhmoqoutecnt = mysqli_fetch_row($r_mhmoqoutecnt);
		$mhmoqoutecount = $d_mhmoqoutecnt[0];

		if($mhmoqoutecount == 0){
			$height = "225";
		}else if($mhmoqoutecount <= 10){
			$height = $mhmoqoutecount * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_mhmoqoute 	= "SELECT * FROM masterfile_benefitshmoquote WHERE (quo_particular LIKE '%".$searchquotation."%' or 
							quo_particular LIKE '%".$searchquotation."%') order by quo_id asc";
			$r_mhmoqoute 	= mysqli_query($conhris,$q_mhmoqoute) or die(mysql_error());
			$d_mhmoqoute	= mysqli_num_rows($r_mhmoqoute);
			if($d_mhmoqoute > 0 ){
				while($d_mhmoqoute = mysqli_fetch_assoc($r_mhmoqoute)) {

					$quo_id 		= $d_mhmoqoute['quo_id'];	
					$quo_serial 	= $d_mhmoqoute['quo_serial'];
					$quo_particular = $d_mhmoqoute['quo_particular'];
					$quo_roomboard 	= $d_mhmoqoute['quo_roomboard'];
					$quo_maxlimit 	= $d_mhmoqoute['quo_maxlimit'];
					$quo_withoutfee = $d_mhmoqoute['quo_withoutfee'];
					$quo_withvat 	= $d_mhmoqoute['quo_withvat'];
					$quo_monthly 	= $d_mhmoqoute['quo_monthly'];
					$quo_status 	= $d_mhmoqoute['quo_status'];
					$quo_modifiedBy = $d_mhmoqoute['quo_modifiedBy'];
					$employeeName 	= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					$q_hmolimit = "SELECT * FROM masterfile_benefitshmolimit WHERE lim_id='$quo_maxlimit'";
					$r_hmolimit = mysqli_query($conhris,$q_hmolimit) or die(mysql_error());
					$d_hmolimit	= mysqli_num_rows($r_hmolimit);
					if($d_hmolimit > 0 ){
						while($d_hmolimit = mysqli_fetch_assoc($r_hmolimit)) {
							$benefitsmaxlimit = number_format($d_hmolimit['lim_particular'],2);
						}
					}else{
						$benefitsmaxlimit = number_format(60000,2);
					}

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$quo_modifiedBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							if($d_employee['MName'] === ""){
								$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$employeeName 	= str_replace("-", " - ", $employeeName);
						    $employeeName 	= ucwords(strtolower($employeeName));
						    $employeeName 	= str_replace(" - ", "-", $employeeName);

							if($d_employee['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_hmorenewalcnt = "SELECT COUNT(*) FROM employmenthmo_renewal WHERE rhmo_quoID='$quo_id'"; 
					$r_hmorenewalcnt = mysqli_query($conhris,$q_hmorenewalcnt) or die(mysql_error());
					$d_hmorenewalcnt = mysqli_fetch_row($r_hmorenewalcnt);

		            if($quo_status === "inactive"){
		            	$bgcolor 	= "danger";
		            }else if($quo_status === "active"){
		            	$bgcolor 	= "success";
		            }

					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$quo_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$quo_id.'*+*+*'.
	                                	$quo_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$quo_particular.', monthly: '.number_format($quo_monthly,2).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">'.ucwords(strtolower($quo_roomboard)).', <b class="text-dark">Max limit: '.$benefitsmaxlimit.'</b>
	                                </div>
	                            </div>';

	                            if($uprivileges === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $quo_id.'*+*+*'.
					                            $quo_particular.'*+*+*'.
					                            $quo_roomboard.'*+*+*'.
					                            $benefitsmaxlimit.'*+*+*'.
					                            $quo_withoutfee.'*+*+*'.
					                            $quo_withvat.'*+*+*'.
					                            $quo_monthly.'*+*+*'.
					                            $quo_status.'*+*+*'.
					                            $d_hmorenewalcnt[0].'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $quo_id.'*+*+*'.
					                            $quo_particular.'*+*+*'.
					                            $quo_roomboard.'*+*+*'.
					                            $benefitsmaxlimit.'*+*+*'.
					                            $quo_withoutfee.'*+*+*'.
					                            $quo_withvat.'*+*+*'.
					                            $quo_monthly.'*+*+*'.
					                            $quo_status.'*+*+*'.
					                            $d_hmorenewalcnt[0].'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $quo_id.'*+*+*'.
					                            $quo_particular.'*+*+*'.
					                            $quo_roomboard.'*+*+*'.
					                            $benefitsmaxlimit.'*+*+*'.
					                            $quo_withoutfee.'*+*+*'.
					                            $quo_withvat.'*+*+*'.
					                            $quo_monthly.'*+*+*'.
					                            $quo_status.'*+*+*'.
					                            $d_hmorenewalcnt[0].'">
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
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">_'.$searchquotation.'</b> in the List.</p>
	                                </div>
	                            </div>
					        </div>
					    </div>
	                </li>

				';

			}

		echo '
        		</ul>
        	</div>
        ';

	}

	if($master_key === 'modalhmoquotationConfirmationEvent'){

		$quo_id 		= $_POST["quo_id"];
		$quo_particular = $_POST["quo_particular"];
		$quo_roomboard 	= $_POST["quo_roomboard"];
		$quo_maxlimit 	= $_POST["quo_maxlimit"];
		$quo_withoutfee = $_POST["quo_withoutfee"];
		$quo_withvat 	= $_POST["quo_withvat"];
		$quo_monthly 	= $_POST["quo_monthly"];
		$quo_status 	= $_POST["quo_status"];
		$quo_serial 	= 'quo'.substr(uniqid(), 5, 8);

		if($quo_id == 0){

			$q_mhmoqoutecnt = "SELECT COUNT(*) FROM masterfile_benefitshmoquote WHERE quo_particular='$quo_particular' and 
							quo_roomboard='$quo_roomboard' and quo_maxlimit='$quo_maxlimit' and quo_withoutfee='$quo_withoutfee'";
			$r_mhmoqoutecnt = mysqli_query($conhris,$q_mhmoqoutecnt) or die(mysql_error());
			$d_mhmoqoutecnt = mysqli_fetch_row($r_mhmoqoutecnt);

			if($d_mhmoqoutecnt[0] == 0){

				$q_inmhmoqoute 	= "INSERT INTO masterfile_benefitshmoquote VALUES(null,'$quo_serial','$quo_particular','$quo_roomboard',
								'$quo_maxlimit','$quo_withoutfee','$quo_withvat','$quo_monthly','$quo_status','$createdBy','$createdAt',
								'$createdBy','$createdAt')";
				$r_inmhmoqoute 	= mysqli_query($conhris,$q_inmhmoqoute) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upmhmoqoute  = "UPDATE masterfile_benefitshmoquote SET quo_particular='$quo_particular', quo_roomboard='$quo_roomboard', 
							quo_maxlimit='$quo_maxlimit', quo_withoutfee='$quo_withoutfee', quo_withvat='$quo_withvat', 
							quo_monthly='$quo_monthly', quo_status='$quo_status', quo_modifiedBy='$createdBy', quo_modifiedAt='$createdAt' 
							WHERE quo_id='$quo_id'";
			$r_upmhmoqoute 	= mysqli_query($conhris,$q_upmhmoqoute) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'modalhmoquotationConfirmationRemoveEvent'){

		$quo_id 		= $_POST["quo_id"];
		$q_delmhmoqoute = "DELETE FROM masterfile_benefitshmoquote WHERE quo_id='$quo_id'";
		$r_delmhmoqoute = mysqli_query($conhris,$q_delmhmoqoute) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	if($master_key === 'getmonthlyfee'){

		$quo_withvat 	= 0;
		$quo_monthly 	= 0;
		$quo_withoutfee = $_POST["quo_withoutfee"];
		$quo_withvat 	= $quo_withoutfee * 0.12;
		$quo_monthly 	= $quo_withoutfee + round($quo_withvat, 2);
		echo round($quo_withvat, 2).'*+*+*'.round($quo_monthly, 2);

	}

	include("conn_close.php");
	
 ?>