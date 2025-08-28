<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenow 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];

	if($master_key === 'plantillalist'){

		$getYear  		= date('Y');
		$mgcgroupTotal 	= 0;

		echo '

			<thead>
                <tr class="table-dark">
                    <th >Company Name</th>';

                    $q_mempType = "SELECT * from masterfile_employmenttype WHERE met_status='active'";
					$r_mempType 	= mysqli_query($conhris,$q_mempType) or die(mysql_error());
					$d_mempType 	= mysqli_num_rows($r_mempType);
					if($d_mempType > 0 ){
						while($d_mempType = mysqli_fetch_assoc($r_mempType)) {
							echo '<th style="text-align:center; width:10%">'.strtoupper($d_mempType['met_particular']).'</th>';
						}
					}
					
					echo '<th class="text-end" style="width:10%">TALLY</th>';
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

	                    $q_mempType = "SELECT * from masterfile_employmenttype WHERE met_status='active'";
						$r_mempType = mysqli_query($conhris,$q_mempType) or die(mysql_error());
						$d_mempType = mysqli_num_rows($r_mempType);
						if($d_mempType > 0 ){
							while($d_mempType = mysqli_fetch_assoc($r_mempType)) {

								$met_id 		= $d_mempType['met_id'];
								$met_particular = $d_mempType['met_particular'];
								$q_MWorkStatus 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
												employmentstatus as emps, branch as br, company as com, employmentworkstatus as empws WHERE emps.emps_mesID=1 
												and me.me_empsID=emps.emps_id and me.me_empwsID=empws.empws_id and empws.empws_metID='$met_id' and 
												me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) and 
												empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id'"; 
								$r_MWorkStatus = mysqli_query($conhris,$q_MWorkStatus) or die(mysql_error());
								$d_MWorkStatus = mysqli_fetch_row($r_MWorkStatus);

								if($d_MWorkStatus[0] == 0){

									echo '<td style="text-align:center; width: 10%"></td>';

								}else{

									$getTotalActive = $d_MWorkStatus[0] / $mgcgroupActive;
									$getTPercentage = $getTotalActive * 100;
									$getFPercentage = number_format($getTPercentage, 1).'%';

									echo '

										<td style="text-align:center; width: 10%">
											<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$comp_name.' '.ucwords(strtolower($met_particular)).'">
					                            <a href="#search'.ucwords(strtolower($met_particular)).'='.$comp_id.''.$met_id.'" class="d-block text-body p-1 px-2" 
					                            	id="totalEmpType*+*+*'.
					                            	$comp_id.'*+*+*'.
					                            	$met_id.'*+*+*'.
					                            	ucwords(strtolower($comp_name)).' '.ucwords(strtolower($met_particular)).' '.$getYear.'">
					                            	<span class="badge bg-success text-white status">'.$d_MWorkStatus[0].'</span>
					                            	<span class="badge bg-primary text-white status">'.$getFPercentage.'</span>
					                            </a>
					                        </div>
										</td>

									';

								}
								
							}
						}

						if($mgcgroupActive == 0){

							echo '<td style="text-align:center; width: 10%"></td>';

						}else{

							echo '

								<td class="text-end" style="width: 10%">
									<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$comp_name.' Employee">
			                            <a href="#searchTally='.$comp_id.'Active" class="d-block text-body p-1 px-2" 
			                            	id="totalEmpType*+*+*'.
			                            	$comp_id.'*+*+*0*+*+*'.
			                            	ucwords(strtolower($comp_name)).' Active '.$getYear.'">
			                            	<span class="badge bg-success text-white status">'.$mgcgroupActive.'</span>
			                            </a>
			                        </div>
								</td>

							';

						}

							
	            echo '

	            	</tr>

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

	if($master_key === 'printEmployeeTally'){

		$_SESSION['companyKey']		= $_POST["companyKey"];
		$_SESSION['companyID']		= $_POST["companyID"];
		$_SESSION['companyName']	= $_POST["companyName"];
		$_SESSION['comprintoption']	= $_POST["comprintoption"];
		$_SESSION['companymetID']	= $_POST["companymetID"];

		$_SESSION['headercompID']	= $_POST["companyID"];

		echo "successprintEmployeeTally";

	}

	include("conn_close.php");
	
 ?>