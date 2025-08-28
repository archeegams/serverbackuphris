<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenow 		= date('Y/m/d H:i:s');
	$dateONLY 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$_SESSION['idNotificationCounter'] = 0;
	
	if($master_key === "login_auth"){

		$auth_username 	= $_POST['auth_username'];
		$auth_password 	= hash('sha512', $_POST['auth_password']);

		$q_userCount 	= "SELECT COUNT(*) FROM masterfile_user WHERE mu_username='$auth_username' 
						and mu_password='$auth_password' and mu_system in (4,5)"; 
		$r_userCount 	= mysqli_query($conmasterfile,$q_userCount) or die(mysql_error());
		$d_userCount 	= mysqli_fetch_row($r_userCount);

		if($d_userCount[0] == 1){

			$q_authentication 	= "SELECT mu_emp_id FROM masterfile_user WHERE 
								mu_username='$auth_username' and mu_password='$auth_password' 
								and mu_system in (4,5)"; 
			$r_authentication 	= mysqli_query($conmasterfile,$q_authentication) or die(mysql_error());
			$d_authentication 	= mysqli_fetch_row($r_authentication);
			$auth_EmpID 		= $d_authentication[0];
			$_SESSION['auth_EmpID'] = $d_authentication[0];

			$q_configuration 	= "SELECT COUNT(*) FROM configuration WHERE conf_hrisid='$auth_EmpID' and 
								conf_status='active'"; 
			$r_configuration 	= mysqli_query($conhris,$q_configuration) or die(mysql_error());
			$d_configuration 	= mysqli_fetch_row($r_configuration);

			if($d_configuration[0] == 1){

				$q_hris = "SELECT * FROM masterfile_employee as me, employmentworkstatus as empws, 
						employmentdesignation as empd, branch as b, company as c, 
						masterfile_position as mpos, employmentstatus as emps, 
						masterfile_employmenttype as met WHERE me.me_empwsID=empws.empws_id 
						and empws.empws_metID=met.met_id and me.me_empdID=empd.empd_id 
						and empd.empd_branchID=b.branch_id and b.comp_id=c.comp_id and 
						empd.empd_mposID=mpos.mpos_id and me.me_empsID=emps.emps_id and 
						emps.emps_mesID in (1,5) and me.EmpID='$auth_EmpID'";
				$r_hris = mysqli_query($conhris,$q_hris) or die(mysql_error());
				$d_hris = mysqli_num_rows($r_hris);
				if($d_hris > 0 ){
					while($d_hris = mysqli_fetch_assoc($r_hris)) {

						if($d_hris['CallSign'] === '*'){
							$callsign = "No Callsign";
						}else{
							$callsign = $d_hris['CallSign'];
						}

						$empRateDefault 	= $d_hris['me_emprID'];
						$empPositionID 		= $d_hris['me_empdID'];
						$empWorkStatusID 	= $d_hris['me_empwsID'];
						$empStatusID 		= $d_hris['me_empsID'];
						$emps_periodDate 	= $d_hris['emps_periodDate'];
						$empFullname 		= $d_hris['FName'].' '.$d_hris['MName'].' '.$d_hris['LName'];
						$empCalllsign 		= $callsign;
						$empHired 			= strtoupper(date("YMd", strtotime($d_hris['emps_periodDate'])));
						$empBirthDate 		= strtoupper(date("YMd", strtotime($d_hris['me_birthDate'])));
						$empID 				= $d_hris['me_companyID'];
						$me_imageLink 		= "http://127.0.0.1/motormate_hrms/".$d_hris['me_imageLink'];
						if (@getimagesize($me_imageLink)) {
							$hris_image = "../../motormate_hrms/".$d_hris['me_imageLink'];
						}else{
							$hris_image = "../../motormate_hrms/dist/img/temp.png";
						}

						$me_forAlteration 	= $d_hris['me_forAlteration'];
						$met_particular 	= ucwords(strtolower($d_hris['met_particular']));
						$empTypeDetails 	= strtoupper($d_hris['met_particular']).' ('.
											strtoupper(date("YMd", strtotime($d_hris['empws_periodStart']))).')';

						$me_mcsID 			= $d_hris['me_mcsID'];
						$q_empCivilStatus 	= "SELECT * FROM masterfile_civilstatus WHERE mcs_id='$me_mcsID'";
						$r_empCivilStatus 	= mysqli_query($conhris,$q_empCivilStatus) or die(mysql_error());
						$d_empCivilStatus 	= mysqli_num_rows($r_empCivilStatus);
						if($d_empCivilStatus > 0 ){
							while($d_empCivilStatus = mysqli_fetch_assoc($r_empCivilStatus)) {
								$getCivilStatus = $d_empCivilStatus['mcs_particular'];
					    	}
						}else{
							$getCivilStatus = "Single";
						}
						
						$_SESSION['hris_EmpID'] 	= $d_authentication[0];
						$_SESSION['hris_firstname'] = $d_hris['FName'];
						$_SESSION['hris_fullname'] 	= strtoupper($d_hris['FName']).' '.
													substr($d_hris['MName'],0,1).'. '.
													strtoupper($d_hris['LName']);
						$_SESSION['hris_image'] 	= $d_hris['me_imageLink'];
						$_SESSION['hris_datehired'] = strtoupper(date("YMd", strtotime(
													$d_hris['emps_periodDate'])));
						$_SESSION['hris_yearhired'] = date('Y', strtotime($d_hris['emps_periodDate']));
						// $_SESSION['hris_year_emps']	= date('Y', strtotime($d_hris['emps_periodDate']));
						$_SESSION['hris_empstatus']	= $d_hris['emps_mesID'];
						$_SESSION['hris_gender'] 	= $d_hris['me_gender'];
						$_SESSION['hris_marital'] 	= $d_hris['me_mcsID'];
						$_SESSION['hris_mstatus'] 	= $getCivilStatus;
						
						$_SESSION['applicant_id'] 	= $d_hris['me_appID'];
						$_SESSION['company_id'] 	= $d_hris['comp_id'];
						$_SESSION['branch_id'] 		= $d_hris['branch_id'];
						$_SESSION['hris_mobileNum'] = '+63 '.$d_hris['me_mobileNumber'];
						$_SESSION['auth_secretkey'] = "@archeegams";
						$_SESSION['auth_password'] 	= $auth_password;
						$_SESSION['empRateDefault'] = $empRateDefault;

						$q_configuration 	= "SELECT conf_category, conf_area FROM configuration WHERE conf_hrisid='$auth_EmpID'"; 
						$r_configuration 	= mysqli_query($conhris,$q_configuration) or die(mysql_error());
						$d_configuration 	= mysqli_fetch_row($r_configuration);

						$_SESSION['config_category'] 	= $d_configuration[0];
						$_SESSION['config_area'] 		= $d_configuration[1];

						$q_position	= "SELECT * FROM employmentdesignation as empd, branch as b, 
									company as c, masterfile_position as mpos, 
									masterfile_department as mdep WHERE empd.empd_branchID=b.branch_id 
									and b.comp_id=c.comp_id and empd.empd_mposID=mpos.mpos_id and 
									empd.empd_mdepID=mdep.mdep_id and empd.empd_id='$empPositionID' 
									order by empd.empd_effectiveDate DESC";
						$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
						$d_position = mysqli_num_rows($r_position);
						if($d_position > 0 ){
							while($d_position = mysqli_fetch_assoc($r_position)) {

								$user_PositionID 	= $d_position['mpos_id'];
								$hris_position 		= $d_position['mpos_particular'];
								$emp_company 		= ucwords(strtolower($d_position['comp_name']));
								$emp_branch 		= ucwords(strtolower($d_position['branch_name']));
								$hris_department 	= $d_position['mdep_particular'];
								$mdep_id 			= $d_position['mdep_id'];

					    	}
						}else{

							$user_PositionID 	= 0;
							$hris_position 		= "Unknown";
							$emp_company 		= "Unknown";
							$emp_branch 		= "Unknown";
							$hris_department 	= "Unknown";
							$mdep_id 			= 0;

						}

						if($hris_position === "Branch Cashier"){

							$_SESSION['branchcashier'] 		= "branchcashier";
							$_SESSION['config_category'] 	= "branchcashier";
							echo $d_userCount[0].'*+*+*branchcashier';

						}else if($hris_position === "Finance Staff"){

							$_SESSION['finance'] 			= "finance";
							$_SESSION['config_category'] 	= "finance";
							echo $d_userCount[0].'*+*+*finance';

						}else if($hris_position === "Finance Supervisor" 
									|| $hris_position === "Finance Manager"){

							$_SESSION['financesupervisor'] 	= "financesupervisor";
							$_SESSION['config_category'] 	= "financesupervisor";
							echo $d_userCount[0].'*+*+*financesupervisor';

						}else if($d_configuration[0] === 'superadministrator'){

							$_SESSION['superadministrator'] = "superadministrator";
							$_SESSION['config_category'] 	= "superadministrator";
							echo $d_userCount[0].'*+*+*'.$d_configuration[0];

						}else if($d_configuration[0] === 'boardofdirector'){

							$_SESSION['boardofdirector'] 	= "boardofdirector";
							$_SESSION['config_category'] 	= "boardofdirector";
							echo $d_userCount[0].'*+*+*'.$d_configuration[0];

						}else if($hris_position === "CIACS Deputy Head" 
									|| $hris_position === "CIACS Head" 
										|| $hris_position === "Internal Audit Staff"){

							$_SESSION['auditor'] 			= "auditor";
							$_SESSION['config_category'] 	= "auditor";
							// echo $d_userCount[0].'*+*+*'.$d_configuration[0];
							echo $d_userCount[0].'*+*+*auditor';

						}else{

							echo "1";

						}

						

						$q_empstatus 	= "SELECT * FROM employmentstatus as emps, masterfile_employmentstatus as mes WHERE emps.emps_mesID=mes.mes_id and 
										emps.emps_id='$empStatusID'";
						$r_empstatus 	= mysqli_query($conhris,$q_empstatus) or die(mysql_error());
						$d_empstatus 	= mysqli_num_rows($r_empstatus);
						if($d_empstatus > 0 ){
							while($d_empstatus = mysqli_fetch_assoc($r_empstatus)) {

								$periodStart 		= date("Y-m-d", strtotime($d_empstatus['emps_periodDate']));
								$mes_id 			= $d_empstatus['mes_id'];
								$mes_particularName = $d_empstatus['mes_particular'];
								if($mes_id == 1 || $mes_id == 21){
									$mes_particular = "<span class='badge bg-success'>".
													$d_empstatus['mes_particular']."</span>";
								}else{
									$mes_particular = "<span class='badge bg-danger'>".
													$d_empstatus['mes_particular']."</span>";
								}

								if($d_empstatus['mes_particular'] === 'Active'){
									$periodEnd 	= date_create($dateONLY);
								}else{
									$periodEnd 	= date_create($d_empstatus['emps_periodDate']);
								}

								$periodStart 	= date_create($periodStart);
								$periodDiff 	= date_diff($periodEnd,$periodStart);
								$numberofDays  	= $periodDiff->format("%a");

								if($numberofDays >= 365){
									$gettempone = $numberofDays / 365;
									if(is_int($gettempone)){
										$getfinal 	= $gettempone.' Years';
									}else{
										$getyear 	= explode(".",$gettempone);
										$tempmonth 	= '.'.$getyear[1];
										$gettemptwo = $tempmonth * 12;
										$getmonth 	= explode(".",$gettemptwo);
										$getfinal 	= $getyear[0].' Years • '.$getmonth[0].' Months';
									}
								}else{
									if($numberofDays >= 30.42){
										$gettempone = $numberofDays / 30.42;
										$getmonths 	= explode(".",$gettempone);
										$tempmonth 	= '.'.$getmonths[1];
										$gettemptwo = $tempmonth * 30.42;
										$getdays 	= number_format($gettemptwo,0);
										$getfinal 	= $getmonths[0].' Months • '.$getdays.' Days';
									}else{
										$getfinal 	= $numberofDays.' Days';
									}
								}

					    	}
						}else{
							$getfinal 			= "Not available";
							$mes_particular 	= "Unknown";
							$mes_particularName = "Unknown";
						}

						$_SESSION['hris_image'] 		= $hris_image;
						$_SESSION['hris_fullnamend'] 	= $empFullname;
						$_SESSION['hris_position'] 		= $hris_position;
						$_SESSION['user_PositionID'] 	= $user_PositionID;
						$_SESSION['hris_department'] 	= $hris_department;
						$_SESSION['hris_departmentID'] 	= $mdep_id;
						$_SESSION['hris_yearsservice'] 	= $getfinal;
						$_SESSION['hris_employee_id'] 	= $empID;
						$_SESSION['hris_birthdate'] 	= $empBirthDate;
						$_SESSION['hris_callsign'] 		= $empCalllsign;
						$_SESSION['hris_empstatusdesc'] = $empTypeDetails;
						$_SESSION['hris_companyName'] 	= $emp_company;
						$_SESSION['hris_branchName'] 	= $emp_branch;
						$_SESSION['me_forAlteration'] 	= $me_forAlteration;
						$_SESSION['mes_particular'] 	= $mes_particular;
						$_SESSION['met_particular'] 	= $met_particular;
						$_SESSION['mes_particularName'] = $mes_particularName;
						$_SESSION['closeTransactionUrl'] = "open";
			    	}
				}

			}else{

				echo "1";

			}

		}else{

			echo "0";

		}

	}


 ?>