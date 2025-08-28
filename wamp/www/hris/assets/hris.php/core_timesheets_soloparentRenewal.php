<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		=	 date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$tspr_periodYear 	= date('Y');
	$tspr_periodEnd		= date('Y/m/d', strtotime($tspr_periodYear.'-12-31'));
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$tspr_createdBy 	= $_SESSION['hris_EmpID'];
	$tspr_createdAt		= date('Y/m/d H:i:s');
	$tspr_modifiedBy 	= $_SESSION['hris_EmpID'];
	$tspr_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory 	= $_SESSION['config_category'];

	if($master_key === 'modalsoloparentrenewalConfirmationEvent'){
		
		$tspr_id 			= $_POST["tspr_id"];
		$tspr_EmpID 		= $_POST["tspr_EmpID"];
		$tspr_spidcNumber 	= strtoupper($_POST["tspr_spidcNumber"]).'-'.date('Y');
		$tspr_periodStart 	= date('Y-m-d', strtotime($_POST["tspr_periodStart"]));
		$tspr_periodEnd 	= date('Y-m-d', strtotime($_POST["tspr_periodEnd"]));
		$tspr_periodYear 	= date('Y', strtotime($tspr_periodStart));

		if($tspr_id == 0){

			$q_sprenewalcnt = "SELECT COUNT(*) FROM timekeepingsoloparentrenewal WHERE tspr_spidcNumber='$tspr_spidcNumber' and 
							tspr_EmpID='$tspr_EmpID' and tspr_status='active'"; 
			$r_sprenewalcnt = mysqli_query($conhris,$q_sprenewalcnt) or die(mysql_error());
			$d_sprenewalcnt = mysqli_fetch_row($r_sprenewalcnt);

			if($d_sprenewalcnt[0] == 0){
				$tspr_serial 	= 'tspr'.substr(uniqid(), 5, 8);
				$q_insprenewal 	= "INSERT INTO timekeepingsoloparentrenewal VALUES(null,'$tspr_serial','$tspr_EmpID','$tspr_spidcNumber',
								'$tspr_periodYear','$tspr_periodStart','$tspr_periodEnd','active','$tspr_createdBy','$tspr_createdAt',
								'$tspr_modifiedBy','$tspr_modifiedAt')";
				$r_insprenewal 	= mysqli_query($conhris,$q_insprenewal) or die(mysql_error());
				echo "success";

			}else{
				echo "duplicate";
			}

		}else{

			$q_upsprenewal 	= "UPDATE timekeepingsoloparentrenewal SET tspr_spidcNumber='$tspr_spidcNumber', tspr_periodYear='$tspr_periodYear', 
							tspr_periodStart='$tspr_periodStart', tspr_periodEnd='$tspr_periodEnd', tspr_modifiedBy='$tspr_modifiedBy', 
							tspr_modifiedAt='$tspr_modifiedAt' WHERE tspr_id='$tspr_id'";
			$r_upsprenewal 	= mysqli_query($conhris,$q_upsprenewal) or die(mysql_error());
			echo "altered";

		}

	}

	if($master_key === 'modalsoloparentrenewalConfirmationRemoveEvent'){

		$tspr_id 		= $_POST["tspr_id"];
		$q_upsprenewal 	= "UPDATE timekeepingsoloparentrenewal SET tspr_status='cancelled', tspr_modifiedBy='$tspr_modifiedBy', 
						tspr_modifiedAt='$tspr_modifiedAt' WHERE tspr_id='$tspr_id'";
		$r_upsprenewal 	= mysqli_query($conhris,$q_upsprenewal) or die(mysql_error());
		// $q_remove 	= "DELETE FROM timekeepingsoloparentrenewal WHERE tspr_id='$tspr_id'";
		echo "Successfully Cancelled!";
		// $r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());

	}

	if($master_key === 'modalsoloparentrenewalConfirmationReturnEvent'){

		$tspr_id 		= $_POST["tspr_id"];
		$q_upsprenewal 	= "UPDATE timekeepingsoloparentrenewal SET tspr_status='active', tspr_modifiedBy='$tspr_modifiedBy', 
						tspr_modifiedAt='$tspr_modifiedAt' WHERE tspr_id='$tspr_id'";
		$r_upsprenewal 	= mysqli_query($conhris,$q_upsprenewal) or die(mysql_error());
		// $q_remove 	= "DELETE FROM timekeepingsoloparentrenewal WHERE tspr_id='$tspr_id'";
		echo "Successfully Active Status!";
		// $r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());

	}



	if($master_key === 'showlistofsprenewalID'){

		$EmpID 			= $_POST["EmpID"];
		$EmpAppID 		= $_POST["EmpAppID"];
		$sprenewalcount = 0;

		$q_counter 	= "SELECT COUNT(*) FROM timekeepingsoloparentrenewal WHERE tspr_EmpID='$EmpID' order by tspr_periodYear desc"; 
		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "244";
		}else if($counter <= 10){
			$height = $counter * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';	

			$q_empsprenewal = "SELECT * FROM timekeepingsoloparentrenewal WHERE tspr_EmpID='$EmpID' order by tspr_periodYear desc";
	        $r_empsprenewal = mysqli_query($conhris,$q_empsprenewal) or die(mysql_error());
	        $d_empsprenewal = mysqli_num_rows($r_empsprenewal);
	        if($d_empsprenewal > 0 ){
	            while($d_empsprenewal = mysqli_fetch_assoc($r_empsprenewal)) {

	                $sprenewalcount 	= $sprenewalcount + 1;
	                $tspr_id 			= $d_empsprenewal['tspr_id'];
	                $tspr_serial 		= strtoupper($d_empsprenewal['tspr_serial']);
	                $tspr_spidcNumber 	= strtoupper($d_empsprenewal['tspr_spidcNumber']);
	                $tspr_periodYear 	= $d_empsprenewal['tspr_periodYear'];
	                $tspr_periodStart 	= $d_empsprenewal['tspr_periodStart'];
	                $tspr_periodEnd 	= $d_empsprenewal['tspr_periodEnd'];
	                $tspr_createdBy 	= $d_empsprenewal['tspr_createdBy'];
	                $tspr_createdAt 	= date('F d, Y h:i:sA', strtotime($d_empsprenewal['tspr_createdAt']));
	                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";
	                $tspr_status 		= $d_empsprenewal['tspr_status'];
					 
					$start_datetime = new DateTime($tspr_periodStart); 
					$diff = $start_datetime->diff(new DateTime($tspr_periodEnd)); 

	                $q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$tspr_createdBy'";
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

					if($tspr_status === "active"){
						$textcolor 	= "success";
						$category 	= "Renewed";
					}else{
						$textcolor 	= "danger";
						$category 	= "Cancelled";
					}

					echo '
					
						<li class="list-group-item list-group-item-'.$textcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                            	<a href="#'.$EmpID.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$category.' ID #: '.$tspr_spidcNumber.'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> Period Cover : <b class="text-dark">'.strtoupper(date('M d, Y', strtotime($tspr_periodStart))).' - '.strtoupper(date('M d, Y', strtotime($tspr_periodEnd))).'</b></div>
	                            </div>';

	                            if($configCategory === "superadministrator" || $configCategory === "hrmanager"){

	                            	// echo '
	                            	// 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Expiry Date : '.date('M d, Y', strtotime($tspr_periodEnd)).'">
						            //         <a href="#" class="d-block text-body p-1 px-2" 
						            //         	id="expiry*+*+*'.
						            //         	$tspr_id.'*+*+*'.
						            //         	$tspr_spidcNumber.'*+*+*'.
						            //         	date('d M, Y', strtotime($tspr_periodStart)).'*+*+*'.
						            //         	date('d M, Y', strtotime($tspr_periodEnd)).'">
						            //         	<i class="ri-calendar-check-line text-success align-bottom me-1"></i>
						            //         </a>
						            //     </div>
	                            	// ';


	                            	if($tspr_status === "active"){

	                            		echo '
		                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Alter Renewal">
							                    <a href="#" class="d-block text-body p-1 px-2" 
							                    	id="edit*+*+*'.
							                    	$tspr_id.'*+*+*'.
							                    	$tspr_spidcNumber.'*+*+*'.
							                    	date('d M, Y', strtotime($tspr_periodStart)).'*+*+*'.
							                    	date('d M, Y', strtotime($tspr_periodEnd)).'*+*+*'.
							                    	$diff->days.'*+*+*'.
							                    	$tspr_periodYear.'">
							                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                    </a>
							                </div>
		                            	';

										echo '
		                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancelled SPRenewal">
							                    <a href="#" class="d-block text-body p-1 px-2" 
							                    	id="remove*+*+*'.
							                    	$tspr_id.'*+*+*'.
							                    	$tspr_spidcNumber.'*+*+*'.
							                    	date('d M, Y', strtotime($tspr_periodStart)).'*+*+*'.
							                    	date('d M, Y', strtotime($tspr_periodEnd)).'*+*+*'.
						                    		$diff->days.'*+*+*'.
							                    	$tspr_periodYear.'">
							                    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
							                    </a>
							                </div>
		                            	';

									}else{

										echo '
		                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Return to Active">
							                    <a href="#" class="d-block text-body p-1 px-2" 
							                    	id="return*+*+*'.
							                    	$tspr_id.'*+*+*'.
							                    	$tspr_spidcNumber.'*+*+*'.
							                    	date('d M, Y', strtotime($tspr_periodStart)).'*+*+*'.
							                    	date('d M, Y', strtotime($tspr_periodEnd)).'*+*+*'.
						                    		$diff->days.'*+*+*'.
							                    	$tspr_periodYear.'">
							                    	<i class="ri-share-forward-line text-success align-bottom me-1"></i>
							                    </a>
							                </div>
		                            	';

									}

		                        		

	                        	}else{

	                        		echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Expiry Date : '.date('M d, Y', strtotime($tspr_periodEnd)).'">
						                    <a href="#" class="d-block text-body p-1 px-2" 
						                    	id="check*+*+*'.
						                    	$tspr_id.'*+*+*'.
						                    	$tspr_spidcNumber.'*+*+*'.
						                    	date('d M, Y', strtotime($tspr_periodStart)).'*+*+*'.
						                    	date('d M, Y', strtotime($tspr_periodEnd)).'*+*+*'.
						                    	$diff->days.'*+*+*'.
							                    $tspr_periodYear.'">
						                    	<i class="ri-check-line text-success align-bottom me-1"></i>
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
	                                    <p class="text-muted mb-0">We did not find any Solo Parent Renewal.</p>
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

	if($master_key === 'getTotalDaysAllocation'){

		$icurrentDate 	= date('Y-m-d', strtotime($_POST["icurrentDate"]));
		$daysAllocation = 364;
		$ecurrentDate 	= date('d M, Y', strtotime("+".$daysAllocation." days", strtotime($icurrentDate)));
		echo $daysAllocation.'*+*+*'.$ecurrentDate;

	}


	if($master_key === 'soloparentrenewalprint'){
		
		$tspr_serial 							= strtoupper($_POST["tspr_serial"]);
		$mes_particular 						= strtoupper($_POST["mes_particular"]);
		$printsprenewalID 						= $_POST["tspr_id"];
		$printsprenewalmccStatus 				= $_POST["mcc_status"];
		$_SESSION['printsprenewalID'] 			= $printsprenewalID;
		$_SESSION['printsprenewalmccStatus'] 	= $printsprenewalmccStatus;
		$_SESSION['printsprenewalempStatus'] 	= $mes_particular;
		$_SESSION['printsprenewalmccSerial'] 	= $tspr_serial;
		echo "Successfully Employment sprenewal!";

	}

	if($master_key === 'idsprenewalCategoryList'){

		echo '<option id="0" selected>Select sprenewal Category</option>';
		$mes_particular = strtolower($_POST["mes_particular"]);
		if($mes_particular === "active"){
			$mcc_status = "active";
		}else {
			$mcc_status = "inactive";
		}

		$q_sprenewal 	= "SELECT * FROM masterfile_sprenewalcategory WHERE mcc_status='$mcc_status'";
		$r_sprenewal 	= mysqli_query($conhris,$q_sprenewal) or die(mysql_error());
		$d_sprenewal 	= mysqli_num_rows($r_sprenewal);
		if($d_sprenewal > 0 ){
			while($d_sprenewal = mysqli_fetch_assoc($r_sprenewal)) {
				echo '<option id="'.$d_sprenewal['mcc_id'].'">'.strtoupper($d_sprenewal['mcc_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idInitialPurpose'){

		$tspr_mccID 	= $_POST["tspr_mccID"];
		$q_sprenewal 	= "SELECT * FROM masterfile_sprenewalcategory WHERE mcc_id='$tspr_mccID'";
		$r_sprenewal 	= mysqli_query($conhris,$q_sprenewal) or die(mysql_error());
		$d_sprenewal 	= mysqli_num_rows($r_sprenewal);
		if($d_sprenewal > 0 ){
			while($d_sprenewal = mysqli_fetch_assoc($r_sprenewal)) {
				echo $d_sprenewal['mcc_initial'];
			}
		}

	}


	include("conn_close.php");
	
 ?>