<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$currentdate 		= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$hris_yearhired 	= $_SESSION['hris_yearhired'];
	$hris_empstatus 	= $_SESSION['hris_empstatus'];
	$ttsd_createdBy 	= $_SESSION['hris_EmpID'];
	$ttsd_createdAt		= date('Y/m/d H:i:s');
	$ttsd_modifiedBy 	= $_SESSION['hris_EmpID'];
	$ttsd_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory 	= $_SESSION['config_category'];
	$userdepartmentID 	= $_SESSION['hris_departmentID'];
	$userbranchID 		= $_SESSION['branch_id'];

	if($master_key === 'modaldutyhoursscheduleconfirmationEvent'){
		
		$ttsd_id 			= $_POST["ttsd_id"];
		$ttsd_EmpID 		= $_POST["EmpID"];
		$ttsd_periodYear 	= date('Y', strtotime($_POST["ttsd_periodStart"]));
		$ttsd_periodStart 	= date('Y-m-d', strtotime($_POST["ttsd_periodStart"]));
		$ttsd_periodEnd 	= date('Y-m-d', strtotime($_POST["ttsd_periodEnd"]));
		$ttsd_periodDays 	= $_POST["ttsd_periodDays"];
		$ttsd_tdhID 		= $_POST["tdh_id"];
		$ttsd_timein 		= date('H:i:s', strtotime($_POST["tdh_timein"]));
		$ttsd_timeout 		= date('H:i:s', strtotime($_POST["tdh_timeout"]));
		$ttsd_break 		= $_POST["tdh_break"];
		$ttsd_hours 		= $_POST["tdh_hours"];

		if($ttsd_id == 0){

			$q_tschedulecnt = "SELECT COUNT(*) FROM timekeepingtimescheduler WHERE ttsd_tdhID='$ttsd_tdhID' and ttsd_EmpID='$ttsd_EmpID' 
							and (ttsd_periodStart='$ttsd_periodStart' or ttsd_periodEnd='$ttsd_periodEnd')"; 
			$r_tschedulecnt = mysqli_query($conhris,$q_tschedulecnt) or die(mysql_error());
			$d_tschedulecnt = mysqli_fetch_row($r_tschedulecnt);

			if($d_tschedulecnt[0] == 0){
				$ttsd_serial 	= 'duty'.substr(uniqid(), 5, 8);
				$q_intscheduler = "INSERT INTO timekeepingtimescheduler VALUES(null,'$ttsd_serial','$ttsd_EmpID','$ttsd_periodYear',
								'$ttsd_periodStart','$ttsd_periodEnd','$ttsd_periodDays','$ttsd_tdhID','$ttsd_timein','$ttsd_timeout',
								'$ttsd_break','$ttsd_hours','active','$ttsd_createdBy','$ttsd_createdAt','$ttsd_modifiedBy','$ttsd_modifiedAt')";
				$r_intscheduler = mysqli_query($conhris,$q_intscheduler) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uptscheduler = "UPDATE timekeepingtimescheduler SET ttsd_periodYear='$ttsd_periodYear', ttsd_periodStart='$ttsd_periodStart', 
							ttsd_periodEnd='$ttsd_periodEnd', ttsd_periodDays='$ttsd_periodDays', ttsd_tdhID='$ttsd_tdhID', 
							ttsd_timein='$ttsd_timein', ttsd_timeout='$ttsd_timeout', ttsd_break='$ttsd_break', ttsd_hours='$ttsd_hours', 
							ttsd_modifiedBy='$ttsd_modifiedBy', ttsd_modifiedAt='$ttsd_modifiedAt' WHERE ttsd_id ='$ttsd_id'";
			$r_uptscheduler = mysqli_query($conhris,$q_uptscheduler) or die(mysql_error());
			echo "altered";

		}
	}

	if($master_key === 'modaldutyhoursscheduleconfirmationRemoveEvent'){

		$ttsd_id 		= $_POST["ttsd_id"];
		// $q_uptscheduler = "UPDATE timekeepingtimescheduler SET ttsd_status='cancelled', ttsd_modifiedBy='$ttsd_modifiedBy', 
		// 				ttsd_modifiedAt='$ttsd_modifiedAt' WHERE ttsd_id ='$ttsd_id'";
		// $r_uptscheduler = mysqli_query($conhris,$q_uptscheduler) or die(mysql_error());
		$q_deltscheduler 	= "DELETE FROM timekeepingtimescheduler WHERE ttsd_id='$ttsd_id'";
		$r_deltscheduler 	= mysqli_query($conhris,$q_deltscheduler) or die(mysql_error());
		echo "Successfully Cancelled!";

	}



	if($master_key === 'showlistofmasterfilescheduler'){

		$ttsd_EmpID 	= $_POST["EmpID"];
		$q_tscheduler 	= "SELECT * FROM timekeepingtimescheduler WHERE ttsd_EmpID='$ttsd_EmpID' order by ttsd_periodStart desc";
        $r_tscheduler   = mysqli_query($conhris,$q_tscheduler) or die(mysql_error());
        $d_tscheduler  	= mysqli_num_rows($r_tscheduler);
        if($d_tscheduler > 0 ){
            while($d_tscheduler = mysqli_fetch_assoc($r_tscheduler)) {

                $ttsd_id 			= $d_tscheduler['ttsd_id'];
                $ttsd_serial 		= strtoupper($d_tscheduler['ttsd_serial']);
                $ttsd_periodStart 	= $d_tscheduler['ttsd_periodStart'];
                $ttsd_periodEnd 	= $d_tscheduler['ttsd_periodEnd'];
                $ttsd_periodDays 	= $d_tscheduler['ttsd_periodDays'];
                $ttsd_timein 		= $d_tscheduler['ttsd_timein'];
                $ttsd_timeout 		= $d_tscheduler['ttsd_timeout'];
                $ttsd_break 		= $d_tscheduler['ttsd_break'];
                $ttsd_hours 		= $d_tscheduler['ttsd_hours'];
                $ttsd_status 		= $d_tscheduler['ttsd_status'];
                

                $ttsd_tdhID 		= $d_tscheduler['ttsd_tdhID'];
                $ttsd_createdBy 	= $d_tscheduler['ttsd_createdBy'];
                $ttsd_createdAt 	= date('M d, Y h:iA', strtotime($d_tscheduler['ttsd_createdAt']));
                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

                $pHours = $ttsd_periodDays.' days';
                if($ttsd_periodStart === $ttsd_periodEnd){
                	if($ttsd_tdhID == 1){
	                	$pHours = "Open Date";
	            	}
                	$dRange = date('M d, Y', strtotime($ttsd_periodStart));
                }else{
                	$dRange = date('M d, Y', strtotime($ttsd_periodStart)).' - '.date('M d, Y', strtotime($ttsd_periodEnd));
                }

                $q_mtdutyhours = "SELECT * FROM masterfile_tdutyhours WHERE tdh_id='$ttsd_tdhID'";
				$r_mtdutyhours = mysqli_query($conhris,$q_mtdutyhours) or die(mysql_error());
				$d_mtdutyhours = mysqli_num_rows($r_mtdutyhours);
				if($d_mtdutyhours > 0 ){
					while($d_mtdutyhours = mysqli_fetch_assoc($r_mtdutyhours)) {
						$tdh_particular = $d_mtdutyhours['tdh_particular'];
						$tdh_timein 	= date('h:iA', strtotime($d_mtdutyhours['tdh_timein']));
						$tdh_timeout 	= date('h:iA', strtotime($d_mtdutyhours['tdh_timeout']));
						$tdh_break 		= $d_mtdutyhours['tdh_break'];
						$tdh_hours 		= $d_mtdutyhours['tdh_hours'];
						if($tdh_break == 0){
							$breaknotation = "out";
						}else{
							$breaknotation = $tdh_break.' hr';
						}
						// $tdh_particular = $tdh_hours.' hrs, '.strtoupper($d_mtdutyhours['tdh_particular']).', '.$tdh_timein.' - '.
						// 				$tdh_timeout.' with '.$breaknotation.' break';
						$tdh_particular = $tdh_timein.' - '.$tdh_timeout.' with '.$breaknotation.' break, '.$tdh_hours.' hrs, '.
										strtoupper($d_mtdutyhours['tdh_particular']);
					}
				}else{
					$tdh_particular = "Err schedule";
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$ttsd_createdBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						if($d_employee['MName'] === ""){
							$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
						}else{
							$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
						}
						$employeeName 	= str_replace("-", " - ", $employeeName);
					    $employeeName 	= ucwords(strtolower($employeeName));
					    $employeeName 	= str_replace(" - ", "-", $employeeName);
						$imgsource 	= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($imgsource)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}else{
					$employeeName 	= "Error";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
				}

				if($ttsd_status === "active"){
					$bgcolor = "success";
					$shifting = "New";
                }else{
                	$bgcolor = "danger";
                	$shifting = "Cancelled";
                }

				echo '

					<li class="list-group-item border-top border-dashed">
                        <div>
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2"><i class="ri-calendar-todo-line align-bottom"></i> '.$shifting.' Shifting</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <p class="text-secondary fs-sm">'.strtoupper($ttsd_createdAt).'</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">

                            	<div class="chat-user-img flex-shrink-0 me-1">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
                                
                                <div class="flex-grow-1 text-muted">
                                    <h5 class="fs-md mb-0">Schedule : '.$tdh_particular.'</h5>
                                    <p class="mb-0">'.strtoupper($dRange).', <b class="text-dark">'.$pHours.'</b></p>
                                </div>
                                <div class="flex-shrink-0">
                                    <div class="hstack gap-3">';

                                    	if(date('Y-m-d', strtotime($ttsd_periodEnd)) >= $currentdate || $configCategory === "superadministrator" || $configCategory === "hrmanager" || $configCategory === "hrtimekeeping"){

                                    		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
								                    <a href="#" 
								                    	id="edit*+*+*'.
								                    	$ttsd_id.'*+*+*'.
								                    	date('M d, Y', strtotime($ttsd_periodStart)).'*+*+*'.
								                    	date('M d, Y', strtotime($ttsd_periodEnd)).'*+*+*'.
								                    	$ttsd_periodDays.'*+*+*'.
								                    	$ttsd_timein.'*+*+*'.
								                    	$ttsd_timeout.'*+*+*'.
								                    	$ttsd_break.'*+*+*'.
								                    	$ttsd_hours.'*+*+*'.
								                    	$ttsd_tdhID.'*+*+*'.
								                    	$tdh_particular.'">
								                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

		                                	echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
								                    <a href="#" 
								                    	id="remove*+*+*'.
								                    	$ttsd_id.'*+*+*'.
								                    	date('M d, Y', strtotime($ttsd_periodStart)).'*+*+*'.
								                    	date('M d, Y', strtotime($ttsd_periodEnd)).'*+*+*'.
								                    	$ttsd_periodDays.'*+*+*'.
								                    	$ttsd_timein.'*+*+*'.
								                    	$ttsd_timeout.'*+*+*'.
								                    	$ttsd_break.'*+*+*'.
								                    	$ttsd_hours.'*+*+*'.
								                    	$ttsd_tdhID.'*+*+*'.
								                    	$tdh_particular.'">
								                    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

                                    	}else{

                                    		echo '
		                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="close schedule">
								                    <a href="#" 
								                    	id="closed*+*+*'.
								                    	$ttsd_id.'*+*+*'.
								                    	date('M d, Y', strtotime($ttsd_periodStart)).'*+*+*'.
								                    	date('M d, Y', strtotime($ttsd_periodEnd)).'*+*+*'.
								                    	$ttsd_periodDays.'*+*+*'.
								                    	$ttsd_timein.'*+*+*'.
								                    	$ttsd_timeout.'*+*+*'.
								                    	$ttsd_break.'*+*+*'.
								                    	$ttsd_hours.'*+*+*'.
								                    	$ttsd_tdhID.'*+*+*'.
								                    	$tdh_particular.'">
								                    	<i class="ri-check-line text-success align-bottom me-1"></i>
								                    </a>
								                </div>
		                                	';

                                    	}

	                                	// if($configCategory === "superadministrator" 
	                                	// 		|| $configCategory === "hrmanager" 
	                                	// 			|| $configCategory === "hrtimekeeping"){

                                    	// 	echo '
		                                // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
								        //             <a href="#" 
								        //             	id="remove*+*+*'.
								        //             	$ttsd_id.'*+*+*'.
								        //             	date('M d, Y', strtotime($ttsd_periodStart)).'*+*+*'.
								        //             	date('M d, Y', strtotime($ttsd_periodEnd)).'*+*+*'.
								        //             	$ttsd_periodDays.'*+*+*'.
								        //             	$ttsd_timein.'*+*+*'.
								        //             	$ttsd_timeout.'*+*+*'.
								        //             	$ttsd_break.'*+*+*'.
								        //             	$ttsd_hours.'*+*+*'.
								        //             	$ttsd_tdhID.'*+*+*'.
								        //             	$tdh_particular.'">
								        //             	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
								        //             </a>
								        //         </div>
		                                // 	';

                                    	// }

                                    echo '
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

				';


				// <div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Service">
                //     <a href="#" 
                //     	id="print*+*+*'.
                //     	$me_EmpID.'*+*+*'.
                //     	$getFirstDay.'*+*+*'.
                //     	$getLastDay.'*+*+*'.
                //     	$employeeName.'*+*+*'.
                //     	$SalesTotalAmt.'" 
                //     	class="'.$textcolor.'">
                //     	<i class="'.$texticon.' align-bottom me-1"></i>'.
                //     	number_format($SalesTotalAmt,2).' • '.number_format($getpercentage,2).'%
                //     </a>
                // </div>

            }
        }else{

        	echo '

				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center p-5">
			                            <div class="ri-search-eye-line text-primary display-5" role="status">
			                                <span class="visually-hidden disable-5">Loading...</span>
			                            </div>
			                            <div class="mt-2">
			                                <h5 class="mt-2" id="searchresultName">" Uh oh, No Search Found "</h5>
                                        	<p class="text-muted mb-0">We did not find any schedule in the List.</p>
			                            </div>
			                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

			';

        }

	}


	if($master_key === 'getEmployee'){

		$employeeCount 		= 0;
		$idSearchEmployee 	= $_POST["searchemployee"];

		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,4,5)
						and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
						br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' 
						or me.CallSign LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
						or me.me_companyID LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";
		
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

			if($configCategory === "branchhead"){

				$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,4,5) 
							and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and empd.empd_branchID='$userbranchID' and com.comp_id in ('$selected_id') and 
							(me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign 
							LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID 
							LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";

			}else if($configCategory === "rohdivisionmanager"){

				$listofbranch 	= '';
				$q_listofbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'";
				$r_listofbranch = mysqli_query($conhris,$q_listofbranch) or die(mysql_error());
				$d_listofbranch = mysqli_num_rows($r_listofbranch);
				if($d_listofbranch > 0 ){
					while($d_listofbranch = mysqli_fetch_assoc($r_listofbranch)) {
						$listofbranch = $listofbranch.', '.$d_listofbranch['emprb_branchID'];
					}
				}
				$get_listbranch = substr($listofbranch, 1);
				$lbrancharray 	= array_map('intval', explode(',', $get_listbranch));
				$selectedbranch = implode("','", $lbrancharray);

				$listofcompany 	= '';
				$q_listofcomp 	= "SELECT DISTINCT(emprb_compID) FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' 
								and emprb_status='active'";
				$r_listofcomp 	= mysqli_query($conhris,$q_listofcomp) or die(mysql_error());
				$d_listofcomp 	= mysqli_num_rows($r_listofcomp);
				if($d_listofcomp > 0 ){
					while($d_listofcomp = mysqli_fetch_assoc($r_listofcomp)) {
						$listofcompany = $listofcompany.', '.$d_listofcomp['emprb_compID'];
					}
				}
				$get_listcomp 	= substr($listofcompany, 1);
				$lcompanyarray 	= array_map('intval', explode(',', $get_listcomp));
				$selectedcomp 	= implode("','", $lcompanyarray);

				$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,4,5) 
							and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and empd.empd_branchID in ('$selectedbranch') and com.comp_id in ('$selectedcomp') and 
							(me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign 
							LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID 
							LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";

			}else if($configCategory === "hrmanager" || $configCategory === "hrtimekeeping" || $configCategory === "corporatemanager"){

				$q_counter = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,4,5) 
							and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
							(me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign 
							LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID 
							LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";

			}else{

				$q_counter 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,4,5) 
							and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
							br.comp_id=com.comp_id and empd.empd_mdepID='$userdepartmentID' and com.comp_id in ('$selected_id') and 
							(me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign 
							LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID 
							LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";

			}
				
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

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
							masterfile_position as mpos, employmentstatus as emps, branch as br, 
							company as com WHERE me.me_empsID=emps.emps_id 
							and emps.emps_mesID IN (1,4,5) and me.me_empdID=empd.empd_id and 
							empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
							and br.comp_id=com.comp_id and (me.FName LIKE '%".$idSearchEmployee."%' 
							or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign LIKE 
							'%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' 
							or me.me_companyID LIKE '%".$idSearchEmployee."%') 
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

				if($configCategory === "branchhead"){

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,4,5) 
								and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
								br.comp_id=com.comp_id and empd.empd_branchID='$userbranchID' and com.comp_id in ('$selected_id') and 
								(me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign 
								LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID 
								LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";

				}else if($configCategory === "rohdivisionmanager"){

					$listofbranch 	= '';
					$q_listofbranch = "SELECT * FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' and emprb_status='active'";
					$r_listofbranch = mysqli_query($conhris,$q_listofbranch) or die(mysql_error());
					$d_listofbranch = mysqli_num_rows($r_listofbranch);
					if($d_listofbranch > 0 ){
						while($d_listofbranch = mysqli_fetch_assoc($r_listofbranch)) {
							$listofbranch = $listofbranch.', '.$d_listofbranch['emprb_branchID'];
						}
					}
					$get_listbranch = substr($listofbranch, 1);
					$lbrancharray 	= array_map('intval', explode(',', $get_listbranch));
					$selectedbranch = implode("','", $lbrancharray);

					$listofcompany 	= '';
					$q_listofcomp 	= "SELECT DISTINCT(emprb_compID) FROM employmentreassignment_branch WHERE emprb_EmpID='$hris_EmpID' 
									and emprb_status='active'";
					$r_listofcomp 	= mysqli_query($conhris,$q_listofcomp) or die(mysql_error());
					$d_listofcomp 	= mysqli_num_rows($r_listofcomp);
					if($d_listofcomp > 0 ){
						while($d_listofcomp = mysqli_fetch_assoc($r_listofcomp)) {
							$listofcompany = $listofcompany.', '.$d_listofcomp['emprb_compID'];
						}
					}
					$get_listcomp 	= substr($listofcompany, 1);
					$lcompanyarray 	= array_map('intval', explode(',', $get_listcomp));
					$selectedcomp 	= implode("','", $lcompanyarray);

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,4,5) 
								and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
								br.comp_id=com.comp_id and empd.empd_branchID in ('$selectedbranch') and com.comp_id in ('$selectedcomp') and 
								(me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign 
								LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID 
								LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";

				}else if($configCategory === "hrmanager" || $configCategory === "hrtimekeeping" || $configCategory === "corporatemanager"){

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,4,5) 
								and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
								br.comp_id=com.comp_id and com.comp_id in ('$selected_id') and 
								(me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign 
								LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID 
								LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";

				}else{

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
								employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and emps.emps_mesID IN (1,4,5) 
								and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
								br.comp_id=com.comp_id and empd.empd_mdepID='$userdepartmentID' and com.comp_id in ('$selected_id') and 
								(me.FName LIKE '%".$idSearchEmployee."%' or me.LName LIKE '%".$idSearchEmployee."%' or me.CallSign 
								LIKE '%".$idSearchEmployee."%' or me.MName LIKE '%".$idSearchEmployee."%' or me.me_companyID 
								LIKE '%".$idSearchEmployee."%') order by emps.emps_mesID asc limit 0,15";

				}

			}
			
			$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$EmpID 			= $d_employee['EmpID'];
					if($d_employee['MName'] === ""){
						$getName = $d_employee['FName'].' '.$d_employee['LName'];
					}else{
						$getName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
					}

					$empWStatusID 	= $d_employee['me_empwsID'];
					$positionName 	= $d_employee['mpos_particular'];
					$emps_mesID 	= $d_employee['emps_mesID'];
					$me_companyID 	= $d_employee['me_companyID'];
					$me_appID 		= $d_employee['me_appID'];
					$comp_name 		= $d_employee['comp_name'];
					$me_mcsID 		= $d_employee['me_mcsID'];
					$comp_id 		= $d_employee['comp_id'];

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

					// $q_mcivilStatus = "SELECT * from masterfile_civilstatus WHERE mcs_id='$me_mcsID'";
					// $r_mcivilStatus = mysqli_query($conhris,$q_mcivilStatus) or die(mysql_error());
					// $d_mcivilStatus = mysqli_num_rows($r_mcivilStatus);
					// if($d_mcivilStatus > 0 ){
					// 	while($d_mcivilStatus = mysqli_fetch_assoc($r_mcivilStatus)) {
					// 		echo '<th style="text-align:center;">'.strtoupper($d_mcivilStatus['mcs_particular']).'</th>';
					// 	}
					// }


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
	                                <a href="#'.$EmpID.'" 
	                                	id="idEmployee*+*+*'.
	                                	$EmpID.'*+*+*'.
	                                	strtoupper($getName).'*+*+*'.
	                                	$getwrkstatus.'*+*+*'.
	                                	$imagesource.'*+*+*'.
	                                	$positionName.'*+*+*'.
	                                	$getEmpStatus.'*+*+*'.
	                                	$me_companyID.'*+*+*'.
	                                	$me_appID.'*+*+*'.
	                                	$mes_particular.'*+*+*'.
	                                	$comp_name.'*+*+*'.
	                                	$me_mcsID.'*+*+*'.
	                                	$comp_id.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.ucwords(strtolower($getName)).'</p>
	                                </a>';

	                                if($mes_particular === "Active" || $mes_particular === "Transferred"){

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-check text-success"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';

	                                }else{

	                                	echo '<div class="text-muted fs-xs text-truncate"><i class="bi bi-person-x text-danger"></i> '.strtoupper(date('Y-M-d', strtotime($d_employee['emps_periodDate']))).'</div>';
	                                }
	                                
	                            echo '</div>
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

	include("conn_close.php");
	
 ?>