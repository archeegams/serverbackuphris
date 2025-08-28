<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y-m-d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$configCategory = $_SESSION['config_category'];
	$bmh_createdBy 	= $_SESSION['hris_EmpID'];
	$bmh_createdAt 	= date('Y-m-d H:i:s');
	$bmh_modifiedBy = $_SESSION['hris_EmpID'];
	$bmh_modifiedAt	= date('Y-m-d H:i:s');
	$bmh_compID 	= $_SESSION['company_id'];
	$bmh_branchID 	= $_SESSION['branch_id'];
	$bmh_depID 		= $_SESSION['hris_departmentID'];
	$bmh_position 	= $_SESSION['hris_position'];

	if($master_key === 'idmonthlybudgetlist'){

		date_default_timezone_set("Asia/Manila");
		$idYearNum 		= $_POST['idYearNum'];
		$d_bmhSumBDPD 	= 0;
		$totalalloc 	= 0;

		if($configCategory === "branchhead"){

			$q_counter 	= "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_year='$idYearNum' and bmh_compID='$bmh_compID' and 
						bmh_branchID='$bmh_branchID' and bmh_configcategory='$configCategory' order by bmh_createdAt desc"; 
			$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
			$d_counter 	= mysqli_fetch_row($r_counter);
			$counter 	= $d_counter[0];

		}else if($configCategory === "departmenthead" || $configCategory === "budgetandassethead" || $configCategory === "superadministrator" 
			|| $configCategory === "internalaudithead" || $configCategory === "internalaccountinghead" || $configCategory === "hrmanager" 
				|| $configCategory === "hrmanagerpmo"){

			$q_counter 	= "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_year='$idYearNum' and bmh_compID='$bmh_compID' and 
						bmh_branchID='$bmh_branchID' and bmh_configcategory='$configCategory' and bmh_depID='$bmh_depID' 
						order by bmh_createdAt desc"; 
			$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
			$d_counter 	= mysqli_fetch_row($r_counter);
			$counter 	= $d_counter[0];

		}else{

			$q_counter 	= "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_year='$idYearNum' and bmh_compID='$bmh_compID' and 
						bmh_branchID='$bmh_branchID' and bmh_configcategory='$configCategory' and bmh_depID='$bmh_depID' and 
						bmh_modifiedBy='$bmh_modifiedBy' order by bmh_createdAt desc"; 
			$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
			$d_counter 	= mysqli_fetch_row($r_counter);
			$counter 	= $d_counter[0];

		}
			
		if($counter == 0){
			$height = "260";
		}else if($counter <= 4){
			$height = $counter * 125;
		}else{
			$height = "560";
		}
		
		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
		';

			$bmh_createdAt 	= date('F d, Y');

			if($configCategory === "branchhead"){

				$q_vwmbudget 	= "SELECT * FROM budget_monthheader WHERE bmh_year='$idYearNum' and bmh_compID='$bmh_compID' and 
								bmh_branchID='$bmh_branchID' and bmh_configcategory='$configCategory' order by bmh_createdAt desc";

			}else if($configCategory === "departmenthead" || $configCategory === "budgetandassethead" || $configCategory === "superadministrator" 
				|| $configCategory === "internalaudithead" || $configCategory === "internalaccountinghead" || $configCategory === "hrmanager" 
					|| $configCategory === "hrmanagerpmo"){

				$q_vwmbudget 	= "SELECT * FROM budget_monthheader WHERE bmh_year='$idYearNum' and bmh_compID='$bmh_compID' and 
								bmh_branchID='$bmh_branchID' and bmh_configcategory='$configCategory' and bmh_depID='$bmh_depID' 
								order by bmh_createdAt desc";

			}else{

				$q_vwmbudget 	= "SELECT * FROM budget_monthheader WHERE bmh_year='$idYearNum' and bmh_compID='$bmh_compID' and 
								bmh_branchID='$bmh_branchID' and bmh_configcategory='$configCategory' and bmh_depID='$bmh_depID' 
								and bmh_modifiedBy='$bmh_modifiedBy' order by bmh_createdAt desc";
			}

			$r_vwmbudget 	= mysqli_query($confinance,$q_vwmbudget) or die(mysql_error());
			$d_vwmbudget	= mysqli_num_rows($r_vwmbudget);
			if($d_vwmbudget > 0 ){
				while($d_vwmbudget = mysqli_fetch_assoc($r_vwmbudget)) {

					$bmh_id 		= $d_vwmbudget['bmh_id'];
					$bmh_compID 	= $d_vwmbudget['bmh_compID'];
					$bmh_branchID 	= $d_vwmbudget['bmh_branchID'];
					$bmh_depID 		= $d_vwmbudget['bmh_depID'];
					$bmh_position 	= $d_vwmbudget['bmh_position'];
					$bmh_status 	= $d_vwmbudget['bmh_status'];
					$bmh_month 		= date('F', mktime(0, 0, 0, $d_vwmbudget['bmh_month'], 10)); 
					$bmh_year 		= $d_vwmbudget['bmh_year'];
					$getFirstDay 	= date('Y-m-d', strtotime($bmh_year.'-'.$d_vwmbudget['bmh_month'].'-01'));
					$getLastDay 	= date("Y-m-t");
					$bmh_createdBy 	= $d_vwmbudget['bmh_createdBy'];
					$bmh_createdAt 	= date('F d, Y', strtotime($d_vwmbudget['bmh_createdAt']));
					$bmh_approvedBy = $d_vwmbudget['bmh_approvedBy'];
					$employeeName 	= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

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

					$q_lbtotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' 
								and bma_status='approved'"; 
					$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
					$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);
					$totalalloc = $totalalloc + round($d_lbtotal[0],2);

					$q_fatotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' 
								and bma_status='pending'"; 
					$r_fatotal 	= mysqli_query($confinance,$q_fatotal) or die(mysql_error());
					$d_fatotal 	= mysqli_fetch_row($r_fatotal);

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
						$textcolor 		= "dark";
						$requeststatus 	= "Pending Allocation";
						$allocation 	= number_format($d_fatotal[0],2);
					}else if($bmh_status === "approved"){
						$textcolor = "success";
						$requeststatus = "Approved Allocation";
						$allocation = number_format($d_lbtotal[0],2);
					}else if($bmh_status === "published"){
						$textcolor = "primary";
						$requeststatus = "For Approval";
						$allocation = number_format($d_fatotal[0],2);
					}else if($bmh_status === "posted" || $bmh_status === "alteration"){
						$textcolor = "info";
						$requeststatus = "For Approval";
						$allocation = number_format($d_lbtotal[0],2);
					}else if($bmh_status === "disapproved"){
						$textcolor = "danger";
						$requeststatus = "Disapproved Allocation";
						$allocation = number_format($d_lbtotal[0],2);
					}

					echo '
	                        
                        <div class="list-group-item nested-1"> 
                        	<div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <div class="d-flex">
                                        <i class="ri-funds-line fs-lg align-bottom text-'.$textcolor.' me-1"></i> 
                                        <label style="margin-top:3px;">'.strtoupper($bmh_month).', '.$bmh_year.', '.$departmentName.'</label>
                                    </div>
                                </div>
                                <div class="flex-shrink-0" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$requeststatus.'">
                                	'.$allocation.'
                               	</div>
                            </div>
                            <div class="list-group nested-list nested-sortable">
                                <div class="list-group-item nested-2">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="d-flex">
                                            	<i class="mdi mdi-checkbox-blank-circle font-size-11 text-'.$textcolor.' me-1"></i> 
                                            		'.$employeeName.', '.$companyName.', '.$branchName.'
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                        	<div class="d-flex align-items-center">';

                                        	if($getFirstDay > $getLastDay){

												if($bmh_status === "published" || $bmh_status === "posted"){

													echo '

							                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bmh_month.' Monitoring, for Approval Status">
								                            <a href="#" class="d-block text-body p-1 px-2" 
								                            	id="forapproval*+*+*'.
								                            	$bmh_id.'*+*+*'.
									                            $bmh_month.'*+*+*'.
									                            $bmh_year.'*+*+*'.
									                            $branchName.'*+*+*'.
									                            $companyName.'*+*+*'.
									                            $departmentName.'*+*+*'.
									                            $bmh_status.'*+*+*'.
									                            $d_vwmbudget['bmh_month'].'*+*+*'.
									                            $employeeName.'*+*+*'.
									                            $bmh_position.'*+*+*'.
									                            $bmh_approvedBy.'*+*+*'.
										                        $d_lbtotal[0].'*+*+*'.
										                        $bmh_createdAt.'">
								                            	<i class="ri-send-plane-line text-'.$textcolor.' align-bottom me-1"></i>
								                            </a>
								                        </div>

							                    	';

							                    	echo '

							                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bmh_month.' Monitoring, for Approval Status, Print">
								                            <a href="#" class="d-block text-body p-1 px-2" 
								                            	id="printDetails*+*+*'.
								                            	$bmh_id.'*+*+*'.
									                            $bmh_month.'*+*+*'.
									                            $bmh_year.'*+*+*'.
									                            $branchName.'*+*+*'.
									                            $companyName.'*+*+*'.
									                            $departmentName.'*+*+*'.
									                            $bmh_status.'*+*+*'.
									                            $d_vwmbudget['bmh_month'].'*+*+*'.
									                            $employeeName.'*+*+*'.
									                            $bmh_position.'*+*+*'.
									                            $bmh_approvedBy.'*+*+*'.
										                        $d_lbtotal[0].'*+*+*'.
										                        $bmh_createdAt.'">
								                            	<i class="ri-printer-line text-'.$textcolor.' align-bottom me-1"></i>
								                            </a>
								                        </div>

							                    	';

							                    }else if($bmh_status === "approved"){

													echo '

							                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bmh_month.' '.ucwords($bmh_status).' Budget, Print">
								                            <a href="#" class="d-block text-body p-1 px-2" 
								                            	id="printDetails*+*+*'.
								                            	$bmh_id.'*+*+*'.
									                            $bmh_month.'*+*+*'.
									                            $bmh_year.'*+*+*'.
									                            $branchName.'*+*+*'.
									                            $companyName.'*+*+*'.
									                            $departmentName.'*+*+*'.
									                            $bmh_status.'*+*+*'.
									                            $d_vwmbudget['bmh_month'].'*+*+*'.
									                            $employeeName.'*+*+*'.
									                            $bmh_position.'*+*+*'.
									                            $bmh_approvedBy.'*+*+*'.
										                        $d_lbtotal[0].'*+*+*'.
										                        $bmh_createdAt.'">
								                            	<i class="ri-printer-line text-'.$textcolor.' align-bottom me-1"></i>
								                            </a>
								                        </div>

							                    	';

												}else{

													echo '

							                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bmh_month.' New Budget">
								                            <a href="#" class="d-block text-body p-1 px-2" 
								                            	id="addDetails*+*+*'.
								                            	$bmh_id.'*+*+*'.
									                            $bmh_month.'*+*+*'.
									                            $bmh_year.'*+*+*'.
									                            $branchName.'*+*+*'.
									                            $companyName.'*+*+*'.
									                            $departmentName.'*+*+*'.
									                            $bmh_status.'*+*+*'.
									                            $d_vwmbudget['bmh_month'].'*+*+*'.
									                            $employeeName.'*+*+*'.
									                            $bmh_position.'*+*+*'.
									                            $bmh_approvedBy.'*+*+*'.
										                        $d_lbtotal[0].'*+*+*'.
										                        $bmh_createdAt.'">
								                            	<i class="ri-add-circle-line text-'.$textcolor.' align-bottom me-1"></i>
								                            </a>
								                        </div>

							                    	';

							                    	echo '

							                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bmh_month.' '.ucwords($bmh_status).' Budget, Print">
								                            <a href="#" class="d-block text-body p-1 px-2" 
								                            	id="printDetails*+*+*'.
								                            	$bmh_id.'*+*+*'.
									                            $bmh_month.'*+*+*'.
									                            $bmh_year.'*+*+*'.
									                            $branchName.'*+*+*'.
									                            $companyName.'*+*+*'.
									                            $departmentName.'*+*+*'.
									                            $bmh_status.'*+*+*'.
									                            $d_vwmbudget['bmh_month'].'*+*+*'.
									                            $employeeName.'*+*+*'.
									                            $bmh_position.'*+*+*'.
									                            $bmh_approvedBy.'*+*+*'.
										                        $d_lbtotal[0].'*+*+*'.
										                        $bmh_createdAt.'">
								                            	<i class="ri-printer-line text-'.$textcolor.' align-bottom me-1"></i>
								                            </a>
								                        </div>

							                    	';

												}
						                    	

											}else{

												echo '

						                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bmh_month.' New Budget, Print">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="printDetails*+*+*'.
							                            	$bmh_id.'*+*+*'.
								                            $bmh_month.'*+*+*'.
								                            $bmh_year.'*+*+*'.
								                            $branchName.'*+*+*'.
								                            $companyName.'*+*+*'.
								                            $departmentName.'*+*+*'.
								                            $bmh_status.'*+*+*'.
								                            $d_vwmbudget['bmh_month'].'*+*+*'.
								                            $employeeName.'*+*+*'.
								                            $bmh_position.'*+*+*'.
								                            $bmh_approvedBy.'*+*+*'.
									                        $d_lbtotal[0].'*+*+*'.
									                        $bmh_createdAt.'">
							                            	<i class="ri-printer-line text-'.$textcolor.' align-bottom me-1"></i>
							                            </a>
							                        </div>

						                    	';
											}

                                        echo '
                                        	</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
					';
					
				}

			}else{

				echo '
					
                    <div>
						<div class="card rounded-0 border-0 border-top border-dashed shadow-none mb-0">
		                    <div class="card-body text-center p-5">
                                <div class="spinner-border text-success" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="mt-4">
                                    <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">Budget Allocation for '.$idYearNum.'</b> in the List.</p>
                                </div>
                            </div>
				        </div>
				    </div>

				';

			}
		
        echo '
        	</div>
        ';

	}

	if($master_key === 'newmonthlybudget'){

		$currentdate 	= date('Y-m-d');
		$cutoffDate 	= date('Y-m-d', strtotime($_SESSION['cutoffbudgesession']));
		$bmh_month 		= date('m') + 1;
		if($bmh_month == 13){
			$bmh_year 	= date('Y') + 1;
			$bmh_month 	= "01";
		}else{
			$bmh_year 	= date('Y');
		}
		$bmh_serial 	= 'bmh'.substr(uniqid(), 5, 8);
		$bmh_approvedBy = $_SESSION['budgetsignatoryID'];

		if($bmh_approvedBy != 0){

			if($cutoffDate < $currentdate){

				echo "cutoff*+*+*".date('F', mktime(0, 0, 0, $bmh_month, 10)).', '.$bmh_year;

			}else{

				if($configCategory === "branchhead"){

					$q_cntmonHeader = "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_month='$bmh_month' and bmh_year='$bmh_year' 
									and bmh_compID='$bmh_compID' and bmh_branchID='$bmh_branchID' and bmh_configcategory='$configCategory'"; 

				}else if($configCategory === "departmenthead" || $configCategory === "budgetandassethead" || $configCategory === "superadministrator" 
					|| $configCategory === "internalaudithead" || $configCategory === "internalaccountinghead" || $configCategory === "hrmanager" 
						|| $configCategory === "hrmanagerpmo"){

					$q_cntmonHeader = "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_month='$bmh_month' and bmh_year='$bmh_year' and 
									bmh_compID='$bmh_compID' and bmh_branchID='$bmh_branchID' and bmh_depID='$bmh_depID' and 
									bmh_configcategory='$configCategory'"; 

				}else{

					$q_cntmonHeader = "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_month='$bmh_month' and bmh_year='$bmh_year' and 
									bmh_compID='$bmh_compID' and bmh_branchID='$bmh_branchID' and bmh_depID='$bmh_depID' and 
									bmh_configcategory='$configCategory' and bmh_modifiedBy='$bmh_modifiedBy'";

				}

				// $q_cntmonHeader = "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_month='$bmh_month' and bmh_year='$bmh_year' and 
				// 				bmh_compID='$bmh_compID' and bmh_branchID='$bmh_branchID' and bmh_depID='$bmh_depID' and bmh_createdBy='$bmh_createdBy'"; 
				$r_cntmonHeader = mysqli_query($confinance,$q_cntmonHeader) or die(mysql_error());
				$d_cntmonHeader = mysqli_fetch_row($r_cntmonHeader);

				if($configCategory === "superadministrator" || $configCategory === "hrmanager" || $configCategory === "corporatemanager" 
					|| $configCategory === "budgetandassethead" || $configCategory === "departmenthead" || $configCategory === "internalaudithead" 
						|| $configCategory === "internalaccountinghead" || $configCategory === "hrmanagerpmo"){
					$bmh_source = "admin";
				}else if($configCategory === "rohdivisionmanager"){
					$bmh_source = "salesROH";
				}else{
					$bmh_source = "sales";
				}

				if($d_cntmonHeader[0] == 0){

					$q_inmonHeader 	= "INSERT INTO budget_monthheader VALUES(null,'$bmh_serial','$bmh_compID','$bmh_branchID','$bmh_depID','$bmh_month',
									'$bmh_year','$configCategory','$bmh_position','$bmh_source','pending','$bmh_createdBy','$bmh_createdAt',
									'$bmh_modifiedBy','$bmh_modifiedAt','$bmh_approvedBy','0000-00-00 00:00:00')";
					$r_inmonHeader 	= mysqli_query($confinance,$q_inmonHeader) or die(mysql_error());

					echo "success*+*+*".date('F', mktime(0, 0, 0, $bmh_month, 10)).', '.$bmh_year;

				}else{

					echo "duplicate*+*+*".date('F', mktime(0, 0, 0, $bmh_month, 10)).', '.$bmh_year;

				}

			}

		}else{

			echo "signatorychecker*+*+*".$bmh_approvedBy;

		}


	}


	if($master_key === 'idmonthlybudgetlistaddDetails'){

		date_default_timezone_set("Asia/Manila");
		$cutoffDate 	= date('Y-m-d', strtotime($_SESSION['cutoffbudgesession']));
		$currentDate 	= date('Y-m-d');
		$bmh_status 	= $_POST["bmh_status"];

		if($bmh_status === "alteration"){

			$_SESSION['bmh_id'] 		= $_POST["bmh_id"];
			$_SESSION['bmh_monthName'] 	= $_POST["bmh_monthName"];
			$_SESSION['bmh_year'] 		= $_POST["bmh_year"];
			$_SESSION['bmh_branchID'] 	= $_POST["bmh_branchID"];
			$_SESSION['bmh_compID'] 	= $_POST["bmh_compID"];
			$_SESSION['bmh_depID'] 		= $_POST["bmh_depID"];
			$_SESSION['bmh_status'] 	= $_POST["bmh_status"];
			$_SESSION['bmh_monthNum'] 	= $_POST["bmh_monthNum"];
			$_SESSION['bmh_createdBy'] 	= $_POST["bmh_createdBy"];
			$_SESSION['bmh_position'] 	= $_POST["bmh_position"];
			$_SESSION['bmh_approvedBy'] = $_POST["bmh_approvedBy"];
			// $_SESSION['budgetmonthName'] = $_POST["bmh_monthName"];
			echo "newallocation";

		}else{

			if($currentDate > $cutoffDate){

				echo "alreadycutoff";

			}else{

				$_SESSION['bmh_id'] 		= $_POST["bmh_id"];
				$_SESSION['bmh_monthName'] 	= $_POST["bmh_monthName"];
				$_SESSION['bmh_year'] 		= $_POST["bmh_year"];
				$_SESSION['bmh_branchID'] 	= $_POST["bmh_branchID"];
				$_SESSION['bmh_compID'] 	= $_POST["bmh_compID"];
				$_SESSION['bmh_depID'] 		= $_POST["bmh_depID"];
				$_SESSION['bmh_status'] 	= $_POST["bmh_status"];
				$_SESSION['bmh_monthNum'] 	= $_POST["bmh_monthNum"];
				$_SESSION['bmh_createdBy'] 	= $_POST["bmh_createdBy"];
				$_SESSION['bmh_position'] 	= $_POST["bmh_position"];
				$_SESSION['bmh_approvedBy'] = $_POST["bmh_approvedBy"];
				// $_SESSION['budgetmonthName'] = $_POST["bmh_monthName"];
				echo "newallocation";

			}

		}
			
		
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
		$_SESSION['printbudgetcreated'] = $_POST["budgetcreated"];
		
	}


	include("conn_close.php");
	
 ?>