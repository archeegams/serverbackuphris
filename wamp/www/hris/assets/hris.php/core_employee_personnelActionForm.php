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

	if($master_key === 'listofmasterfileemployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["idSearchEmployee"];

		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_mecID IN(1,4,5) and me.me_empsID=emps.emps_id and 
						me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%') 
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

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_mecID IN(1,4,5) and me.me_empsID=emps.emps_id 
						and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
						and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
						'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_periodDate desc limit 0,15";

	 	
		}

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

			if($config_area === "mgc"){

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_mecID IN(1,4,5) and me.me_empsID=emps.emps_id and 
							me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
							'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%') 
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_mecID IN(1,4,5) and me.me_empsID=emps.emps_id 
							and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
							and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
							'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
							or me.me_companyID LIKE '%".$idSearchEmployee."%') 
							order by emps.emps_periodDate desc limit 0,15";

		 	
			}
			
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$EmpID 			= $d_employee['EmpID'];
					if($d_employee['MName'] === ""){
						$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
					}else{
						$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
					}
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= ucwords(strtolower($employeeName));
				    $employeeName 	= str_replace(" - ", "-", $employeeName);

					$empWStatusID 	= $d_employee['me_empwsID'];
					$positionName 	= $d_employee['mpos_particular'];
					$emps_mesID 	= $d_employee['emps_mesID'];
					$me_companyID 	= $d_employee['me_companyID'];
					$me_appID 		= $d_employee['me_appID'];
					$comp_id 		= $d_employee['comp_id'];
					$me_emprID 		= $d_employee['me_emprID'];
					$me_birthDate 	= date('Y-M-d', strtotime($d_employee['me_birthDate']));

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
	                                <a href="#'.$EmpID.'" 
	                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.$employeeName.'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'*+*+*'.$me_emprID.'*+*+*'.strtoupper($me_birthDate).'*+*+*'.$comp_id.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$employeeName.'</p>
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

	if($master_key === 'listofmasterfilerecentsalary'){

		$empr_appID = $_POST["empr_appID"];
		$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empr_appID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {
				$me_emprID = $d_employee['me_emprID'];
			}
		}else{
			$me_emprID 	= $_POST["me_emprID"];
		}

		$q_salaryRate = "SELECT * from employmentrate WHERE empr_appID='$empr_appID' order by empr_periodDate desc";
		$r_salaryRate = mysqli_query($conhris,$q_salaryRate) or die(mysql_error());
		$d_salaryRate = mysqli_num_rows($r_salaryRate);
		if($d_salaryRate > 0 ){
			while($d_salaryRate = mysqli_fetch_assoc($r_salaryRate)){

				$empr_id 			= $d_salaryRate['empr_id'];
				$empr_period 		= $d_salaryRate['empr_period'];
				$empr_basic 		= number_format($d_salaryRate['empr_basic'], 2);
				$empr_cola 			= $d_salaryRate['empr_cola'];
				if($empr_cola != 0){
					$emprcolainfo = " • Cola : ".number_format($empr_cola,2);
				}else{
					$emprcolainfo = "";
				}
				$empr_periodDate 	= date('Y-M-d', strtotime($d_salaryRate['empr_periodDate']));
				$comp_periodDate 	= date('Y-m-d', strtotime($d_salaryRate['empr_periodDate']));
				$empr_mrtID 		= $d_salaryRate['empr_mrtID'];
				$empr_status 		= $d_salaryRate['empr_status'];
				$empr_createdBy 	= $d_salaryRate['empr_createdBy'];

				$q_mrateType = "SELECT * FROM masterfile_ratetype WHERE mrt_id='$empr_mrtID'";
				$r_mrateType = mysqli_query($conhris,$q_mrateType) or die(mysql_error());
				$d_mrateType = mysqli_num_rows($r_mrateType);
				if($d_mrateType > 0 ){
					while($d_mrateType = mysqli_fetch_assoc($r_mrateType)) {
						$mrt_particular 	= strtoupper($d_mrateType['mrt_particular']);
					}
				}else{
					$mrt_particular 	= "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empr_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
						$src 		= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$EmpName 		= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				if($me_emprID === $empr_id){

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mrt_particular.'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">Effective '.strtoupper($empr_periodDate).'</p>
	                                </div>
	                            </div>

	                            <div class="d-flex align-items-start">

	                                <div class="chat-user-img flex-shrink-0 me-3">
		                                <div class="avatar-xs">
								            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
								                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
								            </div>
		                                </div>
		                            </div>
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">'.$empr_period.'</h5>
	                                    <p class="mb-0">Basic : '.$empr_basic.''.$emprcolainfo.'</p>
	                                </div>';

	                                if($configCategory === "superadministrator" || $configCategory === "hrmanager"){

	                                	echo'
	                                		<div class="flex-shrink-0">
			                                    <div class="hstack gap-2">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="edit*+*+*'.$empr_id.'*+*+*default">
							                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="remove*+*+*'.$empr_id.'*+*+*default">
							                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
							                            </a>
							                        </div>
			                                    </div>
			                                </div>
			                            ';

	                                }else if($comp_periodDate > $datenow){

	                                	echo'
	                                		<div class="flex-shrink-0">
			                                    <div class="hstack gap-2">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="edit*+*+*'.$empr_id.'*+*+*default">
							                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="remove*+*+*'.$empr_id.'*+*+*default">
							                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
							                            </a>
							                        </div>
			                                    </div>
			                                </div>
			                           	';

	                                }
		                                


	                            echo' </div>
	                        </div>
	                    </li>

					';
				}else{

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-danger bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mrt_particular.'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">Effective '.strtoupper($empr_periodDate).'</p>
	                                </div>
	                            </div>

	                            <div class="d-flex align-items-start">

	                                <div class="chat-user-img flex-shrink-0 me-3">
		                                <div class="avatar-xs">
								            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
								                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
								            </div>
		                                </div>
		                            </div>
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">'.$empr_period.'</h5>
	                                    <p class="mb-0">Basic : '.$empr_basic.'</p>
	                                </div>';

	                                if($configCategory === "superadministrator" || $configCategory === "hrmanager"){

	                                	echo'
	                                		<div class="flex-shrink-0">
			                                    <div class="hstack gap-2">
			                                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Set as default">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="setdefault*+*+*'.$empr_id.'*+*+*setdefault">
							                            	<i class="ri-bug-line text-info align-bottom me-1"></i>
							                            </a>
							                        </div>
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="edit*+*+*'.$empr_id.'*+*+*setdefault">
							                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="remove*+*+*'.$empr_id.'*+*+*setdefault">
							                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
							                            </a>
							                        </div>
			                                    </div>
			                                </div>
			                           	';
			                        
			                        }else if($comp_periodDate > $datenow){

	                                	echo'
	                                		<div class="flex-shrink-0">
			                                    <div class="hstack gap-2">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="edit*+*+*'.$empr_id.'*+*+*setdefault">
							                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="remove*+*+*'.$empr_id.'*+*+*setdefault">
							                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
							                            </a>
							                        </div>
			                                    </div>
			                                </div>
			                            ';
	                                	

	                                }else{

	                                	// echo'
	                                	// 	<div class="flex-shrink-0">
			                            //         <div class="hstack gap-2">
			                            //             <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							            //                 <a href="#" class="d-block text-body p-1 px-2" 
							            //                 id="edit*+*+*'.$empr_id.'*+*+*setdefault">
							            //                 	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							            //                 </a>
							            //             </div>
			                            //         </div>
			                            //     </div>
			                            // ';
	                                	

	                                }
		                                


	                            echo' </div>
	                        </div>
	                    </li>

					';
				}


			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" 
					data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Rate Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Rate.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'getRecentAllowances'){

		$empr_appID = $_POST["empr_appID"];
		$me_emprID 	= $_POST["me_emprID"];

		$q_allowances 	= "SELECT * FROM employmentallowances as empa, masterfile_allowancestype as mac WHERE empa.empa_macID=mac.mac_ID and 
						empa_appID='$empr_appID' order by empa_periodStart desc";
		$r_allowances 	= mysqli_query($conhris,$q_allowances) or die(mysql_error());
		$d_allowances 	= mysqli_num_rows($r_allowances);
		if($d_allowances > 0 ){
			while($d_allowances = mysqli_fetch_assoc($r_allowances)){

				$empa_id 			= $d_allowances['empa_id'];
				$empa_status 		= $d_allowances['empa_status'];
				$mac_particular 	= $d_allowances['mac_particular'];
				$empa_amount 		= number_format($d_allowances['empa_amount'], 2);
				$empa_periodStart 	= date('Y-M-d', strtotime($d_allowances['empa_periodStart']));
				$empa_periodEnd 	= date('Y-M-d', strtotime($d_allowances['empa_periodEnd']));
				$empa_status 		= $d_allowances['empa_status'];
				$empa_createdBy 	= $d_allowances['empa_createdBy'];

				if($empa_periodStart === $empa_periodEnd){
					$empa_periodDate = strtoupper($empa_periodStart).' • PRESENT';
				}else{
					$empa_periodDate = strtoupper($empa_periodStart).' • '.strtoupper($empa_periodEnd);
				}

				// $q_mrateType = "SELECT * FROM masterfile_ratetype WHERE mrt_id='$empr_mrtID'";
				// $r_mrateType = mysqli_query($conhris,$q_mrateType) or die(mysql_error());
				// $d_mrateType = mysqli_num_rows($r_mrateType);
				// if($d_mrateType > 0 ){
				// 	while($d_mrateType = mysqli_fetch_assoc($r_mrateType)) {
				// 		$mrt_particular 	= strtoupper($d_mrateType['mrt_particular']);
				// 	}
				// }else{
				// 	$mrt_particular 	= "Unknown";
				// }

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empa_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$EmpName = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$EmpName = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}
				if($empa_status === "active"){
					$bgcolor = "success";
				}else{
					$bgcolor = "danger";
				}

				echo '

					<li class="list-group-item border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.ucwords($empa_status).'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-muted fs-sm">Effective '.$empa_periodDate.'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                                <div class="chat-user-img flex-shrink-0 me-3">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">'.$mac_particular.'</h5>
                                    <p class="mb-0">Amount : '.$empa_amount.'</p>
                                </div>';

                                if($configCategory === "superadministrator" || $configCategory === "hrmanager"){

                                	echo'
                                		<div class="flex-shrink-0">
		                                    <div class="hstack gap-2">
		                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="edit*+*+*'.$empa_id.'">
						                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>
						                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="remove*+*+*'.$empa_id.'">
						                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
						                            </a>
						                        </div>
		                                    </div>
		                                </div>
		                            ';

		                        }else if($empa_periodStart > $datenow){

	                               	echo'
	                               		<div class="flex-shrink-0">
		                                    <div class="hstack gap-2">
		                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="edit*+*+*'.$empa_id.'">
						                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>
						                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="remove*+*+*'.$empa_id.'">
						                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
						                            </a>
						                        </div>
		                                    </div>
		                                </div>
		                            ';

                                }else{

                                	echo'
                                		<div class="flex-shrink-0">
		                                    <div class="hstack gap-2">
		                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="edit*+*+*'.$empa_id.'">
						                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>
		                                    </div>
		                                </div>
		                            ';
                                	
                                }
	                                


                            echo' </div>
                        </div>
                    </li>

				';


			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" 
					data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Allowances Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Allowances.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

	}

	if($master_key === 'masterfile_ratetype'){

		$q_mrateType = "SELECT * FROM masterfile_ratetype WHERE emprt_status='active'";
		$r_mrateType = mysqli_query($conhris,$q_mrateType) or die(mysql_error());
		$d_mrateType = mysqli_num_rows($r_mrateType);
		if($d_mrateType > 0 ){
			while($d_mrateType = mysqli_fetch_assoc($r_mrateType)) {

				$mrt_id 			= $d_mrateType['mrt_id'];
				$mrt_particular 	= $d_mrateType['mrt_particular'];
				echo '<option id="'.$mrt_id.'">'.$mrt_particular.'</option>';

			}
		}

	}

	if($master_key === 'listofmasterfilerecentsalaryEdit'){

		$idEmprID 	= $_POST["idEmprID"];
		$q_empRate 	= "SELECT * FROM employmentrate WHERE empr_id='$idEmprID'";
		$r_empRate 	= mysqli_query($conhris,$q_empRate) or die(mysql_error());
		$d_empRate 	= mysqli_num_rows($r_empRate);
		if($d_empRate > 0 ){
			while($d_empRate = mysqli_fetch_assoc($r_empRate)) {

				$empr_id 			= $d_empRate['empr_id'];
				$empr_appID 		= $d_empRate['empr_appID'];
				$empr_period 		= $d_empRate['empr_period'];
				$empr_basic 		= $d_empRate['empr_basic'];
				$empr_cola 			= $d_empRate['empr_cola'];
				$empr_periodDate 	= date('d M, Y', strtotime($d_empRate['empr_periodDate']));
				$empr_mrtID 		= $d_empRate['empr_mrtID'];

				$q_mrateType = "SELECT * FROM masterfile_ratetype WHERE mrt_id='$empr_mrtID'";
				$r_mrateType = mysqli_query($conhris,$q_mrateType) or die(mysql_error());
				$d_mrateType = mysqli_num_rows($r_mrateType);
				if($d_mrateType > 0 ){
					while($d_mrateType = mysqli_fetch_assoc($r_mrateType)) {
						$mrt_particular 	= strtoupper($d_mrateType['mrt_particular']);
					}
				}else{
					$mrt_particular 	= "Unknown";
				}

				echo $empr_id.'*+*+*'.
					$empr_appID.'*+*+*'.
					$empr_period.'*+*+*'.
					$empr_basic.'*+*+*'.
					$empr_periodDate.'*+*+*'.
					$mrt_particular.'*+*+*'.
					$empr_cola;

			}
		}

	}

	if($master_key === 'listofmasterfilerecentsalarySetDefault'){

		$idEmprID 	= $_POST["idEmprID"];
		$q_empRate 	= "SELECT * FROM employmentrate WHERE empr_id='$idEmprID'";
		$r_empRate 	= mysqli_query($conhris,$q_empRate) or die(mysql_error());
		$d_empRate 	= mysqli_num_rows($r_empRate);
		if($d_empRate > 0 ){
			while($d_empRate = mysqli_fetch_assoc($r_empRate)) {

				$empr_id 			= $d_empRate['empr_id'];
				$empr_appID 		= $d_empRate['empr_appID'];
				$empr_period 		= $d_empRate['empr_period'];
				$empr_basic 		= $d_empRate['empr_basic'];
				$empr_periodDate 	= date('d M, Y', strtotime($d_empRate['empr_periodDate']));
				$empr_mrtID 		= $d_empRate['empr_mrtID'];

				$q_mrateType = "SELECT * FROM masterfile_ratetype WHERE mrt_id='$empr_mrtID'";
				$r_mrateType = mysqli_query($conhris,$q_mrateType) or die(mysql_error());
				$d_mrateType = mysqli_num_rows($r_mrateType);
				if($d_mrateType > 0 ){
					while($d_mrateType = mysqli_fetch_assoc($r_mrateType)) {
						$mrt_particular 	= strtoupper($d_mrateType['mrt_particular']);
					}
				}else{
					$mrt_particular 	= "Unknown";
				}

				echo $empr_id.'*+*+*'.$empr_period.' : '.number_format($empr_basic,2).'<br/>is Ready to Set as Default';

			}
		}

	}

	if($master_key === 'modalidRecentSalarySetDefaultEvent'){

		$EmpID 		= $_POST["EmpID"];
		$me_emprID 	= $_POST["me_emprID"];
		$q_employee = "UPDATE masterfile_employee SET me_emprID='$me_emprID' WHERE EmpID='$EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		echo "Successfully set as Default!";

	}


	if($master_key === 'modalidRecentSalaryConfirmationEvent'){

		$EmpID 				= $_POST["EmpID"];
		$EmpAppID 			= $_POST["EmpAppID"];
		$empr_id 			= $_POST["empr_id"];
		$empr_period 		= $_POST["empr_period"];
		$empr_periodDate 	= date('Y-m-d', strtotime($_POST["empr_periodDate"]));
		$empr_basic 		= $_POST["empr_basic"];
		$empr_mrtID 		= $_POST["empr_mrtID"];
		$empr_cola 			= $_POST["empr_cola"];
		
		if($empr_id == 0){	

			$q_empRateCount = "SELECT COUNT(*) FROM employmentrate WHERE empr_id='$empr_id' and empr_mrtID='$empr_mrtID' 
							and empr_periodDate='$empr_periodDate' and empr_status='active'"; 
			$r_empRateCount = mysqli_query($conhris,$q_empRateCount) or die(mysql_error());
			$d_empRateCount = mysqli_fetch_row($r_empRateCount);

			if($d_empRateCount[0] == 0){

				if($empr_periodDate <= $datenow){

					$q_inempRate 	= "INSERT INTO employmentrate VALUES(null,'$EmpAppID','$empr_period','$empr_basic','$empr_cola','$empr_periodDate',
									'$empr_mrtID',0,0,0,'active','$app_createdBy','$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
					$r_inempRate 	= mysqli_query($conhris,$q_inempRate) or die(mysql_error());
					$me_emprID 		= mysqli_insert_id($conhris);

					$q_upemployee  	= "UPDATE masterfile_employee SET me_emprID='$me_emprID' WHERE EmpID='$EmpID'";
					$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

				}else{

					$q_inempRate 	= "INSERT INTO employmentrate VALUES(null,'$EmpAppID','$empr_period','$empr_basic','$empr_cola','$empr_periodDate',
									'$empr_mrtID',0,0,0,'pending','$app_createdBy','$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
					$r_inempRate 	= mysqli_query($conhris,$q_inempRate) or die(mysql_error());

				}

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			if($empr_periodDate <= $datenow){

				$q_upempRate  	= "UPDATE employmentrate SET empr_periodDate='$empr_periodDate', empr_period='$empr_period', 
								empr_basic='$empr_basic', empr_cola='$empr_cola', empr_mrtID='$empr_mrtID', empr_modifiedBy='$app_modifiedBy', 
								empr_modifiedAt='$app_modifiedAt', empr_status='active' WHERE empr_id='$empr_id'";
				$r_upempRate 	= mysqli_query($conhris,$q_upempRate) or die(mysql_error());

				$q_upemployee  	= "UPDATE masterfile_employee SET me_emprID='$empr_id' WHERE EmpID='$EmpID'";
				$r_upemployee 	= mysqli_query($conhris,$q_upemployee) or die(mysql_error());

			}else{

				$q_upempRate  	= "UPDATE employmentrate SET empr_periodDate='$empr_periodDate', empr_period='$empr_period', 
								empr_basic='$empr_basic', empr_cola='$empr_cola', empr_mrtID='$empr_mrtID', empr_modifiedBy='$app_modifiedBy', 
								empr_modifiedAt='$app_modifiedAt', empr_status='pending' WHERE empr_id='$empr_id'";
				$r_upempRate 	= mysqli_query($conhris,$q_upempRate) or die(mysql_error());

			}

			echo "altered";

		}
	}

	if($master_key === 'modalidRecentSalaryRemoveConfirmationEvent'){

		$idEmprID 	= $_POST["idEmprID"];
		$q_remove 	= "DELETE FROM employmentrate WHERE empr_id='$idEmprID'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}
	
	if($master_key === 'modalidRecentAllowancesConfirmationEvent'){

		$EmpID 				= $_POST["EmpID"];
		$EmpAppID 			= $_POST["EmpAppID"];
		$empa_id 			= $_POST["empa_id"];
		$empws_periodStart 	= date('Y-m-d', strtotime($_POST["empws_periodStart"]));
		$empws_periodEnd 	= date('Y-m-d', strtotime($_POST["empws_periodEnd"]));
		$empa_amount 		= $_POST["empa_amount"];
		$empa_macID 		= $_POST["empa_macID"];

		if($empa_id == 0){

			$q_allowanceCount 	= "SELECT COUNT(*) FROM employmentallowances WHERE empa_appID='$EmpAppID' 
								and empa_macID='$empa_macID' and empa_periodStart='$empws_periodStart' and 
								empa_periodEnd='$empws_periodEnd'"; 
			$r_allowanceCount 	= mysqli_query($conhris,$q_allowanceCount) or die(mysql_error());
			$d_allowanceCount 	= mysqli_fetch_row($r_allowanceCount);

			if($d_allowanceCount[0] == 0){

				if($empws_periodStart === $empws_periodEnd){
					$empa_status = 'active';
				}else{
					$empa_status = 'inactive';
				}

				$q_empAllowance = "INSERT INTO employmentallowances VALUES(null,'$EmpAppID',
								'$empa_macID','$empa_amount','$empws_periodStart','$empws_periodEnd',
								'$empa_status','$app_createdBy','$app_createdAt','$app_modifiedBy','$app_modifiedAt')";
				$r_empAllowance = mysqli_query($conhris,$q_empAllowance) or die(mysql_error());
				// $empa_id 		= mysqli_insert_id($conhris);

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			if($empws_periodStart === $empws_periodEnd){
				$empa_status = 'active';
			}else{
				$empa_status = 'inactive';
			}

			$q_empAllowance = "UPDATE employmentallowances SET empa_macID='$empa_macID', 
							empa_amount='$empa_amount', empa_periodStart='$empws_periodStart', 
							empa_periodEnd='$empws_periodEnd', empa_status='$empa_status', 
							empa_modifiedBy='$app_modifiedBy', empa_modifiedAt='$app_modifiedAt' 
							WHERE empa_id='$empa_id'";
			$r_empAllowance = mysqli_query($conhris,$q_empAllowance) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idRecentAllowancesEdit'){

		$idEmpaID 	= $_POST["idEmpaID"];
		$q_empRate 	= "SELECT * FROM employmentallowances WHERE empa_id='$idEmpaID'";
		$r_empRate 	= mysqli_query($conhris,$q_empRate) or die(mysql_error());
		$d_empRate 	= mysqli_num_rows($r_empRate);
		if($d_empRate > 0 ){
			while($d_empRate = mysqli_fetch_assoc($r_empRate)) {

				$empa_id 			= $d_empRate['empa_id'];
				$empa_appID 		= $d_empRate['empa_appID'];
				$empa_amount 		= $d_empRate['empa_amount'];
				$empa_periodStart 	= date('d M, Y', strtotime($d_empRate['empa_periodStart']));
				$empa_periodEnd 	= date('d M, Y', strtotime($d_empRate['empa_periodEnd']));
				$empa_macID 		= $d_empRate['empa_macID'];

				$q_mallowanceType = "SELECT * FROM masterfile_allowancestype WHERE mac_id='$empa_macID'";
				$r_mallowanceType = mysqli_query($conhris,$q_mallowanceType) or die(mysql_error());
				$d_mallowanceType = mysqli_num_rows($r_mallowanceType);
				if($d_mallowanceType > 0 ){
					while($d_mallowanceType = mysqli_fetch_assoc($r_mallowanceType)) {
						$mac_particular 	= strtoupper($d_mallowanceType['mac_particular']);
					}
				}else{
					$mac_particular 	= "Unknown";
				}

				echo $empa_id.'*+*+*'.
					$empa_appID.'*+*+*'.
					$empa_amount.'*+*+*'.
					$empa_periodStart.'*+*+*'.
					$empa_periodEnd.'*+*+*'.
					$mac_particular;

			}
		}

	}

	if($master_key === 'modalidRecentAllowancesRemoveConfirmationEvent'){

		$idEmpaID 	= $_POST["idEmpaID"];
		$q_remove 	= "DELETE FROM employmentallowances WHERE empa_id='$idEmpaID'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	if($master_key === 'idPrintPAF'){

		$_SESSION['pafEmpID'] 		= $_POST["EmpID"];
		$_SESSION['pafAppID'] 		= $_POST["EmpAppID"];
		$_SESSION['headercompID'] 	= $_POST["compID"]; 
		echo "Successfully idPrintPAF!";

	}

	include("conn_close.php");
	
 ?>