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
	$app_createdBy 	= $_SESSION['hris_EmpID'];
	$app_createdAt	= date('Y/m/d H:i:s');
	$app_modifiedBy = $_SESSION['hris_EmpID'];
	$app_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'employmentFifthteen'){

		$employeeCount 		= 0;

		if($config_area === "mgc"){
			
			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id order by emps.emps_periodDate desc";
		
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
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
						order by emps.emps_periodDate desc";

	 	
		}
		
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= strtoupper($d_employee['mpos_particular']);
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];
				$comp_name 		= $d_employee['comp_name'];
				$branch 		= $d_employee['branch_name'];
				$empws_periodStart 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodStart'])));
				$empws_periodEnd 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodEnd'])));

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

				$periodHired	= date('Y-m-d', strtotime($d_employee['emps_periodDate']));
				$periodStart 	= date('Y-m-d', strtotime($d_employee['empws_periodStart']));
				$periodEnd 		= date('Y-m-d', strtotime($d_employee['empws_periodEnd']));
				$periodOne 		= date_create($datenow);
				$periodTwo 		= date_create($periodHired);
				$diff 			= date_diff($periodOne,$periodTwo);
				$periodDays  	= $diff->format("%a");

				if($periodHired <= $datenow){

					if($periodDays >= 15 && $periodDays <= 17){

						$employeeCount = $employeeCount + 1;

						if($periodDays > 1){
							$days = "Days";
						}else{
							$days = "Day";
						}

						echo '

							<div class="card card-warning">
			                    <div class="card-body">
			                        <div class="d-flex align-items-center">
			                            <div class="flex-shrink-0">
			                                <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
			                            </div>
			                            <div class="flex-grow-1 ms-3">
			                                <p class="card-text"><span class="fw-medium">'.
			                                	ucwords(strtolower($getName)).'</span>, '.$positionName.' 
			                                	<br/>Date Hired : '.$empws_periodStart.'.
			                                </p>
			                            </div>
			                        </div>
			                    </div>
			                    <div class="card-footer">
			                        <div class="text-center">
			                            <h6 class="mb-1 text-light">Due Date : '.$empws_periodEnd.' 
			                            	<span class="badge bg-danger align-middle">'.$periodDays.' '.$days.'</span>
			                            </h6>
			                            <p class="card-text text-light link-light">'.strtoupper($comp_name).', '.ucwords(strtolower($branch)).'</p>
			                        </div>
			                    </div>
			                </div>

							';
					}

				}


			}
			
		}

		if($employeeCount == 0){

			echo '

				<div class="card bg-warning text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no contract found for Evaluation Distribution!</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            A person who never made a mistake <cite title="never tried anything new.">never tried anything new.</cite>.
                        </footer>
                    </blockquote>
                </div>

				';

		}

	}


	if($master_key === 'employmentThirty'){

		$employeeCount 		= 0;

		if($config_area === "mgc"){
			
			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id order by emps.emps_periodDate desc";
		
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
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
						order by emps.emps_periodDate desc";

	 	
		}
		
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= strtoupper($d_employee['mpos_particular']);
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];
				$comp_name 		= $d_employee['comp_name'];
				$branch 		= $d_employee['branch_name'];
				$empws_periodStart 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodStart'])));
				$empws_periodEnd 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodEnd'])));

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

				$periodHired	= date('Y-m-d', strtotime($d_employee['emps_periodDate']));
				$periodStart 	= date('Y-m-d', strtotime($d_employee['empws_periodStart']));
				$periodEnd 		= date('Y-m-d', strtotime($d_employee['empws_periodEnd']));
				$periodOne 		= date_create($datenow);
				$periodTwo 		= date_create($periodHired);
				$diff 			= date_diff($periodOne,$periodTwo);
				$periodDays  	= $diff->format("%a");

				if($periodHired <= $datenow){

					if($periodDays >= 30 && $periodDays <= 33){

						$employeeCount = $employeeCount + 1;

						if($periodDays > 1){
							$days = "Days";
						}else{
							$days = "Day";
						}

						echo '

							<div class="card card-primary">
			                    <div class="card-body">
			                        <div class="d-flex align-items-center">
			                            <div class="flex-shrink-0">
			                                <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
			                            </div>
			                            <div class="flex-grow-1 ms-3">
			                                <p class="card-text"><span class="fw-medium">'.
			                                	ucwords(strtolower($getName)).'</span>, '.$positionName.' <br/>Date Hired : '.$empws_periodStart.'.
			                                </p>
			                            </div>
			                        </div>
			                    </div>
			                    <div class="card-footer">
			                        <div class="text-center">
			                            <h6 class="mb-1 text-light">Due Date : '.$empws_periodEnd.' 
			                            	<span class="badge bg-danger align-middle">'.$periodDays.' '.$days.'</span>
			                            </h6>
			                            <p class="card-text text-light link-light">'.strtoupper($comp_name).', '.ucwords(strtolower($branch)).'</p>
			                        </div>
			                    </div>
			                </div>

							';
					}

				}


			}
			
		}

		if($employeeCount == 0){

			echo '

				<div class="card bg-primary text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no contract found for Evaluation Collection!</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            All our dreams can come true — <cite title="if we have the courage to pursue them">if we have the courage to pursue them</cite>.
                        </footer>
                    </blockquote>
                </div>

				';

		}

	}

	if($master_key === 'employmentSixty'){

		$employeeCount 		= 0;

		if($config_area === "mgc"){
			
			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id order by emps.emps_periodDate desc";
		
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
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
						order by emps.emps_periodDate desc";

	 	
		}
		
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= strtoupper($d_employee['mpos_particular']);
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];
				$comp_name 		= $d_employee['comp_name'];
				$branch 		= $d_employee['branch_name'];
				$empws_periodStart 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodStart'])));
				$empws_periodEnd 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodEnd'])));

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

				$periodHired	= date('Y-m-d', strtotime($d_employee['emps_periodDate']));
				$periodStart 	= date('Y-m-d', strtotime($d_employee['empws_periodStart']));
				$periodEnd 		= date('Y-m-d', strtotime($d_employee['empws_periodEnd']));
				$periodOne 		= date_create($datenow);
				$periodTwo 		= date_create($periodHired);
				$diff 			= date_diff($periodOne,$periodTwo);
				$periodDays  	= $diff->format("%a");

				if($periodHired <= $datenow){

					if($periodDays >= 60 && $periodDays <= 63){

						$employeeCount = $employeeCount + 1;
						if($periodDays > 1){
							$days = "Days";
						}else{
							$days = "Day";
						}

						echo '

							<div class="card card-dark">
			                    <div class="card-body">
			                        <div class="d-flex align-items-center">
			                            <div class="flex-shrink-0">
			                                <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
			                            </div>
			                            <div class="flex-grow-1 ms-3">
			                                <p class="card-text"><span class="fw-medium">'.
			                                	ucwords(strtolower($getName)).'</span>, '.$positionName.' <br/>Date Hired : '.$empws_periodStart.'.
			                                </p>
			                            </div>
			                        </div>
			                    </div>
			                    <div class="card-footer">
			                        <div class="text-center">
			                            <h6 class="mb-1 text-light">Due Date : '.$empws_periodEnd.' 
			                            	<span class="badge bg-danger align-middle">'.$periodDays.' '.$days.'</span>
			                            </h6>
			                            <p class="card-text text-light link-light">'.strtoupper($comp_name).', '.ucwords(strtolower($branch)).'</p>
			                        </div>
			                    </div>
			                </div>

							';
					}

				}


			}
			
		}

		if($employeeCount == 0){

			echo '

				<div class="card bg-dark text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no contract found for Evaluation Distribution!</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            Once you face your fear, <cite title="nothing is ever as hard as you think">nothing is ever as hard as you think</cite>.
                        </footer>
                    </blockquote>
                </div>

				';

		}

	}


	if($master_key === 'employmentNinety'){

		$employeeCount 		= 0;

		if($config_area === "mgc"){
			
			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id order by emps.emps_periodDate desc";
		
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
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
						order by emps.emps_periodDate desc";

	 	
		}
		
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= strtoupper($d_employee['mpos_particular']);
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];
				$comp_name 		= $d_employee['comp_name'];
				$branch 		= $d_employee['branch_name'];
				$empws_periodStart 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodStart'])));
				$empws_periodEnd 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodEnd'])));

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

				$periodHired	= date('Y-m-d', strtotime($d_employee['emps_periodDate']));
				$periodStart 	= date('Y-m-d', strtotime($d_employee['empws_periodStart']));
				$periodEnd 		= date('Y-m-d', strtotime($d_employee['empws_periodEnd']));
				$periodOne 		= date_create($datenow);
				$periodTwo 		= date_create($periodHired);
				$diff 			= date_diff($periodOne,$periodTwo);
				$periodDays  	= $diff->format("%a");

				if($periodHired <= $datenow){

					if($periodDays >= 90 && $periodDays <= 95){

						$employeeCount = $employeeCount + 1;
						if($periodDays > 1){
							$days = "Days";
						}else{
							$days = "Day";
						}

						echo '

							<div class="card card-info">
			                    <div class="card-body">
			                        <div class="d-flex align-items-center">
			                            <div class="flex-shrink-0">
			                                <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
			                            </div>
			                            <div class="flex-grow-1 ms-3">
			                                <p class="card-text"><span class="fw-medium">'.
			                                	ucwords(strtolower($getName)).'</span>, '.$positionName.' <br/>Date Hired : '.$empws_periodStart.'.
			                                </p>
			                            </div>
			                        </div>
			                    </div>
			                    <div class="card-footer">
			                        <div class="text-center">
			                            <h6 class="mb-1 text-light">Due Date : '.$empws_periodEnd.' 
			                            	<span class="badge bg-danger align-middle">'.$periodDays.' '.$days.'</span>
			                            </h6>
			                            <p class="card-text text-light link-light">'.strtoupper($comp_name).', '.ucwords(strtolower($branch)).'</p>
			                        </div>
			                    </div>
			                </div>

							';
					}

				}


			}
			
		}

		if($employeeCount == 0){

			echo '

				<div class="card bg-info text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no contract found for Evaluation Collection!</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            I never dreamed about success. <cite title="I worked for it.">I worked for it.</cite>.
                        </footer>
                    </blockquote>
                </div>

				';

		}

	}


	if($master_key === 'employmentRegularization'){

		$employeeCount 		= 0;

		if($config_area === "mgc"){
			
			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id order by emps.emps_periodDate desc";
		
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
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
						order by emps.emps_periodDate desc";

	 	
		}
		
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= strtoupper($d_employee['mpos_particular']);
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];
				$comp_name 		= $d_employee['comp_name'];
				$branch 		= $d_employee['branch_name'];
				$empws_periodStart 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodStart'])));
				$empws_periodEnd 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodEnd'])));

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

				$periodHired	= date('Y-m-d', strtotime($d_employee['emps_periodDate']));
				$periodStart 	= date('Y-m-d', strtotime($d_employee['empws_periodStart']));
				$periodEnd 		= date('Y-m-d', strtotime($d_employee['empws_periodEnd']));
				$periodOne 		= date_create($datenow);
				$periodTwo 		= date_create($periodHired);
				$diff 			= date_diff($periodOne,$periodTwo);
				$periodDays  	= $diff->format("%a");

				if($periodHired <= $datenow){

					if($periodDays >= 120 && $periodDays <= 127){

						$employeeCount = $employeeCount + 1;
						if($periodDays > 1){
							$days = "Days";
						}else{
							$days = "Day";
						}

						echo '

							<div class="card card-success">
			                    <div class="card-body">
			                        <div class="d-flex align-items-center">
			                            <div class="flex-shrink-0">
			                                <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
			                            </div>
			                            <div class="flex-grow-1 ms-3">
			                                <p class="card-text"><span class="fw-medium">'.
			                                	ucwords(strtolower($getName)).'</span>, '.$positionName.' <br/>Date Hired : '.$empws_periodStart.'.
			                                </p>
			                            </div>
			                        </div>
			                    </div>
			                    <div class="card-footer">
			                        <div class="text-center">
			                            <h6 class="mb-1 text-light">Due Date : '.$empws_periodEnd.' 
			                            	<span class="badge bg-danger align-middle">'.$periodDays.' '.$days.'</span>
			                            </h6>
			                            <p class="card-text text-light link-light">'.strtoupper($comp_name).', '.ucwords(strtolower($branch)).'</p>
			                        </div>
			                    </div>
			                </div>

							';
					}

				}


			}
			
		}

		if($employeeCount == 0){

			echo '

				<div class="card bg-success text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no contract found for Evaluation Regularization!</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            We will fail when <cite title="we fail to try">we fail to try</cite>.
                        </footer>
                    </blockquote>
                </div>

				';

		}

	}


	if($master_key === 'employmentExpiredContract'){

		$employeeCount 		= 0;

		if($config_area === "mgc"){
			
			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id order by emps.emps_periodDate desc";
		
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
						company as com, employmentworkstatus as empws WHERE me.me_empsID=emps.emps_id 
						and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empwsID=empws.empws_id 
						and empws.empws_metID IN (1,2,3) and me.me_empdID=empd.empd_id 
						and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
						order by emps.emps_periodDate desc";

	 	
		}
		
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= strtoupper($d_employee['mpos_particular']);
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];
				$comp_name 		= $d_employee['comp_name'];
				$branch 		= $d_employee['branch_name'];
				$empws_periodStart 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodStart'])));
				$empws_periodEnd 	= strtoupper(date('M-d-Y', strtotime($d_employee['empws_periodEnd'])));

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

				$periodHired	= date('Y-m-d', strtotime($d_employee['emps_periodDate']));
				$periodStart 	= date('Y-m-d', strtotime($d_employee['empws_periodStart']));
				$periodEnd 		= date('Y-m-d', strtotime($d_employee['empws_periodEnd']));
				$periodOne 		= date_create($datenow);
				$periodTwo 		= date_create($periodEnd);
				$diff 			= date_diff($periodOne,$periodTwo);
				$periodDays  	= $diff->format("%a");

				if($periodEnd <= $datenow){

					$employeeCount = $employeeCount + 1;
					if($periodDays > 1){
						$days = "Days";
					}else{
						$days = "Day";
					}

					echo '

						<div class="card card-danger">
		                    <div class="card-body">
		                        <div class="d-flex align-items-center">
		                            <div class="flex-shrink-0">
		                                <img src="'.$imagesource.'" alt="" class="avatar-sm rounded-circle" >
		                            </div>
		                            <div class="flex-grow-1 ms-3">
		                                <p class="card-text"><span class="fw-medium">'.
		                                	ucwords(strtolower($getName)).'</span>, '.$positionName.' <br/>Date Hired : '.$empws_periodStart.'.
		                                </p>
		                            </div>
		                        </div>
		                    </div>
		                    <div class="card-footer">
		                        <div class="text-center">
		                            <h6 class="mb-1 text-light">Due Date : '.$empws_periodEnd.' 
		                            	<span class="badge bg-dark align-middle">'.$periodDays.' '.$days.'</span>
		                            </h6>
		                            <p class="card-text text-light link-light">'.strtoupper($comp_name).', '.ucwords(strtolower($branch)).'</p>
		                        </div>
		                    </div>
		                </div>

					';

				}


			}
			
		}

		if($employeeCount == 0){

			echo '

				<div class="card bg-danger text-white text-center p-3">
                    <blockquote class="card-blockquote m-0">
                        <p>You are safe no contract found for Contract Expired!</p>
                        <footer class="blockquote-footer text-white font-size-12 mt-0 mb-0">
                            You are never too old to set another goal <cite title="or to dream a new dream.">or to dream a new dream.</cite>.
                        </footer>
                    </blockquote>
                </div>

				';

		}

	}

	include("conn_close.php");
	
 ?>