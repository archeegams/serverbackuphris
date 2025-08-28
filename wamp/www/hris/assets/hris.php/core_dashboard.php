<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$dateNowtime	= date('Y/m/d H:i:s');
	$dateNow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];

	function ordinal($i) { // PHP 5.2 and later
		return($i.(($j=abs($i)%100)>10&&$j<14?'th':(($j%=10)>0&&$j<4?['st', 'nd', 'rd'][$j-1]:'th')));
	}

	if($master_key === 'analytics'){

		if($config_area === "mgc"){

			$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
							and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id";
			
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

			$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
							and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id')";

		}

		$r_mgcgroupCnt 	= mysqli_query($conhris,$q_mgcgroupCnt) or die(mysql_error());
		$d_mgcgroupCnt 	= mysqli_fetch_row($r_mgcgroupCnt);
		$mgcgroupActive = $d_mgcgroupCnt[0];

		echo '

			<div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <p class="fs-md text-muted mb-0">Active Employee</p>

                        <div class="row mt-4 align-items-end">
                            <div class="col-lg-12">
                                <h3 class="mb-4">
	                                <a href="#searchActive='.$d_mgcgroupCnt[0].'" 
	                                	id="totalActive*+*+*0*+*+*ACTIVE EMPLOYEE" 
	                                	class="p-0 text-dark">
	                                	<span class="counter-value" data-target="'.$d_mgcgroupCnt[0].'">'.$d_mgcgroupCnt[0].'</span>
	                                </a>
                                </h3>
                                <p class="text-warning mb-0"><i class="bi bi-arrow-up me-1"></i> 100%</p>
                            </div>
                        </div>

                    </div>
                    <div class="progress progress-sm rounded-0" role="progressbar" 
                        aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                </div>
            </div>

		';

		if($config_area === "mgc"){

			$q_regTActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and empws.empws_metID=4 and me.me_mecID IN (1, 4)";
			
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

			$q_regTActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
							and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
							empws.empws_metID=4 and me.me_mecID IN (1, 4)";

		}

		$r_regTActive 	= mysqli_query($conhris,$q_regTActive) or die(mysql_error());
		$d_regTActive 	= mysqli_fetch_row($r_regTActive);

		$getTotalActive = $d_regTActive[0] / $mgcgroupActive;
		$getTPercentage = $getTotalActive * 100;
		$getFPercentage = number_format($getTPercentage, 1).'%';


		echo '

			<div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <p class="fs-md text-muted mb-0">Regular Employee</p>

                        <div class="row mt-4 align-items-end">
                            <div class="col-lg-12">
                                <h3 class="mb-4">
	                                <a href="#searchRegular='.$d_regTActive[0].'" 
	                                	id="totalRegular*+*+*0*+*+*REGULAR EMPLOYEE" 
	                                	class="p-0 text-dark">
	                                	<span class="counter-value" data-target="'.$d_regTActive[0].'">'.$d_regTActive[0].'</span>
	                                </a>
                                </h3>
                                <p class="text-success mb-0"><i class="bi bi-arrow-up me-1"></i> '.$getFPercentage.'</p>
                            </div>
                        </div>
                    </div>
                    <div class="progress progress-sm rounded-0" role="progressbar" 
	                    aria-valuenow="'.$getTPercentage.'" aria-valuemin="0" aria-valuemax="100">
	                    <div class="progress-bar bg-success" style="width: '.$getFPercentage.'"></div>
	                </div>
                </div>
            </div>

		';

		if($config_area === "mgc"){

			$q_salesOpShare = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentposition as epos, employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE 
							me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
							and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and epos.epos_mpostID=2 and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and epos.epos_compID=com.comp_id and me.me_mecID IN (1)";
			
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

			$q_salesOpShare = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentposition as epos, employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE 
							me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
							and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and epos.epos_mpostID=2 and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and epos.epos_compID in ('$selected_id') and me.me_mecID IN (1)";

		}

		$r_salesOpShare = mysqli_query($conhris,$q_salesOpShare) or die(mysql_error());
		$d_salesOpShare = mysqli_fetch_row($r_salesOpShare);
		$mgcgroupSales 	= $d_salesOpShare[0];

		$getTotalActive = $mgcgroupSales / $mgcgroupActive;
		$getTPercentage = $getTotalActive * 100;
		$getFPercentage = number_format($getTPercentage, 1).'%';

		echo '

			<div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <p class="fs-md text-muted mb-0">Sales & Operation</p>
            			
            			<div class="row mt-4 align-items-end">
                            <div class="col-lg-12">
                                <h3 class="mb-4">
	                                <a href="#searchSalesOperationShare='.$mgcgroupSales.'" 
	                                	id="totalSalesOperationShare*+*+*0*+*+*SALES & OPERATION EMPLOYEE" 
	                                	class="p-0 text-dark">
	                                	<span class="counter-value" data-target="'.$mgcgroupSales.'">'.$mgcgroupSales.'</span>
	                                </a>
                                </h3>
                                <p class="text-primary mb-0"><i class="bi bi-arrow-up me-1"></i> '.$getFPercentage.'</p>
                            </div>
                        </div>
                    </div>
                    <div class="progress progress-sm rounded-0" role="progressbar" 
                        aria-valuenow="'.$mgcgroupSales.'" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-primary" style="width: '.$getFPercentage.'"></div>
                    </div>
                </div>
            </div>

		';

		if($config_area === "mgc"){

			$q_supportShare = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentposition as epos, employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE 
							me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
							and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and epos.epos_mpostID=1 and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and epos.epos_compID=com.comp_id and me.me_mecID IN (1)";
			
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

			$q_supportShare = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentposition as epos, employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE 
							me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id 
							and empd.empd_mposID=mpos.mpos_id and mpos.mpos_id=epos.epos_mposID and epos.epos_mpostID=1 and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and epos.epos_compID in ('$selected_id')and me.me_mecID IN (1)";

		}

		$r_supportShare = mysqli_query($conhris,$q_supportShare) or die(mysql_error());
		$d_supportShare = mysqli_fetch_row($r_supportShare);
		$mgcgroupSupprt = $d_supportShare[0];

		$getTotalActive = $mgcgroupSupprt / $mgcgroupActive;
		$getTPercentage = $getTotalActive * 100;
		$getFPercentage = number_format($getTPercentage, 1).'%';

		echo '
		
			<div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <p class="fs-md text-muted mb-0">Support Group</p>
            			
            			<div class="row mt-4 align-items-end">
                            <div class="col-lg-12">
                                <h3 class="mb-4">
	                                <a href="#searchSalesOperationShare='.$mgcgroupSupprt.'" 
	                                	id="totalSupportGroupShare*+*+*0*+*+*SUPPORT GROUP EMPLOYEE" 
	                                	class="p-0 text-dark">
	                                	<span class="counter-value" data-target="'.$mgcgroupSupprt.'">'.$mgcgroupSupprt.'</span>
	                                </a>
                                </h3>
                                <p class="text-info mb-0"><i class="bi bi-arrow-up me-1"></i> '.$getFPercentage.'</p>
                            </div>
                        </div>
                    </div>
                    <div class="progress progress-sm rounded-0" role="progressbar" 
                        aria-valuenow="'.$getTPercentage.'" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-info" style="width: '.$getFPercentage.'"></div>
                    </div>
                </div>
            </div>

		';

	}


	if($master_key === 'idEmployeeCategoryList'){

		if($config_area === "mgc"){

			$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
							and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id";
			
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

			$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
							and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
							empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id')";

		}

		// $q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentstatus as emps WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1";

		$r_mgcgroupCnt 	= mysqli_query($conhris,$q_mgcgroupCnt) or die(mysql_error());
		$d_mgcgroupCnt 	= mysqli_fetch_row($r_mgcgroupCnt);
		$mgcgroupActive = $d_mgcgroupCnt[0];
		
		$q_empCategory 	= "SELECT * FROM masterfile_employmentcategory WHERE mec_status='active'";
		$r_empCategory 	= mysqli_query($conhris,$q_empCategory) or die(mysql_error());
		$q_empCategory 	= mysqli_num_rows($r_empCategory);
		if($q_empCategory > 0 ){
			while($q_empCategory = mysqli_fetch_assoc($r_empCategory)) {

				$mec_id 		= $q_empCategory['mec_id'];
				$mec_particular = $q_empCategory['mec_particular'];

				if($config_area === "mgc"){

					$q_empcatCount 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
									and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID='$mec_id' 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id";
					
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

					$q_empcatCount 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
									and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID='$mec_id' 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id in ('$selected_id')";

				}
					
				// // if($mec_id == 3){

				// 	// $q_empcatCount 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentstatus as emps, employmentworkstatus as empws 
				// 	// 				WHERE me.me_mecID='$mec_id' and me.me_empsID=emps.emps_id and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id 
				// 	// 				and empws.empws_periodStart=empws.empws_periodEnd";

				// // }else{

				// 	$q_empcatCount 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentstatus as emps WHERE me.me_mecID='$mec_id' and 
				// 					me.me_empsID=emps.emps_id and emps.emps_mesID=1";

				// // }
				
				$r_empcatCount 	= mysqli_query($conhris,$q_empcatCount) or die(mysql_error());
				$d_empcatCount 	= mysqli_fetch_row($r_empcatCount);
				$empCatActive 	= $d_empcatCount[0];

				$getTotalActive = $empCatActive / $mgcgroupActive;
				$getTPercentage = $getTotalActive * 100;
				$getFPercentage = number_format($getTPercentage, 1).'%';

				echo '
					<div class="col-xl-3 col-sm-6">
		                <div class="card">
		                    <div class="card-body">
		                        <p class="fs-md text-muted mb-0">'.ucwords($mec_particular).' Category</p>
		                        <div class="row mt-4 align-items-end">
		                            <div class="col-lg-12">
			                            <h3 class="mb-4">
			                                <a href="#searchActive='.$d_empcatCount[0].'" 
			                                	id="totalActiveCategory*+*+*'.
			                                	$mec_id.'*+*+*'.
			                                	ucwords(strtolower($mec_particular)).' Category '.date('Y').'" 
			                                	class="p-0 text-dark">
			                                	<span class="counter-value" data-target="'.$d_empcatCount[0].'">'.$d_empcatCount[0].'</span>
			                                </a>
		                                </h3>
		                                <p class="text-info mb-0"><i class="bi bi-arrow-up me-1"></i> '.$getFPercentage.'</p>
		                            </div>
		                        </div>
		                    </div>
		                    <div class="progress progress-sm rounded-0" role="progressbar" 
			                    aria-valuenow="'.$getTPercentage.'" aria-valuemin="0" aria-valuemax="100">
			                    <div class="progress-bar bg-info" style="width: '.$getFPercentage.'"></div>
			                </div>
		                </div>
		            </div>
				';

			}
		}


	}


	if($master_key === 'companyTally'){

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
		}else if($counter <= 4){
			$height = $counter * 58.5;
		}else{
			$height = "234";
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
					
					$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
									and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1) 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id'";
					$r_mgcgroupCnt 	= mysqli_query($conhris,$q_mgcgroupCnt) or die(mysql_error());
					$d_mgcgroupCnt 	= mysqli_fetch_row($r_mgcgroupCnt);
					$mgcgroupActive = $mgcgroupActive + $d_mgcgroupCnt[0];

					$q_regTActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
									and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id' and empws.empws_metID=4 
									and me.me_mecID IN (1)";
					$r_regTActive 	= mysqli_query($conhris,$q_regTActive) or die(mysql_error());
					$d_regTActive 	= mysqli_fetch_row($r_regTActive);

					if($d_regTActive[0] == 0){
						$getregTFPrcent = "";
					}else{
						$getregTActive 	= $d_regTActive[0] / $d_mgcgroupCnt[0];
						$getregTAPrcent = $getregTActive * 100;
						$getregTFPrcent = number_format($getregTAPrcent, 1).'%';
					}

					$q_proTActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
									and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id' and empws.empws_metID IN (1,2,3) 
									and me.me_mecID IN (1)";
					$r_proTActive 	= mysqli_query($conhris,$q_proTActive) or die(mysql_error());
					$d_proTActive 	= mysqli_fetch_row($r_proTActive);

					if($d_proTActive[0] == 0){
						$getproTFPrcent = "";
					}else{
						$getproTActive 	= $d_proTActive[0] / $d_mgcgroupCnt[0];
						$getproTAPrcent = $getproTActive * 100;
						$getproTFPrcent = number_format($getproTAPrcent, 1).'%';
					}
						
					$q_spfTActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
									and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id' and empws.empws_metID IN (6,5,7) 
									and me.me_mecID IN (1)";
					$r_spfTActive 	= mysqli_query($conhris,$q_spfTActive) or die(mysql_error());
					$d_spfTActive 	= mysqli_fetch_row($r_spfTActive);

					if($d_spfTActive[0] == 0){
						$getspfTFPrcent = "";
					}else{
						$getspfTActive 	= $d_spfTActive[0] / $d_mgcgroupCnt[0];
						$getspfTAPrcent = $getspfTActive * 100;
						$getspfTFPrcent = number_format($getspfTAPrcent, 1).'%';
					}
						
					$q_outInactive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
									and emps.emps_mesID<>1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$comp_id' and me.me_mecID IN (1) 
									and DATE_FORMAT(emps.emps_periodDate,'%Y')='$getYear'";
					$r_outInactive 	= mysqli_query($conhris,$q_outInactive) or die(mysql_error());
					$d_outInactive 	= mysqli_fetch_row($r_outInactive);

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
				                            	ucwords(strtolower($d_company['comp_name'])).' Active '.$getYear.'">
				                            	<span class="badge bg-success text-white status">'.$d_mgcgroupCnt[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            if($d_regTActive[0] != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Regular • '.$getregTFPrcent.'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalRegular*#*#*'.
				                            	$comp_id.'*#*#*'.
				                            	ucwords(strtolower($d_company['comp_name'])).' Regular '.$getYear.'">
				                            	<span class="badge bg-info text-white status">'.$d_regTActive[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            if($d_proTActive[0] != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Probationary • '.$getproTFPrcent.'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalProbationary*#*#*'.
				                            	$comp_id.'*#*#*'.
				                            	ucwords(strtolower($d_company['comp_name'])).' Probationary '.$getYear.'">
				                            	<span class="badge bg-primary text-white status">'.$d_proTActive[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            if($d_spfTActive[0] != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="PB • Seasonal • Fixed Term  • '.$getspfTFPrcent.'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalSeasonal*#*#*'.
				                            	$comp_id.'*#*#*'.
				                            	ucwords(strtolower($d_company['comp_name'])).' SPFO '.$getYear.'">
				                            	<span class="badge bg-warning text-white status">'.$d_spfTActive[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            if($d_outInactive[0] != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Separated">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalInactive*#*#*'.
				                            	$comp_id.'*#*#*'.
				                            	ucwords(strtolower($d_company['comp_name'])).' Separated '.$getYear.'">
				                            	<span class="badge bg-danger text-white status">'.$d_outInactive[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            if($d_mgcgroupCnt[0] != 0){

	                            	echo '

				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Branch">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="listofBranch*#*#*'.
				                            	$comp_id.'*#*#*'.
				                            	ucwords(strtolower($d_company['comp_name'])).''.$getYear.'">
				                            	<i class="ri-git-branch-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';

	                            }
		                            
	                        echo'</div>
	                    </li>

					';
				}

			}else{

				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                            	<div class="modal-body text-center p-5">
			                            <div class="spinner-border text-success" role="status">
			                                <span class="visually-hidden">Loading...</span>
			                            </div>
			                            <div class="mt-4">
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

	if($master_key === 'branchTally'){

		$mgcgroupActive = 0;
		$getYear  	= date('Y');
		$comp_id 	= $_POST['comp_id'];
		$q_meCount 	= "SELECT COUNT(*) FROM branch WHERE comp_id='$comp_id' and branch_status='active' order by branch_name asc";
		$r_meCount 	= mysqli_query($conhris,$q_meCount) or die(mysql_error());
		$d_meCount 	= mysqli_fetch_row($r_meCount);
		$counter 	= $d_meCount['0'];

		if($counter == 0){
			$height = "230";
		}else if($counter <= 4){
			$height = $counter * 58.5;
		}else{
			$height = "234";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active' order by branch_name asc";
			$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
			$d_branch 	= mysqli_num_rows($r_branch);
			if($d_branch > 0 ){
				while($d_branch = mysqli_fetch_assoc($r_branch)) {

					// $tempcount 		= $companyTally/2;
					$branch_id 		= $d_branch['branch_id'];
					$EmpName 		= "";
					$imagesource 	= "../assets/images/hris.icon/hris_dashboard.png";

					$q_mgcgroupCnt 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID=1 
									and me.me_empwsID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and me.me_mecID IN (1) 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and br.branch_id='$branch_id'";
					$r_mgcgroupCnt 	= mysqli_query($conhris,$q_mgcgroupCnt) or die(mysql_error());
					$d_mgcgroupCnt 	= mysqli_fetch_row($r_mgcgroupCnt);
					$mgcgroupActive = $mgcgroupActive + $d_mgcgroupCnt[0];

					$q_regTActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
									and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and br.branch_id='$branch_id' and empws.empws_metID=4 
									and me.me_mecID IN (1)";
					$r_regTActive 	= mysqli_query($conhris,$q_regTActive) or die(mysql_error());
					$d_regTActive 	= mysqli_fetch_row($r_regTActive);

					if($d_regTActive[0] == 0){
						$getregTFPrcent = "";
					}else{
						$getregTActive 	= $d_regTActive[0] / $d_mgcgroupCnt[0];
						$getregTAPrcent = $getregTActive * 100;
						$getregTFPrcent = number_format($getregTAPrcent, 1).'%';
					}

					$q_proTActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
									and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and br.branch_id='$branch_id' and empws.empws_metID IN (1,2,3) 
									and me.me_mecID IN (1)";
					$r_proTActive 	= mysqli_query($conhris,$q_proTActive) or die(mysql_error());
					$d_proTActive 	= mysqli_fetch_row($r_proTActive);

					if($d_proTActive[0] == 0){
						$getproTFPrcent = "";
					}else{
						$getproTActive 	= $d_proTActive[0] / $d_mgcgroupCnt[0];
						$getproTAPrcent = $getproTActive * 100;
						$getproTFPrcent = number_format($getproTAPrcent, 1).'%';
					}
						
					$q_spfTActive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
									and emps.emps_mesID=1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and br.branch_id='$branch_id' and empws.empws_metID IN (6,5,7) 
									and me.me_mecID IN (1)";
					$r_spfTActive 	= mysqli_query($conhris,$q_spfTActive) or die(mysql_error());
					$d_spfTActive 	= mysqli_fetch_row($r_spfTActive);

					if($d_spfTActive[0] == 0){
						$getspfTFPrcent = "";
					}else{
						$getspfTActive 	= $d_spfTActive[0] / $d_mgcgroupCnt[0];
						$getspfTAPrcent = $getspfTActive * 100;
						$getspfTFPrcent = number_format($getspfTAPrcent, 1).'%';
					}
						
					$q_outInactive 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
									employmentstatus as emps, employmentworkstatus as empws, branch as br, company as com WHERE me.me_empsID=emps.emps_id 
									and emps.emps_mesID<>1 and me.me_empwsID=empws.empws_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
									and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and br.branch_id='$branch_id' and me.me_mecID IN (1) 
									and DATE_FORMAT(emps.emps_periodDate,'%Y')='$getYear'";
					$r_outInactive 	= mysqli_query($conhris,$q_outInactive) or die(mysql_error());
					$d_outInactive 	= mysqli_fetch_row($r_outInactive);

					echo '
					
						<li class="list-group-item list-group-item-success">
	                        <div class="d-flex align-items-center">
	                        	<div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$branch_id.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($d_branch['branch_name']).'</p>
	                                </a>
	                                <div class="text-dark fs-xs text-truncate"><i class="ri-building-line align-bottom text-info"></i> '.
	                                	strtoupper($d_branch['branch_serial']).'
	                                </div>
	                            </div>';

	                            if($d_mgcgroupCnt[0] != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Active">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalActive*#*#*'.
				                            	$branch_id.'*#*#*'.
				                            	ucwords(strtolower($d_branch['branch_name'])).' Active '.$getYear.'*#*#*'.
				                            	$comp_id.'">
				                            	<span class="badge bg-success text-white status">'.$d_mgcgroupCnt[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            if($d_regTActive[0] != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Regular • '.$getregTFPrcent.'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalRegular*#*#*'.
				                            	$branch_id.'*#*#*'.
				                            	ucwords(strtolower($d_branch['branch_name'])).' Regular '.$getYear.'*#*#*'.
				                            	$comp_id.'">
				                            	<span class="badge bg-info text-white status">'.$d_regTActive[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            if($d_proTActive[0] != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Probationary • '.$getproTFPrcent.'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalProbationary*#*#*'.
				                            	$branch_id.'*#*#*'.
				                            	ucwords(strtolower($d_branch['branch_name'])).' Probationary '.$getYear.'*#*#*'.
				                            	$comp_id.'">
				                            	<span class="badge bg-primary text-white status">'.$d_proTActive[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            if($d_spfTActive[0] != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="PB • Seasonal • Fixed Term  • '.$getspfTFPrcent.'">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalSeasonal*#*#*'.
				                            	$branch_id.'*#*#*'.
				                            	ucwords(strtolower($d_branch['branch_name'])).' SPFO '.$getYear.'*#*#*'.
				                            	$comp_id.'">
				                            	<span class="badge bg-warning text-white status">'.$d_spfTActive[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            if($d_outInactive[0] != 0){

	                            	echo '
	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Separated">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="totalInactive*#*#*'.
				                            	$branch_id.'*#*#*'.
				                            	ucwords(strtolower($d_branch['branch_name'])).' Separated '.$getYear.'*#*#*'.
				                            	$comp_id.'">
				                            	<span class="badge bg-danger text-white status">'.$d_outInactive[0].'</span>
				                            </a>
				                        </div>
	                            	';

	                            }

	                            // if($d_mgcgroupCnt[0] != 0){

	                            // 	echo '

				                //         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
				                //             <a href="#" class="d-block text-body p-1 px-2" 
				                //             	id="printable*#*#*'.
				                //             	$branch_id.'*#*#*'.
				                //             	ucwords(strtolower($d_branch['branch_name'])).''.$getYear.'">
				                //             	<i class="ri-printer-line text-success align-bottom me-1"></i>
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
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="modal-body text-center p-5">
			                            <div class="spinner-border text-success" role="status">
			                                <span class="visually-hidden">Loading...</span>
			                            </div>
			                            <div class="mt-4">
			                                <h5 class="mt-2">" Uh oh, No Search Found "</h5>
			                                <p class="text-muted mb-0">We did not find any Branch in the List.</p>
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

        echo '*+*+*'.$mgcgroupActive;

	}

































































	if($master_key === 'todaysevent'){

		$datetoday 		= date('Y-m-d');
		$monthandday 	= date('m-d');
		$year 			= date('Y');
		$yesterday 		= date('m-d', strtotime($datetoday.'-1 day'));
		$tomorrow 		= date('m-d', strtotime($datetoday.'+1 day'));
		$eventcounter 	= 0;
		$anniversarycnt = 0;
		$q_birthday = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, branch as b, company as c, employmentstatus as emps, 
					employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
					(DATE_FORMAT(me.me_birthDate, '%m-%d') between '$yesterday' and '$tomorrow') 
					and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
					and empd.empd_branchID=b.branch_id and b.comp_id=c.comp_id and 
					me.me_empsID=emps.emps_id and (emps.emps_mesID='1' or emps.emps_mesID='21') 
					and me.me_empwsID=empws.empws_id and empws.empws_metID=met.met_id 
					and met.met_particular NOT IN ('Seasonal','Project Base','Open-Term/Fixed') and 
					me.me_mecID IN (1, 4) order by DATE_FORMAT(me.me_birthDate, '%m-%d') desc";
		$r_birthday = mysqli_query($conhris,$q_birthday) or die(mysql_error());
		$d_birthday = mysqli_num_rows($r_birthday);
		if($d_birthday > 0 ){
			while($d_birthday = mysqli_fetch_assoc($r_birthday)) {

				$eventcounter 	= $eventcounter + 1;
				// $employeeName 	= $d_birthday['FName'].' '.$d_birthday['MName'].' '.$d_birthday['LName'];
				if($d_birthday['MName'] === ""){
					$employeeName 	= $d_birthday['FName'].' '.$d_birthday['LName'];
				}else{
					$employeeName 	= $d_birthday['FName'].' '.strtoupper(substr($d_birthday['MName'], 0, 1)).'. '.$d_birthday['LName'];
				}
				$employeeName 	= str_replace("-", " - ", $employeeName);
			    $employeeName 	= str_replace(" - ", "-", $employeeName);

				$bdayyear 		= date("Y", strtotime($d_birthday['me_birthDate']));
				$birthdate 		= strtoupper(date("YMd", strtotime($d_birthday['me_birthDate'])));
				$bmandday 		= strtoupper(date("m-d", strtotime($d_birthday['me_birthDate'])));
				$age 			= $year - $bdayyear;

				if($d_birthday['CallSign'] === '*'){
					$CallSign = '';
				}else{
					$CallSign = ' ('.strtoupper($d_birthday['CallSign']).')';
				}

				$src = "http://127.0.0.1/motormate_hrms/".$d_birthday['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_birthday['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";

				}

				echo '

					<li class="list-group-item border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">';
                            if($yesterday === $bmandday){
                            	$birthdaycolor = "info";
                            	echo '
                            		<div class="flex-grow-1">
	                                    <div class="badge bg-info bg-gradient mb-2"><i class="mdi mdi-star"></i> Yesterday, Birthday Celebration</div>
	                                </div>
                            	';
                            }else if($tomorrow === $bmandday){
                            	$birthdaycolor = "primary";
                            	echo '
                            		<div class="flex-grow-1">
	                                    <div class="badge bg-primary bg-gradient mb-2"><i class="mdi mdi-star"></i> Tomorrow, Birthday Celebration</div>
	                                </div>
                            	';
                            }else{
                            	$birthdaycolor = "success";
                            	echo '
                            		<div class="flex-grow-1">
	                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> Today, Birthday Celebration</div>
	                                </div>
                            	';
                            }

                                echo '<div class="flex-shrink-0">
                                    <p class="text-muted fs-sm">'.$birthdate.'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                                <div class="flex-shrink-0 avatar-xs me-1">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
                                </div>
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">'.$employeeName.'</h5>
                                    <p class="mb-0">'.$d_birthday['mpos_particular'].'</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">
                                        <div>
                                            <a href="#" class="text-'.$birthdaycolor.'"><i class="ri-cake-2-line align-bottom me-1"></i>'.ordinal($age).' Birth Day</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

				';
				
			}

		}

		$q_anniversary 	= "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
						masterfile_position as mpos, branch as b, company as c, employmentstatus as emps, 
						employmentworkstatus as empws, masterfile_employmenttype as met WHERE 
						DATE_FORMAT(emps.emps_periodDate, '%m-%d')='$monthandday' and 
						me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
						and empd.empd_branchID=b.branch_id and b.comp_id=c.comp_id and 
						me.me_empsID=emps.emps_id and emps.emps_mesID=1 and 
						me.me_empwsID=empws.empws_id and empws.empws_metID=met.met_id 
						and met.met_particular NOT IN ('Seasonal','Project Base','Open-Term/Fixed') 
						and me.me_mecID IN (1, 4) order by emps.emps_periodDate, 
						me.LName asc";
		$r_anniversary 	= mysqli_query($conhris,$q_anniversary) or die(mysql_error());
		$d_anniversary 	= mysqli_num_rows($r_anniversary);
		if($d_anniversary > 0 ){
			while($d_anniversary = mysqli_fetch_assoc($r_anniversary)) {

				$employeeName 	= $d_anniversary['FName'].' '.$d_anniversary['MName'].' '.$d_anniversary['LName'];
				$employeeName 	= str_replace("-", " - ", $employeeName);
			    $employeeName 	= ucwords(strtolower($employeeName));
			    $employeeName 	= str_replace(" - ", "-", $employeeName);
				$serviceyear 	= date("Y", strtotime($d_anniversary['emps_periodDate']));
				$service 		= $year - $serviceyear;

				if($service <> 0){

					$eventcounter = $eventcounter + 1;

					if($service == 1){
						$services = $service.' Year of Service';
					}else{
						$services = $service.' Years of Service';
					}

					if($d_anniversary['CallSign'] === '*'){
						$CallSign = '';
					}else{
						$CallSign = ' ('.strtoupper($d_anniversary['CallSign']).')';
					}

					$src = "http://127.0.0.1/motormate_hrms/".$d_anniversary['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../motormate_hrms/".$d_anniversary['me_imageLink'];
					}else{
						$imagesource = "../../motormate_hrms/dist/img/temp.png";
					}

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-success bg-gradient mb-2"><i class="mdi mdi-star"></i> Anniversary Celebration</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date("YMd", strtotime($d_anniversary['emps_periodDate']))).'</p>
	                                </div>
	                            </div>

	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-1">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">'.$employeeName.'</h5>
	                                    <p class="mb-0">'.$d_anniversary['mpos_particular'].'</p>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <div class="hstack gap-3">
	                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
	                                            <a href="#" class="text-success"><i class="ri-checkbox-circle-fill align-bottom me-1"></i>'.$services.'</a>
	                                        </div>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </li>

					';

				}
			}
		}

		$q_EmpStatus 	= "SELECT * FROM masterfile_employee as me, 
						employmentdesignation as empd, masterfile_position as mpos, branch as b, 
						company as c, employmentstatus as emps, employmentworkstatus as empws, 
						masterfile_employmenttype as met WHERE 
						me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id 
						and empd.empd_branchID=b.branch_id and b.comp_id=c.comp_id and 
						me.me_empsID=emps.emps_id and me.me_empwsID=empws.empws_id 
						and empws.empws_metID=met.met_id and met.met_particular NOT IN 
						('Seasonal','Project Base','Open-Term/Fixed') and me.me_mecID IN (1, 4) 
						and emps.emps_periodDate='$dateNow' order by emps.emps_periodDate, me.LName asc";
		$r_EmpStatus 	= mysqli_query($conhris,$q_EmpStatus) or die(mysql_error());
		$d_EmpStatus 	= mysqli_num_rows($r_EmpStatus);
		if($d_EmpStatus > 0 ){
			while($d_EmpStatus = mysqli_fetch_assoc($r_EmpStatus)) {

				$mes_id 		= $d_EmpStatus['emps_mesID'];
				$mes_particular = "Error";
				$q_MEmpStatus 	= "SELECT * FROM masterfile_employmentstatus WHERE mes_id='$mes_id'";
				$r_MEmpStatus 	= mysqli_query($conhris,$q_MEmpStatus) or die(mysql_error());
				$d_MEmpStatus 	= mysqli_num_rows($r_MEmpStatus);
				if($d_MEmpStatus > 0 ){
					while($d_MEmpStatus = mysqli_fetch_assoc($r_MEmpStatus)) {
						$mes_particular = ucwords($d_MEmpStatus['mes_particular']);
					}
				}

				$employeeName 	= $d_EmpStatus['FName'].' '.$d_EmpStatus['MName'].' '.$d_EmpStatus['LName'];
				$employeeName 	= str_replace("-", " - ", $employeeName);
			    $employeeName 	= ucwords(strtolower($employeeName));
			    $employeeName 	= str_replace(" - ", "-", $employeeName);
				$serviceyear 	= date("Y", strtotime($d_EmpStatus['emps_periodDate']));
				$service 		= $year - $serviceyear;

				if($service <> 0){

					$eventcounter = $eventcounter + 1;

					if($service == 1){
						$services = $service.' Year of Service';
					}else{
						$services = $service.' Years of Service';
					}

					if($d_EmpStatus['CallSign'] === '*'){
						$CallSign = '';
					}else{
						$CallSign = ' ('.strtoupper($d_EmpStatus['CallSign']).')';
					}

					$src = "http://127.0.0.1/motormate_hrms/".$d_EmpStatus['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../motormate_hrms/".$d_EmpStatus['me_imageLink'];
					}else{
						$imagesource = "../../motormate_hrms/dist/img/temp.png";
					}

					if($mes_id == 1){
						$statusColor = "success";
					}else{
						$statusColor = "danger";
					}

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$statusColor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mes_particular.'</div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-muted fs-sm">'.strtoupper(date("YMd", strtotime($d_EmpStatus['emps_periodDate']))).'</p>
	                                </div>
	                            </div>

	                            <div class="d-flex align-items-start">

	                                <div class="flex-shrink-0 avatar-xs me-1">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
	                                </div>
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">'.$employeeName.'</h5>
	                                    <p class="mb-0">'.$d_EmpStatus['mpos_particular'].'</p>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <div class="hstack gap-3">
	                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel">
	                                            <a href="#" class="text-'.$statusColor.'"><i class="ri-checkbox-circle-fill align-bottom me-1"></i> '.$services.'</a>
	                                        </div>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </li>

					';

				}
			}
		}

		if($eventcounter == 0){

			echo '
				<li class="list-group-item border-top border-dashed">
                    <div>
						<div class="card rounded-0 border-0 shadow-none mb-0">
		                    <div class="card-body">
			                    <div class="text-center py-5">
			                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
			                        <h5 class="mt-2">" Hooray! No Event Found "</h5>
			                        <p class="text-muted mb-0">We did not find any Employee Event.</p>
			                    </div>
				            </div>
				        </div>
				    </div>
                </li>

			';

		}

	}

	if($master_key === 'recentactivities'){

		$activityCount 	= 0;
		$q_activities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka 
						WHERE ta.ta_mtkaID=mtka.mtka_id and ta.ta_approvedRemark='approved' and ('".$dateNow."' BETWEEN ta.ta_periodStart 
						and ta.ta_periodEnd) and ta.ta_mtkaID=mtka.mtka_id and mtka.mtka_id NOT IN (20,9) order by mtka.mtka_particular asc, 
						ta.ta_createdAt desc";
		$r_activities 	= mysqli_query($conhris,$q_activities) or die(mysql_error());
		$d_activities 	= mysqli_num_rows($r_activities);
		if($d_activities > 0 ){
			while($d_activities = mysqli_fetch_assoc($r_activities)) {

				$ta_empID 		= $d_activities['ta_empID'];
				$ta_id 			= $d_activities['ta_id'];
				$position 		= "unknown";
				$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				$employeeName 	= "Error";
				$branch_name 	= "Error";

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id and 
							me.me_empwsID<>'0' and me.me_empdID<>'0' and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and EmpID='$ta_empID'";

				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						// $employeeName 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
						if($d_employee['MName'] === ""){
							$employeeName 	= $d_employee['FName'].' '.$d_employee['LName'];
						}else{
							$employeeName 	= $d_employee['FName'].' '.strtoupper(substr($d_employee['MName'], 0, 1)).'. '.$d_employee['LName'];
						}
						
						$employeeName 	= str_replace("-", " - ", $employeeName);
					    $employeeName 	= ucwords(strtolower($employeeName));
					    $employeeName 	= str_replace(" - ", "-", $employeeName);
						$me_empwsID 	= $d_employee['me_empwsID'];
						$branch_name 	= strtoupper($d_employee['branch_name']);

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

						$q_workstat = "SELECT * FROM employmentworkstatus as empws, 
									masterfile_employmenttype as met WHERE empws.empws_metID=met.met_id 
									and empws.empws_id='$me_empwsID' and met.met_particular NOT IN 
									('Seasonal','Project Base','Open-Term/Fixed')";
						$r_workstat = mysqli_query($conhris,$q_workstat) or die(mysql_error());
						$d_workstat = mysqli_num_rows($r_workstat);
						if($d_workstat > 0 ){
							while($d_workstat = mysqli_fetch_assoc($r_workstat)) {
								$workstatus = ucwords(strtolower($d_workstat['met_particular']));
					    	}
						}else{
							$workstatus = "unknown";
						}

						$position = $d_employee['mpos_particular'];


					}
				}

				if($d_activities['ta_periodDays'] == 0.5){
					$numofdays = "Half Day";
				}else{
					$numofdays = $d_activities['ta_periodDays'].' Days';
				}

				$activityCount = $activityCount + 1;

				if($d_activities['ta_periodStart'] === $d_activities['ta_periodEnd']){

                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['ta_periodStart'])));

                }else{

                	$idPeriodDate 	= strtoupper(date("YMd", strtotime($d_activities['ta_periodStart'])))
                					.' • '.strtoupper(date("YMd", strtotime($d_activities['ta_periodEnd'])));
                }

                $mtka_particular 	= $d_activities['mtka_particular'];
				$mtka_type 			= $d_activities['mtka_type'];
				if($mtka_type === "approvedwithpay" || $mtka_type === "withadditional"){
					$categorycolor 	= "success";
				}else if($mtka_type === "approvedwithoutpay" || $mtka_type === "withdeduction"){
					$categorycolor 	= "danger";
				}else if($mtka_type === "bothwithandwithout"){
					$categorycolor 	= "info";
				}else{
					$categorycolor 	= "warning";
				}

				echo '

					<li class="list-group-item border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$categorycolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.ucwords($d_activities['mtka_particular']).'</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-muted fs-sm">'.$idPeriodDate.'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                                <div class="flex-shrink-0 avatar-xs me-1">
                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
                                </div>
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">'.$employeeName.'</h5>
                                    <p class="mb-0">'.$branch_name.', '.$position.'</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">
                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Number of Days">
                                            <a href="#" class="text-'.$categorycolor.'"><i class="ri-file-mark-line align-bottom me-1"></i>'.$numofdays.'</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

				';
				

			}

		}

		if($activityCount == 0){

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


	

	

	// -------- old codes here ------------------>

	// if($master_key === 'companyTally'){

	// 	$companyTally = 0;

	// 	$q_company 	= "SELECT * FROM company WHERE comp_status='active'";
	// 	$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
	// 	$d_company 	= mysqli_num_rows($r_company);
	// 	if($d_company > 0 ){
	// 		while($d_company = mysqli_fetch_assoc($r_company)) {

	// 			$companyTally 	= $companyTally + 1;
	// 			$tempcount 		= $companyTally/2;
	// 			$comp_id 		= $d_company['comp_id'];
	// 			$imagesource 	= "../assets/images/hris.icon/hris_dashboard.png";

	// 			$q_meCount = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
	// 					masterfile_position as mpos, employmentstatus as emps, branch as br, 
	// 					company as com WHERE me.me_empsID=emps.emps_id 
	// 					and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empdID=empd.empd_id 
	// 					and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	// 					and br.comp_id=com.comp_id and com.comp_id='$comp_id' and me.me_mecID='1'";
	// 			$r_meCount = mysqli_query($conhris,$q_meCount) or die(mysql_error());
	// 			$d_meCount = mysqli_fetch_row($r_meCount);

	// 			echo '

	// 				<li class="list-group-item border-top border-dashed">
    //                     <div>
    //                         <div class="d-flex align-items-start">

    //                             <div class="flex-shrink-0 avatar-xs me-1">
    //                                 <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
    //                             </div>
    //                             <div class="flex-grow-1 text-muted">
    //                                 <h5 class="fs-md mb-0">'.strtoupper($d_company['comp_name']).'</h5>
    //                                 <p class="mb-0">'.strtoupper($d_company['comp_serial']).'</p>
    //                             </div>';
    //                             if($d_meCount[0] == 0){

    //                             	echo '
    //                             	<div class="flex-shrink-0">
	//                                     <div class="hstack gap-3">
	//                                         <div data-bs-toggle="tooltip" data-bs-placement="top" title="No Employee">
	//                                             <a href="#" class="text-info"><i class="ri-user-line align-bottom me-1"></i>'.$d_meCount[0].'</a>
	//                                         </div>
	//                                     </div>
	//                                 </div>

	//                                	';

    //                             }else{

    //                             	echo '
    //                             	<div class="flex-shrink-0">
	//                                     <div class="hstack gap-3">
	//                                         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Employee" class="text-center">
	//                                             <a href="#" class="text-success""><i class="ri-user-line align-bottom me-1"></i> '.$d_meCount[0].'</a>
	//                                         </div>
	//                                         <div class="vr"></div>
	//                                         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
	//                                             <a href="#" class="text-info" 
	//                                             id="printable*#*#*'.
	//                                             	$comp_id.'">
	//                                             	<i class="ri-printer-line align-bottom me-1"></i></a>
	//                                         </div>
	//                                     </div>
	//                                 </div>

	//                                	';

    //                             }
                                

    //                         echo '</div>
    //                     </div>
    //                 </li>

	// 			';

	// 		}
	// 	}

	// 	if($companyTally == 0){

	// 		echo '
	// 			<li class="list-group-item border-top border-dashed">
    //                 <div>
	// 					<div class="card rounded-0 border-0 shadow-none mb-0">
	// 	                    <div class="card-body">
	// 		                    <div class="text-center py-5">
	// 		                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	// 		                        <h5 class="mt-2">" Hooray! No Company Tally Found "</h5>
	// 		                        <p class="text-muted mb-0">We did not find any Company Tally.</p>
	// 		                    </div>
	// 			            </div>
	// 			        </div>
	// 			    </div>
    //             </li>

	// 		';

	// 	}

	// }


	// if($master_key === 'branchTally'){

	// 	$comp_id 	= $_POST['comp_id'];
	// 	$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_status='active'";
	// 	$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
	// 	$d_branch 	= mysqli_num_rows($r_branch);
	// 	if($d_branch > 0 ){
	// 		while($d_branch = mysqli_fetch_assoc($r_branch)) {

	// 			// $tempcount 		= $companyTally/2;
	// 			$branch_id 		= $d_branch['branch_id'];
	// 			$imagesource 	= "../assets/images/hris.icon/hris_dashboard.png";

	// 			$q_meCount = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, 
	// 					masterfile_position as mpos, employmentstatus as emps, branch as br, 
	// 					company as com WHERE me.me_empsID=emps.emps_id 
	// 					and (emps.emps_mesID='1' or emps.emps_mesID='21') and me.me_empdID=empd.empd_id 
	// 					and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	// 					and br.comp_id=com.comp_id and br.branch_id='$branch_id' and me.me_mecID='1'";
	// 			$r_meCount = mysqli_query($conhris,$q_meCount) or die(mysql_error());
	// 			$d_meCount = mysqli_fetch_row($r_meCount);

	// 			echo '

	// 				<li class="list-group-item border-top border-dashed">
    //                     <div>
    //                         <div class="d-flex align-items-start">

    //                             <div class="flex-shrink-0 avatar-xs me-1">
    //                                 <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="user-pic">
    //                             </div>
    //                             <div class="flex-grow-1 text-muted">
    //                                 <h5 class="fs-md mb-0">'.strtoupper($d_branch['branch_name']).'</h5>
    //                                 <p class="mb-0">'.strtoupper($d_branch['branch_serial']).'</p>
    //                             </div>';
    //                             if($d_meCount[0] == 0){

    //                             	echo '
    //                             	<div class="flex-shrink-0">
	//                                     <div class="hstack gap-3">
	//                                         <div data-bs-toggle="tooltip" data-bs-placement="top" title="No Employee">
	//                                             <a href="#" class="text-info"><i class="ri-user-line align-bottom me-1"></i>'.$d_meCount[0].'</a>
	//                                         </div>
	//                                     </div>
	//                                 </div>

	//                                	';

    //                             }else{

    //                             	echo '
    //                             	<div class="flex-shrink-0">
	//                                     <div class="hstack gap-3">
	//                                         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Employee" class="text-center">
	//                                             <a href="#" class="text-success""><i class="ri-user-line align-bottom me-1"></i> '.$d_meCount[0].'</a>
	//                                         </div>
	//                                         <div class="vr"></div>
	//                                         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Print">
	//                                             <a href="#" class="text-info" 
	//                                             id="printable*#*#*'.
	//                                             	$branch_id.'">
	//                                             	<i class="ri-printer-line align-bottom me-1"></i></a>
	//                                         </div>
	//                                     </div>
	//                                 </div>

	//                                	';

    //                             }
                                

    //                         echo '</div>
    //                     </div>
    //                 </li>

	// 			';

	// 		}
	// 	}else{

	// 		echo '
	// 			<li class="list-group-item border-top border-dashed">
    //                 <div>
	// 					<div class="card rounded-0 border-0 shadow-none mb-0">
	// 	                    <div class="card-body">
	// 		                    <div class="text-center py-5">
	// 		                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	// 		                        <h5 class="mt-2">" Hooray! No Branch Tally Found "</h5>
	// 		                        <p class="text-muted mb-0">We did not find any Branch Tally.</p>
	// 		                    </div>
	// 			            </div>
	// 			        </div>
	// 			    </div>
    //             </li>

	// 		';

	// 	}

	// }

	


	if($master_key === 'printEmployeeTallyCategory'){

		$_SESSION['printmecKey'] 		= $_POST["mecKey"];
		$_SESSION['printmecID'] 		= $_POST["mecID"];
		$_SESSION['printmecName'] 		= $_POST["mecName"];
		$_SESSION['cardprintOption'] 	= $_POST["cardprintOption"];
		$_SESSION['headercompID'] 		= $_POST["mecID"]; 

	}

	if($master_key === 'printEmployeeTallyAnalytics'){

		$_SESSION['printmecKey'] 		= $_POST["analyticsKey"];
		$_SESSION['printmecID'] 		= $_POST["analyticsID"];
		$_SESSION['printmecName'] 		= $_POST["analyticsName"];
		$_SESSION['cardprintOption'] 	= $_POST["cardprintOption"];

	}

	if($master_key === 'printEmployeeTallyInactive'){

		$_SESSION['exitcompanyKey']		= $_POST["exitcompanyKey"];
		$_SESSION['exitcompanyID']		= $_POST["exitcompanyID"];
		$_SESSION['exitcompanyName']	= $_POST["exitcompanyName"];
		$_SESSION['exitcomprintoption']	= $_POST["exitcomprintoption"];
		$_SESSION['headercompID'] 		= $_POST["headercompID"]; 

	}

	if($master_key === 'printEmployeeTally'){

		$_SESSION['companyKey']		= $_POST["companyKey"];
		$_SESSION['companyID']		= $_POST["companyID"];
		$_SESSION['companyName']	= $_POST["companyName"];
		$_SESSION['comprintoption']	= $_POST["comprintoption"];
		$_SESSION['headercompID'] 	= $_POST["headercompID"]; 

	}


	if($master_key === 'idYear'){

		$end_year = date('Y')-4;
		for ($x = date('Y'); $x >= $end_year; $x--) {

			echo '<button class="dropdown-item" id="overviewYear*+*+*'.$x.'">'.$x.'</button>';

		}

	}

	include("conn_close.php");
	
 ?>