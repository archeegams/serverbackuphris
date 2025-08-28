<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	header('Content-Type: text/html; charset=utf-8');
	$currentDate 		= date('Y-m-d');
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configCategory 	= $_SESSION['config_category'];
	$mdep_createdBy 	= $_SESSION['hris_EmpID'];
	$mdep_createdAt 	= date('Y/m/d H:i:s');
	$mdep_modifiedBy 	= $_SESSION['hris_EmpID'];
	$mdep_modifiedAt	= date('Y/m/d H:i:s');
	$totaldaysinservice = $_SESSION['totaldaysinservice'];
	$budgetcompID 		= $_SESSION['company_id'];
	$userdepartmentID 	= $_SESSION['hris_departmentID'];

	function ordinal($i) { // PHP 5.2 and later
		return($i.(($j=abs($i)%100)>10&&$j<14?'th':(($j%=10)>0&&$j<4?['st', 'nd', 'rd'][$j-1]:'th')));
	}


	if($master_key === 'listofbudgetcategory'){

		$bmh_month 		= date('m') + 1;
		if($bmh_month == 13){
			$bmh_year 	= date('Y') + 1;
			$bmh_month 	= "01";
		}else{
			$bmh_year 	= date('Y');
		}
		echo '<option value="allbudget">All Budget</option></option>';
		$q_bmonthheader = "SELECT DISTINCT(bmh_source) FROM budget_monthheader WHERE bmh_year='$bmh_year' and bmh_month='$bmh_month' 
						order by bmh_status asc";
		$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		$d_bmonthheader = mysqli_num_rows($r_bmonthheader);
		if($d_bmonthheader > 0 ){
			while($d_bmonthheader = mysqli_fetch_assoc($r_bmonthheader)) {
				echo '<option value="'.$d_bmonthheader['bmh_source'].'">'.ucwords($d_bmonthheader['bmh_source']).' Budget</option>';
			}
		}

	}


	if($master_key === 'listofmasterfilecompanylinkstandalone'){
		
		echo '<option id="0">No Available Link Company</option>';

	}

	if($master_key === 'listofmasterfilecompanylink'){

		$q_company 	= "SELECT * FROM company WHERE comp_category IN ('admin','standalone') and comp_status='active'";
		$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company 	= mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}else{
			echo '<option id="0">No Available Link Company</option>';
		}

	}

	if($master_key === 'headerLink'){

		$idheaderCompany = $_SESSION['idheaderCompany'];

		if($idheaderCompany == 3){
			$headerLink = "../../../motormate_hrms/dist/printHeader/header_cdo2cycles.png";
		}else if($idheaderCompany == 15){
			$headerLink = "../../../motormate_hrms/dist/printHeader/header_mbc.png";
		}else{
			$headerLink = "../../../motormate_hrms/dist/printHeader/header_motormate.png";
		}

		echo $headerLink;

	}

	if($master_key === 'listofmasterfilecompanysignatoryfirst'){

		$counter = 0;

		if($configCategory === "boardofdirector"){

			$q_bsignatory = "SELECT * FROM budget_signatory WHERE bsign_signEmpID='$hris_EmpID' order by bsign_compID asc limit 0,1";
			$r_bsignatory = mysqli_query($confinance,$q_bsignatory) or die(mysql_error());
			$d_bsignatory = mysqli_num_rows($r_bsignatory);
			if($d_bsignatory > 0 ){
				while($d_bsignatory = mysqli_fetch_assoc($r_bsignatory)) {
					$bsign_compID = $d_bsignatory['bsign_compID'];
					$bsign_cutoff = $d_bsignatory['bsign_cutoff'];

					$q_company 	= "SELECT * FROM company WHERE comp_id='$bsign_compID' and comp_status='active'";
					$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
					$d_company 	= mysqli_num_rows($r_company);
					if($d_company > 0 ){
						while($d_company = mysqli_fetch_assoc($r_company)) {
							$counter = $counter + 1;
							echo $d_company['comp_id'].'*+*+*'.$bsign_cutoff.'*+*+*'.ordinal($bsign_cutoff);
						}
					}
				}
			}

		}else if($configCategory === "superadministrator"){

			$q_bsignatory = "SELECT * FROM budget_signatory order by bsign_compID asc limit 0,1";
			$r_bsignatory = mysqli_query($confinance,$q_bsignatory) or die(mysql_error());
			$d_bsignatory = mysqli_num_rows($r_bsignatory);
			if($d_bsignatory > 0 ){
				while($d_bsignatory = mysqli_fetch_assoc($r_bsignatory)) {
					$bsign_compID = $d_bsignatory['bsign_compID'];
					$bsign_cutoff = $d_bsignatory['bsign_cutoff'];

					$q_company 	= "SELECT * FROM company WHERE comp_id='$bsign_compID' and comp_status='active'";
					$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
					$d_company 	= mysqli_num_rows($r_company);
					if($d_company > 0 ){
						while($d_company = mysqli_fetch_assoc($r_company)) {
							$counter = $counter + 1;
							echo $d_company['comp_id'].'*+*+*'.$bsign_cutoff.'*+*+*'.ordinal($bsign_cutoff);
						}
					}
				}
			}

		}else{

			if($config_area === "mgc"){

				$q_company = "SELECT * FROM company WHERE comp_status='active'";
				

			}else if($config_area === "affiliates"){

				$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

				if($d_rcount[0] == 1){

					$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
					$d_sbranch = mysqli_num_rows($r_sbranch);
					if($d_sbranch > 0 ){
						while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
							$get_branchid = $d_sbranch['conreq_compID'];
						}
					}
					$selected_id = $get_branchid;

				}else{

					$get_branchid = '';
					$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
					$d_sbranch = mysqli_num_rows($r_sbranch);
					if($d_sbranch > 0 ){
						while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
							$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
						}
					}
					$get_branch 	= substr($get_branchid, 1);
					$branchid_array = array_map('intval', explode(',', $get_branch));
					$selected_id 	= implode("','", $branchid_array);

				}

				$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
							comp_status='active'";

			}

			$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
			$d_company = mysqli_num_rows($r_company);
			if($d_company > 0 ){
				while($d_company = mysqli_fetch_assoc($r_company)) {
					$counter = $counter + 1;
					echo $d_company['comp_id'].'*+*+*0*+*+*0';
				}
			}

		}

		if($counter == 0){
			echo '0*+*+*0*+*+*Unknown';
		}

	}

	if($master_key === 'listofmasterfilecompanysignatory'){

		$counter = 0;
		
		echo '<option id="0*+*+*0*+*+*All Budget Allocation">All Budget Allocation</option>';

		if($configCategory === "boardofdirector"){

			$q_bsignatory = "SELECT * FROM budget_signatory WHERE bsign_signEmpID='$hris_EmpID' order by bsign_compID asc";
			$r_bsignatory = mysqli_query($confinance,$q_bsignatory) or die(mysql_error());
			$d_bsignatory = mysqli_num_rows($r_bsignatory);
			if($d_bsignatory > 0 ){
				while($d_bsignatory = mysqli_fetch_assoc($r_bsignatory)) {
					$bsign_compID = $d_bsignatory['bsign_compID'];
					$bsign_cutoff = $d_bsignatory['bsign_cutoff'];

					$q_company 	= "SELECT * FROM company WHERE comp_id='$bsign_compID' and comp_status='active'";
					$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
					$d_company 	= mysqli_num_rows($r_company);
					if($d_company > 0 ){
						while($d_company = mysqli_fetch_assoc($r_company)) {
							$counter = $counter + 1;
							echo '<option id="'.$d_company['comp_id'].'*+*+*'.$bsign_cutoff.'*+*+*'.ordinal($bsign_cutoff).'">'.
								ucwords(strtolower($d_company['comp_name'])).'</option>';
						}
					}
				}
			}

		}else if($configCategory === "superadministrator"){

			$q_bsignatory = "SELECT * FROM budget_signatory order by bsign_compID asc";
			$r_bsignatory = mysqli_query($confinance,$q_bsignatory) or die(mysql_error());
			$d_bsignatory = mysqli_num_rows($r_bsignatory);
			if($d_bsignatory > 0 ){
				while($d_bsignatory = mysqli_fetch_assoc($r_bsignatory)) {
					$bsign_compID = $d_bsignatory['bsign_compID'];
					$bsign_cutoff = $d_bsignatory['bsign_cutoff'];

					$q_company 	= "SELECT * FROM company WHERE comp_id='$bsign_compID' and comp_status='active'";
					$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
					$d_company 	= mysqli_num_rows($r_company);
					if($d_company > 0 ){
						while($d_company = mysqli_fetch_assoc($r_company)) {
							$counter = $counter + 1;
							echo '<option id="'.$d_company['comp_id'].'*+*+*'.$bsign_cutoff.'*+*+*'.ordinal($bsign_cutoff).'">'.
								ucwords(strtolower($d_company['comp_name'])).'</option>';
						}
					}
				}
			}

		}else{

			if($config_area === "mgc"){

				$q_company = "SELECT * FROM company WHERE comp_status='active'";
				
			}else if($config_area === "affiliates"){

				$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

				if($d_rcount[0] == 1){

					$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
					$d_sbranch = mysqli_num_rows($r_sbranch);
					if($d_sbranch > 0 ){
						while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
							$get_branchid = $d_sbranch['conreq_compID'];
						}
					}
					$selected_id = $get_branchid;

				}else{

					$get_branchid = '';
					$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
					$d_sbranch = mysqli_num_rows($r_sbranch);
					if($d_sbranch > 0 ){
						while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
							$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
						}
					}
					$get_branch 	= substr($get_branchid, 1);
					$branchid_array = array_map('intval', explode(',', $get_branch));
					$selected_id 	= implode("','", $branchid_array);

				}

				$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
							comp_status='active'";

			}

			$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
			$d_company = mysqli_num_rows($r_company);
			if($d_company > 0 ){
				while($d_company = mysqli_fetch_assoc($r_company)) {
					$counter = $counter + 1;
					echo '<option id="'.$d_company['comp_id'].'*+*+*0*+*+*0">'.
						ucwords(strtolower($d_company['comp_name'])).'</option>';
				}
			}
		}

		// if($counter == 0){
		// 	echo '<option id="0*+*+*0*+*+*Unknown">NO AVAILABLE COMPANY</option>';
		// }

	}

	if($master_key === 'listofmasterfilecompany'){

		echo '<option id="0">SELECT COMPANY</option>';

		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";
			

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_status='active'";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}

	}

	if($master_key === 'idCompany'){

		echo '<option id="0">SELECT COMPANY</option>';

		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";
			

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_status='active'";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}else{
			
		}

	}

	if($master_key === 'idBranch'){

		echo '<option selected id="0">Select Your Branch</option>';
		$comp_id 	= $_POST["comp_id"];
		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active' 
					order by branch_name asc";
		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		$d_branch 	= mysqli_num_rows($r_branch);
		if($d_branch > 0 ){
			while($d_branch = mysqli_fetch_assoc($r_branch)) {
				echo '<option id="'.$d_branch['branch_id'].'">'.strtoupper($d_branch['branch_name']).'</option>';
	    	}
		}

	}

	if($master_key === 'idBranchArea'){

		echo '<option selected id="0">Select Your Branch Area</option>';
		$q_mbranchArea 	= "SELECT * FROM brancharea order by ba_area asc";
		$r_mbranchArea 	= mysqli_query($conhris,$q_mbranchArea) or die(mysql_error());
		$d_mbranchArea 	= mysqli_num_rows($r_mbranchArea);
		if($d_mbranchArea > 0 ){
			while($d_mbranchArea = mysqli_fetch_assoc($r_mbranchArea)) {
				echo '<option id="'.$d_mbranchArea['ba_id'].'">'.strtoupper($d_mbranchArea['ba_area']).'</option>';
	    	}
		}

	}


	if($master_key === 'idCompanydropdown'){

		echo '

			<a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="fw-semibold text-uppercase fs-12">SELECT COMPANY<i class="mdi mdi-chevron-down ms-1"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end" >
                
		';

		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";
			

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_status='active'";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				// echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
				echo '<button id="'.$d_company['comp_id'].'" class="dropdown-item sort">'.strtoupper($d_company['comp_name']).'</button>';
			}
		}

		echo '<div>';

	}

	if($master_key === 'idYear'){

		for ($x = date('Y'); $x >= 2013; $x--) {

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}

	if($master_key === 'selectlistofmasterfileYears'){
		for ($x = date('Y'); $x >= 2013; $x--) {
			echo '<option value="'.$x.'">'.$x.'</option>';
		}
	}

	if($master_key === 'showplusyeardate'){
		$numberofTerm 	= $_POST['numberofTerm'];
		$periodstarted 	= date('Y-m-d', strtotime("+".$numberofTerm." months", strtotime($_POST["periodstarted"])));
		echo date('d M, Y', strtotime("-1 day", strtotime($periodstarted)));
	}

	if($master_key === 'idYearBudget'){

		$getmonth = date('m');
		if($getmonth == 12){
			$getYear = date('Y') + 1;
		}else{
			$getYear = date('Y');
		}
		for ($x = $getYear; $x >= 2024; $x--) {
			echo '<option value="'.$x.'">'.$x.'</option>';
		}

	}

	if($master_key === 'idSpanYear'){

		echo '<option value="Select Year">Select Year</option>';

		for ($x = date('Y'); $x >= 1992; $x--) {

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}

	if($master_key === 'listofmasterfileYears'){

		for ($x = date('Y'); $x >= 2024; $x--) {

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}

	if($master_key === 'listofmasterfileMonths'){

		$getYear 	= date('Y');
		$periodYear = $_POST['idTodayYear'];

		if($periodYear == $getYear){
			$getMonth = date('m');
		}else{
			$getMonth = 12;
		}

		if($periodYear == 0){
			echo '<option value="0">MONTH</option>';
		}else{
			// echo '<option value="0">MONTH</option>';
			for ($i = 1; $i <= $getMonth; $i++) {

	        	$month 		= date('F', mktime(0, 0, 0, $i, 10)); 
	        	$monthID 	= str_pad($i, 2, '0', STR_PAD_LEFT); 

	    		echo '<option value="'.$monthID.'">'.strtoupper($month).'</option>';
	        }

		}   

	}

	if($master_key === 'listofmasterfileYearsplusonetransfer'){

		$getMonth 	= date('m');
		$getCurrent = date('Y');
		$getYear 	= $getCurrent;
		if($getMonth == 12){
			$getYear = $getYear + 1;
		}
		for ($x = $getYear; $x >= $getCurrent; $x--) {

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}

	if($master_key === 'listofmasterfileMonthsplusonetransfer'){

		$getYear 	= date('Y');
		$periodYear = $_POST['idTodayYear'];
		$getCurrent = date('m');

		if($periodYear > $getYear){
			$getMonth = 0;
		}else if($periodYear == $getYear){
			$getMonth = date('m');
		}else{
			$getMonth = 12;
		}

		if($periodYear == 0){

			echo '<option value="0">MONTH</option>';

		}else{

			if($getMonth != 12){
				$getMonth = $getMonth + 1;
			}
			if($getCurrent == 12){
				echo '<option value="'.$getMonth.'">'.strtoupper(date('F', mktime(0, 0, 0, $getMonth, 10))).'</option>';
			}else{
				for ($i = $getMonth; $i >= $getCurrent; $i--) {

		        	$month 		= date('F', mktime(0, 0, 0, $i, 10)); 
		        	$monthID 	= str_pad($i, 2, '0', STR_PAD_LEFT); 

		    		echo '<option value="'.$monthID.'">'.strtoupper($month).'</option>';
		        }
			}

		}

		echo '*+*+*'.str_pad($getMonth, 2, '0', STR_PAD_LEFT);

	}

	if($master_key === 'listofmasterfileYearsplusone'){

		$getMonth 	= date('m');
		$getYear 	= date('Y');
		if($getMonth == 12){
			$getYear = $getYear + 1;
		}
		for ($x = $getYear; $x >= 2024; $x--) {

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}

	if($master_key === 'listofmasterfileMonthsplusone'){

		$getYear 	= date('Y');
		$periodYear = $_POST['idTodayYear'];

		if($periodYear > $getYear){
			$getMonth = 0;
		}else if($periodYear == $getYear){
			$getMonth = date('m');
		}else{
			$getMonth = 12;
		}

		if($periodYear == 0){

			echo '<option value="0">MONTH</option>';

		}else{

			if($getMonth != 12){
				$getMonth = $getMonth + 1;
			}
			
			for ($i = $getMonth; $i >= 1; $i--) {

	        	$month 		= date('F', mktime(0, 0, 0, $i, 10)); 
	        	$monthID 	= str_pad($i, 2, '0', STR_PAD_LEFT); 

	    		echo '<option value="'.$monthID.'">'.strtoupper($month).'</option>';
	        }

		}

		echo '*+*+*'.str_pad($getMonth, 2, '0', STR_PAD_LEFT);

	}

	if($master_key === 'listofmasterfilePeriodPayroll'){

		$idTodayYear 	= $_POST['idTodayYear'];
		$idTodayMonth 	= $_POST['idTodayMonth'];

		$quencina 	= date("Y-m-d", strtotime($idTodayYear.'-'.$idTodayMonth.'-15'));
		$qlastday 	= date("Y-m-t", strtotime($quencina));

		if($idTodayYear == 0){
			echo '<option value="0">PAYROLL</option>';
		}else{
			echo '<option value="all">PAYROLL</option>';
			echo '<option value="'.date('d', strtotime($quencina)).'">'.strtoupper(date('M d, Y', strtotime($quencina))).'</option>';
			echo '<option value="'.date('d', strtotime($qlastday)).'">'.strtoupper(date('M d, Y', strtotime($qlastday))).'</option>';
		}  

		// if($periodYear == $getYear){
		// 	$getMonth = date('m');
		// }else{
		// 	$getMonth = 12;
		// }

		// if($periodYear == 0){
		// 	echo '<option value="0">MONTH</option>';
		// }else{
		// 	// echo '<option value="0">MONTH</option>';
		// 	for ($i = 1; $i <= $getMonth; $i++) {

	    //     	$month 		= date('F', mktime(0, 0, 0, $i, 10)); 
	    //     	$monthID 	= str_pad($i, 2, '0', STR_PAD_LEFT); 

	    // 		echo '<option value="'.$monthID.'">'.strtoupper($month).'</option>';
	    //     }

		// }   

	}


	if($master_key === 'listofmasterfilePeriodCover'){

		$getYear 	= date('Y');
		$periodYear = $_POST['idTodayYear'];

		if($periodYear == $getYear){
			$getMonth = date('m');
		}else{
			$getMonth = 12;
		}

		if($periodYear == 0){
			echo '<option value="0">MONTH</option>';
		}else{
			// echo '<option value="0">MONTH</option>';
			for ($i = 1; $i <= $getMonth; $i++) {

	        	$month 		= date('F', mktime(0, 0, 0, $i, 10)); 
	        	$monthID 	= str_pad($i, 2, '0', STR_PAD_LEFT); 

	    		echo '<option value="'.$monthID.'">'.strtoupper($month).'</option>';
	        }

		}   

	}

	if($master_key === 'selectlistofmasterfilegovernment'){

		echo '<option id="0">ALL GOVERNMENT AGENCY</option>';
		$q_mgovernment 	= "SELECT * FROM masterfile_government WHERE mgov_status='active' and mgov_day!=0 order by mgov_id asc";
		$r_mgovernment 	= mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
		$d_mgovernment 	= mysqli_num_rows($r_mgovernment);
		if($d_mgovernment > 0 ){
			while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
				echo '<option id="'.$d_mgovernment['mgov_id'].'">'.strtoupper($d_mgovernment['mgov_particular']).'</option>';
			}
		}

	}

	if($master_key === 'selectlistofmasterfilegovernmentloanassistance'){

		// echo '<option id="0">ALL GOVERNMENT AGENCY</option>';
		$q_mgovernment 	= "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege='hrhealthbenefits' and mdfo_status='active'";
		$r_mgovernment 	= mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
		$d_mgovernment 	= mysqli_num_rows($r_mgovernment);
		if($d_mgovernment > 0 ){
			while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
				echo '<option id="'.$d_mgovernment['mdfo_id'].'">'.strtoupper($d_mgovernment['mdfo_particular']).'</option>';
			}
		}

	}

	if($master_key === 'selectlistofmasterfilepayrollforout'){

		// echo '<option id="0">ALL GOVERNMENT AGENCY</option>';
		$q_mgovernment 	= "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege IN ('hrpayroll','hrmanager') and mdfo_category='forout' 
						and mdfo_status='active' order by mdfo_particular asc";
		$r_mgovernment 	= mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
		$d_mgovernment 	= mysqli_num_rows($r_mgovernment);
		if($d_mgovernment > 0 ){
			while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
				echo '<option id="'.$d_mgovernment['mdfo_id'].'">'.strtoupper($d_mgovernment['mdfo_particular']).'</option>';
			}
		}

	}

	if($master_key === 'selectlistofmasterfilepayrollforinternal'){

		// echo '<option id="0">ALL GOVERNMENT AGENCY</option>';
		$q_mgovernment 	= "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege NOT IN ('hrhealthbenefits') and mdfo_category='internal' 
						and mdfo_status='active' order by mdfo_particular asc";
		$r_mgovernment 	= mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
		$d_mgovernment 	= mysqli_num_rows($r_mgovernment);
		if($d_mgovernment > 0 ){
			while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
				echo '<option id="'.$d_mgovernment['mdfo_id'].'">'.strtoupper($d_mgovernment['mdfo_particular']).'</option>';
			}
		}

	}




	if($master_key === 'listofmasterfileYearsLength'){

		$wstatus 	= $_POST['wstatus'];
		$idYearNum 	= $_POST['idYearNum'];

		// if($wstatus === 'Active'){
		// 	$idYearNum = date('Y');
		// }else{
		// 	$idYearNum = date('Y');
		// }

		for ($x = date('Y'); $x >= $idYearNum; $x--) {

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}
	

	if($master_key === 'listofmasterfileTerms'){

		for ($x = 1; $x <= 180; $x++){

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}

	if($master_key === 'listofmasterfileTermsoneyear'){

		for ($x = 1; $x <= 12; $x++){

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}

	if($master_key === 'listofmasterfiledeductionout'){

		if($configCategory === "superadministrator"){

			$q_mdeductionio = "SELECT * FROM masterfile_deductionout WHERE mdfo_status='active' order by mdfo_particular asc";

		}else if($configCategory === "hrmanager"){

			$q_mdeductionio = "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege NOT IN ('hrhealthbenefits','hrtimekeeping') 
							and mdfo_status='active' order by mdfo_particular asc";

		}else if($configCategory === "hrhealthbenefits"){

			$q_mdeductionio = "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege='hrhealthbenefits' and mdfo_status='active' 
							order by mdfo_particular asc";

		}else if($configCategory === "hrtimekeeping"){

			$q_mdeductionio = "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege IN ('hrtimekeeping','hrhealthbenefits') and 
							mdfo_status='active' order by mdfo_particular asc";

		}else if($configCategory === "hrpayroll"){

			$q_mdeductionio = "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege NOT IN ('hrhealthbenefits','hrtimekeeping') 
							and mdfo_status='active' order by mdfo_particular asc";

		}else{
			$q_mdeductionio = "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege='$configCategory' and mdfo_status='active' 
							order by mdfo_particular asc";
		}
		$r_mdeductionio = mysqli_query($conhris,$q_mdeductionio) or die(mysql_error());
		$d_mdeductionio = mysqli_num_rows($r_mdeductionio);
		if($d_mdeductionio > 0 ){
			while($d_mdeductionio = mysqli_fetch_assoc($r_mdeductionio)) {
				echo '<option id="'.$d_mdeductionio['mdfo_id'].'">'.
					strtoupper(htmlspecialchars_decode($d_mdeductionio['mdfo_particular'], ENT_QUOTES)).'</option>';
			}
		}else{
			echo '<option id="0">NO AVAILABLE</option>';
		}

	}

	if($master_key === 'listofmasterfiledeductionoutbenefits'){

		$q_mdeductionio = "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege='hrhealthbenefits' and mdfo_id IN (7,11) and 
						mdfo_status='active' order by mdfo_particular asc";
		$r_mdeductionio = mysqli_query($conhris,$q_mdeductionio) or die(mysql_error());
		$d_mdeductionio = mysqli_num_rows($r_mdeductionio);
		if($d_mdeductionio > 0 ){
			while($d_mdeductionio = mysqli_fetch_assoc($r_mdeductionio)) {
				echo '<option id="'.$d_mdeductionio['mdfo_id'].'">'.
					strtoupper(htmlspecialchars_decode($d_mdeductionio['mdfo_particular'], ENT_QUOTES)).'</option>';
			}
		}else{
			echo '<option id="0">NO AVAILABLE</option>';
		}

	}

	if($master_key === 'listofmasterfiledeductionoutbenefitshmoInsurance'){

		$q_mdeductionio = "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege='hrhealthbenefits' and mdfo_id IN (22) and 
						mdfo_status='active' order by mdfo_particular asc";
		$r_mdeductionio = mysqli_query($conhris,$q_mdeductionio) or die(mysql_error());
		$d_mdeductionio = mysqli_num_rows($r_mdeductionio);
		if($d_mdeductionio > 0 ){
			while($d_mdeductionio = mysqli_fetch_assoc($r_mdeductionio)) {
				echo '<option id="'.$d_mdeductionio['mdfo_id'].'">'.
					strtoupper(htmlspecialchars_decode($d_mdeductionio['mdfo_particular'], ENT_QUOTES)).'</option>';
			}
		}else{
			echo '<option id="0">NO AVAILABLE</option>';
		}

	}

	if($master_key === 'listofmasterfiledeductionoutacctg'){

		$q_mdeductionio = "SELECT * FROM masterfile_deductionout WHERE mdfo_privilege='internalaccounting' and mdfo_status='active' 
						order by mdfo_id asc";
		$r_mdeductionio = mysqli_query($conhris,$q_mdeductionio) or die(mysql_error());
		$d_mdeductionio = mysqli_num_rows($r_mdeductionio);
		if($d_mdeductionio > 0 ){
			while($d_mdeductionio = mysqli_fetch_assoc($r_mdeductionio)) {
				echo '<option id="'.$d_mdeductionio['mdfo_id'].'">'.
					strtoupper(htmlspecialchars_decode($d_mdeductionio['mdfo_particular'], ENT_QUOTES)).'</option>';
			}
		}else{
			echo '<option id="0">NO AVAILABLE</option>';
		}

	}

	if($master_key === 'listofmasterfileatmnumber'){

		// echo '<option id="0">Select Your Bank Name</option>';
		$q_mbankName = "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_status asc, mbn_particular asc";
		$r_mbankName = mysqli_query($conhris,$q_mbankName) or die(mysql_error());
		$d_mbankName = mysqli_num_rows($r_mbankName);
		if($d_mbankName > 0 ){
			while($d_mbankName = mysqli_fetch_assoc($r_mbankName)) {
				echo '<option id="'.$d_mbankName['mbn_id'].'">'.strtoupper($d_mbankName['mbn_particular']).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfileGovernement'){

		// echo '<option id="0">Select Your Bank Name</option>';
		$q_mgovernment = "SELECT * FROM masterfile_government WHERE mgov_status='active' order by mgov_id asc";
		$r_mgovernment = mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
		$d_mgovernment = mysqli_num_rows($r_mgovernment);
		if($d_mgovernment > 0 ){
			while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
				echo '<option id="'.$d_mgovernment['mgov_id'].'">'.strtoupper($d_mgovernment['mgov_particular']).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfileGovernementfirstresult'){

		$q_mgovernment = "SELECT * FROM masterfile_government WHERE mgov_status='active' order by mgov_id asc limit 0,1";
		$r_mgovernment = mysqli_query($conhris,$q_mgovernment) or die(mysql_error());
		$d_mgovernment = mysqli_num_rows($r_mgovernment);
		if($d_mgovernment > 0 ){
			while($d_mgovernment = mysqli_fetch_assoc($r_mgovernment)) {
				echo $d_mgovernment['mgov_id'];
			}
		}else{
			echo 0;
		}

	}

	if($master_key === 'listofmasterfileHMO'){

		// echo '<option id="0">Select Your Bank Name</option>';
		$q_mhmo = "SELECT * FROM masterfile_benefitshmo WHERE mbh_status='active' order by mbh_id asc";
		$r_mhmo = mysqli_query($conhris,$q_mhmo) or die(mysql_error());
		$d_mhmo = mysqli_num_rows($r_mhmo);
		if($d_mhmo > 0 ){
			while($d_mhmo = mysqli_fetch_assoc($r_mhmo)) {
				echo '<option id="'.$d_mhmo['mbh_id'].'">'.strtoupper(htmlspecialchars_decode($d_mhmo['mbh_particular'], ENT_QUOTES)).'</option>';
			}
		}

	}

	if($master_key === 'showtimekeepingperiodcoverDTR'){

		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='open' order by tkc_id desc limit 0,1";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				
				$tperiodcover 	= $d_tperiodcover['tkc_periodCover'];
				$arrperiodcover = explode(" ",$tperiodcover);
				$tperiodstart 	= date('Y-m-d', strtotime($arrperiodcover[0]));
				$tperiodend 	= date('Y-m-d', strtotime($arrperiodcover[1]));
				$tperiodYear	= date('Y', strtotime($arrperiodcover[0]));
				echo '
					<option id="'.$tperiodstart.'*+*+*'.$tperiodend.'">'.
					strtoupper(date('M d', strtotime($tperiodstart))).' - '.strtoupper(date('M d, Y', strtotime($tperiodend))).'</option>
				';

	    	}
		}else{
			echo '
				<option id="'.date('Y-m-d').'*+*+*'.date('Y-m-d').'">NO PERIOD COVER</option>
			';
		}

	}

	if($master_key === 'selectlistofmasterfilebankcashfirstresult'){

		$q_mbankName = "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_status asc, mbn_particular asc limit 0,1";
		$r_mbankName = mysqli_query($conhris,$q_mbankName) or die(mysql_error());
		$d_mbankName = mysqli_num_rows($r_mbankName);
		if($d_mbankName > 0 ){
			while($d_mbankName = mysqli_fetch_assoc($r_mbankName)) {
				echo $d_mbankName['mbn_id'];
			}
		}else{
			echo 0;
		}

	}

	if($master_key === 'selectlistofmasterfilebankcash'){

		// echo '<option id="0">CASH</option>';
		$q_mbankName = "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_status asc, mbn_particular asc";
		$r_mbankName = mysqli_query($conhris,$q_mbankName) or die(mysql_error());
		$d_mbankName = mysqli_num_rows($r_mbankName);
		if($d_mbankName > 0 ){
			while($d_mbankName = mysqli_fetch_assoc($r_mbankName)) {
				echo '<option id="'.$d_mbankName['mbn_id'].'">'.strtoupper($d_mbankName['mbn_particular']).'</option>';
			}
		}

	}

	if($master_key === 'selectlistofmasterfilebankconverter'){

		echo '<option id="0">ALL CONVERTER</option>';
		$q_mbankName = "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_status asc, mbn_particular asc";
		$r_mbankName = mysqli_query($conhris,$q_mbankName) or die(mysql_error());
		$d_mbankName = mysqli_num_rows($r_mbankName);
		if($d_mbankName > 0 ){
			while($d_mbankName = mysqli_fetch_assoc($r_mbankName)) {
				echo '<option id="'.$d_mbankName['mbn_id'].'">'.strtoupper($d_mbankName['mbn_code']).', '.strtoupper($d_mbankName['mbn_particular']).'</option>';
			}
		}

	}

	if($master_key === 'selectlistofmasterfilecompanyonly'){

		// 
		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_status='active'";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}else{
			echo '<option id="0">SELECT COMPANY</option>';

		}

	}


	if($master_key === 'selectlistofmasterfilecompanyonlyfirstresult'){

		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active' order by comp_id asc limit 0,1";

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_status='active' order by comp_id asc limit 0,1";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo $d_company['comp_id'];
			}
		}else{
			echo 0;
		}

	}


	if($master_key === 'selectlistofmasterfilemaxlimit'){

		$q_hmolimit = "SELECT * FROM masterfile_benefitshmolimit WHERE lim_status='active' order by lim_particular desc";
		$r_hmolimit = mysqli_query($conhris,$q_hmolimit) or die(mysql_error());
		$d_hmolimit	= mysqli_num_rows($r_hmolimit);
		if($d_hmolimit > 0 ){
			while($d_hmolimit = mysqli_fetch_assoc($r_hmolimit)) {
				echo '<option id="'.$d_hmolimit['lim_id'].'">'.number_format($d_hmolimit['lim_particular'],2).'</option>';
			}
		}

	}


	if($master_key === 'selectlistofmasterfilecompanyactive'){

		// echo '<option id="0">SELECT YOUR COMPANY</option>';
		$q_company = "SELECT * FROM company WHERE comp_status='active'";
		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}

	}

	if($master_key === 'selectlistofmasterfilebranch'){

		$comp_id 	= $_POST['comp_id'];
		$q_mbranch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active' order by branch_name asc";
		$r_mbranch 	= mysqli_query($conhris,$q_mbranch) or die(mysql_error());
		$d_mbranch 	= mysqli_num_rows($r_mbranch);
		if($d_mbranch > 0 ){
			while($d_mbranch = mysqli_fetch_assoc($r_mbranch)) {
				echo '<option id="'.$d_mbranch['branch_id'].'">'.strtoupper($d_mbranch['branch_name']).'</option>';
			}
		}else{
			echo '<option id="0">SELECT YOUR BRANCH</option>';
		}

	}

	if($master_key === 'selectlistofmasterfilebranchfirstresult'){

		$comp_id 	= $_POST['comp_id'];
		$q_mbranch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active' order by branch_name asc limit 0,1";
		$r_mbranch 	= mysqli_query($conhris,$q_mbranch) or die(mysql_error());
		$d_mbranch 	= mysqli_num_rows($r_mbranch);
		if($d_mbranch > 0 ){
			while($d_mbranch = mysqli_fetch_assoc($r_mbranch)) {
				echo $d_mbranch['branch_id'];
			}
		}else{
			echo 0;
		}

	}

	if($master_key === 'selectlistofmasterfiledepartment'){

		$branch_id 	= $_POST["branch_id"];
		$comp_id 	= $_POST["comp_id"];
		
		if($comp_id != 0 && $branch_id == 0){
			echo '<option selected id="0">ALL DEPARTMENT</option>';
			$q_tdepartment 	= "SELECT DISTINCT(mdep.mdep_id) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,21) and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and com.comp_id='$comp_id' and br.comp_id=com.comp_id and empd.empd_mdepID=mdep.mdep_id 
							and me.me_mecID IN (1,5) order by mdep.mdep_particular asc";

		}else{
			echo '<option selected id="0">ALL DEPARTMENT</option>';
			$q_tdepartment 	= "SELECT DISTINCT(mdep.mdep_id) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,21) and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and empd.empd_mdepID=mdep.mdep_id
							and me.me_mecID IN (1,5) order by mdep.mdep_particular asc";
		}
		
		$r_tdepartment 	= mysqli_query($conhris,$q_tdepartment) or die(mysql_error());
		$d_tdepartment 	= mysqli_num_rows($r_tdepartment);
		if($d_tdepartment > 0 ){
			while($d_tdepartment = mysqli_fetch_assoc($r_tdepartment)) {

				$departmentid 	= $d_tdepartment['mdep_id'];
				$q_mdepartment = "SELECT * FROM masterfile_department WHERE mdep_id='$departmentid' order by mdep_particular asc";
				$r_mdepartment = mysqli_query($conhris,$q_mdepartment) or die(mysql_error());
				$d_mdepartment = mysqli_num_rows($r_mdepartment);
				if($d_mdepartment > 0 ){
					while($d_mdepartment = mysqli_fetch_assoc($r_mdepartment)) {
						echo '<option id="'.$d_mdepartment['mdep_id'].'">'.strtoupper($d_mdepartment['mdep_particular']).'</option>';
					}
				}

	    	}
		}

	}


	if($master_key === 'selectlistofmasterfiledepartmentonly'){

		$q_mdepartment = "SELECT * FROM masterfile_department WHERE mdep_status='active' order by mdep_particular asc";
		$r_mdepartment = mysqli_query($conhris,$q_mdepartment) or die(mysql_error());
		$d_mdepartment = mysqli_num_rows($r_mdepartment);
		if($d_mdepartment > 0 ){
			while($d_mdepartment = mysqli_fetch_assoc($r_mdepartment)) {
				echo '<option id="'.$d_mdepartment['mdep_id'].'">'.strtoupper($d_mdepartment['mdep_particular']).'</option>';
			}
		}

	}

	if($master_key === 'selectlistofmasterfiledutyhours'){

		if($configCategory === "superadministrator" || $configCategory === "hrtimekeeping" || $configCategory === "hrmanager"){
			$q_mtdutyhours 	= "SELECT * FROM masterfile_tdutyhours WHERE tdh_status='active' order by tdh_timein asc";

		}else if($configCategory === "corporatemanager" && $budgetcompID == 8){
			$q_mtdutyhours 	= "SELECT * FROM masterfile_tdutyhours WHERE tdh_status='active' and 
							tdh_privileges IN ('petronmanager') order by tdh_timein asc";

		}else if($configCategory === "corporatemanager"){
			$q_mtdutyhours 	= "SELECT * FROM masterfile_tdutyhours WHERE tdh_status='active' and 
							tdh_privileges IN ('department_schedule','branch_schedule') order by tdh_timein asc";
		}else{
			$q_mtdutyhours 	= "SELECT * FROM masterfile_tdutyhours WHERE tdh_status='active' and tdh_privileges='branch_schedule' 
							order by tdh_timein asc";
		}

		// $q_mtdutyhours = "SELECT * FROM masterfile_tdutyhours WHERE tdh_status='active' order by tdh_timein asc";
		$r_mtdutyhours = mysqli_query($conhris,$q_mtdutyhours) or die(mysql_error());
		$d_mtdutyhours = mysqli_num_rows($r_mtdutyhours);
		if($d_mtdutyhours > 0 ){
			while($d_mtdutyhours = mysqli_fetch_assoc($r_mtdutyhours)) {
				$tdh_particular = $d_mtdutyhours['tdh_particular'];
				$tdh_timein 	= date('h:iA', strtotime($d_mtdutyhours['tdh_timein']));
				$tdh_timeout 	= date('h:iA', strtotime($d_mtdutyhours['tdh_timeout']));
				$tdh_break 		= $d_mtdutyhours['tdh_break'];
				$tdh_hours 		= $d_mtdutyhours['tdh_hours'];
				if($tdh_break == 0){
					$breaknotation = "out";
				}else{
					$breaknotation = $tdh_break.' hr';
				}
				echo '<option 
						id="'.$d_mtdutyhours['tdh_id'].'*+*+*'.
						$tdh_timein.'*+*+*'.
						$tdh_timeout.'*+*+*'.
						$tdh_break.'*+*+*'.
						$tdh_hours.'">
						'.$tdh_timein.' - '.$tdh_timeout.' with '.$breaknotation.' break, '.$tdh_hours.' hrs, '.
						strtoupper($d_mtdutyhours['tdh_particular']).'</option>';
			}
		}

	}

	if($master_key === 'selectlistofmasterfiledepartmentwithcompany'){


		$comp_id 			= $_POST["comp_id"];
		$q_empdepartment 	= "SELECT * FROM employmentdepartment as edep, masterfile_department as mdep WHERE edep.edep_mdepID=mdep.mdep_id and 
							edep.edep_compID='$comp_id' and edep.edep_status='active' order by mdep.mdep_particular asc";
		$r_empdepartment 	= mysqli_query($conhris,$q_empdepartment) or die(mysql_error());
		$d_empdepartment 	= mysqli_num_rows($r_empdepartment);
		if($d_empdepartment > 0 ){
			while($d_empdepartment = mysqli_fetch_assoc($r_empdepartment)) {
				// $edep_mdepID 	= $d_empdepartment['edep_mdepID'];
				// $q_mdepartment 	= "SELECT * FROM masterfile_department WHERE mdep_id='$edep_mdepID' order by mdep_particular asc";
				// $r_mdepartment 	= mysqli_query($conhris,$q_mdepartment) or die(mysql_error());
				// $d_mdepartment 	= mysqli_num_rows($r_mdepartment);
				// if($d_mdepartment > 0 ){
				// 	while($d_mdepartment = mysqli_fetch_assoc($r_mdepartment)) {
						echo '<option id="'.$d_empdepartment['mdep_id'].'">'.strtoupper($d_empdepartment['mdep_particular']).'</option>';
					// }
				// }
			}
		}

		// $branch_id 		= $_POST["branch_id"];
		// $comp_id 		= $_POST["comp_id"];
		// $q_empdepartment = "SELECT * FROM employmentdepartment WHERE edep_compID='$comp_id' and edep_status='active'";
		// $r_empdepartment = mysqli_query($conhris,$q_empdepartment) or die(mysql_error());
		// $d_empdepartment = mysqli_num_rows($r_empdepartment);
		// if($d_empdepartment > 0 ){
		// 	while($d_empdepartment = mysqli_fetch_assoc($r_empdepartment)) {
		// 		$edep_mdepID 	= $d_empdepartment['edep_mdepID'];
		// 		$q_mdepartment 	= "SELECT * FROM masterfile_department WHERE mdep_id='$edep_mdepID' order by mdep_particular asc";
		// 		$r_mdepartment 	= mysqli_query($conhris,$q_mdepartment) or die(mysql_error());
		// 		$d_mdepartment 	= mysqli_num_rows($r_mdepartment);
		// 		if($d_mdepartment > 0 ){
		// 			while($d_mdepartment = mysqli_fetch_assoc($r_mdepartment)) {
		// 				echo '<option id="'.$d_mdepartment['mdep_id'].'">'.strtoupper($d_mdepartment['mdep_particular']).'</option>';
		// 			}
		// 		}
		// 	}
		// }

	}

	if($master_key === 'selectlistofmasterfiledivision'){

		// echo '<option id="0">DIVISION</option>';
		$comp_id 		= $_POST["comp_id"];
		$q_empdivision 	= "SELECT * FROM employmentdivision as ediv, masterfile_division as mdiv WHERE ediv.ediv_mdivID=mdiv.mdiv_id and 
						ediv.ediv_compID='$comp_id' and ediv.ediv_status='active' order by mdiv.mdiv_particular asc";
		$r_empdivision 	= mysqli_query($conhris,$q_empdivision) or die(mysql_error());
		$d_empdivision 	= mysqli_num_rows($r_empdivision);
		if($d_empdivision > 0 ){
			while($d_empdivision = mysqli_fetch_assoc($r_empdivision)) {
				// $ediv_mdivID = $d_empdivision['ediv_mdivID'];
				echo '<option id="'.$d_empdivision['mdiv_id'].'">'.strtoupper($d_empdivision['mdiv_particular']).'</option>';
				// $q_mdvision = "SELECT * FROM masterfile_division WHERE mdiv_id='$ediv_mdivID' and mdiv_status='active'";
				// $r_mdvision = mysqli_query($conhris,$q_mdvision) or die(mysql_error());
				// $d_mdvision = mysqli_num_rows($r_mdvision);
				// if($d_mdvision > 0 ){
				// 	while($d_mdvision = mysqli_fetch_assoc($r_mdvision)) {
						
				// 	}
				// }

			}
		}
		// $q_empdivision 	= "SELECT * FROM employmentdivision WHERE ediv_compID='$comp_id' and ediv_status='active'";
		// $r_empdivision 	= mysqli_query($conhris,$q_empdivision) or die(mysql_error());
		// $d_empdivision 	= mysqli_num_rows($r_empdivision);
		// if($d_empdivision > 0 ){
		// 	while($d_empdivision = mysqli_fetch_assoc($r_empdivision)) {
		// 		$ediv_mdivID = $d_empdivision['ediv_mdivID'];

		// 		$q_mdvision = "SELECT * FROM masterfile_division WHERE mdiv_id='$ediv_mdivID' and mdiv_status='active'";
		// 		$r_mdvision = mysqli_query($conhris,$q_mdvision) or die(mysql_error());
		// 		$d_mdvision = mysqli_num_rows($r_mdvision);
		// 		if($d_mdvision > 0 ){
		// 			while($d_mdvision = mysqli_fetch_assoc($r_mdvision)) {
		// 				echo '<option id="'.$d_mdvision['mdiv_id'].'">'.strtoupper($d_mdvision['mdiv_particular']).'</option>';
		// 			}
		// 		}

		// 	}
		// }

	}

	if($master_key === 'selectlistofmasterfiledivisiononly'){

		$q_mdvision = "SELECT * FROM masterfile_division WHERE mdiv_status='active'";
		$r_mdvision = mysqli_query($conhris,$q_mdvision) or die(mysql_error());
		$d_mdvision = mysqli_num_rows($r_mdvision);
		if($d_mdvision > 0 ){
			while($d_mdvision = mysqli_fetch_assoc($r_mdvision)) {
				echo '<option id="'.$d_mdvision['mdiv_id'].'">'.strtoupper($d_mdvision['mdiv_particular']).'</option>';
			}
		}

	}


	if($master_key === 'selectlistofmasterfilecompanyonlyDTR'){

		echo '<option id="0">SELECT YOUR COMPANY</option>';
		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_status='active'";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}

	}



	if($master_key === 'showlistofmasterfileemployeewithdepartment'){

		$comp_id 	= $_POST["comp_id"];
		$branch_id 	= $_POST["branch_id"];
		$dep_ID 	= $_POST["dep_ID"];
		$closecounter 	= 0;

		if($dep_ID == 0){
			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) order by me.lname asc";
		}else{
			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) and mdep.mdep_id='$dep_ID' order by me.lname asc";
		}

		$r_memployeecnt = mysqli_query($conhris,$q_memployeecnt) or die(mysql_error());
		$d_memployeecnt = mysqli_fetch_row($r_memployeecnt);
		$memployeecnt 	= $d_memployeecnt[0];

		if($memployeecnt == 0){
			$height = "260";
		}else if($memployeecnt <= 7){
			$height = $memployeecnt * 58.3;
		}else{
			$height = "453";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($dep_ID == 0){

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) order by me.lname asc";

			}else{

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) and mdep.mdep_id='$dep_ID' order by me.lname asc";

			}

			$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee 	= mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					if($d_memployee['MName'] === ""){
						$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
					}else{
						$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
					}
					$EmpID 	= $d_memployee['EmpID'];
					$AppID 	= $d_memployee['me_appID'];
					$compID = $d_memployee['comp_id'];
					$mpos_particular= strtoupper($d_memployee['mpos_particular']);
					
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= str_replace(" - ", "-", $employeeName);
				    $hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

					if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
						$CallSign 	= '';
					}else{
						$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
					}

					$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					}else{
						$imagesource = "../../motormate_hrms/dist/img/temp.png";
					}


					$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='open' order by tkc_id desc limit 0,1";
					$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
					$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
					if($d_tperiodcover > 0 ){
						while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
							
							$tperiodcover 	= $d_tperiodcover['tkc_periodCover'];
							$arrperiodcover = explode(" ",$tperiodcover);
							$tperiodstart 	= date('Y-m-d', strtotime($arrperiodcover[0]));
							$tperiodend 	= date('Y-m-d', strtotime($arrperiodcover[1]));

							$periodDay		= date('d', strtotime($arrperiodcover[1]));
							if($periodDay == 15){
								$payrollDate = date("Y-m-t", strtotime($tperiodend));
							}else{
								$payrollDate = date("Y-m-d", strtotime("+15 days", strtotime($tperiodend)));
							}
				    	}

					}else{
						$tperiodstart 	= date('Y-m-d');
						$tperiodend 	= date('Y-m-d');
						$payrollDate 	= date("Y-m-d", strtotime("+15 days", strtotime($tperiodend)));
					}

					$q_tscheduler = "SELECT * FROM timekeepingscheduler as sched, masterfile_tdutyhours as tdh WHERE 
									sched.sched_tdhID=tdh.tdh_id and sched_EmpID='$EmpID' and sched_periodDate<='$tperiodstart' 
									order by sched_periodDate desc limit 0,1";
					$r_tscheduler = mysqli_query($conhris,$q_tscheduler) or die(mysql_error());
					$d_tscheduler = mysqli_num_rows($r_tscheduler);
					if($d_tscheduler > 0 ){
						while($d_tscheduler = mysqli_fetch_assoc($r_tscheduler)) {
							$tdh_hours 		= $d_tscheduler['tdh_hours'];
							$tdh_particular = strtoupper($d_tscheduler['tdh_particular']);
				    	}
					}else{
						$tdh_hours 		= 8;
						$tdh_particular = "UNKNOWN";
					}
					$tdtrt_periodYear 	= date('Y', strtotime($tperiodstart));
					$tdtrt_periodMonth 	= date('m', strtotime($tperiodstart));

					$q_ttardinesscnt = "SELECT COUNT(*), tdtrt_remaining FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and 
									tdtrt_periodYear='$tdtrt_periodYear' and tdtrt_periodMonth='$tdtrt_periodMonth'"; 
					$r_ttardinesscnt = mysqli_query($conhris,$q_ttardinesscnt) or die(mysql_error());
					$d_ttardinesscnt = mysqli_fetch_row($r_ttardinesscnt);
					if($d_ttardinesscnt[0] == 0){

						$q_empdesignation 	= "SELECT * FROM employmentdesignation WHERE empd_appID='$AppID' and empd_effectiveDate<='$tperiodstart' 
											order by empd_effectiveDate desc limit 0,1";
						$r_empdesignation 	= mysqli_query($conhris,$q_empdesignation) or die(mysql_error());
						$d_empdesignation 	= mysqli_num_rows($r_empdesignation);
						if($d_empdesignation > 0 ){
							while($d_empdesignation = mysqli_fetch_assoc($r_empdesignation)) {
								$empd_mposID 	= $d_empdesignation['empd_mposID'];
								$empd_branchID 	= $d_empdesignation['empd_branchID'];

								$q_empposition = "SELECT * FROM employmentposition WHERE epos_compID='$comp_id' and epos_mposID='$empd_mposID'";
								$r_empposition = mysqli_query($conhris,$q_empposition) or die(mysql_error());
								$d_empposition = mysqli_num_rows($r_empposition);
								if($d_empposition > 0 ){
									while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
										$epos_profID = $d_empposition['epos_profID'];
							    	}
								}else{
									$epos_profID = 0;
								}
					    	}
						}else{
							$epos_profID = 0;
						}

						if($epos_profID == 0 || $epos_profID == 15){
							$lateallowance = 15;
						}else{
							$lateallowance = 30;
						}

					}else{
						$lateallowance = $d_ttardinesscnt[1];
					}

					$q_memprate = "SELECT * FROM employmentrate WHERE empr_appID='$AppID' and empr_periodDate<='$tperiodend' 
								order by empr_periodDate desc limit 0,1";
					$r_memprate = mysqli_query($conhris,$q_memprate) or die(mysql_error());
					$d_memprate = mysqli_num_rows($r_memprate);
					if($d_memprate > 0 ){
						while($d_memprate = mysqli_fetch_assoc($r_memprate)) {
							$empr_period 	= $d_memprate['empr_period'];
							$empr_basic 	= $d_memprate['empr_basic'];
						}
					}else{
						$empr_period 	= "Daily Rate";
						$empr_basic 	= 0;
					}

					$q_attendacedtr = "SELECT * from timekeepingdtr WHERE dtr_EmpID='$EmpID' and dtr_periodStart='$tperiodstart' 
									and dtr_periodEnd='$tperiodend'";
					$r_attendacedtr = mysqli_query($conhris,$q_attendacedtr) or die(mysql_error());
					$d_attendacedtr = mysqli_num_rows($r_attendacedtr);
					if($d_attendacedtr > 0 ){
						while($d_attendacedtr = mysqli_fetch_assoc($r_attendacedtr)) {
							$dtr_id 			= $d_attendacedtr['dtr_id'];
							$dtr_status 		= $d_attendacedtr['dtr_status'];
							$dtr_modifiedAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_attendacedtr['dtr_modifiedAt'])));
				    	}
					}else{
						$dtr_id 			= 0;
						$dtr_status 		= "open";
						$dtr_modifiedAt 	= strtoupper(date('M d, Y h:iA'));
					}

					if($dtr_id != 0 && $dtr_status === "closed"){

						$itemcolor = "success";
						$totalspan = $dtr_modifiedAt;
						$closecounter 	= $closecounter + 1;

					}else if($dtr_id == 0 || $dtr_status === "open"){

						$itemcolor = "danger";
						$hiredDate 	= date('Y-m-d', strtotime($d_memployee['emps_periodDate']));
						$hiredEnd	= date_create($currentDate);
						$hiredDate 	= date_create($hiredDate);
						$hiredDiff 	= date_diff($hiredEnd,$hiredDate);
						$totalwdays = $hiredDiff->format("%a");

						if($totalwdays >= 365){
							$gettempone = $totalwdays / 365;
							if(is_int($gettempone)){
								$totalspan 	= $gettempone.' Years';
							}else{
								$getyear 	= explode(".",$gettempone);
								$tempmonth 	= '.'.$getyear[1];
								$gettemptwo = $tempmonth * 12;
								$getmonth 	= explode(".",$gettemptwo);
								$totalspan 	= $getyear[0].' Years & '.$getmonth[0].' Months';
							}
						}else{
							if($totalwdays >= 30.42){
								$gettempone = $totalwdays / 30.42;
								$getmonths 	= explode(".",$gettempone);
								$tempmonth 	= '.'.$getmonths[1];
								$gettemptwo = $tempmonth * 30.42;
								$getdays 	= number_format($gettemptwo,0);
								$totalspan 	= $getmonths[0].' Months & '.$getdays.' Days';
							}else{
								$totalspan 	= $totalwdays.' Days';
							}
						}

					}

					echo '

						<li class="list-group-item list-group-item-'.$itemcolor.'">
							<a href="#'.strtoupper($employeeName).'" class="p-0" 
                            	id="dtrID*+*+*'.
                            	$EmpID.'*+*+*'.
                            	strtoupper($employeeName).''.$CallSign.'*+*+*'.
                            	$totalspan.'*+*+*'.
                            	$hiredTDate.'*+*+*'.
                            	$AppID.'*+*+*'.
                            	$dtr_id.'*+*+*'.
                            	$dtr_status.'*+*+*'.
                            	$tdh_hours.'*+*+*'.
                            	$tdh_particular.'*+*+*'.
                            	$empr_period.'*+*+*'.
                            	$empr_basic.'*+*+*'.
                            	$lateallowance.'*+*+*'.
                            	$payrollDate.'*+*+*'.
                            	$compID.'">
		                        <div class="d-flex align-items-center">
		                            <div class="chat-user-img flex-shrink-0 me-2">
		                                <div class="avatar-xs">
		                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
		                                </div>
		                            </div>
		                            <div class="flex-grow-1 overflow-hidden">
		                                <p class="fw-medium text-truncate mb-0">'.strtoupper($employeeName).''.$CallSign.'</p>
		                                <div class="text-muted fs-xs text-truncate"><i class="ri-file-zip-line text-'.$itemcolor.' align-bottom"></i> '.
		                                	$mpos_particular.'
		                                </div>
		                            </div>
			                    </div>
		                    </a>
	                    </li>

					';

				}
				

			}else{

				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                    <div class="text-center py-5">
	                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any Employee in the List.</p>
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

        echo '#*#*#';

        if($memployeecnt != 0){
        	$getpercent = ($closecounter / $memployeecnt) * 100;
        }else{
        	$getpercent = 0;
        }

        if($memployeecnt != $closecounter){
        	$progresscolor = "danger";
        }else{
        	$progresscolor = "success";
        }

        echo '

        	<div class="progress progress-sm">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-'.$progresscolor.'" role="progressbar" style="width: '.round($getpercent,2).'%;" aria-valuenow="'.round($getpercent,2).'" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="d-flex mt-2">
                <p class="flex-grow-1 mb-2">'.$closecounter.' out of '.$memployeecnt.'</p>
                <div class="fw-semibold flex-shrink-0">'.round($getpercent).'%</div>
            </div>

        ';

	}


	if($master_key === 'showlistofmasterfileemployeewithhonorarium'){

		if($config_area === "mgc"){

			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_emphonorarium as meh, masterfile_employee me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, company as com, masterfile_department as mdep 
							WHERE meh.meh_EmpID=me.EmpID and me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id 
							and empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,4,5) order by me.lname asc";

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

			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_emphonorarium as meh, masterfile_employee me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, company as com, masterfile_department as mdep 
							WHERE meh.meh_compID in ('$selected_id') and meh.meh_EmpID=me.EmpID and me.me_empsID=emps.emps_id and 
							emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and empd.empd_mdepID=mdep.mdep_id and 
							me.me_mecID IN (1,4,5) order by me.lname asc";
	 	
		}

		$r_memployeecnt = mysqli_query($conhris,$q_memployeecnt) or die(mysql_error());
		$d_memployeecnt = mysqli_fetch_row($r_memployeecnt);
		$memployeecnt 	= $d_memployeecnt[0];

		if($memployeecnt == 0){
			$height = "230";
		}else if($memployeecnt <= 7){
			$height = $memployeecnt * 58.3;
		}else{
			$height = "453";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_memployee 	= "SELECT * FROM masterfile_emphonorarium as meh, masterfile_employee me, employmentdesignation as empd, 
								masterfile_position as mpos, employmentstatus as emps, branch as br, company as com, masterfile_department as mdep 
								WHERE meh.meh_EmpID=me.EmpID and me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id 
								and empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
								empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,4,5) order by me.lname asc";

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

				$q_memployee 	= "SELECT * FROM masterfile_emphonorarium as meh, masterfile_employee me, employmentdesignation as empd, 
								masterfile_position as mpos, employmentstatus as emps, branch as br, company as com, masterfile_department as mdep 
								WHERE meh.meh_compID in ('$selected_id') and meh.meh_EmpID=me.EmpID and me.me_empsID=emps.emps_id and 
								emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID and 
								empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and empd.empd_mdepID=mdep.mdep_id and 
								me.me_mecID IN (1,4,5) order by me.lname asc";
		 	
			}

			$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee 	= mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					if($d_memployee['MName'] === ""){
						$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
					}else{
						$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
					}
					$EmpID 	= $d_memployee['EmpID'];
					$AppID 	= $d_memployee['me_appID'];
					$compID = $d_memployee['comp_id'];
					$branchID 	= $d_memployee['branch_id'];
					$branchName = $d_memployee['branch_name'];
					$mpos_particular= strtoupper($d_memployee['mpos_particular']);
					
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= str_replace(" - ", "-", $employeeName);
				    $hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

					if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
						$CallSign 	= '';
					}else{
						$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
					}

					$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					}else{
						$imagesource = "../../motormate_hrms/dist/img/temp.png";
					}


					$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='open' order by tkc_id desc limit 0,1";
					$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
					$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
					if($d_tperiodcover > 0 ){
						while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
							
							$tperiodcover 	= $d_tperiodcover['tkc_periodCover'];
							$arrperiodcover = explode(" ",$tperiodcover);
							$tperiodstart 	= date('Y-m-d', strtotime($arrperiodcover[0]));
							$tperiodend 	= date('Y-m-d', strtotime($arrperiodcover[1]));

							$periodDay		= date('d', strtotime($arrperiodcover[1]));
							if($periodDay == 15){
								$payrollDate = date("Y-m-t", strtotime($tperiodend));
							}else{
								$payrollDate = date("Y-m-d", strtotime("+15 days", strtotime($tperiodend)));
							}
				    	}

					}else{
						$tperiodstart 	= date('Y-m-d');
						$tperiodend 	= date('Y-m-d');
						$payrollDate 	= date("Y-m-d", strtotime("+15 days", strtotime($tperiodend)));
					}

					$q_tscheduler = "SELECT * FROM timekeepingscheduler as sched, masterfile_tdutyhours as tdh WHERE 
									sched.sched_tdhID=tdh.tdh_id and sched_EmpID='$EmpID' and sched_periodDate<='$tperiodstart' 
									order by sched_periodDate desc limit 0,1";
					$r_tscheduler = mysqli_query($conhris,$q_tscheduler) or die(mysql_error());
					$d_tscheduler = mysqli_num_rows($r_tscheduler);
					if($d_tscheduler > 0 ){
						while($d_tscheduler = mysqli_fetch_assoc($r_tscheduler)) {
							$tdh_hours 		= $d_tscheduler['tdh_hours'];
							$tdh_particular = strtoupper($d_tscheduler['tdh_particular']);
				    	}
					}else{
						$tdh_hours 		= 8;
						$tdh_particular = "UNKNOWN";
					}
					$tdtrt_periodYear 	= date('Y', strtotime($tperiodstart));
					$tdtrt_periodMonth 	= date('m', strtotime($tperiodstart));

					$q_ttardinesscnt = "SELECT COUNT(*), tdtrt_remaining FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and 
									tdtrt_periodYear='$tdtrt_periodYear' and tdtrt_periodMonth='$tdtrt_periodMonth'"; 
					$r_ttardinesscnt = mysqli_query($conhris,$q_ttardinesscnt) or die(mysql_error());
					$d_ttardinesscnt = mysqli_fetch_row($r_ttardinesscnt);
					if($d_ttardinesscnt[0] == 0){

						$q_empdesignation 	= "SELECT * FROM employmentdesignation WHERE empd_appID='$AppID' and empd_effectiveDate<='$tperiodstart' 
											order by empd_effectiveDate desc limit 0,1";
						$r_empdesignation 	= mysqli_query($conhris,$q_empdesignation) or die(mysql_error());
						$d_empdesignation 	= mysqli_num_rows($r_empdesignation);
						if($d_empdesignation > 0 ){
							while($d_empdesignation = mysqli_fetch_assoc($r_empdesignation)) {
								$empd_mposID 	= $d_empdesignation['empd_mposID'];
								$empd_branchID 	= $d_empdesignation['empd_branchID'];

								$q_empposition = "SELECT * FROM employmentposition WHERE epos_compID='$compID' and epos_mposID='$empd_mposID'";
								$r_empposition = mysqli_query($conhris,$q_empposition) or die(mysql_error());
								$d_empposition = mysqli_num_rows($r_empposition);
								if($d_empposition > 0 ){
									while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
										$epos_profID = $d_empposition['epos_profID'];
							    	}
								}else{
									$epos_profID = 0;
								}
					    	}
						}else{
							$epos_profID = 0;
						}

						if($epos_profID == 0 || $epos_profID == 15){
							$lateallowance = 15;
						}else{
							$lateallowance = 30;
						}

					}else{
						$lateallowance = $d_ttardinesscnt[1];
					}

					$q_memprate = "SELECT * FROM employmentrate WHERE empr_appID='$AppID' and empr_periodDate<='$tperiodend' 
								order by empr_periodDate desc limit 0,1";
					$r_memprate = mysqli_query($conhris,$q_memprate) or die(mysql_error());
					$d_memprate = mysqli_num_rows($r_memprate);
					if($d_memprate > 0 ){
						while($d_memprate = mysqli_fetch_assoc($r_memprate)) {
							$empr_period 	= $d_memprate['empr_period'];
							$empr_basic 	= $d_memprate['empr_basic'];
						}
					}else{
						$empr_period 	= "Daily Rate";
						$empr_basic 	= 0;
					}

					$q_attendacedtr = "SELECT * from timekeepingdtr WHERE dtr_EmpID='$EmpID' and dtr_periodStart='$tperiodstart' 
									and dtr_periodEnd='$tperiodend'";
					$r_attendacedtr = mysqli_query($conhris,$q_attendacedtr) or die(mysql_error());
					$d_attendacedtr = mysqli_num_rows($r_attendacedtr);
					if($d_attendacedtr > 0 ){
						while($d_attendacedtr = mysqli_fetch_assoc($r_attendacedtr)) {
							$dtr_id 			= $d_attendacedtr['dtr_id'];
							$dtr_status 		= $d_attendacedtr['dtr_status'];
							$dtr_modifiedAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_attendacedtr['dtr_modifiedAt'])));
				    	}
					}else{
						$dtr_id 			= 0;
						$dtr_status 		= "open";
						$dtr_modifiedAt 	= strtoupper(date('M d, Y h:iA'));
					}

					if($dtr_id != 0 && $dtr_status === "closed"){

						$itemcolor = "success";
						$totalspan = $dtr_modifiedAt;

					}else if($dtr_id == 0 || $dtr_status === "open"){

						$itemcolor = "danger";
						$hiredDate 	= date('Y-m-d', strtotime($d_memployee['emps_periodDate']));
						$hiredEnd	= date_create($currentDate);
						$hiredDate 	= date_create($hiredDate);
						$hiredDiff 	= date_diff($hiredEnd,$hiredDate);
						$totalwdays = $hiredDiff->format("%a");

						if($totalwdays >= 365){
							$gettempone = $totalwdays / 365;
							if(is_int($gettempone)){
								$totalspan 	= $gettempone.' Years';
							}else{
								$getyear 	= explode(".",$gettempone);
								$tempmonth 	= '.'.$getyear[1];
								$gettemptwo = $tempmonth * 12;
								$getmonth 	= explode(".",$gettemptwo);
								$totalspan 	= $getyear[0].' Years & '.$getmonth[0].' Months';
							}
						}else{
							if($totalwdays >= 30.42){
								$gettempone = $totalwdays / 30.42;
								$getmonths 	= explode(".",$gettempone);
								$tempmonth 	= '.'.$getmonths[1];
								$gettemptwo = $tempmonth * 30.42;
								$getdays 	= number_format($gettemptwo,0);
								$totalspan 	= $getmonths[0].' Months & '.$getdays.' Days';
							}else{
								$totalspan 	= $totalwdays.' Days';
							}
						}

					}

					echo '

						<li class="list-group-item list-group-item-'.$itemcolor.'">
							<a href="#'.strtoupper($employeeName).'" class="p-0" 
                            	id="dtrID*+*+*'.
                            	$EmpID.'*+*+*'.
                            	strtoupper($employeeName).''.$CallSign.'*+*+*'.
                            	$totalspan.'*+*+*'.
                            	$hiredTDate.'*+*+*'.
                            	$AppID.'*+*+*'.
                            	$dtr_id.'*+*+*'.
                            	$dtr_status.'*+*+*'.
                            	$tdh_hours.'*+*+*'.
                            	$tdh_particular.'*+*+*'.
                            	$empr_period.'*+*+*'.
                            	$empr_basic.'*+*+*'.
                            	$lateallowance.'*+*+*'.
                            	$payrollDate.'*+*+*'.
                            	$compID.'*+*+*'.
                            	$branchID.'*+*+*'.
                            	$branchName.'">
		                        <div class="d-flex align-items-center">
		                            <div class="chat-user-img flex-shrink-0 me-2">
		                                <div class="avatar-xs">
		                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
		                                </div>
		                            </div>
		                            <div class="flex-grow-1 overflow-hidden">
		                                <p class="fw-medium text-truncate mb-0">'.strtoupper($employeeName).''.$CallSign.'</p>
		                                <div class="text-muted fs-xs text-truncate"><i class="ri-file-zip-line text-'.$itemcolor.' align-bottom"></i> '.
		                                	$mpos_particular.'
		                                </div>
		                            </div>
			                    </div>
		                    </a>
	                    </li>

					';

				}
				

			}else{

				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                    <div class="text-center py-5">
	                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any Employee in the List.</p>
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

	if($master_key === 'listofoldperiodpayrollcover'){

		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='closed' order by tkc_periodPayroll desc limit 0,12";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				date_default_timezone_set("Asia/Manila");
				$tkc_id 		= $d_tperiodcover['tkc_id'];
				$payrollDate 	= date('M d, Y', strtotime($d_tperiodcover['tkc_periodPayroll']));
				echo '<option id="'.$tkc_id.'">'.strtoupper(date('M d, Y', strtotime($payrollDate))).'</option>';
	    	}
		}else{
			echo '<option id="0">'.strtoupper("Error Old Payroll").'</option>';
		}

	}

	if($master_key === 'listofcurrentperiodpayrollcover'){

		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='open' order by tkc_periodPayroll desc limit 0,1";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				date_default_timezone_set("Asia/Manila");
				$tkc_id 		= $d_tperiodcover['tkc_id'];
				$payrollDate 	= date('M d, Y', strtotime($d_tperiodcover['tkc_periodPayroll']));
				echo '<option id="'.$tkc_id.'">'.strtoupper(date('M d, Y', strtotime($payrollDate))).'</option>';
	    	}
		}else{
			echo '<option id="0">'.strtoupper("Error Current Payroll").'</option>';
		}

	}


	if($master_key === 'showlistofmasterfileyearhistoryclosed'){
		for ($x = date('Y'); $x >= 2024; $x--) {
			echo '<option value="'.$x.'">'.$x.'</option>';
		}
	}

	if($master_key === 'showtimekeepingperiodcoverHistoryclosedopen'){

		$tkc_periodYear = $_POST["pcperiodYear"];
		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_periodYear='$tkc_periodYear' order by tkc_id desc";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				date_default_timezone_set("Asia/Manila");
				$tkc_id 			= $d_tperiodcover['tkc_id'];
				$tkc_periodCover 	= $d_tperiodcover['tkc_periodCover'];
				$periodcovertemp 	= (explode(" ",$tkc_periodCover));
				$periodstart 		= date('Y-m-d', strtotime($periodcovertemp[0]));
				$periodend 			= date('Y-m-d', strtotime($periodcovertemp[1]));
				echo '<option id="'.$periodstart.'*+*+*'.$periodend.'">'.
						strtoupper(date('M d, Y', strtotime($periodstart))).' • '.strtoupper(date('M d, Y', strtotime($periodend))).'
					</option>';
	    	}
		}

	}

	if($master_key === 'showtimekeepingperiodcoverHistoryclosed'){

		$tkc_periodYear = $_POST["pcperiodYear"];
		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_periodYear='$tkc_periodYear' and tkc_status='closed' order by tkc_id desc";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				date_default_timezone_set("Asia/Manila");
				$tkc_id 			= $d_tperiodcover['tkc_id'];
				$tkc_periodCover 	= $d_tperiodcover['tkc_periodCover'];
				$periodcovertemp 	= (explode(" ",$tkc_periodCover));
				$periodstart 		= date('Y-m-d', strtotime($periodcovertemp[0]));
				$periodend 			= date('Y-m-d', strtotime($periodcovertemp[1]));
				echo '<option id="'.$periodstart.'*+*+*'.$periodend.'">'.
						strtoupper(date('M d, Y', strtotime($periodstart))).' • '.strtoupper(date('M d, Y', strtotime($periodend))).'
					</option>';
	    	}
		}

	}

	if($master_key === 'showtimekeepingperiodcoverHistoryopen'){

		$tkc_periodYear = $_POST["pcperiodYear"];
		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_periodYear='$tkc_periodYear' and tkc_status='open' 
						order by tkc_id desc limit 0,1";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				date_default_timezone_set("Asia/Manila");
				$tkc_id 			= $d_tperiodcover['tkc_id'];
				$tkc_periodCover 	= $d_tperiodcover['tkc_periodCover'];
				$periodcovertemp 	= (explode(" ",$tkc_periodCover));
				$periodstart 		= date('Y-m-d', strtotime($periodcovertemp[0]));
				$periodend 			= date('Y-m-d', strtotime($periodcovertemp[1]));
				echo '<option id="'.$periodstart.'*+*+*'.$periodend.'">'.
						strtoupper(date('M d, Y', strtotime($periodstart))).' • '.strtoupper(date('M d, Y', strtotime($periodend))).'
					</option>';
	    	}
		}

	}

	if($master_key === 'showlistofmasterfileemployeewithdepartmenthistory'){

		$counter 			= 0;
		$comp_id 			= $_POST["comp_id"];
		$branch_id 			= $_POST["branch_id"];
		$branch_name 		= $_POST["branch_name"];
		$dep_ID 			= $_POST["dep_ID"];
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$resperiondDay		= date('d', strtotime($resperiondend));
		if($resperiondDay == 15){
			$resperiondpyDate = date("Y-m-t", strtotime($resperiondend));
		}else{
			$resperiondpyDate = date("Y-m-d", strtotime("+15 days", strtotime($resperiondend)));
		}

		if($dep_ID == 0){
			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, timekeepingdtr as dtr 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and dtr.dtr_EmpID=me.EmpID and dtr.dtr_periodStart='$resperiondstart' and 
							dtr.dtr_periodEnd='$resperiondend' order by me.lname asc";
		}else{
			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, timekeepingdtr as dtr 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and dtr.dtr_EmpID=me.EmpID and dtr.dtr_periodStart='$resperiondstart' and 
							dtr.dtr_periodEnd='$resperiondend' and mdep.mdep_id='$dep_ID' order by me.lname asc";
		}

		$r_memployeecnt = mysqli_query($conhris,$q_memployeecnt) or die(mysql_error());
		$d_memployeecnt = mysqli_fetch_row($r_memployeecnt);
		$memployeecnt 	= $d_memployeecnt[0];

		if($memployeecnt == 0){
			$height = "280";
		}else if($memployeecnt <= 10){
			$height = $memployeecnt * 58.3;
		}else{
			$height = "583";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($dep_ID == 0){

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, timekeepingdtr as dtr 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and dtr.dtr_EmpID=me.EmpID and dtr.dtr_periodStart='$resperiondstart' and 
							dtr.dtr_periodEnd='$resperiondend' order by me.lname asc";

			}else{

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, timekeepingdtr as dtr 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and dtr.dtr_EmpID=me.EmpID and dtr.dtr_periodStart='$resperiondstart' and 
							dtr.dtr_periodEnd='$resperiondend' and mdep.mdep_id='$dep_ID' order by me.lname asc";

			}

			$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee 	= mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					if($d_memployee['MName'] === ""){
						$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
					}else{
						$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
					}
					$EmpID 	= $d_memployee['EmpID'];
					$AppID 	= $d_memployee['me_appID'];
					$mmecID = $d_memployee['me_mecID'];
					$mpos_particular= strtoupper($d_memployee['mpos_particular']);
					
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= str_replace(" - ", "-", $employeeName);
				    $hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

					if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
						$CallSign 	= '';
					}else{
						$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
					}

					$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					}else{
						$imagesource = "../../../motormate_hrms/dist/img/temp.png";
					}

					$dtr_status = $d_memployee['dtr_status'];

					if($dtr_status === "closed"){
						$itemcolor 	= "success";
					}else if($dtr_status === "open"){
						$itemcolor 	= "danger";
					}

					$q_mpysummary 	= "SELECT COUNT(*) FROM payroll_summary WHERE prs_EmpID='$EmpID' and prs_payrollStart='$resperiondstart' 
									and prs_payrollEnd='$resperiondend'";
					$r_mpysummary 	= mysqli_query($conhris,$q_mpysummary) or die(mysql_error());
					$d_mpysummary 	= mysqli_fetch_row($r_mpysummary);

					echo '

						<li class="list-group-item list-group-item-'.$itemcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.str_replace(" ", "", strtoupper($employeeName)).'" class="p-0" 
	                                	id="dtrID*+*+*'.
	                                	$EmpID.'*+*+*'.
	                                	$AppID.'*+*+*'.
	                                	strtoupper($employeeName).''.$CallSign.'*+*+*'.
	                                	$resperiondstart.'*+*+*'.
	                                	$resperiondend.'*+*+*'.
	                                	$resperiondpyDate.'*+*+*'.
	                                	$comp_id.'*+*+*'.
	                                	$branch_id.'*+*+*'.
	                                	$mmecID.'">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($employeeName).''.$CallSign.'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">
	                                	<i class="ri-file-zip-line text-'.$itemcolor.' align-bottom"></i> '.$mpos_particular.'
	                                </div>
	                            </div>
	                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="Daily Time Record">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="dtrhistory*+*+*'.
			                            $EmpID.'*+*+*'.
	                                	$AppID.'*+*+*'.
	                                	strtoupper($employeeName).''.$CallSign.'*+*+*'.
	                                	$resperiondstart.'*+*+*'.
	                                	$resperiondend.'*+*+*'.
	                                	$resperiondpyDate.'*+*+*'.
	                                	$comp_id.'*+*+*'.
	                                	$branch_id.'*+*+*'.
	                                	$mmecID.'">
		                            	<i class="ri-fingerprint-line text-success align-bottom me-1"></i>
		                            </a>
		                        </div>
		                        ';
		                    
			                    if($d_mpysummary[0] != 0){
			                    	echo '

			                        	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Payslip">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="payslip*+*+*'.
					                            $EmpID.'*+*+*'.
			                                	$AppID.'*+*+*'.
			                                	strtoupper($employeeName).''.$CallSign.'*+*+*'.
			                                	$resperiondstart.'*+*+*'.
			                                	$resperiondend.'*+*+*'.
			                                	$resperiondpyDate.'*+*+*'.
	                                			$comp_id.'*+*+*'.
			                                	$branch_id.'*+*+*'.
			                                	$mmecID.'">
				                            	<i class="ri-article-line text-primary align-bottom me-1"></i>
				                            </a>
				                        </div>
			                        ';
			                    }
	                        
	                        echo '
	                        </div>
	                    </li>

					';

				}

			}else{

				echo '
					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                	<div class="text-center p-5">
				                            <div class="ri-search-eye-line text-primary display-5" role="status">
				                                <span class="visually-hidden disable-5">Loading...</span>
				                            </div>
				                            <div class="mt-2">
				                                <h5 class="mt-2" id="searchresultName">" Oops...! Something went Wrong ! "</h5>
	                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">'.$branch_name.' Published Employee</b>.</p>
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

	if($master_key === 'showlistofmasterfileemployeewithdepartmentpayslip'){

		$counter 			= 0;
		$comp_id 			= $_POST["comp_id"];
		$branch_id 			= $_POST["branch_id"];
		$branch_name 		= $_POST["branch_name"];
		$dep_ID 			= $_POST["dep_ID"];
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$resperiondDay		= date('d', strtotime($resperiondend));
		if($resperiondDay == 15){
			$resperiondpyDate = date("Y-m-t", strtotime($resperiondend));
		}else{
			$resperiondpyDate = date("Y-m-d", strtotime("+15 days", strtotime($resperiondend)));
		}

		if($dep_ID == 0){
			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
							pys.prs_payrollEnd='$resperiondend' order by me.lname asc";
		}else{
			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
							pys.prs_payrollEnd='$resperiondend' and mdep.mdep_id='$dep_ID' order by me.lname asc";
		}

		$r_memployeecnt = mysqli_query($conhris,$q_memployeecnt) or die(mysql_error());
		$d_memployeecnt = mysqli_fetch_row($r_memployeecnt);
		$memployeecnt 	= $d_memployeecnt[0];

		if($memployeecnt == 0){
			$height = "280";
		}else if($memployeecnt <= 10){
			$height = $memployeecnt * 58.3;
		}else{
			$height = "583";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($dep_ID == 0){

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
							pys.prs_payrollEnd='$resperiondend' order by me.lname asc";

			}else{

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
							pys.prs_payrollEnd='$resperiondend' and mdep.mdep_id='$dep_ID' order by me.lname asc";

			}

			$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee 	= mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					$counter = $counter + 1;
					if($d_memployee['MName'] === ""){
						$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
					}else{
						$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
					}
					$EmpID 	= $d_memployee['EmpID'];
					$AppID 	= $d_memployee['me_appID'];
					$mmecID = $d_memployee['me_mecID'];
					$mpos_particular= strtoupper($d_memployee['mpos_particular']);
					
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= str_replace(" - ", "-", $employeeName);
				    $hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

					if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
						$CallSign 	= '';
					}else{
						$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
					}

					$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					}else{
						$imagesource = "../../../motormate_hrms/dist/img/temp.png";
					}

					$prs_status = $d_memployee['prs_status'];

					if($prs_status === "closed"){
						$itemcolor 	= "success";
					}else if($prs_status === "open"){
						$itemcolor 	= "danger";
					}

					$q_mpysummary 	= "SELECT COUNT(*) FROM payroll_summary WHERE prs_EmpID='$EmpID' and prs_payrollStart='$resperiondstart' 
									and prs_payrollEnd='$resperiondend'";
					$r_mpysummary 	= mysqli_query($conhris,$q_mpysummary) or die(mysql_error());
					$d_mpysummary 	= mysqli_fetch_row($r_mpysummary);

					echo '

						<li class="list-group-item list-group-item-'.$itemcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>

	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.str_replace(" ", "", strtoupper($employeeName)).'" class="p-0" 
	                                	id="dtrID*+*+*'.
	                                	$EmpID.'*+*+*'.
	                                	$AppID.'*+*+*'.
	                                	strtoupper($employeeName).''.$CallSign.'*+*+*'.
	                                	$resperiondstart.'*+*+*'.
	                                	$resperiondend.'*+*+*'.
	                                	$resperiondpyDate.'*+*+*'.
	                                	$comp_id.'*+*+*'.
	                                	$branch_id.'*+*+*'.
	                                	$mmecID.'">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($employeeName).''.$CallSign.'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">
	                                	<i class="ri-file-zip-line text-'.$itemcolor.' align-bottom"></i> '.$mpos_particular.'
	                                </div>
	                            </div>

	                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="Payslip">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="payslip*+*+*'.
			                            $EmpID.'*+*+*'.
	                                	$AppID.'*+*+*'.
	                                	strtoupper($employeeName).''.$CallSign.'*+*+*'.
	                                	$resperiondstart.'*+*+*'.
	                                	$resperiondend.'*+*+*'.
	                                	$resperiondpyDate.'*+*+*'.
	                                	$comp_id.'*+*+*'.
	                                	$branch_id.'*+*+*'.
	                                	$mmecID.'">
		                            	<i class="ri-article-line text-primary align-bottom me-1"></i>
		                            </a>
		                        </div>

	                        </div>
	                    </li>

					';

				}

			}else{

				echo '
					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                	<div class="text-center p-5">
				                            <div class="ri-search-eye-line text-primary display-5" role="status">
				                                <span class="visually-hidden disable-5">Loading...</span>
				                            </div>
				                            <div class="mt-2">
				                                <h5 class="mt-2" id="searchresultName">" Oops...! Something went Wrong ! "</h5>
	                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">'.$branch_name.' Payslip</b>.</p>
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

        echo 'arrsplit'.$counter;

        $q_pyccompany 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
						WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
						and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id' and 
						empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
						pys.prs_payrollEnd='$resperiondend' order by me.lname asc";
		$r_pyccompany 	= mysqli_query($conhris,$q_pyccompany) or die(mysql_error());
		$d_pyccompany 	= mysqli_fetch_row($r_pyccompany);
		$companycount 	= $d_pyccompany[0];
		echo 'arrsplit'.$companycount;
	}

	// oriignal codes herer 
	// if($master_key === 'showlistofmasterfileemployeewithdepartmentpaysliporiginal'){

	// 	$counter 			= 0;
	// 	$comp_id 			= $_POST["comp_id"];
	// 	$branch_id 			= $_POST["branch_id"];
	// 	$branch_name 		= $_POST["branch_name"];
	// 	$dep_ID 			= $_POST["dep_ID"];
	// 	$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
	// 	$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
	// 	$resperiondDay		= date('d', strtotime($resperiondend));
	// 	if($resperiondDay == 15){
	// 		$resperiondpyDate = date("Y-m-t", strtotime($resperiondend));
	// 	}else{
	// 		$resperiondpyDate = date("Y-m-d", strtotime("+15 days", strtotime($resperiondend)));
	// 	}

	// 	if($dep_ID == 0){
	// 		$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	// 						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
	// 						WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
	// 						and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
	// 						empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
	// 						pys.prs_payrollEnd='$resperiondend' order by me.lname asc";
	// 	}else{
	// 		$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	// 						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
	// 						WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
	// 						and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
	// 						empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
	// 						pys.prs_payrollEnd='$resperiondend' and mdep.mdep_id='$dep_ID' order by me.lname asc";
	// 	}

	// 	$r_memployeecnt = mysqli_query($conhris,$q_memployeecnt) or die(mysql_error());
	// 	$d_memployeecnt = mysqli_fetch_row($r_memployeecnt);
	// 	$memployeecnt 	= $d_memployeecnt[0];

	// 	if($memployeecnt == 0){
	// 		$height = "280";
	// 	}else if($memployeecnt <= 10){
	// 		$height = $memployeecnt * 58.3;
	// 	}else{
	// 		$height = "583";
	// 	}

	// 	echo '
	// 		<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
	// 			<ul class="list-unstyled chat-list">
	// 	';

	// 		if($dep_ID == 0){

	// 			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	// 						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
	// 						WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
	// 						and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
	// 						empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
	// 						pys.prs_payrollEnd='$resperiondend' order by me.lname asc";

	// 		}else{

	// 			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	// 						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
	// 						WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
	// 						and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
	// 						empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
	// 						pys.prs_payrollEnd='$resperiondend' and mdep.mdep_id='$dep_ID' order by me.lname asc";

	// 		}

	// 		$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
	// 		$d_memployee 	= mysqli_num_rows($r_memployee);
	// 		if($d_memployee > 0 ){
	// 			while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

	// 				$counter = $counter + 1;
	// 				if($d_memployee['MName'] === ""){
	// 					$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
	// 				}else{
	// 					$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
	// 				}
	// 				$EmpID 	= $d_memployee['EmpID'];
	// 				$AppID 	= $d_memployee['me_appID'];
	// 				$mmecID = $d_memployee['me_mecID'];
	// 				$mpos_particular= strtoupper($d_memployee['mpos_particular']);
					
	// 				$employeeName 	= str_replace("-", " - ", $employeeName);
	// 			    $employeeName 	= str_replace(" - ", "-", $employeeName);
	// 			    $hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

	// 				if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
	// 					$CallSign 	= '';
	// 				}else{
	// 					$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
	// 				}

	// 				$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
	// 				if (@getimagesize($src)) {
	// 					$imagesource = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
	// 				}else{
	// 					$imagesource = "../../../motormate_hrms/dist/img/temp.png";
	// 				}

	// 				$prs_status = $d_memployee['prs_status'];

	// 				if($prs_status === "closed"){
	// 					$itemcolor 	= "success";
	// 				}else if($prs_status === "open"){
	// 					$itemcolor 	= "danger";
	// 				}

	// 				$q_mpysummary 	= "SELECT COUNT(*) FROM payroll_summary WHERE prs_EmpID='$EmpID' and prs_payrollStart='$resperiondstart' 
	// 								and prs_payrollEnd='$resperiondend'";
	// 				$r_mpysummary 	= mysqli_query($conhris,$q_mpysummary) or die(mysql_error());
	// 				$d_mpysummary 	= mysqli_fetch_row($r_mpysummary);

	// 				echo '

	// 					<li class="list-group-item list-group-item-'.$itemcolor.'">
	//                         <div class="d-flex align-items-center">
	//                             <div class="chat-user-img flex-shrink-0 me-2">
	//                                 <div class="avatar-xs">
	//                                     <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	//                                 </div>
	//                             </div>

	//                             <div class="flex-grow-1 overflow-hidden">
	//                                 <a href="#'.str_replace(" ", "", strtoupper($employeeName)).'" class="p-0" 
	//                                 	id="dtrID*+*+*'.
	//                                 	$EmpID.'*+*+*'.
	//                                 	$AppID.'*+*+*'.
	//                                 	strtoupper($employeeName).''.$CallSign.'*+*+*'.
	//                                 	$resperiondstart.'*+*+*'.
	//                                 	$resperiondend.'*+*+*'.
	//                                 	$resperiondpyDate.'*+*+*'.
	//                                 	$comp_id.'*+*+*'.
	//                                 	$branch_id.'*+*+*'.
	//                                 	$mmecID.'">
	//                                 	<p class="fw-medium text-truncate mb-0">'.strtoupper($employeeName).''.$CallSign.'</p>
	//                                 </a>
	//                                 <div class="text-muted fs-xs text-truncate">
	//                                 	<i class="ri-file-zip-line text-'.$itemcolor.' align-bottom"></i> '.$mpos_particular.'
	//                                 </div>
	//                             </div>

	//                             <div data-bs-toggle="tooltip" data-bs-placement="top" title="Payslip">
	// 	                            <a href="#" class="d-block text-body p-1 px-2" 
	// 		                            id="payslip*+*+*'.
	// 		                            $EmpID.'*+*+*'.
	//                                 	$AppID.'*+*+*'.
	//                                 	strtoupper($employeeName).''.$CallSign.'*+*+*'.
	//                                 	$resperiondstart.'*+*+*'.
	//                                 	$resperiondend.'*+*+*'.
	//                                 	$resperiondpyDate.'*+*+*'.
	//                                 	$comp_id.'*+*+*'.
	//                                 	$branch_id.'*+*+*'.
	//                                 	$mmecID.'">
	// 	                            	<i class="ri-article-line text-primary align-bottom me-1"></i>
	// 	                            </a>
	// 	                        </div>

	//                         </div>
	//                     </li>

	// 				';

	// 			}

	// 		}else{

	// 			echo '
	// 				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	//                     <div>
	//                         <div class="card rounded-0">
	//                             <div class="card rounded-0 border-0 shadow-none mb-0">
	//                                 <div class="card-body">
	//                                 	<div class="text-center p-5">
	// 			                            <div class="ri-search-eye-line text-primary display-5" role="status">
	// 			                                <span class="visually-hidden disable-5">Loading...</span>
	// 			                            </div>
	// 			                            <div class="mt-2">
	// 			                                <h5 class="mt-2" id="searchresultName">" Oops...! Something went Wrong ! "</h5>
	//                                         	<p class="text-muted mb-0">We did not find any <b class="text-dark">'.$branch_name.' Payslip</b>.</p>
	// 			                            </div>
	// 			                        </div>
	//                                 </div>
	//                             </div>
	//                         </div>
	//                     </div>
	//                 </div>
	// 	    	';

	// 		}


	// 	echo '
    //     		</ul>
    //     	</div>
    //     ';

    //     echo 'arrsplit'.$counter;

    //     $q_pyccompany 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	// 					employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
	// 					WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
	// 					and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id' and 
	// 					empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
	// 					pys.prs_payrollEnd='$resperiondend' order by me.lname asc";
	// 	$r_pyccompany 	= mysqli_query($conhris,$q_pyccompany) or die(mysql_error());
	// 	$d_pyccompany 	= mysqli_fetch_row($r_pyccompany);
	// 	$companycount 	= $d_pyccompany[0];
	// 	echo 'arrsplit'.$companycount;
	// }

	if($master_key === 'showlistofmasterfileemployeewithhonorariumpayroll'){

		if($config_area === "mgc"){

			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_emphonorarium as meh, masterfile_employee me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, company as com, masterfile_department as mdep 
							WHERE meh.meh_EmpID=me.EmpID and me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id 
							and empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,4,5) order by me.lname asc";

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

			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_emphonorarium as meh, masterfile_employee me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, company as com, masterfile_department as mdep 
							WHERE meh.meh_compID in ('$selected_id') and meh.meh_EmpID=me.EmpID and me.me_empsID=emps.emps_id and 
							emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and empd.empd_mdepID=mdep.mdep_id and 
							me.me_mecID IN (1,4,5) order by me.lname asc";
	 	
		}

		$r_memployeecnt = mysqli_query($conhris,$q_memployeecnt) or die(mysql_error());
		$d_memployeecnt = mysqli_fetch_row($r_memployeecnt);
		$memployeecnt 	= $d_memployeecnt[0];
		
		if($memployeecnt == 0){
			$height = "230";
		}else if($memployeecnt <= 8){
			$height = $memployeecnt * 58.3;
		}else{
			$height = "466.4";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_memployee 	= "SELECT * FROM masterfile_emphonorarium as meh, masterfile_employee me, employmentdesignation as empd, 
								masterfile_position as mpos, employmentstatus as emps, branch as br, company as com, masterfile_department as mdep 
								WHERE meh.meh_EmpID=me.EmpID and me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id 
								and empd.empd_mposID=mpos.mpos_ID and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
								empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,4,5) order by me.lname asc";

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

				$q_memployee 	= "SELECT * FROM masterfile_emphonorarium as meh, masterfile_employee me, employmentdesignation as empd, 
								masterfile_position as mpos, employmentstatus as emps, branch as br, company as com, masterfile_department as mdep 
								WHERE meh.meh_compID in ('$selected_id') and meh.meh_EmpID=me.EmpID and me.me_empsID=emps.emps_id and 
								emps.emps_mesID IN (1,5) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID and 
								empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and empd.empd_mdepID=mdep.mdep_id and 
								me.me_mecID IN (1,4,5) order by me.lname asc";
		 	
			}

			$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee 	= mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					$compID 	= $d_memployee['comp_id'];
					$branchID 	= $d_memployee['branch_id'];
					$branchName = $d_memployee['branch_name'];
					if($d_memployee['MName'] === ""){
						$employeeName 	= $d_memployee['FName'].' '.$d_memployee['LName'];
						$pyc_EmpName 	= $d_memployee['LName'].', '.$d_memployee['FName'];
					}else{
						$employeeName 	= $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
						$pyc_EmpName 	= $d_memployee['LName'].', '.$d_memployee['FName'];
					}

					$EmpID 	= $d_memployee['EmpID'];
					$AppID 	= $d_memployee['me_appID'];
					
					$workID = $d_memployee['me_empwsID'];
					$mmecID = $d_memployee['me_mecID'];

					$q_workStatus 	= "SELECT * FROM employmentworkstatus WHERE empws_id='$workID'";
					$r_workStatus 	= mysqli_query($conhris,$q_workStatus) or die(mysql_error());
					$d_workStatus 	= mysqli_num_rows($r_workStatus);
					if($d_workStatus > 0 ){
						while($d_workStatus = mysqli_fetch_assoc($r_workStatus)) {
							$empws_metID = $d_workStatus['empws_metID'];
						}
					}else{
						$empws_metID = 0;
					}

					$mpositionID 	= $d_memployee['mpos_id'];

					$mpos_particular= strtoupper($d_memployee['mpos_particular']);
					
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= str_replace(" - ", "-", $employeeName);
				    $hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

					if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
						$CallSign 	= '';
					}else{
						$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
					}

					$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					}else{
						$imagesource = "../../../motormate_hrms/dist/img/temp.png";
					}

					$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='open' order by tkc_id desc limit 0,1";
					$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
					$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
					if($d_tperiodcover > 0 ){
						while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
							$tperiodcover 	= $d_tperiodcover['tkc_periodCover'];
							$arrperiodcover = explode(" ",$tperiodcover);
							$tperiodstart 	= date('Y-m-d', strtotime($arrperiodcover[0]));
							$tperiodend 	= date('Y-m-d', strtotime($arrperiodcover[1]));
							$periodDay		= date('d', strtotime($arrperiodcover[1]));
							if($periodDay == 15){
								$payrollDate = date("Y-m-t", strtotime($tperiodend));
							}else{
								$payrollDate = date("Y-m-d", strtotime("+15 days", strtotime($tperiodend)));
							}
				    	}
					}else{
						$tperiodstart 	= date('Y-m-d');
						$tperiodend 	= date('Y-m-d');
						$payrollDate 	= date("Y-m-d", strtotime("+15 days", strtotime($tperiodend)));
					}

					$tdtrt_periodYear 	= date('Y', strtotime($tperiodstart));
					$tdtrt_periodMonth 	= date('m', strtotime($tperiodstart));

					$lateallowance 	= 15;
					$q_ttardiness 	= "SELECT * FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and tdtrt_periodYear='$tdtrt_periodYear' 
									and tdtrt_periodMonth='$tdtrt_periodMonth' and tdtrt_remarks='open'";
					$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
					$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
					if($d_ttardiness > 0 ){
						while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
							$lateallowance = $d_ttardiness['tdtrt_remaining'];
						}
					}

					$q_pyconverter 	= "SELECT * FROM payroll_atmnumber WHERE atm_EmpID='$EmpID' order by atm_effectiveDate desc limit 0,1";
					$r_pyconverter 	= mysqli_query($conhris,$q_pyconverter) or die(mysql_error());
					$d_pyconverter 	= mysqli_num_rows($r_pyconverter);
					if($d_pyconverter > 0 ){
						while($d_pyconverter = mysqli_fetch_assoc($r_pyconverter)) {
							$atm_id 	= $d_pyconverter['atm_id'];
							$atm_number = $d_pyconverter['atm_number'];
						}
					}else{
						$atm_id 	= 0;
						$atm_number = 'cash'.$EmpID;
					}

					$q_memprate = "SELECT * FROM employmentrate WHERE empr_appID='$AppID' and empr_periodDate<='$tperiodend' 
								order by empr_periodDate desc limit 0,1";
					$r_memprate = mysqli_query($conhris,$q_memprate) or die(mysql_error());
					$d_memprate = mysqli_num_rows($r_memprate);
					if($d_memprate > 0 ){
						while($d_memprate = mysqli_fetch_assoc($r_memprate)) {
							$empr_period 	= $d_memprate['empr_period'];
							$empr_basic 	= $d_memprate['empr_basic'];
						}
					}else{
						$empr_period 	= "Daily Rate";
						$empr_basic 	= 0;
					}

					$q_attendacedtr = "SELECT * from timekeepingdtr WHERE dtr_EmpID='$EmpID' and dtr_periodStart='$tperiodstart' 
									and dtr_periodEnd='$tperiodend'";
					$r_attendacedtr = mysqli_query($conhris,$q_attendacedtr) or die(mysql_error());
					$d_attendacedtr = mysqli_num_rows($r_attendacedtr);
					if($d_attendacedtr > 0 ){
						while($d_attendacedtr = mysqli_fetch_assoc($r_attendacedtr)) {
							$dtr_id 			= $d_attendacedtr['dtr_id'];
							$dtr_status 		= $d_attendacedtr['dtr_status'];
							$dtr_modifiedAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_attendacedtr['dtr_modifiedAt'])));
				    	}
					}else{
						$dtr_id 			= 0;
						$dtr_status 		= "open";
						$dtr_modifiedAt 	= strtoupper(date('M d, Y h:iA'));
					}

					if($dtr_status === "closed"){

						$itemcolor = "success";
						$totalspan = $dtr_modifiedAt;

						$q_prsummary = "SELECT * from payroll_summary WHERE prs_EmpID='$EmpID' and prs_payrollStart='$tperiodstart' 
										and prs_payrollEnd='$tperiodend'";
						$r_prsummary = mysqli_query($conhris,$q_prsummary) or die(mysql_error());
						$d_prsummary = mysqli_num_rows($r_prsummary);
						if($d_prsummary > 0 ){
							while($d_prsummary = mysqli_fetch_assoc($r_prsummary)) {
								$prs_id 	= $d_prsummary['prs_id'];
								$prs_status = $d_prsummary['prs_status'];
								if($prs_status === "closed"){
									$itemcolor 	= "primary";
								}else{
									$itemcolor 	= "success";
								}
					    	}
						}else{
							$prs_id 	= 0;
							$prs_status = "open";
						}

					}else if($dtr_status === "open"){

						$itemcolor 	= "danger";
						$prs_id 	= 0;
						$prs_status = "open";

					}

					$q_ttardiness 	= "SELECT * FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and tdtrt_periodYear='$tdtrt_periodYear' 
									and tdtrt_periodMonth='$tdtrt_periodMonth' and tdtrt_remarks='open'";
					$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
					$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
					if($d_ttardiness > 0 ){
						while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
							$lateallowance = $d_ttardiness['tdtrt_remaining'];
						}
					}

					echo '

						<li class="list-group-item list-group-item-'.$itemcolor.'">
							<a href="#'.strtoupper($employeeName).'" class="p-0" 
                            	id="dtrID*+*+*'.
                            	$EmpID.'*+*+*'.
                            	strtoupper($employeeName).''.$CallSign.'*+*+*'.
                            	$AppID.'*+*+*'.
                            	$prs_id.'*+*+*'.
                            	$dtr_status.'*+*+*'.
                            	$prs_status.'*+*+*'.
                            	$empr_period.'*+*+*'.
                            	$empr_basic.'*+*+*'.
                            	$lateallowance.'*+*+*'.
                            	$payrollDate.'*+*+*'.
                            	$pyc_EmpName.'*+*+*'.
                            	$branchID.'*+*+*'.
                            	$compID.'*+*+*'.
                            	$empws_metID.'*+*+*'.
                            	$mmecID.'*+*+*'.
                            	$branchName.'*+*+*'.
                            	$atm_id.'*+*+*'.
                            	$atm_number.'*+*+*'.
                            	$mpositionID.'">
		                        <div class="d-flex align-items-center">
		                            <div class="chat-user-img flex-shrink-0 me-2">
		                                <div class="avatar-xs">
		                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
		                                </div>
		                            </div>
		                            <div class="flex-grow-1 overflow-hidden">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($employeeName).''.$CallSign.'</p>
		                                <div class="text-muted fs-xs text-truncate">
		                                	<i class="ri-file-zip-line text-success align-bottom"></i> '.$mpos_particular.'
		                                </div>
		                            </div>
			                    </div>
		                    </a>
	                    </li>

					';

				}
				

			}else{

				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                    <div class="text-center py-5">
	                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any Employee in the List.</p>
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


	if($master_key === 'showlistofmasterfileemployeewithdepartmentpayroll'){

		$comp_id 		= $_POST["comp_id"];
		$branch_id 		= $_POST["branch_id"];
		$dep_ID 		= $_POST["dep_ID"];
		$lateallowance 	= 0;
		$closecounter 	= 0;

		if($dep_ID == 0){
			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) order by me.lname asc";
		}else{
			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) and mdep.mdep_id='$dep_ID' order by me.lname asc";
		}

		$r_memployeecnt = mysqli_query($conhris,$q_memployeecnt) or die(mysql_error());
		$d_memployeecnt = mysqli_fetch_row($r_memployeecnt);
		$memployeecnt 	= $d_memployeecnt[0];
		
		if($memployeecnt == 0){
			$height = "260";
		}else if($memployeecnt <= 8){
			$height = $memployeecnt * 58.3;
		}else{
			$height = "466.4";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($dep_ID == 0){

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) order by me.lname asc";

			}else{

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) and mdep.mdep_id='$dep_ID' order by me.lname asc";

			}

			$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee 	= mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					$branchID 	= $d_memployee['branch_id'];
					$comp_id 	= $d_memployee['comp_id'];
					if($d_memployee['MName'] === ""){
						$employeeName 	= $d_memployee['FName'].' '.$d_memployee['LName'];
						$pyc_EmpName 	= $d_memployee['LName'].', '.$d_memployee['FName'];
					}else{
						$employeeName 	= $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
						$pyc_EmpName 	= $d_memployee['LName'].', '.$d_memployee['FName'];
					}

					$EmpID 	= $d_memployee['EmpID'];
					$AppID 	= $d_memployee['me_appID'];
					$workID = $d_memployee['me_empwsID'];
					$mmecID = $d_memployee['me_mecID'];

					$q_workStatus 	= "SELECT * FROM employmentworkstatus WHERE empws_id='$workID'";
					$r_workStatus 	= mysqli_query($conhris,$q_workStatus) or die(mysql_error());
					$d_workStatus 	= mysqli_num_rows($r_workStatus);
					if($d_workStatus > 0 ){
						while($d_workStatus = mysqli_fetch_assoc($r_workStatus)) {
							$empws_metID = $d_workStatus['empws_metID'];
						}
					}else{
						$empws_metID = 0;
					}

					$mpositionID 	= $d_memployee['mpos_id'];
					$mpos_particular= strtoupper($d_memployee['mpos_particular']);
					
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= str_replace(" - ", "-", $employeeName);
				    $hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

					if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
						$CallSign 	= '';
					}else{
						$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
					}

					$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					}else{
						$imagesource = "../../../motormate_hrms/dist/img/temp.png";
					}

					$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='open' order by tkc_id desc limit 0,1";
					$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
					$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
					if($d_tperiodcover > 0 ){
						while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
							$tperiodcover 	= $d_tperiodcover['tkc_periodCover'];
							$arrperiodcover = explode(" ",$tperiodcover);
							$tperiodstart 	= date('Y-m-d', strtotime($arrperiodcover[0]));
							$tperiodend 	= date('Y-m-d', strtotime($arrperiodcover[1]));
							$periodDay		= date('d', strtotime($arrperiodcover[1]));
							if($periodDay == 15){
								$payrollDate = date("Y-m-t", strtotime($tperiodend));
							}else{
								$payrollDate = date("Y-m-d", strtotime("+15 days", strtotime($tperiodend)));
							}
				    	}
					}else{
						$tperiodstart 	= date('Y-m-d');
						$tperiodend 	= date('Y-m-d');
						$payrollDate 	= date("Y-m-d", strtotime("+15 days", strtotime($tperiodend)));
					}

					$tdtrt_periodYear 	= date('Y', strtotime($tperiodstart));
					$tdtrt_periodMonth 	= date('m', strtotime($tperiodstart));

					$q_ttardiness 	= "SELECT * FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and tdtrt_periodYear='$tdtrt_periodYear' 
									and tdtrt_periodMonth='$tdtrt_periodMonth' and tdtrt_remarks='open'";
					$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
					$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
					if($d_ttardiness > 0 ){
						while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
							$lateallowance = $d_ttardiness['tdtrt_remaining'];
						}
					}

					$q_pyconverter 	= "SELECT * FROM payroll_atmnumber WHERE atm_EmpID='$EmpID' order by atm_effectiveDate desc limit 0,1";
					$r_pyconverter 	= mysqli_query($conhris,$q_pyconverter) or die(mysql_error());
					$d_pyconverter 	= mysqli_num_rows($r_pyconverter);
					if($d_pyconverter > 0 ){
						while($d_pyconverter = mysqli_fetch_assoc($r_pyconverter)) {
							$atm_id 	= $d_pyconverter['atm_id'];
							$atm_number = $d_pyconverter['atm_number'];
						}
					}else{
						$atm_id 	= 0;
						$atm_number = 'cash'.$EmpID;
					}

					$q_memprate = "SELECT * FROM employmentrate WHERE empr_appID='$AppID' and empr_periodDate<='$tperiodend' 
								order by empr_periodDate desc limit 0,1";
					$r_memprate = mysqli_query($conhris,$q_memprate) or die(mysql_error());
					$d_memprate = mysqli_num_rows($r_memprate);
					if($d_memprate > 0 ){
						while($d_memprate = mysqli_fetch_assoc($r_memprate)) {
							$empr_period 	= $d_memprate['empr_period'];
							$empr_basic 	= $d_memprate['empr_basic'];
							$empr_cola 		= $d_memprate['empr_cola'];
						}
					}else{
						$empr_period 	= "Daily Rate";
						$empr_basic 	= 0;
						$empr_cola 		= 0;
					}

					$q_attendacedtr = "SELECT * from timekeepingdtr WHERE dtr_EmpID='$EmpID' and dtr_periodStart='$tperiodstart' 
									and dtr_periodEnd='$tperiodend'";
					$r_attendacedtr = mysqli_query($conhris,$q_attendacedtr) or die(mysql_error());
					$d_attendacedtr = mysqli_num_rows($r_attendacedtr);
					if($d_attendacedtr > 0 ){
						while($d_attendacedtr = mysqli_fetch_assoc($r_attendacedtr)) {
							$dtr_id 			= $d_attendacedtr['dtr_id'];
							$dtr_status 		= $d_attendacedtr['dtr_status'];
							$dtr_modifiedAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_attendacedtr['dtr_modifiedAt'])));
				    	}
					}else{
						$dtr_id 			= 0;
						$dtr_status 		= "open";
						$dtr_modifiedAt 	= strtoupper(date('M d, Y h:iA'));
					}

					if($dtr_status === "closed"){

						$itemcolor = "success";
						$totalspan = $dtr_modifiedAt;

						$q_prsummary = "SELECT * from payroll_summary WHERE prs_EmpID='$EmpID' and prs_payrollStart='$tperiodstart' 
										and prs_payrollEnd='$tperiodend'";
						$r_prsummary = mysqli_query($conhris,$q_prsummary) or die(mysql_error());
						$d_prsummary = mysqli_num_rows($r_prsummary);
						if($d_prsummary > 0 ){
							while($d_prsummary = mysqli_fetch_assoc($r_prsummary)) {
								$prs_id 	= $d_prsummary['prs_id'];
								$prs_status = $d_prsummary['prs_status'];
								if($prs_status === "closed"){
									$itemcolor 	= "primary";
									$closecounter = $closecounter + 1;
								}else{
									$itemcolor 	= "success";
								}
					    	}
						}else{
							$prs_id 	= 0;
							$prs_status = "open";
						}

					}else if($dtr_status === "open"){

						$itemcolor 	= "danger";
						$prs_id 	= 0;
						$prs_status = "open";

					}

					$q_ttardiness 	= "SELECT * FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and tdtrt_periodYear='$tdtrt_periodYear' 
									and tdtrt_periodMonth='$tdtrt_periodMonth' and tdtrt_remarks='open'";
					$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
					$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
					if($d_ttardiness > 0 ){
						while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
							$lateallowance = $d_ttardiness['tdtrt_remaining'];
						}
					}

					echo '

						<li class="list-group-item list-group-item-'.$itemcolor.'">
							<a href="#'.strtoupper($employeeName).'" class="p-0" 
                            	id="dtrID*+*+*'.
                            	$EmpID.'*+*+*'.
                            	strtoupper($employeeName).''.$CallSign.'*+*+*'.
                            	$AppID.'*+*+*'.
                            	$prs_id.'*+*+*'.
                            	$dtr_status.'*+*+*'.
                            	$prs_status.'*+*+*'.
                            	$empr_period.'*+*+*'.
                            	$empr_basic.'*+*+*'.
                            	$lateallowance.'*+*+*'.
                            	$payrollDate.'*+*+*'.
                            	$pyc_EmpName.'*+*+*'.
                            	$branchID.'*+*+*'.
                            	$comp_id.'*+*+*'.
                            	$empws_metID.'*+*+*'.
                            	$mmecID.'*+*+*'.
                            	$empr_cola.'*+*+*'.
                            	$atm_id.'*+*+*'.
                            	$atm_number.'*+*+*'.
                            	$mpositionID.'">
		                        <div class="d-flex align-items-center">
		                            <div class="chat-user-img flex-shrink-0 me-2">
		                                <div class="avatar-xs">
		                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
		                                </div>
		                            </div>
		                            <div class="flex-grow-1 overflow-hidden">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($employeeName).''.$CallSign.'</p>
		                                <div class="text-muted fs-xs text-truncate">
		                                	<i class="ri-file-zip-line text-success align-bottom"></i> '.$mpos_particular.'
		                                </div>
		                            </div>
			                    </div>
		                    </a>
	                    </li>

					';

				}
				

			}else{

				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                    <div class="text-center py-5">
	                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any <b class="text-dark">Employee</b> in the List.</p>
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

        echo '#*#*#';

        if($memployeecnt != 0){
        	$getpercent = ($closecounter / $memployeecnt) * 100;
        }else{
        	$getpercent = 0;
        }

        if($memployeecnt != $closecounter){
        	$progresscolor = "primary";
        }else{
        	$progresscolor = "success";
        }

        echo '

        	<div class="progress progress-sm">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-'.$progresscolor.'" role="progressbar" style="width: '.round($getpercent,2).'%;" aria-valuenow="'.round($getpercent,2).'" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="d-flex mt-2">
                <p class="flex-grow-1 mb-0">'.$closecounter.' out of '.$memployeecnt.'</p>
                <div class="fw-semibold flex-shrink-0">'.round($getpercent).'%</div>
            </div>

        ';

	}

	// original code here
	// if($master_key === 'showlistofmasterfileemployeewithdepartmentpayroll'){

	// 	$comp_id 	= $_POST["comp_id"];
	// 	$branch_id 	= $_POST["branch_id"];
	// 	$dep_ID 	= $_POST["dep_ID"];

	// 	if($dep_ID == 0){
	// 		$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	// 						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
	// 						and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
	// 						and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
	// 						empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) order by me.lname asc";
	// 	}else{
	// 		$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	// 						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
	// 						and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
	// 						and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
	// 						empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) and mdep.mdep_id='$dep_ID' order by me.lname asc";
	// 	}

	// 	$r_memployeecnt = mysqli_query($conhris,$q_memployeecnt) or die(mysql_error());
	// 	$d_memployeecnt = mysqli_fetch_row($r_memployeecnt);
	// 	$memployeecnt 	= $d_memployeecnt[0];

	// 	if($memployeecnt == 0){
	// 		$height = "230";
	// 	}else if($memployeecnt <= 8){
	// 		$height = $memployeecnt * 58.3;
	// 	}else{
	// 		$height = "466.4";
	// 	}

	// 	echo '
	// 		<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
	// 			<ul class="list-unstyled chat-list">
	// 	';

	// 		if($dep_ID == 0){

	// 			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	// 						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
	// 						and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
	// 						and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
	// 						empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) order by me.lname asc";

	// 		}else{

	// 			$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	// 						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep WHERE me.me_empsID=emps.emps_id 
	// 						and emps.emps_mesID IN (1,21) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
	// 						and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
	// 						empd.empd_mdepID=mdep.mdep_id and me.me_mecID IN (1,5) and mdep.mdep_id='$dep_ID' order by me.lname asc";

	// 		}

	// 		$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
	// 		$d_memployee 	= mysqli_num_rows($r_memployee);
	// 		if($d_memployee > 0 ){
	// 			while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

	// 				if($d_memployee['MName'] === ""){
	// 					$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
	// 				}else{
	// 					$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
	// 				}
	// 				$EmpID 	= $d_memployee['EmpID'];
	// 				$AppID 	= $d_memployee['me_appID'];
	// 				$mpos_particular= strtoupper($d_memployee['mpos_particular']);
					
	// 				$employeeName 	= str_replace("-", " - ", $employeeName);
	// 			    $employeeName 	= str_replace(" - ", "-", $employeeName);
	// 			    $hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

	// 				if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
	// 					$CallSign 	= '';
	// 				}else{
	// 					$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
	// 				}

					// $src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					// if (@getimagesize($src)) {
					// 	$imagesource = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					// }else{
					// 	$imagesource = "../../../motormate_hrms/dist/img/temp.png";
					// }


	// 				$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='open' order by tkc_id desc limit 0,1";
	// 				$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
	// 				$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
	// 				if($d_tperiodcover > 0 ){
	// 					while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
							
	// 						$tperiodcover 	= $d_tperiodcover['tkc_periodCover'];
	// 						$arrperiodcover = explode(" ",$tperiodcover);
	// 						$tperiodstart 	= date('Y-m-d', strtotime($arrperiodcover[0]));
	// 						$tperiodend 	= date('Y-m-d', strtotime($arrperiodcover[1]));

	// 						$periodDay		= date('d', strtotime($arrperiodcover[1]));
	// 						if($periodDay == 15){
	// 							$payrollDate = date("Y-m-t", strtotime($tperiodend));
	// 						}else{
	// 							$payrollDate = date("Y-m-d", strtotime("+15 days", strtotime($tperiodend)));
	// 						}
	// 			    	}

	// 				}else{
	// 					$tperiodstart 	= date('Y-m-d');
	// 					$tperiodend 	= date('Y-m-d');
	// 					$payrollDate 	= date("Y-m-d", strtotime("+15 days", strtotime($tperiodend)));
	// 				}

	// 				$q_tscheduler = "SELECT * FROM timekeepingscheduler as sched, masterfile_tdutyhours as tdh WHERE 
	// 								sched.sched_tdhID=tdh.tdh_id and sched_EmpID='$EmpID' and sched_periodDate<='$tperiodstart' 
	// 								order by sched_periodDate desc limit 0,1";
	// 				$r_tscheduler = mysqli_query($conhris,$q_tscheduler) or die(mysql_error());
	// 				$d_tscheduler = mysqli_num_rows($r_tscheduler);
	// 				if($d_tscheduler > 0 ){
	// 					while($d_tscheduler = mysqli_fetch_assoc($r_tscheduler)) {
	// 						$tdh_hours 		= $d_tscheduler['tdh_hours'];
	// 						$tdh_particular = strtoupper($d_tscheduler['tdh_particular']);
	// 			    	}
	// 				}else{
	// 					$tdh_hours 		= 8;
	// 					$tdh_particular = "UNKNOWN";
	// 				}
	// 				$tdtrt_periodYear 	= date('Y', strtotime($tperiodstart));
	// 				$tdtrt_periodMonth 	= date('m', strtotime($tperiodstart));

	// 				$q_ttardinesscnt = "SELECT COUNT(*), tdtrt_remaining FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$EmpID' and 
	// 								tdtrt_periodYear='$tdtrt_periodYear' and tdtrt_periodMonth='$tdtrt_periodMonth'"; 
	// 				$r_ttardinesscnt = mysqli_query($conhris,$q_ttardinesscnt) or die(mysql_error());
	// 				$d_ttardinesscnt = mysqli_fetch_row($r_ttardinesscnt);
	// 				if($d_ttardinesscnt[0] == 0){

	// 					$q_empdesignation 	= "SELECT * FROM employmentdesignation WHERE empd_appID='$AppID' and empd_effectiveDate<='$tperiodstart' 
	// 										order by empd_effectiveDate desc limit 0,1";
	// 					$r_empdesignation 	= mysqli_query($conhris,$q_empdesignation) or die(mysql_error());
	// 					$d_empdesignation 	= mysqli_num_rows($r_empdesignation);
	// 					if($d_empdesignation > 0 ){
	// 						while($d_empdesignation = mysqli_fetch_assoc($r_empdesignation)) {
	// 							$empd_mposID 	= $d_empdesignation['empd_mposID'];
	// 							$empd_branchID 	= $d_empdesignation['empd_branchID'];

	// 							$q_empposition = "SELECT * FROM employmentposition WHERE epos_compID='$comp_id' and epos_mposID='$empd_mposID'";
	// 							$r_empposition = mysqli_query($conhris,$q_empposition) or die(mysql_error());
	// 							$d_empposition = mysqli_num_rows($r_empposition);
	// 							if($d_empposition > 0 ){
	// 								while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
	// 									$epos_profID = $d_empposition['epos_profID'];
	// 						    	}
	// 							}else{
	// 								$epos_profID = 0;
	// 							}
	// 				    	}
	// 					}else{
	// 						$epos_profID = 0;
	// 					}

	// 					if($epos_profID == 0 || $epos_profID == 15){
	// 						$lateallowance = 15;
	// 					}else{
	// 						$lateallowance = 30;
	// 					}

	// 				}else{
	// 					$lateallowance = $d_ttardinesscnt[1];
	// 				}
						
	// 				$q_emprate 	= "SELECT empr_period, empr_basic FROM employmentrate WHERE empr_appID='$AppID' and empr_periodDate<='$tperiodstart' 
	// 							order by empr_periodDate desc limit 0,1";
	// 				$r_emprate 	= mysqli_query($conhris,$q_emprate) or die(mysql_error());
	// 				$d_emprate 	= mysqli_fetch_row($r_emprate);

	// 				$q_attendacedtr = "SELECT * from timekeepingdtr WHERE dtr_EmpID='$EmpID' and dtr_periodStart='$tperiodstart' 
	// 								and dtr_periodEnd='$tperiodend'";
	// 				$r_attendacedtr = mysqli_query($conhris,$q_attendacedtr) or die(mysql_error());
	// 				$d_attendacedtr = mysqli_num_rows($r_attendacedtr);
	// 				if($d_attendacedtr > 0 ){
	// 					while($d_attendacedtr = mysqli_fetch_assoc($r_attendacedtr)) {
	// 						$dtr_id 			= $d_attendacedtr['dtr_id'];
	// 						$dtr_status 		= $d_attendacedtr['dtr_status'];
	// 						$dtr_modifiedAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_attendacedtr['dtr_modifiedAt'])));
	// 			    	}
	// 				}else{
	// 					$dtr_id 			= 0;
	// 					$dtr_status 		= "open";
	// 					$dtr_modifiedAt 	= strtoupper(date('M d, Y h:iA'));
	// 				}

	// 				if($dtr_id != 0 && $dtr_status === "closed"){

	// 					$itemcolor = "primary";
	// 					$totalspan = $dtr_modifiedAt;

	// 				}else if($dtr_id == 0 || $dtr_status === "open"){

	// 					$itemcolor = "success";
	// 					$hiredDate 	= date('Y-m-d', strtotime($d_memployee['emps_periodDate']));
	// 					$hiredEnd	= date_create($currentDate);
	// 					$hiredDate 	= date_create($hiredDate);
	// 					$hiredDiff 	= date_diff($hiredEnd,$hiredDate);
	// 					$totalwdays = $hiredDiff->format("%a");

	// 					if($totalwdays >= 365){
	// 						$gettempone = $totalwdays / 365;
	// 						if(is_int($gettempone)){
	// 							$totalspan 	= $gettempone.' Years';
	// 						}else{
	// 							$getyear 	= explode(".",$gettempone);
	// 							$tempmonth 	= '.'.$getyear[1];
	// 							$gettemptwo = $tempmonth * 12;
	// 							$getmonth 	= explode(".",$gettemptwo);
	// 							$totalspan 	= $getyear[0].' Years & '.$getmonth[0].' Months';
	// 						}
	// 					}else{
	// 						if($totalwdays >= 30.42){
	// 							$gettempone = $totalwdays / 30.42;
	// 							$getmonths 	= explode(".",$gettempone);
	// 							$tempmonth 	= '.'.$getmonths[1];
	// 							$gettemptwo = $tempmonth * 30.42;
	// 							$getdays 	= number_format($gettemptwo,0);
	// 							$totalspan 	= $getmonths[0].' Months & '.$getdays.' Days';
	// 						}else{
	// 							$totalspan 	= $totalwdays.' Days';
	// 						}
	// 					}

	// 				}

	// 				echo '

	// 					<li class="list-group-item list-group-item-'.$itemcolor.'">
	// 						<a href="#'.strtoupper($employeeName).'" class="p-0" 
	//                                 	id="dtrID*+*+*'.
	//                                 	$EmpID.'*+*+*'.
	//                                 	strtoupper($employeeName).''.$CallSign.'*+*+*'.
	//                                 	$totalspan.'*+*+*'.
	//                                 	$hiredTDate.'*+*+*'.
	//                                 	$AppID.'*+*+*'.
	//                                 	$dtr_id.'*+*+*'.
	//                                 	$dtr_status.'*+*+*'.
	//                                 	$tdh_hours.'*+*+*'.
	//                                 	$tdh_particular.'*+*+*'.
	//                                 	$d_emprate[0].'*+*+*'.
	//                                 	$d_emprate[1].'*+*+*'.
	//                                 	$lateallowance.'*+*+*'.
	//                                 	$payrollDate.'">
	// 	                        <div class="d-flex align-items-center">
	// 	                            <div class="chat-user-img flex-shrink-0 me-2">
	// 	                                <div class="avatar-xs">
	// 	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	// 	                                </div>
	// 	                            </div>
	// 	                            <div class="flex-grow-1 overflow-hidden">
	//                                 	<p class="fw-medium text-truncate mb-0">'.strtoupper($employeeName).''.$CallSign.'</p>
	// 	                                <div class="text-muted fs-xs text-truncate">
	// 	                                	<i class="ri-file-zip-line text-success align-bottom"></i> '.$mpos_particular.'
	// 	                                </div>
	// 	                            </div>
	// 		                    </div>
	// 	                    </a>
	//                     </li>

	// 				';

	// 			}
				

	// 		}else{

	// 			echo '

	// 				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	//                     <div>
	//                         <div class="card rounded-0 border-top border-dashed">
	//                             <div class="card rounded-0 border-0 shadow-none mb-0">
	//                                 <div class="card-body">
	//                                     <div class="text-center py-5">
	//                                         <i class="ph-magnifying-glass fs-1 text-primary"></i>
	//                                         <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	//                                         <p class="text-muted mb-0">We did not find any Employee in the List.</p>
	//                                     </div>
	//                                 </div>
	//                             </div>
	//                         </div>
	//                     </div>
	//                 </div>

	// 			';

	// 		}


	// 	echo '
    //     		</ul>
    //     	</div>
    //     ';

	// }


	if($master_key === 'selectlistofmasterfilenoinout'){

		$q_mnoinout = "SELECT * FROM masterfile_timekeepingnoinout WHERE mtnio_status='active' order by mtnio_id asc";
		$r_mnoinout = mysqli_query($conhris,$q_mnoinout) or die(mysql_error());
		$d_mnoinout = mysqli_num_rows($r_mnoinout);
		if($d_mnoinout > 0 ){
			while($d_mnoinout = mysqli_fetch_assoc($r_mnoinout)) {
				$mtnio_id 		= $d_mnoinout['mtnio_id'];
				$mtnio_time 	= date("H:i", strtotime($d_mnoinout['mtnio_time']));
				$mtnio_penalty 	= $d_mnoinout['mtnio_penalty'];
				echo '<option id="'.$mtnio_id.'*+*+*'.$mtnio_time.'*+*+*'.$mtnio_penalty.'">'.strtoupper($d_mnoinout['mtnio_remark']).'</option>';
			}
		}else{
			echo '<option id="0">No Available Penalty</option>';
		}

	}

	if($master_key === 'selectlistofavailablehmoquotation'){
		echo '<option id="0*+*+*0">AVAILABLE HMO QUOTATION</option>';
		$q_mhmoqoute = "SELECT * FROM masterfile_benefitshmoquote WHERE quo_status='active' order by quo_id asc";
		$r_mhmoqoute = mysqli_query($conhris,$q_mhmoqoute) or die(mysql_error());
		$d_mhmoqoute = mysqli_num_rows($r_mhmoqoute);
		if($d_mhmoqoute > 0 ){
			while($d_mhmoqoute = mysqli_fetch_assoc($r_mhmoqoute)) {
				$quo_id 		= $d_mhmoqoute['quo_id'];	
				$quo_serial 	= $d_mhmoqoute['quo_serial'];
				$quo_particular = $d_mhmoqoute['quo_particular'];
				$quo_roomboard 	= $d_mhmoqoute['quo_roomboard'];
				$quo_maxlimit 	= $d_mhmoqoute['quo_maxlimit'];
				$quo_withoutfee = $d_mhmoqoute['quo_withoutfee'];
				$quo_withvat 	= $d_mhmoqoute['quo_withvat'];
				$quo_monthly 	= round($d_mhmoqoute['quo_monthly'],2);
				$quo_status 	= $d_mhmoqoute['quo_status'];

				$q_hmolimit = "SELECT * FROM masterfile_benefitshmolimit WHERE lim_id='$quo_maxlimit'";
				$r_hmolimit = mysqli_query($conhris,$q_hmolimit) or die(mysql_error());
				$d_hmolimit	= mysqli_num_rows($r_hmolimit);
				if($d_hmolimit > 0 ){
					while($d_hmolimit = mysqli_fetch_assoc($r_hmolimit)) {
						$benefitsmaxlimit = number_format($d_hmolimit['lim_particular'],2);
					}
				}else{
					$benefitsmaxlimit = number_format(60000,2);
				}
				echo '<option id="'.$quo_id.'*+*+*'.$quo_monthly.'">'.strtoupper($quo_particular).', '.strtoupper($quo_roomboard).' * '.
						$benefitsmaxlimit.' * '.$quo_monthly.'</option>';
			}
		}

	}


	if($master_key === 'selectlistofmasterfileholidays'){

		$q_mtholidays 	= "SELECT * FROM masterfile_tholidays WHERE thol_status='active' order by thol_id asc";
		$r_mtholidays 	= mysqli_query($conhris,$q_mtholidays) or die(mysql_error());
		$d_mtholidays 	= mysqli_num_rows($r_mtholidays);
		if($d_mtholidays > 0 ){
			while($d_mtholidays = mysqli_fetch_assoc($r_mtholidays)) {
				echo '<option id="'.$d_mtholidays['thol_id'].'">'.strtoupper(htmlspecialchars_decode($d_mtholidays['thol_particular'], ENT_QUOTES)).'</option>';
			}
		}else{
			echo '<option id="0">HOLIDAY</option>';
		}

	}

	if($master_key === 'idDeparment'){

		echo '<option id="0">Select Your Department</option>';
		$q_mdepartment = "SELECT * FROM masterfile_department WHERE mdep_status='active' order by mdep_particular asc";
		$r_mdepartment = mysqli_query($conhris,$q_mdepartment) or die(mysql_error());
		$d_mdepartment = mysqli_num_rows($r_mdepartment);
		if($d_mdepartment > 0 ){
			while($d_mdepartment = mysqli_fetch_assoc($r_mdepartment)) {
				echo '<option id="'.$d_mdepartment['mdep_id'].'">'.strtoupper($d_mdepartment['mdep_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idDivision'){

		echo '<option id="0">Select Your Division</option>';
		$q_mdvision = "SELECT * FROM masterfile_mdvision WHERE mdiv_status='active'";
		$r_mdvision = mysqli_query($conhris,$q_mdvision) or die(mysql_error());
		$d_mdvision = mysqli_num_rows($r_mdvision);
		if($d_mdvision > 0 ){
			while($d_mdvision = mysqli_fetch_assoc($r_mdvision)) {
				echo '<option id="'.$d_mdvision['mdiv_id'].'">'.strtoupper($d_mdvision['mdiv_particular']).'</option>';
			}
		}

	}

	if($master_key === 'selectlistofmasterfileprofiling'){

		// echo '<option id="0">Select Your Profiling</option>';
		$q_mprofiling = "SELECT * FROM masterfile_profiling WHERE prof_status='active' order by prof_id desc";
		$r_mprofiling = mysqli_query($conhris,$q_mprofiling) or die(mysql_error());
		$d_mprofiling = mysqli_num_rows($r_mprofiling);
		if($d_mprofiling > 0 ){
			while($d_mprofiling = mysqli_fetch_assoc($r_mprofiling)) {
				echo '<option id="'.$d_mprofiling['prof_id'].'">'.strtoupper($d_mprofiling['prof_particular']).'</option>';
			}
		}

	}

	if($master_key === 'selectlistofmasterfilepositiontype'){

		// echo '<option id="0">Select Your Profiling</option>';
		$q_positionType = "SELECT * FROM masterfile_positiontype WHERE mpost_status='active' order by mpost_id asc";
		$r_positionType = mysqli_query($conhris,$q_positionType) or die(mysql_error());
		$d_positionType = mysqli_num_rows($r_positionType);
		if($d_positionType > 0 ){
			while($d_positionType = mysqli_fetch_assoc($r_positionType)) {
				echo '<option id="'.$d_positionType['mpost_id'].'">'.strtoupper($d_positionType['mpost_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idRateType'){

		// echo '<option id="0">Select Your Profiling</option>';
		$q_rateType = "SELECT * FROM masterfile_ratetype WHERE mrt_status='active' order by mrt_id asc";
		$r_rateType = mysqli_query($conhris,$q_rateType) or die(mysql_error());
		$d_rateType = mysqli_num_rows($r_rateType);
		if($d_rateType > 0 ){
			while($d_rateType = mysqli_fetch_assoc($r_rateType)) {
				echo '<option id="'.$d_rateType['mrt_id'].'">'.strtoupper($d_rateType['mrt_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idRateTypeEmployment'){

		// echo '<option id="0">Select Your Profiling</option>';
		$q_rateType = "SELECT * FROM masterfile_ratetype WHERE mrt_status='active' order by mrt_id asc limit 0,2";
		$r_rateType = mysqli_query($conhris,$q_rateType) or die(mysql_error());
		$d_rateType = mysqli_num_rows($r_rateType);
		if($d_rateType > 0 ){
			while($d_rateType = mysqli_fetch_assoc($r_rateType)) {
				echo '<option id="'.$d_rateType['mrt_id'].'">'.strtoupper($d_rateType['mrt_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idAllowanceType'){

		// echo '<option id="0">Select Your Profiling</option>';
		$q_allowanceType = "SELECT * FROM masterfile_allowancestype WHERE mac_status='active' order by mac_id asc";
		$r_allowanceType = mysqli_query($conhris,$q_allowanceType) or die(mysql_error());
		$d_allowanceType = mysqli_num_rows($r_allowanceType);
		if($d_allowanceType > 0 ){
			while($d_allowanceType = mysqli_fetch_assoc($r_allowanceType)) {
				echo '<option id="'.$d_allowanceType['mac_id'].'">'.strtoupper($d_allowanceType['mac_particular']).'</option>';
			}
		}

	}


	if($master_key === 'idDisicpinaryType'){

		// echo '<option id="0">Select Your Profiling</option>';
		$q_disciplineType = "SELECT * FROM masterfile_disciplinetype WHERE mdt_status='active' order by mdt_id asc";
		$r_disciplineType = mysqli_query($conhris,$q_disciplineType) or die(mysql_error());
		$d_disciplineType = mysqli_num_rows($r_disciplineType);
		if($d_disciplineType > 0 ){
			while($d_disciplineType = mysqli_fetch_assoc($r_disciplineType)) {
				echo '<option id="'.$d_disciplineType['mdt_id'].'">'.strtoupper($d_disciplineType['mdt_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idDisicpinaryOffense'){

		// echo '<option id="0">Select Your Profiling</option>';
		$q_disciplineOffense = "SELECT * FROM masterfile_disciplineoffense WHERE mdo_status='active' order by mdo_particular asc";
		$r_disciplineOffense = mysqli_query($conhris,$q_disciplineOffense) or die(mysql_error());
		$d_disciplineOffense = mysqli_num_rows($r_disciplineOffense);
		if($d_disciplineOffense > 0 ){
			while($d_disciplineOffense = mysqli_fetch_assoc($r_disciplineOffense)) {
				echo '<option id="'.$d_disciplineOffense['mdo_id'].'">'.strtoupper($d_disciplineOffense['mdo_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idDisicpinaryVerdict'){

		// echo '<option id="0">Select Your Profiling</option>';
		$q_disciplineVerdict = "SELECT * FROM masterfile_disciplineverdict WHERE mdv_status='active' order by mdv_particular desc";
		$r_disciplineVerdict = mysqli_query($conhris,$q_disciplineVerdict) or die(mysql_error());
		$d_disciplineVerdict = mysqli_num_rows($r_disciplineVerdict);
		if($d_disciplineVerdict > 0 ){
			while($d_disciplineVerdict = mysqli_fetch_assoc($r_disciplineVerdict)) {
				echo '<option id="'.$d_disciplineVerdict['mdv_id'].'">'.strtoupper($d_disciplineVerdict['mdv_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idAccountableForm'){

		echo '<option id="0">Select Accountable Form</option>';
		$q_accountableForm = "SELECT * FROM masterfile_accountableform WHERE ma_status='active' order by ma_code asc";
		$r_accountableForm = mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());
		$d_accountableForm = mysqli_num_rows($r_accountableForm);
		if($d_accountableForm > 0 ){
			while($d_accountableForm = mysqli_fetch_assoc($r_accountableForm)) {
				echo '<option id="'.$d_accountableForm['ma_id'].'">'.strtoupper($d_accountableForm['ma_code']).' • '.strtoupper($d_accountableForm['ma_particular']).'</option>';
			}
		}

	}


	if($master_key === 'Auditorlist'){

		echo '<option id="0">SELECT AUDITOR</option>';
		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";
			

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_status='active'";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {

				$comp_id 	= $d_company['comp_id'];

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
							me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_mdepID='18' and 
							empd.empd_branchID=br.branch_id and br.branch_name in ('Main Office','Revzone') and 
							br.comp_id=com.comp_id and com.comp_id='$comp_id' order by emps.emps_mesID asc, Year(emps.emps_periodDate) asc, me.LName asc";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$EmpID 		= $d_employee['EmpID'];
						$EmpName 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
						echo '<option id="'.$EmpID.'">'.strtoupper($EmpName).'</option>';
						
					}
				}

			}
		}

				

	}


	if($master_key === 'idMonthName'){

        for ($i = 1; $i <= 12; $i++) {
        	$month 		= date('F', mktime(0, 0, 0, $i, 10)); 
        	$monthID 	= str_pad($i, 2, '0', STR_PAD_LEFT); 
    		echo '<option id="'.$monthID.'">'.strtoupper($month).'</option>';
        }

	}

	if($master_key === 'showtimekeepingperiodcover'){

		$q_tperiodcover = "SELECT * from timekeepingperiodcover order by tkc_id desc limit 0,24";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				$tkc_id 			= $d_tperiodcover['tkc_id'];
				$tkc_periodCover 	= $d_tperiodcover['tkc_periodCover'];
				$periodcovertemp 	= (explode(" ",$tkc_periodCover));
				$periodstart 		= $periodcovertemp[0];
				$periodend 			= $periodcovertemp[1];
				echo '<option id="'.$tkc_id.'*+*+*'.$periodstart.'*+*+*'.$periodend.'">'.$periodstart.' • '.$periodend.'</option>';
	    	}
		}

	}

	if($master_key === 'showtimekeepingperiodcoverLatest'){

		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='open' order by tkc_id desc limit 0,1";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				
				$tperiodcover 	= $d_tperiodcover['tkc_periodCover'];
				$arrperiodcover = explode(" ",$tperiodcover);
				$tperiodstart 	= date('Y-m-d', strtotime($arrperiodcover[0]));
				$tperiodend 	= date('Y-m-d', strtotime($arrperiodcover[1]));
				$trapPeriodStart 	= date('Y-m-d', strtotime("-1 day", strtotime($tperiodstart)));
				$trapPeriodEnd 	= date('Y-m-d', strtotime("+2 days", strtotime($tperiodend)));
				echo strtoupper(date('M d, Y', strtotime($tperiodstart))).'*+*+*'.
					strtoupper(date('M d, Y', strtotime($tperiodend))).'*+*+*'.
					$trapPeriodStart.'*+*+*'.
					$trapPeriodEnd;

	    	}
		}else{
			echo strtoupper(date('M d, Y', strtotime(date()))).'*+*+*'.strtoupper(date('M d, Y', strtotime(date())));
		}

	}

	if($master_key === 'showtimekeepingperiodcoverHistoryopencover'){

		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='open' order by tkc_id desc limit 0,1";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				
				date_default_timezone_set("Asia/Manila");
				$tkc_id 			= $d_tperiodcover['tkc_id'];
				$tkc_periodCover 	= $d_tperiodcover['tkc_periodCover'];
				$periodcovertemp 	= (explode(" ",$tkc_periodCover));
				$periodstart 		= date('Y-m-d', strtotime($periodcovertemp[0]));
				$periodend 			= date('Y-m-d', strtotime($periodcovertemp[1]));
				$trapPeriodStart 	= date('m-d-Y', strtotime($periodcovertemp[0]));
				$trapPeriodEnd 		= date('m-d-Y', strtotime($periodend. '+2 days'));
				echo $periodstart.'*+*+*'.$periodend.'*+*+*'.$trapPeriodStart.'*+*+*'.$trapPeriodEnd;

	    	}

		}

	}

	if($master_key === 'showtimekeepingperiodcoverHistory'){

		$q_tperiodcover = "SELECT * from timekeepingperiodcover WHERE tkc_status='closed' order by tkc_id desc limit 0,1";
		$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
		$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
		if($d_tperiodcover > 0 ){
			while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
				
				date_default_timezone_set("Asia/Manila");
				$tkc_id 			= $d_tperiodcover['tkc_id'];
				$tkc_periodCover 	= $d_tperiodcover['tkc_periodCover'];
				$periodcovertemp 	= (explode(" ",$tkc_periodCover));
				$periodstart 		= date('Y-m-d', strtotime($periodcovertemp[0]));
				$periodend 			= date('Y-m-d', strtotime($periodcovertemp[1]));
				$trapPeriodStart 	= date('m-d-Y', strtotime($periodcovertemp[0]));
				$trapPeriodEnd 		= date('m-d-Y', strtotime($periodend. '+2 days'));
				echo $periodstart.'*+*+*'.$periodend.'*+*+*'.$trapPeriodStart.'*+*+*'.$trapPeriodEnd;

	    	}

		}

	}

	if($master_key === 'idExecutiveDepartment'){

		echo '<option selected id="0">No Available Signatory</option>';
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps WHERE me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id and 
					(emps.emps_mesID=1 or emps.emps_mesID=5) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
					and empd.empd_mdepID in (98,109,2,27,102) order by me.LName asc limit 0,50";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['MName'].' '.$d_employee['FName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= $d_employee['mpos_particular'];
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];

				echo '<option id="'.$d_employee['EmpID'].'">'.ucwords(strtolower($getName)).'</option>';
				
			}
		}

	}

	if($master_key === 'idExecutiveCutoffDays'){

		$lastday = date("t", strtotime($createdAt));
		echo '<option selected id="0">No Cut-off Day</option>';
		for ($x = 1; $x <= $lastday; $x++) {
			echo '<option id="'.$x.'">'.$x.'</option>';
		}

	}

	if($master_key === 'idTimekeepingRemark'){

		$q_timekeepingRemark = "SELECT * FROM masterfile_timekeepingremarks WHERE mtkr_status='active' order by mtkr_particular asc";
		$r_timekeepingRemark = mysqli_query($conhris,$q_timekeepingRemark) or die(mysql_error());
		$d_timekeepingRemark = mysqli_num_rows($r_timekeepingRemark);
		if($d_timekeepingRemark > 0 ){
			while($d_timekeepingRemark = mysqli_fetch_assoc($r_timekeepingRemark)) {
				echo '<option id="'.$d_timekeepingRemark['mtkr_id'].'">'.strtoupper($d_timekeepingRemark['mtkr_particular']).'</option>';
			}
		}

	}


	if($master_key === 'showlistofmasterfiletimekeepingremarks'){

		$q_timekeepingRemark = "SELECT * FROM masterfile_timekeepingremarks WHERE mtkr_status='active' order by mtkr_id asc";
		$r_timekeepingRemark = mysqli_query($conhris,$q_timekeepingRemark) or die(mysql_error());
		$d_timekeepingRemark = mysqli_num_rows($r_timekeepingRemark);
		if($d_timekeepingRemark > 0 ){
			while($d_timekeepingRemark = mysqli_fetch_assoc($r_timekeepingRemark)) {
				echo '<option id="'.$d_timekeepingRemark['mtkr_id'].'">'.strtoupper($d_timekeepingRemark['mtkr_particular']).'</option>';
			}
		}else{
			echo '<option id="0" selected>REMARKS</option>';
		}

	}

	

	if($master_key === 'getfirsttrackingcategory'){

		$q_trackingcategory = "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_privileges!='hristimekeeping' and mtkth_status='active' 
							order by mtkth_particular asc limit 0,1";
		$r_trackingcategory = mysqli_query($conhris,$q_trackingcategory) or die(mysql_error());
		$d_trackingcategory = mysqli_num_rows($r_trackingcategory);
		if($d_trackingcategory > 0 ){
			while($d_trackingcategory = mysqli_fetch_assoc($r_trackingcategory)) {
				$mtkth_attlog = $d_trackingcategory['mtkth_attlog'];
			}
		}else{
			$mtkth_attlog = 0;
		}

		echo $mtkth_attlog;

	}


	if($master_key === 'showlistofmasterfiletrackingcategory'){

		if($configCategory === "hrtimekeeping" || $configCategory === "superadministrator"){
			$q_trackingcategory = "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_status='active' order by mtkth_particular asc";
		}else{
			$q_trackingcategory = "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_privileges!='hristimekeeping' and 
								mtkth_status='active' order by mtkth_particular asc";
		}

		$r_trackingcategory = mysqli_query($conhris,$q_trackingcategory) or die(mysql_error());
		$d_trackingcategory = mysqli_num_rows($r_trackingcategory);
		if($d_trackingcategory > 0 ){
			while($d_trackingcategory = mysqli_fetch_assoc($r_trackingcategory)) {
				if($d_trackingcategory['mtkth_attlog'] == 0){
					$totalLogs = "No";
				}else{
					$totalLogs = $d_trackingcategory['mtkth_attlog'];
				}
				echo '<option id="'.$d_trackingcategory['mtkth_id'].'*+*+*'.$d_trackingcategory['mtkth_attlog'].'">'.
					strtoupper($d_trackingcategory['mtkth_particular']).', '.$totalLogs.' Attlog</option>';
			}
		}

	}

	if($master_key === 'showlistofmasterfileunderovercategory'){

		$q_tactivityunderover = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id IN (21,22) and mtka_status='active'";
		$r_tactivityunderover = mysqli_query($conhris,$q_tactivityunderover) or die(mysql_error());
		$d_tactivityunderover = mysqli_num_rows($r_tactivityunderover);
		if($d_tactivityunderover > 0 ){
			while($d_tactivityunderover = mysqli_fetch_assoc($r_tactivityunderover)) {

				$mtka_id 			= $d_tactivityunderover['mtka_id'];
				$mtka_code 			= $d_tactivityunderover['mtka_code'];
				$mtka_type 			= $d_tactivityunderover['mtka_type'];
				$mtka_particular 	= strtoupper($d_tactivityunderover['mtka_particular']);

				echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';

			}
		}

	}

	// if($master_key === 'showlistofmasterfiletrackingcategory'){

	// 	$q_trackingcategory = "SELECT * FROM masterfile_trackingcategory WHERE mtkth_status='active' order by mtkth_particular asc";
	// 	$r_trackingcategory = mysqli_query($conhris,$q_trackingcategory) or die(mysql_error());
	// 	$d_trackingcategory = mysqli_num_rows($r_trackingcategory);
	// 	if($d_trackingcategory > 0 ){
	// 		while($d_trackingcategory = mysqli_fetch_assoc($r_trackingcategory)) {
	// 			echo '<option id="'.$d_trackingcategory['mtkth_id'].'">'.strtoupper($d_trackingcategory['mtkth_particular']).' ('.strtoupper($d_trackingcategory['mtkth_attlog']).' Attlog)</option>';
	// 		}
	// 	}

	// }

	if($master_key === 'idBloodType'){

		$q_mbloodType = "SELECT * FROM masterfile_bloodtype WHERE mbtype_status='active' order by mbtype_particular asc";
		$r_mbloodType = mysqli_query($conhris,$q_mbloodType) or die(mysql_error());
		$d_mbloodType = mysqli_num_rows($r_mbloodType);
		if($d_mbloodType > 0 ){
			while($d_mbloodType = mysqli_fetch_assoc($r_mbloodType)) {
				echo '<option id="'.$d_mbloodType['mbtype_id'].'">'.strtoupper($d_mbloodType['mbtype_particular']).'</option>';
			}
		}

	}


	if($master_key === 'idTimekeepingActivities'){

		$me_gender 		= $_POST["me_gender"];
		$getCivilStatus = $_POST["getCivilStatus"];
		echo '<option id="all*+*+*0">ALL CATEGORY</option>';

		if($me_gender === "Female"){

			 // and mtka_status='active'
			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hriswomen') 
									order by mtka_particular asc";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'">'.strtoupper($d_timekeepingActivities['mtka_particular']).'</option>';
				}
			}

		}else if($me_gender === "Male" && $getCivilStatus === "Married"){

			// and mtka_status='active'
			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hrismenmarried') 
									order by mtka_particular asc";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'">'.strtoupper($d_timekeepingActivities['mtka_particular']).'</option>';
				}
			}

		}else if($me_gender === "Male" || $me_gender === "LGBT"){

			 // and mtka_status='active'
			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall') order by mtka_particular asc";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'">'.strtoupper($d_timekeepingActivities['mtka_particular']).'</option>';
				}
			}

		}

	}

	if($master_key === 'listofmasterfileactivitycategoryManual'){

		$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities order by mtka_particular asc";
		$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
		$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
		if($d_timekeepingActivities > 0 ){
			while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {

				$mtka_id 	= $d_timekeepingActivities['mtka_id'];
				if($mtka_id != 20){

					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';
				}

			}
		}else{
			echo '<option id="all*+*+*0">All Activities</option>';
		}

	}

	if($master_key === 'listofmasterfileactivitycategory'){

		echo '<option id="all*+*+*0">All Activities</option>';
		$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities order by mtka_particular asc";
		$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
		$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
		if($d_timekeepingActivities > 0 ){
			while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {

				$mtka_id 	= $d_timekeepingActivities['mtka_id'];
				if($mtka_id != 20){

					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';
				}

			}
		}

	}

	if($master_key === 'idTimekeepingActivitiesEdit'){

		$me_gender 		= $_POST["me_gender"];
		$getCivilStatus = $_POST["getCivilStatus"];
		$totaldaysinservice;
		if($me_gender === "Female"){

			 // and mtka_status='active'
			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hriswomen') 
									order by mtka_particular asc";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {

					$mtka_id 	= $d_timekeepingActivities['mtka_id'];

					if($mtka_id == 4 || $mtka_id == 5){

						if($totaldaysinservice >= 334){
							echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';
						}

					}else{

						echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';

					}
					
				}
			}

		}else if($me_gender === "Male" && $getCivilStatus === "Married"){

			// and mtka_status='active'
			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hrismenmarried') 
									order by mtka_particular asc";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					$mtka_id 	= $d_timekeepingActivities['mtka_id'];

					if($mtka_id == 4 || $mtka_id == 5){

						if($totaldaysinservice >= 334){
							echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';
						}

					}else{

						echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';

					}

					// echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';
				}
			}

		}else if($me_gender === "Male" || $me_gender === "LGBT"){

			 // and mtka_status='active'
			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall') order by mtka_particular asc";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {

					$mtka_id 	= $d_timekeepingActivities['mtka_id'];

					if($mtka_id == 4 || $mtka_id == 5){

						if($totaldaysinservice >= 334){
							echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';
						}

					}else{

						echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';

					}

					// echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';
				}
			}

		}

	}

	if($master_key === 'showlistofmainmasterfiledesignation'){

		$positioncounter 		= 0;
		$searchmaindesignation 	= $_POST["searchmaindesignation"];

		$q_mposition 	= "SELECT * FROM masterfile_position WHERE mpos_particular LIKE '%".$searchmaindesignation."%' and mpos_status='active' 
						order by mpos_particular desc limit 0,15";
		$r_mposition 	= mysqli_query($conhris,$q_mposition) or die(mysql_error());
		$d_mposition	= mysqli_num_rows($r_mposition);
		if($d_mposition > 0 ){
			while($d_mposition = mysqli_fetch_assoc($r_mposition)) {

				$mpos_id 			= $d_mposition['mpos_id'];
				$mpos_particular 	= htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
				$positioncounter 	= $positioncounter + 1;
				echo '

					<li class="list-group-item list-group-item-info">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <a href="#'.$mpos_id.'" 
                                	id="idPosition*+*+*'.$mpos_id.'*+*+*'.strtoupper($mpos_particular).'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.strtoupper($mpos_particular).'</p></a>
                            </div>
                        </div>
                    </li>

				';
			}
			
		}else{
			$positioncounter = 0;
			echo $positioncounter;
		}

	}

	if($master_key === 'showimmediatedesignation'){

		$positioncount 			= 0;
		$immediatedesignation 	= $_POST["immediatedesignation"];
		// $comp_id 				= $_POST['comp_id'];

		if($config_area === "mgc"){
			
			$q_empposition 	= "SELECT DISTINCT(mpos.mpos_id) FROM employmentposition as epos, masterfile_position as mpos WHERE 
							mpos.mpos_id=epos.epos_mposID and mpos_status='active' and (mpos.mpos_particular LIKE '%".$immediatedesignation."%') 
							order by mpos.mpos_particular asc  limit 0,15";

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_empposition 	= "SELECT DISTINCT(mpos.mpos_id) FROM employmentposition as epos, masterfile_position as mpos WHERE 
							mpos.mpos_id=epos.epos_mposID and epos.epos_compID in ('$selected_id') and mpos_status='active' and 
							(mpos.mpos_particular LIKE '%".$immediatedesignation."%') order by mpos.mpos_particular asc  limit 0,15";

		}

		
		$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
		$d_empposition	= mysqli_num_rows($r_empposition);
		if($d_empposition > 0 ){
			while($d_empposition = mysqli_fetch_assoc($r_empposition)) {

				$mpos_id 		= $d_empposition['mpos_id'];
				$positioncount 	= $positioncount + 1;
				$q_mposition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$mpos_id'";
				$r_mposition 	= mysqli_query($conhris,$q_mposition) or die(mysql_error());
				$d_mposition	= mysqli_num_rows($r_mposition);
				if($d_mposition > 0 ){
					while($d_mposition = mysqli_fetch_assoc($r_mposition)) {

						$mpos_id 			= $d_mposition['mpos_id'];
						$mpos_particular 	= htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
						echo '

							<li class="list-group-item list-group-item-info">
		                        <div class="d-flex align-items-center">
		                            <div class="flex-grow-1 overflow-hidden">
		                                <a href="#'.$mpos_id.'" 
		                                	id="idPosition*+*+*'.$mpos_id.'*+*+*'.strtoupper($mpos_particular).'" 
		                                	class="p-0"><p class="fw-medium text-truncate mb-0">
		                                	'.strtoupper($mpos_particular).'</p></a>
		                            </div>
		                        </div>
		                    </li>

						';
					}
					
				}
				
			}
			
		}else{

			$positioncount = 0;
			echo $positioncount;

		}

	}

	if($master_key === 'directgeneraldesignation'){

		$positioncount 				= 0;
		$directgeneraldesignation 	= $_POST["directgeneraldesignation"];
		// $comp_id 					= $_POST['comp_id'];

		if($config_area === "mgc"){

			$q_empposition 	= "SELECT DISTINCT(mpos.mpos_id) FROM employmentposition as epos, masterfile_position as mpos WHERE 
							mpos.mpos_id=epos.epos_mposID and mpos_status='active' and (mpos.mpos_particular LIKE '%".$directgeneraldesignation."%') 
							order by mpos.mpos_particular asc  limit 0,15";

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_empposition 	= "SELECT DISTINCT(mpos.mpos_id) FROM employmentposition as epos, masterfile_position as mpos WHERE 
							mpos.mpos_id=epos.epos_mposID and epos.epos_compID in ('$selected_id') and mpos_status='active' and 
							(mpos.mpos_particular LIKE '%".$directgeneraldesignation."%') order by mpos.mpos_particular asc  limit 0,15";

		}

		
		$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
		$d_empposition	= mysqli_num_rows($r_empposition);
		if($d_empposition > 0 ){
			while($d_empposition = mysqli_fetch_assoc($r_empposition)) {

				$mpos_id 		= $d_empposition['mpos_id'];
				$positioncount 	= $positioncount + 1;
				$q_mposition 	= "SELECT * FROM masterfile_position WHERE mpos_id='$mpos_id'";
				$r_mposition 	= mysqli_query($conhris,$q_mposition) or die(mysql_error());
				$d_mposition	= mysqli_num_rows($r_mposition);
				if($d_mposition > 0 ){
					while($d_mposition = mysqli_fetch_assoc($r_mposition)) {

						$mpos_id 			= $d_mposition['mpos_id'];
						$mpos_particular 	= htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
						echo '

							<li class="list-group-item list-group-item-info">
		                        <div class="d-flex align-items-center">
		                            <div class="flex-grow-1 overflow-hidden">
		                                <a href="#'.$mpos_id.'" 
		                                	id="idPosition*+*+*'.$mpos_id.'*+*+*'.strtoupper($mpos_particular).'" 
		                                	class="p-0"><p class="fw-medium text-truncate mb-0">
		                                	'.strtoupper($mpos_particular).'</p></a>
		                            </div>
		                        </div>
		                    </li>

						';
					}
					
				}
				
			}
			
		}else{
			$positioncount = 0;
			echo $positioncount;
		}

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
	                                	id="idEmployee*+*+*'.$me_appID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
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

	if($master_key === 'listofmasterfileactivitychangeofdesignation'){

		// and emps.emps_mesID IN (1,21)
		$searchEmployeeVal 	= $_POST["searchEmployeeVal"];

		$q_counter = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id and 
					me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$searchEmployeeVal."%' 
					or me.LName LIKE '%".$searchEmployeeVal."%' or me.CallSign LIKE 
					'%".$searchEmployeeVal."%' or me.MName LIKE '%".$searchEmployeeVal."%') 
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

			$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id and 
						me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$searchEmployeeVal."%' 
						or me.LName LIKE '%".$searchEmployeeVal."%' or me.CallSign LIKE 
						'%".$searchEmployeeVal."%' or me.MName LIKE '%".$searchEmployeeVal."%') 
						order by emps.emps_mesID asc limit 0,15";
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$EmpID 			= $d_employee['EmpID'];
					$me_appID 		= $d_employee['me_appID'];
					$getName 		= $d_employee['FName'].' '.substr($d_employee['MName'], 0, 1).'. '.$d_employee['LName'];
					$empWStatusID 	= $d_employee['me_empwsID'];
					$mpositionName 	= strtoupper($d_employee['mpos_particular']);
					$mpositionID 	= $d_employee['mpos_id'];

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

					echo '

						<li class="list-group-item list-group-item-info">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$me_appID.'" class="p-0"
	                                	id="idEmployee*+*+*'.
	                                	$EmpID.'*+*+*'.
	                                	strtoupper($getName).'*+*+*'.
	                                	$mpositionName.'*+*+*'.
	                                	$mpositionID.'"><p class="fw-medium text-truncate mb-0">
	                                	'.ucwords($getName).'</p></a>
	                                	<div class="text-muted fs-xs text-truncate"><i class="ri-user-6-line text-success align-bottom"></i> '.$mpositionName.'</div>
	                            </div>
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
	                                        <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$searchEmployeeVal.'</b> in the List.</p>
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

	if($master_key === 'idEmployeewithButton'){

		$idSearchEmployee 	= $_POST["idSearchEmployee"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
					or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
					'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
					or me.me_companyID LIKE '%".$idSearchEmployee."%') 
					order by emps.emps_mesID asc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= $d_employee['mpos_particular'];
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];

				$fullname 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
				$allname 	= strtoUpper($fullname);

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


				$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
				$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
				$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
				if($d_MEmpStatus > 0 ){
					while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {
						$mes_id = $d_MEmpStatus['mes_id'];
						if($mes_id == 1 || $mes_id == 5){
							$getEmpStatus 	= "<span class='badge bg-success'>".
											$d_MEmpStatus['mes_particular']."</span>";
							$mes_particular = $d_MEmpStatus['mes_particular'];
						}else{
							$getEmpStatus 	= "<span class='badge bg-danger'>".
											$d_MEmpStatus['mes_particular']."</span>";
							$mes_particular = $d_MEmpStatus['mes_particular'];
						}


			    	}
				}else{
					$getEmpStatus 	= "Unknown";
					$mes_particular = "Unknown";
				}
				

	            if($mes_particular === "Active" || $mes_particular === "Transferred"){

	            	$bgcolor = "success";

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
                                <a href="#'.$EmpID.'" 
                                	id="#" class="p-0">
                                	<p class="fw-medium text-truncate mb-0">
                                	'.$allname.'</p>
                                </a>';

                                if($mes_particular === "Active" || $mes_particular === "Transferred"){

                                	echo '<div class="text-muted fs-xs text-truncate">'.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).' • '.$getEmpStatus.'</div>';

                                }else{

                                	echo '<div class="text-muted fs-xs text-truncate">'.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).' • '.$getEmpStatus.'</div>';
                                }
                                
                      echo '</div>

                      		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$getName.' Attlog">
					            <a href="#" class="d-block text-body p-1 px-2" 
					            id="generate*+*+*'.$EmpID.'*+*+*'.$me_appID.'">
					            	<i class="ri-printer-line text-info align-baseline me-1"></i>
					            </a>
					        </div>';

                   echo'</div>
                    </li>

				';
				

			}
			

		}else{

			echo '

				<div class="card rounded-0 border-top border-dashed">
                    <div class="card rounded-0 border-0 shadow-none mb-0">
                        <div class="card-body">
                            <div class="text-center py-5">
                                <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                <h5 class="mt-2">" Uh oh, No Employee Found "</h5>
                                <p class="text-muted mb-0">We did not find any '.$idSearchEmployee.' Employee</p>
                            </div>
                        </div>
                    </div>
                </div>
			';
		}

		
		

	}

	// technical team here ----------->

	if($master_key === 'getTechnicalBranch'){
		
		$q_mainBranch 	= "SELECT * FROM masterfile_company";
		$r_mainBranch 	= mysqli_query($mgcservice,$q_mainBranch) or die(mysql_error());
		$d_mainBranch 	= mysqli_num_rows($r_mainBranch);
		if($d_mainBranch > 0 ){
			while($d_mainBranch = mysqli_fetch_assoc($r_mainBranch)) {
				$mc_branchID 	= $d_mainBranch['mc_branchID'];
				$mc_compID 		= $d_mainBranch['mc_compID'];
	    	}
		}else{
			$mc_branchID 	= 0;
			$mc_compID 		= 0;
		}

		$_SESSION['mc_branchID'] 	= $mc_branchID;
		$_SESSION['mc_compID'] 		= $mc_compID;

	}

	if($master_key === 'idEmployeeMonitoring'){

		echo '<option id="0">ALL TECHNICAL SUPPORT</option>';
		$q_employee = "SELECT * FROM masterfile_employee WHERE me_status='active' order by me_EmpName asc";
		$r_employee = mysqli_query($mgcservice,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {
				echo '<option id="'.$d_employee['me_EmpID'].'">'.strtoupper($d_employee['me_EmpName']).'</option>';
			}
		}

	}

	if($master_key === 'idSelectYear'){

		echo '<option value="0">Select Year</option>';

		$q_compYear = "SELECT * FROM masterfile_company WHERE mc_status='active'";
		$r_compYear = mysqli_query($mgcservice,$q_compYear) or die(mysql_error());
		$d_compYear = mysqli_num_rows($r_compYear);
		if($d_compYear > 0 ){
			while($d_compYear = mysqli_fetch_assoc($r_compYear)) {
				$compYearStarted = date('Y',strtotime($d_compYear['mc_createdAt']));
			}
		}else{
			$compYearStarted = date('Y');
		}

		for ($x = date('Y'); $x >= $compYearStarted ; $x--) {

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}


	if($master_key === 'idSelectMonth'){

		$getYear 	= date('Y');
		$compYear 	= $_POST['compYear'];

		if($compYear == $getYear){

			$getMonth = date('m');

		}else{

			$getMonth = 12;

		}

		if($compYear == 0){

			echo '<option value="0">NO MONTH</option>';

		}else{

			for ($i = 1; $i <= $getMonth; $i++) {

	        	$month 		= date('F', mktime(0, 0, 0, $i, 10)); 
	        	$monthID 	= str_pad($i, 2, '0', STR_PAD_LEFT); 

	    		echo '<option id="'.$monthID.'">'.strtoupper($month).'</option>';
	        }

		}
	        

	}

	if($master_key === 'idEmpSearchList'){

		$idEmpSearch = $_POST["idEmpSearch"];
		$mc_compID 	= $_SESSION['mc_compID'];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, employmentstatus as emps, 
					branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) and me.me_empwsID<>0 and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id 
					and com.comp_id='$mc_compID' and me.me_mecID IN (1,5) and (me.FName LIKE '%".$idEmpSearch."%' or me.LName LIKE '%".$idEmpSearch."%' 
					or me.CallSign LIKE '%".$idEmpSearch."%' or me.MName LIKE '%".$idEmpSearch."%') 
					order by emps.emps_mesID asc limit 0,15";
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
					$EmployeeName 	= $FName.' '.strtoupper(substr($MName, 0, 1)).'. '.$LName;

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


	if($master_key === 'idSearchEmployeeNameHREmpID'){

		$empcounterresult 	= 0;
		$idsearchEmployee 	= $_POST["idsearchEmployee"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>0 
					and me.me_empdID=empd.empd_id and empd.empd_mdepID IN (34,123,122) and empd.empd_mposID=mpos.mpos_id and 
					empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and me.me_mecID IN (1,5) and 
					(me.FName LIKE '%".$idsearchEmployee."%' or me.LName LIKE '%".$idsearchEmployee."%' or me.CallSign LIKE 
					'%".$idsearchEmployee."%' or me.MName LIKE '%".$idsearchEmployee."%') 
					order by emps.emps_mesID asc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$me_appID 		= $d_employee['me_appID'];
				$LName 			= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$FName 			= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$MName 			= htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				$getName 		= strtolower($LName.', '.$FName.' '.$MName);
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


				$empcounterresult = $empcounterresult + 1;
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
			$empcounterresult = 0;
			echo $empcounterresult;
		}

	}

	if($master_key === 'idSearchEmployeeNameHR'){

		$empcounterresult 	= 0;
		$idsearchEmployee 	= $_POST["idsearchEmployee"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,21) 
					and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and empd.empd_mdepID IN (34,123,122) and empd.empd_mposID=mpos.mpos_id and 
					empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and me.me_mecID IN (1,5) and (me.FName LIKE '%".$idsearchEmployee."%' 
					or me.LName LIKE '%".$idsearchEmployee."%' or me.CallSign LIKE 
					'%".$idsearchEmployee."%' or me.MName LIKE '%".$idsearchEmployee."%') 
					order by emps.emps_mesID asc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$me_appID 		= $d_employee['me_appID'];
				$LName 			= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
				$FName 			= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
				$MName 			= htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
				$getName 		= strtolower($LName.', '.$FName.' '.$MName);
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


				$empcounterresult = $empcounterresult + 1;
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
                                	id="idEmployee*+*+*'.$me_appID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'" 
                                	class="p-0"><p class="fw-medium text-truncate mb-0">
                                	'.ucwords($getName).'</p></a>
                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-calendar-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>
                            </div>
                        </div>
                    </li>

				';

			}
			
		}else{
			$empcounterresult = 0;
			echo $empcounterresult;
		}

	}


	if($master_key === 'getEmployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["searchemployee"];

		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>0 
						and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' 
						or me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";
		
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

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>0 
						and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE '%".$idSearchEmployee."%' or 
						me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID LIKE '%".$idSearchEmployee."%') 
						order by emps.emps_mesID asc limit 0,15";

	 	
		}


		// $q_counter 	= "SELECT COUNT(*) FROM masterfile_cashflowheader WHERE (mcfh_particular LIKE '%".$idSearchcashFlow."%') 
		// 			order by mcfh_status asc, mcfh_particular asc"; 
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE 
							'%".$idSearchEmployee."%' or me.me_companyID LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";
			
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID<>0 
							and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE '%".$idSearchEmployee."%' or 
							me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID LIKE '%".$idSearchEmployee."%') 
							order by emps.emps_mesID asc limit 0,15";

			}
			
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$EmpID 			= $d_employee['EmpID'];
					// if($d_employee['MName'] === ""){
					// 	$getName = $d_employee['FName'].' '.$d_employee['LName'];
					// }else{
					// 	$getName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
					// }

					if($d_employee['MName'] === ""){
						$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
					}else{
						$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
					}
					// $employeeName 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= ucwords(strtolower($employeeName));
				    $employeeName 	= str_replace(" - ", "-", $employeeName);

					$empWStatusID 	= $d_employee['me_empwsID'];
					$positionName 	= $d_employee['mpos_particular'];
					$emps_mesID 	= $d_employee['emps_mesID'];
					$me_companyID 	= $d_employee['me_companyID'];
					$me_appID 		= $d_employee['me_appID'];
					$comp_name 		= $d_employee['comp_name'];
					$me_mcsID 		= $d_employee['me_mcsID'];
					$comp_id 		= $d_employee['comp_id'];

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

					// $q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
					// $r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
					// $d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
					// if($d_MEmpStatus > 0 ){
					// 	while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)){
					// 		$mes_particular = $d_MEmpStatus['mes_particular'];
					// 	}
					// }else{
					// 	$mes_particular = "Unknown";
					// }

					$getbadgecolor 	= "info";
					$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
					$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
					$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
					if($d_MEmpStatus > 0 ){
						while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {
							$mes_id = $d_MEmpStatus['mes_id'];
							if($mes_id == 1 || $mes_id == 21){
								$getEmpStatus 	= "<span class='badge bg-success'>".
												$d_MEmpStatus['mes_particular']."</span>";
								$mes_particular = $d_MEmpStatus['mes_particular'];
								$getbadgecolor 	= "success";
							}else{
								$getEmpStatus 	= "<span class='badge bg-danger'>".
												$d_MEmpStatus['mes_particular']."</span>";
								$mes_particular = $d_MEmpStatus['mes_particular'];
								$getbadgecolor 	= "danger";
							}
				    	}
					}else{
						$getEmpStatus 	= "Unknown";
						$mes_particular = "Unknown";
					}

					if($emps_mesID == 1 || $emps_mesID == 21){
						$badge = "success";
					}else{
						$badge = "danger";
					}

					// $q_mcivilStatus = "SELECT * from masterfile_civilstatus WHERE mcs_id='$me_mcsID'";
					// $r_mcivilStatus = mysqli_query($conhris,$q_mcivilStatus) or die(mysql_error());
					// $d_mcivilStatus = mysqli_num_rows($r_mcivilStatus);
					// if($d_mcivilStatus > 0 ){
					// 	while($d_mcivilStatus = mysqli_fetch_assoc($r_mcivilStatus)) {
					// 		echo '<th style="text-align:center;">'.strtoupper($d_mcivilStatus['mcs_particular']).'</th>';
					// 	}
					// }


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
	                                <a href="#'.$EmpID.'" class="p-0"
	                                	id="idEmployee*+*+*'.
	                                	$EmpID.'*+*+*'.
	                                	$employeeName.'*+*+*'.
	                                	$getwrkstatus.'*+*+*'.
	                                	$imagesource.'*+*+*'.
	                                	$positionName.'*+*+*'.
	                                	$mes_particular.'*+*+*'.
	                                	$me_companyID.'*+*+*'.
	                                	$me_appID.'*+*+*'.
	                                	$mes_particular.'*+*+*'.
	                                	$comp_name.'*+*+*'.
	                                	$me_mcsID.'*+*+*'.
	                                	$comp_id.'*+*+*'.
	                                	$badge.'">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$employeeName.'</p>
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

	if($master_key === 'listofmasterfileActiveEmployee'){

		$employeeCount 		= 0;
		$idemployeesearch 	= $_POST["searchemployee"];

		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) 
						and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idemployeesearch."%' or me.LName LIKE '%".$idemployeesearch."%' 
						or me.CallSign LIKE '%".$idemployeesearch."%' or me.MName LIKE '%".$idemployeesearch."%' or 
						me.me_companyID LIKE '%".$idemployeesearch."%') order by emps.emps_mesID asc limit 0,15";
		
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

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) 
						and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and (me.FName LIKE '%".$idemployeesearch."%' 
						or me.LName LIKE '%".$idemployeesearch."%' or me.CallSign LIKE '%".$idemployeesearch."%' or me.MName 
						LIKE '%".$idemployeesearch."%' or me.me_companyID LIKE '%".$idemployeesearch."%') 
						order by emps.emps_mesID asc limit 0,15";

	 	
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) 
							and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and (me.FName LIKE '%".$idemployeesearch."%' or me.LName LIKE '%".$idemployeesearch."%' 
							or me.CallSign LIKE '%".$idemployeesearch."%' or me.MName LIKE '%".$idemployeesearch."%' or 
							me.me_companyID LIKE '%".$idemployeesearch."%') order by emps.emps_mesID asc limit 0,15";
			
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,5) 
							and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and (me.FName LIKE '%".$idemployeesearch."%' 
							or me.LName LIKE '%".$idemployeesearch."%' or me.CallSign LIKE '%".$idemployeesearch."%' or me.MName 
							LIKE '%".$idemployeesearch."%' or me.me_companyID LIKE '%".$idemployeesearch."%') 
							order by emps.emps_mesID asc limit 0,15";

		 	
			}
			
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$currentAddress = "";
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
					$branch_id		= $d_employee['branch_id'];
					$me_appID 		= $d_employee['me_appID'];
					$comp_name 		= $d_employee['comp_name'];
					$me_mcsID 		= $d_employee['me_mcsID'];

					$C_AddressBlkSt 	= $d_employee['C_AddressBlkSt'];
					$C_AddressBrgy 		= $d_employee['C_AddressBrgy'];
					$C_AddressCityTown 	= $d_employee['C_AddressCityTown'];
					$C_AddressProvince 	= $d_employee['C_AddressProvince'];

					if($C_AddressBlkSt != "*"){
						$currentAddress = $currentAddress.''.$C_AddressBlkSt.', ';
					}

					if($C_AddressBrgy != "*"){
						$currentAddress = $currentAddress.''.$C_AddressBrgy.', ';
					}

					if($C_AddressCityTown != "*"){
						$currentAddress = $currentAddress.''.$C_AddressCityTown.', ';
					}

					if($C_AddressProvince != "*"){
						$currentAddress = $currentAddress.''.$C_AddressProvince;
					}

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

					$q_egovtnumber 	= "SELECT * FROM employmentgovernment_number WHERE egovn_EmpID='$EmpID' and egovn_mgovID=1";
					$r_egovtnumber 	= mysqli_query($conhris,$q_egovtnumber) or die(mysql_error());
					$d_egovtnumber 	= mysqli_num_rows($r_egovtnumber);
					if($d_egovtnumber > 0 ){
						while($d_egovtnumber = mysqli_fetch_assoc($r_egovtnumber)) {
							$sssnumber = $d_egovtnumber['egovn_particular'];
				    	}
					}else{
						$sssnumber = "***";
					}

					// $q_empBenefits 	= "SELECT * FROM employmentbenefits WHERE eben_appID='$me_appID'";
					// $r_empBenefits 	= mysqli_query($conhris,$q_empBenefits) or die(mysql_error());
					// $d_empBenefits 	= mysqli_num_rows($r_empBenefits);
					// if($d_empBenefits > 0 ){
					// 	while($d_empBenefits = mysqli_fetch_assoc($r_empBenefits)) {
					// 		$eben_sss = $d_empBenefits['eben_sss'];
				    // 	}
					// }else{
					// 	$eben_sss = "***";
					// }

					$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
					$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
					$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
					if($d_MEmpStatus > 0 ){
						while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {
							$mes_id = $d_MEmpStatus['mes_id'];
							if($mes_id == 1 || $mes_id == 21){
								$getEmpStatus 	= "<span class='badge bg-success'>".
												$d_MEmpStatus['mes_particular']."</span>";
								$mes_particular = $d_MEmpStatus['mes_particular'];
							}else{
								$getEmpStatus 	= "<span class='badge bg-danger'>".
												$d_MEmpStatus['mes_particular']."</span>";
								$mes_particular = $d_MEmpStatus['mes_particular'];
							}


				    	}
					}else{
						$getEmpStatus 	= "Unknown";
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
	                                	id="idEmployee*+*+*'.
	                                	$EmpID.'*+*+*'.
	                                	$employeeName.'*+*+*'.
	                                	$getwrkstatus.'*+*+*'.
	                                	$imagesource.'*+*+*'.
	                                	$positionName.'*+*+*'.
	                                	$getEmpStatus.'*+*+*'.
	                                	$me_companyID.'*+*+*'.
	                                	$me_appID.'*+*+*'.
	                                	$mes_particular.'*+*+*'.
	                                	$comp_name.'*+*+*'.
	                                	$me_mcsID.'*+*+*'.
	                                	$sssnumber.'*+*+*'.
	                                	$currentAddress.'*+*+*'.
	                                	$branch_id.'" 
	                                	class="p-0">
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
	                                        <p class="text-muted mb-0">We did not find any <b class="text-dark">_'.$idemployeesearch.'</b> in the List.</p>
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


	if($master_key === 'idEmployeeInactive'){

		$employeeCount 		= 0;
		$idemployeesearch 	= $_POST["idEmployeeInactiveSearch"];
		$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, employmentstatus as emps, branch as br, 
						company as com WHERE me.me_empsID=emps.emps_id 
						and me.me_empwsID NOT IN (2) and me.me_empdID=empd.empd_id and 
						empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idemployeesearch."%' 
						or me.LName LIKE '%".$idemployeesearch."%' or me.CallSign LIKE 
						'%".$idemployeesearch."%' or me.MName LIKE '%".$idemployeesearch."%' 
						or me.me_companyID LIKE '%".$idemployeesearch."%') 
						order by emps.emps_mesID asc limit 0,15";

		// if($config_area === "mgc"){

		// 	$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
		// 				masterfile_position as mpos, employmentstatus as emps, branch as br, 
		// 				company as com WHERE me.me_empsID=emps.emps_id 
		// 				and me.me_empwsID NOT IN (2) and me.me_empdID=empd.empd_id and 
		// 				empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
		// 				and br.comp_id=com.comp_id and (me.FName LIKE '%".$idemployeesearch."%' 
		// 				or me.LName LIKE '%".$idemployeesearch."%' or me.CallSign LIKE 
		// 				'%".$idemployeesearch."%' or me.MName LIKE '%".$idemployeesearch."%' 
		// 				or me.me_companyID LIKE '%".$idemployeesearch."%') 
		// 				order by emps.emps_mesID asc limit 0,15";
		
		// }else if($config_area === "affiliates"){

		// 	$q_count = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
		// 	$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
		// 	$d_count = mysqli_fetch_row($r_count);

		// 	if($d_count[0] == 1){

		// 		$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
		// 		$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
		// 		$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
		// 		if($d_selectedbranch > 0 ){
		// 			while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
		// 				$get_branchid = $d_selectedbranch['conreq_compID'];
		// 			}
		// 		}
		// 		$selected_id = $get_branchid;
				
		// 	}else{
		// 		$get_branchid 	= '';
		// 		$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
		// 		$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
		// 		$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
		// 		if($d_selectedbranch > 0 ){
		// 			while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
		// 				$get_branchid = $get_branchid.', '.$d_selectedbranch['conreq_compID'];
		// 			}
		// 		}
		// 		$get_branch 	= substr($get_branchid, 1);
		// 		$branchid_array = array_map('intval', explode(',', $get_branch));
		// 		$selected_id 	= implode("','", $branchid_array);
		// 	}

		// 	$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
		// 				masterfile_position as mpos, employmentstatus as emps, branch as br, 
		// 				company as com WHERE me.me_empsID=emps.emps_id 
		// 				and me.me_empwsID NOT IN (2) and me.me_empdID=empd.empd_id and 
		// 				empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
		// 				and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
		// 				and (me.FName LIKE '%".$idemployeesearch."%' 
		// 				or me.LName LIKE '%".$idemployeesearch."%' or me.CallSign LIKE 
		// 				'%".$idemployeesearch."%' or me.MName LIKE '%".$idemployeesearch."%' 
		// 				or me.me_companyID LIKE '%".$idemployeesearch."%') 
		// 				order by emps.emps_mesID asc limit 0,15";

	 	
		// }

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

			// if($config_area === "mgc"){

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id 
							and me.me_empwsID NOT IN (2) and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and (me.FName LIKE '%".$idemployeesearch."%' 
							or me.LName LIKE '%".$idemployeesearch."%' or me.CallSign LIKE 
							'%".$idemployeesearch."%' or me.MName LIKE '%".$idemployeesearch."%' 
							or me.me_companyID LIKE '%".$idemployeesearch."%') 
							order by emps.emps_mesID asc limit 0,15";
			
			// }else if($config_area === "affiliates"){

			// 	$q_count = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			// 	$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			// 	$d_count = mysqli_fetch_row($r_count);

			// 	if($d_count[0] == 1){

			// 		$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
			// 		$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
			// 		$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
			// 		if($d_selectedbranch > 0 ){
			// 			while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
			// 				$get_branchid = $d_selectedbranch['conreq_compID'];
			// 			}
			// 		}
			// 		$selected_id = $get_branchid;
					
			// 	}else{
			// 		$get_branchid 	= '';
			// 		$q_selectedbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
			// 		$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
			// 		$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
			// 		if($d_selectedbranch > 0 ){
			// 			while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
			// 				$get_branchid = $get_branchid.', '.$d_selectedbranch['conreq_compID'];
			// 			}
			// 		}
			// 		$get_branch 	= substr($get_branchid, 1);
			// 		$branchid_array = array_map('intval', explode(',', $get_branch));
			// 		$selected_id 	= implode("','", $branchid_array);
			// 	}

			// 	$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
			// 				masterfile_position as mpos, employmentstatus as emps, branch as br, 
			// 				company as com WHERE me.me_empsID=emps.emps_id 
			// 				and me.me_empwsID NOT IN (2) and me.me_empdID=empd.empd_id and 
			// 				empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
			// 				and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
			// 				and (me.FName LIKE '%".$idemployeesearch."%' 
			// 				or me.LName LIKE '%".$idemployeesearch."%' or me.CallSign LIKE 
			// 				'%".$idemployeesearch."%' or me.MName LIKE '%".$idemployeesearch."%' 
			// 				or me.me_companyID LIKE '%".$idemployeesearch."%') 
			// 				order by emps.emps_mesID asc limit 0,15";

		 	
			// }
			
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$currentAddress = "";
					$EmpID 			= $d_employee['EmpID'];
					if($d_employee['MName'] === ""){
						$memployeeName = $d_employee['FName'].' '.$d_employee['LName'];
					}else{
						$memployeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
					}

					$memployeeName 	= str_replace("-", " - ", $memployeeName);
				    $memployeeName 	= ucwords(strtolower($memployeeName));
				    $memployeeName 	= str_replace(" - ", "-", $memployeeName);
					$empWStatusID 	= $d_employee['me_empwsID'];
					$positionName 	= $d_employee['mpos_particular'];
					$emps_mesID 	= $d_employee['emps_mesID'];
					$me_companyID 	= $d_employee['me_companyID'];
					$branch_id		= $d_employee['branch_id'];
					$me_appID 		= $d_employee['me_appID'];
					$comp_name 		= $d_employee['comp_name'];
					$comp_id 		= $d_employee['comp_id'];
					$me_mcsID 		= $d_employee['me_mcsID'];

					$yearLength		= date('Y', strtotime($d_employee['emps_periodDate']));

					$C_AddressBlkSt 	= $d_employee['C_AddressBlkSt'];
					$C_AddressBrgy 		= $d_employee['C_AddressBrgy'];
					$C_AddressCityTown 	= $d_employee['C_AddressCityTown'];
					$C_AddressProvince 	= $d_employee['C_AddressProvince'];

					if($C_AddressBlkSt != "*"){
						$currentAddress = $currentAddress.''.$C_AddressBlkSt.', ';
					}

					if($C_AddressBrgy != "*"){
						$currentAddress = $currentAddress.''.$C_AddressBrgy.', ';
					}

					if($C_AddressCityTown != "*"){
						$currentAddress = $currentAddress.''.$C_AddressCityTown.', ';
					}

					if($C_AddressProvince != "*"){
						$currentAddress = $currentAddress.''.$C_AddressProvince;
					}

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


					$q_egovtnumber 	= "SELECT * FROM employmentgovernment_number WHERE egovn_EmpID='$EmpID' and egovn_mgovID=1";
					$r_egovtnumber 	= mysqli_query($conhris,$q_egovtnumber) or die(mysql_error());
					$d_egovtnumber 	= mysqli_num_rows($r_egovtnumber);
					if($d_egovtnumber > 0 ){
						while($d_egovtnumber = mysqli_fetch_assoc($r_egovtnumber)) {
							$sssnumber = $d_egovtnumber['egovn_particular'];
				    	}
					}else{
						$sssnumber = "***";
					}

					// $q_empBenefits 	= "SELECT * FROM employmentbenefits WHERE eben_appID='$me_appID'";
					// $r_empBenefits 	= mysqli_query($conhris,$q_empBenefits) or die(mysql_error());
					// $d_empBenefits 	= mysqli_num_rows($r_empBenefits);
					// if($d_empBenefits > 0 ){
					// 	while($d_empBenefits = mysqli_fetch_assoc($r_empBenefits)) {
					// 		$eben_sss = $d_empBenefits['eben_sss'];
				    // 	}
					// }else{
					// 	$eben_sss = "***";
					// }

					$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
					$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
					$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
					if($d_MEmpStatus > 0 ){
						while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {
							$mes_id = $d_MEmpStatus['mes_id'];
							if($mes_id == 1 || $mes_id == 21){
								$getEmpStatus 	= "<span class='badge bg-success'>".
												$d_MEmpStatus['mes_particular']."</span>";
								$empstatusBadge = "success";
								$mes_particular = $d_MEmpStatus['mes_particular'];
							}else{
								$getEmpStatus 	= "<span class='badge bg-danger'>".
												$d_MEmpStatus['mes_particular']."</span>";
								$empstatusBadge = "danger";
								$mes_particular = $d_MEmpStatus['mes_particular'];
							}


				    	}
					}else{
						$getEmpStatus 	= "Unknown";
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
	                                <a href="#'.$EmpID.'" class="p-0"
	                                	id="idEmployee*+*+*'.
	                                	$EmpID.'*+*+*'.
	                                	$memployeeName.'*+*+*'.
	                                	$getwrkstatus.'*+*+*'.
	                                	$imagesource.'*+*+*'.
	                                	$positionName.'*+*+*'.
	                                	$mes_particular.'*+*+*'.
	                                	$me_companyID.'*+*+*'.
	                                	$me_appID.'*+*+*'.
	                                	$mes_particular.'*+*+*'.
	                                	$comp_name.'*+*+*'.
	                                	$me_mcsID.'*+*+*'.
	                                	$sssnumber.'*+*+*'.
	                                	$currentAddress.'*+*+*'.
	                                	$branch_id.'*+*+*'.
	                                	$yearLength.'*+*+*'.
	                                	$comp_id.'*+*+*'.
	                                	$empstatusBadge.'">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$memployeeName.'</p>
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
	                                        <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$idemployeesearch.'</b> in the List.</p>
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


	if($master_key === 'idCertificateCategoryList'){

		echo '<option id="0" selected>Select Certificate Category</option>';
		$q_certificate = "SELECT * FROM masterfile_certificatecategory WHERE mcc_status='active'";
		$r_certificate = mysqli_query($conhris,$q_certificate) or die(mysql_error());
		$d_certificate = mysqli_num_rows($r_certificate);
		if($d_certificate > 0 ){
			while($d_certificate = mysqli_fetch_assoc($r_certificate)) {
				echo '<option id="'.$d_certificate['mcc_id'].'">'.strtoupper($d_certificate['mcc_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idTransactionList'){

		$q_motransaction = "SELECT * FROM masterfile_budgetpayment WHERE mby_status='active'";
		$r_motransaction = mysqli_query($confinance,$q_motransaction) or die(mysql_error());
		$d_motransaction = mysqli_num_rows($r_motransaction);
		if($d_motransaction > 0 ){
			while($d_motransaction = mysqli_fetch_assoc($r_motransaction)) {
				echo '<option id="'.$d_motransaction['mby_id'].'">'.strtoupper(trim($d_motransaction['mby_particular'])).'</option>';
			}
		}else{
			echo '<option id="0" selected>No Available Payment Category</option>';
		}

	}

	if($master_key === 'idAllocationlist'){

		$bmh_id 		= 0;
		$bmh_month 		= date('m');
		$bmh_year 		= date('Y');
		$bmh_compID 	= $_SESSION['company_id'];
		$bmh_branchID 	= $_SESSION['branch_id'];
		$bmh_depID 		= $_SESSION['hris_mdepartmentID'];

		$q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_compID='$bmh_compID' and bmh_branchID='$bmh_branchID' and 
						bmh_depID='$bmh_depID' and bmh_month='$bmh_month' and bmh_year='$bmh_year'";
		$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		$d_bmonthheader = mysqli_num_rows($r_bmonthheader);
		if($d_bmonthheader > 0 ){
			while($d_bmonthheader = mysqli_fetch_assoc($r_bmonthheader)) {
				$bmh_id = $d_bmonthheader['bmh_id'];
			}
		}

		echo '<option id="0" selected>Select Approved Allocation</option>';
		$q_ballocation = "SELECT * FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and bma_status='approved' order by bma_id asc";
		$r_ballocation = mysqli_query($confinance,$q_ballocation) or die(mysql_error());
		$d_ballocation = mysqli_num_rows($r_ballocation);
		if($d_ballocation > 0 ){
			while($d_ballocation = mysqli_fetch_assoc($r_ballocation)) {

				$bma_id 			= $d_ballocation['bma_id'];
				$bma_description 	= htmlspecialchars_decode($d_ballocation['bma_description'], ENT_QUOTES);
				echo '<option id="'.$bma_id.'">'.trim($d_ballocation['bma_description']).'</option>';
			}
		}

	}

	if($master_key === 'idbudgetsignatory'){

		// date('F', mktime(0, 0, 0, $d_vwmbudget['bmh_month'], 10)); 
		date_default_timezone_set("Asia/Manila");
		$q_bsignatory 	= "SELECT * FROM budget_signatory WHERE bsign_compID='$budgetcompID'";
		$r_bsignatory 	= mysqli_query($confinance,$q_bsignatory) or die(mysql_error());
		$d_bsignatory 	= mysqli_num_rows($r_bsignatory);
		if($d_bsignatory > 0 ){
			while($d_bsignatory = mysqli_fetch_assoc($r_bsignatory)) {
				
				$bsign_id 			= $d_bsignatory['bsign_id'];
				$bsign_serial 		= strtoupper($d_bsignatory['bsign_serial']);
				$bsign_createdBy 	= $d_bsignatory['bsign_createdBy'];
				$bsign_cutoff 		= $d_bsignatory['bsign_cutoff'];
				$bsign_signEmpID 	= $d_bsignatory['bsign_signEmpID'];
				$bsign_status 		= $d_bsignatory['bsign_status'];

			}
		}else{

			$bsign_id 			= 0;
			$bsign_serial 		= strtoupper($comp_serial);
			$bsign_createdBy 	= $comp_createdBy;
			$bsign_cutoff 		= "No Cut-off Day";
			$bsign_signEmpID 	= 0;
			$bsign_status 		= "inactive";

		}

		if($bsign_cutoff == 0){
			$cutoffdate = strtoupper(date('F t, Y'));
			$cutdate 	= date('Y-m-t');
			echo $bsign_cutoff.'*+*+*'.$bsign_signEmpID.'*+*+*'.$bsign_status.'*+*+*'.$cutoffdate;
		}else{
			$cutyear 	= date('Y');
			$cutmonth 	= date('F');
			$cutmnum 	= date('m');
			$cutdate 	= date('Y-m-d', strtotime($cutyear.'-'.$cutmnum.'-'.$bsign_cutoff));
			echo $bsign_cutoff.'*+*+*'.$bsign_signEmpID.'*+*+*'.$bsign_status.'*+*+*'.
				ucwords(strtolower($_SESSION['budgetmonthName'])).', '.$_SESSION['bmh_year'].' Budget * Cut-off : '.$cutmonth.' '.
				ordinal($bsign_cutoff).', '.$cutyear.' 11:59 PM';
		}

		$_SESSION['cutoffbudgesession'] = $cutdate;
		$_SESSION['budgetsignatoryID'] 	= $bsign_signEmpID;

	}


	include("conn_close.php");
	
 ?>