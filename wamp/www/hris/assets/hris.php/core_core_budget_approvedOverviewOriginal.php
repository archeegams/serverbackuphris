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

	if($master_key === 'listofmasterfileapprovedbudgetallocation'){

		date_default_timezone_set("Asia/Manila");
		// $bmh_month 		= date('m') + 1;
		// if($bmh_month == 13){
		// 	$bmh_year 	= date('Y') + 1;
		// 	$bmh_month 	= "01";
		// }else{
		// 	$bmh_year 	= date('Y');
		// }

		
		$compName 	= $_POST["companyName"];
		$bmh_compID = $_POST["bmh_compID"];
		$bmh_month 	= $_POST["bmh_month"];
		$bmh_year 	= $_POST["bmh_year"];
		$totalalloc = 0;
		$tapending 	= 0;

		$q_counter 	= "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and bmh_compID='$bmh_compID' 
					and bmh_status NOT IN ('pending','cancelled') order by bmh_status asc, bmh_createdAt desc"; 
		$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "280";
		}else if($counter <= 10){
			$height = $counter * 59.1;
		}else{
			$height = "591";
		}
		
		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';
			$bmh_createdAt 	= date('F d, Y');
			$q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and bmh_compID='$bmh_compID' 
							and bmh_status NOT IN ('pending','cancelled') order by bmh_status asc, bmh_createdAt desc"; 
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
					$bmh_createdAt 	= date('F d, Y', strtotime($d_bmonthheader['bmh_createdAt']));
					$bmh_approvedBy = $d_bmonthheader['bmh_approvedBy'];
					$employeeName 	= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					$q_lbtotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' 
								and bma_status='approved'"; 
					$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
					$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);
					$totalalloc = $totalalloc + round($d_lbtotal[0],2);

					$q_tatotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' 
								and bma_status='pending'"; 
					$r_tatotal 	= mysqli_query($confinance,$q_tatotal) or die(mysql_error());
					$d_tatotal 	= mysqli_fetch_row($r_tatotal);
					$tapending 	= $tapending + round($d_tatotal[0],2);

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
					}else if($bmh_status === "alteration"){
						$textcolor = "warning";
					}else if($bmh_status === "published" || $bmh_status === "posted"){
						$textcolor = "primary";
					}else if($bmh_status === "approved"){
						$textcolor = "success";
					}else if($bmh_status === "disapproved"){
						$textcolor = "danger";
					}else{
						$textcolor = "secondary";
					}

					$getmonthEndDate 	= date('Y-m-t', strtotime(date('Y').'-'.date('m').'-01'));
					$getselectedDate 	= date('Y-m-d', strtotime($bmh_year.'-'.$bmh_month.'-01'));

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
	                                	<p class="fw-medium text-truncate mb-0"> '.strtoupper($employeeName).'</p>
                                	</a>
                                	<div class="text-dark fs-xs text-truncate">
										'.$companyName.', '.$branchName.', '.$departmentName.'
									</div>
								</div>';

								if($configCategory === "superadministrator" || $configCategory === "boardofdirector"){


									if($getselectedDate > $getmonthEndDate){

										if($bmh_status === "approved"){

											echo '

					                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Unposted '.$departmentName.' Budget">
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
							                            $d_lbtotal[0].'*+*+*'.
								                        $bmh_createdAt.'">
						                            	<i class="ri-share-forward-line text-primary align-bottom"></i>
						                            </a>
						                        </div>

					                    	';

					                    	echo '

					                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$departmentName.', '.$bmh_month.' Budget Allocation">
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
								                        $d_lbtotal[0].'*+*+*'.
								                        $bmh_createdAt.'">
								                        <b class="text-dark">'.number_format($d_lbtotal[0],2).'</b>
						                            </a>
						                        </div>

					                    	';

											echo '

					                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Printable '.$departmentName.', '.$bmh_month.' Budget Allocation">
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
								                        $d_lbtotal[0].'*+*+*'.
								                        $bmh_createdAt.'">
						                            	<i class="ri-printer-line text-'.$textcolor.' align-bottom"></i>
						                            </a>
						                        </div>

					                    	';


										}else if($bmh_status === "posted" || $bmh_status === "published" || $bmh_status === "alteration"){

											// if($tapending == 0){
											// 	$tapending = $d_lbtotal[0];
											// }

											echo '

					                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="For Approval '.$departmentName.', '.$bmh_month.' Budget">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            	id="forapproval*+*+*'.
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
							                            $tapending.'*+*+*'.
								                        $bmh_createdAt.'">
							                            <b class="text-dark me-2">'.number_format($d_tatotal[0],2).'</b>
						                            	<i class="ri-funds-line text-success align-bottom"></i>
						                            </a>
						                        </div>

					                    	';

										}

									}else{

										echo '

				                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$departmentName.', '.$bmh_month.' Budget Allocation">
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
							                        $d_lbtotal[0].'*+*+*'.
							                        $bmh_createdAt.'">
							                        <b class="text-dark me-1">'.number_format($d_lbtotal[0],2).'</b>
					                            	<i class="ri-printer-line text-'.$textcolor.' align-bottom me-1"></i>
					                            </a>
					                        </div>

				                    	';

									}

								}else{

									echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$departmentName.', '.$bmh_month.' Budget Allocation">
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
						                        $d_lbtotal[0].'*+*+*'.
						                        $bmh_createdAt.'">
						                        <b class="text-dark me-1">'.number_format($d_lbtotal[0],2).'</b>
				                            	<i class="ri-printer-line text-'.$textcolor.' align-bottom me-1"></i>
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
					<li class="list-group-item border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body text-center p-5">
                                    <div class="spinner-border text-success" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <div class="mt-4">
                                        <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                        <p class="text-muted mb-0">We did not find any budget allocation under <b class="text-dark">'.$compName.', '.
                                    	date('F', mktime(0, 0, 0, $bmh_month, 10)).', '.$bmh_year.'</b></p>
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

        echo '#*#*#'.number_format($totalalloc,2);

	}


	if($master_key === 'listofmasterfileapprovedbudgetallocationapprovalDetails'){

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
		echo "successapproved";
		
	}

	if($master_key === 'listofmasterfileapprovedbudgetallocationprintDetails'){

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
		$_SESSION['printbudgetcreated'] = $_POST["budgetcreated"];
		echo "successprintable";
		
	}

	if($master_key === 'modalbudgetunpostedEvent'){

		$bmh_id = $_POST["bmh_id"]; 
		$q_bmonthheader = "UPDATE budget_monthheader SET bmh_status='posted', bmh_approvedBy='$bmh_modifiedBy', bmh_approvedAt='$bmh_modifiedAt' 
						WHERE bmh_id='$bmh_id'";
		$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		echo "altered";

		// $_SESSION['bmhpostchecker'] = "posted";

	}












	




































	


	



	include("conn_close.php");
	
 ?>