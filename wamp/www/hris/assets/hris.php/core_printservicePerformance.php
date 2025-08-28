<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime		= date('Y/m/d H:i:s');
	$datenow 			= date('Y-m-d');
	$master_key 		= $_POST["master_key"];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$idNotedBy 			= $_SESSION['idNotedBy'];
	$idSubmittedTo 		= $_SESSION['idSubmittedTo'];
	$idSelectYear 		= $_SESSION['idSelectYear'];
	$idSelectMonth 		= $_SESSION['idSelectMonth'];
	$idSelectCategory 	= $_SESSION['idSelectCategory'];
	$mc_branchID 		= $_SESSION['mc_branchID'];
	$mc_compID 			= $_SESSION['mc_compID'];

	if($master_key === 'mroServiceSection'){

		// $totalServiceAmount = 0;

		$OverAllSales 	= 0;
		$OverAllTarget 	= 0;
		$OverBalance 	= 0;
		$getFirstDay 	= date("Y-m-01", strtotime($idSelectYear.'-'.$idSelectMonth.'-01'));
		$getLastDay 	= date("Y-m-t", strtotime($getFirstDay));

		if($idSelectCategory == 1){

			echo '

				<thead>
	                <tr class="table-light">
	                    <th style="width: 40%;">SECTION</th>
	                    <th class="text-end" style="width: 15%;">TARGET</th>
	                    <th class="text-end" style="width: 15%;">ACTUAL</th>
	                    <th class="text-end" style="width: 15%;">(BAL)/EXCESS</th>
	                    <th class="text-end" style="width: 15%;">EFFICIENCY</th>
	                </tr>
	            </thead>

			';

			$q_mEmpCatlist 	= "SELECT * FROM masterfile_employeecategory WHERE mec_status='active'";
			$r_mEmpCatlist 	= mysqli_query($mgcservice,$q_mEmpCatlist) or die(mysql_error());
			$d_mEmpCatlist 	= mysqli_num_rows($r_mEmpCatlist);
			if($d_mEmpCatlist > 0 ){
				while($d_mEmpCatlist = mysqli_fetch_assoc($r_mEmpCatlist)) {

					$getpercentage 	= 0;
					$SalesTotalAmt 	= 0;
					$mec_id 		= $d_mEmpCatlist['mec_id'];
					$q_quotatotal 	= "SELECT SUM(me_target), count(me_target) FROM masterfile_employee WHERE me_mecID='$mec_id' and me_status='active'";
					$r_quotatotal 	= mysqli_query($mgcservice,$q_quotatotal) or die(mysql_error());
					$d_quotatotal 	= mysqli_fetch_row($r_quotatotal);
					$QuotaTotalCnt 	= $d_quotatotal[1];

					if($QuotaTotalCnt == 0){
						$QuotaTotalAmt 	= 0;
					}else{
						$QuotaTotalAmt 	= $d_quotatotal[0];
						$OverAllTarget 	= $OverAllTarget + $QuotaTotalAmt;
					}


					if($QuotaTotalCnt != 0){

						$mEmployeelist 	= '';
						$q_mEmployee    = "SELECT * FROM masterfile_employee WHERE me_status='active' and me_mecID='$mec_id'";
	                    $r_mEmployee    = mysqli_query($mgcservice,$q_mEmployee) or die(mysql_error());
	                    $d_mEmployee    = mysqli_num_rows($r_mEmployee);
	                    if($d_mEmployee > 0 ){
	                        while($d_mEmployee = mysqli_fetch_assoc($r_mEmployee)) {
	                            $mEmployeelist = $mEmployeelist.', '.$d_mEmployee['me_EmpID'];
	                        }
	                    }
	                    $getEmplist 	= substr($mEmployeelist, 1);
	                    $EmplistArray 	= array_map('intval', explode(',', $getEmplist));
	                    $EmpIdSelected 	= implode("','", $EmplistArray);

	                    $q_mtransactiondetails 	= "SELECT * FROM masterfile_transaction as mt, transaction_details as td, transaction_payment as tp 
	                    						WHERE mt.trans_id=tp.tp_mttransID and mt.trans_id=td.td_mtID and td.td_status='active' and 
	                    						(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$getFirstDay' and '$getLastDay') and 
	                    						td.td_EmpID in ('$EmpIdSelected') order by td.td_EmpID asc";
						$r_mtransactiondetails 	= mysqli_query($mgcservice,$q_mtransactiondetails) or die(mysql_error());
						$d_mtransactiondetails	= mysqli_num_rows($r_mtransactiondetails);
						if($d_mtransactiondetails > 0 ){
							while($d_mtransactiondetails = mysqli_fetch_assoc($r_mtransactiondetails)) {

								$td_id 			= $d_mtransactiondetails['td_id'];
								$td_mjrRate 	= $d_mtransactiondetails['td_mjrRate'];
								$td_discount 	= $d_mtransactiondetails['td_discount'];
								$trans_status 	= $d_mtransactiondetails['trans_status'];

								if($td_discount != 0){

									$totalDiscount 		= 100 - $td_discount;
					        		$totalDiscountTemp 	= number_format($totalDiscount/100,2);
					        		$totalDiscountSales = $totalDiscountTemp * $td_mjrRate;

								}else{

									$totalDiscountSales = $td_mjrRate;

								}

								$SalesTotalAmt = $SalesTotalAmt + $totalDiscountSales;

							}
						}

						$OverAllSales 	= $OverAllSales + $SalesTotalAmt;
						$getpercentage 	= ($SalesTotalAmt/$QuotaTotalAmt)*100;

	                    // $q_totalSales 	= "SELECT SUM(tp_serviceAmount), COUNT(tp_serviceAmount) FROM masterfile_transaction as mt, transaction_details as td, 
	                    // 				transaction_payment as tp WHERE mt.trans_id=tp.tp_mttransID and mt.trans_id=td.td_mtID and td.td_status='active' and
	                    // 				(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$getFirstDay' and '$getLastDay') and 
	                    // 				td.td_EmpID in ('$EmpIdSelected') order by td.td_EmpID asc";
						// $r_totalSales 	= mysqli_query($mgcservice,$q_totalSales) or die(mysql_error());
						// $d_totalSales 	= mysqli_fetch_row($r_totalSales);
						// $SalesTotalCnt 	= $d_totalSales[1];

						// if($SalesTotalCnt == 0){
						// 	$SalesTotalAmt 	= 0;
						// }else{
						// 	$SalesTotalAmt 	= $d_totalSales[0];
						// 	$OverAllSales 	= $OverAllSales + $SalesTotalAmt;
						// }
						
						// $getpercentage 	= ($SalesTotalAmt/$QuotaTotalAmt)*100;


					}else{

						$EmpIdSelected 	= 0;
						$SalesTotalAmt 	= 0;
						$OverAllSales 	= $OverAllSales + $SalesTotalAmt;
						$getpercentage 	= ($SalesTotalAmt / $QuotaTotalAmt) * 100;


					}

					if($getpercentage >= 0 && $getpercentage <= 99.99){
						$OverBalance = ($SalesTotalAmt - $QuotaTotalAmt) * -1;
						$OverBalance = '<span class="text-danger">('.number_format($OverBalance,2).')</span>';
					}else{

						$OverBalance = $SalesTotalAmt - $QuotaTotalAmt;
						$OverBalance = '+ '.number_format($OverBalance,2);
					}

					

					echo '
			            <tr">
			                <td style="width: 40%;">'.strtoupper($d_mEmpCatlist['mec_particular']).'</td>
		                    <td class="text-end" style="width: 15%;">'.number_format($QuotaTotalAmt,2).'</td>
		                    <td class="text-end" style="width: 15%;">'.number_format($SalesTotalAmt,2).'</td>
		                    <td class="text-end" style="width: 15%;">'.$OverBalance.'</td>
		                    <td class="text-end" style="width: 15%;">'.number_format($getpercentage,2).'%</td>
			            </tr>
			        ';

				}
				
			}

			$getpercentage 	= ($OverAllSales / $OverAllTarget) * 100;
			if($getpercentage >= 0 && $getpercentage <= 99.99){
				$OverBalance = ($OverAllSales - $OverAllTarget) * -1;
				$OverBalance = '<span class="text-danger">('.number_format($OverBalance,2).')</span>';
			}else{

				$OverBalance = $OverAllSales - $OverAllTarget;
				$OverBalance = '+ '.number_format($OverBalance,2);
			}

			echo '
	            <tr">
	                <td style="width: 40%;">TOTAL</td>
	                <td class="text-end" style="width: 15%;">'.number_format($OverAllTarget,2).'</td>
	                <td class="text-end" style="width: 15%;">'.number_format($OverAllSales,2).'</td>
	                <td class="text-end" style="width: 15%;">'.$OverBalance.'</td>
	                <td class="text-end" style="width: 15%;">'.number_format($getpercentage,2).'%</td>
	            </tr>
	        ';
				

			$q_mEmpCategory = "SELECT * FROM masterfile_employeecategory WHERE mec_status='active'";
			$r_mEmpCategory = mysqli_query($mgcservice,$q_mEmpCategory) or die(mysql_error());
			$d_mEmpCategory	= mysqli_num_rows($r_mEmpCategory);
			if($d_mEmpCategory > 0 ){
				while($d_mEmpCategory = mysqli_fetch_assoc($r_mEmpCategory)) {

					$mec_id 		= $d_mEmpCategory['mec_id'];
					$mec_particular = $d_mEmpCategory['mec_particular'];

					echo '

						<thead>
			                <tr class="table-light">
			                    <th style="width: 40%;">'.strtoupper($mec_particular).'</th>
			                    <th class="text-end" style="width: 15%;">TARGET</th>
			                    <th class="text-end" style="width: 15%;">ACTUAL</th>
			                    <th class="text-end" style="width: 15%;">(BAL)/EXCESS</th>
			                    <th class="text-end" style="width: 15%;">EFFICIENCY</th>
			                </tr>
			            </thead>

					';

					$q_mEmployee    = "SELECT * FROM masterfile_employee as me WHERE me_mecID='$mec_id' and 
									me_status='active' order by me_mecID asc";
			        $r_mEmployee    = mysqli_query($mgcservice,$q_mEmployee) or die(mysql_error());
			        $d_mEmployee    = mysqli_num_rows($r_mEmployee);
			        if($d_mEmployee > 0 ){
			            while($d_mEmployee = mysqli_fetch_assoc($r_mEmployee)) {

			                $me_EmpID 		= $d_mEmployee['me_EmpID'];
			                $me_target 		= $d_mEmployee['me_target'];
			                $SalesTotalAmt 	= 0;

			                $q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$me_EmpID'";
							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									$employeeName 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
									$employeeName 	= str_replace("-", " - ", $employeeName);
								    $employeeName 	= ucwords(strtolower($employeeName));
								    $employeeName 	= str_replace(" - ", "-", $employeeName);

								}
							}

							$q_mtransactiondetails 	= "SELECT * FROM masterfile_transaction as mt, transaction_details as td, transaction_payment as tp 
													WHERE mt.trans_id=tp.tp_mttransID and mt.trans_id=td.td_mtID and td.td_status='active' and 
													(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$getFirstDay' and '$getLastDay') and 
													td.td_EmpID='$me_EmpID' order by td.td_EmpID asc";
							$r_mtransactiondetails 	= mysqli_query($mgcservice,$q_mtransactiondetails) or die(mysql_error());
							$d_mtransactiondetails	= mysqli_num_rows($r_mtransactiondetails);
							if($d_mtransactiondetails > 0 ){
								while($d_mtransactiondetails = mysqli_fetch_assoc($r_mtransactiondetails)) {

									$td_id 			= $d_mtransactiondetails['td_id'];
									$td_mjrRate 	= $d_mtransactiondetails['td_mjrRate'];
									$td_discount 	= $d_mtransactiondetails['td_discount'];
									$trans_status 	= $d_mtransactiondetails['trans_status'];

									if($td_discount != 0){

										$totalDiscount 		= 100 - $td_discount;
						        		$totalDiscountTemp 	= number_format($totalDiscount/100,2);
						        		$totalDiscountSales = $totalDiscountTemp * $td_mjrRate;

									}else{

										$totalDiscountSales = $td_mjrRate;

									}

									$SalesTotalAmt = $SalesTotalAmt + $totalDiscountSales;

								}
							}

							$getpercentage 	= ($SalesTotalAmt/$me_target)*100;

							// $q_totalSales 	= "SELECT SUM(tp_serviceAmount), COUNT(tp_serviceAmount) FROM masterfile_transaction as mt, transaction_details as td, 
			                // 				transaction_payment as tp WHERE mt.trans_id=tp.tp_mttransID and mt.trans_id=td.td_mtID and td.td_status='active' and 
			                // 				(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$getFirstDay' and '$getLastDay') and 
			                // 				td.td_EmpID='$me_EmpID' order by td.td_EmpID asc";
							// $r_totalSales 	= mysqli_query($mgcservice,$q_totalSales) or die(mysql_error());
							// $d_totalSales 	= mysqli_fetch_row($r_totalSales);
							// $SalesTotalCnt 	= $d_totalSales[1];

							// if($SalesTotalCnt == 0){
							// 	$SalesTotalAmt 	= 0;
							// }else{
							// 	$SalesTotalAmt 	= $d_totalSales[0];
							// }
							
							// $getpercentage 	= ($SalesTotalAmt/$me_target)*100;

							if($getpercentage >= 0 && $getpercentage <= 99.99){
								$OverBalance = ($SalesTotalAmt - $me_target) * -1;
								$OverBalance = '<span class="text-danger">('.number_format($OverBalance,2).')</span>';
							}else{

								$OverBalance = $SalesTotalAmt - $me_target;
								$OverBalance = '+ '.number_format($OverBalance,2);
							}

							echo '
					            <tr">
					                <td style="width: 40%;">'.$employeeName.'</td>
				                    <td class="text-end" style="width: 15%;">'.number_format($me_target,2).'</td>
				                    <td class="text-end" style="width: 15%;">'.number_format($SalesTotalAmt,2).'</td>
				                    <td class="text-end" style="width: 15%;">'.$OverBalance.'</td>
				                    <td class="text-end" style="width: 15%;">'.number_format($getpercentage,2).'%</td>
					            </tr>
					        ';


			            }
			        }

				}
			}

		}else if($idSelectCategory == 2){

			echo '

				<thead>
	                <tr class="table-light">
	                    <th style="width: 40%;">SECTION</th>
	                    <th class="text-end" style="width: 15%;">TARGET</th>
	                    <th class="text-end" style="width: 15%;">ACTUAL</th>
	                    <th class="text-end" style="width: 15%;">(BAL)/EXCESS</th>
	                    <th class="text-end" style="width: 15%;">EFFICIENCY</th>
	                </tr>
	            </thead>

			';

			$q_mEmpCatlist 	= "SELECT * FROM masterfile_employeecategory WHERE mec_status='active'";
			$r_mEmpCatlist 	= mysqli_query($mgcservice,$q_mEmpCatlist) or die(mysql_error());
			$d_mEmpCatlist 	= mysqli_num_rows($r_mEmpCatlist);
			if($d_mEmpCatlist > 0 ){
				while($d_mEmpCatlist = mysqli_fetch_assoc($r_mEmpCatlist)) {

					$getpercentage 	= 0;
					$SalesTotalAmt 	= 0;
					$mec_id 		= $d_mEmpCatlist['mec_id'];
					$q_quotatotal 	= "SELECT SUM(me_target), count(me_target) FROM masterfile_employee WHERE me_mecID='$mec_id' and me_status='active'";
					$r_quotatotal 	= mysqli_query($mgcservice,$q_quotatotal) or die(mysql_error());
					$d_quotatotal 	= mysqli_fetch_row($r_quotatotal);
					$QuotaTotalCnt 	= $d_quotatotal[1];

					if($QuotaTotalCnt == 0){
						$QuotaTotalAmt 	= 0;
					}else{
						$QuotaTotalAmt 	= $d_quotatotal[0];
						$OverAllTarget 	= $OverAllTarget + $QuotaTotalAmt;
					}


					if($QuotaTotalCnt != 0){

						$mEmployeelist 	= '';
						$q_mEmployee    = "SELECT * FROM masterfile_employee WHERE me_status='active' and me_mecID='$mec_id'";
	                    $r_mEmployee    = mysqli_query($mgcservice,$q_mEmployee) or die(mysql_error());
	                    $d_mEmployee    = mysqli_num_rows($r_mEmployee);
	                    if($d_mEmployee > 0 ){
	                        while($d_mEmployee = mysqli_fetch_assoc($r_mEmployee)) {
	                            $mEmployeelist = $mEmployeelist.', '.$d_mEmployee['me_EmpID'];
	                        }
	                    }
	                    $getEmplist 	= substr($mEmployeelist, 1);
	                    $EmplistArray 	= array_map('intval', explode(',', $getEmplist));
	                    $EmpIdSelected 	= implode("','", $EmplistArray);

	                    $q_mtransactiondetails 	= "SELECT * FROM masterfile_transaction as mt, transaction_details as td, transaction_payment as tp 
	                    						WHERE mt.trans_id=tp.tp_mttransID and mt.trans_id=td.td_mtID and td.td_status='active' and 
	                    						(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$getFirstDay' and '$getLastDay') and 
	                    						td.td_EmpID in ('$EmpIdSelected') order by td.td_EmpID asc";
						$r_mtransactiondetails 	= mysqli_query($mgcservice,$q_mtransactiondetails) or die(mysql_error());
						$d_mtransactiondetails	= mysqli_num_rows($r_mtransactiondetails);
						if($d_mtransactiondetails > 0 ){
							while($d_mtransactiondetails = mysqli_fetch_assoc($r_mtransactiondetails)) {

								$td_id 			= $d_mtransactiondetails['td_id'];
								$td_mjrRate 	= $d_mtransactiondetails['td_mjrRate'];
								$td_discount 	= $d_mtransactiondetails['td_discount'];
								$trans_status 	= $d_mtransactiondetails['trans_status'];

								if($td_discount != 0){

									$totalDiscount 		= 100 - $td_discount;
					        		$totalDiscountTemp 	= number_format($totalDiscount/100,2);
					        		$totalDiscountSales = $totalDiscountTemp * $td_mjrRate;

								}else{

									$totalDiscountSales = $td_mjrRate;

								}

								$SalesTotalAmt = $SalesTotalAmt + $totalDiscountSales;

							}
						}

						$OverAllSales 	= $OverAllSales + $SalesTotalAmt;
						$getpercentage 	= ($SalesTotalAmt/$QuotaTotalAmt)*100;

	                    // $q_totalSales 	= "SELECT SUM(tp_serviceAmount), COUNT(tp_serviceAmount) FROM masterfile_transaction as mt, transaction_details as td, 
	                    // 				transaction_payment as tp WHERE mt.trans_id=tp.tp_mttransID and mt.trans_id=td.td_mtID and td.td_status='active' and
	                    // 				(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$getFirstDay' and '$getLastDay') and 
	                    // 				td.td_EmpID in ('$EmpIdSelected') order by td.td_EmpID asc";
						// $r_totalSales 	= mysqli_query($mgcservice,$q_totalSales) or die(mysql_error());
						// $d_totalSales 	= mysqli_fetch_row($r_totalSales);
						// $SalesTotalCnt 	= $d_totalSales[1];

						// if($SalesTotalCnt == 0){
						// 	$SalesTotalAmt 	= 0;
						// }else{
						// 	$SalesTotalAmt 	= $d_totalSales[0];
						// 	$OverAllSales 	= $OverAllSales + $SalesTotalAmt;
						// }
						
						// $getpercentage 	= ($SalesTotalAmt/$QuotaTotalAmt)*100;


					}else{

						$EmpIdSelected 	= 0;
						$SalesTotalAmt 	= 0;
						$OverAllSales 	= $OverAllSales + $SalesTotalAmt;
						$getpercentage 	= ($SalesTotalAmt / $QuotaTotalAmt) * 100;


					}

					if($getpercentage >= 0 && $getpercentage <= 99.99){
						$OverBalance = ($SalesTotalAmt - $QuotaTotalAmt) * -1;
						$OverBalance = '<span class="text-danger">('.number_format($OverBalance,2).')</span>';
					}else{

						$OverBalance = $SalesTotalAmt - $QuotaTotalAmt;
						$OverBalance = '+ '.number_format($OverBalance,2);
					}

					

					echo '
			            <tr">
			                <td style="width: 40%;">'.strtoupper($d_mEmpCatlist['mec_particular']).'</td>
		                    <td class="text-end" style="width: 15%;">'.number_format($QuotaTotalAmt,2).'</td>
		                    <td class="text-end" style="width: 15%;">'.number_format($SalesTotalAmt,2).'</td>
		                    <td class="text-end" style="width: 15%;">'.$OverBalance.'</td>
		                    <td class="text-end" style="width: 15%;">'.number_format($getpercentage,2).'%</td>
			            </tr>
			        ';

				}
				
			}

			$getpercentage 	= ($OverAllSales / $OverAllTarget) * 100;
			if($getpercentage >= 0 && $getpercentage <= 99.99){
				$OverBalance = ($OverAllSales - $OverAllTarget) * -1;
				$OverBalance = '<span class="text-danger">('.number_format($OverBalance,2).')</span>';
			}else{

				$OverBalance = $OverAllSales - $OverAllTarget;
				$OverBalance = '+ '.number_format($OverBalance,2);
			}

			echo '
	            <tr">
	                <td style="width: 40%;">TOTAL</td>
	                <td class="text-end" style="width: 15%;">'.number_format($OverAllTarget,2).'</td>
	                <td class="text-end" style="width: 15%;">'.number_format($OverAllSales,2).'</td>
	                <td class="text-end" style="width: 15%;">'.$OverBalance.'</td>
	                <td class="text-end" style="width: 15%;">'.number_format($getpercentage,2).'%</td>
	            </tr>
	        ';

		}else if($idSelectCategory == 3){

			$q_mEmpCategory = "SELECT * FROM masterfile_employeecategory WHERE mec_status='active'";
			$r_mEmpCategory = mysqli_query($mgcservice,$q_mEmpCategory) or die(mysql_error());
			$d_mEmpCategory	= mysqli_num_rows($r_mEmpCategory);
			if($d_mEmpCategory > 0 ){
				while($d_mEmpCategory = mysqli_fetch_assoc($r_mEmpCategory)) {

					$mec_id 		= $d_mEmpCategory['mec_id'];
					$mec_particular = $d_mEmpCategory['mec_particular'];

					echo '

						<thead>
			                <tr class="table-light">
			                    <th style="width: 40%;">'.strtoupper($mec_particular).'</th>
			                    <th class="text-end" style="width: 15%;">TARGET</th>
			                    <th class="text-end" style="width: 15%;">ACTUAL</th>
			                    <th class="text-end" style="width: 15%;">(BAL)/EXCESS</th>
			                    <th class="text-end" style="width: 15%;">EFFICIENCY</th>
			                </tr>
			            </thead>

					';

					$q_mEmployee    = "SELECT * FROM masterfile_employee as me WHERE me_mecID='$mec_id' and 
									me_status='active' order by me_mecID asc";
			        $r_mEmployee    = mysqli_query($mgcservice,$q_mEmployee) or die(mysql_error());
			        $d_mEmployee    = mysqli_num_rows($r_mEmployee);
			        if($d_mEmployee > 0 ){
			            while($d_mEmployee = mysqli_fetch_assoc($r_mEmployee)) {

			                $me_EmpID 		= $d_mEmployee['me_EmpID'];
			                $me_target 		= $d_mEmployee['me_target'];
			                $SalesTotalAmt 	= 0;

			                $q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$me_EmpID'";
							$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
							$d_employee = mysqli_num_rows($r_employee);
							if($d_employee > 0 ){
								while($d_employee = mysqli_fetch_assoc($r_employee)) {

									$employeeName 	= $d_employee['FName'].' '.$d_employee['MName'].' '.$d_employee['LName'];
									$employeeName 	= str_replace("-", " - ", $employeeName);
								    $employeeName 	= ucwords(strtolower($employeeName));
								    $employeeName 	= str_replace(" - ", "-", $employeeName);

								}
							}

							$q_mtransactiondetails 	= "SELECT * FROM masterfile_transaction as mt, transaction_details as td, transaction_payment as tp 
													WHERE mt.trans_id=tp.tp_mttransID and mt.trans_id=td.td_mtID and td.td_status='active' and 
													(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$getFirstDay' and '$getLastDay') and 
													td.td_EmpID='$me_EmpID' order by td.td_EmpID asc";
							$r_mtransactiondetails 	= mysqli_query($mgcservice,$q_mtransactiondetails) or die(mysql_error());
							$d_mtransactiondetails	= mysqli_num_rows($r_mtransactiondetails);
							if($d_mtransactiondetails > 0 ){
								while($d_mtransactiondetails = mysqli_fetch_assoc($r_mtransactiondetails)) {

									$td_id 			= $d_mtransactiondetails['td_id'];
									$td_mjrRate 	= $d_mtransactiondetails['td_mjrRate'];
									$td_discount 	= $d_mtransactiondetails['td_discount'];
									$trans_status 	= $d_mtransactiondetails['trans_status'];

									if($td_discount != 0){

										$totalDiscount 		= 100 - $td_discount;
						        		$totalDiscountTemp 	= number_format($totalDiscount/100,2);
						        		$totalDiscountSales = $totalDiscountTemp * $td_mjrRate;

									}else{

										$totalDiscountSales = $td_mjrRate;

									}

									$SalesTotalAmt = $SalesTotalAmt + $totalDiscountSales;

								}
							}

							$getpercentage 	= ($SalesTotalAmt/$me_target)*100;

							// $q_totalSales 	= "SELECT SUM(tp_serviceAmount), COUNT(tp_serviceAmount) FROM masterfile_transaction as mt, transaction_details as td, 
			                // 				transaction_payment as tp WHERE mt.trans_id=tp.tp_mttransID and mt.trans_id=td.td_mtID and td.td_status='active' and 
			                // 				(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') between '$getFirstDay' and '$getLastDay') and 
			                // 				td.td_EmpID='$me_EmpID' order by td.td_EmpID asc";
							// $r_totalSales 	= mysqli_query($mgcservice,$q_totalSales) or die(mysql_error());
							// $d_totalSales 	= mysqli_fetch_row($r_totalSales);
							// $SalesTotalCnt 	= $d_totalSales[1];

							// if($SalesTotalCnt == 0){
							// 	$SalesTotalAmt 	= 0;
							// }else{
							// 	$SalesTotalAmt 	= $d_totalSales[0];
							// }
							
							// $getpercentage 	= ($SalesTotalAmt/$me_target)*100;

							if($getpercentage >= 0 && $getpercentage <= 99.99){
								$OverBalance = ($SalesTotalAmt - $me_target) * -1;
								$OverBalance = '<span class="text-danger">('.number_format($OverBalance,2).')</span>';
							}else{

								$OverBalance = $SalesTotalAmt - $me_target;
								$OverBalance = '+ '.number_format($OverBalance,2);
							}

							echo '
					            <tr">
					                <td style="width: 40%;">'.$employeeName.'</td>
				                    <td class="text-end" style="width: 15%;">'.number_format($me_target,2).'</td>
				                    <td class="text-end" style="width: 15%;">'.number_format($SalesTotalAmt,2).'</td>
				                    <td class="text-end" style="width: 15%;">'.$OverBalance.'</td>
				                    <td class="text-end" style="width: 15%;">'.number_format($getpercentage,2).'%</td>
					            </tr>
					        ';


			            }
			        }

				}

			}else{

				echo '

					<thead>
		                <tr class="table-light">
		                    <th style="width: 40%;">SECTION</th>
		                    <th class="text-end" style="width: 15%;">TARGET</th>
		                    <th class="text-end" style="width: 15%;">ACTUAL</th>
		                    <th class="text-end" style="width: 15%;">(BAL)/EXCESS</th>
		                    <th class="text-end" style="width: 15%;">EFFICIENCY</th>
		                </tr>
		            </thead>

				';

				echo '
		            <tr">
		                <td colspan="5" class="text-center"> * No Transaction Found *</td>
		            </tr>
		        ';

			}


		}

			

	}


	if($master_key === "mroNotedBy"){

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id and 
					me.me_empwsID<>'0' and me.me_empdID<>'0' and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
					br.comp_id=com.comp_id and EmpID='$idNotedBy'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$employeeName 	= $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
				$employeeName 	= str_replace("-", " - ", $employeeName);
			    $employeeName 	= ucwords(strtolower($employeeName));
			    $employeeName 	= str_replace(" - ", "-", $employeeName);
				$position 		= $d_employee['mpos_particular'];

				echo strtoupper($employeeName).'*+*+*'.$position;

			}
		}else{

			echo 'Unknown*+*+*Unknown';

		}


	}

	if($master_key === "mroSubmittedTo"){

		$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, 
					masterfile_position as mpos, employmentstatus as emps, branch as br, 
					company as com WHERE me.me_empsID=emps.emps_id and 
					me.me_empwsID<>'0' and me.me_empdID<>'0' and me.me_empdID=empd.empd_id and 
					empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id and 
					br.comp_id=com.comp_id and EmpID='$idSubmittedTo'";
		$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
		$d_employee = mysqli_num_rows($r_employee);
		if($d_employee > 0 ){
			while($d_employee = mysqli_fetch_assoc($r_employee)) {

				$employeeName 	= $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
				$employeeName 	= str_replace("-", " - ", $employeeName);
			    $employeeName 	= ucwords(strtolower($employeeName));
			    $employeeName 	= str_replace(" - ", "-", $employeeName);
				$position 		= $d_employee['mpos_particular'];

				echo strtoupper($employeeName).'*+*+*'.$position;

			}
		}else{

			echo 'Unknown*+*+*Unknown';

		}


	}



	include("conn_close.php");
	
 ?>