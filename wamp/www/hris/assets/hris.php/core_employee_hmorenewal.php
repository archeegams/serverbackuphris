<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];

	if($master_key === 'showlistofmasterfileemployeehmo'){

		echo '<div class="row">';

		$EmpID 		= $_SESSION["hris_EmpID"];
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
                $ehmo_givendate     = date('Y-m-d', strtotime($d_emphmo['ehmo_createdAt']));
                $hmoexpired         = strtoupper(date('M d, Y', strtotime($ehmo_givendate)));

                $q_hmoRenewal   = "SELECT * FROM employmenthmo_renewal WHERE rhmo_ehmoID='$ehmo_id' order by rhmo_periodEnd desc limit 0,1";
                $r_hmoRenewal   = mysqli_query($conhris,$q_hmoRenewal) or die(mysql_error());
                $d_hmoRenewal   = mysqli_num_rows($r_hmoRenewal);
                if($d_hmoRenewal > 0 ){
                    while($d_hmoRenewal = mysqli_fetch_assoc($r_hmoRenewal)) {
                        $hmoexpired = date('M d, Y', strtotime($d_hmoRenewal['rhmo_periodEnd']));
                    }
                }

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

				echo '
                    <div class="col-lg-3">
                        <div class="form-check card-radio">
                            <input type="radio" class="form-check-input" checked>
                            <label class="form-check-label bg-secondary p-4">
                                <i class="ri-hospital-line position-absolute top-0 end-0 display-1 text-white" style="opacity: 0.06;"></i>
                                <span class="d-flex align-items-center mb-2 pb-4">
                                    <img src="../assets/images/comingsoon.png" alt="" height="80">
                                    <p class="ms-auto fs-4 text-white-75" style="margin-top: 20px;">'.$mbh_particular.'</p>
                                </span>
                                <span class="fs-3xl text-white fw-medium mb-2 d-block">'.str_replace("-", " ", $ehmo_particular).'</span>
                                <span class="d-flex align-items-center">
                                    <span class="fs-xs text-white-75 d-block">'.ucwords(strtolower($ehmo_EmpName)).'</span>
                                    <span class="fs-xxs text-white-75 d-block ms-auto">Valid until <b>'.strtoupper($hmoexpired).'</b></span>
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
                        <input type="radio" class="form-check-input" checked>
                        <label class="form-check-label bg-secondary p-4">
                            <i class="ri-hospital-line position-absolute top-0 end-0 display-1 text-white" style="opacity: 0.06;"></i>
                            <span class="d-flex align-items-center mb-4 pb-4">
                                <img src="../assets/images/comingsoon.png" alt="" height="80">
                                <p class="ms-auto fs-4 text-white-75" style="margin-top: 20px;">FOR APPROVAL</p>
                            </span>
                            <span class="fs-3xl text-white fw-medium mb-2 d-block">HMO'.strtoupper(substr(uniqid(), 5, 8)).'</span>
                            <span class="d-flex align-items-center">
                                <span class="fs-xs text-white-75 d-block">'.ucwords(strtolower($_SESSION['hris_fullname'])).'</span>
                                <span class="fs-xxs text-white-75 d-block ms-auto"><b>'.strtoupper(date('M d, Y')).'</b></span>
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