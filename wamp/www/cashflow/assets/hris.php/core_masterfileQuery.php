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
	$currentYear 		= date('Y');

	if($master_key === 'idCompany'){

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

	if($master_key === 'idBankName'){

		echo '<option id="0">SELECT YOUR BANK NAME</option>';
		$q_bankName = "SELECT * FROM masterfile_bankname WHERE mbn_status='active' order by mbn_id asc";
		$r_bankName = mysqli_query($confinance,$q_bankName) or die(mysql_error());
		$d_bankName = mysqli_num_rows($r_bankName);
		if($d_bankName > 0 ){
			while($d_bankName = mysqli_fetch_assoc($r_bankName)) {
				echo '<option id="'.$d_bankName['mbn_id'].'">'.strtoupper($d_bankName['mbn_particular']).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfileYear'){

		echo '<option value="0">YEAR</option>';
		for ($x = date('Y'); $x >= 2024; $x--) {

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}

	if($master_key === 'listofmasterfileMonth'){

		$listofYear = $_POST['listofYear'];
		if($listofYear == 0){
			echo '<option id="0">MONTH</option>';
		}else{

			if($listofYear === $currentYear){
				$currentmonth = date('m');
			}else{
				$currentmonth = 12;
			}

			for ($i = 1; $i <= $currentmonth; $i++) {
	        	$month 		= date('F', mktime(0, 0, 0, $i, 10)); 
	        	$monthID 	= str_pad($i, 2, '0', STR_PAD_LEFT); 
	    		echo '<option id="'.$monthID.'">'.strtoupper($month).'</option>';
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

	if($master_key === 'idYear'){

		for ($x = date('Y'); $x >= 2024; $x--) {

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}


	if($master_key === 'listofmasterfilePassbookType'){

		echo '<option id="0">Select Your Type</option>';
		$q_mpbType = "SELECT * FROM masterfile_passbooktype WHERE mpbt_status='active' order by mpbt_particular asc";
		$r_mpbType = mysqli_query($confinance,$q_mpbType) or die(mysql_error());
		$d_mpbType = mysqli_num_rows($r_mpbType);
		if($d_mpbType > 0 ){
			while($d_mpbType = mysqli_fetch_assoc($r_mpbType)) {
				echo '<option id="'.$d_mpbType['mpbt_id'].'">'.strtoupper($d_mpbType['mpbt_particular']).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfilePassbookCategory'){

		echo '<option id="0">Select Your Category</option>';
		$q_mpbCategory = "SELECT * FROM masterfile_passbookcategory WHERE mpbc_status='active' order by mpbc_id asc";
		$r_mpbCategory = mysqli_query($confinance,$q_mpbCategory) or die(mysql_error());
		$d_mpbCategory = mysqli_num_rows($r_mpbCategory);
		if($d_mpbCategory > 0 ){
			while($d_mpbCategory = mysqli_fetch_assoc($r_mpbCategory)) {
				echo '<option id="'.$d_mpbCategory['mpbc_id'].'">'.strtoupper($d_mpbCategory['mpbc_particular']).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfilePassbookTypenoselection'){

		$q_mpbType = "SELECT * FROM masterfile_passbooktype WHERE mpbt_status='active' order by mpbt_particular asc";
		$r_mpbType = mysqli_query($confinance,$q_mpbType) or die(mysql_error());
		$d_mpbType = mysqli_num_rows($r_mpbType);
		if($d_mpbType > 0 ){
			while($d_mpbType = mysqli_fetch_assoc($r_mpbType)) {
				echo '<option id="'.$d_mpbType['mpbt_id'].'">'.strtoupper($d_mpbType['mpbt_particular']).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfilePassbookCategorynoselection'){

		$q_mpbCategory = "SELECT * FROM masterfile_passbookcategory WHERE mpbc_status='active' order by mpbc_id asc";
		$r_mpbCategory = mysqli_query($confinance,$q_mpbCategory) or die(mysql_error());
		$d_mpbCategory = mysqli_num_rows($r_mpbCategory);
		if($d_mpbCategory > 0 ){
			while($d_mpbCategory = mysqli_fetch_assoc($r_mpbCategory)) {
				echo '<option id="'.$d_mpbCategory['mpbc_id'].'">'.strtoupper($d_mpbCategory['mpbc_particular']).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfilepassbooksubcategorynoselection'){

		$cibt_mpbtID 		= $_POST['cibt_mpbtID'];
		$cibt_mpbcID 		= $_POST['cibt_mpbcID'];
		$q_mpbSubcategory 	= "SELECT * FROM masterfile_passbooksubcategory WHERE mpbsc_mpbcID='$cibt_mpbcID' and 
							mpbsc_mpbtID='$cibt_mpbtID' and mpbsc_status='active' order by mpbsc_particular asc";
		$r_mpbSubcategory 	= mysqli_query($confinance,$q_mpbSubcategory) or die(mysql_error());
		$d_mpbSubcategory 	= mysqli_num_rows($r_mpbSubcategory);
		if($d_mpbSubcategory > 0 ){
			while($d_mpbSubcategory = mysqli_fetch_assoc($r_mpbSubcategory)) {
				echo '<option id="'.$d_mpbSubcategory['mpbsc_id'].'">'.strtoupper($d_mpbSubcategory['mpbsc_particular']).'</option>';
			}
		}

	}


	if($master_key === 'listofmasterfilePassbookTypeTransaction'){

		echo '<option id="0">ALL TYPE</option>';
		$q_mpbType = "SELECT * FROM masterfile_passbooktype WHERE mpbt_status='active' order by mpbt_particular asc";
		$r_mpbType = mysqli_query($confinance,$q_mpbType) or die(mysql_error());
		$d_mpbType = mysqli_num_rows($r_mpbType);
		if($d_mpbType > 0 ){
			while($d_mpbType = mysqli_fetch_assoc($r_mpbType)) {
				echo '<option id="'.$d_mpbType['mpbt_id'].'">'.strtoupper($d_mpbType['mpbt_particular']).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfilePassbookCategoryTransaction'){

		echo '<option id="0">ALL CATEGORY</option>';
		$q_mpbCategory = "SELECT * FROM masterfile_passbookcategory WHERE mpbc_status='active' order by mpbc_id asc";
		$r_mpbCategory = mysqli_query($confinance,$q_mpbCategory) or die(mysql_error());
		$d_mpbCategory = mysqli_num_rows($r_mpbCategory);
		if($d_mpbCategory > 0 ){
			while($d_mpbCategory = mysqli_fetch_assoc($r_mpbCategory)) {
				echo '<option id="'.$d_mpbCategory['mpbc_id'].'">'.strtoupper($d_mpbCategory['mpbc_particular']).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfilepassbooksubcategoryTransaction'){

		$mpbtID 	= $_POST['mpbtID'];
		$mpbcID 	= $_POST['mpbcID'];
		echo '<option id="0" selected>ALL SUB-CATEGORY</option>';
		if($mpbtID != 0 && $mpbcID != 0){

			$q_mcinbsubcategory = "SELECT * FROM masterfile_passbooksubcategory WHERE mpbsc_mpbcID='$mpbcID' and 
								mpbsc_mpbtID='$mpbtID' and mpbsc_status='active' order by mpbsc_particular asc";

		}else if($mpbtID != 0 && $mpbcID == 0){

			$q_mcinbsubcategory = "SELECT * FROM masterfile_passbooksubcategory WHERE mpbsc_mpbtID='$mpbtID' and 
								mpbsc_status='active' order by mpbsc_particular asc";
		}else if($mpbtID == 0 && $mpbcID != 0){

			$q_mcinbsubcategory = "SELECT * FROM masterfile_passbooksubcategory WHERE mpbsc_mpbcID='$mpbcID' and 
								mpbsc_status='active' order by mpbsc_particular asc";
		}else{
			$q_mcinbsubcategory = "SELECT * FROM masterfile_passbooksubcategory WHERE mpbsc_status='active' order by mpbsc_particular asc";
		}
			
		$r_mpbSubcategory 	= mysqli_query($confinance,$q_mcinbsubcategory) or die(mysql_error());
		$d_mpbSubcategory 	= mysqli_num_rows($r_mpbSubcategory);
		if($d_mpbSubcategory > 0 ){
			while($d_mpbSubcategory = mysqli_fetch_assoc($r_mpbSubcategory)) {
				echo '<option id="'.$d_mpbSubcategory['mpbsc_id'].'">'.strtoupper($d_mpbSubcategory['mpbsc_particular']).'</option>';
			}

		}
			

	}

	if($master_key === 'listofmasterfilePassbookTransaction'){

		// echo '<option id="0">CASH-in-BANK PASSBOOK</option>';
		$q_mpbpassbook = "SELECT * FROM masterfile_passbook WHERE mpb_status='active' order by mpb_id asc";
		$r_mpbpassbook = mysqli_query($confinance,$q_mpbpassbook) or die(mysql_error());
		$d_mpbpassbook = mysqli_num_rows($r_mpbpassbook);
		if($d_mpbpassbook > 0 ){
			while($d_mpbpassbook = mysqli_fetch_assoc($r_mpbpassbook)) {
				echo '<option id="'.$d_mpbpassbook['mpb_id'].'">'.trim(strtoupper($d_mpbpassbook['mpb_number']).', '.strtoupper($d_mpbpassbook['mpb_particular'])).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfilePassbook'){

		// echo '<option id="0">CASH-in-BANK PASSBOOK</option>';
		$q_mpbpassbook = "SELECT * FROM masterfile_passbook WHERE mpb_status='active' order by mpb_id asc";
		$r_mpbpassbook = mysqli_query($confinance,$q_mpbpassbook) or die(mysql_error());
		$d_mpbpassbook = mysqli_num_rows($r_mpbpassbook);
		if($d_mpbpassbook > 0 ){
			while($d_mpbpassbook = mysqli_fetch_assoc($r_mpbpassbook)) {
				echo '<option id="'.$d_mpbpassbook['mpb_id'].'">'.trim(strtoupper($d_mpbpassbook['mpb_number']).', '.strtoupper($d_mpbpassbook['mpb_particular'])).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfilePassbooknoselection'){

		$q_mpbpassbook = "SELECT * FROM masterfile_passbook WHERE mpb_status='active' order by mpb_id asc";
		$r_mpbpassbook = mysqli_query($confinance,$q_mpbpassbook) or die(mysql_error());
		$d_mpbpassbook = mysqli_num_rows($r_mpbpassbook);
		if($d_mpbpassbook > 0 ){
			while($d_mpbpassbook = mysqli_fetch_assoc($r_mpbpassbook)) {
				echo '<option id="'.$d_mpbpassbook['mpb_id'].'">'.trim(strtoupper($d_mpbpassbook['mpb_number']).', '.strtoupper($d_mpbpassbook['mpb_particular'])).'</option>';
			}
		}

	}

	if($master_key === 'listofmasterfilecompany'){

		
		$q_mcompany = "SELECT * FROM masterfile_company WHERE mcomp_status='active' order by mcomp_id asc";
		$r_mcompany = mysqli_query($confinance,$q_mcompany) or die(mysql_error());
		$d_mcompany = mysqli_num_rows($r_mcompany);
		if($d_mcompany > 0 ){
			while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
				echo '<option id="'.$d_mcompany['mcomp_id'].'">'.strtoupper($d_mcompany['mcomp_particular']).'</option>';
			}
		}else{
			echo '<option id="0">COMPANY</option>';
		}

	}












































	if($master_key === 'idJobOrderCategory'){

		echo '<option id="0">Select Your Category</option>';
		$q_department = "SELECT * FROM masterfile_department WHERE mdep_status='active' order by mdep_particular asc";
		$r_department = mysqli_query($mgcservice,$q_department) or die(mysql_error());
		$d_department = mysqli_num_rows($r_department);
		if($d_department > 0 ){
			while($d_department = mysqli_fetch_assoc($r_department)) {
				echo '<option id="'.$d_department['mdep_id'].'">'.strtoupper($d_department['mdep_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idmpbType'){

		// echo '<option id="0">Select Your Category</option>';
		$q_mpbType = "SELECT * FROM masterfile_mpbType WHERE muc_status='active' order by muc_particular asc";
		$r_mpbType = mysqli_query($mgcservice,$q_mpbType) or die(mysql_error());
		$d_mpbType = mysqli_num_rows($r_mpbType);
		if($d_mpbType > 0 ){
			while($d_mpbType = mysqli_fetch_assoc($r_mpbType)) {
				echo '<option id="'.$d_mpbType['muc_id'].'">'.strtoupper($d_mpbType['muc_particular']).'</option>';
			}
		}

	}


	if($master_key === 'idUnitBrand'){

		echo '<option id="0">Select Your Brand</option>';
		$q_unitBrand = "SELECT * FROM masterfile_unitbrand WHERE mub_status='active' order by mub_particular asc";
		$r_unitBrand = mysqli_query($mgcservice,$q_unitBrand) or die(mysql_error());
		$d_unitBrand = mysqli_num_rows($r_unitBrand);
		if($d_unitBrand > 0 ){
			while($d_unitBrand = mysqli_fetch_assoc($r_unitBrand)) {
				echo '<option id="'.$d_unitBrand['mub_id'].'">'.strtoupper($d_unitBrand['mub_particular']).'</option>';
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


	if($master_key === 'idSpanYear'){

		echo '<option value="Select Year">Select Year</option>';

		for ($x = date('Y'); $x >= 1992; $x--) {

			echo '<option value="'.$x.'">'.$x.'</option>';

		}

	}

	
	if($master_key === 'idDivision'){

		echo '<option id="0">Select Your Division</option>';
		$q_division = "SELECT * FROM masterfile_division WHERE mdiv_status='active'";
		$r_division = mysqli_query($conhris,$q_division) or die(mysql_error());
		$d_division = mysqli_num_rows($r_division);
		if($d_division > 0 ){
			while($d_division = mysqli_fetch_assoc($r_division)) {
				echo '<option id="'.$d_division['mdiv_id'].'">'.strtoupper($d_division['mdiv_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idProfiling'){

		// echo '<option id="0">Select Your Profiling</option>';
		$q_profiling = "SELECT * FROM masterfile_profiling WHERE prof_status='active' order by prof_id desc";
		$r_profiling = mysqli_query($conhris,$q_profiling) or die(mysql_error());
		$d_profiling = mysqli_num_rows($r_profiling);
		if($d_profiling > 0 ){
			while($d_profiling = mysqli_fetch_assoc($r_profiling)) {
				echo '<option id="'.$d_profiling['prof_id'].'">'.strtoupper($d_profiling['prof_particular']).'</option>';
			}
		}

	}

	if($master_key === 'idPositionType'){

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
		$q_accountableForm = "SELECT * FROM masterfile_accountableform WHERE ma_status='active' order by ma_particular desc";
		$r_accountableForm = mysqli_query($conaccountform,$q_accountableForm) or die(mysql_error());
		$d_accountableForm = mysqli_num_rows($r_accountableForm);
		if($d_accountableForm > 0 ){
			while($d_accountableForm = mysqli_fetch_assoc($r_accountableForm)) {
				echo '<option id="'.$d_accountableForm['ma_id'].'">'.strtoupper($d_accountableForm['ma_particular']).' ('.strtoupper($d_accountableForm['ma_code']).')</option>';
			}
		}

	}



	

	if($master_key === 'idPeriodCover'){

		// echo '<option selected id="0">Period Cover</option>';
		$q_covered 	= "SELECT * from timekeepingperiodcover order by tkc_id desc limit 0,12";
		$r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
		$d_covered 	= mysqli_num_rows($r_covered);
		if($d_covered > 0 ){
			while($d_covered = mysqli_fetch_assoc($r_covered)) {
				
				$tkc_id 			= $d_covered['tkc_id'];
				$tkc_periodCover 	= $d_covered['tkc_periodCover'];
				$periodcovertemp 	= (explode(" ",$tkc_periodCover));
				$periodstart 		= $periodcovertemp[0];
				$periodend 			= $periodcovertemp[1];

				echo '<option id="'.$tkc_id.'*+*+*'.$periodstart.'*+*+*'.$periodend.'">'.$periodstart.' • '.$periodend.'</option>';

	    	}

		}

	}

	if($master_key === 'idPeriodCoverLatest'){

		// echo '<option selected id="0">Period Cover</option>';
		$q_covered 	= "SELECT * from timekeepingperiodcover order by tkc_id desc limit 0,1";
		$r_covered 	= mysqli_query($conhris,$q_covered) or die(mysql_error());
		$d_covered 	= mysqli_num_rows($r_covered);
		if($d_covered > 0 ){
			while($d_covered = mysqli_fetch_assoc($r_covered)) {
				
				$tkc_id 			= $d_covered['tkc_id'];
				$tkc_periodCover 	= $d_covered['tkc_periodCover'];
				$periodcovertemp 	= (explode(" ",$tkc_periodCover));
				$periodstart 		= date('Y-m-d', strtotime($periodcovertemp[0]));
				$periodend 			= date('Y-m-d', strtotime($periodcovertemp[1]));

				echo $periodstart.'*+*+*'.$periodend;

	    	}

		}

	}

	if($master_key === 'idExecutiveDepartment'){

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id 
					and (emps.emps_mesID=1 or emps.emps_mesID=5) and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_mdepID='98' order by emps.emps_periodDate desc limit 0,15";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$getName 		= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
				$empWStatusID 	= $d_employee['me_empwsID'];
				$positionName 	= $d_employee['mpos_particular'];
				$emps_mesID 	= $d_employee['emps_mesID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$me_appID 		= $d_employee['me_appID'];

				echo '<option id="'.$d_employee['EmpID'].'">'.ucwords(strtolower($getName)).'</option>';
				
			}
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

	if($master_key === 'idTimekeepingTrackingHeader'){

		$q_timekeepingTrackingHeader = "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_status='active' order by mtkth_particular asc";
		$r_timekeepingTrackingHeader = mysqli_query($conhris,$q_timekeepingTrackingHeader) or die(mysql_error());
		$d_timekeepingTrackingHeader = mysqli_num_rows($r_timekeepingTrackingHeader);
		if($d_timekeepingTrackingHeader > 0 ){
			while($d_timekeepingTrackingHeader = mysqli_fetch_assoc($r_timekeepingTrackingHeader)) {
				echo '<option id="'.$d_timekeepingTrackingHeader['mtkth_id'].'">'.strtoupper($d_timekeepingTrackingHeader['mtkth_particular']).' ('.strtoupper($d_timekeepingTrackingHeader['mtkth_attlog']).' Attlog)</option>';
			}
		}

	}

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
		echo '<option id="all*+*+*0">ALL ACTIVITIES</option>';

		if($me_gender === "Female"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hriswomen') and mtka_status='active'";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'">'.strtoupper($d_timekeepingActivities['mtka_particular']).'</option>';
				}
			}

		}else if($me_gender === "Male" && $getCivilStatus === "Married"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hrismenmarried') 
									and mtka_status='active'";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'">'.strtoupper($d_timekeepingActivities['mtka_particular']).'</option>';
				}
			}

		}else if($me_gender === "Male" || $me_gender === "LGBT"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall') and mtka_status='active'";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'">'.strtoupper($d_timekeepingActivities['mtka_particular']).'</option>';
				}
			}

		}

	}

	if($master_key === 'idTimekeepingActivitiesEdit'){

		$me_gender 		= $_POST["me_gender"];
		$getCivilStatus = $_POST["getCivilStatus"];
		if($me_gender === "Female"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hriswomen') and mtka_status='active'";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';
				}
			}

		}else if($me_gender === "Male" && $getCivilStatus === "Married"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hrismenmarried') 
									and mtka_status='active'";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';
				}
			}

		}else if($me_gender === "Male" || $me_gender === "LGBT"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall') and mtka_status='active'";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					echo '<option id="'.$d_timekeepingActivities['mtka_code'].'*+*+*'.$d_timekeepingActivities['mtka_id'].'*+*+*'.$d_timekeepingActivities['mtka_type'].'">'.$d_timekeepingActivities['mtka_particular'].'</option>';
				}
			}

		}

	}

	if($master_key === 'getMainPosition'){

		$appApprovalPos 		= 0;
		$idSearchMainPosition 	= $_POST["idSearchMainPosition"];

		$q_mPosition 	= "SELECT * FROM masterfile_position WHERE 
						mpos_particular LIKE '%".$idSearchMainPosition."%' and mpos_status='active' 
						order by mpos_particular desc limit 0,15";
		$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
		$d_mPosition	= mysqli_num_rows($r_mPosition);
		if($d_mPosition > 0 ){
			while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

				$mpos_id 			= $d_mPosition['mpos_id'];
				$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
				$appApprovalPos 	= $appApprovalPos + 1;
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
			$appPosition = 0;
			echo $appPosition;
		}

	}

	if($master_key === 'getApprovalPosition'){

		$appApprovalPos 			= 0;
		$idSearchApprovalPosition 	= $_POST["idSearchApprovalPosition"];

		$q_mPosition 	= "SELECT * FROM masterfile_position WHERE 
						mpos_particular LIKE '%".$idSearchApprovalPosition."%' and mpos_status='active' 
						order by mpos_particular desc limit 0,15";
		$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
		$d_mPosition	= mysqli_num_rows($r_mPosition);
		if($d_mPosition > 0 ){
			while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

				$mpos_id 			= $d_mPosition['mpos_id'];
				$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
				$appApprovalPos 	= $appApprovalPos + 1;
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
			$appPosition = 0;
			echo $appPosition;
		}

	}


	if($master_key === 'getDeputyPosition'){

		$appApprovalPos 			= 0;
		$idSearchDeputyPosition 	= $_POST["idSearchDeputyPosition"];

		$q_mPosition 	= "SELECT * FROM masterfile_position WHERE 
						mpos_particular LIKE '%".$idSearchDeputyPosition."%' and mpos_status='active' 
						order by mpos_particular desc limit 0,15";
		$r_mPosition 	= mysqli_query($conhris,$q_mPosition) or die(mysql_error());
		$d_mPosition	= mysqli_num_rows($r_mPosition);
		if($d_mPosition > 0 ){
			while($d_mPosition = mysqli_fetch_assoc($r_mPosition)) {

				$mpos_id 			= $d_mPosition['mpos_id'];
				$mpos_particular 	= htmlspecialchars_decode($d_mPosition['mpos_particular'], ENT_QUOTES);
				$appApprovalPos 	= $appApprovalPos + 1;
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
			$appPosition = 0;
			echo $appPosition;
		}

	}


	if($master_key === 'idEmployee'){

		$idSearchEmployee 	= $_POST["idSearchEmployee"];
		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id and emps.emps_mesID='1' 
					and me.me_empwsID<>0 and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
					or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
					'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%') 
					order by emps.emps_periodDate desc limit 0,15";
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
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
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
		}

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
					order by emps.emps_periodDate desc limit 0,15";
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
                                    <img src="'.$imagesource.'" class="rounded-circle img-fluid" alt="">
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

				<div class="card rounded-0 border-bottom border-top border-dashed">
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


	// include("conn_close.php");
	
 ?>