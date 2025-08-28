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

	if($master_key === 'listofemploymentGovtNumber'){

		$EmpID 			= $_SESSION['hris_EmpID'];
		$q_pegovnumber 	= "SELECT * FROM employmentgovernment_number WHERE egovn_EmpID='$EmpID' order by egovn_mgovID asc";
        $r_pegovnumber  = mysqli_query($conhris,$q_pegovnumber) or die(mysql_error());
        $d_pegovnumber  = mysqli_num_rows($r_pegovnumber);
        if($d_pegovnumber > 0 ){
            while($d_pegovnumber = mysqli_fetch_assoc($r_pegovnumber)) {

                $egovn_id 			= $d_pegovnumber['egovn_id'];
                $egovn_serial 		= strtoupper($d_pegovnumber['egovn_serial']);
                $egovn_mgovID 		= $d_pegovnumber['egovn_mgovID'];
                $egovn_particular 	= $d_pegovnumber['egovn_particular'];
                $egovn_status 		= $d_pegovnumber['egovn_status'];
                $egovn_createdBy 	= $d_pegovnumber['egovn_createdBy'];
                $egovn_createdAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_pegovnumber['egovn_createdAt'])));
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

						// $src = "../../../motormate_hrms/".$d_employee['me_imageLink'];
						// if (@getimagesize($src)) {
						// 	$imagesource = "../../../motormate_hrms/".$d_employee['me_imageLink'];
						// }else{
							$imagesource = "../../../motormate_hrms/dist/img/motormate_ccm.ico";
						// }

					}
				}

				if($egovn_status === "active"){
					$bgcolor = "success";
				}else{
					$bgcolor = "danger";
				}

				echo '

					<li class="list-group-item border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> Status : '.strtoupper($egovn_status).'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-secondary fs-sm">'.$egovn_createdAt.'</p>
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
                                    <div class="hstack gap-3">
                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
						                    <a href="#" 
						                    	id="print*+*+*'.
						                    	$egovn_id.'*+*+*'.
						                    	$mgov_particular.'*+*+*'.
						                    	$egovn_particular.'*+*+*'.
						                    	$egovn_status.'">
						                    	<i class="ri-printer-line text-info align-bottom me-1"></i>
						                    </a>
						                </div>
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


	include("conn_close.php");
	
 ?>