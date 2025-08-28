<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$currentDate 	= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];

	if($master_key === 'showcurrentsalary'){

		echo '<div class="row">';

		$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$hris_EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$me_emprID 	= $d_employee['me_emprID'];
				$me_appID 	= $d_employee['me_appID'];

				$q_salaryRate 	= "SELECT * from employmentrate WHERE empr_appID='$me_appID' and empr_periodDate <='$currentDate' 
								order by empr_periodDate desc limit 0,1";
				$r_salaryRate 	= mysqli_query($conhris,$q_salaryRate) or die(mysql_error());
				$d_salaryRate 	= mysqli_num_rows($r_salaryRate);
				if($d_salaryRate > 0 ){
					while($d_salaryRate = mysqli_fetch_assoc($r_salaryRate)){
						$empr_id 			= $d_salaryRate['empr_id'];
						$empr_period 		= ucwords($d_salaryRate['empr_period']);
						$empr_basic 		= number_format($d_salaryRate['empr_basic'], 2);
						$empr_periodDate 	= date('M d, Y', strtotime($d_salaryRate['empr_periodDate']));
						$empr_mrtID 		= $d_salaryRate['empr_mrtID'];
						$empr_status 		= $d_salaryRate['empr_status'];
						$empr_modifiedBy 	= $d_salaryRate['empr_modifiedBy'];

						$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empr_modifiedBy'";
						$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
						$d_employee = mysqli_num_rows($r_employee);
						if($d_employee > 0 ){
							while($d_employee = mysqli_fetch_assoc($r_employee)) {

								if($d_employee['MName'] === ""){
									$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
								}else{
									$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
								}
								$modifiedName 	= str_replace("-", " - ", $employeeName);
							    $modifiedName 	= ucwords(strtolower($employeeName));
							    $modifiedName 	= str_replace(" - ", "-", $employeeName);
							}
						}

						echo '
							
	                        <div class="col-lg-3">
	                            <div class="form-check card-radio">
	                                <input type="radio" class="form-check-input" checked>
	                                <label class="form-check-label bg-secondary p-4">
	                                    <i class="bi bi-coin position-absolute top-0 end-0 display-1 text-white" style="opacity: 0.06;"></i>
	                                    <span class="d-flex align-items-center mb-2 pb-4">
	                                        <img src="../assets/images/comingsoon.png" alt="" height="80">
	                                        <p class="ms-auto fs-4 text-white-75" style="margin-top: 20px;">'.substr($empr_period, 0,24).'</p>
	                                    </span>
	                                    <span class="fs-3xl text-white fw-medium mb-2 d-block">'.$empr_basic.'</span>
	                                    <span class="d-flex align-items-center">
	                                        <span class="fs-xs text-white-75 d-block">'.$modifiedName.'</span>
	                                        <span class="fs-xxs text-white-75 d-block ms-auto">Effective <b>'.strtoupper($empr_periodDate).'</b></span>
	                                    </span>
	                                </label>
	                            </div>
	                        </div>
		               	';

					}

					$q_allowances 	= "SELECT * FROM employmentallowances as empa, masterfile_allowancestype as mac WHERE empa.empa_status='active' 
									and empa.empa_macID=mac.mac_ID and empa.empa_appID='$me_appID' order by empa.empa_periodStart desc";
					$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());
					$d_allowances 	= mysqli_num_rows($r_allowances);
					if($d_allowances > 0 ){
						while($d_allowances = mysqli_fetch_assoc($r_allowances)){

							$empa_id 			= $d_allowances['empa_id'];
							$empa_status 		= $d_allowances['empa_status'];
							$mac_particular 	= $d_allowances['mac_particular'];
							$empa_amount 		= number_format($d_allowances['empa_amount'], 2);
							$empa_periodStart 	= date('M d, Y', strtotime($d_allowances['empa_periodStart']));
							$empa_status 		= $d_allowances['empa_status'];
							$empa_modifiedBy 	= $d_allowances['empa_modifiedBy'];
							
							$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empa_modifiedBy'";
							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									if($d_employee['MName'] === ""){
										$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
									}else{
										$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
									}
									$modifiedName 	= str_replace("-", " - ", $employeeName);
								    $modifiedName 	= ucwords(strtolower($employeeName));
								    $modifiedName 	= str_replace(" - ", "-", $employeeName);
								}
							}

							echo '
		                        <div class="col-lg-3">
		                            <div class="form-check card-radio">
		                                <input type="radio" class="form-check-input" checked>
		                                <label class="form-check-label bg-primary p-4">
		                                    <i class="ri-stack-line position-absolute top-0 end-0 display-1 text-white" style="opacity: 0.06;"></i>
		                                    <span class="d-flex align-items-center mb-2 pb-4">
		                                        <img src="../assets/images/comingsoon.png" alt="" height="80">
		                                        <p class="ms-auto fs-4 text-white"  style="margin-top: 20px;">'.substr($mac_particular, 0, 24).'</p>
		                                    </span>
		                                    <span class="fs-3xl text-white fw-medium mb-2 d-block">'.$empa_amount.'</span>
		                                    <span class="d-flex align-items-center">
		                                        <span class="fs-xs text-white-75 d-block">'.$modifiedName.'</span>
		                                        <span class="fs-xxs text-white-75 d-block ms-auto">Effective <b>'.strtoupper($empa_periodStart).'</b></span>
		                                    </span>
		                                </label>
		                            </div>
		                        </div>
			               	';

						}

					}
				}

			}
		}else{

			echo '
                <div class="col-lg-3">
                    <div class="form-check card-radio">
                        <input type="radio" class="form-check-input" checked>
                        <label class="form-check-label bg-secondary p-4">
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