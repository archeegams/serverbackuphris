<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$config_area 	= $_SESSION['config_area'];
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


	if($master_key === 'listofbudgetallocationoverview'){

		date_default_timezone_set("Asia/Manila");
		$compName 	= $_POST["companyName"];
		$bmh_compID = $_POST["bmh_compID"];
		$bmh_month 	= $_POST["bmh_month"];
		$bmh_year 	= $_POST["bmh_year"];
		$totalalloc = 0;
		$tapending 	= 0;

		$ovetactual = 0;
		$ovetbudget = 0;
		$ovepercent = 0;
		$remainbal 	= 0;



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

		if($bmh_compID == 0){
			$q_counter 	= "SELECT COUNT(DISTINCT(bmh_source)) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
						bmh_compID IN ('$selected_id') order by bmh_status asc, bmh_createdAt desc"; 
			$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
			$d_counter 	= mysqli_fetch_row($r_counter);

			$q_lbtotal 	= "SELECT IFNULL(SUM(bma.bma_quantity*bma.bma_unitprice), 0) FROM budget_monthallocation as bma, budget_monthheader as bmh 
						WHERE bma.bma_bmhID=bmh.bmh_id and bma.bma_status='approved' and bmh.bmh_year='$bmh_year' and bmh.bmh_month='$bmh_month' 
						and bmh.bmh_compID IN ('$selected_id')"; 
			$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
			$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);

			$q_fatotal 	= "SELECT IFNULL(SUM(bma.bma_quantity*bma.bma_unitprice), 0) FROM budget_monthallocation as bma, budget_monthheader as bmh 
						WHERE bma.bma_bmhID=bmh.bmh_id and bma.bma_status='pending' and bmh.bmh_year='$bmh_year' and bmh.bmh_month='$bmh_month' 
						and bmh.bmh_compID IN ('$selected_id')"; 
			$r_fatotal 	= mysqli_query($confinance,$q_fatotal) or die(mysql_error());
			$d_fatotal 	= mysqli_fetch_row($r_fatotal);

		}else{
			$q_counter 	= "SELECT COUNT(DISTINCT(bmh_source)) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
						bmh_compID='$bmh_compID' order by bmh_status asc, bmh_createdAt desc"; 
			$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
			$d_counter 	= mysqli_fetch_row($r_counter);

			$q_lbtotal 	= "SELECT IFNULL(SUM(bma.bma_quantity*bma.bma_unitprice), 0) FROM budget_monthallocation as bma, budget_monthheader as bmh 
						WHERE bma.bma_bmhID=bmh.bmh_id and bma.bma_status='approved' and bmh.bmh_year='$bmh_year' and bmh.bmh_month='$bmh_month' 
						and bmh.bmh_compID='$bmh_compID'";
			$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
			$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);

			$q_fatotal 	= "SELECT IFNULL(SUM(bma.bma_quantity*bma.bma_unitprice), 0) FROM budget_monthallocation as bma, budget_monthheader as bmh 
						WHERE bma.bma_bmhID=bmh.bmh_id and bma.bma_status='pending' and bmh.bmh_year='$bmh_year' and bmh.bmh_month='$bmh_month' 
						and bmh.bmh_compID='$bmh_compID'";
			$r_fatotal 	= mysqli_query($confinance,$q_fatotal) or die(mysql_error());
			$d_fatotal 	= mysqli_fetch_row($r_fatotal);

		}
		if($d_counter[0] == 0 || $d_counter[0] == 1){

			$divisioncnt 	= 3;

		}else{

			$counter 		= $d_counter[0] + 1;
			$divisioncnt 	= 12 / $counter;

			if($ovetbudget != 0){
				$ovetbudget 	= round($d_fatotal[0],2);
				$ovepercent 	= ($ovetactual / $ovetbudget) * 100;
				$remainbal 		= round($ovetbudget,2) - round($ovetactual,2);
			}

		}

		if($ovepercent <= 50){
			$textcolor = "success";
		}else if($ovepercent <= 80){
			$textcolor = "primary";
		}else if($ovepercent > 80){
			$textcolor = "danger";
		}

		echo '

			<div class="col-lg-'.$divisioncnt.' col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="text-end mb-2"></p>
                        <!-- <div class="avatar-md mx-auto">
                            <div class="avatar-title bg-light rounded">
                                <img src="../assets/images/companies/img-1.png" alt="" class="avatar-sm p-1">
                            </div>
                        </div> -->
                        <div class="text-center">
                            <i class="ri-funds-line display-5 text-'.$textcolor.'"></i>
                        </div>
                        <div class="text-center">
                            <a href="apps-ecommerce-seller-overview.html"><h5>Total Budget</h5></a>
                            <a href="#">
                            	<p class="text-muted fs-sm mb-0" data-bs-toggle="tooltip" data-bs-placement="top" title="OverAll Remaining Balance">
                            		'.number_format($remainbal,2).'
                            	</p>
                            </a>
                        </div>
                    </div>
                    <div class="row g-0 text-center">
                        <div class="col-lg-6 col">
                            <div class="card-body border-top border-bottom border-end border-dashed">
                                <a href="#"><h5 class="mb-1">'.number_format($d_fatotal[0],2).'</h5></a>
                                <p class="text-muted text-truncate mb-0">For Approval</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col">
                            <div class="card-body border-top border-bottom border-dashed">
                                <a href="#"><h5 class="mb-1">'.number_format($d_lbtotal[0],2).'</h5></a>
                                <p class="text-muted text-truncate mb-0">Approved Budget</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Progress sm -->
                        <div class="progress progress-sm">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-'.$textcolor.'" role="progressbar" style="width: '.round($ovepercent,2).'%;" aria-valuenow="'.round($ovepercent,2).'" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex mt-2">
                            <p class="flex-grow-1 mb-0">Actual : '.number_format($ovetactual,2).'</p>
                            <div class="fw-semibold flex-shrink-0">'.round($ovepercent,2).'%</div>
                        </div>
                    </div>

                </div>
            </div>

		';

		if($d_counter[0] >= 3){

			if($bmh_compID == 0){
				$q_bmonthheader = "SELECT DISTINCT(bmh_source) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
								bmh_compID IN ('$selected_id') order by bmh_status asc, bmh_createdAt desc";

			}else{
				$q_bmonthheader = "SELECT DISTINCT(bmh_source) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' and 
								bmh_compID='$bmh_compID' order by bmh_status asc, bmh_createdAt desc";
			}

			$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
			$d_bmonthheader = mysqli_num_rows($r_bmonthheader);
			if($d_bmonthheader > 0 ){
				while($d_bmonthheader = mysqli_fetch_assoc($r_bmonthheader)) {

					$bmh_source = $d_bmonthheader['bmh_source'];

					if($bmh_compID == 0){

						$q_lbtotal 	= "SELECT IFNULL(SUM(bma.bma_quantity*bma.bma_unitprice), 0) FROM budget_monthallocation as bma, budget_monthheader as bmh 
									WHERE bma.bma_bmhID=bmh.bmh_id and bmh.bmh_compID IN ('$selected_id') and bmh.bmh_source='$bmh_source' and 
									bma.bma_status='approved'"; 
						$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
						$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);
						$totalalloc = $totalalloc + round($d_lbtotal[0],2);

						$q_fatotal 	= "SELECT IFNULL(SUM(bma.bma_quantity*bma.bma_unitprice), 0) FROM budget_monthallocation as bma, budget_monthheader as bmh 
									WHERE bma.bma_bmhID=bmh.bmh_id and bmh.bmh_compID IN ('$selected_id') and bmh.bmh_source='$bmh_source' and 
									bma.bma_status='pending'"; 
						$r_fatotal 	= mysqli_query($confinance,$q_fatotal) or die(mysql_error());
						$d_fatotal 	= mysqli_fetch_row($r_fatotal);
						$tapending 	= $tapending + round($d_fatotal[0],2);

					}else{
						
						$q_lbtotal 	= "SELECT IFNULL(SUM(bma.bma_quantity*bma.bma_unitprice), 0) FROM budget_monthallocation as bma, budget_monthheader as bmh 
									WHERE bma.bma_bmhID=bmh.bmh_id and bmh.bmh_compID='$bmh_compID' and bmh.bmh_source='$bmh_source' and 
									bma.bma_status='approved'"; 
						$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
						$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);
						$totalalloc = $totalalloc + round($d_lbtotal[0],2);

						$q_fatotal 	= "SELECT IFNULL(SUM(bma.bma_quantity*bma.bma_unitprice), 0) FROM budget_monthallocation as bma, budget_monthheader as bmh 
									WHERE bma.bma_bmhID=bmh.bmh_id and bmh.bmh_compID='$bmh_compID' and bmh.bmh_source='$bmh_source' and 
									bma.bma_status='pending'"; 
						$r_fatotal 	= mysqli_query($confinance,$q_fatotal) or die(mysql_error());
						$d_fatotal 	= mysqli_fetch_row($r_fatotal);
						$tapending 	= $tapending + round($d_fatotal[0],2);

					}
						

					$ovetactual = 0;
					$ovetbudget = 0;
					$ovepercent = 0;
					$remainbal 	= 0;

					if($ovetbudget != 0){
						$ovetbudget = round($d_fatotal[0],2);
						$ovepercent = ($ovetactual / $ovetbudget) * 100;
						$remainbal 	= round($ovetbudget,2) - round($ovetactual,2);
					}

					if($ovepercent <= 50){
						$textcolor = "success";
					}else if($ovepercent <= 80){
						$textcolor = "primary";
					}else if($ovepercent > 80){
						$textcolor = "danger";
					}

					echo '

						<div class="col-lg-'.$divisioncnt.' col-md-6">
	                        <div class="card">

	                            <div class="card-body">
	                                <p class="text-end mb-2"></p>
	                                <!-- <div class="avatar-md mx-auto">
	                                    <div class="avatar-title bg-light rounded">
	                                        <img src="../assets/images/companies/img-1.png" alt="" class="avatar-sm p-1">
	                                    </div>
	                                </div> -->
	                                <div class="text-center">
	                                    <i class="ri-funds-line display-5 text-'.$textcolor.'"></i>
	                                </div>
	                                <div class="text-center">
	                                    <a href="apps-ecommerce-seller-overview.html"><h5>'.ucwords($d_bmonthheader['bmh_source']).' Budget</h5></a>
	                                    <a href="#">
	                                    	<p class="text-muted fs-sm mb-0" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($d_bmonthheader['bmh_source']).' Remaining Balance">'.number_format($remainbal,2).'
			                            	</p>
			                            </a>
	                                </div>
	                            </div>
	                            <div class="row g-0 text-center">
	                                <div class="col-lg-6 col">
	                                    <div class="card-body border-top border-bottom border-end border-dashed">
	                                        <a href="#"><h5 class="mb-1">'.number_format($d_fatotal[0],2).'</h5></a>
	                                        <p class="text-muted text-truncate mb-0">For Approval</p>
	                                    </div>
	                                </div>
	                                <div class="col-lg-6 col">
	                                    <div class="card-body border-top border-bottom border-dashed">
	                                        <a href="#"><h5 class="mb-1">'.number_format($d_lbtotal[0],2).'</h5></a>
	                                        <p class="text-muted text-truncate mb-0">Approved Budget</p>
	                                    </div>
	                                </div>
	                            </div>
	                            <div class="card-body">
	                            	<div class="progress progress-sm">
	                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-'.$textcolor.'" role="progressbar" style="width: '.round($ovepercent,2).'%;" aria-valuenow="'.round($ovepercent,2).'" aria-valuemin="0" aria-valuemax="100"></div>
	                                </div>
	                                <div class="d-flex mt-2">
	                                    <p class="flex-grow-1 mb-0">Actual : '.number_format($ovetactual,2).'</p>
	                                    <div class="fw-semibold flex-shrink-0">'.round($ovepercent,2).'%</div>
	                                </div>
	                            </div>

	                        </div>
	                    </div>

					';
					
				}
			}
			
		}

			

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