<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$atm_createdBy 	= $_SESSION['hris_EmpID'];
	$atm_createdAt	= date('Y/m/d H:i:s');
	$atm_modifiedBy = $_SESSION['hris_EmpID'];
	$atm_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'idATMNumberModalConfirmationEvent'){
		
		$atm_id 			= $_POST["atm_id"];
		$atm_EmpID 			= $_POST["atm_EmpID"];
		$atm_mbnName 		= $_POST["atm_mbnName"];
		$atm_mbnID 			= $_POST["atm_mbnID"];
		$atm_number 		= $_POST["atm_number"];
		$atm_status 		= $_POST["atm_status"];
		$atm_effectiveDate 	= date('Y-m-d', strtotime($_POST['effectiveDate']));
		$atm_serial 		= 'atm'.substr(uniqid(), 5, 8);

		if($datenow < $atm_effectiveDate){
			$atm_status = "inactive";
		}else{
			$atm_status = "active";
		}
		
		if($atm_id == 0){

			$q_atmNumbercnt = "SELECT COUNT(*) FROM payroll_atmnumber WHERE atm_number='$atm_number'"; 
			$r_atmNumbercnt = mysqli_query($conhris,$q_atmNumbercnt) or die(mysql_error());
			$d_atmNumbercnt = mysqli_fetch_row($r_atmNumbercnt);

			if($d_atmNumbercnt[0] == 0){
				
				$q_inpatmNumber = "INSERT INTO payroll_atmnumber VALUES(null,'$atm_serial','$atm_effectiveDate','$atm_EmpID','$atm_mbnID',
								'$atm_number','$atm_status','$atm_createdBy','$atm_createdAt','$atm_modifiedBy','$atm_modifiedAt')";
				$r_inpatmNumber = mysqli_query($conhris,$q_inpatmNumber) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uppatmNumber = "UPDATE payroll_atmnumber SET atm_effectiveDate='$atm_effectiveDate', atm_mbnID='$atm_mbnID', 
							atm_number='$atm_number', atm_status='$atm_status', atm_modifiedBy='$atm_modifiedBy', 
							atm_modifiedAt='$atm_modifiedAt' WHERE atm_id ='$atm_id'";
			$r_uppatmNumber = mysqli_query($conhris,$q_uppatmNumber) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'idATMNumberModalConfirmationRemoveEvent'){

		$atm_id 			= $_POST["atm_id"];
		$q_delpatmNumber 	= "DELETE FROM payroll_atmnumber WHERE atm_id='$atm_id'";
		$r_delpatmNumber 	= mysqli_query($conhris,$q_delpatmNumber) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'listofatmNumber'){

		$counter 		= 0;
		$EmpID 			= $_POST["EmpID"];
		$EmpAppID 		= $_POST["EmpAppID"];
		$q_patmnumber 	= "SELECT * FROM payroll_atmnumber WHERE atm_EmpID='$EmpID' order by atm_createdAt desc";
        $r_patmnumber   = mysqli_query($conhris,$q_patmnumber) or die(mysql_error());
        $d_patmnumber  	= mysqli_num_rows($r_patmnumber);
        if($d_patmnumber > 0 ){
            while($d_patmnumber = mysqli_fetch_assoc($r_patmnumber)) {

            	$counter 		= $counter + 1;
                $atm_id 		= $d_patmnumber['atm_id'];
                $atm_serial 	= strtoupper($d_patmnumber['atm_serial']);
                $atm_mbnID 		= $d_patmnumber['atm_mbnID'];
                $atm_number 	= $d_patmnumber['atm_number'];
                $atm_status 	= $d_patmnumber['atm_status'];
                $atm_createdBy 	= $d_patmnumber['atm_createdBy'];
                $atm_createdAt 	= date('Y-m-d h:iA', strtotime($d_patmnumber['atm_createdAt']));
                $effectiveDate 	= date("d M, Y", strtotime($d_patmnumber['atm_effectiveDate']));
                $imagesource 	= "../../motormate_hrms/dist/img/temp.png";

                $q_mbankName = "SELECT * FROM masterfile_bankname WHERE mbn_id='$atm_mbnID'";
				$r_mbankName = mysqli_query($conhris,$q_mbankName) or die(mysql_error());
				$d_mbankName = mysqli_num_rows($r_mbankName);
				if($d_mbankName > 0 ){
					while($d_mbankName = mysqli_fetch_assoc($r_mbankName)) {
						$mbn_particular = strtoupper($d_mbankName['mbn_particular']);
					}
				}else{
					$mbn_particular = "UNKNOWN";
				}

                $q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$atm_createdBy'";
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

						$src = "../../motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$employeeName 	= "Unknown";
				}

				if($counter >= 2){
					$bgcolor 	= "danger";
					$atm_status = "inactive";
				}else{
					$bgcolor = "success";
					$atm_status = "active";
				}
				// if($atm_status === "active"){
				// 	$bgcolor = "success";
				// }else{
				// 	
				// }

				$q_rcount = "SELECT COUNT(*) FROM payroll_summary WHERE prs_converteratmID='$atm_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

				echo '

					<li class="list-group-item border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> Status : '.strtoupper($atm_status).'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-secondary fs-sm">EFF : '.strtoupper(date('M d, Y', strtotime($d_patmnumber['atm_effectiveDate']))).'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                            	<div class="chat-user-img flex-shrink-0 me-1">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
                                
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">Converter : '.$mbn_particular.'</h5>
                                    <p class="mb-0">#'.strtoupper($atm_number).'</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">';

                                    	echo '
	                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                    <a href="#" 
							                    	id="edit*+*+*'.
							                    	$atm_id.'*+*+*'.
							                    	$mbn_particular.'*+*+*'.
							                    	$atm_number.'*+*+*'.
							                    	$atm_status.'*+*+*'.
							                    	$effectiveDate.'*+*+*'.
								                    $d_rcount[0].'">
							                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                    </a>
							                </div>
	                                	';

                                    	if($configCategory === "superadministrator"){

                                    		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
								                    <a href="#" 
								                    	id="remove*+*+*'.
								                    	$atm_id.'*+*+*'.
								                    	$mbn_particular.'*+*+*'.
								                    	$atm_number.'*+*+*'.
								                    	$atm_status.'*+*+*'.
								                    	$effectiveDate.'*+*+*'.
								                    	$d_rcount[0].'">
								                    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

                                    	}

                                    echo '
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

				';

            }

        }else{

        	echo '
				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                	<div class="text-center p-5">
			                            <div class="ri-search-eye-line text-primary display-5" role="status">
			                                <span class="visually-hidden disable-5">Loading...</span>
			                            </div>
			                            <div class="mt-2">
			                                <h5 class="mt-2" id="searchresultName">" Oops...! Something went Wrong ! "</h5>
                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">ATM Number</b>.</p>
			                            </div>
			                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
	    	';

        }


	}

	if($master_key === 'payroll_atmnumberprint'){
		
		$atm_serial 							= strtoupper($_POST["atm_serial"]);
		$mes_particular 						= strtoupper($_POST["mes_particular"]);
		$printcertificateID 					= $_POST["atm_id"];
		$printcertificatemccStatus 				= $_POST["mcc_status"];
		$_SESSION['printcertificateID'] 		= $printcertificateID;
		$_SESSION['printcertificatemccStatus'] 	= $printcertificatemccStatus;
		$_SESSION['printcertificateempStatus'] 	= $mes_particular;
		$_SESSION['printcertificatemccSerial'] 	= $atm_serial;
		echo "Successfully Employment Certificate!";

	}



	if($master_key === 'idInitialPurpose'){

		$atm_mbnID 		= $_POST["atm_mbnID"];
		$q_certificate 	= "SELECT * FROM masterfile_certificatecategory WHERE mcc_id='$atm_mbnID'";
		$r_certificate 	= mysqli_query($conhris,$q_certificate) or die(mysql_error());
		$d_certificate 	= mysqli_num_rows($r_certificate);
		if($d_certificate > 0 ){
			while($d_certificate = mysqli_fetch_assoc($r_certificate)) {
				echo $d_certificate['mcc_initial'];
			}
		}

	}


	include("conn_close.php");
	
 ?>