<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	// $config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$printtrans_id 	= $_SESSION['printtrans_id'];
	$mc_branchID 	= $_SESSION['mc_branchID'];
	$mc_compID 		= $_SESSION['mc_compID'];

	if($master_key === 'mroTransactionlistdetails'){

		$totalServiceAmount 	= 0;
		$trans_id 				= $printtrans_id;
		$EmpRecptionist 		= "UNKNOWN";
		$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, masterfile_joborderrate as mjr WHERE 
								td.td_mjrID=mjr.mjr_id and td.td_mtID=mt.trans_id and td.td_mtID='$trans_id'";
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
				$td_EmpID 		= $d_mtransactiondetails['td_EmpID'];
				$trans_status 	= $d_mtransactiondetails['trans_status'];
				$trans_duration = date('H:i:s', strtotime($d_mtransactiondetails['trans_duration']));
				$trans_consume 	= date('H:i:s', strtotime($d_mtransactiondetails['trans_consume']));
				$td_mjrDuration = date('H:i', strtotime($d_mtransactiondetails['td_mjrDuration']));
				$createdPeriod 	= date('M-d-Y', strtotime($d_mtransactiondetails['td_createdAt']));
				$createdTime 	= date('h:iA', strtotime($d_mtransactiondetails['td_createdAt']));
				$td_createdBy 	= $d_mtransactiondetails['td_createdBy'];
				$imagesource 	= "../assets/images/hris.icon/hris.company.png";

				$d_memployee 	= "SELECT * FROM masterfile_employee WHERE EmpID='$td_EmpID'";
				$r_memployee 	= mysqli_query($conhris,$d_memployee) or die(mysql_error());
				$q_memployee 	= mysqli_num_rows($r_memployee);
				if($q_memployee > 0 ){
					while($q_memployee = mysqli_fetch_assoc($r_memployee)) {
						$mechanicName 	= strtoupper($q_memployee['LName'].', '.$q_memployee['FName'].' '.$q_memployee['MName']);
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


				echo '<tr>';
                    // echo '<th scope="row">'.str_pad($counter, 2, '0', STR_PAD_LEFT).'</th>';

                    	echo '
                    		<td class="text-start" width="50%">
	                            <span class="fw-medium">'.strtoupper($jobOrderName).' • '.$mum_particular.'</span>
	                            <p class="text-muted mb-0">'.$mDuration.'</p>
	                        </td>
	                    ';

	                    echo '
	                    	<td class="text-start" width="25%">
	                            <span class="fw-medium">'.$mechanicName.'</span>
	                            <p class="text-muted mb-0"></p>
	                        </td>
	                    ';

						// if($td_status === "inactive"){
		                //     echo '<td class="text-start" width="25%">
		                //             <span class="fw-medium">'.$mechanicName.'</span>
		                //             <p class="text-muted mb-0">*CANCELLED*</p>
		                //         </td>';
						// }else{
							
						// }

	                    if($td_discount == 0){

			        		if($td_status === "active"){
								$totalServiceAmount = $totalServiceAmount + $td_mjrRate;

								echo '
									<td class="text-end" width="10%">'.number_format($td_mjrRate, 2).'</td>
								';

							}else{

								echo '
									<td class="text-end" width="10%">
			                            <span class="fw-medium text-end">'.number_format($td_mjrRate, 2).'</span>
			                            <p class="text-end mb-0 text-danger">CANCELLED</p>
			                        </td>
			                    ';

							}

							

							if($td_status === "active"){

								echo '
									<td class="text-end" width="10%">'.number_format($td_mjrRate, 2).'</td>
								';

							}else{

								echo '
									<td class="text-end" width="10%">0.00</td>
								';
								
							}
							

			        	}else{

			        		$totalDiscount 		= 100 - $td_discount;
			        		$totalDiscountTemp 	= number_format($totalDiscount/100,2);
			        		$totalDiscountFinal = $totalDiscountTemp * $td_mjrRate;

			        		if($td_status === "active"){

								$totalServiceAmount = $totalServiceAmount + $totalDiscountFinal;
								echo '
									<td class="text-end" width="10%">
			                            <span class="fw-medium text-end">'.number_format($td_mjrRate, 2).'</span>
			                            <p class="text-end mb-0 text-muted">-'.$td_discount.'%</p>
			                        </td>
			                    ';

							}else{

								echo '
									<td class="text-end" width="10%">
			                            <span class="fw-medium text-end">'.number_format($td_mjrRate, 2).'</span>
			                            <p class="text-end mb-0 text-danger">CANCELLED</p>
			                        </td>
			                    ';

							}

							

		                    if($td_status === "inactive"){

								echo '
									<td class="text-end" width="10%">0.00</td>
								';

							}else{

								echo '
									<td class="text-end" width="10%">'.number_format($totalDiscountFinal,2).'</td>
								';

							}
		                    
			        	}

                    
                echo '</tr>';

			}
		}else{
			echo '
	            <tr">
	                <td colspan="4" class="text-center"> * No Transaction Found *</td>
	            </tr>
	        ';
		}

		echo '*+*+*';

		echo '
            <tr class="fs-15">
                <th scope="row">TOTAL AMOUNT</th>
                <th class="text-end">'.number_format($totalServiceAmount,2).'</th>
            </tr>
        ';

        echo '*+*+*'.$EmpRecptionist;

	}


	if($master_key === 'mroTransactionlistInformation'){

		$q_mtransaction = "SELECT * FROM masterfile_transaction WHERE trans_id='$printtrans_id'";
		$r_mtransaction = mysqli_query($mgcservice,$q_mtransaction) or die(mysql_error());
		$d_mtransaction	= mysqli_num_rows($r_mtransaction);
		if($d_mtransaction > 0 ){
			while($d_mtransaction = mysqli_fetch_assoc($r_mtransaction)) {

				$trans_serial 	= strtoupper($d_mtransaction['trans_serial']);
				$trans_mcuID 	= $d_mtransaction['trans_mcuID'];
				$trans_mumID 	= $d_mtransaction['trans_mumID'];
				$trans_mileage 	= $d_mtransaction['trans_mileage'].' MA';
				$trans_mcuPN 	= $d_mtransaction['trans_mcuPN'].' PN';
				$trans_mpnID 	= 'PIT'.$d_mtransaction['trans_mpnID'];
				$td_createdAt 	= date('Y-M-d h:iA', strtotime($d_mtransaction['trans_createdAt']));
				$td_createdBy 	= $d_mtransaction['trans_createdBy'];

				$q_mcustomer 	= "SELECT * FROM masterfile_customer WHERE mcu_id='$trans_mcuID'";
				$r_mcustomer 	= mysqli_query($mgcservice,$q_mcustomer) or die(mysql_error());
				$d_mcustomer 	= mysqli_num_rows($r_mcustomer);
				if($d_mcustomer > 0 ){
					while($d_mcustomer = mysqli_fetch_assoc($r_mcustomer)) {
						$customerName 	= strtoupper($d_mcustomer['mcu_name']);
					}
				}else{
					$customerName 	= 'UNKNOWN';
				}

				$q_munitmodel 	= "SELECT * FROM masterfile_unitmodel as mum, masterfile_unitbrand as mub WHERE mum.mum_mubID=mub.mub_id and 
								mum.mum_id='$trans_mumID'";
				$r_munitmodel 	= mysqli_query($mgcservice,$q_munitmodel) or die(mysql_error());
				$d_munitmodel 	= mysqli_num_rows($r_munitmodel);
				if($d_munitmodel > 0 ){
					while($d_munitmodel = mysqli_fetch_assoc($r_munitmodel)) {
						$unitmodel 	= strtoupper($d_munitmodel['mub_particular'].', '.$d_munitmodel['mum_particular']);
					}
				}else{
					$unitmodel 	= "UNKNOWN";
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

				$q_transpayment = "SELECT * FROM transaction_payment WHERE tp_mttransID='$printtrans_id' and tp_status='paid'";
				$r_transpayment = mysqli_query($mgcservice,$q_transpayment) or die(mysql_error());
				$d_transpayment = mysqli_num_rows($r_transpayment);
				if($d_transpayment > 0 ){
					while($d_transpayment = mysqli_fetch_assoc($r_transpayment)) {
						$tp_number 	= strtoupper($d_transpayment['tp_number']);
					}
				}else{
					$tp_number 	= 'unpaid';
				}

				// echo 'Transaction Details : '.$trans_serial.' '.$customerName.' '.$unitmodel.' '.$trans_mileage.' '.$trans_mcuPN.' '.$trans_mpnID;

				$q_mainBranch 	= "SELECT * FROM branch as b, company as comp WHERE b.comp_id=comp.comp_id and b.branch_id='$mc_branchID'";
				$r_mainBranch 	= mysqli_query($conhris,$q_mainBranch) or die(mysql_error());
				$d_mainBranch 	= mysqli_num_rows($r_mainBranch);
				if($d_mainBranch > 0 ){
					while($d_mainBranch = mysqli_fetch_assoc($r_mainBranch)) {
						$printCompanyName 	= $d_mainBranch['comp_name'];
						$printBranchName 	= $d_mainBranch['branch_name'];
			    	}
				}else{
					$printCompanyName 	= "NO";
					$printBranchName 	= "COMPANY BRANCH";
				}

				if($tp_number === "unpaid"){
					$receiptdetails = 'MRO#'.str_pad($printtrans_id, 9, '0', STR_PAD_LEFT);
				}else{
					$receiptdetails = 'MRO#'.str_pad($printtrans_id, 9, '0', STR_PAD_LEFT).' • '.$tp_number;
				}

				echo '

					<tr>
                        <td class="table-light text-center fw-medium" width="15%">BRANCH</td>
                        <td class="text-center" width="35%">'.strtoupper($printCompanyName.' '.$printBranchName).'</td>
                        <td class="table-light text-center fw-medium" width="15%">INVOICE</td>
                        <td class="text-end" width="35%">'.$receiptdetails.'</td>
                    </tr>
                    <tr>
                        <td class="table-light text-center fw-medium" width="15%">CUSTOMER</td>
                        <td class="text-center" width="35%">'.strtoupper($customerName).'</td>
                        <td class="table-light text-center fw-medium" width="15%">UNIT MODEL</td>
                        <td class="text-end" width="35%">'.strtoupper($unitmodel).'</td>
                    </tr>
                    <tr>
                        <td class="table-light text-center fw-medium" width="15%">RECEPTIONIST</td>
                        <td class="text-center" width="35%">'.strtoupper($EmpRecptionist).'</td>
                        <td class="table-light text-center fw-medium" width="15%">SERVICE DATE</td>
                        <td class="text-end" width="35%">'.strtoupper($td_createdAt).'</td>
                    </tr>
                    <tr>
                        <td class="table-light text-center fw-medium" width="15%">DETAILS</td>
                        <td class="text-center" colspan="3">SERIAL#'.strtoupper($trans_serial.' * '.$trans_mileage.' * '.$trans_mcuPN.' * '.$trans_mpnID).'</td>
                    </tr>

				';
				

			}

		}else{

			echo '

                <tr>
                    <td class="table-light text-center fw-medium" width="15%">DETAILS</td>
                    <td class="text-center" colspan="3">ERROR MRO TRANSACTION</td>
                </tr>

			';

		}

	}


	include("conn_close.php");
	
 ?>