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
	$ehmo_createdBy 	= $_SESSION['hris_EmpID'];
	$ehmo_createdAt	= date('Y/m/d H:i:s');
	$ehmo_modifiedBy = $_SESSION['hris_EmpID'];
	$ehmo_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'modalemploymentHMOConfirmationEvent'){
		
		$ehmo_id 			= $_POST["ehmo_id"];
		$ehmo_EmpID 		= $_POST["ehmo_EmpID"];
		$ehmo_mbhID 		= $_POST["ehmo_mbhID"];
		$ehmo_particular 	= strtoupper($_POST["ehmo_particular"]);
		$ehmo_status 		= $_POST["ehmo_status"];
		$ehmo_category 		= $_POST["ehmo_category"];
		$ehmo_EmpName 		= htmlspecialchars(strtoupper($_POST["ehmo_EmpName"]), ENT_QUOTES);
		$ehmo_periodDate 	= date('Y-m-d', strtotime($_POST["ehmo_periodDate"]));
			
		if($ehmo_id == 0){

			$q_emphmo 	= "SELECT COUNT(*) FROM employmenthmo WHERE ehmo_mbhID='$ehmo_mbhID' and ehmo_particular='$ehmo_particular'"; 
			$r_emphmo 	= mysqli_query($conhris,$q_emphmo) or die(mysql_error());
			$d_emphmo 	= mysqli_fetch_row($r_emphmo);
			if($d_emphmo[0] == 0){
				
				$ehmoserial = 'ehmo'.substr(uniqid(), 5, 8);
				$q_inemphmo = "INSERT INTO employmenthmo VALUES(null,'$ehmoserial','$ehmo_EmpID','$ehmo_EmpName','$ehmo_mbhID',
							'$ehmo_periodDate','$ehmo_particular','$ehmo_category','$ehmo_status','$ehmo_createdBy','$ehmo_createdAt',
							'$ehmo_modifiedBy','$ehmo_modifiedAt')";
				$r_inemphmo = mysqli_query($conhris,$q_inemphmo) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upemphmo = "UPDATE employmenthmo SET ehmo_periodDate='$ehmo_periodDate', ehmo_mbhID='$ehmo_mbhID', 
						ehmo_EmpName='$ehmo_EmpName',ehmo_particular='$ehmo_particular', ehmo_status='$ehmo_status', 
						ehmo_modifiedBy='$ehmo_modifiedBy', ehmo_category='$ehmo_category', ehmo_modifiedAt='$ehmo_modifiedAt' 
						WHERE ehmo_id ='$ehmo_id'";
			$r_upemphmo = mysqli_query($conhris,$q_upemphmo) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'modalemploymentHMOConfirmationRemoveEvent'){

		$ehmo_id 		= $_POST["ehmo_id"];
		$q_delemphmo 	= "DELETE FROM employmenthmo WHERE ehmo_id='$ehmo_id'";
		$r_delemphmo 	= mysqli_query($conhris,$q_delemphmo) or die(mysql_error());
		echo "Successfully Deleted!";

	}



	if($master_key === 'showlistofmasterfileemployeehmo'){

		$EmpID 		= $_POST["EmpID"];
		$EmpAppID 	= $_POST["EmpAppID"];
		$q_emphmo 	= "SELECT * FROM employmenthmo WHERE ehmo_EmpID='$EmpID' order by ehmo_createdAt desc";
        $r_emphmo   = mysqli_query($conhris,$q_emphmo) or die(mysql_error());
        $d_emphmo  	= mysqli_num_rows($r_emphmo);
        if($d_emphmo > 0 ){
            while($d_emphmo = mysqli_fetch_assoc($r_emphmo)) {

                $ehmo_id 			= $d_emphmo['ehmo_id'];
                $ehmo_serial 		= strtoupper($d_emphmo['ehmo_serial']);
                $ehmo_mbhID 		= $d_emphmo['ehmo_mbhID'];
                $ehmo_particular 	= htmlspecialchars_decode($d_emphmo['ehmo_particular'], ENT_QUOTES);
                $ehmo_status 		= strtoupper($d_emphmo['ehmo_status']);
                $ehmo_createdBy 	= $d_emphmo['ehmo_createdBy'];
                $ehmo_category 		= $d_emphmo['ehmo_category'];
                $ehmo_EmpName 		= htmlspecialchars_decode($d_emphmo['ehmo_EmpName'], ENT_QUOTES);
                $ehmo_givendate 	= date('Y-m-d', strtotime($d_emphmo['ehmo_createdAt']));
                $ehmo_periodDate 	= date('d M, Y', strtotime($d_emphmo['ehmo_periodDate']));
                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

                $q_mhmo = "SELECT * FROM masterfile_benefitshmo WHERE mbh_id='$ehmo_mbhID'";
				$r_mhmo = mysqli_query($conhris,$q_mhmo) or die(mysql_error());
				$d_mhmo = mysqli_num_rows($r_mhmo);
				if($d_mhmo > 0 ){
					while($d_mhmo = mysqli_fetch_assoc($r_mhmo)) {
						$mbh_particular = strtoupper(htmlspecialchars_decode($d_mhmo['mbh_particular'], ENT_QUOTES));
					}
				}else{
					$mbh_particular = "UNKNOWN";
				}

                $q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$ehmo_createdBy'";
				$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
				$d_memployee = mysqli_num_rows($r_memployee);
				if($d_memployee > 0 ){
					while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

						if($d_memployee['MName'] === ""){
							$memployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
						}else{
							$memployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
						}
						$memployeeName 	= str_replace("-", " - ", $memployeeName);
					    $memployeeName 	= ucwords(strtolower($memployeeName));
					    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

						if($d_memployee['CallSign'] === '*'){
							$CallSign 	= '';
						}else{
							$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
						}

						$src = "http://127.0.0.1/motormate_hrms/".$d_memployee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_memployee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}

				if($ehmo_status === "ACTIVE"){
					$bgcolor = "success";
				}else{
					$bgcolor = "danger";
				}

				$historycount = 0;

				echo '

					<li class="list-group-item border-bottom border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> HMO Status : '.$ehmo_status.'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-secondary fs-sm">'.strtoupper(date('M d, Y', strtotime($d_emphmo['ehmo_periodDate']))).'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                            	<div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$memployeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
                                
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">HMO : '.$mbh_particular.'</h5>
                                    <p class="mb-0">'.ucwords($ehmo_category).' : <b class="text-dark">'.strtoupper($ehmo_EmpName).'</b><br/>Number : <b class="text-dark">'.$ehmo_particular.'</b></p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">';

                                    	echo '
		                                	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                    <a href="#" 
							                    	id="edit*+*+*'.
							                    	$ehmo_id.'*+*+*'.
							                    	$mbh_particular.'*+*+*'.
							                    	$ehmo_particular.'*+*+*'.
							                    	strtolower($ehmo_status).'*+*+*'.
							                    	$historycount.'*+*+*'.
							                    	$ehmo_periodDate.'*+*+*'.
							                    	$ehmo_category.'*+*+*'.
							                    	$ehmo_EmpName.'">
							                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                    </a>
							                </div>
	                                	';

	                                	echo '
	                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
							                    <a href="#" 
							                    	id="print*+*+*'.
							                    	$ehmo_id.'*+*+*'.
							                    	$mbh_particular.'*+*+*'.
							                    	$ehmo_particular.'*+*+*'.
							                    	strtolower($ehmo_status).'*+*+*'.
							                    	$historycount.'*+*+*'.
							                    	$ehmo_periodDate.'*+*+*'.
							                    	$ehmo_category.'*+*+*'.
							                    	$ehmo_EmpName.'">
							                    	<i class="ri-printer-line text-success align-bottom me-1"></i>
							                    </a>
							                </div>
	                                	';

	                                	if($configCategory === "superadministrator"){

                                    		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
								                    <a href="#" 
								                    	id="remove*+*+*'.
								                    	$ehmo_id.'*+*+*'.
								                    	$mbh_particular.'*+*+*'.
								                    	$ehmo_particular.'*+*+*'.
								                    	strtolower($ehmo_status).'*+*+*'.
								                    	$historycount.'*+*+*'.
							                    		$ehmo_periodDate.'*+*+*'.
							                    		$ehmo_category.'*+*+*'.
							                    		$ehmo_EmpName.'">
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
			                                <h5 class="mt-2">" Uh no hmo available. "</h5>
                                    		<p class="text-muted mb-0">we did not find any HMO Overview in the List.</p>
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

	if($master_key === 'showlistofmasterfileemployeehmoprint'){
		
		$ehmo_serial 							= strtoupper($_POST["ehmo_serial"]);
		$mes_particular 						= strtoupper($_POST["mes_particular"]);
		$printcertificateID 					= $_POST["ehmo_id"];
		$printcertificatemccStatus 				= $_POST["mcc_status"];
		$_SESSION['printcertificateID'] 		= $printcertificateID;
		$_SESSION['printcertificatemccStatus'] 	= $printcertificatemccStatus;
		$_SESSION['printcertificateempStatus'] 	= $mes_particular;
		$_SESSION['printcertificatemccSerial'] 	= $ehmo_serial;
		echo "Successfully Employment Certificate!";

	}



	include("conn_close.php");
	
 ?>