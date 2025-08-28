<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	// $config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$me_createdBy 	= $_SESSION['hris_EmpID'];
	$me_createdAt	= date('Y/m/d H:i:s');
	$me_modifiedBy 	= $_SESSION['hris_EmpID'];
	$me_modifiedAt 	= date('Y/m/d H:i:s');
	$mc_branchID 	= $_SESSION['mc_branchID'];
	$mc_compID 		= $_SESSION['mc_compID'];
	$configCategory = $_SESSION['config_category'];
	$tq_month 		= date('m');
	$tq_year 		= date('Y');

	if($master_key === 'idEmployeelist'){

		$idEmpsearch 	= $_POST['idEmpsearch'];

		$q_countActive 	= "SELECT COUNT(*) FROM masterfile_employee WHERE (me_EmpName LIKE '%".$idEmpsearch."%') order by me_EmpName asc"; 
		$r_countActive 	= mysqli_query($mgcservice,$q_countActive) or die(mysql_error());
		$d_countActive 	= mysqli_fetch_row($r_countActive);
		$TcountActive 	= $d_countActive[0];

		if($TcountActive == 0){
			$height = "230";
		}else if($TcountActive <= 10){
			$height = $TcountActive * 58.6;
		}else{
			$height = "586";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_employee = "SELECT * FROM masterfile_employee WHERE (me_EmpName LIKE '%".$idEmpsearch."%') order by me_EmpName asc";
			$r_employee = mysqli_query($mgcservice,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$me_id 		= $d_employee['me_id'];
					$getName 	= strtoupper($d_employee['me_EmpName']);
					$me_EmpID 	= $d_employee['me_EmpID'];
					$me_mecID 	= $d_employee['me_mecID'];
					$me_target 	= $d_employee['me_target'];
					$me_status 	= $d_employee['me_status'];

					$q_mempcategory 	= "SELECT * FROM masterfile_employeecategory WHERE mec_id='$me_mecID'";
					$r_mempcategory 	= mysqli_query($mgcservice,$q_mempcategory) or die(mysql_error());
					$d_mempcategory 	= mysqli_num_rows($r_mempcategory);
					if($d_mempcategory > 0 ){
						while($d_mempcategory = mysqli_fetch_assoc($r_mempcategory)) {
							$mec_particular = strtoupper($d_mempcategory['mec_particular']);
				    	}
					}else{
						$mec_particular = "UNKNOWN";
					}

					$q_emphris = "SELECT * FROM masterfile_employee WHERE EmpID='$me_EmpID'";
					$r_emphris = mysqli_query($conhris,$q_emphris) or die(mysql_error());
					$d_emphris = mysqli_num_rows($r_emphris);
					if($d_emphris > 0 ){
						while($d_emphris = mysqli_fetch_assoc($r_emphris)) {

							$LName 			= htmlspecialchars_decode($d_emphris['LName'], ENT_QUOTES);
							$FName 			= htmlspecialchars_decode($d_emphris['FName'], ENT_QUOTES);
							$MName 			= htmlspecialchars_decode($d_emphris['MName'], ENT_QUOTES);
							$EmployeeName 	= $LName.', '.$FName.' '.$MName;
							$EmpName 		= $EmployeeName;
							$src = "http://127.0.0.1/motormate_hrms/".$d_emphris['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_emphris['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

							// $q_EmpCategory  = "UPDATE masterfile_employee SET me_EmpName='$EmployeeName' WHERE me_EmpID='$me_EmpID'";
							// $r_EmpCategory 	= mysqli_query($mgcservice,$q_EmpCategory) or die(mysql_error());

						}
					}else{
						$EmpName 		= $getName;
						$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					}

					if($me_status === "active"){
						$bgcolor = "info";
					}else{
						$bgcolor = "danger";
					}

					echo '

						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$me_EmpID.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.ucwords(strtolower($EmpName)).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate"><i class="ri-settings-2-line align-bottom text-success"></i> '.$mec_particular.'</div>
	                           	</div>';

	                           	echo '

	                           		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($EmpName)).' Target">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="target*+*+*'.
			                            	$me_id.'*+*+*'.
			                            	$me_EmpID.'*+*+*'.
			                            	$mec_particular.'*+*+*'.
			                            	$me_target.'*+*+*'.
			                            	ucwords(strtolower($EmpName)).'*+*+*'.
			                            	$me_status.'">
			                            	<i class="ri-exchange-funds-line text-success align-bottom"></i> '.number_format($me_target,2).'
			                            </a>
			                        </div>
	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.ucwords(strtolower($EmpName)).'">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="edit*+*+*'.
			                            	$me_id.'*+*+*'.
			                            	$me_EmpID.'*+*+*'.
			                            	$mec_particular.'*+*+*'.
			                            	$me_target.'*+*+*'.
			                            	ucwords(strtolower($EmpName)).'*+*+*'.
			                            	$me_status.'">
			                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
			                            </a>
			                        </div>
			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove '.ucwords(strtolower($EmpName)).'">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="remove*+*+*'.
			                            	$me_id.'*+*+*'.
			                            	$me_EmpID.'*+*+*'.
			                            	$mec_particular.'*+*+*'.
			                            	$me_target.'*+*+*'.
			                            	ucwords(strtolower($EmpName)).'*+*+*'.
			                            	$me_status.'">
			                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
			                            </a>
			                        </div>

	                        	';

	                    echo '</div>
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
				                            <div class="spinner-border text-success" role="status">
				                                <span class="visually-hidden">Loading...</span>
				                            </div>
				                            <div class="mt-4">
				                                <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        	<p class="text-muted mb-0">We did not find any <code>'.$idEmpsearch.'</code> Employee in the List.</p>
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


	if($master_key === 'idModalEmployeeRemoveSave'){

		$me_id 		= $_POST['me_id'];
		$q_remove 	= "DELETE FROM masterfile_employee WHERE me_id='$me_id'";
		$r_remove 	= mysqli_query($mgcservice,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'idNewEmployeeSearchList'){

		$idNewEmployeeSearch 	= $_POST["idNewEmployeeSearch"];
		//old codes here per branch;
		// $q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, employmentstatus as emps, 
		// 			branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) and me.me_empwsID<>0 and 
		// 			me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and br.branch_id='$mc_branchID' 
		// 			and br.comp_id=com.comp_id and (me.FName LIKE '%".$idNewEmployeeSearch."%' or me.LName LIKE '%".$idNewEmployeeSearch."%' 
		// 			or me.CallSign LIKE '%".$idNewEmployeeSearch."%' or me.MName LIKE '%".$idNewEmployeeSearch."%') 
		// 			order by emps.emps_periodDate desc limit 0,15";

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) 
					and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idNewEmployeeSearch."%' or me.LName LIKE '%".$idNewEmployeeSearch."%' 
					or me.CallSign LIKE '%".$idNewEmployeeSearch."%' or me.MName LIKE '%".$idNewEmployeeSearch."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$Empid 		= $d_employee['EmpID'];
				$q_count 	= "SELECT COUNT(*) FROM masterfile_employee WHERE me_EmpID='$Empid'"; 
				$r_count 	= mysqli_query($mgcservice,$q_count) or die(mysql_error());
				$d_count 	= mysqli_fetch_row($r_count);

				if($d_count[0] == 0){

					$LName 			= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
					$FName 			= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
					$MName 			= htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
					$EmployeeName 	= $LName.', '.$FName.' '.$MName;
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
	                                <a href="#'.$Empid.'" 
	                                	id="idEmployee*+*+*'.
	                                	$Empid.'*+*+*'.
	                                	ucwords(strtolower($EmployeeName)).'" 
	                                	class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                		'.ucwords($EmployeeName).'
	                                	</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate"><i class="ri-settings-2-line align-bottom text-success"></i> '.
	                                	strtoupper($d_employee['mpos_particular']).'
	                                </div>
	                            </div>
	                        </div>
	                    </li>

					';

				}

			}
			

		}else{

			echo "0";

		}

	}


	if($master_key === 'idModalEmployeeConfirmationSave'){

		$me_id 		= $_POST["me_id"];
		$me_EmpID 	= $_POST["me_EmpID"];
		$me_EmpName = $_POST["me_EmpName"];
		$me_mecID 	= $_POST["me_mecID"];
		$me_target 	= $_POST["me_target"];
		$me_status 	= $_POST["me_status"];
		$me_serial 	= 'emp'.substr(uniqid(), 5, 8);
		$tq_serial 	= 'tq'.substr(uniqid(), 5, 8);

		if($me_id == 0){

			$q_memployee 	= "SELECT COUNT(*) FROM masterfile_employee WHERE me_EmpID='$me_EmpID'"; 
			$r_memployee 	= mysqli_query($mgcservice,$q_memployee) or die(mysql_error());
			$d_memployee 	= mysqli_fetch_row($r_memployee);

			if($d_memployee[0] == 0){

				$q_imemployee 	= "INSERT INTO masterfile_employee VALUES(null,'$me_serial','$me_EmpID','$me_EmpName','$me_mecID','$me_target',
								'$me_status','$me_createdBy','$me_createdAt','$me_modifiedBy','$me_modifiedAt')";
				$r_imemployee 	= mysqli_query($mgcservice,$q_imemployee) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

			$q_qoutacount 	= "SELECT COUNT(*) FROM transaction_quota WHERE tq_empID='$me_EmpID' and tq_month='$tq_month' and tq_year='$tq_year'"; 
			$r_qoutacount 	= mysqli_query($mgcservice,$q_qoutacount) or die(mysql_error());
			$d_qoutacount 	= mysqli_fetch_row($r_qoutacount);
			if($d_qoutacount[0] == 0){

				$q_imqouta 	= "INSERT INTO transaction_quota VALUES(null,'$tq_serial','$me_EmpID','$me_mecID','$tq_month','$tq_year','$me_target',
							'$me_createdBy','$me_createdAt','$me_modifiedBy','$me_modifiedAt')";
				$r_imqouta 	= mysqli_query($mgcservice,$q_imqouta) or die(mysql_error());

			}else{

				$q_umqouta  = "UPDATE transaction_quota SET tq_amount='$me_target', tq_mecID='$me_mecID', tq_modifiedBy='$me_modifiedBy', 
							tq_modifiedAt='$me_modifiedAt' WHERE tq_empID='$me_EmpID' and tq_month='$tq_month' and tq_year='$tq_year'";
				$r_umqouta 	= mysqli_query($mgcservice,$q_umqouta) or die(mysql_error());

			}

		}else{

			$q_umemployee  	= "UPDATE masterfile_employee SET me_mecID='$me_mecID', me_target='$me_target', me_status='$me_status', 
							me_modifiedBy='$me_modifiedBy', me_modifiedAt='$me_modifiedAt' WHERE me_id='$me_id'";
			$r_umemployee 	= mysqli_query($mgcservice,$q_umemployee) or die(mysql_error());
			
			$q_qoutacount 	= "SELECT COUNT(*) FROM transaction_quota WHERE tq_empID='$me_EmpID' and tq_month='$tq_month' and tq_year='$tq_year'"; 
			$r_qoutacount 	= mysqli_query($mgcservice,$q_qoutacount) or die(mysql_error());
			$d_qoutacount 	= mysqli_fetch_row($r_qoutacount);
			if($d_qoutacount[0] == 0){

				$q_imqouta 	= "INSERT INTO transaction_quota VALUES(null,'$tq_serial','$me_EmpID','$me_mecID','$tq_month','$tq_year','$me_target',
							'$me_createdBy','$me_createdAt','$me_modifiedBy','$me_modifiedAt')";
				$r_imqouta 	= mysqli_query($mgcservice,$q_imqouta) or die(mysql_error());

			}else{

				$q_umqouta  = "UPDATE transaction_quota SET tq_amount='$me_target', tq_mecID='$me_mecID', tq_modifiedBy='$me_modifiedBy', 
							tq_modifiedAt='$me_modifiedAt' WHERE tq_empID='$me_EmpID' and tq_month='$tq_month' and tq_year='$tq_year'";
				$r_umqouta 	= mysqli_query($mgcservice,$q_umqouta) or die(mysql_error());

			}

			echo "altered";

		}
	}



	include("conn_close.php");
	
 ?>