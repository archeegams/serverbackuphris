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

	$q_tperiodcover = "SELECT * FROM timekeepingperiodcover WHERE tkc_status='open' order by tkc_id desc limit 0,1";
	$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
	$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
	if($d_tperiodcover > 0 ){
		while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
			
			$tperiodcover 	= $d_tperiodcover['tkc_periodCover'];
			$arrperiodcover = explode(" ",$tperiodcover);
			$tperiodstart 	= date('Y-m-d', strtotime($arrperiodcover[0]));
			$tperiodend 	= date('Y-m-d', strtotime($arrperiodcover[1]));
			$tperiodYear	= date('Y', strtotime($arrperiodcover[0]));
    	}
	}else{

		$tperiodstart 	= date('Y-m-d');
		$tperiodend 	= date('Y-m-d');

	}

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
					$AppID 	= $d_employee['me_appID'];
					$empWStatusID 	= $d_employee['me_empwsID'];
					$positionName 	= $d_employee['mpos_particular'];
					$emps_mesID 	= $d_employee['emps_mesID'];
					$me_companyID 	= $d_employee['me_companyID'];
					$compID 		= $d_employee['comp_id'];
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
					
					$q_tcurrentcnt 	= "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_emp_id='$EmpID' and 
									(tk_date BETWEEN '$tperiodstart' and '$tperiodend')";
					$r_tcurrentcnt 	= mysqli_query($conhris,$q_tcurrentcnt) or die(mysql_error());
					$d_tcurrentcnt 	= mysqli_fetch_row($r_tcurrentcnt);

		            $q_emplastpay 	= "SELECT * FROM employmentlastpay WHERE elp_EmpID='$EmpID'";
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

	                            if($d_tcurrentcnt[0] != 0){

	                            	echo '

	                            		<div class="flex-shrink-0 ms-3">
			                                <div class="d-flex align-items-center gap-3">
				                                <div>
				                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$d_tcurrentcnt[0].' attlogs" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
				                                    	id="biometric*+*+*'.
							                    		$EmpID.'*+*+*'.
							                    		$EmployeeName.'*+*+*'.
							                    		$tperiodstart.'*+*+*'.
							                    		$tperiodend.'*+*+*'.
							                    		$d_tcurrentcnt[0].'*+*+*'.
							                    		$AppID.'*+*+*'.
							                    		$compID.'">
				                                        <i class="ri-fingerprint-line align-middle text-success"></i>
				                                    </button>
				                                </div>
			                            	</div>
			                            </div>

	                            	';

	                            }else{

	                            	echo '

	                            		<div class="flex-shrink-0 ms-3">
			                                <div class="d-flex align-items-center gap-3">
				                                <div>
				                                    <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Timesheets" class="btn btn-link p-0 fs-lg stretched-link shadow-none" 
				                                    	id="timesheets*+*+*'.
							                    		$EmpID.'*+*+*'.
							                    		$EmployeeName.'*+*+*'.
							                    		$empstatusDate.'*+*+*'.
							                    		$getexitDate.'*+*+*'.
							                    		$d_tcurrentcnt[0].'*+*+*'.
							                    		$AppID.'*+*+*'.
							                    		$compID.'">
				                                        <i class="ri-calendar-check-fill align-middle text-primary"></i>
				                                    </button>
				                                </div>
			                            	</div>
			                            </div>

	                            	';

	                            }   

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

	if($master_key === "modalbioattlogtransferConfirmation"){

		$EmpID 				= $_POST['EmpID'];
		$periodStart 		= $_POST['periodStart'];
		$periodEnd 			= $_POST['periodEnd'];
		$periodYear 		= date('Y', strtotime($periodStart));
		$periodTableName 	= "timekeeping".$periodYear;

		$q_tcurrent = "SELECT * FROM timekeepingcurrent WHERE tk_emp_id='$EmpID' and (tk_date BETWEEN '$periodStart' and '$periodEnd') 
					order by tk_date asc";
		$r_tcurrent = mysqli_query($conhris,$q_tcurrent) or die(mysql_error());
		$d_tcurrent = mysqli_num_rows($r_tcurrent);
		if($d_tcurrent > 0 ){
			while($d_tcurrent = mysqli_fetch_assoc($r_tcurrent)) {
				
				$tk_id 			= $d_tcurrent['tk_id'];
				$tk_serial 		= 'tf'.substr(uniqid(), 5, 8);
				$tk_emp_id 		= $d_tcurrent['tk_emp_id'];
				$tk_bionumber 	= $d_tcurrent['tk_bionumber'];
				$tk_date 		= $d_tcurrent['tk_date'];
				$tk_time 		= $d_tcurrent['tk_time'];
				$tk_linkid 		= $d_tcurrent['tk_linkid'];
				$tk_remarks 	= $d_tcurrent['tk_remarks'];
				$tk_status 		= $d_tcurrent['tk_status'];
				$tk_createdBy 	= $d_tcurrent['tk_createdBy'];
				$tk_createdAt 	= $d_tcurrent['tk_createdAt'];
				$tk_modifiedBy 	= $d_tcurrent['tk_modifiedBy'];
				$tk_modifiedAt 	= $mu_createdAt;

				$q_transferyear = "SELECT COUNT(*) FROM ".$periodTableName." WHERE tk_emp_id='$EmpID' and tk_date='$tk_date' and 
								tk_time='$tk_time' and tk_linkid='$tk_linkid'"; 
				$r_transferyear = mysqli_query($conhris,$q_transferyear) or die(mysql_error());
				$d_transferyear = mysqli_fetch_row($r_transferyear);

				if($d_transferyear[0] == 0){
					$q_timekeeping  = "INSERT INTO ".$periodTableName." VALUES(null,'$tk_serial','$tk_emp_id','$tk_bionumber','$tk_date',
									'$tk_time',$tk_linkid,'$tk_remarks','$tk_status','$tk_createdBy','$tk_createdAt','$tk_modifiedBy',
									'$tk_modifiedAt')";
			        $r_timekeeping 	= mysqli_query($conhris,$q_timekeeping) or die(mysql_error());
				}

				$q_deltcurrent 	= "DELETE FROM timekeepingcurrent WHERE tk_id='$tk_id'";
				$r_deltcurrent 	= mysqli_query($conhris,$q_deltcurrent) or die(mysql_error());

		    }
		}

		echo "Successfully Transferred";
	}

	if($master_key === 'btnprint'){

		$_SESSION['pypcEmployeeID'] 	= $_POST['EmpID'];
		$_SESSION['pypcEmployeeAppID'] 	= $_POST['AppID'];
		$_SESSION['pypcEmployeeName'] 	= strtoupper($_POST['EmpName']);
		$_SESSION['pypcpayrollStart'] 	= date('Y-m-d', strtotime($_POST['ta_periodStart']));
		$_SESSION['pypcpayrollEnd'] 	= date('Y-m-d', strtotime($_POST['ta_periodEnd']));
		$_SESSION['pypcpayrollDate'] 	= date('Y-m-d');
		$_SESSION['headercompID'] 		= $_POST['compID'];
		echo "success";

	}

	include("conn_close.php");
	
 ?>