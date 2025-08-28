<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenow 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];

	if($master_key === 'companyWorkplaceGenerationList'){

		echo '

			<thead>
                <tr>
                    <th width="25%">Company Name</th>';

                    $q_mgenAge = "SELECT * from masterfile_generationage WHERE mga_status='active'";
					$r_mgenAge = mysqli_query($conhris,$q_mgenAge) or die(mysql_error());
					$d_mgenAge = mysqli_num_rows($r_mgenAge);
					if($d_mgenAge > 0 ){
						while($d_mgenAge = mysqli_fetch_assoc($r_mgenAge)) {
							echo '<th style="text-align:center;">'.strtoupper($d_mgenAge['mga_particular']).' ('.strtoupper($d_mgenAge['mga_yearStart']).'-'.strtoupper($d_mgenAge['mga_yearEnd']).')</th>';
						}
					}
					echo '<th style="text-align:center;">TOTAL</th>';
                echo'</tr>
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
	                    $q_mgenAge = "SELECT * from masterfile_generationage WHERE mga_status='active'";
						$r_mgenAge = mysqli_query($conhris,$q_mgenAge) or die(mysql_error());
						$d_mgenAge = mysqli_num_rows($r_mgenAge);
						if($d_mgenAge > 0 ){
							while($d_mgenAge = mysqli_fetch_assoc($r_mgenAge)) {

								$mga_id 		= $d_mgenAge['mga_id'];
								$mga_yearStart 	= $d_mgenAge['mga_yearStart'];
								$mga_yearEnd 	= $d_mgenAge['mga_yearEnd'];

								$q_empCount = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
											masterfile_position as mpos, employmentstatus as emps, branch as br, 
											company as com, employmentworkstatus as empws WHERE emps.emps_mesID IN (1,21) and 
											me.me_empsID=emps.emps_id and me.me_empwsID=empws.empws_id and (DATE_FORMAT(me.me_birthDate,'%Y') 
											between '$mga_yearStart' and '$mga_yearEnd') and me.me_empdID=empd.empd_id and 
											empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) and empd.empd_branchID=br.branch_id 
											and br.comp_id=com.comp_id and com.comp_id='$comp_id'"; 
								$r_empCount = mysqli_query($conhris,$q_empCount) or die(mysql_error());
								$d_empCount = mysqli_fetch_row($r_empCount);

								$totalEmployee = $totalEmployee + $d_empCount[0];

								if($d_empCount[0] == 0){
									echo '<td style="text-align:center;">-</td>';
								}else{
									echo '<td style="text-align:center;">'.$d_empCount[0].'</td>';
								}
								
							}
						}

						echo '<td style="text-align:center;">'.$totalEmployee.'</td>';

	                echo '</tr>

	            ';

	    	}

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