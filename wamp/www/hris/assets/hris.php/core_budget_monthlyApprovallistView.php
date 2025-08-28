<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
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
		// $compName 	= $_POST["companyName"];
		// $bmh_compID = $_POST["bmh_compID"];
		// $bmh_month 	= $_POST["bmh_month"];
		// $bmh_year 	= $_POST["bmh_year"];
		$totalalloc = 0;
		$tapending 	= 0;
		$bcategory 	= $_POST['bcategory'];

		$bmh_month 		= date('m') + 1;
		if($bmh_month == 13){
			$bmh_year 	= date('Y') + 1;
			$bmh_month 	= 1;
		}else{
			$bmh_year 	= date('Y');
		}

		// echo strtoupper(date('F', mktime(0, 0, 0, $bmh_month, 10))).', '.$bmh_year;

		if($configCategory === "boardofdirector"){

			$get_branchid = '';
			$q_bsignatory = "SELECT * FROM budget_signatory WHERE bsign_signEmpID='$hris_EmpID' order by bsign_compID asc";
			$r_bsignatory = mysqli_query($confinance,$q_bsignatory) or die(mysql_error());
			$d_bsignatory = mysqli_num_rows($r_bsignatory);
			if($d_bsignatory > 0 ){
				while($d_bsignatory = mysqli_fetch_assoc($r_bsignatory)) {
					$get_branchid = $get_branchid.', '.$d_bsignatory['bsign_compID'];
				}
			}
			$get_branch 	= substr($get_branchid, 1);
			$branchid_array = array_map('intval', explode(',', $get_branch));
			$selected_id 	= implode("','", $branchid_array);

		}else{

			$get_branchid 	= '';

			if($configCategory === "superadministrator"){

				$q_company 	= "SELECT * FROM company WHERE comp_status='active'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)) {
						$get_branchid = $get_branchid.', '.$d_company['comp_id'];
					}
				}

			}else{

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}

			}
			
			$get_branch 	= substr($get_branchid, 1);
			$branchid_array = array_map('intval', explode(',', $get_branch));
			$selected_id 	= implode("','", $branchid_array);

		}

		if($bcategory === "allbudget"){

			if($configCategory === "boardofdirector"){
				$q_counter 	= "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
							bmh_compID IN ('$selected_id') and bmh_status IN ('published') order by bmh_modifiedAt asc, bmh_status desc"; 
			}else{
				$q_counter 	= "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
							bmh_compID IN ('$selected_id') order by bmh_modifiedAt asc, bmh_status desc"; 
			}

		}else{

			if($configCategory === "boardofdirector"){
				$q_counter 	= "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
							bmh_compID IN ('$selected_id') and bmh_status IN ('published') and bmh_source='$bcategory' 
							order by bmh_modifiedAt asc, bmh_status desc"; 
			}else{
				$q_counter 	= "SELECT COUNT(*) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
							bmh_compID IN ('$selected_id') and bmh_source='$bcategory' order by bmh_modifiedAt asc, bmh_status desc"; 
			}

		}
			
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
		
		$bmh_createdAt 	= date('F d, Y');

		if($bcategory === "allbudget"){

			if($configCategory === "boardofdirector" || $configCategory === "superadministrator"){
				$q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
								bmh_compID IN ('$selected_id') and bmh_status IN ('published') order by bmh_modifiedAt asc, bmh_status desc";
			}else{
				$q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
								bmh_compID IN ('$selected_id') order by bmh_modifiedAt asc, bmh_status desc";
			}


		}else{

			if($configCategory === "boardofdirector" || $configCategory === "superadministrator"){
				$q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
								bmh_compID IN ('$selected_id') and bmh_status IN ('published') and bmh_source='$bcategory' 
								order by bmh_modifiedAt asc, bmh_status desc";
			}else{
				$q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
								bmh_compID IN ('$selected_id') and bmh_source='$bcategory' 
								order by bmh_modifiedAt asc, bmh_status desc";
			}

		}

		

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
				$bmh_source 	= strtolower($d_bmonthheader['bmh_source']);
				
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

				$q_fatotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice), 0) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' 
							and bma_status='pending'"; 
				$r_fatotal 	= mysqli_query($confinance,$q_fatotal) or die(mysql_error());
				$d_fatotal 	= mysqli_fetch_row($r_fatotal);
				$tapending 	= $tapending + round($d_fatotal[0],2);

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
					$textcolor 		= "dark";
					$requeststatus 	= "Pending Allocation";
					$allocation 	= number_format($d_fatotal[0],2);
				}else if($bmh_status === "approved"){
					$textcolor = "success";
					$requeststatus = "Approved Allocation";
					$allocation = number_format($d_lbtotal[0],2);
				}else if($bmh_status === "published"){
					$textcolor = "info";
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

				$getmonthEndDate 	= date('Y-m-t', strtotime(date('Y').'-'.date('m').'-01'));
				$getselectedDate 	= date('Y-m-d', strtotime($bmh_year.'-'.$bmh_month.'-01'));
                
				echo '

					<li class="list-group-item border-0">
                        <div>
                        	<div class="list-group nested-list nested-sortable" style="margin-top:-16px;">
	                        	<div class="list-group-item nested-1">';

	                        		if($bmh_source === "admin"){

	                        			echo '

		                        			<div class="d-flex align-items-start">
	                                    		<div class="d-flex align-items-center gap-2 flex-grow-1 position-relative">
			                                        <div class="flex-shrink-0">
			                                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle">
			                                        </div>
			                                        <label style="margin-top:3px;">'.$employeeName.', '.$bmh_position.'</label>
			                                    </div>
				                                <div class="flex-shrink-0" data-bs-toggle="tooltip" data-bs-placement="top" style="margin-top:5px" 
				                                	title="">
				                                	';

				                                	if($getselectedDate > $getmonthEndDate){

														echo '

								                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Allow Alter '.$departmentName.' Budget">
									                            <a href="#" class="d-block text-body p-1 px-2" 
									                            	id="allowateration*+*+*'.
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
										                            $allocation.'*+*+*'.
											                        $bmh_createdAt.'">
									                            	<i class="ri-pencil-line text-primary align-bottom me-1"></i> '.$allocation.'
									                            </a>
									                        </div>
								                    	';

													}

				                               	echo'

				                               	</div>
				                            </div>

		                        		';
		                        		// $branchName 	= $branchName;
		                        		$tooltipstatus 	= $departmentName;
		                        		$branchDescription = $branchName;

	                        		}else{

	                        			echo '

		                        			<div class="d-flex align-items-start">
	                                    		<div class="d-flex align-items-center gap-2 flex-grow-1 position-relative">
			                                        <div class="flex-shrink-0">
			                                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle">
			                                        </div>
			                                        <label style="margin-top:3px;">'.$employeeName.', '.$bmh_position.'</label>
			                                    </div>
				                                <div class="flex-shrink-0" data-bs-toggle="tooltip" data-bs-placement="top" style="margin-top:5px" 
				                                	title="">
				                                	';

				                                	if($getselectedDate > $getmonthEndDate){

														echo '

								                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Allow Alter '.$departmentName.' Budget">
									                            <a href="#" class="d-block text-body p-1 px-2" 
									                            	id="allowateration*+*+*'.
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
										                            $allocation.'*+*+*'.
											                        $bmh_createdAt.'">
									                            	<i class="ri-pencil-line text-primary align-bottom me-1"></i> '.$allocation.'
									                            </a>
									                        </div>
								                    	';

													}

				                               	echo'

				                               	</div>
				                            </div>

		                        		';
		                        		// $branchName 	= $departmentName;
		                        		$tooltipstatus 	= $branchName.' Branch';
		                        		$branchDescription = $tooltipstatus;
	                        		}
		                        		

		                       	echo '
		                            <div class="list-group nested-list nested-sortable">
		                                <div class="list-group-item nested-2">
		                                    <div class="d-flex align-items-center">
		                                        <div class="flex-grow-1">
		                                            <div class="d-flex">
		                                                <i class="mdi mdi-checkbox-blank-circle font-size-11 text-'.$textcolor.' me-1"></i> '.$companyName.', '.ucwords(strtolower($branchDescription)).', '.$departmentName.'
		                                            </div>
		                                        </div>
		                                        <div class="flex-shrink-0">
		                                        	<div class="d-flex align-items-center">';

	                                        		if($configCategory === "superadministrator" || $configCategory === "boardofdirector"){

														if($getselectedDate > $getmonthEndDate){

															// echo '

									                    	// 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Allow Alter '.$departmentName.' Budget">
										                    //         <a href="#" class="d-block text-body p-1 px-2" 
										                    //         	id="allowateration*+*+*'.
										                    //         	$bmh_id.'*+*+*'.
											                //             $bmh_month.'*+*+*'.
											                //             $bmh_year.'*+*+*'.
											                //             $branchName.'*+*+*'.
											                //             $companyName.'*+*+*'.
											                //             $departmentName.'*+*+*'.
											                //             $bmh_status.'*+*+*'.
											                //             $d_bmonthheader['bmh_month'].'*+*+*'.
											                //             $employeeName.'*+*+*'.
											                //             $bmh_position.'*+*+*'.
											                //             $bmh_approvedBy.'*+*+*'.
											                //             $allocation.'*+*+*'.
												            //             $bmh_createdAt.'">
										                    //         	<i class="ri-pencil-line text-primary align-bottom"></i>
										                    //         </a>
										                    //     </div>

									                    	// ';
															
															echo '

									                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="For Approval '.$tooltipstatus.', '.$bmh_month.' Budget">
										                            <a href="#" class="d-block text-body p-1 px-2" 
										                            	id="forapproval*+*+*'.
										                            	$bmh_id.'*+*+*'.
											                            $bmh_month.'*+*+*'.
											                            $bmh_year.'*+*+*'.
											                            ucwords(strtolower($branchDescription)).'*+*+*'.
											                            $companyName.'*+*+*'.
											                            $departmentName.'*+*+*'.
											                            $bmh_status.'*+*+*'.
											                            $d_bmonthheader['bmh_month'].'*+*+*'.
											                            $employeeName.'*+*+*'.
											                            $bmh_position.'*+*+*'.
											                            $bmh_approvedBy.'*+*+*'.
											                            $tapending.'*+*+*'.
												                        $bmh_createdAt.'">
										                            	<i class="ri-funds-line text-'.$textcolor.' align-bottom"></i>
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
	                       	</div>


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
                                <p class="text-muted mb-0">We did not find any budget allocation under <b class="text-dark">'.$bcategory.', '.
                            	date('F', mktime(0, 0, 0, $bmh_month, 10)).', '.$bmh_year.'</b></p>
                            </div>
                        </div>
                    </div>
                </li>

			';

		}

		
        echo '#*#*#'.number_format($tapending,2);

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

	if($master_key === 'modalbudgetallowaterationEvent'){

		$bmh_id = $_POST["bmh_id"]; 
		$q_bmonthheader = "UPDATE budget_monthheader SET bmh_status='pending' WHERE bmh_id='$bmh_id'";
		$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		echo "altered";
		
	}











	




































	


	



	include("conn_close.php");
	
 ?>