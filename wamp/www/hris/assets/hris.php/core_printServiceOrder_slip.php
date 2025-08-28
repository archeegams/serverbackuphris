<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$orderSlipTransID 	= $_SESSION["orderSlipTransID"];

	if($master_key === 'companyName'){

		$q_compConfig 	= "SELECT * FROM masterfile_company";
		$r_compConfig 	= mysqli_query($mgcservice,$q_compConfig) or die(mysql_error());
		$d_compConfig 	= mysqli_num_rows($r_compConfig);
		if($d_compConfig > 0 ){
			while($d_compConfig = mysqli_fetch_assoc($r_compConfig)) {
				$mc_compID 		= $d_compConfig['mc_compID'];
				$mc_branchID 	= $d_compConfig['mc_branchID'];

				$q_company 	= "SELECT * FROM company WHERE comp_id='$mc_compID'";
				$r_company 	= mysqli_query($conhris,$q_company) or die(mysql_error());
				$d_company 	= mysqli_num_rows($r_company);
				if($d_company > 0 ){
					while($d_company = mysqli_fetch_assoc($r_company)) {
						$companyName = strtoupper($d_company['comp_name']);
					}
				}else{
					$companyName = strtoupper("Unknown");
				}

				$q_branch 	= "SELECT * FROM branch WHERE branch_id='$mc_branchID'";
				$r_branch 	= mysqli_query($conhris,$q_branch) or die(mysql_error());
				$d_branch 	= mysqli_num_rows($r_branch);
				if($d_branch > 0 ){
					while($d_branch = mysqli_fetch_assoc($r_branch)) {
						$branchName = strtoupper($d_branch['branch_name']);
					}
				}else{
					$branchName = strtoupper("Unknown");
				}

				echo  $companyName.' '.$branchName;

			}
		}
		
	}

	if($master_key === 'orderSlipTransaction'){

		$totalAmount 	= 0;
		$q_mtransaction = "SELECT * FROM masterfile_transaction WHERE trans_id='$orderSlipTransID'";
		$r_mtransaction = mysqli_query($mgcservice,$q_mtransaction) or die(mysql_error());
		$d_mtransaction	= mysqli_num_rows($r_mtransaction);
		if($d_mtransaction > 0 ){
			while($d_mtransaction = mysqli_fetch_assoc($r_mtransaction)) {

				$trans_id 		= $d_mtransaction['trans_id'];
				$trans_serial 	= strtoupper($d_mtransaction['trans_serial']);
				$trans_mcuID 	= $d_mtransaction['trans_mcuID'];
				$trans_mumID 	= $d_mtransaction['trans_mumID'];
				$trans_mileage 	= $d_mtransaction['trans_mileage'].'MA';
				$trans_mpnID 	= $d_mtransaction['trans_mpnID'];
				$trans_makerBy 	= $d_mtransaction['trans_createdBy'];
				$trans_mcuPN 	= $d_mtransaction['trans_mcuPN'];
				$trans_date 	= date('MdY', strtotime($d_mtransaction['trans_createdAt']));
				$trans_time 	= date('h:iA', strtotime($d_mtransaction['trans_createdAt']));

				$q_mcustomer 	= "SELECT * FROM masterfile_customer WHERE mcu_id='$trans_mcuID'";
				$r_mcustomer 	= mysqli_query($mgcservice,$q_mcustomer) or die(mysql_error());
				$d_mcustomer 	= mysqli_num_rows($r_mcustomer);
				if($d_mcustomer > 0 ){
					while($d_mcustomer = mysqli_fetch_assoc($r_mcustomer)) {
						$customerName 	= strtoupper($d_mcustomer['mcu_name']);
						$mcu_number 	= '+63 '.strtoupper($d_mcustomer['mcu_number']);
					}
				}else{
					$customerName 	= 'Unknown Customer';
					$mcu_number 	= '+63';
				}

				$q_munitmodel 	= "SELECT * FROM masterfile_unitmodel as mum, masterfile_unitbrand as mub WHERE mum.mum_mubID=mub.mub_id and 
								mum.mum_id='$trans_mumID'";
				$r_munitmodel 	= mysqli_query($mgcservice,$q_munitmodel) or die(mysql_error());
				$d_munitmodel 	= mysqli_num_rows($r_munitmodel);
				if($d_munitmodel > 0 ){
					while($d_munitmodel = mysqli_fetch_assoc($r_munitmodel)) {
						$unitmodel 	= $d_munitmodel['mub_particular'].', '.$d_munitmodel['mum_particular'];
					}
				}else{
					$unitmodel 	= 'Unknown';
				}

				$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$trans_makerBy'";
				$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				$d_employee = mysqli_num_rows($r_employee);
				if($d_employee > 0 ){
					while($d_employee = mysqli_fetch_assoc($r_employee)) {

						$employeeName 	= strtoupper($d_employee['FName']).' '.substr($d_employee['MName'],0,1).'. '.strtoupper($d_employee['LName']);

					}
				}else{

					$employeeName 	= "Unknown";

				}

				if($trans_mcuPN != ""){
					$trans_mileage = $trans_mileage.' • '.strtoupper($trans_mcuPN);
				}

				echo str_pad($trans_id, 9, '0', STR_PAD_LEFT).'*+*+*'.
					strtoupper($trans_serial).'*+*+*'.
					strtoupper($trans_date).'*+*+*'.
					strtoupper($trans_time).'*+*+*'.
					strtoupper($customerName).'*+*+*'.
					strtoupper($unitmodel).'*+*+*'.
					$trans_mileage.'*+*+*'.
					$employeeName.'*+*+*';


				$q_mtransactionEmployee = "SELECT DISTINCT(td_EmpID) as td_EmpID FROM transaction_details WHERE td_mtID='$trans_id' and td_status='active'";
				$r_mtransactionEmployee 	= mysqli_query($mgcservice,$q_mtransactionEmployee) or die(mysql_error());
				$d_mtransactionEmployee	= mysqli_num_rows($r_mtransactionEmployee);
				if($d_mtransactionEmployee > 0 ){
					while($d_mtransactionEmployee = mysqli_fetch_assoc($r_mtransactionEmployee)) {

						$td_EmpID 	= $d_mtransactionEmployee['td_EmpID'];
						$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$td_EmpID'";
						$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
						$d_employee = mysqli_num_rows($r_employee);
						if($d_employee > 0 ){
							while($d_employee = mysqli_fetch_assoc($r_employee)) {

								$employeeName 	= strtoupper($d_employee['FName']).' '.substr($d_employee['MName'],0,1).'. '.strtoupper($d_employee['LName']);

							}
						}else{

							$employeeName 	= "UNKNOWN";

						}

						$q_mtransactiondetailscount = "SELECT COUNT(*) FROM transaction_details WHERE td_mtID='$trans_id' and 
													td_EmpID='$td_EmpID' and td_status='active'";
						$r_mtransactiondetailscount = mysqli_query($mgcservice,$q_mtransactiondetailscount) or die(mysql_error());
						$d_mtransactiondetailscount = mysqli_fetch_row($r_mtransactiondetailscount);
						$mtranscounterdetails 		= $d_mtransactiondetailscount[0];

						echo '
							<li class="list-group-item">
		                        <div class="d-flex align-items-center">
		                            <div class="flex-grow-1 overflow-hidden">
		                                <p class="fw-medium text-truncate mb-0">'.$employeeName.' ('.$mtranscounterdetails.')</p>
		                            </div>
		                        </div>
		                    </li>
						';

						$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, masterfile_joborderrate as mjr WHERE 
												td.td_mjrID=mjr.mjr_id and td.td_mtID=mt.trans_id and td.td_mtID='$trans_id' and td.td_EmpID='$td_EmpID' and 
												td.td_status='active'";
						$r_mtransactiondetails 	= mysqli_query($mgcservice,$q_mtransactiondetails) or die(mysql_error());
						$d_mtransactiondetails	= mysqli_num_rows($r_mtransactiondetails);
						if($d_mtransactiondetails > 0 ){
							while($d_mtransactiondetails = mysqli_fetch_assoc($r_mtransactiondetails)) {

								$td_id 			= $d_mtransactiondetails['td_id'];
								$mjr_mjnID 		= $d_mtransactiondetails['mjr_mjnID'];
								$mjr_mjcID 		= $d_mtransactiondetails['mjr_mjcID'];
								$mjr_mumID 		= $d_mtransactiondetails['mjr_mumID'];
								$td_mjrRate 	= $d_mtransactiondetails['td_mjrRate'];
								$td_discount 	= $d_mtransactiondetails['td_discount'];
								$trans_status 	= $d_mtransactiondetails['trans_status'];
								$td_mjrDuration = date('H:i', strtotime($d_mtransactiondetails['td_mjrDuration']));
								$createdPeriod 	= date('M-d-Y', strtotime($d_mtransactiondetails['td_createdAt']));
								$createdTime 	= date('h:iA', strtotime($d_mtransactiondetails['td_createdAt']));
								$td_createdBy 	= $d_mtransactiondetails['td_createdBy'];
								$imagesource 	= "../assets/images/hris.icon/hris.company.png";

								$q_mjoborderName = "SELECT * FROM masterfile_jobordername WHERE mjn_id='$mjr_mjnID'";
								$r_mjoborderName = mysqli_query($mgcservice,$q_mjoborderName) or die(mysql_error());
								$d_mjoborderName = mysqli_num_rows($r_mjoborderName);
								if($d_mjoborderName > 0 ){
									while($d_mjoborderName = mysqli_fetch_assoc($r_mjoborderName)) {
										$jobOrderName = strtoupper($d_mjoborderName['mjn_particular']);
									}
								}else{
									$jobOrderName = "UNKNOWN";
								}

								[$hours, $minutes] = explode(':', $td_mjrDuration);
								$totalhours 	= (int)$hours * 60 + (int)$minutes;
								$gettrapHours 	= $totalhours / 60;
								if(is_int($gettrapHours)){
									if($gettrapHours == 1){
										$mDuration = $gettrapHours.'hr';
									}else{
										$mDuration = $gettrapHours.'hrs';
									}
									
								}else{
									if($totalhours <= 59){
										$mDuration = (int)$minutes.'mins';
									}else{
										if($hours == 1){
											$mDuration = (int)$hours.'hr'.' : '.(int)$minutes.'mins';
										}else{
											$mDuration = (int)$hours.'hrs'.' : '.(int)$minutes.'mins';
										}	
									}
								}

								echo '
								
									<li class="list-group-item">
				                        <div class="d-flex align-items-center border-bottom border-top border-dashed">
				                            <div class="flex-grow-1 overflow-hidden">
				                                <p class="fw-medium text-truncate mb-0">'.strtoupper($jobOrderName).'</p>
				                                <div class="text-dark fs-xs text-truncate">'.$mDuration.'</div>
				                            </div>';

			                            	if($td_discount == 0){

			                            		$totalAmount = $totalAmount + $td_mjrRate;
			                            		echo '

			                            			<div data-bs-toggle="tooltip" data-bs-placement="top">
			                            				'.number_format($td_mjrRate, 2).'
							                        </div>

			                            		';

			                            	}else{

			                            		$totalDiscount 		= 100 - $td_discount;
			                            		$totalDiscountTemp 	= number_format($totalDiscount/100,2);
			                            		$totalDiscountFinal = $totalDiscountTemp * $td_mjrRate;
			                            		$totalAmount 		= $totalAmount + $totalDiscountFinal;

			                            		echo '

			                            			<div data-bs-toggle="tooltip" data-bs-placement="top">
							                            ('.$td_discount.'%)'.number_format($td_mjrRate, 2).'
							                        </div>
						                        
			                            		';


			                            	}

				                    echo'
				                    	</div>
				                    </li>

								';
								
							}

						}


					}
				}


					

				echo '
					<li class="list-group-item">
                        <div class="d-flex align-items-center border-bottom border-top border-dashed">
                            <div class="flex-grow-1 overflow-hidden">
                                <p class="fw-medium text-truncate mb-0 text-dark">TOTAL AMOUNT</p>
                                <div class="text-dark fs-xs text-truncate">JOB ORDER</div>
                            </div>
                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="Amount">
	                            '.number_format($totalAmount, 2).'
	                        </div>
                        </div>
                    </li>
				';

				echo '*+*+*'.$mcu_number;
				// echo '
				// 	<li class="list-group-item">
                //         <div class="d-flex align-items-center">
                //             <div class="flex-grow-1 overflow-hidden">
                //                 <p class="fw-medium text-muted mb-0 text-center">EMPLOYEE INVOLVED</p>
                //             </div>
                //         </div>
                //     </li>
				// ';
				// $q_mtransactionEmployee = "SELECT DISTINCT(td_EmpID) as td_EmpID FROM transaction_details WHERE td_mtID='$trans_id' and td_status='active'";
				// $r_mtransactionEmployee 	= mysqli_query($mgcservice,$q_mtransactionEmployee) or die(mysql_error());
				// $d_mtransactionEmployee	= mysqli_num_rows($r_mtransactionEmployee);
				// if($d_mtransactionEmployee > 0 ){
				// 	while($d_mtransactionEmployee = mysqli_fetch_assoc($r_mtransactionEmployee)) {

				// 		$td_EmpID 	= $d_mtransactionEmployee['td_EmpID'];
				// 		$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$td_EmpID'";
				// 		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
				// 		$d_employee = mysqli_num_rows($r_employee);
				// 		if($d_employee > 0 ){
				// 			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				// 				$employeeName 	= strtoupper($d_employee['FName']).' '.substr($d_employee['MName'],0,1).'. '.strtoupper($d_employee['LName']);

				// 			}
				// 		}else{

				// 			$employeeName 	= "UNKNOWN";

				// 		}

				// 		$q_mtransactiondetailscount = "SELECT COUNT(*) FROM transaction_details WHERE td_mtID='$trans_id' and td_EmpID='$td_EmpID' and td_status='active'";
				// 		$r_mtransactiondetailscount = mysqli_query($mgcservice,$q_mtransactiondetailscount) or die(mysql_error());
				// 		$d_mtransactiondetailscount = mysqli_fetch_row($r_mtransactiondetailscount);
				// 		$mtranscounterdetails 		= $d_mtransactiondetailscount[0];

				// 		echo '
				// 			<li class="list-group-item">
		        //                 <div class="d-flex align-items-center">
		        //                     <div class="flex-grow-1 overflow-hidden">
		        //                         <p class="fw-medium text-truncate mb-0 text-center">'.$employeeName.' ('.$mtranscounterdetails.')</p>
		        //                     </div>
		        //                 </div>
		        //             </li>
				// 		';
				// 	}
				// }

			}
		}else{

			echo 'Transaction Details : Error';
		}
		
	}


	include("conn_close.php");
	
 ?>