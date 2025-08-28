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
	$ehmo_createdBy 	= $_SESSION['hris_EmpID'];
	$ehmo_createdAt	= date('Y/m/d H:i:s');
	$ehmo_modifiedBy = $_SESSION['hris_EmpID'];
	$ehmo_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];


	if($master_key === 'listofmasterfilecompany'){

		$mdfoID 	= $_POST['mdfoID'];
		$pdYear 	= $_POST['pdYear'];
		$pdMonth 	= $_POST['pdMonth'];
		$dpyroll 	= $_POST['dpyroll'];
		$getTotal 	= 0;

		if($dpyroll === "all"){
			$firstDay 	= date("Y-m-01", strtotime($pdYear.'-'.$pdMonth.'-01'));
			$lastDay 	= date("Y-m-t", strtotime($firstDay));
		}else if($dpyroll == 15){
			$firstDay 	= date("Y-m-01", strtotime($pdYear.'-'.$pdMonth.'-01'));
			$lastDay 	= date("Y-m-15", strtotime($firstDay));
		}else{
			$firstDay 	= date("Y-m-16", strtotime($pdYear.'-'.$pdMonth.'-16'));
			$lastDay 	= date("Y-m-t", strtotime($firstDay));
		}
		

		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM company WHERE comp_status='active' order by comp_id asc";
				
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

			$q_counter 	= "SELECT COUNT(*) FROM company WHERE comp_id in ('$selected_id') and comp_status='active' order by comp_id asc"; 

		}

		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "262";
		}else if($counter <= 9){
			$height = $counter * 58.5;
		}else{
			$height = "525";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_company 	= "SELECT * FROM company WHERE comp_status='active' order by comp_id asc";
					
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

				$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and comp_status='active' order by comp_id asc";

			}

			$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
			$d_company	= mysqli_num_rows($r_company);
			if($d_company > 0 ){
				while($d_company = mysqli_fetch_assoc($r_company)) {

					$comp_id 		= $d_company['comp_id'];
					$comp_serial 	= $d_company['comp_serial'];
					$comp_name 		= $d_company['comp_name'];
					$comp_pafEmpID 	= $d_company['comp_pafEmpID'];
					$comp_status 	= $d_company['comp_status'];
					$comp_createdBy = $d_company['comp_createdBy'];
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$comp_createdBy'";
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

							if($d_employee['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
							}
							if($comp_createdBy == 702){
								$imagesource = "../../../motormate_hrms/dist/img/motormate_ccm.ico";
							}else{
								$src = "../../../motormate_hrms/".$d_employee['me_imageLink'];
								if (@getimagesize($src)) {
									$imagesource = "../../../motormate_hrms/".$d_employee['me_imageLink'];
								}else{
									$imagesource = "../../../motormate_hrms/dist/img/temp.png";
								}
							}

						}
					}

					$q_pylacounter 	= "SELECT COUNT(DISTINCT(pout_EmpID)) FROM payroll_deductionsinout as pout, deduction_forinout as dfo 
									WHERE pout.pout_dfoID=dfo.dfo_id and dfo.dfo_mdfoID='$mdfoID' and pout.pout_compID='$comp_id' and 
									pout.pout_category IN ('deduct','admin') and (pout.pout_periodPayroll BETWEEN '$firstDay' and '$lastDay')"; 
					$r__pylacounter = mysqli_query($conhris,$q_pylacounter) or die(mysql_error());
					$d__pylacounter = mysqli_fetch_row($r__pylacounter);
					$pyloancounter 	= $d__pylacounter[0];

					// if($mdfoID == 0){
					// 	$q_pyloanalist 	= "SELECT IFNULL(SUM(pout_deducted), 0) FROM payroll_deductionsinout WHERE pout_compID='$comp_id' 
					// 					and pout_category IN ('deduct','admin') and (pout_periodPayroll BETWEEN '$firstDay' and '$lastDay')"; 
					// }else{

					// }
					$q_pyloanalist 	= "SELECT IFNULL(SUM(pout.pout_deducted), 0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo 
									WHERE pout.pout_dfoID=dfo.dfo_id and dfo.dfo_mdfoID='$mdfoID' and pout.pout_compID='$comp_id' and 
									pout.pout_category IN ('deduct','admin') and (pout.pout_periodPayroll BETWEEN '$firstDay' and '$lastDay')"; 
					$r_pyloanalist 	= mysqli_query($conhris,$q_pyloanalist) or die(mysql_error());
					$d_pyloanalist 	= mysqli_fetch_row($r_pyloanalist);
					$pycontritotal 	= round($d_pyloanalist[0],2);
					$getTotal 		= $getTotal + $pycontritotal;

									//    SELECT IFNULL(SUM(pout.pout_deducted), 0) FROM payroll_deductionsinout as pout, deduction_forinout as dfo 
									// WHERE pout.pout_dfoID=dfo.dfo_id and dfo.dfo_mdfoID='$mdfoID' and pout.pout_compID='$premitcompID' and 
									// pout.pout_category IN ('deduct','admin','pass') and (pout.pout_periodPayroll BETWEEN '$firstDay' and '$lastDay')

					// $q_bcdoctoratecnt 	= "SELECT COUNT(*) FROM benefits_contributiondoctorate WHERE bcc_compID='$comp_id' and bcc_status='active'"; 
					// $r_bcdoctoratecnt 	= mysqli_query($conhris,$q_bcdoctoratecnt) or die(mysql_error());
					// $d_bcdoctoratecnt 	= mysqli_fetch_row($r_bcdoctoratecnt);
					// $bcdoctoratecount 	= $d_bcdoctoratecnt[0];

					if($pyloancounter == 0){
						$notation 	= strtoupper($comp_serial);
						$bgcolor 	= "primary";
					}else{
						$notation 	= '<span class="badge rounded-pill bg-success">'.$pyloancounter.'</span> Personnel';
						$bgcolor 	= "success";
					}

					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$comp_id.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($comp_name).'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">'.$notation.'</div>
	                            </div>';

		                        if($pyloancounter != 0){

		                        	// <div data-bs-toggle="tooltip" data-bs-placement="top" title="Employee Ledger">
			                        //     <a href="#" class="d-block text-body p-1 px-2" 
				                    //         id="print*+*+*'.
				                    //         $comp_id.'*+*+*'.
				                    //         $comp_name.'*+*+*'.
				                    //         $comp_status.'*+*+*'.
				                    //         $mdfoID.'*+*+*'.
				                    //         $pdYear.'*+*+*'.
				                    // 		   $pdMonth.'*+*+*'.
						            //         $dpyroll.'">
			                        //     	<i class="ri-printer-line text-info align-bottom me-1"></i>
			                        //     </a>
			                        // </div>
		                        	if($pycontritotal != 0){

		                        		echo '

			                           		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Remittance">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="total*+*+*'.
						                            $comp_id.'*+*+*'.
						                            $comp_name.'*+*+*'.
						                            $comp_status.'*+*+*'.
						                            $mdfoID.'*+*+*'.
						                            $pdYear.'*+*+*'.
						                            $pdMonth.'*+*+*'.
						                            $dpyroll.'">
						                            '.number_format($pycontritotal, 2).'
					                            </a>
					                        </div>

					                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="with Employer Ledger">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="print*+*+*'.
						                            $comp_id.'*+*+*'.
						                            $comp_name.'*+*+*'.
						                            $comp_status.'*+*+*'.
						                            $mdfoID.'*+*+*'.
						                            $pdYear.'*+*+*'.
						                            $pdMonth.'*+*+*'.
						                            $dpyroll.'">
					                            	<i class="ri-printer-line text-success align-bottom me-1"></i>
					                            </a>
					                        </div>
			                           	';

		                        	}else{
			                           	echo '
			                           		<div data-bs-toggle="tooltip" data-bs-placement="top" title="No Remittance">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="nocontri*+*+*'.
						                            $comp_id.'*+*+*'.
						                            $comp_name.'*+*+*'.
						                            $comp_status.'*+*+*'.
						                            $mdfoID.'*+*+*'.
						                            $pdYear.'*+*+*'.
						                            $pdMonth.'*+*+*'.
						                            $dpyroll.'">
					                            	<i class="ri-close-line text-danger align-bottom me-1"></i>
					                            </a>
					                        </div>
			                           	';

		                        	}
		                        }else{

		                        	echo '
		                           		<div data-bs-toggle="tooltip" data-bs-placement="top" title="No Remittance">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="nocontri*+*+*'.
					                            $comp_id.'*+*+*'.
					                            $comp_name.'*+*+*'.
					                            $comp_status.'*+*+*'.
					                            $mdfoID.'*+*+*'.
					                            $pdYear.'*+*+*'.
					                            $pdMonth.'*+*+*'.
					                            $dpyroll.'">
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
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                	<div class="text-center p-5">
				                            <div class="ri-search-eye-line text-primary display-5" role="status">
				                                <span class="visually-hidden disable-5">Loading...</span>
				                            </div>
				                            <div class="mt-2">
				                                <h5 class="mt-2" id="searchresultName">" Something went Wrong ! "</h5>
	                                        	<p class="text-muted mb-0">We did not find any <b class="text-dark">'.$idSearchCompany.'</b> in the List.</p>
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

        echo '#*#*#'.number_format($getTotal,2);

	}

	if($master_key === 'printremittance'){
		
		$_SESSION['printremittancecompID'] 		= $_POST["compID"];
		$_SESSION['printremittancecompName'] 	= $_POST["compName"];
		$_SESSION['printremittancecompStatus'] 	= $_POST["compStatus"];
		$_SESSION['printremittancecompgovID'] 	= $_POST["compgovID"];
		$_SESSION['printremittancecomppcYear'] 	= $_POST["comppcYear"];
		$_SESSION['printremittancecomppcMonth'] = $_POST["comppcMonth"];
		$_SESSION['printremittancecompdpyroll'] = $_POST["compdpyroll"];
		$_SESSION['headercompID'] 				= $_POST["compID"];
		echo "successprintremittance";

	}

	if($master_key === 'printremittanceall'){
		
		$_SESSION['printremittancecompID'] 		= $_SESSION["company_id"];
		$_SESSION['printremittancecompName'] 	= $_POST["compName"];
		$_SESSION['printremittancecompStatus'] 	= $_POST["compStatus"];
		$_SESSION['printremittancecompgovID'] 	= $_POST["compgovID"];
		$_SESSION['printremittancecomppcYear'] 	= $_POST["comppcYear"];
		$_SESSION['printremittancecomppcMonth'] = $_POST["comppcMonth"];
		$_SESSION['printremittancecompdpyroll'] = $_POST["compdpyroll"];
		$_SESSION['headercompID'] 				= $_SESSION["company_id"];
		echo "successprintremittanceall";

	}

	include("conn_close.php");
	
 ?>