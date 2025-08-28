<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime  	= date('Y/m/d H:i:s');
	$datenow 		= date('Y/m/d H:i:s');
	$date_now 		= date('Y/m/d');
	$timekeepindate = date('Y/m/d', strtotime($date_now. '-3 days'));

	// echo $timekeepindate;
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$hris_category 	= $_SESSION['config_category'];
	$hris_image 	= $_SESSION['hris_image'];
	$ta_serial 		= 'ta'.substr(uniqid(), 0, 11);
	$hris_fullname 	= ucwords(strtolower($_SESSION['hris_fullname']));

	$modifiedBy 	= $_SESSION['hris_EmpID'];
	$modifiedAt		= date('Y/m/d H:i:s');

	if($master_key === 'listofmasterfileemployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["idSearchEmployee"];

		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id 
						and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' 
						or me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or 
						me.me_companyID LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";
		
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
						employmentstatus as emps, branch as br, company as com WHERE me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id 
						and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
						and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and (me.FName LIKE '%".$idSearchEmployee."%' 
						or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE '%".$idSearchEmployee."%' or 
						me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID LIKE '%".$idSearchEmployee."%') 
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
							employmentstatus as emps, branch as br, company as com WHERE me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id 
							and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE '%".$idSearchEmployee."%' or 
							me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID LIKE '%".$idSearchEmployee."%') 
							order by emps.emps_mesID asc limit 0,15";
			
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
							employmentstatus as emps, branch as br, company as com WHERE me.me_mecID IN(1,5) and me.me_empsID=emps.emps_id
							and emps.emps_mesID<>0 and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') 
							and (me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or 
							me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or 
							me.me_companyID LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";
			}
			
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$EmpID 			= $d_employee['EmpID'];

					$lastname 	= htmlspecialchars_decode($d_employee['LName'], ENT_QUOTES);
					$firstname 	= htmlspecialchars_decode($d_employee['FName'], ENT_QUOTES);
					$middlename = htmlspecialchars_decode($d_employee['MName'], ENT_QUOTES);
					if($middlename === ""){
						$employeeName = $firstname.' '.$lastname;
					}else{
						$employeeName = $firstname.' '.substr($middlename,0,1).'. '.$lastname;
					}
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= ucwords(strtolower($employeeName));
					$employeeName 	= str_replace(" - ", "-", $employeeName);

					// $getName 		= $d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName'];
					$positionID 	= $d_employee['mpos_id'];
					$empWStatusID 	= $d_employee['me_empwsID'];
					$positionName 	= $d_employee['mpos_particular'];
					$emps_mesID 	= $d_employee['emps_mesID'];
					$me_companyID 	= $d_employee['me_companyID'];
					$comp_name 		= $d_employee['comp_name'];
					$comp_id 		= $d_employee['comp_id'];
					$branch_id 		= $d_employee['branch_id'];
					$branch_name 	= $d_employee['branch_name'];
					$me_emprID 		= $d_employee['me_emprID'];
					$me_appID 		= $d_employee['me_appID'];
					$me_gender 		= $d_employee['me_gender'];
					$me_mcsID 		= $d_employee['me_mcsID'];
					$empsperiodDate = date('m-d-Y', strtotime($d_employee['emps_periodDate']));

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

					$q_empRate 	= "SELECT * FROM employmentrate WHERE empr_id='$me_emprID'";
					$r_empRate 	= mysqli_query($conhris,$q_empRate) or die(mysql_error());
					$d_empRate 	= mysqli_num_rows($r_empRate);
					if($d_empRate > 0 ){
						while($d_empRate = mysqli_fetch_assoc($r_empRate)) {
							$getempRate = "<span class='badge bg-success'>".$d_empRate['empr_period']."</span>";
				    	}
					}else{
						$getempRate = "Unknown";
					}


					$q_empCivilStatus 	= "SELECT * FROM masterfile_civilstatus WHERE mcs_id='$me_mcsID'";
					$r_empCivilStatus 	= mysqli_query($conhris,$q_empCivilStatus) or die(mysql_error());
					$d_empCivilStatus 	= mysqli_num_rows($r_empCivilStatus);
					if($d_empCivilStatus > 0 ){
						while($d_empCivilStatus = mysqli_fetch_assoc($r_empCivilStatus)) {
							$getCivilStatus = $d_empCivilStatus['mcs_particular'];
				    	}
					}else{
						$getCivilStatus = "Single";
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
	                                	$employeeName.'*+*+*'.
	                                	$getwrkstatus.'*+*+*'.
	                                	$imagesource.'*+*+*'.
	                                	$positionName.'*+*+*'.
	                                	$getEmpStatus.'*+*+*'.
	                                	$me_companyID.'*+*+*'.
	                                	$me_appID.'*+*+*'.
	                                	$mes_particular.'*+*+*'.
	                                	strtoupper($comp_name).'*+*+*'.
	                                	$branch_name.'*+*+*'.
	                                	$getempRate.'*+*+*'.
	                                	$me_gender.'*+*+*'.
	                                	$getCivilStatus.'*+*+*'.
	                                	$empsperiodDate.'*+*+*'.
	                                	$comp_id.'*+*+*'.
	                                	$positionID.'*+*+*'.
	                                	$branch_id.'">
	                                	<p class="fw-medium text-truncate mb-0">'.$employeeName.'</p>
	                                </a>';

	                                if($mes_particular === "Active" || $mes_particular === "Transferred"){

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';

	                                }else{

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';
	                                }
	                                
	                            echo '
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

	if($master_key === 'get_authEmpID'){

		// echo $hris_EmpID;
		$YearSelect = $_POST["YearSelect"];
		$ta_mtkaID 	= $_POST["ta_mtkaID"];
		$EmpID 		= $_POST["EmpID"];
		$me_appID 	= $_POST["me_appID"];
		$compID 	= $_POST["compID"];
		$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$q_employee = mysqli_num_rows($r_employee);
		if($q_employee > 0 ){
			while($q_employee = mysqli_fetch_assoc($r_employee)) {

				$empWStatusID 	= $q_employee['me_empwsID'];
				$empStatusID 	= $q_employee['me_empsID'];
				$emps_appID 	= $q_employee['me_appID'];
				$me_empdID 		= $q_employee['me_empdID'];

				$q_desigfirst 	= "SELECT * from employmentdesignation WHERE empd_id='$me_empdID'";
				$r_desigfirst 	= mysqli_query($conhris,$q_desigfirst) or die(mysql_error());
				$d_desigfirst 	= mysqli_num_rows($r_desigfirst);
				if($d_desigfirst > 0 ){
					while($d_desigfirst = mysqli_fetch_assoc($r_desigfirst)) {
						$empd_mposID = $d_desigfirst['empd_mposID'];
					}
				}else{
					$empd_mposID = 0;
				}

				$q_empstatus 	= "SELECT * from employmentstatus WHERE emps_appID='$emps_appID' and emps_mesID='1' 
								order by emps_periodDate desc limit 0,1";
				$r_empstatus 	= mysqli_query($conhris,$q_empstatus) or die(mysql_error());
				$d_empstatus 	= mysqli_num_rows($r_empstatus);
				if($d_empstatus > 0 ){
					while($d_empstatus = mysqli_fetch_assoc($r_empstatus)) {
						$empstatus_date = date("Y-m-d", strtotime($d_empstatus['emps_periodDate']));
						$empstatus_year = date("Y", strtotime($d_empstatus['emps_periodDate']));
					}
				}

				$getdatehired 	= $empstatus_date;
				$getyearhired 	= $empstatus_year;
				$gettodayyear 	= date('Y');

				// additonal codes
				$todaysDate 	= date('Y-m-d');
				$lastyerenddate = date('Y-m-d', strtotime(date('Y').'-12-25'));
				if($todaysDate >= $lastyerenddate){
					$gettodayyear = date('Y', strtotime("+1 months", strtotime($lastyerenddate)));
				}else{
					$gettodayyear = date('Y');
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

				if($gettodayyear === $YearSelect){

					$getend 	= date_create(date('Y-m-d'));
					$getendtemp	= date('Y-m-d');

				}else{

					$getendtemp	= date("Y-m-d",strtotime($YearSelect.'-12-31'));
					$getend 	= date_create($getendtemp);

				}

				$getactive 		= date_create($getdatehired);
				$diff 			= date_diff($getend,$getactive);
				$totalsilvldays = $diff->format("%a");

				if($getwrkstatus === 'Unknown' 
						|| $getwrkstatus != 'Regular' 
							|| $getyearhired === $YearSelect){

					$totalsilvl = 0;

				}else{

					$gettotalsilvlyear_divide = $totalsilvldays / 365;

					if(is_int($gettotalsilvlyear_divide)){

						$gettotalsilvlyear = $gettotalsilvlyear_divide;

					}else{

						$gettotalsilvlyear_temp = explode(".",$gettotalsilvlyear_divide);
						$gettotalsilvlyear 		= $gettotalsilvlyear_temp[0];

					}

					if($YearSelect >= 2020){
						
				        if($gettotalsilvlyear >= 1 && $gettotalsilvlyear <= 5){
							$totalsilvl = 5;
						}else if($gettotalsilvlyear >= 6 && $gettotalsilvlyear <= 8){
							$totalsilvl = 8;
						}else if($gettotalsilvlyear >= 9 && $gettotalsilvlyear <= 11){
							$totalsilvl = 11;
						}else if($gettotalsilvlyear >= 12 && $gettotalsilvlyear <= 14){
							$totalsilvl = 14;
						}else if($gettotalsilvlyear >= 15 && $gettotalsilvlyear <= 20){
							$totalsilvl = 17;
						}else if($gettotalsilvlyear >= 21){
							$totalsilvl = 20;
						}else if($gettotalsilvlyear == 0){
							$totalsilvl = 0;
						}

					}else{

						$hiredplusone = date('Y-m-d', strtotime('+1 year', strtotime($getdatehired)));

						if($date_now >= $hiredplusone){

							if($getyearhired >= 1991 && $getyearhired <= 2001){
								$totalsilvl = 16;
							}else if($getyearhired >= 2002 && $getyearhired <= 2006){
								$totalsilvl = 12;
							}else if($getyearhired >= 2007 && $getyearhired <= 2010){
								$totalsilvl = 10;
							}else if($getyearhired >= 2011 && $getyearhired <= 2014){
								$totalsilvl = 8;
							}else if($getyearhired >= 2015){
								$totalsilvl = 5;
							}

			          	}else{

			          		if($getyearhired >= 1991 && $getyearhired <= 2001){
								$totalsilvl = 16;
							}else if($getyearhired >= 2002 && $getyearhired <= 2006){
								$totalsilvl = 12;
							}else if($getyearhired >= 2007 && $getyearhired <= 2010){
								$totalsilvl = 10;
							}else if($getyearhired >= 2011 && $getyearhired <= 2014){
								$totalsilvl = 8;
							}else if($getyearhired >= 2015){
								$totalsilvl = 5;
							}
			          		// $totalsilvl = 0;

			          	}
			          	
			        }

				}

				$q_activities 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE 
								ta_mtkaCode IN ('vacation','sick','leavecredit','emergency') 
								and ta_approvedRemark='approved' and ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
				$d_activities 	= mysqli_fetch_row($r_activities);
				if(empty($d_activities[0])){
					$current_acitivies 	= 0;
				}else{
					$current_acitivies 	= $d_activities[0];
				}

				// $q_splcount = "SELECT COUNT(*) FROM timekeepingsoloparentrenewal WHERE tspr_appID='$me_appID' and tspr_year='$YearSelect'"; 
				// $r_splcount = mysqli_query($conhris,$q_splcount) or die(mysql_error());
				// $d_splcount = mysqli_fetch_row($r_splcount);

				// if($d_splcount[0] != 0){

				// 	$q_soloparent 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE ta_mtkaCode IN ('spl') and 
				// 					ta_approvedRemark='approved' and ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				// 	$r_soloparent 	= mysqli_query($conhris,$q_soloparent) or die(mysql_error());
				// 	$d_soloparent 	= mysqli_fetch_row($r_soloparent);
				// 	if(empty($d_soloparent[0])){
				// 		$current_soloparent = 7;
				// 		$used_soloparent 	= 0;
				// 	}else{
				// 		$current_soloparent = 7 - $d_soloparent[0];
				// 		$used_soloparent 	= $d_soloparent[0];
				// 	}

				// }else{

				// 	$current_soloparent = 0;
				// 	$used_soloparent 	= 7;

				// }

				// $remaining_activities 	= $totalsilvl - $current_acitivies;

				// if($d_splcount[0] == 0){

				// 	echo number_format($totalsilvl,1).'*+*+*'.number_format($current_acitivies,1).'*+*+*'.number_format($remaining_activities,1).'*+*+*';

				// }else{

				// 	$totalleave = $totalsilvl + 7;
				// 	$totalused 	= $current_acitivies + $used_soloparent;
				// 	echo number_format($totalleave,1).'*+*+*'.number_format($totalused,1).'*+*+*'.number_format($remaining_activities,1).' + '.number_format($current_soloparent,1).' SPL*+*+*';

				// }

				// echo number_format($remaining_activities,1).'*+*+*'.number_format($current_soloparent,1).'*+*+*';

				$remaining_activities 	= $totalsilvl - $current_acitivies;

				echo number_format($totalsilvl,1).'*+*+*'.number_format($current_acitivies,1).'*+*+*'.number_format($remaining_activities,1).'*+*+*';

				$q_birthday 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE 
								ta_mtkaCode='birthday' and ta_approvedRemark='approved' and 
								ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				$r_birthday 	= mysqli_query($conhris,$q_birthday) or die(mysql_error());
				$d_birthday 	= mysqli_fetch_row($r_birthday);
				if(empty($d_birthday[0])){
					$current_birthday = 0;
				}else{
					$current_birthday = $d_birthday[0];
				}
				echo number_format($current_birthday,1).'*+*+*';

				$q_anniversary 	= "SELECT SUM(ta_periodDays) FROM timekeepingactivities WHERE 
								ta_mtkaCode='anniversary' and ta_approvedRemark='approved' and 
								ta_empID='$EmpID' and YEAR(ta_periodStart)='$YearSelect'";
				$r_anniversary 	= mysqli_query($conhris,$q_anniversary) or die(mysql_error());
				$d_anniversary 	= mysqli_fetch_row($r_anniversary);
				if(empty($d_anniversary[0])){
					$current_anniversary = 0;
				}else{
					$current_anniversary = $d_anniversary[0];
				}
				echo number_format($current_anniversary,1).'*+*+*';

	    	}
		}

		$idPeriodStart 		= date('Y-m-d', strtotime($_POST["idPeriodStart"]));
		$trapPeriodEnd 		= date('Y-m-d', strtotime($_POST["trapPeriodEnd"]));
		$trapPeriodStart 	= date('Y-m-d', strtotime($_POST["trapPeriodStart"]));
		$latestDate 		= date('Y-m-d');
		
		$counter 		= 0;

		if($ta_mtkaID == 0){

			$q_tkfiling = "SELECT * FROM timekeepingfiling WHERE tkf_empID='$EmpID' and 
						(YEAR(tkf_periodStart)='$YearSelect' or YEAR(tkf_periodEnd)='$YearSelect') 
						order by tkf_periodStart desc";

		}else{

			$q_tkfiling = "SELECT * FROM timekeepingfiling WHERE tkf_empID='$EmpID' and tkf_mtkaID='$ta_mtkaID' and 
						(YEAR(tkf_periodStart)='$YearSelect' or YEAR(tkf_periodEnd)='$YearSelect') 
						order by tkf_periodStart desc";
			
		}
		
		$r_tkfiling = mysqli_query($conhris,$q_tkfiling) or die(mysql_error());
		$d_tkfiling = mysqli_num_rows($r_tkfiling);
		if($d_tkfiling > 0 ){
			while($d_tkfiling = mysqli_fetch_assoc($r_tkfiling)) {

				$tkf_id 	= $d_tkfiling['tkf_id'];
				$tkf_taID 	= $d_tkfiling['tkf_taID'];
				$tkf_mtkaID = $d_tkfiling['tkf_mtkaID'];

				$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id='$tkf_mtkaID'";
				$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
				$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
				if($d_timekeepingActivities > 0 ){
					while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
						$mtka_particular 	= $d_timekeepingActivities['mtka_particular'];
						$mtka_type 			= $d_timekeepingActivities['mtka_type'];
						$mtka_id 			= $d_timekeepingActivities['mtka_id'];
						if($mtka_type === "approvedwithpay" || $mtka_type === "withadditional"){
							$headercolor 	= "success";
						}else if($mtka_type === "approvedwithoutpay" || $mtka_type === "withdeduction"){
							$headercolor 	= "danger";
						}else if($mtka_type === "bothwithandwithout"){
							$headercolor 	= "info";
						}else{
							$headercolor 	= "warning";
						}
					}
				}else{
					$mtka_particular 	= "Error Activity";
					$headercolor 		= "warning";
					$mtka_id 			= "Error";
				}

				$counter = $counter + 1;

				if($mtka_id == 21 || $mtka_id == 22){
					// undertime and overtime here
					// echo $tkf_taID.' '.$mtka_id.' '.$mtka_particular.'<br/>';

					if($mtka_id == 21){

						$tuo_category 	= "undertime";
						$headercolor 	= "danger";

					}else if($mtka_id == 22){

						$tuo_category 	= "overtime";
						$headercolor 	= "success";

					}

					$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_empID='$EmpID' and YEAR(tuo_periodStartDate)='$YearSelect' 
									and tuo_category='$tuo_category' and tou_id='$tkf_taID' order by tuo_periodStartDate desc";
					$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
					$d_activities 	= mysqli_num_rows($r_activities);
					if($d_activities > 0 ){
						while($d_activities = mysqli_fetch_assoc($r_activities)) {

							$tou_id 				= $d_activities['tou_id'];
							$tou_empID 				= $d_activities['tou_empID'];
							$tou_serial 			= strtoupper($d_activities['tou_serial']);
							$tuo_particular 		= $d_activities['tuo_particular'];
							$tuo_periodStartDate 	= $d_activities['tuo_periodStartDate'];
							$tuo_periodEndDate 		= $d_activities['tuo_periodEndDate'];
							$tuo_periodStartTime 	= date("h:i A", strtotime($d_activities['tuo_periodStartTime']));
							$tuo_periodEndTime 		= date("h:i A", strtotime($d_activities['tuo_periodEndTime']));
							$tuo_consume 			= number_format($d_activities['tuo_consume']);
							$tuo_postedBy 			= $d_activities['tuo_postedBy'];
							$tuo_postedNotation 	= $d_activities['tuo_postedNotation'];
							
							if($d_activities['tuo_periodStartDate'] === $d_activities['tuo_periodEndDate']){

			                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
			                					.' '.$tuo_periodStartTime.' • '.$tuo_periodEndTime;

			                }else{

			                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['tuo_periodStartDate'])))
			                					.' '.$tuo_periodStartTime.' • '.strtoupper(date("YMd", strtotime($d_activities['tuo_periodEndDate'])))
			                					.' '.$tuo_periodEndTime;
			                }

			                $trapPeriodStartDate 	= date('Y-m-d', strtotime($d_activities['tuo_periodStartDate']));
							$tuo_consume 			= $d_activities['tuo_consume'];
							$tuo_breakDeduction 	= $d_activities['tuo_breakDeduction'];
							$tuo_remark 			= $d_activities['tuo_remark'];
							$tuo_category 			= $d_activities['tuo_category'];

							$tuo_createdBy 	= $d_activities['tuo_createdBy'];
							$q_empEmpID 	= "SELECT * FROM masterfile_employee WHERE EmpID='$tou_empID'";
							$r_empEmpID 	= mysqli_query($conhris,$q_empEmpID) or die(mysql_error());
							$d_empEmpID 	= mysqli_num_rows($r_empEmpID);
							if($d_empEmpID > 0 ){
								while($d_empEmpID = mysqli_fetch_assoc($r_empEmpID)) {

									$getName 	= $d_empEmpID['FName'].' '.$d_empEmpID['LName'];
									if($d_empEmpID['CallSign'] === '*'){
										$CallSign 	= '';
									}else{
										$CallSign 	= ' ('.strtoupper($d_empEmpID['CallSign']).')';
									}

									$src = "http://127.0.0.1/motormate_hrms/".$d_empEmpID['me_imageLink'];
									if (@getimagesize($src)) {
										$imagesourceEmpID = "../../motormate_hrms/".$d_empEmpID['me_imageLink'];
									}else{
										$imagesourceEmpID = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}

							$tuo_createdAt 		= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tuo_createdAt'])));
							$tuo_approvedRemark = $d_activities['tuo_approvedRemark'];
							$tuo_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tuo_approvedAt'])));
							$tuo_approvedBy 	= $d_activities['tuo_approvedBy'];
							$q_empAprID = "SELECT * FROM masterfile_employee WHERE me_appID='$tuo_approvedBy'";
							$r_empAprID = mysqli_query($conhris,$q_empAprID) or die(mysql_error());
							$d_empAprID = mysqli_num_rows($r_empAprID);
							if($d_empAprID > 0 ){
								while($d_empAprID = mysqli_fetch_assoc($r_empAprID)) {

									$getNameAprID 	= $d_empAprID['FName'].' '.$d_empAprID['LName'];
									if($d_empAprID['CallSign'] === '*'){
										$CallSign 	= '';
									}else{
										$CallSign 	= ' ('.strtoupper($d_empAprID['CallSign']).')';
									}

									$src = "http://127.0.0.1/motormate_hrms/".$d_empAprID['me_imageLink'];
									if (@getimagesize($src)) {
										$imagesourceAprID = "../../motormate_hrms/".$d_empAprID['me_imageLink'];
									}else{
										$imagesourceAprID = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}


							$q_rcancelCount = "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE 
											ntkarca_taID='$tou_id' and ntkarca_mtkaID='$mtka_id' and ntkarca_confirmBy=0"; 
							$r_rcancelCount = mysqli_query($conhris,$q_rcancelCount) or die(mysql_error());
							$d_rcancelCount = mysqli_fetch_row($r_rcancelCount);

							echo '

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$headercolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.
			                                    	ucwords($tuo_category).'
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">'.strtoupper(date('Y-M-d h:iA', strtotime($tuo_createdAt))).'</p>
			                                </div>
			                            </div>

			                            <p class="text-muted mb-2">'.htmlspecialchars_decode($d_activities['tuo_particular'], ENT_QUOTES).', '.
			                            	$idPeriodDate.' ('.$tuo_consume.' hrs)
			                            </p>';

			                            $q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
			                            				ntkarca_taID='$tou_id' and ntkarca_mtkaID='$mtka_id' limit 0,1";
										$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
										$d_notification = mysqli_num_rows($r_notification);
										if($d_notification > 0 ){
											while($d_notification = mysqli_fetch_assoc($r_notification)) {

												$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
												$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
												$ntkarca_createdAt 	= strtoupper(date('Y-M-d h:iA', strtotime($d_notification['ntkarca_createdAt'])));
												// if($d_rcancelCount[0] == 0){
												// 	echo '<p class="text-danger mb-3">Reason : '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'<br/>Notation : Waiting for Approval</p>';
												// }else{

													echo '<p class="text-danger mb-2">Reason : '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'</p>';


													$q_notificationEmployee = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE 
						                            						ntkae_empID='$EmpID' and ntkae_taID='$tou_id' and ntkae_mtkaID='$mtka_id' 
						                            						and ntkae_notation='RCancel'";
													$r_notificationEmployee = mysqli_query($conhris,$q_notificationEmployee) or die(mysql_error());
													$d_notificationEmployee = mysqli_num_rows($r_notificationEmployee);
													if($d_notificationEmployee > 0 ){
														while($d_notificationEmployee = mysqli_fetch_assoc($r_notificationEmployee)) {
															$ntkae_createdAt = strtoupper(date('Y-M-d h:iA', strtotime($d_notificationEmployee['ntkae_createdAt'])));
															$ntkae_particular = htmlspecialchars_decode($d_notificationEmployee['ntkae_particular'], ENT_QUOTES).', Last '.$ntkae_createdAt;
															echo '<p class="text-success mb-2">Notation : '.$ntkae_particular.'</p>';

														}
													}else{


														echo '<p class="text-info mb-2">Notation : Waiting for Approval</p>';
													}

												// }

											}
										}
			                                
			                            echo '<div class="d-flex align-items-start">';

		                                if($tuo_remark === "cancelled"){


		                                	echo '
			                                	<div class="flex-shrink-0 avatar-xs me-2">
				                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
				                                </div>
		                                		<div class="flex-grow-1 text-muted">
				                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
				                                    	<div class="flex-shrink-0">
		                                    				<div class="hstack gap-3">';
					                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
					                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tuo_remark).'
					                                            </a>
					                                        </div>
					                                    </div>
					                                </div>
				                                </div>

				                                <div class="flex-shrink-0">
				                                    <div class="hstack gap-1">
						                                <div class="flex-grow-1 text-muted">
						                                    <div class="flex-shrink-0">
	                                							<div class="hstack gap-3">
	                                								<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
							                                            <a href="#" class="text-info" 
							                                            	id="Print*#*#*'.
							                                            	$tou_id.'*#*#*'.
							                                            	ucwords($tuo_category).'*#*#*'.
							                                            	$mtka_id.'*#*#*'.
							                                            	$tkf_id.'">
							                                            	<i class="ri-printer-line align-bottom me-1"></i>
							                                            	PRINT
							                                           	</a>
							                                        </div>
							                                    </div>
							                                </div>
							                            </div>
							                        </div>
							                    </div>

				                            ';

		                                }else{

		                                	// echo '
		                                	// 	<div class="flex-grow-1 text-muted">
				                            //         <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
				                            //         if($tuo_approvedRemark === "pending"){
				                            //         	$ta_ARemark = "Waiting for Approval";
				                            //         }else{
				                            //         	$ta_ARemark = $tuo_remark;
				                            //         }
				                            //         echo '<p class="mb-0 text-'.$headercolor.'">'.strtoupper($ta_ARemark).'</p>
				                            //     </div>
				                           	// ';

				                           	echo '
		                                		<div class="flex-shrink-0 avatar-xs me-2"></div>
		                                		<div class="flex-grow-1 text-muted">
				                                    <h5 class="fs-md mb-0"></h5>
				                                    <p class="mb-0 text-'.$headercolor.'"></p>
				                                </div>
				                            ';

				                            if($tuo_approvedRemark != "pending"){

			                                	if($tuo_approvedBy != 0){
			                                		// <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
				                                	echo '
				                                		<div class="flex-shrink-0">
						                                    <div class="hstack gap-1">
								                                <div class="chat-user-img flex-shrink-0 me-2">
									                                <div class="avatar-xs">
															            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($getNameAprID)).'">
															                <img src="'.$imagesourceAprID.'" alt="" class="rounded-circle header-profile-user">
															            </div>
									                                </div>
									                            </div>
								                                <div class="flex-grow-1 text-muted">
								                                    
								                                    <div class="flex-shrink-0">
		                                    							<div class="hstack gap-3">';

										                                    if($tuo_approvedRemark === "disapproved"){

											                                    echo '

															                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.' • '.$tuo_approvedRemark.'" class="text-center">
											                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'
											                                            </a>
											                                        </div>
											                                        <div class="vr"></div>
											                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
											                                            <a href="#" class="text-info" 
											                                            	id="Print*#*#*'.
											                                            	$tou_id.'*#*#*'.
											                                            	ucwords($tuo_category).'*#*#*'.
											                                            	$mtka_id.'*#*#*'.
											                                            	$tkf_id.'">
											                                            	<i class="ri-printer-line align-bottom me-1"></i>
											                                           	</a>
											                                        </div>

											                                    ';

											                                }else if($tuo_approvedRemark === "cancelled"){
														                        
											                                    echo '

															                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.' • '.$tuo_approvedRemark.'" class="text-center">
											                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'
											                                            </a>
											                                        </div>
											                                        <div class="vr"></div>
											                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
											                                            <a href="#" class="text-info" 
											                                            	id="Print*#*#*'.
											                                            	$tou_id.'*#*#*'.
											                                            	ucwords($tuo_category).'*#*#*'.
											                                            	$mtka_id.'*#*#*'.
											                                            	$tkf_id.'">
											                                            	<i class="ri-printer-line align-bottom me-1"></i>
											                                           	</a>
											                                        </div>

											                                    ';

										                                    }else{

										                                    	if($trapPeriodStart <= $trapPeriodStartDate){

										                                    		if($d_rcancelCount[0] != 0){

										                                    			echo '
										                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
													                                            <a href="#" class="text-danger" 
													                                            	id="RcancelNotation*#*#*'.
													                                            	$tou_id.'*#*#*'.
													                                            	strtoupper($tou_serial).'*#*#*'.
													                                            	$mtka_id.'*#*#*'.
													                                            	$tkf_id.'">
													                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
													                                            	REQUEST FOR CANCELLATION
													                                            </a>
													                                        </div>
													                                    ';

													                                    $q_empposition 	= "SELECT * FROM employmentposition WHERE epos_compID='$compID' and epos_mposID='$empd_mposID'";
																						$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
																						$d_empposition 	= mysqli_num_rows($r_empposition);
																						if($d_empposition > 0 ){
																							while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
																								$epos_id 			= $d_empposition['epos_id'];
																								$epos_headmposID 	= $d_empposition['epos_headmposID'];
																								$epos_deputymposID 	= $d_empposition['epos_deputymposID'];

																								if($epos_headmposID != 0){

																						$q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities 
																										WHERE ntka_taID='$tou_id' and ntka_mtkaID='$mtka_id' and 
																										ntka_mposID='$epos_headmposID'"; 
																						$r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
																						$d_notifycount 	= mysqli_fetch_row($r_notifycount);

																									$q_mposition = "SELECT * FROM masterfile_position WHERE 
																												mpos_id='$epos_headmposID'";
																									$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																									$d_mposition = mysqli_num_rows($r_mposition);
																									if($d_mposition > 0 ){
																										while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																											$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																										}
																										
																									}else{
																										$mpos_particular = "ERROR";
																									}
																									echo '
																										<div class="vr"></div>
																										<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.' * '.$d_notifycount[0].', Change of Designation Approval">
																                                            <a href="#" class="text-secondary" 
																                                            	id="changeapproval*#*#*'.
																                                            	$tou_id.'*#*#*'.
																                                            	$epos_headmposID.'*#*#*'.
																                                            	$mtka_id.'*#*#*1">
																                                            	<i class="ri-user-6-line me-1"></i>
																                                           	</a>
																                                        </div>
																									';
																								}

																								if($epos_deputymposID != 0){

																						$q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities 
																										WHERE ntka_taID='$tou_id' and ntka_mtkaID='$mtka_id' and 
																										ntka_mposID='$epos_deputymposID'"; 
																						$r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
																						$d_notifycount 	= mysqli_fetch_row($r_notifycount);

																									$q_mposition = "SELECT * FROM masterfile_position WHERE 
																												mpos_id='$epos_deputymposID'";
																									$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																									$d_mposition = mysqli_num_rows($r_mposition);
																									if($d_mposition > 0 ){
																										while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																											$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																										}
																										
																									}else{
																										$mpos_particular = "ERROR";
																									}
																									echo '
																										<div class="vr"></div>
																										<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.' * '.$d_notifycount[0].', Change of Designation Approval">
																                                            <a href="#" class="text-secondary" 
																                                            	id="changeapproval*#*#*'.
																                                            	$tou_id.'*#*#*'.
																                                            	$epos_deputymposID.'*#*#*'.
																                                            	$mtka_id.'*#*#*2">
																                                            	<i class="ri-user-6-line me-1"></i>
																                                           	</a>
																                                        </div>
																									';
																								}
																					    	}
																						}
													                                   
										                                    		}else{

											                                    		echo '
											                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.'" class="text-center">
												                                            	<a href="#" class="text-success" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
													                                            <a href="#" class="text-info" 
													                                            	id="Edit*#*#*'.
													                                            	$tou_id.'*#*#*'.
													                                            	ucwords($tuo_category).'*#*#*'.
													                                            	$mtka_id.'*#*#*'.
													                                            	$tkf_id.'">
													                                            	<i class="ri-pencil-line align-bottom me-1"></i>
													                                            </a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
													                                            <a href="#" class="text-info" 
													                                            	id="Print*#*#*'.
													                                            	$tou_id.'*#*#*'.
													                                            	ucwords($tuo_category).'*#*#*'.
													                                            	$mtka_id.'*#*#*'.
													                                            	$tkf_id.'">
													                                            	<i class="ri-printer-line align-bottom me-1"></i>
													                                            </a>
													                                        </div>

												                                        ';

												                                    }

											                                    }else{

											                                    	if($trapPeriodStartDate < $idPeriodStart || $trapPeriodStart < $latestDate){

											                                    		echo '
											                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.'" class="text-center">
												                                            	<a href="#" class="text-'.$headercolor.'" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
													                                            <a href="#" class="text-info" 
													                                            	id="Print*#*#*'.
													                                            	$tou_id.'*#*#*'.
													                                            	ucwords($tuo_category).'*#*#*'.
													                                            	$mtka_id.'*#*#*'.
													                                            	$tkf_id.'">
													                                            	<i class="ri-printer-line align-bottom me-1"></i>
													                                            </a>
													                                        </div>
												                                        ';

											                                    	}else{

											                                    		if($d_rcancelCount[0] != 0){

											                                    			echo '
											                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
														                                            <a href="#" class="text-danger" 
														                                            	id="RcancelNotation*#*#*'.
														                                            	$tou_id.'*#*#*'.
														                                            	strtoupper($tou_serial).'*#*#*'.
														                                            	$mtka_id.'*#*#*'.
														                                            	$tkf_id.'">
														                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
														                                            	REQUEST FOR CANCELLATION
														                                            </a>
														                                        </div>
														                                    ';

														                                    $q_empposition 	= "SELECT * FROM employmentposition WHERE 
														                                    				epos_compID='$compID' and epos_mposID='$empd_mposID'";
																							$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
																							$d_empposition 	= mysqli_num_rows($r_empposition);
																							if($d_empposition > 0 ){
																								while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
																									$epos_id 			= $d_empposition['epos_id'];
																									$epos_headmposID 	= $d_empposition['epos_headmposID'];
																									$epos_deputymposID 	= $d_empposition['epos_deputymposID'];

																									if($epos_headmposID != 0){

																										$q_mposition = "SELECT * FROM masterfile_position WHERE 
																													mpos_id='$epos_headmposID'";
																										$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																										$d_mposition = mysqli_num_rows($r_mposition);
																										if($d_mposition > 0 ){
																											while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																												$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																											}
																											
																										}else{
																											$mpos_particular = "ERROR";
																										}
																										echo '
																											<div class="vr"></div>
																	                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.', Change of Designation Approval">
																	                                            <a href="#" class="text-secondary" 
																	                                            	id="changeapproval*#*#*'.
																	                                            	$tou_id.'*#*#*'.
																	                                            	$epos_headmposID.'*#*#*'.
																	                                            	$mtka_id.'*#*#*1">
																	                                            	<i class="ri-user-6-line me-1"></i>
																	                                           	</a>
																	                                        </div>
																										';
																									}

																									if($epos_deputymposID != 0){
																										$q_mposition = "SELECT * FROM masterfile_position WHERE 
																													mpos_id='$epos_deputymposID'";
																										$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																										$d_mposition = mysqli_num_rows($r_mposition);
																										if($d_mposition > 0 ){
																											while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																												$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																											}
																											
																										}else{
																											$mpos_particular = "ERROR";
																										}
																										echo '
																	                                        <div class="vr"></div>
																	                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.', Change of Designation Approval">
																	                                            <a href="#" class="text-secondary" 
																	                                            	id="changeapproval*#*#*'.
																	                                            	$tou_id.'*#*#*'.
																	                                            	$epos_deputymposID.'*#*#*'.
																	                                            	$mtka_id.'*#*#*2">
																	                                            	<i class="ri-user-6-line me-1"></i>
																	                                           	</a>
																	                                        </div>
																										';
																									}
																						    	}
																							}

											                                    		}else{

												                                    		echo '
												                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_approvedAt.'" class="text-center">
													                                            	<a href="#" class="text-success" id="notation*#*#*'.$tou_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'</a>
														                                        </div>
														                                        <div class="vr"></div>
														                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
														                                            <a href="#" class="text-info" 
														                                            	id="Edit*#*#*'.
														                                            	$tou_id.'*#*#*'.
														                                            	ucwords($tuo_category).'*#*#*'.
														                                            	$mtka_id.'*#*#*'.
														                                            	$tkf_id.'">
														                                            	<i class="ri-pencil-line align-bottom me-1"></i>
														                                            </a>
														                                        </div>
														                                        <div class="vr"></div>
														                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
														                                            <a href="#" class="text-info" 
														                                            	id="Print*#*#*'.
														                                            	$tou_id.'*#*#*'.
														                                            	ucwords($tuo_category).'*#*#*'.
														                                            	$mtka_id.'*#*#*'.
														                                            	$tkf_id.'">
														                                            	<i class="ri-printer-line align-bottom me-1"></i>
														                                            </a>
														                                        </div>

													                                        ';

													                                    }

											                                    	}

											                                    }


										                                    }
								                                    
								                                	echo '</div>
		                                							</div>
		                                						</div>
						                                    </div>
						                                </div>
						                            ';

						                        }else{

						                        	$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$tuo_postedBy'";
													$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
													$d_employee = mysqli_num_rows($r_employee);
													if($d_employee > 0 ){
														while($d_employee = mysqli_fetch_assoc($r_employee)) {

															$EmpNameHR 	= $d_employee['FName'].' '.$d_employee['LName'];
															$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
															if (@getimagesize($src)) {
																$imagesourceHR = "../../motormate_hrms/".$d_employee['me_imageLink'];
															}else{
																$imagesourceHR = "../../motormate_hrms/dist/img/temp.png";
															}

														}
													}else{
														$EmpNameHR 		= "Error";
														$imagesourceHR 	= "../../motormate_hrms/dist/img/temp.png";
													}

				                                	echo '
				                                		<div class="flex-shrink-0">
						                                    <div class="hstack gap-1">

						                                    	<div class="chat-user-img flex-shrink-0 me-2">
									                                <div class="avatar-xs">
															            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpNameHR.'">
															                <img src="'.$imagesourceHR.'" alt="" class="rounded-circle header-profile-user">
															            </div>
									                                </div>
									                            </div>
								                                <div class="flex-grow-1 text-muted">
								                                    <div class="flex-shrink-0">
		                                    							<div class="hstack gap-3">
		                                    								<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tuo_postedNotation.'" class="text-center">
								                                            	<a href="#" class="text-success" 
								                                            		id="notation*#*#*'.
								                                            		$tou_id.'">
								                                            		<i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tuo_approvedRemark).'
								                                            	</a>
									                                        </div>
		                                    								<div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
									                                            <a href="#" class="text-info" 
									                                            	id="Print*#*#*'.
									                                            	$tou_id.'*#*#*'.
									                                            	ucwords($tuo_category).'*#*#*'.
									                                            	$mtka_id.'*#*#*'.
									                                            	$tkf_id.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i>
									                                           	</a>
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
				                            		<div class="flex-shrink-0">
					                                    <div class="hstack gap-3">
					                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
					                                            <a href="#" class="text-danger" 
					                                            	id="cancel*#*#*'.
					                                            	$tou_id.'*#*#*'.ucwords($tuo_category).', '.
					                                            	htmlspecialchars_decode($d_activities['tuo_particular'], ENT_QUOTES).', '.
					                                            	$idPeriodDate.' ('.$tuo_consume.' hrs)*#*#*'.
					                                            	$mtka_id.'*#*#*'.
					                                            	ucwords($mtka_particular).'">
					                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
					                                            	Self-Cancellation
					                                            </a>
					                                        </div>';

					                                        $q_empposition 	= "SELECT * FROM employmentposition WHERE epos_compID='$compID' and 
					                                        				epos_mposID='$empd_mposID'";
															$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
															$d_empposition 	= mysqli_num_rows($r_empposition);
															if($d_empposition > 0 ){
																while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
																	$epos_id 			= $d_empposition['epos_id'];
																	$epos_headmposID 	= $d_empposition['epos_headmposID'];
																	$epos_deputymposID 	= $d_empposition['epos_deputymposID'];

																	if($epos_headmposID != 0){

																		$q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities 
																						WHERE ntka_taID='$tou_id' and ntka_mtkaID='$mtka_id' and 
																						ntka_mposID='$epos_headmposID'"; 
																		$r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
																		$d_notifycount 	= mysqli_fetch_row($r_notifycount);

																		$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_headmposID'";
																		$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																		$d_mposition = mysqli_num_rows($r_mposition);
																		if($d_mposition > 0 ){
																			while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																				$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																			}
																			
																		}else{
																			$mpos_particular = "ERROR";
																		}
																		echo '
																			<div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.' *'.$d_notifycount[0].', Change of Designation Approval">
									                                            <a href="#" class="text-secondary" 
									                                            	id="changeapproval*#*#*'.
									                                            	$tou_id.'*#*#*'.
									                                            	$epos_headmposID.'*#*#*'.
									                                            	$mtka_id.'*#*#*1">
									                                            	<i class="ri-user-6-line me-1"></i>
									                                           	</a>
									                                        </div>
																		';

																	}else{

																		echo '
																			<div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="New Designation Approval">
									                                            <a href="#" class="text-secondary" 
									                                            	id="changeapproval*#*#*'.
									                                            	$tou_id.'*#*#*0*#*#*'.
									                                            	$mtka_id.'*#*#*1">
									                                            	<i class="ri-user-add-line me-1"></i>
									                                           	</a>
									                                        </div>
																		';

																	}

																	if($epos_deputymposID != 0){

																		$q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities 
																						WHERE ntka_taID='$tou_id' and ntka_mtkaID='$mtka_id' and 
																						ntka_mposID='$epos_deputymposID'"; 
																		$r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
																		$d_notifycount 	= mysqli_fetch_row($r_notifycount);

																		$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_deputymposID'";
																		$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																		$d_mposition = mysqli_num_rows($r_mposition);
																		if($d_mposition > 0 ){
																			while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																				$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																			}
																			
																		}else{
																			$mpos_particular = "ERROR";
																		}
																		echo '
																			<div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.' *'.$d_notifycount[0].', Change of Designation Approval">
									                                            <a href="#" class="text-secondary" 
									                                            	id="changeapproval*#*#*'.
									                                            	$tou_id.'*#*#*'.
									                                            	$epos_deputymposID.'*#*#*'.
									                                            	$mtka_id.'*#*#*2">
									                                            	<i class="ri-user-6-line me-1"></i>
									                                           	</a>
									                                        </div>
																		';

																	}else{

																		echo '
																			<div class="vr"></div>
									                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="New Designation Approval">
									                                            <a href="#" class="text-secondary" 
									                                            	id="changeapproval*#*#*'.
									                                            	$tou_id.'*#*#*0*#*#*'.
									                                            	$mtka_id.'*#*#*2">
									                                            	<i class="ri-user-add-line me-1"></i>
									                                           	</a>
									                                        </div>
																		';
																	}
														    	}
															}

					                                    echo '

					                                    </div>
					                                </div>
					                            ';

			                                }

			                            }
				                            	
				                                
			                            echo '</div>

			                        </div>
			                    </li>

							';

						}

					}

				}else if($mtka_id == 20){
					// suspension here 
					// echo $tkf_taID.' '.$mtka_id.' '.$mtka_particular.'<br/>';

				}else if($mtka_id == 10){
					// tracking slip code here
					// echo $tkf_taID.' '.$mtka_id.' '.$mtka_particular.'<br/>';
					$q_activities 	= "SELECT * FROM timekeepingtracking WHERE tktr_empID='$EmpID' and YEAR(tktr_periodDate)='$YearSelect' 
									and tktr_id='$tkf_taID' order by tktr_periodDate desc";
					$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
					$d_activities 	= mysqli_num_rows($r_activities);
					if($d_activities > 0 ){
						while($d_activities = mysqli_fetch_assoc($r_activities)) {

							$counter 			= $counter + 1;
							$ta_mtkaID 			= 10;
							$tktr_id 			= $d_activities['tktr_id'];
							$tktr_empID 		= $d_activities['tktr_empID'];
							$tktr_serial 		= strtoupper($d_activities['tktr_serial']);
							$tktr_periodDate 	= strtoupper(date("YMd", strtotime($d_activities['tktr_periodDate'])));
							$tktr_mtkthID 		= $d_activities['tktr_mtkthID'];
							$tktr_particular 	= htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES);
							$tktr_remark 		= $d_activities['tktr_remark'];
							$tktr_hrmodifiedBy 	= $d_activities['tktr_hrmodifiedBy'];
							$tktr_hrRemarks 	= $d_activities['tktr_hrRemarks'];
							$aprParticular 		= htmlspecialchars_decode($d_activities['tktr_approvedParticular'], ENT_QUOTES);

							$tktr_startTime 	= date('h:iA',strtotime($d_activities['tktr_startTime']));
							$tktr_endTime 		= date('h:iA',strtotime($d_activities['tktr_endTime']));

							$q_mtktheader 	= "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID'";
							$r_mtktheader 	= mysqli_query($conhris,$q_mtktheader) or die(mysql_error());
							$d_mtktheader 	= mysqli_num_rows($r_mtktheader);
							if($d_mtktheader > 0 ){
								while($d_mtktheader = mysqli_fetch_assoc($r_mtktheader)) {
									$mtkth_attlog 		= $d_mtktheader['mtkth_attlog'];
									if($mtkth_attlog == 0){
										$attlogresult = "No Attlog";
									}else{
										$attlogresult = $mtkth_attlog." Attlog";
									}
									$mtkth_particular 	= $d_mtktheader['mtkth_particular'].' • '.$attlogresult;
								}
							}else{
								$mtkth_particular 	= "Unknown";
								$mtkth_attlog 		= 0;
							}

							if($mtkth_attlog == 0){
								$timeparticular = "";
							}else if($mtkth_attlog == 1){
								$timeparticular = ', '.$tktr_startTime;
							}else if($mtkth_attlog == 2){
								$timeparticular = ', '.$tktr_startTime.' - '.$tktr_endTime;
							}

							$tktr_createdBy 	= $d_activities['tktr_createdBy'];
							$q_empEmpID = "SELECT * FROM masterfile_employee WHERE EmpID='$tktr_empID'";
							$r_empEmpID = mysqli_query($conhris,$q_empEmpID) or die(mysql_error());
							$d_empEmpID = mysqli_num_rows($r_empEmpID);
							if($d_empEmpID > 0 ){
								while($d_empEmpID = mysqli_fetch_assoc($r_empEmpID)) {

									$getName 	= $d_empEmpID['FName'].' '.$d_empEmpID['LName'];
									if($d_empEmpID['CallSign'] === '*'){
										$CallSign 	= '';
									}else{
										$CallSign 	= ' ('.strtoupper($d_empEmpID['CallSign']).')';
									}

									$src = "http://127.0.0.1/motormate_hrms/".$d_empEmpID['me_imageLink'];
									if (@getimagesize($src)) {
										$imagesourceEmpID = "../../motormate_hrms/".$d_empEmpID['me_imageLink'];
									}else{
										$imagesourceEmpID = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}


							$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$tktr_hrmodifiedBy'";
							$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									$EmpNameHR 	= $d_employee['FName'].' '.$d_employee['LName'];
									$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
									if (@getimagesize($src)) {
										$imagesourceHR = "../../motormate_hrms/".$d_employee['me_imageLink'];
									}else{
										$imagesourceHR = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}else{
								$EmpNameHR 		= "Error";
								$imagesourceHR 	= "../../motormate_hrms/dist/img/temp.png";
							}


							$trapPeriodStartDate 	= date('Y-m-d', strtotime($d_activities['tktr_periodDate']));

							$tktr_approvedRemark 	= $d_activities['tktr_approvedRemark'];
							$tktr_createdAt 		= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tktr_createdAt'])));
							$tktr_approvedAt 		= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['tktr_approvedAt'])));
							$tktr_approvedBy 		= $d_activities['tktr_approvedBy'];
							
							$q_empAprID = "SELECT * FROM masterfile_employee WHERE me_appID='$tktr_approvedBy'";
							$r_empAprID = mysqli_query($conhris,$q_empAprID) or die(mysql_error());
							$d_empAprID = mysqli_num_rows($r_empAprID);
							if($d_empAprID > 0 ){
								while($d_empAprID = mysqli_fetch_assoc($r_empAprID)) {

									$getNameAprID 	= $d_empAprID['FName'].' '.$d_empAprID['LName'];
									if($d_empAprID['CallSign'] === '*'){
										$CallSign 	= '';
									}else{
										$CallSign 	= ' ('.strtoupper($d_empAprID['CallSign']).')';
									}

									$src = "http://127.0.0.1/motormate_hrms/".$d_empAprID['me_imageLink'];
									if (@getimagesize($src)) {
										$imagesourceAprID = "../../motormate_hrms/".$d_empAprID['me_imageLink'];
									}else{
										$imagesourceAprID = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}


							$q_rcancelCount = "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE 
											ntkarca_taID='$tktr_id' and ntkarca_mtkaID='$mtka_id' and ntkarca_confirmBy=0"; 
							$r_rcancelCount = mysqli_query($conhris,$q_rcancelCount) or die(mysql_error());
							$d_rcancelCount = mysqli_fetch_row($r_rcancelCount);
					
							if($tktr_approvedRemark === "cancelled" || $tktr_approvedRemark === "disapproved"){
								$headercolor = "danger";
							}else{
								$headercolor = "success";
							}

							echo '

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$headercolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>Tracking • '.
			                                    	$mtkth_particular.'
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">
			                                    	'.strtoupper(date('Y-M-d h:iA', strtotime($tktr_createdAt))).'
			                                    </p>
			                                </div>
			                            </div>';

			                            echo '
			                            	<p class="text-muted mb-1">Particular: <b class="text-dark">'.
			                            		htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).', '.
			                            		$tktr_periodDate.''.$timeparticular.'</b>
			                            	</p>
			                            ';

			                            // echo '
			                            // 	<div class="d-flex align-items-start">

				                        //         <div class="flex-shrink-0 avatar-xs me-2">
				                        //             <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
				                        //         </div>
			                            // ';
			                                
			                           	echo '<div class="d-flex align-items-start">';

			                           		if($tktr_remark === "cancelled"){

			                                	echo '
				                                	<div class="flex-shrink-0 avatar-xs me-2">
					                                    <img src="'.$imagesourceHR.'" class="rounded-circle header-profile-user" alt="user-pic">
					                                </div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($EmpNameHR)).'</h5>
					                                    	<div class="flex-shrink-0">
			                                    				<div class="hstack gap-3">';
						                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
						                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> HR-'.strtoupper($tktr_remark).'
						                                            </a>
						                                        </div>
						                                    </div>
						                                </div>
					                                </div>

					                                <div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
							                                <div class="flex-grow-1 text-muted">
							                                    <div class="flex-shrink-0">
		                                							<div class="hstack gap-3">
		                                								<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	ucwords($mtka_particular).'*#*#*'.
								                                            	$mtka_id.'*#*#*'.
								                                            	$tkf_id.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                            	PRINT
								                                           	</a>
								                                        </div>
								                                    </div>
								                                </div>
								                            </div>
								                        </div>
								                    </div>

					                            ';

			                                }else if($tktr_remark === "cancelled"){

			                                	echo '
				                                	<div class="flex-shrink-0 avatar-xs me-2">
					                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
					                                </div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
					                                    	<div class="flex-shrink-0">
			                                    				<div class="hstack gap-3">';
						                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
						                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($tktr_remark).'
						                                            </a>
						                                        </div>
						                                    </div>
						                                </div>
					                                </div>

					                                <div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
							                                <div class="flex-grow-1 text-muted">
							                                    <div class="flex-shrink-0">
		                                							<div class="hstack gap-3">
		                                								<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$tktr_id.'*#*#*'.
								                                            	ucwords($mtka_particular).'*#*#*'.
								                                            	$mtka_id.'*#*#*'.
								                                            	$tkf_id.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                            	PRINT
								                                           	</a>
								                                        </div>
								                                    </div>
								                                </div>
								                            </div>
								                        </div>
								                    </div>

					                            ';


			                                }else{

			                                	// echo '
			                                	// 	<div class="flex-grow-1 text-muted">
					                            //         <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
					                            //         if($tktr_approvedRemark === "pending"){
					                            //         	$ta_ARemark = "Waiting for Approval";
					                            //         }else{
					                            //         	$ta_ARemark = $tktr_remark;
					                            //         }
					                            //         echo '<p class="mb-0 text-'.$headercolor.'">'.strtoupper($ta_ARemark).'</p>
					                            //     </div>
					                            // ';

					                            echo '
			                                		<div class="flex-shrink-0 avatar-xs me-2"></div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0"></h5>
					                                    <p class="mb-0 text-'.$headercolor.'"></p>
					                                </div>
					                            ';

				                                if($tktr_approvedRemark != "pending"){

				                                	if($tktr_approvedBy != 0){
				                                		// <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
					                                	echo '
					                                		<div class="flex-shrink-0">
							                                    <div class="hstack gap-1">

							                                    	<div class="chat-user-img flex-shrink-0 me-2">
										                                <div class="avatar-xs">
																            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($getNameAprID)).'">
																                <img src="'.$imagesourceAprID.'" alt="" class="rounded-circle header-profile-user">
																            </div>
										                                </div>
										                            </div>
									                                <div class="flex-grow-1 text-muted">
									                                    
									                                    <div class="flex-shrink-0">
			                                    							<div class="hstack gap-3">';

									                                    if($tktr_approvedRemark === "disapproved"){

										                                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$aprParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="Print*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

										                                }else if($tktr_approvedRemark === "cancelled"){

										                                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.' • '.$aprParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="Print*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

									                                    }else{


										                                    if($trapPeriodStart <= $trapPeriodStartDate){

										                                    	if($d_rcancelCount[0] != 0){

									                                    			echo '
									                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
												                                            <a href="#" class="text-danger" 
												                                            	id="RcancelNotation*#*#*'.
												                                            	$tktr_id.'*#*#*'.
												                                            	strtoupper($tktr_serial).'*#*#*'.
												                                            	$mtka_id.'*#*#*'.
												                                            	$tkf_id.'">
												                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
												                                            	REQUEST FOR CANCELLATION
												                                            </a>
												                                        </div>
												                                    ';

											                                    	$q_empposition 	= "SELECT * FROM employmentposition WHERE epos_compID='$compID' and epos_mposID='$empd_mposID'";
																					$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
																					$d_empposition 	= mysqli_num_rows($r_empposition);
																					if($d_empposition > 0 ){
																						while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
																							$epos_id 			= $d_empposition['epos_id'];
																							$epos_headmposID 	= $d_empposition['epos_headmposID'];
																							$epos_deputymposID 	= $d_empposition['epos_deputymposID'];

																							if($epos_headmposID != 0){

																								$q_mposition = "SELECT * FROM masterfile_position WHERE 
																											mpos_id='$epos_headmposID'";
																								$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																								$d_mposition = mysqli_num_rows($r_mposition);
																								if($d_mposition > 0 ){
																									while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																										$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																									}
																									
																								}else{
																									$mpos_particular = "ERROR";
																								}
																								echo '
																									<div class="vr"></div>
															                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.', Change of Designation Approval">
															                                            <a href="#" class="text-secondary" 
															                                            	id="changeapproval*#*#*'.
															                                            	$tktr_id.'*#*#*'.
															                                            	$epos_headmposID.'*#*#*'.
															                                            	$mtka_id.'*#*#*1">
															                                            	<i class="ri-user-6-line me-1"></i>
															                                           	</a>
															                                        </div>
																								';
																							}

																							if($epos_deputymposID != 0){
																								$q_mposition = "SELECT * FROM masterfile_position WHERE 
																											mpos_id='$epos_deputymposID'";
																								$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																								$d_mposition = mysqli_num_rows($r_mposition);
																								if($d_mposition > 0 ){
																									while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																										$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																									}
																									
																								}else{
																									$mpos_particular = "ERROR";
																								}
																								echo '
																									<div class="vr"></div>
															                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.', Change of Designation Approval">
															                                            <a href="#" class="text-secondary" 
															                                            	id="changeapproval*#*#*'.
															                                            	$tktr_id.'*#*#*'.
															                                            	$epos_deputymposID.'*#*#*'.
															                                            	$mtka_id.'*#*#*2">
															                                            	<i class="ri-user-6-line me-1"></i>
															                                           	</a>
															                                        </div>
																								';
																							}
																				    	}
																					}

												                                        
									                                    		}else{

										                                    		echo '
										                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
											                                            	<a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
												                                            <a href="#" class="text-info" 
												                                            	id="Edit*#*#*'.
												                                            	$tktr_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'*#*#*'.
												                                            	$tkf_id.'">
												                                            	<i class="ri-pencil-line align-bottom me-1"></i>
												                                            </a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
												                                            <a href="#" class="text-info" 
												                                            	id="Print*#*#*'.
												                                            	$tktr_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'*#*#*'.
												                                            	$tkf_id.'">
												                                            	<i class="ri-printer-line align-bottom me-1"></i>
												                                            </a>
												                                        </div>
											                                        ';

											                                    }

										                                    }else{

										                                    	if($trapPeriodStartDate < $idPeriodStart || $trapPeriodStart < $latestDate){

										                                    		echo '
										                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
											                                            	<a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
												                                            <a href="#" class="text-info" 
												                                            id="Print*#*#*'.
												                                            	$tktr_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'*#*#*'.
												                                            	$tkf_id.'">
												                                            	<i class="ri-printer-line align-bottom me-1"></i></a>
												                                        </div>
											                                        ';

										                                    	}else{

										                                    		if($d_rcancelCount[0] != 0){

										                                    			echo '
										                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
													                                            <a href="#" class="text-danger" 
													                                            	id="RcancelNotation*#*#*'.
													                                            	$tktr_id.'*#*#*'.
													                                            	strtoupper($tktr_serial).'*#*#*'.
													                                            	$mtka_id.'*#*#*'.
													                                            	$tkf_id.'">
													                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
													                                            	REQUEST FOR CANCELLATION
													                                            </a>
													                                        </div>
													                                    ';

														                               	$q_empposition 	= "SELECT * FROM employmentposition WHERE epos_compID='$compID' and epos_mposID='$empd_mposID'";
																						$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
																						$d_empposition 	= mysqli_num_rows($r_empposition);
																						if($d_empposition > 0 ){
																							while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
																								$epos_id 			= $d_empposition['epos_id'];
																								$epos_headmposID 	= $d_empposition['epos_headmposID'];
																								$epos_deputymposID 	= $d_empposition['epos_deputymposID'];

																								if($epos_headmposID != 0){

																									$q_mposition = "SELECT * FROM masterfile_position WHERE 
																												mpos_id='$epos_headmposID'";
																									$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																									$d_mposition = mysqli_num_rows($r_mposition);
																									if($d_mposition > 0 ){
																										while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																											$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																										}
																										
																									}else{
																										$mpos_particular = "ERROR";
																									}
																									echo '
																										<div class="vr"></div>
																                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.', Change of Designation Approval">
																                                            <a href="#" class="text-secondary" 
																                                            	id="changeapproval*#*#*'.
																                                            	$tktr_id.'*#*#*'.
																                                            	$epos_headmposID.'*#*#*'.
																                                            	$mtka_id.'*#*#*1">
																                                            	<i class="ri-user-6-line me-1"></i>
																                                           	</a>
																                                        </div>
																									';
																								}

																								if($epos_deputymposID != 0){
																									$q_mposition = "SELECT * FROM masterfile_position WHERE 
																												mpos_id='$epos_deputymposID'";
																									$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																									$d_mposition = mysqli_num_rows($r_mposition);
																									if($d_mposition > 0 ){
																										while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																											$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																										}
																										
																									}else{
																										$mpos_particular = "ERROR";
																									}
																									echo '
																										<div class="vr"></div>
																                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.', Change of Designation Approval">
																                                            <a href="#" class="text-secondary" 
																                                            	id="changeapproval*#*#*'.
																                                            	$tktr_id.'*#*#*'.
																                                            	$epos_deputymposID.'*#*#*'.
																                                            	$mtka_id.'*#*#*2">
																                                            	<i class="ri-user-6-line me-1"></i>
																                                           	</a>
																                                        </div>
																									';
																								}
																					    	}
																						}
													                                        

										                                    		}else{

											                                    		echo '
											                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_approvedAt.'" class="text-center">
												                                            	<a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
													                                            <a href="#" class="text-info" 
													                                            	id="Edit*#*#*'.
													                                            	$tktr_id.'*#*#*'.
													                                            	ucwords($mtka_particular).'*#*#*'.
													                                            	$mtka_id.'*#*#*'.
													                                            	$tkf_id.'">
													                                            	<i class="ri-pencil-line align-bottom me-1"></i>
													                                            </a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
													                                            <a href="#" class="text-info" 
													                                            	id="Print*#*#*'.
													                                            	$tktr_id.'*#*#*'.
													                                            	ucwords($mtka_particular).'*#*#*'.
													                                            	$mtka_id.'*#*#*'.
													                                            	$tkf_id.'">
													                                            	<i class="ri-printer-line align-bottom me-1"></i>
													                                            </a>
													                                        </div>
												                                        ';

												                                    }

										                                    	}

										                                    }

									                                    }
									                                    
									                                	echo '</div>
			                                							</div>
			                                						</div>
							                                    </div>
							                                </div>
							                            ';

					                                }else{

					                                	echo '
					                                		<div class="flex-shrink-0">
							                                    <div class="hstack gap-1">

							                                    	<div class="chat-user-img flex-shrink-0 me-2">
										                                <div class="avatar-xs">
																            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpNameHR.'">
																                <img src="'.$imagesourceHR.'" alt="" class="rounded-circle header-profile-user">
																            </div>
										                                </div>
										                            </div>
									                                <div class="flex-grow-1 text-muted">
									                                    
									                                    <div class="flex-shrink-0">
			                                    							<div class="hstack gap-3">
			                                    								<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tktr_hrRemarks.'" class="text-center">
									                                            	<a href="#" class="text-success" id="notation*#*#*'.$tktr_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($tktr_approvedRemark).'</a>
										                                        </div>
			                                    								<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            id="Print*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i></a>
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
					                            		<div class="flex-shrink-0">
						                                    <div class="hstack gap-3">
						                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
						                                            <a href="#" class="text-danger" 
						                                            	id="cancel*#*#*'.
						                                            	$tktr_id.'*#*#*Tracking • '.$mtkth_particular.' : '.
						                                            	htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES).', '.
						                                            	$tktr_periodDate.''.$timeparticular.'*#*#*'.
						                                            	$mtka_id.'*#*#*'.
					                                            		ucwords($mtka_particular).'">
						                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
						                                            	Self-Cancellation
						                                            </a>
						                                        </div>';

						                                        $q_empposition 	= "SELECT * FROM employmentposition WHERE epos_compID='$compID' and 
						                                        				epos_mposID='$empd_mposID'";
																$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
																$d_empposition 	= mysqli_num_rows($r_empposition);
																if($d_empposition > 0 ){
																	while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
																		$epos_id 			= $d_empposition['epos_id'];
																		$epos_headmposID 	= $d_empposition['epos_headmposID'];
																		$epos_deputymposID 	= $d_empposition['epos_deputymposID'];

																		if($epos_headmposID != 0){

																			$q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities 
																							WHERE ntka_taID='$tktr_id' and ntka_mtkaID='$mtka_id' and 
																							ntka_mposID='$epos_headmposID'"; 
																			$r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
																			$d_notifycount 	= mysqli_fetch_row($r_notifycount);

																			$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_headmposID'";
																			$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																			$d_mposition = mysqli_num_rows($r_mposition);
																			if($d_mposition > 0 ){
																				while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																					$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																				}
																				
																			}else{
																				$mpos_particular = "ERROR";
																			}
																			echo '
																				<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.' *'.$d_notifycount[0].', Change of Designation Approval">
										                                            <a href="#" class="text-secondary" 
										                                            	id="changeapproval*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	$epos_headmposID.'*#*#*'.
										                                            	$mtka_id.'*#*#*1">
										                                            	<i class="ri-user-6-line me-1"></i>
										                                           	</a>
										                                        </div>
																			';

																		}else{

																			echo '
																				<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="New Designation Approval">
										                                            <a href="#" class="text-secondary" 
										                                            	id="changeapproval*#*#*'.
										                                            	$tktr_id.'*#*#*0*#*#*'.
										                                            	$mtka_id.'*#*#*1">
										                                            	<i class="ri-user-add-line me-1"></i>
										                                           	</a>
										                                        </div>
																			';

																		}

																		if($epos_deputymposID != 0){

																			$q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities 
																							WHERE ntka_taID='$tktr_id' and ntka_mtkaID='$mtka_id' and 
																							ntka_mposID='$epos_deputymposID'"; 
																			$r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
																			$d_notifycount 	= mysqli_fetch_row($r_notifycount);

																			$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_deputymposID'";
																			$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																			$d_mposition = mysqli_num_rows($r_mposition);
																			if($d_mposition > 0 ){
																				while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																					$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																				}
																				
																			}else{
																				$mpos_particular = "ERROR";
																			}
																			echo '
																				<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.' *'.$d_notifycount[0].', Change of Designation Approval">
										                                            <a href="#" class="text-secondary" 
										                                            	id="changeapproval*#*#*'.
										                                            	$tktr_id.'*#*#*'.
										                                            	$epos_deputymposID.'*#*#*'.
										                                            	$mtka_id.'*#*#*2">
										                                            	<i class="ri-user-6-line me-1"></i>
										                                           	</a>
										                                        </div>
																			';

																		}else{

																			echo '
																				<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="New Designation Approval">
										                                            <a href="#" class="text-secondary" 
										                                            	id="changeapproval*#*#*'.
										                                            	$tktr_id.'*#*#*0*#*#*'.
										                                            	$mtka_id.'*#*#*2">
										                                            	<i class="ri-user-add-line me-1"></i>
										                                           	</a>
										                                        </div>
																			';
																		}
															    	}
																}
										                                        
						                                    echo '
						                                    </div>
						                                </div>
						                            ';

				                                }

				                            }
				                            	
				                                
			                            echo '</div>

			                        </div>
			                    </li>

							';


						}

					}


				}else{

					// echo $tkf_taID.' '.$mtka_id.' '.$mtka_particular.'<br/>';

					$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$tkf_taID' and ta_mtkaID='$mtka_id' 
									order by ta_periodStart desc, ta_createdAt desc";
					$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
					$d_activities 	= mysqli_num_rows($r_activities);
					if($d_activities > 0 ){
						while($d_activities = mysqli_fetch_assoc($r_activities)) {

							$counter 		= $counter + 1;
							$idEmpID 		= $d_activities['ta_empID'];
							$ta_id 			= $d_activities['ta_id'];
							$ta_mtkrID 		= $d_activities['ta_mtkrID'];
							$ta_remark 		= $d_activities['ta_remark'];
							$ta_mtkrID 		= $d_activities['ta_mtkrID'];
							$hr_remark 		= $d_activities['hr_remark'];
							$ta_serial 		= $d_activities['ta_serial'];
							$ta_mtkaID 		= $d_activities['ta_mtkaID'];
							$position 		= "unknown";
							$ta_approvedBy 	= $d_activities['ta_approvedBy'];
							$hr_postingBy 	= $d_activities['hr_postingBy'];
							$hr_particular 	= htmlspecialchars_decode($d_activities['hr_particular'], ENT_QUOTES);

							$ta_approvedRemark 		= $d_activities['ta_approvedRemark'];
							$ta_approvedParticular 	= $d_activities['ta_approvedParticular'];
							$ta_approvedAt 	= strtoupper(date("Y-M-d h:iA", strtotime($d_activities['ta_approvedAt'])));


							$q_actremark 	= "SELECT * FROM masterfile_timekeepingremarks WHERE mtkr_id='$ta_mtkrID'";
							$r_actremark 	= mysqli_query($conhris,$q_actremark) or die(mysql_error());
							$d_actremark 	= mysqli_num_rows($r_actremark);
							if($d_actremark > 0 ){
								while($d_actremark = mysqli_fetch_assoc($r_actremark)) {
									$mtkr_particular = $d_actremark['mtkr_particular'];
								}
							}else{
								$mtkr_particular = "System Generated";
							}

							$q_empEmpID = "SELECT * FROM masterfile_employee WHERE EmpID='$idEmpID'";
							$r_empEmpID = mysqli_query($conhris,$q_empEmpID) or die(mysql_error());
							$d_empEmpID = mysqli_num_rows($r_empEmpID);
							if($d_empEmpID > 0 ){
								while($d_empEmpID = mysqli_fetch_assoc($r_empEmpID)) {

									$getName 	= $d_empEmpID['FName'].' '.$d_empEmpID['LName'];
									if($d_empEmpID['CallSign'] === '*'){
										$CallSign 	= '';
									}else{
										$CallSign 	= ' ('.strtoupper($d_empEmpID['CallSign']).')';
									}

									$src = "http://127.0.0.1/motormate_hrms/".$d_empEmpID['me_imageLink'];
									if (@getimagesize($src)) {
										$imagesourceEmpID = "../../motormate_hrms/".$d_empEmpID['me_imageLink'];
									}else{
										$imagesourceEmpID = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}

							if($d_activities['ta_periodDays'] == 0.5){
								$numofdays = "Half Day";
							}else{
								$numofdays = $d_activities['ta_periodDays'].' Days';
							}

							if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){

			                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['ta_periodStart'])))
			                					.' ('.$numofdays.')';

			                }else{

			                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['ta_periodStart'])))
			                					.' • '.strtoupper(date("YMd", strtotime($d_activities['ta_periodEnd'])))
			                					.' ('.$numofdays.')';
			                }

			                // $trapPeriodStartDate 	= date('Y-m-d', strtotime($d_activities['ta_periodStart']));
			                $trapPeriodStartDate 	= date('Y-m-d', strtotime($d_activities['ta_periodEnd']));

			                $q_empAprID = "SELECT * FROM masterfile_employee WHERE me_appID='$ta_approvedBy'";
							$r_empAprID = mysqli_query($conhris,$q_empAprID) or die(mysql_error());
							$d_empAprID = mysqli_num_rows($r_empAprID);
							if($d_empAprID > 0 ){
								while($d_empAprID = mysqli_fetch_assoc($r_empAprID)) {

									$getNameAprID 	= $d_empAprID['FName'].' '.$d_empAprID['LName'];
									if($d_empAprID['CallSign'] === '*'){
										$CallSign 	= '';
									}else{
										$CallSign 	= ' ('.strtoupper($d_empAprID['CallSign']).')';
									}

									$src = "http://127.0.0.1/motormate_hrms/".$d_empAprID['me_imageLink'];
									if (@getimagesize($src)) {
										$imagesourceAprID = "../../motormate_hrms/".$d_empAprID['me_imageLink'];
									}else{
										$imagesourceAprID = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}

							$q_rcancelCount = "SELECT COUNT(*) FROM notification_timekeepingactivitiesrcancellation WHERE 
											ntkarca_taID='$ta_id' and ntkarca_mtkaID='$mtka_id' and ntkarca_confirmBy=0"; 
							$r_rcancelCount = mysqli_query($conhris,$q_rcancelCount) or die(mysql_error());
							$d_rcancelCount = mysqli_fetch_row($r_rcancelCount);

							echo '

								<li class="list-group-item border-top border-dashed">
			                        <div>
			                            <div class="d-flex align-items-start">
			                                <div class="flex-grow-1">
			                                    <div class="badge bg-'.$headercolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i>'.
			                                    	ucwords($mtka_particular).'
			                                    </div>
			                                </div>
			                                <div class="flex-shrink-0">
			                                    <p class="text-muted fs-sm">'.
			                                    	strtoupper(date('Y-M-d h:iA', strtotime($d_activities['ta_createdAt']))).'
			                                    </p>
			                                </div>
			                            </div>';

			                            echo '<p class="text-muted mb-2">'.htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES).', '.$idPeriodDate.'</p>';

			                            $q_notification = "SELECT * FROM notification_timekeepingactivitiesrcancellation WHERE 
			                            				ntkarca_taID='$ta_id' and ntkarca_mtkaID='$mtka_id' limit 0,1";
										$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
										$d_notification = mysqli_num_rows($r_notification);
										if($d_notification > 0 ){
											while($d_notification = mysqli_fetch_assoc($r_notification)) {

												$ntkarca_mtkaID 	= $d_notification['ntkarca_mtkaID'];
												$ntkarca_particular = htmlspecialchars_decode($d_notification['ntkarca_particular'], ENT_QUOTES);
												$ntkarca_createdAt 	= strtoupper(date('Y-M-d h:iA', strtotime($d_notification['ntkarca_createdAt'])));
												// if($d_rcancelCount[0] == 0){
												// 	echo '<p class="text-danger mb-3">Reason : '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'<br/>Notation : Waiting for Approval</p>';
												// }else{

													echo '<p class="text-danger mb-2">Reason : '.$ntkarca_particular.',<br/>Requested Date : '.$ntkarca_createdAt.'</p>';


													$q_notificationEmployee = "SELECT * FROM notification_timekeepingactivitiesemployee WHERE 
						                            						ntkae_empID='$EmpID' and ntkae_taID='$ta_id' and ntkae_mtkaID='$mtka_id' 
						                            						and ntkae_notation='RCancel'";
													$r_notificationEmployee = mysqli_query($conhris,$q_notificationEmployee) or die(mysql_error());
													$d_notificationEmployee = mysqli_num_rows($r_notificationEmployee);
													if($d_notificationEmployee > 0 ){
														while($d_notificationEmployee = mysqli_fetch_assoc($r_notificationEmployee)) {
															$ntkae_createdAt = strtoupper(date('Y-M-d h:iA', strtotime($d_notificationEmployee['ntkae_createdAt'])));
															$ntkae_particular = htmlspecialchars_decode($d_notificationEmployee['ntkae_particular'], ENT_QUOTES).', Last '.$ntkae_createdAt;
															echo '<p class="text-success mb-2">Notation : '.$ntkae_particular.'</p>';

														}
													}else{


														echo '<p class="text-info mb-2">Notation : Waiting for Approval</p>';
													}

												// }

											}
										}

			                            echo '<div class="d-flex align-items-start">';
			                                
			                                
			                                if($ta_remark === "cancelled"){

			                                	echo '
			                                		<div class="flex-shrink-0 avatar-xs me-2">
					                                    <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
					                                </div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>
					                                    	<div class="flex-shrink-0">
			                                    				<div class="hstack gap-3">';
						                                    echo '<div data-bs-toggle="tooltip" data-bs-placement="top">
						                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> SELF-'.strtoupper($ta_remark).'
						                                            </a>
						                                        </div>
						                                    </div>
						                                </div>
					                                </div>

					                                <div class="flex-shrink-0">
					                                    <div class="hstack gap-1">
							                                <div class="flex-grow-1 text-muted">
							                                    <div class="flex-shrink-0">
		                                							<div class="hstack gap-3">
		                                								<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
								                                            <a href="#" class="text-info" 
								                                            	id="Print*#*#*'.
								                                            	$ta_id.'*#*#*'.
								                                            	ucwords($mtka_particular).'*#*#*'.
								                                            	$mtka_id.'*#*#*'.
								                                            	$tkf_id.'">
								                                            	<i class="ri-printer-line align-bottom me-1"></i>
								                                            	PRINT
								                                           	</a>
								                                        </div>
								                                    </div>
								                                </div>
								                            </div>
								                        </div>
								                    </div>

					                            ';

			                                }else{

			                                	// echo '

			                                	// 	<div class="flex-shrink-0 avatar-xs me-2">
					                            //         <img src="'.$imagesourceEmpID.'" class="rounded-circle header-profile-user" alt="user-pic">
					                            //     </div>
			                                	// 	<div class="flex-grow-1 text-muted">
					                            //         <h5 class="fs-md mb-0">'.ucwords(strtolower($getName)).'</h5>';
					                            //         if($ta_approvedRemark === "pending"){
					                            //         	$ta_ARemark = "Waiting for Approval";
					                            //         }else{
					                            //         	$ta_ARemark = $ta_remark;
					                            //         }
					                            //         echo '<p class="mb-0 text-'.$headercolor.'">'.strtoupper($ta_ARemark).'</p>
					                            //     </div>
					                            // ';

					                            echo '

			                                		<div class="flex-shrink-0 avatar-xs me-2"></div>
			                                		<div class="flex-grow-1 text-muted">
					                                    <h5 class="fs-md mb-0"></h5>
					                                    <p class="mb-0 text-'.$headercolor.'"></p>
					                                </div>
					                            ';

				                                if($ta_approvedRemark != "pending"){
				                                	// <h5 class="fs-md mb-0">'.ucwords(strtolower($getNameAprID)).'</h5>
				                                	if($ta_approvedBy != 0){

					                                	echo '
					                                		<div class="flex-shrink-0">
							                                    <div class="hstack gap-1">
									                                <div class="chat-user-img flex-shrink-0 me-2">
										                                <div class="avatar-xs">
																            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($getNameAprID)).'">
																                <img src="'.$imagesourceAprID.'" alt="" class="rounded-circle header-profile-user">
																            </div>
										                                </div>
										                            </div>
									                                <div class="flex-grow-1 text-muted">
									                                    
									                                    <div class="flex-shrink-0">
			                                    							<div class="hstack gap-3">';

									                                    if($ta_approvedRemark === "disapproved"){
													                        
														                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-thumb-down-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="Print*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

										                                }else if($ta_approvedRemark === "cancelled"){
													                        
														                    echo '

														                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.' • '.$ta_approvedParticular.'" class="text-center">
										                                            <a href="#" class="text-danger"><i class="ri-delete-bin-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'
										                                            </a>
										                                        </div>
										                                        <div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            	id="Print*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	ucwords($mtka_particular).'*#*#*'.
										                                            	$mtka_id.'*#*#*'.
										                                            	$tkf_id.'">
										                                            	<i class="ri-printer-line align-bottom me-1"></i>
										                                           	</a>
										                                        </div>

										                                    ';

									                                    }else{

									                                    	
									                                    	if($trapPeriodStart <= $trapPeriodStartDate){

									                                    		if($d_rcancelCount[0] != 0){

									                                    			echo '
									                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
												                                            <a href="#" class="text-danger" 
												                                            	id="RcancelNotation*#*#*'.
												                                            	$ta_id.'*#*#*'.
												                                            	strtoupper($ta_serial).'*#*#*'.
												                                            	$mtka_id.'*#*#*'.
												                                            	$tkf_id.'">
												                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
												                                            	REQUEST FOR CANCELLATION
												                                            </a>
												                                        </div>
												                                    ';

													                               	$q_empposition 	= "SELECT * FROM employmentposition WHERE epos_compID='$compID' and epos_mposID='$empd_mposID'";
																					$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
																					$d_empposition 	= mysqli_num_rows($r_empposition);
																					if($d_empposition > 0 ){
																						while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
																							$epos_id 			= $d_empposition['epos_id'];
																							$epos_headmposID 	= $d_empposition['epos_headmposID'];
																							$epos_deputymposID 	= $d_empposition['epos_deputymposID'];

																							if($epos_headmposID != 0){

																								$q_mposition = "SELECT * FROM masterfile_position WHERE 
																											mpos_id='$epos_headmposID'";
																								$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																								$d_mposition = mysqli_num_rows($r_mposition);
																								if($d_mposition > 0 ){
																									while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																										$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																									}
																									
																								}else{
																									$mpos_particular = "ERROR";
																								}
																								echo '
																									<div class="vr"></div>
															                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.', Change of Designation Approval">
															                                            <a href="#" class="text-secondary" 
															                                            	id="changeapproval*#*#*'.
															                                            	$ta_id.'*#*#*'.
															                                            	$epos_headmposID.'*#*#*'.
															                                            	$mtka_id.'*#*#*1">
															                                            	<i class="ri-user-6-line me-1"></i>
															                                           	</a>
															                                        </div>
																								';
																							}

																							if($epos_deputymposID != 0){
																								$q_mposition = "SELECT * FROM masterfile_position WHERE 
																											mpos_id='$epos_deputymposID'";
																								$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																								$d_mposition = mysqli_num_rows($r_mposition);
																								if($d_mposition > 0 ){
																									while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																										$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																									}
																									
																								}else{
																									$mpos_particular = "ERROR";
																								}
																								echo '
																									<div class="vr"></div>
															                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.', Change of Designation Approval">
															                                            <a href="#" class="text-secondary" 
															                                            	id="changeapproval*#*#*'.
															                                            	$ta_id.'*#*#*'.
															                                            	$epos_deputymposID.'*#*#*'.
															                                            	$mtka_id.'*#*#*2">
															                                            	<i class="ri-user-6-line me-1"></i>
															                                           	</a>
															                                        </div>
																								';
																							}
																				    	}
																					}
												                                        

									                                    		}else{

										                                    		echo '
										                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
											                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'</a>
												                                        </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
												                                        	<a href="#" class="text-info" 
													                                            id="Edit*#*#*'.
													                                            $ta_id.'*#*#*'.
													                                            ucwords($mtka_particular).'*#*#*'.
													                                            $mtka_id.'*#*#*'.
													                                            $tkf_id.'">
													                                            <i class="ri-pencil-line align-bottom me-1"></i>
													                                        </a>
													                                    </div>
												                                        <div class="vr"></div>
												                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
												                                            <a href="#" class="text-info" 
												                                            	id="Print*#*#*'.
												                                            	$ta_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'*#*#*'.
												                                            	$tkf_id.'">
												                                            	<i class="ri-printer-line align-bottom me-1"></i>
												                                            </a>
												                                        </div>
											                                        ';

											                                    }

									                                    	}else{

									                                    		if($trapPeriodStartDate < $idPeriodStart || $trapPeriodStart < $latestDate){

									                                    			echo '
										                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
											                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'
											                                            	</a>
												                                        </div>
												                                        <div class="vr"></div>';

												                                    if($hris_category === "superadministrator" || $hris_category === "hrtimekeeping"){

									                                    				echo '

									                                    					<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
													                                        	<a href="#" class="text-info" 
														                                            id="Edit*#*#*'.
														                                            $ta_id.'*#*#*'.
														                                            ucwords($mtka_particular).'*#*#*'.
														                                            $mtka_id.'*#*#*'.
														                                            $tkf_id.'">
														                                            <i class="ri-pencil-line align-bottom me-1"></i>
														                                        </a>
														                                    </div>
													                                        <div class="vr"></div>
									                                    				';

									                                    			}

												                                    echo '
												                                    	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
												                                            <a href="#" class="text-info" 
												                                            	id="Print*#*#*'.
												                                            	$ta_id.'*#*#*'.
												                                            	ucwords($mtka_particular).'*#*#*'.
												                                            	$mtka_id.'*#*#*'.
												                                            	$tkf_id.'">
												                                            	<i class="ri-printer-line align-bottom me-1"></i>
												                                           	</a>
												                                        </div>
											                                        ';

									                                    		}else{


								                                    				if($d_rcancelCount[0] != 0){

										                                    			echo '
										                                    				<div data-bs-toggle="tooltip" data-bs-placement="top" title="Waiting for Approval">
													                                            <a href="#" class="text-danger" 
													                                            	id="RcancelNotation*#*#*'.
													                                            	$ta_id.'*#*#*'.
													                                            	strtoupper($ta_serial).'*#*#*'.
													                                            	$mtka_id.'*#*#*'.
													                                            	$tkf_id.'">
													                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
													                                            	REQUEST FOR CANCELLATION
													                                            </a>
													                                        </div>
													                                    ';

													                                    $q_empposition 	= "SELECT * FROM employmentposition WHERE epos_compID='$compID' and epos_mposID='$empd_mposID'";
																						$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
																						$d_empposition 	= mysqli_num_rows($r_empposition);
																						if($d_empposition > 0 ){
																							while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
																								$epos_id 			= $d_empposition['epos_id'];
																								$epos_headmposID 	= $d_empposition['epos_headmposID'];
																								$epos_deputymposID 	= $d_empposition['epos_deputymposID'];

																								if($epos_headmposID != 0){

																									$q_mposition = "SELECT * FROM masterfile_position WHERE 
																												mpos_id='$epos_headmposID'";
																									$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																									$d_mposition = mysqli_num_rows($r_mposition);
																									if($d_mposition > 0 ){
																										while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																											$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																										}
																										
																									}else{
																										$mpos_particular = "ERROR";
																									}
																									echo '
																										<div class="vr"></div>
																                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.', Change of Designation Approval">
																                                            <a href="#" class="text-secondary" 
																                                            	id="changeapproval*#*#*'.
																                                            	$ta_id.'*#*#*'.
																                                            	$epos_headmposID.'*#*#*'.
																                                            	$mtka_id.'*#*#*1">
																                                            	<i class="ri-user-6-line me-1"></i>
																                                           	</a>
																                                        </div>
																									';
																								}

																								if($epos_deputymposID != 0){
																									$q_mposition = "SELECT * FROM masterfile_position WHERE 
																												mpos_id='$epos_deputymposID'";
																									$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																									$d_mposition = mysqli_num_rows($r_mposition);
																									if($d_mposition > 0 ){
																										while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																											$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																										}
																										
																									}else{
																										$mpos_particular = "ERROR";
																									}
																									echo '
																										<div class="vr"></div>
																                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.', Change of Designation Approval">
																                                            <a href="#" class="text-secondary" 
																                                            	id="changeapproval*#*#*'.
																                                            	$ta_id.'*#*#*'.
																                                            	$epos_deputymposID.'*#*#*'.
																                                            	$mtka_id.'*#*#*2">
																                                            	<i class="ri-user-6-line me-1"></i>
																                                           	</a>
																                                        </div>
																									';
																								}
																					    	}
																						}
													                                        

										                                    		}else{

											                                    		echo '
											                                    			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$ta_approvedAt.'" class="text-center">
												                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'</a>
													                                        </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
													                                        	<a href="#" class="text-info" 
														                                            id="Edit*#*#*'.
														                                            $ta_id.'*#*#*'.
														                                            ucwords($mtka_particular).'*#*#*'.
														                                            $mtka_id.'*#*#*'.
														                                            $tkf_id.'">
														                                            <i class="ri-pencil-line align-bottom me-1"></i>
														                                        </a>
														                                    </div>
													                                        <div class="vr"></div>
													                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
													                                            <a href="#" class="text-info" 
													                                            	id="Print*#*#*'.
													                                            	$ta_id.'*#*#*'.
													                                            	ucwords($mtka_particular).'*#*#*'.
													                                            	$mtka_id.'*#*#*'.
													                                            	$tkf_id.'">
													                                            	<i class="ri-printer-line align-bottom me-1"></i>
													                                            </a>
													                                        </div>
												                                        ';

												                                    }
										                                    			

									                                    		}

									                                    	}


									                                    }
									                                    
									                                	echo '</div>
			                                							</div>
			                                						</div>
							                                    </div>
							                                </div>
							                            ';

							                        }else{

					                                	$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$hr_postingBy'";
														$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
														$d_employee = mysqli_num_rows($r_employee);
														if($d_employee > 0 ){
															while($d_employee = mysqli_fetch_assoc($r_employee)) {

																$EmpNameHR 	= $d_employee['FName'].' '.$d_employee['LName'];
																$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
																if (@getimagesize($src)) {
																	$imagesourceHR = "../../motormate_hrms/".$d_employee['me_imageLink'];
																}else{
																	$imagesourceHR = "../../motormate_hrms/dist/img/temp.png";
																}

															}
														}else{
															$EmpNameHR 		= "Error";
															$imagesourceHR 	= "../../motormate_hrms/dist/img/temp.png";
														}

					                                	echo '
					                                		<div class="flex-shrink-0">
							                                    <div class="hstack gap-1">

							                                    	<div class="chat-user-img flex-shrink-0 me-2">
										                                <div class="avatar-xs">
																            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpNameHR.'">
																                <img src="'.$imagesourceHR.'" alt="" class="rounded-circle header-profile-user">
																            </div>
										                                </div>
										                            </div>
									                                <div class="flex-grow-1 text-muted">
									                                    
									                                    <div class="flex-shrink-0">
			                                    							<div class="hstack gap-3">
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$hr_particular.'" class="text-center">
									                                            	<a href="#" class="text-success" id="notation*#*#*'.$ta_id.'"><i class="ri-thumb-up-line align-bottom me-1"></i> '.strtoupper($ta_approvedRemark).'</a>
										                                        </div>
			                                    								<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print '.ucwords($mtka_particular).'">
										                                            <a href="#" class="text-info" 
										                                            id="Print*#*#*'.
									                                            	$ta_id.'*#*#*'.
									                                            	ucwords($mtka_particular).'*#*#*'.
									                                            	$mtka_id.'*#*#*'.
									                                            	$tkf_id.'">
									                                            	<i class="ri-printer-line align-bottom me-1"></i></a>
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
					                            		<div class="flex-shrink-0">
						                                    <div class="hstack gap-3">
						                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
						                                            <a href="#" class="text-danger" 
						                                            	id="cancel*#*#*'.
						                                            	$ta_id.'*#*#*'.
			                                    						ucwords($mtka_particular).', '.
			                                    						htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES).', '.$idPeriodDate.'*#*#*'.
						                                            	$mtka_id.'*#*#*'.
					                                            		ucwords($mtka_particular).'">
						                                            	<i class="ri-delete-bin-line align-bottom me-1"></i> 
						                                            	Self-Cancellation
						                                            </a>
						                                        </div>';

						                                        $q_empposition 	= "SELECT * FROM employmentposition WHERE epos_compID='$compID' and 
						                                        				epos_mposID='$empd_mposID'";
																$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
																$d_empposition 	= mysqli_num_rows($r_empposition);
																if($d_empposition > 0 ){
																	while($d_empposition = mysqli_fetch_assoc($r_empposition)) {
																		$epos_id 			= $d_empposition['epos_id'];
																		$epos_headmposID 	= $d_empposition['epos_headmposID'];
																		$epos_deputymposID 	= $d_empposition['epos_deputymposID'];

																		if($epos_headmposID != 0){

																			$q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities 
																							WHERE ntka_taID='$ta_id' and ntka_mtkaID='$mtka_id' and 
																							ntka_mposID='$epos_headmposID'"; 
																			$r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
																			$d_notifycount 	= mysqli_fetch_row($r_notifycount);

																			$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_headmposID'";
																			$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																			$d_mposition = mysqli_num_rows($r_mposition);
																			if($d_mposition > 0 ){
																				while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																					$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																				}
																				
																			}else{
																				$mpos_particular = "ERROR";
																			}

																			echo '
																				<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.' *'.$d_notifycount[0].', Change of Designation Approval">
										                                            <a href="#" class="text-secondary" 
										                                            	id="changeapproval*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	$epos_headmposID.'*#*#*'.
										                                            	$mtka_id.'*#*#*1">
										                                            	<i class="ri-user-6-line me-1"></i>
										                                           	</a>
										                                        </div>
																			';

																		}else{

																			echo '
																				<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="New Designation Approval">
										                                            <a href="#" class="text-secondary" 
										                                            	id="changeapproval*#*#*'.
										                                            	$ta_id.'*#*#*0*#*#*'.
										                                            	$mtka_id.'*#*#*1">
										                                            	<i class="ri-user-add-line me-1"></i>
										                                           	</a>
										                                        </div>
																			';

																		}

																		if($epos_deputymposID != 0){

																			$q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities 
																							WHERE ntka_taID='$ta_id' and ntka_mtkaID='$mtka_id' and 
																							ntka_mposID='$epos_deputymposID'"; 
																			$r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
																			$d_notifycount 	= mysqli_fetch_row($r_notifycount);

																			$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$epos_deputymposID'";
																			$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
																			$d_mposition = mysqli_num_rows($r_mposition);
																			if($d_mposition > 0 ){
																				while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
																					$mpos_particular = htmlspecialchars_decode($d_mposition['mpos_particular'], ENT_QUOTES);
																				}
																				
																			}else{
																				$mpos_particular = "ERROR";
																			}
																			echo '
																				<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpos_particular.' *'.$d_notifycount[0].', Change of Designation Approval">
										                                            <a href="#" class="text-secondary" 
										                                            	id="changeapproval*#*#*'.
										                                            	$ta_id.'*#*#*'.
										                                            	$epos_deputymposID.'*#*#*'.
										                                            	$mtka_id.'*#*#*2">
										                                            	<i class="ri-user-6-line me-1"></i>
										                                           	</a>
										                                        </div>
																			';
																		}else{

																			echo '
																				<div class="vr"></div>
										                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="New Designation Approval">
										                                            <a href="#" class="text-secondary" 
										                                            	id="changeapproval*#*#*'.
										                                            	$ta_id.'*#*#*0*#*#*'.
										                                            	$mtka_id.'*#*#*2">
										                                            	<i class="ri-user-add-line me-1"></i>
										                                           	</a>
										                                        </div>
																			';

																		}
															    	}

																}else{

																	echo '
																		<div class="vr"></div>
								                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="New Designation Approval">
								                                            <a href="#" class="text-secondary" 
								                                            	id="newapproval*#*#*'.
								                                            	$ta_id.'*#*#*0*#*#*'.
								                                            	$mtka_id.'*#*#*1">
								                                            	<i class="ri-user-add-line me-1"></i>
								                                           	</a>
								                                        </div>
																	';

																}
										                                        
						                                    echo '
						                                    </div>
						                                </div>
						                            ';

				                                }

				                            }
				                            	
				                                
			                            echo '</div>

			                        </div>
			                    </li>

							';

						}

					}



				}


			}


		}else{

			echo '
				<li class="list-group-item border-top border-dashed">
                    <div>
						<div class="card rounded-0 border-0 shadow-none mb-0">
		                    <div class="card-body">
			                    <div class="text-center py-5">
			                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
			                        <h5 class="mt-2">" Hooray! No Activity Found "</h5>
			                        <p class="text-muted mb-0">We did not find any Employee Activities.</p>
			                    </div>
				            </div>
				        </div>
				    </div>
                </li>

			';

		}


	}


	if($master_key === 'get_hiredYear'){

		$EmpID 		= $_POST["EmpID"];
		$me_appID 	= $_POST["me_appID"];

		$q_empStatusStart 	= "SELECT * FROM employmentstatus WHERE emps_appID='$me_appID' and emps_mesID='1' 
							order by emps_periodDate desc limit 0,1";
		$r_empStatusStart 	= mysqli_query($conhris,$q_empStatusStart) or die(mysql_error());
		$d_empStatusStart 	= mysqli_num_rows($r_empStatusStart);
		if($d_empStatusStart > 0 ){
			while($d_empStatusStart = mysqli_fetch_assoc($r_empStatusStart)) {

				$emps_periodStart 	= date('Y', strtotime($d_empStatusStart['emps_periodDate']));

			}
		}

		$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$me_appID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$me_empsID 	= $d_employee['me_empsID'];

				$q_empStatus 	= "SELECT * FROM employmentstatus WHERE emps_id='$me_empsID'";
				$r_empStatus 	= mysqli_query($conhris,$q_empStatus) or die(mysql_error());
				$d_empStatus 	= mysqli_num_rows($r_empStatus);
				if($d_empStatus > 0 ){
					while($d_empStatus = mysqli_fetch_assoc($r_empStatus)) {

						$emps_mesID 		= $d_empStatus['emps_mesID'];
						if($emps_mesID == 1){
							// $emps_periodEnd 	= date('Y');
							$todaysDate 	= date('Y-m-d');
							$lastyerenddate = date('Y-m-d', strtotime(date('Y').'-12-25'));
							if($todaysDate >= $lastyerenddate){
								$emps_periodEnd = date('Y', strtotime("+1 months", strtotime($lastyerenddate)));
							}else{
								$emps_periodEnd = date('Y');
							}
							
						}else{
							$emps_periodEnd 	= date('Y', strtotime($d_empStatus['emps_periodDate']));
						}
						
					}
				}else{

					$emps_mesID 		= 0;
					$emps_periodEnd 	= date('Y');

				}

			}
		}

		for($spanyears=$emps_periodEnd; $spanyears>=$emps_periodStart; $spanyears--){

			echo '<option id="'.$spanyears.'">'.$spanyears.'</option>';

		}

	}

	if($master_key === 'idActivitiesDropDown'){

		$me_gender 		= $_POST['me_gender'];
		$getCivilStatus = $_POST['getCivilStatus'];
		$idRemaining	= $_POST['idRemainingActivities'];
		$idBirthday		= $_POST['idRemainingBirthday'];
		$idAnniversary	= $_POST['idRemainingAnniversary'];
	
		// echo '<option id="all*+*+*0*+*+*all">Select Activities</option>';
		// if($me_gender === "Female"){

		// 	$mtka_privileges = "hriswomen";

		// }else if($me_gender === "Male" && $getCivilStatus === "Married"){

		// 	$mtka_privileges = "hrismenmarried";

		// }else{

		// 	$mtka_privileges = "hrisall";

		// }

		if($me_gender === "Female"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hriswomen') and 
									mtka_status='active' and mtka_id NOT IN (10,20,21,22)";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {

					$mtka_id 		= $d_timekeepingActivities['mtka_id'];
					$mtka_code 		= $d_timekeepingActivities['mtka_code'];
					$mtka_type 		= $d_timekeepingActivities['mtka_type'];
					$mtka_particular = $d_timekeepingActivities['mtka_particular'];

					if($d_timekeepingActivities['mtka_privileges'] === "hrisall"){

						if($idRemaining < 0 && $mtka_code === "sick" || 
							$idRemaining < 0 && $mtka_code === "vacation" || 
							$idRemaining < 0 && $mtka_code === "leavecredit" || 
							$idRemaining < 0 && $mtka_code === "emergency"){

						}else if($unused_soloparent < 0 && $mtka_code === "spl"){

						}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
							$idAnniversary === "1.0" && $mtka_code === "anniversary"){

						}else{
							echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';
						}
							
					}else if($d_timekeepingActivities['mtka_privileges'] === "hriswomen"){

						echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';

					}

				}
			}

		}else if($me_gender === "Male" && $getCivilStatus === "Married"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall','hrismenmarried') 
									and mtka_status='active' and mtka_id NOT IN (10,20,21,22)";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					
					$mtka_id 		= $d_timekeepingActivities['mtka_id'];
					$mtka_code 		= $d_timekeepingActivities['mtka_code'];
					$mtka_type 		= $d_timekeepingActivities['mtka_type'];
					$mtka_particular = $d_timekeepingActivities['mtka_particular'];

					if($d_timekeepingActivities['mtka_privileges'] === "hrisall"){

						if($idRemaining < 0 && $mtka_code === "sick" || 
							$idRemaining < 0 && $mtka_code === "vacation" || 
							$idRemaining < 0 && $mtka_code === "leavecredit" || 
							$idRemaining < 0 && $mtka_code === "emergency"){

						}else if($unused_soloparent < 0 && $mtka_code === "spl"){

						}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
							$idAnniversary === "1.0" && $mtka_code === "anniversary"){

						}else{
							echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';
						}
							
					}else if($d_timekeepingActivities['mtka_privileges'] === "hrismenmarried"){

						echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';

					}
				}
			}

		}else if($me_gender === "Male" || $me_gender === "LGBT"){

			$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_gender IN ('hrisall') and 
									mtka_status='active' and mtka_id NOT IN (10,20,21,22)";
			$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
			$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
			if($d_timekeepingActivities > 0 ){
				while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
					
					
					$mtka_id 		= $d_timekeepingActivities['mtka_id'];
					$mtka_code 		= $d_timekeepingActivities['mtka_code'];
					$mtka_type 		= $d_timekeepingActivities['mtka_type'];
					$mtka_particular = $d_timekeepingActivities['mtka_particular'];

					if($d_timekeepingActivities['mtka_privileges'] === "hrisall"){

						if($idRemaining < 0 && $mtka_code === "sick" || 
							$idRemaining < 0 && $mtka_code === "vacation" || 
							$idRemaining < 0 && $mtka_code === "leavecredit" || 
							$idRemaining < 0 && $mtka_code === "emergency"){

						}else if($unused_soloparent < 0 && $mtka_code === "spl"){

						}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
							$idAnniversary === "1.0" && $mtka_code === "anniversary"){

						}else{
							echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';
						}

					}

				}
			}

		}
		
		// $q_activities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_status='active' 
		// 				order by mtka_particular asc";
		// $r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		// $d_activities 	= mysqli_num_rows($r_activities);
		// if($d_activities > 0 ){
		// 	while($d_activities = mysqli_fetch_assoc($r_activities)) {

		// 		$mtka_id 		= $d_activities['mtka_id'];
		// 		$mtka_code 		= $d_activities['mtka_code'];
		// 		$mtka_type 		= $d_activities['mtka_type'];
		// 		$mtka_particular = $d_activities['mtka_particular'];

		// 		if($d_activities['mtka_privileges'] === "hrisall"){

		// 			if($idRemaining === "0.0" && $mtka_code === "sick" || 
		// 				$idRemaining === "0.0" && $mtka_code === "vacation"){

		// 			}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
		// 				$idAnniversary === "1.0" && $mtka_code === "anniversary"){

		// 			}else{
		// 				echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">
		// 					'.$mtka_particular.'</option>';
		// 			}
						
		// 		}else if($d_activities['mtka_privileges'] === $mtka_privileges){

		// 			echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">
		// 					'.$mtka_particular.'</option>';

		// 		}

		// 	}
		// }

		// if($hris_category === "employee" 
		// 	|| $hris_category === "hrtimekeeping" 
		// 		|| $hris_category === "hrstaff"){

			

		// // }else if($hris_category === "superadministrator"){

		// // 	$q_activities 	= "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_status='active' 
		// // 					order by mtka_particular asc";
		// // 	$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		// // 	$d_activities 	= mysqli_num_rows($r_activities);
		// // 	if($d_activities > 0 ){
		// // 		while($d_activities = mysqli_fetch_assoc($r_activities)) {

		// // 			$mtka_id 		= $d_activities['mtka_id'];
		// // 			$mtka_code 		= $d_activities['mtka_code'];
		// // 			$mtka_particular = $d_activities['mtka_particular'];
		// // 			$mtka_type 	= $d_activities['mtka_type'];
					
		// // 			if($idRemaining === "0.0" && $mtka_code === "sick" || 
		// // 				$idRemaining === "0.0" && $mtka_code === "vacation"){

		// // 			}else if($idBirthday === "1.0" && $mtka_code === "birthday" || 
		// // 				$idAnniversary === "1.0" && $mtka_code === "anniversary"){

		// // 			}else{
		// // 				echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">
		// // 					'.$mtka_particular.'</option>';
		// // 			}

		// // 		}
		// // 	}


		// }


	}

	if($master_key === 'ta_periodStart'){

		$ta_periodStart = date('Y-m-d', strtotime($_POST['ta_periodStart']));
		echo $ta_periodStart;

	}

	if($master_key === 'idConfirmationEvent'){
		
		$tkf_id 		= $_POST['idtimesheetFilingID'];
		$ta_id 			= $_POST['ta_id'];
		$idEmpID 		= $_POST['idEmpID'];
		$ta_periodStart = date('Y-m-d', strtotime($_POST['ta_periodStart']));
		$ta_periodEnd 	= date('Y-m-d', strtotime($_POST['ta_periodEnd']));
		$ta_periodDays 	= $_POST['ta_periodDays'];
		$ta_particular 	= htmlspecialchars($_POST['ta_particular'], ENT_QUOTES);
		$ta_address 	= htmlspecialchars($_POST['ta_address'], ENT_QUOTES);
		$ta_mtkaCode 	= $_POST['ta_mtkaCode'];
		$ta_mtkaID 		= $_POST['ta_mtkaID'];
		$ta_remark 		= $_POST['ta_remark'];
		$ta_approvedBy 	= $_POST['ta_approvedBy'];
		$ta_mtkrID 		= $_POST['ta_mtkrID'];
		$hr_remark 		= $_POST['hr_remark'];
		$hr_particular 	= htmlspecialchars($_POST['hr_particular'], ENT_QUOTES);
		$ta_serial 		= 'ta'.substr(uniqid(), 5, 8);
		$ta_approvedParticular = "entry by timekeeping personnel id#".$hris_EmpID;

		if($hr_remark === "cancelled"){
			$ta_approvedRemark 	= "cancelled";
			$ntkae_status 		= "Cancelled";
		}else if($hr_remark === "disapproved"){
			$ta_approvedRemark 	= "disapproved";
			$ntkae_status 		= "Disapproved";
		}else{
			$ta_approvedRemark 	= "approved";
			$ntkae_status 		= "Approved";
		}

		if($ta_id == 0){

			$q_tactivitiesCount = "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_empID='$idEmpID' 
								and ta_mtkaID='$ta_mtkaID' and ta_periodStart='$ta_periodStart' and 
								ta_periodEnd='$ta_periodEnd' and ta_remark<>'cancelled'"; 
			$r_tactivitiesCount = mysqli_query($conhris,$q_tactivitiesCount) or die(mysql_error());
			$d_tactivitiesCount = mysqli_fetch_row($r_tactivitiesCount);

			if($d_tactivitiesCount[0] == 0){

				$q_tactivities 	= "INSERT INTO timekeepingactivities VALUES(null,'$ta_serial','0',
								'$idEmpID','$ta_periodStart','$ta_periodEnd','$ta_periodDays',
								'$ta_particular','$ta_address','$ta_mtkrID','$ta_mtkaID',
								'$ta_mtkaCode','$ta_remark','$idEmpID','$datenow','$ta_approvedRemark',
								'$ta_approvedParticular','$ta_approvedBy','$datenow','$hr_particular',
								'$hr_remark','$hris_EmpID','$datenow')";
				$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
				$ntkae_taID 	= mysqli_insert_id($conhris);

				$q_tkfiling 	= "INSERT INTO timekeepingfiling VALUES(null,'$ta_serial','$idEmpID',
								'$ntkae_taID','$ta_mtkaID','$ta_periodStart','$ta_periodEnd','$hris_EmpID','$datenow')";
				$r_tkfiling 	= mysqli_query($conhris,$q_tkfiling) or die(mysql_error());

				$ntkae_serial 	= 'ntkae'.substr(uniqid(), 5, 8);
				$q_notification = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
								'$ntkae_taID','$ta_mtkaID','$idEmpID','FResponse','$ta_approvedParticular','$ntkae_status',
								'0','0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
				$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$ta_approvedParticular = "update by timekeeping personnel id#".$hris_EmpID;

			$q_tactivities  = "UPDATE timekeepingactivities SET ta_periodStart='$ta_periodStart', ta_mtkaID='$ta_mtkaID', 
							ta_mtkaCode='$ta_mtkaCode', ta_periodEnd='$ta_periodEnd', ta_periodDays='$ta_periodDays', 
							ta_mtkrID='$ta_mtkrID', ta_remark='$ta_remark', ta_particular='$ta_particular', 
							ta_address='$ta_address', ta_approvedBy='$ta_approvedBy', hr_particular='$hr_particular', 
							hr_remark='$hr_remark', ta_approvedRemark='$ta_approvedRemark', 
							ta_approvedParticular='$ta_approvedParticular' WHERE ta_id='$ta_id'";
			$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());

			$ntkae_taID 	= $ta_id;
			$ntkae_serial 	= 'ntkae'.substr(uniqid(), 5, 8);
			$q_notification = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
							'$ntkae_taID','$ta_mtkaID','$idEmpID','FResponse','$ta_approvedParticular','$ntkae_status',
							'0','0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

			$q_tkfiling  	= "UPDATE timekeepingfiling SET tkf_mtkaID='$ta_mtkaID', tkf_periodStart='$ta_periodStart', 
							tkf_periodEnd='$ta_periodEnd' WHERE tkf_id='$tkf_id'";
			$r_tkfiling 	= mysqli_query($conhris,$q_tkfiling) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idCancelConfirmationEvent'){

		$idCancelActivityID = $_POST["idCancelActivityID"];
		$q_acount 	= "SELECT COUNT(*) FROM timekeepingactivities WHERE ta_id='$idCancelActivityID' 
					and ta_approvedRemark='pending'"; 
		$r_acount 	= mysqli_query($conhris,$q_acount) or die(mysql_error());
		$d_acount 	= mysqli_fetch_row($r_acount);
		if($d_acount[0] == 1){

			$q_activities  	= "UPDATE timekeepingactivities SET ta_remark='cancelled' 
							WHERE ta_id='$idCancelActivityID'";
			$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
			echo "1";

		}else{
			echo "2";
		}

	}


	if($master_key === 'timesheetactivitiesEdit'){

		$ta_id 			= $_POST["ta_id"];
		$q_activities 	= "SELECT * FROM timekeepingactivities WHERE ta_id='$ta_id'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				$ta_periodStart = date("d M, Y", strtotime($d_activities['ta_periodStart']));
				$ta_periodEnd 	= date("d M, Y", strtotime($d_activities['ta_periodEnd']));

				$ta_periodDays 	= $d_activities['ta_periodDays'];

				$ta_particular 	= htmlspecialchars_decode($d_activities['ta_particular'], ENT_QUOTES);
				$ta_address 	= htmlspecialchars_decode($d_activities['ta_address'], ENT_QUOTES);
				$ta_mtkaCode 	= $d_activities['ta_mtkaCode'];
				$ta_remark 		= $d_activities['ta_remark'];

				$ta_mtkaID 		= $d_activities['ta_mtkaID'];
				// $q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id='$ta_mtkaID'";
				// $r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
				// $d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
				// if($d_timekeepingActivities > 0 ){
				// 	while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {
				// 		$mtka_particular = strtoupper($d_timekeepingActivities['mtka_particular']);
				// 	}
				// }else{
				// 	$mtka_particular = "ERROR";
				// }

				$ta_mtkrID 		= $d_activities['ta_mtkrID'];
				$q_timeKRemarks = "SELECT * FROM masterfile_timekeepingremarks WHERE mtkr_id='$ta_mtkrID'";
				$r_timeKRemarks = mysqli_query($conhris,$q_timeKRemarks) or die(mysql_error());
				$d_timeKRemarks = mysqli_num_rows($r_timeKRemarks);
				if($d_timeKRemarks > 0 ){
					while($d_timeKRemarks = mysqli_fetch_assoc($r_timeKRemarks)) {
						$mtkr_particular = strtoupper($d_timeKRemarks['mtkr_particular']);
					}
				}else{
					$mtkr_particular = "PERSONAL MATTERS";
				}

				$hr_particular 	= htmlspecialchars_decode($d_activities['hr_particular'], ENT_QUOTES);
				$hr_remark 		= $d_activities['hr_remark'];
				$ta_approvedBy 	= $d_activities['ta_approvedBy'];
				if($ta_approvedBy == 0){

					$ApprovalEmpID 		= 0;
					$ApprovalEmpName 	= "";

				}else{

					$ApprovalEmpID 	= $ta_approvedBy;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$ta_approvedBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$ApprovalEmpName 	= strtoupper($d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName']);
						}
					}else{

						$ApprovalEmpID 		= 0;
						$ApprovalEmpName 	= "";

					}

				}

				echo $ta_particular.'*+*+*'.
					$ta_periodStart.'*+*+*'.
					$ta_periodEnd.'*+*+*'.
					$ta_periodDays.'*+*+*'.
					$ta_address.'*+*+*'.
					$ApprovalEmpID.'*+*+*'.
					$ApprovalEmpName.'*+*+*'.
					$mtkr_particular.'*+*+*'.
					$hr_remark.'*+*+*'.
					$hr_particular.'*+*+*'.
					$ta_mtkaCode.'*+*+*'.
					$ta_mtkaID.'*+*+*'.
					$ta_remark;
					// $mtka_particular;


			}
		}


	}

	// Undertime and Overtime Information here

	if($master_key === 'tuo_category'){

		// echo '<option id="all*+*+*0*+*+*all">Select Activities</option>';
		$q_timekeepingActivities = "SELECT * FROM masterfile_timekeepingactivities WHERE mtka_id IN (21,22) and mtka_status='active'";
		$r_timekeepingActivities = mysqli_query($conhris,$q_timekeepingActivities) or die(mysql_error());
		$d_timekeepingActivities = mysqli_num_rows($r_timekeepingActivities);
		if($d_timekeepingActivities > 0 ){
			while($d_timekeepingActivities = mysqli_fetch_assoc($r_timekeepingActivities)) {

				$mtka_id 		= $d_timekeepingActivities['mtka_id'];
				$mtka_code 		= $d_timekeepingActivities['mtka_code'];
				$mtka_type 		= $d_timekeepingActivities['mtka_type'];
				$mtka_particular = $d_timekeepingActivities['mtka_particular'];

				echo '<option id="'.$mtka_code.'*+*+*'.$mtka_id.'*+*+*'.$mtka_type.'">'.$mtka_particular.'</option>';

			}
		}

	}

	if($master_key === 'periodTiemConsume'){

		date_default_timezone_set("Asia/Manila");
		
		$tuo_breakDeduction 	= $_POST["tuo_breakDeduction"];
		$tuo_periodStartDate 	= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodStartDate"])));
		$tuo_periodStartTime 	= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodStartTime"])));
		$tuo_periodEndDate 		= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodEndDate"])));
		$tuo_periodEndTime 		= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodEndTime"])));

		$datetime_1 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
		$datetime_2 = date('Y-m-d H:i:s', strtotime($tuo_periodEndDate.' '.$tuo_periodEndTime));
		 
		$start_datetime 	= new DateTime($datetime_1); 
		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
		$FinalTotalConsume 	= $tempTotalConsume - $tuo_breakDeduction;

		// if($datetime_1 > $datetime_2){
		// 	echo 0;
		// }else{
			echo number_format($FinalTotalConsume,2);
		// }

		

	}


	if($master_key === 'idConfirmationUTOEvent'){

		// $tkf_id 		= $_POST['idtimesheetFilingID'];
		// $q_tkfiling  	= "UPDATE timekeepingfiling SET tkf_mtkaID='$ta_mtkaID', tkf_periodStart='$ta_periodStart', 
		// 				tkf_periodEnd='$ta_periodEnd' WHERE tkf_id='$tkf_id'";
		// $r_tkfiling 	= mysqli_query($conhris,$q_tkfiling) or die(mysql_error());

		$tkf_id 				= $_POST['idtimesheetFilingID'];
		$tou_id 				= $_POST['tou_id'];
		$idEmpID 				= $_POST['idEmpID'];
		$tuo_particular 		= htmlspecialchars($_POST['tuo_particular'], ENT_QUOTES);
		$tuo_categoryEventName 	= $_POST['tuo_categoryEventName'];
		$tuo_categoryID 		= $_POST['tuo_categoryID'];
		$tuo_categoryCode 		= $_POST['tuo_categoryCode'];
		$tuo_postedRemark 		= $_POST['tuo_postedRemark'];
		$tuo_periodStartDate 	= date('Y-m-d', strtotime($_POST['tuo_periodStartDate']));
		$tuo_periodEndDate 		= date('Y-m-d', strtotime($_POST['tuo_periodEndDate']));
		$tuo_periodStartTime 	= date('H:i:s', strtotime($_POST['tuo_periodStartTime']));
		$tuo_periodEndTime 		= date('H:i:s', strtotime($_POST['tuo_periodEndTime']));
		$tuo_consume 			= number_format($_POST['tuo_consume'],2);
		$tuo_breakDeduction 	= $_POST['tuo_breakDeduction'];
		$tuo_approvedBy 		= $_POST['tuo_approvedBy'];
		$tuo_postedNotation 	= htmlspecialchars($_POST['tuo_postedNotation'], ENT_QUOTES);
		$tou_serial 			= 'tou'.substr(uniqid(), 5, 8);
		// echo $tou_id.' • '.$idEmpID.' • '.$tuo_particular.' • '.$tuo_categoryEventName.' • '.$tuo_categoryID.' • '.$tuo_categoryCode.' • '.$tuo_postedRemark.' • '.$tuo_periodStartDate.' • '.$tuo_periodEndDate.' • '.$tuo_periodStartTime.' • '.$tuo_periodEndTime.' • '.$tuo_consume.' • '.$tuo_breakDeduction.' • '.$tuo_approvedBy.' • '.$tuo_postedNotation.' • '.$tou_serial.' • '.$datenow.' • '.$hris_EmpID;

		$datetime_1 		= date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
		$datetime_2 		= date('Y-m-d H:i:s', strtotime($tuo_periodEndDate.' '.$tuo_periodEndTime));
		$start_datetime 	= new DateTime($datetime_1); 
		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
		$FinalTotalConsume 	= $tempTotalConsume - $tuo_breakDeduction;
		$tuo_consume 		= number_format($FinalTotalConsume,2);

		if($tuo_postedRemark === "cancelled"){
			$ntkae_status 		= "Cancelled";
			$tuo_approvedRemark = "cancelled";
		}else{
			$ntkae_status 		= "Approved";
			$tuo_approvedRemark = "approved";
		}

		if($tou_id == 0){

			$q_tactivitiesCount = "SELECT COUNT(*) FROM timekeepingoverundertime WHERE tou_empID='$idEmpID' 
								and tuo_periodStartDate='$tuo_periodStartDate' and tuo_periodEndDate='$tuo_periodEndDate' and 
								tuo_periodStartTime='$tuo_periodStartTime' and tuo_periodEndTime='$tuo_periodEndTime'"; 
			$r_tactivitiesCount = mysqli_query($conhris,$q_tactivitiesCount) or die(mysql_error());
			$d_tactivitiesCount = mysqli_fetch_row($r_tactivitiesCount);

			if($d_tactivitiesCount[0] == 0){

				$ta_approvedParticular = "update by timekeeping personnel id#".$hris_EmpID;

				$q_tactivities 	= "INSERT INTO timekeepingoverundertime VALUES(null,'$tou_serial','$idEmpID','$tuo_particular',
								'$tuo_periodStartDate','$tuo_periodEndDate','$tuo_periodStartTime','$tuo_periodEndTime','$tuo_consume',
								'$tuo_breakDeduction','$tuo_postedRemark','$tuo_categoryCode','$idEmpID','$datenow','$ta_approvedParticular',
								'$tuo_approvedRemark','$tuo_approvedBy','$datenow','$tuo_postedNotation','$tuo_postedRemark','$hris_EmpID','$datenow')";
				$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());

				$ntka_touID 	= mysqli_insert_id($conhris);

				$q_tkfiling 	= "INSERT INTO timekeepingfiling VALUES(null,'$tou_serial','$idEmpID',
								'$ntka_touID','$tuo_categoryID','$tuo_periodStartDate','$tuo_periodEndDate','$hris_EmpID','$datenow')";
				$r_tkfiling 	= mysqli_query($conhris,$q_tkfiling) or die(mysql_error());

				$ntkae_serial 	= 'ntkae'.substr(uniqid(), 5, 8);
				$q_notification = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
								'$ntka_touID','$tuo_categoryID','$idEmpID','FResponse','$ta_approvedParticular','$ntkae_status',
								'0','0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
				$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_tactivities  = "UPDATE timekeepingoverundertime SET tuo_particular='$tuo_particular', tuo_periodStartDate='$tuo_periodStartDate', 
							tuo_periodEndDate='$tuo_periodEndDate', tuo_periodStartTime='$tuo_periodStartTime', tuo_periodEndTime='$tuo_periodEndTime', 
							tuo_category='$tuo_categoryCode', tuo_consume='$tuo_consume', tuo_breakDeduction='$tuo_breakDeduction', 
							tuo_approvedRemark='$tuo_approvedRemark', tuo_approvedBy='$tuo_approvedBy', tuo_postedNotation='$tuo_postedNotation', 
							tuo_postedRemark='$tuo_postedRemark' WHERE tou_id='$tou_id'";
			$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());

			// $ntkae_taID 	= $ta_id;
			// $ntkae_serial 	= 'ntkae'.substr(uniqid(), 5, 8);
			// $q_notification = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
			// 				'$ntkae_taID','$ta_mtkaID','$idEmpID','FResponse','$ta_approvedParticular','$ntkae_status',
			// 				'0','0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
			// $r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

			$q_tkfiling  	= "UPDATE timekeepingfiling SET tkf_mtkaID='$tuo_categoryID', tkf_periodStart='$tuo_periodStartDate', 
							tkf_periodEnd='$tuo_periodEndDate' WHERE tkf_id='$tkf_id'";
			$r_tkfiling 	= mysqli_query($conhris,$q_tkfiling) or die(mysql_error());

			// hr_postingBy='$hris_EmpID', hr_postingAt='$datenow' 
			echo "altered";

		}
	}

	if($master_key === 'timesheetactivitiesUOTEdit'){

		$tou_id 		= $_POST["tou_id"];
		$q_activities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$tou_id'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				$tuo_particular 		= htmlspecialchars_decode($d_activities['tuo_particular'], ENT_QUOTES);
				$tuo_periodStartDate 	= date("d M, Y", strtotime($d_activities['tuo_periodStartDate']));
				$tuo_periodEndDate 		= date("d M, Y", strtotime($d_activities['tuo_periodEndDate']));
				$tuo_periodStartTime 	= date("H:i", strtotime($d_activities['tuo_periodStartTime']));
				$tuo_periodEndTime 		= date("H:i", strtotime($d_activities['tuo_periodEndTime']));

				$tuo_consume 			= $d_activities['tuo_consume'];
				$tuo_breakDeduction 	= $d_activities['tuo_breakDeduction'];
				$tuo_category 			= $d_activities['tuo_category'];

				$tuo_postedNotation 	= htmlspecialchars_decode($d_activities['tuo_postedNotation'], ENT_QUOTES);
				$tuo_postedRemark 		= $d_activities['tuo_postedRemark'];

				if($tuo_category === "undertime"){

					$tuo_categoryID 	= 21;

				}else if($tuo_category === "overtime"){

					$tuo_categoryID 	= 22;

				}

				$tuo_approvedBy 		= $d_activities['tuo_approvedBy'];
				if($tuo_approvedBy == 0){

					$ApprovalEmpID 		= 0;
					$ApprovalEmpName 	= "";

				}else{

					$ApprovalEmpID 	= $tuo_approvedBy;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$tuo_approvedBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$ApprovalEmpName 	= strtoupper($d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName']);
						}
					}else{

						$ApprovalEmpID 		= 0;
						$ApprovalEmpName 	= "";

					}

				}

				echo $tuo_particular.'*+*+*'.
					$tuo_periodStartDate.'*+*+*'.
					$tuo_periodEndDate.'*+*+*'.
					$tuo_periodStartTime.'*+*+*'.
					$tuo_periodEndTime.'*+*+*'.
					$tuo_consume.'*+*+*'.
					$tuo_breakDeduction.'*+*+*'.
					$tuo_category.'*+*+*'.
					$tuo_postedNotation.'*+*+*'.
					$tuo_postedRemark.'*+*+*'.
					$ApprovalEmpID.'*+*+*'.
					$ApprovalEmpName.'*+*+*'.
					ucwords($tuo_category).'*+*+*'.
					$tuo_categoryID;



			}
		}


	}



	// Tracking Slip Information here

	if($master_key === 'idConfirmationTrackingEvent'){

		$tkf_id 			= $_POST['idtimesheetFilingID'];
		$tktr_id 			= $_POST['tktr_id'];
		$idEmpID 			= $_POST['idEmpID'];
		$tktr_periodDate 	= date('Y-m-d', strtotime($_POST['tktr_periodDate']));
		$tktr_startTime 	= date('H:i:s', strtotime($_POST['tktr_startTime']));
		$tktr_endTime 		= date('H:i:s', strtotime($_POST['tktr_endTime']));
		$tktr_mtkthID 		= $_POST['tktr_mtkthID'];
		$tktr_mtkthAttlog 	= $_POST['tktr_mtkthAttlog'];
		$tktr_particular 	= trim(htmlspecialchars($_POST['tktr_particular'], ENT_QUOTES));
		$tktr_approvedBy 	= $_POST['tktr_approvedBy'];
		$tktr_hrRemarks 	= $_POST['tktr_hrRemarks'];
		$tktr_hrNotation 	= trim(htmlspecialchars($_POST['tktr_hrNotation'], ENT_QUOTES));
		$tktr_serial 		= 'tktr'.substr(uniqid(), 5, 8);

		if($tktr_mtkthAttlog == 1){
			$periodStart 	= date('H:i:s', strtotime($_POST['tktr_startTime']));
			$periodEnd 		= date('H:i:s', strtotime($_POST['tktr_endTime']));
		}else if($tktr_mtkthAttlog == 2){
			$periodStart 	= date('H:i:s', strtotime($_POST['tktr_startTime']));
			$periodEnd 		= date('H:i:s', strtotime($_POST['tktr_endTime']));
		}

		if($tktr_hrRemarks === "cancelled"){
			$ntkae_status 			= "Cancelled";
			$tktr_approvedRemark 	= "cancelled";
			$currenttimestatus 		= "inactive";
		}elseif($tktr_hrRemarks === "disapproved"){
			$ntkae_status 			= "Disapproved";
			$tktr_approvedRemark 	= "disapproved";
			$currenttimestatus 		= "inactive";
		}else{
			$ntkae_status 			= "Approved";
			$tktr_approvedRemark 	= "approved";
			$currenttimestatus 		= "active";
		}

		$filing_mtkaID 	= 10;

		if($tktr_id == 0){

			// $q_tactivitiesCount = "SELECT COUNT(*) FROM timekeepingtracking WHERE tktr_empID='$idEmpID' 
			// 					and tktr_periodDate='$tktr_periodDate'"; 
			// $r_tactivitiesCount = mysqli_query($conhris,$q_tactivitiesCount) or die(mysql_error());
			// $d_tactivitiesCount = mysqli_fetch_row($r_tactivitiesCount);

			$tktr_approvedParticular = "entry by timekeeping personnel id#".$hris_EmpID;
			$q_ttrackingcnt = "SELECT COUNT(*) FROM timekeepingtracking WHERE tktr_empID='$idEmpID' and tktr_periodDate='$tktr_periodDate' 
							and tktr_mtkthID='$tktr_mtkthID' and tktr_approvedRemark!='cancelled'"; 
			$r_ttrackingcnt = mysqli_query($conhris,$q_ttrackingcnt) or die(mysql_error());
			$d_ttrackingcnt = mysqli_fetch_row($r_ttrackingcnt);

			if($d_ttrackingcnt[0] == 0){

				$q_inttracking 	= "INSERT INTO timekeepingtracking VALUES(null,'$tktr_serial','$idEmpID','$tktr_periodDate','$tktr_mtkthID',
								'$tktr_particular','$tktr_mtkthAttlog','$tktr_startTime','$tktr_endTime','$tktr_hrRemarks','$idEmpID','$datenow',
								'$tktr_approvedParticular','$tktr_approvedRemark','$tktr_approvedBy','$datenow','$tktr_hrNotation','$tktr_hrRemarks',
								'$hris_EmpID','$datenow','$hris_EmpID','$datenow')";
				$r_inttracking 	= mysqli_query($conhris,$q_inttracking) or die(mysql_error());
				$filing_transID = mysqli_insert_id($conhris);

				$q_intfiling 	= "INSERT INTO timekeepingfiling VALUES(null,'$tktr_serial','$idEmpID','$filing_transID','$filing_mtkaID',
								'$tktr_periodDate','$tktr_periodDate','$hris_EmpID','$datenow')";
				$r_intfiling 	= mysqli_query($conhris,$q_intfiling) or die(mysql_error());

				$ta_approvedParticular = "entry by timekeeping personnel id#".$hris_EmpID;
				$ntkae_serial 	= 'ntkae'.substr(uniqid(), 5, 8);
				$q_notification = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
								'$filing_transID','$filing_mtkaID','$idEmpID','FResponse','$ta_approvedParticular','$ntkae_status',
								'0','0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
				$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

				if($tktr_mtkthAttlog != 0){
					if($periodStart === $periodEnd){
						$tktr_mtkthAttlog = 1;
					}
				}

				if($tktr_mtkthAttlog == 1){

					date_default_timezone_set("Asia/Manila");
					$periodStart = date('H:i:s', strtotime($_POST["tktr_startTime"]));
			        $taserial 	= 'tt'.substr(uniqid(), 5, 8);
			        $q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$idEmpID','$filing_mtkaID','$tktr_periodDate','$periodStart',
			        			'$filing_transID','tracking','$currenttimestatus','$tktr_approvedBy','$datenow','$hris_EmpID','$datenow')";
			        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());

				}else if($tktr_mtkthAttlog == 2){

					date_default_timezone_set("Asia/Manila");
					$periodStart = date('H:i:s', strtotime($_POST["tktr_startTime"]));
			        $taserial 	= 'tt'.substr(uniqid(), 5, 8);
			        $q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$idEmpID','$filing_mtkaID','$tktr_periodDate','$periodStart',
			        			'$filing_transID','tracking','$currenttimestatus','$tktr_approvedBy','$datenow','$hris_EmpID','$datenow')";
			        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());

			        $periodEnd 	= date('H:i:s', strtotime($_POST["tktr_endTime"]));
			        $taserial 	= 'tt'.substr(uniqid(), 5, 8);
			        $q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$idEmpID','$filing_mtkaID','$tktr_periodDate','$periodEnd',
			        			'$filing_transID','tracking','$currenttimestatus','$tktr_approvedBy','$datenow','$hris_EmpID','$datenow')";
			        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());

				}

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$tktr_approvedParticular = "update by timekeeping personnel id#".$hris_EmpID;

			$q_tactivities  = "UPDATE timekeepingtracking SET tktr_periodDate='$tktr_periodDate', tktr_mtkthID='$tktr_mtkthID', 
							tktr_particular='$tktr_particular', tktr_hrNotation='$tktr_hrNotation', tktr_mtkthAttlog='$tktr_mtkthAttlog', 
							tktr_startTime='$tktr_startTime', tktr_endTime='$tktr_endTime', tktr_approvedParticular='$tktr_approvedParticular', 
							tktr_approvedRemark='$tktr_approvedRemark', tktr_hrRemarks='$tktr_hrRemarks', tktr_approvedBy='$tktr_approvedBy', 
							tktr_hrmodifiedBy='$hris_EmpID', tktr_hrmodifiedAt='$datenow' WHERE tktr_id='$tktr_id'";
			$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());

			$q_remove 	= "DELETE FROM timekeepingcurrent WHERE tk_emp_id='$idEmpID' and tk_linkid='$tktr_id' and tk_remarks='tracking'";
			$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());

			if($tktr_mtkthAttlog != 0){
				if($periodStart === $periodEnd){
					$tktr_mtkthAttlog = 1;
				}
			}

			if($tktr_mtkthAttlog == 1){

				date_default_timezone_set("Asia/Manila");
				$periodStart = date('H:i:s', strtotime($_POST["tktr_startTime"]));
		        $taserial 	= 'tt'.substr(uniqid(), 5, 8);
		        $q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$idEmpID','$filing_mtkaID','$tktr_periodDate','$periodStart',
		        			'$tktr_id','tracking','$currenttimestatus','$tktr_approvedBy','$datenow','$hris_EmpID','$datenow')";
		        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());

			}else if($tktr_mtkthAttlog == 2){

				date_default_timezone_set("Asia/Manila");
				$periodStart = date('H:i:s', strtotime($_POST["tktr_startTime"]));
		        $taserial 	= 'tt'.substr(uniqid(), 5, 8);
		        $q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$idEmpID','$filing_mtkaID','$tktr_periodDate','$periodStart',
		        			'$tktr_id','tracking','$currenttimestatus','$tktr_approvedBy','$datenow','$hris_EmpID','$datenow')";
		        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());

		        $periodEnd 	= date('H:i:s', strtotime($_POST["tktr_endTime"]));
		        $taserial 	= 'tt'.substr(uniqid(), 5, 8);
		        $q_cattlog  = "INSERT INTO timekeepingcurrent VALUES(null,'$taserial','$idEmpID','$filing_mtkaID','$tktr_periodDate','$periodEnd',
		        			'$tktr_id','tracking','$currenttimestatus','$tktr_approvedBy','$datenow','$hris_EmpID','$datenow')";
		        $r_cattlog 	= mysqli_query($conhris,$q_cattlog) or die(mysql_error());

			}
		

			

			// $ntkae_taID 	= $ta_id;
			// $ntkae_serial 	= 'ntkae'.substr(uniqid(), 5, 8);
			// $q_notification = "INSERT INTO notification_timekeepingactivitiesemployee VALUES(null,'$ntkae_serial',
			// 				'$ntkae_taID','$ta_mtkaID','$idEmpID','FResponse','$ta_approvedParticular','$ntkae_status',
			// 				'0','0000-00-00 00:00:00','$hris_EmpID','$datenowtime')";
			// $r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

			$q_tkfiling  	= "UPDATE timekeepingfiling SET tkf_mtkaID='10', tkf_periodStart='$tktr_periodDate', 
							tkf_periodEnd='$tktr_periodDate' WHERE tkf_id='$tkf_id'";
			$r_tkfiling 	= mysqli_query($conhris,$q_tkfiling) or die(mysql_error());

			// hr_postingBy='$hris_EmpID', hr_postingAt='$datenow' 
			echo "altered";

		}
	}

	if($master_key === 'timesheetactivitiesTrackingSlipEdit'){

		$tktr_id 		= $_POST["tktr_id"];
		$q_activities 	= "SELECT * FROM timekeepingtracking WHERE tktr_id='$tktr_id'";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				date_default_timezone_set("Asia/Manila");
				$tktr_particular 	= htmlspecialchars_decode($d_activities['tktr_particular'], ENT_QUOTES);
				$tktr_periodDate 	= date("d M, Y", strtotime($d_activities['tktr_periodDate']));
				$tktr_hrRemarks 	= $d_activities['tktr_hrRemarks'];
				$tktr_hrNotation 	= htmlspecialchars_decode($d_activities['tktr_hrNotation'], ENT_QUOTES);
				$tktr_approvedBy 	= $d_activities['tktr_approvedBy'];
				$tktr_mtkthID 		= $d_activities['tktr_mtkthID'];
				

				$q_trackingcategory = "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID'";
				$r_trackingcategory = mysqli_query($conhris,$q_trackingcategory) or die(mysql_error());
				$d_trackingcategory = mysqli_num_rows($r_trackingcategory);
				if($d_trackingcategory > 0 ){
					while($d_trackingcategory = mysqli_fetch_assoc($r_trackingcategory)) {
						if($d_trackingcategory['mtkth_attlog'] == 0){
							$totalLogs = "No";
						}else{
							$totalLogs = $d_trackingcategory['mtkth_attlog'];
						}
						$mtkth_particular = trim(strtoupper($d_trackingcategory['mtkth_particular']).', '.$totalLogs.' Attlog');
					}
				}else{
					$mtkth_particular = "UNKNOWN";
				}
						
				$tktr_mtkthAttlog 	= $d_activities['tktr_mtkthAttlog'];
				$tktr_startTime 	= date('H:i', strtotime($d_activities['tktr_startTime']));
				$tktr_endTime 		= date('H:i', strtotime($d_activities['tktr_endTime']));

				$tktr_tperiodDate 		= strtoupper(date('Y-m-d', strtotime($d_activities['tktr_periodDate'])));
				$two_startperiodTime 	= strtoupper(date('H:i:s', strtotime($d_activities['tktr_startTime'])));
				$two_endperiodTime 		= strtoupper(date('H:i:s', strtotime($d_activities['tktr_endTime'])));

				$datetime_1 = date('Y-m-d H:i:s', strtotime($tktr_tperiodDate.' '.$two_startperiodTime));
				$datetime_2 = date('Y-m-d H:i:s', strtotime($tktr_tperiodDate.' '.$two_endperiodTime));
				 
				$start_datetime 	= new DateTime($datetime_1); 
				$diff 				= $start_datetime->diff(new DateTime($datetime_2));
				$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
				$ttotalconsume 		= number_format($tempTotalConsume,2);

				if($tktr_approvedBy == 0){

					$ApprovalEmpID 		= 0;
					$ApprovalEmpName 	= "";

				}else{

					$ApprovalEmpID 	= $tktr_approvedBy;
					$q_employee = "SELECT * FROM masterfile_employee WHERE me_appID='$tktr_approvedBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
					$d_employee	= mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {
							$ApprovalEmpName 	= strtoupper($d_employee['LName'].', '.$d_employee['FName'].' '.$d_employee['MName']);
						}
					}else{

						$ApprovalEmpID 		= 0;
						$ApprovalEmpName 	= "";

					}

				}

				echo $tktr_particular.'*+*+*'.
					$tktr_hrRemarks.'*+*+*'.
					$tktr_hrNotation.'*+*+*'.
					$ApprovalEmpID.'*+*+*'.
					$ApprovalEmpName.'*+*+*'.
					$tktr_periodDate.'*+*+*'.
					$tktr_mtkthAttlog.'*+*+*'.
					$tktr_startTime.'*+*+*'.
					$tktr_endTime.'*+*+*'.
					$ttotalconsume.'*+*+*'.
					$mtkth_particular;



			}
		}


	}

	if($master_key === 'two_periodTotal'){

		date_default_timezone_set("Asia/Manila");
		$tktr_periodDate 		= strtoupper(date('Y-m-d', strtotime($_POST["tktr_periodDate"])));
		$two_startperiodTime 	= strtoupper(date('H:i:s', strtotime($_POST["two_startperiodTime"])));
		$two_endperiodTime 		= strtoupper(date('H:i:s', strtotime($_POST["two_endperiodTime"])));

		$datetime_1 = date('Y-m-d H:i:s', strtotime($tktr_periodDate.' '.$two_startperiodTime));
		$datetime_2 = date('Y-m-d H:i:s', strtotime($tktr_periodDate.' '.$two_endperiodTime));
		 
		$start_datetime 	= new DateTime($datetime_1); 
		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
		echo number_format($tempTotalConsume,2);

	}


	if($master_key === 'listofmasterfileactivitycategoryPrint'){

		$EmpID 							= $_POST["EmpID"];
		$EmpName 						= $_POST["EmpName"];
		$spanofyears 					= $_POST["spanofyears"];
		$idActivitiesCat 				= $_POST["idActivitiesCat"];
		$comp_id 						= $_POST["comp_id"];
		$actCategoryName 				= $_POST["actCategoryName"];
		
		$_SESSION['idtkaEmpID'] 		= $EmpID;
		$_SESSION['idtkaEmpName'] 		= $EmpName;
		$_SESSION['idtkaYear'] 			= $spanofyears;
		$_SESSION['idtkaCategoryID'] 	= $idActivitiesCat;
		$_SESSION['actCategoryName'] 	= $actCategoryName;
		$_SESSION['headercompID'] 		= $comp_id;
		echo "success";

	}

	if($master_key === 'idmodalactivitychangeofdesignationConfirmationEvent'){
		
		$ntka_taID 		= $_POST['ntka_taID'];
		$ntka_mtkaID 	= $_POST['ntka_mtkaID'];
		$ntka_mposID 	= $_POST['ntka_mposID'];

		$ntka_ntkaID 	= $_POST['ntka_ntkaID'];
		$ntka_ntally 	= $_POST['ntka_ntally'];

		$ntka_compID 	= $_POST['ntka_compID'];
		$ntka_branchID 	= $_POST['ntka_branchID'];

		$ntka_EmpID 	= $_POST['ntka_EmpID'];
		$epos_mposID 	= $_POST['epos_mposID'];

		$oldPostionID 	= $_POST['oldPostionID'];

		$ta_periodStart = date('Y-m-d', strtotime($_POST['ta_periodStart']));
		$samplee = 0;

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					employmentstatus as emps, branch as bra WHERE empd.empd_branchID=bra.branch_id and me.me_mecID IN(1,5) and 
					me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empdID=empd.empd_id and bra.comp_id='$ntka_compID' 
					and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id='$epos_mposID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee	= mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$EmpID 			= $d_employee['EmpID'];
				$branchID 		= $d_employee['branch_id'];
				$companyID 		= $d_employee['comp_id'];
				echo $EmpID.' ';
				
				$q_alternotify 	= "SELECT DISTINCT(ntka_taID), ntka_createdAt FROM notification_timekeepingactivities WHERE 
								ntka_createdBy='$EmpID' and ntka_confirmBy='0' and DATE_FORMAT(ntka_createdAt, '%Y-%m-%d')>='$ta_periodStart'";
				$r_alternotify 	= mysqli_query($conhris,$q_alternotify) or die(mysql_error());
				$d_alternotify 	= mysqli_num_rows($r_alternotify);
				if($d_alternotify > 0 ){
					while($d_alternotify = mysqli_fetch_assoc($r_alternotify)) {
						$samplee = $samplee + 1;
						$ntka_taID 		= $d_alternotify['ntka_taID'];
						$ntka_createdAt = $d_alternotify['ntka_createdAt'];

						echo $ntka_taID.' '.$ntka_createdAt.' '.$ta_periodStart.'<br/>';

						$q_mnotification = "SELECT * from notification_timekeepingactivities WHERE ntka_taID='$ntka_taID' order by ntka_id asc limit 0,1";
						$r_mnotification = mysqli_query($conhris,$q_mnotification) or die(mysql_error());
						$d_mnotification = mysqli_num_rows($r_mnotification);
						if($d_mnotification > 0 ){
							while($d_mnotification = mysqli_fetch_assoc($r_mnotification)) {

								$ntka_mtkaID = $d_mnotification['ntka_mtkaID'];
								$ntka_createdBy = $d_mnotification['ntka_createdBy'];
								$ntka_createdAt = $d_mnotification['ntka_createdAt'];
								echo $ntka_mtkaID.' '.$ntka_createdBy.' '.$ntka_createdAt.'<br>';
					    	}

						}
						// $ntka_mtkaID 	= $d_alternotify['ntka_mtkaID'];
						// $ntka_createdAt = $d_alternotify['ntka_createdAt'];
						// $q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_taID='$ntka_taID' and 
						// 				ntka_mtkaID='$ntka_mtkaID' and ntka_mposID='$ntka_mposID' and 
						// 				DATE_FORMAT(ntka_createdAt, '%Y-%m-%d')>='$ta_periodStart'"; 
						// $r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
						// $d_notifycount 	= mysqli_fetch_row($r_notifycount);

						// if($d_notifycount[0] == 0){
						// 	$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
						// 	$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial','$ntka_taID','$ntka_mtkaID',
						// 					'$ntka_mposID','$companyID','$branchID','0','0000-00-00 00:00:00','0','0000-00-00 00:00:00',
						// 					'$EmpID','$datenow')";
						// 	$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

						// 	echo $ntka_taID." archeebah".$samplee.' '.$ntka_createdAt.'<br/>';
						// }
						
					}
				}
				
			}
		}
		
		// $q_upnotification 	= "UPDATE notification_timekeepingactivities SET ntka_mposID='$ntka_mposID' WHERE ntka_mposID='$oldPostionID' 
		// 					and ntka_compID='$ntka_compID'";
		// $r_upnotification 	= mysqli_query($conhris,$q_upnotification) or die(mysql_error());
		
		$q_altermposit 	= "SELECT COUNT(*) FROM employmentposition WHERE epos_compID='$ntka_compID' and epos_mposID='$epos_mposID' and 
						(epos_headmposID='$ntka_mposID' or epos_deputymposID='$ntka_mposID')"; 
		$r_altermposit 	= mysqli_query($conhris,$q_altermposit) or die(mysql_error());
		$d_altermposit 	= mysqli_fetch_row($r_altermposit);

		if($d_altermposit[0] == 0){

			if($ntka_ntally == 1){
				$q_empposition 	= "UPDATE employmentposition SET epos_headmposID='$ntka_mposID', epos_modifiedBy='$modifiedBy', 
								epos_modifiedAt='$modifiedAt' WHERE epos_compID='$ntka_compID' and epos_mposID='$epos_mposID'";
				$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
			}else if($ntka_ntally == 2){
				$q_empposition 	= "UPDATE employmentposition SET epos_deputymposID='$ntka_mposID', epos_modifiedBy='$modifiedBy', 
								epos_modifiedAt='$modifiedAt' WHERE epos_compID='$ntka_compID' and epos_mposID='$epos_mposID'";
				$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
			}
		}

		// $q_delnotification 	= "DELETE FROM notification_timekeepingactivities WHERE ntka_taID='$ntka_taID' and ntka_mtkaID='$ntka_mtkaID' and 
		// 					DATE_FORMAT(ntka_createdAt, '%Y-%m-%d')>='$ta_periodStart'";
		// $r_delnotification 	= mysqli_query($conhris,$q_delnotification) or die(mysql_error());

		// $q_mempposition = "SELECT * FROM employmentposition WHERE epos_compID='$ntka_compID' and epos_mposID='$epos_mposID'";
		// $r_mempposition = mysqli_query($conhris,$q_mempposition) or die(mysql_error());
		// $d_mempposition = mysqli_num_rows($r_mempposition);
		// if($d_mempposition > 0 ){
		// 	while($d_mempposition = mysqli_fetch_assoc($r_mempposition)) {
				
		// 		$epos_headmposID 	= $d_mempposition['epos_headmposID'];
		// 		$epos_deputymposID 	= $d_mempposition['epos_deputymposID'];

		// 		echo "archee0";

		// 		if($epos_headmposID != 0){
		// 			$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
		// 			$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial','$ntka_taID','$ntka_mtkaID',
		// 							'$epos_headmposID','$ntka_compID','$ntka_branchID','0','0000-00-00 00:00:00','0','0000-00-00 00:00:00',
		// 							'$ntka_EmpID','$datenow')";
		// 			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		// 		}

		// 		if($epos_deputymposID != 0){
		// 			$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
		// 			$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial','$ntka_taID','$ntka_mtkaID',
		// 							'$epos_deputymposID','$ntka_compID','$ntka_branchID','0','0000-00-00 00:00:00','0','0000-00-00 00:00:00',
		// 							'$ntka_EmpID','$datenow')";
		// 			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		// 		}
				
		// 	}
		// }

		// $q_alternotify 	= "SELECT DISTINCT(ntka_taID), ntka_mtkaID FROM notification_timekeepingactivities WHERE 
		// 				ntka_createdBy='$ntka_EmpID' and ntka_confirmBy='0'";
		// $r_alternotify 	= mysqli_query($conhris,$q_alternotify) or die(mysql_error());
		// $d_alternotify 	= mysqli_num_rows($r_alternotify);
		// if($d_alternotify > 0 ){
		// 	while($d_alternotify = mysqli_fetch_assoc($r_alternotify)) {
				
		// 		$ntka_taID 		= $d_alternotify['ntka_taID'];
		// 		$ntka_mtkaID 	= $d_alternotify['ntka_mtkaID'];
		// 		$q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_taID='$ntka_taID' and ntka_mtkaID='$ntka_mtkaID' 
		// 						and ntka_mposID='$ntka_mposID'"; 
		// 		$r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
		// 		$d_notifycount 	= mysqli_fetch_row($r_notifycount);

		// 		if($d_notifycount[0] == 0){
		// 			$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
		// 			$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial','$ntka_taID','$ntka_mtkaID',
		// 							'$ntka_mposID','$ntka_compID','$ntka_branchID','0','0000-00-00 00:00:00','0','0000-00-00 00:00:00',
		// 							'$ntka_EmpID','$datenow')";
		// 			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		// 		}
				
		// 	}
		// }

		echo "altered";

	}

	// if($master_key === 'idmodalactivitychangeofdesignationConfirmationEvent'){
		
	// 	$ntka_taID 		= $_POST['ntka_taID'];
	// 	$ntka_mtkaID 	= $_POST['ntka_mtkaID'];
	// 	$ntka_mposID 	= $_POST['ntka_mposID'];

	// 	$ntka_ntkaID 	= $_POST['ntka_ntkaID'];
	// 	$ntka_ntally 	= $_POST['ntka_ntally'];

	// 	$ntka_compID 	= $_POST['ntka_compID'];
	// 	$ntka_branchID 	= $_POST['ntka_branchID'];

	// 	$ntka_EmpID 	= $_POST['ntka_EmpID'];
	// 	$epos_mposID 	= $_POST['epos_mposID'];

	// 	// echo $ntka_compID.' '.$epos_mposID.' ';

	// 	$q_notifycount 	= "SELECT COUNT(*) FROM notification_timekeepingactivities WHERE ntka_taID='$ntka_taID' and 
	// 					ntka_mtkaID='$ntka_mtkaID' and ntka_mposID='$ntka_mposID'"; 
	// 	$r_notifycount 	= mysqli_query($conhris,$q_notifycount) or die(mysql_error());
	// 	$d_notifycount 	= mysqli_fetch_row($r_notifycount);

	// 	if($d_notifycount[0] == 0){

	// 		if($ntka_ntkaID == 0){

	// 			$ntka_serial 	= 'ntka'.substr(uniqid(), 5, 8);
	// 			$q_notification = "INSERT INTO notification_timekeepingactivities VALUES(null,'$ntka_serial','$ntka_taID','$ntka_mtkaID',
	// 							'$ntka_mposID','$ntka_compID','$ntka_branchID','0','0000-00-00 00:00:00','0','0000-00-00 00:00:00',
	// 							'$ntka_EmpID','$datenow')";
	// 			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

	// 		}else{

	// 			echo $ntka_compID.' '.$ntka_branchID;

	// 			$q_notification = "UPDATE notification_timekeepingactivities SET ntka_mposID='$ntka_mposID', ntka_compID='$ntka_compID', 
	// 							ntka_branchID='$ntka_branchID' WHERE ntka_id='$ntka_ntkaID'";
	// 			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

	// 		}

	// 	// }else{

	// 	// 	$q_notification = "UPDATE notification_timekeepingactivities SET ntka_mposID='$ntka_mposID' WHERE ntka_id='$ntka_ntkaID'";
	// 	// 	$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());

	// 	}

	// 	$q_altermposit 	= "SELECT COUNT(*) FROM employmentposition WHERE epos_compID='$ntka_compID' and epos_mposID='$epos_mposID' and 
	// 					(epos_headmposID='$ntka_mposID' or epos_deputymposID='$ntka_mposID')"; 
	// 	$r_altermposit 	= mysqli_query($conhris,$q_altermposit) or die(mysql_error());
	// 	$d_altermposit 	= mysqli_fetch_row($r_altermposit);

	// 	if($d_altermposit[0] == 0){

	// 		if($ntka_ntally == 1){
	// 			$q_empposition 	= "UPDATE employmentposition SET epos_headmposID='$ntka_mposID', epos_modifiedBy='$modifiedBy', 
	// 							epos_modifiedAt='$modifiedAt' WHERE epos_compID='$ntka_compID' and epos_mposID='$epos_mposID'";
	// 			$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
	// 		}else if($ntka_ntally == 2){
	// 			$q_empposition 	= "UPDATE employmentposition SET epos_deputymposID='$ntka_mposID', epos_modifiedBy='$modifiedBy', 
	// 							epos_modifiedAt='$modifiedAt' WHERE epos_compID='$ntka_compID' and epos_mposID='$epos_mposID'";
	// 			$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
	// 		}
	// 	}

	// 	echo "altered";

	// }

	if($master_key === 'idmodalactivitychangeofdesignationRemoveConfirmationEvent'){
		
		$ntka_ntally 	= $_POST['ntka_ntally'];
		$ntka_compID 	= $_POST['ntka_compID'];
		$ntka_branchID 	= $_POST['ntka_branchID'];

		$ntka_EmpID 	= $_POST['ntka_EmpID'];
		$epos_mposID 	= $_POST['epos_mposID'];

		if($ntka_ntally == 1){
			$q_empposition 	= "UPDATE employmentposition SET epos_headmposID='0', epos_modifiedBy='$modifiedBy', 
							epos_modifiedAt='$modifiedAt' WHERE epos_compID='$ntka_compID' and epos_mposID='$epos_mposID'";
			$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
		}else if($ntka_ntally == 2){
			$q_empposition 	= "UPDATE employmentposition SET epos_deputymposID='0', epos_modifiedBy='$modifiedBy', 
							epos_modifiedAt='$modifiedAt' WHERE epos_compID='$ntka_compID' and epos_mposID='$epos_mposID'";
			$r_empposition 	= mysqli_query($conhris,$q_empposition) or die(mysql_error());
		}

		echo "altered";

	}

	if($master_key === 'changeapproval'){
		
		$ntka_taID 		= $_POST['ntka_taID'];
		$ntka_mtkaID 	= $_POST['ntka_mtkaID'];
		$ntka_id 		= 0;
		$ntka_mposID 	= 0;
		$ntka_compID 	= 0;
		$ntka_mposName 	= "UNKNOW DESIGNATION";
		$positionID 	= $_POST['position'];
		$counter 		= 0;

		if($positionID != 0){

			$q_notification = "SELECT * FROM notification_timekeepingactivities as ntka, masterfile_position as mpos WHERE 
							ntka.ntka_mposID=mpos.mpos_id and ntka.ntka_taID='$ntka_taID' and ntka.ntka_mtkaID='$ntka_mtkaID' 
							order by ntka_id asc";
			$r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
			$d_notification = mysqli_num_rows($r_notification);
			if($d_notification > 0 ){
				while($d_notification = mysqli_fetch_assoc($r_notification)) {
					
					$ntka_mposID 	= $d_notification['ntka_mposID'];
					$ntka_mposName 	= strtoupper($d_notification['mpos_particular']);
					
					if($positionID == $ntka_mposID){
						$counter 		= $counter + 1;
						$ntka_id 		= $d_notification['ntka_id'];
						$ntka_compID 	= $d_notification['ntka_compID'];
						$positionID 	= $ntka_mposID;
					}
					
				}
			}

			$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$positionID'";
			$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
			$d_mposition = mysqli_num_rows($r_mposition);
			if($d_mposition > 0 ){
				while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
					$ntka_mposID 	= $d_mposition['mpos_id'];
					$ntka_mposName 	= strtoupper($d_mposition['mpos_particular']);
				}
			}

		}
			

		// $q_notification = "SELECT * FROM notification_timekeepingactivities as ntka, masterfile_position as mpos WHERE 
		// 				ntka.ntka_mposID=mpos.mpos_id and ntka.ntka_taID='$ntka_taID' and ntka.ntka_mtkaID='$ntka_mtkaID' 
		// 				order by ntka_id asc limit 0,1";
		// $r_notification = mysqli_query($conhris,$q_notification) or die(mysql_error());
		// $d_notification = mysqli_num_rows($r_notification);
		// if($d_notification > 0 ){
		// 	while($d_notification = mysqli_fetch_assoc($r_notification)) {
				
		// 		$ntka_id 		= $d_notification['ntka_id'];
		// 		$ntka_compID 	= $d_notification['ntka_compID'];
		// 		$ntka_mposID 	= $d_notification['ntka_mposID'];
		// 		$ntka_mposName 	= strtoupper($d_notification['mpos_particular']);

		// 		$q_rcount 	= "SELECT COUNT(*), ntka_id FROM notification_timekeepingactivities WHERE ntka_taID='$ntka_taID' and 
		// 					ntka_mtkaID='$ntka_mtkaID' and ntka_mposID='$positionID'"; 
		// 		$r_rcount 	= mysqli_query($conhris,$q_rcount) or die(mysql_error());
		// 		$d_rcount 	= mysqli_fetch_row($r_rcount);

		// 		if($d_rcount[0] != 0){
		// 			$ntka_id = $d_rcount[1];
		// 		}

		// 		$q_mposition = "SELECT * FROM masterfile_position WHERE mpos_id='$positionID'";
		// 		$r_mposition = mysqli_query($conhris,$q_mposition) or die(mysql_error());
		// 		$d_mposition = mysqli_num_rows($r_mposition);
		// 		if($d_mposition > 0 ){
		// 			while($d_mposition = mysqli_fetch_assoc($r_mposition)) {
		// 				$ntka_mposID 	= $d_mposition['mpos_id'];
		// 				$ntka_mposName 	= strtoupper($d_mposition['mpos_particular']);
		// 			}
					
		// 		}
				
		// 	}

		// }



		echo $ntka_id.'*+*+*'.$ntka_mposID.'*+*+*'.$ntka_mposName.'*+*+*'.$counter;

	}


	include("conn_close.php");
	
 ?>