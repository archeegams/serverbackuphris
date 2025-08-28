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
	$mc_branchID 	= $_SESSION['mc_branchID'];
	$mc_compID 		= $_SESSION['mc_compID'];

	if($master_key === 'mroTransactionlistdetails'){

		$overTotal 	= 0;

		while (strtotime($mroperiodStart) <= strtotime($mroperiodEnd)) {

            $periodDate 	= date("Y-m-d", strtotime($mroperiodStart));
            $totalAmount 	= 0;
            
			if($mroTransEmpID == 0){

				$q_transDT 	= "SELECT DISTINCT(trans_id) as trDT FROM masterfile_transaction as mt, masterfile_customer as mcu, 
							transaction_payment as tp WHERE mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and 
							(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d')='$periodDate') order by tp.tp_number asc";

			}else{

				$q_transDT 	= "SELECT DISTINCT(trans_id) as trDT FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_payment as tp, 
							transaction_details as td WHERE mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and 
							mt.trans_id=td.td_mtID and td.td_EmpID='$mroTransEmpID' and (DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d')='$periodDate') 
							order by tp.tp_number asc";

			}

			$r_transDT 	= mysqli_query($mgcservice,$q_transDT) or die(mysql_error());
			$d_transDT	= mysqli_num_rows($r_transDT);
			if($d_transDT > 0 ){
				while($d_transDT = mysqli_fetch_assoc($r_transDT)) {

					$trans_id 		= $d_transDT['trDT'];
					$q_mtransaction = "SELECT * FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_payment as tp WHERE 
									mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and mt.trans_id='$trans_id'";
					$r_mtransaction = mysqli_query($mgcservice,$q_mtransaction) or die(mysql_error());
					$d_mtransaction	= mysqli_num_rows($r_mtransaction);
					if($d_mtransaction > 0 ){
						while($d_mtransaction = mysqli_fetch_assoc($r_mtransaction)) {

							if($mroTransEmpID == 0){

								$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, 
                            							masterfile_joborderrate as mjr WHERE td.td_mjrID=mjr.mjr_id and 
                            							td.td_mtID=mt.trans_id and td.td_mtID='$trans_id' and td_status='active'";

							}else{

								$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, 
                            							masterfile_joborderrate as mjr WHERE td.td_mjrID=mjr.mjr_id and 
                            							td.td_mtID=mt.trans_id and td.td_mtID='$trans_id' and td_status='active' 
                            							and td.td_EmpID='$mroTransEmpID'";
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
				<tr>
		    		<td class="text-start text-center" width="30%">
		                <span class="fw-medium">'.strtoupper(date('Y-M-d', strtotime($periodDate))).'</span>
		            </td>
		            <td class="text-end">'.number_format($totalAmount, 2).'</td>
		        </tr>
	        ';

           	$overTotal = $overTotal + $totalAmount;

            $mroperiodStart = date ("Y-m-d", strtotime("+1 day", strtotime($mroperiodStart)));

        }

		echo '*+*+*';

		echo '
            <tr class="fs-15">
                <th scope="row">TOTAL AMOUNT</th>
                <th class="text-end">'.number_format($overTotal,2).'</th>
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
                <td class="table-light text-center fw-medium" width="30%">DETAILS</td>
                <td class="text-center">'.ucwords(strtolower($mroTransName)).'</td>
            </tr>
            <tr>
                <td class="table-light text-center fw-medium" width="30%">DATE RANGE</td>
                <td class="text-center">'.$mroDate.'</td>
            </tr>

		';
		

	

	}


	include("conn_close.php");
	
 ?>