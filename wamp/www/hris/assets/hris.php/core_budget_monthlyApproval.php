<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$configCategory = $_SESSION['config_category'];
	$bmh_createdBy 	= $_SESSION['hris_EmpID'];
	$bmh_createdAt 	= date('Y/m/d H:i:s');
	$bmh_modifiedBy = $_SESSION['hris_EmpID'];
	$bmh_modifiedAt	= date('Y/m/d H:i:s');
	$bmh_compID 	= $_SESSION['company_id'];
	$bmh_branchID 	= $_SESSION['branch_id'];
	$bmh_depID 		= $_SESSION['hris_departmentID'];
	$bmh_position 	= $_SESSION['hris_position'];

	if($master_key === 'idmonthlybudgetdetails'){

		$bmh_month 		= date('m') + 1;
		if($bmh_month == 13){
			$bmh_year 	= date('Y') + 1;
			$bmh_month 	= "01";
		}else{
			$bmh_year 	= date('Y');
		}

		echo strtoupper(date('F', mktime(0, 0, 0, $bmh_month, 10))).', '.$bmh_year;

	}

	if($master_key === 'idmonthlybudgetlist'){

		date_default_timezone_set("Asia/Manila");
		$bmh_month 		= date('m') + 1;
		if($bmh_month == 13){
			$bmh_year 	= date('Y') + 1;
			$bmh_month 	= "01";
		}else{
			$bmh_year 	= date('Y');
		}

		$bmh_compID = $_POST["bmh_compID"];

		$q_counter 	= "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and bmh_compID='$bmh_compID' 
					order by bmh_createdAt desc, bmh_status asc"; 
		$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "225";
		}else if($counter <= 10){
			$height = $counter * 59.1;
		}else{
			$height = "591";
		}
		
		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and bmh_compID='$bmh_compID' 
							order by bmh_createdAt desc, bmh_status asc";
			$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
			$d_bmonthheader	= mysqli_num_rows($r_bmonthheader);
			if($d_bmonthheader > 0 ){
				while($d_bmonthheader = mysqli_fetch_assoc($r_bmonthheader)) {

					$bmh_id 		= $d_bmonthheader['bmh_id'];
					$bmh_compID 	= $d_bmonthheader['bmh_compID'];
					$bmh_branchID 	= $d_bmonthheader['bmh_branchID'];
					$bmh_depID 		= $d_bmonthheader['bmh_depID'];
					$bmh_position 	= $d_bmonthheader['bmh_position'];
					$bmh_status 	= $d_bmonthheader['bmh_status'];
					$bmh_month 		= date('F', mktime(0, 0, 0, $d_bmonthheader['bmh_month'], 10)); 
					$bmh_year 		= $d_bmonthheader['bmh_year'];
					$getFirstDay 	= date('Y-m-d', strtotime($bmh_year.'-'.$d_bmonthheader['bmh_month'].'-01'));
					$getLastDay 	= date("Y-m-t");
					$bmh_createdBy 	= $d_bmonthheader['bmh_createdBy'];
					$bmh_approvedBy = $d_bmonthheader['bmh_approvedBy'];
					$employeeName 	= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					$q_lbtotal 	= "SELECT SUM(bma_quantity*bma_unitprice) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and bma_status='approved'"; 
					$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
					$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$bmh_createdBy'";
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

					$q_company 	= "SELECT * FROM company WHERE comp_id='$bmh_compID'";
					$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
					$d_company 	= mysqli_num_rows($r_company);
					if($d_company > 0 ){
						while($d_company = mysqli_fetch_assoc($r_company)) {
							$companyName = $d_company['comp_name'];
						}
					}else{
						$companyName = "Unknown";
					}

					$q_branch 	= "SELECT * FROM branch WHERE branch_id='$bmh_branchID'";
					$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
					$d_branch 	= mysqli_num_rows($r_branch);
					if($d_branch > 0 ){
						while($d_branch = mysqli_fetch_assoc($r_branch)) {
							$branchName = $d_branch['branch_name'];
						}
					}else{
						$branchName = "Unknown";
					}

					$q_department 	= "SELECT * FROM masterfile_department WHERE mdep_id='$bmh_depID'";
					$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
					$d_department 	= mysqli_num_rows($r_department);
					if($d_department > 0 ){
						while($d_department = mysqli_fetch_assoc($r_department)) {
							$departmentName = $d_department['mdep_particular'];
						}
					}else{
						$departmentName = "Unknown";
					}

					if($bmh_status === "pending"){
						$textcolor = "warning";
					}else if($bmh_status === "approved"){
						$textcolor = "primary";
					}else if($bmh_status === "posted"){
						$textcolor = "success";
					}else{
						$textcolor = "secondary";
					}

					echo '
					
						<li class="list-group-item list-group-item-'.$textcolor.'">
	                        <div class="d-flex align-items-center">
	                        	<div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.ucwords($bmh_month).''.$bmh_year.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0"> '.strtoupper($employeeName).' ('.strtoupper($bmh_status).')</p>
                                	</a>
                                	<div class="text-dark fs-xs text-truncate">
										'.$companyName.', '.$branchName.', '.$departmentName.'
									</div>
								</div>';

								if($bmh_status === "posted"){

									echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Unposted">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="unPosted*+*+*'.
				                            	$bmh_id.'*+*+*'.
					                            $bmh_month.'*+*+*'.
					                            $bmh_year.'*+*+*'.
					                            $branchName.'*+*+*'.
					                            $companyName.'*+*+*'.
					                            $departmentName.'*+*+*'.
					                            $bmh_status.'*+*+*'.
					                            $d_bmonthheader['bmh_month'].'*+*+*'.
					                            $employeeName.'*+*+*'.
					                            $bmh_position.'*+*+*'.
					                            $bmh_approvedBy.'*+*+*'.
					                            $d_lbtotal[0].'">
				                            	<i class="ri-reply-line text-primary align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';


								}else{

									echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="For Approval">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="addDetails*+*+*'.
				                            	$bmh_id.'*+*+*'.
					                            $bmh_month.'*+*+*'.
					                            $bmh_year.'*+*+*'.
					                            $branchName.'*+*+*'.
					                            $companyName.'*+*+*'.
					                            $departmentName.'*+*+*'.
					                            $bmh_status.'*+*+*'.
					                            $d_bmonthheader['bmh_month'].'*+*+*'.
					                            $employeeName.'*+*+*'.
					                            $bmh_position.'*+*+*'.
					                            $bmh_approvedBy.'*+*+*'.
					                            $d_lbtotal[0].'">
				                            	<i class="ri-stack-line text-success align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';

								}

								echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="printDetails*+*+*'.
			                            	$bmh_id.'*+*+*'.
				                            $bmh_month.'*+*+*'.
				                            $bmh_year.'*+*+*'.
				                            $branchName.'*+*+*'.
				                            $companyName.'*+*+*'.
				                            $departmentName.'*+*+*'.
				                            $bmh_status.'*+*+*'.
				                            $d_bmonthheader['bmh_month'].'*+*+*'.
				                            $employeeName.'*+*+*'.
				                            $bmh_position.'*+*+*'.
				                            $bmh_approvedBy.'*+*+*'.
					                        $d_lbtotal[0].'">
			                            	<i class="ri-printer-line text-'.$textcolor.' align-bottom me-1"></i>
			                            </a>
			                        </div>

		                    	';

	                        echo'</div>
	                    </li>

					';
					
				}

			}else{

				echo '
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any budget allocation in the List.</p>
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


	if($master_key === 'idmonthlybudgetlistaddDetails'){

		$_SESSION['approvalbmh_id'] 		= $_POST["bmh_id"];
		$_SESSION['approvalbmh_monthName'] 	= $_POST["bmh_monthName"];
		$_SESSION['approvalbmh_year'] 		= $_POST["bmh_year"];
		$_SESSION['approvalbmh_branchID'] 	= $_POST["bmh_branchID"];
		$_SESSION['approvalbmh_compID'] 	= $_POST["bmh_compID"];
		$_SESSION['approvalbmh_depID'] 		= $_POST["bmh_depID"];
		$_SESSION['approvalbmh_status'] 	= $_POST["bmh_status"];
		$_SESSION['approvalbmh_monthNum'] 	= $_POST["bmh_monthNum"];
		$_SESSION['approvalbmh_createdBy'] 	= $_POST["bmh_createdBy"];
		$_SESSION['approvalbmh_position'] 	= $_POST["bmh_position"];
		$_SESSION['approvalbmh_approvedBy'] = $_POST["bmh_approvedBy"];
		// $_SESSION['bmhpostchecker'] = "approval";
		
	}

	if($master_key === 'idmonthlybudgetlistprintDetails'){

		$_SESSION['printbmh_id'] 		= $_POST["bmh_id"];
		$_SESSION['printbmh_monthName'] = $_POST["bmh_monthName"];
		$_SESSION['printbmh_year'] 		= $_POST["bmh_year"];
		$_SESSION['printbmh_branchID'] 	= $_POST["bmh_branchID"];
		$_SESSION['printbmh_compID'] 	= $_POST["bmh_compID"];
		$_SESSION['printbmh_depID'] 	= $_POST["bmh_depID"];
		$_SESSION['printbmh_status'] 	= $_POST["bmh_status"];
		$_SESSION['printbmh_monthNum'] 	= $_POST["bmh_monthNum"];
		$_SESSION['printbmh_createdBy'] = $_POST["bmh_createdBy"];
		$_SESSION['printbmh_position'] 	= $_POST["bmh_position"];
		$_SESSION['printbmhapprovedBy'] = $_POST["bmh_approvedBy"];
		
	}

	if($master_key === 'modalbudgetunpostedEvent'){

		$bmh_id = $_POST["bmh_id"]; 
		$q_bmonthheader = "UPDATE budget_monthheader SET bmh_status='approved', bmh_approvedBy='$bmh_modifiedBy', bmh_approvedAt='$bmh_modifiedAt' 
						WHERE bmh_id='$bmh_id'";
		$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		echo "altered";

		// $_SESSION['bmhpostchecker'] = "posted";

	}












	




































	


	



	include("conn_close.php");
	
 ?>