<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenow 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];

	if($master_key === 'genderList'){

		$getYear  		= date('Y');
		$mgcgroupTotal 	= 0;

		echo '

			<thead>
                <tr class="table-dark">
                    <th>Company Name</th>
                    <th style="text-align:center; width:10%">FEMALE</th>
                    <th style="text-align:center; width:10%">MALE</th>
                    <th style="text-align:center; width:10%">LGBT</th>
                    <th class="text-center" style="width:10%">TALLY</th>
               </tr>
            </thead>

		';


		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";
		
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

			$q_company = "SELECT * FROM company WHERE comp_id in ('$selected_id') and comp_status='active'";
	 	
		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {

				
				$comp_id 		= $d_company['comp_id'];
				$comp_name 		= strtoupper($d_company['comp_name']);

				$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
								and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) 
								and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id'";
				$r_mgcgroupCnt 	= mysqli_query($conhris,$q_mgcgroupCnt) or die(mysql_error());
				$d_mgcgroupCnt 	= mysqli_fetch_row($r_mgcgroupCnt);
				$mgcgroupActive = $d_mgcgroupCnt[0];
				$mgcgroupTotal 	= $mgcgroupTotal + $mgcgroupActive;

				echo '
					<tr>
						<td>
	                        <div class="d-flex gap-2 align-items-center" width="25%">
	                            <div class="flex-grow-1">
	                            	'.$comp_name.'
	                            </div>
	                        </div>
	                    </td>';

	                    $totalEmployee = 0;
	                    
	                    $q_meGender = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
									masterfile_position as mpos, employmentstatus as emps, branch as br, 
									company as com, employmentworkstatus as empws WHERE emps.emps_mesID=1 and 
									me.me_empsID=emps.emps_id and me.me_empwsID=empws.empws_id and me.me_gender='Female' and 
									me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id'"; 
						$r_meGender = mysqli_query($conhris,$q_meGender) or die(mysql_error());
						$d_meGender = mysqli_fetch_row($r_meGender);

						$totalEmployee = $totalEmployee + $d_meGender[0];

						if($d_meGender[0] == 0){

							echo '<td style="text-align:center; width: 10%"></td>';

						}else{

							$getTotalActive = $d_meGender[0] / $mgcgroupActive;
							$getTPercentage = $getTotalActive * 100;
							$getFPercentage = number_format($getTPercentage, 1).'%';

							echo '

								<td style="text-align:center; width: 10%">
									<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$comp_name.' Female">
			                            <a href="#searchFemale='.$d_meGender[0].'total" class="d-block text-body p-1 px-2" 
			                            	id="totalEmpGender*+*+*'.
			                            	$comp_id.'*+*+*Male*+*+*'.
			                            	ucwords(strtolower($comp_name)).' Female '.$getYear.'">
			                            	<span class="badge bg-success text-white status">'.$d_meGender[0].'</span>
			                            	<span class="badge bg-primary text-white status">'.$getFPercentage.'</span>
			                            </a>
			                        </div>
								</td>

							';

						}

						$q_meGender = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
									masterfile_position as mpos, employmentstatus as emps, branch as br, 
									company as com, employmentworkstatus as empws WHERE emps.emps_mesID=1 and 
									me.me_empsID=emps.emps_id and me.me_empwsID=empws.empws_id and me.me_gender='Male' and 
									me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id'"; 
						$r_meGender = mysqli_query($conhris,$q_meGender) or die(mysql_error());
						$d_meGender = mysqli_fetch_row($r_meGender);

						$totalEmployee = $totalEmployee + $d_meGender[0];

						if($d_meGender[0] == 0){

							echo '<td style="text-align:center; width: 10%"></td>';

						}else{

							$getTotalActive = $d_meGender[0] / $mgcgroupActive;
							$getTPercentage = $getTotalActive * 100;
							$getFPercentage = number_format($getTPercentage, 1).'%';

							echo '

								<td style="text-align:center; width: 10%">
									<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$comp_name.' Male">
			                            <a href="#searchMale='.$d_meGender[0].'total" class="d-block text-body p-1 px-2" 
			                            	id="totalEmpGender*+*+*'.
			                            	$comp_id.'*+*+*Male*+*+*'.
			                            	ucwords(strtolower($comp_name)).' Male '.$getYear.'">
			                            	<span class="badge bg-success text-white status">'.$d_meGender[0].'</span>
			                            	<span class="badge bg-primary text-white status">'.$getFPercentage.'</span>
			                            </a>
			                        </div>
								</td>

							';

						}

						$q_meGender = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
									masterfile_position as mpos, employmentstatus as emps, branch as br, 
									company as com, employmentworkstatus as empws WHERE emps.emps_mesID=1 and 
									me.me_empsID=emps.emps_id and me.me_empwsID=empws.empws_id and me.me_gender='LGBT' and 
									me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id'"; 
						$r_meGender = mysqli_query($conhris,$q_meGender) or die(mysql_error());
						$d_meGender = mysqli_fetch_row($r_meGender);

						$totalEmployee = $totalEmployee + $d_meGender[0];

						if($d_meGender[0] == 0){

							echo '<td style="text-align:center; width: 10%"></td>';

						}else{

							$getTotalActive = $d_meGender[0] / $mgcgroupActive;
							$getTPercentage = $getTotalActive * 100;
							$getFPercentage = number_format($getTPercentage, 1).'%';

							echo '

								<td style="text-align:center; width: 10%">
									<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$comp_name.' LGBT">
			                            <a href="#searchLGBT='.$d_meGender[0].'total" class="d-block text-body p-1 px-2" 
			                            	id="totalEmpGender*+*+*'.
			                            	$comp_id.'*+*+*LGBT*+*+*'.
			                            	ucwords(strtolower($comp_name)).' LGBT '.$getYear.'">
			                            	<span class="badge bg-success text-white status">'.$d_meGender[0].'</span>
			                            	<span class="badge bg-primary text-white status">'.$getFPercentage.'</span>
			                            </a>
			                        </div>
								</td>

							';

						}


						if($totalEmployee == 0){

							echo '<td style="text-align:center; width: 10%"></td>';

						}else{

							echo '

								<td style="text-align:center; width: 10%" >
									<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$comp_name.' Active">
			                            <a href="#searchGender='.$totalEmployee.'total" class="d-block text-body p-1 px-2" 
			                            	id="totalEmpGender*+*+*'.
			                            	$comp_id.'*+*+*total*+*+*'.
			                            	ucwords(strtolower($comp_name)).' Active '.$getYear.'">
			                            	<span class="badge bg-success text-white status">'.$totalEmployee.'</span>
			                            </a>
			                        </div>
								</td>

							';

						}

	                echo '</tr>

	            ';

	    	}

		}else{

			echo '
				<tr>
					<td colspan="2" class="text-center">
                        <div class="d-flex gap-2 align-items-center" width="25%">
                            <div class="flex-grow-1">
                            	NO DATA FOUND
                            </div>
                        </div>
                    </td>
                </tr>
            ';

		}

		echo '*#*#*'.$mgcgroupTotal;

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