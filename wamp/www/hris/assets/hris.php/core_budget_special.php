<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$configCategory 	= $_SESSION['config_category'];
	$bsmh_createdBy 	= $_SESSION['hris_EmpID'];
	$bsmh_createdAt 	= date('Y/m/d H:i:s');
	$bsmh_modifiedBy 	= $_SESSION['hris_EmpID'];
	$bsmh_modifiedAt 	= date('Y/m/d H:i:s');
	$bsmh_compID 		= $_SESSION['company_id'];
	$bsmh_branchID 		= $_SESSION['branch_id'];
	$bsmh_depID 		= $_SESSION['hris_departmentID'];
	$bsmh_position 		= $_SESSION['hris_position'];

	if($master_key === 'idmonthlybudgetlist'){

		date_default_timezone_set("Asia/Manila");
		$idYearNum 		= $_POST['idYearNum'];
		$d_bsmhSumBDPD 	= 0;
		$totalalloc 	= 0;

		$q_counter 	= "SELECT COUNT(*) FROM budgetspecial_monthheader WHERE bsmh_year='$idYearNum' and bsmh_compID='$bsmh_compID' and 
					bsmh_branchID='$bsmh_branchID' and bsmh_depID='$bsmh_depID' and bsmh_createdBy='$bsmh_createdBy' 
					order by bsmh_createdAt desc"; 
		$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "250";
		}else if($counter <= 10){
			$height = $counter * 59.1;
		}else{
			$height = "610";
		}
		
		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			$bsmh_createdAt = date('F d, Y');
			$q_vwmbudget 	= "SELECT * FROM budgetspecial_monthheader WHERE bsmh_year='$idYearNum' and bsmh_compID='$bsmh_compID' and 
							bsmh_branchID='$bsmh_branchID' and bsmh_depID='$bsmh_depID' and bsmh_createdBy='$bsmh_createdBy' 
							order by bsmh_createdAt desc";
			$r_vwmbudget 	= mysqli_query($confinance,$q_vwmbudget) or die(mysql_error());
			$d_vwmbudget	= mysqli_num_rows($r_vwmbudget);
			if($d_vwmbudget > 0 ){
				while($d_vwmbudget = mysqli_fetch_assoc($r_vwmbudget)) {

					$bsmh_id 		= $d_vwmbudget['bsmh_id'];
					$bsmh_compID 	= $d_vwmbudget['bsmh_compID'];
					$bsmh_branchID 	= $d_vwmbudget['bsmh_branchID'];
					$bsmh_depID 	= $d_vwmbudget['bsmh_depID'];
					$bsmh_position 	= $d_vwmbudget['bsmh_position'];
					$bsmh_status 	= $d_vwmbudget['bsmh_status'];
					$bsmh_month 	= date('F', mktime(0, 0, 0, $d_vwmbudget['bsmh_month'], 10)); 
					$bsmh_year 		= $d_vwmbudget['bsmh_year'];
					$getFirstDay 	= date('Y-m-d', strtotime($bsmh_year.'-'.$d_vwmbudget['bsmh_month'].'-01'));
					$getLastDay 	= date("Y-m-t");
					$bsmh_createdBy = $d_vwmbudget['bsmh_createdBy'];
					$bsmh_createdAt 	= date('F d, Y', strtotime($d_vwmbudget['bsmh_createdAt']));
					$bsmh_approvedBy = $d_vwmbudget['bsmh_approvedBy'];
					$employeeName 	= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$bsmh_createdBy'";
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

					

					$q_lbtotal 	= "SELECT IFNULL(SUM(bsma_quantity*bsma_unitprice), 0) FROM budgetspecial_monthallocation WHERE bsma_bsmhID='$bsmh_id' 
								and bsma_status='approved'"; 
					$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
					$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);
					$totalalloc = $totalalloc + round($d_lbtotal[0],2);

					$q_company 	= "SELECT * FROM company WHERE comp_id='$bsmh_compID'";
					$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
					$d_company 	= mysqli_num_rows($r_company);
					if($d_company > 0 ){
						while($d_company = mysqli_fetch_assoc($r_company)) {
							$companyName = $d_company['comp_name'];
						}
					}else{
						$companyName = "Unknown";
					}
					

					$q_branch 	= "SELECT * FROM branch WHERE branch_id='$bsmh_branchID'";
					$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
					$d_branch 	= mysqli_num_rows($r_branch);
					if($d_branch > 0 ){
						while($d_branch = mysqli_fetch_assoc($r_branch)) {
							$branchName = $d_branch['branch_name'];
						}
					}else{
						$branchName = "Unknown";
					}


					$q_department 	= "SELECT * FROM masterfile_department WHERE mdep_id='$bsmh_depID'";
					$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
					$d_department 	= mysqli_num_rows($r_department);
					if($d_department > 0 ){
						while($d_department = mysqli_fetch_assoc($r_department)) {
							$departmentName = $d_department['mdep_particular'];
						}
					}else{
						$departmentName = "Unknown";
					}

					if($bsmh_status === "pending"){
						$textcolor = "warning";
					}else if($bsmh_status === "approved"){
						$textcolor = "success";
					}else if($bsmh_status === "published"){
						$textcolor = "primary";
					}else{
						$textcolor = "danger";
					}

					echo '
					
						<li class="list-group-item list-group-item-'.$textcolor.'">
	                        <div class="d-flex align-items-center">
	                        	<div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.ucwords($bsmh_month).''.$bsmh_year.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0"> '.strtoupper($bsmh_month).', '.$bsmh_year.'</p>
                                	</a>
                                	<div class="text-dark fs-xs text-truncate">
										'.$companyName.', '.$branchName.', '.$departmentName.'
									</div>
								</div>';

								if($getFirstDay > $getLastDay){

									if($bsmh_status === "published"){

										echo '

				                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bsmh_month.' for Approval">
					                            <a href="#" class="d-block text-body p-1 px-2" 
					                            	id="forapproval*+*+*'.
					                            	$bsmh_id.'*+*+*'.
						                            $bsmh_month.'*+*+*'.
						                            $bsmh_year.'*+*+*'.
						                            $branchName.'*+*+*'.
						                            $companyName.'*+*+*'.
						                            $departmentName.'*+*+*'.
						                            $bsmh_status.'*+*+*'.
						                            $d_vwmbudget['bsmh_month'].'*+*+*'.
						                            $employeeName.'*+*+*'.
						                            $bsmh_position.'*+*+*'.
						                            $bsmh_approvedBy.'*+*+*'.
							                        $d_lbtotal[0].'*+*+*'.
							                        $bsmh_createdAt.'">
					                            	<i class="ri-send-plane-line text-success align-bottom me-1"></i>
					                            </a>
					                        </div>

				                    	';

									}else{

										echo '

				                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bsmh_month.' Details">
					                            <a href="#" class="d-block text-body p-1 px-2" 
					                            	id="addDetails*+*+*'.
					                            	$bsmh_id.'*+*+*'.
						                            $bsmh_month.'*+*+*'.
						                            $bsmh_year.'*+*+*'.
						                            $branchName.'*+*+*'.
						                            $companyName.'*+*+*'.
						                            $departmentName.'*+*+*'.
						                            $bsmh_status.'*+*+*'.
						                            $d_vwmbudget['bsmh_month'].'*+*+*'.
						                            $employeeName.'*+*+*'.
						                            $bsmh_position.'*+*+*'.
						                            $bsmh_approvedBy.'*+*+*'.
							                        $d_lbtotal[0].'*+*+*'.
							                        $bsmh_createdAt.'">
					                            	<i class="ri-add-circle-line text-success align-bottom me-1"></i>
					                            </a>
					                        </div>

				                    	';

									}

										

			                    	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bsmh_month.' '.$bsmh_status.' Status, Print">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="printDetails*+*+*'.
				                            	$bsmh_id.'*+*+*'.
					                            $bsmh_month.'*+*+*'.
					                            $bsmh_year.'*+*+*'.
					                            $branchName.'*+*+*'.
					                            $companyName.'*+*+*'.
					                            $departmentName.'*+*+*'.
					                            $bsmh_status.'*+*+*'.
					                            $d_vwmbudget['bsmh_month'].'*+*+*'.
					                            $employeeName.'*+*+*'.
					                            $bsmh_position.'*+*+*'.
					                            $bsmh_approvedBy.'*+*+*'.
						                        $d_lbtotal[0].'*+*+*'.
						                        $bsmh_createdAt.'">
				                            	<i class="ri-printer-line text-primary align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';

								}else{

									echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bsmh_month.' '.$bsmh_status.' Status, Print">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="printDetails*+*+*'.
				                            	$bsmh_id.'*+*+*'.
					                            $bsmh_month.'*+*+*'.
					                            $bsmh_year.'*+*+*'.
					                            $branchName.'*+*+*'.
					                            $companyName.'*+*+*'.
					                            $departmentName.'*+*+*'.
					                            $bsmh_status.'*+*+*'.
					                            $d_vwmbudget['bsmh_month'].'*+*+*'.
					                            $employeeName.'*+*+*'.
					                            $bsmh_position.'*+*+*'.
					                            $bsmh_approvedBy.'*+*+*'.
						                        $d_lbtotal[0].'*+*+*'.
						                        $bsmh_createdAt.'">
				                            	<i class="ri-printer-line text-success align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';
								}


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
	                                    <h5 class="mt-2">" Oops...! Something went Wrong ! "</h5>
	                                    <p class="text-muted mb-0">We did not find any <b class="text-dark">Budget Allocation for '.$_SESSION['budgetmonthName'].', '.$idYearNum.'</b> in the List.</p>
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

	if($master_key === 'newmonthlybudget'){

		$bsmh_month 		= date('m') + 1;
		if($bsmh_month == 13){
			$bsmh_year 	= date('Y') + 1;
			$bsmh_month 	= "01";
		}else{
			$bsmh_year 	= date('Y');
		}
		$bsmh_serial 	= 'bsmh'.substr(uniqid(), 5, 8);
		$bsmh_approvedBy = $_SESSION['budgetsignatoryID'];
		
		$q_cntmonHeader = "SELECT COUNT(*) FROM budgetspecial_monthheader WHERE bsmh_month='$bsmh_month' and bsmh_year='$bsmh_year' and 
						bsmh_compID='$bsmh_compID' and bsmh_branchID='$bsmh_branchID' and bsmh_depID='$bsmh_depID' and bsmh_createdBy='$bsmh_createdBy'"; 
		$r_cntmonHeader = mysqli_query($confinance,$q_cntmonHeader) or die(mysql_error());
		$d_cntmonHeader = mysqli_fetch_row($r_cntmonHeader);

		echo $bsmh_serial.' '.$bsmh_approvedBy.' '.$d_cntmonHeader[0];
		// echo $d_cntmonHeader[0].' - '.$bsmh_month.' - '.$bsmh_year;
		if($configCategory === "superadministrator" || $configCategory === "hrmanager" || $configCategory === "corporatemanager" || 
			$configCategory === "budgetandassethead" || $configCategory === "departmenthead" || $configCategory === "internalaudithead" || 
				$configCategory === "internalaccountinghead"){
			$bsmh_source = "admin";
		}else{
			$bsmh_source = "sales";
		}

		if($d_cntmonHeader[0] == 0){

			$q_inmonHeader 	= "INSERT INTO budgetspecial_monthheader VALUES(null,'$bsmh_serial','$bsmh_compID','$bsmh_branchID','$bsmh_depID',
							'$bsmh_month','$bsmh_year','$configCategory','$bsmh_position','$bsmh_source','pending','$bsmh_createdBy',
							'$bsmh_createdAt','$bsmh_approvedBy','$bsmh_createdAt')";
			$r_inmonHeader 	= mysqli_query($confinance,$q_inmonHeader) or die(mysql_error());

			echo "success*+*+*".date('F', mktime(0, 0, 0, $bsmh_month, 10)).', '.$bsmh_year;

		}else{

			echo "duplicate*+*+*".date('F', mktime(0, 0, 0, $bsmh_month, 10)).', '.$bsmh_year;

		}

	}


	if($master_key === 'idmonthlybudgetlistaddDetails'){

		date_default_timezone_set("Asia/Manila");
		$cutoffDate 	= date('Y-m-d', strtotime($_SESSION['cutoffbudgesession']));
		$currentDate 	= date('Y-m-d');
		$bsmh_status 	= $_POST["bsmh_status"];

		if($bsmh_status === "alteration"){

			$_SESSION['bsmh_id'] 		= $_POST["bsmh_id"];
			$_SESSION['bsmh_monthName'] = $_POST["bsmh_monthName"];
			$_SESSION['bsmh_year'] 		= $_POST["bsmh_year"];
			$_SESSION['bsmh_branchID'] 	= $_POST["bsmh_branchID"];
			$_SESSION['bsmh_compID'] 	= $_POST["bsmh_compID"];
			$_SESSION['bsmh_depID'] 	= $_POST["bsmh_depID"];
			$_SESSION['bsmh_status'] 	= $_POST["bsmh_status"];
			$_SESSION['bsmh_monthNum'] 	= $_POST["bsmh_monthNum"];
			$_SESSION['bsmh_createdBy'] = $_POST["bsmh_createdBy"];
			$_SESSION['bsmh_position'] 	= $_POST["bsmh_position"];
			$_SESSION['bsmh_approvedBy'] = $_POST["bsmh_approvedBy"];
			// $_SESSION['budgetmonthName'] = $_POST["bsmh_monthName"];
			echo "newallocation";

		}else{

			if($currentDate > $cutoffDate){

				echo "alreadycutoff";

			}else{

				$_SESSION['bsmh_id'] 		= $_POST["bsmh_id"];
				$_SESSION['bsmh_monthName'] = $_POST["bsmh_monthName"];
				$_SESSION['bsmh_year'] 		= $_POST["bsmh_year"];
				$_SESSION['bsmh_branchID'] 	= $_POST["bsmh_branchID"];
				$_SESSION['bsmh_compID'] 	= $_POST["bsmh_compID"];
				$_SESSION['bsmh_depID'] 		= $_POST["bsmh_depID"];
				$_SESSION['bsmh_status'] 	= $_POST["bsmh_status"];
				$_SESSION['bsmh_monthNum'] 	= $_POST["bsmh_monthNum"];
				$_SESSION['bsmh_createdBy'] 	= $_POST["bsmh_createdBy"];
				$_SESSION['bsmh_position'] 	= $_POST["bsmh_position"];
				$_SESSION['bsmh_approvedBy'] = $_POST["bsmh_approvedBy"];
				// $_SESSION['budgetmonthName'] = $_POST["bsmh_monthName"];
				echo "newallocation";

			}

		}
			
		
	}

	if($master_key === 'idmonthlybudgetlistprintDetails'){

		$_SESSION['printbsmh_id'] 		= $_POST["bsmh_id"];
		$_SESSION['printbsmh_monthName'] = $_POST["bsmh_monthName"];
		$_SESSION['printbsmh_year'] 		= $_POST["bsmh_year"];
		$_SESSION['printbsmh_branchID'] 	= $_POST["bsmh_branchID"];
		$_SESSION['printbsmh_compID'] 	= $_POST["bsmh_compID"];
		$_SESSION['printbsmh_depID'] 	= $_POST["bsmh_depID"];
		$_SESSION['printbsmh_status'] 	= $_POST["bsmh_status"];
		$_SESSION['printbsmh_monthNum'] 	= $_POST["bsmh_monthNum"];
		$_SESSION['printbsmh_createdBy'] = $_POST["bsmh_createdBy"];
		$_SESSION['printbsmh_position'] 	= $_POST["bsmh_position"];
		$_SESSION['printbsmhapprovedBy'] = $_POST["bsmh_approvedBy"];
		$_SESSION['printbudgetcreated'] = $_POST["budgetcreated"];
		
	}


	include("conn_close.php");
	
 ?>