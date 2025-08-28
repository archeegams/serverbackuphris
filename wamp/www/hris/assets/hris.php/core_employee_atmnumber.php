<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];

	if($master_key === 'listofmasterfilatmnumber'){

		echo '<div class="row">';
		$EmpID 			= $_SESSION["hris_EmpID"];
		$q_patmnumber 	= "SELECT * FROM payroll_atmnumber WHERE atm_EmpID='$EmpID' order by atm_effectiveDate desc limit 0,1";
        $r_patmnumber   = mysqli_query($conhris,$q_patmnumber) or die(mysql_error());
        $d_patmnumber  	= mysqli_num_rows($r_patmnumber);
        if($d_patmnumber > 0 ){
            while($d_patmnumber = mysqli_fetch_assoc($r_patmnumber)) {

                $atm_id 		= $d_patmnumber['atm_id'];
                $atm_serial 	= strtoupper($d_patmnumber['atm_serial']);
                $atm_mbnID 		= $d_patmnumber['atm_mbnID'];
                $atm_number 	= $d_patmnumber['atm_number'];
                $atm_status 	= $d_patmnumber['atm_status'];
                $atm_createdBy 	= $d_patmnumber['atm_createdBy'];
                $atm_createdAt 	= date('Y-m-d h:iA', strtotime($d_patmnumber['atm_createdAt']));
                $imagesource 	= "../../motormate_hrms/dist/img/temp.png";

                $q_mbankName = "SELECT * FROM masterfile_bankname WHERE mbn_id='$atm_mbnID'";
				$r_mbankName = mysqli_query($conhris,$q_mbankName) or die(mysql_error());
				$d_mbankName = mysqli_num_rows($r_mbankName);
				if($d_mbankName > 0 ){
					while($d_mbankName = mysqli_fetch_assoc($r_mbankName)) {
						$mbn_code = strtoupper($d_mbankName['mbn_code']);
					}
				}else{
					$mbn_code = "UNKNOWN";
				}

                $q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$EmpID'";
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
				}

				if($atm_status === "active"){
					$bgcolor = "success";
				}else{
					$bgcolor = "danger";
				}

				echo '
                    <div class="col-lg-3">
                        <div class="form-check card-radio">
                            <input id="debitCart02" name="debitCart" type="radio" class="form-check-input" checked>
                            <label class="form-check-label bg-secondary p-4" for="debitCart02">
                                <i class="bi bi-coin position-absolute top-0 end-0 display-1 text-white" style="opacity: 0.06;"></i>
                                <span class="d-flex align-items-center mb-2 pb-4">
                                    <img src="../assets/images/mastercard.png" alt="" height="80">
                                    <p class="ms-auto fs-4 text-white-75" style="margin-top: 20px;">'.$mbn_code.'</p>
                                </span>
                                <span class="fs-3xl text-white fw-medium mb-2 d-block">'.$atm_number.'</span>
                                <span class="d-flex align-items-center">
                                    <span class="fs-xs text-white-75 d-block">'.$employeeName.'</span>
                                    <span class="fs-xxs text-white-75 d-block ms-auto">Valid Year <b>'.date('Y').'</b></span>
                                </span>
                            </label>
                        </div>
                    </div>
               	';
				
            }

        }else{

        	echo '
                <div class="col-lg-3">
                    <div class="form-check card-radio">
                        <input id="debitCart02" name="debitCart" type="radio" class="form-check-input" checked>
                        <label class="form-check-label bg-secondary p-4" for="debitCart02">
                            <i class="bi bi-coin position-absolute top-0 end-0 display-1 text-white" style="opacity: 0.06;"></i>
                            <span class="d-flex align-items-center mb-2 pb-4">
                                <img src="../assets/images/comingsoon.png" alt="" height="80">
                                <p class="ms-auto fs-4 text-white-75" style="margin-top: 20px;">CASH</p>
                            </span>
                            <span class="fs-3xl text-white fw-medium mb-2 d-block">ATM'.strtoupper(substr(uniqid(), 5, 8)).'</span>
                            <span class="d-flex align-items-center">
                                <span class="fs-xs text-white-75 d-block">'.ucwords(strtolower($_SESSION['hris_fullname'])).'</span>
                                <span class="fs-xxs text-white-75 d-block ms-auto">Valid Year <b>'.date('Y').'</b></span>
                            </span>
                        </label>
                    </div>
                </div>
           	';

        }

        echo '</div>';

	}


	include("conn_close.php");
	
 ?>