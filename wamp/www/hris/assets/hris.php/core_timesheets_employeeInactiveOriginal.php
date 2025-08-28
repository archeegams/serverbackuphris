<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mu_createdBy 	= $_SESSION['hris_EmpID'];
	$mu_createdAt 	= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfileinactiveemployee'){

		$searchEmployee 	= $_POST['searchEmployee'];

		if($config_area === "mgc"){

			$q_counter = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>1 and 
						me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$searchEmployee."%' 
						or me.LName LIKE '%".$searchEmployee."%' or me.CallSign LIKE 
						'%".$searchEmployee."%' or me.MName LIKE '%".$searchEmployee."%' 
						or me.me_companyID LIKE '%".$searchEmployee."%') 
						order by emps.emps_periodDate desc, me.LName asc limit 0,30";
				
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

			$q_counter = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>1 and 
						me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
						(me.FName LIKE '%".$searchEmployee."%' 
						or me.LName LIKE '%".$searchEmployee."%' or me.CallSign LIKE 
						'%".$searchEmployee."%' or me.MName LIKE '%".$searchEmployee."%' 
						or me.me_companyID LIKE '%".$searchEmployee."%') 
						order by emps.emps_periodDate desc, me.LName asc limit 0,30";


		}

		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "225";
		}else if($counter <= 10){
			$height = $counter * 59;
		}else{
			$height = "590";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			if($config_area === "mgc"){

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>1 and 
							me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and (me.FName LIKE '%".$searchEmployee."%' 
							or me.LName LIKE '%".$searchEmployee."%' or me.CallSign LIKE 
							'%".$searchEmployee."%' or me.MName LIKE '%".$searchEmployee."%' 
							or me.me_companyID LIKE '%".$searchEmployee."%') 
							order by emps.emps_periodDate desc, me.LName asc limit 0,30";
					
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>1 and 
							me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
							(me.FName LIKE '%".$searchEmployee."%' 
							or me.LName LIKE '%".$searchEmployee."%' or me.CallSign LIKE 
							'%".$searchEmployee."%' or me.MName LIKE '%".$searchEmployee."%' 
							or me.me_companyID LIKE '%".$searchEmployee."%') 
							order by emps.emps_periodDate desc, me.LName asc limit 0,30";


			}

			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$EmpID 			= $d_employee['EmpID'];
					$applicantid 	= $d_employee['me_appID'];
					$empWStatusID 	= $d_employee['me_empwsID'];
					$positionName 	= $d_employee['mpos_particular'];
					$emps_mesID 	= $d_employee['emps_mesID'];
					$me_companyID 	= $d_employee['me_companyID'];
					$me_appID 		= $d_employee['me_appID'];
					$empstatusDate 	= strtoupper(date("M d, Y", strtotime($d_employee['emps_periodDate'])));
					$getexitDate 	= date("d M, Y", strtotime($d_employee['emps_periodDate']));

					if($d_employee['CallSign'] === '*'){
						$CallSign 	= '';
					}else{
						$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
					}


					if($d_employee['MName'] === ""){
						$EmployeeName = $d_employee['FName'].' '.$d_employee['LName'];
					}else{
						$EmployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
					}
					$EmployeeName 	= str_replace("-", " - ", $EmployeeName);
				    $EmployeeName 	= ucwords(strtolower($EmployeeName));
				    $EmployeeName 	= str_replace(" - ", "-", $EmployeeName);

					if($d_employee['CallSign'] === '*'){
						$CallSign 	= '';
					}else{
						$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
					}

					$src = "../../motormate_hrms/".$d_employee['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
					}else{
						$imagesource = "../../motormate_hrms/dist/img/temp.png";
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
					

					$q_lastpaycnt = "SELECT COUNT(*) FROM employmentlastpay WHERE elp_EmpID='$EmpID'"; 
					$r_lastpaycnt = mysqli_query($conhris,$q_lastpaycnt) or die(mysql_error());
					$d_lastpaycnt = mysqli_fetch_row($r_lastpaycnt);
					if($d_lastpaycnt[0] == 0){
						
					}else{
						
					}

		            $q_emplastpay 	= "SELECT * from employmentlastpay WHERE elp_EmpID='$EmpID'";
					$r_emplastpay 	= mysqli_query($conhris,$q_emplastpay) or die(mysql_error());
					$d_emplastpay 	= mysqli_num_rows($r_emplastpay);
					if($d_emplastpay > 0 ){
						while($d_emplastpay = mysqli_fetch_assoc($r_emplastpay)) {
							$cleared 	= "Cleared";
							$groupcolor = "success";
							$clearedAt 	= strtoupper(date('M d, Y', strtotime($d_emplastpay['elp_createdAt'])));
						}
					}else{
						$cleared 	= $mes_particular;
						$groupcolor = "danger";
						$clearedAt 	= $empstatusDate;
					}

					echo '
					
						<li class="list-group-item list-group-item-'.$groupcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$EmpID.'" 
	                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.$me_appID.'*+*+*'.strtoupper($EmployeeName).'*+*+*'.$imagesource.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.ucwords(strtolower($EmployeeName)).'</p>
	                                </a>
	                               	<div class="text-dark fs-xs text-truncate">
	                               		<i class="bi bi-person-x text-danger"></i> '.$cleared.' • '.$clearedAt.'
	                               	</div>
	                            </div>';

	                            echo '

                            		<div class="flex-shrink-0 ms-3">
		                                <div class="d-flex align-items-center gap-3">
			                                <div>
			                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Timesheets" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
			                                    	id="timesheets*+*+*'.
						                    		$EmpID.'*+*+*'.
						                    		$EmployeeName.'*+*+*'.
						                    		$empstatusDate.'*+*+*'.
						                    		$getexitDate.'">
			                                        <i class="ri-calendar-check-fill align-middle text-primary"></i>
			                                    </button>
			                                </div>
		                            	</div>
		                            </div>

                            	';

	                        echo'

	                        </div>
	                    </li>

					';
					

				}
				

			}else{

				echo '
					<li class="list-group-item border-bottom border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">_'.$searchEmployee.'</b> in the List.</p>
	                                </div>
	                            </div>
					        </div>
					    </div>
	                </li>

				';

			}

		echo '
        		</ul>
        	</div>
        ';

	}


	if($master_key === 'btngenerate'){

		$idEmpID 					= $_POST['idEmpID'];
		$ta_periodStart 			= $_POST['ta_periodStart'];
		$ta_periodEnd 				= $_POST['ta_periodEnd'];
		$_SESSION['EmpIDinactive'] 	= $idEmpID;
		$_SESSION['Startinactive'] 	= $ta_periodStart;
		$_SESSION['Endinactive'] 	= $ta_periodEnd;
		echo $_SESSION['profile_id'];

	}

	include("conn_close.php");
	
 ?>