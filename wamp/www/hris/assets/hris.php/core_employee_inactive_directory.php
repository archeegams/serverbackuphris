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

			$q_hris = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id and 
					emps.emps_mesID<>'1' and me.me_empwsID<>'0' 
					and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
					empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and 
					(me.FName LIKE '%".$searchKeyword."%' or me.LName LIKE '%".$searchKeyword."%' or 
					me.CallSign LIKE '%".$searchKeyword."%' or me.MName LIKE '%".$searchKeyword."%') 
					order by emps.emps_periodDate desc limit 0,10";
		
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
					company as com WHERE me.me_empsID=emps.emps_id and 
					emps.emps_mesID<>'1' and me.me_empwsID<>'0' and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
					empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in 
					('$selected_id') and (me.FName LIKE '%".$searchKeyword."%' or me.LName 
					LIKE '%".$searchKeyword."%' or me.CallSign LIKE '%".$searchKeyword."%' 
					or me.MName LIKE '%".$searchKeyword."%') order by emps.emps_periodDate desc limit 0,10";
	 	
		}


		$r_hris = mysqli_query($conhris,$q_hris) or die(mysql_error());
		$d_hris = mysqli_num_rows($r_hris);
		if($d_hris > 0 ){
			while($d_hris = mysqli_fetch_assoc($r_hris)) {

				$me_empsID 	= $d_hris['me_empsID'];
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

				$empstatus = '<span class="badge bg-danger">'.$gettempid.'</span><br/>
								'.strtoupper(date("YMd", strtotime($d_hris['emps_periodDate'])));

			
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
	                                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user" />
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
	                    </td>';

	                    if($cleared === "CLEARED"){

	                    	echo' <td style="text-align:center;">
				                    	<button class="btn btn-sm btn-subtle-success" id="profile*+*+*'.$profileid.'">
				                    		<i class="ri-account-circle-fill align-bottom me-1"></i> Profile
				                    	</button>
				                    </td>';

	                    }else{

	                    	$q_timelogs = "SELECT COUNT(*) FROM timekeepingcurrent 
	                    				WHERE tk_emp_id='$profileid'"; 
							$r_timelogs = mysqli_query($conhris,$q_timelogs) or die(mysql_error());
							$d_timelogs = mysqli_fetch_row($r_timelogs);

	                    	if($d_timelogs[0] == 0){

		                    	echo' <td style="text-align:center;">
				                    	<button class="btn btn-sm btn-subtle-info" id="timesheets*+*+*'.$profileid.'">
				                    		<i class="ri-calendar-check-fill align-bottom me-1"></i> Timesheets
				                    	</button>
				                    </td>';

		                    }else{

		                    	echo' <td style="text-align:center;">
				                    	<button class="btn btn-sm btn-subtle-success" id="biotransfer*+*+*'.$profileid.'">
				                    		<i class="ri-hand-coin-line align-bottom me-1"></i> Biometric
				                    	</button>
				                    </td>';

		                    }

	                    }

		                    

	                    
	                echo '</tr>';
                // <td class="text-primary"><i class="ri-refresh-line fs-xl align-middle"></i> Refunded</td>
				// <button type="button" class="btn btn-box-tool" data-toggle="tooltip" title="Profile" id="'.$d_hris['EmpID'].'--'.$hired_year.'--'.$end_year.'--'.$activeid.'--profile--'.$fullname.'--'.$d_hris['app_id'].'" data-original-title="Profile"><i class="fa fa-user"></i>
				// 		</button>

	    	}

		}else{
			
			// echo '<tr>
            //         <td colspan="6" style="text-align:center">
            //         	<span class="badge bg-danger-subtle text-danger mb-0">Saerch Key: '.$searchKeyword.', 404 Search not Found!</span>
            //         </td>
            //     </tr>';

            $q_count = "SELECT COUNT(*) FROM masterfile_employee"; 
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