<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenow 		= date('Y/m/d H:i:s');
	$date_now 		= date('Y/m/d');
	$currentdate 	= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];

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
								$getEmpStatus 	= "<span class='badge bg-success'>".
												$d_MEmpStatus['mes_particular']."</span>";
								$mes_particular = $d_MEmpStatus['mes_particular'];
								$bgcolor 		= "success";
							}else{
								$getEmpStatus 	= "<span class='badge bg-danger'>".
												$d_MEmpStatus['mes_particular']."</span>";
								$mes_particular = $d_MEmpStatus['mes_particular'];
								$bgcolor 		= "danger";
							}


				    	}
					}else{
						$getEmpStatus 	= "Unknown";
						$mes_particular = "Unknown";
						$bgcolor 		= "info";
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
	                                	$bgcolor.'">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.ucwords(strtolower($getName)).'</p>
	                                </a>';

	                                if($mes_particular === "Active" || $mes_particular === "Transferred"){

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('M d, Y', strtotime($d_employee['emps_periodDate']))).'</div>';

	                                }else{

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('M d, Y', strtotime($d_employee['emps_periodDate']))).'</div>';
	                                }
	                                
	                            echo '</div>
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


	if($master_key === 'showemployeeinformation'){

		$EmpID 		= $_POST["EmpID"];
		$EmpAppID 	= $_POST["EmpAppID"];

		$q_hris = "SELECT * FROM masterfile_employee as me, employmentworkstatus as empws, 
				employmentdesignation as empd, branch as b, company as c, 
				masterfile_position as mpos, employmentstatus as emps, 
				masterfile_employmenttype as met WHERE me.me_empwsID=empws.empws_id 
				and empws.empws_metID=met.met_id and me.me_empdID=empd.empd_id 
				and empd.empd_branchID=b.branch_id and b.comp_id=c.comp_id and 
				empd.empd_mposID=mpos.mpos_id and me.me_empsID=emps.emps_id and 
				emps.emps_mesID<>0 and me.EmpID='$EmpID'";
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
				$hris_birthdate 	= strtoupper(date("YMd", strtotime($d_hris['me_birthDate'])));
				$empID 				= $d_hris['me_companyID'];
				$me_imageLink 		= "http://127.0.0.1/motormate_hrms/".$d_hris['me_imageLink'];
				if (@getimagesize($me_imageLink)) {
					$hris_image = "../../motormate_hrms/".$d_hris['me_imageLink'];
				}else{
					$hris_image = "../../motormate_hrms/dist/img/temp.png";
				}
				$PermanentAdd 	= $d_hris['P_AddressBlkSt'].''.$d_hris['P_AddressBrgy'].', '.
								$d_hris['P_AddressCityTown'].', '.$d_hris['P_AddressProvince'];
				$CurrentAddress = $d_hris['C_AddressBlkSt'].''.$d_hris['C_AddressBrgy'].', '.
								$d_hris['C_AddressCityTown'].', '.$d_hris['C_AddressProvince'];

				$me_forAlteration 	= $d_hris['me_forAlteration'];
				$met_particular 	= ucwords(strtolower($d_hris['met_particular']));
				$empTypeDetails 	= strtoupper($d_hris['met_particular']).' ('.
									strtoupper(date("YMd", strtotime($d_hris['empws_periodStart']))).')';

				$hris_datehired 	= strtoupper(date("YMd", strtotime($d_hris['emps_periodDate'])));
				$hris_mobileNum 	= '+63 '.$d_hris['me_mobileNumber'];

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
						$hris_position 		= $d_position['mpos_particular'];
						$hris_companyName 	= ucwords(strtolower($d_position['comp_name']));
						$hris_branchName 	= ucwords(strtolower($d_position['branch_name']));
						$hris_department = $d_position['mdep_particular'];

			    	}
				}else{
					$hris_position 		= "Unknown";
					$hris_companyName 	= "Unknown";
					$hris_branchName 	= "Unknown";
					$hris_department 	= "Unknown";
				}

				$q_empstatus 	= "SELECT * FROM employmentstatus as emps, masterfile_employmentstatus as mes WHERE 
								emps.emps_mesID=mes.mes_id and emps.emps_id='$empStatusID'";
				$r_empstatus 	= mysqli_query($conhris,$q_empstatus) or die(mysql_error());
				$d_empstatus 	= mysqli_num_rows($r_empstatus);
				if($d_empstatus > 0 ){
					while($d_empstatus = mysqli_fetch_assoc($r_empstatus)) {

						$periodStart 		= date("M d, Y", strtotime($d_empstatus['emps_periodDate']));
						$mes_id 			= $d_empstatus['mes_id'];
						$mes_particularName = $d_empstatus['mes_particular'];

						if($mes_id == 1 || $mes_id == 21){
							$mes_particular = "<span class='badge bg-success'>".$d_empstatus['mes_particular']."</span>";
							$bgcolor 		= "success";
						}else{
							$mes_particular = "<span class='badge bg-danger'>".$d_empstatus['mes_particular']."</span>";
							$bgcolor 		= "danger";
						}

						if($d_empstatus['mes_particular'] === 'Active'){
							$periodEnd 	= date_create($date_now);
						}else{
							$periodEnd 	= date_create($d_empstatus['emps_periodDate']);
						}

						$periodStart 	= date_create($periodStart);
						$periodDiff 	= date_diff($periodEnd,$periodStart);
						$numberofDays  	= $periodDiff->format("%a");

						if($numberofDays >= 365){
							$gettempone = $numberofDays / 365;
							if(is_int($gettempone)){

								if($gettempone == 1){
									$getfinal 	= $gettempone.' Year';
								}else{
									$getfinal 	= $gettempone.' Years';
								}
								
							}else{

								$getyear 	= explode(".",$gettempone);
								$tempmonth 	= '.'.$getyear[1];
								$gettemptwo = $tempmonth * 12;
								$getmonth 	= explode(".",$gettemptwo);

								if($getmonth[0] <= 1){
									$eventMonth = "Month";
								}else{
									$eventMonth = "Months";
								}

								if($getyear[0] == 1){
									$getfinal 	= $getyear[0].' Year • '.$getmonth[0].' '.$eventMonth;
								}else{
									$getfinal 	= $getyear[0].' Years • '.$getmonth[0].' '.$eventMonth;
								}
									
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

				echo $hris_datehired.'*+*+*'.
					$empTypeDetails.'*+*+*'.
					$getfinal.'*+*+*'.
					$empID.'*+*+*'.
					$empCalllsign.'*+*+*'.
					$hris_mobileNum.'*+*+*'.
					$hris_companyName.'*+*+*'.
					$hris_branchName.'*+*+*'.
					$hris_department.'*+*+*'.
					strtoupper($PermanentAdd).'*+*+*'.
					strtoupper($CurrentAddress).'*+*+*

					<img src="'.$hris_image.'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                    <div class="mt-1">
                        <h5>'.$empFullname.' <i class="bi bi-patch-check-fill align-baseline text-'.$bgcolor.' ms-1"></i></h5>
                        <p class="text-muted" style="margin-top: -5px;">'.$hris_position.'</p>
                    </div>*+*+*

					'.$hris_birthdate;
 			}
		}
	}



	if($master_key === 'showlistofemployeedesignation'){

		$EmpID 		= $_POST["EmpID"];
		$EmpAppID 	= $_POST["EmpAppID"];

		$q_employee = "SELECT * from masterfile_employee WHERE me_appID='$EmpAppID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)){
				$me_empdID 	= $d_employee['me_empdID'];
			}
		}else{
			$me_empdID 	= 0;
		}

		$q_eDesignation = "SELECT * from employmentdesignation WHERE empd_appID='$EmpAppID' order by empd_effectiveDate desc";
		$r_eDesignation = mysqli_query($conhris,$q_eDesignation) or die(mysql_error());
		$d_eDesignation = mysqli_num_rows($r_eDesignation);
		if($d_eDesignation > 0 ){
			while($d_eDesignation = mysqli_fetch_assoc($r_eDesignation)){

				$empd_id 			= $d_eDesignation['empd_id'];
				$empd_appID 		= $d_eDesignation['empd_appID'];
				$empd_remark 		= $d_eDesignation['empd_remark'];
				$empd_modifiedBy 	= $d_eDesignation['empd_modifiedBy'];
				$empd_status 		= $d_eDesignation['empd_status'];
				$empd_dparticular 	= $d_eDesignation['empd_dparticular'];
				$empd_branchID 		= $d_eDesignation['empd_branchID'];
				$empd_mdepID 		= $d_eDesignation['empd_mdepID'];
				$empd_mposID 		= $d_eDesignation['empd_mposID'];
				$empd_reportedTo 	= $d_eDesignation['empd_reportedTo'];
				$empd_reportedTo2 	= $d_eDesignation['empd_reportedTo2'];
				$empd_empraID 		= $d_eDesignation['empd_empraID'];
				$empd_effectiveDate = date('M d, Y', strtotime($d_eDesignation['empd_effectiveDate']));
				$editEffectiveDate 	= date('d M, Y', strtotime($d_eDesignation['empd_effectiveDate']));

				if($d_eDesignation['empd_modifiedAt'] === "0000-00-00 00:00:00"){
					$empd_modifiedAt 	= "System Generated";
				}else{
					$empd_modifiedAt 	= date('M d,Y h:i A', strtotime($d_eDesignation['empd_modifiedAt']));
				}
				
				$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$branchcompany 	= strtoupper($d_company['comp_name']).', '.ucwords(strtolower($d_company['branch_name']));
						$companyName 	= $d_company['comp_name'];
						$companyBranch 	= $d_company['branch_name'];
					}
				}else{
					$branchcompany = "Unknown";
					$companyName 	= "Select Your Company";
					$companyBranch 	= "Select Your Branch";
				}

				$q_positionProf = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
				$r_positionProf = mysqli_query($conhris,$q_positionProf) or die(mysql_error());
				$d_positionProf = mysqli_num_rows($r_positionProf);
				if($d_positionProf > 0 ){
					while($d_positionProf = mysqli_fetch_assoc($r_positionProf)){
						$editPositionID = $d_positionProf['mpos_id'];
						$editPosition 	= $d_positionProf['mpos_particular'];
						
					}
				}else{
					$editPositionID = "377";
					$editPosition 	= "Any Vacant Position";
				}

				$q_department 	= "SELECT * from masterfile_department WHERE mdep_id='$empd_mdepID'";
				$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
				$d_department 	= mysqli_num_rows($r_department);
				if($d_department > 0 ){
					while($d_department = mysqli_fetch_assoc($r_department)){
						$editDepartmentName = $d_department['mdep_particular'];

					}
				}else{
					$editDepartmentName = "Select Your Department";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empd_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				if($empd_reportedTo == 0){

					$editReportedTo 	= 0;
					$editReportedName 	= "";

				}else{

					$editReportedTo 	= $empd_reportedTo;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$editReportedName 	= strtoupper($d_employee['LName'].', '.
												$d_employee['FName'].' '.$d_employee['MName']);
						}
					}else{

						$editReportedTo 	= 0;
						$editReportedName 	= "";

					}

				}

				if($empd_reportedTo2 == 0){
					$editReportedTo2 	= 0;
					$editReportedName2 = "";

				}else{

					$editReportedTo2 	= $empd_reportedTo2;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo2'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$editReportedName2 	= strtoupper($d_employee['LName'].', '.
												$d_employee['FName'].' '.$d_employee['MName']);
						}
					}else{
						$editReportedTo2 	= 0;
						$editReportedName2 = "";
					}

				}

				$q_empReassignment = "SELECT * from employmentreassignment WHERE empra_id='$empd_empraID'";
				$r_empReassignment = mysqli_query($conhris,$q_empReassignment) or die(mysql_error());
				$d_empReassignment = mysqli_num_rows($r_empReassignment);
				if($d_empReassignment > 0 ){
					while($d_empReassignment = mysqli_fetch_assoc($r_empReassignment)){
						$empra_serial 		= 'Reassignment#<b class="text-dark">'.$d_empReassignment['empra_serial'].'</b>';
						$empra_localserial 	= $d_empReassignment['empra_localserial'];
					}
				}else{
					$empra_serial 		= "";
					$empra_localserial 	= "";
				}

				if($empd_status === "active"){
                	$bgcolor = "primary";
                }else{
                	$bgcolor = "danger";
                }

				if($me_empdID === $empd_id){
					$bgcolor = "success";
					$empd_remark = '<span class="badge bg-success">'.$empd_remark.'</span>';
				}

				

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Response from '.$Empfullname.'</h6>'; 
                            echo '<p class="text-muted mb-1">'.$empd_remark.' • Effective '.strtoupper($empd_effectiveDate).' • '.$empra_serial.'</p>';
                            if($empd_dparticular === ""){
                            	echo '<p class="text-muted mb-1">Notation : '.$branchcompany.' • '.
                            	$editDepartmentName.' • <span class="badge bg-'.$bgcolor.'">'.$editPosition.'</span></p>';
                            }else{
                            	echo '<p class="text-muted mb-1">Notation : '.$branchcompany.' • '.
                            	$editDepartmentName.' • <span class="badge bg-'.$bgcolor.'">'.$editPosition.'</span> • '.$empd_dparticular.'.</p>';
                            }
                            
                            if($empd_reportedTo <> 0 && $empd_reportedTo2 <> 0){
                            	echo '<p class="text-muted mb-1">Direct Head : '.$editReportedName.' • '.$editReportedName2.'</p>';
                            }else if($empd_reportedTo <> 0 && $empd_reportedTo2 == 0){
                            	echo '<p class="text-muted mb-1">Direct Head : '.$editReportedName.'</p>';
                            }else if($empd_reportedTo == 0 && $empd_reportedTo2 <> 0){
                            	echo '<p class="text-muted mb-1">Direct Head : '.$editReportedName2.'</p>';
                            }

                            echo '<p class="text-muted mb-1">Created At : '.strtoupper($empd_modifiedAt).'</p>
                        </div>';

                        if($empd_status === "active"){
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($empd_status).'">
		                            <i class="ri-check-line text-success align-bottom me-1"></i>
		                        </div>
                        	';
                        }else{
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($empd_status).'">
		                            <i class="ri-close-line text-danger align-bottom me-1"></i>
		                        </div>
                        	';
                        }
                        
                    echo'</div>
				';

			}
		}

	}


	if($master_key === 'showlistofemployeeworkstatus'){

		$EmpID 		= $_POST["EmpID"];
		$EmpAppID 	= $_POST["EmpAppID"];

		$q_employee = "SELECT * from masterfile_employee WHERE me_appID='$EmpAppID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)){
				$me_empwsID = $d_employee['me_empwsID'];
			}
		}else{
			$me_empwsID = 0;
		}
		$q_WorkStatus 	= "SELECT * from employmentworkstatus WHERE empws_appID='$EmpAppID' order by empws_periodStart desc";
		$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
		$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
		if($d_WorkStatus > 0 ){
			while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)){

				$empws_id 			= $d_WorkStatus['empws_id'];
				$empws_particular 	= $d_WorkStatus['empws_particular'];
				$empws_metID 		= $d_WorkStatus['empws_metID'];
				$empws_modifiedBy 	= $d_WorkStatus['empws_modifiedBy'];
				$empws_mecID 		= $d_WorkStatus['empws_mecID'];
				$empws_status 		= $d_WorkStatus['empws_status'];
				$periodStartTCatch 	= date('M d, Y', strtotime($d_WorkStatus['empws_periodStart']));
				$empws_periodStart 	= date('M d, Y', strtotime($d_WorkStatus['empws_periodStart']));
				$empws_periodEnd 	= date('M d, Y', strtotime($d_WorkStatus['empws_periodEnd']));
				$TempperiodStart 	= date('d M, Y', strtotime($d_WorkStatus['empws_periodStart']));
				$TempperiodEnd 		= date('d M, Y', strtotime($d_WorkStatus['empws_periodEnd']));

				if($d_WorkStatus['empws_modifiedAt'] === "0000-00-00 00:00:00"){
					$empws_modifiedAt 	= "System Generated";
				}else{
					$empws_modifiedAt 	= date('M d, Y h:i A', strtotime($d_WorkStatus['empws_modifiedAt']));
				}
				
				$q_MWorkStatus 	= "SELECT * from masterfile_employmenttype WHERE met_id='$empws_metID'";
				$r_MWorkStatus 	= mysqli_query($conhris,$q_MWorkStatus) or die(mysql_error());
				$d_MWorkStatus 	= mysqli_num_rows($r_MWorkStatus);
				if($d_MWorkStatus > 0 ){
					while($d_MWorkStatus = mysqli_fetch_assoc($r_MWorkStatus)){
						$met_particular 	= ucwords(strtolower($d_MWorkStatus['met_particular']));
						$tempmet_particular = $d_MWorkStatus['met_particular'];
					}
				}else{
					$met_particular = "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empws_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				if($empws_status === "active"){
                	$bgcolor = "primary";
                }else{
                	$bgcolor = "danger";
                }

				if($me_empwsID === $empws_id){
					$bgcolor = "success";
					$met_particular = '<span class="badge bg-success">'.$met_particular.'</span>';

				}

				$q_empCategory = "SELECT * FROM masterfile_employmentcategory WHERE mec_id='$empws_mecID'";
				$r_empCategory = mysqli_query($conhris,$q_empCategory) or die(mysql_error());
				$d_empCategory = mysqli_num_rows($r_empCategory);
				if($d_empCategory > 0 ){
					while($d_empCategory = mysqli_fetch_assoc($r_empCategory)) {

						$mec_particular 	= '<span class="badge bg-'.$bgcolor.'">'.
											$d_empCategory['mec_particular'].'</span>';
						$Tempmec_particular = $d_empCategory['mec_particular'];

					}
				}else{
					   $mec_particular 		= '<span class="badge bg-'.$bgcolor.'">Unknown</span>';
					   $Tempmec_particular 	= "Inhouse";
				}

				if($empws_periodStart === $empws_periodEnd){
					$empws_periodStartEnd = '<span class="badge bg-'.$bgcolor.'">'.
									strtoupper($empws_periodStart).' • PRESENT</span>';
				}else{
					$empws_periodStartEnd = '<span class="badge bg-'.$bgcolor.'">'.
										strtoupper($empws_periodStart).' • '.
										strtoupper($empws_periodEnd).'</span>';
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Response from '.$Empfullname.'</h6>'; 
                            echo '<p class="text-muted mb-1">'.$met_particular.' • '.$mec_particular.' '.$empws_periodStartEnd.'</p>
                            <p class="text-muted mb-1">Notation : '.$empws_particular.'</p>
                            <p class="text-muted mb-1">'.strtoupper($empws_modifiedAt).'</p>
                        </div>';

                        if($empws_status === "active"){
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($empws_status).'">
		                            <i class="ri-check-line text-'.$bgcolor.' align-bottom me-1"></i>
		                        </div>
                        	';
                        }else{
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($empws_status).'">
		                            <i class="ri-close-line text-'.$bgcolor.' align-bottom me-1"></i>
		                        </div>
                        	';
                        }
                        

                echo'</div>
				';

			}
		}


	}



	if($master_key === 'showlistofemployeestatus'){

		$EmpID 		= $_POST["EmpID"];
		$EmpAppID 	= $_POST["EmpAppID"];

		$q_employee = "SELECT * from masterfile_employee WHERE me_appID='$EmpAppID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)){
				$me_empsID 	= $d_employee['me_empsID'];
			}
		}else{
			$me_empsID 	= 0;
		}

		$q_EmpStatus 	= "SELECT * from employmentstatus WHERE emps_appID='$EmpAppID' 
						order by emps_periodDate desc";
		$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());
		$d_EmpStatus 	= mysqli_num_rows($r_EmpStatus);
		if($d_EmpStatus > 0 ){
			while($d_EmpStatus = mysqli_fetch_assoc($r_EmpStatus)){

				$emps_id 			= $d_EmpStatus['emps_id'];
				$emps_particular 	= $d_EmpStatus['emps_particular'];
				$emps_mesID 		= $d_EmpStatus['emps_mesID'];
				$emps_modifiedBy 	= $d_EmpStatus['emps_modifiedBy'];
				$emps_status 		= $d_EmpStatus['emps_status'];
				$emps_periodDate 	= date('M d, Y', strtotime($d_EmpStatus['emps_periodDate']));
				$edit_periodDate 	= date('m-d-Y', strtotime($d_EmpStatus['emps_periodDate']));
				$trycatchperiodDate = date('M d, Y', strtotime($d_EmpStatus['emps_periodDate']));

				if($d_EmpStatus['emps_modifiedAt'] === "0000-00-00 00:00:00"){
					$emps_modifiedAt 	= "System Generated";
				}else{
					$emps_modifiedAt 	= date('M d, Y h:i A', strtotime($d_EmpStatus['emps_modifiedAt']));
				}
				
				$q_MEmpStatus 	= "SELECT * from masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
				$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
				$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
				if($d_MEmpStatus > 0 ){
					while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)){
						$mes_particular = $d_MEmpStatus['mes_particular'];
					}
				}else{
					$mes_particular = "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$emps_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}
				if($emps_mesID == 1 || $emps_mesID == 21){
					$badge = "success";
				}else{
					$badge = "danger";
				}

				// $counteremps = $counteremps + 1;

				if($me_empsID === $emps_id){

					$mes_particularName = '<span class="badge bg-success">'.$mes_particular.'</span>';

				}else{
					$mes_particularName = $mes_particular;
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Response from '.$Empfullname.'</h6>'; 
                            echo '<p class="text-muted mb-1">'.$mes_particularName.' •  '.strtoupper($emps_periodDate).'</p>
                            <p class="text-muted mb-1">Notation : '.$emps_particular.'</p>
                            <p class="text-muted mb-1">Created At : '.strtoupper($emps_modifiedAt).'</p>
                        </div>';

                        if($emps_status === "active"){
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($emps_status).'">
		                            <i class="ri-check-line text-success align-bottom me-1"></i>
		                        </div>
                        	';
                        }else{
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($emps_status).'">
		                            <i class="ri-close-line text-danger align-bottom me-1"></i>
		                        </div>
                        	';
                        }
	                        

                echo '</div>
				';

			}
		}



	}




	include("conn_close.php");
	
 ?>