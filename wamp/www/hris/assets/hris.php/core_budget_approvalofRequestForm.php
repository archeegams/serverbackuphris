<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$configCategory = $_SESSION['config_category'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$brfh_createdBy 	= $_SESSION['hris_EmpID'];
	$brfh_createdAt 	= date('Y/m/d H:i:s');
	$brfh_modifiedBy 	= $_SESSION['hris_EmpID'];
	$brfh_modifiedAt	= date('Y/m/d H:i:s');
	$bcurrentDate 		= date('Y-m-d');


	if($master_key === 'listofrequestformforapproval'){

		$counter 		= 0;
		$grandTotalRF 	= 0;
		$bmh_id 		= 0;
		$bmh_month 		= date('m');
		$bmh_year 		= date('Y');
		$bmh_compID 	= $_SESSION['company_id'];
		$bmh_branchID 	= $_SESSION['branch_id'];
		$bmh_depID 		= $_SESSION['hris_departmentID'];

		$getmonthYear 	= date('Y-m');
		$requestformcnt = 0;

		// SELECT DATE_FORMAT(your_date_column, '%W, %M %e, %Y') AS formatted_date FROM your_table;

		// $q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_compID='$bmh_compID' and bmh_branchID='$bmh_branchID' and 
		// 				bmh_depID='$bmh_depID' and bmh_month='$bmh_month' and bmh_year='$bmh_year'";
		// $r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		// $d_bmonthheader = mysqli_num_rows($r_bmonthheader);
		// if($d_bmonthheader > 0 ){
		// 	while($d_bmonthheader = mysqli_fetch_assoc($r_bmonthheader)) {
		// 		$bmh_id = $d_bmonthheader['bmh_id'];
		// 	}
		// }

		// $q_sbranch = "SELECT * FROM company WHERE comp_id='$compID' or comp_linkID='$compID'";

		// $q_sbranch = "SELECT * FROM budget_signatory WHERE comp_id='$compID' or comp_linkID='$compID'";
		// $r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
		// $d_sbranch = mysqli_num_rows($r_sbranch);
		// if($d_sbranch > 0 ){
		// 	while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {

		// 		$comp_id 	= $d_sbranch['comp_id'];
		// 		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_category IN ('branch') and 
		// 					branch_baID='1' and branch_status='active' order by branch_id asc";
		// 		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
		// 		$d_branch 	= mysqli_num_rows($r_branch);
		// 		if($d_branch > 0 ){
		// 			while($d_branch = mysqli_fetch_assoc($r_branch)) {
		// 				$get_branchid = $get_branchid.', '.$d_branch['branch_id'];
		// 	    	}
		// 		}
		// 	}
		// }
		// $get_branch 	= substr($get_branchid, 1);
		// $branchid_array = array_map('intval', explode(',', $get_branch));
		// $selected_id 	= implode("','", $branchid_array);
		
		echo '

			<div class="row row-cols-xl-5 row-cols-sm-2 row-cols-1">
		';

			// if($configCategory === "superadministrator"){

			// 	$q_notification = "SELECT * FROM notification_requestform WHERE DATE_FORMAT(brfn_createdAt,'%Y-%m')='$getmonthYear' and 
			// 					brfn_compID='$bmh_compID' and brfn_confirmBy='0' order by brfn_createdAt asc";

			// }else if($configCategory === "boardofdirector"){

			// 	$q_notification = "SELECT * FROM notification_requestform WHERE DATE_FORMAT(brfn_createdAt,'%Y-%m')='$getmonthYear' and 
			// 					brfn_compID='$bmh_compID' and brfn_confirmBy='0' and brfn_amount>'500' order by brfn_createdAt asc";

			// }else if($configCategory === "budgetandassethead"){

			// 	$q_notification = "SELECT * FROM notification_requestform WHERE DATE_FORMAT(brfn_createdAt,'%Y-%m')='$getmonthYear' and 
			// 					brfn_compID='$bmh_compID' and brfn_confirmBy='0' and brfn_amount<='500' order by brfn_createdAt asc";

			// }

			if($configCategory === "superadministrator"){
				$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID 
								and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' 
								order by brfn.brfn_createdAt asc";
			}else{

				$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID 
								and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' and 
								bsign.bsign_signEmpID='$hris_EmpID' order by brfn.brfn_createdAt asc";
			}

			$r_notification = mysqli_query($confinance,$q_notification) or die(mysql_error());
			$d_notification = mysqli_num_rows($r_notification);
			if($d_notification > 0 ){
				while($d_notification = mysqli_fetch_assoc($r_notification)) {

					$brfn_compID 		= $d_notification['brfn_compID'];
					$brfn_amount 		= round($d_notification['brfn_amount'],2);
					$bsign_minamount 	= round($d_notification['bsign_minamount'],2);

					if($configCategory === "superadministrator"){
						$bsign_minamount = 0;
					}

					if($brfn_amount >= $bsign_minamount){

						$requestformcnt = $requestformcnt + 1;
						$brfn_brfhID 	= $d_notification['brfn_brfhID'];
						$requestFID = str_pad($d_notification['brfn_brfhID'], 8, '0', STR_PAD_LEFT);
						// and brfh_status='publish' 
						$q_rfheader = "SELECT * FROM budget_rfheader WHERE brfh_id='$brfn_brfhID' order by brfh_modifiedAt asc";
						$r_rfheader = mysqli_query($confinance,$q_rfheader) or die(mysql_error());
						$d_rfheader = mysqli_num_rows($r_rfheader);
						if($d_rfheader > 0 ){
							while($d_rfheader = mysqli_fetch_assoc($r_rfheader)) {

								$counter 		= $counter + 1;
								$brfh_id 		= $d_rfheader['brfh_id'];
								$brfh_serial 	= $d_rfheader['brfh_serial'];
								$brfh_bmaID 	= $d_rfheader['brfh_bmaID'];
								$brfh_purpose 	= htmlspecialchars_decode($d_rfheader['brfh_purpose'], ENT_QUOTES);
								$brfh_mbyID 	= $d_rfheader['brfh_mbyID'];
								$brfh_supplier 	= htmlspecialchars_decode($d_rfheader['brfh_supplier'], ENT_QUOTES);
								$brfh_supplieraddress 	= htmlspecialchars_decode($d_rfheader['brfh_supplieraddress'], ENT_QUOTES);
								$brfh_status 	= $d_rfheader['brfh_status'];
								$brfhmodifiedBy = $d_rfheader['brfh_modifiedBy'];
								$employeeName 	= "Admin";
								$brfh_appointment = date('d M, Y', strtotime($d_rfheader['brfh_appointment']));
								$brfh_modifiedAt = date('M d, Y h:iA', strtotime($d_rfheader['brfh_modifiedAt']));
								$imagesource 	= "../assets/images/hris.icon/budget.png";

								$q_bhallocation = "SELECT * FROM budget_monthallocation WHERE bma_id='$brfh_bmaID'";
								$r_bhallocation = mysqli_query($confinance,$q_bhallocation) or die(mysql_error());
								$d_bhallocation = mysqli_num_rows($r_bhallocation);
								if($d_bhallocation > 0 ){
									while($d_bhallocation = mysqli_fetch_assoc($r_bhallocation)) {
										$bma_description 	= htmlspecialchars_decode($d_bhallocation['bma_description'], ENT_QUOTES);
									}
								}else{
									$bma_description 	= "Unknown";
								}

								$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$brfhmodifiedBy'";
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

										$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
										if (@getimagesize($src)) {
											$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
										}else{
											$imagesource = "../../motormate_hrms/dist/img/temp.png";
										}

									}
								}

								$q_budgetpayment = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$brfh_mbyID'";
								$r_budgetpayment = mysqli_query($confinance,$q_budgetpayment) or die(mysql_error());
								$d_budgetpayment = mysqli_num_rows($r_budgetpayment);
								if($d_budgetpayment > 0 ){
									while($d_budgetpayment = mysqli_fetch_assoc($r_budgetpayment)) {
										$mby_particular = strtoupper($d_budgetpayment['mby_particular']);
							    	}
								}else{
									$mby_particular = "ERROR";
								}

								$q_brfitemall 	= "SELECT SUM(brfi_quantity*brfi_unitprice) FROM budget_rfitem WHERE brfi_brfhID='$brfh_id'"; 
								$r_brfitemall 	= mysqli_query($confinance,$q_brfitemall) or die(mysql_error());
								$d_brfitemall 	= mysqli_fetch_row($r_brfitemall);

								$requestnumber 	= str_pad($brfh_id, 11, '0', STR_PAD_LEFT);
								$totalRequest 	= $d_brfitemall[0];

								$textcolor 		= "primary";
								$grandTotalRF 	= $grandTotalRF + $totalRequest;

								echo '

									<div class="col">
			                            <div class="card overflow-hidden">
			                                <div class="card-body">
			                                    <div class="d-flex mb-2 align-items-center">
			                                        <div class="flex-grow-1">
			                                            <span class="badge bg-primary-subtle text-dark">'.$mby_particular.', RF#'.$requestnumber.'</span>
			                                        </div>
			                                        <div class="flex-shrink-0">
			                                            <button type="button" class="btn btn-subtle-warning custom-toggle active btn-icon btn-sm" data-bs-toggle="button">
			                                                <span class="icon-on"><i class="bi bi-star"></i></span>
			                                                <span class="icon-off"><i class="bi bi-star-fill"></i></span>
			                                            </button>
			                                        </div>
			                                    </div>
			                                    <p class="text-muted mb-0">Supplier : <b class="text-dark">'.strtoupper($brfh_supplier).'</b></p>';

			                                    if(strlen($brfh_purpose) > 25){
			                                    	echo '<p class="text-muted">Purpose : <b class="text-dark">'.substr($brfh_purpose, 0,25).'...</b></p>';
			                                    }else{
			                                    	echo '<p class="text-muted">Purpose : <b class="text-dark">'.$brfh_purpose.'</b></p>';
			                                    }
			                                    
			                                echo '
			                                    <div class="hstack gap-3 flex-wrap">
	                                                <div class="text-muted">pub : <span class="text-body fw-medium">'.strtoupper($brfh_modifiedAt).'</span></div>
	                                                <div class="text-muted"><b class="text-body fw-medium">3.7 days</b></div>
	                                            </div>
			                                </div>
			                                <div class="card-body border-top hstack align-items-center gap-2">
			                                    <div class="d-flex align-items-center gap-2 flex-grow-1 position-relative">
			                                        <div class="flex-shrink-0">
			                                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle">
			                                        </div>
			                                        <h6 class="flex-grow-1 mb-0">'.$employeeName.'</h6>
			                                    </div>
			                                    <div class="dropdown flex-shrink-0">
						                            <button type="button" class="btn btn-primary btn-label right rounded-pill" data-bs-toggle="tooltip" data-bs-placement="top" title="Request Form Approval"
						                            	id="rfapproval*+*+*'.
						                            	$brfh_id.'*+*+*'.
						                            	$brfh_bmaID.'*+*+*'.
						                            	$brfh_purpose.'*+*+*'.
						                            	$brfh_supplier.'*+*+*'.
						                            	$brfh_supplieraddress.'*+*+*'.
						                            	$employeeName.'*+*+*'.
						                            	$mby_particular.'*+*+*'.
						                            	$requestFID.'*+*+*'.
						                            	$brfh_appointment.'*+*+*'.
						                            	strtoupper($brfh_modifiedAt).'*+*+*'.
						                            	$bma_description.'">
						                            	<i class="ri-chat-smile-2-line label-icon align-middle rounded-pill"></i> for Approval
						                            </button>

			                                    </div>
			                                </div>
			                            </div>
			                        </div>

								';

								// echo '

								// 	<li class="list-group-item border-top border-dashed">

								// 		<div>
				                //             <div class="d-flex align-items-start">
				                //                 <div class="flex-grow-1">
				                //                     <div class="badge bg-'.$textcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mby_particular.', RF#'.$requestnumber.'</div>
				                //                 </div>
				                //                 <div class="flex-shrink-0">
				                //                     <p class="text-secondary fs-sm">Total : '.number_format($totalRequest,2).'</p>
				                //                 </div>
				                //             </div>

				                //             <div class="d-flex align-items-center">
					            //                 <div class="chat-user-img flex-shrink-0 me-2">
					            //                     <div class="avatar-xs">
								// 			            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
								// 			                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
								// 			            </div>
					            //                     </div>
					            //                 </div>
					            //                 <div class="flex-grow-1 overflow-hidden">
					            //                     <p class="text-muted mb-0">Supplier : <b class="text-dark"></b></p>
					            //                     <p class="text-muted mb-0"></p>
					            //                 </div>
					            //                 <div class="flex-shrink-0">
				                //                     <div class="hstack gap-3">
				                //                         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request Form Approval">
								//                             <button type="button" class="btn btn-primary btn-label right rounded-pill" 
							    //                             	id="rfapproval*+*+*'.
							    //                             	$brfh_id.'*+*+*'.
							    //                             	$brfh_bmaID.'*+*+*'.
							    //                             	$brfh_purpose.'*+*+*'.
							    //                             	$brfh_supplier.'*+*+*'.
							    //                             	$brfh_supplieraddress.'*+*+*'.
							    //                             	$employeeName.'*+*+*'.
							    //                             	$mby_particular.'*+*+*'.
							    //                             	$requestFID.'*+*+*'.
							    //                             	$brfh_appointment.'*+*+*'.
							    //                             	strtoupper($brfh_modifiedAt).'*+*+*'.
							    //                             	$bma_description.'">
							    //                             	<i class="ri-chat-smile-2-line label-icon align-middle rounded-pill"></i> for Approval
							    //                             </button>
								//                         </div>
				                //                     </div>
				                //                 </div>
				                //             </div>
				                //         </div>
				                //     </li>

								// ';


							}

						}

					}

				}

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

				$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID and 
								bsign.bsign_compID IN ('$selected_id') and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and 
								bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' order by brfn.brfn_createdAt asc";
				$r_notification = mysqli_query($confinance,$q_notification) or die(mysql_error());
				$d_notification = mysqli_num_rows($r_notification);
				if($d_notification > 0 ){
					while($d_notification = mysqli_fetch_assoc($r_notification)) {

						$brfn_compID 		= $d_notification['brfn_compID'];
						$brfn_amount 		= round($d_notification['brfn_amount'],2);
						$bsign_minamount 	= round($d_notification['bsign_minamount'],2);

						if($brfn_amount < $bsign_minamount){

							$requestformcnt = $requestformcnt + 1;
							$brfn_brfhID 	= $d_notification['brfn_brfhID'];
							$requestFID = str_pad($d_notification['brfn_brfhID'], 8, '0', STR_PAD_LEFT);
							// and brfh_status='publish' 
							$q_rfheader = "SELECT * FROM budget_rfheader WHERE brfh_id='$brfn_brfhID' order by brfh_modifiedAt asc";
							$r_rfheader = mysqli_query($confinance,$q_rfheader) or die(mysql_error());
							$d_rfheader = mysqli_num_rows($r_rfheader);
							if($d_rfheader > 0 ){
								while($d_rfheader = mysqli_fetch_assoc($r_rfheader)) {

									$counter 		= $counter + 1;
									$brfh_id 		= $d_rfheader['brfh_id'];
									$brfh_serial 	= $d_rfheader['brfh_serial'];
									$brfh_bmaID 	= $d_rfheader['brfh_bmaID'];
									$brfh_purpose 	= htmlspecialchars_decode($d_rfheader['brfh_purpose'], ENT_QUOTES);
									$brfh_mbyID 	= $d_rfheader['brfh_mbyID'];
									$brfh_supplier 	= htmlspecialchars_decode($d_rfheader['brfh_supplier'], ENT_QUOTES);
									$brfh_supplieraddress 	= htmlspecialchars_decode($d_rfheader['brfh_supplieraddress'], ENT_QUOTES);
									$brfh_status 	= $d_rfheader['brfh_status'];
									$brfhmodifiedBy = $d_rfheader['brfh_modifiedBy'];
									$employeeName 	= "Admin";
									$brfh_appointment = date('d M, Y', strtotime($d_rfheader['brfh_appointment']));
									$brfh_modifiedAt = date('M d, Y h:iA', strtotime($d_rfheader['brfh_modifiedAt']));
									$imagesource 	= "../assets/images/hris.icon/budget.png";

									$q_bhallocation = "SELECT * FROM budget_monthallocation WHERE bma_id='$brfh_bmaID'";
									$r_bhallocation = mysqli_query($confinance,$q_bhallocation) or die(mysql_error());
									$d_bhallocation = mysqli_num_rows($r_bhallocation);
									if($d_bhallocation > 0 ){
										while($d_bhallocation = mysqli_fetch_assoc($r_bhallocation)) {
											$bma_description 	= htmlspecialchars_decode($d_bhallocation['bma_description'], ENT_QUOTES);
										}
									}else{
										$bma_description 	= "Unknown";
									}

									$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$brfhmodifiedBy'";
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

											$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
											if (@getimagesize($src)) {
												$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
											}else{
												$imagesource = "../../motormate_hrms/dist/img/temp.png";
											}

										}
									}

									$q_budgetpayment = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$brfh_mbyID'";
									$r_budgetpayment = mysqli_query($confinance,$q_budgetpayment) or die(mysql_error());
									$d_budgetpayment = mysqli_num_rows($r_budgetpayment);
									if($d_budgetpayment > 0 ){
										while($d_budgetpayment = mysqli_fetch_assoc($r_budgetpayment)) {
											$mby_particular = strtoupper($d_budgetpayment['mby_particular']);
								    	}
									}else{
										$mby_particular = "ERROR";
									}

									$q_brfitemall 	= "SELECT SUM(brfi_quantity*brfi_unitprice) FROM budget_rfitem WHERE brfi_brfhID='$brfh_id'"; 
									$r_brfitemall 	= mysqli_query($confinance,$q_brfitemall) or die(mysql_error());
									$d_brfitemall 	= mysqli_fetch_row($r_brfitemall);

									$requestnumber 	= str_pad($brfh_id, 11, '0', STR_PAD_LEFT);
									$totalRequest 	= $d_brfitemall[0];

									$textcolor 		= "primary";
									$grandTotalRF 	= $grandTotalRF + $totalRequest;

									echo '

										<div class="col">
				                            <div class="card overflow-hidden">
				                                <div class="card-body">
				                                    <div class="d-flex mb-2 align-items-center">
				                                        <div class="flex-grow-1">
				                                            <span class="badge bg-primary-subtle text-dark">'.$mby_particular.', RF#'.$requestnumber.'</span>
				                                        </div>
				                                        <div class="flex-shrink-0">
				                                            <button type="button" class="btn btn-subtle-warning custom-toggle active btn-icon btn-sm" data-bs-toggle="button">
				                                                <span class="icon-on"><i class="bi bi-star"></i></span>
				                                                <span class="icon-off"><i class="bi bi-star-fill"></i></span>
				                                            </button>
				                                        </div>
				                                    </div>
				                                    <p class="text-muted mb-0">Supplier : <b class="text-dark">'.strtoupper($brfh_supplier).'</b></p>';

				                                    if(strlen($brfh_purpose) > 25){
				                                    	echo '<p class="text-muted">Purpose : <b class="text-dark">'.substr($brfh_purpose, 0,25).'...</b></p>';
				                                    }else{
				                                    	echo '<p class="text-muted">Purpose : <b class="text-dark">'.$brfh_purpose.'</b></p>';
				                                    }
				                                    
				                                echo '
				                                    <div class="hstack gap-3 flex-wrap">
		                                                <div class="text-muted">pub : <span class="text-body fw-medium">'.strtoupper($brfh_modifiedAt).'</span></div>
		                                                <div class="text-muted"><b class="text-body fw-medium">3.7 days</b></div>
		                                            </div>
				                                </div>
				                                <div class="card-body border-top hstack align-items-center gap-2">
				                                    <div class="d-flex align-items-center gap-2 flex-grow-1 position-relative">
				                                        <div class="flex-shrink-0">
				                                            <img src="'.$imagesource.'" alt="" class="avatar-xs rounded-circle">
				                                        </div>
				                                        <h6 class="flex-grow-1 mb-0">'.$employeeName.'</h6>
				                                    </div>
				                                    <div class="dropdown flex-shrink-0">
							                            <button type="button" class="btn btn-primary btn-label right rounded-pill" data-bs-toggle="tooltip" data-bs-placement="top" title="Request Form Approval"
							                            	id="rfapproval*+*+*'.
							                            	$brfh_id.'*+*+*'.
							                            	$brfh_bmaID.'*+*+*'.
							                            	$brfh_purpose.'*+*+*'.
							                            	$brfh_supplier.'*+*+*'.
							                            	$brfh_supplieraddress.'*+*+*'.
							                            	$employeeName.'*+*+*'.
							                            	$mby_particular.'*+*+*'.
							                            	$requestFID.'*+*+*'.
							                            	$brfh_appointment.'*+*+*'.
							                            	strtoupper($brfh_modifiedAt).'*+*+*'.
							                            	$bma_description.'">
							                            	<i class="ri-chat-smile-2-line label-icon align-middle rounded-pill"></i> for Approval
							                            </button>

				                                    </div>
				                                </div>
				                            </div>
				                        </div>

									';

									// echo '

									// 	<li class="list-group-item border-top border-dashed">

									// 		<div>
					                //             <div class="d-flex align-items-start">
					                //                 <div class="flex-grow-1">
					                //                     <div class="badge bg-'.$textcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mby_particular.', RF#'.$requestnumber.'</div>
					                //                 </div>
					                //                 <div class="flex-shrink-0">
					                //                     <p class="text-secondary fs-sm">Total : '.number_format($totalRequest,2).'</p>
					                //                 </div>
					                //             </div>

					                //             <div class="d-flex align-items-center">
						            //                 <div class="chat-user-img flex-shrink-0 me-2">
						            //                     <div class="avatar-xs">
									// 			            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
									// 			                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
									// 			            </div>
						            //                     </div>
						            //                 </div>
						            //                 <div class="flex-grow-1 overflow-hidden">
						            //                     <p class="text-muted mb-0">Supplier : <b class="text-dark">'.strtoupper($brfh_supplier).'</b></p>
						            //                     <p class="text-muted mb-0">Purpose : <b class="text-dark">'.$brfh_purpose.'</b></p>
						            //                 </div>
						            //                 <div class="flex-shrink-0">
					                //                     <div class="hstack gap-3">
					                //                         <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request Form Approval">
									//                             <button type="button" class="btn btn-primary btn-label right rounded-pill" 
								    //                             	id="rfapproval*+*+*'.
								    //                             	$brfh_id.'*+*+*'.
								    //                             	$brfh_bmaID.'*+*+*'.
								    //                             	$brfh_purpose.'*+*+*'.
								    //                             	$brfh_supplier.'*+*+*'.
								    //                             	$brfh_supplieraddress.'*+*+*'.
								    //                             	$employeeName.'*+*+*'.
								    //                             	$mby_particular.'*+*+*'.
								    //                             	$requestFID.'*+*+*'.
								    //                             	$brfh_appointment.'*+*+*'.
								    //                             	strtoupper($brfh_modifiedAt).'*+*+*'.
								    //                             	$bma_description.'">
								    //                             	<i class="ri-chat-smile-2-line label-icon align-middle rounded-pill"></i> for Approval
								    //                             </button>
									//                         </div>
					                //                     </div>
					                //                 </div>
					                //             </div>
					                //         </div>
					                //     </li>

									// ';


								}

							}

						}

					}

				}



			}

		
        echo '
        	</div>
        ';


        if($requestformcnt == 0){

			echo '
				<div class="col-lg-12">
                    <div class="card overflow-hidden">
                        <div class="card-body text-center p-5">
                            <div class="spinner-border text-success" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <div class="mt-4">
                                <h5 class="mt-2">" Yehey, No RF Found "</h5>
                                <p class="text-muted mb-0">We did not find any <b class="text-dark">Approval Request Form</b> in the List.</p>
                            </div>
                        </div>
                    </div>
                </div>

			';

		}

        echo '*#*#*'.number_format($grandTotalRF,2);
        echo '*#*#*'.$requestformcnt;

	}


	// if($master_key === 'listofrequestformforapproval'){

	// 	$counter 		= 0;
	// 	$grandTotalRF 	= 0;
	// 	$bmh_id 		= 0;
	// 	$bmh_month 		= date('m');
	// 	$bmh_year 		= date('Y');
	// 	$bmh_compID 	= $_SESSION['company_id'];
	// 	$bmh_branchID 	= $_SESSION['branch_id'];
	// 	$bmh_depID 		= $_SESSION['hris_departmentID'];

	// 	$getmonthYear 	= date('Y-m');
	// 	$requestformcnt = 0;

	// 	// SELECT DATE_FORMAT(your_date_column, '%W, %M %e, %Y') AS formatted_date FROM your_table;

	// 	// $q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_compID='$bmh_compID' and bmh_branchID='$bmh_branchID' and 
	// 	// 				bmh_depID='$bmh_depID' and bmh_month='$bmh_month' and bmh_year='$bmh_year'";
	// 	// $r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
	// 	// $d_bmonthheader = mysqli_num_rows($r_bmonthheader);
	// 	// if($d_bmonthheader > 0 ){
	// 	// 	while($d_bmonthheader = mysqli_fetch_assoc($r_bmonthheader)) {
	// 	// 		$bmh_id = $d_bmonthheader['bmh_id'];
	// 	// 	}
	// 	// }

	// 	// $q_sbranch = "SELECT * FROM company WHERE comp_id='$compID' or comp_linkID='$compID'";

	// 	// $q_sbranch = "SELECT * FROM budget_signatory WHERE comp_id='$compID' or comp_linkID='$compID'";
	// 	// $r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
	// 	// $d_sbranch = mysqli_num_rows($r_sbranch);
	// 	// if($d_sbranch > 0 ){
	// 	// 	while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {

	// 	// 		$comp_id 	= $d_sbranch['comp_id'];
	// 	// 		$q_branch 	= "SELECT * FROM branch WHERE comp_id='$comp_id' and branch_category IN ('branch') and 
	// 	// 					branch_baID='1' and branch_status='active' order by branch_id asc";
	// 	// 		$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
	// 	// 		$d_branch 	= mysqli_num_rows($r_branch);
	// 	// 		if($d_branch > 0 ){
	// 	// 			while($d_branch = mysqli_fetch_assoc($r_branch)) {
	// 	// 				$get_branchid = $get_branchid.', '.$d_branch['branch_id'];
	// 	// 	    	}
	// 	// 		}
	// 	// 	}
	// 	// }
	// 	// $get_branch 	= substr($get_branchid, 1);
	// 	// $branchid_array = array_map('intval', explode(',', $get_branch));
	// 	// $selected_id 	= implode("','", $branchid_array);
		
	// 	echo '
	// 		<div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 500px;">
	// 			<ul class="list-group list-group-flush">
	// 	';

	// 		// if($configCategory === "superadministrator"){

	// 		// 	$q_notification = "SELECT * FROM notification_requestform WHERE DATE_FORMAT(brfn_createdAt,'%Y-%m')='$getmonthYear' and 
	// 		// 					brfn_compID='$bmh_compID' and brfn_confirmBy='0' order by brfn_createdAt asc";

	// 		// }else if($configCategory === "boardofdirector"){

	// 		// 	$q_notification = "SELECT * FROM notification_requestform WHERE DATE_FORMAT(brfn_createdAt,'%Y-%m')='$getmonthYear' and 
	// 		// 					brfn_compID='$bmh_compID' and brfn_confirmBy='0' and brfn_amount>'500' order by brfn_createdAt asc";

	// 		// }else if($configCategory === "budgetandassethead"){

	// 		// 	$q_notification = "SELECT * FROM notification_requestform WHERE DATE_FORMAT(brfn_createdAt,'%Y-%m')='$getmonthYear' and 
	// 		// 					brfn_compID='$bmh_compID' and brfn_confirmBy='0' and brfn_amount<='500' order by brfn_createdAt asc";

	// 		// }

	// 		if($configCategory === "superadministrator"){
	// 			$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID 
	// 							and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' 
	// 							order by brfn.brfn_createdAt asc";
	// 		}else{

	// 			$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID 
	// 							and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' and 
	// 							bsign.bsign_signEmpID='$hris_EmpID' order by brfn.brfn_createdAt asc";
	// 		}

	// 		$r_notification = mysqli_query($confinance,$q_notification) or die(mysql_error());
	// 		$d_notification = mysqli_num_rows($r_notification);
	// 		if($d_notification > 0 ){
	// 			while($d_notification = mysqli_fetch_assoc($r_notification)) {

	// 				$brfn_compID 		= $d_notification['brfn_compID'];
	// 				$brfn_amount 		= round($d_notification['brfn_amount'],2);
	// 				$bsign_minamount 	= round($d_notification['bsign_minamount'],2);

	// 				if($configCategory === "superadministrator"){
	// 					$bsign_minamount = 0;
	// 				}

	// 				if($brfn_amount >= $bsign_minamount){

	// 					$requestformcnt = $requestformcnt + 1;
	// 					$brfn_brfhID 	= $d_notification['brfn_brfhID'];
	// 					$requestFID = str_pad($d_notification['brfn_brfhID'], 8, '0', STR_PAD_LEFT);
	// 					// and brfh_status='publish' 
	// 					$q_rfheader = "SELECT * FROM budget_rfheader WHERE brfh_id='$brfn_brfhID' order by brfh_modifiedAt asc";
	// 					$r_rfheader = mysqli_query($confinance,$q_rfheader) or die(mysql_error());
	// 					$d_rfheader = mysqli_num_rows($r_rfheader);
	// 					if($d_rfheader > 0 ){
	// 						while($d_rfheader = mysqli_fetch_assoc($r_rfheader)) {

	// 							$counter 		= $counter + 1;
	// 							$brfh_id 		= $d_rfheader['brfh_id'];
	// 							$brfh_serial 	= $d_rfheader['brfh_serial'];
	// 							$brfh_bmaID 	= $d_rfheader['brfh_bmaID'];
	// 							$brfh_purpose 	= htmlspecialchars_decode($d_rfheader['brfh_purpose'], ENT_QUOTES);
	// 							$brfh_mbyID 	= $d_rfheader['brfh_mbyID'];
	// 							$brfh_supplier 	= htmlspecialchars_decode($d_rfheader['brfh_supplier'], ENT_QUOTES);
	// 							$brfh_supplieraddress 	= htmlspecialchars_decode($d_rfheader['brfh_supplieraddress'], ENT_QUOTES);
	// 							$brfh_status 	= $d_rfheader['brfh_status'];
	// 							$brfhmodifiedBy = $d_rfheader['brfh_modifiedBy'];
	// 							$employeeName 	= "Admin";
	// 							$brfh_appointment = date('d M, Y', strtotime($d_rfheader['brfh_appointment']));
	// 							$brfh_modifiedAt = date('M d, Y h:iA', strtotime($d_rfheader['brfh_modifiedAt']));
	// 							$imagesource 	= "../assets/images/hris.icon/budget.png";

	// 							$q_bhallocation = "SELECT * FROM budget_monthallocation WHERE bma_id='$brfh_bmaID'";
	// 							$r_bhallocation = mysqli_query($confinance,$q_bhallocation) or die(mysql_error());
	// 							$d_bhallocation = mysqli_num_rows($r_bhallocation);
	// 							if($d_bhallocation > 0 ){
	// 								while($d_bhallocation = mysqli_fetch_assoc($r_bhallocation)) {
	// 									$bma_description 	= htmlspecialchars_decode($d_bhallocation['bma_description'], ENT_QUOTES);
	// 								}
	// 							}else{
	// 								$bma_description 	= "Unknown";
	// 							}

	// 							$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$brfhmodifiedBy'";
	// 							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
	// 							$d_employee = mysqli_num_rows($r_employee);
	// 							if($d_employee > 0 ){
	// 								while($d_employee = mysqli_fetch_assoc($r_employee)) {

	// 									if($d_employee['MName'] === ""){
	// 										$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
	// 									}else{
	// 										$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
	// 									}
	// 									$employeeName 	= str_replace("-", " - ", $employeeName);
	// 								    $employeeName 	= ucwords(strtolower($employeeName));
	// 								    $employeeName 	= str_replace(" - ", "-", $employeeName);

	// 									if($d_employee['CallSign'] === '*'){
	// 										$CallSign 	= '';
	// 									}else{
	// 										$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
	// 									}

	// 									$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
	// 									if (@getimagesize($src)) {
	// 										$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
	// 									}else{
	// 										$imagesource = "../../motormate_hrms/dist/img/temp.png";
	// 									}

	// 								}
	// 							}

	// 							$q_budgetpayment = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$brfh_mbyID'";
	// 							$r_budgetpayment = mysqli_query($confinance,$q_budgetpayment) or die(mysql_error());
	// 							$d_budgetpayment = mysqli_num_rows($r_budgetpayment);
	// 							if($d_budgetpayment > 0 ){
	// 								while($d_budgetpayment = mysqli_fetch_assoc($r_budgetpayment)) {
	// 									$mby_particular = strtoupper($d_budgetpayment['mby_particular']);
	// 						    	}
	// 							}else{
	// 								$mby_particular = "ERROR";
	// 							}

	// 							$q_brfitemall 	= "SELECT SUM(brfi_quantity*brfi_unitprice) FROM budget_rfitem WHERE brfi_brfhID='$brfh_id'"; 
	// 							$r_brfitemall 	= mysqli_query($confinance,$q_brfitemall) or die(mysql_error());
	// 							$d_brfitemall 	= mysqli_fetch_row($r_brfitemall);

	// 							$requestnumber 	= str_pad($brfh_id, 11, '0', STR_PAD_LEFT);
	// 							$totalRequest 	= $d_brfitemall[0];

	// 							$textcolor 		= "primary";
	// 							$grandTotalRF 	= $grandTotalRF + $totalRequest;


	// 							echo '

	// 								<li class="list-group-item border-top border-dashed">

	// 									<div>
	// 			                            <div class="d-flex align-items-start">
	// 			                                <div class="flex-grow-1">
	// 			                                    <div class="badge bg-'.$textcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mby_particular.', RF#'.$requestnumber.'</div>
	// 			                                </div>
	// 			                                <div class="flex-shrink-0">
	// 			                                    <p class="text-secondary fs-sm">Total : '.number_format($totalRequest,2).'</p>
	// 			                                </div>
	// 			                            </div>

	// 			                            <div class="d-flex align-items-center">
	// 				                            <div class="chat-user-img flex-shrink-0 me-2">
	// 				                                <div class="avatar-xs">
	// 										            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
	// 										                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
	// 										            </div>
	// 				                                </div>
	// 				                            </div>
	// 				                            <div class="flex-grow-1 overflow-hidden">
	// 				                                <p class="text-muted mb-0">Supplier : <b class="text-dark">'.strtoupper($brfh_supplier).'</b></p>
	// 				                                <p class="text-muted mb-0">Purpose : <b class="text-dark">'.$brfh_purpose.'</b></p>
	// 				                            </div>
	// 				                            <div class="flex-shrink-0">
	// 			                                    <div class="hstack gap-3">
	// 			                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request Form Approval">
	// 							                            <button type="button" class="btn btn-primary btn-label right rounded-pill" 
	// 						                                	id="rfapproval*+*+*'.
	// 						                                	$brfh_id.'*+*+*'.
	// 						                                	$brfh_bmaID.'*+*+*'.
	// 						                                	$brfh_purpose.'*+*+*'.
	// 						                                	$brfh_supplier.'*+*+*'.
	// 						                                	$brfh_supplieraddress.'*+*+*'.
	// 						                                	$employeeName.'*+*+*'.
	// 						                                	$mby_particular.'*+*+*'.
	// 						                                	$requestFID.'*+*+*'.
	// 						                                	$brfh_appointment.'*+*+*'.
	// 						                                	strtoupper($brfh_modifiedAt).'*+*+*'.
	// 						                                	$bma_description.'">
	// 						                                	<i class="ri-chat-smile-2-line label-icon align-middle rounded-pill"></i> for Approval
	// 						                                </button>
	// 							                        </div>
	// 			                                    </div>
	// 			                                </div>
	// 			                            </div>
	// 			                        </div>
	// 			                    </li>

	// 							';


	// 						}

	// 					}

	// 				}

	// 			}

	// 		}else{

	// 			$get_branchid = '';
	// 			$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
	// 			$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
	// 			$d_sbranch = mysqli_num_rows($r_sbranch);
	// 			if($d_sbranch > 0 ){
	// 				while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
	// 					$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
	// 				}
	// 			}
	// 			$get_branch 	= substr($get_branchid, 1);
	// 			$branchid_array = array_map('intval', explode(',', $get_branch));
	// 			$selected_id 	= implode("','", $branchid_array);

	// 			$q_notification = "SELECT * FROM notification_requestform as brfn, budget_signatory as bsign WHERE brfn.brfn_compID=bsign.bsign_compID and 
	// 							bsign.bsign_compID IN ('$selected_id') and DATE_FORMAT(brfn.brfn_createdAt,'%Y-%m')='$getmonthYear' and 
	// 							bsign.bsign_signEmpID and brfn.brfn_confirmBy='0' order by brfn.brfn_createdAt asc";
	// 			$r_notification = mysqli_query($confinance,$q_notification) or die(mysql_error());
	// 			$d_notification = mysqli_num_rows($r_notification);
	// 			if($d_notification > 0 ){
	// 				while($d_notification = mysqli_fetch_assoc($r_notification)) {

	// 					$brfn_compID 		= $d_notification['brfn_compID'];
	// 					$brfn_amount 		= round($d_notification['brfn_amount'],2);
	// 					$bsign_minamount 	= round($d_notification['bsign_minamount'],2);

	// 					if($brfn_amount < $bsign_minamount){

	// 						$requestformcnt = $requestformcnt + 1;
	// 						$brfn_brfhID 	= $d_notification['brfn_brfhID'];
	// 						$requestFID = str_pad($d_notification['brfn_brfhID'], 8, '0', STR_PAD_LEFT);
	// 						// and brfh_status='publish' 
	// 						$q_rfheader = "SELECT * FROM budget_rfheader WHERE brfh_id='$brfn_brfhID' order by brfh_modifiedAt asc";
	// 						$r_rfheader = mysqli_query($confinance,$q_rfheader) or die(mysql_error());
	// 						$d_rfheader = mysqli_num_rows($r_rfheader);
	// 						if($d_rfheader > 0 ){
	// 							while($d_rfheader = mysqli_fetch_assoc($r_rfheader)) {

	// 								$counter 		= $counter + 1;
	// 								$brfh_id 		= $d_rfheader['brfh_id'];
	// 								$brfh_serial 	= $d_rfheader['brfh_serial'];
	// 								$brfh_bmaID 	= $d_rfheader['brfh_bmaID'];
	// 								$brfh_purpose 	= htmlspecialchars_decode($d_rfheader['brfh_purpose'], ENT_QUOTES);
	// 								$brfh_mbyID 	= $d_rfheader['brfh_mbyID'];
	// 								$brfh_supplier 	= htmlspecialchars_decode($d_rfheader['brfh_supplier'], ENT_QUOTES);
	// 								$brfh_supplieraddress 	= htmlspecialchars_decode($d_rfheader['brfh_supplieraddress'], ENT_QUOTES);
	// 								$brfh_status 	= $d_rfheader['brfh_status'];
	// 								$brfhmodifiedBy = $d_rfheader['brfh_modifiedBy'];
	// 								$employeeName 	= "Admin";
	// 								$brfh_appointment = date('d M, Y', strtotime($d_rfheader['brfh_appointment']));
	// 								$brfh_modifiedAt = date('M d, Y h:iA', strtotime($d_rfheader['brfh_modifiedAt']));
	// 								$imagesource 	= "../assets/images/hris.icon/budget.png";

	// 								$q_bhallocation = "SELECT * FROM budget_monthallocation WHERE bma_id='$brfh_bmaID'";
	// 								$r_bhallocation = mysqli_query($confinance,$q_bhallocation) or die(mysql_error());
	// 								$d_bhallocation = mysqli_num_rows($r_bhallocation);
	// 								if($d_bhallocation > 0 ){
	// 									while($d_bhallocation = mysqli_fetch_assoc($r_bhallocation)) {
	// 										$bma_description 	= htmlspecialchars_decode($d_bhallocation['bma_description'], ENT_QUOTES);
	// 									}
	// 								}else{
	// 									$bma_description 	= "Unknown";
	// 								}

	// 								$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$brfhmodifiedBy'";
	// 								$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
	// 								$d_employee = mysqli_num_rows($r_employee);
	// 								if($d_employee > 0 ){
	// 									while($d_employee = mysqli_fetch_assoc($r_employee)) {

	// 										if($d_employee['MName'] === ""){
	// 											$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
	// 										}else{
	// 											$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
	// 										}
	// 										$employeeName 	= str_replace("-", " - ", $employeeName);
	// 									    $employeeName 	= ucwords(strtolower($employeeName));
	// 									    $employeeName 	= str_replace(" - ", "-", $employeeName);

	// 										if($d_employee['CallSign'] === '*'){
	// 											$CallSign 	= '';
	// 										}else{
	// 											$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
	// 										}

	// 										$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
	// 										if (@getimagesize($src)) {
	// 											$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
	// 										}else{
	// 											$imagesource = "../../motormate_hrms/dist/img/temp.png";
	// 										}

	// 									}
	// 								}

	// 								$q_budgetpayment = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$brfh_mbyID'";
	// 								$r_budgetpayment = mysqli_query($confinance,$q_budgetpayment) or die(mysql_error());
	// 								$d_budgetpayment = mysqli_num_rows($r_budgetpayment);
	// 								if($d_budgetpayment > 0 ){
	// 									while($d_budgetpayment = mysqli_fetch_assoc($r_budgetpayment)) {
	// 										$mby_particular = strtoupper($d_budgetpayment['mby_particular']);
	// 							    	}
	// 								}else{
	// 									$mby_particular = "ERROR";
	// 								}

	// 								$q_brfitemall 	= "SELECT SUM(brfi_quantity*brfi_unitprice) FROM budget_rfitem WHERE brfi_brfhID='$brfh_id'"; 
	// 								$r_brfitemall 	= mysqli_query($confinance,$q_brfitemall) or die(mysql_error());
	// 								$d_brfitemall 	= mysqli_fetch_row($r_brfitemall);

	// 								$requestnumber 	= str_pad($brfh_id, 11, '0', STR_PAD_LEFT);
	// 								$totalRequest 	= $d_brfitemall[0];

	// 								$textcolor 		= "primary";
	// 								$grandTotalRF 	= $grandTotalRF + $totalRequest;


	// 								echo '

	// 									<li class="list-group-item border-top border-dashed">

	// 										<div>
	// 				                            <div class="d-flex align-items-start">
	// 				                                <div class="flex-grow-1">
	// 				                                    <div class="badge bg-'.$textcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mby_particular.', RF#'.$requestnumber.'</div>
	// 				                                </div>
	// 				                                <div class="flex-shrink-0">
	// 				                                    <p class="text-secondary fs-sm">Total : '.number_format($totalRequest,2).'</p>
	// 				                                </div>
	// 				                            </div>

	// 				                            <div class="d-flex align-items-center">
	// 					                            <div class="chat-user-img flex-shrink-0 me-2">
	// 					                                <div class="avatar-xs">
	// 											            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
	// 											                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
	// 											            </div>
	// 					                                </div>
	// 					                            </div>
	// 					                            <div class="flex-grow-1 overflow-hidden">
	// 					                                <p class="text-muted mb-0">Supplier : <b class="text-dark">'.strtoupper($brfh_supplier).'</b></p>
	// 					                                <p class="text-muted mb-0">Purpose : <b class="text-dark">'.$brfh_purpose.'</b></p>
	// 					                            </div>
	// 					                            <div class="flex-shrink-0">
	// 				                                    <div class="hstack gap-3">
	// 				                                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Request Form Approval">
	// 								                            <button type="button" class="btn btn-primary btn-label right rounded-pill" 
	// 							                                	id="rfapproval*+*+*'.
	// 							                                	$brfh_id.'*+*+*'.
	// 							                                	$brfh_bmaID.'*+*+*'.
	// 							                                	$brfh_purpose.'*+*+*'.
	// 							                                	$brfh_supplier.'*+*+*'.
	// 							                                	$brfh_supplieraddress.'*+*+*'.
	// 							                                	$employeeName.'*+*+*'.
	// 							                                	$mby_particular.'*+*+*'.
	// 							                                	$requestFID.'*+*+*'.
	// 							                                	$brfh_appointment.'*+*+*'.
	// 							                                	strtoupper($brfh_modifiedAt).'*+*+*'.
	// 							                                	$bma_description.'">
	// 							                                	<i class="ri-chat-smile-2-line label-icon align-middle rounded-pill"></i> for Approval
	// 							                                </button>
	// 								                        </div>
	// 				                                    </div>
	// 				                                </div>
	// 				                            </div>
	// 				                        </div>
	// 				                    </li>

	// 								';


	// 							}

	// 						}

	// 					}

	// 				}

	// 			}



	// 		}

	// 		if($requestformcnt == 0){

	// 			echo '
	// 				<li class="list-group-item border-top border-dashed">
	//                     <div>
	// 						<div class="card rounded-0 border-0 shadow-none mb-0">
	// 		                    <div class="card-body text-center p-5">
	//                                 <div class="spinner-border text-success" role="status">
	//                                     <span class="visually-hidden">Loading...</span>
	//                                 </div>
	//                                 <div class="mt-4">
	//                                     <h5 class="mt-2">" Yehey, No RF Found "</h5>
	//                                     <p class="text-muted mb-0">We did not find any <b class="text-dark">Approval Request Form</b> in the List.</p>
	//                                 </div>
	//                             </div>
	// 				        </div>
	// 				    </div>
	//                 </li>

	// 			';

	// 		}

		
    //     echo '
    //     		</ul>
    //     	</div>
    //     ';


    //     echo '*#*#*'.number_format($grandTotalRF,2);
    //     echo '*#*#*'.$requestformcnt;

	// }



	if($master_key === 'listofrequestiteminformation'){

		$brfi_brfhID 	= $_POST['brfi_brfhID'];

		// $budgetRFBudget = round($_POST['budgetRFBudget'],2);
		$remainingBdget = 0;
		$budgetgTotal 	= 0;
		$rfitemcounter 	= 0;

		// $q_lballsum = "SELECT IFNULL(SUM(bma_quantity*bma_unitprice),0) FROM budget_monthallocation WHERE bma_id='$brfh_bmaID' and bma_status='approved'"; 
		// $r_lballsum = mysqli_query($confinance,$q_lballsum) or die(mysql_error());
		// $d_lballsum = mysqli_fetch_row($r_lballsum);

		// $budgetRFBudget = $d_lballsum[0];

		// $totalrequestbd = 0;
		// $q_brfheader = "SELECT * FROM budget_rfheader WHERE brfh_bmaID='$brfh_bmaID' and brfh_status NOT IN ('disapproved')";
		// $r_brfheader = mysqli_query($confinance,$q_brfheader) or die(mysql_error());
		// $d_brfheader = mysqli_num_rows($r_brfheader);
		// if($d_brfheader > 0 ){
		// 	while($d_brfheader = mysqli_fetch_assoc($r_brfheader)) {

		// 		$brfh_id 		= $d_brfheader['brfh_id'];
		// 		$q_totalrequest = "SELECT * FROM budget_rfitem WHERE brfi_brfhID='$brfh_id' and 
		// 						brfi_status NOT IN ('disapproved') order by brfi_id asc";
		// 		$r_totalrequest = mysqli_query($confinance,$q_totalrequest) or die(mysql_error());
		// 		$d_totalrequest = mysqli_num_rows($r_totalrequest);
		// 		if($d_totalrequest > 0 ){
		// 			while($d_totalrequest = mysqli_fetch_assoc($r_totalrequest)) {
		// 				$tbrfi_unitprice 	= round($d_totalrequest['brfi_unitprice'],2);
		// 				$tbrfi_actualprice 	= round($d_totalrequest['brfi_actualprice'],2);
		// 				$totalrequestbd 	= $totalrequestbd + $tbrfi_actualprice;
		// 			}
		// 		}

		// 	}
		// }

		$q_rfitemcount 	= "SELECT COUNT(*) FROM budget_rfitem WHERE brfi_brfhID='$brfi_brfhID' order by brfi_id asc"; 
		$r_rfitemcount 	= mysqli_query($confinance,$q_rfitemcount) or die(mysql_error());
		$d_rfitemcount 	= mysqli_fetch_row($r_rfitemcount);


		$q_budgetrfitem = "SELECT * FROM budget_rfitem WHERE brfi_brfhID='$brfi_brfhID' order by brfi_id asc";
		$r_budgetrfitem = mysqli_query($confinance,$q_budgetrfitem) or die(mysql_error());
		$d_budgetrfitem = mysqli_num_rows($r_budgetrfitem);
		if($d_budgetrfitem > 0 ){
			while($d_budgetrfitem = mysqli_fetch_assoc($r_budgetrfitem)) {

				$brfi_id 			= $d_budgetrfitem['brfi_id'];
				$brfi_serial 		= $d_budgetrfitem['brfi_serial'];
				$brfi_brfhID 		= $d_budgetrfitem['brfi_brfhID'];
				$brfi_particular 	= strtoupper(htmlspecialchars_decode($d_budgetrfitem['brfi_particular'], ENT_QUOTES));
				$brfi_quantity 		= $d_budgetrfitem['brfi_quantity'];
				$brfi_units 		= trim(strtoupper($d_budgetrfitem['brfi_units']));
				$brfi_unitprice 	= $d_budgetrfitem['brfi_unitprice'];
				$brfi_totalAmount 	= $d_budgetrfitem['brfi_totalAmount'];
				$brfi_actualprice 	= $d_budgetrfitem['brfi_actualprice'];
				$brfi_total 		= $brfi_quantity * $brfi_unitprice;
				$brfi_status 		= $d_budgetrfitem['brfi_status'];
				$brfi_traptype 		= $d_budgetrfitem['brfi_traptype'];
				$brfi_modifiedBy 	= $d_budgetrfitem['brfi_modifiedBy'];

				echo '
					<tr>
						<td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-center">
	                            	'.$brfi_quantity.'
	                            </div>
	                        </div>
	                    </td>
	                    ';

	                    if($brfi_units == null){

	                    	echo '

	                    		<td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-center">
			                                <span class="badge badge-pill bg-danger"> </span>
			                            </div>
			                        </div>
			                    </td>

	                    	';

	                    }else{

	                    	echo '

	                    		<td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1 text-center">
			                                '.strtoupper($brfi_units).'
			                            </div>
			                        </div>
			                    </td>

	                    	';

	                    }

	                    if($brfi_traptype === "contingency"){

	                    	echo '
			                    <td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1">
			                                Contingency : '.strtoupper($brfi_particular).'
			                            </div>
			                        </div>
			                    </td>
			                ';

	                    }else{

	                    	$rfitemcounter = $rfitemcounter + 1;
	                    	echo '
			                    <td style="vertical-align: middle;">
			                        <div class="d-flex gap-2 align-items-center">
			                            <div class="flex-grow-1">
			                                '.strtoupper($brfi_particular).'
			                            </div>
			                        </div>
			                    </td>
			                ';

	                    }

	                echo '
	                    <td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-end">
	                                '.number_format($brfi_unitprice,2).'
	                            </div>
	                        </div>
	                    </td>
	                    <td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-end">
	                                '.number_format($brfi_totalAmount,2).'
	                            </div>
	                        </div>
	                    </td>
	                    <td style="vertical-align: middle;">
		                    <div class="gap-2 align-items-center">
	                        	<div class="hstack gap-2">
	                        	';

	                        	if($brfi_status === "cancelled" || $brfi_status === "disapproved"){


	                        		echo '
			                        	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Change to Approved Item">
				                            <a href="a#'.$brfi_id.'" class="link-primary fs-base text-end" 
		                                    	id="backtorequest*#*#*'.
						                    	$brfi_id.'*#*#*'.
						                    	$brfi_particular.'*#*#*'.
						                    	$brfi_quantity.'*#*#*'.
						                    	$brfi_units.'*#*#*'.
						                    	round($brfi_unitprice,2).'*#*#*'.
						                    	round($brfi_totalAmount,2).'*#*#*'.
						                    	$brfi_traptype.'">
		                    					<i class="ri-reply-line"></i>
		                    				</a>
				                        </div>
				                    ';

	                        	}else{

	                        		$budgetgTotal 	= $budgetgTotal + $brfi_total;

	                        		// echo '
			                        // 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Change Amount">
				                    //         <a href="#c'.$brfi_id.'" class="link-success fs-base text-end" 
		                            //         	id="itemedit*#*#*'.
						            //         	$brfi_id.'*#*#*'.
						            //         	$brfi_particular.'*#*#*'.
						            //         	$brfi_quantity.'*#*#*'.
						            //         	$brfi_units.'*#*#*'.
						            //         	round($brfi_unitprice,2).'*#*#*'.
						            //         	round($brfi_totalAmount,2).'*#*#*'.
						            //         	$brfi_traptype.'">
		                    		// 			<i class="ri-pencil-line"></i>
		                    		// 		</a>
				                    //     </div>
				                    // ';

				                    if($d_rfitemcount[0] > 1){

				                    	echo '
					                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Cancel Item">
					                            <a href="#r'.$brfi_id.'" class="link-danger fs-base text-end"
			                                    	id="itemremove*#*#*'.
							                    	$brfi_id.'*#*#*'.
							                    	$brfi_particular.'*#*#*'.
							                    	$brfi_quantity.'*#*#*'.
							                    	$brfi_units.'*#*#*'.
							                    	round($brfi_unitprice,2).'*#*#*'.
							                    	round($brfi_totalAmount,2).'*#*#*'.
							                    	$brfi_traptype.'">
			                    					<i class="ri-delete-bin-2-line"></i>
			                    				</a>
					                        </div>
					                    ';

				                    }else{

				                    	echo '
					                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="">
					                            <a href="#r'.$brfi_id.'" class="link-danger fs-base text-end"
			                                    	id="display*#*#*'.
							                    	$brfi_id.'*#*#*'.
							                    	$brfi_particular.'*#*#*'.
							                    	$brfi_quantity.'*#*#*'.
							                    	$brfi_units.'*#*#*'.
							                    	round($brfi_unitprice,2).'*#*#*'.
							                    	round($brfi_totalAmount,2).'*#*#*'.
							                    	$brfi_traptype.'">
			                    					<span class="badge badge-pill bg-success"> </span>
			                    				</a>
					                        </div>
					                    ';

				                    }

	                        	}

			                    echo '
                                </div>
		                    </div>
		                </td>
		            ';

	                echo '

	                </tr>

	            ';

			}

		}

		echo '#*#*#';

		echo '
            <tr class="fs-15">
                <td scope="row">GRAND TOTAL</td>
                <td class="text-end">'.number_format($budgetgTotal,2).'</td>
            </tr>
        ';

        echo '#*#*#';

        echo round($budgetgTotal,2);

        echo '#*#*#';

        echo number_format($budgetgTotal,2);

        echo '#*#*#';

        echo $rfitemcounter;

	}

	if($master_key === 'modalrequestforapprovalapprovedConfirmationEvent'){

		$brfh_id 		= $_POST["brfi_brfhID"];
		$tgrandtotal 	= round($_POST["tgrandtotal"],2);
		$brfn_serial 	= 'brfn'.substr(uniqid(), 5, 8);
		$brfh_notation 	= trim(htmlspecialchars($_POST["brfh_notation"], ENT_QUOTES));
		
		$q_uprfheader  	= "UPDATE budget_rfheader SET brfh_status='approved', brfh_notation='$brfh_notation', brfh_approvedBy='$brfh_modifiedBy', 
						brfh_approvedAt='$brfh_modifiedAt' WHERE brfh_id='$brfh_id'";
		$r_uprfheader 	= mysqli_query($confinance,$q_uprfheader) or die(mysql_error());

		$q_uprfItem = "UPDATE budget_rfitem SET brfi_status='approved' WHERE brfi_status='pending' and brfi_brfhID='$brfh_id'";
		$r_uprfItem = mysqli_query($confinance,$q_uprfItem) or die(mysql_error());
		
		$q_upnotify = "UPDATE notification_requestform SET brfn_confirmBy='$brfh_modifiedBy', brfn_confirmAt='$brfh_modifiedAt' WHERE brfn_brfhID='$brfh_id'";
		$r_upnotify = mysqli_query($confinance,$q_upnotify) or die(mysql_error());

		

		// $q_inrfnotification = "INSERT INTO notification_requestform VALUES(null,'$brfn_serial','$bcurrentcompID','$bcurrentbranch','$brfh_id',
		// 					'$tgrandtotal','0','$brfh_createdAt','0','$brfh_createdAt','$brfh_createdBy','$brfh_createdAt')";
		// $r_inrfnotification = mysqli_query($confinance,$q_inrfnotification) or die(mysql_error());
		echo "altered";

	}

	if($master_key === 'modalrequestforapprovaldisapprovedConfirmationEvent'){

		$brfh_id 		= $_POST["brfi_brfhID"];
		$tgrandtotal 	= round($_POST["tgrandtotal"],2);
		$brfn_serial 	= 'brfn'.substr(uniqid(), 5, 8);
		$brfh_notation 	= trim(htmlspecialchars($_POST["brfh_notation"], ENT_QUOTES));

		$q_uprfheader  	= "UPDATE budget_rfheader SET brfh_status='disapproved', brfh_notation='$brfh_notation', brfh_approvedBy='$brfh_modifiedBy', 
						brfh_approvedAt='$brfh_modifiedAt' WHERE brfh_id='$brfh_id'";
		$r_uprfheader 	= mysqli_query($confinance,$q_uprfheader) or die(mysql_error());

		$q_uprfItem = "UPDATE budget_rfitem SET brfi_status='disapproved' WHERE brfi_status='pending' and brfi_brfhID='$brfh_id'";
		$r_uprfItem = mysqli_query($confinance,$q_uprfItem) or die(mysql_error());
		
		$q_upnotify = "UPDATE notification_requestform SET brfn_confirmBy='$brfh_modifiedBy', brfn_confirmAt='$brfh_modifiedAt' WHERE brfn_brfhID='$brfh_id'";
		$r_upnotify = mysqli_query($confinance,$q_upnotify) or die(mysql_error());

		

		// $q_inrfnotification = "INSERT INTO notification_requestform VALUES(null,'$brfn_serial','$bcurrentcompID','$bcurrentbranch','$brfh_id',
		// 					'$tgrandtotal','0','$brfh_createdAt','0','$brfh_createdAt','$brfh_createdBy','$brfh_createdAt')";
		// $r_inrfnotification = mysqli_query($confinance,$q_inrfnotification) or die(mysql_error());
		echo "altered";

	}











































	if($master_key === 'idAllocationlist'){

		$bma_id 		= $_POST['bma_id'];
		$q_ballocation 	= "SELECT * FROM budget_monthallocation WHERE bma_id='$bma_id' and bma_status='approved' order by bma_id asc";
		$r_ballocation 	= mysqli_query($confinance,$q_ballocation) or die(mysql_error());
		$d_ballocation 	= mysqli_num_rows($r_ballocation);
		if($d_ballocation > 0 ){
			while($d_ballocation = mysqli_fetch_assoc($r_ballocation)) {

				$bma_mbyID 	= $d_ballocation['bma_mbyID'];

				$q_motransaction = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$bma_mbyID'";
				$r_motransaction = mysqli_query($confinance,$q_motransaction) or die(mysql_error());
				$d_motransaction = mysqli_num_rows($r_motransaction);
				if($d_motransaction > 0 ){
					while($d_motransaction = mysqli_fetch_assoc($r_motransaction)) {
						echo strtoupper(trim($d_motransaction['mby_particular']));
					}
				}else{
					echo "CASH";
				}

			}
		}

	}

	if($master_key === 'idmodalApprovedAllocationHeaderConfirmationEvent'){

		$brfh_id 		= $_POST["brfh_id"];
		$brfh_status 	= $_POST["brfh_status"];
		$brfh_bmaID 	= $_POST["brfh_bmaID"];
		$brfh_purpose 	= trim(htmlspecialchars($_POST["brfh_purpose"], ENT_QUOTES));
		$brfh_mbyID 	= $_POST["brfh_mbyID"];
		$brfh_supplier 	= trim(htmlspecialchars($_POST["brfh_supplier"], ENT_QUOTES));
		$brfh_serial 	= 'rf'.substr(uniqid(), 5, 8);

		if($brfh_id == 0){

			$q_brequestFHeader 	= "SELECT COUNT(*) FROM budget_rfheader WHERE Ucase(brfh_purpose)='$brfh_purpose' and 
								brfh_bmaID='$brfh_bmaID' and brfh_supplier='$brfh_supplier' and brfh_mbyID='$brfh_mbyID'"; 
			$r_brequestFHeader 	= mysqli_query($confinance,$q_brequestFHeader) or die(mysql_error());
			$d_brequestFHeader 	= mysqli_fetch_row($r_brequestFHeader);

			if($d_brequestFHeader[0] == 0){

				$q_inrfHeader 	= "INSERT INTO budget_rfheader VALUES(null,'$brfh_serial','$brfh_bmaID','$brfh_purpose','$brfh_mbyID','$brfh_supplier',
								'','pending','$brfh_createdBy','$brfh_createdAt','$brfh_modifiedBy','$brfh_modifiedAt','0','$brfh_modifiedAt')";
				$r_inrfHeader 	= mysqli_query($confinance,$q_inrfHeader) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uprfHeader 	= "UPDATE budget_rfheader SET brfh_bmaID='$brfh_bmaID', brfh_purpose='$brfh_purpose', brfh_mbyID='$brfh_mbyID', 
							brfh_supplier='$brfh_supplier', brfh_modifiedBy='$brfh_modifiedBy', brfh_modifiedAt='$brfh_modifiedAt' 
							WHERE brfh_id='$brfh_id'";
			$r_uprfHeader 	= mysqli_query($confinance,$q_uprfHeader) or die(mysql_error());
			echo "altered";

		}

	}



	if($master_key === 'tablelistofItemRequest'){

		$brfi_brfhID 	= $_POST['brfi_brfhID'];
		$budgetgTotal 	= 0;
		$q_budgetrfitem = "SELECT * FROM budget_rfitem WHERE brfi_brfhID='$brfi_brfhID' order by brfi_id asc";
		$r_budgetrfitem = mysqli_query($confinance,$q_budgetrfitem) or die(mysql_error());
		$d_budgetrfitem = mysqli_num_rows($r_budgetrfitem);
		if($d_budgetrfitem > 0 ){
			while($d_budgetrfitem = mysqli_fetch_assoc($r_budgetrfitem)) {

				$brfi_id 			= $d_budgetrfitem['brfi_id'];
				$brfi_serial 		= $d_budgetrfitem['brfi_serial'];
				$brfi_brfhID 		= $d_budgetrfitem['brfi_brfhID'];
				$brfi_particular 	= htmlspecialchars_decode($d_budgetrfitem['brfi_particular'], ENT_QUOTES);
				$brfi_quantity 		= $d_budgetrfitem['brfi_quantity'];
				$brfi_units 		= $d_budgetrfitem['brfi_units'];
				$brfi_unitprice 		= $d_budgetrfitem['brfi_unitprice'];
				$brfi_total 		= $brfi_quantity * $brfi_unitprice;
				$brfi_status 		= $d_budgetrfitem['brfi_status'];
				$brfi_modifiedBy 	= $d_budgetrfitem['brfi_modifiedBy'];
				$budgetgTotal 		= $budgetgTotal + $brfi_total;

				// $q_lballsum = "SELECT SUM(bma_quantity*bma_unitprice) FROM budget_monthallocation WHERE bma_bmhID='$brfi_brfhID' and 
				// 			bma_mbcID='$bma_mbcID'"; 
				// $r_lballsum = mysqli_query($confinance,$q_lballsum) or die(mysql_error());
				// $d_lballsum = mysqli_fetch_row($r_lballsum);

				echo '
					<tr>
						<td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1" >
	                                '.$brfi_particular.'
	                            </div>
	                        </div>
	                    </td>
	                    <td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-center">
	                                '.strtoupper($brfi_units).'
	                            </div>
	                        </div>
	                    </td>
	                    <td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-center">
	                                '.$brfi_quantity.'
	                            </div>
	                        </div>
	                    </td>

	                    <td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-end">
	                                '.number_format($brfi_unitprice,2).'
	                            </div>
	                        </div>
	                    </td>
	                    <td style="vertical-align: middle;">
	                        <div class="d-flex gap-2 align-items-center">
	                            <div class="flex-grow-1 text-end">
	                                '.number_format($brfi_total,2).'
	                            </div>
	                        </div>
	                    </td>
	                    <td>
		                    <div class="d-flex gap-2 align-items-center">
		                        <div class="flex-grow-1 text-end"></div>
		                    </div>
		                </td>';

		                // if($brfi_status === "pending"){

	                    // 	echo '
	                    // 		<td class="text-primary">
			            //             <div class="d-flex gap-2 align-items-center">
			            //                 <div class="flex-grow-1 text-center">
			            //                     <button type="button" class="btn btn-primary btn-label right rounded-pill" 
			            //                     	id="'.$bma_status.'*#*#*'.
			            //                     	$bma_id.'*#*#*'.
			            //                     	$bma_description.'*#*#*'.
			            //                     	number_format($bma_total,2).'">
			            //                     	<i class="ri-stack-line label-icon align-middle rounded-pill fs-lg ms-2"></i> For Approval
			            //                     </button>
			            //                 </div>
			            //             </div>
			            //         </td>
	                    // 	';

	                    // }else if($bma_status === "approved"){

	                    // 	echo '
	                    // 		<td class="text-success">
			            //             <div class="d-flex gap-2 align-items-center">
			            //                 <div class="flex-grow-1 text-center">
			            //                     <button type="button" class="btn btn-success btn-label right rounded-pill" 
			            //                     	id="'.$bma_status.'*#*#*'.
			            //                     	$bma_id.'*#*#*'.
			            //                     	$bma_description.'*#*#*'.
			            //                     	number_format($bma_total,2).'">
			            //                     	<i class="ri-check-line label-icon align-middle rounded-pill fs-lg ms-2"></i> Approved
			            //                     </button>
			            //                 </div>
			            //             </div>
			            //         </td>
	                    // 	';

	                    // }else if($bma_status === "hold"){

	                    // 	echo '
	                    // 		<td class="text-primary">
			            //             <div class="d-flex gap-2 align-items-center">
			            //                 <div class="flex-grow-1 text-center">
			            //                     <button type="button" class="btn btn-primary btn-label right rounded-pill" 
			            //                     	id="'.$bma_status.'*#*#*'.
			            //                     	$bma_id.'*#*#*'.
			            //                     	$bma_description.'*#*#*'.
			            //                     	number_format($bma_total,2).'">
			            //                     	<i class="ri-stack-line label-icon align-middle rounded-pill fs-lg ms-2"></i> Hold
			            //                     </button>
			            //                 </div>
			            //             </div>
			            //         </td>
	                    // 	';

	                    // }else if($bma_status === "disapproved"){

	                    // 	echo '
	                    // 		<td class="text-danger">
			            //             <div class="d-flex gap-2 align-items-center">
			            //                 <div class="flex-grow-1 text-center">
			            //                     <button type="button" class="btn btn-danger btn-label right rounded-pill" 
			            //                     	id="'.$bma_status.'*#*#*'.
			            //                     	$bma_id.'*#*#*'.
			            //                     	$bma_description.'*#*#*'.
			            //                     	number_format($bma_total,2).'">
			            //                     	<i class="ri-close-line label-icon align-middle rounded-pill fs-lg ms-2"></i> Disapproved
			            //                     </button>
			            //                 </div>
			            //             </div>
			            //         </td>
	                    // 	';
	                    // }

	                echo '

	                </tr>

	            ';

			}

		}

		echo '

			<tr class="">
				<td colspan="4">
                    <div class="d-flex gap-2 align-items-center">
                        <div class="flex-grow-1">GRAND TOTAL</div>
                    </div>
                </td>
                <td>
                    <div class="d-flex gap-2 align-items-center">
                        <div class="flex-grow-1 text-end">
                            '.number_format($budgetgTotal,2).'
                        </div>
                    </div>
                </td>
                <td>
                    <div class="d-flex gap-2 align-items-center">
                        <div class="flex-grow-1 text-end"></div>
                    </div>
                </td>
                
            </tr>
        ';

	}


	if($master_key === 'idgetRemainingApprovedBudget'){

		$bma_id 		= $_POST['bma_id'];
		$bma_idTotal 	= $_POST['bma_idTotal'];
		$brfi_Total 	= 0;
		$brfi_gTotal 	= 0;
		$q_brfheader 	= "SELECT * FROM budget_rfheader WHERE brfh_bmaID='$bma_id' and brfh_status!='disapproved' order by brfh_id asc";
		$r_brfheader 	= mysqli_query($confinance,$q_brfheader) or die(mysql_error());
		$d_brfheader 	= mysqli_num_rows($r_brfheader);
		if($d_brfheader > 0 ){
			while($d_brfheader = mysqli_fetch_assoc($r_brfheader)) {
				$brfh_id 		= $d_brfheader['brfh_id'];
				$q_brfitemall 	= "SELECT SUM(brfi_quantity*brfi_unitprice) FROM budget_rfitem WHERE brfi_brfhID='$brfh_id'"; 
				$r_brfitemall 	= mysqli_query($confinance,$q_brfitemall) or die(mysql_error());
				$d_brfitemall 	= mysqli_fetch_row($r_brfitemall);
				$brfi_Total 	= $brfi_Total + $d_brfitemall[0];
			}
		}
		$brfi_gTotal = $bma_idTotal - $brfi_Total;

		echo number_format($brfi_Total,2).'*+*+*'.
			number_format($brfi_gTotal,2).'*+*+*'.
			$brfi_Total.'*+*+*'.$brfi_gTotal;


	}

	if($master_key === 'modalrequestformnewItemConfirmationEvent'){

		$brfi_id 			= $_POST["brfi_id"];
		$brfh_id 			= $_POST["brfh_id"];
		$brfi_particular 	= trim(htmlspecialchars($_POST["brfi_particular"], ENT_QUOTES));
		$brfi_quantity 		= $_POST["brfi_quantity"];
		$brfi_units 		= $_POST["brfi_units"];
		$brfi_unitprice 	= $_POST["brfi_unitprice"];
		$brfi_status 		= $_POST["brfi_status"];
		$brfi_serial 		= 'rfi'.substr(uniqid(), 5, 8);

		if($brfi_id == 0){

			$q_brequestRfItem 	= "SELECT COUNT(*) FROM budget_rfitem WHERE Ucase(brfi_particular)='$brfi_particular' and 
								brfi_brfhID='$brfh_id' and brfi_quantity='$brfi_quantity' and brfi_unitprice='$brfi_unitprice' 
								and brfi_units='$brfi_units'"; 
			$r_brequestRfItem 	= mysqli_query($confinance,$q_brequestRfItem) or die(mysql_error());
			$d_brequestRfItem 	= mysqli_fetch_row($r_brequestRfItem);

			if($d_brequestRfItem[0] == 0){

				$q_inrfItem = "INSERT INTO budget_rfitem VALUES(null,'$brfi_serial','$brfh_id','$brfi_particular','$brfi_quantity','$brfi_units',
							'$brfi_unitprice','$brfi_status','$brfh_createdBy','$brfh_createdAt','$brfh_modifiedBy','$brfh_modifiedAt')";
				$r_inrfItem = mysqli_query($confinance,$q_inrfItem) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uprfItem = "UPDATE budget_rfitem SET brfi_particular='$brfi_particular', brfi_quantity='$brfi_quantity', brfi_units='$brfi_units', 
						brfi_unitprice='$brfi_unitprice', brfi_status='$brfi_status', brfi_modifiedBy='$brfh_modifiedBy', 
						brfi_modifiedAt='$brfh_modifiedAt' WHERE brfi_id='$brfi_id'";
			$r_uprfItem = mysqli_query($confinance,$q_uprfItem) or die(mysql_error());
			echo "altered";

		}

	}





































































	if($master_key === 'idbudgetcategorylist'){

		$q_counter 	= "SELECT COUNT(*) FROM masterfile_budgetcategory WHERE mbc_status='active' order by mbc_rank asc"; 
		$r_counter 	= mysqli_query($confinance,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "225";
		}else if($counter <= 9){
			$height = $counter * 59.1;
		}else{
			$height = "531.9";
		}
		
		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_bcategory = "SELECT * FROM masterfile_budgetcategory WHERE mbc_status='active' order by mbc_rank asc";
			$r_bcategory = mysqli_query($confinance,$q_bcategory) or die(mysql_error());
			$d_bcategory = mysqli_num_rows($r_bcategory);
			if($d_bcategory > 0 ){
				while($d_bcategory = mysqli_fetch_assoc($r_bcategory)) {

					$mbc_id 			= $d_bcategory['mbc_id'];
					$mbc_serial 		= $d_bcategory['mbc_serial'];
					$mbc_particular 	= strtoupper($d_bcategory['mbc_particular']);
					$mbc_description 	= $d_bcategory['mbc_description'];
					$mbc_status 		= $d_bcategory['mbc_status'];
					$mbc_createdBy 		= $d_bcategory['mbc_createdBy'];
					$employeeName 		= "Admin";
					$imagesource 		= "../assets/images/hris.icon/budget.png";

					$q_brequestFHeader = "SELECT COUNT(*) FROM budget_rfheader WHERE bma_bmhID='$bma_bmhID' and bma_mbcID='$mbc_id'"; 
					$r_brequestFHeader = mysqli_query($confinance,$q_brequestFHeader) or die(mysql_error());
					$d_brequestFHeader = mysqli_fetch_row($r_brequestFHeader);

					echo '
					
						<li class="list-group-item list-group-item-success">
	                        <div class="d-flex align-items-center">
	                        	<div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#" class="p-0" 
	                                	id="details*+*+*'.
	                                	$mbc_id.'*+*+*'.
	                                	$mbc_particular.'*+*+*'.
	                                	$mbc_description.'*+*+*'.
	                                	$mbc_status.'">
	                                	<p class="fw-medium text-truncate mb-0"> '.$mbc_particular.'</p>
	                                	<div class="text-info fs-xs text-truncate">• '.$mbc_description.'</div>
                                	</a>
								</div>';

								if($d_brequestFHeader[0] != 0){

									echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="# of Entry">
				                            <a href="#" class="d-block text-body p-1 px-2" 
				                            	id="printDetails*+*+*">
					                            <span class="badge rounded-pill bg-primary ms-1">'.$d_brequestFHeader[0].'</span>
				                            </a>
				                        </div>

			                    	';

								}else{

									// echo '

			                    	// 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="# of Entry">
				                    //         <a href="#" class="d-block text-body p-1 px-2" 
				                    //         	id="printDetails*+*+*">
					                //             <span class="badge rounded-pill bg-danger ms-1">'.$d_brequestFHeader[0].'</span>
				                    //         </a>
				                    //     </div>

			                    	// ';

								}

	                        echo'</div>
	                    </li>

					';
					
				}

			}else{

				echo '
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any budget category in the List.</p>
	                                </div>
	                            </div>
					        </div>
					    </div>
	                </li>

				';

			}

		
        echo '
        		</ul>
        	</div>
        ';

	}

	if($master_key === 'idNewAllocationchecker'){

		if($bcutoffDate >= $bcurrentDate){
			echo "allowed";
		}else{
			echo "cutoff";
		}

	}


	


	if($master_key === 'modalbudgetallocationConfirmationRemoveEvent'){

		$bma_id 		= $_POST["bma_id"];
		$q_rmallocation = "DELETE FROM budget_rfheader WHERE bma_id='$bma_id'";
		$r_rmallocation = mysqli_query($confinance,$q_rmallocation) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	


	if($master_key === 'idmonthlybudgetlistprintDetails'){

		$q_vwmbudget 	= "SELECT * FROM budget_monthheader WHERE bmh_id='$bma_bmhID'";
		$r_vwmbudget 	= mysqli_query($confinance,$q_vwmbudget) or die(mysql_error());
		$d_vwmbudget	= mysqli_num_rows($r_vwmbudget);
		if($d_vwmbudget > 0 ){
			while($d_vwmbudget = mysqli_fetch_assoc($r_vwmbudget)) {

				$bmh_id 		= $d_vwmbudget['bmh_id'];
				$bmh_compID 	= $d_vwmbudget['bmh_compID'];
				$bmh_branchID 	= $d_vwmbudget['bmh_branchID'];
				$bmh_depID 		= $d_vwmbudget['bmh_depID'];
				$bmh_position 	= $d_vwmbudget['bmh_position'];
				$bmh_status 	= $d_vwmbudget['bmh_status'];
				$bmh_month 		= date('F', mktime(0, 0, 0, $d_vwmbudget['bmh_month'], 10)); 
				$bmh_year 		= $d_vwmbudget['bmh_year'];
				$getFirstDay 	= date('Y-m-d', strtotime($bmh_year.'-'.$d_vwmbudget['bmh_month'].'-01'));
				$getLastDay 	= date("Y-m-t");
				$bmh_createdBy 	= $d_vwmbudget['bmh_createdBy'];
				$bmh_approvedBy = $d_vwmbudget['bmh_approvedBy'];
				$employeeName 	= "Admin";
				$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

				$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
                			and br.comp_id=com.comp_id and EmpID='$bmh_createdBy'";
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

						$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
						if (@getimagesize($src)) {
							$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
						}else{
							$imagesource = "../../motormate_hrms/dist/img/temp.png";
						}

					}
				}

				$q_company 	= "SELECT * FROM company WHERE comp_id='$bmh_compID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)) {
						$companyName = $d_company['comp_name'];
					}
				}else{
					$companyName = "Unknown";
				}

				$q_branch 	= "SELECT * FROM branch WHERE branch_id='$bmh_branchID'";
				$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
				$d_branch 	= mysqli_num_rows($r_branch);
				if($d_branch > 0 ){
					while($d_branch = mysqli_fetch_assoc($r_branch)) {
						$branchName = $d_branch['branch_name'];
					}
				}else{
					$branchName = "Unknown";
				}


				$q_department 	= "SELECT * FROM masterfile_department WHERE mdep_id='$bmh_depID'";
				$r_department 	= mysqli_query($conhris,$q_department) or die(mysql_error());
				$d_department 	= mysqli_num_rows($r_department);
				if($d_department > 0 ){
					while($d_department = mysqli_fetch_assoc($r_department)) {
						$departmentName = $d_department['mdep_particular'];
					}
				}else{
					$departmentName = "Unknown";
				}

				$_SESSION['printbmh_id'] 		= $bmh_id;
				$_SESSION['printbmh_monthName'] = $bmh_month;
				$_SESSION['printbmh_year'] 		= $bmh_year;
				$_SESSION['printbmh_branchID'] 	= $branchName;
				$_SESSION['printbmh_compID'] 	= $companyName;
				$_SESSION['printbmh_depID'] 	= $departmentName;
				$_SESSION['printbmh_status'] 	= $bmh_status;
				$_SESSION['printbmh_monthNum'] 	= $d_vwmbudget['bmh_month'];
				$_SESSION['printbmh_createdBy'] = $employeeName;
				$_SESSION['printbmh_position'] 	= $bmh_position;
				$_SESSION['printbmhapprovedBy'] 	= $bmh_approvedBy;

				echo $bmh_month.''.$bmh_year;
				
			}

		}else{



		}

	}

	if($master_key === 'idpreviousbudgetcategorylist'){

		$mbc_id 		= $_POST['mbc_id'];
		$mbc_particular = $_POST['mbc_particular'];
		$currentMonth 	= date('m');
		$currentYear 	= date('Y');
		$minusMonth 	= $currentMonth - 1;
		$previouscount 	= 0;

		if($minusMonth == 0){

			$minusMonth = 12;
			$minusYear 	= $currentYear - 1;
			$getcurDate = date('Y-m-t', strtotime($minusYear.'-'.$minusMonth.'-01'));

		}else{

			$minusYear 	= $currentYear;
			$getcurDate = date('Y-m-t', strtotime($minusYear.'-'.$minusMonth.'-01'));

		}
		
		echo '

			<div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 500px;">
				<ul class="list-group list-group-flush">
		';

			// $q_dallocation 	= "SELECT DISTINCT(bma_description) FROM budget_rfheader WHERE bma_mbcID='$mbc_id'";
			$q_dallocation 	= "SELECT DISTINCT(bma_description), bma_id FROM budget_rfheader WHERE bma_mbcID='$mbc_id' and 
							DATE_FORMAT(brfh_createdAt,'%Y-%m-%d')<='$getcurDate' GROUP BY bma_description ORDER BY bma_id DESC limit 0,10";
			$r_dallocation 	= mysqli_query($confinance,$q_dallocation) or die(mysql_error());
			$d_dallocation 	= mysqli_num_rows($r_dallocation);
			if($d_dallocation > 0 ){
				while($d_dallocation = mysqli_fetch_assoc($r_dallocation)) {

					$previouscount 		= $previouscount + 1;
					$bma_description 	= trim(htmlspecialchars($d_dallocation['bma_description'], ENT_QUOTES));
					$bma_id 			= $d_dallocation['bma_id'];

					$q_ballocation = "SELECT * FROM budget_rfheader WHERE bma_id='$bma_id' order by bma_id desc limit 0,1";
					$r_ballocation = mysqli_query($confinance,$q_ballocation) or die(mysql_error());
					$d_ballocation = mysqli_num_rows($r_ballocation);
					if($d_ballocation > 0 ){
						while($d_ballocation = mysqli_fetch_assoc($r_ballocation)) {

							$bma_id 			= $d_ballocation['bma_id'];
							$brfh_serial 		= $d_ballocation['brfh_serial'];
							$bma_mbyID 			= $d_ballocation['bma_mbyID'];
							$bma_description 	= htmlspecialchars_decode($d_ballocation['bma_description'], ENT_QUOTES);
							$bma_quantity 		= $d_ballocation['bma_quantity'];
							$bma_unitprice 		= $d_ballocation['bma_unitprice'];
							$bma_status 		= $d_ballocation['bma_status'];
							$brfh_createdBy 		= $d_ballocation['brfh_createdBy'];
							$brfh_createdAt 		= $d_ballocation['brfh_createdAt'];
							$bma_total 			= $bma_quantity * $bma_unitprice;
							$employeeName 		= "Admin";
							$imagesource 		= "../assets/images/hris.icon/budget.png";

							$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
			                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' 
			                			and me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and 
			                			empd.empd_branchID=br.branch_id and br.comp_id=com.comp_id and EmpID='$brfh_createdBy'";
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

									$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
									if (@getimagesize($src)) {
										$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
									}else{
										$imagesource = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}

							$q_budgetpayment = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$bma_mbyID'";
							$r_budgetpayment = mysqli_query($confinance,$q_budgetpayment) or die(mysql_error());
							$d_budgetpayment = mysqli_num_rows($r_budgetpayment);
							if($d_budgetpayment > 0 ){
								while($d_budgetpayment = mysqli_fetch_assoc($r_budgetpayment)) {
									$mby_particular = strtoupper($d_budgetpayment['mby_particular']);
						    	}
							}else{
								$mby_particular = "ERROR";
							}

							if($bma_status === "disapproved"){
								$bgcolor = "white";
								$textcolor 	= "danger";
							}else{
								$bgcolor 	= "white";
								$textcolor 	= "primary";
							}

							if($bcutoffDate >= $bcurrentDate){
								$checkerentry = "allowed";
							}else{
								$checkerentry = "cutoff";
							}

							echo '

								<li class="list-group-item border-top border-dashed bg-'.$bgcolor.'">
			                        <div>
			                        	<a href="#" 
			                        		id="'.$checkerentry.'*+*+*
			                        		0*+*+*'.
				                            $mby_particular.'*+*+*'.
				                            $bma_description.'*+*+*'.
				                            $bma_quantity.'*+*+*'.
				                            $bma_unitprice.'*+*+*'.
				                            number_format($bma_total,2).'*+*+*'.
				                            $mbc_particular.'"
				                            class="p-0" id="details">
				                            <div class="d-flex align-items-start">
				                                <div class="flex-grow-1">
				                                    <div class="badge bg-'.$textcolor.' bg-gradient mb-2"><i class="mdi mdi-star"></i> '.$mby_particular.'</div>
				                                </div>
				                                <div class="flex-shrink-0">
				                                    <p class="text-secondary fs-sm">'.number_format($bma_total,2).'</p>
				                                </div>
				                            </div>

				                            <div class="d-flex align-items-start">
				                            	<div class="chat-user-img flex-shrink-0 me-3">
					                                <div class="avatar-xs">
											            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
											                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
											            </div>
					                                </div>
					                            </div>
				                                <div class="flex-grow-1 text-muted">
				                                    <p class="mb-0"><b>Descripiton</b> : '.$bma_description.'</p>
				                                </div>
				                            </div>
				                        </a>
			                        </div>
			                    </li>

							';
							
						}

					}

				}
			}else{

				echo '
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Allocation Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any previous '.$mbc_particular.' in the List.</p>
	                                </div>
	                            </div>
					        </div>
					    </div>
	                </li>

				';

			}


				

		
        echo '
        		</ul>
        	</div>
        ';

	}


	if($master_key === 'idbudgetallocationlist'){

		$bmh_id 		= 0;
		$bmh_month 		= date('m');
		$bmh_year 		= date('Y');
		$bmh_compID 	= $_SESSION['company_id'];
		$bmh_branchID 	= $_SESSION['branch_id'];
		$bmh_depID 		= $_SESSION['hris_departmentID'];

		$q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_compID='$bmh_compID' and bmh_branchID='$bmh_branchID' and 
						bmh_depID='$bmh_depID' and bmh_month='$bmh_month' and bmh_year='$bmh_year'";
		$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		$d_bmonthheader = mysqli_num_rows($r_bmonthheader);
		if($d_bmonthheader > 0 ){
			while($d_bmonthheader = mysqli_fetch_assoc($r_bmonthheader)) {
				$bmh_id = $d_bmonthheader['bmh_id'];
			}
		}
		
		echo '

			<div data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark" style="max-height: 400px;">
				<ul class="list-group list-group-flush">
		';

			$q_ballocation = "SELECT * FROM budget_rfheader WHERE bma_bmhID='$bmh_id' and bma_status='approved' order by bma_id asc";
			$r_ballocation = mysqli_query($confinance,$q_ballocation) or die(mysql_error());
			$d_ballocation = mysqli_num_rows($r_ballocation);
			if($d_ballocation > 0 ){
				while($d_ballocation = mysqli_fetch_assoc($r_ballocation)) {

					$bma_id 			= $d_ballocation['bma_id'];
					$brfh_serial 		= $d_ballocation['brfh_serial'];
					$bma_mbyID 			= $d_ballocation['bma_mbyID'];
					$bma_description 	= htmlspecialchars_decode($d_ballocation['bma_description'], ENT_QUOTES);
					$bma_quantity 		= $d_ballocation['bma_quantity'];
					$bma_unitprice 		= $d_ballocation['bma_unitprice'];
					$bma_status 		= $d_ballocation['bma_status'];
					$brfh_modifiedBy 	= $d_ballocation['brfh_modifiedBy'];
					$bma_total 			= $bma_quantity * $bma_unitprice;
					$employeeName 		= "Admin";
					$imagesource 		= "../assets/images/hris.icon/budget.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$brfh_modifiedBy'";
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

							$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_budgetpayment = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$bma_mbyID'";
					$r_budgetpayment = mysqli_query($confinance,$q_budgetpayment) or die(mysql_error());
					$d_budgetpayment = mysqli_num_rows($r_budgetpayment);
					if($d_budgetpayment > 0 ){
						while($d_budgetpayment = mysqli_fetch_assoc($r_budgetpayment)) {
							$mby_particular = strtoupper($d_budgetpayment['mby_particular']);
				    	}
					}else{
						$mby_particular = "ERROR";
					}

					if($bma_status === "pending"){
						$textcolor = "primary";
					}else if($bma_status === "disapproved"){
						$textcolor = "danger";
					}else if($bma_status === "approved"){
						$textcolor = "success";
					}else{
						$textcolor = "success";
					}


					echo '

						<li class="list-group-item border-top border-bottom border-dashed">

							<a href="#" 
                            	id="edit*+*+*'.
	                            $bma_id.'*+*+*'.
	                            $mby_particular.'*+*+*'.
	                            $bma_description.'*+*+*'.
	                            $bma_quantity.'*+*+*'.
	                            $bma_unitprice.'*+*+*'.
	                            number_format($bma_total,2).'*+*+*'.
	                            $bma_status.'">

	                            <div class="d-flex align-items-start">

	                            	<div class="chat-user-img flex-shrink-0 me-2">
		                                <div class="avatar-xs">
								            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
								                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
								            </div>
		                                </div>
		                            </div>
		                                
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">Request Form #'.$bma_description.'</h5>
	                                    <p class="mb-0">Purpose : '.$mby_particular.' amdbams hd,jkas bndjmasbdjmash dj,ashdjasjd sahjd</p>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <div class="hstack gap-3">';
											
											if($bma_status === "approved"){

												// echo '

												// 	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Approved Allocation">
							                    //         <i class="ri-check-line text-success align-middle me-1"></i> '.number_format($bma_total,2).'
							                    //     </div>

						                    	// ';

												echo '

													<div data-bs-toggle="tooltip" data-bs-placement="top" title="Approved Allocation">
						                            	<button type="button" class="btn btn-success btn-label right rounded-pill">
							                            	<i class="ri-check-line label-icon align-middle rounded-pill"></i> 
							                            	'.number_format($bma_total,2).'
							                            </button>
							                        </div>

						                    	';

						                   	}else{
												
												echo '

						                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Disapproved">
						                            	<button type="button" class="btn btn-danger btn-label right rounded-pill">
							                            	<i class="ri-close-line label-icon align-middle rounded-pill fs-lg ms-2"></i> 
							                            	Disapproved
							                            </button>
							                        </div>

						                    	';

											}

	                                    echo '
	                                    </div>
	                                </div>
	                            </div>
	                        </a>
	                    </li>

					';
					
				}

			}else{

				echo '
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Allocation Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any allocation in the List.</p>
	                                </div>
	                            </div>
					        </div>
					    </div>
	                </li>

				';

			}

		
        echo '
        		</ul>
        	</div>
        ';

	}











































	

	include("conn_close.php");
	
 ?>