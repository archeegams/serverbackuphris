<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$timenow 		= date('H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$tk_bionumber 	= $_SESSION['hris_EmpID'];

	if($master_key === "listofWorkfromhomelogs"){

		$q_wfhchecker 	= "SELECT COUNT(*) FROM timekeepingworkfromhome WHERE wfhd_periodDate='$datenow' and wfhd_empID='$hris_EmpID' and 
						wfhd_status='active'"; 
		$r_wfhchecker 	= mysqli_query($conhris,$q_wfhchecker) or die(mysql_error());
		$d_wfhchecker 	= mysqli_fetch_row($r_wfhchecker);
		$checkercounter = $d_wfhchecker[0];

		if($checkercounter == 0){

			$height = "260";

		}else{

			$q_counter 	= "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_bionumber='$tk_bionumber' and tk_date='$datenow' and 
						tk_emp_id='$hris_EmpID' order by tk_time asc"; 
			$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
			$d_counter 	= mysqli_fetch_row($r_counter);
			$counter 	= $d_counter[0];

			if($counter == 0){
				$height = "260";
			}else if($counter <= 10){
				$height = $counter * 58.2;
			}else{
				$height = "582";
			}

		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($checkercounter == 0){

				echo '
					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0">
	                            <div class="card rounded-0 shadow-none mb-0">
	                                <div class="card-body">
	                                	<div class="text-center p-5">
				                            <div class="ri-search-eye-line text-primary display-5" role="status">
				                                <span class="visually-hidden disable-5">Loading...</span>
				                            </div>
				                            <div class="mt-2">
				                                <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
	                                        	<p class="text-muted mb-0">Data Relation : no schedule for work from home.</p>
				                            </div>
				                        </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>
		    	';

			}else{

				$counterAttlog 	= 0;
				$q_wfhtcurrent 	= "SELECT * FROM timekeepingcurrent WHERE tk_bionumber='$tk_bionumber' and tk_date='$datenow' and 
								tk_emp_id='$hris_EmpID' order by tk_time asc";
				$r_wfhtcurrent 	= mysqli_query($conhris,$q_wfhtcurrent) or die(mysql_error());
				$d_wfhtcurrent 	= mysqli_num_rows($r_wfhtcurrent);
				if($d_wfhtcurrent > 0 ){
					while($d_wfhtcurrent = mysqli_fetch_assoc($r_wfhtcurrent)) {

						$tk_serial 		= strtoupper($d_wfhtcurrent['tk_serial']);
						$counterAttlog 	= $counterAttlog + 1;
						$totalAttlog 	= $counterAttlog / 2;
						if(is_int($totalAttlog)){

							echo '
					
								<li class="list-group-item list-group-item-danger border-top border-dashed">
			                        <div class="d-flex align-items-center">
			                            <div class="chat-user-img flex-shrink-0 me-2">
			                                <div class="avatar-xs">
									            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($_SESSION['hris_fullname'])).'">
									                <img src="'.$_SESSION['hris_image'].'" alt="" class="rounded-circle header-profile-user">
									            </div>
			                                </div>
			                            </div>
			                            <div class="flex-grow-1 overflow-hidden">
			                                <h5 class="fs-md mb-0">OUT : '.date("h:i A", strtotime($d_wfhtcurrent['tk_time'])).'</h5>
			                                <div class="text-danger fs-xs text-truncate">
			                                	<i class="ri-qr-scan-2-line align-bottom text-danger"></i> '.strtoupper($tk_serial).'
			                                </div>
			                            </div>
			                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="">
						                    <i class="ri-close-line text-danger align-bottom me-1"></i>
						                </div>
			                        </div>
			                    </li>

							';

						}else{


							echo '
					
								<li class="list-group-item list-group-item-success border-top border-dashed">
			                        <div class="d-flex align-items-center">
			                            <div class="chat-user-img flex-shrink-0 me-2">
			                                <div class="avatar-xs">
									            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($_SESSION['hris_fullname'])).'">
									                <img src="'.$_SESSION['hris_image'].'" alt="" class="rounded-circle header-profile-user">
									            </div>
			                                </div>
			                            </div>
			                            <div class="flex-grow-1 overflow-hidden">
			                                <h5 class="fs-md mb-0">IN : '.date("h:i A", strtotime($d_wfhtcurrent['tk_time'])).'</h5>
			                                <div class="text-success fs-xs text-truncate">
			                                	<i class="ri-qr-scan-2-line align-bottom text-success"></i> '.strtoupper($tk_serial).'
			                                </div>
			                            </div>
			                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="">
						                    <i class="ri-check-line text-success align-bottom me-1"></i>
						                </div>
			                        </div>
			                    </li>

							';

							

						}
						
			    	}

				}else{

					echo '
						<li class="list-group-item border-top border-dashed">
		                    <div>
								<div class="card rounded-0 shadow-none mb-0">
				                    <div class="card-body text-center p-5">
		                                <div class="spinner-border text-success" role="status">
		                                    <span class="visually-hidden">Loading...</span>
		                                </div>
		                                <div class="mt-4">
		                                    <h5 class="mt-2">Sorry, No Time In & Out Found!</h5>
		                                    <p class="text-muted mb-0">We did not find any attlog for you, Please Login and dont forget to Logout!</p>
		                                </div>
		                            </div>
						        </div>
						    </div>
		                </li>

					';

				}



			}

				
		echo '
        		</ul>
        	</div>
        ';

	}

	if($master_key === 'scheduleWorkFromHome'){

		$q_wfhchecker 	= "SELECT COUNT(*) FROM timekeepingworkfromhome WHERE wfhd_periodDate='$datenow' and wfhd_empID='$hris_EmpID' and 
						wfhd_status='active'"; 
		$r_wfhchecker 	= mysqli_query($conhris,$q_wfhchecker) or die(mysql_error());
		$d_wfhchecker 	= mysqli_fetch_row($r_wfhchecker);

		$q_attcurrent 	= "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_bionumber='$tk_bionumber' and tk_date='$datenow' and 
						tk_emp_id='$hris_EmpID'"; 
		$r_attcurrent 	= mysqli_query($conhris,$q_attcurrent) or die(mysql_error());
		$d_attcurrent 	= mysqli_fetch_row($r_attcurrent);

		if($d_wfhchecker[0] == 0){

			echo '0*+*+*Error';

		}else if($d_attcurrent[0] == 10){

			echo '10*+*+*Max';

		}else{

			$tk_serial 		= strtoupper('WFH'.substr(uniqid(), 5, 8));
			$q_timewrfromhm = "SELECT wfhd_id, wfhd_wfhID FROM timekeepingworkfromhome WHERE wfhd_periodDate='$datenow' and wfhd_empID='$hris_EmpID' 
							and wfhd_status='active'"; 
			$r_timewrfromhm = mysqli_query($conhris,$q_timewrfromhm) or die(mysql_error());
			$d_timewrfromhm = mysqli_fetch_row($r_timewrfromhm);
			$wfhd_id 		= $d_timewrfromhm[0];
			$wfhd_wfhID 	= $d_timewrfromhm[1];

			$q_timecurrent 	= "INSERT INTO timekeepingcurrent VALUES(null,'$tk_serial','$hris_EmpID','$tk_bionumber','$datenow','$timenow',
							'$wfhd_wfhID','wkfromhm','active','$hris_EmpID','$datenowtime','$hris_EmpID','$datenowtime')";
			$r_timecurrent 	= mysqli_query($conhris,$q_timecurrent) or die(mysql_error());

			$totalAttlog 	= $d_attcurrent[0] / 2;
			if(is_int($totalAttlog)){
				$getStatusName = " Login ".date('h:iA', strtotime($timenow));
			}else{
				$getStatusName = " Logout ".date('h:iA', strtotime($timenow));
			}

			echo '1*+*+*'.$getStatusName;

		}


	}

	include("conn_close.php");
	
 ?>