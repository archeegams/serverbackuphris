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
	$coe_createdBy 	= $_SESSION['hris_EmpID'];
	$coe_createdAt	= date('Y/m/d H:i:s');
	$coe_modifiedBy = $_SESSION['hris_EmpID'];
	$coe_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'modalemploymentcertificateConfirmationEvent'){
		
		$EmpID 				= $_POST["EmpID"];
		$EmpAppID 			= $_POST["EmpAppID"];
		$coe_id 			= $_POST["coe_id"];
		$coe_appID 			= $_POST["coe_appID"];
		$coe_mccID 			= $_POST["coe_mccID"];
		$coe_purpose 		= $_POST["coe_purpose"];
		$coe_posName 		= $_POST["coe_posName"];
		$idSearchEmployeeID = $_POST["idSearchEmployeeID"];
		$compName 			= htmlspecialchars($_POST["compName"], ENT_QUOTES);
		$compID 			= $_POST["compID"];
		
		if($coe_mccID == 6){
			$q_bccompany = "SELECT * FROM benefits_contributioncompany WHERE bcc_EmpID='$EmpID'";
			$r_bccompany = mysqli_query($conhris,$q_bccompany) or die(mysql_error());
			$d_bccompany = mysqli_num_rows($r_bccompany);
			if($d_bccompany > 0 ){
				while($d_bccompany = mysqli_fetch_assoc($r_bccompany)) {

					$compName 	= "MOTORMATE MERCHANDISING Co., INC.";
					$compID 	= $d_bccompany['bcc_compID'];
					$q_company 	= "SELECT * FROM company WHERE comp_id='$compID'";
					$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
					$d_company 	= mysqli_num_rows($r_company);
					if($d_company > 0 ){
						while($d_company = mysqli_fetch_assoc($r_company)) {
							$compName = strtoupper(htmlspecialchars($d_company["comp_name"], ENT_QUOTES));
						}
					}

		    	}
			}
		}
		
		if($coe_id == 0){

			$q_certificatecount = "SELECT COUNT(*) FROM employmentcertificate WHERE coe_mccID='$coe_mccID' 
								and coe_givendate='$datenow' and coe_appID='$EmpAppID'"; 
			$r_certificatecount = mysqli_query($conhris,$q_certificatecount) or die(mysql_error());
			$d_certificatecount = mysqli_fetch_row($r_certificatecount);

			if($d_certificatecount[0] == 0){
				$coe_serial 		= 'coe'.substr(uniqid(), 5, 8);
				$q_empcertificate 	= "INSERT INTO employmentcertificate VALUES(null,'$coe_serial','$coe_appID','$compID','$compName',
									'$coe_posName','$coe_mccID','$coe_purpose','$datenow','$idSearchEmployeeID','$coe_createdBy',
									'$coe_createdAt','$coe_modifiedBy','$coe_modifiedAt')";
				$r_empcertificate 	= mysqli_query($conhris,$q_empcertificate) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_empcertificate 	= "UPDATE employmentcertificate SET coe_mccID='$coe_mccID', coe_purpose='$coe_purpose', coe_compID='$compID', 
								coe_signatory='$idSearchEmployeeID', coe_posName='$coe_posName', coe_compName='$compName', 
								coe_modifiedBy='$coe_modifiedBy', coe_modifiedAt='$coe_modifiedAt' WHERE coe_id ='$coe_id'";
			$r_empcertificate 	= mysqli_query($conhris,$q_empcertificate) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'modalemploymentcertificateConfirmationRemoveEvent'){

		$coe_id 	= $_POST["coe_id"];
		$q_remove 	= "DELETE FROM employmentcertificate WHERE coe_id='$coe_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}



	if($master_key === 'employmentcertificate'){

		$EmpID 				= $_POST["EmpID"];
		$EmpAppID 			= $_POST["EmpAppID"];
		$certificatecount 	= 0;
		$q_empcertificate 	= "SELECT * FROM employmentcertificate WHERE coe_appID='$EmpAppID' order by coe_givendate desc";
        $r_empcertificate   = mysqli_query($conhris,$q_empcertificate) or die(mysql_error());
        $d_empcertificate  	= mysqli_num_rows($r_empcertificate);
        if($d_empcertificate > 0 ){
            while($d_empcertificate = mysqli_fetch_assoc($r_empcertificate)) {

                $certificatecount 	= $certificatecount + 1;
                $coe_id 			= $d_empcertificate['coe_id'];
                $coe_serial 		= strtoupper($d_empcertificate['coe_serial']);
                $coe_posName 		= $d_empcertificate['coe_posName'];
                $coe_mccID 			= $d_empcertificate['coe_mccID'];
                $coe_purpose 		= htmlspecialchars_decode($d_empcertificate['coe_purpose'], ENT_QUOTES);
                $coe_signatory 		= $d_empcertificate['coe_signatory'];
                $coe_createdBy 		= $d_empcertificate['coe_createdBy'];
                $coe_givendate 		= date('Y-m-d', strtotime($d_empcertificate['coe_givendate']));
                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";
                $coe_compID 		= $d_empcertificate['coe_compID'];

                $q_mcertificatecat 	= "SELECT * FROM masterfile_certificatecategory WHERE mcc_id='$coe_mccID'";
				$r_mcertificatecat 	= mysqli_query($conhris,$q_mcertificatecat) or die(mysql_error());
				$d_mcertificatecat 	= mysqli_num_rows($r_mcertificatecat);
				if($d_mcertificatecat > 0 ){
					while($d_mcertificatecat = mysqli_fetch_assoc($r_mcertificatecat)){
						$mcc_particular = strtoupper($d_mcertificatecat['mcc_particular']);
						$mcc_status 	= $d_mcertificatecat['mcc_status'];
					}
				}else{
					$mcc_particular = "Select Certificate Category";
					$mcc_status 	= "inactive";
				}

				$q_empSignatory = "SELECT * FROM masterfile_employee WHERE me_appID='$coe_signatory'";
				$r_empSignatory = mysqli_query($conhris,$q_empSignatory) or die(mysql_error());
				$d_empSignatory	= mysqli_num_rows($r_empSignatory);
				if($d_empSignatory > 0 ){
					while($d_empSignatory = mysqli_fetch_assoc($r_empSignatory)) {

						if($d_empSignatory['MName'] === ""){
							$empSignatoryName = $d_empSignatory['FName'].' '.$d_empSignatory['LName'];
						}else{
							$empSignatoryName = $d_empSignatory['FName'].' '.substr($d_empSignatory['MName'],0,1).'. '.$d_empSignatory['LName'];
						}

					}
				}else{
					$empSignatoryName = "Unknown";
				}

                $q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and 
							me.me_empwsID<>'0' and me.me_empdID<>'0' and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and EmpID='$coe_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						if($d_employee['MName'] === ""){
							$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
						}else{
							$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
						}
						// $employeeName 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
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

				echo '

					<li class="list-group-item border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> Category : '.$mcc_particular.'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-secondary fs-sm">'.date('F d, Y', strtotime($coe_givendate)).'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                            	<div class="chat-user-img flex-shrink-0 me-3">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
                                
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">Purpose : '.$coe_purpose.'</h5>
                                    <p class="mb-0">Signatory : '.$empSignatoryName.'</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">';

                                    	if($coe_givendate === $datenow){

                                    		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                    <a href="#" 
								                    	id="edit*+*+*'.
								                    	$coe_id.'*+*+*'.
								                    	$mcc_particular.'*+*+*'.
								                    	$coe_purpose.'*+*+*'.
								                    	$coe_signatory.'*+*+*'.
								                    	$empSignatoryName.'*+*+*'.
								                    	$coe_serial.'*+*+*'.
								                    	$mcc_status.'*+*+*'.
								                    	$coe_mccID.'*+*+*'.
								                    	$coe_compID.'">
								                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

                                    	}

	                                	echo '
	                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
							                    <a href="#" 
							                    	id="print*+*+*'.
							                    	$coe_id.'*+*+*'.
							                    	$mcc_particular.'*+*+*'.
							                    	$coe_purpose.'*+*+*'.
							                    	$coe_signatory.'*+*+*'.
							                    	$empSignatoryName.'*+*+*'.
								                    $coe_serial.'*+*+*'.
								                    $mcc_status.'*+*+*'.
								                    $coe_mccID.'*+*+*'.
								                    $coe_compID.'">
							                    	<i class="ri-printer-line text-success align-bottom me-1"></i>
							                    </a>
							                </div>
	                                	';

	                                	if($configCategory === "superadministrator"){

                                    		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
								                    <a href="#" 
								                    	id="remove*+*+*'.
								                    	$coe_id.'*+*+*'.
								                    	$mcc_particular.'*+*+*'.
								                    	$coe_purpose.'*+*+*'.
								                    	$coe_signatory.'*+*+*'.
								                    	$empSignatoryName.'*+*+*'.
								                    	$coe_serial.'*+*+*'.
								                    	$mcc_status.'*+*+*'.
								                    	$coe_mccID.'*+*+*'.
								                    	$coe_compID.'">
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


				// <div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Service">
                //     <a href="#" 
                //     	id="print*+*+*'.
                //     	$me_EmpID.'*+*+*'.
                //     	$getFirstDay.'*+*+*'.
                //     	$getLastDay.'*+*+*'.
                //     	$employeeName.'*+*+*'.
                //     	$SalesTotalAmt.'" 
                //     	class="'.$textcolor.'">
                //     	<i class="'.$texticon.' align-bottom me-1"></i>'.
                //     	number_format($SalesTotalAmt,2).' • '.number_format($getpercentage,2).'%
                //     </a>
                // </div>

            }
        }

        if($certificatecount == 0){

			echo '
				<li class="list-group-item border-top border-dashed">
                    <div>
						<div class="card rounded-0 border-0 shadow-none mb-0">
		                    <div class="card-body text-center p-5">
                                <div class="spinner-border text-success" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="mt-4">
                                    <h5 class="mt-2">" Uh oh, No Request Certificate Found "</h5>
                                    <p class="text-muted mb-0">We did not find any Request Certificate.</p>
                                </div>
                            </div>
				        </div>
				    </div>
                </li>

			';

		}

	}

	if($master_key === 'employmentcertificateprint'){
		
		$coe_compID 							= $_POST["coe_compID"];
		$coe_serial 							= strtoupper($_POST["coe_serial"]);
		$mes_particular 						= strtoupper($_POST["mes_particular"]);
		$printcertificateID 					= $_POST["coe_id"];
		$printcertificatemccStatus 				= $_POST["mcc_status"];
		$_SESSION['printcertificateID'] 		= $printcertificateID;
		$_SESSION['printcertificatemccStatus'] 	= $printcertificatemccStatus;
		$_SESSION['printcertificateempStatus'] 	= $mes_particular;
		$_SESSION['printcertificatemccSerial'] 	= $coe_serial;
		$_SESSION['headercompID'] 				= $coe_compID;
		echo "Successfully Employment Certificate!";

	}

	if($master_key === 'idCertificateCategoryList'){

		echo '<option id="0" selected>Select Certificate Category</option>';
		$mes_particular = strtolower($_POST["mes_particular"]);
		if($mes_particular === "active"){
			$mcc_status = "active";
		}else {
			$mcc_status = "inactive";
		}
		$q_certificate 	= "SELECT * FROM masterfile_certificatecategory WHERE mcc_status='$mcc_status'";
		$r_certificate 	= mysqli_query($conhris,$q_certificate) or die(mysql_error());
		$d_certificate 	= mysqli_num_rows($r_certificate);
		if($d_certificate > 0 ){
			while($d_certificate = mysqli_fetch_assoc($r_certificate)) {
				echo '<option id="'.$d_certificate['mcc_id'].'">'.strtoupper($d_certificate['mcc_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idInitialPurpose'){

		$coe_mccID 		= $_POST["coe_mccID"];
		$q_certificate 	= "SELECT * FROM masterfile_certificatecategory WHERE mcc_id='$coe_mccID'";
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