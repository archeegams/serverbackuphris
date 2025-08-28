<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$curDateTime	= date('Y/m/d H:i:s');
	$currentDate 	= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$createdBy 		= $_SESSION['hris_EmpID'];
	$createdAt		= date('Y/m/d H:i:s');
	$modifiedBy 	= $_SESSION['hris_EmpID'];
	$modifiedAt		= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'listofmasterfilemployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["searchemployee"];

		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>0 
						and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' 
						or me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";
		
		}else if($config_area === "affiliates"){

			$q_count = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);

			if($d_count[0] == 1){

				$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $d_selectedbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;
				
			}else{
				$get_branchid 	= '';
				$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $get_branchid.', '.$d_selectedbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);
			}

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>0 
						and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE '%".$idSearchEmployee."%' or 
						me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_mesID asc limit 0,15";

	 	
		}


		// $q_counter 	= "SELECT COUNT(*) FROM masterfile_cashflowheader WHERE (mcfh_particular LIKE '%".$idSearchcashFlow."%') 
		// 			order by mcfh_status asc, mcfh_particular asc"; 
		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "230";
		}else if($counter <= 10){
			$height = $counter * 58.5;
		}else{
			$height = "586";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
							'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
							or me.me_companyID LIKE '%".$idSearchEmployee."%') 
							order by emps.emps_mesID asc limit 0,15";
			
			}else if($config_area === "affiliates"){

				$q_count = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
				$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
				$d_count = mysqli_fetch_row($r_count);

				if($d_count[0] == 1){

					$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
					$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
					if($d_selectedbranch > 0 ){
						while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
							$get_branchid = $d_selectedbranch['conreq_compID'];
						}
					}
					$selected_id = $get_branchid;
					
				}else{
					$get_branchid 	= '';
					$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
					$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
					if($d_selectedbranch > 0 ){
						while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
							$get_branchid = $get_branchid.', '.$d_selectedbranch['conreq_compID'];
						}
					}
					$get_branch 	= substr($get_branchid, 1);
					$branchid_array = array_map('intval', explode(',', $get_branch));
					$selected_id 	= implode("','", $branchid_array);
				}

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>0 
							and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE '%".$idSearchEmployee."%' or 
							me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID LIKE '%".$idSearchEmployee."%') 
							order by emps.emps_mesID asc limit 0,15";

			}
			
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$EmpID 			= $d_employee['EmpID'];
					if($d_employee['MName'] === ""){
						$getName = $d_employee['FName'].' '.$d_employee['LName'];
					}else{
						$getName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
					}

					$empWStatusID 	= $d_employee['me_empwsID'];
					$positionName 	= $d_employee['mpos_particular'];
					$emps_mesID 	= $d_employee['emps_mesID'];
					$me_companyID 	= $d_employee['me_companyID'];
					$me_appID 		= $d_employee['me_appID'];
					$comp_name 		= $d_employee['comp_name'];
					$me_mcsID 		= $d_employee['me_mcsID'];
					$comp_id 		= $d_employee['comp_id'];
					$branch_id 		= $d_employee['branch_id'];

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

					$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
					$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
					$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
					if($d_MEmpStatus > 0 ){
						while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {
							$mes_id = $d_MEmpStatus['mes_id'];
							if($mes_id == 1 || $mes_id == 21){
								$getEmpStatus 	= "success";
								$mes_particular = $d_MEmpStatus['mes_particular'];
							}else{
								$getEmpStatus 	= "danger";
								$mes_particular = $d_MEmpStatus['mes_particular'];
							}


				    	}
					}else{
						$getEmpStatus 	= "Unknown";
						$mes_particular = "Unknown";
					}

					// $q_mcivilStatus = "SELECT * from masterfile_civilstatus WHERE mcs_id='$me_mcsID'";
					// $r_mcivilStatus = mysqli_query($conhris,$q_mcivilStatus) or die(mysql_error());
					// $d_mcivilStatus = mysqli_num_rows($r_mcivilStatus);
					// if($d_mcivilStatus > 0 ){
					// 	while($d_mcivilStatus = mysqli_fetch_assoc($r_mcivilStatus)) {
					// 		echo '<th style="text-align:center;">'.strtoupper($d_mcivilStatus['mcs_particular']).'</th>';
					// 	}
					// }


					$employeeCount = $employeeCount + 1;
					echo '

						<li class="list-group-item list-group-item-info">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$EmpID.'" class="p-0"
	                                	id="idEmployee*+*+*'.
	                                	$EmpID.'*+*+*'.
	                                	strtoupper($getName).'*+*+*'.
	                                	$getwrkstatus.'*+*+*'.
	                                	$imagesource.'*+*+*'.
	                                	$positionName.'*+*+*'.
	                                	$getEmpStatus.'*+*+*'.
	                                	$me_companyID.'*+*+*'.
	                                	$me_appID.'*+*+*'.
	                                	$mes_particular.'*+*+*'.
	                                	$comp_name.'*+*+*'.
	                                	$me_mcsID.'*+*+*'.
	                                	$comp_id.'*+*+*'.
	                                	$branch_id.'">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.ucwords(strtolower($getName)).'</p>
	                                </a>';

	                                if($mes_particular === "Active" || $mes_particular === "Transferred"){

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';

	                                }else{

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';
	                                }
	                                
	                            echo '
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
	                            	<div class="card-body text-center p-5">
		                                <div class="spinner-border text-success" role="status">
		                                    <span class="visually-hidden">Loading...</span>
		                                </div>
		                                <div class="mt-4">
		                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$idSearchEmployee.'</b> in the List.</p>
		                                </div>
		                            </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

				';

			}

		echo '
        		</ul>
        	</div>
        ';

	}


	if($master_key === 'listofmasterfiledeductions'){

		$EmpID 					= $_POST["idEmpID"];
		$listofsearchdeductions = $_POST["listofsearchdeductions"];

		$q_dforinoutcnt = "SELECT COUNT(*) FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE dfo.dfo_EmpID='$EmpID' and 
						dfo.dfo_mdfoID=mdfo.mdfo_id and dfo.dfo_status='ongoing' and dfo.dfo_particular LIKE '%".$listofsearchdeductions."%' 
						order by dfo.dfo_periodDate desc"; 
		$r_dforinoutcnt = mysqli_query($conhris,$q_dforinoutcnt) or die(mysql_error());
		$d_dforinoutcnt = mysqli_fetch_row($r_dforinoutcnt);
		$dforinoutcount = $d_dforinoutcnt[0];

		if($dforinoutcount == 0){
			$height = "280";
		}else if($dforinoutcount <= 6){
			$height = $dforinoutcount * 58.5;
		}else{
			$height = "351";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			$q_ddforinout 	= "SELECT * FROM deduction_forinout as dfo, masterfile_deductionout as mdfo WHERE dfo.dfo_EmpID='$EmpID' and 
							dfo.dfo_mdfoID=mdfo.mdfo_id and dfo.dfo_status='ongoing' and dfo.dfo_particular LIKE '%".$listofsearchdeductions."%' 
							order by dfo.dfo_periodDate desc";
			$r_ddforinout 	= mysqli_query($conhris,$q_ddforinout) or die(mysql_error());
			$d_ddforinout	= mysqli_num_rows($r_ddforinout);
			if($d_ddforinout > 0 ){
				while($d_ddforinout = mysqli_fetch_assoc($r_ddforinout)) {

					$dfo_id 			= $d_ddforinout['dfo_id'];
	                $dfo_serial 		= strtoupper($d_ddforinout['dfo_serial']);
	                $dfo_EmpID 			= $d_ddforinout['dfo_EmpID'];
	                $dfo_mdfoID 		= $d_ddforinout['dfo_mdfoID'];
	                $mdfo_abbreviation 	= $d_ddforinout['mdfo_abbreviation'];

	                if($mdfo_abbreviation === ""){
	                	$mdfo_abbreviation = "";
	                }else{
	                	$mdfo_abbreviation = strtoupper($mdfo_abbreviation)."*";
	                }

	                
	                $dfo_periodDate 	= date('d M, Y', strtotime($d_ddforinout['dfo_periodDate']));
	                $dfo_startedDate 	= date('d M, Y', strtotime($d_ddforinout['dfo_startedDate']));
	                $dfo_endedDate 		= date('d M, Y', strtotime($d_ddforinout['dfo_endedDate']));

	                $showperiodDate 	= strtoupper(date('M d, Y', strtotime($d_ddforinout['dfo_periodDate'])));
	                $showstartedDate 	= strtoupper(date('M d, Y', strtotime($d_ddforinout['dfo_startedDate'])));
	                $showendedDate 		= strtoupper(date('M d, Y', strtotime($d_ddforinout['dfo_endedDate'])));

	                $dfo_particular 	= htmlspecialchars_decode($d_ddforinout['dfo_particular'], ENT_QUOTES);
	                $mdfo_category 		= $d_ddforinout['mdfo_category'];
	                $dfo_totalTerm 		= $d_ddforinout['dfo_totalTerm'];
	                $dfo_totalAmount 	= $d_ddforinout['dfo_totalAmount'];
	                $dfo_totalDeduct 	= $d_ddforinout['dfo_totalDeduct'];
	                $dfo_balance 		= $d_ddforinout['dfo_balance'];
	                $dfo_status 		= $d_ddforinout['dfo_status'];
	                $dfo_createdBy 		= $d_ddforinout['dfo_createdBy'];
	                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

	                $ddescription 	= strtoupper($dfo_particular).', '.$showstartedDate.' - '.$showendedDate;

	                $q_mdeductionOUT = "SELECT * FROM masterfile_deductionout WHERE mdfo_id='$dfo_mdfoID'";
					$r_mdeductionOUT = mysqli_query($conhris,$q_mdeductionOUT) or die(mysql_error());
					$d_mdeductionOUT = mysqli_num_rows($r_mdeductionOUT);
					if($d_mdeductionOUT > 0 ){
						while($d_mdeductionOUT = mysqli_fetch_assoc($r_mdeductionOUT)) {
							$mdfo_particular = strtoupper(htmlspecialchars_decode($d_mdeductionOUT['mdfo_particular'], ENT_QUOTES));
						}
					}else{
						$mdfo_particular = "UNKNOWN";
					}

	                $q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$dfo_createdBy'";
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

							$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_memployee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$gettransac 	= 0;
					$q_pyddinout 	= "SELECT SUM(pout_deducted), COUNT(pout_deducted) FROM payroll_deductionsinout WHERE 
									pout_dfoID='$dfo_id' and pout_category IN ('manual','deduct')"; 
					$r_pyddinout 	= mysqli_query($conhris,$q_pyddinout) or die(mysql_error());
					$d_pyddinout 	= mysqli_fetch_row($r_pyddinout);
					if($d_pyddinout[0] === ""){
						$getbalance = round($dfo_totalAmount, 2);
						$gettransac = $d_pyddinout[1];
					}else{
						$getbalance = round($dfo_totalAmount, 2) - round($d_pyddinout[0], 2);
						$gettransac = $d_pyddinout[1];
					}

					if($mdfo_category === "forout"){
						$bgcolor = "secondary";
					}else{
						$bgcolor = "success";
					}


					echo '

						<li class="list-group-item list-group-item-info">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$memployeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>

	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$EmpID.'"  class="p-0" 
	                                	id="ldeduct*+*+*'.
	                                	$dfo_id.'*+*+*'.
	                                	round($dfo_totalAmount,2).'*+*+*'.
	                                	$dfo_totalDeduct.'*+*+*'.
	                                	$dfo_balance.'*+*+*'.
	                                	$ddescription.'*+*+*'.
	                                	round($dfo_totalAmount,2).'*+*+*'.
	                                	$dfo_mdfoID.'">
	                                	<p class="fw-medium text-truncate mb-0">'.$mdfo_abbreviation.''.strtoupper($dfo_particular).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate"><i class="ri-bank-card-line text-danger align-bottom"></i> LA : <b class="text-dark">'.number_format($dfo_totalAmount,2).'</b> • DD : <b class="text-dark">'.number_format($dfo_totalDeduct,2).'</b> • <b class="text-dark">'.$showperiodDate.'</b></div>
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
				                                <h5 class="mt-2" id="">" Hooray ! "</h5>
	                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">_'.$listofsearchdeductions.' pending</b> loans or deductions</p>
				                            </div>
				                        </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

		    	';

			}

		echo '
        		</ul>
        	</div>
        ';

	}


	if($master_key === 'listofmasterfileacknowledgereceipt'){

		$pout_dfoID 	=  $_POST["deductID"];
		$tdeductAmount 	=  $_POST["tdeductAmount"];
		$totalbalance 	= 0;
		$counteralter 	= 0;

		$q_pforinoutcnt = "SELECT COUNT(*) FROM payroll_deductionsinout WHERE pout_dfoID='$pout_dfoID' order by pout_createdAt desc"; 
		$r_pforinoutcnt = mysqli_query($conhris,$q_pforinoutcnt) or die(mysql_error());
		$d_pforinoutcnt = mysqli_fetch_row($r_pforinoutcnt);
		$pforinoutcount = $d_pforinoutcnt[0];

		if($pforinoutcount == 0){
			$height = "280";
		}else if($pforinoutcount <= 6){
			$height = $pforinoutcount * 58.5;
		}else{
			$height = "351";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			$q_ddforinout 	= "SELECT * FROM payroll_deductionsinout WHERE pout_dfoID='$pout_dfoID' order by pout_createdAt desc";
			$r_ddforinout 	= mysqli_query($conhris,$q_ddforinout) or die(mysql_error());
			$d_ddforinout	= mysqli_num_rows($r_ddforinout);
			if($d_ddforinout > 0 ){
				while($d_ddforinout = mysqli_fetch_assoc($r_ddforinout)) {

					$counteralter 		=  $counteralter + 1;
					$pout_id 			= $d_ddforinout['pout_id'];
	                $pout_arnumber 		= strtoupper($d_ddforinout['pout_arnumber']);
	                $pout_periodPayroll = strtoupper(date('M d, Y', strtotime($d_ddforinout['pout_periodPayroll'])));
	                $pout_todeduct 		= $d_ddforinout['pout_todeduct'];
	                $pout_deducted 		= round($d_ddforinout['pout_deducted'],2);
	                $pout_balance 		= round($d_ddforinout['pout_balance'],2);
	                $pout_category 		= $d_ddforinout['pout_category'];
	                $pout_createdBy 	= $d_ddforinout['pout_createdBy'];
	                $virtualBalance 	= $pout_deducted + $pout_balance;
	                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

	                $q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$pout_createdBy'";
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

							$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_memployee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					if($pout_category === "deduct"){
						$bgcolor 		= "success";
						$totalbalance 	= $totalbalance + $pout_deducted;
					}else if($pout_category === "manual"){
						$bgcolor 		= "primary";
						$totalbalance 	= $totalbalance + $pout_deducted;
					}else{
						$bgcolor		= "warning";
					}


					echo '

						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$memployeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>

	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$pout_id.'"  class="p-0" 
	                                	id="ar*+*+*">
	                                	<p class="fw-medium text-truncate mb-0">#'.strtoupper($pout_arnumber).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">
	                                	<i class="ri-bank-card-line text-'.$bgcolor.' align-bottom"></i> 
	                                	<b class="text-dark">'.strtoupper($pout_category).' : '.number_format($pout_deducted,2).'</b> • 
	                                	<b class="text-dark">'.$pout_periodPayroll.'</b>
	                                </div>
	                           	</div>

	                           	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Balance">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="kBalance*+*+*">
		                            	'.number_format($pout_balance,2).'
		                            </a>
		                        </div>
	                           	';

	                           	if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($pout_category)).'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="check*+*+*'.
					                            $pout_id.'*+*+*'.
												$pout_arnumber.'*+*+*'.
												$pout_deducted.'*+*+*'.
												$pout_balance.'*+*+*'.
												$pout_category.'*+*+*'.
												round($virtualBalance,2).'">
				                            	<i class="ri-check-line text-'.$bgcolor.' align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $pout_id.'*+*+*'.
												$pout_arnumber.'*+*+*'.
												$pout_deducted.'*+*+*'.
												$pout_balance.'*+*+*'.
												$pout_category.'*+*+*'.
												round($virtualBalance,2).'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        	// <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                        //     <a href="#" class="d-block text-body p-1 px-2" 
				                    //         id="remove*+*+*'.
				                    //         $pout_id.'*+*+*'.
									// 		$pout_arnumber.'*+*+*'.
									// 		$pout_deducted.'*+*+*'.
									// 		$pout_balance.'*+*+*'.
									// 		$pout_category.'*+*+*'.
									// 		round($virtualBalance,2).'">
			                        //     	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                        //     </a>
			                        // </div>

		                        }else{

		                        	if($counteralter == 1){

		                        		if($pout_category === "manual"){

			                           		echo '

					                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
						                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="edit*+*+*'.
							                            $pout_id.'*+*+*'.
														$pout_arnumber.'*+*+*'.
														$pout_deducted.'*+*+*'.
														$pout_balance.'*+*+*'.
														$pout_category.'*+*+*'.
														round($virtualBalance,2).'">
						                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>

					                    	';

			                           	}else{

			                           		echo '

					                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($pout_category)).'">
						                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="check*+*+*"'.
							                            $pout_id.'*+*+*'.
														$pout_arnumber.'*+*+*'.
														$pout_deducted.'*+*+*'.
														$pout_balance.'*+*+*'.
														$pout_category.'*+*+*'.
														round($virtualBalance,2).'">
						                            	<i class="ri-check-line text-'.$bgcolor.' align-bottom me-1"></i>
						                            </a>
						                        </div>

					                    	';

			                           	}


		                        	}else{

		                        		echo '

				                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($pout_category)).'">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="check*+*+*"'.
						                            $pout_id.'*+*+*'.
													$pout_arnumber.'*+*+*'.
													$pout_deducted.'*+*+*'.
													$pout_balance.'*+*+*'.
													$pout_category.'*+*+*'.
													round($virtualBalance,2).'">
					                            	<i class="ri-check-line text-'.$bgcolor.' align-bottom me-1"></i>
					                            </a>
					                        </div>

				                    	';

		                        	}
			                        	

		                        }

	                        echo '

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
				                                <h5 class="mt-2" id="">" Oops...! Something went Wrong ! "</h5>
	                                        	<p class="text-muted mb-0">We did not find any available Acknowledgement Receipt</p>
				                            </div>
				                        </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

		    	';

			}

		echo '
        		</ul>
        	</div>
        ';

        $remainingBalance = $tdeductAmount - $totalbalance;

        echo '*#*#*'.number_format($remainingBalance,2);
        echo '*#*#*'.round($remainingBalance,2);

	}


	if($master_key === 'gettotalremaingbalance'){

		$pout_balance 	= $_POST["pout_balance"];
		$pout_deducted 	= $_POST["pout_deducted"];
		$totalRBalance 	= $pout_balance - $pout_deducted;

		echo round($totalRBalance,2);

	}

	if($master_key === 'gettotaldedcutions'){

		$pout_balance 	= $_POST["pout_balance"];
		$prem_balance 	= $_POST["prem_balance"];
		$totalRBalance 	= $pout_balance - $prem_balance;

		echo round($totalRBalance,2);

	}


	if($master_key === 'modalacknowlegmentreceiptConfirmationEvent'){
		
		$currentDate 	= date('Y-m-d');
		$currentMonth 	= date('m');
		$currentYear 	= date('Y');
		$loanAmount 	= round($_POST["tdeductAmount"], 2);

		$pout_id 		= $_POST["pout_id"];
		$pout_EmpID 	= $_POST["EmpID"];
		$pout_todeduct 	= $_POST["pout_todeduct"];
		$pout_dfoID 	= $_POST["pout_dfoID"];
		$pout_compID 	= $_POST["pout_compID"];
		$pout_branchID 	= $_POST["pout_branchID"];
		
		$deductDescript = $_POST["deductDescript"];
		$pout_arnumber 	= $_POST["pout_arnumber"];
		$pout_deducted 	= $_POST["pout_deducted"];
		$prem_balance 	= $_POST["prem_balance"];
		$pout_category 	= $_POST["pout_category"];
		$pout_serial 	= 'man'.substr(uniqid(), 5, 8);
		if($pout_arnumber === ""){
			$arnumber 	= strtoupper('AR'.substr(uniqid(), 5, 8));
		}else{
			$arnumber 	= strtoupper($pout_arnumber);
		}

		// echo $dfo_status
		if($pout_id == 0){

			$q_pydedcutcnt 	= "SELECT COUNT(*) FROM payroll_deductionsinout WHERE pout_arnumber='$arnumber' and pout_deducted='$pout_deducted' 
							and pout_dfoID='$pout_dfoID'"; 
			$r_pydedcutcnt 	= mysqli_query($conhris,$q_pydedcutcnt) or die(mysql_error());
			$d_pydedcutcnt 	= mysqli_fetch_row($r_pydedcutcnt);
			if($d_pydedcutcnt[0] == 0){

				if($pout_arnumber === ""){
					$arnumber 	= strtoupper('AR'.substr(uniqid(), 5, 8)).'-'.date('ymd');
				}
				
				$q_inpout 	= "INSERT INTO payroll_deductionsinout VALUES(null,'$pout_serial','$pout_compID','$pout_branchID','$pout_EmpID',
							'$pout_dfoID','$arnumber','$currentDate','$currentMonth','$currentYear','$currentDate','$currentDate','$pout_todeduct',
							'$pout_deducted','$prem_balance','$pout_category','active','$createdBy','$createdAt','$createdBy','$createdAt')";
				$r_inpout 	= mysqli_query($conhris,$q_inpout) or die(mysql_error());

				$q_pyddinout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_dfoID='$pout_dfoID'"; 
				$r_pyddinout 	= mysqli_query($conhris,$q_pyddinout) or die(mysql_error());
				$d_pyddinout 	= mysqli_fetch_row($r_pyddinout);
				$dfo_balance 	= $loanAmount - $d_pyddinout[0];
				if($dfo_balance < 0 || $dfo_balance == 0){
					$dfo_balance 	= 0;
					$dfo_status 	= "paid";
				}else{
					$dfo_balance 	= round($dfo_balance, 2);
					$dfo_status 	= "ongoing";
				}
				$q_upddfout = "UPDATE deduction_forinout SET dfo_balance='$dfo_balance', dfo_status='$dfo_status', dfo_modifiedBy='$createdBy', 
							dfo_modifiedAt='$createdAt' WHERE dfo_id='$pout_dfoID'";
				$r_upddfout = mysqli_query($conhris,$q_upddfout) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uppout  	= "UPDATE payroll_deductionsinout SET pout_arnumber='$pout_arnumber', pout_deducted='$pout_deducted', 
						pout_balance='$prem_balance', pout_modifiedBy='$createdBy', pout_modifiedAt='$createdAt' WHERE pout_id='$pout_id'";
			$r_uppout 	= mysqli_query($conhris,$q_uppout) or die(mysql_error());

			$q_pyddinout 	= "SELECT SUM(pout_deducted) FROM payroll_deductionsinout WHERE pout_dfoID='$pout_dfoID'"; 
			$r_pyddinout 	= mysqli_query($conhris,$q_pyddinout) or die(mysql_error());
			$d_pyddinout 	= mysqli_fetch_row($r_pyddinout);
			$dfo_balance 	= $loanAmount - $d_pyddinout[0];
			if($dfo_balance < 0 || $dfo_balance == 0){
				$dfo_balance 	= 0;
				$dfo_status 	= "paid";
			}else{
				$dfo_balance 	= round($dfo_balance, 2);
				$dfo_status 	= "ongoing";
			}
			$q_upddfout = "UPDATE deduction_forinout SET dfo_balance='$dfo_balance', dfo_status='$dfo_status', dfo_modifiedBy='$createdBy', 
						dfo_modifiedAt='$createdAt' WHERE dfo_id='$pout_dfoID'";
			$r_upddfout = mysqli_query($conhris,$q_upddfout) or die(mysql_error());
			echo "altered";

		}
	}

	include("conn_close.php");
	
 ?>