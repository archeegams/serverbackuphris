<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	// $config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$mroTransEmpID 	= $_SESSION['printmroTransEmpID'];
	$mroperiodStart = $_SESSION['printmroperiodStart'];
	$mroperiodEnd 	= $_SESSION['printmroperiodEnd'];
	$mroTransName 	= $_SESSION['printmroTransName'];
	$mc_branchID 	= 125;
	$mc_compID 		= 1;

	if($master_key === 'mroTransactionlistdetails'){

		$td_EmpID 		= $mroTransEmpID;
		$td_EmpIDValue 	= strtoupper($mroTransName);
		$periodDStart 	= date('Y-m-d', strtotime($mroperiodStart));
		$periodDEnd 	= date('Y-m-d', strtotime($mroperiodEnd));
		$totalAmount 	= 0;


		if($td_EmpID == 0){

			$q_transDT 	= "SELECT DISTINCT(trans_id) as trDT FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_paid as tp WHERE 
						mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and 
						(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd') 
						order by tp.tp_number asc";
			$r_transDT 	= mysqli_query($mgcservice,$q_transDT) or die(mysql_error());
			$d_transDT	= mysqli_num_rows($r_transDT);
			if($d_transDT > 0 ){
				while($d_transDT = mysqli_fetch_assoc($r_transDT)) {

					$trans_id 		= $d_transDT['trDT'];
					$totalService 	= 0;
					echo '
						<tr>
					';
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

							echo '
				                <td class="">'.strtoupper($mcu_name).'</td>
				                <td class="text-center">'.strtoupper($trans_idmro).'</td>
				                <td class="text-center">'.$tp_number.'</td>
					        ';

					        $serviceDetails 		= "";
							$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, 
	                        						masterfile_joborderrate as mjr WHERE td.td_mjrID=mjr.mjr_id and 
	                        						td.td_mtID=mt.trans_id and td.td_mtID='$trans_id' and td_status='active'";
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

									$q_mjorderName 	= "SELECT * FROM masterfile_jobordername WHERE mjn_id='$mjr_mjnID'";
									$r_mjorderName 	= mysqli_query($mgcservice,$q_mjorderName) or die(mysql_error());
									$d_mjorderName 	= mysqli_num_rows($r_mjorderName);
									if($d_mjorderName > 0 ){
										while($d_mjorderName = mysqli_fetch_assoc($r_mjorderName)) {
											$jobOrderName = strtoupper($d_mjorderName['mjn_particular']);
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

									if($td_discount != 0){

										$totalDiscount 		= 100 - $td_discount;
						        		$totalDiscountTemp 	= number_format($totalDiscount/100,2);
						        		$totalDiscountSales = $totalDiscountTemp * $td_mjrRate;

						        		$serviceDetails = $serviceDetails.''.strtoupper($jobOrderName).' • '.$mechanicName.', '.number_format($td_mjrRate, 2).'<span class="text-danger">('.$td_discount.'%)</span><br/>';

									}else{

										$totalDiscountSales = $td_mjrRate;
										$serviceDetails = $serviceDetails.''.strtoupper($jobOrderName).' • '.$mechanicName.', '.number_format($td_mjrRate, 2).'<br/>';

									}

									$totalAmount 	= $totalAmount + $totalDiscountSales;
									$totalService 	= $totalService + $totalDiscountSales;

									

								}
							}else{
						        $serviceDetails = 'No Transaction Found';

							}

							echo '
								<td class="text-center">'.$mum_particular.'</td>
					            <td class="">'.$serviceDetails.'</td>
					            <td class="text-end">'.number_format($totalService,2).'</td>
					        ';

						}
					}

					echo'
		                </tr>

					';
					
				}

			}else{
				
				echo '
		            <tr">
		                <td colspan="3" class="text-center"> * No Transaction Found *</td>
		            </tr>
		        ';

			}


		}else{


			$q_transDT 	= "SELECT DISTINCT(trans_id) as trDT FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_paid as tp, 
						transaction_details as td WHERE mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and 
						mt.trans_id=td.td_mtID and td.td_EmpID='$td_EmpID' and 
						(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd') 
						order by tp.tp_number asc";
			$r_transDT 	= mysqli_query($mgcservice,$q_transDT) or die(mysql_error());
			$d_transDT	= mysqli_num_rows($r_transDT);
			if($d_transDT > 0 ){
				while($d_transDT = mysqli_fetch_assoc($r_transDT)) {

					$trans_id 		= $d_transDT['trDT'];
					$totalService 	= 0;
					echo '
						<tr>
					';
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

							echo '
				                <td class="">'.strtoupper($mcu_name).'</td>
				                <td class="text-center">'.strtoupper($trans_idmro).'</td>
				                <td class="text-center">'.$tp_number.'</td>
					        ';

					        $serviceDetails 		= "";
							$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, 
	                        						masterfile_joborderrate as mjr WHERE td.td_mjrID=mjr.mjr_id and 
	                        						td.td_mtID=mt.trans_id and td.td_mtID='$trans_id' and td_status='active' and td.td_EmpID='$td_EmpID'";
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

									$q_mjorderName 	= "SELECT * FROM masterfile_jobordername WHERE mjn_id='$mjr_mjnID'";
									$r_mjorderName 	= mysqli_query($mgcservice,$q_mjorderName) or die(mysql_error());
									$d_mjorderName 	= mysqli_num_rows($r_mjorderName);
									if($d_mjorderName > 0 ){
										while($d_mjorderName = mysqli_fetch_assoc($r_mjorderName)) {
											$jobOrderName = strtoupper($d_mjorderName['mjn_particular']);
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

									if($td_discount != 0){

										$totalDiscount 		= 100 - $td_discount;
						        		$totalDiscountTemp 	= number_format($totalDiscount/100,2);
						        		$totalDiscountSales = $totalDiscountTemp * $td_mjrRate;

						        		$serviceDetails = $serviceDetails.''.strtoupper($jobOrderName).', '.number_format($td_mjrRate, 2).' <span class="text-danger">('.$td_discount.'%)</span><br/>';

									}else{

										$totalDiscountSales = $td_mjrRate;
										$serviceDetails = $serviceDetails.''.strtoupper($jobOrderName).', '.number_format($td_mjrRate, 2).'<br/>';

									}

									$totalAmount 	= $totalAmount + $totalDiscountSales;
									$totalService 	= $totalService + $totalDiscountSales;

									

								}
							}else{
						        $serviceDetails = 'No Transaction Found';

							}

							echo '
								<td class="text-center">'.$mum_particular.'</td>
					            <td class="">'.$serviceDetails.'</td>
					            <td class="text-end">'.number_format($totalService,2).'</td>
					        ';

						}
					}

					echo'
		                </tr>

					';
					
				}

			}else{
				
				echo '
		            <tr">
		                <td colspan="3" class="text-center"> * No Transaction Found *</td>
		            </tr>
		        ';

			}


		}


		echo '*+*+*';

		echo '
            <tr class="fs-15">
                <th scope="row">TOTAL AMOUNT</th>
                <th class="text-end">'.number_format($totalAmount,2).'</th>
            </tr>
        ';

	}


	if($master_key === 'mroTransactionlistInformation'){

		if($mroperiodStart != $mroperiodEnd){
			$mroDate = strtoupper(date('Y-M-d',strtotime($mroperiodStart))).' • '.strtoupper(date('Y-M-d',strtotime($mroperiodEnd)));
		}else{
			$mroDate = strtoupper(date('Y-M-d',strtotime($mroperiodStart)));
		}

		echo '

			<tr>
                <td class="table-light text-center fw-medium" width="30%">SUBJECT</td>
                <td class="text-center">'.strtoupper($mroTransName).' SERVICE DETAILS</td>
            </tr>
            <tr>
                <td class="table-light text-center fw-medium" width="30%">DATE RANGE</td>
                <td class="text-center">'.$mroDate.'</td>
            </tr>

		';

	}


	include("conn_close.php");
	
 ?>