<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenow 		= date('Y/m/d H:i:s');
	$date_now 		= date('Y/m/d');
	$currentdate 	= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['profile_Appid'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['profile_id'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$hris_category 	= $_SESSION['config_category'];
	$hris_image 	= $_SESSION['hris_image'];
	$EmpID 			= $_SESSION["profile_id"];
	$EmpAppID 		= $_SESSION["profile_Appid"];
	$hris_fullname 	= ucwords(strtolower($_SESSION['hris_fullname']));

	if($master_key === 'getEmployeeInformation'){

		$q_hris = "SELECT * FROM masterfile_employee as me, employmentworkstatus as empws, 
				employmentdesignation as empd, branch as b, company as c, 
				masterfile_position as mpos, employmentstatus as emps, 
				masterfile_employmenttype as met WHERE me.me_empwsID=empws.empws_id 
				and empws.empws_metID=met.met_id and me.me_empdID=empd.empd_id 
				and empd.empd_branchID=b.branch_id and b.comp_id=c.comp_id and 
				empd.empd_mposID=mpos.mpos_id and me.me_empsID=emps.emps_id and 
				emps.emps_mesID<>0 and me.EmpID='$EmpID'";
		$r_hris = mysqli_query($conhris,$q_hris) or die(mysql_error());
		$d_hris = mysqli_num_rows($r_hris);
		if($d_hris > 0 ){
			while($d_hris = mysqli_fetch_assoc($r_hris)) {

				if($d_hris['CallSign'] === '*'){
					$callsign = "No Callsign";
				}else{
					$callsign = $d_hris['CallSign'];
				}

				$empRateDefault 	= $d_hris['me_emprID'];
				$empPositionID 		= $d_hris['me_empdID'];
				$empWorkStatusID 	= $d_hris['me_empwsID'];
				$empStatusID 		= $d_hris['me_empsID'];
				$emps_periodDate 	= $d_hris['emps_periodDate'];
				$empFullname 		= $d_hris['FName'].' '.$d_hris['MName'].' '.$d_hris['LName'];
				$empCalllsign 		= $callsign;
				$empHired 			= strtoupper(date("YMd", strtotime($d_hris['emps_periodDate'])));
				$hris_birthdate 	= strtoupper(date("YMd", strtotime($d_hris['me_birthDate'])));
				$empID 				= $d_hris['me_companyID'];
				$me_imageLink 		= "http://127.0.0.1/motormate_hrms/".$d_hris['me_imageLink'];
				if (@getimagesize($me_imageLink)) {
					$hris_image = "../../motormate_hrms/".$d_hris['me_imageLink'];
				}else{
					$hris_image = "../../motormate_hrms/dist/img/temp.png";
				}
				$PermanentAdd 	= $d_hris['P_AddressBlkSt'].''.$d_hris['P_AddressBrgy'].', '.
								$d_hris['P_AddressCityTown'].', '.$d_hris['P_AddressProvince'];
				$CurrentAddress = $d_hris['C_AddressBlkSt'].''.$d_hris['C_AddressBrgy'].', '.
								$d_hris['C_AddressCityTown'].', '.$d_hris['C_AddressProvince'];

				$me_forAlteration 	= $d_hris['me_forAlteration'];
				$met_particular 	= ucwords(strtolower($d_hris['met_particular']));
				$empTypeDetails 	= strtoupper($d_hris['met_particular']).' ('.
									strtoupper(date("YMd", strtotime($d_hris['empws_periodStart']))).')';

				$hris_datehired 	= strtoupper(date("YMd", strtotime($d_hris['emps_periodDate'])));
				$hris_mobileNum 	= '+63 '.$d_hris['me_mobileNumber'];

				$q_position	= "SELECT * FROM employmentdesignation as empd, branch as b, 
							company as c, masterfile_position as mpos, 
							masterfile_department as mdep WHERE empd.empd_branchID=b.branch_id 
							and b.comp_id=c.comp_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_mdepID=mdep.mdep_id and empd.empd_id='$empPositionID' 
							order by empd.empd_effectiveDate DESC";
				$r_position = mysqli_query($conhris,$q_position) or die(mysql_error());
				$d_position = mysqli_num_rows($r_position);
				if($d_position > 0 ){
					while($d_position = mysqli_fetch_assoc($r_position)) {
						$hris_position 		= $d_position['mpos_particular'];
						$hris_companyName 	= ucwords(strtolower($d_position['comp_name']));
						$hris_branchName 	= ucwords(strtolower($d_position['branch_name']));
						$hris_department = $d_position['mdep_particular'];

			    	}
				}else{
					$hris_position 		= "Unknown";
					$hris_companyName 	= "Unknown";
					$hris_branchName 	= "Unknown";
					$hris_department 	= "Unknown";
				}

				$q_empstatus 	= "SELECT * FROM employmentstatus as emps, masterfile_employmentstatus as mes WHERE 
								emps.emps_mesID=mes.mes_id and emps.emps_id='$empStatusID'";
				$r_empstatus 	= mysqli_query($conhris,$q_empstatus) or die(mysql_error());
				$d_empstatus 	= mysqli_num_rows($r_empstatus);
				if($d_empstatus > 0 ){
					while($d_empstatus = mysqli_fetch_assoc($r_empstatus)) {

						$periodStart 		= date("Y-m-d", strtotime($d_empstatus['emps_periodDate']));
						$mes_id 			= $d_empstatus['mes_id'];
						$mes_particularName = $d_empstatus['mes_particular'];

						if($mes_id == 1 || $mes_id == 21){
							$mes_particular = "<span class='badge bg-success'>".$d_empstatus['mes_particular']."</span>";
						}else{
							$mes_particular = "<span class='badge bg-danger'>".$d_empstatus['mes_particular']."</span>";
						}

						if($d_empstatus['mes_particular'] === 'Active'){
							$periodEnd 	= date_create($date_now);
						}else{
							$periodEnd 	= date_create($d_empstatus['emps_periodDate']);
						}

						$periodStart 	= date_create($periodStart);
						$periodDiff 	= date_diff($periodEnd,$periodStart);
						$numberofDays  	= $periodDiff->format("%a");

						if($numberofDays >= 365){
							$gettempone = $numberofDays / 365;
							if(is_int($gettempone)){
								$getfinal 	= $gettempone.' Years';
							}else{
								$getyear 	= explode(".",$gettempone);
								$tempmonth 	= '.'.$getyear[1];
								$gettemptwo = $tempmonth * 12;
								$getmonth 	= explode(".",$gettemptwo);
								$getfinal 	= $getyear[0].' Years • '.$getmonth[0].' Months';
							}
						}else{
							if($numberofDays >= 30.42){
								$gettempone = $numberofDays / 30.42;
								$getmonths 	= explode(".",$gettempone);
								$tempmonth 	= '.'.$getmonths[1];
								$gettemptwo = $tempmonth * 30.42;
								$getdays 	= number_format($gettemptwo,0);
								$getfinal 	= $getmonths[0].' Months • '.$getdays.' Days';
							}else{
								$getfinal 	= $numberofDays.' Days';
							}
						}

			    	}
				}else{
					$getfinal 			= "Not available";
					$mes_particular 	= "Unknown";
					$mes_particularName = "Unknown";
				}

				echo $hris_datehired.'*+*+*'.
					$empTypeDetails.'*+*+*'.
					$getfinal.'*+*+*'.
					$empID.'*+*+*'.
					$empCalllsign.'*+*+*'.
					$hris_mobileNum.'*+*+*'.
					$hris_companyName.'*+*+*'.
					$hris_branchName.'*+*+*'.
					$hris_department.'*+*+*'.
					strtoupper($PermanentAdd).'*+*+*'.
					strtoupper($CurrentAddress).'*+*+*

					<img src="'.$hris_image.'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">
                    <div class="mt-3">
                        <h5>'.$empFullname.' <i class="bi bi-patch-check-fill align-baseline text-info ms-1"></i></h5>
                        <p class="text-muted">'.$hris_position.'</p>
                    </div>*+*+*

					'.$hris_birthdate;
 			}
		}
	}

	if($master_key === 'otherInformation'){

		// echo $hris_EmpID;
		// $getempstatus_yearend 	= $_POST["getempstatus_yearend"];
		$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$hris_EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$q_employee = mysqli_num_rows($r_employee);
		if($q_employee > 0 ){
			while($q_employee = mysqli_fetch_assoc($r_employee)) {

				$me_gender 		= '<span class="badge bg-success">'.$q_employee['me_gender'].'</span>';
				$me_citizenship = '<span class="badge bg-success">'.$q_employee['me_citizenship'].'</span>';
				$me_height 		= '<span class="badge bg-success">'.$q_employee['me_height'].' ft</span>';
		
				$me_mbtypeID 	= $q_employee['me_mbtypeID'];
				$me_mregID 		= $q_employee['me_mregID'];
				$me_mcsID 		= $q_employee['me_mcsID'];

				$q_bloodType 	= "SELECT * from masterfile_bloodtype WHERE mbtype_id='$me_mbtypeID'";
				$r_bloodType 	= mysqli_query($conhris,$q_bloodType) or die(mysql_error());
				$d_bloodType 	= mysqli_num_rows($r_bloodType);
				if($d_bloodType > 0 ){
					while($d_bloodType = mysqli_fetch_assoc($r_bloodType)) {
						$mbtype_code = '<span class="badge bg-success">'.$d_bloodType['mbtype_code'].'</span>';
					}
				}else{
					$mbtype_code = '';
				}

				$q_religion 	= "SELECT * from masterfile_religion WHERE mreg_id='$me_mregID'";
				$r_religion 	= mysqli_query($conhris,$q_religion) or die(mysql_error());
				$d_religion 	= mysqli_num_rows($r_religion);
				if($d_religion > 0 ){
					while($d_religion = mysqli_fetch_assoc($r_religion)) {
						$mreg_particular = '<span class="badge bg-success">'.$d_religion['mreg_particular'].'</span>';
					}
				}else{
					$mreg_particular = '';
				}

				$q_civilstatus 	= "SELECT * from masterfile_civilstatus WHERE mcs_id='$me_mcsID'";
				$r_civilstatus 	= mysqli_query($conhris,$q_civilstatus) or die(mysql_error());
				$d_civilstatus 	= mysqli_num_rows($r_civilstatus);
				if($d_civilstatus > 0 ){
					while($d_civilstatus = mysqli_fetch_assoc($r_civilstatus)) {
						$mcs_particular = '<span class="badge bg-success">'.$d_civilstatus['mcs_particular'].'</span>';
					}
				}else{
					$mcs_particular = '';
				}


				echo $me_gender.''.$mcs_particular.''.$me_citizenship.''.$me_height.''.$mbtype_code.''.$mreg_particular;

				
	    	}
		}

	}

	

	if($master_key === 'employmentrate'){

		$q_rateCount 	= "SELECT count(*) FROM employmentrate WHERE empr_appID='$EmpAppID' and empr_status='active'";
		$r_rateCount 	= mysqli_query($conhris,$q_rateCount) or die(mysql_error());
		$d_rateCount 	= mysqli_fetch_row($r_rateCount);


		$q_empRate 	= "SELECT * from employmentrate WHERE empr_appID='$EmpAppID' 
					order by empr_periodDate desc";
		$r_empRate 	= mysqli_query($conhris,$q_empRate) or die(mysql_error());
		$d_empRate 	= mysqli_num_rows($r_empRate);
		if($d_empRate > 0 ){
			while($d_empRate = mysqli_fetch_assoc($r_empRate)){

				$empr_id 			= $d_empRate['empr_id'];
				$empr_period 		= $d_empRate['empr_period'];
				$empr_basic 		= $d_empRate['empr_basic'];
				$empr_cola 			= $d_empRate['empr_cola'];
				$empr_paf 			= $d_empRate['empr_paf'];
				$empr_modifiedBy 	= $d_empRate['empr_modifiedBy'];
				$empr_periodDate 	= date('Y-M-d', strtotime($d_empRate['empr_periodDate']));

				if($d_empRate['empr_modifiedAt'] === "0000-00-00 00:00:00"){
					$empr_modifiedAt 	= "System Generated";
				}else{
					$empr_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empRate['empr_modifiedAt']));
				}
				
				$q_empRateType = "SELECT * FROM employmentratetype WHERE emprt_id='$empr_paf'";
				$r_empRateType = mysqli_query($conhris,$q_empRateType) or die(mysql_error());
				$d_empRateType = mysqli_num_rows($r_empRateType);
				if($d_empRateType > 0 ){
					while($d_empRateType = mysqli_fetch_assoc($r_empRateType)) {
						$emprt_particular 	= $d_empRateType['emprt_particular'];
					}
				}else{
					$emprt_particular 	= "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empr_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Notation from '.$Empfullname.'</h6>'; 
                            echo '<p class="text-muted mb-1">'.$emprt_particular.', 
                            '.strtoupper($empr_periodDate).'</p>';

                            echo '<p class="text-muted mb-1">'.$empr_period.' • <span class="badge bg-info">'.number_format($empr_basic,2).'</span></p>';
                            echo '<p class="text-muted mb-1">Cola • <span class="badge bg-info">'.number_format($empr_cola,2).'</span></p>';

                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($empr_modifiedAt).'</span>
                            </p>
                        </div>';

                        echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
		                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="print*+*+*'.
		                            $empr_id.'">
		                            	<i class="ri-check-line text-success align-bottom me-1"></i>
		                            </a>
		                        </div>

	                    	';
                    	

                echo '</div>
				';

			}
		}else{

			echo '

				<div class="acitivity-timeline acitivity-main" 
					data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Rate Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Rate.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}


	}


	if($master_key === 'employmentfamilytree'){

		$q_empFamilyTree 	= "SELECT * from employmentfamilytree WHERE empft_appID='$EmpAppID' 
							order by empft_appID desc";
		$r_empFamilyTree 	= mysqli_query($conhris,$q_empFamilyTree) or die(mysql_error());
		$d_empFamilyTree 	= mysqli_num_rows($r_empFamilyTree);
		if($d_empFamilyTree > 0 ){
			while($d_empFamilyTree = mysqli_fetch_assoc($r_empFamilyTree)){

				$empft_id 			= $d_empFamilyTree['empft_id'];
				$empft_Name 		= $d_empFamilyTree['empft_Name'];
				$empft_mfrID 		= $d_empFamilyTree['empft_mfrID'];
				$empft_schlID 		= $d_empFamilyTree['empft_schlID'];
				$empft_occupation 	= $d_empFamilyTree['empft_occupation'];
				$empft_modifiedBy 	= $d_empFamilyTree['empft_modifiedBy'];
				if($d_empFamilyTree['empft_dateBirth'] === "0000-00-00"){
					$empft_dateBirth 	= "Unknown";
				}else{
					$empft_dateBirth 	= date('Y-M-d', strtotime($d_empFamilyTree['empft_dateBirth']));
				}

				if($d_empFamilyTree['empft_modifiedAt'] === "0000-00-00 00:00:00"){
					$empft_modifiedAt 	= "System Generated";
				}else{
					$empft_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empFamilyTree['empft_modifiedAt']));
				}

				$q_schoolLevel 	= "SELECT * FROM schoollevel WHERE schl_id='$empft_schlID'";
				$r_schoolLevel 	= mysqli_query($conhris,$q_schoolLevel) or die(mysql_error());
				$d_schoolLevel 	= mysqli_num_rows($r_schoolLevel);
				if($d_schoolLevel > 0 ){
					while($d_schoolLevel = mysqli_fetch_assoc($r_schoolLevel)) {
						$schl_particular = $d_schoolLevel['schl_particular'];
			    	}
				}else{
					$schl_particular = "Unknown";
				}

				$q_mfamilyRelation 	= "SELECT * FROM masterfile_familyrelation WHERE mfr_id='$empft_mfrID'";
				$r_mfamilyRelation 	= mysqli_query($conhris,$q_mfamilyRelation) or die(mysql_error());
				$d_mfamilyRelation 	= mysqli_num_rows($r_mfamilyRelation);
				if($d_mfamilyRelation > 0 ){
					while($d_mfamilyRelation = mysqli_fetch_assoc($r_mfamilyRelation)) {
						$mfr_particular = $d_mfamilyRelation['mfr_particular'];
			    	}
				}else{
					$mfr_particular = "Unknown";
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empft_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">'.$mfr_particular.' Name : '.ucwords(strtolower($empft_Name)).'</h6>'; 
                            echo '<p class="text-muted mb-1">Birth Date : <span class="badge bg-info">'.strtoupper($empft_dateBirth).'</span></p>';
                            echo '<p class="text-muted mb-1">School Level : <span class="badge bg-info">'.$schl_particular.'</span></p>';
                            echo '<p class="text-muted mb-1">Occupation : <span class="badge bg-info">'.$empft_occupation.'</span></p>';

                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($empft_modifiedAt).'</span>
                            </p>
                        </div>';


                        echo '

                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
	                            <a href="#" class="d-block text-body p-1 px-2" 
	                            id="edit*+*+*'.
	                            $empft_id.'">
	                            	<i class="ri-check-line text-success align-bottom me-1"></i>
	                            </a>
	                        </div>

                    	';
                    	

                echo '</div>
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
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Family Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Family Tree.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}


	}


	if($master_key === 'employmentdesignation'){

		$q_employee = "SELECT * from masterfile_employee WHERE me_appID='$EmpAppID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)){
				$me_empdID 	= $d_employee['me_empdID'];
			}
		}else{
			$me_empdID 	= 0;
		}

		$q_eDesignation = "SELECT * from employmentdesignation WHERE empd_appID='$EmpAppID' and DATE_FORMAT(empd_effectiveDate,'%Y-%m-%d')<='$currentdate' 
						order by empd_effectiveDate desc";
		$r_eDesignation = mysqli_query($conhris,$q_eDesignation) or die(mysql_error());
		$d_eDesignation = mysqli_num_rows($r_eDesignation);
		if($d_eDesignation > 0 ){
			while($d_eDesignation = mysqli_fetch_assoc($r_eDesignation)){

				$empd_id 			= $d_eDesignation['empd_id'];
				$empd_appID 		= $d_eDesignation['empd_appID'];
				$empd_remark 		= $d_eDesignation['empd_remark'];
				$empd_modifiedBy 	= $d_eDesignation['empd_modifiedBy'];
				$empd_status 		= $d_eDesignation['empd_status'];
				$empd_dparticular 	= $d_eDesignation['empd_dparticular'];
				$empd_branchID 		= $d_eDesignation['empd_branchID'];
				$empd_mdepID 		= $d_eDesignation['empd_mdepID'];
				$empd_mposID 		= $d_eDesignation['empd_mposID'];
				$empd_reportedTo 	= $d_eDesignation['empd_reportedTo'];
				$empd_reportedTo2 	= $d_eDesignation['empd_reportedTo2'];
				$empd_empraID 		= $d_eDesignation['empd_empraID'];
				$empd_effectiveDate = date('Y-M-d', strtotime($d_eDesignation['empd_effectiveDate']));
				$editEffectiveDate 	= date('d M, Y', strtotime($d_eDesignation['empd_effectiveDate']));

				if($d_eDesignation['empd_modifiedAt'] === "0000-00-00 00:00:00"){
					$empd_modifiedAt 	= "System Generated";
				}else{
					$empd_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_eDesignation['empd_modifiedAt']));
				}
				
				$q_company 	= "SELECT * from branch as br, company as comp WHERE br.comp_id=comp.comp_id and branch_id='$empd_branchID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)){
						$branchcompany 	= strtoupper($d_company['comp_name']).', '.ucwords(strtolower($d_company['branch_name']));
						$companyName 	= $d_company['comp_name'];
						$companyBranch 	= $d_company['branch_name'];
					}
				}else{
					$branchcompany = "Unknown";
					$companyName 	= "Select Your Company";
					$companyBranch 	= "Select Your Branch";
				}

				$q_positionProf = "SELECT * from masterfile_position WHERE mpos_id='$empd_mposID'";
				$r_positionProf = mysqli_query($conhris,$q_positionProf) or die(mysql_error());
				$d_positionProf = mysqli_num_rows($r_positionProf);
				if($d_positionProf > 0 ){
					while($d_positionProf = mysqli_fetch_assoc($r_positionProf)){
						$editPositionID = $d_positionProf['mpos_id'];
						$editPosition 	= $d_positionProf['mpos_particular'];
						
					}
				}else{
					$editPositionID = "377";
					$editPosition 	= "Any Vacant Position";
				}

				$q_department 	= "SELECT * from masterfile_department WHERE mdep_id='$empd_mdepID'";
				$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
				$d_department 	= mysqli_num_rows($r_department);
				if($d_department > 0 ){
					while($d_department = mysqli_fetch_assoc($r_department)){
						$editDepartmentName = $d_department['mdep_particular'];

					}
				}else{
					$editDepartmentName = "Select Your Department";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empd_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				if($empd_reportedTo == 0){

					$editReportedTo 	= 0;
					$editReportedName 	= "";

				}else{

					$editReportedTo 	= $empd_reportedTo;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$editReportedName 	= strtoupper($d_employee['LName'].', '.
												$d_employee['FName'].' '.$d_employee['MName']);
						}
					}else{

						$editReportedTo 	= 0;
						$editReportedName 	= "";

					}

				}

				if($empd_reportedTo2 == 0){
					$editReportedTo2 	= 0;
					$editReportedName2 = "";

				}else{

					$editReportedTo2 	= $empd_reportedTo2;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$empd_reportedTo2'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$editReportedName2 	= strtoupper($d_employee['LName'].', '.
												$d_employee['FName'].' '.$d_employee['MName']);
						}
					}else{
						$editReportedTo2 	= 0;
						$editReportedName2 = "";
					}

				}

				$q_empReassignment = "SELECT * from employmentreassignment WHERE empra_id='$empd_empraID'";
				$r_empReassignment = mysqli_query($conhris,$q_empReassignment) or die(mysql_error());
				$d_empReassignment = mysqli_num_rows($r_empReassignment);
				if($d_empReassignment > 0 ){
					while($d_empReassignment = mysqli_fetch_assoc($r_empReassignment)){
						$empra_serial 		= 'Reassignment#'.$d_empReassignment['empra_serial'];
						$empra_localserial 	= $d_empReassignment['empra_localserial'];
					}
				}else{
					$empra_serial 		= "";
					$empra_localserial 	= "";
				}

				if($me_empdID === $empd_id){
					$empd_remark = '<span class="badge bg-success">'.$empd_remark.'</span>';
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Response from '.$Empfullname.'</h6>'; 
                            echo '<p class="text-muted mb-1">'.$empd_remark.' • Eff : '.strtoupper($empd_effectiveDate).' • '.$empra_serial.'</p>';
                            if($empd_dparticular === ""){
                            	echo '<p class="text-muted mb-1">Notation : '.$branchcompany.' • '.
                            	$editDepartmentName.' • <span class="badge bg-info">'.$editPosition.'</span></p>';
                            }else{
                            	echo '<p class="text-muted mb-1">Notation : '.$branchcompany.' • '.
                            	$editDepartmentName.' • <span class="badge bg-info">'.$editPosition.'</span> • '.$empd_dparticular.'.</p>';
                            }
                            
                            if($empd_reportedTo <> 0 && $empd_reportedTo2 <> 0){
                            	echo '<p class="text-muted mb-1">Direct Head : '.$editReportedName.' • '.$editReportedName2.'</p>';
                            }else if($empd_reportedTo <> 0 && $empd_reportedTo2 == 0){
                            	echo '<p class="text-muted mb-1">Direct Head : '.$editReportedName.'</p>';
                            }else if($empd_reportedTo == 0 && $empd_reportedTo2 <> 0){
                            	echo '<p class="text-muted mb-1">Direct Head : '.$editReportedName2.'</p>';
                            }

                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($empd_modifiedAt).'</span>
                            </p>
                        </div>';

                        if($empd_status === "active"){
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($empd_status).'">
		                            <i class="ri-check-line text-success align-bottom me-1"></i>
		                        </div>
                        	';
                        }else{
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($empd_status).'">
		                            <i class="ri-close-line text-success align-bottom me-1"></i>
		                        </div>
                        	';
                        }
                        
                    echo'</div>
				';

			}
		}
                        // echo '

                    		

                    	// ';


	}

	if($master_key === 'employmentworkstatus'){

		$q_employee = "SELECT * from masterfile_employee WHERE me_appID='$EmpAppID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)){
				$me_empwsID = $d_employee['me_empwsID'];
			}
		}else{
			$me_empwsID = 0;
		}
		$q_WorkStatus 	= "SELECT * from employmentworkstatus WHERE empws_appID='$EmpAppID' and DATE_FORMAT(empws_periodStart,'%Y-%m-%d')<='$currentdate' 
						order by empws_periodStart desc";
		$r_WorkStatus 	= mysqli_query($conhris,$q_WorkStatus) or die(mysql_error());
		$d_WorkStatus 	= mysqli_num_rows($r_WorkStatus);
		if($d_WorkStatus > 0 ){
			while($d_WorkStatus = mysqli_fetch_assoc($r_WorkStatus)){

				$empws_id 			= $d_WorkStatus['empws_id'];
				$empws_particular 	= $d_WorkStatus['empws_particular'];
				$empws_metID 		= $d_WorkStatus['empws_metID'];
				$empws_modifiedBy 	= $d_WorkStatus['empws_modifiedBy'];
				$empws_mecID 		= $d_WorkStatus['empws_mecID'];
				$empws_status 		= $d_WorkStatus['empws_status'];
				$periodStartTCatch 	= date('Y-m-d', strtotime($d_WorkStatus['empws_periodStart']));
				$empws_periodStart 	= date('Y-M-d', strtotime($d_WorkStatus['empws_periodStart']));
				$empws_periodEnd 	= date('Y-M-d', strtotime($d_WorkStatus['empws_periodEnd']));
				$TempperiodStart 	= date('d M, Y', strtotime($d_WorkStatus['empws_periodStart']));
				$TempperiodEnd 		= date('d M, Y', strtotime($d_WorkStatus['empws_periodEnd']));
				if($empws_periodStart === $empws_periodEnd){
					$empws_periodStartEnd = '<span class="badge bg-info">'.
									strtoupper($empws_periodStart).' • PRESENT</span>';
				}else{
					$empws_periodStartEnd = '<span class="badge bg-info">'.
										strtoupper($empws_periodStart).' • '.
										strtoupper($empws_periodEnd).'</span>';
				}

				if($d_WorkStatus['empws_modifiedAt'] === "0000-00-00 00:00:00"){
					$empws_modifiedAt 	= "System Generated";
				}else{
					$empws_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_WorkStatus['empws_modifiedAt']));
				}
				
				$q_MWorkStatus 	= "SELECT * from masterfile_employmenttype WHERE met_id='$empws_metID'";
				$r_MWorkStatus 	= mysqli_query($conhris,$q_MWorkStatus) or die(mysql_error());
				$d_MWorkStatus 	= mysqli_num_rows($r_MWorkStatus);
				if($d_MWorkStatus > 0 ){
					while($d_MWorkStatus = mysqli_fetch_assoc($r_MWorkStatus)){
						$met_particular 	= ucwords(strtolower($d_MWorkStatus['met_particular']));
						$tempmet_particular = $d_MWorkStatus['met_particular'];
					}
				}else{
					$met_particular = "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empws_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				$q_empCategory = "SELECT * FROM masterfile_employmentcategory WHERE mec_id='$empws_mecID'";
				$r_empCategory = mysqli_query($conhris,$q_empCategory) or die(mysql_error());
				$d_empCategory = mysqli_num_rows($r_empCategory);
				if($d_empCategory > 0 ){
					while($d_empCategory = mysqli_fetch_assoc($r_empCategory)) {

						$mec_particular 	= '<span class="badge bg-primary">'.
											$d_empCategory['mec_particular'].'</span>';
						$Tempmec_particular = $d_empCategory['mec_particular'];

					}
				}else{
					   $mec_particular 		= '<span class="badge bg-primary">Unknown</span>';
					   $Tempmec_particular 	= "Inhouse";
				}

				if($me_empwsID === $empws_id){

					$met_particular = '<span class="badge bg-success">'.$met_particular.'</span>';

				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Response from '.$Empfullname.'</h6>'; 
                            echo '<p class="text-muted mb-1">'.$met_particular.' • '.$mec_particular.' '.$empws_periodStartEnd.'</p>
                            <p class="text-muted mb-1">Notation : '.$empws_particular.'</p>
                            <p class="text-muted mb-1">'.strtoupper($empws_modifiedAt).'</p>
                        </div>';

                        if($empws_status === "active"){
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($empws_status).'">
		                            <i class="ri-check-line text-success align-bottom me-1"></i>
		                        </div>
                        	';
                        }else{
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($empws_status).'">
		                            <i class="ri-close-line text-success align-bottom me-1"></i>
		                        </div>
                        	';
                        }
                        

                echo'</div>
				';

			}
		}


	}

	if($master_key === 'employmentstatus'){

		$q_employee 	= "SELECT * from masterfile_employee WHERE me_appID='$EmpAppID'";
		$r_employee 	= mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee 	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)){
				$me_empsID 	= $d_employee['me_empsID'];
			}
		}else{
			$me_empsID 	= 0;
		}

		$q_EmpStatus 	= "SELECT * from employmentstatus WHERE emps_appID='$EmpAppID' 
						order by emps_periodDate desc";
		$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());
		$d_EmpStatus 	= mysqli_num_rows($r_EmpStatus);
		if($d_EmpStatus > 0 ){
			while($d_EmpStatus = mysqli_fetch_assoc($r_EmpStatus)){

				$emps_id 			= $d_EmpStatus['emps_id'];
				$emps_particular 	= $d_EmpStatus['emps_particular'];
				$emps_mesID 		= $d_EmpStatus['emps_mesID'];
				$emps_modifiedBy 	= $d_EmpStatus['emps_modifiedBy'];
				$emps_status 		= $d_EmpStatus['emps_status'];
				$emps_periodDate 	= date('Y-M-d', strtotime($d_EmpStatus['emps_periodDate']));
				$edit_periodDate 	= date('m-d-Y', strtotime($d_EmpStatus['emps_periodDate']));
				$trycatchperiodDate = date('Y-m-d', strtotime($d_EmpStatus['emps_periodDate']));

				if($d_EmpStatus['emps_modifiedAt'] === "0000-00-00 00:00:00"){
					$emps_modifiedAt 	= "System Generated";
				}else{
					$emps_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_EmpStatus['emps_modifiedAt']));
				}
				
				$q_MEmpStatus 	= "SELECT * from masterfile_employmentstatus WHERE mes_id='$emps_mesID'";
				$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
				$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
				if($d_MEmpStatus > 0 ){
					while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)){
						$mes_particular = $d_MEmpStatus['mes_particular'];
					}
				}else{
					$mes_particular = "Unknown";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$emps_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}
				if($emps_mesID == 1 || $emps_mesID == 21){
					$badge = "success";
				}else{
					$badge = "danger";
				}

				// $counteremps = $counteremps + 1;

				if($me_empsID === $emps_id){

					$mes_particularName = '<span class="badge bg-success">'.$mes_particular.'</span>';

				}else{
					$mes_particularName = $mes_particular;
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Response from '.$Empfullname.'</h6>'; 
                            echo '<p class="text-muted mb-1">'.$mes_particularName.' •  '.strtoupper($emps_periodDate).'</p>
                            <p class="text-muted mb-1">Notation : '.$emps_particular.'</p>
                            <p class="text-muted mb-1"><span class="badge bg-'.$badge.'">
                            	'.strtoupper($emps_modifiedAt).'</span>
                            </p>
                        </div>';

                        if($emps_status === "active"){
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($emps_status).'">
		                            <i class="ri-check-line text-success align-bottom me-1"></i>
		                        </div>
                        	';
                        }else{
                        	echo '
                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($emps_status).'">
		                            <i class="ri-close-line text-success align-bottom me-1"></i>
		                        </div>
                        	';
                        }
	                        

                echo '</div>
				';

			}
		}



	}

	if($master_key === 'employmentlicense'){

		$q_empLicense 	= "SELECT * from employmentlicense WHERE empl_appID='$EmpAppID' 
						order by empl_id asc";
		$r_empLicense 	= mysqli_query($conhris,$q_empLicense) or die(mysql_error());
		$d_empLicense 	= mysqli_num_rows($r_empLicense);
		if($d_empLicense > 0 ){
			while($d_empLicense = mysqli_fetch_assoc($r_empLicense)){

				$empl_id 			= $d_empLicense['empl_id'];
				$empl_type 			= $d_empLicense['empl_type'];
				$empl_detail 		= $d_empLicense['empl_detail'];
				$empl_periodDate 	= date('Y-M-d', strtotime($d_empLicense['empl_periodDate']));
				$empl_rating 		= $d_empLicense['empl_rating'];
				$empl_modifiedBy 	= $d_empLicense['empl_modifiedBy'];

				if($d_empLicense['empl_modifiedAt'] === "0000-00-00 00:00:00"){
					$empl_modifiedAt 	= "System Generated";
				}else{
					$empl_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empLicense['empl_modifiedAt']));
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empl_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				// <h6 class="fs-md">Notation from '.$Empfullname.'</h6>
				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	
                        	<h6 class="fs-md">'.$empl_type.', '.strtoupper($empl_periodDate).'</h6>
                            <p class="text-muted mb-1">Details : '.$empl_detail.'</p>
                            <p class="text-muted mb-1">Ratings : '.$empl_rating.'</p>';
                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($empl_modifiedAt).'</span>
                            </p>
                        </div>';

                        echo '

                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
	                            <a href="#" class="d-block text-body p-1 px-2" 
	                            id="edit*+*+*'.
	                            $empl_id.'">
	                            	<i class="ri-check-line text-success align-bottom me-1"></i>
	                            </a>
	                        </div>

                    	';

                echo '</div>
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
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Licenses Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Licenses.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}

	if($master_key === 'employmentworkexperience'){

		$q_empWorkExp 	= "SELECT * from employmentworkexperience WHERE empwe_appID='$EmpAppID' 
						order by empwe_periodStart desc";
		$r_empWorkExp 	= mysqli_query($conhris,$q_empWorkExp) or die(mysql_error());
		$d_empWorkExp 	= mysqli_num_rows($r_empWorkExp);
		if($d_empWorkExp > 0 ){
			while($d_empWorkExp = mysqli_fetch_assoc($r_empWorkExp)){

				$empwe_id 			= $d_empWorkExp['empwe_id'];
				$empwe_periodStart 	= date('Y-M-d', strtotime($d_empWorkExp['empwe_periodStart']));
				$empwe_periodEnd 	= date('Y-M-d', strtotime($d_empWorkExp['empwe_periodEnd']));
				$empwe_company 		= $d_empWorkExp['empwe_company'];
				$empwe_position 	= $d_empWorkExp['empwe_position'];
				$empwe_status 		= $d_empWorkExp['empwe_status'];
				$empwe_scope 		= $d_empWorkExp['empwe_scope'];
				$empwe_modifiedBy 	= $d_empWorkExp['empwe_modifiedBy'];

				if($d_empWorkExp['empwe_modifiedAt'] === "0000-00-00 00:00:00"){
					$empwe_modifiedAt 	= "System Generated";
				}else{
					$empwe_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empWorkExp['empwe_modifiedAt']));
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empwe_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}
				// <h6 class="fs-md">Notation from '.$Empfullname.'</h6>
				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	
                        	<h6 class="fs-md">'.strtoupper($empwe_company).', '.ucwords(strtolower($empwe_position)).'</h6>
                            <div class="d-flex align-items-center mb-2 gap-3">
                                <p class="mb-0">
                                    <i class="bi bi-calendar align-baseline me-1"></i> '.strtoupper($empwe_periodStart).' • '.strtoupper($empwe_periodEnd).'
                                </p>
                                <p class="mb-0">
                                    <i class="bi bi-buildings align-baseline me-1"></i> '.$empwe_status.' • '.$empwe_scope.'
                                </p>
                            </div>';
                            echo '<p class="text-muted mb-0"><span class="badge bg-success">
                            	'.strtoupper($empwe_modifiedAt).'</span>
                            </p>
                        </div>';

                        echo '

                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
	                            <a href="#" class="d-block text-body p-1 px-2" 
	                            id="edit*+*+*'.
	                            $empwe_id.'">
	                            	<i class="ri-check-line text-success align-bottom me-1"></i>
	                            </a>
	                        </div>

                    	';

                echo '</div>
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
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Experience Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Employee Experience.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}

	if($master_key === 'employmentorganization'){

		$q_empOrganization 	= "SELECT * from employmentorganization WHERE empo_appID='$EmpAppID' 
							order by empo_periodDate desc";
		$r_empOrganization 	= mysqli_query($conhris,$q_empOrganization) or die(mysql_error());
		$d_empOrganization 	= mysqli_num_rows($r_empOrganization);
		if($d_empOrganization > 0 ){
			while($d_empOrganization = mysqli_fetch_assoc($r_empOrganization)){

				$empo_id 			= $d_empOrganization['empo_id'];
				$empo_particular 	= $d_empOrganization['empo_particular'];
				$empo_rank 			= $d_empOrganization['empo_rank'];
				$empo_periodDate 	= date('Y-M-d', strtotime($d_empOrganization['empo_periodDate']));
				$empo_modifiedBy 	= $d_empOrganization['empo_modifiedBy'];

				if($d_empOrganization['empo_modifiedAt'] === "0000-00-00 00:00:00"){
					$empo_modifiedAt 	= "System Generated";
				}else{
					$empo_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empOrganization['empo_modifiedAt']));
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empo_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Notation from '.$Empfullname.'</h6>
                        	<h6 class="fs-md">'.strtoupper($empo_particular).', '.strtoupper($empo_periodDate).'</h6>
                            <p class="text-muted mb-1">Rank : '.$empo_rank.'</p>';
                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($empo_modifiedAt).'</span>
                            </p>
                        </div>';

                        echo '

                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
	                            <a href="#" class="d-block text-body p-1 px-2" 
	                            id="edit*+*+*'.
	                            $empo_id.'">
	                            	<i class="ri-check-line text-success align-bottom me-1"></i>
	                            </a>
	                        </div>

                    	';

                echo '</div>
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
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Organization Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Organization.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}


	if($master_key === 'employmentdocument'){

		$q_empDocument 	= "SELECT * from employmentdocument WHERE empdoc_appID='$EmpAppID' 
						order by empdoc_periodDate desc";
		$r_empDocument 	= mysqli_query($conhris,$q_empDocument) or die(mysql_error());
		$d_empDocument 	= mysqli_num_rows($r_empDocument);
		if($d_empDocument > 0 ){
			while($d_empDocument = mysqli_fetch_assoc($r_empDocument)){

				$empdoc_id 			= $d_empDocument['empdoc_id'];
				$empdoc_particular 	= $d_empDocument['empdoc_particular'];
				$empdoc_stat 		= $d_empDocument['empdoc_stat'];
				$empdoc_detail 		= $d_empDocument['empdoc_detail'];
				$empdoc_periodDate 	= date('Y-M-d', strtotime($d_empDocument['empdoc_periodDate']));
				$empdoc_modifiedBy 	= $d_empDocument['empdoc_modifiedBy'];

				if($d_empDocument['empdoc_modifiedAt'] === "0000-00-00 00:00:00"){
					$empdoc_modifiedAt 	= "System Generated";
				}else{
					$empdoc_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empDocument['empdoc_modifiedAt']));
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$empdoc_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				echo '
					<div class="acitivity-item py-2 d-flex">
                        <div class="flex-shrink-0">
                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle acitivity-avatar">
                        </div>
                        <div class="flex-grow-1 ms-3">
                        	<h6 class="fs-md">Notation from '.$Empfullname.'</h6>
                        	<h6 class="fs-md">'.strtoupper($empdoc_particular).', '.$empdoc_stat.'</h6>
                            <p class="text-muted mb-1">Details : '.$empdoc_detail.'</p>';
                            echo '<p class="text-muted mb-1"><span class="badge bg-success">
                            	'.strtoupper($empdoc_modifiedAt).'</span>
                            </p>
                        </div>';

                        echo '

                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
	                            <a href="#" class="d-block text-body p-1 px-2" 
	                            id="edit*+*+*'.
	                            $empdoc_id.'">
	                            	<i class="ri-check-line text-success align-bottom me-1"></i>
	                            </a>
	                        </div>

                    	';

                echo '</div>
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
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Document Found "</h5>
                                        <p class="text-muted mb-0">We did not find any Internal Document.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}

	}


	if($master_key === 'governmentcontributionNumber'){

		$q_empBenefits 	= "SELECT * FROM employmentbenefits WHERE eben_appID='$EmpAppID'";
		$r_empBenefits 	= mysqli_query($conhris,$q_empBenefits) or die(mysql_error());
		$d_empBenefits 	= mysqli_num_rows($r_empBenefits);
		if($d_empBenefits > 0 ){
			while($d_empBenefits = mysqli_fetch_assoc($r_empBenefits)) {

				$eben_tin 			= $d_empBenefits['eben_tin'];
				$eben_health 		= $d_empBenefits['eben_health'];
				$eben_pagibig 		= $d_empBenefits['eben_pagibig'];
				$eben_sss 			= $d_empBenefits['eben_sss'];

				echo '<li>
                        <h6 class="fs-md">Social Security System (SSS)</h6>
                        <div class="d-flex align-items-center mb-0 gap-3">
                            <p class="mb-0">
                                <i class="ri-pushpin-fill align-baseline me-1"></i> '.$eben_sss.'
                            </p>
                        </div>
                    </li>
                    <li>
                        <h6 class="fs-md">Home Development Mutual Fund (Pag-IBIG)</h6>
                        <div class="d-flex align-items-center mb-0 gap-3">
                            <p class="mb-0">
                                <i class="ri-pushpin-fill align-baseline me-1"></i> '.$eben_pagibig.'
                            </p>
                        </div>
                    </li>
                    <li>
                        <h6 class="fs-md">Philippine Health Insurance Corporation (PhilHealth)</h6>
                        <div class="d-flex align-items-center mb-0 gap-3">
                            <p class="mb-0">
                                <i class="ri-pushpin-fill align-baseline me-1"></i> '.$eben_health.'
                            </p>
                        </div>
                    </li>
                    <li>
                        <h6 class="fs-md">Tax Identification Number (TIN)</h6>
                        <div class="d-flex align-items-center mb-0 gap-3">
                            <p class="mb-0">
                                <i class="ri-pushpin-fill align-baseline me-1"></i> '.$eben_tin.'
                            </p>
                        </div>
                    </li>';

			}
		}

	}


	if($master_key === 'employmenteducation'){

		$q_empEducation = "SELECT * from employmenteducation WHERE emped_appID='$EmpAppID' 
						order by emped_id desc";
		$r_empEducation = mysqli_query($conhris,$q_empEducation) or die(mysql_error());
		$d_empEducation = mysqli_num_rows($r_empEducation);
		if($d_empEducation > 0 ){
			while($d_empEducation = mysqli_fetch_assoc($r_empEducation)){

				$emped_id 			= $d_empEducation['emped_id'];
				$emped_schlID 		= $d_empEducation['emped_schlID'];
				$emped_schdID 		= $d_empEducation['emped_schdID'];
				$emped_name 		= $d_empEducation['emped_name'];
				$emped_address 		= $d_empEducation['emped_address'];
				$emped_achievement 	= $d_empEducation['emped_achievement'];
				$emped_periodStart 	= $d_empEducation['emped_periodStart'];
				$emped_periodEnd 	= $d_empEducation['emped_periodEnd'];
				$emped_modifiedBy 	= $d_empEducation['emped_modifiedBy'];

				if($d_empEducation['emped_modifiedAt'] === "0000-00-00 00:00:00"){
					$emped_modifiedAt 	= "System Generated";
				}else{
					$emped_modifiedAt 	= date('Y-M-d h:i A', strtotime($d_empEducation['emped_modifiedAt']));
				}

				$q_schoolLevel 	= "SELECT * FROM schoollevel WHERE schl_id='$emped_schlID'";
				$r_schoolLevel 	= mysqli_query($conhris,$q_schoolLevel) or die(mysql_error());
				$d_schoolLevel 	= mysqli_num_rows($r_schoolLevel);
				if($d_schoolLevel > 0 ){
					while($d_schoolLevel = mysqli_fetch_assoc($r_schoolLevel)) {
						$schl_particular = $d_schoolLevel['schl_particular'];
			    	}
				}else{
					$schl_particular = "Unknown";
				}

				$q_schoolDetails = "SELECT * FROM schooldetails WHERE schd_id='$emped_schdID'";
				$r_schoolDetails = mysqli_query($conhris,$q_schoolDetails) or die(mysql_error());
				$d_schoolDetails = mysqli_num_rows($r_schoolDetails);
				if($d_schoolDetails > 0 ){
					while($d_schoolDetails = mysqli_fetch_assoc($r_schoolDetails)) {

						$schd_particular = htmlspecialchars_decode($d_schoolDetails['schd_particular'], ENT_QUOTES);
					}

				}else{
					$schd_particular = "Unknown";
				}
				
				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$emped_modifiedBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee	= mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$Empfullname = $d_employee['FName'].' '.$d_employee['LName'];
						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$Empfullname = "Admin";
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

				echo '

					<li>
                        <h6 class="fs-md">'.$schd_particular.'</h6>
                        <div class="d-flex align-items-center mb-1 gap-3">
                            <p class="mb-0">
                                <i class="bi bi-calendar align-baseline me-1"></i> '.$emped_periodStart.' - '.$emped_periodEnd.'
                            </p>
                            <p class="mb-0">
                                <i class="bi bi-buildings align-baseline me-1"></i> '.$emped_name.' • '.$emped_address.'
                            </p>
                        </div>
                        <p class="text-success mb-0">Achievement : '.$emped_achievement.'</p>
                    </li>

				';


			}

		}

	}






	include("conn_close.php");
	
 ?>