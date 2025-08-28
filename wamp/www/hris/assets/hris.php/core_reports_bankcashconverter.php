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


	if($master_key === 'showlistofmasterfileemployeewithdepartmentbankcashconverter'){

		$counter 			= 0;
		$compID 			= $_POST["comp_id"];
		$bankID 			= $_POST["bankID"];
		$tConverterAmount 	= 0;

		$resperiondstart 	= date('Y-m-d', strtotime($_POST["resperiondstart"]));
		$resperiondend 		= date('Y-m-d', strtotime($_POST["resperiondend"]));
		$resperiondDay		= date('d', strtotime($resperiondend));
		if($resperiondDay == 15){
			$resperiondpyDate = date("Y-m-t", strtotime($resperiondend));
		}else{
			$resperiondpyDate = date("Y-m-d", strtotime("+15 days", strtotime($resperiondend)));
		}
		$weeknumber 	= date('w', strtotime($resperiondpyDate));
		if($bankID == 3){
			if($weeknumber == 0){
				$payrollDate = date('Y-m-d', strtotime('last Saturday', strtotime($resperiondpyDate)));
			}else{
				$payrollDate = date('Y-m-d', strtotime($resperiondpyDate));
			}
		}else{
			if($weeknumber == 0 || $weeknumber == 6){
				$payrollDate = date('Y-m-d', strtotime('last Friday', strtotime($resperiondpyDate)));
			}else{
				$payrollDate = date('Y-m-d', strtotime($resperiondpyDate));
			}
		}

		$q_branchcnt = "SELECT COUNT(*) FROM branch WHERE comp_id='$compID' and branch_status='active' order by branch_name asc";
		$r_branchcnt = mysqli_query($conhris,$q_branchcnt) or die(mysql_error());
		$d_branchcnt = mysqli_fetch_row($r_branchcnt);
		$branchcount = $d_branchcnt[0];
		if($branchcount == 0){
			$height = "280";
		}else if($branchcount <= 10){
			$height = $branchcount * 58.3;
		}else{
			$height = "583";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';
			$q_branch 	= "SELECT * FROM branch WHERE comp_id='$compID' and branch_status='active' 
						order by branch_name asc";
			$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
			$d_branch 	= mysqli_num_rows($r_branch);
			if($d_branch > 0 ){
				while($d_branch = mysqli_fetch_assoc($r_branch)) {
					$imagesource = "../../../motormate_hrms/dist/img/temp2.ico";
					$branchID 	= $d_branch['branch_id'];
					$bserial 	= $d_branch['branch_serial'];
					$itemcolor 	= "success";

					if($bankID == 0){

						$q_psummary = "SELECT IFNULL(SUM(prs.prs_netpay),0) FROM payroll_summary as prs, payroll_atmnumber as atm WHERE 
									prs.prs_converteratmID=atm.atm_id and prs.prs_branchID='$branchID' and prs.prs_EmpID!=0 and 
									prs.prs_payrollStart='$resperiondstart' and prs.prs_payrollEnd='$resperiondend' and prs.prs_status='closed'";
						$r_psummary = mysqli_query($conhris,$q_psummary) or die(mysql_error());
						$d_psummary = mysqli_fetch_row($r_psummary);
						$totalnetpay 		= round($d_psummary[0],2);
						$tConverterAmount 	= $tConverterAmount + $totalnetpay;

						if($totalnetpay == 0){
							$itemcolor = "primary";
						}else{
							$itemcolor = "success";
						}

					}else{

						$q_psummary = "SELECT IFNULL(SUM(prs.prs_netpay),0) FROM payroll_summary as prs, payroll_atmnumber as atm WHERE 
									prs.prs_converteratmID=atm.atm_id and atm.atm_mbnID='$bankID' and prs.prs_branchID='$branchID' and prs.prs_EmpID!=0 and 
									prs.prs_payrollStart='$resperiondstart' and prs.prs_payrollEnd='$resperiondend' and prs.prs_status='closed'";
						$r_psummary = mysqli_query($conhris,$q_psummary) or die(mysql_error());
						$d_psummary = mysqli_fetch_row($r_psummary);
						$totalnetpay 		= round($d_psummary[0],2);
						$tConverterAmount 	= $tConverterAmount + $totalnetpay;

						if($totalnetpay == 0){
							$itemcolor = "primary";
						}else{
							$itemcolor = "success";
						}

					}

					echo '

						<li class="list-group-item list-group-item-'.$itemcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>

	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$branchID.'" class="p-0" 
	                                	id="dtrID*+*+*'.
	                                	$resperiondstart.'*+*+*'.
	                                	$resperiondend.'*+*+*'.
	                                	$payrollDate.'*+*+*'.
	                                	$compID.'*+*+*'.
	                                	$branchID.'*+*+*'.
	                                	$bankID.'*+*+*'.
	                                	$totalnetpay.'*+*+*'.
	                                	$d_branch['branch_name'].'">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($d_branch['branch_name']).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">
	                                	<i class="ri-bank-card-line text-'.$itemcolor.' align-bottom"></i> '.strtoupper($bserial).'
	                                </div>
	                            </div>';

	                            if($totalnetpay != 0){

	                            	echo '

	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($d_branch['branch_name'])).' Converter">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="netpay*+*+*'.
					                            $resperiondstart.'*+*+*'.
			                                	$resperiondend.'*+*+*'.
			                                	$payrollDate.'*+*+*'.
			                                	$compID.'*+*+*'.
			                                	$branchID.'*+*+*'.
			                                	$bankID.'*+*+*'.
			                                	$totalnetpay.'*+*+*'.
			                                	$d_branch['branch_name'].'">
			                                	'.number_format($totalnetpay,2).'
				                            </a>
				                        </div>

	                            	';

	                            	echo '

			                        	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.ucwords(strtolower($d_branch['branch_name'])).' Print">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="branchconverter*+*+*'.
					                            $resperiondstart.'*+*+*'.
			                                	$resperiondend.'*+*+*'.
			                                	$payrollDate.'*+*+*'.
			                                	$compID.'*+*+*'.
			                                	$branchID.'*+*+*'.
			                                	$bankID.'*+*+*'.
	                                			$totalnetpay.'*+*+*'.
	                                			$d_branch['branch_name'].'">
				                            	<i class="ri-printer-line text-primary align-bottom me-1"></i>
				                            </a>
				                        </div>

			                        ';

	                            }else{

	                            	echo '

	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="No Available '.ucwords(strtolower($d_branch['branch_name'])).' Converter">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="netpay*+*+*'.
					                            $resperiondstart.'*+*+*'.
			                                	$resperiondend.'*+*+*'.
			                                	$payrollDate.'*+*+*'.
			                                	$compID.'*+*+*'.
			                                	$branchID.'*+*+*'.
			                                	$bankID.'*+*+*'.
			                                	$totalnetpay.'*+*+*'.
			                                	$d_branch['branch_name'].'">
			                                	<span class="badge badge-pill bg-danger"> </span>
				                            </a>
				                        </div>

	                            	';

	                            }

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
	                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">Bank Converter</b>.</p>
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

        echo 'arrsplit'.$counter;

        $q_pyccompany 	= "SELECT COUNT(*) FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
						employmentstatus as emps, branch as br, company as com, masterfile_department as mdep, payroll_summary as pys 
						WHERE me.me_mecID IN (1,5) and me.me_empsID=emps.emps_id and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_ID 
						and empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and com.comp_id='$compID' and 
						empd.empd_mdepID=mdep.mdep_id and pys.prs_EmpID=me.EmpID and pys.prs_payrollStart='$resperiondstart' and 
						pys.prs_payrollEnd='$resperiondend' order by me.lname asc";
		$r_pyccompany 	= mysqli_query($conhris,$q_pyccompany) or die(mysql_error());
		$d_pyccompany 	= mysqli_fetch_row($r_pyccompany);
		$companycount 	= $d_pyccompany[0];
		echo 'arrsplit'.$companycount;
		echo 'arrsplit'.number_format($tConverterAmount,2);
	}

	if($master_key === 'branchconverter'){

		$_SESSION['conpayrollStart'] 	=  $_POST["payrollStart"];
		$_SESSION['conpayrollEnd'] 		=  $_POST["payrollEnd"];
		$_SESSION['conpayrollDate'] 	=  $_POST["payrollDate"];
		$_SESSION['conpayrollcompID'] 	=  $_POST["payrollcompID"];
		$_SESSION['conpayrollbranchID'] =  $_POST["payrollbranchID"];
		$_SESSION['conpayrollbranchNM'] =  $_POST["payrollbranchNM"];
		$_SESSION['conpayrollnetpay'] 	=  $_POST["payrollnetpay"];
		$_SESSION['conpayrollcompName'] =  $_POST["payrollcompName"];
		$_SESSION['conpyconverterName'] =  $_POST["pyconverterName"];
		$_SESSION['conpayrollconverID'] =  $_POST["payrollconverID"];
		$_SESSION['headercompID'] 		=  $_POST["payrollcompID"];
		echo "successbranchconverter";

	}

	if($master_key === 'allemployeeconverter'){

		$_SESSION['conpayrollStart'] 	=  $_POST["resperiondstart"];
		$_SESSION['conpayrollEnd'] 		=  $_POST["resperiondend"];
		$_SESSION['conpayrollcompID'] 	=  $_POST["compID"];
		$_SESSION['conpayrollcompName'] =  $_POST["compName"];
		$_SESSION['conpayrollconverID'] =  $_POST["converterID"];
		$_SESSION['conpyconverterName'] =  $_POST["converterName"];
		$_SESSION['headercompID'] 		=  $_POST["compID"];
		echo "successallemployeeconverter";

	}

	if($master_key === 'percompanyconverter'){

		$_SESSION['conpayrollStart'] 	=  $_POST["resperiondstart"];
		$_SESSION['conpayrollEnd'] 		=  $_POST["resperiondend"];
		$_SESSION['conpayrollcompID'] 	=  $_POST["compID"];
		$_SESSION['conpayrollcompName'] =  $_POST["compName"];
		$_SESSION['conpayrollconverID'] =  $_POST["converterID"];
		$_SESSION['conpyconverterName'] =  $_POST["converterName"];
		$_SESSION['headercompID'] 		=  $_POST["compID"];
		echo "successpercompanyconverter";

	}

	include("conn_close.php");
	
 ?>