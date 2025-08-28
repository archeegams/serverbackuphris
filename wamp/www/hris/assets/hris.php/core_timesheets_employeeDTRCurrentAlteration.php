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
	$createdBy 		= $_SESSION['hris_EmpID'];
	$createdAt		= date('Y/m/d H:i:s');
	$periodYear 	= date('Y');

	if($master_key === 'showlistofmasterfileyearhistoryclosed'){
		for ($x = date('Y'); $x >= date('Y'); $x--) {
			echo '<option value="'.$x.'">'.$x.'</option>';
		}
	}


	if($master_key === 'showlistofmasterfileemployeewithdepartmenthistory'){

		$counter 			= 0;
		$comp_id 			= $_POST["comp_id"];
		$branch_id 			= $_POST["branch_id"];
		$branch_name 		= $_POST["branch_name"];
		$dep_ID 			= $_POST["dep_ID"];
		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$resperiondDay		= date('d', strtotime($resperiondend));
		if($resperiondDay == 15){
			$resperiondpyDate = date("Y-m-t", strtotime($resperiondend));
		}else{
			$resperiondpyDate = date("Y-m-d", strtotime("+15 days", strtotime($resperiondend)));
		}

		if($dep_ID == 0){
			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, timekeepingdtr as dtr 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and dtr.dtr_EmpID=me.EmpID and dtr.dtr_periodStart='$resperiondstart' and 
							dtr.dtr_periodEnd='$resperiondend' order by me.lname asc";
		}else{
			$q_memployeecnt = "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, timekeepingdtr as dtr 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and dtr.dtr_EmpID=me.EmpID and dtr.dtr_periodStart='$resperiondstart' and 
							dtr.dtr_periodEnd='$resperiondend' and mdep.mdep_id='$dep_ID' order by me.lname asc";
		}

		$r_memployeecnt = mysqli_query($conhris,$q_memployeecnt) or die(mysql_error());
		$d_memployeecnt = mysqli_fetch_row($r_memployeecnt);
		$memployeecnt 	= $d_memployeecnt[0];

		if($memployeecnt == 0){
			$height = "280";
		}else if($memployeecnt <= 10){
			$height = $memployeecnt * 58.3;
		}else{
			$height = "583";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($dep_ID == 0){

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, timekeepingdtr as dtr 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and dtr.dtr_EmpID=me.EmpID and dtr.dtr_periodStart='$resperiondstart' and 
							dtr.dtr_periodEnd='$resperiondend' order by me.lname asc";

			}else{

				$q_memployee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
							employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, timekeepingdtr as dtr 
							WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
							and empd.empd_branchID=br.branch_id and br.branch_id='$branch_id' and br.comp_id=com.comp_id and 
							empd.empd_mdepID=mdep.mdep_id and dtr.dtr_EmpID=me.EmpID and dtr.dtr_periodStart='$resperiondstart' and 
							dtr.dtr_periodEnd='$resperiondend' and mdep.mdep_id='$dep_ID' order by me.lname asc";

			}

			$r_memployee 	= mysqli_query($conhris,$q_memployee) or die(mysql_error());
			$d_memployee 	= mysqli_num_rows($r_memployee);
			if($d_memployee > 0 ){
				while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

					if($d_memployee['MName'] === ""){
						$employeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
					}else{
						$employeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
					}
					$EmpID 	= $d_memployee['EmpID'];
					$AppID 	= $d_memployee['me_appID'];
					$mpos_particular= strtoupper($d_memployee['mpos_particular']);
					
					$employeeName 	= str_replace("-", " - ", $employeeName);
				    $employeeName 	= str_replace(" - ", "-", $employeeName);
				    $hiredTDate 	= strtoupper(date('M d, Y', strtotime($d_memployee['emps_periodDate'])));

					if($d_memployee['CallSign'] === '*' || $d_memployee['CallSign'] === ''){
						$CallSign 	= '';
					}else{
						$CallSign 	= ', *'.strtoupper($d_memployee['CallSign']);
					}

					$src = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					if (@getimagesize($src)) {
						$imagesource = "../../../motormate_hrms/".$d_memployee['me_imageLink'];
					}else{
						$imagesource = "../../../motormate_hrms/dist/img/temp.png";
					}
					$dtr_status = $d_memployee['dtr_status'];

					if($dtr_status === "closed"){
						$itemcolor 	= "success";
					}else if($dtr_status === "open"){
						$itemcolor 	= "danger";
					}

					$dtr_status 	= $d_memployee['dtr_status'];

					// $q_mpysummary 	= "SELECT COUNT(*) FROM payroll_summary WHERE prs_EmpID='$EmpID' and prs_payrollStart='$resperiondstart' 
					// 				and prs_payrollEnd='$resperiondend'";
					// $r_mpysummary 	= mysqli_query($conhris,$q_mpysummary) or die(mysql_error());
					// $d_mpysummary 	= mysqli_fetch_row($r_mpysummary);

					echo '

						<li class="list-group-item list-group-item-'.$itemcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.str_replace(" ", "", strtoupper($employeeName)).'" class="p-0" 
	                                	id="dtrID*+*+*'.
	                                	$EmpID.'*+*+*'.
	                                	$AppID.'*+*+*'.
	                                	strtoupper($employeeName).''.$CallSign.'*+*+*'.
	                                	$resperiondstart.'*+*+*'.
	                                	$resperiondend.'*+*+*'.
	                                	$resperiondpyDate.'">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($employeeName).''.$CallSign.'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">
	                                	<i class="ri-file-zip-line text-'.$itemcolor.' align-bottom"></i> '.$mpos_particular.'
	                                </div>
	                            </div>';

	                            if($dtr_status === "closed"){

	                            	echo '
			                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="Open Daily Time Record">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="dtrsummary*+*+*'.
					                            $EmpID.'*+*+*'.
			                                	$AppID.'*+*+*'.
			                                	strtoupper($employeeName).''.$CallSign.'*+*+*'.
			                                	$resperiondstart.'*+*+*'.
			                                	$resperiondend.'*+*+*'.
			                                	$resperiondpyDate.'*+*+*'.
			                                	strtoupper(date('M d, Y', strtotime($resperiondstart))).'*+*+*'.
			                                	strtoupper(date('M d, Y', strtotime($resperiondend))).'">
				                            	<i class="ri-calendar-todo-line text-'.$itemcolor.' align-bottom me-1"></i>
				                            </a>
				                        </div>
			                        ';

	                            }else{

	                            	echo '
			                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="Ongoing DTR Reading">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="dtrreading*+*+*'.
					                            $EmpID.'*+*+*'.
			                                	$AppID.'*+*+*'.
			                                	strtoupper($employeeName).''.$CallSign.'*+*+*'.
			                                	$resperiondstart.'*+*+*'.
			                                	$resperiondend.'*+*+*'.
			                                	$resperiondpyDate.'*+*+*'.
			                                	strtoupper(date('M d, Y', strtotime($resperiondstart))).'*+*+*'.
			                                	strtoupper(date('M d, Y', strtotime($resperiondend))).'">
				                            	<i class="ri-fingerprint-line text-'.$itemcolor.' align-bottom me-1"></i>
				                            </a>
				                        </div>
			                        ';
		                            
		                    	}

			                    // if($d_mpysummary[0] != 0){
			                    // 	echo '

			                    //     	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Payslip">
				                //             <a href="#" class="d-block text-body p-1 px-2" 
					            //                 id="payslip*+*+*'.
					            //                 $EmpID.'*+*+*'.
			                    //             	$AppID.'*+*+*'.
			                    //             	strtoupper($employeeName).''.$CallSign.'*+*+*'.
			                    //             	$resperiondstart.'*+*+*'.
			                    //             	$resperiondend.'*+*+*'.
			                    //             	$resperiondpyDate.'">
				                //             	<i class="ri-article-line text-primary align-bottom me-1"></i>
				                //             </a>
				                //         </div>
			                    //     ';
			                    // }
	                            
	                        
	                        echo '
	                        </div>
	                    </li>

					';

				}

			}else{

				echo '
					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                	<div class="text-center p-5">
				                            <div class="ri-search-eye-line text-primary display-5" role="status">
				                                <span class="visually-hidden disable-5">Loading...</span>
				                            </div>
				                            <div class="mt-2">
				                                <h5 class="mt-2" id="searchresultName">" Oops...! Something went Wrong ! "</h5>
	                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">'.$branch_name.' Published Employee</b>.</p>
				                            </div>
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


	if($master_key === 'modalopenemployeedtrsummaryconfirmation'){

		$EmpID 		= $_POST["EmpID"];
		$pyStart 	= date("Y-m-d", strtotime($_POST["pyStart"]));
		$pyEnd 		= date("Y-m-d", strtotime($_POST["pyEnd"]));

		$q_uptdaily = "UPDATE timekeepingdtr SET dtr_status='open' WHERE dtr_EmpID='$EmpID' and dtr_periodStart='$pyStart' 
					and dtr_periodEnd='$pyEnd'";
		$r_uptdaily = mysqli_query($conhris,$q_uptdaily) or die(mysql_error());

		$q_uppdaily = "UPDATE payroll_summary SET prs_status='open' WHERE prs_EmpID='$EmpID' and prs_payrollStart='$pyStart' 
					and prs_payrollEnd='$pyEnd'";
		$r_uppdaily = mysqli_query($conhris,$q_uppdaily) or die(mysql_error());

		$q_pycontri = "UPDATE payroll_contributions SET pyc_status='inactive' WHERE pyc_EmpID='$EmpID' and pyc_periodStart='$pyStart' 
					and pyc_periodEnd='$pyEnd'";
		$r_pycontri = mysqli_query($conhris,$q_pycontri) or die(mysql_error());

		$q_pyinout 	= "UPDATE payroll_deductionsinout SET pout_status='inactive' WHERE pout_EmpID='$EmpID' and pout_periodStart='$pyStart' 
					and pout_periodEnd='$pyEnd'";
		$r_pyinout 	= mysqli_query($conhris,$q_pyinout) or die(mysql_error());

		echo "success";
		
	}




















































	if($master_key === 'periodcoverhistoryDetails'){

		$_SESSION['pypcEmployeeID'] 	=  $_POST["EmployeeID"];
		$_SESSION['pypcEmployeeAppID'] 	=  $_POST["EmployeeAppID"];
		$_SESSION['pypcEmployeeName'] 	=  $_POST["EmployeeName"];
		$_SESSION['pypcpayrollStart'] 	=  $_POST["payrollStart"];
		$_SESSION['pypcpayrollEnd'] 	=  $_POST["payrollEnd"];
		$_SESSION['pypcpayrollDate'] 	=  $_POST["payrollDate"];
		echo "Successfully Printable!";

	}


	if($master_key === 'periodcoverpayslipDetails'){

		$_SESSION['pypsEmployeeID'] 	=  $_POST["EmployeeID"];
		$_SESSION['pypsEmployeeAppID'] 	=  $_POST["EmployeeAppID"];
		$_SESSION['pypsEmployeeName'] 	=  $_POST["EmployeeName"];
		$_SESSION['pypspayrollStart'] 	=  $_POST["payrollStart"];
		$_SESSION['pypspayrollEnd'] 	=  $_POST["payrollEnd"];
		$_SESSION['pypspayrollDate'] 	=  $_POST["payrollDate"];
		echo "Successfully Printable!";

	}














































	if($master_key === 'showlistofmasterfilebiometric'){

		$EmpID 			= $_POST["EmpID"];
		$AppID 			= $_POST["AppID"];
		$BranchName 	= $_POST["BranchName"];
		$dtrdutyHours 	= $_POST["dtrdutyHours"];

		$idPeriodStart 	= $_POST["resperiondstart"];
		$idPeriodEnd 	= $_POST["resperiondend"];
		$aidPeriodStart = $_POST["resperiondstart"];
		$aidPeriodEnd 	= $_POST["resperiondend"];
		$yesterdayHours = 0;
		$regularholiday = 0;
		$regularduty 	= 0;
		$regularsunday 	= 0;
		$regularlates 	= 0;
		$regularabsent 	= 0;
		$regsuspension 	= 0;
		$regularamount 	= 0;
		$totalundertime = 0;
		$totalovertime 	= 0;

		$totalworkingDays 	= 0;
		$totalblankDays 	= 0;

		$tamortization 	= 0;

		$totalprorate 	= 0;

		$regularsummary = "DTR Summary : ";

		$countundertime = 0;
		$countovertime 	= 0;

		$halfpackagerate = 0;


		$q_tholidayscnt = "SELECT COUNT(*) FROM timekeepingholidays WHERE tthol_periodDate between '$idPeriodStart' and '$idPeriodEnd'";
		$r_tholidayscnt = mysqli_query($conhris,$q_tholidayscnt) or die(mysql_error());
		$d_tholidayscnt = mysqli_fetch_row($r_tholidayscnt);

		$q_emprate 	= "SELECT empr_period, empr_basic FROM employmentrate WHERE empr_appID='$AppID' and empr_periodDate<='$idPeriodStart' 
					order by empr_periodDate desc limit 0,1";
		$r_emprate 	= mysqli_query($conhris,$q_emprate) or die(mysql_error());
		$d_emprate 	= mysqli_fetch_row($r_emprate);
		$rateperiod = $d_emprate[0];
		$rateamount = $d_emprate[1];

		// if($BranchName === "MAIN OFFICE" || $BranchName === "REVZONE"){
		// 	$timein = "08:00";
		// }else{
		// 	$timein = "07:00";
		// }

		if($BranchName === "MAIN RETAIL"){
			$timein = "07:00";
		}else{
			$timein = "08:00";
		}

		while (strtotime($idPeriodStart) <= strtotime($idPeriodEnd)) {

			$mtka_particular = "";
			$notation 		= "";

			$salaryperhour 	= 0;
			$salarypertday 	= 0;

			$attlogtracking = 0;
			$attlognoinout 	= 0;

			$holidaypercent = 0;

			$numberofAttlog = 0;
			$totalhoursduty = 0;
			$totalwithpay 	= 0;

			$proratecount 	= 0;

			$underconsume 	= 0;

			$totalwithotpay = 0;
			$totalcolspan 	= 12;
			$startDate 		= date("Y-m-d", strtotime($idPeriodStart));
			$startmonthDay  = strtoupper(date("M d", strtotime($startDate)));
			$currentweekday = date('w', strtotime($startDate));
			$q_tcurrentcnt 	= "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' and 
							tk_status='active' order by tk_time asc";
			$r_tcurrentcnt 	= mysqli_query($conhris,$q_tcurrentcnt) or die(mysql_error());
			$d_tcurrentcnt 	= mysqli_fetch_row($r_tcurrentcnt);
			$numberofcols 	= $totalcolspan - $d_tcurrentcnt[0];
			$counterattlog 	= $d_tcurrentcnt[0]%2;
			$firstincurrent = "";
			$lastoutcurrent = "";

			$currenttime 	= date('H:i');
			$noinouttype 	= "none";
			$tk_linkid 		= 0;

			$salaryperday 	= 0;
			
			$tk_id 			= 0;
			$equivalent 	= 0;

			$q_emprate 	= "SELECT empr_period, empr_basic FROM employmentrate WHERE empr_appID='$AppID' and empr_periodDate<='$startDate' 
						order by empr_periodDate desc limit 0,1";
			$r_emprate 	= mysqli_query($conhris,$q_emprate) or die(mysql_error());
			$d_emprate 	= mysqli_fetch_row($r_emprate);

			if($d_emprate[0] === "Daily Rate"){
				$salaryperhour 	= $d_emprate[1] / 8;
				$salarypertday 	= $d_emprate[1];
			}else if($d_emprate[0] === "Package Rate"){
				$salaryperhour 	= (($d_emprate[1] / 313) * 12) / 8;
				$salarypertday 	= ($d_emprate[1] / 313) * 12;
			}else if($d_emprate[0] === "Hourly Rate"){
				$salaryperhour 	= $d_emprate[1];
				$salarypertday 	= $d_emprate[1] * 8;
			}

			$q_tcurrentallcount = "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' and tk_remarks='attlog' 
								order by tk_time asc";
			$r_tcurrentallcount = mysqli_query($conhris,$q_tcurrentallcount) or die(mysql_error());
			$d_tcurrentallcount = mysqli_fetch_row($r_tcurrentallcount);

			if($d_tcurrentallcount[0] != 0){

	
				$notation 	= $notation.'
							<div data-bs-toggle="tooltip" data-bs-placement="top" title="list of Attlog">
	                            <a href="#" class="text-success text-end" 
	                            	id="lattlog#*#*#0#*#*#'.
	                            	$startDate.'#*#*#'.
	                            	$d_tcurrentallcount[0].'#*#*#'.
	                            	$d_tcurrentcnt[0].'#*#*#'.
	                            	$currenttime.'#*#*#'.
	                            	$noinouttype.'#*#*#'.
	                            	$tk_linkid.'">
	                            	<i class="ri-calendar-line align-bottom me-1"></i>
	                            </a>
	                        </div>
	                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Additional Penalty : No In&Out">
                                <a href="#" class="text-danger"
                                	id="noinout#*#*#'.
                                	$tk_id.'#*#*#'.
                                	$startDate.'#*#*#'.
        							$d_tcurrentallcount[0].'#*#*#'.
        							$d_tcurrentcnt[0].'#*#*#'.
    								$currenttime.'#*#*#'.
    								$noinouttype.'#*#*#'.
    								$tk_linkid.'">
                                	<i class="ri-add-circle-line align-bottom"></i>
                               	</a>
                            </div>';
			}
			
			if($numberofcols != 0){

				$q_tstartcurrent 	= "SELECT * FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' and tk_status='active' 
									order by tk_time asc limit 0,1";
				$r_tstartcurrent 	= mysqli_query($conhris,$q_tstartcurrent) or die(mysql_error());
				$d_tstartcurrent 	= mysqli_num_rows($r_tstartcurrent);
				if($d_tstartcurrent > 0 ){
					while($d_tstartcurrent = mysqli_fetch_assoc($r_tstartcurrent)) {
						$firstincurrent = date("H:i", strtotime($d_tstartcurrent['tk_time']));
						$tremarks 		= strtoupper($d_tstartcurrent['tk_remarks']);
					}
				}

				$q_tlastcurrent = "SELECT * FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' and tk_status='active' 
								order by tk_time desc limit 0,1";
				$r_tlastcurrent = mysqli_query($conhris,$q_tlastcurrent) or die(mysql_error());
				$d_tlastcurrent = mysqli_num_rows($r_tlastcurrent);
				if($d_tlastcurrent > 0 ){
					while($d_tlastcurrent = mysqli_fetch_assoc($r_tlastcurrent)) {
						$lastoutcurrent = date("H:i", strtotime($d_tlastcurrent['tk_time']));
						$tremarks 		= strtoupper($d_tlastcurrent['tk_remarks']);
					}
				}

				$startdateandtime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$firstincurrent));
				$enddateandtime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$lastoutcurrent));
				$start_datetime 	= new DateTime($startdateandtime); 
				$gettotaldifference = $start_datetime->diff(new DateTime($enddateandtime));
				$totalhoursduty 	= number_format(($gettotaldifference->h * 60 + $gettotaldifference->i) / 60, 2);
			}

			$q_tactivities 	= "SELECT * FROM timekeepingactivities as ta, masterfile_timekeepingactivities as mtka WHERE ta.ta_mtkaID=mtka.mtka_id 
							and ta.ta_empID='$EmpID' and (ta.ta_approvedRemark='approved' and ta.hr_remark<>'cancelled') and 
							('".$startDate."' BETWEEN ta.ta_periodStart and ta.ta_periodEnd) order by ta.ta_periodStart desc";
			$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
			$d_tactivities 	= mysqli_num_rows($r_tactivities);
			if($d_tactivities > 0 ){
				while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {

					$ta_id 				= $d_tactivities['ta_id'];
					$mtka_type 			= $d_tactivities['mtka_type'];
					$mtka_particular 	= trim($d_tactivities['mtka_particular']);
					$ta_particular 		= $d_tactivities['ta_particular'];
					$ta_periodDays 		= $d_tactivities['ta_periodDays'];
					if($ta_periodDays === "0.5"){
						$ttotaldutyhours = 4;
					}else{
						$ttotaldutyhours = 8;
					}

					if($mtka_particular === "Absent"){

						$tdtra_salary 	= $salarypertday;
						$tdtra_amount 	= $salaryperhour * $ttotaldutyhours;
						$q_dtrabsentcnt = "SELECT COUNT(*) FROM timekeepingdtr_absences WHERE tdtra_EmpID='$EmpID' and tdtra_periodDate='$startDate'"; 
						$r_dtrabsentcnt = mysqli_query($conhris,$q_dtrabsentcnt) or die(mysql_error());
						$d_dtrabsentcnt = mysqli_fetch_row($r_dtrabsentcnt);
						if($d_dtrabsentcnt[0] == 0){
							$tdtra_serial 	= 'abs'.substr(uniqid(), 5, 8);
							$q_intdabsences = "INSERT INTO timekeepingdtr_absences VALUES(null,'$tdtra_serial','$EmpID','$periodYear',
											'$startDate','$tdtra_salary','$ttotaldutyhours','$tdtra_amount','$createdBy','$createdAt')";
							$r_intdabsences = mysqli_query($conhris,$q_intdabsences) or die(mysql_error());
						}
						$regularabsent 	= $regularabsent + $ttotaldutyhours;

					}else if($mtka_particular === "Suspension"){

						$tdtrs_salary 	= $salarypertday;
						$tdtrs_amount 	= $salaryperhour * $ttotaldutyhours;
						$q_dtrsuspensioncnt = "SELECT COUNT(*) FROM timekeepingdtr_suspension WHERE tdtrs_EmpID='$EmpID' and tdtrs_periodDate='$startDate'"; 
						$r_dtrsuspensioncnt = mysqli_query($conhris,$q_dtrsuspensioncnt) or die(mysql_error());
						$d_dtrsuspensioncnt = mysqli_fetch_row($r_dtrsuspensioncnt);
						if($d_dtrsuspensioncnt[0] == 0){
							$tdtrs_serial 	= 'sus'.substr(uniqid(), 5, 8);
							$q_intdsuspense = "INSERT INTO timekeepingdtr_absences VALUES(null,'$tdtrs_serial','$EmpID',
											'$periodYear','$startDate','$tdtrs_salary','$ttotaldutyhours','$tdtrs_amount',
											'$createdBy','$createdAt')";
							$r_intdsuspense = mysqli_query($conhris,$q_intdsuspense) or die(mysql_error());
						}
						$regsuspension 	= $regsuspension + $ttotaldutyhours;

					}
				
					if($mtka_type === "approvedwithpay"){
						$bagdecolor = "success";
					}else{
						$bagdecolor = "danger";
					}

					if($currentweekday == 0){

						$notation 	= $notation.'
									<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($mtka_particular).'">
	                                    <a href="#" class="text-white" 
	                                    	id="'.$mtka_particular.'#*#*#'.
	                                    	$ta_id.'#*#*#'.
		                                	$startDate.'#*#*#'.
	                            			$numberofAttlog.'#*#*#'.
	                            			$d_tcurrentcnt[0].'#*#*#'.
	                            			$currenttime.'#*#*#'.
	                            			$noinouttype.'#*#*#'.
	                            			$tk_linkid.'">
	                                    	<span class="badge badge-pill bg-'.$bagdecolor.'">'.$mtka_particular.', '.
											$ta_particular.', '.$ta_periodDays.'</span>
	                                    </a>
	                                </div>';

					}else{

						if($mtka_type === "approvedwithpay"){
							$totalwithpay 	= $totalwithpay + 1;
							$totalhoursduty = $totalhoursduty + $ttotaldutyhours;
						}else{
							$totalwithotpay = $totalwithotpay + 1;
							$totalhoursduty = $totalhoursduty + 0;
						}

						$notation 	= $notation.'
									<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($mtka_particular).'">
	                                    <a href="#" class="text-white" 
	                                    	id="'.$mtka_particular.'#*#*#'.
	                                    	$ta_id.'#*#*#'.
		                                	$startDate.'#*#*#'.
	                            			$numberofAttlog.'#*#*#'.
	                            			$d_tcurrentcnt[0].'#*#*#'.
	                            			$currenttime.'#*#*#'.
	                            			$noinouttype.'#*#*#'.
	                            			$tk_linkid.'">
	                                    	<span class="badge badge-pill bg-'.$bagdecolor.'">'.$mtka_particular.', '.
											$ta_particular.', '.$ta_periodDays.'</span>
	                                    </a>
	                                </div>';
					}
				}
			}

			$q_tactivities 	= "SELECT * FROM timekeepingoverundertime WHERE tou_empID='$EmpID' and (tuo_approvedRemark='approved' and 
							tuo_postedRemark<>'cancelled') and ('".$startDate."' BETWEEN tuo_periodStartDate and tuo_periodEndDate) 
							order by tuo_periodStartDate desc";
			$r_tactivities 	= mysqli_query($conhris,$q_tactivities) or die(mysql_error());
			$d_tactivities 	= mysqli_num_rows($r_tactivities);
			if($d_tactivities > 0 ){
				while($d_tactivities = mysqli_fetch_assoc($r_tactivities)) {

					$tou_id 		= $d_tactivities['tou_id'];
					$tuo_category 	= ucwords($d_tactivities['tuo_category']);
					$tuo_particular = trim($d_tactivities['tuo_particular']);
					$tuo_consume 	= trim($d_tactivities['tuo_consume']);
					$underoverStart = date('h:i A', strtotime($d_tactivities['tuo_periodStartTime']));
					$underoverEnd 	= date('h:i A', strtotime($d_tactivities['tuo_periodEndTime']));
					
					if($tuo_category === "Overtime"){
						$bagdecolor 	= "success";
						$totalovertime 	= $totalovertime + $tuo_consume;
						$countundertime = $countundertime + 1;

					}else{
						$bagdecolor 	= "danger";
						$totalundertime = $totalundertime + $tuo_consume;
						$underconsume 	= $underconsume + $tuo_consume;
						$countovertime 	= $countovertime + 1;
					}

					$notation 	= $notation.'
								<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords($tuo_category).'">
                                    <a href="#" class="text-white" 
                                    	id="'.$tuo_category.'#*#*#'.
                                    	$tou_id.'#*#*#'.
	                                	$startDate.'#*#*#'.
	                            		$numberofAttlog.'#*#*#'.
	                            		$d_tcurrentcnt[0].'#*#*#'.
	                            		$currenttime.'#*#*#'.
	                            		$noinouttype.'#*#*#'.
	                            		$tk_linkid.'">
                                    	<span class="badge badge-pill bg-'.$bagdecolor.'">'.$tuo_particular.', '.
										$underoverStart.'-'.$underoverEnd.', '.$tuo_consume.'</span>
                                    </a>
                                </div>';
				}
			}

			echo '<tr>';

				echo '<td class="text-center">'.$startmonthDay.'</td>';

				$zeroattlog = "";
				$oneattlog 	= "";

				if($d_tcurrentcnt[0] != 0){

					$q_tcurrent = "SELECT * FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' and tk_status='active' 
								order by tk_time asc";
					$r_tcurrent = mysqli_query($conhris,$q_tcurrent) or die(mysql_error());
					$d_tcurrent = mysqli_num_rows($r_tcurrent);
					if($d_tcurrent > 0 ){
						while($d_tcurrent = mysqli_fetch_assoc($r_tcurrent)) {

							$tk_id 			= $d_tcurrent['tk_id'];
							$tk_linkid 		= $d_tcurrent['tk_linkid'];
							$tremarks 		= ucwords($d_tcurrent['tk_remarks']);
							$numberofAttlog = $numberofAttlog + 1;
							$attlogcounter 	= $numberofAttlog%2;
							$currenttime 	= date("H:i", strtotime($d_tcurrent['tk_time']));
							$noinouttype 	= "none";
							$lateminutes 	= 0;

							echo '
								<td class="text-center" width="9%" style="text-align: center; vertical-align: middle;">
							';	

	                            echo '
	                            	<div class="flex-shrink-0">
	                                    <div class="hstack gap-1">';

		                                    if($dtrdutyHours == 0){

		                                    	if($tremarks === "Tracking"){

													$attlogtracking = $attlogtracking + 1;
													echo '
														<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
							                                <a href="#" class="text-primary"
							                                	id='.$tremarks.'#*#*#'.
							                                	$tk_id.'#*#*#'.
							                                	$startDate.'#*#*#'.
				                            					$numberofAttlog.'#*#*#'.
				                            					$d_tcurrentcnt[0].'#*#*#'.
		                            							$currenttime.'#*#*#'.
		                            							$noinouttype.'#*#*#'.
		                            							$tk_linkid.'">
							                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
							                               	</a>
							                            </div>
													';

												}else if($tremarks === "Noinout"){

													$attlognoinout 	= $attlognoinout + 1;
													$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
													$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
													$d_tnoinout = mysqli_num_rows($r_tnoinout);
													if($d_tnoinout > 0 ){
														while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
															$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
														}
													}else{
														$noinouttype 	= "SELECT PENALTY CATEGORY";
													}

													echo '
														<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
							                                <a href="#" class="text-primary"
							                                	id="noinoutedit#*#*#'.
							                                	$tk_id.'#*#*#'.
							                                	$startDate.'#*#*#'.
				                            					$numberofAttlog.'#*#*#'.
				                            					$d_tcurrentcnt[0].'#*#*#'.
		                            							$currenttime.'#*#*#'.
		                            							$noinouttype.'#*#*#'.
		                            							$tk_linkid.'">
							                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
							                               	</a>
							                            </div>
													';

													echo '
														<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
							                                <a href="#" class="text-danger"
							                                	id="noinoutdelete#*#*#'.
							                                	$tk_id.'#*#*#'.
							                                	$startDate.'#*#*#'.
		                            							$numberofAttlog.'#*#*#'.
		                            							$d_tcurrentcnt[0].'#*#*#'.
		                            							$currenttime.'#*#*#'.
		                            							$noinouttype.'#*#*#'.
		                            							$tk_linkid.'">
							                                	<i class="ri-delete-bin-2-line align-bottom"></i>
							                               	</a>
							                            </div>
													';

												}else{

													
													echo '
														<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
							                                <a href="#" class="text-dark"
							                                	id='.$tremarks.'#*#*#'.
							                                	$tk_id.'#*#*#'.
							                                	$startDate.'#*#*#'.
				                            					$numberofAttlog.'#*#*#'.
				                            					$d_tcurrentcnt[0].'#*#*#'.
		                            							$currenttime.'#*#*#'.
		                            							$noinouttype.'#*#*#'.
		                            							$tk_linkid.'">
							                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
							                               	</a>		
							                            </div>
													';

												}

	                                    		// echo '
												// 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
						                        //         <a href="#" class="text-dark"
						                        //         	id='.$tremarks.'#*#*#'.
						                        //         	$tk_id.'#*#*#'.
						                        //         	$startDate.'#*#*#'.
			                            		// 			$numberofAttlog.'#*#*#'.
			                            		// 			$d_tcurrentcnt[0].'#*#*#'.
	                            				// 			$currenttime.'#*#*#'.
	                            				// 			$noinouttype.'#*#*#'.
	                            				// 			$tk_linkid.'">
						                        //         	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
						                        //        	</a>		
						                        //     </div>
												// ';

		                                    }else{

		                                        if($numberofAttlog == $d_tcurrentcnt[0]){

													if($counterattlog == 1){
														echo '
															<div data-bs-toggle="tooltip" data-bs-placement="top" title="Penalty : No In&Out">
								                                <a href="#" class="text-danger"
								                                	id="noinout#*#*#'.
								                                	$tk_id.'#*#*#'.
								                                	$startDate.'#*#*#'.
			                            							$numberofAttlog.'#*#*#'.
			                            							$d_tcurrentcnt[0].'#*#*#'.
		                            								$currenttime.'#*#*#'.
		                            								$noinouttype.'#*#*#'.
		                            								$tk_linkid.'">
								                                	<i class="ri-add-circle-line align-bottom"></i>
								                               	</a>
								                            </div>
														';
													}

												}

												if(date("H:i", strtotime($d_tcurrent['tk_time'])) >= $timein){

													if($numberofAttlog == 1){

														$lcurrenttime = explode(":", date("H:i", strtotime($d_tcurrent['tk_time'])));
														if($lcurrenttime[1] >= 30){
															$lateHour = $lcurrenttime[0] + 1;
														}else{
															$lateHour = $lcurrenttime[0];
														}

														$startTime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$lateHour.':00:00'));
														$endTime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$lcurrenttime[0].':'.
																	$lcurrenttime[1].':00'));


														if($startTime < $endTime){

															// for late trap here
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="Late Penalty">
									                                <a href="#" class="text-dark"
									                                	id="newlate#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$lateHour.':00#*#*#'.
				                            							number_format($lcurrenttime[1],0).'">
									                                	'.strtoupper(date("h:i", strtotime($d_tcurrent['tk_time']))).' 
									                                	<span class="badge badge-pill bg-danger">'.number_format($lcurrenttime[1],0).'</span>
									                               	</a>		
									                            </div>
															';

														}else{


															if($tremarks === "Tracking"){

																$attlogtracking = $attlogtracking + 1;
																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
										                                <a href="#" class="text-primary"
										                                	id='.$tremarks.'#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>
										                            </div>
																';

															}else if($tremarks === "Noinout"){

																$attlognoinout 	= $attlognoinout + 1;
																$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
																$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
																$d_tnoinout = mysqli_num_rows($r_tnoinout);
																if($d_tnoinout > 0 ){
																	while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																		$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																	}
																}else{
																	$noinouttype 	= "SELECT PENALTY CATEGORY";
																}

																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
										                                <a href="#" class="text-primary"
										                                	id="noinoutedit#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>
										                            </div>
																';

																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
										                                <a href="#" class="text-danger"
										                                	id="noinoutdelete#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
					                            							$numberofAttlog.'#*#*#'.
					                            							$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'">
										                                	<i class="ri-delete-bin-2-line align-bottom"></i>
										                               	</a>
										                            </div>
																';

															}else{

																
																echo '
																	<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
										                                <a href="#" class="text-dark"
										                                	id='.$tremarks.'#*#*#'.
										                                	$tk_id.'#*#*#'.
										                                	$startDate.'#*#*#'.
							                            					$numberofAttlog.'#*#*#'.
							                            					$d_tcurrentcnt[0].'#*#*#'.
					                            							$currenttime.'#*#*#'.
					                            							$noinouttype.'#*#*#'.
					                            							$tk_linkid.'">
										                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
										                               	</a>		
										                            </div>
																';

															}


														}

														$oneattlog = date("H:i:s", strtotime($d_tcurrent['tk_time']));

													}else if($attlogcounter == 0){

														if($tremarks === "Tracking"){

															$attlogtracking = $attlogtracking + 1;
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
									                                <a href="#" class="text-primary"
									                                	id='.$tremarks.'#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>
									                            </div>
															';

														}else if($tremarks === "Noinout"){

															$attlognoinout 	= $attlognoinout + 1;
															$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
															$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
															$d_tnoinout = mysqli_num_rows($r_tnoinout);
															if($d_tnoinout > 0 ){
																while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																	$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																}
															}else{
																$noinouttype 	= "SELECT PENALTY CATEGORY";
															}
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
									                                <a href="#" class="text-primary"
									                                	id="noinoutedit#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>
									                            </div>
															';

															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
									                                <a href="#" class="text-danger"
									                                	id="noinoutdelete#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
				                            							$numberofAttlog.'#*#*#'.
				                            							$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'">
									                                	<i class="ri-delete-bin-2-line align-bottom"></i>
									                               	</a>
									                            </div>
															';

														}else{

															
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
									                                <a href="#" class="text-dark"
									                                	id='.$tremarks.'#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>		
									                            </div>
															';

														}

														$zeroattlog = date("H:i", strtotime($d_tcurrent['tk_time']));

													}else if($attlogcounter == 1 and $numberofAttlog >= 3){
														
														$lcurrenttime = date("H:i:s", strtotime($d_tcurrent['tk_time']));

														$startTime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$zeroattlog));
														$endTime 	= date('Y-m-d H:i:s', strtotime($startDate.' '.$lcurrenttime));

														$tstartTime = new DateTime($startTime); 
														$tstartDiff = $tstartTime->diff(new DateTime($endTime));
														$startmins 	= (($tstartDiff->h * 60 + $tstartDiff->i) / 60) * 60;

														if($startmins > 60){
															$lateminutes = $startmins - 60;
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="Late Penalty">
									                                <a href="#" class="text-dark"
									                                	id="newlate#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$zeroattlog.'#*#*#'.
				                            							$lateminutes.'">
				                            							'.strtoupper(date("h:i", strtotime($d_tcurrent['tk_time']))).' 
									                                	<span class="badge badge-pill bg-danger">'.$lateminutes.'</span>
									                               	</a>		
									                            </div>
															';

														}else{

															$midmorningfrom = date('H:i:s', strtotime('9:00:00'));
															$midmorningend 	= date('H:i:s', strtotime('10:30:00'));
															$midafterfrom 	= date('H:i:s', strtotime('15:00:00'));
															$midafterend 	= date('H:i:s', strtotime('16:00:00'));

															if($zeroattlog > $midmorningfrom && $zeroattlog < $midmorningend || $zeroattlog > $midafterfrom && $zeroattlog < $midafterend){

																if($startmins > 15){

																	$lateminutes = $startmins - 15;
																	echo '
																		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Late Penalty">
											                                <a href="#" class="text-dark"
											                                	id="newlate#*#*#'.
											                                	$tk_id.'#*#*#'.
											                                	$startDate.'#*#*#'.
								                            					$numberofAttlog.'#*#*#'.
								                            					$d_tcurrentcnt[0].'#*#*#'.
						                            							$currenttime.'#*#*#'.
						                            							$zeroattlog.'#*#*#'.
						                            							$lateminutes.'">
											                                	'.strtoupper(date("h:i", strtotime($d_tcurrent['tk_time']))).' 
											                                	<span class="badge badge-pill bg-danger">'.$lateminutes.'</span>
											                               	</a>		
											                            </div>
																	';

																}else{

																	if($tremarks === "Tracking"){

																		$attlogtracking = $attlogtracking + 1;
																		echo '
																			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
												                                <a href="#" class="text-primary"
												                                	id='.$tremarks.'#*#*#'.
												                                	$tk_id.'#*#*#'.
												                                	$startDate.'#*#*#'.
									                            					$numberofAttlog.'#*#*#'.
									                            					$d_tcurrentcnt[0].'#*#*#'.
							                            							$currenttime.'#*#*#'.
							                            							$noinouttype.'#*#*#'.
							                            							$tk_linkid.'">
												                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
												                               	</a>
												                            </div>
																		';

																	}else if($tremarks === "Noinout"){

																		$attlognoinout 	= $attlognoinout + 1;
																		$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
																		$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
																		$d_tnoinout = mysqli_num_rows($r_tnoinout);
																		if($d_tnoinout > 0 ){
																			while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																				$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																			}
																		}else{
																			$noinouttype 	= "SELECT PENALTY CATEGORY";
																		}
																		echo '
																			<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
												                                <a href="#" class="text-primary"
												                                	id="noinoutedit#*#*#'.
												                                	$tk_id.'#*#*#'.
												                                	$startDate.'#*#*#'.
									                            					$numberofAttlog.'#*#*#'.
									                            					$d_tcurrentcnt[0].'#*#*#'.
							                            							$currenttime.'#*#*#'.
							                            							$noinouttype.'#*#*#'.
							                            							$tk_linkid.'">
												                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
												                               	</a>
												                            </div>
																		';

																		echo '
																			<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
												                                <a href="#" class="text-danger"
												                                	id="noinoutdelete#*#*#'.
												                                	$tk_id.'#*#*#'.
												                                	$startDate.'#*#*#'.
							                            							$numberofAttlog.'#*#*#'.
							                            							$d_tcurrentcnt[0].'#*#*#'.
							                            							$currenttime.'#*#*#'.
							                            							$noinouttype.'#*#*#'.
							                            							$tk_linkid.'">
												                                	<i class="ri-delete-bin-2-line align-bottom"></i>
												                               	</a>
												                            </div>
																		';

																	}else{

																		echo '
																			<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
												                                <a href="#" class="text-dark"
												                                	id='.$tremarks.'#*#*#'.
												                                	$tk_id.'#*#*#'.
												                                	$startDate.'#*#*#'.
									                            					$numberofAttlog.'#*#*#'.
									                            					$d_tcurrentcnt[0].'#*#*#'.
							                            							$currenttime.'#*#*#'.
							                            							$noinouttype.'#*#*#'.
							                            							$tk_linkid.'">
												                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
												                               	</a>		
												                            </div>
																		';

																	}

																}

															}else{

																if($tremarks === "Tracking"){

																	$attlogtracking = $attlogtracking + 1;
																	echo '
																		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
											                                <a href="#" class="text-primary"
											                                	id='.$tremarks.'#*#*#'.
											                                	$tk_id.'#*#*#'.
											                                	$startDate.'#*#*#'.
								                            					$numberofAttlog.'#*#*#'.
								                            					$d_tcurrentcnt[0].'#*#*#'.
						                            							$currenttime.'#*#*#'.
						                            							$noinouttype.'#*#*#'.
						                            							$tk_linkid.'">
											                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
											                               	</a>
											                            </div>
																	';

																}else if($tremarks === "Noinout"){

																	$attlognoinout 	= $attlognoinout + 1;
																	$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
																	$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
																	$d_tnoinout = mysqli_num_rows($r_tnoinout);
																	if($d_tnoinout > 0 ){
																		while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																			$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																		}
																	}else{
																		$noinouttype 	= "SELECT PENALTY CATEGORY";
																	}
																	echo '
																		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
											                                <a href="#" class="text-primary"
											                                	id="noinoutedit#*#*#'.
											                                	$tk_id.'#*#*#'.
											                                	$startDate.'#*#*#'.
								                            					$numberofAttlog.'#*#*#'.
								                            					$d_tcurrentcnt[0].'#*#*#'.
						                            							$currenttime.'#*#*#'.
						                            							$noinouttype.'#*#*#'.
						                            							$tk_linkid.'">
											                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
											                               	</a>
											                            </div>
																	';

																	echo '
																		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
											                                <a href="#" class="text-danger"
											                                	id="noinoutdelete#*#*#'.
											                                	$tk_id.'#*#*#'.
											                                	$startDate.'#*#*#'.
						                            							$numberofAttlog.'#*#*#'.
						                            							$d_tcurrentcnt[0].'#*#*#'.
						                            							$currenttime.'#*#*#'.
						                            							$noinouttype.'#*#*#'.
						                            							$tk_linkid.'">
											                                	<i class="ri-delete-bin-2-line align-bottom"></i>
											                               	</a>
											                            </div>
																	';

																}else{

																	echo '
																		<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
											                                <a href="#" class="text-dark"
											                                	id='.$tremarks.'#*#*#'.
											                                	$tk_id.'#*#*#'.
											                                	$startDate.'#*#*#'.
								                            					$numberofAttlog.'#*#*#'.
								                            					$d_tcurrentcnt[0].'#*#*#'.
						                            							$currenttime.'#*#*#'.
						                            							$noinouttype.'#*#*#'.
						                            							$tk_linkid.'">
											                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
											                               	</a>		
											                            </div>
																	';

																}

															}
														}
															
													}else{

														if($tremarks === "Tracking"){

															$attlogtracking = $attlogtracking + 1;
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
									                                <a href="#" class="text-primary"
									                                	id='.$tremarks.'#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>
									                            </div>
															';

														}else if($tremarks === "Noinout"){

															$attlognoinout 	= $attlognoinout + 1;
															$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
															$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
															$d_tnoinout = mysqli_num_rows($r_tnoinout);
															if($d_tnoinout > 0 ){
																while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																	$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
																}
															}else{
																$noinouttype 	= "SELECT PENALTY CATEGORY";
															}
															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
									                                <a href="#" class="text-primary"
									                                	id="noinoutedit#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>
									                            </div>
															';

															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
									                                <a href="#" class="text-danger"
									                                	id="noinoutdelete#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
				                            							$numberofAttlog.'#*#*#'.
				                            							$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'">
									                                	<i class="ri-delete-bin-2-line align-bottom"></i>
									                               	</a>
									                            </div>
															';

														}else{

															echo '
																<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
									                                <a href="#" class="text-dark"
									                                	id='.$tremarks.'#*#*#'.
									                                	$tk_id.'#*#*#'.
									                                	$startDate.'#*#*#'.
						                            					$numberofAttlog.'#*#*#'.
						                            					$d_tcurrentcnt[0].'#*#*#'.
				                            							$currenttime.'#*#*#'.
				                            							$noinouttype.'#*#*#'.
				                            							$tk_linkid.'">
									                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
									                               	</a>		
									                            </div>
															';

														}

													}

												}else{

													if($tremarks === "Tracking"){

														$attlogtracking = $attlogtracking + 1;
														echo '
															<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$tremarks.'">
								                                <a href="#" class="text-primary"
								                                	id='.$tremarks.'#*#*#'.
								                                	$tk_id.'#*#*#'.
								                                	$startDate.'#*#*#'.
					                            					$numberofAttlog.'#*#*#'.
					                            					$d_tcurrentcnt[0].'#*#*#'.
			                            							$currenttime.'#*#*#'.
			                            							$noinouttype.'#*#*#'.
			                            							$tk_linkid.'">
								                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
								                               	</a>
								                            </div>
														';

													}else if($tremarks === "Noinout"){

														$attlognoinout 	= $attlognoinout + 1;
														$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_id='$tk_linkid'";
														$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
														$d_tnoinout = mysqli_num_rows($r_tnoinout);
														if($d_tnoinout > 0 ){
															while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
																$noinouttype 	= trim(strtoupper($d_tnoinout['tnio_remark']));
															}
														}else{
															$noinouttype 	= "SELECT PENALTY CATEGORY";
														}
														echo '
															<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit '.$tremarks.'">
								                                <a href="#" class="text-primary"
								                                	id="noinoutedit#*#*#'.
								                                	$tk_id.'#*#*#'.
								                                	$startDate.'#*#*#'.
					                            					$numberofAttlog.'#*#*#'.
					                            					$d_tcurrentcnt[0].'#*#*#'.
			                            							$currenttime.'#*#*#'.
			                            							$noinouttype.'#*#*#'.
			                            							$tk_linkid.'">
								                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
								                               	</a>
								                            </div>
														';

														echo '
															<div data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Noinout">
								                                <a href="#" class="text-danger"
								                                	id="noinoutdelete#*#*#'.
								                                	$tk_id.'#*#*#'.
								                                	$startDate.'#*#*#'.
			                            							$numberofAttlog.'#*#*#'.
			                            							$d_tcurrentcnt[0].'#*#*#'.
			                            							$currenttime.'#*#*#'.
			                            							$noinouttype.'#*#*#'.
			                            							$tk_linkid.'">
								                                	<i class="ri-delete-bin-2-line align-bottom"></i>
								                               	</a>
								                            </div>
														';

													}else{

														
														echo '
															<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
								                                <a href="#" class="text-dark"
								                                	id='.$tremarks.'#*#*#'.
								                                	$tk_id.'#*#*#'.
								                                	$startDate.'#*#*#'.
					                            					$numberofAttlog.'#*#*#'.
					                            					$d_tcurrentcnt[0].'#*#*#'.
			                            							$currenttime.'#*#*#'.
			                            							$noinouttype.'#*#*#'.
			                            							$tk_linkid.'">
								                                	'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'
								                               	</a>		
								                            </div>
														';

													}
													

												}

											}
												

	                                   echo '
	                                   </div>
	                                </div>
	                            ';
								

							echo '
								</td>
							';

						}
					}



					$q_ttardiness 	= "SELECT * FROM timekeepingtardiness WHERE late_EmpID='$EmpID' and late_periodDate='$startDate'";
					$r_ttardiness 	= mysqli_query($conhris,$q_ttardiness) or die(mysql_error());
					$d_ttardiness 	= mysqli_num_rows($r_ttardiness);
					if($d_ttardiness > 0 ){
						while($d_ttardiness = mysqli_fetch_assoc($r_ttardiness)) {
							$late_id 		= $d_ttardiness['late_id'];
							$late_minutes 	= trim($d_ttardiness['late_minutes']);
							$late_timestart = date('h:i A', strtotime($d_ttardiness['late_timestart']));
							$late_timesend 	= date('h:i A', strtotime($d_ttardiness['late_timesend']));

							$regularlates 	= $regularlates + $late_minutes;

							// <span class="badge badge-pill bg-danger">late: '.
							// $late_timestart.'-'.$late_timesend.', '.$late_minutes.' min(s)</span>

							$notation 	= $notation.'
										<div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove Penalty">
		                                    <a href="#" class="text-white" 
		                                    	id="removelate#*#*#'.
		                                    	$late_id.'#*#*#'.
			                                	$startDate.'#*#*#'.
			                            		$numberofAttlog.'#*#*#'.
			                            		$d_tcurrentcnt[0].'#*#*#'.
			                            		$late_timestart.'#*#*#'.
			                            		$late_timesend.'#*#*#'.
			                            		$late_minutes.'">
		                                    	<span class="badge badge-pill bg-danger">late: '.
												$late_timesend.', '.$late_minutes.' min(s)</span>
		                                    </a>
		                                </div>';
						}
					}

				}
					

				if($attlogtracking != 0){

					$q_ttracking = "SELECT * FROM timekeepingtracking WHERE tktr_periodDate='$startDate' and tktr_empID='$EmpID' 
								order by tktr_periodDate asc";
					$r_ttracking = mysqli_query($conhris,$q_ttracking) or die(mysql_error());
					$d_ttracking = mysqli_num_rows($r_ttracking);
					if($d_ttracking > 0 ){
						while($d_ttracking = mysqli_fetch_assoc($r_ttracking)) {
							$tktr_id 			= $d_ttracking['tktr_id'];
							$tktr_particular 	= htmlspecialchars_decode($d_ttracking['tktr_particular'], ENT_QUOTES);
							$tktr_startTime 	= date('h:iA', strtotime($d_ttracking['tktr_startTime']));
							$tktr_endTime 		= date('h:iA', strtotime($d_ttracking['tktr_endTime']));
							$tktr_mtkthAttlog 	= $d_ttracking['tktr_mtkthAttlog'];
							$tktr_mtkthID 		= $d_ttracking['tktr_mtkthID'];

							if($tktr_mtkthAttlog == 0){
								$timeparticular = "";
							}else if($tktr_mtkthAttlog == 1){
								$timeparticular = ', '.$tktr_startTime;
							}else if($tktr_mtkthAttlog == 2){
								$timeparticular = ', '.$tktr_startTime.' - '.$tktr_endTime;
							}

							$q_trackingcategory = "SELECT * FROM masterfile_timekeepingtrackingheader WHERE mtkth_id='$tktr_mtkthID' 
												order by mtkth_particular asc";
							$r_trackingcategory = mysqli_query($conhris,$q_trackingcategory) or die(mysql_error());
							$d_trackingcategory = mysqli_num_rows($r_trackingcategory);
							if($d_trackingcategory > 0 ){
								while($d_trackingcategory = mysqli_fetch_assoc($r_trackingcategory)) {
									$mtkth_particular = $d_trackingcategory['mtkth_particular'];
								}
							}else{
								$mtkth_particular = "Error";
							}

							if($mtkth_particular === "Prorate"){
								$proratecount = 1;
							}else{
								$proratecount = 0;
							}

							$trackingnotation 	= $mtkth_particular.''.$timeparticular;
							// .', *'.$tktr_particular

							$notation 	= $notation.'
										<div data-bs-toggle="tooltip" data-bs-placement="top" title="Tracking Slip">
		                                    <a href="#" class="text-white" 
		                                    	id="trackingedit#*#*#'.
				                            	$tktr_id.'#*#*#'.
			                                	$startDate.'#*#*#'.
			                            		$numberofAttlog.'#*#*#'.
			                            		$d_tcurrentcnt[0].'#*#*#'.
			                            		$currenttime.'#*#*#'.
			                            		$noinouttype.'#*#*#'.
			                            		$tktr_mtkthID.'">
		                                    	<span class="badge badge-pill bg-primary" data-key="t-hot">'.$trackingnotation.'</span>
		                                    </a>
		                                </div>';
						}
					}



				}

				if($attlognoinout != 0){

					$q_tnoinout = "SELECT * FROM timekeepingdtr_noinout WHERE tnio_periodDate='$startDate' and tnio_EmpID='$EmpID' 
								order by tnio_periodTime asc";
					$r_tnoinout = mysqli_query($conhris,$q_tnoinout) or die(mysql_error());
					$d_tnoinout = mysqli_num_rows($r_tnoinout);
					if($d_tnoinout > 0 ){
						while($d_tnoinout = mysqli_fetch_assoc($r_tnoinout)) {
							$tnio_id 			= $d_tnoinout['tnio_id'];
							$tnio_remark 		= strtolower($d_tnoinout['tnio_remark']);
							$tnio_periodTime 	= date('h:iA', strtotime($d_tnoinout['tnio_periodTime']));
							$currenttime 		= date('H:i', strtotime($d_tnoinout['tnio_periodTime']));
							$tnio_penalty 		= $d_tnoinout['tnio_penalty'];
							$penaltynotation 	= $tnio_remark.', '.$tnio_periodTime.', *'.$tnio_penalty;

							$notation 	= $notation.'
										<div data-bs-toggle="tooltip" data-bs-placement="top" title="Penalty Noinout">
		                                    <a href="#" class="text-white" 
		                                    	id="showpenalty#*#*#'.
				                            	$tk_id.'#*#*#'.
			                                	$startDate.'#*#*#'.
			                            		$numberofAttlog.'#*#*#'.
			                            		$d_tcurrentcnt[0].'#*#*#'.
			                            		$currenttime.'#*#*#'.
			                            		$noinouttype.'#*#*#'.
			                            		$tnio_id.'">
		                                    	<span class="badge badge-pill bg-danger" data-key="t-hot">'.$penaltynotation.'</span>
		                                    </a>
		                                </div>';
						}
					}

				}

				if($currentweekday == 0){

					if($totalhoursduty != 0){
						$totalhoursduty = $totalhoursduty + $underconsume;
						if($lastoutcurrent != ""){
							$getarraysunday = explode(":", $lastoutcurrent);
							if($getarraysunday[0] <= 07){
								$totalhoursduty = 0;
							}else if($getarraysunday[0] <= 12){
								$totalhoursduty = 4;
							}else if($getarraysunday[0] <= 15){
								$totalhoursduty = 6;
							}else if($getarraysunday[0] <= 17){
								$totalhoursduty = 8;
							}
						}

						$regularsunday = $regularsunday + round($totalhoursduty);

						if($d_emprate[0] === "Daily Rate"){
							$thold_salary 	= $salarypertday;
							$tthold_salary	= ($thold_salary/8) * 1.3;
							$tdtrs_tamount 	= $tthold_salary * $totalhoursduty;
							$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
							$q_dtrsundaycnt = "SELECT COUNT(*) FROM timekeepingdtr_sunday WHERE tdtrs_EmpID='$EmpID' and tdtrs_periodDate='$startDate'"; 
							$r_dtrsundaycnt = mysqli_query($conhris,$q_dtrsundaycnt) or die(mysql_error());
							$d_dtrsundaycnt = mysqli_fetch_row($r_dtrsundaycnt);
							if($d_dtrsundaycnt[0] == 0){
								$tdtrs_serial 	= 'sun'.substr(uniqid(), 5, 8);
								$q_intdsunday 	= "INSERT INTO timekeepingdtr_sunday VALUES(null,'$tdtrs_serial','$EmpID',
												'$periodYear','$startDate','$thold_salary','$totalhoursduty','$tdtrs_tamount',
												'$createdBy','$createdAt')";
								$r_intdsunday 	= mysqli_query($conhris,$q_intdsunday) or die(mysql_error());
							}
						}

					}

					$notation 	= $notation.'
								<div data-bs-toggle="tooltip" data-bs-placement="top" title="">
                                    <a href="#" class="text-white" 
                                    	id="sunday#*#*#0#*#*#'.
	                                	$startDate.'#*#*#'.
	                            		$numberofAttlog.'#*#*#'.
	                            		$d_tcurrentcnt[0].'#*#*#'.
	                            		$currenttime.'#*#*#'.
	                            		$noinouttype.'#*#*#'.
	                            		$tk_linkid.'">
                                    	<span class="badge badge-pill bg-success" data-key="t-hot">Sunday</span>
                                    </a>
                                </div>';

				}else{

					if($totalhoursduty != 0){

						if($dtrdutyHours == 0){
							$totalhoursduty = 8;
						}else{
							$totalhoursduty = round($totalhoursduty + $underconsume);
						}
						if($totalhoursduty >= 8){
							$totalhoursduty = 8;
						}else if($totalhoursduty >= 7){
							$totalhoursduty = $totalhoursduty - 1;
						}else if($totalhoursduty >= 5){
							$totalhoursduty = $totalhoursduty - 1;
						}


						if($proratecount == 1){

							$tdtrp_salary = $salarypertday;
							$tdtrp_amount = $salaryperhour * $totalhoursduty;
							$q_dtrproratecnt = "SELECT COUNT(*) FROM timekeepingdtr_absences WHERE tdtra_EmpID='$EmpID' and tdtra_periodDate='$startDate'"; 
							$r_dtrproratecnt = mysqli_query($conhris,$q_dtrproratecnt) or die(mysql_error());
							$d_dtrproratecnt = mysqli_fetch_row($r_dtrproratecnt);
							if($d_dtrproratecnt[0] == 0){
								$totalprorate = $totalprorate + $totalhoursduty;
								$tdtrp_serial 	= 'prt'.substr(uniqid(), 5, 8);
								$q_intdprorate 	= "INSERT INTO timekeepingdtr_prorate VALUES(null,'$tdtrp_serial','$EmpID',
												'$periodYear','$startDate','$tdtrp_salary','$totalhoursduty','$tdtrp_amount',
												'$createdBy','$createdAt')";
								$r_intdprorate 	= mysqli_query($conhris,$q_intdprorate) or die(mysql_error());
							}else{
								$totalprorate = $totalprorate + $totalhoursduty;
							}

						}
							
					}else{

						$totalhoursduty = $totalhoursduty + 0;
						if($mtka_particular === "Absent" || $mtka_particular === "Suspension"){
						}else{
							$totalblankDays = $totalblankDays + 1;
						}
					}
					$totalworkingDays 	= $totalworkingDays + 1;
					$tamortization 		= $tamortization + $salarypertday;

				}

				if($d_tholidayscnt[0] != 0){

					$q_tholidays = "SELECT * FROM timekeepingholidays WHERE tthol_periodDate='$startDate' order by tthol_periodDate asc";
					$r_tholidays = mysqli_query($conhris,$q_tholidays) or die(mysql_error());
					$d_tholidays = mysqli_num_rows($r_tholidays);
					if($d_tholidays > 0 ){
						while($d_tholidays = mysqli_fetch_assoc($r_tholidays)) {

							$tthol_mholID 	= $d_tholidays['tthol_mholID'];
							$tthol_type 	= $d_tholidays['tthol_type'];
							$getthirtyrate 	= "";
							$q_mtholidays 	= "SELECT * FROM masterfile_tholidays WHERE thol_id='$tthol_mholID'";
							$r_mtholidays 	= mysqli_query($conhris,$q_mtholidays) or die(mysql_error());
							$d_mtholidays 	= mysqli_num_rows($r_mtholidays);
							if($d_mtholidays > 0 ){
								while($d_mtholidays = mysqli_fetch_assoc($r_mtholidays)) {
									$thol_particular = strtoupper(htmlspecialchars_decode($d_mtholidays['thol_particular'], ENT_QUOTES));
								}
							}else{
								$thol_particular = "Error Holiday";
							}

							if($tthol_type === "regular"){

								if($totalhoursduty != 0 || $yesterdayHours > 0){
									$spancolor 		= "success";
									$equivalent 	= "100%";
									$holidaypercent = 1;

									if($d_emprate[0] === "Daily Rate"){

										$thold_salary 	= $salarypertday;
										$getthirtyrate 	= ' ('.number_format($thold_salary * 1, 2).')';
										$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
														thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
										$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
										$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
										if($d_tdholidayscnt[0] == 0){
											$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
											$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
											$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
															'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
															'$thold_salary','$createdBy','$createdAt')";
											$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
										}
										$regularholiday = $regularholiday + 1;

									}

								}else{

									$spancolor 	= "danger";
									$equivalent = "0%";
									$holidaypercent = 0;

								}

							}else if($tthol_type === "specialnon"){

								$spancolor 		= "primary";
								$equivalent 	= "30%";
								$holidaypercent = 0.3;
								$tholidayhours 	= round($totalhoursduty) + round(8 * $holidaypercent);
								if($tholidayhours > 8){

									if($d_emprate[0] === "Daily Rate"){

										$thold_salary 	= $salarypertday;
										$getthirtyrate 	= ' ('.number_format($thold_salary * 0.3, 2).')';
										$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
														thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
										$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
										$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
										if($d_tdholidayscnt[0] == 0){
											$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
											$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
											$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
															'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
															'$thold_salary','$createdBy','$createdAt')";
											$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
										}
										$regularholiday = $regularholiday + 1;
									}
										
								}else{
									$totalhoursduty = $tholidayhours;
								}

							}else{

								$spancolor 		= "secondary";
								$equivalent 	= "0%";
								$holidaypercent = 0;
								if($d_emprate[0] === "Daily Rate"){
									$thold_salary 	= $salarypertday;
									$q_tdholidayscnt = "SELECT COUNT(*) FROM timekeepingdtr_holidays WHERE thold_EmpID='$EmpID' and 
													thold_periodDate='$startDate' and thold_type='$tthol_type'"; 
									$r_tdholidayscnt = mysqli_query($conhris,$q_tdholidayscnt) or die(mysql_error());
									$d_tdholidayscnt = mysqli_fetch_row($r_tdholidayscnt);
									if($d_tdholidayscnt[0] == 0){
										$thold_serial 	= 'dhol'.substr(uniqid(), 5, 8);
										$thold_particular = htmlspecialchars($thol_particular, ENT_QUOTES);
										$q_intdholidays = "INSERT INTO timekeepingdtr_holidays VALUES(null,'$thold_serial','$EmpID',
														'$periodYear','$startDate','$thold_particular','$tthol_type','$holidaypercent',
														'$thold_salary','$createdBy','$createdAt')";
										$r_intdholidays = mysqli_query($conhris,$q_intdholidays) or die(mysql_error());
									}
									$regularholiday = $regularholiday + 1;
								}

							}

							$notation 	= $notation.'
										<div data-bs-toggle="tooltip" data-bs-placement="top" title="Holiday Season">
		                                    <a href="#" class="text-white" 
		                                    	id="holidayseason#*#*#'.
				                            	$tk_id.'#*#*#'.
			                                	$startDate.'#*#*#'.
			                            		$numberofAttlog.'#*#*#'.
			                            		$d_tcurrentcnt[0].'#*#*#'.
			                            		$currenttime.'#*#*#'.
			                            		$noinouttype.'#*#*#'.
			                            		$equivalent.'">
		                                    	<span class="badge badge-pill bg-'.$spancolor.'" data-key="t-hot">'.
		                                    	ucwords($tthol_type).','.strtoupper($thol_particular).' +'.$equivalent.''.$getthirtyrate.'</span>
		                                    </a>
		                                </div>';
						}
					}


				}


				echo '
					<td class="text-end" colspan="'.$numberofcols.'">
						<div class="flex-shrink-0 text-end">
                            <div class="hstack gap-1 text-end">'.$notation.'</div>
                        </div>
                    </td>
				';

				if($totalhoursduty == 0){
					$regularduty 	= $regularduty + round($totalhoursduty);
					echo '
						<td class="text-center"></td>
					';

				}else{

					if($currentweekday != 0){
						if($proratecount == 0){
							$regularduty 	= $regularduty + round($totalhoursduty);
							$salaryperday 	= str_replace(",", "", number_format($salaryperhour * round($totalhoursduty),2));
							$regularamount 	= $regularamount + $salaryperday;
						}
					}
					echo '
						<td class="text-center">'.round($totalhoursduty).'</td>
					';
				}

			echo '</tr>';

			$yesterdayHours = $totalhoursduty;
			$idPeriodStart 	= date ("Y-m-d", strtotime("+1 day", strtotime($idPeriodStart)));

		}

		if($rateperiod === "Package Rate"){
			// $regularamount = $rateamount / 2;
			$tamortization = $rateamount / 2;
		}

		if($regularduty != 0){
			$regularsummary = $regularsummary."Duty Hours: ".$regularduty.' hrs,';
		}else{
			$regularsummary = $regularsummary."Duty Hours: ".$regularduty.' hr';
		}

		if($regularabsent != 0){
			$regularabsent = $regularabsent / 8;
			$regularsummary = $regularsummary." Absent: ".$regularabsent.' day,';
		}

		if($regsuspension != 0){
			$regsuspension = $regsuspension / 8;
			$regularsummary = $regularsummary." Suspension: ".$regsuspension.' day,';
		}

		if($totalovertime != 0){
			$regularsummary = $regularsummary." Overtime: ".$totalovertime.' hrs,';
		}

		if($totalundertime != 0){
			$regularsummary = $regularsummary." Undertime: ".$totalundertime.' hrs,';
		}

		if($regularholiday != 0){
			$regularsummary = $regularsummary." Holiday: ".$regularholiday.',';
		}

		if($regularsunday != 0){
			$regularsummary = $regularsummary." Sunday: ".$regularsunday.' hrs,';
		}

		if($totalprorate != 0){
			$regularsummary = $regularsummary." Prorate: ".$totalprorate.' hrs,';
		}

		if($regularlates != 0){
			if($regularlates >1){
				$minutes = "minute";
			}else{
				$minutes = "minutes";
			}
			$regularsummary = $regularsummary." Late: ".$regularlates.' '.$minutes.',';
		}

		echo '*+*+*'.$regularsummary.'*+*+*'.
			$regularduty.'*+*+*'.
			$regularamount.'*+*+*'.
			$regularsunday.'*+*+*'.
			$regularholiday.'*+*+*'.
			$regularabsent.'*+*+*'.
			$regularlates.'*+*+*'.
			$totalundertime.'*+*+*'.
			$totalovertime.'*+*+*'.
			$regsuspension.'*+*+*'.
			$totalprorate.'*+*+*'.
			$tamortization.'*+*+*'.
			$totalworkingDays.'*+*+*'.
			$totalblankDays;

	}


	if($master_key === 'showlistofmasterfileattlogtable'){

		$attlogKey 		= $_POST["attlogKey"];
		$EmpID 			= $_POST["EmpID"];
		$attlogDate 	= $_POST["attlogDate"];
		$numberofattlog = 0;
		$inactiveattlog = 0;

		if($attlogKey === "lattlog"){

			$startDate 	= date("Y-m-d", strtotime($attlogDate));
			$q_tcurrent = "SELECT * FROM timekeepingcurrent WHERE tk_date='$startDate' and tk_emp_id='$EmpID' order by tk_time asc";
			$r_tcurrent = mysqli_query($conhris,$q_tcurrent) or die(mysql_error());
			$d_tcurrent = mysqli_num_rows($r_tcurrent);
			if($d_tcurrent > 0 ){
				while($d_tcurrent = mysqli_fetch_assoc($r_tcurrent)) {

					$tk_remarks = $d_tcurrent['tk_remarks'];
					if($d_tcurrent['tk_status'] === 'active'){
						$numberofattlog = $numberofattlog + 1;
						$tablecolor 	= "success";
					}else{
						$inactiveattlog = $inactiveattlog + 1;
						$tablecolor 	= "danger";
					}

					if($d_tcurrent['tk_status'] === 'active'){

						$attlogchecker 	= $numberofattlog%2;
						if($attlogchecker == 1){
							$attlogcategory = "in";
						}else{
							$attlogcategory = "out";
						}

						if($tk_remarks === 'attlog'){

							echo '
								<tr class="table-'.$tablecolor.'">
						            <td class="text-center">'.$attlogcategory.'</td>
						            <td class="text-center">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>
						            <td class="text-end">
						                <div class="hstack gap-3 fs-base">
						                    <a href="javascript:void(0);" class="link-danger" 
						                    	id="inactive*+*+*'.
						                    	$d_tcurrent['tk_id'].'*+*+*'.
						                    	$startDate.'*+*+*'.
						                    	$EmpID.'*+*+*'.
						                    	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'">
						                    	<i class="ri-close-line align-bottom"></i> Inactive
						                    </a>
						                </div>
						            </td>
						        </tr>
							';

						}else if($tk_remarks === 'tracking'){
							echo '
								<tr class="table-primary">
						            <td class="text-center">'.$attlogcategory.'</td>
						            <td class="text-center">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>
						            <td class="text-end">
						                <div class="hstack gap-3 fs-base">
						                    <a href="javascript:void(0);" class="link-dark" 
						                    	id="'.$tk_remarks.'*+*+*'.
						                    	$d_tcurrent['tk_id'].'*+*+*'.
						                    	$startDate.'*+*+*'.
						                    	$EmpID.'*+*+*'.
						                    	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'">
						                    	<i class="ri-article-line align-bottom"></i> Tracking
						                    </a>
						                </div>
						            </td>
						        </tr>
							';
						}else if($tk_remarks === 'noinout'){
							echo '
								<tr class="table-warning">
						            <td class="text-center">no '.$attlogcategory.'</td>
						            <td class="text-center">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>
						            <td class="text-end">
						                <div class="hstack gap-3 fs-base">
						                    <a href="javascript:void(0);" class="link-danger" 
						                    	id="'.$tk_remarks.'*+*+*'.
						                    	$d_tcurrent['tk_id'].'*+*+*'.
						                    	$startDate.'*+*+*'.
						                    	$EmpID.'*+*+*'.
						                    	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'">
						                    	<i class="ri-article-line align-bottom"></i> Penalty
						                    </a>
						                </div>
						            </td>
						        </tr>
							';
						}
						
					}else{

						echo '
							<tr class="table-'.$tablecolor.'">
					            <td class="text-center"><i class="ri-delete-bin-2-line text-danger align-bottom"></i></td>
					            <td class="text-center">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>
					            <td class="text-end">
					                <div class="hstack gap-3 fs-base">
					                    <a href="javascript:void(0);" class="link-success" 
					                    	id="active*+*+*'.
					                    	$d_tcurrent['tk_id'].'*+*+*'.
					                    	$startDate.'*+*+*'.
					                    	$EmpID.'*+*+*'.
					                    	strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'">
					                    	<i class="ri-add-line align-bottom"></i> Active
					                    </a>
					                </div>
					            </td>
					        </tr>
						';

					}
						
				}
			}

			echo '*#*#*'.$numberofattlog;
			
		}

	}

	


	if($master_key === 'showlistofmasterfileattlognoinout'){

		$EmpID 			= $_POST["EmpID"];
		$noinoutDate 	= date("Y-m-d", strtotime($_POST["noinoutDate"]));

		$q_tcurrentallcount = "SELECT COUNT(*) FROM timekeepingcurrent WHERE tk_date='$noinoutDate' and tk_emp_id='$EmpID' and tk_status='active' 
							order by tk_time asc";
		$r_tcurrentallcount = mysqli_query($conhris,$q_tcurrentallcount) or die(mysql_error());
		$d_tcurrentallcount = mysqli_fetch_row($r_tcurrentallcount);
		if($d_tcurrentallcount[0] == 0){

			echo '<tr class="table-primary">';
				echo '<td class="text-center">* no data found *</td>';
		    echo '</tr>';

		}else{

			echo '<tr class="table-primary">';
				echo '<td class="text-center">'.$d_tcurrentallcount[0].' logs</td>';
				$q_tcurrent = "SELECT * FROM timekeepingcurrent WHERE tk_date='$noinoutDate' and tk_emp_id='$EmpID' and tk_status='active' 
							order by tk_time asc";
				$r_tcurrent = mysqli_query($conhris,$q_tcurrent) or die(mysql_error());
				$d_tcurrent = mysqli_num_rows($r_tcurrent);
				if($d_tcurrent > 0 ){
					while($d_tcurrent = mysqli_fetch_assoc($r_tcurrent)) {
						$tk_remarks = $d_tcurrent['tk_remarks'];
						if($tk_remarks === "noinout"){
							echo '<td class="text-center text-primary">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>';
						}else{
							echo '<td class="text-center">'.strtoupper(date("h:i A", strtotime($d_tcurrent['tk_time']))).'</td>';
						}
						
					}
				}else{
					echo '<td class="text-center">* no data found *</td>';
				}
		    echo '</tr>';

		}
			

	}


	if($master_key === 'modalnologinandoutconfirm'){

		date_default_timezone_set("Asia/Manila");
		$tnio_id 			= $_POST["tnio_id"];
		$tnio_serial 		= 'io'.substr(uniqid(), 5, 8);
		$tnio_EmpID 		= $_POST["EmpID"];
		$tnio_periodDate 	= date("Y-m-d", strtotime($_POST["noinoutDate"]));
		$tnio_periodTime 	= date("H:i:s", strtotime($_POST["tnio_periodTime"]));
		$tnio_remark 		= strtolower($_POST["tnio_remark"]);
		$tnio_mtnioID 		= $_POST["mtnio_id"];
		$tnio_penalty 		= $_POST["mtnio_penalty"];
		$mtnio_category 	= $_POST["mtnio_category"];

		if($tnio_id == 0){

			$periodYear 	= date("Y", strtotime($_POST["noinoutDate"]));
			$q_tnoinoutcnt 	= "SELECT COUNT(*) FROM timekeepingdtr_noinout WHERE tnio_EmpID='$tnio_EmpID' and tnio_periodDate='$tnio_periodDate' 
							and tnio_periodTime='$tnio_periodTime' and tnio_mtnioID='$tnio_mtnioID'";
			$r_tnoinoutcnt 	= mysqli_query($conhris,$q_tnoinoutcnt) or die(mysql_error());
			$d_tnoinoutcnt	= mysqli_fetch_row($r_tnoinoutcnt);
			$tnoinoutcount	= $d_tnoinoutcnt[0];

			if($tnoinoutcount == 0){

				$q_intnoinout 	= "INSERT INTO timekeepingdtr_noinout VALUES(null,'$tnio_serial','$tnio_EmpID','$periodYear','$tnio_periodDate',
								'$tnio_periodTime','$tnio_remark','$tnio_mtnioID','$tnio_penalty','unpaid','$createdBy','$createdAt',
								'$createdBy','$createdAt')";
				$r_intnoinout 	= mysqli_query($conhris,$q_intnoinout) or die(mysql_error());
				$tk_linkid 		= mysqli_insert_id($conhris);

		        $inoutserial 	= 'io'.substr(uniqid(), 5, 8);
		        $q_intcurrent  	= "INSERT INTO timekeepingcurrent VALUES(null,'$inoutserial','$tnio_EmpID','888','$tnio_periodDate',
		        				'$tnio_periodTime','$tk_linkid','noinout','active','$createdBy','$createdAt','$createdBy','$createdAt')";
		        $r_intcurrent 	= mysqli_query($conhris,$q_intcurrent) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uptnoinout  	= "UPDATE timekeepingdtr_noinout SET tnio_periodTime='$tnio_periodTime', tnio_remark='$tnio_remark', 
							tnio_periodYear='$periodYear', tnio_mtnioID='$tnio_mtnioID', tnio_penalty='$tnio_penalty' WHERE tnio_id='$tnio_id'";
			$r_uptnoinout 	= mysqli_query($conhris,$q_uptnoinout) or die(mysql_error());

			$q_uptcurrent 	= "UPDATE timekeepingcurrent SET tk_time='$tnio_periodTime' WHERE tk_linkid='$tnio_id' and tk_emp_id='$tnio_EmpID' 
							and tk_remarks='noinout'";
			$r_uptcurrent 	= mysqli_query($conhris,$q_uptcurrent) or die(mysql_error());
			echo "altered";
		}

	}


	if($master_key === 'modalnologinandoutdeletionconfirm'){

		$tk_id 		= $_POST["tk_id"];
		$tnio_id 	= $_POST["tnio_id"];
		$tk_date 	= $_POST["tk_date"];
		$tk_time 	= $_POST["tk_time"];
		$q_deltcurrent 	= "DELETE FROM timekeepingcurrent WHERE tk_id='$tk_id' and tk_remarks='noinout'";
		$r_deltcurrent 	= mysqli_query($conhris,$q_deltcurrent) or die(mysql_error());
		$q_deltnoinout 	= "DELETE FROM timekeepingdtr_noinout WHERE tnio_id='$tnio_id'";
		$r_deltnoinout 	= mysqli_query($conhris,$q_deltnoinout) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'modalundertimealterationdetails'){

		$tou_id 		= $_POST["tou_id"];
		$q_tundertime 	= "SELECT * FROM timekeepingoverundertime WHERE tou_id='$tou_id'";
		$r_tundertime 	= mysqli_query($conhris,$q_tundertime) or die(mysql_error());
		$d_tundertime 	= mysqli_num_rows($r_tundertime);
		if($d_tundertime > 0 ){
			while($d_tundertime = mysqli_fetch_assoc($r_tundertime)) {

				$tuo_periodStartDate 	= date("d M, Y", strtotime($d_tundertime['tuo_periodStartDate']));
				$tuo_particular 		= htmlspecialchars_decode($d_tundertime['tuo_particular'], ENT_QUOTES);
				$tuo_periodStartTime 	= date("H:i", strtotime($d_tundertime['tuo_periodStartTime']));
				$tuo_periodEndTime 		= date("H:i", strtotime($d_tundertime['tuo_periodEndTime']));
				$tuo_consume 			= $d_tundertime['tuo_consume'];
				$tuo_breakDeduction 	= $d_tundertime['tuo_breakDeduction'];

				echo $tuo_periodStartDate.'*+*+*'.
					$tuo_particular.'*+*+*'.
					$tuo_periodStartTime.'*+*+*'.
					$tuo_periodEndTime.'*+*+*'.
					$tuo_consume.'*+*+*'.
					$tuo_breakDeduction;

			}
		}


	}


	if($master_key === 'totalundertimeconsume'){

		date_default_timezone_set("Asia/Manila");
		
		$tuo_breakDeduction 	= $_POST["tuo_breakDeduction"];
		$tuo_periodStartDate 	= strtoupper(date('Y-m-d', strtotime($_POST["tuo_periodStartDate"])));
		$tuo_periodStartTime 	= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodStartTime"])));
		$tuo_periodEndTime 		= strtoupper(date('H:i:s', strtotime($_POST["tuo_periodEndTime"])));

		$datetime_1 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodStartTime));
		$datetime_2 = date('Y-m-d H:i:s', strtotime($tuo_periodStartDate.' '.$tuo_periodEndTime));
		 
		$start_datetime 	= new DateTime($datetime_1); 
		$diff 				= $start_datetime->diff(new DateTime($datetime_2));
		$tempTotalConsume 	= number_format(($diff->h * 60 + $diff->i) / 60, 2);
		$FinalTotalConsume 	= $tempTotalConsume - $tuo_breakDeduction;
		echo number_format($FinalTotalConsume,2);

	}

	if($master_key === 'btnupdateundertimeconfirm'){

		date_default_timezone_set("Asia/Manila");
		$tou_id 			= $_POST["tou_id"];
		$tuo_breakDeduction = $_POST["tuo_breakDeduction"];
		$tuo_periodStartTime = date("H:i:s", strtotime($_POST["tuo_periodStartTime"]));
		$tuo_periodEndTime 	= date("H:i:s", strtotime($_POST["tuo_periodEndTime"]));
		$tuo_consume 		= $_POST["tuo_consume"];

		$q_tundertimecnt 	= "SELECT COUNT(*) FROM timekeepingoverundertime WHERE tuo_breakDeduction='$tuo_breakDeduction' and 
							tuo_periodStartTime='$tuo_periodStartTime' and tuo_periodEndTime='$tuo_periodEndTime' and tou_id='$tou_id'";
		$r_tundertimecnt 	= mysqli_query($conhris,$q_tundertimecnt) or die(mysql_error());
		$d_tundertimecnt	= mysqli_fetch_row($r_tundertimecnt);
		$tnoinoutcount		= $d_tundertimecnt[0];

		if($tnoinoutcount == 1){
			echo "duplicate";
		}else{
			$q_upundertime  = "UPDATE timekeepingoverundertime SET tuo_periodStartTime='$tuo_periodStartTime', tuo_periodEndTime='$tuo_periodEndTime', 
							tuo_consume='$tuo_consume', tuo_breakDeduction='$tuo_breakDeduction' WHERE tou_id='$tou_id'";
			$r_upundertime 	= mysqli_query($conhris,$q_upundertime) or die(mysql_error());
			echo "altered";

		}

	}

	if($master_key === 'btnupdatelateconfirm'){

		date_default_timezone_set("Asia/Manila");
		$EmpID 				= $_POST["EmpID"];
		$late_timestart 	= date("H:i:s", strtotime($_POST["late_timestart"]));
		$late_timesend 		= date("H:i:s", strtotime($_POST["late_timesend"]));
		$late_minutes 		= $_POST["late_minutes"];
		$late_periodDate 	= date('Y-m-d', strtotime($_POST["late_periodDate"]));
		$late_periodYear 	= date('Y', strtotime($_POST["late_periodDate"]));

		$q_ttardinesscnt 	= "SELECT COUNT(*) FROM timekeepingtardiness WHERE late_timestart='$late_timestart' and late_timesend='$late_timesend' 
							and late_periodDate='$late_periodDate' and late_EmpID='$EmpID' and late_minutes='$late_minutes'";
		$r_ttardinesscnt 	= mysqli_query($conhris,$q_ttardinesscnt) or die(mysql_error());
		$d_ttardinesscnt	= mysqli_fetch_row($r_ttardinesscnt);
		$ttardinesscount	= $d_ttardinesscnt[0];
		if($ttardinesscount == 1){
			echo "duplicate";
		}else{
			$late_serial 	= 'late'.substr(uniqid(), 5, 8);
			$q_inttardiness = "INSERT INTO timekeepingtardiness VALUES(null,'$late_serial','$EmpID','$late_periodYear','$late_periodDate',
							'$late_timestart','$late_timesend','$late_minutes','$createdBy','$createdAt')";
			$r_inttardiness = mysqli_query($conhris,$q_inttardiness) or die(mysql_error());
			echo "success";
		}

	}


	if($master_key === 'modaldtrpostingconfirmation'){

		$dtr_id 			= $_POST["dtr_id"];
		$dtrlallowance 		= $_POST["dtrlallowance"];
		$dtr_EmpID 			= $_POST["EmpID"];
		$dtr_summary 		= htmlspecialchars($_POST["dtr_summary"], ENT_QUOTES);
		$dtr_periodStart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$dtr_periodEnd 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$dtr_dutyhours 		= $_POST["dtr_dutyhours"];
		$dtr_dutyamount 	= $_POST["dtr_dutyamount"];
		$dtr_sunday 		= $_POST["dtr_sunday"];
		$dtr_holiday 		= $_POST["dtr_holiday"];
		$dtr_absent 		= $_POST["dtr_absent"];
		$dtr_tardiness 		= $_POST["dtr_tardiness"];
		$dtr_overtime 		= $_POST["dtr_overtime"];
		$dtr_undertime 		= $_POST["dtr_undertime"];
		$dtr_suspension 	= $_POST["dtr_suspension"];
		$dtr_prorate 		= $_POST["dtr_prorate"];
		$dtr_amortization 	= $_POST["tamortization"];
		$dtr_blankdays 		= $_POST["dtr_blankdays"];
		$dtr_workingdays 	= $_POST["dtr_workingdays"];
		$dtr_serial 		= 'dtr'.substr(uniqid(), 5, 8);

		// $tdtrt_remaining 	= $dtrlallowance - $dtr_tardiness;
		// $tdtrt_periodYear 	= date('Y', strtotime($_POST["resperiondstart"]));
		// $tdtrt_periodMonth 	= date('m', strtotime($_POST["resperiondstart"]));
		// if($tdtrt_remaining < 0){
		// 	$tdtrt_remarks = "close";
		// }else{
		// 	$tdtrt_remarks = "open";
		// }
		// $q_upttardiness = "UPDATE timekeepingdtr_tardiness SET tdtrt_remaining='$tdtrt_remaining', tdtrt_remarks='$tdtrt_remarks' 
		// 				WHERE tdtrt_EmpID='$dtr_EmpID' and tdtrt_periodYear='$tdtrt_periodYear' and tdtrt_periodMonth='$tdtrt_periodMonth'";
		// $r_upttardiness = mysqli_query($conhris,$q_upttardiness) or die(mysql_error());

		if($dtr_id == 0){

			$q_attendancecnt 	= "SELECT COUNT(*) FROM timekeepingdtr WHERE dtr_EmpID='$dtr_EmpID' and dtr_periodStart='$dtr_periodStart' 
								and dtr_periodEnd='$dtr_periodEnd'"; 
			$r_attendancecnt 	= mysqli_query($conhris,$q_attendancecnt) or die(mysql_error());
			$d_attendancecnt 	= mysqli_fetch_row($r_attendancecnt);

			if($d_attendancecnt[0] == 0){
				$q_inattendance = "INSERT INTO timekeepingdtr VALUES(null,'$dtr_serial','$dtr_EmpID','$dtr_workingdays','$dtr_blankdays',
								'$dtr_summary','$periodYear','$dtr_periodStart','$dtr_periodEnd','$dtr_dutyhours','$dtr_dutyamount',
								'$dtr_amortization','$dtr_sunday','$dtr_holiday','$dtr_absent','$dtr_suspension','$dtr_tardiness',
								'$dtr_overtime','$dtr_undertime','$dtr_prorate','closed','$createdBy','$createdAt',
								'$createdBy','$createdAt')";
				$r_inattendance = mysqli_query($conhris,$q_inattendance) or die(mysql_error());
				echo "success";
			}else{
				echo "duplicate";
			}

		}else{

			$q_upattendance = "UPDATE timekeepingdtr SET dtr_summary='$dtr_summary', dtr_dutyhours='$dtr_dutyhours', 
							dtr_dutyamount='$dtr_dutyamount', dtr_amortization='$dtr_amortization', dtr_sunday='$dtr_sunday', 
							dtr_holiday='$dtr_holiday', dtr_absent='$dtr_absent', dtr_suspension='$dtr_suspension', 
							dtr_tardiness='$dtr_tardiness', dtr_overtime='$dtr_overtime', dtr_undertime='$dtr_undertime', 
							dtr_status='closed', dtr_prorate='$dtr_prorate', dtr_modifiedBy='$createdBy', dtr_modifiedAt='$createdAt' 
							WHERE dtr_id='$dtr_id'";
			$r_upattendance = mysqli_query($conhris,$q_upattendance) or die(mysql_error());
			echo "altered";

		}
	}


	if($master_key === 'modalremovelateconfirmation'){

		$late_id 		= $_POST["late_id"];
		$q_deltardiness = "DELETE FROM timekeepingtardiness WHERE late_id='$late_id'";
		$r_deltardiness = mysqli_query($conhris,$q_deltardiness) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	if($master_key === 'insertlateallowance'){

		$tdtrt_EmpID 		= $_POST["EmpID"];
		$tdtrt_allowance 	= $_POST["dtrlallowance"];
		$tdtrt_periodYear 	= date("Y", strtotime($_POST["resperiondstart"]));	
		$tdtrt_periodMonth 	= date("m", strtotime($_POST["resperiondstart"]));

		$q_ttardinesscount 	= "SELECT COUNT(*) FROM timekeepingdtr_tardiness WHERE tdtrt_EmpID='$tdtrt_EmpID' and tdtrt_periodYear='$tdtrt_periodYear' 
							and tdtrt_periodMonth='$tdtrt_periodMonth'"; 
		$r_ttardinesscount 	= mysqli_query($conhris,$q_ttardinesscount) or die(mysql_error());
		$d_ttardinesscount 	= mysqli_fetch_row($r_ttardinesscount);

		if($d_ttardinesscount[0] == 0){
			$tdtrt_serial 	= 'all'.substr(uniqid(), 5, 8);
			$q_inttardiness = "INSERT INTO timekeepingdtr_tardiness VALUES(null,'$tdtrt_serial','$tdtrt_EmpID','$tdtrt_periodYear',
							'$tdtrt_periodMonth','$tdtrt_allowance','$tdtrt_allowance','open','$createdBy','$createdAt')";
			$r_inttardiness = mysqli_query($conhris,$q_inttardiness) or die(mysql_error());
			echo "success";
		}else{
			echo "duplicate";
		}
		

	}


	include("conn_close.php");
	
 ?>