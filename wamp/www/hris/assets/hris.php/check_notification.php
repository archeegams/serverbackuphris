<?php 

	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime  		= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$user_branchID 		= $_SESSION['branch_id'];
	$user_PositionID 	= $_SESSION['user_PositionID'];
	$config_category 	= $_SESSION['config_category'];

	if($master_key === 'idNotification'){

		$q_empnotification 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesemployee WHERE ntkae_empID='$hris_EmpID' and ntkae_clickBy=0"; 
		$r_empnotification 	= mysqli_query($conhris,$q_empnotification) or die(mysql_error());
		$d_empnotification 	= mysqli_fetch_row($r_empnotification);
		$_SESSION['idNotificationCounter'] = $d_empnotification[0];
		echo $d_empnotification[0];

	}

	if($master_key === 'idNotificationApproval'){

		if($config_category === "corporatemanager" 
			|| $config_category === "boardofdirector"
				|| $config_category === "superadministrator"
					|| $config_category === "internalaudithead"
						|| $config_category === "internalaccountinghead"){
			
			if($config_area === "mgc"){

				$q_notification = "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' 
								and ntka_confirmBy=0";
			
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

				$q_notification = "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' and 
								ntka_compID in ('$selected_id') and ntka_confirmBy=0";
		 	
			}

		}else if($config_category === "rohdivisionmanager"){

			$q_count = "SELECT COUNT(*) FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);

			if($d_count[0] == 1){

				$q_selectedbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $d_selectedbranch['emprb_branchID'];
					}
				}

				$selected_id = $get_branchid;

			}else{

				$get_branchid 	= '';
				$q_selectedbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $get_branchid.', '.$d_selectedbranch['emprb_branchID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_notification = "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' and 
							ntka_branchID in ('$selected_id') and ntka_confirmBy=0";

		}else{

			$q_notification = "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' and 
							ntka_branchID='$user_branchID' and ntka_confirmBy=0"; 

		}
		
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		$d_notification = mysqli_fetch_row($r_notification);
		$_SESSION['idNotificationCounterApproval'] = $d_notification[0];
		echo $d_notification[0];

	}


	if($master_key === 'idNotificationPosting'){

		if($config_area === "mgc"){

			$q_notificationtap 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesposting WHERE ntkap_confirmBy=0";
		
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

			$q_notificationtap 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesposting WHERE 
								ntkap_compID in ('$selected_id') and ntkap_confirmBy=0";
	 	
		}

		$r_notificationtap 	= mysqli_query($conhris,$q_notificationtap) or die(mysql_error());
		$d_notificationtap 	= mysqli_fetch_row($r_notificationtap);

		$_SESSION['idNotificationCounterPosting'] = $d_notificationtap[0];
		echo $d_notificationtap[0];

	}

	if($master_key === 'idNotificationRcancel'){


		if($config_category === "corporatemanager" 
			|| $config_category === "boardofdirector"
				|| $config_category === "superadministrator"
					|| $config_category === "internalaudithead"
						|| $config_category === "internalaccountinghead"){
			
			if($config_area === "mgc"){

				$q_notificationtac 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' 
									and ntkarca_confirmBy=0";
			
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

				$q_notificationtac 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' 
									and ntkarca_compID in ('$selected_id') and ntkarca_confirmBy=0";

			}

		}else if($config_category === "rohdivisionmanager"){

			$q_count = "SELECT COUNT(*) FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);

			if($d_count[0] == 1){

				$q_selectedbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $d_selectedbranch['emprb_branchID'];
					}
				}

				$selected_id = $get_branchid;

			}else{

				$get_branchid 	= '';
				$q_selectedbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $get_branchid.', '.$d_selectedbranch['emprb_branchID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_notificationtac 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' 
								and ntkarca_branchID in ('$selected_id') and ntkarca_confirmBy=0";

		}else{

			$q_notificationtac 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' 
								and ntkarca_branchID ='$user_branchID' and ntkarca_confirmBy=0";

		}

		$r_notificationtac 	= mysqli_query($conhris,$q_notificationtac) or die(mysql_error());
		$d_notificationtac 	= mysqli_fetch_row($r_notificationtac);

		$_SESSION['idNotificationCounterRcancel'] = $d_notificationtac[0];
		echo $d_notificationtac[0];

	}


	if($master_key === 'idNotificationFARequestForm'){

		$requestformcnt = 0;
		$getmonthYear 	= date('Y-m');
		if($config_category === "superadministrator"){
			$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID 
							and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' 
							order by brfn.brfn_createdAt asc";
		}else{

			$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID 
							and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' and 
							bsign.bsign_signEmpID='$hris_EmpID' order by brfn.brfn_createdAt asc";
		}

		$r_notification = mysqli_query($confinance,$q_notification) or die(mysql_error());
		$d_notification = mysqli_num_rows($r_notification);
		if($d_notification > 0 ){
			while($d_notification = mysqli_fetch_assoc($r_notification)) {

				$brfn_compID 		= $d_notification['brfn_compID'];
				$brfn_amount 		= round($d_notification['brfn_amount'],2);
				$bsign_minamount 	= round($d_notification['bsign_minamount'],2);

				if($config_category === "superadministrator"){
					$bsign_minamount = 0;
				}

				if($brfn_amount >= $bsign_minamount){
					$requestformcnt = $requestformcnt + 1;
				}

			}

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

			$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID and 
							bsign.bsign_compID IN ('$selected_id') and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and 
							bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' order by brfn.brfn_createdAt asc";
			$r_notification = mysqli_query($confinance,$q_notification) or die(mysql_error());
			$d_notification = mysqli_num_rows($r_notification);
			if($d_notification > 0 ){
				while($d_notification = mysqli_fetch_assoc($r_notification)) {

					$brfn_compID 		= $d_notification['brfn_compID'];
					$brfn_amount 		= round($d_notification['brfn_amount'],2);
					$bsign_minamount 	= round($d_notification['bsign_minamount'],2);

					if($brfn_amount < $bsign_minamount){
						$requestformcnt = $requestformcnt + 1;
					}

				}

			}

		}

		$_SESSION['idNotificationCounterFARequestForm'] = $requestformcnt;
		echo $requestformcnt;

	}

	if($master_key === 'idNotificationBtnFARequestForm'){

		$requestformcnt = 0;
		$getmonthYear 	= date('Y-m');
		if($config_category === "superadministrator"){
			$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID 
							and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' 
							order by brfn.brfn_createdAt asc";
		}else{

			$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID 
							and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' and 
							bsign.bsign_signEmpID='$hris_EmpID' order by brfn.brfn_createdAt asc";
		}

		$r_notification = mysqli_query($confinance,$q_notification) or die(mysql_error());
		$d_notification = mysqli_num_rows($r_notification);
		if($d_notification > 0 ){
			while($d_notification = mysqli_fetch_assoc($r_notification)) {

				$brfn_compID 		= $d_notification['brfn_compID'];
				$brfn_amount 		= round($d_notification['brfn_amount'],2);
				$bsign_minamount 	= round($d_notification['bsign_minamount'],2);

				if($config_category === "superadministrator"){
					$bsign_minamount = 0;
				}

				if($brfn_amount >= $bsign_minamount){
					$requestformcnt = $requestformcnt + 1;
				}

			}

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

			$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID and 
							bsign.bsign_compID IN ('$selected_id') and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and 
							bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' order by brfn.brfn_createdAt asc";
			$r_notification = mysqli_query($confinance,$q_notification) or die(mysql_error());
			$d_notification = mysqli_num_rows($r_notification);
			if($d_notification > 0 ){
				while($d_notification = mysqli_fetch_assoc($r_notification)) {

					$brfn_compID 		= $d_notification['brfn_compID'];
					$brfn_amount 		= round($d_notification['brfn_amount'],2);
					$bsign_minamount 	= round($d_notification['bsign_minamount'],2);

					if($brfn_amount < $bsign_minamount){
						$requestformcnt = $requestformcnt + 1;
					}

				}

			}

		}

		$_SESSION['idNotificationCounterFARequestForm'] = $requestformcnt;
		echo $requestformcnt.'*+*+*'.$config_category;

	}





















	if($master_key === 'idNotificationBtn'){

		$q_upnotification  	= "UPDATE notification_timekeepingactivities SET ntka_clickAt='$datenowtime', ntka_clickBy='$hris_EmpID' WHERE 
							ntka_mposID='$user_PositionID' and ntka_branchID='$user_branchID' and ntka_clickBy=0";
		$r_upnotification 	= mysqli_query($conhris,$q_upnotification) or die(mysql_error());
		
		$q_empnotification 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesemployee WHERE ntkae_empID='$hris_EmpID' and ntkae_clickBy=0"; 
		$r_empnotification 	= mysqli_query($conhris,$q_empnotification) or die(mysql_error());
		$d_empnotification 	= mysqli_fetch_row($r_empnotification);
		$_SESSION['idNotificationCounter'] = $d_empnotification[0];
		echo $d_empnotification[0].'*+*+*'.$config_category;

	}

	if($master_key === 'idNotificationBtnApproval'){

		$q_upnotification  	= "UPDATE notification_timekeepingactivities SET ntka_clickAt='$datenowtime', ntka_clickBy='$hris_EmpID' 
							WHERE ntka_mposID='$user_PositionID' and ntka_branchID='$user_branchID' and ntka_clickBy=0";
		$r_upnotification 	= mysqli_query($conhris,$q_upnotification) or die(mysql_error());

		if($config_category === "corporatemanager" 
			|| $config_category === "boardofdirector"
				|| $config_category === "superadministrator"
					|| $config_category === "internalaudithead"
						|| $config_category === "internalaccountinghead"){
			
			if($config_area === "mgc"){

				$q_notification = "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' 
								and ntka_confirmBy=0";
			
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

				$q_notification = "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' and 
								ntka_compID in ('$selected_id') and ntka_confirmBy=0";
		 	
			}

		}else if($config_category === "rohdivisionmanager"){

			$q_count = "SELECT COUNT(*) FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);

			if($d_count[0] == 1){

				$q_selectedbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $d_selectedbranch['emprb_branchID'];
					}
				}

				$selected_id = $get_branchid;

			}else{

				$get_branchid 	= '';
				$q_selectedbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $get_branchid.', '.$d_selectedbranch['emprb_branchID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_notification = "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' and 
							ntka_branchID in ('$selected_id') and ntka_confirmBy=0";

		}else{

			$q_notification = "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_mposID='$user_PositionID' and 
							ntka_branchID='$user_branchID' and ntka_confirmBy=0"; 

		}
		
		$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		$d_notification = mysqli_fetch_row($r_notification);
		$_SESSION['idNotificationCounterApproval'] = $d_notification[0];
		echo $d_notification[0].'*+*+*'.$config_category;

	}

	if($master_key === 'idNotificationBtnPosting'){

		if($config_area === "mgc"){

			$q_notificationtap 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesposting WHERE ntkap_confirmBy=0";
		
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

			$q_notificationtap 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesposting WHERE 
								ntkap_compID in ('$selected_id') and ntkap_confirmBy=0";
	 	
		}
		$r_notificationtap 	= mysqli_query($conhris,$q_notificationtap) or die(mysql_error());
		$d_notificationtap 	= mysqli_fetch_row($r_notificationtap);

		$_SESSION['idNotificationCounterPosting'] = $d_notificationtap[0];
		echo $d_notificationtap[0].'*+*+*'.$config_category;

	}

	if($master_key === 'idNotificationBtnRcancel'){

		if($config_category === "corporatemanager" 
			|| $config_category === "boardofdirector"
				|| $config_category === "superadministrator"
					|| $config_category === "internalaudithead"
						|| $config_category === "internalaccountinghead"){
			
			if($config_area === "mgc"){

				$q_notificationtac 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' 
									and ntkarca_confirmBy=0";
			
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

				$q_notificationtac 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' 
									and ntkarca_compID in ('$selected_id') and ntkarca_confirmBy=0";

			}

		}else if($config_category === "rohdivisionmanager"){

			$q_count = "SELECT COUNT(*) FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);

			if($d_count[0] == 1){

				$q_selectedbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $d_selectedbranch['emprb_branchID'];
					}
				}

				$selected_id = $get_branchid;

			}else{

				$get_branchid 	= '';
				$q_selectedbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'";
				$r_selectedbranch = mysqli_query($conhris,$q_selectedbranch) or die(mysql_error());
				$d_selectedbranch = mysqli_num_rows($r_selectedbranch);
				if($d_selectedbranch > 0 ){
					while($d_selectedbranch = mysqli_fetch_assoc($r_selectedbranch)) {
						$get_branchid = $get_branchid.', '.$d_selectedbranch['emprb_branchID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_notificationtac 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' 
								and ntkarca_branchID in ('$selected_id') and ntkarca_confirmBy=0";

		}else{

			$q_notificationtac 	= "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE ntkarca_mposID='$user_PositionID' 
								and ntkarca_branchID ='$user_branchID' and ntkarca_confirmBy=0";

		}

		$r_notificationtac 	= mysqli_query($conhris,$q_notificationtac) or die(mysql_error());
		$d_notificationtac 	= mysqli_fetch_row($r_notificationtac);

		$_SESSION['idNotificationCounterRcancel'] = $d_notificationtac[0];
		echo $d_notificationtac[0].'*+*+*'.$config_category;

	}


	include("conn_close.php");
	
?>