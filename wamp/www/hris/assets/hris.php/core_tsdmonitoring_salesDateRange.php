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
		$tperiodDStart 	= date('Y-m-d', strtotime($_POST['ta_periodStart']));
		$tperiodDEnd 	= date('Y-m-d', strtotime($_POST['ta_periodEnd']));
		$periodDStart 	= date('Y-m-d', strtotime($_POST['ta_periodStart']));
		$periodDEnd 	= date('Y-m-d', strtotime($_POST['ta_periodEnd']));

		$dateStart 	=  new DateTime($periodDStart);
		$dateEnd 	= new DateTime($periodDEnd);
		$currentday = $dateStart->diff($dateEnd)->format("%a");
		$counter 	= $currentday + 1;
		$overTotal 	= 0;

		// $q_count 	= "SELECT COUNT(*) FROM masterfile_customer WHERE (mcu_name LIKE '%".$idSearchCustomer."%') 
		// 			order by mcu_name desc limit 0,30"; 
		// $r_count 	= mysqli_query($mgcservice,$q_count) or die(mysql_error());
		// $d_count 	= mysqli_fetch_row($r_count);
		// $counter 	= $d_count[0];

		if($counter == 0){
			$height = "230";
		}else if($counter <= 9){
			$height = $counter * 58.5;
		}else{
			$height = "527";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


			while (strtotime($periodDStart) <= strtotime($periodDEnd)) {

	            $periodDate 	= date("Y-m-d", strtotime($periodDStart));
	            $totalAmount 	= 0;
	            
				if($td_EmpID == 0){

					$q_transDT 	= "SELECT DISTINCT(trans_id) as trDT FROM masterfile_transaction as mt, masterfile_customer as mcu, 
								transaction_paid as tp WHERE mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and 
								(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d')='$periodDate') order by tp.tp_number asc";

				}else{

					$q_transDT 	= "SELECT DISTINCT(trans_id) as trDT FROM masterfile_transaction as mt, masterfile_customer as mcu, 
								transaction_paid as tp, transaction_details as td WHERE mt.trans_mcuID=mcu.mcu_id and 
								mt.trans_id=tp.tp_mttransID and mt.trans_id=td.td_mtID and td.td_EmpID='$td_EmpID' and 
								(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d')='$periodDate') order by tp.tp_number asc";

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

								if($td_EmpID == 0){

									$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, 
                                							masterfile_joborderrate as mjr WHERE td.td_mjrID=mjr.mjr_id and 
                                							td.td_mtID=mt.trans_id and td.td_mtID='$trans_id' and td_status='active'";

								}else{

									$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, 
                                							masterfile_joborderrate as mjr WHERE td.td_mjrID=mjr.mjr_id and 
                                							td.td_mtID=mt.trans_id and td.td_mtID='$trans_id' and td_status='active' 
                                							and td.td_EmpID='$td_EmpID'";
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

										if($td_discount != 0){

											$totalDiscount 		= 100 - $td_discount;
							        		$totalDiscountTemp 	= number_format($totalDiscount/100,2);
							        		$totalDiscountSales = $totalDiscountTemp * $td_mjrRate;

										}else{

											$totalDiscountSales = $td_mjrRate;

										}

										$totalAmount = $totalAmount + $totalDiscountSales;
										

										// echo $trans_id.' '.$totalAmount.' ';

									}
								}

							}
						}

					}
				}


				echo '
				
					<li class="list-group-item list-group-item-success">
	                    <div class="d-flex align-items-center">
	                        <div class="chat-user-img flex-shrink-0 me-2">
	                            <div class="avatar-xs">
						            <div class="avatar-title bg-light-subtle text-success rounded-circle">
	                                    <i class="ri-calendar-check-line"></i>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="flex-grow-1 overflow-hidden">
	                            <a href="#" 
	                            	id="idEmployee*+*+*" class="p-0">
	                            	<p class="fw-medium text-truncate mb-0">'.strtoupper(date('Y-M-d', strtotime($periodDate))).'</p>
	                            </a>
	                            <div class="text-dark fs-xs text-truncate"><i class="ri-e-bike-line align-bottom text-success me-1"></i>'.$td_EmpIDValue.' 
	                            </div>
	                        </div>
	                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Amount">
	                            <a href="#" class="d-block text-body p-1 px-2" 
		                            id="amount*+*+*'.
		                            $td_EmpID.'*+*+*'.
		                            $periodDate.'*+*+*'.
		                            $periodDate.'*+*+*'.
		                            $td_EmpIDValue.'">
	            					'.number_format($totalAmount,2).'
	                            </a>
	                        </div>';
	                        if($totalAmount != 0){
	                        	echo '

	                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Details">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="print*+*+*'.
			                            $td_EmpID.'*+*+*'.
			                            $periodDate.'*+*+*'.
			                            $periodDate.'*+*+*'.
			                            $td_EmpIDValue.'">
	                					<i class="ri-printer-line text-success align-bottom me-1"></i>
		                            </a>
		                        </div>
	                        	';
	                        }
	                    echo '</div>
	            	</li>

				';
	 
	           	$overTotal = $overTotal + $totalAmount;

	            $periodDStart = date ("Y-m-d", strtotime("+1 day", strtotime($periodDStart)));

	        }

	    echo '
        		</ul>
        	</div>
        ';

        $q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id and 
					me.me_empwsID<>'0' and me.me_empdID<>'0' and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
					br.comp_id=com.comp_id and EmpID='$td_EmpID'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$employeeName 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
				$employeeName 	= str_replace("-", " - ", $employeeName);
			    $employeeName 	= ucwords(strtolower($employeeName));
			    $EmpName 		= str_replace(" - ", "-", $employeeName);

				$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
				}else{
					$imagesource = "../../motormate_hrms/dist/img/temp.png";
				}

			}
		}else{
			$EmpName 		= "All Service Mechanic";
			$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
		}

	    echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: 59px;">
				<ul class="list-unstyled chat-list">
		';

	        echo '
					
				<li class="list-group-item list-group-item-primary">
	                <div class="d-flex align-items-center">
	                    <div class="chat-user-img flex-shrink-0 me-2">
                            <div class="avatar-xs">
					            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
					                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
					            </div>
                            </div>
                        </div>
	                    <div class="flex-grow-1 overflow-hidden">
	                        <a href="#" 
	                        	id="idEmployee*+*+*" class="p-0">
	                        	<p class="fw-medium text-truncate mb-0">TOTAL</p>
	                        </a>
	                    </div>
	                    <div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Amount">
	                        <a href="#" class="d-block text-body p-1 px-2" 
	                            id="amount*+*+*'.
	                            $td_EmpID.'*+*+*'.
	                            $tperiodDStart.'*+*+*'.
	                            $tperiodDEnd.'*+*+*'.
			                    $td_EmpIDValue.'">
	        					'.number_format($overTotal,2).'
	                        </a>
	                    </div>';
	                    if($overTotal != 0){
	                    	echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Details">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="print*+*+*'.
			                            $td_EmpID.'*+*+*'.
	                            		$tperiodDStart.'*+*+*'.
	                            		$tperiodDEnd.'*+*+*'.
			                    		$td_EmpIDValue.'">
	                					<i class="ri-printer-line text-success align-bottom me-1"></i>
		                            </a>
		                        </div>
	                    	';
	                    }
	                echo '</div>
	        	</li>

			';

		echo '
        		</ul>
        	</div>
        ';

	}


	if($master_key === 'mroTransactionlistPrint'){

		$_SESSION['printmroTransEmpID'] 	= $_POST['mroTransEmpID'];
		$_SESSION['printmroperiodStart'] 	= $_POST['mroperiodStart'];
		$_SESSION['printmroperiodEnd'] 		= $_POST['mroperiodEnd'];
		$_SESSION['printmroTransName'] 		= $_POST['mroTransName'];
		
	}

	include("conn_close.php");
	
 ?>