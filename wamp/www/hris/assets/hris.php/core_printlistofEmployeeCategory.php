<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$printmecKey 		= $_SESSION['printmecKey'];
	$printmecID 		= $_SESSION['printmecID'];
	$printmecName 		= $_SESSION['printmecName'];
	$cardprintOption 	= $_SESSION['cardprintOption'];

	if($master_key === 'employeeList'){

		$empCounter 	= 0;

		if($cardprintOption === "category"){

			if($config_area === "mgc"){

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
							and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID='$printmecID' 
							and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id order by me.LName asc";
				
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
							and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID='$printmecID' 
							and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') order by me.LName asc";

			}

		}else{


			if($printmecKey === "totalActive"){

				if($config_area === "mgc"){

					// $q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					// 			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
					// 			and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
					// 			empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id order by me.LName asc";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentstatus as emps WHERE me.me_empsID=emps.emps_id and 
								emps.emps_mesID=1 order by me.LName asc";
					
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

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
								and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
								empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') order by me.LName asc";

				}

			}else if($printmecKey === "totalRegular"){

				if($config_area === "mgc"){

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
								and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
								empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and empws.empws_metID=4 and me.me_mecID IN (1, 4) order by me.LName asc";
					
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

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
								and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
								and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
								empws.empws_metID=4 and me.me_mecID IN (1, 4) order by me.LName asc";

				}

			}else if($printmecKey === "totalSalesOperationShare"){

				if($config_area === "mgc"){

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentposition as epos, employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE 
								me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
								and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and epos.epos_mpostID=2 and empd.empd_branchID=br.branch_id 
								and br.comp_id=com.comp_id and epos.epos_compID=com.comp_id and me.me_mecID IN (1) order by me.LName asc";
					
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

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentposition as epos, employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE 
								me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
								and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and epos.epos_mpostID=2 and empd.empd_branchID=br.branch_id 
								and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and epos.epos_compID in ('$selected_id') and me.me_mecID IN (1) 
								order by me.LName asc";

				}

			}else if($printmecKey === "totalSupportGroupShare"){

				if($config_area === "mgc"){

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentposition as epos, employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE 
								me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
								and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and epos.epos_mpostID=1 and empd.empd_branchID=br.branch_id 
								and br.comp_id=com.comp_id and epos.epos_compID=com.comp_id and me.me_mecID IN (1) order by me.LName asc";
					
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

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentposition as epos, employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE 
								me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
								and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and epos.epos_mpostID=1 and empd.empd_branchID=br.branch_id 
								and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and epos.epos_compID in ('$selected_id')and me.me_mecID IN (1) 
								order by me.LName asc";

				}

			}

		}
			

		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$empCounter 	= $empCounter + 1;
				$me_empsID 		= $d_employee['me_empsID'];
				$hiredDate 		= strtoupper(date("YMd", strtotime($d_employee['emps_periodDate'])));
				$me_empdID 		= $d_employee['me_empdID'];
				$me_empwsID 	= $d_employee['me_empwsID'];
				$activeid 		= $d_employee['emps_mesID'];
				$profileid 		= $d_employee['EmpID'];
				$applicantid 	= $d_employee['me_appID'];
				$me_companyID 	= $d_employee['me_companyID'];
				$mecID 			= $d_employee['me_mecID'];

				$q_empCategory 	= "SELECT * from masterfile_employmentcategory WHERE mec_id='$mecID'";
				$r_empCategory 	= mysqli_query($conhris,$q_empCategory) or die(mysql_error());
				$d_empCategory 	= mysqli_num_rows($r_empCategory);
				if($d_empCategory > 0 ){
					while($d_empCategory = mysqli_fetch_assoc($r_empCategory)) {
						$EmploymentCategory = $d_empCategory['mec_particular'];
					}
				}else{
					$EmploymentCategory = "Error";
				}

				$q_designation 	= "SELECT * from employmentdesignation as empd, masterfile_position as mpos WHERE empd.empd_mposID=mpos.mpos_id and 
								empd.empd_id='$me_empdID'";
				$r_designation 	= mysqli_query($conhris,$q_designation) or die(mysql_error());
				$d_designation 	= mysqli_num_rows($r_designation);
				if($d_designation > 0 ){
					while($d_designation = mysqli_fetch_assoc($r_designation)) {
						$DesignationPosition = $d_designation['mpos_particular'];
					}
				}else{
					$DesignationPosition = "Error";
				}

				$q_workStatus 	= "SELECT * from employmentworkstatus as empws, masterfile_employmenttype as met WHERE empws.empws_metID=met.met_id and 
								empws.empws_id='$me_empwsID' and met.met_status='active'";
				$r_workStatus 	= mysqli_query($conhris,$q_workStatus) or die(mysql_error());
				$d_workStatus 	= mysqli_num_rows($r_workStatus);
				if($d_workStatus > 0 ){
					while($d_workStatus = mysqli_fetch_assoc($r_workStatus)) {
						$workStatusType = strtoupper($d_workStatus['met_particular']);
					}
				}else{
					$workStatusType = "Error";
				}

				$q_compBranch 	= "SELECT * from employmentdesignation as empd, branch as ba, company as comp WHERE empd.empd_branchID=ba.branch_id 
								and ba.comp_id=comp.comp_id and empd.empd_id='$me_empdID'";
				$r_compBranch 	= mysqli_query($conhris,$q_compBranch) or die(mysql_error());
				$d_compBranch 	= mysqli_num_rows($r_compBranch);
				if($d_compBranch > 0 ){
					while($d_compBranch = mysqli_fetch_assoc($r_compBranch)) {
						$CompanyBranch = $d_compBranch['comp_name'].', '.$d_compBranch['branch_name'];
					}
				}else{
					$CompanyBranch = "Error";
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

				
				if($d_employee['CallSign'] === '*' || $d_employee['CallSign'] === ''){

					$CallSign = '';

				}else{

					$CallSign = ' ('.strtoupper($d_employee['CallSign']).')';

				}

				if($d_employee['MName'] === ""){
					$fullname = $d_employee['FName'].' '.$d_employee['LName'];
				}else{
					$fullname = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
				}
				// $fullname 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
				$allname 	= strtoUpper($fullname);
				$hired_year = date('Y', strtotime($d_employee['emps_periodDate']));
				echo '

					<tr>
						<td>
	                        <div class="d-flex gap-2 align-items-center" width="2%">
	                            <div class="flex-grow-1" style="text-align:center">
	                                '.$empCounter.'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="25%">
	                            <div class="flex-grow-1">
	                                '.$fullname.''.$CallSign.'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="10%">
	                            <div class="flex-grow-1" style="text-align:center">
	                                '.strtoupper(date("Y-m-d", strtotime($d_employee['emps_periodDate']))).'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="20%">
	                            <div class="flex-grow-1">
	                                '.$CompanyBranch.'
	                            </div>
	                        </div>
	                    </td>
	                    <td class="text-danger">
	                        <div class="d-flex gap-2 align-items-center" width="20%">
	                            <div class="flex-grow-1">
	                                '.$DesignationPosition.'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="11%">
	                            <div class="flex-grow-1" style="text-align:center">'.$workStatusType.'
	                            </div>
	                        </div>
	                    </td>
	                    
	                </tr>
	            ';


	    	}

		}	

	}

	include("conn_close.php");
	
 ?>