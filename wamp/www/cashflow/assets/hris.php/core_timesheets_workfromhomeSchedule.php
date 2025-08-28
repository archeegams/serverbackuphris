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
	$tk_bionumber 	= "135";

	if($master_key === "getWFHChecker"){

		$q_checker 	= "SELECT COUNT(*) FROM timekeepingworkfromhome WHERE wfhd_periodDate='$datenow' and 
					wfhd_empID='$hris_EmpID' and wfhd_status='active'"; 
		$r_checker 	= mysqli_query($conhris,$q_checker) or die(mysql_error());
		$d_checker 	= mysqli_fetch_row($r_checker);

		echo $d_checker[0].'*+*+*';

		if($d_checker[0] == 0){

			echo '

				<div class="card rounded-0 border-0 shadow-none mb-0">
                    <div class="card-body">
	                    <div class="text-center py-5">
	                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                        <h5 class="mt-2">Sorry! No Work From Home Schedule</h5>
	                        <p class="text-muted mb-0">We did not find any schedule for you.</p>
	                    </div>
		            </div>
		        </div>

			';

		}else{

			$wfhcounterlog 	= 0;
			$q_wfhattlog 	= "SELECT * FROM timekeepingcurrent WHERE tk_bionumber='$tk_bionumber' 
							and tk_date='$datenow' and tk_emp_id='$hris_EmpID' order by tk_time asc";
			$r_wfhattlog 	= mysqli_query($conhris,$q_wfhattlog) or die(mysql_error());
			$d_wfhattlog 	= mysqli_num_rows($r_wfhattlog);
			if($d_wfhattlog > 0 ){
				while($d_wfhattlog = mysqli_fetch_assoc($r_wfhattlog)) {

					$wfhcounterlog = $wfhcounterlog + 1;
					$getotal = $wfhcounterlog / 2;
					if(is_int($getotal)){

						$attlogStatus = "LOGOUT";
						echo '

							<li class="list-group-item border-bottom border-dashed">
		                        <div class="d-flex mb-0 align-items-center">
                                    <div class="flex-grow-1">
                                        <span class="badge bg-danger-subtle text-danger">
                                        	'.$attlogStatus.'</span>
                                    </div>
                                    <div class="flex-shrink-0 fs-lg fw-small">
                                    	<p class="fs-md text-muted mb-0">
                                    		'.date("h:i A", strtotime($d_wfhattlog['tk_time'])).' • 
                                        	'.strtoupper(date("Y-M-d", strtotime($d_wfhattlog['tk_date']))).'
                                    	</p>
                                    </div>
                                </div>
		                    </li>

						';

					}else{

						$attlogStatus = "LOGIN";
						echo '

							<li class="list-group-item border-bottom border-dashed">
		                        <div class="d-flex mb-0 align-items-center"  style="border-bottom border-dashed">
                                    <div class="flex-grow-1">
                                        <span class="badge bg-success-subtle text-success">
                                        	'.$attlogStatus.'</span>
                                    </div>
                                    <div class="flex-shrink-0 fs-lg fw-small">
                                    	<p class="fs-md text-muted mb-0">
                                    		'.date("h:i A", strtotime($d_wfhattlog['tk_time'])).' • 
                                        	'.strtoupper(date("Y-M-d", strtotime($d_wfhattlog['tk_date']))).'
                                    	</p>
                                    </div>
                                </div>
		                    </li>

						';

					}
					
		    	}
			}

			if($wfhcounterlog == 0){

				echo '

					<div class="card rounded-0 border-0 shadow-none mb-0">
	                    <div class="card-body">
		                    <div class="text-center py-5">
		                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
		                        <h5 class="mt-2">Sorry! No Time In & Out Found!</h5>
		                        <p class="text-muted mb-0">We did not find any Atllog for you.</p>
		                    </div>
			            </div>
			        </div>

				';

			}

		}

	}

	if($master_key === 'activeWFH'){


		$q_checker 	= "SELECT COUNT(*) FROM timekeepingworkfromhome WHERE wfhd_periodDate='$datenow' and 
					wfhd_empID='$hris_EmpID' and wfhd_status='active'"; 
		$r_checker 	= mysqli_query($conhris,$q_checker) or die(mysql_error());
		$d_checker 	= mysqli_fetch_row($r_checker);

		$q_attlog 	= "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_bionumber='$tk_bionumber' 
					and tk_date='$datenow' and tk_emp_id='$hris_EmpID'"; 
		$r_attlog 	= mysqli_query($conhris,$q_attlog) or die(mysql_error());
		$d_attlog 	= mysqli_fetch_row($r_attlog);

		if($d_checker[0] == 0){

			echo "0";

		}else if($d_attlog[0] == 10){

			echo "10";

		}else{

			$tk_serial 		= strtoupper('WFH'.substr(uniqid(), 0, 11));
			$q_twfhsched 	= "SELECT wfhd_id, wfhd_wfhID FROM timekeepingworkfromhome WHERE 
							wfhd_periodDate='$datenow' and wfhd_empID='$hris_EmpID' 
							and wfhd_status='active'"; 
			$r_twfhsched 	= mysqli_query($conhris,$q_twfhsched) or die(mysql_error());
			$d_twfhsched 	= mysqli_fetch_row($r_twfhsched);
			$wfhd_id 		= $d_twfhsched[0];
			$wfhd_wfhID 	= $d_twfhsched[1];

			$q_tcurrent = "INSERT INTO timekeepingcurrent VALUES(null,'$tk_serial','$hris_EmpID',
						'$tk_bionumber','$datenow','$timenow','$wfhd_wfhID','workfromhome','active',
						'$hris_EmpID','$datenowtime','$hris_EmpID','$datenowtime')";
			$r_tcurrent = mysqli_query($conhris,$q_tcurrent) or die(mysql_error());
			echo "1";
		}


	}


	if($master_key === 'getEmployeeInformation'){

		$employeeCount 		= 0;
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id 
					and emps.emps_mesID<>0 and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
					and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
					me.EmpID='$hris_EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];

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

				$q_WorkStatus 	= "SELECT * FROM employmentworkstatus as empws, 
								masterfile_employmenttype as met WHERE 
								empws.empws_metID=met.met_id and 
								empws.empws_id='$empWStatusID'";
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getWorkStatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getWorkStatus = "Unknown";
				}

				echo $EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getWorkStatus.'*+*+*'.$imagesource;

			}
			

		}

	}



	include("conn_close.php");
	
 ?>