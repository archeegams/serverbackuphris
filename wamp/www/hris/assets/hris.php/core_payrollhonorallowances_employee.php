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

	if($master_key === 'listofmasterfilehonorarium'){

		$listofsearchhonorarium = $_POST["listofsearchhonorarium"];

		if($config_area === "mgc"){

			$q_mehonorcount = "SELECT COUNT(*) FROM masterfile_emphonorarium as meh, masterfile_employee me WHERE meh.meh_EmpID=me.EmpID 
							and (me.FName LIKE '%".$listofsearchhonorarium."%' or me.LName LIKE '%".$listofsearchhonorarium."%' or 
							me.CallSign LIKE '%".$listofsearchhonorarium."%' or me.MName LIKE '%".$listofsearchhonorarium."%' or 
							me.me_companyID LIKE '%".$listofsearchhonorarium."%') and meh.meh_status='active' order by me.LName asc limit 0,50";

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

			$q_mehonorcount = "SELECT COUNT(*) FROM masterfile_emphonorarium as meh, masterfile_employee me WHERE meh.meh_compID in ('$selected_id') 
							and meh.meh_EmpID=me.EmpID and (me.FName LIKE '%".$listofsearchhonorarium."%' or me.LName 
							LIKE '%".$listofsearchhonorarium."%' or me.CallSign LIKE '%".$listofsearchhonorarium."%' or me.MName 
							LIKE '%".$listofsearchhonorarium."%' or me.me_companyID LIKE '%".$listofsearchhonorarium."%') and 
							meh.meh_status='active' order by me.LName asc limit 0,50";
	 	
		}

		$r_mehonorcount = mysqli_query($conhris,$q_mehonorcount) or die(mysql_error());
		$d_mehonorcount = mysqli_fetch_row($r_mehonorcount);
		$mehonorcount 	= $d_mehonorcount[0];
		
		if($mehonorcount == 0){
			$height = "280";
		}else if($mehonorcount <= 6){
			$height = $mehonorcount * 58.5;
		}else{
			$height = "351";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_emphonor = "SELECT * FROM masterfile_emphonorarium as meh, masterfile_employee me WHERE meh.meh_EmpID=me.EmpID 
							and (me.FName LIKE '%".$listofsearchhonorarium."%' or me.LName LIKE '%".$listofsearchhonorarium."%' or 
							me.CallSign LIKE '%".$listofsearchhonorarium."%' or me.MName LIKE '%".$listofsearchhonorarium."%' or 
							me.me_companyID LIKE '%".$listofsearchhonorarium."%') and meh.meh_status='active' order by me.LName asc limit 0,50";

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

				$q_emphonor = "SELECT * FROM masterfile_emphonorarium as meh, masterfile_employee me WHERE meh.meh_compID in ('$selected_id') 
							and meh.meh_EmpID=me.EmpID and (me.FName LIKE '%".$listofsearchhonorarium."%' or me.LName 
							LIKE '%".$listofsearchhonorarium."%' or me.CallSign LIKE '%".$listofsearchhonorarium."%' or me.MName 
							LIKE '%".$listofsearchhonorarium."%' or me.me_companyID LIKE '%".$listofsearchhonorarium."%') and 
							meh.meh_status='active' order by me.LName asc limit 0,50";
		 	
			}

			$r_emphonor = mysqli_query($conhris,$q_emphonor) or die(mysql_error());
			$d_emphonor	= mysqli_num_rows($r_emphonor);
			if($d_emphonor > 0 ){
				while($d_emphonor = mysqli_fetch_assoc($r_emphonor)) {

					$meh_id 		= $d_emphonor['meh_id'];
					$meh_EmpID 		= $d_emphonor['EmpID'];
					$meh_periodDate = ucwords(date('F d, Y', strtotime($d_emphonor['meh_periodDate'])));
					$meh_status 	= $d_emphonor['meh_status'];
				    if($d_emphonor['MName'] === ""){
						$memployeeName = $d_emphonor['FName'].' '.$d_emphonor['LName'];
					}else{
						$memployeeName = $d_emphonor['FName'].' '.substr($d_emphonor['MName'],0,1).'. '.$d_emphonor['LName'];
					}
					$memployeeName 	= str_replace("-", " - ", $memployeeName);
				    $memployeeName 	= ucwords(strtolower($memployeeName));
				    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

					if($d_emphonor['CallSign'] === '*'){
						$CallSign 	= '';
					}else{
						$CallSign 	= ' ('.strtoupper($d_emphonor['CallSign']).')';
					}

					$src = "../../../motormate_hrms/".$d_emphonor['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../motormate_hrms/".$d_emphonor['me_imageLink'];
					}else{
						$imagesource = "../../motormate_hrms/dist/img/temp.png";
					}

					if($meh_status === "active"){
						$bgcolor = "success";
					}else{
						$bgcolor = "danger";
					}

					echo '

						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>

	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$meh_EmpID.'"  class="p-0" id="">
	                                	<p class="fw-medium text-truncate mb-0">'.$memployeeName.'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate"><i class="ri-calendar-todo-line text-'.$bgcolor.' align-bottom"></i> '.
	                                	$meh_periodDate.'
	                                </div>
	                           	</div>

	                          	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
								    <a href="#" class="d-block text-body p-1 px-2" 
								        id="remove*+*+*'.
								        $meh_id.'*+*+*'.
										$memployeeName.'*+*+*'.
										$meh_periodDate.'*+*+*'.
										$imagesource.'">
								    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
								    </a>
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
				                                <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$listofsearchhonorarium.'</b> in the List.</p>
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

	if($master_key === 'listofmasterfilemployeehonorarium'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["searchemployee"];

		if($config_area === "mgc"){

			$q_counter = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, employmentworkstatus as empws WHERE 
						me.me_empsID=emps.emps_id and emps.emps_mesID IN (5) and me.me_empwsID=empws.empws_id and 
						empws.empws_metID IN (5,7) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID and 
						empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and me.me_mecID IN (1,4,5) and 
						(me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or 
						me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or 
						me.me_companyID LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";
	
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

			$q_counter = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, employmentworkstatus as empws WHERE 
						me.me_empsID=emps.emps_id and emps.emps_mesID IN (5) and me.me_empwsID=empws.empws_id and 
						empws.empws_metID IN (5,7) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID and 
						empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
						me.me_mecID IN (1,4,5) and (me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or 
						me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or 
						me.me_companyID LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";
	 	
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, employmentworkstatus as empws WHERE 
							me.me_empsID=emps.emps_id and emps.emps_mesID IN (5) and me.me_empwsID=empws.empws_id and 
							empws.empws_metID IN (5,7) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and me.me_mecID IN (1,4,5) and 
							(me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or 
							me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or 
							me.me_companyID LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";
			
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
							employmentstatus as emps, branch as br, company as com, employmentworkstatus as empws WHERE 
							me.me_empsID=emps.emps_id and emps.emps_mesID IN (5) and me.me_empwsID=empws.empws_id and 
							empws.empws_metID IN (5,7) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
							me.me_mecID IN (1,4,5) and (me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or 
							me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or 
							me.me_companyID LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";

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
								$getEmpStatus 	= "success";
								$mes_particular = $d_MEmpStatus['mes_particular'];
							}else{
								$getEmpStatus 	= "danger";
								$mes_particular = $d_MEmpStatus['mes_particular'];
							}


				    	}
					}else{
						$getEmpStatus 	= "danger";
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
	                                	ucwords(strtolower($getName)).'*+*+*'.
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
	                                	date('Y-m-d', strtotime($d_employee['emps_periodDate'])).'">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.ucwords(strtolower($getName)).'</p>
	                                </a>';

	                                if($mes_particular === "Active" || $mes_particular === "Transferred"){

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';

	                                }else{

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';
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


	if($master_key === 'modalhonorariumnewemployeeEvent'){
		
		$meh_EmpID 		= $_POST["EmpID"];
		$meh_compID		= $_POST["compID"];
		$meh_periodDate = date('Y-m-d', strtotime($_POST["PDate"]));
		
		$meh_serial = 'meh'.substr(uniqid(), 5, 8);

		$q_emphonor = "SELECT COUNT(*) FROM masterfile_emphonorarium WHERE meh_EmpID='$meh_EmpID'"; 
		$r_emphonor = mysqli_query($conhris,$q_emphonor) or die(mysql_error());
		$d_emphonor = mysqli_fetch_row($r_emphonor);
		if($d_emphonor[0] == 0){
			
			$q_inemphonor 	= "INSERT INTO masterfile_emphonorarium VALUES(null,'$meh_serial','$meh_compID','$meh_EmpID','$meh_periodDate','active',
							'$createdBy','$createdAt','$createdBy','$createdAt')";
			$r_inemphonor 	= mysqli_query($conhris,$q_inemphonor) or die(mysql_error());
			echo "success";

		}else{

			$q_upemphonor 	= "UPDATE masterfile_emphonorarium SET meh_compID='$meh_compID', meh_periodDate='$meh_periodDate', 
							meh_status='active' WHERE meh_EmpID='$meh_EmpID'";
			$r_upemphonor 	= mysqli_query($conhris,$q_upemphonor) or die(mysql_error());
			echo "duplicate";

		}

	}

	if($master_key === 'modalhonorariuminactiveemployeeEvent'){
		
		$meh_id 		= $_POST["meh_id"];
		$q_upemphonor 	= "UPDATE masterfile_emphonorarium SET meh_status='inactive' WHERE meh_id='$meh_id'";
		$r_upemphonor 	= mysqli_query($conhris,$q_upemphonor) or die(mysql_error());
		echo "altered";

	}


	include("conn_close.php");
	
 ?>