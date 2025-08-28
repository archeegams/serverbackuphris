<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	// $config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$config_category 	= $_SESSION['config_category'];
	$trans_createdBy 	= $_SESSION['hris_EmpID'];
	$trans_createdAt 	= date('Y/m/d H:i:s');
	$trans_modifiedBy 	= $_SESSION['hris_EmpID'];
	$trans_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'mroTransactionlist'){

		$td_EmpID 		= $_POST['td_EmpID'];
		$td_EmpIDValue 	= strtoupper($_POST['td_EmpIDValue']);
		$periodDStart 	= date('Y-m-d', strtotime($_POST['ta_periodStart']));
		$periodDEnd 	= date('Y-m-d', strtotime($_POST['ta_periodEnd']));

		if($td_EmpID == 0){

			$q_mtransactioncnt 	= "SELECT COUNT(*) FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_paid as tp WHERE 
								mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and 
								(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd') 
								order by tp.tp_number asc";

		}else{

			$q_mtransactioncnt 	= "SELECT COUNT(*) FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_paid as tp, 
								transaction_details as td WHERE mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and 
								mt.trans_id=td.td_mtID and td.td_EmpID='$td_EmpID' and 
								(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd') 
								order by tp.tp_number asc";

		}
		
		$r_mtransactioncnt 	= mysqli_query($mgcservice,$q_mtransactioncnt) or die(mysql_error());
		$d_mtransactioncnt 	= mysqli_fetch_row($r_mtransactioncnt);
		$mtranscounter 		= $d_mtransactioncnt[0];

		// if($mtranscounter == 0){
		// 	$height = "230";
		// }else if($mtranscounter <= 10){
		// 	$height = $mtranscounter * 58.5;
		// }else{
			$height = "585";
		// }

		// <div class="me-lg-n3 pe-lg-4" data-simplebar style="max-height: 500px;">
		// echo '
		// 	<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
		// 		<ul class="list-unstyled chat-list">
		// ';

		echo '
			<div class="me-lg-n3 pe-lg-4" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled mb-0">
		';

			if($td_EmpID == 0){

				$q_transDT 	= "SELECT DISTINCT(trans_id) as trDT FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_paid as tp WHERE 
							mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and 
							(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd') 
							order by tp.tp_tenderAt asc";

			}else{

				$q_transDT 	= "SELECT DISTINCT(trans_id) as trDT FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_paid as tp, 
							transaction_details as td WHERE mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and 
							mt.trans_id=td.td_mtID and td.td_EmpID='$td_EmpID' and 
							(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd') 
							order by tp.tp_tenderAt asc";

			}

			$r_transDT 	= mysqli_query($mgcservice,$q_transDT) or die(mysql_error());
			$d_transDT	= mysqli_num_rows($r_transDT);
			if($d_transDT > 0 ){
				while($d_transDT = mysqli_fetch_assoc($r_transDT)) {

					$trans_id 		= $d_transDT['trDT'];
					$q_mtransaction = "SELECT * FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_paid as tp WHERE 
									mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and mt.trans_id='$trans_id'";
					$r_mtransaction = mysqli_query($mgcservice,$q_mtransaction) or die(mysql_error());
					$d_mtransaction	= mysqli_num_rows($r_mtransaction);
					if($d_mtransaction > 0 ){
						while($d_mtransaction = mysqli_fetch_assoc($r_mtransaction)) {

							$trans_id 			= $d_mtransaction['trans_id'];
							$trans_idmro		= str_pad($trans_id, 9, '0', STR_PAD_LEFT);
							$trans_serial 		= $d_mtransaction['trans_serial'];
							$mcu_name 			= ucwords(strtolower($d_mtransaction['mcu_name']));
							$trans_mcuPN 		= $d_mtransaction['trans_mcuPN'];
							$trans_mileage 		= $d_mtransaction['trans_mileage'];
							$trans_mpnID 		= $d_mtransaction['trans_mpnID'];
							$trans_mumID 		= $d_mtransaction['trans_mumID'];
							$trans_status 		= $d_mtransaction['trans_status'];
							$tp_number 			= $d_mtransaction['tp_number'];
							$tp_serviceAmount 	= $d_mtransaction['tp_serviceAmount'];
							$trans_mpnID 		= 'PIT'.$d_mtransaction['trans_mpnID'];
							$trans_duration 	= date('h:i:s', strtotime($d_mtransaction['trans_duration']));
							$createdPeriod 		= date('F d, Y h:iA', strtotime($d_mtransaction['trans_createdAt']));
							$createdTime 		= date('h:iA', strtotime($d_mtransaction['trans_createdAt']));
							$trans_createdBy 	= $d_mtransaction['trans_createdBy'];
							$imagesource 		= "../assets/images/hris.icon/hris.company.png";

							$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$trans_createdBy'";
							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
									$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
									if (@getimagesize($src)) {
										$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
									}else{
										$imagesource = "../../motormate_hrms/dist/img/temp.png";
									}

								}
							}else{

								$EmpName 		= "Error";
								$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

							}


							echo '

								<li class="review-list py-1">
									<div class="border border-dashed rounded p-0">

	                                        <div class="card-body p-4">
	                                            <p class="text-muted float-md-end mb-md-0">
	                                            	'.number_format($tp_serviceAmount,2).' <a href="#" class="text-success" 
			                                        	id="print*+*+*'.
							                            $trans_id.'" 
							                            data-bs-toggle="tooltip" data-bs-placement="top" data-bs-trigger="hover" data-bs-original-title="Print">
							                            <i class="ri-printer-line align-bottom"></i>
							                        </a>
	                                            </p>
	                                            <div class="hstack flex-wrap gap-3 mb-3">
				                                    <div class="badge rounded-pill bg-light-subtle text-light mb-0">
				                                        <div class="avatar-group">
				                                            <a href="javascript:void(0);" class="avatar-group-item" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-trigger="hover" data-bs-original-title="Receptionist: '.$EmpName.'">
				                                                <img src="'.$imagesource.'" alt="" class="rounded-circle avatar-xs" >
				                                            </a>
				                                        </div>
				                                    </div>
				                                    <h4 class="text-capitalize mb-0">'.$mcu_name.'</h4>
				                                </div>
	                                            <div class="hstack gap-3 flex-wrap mb-3">
	                                                <div class="text-muted"><b class="text-body fw-medium">'.strtoupper($trans_idmro).'</b> MRO</div>
	                                                <div class="vr"></div>
	                                                <div class="text-muted"><b class="text-body fw-medium">'.$tp_number.'</b> Invoice</div>
	                                                <div class="vr"></div>
	                                                <div class="text-muted">Started : <span class="text-body fw-medium">'.$createdPeriod.'</span></div>
	                                            </div>

	                                            <h6 class="fs-md mb-3">Job Order list:</h6>
	                                            <div class="d-flex flex-wrap gap-2">
	                                                <ul class="text-muted vstack gap-2 mb-2 list-unstyled">';
	                                                	

	                                                	if($td_EmpID == 0){

															$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, 
		                                                							masterfile_joborderrate as mjr WHERE td.td_mjrID=mjr.mjr_id and 
		                                                							td.td_mtID=mt.trans_id and td.td_mtID='$trans_id'";

														}else{

															$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, 
		                                                							masterfile_joborderrate as mjr WHERE td.td_mjrID=mjr.mjr_id and 
		                                                							td.td_mtID=mt.trans_id and td.td_mtID='$trans_id' and td.td_EmpID='$td_EmpID'";
														}


		                                                	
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
																$td_status 		= $d_mtransactiondetails['td_status'];
																$td_EmployeeID 	= $d_mtransactiondetails['td_EmpID'];
																$trans_status 	= $d_mtransactiondetails['trans_status'];
																$trans_duration = date('H:i:s', strtotime($d_mtransactiondetails['trans_duration']));
																$trans_consume 	= date('H:i:s', strtotime($d_mtransactiondetails['trans_consume']));
																$td_mjrDuration = date('H:i', strtotime($d_mtransactiondetails['td_mjrDuration']));
																$createdPeriod 	= date('M-d-Y', strtotime($d_mtransactiondetails['td_createdAt']));
																$createdTime 	= date('h:iA', strtotime($d_mtransactiondetails['td_createdAt']));
																$td_createdBy 	= $d_mtransactiondetails['td_createdBy'];
																$imagesource 	= "../assets/images/hris.icon/hris.company.png";

																$d_memployee 	= "SELECT * FROM masterfile_employee WHERE EmpID='$td_EmployeeID'";
																$r_memployee 	= mysqli_query($conhris,$d_memployee) or die(mysql_error());
																$q_memployee 	= mysqli_num_rows($r_memployee);
																if($q_memployee > 0 ){
																	while($q_memployee = mysqli_fetch_assoc($r_memployee)) {
																		$mechanicName 	= ucwords(strtolower($q_memployee['LName'].', '.$q_memployee['FName'].' '.$q_memployee['MName']));
																	}
																}else{
																	$mechanicName 		= "NO MECHANIC";
																}

																$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$td_createdBy'";
																$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
																$d_employee = mysqli_num_rows($r_employee);
																if($d_employee > 0 ){
																	while($d_employee = mysqli_fetch_assoc($r_employee)) {

																		$EmpRecptionist = strtoupper($d_employee['FName'].' '.$d_employee['LName']);

																	}
																}else{

																	$EmpRecptionist 	= "UNKNOWN";

																}

																$q_mjoborderName = "SELECT * FROM masterfile_jobordername WHERE mjn_id='$mjr_mjnID'";
																$r_mjoborderName = mysqli_query($mgcservice,$q_mjoborderName) or die(mysql_error());
																$d_mjoborderName = mysqli_num_rows($r_mjoborderName);
																if($d_mjoborderName > 0 ){
																	while($d_mjoborderName = mysqli_fetch_assoc($r_mjoborderName)) {
																		$jobOrderName = strtoupper($d_mjoborderName['mjn_particular']);
																	}
																}else{
																	$jobOrderName = "NO JOB ORDER";
																}

																$q_munitmodel = "SELECT * FROM masterfile_unitmodel WHERE mum_id='$mjr_mumID'";
																$r_munitmodel = mysqli_query($mgcservice,$q_munitmodel) or die(mysql_error());
																$d_munitmodel = mysqli_num_rows($r_munitmodel);
																if($d_munitmodel > 0 ){
																	while($d_munitmodel = mysqli_fetch_assoc($r_munitmodel)) {
																		$mum_particular = strtoupper($d_munitmodel['mum_particular']);
																	}
																}else{
																	$mum_particular = "NO MODEL";
																}

																// $td_mjrDuration = '10:19';
																// [$hours, $minutes] = explode(':', $td_mjrDuration);
																$hoursminutes 	= explode(':', $td_mjrDuration);
																$hours 			= $hoursminutes[0];
																$minutes 		= $hoursminutes[1];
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

																if($td_status === "active"){

																	echo '
															            <li><i class="ri-checkbox-circle-line text-success align-bottom me-1"></i> '.strtoupper($jobOrderName).' ('.$mDuration.') • '.$mechanicName.', '.number_format($td_mjrRate, 2).'</li>
															        ';

																}else{

																	echo '
															            <li><i class="ri-close-circle-line text-danger align-bottom me-1"></i> '.strtoupper($jobOrderName).' ('.$mDuration.') • '.$mechanicName.', '.number_format($td_mjrRate, 2).'</li>
															        ';

																}

															}
														}else{

															echo '
													            <li><i class="ri-close-circle-line text-danger align-bottom me-1"></i> No Transaction Found!</li>
													        ';

														}
				                                        
				                                    echo'
				                                    </ul>
	                                            </div>

	                                        </div>

									</div>
								</li>

							';

						}
					}

								

					
				}

			}else{
				
				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-bottom border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                	<div class="text-center py-5">
	                                        <div class="spinner-border text-success" role="status">
	                                            <span class="visually-hidden">Loading...</span>
	                                        </div>
	                                        <div class="mt-4">
	                                            <h5 class="mt-2">" Uh oh, No Search Found "</h5>
		                                        <p class="text-muted mb-0">We did not find any '.$td_EmpIDValue.' in the List.</p>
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

	if($master_key === 'mroTransactionlistPrint'){

		$_SESSION['printtrans_id'] 	= $_POST['mroTransID'];

	}

	if($master_key === 'mroTransactionlistPrintDetails'){

		$_SESSION['printmroTransEmpID'] 	= $_POST['mroTransEmpID'];
		$_SESSION['printmroperiodStart'] 	= $_POST['mroperiodStart'];
		$_SESSION['printmroperiodEnd'] 		= $_POST['mroperiodEnd'];
		$_SESSION['printmroTransName'] 		= $_POST['mroTransName'];
		
	}


	include("conn_close.php");
	
 ?>