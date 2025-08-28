<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configCategory 	= $_SESSION['config_category'];
	$cibt_createdBy 	= $_SESSION['hris_EmpID'];
	$cibt_createdAt 	= date('Y/m/d H:i:s');
	$cibt_modifiedBy 	= $_SESSION['hris_EmpID'];
	$cibt_modifiedAt 	= date('Y/m/d H:i:s');

	if($master_key === 'totalbeginningbalance'){

		$mpbID 				= $_POST["mpbID"];
		$selectedMonth 		= $_POST["listofMonth"];
		$selectedYear 		= $_POST["listofYear"];
		$getpreviousmonth 	= $selectedMonth - 1;
		if($getpreviousmonth == 0){
			$selectedMonth 	= 12;
			$selectedYear 	= $selectedYear - 1;
		}else{
			$selectedMonth 	= $getpreviousmonth;
		}
		$previousLastDate 	= date('Y-m-t', strtotime($selectedYear . '-' . $selectedMonth));

		$q_endingbalance = "SELECT * FROM cashinbank_mendingbalance WHERE cibbal_closedDate='$previousLastDate' and cibbal_mpbID='$mpbID'";
		$r_endingbalance = mysqli_query($confinance,$q_endingbalance) or die(mysql_error());
		$d_endingbalance = mysqli_num_rows($r_endingbalance);
		if($d_endingbalance > 0 ){
			while($d_endingbalance = mysqli_fetch_assoc($r_endingbalance)) {
				echo $d_endingbalance['cibbal_amount'].'*+*+*'.number_format($d_endingbalance['cibbal_amount'],2);
			}
		}else{
			echo '0*+*+*0.00';
		}

	}

	if($master_key === 'listofcashinbank_Transaction'){

		$mpbID 			= $_POST['mpbID'];
		$listofMonth 	= $_POST['listofMonth'];
		$listofYear 	= $_POST['listofYear'];
		$beginAmount 	= $_POST['beginAmount'];
		$periodStart 	= date('Y-m-d', strtotime($listofYear.'-'.$listofMonth.'-01'));
		$periodEnd 		= date('Y-m-t', strtotime($periodStart));

		echo '
			<tr>
                <td colspan="2">BEGINNING BALANCE</td>
                <td class="text-end">'.number_format($beginAmount,2).'</td>
            </tr>
		';

		$q_mpbCategory = "SELECT * FROM masterfile_passbookcategory WHERE mpbc_status='active' order by mpbc_id asc";
		$r_mpbCategory = mysqli_query($confinance,$q_mpbCategory) or die(mysql_error());
		$d_mpbCategory = mysqli_num_rows($r_mpbCategory);
		if($d_mpbCategory > 0 ){
			while($d_mpbCategory = mysqli_fetch_assoc($r_mpbCategory)) {

				$mpbc_id 			= $d_mpbCategory['mpbc_id'];
				$mpbc_particular 	= strtoupper($d_mpbCategory['mpbc_particular']);

				$q_cibtcnt 	= "SELECT COUNT(*) FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and 
							cibt_mpbcID='$mpbc_id' and (cibt_periodDate between '$periodStart' and '$periodEnd') 
							order by cibt_mpbtID asc, cibt_mpbscID asc"; 
				$r_cibtcnt 	= mysqli_query($confinance,$q_cibtcnt) or die(mysql_error());
				$d_cibtcnt 	= mysqli_fetch_row($r_cibtcnt);

				if($d_cibtcnt[0] != 0){

					$q_mpbType = "SELECT * FROM masterfile_passbooktype WHERE mpbt_status='active' order by mpbt_id asc";
					$r_mpbType = mysqli_query($confinance,$q_mpbType) or die(mysql_error());
					$d_mpbType = mysqli_num_rows($r_mpbType);
					if($d_mpbType > 0 ){
						while($d_mpbType = mysqli_fetch_assoc($r_mpbType)) {

							$cibt_mpbtID 			= $d_mpbType['mpbt_id'];
							$mpbt_particular 	= strtoupper($d_mpbType['mpbt_particular']);


							$q_cibtsumcategory 	= "SELECT SUM(cibt_amount) FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and 
												cibt_mpbcID='$mpbc_id' and cibt_mpbtID='$mpbt_id' and 
												(cibt_periodDate between '$periodStart' and '$periodEnd') order by cibt_mpbscID asc"; 
							$r_cibtsumcategory 	= mysqli_query($confinance,$q_cibtsumcategory) or die(mysql_error());
							$d_cibtsumcategory 	= mysqli_fetch_row($r_cibtsumcategory);

							echo '
								<tr class="table-light">
				                    <td class="">TOTAL '.$mpbc_particular.'</td>
				                    <td class="text-end">'.number_format($d_cibtsumcategory[0],2).'</td>
				                </tr>
							';

							$q_cibtransaction 	= "SELECT DISTINCT(cibt_mpbscID) as mpbsc_id FROM cashinbank_transaction WHERE 
												ibt_mpbID='$mpbID' and cibt_mpbcID='$mpbc_id' and cibt_mpbtID='$mpbt_id' and 
												(cibt_periodDate between '$periodStart' and '$periodEnd') order by cibt_mpbscID asc";
							$r_cibtransaction 	= mysqli_query($confinance,$q_cibtransaction) or die(mysql_error());
							$d_cibtransaction	= mysqli_num_rows($r_cibtransaction);
							if($d_cibtransaction > 0 ){
								while($d_cibtransaction = mysqli_fetch_assoc($r_cibtransaction)) {

									$mpbsc_id 		= $d_cibtransaction['mpbsc_id'];
									// $cibt_mpbtID 	= $d_cibtransaction['cibt_mpbtID'];

									$q_mpbSubcategory 	= "SELECT * FROM masterfile_passbooksubcategory WHERE mpbsc_id='$mpbsc_id'";
									$r_mpbSubcategory 	= mysqli_query($confinance,$q_mpbSubcategory) or die(mysql_error());
									$d_mpbSubcategory 	= mysqli_num_rows($r_mpbSubcategory);
									if($d_mpbSubcategory > 0 ){
										while($d_mpbSubcategory = mysqli_fetch_assoc($r_mpbSubcategory)) {
											$mpbsc_particular = htmlspecialchars_decode($d_mpbSubcategory['mpbsc_particular'], ENT_QUOTES);
										}
									}else{
										$mpbsc_particular = "Error";
									}

									$q_cibtsum 	= "SELECT SUM(cibt_amount) FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and 
												cibt_mpbcID='$mpbc_id' and cibt_mpbscID='$mpbsc_id' and cibt_mpbtID='$mpbt_id' and 
												(cibt_periodDate between '$periodStart' and '$periodEnd') order by cibt_mpbscID asc"; 
									$r_cibtsum 	= mysqli_query($confinance,$q_cibtsum) or die(mysql_error());
									$d_cibtsum 	= mysqli_fetch_row($r_cibtsum);

									if($cibt_mpbtID == 1){

										$beginAmount = $beginAmount + $d_cibtsum[0];
										echo '
											<tr>
							                    <td class="">'.$mpbsc_particular.'</td>
							                    <td class="text-end">'.number_format($d_cibtsum[0],2).'</td>
							                </tr>
										';

									}else{
										$beginAmount = $beginAmount - $d_cibtsum[0];
										echo '
											<tr>
							                    <td class="">'.$mpbsc_particular.'</td>
							                    <td class="text-end">('.number_format($d_cibtsum[0],2).')</td>
							                </tr>
										';

									}

										

								}
							}





						}
					}else{
						echo '
							<tr>
			                    <td colspan="2" class="text-center">* no data found *</td>
			                </tr>
						';
					}


						

				}
					

			}
		}else{
			echo '
				<tr>
                    <td colspan="5" class="text-center">* no data found *</td>
                </tr>
			';
		}

		// $q_cibtransaction 	= "SELECT * FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and 
		// 					(cibt_periodDate between '$periodStart' and '$periodEnd') order by cibt_periodDate asc, cibt_createdAt asc";
		// $r_cibtransaction 	= mysqli_query($confinance,$q_cibtransaction) or die(mysql_error());
		// $d_cibtransaction	= mysqli_num_rows($r_cibtransaction);
		// if($d_cibtransaction > 0 ){
		// 	while($d_cibtransaction = mysqli_fetch_assoc($r_cibtransaction)) {

		// 		$cibt_id 			= $d_cibtransaction['cibt_id'];
		// 		$cibt_serial 		= $d_cibtransaction['cibt_serial'];
		// 		$cibt_periodDate 	= strtoupper(date('M d, Y', strtotime($d_cibtransaction['cibt_periodDate'])));
		// 		$cibt_mpbID 		= $d_cibtransaction['cibt_mpbID'];
		// 		$cibt_mpbtID 		= $d_cibtransaction['cibt_mpbtID'];
		// 		$cibt_mpbcID 		= $d_cibtransaction['cibt_mpbcID'];
		// 		$cibt_mpbscID 		= $d_cibtransaction['cibt_mpbscID'];
		// 		$cibt_status 		= $d_cibtransaction['cibt_status'];

		// 		$cibt_particular 	= htmlspecialchars_decode($d_cibtransaction['cibt_particular'], ENT_QUOTES);
		// 		$cibt_amount 		= $d_cibtransaction['cibt_amount'];
		// 		$cibt_createdBy 	= $d_cibtransaction['cibt_createdBy'];

		// 		$q_mpbType = "SELECT * FROM masterfile_passbooktype WHERE mpbt_id='$cibt_mpbtID'";
		// 		$r_mpbType = mysqli_query($confinance,$q_mpbType) or die(mysql_error());
		// 		$d_mpbType = mysqli_num_rows($r_mpbType);
		// 		if($d_mpbType > 0 ){
		// 			while($d_mpbType = mysqli_fetch_assoc($r_mpbType)) {
		// 				$mpbt_particular = strtoupper($d_mpbType['mpbt_particular']);
		// 			}
		// 		}else{
		// 			$mpbt_particular = "Error";
		// 		}

		// 		$q_mpbSubcategory 	= "SELECT * FROM masterfile_passbooksubcategory WHERE mpbsc_id='$cibt_mpbscID'";
		// 		$r_mpbSubcategory 	= mysqli_query($confinance,$q_mpbSubcategory) or die(mysql_error());
		// 		$d_mpbSubcategory 	= mysqli_num_rows($r_mpbSubcategory);
		// 		if($d_mpbSubcategory > 0 ){
		// 			while($d_mpbSubcategory = mysqli_fetch_assoc($r_mpbSubcategory)) {
		// 				$mpbsc_particular = htmlspecialchars_decode($d_mpbSubcategory['mpbsc_particular'], ENT_QUOTES);
		// 			}
		// 		}else{
		// 			$mpbsc_particular = "Error";
		// 		}

		// 		$q_mpbCategory = "SELECT * FROM masterfile_passbookcategory WHERE mpbc_id='$cibt_mpbcID'";
		// 		$r_mpbCategory = mysqli_query($confinance,$q_mpbCategory) or die(mysql_error());
		// 		$d_mpbCategory = mysqli_num_rows($r_mpbCategory);
		// 		if($d_mpbCategory > 0 ){
		// 			while($d_mpbCategory = mysqli_fetch_assoc($r_mpbCategory)) {
		// 				$mpbc_particular = strtoupper($d_mpbCategory['mpbc_particular']);
		// 			}
		// 		}else{
		// 			$mpbc_particular = "Error";
		// 		}

		// 		if($cibt_status === "active"){

		// 			if($cibt_mpbtID == 2){

		//             	$beginAmount = $beginAmount - $cibt_amount;
		//             	echo '
		// 	            	<tr>
		//                         <td>'.$cibt_periodDate.'</td>
		//                         <td>'.$mpbsc_particular.'</td>
		//                         <td class="text-end"></td>
		//                         <td class="text-end">('.number_format($cibt_amount,2).')</td>
		//                         <td class="text-end">'.number_format($beginAmount,2).'</td>
		//                     </tr>
		// 	            ';

		//             }else if($cibt_mpbtID == 1){

		//             	$beginAmount = $beginAmount + $cibt_amount;
		//             	echo '
		// 	            	<tr>
		//                         <td>'.$cibt_periodDate.'</td>
		//                         <td>'.$mpbsc_particular.'</td>
		//                         <td class="text-end">'.number_format($cibt_amount,2).'</td>
		//                         <td class="text-end"></td>
		//                         <td class="text-end">'.number_format($beginAmount,2).'</td>
		//                     </tr>
		// 	            ';

		//             }

		// 		}else{

		// 			if($cibt_mpbtID == 2){

		//             	$beginAmount = $beginAmount - $cibt_amount;
		//             	echo '
		// 	            	<tr>
		//                         <td>'.$cibt_periodDate.'</td>
		//                         <td>'.$mpbsc_particular.'</td>
		//                         <td class="text-end"></td>
		//                         <td class="text-end"><span class="badge rounded-pill bg-danger">'.number_format($cibt_amount,2).'</span></td>
		//                         <td class="text-end">'.number_format($beginAmount,2).'</td>
		//                     </tr>
		// 	            ';

		//             }else if($cibt_mpbtID == 1){

		//             	$beginAmount = $beginAmount + $cibt_amount;
		//             	echo '
		// 	            	<tr>
		//                         <td>'.$cibt_periodDate.'</td>
		//                         <td>'.$mpbsc_particular.'</td>
		//                         <td class="text-end"><span class="badge rounded-pill bg-success">'.number_format($cibt_amount,2).'</span></td>
		//                         <td class="text-end"></td>
		//                         <td class="text-end">'.number_format($beginAmount,2).'</td>
		//                     </tr>
		// 	            ';

		//             }

		// 		}

		// 	}

		// }else{

		// 	echo '
		// 		<tr>
        //             <td colspan="5" class="text-center">* no data found *</td>
        //         </tr>
		// 	';
		// }
		
		// $q_cibtransaction 	= "SELECT * FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and 
		// 					(cibt_periodDate between '$periodStart' and '$periodEnd') order by cibt_periodDate asc, cibt_createdAt asc";
		// $r_cibtransaction 	= mysqli_query($confinance,$q_cibtransaction) or die(mysql_error());
		// $d_cibtransaction	= mysqli_num_rows($r_cibtransaction);
		// if($d_cibtransaction > 0 ){
		// 	while($d_cibtransaction = mysqli_fetch_assoc($r_cibtransaction)) {

		// 		$cibt_id 			= $d_cibtransaction['cibt_id'];
		// 		$cibt_serial 		= $d_cibtransaction['cibt_serial'];
		// 		$cibt_periodDate 	= strtoupper(date('M d, Y', strtotime($d_cibtransaction['cibt_periodDate'])));
		// 		$cibt_mpbID 		= $d_cibtransaction['cibt_mpbID'];
		// 		$cibt_mpbtID 		= $d_cibtransaction['cibt_mpbtID'];
		// 		$cibt_mpbcID 		= $d_cibtransaction['cibt_mpbcID'];
		// 		$cibt_mpbscID 		= $d_cibtransaction['cibt_mpbscID'];
		// 		$cibt_status 		= $d_cibtransaction['cibt_status'];

		// 		$cibt_particular 	= htmlspecialchars_decode($d_cibtransaction['cibt_particular'], ENT_QUOTES);
		// 		$cibt_amount 		= $d_cibtransaction['cibt_amount'];
		// 		$cibt_createdBy 	= $d_cibtransaction['cibt_createdBy'];

		// 		$q_mpbType = "SELECT * FROM masterfile_passbooktype WHERE mpbt_id='$cibt_mpbtID'";
		// 		$r_mpbType = mysqli_query($confinance,$q_mpbType) or die(mysql_error());
		// 		$d_mpbType = mysqli_num_rows($r_mpbType);
		// 		if($d_mpbType > 0 ){
		// 			while($d_mpbType = mysqli_fetch_assoc($r_mpbType)) {
		// 				$mpbt_particular = strtoupper($d_mpbType['mpbt_particular']);
		// 			}
		// 		}else{
		// 			$mpbt_particular = "Error";
		// 		}

		// 		$q_mpbSubcategory 	= "SELECT * FROM masterfile_passbooksubcategory WHERE mpbsc_id='$cibt_mpbscID'";
		// 		$r_mpbSubcategory 	= mysqli_query($confinance,$q_mpbSubcategory) or die(mysql_error());
		// 		$d_mpbSubcategory 	= mysqli_num_rows($r_mpbSubcategory);
		// 		if($d_mpbSubcategory > 0 ){
		// 			while($d_mpbSubcategory = mysqli_fetch_assoc($r_mpbSubcategory)) {
		// 				$mpbsc_particular = htmlspecialchars_decode($d_mpbSubcategory['mpbsc_particular'], ENT_QUOTES);
		// 			}
		// 		}else{
		// 			$mpbsc_particular = "Error";
		// 		}

		// 		$q_mpbCategory = "SELECT * FROM masterfile_passbookcategory WHERE mpbc_id='$cibt_mpbcID'";
		// 		$r_mpbCategory = mysqli_query($confinance,$q_mpbCategory) or die(mysql_error());
		// 		$d_mpbCategory = mysqli_num_rows($r_mpbCategory);
		// 		if($d_mpbCategory > 0 ){
		// 			while($d_mpbCategory = mysqli_fetch_assoc($r_mpbCategory)) {
		// 				$mpbc_particular = strtoupper($d_mpbCategory['mpbc_particular']);
		// 			}
		// 		}else{
		// 			$mpbc_particular = "Error";
		// 		}

		// 		if($cibt_status === "active"){

		// 			if($cibt_mpbtID == 2){

		//             	$beginAmount = $beginAmount - $cibt_amount;
		//             	echo '
		// 	            	<tr>
		//                         <td>'.$cibt_periodDate.'</td>
		//                         <td>'.$mpbsc_particular.'</td>
		//                         <td class="text-end"></td>
		//                         <td class="text-end">('.number_format($cibt_amount,2).')</td>
		//                         <td class="text-end">'.number_format($beginAmount,2).'</td>
		//                     </tr>
		// 	            ';

		//             }else if($cibt_mpbtID == 1){

		//             	$beginAmount = $beginAmount + $cibt_amount;
		//             	echo '
		// 	            	<tr>
		//                         <td>'.$cibt_periodDate.'</td>
		//                         <td>'.$mpbsc_particular.'</td>
		//                         <td class="text-end">'.number_format($cibt_amount,2).'</td>
		//                         <td class="text-end"></td>
		//                         <td class="text-end">'.number_format($beginAmount,2).'</td>
		//                     </tr>
		// 	            ';

		//             }

		// 		}else{

		// 			if($cibt_mpbtID == 2){

		//             	$beginAmount = $beginAmount - $cibt_amount;
		//             	echo '
		// 	            	<tr>
		//                         <td>'.$cibt_periodDate.'</td>
		//                         <td>'.$mpbsc_particular.'</td>
		//                         <td class="text-end"></td>
		//                         <td class="text-end"><span class="badge rounded-pill bg-danger">'.number_format($cibt_amount,2).'</span></td>
		//                         <td class="text-end">'.number_format($beginAmount,2).'</td>
		//                     </tr>
		// 	            ';

		//             }else if($cibt_mpbtID == 1){

		//             	$beginAmount = $beginAmount + $cibt_amount;
		//             	echo '
		// 	            	<tr>
		//                         <td>'.$cibt_periodDate.'</td>
		//                         <td>'.$mpbsc_particular.'</td>
		//                         <td class="text-end"><span class="badge rounded-pill bg-success">'.number_format($cibt_amount,2).'</span></td>
		//                         <td class="text-end"></td>
		//                         <td class="text-end">'.number_format($beginAmount,2).'</td>
		//                     </tr>
		// 	            ';

		//             }

		// 		}

		// 	}

		// }else{

		// 	echo '
		// 		<tr>
        //             <td colspan="5" class="text-center">* no data found *</td>
        //         </tr>
		// 	';
		// }

		echo '*+*+*'.number_format($beginAmount,2).'*+*+*'.$beginAmount;

	}


	if($master_key === 'idmasterfileendingbalancepostingconfirmationEvent'){

		$mpbID 			= $_POST['mpbID'];
		$listofMonth 	= $_POST['listofMonth'];
		$listofYear 	= $_POST['listofYear'];
		$closeAmount 	= $_POST['closeAmount'];
		$periodStart 	= date('Y-m-d', strtotime($listofYear.'-'.$listofMonth.'-01'));
		$periodEnd 		= date('Y-m-t', strtotime($periodStart));

		$q_endingbalcnt = "SELECT COUNT(*) FROM cashinbank_mendingbalance WHERE cibbal_mpbID='$mpbID' and cibbal_closedDate='$periodEnd'"; 
		$r_endingbalcnt = mysqli_query($confinance,$q_endingbalcnt) or die(mysql_error());
		$d_endingbalcnt = mysqli_fetch_row($r_endingbalcnt);

		if($d_endingbalcnt[0] == 0){
			$mpb_serial 	= 'cibbal'.substr(uniqid(), 5, 8);
			$q_inendingbal 	= "INSERT INTO cashinbank_mendingbalance VALUES(null,'$mpb_serial','$mpbID','$periodEnd',
							'$closeAmount','$cibt_createdBy','$cibt_createdAt','$cibt_modifiedBy','$cibt_modifiedAt')";
			$r_inendingbal 	= mysqli_query($confinance,$q_inendingbal) or die(mysql_error());
		}else{
			$q_upendingbal 	= "UPDATE cashinbank_mendingbalance SET cibbal_amount='$closeAmount', cibbal_modifiedBy='$cibt_modifiedBy', 
							cibbal_modifiedAt='$cibt_modifiedAt' WHERE cibbal_mpbID='$mpbID' and periodEnd='$periodEnd'";
			$r_upendingbal 	= mysqli_query($confinance,$q_upendingbal) or die(mysql_error());
		}

		$q_upcibtransaction = "UPDATE cashinbank_transaction SET cibt_status='posted', cibt_modifiedBy='$cibt_modifiedBy', 
							cibt_modifiedAt='$cibt_modifiedAt' WHERE cibt_mpbID='$mpbID' and 
							(cibt_periodDate between '$periodStart' and '$periodEnd')";
		$r_upcibtransaction = mysqli_query($confinance,$q_upcibtransaction) or die(mysql_error());
		echo "Successfully Posted";

	}



	include("conn_close.php");
	
 ?>