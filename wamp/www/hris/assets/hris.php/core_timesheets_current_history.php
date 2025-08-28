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
	$hris_year_emps = $_SESSION['hris_year_emps'];
	$hris_empstatus = $_SESSION['hris_empstatus'];

	if($master_key === 'idCompany'){

		echo '<option id="0">Select Your Company</option>';

		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_remark='active'";
			

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_remark='active'";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}

	}

	if($master_key === 'idPeriodCover'){

		// echo '<option selected id="0">Period Cover</option>';
		$q_covered 	= "SELECT * from timekeeping_covered order by tkc_id desc limit 24 offset 2";
		$r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
		$d_covered 	= mysqli_num_rows($r_covered);
		if($d_covered > 0 ){
			while($d_covered = mysqli_fetch_assoc($r_covered)) {
				
				$tkc_id 			= $d_covered['tkc_id'];
				$tkc_date_covered 	= $d_covered['tkc_date_covered'];
				$periodcovertemp 	= (explode(" ",$tkc_date_covered));
				$periodstart 		= $periodcovertemp[0];
				$periodend 			= $periodcovertemp[1];

				echo '<option id="'.$tkc_id.'*+*+*'.$periodstart.'*+*+*'.$periodend.'">
						'.$periodstart.' • '.$periodend.'</option>';

	    	}

		}

	}

	if($master_key === 'idBranch'){

		$comp_id 	= $_POST["comp_id"];
		echo '<option selected id="0">Select Your Branch</option>';
		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_stat='active' 
					order by branch asc";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch 	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)) {
				
				$branch_id 	= $d_branch['branch_id'];
				$branch 	= $d_branch['branch'];

				echo '<option id="'.$branch_id.'">'.$branch.'</option>';

	    	}

		}

	}


	if($master_key === 'idDeparment'){

		$branch_id 	= $_POST["branch_id"];
		echo '<option selected id="0">Select Your Department</option>';

		$q_tdepartment 	= "SELECT DISTINCT dep.department as departmentlist, dep.id, dep.category 
						FROM tblemployeemasterfile as em, employee_designation as ed, 
						position as p, employee_employment_status as eemps, branch as br, 
						company as com, department as dep WHERE em.emp_status_id=eemps.emps_id 
						and eemps.emps_status='1' and em.work_status_id<>'0' and 
						em.position_status_id=ed.empp_id and ed.empp_position=p.posid and 
						ed.empp_branch=br.branch_id and br.branch_id='$branch_id' and 
						ed.empp_department=dep.id and br.comp_id=com.comp_id 
						order by dep.department asc";
		$r_tdepartment 	= mysqli_query($conhris,$q_tdepartment) or die(mysql_error());
		$d_tdepartment 	= mysqli_num_rows($r_tdepartment);
		if($d_tdepartment > 0 ){
			while($d_tdepartment = mysqli_fetch_assoc($r_tdepartment)) {

				$departmentid 	= $d_tdepartment['id'];
				$q_cdepartment 	= "SELECT COUNT(*) FROM tblemployeemasterfile as em, 
								employee_designation as ed, position as p, 
								employee_employment_status as eemps, branch as br, 
								company as com, department as dep WHERE 
								em.emp_status_id=eemps.emps_id and eemps.emps_status='1' and 
								em.work_status_id<>'0' and em.position_status_id=ed.empp_id 
								and ed.empp_position=p.posid and ed.empp_branch=br.branch_id 
								and br.branch_id='$branch_id' and ed.empp_department=dep.id 
								and ed.empp_department=$departmentid and br.comp_id=com.comp_id 
								order by dep.department asc"; 
				$r_cdepartment = mysqli_query($conhris,$q_cdepartment) or die(mysql_error());
				$d_cdepartment = mysqli_fetch_row($r_cdepartment);

				echo '<option id='.$d_tdepartment['id'].'>('.$d_cdepartment[0].') '.$d_tdepartment['departmentlist'].' '.$d_tdepartment['category'].'</option>';

	    	}
		}

	}


	if($master_key === 'getEmployee'){

		$branch_id 		= $_POST["branch_id"];
		$depart_id 		= $_POST["depart_id"];
		$periodstart 	= $_POST["periodstart"];
		$periodend 		= $_POST["periodend"];
		$employeeCount 	= 0;

		if($depart_id == 0){

			$q_employee = "SELECT * FROM tblemployeemasterfile as em, employee_designation as ed, 
						position as p, employee_employment_status as eemps, branch as br, 
						company as com, department as dep WHERE em.emp_status_id=eemps.emps_id 
						and (eemps.emps_status='1' or eemps.emps_status='21') and 
						em.work_status_id<>'0' and em.position_status_id=ed.empp_id and 
						ed.empp_position=p.posid and ed.empp_branch=br.branch_id and 
						br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
						ed.empp_department=dep.id order by em.lname asc";

		}else{

			$q_employee = "SELECT * FROM tblemployeemasterfile as em, employee_designation as ed, 
						position as p, employee_employment_status as eemps, branch as br, 
						company as com, department as dep WHERE em.emp_status_id=eemps.emps_id 
						and (eemps.emps_status='1' or eemps.emps_status='21') and 
						em.work_status_id<>'0' and em.position_status_id=ed.empp_id and 
						ed.empp_position=p.posid and ed.empp_branch=br.branch_id and 
						br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
						ed.empp_department=dep.id and dep.id='$depart_id' 
						order by em.lname asc";

		}

		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$employeeCount = $employeeCount + 1;
				$EmpID 		= $d_employee['EmpID'];
				$getName 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
				if($d_employee['CallSign'] === '*'){
					$CallSign = '';
				}else{
					$CallSign = ' ('.strtoupper($d_employee['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['filename'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['filename'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}


				echo '

					<li>
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xxs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="timekeeping*+*+*'.$EmpID.'*+*+*'.$periodstart.'*+*+*'.$periodend.'*+*+*'.strtoupper($getName).'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.$d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'].'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date("Y-M-d", strtotime($d_employee['emps_date']))).', Pending</div>
                            </div>
                            <div class="flex-shrink-0 ms-3">
                                <div class="d-flex align-items-center gap-3">';

                                    // <div>
                                    //     <h5 class="mb-0 fs-xs text-muted text-center">'.strtoupper(date("M-d", strtotime($d_employee['emps_date']))).'</h5>
                                    // </div>

	                            	// <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none">
                                    //     <i class="bi bi-terminal-plus align-middle"></i>
                                    // </button>

                                    echo '<div>
                                        
                                        <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none">
                                            <i class="bi bi-file-post align-middle"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

				';

			}
			

		}

		if($employeeCount == 0){

			echo '

				<div class="card border-bottom rounded-0 border-0 shadow-none mb-0">
                    <div class="card-body">
	                    <div class="text-center py-4">
	                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                        <h5 class="mt-2">Sorry! No Employee Found</h5>
	                        <p class="text-muted mb-0">We did not find any Employee for you.</p>
	                    </div>
		            </div>
		        </div>

			';

		}

	}

	if($master_key === 'getPeriodCover'){

		$idKey 			= $_POST["idKey"];
		$idEmpID 		= $_POST["idEmpID"];
		$idPeriodStart 	= $_POST["idPeriodStart"];
		$idPeriodEnd 	= $_POST["idPeriodEnd"];
		$aidPeriodStart = $_POST["idPeriodStart"];
		$aidPeriodEnd 	= $_POST["idPeriodEnd"];
		$cntRecentAct 	= 0;
		$numberOfHours 	= 0;

		if($idKey === "timekeeping"){

			while (strtotime($idPeriodStart) <= strtotime($idPeriodEnd)) {

				$tnumberOfHours = 0;
				$currentdate    = date("Y-m-d", strtotime($idPeriodStart));

				echo '<tr>';
					echo '<td class="text-center">'.$currentdate.'</td>';

					$q_biometric 	= "SELECT * FROM timekeeping WHERE tk_date='$currentdate' 
									and tk_emp_id='$idEmpID' order by tk_time asc";
					$r_biometric 	= mysqli_query($conhris,$q_biometric) or die(mysql_error());
					$d_biometric 	= mysqli_num_rows($r_biometric);
					if($d_biometric > 0 ){
						while($d_biometric = mysqli_fetch_assoc($r_biometric)) {

							echo '<td class="text-center" width="9%">'.strtoupper(date("h:i A", 
										strtotime($d_biometric['tk_time']))).'</td>';

						}
					}

					$q_biocount = "SELECT count(*) FROM timekeeping WHERE tk_date='$currentdate' 
								and tk_emp_id='$idEmpID' order by tk_time asc";
					$r_biocount = mysqli_query($conhris,$q_biocount) or die(mysql_error());
					$d_biocount = mysqli_fetch_row($r_biocount);

					$colspan = 10 - $d_biocount[0];

					$weekDay = date('w', strtotime($currentdate));


					if($colspan == 10){

						if($weekDay == 0){
							
    						echo '<td class="text-end" colspan="'.$colspan.'"><span class="badge badge-pill bg-success" data-key="t-hot">Sunday</span></td>';

	    				}else{

	    					echo '<td class="text-center" colspan="'.$colspan.'"></td>';

	    				}

					}else{

						$tnumberOfHours = $tnumberOfHours + 8;
						$numberOfHours 	= $numberOfHours + $tnumberOfHours;

						if($weekDay == 0){

							if($d_biocount[0]%2 == 0){ 

								echo '<td class="text-end" colspan="'.$colspan.'">
    									<span class="badge badge-pill bg-success" data-key="t-hot">Sunday</span>
                                	</td>';

							}else{

								echo '<td class="text-end" colspan="'.$colspan.'">
										<span class="badge badge-pill bg-success" data-key="t-hot">Sunday</span>
		                                <button type="button" class="btn btn-danger btn-sm">
		                                	<i class="bi bi-pencil align-middle"></i> Edit
		                                </button>
                                	</td>';

							}   

    						

	    				}else{

							if($d_biocount[0]%2 == 0){ 

								echo '<td class="text-center" colspan="'.$colspan.'"></td>';

							}else{

								echo '<td class="text-end" colspan="'.$colspan.'">
		                                <button type="button" class="btn btn-danger btn-sm">
		                                	<i class="bi bi-pencil align-middle"></i> Edit
		                                </button>
                                	</td>';

							}   
	    						 
	    					
	    				}

					}
					
					echo '<td class="text-center">'.$tnumberOfHours.'</td>';

				echo '</tr>';

				$idPeriodStart = date ("Y-m-d", strtotime("+1 day", strtotime($idPeriodStart)));

			}

			echo "*+*+*";
			// recent activities loop

			while (strtotime($aidPeriodStart) <= strtotime($aidPeriodEnd)) {

				$currentdate    = date("Y-m-d", strtotime($aidPeriodStart));

				$q_activities 	= "SELECT * FROM tblemployeemasterfile as em, tblfiles as tb WHERE 
								em.EmpID='$idEmpID' and em.EmpID=tb.EmpIDLink and 
								('".$currentdate."' BETWEEN lu_datefrom and lu_dateto) 
								order by tb.date_filed desc";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
				$d_activities 	= mysqli_num_rows($r_activities);
				if($d_activities > 0 ){
					while($d_activities = mysqli_fetch_assoc($r_activities)) {

						$cntRecentAct  = $cntRecentAct + 1;

						if($d_activities['l_noofdays'] >= 1){
							$numofdays = "Whole Day";
						}else{
							$numofdays = "Half Day";
						}

						// <li>
                        //     <h6 class="fs-md">'.strtoupper($d_activities['filestatus']).' 
                        //     	<span class="badge text-bg-info align-middle ms-1">'.$numofdays.'</span>
                        //     </h6>
                        //     <p class="mb-3">'.strtoupper(date("YMd", strtotime($currentdate))).'</p>
                        //     <p class="mb-0">'.strtolower(htmlspecialchars_decode($d_activities['lu_reason'], ENT_QUOTES)).'</p>
                        // </li>

						echo '

							<div class="external-event fc-event" data-class="bg-success-subtle">
                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>'.strtoupper(date("M-d", strtotime($currentdate))).', '.strtoupper($d_activities['filestatus']).' ('.$numofdays.')
                            </div>

						';

			    	}
				}

				$aidPeriodStart = date ("Y-m-d", strtotime("+1 day", strtotime($aidPeriodStart)));

			}

			if($cntRecentAct == 0){

				echo '

					
		                    <div class="text-center py-4" style="margin-top:-20px;">
		                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
		                        <h5 class="mt-2">Sorry! No Activities Found</h5>
		                        <p class="text-muted mb-0">We did not find any Activities for you.</p>
		                    </div>

				';

			}

		}else{



		}


	}


	include("conn_close.php");
	
 ?>