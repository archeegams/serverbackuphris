<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenow 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];

	if($master_key === 'search_auth'){

		$searchKeyword 	= $_POST['searchKeyword'];

		if($config_area === "mgc"){

			$q_hris = "SELECT * FROM tblemployeemasterfile as em, employee_designation as ed, 
					position as p, employee_employment_status as eemps, branch as br, 
					company as com WHERE em.emp_status_id=eemps.emps_id and eemps.emps_status='1' and 
					em.work_status_id<>'0' and em.position_status_id=ed.empp_id and 
					ed.empp_position=p.posid and ed.empp_branch=br.branch_id and 
					br.comp_id=com.comp_id and (em.FName LIKE '%".$searchKeyword."%' or 
					em.LName LIKE '%".$searchKeyword."%' or em.CallSign LIKE '%".$searchKeyword."%' 
					or em.Name LIKE '%".$searchKeyword."%') order by eemps.emps_date desc limit 0,5";
		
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

			$q_hris = "SELECT * FROM tblemployeemasterfile as em, employee_designation as ed, 
					position as p, employee_employment_status as eemps, branch as br, 
					company as com WHERE em.emp_status_id=eemps.emps_id and eemps.emps_status='1' 
					and em.work_status_id<>'0' and em.position_status_id=ed.empp_id and 
					ed.empp_position=p.posid and ed.empp_branch=br.branch_id and 
					br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
					(em.FName LIKE '%".$searchKeyword."%' or 
					em.LName LIKE '%".$searchKeyword."%' or em.CallSign LIKE 
					'%".$searchKeyword."%' or em.Name LIKE '%".$searchKeyword."%') 
					order by eemps.emps_date desc limit 0,5";
	 	
		}

		$r_hris = mysqli_query($conhris,$q_hris) or die(mysql_error());
		$d_hris = mysqli_num_rows($r_hris);
		if($d_hris > 0 ){
			while($d_hris = mysqli_fetch_assoc($r_hris)) {

				$emp_status_id 	= $d_hris['emp_status_id'];
				$end_year 		= date('Y', strtotime($d_hris['emps_date']));
				$activeid 		= $d_hris['emps_status'];
				$profileid 		= $d_hris['EmpID'];
				$applicantid 	= $d_hris['app_id'];

				// $q_cleared 	= "SELECT * from employee_document WHERE empi_app_id='$applicantid' 
				// 			and empi_name='Cleared' and empi_stat='Company Certificate'";
				// $r_cleared 	= mysqli_query($conhris,$q_cleared) or die(mysql_error());
				// $d_cleared 	= mysqli_num_rows($r_cleared);
				// if($d_cleared > 0 ){
				// 	while($d_cleared = mysqli_fetch_assoc($r_cleared)) {
				// 		$cleared = "CLEARED";
				// 	}
				// }else{

				// 	$cleared = "UNCLEARED";
				// }

				$q_empstat 	= "SELECT empe.empe_desc from employee_employment_status as emps, 
							employee_emp_status as empe WHERE emps.emps_status=empe.empe_id and 
							emps.emps_id='$emp_status_id'";
				$r_empstat 	= mysqli_query($conhris,$q_empstat) or die(mysql_error());
				$d_empstat 	= mysqli_num_rows($r_empstat);
				if($d_empstat > 0 ){
					while($d_empstat = mysqli_fetch_assoc($r_empstat)) {
						$gettempid = $d_empstat['empe_desc'];
					}
				}

				if($gettempid === 'Active' || $gettempid === 'Transferred'){

					$empstatus = '<span class="badge bg-success">'.$gettempid.'</span><br/>'.strtoupper(date("YMd", strtotime($d_hris['emps_date'])));

				}else{

					$empstatus = '<span class="badge bg-danger">'.$gettempid.'</span><br/>'.strtoupper(date("YMd", strtotime($d_hris['emps_date'])));

				}

				if($d_hris['CallSign'] === '*'){

					$CallSign = ' ';

				}else{

					$CallSign = strtoupper($d_hris['CallSign']);

				}

				$fullname 	= $d_hris['FName'].' '.$d_hris['MName'].' '.$d_hris['LName'];
				$allname 	= strtoUpper($d_hris['Name']);
				$hired_year = date('Y', strtotime($d_hris['Date_Hired']));

				$src = "http://127.0.0.1/motormate_hrms/".$d_hris['filename'];
				if (@getimagesize($src)) {

					$imagesource = "../../motormate_hrms/".$d_hris['filename'];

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
	                                CallSign : '.$CallSign.' '.$config_area.'
	                            </div>
	                        </div>
	                    </td>
	                    <td width="12%" style="text-align:center;">
	                    	'.$d_hris['emp_id'].'<br/>
	                    	BIO# '.$d_hris['EmpID'].'</td>
	                    <td>
	                        <div class="d-flex gap-2 align-items-center" width="22%">
	                            <div class="flex-grow-1">
	                                '.strtoupper($d_hris['comp_name']).'<br/>
	                                '.$d_hris['branch'].'
	                            </div>
	                        </div>
	                    </td>
	                    <td style="text-align:center;">
	                        <div class="d-flex gap-2 align-items-center" width="20%">
	                            <div class="flex-grow-1">
	                                '.$d_hris['position'].'<br/>
	                                +63 '.$d_hris['Mobile1'].'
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
	                    	<button class="btn btn-sm btn-subtle-success" id="profile*+*+*'.$profileid.'">
	                    		<i class="ri-user-smile-line align-bottom me-1"></i> Profile
	                    	</button>
	                    </td>
	                </tr>';
                // <td class="text-primary"><i class="ri-refresh-line fs-xl align-middle"></i> Refunded</td>
				// <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="Profile" id="'.$d_hris['EmpID'].'--'.$hired_year.'--'.$end_year.'--'.$activeid.'--profile--'.$fullname.'--'.$d_hris['app_id'].'" data-original-title="Profile"><i class="fa fa-user"></i>
				// 		</button>

	    	}

		}else{
			
			$q_count = "SELECT COUNT(*) FROM tblemployeemasterfile"; 
			$r_count = mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count = mysqli_fetch_row($r_count);
			echo $d_count[0];

		}	

	}

	if($master_key === 'profile_auth'){

		$profile_key 			= $_POST['profile_key'];
		$profile_id 			= $_POST['profile_id'];
		$_SESSION['profile_id'] = $profile_id;
		echo $_SESSION['profile_id'];

	}

	include("conn_close.php");
	
 ?>