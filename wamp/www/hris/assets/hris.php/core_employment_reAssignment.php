<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$config_category 	= $_SESSION['config_category'];
	$empra_createdBy 	= $_SESSION['hris_EmpID'];
	$empra_createdAt	= date('Y/m/d H:i:s');
	$empra_modifiedBy 	= $_SESSION['hris_EmpID'];
	$empra_modifiedAt	= date('Y/m/d H:i:s');
	// $sessioncompanyID 	= $_SESSION['company_id'];

	if($master_key === 'showlistofmasterfilereassignment'){

		$idSearchReAssignment 	= $_POST["idSearchReAssignment"];

		if($config_area === "mgc"){

			$q_reassignment = "SELECT * FROM employmentreassignment WHERE (empra_localserial LIKE '%".$idSearchReAssignment."%' 
							or empra_serial LIKE '%".$idSearchReAssignment."%') order by empra_id desc limit 0,6";
		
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

			$q_reassignment = "SELECT * FROM employmentreassignment WHERE empra_compID in ('$selected_id') and 
							(empra_localserial LIKE '%".$idSearchReAssignment."%' or empra_serial LIKE '%".$idSearchReAssignment."%') 
							order by empra_id desc limit 0,6";
		}

		$r_reassignment = mysqli_query($conhris,$q_reassignment) or die(mysql_error());
		$d_reassignment	= mysqli_num_rows($r_reassignment);
		if($d_reassignment > 0 ){
			while($d_reassignment = mysqli_fetch_assoc($r_reassignment)) {

				$empra_id 			= $d_reassignment['empra_id'];
				$empra_serial 		= $d_reassignment['empra_serial'];
				$empra_localserial 	= $d_reassignment['empra_localserial'];
				$empra_recipient 	= $d_reassignment['empra_recipient'];
				$empra_subject 		= $d_reassignment['empra_subject'];
				$empra_periodDate 	= date('d M, Y', strtotime($d_reassignment['empra_periodDate']));

				$empra_preparedBy 	= $d_reassignment['empra_preparedBy'];
				$empra_notedBy 		= $d_reassignment['empra_notedBy'];
				$empra_createdBy 	= $d_reassignment['empra_createdBy'];
				$empra_modifiedAt 	= date('M d, Y h:iA', strtotime($d_reassignment['empra_modifiedAt']));

				$q_rcount = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_empraID='$empra_id'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

				echo '

					<div class="col-lg-4 col-sm-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title mb-0"><i class="ri-article-line align-middle me-1 lh-1"></i> '.strtoupper($empra_serial).'</h6>
                            </div>
                            <div class="card-body">
                            	<p class="card-text mb-1">
                            		HRD# '.strtoupper($empra_localserial).'</br>
                            		Memo Date : '.strtoupper(date('M d, Y', strtotime($d_reassignment['empra_periodDate']))).'</br>
                            		Date Modified : '.strtoupper($empra_modifiedAt).'
                            	</p>
                                <p class="text-dark mb-0">Recipient : '.$empra_recipient.' </p>
                            </div>
                            <div class="card-footer">

                            	<div class="d-flex">

                            		<div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-group">
                                            	';

	                                            $q_raEmployee 	= "SELECT * FROM employmentdesignation WHERE empd_empraID='$empra_id' 
	                                            				order by empd_effectiveDate desc";
												$r_raEmployee 	= mysqli_query($conhris,$q_raEmployee) or die(mysql_error());
												$d_raEmployee	= mysqli_num_rows($r_raEmployee);
												if($d_raEmployee > 0 ){
													while($d_raEmployee = mysqli_fetch_assoc($r_raEmployee)) {
														$empd_appID 	= $d_raEmployee['empd_appID'];

														$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_appID'";
														$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
														$d_employee	= mysqli_num_rows($r_employee);
														if($d_employee > 0 ){
															while($d_employee = mysqli_fetch_assoc($r_employee)) {

																$lastname 	= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
																$firstname 	= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
																$middlename = htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
																if($middlename === ""){
																	$employeeName = $firstname.' '.$lastname;
																}else{
																	$employeeName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
																}
																$employeeName 	= str_replace("-", " - ", $employeeName);
																$employeeName 	= str_replace(" - ", "-", $employeeName);
																$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
																if (@getimagesize($src)) {
																	$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
																}else{
																	$imagesource = "../../motormate_hrms/dist/img/temp.png";
																}

																echo '
																	<a href="#!" class="avatar-group-item">
					                                                    <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.
					                                                    	$employeeName.'">
					                                                        <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
					                                                    </div>
					                                                </a>
																';

															}
														}else{

															$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
															echo '
																<a href="#!" class="avatar-group-item">
				                                                    <div class="avatar-xxs" data-bs-toggle="tooltip" data-bs-placement="top" title="Unknown">
				                                                        <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
				                                                    </div>
				                                                </a>

															';

														}
													}
												}
                                                
                                            echo '
                                            </div>
                                        </div>
                                    </div>

                                    ';

                                    if($config_category === "superadministrator" || $config_category === "hrmanager"){
                                    	if($d_rcount[0] == 0){
                                    		echo '
		                                    	<div class="flex-shrink-0 hstack">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Insert/Alter Employee">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="insertEmployee*+*+*'.
						                            		$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-add-circle-line text-success align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="editReassignment*+*+*'.
							                            	$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="removeReassignment*+*+*'.
							                            	$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
							                            </a>
							                        </div>
			                                    </div>
		                                    ';

                                    	}else{
                                    		echo '
		                                    	<div class="flex-shrink-0 hstack">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Insert/Alter Employee">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="insertEmployee*+*+*'.
							                            	$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-add-circle-line text-success align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Printable">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="printEmployee*+*+*'.
							                            	$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-printer-line text-success align-bottom me-1"></i>
							                            </a>
							                        </div>
			                                    </div>
		                                    ';
                                    	}

	                                }else if($empra_createdBy === $hris_EmpID){
	                                	if($d_rcount[0] == 0){
	                                		echo '
		                                    	<div class="flex-shrink-0 hstack">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Insert/Alter Employee">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="insertEmployee*+*+*'.
						                            		$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-add-circle-line text-success align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="editReassignment*+*+*'.
							                            	$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="removeReassignment*+*+*'.
							                            	$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
							                            </a>
							                        </div>
			                                    </div>
		                                    ';

	                                	}else{
	                                		echo '
		                                    	<div class="flex-shrink-0 hstack">
			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Insert/Alter Employee">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="insertEmployee*+*+*'.
						                            		$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-add-circle-line text-success align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="editReassignment*+*+*'.
							                            	$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
							                            </a>
							                        </div>
							                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Printable">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="printEmployee*+*+*'.
							                            	$empra_id.'*+*+*'.
						                            		$d_rcount[0].'*+*+*'.
						                            		$empra_localserial.'*+*+*'.
						                            		$empra_localserial.'">
							                            	<i class="ri-printer-line text-success align-bottom me-1"></i>
							                            </a>
							                        </div>
			                                    </div>
		                                    ';
	                                	}

                                    }else{
                                    	echo '
	                                    	<div class="flex-shrink-0 hstack">
						                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Printable">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            	id="printEmployee*+*+*'.
						                            	$empra_id.'*+*+*'.
						                            	$d_rcount[0].'*+*+*'.
					                            		$empra_localserial.'*+*+*'.
					                            		$empra_localserial.'">
						                            	<i class="ri-printer-line text-success align-bottom me-1"></i>
						                            </a>
						                        </div>
		                                    </div>
	                                    ';
                                    }

                            	echo '
                            	</div>
                            </div>
                        </div>
                    </div>
				';
			}
			
		}else{
			
			echo '

				<div>
                    <div class="card rounded-0 border border-dashed">
                        <div class="card rounded-0 border-0 shadow-none mb-0">
                            <div class="card-body">
                                <div class="text-center py-5">
                                    <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                    <h5 class="mt-2">" Uh oh, No Re-Assignment Found "</h5>
                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$idSearchReAssignment.'</b>.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}

	if($master_key === 'empra_serial'){

		echo strtoupper('ra'.substr(uniqid(), 5, 8));

	}


	if($master_key === 'modalmasterfilereassignmentconfirmationSave'){

		$empra_localserial 	= trim($_POST["empra_localserial"]);
		$empra_id 			= $_POST["empra_id"];
		$empra_preparedBy 	= $_POST["empra_preparedBy"];
		$empra_serial 		= $_POST["empra_serial"];
		$empra_periodDate 	= date('Y-m-d', strtotime($_POST["empra_periodDate"]));
		$empra_notedBy 		= $_POST["empra_notedBy"];
		$empra_compID 		= $_POST["empra_compID"];

		if($empra_id == 0){

			$q_arCount 	= "SELECT COUNT(*) FROM employmentreassignment WHERE empra_localserial='$empra_localserial'"; 
			$r_arCount 	= mysqli_query($conhris,$q_arCount) or die(mysql_error());
			$d_arCount 	= mysqli_fetch_row($r_arCount);

			if($d_arCount[0] == 0){

				$q_reAssignment = "INSERT INTO employmentreassignment VALUES(null,'$empra_serial','$empra_compID','$empra_localserial',
								'All Concerned Personnel','Re-Assignment / Tour of Duty','$empra_periodDate','$empra_preparedBy',
								'$empra_notedBy','$empra_createdBy','$empra_createdAt','$empra_modifiedBy','$empra_modifiedAt')";
				$r_reAssignment = mysqli_query($conhris,$q_reAssignment) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_reAssignment = "UPDATE employmentreassignment SET empra_localserial='$empra_localserial', 
							empra_periodDate='$empra_periodDate', empra_preparedBy='$empra_preparedBy', 
							empra_notedBy='$empra_notedBy', empra_modifiedBy='$empra_modifiedBy', 
							empra_modifiedAt='$empra_modifiedAt' 
							WHERE empra_id='$empra_id'";
			$r_reAssignment = mysqli_query($conhris,$q_reAssignment) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'getpreparedBy'){

		$empPreparedBy 		= 0;
		$idSearchPreparedBy = $_POST["idSearchPreparedBy"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id 
					and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchPreparedBy."%' 
					or me.LName LIKE '%".$idSearchPreparedBy."%' or me.CallSign LIKE 
					'%".$idSearchPreparedBy."%' or me.MName LIKE '%".$idSearchPreparedBy."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 		= $d_employee['EmpID'];
				$lastname 	= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$firstname 	= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$middlename = htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				if($middlename === ""){
					$employeeName = $firstname.' '.$lastname;
				}else{
					$employeeName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
				}
				$employeeName 	= str_replace("-", " - ", $employeeName);
			    $employeeName 	= str_replace(" - ", "-", $employeeName);

				$empWStatusID 	= $d_employee['me_empwsID'];
				$posParticular 	= $d_employee['mpos_particular'];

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


				$empPreparedBy = $empPreparedBy + 1;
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
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($employeeName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.strtoupper($employeeName).'</p></a>
                                <div class="text-muted fs-xs text-truncate">'.strtoupper($posParticular).'</div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$empPreparedBy = 0;
			echo $empPreparedBy;
		}

	}


	if($master_key === 'getnotedBy'){

		$empNotedBy 		= 0;
		$idSearchNotedBy	= $_POST["idSearchNotedBy"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id 
					and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchNotedBy."%' 
					or me.LName LIKE '%".$idSearchNotedBy."%' or me.CallSign LIKE 
					'%".$idSearchNotedBy."%' or me.MName LIKE '%".$idSearchNotedBy."%') 
					order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 		= $d_employee['EmpID'];
				$lastname 	= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$firstname 	= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$middlename = htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				if($middlename === ""){
					$employeeName = $firstname.' '.$lastname;
				}else{
					$employeeName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
				}
				$employeeName 	= str_replace("-", " - ", $employeeName);
				$employeeName 	= str_replace(" - ", "-", $employeeName);

				$empWStatusID 	= $d_employee['me_empwsID'];
				$posParticular 	= $d_employee['mpos_particular'];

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


				$empNotedBy = $empNotedBy + 1;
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
                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($employeeName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.strtoupper($employeeName).'</p></a>
                                <div class="text-muted fs-xs text-truncate">'.strtoupper($posParticular).'</div>
                            </div>
                        </div>
                    </li>

				';
				

			}
			

		}else{
			$empNotedBy = 0;
			echo $empNotedBy;
		}

	}


	if($master_key === 'modalmasterfilereassignmentremoveSave'){

		$empra_id 	= $_POST["empra_id"];
		$q_remove 	= "DELETE FROM employmentreassignment WHERE empra_id='$empra_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	if($master_key === 'editReassignment'){

		$empra_id 		= $_POST["idReAssignID"];
		
		$q_reassignment = "SELECT * FROM employmentreassignment WHERE empra_id='$empra_id'";
		$r_reassignment = mysqli_query($conhris,$q_reassignment) or die(mysql_error());
		$d_reassignment	= mysqli_num_rows($r_reassignment);
		if($d_reassignment > 0 ){
			while($d_reassignment = mysqli_fetch_assoc($r_reassignment)) {

				$empra_id 			= $d_reassignment['empra_id'];
				$empra_serial 		= $d_reassignment['empra_serial'];
				$empra_localserial 	= $d_reassignment['empra_localserial'];
				$empra_recipient 	= $d_reassignment['empra_recipient'];
				$empra_subject 		= $d_reassignment['empra_subject'];
				$empra_periodDate 	= date('d M, Y', strtotime($d_reassignment['empra_periodDate']));

				$empra_preparedBy 	= $d_reassignment['empra_preparedBy'];
				$empra_notedBy 		= $d_reassignment['empra_notedBy'];
				$empra_createdBy 	= $d_reassignment['empra_createdBy'];
				$empra_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_reassignment['empra_modifiedAt']));

				if($empra_preparedBy == 0){
					$preparedByName = "";
				}else{
					$q_prepareBy = "SELECT * FROM masterfile_employee WHERE EmpID='$empra_preparedBy'";
					$r_prepareBy = mysqli_query($conhris,$q_prepareBy) or die(mysql_error());
					$d_prepareBy = mysqli_num_rows($r_prepareBy);
					if($d_prepareBy > 0 ){
						while($d_prepareBy = mysqli_fetch_assoc($r_prepareBy)) {
							$lastname 	= htmlspecialchars_decode($d_prepareBy['LName'], ENT_QUOTES);
							$firstname 	= htmlspecialchars_decode($d_prepareBy['FName'], ENT_QUOTES);
							$middlename = htmlspecialchars_decode($d_prepareBy['MName'], ENT_QUOTES);
							if($middlename === ""){
								$employeeName = $firstname.' '.$lastname;
							}else{
								$employeeName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
							}
							$employeeName 	= str_replace("-", " - ", $employeeName);
							$preparedByName = str_replace(" - ", "-", $employeeName);
						}
					}else{
						$preparedByName = "";
					}
				}


				if($empra_notedBy == 0){
					$notedName = "";
				}else{
					$q_notedBy = "SELECT * FROM masterfile_employee WHERE EmpID='$empra_notedBy'";
					$r_notedBy = mysqli_query($conhris,$q_notedBy) or die(mysql_error());
					$d_notedBy = mysqli_num_rows($r_notedBy);
					if($d_notedBy > 0 ){
						while($d_notedBy = mysqli_fetch_assoc($r_notedBy)) {
							$lastname 	= htmlspecialchars_decode($d_notedBy['LName'], ENT_QUOTES);
							$firstname 	= htmlspecialchars_decode($d_notedBy['FName'], ENT_QUOTES);
							$middlename = htmlspecialchars_decode($d_notedBy['MName'], ENT_QUOTES);
							if($middlename === ""){
								$employeeName = $firstname.' '.$lastname;
							}else{
								$employeeName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
							}
							$employeeName 	= str_replace("-", " - ", $employeeName);
							$notedName 		= str_replace(" - ", "-", $employeeName);

						}
					}else{
						$notedName = "";
					}
				}
					

				echo $empra_id.'*+*+*'.
					$empra_periodDate.'*+*+*'.
					$empra_serial.'*+*+*'.
					$empra_localserial.'*+*+*'.
					$empra_preparedBy.'*+*+*'.
					strtoupper($preparedByName).'*+*+*'.
					$empra_notedBy.'*+*+*'.
					strtoupper($notedName);
			}
		}

	}


	if($master_key === 'insertEmployee'){

		$idReAssignID 						= $_POST["idReAssignID"];
		$idReLocalSerial 					= $_POST["idReLocalSerial"];
		$_SESSION['reAssignmentempra_id'] 	= $idReAssignID;
		$_SESSION['idReLocalSerial'] 		= $idReLocalSerial;

	}


	if($master_key === 'printEmployee'){

		$idReAssignID 						= $_POST["idReAssignID"];
		$_SESSION['reAssignmentempra_id'] 	= $idReAssignID;

	}


	include("conn_close.php");
	
 ?>