<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$egovn_createdBy 	= $_SESSION['hris_EmpID'];
	$egovn_createdAt	= date('Y/m/d H:i:s');
	$egovn_modifiedBy 	= $_SESSION['hris_EmpID'];
	$egovn_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory 	= $_SESSION['config_category'];

	if($master_key === 'employmentGovtNumberModalConfirmationEvent'){
		
		$egovn_id 			= $_POST["egovn_id"];
		$egovn_EmpID 		= $_POST["egovn_EmpID"];
		$egovn_mbnName 		= $_POST["egovn_mbnName"];
		$egovn_mgovID 		= $_POST["egovn_mgovID"];
		$egovn_particular 	= $_POST["egovn_particular"];
		$egovn_status 		= $_POST["egovn_status"];
		$egovn_serial 		= 'gov'.substr(uniqid(), 5, 8);
		$compID 			= $_POST["compID"];

		$q_bccompanycnt = "SELECT COUNT(*) FROM benefits_contributioncompany WHERE bcc_EmpID='$egovn_EmpID'"; 
		$r_bccompanycnt = mysqli_query($conhris,$q_bccompanycnt) or die(mysql_error());
		$d_bccompanycnt = mysqli_fetch_row($r_bccompanycnt);

		if($d_bccompanycnt[0] == 0){
			$bcc_serial 	= 'bcc'.substr(uniqid(), 5, 8);
			$q_inbccompany 	= "INSERT INTO benefits_contributioncompany VALUES(null,'$bcc_serial','$egovn_EmpID','$compID',
							'active','$egovn_createdBy','$egovn_createdAt','$egovn_modifiedBy','$egovn_modifiedAt')";
			$r_inbccompany 	= mysqli_query($conhris,$q_inbccompany) or die(mysql_error());
		}

		if($egovn_id == 0){

			$q_egovnumbercnt = "SELECT COUNT(*) FROM employmentgovernment_number WHERE egovn_particular='$egovn_particular'"; 
			$r_egovnumbercnt = mysqli_query($conhris,$q_egovnumbercnt) or die(mysql_error());
			$d_egovnumbercnt = mysqli_fetch_row($r_egovnumbercnt);

			if($d_egovnumbercnt[0] == 0){
				
				$q_inpegovnumber = "INSERT INTO employmentgovernment_number VALUES(null,'$egovn_serial','$egovn_EmpID','$egovn_mgovID',
								'$egovn_particular','$egovn_status','$egovn_createdBy','$egovn_createdAt','$egovn_modifiedBy','$egovn_modifiedAt')";
				$r_inpegovnumber = mysqli_query($conhris,$q_inpegovnumber) or die(mysql_error());
				echo "success";
			}else{
				echo "duplicate";
			}

		}else{

			$q_uppegovnumber 	= "UPDATE employmentgovernment_number SET egovn_mgovID='$egovn_mgovID', egovn_particular='$egovn_particular', 
								egovn_status='$egovn_status', egovn_modifiedBy='$egovn_modifiedBy', egovn_modifiedAt='$egovn_modifiedAt' 
								WHERE egovn_id ='$egovn_id'";
			$r_uppegovnumber 	= mysqli_query($conhris,$q_uppegovnumber) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'employmentGovtNumberModalConfirmationRemoveEvent'){

		$egovn_id 			= $_POST["egovn_id"];
		$q_delpegovnumber 	= "DELETE FROM employmentgovernment_number WHERE egovn_id='$egovn_id'";
		$r_delpegovnumber 	= mysqli_query($conhris,$q_delpegovnumber) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'listofemploymentGovtNumber'){

		$EmpID 			= $_POST["EmpID"];
		$EmpAppID 		= $_POST["EmpAppID"];
		$q_pegovnumber 	= "SELECT * FROM employmentgovernment_number WHERE egovn_EmpID='$EmpID' order by egovn_mgovID asc";
        $r_pegovnumber   = mysqli_query($conhris,$q_pegovnumber) or die(mysql_error());
        $d_pegovnumber  	= mysqli_num_rows($r_pegovnumber);
        if($d_pegovnumber > 0 ){
            while($d_pegovnumber = mysqli_fetch_assoc($r_pegovnumber)) {

                $egovn_id 			= $d_pegovnumber['egovn_id'];
                $egovn_serial 		= strtoupper($d_pegovnumber['egovn_serial']);
                $egovn_mgovID 		= $d_pegovnumber['egovn_mgovID'];
                $egovn_particular 	= $d_pegovnumber['egovn_particular'];
                $egovn_status 		= $d_pegovnumber['egovn_status'];
                $egovn_createdBy 	= $d_pegovnumber['egovn_createdBy'];
                $egovn_createdAt 	= date('Y-m-d h:iA', strtotime($d_pegovnumber['egovn_createdAt']));
                $imagesource 		= "../../../motormate_hrms/dist/img/temp.png";

                $q_mgovernment = "SELECT * FROM masterfile_government WHERE mgov_id='$egovn_mgovID'";
				$r_mgovernment = mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
				$d_mgovernment = mysqli_num_rows($r_mgovernment);
				if($d_mgovernment > 0 ){
					while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
						$mgov_particular = strtoupper($d_mgovernment['mgov_particular']);
						$mgov_patternID  = $d_mgovernment['mgov_patternID'];

						$pattern 	= $d_mgovernment['mgov_patternID'];
						$number 	= $egovn_particular;
						$egovresult = "";
						$counter 	= 0;
						$array 		= explode("-", $pattern);
						for ($i=0; $i < count($array); $i++) {
							$counter 	= $counter + $array[$i];
							if($i == 0){
								$getitem 	= substr($number, 0, $array[$i]);
								$retainname = substr($number, $array[$i]);
							}else{
								$getitem 	= substr($retainname, 0, $array[$i]);
								$retainname = substr($retainname, $array[$i]);
							}
							$egovresult = $egovresult.''.$getitem.'-';
						}
						$fgovpattern = substr($egovresult, 0, -1);

					}
				}else{
					$mgov_particular = "UNKNOWN";
					$fgovpattern 	 = $egovn_particular;
				}

                $q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$egovn_createdBy'";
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

						$src = "../../../motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../../motormate_hrms/dist/img/temp.png";
						}

					}
				}

				if($egovn_status === "active"){
					$bgcolor = "success";
				}else{
					$bgcolor = "danger";
				}

				// <p class="mb-0 text-dark">Number : '.$egovn_particular.' '.$fgovpattern.'</p>
				echo '

					<li class="list-group-item border-bottom border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> Status : '.strtoupper($egovn_status).'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-secondary fs-sm">'.date('F d, Y h:iA', strtotime($egovn_createdAt)).'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                            	<div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
                                
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">Agency: '.$mgov_particular.'</h5>
                                    <p class="mb-0 text-dark">Number : '.$fgovpattern.'</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">';

                                    	echo '
	                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                    <a href="#" 
							                    	id="edit*+*+*'.
							                    	$egovn_id.'*+*+*'.
							                    	$mgov_particular.'*+*+*'.
							                    	$egovn_particular.'*+*+*'.
							                    	$egovn_status.'">
							                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                    </a>
							                </div>
	                                	';

                                    	if($configCategory === "superadministrator"){

                                    		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
								                    <a href="#" 
								                    	id="remove*+*+*'.
								                    	$egovn_id.'*+*+*'.
								                    	$mgov_particular.'*+*+*'.
								                    	$egovn_particular.'*+*+*'.
								                    	$egovn_status.'">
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
                                        	<p class="text-muted mb-0">We did not find any Government Agency Number.</p>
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

	if($master_key === 'employmentgovernment_numberprint'){
		
		$egovn_serial 							= strtoupper($_POST["egovn_serial"]);
		$mes_particular 						= strtoupper($_POST["mes_particular"]);
		$printcertificateID 					= $_POST["egovn_id"];
		$printcertificatemccStatus 				= $_POST["mcc_status"];
		$_SESSION['printcertificateID'] 		= $printcertificateID;
		$_SESSION['printcertificatemccStatus'] 	= $printcertificatemccStatus;
		$_SESSION['printcertificateempStatus'] 	= $mes_particular;
		$_SESSION['printcertificatemccSerial'] 	= $egovn_serial;
		echo "Successfully Employment Certificate!";

	}



	if($master_key === 'idInitialPurpose'){

		$egovn_mgovID 		= $_POST["egovn_mgovID"];
		$q_certificate 	= "SELECT * FROM masterfile_certificatecategory WHERE mcc_id='$egovn_mgovID'";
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