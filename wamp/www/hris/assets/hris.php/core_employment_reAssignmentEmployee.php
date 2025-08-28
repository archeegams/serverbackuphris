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
	$empd_createdBy = $_SESSION['hris_EmpID'];
	$empd_createdAt	= date('Y/m/d H:i:s');
	$empd_modifiedBy = $_SESSION['hris_EmpID'];
	$empd_modifiedAt = date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'showlistofmasterfilereemployee'){

		$searchmasterfilemployee 	= $_POST["searchmasterfilemployee"];
		$empd_empraID 				= $_POST["empd_empraID"];
		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$searchmasterfilemployee."%' 
						or me.LName LIKE '%".$searchmasterfilemployee."%' or me.CallSign LIKE 
						'%".$searchmasterfilemployee."%' or me.MName LIKE '%".$searchmasterfilemployee."%' 
						or me.me_companyID LIKE '%".$searchmasterfilemployee."%') 
						order by emps.emps_periodDate desc limit 0,15";
		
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

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
						and (me.FName LIKE '%".$searchmasterfilemployee."%' 
						or me.LName LIKE '%".$searchmasterfilemployee."%' or me.CallSign LIKE 
						'%".$searchmasterfilemployee."%' or me.MName LIKE '%".$searchmasterfilemployee."%' 
						or me.me_companyID LIKE '%".$searchmasterfilemployee."%') 
						order by emps.emps_periodDate desc limit 0,15";

	 	
		}

		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "230";
		}else if($counter <= 10){
			$height = $counter * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and (me.FName LIKE '%".$searchmasterfilemployee."%' 
							or me.LName LIKE '%".$searchmasterfilemployee."%' or me.CallSign LIKE 
							'%".$searchmasterfilemployee."%' or me.MName LIKE '%".$searchmasterfilemployee."%' 
							or me.me_companyID LIKE '%".$searchmasterfilemployee."%') 
							order by emps.emps_periodDate desc limit 0,15";
			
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
							and (me.FName LIKE '%".$searchmasterfilemployee."%' 
							or me.LName LIKE '%".$searchmasterfilemployee."%' or me.CallSign LIKE 
							'%".$searchmasterfilemployee."%' or me.MName LIKE '%".$searchmasterfilemployee."%' 
							or me.me_companyID LIKE '%".$searchmasterfilemployee."%') 
							order by emps.emps_periodDate desc limit 0,15";

		 	
			}

			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$EmpID 			= $d_employee['EmpID'];
					$empWStatusID 	= $d_employee['me_empwsID'];
					$positionName 	= $d_employee['mpos_particular'];
					$emps_mesID 	= $d_employee['emps_mesID'];
					$me_companyID 	= $d_employee['me_companyID'];
					$me_appID 		= $d_employee['me_appID'];

					if($d_employee['MName'] === ""){
						$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
					}else{
						$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
					}
					$memployeeName 	= str_replace("-", " - ", $memployeeName);
				    $memployeeName 	= strtoupper($memployeeName);
				    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

					$q_empdesignationcnt = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_empraID='$empd_empraID' and empd_appID='$me_appID'"; 
					$r_empdesignationcnt = mysqli_query($conhris,$q_empdesignationcnt) or die(mysql_error());
					$d_empdesignationcnt = mysqli_fetch_row($r_empdesignationcnt);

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

					$q_WorkStatus 	= "SELECT * FROM employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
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
							if($mes_id == 1 || $mes_id == 5){
								$getEmpStatus 	= "<span class='badge bg-success'>".
												$d_MEmpStatus['mes_particular']."</span>";
								$mes_particular = $d_MEmpStatus['mes_particular'];
							}else{
								$getEmpStatus 	= "<span class='badge bg-danger'>".
												$d_MEmpStatus['mes_particular']."</span>";
								$mes_particular = $d_MEmpStatus['mes_particular'];
							}


				    	}
					}else{
						$getEmpStatus 	= "Unknown";
						$mes_particular = "Unknown";
					}


					// $employeeCount = $employeeCount + 1;
					// id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'" class="p-0">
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
	                                	$me_appID.'*+*+*'.
	                                	strtoupper($memployeeName).'*+*+*'.
	                                	$imagesource.'*+*+*'.
	                                	$d_empdesignationcnt[0].'">
	                                	<p class="fw-medium text-truncate mb-0">'.ucwords(strtolower($memployeeName)).'</p>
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
	                        <div class="card rounded-0 border-bottom border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                    <div class="text-center py-5">
	                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$searchmasterfilemployee.'</b> in Employee List.</p>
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

	if($master_key === 'retrieveoldemployeedesignation'){

		$me_appID 	= $_POST["appID"];
		$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$me_appID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$me_empdID 		= $d_employee['me_empdID'];
				$q_raEmployee 	= "SELECT * FROM employmentdesignation WHERE empd_id='$me_empdID' order by empd_id desc";
				$r_raEmployee 	= mysqli_query($conhris,$q_raEmployee) or die(mysql_error());
				$d_raEmployee	= mysqli_num_rows($r_raEmployee);
				if($d_raEmployee > 0 ){
					while($d_raEmployee = mysqli_fetch_assoc($r_raEmployee)) {

						$empd_branchID 		= $d_raEmployee['empd_branchID'];
						$empd_mposID 		= $d_raEmployee['empd_mposID'];

						$q_position = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
						$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
						$d_position = mysqli_num_rows($r_position);
						if($d_position > 0 ){
							while($d_position = mysqli_fetch_assoc($r_position)){
								$mpos_particular = $d_position['mpos_particular'];
							}
						}else{
							$mpos_particular 	= "Unknown Designation";
						}

						$q_company 	= "SELECT * from branch as br, company as comp WHERE 
									br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
						$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
						$d_company 	= mysqli_num_rows($r_company);
						if($d_company > 0 ){
							while($d_company = mysqli_fetch_assoc($r_company)){
								$branchcompany 	= $d_company['comp_name'].', '.$d_company['branch_name'];
							}
						}else{
							$branchcompany 	= "Unknown Company Branch";
						}

						echo strtoupper($mpos_particular).' OF '.strtoupper($branchcompany);
					}
				}
			}

		}else{

			echo "Error : No old Designation";

		}

	}



	if($master_key === 'showlistofmasterfilereassignment'){

		$empposcategory = "notconfigure";
		$empd_empraID 	= $_POST["empd_empraID"];
		$employeeID 	= 0;
		$q_raEmployee 	= "SELECT * FROM employmentdesignation WHERE empd_empraID='$empd_empraID' order by empd_id desc";
		$r_raEmployee 	= mysqli_query($conhris,$q_raEmployee) or die(mysql_error());
		$d_raEmployee	= mysqli_num_rows($r_raEmployee);
		if($d_raEmployee > 0 ){
			while($d_raEmployee = mysqli_fetch_assoc($r_raEmployee)) {

				$empd_id 			= $d_raEmployee['empd_id'];
				$empd_remark 		= ucwords($d_raEmployee['empd_remark']);
				$empd_branchFrom 	= $d_raEmployee['empd_branchFrom'];
				$empd_dparticular 	= $d_raEmployee['empd_dparticular'];
				$empd_branchID 		= $d_raEmployee['empd_branchID'];
				$empd_mposID 		= $d_raEmployee['empd_mposID'];
				$empd_reportedTo 	= $d_raEmployee['empd_reportedTo'];
				$empd_reportedTo2 	= $d_raEmployee['empd_reportedTo2'];
				
				$empd_effectiveDate = strtoupper(date('M d, Y', strtotime($d_raEmployee['empd_effectiveDate'])));
				$branchEffectiveDate = date('Y-m-d', strtotime($d_raEmployee['empd_effectiveDate']));

				if($branchEffectiveDate <= $datenow){
					$reassignmentcount = 1;
				}else{
					$reassignmentcount = 0;
				}


				$empd_appID = $d_raEmployee['empd_appID'];
				$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_appID'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						// $EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];

						$employeeID 	= $d_employee['EmpID'];
						if($d_employee['MName'] === ""){
							$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
						}else{
							$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
						}
						$memployeeName 	= str_replace("-", " - ", $memployeeName);
					    $memployeeName 	= strtoupper($memployeeName);
					    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{

					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					$memployeeName 	= "System Generated";
					$employeeID 	= 0;
				}

				$q_emprebranchcnt 	= "SELECT COUNT(*) FROM employmentreassignment_branch WHERE emprb_EmpID='$employeeID' and 
									emprb_empraID='$empd_empraID'"; 
				$r_emprebranchcnt 	= mysqli_query($conhris,$q_emprebranchcnt) or die(mysql_error());
				$d_emprebranchcnt 	= mysqli_fetch_row($r_emprebranchcnt);

				$q_position = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
				$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
				$d_position = mysqli_num_rows($r_position);
				if($d_position > 0 ){
					while($d_position = mysqli_fetch_assoc($r_position)){
						$mpos_particular = strtoupper($d_position['mpos_particular']);
					}
				}else{
					$mpos_particular 	= "Unknown Designation";
				}

				$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$branchcompany 	= $d_company['comp_name'].' '.strtoupper($d_company['branch_name']);
						$companyName 	= strtoupper($d_company['comp_name']);
						$empd_companyID = $d_company['comp_id'];

						$q_empPosition 	= "SELECT * from employmentposition WHERE epos_compID='$empd_companyID' and epos_mposID='$empd_mposID'";
						$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
						$d_empPosition 	= mysqli_num_rows($r_empPosition);
						if($d_empPosition > 0 ){
							while($d_empPosition = mysqli_fetch_assoc($r_empPosition)){
								$empposcategory = $d_empPosition['epos_confCategory'];
							}
						}else{
							$empposcategory = "notconfigure";
						}

					}
				}else{
					$branchcompany 	= "Unknow Company Branch";
				}

				$reportedToName = "";
				if($empd_reportedTo <> 0 && $empd_reportedTo2 <> 0){

					$q_employeeto 	= "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo'";
					$r_employeeto 	= mysqli_query($conhris,$q_employeeto) or die(mysql_error());
					$d_employeeto 	= mysqli_num_rows($r_employeeto);
					if($d_employeeto > 0 ){
						while($d_employeeto = mysqli_fetch_assoc($r_employeeto)) {
							$me_salutation 	= $d_employeeto['me_salutation'];
							$q_salutation = "SELECT * from masterfile_salutation WHERE msal_id='$me_salutation'";
							$r_salutation = mysqli_query($conhris,$q_salutation) or die(mysql_error());
							$d_salutation = mysqli_num_rows($r_salutation);
							if($d_salutation > 0 ){
								while($d_salutation = mysqli_fetch_assoc($r_salutation)){
									$msal_particular = $d_salutation['msal_particular'].'. ';
								}
							}else{
								$msal_particular 	= "";
							}

							$reportedToName = 'And will be directly reporting to '.$msal_particular.''.$d_employeeto['FName'].' '.$d_employeeto['LName'];

						}
					}

					$q_employeeto2 	= "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo2'";
					$r_employeeto2 	= mysqli_query($conhris,$q_employeeto2) or die(mysql_error());
					$d_employeeto2 	= mysqli_num_rows($r_employeeto2);
					if($d_employeeto2 > 0 ){
						while($d_employeeto2 = mysqli_fetch_assoc($r_employeeto2)) {

							$me_salutation 	= $d_employeeto2['me_salutation'];
							$q_salutation = "SELECT * from masterfile_salutation WHERE msal_id='$me_salutation'";
							$r_salutation = mysqli_query($conhris,$q_salutation) or die(mysql_error());
							$d_salutation = mysqli_num_rows($r_salutation);
							if($d_salutation > 0 ){
								while($d_salutation = mysqli_fetch_assoc($r_salutation)){
									$msal_particular = $d_salutation['msal_particular'].'. ';
								}
							}else{
								$msal_particular 	= "";
							}
							$reportedToName = $reportedToName.' and '.$msal_particular.''.$d_employeeto2['FName'].' '.$d_employeeto2['LName'].'.';

						}
					}


				}else if($empd_reportedTo <> 0){

					$q_employeeto 	= "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo'";
					$r_employeeto 	= mysqli_query($conhris,$q_employeeto) or die(mysql_error());
					$d_employeeto 	= mysqli_num_rows($r_employeeto);
					if($d_employeeto > 0 ){
						while($d_employeeto = mysqli_fetch_assoc($r_employeeto)) {
							$me_salutation 	= $d_employeeto['me_salutation'];
							$q_salutation = "SELECT * from masterfile_salutation WHERE msal_id='$me_salutation'";
							$r_salutation = mysqli_query($conhris,$q_salutation) or die(mysql_error());
							$d_salutation = mysqli_num_rows($r_salutation);
							if($d_salutation > 0 ){
								while($d_salutation = mysqli_fetch_assoc($r_salutation)){
									$msal_particular = $d_salutation['msal_particular'].'. ';
								}
							}else{
								$msal_particular 	= "";
							}
							$reportedToName = 'And will be directly reporting to '.$msal_particular.''.$d_employeeto['FName'].' '.$d_employeeto['LName'].'.';

						}
					}
					
				}
				
				echo '

					<div class="card">
                        <div class="card-body">
							<div class="acitivity-item py-1 d-flex">
								<div class="d-flex position-relative">
                                	<img src="'.$imagesource.'" class="flex-shrink-0 me-3 avatar-lg rounded" alt="" style="border: gray 1px; border-style:dashed">
                                <div>
                                    <h5 class="card-title">'.$empd_remark.': '.strtoupper($memployeeName).'</h5>
                                    <p class="card-text mb-1">
                                    	From : '.$empd_branchFrom.'<br/>
	                                    To : <b class="text-dark">'.$mpos_particular.' of '.$branchcompany.'</b><br/>
	                                    <i class="ri-check-line text-success align-bottom me-1"></i> '.$empd_remark.', 
	                                    Effective '.$empd_effectiveDate.'. '.$empd_dparticular.' '.$reportedToName.'
                                    </p>
                                    ';

                                    if($d_emprebranchcnt[0] != 0){

                                    	$branchlist 	= "";
					                	$company_tname 	= "";
					                	$q_mcompbranch 	= "SELECT * FROM company as comp, branch as br, employmentreassignment_branch as emprb WHERE 
														comp.comp_id=br.comp_id and br.branch_id=emprb.emprb_branchID and emprb.emprb_EmpID='$employeeID' 
														and emprb.emprb_empraID='$empd_empraID' order by comp.comp_id asc, br.branch_name asc";
										$r_mcompbranch 	= mysqli_query($conhris,$q_mcompbranch) or die(mysql_error());
										$d_mcompbranch 	= mysqli_num_rows($r_mcompbranch);
										if($d_mcompbranch > 0 ){
											while($d_mcompbranch = mysqli_fetch_assoc($r_mcompbranch)) {
												
												$company_name 	= strtoupper($d_mcompbranch['comp_name']);
												$branch_name 	= strtoupper($d_mcompbranch['branch_name']);

												if($company_tname != $company_name){
													$branchlist = $branchlist.'* '.$company_name.' : '.$branch_name.', ';
												}else{
													$branchlist = $branchlist.''.$branch_name.', ';
												}

												$company_tname = $company_name;
											}
										}else{
											$branchlist = "UNKNOWN, ";
										}

                                    	// $q_emprabranch 	= "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$employeeID' and 
                                    	// 				emprb_empraID='$empd_empraID'";
										// $r_emprabranch 	= mysqli_query($conhris,$q_emprabranch) or die(mysql_error());
										// $d_emprabranch 	= mysqli_num_rows($r_emprabranch);
										// if($d_emprabranch > 0 ){
										// 	while($d_emprabranch = mysqli_fetch_assoc($r_emprabranch)) {

										// 		$emprb_id 		= $d_emprabranch['emprb_id'];
										// 		$emprb_branchID = $d_emprabranch['emprb_branchID'];
										// 		$emprb_status 	= $d_emprabranch['emprb_status'];
										// 		$q_mcompbranch 	= "SELECT * FROM company as comp, branch as br WHERE comp.comp_id=br.comp_id and 
										// 						br.branch_id='$emprb_branchID' order by comp.comp_id asc";
										// 		$r_mcompbranch 	= mysqli_query($conhris,$q_mcompbranch) or die(mysql_error());
										// 		$d_mcompbranch 	= mysqli_num_rows($r_mcompbranch);
										// 		if($d_mcompbranch > 0 ){
										// 			while($d_mcompbranch = mysqli_fetch_assoc($r_mcompbranch)) {
										// 				$company_name 	= strtoupper($d_mcompbranch['comp_name']);
										// 				$branch_name 	= strtoupper($d_mcompbranch['branch_name']);
										// 			}
										// 		}else{
										// 			$company_name 	= "Error";
										// 			$branch_name 	= "Error";
										// 		}
										// 		if($company_tname != $company_name){
										// 			$branchlist = $branchlist.'* '.$company_name.' : '.$branch_name.', ';
										// 		}else{
										// 			$branchlist = $branchlist.''.$branch_name.', ';
										// 		}

										// 		$company_tname = $company_name;
												
										// 	}
										// }
                                    	echo '
			                                <p class="text-dark mb-0">BRANCHES '.substr($branchlist, 0, -2).'</p>
			                            ';
                                    }	

                                echo '
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3"></div>';

                        if($configCategory === "superadministrator"){


                        	if($empposcategory === "corporatemanager"){

                        		echo '
                        			<div data-bs-toggle="tooltip" data-bs-placement="top" title="Dedicated Company">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="newcompany*+*+*'.
				                            $empd_empraID.'*+*+*'.
				                            strtoupper($memployeeName).'*+*+*'.
				                            $empd_appID.'*+*+*'.
				                            $reassignmentcount.'*+*+*'.
				                            $empd_id.'*+*+*'.
				                            $empd_companyID.'*+*+*'.
				                            $companyName.'*+*+*'.
				                            $employeeID.'*+*+*'.
				                            $branchEffectiveDate.'">
			                            	<i class="ri-building-line text-success align-bottom me-1"></i>
			                            </a>
			                        </div>
                        		';

                        	}else if($empposcategory === "rohdivisionmanager"){

                        		echo '
                        			<div data-bs-toggle="tooltip" data-bs-placement="top" title="Dedicated Branch">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="newbranch*+*+*'.
				                            $empd_empraID.'*+*+*'.
				                            strtoupper($memployeeName).'*+*+*'.
				                            $empd_appID.'*+*+*'.
				                            $reassignmentcount.'*+*+*'.
				                            $empd_id.'*+*+*'.
				                            $empd_companyID.'*+*+*'.
				                            $companyName.'*+*+*'.
				                            $employeeID.'*+*+*'.
				                            $branchEffectiveDate.'">
			                            	<i class="ri-store-3-line text-success align-bottom me-1"></i>
			                            </a>
			                        </div>
                        		';
                        	}

                        	echo '

                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            	id="edit*+*+*'.
			                            $empd_empraID.'*+*+*'.
			                            strtoupper($memployeeName).'*+*+*'.
			                            $empd_appID.'*+*+*'.
			                            $reassignmentcount.'*+*+*'.
			                            $empd_id.'*+*+*'.
				                        $empd_companyID.'*+*+*'.
				                        $companyName.'*+*+*'.
				                        $employeeID.'*+*+*'.
				                        $branchEffectiveDate.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $empd_empraID.'*+*+*'.
			                            strtoupper($memployeeName).'*+*+*'.
			                            $empd_appID.'*+*+*'.
			                            $reassignmentcount.'*+*+*'.
			                            $empd_id.'*+*+*'.
				                        $empd_companyID.'*+*+*'.
				                        $companyName.'*+*+*'.
				                        $employeeID.'*+*+*'.
				                        $branchEffectiveDate.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

                        	';

                        }else{

                        	if($empposcategory === "corporatemanager"){

                        		echo '
                        			<div data-bs-toggle="tooltip" data-bs-placement="top" title="Dedicated Company">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="newcompany*+*+*'.
				                            $empd_empraID.'*+*+*'.
				                            strtoupper($memployeeName).'*+*+*'.
				                            $empd_appID.'*+*+*'.
				                            $reassignmentcount.'*+*+*'.
				                            $empd_id.'*+*+*'.
				                            $empd_companyID.'*+*+*'.
				                            $companyName.'*+*+*'.
				                            $employeeID.'*+*+*'.
				                            $branchEffectiveDate.'">
			                            	<i class="ri-building-line text-success align-bottom me-1"></i>
			                            </a>
			                        </div>
                        		';
                        		
                        	}else if($empposcategory === "rohdivisionmanager"){

                        		echo '
                        			<div data-bs-toggle="tooltip" data-bs-placement="top" title="Dedicated Branch">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="newbranch*+*+*'.
				                            $empd_empraID.'*+*+*'.
				                            strtoupper($memployeeName).'*+*+*'.
				                            $empd_appID.'*+*+*'.
				                            $reassignmentcount.'*+*+*'.
				                            $empd_id.'*+*+*'.
				                            $empd_companyID.'*+*+*'.
				                            $companyName.'*+*+*'.
				                            $employeeID.'*+*+*'.
				                            $branchEffectiveDate.'">
			                            	<i class="ri-store-3-line text-success align-bottom me-1"></i>
			                            </a>
			                        </div>
                        		';
                        	}

                        	echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="edit*+*+*'.
			                            $empd_empraID.'*+*+*'.
			                            strtoupper($memployeeName).'*+*+*'.
			                            $empd_appID.'*+*+*'.
			                            $reassignmentcount.'*+*+*'.
			                            $empd_id.'*+*+*'.
				                        $empd_companyID.'*+*+*'.
				                        $companyName.'*+*+*'.
				                        $employeeID.'*+*+*'.
				                        $branchEffectiveDate.'">
		                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="remove*+*+*'.
			                            $empd_empraID.'*+*+*'.
			                            strtoupper($memployeeName).'*+*+*'.
			                            $empd_appID.'*+*+*'.
			                            $reassignmentcount.'*+*+*'.
			                            $empd_id.'*+*+*'.
				                        $empd_companyID.'*+*+*'.
				                        $companyName.'*+*+*'.
				                        $employeeID.'*+*+*'.
				                        $branchEffectiveDate.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>

	                    	';

                        }

                		echo '</div>
                		</div>
                	</div>
				';

			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Employee ReAssignment "</h5>
                                        <p class="text-muted mb-0">We did not find any ReAssignment for you.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}


	if($master_key === 'getCompanyBranch'){

		$empCompanyBranch 		= 0;
		$idSearchCompanyBranch 	= $_POST["idSearchCompanyBranch"];

		// if($config_area === "mgc"){

		// 	$q_company = "SELECT * FROM company WHERE comp_status='active'";
			
		// }else if($config_area === "affiliates"){

		// 	$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
		// 	$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
		// 	$d_rcount = mysqli_fetch_row($r_rcount);

		// 	if($d_rcount[0] == 1){

		// 		$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
		// 		$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
		// 		$d_sbranch = mysqli_num_rows($r_sbranch);
		// 		if($d_sbranch > 0 ){
		// 			while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
		// 				$get_branchid = $d_sbranch['conreq_compID'];
		// 			}
		// 		}
		// 		$selected_id = $get_branchid;

		// 	}else{

		// 		$get_branchid = '';
		// 		$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
		// 		$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
		// 		$d_sbranch = mysqli_num_rows($r_sbranch);
		// 		if($d_sbranch > 0 ){
		// 			while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
		// 				$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
		// 			}
		// 		}
		// 		$get_branch 	= substr($get_branchid, 1);
		// 		$branchid_array = array_map('intval', explode(',', $get_branch));
		// 		$selected_id 	= implode("','", $branchid_array);

		// 	}

		// 	$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
		// 				comp_status='active'";

		// }
		
		$q_company = "SELECT * FROM company WHERE comp_status='active'";
		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				$comp_id 	= $d_company['comp_id'];
				$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active' 
							and branch_name LIKE '%".$idSearchCompanyBranch."%' order by branch_name asc";
				$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
				$d_branch 	= mysqli_num_rows($r_branch);
				if($d_branch > 0 ){
					while($d_branch = mysqli_fetch_assoc($r_branch)) {
						
						$branch_id 		= $d_branch['branch_id'];
						$branch_name 	= $d_branch['branch_name'];
						$empCompanyBranch = $empCompanyBranch + 1;
						$compbranch = strtoupper($d_company['comp_name']).', '.strtoupper($branch_name);
						echo '

							<li class="list-group-item list-group-item-info">
		                        <div class="d-flex align-items-center">
		                            <div class="chat-user-img flex-shrink-0 me-2">
		                                <div class="avatar-xs">
		                                    <img src="../assets/images/hris.icon/hris.branch.png" class="rounded-circle header-profile-user" alt="">
		                                </div>
		                            </div>
		                            <div class="flex-grow-1 overflow-hidden">
		                                <a href="#'.$branch_id.'" 
		                                	id="idBranch*+*+*'.
		                                	$branch_id.'*+*+*'.
		                                	$compbranch.'*+*+*'.
		                                	$comp_id.'" 
		                                	class="p-0"><p class="fw-medium text-truncate mb-0">
		                                	'.strtoupper($branch_name).'</p></a>
		                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-building text-success"></i> '.strtoupper($d_company['comp_name']).'</div>
		                            </div>
		                        </div>
		                    </li>

						';

			    	}

				}
				
			}
		}else{
			$empCompanyBranch = 0;
			echo $empCompanyBranch;
		}

	}

	if($master_key === 'getHiredPosition'){

		$appPosition 			= 0;
		$idSearchHiredPosition 	= $_POST["idSearchHiredPosition"];
		$empd_companyID 		= $_POST["empd_companyID"];

		$q_mPosition 	= "SELECT * FROM masterfile_position as mpos, employmentposition as epos WHERE mpos.mpos_id=epos.epos_mposID and 
						epos.epos_compID='$empd_companyID' and mpos.mpos_particular LIKE '%".$idSearchHiredPosition."%' 
						order by mpos_particular desc limit 0,15";
		$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
		$d_mPosition	= mysqli_num_rows($r_mPosition);
		if($d_mPosition > 0 ){
			while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

				$mpos_id 			= $d_mPosition['mpos_id'];
				$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
				$appPosition 		= $appPosition + 1;
				$epos_confCategory 	= $d_mPosition['epos_confCategory'];

				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mpos_id.'" class="p-0"
                                	id="idPosition*+*+*'.
                                	$mpos_id.'*+*+*'.
                                	strtoupper($mpos_particular).'*+*+*'.
                                	$epos_confCategory.'">
                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($mpos_particular).'</p>
                                </a>
                            </div>
                        </div>
                    </li>

				';
				
			}
			
		}else{
			$appPosition = 0;
			echo $appPosition;
		}

	}


	// original code herer ----------------->

	// if($master_key === 'getHiredPosition'){

	// 	$appPosition 		= 0;
	// 	$idSearchHiredPosition 	= $_POST["idSearchHiredPosition"];

	// 	$q_mPosition 	= "SELECT * FROM masterfile_position WHERE 
	// 					mpos_particular LIKE '%".$idSearchHiredPosition."%' 
	// 					order by mpos_particular desc limit 0,15";
	// 	$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
	// 	$d_mPosition	= mysqli_num_rows($r_mPosition);
	// 	if($d_mPosition > 0 ){
	// 		while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

	// 			$mpos_id 			= $d_mPosition['mpos_id'];
	// 			$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
	// 			$appPosition 		= $appPosition + 1;
	// 			echo '

	// 				<li class="list-group-item list-group-item-info">
    //                     <div class="d-flex align-items-center">
    //                         <div class="flex-grow-1 overflow-hidden">
    //                             <a href="#'.$mpos_id.'" 
    //                             	id="idPosition*+*+*'.
    //                             	$mpos_id.'*+*+*'.
    //                             	strtoupper($mpos_particular).'" 
    //                             	class="p-0"><p class="fw-medium text-truncate mb-0">
    //                             	'.strtoupper($mpos_particular).'</p></a>
    //                         </div>
    //                     </div>
    //                 </li>

	// 			';
				

	// 		}
			

	// 	}else{
	// 		$appPosition = 0;
	// 		echo $appPosition;
	// 	}

	// }


	if($master_key === 'empd_mdepID'){

		echo '<option selected id="0">Select Your Department</option>';
		$q_department 	= "SELECT * FROM masterfile_department WHERE mdep_status='active' 
						order by mdep_particular asc";
		$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
		$d_department 	= mysqli_num_rows($r_department);
		if($d_department > 0 ){
			while($d_department = mysqli_fetch_assoc($r_department)) {
				
				$mdep_id 			= $d_department['mdep_id'];
				$mdep_particular 	= $d_department['mdep_particular'];

				echo '<option id="'.$mdep_id.'">'.$mdep_particular.'</option>';

	    	}

		}

	}

	if($master_key === 'getreportedTo'){

		$idSearchreportedTo = $_POST["idSearchreportedTo"];
		$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) 
					and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchreportedTo."%' or me.LName LIKE '%".$idSearchreportedTo."%' 
					or me.CallSign LIKE '%".$idSearchreportedTo."%' or me.MName LIKE '%".$idSearchreportedTo."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "230";
		}else if($counter <= 5){
			$height = $counter * 58.5;
		}else{
			$height = "292.5";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) 
						and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchreportedTo."%' or me.LName LIKE '%".$idSearchreportedTo."%' 
						or me.CallSign LIKE '%".$idSearchreportedTo."%' or me.MName LIKE '%".$idSearchreportedTo."%') 
						order by emps.emps_periodDate desc limit 0,15";
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$me_appID 		= $d_employee['me_appID'];
					$empWStatusID 	= $d_employee['me_empwsID'];

					if($d_employee['MName'] === ""){
						$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
					}else{
						$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
					}
					$memployeeName 	= str_replace("-", " - ", $memployeeName);
				    $memployeeName 	= strtoupper($memployeeName);
				    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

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

					echo '

						<li class="list-group-item list-group-item-info">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$me_appID.'" 
	                                	id="idEmployee*+*+*'.$me_appID.'*+*+*'.strtoupper($memployeeName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
	                                	class="p-0"><p class="fw-medium text-truncate mb-0">
	                                	'.strtoupper($memployeeName).'</p></a>
	                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
	                            </div>
	                        </div>
	                    </li>

					';
					

				}
				

			}else{

				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-bottom border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                            	<div class="card-body text-center p-5">
		                                <div class="spinner-border text-success" role="status">
		                                    <span class="visually-hidden">Loading...</span>
		                                </div>
		                                <div class="mt-4">
		                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$idSearchreportedTo.'</b> in the List.</p>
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


	if($master_key === 'getreportedTo2'){

		$idSearchreportedTo2	= $_POST["idSearchreportedTo2"];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) 
					and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchreportedTo2."%' or me.LName LIKE '%".$idSearchreportedTo2."%' 
					or me.CallSign LIKE '%".$idSearchreportedTo2."%' or me.MName LIKE '%".$idSearchreportedTo2."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "230";
		}else if($counter <= 5){
			$height = $counter * 58.5;
		}else{
			$height = "292.5";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) 
						and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchreportedTo2."%' or me.LName LIKE '%".$idSearchreportedTo2."%' 
						or me.CallSign LIKE '%".$idSearchreportedTo2."%' or me.MName LIKE '%".$idSearchreportedTo2."%') 
						order by emps.emps_periodDate desc limit 0,15";
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$me_appID 		= $d_employee['me_appID'];
					$empWStatusID 	= $d_employee['me_empwsID'];

					if($d_employee['MName'] === ""){
						$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
					}else{
						$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
					}
					$memployeeName 	= str_replace("-", " - ", $memployeeName);
				    $memployeeName 	= strtoupper($memployeeName);
				    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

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

					echo '

						<li class="list-group-item list-group-item-info">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$me_appID.'" 
	                                	id="idEmployee*+*+*'.$me_appID.'*+*+*'.strtoupper($memployeeName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
	                                	class="p-0"><p class="fw-medium text-truncate mb-0">
	                                	'.strtoupper($memployeeName).'</p></a>
	                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
	                            </div>
	                        </div>
	                    </li>

					';
					

				}
				

			}else{
				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-bottom border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                            	<div class="card-body text-center p-5">
		                                <div class="spinner-border text-success" role="status">
		                                    <span class="visually-hidden">Loading...</span>
		                                </div>
		                                <div class="mt-4">
		                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$idSearchreportedTo2.'</b> in the List.</p>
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

	if($master_key === 'idNewReassignmentDesignationConfirmationEvent'){

		$empd_id 			= $_POST['empd_id'];
		$empd_Empid 		= $_POST['empd_Empid'];
		$empd_appID 		= $_POST['empd_appID'];
		$empd_empraID 		= $_POST['empd_empraID'];
		$empd_branchID 		= $_POST['empd_branchID'];
		$empd_mposID 		= $_POST['empd_mposID'];
		$empd_mdepID 		= $_POST['empd_mdepID'];
		$empd_dparticular 	= htmlspecialchars($_POST["empd_dparticular"], ENT_QUOTES);
		$empd_reportedTo 	= $_POST['empd_reportedTo'];
		$empd_reportedTo2 	= $_POST['empd_reportedTo2'];
		$empd_remark 		= $_POST['empd_remark'];
		$empd_effectiveDate = date('Y-m-d', strtotime($_POST["empd_effectiveDate"]));
		$empd_branchFrom 	= $_POST['empd_branchFrom'];
		$idUserPrivilege 	= $_POST['idUserPrivilege'];

		if($idUserPrivilege != "rohdivisionmanager"){
			$q_delemprebranch 	= "DELETE FROM employmentreassignment_branch WHERE emprb_EmpID='$empd_Empid' and emprb_empraID='$empd_empraID'";
			$r_delemprebranch 	= mysqli_query($conhris,$q_delemprebranch) or die(mysql_error());
		}
		
		$q_emprebranchcnt 	= "SELECT COUNT(*) FROM employmentreassignment_branch WHERE emprb_EmpID='$empd_Empid' and 
							emprb_empraID='$empd_empraID'"; 
		$r_emprebranchcnt 	= mysqli_query($conhris,$q_emprebranchcnt) or die(mysql_error());
		$d_emprebranchcnt 	= mysqli_fetch_row($r_emprebranchcnt);

		if($empd_id == 0){

			if($empd_effectiveDate <= $datenow){

				$q_designation 	= "INSERT INTO employmentdesignation VALUES(null,'$empd_appID','0',
								'$empd_branchID','$empd_mposID','$empd_mdepID','$empd_effectiveDate',
								'$empd_remark','active','$empd_branchFrom','$empd_dparticular',
								'$empd_reportedTo','$empd_empraID','$empd_reportedTo2','$empd_createdBy',
								'$empd_createdAt','$empd_modifiedBy','$empd_modifiedAt')";
				$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());
				$me_empdID 		= mysqli_insert_id($conhris);

				$q_mEmployee  	= "UPDATE masterfile_employee SET me_empdID='$me_empdID' WHERE me_appID='$empd_appID'";
				$r_mEmployee 	= mysqli_query($conhris,$q_mEmployee) or die(mysql_error());

				$q_company 		= "SELECT * from branch as br, company as comp WHERE 
								br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 		= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 		= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$empd_companyID = $d_company['comp_id'];
					}
				}else{
					$empd_companyID = 0;
				}

				$q_empPosition 	= "SELECT * from employmentposition WHERE epos_compID='$empd_companyID' and epos_mposID='$empd_mposID'";
				$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
				$d_empPosition 	= mysqli_num_rows($r_empPosition);
				if($d_empPosition > 0 ){
					while($d_empPosition = mysqli_fetch_assoc($r_empPosition)){
						$epos_confCategory = $d_empPosition['epos_confCategory'];
					}
				}else{
					$epos_confCategory = "error";
				}

				$q_configure  	= "UPDATE configuration SET conf_category='$epos_confCategory', conf_createdAt='$datenowtime' 
								WHERE conf_hrisid='$empd_Empid'";
				$r_configure 	= mysqli_query($conhris,$q_configure) or die(mysql_error());

				if($d_emprebranchcnt[0] != 0){
					$q_upemprebranch  	= "UPDATE employmentreassignment_branch SET emprb_status='active', emprb_effectiveDate='$empd_effectiveDate',
										emprb_modifiedBy='$empd_modifiedBy', emprb_modifiedAt='$empd_modifiedAt' WHERE emprb_EmpID='$empd_Empid' 
										and emprb_empraID='$empd_empraID'";
					$r_upemprebranch 	= mysqli_query($conhris,$q_upemprebranch) or die(mysql_error());
				}

			}else{

				$q_designation 	= "INSERT INTO employmentdesignation VALUES(null,'$empd_appID','0',
								'$empd_branchID','$empd_mposID','$empd_mdepID','$empd_effectiveDate',
								'$empd_remark','pending','$empd_branchFrom','$empd_dparticular',
								'$empd_reportedTo','$empd_empraID','$empd_reportedTo2','$empd_createdBy',
								'$empd_createdAt','$empd_modifiedBy','$empd_modifiedAt')";
				$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());

				if($d_emprebranchcnt[0] != 0){
					$q_upemprebranch  	= "UPDATE employmentreassignment_branch SET emprb_status='inactive', emprb_effectiveDate='$empd_effectiveDate',
										emprb_modifiedBy='$empd_modifiedBy', emprb_modifiedAt='$empd_modifiedAt' WHERE emprb_EmpID='$empd_Empid' 
										and emprb_empraID='$empd_empraID'";
					$r_upemprebranch 	= mysqli_query($conhris,$q_upemprebranch) or die(mysql_error());
				}

			}
			
			// $app_apptlID 	= mysqli_insert_id($conhris);
			echo "success";

		}else{

			
			if($empd_effectiveDate <= $datenow){

				$q_designation  = "UPDATE employmentdesignation SET empd_branchID='$empd_branchID', empd_mposID='$empd_mposID', 
								empd_mdepID='$empd_mdepID', empd_effectiveDate='$empd_effectiveDate', empd_remark='$empd_remark', 
								empd_status='active', empd_dparticular='$empd_dparticular', empd_reportedTo='$empd_reportedTo', 
								empd_reportedTo2='$empd_reportedTo2', empd_modifiedBy='$empd_modifiedBy', 
								empd_modifiedAt='$empd_modifiedAt' WHERE empd_id='$empd_id'";
				$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());
				
				$q_mEmployee  	= "UPDATE masterfile_employee SET me_empdID='$empd_id' WHERE me_appID='$empd_appID'";
				$r_mEmployee 	= mysqli_query($conhris,$q_mEmployee) or die(mysql_error());

				$q_company 		= "SELECT * from branch as br, company as comp WHERE 
								br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 		= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 		= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$empd_companyID = $d_company['comp_id'];
					}
				}else{
					$empd_companyID = 0;
				}

				$q_empPosition 	= "SELECT * from employmentposition WHERE epos_compID='$empd_companyID' and epos_mposID='$empd_mposID'";
				$r_empPosition 	= mysqli_query($conhris,$q_empPosition) or die(mysql_error());
				$d_empPosition 	= mysqli_num_rows($r_empPosition);
				if($d_empPosition > 0 ){
					while($d_empPosition = mysqli_fetch_assoc($r_empPosition)){
						$epos_confCategory = $d_empPosition['epos_confCategory'];
					}
				}else{
					$epos_confCategory = "error";
				}

				$q_configure  	= "UPDATE configuration SET conf_category='$epos_confCategory', conf_createdAt='$datenowtime' 
								WHERE conf_hrisid='$empd_Empid'";
				$r_configure 	= mysqli_query($conhris,$q_configure) or die(mysql_error());

				if($d_emprebranchcnt[0] != 0){
					$q_upemprebranch  	= "UPDATE employmentreassignment_branch SET emprb_status='active', emprb_effectiveDate='$empd_effectiveDate',
										emprb_modifiedBy='$empd_modifiedBy', emprb_modifiedAt='$empd_modifiedAt' WHERE emprb_EmpID='$empd_Empid' 
										and emprb_empraID='$empd_empraID'";
					$r_upemprebranch 	= mysqli_query($conhris,$q_upemprebranch) or die(mysql_error());
				}

			}else{

				$q_designation  = "UPDATE employmentdesignation SET empd_branchID='$empd_branchID', empd_mposID='$empd_mposID', 
								empd_mdepID='$empd_mdepID', empd_effectiveDate='$empd_effectiveDate', empd_remark='$empd_remark', 
								empd_status='pending', empd_dparticular='$empd_dparticular', empd_reportedTo='$empd_reportedTo', 
								empd_reportedTo2='$empd_reportedTo2', empd_modifiedBy='$empd_modifiedBy', 
								empd_modifiedAt='$empd_modifiedAt' WHERE empd_id='$empd_id'";
				$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());

				if($d_emprebranchcnt[0] != 0){
					$q_upemprebranch  	= "UPDATE employmentreassignment_branch SET emprb_status='inactive', emprb_effectiveDate='$empd_effectiveDate',
										emprb_modifiedBy='$empd_modifiedBy', emprb_modifiedAt='$empd_modifiedAt' WHERE emprb_EmpID='$empd_Empid' 
										and emprb_empraID='$empd_empraID'";
					$r_upemprebranch 	= mysqli_query($conhris,$q_upemprebranch) or die(mysql_error());
				}
				
			}
			
			echo "alter";

		}


	}


	if($master_key === 'showlistofmasterfilereassignmentedit'){

		$reassignment_EmpdID = $_POST['reassignment_EmpdID'];
		$q_empDesignation 	= "SELECT * FROM employmentdesignation WHERE empd_id='$reassignment_EmpdID'";
		$r_empDesignation 	= mysqli_query($conhris,$q_empDesignation) or die(mysql_error());
		$d_empDesignation 	= mysqli_num_rows($r_empDesignation);
		if($d_empDesignation > 0 ){
			while($d_empDesignation = mysqli_fetch_assoc($r_empDesignation)) {

				$empd_id 			= $d_empDesignation['empd_id'];
				$empd_appID 		= $d_empDesignation['empd_appID'];
				$empd_dparticular 	= htmlspecialchars_decode($d_empDesignation['empd_dparticular'], ENT_QUOTES);
				$empd_branchFrom 	= htmlspecialchars_decode($d_empDesignation['empd_branchFrom'], ENT_QUOTES);

				$empd_branchID 		= $d_empDesignation['empd_branchID'];
				$empd_mposID 		= $d_empDesignation['empd_mposID'];
				$empd_mdepID 		= $d_empDesignation['empd_mdepID'];
				$empd_effectiveDate = date('d M, Y', strtotime($d_empDesignation['empd_effectiveDate']));

				$empd_remark 		= $d_empDesignation['empd_remark'];
				$empd_reportedTo 	= $d_empDesignation['empd_reportedTo'];
				$empd_reportedTo2 	= $d_empDesignation['empd_reportedTo2'];

				$q_empReassign = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_appID'";
				$r_empReassign = mysqli_query($conhris,$q_empReassign) or die(mysql_error());
				$d_empReassign	= mysqli_num_rows($r_empReassign);
				if($d_empReassign > 0 ){
					while($d_empReassign = mysqli_fetch_assoc($r_empReassign)) {
						$employeeID = $d_empReassign['EmpID'];
					}
				}else{
					$employeeID = "Error";
				}

				$q_company 	= "SELECT * from branch as br, company as comp WHERE 
							br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$branchcompany 	= strtoupper($d_company['comp_name']).', '.strtoupper($d_company['branch_name']);
						$empd_branchID 	= $d_company['branch_id'];
						$empd_companyID = $d_company['comp_id'];
					}
				}else{
					$branchcompany 	= "Unknown";
					$empd_branchID 	= 0;
					$empd_companyID = 0;
				}


				$q_mPosition 	= "SELECT * FROM masterfile_position as mpos, employmentposition as epos WHERE mpos.mpos_id=epos.epos_mposID and 
								epos.epos_compID='$empd_companyID' and mpos.mpos_id='$empd_mposID'";
				$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
				$d_mPosition	= mysqli_num_rows($r_mPosition);
				if($d_mPosition > 0 ){
					while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

						/*$positionName 		= strtoupper($d_position['mpos_particular']);
						$epos_confCategory 	= $d_mPosition['epos_confCategory'];*/
						$empd_mposID 		= $d_mPosition['mpos_id'];
						$positionName 		= strtoupper(htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES));
						$epos_confCategory 	= $d_mPosition['epos_confCategory'];

					}
				}else{
					$empd_mposID 		= 0;
					$positionName 		= "UKNOWN DESIGNATION";
					$epos_confCategory 	= "employee";
				}

				// $q_position = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
				// $r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
				// $d_position = mysqli_num_rows($r_position);
				// if($d_position > 0 ){
				// 	while($d_position = mysqli_fetch_assoc($r_position)){
				// 		$empd_mposID 	= $d_position['mpos_id'];
				// 		$positionName 	= strtoupper($d_position['mpos_particular']);
						
				// 	}
				// }else{
				// 	$empd_mposID 	= 0;
				// 	$positionName 	= "Any Vacant Position";
				// }

				$q_department 	= "SELECT * from masterfile_department WHERE mdep_id='$empd_mdepID'";
				$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
				$d_department 	= mysqli_num_rows($r_department);
				if($d_department > 0 ){
					while($d_department = mysqli_fetch_assoc($r_department)){
						$deparmentName	= $d_department['mdep_particular'];
					}
				}else{

					$deparmentName	= "Select Your Department";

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

							// $editReportedName 	= strtoupper($d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName']);
							if($d_employee['MName'] === ""){
								$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$memployeeName 		= str_replace("-", " - ", $memployeeName);
						    $memployeeName 		= strtoupper($memployeeName);
						    $editReportedName 	= str_replace(" - ", "-", $memployeeName);

						}
					}

				}

				if($empd_reportedTo2 == 0){
					$editReportedTo2 	= 0;
					$editReportedName2 	= "";
				}else{

					$editReportedTo2 	= $empd_reportedTo2;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo2'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							// $editReportedName2 	= strtoupper($d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName']);
							if($d_employee['MName'] === ""){
								$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$memployeeName 		= str_replace("-", " - ", $memployeeName);
						    $memployeeName 		= strtoupper($memployeeName);
						    $editReportedName2 	= str_replace(" - ", "-", $memployeeName);

						}
					}

				}

				echo $empd_id.'*+*+*'.
					$empd_branchFrom.'*+*+*'.
					$empd_effectiveDate.'*+*+*'.
					$empd_remark.'*+*+*'.
					$empd_branchID.'*+*+*'.
					$empd_companyID.'*+*+*'.
					$branchcompany.'*+*+*'.
					$empd_mposID.'*+*+*'.
					$positionName.'*+*+*'.
					$deparmentName.'*+*+*'.
					$empd_dparticular.'*+*+*'.
					$editReportedTo.'*+*+*'.
					$editReportedName.'*+*+*'.
					$editReportedTo2.'*+*+*'.
					$editReportedName2.'*+*+*'.
					$employeeID.'*+*+*'.
					$epos_confCategory;

			}
		}

		// echo "archee";
	}


	if($master_key === 'showlistofmasterfilereassignmentRemove'){

		$empd_id 		= $_POST["empd_id"];
		$empd_empraID 	= $_POST["empd_empraID"];
		$emprb_EmpID 	= $_POST["emprb_EmpID"];
		
		$q_delempdesignation 	= "DELETE FROM employmentdesignation WHERE empd_id='$empd_id'";
		$r_delempdesignation 	= mysqli_query($conhris,$q_delempdesignation) or die(mysql_error());

		$q_delemprebranch 	= "DELETE FROM employmentreassignment_branch WHERE emprb_EmpID='$emprb_EmpID' and emprb_empraID='$empd_empraID'";
		$r_delemprebranch 	= mysqli_query($conhris,$q_delemprebranch) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'newsubmitmasterfilebranch'){

		$comp_id 				= $_POST['comp_id'];
		$branch_id 				= $_POST['branch_id'];
		$emprb_EmpID 			= $_POST['emprb_EmpID'];
		$emprb_empraID 			= $_POST['empd_empraID'];
		$emprb_effectiveDate 	= date('Y-m-d', strtotime($_POST['emprb_effectiveDate']));
		$emprb_serial 			= 'erb'.substr(uniqid(), 5, 8);

		if($emprb_effectiveDate <= $datenow){
			$emprb_status = "active";
		}else{
			$emprb_status = "inactive";
		}

		$q_emprebranchcnt 	= "SELECT COUNT(*) FROM employmentreassignment_branch WHERE emprb_EmpID='$emprb_EmpID' 
							and emprb_effectiveDate='$emprb_effectiveDate' and emprb_branchID='$branch_id' and 
							emprb_empraID='$emprb_empraID'"; 
		$r_emprebranchcnt 	= mysqli_query($conhris,$q_emprebranchcnt) or die(mysql_error());
		$d_emprebranchcnt 	= mysqli_fetch_row($r_emprebranchcnt);
		if($d_emprebranchcnt[0] == 0){
			$q_inemprebranch 	= "INSERT INTO employmentreassignment_branch VALUES(null,'$emprb_serial','$emprb_empraID','$emprb_EmpID',
								'$emprb_effectiveDate','$comp_id','$branch_id','$emprb_status','$empd_createdBy','$empd_createdAt',
								'$empd_modifiedBy','$empd_modifiedAt')";
			$r_inemprebranch 	= mysqli_query($conhris,$q_inemprebranch) or die(mysql_error());
			echo '1';
		}else{
			echo "2";
		}

	}

	if($master_key === 'listofmasterfilebranchrequest'){

		$comp_id 				= $_POST['comp_id'];
		$empd_empraID 			= $_POST['empd_empraID'];
		$emprb_EmpID 			= $_POST['emprb_EmpID'];
		$emprb_effectiveDate 	= date('Y-m-d', strtotime($_POST['emprb_effectiveDate']));

		$q_emprabranch 	= "SELECT * FROM employmentreassignment_branch WHERE emprb_compID='$comp_id' and emprb_effectiveDate='$emprb_effectiveDate' 
						and emprb_EmpID='$emprb_EmpID' and emprb_empraID='$empd_empraID'";
		$r_emprabranch 	= mysqli_query($conhris,$q_emprabranch) or die(mysql_error());
		$d_emprabranch 	= mysqli_num_rows($r_emprabranch);
		if($d_emprabranch > 0 ){
			while($d_emprabranch = mysqli_fetch_assoc($r_emprabranch)) {

				$emprb_id 		= $d_emprabranch['emprb_id'];
				$emprb_branchID = $d_emprabranch['emprb_branchID'];
				$emprb_status 	= $d_emprabranch['emprb_status'];
				$q_mcompbranch 	= "SELECT * FROM company as comp, branch as br WHERE comp.comp_id=br.comp_id and br.branch_id='$emprb_branchID'";
				$r_mcompbranch 	= mysqli_query($conhris,$q_mcompbranch) or die(mysql_error());
				$d_mcompbranch 	= mysqli_num_rows($r_mcompbranch);
				if($d_mcompbranch > 0 ){
					while($d_mcompbranch = mysqli_fetch_assoc($r_mcompbranch)) {
						$company_name 	= strtoupper($d_mcompbranch['comp_name']);
						$branch_name 	= strtoupper($d_mcompbranch['branch_name']);
					}
				}else{
					$company_name 	= "Error";
					$branch_name 	= "Error";
				}

				if($emprb_status === "active"){
					$btncolor = "success";
				}else{
					$btncolor = "secondary";
				}

				echo '

					<li class="list-group-item ps-0 border-bottom border-top border-dashed">
                        <div class="d-flex align-items-start">
                            <div class="form-check ps-0 flex-sharink-0">
                                '.$company_name.', '.$branch_name.'
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <label class="form-check-label mb-0 ps-2" for="task_one"></label>
                            </div>
                            <div class="flex-shrink-0 ms-2">
                                <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Branch">
		                            <a href="#" id="remove*+*+*'.$emprb_id.'*+*+*'.$company_name.', '.$branch_name.'">
		                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
		                            </a>
		                        </div>
                            </div>
                        </div>
                    </li>

				';
        	}

		}else{

			echo '

				<li class="list-group-item border-bottom border-top border-dashed">
                    <div>
                        <div class="card rounded-0 border-0 shadow-none mb-0">
                            <div class="card-body">
                                <div class="text-center py-3">
                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                <p class="text-muted mb-0">We did not find any Branch!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

			';
		}

	}


	if($master_key === 'modallistofmasterfileBranchRemoveEvent'){

		$emprb_id 			= $_POST['emprb_id'];
		$q_delemprabranch 	= "DELETE FROM employmentreassignment_branch WHERE emprb_id='$emprb_id'";
		$r_delemprabranch 	= mysqli_query($conhris,$q_delemprabranch) or die(mysql_error());

	}











	include("conn_close.php");
	
 ?>