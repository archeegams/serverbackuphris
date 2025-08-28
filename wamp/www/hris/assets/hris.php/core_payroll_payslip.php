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


	if($master_key === 'showtimekeepingperiodcoverHistoryclosed'){

		$tkc_periodYear 	= $_POST["pcperiodYear"];

		$q_periodcovercnt 	= "SELECT COUNT(*) FROM timekeepingperiodcover WHERE tkc_periodYear='$tkc_periodYear' order by tkc_id desc";
		$r_periodcovercnt 	= mysqli_query($conhris,$q_periodcovercnt) or die(mysql_error());
		$d_periodcovercnt 	= mysqli_fetch_row($r_periodcovercnt);
		$periodcovercount 	= $d_periodcovercnt[0];

		if($periodcovercount == 0){
			$height = "230";
		}else if($periodcovercount <= 10){
			$height = $periodcovercount * 58.3;
		}else{
			$height = "583";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			$q_tperiodcover = "SELECT * FROM timekeepingperiodcover WHERE tkc_periodYear='$tkc_periodYear' order by tkc_id desc";
			$r_tperiodcover = mysqli_query($conhris,$q_tperiodcover) or die(mysql_error());
			$d_tperiodcover = mysqli_num_rows($r_tperiodcover);
			if($d_tperiodcover > 0 ){
				while($d_tperiodcover = mysqli_fetch_assoc($r_tperiodcover)) {
					date_default_timezone_set("Asia/Manila");
					$tkc_id 			= $d_tperiodcover['tkc_id'];
					$tkc_serial 		= $d_tperiodcover['tkc_serial'];
					$tkc_periodYear 	= $d_tperiodcover['tkc_periodYear'];
					$tkc_periodCover 	= $d_tperiodcover['tkc_periodCover'];
					$tkc_status 		= $d_tperiodcover['tkc_status'];
					
					$periodcovertemp 	= (explode(" ",$tkc_periodCover));
					$periodstart 		= date('Y-m-d', strtotime($periodcovertemp[0]));
					$periodend 			= date('Y-m-d', strtotime($periodcovertemp[1]));
					$tkc_createdBy 		= $d_tperiodcover['tkc_createdBy'];
					$employeeName 		= "motormategroup";
					$imagesource 		= "../../motormate_hrms/dist/img/temp2.ico";

					

					$q_pysummary 	= "SELECT * FROM payroll_summary WHERE prs_EmpID='$hris_EmpID' and prs_payrollStart='$periodstart' and 
									prs_payrollEnd='$periodend'";
					$r_pysummary 	= mysqli_query($conhris,$q_pysummary) or die(mysql_error());
					$d_pysummary 	= mysqli_num_rows($r_pysummary);
					if($d_pysummary > 0 ){
						while($d_pysummary = mysqli_fetch_assoc($r_pysummary)) {
							$payrollsummary = 'Basic : <b class="text-dark">'.number_format($d_pysummary['prs_totalbasic'],2)
											.'</b> • Net : <b class="text-dark">'.number_format($d_pysummary['prs_netpay'],2).'</b>';
							$itemcolor 		= "success";
							$payrollDate 	= date('Y-m-d', strtotime($d_pysummary['prs_payrollDate']));
							$summarycounter = 1;
						}
					}else{
						$payrollsummary = strtoupper($tkc_serial).', No Available Payslip';
						$itemcolor 		= "danger";
						$summarycounter = 0;
						$payrollDate 	= date('Y-m-d');
					}

					$q_mworkstatus 	= "SELECT * FROM employmentworkstatus WHERE empws_appID='$applicant_id' and empws_periodStart<='$payrollDate' 
									order by empws_periodStart desc limit 0,1";
					$r_mworkstatus 	= mysqli_query($conhris,$q_mworkstatus) or die(mysql_error());
					$d_mworkstatus 	= mysqli_num_rows($r_mworkstatus);
					if($d_mworkstatus > 0 ){
						while($d_mworkstatus = mysqli_fetch_assoc($r_mworkstatus)) {
							$empws_mecID = $d_mworkstatus['empws_mecID'];
						}
					}else{
						$empws_mecID = 1;
					}

					$dtrReady = 0;
					if($tkc_status === "open"){

						$q_attendance 	= "SELECT * FROM timekeepingdtr WHERE dtr_EmpID='$hris_EmpID' and dtr_periodStart='$periodstart' and 
										dtr_periodEnd='$periodend' and dtr_status='closed'";
						$r_attendance 	= mysqli_query($conhris,$q_attendance) or die(mysql_error());
						$d_attendance 	= mysqli_num_rows($r_attendance);
						if($d_attendance > 0 ){
							while($d_attendance = mysqli_fetch_assoc($r_attendance)) {
								$dtrReady = $dtrReady + 1;
							}
						}

					}

					echo '

						<li class="list-group-item list-group-item-'.$itemcolor.'">
	                        <div class="d-flex align-items-center">
	                        	<div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.str_replace(" ", "", strtoupper($tkc_serial)).'" class="p-0" 
	                                	id="dtrID*+*+*'.
			                            $periodstart.'*+*+*'.
			                            $periodend.'*+*+*'.
			                            $summarycounter.'*+*+*'.
			                            $empws_mecID.'">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper(date('M d', strtotime($periodstart))).' - '.strtoupper(date('M d, Y', strtotime($periodend))).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">
	                                	<i class="ri-calendar-line text-'.$itemcolor.' align-bottom"></i> '.$payrollsummary.'
	                                </div>
	                            </div>';

	                            if($summarycounter == 1){

	                            	echo '

	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Payslip">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="dtrhistory*+*+*'.
					                            $periodstart.'*+*+*'.
					                            $periodend.'*+*+*'.
					                            $summarycounter.'">
				                            	<i class="ri-article-line text-success align-bottom me-1"></i>
				                            </a>
				                        </div>

	                            	';

	                            	if($dtrReady == 1){

	                            		echo '

		                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Current DTR">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="currentDTR*+*+*'.
						                            $periodstart.'*+*+*'.
						                            $periodend.'*+*+*'.
						                            $summarycounter.'">
					                            	<i class="ri-calendar-todo-line text-primary align-bottom me-1"></i>
					                            </a>
					                        </div>

		                            	';

	                            	}

	                            }else{

	                            	echo '

	                            		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Not Available">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="noavailable*+*+*'.
					                            $periodstart.'*+*+*'.
					                            $periodend.'*+*+*'.
					                            $summarycounter.'">
				                            	<i class="ri-close-line text-danger align-bottom me-1"></i>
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
	                        <div class="card rounded-0 border-bottom border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                    <div class="text-center py-5">
	                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any period cover in the List.</p>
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



	if($master_key === 'periodcoverhistoryDetails'){

		$_SESSION['pypsEmployeeID'] 	= $_SESSION['hris_EmpID'];
		$_SESSION['pypsEmployeeAppID'] 	= $_SESSION['applicant_id'];
		$_SESSION['pypsEmployeeName'] 	= ucwords(strtolower($_SESSION['hris_fullname']));
		$_SESSION['pypspayrollStart'] 	= $_POST["payrollStart"];
		$_SESSION['pypspayrollEnd'] 	= $_POST["payrollEnd"];
		$_SESSION['pypspayrollDate'] 	= $_POST["payrollEnd"];
		$_SESSION['payrollmmecID'] 		= $_POST["payrollmmecID"];
		$_SESSION['headercompID'] 		= $_SESSION['company_id'];
		$_SESSION['headerbranchID'] 	= $_SESSION['branch_id'];
		echo "success";

	}

	if($master_key === 'modalprintindividualattlogconfirmation'){

		$_SESSION['pypcEmployeeID'] 	= $_SESSION['hris_EmpID'];
		$_SESSION['pypcEmployeeAppID'] 	= $_SESSION['applicant_id'];
		$_SESSION['pypcEmployeeName'] 	= ucwords(strtolower($_SESSION['hris_fullname']));
		$_SESSION['pypcpayrollStart'] 	= $_POST["payrollStart"];
		$_SESSION['pypcpayrollEnd'] 	= $_POST["payrollEnd"];
		$_SESSION['pypcpayrollDate'] 	= $_POST["payrollEnd"];
		$_SESSION['payrollmmecID'] 		= $_POST["payrollmmecID"];
		$_SESSION['headercompID'] 		= $_SESSION['company_id'];
		$_SESSION['headerbranchID'] 	= $_SESSION['branch_id'];
		echo "success";

	}

	include("conn_close.php");
	
 ?>