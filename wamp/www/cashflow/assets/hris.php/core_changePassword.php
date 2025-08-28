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
	$mu_createdBy 	= $_SESSION['hris_EmpID'];
	$mu_createdAt	= date('Y/m/d H:i:s');

	if($master_key === 'changePassword'){

		$mu_emp_id 		= $_POST["mu_emp_id"];
		$oldpassword 	= $_POST["oldpassword"];
		$auth_password 	= hash('sha512', $_POST["oldpassword"]);
		$mu_password 	= hash('sha512', $_POST["newpassword"]);
		$mu_recovery 	= $_POST["newpassword"];


		$q_masterfileUserCount 	= "SELECT COUNT(*) FROM masterfile_user WHERE mu_password='$auth_password' 
								and mu_emp_id='$mu_emp_id'"; 
		$r_masterfileUserCount 	= mysqli_query($conmasterfile,$q_masterfileUserCount) or die(mysql_error());
		$d_masterfileUserCount 	= mysqli_fetch_row($r_masterfileUserCount);
		if($d_masterfileUserCount[0] == 0){

			echo "nodata";

		}else{

			$q_masterfileUser  	= "UPDATE masterfile_user SET mu_password='$mu_password', 
							mu_recovery='$mu_recovery', mu_createdBy='$mu_createdBy', 
							mu_createdAt='$mu_createdAt' WHERE mu_emp_id='$mu_emp_id'";
			$r_masterfileUser 	= mysqli_query($conmasterfile,$q_masterfileUser) or die(mysql_error());
			echo "altered";

		}


	}







































	if($master_key === 'getEmployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["idSearchEmployee"];

		if($config_area === "mgc"){

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and emps.emps_mesID<>0 and me.me_empwsID<>0 and 
						me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";
		
		}else if($config_area === "affiliates"){

			$q_count = "SELECT COUNT(*) FROM configuration_request WHERE confr_hrisid='$hris_EmpID'"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);

			if($d_count[0] == 1){

				$q_selectedbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $d_selectedbranch['confr_request'];
					}
				}
				$selected_id = $get_branchid;
				
			}else{
				$get_branchid 	= '';
				$q_selectedbranch = "SELECT * FROM configuration_request WHERE confr_hrisid='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $get_branchid.', '.$d_selectedbranch['confr_request'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);
			}

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, department as dep WHERE me.me_empsID=emps.emps_id 
						and emps.emps_mesID<>0 and me.me_empwsID<>0 and 
						me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
						empd.empp_department=dep.id and (me.FName LIKE '%".$idSearchEmployee."%' or 
						me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";
	 	
		}

		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', 
								'.$d_employee['FName'].' 
								'.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$empr_appID 	= $d_employee['me_appID'];
				$birthdate 		= date('Y-m-d', strtotime($d_employee['me_birthDate']));
				$idEmpStatus 	= $d_employee['emps_mesID'];
				$emps_id 		= $d_employee['emps_id'];

				$idEmpRate 	= $d_employee['me_emprID'];
				$q_emprate 	= "SELECT empr_period,empr_basic,empr_periodDate from 
							employmentrate WHERE empr_id='$idEmpRate'";
			    $r_emprate 	= mysqli_query($conhris,$q_emprate) or die(mysql_error());
			    $d_emprate 	= mysqli_num_rows($r_emprate);
			    if($d_emprate > 0 ){
			    	while($d_emprate = mysqli_fetch_assoc($r_emprate)) {
			    		$perioddate = strtoupper(date("YMd", strtotime($d_emprate['empr_periodDate'])));
			    		$period     = $d_emprate['empr_period'];
			    		$exactrate  = number_format($d_emprate['empr_basic'],2);
			        }
			    }else{
			    	$perioddate = strtoupper(date("YMd"));
		    		$period     = "unknown";
		    		$exactrate  = "0.00";
			    }
			    $mes_particular = "{err}";
			    $q_EmpStatus 	= "SELECT * from masterfile_employmentstatus WHERE 
			    				mes_id='$idEmpStatus'";
				$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());
				$d_EmpStatus 	= mysqli_num_rows($r_EmpStatus);
				if($d_EmpStatus > 0 ){
					while($d_EmpStatus = mysqli_fetch_assoc($r_EmpStatus)) {
						$mes_particular = $d_EmpStatus['mes_particular'];
					}
				}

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
								empws.empws_metID=met.met_id and empws.empws_id='$empWStatusID'";
				$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
				$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
				if($d_WorkStatus > 0 ){
					while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)) {
						$getwrkstatus = $d_WorkStatus['met_particular'];
			    	}
				}else{
					$getwrkstatus = "Unknown";
				}

				$employeeCount = $employeeCount + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$empr_appID.'*+*+*'.$birthdate.'*+*+*'.$perioddate.'*+*+*'.$period.'*+*+*'.$exactrate.'*+*+*'.$idEmpRate.'*+*+*'.$mes_particular.'*+*+*'.$emps_id.'"

                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords(strtolower($getName)).'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}

		if($employeeCount == 0){

			echo '

				<div class="card rounded-0 border-0 shadow-none mb-0">
                    <div class="card-body">
	                    <div class="text-center py-4">
	                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                        <h5 class="mt-2">Sorry! No Employee Found</h5>
	                        <p class="text-muted mb-0">We did not find any '.$idSearchEmployee.' 
	                        Employee for you.</p>
	                    </div>
		            </div>
		        </div>

			';

		}

	}

	if($master_key === 'getSalaryRate'){

		$idAppID 	= $_POST["idAppID"];
		$idEmpRate 	= $_POST["idEmpRate"];
		
		$_SESSION['idAppID'] = $_POST["idAppID"];
		echo '
			<li>
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        Salary Rate :
                    </div>
                </div>
            </li>
		';
		$q_salary = "SELECT * from employmentrate WHERE empr_appID='$idAppID' 
					order by empr_periodDate desc";
		$r_salary = mysqli_query($conhris,$q_salary) or die(mysql_error());
		$d_salary = mysqli_num_rows($r_salary);
		if($d_salary > 0 ){
			while($d_salary = mysqli_fetch_assoc($r_salary)){

				$empr_id 			= $d_salary['empr_id'];
				$empr_period 		= $d_salary['empr_period'];
				$empr_periodDate 	= date('Y-M-d', strtotime($d_salary['empr_periodDate']));
				$empr_basic 		= number_format($d_salary['empr_basic'], 2);

				if($idEmpRate === $empr_id){

					echo '

						<li>
	                        <div class="d-flex align-items-center">
	                            <div class="flex-grow-1">
	                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i> '.strtoupper($empr_periodDate).' <span class="badge bg-info-subtle text-info">'.$empr_period.'</span>
	                            </div>
	                            <div class="flex-shrink-0 text-muted">
	                                '.$empr_basic.'
	                            </div>
	                        </div>
	                    </li>

					';

				}else{

					echo '

						<li>
	                        <div class="d-flex align-items-center">
	                            <div class="flex-grow-1">
	                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i> '.strtoupper($empr_periodDate).' <span class="badge bg-info-subtle text-info">'.$empr_period.'</span>
	                            </div>
	                            <div class="flex-shrink-0 text-muted">
	                                '.$empr_basic.'
	                            </div>
	                        </div>
	                    </li>

					';

				}

					

			}
		}


	}

	

	include("conn_close.php");
	
 ?>