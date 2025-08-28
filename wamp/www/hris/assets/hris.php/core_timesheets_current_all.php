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

	if($master_key === 'idCompany'){

		echo '<option id="0">Select Your Company</option>';

		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";
			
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
						comp_status='active'";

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
		$q_covered 	= "SELECT * from timekeepingperiodcover order by tkc_id desc limit 0,24";
		$r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
		$d_covered 	= mysqli_num_rows($r_covered);
		if($d_covered > 0 ){
			while($d_covered = mysqli_fetch_assoc($r_covered)) {
				
				$tkc_id 			= $d_covered['tkc_id'];
				$tkc_periodCover 	= $d_covered['tkc_periodCover'];
				$periodcovertemp 	= (explode(" ",$tkc_periodCover));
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
		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active' 
					order by branch_name asc";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch 	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)) {
				
				$branch_id 	= $d_branch['branch_id'];
				$branch 	= $d_branch['branch_name'];

				echo '<option id="'.$branch_id.'">'.$branch.'</option>';

	    	}

		}

	}


	if($master_key === 'idDeparment'){

		$branch_id 	= $_POST["branch_id"];
		echo '<option selected id="0">Select Your Department</option>';
		$q_tdepartment 	= "SELECT DISTINCT mdep.mdep_particular as departmentlist, 
						mdep.mdep_id, mdep.mdep_type FROM masterfile_employee as me, 
						employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, 
						masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
						and emps.emps_mesID='1' and me.me_empwsID<>'0' and 
						me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
						empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and 
						empd.empd_mdepID=mdep.mdep_id and br.comp_id=com.comp_id 
						order by mdep.mdep_particular asc";
		$r_tdepartment 	= mysqli_query($conhris,$q_tdepartment) or die(mysql_error());
		$d_tdepartment 	= mysqli_num_rows($r_tdepartment);
		if($d_tdepartment > 0 ){
			while($d_tdepartment = mysqli_fetch_assoc($r_tdepartment)) {

				$departmentid 	= $d_tdepartment['mdep_id'];
				$q_cdepartment 	= "SELECT COUNT(*) FROM masterfile_employee as me, 
								employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, 
								company as com, masterfile_department as mdep WHERE 
								me.me_empsID=emps.emps_id and emps.emps_mesID='1' and 
								me.me_empwsID<>'0' and me.me_empdID=empd.empd_id 
								and empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id 
								and br.branch_id='$branch_id' and empd.empd_mdepID=mdep.mdep_id 
								and empd.empd_mdepID=$departmentid and br.comp_id=com.comp_id 
								order by mdep.mdep_particular asc"; 
				$r_cdepartment = mysqli_query($conhris,$q_cdepartment) or die(mysql_error());
				$d_cdepartment = mysqli_fetch_row($r_cdepartment);

				echo '<option id='.$d_tdepartment['mdep_id'].'>('.$d_cdepartment[0].') '.$d_tdepartment['departmentlist'].' '.$d_tdepartment['mdep_type'].'</option>';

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

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, masterfile_department as mdep WHERE 
						me.me_empsID=emps.emps_id and (emps.emps_mesID='1' or emps.emps_mesID='21') 
						and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and 
						br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
						empd.empd_mdepID=mdep.mdep_id order by me.lname asc";

		}else{

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, masterfile_department as mdep WHERE 
						me.me_empsID=emps.emps_id and (emps.emps_mesID='1' or emps.emps_mesID='21') 
						and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and 
						br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
						empd.empd_mdepID=mdep.mdep_id and mdep.mdep_id='$depart_id' 
						order by me.lname asc";

		}

		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$employeeCount 	= $employeeCount + 1;
				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['FName'].' '.$d_employee['MName'].' 
								'.$d_employee['LName'];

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

				$q_tsummary = "SELECT count(*) FROM timekeepingsummary WHERE 
							tks_periodStart='$periodstart' and tks_periodEnd='$periodend' and 
							tks_empID='$EmpID' order by tks_id asc";
				$r_tsummary = mysqli_query($conhris,$q_tsummary) or die(mysql_error());
				$d_tsummary = mysqli_fetch_row($r_tsummary);
				$tks_remarks = "pending";

				if($d_tsummary[0] == 0){

					$tks_serial 	= strtoupper('S'.substr(uniqid(), 0, 11));
					$tks_created_by = $_SESSION['hris_EmpID'];
					$tks_created_at	= date('Y/m/d H:i:s');
					$tks_posted_at	= date('Y/m/d H:i:s');

					$q_esummary = "INSERT INTO timekeepingsummary VALUES(null,'$tks_serial',
								'$EmpID','$periodstart','$periodend','pending','pending',
								'$tks_created_by','$tks_created_at',0,'$tks_posted_at')";
					$r_esummary = mysqli_query($conhris,$q_esummary) or die(mysql_error());
					$tks_id 	= mysqli_insert_id($conhris);

				}else{

					$q_dsummary = "SELECT tks_id, tks_remarks FROM timekeepingsummary WHERE 
		                        tks_periodStart='$periodstart' and tks_periodEnd='$periodend' 
		                        and tks_empID='$EmpID' order by tks_id desc";
		            $r_dsummary = mysqli_query($conhris,$q_dsummary) or die(mysql_error());
		            $d_dsummary = mysqli_fetch_assoc($r_dsummary);
		            if($d_dsummary > 0 ){

		                $tks_remarks 	= $d_dsummary['tks_remarks'];
		                $tks_id 		= $d_dsummary['tks_id'];

		            }else{

		                $tks_remarks 	= "pending";
		                $tks_id 		= 0;

		            }

				}

				if($tks_remarks === "posted"){
					$color = "success";
				}else if($tks_remarks === "pending"){
					$color = "warning";
				}
				// <li class="list-group-item list-group-item-success">
				echo '

					<li class="list-group-item list-group-item-'.$color.'">
                        <div class="d-flex align-items-center">
                            <div class="chat-user-img flex-shrink-0 me-2">
                                <div class="avatar-xs">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$EmpID.'" 
                                	id="timekeeping*+*+*'.$EmpID.'*+*+*'.$periodstart.'*+*+*'.$periodend.'*+*+*'.strtoupper($getName).'*+*+*'.$tks_id.'*+*+*'.$tks_remarks.'*+*+*'.strtoupper(date("Y-M-d", strtotime($d_employee['emps_periodDate']))).'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.$d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'].'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date("Y-M-d", strtotime($d_employee['emps_periodDate']))).', '.strtoupper($tks_remarks).'</div>
                            </div>';

                            if($tks_remarks === "pending"){

                            echo '<div class="flex-shrink-0 ms-3">
	                                <div class="d-flex align-items-center gap-3">
		                                <div>
		                                    <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idAttlogStatus*+*+*'.$EmpID.'*+*+*'.$periodstart.'*+*+*'.$periodend.'*+*+*'.strtoupper($getName).'*+*+*'.$tks_id.'*+*+*'.$tks_remarks.'">
		                                        <i class="ri-settings-4-line align-middle text-success"></i>
		                                    </button>
		                                </div>
	                            	</div>
	                            </div>';
                        	}
                            
                        echo '</div>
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
		$totalnumHours 	= 0;
		$cntRecentAct 	= 0;

		$numworkingdays 	= 0; //ok
		$numworkinghrs 		= 0; //ok

		$numofsunday 		= 0; //ok
		$numofsundayhrs 	= 0; //ok

		$numofworkonrd 		= 0; //ok
		$numofworkonrdhrs 	= 0; //ok

		$numofundertime 	= 0;
		$numofundertimemins = 0;

		$numofabsent 		= 0; //ok
		$numofabsenthrs 	= 0; //ok

		$numofreduction 	= 0; //ok
		$numofreductionhrs 	= 0; //ok

		$otherswithpay 		= 0; //ok
		$otherswithpayhrs 	= 0; //ok

		$otherswithoutpay 	= 0; //ok
		$otherswithoutpayhrs = 0; //ok

		$numofvacation 		= 0; //ok
		$numofvacationhrs 	= 0; //ok

		$numofsick 			= 0; //ok
		$numofsickhrs 		= 0; //ok

		$numoftardiness 	= 0; //ok
		$numoftardinessmins = 0; //ok

		$numofontrip 		= 0; //ok
		$numofontriphrs 	= 0; //ok

		if($idKey === "timekeeping"){

			while (strtotime($idPeriodStart) <= strtotime($idPeriodEnd)) {

				$tnumberOfHours 	= 0;
				$attlogcount 		= 0;
				$currentdate    	= date("Y-m-d", strtotime($idPeriodStart));
				$currentmonthday    = strtoupper(date("M-d", strtotime($idPeriodStart)));
				$attlogstart 		= "";
				$attlogend 			= "";
				$sunattlogstart 	= "";
				$sunattlogend 		= "";
				$biofirst 			= "";
				$biolast 			= "";
				$biototal 			= "";

				$q_biocount = "SELECT count(*) FROM timekeepingcurrent WHERE tk_date='$currentdate' 
							and tk_emp_id='$idEmpID' and tk_status='active' order by tk_time asc";
				$r_biocount = mysqli_query($conhris,$q_biocount) or die(mysql_error());
				$d_biocount = mysqli_fetch_row($r_biocount);
				$colspan 	= 10 - $d_biocount[0];

				echo '<tr>';
					echo '<td class="text-center">'.$currentmonthday.'</td>';

					$q_biometric 	= "SELECT * FROM timekeepingcurrent WHERE tk_date='$currentdate' 
									and tk_emp_id='$idEmpID' and tk_status='active' 
									order by tk_time asc";
					$r_biometric 	= mysqli_query($conhris,$q_biometric) or die(mysql_error());
					$d_biometric 	= mysqli_num_rows($r_biometric);
					if($d_biometric > 0 ){
						while($d_biometric = mysqli_fetch_assoc($r_biometric)) {

							$tk_remarks 	= $d_biometric['tk_remarks'];
							$tk_linkid 		= $d_biometric['tk_linkid'];
							$attlogcount 	= $attlogcount + 1;
							$countlog 		= $attlogcount%2;
							$staticattlog 	= date('H:i', strtotime($d_biometric['tk_time']));
							$tnio_pTime 	= date('H:i:s', strtotime($d_biometric['tk_time']));

							$q_tknoinout 	= "SELECT * FROM timekeepingnoinout WHERE 
											tnio_periodDate='$currentdate' and tnio_empID='$idEmpID' 
											and tnio_periodTime='$tnio_pTime' 
											order by tnio_periodTime asc";
							$r_tknoinout  	= mysqli_query($conhris,$q_tknoinout) or die(mysql_error());
							$d_tknoinout 	= mysqli_num_rows($r_tknoinout );
							if($d_tknoinout > 0 ){
								while($d_tknoinout = mysqli_fetch_assoc($r_tknoinout )) {
									$tnio_id = $d_tknoinout['tnio_id'];
								}
							}

							if($attlogcount == 1){

								$bioin 		= date('H:i', strtotime($d_biometric['tk_time']));
								$biofirst 	= date('H:i', strtotime($d_biometric['tk_time']));
								$biohour 	= explode(":", $bioin);
								$timein 	= $biohour[0].':00';
								$timeend 	= $biohour[0].':20';

								if($timein < $bioin && $timeend > $bioin){

									if($tk_remarks === "notimeinout"){

										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" 
												id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
													<span class="badge badge-pill bg-danger" data-key="t-hot">'.strtoupper(date("h:i", strtotime($d_biometric['tk_time']))).' ('.floor($biohour[1]).')
													</span>
												</a>
											</td>';

									}else{
										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" id="idFirstInLate*#*#*'.$idEmpID.'*#*#*'.$currentdate.'*#*#*'.date('H:i', strtotime($timein)).'*#*#*'.date('H:i', strtotime($bioin)).'*#*#*'.floor($biohour[1]).'">
													'.strtoupper(date("h:i", strtotime($d_biometric['tk_time']))).' ('.floor($biohour[1]).')
												</a>
											</td>';
									}
									

								}else{

									if($tk_remarks === "notimeinout"){

										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" 
													id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
													<span class="badge badge-pill bg-danger" data-key="t-hot">
														'.strtoupper(date("h:i A", 
														strtotime($d_biometric['tk_time']))).'
													</span>
												</a>
											</td>';

									}else{

										echo '<td class="text-center" width="9%">
												'.strtoupper(date("h:i A", 
												strtotime($d_biometric['tk_time']))).'</td>';

									}

								}

								$sunattlogstart = strtotime($d_biometric['tk_time']);

							}else if($countlog == 0){

								if($d_biocount[0] == $attlogcount){

									if($tk_remarks === "notimeinout"){

										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" 
													id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
													<span class="badge badge-pill bg-danger" data-key="t-hot">
														'.strtoupper(date("h:i A", 
														strtotime($d_biometric['tk_time']))).'
													</span>
												</a>
											</td>';

									}else{

										echo '<td class="text-center" width="9%">
												'.strtoupper(date("h:i A", 
												strtotime($d_biometric['tk_time']))).'</td>';

									}

									$sunattlogend 	= strtotime($d_biometric['tk_time']);
									$biolast 		= date('H:i', strtotime($d_biometric['tk_time']));

								}else{

									$attlogstart = strtotime($d_biometric['tk_time']);

									if($tk_remarks === "notimeinout"){

										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" 
													id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
													<span class="badge badge-pill bg-danger" data-key="t-hot">
														'.strtoupper(date("h:i A", 
															strtotime($d_biometric['tk_time']))).'
													</span>
												</a>
											</td>';

									}else{

										echo '<td class="text-center" width="9%">
												'.strtoupper(date("h:i A", 
													strtotime($d_biometric['tk_time']))).'</td>';

									}
									
								}

							}else if($countlog == 1 and $attlogcount >=3 ){

								$attlogend 		= strtotime($d_biometric['tk_time']);
								$lunchinexplode = explode(":", date('H:i', $attlogstart));
								$lunchotexplode = explode(":", date('H:i', $attlogend));
								$getHrstime 	= ($lunchotexplode[0] - $lunchinexplode[0]) * 60;


								if($getHrstime == 0){

									if(round($lunchinexplode[1]) == round($lunchotexplode[1])){
										$getMintime = $lunchinexplode[1] - $lunchotexplode[1];
									// }else if(round($lunchinexplode[1]) > round($lunchotexplode[1])){
									// 	$getMintime = "dako";
									}else{
										$getMintime = ($lunchotexplode[1] - $lunchinexplode[1]);
										// $getMintime = "gamay";
									}


								}else{

									if(round($lunchinexplode[1]) == round($lunchotexplode[1])){
										$getMintime = ($lunchinexplode[1] - $lunchotexplode[1]) + $getHrstime;
									}else if(round($lunchinexplode[1]) > round($lunchotexplode[1])){
										$getMintime = $getHrstime - ($lunchinexplode[1] - $lunchotexplode[1]);
									}else{
										$getMintime = $getHrstime - ($lunchinexplode[1] - $lunchotexplode[1]);
									}


								}

								if($getMintime == 60){

									echo '<td class="text-center" width="9%">
											'.strtoupper(date("h:i A", 
												strtotime($d_biometric['tk_time']))).'
										</td>';


								}else if($getMintime > 60){

									$initiallate = $getMintime - 60;

									if($tk_remarks === "notimeinout"){

										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" 
													id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
													<span class="badge badge-pill bg-danger" data-key="t-hot">
														'.strtoupper(date("h:i A", 
															strtotime($d_biometric['tk_time']))).' ('.$initiallate.')
													</span>
												</a>
											</td>';

									}else{

										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" id="idBreakTimeLate*#*#*'.$idEmpID.'*#*#*'.$currentdate.'*#*#*'.date('H:i', $attlogstart).'*#*#*'.date('H:i', $attlogend).'*#*#*'.$getMintime.'">
													'.strtoupper(date("h:i A", strtotime($d_biometric['tk_time']))).' ('.$initiallate.')
												</a>
											</td>';

									}
									

								}else{

									$snacktimestart = date('H:i:s', $attlogstart);
									$snacktimeend 	= date('H:i:s', $attlogend);
									$midmorningfrom = date('H:i:s', strtotime('9:00:00'));
									$midmorningend 	= date('H:i:s', strtotime('10:30:00'));
									$midafterfrom 	= date('H:i:s', strtotime('15:00:00'));
									$midafterend 	= date('H:i:s', strtotime('16:00:00'));

									if($snacktimestart > $midmorningfrom && $snacktimestart < $midmorningend || $snacktimestart > $midafterfrom && $snacktimestart < $midafterend){

										if($getMintime > 15){
											$initiallate = $getMintime - 15;
											echo '<td class="text-center" width="9%">
													<a href="javascript:void(0);" class="link-danger" id="idSnackTimeLate*#*#*'.$idEmpID.'*#*#*'.$currentdate.'*#*#*'.date('H:i', $attlogstart).'*#*#*'.date('H:i', $attlogend).'*#*#*'.$getMintime.'">
														'.strtoupper(date("h:i A", strtotime($d_biometric['tk_time']))).' ('.$initiallate.')
													</a>
												</td>';

										}else{

											if($tk_remarks === "notimeinout"){

												echo '<td class="text-center" width="9%">
														<a href="javascript:void(0);" class="link-danger" 
															id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
															<span class="badge badge-pill bg-danger" data-key="t-hot">
																'.strtoupper(date("h:i A", 
																	strtotime($d_biometric['tk_time']))).'
															</span>
														</a>
													</td>';

											}else{

												echo '<td class="text-center" width="9%">
														'.strtoupper(date("h:i A", 
															strtotime($d_biometric['tk_time']))).'
													</td>';

											}

										}

									}else{

										if($tk_remarks === "notimeinout"){

											echo '<td class="text-center" width="9%">
													<a href="javascript:void(0);" class="link-danger" 
														id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
														<span class="badge badge-pill bg-danger" data-key="t-hot">
															'.strtoupper(date("h:i A", 
																strtotime($d_biometric['tk_time']))).'
														</span>
													</a>
												</td>';

										}else{

											echo '<td class="text-center" width="9%">
													'.strtoupper(date("h:i A", 
														strtotime($d_biometric['tk_time']))).'
												</td>';

										}

									}

								}

								if($d_biocount[0] == $attlogcount){

									$sunattlogend 	= strtotime($d_biometric['tk_time']);
									$biolast 		= date('H:i', strtotime($d_biometric['tk_time']));

								}

							}else if($d_biocount[0] == $attlogcount){

								if($d_biocount[0]%2 == 0){

									if($tk_remarks === "notimeinout"){

										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" 
													id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
													<span class="badge badge-pill bg-danger" data-key="t-hot">
														'.strtoupper(date("h:i A", 
															strtotime($d_biometric['tk_time']))).'
													</span>
												</a>
											</td>';

									}else{

										echo '<td class="text-center" width="9%">
												'.strtoupper(date("h:i A", 
													strtotime($d_biometric['tk_time']))).'</td>';

									}

									
								}else{


									if($tk_remarks === "notimeinout"){

										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger" 
													id="EventViewer*#*#*notimeinout*#*#*'.$tnio_id.'">
													<span class="badge badge-pill bg-danger" data-key="t-hot">
														'.strtoupper(date("h:i A", strtotime($d_biometric['tk_time']))).' ('.$gettotalmin.')
													</span>
												</a>
											</td>';

									}else{

										echo '<td class="text-center" width="9%">
												<a href="javascript:void(0);" class="link-danger">
													'.strtoupper(date("h:i A", strtotime($d_biometric['tk_time']))).' ('.$gettotalmin.')
												</a>
											</td>';

									}

									
									// echo '<td class="text-center" width="9%">'.strtoupper(date("h:i A", 
									// 	strtotime($d_biometric['tk_time']))).'</td>';

								}
								
								$sunattlogend 	= strtotime($d_biometric['tk_time']);
								$biolast 		= date('H:i', strtotime($d_biometric['tk_time']));
							}

						}
					}

					if($biofirst === "" || $biolast === ""){

						$biototal = 0;

					}else{

						$t1 = strtotime($biofirst);
						$t2 = strtotime($biolast);
						$biototal = floor(($t2 - $t1)/3600);   //$hours = 1.7

						if($biototal >= 8){
							$biototal = 8;
						}else if($biototal >= 6){
							$biototal = 6;
						}else if($biototal >= 4){
							$biototal = 4;
						}else if($biototal >= 2){
							$biototal = 2;
						}

					}

					$weekDay = date('w', strtotime($currentdate));


					$echoActivities = "";
					$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_empID='$idEmpID' 
									and (ta_remark<>'cancelled' or hr_remark<>'rejected') and 
									('".$currentdate."' BETWEEN ta_periodStart and ta_periodEnd) 
									order by ta_periodStart desc";
					$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
					$d_activities 	= mysqli_num_rows($r_activities);
					if($d_activities > 0 ){
						while($d_activities = mysqli_fetch_assoc($r_activities)) {

							$cntRecentAct  	= $cntRecentAct + 1;
							$ta_mtkaCode 	= $d_activities['ta_mtkaCode'];
							$ta_remark 		= $d_activities['ta_remark'];
							if($d_activities['ta_periodDays'] >= 1){

								$numofdays 		= "Whole Day";
								$numberhours 	= 8;
								
							}else{

								$numofdays 		= "Half Day";
								$numberhours 	= 4;

							}
							$categorycolor 	= "warning";
							$q_tacategory 	= "SELECT * FROM timekeepingactivitiescategory 
											WHERE tac_code='$ta_mtkaCode'";
							$r_tacategory 	= mysqli_query($conhris,$q_tacategory) or die(mysql_error());
							$d_tacategory 	= mysqli_num_rows($r_tacategory);
							if($d_tacategory > 0 ){
								while($d_tacategory = mysqli_fetch_assoc($r_tacategory)) {
									$tac_particular = $d_tacategory['tac_particular'];
									$tac_category = $d_tacategory['tac_category'];
									if($tac_category === "approvedwithpay" || $tac_category === "withadditional"){
										$categorycolor 	= "success";
									}else if($tac_category === "approvedwithoutpay" || $tac_category === "withdeduction"){
										$categorycolor 	= "danger";
									}else if($tac_category === "bothwithandwithout"){
										$categorycolor 	= "info";
									}else{
										$categorycolor 	= "info";
									}
								}
							}else{
								$tac_particular = "{err}";
								$categorycolor 	= "warning";
							}

							if($ta_mtkaCode === "ontrip"){

								if($weekDay != 0){

									$numofontrip 	= $numofontrip + 1;
									$numofontriphrs = $numofontriphrs + $numberhours;
									$tnumberOfHours = $tnumberOfHours + $numberhours;

								}



							}else if($ta_mtkaCode === "absent"){

								$numofabsent 	= $numofabsent + 1;
								$numofabsenthrs = $numofabsenthrs + $numberhours;

							}else if($ta_mtkaCode === "reduction"){

								$numofreduction 	= $numofreduction + 1;
								$numofreductionhrs 	= $numofreductionhrs + $numberhours;

							}else if($ta_mtkaCode === "vacation"){

								$numofvacation 		= $numofvacation + 1;
								$numofvacationhrs 	= $numofvacationhrs + $numberhours;
								$tnumberOfHours 	= $tnumberOfHours + $numberhours;

							}else if($ta_mtkaCode === "sick"){

								$numofsick 		= $numofsick + 1;
								$numofsickhrs 	= $numofsickhrs + $numberhours;
								$tnumberOfHours = $tnumberOfHours + $numberhours;

							}else if($ta_mtkaCode === "word"){

								$numofworkonrd 		= $numofworkonrd + 1;
								$numofworkonrdhrs 	= $numofworkonrdhrs + $numberhours;
								$tnumberOfHours = $tnumberOfHours + $numberhours;
								
							}else{


								if($ta_remark === "approvedwithpay"){

									$otherswithpay 		= $otherswithpay + 1;
									$otherswithpayhrs 	= $otherswithpayhrs + $numberhours;
									$tnumberOfHours 	= $tnumberOfHours + $numberhours;

								}else{

									$otherswithoutpay 		= $otherswithoutpay + 1;
									$otherswithoutpayhrs 	= $otherswithoutpayhrs + $numberhours;

								}

								

							}

						
							$echoActivities = $echoActivities.' 
											<a href="javascript:void(0);" class="link-'.$categorycolor.'" 
												id="EventViewer*#*#*'.$ta_mtkaCode.'*#*#*'.$d_activities['ta_id'].'">
												<span class="badge badge-pill bg-'.$categorycolor.' '.$tac_category.'" data-key="t-hot">
													'.strtoupper($d_activities['ta_mtkaCode']).' ('.$numofdays.')
												</span>
											</a>';


				    	}
					}

					$q_tardiness 	= "SELECT * FROM masterfile_employee as me, 
									timekeepingtardiness as tkt WHERE me.EmpID='$idEmpID' 
									and me.EmpID=tkt.tkt_empID and tkt.tkt_periodDate='$currentdate'
									order by tkt.tkt_periodDate desc";
					$r_tardiness 	= mysqli_query($conhris,$q_tardiness) or die(mysql_error());
					$d_tardiness 	= mysqli_num_rows($r_tardiness);
					if($d_tardiness > 0 ){
						while($d_tardiness = mysqli_fetch_assoc($r_tardiness)) {

							$tkt_timeMinute 	= $d_tardiness['tkt_timeMinute'];
							$numoftardiness  	= $numoftardiness + 1;
							$numoftardinessmins = $numoftardinessmins + $tkt_timeMinute;

							$echoActivities = $echoActivities.' 
											<a href="javascript:void(0);" class="link-danger" 
												id="EventViewer*#*#*tardiness*#*#*'.$d_tardiness['tkt_id'].'">
												<span class="badge badge-pill bg-danger" data-key="t-hot">
													Tardiness ('.$tkt_timeMinute.')
												</span>
											</a>';



				    	}
					}


					if($colspan == 10){

						if($weekDay == 0){
							
    						echo '<td class="text-end" colspan="'.$colspan.'">
    								'.$echoActivities.'
    								<span class="badge badge-pill bg-success" data-key="t-hot">Sunday
    								</span>
                                </td>';

	    				}else{

	    					echo '<td class="text-end" colspan="'.$colspan.'">'.$echoActivities.'</td>';

	    				}

					}else{

						if($weekDay == 0){

							if($d_biocount[0] > 1){

								$sungetHrstime 	= number_format(($sunattlogend - $sunattlogstart)/3600,2);
								$sungetMintime 	= number_format((($sungetHrstime-floor($sungetHrstime)) * 60 ),0);
							}else{

								$sungetHrstime = 0;
								$sungetMintime = 0;
							}
							
							if($d_biocount[0]%2 == 0){ 

								echo '<td class="text-end" colspan="'.$colspan.'">
										'.$echoActivities.'
    									<span class="badge badge-pill bg-success" data-key="t-hot">Sunday '.$sungetHrstime.'</span>
    									<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idUnderOverTime*#*#*'.$idEmpID.'*#*#*'.$currentdate.'">
	                                    	<i class="ri-add-circle-line align-middle text-success"></i>
	                                	</button>
    									<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="edit*#*#*'.$idEmpID.'*#*#*'.strtoupper(date("Y-M-d", strtotime($currentdate))).'" data-bs-toggle="tooltip" data-bs-title="Alter Attlog">
                                            <i class="ri-timer-flash-line align-middle text-warning"></i>
                                        </button>
                                	</td>';

							}else{

								echo '<td class="text-end" colspan="'.$colspan.'">
										'.$echoActivities.'
										<span class="badge badge-pill bg-success" data-key="t-hot">Sunday '.$sungetHrstime.'</span>
										<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idUnderOverTime*#*#*'.$idEmpID.'*#*#*'.$currentdate.'">
                                        	<i class="ri-add-circle-line align-middle text-danger"></i>
                                    	</button>
		                                <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="edit*#*#*'.$idEmpID.'*#*#*'.strtoupper(date("Y-M-d", strtotime($currentdate))).'">
                                            <i class="ri-timer-flash-line align-middle text-danger"></i>
                                        </button>
                                	</td>';

							}   

							if(floor($sungetHrstime) >= 8){

								$tnumberOfHours = $tnumberOfHours + 8;

							}else if(floor($sungetHrstime) >= 6){

								$tnumberOfHours = $tnumberOfHours + 6;

							}else if(floor($sungetHrstime) >= 4){

								$tnumberOfHours = $tnumberOfHours + 4;

							}else if(floor($sungetHrstime) >= 3){

								$tnumberOfHours = $tnumberOfHours + round($sungetHrstime);
								
							}else{

								$tnumberOfHours = $tnumberOfHours + floor($sungetHrstime);
								
							}
							
							$numofsunday 	= $numofsunday + 1;
							$numofsundayhrs = $numofsundayhrs + $tnumberOfHours;

	    				}else{

	    					if($d_biocount[0] > 1){

								$sungetHrstime 	= number_format(($sunattlogend - $sunattlogstart)/3600,2);
								$sungetMintime 	= number_format((($sungetHrstime-floor($sungetHrstime)) * 60 ),0);
							}else{

								$sungetHrstime = 0;
								$sungetMintime = 0;
							}

							if(floor($sungetHrstime) >= 8){

								$tnumberOfHours = $tnumberOfHours + 8;

							// }else if(floor($sungetHrstime) >= 5){
							}else if(floor($sungetHrstime) >= 4){

								// $tnumberOfHours = ($tnumberOfHours + floor($sungetHrstime))-1;
								// $tnumberOfHours = ($tnumberOfHours + round($sungetHrstime)) - 1;

								$tnumberOfHours = $tnumberOfHours + 4;

							}else{

								// $tnumberOfHours = $tnumberOfHours + floor($sungetHrstime);
								$tnumberOfHours = $tnumberOfHours + round($sungetHrstime);

							}

							// if more than 8 hours ang daily
							if($tnumberOfHours >= 8){

								$tnumberOfHours = 8;
								$numworkinghrs 	= $numworkinghrs + 8;

							}else{

								$numworkinghrs 	= $numworkinghrs + $tnumberOfHours;

							}

							

							if($d_biocount[0]%2 == 0){ 

								echo '<td class="text-end" colspan="'.$colspan.'">
										'.$echoActivities.'
										<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idUnderOverTime*#*#*'.$idEmpID.'*#*#*'.$currentdate.'">
                                        	<i class="ri-add-circle-line align-middle text-success"></i>
                                    	</button>
		                                <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="edit*#*#*'.$idEmpID.'*#*#*'.strtoupper(date("Y-M-d", strtotime($currentdate))).'">
                                            <i class="ri-timer-flash-line align-middle text-warning"></i>
                                        </button>
                                    </td>';

							}else{

								// just incase 1 attlog only per day
								if($d_biocount[0] == 1){

									echo '<td class="text-end" colspan="'.$colspan.'">
	                               			'.$echoActivities.'
	                               			<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idEntrynoinoutErr*#*#*'.$idEmpID.'*#*#*'.$currentdate.'*#*#*'.date('h:i A', $sunattlogstart).'">
	                                        	<i class="ri-add-circle-line align-middle text-danger"></i>
	                                    	</button>
			                                <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="edit*#*#*'.$idEmpID.'*#*#*'.$currentdate.'">
	                                            <i class="ri-timer-flash-line align-middle text-danger"></i>
	                                        </button>
	                                	</td>';

								}else{

									echo '<td class="text-end" colspan="'.$colspan.'">
	                               			'.$echoActivities.'
	                               			<button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="idEntrynoinout*#*#*'.$idEmpID.'*#*#*'.$currentdate.'*#*#*'.date('h:i A', $sunattlogstart).'*#*#*'.date('h:i A', $sunattlogend).'">
	                                        	<i class="ri-add-circle-line align-middle text-danger"></i>
	                                    	</button>
			                                <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="edit*#*#*'.$idEmpID.'*#*#*'.$currentdate.'">
	                                            <i class="ri-timer-flash-line align-middle text-danger"></i>
	                                        </button>
	                                	</td>';

								}
	                               	

							}  

	    					
	    				}

					}

					$totalnumHours = $totalnumHours + $tnumberOfHours;
					echo '<td class="text-center">'.$tnumberOfHours.' '.$biototal.'</td>';

				echo '</tr>';

				$idPeriodStart = date ("Y-m-d", strtotime("+1 day", strtotime($idPeriodStart)));

			}

			$summaryparticular 	= "";
			$numworkingdays 	= $numworkinghrs / 8;
			$totalsummarycount  = $numworkinghrs + $numworkinghrs + $numofsundayhrs + 
								$numofvacationhrs + $numofsickhrs + $otherswithpayhrs + 
								$otherswithoutpayhrs + $numofabsenthrs + $numofreductionhrs + 
								$numofundertimemins + $numoftardinessmins + $numofontriphrs + 
								$numofworkonrdhrs;

			echo "*+*+*";

			if($numworkinghrs !=0){

	            echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
	                    WD : '.number_format($numworkingdays,2).' Days • '.$numworkinghrs.' Hours
	                </div>';

	            $summaryparticular = $summaryparticular.'Working Days*#*#*'.number_format($numworkingdays,2).' Days*#*#*'.$numworkinghrs.' hours/';

           	}
			
           	if($numofsundayhrs !=0){

           		echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
	                    Sunday: '.$numofsunday.' x • '.$numofsundayhrs.' Hours
	                </div>';

	            $summaryparticular = $summaryparticular.'Sunday*#*#*'.$numofsunday.' x*#*#*'.$numofsundayhrs.' hours/';

           	}


           	if($numofvacationhrs !=0){
           	
	            echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
	                    VL : '.$numofvacation.' Days • '.$numofvacationhrs.' Hours
	                </div>';
	            $summaryparticular = $summaryparticular.'VL*#*#*'.$numofvacation.' Days*#*#*'.$numofvacationhrs.' hours/';

           	}

           	if($numofsickhrs !=0){
           	
	            echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
	                    SIL : '.$numofsick.' Days • '.$numofsickhrs.' Hours
	                </div>';
	            $summaryparticular = $summaryparticular.'SIL*#*#*'.$numofsick.' Days*#*#*'.$numofsickhrs.' hours/';

           	}

           	if($numofontriphrs !=0){
           	
	            echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
	                    OnTrip : '.$numofontrip.' Days • '.$numofontriphrs.' Hours
	                </div>';
	            $summaryparticular = $summaryparticular.'OnTrip*#*#*'.$numofontrip.' Days*#*#*'.$numofontriphrs.' hours/';

           	}

           	if($numofworkonrdhrs !=0){
           	
	            echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
	                    OnTrip : '.$numofworkonrd.' Days • '.$numofworkonrdhrs.' Hours
	                </div>';
	            $summaryparticular = $summaryparticular.'OnTrip*#*#*'.$numofworkonrd.' Days*#*#*'.$numofworkonrdhrs.' hours/';

           	}

           	if($otherswithpayhrs != 0){

            	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-success me-2"></i>
	                    WithPay : '.$otherswithpay.' Days • '.$otherswithpayhrs.' Hours
	                </div>';
	            $summaryparticular = $summaryparticular.'OtherWithPay*#*#*'.$otherswithpay.' Days*#*#*'.$otherswithpayhrs.' hours/';

            }

            if($otherswithoutpayhrs != 0){

            	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>
	                    WithOutPay : '.$otherswithoutpay.'Days • '.$otherswithoutpayhrs.' Hours
	                </div>';
	            $summaryparticular = $summaryparticular.'OtherWithOutPay*#*#*'.$otherswithoutpay.' Days*#*#*'.$otherswithoutpayhrs.' hours/';

            }
                

            if($numofabsenthrs != 0){

            	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
		                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>
		                Absent : '.$numofabsent.' Days • '.$numofabsenthrs.' Hours
		            </div>';
		        $summaryparticular = $summaryparticular.'Absent*#*#*'.$numofabsent.' Days*#*#*'.$numofabsenthrs.' hours/';

            }

            if($numofreductionhrs != 0){

            	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
		                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>
		                Reduction : '.$numofreduction.' Days • '.$numofreductionhrs.' Hours
		            </div>';
		        $summaryparticular = $summaryparticular.'Reduction*#*#*'.$numofreduction.' Days*#*#*'.$numofreductionhrs.' hours/';

            }

            if($numofundertimemins != 0){

            	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>
	                    Undertime : '.$numofabsent.' x • '.$numofundertimemins.' Hours
	                </div>';
	            $summaryparticular = $summaryparticular.'Undertime*#*#*'.$numofabsent.' x*#*#*'.$numofundertimemins.' hours/';

            }

            if($numoftardinessmins != 0){

            	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>
	                    Tardiness : '.$numoftardiness.' x • '.$numoftardinessmins.' Minutes
	                </div>';
	            $summaryparticular = $summaryparticular.'Tardiness*#*#*'.$numoftardiness.' x*#*#*'.$numoftardinessmins.' minutes/';

            }


            if($totalsummarycount == 0){

            	echo '<div class="external-event fc-event text-center" data-class="bg-success-subtle">
	                    <i class="mdi mdi-checkbox-blank-circle font-size-11 text-danger me-2"></i>No Summary Data Found!
	                </div>';

            }


            echo "*+*+*";

            $totalnumDays = $totalnumHours / 8;
            echo '<i class="ph-calendar align-middle me-1"></i>'.number_format($totalnumDays,2).' Days';

			echo "*+*+*";
			echo $summaryparticular;

		}else{



		}


	}

	if($master_key === 'idAttloglist'){

		$idKey 			= $_POST["idKey"];
		$idEmpID 		= $_POST["idEmpID"];
		$idPeriodDate 	= $_POST["idPeriodDate"];
		$numberofattlog = 0;
		$idInactivecnt 	= 0;

		if($idKey === "edit"){

			$currentdate    = date("Y-m-d", strtotime($idPeriodDate));
			
			$q_biometric 	= "SELECT * FROM timekeepingcurrent WHERE tk_date='$currentdate' 
							and tk_emp_id='$idEmpID' order by tk_time asc";
			$r_biometric 	= mysqli_query($conhris,$q_biometric) or die(mysql_error());
			$d_biometric 	= mysqli_num_rows($r_biometric);
			if($d_biometric > 0 ){
				while($d_biometric = mysqli_fetch_assoc($r_biometric)) {

					echo '<tr>';

						if($d_biometric['tk_status'] === 'active'){

							$numberofattlog = $numberofattlog + 1;
							$idInOutcheck 	= $numberofattlog%2;
							echo '<td class="text-center">
									<a class="icon-link link-success" href="#'.$d_biometric['tk_id'].'" id="inactive*+*+*'.$d_biometric['tk_id'].'*+*+*'.$currentdate.'*+*+*'.$idEmpID.'*+*+*'.strtoupper(date("h:i:s A", strtotime($d_biometric['tk_time']))).'">
										<i class="bi bi-toggle-on align-baseline"> active</i>
									</a>
								</td>';
							echo '<td class="text-center">'.strtoupper(date("h:i:s A", 
										strtotime($d_biometric['tk_time']))).'</td>';
							if($idInOutcheck == 1){

								echo '<td class="text-center">IN</td>';

							}else{

								echo '<td class="text-center">OUT</td>';

							}


						}else{

							$idInactivecnt = $idInactivecnt + 1;

							echo '<td class="text-center">
									<a class="icon-link link-danger" href="#'.$d_biometric['tk_id'].'" id="active*+*+*'.$d_biometric['tk_id'].'*+*+*'.$currentdate.'*+*+*'.$idEmpID.'*+*+*'.strtoupper(date("h:i:s A", strtotime($d_biometric['tk_time']))).'">
										<i class="bi bi-toggle-off align-baseline"> inactive</i>
									</a>
								</td>';

							echo '<td class="text-center">'.strtoupper(date("h:i:s A", 
							strtotime($d_biometric['tk_time']))).'</td>';
							echo '<td class="text-center">•</td>';

						}

						
					echo '</tr>';
				}
			}

			echo '*#*#*'.$idInactivecnt;
			
		}


	}

	if($master_key === 'idAttloglist_table'){

		$idStatus 	= $_POST["idStatus"];
		$idAttlogID = $_POST["idAttlogID"];
		$idDate 	= date("Y-m-d", strtotime($_POST["idDate"]));
		$idEmpID 	= $_POST["idEmpID"];
		$numberofattlog = 0;
		$idInactivecnt 	= 0;

		$q_ubiometric  	= "UPDATE timekeepingcurrent SET tk_status='$idStatus', 
						tk_modifiedBy='$hris_EmpID', tk_modifiedAt='$datenowtime' 
						WHERE tk_id='$idAttlogID'";
		$r_ubiometric 	= mysqli_query($conhris,$q_ubiometric) or die(mysql_error());

		$q_biometric 	= "SELECT * FROM timekeepingcurrent WHERE tk_date='$idDate' 
						and tk_emp_id='$idEmpID' order by tk_time asc";
		$r_biometric 	= mysqli_query($conhris,$q_biometric) or die(mysql_error());
		$d_biometric 	= mysqli_num_rows($r_biometric);
		if($d_biometric > 0 ){
			while($d_biometric = mysqli_fetch_assoc($r_biometric)) {

				echo '<tr>';

					if($d_biometric['tk_status'] === 'active'){

						$numberofattlog = $numberofattlog + 1;
						$idInOutcheck 	= $numberofattlog%2;

						echo '<td class="text-center">
								<a class="icon-link link-success" href="#'.$d_biometric['tk_id'].'" id="inactive*+*+*'.$d_biometric['tk_id'].'*+*+*'.$idDate.'*+*+*'.$idEmpID.'*+*+*'.strtoupper(date("h:i A", strtotime($d_biometric['tk_time']))).'">
									<i class="bi bi-toggle-on align-baseline"> active</i>
								</a>
							</td>';

						echo '<td class="text-center">'.strtoupper(date("h:i:s A", 
									strtotime($d_biometric['tk_time']))).'</td>';

						if($idInOutcheck == 1){

							echo '<td class="text-center">IN</td>';

						}else{

							echo '<td class="text-center">OUT</td>';

						}

					}else{

						$idInactivecnt = $idInactivecnt + 1;

						echo '<td class="text-center">
								<a class="icon-link link-danger" href="#'.$d_biometric['tk_id'].'" id="active*+*+*'.$d_biometric['tk_id'].'*+*+*'.$idDate.'*+*+*'.$idEmpID.'*+*+*'.strtoupper(date("h:i A", strtotime($d_biometric['tk_time']))).'">
									<i class="bi bi-toggle-off align-baseline"> inactive</i>
								</a>
							</td>';

						echo '<td class="text-center">'.strtoupper(date("h:i:s A", 
							strtotime($d_biometric['tk_time']))).'</td>';
						echo '<td class="text-center">•</td>';

					}

					
				echo '</tr>';
			}
		}

		echo '*#*#*'.$idInactivecnt;

	}


	if($master_key === 'idAttloglist_TardinessFirstIn'){

		$tkt_serial 		= strtoupper('T'.substr(uniqid(), 0, 11));
		$tkt_empID 			= $_POST["idEmpID"];
		$tkt_periodDate 	= date("Y-m-d", strtotime($_POST["idPeriodDate"]));
		$tkt_timeStart 		= date("H:i:s", strtotime($_POST["idPeriodTime"]));
		$tkt_timeEnd 		= date("H:i:s", strtotime($_POST["idPeriodTimein"]));
		$tkt_timeMinute 	= $_POST["idPeriodMinutes"];
		$tkt_timeDeduction 	= $_POST["idMinDeduction"];
		$tkt_timeTotal 		= $_POST["idMinTotal"];
		$tkt_remark 		= $_POST["idPeriodRemarks"];
		$tkt_created_by 	= $_SESSION['hris_EmpID'];
		$tkt_created_at		= date('Y/m/d H:i:s');

		$q_latecount 	= "SELECT count(*) FROM timekeepingtardiness WHERE tkt_empID='$tkt_empID' 
						and tkt_periodDate='$tkt_periodDate' and tkt_timeStart='$tkt_timeStart' 
						and tkt_timeEnd='$tkt_timeEnd'";
		$r_latecount 	= mysqli_query($conhris,$q_latecount) or die(mysql_error());
		$d_tknoinout	= mysqli_fetch_row($r_latecount);
		$latecounter 	= $d_tknoinout[0];

		if($latecounter == 0){

			$q_tardiness 	= "INSERT INTO timekeepingtardiness VALUES(null,'$tkt_serial',
							'$tkt_empID','$tkt_periodDate','$tkt_timeStart','$tkt_timeEnd',
							'$tkt_timeMinute','$tkt_timeDeduction','$tkt_timeTotal',
							'$tkt_remark','$tkt_created_by','$tkt_created_at')";
			$r_tardiness 	= mysqli_query($conhris,$q_tardiness) or die(mysql_error());
			echo '1';

		}else{

			echo '2';

		}

	}


	if($master_key === 'idAttloglist_PostingConfirm'){

		$tks_id 			= $_POST["tks_id"];
		$tks_empID 			= $_POST["tks_empID"];
		$tks_periodStart 	= $_POST["tks_periodStart"];
		$tks_periodEnd 		= $_POST["tks_periodEnd"];
		$tks_posted_by 		= $_SESSION['hris_EmpID'];
		$tks_posted_at		= date('Y/m/d H:i:s');

		$q_esummary = "UPDATE timekeepingsummary SET tks_remarks='posted', 
					tks_posted_by='$tks_posted_by', tks_posted_at='$tks_posted_at' 
					WHERE tks_id='$tks_id'";
		$r_esummary = mysqli_query($conhris,$q_esummary) or die(mysql_error());


	}

	if($master_key === 'idNoinout'){

		echo '<option id="0">Select No In & Out</option>';
		$q_noinout 	= "SELECT * FROM masterfile_timekeepingnoinout order by mtnio_time asc";
		$r_noinout 	= mysqli_query($conhris,$q_noinout) or die(mysql_error());
		$d_noinout 	= mysqli_num_rows($r_noinout);
		if($d_noinout > 0 ){
			while($d_noinout = mysqli_fetch_assoc($r_noinout)) {
				
				$tnio_id 		= $d_noinout['mtnio_id'];
				$tnio_remark 	= $d_noinout['mtnio_remark'];
				$mtnio_time 	= date('H:i', strtotime($d_noinout['mtnio_time']));
				$tnio_penalty 	= $d_noinout['mtnio_penalty'];

				echo '<option id="'.$tnio_id.'*+*+*'.$tnio_remark.'*+*+*'.$mtnio_time.'*+*+*'.$tnio_penalty.'">
						'.$tnio_remark.'</option>';

	    	}

		}

	}


	if($master_key === 'idAttloglist_noinoutConfirm'){

		$tnio_serial 		= strtoupper('NIO'.substr(uniqid(), 0, 11));
		$tk_serial 			= strtoupper('IO'.substr(uniqid(), 0, 11));
		$tnio_empID 		= $_POST["idEmpID"];
		$tnio_periodDate 	= $_POST["idmtnio_date"];
		$tnio_remark 		= $_POST["idmtnio_remark"];
		$tnio_mtnio_id 		= $_POST["idmtnio_id"];
		$tnio_periodTime 	= date("H:i:s", strtotime($_POST["idmtnio_time"]));
		$tnio_penalty 		= $_POST["idmtnio_penalty"];
		$tnio_created_by 	= $_SESSION['hris_EmpID'];
		$tnio_created_at	= date('Y/m/d H:i:s');

		$q_tknoinout 	= "SELECT count(*) FROM timekeepingnoinout WHERE tnio_empID='$tnio_empID' 
						and tnio_periodDate='$tnio_periodDate' and tnio_mtnio_id='$tnio_mtnio_id'";
		$r_tknoinout 	= mysqli_query($conhris,$q_tknoinout) or die(mysql_error());
		$d_tknoinout	= mysqli_fetch_row($r_tknoinout);
		$noinout_count 	= $d_tknoinout[0];

		if($noinout_count == 0){

			$q_itknoinout 	= "INSERT INTO timekeepingnoinout VALUES(null,'$tnio_serial',
							'$tnio_empID','$tnio_periodDate','$tnio_periodTime','$tnio_remark',
							'$tnio_mtnio_id','$tnio_penalty','unpaid','$tnio_created_by',
							'$tnio_created_at')";
			$r_itknoinout 	= mysqli_query($conhris,$q_itknoinout) or die(mysql_error());
			$tk_linkid 		= mysqli_insert_id($conhris);

			$q_attlog 	= "INSERT INTO timekeepingcurrent VALUES(null,'$tk_serial',
						'$tnio_empID',1001,'$tnio_periodDate','$tnio_periodTime',
						'$tk_linkid','notimeinout','active','$tnio_created_by',
						'$tnio_created_at','$tnio_created_by','$tnio_created_at')";
			$r_attlog 	= mysqli_query($conhris,$q_attlog) or die(mysql_error());

			echo '1';

		}else{

			echo '2';

		}

	}
	

	if($master_key === 'idEventViewer'){

		$idViewerKey 	= $_POST["idViewerKey"];
		$idEventID 		= $_POST["idEventID"];

		if($idViewerKey === "tardiness"){

			echo $idEventID;
			$q_tardiness 	= "SELECT * FROM timekeepingtardiness WHERE tkt_id='$idEventID'";
			$r_tardiness 	= mysqli_query($conhris,$q_tardiness) or die(mysql_error());
			$d_tardiness 	= mysqli_num_rows($r_tardiness);
			if($d_tardiness > 0 ){
				while($d_tardiness = mysqli_fetch_assoc($r_tardiness)) {

					$tkt_serial 	= $d_tardiness['tkt_serial'];
					$tkt_periodDate = date('Y-M-d', strtotime($d_tardiness['tkt_periodDate']));
					$tkt_timeStart 	= date('h:i A', strtotime($d_tardiness['tkt_timeStart']));
					$tkt_timeEnd 	= date('h:i A', strtotime($d_tardiness['tkt_timeEnd']));
					$tkt_timeMinute = $d_tardiness['tkt_timeMinute'];
					$tkt_remark 	= $d_tardiness['tkt_remark'];
					if($tkt_timeMinute == 1){
						$minParticular = "minute";
					}else{
						$minParticular = "minutes";
					}

					echo $tkt_serial.'*+*+*'.
						strtoupper($tkt_periodDate).'*+*+*'.
						$tkt_timeStart.'*+*+*'.
						$tkt_timeEnd.'*+*+*'.
						$tkt_timeMinute.'*+*+*'.
						$tkt_remark.' : <b class="text-primary-emphasis">'.
						$tkt_timeMinute.' '.$minParticular.'</b>*+*+*
						<div class="text-end">
                            <a href="javascript:void(0);" class="btn btn-sm btn-subtle-danger" 
                            	id="tardiness*#*#*remove*#*#*'.$idEventID.'" 
                            	role="button">Delete Forever</a>
                        </div>';

		    	}
			}

		}else if($idViewerKey === "notimeinout"){

			echo $idEventID;
			$q_tknoinout 	= "SELECT * FROM timekeepingnoinout WHERE tnio_id='$idEventID'";
			$r_tknoinout  	= mysqli_query($conhris,$q_tknoinout) or die(mysql_error());
			$d_tknoinout 	= mysqli_num_rows($r_tknoinout );
			if($d_tknoinout > 0 ){
				while($d_tknoinout = mysqli_fetch_assoc($r_tknoinout )) {

					$tnio_serial 		= $d_tknoinout['tnio_serial'];
					$tnio_periodDate 	= date('Y-M-d', strtotime($d_tknoinout['tnio_periodDate']));
					$tnio_periodTime 	= date('h:i A', strtotime($d_tknoinout['tnio_periodTime']));
					$tnio_penalty 		= $d_tknoinout['tnio_penalty'];
					$tnio_remark 		= $d_tknoinout['tnio_remark'];
					$tnio_periodTimeEnd = "";

					echo $tnio_serial.'*+*+*'.
						strtoupper($tnio_periodDate).'*+*+*'.
						$tnio_periodTime.'*+*+*'.
						$tnio_periodTimeEnd.'*+*+*'.
						$tnio_remark.'*+*+*
						<b class="text-primary-emphasis">'.
						number_format($tnio_penalty,2).' Penalty</b>*+*+*
						<div class="text-end">
                            <a href="javascript:void(0);" class="btn btn-sm btn-subtle-danger" 
                            	id="notimeinout*#*#*remove*#*#*'.$idEventID.'" 
                            	role="button">Delete Forever</a>
                        </div>';


				}
			}

		// }else if($idViewerKey === "absent"){

		}else{

			// echo $idEventID;
			$q_tknoinout 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$idEventID'";
			$r_tknoinout  	= mysqli_query($conhris,$q_tknoinout) or die(mysql_error());
			$d_tknoinout 	= mysqli_num_rows($r_tknoinout );
			if($d_tknoinout > 0 ){
				while($d_tknoinout = mysqli_fetch_assoc($r_tknoinout )) {

					$ta_mtkaID 			= $d_tknoinout['ta_mtkaID'];
					$ta_serial 			= $d_tknoinout['ta_serial'];
					$ta_periodStart 	= date('Y-M-d', strtotime($d_tknoinout['ta_periodStart']));
					$ta_periodEnd 		= date('Y-M-d', strtotime($d_tknoinout['ta_periodEnd']));
					$ta_periodDays 		= $d_tknoinout['ta_periodDays'];
					$ta_particular 		= $d_tknoinout['ta_particular'];

					if($ta_periodDays === "0.5"){
						$idEventDays = "Half Day";
					}else if($ta_periodDays == 1){
						$idEventDays = "1 Day";
					}else{
						$idEventDays = $ta_periodDays.' Days';
					}

					$q_tacategory 	= "SELECT * FROM timekeepingactivitiescategory 
									WHERE tac_id='$ta_mtkaID'";
					$r_tacategory 	= mysqli_query($conhris,$q_tacategory) or die(mysql_error());
					$d_tacategory 	= mysqli_num_rows($r_tacategory);
					if($d_tacategory > 0 ){
						while($d_tacategory = mysqli_fetch_assoc($r_tacategory)) {
							$tac_particular = $d_tacategory['tac_particular'];
							$tac_category = $d_tacategory['tac_category'];
							if($tac_category === "approvedwithpay" || $tac_category === "withadditional"){
								$categorycolor 	= "success";
							}else if($tac_category === "approvedwithoutpay" || $tac_category === "withdeduction"){
								$categorycolor 	= "danger";
							}else if($tac_category === "bothwithandwithout"){
								$categorycolor 	= "info";
							}else{
								$categorycolor 	= "info";
							}
						}
					}else{
						$tac_particular = "{err}";
						$categorycolor 	= "warning";
					}

					if($ta_periodStart === $ta_periodEnd){
						$idEventDateActivities = $ta_periodStart;
					}else{
						$idEventDateActivities = $ta_periodStart.' - '.$ta_periodEnd;
					}

					echo '<div class="modal-header p-3 bg-'.$categorycolor.'-subtle">
                            <h5 class="modal-title">Event : '.$tac_particular.'</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                        </div>*+*+*'.
                        strtoupper($idEventDateActivities).'*+*+*'.
                        strtoupper($ta_serial).'*+*+*'.
                        strtoupper($idEventDays).'*+*+*'.
                        $ta_particular;
                        
					// 	<b class="text-primary-emphasis">'.
					// 	number_format($ta_periodDays,2).' Day</b>*+*+*
					// 	<div class="text-end">
                    //         <a href="javascript:void(0);" class="btn btn-sm btn-subtle-danger" 
                    //         	id="notimeinout*#*#*remove*#*#*'.$idEventID.'" 
                    //         	role="button">Delete Forever</a>
                    //     </div>';


				}
			}


		}

	}

	if($master_key === 'EventButton'){

		$idEventKey 	= $_POST["idEventKey"];
		$idEventAction 	= $_POST["idEventAction"];
		$idEventLinkID 	= $_POST["idEventLinkID"];

		if($idEventKey === "tardiness"){

			if($idEventAction === "remove"){
				$q_remove 	= "DELETE FROM timekeepingtardiness WHERE tkt_id='$idEventLinkID'";
				$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
				echo "Data-Relation : Tardiness Link ID #".$idEventLinkID.' is Successfully Deleted!';
			}

		}else if($idEventKey === "notimeinout"){

			if($idEventAction === "remove"){
				$q_remove 	= "DELETE FROM timekeepingnoinout WHERE tnio_id='$idEventLinkID'";
				$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
				$q_linkid 	= "DELETE FROM timekeepingcurrent WHERE tk_linkid='$idEventLinkID' 
							and tk_remarks='notimeinout'";
				$r_linkid 	= mysqli_query($conhris,$q_linkid) or die(mysql_error());
				echo "Data-Relation : No In & Out Link ID #".$idEventLinkID.' is Successfully Deleted!';
			}

		}

	}

	include("conn_close.php");
	
 ?>