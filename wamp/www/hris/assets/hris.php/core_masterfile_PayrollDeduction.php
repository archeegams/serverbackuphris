<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configCategory 	= $_SESSION['config_category'];
	$mdfo_createdBy 	= $_SESSION['hris_EmpID'];
	$mdfo_createdAt 	= date('Y/m/d H:i:s');
	$mdfo_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mdfo_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfilededuction'){

		$searchdeduction 	= $_POST['searchdeduction'];

		$q_mdedcutioncnt 	= "SELECT COUNT(*) FROM masterfile_deductionout WHERE (mdfo_particular LIKE '%".$searchdeduction."%') 
							order by mdfo_status asc, mdfo_particular asc"; 
		$r_mdedcutioncnt 	= mysqli_query($conhris,$q_mdedcutioncnt) or die(mysql_error());
		$d_mdedcutioncnt 	= mysqli_fetch_row($r_mdedcutioncnt);
		$mdedcutioncount 	= $d_mdedcutioncnt[0];

		if($mdedcutioncount == 0){
			$height = "225";
		}else if($mdedcutioncount <= 10){
			$height = $mdedcutioncount * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_mdedcution = "SELECT * FROM masterfile_deductionout WHERE (mdfo_particular LIKE '%".$searchdeduction."%') 
						order by mdfo_status asc, mdfo_particular asc";
			$r_mdedcution = mysqli_query($conhris,$q_mdedcution) or die(mysql_error());
			$d_mdedcution	= mysqli_num_rows($r_mdedcution);
			if($d_mdedcution > 0 ){
				while($d_mdedcution = mysqli_fetch_assoc($r_mdedcution)) {

					$mdfo_id 			= $d_mdedcution['mdfo_id'];
					$mdfo_serial 		= $d_mdedcution['mdfo_serial'];
					$mdfo_abbreviation 	= htmlspecialchars_decode($d_mdedcution['mdfo_abbreviation'], ENT_QUOTES);
					$mdfo_particular 	= htmlspecialchars_decode($d_mdedcution['mdfo_particular'], ENT_QUOTES);
					$mdfo_status 		= $d_mdedcution['mdfo_status'];
					$mdfo_payeeID 		= $d_mdedcution['mdfo_payeeID'];
					$mdfo_privilege 	= $d_mdedcution['mdfo_privilege'];
					$mdfo_category 		= $d_mdedcution['mdfo_category'];
					$mdfo_createdBy 	= $d_mdedcution['mdfo_createdBy'];
					$employeeName 		= "Admin";
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mdfo_createdBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							if($d_employee['MName'] === ""){
								$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
							}else{
								$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
							}
							$employeeName 	= str_replace("-", " - ", $employeeName);
						    $employeeName 	= ucwords(strtolower($employeeName));
						    $employeeName 	= str_replace(" - ", "-", $employeeName);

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

						}
					}

					$q_empPayee = "SELECT * FROM masterfile_employee WHERE EmpID='$mdfo_payeeID'";
					$r_empPayee = mysqli_query($conhris,$q_empPayee) or die(mysql_error());
					$d_empPayee = mysqli_num_rows($r_empPayee);
					if($d_empPayee > 0 ){
						while($d_empPayee = mysqli_fetch_assoc($r_empPayee)) {

							if($d_empPayee['MName'] === ""){
								$employeePayee = $d_empPayee['FName'].' '.$d_empPayee['LName'];
							}else{
								$employeePayee = $d_empPayee['FName'].' '.substr($d_empPayee['MName'],0,1).'. '.$d_empPayee['LName'];
							}
							$employeePayee 	= str_replace("-", " - ", $employeePayee);
						    $employeePayee 	= ucwords(strtolower($employeePayee));
						    $employeePayee 	= str_replace(" - ", "-", $employeePayee);

							if($d_empPayee['CallSign'] === '*'){
								$CallSignPayee 	= '';
							}else{
								$CallSignPayee 	= strtoupper($d_empPayee['CallSign']);
							}

						}
					}else{
						$employeePayee 	= "";
					}

					$q_rcount = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_mdepID='$mdfo_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mdfo_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mdfo_status === "active"){

		            	$bgcolor 	= "success";
		            }

		            if($employeePayee != ""){
		            	if($CallSignPayee === ""){
			            	$payeeName = $employeePayee;
			            }else{
			            	$payeeName = $CallSignPayee;
			            }
		            }
			            

					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$mdfo_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mdfo_id.'*+*+*'.
	                                	$mdfo_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.$mdfo_abbreviation.' * '.strtoupper($mdfo_particular).', *'.ucwords($mdfo_category).'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($mdfo_serial).', '.strtoupper($mdfo_privilege).', '.$employeePayee.'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mdfo_id.'*+*+*'.
					                            $mdfo_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mdfo_status.'*+*+*'.
					                            $mdfo_privilege.'*+*+*'.
					                            $mdfo_category.'*+*+*'.
					                            $mdfo_abbreviation.'*+*+*'.
					                            $mdfo_payeeID.'*+*+*'.
					                            $employeePayee.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mdfo_id.'*+*+*'.
					                            $mdfo_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mdfo_status.'*+*+*'.
					                            $mdfo_privilege.'*+*+*'.
					                            $mdfo_category.'*+*+*'.
					                            $mdfo_abbreviation.'*+*+*'.
					                            $mdfo_payeeID.'*+*+*'.
					                            $employeePayee.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mdfo_id.'*+*+*'.
					                            $mdfo_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mdfo_status.'*+*+*'.
					                            $mdfo_privilege.'*+*+*'.
					                            $mdfo_category.'*+*+*'.
					                            $mdfo_abbreviation.'*+*+*'.
					                            $mdfo_payeeID.'*+*+*'.
					                            $employeePayee.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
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
	                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$searchdeduction.'</b> in the List.</p>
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

	if($master_key === 'idNewdeductionOutModalConfirmationEvent'){

		$mdfo_id 				= $_POST["mdfo_id"];
		$mdfo_particular 		= htmlspecialchars($_POST["mdfo_particular"], ENT_QUOTES);
		$mdfo_status 			= $_POST["mdfo_status"];
		$mdfo_privilege 		= $_POST["mdfo_privilege"];
		$mdfo_category 			= $_POST["mdfo_category"];
		$mdfo_payeeID 			= $_POST["mdfo_payeeID"];
		$mdfo_particularTemp 	= strtoupper($mdfo_particular);
		$mdfo_abbreviation 		= htmlspecialchars($_POST["mdfo_abbreviation"], ENT_QUOTES);
		$mdfo_serial 			= 'mdfo'.substr(uniqid(), 5, 8);

		if($mdfo_id == 0){

			$q_mdedcutioncnt = "SELECT COUNT(*) FROM masterfile_deductionout WHERE Ucase(mdfo_particular)='$mdfo_particularTemp'"; 
			$r_mdedcutioncnt = mysqli_query($conhris,$q_mdedcutioncnt) or die(mysql_error());
			$d_mdedcutioncnt = mysqli_fetch_row($r_mdedcutioncnt);

			if($d_mdedcutioncnt[0] == 0){

				$q_inmdedcution = "INSERT INTO masterfile_deductionout VALUES(null,'$mdfo_serial','$mdfo_abbreviation','$mdfo_particular',
								'$mdfo_privilege','$mdfo_category','$mdfo_payeeID','$mdfo_status','$mdfo_createdBy','$mdfo_createdAt',
								'$mdfo_modifiedBy','$mdfo_modifiedAt')";
				$r_inmdedcution = mysqli_query($conhris,$q_inmdedcution) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upmdedcution = "UPDATE masterfile_deductionout SET mdfo_abbreviation='$mdfo_abbreviation', mdfo_particular='$mdfo_particular', 
							mdfo_status='$mdfo_status', mdfo_category='$mdfo_category', mdfo_privilege='$mdfo_privilege', 
							mdfo_payeeID='$mdfo_payeeID', mdfo_modifiedBy='$mdfo_modifiedBy', mdfo_modifiedAt='$mdfo_modifiedAt' 
							WHERE mdfo_id='$mdfo_id'";
			$r_upmdedcution = mysqli_query($conhris,$q_upmdedcution) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'idNewdeductionOutModalConfirmationRemoveEvent'){

		$mdfo_id 			= $_POST["mdfo_id"];
		$q_delmdedcution 	= "DELETE FROM masterfile_deductionout WHERE mdfo_id='$mdfo_id'";
		$r_delmdedcution 	= mysqli_query($conhris,$q_delmdedcution) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	if($master_key === 'idEmployee'){

		// and emps.emps_mesID IN (1,21)
		$idSearchEmployee 	= $_POST["idSearchEmployee"];

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as br, company as com WHERE me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id and 
					me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' 
					or me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%') 
					order by emps.emps_mesID asc limit 0,15";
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
						employmentstatus as emps, branch as br, company as com WHERE me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id and 
						me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' 
						or me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_mesID asc limit 0,15";
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$EmpID 			= $d_employee['EmpID'];
					$me_appID 		= $d_employee['me_appID'];
					$getName 		= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
					$empWStatusID 	= $d_employee['me_empwsID'];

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
	                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
	                                	class="p-0"><p class="fw-medium text-truncate mb-0">
	                                	'.ucwords($getName).'</p></a>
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
	                        <div class="card rounded-0 border-dashed">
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



	include("conn_close.php");
	
 ?>