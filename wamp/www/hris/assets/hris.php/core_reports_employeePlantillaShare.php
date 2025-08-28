<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];

	function ordinal($i) { // PHP 5.2 and later
		return($i.(($j=abs($i)%100)>10&&$j<14?'th':(($j%=10)>0&&$j<4?['st', 'nd', 'rd'][$j-1]:'th')));
	}

	if($master_key === 'plantillasharinglist'){

		$mgcgroupActive 	= 0;
		$getYear  	= date('Y');

		if($config_area === "mgc"){

			$q_meCount 	= "SELECT COUNT(*) FROM company WHERE comp_status='active'"; 
		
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

			$q_meCount 	= "SELECT COUNT(*) FROM company WHERE comp_id in ('$selected_id') and comp_status='active'"; 
	 	
		}
		
		$r_meCount 	= mysqli_query($conhris,$q_meCount) or die(mysql_error());
		$d_meCount 	= mysqli_fetch_row($r_meCount);
		$counter 	= $d_meCount[0];

		if($counter == 0){
			$height = "230";
		}else if($counter <= 10){
			$height = $counter * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_company 	= "SELECT * FROM company WHERE comp_status='active'";
			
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

				$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and comp_status='active'";
		 	
			}

			
			$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
			$d_company 	= mysqli_num_rows($r_company);
			if($d_company > 0 ){
				while($d_company = mysqli_fetch_assoc($r_company)) {

					$comp_id 		= $d_company['comp_id'];
					$EmpName 		= "";
					$imagesource 	= "../assets/images/hris.icon/hris_dashboard.png";
					$countercolor 	= 0;
					$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
									and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1,4) 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id'";
					$r_mgcgroupCnt 	= mysqli_query($conhris,$q_mgcgroupCnt) or die(mysql_error());
					$d_mgcgroupCnt 	= mysqli_fetch_row($r_mgcgroupCnt);
					$mgcgroupActive = $mgcgroupActive + $d_mgcgroupCnt[0];

					// $q_positionlist = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					// 				employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE 
					// 				me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
					// 				and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and mpos.mpos_id='$mpos_id' and 
					// 				empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and epos.epos_compID=com.comp_id and 
					// 				com.comp_id='$comp_id' and me.me_mecID IN (1,4)";
					// $r_positionlist = mysqli_query($conhris,$q_positionlist) or die(mysql_error());
					// $d_positionlist = mysqli_fetch_row($r_positionlist);

					$mpositionCount = 0;
					$q_positionlist = "SELECT DISTINCT(mpos.mpos_id) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
									me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id 
									and com.comp_id='$comp_id' and emps.emps_mesID=1 and me.me_mecID IN (1,4)";
					$r_positionlist = mysqli_query($conhris,$q_positionlist) or die(mysql_error());
					$d_positionlist = mysqli_num_rows($r_positionlist);
					if($d_positionlist > 0 ){
						while($d_positionlist = mysqli_fetch_assoc($r_positionlist)) {
							
							$mpositionCount = $mpositionCount + 1;

					    }
					}


					// $counterPos 	= 0;
					// $q_mfposition 	= "SELECT * from masterfile_position";
					// $r_mfposition 	= mysqli_query($conhris,$q_mfposition) or die(mysql_error());
					// $d_mfposition 	= mysqli_num_rows($r_mfposition);
					// if($d_mfposition > 0 ){
					// 	while($d_mfposition = mysqli_fetch_assoc($r_mfposition)) {
							
					// 		$mpos_id 			= $d_mfposition['mpos_id'];
					// 		$mpos_particular 	= $d_mfposition['mpos_particular'];
					// 		$mpos_status 		= $d_mfposition['mpos_status'];

					// 		$q_positionlist = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					// 						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
					// 						me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
					// 						br.comp_id=com.comp_id and com.comp_id='$comp_id' and mpos.mpos_id='$mpos_id' and emps.emps_mesID=1 and 
					// 						me.me_mecID IN (1,4)";

					// 		// $q_positionlist = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
					// 		// 				employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE 
					// 		// 				me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
					// 		// 				and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and mpos.mpos_id='$mpos_id' and 
					// 		// 				empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and epos.epos_compID=com.comp_id and 
					// 		// 				com.comp_id='$comp_id' and me.me_mecID IN (1,4)";
					// 		$r_positionlist = mysqli_query($conhris,$q_positionlist) or die(mysql_error());
					// 		$d_positionlist = mysqli_fetch_row($r_positionlist);

					// 		// $me_serial 	= 'me'.substr(uniqid(), 5, 8);

					// 		// $q_incaseemerge = "UPDATE masterfile_employee SET me_serial='$me_serial' WHERE EmpID='$EmpID'";
					// 		// $r_incaseemerge = mysqli_query($conhris,$q_incaseemerge) or die(mysql_error());
					// 		if($d_positionlist[0] != 0){

					// 			$counterPos = $counterPos + 1;

					// 		}
					//     }

					// }

					echo '
					
						<li class="list-group-item list-group-item-info">
	                        <div class="d-flex align-items-center">
	                        	<div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$comp_id.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($d_company['comp_name']).'</p>
	                                </a>
	                                <div class="text-dark fs-xs text-truncate"><i class="ri-building-line align-bottom text-info"></i> '.
	                                	strtoupper($d_company['comp_serial']).'
	                                </div>
	                            </div>';

	                            if($d_mgcgroupCnt[0] != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Active">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalActive*#*#*'.
				                            	$comp_id.'*#*#*'.
				                            	ucwords(strtolower($d_company['comp_name'])).' Active '.$getYear.'*#*#*'.
				                            	$d_mgcgroupCnt[0].'">
				                            	<span class="badge bg-success text-white status">'.$d_mgcgroupCnt[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            if($mpositionCount != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="No. of Designation">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalMPosition*#*#*'.
				                            	$comp_id.'*#*#*'.
				                            	ucwords(strtolower($d_company['comp_name'])).' No. of Designation '.$getYear.'*#*#*'.
				                            	$mpositionCount.'">
				                            	<span class="badge bg-dark text-white status">'.$mpositionCount.'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            // if($d_positionlist[0] != 0){

	                            // 	echo '
	                            // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Active">
				                //             <a href="#" class="d-block text-body p-1 px-2" 
				                //             	id="totalPosition*#*#*'.
				                //             	$comp_id.'*#*#*'.
				                //             	ucwords(strtolower($d_company['comp_name'])).' Active '.$getYear.'">
				                //             	<span class="badge bg-dark text-white status">'.$d_positionlist.'</span>
				                //             </a>
				                //         </div>
	                            // 	';

	                            // }

	                            $q_positionType = "SELECT * FROM masterfile_positiontype WHERE mpost_status='active'";
								$r_positionType = mysqli_query($conhris,$q_positionType) or die(mysql_error());
								$q_positionType = mysqli_num_rows($r_positionType);
								if($q_positionType > 0 ){
									while($q_positionType = mysqli_fetch_assoc($r_positionType)) {

										$mpost_id 			= $q_positionType['mpost_id'];
										$mpost_particular 	= $q_positionType['mpost_particular'];

										$q_plantillaShare 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
															masterfile_position as mpos, employmentposition as epos, employmentstatus as emps, 
															employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
															and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and 
															empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and epos.epos_mpostID='$mpost_id' 
															and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and epos.epos_compID=com.comp_id 
															and com.comp_id='$comp_id' and me.me_mecID IN (1,4)";
										$r_plantillaShare 	= mysqli_query($conhris,$q_plantillaShare) or die(mysql_error());
										$d_plantillaShare 	= mysqli_fetch_row($r_plantillaShare);

										if($d_mgcgroupCnt[0] == 0){

											$getplantShare = "";
											
										}else{
											
											if($d_plantillaShare[0] == 0){

												$getplantShare = "";

											}else{

												$getAplantShare = $d_plantillaShare[0] / $d_mgcgroupCnt[0];
												$getTplantShare = $getAplantShare * 100;
												$getplantShare 	= number_format($getTplantShare, 1).'%';

											}

										}

										if($d_plantillaShare[0] != 0){

											$countercolor = $countercolor + 1;

											if($countercolor == 1){
												$bgcolor = "primary";
											}else if($countercolor == 2){
												$bgcolor = "info";
											}else if($countercolor == 3){
												$bgcolor = "warning";
											}else if($countercolor == 4){
												$bgcolor = "dark";
											}else if($countercolor == 5){
												$bgcolor = "danger";
											}

			                            	echo '
			                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpost_particular.' '.$getplantShare.'">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            	id="totalpositionType*#*#*'.
						                            	$comp_id.'*#*#*'.
						                            	ucwords(strtolower($d_company['comp_name'])).' '.$mpost_particular.' '.$getYear.'*#*#*'.
						                            	$mpost_id.'">
						                            	<span class="badge bg-'.$bgcolor.' text-white status">'.$d_plantillaShare[0].'</span>
						                            </a>
						                        </div>
			                            	';

			                            	if($countercolor == 5){
			                            		$counter = 0;
			                            	}

			                            }

									}
								}


	                            // if($d_mgcgroupCnt[0] != 0){

	                            // 	echo '

				                //         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Branch">
				                //             <a href="#" class="d-block text-body p-1 px-2" 
				                //             	id="listofBranch*#*#*'.
				                //             	$comp_id.'*#*#*'.
				                //             	ucwords(strtolower($d_company['comp_name'])).''.$getYear.'">
				                //             	<i class="ri-git-branch-line text-info align-bottom me-1"></i>
				                //             </a>
				                //         </div>

			                    // 	';

	                            // }
		                            
	                        echo'</div>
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
	                                        <p class="text-muted mb-0">We did not find any Company in the List.</p>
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

        echo '*+*+*<span class="counter-value" data-target="'.$mgcgroupActive.'">'.$mgcgroupActive.'</span>';

	}


	if($master_key === 'printEmployeeTally'){

		$_SESSION['companyKey']		= $_POST["plantillaKey"];
		$_SESSION['companyID']		= $_POST["plantillaCompID"];
		$_SESSION['companyName']	= $_POST["plantillaName"];
		$_SESSION['comprintoption']	= $_POST["comprintoption"];

	}

	if($master_key === 'printPositionType'){

		$_SESSION['plantillaKey']				= $_POST["plantillaKey"];
		$_SESSION['plantillaCompID']			= $_POST["plantillaCompID"];
		$_SESSION['plantillaName']				= $_POST["plantillaName"];
		$_SESSION['plantillaPositionTypeID']	= $_POST["plantillaPositionTypeID"];
		$_SESSION['comprintoption']				= $_POST["comprintoption"];

	}






































	if($master_key === 'listofSeparationStatus'){
		 // and emps.emps_mesID NOT IN (1,21)
		$alternaten 	= 0;
		$idCompany 		= $_POST['idCompany'];
		$idMonthStart 	= $_POST['idMonthStart'];
		$idMonthEnd 	= $_POST['idMonthEnd'];
		$idYear 		= $_POST['idYear'];

		$idYearMonthStart 	= date("Y-m", strtotime($idYear.'-'.$idMonthStart));
		$idYearMonthEnd 	= date("Y-m", strtotime($idYear.'-'.$idMonthEnd));

		// echo $idYearMonthStart.' '.$idYearMonthEnd;
		// YEAR(emps_periodDate)='$idYear'

		$q_cntAll 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id and 
					me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
					and br.comp_id=com.comp_id and com.comp_id='$idCompany' and 
					(DATE_FORMAT(emps.emps_periodDate, '%Y-%m') BETWEEN '$idYearMonthStart' and '$idYearMonthEnd')"; 

					
		$r_cntAll 	= mysqli_query($conhris,$q_cntAll) or die(mysql_error());
		$d_cntAll 	= mysqli_fetch_row($r_cntAll);

		if($d_cntAll[0] > 0){

			$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus";
			$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
			$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
			if($d_MEmpStatus > 0 ){
				while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {

					$mes_id 		= $d_MEmpStatus['mes_id'];
					$mes_particular = strtoupper($d_MEmpStatus['mes_particular']);

					$q_cntAllME = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
								masterfile_position as mpos, employmentstatus as emps, branch as br, 
								company as com WHERE me.me_mecID IN(1,4) and me.me_empsID=emps.emps_id and 
								me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
								and br.comp_id=com.comp_id and com.comp_id='$idCompany' and 
								(DATE_FORMAT(emps.emps_periodDate, '%Y-%m') BETWEEN '$idYearMonthStart' and '$idYearMonthEnd') 
								and emps.emps_mesID='$mes_id'"; 
					$r_cntAllME = mysqli_query($conhris,$q_cntAllME) or die(mysql_error());
					$d_cntAllME = mysqli_fetch_row($r_cntAllME);

					if($d_cntAllME[0] > 0){

						$alternaten = $alternaten + 1;
						if($mes_id == 1 || $mes_id == 21){

							if($alternaten == 1){
								echo '
									<li class="p-2 rounded">
						                <i class="ri-checkbox-blank-circle-fill text-success align-bottom me-1"></i> '.$mes_particular.' <span class="float-end"><a href="#" 
						                	id="printEmpStatus*+*+*'.
						                	$mes_id.'*+*+*'.
						                	$mes_particular.'*+*+*'.
						                	$idCompany.'*+*+*'.
						                	$idYearMonthStart.'*+*+*'.
						                	$idYearMonthEnd.'*+*+*'.
						                	$d_cntAll[0].'" class="text-dark">'.$d_cntAllME[0].'</a></span>
						            </li>
								';
							}

							if($alternaten == 2){
								echo '
									<li class="bg-light-subtle p-2 rounded">
						                <i class="ri-checkbox-blank-circle-fill text-success align-bottom me-1"></i> '.$mes_particular.' <span class="float-end"><a href="#" 
						                	id="printEmpStatus*+*+*'.
						                	$mes_id.'*+*+*'.
						                	$mes_particular.'*+*+*'.
						                	$idCompany.'*+*+*'.
						                	$idYearMonthStart.'*+*+*'.
						                	$idYearMonthEnd.'*+*+*'.
						                	$d_cntAll[0].'" class="text-dark">'.$d_cntAllME[0].'</a></span>
						            </li>
								';
							}


						}else{

							if($alternaten == 1){
								echo '
									<li class="p-2 rounded">
						                <i class="ri-checkbox-blank-circle-fill text-primary align-bottom me-1"></i> '.$mes_particular.' <span class="float-end"><a href="#" 
						                	id="printEmpStatus*+*+*'.
						                	$mes_id.'*+*+*'.
						                	$mes_particular.'*+*+*'.
						                	$idCompany.'*+*+*'.
						                	$idYearMonthStart.'*+*+*'.
						                	$idYearMonthEnd.'*+*+*'.
						                	$d_cntAll[0].'" class="text-dark">'.$d_cntAllME[0].'</a></span>
						            </li>
								';
							}

							if($alternaten == 2){
								echo '
									<li class="bg-light-subtle p-2 rounded">
						                <i class="ri-checkbox-blank-circle-fill text-danger align-bottom me-1"></i> '.$mes_particular.' <span class="float-end"><a href="#" 
						                	id="printEmpStatus*+*+*'.
						                	$mes_id.'*+*+*'.
						                	$mes_particular.'*+*+*'.
						                	$idCompany.'*+*+*'.
						                	$idYearMonthStart.'*+*+*'.
						                	$idYearMonthEnd.'*+*+*'.
						                	$d_cntAll[0].'" class="text-dark">'.$d_cntAllME[0].'</a></span>
						            </li>
								';
							}

						}
						
							
						if($alternaten == 2){
							$alternaten = 0;
						}

					}
						

		    	}
			}

		}else{

			echo '


				<div class="card rounded-0 border-bottom border-top border-dashed">
                    <div class="card rounded-0 border-0 shadow-none mb-0">
                        <div class="card-body">
                            <div class="text-center py-5">
                                <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                <h5 class="mt-2">" Uh oh, No Employment Status Found "</h5>
                                <p class="text-muted mb-0">We did not find any Employment Status</p>
                            </div>
                        </div>
                    </div>
                </div>

			';
		}
			
		
	}


	if($master_key === 'printEmpStatus'){

		$EmpStatusKey 					= $_POST["EmpStatusKey"];
		$EmploymentStatusID 			= $_POST["EmploymentStatusID"];
		$EmploymentStatusN 				= $_POST["EmploymentStatusN"];
		$idCompany 						= $_POST["idCompany"];
		$idYearMonthStart 				= $_POST["idYearMonthStart"];
		$idYearMonthEnd 				= $_POST["idYearMonthEnd"];
		$EmpStatusTotal 				= $_POST["EmpStatusTotal"];
		$_SESSION['EmpStatusKey'] 		= $EmpStatusKey;
		$_SESSION['EmploymentStatusID'] = $EmploymentStatusID;
		$_SESSION['EmploymentStatusN'] 	= $EmploymentStatusN;
		$_SESSION['idCompany'] 			= $idCompany;
		$_SESSION['idYearMonthStart'] 	= $idYearMonthStart;
		$_SESSION['idYearMonthEnd'] 	= $idYearMonthEnd;
		$_SESSION['EmpStatusTotal'] 	= $EmpStatusTotal;
		echo "Successfully";

	}

	include("conn_close.php");
	
 ?>