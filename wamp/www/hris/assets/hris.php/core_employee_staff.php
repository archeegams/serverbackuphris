<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenow 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$comp_id 			= $_SESSION['company_id'];
	$branch_id 			= $_SESSION['branch_id'];
	$config_category 	= $_SESSION['config_category'];
	$mpos_id 			= $_SESSION['user_PositionID'];


	if($master_key === 'idEmployeeStaff'){

		$idEmployeeStaffSearch = $_POST['idEmployeeStaffSearch'];

		if($config_area === "mgc"){

			$q_countActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentposition as epos, employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and 
							emps.emps_mesID=1 and me.me_mecID in (1,4) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
							and mpos.mpos_id=epos.epos_mposID and (epos.epos_headmposID='$mpos_id' or epos.epos_deputymposID='$mpos_id') and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
							(me.LName LIKE '%".$idEmployeeStaffSearch."%' or me.FName LIKE '%".$idEmployeeStaffSearch."%') 
							order by emps.emps_periodDate desc limit 0,60";
				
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

			if($config_category === "corporatemanager" 
				|| $config_category === "boardofdirector" 
					|| $config_category === "boardofdirector"
						|| $config_category === "hrmanager"){

				$q_countActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentposition as epos, employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
								and emps.emps_mesID=1 and me.me_mecID in (1,4) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
								and mpos.mpos_id=epos.epos_mposID and (epos.epos_headmposID='$mpos_id' or epos.epos_deputymposID='$mpos_id') and 
								empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
								epos.epos_compID in ('$selected_id') and (me.LName LIKE '%".$idEmployeeStaffSearch."%' or me.FName LIKE '%".$idEmployeeStaffSearch."%') 
								order by emps.emps_periodDate desc limit 0,60"; 

			}else{
				

				$q_countActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentposition as epos, employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
								and emps.emps_mesID=1 and me.me_mecID in (1,4) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
								and mpos.mpos_id=epos.epos_mposID and (epos.epos_headmposID='$mpos_id' or epos.epos_deputymposID='$mpos_id') and 
								empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
								com.comp_id in ('$selected_id') and epos.epos_compID in ('$selected_id') and 
								(me.LName LIKE '%".$idEmployeeStaffSearch."%' or me.FName LIKE '%".$idEmployeeStaffSearch."%') 
								order by emps.emps_periodDate desc limit 0,60"; 

			}

		}

		
		$r_countActive 	= mysqli_query($conhris,$q_countActive) or die(mysql_error());
		$d_countActive 	= mysqli_fetch_row($r_countActive);
		$TcountActive 	= $d_countActive[0];

		if($TcountActive == 0){
			$height = "230";
		}else if($TcountActive <= 10){
			$height = $TcountActive * 58.6;
		}else{
			$height = "586";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			if($config_area === "mgc"){

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentposition as epos, employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID=1 and me.me_mecID in (1,4) and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
							and mpos.mpos_id=epos.epos_mposID and (epos.epos_headmposID='$mpos_id' or epos.epos_deputymposID='$mpos_id') and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
							(me.LName LIKE '%".$idEmployeeStaffSearch."%' or me.FName LIKE '%".$idEmployeeStaffSearch."%') 
							order by emps.emps_periodDate desc limit 0,60"; 
					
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

				if($config_category === "corporatemanager" 
					|| $config_category === "boardofdirector" 
						|| $config_category === "boardofdirector"
							|| $config_category === "hrmanager"){

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentposition as epos, employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
								and emps.emps_mesID=1 and me.me_mecID in (1,4) and me.me_empdID=empd.empd_id and 
								empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and 
								(epos.epos_headmposID='$mpos_id' or epos.epos_deputymposID='$mpos_id') and empd.empd_branchID=br.branch_id and 
								br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and epos.epos_compID in ('$selected_id') and 
								(me.LName LIKE '%".$idEmployeeStaffSearch."%' or me.FName LIKE '%".$idEmployeeStaffSearch."%') 
								order by emps.emps_periodDate desc limit 0,60";

				}else{
					

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentposition as epos, employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
								and emps.emps_mesID=1 and me.me_mecID in (1,4) and me.me_empdID=empd.empd_id and 
								empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and 
								(epos.epos_headmposID='$mpos_id' or epos.epos_deputymposID='$mpos_id') and empd.empd_branchID=br.branch_id and 
								br.branch_id='$branch_id' and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
								epos.epos_compID in ('$selected_id') and (me.LName LIKE '%".$idEmployeeStaffSearch."%' or 
								me.FName LIKE '%".$idEmployeeStaffSearch."%') order by emps.emps_periodDate desc limit 0,60";

				}

			}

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
					$comp_name 		= $d_employee['comp_name'];
					$branch_name 	= $d_employee['branch_name'];
					$me_emprID 		= $d_employee['me_emprID'];
					$me_appID 		= $d_employee['me_appID'];
					$me_gender 		= $d_employee['me_gender'];
					$me_mecID 		= $d_employee['me_mecID'];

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


					$q_empCivilStatus 	= "SELECT * FROM masterfile_civilstatus WHERE mcs_id='$me_mecID'";
					$r_empCivilStatus 	= mysqli_query($conhris,$q_empCivilStatus) or die(mysql_error());
					$d_empCivilStatus 	= mysqli_num_rows($r_empCivilStatus);
					if($d_empCivilStatus > 0 ){
						while($d_empCivilStatus = mysqli_fetch_assoc($r_empCivilStatus)) {
							$getCivilStatus = $d_empCivilStatus['mcs_particular'];
				    	}
					}else{
						$getCivilStatus = "Single";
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
	                                <a href="#'.$EmpID.'" 
	                                	id="idEmployee*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'*+*+*'.strtoupper($comp_name).'*+*+*'.$branch_name.'*+*+*'.$getempRate.'*+*+*'.$me_gender.'*+*+*'.$getCivilStatus.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.strtoupper($getName).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.$comp_name.', '.$branch_name.' • '.$positionName.'</div>
	                            </div>';

	                            echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Profile">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="idStaffProfile*+*+*'.$EmpID.'*+*+*'.strtoupper($getName).'*+*+*'.$getwrkstatus.'*+*+*'.$imagesource.'*+*+*'.$positionName.'*+*+*'.$getEmpStatus.'*+*+*'.$me_companyID.'*+*+*'.$me_appID.'*+*+*'.$mes_particular.'*+*+*'.strtoupper($comp_name).'*+*+*'.$branch_name.'*+*+*'.$getempRate.'*+*+*'.$me_gender.'*+*+*'.$getCivilStatus.'" class="p-0">
			                            	<i class="ri-user-smile-line text-success align-bottom me-1"></i>
			                            </a>
			                        </div>

		                    	';

	                        echo '</div>
	                    </li>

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
































	if($master_key === 'search_auth'){

		$searchKeyword 	= $_POST['searchKeyword'];

		if($config_area === "mgc"){

			$q_hris = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
					br.comp_id=com.comp_id and (me.FName LIKE '%".$searchKeyword."%' or 
					me.LName LIKE '%".$searchKeyword."%' or me.CallSign LIKE '%".$searchKeyword."%' 
					or me.MName LIKE '%".$searchKeyword."%') order by emps.emps_periodDate desc limit 0,9";
		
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

			$q_hris = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
					empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in 
					('$selected_id') and (me.FName LIKE '%".$searchKeyword."%' or me.LName 
					LIKE '%".$searchKeyword."%' or me.CallSign LIKE '%".$searchKeyword."%' 
					or me.MName LIKE '%".$searchKeyword."%') order by emps.emps_periodDate desc limit 0,9";
	 	
		}

		// emps.emps_mesID='1' and 
		// $q_hris = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
		// 		masterfile_position as mpos, employmentstatus as emps, branch as br, 
		// 		company as com WHERE me.me_empsID=emps.emps_id and 
		// 		me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and 
		// 		empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
		// 		br.comp_id=com.comp_id and (me.FName LIKE '%".$searchKeyword."%' or 
		// 		me.LName LIKE '%".$searchKeyword."%' or me.CallSign LIKE '%".$searchKeyword."%' 
		// 		or me.MName LIKE '%".$searchKeyword."%') order by emps.emps_periodDate desc limit 0,9";
		$r_hris = mysqli_query($conhris,$q_hris) or die(mysql_error());
		$d_hris = mysqli_num_rows($r_hris);
		if($d_hris > 0 ){
			while($d_hris = mysqli_fetch_assoc($r_hris)) {

				$me_empsID 		= $d_hris['me_empsID'];
				$end_year 		= date('Y', strtotime($d_hris['emps_periodDate']));
				$activeid 		= $d_hris['emps_mesID'];
				$profileid 		= $d_hris['EmpID'];
				$applicantid 	= $d_hris['me_appID'];

				$q_cleared 	= "SELECT * from employmentdocument WHERE empdoc_appID='$applicantid' 
							and empdoc_particular='Cleared' and empdoc_stat='Company Certificate'";
				$r_cleared 	= mysqli_query($conhris,$q_cleared) or die(mysql_error());
				$d_cleared 	= mysqli_num_rows($r_cleared);
				if($d_cleared > 0 ){
					while($d_cleared = mysqli_fetch_assoc($r_cleared)) {
						$cleared = "CLEARED";
					}
				}else{

					$cleared = "UNCLEARED";
				}

				$q_empstat 	= "SELECT mes.mes_particular from employmentstatus as emps, 
							masterfile_employmentstatus as mes WHERE emps.emps_mesID=mes.mes_id and 
							emps.emps_id='$me_empsID'";
				$r_empstat 	= mysqli_query($conhris,$q_empstat) or die(mysql_error());
				$d_empstat 	= mysqli_num_rows($r_empstat);
				if($d_empstat > 0 ){
					while($d_empstat = mysqli_fetch_assoc($r_empstat)) {
						$gettempid = $d_empstat['mes_particular'];
					}
				}

				if($gettempid === 'Active' || $gettempid === 'Transferred'){

					$empstatus = '<span class="badge bg-success">'.$gettempid.'</span><br/>'.strtoupper(date("YMd", strtotime($d_hris['emps_periodDate'])));

				}else{

					$empstatus = '<span class="badge bg-danger">'.$gettempid.'</span><br/>'.strtoupper(date("YMd", strtotime($d_hris['emps_periodDate'])));

				}

				if($d_hris['CallSign'] === '*'){

					$CallSign = ' ';

				}else{

					$CallSign = strtoupper($d_hris['CallSign']);

				}

				$fullname 	= $d_hris['FName'].' '.$d_hris['MName'].' '.$d_hris['LName'];
				$allname 	= strtoUpper($fullname);
				$hired_year = date('Y', strtotime($d_hris['emps_periodDate']));

				$src = "http://127.0.0.1/motormate_hrms/".$d_hris['me_imageLink'];
				if (@getimagesize($src)) {

					$imagesource = "../../motormate_hrms/".$d_hris['me_imageLink'];

				}else{

					$imagesource = "../../motormate_hrms/dist/img/temp.png";

				}
				echo '<tr>
						<td>
	                        <div class="d-flex gap-2 align-items-center" width="25%">
	                            <div class="flex-shrink-0">
	                                <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle" />
	                            </div>
	                            <div class="flex-grow-1">
	                                '.$d_hris['FName'].' '.$d_hris['MName'].' '.$d_hris['LName'].'<br/>
	                                CallSign : '.$CallSign.'
	                            </div>
	                        </div>
	                    </td>
	                    <td width="12%" style="text-align:center;">
	                    	'.$d_hris['me_companyID'].'<br/>
	                    	BIO# '.$d_hris['EmpID'].'</td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="22%">
	                            <div class="flex-grow-1">
	                                '.strtoupper($d_hris['comp_name']).'<br/>
	                                '.$d_hris['branch_name'].'
	                            </div>
	                        </div>
	                    </td>
	                    <td style="text-align:center;">
	                        <div class="d-flex gap-2 align-items-center" width="20%">
	                            <div class="flex-grow-1">
	                                '.$d_hris['mpos_particular'].'<br/>
	                                +63 '.$d_hris['me_mobileNumber'].'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="20%">
	                            <div class="flex-grow-1" style="text-align:center">
	                                '.$empstatus.'
	                            </div>
	                        </div>
	                    </td>
	                    <td style="text-align:center;">
	                    	<button class="btn btn-sm btn-subtle-success" id="profile*+*+*'.$profileid.'*+*+*'.$applicantid.'">
	                    		<i class="ri-user-smile-line align-bottom me-1"></i> Profile
	                    	</button>
	                    </td>
	                </tr>';
                // <td class="text-primary"><i class="ri-refresh-line fs-xl align-middle"></i> Refunded</td>
				// <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="Profile" id="'.$d_hris['EmpID'].'--'.$hired_year.'--'.$end_year.'--'.$activeid.'--profile--'.$fullname.'--'.$d_hris['app_id'].'" data-original-title="Profile"><i class="fa fa-user"></i>
				// 		</button>

	    	}

		}else{
			
			$q_count = "SELECT COUNT(*) FROM masterfile_employee"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);
			echo $d_count[0];

		}	

	}

	if($master_key === 'profile_auth'){

		$profile_key 			= $_POST['profile_key'];
		$profile_id 			= $_POST['profile_id'];
		$auth_Appid 			= $_POST['auth_Appid'];
		$_SESSION['profile_id'] 	= $profile_id;
		$_SESSION['profile_Appid'] 	= $auth_Appid;
		echo $_SESSION['profile_id'];

	}

	include("conn_close.php");
	
 ?>