<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$configCategory = $_SESSION['config_category'];
	$brfh_createdBy 	= $_SESSION['hris_EmpID'];
	$brfh_createdAt 	= date('Y/m/d H:i:s');
	$brfh_modifiedBy 	= $_SESSION['hris_EmpID'];
	$brfh_modifiedAt	= date('Y/m/d H:i:s');
	$bcurrentDate 	= date('Y-m-d');
	$bcurrentMonth 	= date('m');
	$bcurrentYear 	= date('Y');
	$bcurrentbranch = $_SESSION['branch_id'];
	$bcurrentcompID = $_SESSION['company_id'];
	$bcurrentdepID 	= $_SESSION['hris_departmentID'];
	
	$bcurrentmonthY = date('Y-m', strtotime($bcurrentYear.'-'.$bcurrentMonth));

	// DATE_FORMAT(date_column, '%d-%m-%Y')

	if($master_key === 'listofmasterfileapprovedbudget'){

		$bmh_id 		= 0;
		$appcounter 	= 0;
		$brfibmaID 		= 0;
		$oaremaingcontingency 	= 0;
		$totalapproveReuest 	= 0;
		$q_bmonthheader = "SELECT * FROM budget_monthheader WHERE bmh_compID='$bcurrentcompID' and bmh_branchID='$bcurrentbranch' and 
						bmh_modifiedBy='$brfh_modifiedBy' and bmh_month='$bcurrentMonth' and bmh_year='$bcurrentYear' and bmh_status='approved'";
		$r_bmonthheader = mysqli_query($confinance,$q_bmonthheader) or die(mysql_error());
		$d_bmonthheader = mysqli_num_rows($r_bmonthheader);
		if($d_bmonthheader > 0 ){
			while($d_bmonthheader = mysqli_fetch_assoc($r_bmonthheader)) {

				$bmh_id 		= $d_bmonthheader['bmh_id'];

				$q_lbcategory 	= "SELECT DISTINCT(bma.bma_mbcID), mbc.mbc_particular, mbc.mbc_description FROM budget_monthallocation as bma, 
								masterfile_budgetcategory as mbc WHERE bma.bma_mbcID=mbc.mbc_id and bma.bma_bmhID='$bmh_id' 
								order by mbc.mbc_rank asc, mbc.mbc_id asc";
				$r_lbcategory 	= mysqli_query($confinance,$q_lbcategory) or die(mysql_error());
				$d_lbcategory 	= mysqli_num_rows($r_lbcategory);
				if($d_lbcategory > 0 ){
					while($d_lbcategory = mysqli_fetch_assoc($r_lbcategory)) {
						
						$bma_mbcID 			= $d_lbcategory['bma_mbcID'];
						$mbc_particular 	= $d_lbcategory['mbc_particular'];
						$mbc_description 	= $d_lbcategory['mbc_description'];
						if($mbc_description != ""){
							$mbc_particular = $mbc_particular.' ('.$mbc_description.')';
						}

						$q_bmalloaction = "SELECT * FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and bma_mbcID='$bma_mbcID'";
						$r_bmalloaction = mysqli_query($confinance,$q_bmalloaction) or die(mysql_error());
						$d_bmalloaction = mysqli_num_rows($r_bmalloaction);
						if($d_bmalloaction > 0 ){
							while($d_bmalloaction = mysqli_fetch_assoc($r_bmalloaction)) {
								$bma_id 			= $d_bmalloaction['bma_id'];
								$bma_description 	= htmlspecialchars_decode($d_bmalloaction['bma_description'], ENT_QUOTES);
							}
						}else{
							$bma_id 			= 0;
							$bma_description 	= "";
						}

						$q_lballsum = "SELECT IFNULL(SUM(bma_quantity*bma_unitprice),0) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and 
									bma_mbcID='$bma_mbcID' and bma_status='approved'"; 
						$r_lballsum = mysqli_query($confinance,$q_lballsum) or die(mysql_error());
						$d_lballsum = mysqli_fetch_row($r_lballsum);

						if($bma_mbcID == 17){
							$oaremaingcontingency 	= $d_lballsum[0];
							$brfibmaID 				= $bma_id;
						}

						if($d_lballsum[0] != 0){

							$q_lballcnt = "SELECT COUNT(*) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and bma_mbcID='$bma_mbcID' 
						    			and bma_status='approved' order by bma_id asc"; 
							$r_lballcnt = mysqli_query($confinance,$q_lballcnt) or die(mysql_error());
							$d_lballcnt = mysqli_fetch_row($r_lballcnt);

							$appcounter = $appcounter + 1;

							if($d_lballcnt[0] >= 2){
								$hcolspan = 4;
							}else{
								$hcolspan = 7;
							}

							echo '
								<tr class="table-primary">
									<td colspan="'.$hcolspan.'" style="vertical-align: middle;">
				                        <div class="d-flex gap-2 align-items-center">
				                            <div class="flex-grow-1">
				                                '.$mbc_particular.'
				                            </div>
				                        </div>
				                    </td>
				                    ';

				                    if($d_lballcnt[0] >= 2){

				                    	$headerrbalance = 0;
				                    	$q_rformtamount = "SELECT IFNULL(SUM(brfi_actualprice),0) FROM budget_monthallocation as bma, budget_rfitem as brfi 
				                    					WHERE bma.bma_mbcID='$bma_mbcID' and brfi.brfi_bmaID=bma.bma_id and bma.bma_bmhID='$bmh_id'"; 
										$r_rformtamount = mysqli_query($confinance,$q_rformtamount) or die(mysql_error());
										$d_rformtamount = mysqli_fetch_row($r_rformtamount);
										$headerrbalance = round($d_lballsum[0],2) - round($d_rformtamount[0],2);

				                    	echo '
						                    <td colspan="3" style="vertical-align: middle;">
						                        <div class="d-flex gap-2 align-items-center">
						                            <div class="flex-grow-1 text-end">
						                                <a href="#multiple" class="btn btn-primary btn-sm me-2" 
						                                	id="multiplerequestForm*#*#*">Multi-RF
						                                </a> 
						                                R-BAL: '.number_format($headerrbalance,2).'
						                            </div>
						                        </div>
						                    </td>
					                    ';

				                    }

				            echo '
				                </tr>
				            ';

						    $q_lballocation = "SELECT * FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and bma_mbcID='$bma_mbcID' 
						    				order by bma_id asc";
							$r_lballocation = mysqli_query($confinance,$q_lballocation) or die(mysql_error());
							$d_lballocation = mysqli_num_rows($r_lballocation);
							if($d_lballocation > 0 ){
								while($d_lballocation = mysqli_fetch_assoc($r_lballocation)) {

									$indiremainingbdget = 0;
									$bma_id 			= $d_lballocation['bma_id'];
									$bma_mbyID 			= $d_lballocation['bma_mbyID'];
									$bma_description 	= htmlspecialchars_decode($d_lballocation['bma_description'], ENT_QUOTES);
									$bma_quantity 		= $d_lballocation['bma_quantity'];
									$bma_unitprice 		= $d_lballocation['bma_unitprice'];
									$bma_status 		= $d_lballocation['bma_status'];
									$bma_total 			= $bma_quantity * $bma_unitprice;

									$q_rfheadercnt 	= "SELECT COUNT(*) FROM budget_rfitem WHERE brfi_bmaID='$bma_id'"; 
									$r_rfheadercnt 	= mysqli_query($confinance,$q_rfheadercnt) or die(mysql_error());
									$d_rfheadercnt 	= mysqli_fetch_row($r_rfheadercnt);

									// $q_rfheadercnt 	= "SELECT COUNT(*) FROM budget_rfitem WHERE brfi_bmaID='$bma_id'"; 
									// $r_rfheadercnt 	= mysqli_query($confinance,$q_rfheadercnt) or die(mysql_error());
									// $d_rfheadercnt 	= mysqli_fetch_row($r_rfheadercnt);
									
									$q_pendingbrfheader = "SELECT * FROM budget_rfheader WHERE brfh_bmaID='$bma_id' and brfh_status='pending'";
									$r_pendingbrfheader = mysqli_query($confinance,$q_pendingbrfheader) or die(mysql_error());
									$d_pendingbrfheader = mysqli_num_rows($r_pendingbrfheader);
									if($d_pendingbrfheader > 0 ){
										while($d_pendingbrfheader = mysqli_fetch_assoc($r_pendingbrfheader)) {
											$brfh_id 	= $d_pendingbrfheader['brfh_id'];
										}
									}else{
										$brfh_id = 0;
									}


									$q_tcontingency = "SELECT IFNULL(SUM(brfi_actualprice),0) FROM budget_rfitem WHERE brfi_bmaID='$bma_id' and 
													brfi_status NOT IN ('disapproved','cancelled')"; 
									$r_tcontingency = mysqli_query($confinance,$q_tcontingency) or die(mysql_error());
									$d_tcontingency = mysqli_fetch_row($r_tcontingency);
									$indiremainingbdget = round($bma_total,2) - round($d_tcontingency[0],2);
									$totalapproveReuest = $totalapproveReuest + round($d_tcontingency[0],2);

									$q_btransaction = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$bma_mbyID'";
									$r_btransaction = mysqli_query($confinance,$q_btransaction) or die(mysql_error());
									$d_btransaction = mysqli_num_rows($r_btransaction);
									if($d_btransaction > 0 ){
										while($d_btransaction = mysqli_fetch_assoc($r_btransaction)) {
											$mby_particular = $d_btransaction['mby_particular'];
										}
									}else{
										$mby_particular = "UNKNOWN";
									}

									echo '
										<tr>
											<td style="vertical-align: middle;">
						                        <div class="d-flex gap-2 align-items-center">
						                            <div class="flex-grow-1" >
						                                '.$bma_description.'
						                            </div>
						                        </div>
						                    </td>
						                    <td style="vertical-align: middle;">
						                        <div class="d-flex gap-2 align-items-center">
						                            <div class="flex-grow-1 text-center">
						                                '.$mby_particular.'
						                            </div>
						                        </div>
						                    </td>

						                ';

						                if($bma_status === "approved"){

						                	echo '

							                	<td style="vertical-align: middle;">
								                    <div class="gap-2 align-items-center">
							                        	<div class="hstack gap-1">';

							                        		echo '

							                        			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bma_description.', Request Form">
										                            <button type="button" class="btn btn-success btn-label right rounded-pill" 
									                                	id="requestForm*#*#*'.
									                                	$bma_id.'*#*#*'.
									                                	$bma_description.'*#*#*'.
									                                	number_format($bma_total,2).'*#*#*'.
									                                	round($indiremainingbdget,2).'*#*#*'.
									                                	$mby_particular.'*#*#*'.
									                                	$brfh_id.'*#*#*'.
									                                	round($indiremainingbdget,2).'">
									                                	<i class="ri-article-line label-icon align-middle rounded-pill"></i> RF
									                                </button>
										                        </div>

							                        		';

							                        		if($d_rfheadercnt[0] != 0){

							                        			echo '

										                        	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Details of Request Form">
											                            <button type="button" class="btn btn-primary btn-label right rounded-pill" 
										                                	id="detailsofrequestForm*#*#*'.
										                                	$bma_id.'*#*#*'.
										                                	$bma_description.'*#*#*'.
										                                	number_format($bma_total,2).'*#*#*'.
										                                	round($indiremainingbdget,2).'*#*#*'.
										                                	$mby_particular.'*#*#*'.
										                                	$brfh_id.'*#*#*'.
										                                	round($indiremainingbdget,2).'">
										                                	<i class="ri-check-line label-icon align-middle rounded-pill"></i> Details
										                                </button>
											                        </div>

										                        ';

							                        		}
									                        
									                        echo '
						                                </div>
								                    </div>
								                </td>
					                    	';


						                }else{

						                	echo '

							                	<td style="vertical-align: middle;">
								                    <div class="gap-2 align-items-center">
							                        	<div class="hstack gap-3">';

							                        		echo '

							                        			<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$bma_description.', Disapproved Allocation">
										                            <button type="button" class="btn btn-danger btn-label right rounded-pill" 
									                                	id="disapprovedRF*#*#*'.
									                                	$bma_id.'*#*#*'.
									                                	$bma_description.'*#*#*'.
									                                	number_format($bma_total,2).'*#*#*'.
									                                	round($indiremainingbdget,2).'*#*#*'.
									                                	$mby_particular.'*#*#*'.
									                                	$brfh_id.'*#*#*'.
									                                	round($indiremainingbdget,2).'">
									                                	<i class="ri-thumb-down-line label-icon align-middle rounded-pill"></i> Disappr.
									                                </button>
										                        </div>

							                        		';
									                        
									                        echo '
						                                </div>
								                    </div>
								                </td>
					                    	';

						                }


							                
						                echo '

						                    <td style="vertical-align: middle;">
						                        <div class="d-flex gap-2 align-items-center">
						                            <div class="flex-grow-1 text-center">
						                                '.$bma_quantity.'
						                            </div>
						                        </div>
						                    </td>

						                    <td style="vertical-align: middle;">
						                        <div class="d-flex gap-2 align-items-center">
						                            <div class="flex-grow-1 text-end">
						                                '.number_format($bma_unitprice,2).'
						                            </div>
						                        </div>
						                    </td>
						                    <td style="vertical-align: middle;">
						                        <div class="d-flex gap-2 align-items-center">
						                            <div class="flex-grow-1 text-end">
						                                '.number_format($bma_total,2).'
						                            </div>
						                        </div>
						                    </td>
						                ';

						                if($brfh_id != 0){

						                	echo '
							                	<td style="vertical-align: middle;">
							                        <div class="d-flex gap-2 align-items-center">
							                            <div class="flex-grow-1 text-end">
							                                <span class="badge badge-pill bg-secondary" data-bs-toggle="tooltip" data-bs-placement="top" title="pending RequestForm"> </span>
							                                '.number_format($indiremainingbdget,2).'
							                            </div>
							                        </div>
							                    </td>
							                ';

						                }else{

						                	echo '
							                	<td style="vertical-align: middle;">
							                        <div class="d-flex gap-2 align-items-center">
							                            <div class="flex-grow-1 text-end">
							                                '.number_format($indiremainingbdget,2).'
							                            </div>
							                        </div>
							                    </td>
							                ';

						                }
							                

						            echo '
						                </tr>
						            ';

						            // <td style="vertical-align: middle;" class="text-end">
					                //     <div class="hstack gap-2 justify-content-center">
			                        //         <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="">
			                        //         	<i class="ri-check-line align-middle text-success"></i>
			                        //     	</button>
			                        //         <button type="button" class="btn btn-link p-0 fs-lg stretched-link shadow-none" id="">
			                        //             <i class="ri-close-line align-middle text-danger"></i>
			                        //         </button>
			                        //     </div>
			                        // </td>

								}
							}


						}
						
					}
				}

			}
		}

				
		if($appcounter == 0){

			echo '
            	<td style="vertical-align: middle;" colspan="7">
                    <div class="d-flex gap-2 align-items-center">
                        <div class="flex-grow-1 text-center">
                            <span class="badge badge-pill bg-primary"> </span> No Budget Allocation * Alteration Status * For Approval Status <span class="badge badge-pill bg-primary"> </span>
                        </div>
                    </div>
                </td>
            ';

		}

		$tRBalance 	= 0;
		$q_lbtotal 	= "SELECT IFNULL(SUM(bma_quantity*bma_unitprice),0) FROM budget_monthallocation WHERE bma_bmhID='$bmh_id' and bma_status='approved'"; 
		$r_lbtotal 	= mysqli_query($confinance,$q_lbtotal) or die(mysql_error());
		$d_lbtotal 	= mysqli_fetch_row($r_lbtotal);

		$tRBalance 	= round($d_lbtotal[0],2) - round($totalapproveReuest,2);

		echo '*+*+*'.number_format($tRBalance,2);
		echo '*+*+*'.round($oaremaingcontingency,2);
		echo '*+*+*'.$brfibmaID;

	}


	if($master_key === 'modalindirequestformConfirmationEvent'){

		$brfh_id 				= $_POST['brfh_id'];
		$brfh_mbyID 			= $_POST['brfh_mbyID'];
		$brfh_bmaID 			= $_POST['brfh_bmaID'];
		$brfh_purpose 			= htmlspecialchars($_POST['brfh_purpose'], ENT_QUOTES);
		$brfh_supplier 			= htmlspecialchars($_POST['brfh_supplier'], ENT_QUOTES);
		$brfh_supplieraddress 	= htmlspecialchars($_POST['brfh_supplieraddress'], ENT_QUOTES);
		$brfh_appointment 		= date('Y-m-d', strtotime($_POST['brfh_appointment']));
		$brfh_serial 			= 'brfh'.substr(uniqid(), 5, 8);
		$requestformaction 		= $_POST['requestformaction'];
		

		if($brfh_id == 0){

			$q_rfheadercnt 	= "SELECT COUNT(*) FROM budget_rfheader WHERE brfh_bmaID='$brfh_bmaID' and brfh_status='pending'"; 
			$r_rfheadercnt 	= mysqli_query($confinance,$q_rfheadercnt) or die(mysql_error());
			$d_rfheadercnt 	= mysqli_fetch_row($r_rfheadercnt);

			if($d_rfheadercnt[0] == 0){

				$q_inrfheader 	= "INSERT INTO budget_rfheader VALUES(null,'$brfh_serial','$bcurrentcompID','$bcurrentbranch','$bcurrentdepID',
								'$brfh_appointment','$brfh_bmaID','$brfh_purpose','$brfh_mbyID','$brfh_supplier','$brfh_supplieraddress','0','',
								'$requestformaction','pending','$brfh_createdBy','$brfh_createdAt','$brfh_modifiedBy','$brfh_modifiedAt','0',
								'0000-00-00 00:00:00')";
				$r_inrfheader 	= mysqli_query($confinance,$q_inrfheader) or die(mysql_error());
				$brfh_id 		= mysqli_insert_id($confinance);
				echo "success*+*+*".$brfh_id;

			}else{

				echo "duplicate*+*+*".$brfh_id;

			}

		}else{

			$q_uprfheader  	= "UPDATE budget_rfheader SET brfh_appointment='$brfh_appointment', brfh_purpose='$brfh_purpose', 
							brfh_mbyID='$brfh_mbyID', brfh_supplier='$brfh_supplier', brfh_supplieraddress='$brfh_supplieraddress', 
							brfh_modifiedBy='$brfh_modifiedBy', brfh_modifiedAt='$brfh_modifiedAt', brfh_requestType='$requestformaction' 
							WHERE brfh_id='$brfh_id'";
			$r_uprfheader 	= mysqli_query($confinance,$q_uprfheader) or die(mysql_error());
			echo "altered*+*+*".$brfh_id;

		}
		$_SESSION['brfha_brfhID'] = $brfh_id;
	}

	if($master_key === 'requestforrfheaderdetails'){

		$brfh_id 		= $_POST['rfheaderID'];
		$budgetPayment 	= $_POST['budgetPayment'];
		
		$q_brfheader = "SELECT * FROM budget_rfheader WHERE brfh_id='$brfh_id' and brfh_status='pending'";
		$r_brfheader = mysqli_query($confinance,$q_brfheader) or die(mysql_error());
		$d_brfheader = mysqli_num_rows($r_brfheader);
		if($d_brfheader > 0 ){
			while($d_brfheader = mysqli_fetch_assoc($r_brfheader)) {

				$brfh_id 		= $d_brfheader['brfh_id'];
				$brfh_purpose 	= trim(htmlspecialchars_decode($d_brfheader['brfh_purpose'], ENT_QUOTES));
				$brfh_supplier 	= trim(htmlspecialchars_decode($d_brfheader['brfh_supplier'], ENT_QUOTES));
				$brfh_supplieraddress = trim(htmlspecialchars_decode($d_brfheader['brfh_supplieraddress'], ENT_QUOTES));
				$brfh_appointment = date('d M, Y', strtotime($d_brfheader['brfh_appointment']));

				$brfh_mbyID 	= $d_brfheader['brfh_mbyID'];
				$q_motransaction = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$brfh_mbyID'";
				$r_motransaction = mysqli_query($confinance,$q_motransaction) or die(mysql_error());
				$d_motransaction = mysqli_num_rows($r_motransaction);
				if($d_motransaction > 0 ){
					while($d_motransaction = mysqli_fetch_assoc($r_motransaction)) {
						$mby_particular = strtoupper(trim($d_motransaction['mby_particular']));
					}
				}else{
					$mby_particular = "No Available Payment Category";
				}

			}
		}else{

			$brfh_id 				= 0;
			$brfh_appointment 		= date('d M, Y');
			$brfh_purpose 			= "";
			$brfh_supplier 			= "";
			$brfh_supplieraddress 	= "";
			$mby_particular 		= $budgetPayment;

		}

		echo $brfh_id.'*+*+*'.
		$brfh_appointment.'*+*+*'.
		$brfh_purpose.'*+*+*'.
		$brfh_supplier.'*+*+*'.
		$brfh_supplieraddress.'*+*+*'.
		$mby_particular;

	}


	if($master_key === 'listofrfheaderinformations'){

		$brfh_id 	= $_POST['rfheaderID'];
		$q_brfheader = "SELECT * FROM budget_rfheader WHERE brfh_id='$brfh_id'";
		$r_brfheader = mysqli_query($confinance,$q_brfheader) or die(mysql_error());
		$d_brfheader = mysqli_num_rows($r_brfheader);
		if($d_brfheader > 0 ){
			while($d_brfheader = mysqli_fetch_assoc($r_brfheader)) {

				$brfh_id 		= $d_brfheader['brfh_id'];
				$brfh_purpose 	= htmlspecialchars_decode($d_brfheader['brfh_purpose'], ENT_QUOTES);
				$brfh_supplier 	= htmlspecialchars_decode($d_brfheader['brfh_supplier'], ENT_QUOTES);
				$brfh_supplieraddress = htmlspecialchars_decode($d_brfheader['brfh_supplieraddress'], ENT_QUOTES);
				$brfh_appointment 	= date('M d, Y', strtotime($d_brfheader['brfh_appointment']));
				$brfh_modifiedAt 	= date('M d, Y h:iA', strtotime($d_brfheader['brfh_modifiedAt']));
				$requestFormYear 	= date('Ym', strtotime($d_brfheader['brfh_modifiedAt']));

				$brfh_mbyID 	= $d_brfheader['brfh_mbyID'];
				$q_motransaction = "SELECT * FROM masterfile_budgetpayment WHERE mby_id='$brfh_mbyID'";
				$r_motransaction = mysqli_query($confinance,$q_motransaction) or die(mysql_error());
				$d_motransaction = mysqli_num_rows($r_motransaction);
				if($d_motransaction > 0 ){
					while($d_motransaction = mysqli_fetch_assoc($r_motransaction)) {
						$mby_particular = strtoupper(trim($d_motransaction['mby_particular']));
					}
				}else{
					$mby_particular = "UNKNOWN";
				}

			}
		}else{

			$brfh_id 				= 0;
			$brfh_appointment 		= date('d M, Y');
			$brfh_purpose 			= "";
			$brfh_supplier 			= "";
			$brfh_supplieraddress 	= "";
			$mby_particular 		= "";
			$brfh_modifiedAt 		= date('M d, Y h:iA');
			$requestFormYear 		= date('Ym');

		}

		echo $requestFormYear.'-'.str_pad($brfh_id, 8, '0', STR_PAD_LEFT).'*+*+*'.
		strtoupper($brfh_appointment).'*+*+*'.
		$brfh_purpose.'*+*+*'.
		strtoupper($brfh_supplier).'*+*+*'.
		$brfh_supplieraddress.'*+*+*'.
		$mby_particular.'*+*+*'.
		strtoupper($brfh_modifiedAt);

	}

	if($master_key === 'modalrequestformnewItemConfirmationEvent'){

		$brfi_id 			= $_POST["brfi_id"];
		$brfh_id 			= $_POST["brfh_id"];
		$brfh_bmaID 		= $_POST["brfh_bmaID"];
		$brfi_particular 	= trim(htmlspecialchars($_POST["brfi_particular"], ENT_QUOTES));
		$brfi_quantity 		= $_POST["brfi_quantity"];
		$brfi_units 		= $_POST["brfi_units"];
		$brfi_unitprice 	= $_POST["brfi_unitprice"];
		$brfi_totalAmount 	= $brfi_quantity * round($brfi_unitprice,2);
		$brfi_serial 		= 'rfi'.substr(uniqid(), 5, 8);
		$brfi_traptype 		= $_POST["brfi_traptype"];

		if($brfi_id == 0){

			$q_brequestRfItem 	= "SELECT COUNT(*) FROM budget_rfitem WHERE Ucase(brfi_particular)='$brfi_particular' and 
								brfi_brfhID='$brfh_id' and brfi_quantity='$brfi_quantity' and brfi_unitprice='$brfi_unitprice' 
								and brfi_units='$brfi_units'"; 
			$r_brequestRfItem 	= mysqli_query($confinance,$q_brequestRfItem) or die(mysql_error());
			$d_brequestRfItem 	= mysqli_fetch_row($r_brequestRfItem);

			if($d_brequestRfItem[0] == 0){

				$q_inrfItem = "INSERT INTO budget_rfitem VALUES(null,'$brfi_serial','$brfh_bmaID','$brfh_id','$brfi_particular','$brfi_quantity',
							'$brfi_units','$brfi_unitprice','$brfi_totalAmount','$brfi_totalAmount','$brfi_traptype','pending','$brfh_createdBy',
							'$brfh_createdAt','$brfh_modifiedBy','$brfh_modifiedAt')";
				$r_inrfItem = mysqli_query($confinance,$q_inrfItem) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_uprfItem = "UPDATE budget_rfitem SET brfi_particular='$brfi_particular', brfi_quantity='$brfi_quantity', brfi_units='$brfi_units', 
						brfi_totalAmount='$brfi_totalAmount', brfi_actualprice='$brfi_totalAmount', brfi_unitprice='$brfi_unitprice', 
						brfi_modifiedBy='$brfh_modifiedBy', brfi_modifiedAt='$brfh_modifiedAt' WHERE brfi_id='$brfi_id'";
			$r_uprfItem = mysqli_query($confinance,$q_uprfItem) or die(mysql_error());
			echo "altered";

		}

	}



	if($master_key === 'listofrequestiteminformation'){

		$brfi_brfhID 	= $_POST['brfi_brfhID'];
		$brfh_bmaID 	= $_POST['brfh_bmaID'];


		// $budgetRFBudget = round($_POST['budgetRFBudget'],2);
		$remainingBdget = 0;
		$budgetgTotal 	= 0;
		$rfitemcounter 	= 0;

		$q_lballsum = "SELECT IFNULL(SUM(bma_quantity*bma_unitprice),0) FROM budget_monthallocation WHERE bma_id='$brfh_bmaID' and bma_status='approved'"; 
		$r_lballsum = mysqli_query($confinance,$q_lballsum) or die(mysql_error());
		$d_lballsum = mysqli_fetch_row($r_lballsum);

		$budgetRFBudget = $d_lballsum[0];

		$totalrequestbd = 0;
		// $q_brfheader = "SELECT * FROM budget_rfheader WHERE brfh_bmaID='$brfh_bmaID' and brfh_status NOT IN ('disapproved','cancelled')";
		$q_brfheader = "SELECT * FROM budget_rfheader WHERE brfh_bmaID='$brfh_bmaID'";
		$r_brfheader = mysqli_query($confinance,$q_brfheader) or die(mysql_error());
		$d_brfheader = mysqli_num_rows($r_brfheader);
		if($d_brfheader > 0 ){
			while($d_brfheader = mysqli_fetch_assoc($r_brfheader)) {

				$brfh_id 		= $d_brfheader['brfh_id'];
				$q_totalrequest = "SELECT * FROM budget_rfitem WHERE brfi_brfhID='$brfh_id' and 
								brfi_status NOT IN ('disapproved','cancelled') order by brfi_id asc";
				$r_totalrequest = mysqli_query($confinance,$q_totalrequest) or die(mysql_error());
				$d_totalrequest = mysqli_num_rows($r_totalrequest);
				if($d_totalrequest > 0 ){
					while($d_totalrequest = mysqli_fetch_assoc($r_totalrequest)) {
						$tbrfi_unitprice 	= round($d_totalrequest['brfi_unitprice'],2);
						$tbrfi_actualprice 	= round($d_totalrequest['brfi_actualprice'],2);
						$totalrequestbd 	= $totalrequestbd + $tbrfi_actualprice;
					}
				}

			}
		}

		$q_budgetrfitem = "SELECT * FROM budget_rfitem WHERE brfi_brfhID='$brfi_brfhID' and brfi_status='pending' order by brfi_id asc";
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
				$budgetgTotal 		= $budgetgTotal + $brfi_total;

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
	                        	<div class="hstack gap-3">

		                        	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
			                            <a href="#e'.$brfi_id.'" class="link-success fs-base text-end" 
	                                    	id="itemedit*#*#*'.
					                    	$brfi_id.'*#*#*'.
					                    	$brfi_particular.'*#*#*'.
					                    	$brfi_quantity.'*#*#*'.
					                    	$brfi_units.'*#*#*'.
					                    	round($brfi_unitprice,2).'*#*#*'.
					                    	round($brfi_totalAmount,2).'*#*#*'.
					                    	$brfi_traptype.'">
	                    					<i class="ri-pencil-line"></i>
	                    				</a>
			                        </div>

			                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
			                            <a href="#r'.$brfi_id.'" class="link-danger fs-base text-end"
	                                    	id="itemremove*#*#*'.
					                    	$brfi_id.'*#*#*'.
					                    	$brfi_particular.'*#*#*'.
					                    	$brfi_quantity.'*#*#*'.
					                    	$brfi_units.'*#*#*'.
					                    	round($brfi_unitprice,2).'*#*#*'.
					                    	round($brfi_totalAmount,2).'*#*#*'.
					                    	$brfi_traptype.'">
	                    					<i class="ri-delete-bin-line"></i>
	                    				</a>
			                        </div>
                                </div>
		                    </div>
		                </td>
		            ';

	                echo '

	                </tr>

	            ';

			}

		}else{
			// echo '
	        //     <tr class="fs-15">
	        //         <td class="text-center" scope="row" rows="6">GRAND TOTAL</td>
	        //     </tr>
	        // ';
		}

		echo '#*#*#';

		echo '
            <tr class="fs-15">
                <td scope="row">GRAND TOTAL</td>
                <td class="text-end">'.number_format($budgetgTotal,2).'</td>
            </tr>
        ';

        // <td class="text-end">'.number_format($budgetgTotal,2).' '.round($budgetRFBudget,2).' '.round($totalrequestbd,2).'</td>
			

        echo '#*#*#';

        // $gettotalRequest 	= round($totalrequestbd,2) + round($budgetgTotal,2);
        // $remainingBdget 	= round($budgetRFBudget,2) - round($gettotalRequest,2);
        $remainingBdget 	= round($budgetRFBudget,2) - round($totalrequestbd,2);
        

        echo number_format($remainingBdget,2);

        echo '#*#*#';

        echo round($remainingBdget,2);

        echo '#*#*#';

        echo round($budgetgTotal,2);

        echo '#*#*#';

        echo number_format($budgetgTotal,2);

        echo '#*#*#';

        echo $rfitemcounter;

	}

	if($master_key === 'modalrequestItemforDeletionConfirmationEvent'){

		$brfi_id 		= $_POST["brfi_id"];
		$q_delRFitem 	= "DELETE FROM budget_rfitem WHERE brfi_id='$brfi_id'";
		$rq_delRFitem 	= mysqli_query($confinance,$q_delRFitem) or die(mysql_error());
		echo "Successfully Deleted Request Item!";

	}

	if($master_key === 'idmodalbudgetpublishrequestFormEvent'){

		$tgrandtotal 	= round($_POST["tgrandtotal"],2);
		$brfh_id 		= $_POST["brfh_id"];
		$brfn_serial 	= 'brfn'.substr(uniqid(), 5, 8);

		$q_uprfheader  	= "UPDATE budget_rfheader SET brfh_status='publish', brfh_amount='$tgrandtotal' WHERE brfh_id='$brfh_id'";
		$r_uprfheader 	= mysqli_query($confinance,$q_uprfheader) or die(mysql_error());

		$q_inrfnotification = "INSERT INTO notification_requestform VALUES(null,'$brfn_serial','$bcurrentcompID','$bcurrentbranch','$bcurrentdepID',
							'$brfh_id','$tgrandtotal','0','$brfh_createdAt','0','$brfh_createdAt','$brfh_createdBy','$brfh_createdAt')";
		$r_inrfnotification = mysqli_query($confinance,$q_inrfnotification) or die(mysql_error());
		echo "success";

	}

	if($master_key === 'listofmasterfileindicontigency'){

		$brfibmaID 		= $_POST['brfibmaID'];
		$brfh_id 		= $_POST['brfh_id'];
		$tacontingency 	= round($_POST['tacontingency'],2);

		$rbcontingency 	= 0;
		$q_tcontingency = "SELECT IFNULL(SUM(brfi_actualprice),0) FROM budget_rfitem WHERE brfi_bmaID='$brfibmaID' and 
						brfi_status NOT IN ('disapproved','cancelled')"; 
		$r_tcontingency = mysqli_query($confinance,$q_tcontingency) or die(mysql_error());
		$d_tcontingency = mysqli_fetch_row($r_tcontingency);
		$rbcontingency 	= $tacontingency - round($d_tcontingency[0],2);

		$q_brfcounter 	= "SELECT COUNT(*) FROM budget_rfitem WHERE brfi_bmaID='$brfibmaID' and brfi_brfhID='$brfh_id'"; 
		$r_brfcounter 	= mysqli_query($confinance,$q_brfcounter) or die(mysql_error());
		$d_brfcounter 	= mysqli_fetch_row($r_brfcounter);

		echo round($d_tcontingency[0],2).'*+*+*'.round($rbcontingency,2).'*+*+*'.$d_brfcounter[0];

	}


	if($master_key === 'listofrequestformdetails'){

		$brfi_bmaID 	= $_POST['brfi_bmaID'];
		$remainingBdget = 0;
		$budgetgTotal 	= 0;
		$rfitemcounter 	= 0;

		// echo '
		// 	<div class="list-group nested-list nested-sortable" id="listofrequestformdetails">
		// ';
			$q_budgetrfitem = "SELECT * FROM budget_rfitem as brfi, budget_rfheader as brfh WHERE brfi.brfi_brfhID=brfh.brfh_id and 
							brfi.brfi_bmaID='$brfi_bmaID' order by brfi_id asc";
			$r_budgetrfitem = mysqli_query($confinance,$q_budgetrfitem) or die(mysql_error());
			$d_budgetrfitem = mysqli_num_rows($r_budgetrfitem);
			if($d_budgetrfitem > 0 ){
				while($d_budgetrfitem = mysqli_fetch_assoc($r_budgetrfitem)) {

					$brfi_id 			= $d_budgetrfitem['brfi_id'];
					$brfi_serial 		= $d_budgetrfitem['brfi_serial'];
					$brfi_brfhID 		= str_pad($d_budgetrfitem['brfi_brfhID'], 8, '0', STR_PAD_LEFT);
					$brfi_particular 	= htmlspecialchars_decode($d_budgetrfitem['brfi_particular'], ENT_QUOTES);
					$brfi_quantity 		= $d_budgetrfitem['brfi_quantity'];
					$brfi_units 		= trim(strtoupper($d_budgetrfitem['brfi_units']));
					$brfi_unitprice 	= $d_budgetrfitem['brfi_unitprice'];
					$brfi_totalAmount 	= $d_budgetrfitem['brfi_totalAmount'];
					$brfi_actualprice 	= $d_budgetrfitem['brfi_actualprice'];
					$brfi_total 		= $brfi_quantity * $brfi_unitprice;
					$brfi_status 		= $d_budgetrfitem['brfi_status'];
					$brfi_traptype 		= $d_budgetrfitem['brfi_traptype'];
					$brfi_modifiedBy 	= $d_budgetrfitem['brfi_modifiedBy'];
					$brfh_modifiedAt 	= date('Ym', strtotime($d_budgetrfitem['brfh_modifiedAt']));
					$budgetgTotal 		= $budgetgTotal + $brfi_total;

					if($brfi_status === "pending"){
						$bgcolor = "info";
					}else if($brfi_status === "approved"){
						$bgcolor = "success";
					}else if($brfi_status === "disapproved"){
						$bgcolor = "danger";
					}else if($brfi_status === "cancelled"){
						$bgcolor = "dark";
					}

					// <div class="list-group-item nested-2">'.$brfi_particular.'<br/><span class="badge badge-pill bg-'.$bgcolor.'"> </span> '.number_format($brfi_actualprice,2).'</div>
					echo '

						<div class="list-group-item nested-1"> <i class="ri-article-line fs-lg align-middle text-primary me-2"></i> RF#'.$brfh_modifiedAt.'-'.$brfi_brfhID.'
			                <div class="list-group nested-list nested-sortable">
			                    <li class="list-group-item">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="d-flex">
                                                '.$brfi_particular.'
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <span class="badge badge-pill bg-'.$bgcolor.'"> </span> '.number_format($brfi_actualprice,2).'
                                        </div>
                                    </div>
                                </li>
			                </div>
			            </div>

					';

				}
			}

           
        // echo '
        // 	</div>
        // ';


	}





	if($master_key === 'listofrequestformattachment'){

		$brfha_brfhID 	= $_POST['brfh_id'];

		echo '
			<div class="avatar-group">
		';

			$q_rfattachment = "SELECT * FROM budget_rfheaderattachment WHERE brfha_brfhID='$brfha_brfhID'";
			$r_rfattachment = mysqli_query($confinance,$q_rfattachment) or die(mysql_error());
			$d_rfattachment = mysqli_num_rows($r_rfattachment);
			if($d_rfattachment > 0 ){
				while($d_rfattachment = mysqli_fetch_assoc($r_rfattachment)) {

					$brfha_id 		= $d_rfattachment['brfha_id'];
					$brfha_link 	= $d_rfattachment['brfha_link'];
					$brfha_serial 	= $d_rfattachment['brfha_serial'];

					$jpegsource = "../../../motormate_hrms/".$brfha_link;
					if (@getimagesize($jpegsource)) {
						$imagesource = "../../motormate_hrms/".$brfha_link;
					}else{
						$imagesource = "../../motormate_hrms/dist/img/temp.png";
					}

					echo '

                        <a href="#'.$brfha_serial.'" class="avatar-group-item" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-trigger="hover" data-bs-original-title="'.$brfha_serial.'" 
                        	id="attachment*+*+*'.
                        	$brfha_id.'*+*+*'.
                        	$brfha_link.'*+*+*'.
                        	$jpegsource.'*+*+*'.
                        	$brfha_serial.'">
                            <img src="'.$imagesource.'" alt="" class="rounded-circle avatar-md" >
                        </a>
                        
					';

					// <li class="mt-2">
		            //     <div class="border rounded">
		            //         <div class="d-flex flex-wrap gap-2 p-2">
		            //             <div class="flex-shrink-0 me-3">
		            //                 <div class="avatar-md bg-light rounded p-6">
		            //                     <img data-dz-thumbnail class="img-fluid rounded d-block" src="'.$imagesource.'" alt="Dropzone-Image">
		            //                 </div>
		            //             </div>
		            //             <div class="flex-grow-1">
		            //                 <div class="pt-1">
		            //                     <h5 class="fs-md mb-1" data-dz-name>&nbsp;</h5>
		            //                     <p class="fs-sm text-muted mb-0" data-dz-size></p>
		            //                     <strong class="error text-danger" data-dz-errormessage></strong>
		            //                 </div>
		            //             </div>
		            //             <div class="flex-shrink-0 ms-3">
		            //                 <button data-dz-remove class="btn btn-sm btn-danger">Delete</button>
		            //             </div>
		            //         </div>
		            //     </div>
		            // </li>

				}
			}
	            
	    echo '

	        </div>

		';

		// echo '
		// 	<div class="list-group nested-list nested-sortable" id="listofrequestformdetails">
		// ';
			

           
        // echo '
        // 	</div>
        // ';


	}


	if($master_key === 'modalattachmentpreviewRemoveConfirmationEvent'){

		$brfha_id 		= $_POST["brfha_id"];
		$q_delattach 	= "DELETE FROM budget_rfheaderattachment WHERE brfha_id='$brfha_id'";
		$r_delattach 	= mysqli_query($confinance,$q_delattach) or die(mysql_error());

		$src = "../../../motormate_hrms/".$d_delete['me_imageLink'];
		if (@getimagesize($src)) {
			unlink($src);
		}
		echo "success";

	}
































































	include("conn_close.php");
	
 ?>