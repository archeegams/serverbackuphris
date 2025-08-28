<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	// $applicant_id 		= $_SESSION['applicant_id'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configCategory 	= $_SESSION['config_category'];
	$svsd_createdBy 	= $_SESSION['hris_EmpID'];
	$svsd_createdAt 	= date('Y/m/d H:i:s');
	$svsd_modifiedBy 	= $_SESSION['hris_EmpID'];
	$svsd_modifiedAt	= date('Y/m/d H:i:s');
	// $svsd_branchID 		= $_SESSION['branch_id'];
	// $svsd_periodDate 	= date('Y-m-d', strtotime($_SESSION['ta_periodStart']));

	if($master_key === 'idcashFlowsvsdSE'){

		$svsd_branchID 		= $_POST['svsd_branchID'];
		$svsd_periodDate 	= date('Y-m-d', strtotime($_POST['svsd_periodDate']));
		$q_cntsvsdSE = "SELECT COUNT(*) FROM cashflowheader_svsdbeginend WHERE svsdse_branchID='$svsd_branchID' and svsdse_periodDate='$svsd_periodDate'"; 
		$r_cntsvsdSE = mysqli_query($confinance,$q_cntsvsdSE) or die(mysql_error());
		$d_cntsvsdSE = mysqli_fetch_row($r_cntsvsdSE);
		if($d_cntsvsdSE[0] == 0){

			$svsdse_serial 	= 'svsdse'.substr(uniqid(), 5, 8);
			$q_svsdSEDetail = "INSERT INTO cashflowheader_svsdbeginend VALUES(null,'$svsdse_serial','$svsd_branchID','$svsd_periodDate',
							'0','0','pending','$svsd_createdBy','$svsd_createdAt','0','0000-00-00 00:00:00','0','0000-00-00 00:00:00')";
			$r_svsdSEDetail = mysqli_query($confinance,$q_svsdSEDetail) or die(mysql_error());

		}
	}

	
	if($master_key === 'idcashFlowSvsDlist'){

		$svsd_branchID 		= $_POST['svsd_branchID'];
		$svsd_periodDate 	= date('Y-m-d', strtotime($_POST['svsd_periodDate']));
		$getBeginning 		= 0;
		$getEnding 			= 0;
		$getIncomeTotal 	= 0;
		$getOtherTotal 		= 0;
		$getBankTotal 		= 0;

		$q_svsdSEDetail = "SELECT * FROM cashflowheader_svsdbeginend WHERE svsdse_branchID='$svsd_branchID' and svsdse_periodDate='$svsd_periodDate'";
		$r_svsdSEDetail = mysqli_query($confinance,$q_svsdSEDetail) or die(mysql_error());
		$d_svsdSEDetail	= mysqli_num_rows($r_svsdSEDetail);
		if($d_svsdSEDetail > 0 ){
			while($d_svsdSEDetail = mysqli_fetch_assoc($r_svsdSEDetail)) {
				$svsdse_serial 				= strtoupper($d_svsdSEDetail['svsdse_serial']).' • '.
											strtoupper(date("F d, Y h:iA", strtotime($d_svsdSEDetail['svsdse_createdAt'])));
				$svsdse_balanceBeginning 	= $d_svsdSEDetail['svsdse_balanceBeginning'];
				$svsdse_balanceEnding 		= $d_svsdSEDetail['svsdse_balanceEnding'];
				$svsdse_status 				= $d_svsdSEDetail['svsdse_status'];
				$svsdse_createdBy 			= $d_svsdSEDetail['svsdse_createdBy'];
			}
		}else{
			$svsdse_serial 				= strtoupper('svsdse'.substr(uniqid(), 5, 8));
			$svsdse_balanceBeginning 	= 0;
			$svsdse_balanceEnding 		= 0;
			$svsdse_status 				= "pending";
			$svsdse_createdBy 			= 0;
		}

		$d_empsvsdse = "SELECT * FROM masterfile_employee WHERE EmpID='$svsdse_createdBy'";
		$r_empsvsdse = mysqli_query($conhris,$d_empsvsdse) or die(mysql_error());
		$d_empsvsdse = mysqli_num_rows($r_empsvsdse);
		if($d_empsvsdse > 0 ){
			while($d_empsvsdse = mysqli_fetch_assoc($r_empsvsdse)) {

				$EmpNamesvsdse 	= $d_empsvsdse['FName'].' '.$d_empsvsdse['LName'];
				$src 		= "../../../motormate_hrms/".$d_empsvsdse['me_imageLink'];
				if (@getimagesize($src)) {
					$imagesourcesvsdse = "../../motormate_hrms/".$d_empsvsdse['me_imageLink'];
				}else{
					$imagesourcesvsdse = "../../motormate_hrms/dist/img/temp.png";
				}

			}
		}else{

			$EmpNamesvsdse 		= "No Informatison";
			$imagesourcesvsdse 	= "../../motormate_hrms/dist/img/temp.png";

		}

		$getBeginning = $svsdse_balanceBeginning;

		$q_count 	= "SELECT COUNT(*) FROM masterfile_cashflowheader WHERE mcfh_status='active' order by mcfh_particular asc, mcfh_groupby asc"; 
		$r_count 	= mysqli_query($confinance,$q_count) or die(mysql_error());
		$d_count 	= mysqli_fetch_row($r_count);
		$counter 	= $d_count[0];

		if($counter == 0){
			$height 	= 230;
		}else{
			$counter 	= $counter + 1;
			if($counter <= 10){
				$height = $counter * 58;
			}else{
				$height = "638";
			}
			// $height = $height + 116;
		}


		// $q_fbankbranch 	= "SELECT * FROM masterfile_bankbranch as mbb, masterfile_bankname as mbn WHERE 
		// 				mbb.mbb_mbnID=mbn.mbn_id and mbb.mbb_branchID='$svsd_branchID'";
		// $r_fbankbranch 	= mysqli_query($confinance,$q_fbankbranch) or die(mysql_error());
		// $d_fbankbranch	= mysqli_num_rows($r_fbankbranch);
		// if($d_fbankbranch > 0 ){
		// 	while($d_fbankbranch = mysqli_fetch_assoc($r_fbankbranch)) {
		// 		$mbn_particular = $d_fbankbranch['mbn_particular'];
		// 	}
		// }else{
		// 	$mbn_particular = "SELECT YOUR BANK NAME";
		// }

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';	

			echo '
			
				<li class="list-group-item list-group-item-info">
                    <div class="d-flex align-items-center">
                        <div class="chat-user-img flex-shrink-0 me-2">
                            <div class="avatar-xs">
					            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpNamesvsdse.'">
					                <img src="'.$imagesourcesvsdse.'" alt="" class="rounded-circle header-profile-user">
					            </div>
                            </div>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <a href="#" class="p-0">
                            	<p class="fw-medium text-truncate mb-0">Beginning Cash Balance</p>
                            </a>';

                            echo '
								<div class="text-dark fs-xs text-truncate">
                                	<i class="ri-archive-line align-bottom text-success"></i> '.$svsdse_serial.' 
                                </div>
							';
                        echo '</div>';

                        echo '

                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Beginning Cash Balance">
	                            <a href="#" class="d-block text-body p-1 px-2">
	                            	<i class="ri-lock-2-line text-info align-bottom me-1"></i> '.number_format($svsdse_balanceBeginning, 2).'
	                            </a>
	                        </div>

                    	';

                echo'</div>
                </li>

			';

			$q_cashFlow = "SELECT * FROM masterfile_cashflowheader WHERE mcfh_status='active' order by mcfh_groupby asc";
			$r_cashFlow = mysqli_query($confinance,$q_cashFlow) or die(mysql_error());
			$d_cashFlow	= mysqli_num_rows($r_cashFlow);
			if($d_cashFlow > 0 ){
				while($d_cashFlow = mysqli_fetch_assoc($r_cashFlow)) {

					$mcfh_id 			= $d_cashFlow['mcfh_id'];
					$mcfh_groupby 		= $d_cashFlow['mcfh_groupby'];
					$mbn_particular 	= "SELECT YOUR BANK NAME";

					$q_cfhsvsdDetails 	= "SELECT * FROM cashflowheader_svsddetails WHERE svsd_branchID='$svsd_branchID' and 
										DATE_FORMAT(svsd_periodDate, '%Y-%m-%d')='$svsd_periodDate' and svsd_mcfhID='$mcfh_id'";
					$r_cfhsvsdDetails 	= mysqli_query($confinance,$q_cfhsvsdDetails) or die(mysql_error());
					$d_cfhsvsdDetails	= mysqli_num_rows($r_cfhsvsdDetails);
					if($d_cfhsvsdDetails > 0 ){
						while($d_cfhsvsdDetails = mysqli_fetch_assoc($r_cfhsvsdDetails)) {

							$svsd_id 			= $d_cfhsvsdDetails['svsd_id'];
							$svsd_mbnID 		= $d_cfhsvsdDetails['svsd_mbnID'];
							$svsd_amount 		= $d_cfhsvsdDetails['svsd_amount'];
							$svsd_status 		= $d_cfhsvsdDetails['svsd_status'];
							$svsd_modifiedBy 	= $d_cfhsvsdDetails['svsd_modifiedBy'];
							$svsd_serial 		= strtoupper($d_cfhsvsdDetails['svsd_serial']);
							$svsd_createdAt 	= strtoupper(date("h:iA", strtotime($d_cfhsvsdDetails['svsd_createdAt'])));

						}
					}else{
						$svsd_id 			= 0;
						$svsd_mbnID 		= 0;
						$svsd_amount 		= 0;
						$svsd_status 		= "pending";
						$svsd_modifiedBy 	= 0;
						$svsd_serial 		= "";
						$svsd_createdAt 	= "";
					}


					if($mcfh_groupby === "bank" || $mcfh_id == 8){

						$q_tbankCount 	= "SELECT COUNT(*) FROM cashflowheader_svsddetails WHERE svsd_branchID='$svsd_branchID' and 
										DATE_FORMAT(svsd_periodDate, '%Y-%m-%d')='$svsd_periodDate' and svsd_mcfhID='$mcfh_id'"; 
						$r_tbankCount 	= mysqli_query($confinance,$q_tbankCount) or die(mysql_error());
						$d_tbankCount 	= mysqli_fetch_row($r_tbankCount);
						$tbankCount 	= $d_tbankCount[0];

						if($tbankCount == 0){

							$mcfh_particular 	= $d_cashFlow['mcfh_particular'];
							$q_fbankbranch 	= "SELECT * FROM masterfile_bankbranch as mbb, masterfile_bankname as mbn WHERE 
											mbb.mbb_mbnID=mbn.mbn_id and mbb.mbb_branchID='$svsd_branchID'";
							$r_fbankbranch 	= mysqli_query($confinance,$q_fbankbranch) or die(mysql_error());
							$d_fbankbranch	= mysqli_num_rows($r_fbankbranch);
							if($d_fbankbranch > 0 ){
								while($d_fbankbranch = mysqli_fetch_assoc($r_fbankbranch)) {
									$mbn_particular = strtoupper($d_fbankbranch['mbn_particular']);
								}
							}else{
								$mbn_particular = "SELECT YOUR BANK NAME";
							}

						}else{

							if($svsd_mbnID == 0){

								$q_fbankbranch 	= "SELECT * FROM masterfile_bankbranch as mbb, masterfile_bankname as mbn WHERE 
												mbb.mbb_mbnID=mbn.mbn_id and mbb.mbb_branchID='$svsd_branchID'";
								$r_fbankbranch 	= mysqli_query($confinance,$q_fbankbranch) or die(mysql_error());
								$d_fbankbranch	= mysqli_num_rows($r_fbankbranch);
								if($d_fbankbranch > 0 ){
									while($d_fbankbranch = mysqli_fetch_assoc($r_fbankbranch)) {
										$mbn_particular = strtoupper($d_fbankbranch['mbn_particular']);
									}
								}else{
									$mbn_particular = "SELECT YOUR BANK NAME";
								}

							}else{

								$q_branchName 	= "SELECT * FROM masterfile_bankname WHERE mbn_id='$svsd_mbnID'";
								$r_branchName 	= mysqli_query($confinance,$q_branchName) or die(mysql_error());
								$d_branchName	= mysqli_num_rows($r_branchName);
								if($d_branchName > 0 ){
									while($d_branchName = mysqli_fetch_assoc($r_branchName)) {
										$mbn_particular = strtoupper($d_branchName['mbn_particular']);
									}
								}else{
									$mbn_particular = "SELECT YOUR BANK NAME";
								}

							}

							$mcfh_particular 	= $d_cashFlow['mcfh_particular'].' ('.$mbn_particular.')';

						}
							
					}else{
						
						$mcfh_particular 	= $d_cashFlow['mcfh_particular'];
						$mbn_particular 	= "SELECT YOUR BANK NAME";

					}


					if($mcfh_id == 1){
						
						$getBankTotal = $getBankTotal + $svsd_amount;
						// $getBeginning 		= $svsdse_balanceBeginning - $svsd_amount;

					}

					if($mcfh_id == 11){
						
						$getBankTotal = $getBankTotal + $svsd_amount;
						// $getBeginning 		= $svsdse_balanceBeginning - $svsd_amount;

					}

					if($mcfh_groupby === "income"){
						$getIncomeTotal = $getIncomeTotal + $svsd_amount;
					}else if($mcfh_groupby === "other"){
						$getOtherTotal 	= $getOtherTotal + $svsd_amount;
					}

					$imagesource 		= "../assets/images/hris.icon/hris.company.png";
					$EmpName 			= "Error";

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$svsd_modifiedBy'";
					$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
							$src 		= "../../../motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}else{

						$EmpName 		= "No Informatison";
						$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					}

					$q_rcount = "SELECT COUNT(*) FROM masterfile_cashflowheader WHERE mcfh_id='$mcfh_id'"; 
					$r_rcount = mysqli_query($confinance,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

					// if($svsdse_balanceBeginning != 0){

					// 	$bgcolor 	= "success";

					// }else 
					if($svsd_id == 0){

		            	$bgcolor 	= "danger";

		            }else{

		            	$bgcolor 	= "success";
		            }

					echo '
					
						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$EmpName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$svsd_id.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.strtoupper($mcfh_particular).'</p>
	                                </a>';

	                                if($svsd_amount == 0){

										$svsd_amount 	= "";
										$amountInfo 	= "";
										echo '

											<div class="text-dark fs-xs text-truncate">
			                                	<i class="ri-archive-fill align-bottom text-danger"></i> No Transaction
			                                </div>
										';

									}else{

										$amountInfo 	= number_format($svsd_amount,2);
										echo '
											<div class="text-dark fs-xs text-truncate">
			                                	<i class="ri-archive-line align-bottom text-success"></i> '.$svsd_serial.' • '.$svsd_createdAt.' 
			                                </div>
										';
									}
	                                
	                            echo '</div>';
	                            if($configCategory != "auditor"){

	                            	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($mcfh_particular).' Confirmation">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $svsd_id.'*+*+*'.
					                            $mcfh_id.'*+*+*'.
					                            $mcfh_particular.'*+*+*'.
					                            $svsd_amount.'*+*+*'.
					                            $mbn_particular.'*+*+*'.
					                            $mcfh_groupby.'*+*+*'.
					                            $svsd_mbnID.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i> '.$amountInfo.'
				                            </a>

				                        </div>

			                    	';

			                    	if($svsd_amount <> 0){

			                        	echo '

				                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($mcfh_particular).' Remove">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="remove*+*+*'.
						                            $svsd_id.'*+*+*'.
						                            $mcfh_id.'*+*+*'.
						                            $mcfh_particular.'*+*+*'.
						                            $svsd_amount.'*+*+*'.
						                            $mbn_particular.'*+*+*'.
						                            $mcfh_groupby.'*+*+*'.
						                            $svsd_mbnID.'">
					                            	<i class="ri-delete-bin-2-line text-danger align-bottom me-1"></i>
					                            </a>

					                        </div>

				                    	';

			                        }
	                            }else{

	                            	if($svsd_amount <> 0){
		                            	echo '

				                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($mcfh_particular).' Confirmed">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="amount*+*+*'.
						                            $svsd_id.'*+*+*'.
						                            $mcfh_id.'*+*+*'.
						                            $mcfh_particular.'*+*+*'.
						                            $svsd_amount.'*+*+*'.
						                            $mbn_particular.'*+*+*'.
						                            $mcfh_groupby.'*+*+*'.
						                            $svsd_mbnID.'">
					                            	<i class="ri-bank-card-line text-success align-bottom me-1"></i> '.$amountInfo.'
					                            </a>

					                        </div>

				                    	';
				                    }

	                            }
		                           

		                            // if($svsdse_status === "confirmed"){

		                            // 	echo '

				                    // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$svsdse_status.'">
					                //             <a href="#" class="d-block text-body p-1 px-2" 
						            //                 id="confirmed*+*+*'.
						            //                 $svsd_id.'*+*+*'.
						            //                 $mcfh_id.'*+*+*'.
						            //                 $mcfh_particular.'*+*+*'.
						            //                 $svsd_amount.'*+*+*'.
						            //                 $mbn_particular.'*+*+*'.
						            //                 $mcfh_groupby.'*+*+*'.
						            //                 $svsd_mbnID.'">
					                //             	<i class="ri-lock-2-line text-info align-bottom me-1"></i> '.$amountInfo.'
					                //             </a>
					                //         </div>

				                    // 	';


		                            // }else{

		                            // 	echo '

				                    // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.strtoupper($mcfh_particular).' Confirmation">
					                //             <a href="#" class="d-block text-body p-1 px-2" 
						            //                 id="edit*+*+*'.
						            //                 $svsd_id.'*+*+*'.
						            //                 $mcfh_id.'*+*+*'.
						            //                 $mcfh_particular.'*+*+*'.
						            //                 $svsd_amount.'*+*+*'.
						            //                 $mbn_particular.'*+*+*'.
						            //                 $mcfh_groupby.'*+*+*'.
						            //                 $svsd_mbnID.'">
					                //             	<i class="ri-pencil-line text-info align-bottom me-1"></i> '.$amountInfo.'
					                //             </a>

					                //         </div>

				                    // 	';

		                            // }

		                        

	                    echo'</div>
	                    </li>

					';
					
				}

			}else{
				
				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-bottom border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                    <div class="text-center py-5">
	                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any Sales vs Deposit in the List.</p>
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

        $getBeginning 	= $svsdse_balanceBeginning - $getBankTotal;
        $getEnding 		= $getBeginning + ($getIncomeTotal - $getOtherTotal);
        
        echo '#*#*#'.
        	number_format($getEnding, 2).'#*#*#'.
        	$getEnding.'#*#*#'.
        	$svsdse_status;

	}

	if($master_key === 'idModalNewCSFConfirmationEvent'){

		$svsd_id 			= $_POST["svsd_id"];
		$mcfh_id 			= $_POST["mcfh_id"];
		$svsd_amount 		= $_POST["svsd_amount"];
		$svsd_serial 		= 'svsd'.substr(uniqid(), 5, 8);
		$svsd_branchID 		= $_POST["svsd_branchID"];
		$svsd_mbnID 		= $_POST["svsd_mbnID"];
		$svsd_periodDate 	= date('Y-m-d', strtotime($_POST['svsd_periodDate']));
		
		if($svsd_id == 0){

			$q_cfhsvsdDetails 	= "SELECT COUNT(*) FROM cashflowheader_svsddetails WHERE svsd_mcfhID='$mcfh_id' and svsd_periodDate='$svsd_periodDate' 
								and svsd_branchID='$svsd_branchID'"; 
			$r_cfhsvsdDetails 	= mysqli_query($confinance,$q_cfhsvsdDetails) or die(mysql_error());
			$d_cfhsvsdDetails 	= mysqli_fetch_row($r_cfhsvsdDetails);

			if($d_cfhsvsdDetails[0] == 0){

				$q_svsdDetails 	= "INSERT INTO cashflowheader_svsddetails VALUES(null,'$svsd_serial','$svsd_mbnID','$svsd_periodDate','$svsd_branchID',
								'$mcfh_id','$svsd_amount','pending','$svsd_createdBy','$svsd_createdAt','$svsd_modifiedBy','$svsd_modifiedAt',
								'$svsd_modifiedBy','$svsd_modifiedAt')";
				$r_svsdDetails 	= mysqli_query($confinance,$q_svsdDetails) or die(mysql_error());
				// if($mcfh_id == 1){
				// 	$q_svsdDetails  = "UPDATE cashflowheader_svsdbeginend SET svsdse_balanceBeginning='$svsd_amount' WHERE svsdse_branchID='$svsd_branchID' and 
				// 					DATE_FORMAT(svsdse_periodDate, '%Y-%m-%d')='$svsd_periodDate'";
				// 	$r_svsdDetails 	= mysqli_query($confinance,$q_svsdDetails) or die(mysql_error());
				// }

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_svsdDetails  = "UPDATE cashflowheader_svsddetails SET svsd_mbnID='$svsd_mbnID', svsd_amount='$svsd_amount', svsd_confirmedBy='$svsd_modifiedBy', 
							svsd_confirmedAt='$svsd_modifiedAt' WHERE svsd_id='$svsd_id'";
			$r_svsdDetails 	= mysqli_query($confinance,$q_svsdDetails) or die(mysql_error());
			// if($mcfh_id == 1){
			// 	$q_svsdDetails  = "UPDATE cashflowheader_svsdbeginend SET svsdse_balanceBeginning='$svsd_amount' WHERE svsdse_branchID='$svsd_branchID' and 
			// 					DATE_FORMAT(svsdse_periodDate, '%Y-%m-%d')='$svsd_periodDate'";
			// 	$r_svsdDetails 	= mysqli_query($confinance,$q_svsdDetails) or die(mysql_error());
			// }

			echo "altered";

		}
	}


	if($master_key === 'idModalCloseTransactionEvent'){

		$svsdse_balanceEnding 	= $_POST['svsdse_balanceEnding'];
		$svsd_periodDate 		= date('Y-m-d', strtotime($_POST['svsd_periodDate']));
		$svsd_branchID 			= $_POST["svsd_branchID"];
		$nextDay 				= date('Y-m-d', strtotime("+1 day", strtotime($svsd_periodDate)));

		$q_cntsvsdSE = "SELECT COUNT(*) FROM cashflowheader_svsdbeginend WHERE svsdse_branchID='$svsd_branchID' and svsdse_periodDate='$nextDay'"; 
		$r_cntsvsdSE = mysqli_query($confinance,$q_cntsvsdSE) or die(mysql_error());
		$d_cntsvsdSE = mysqli_fetch_row($r_cntsvsdSE);
		if($d_cntsvsdSE[0] == 0){
			$svsdse_serial 	= 'svsdse'.substr(uniqid(), 5, 8);
			$q_svsdSEDetail = "INSERT INTO cashflowheader_svsdbeginend VALUES(null,'$svsdse_serial','$svsd_branchID','$nextDay','$svsdse_balanceEnding',
							'0','pending','$svsd_createdBy','$svsd_createdAt','0','0000-00-00 00:00:00','0','0000-00-00 00:00:00')";
			$r_svsdSEDetail = mysqli_query($confinance,$q_svsdSEDetail) or die(mysql_error());

		}
		$q_svsdDetails  = "UPDATE cashflowheader_svsdbeginend SET svsdse_balanceEnding='$svsdse_balanceEnding', svsdse_status='confirmed', 
						svsdse_postedBy='$svsd_modifiedBy', svsdse_postedAt='$svsd_modifiedAt' WHERE svsdse_branchID='$svsd_branchID' 
						and DATE_FORMAT(svsdse_periodDate, '%Y-%m-%d')='$svsd_periodDate'";
		$r_svsdDetails 	= mysqli_query($confinance,$q_svsdDetails) or die(mysql_error());

		$q_svsdDetails  = "UPDATE cashflowheader_svsddetails SET svsd_status='confirmed' WHERE svsd_branchID='$svsd_branchID' and 
						DATE_FORMAT(svsd_periodDate, '%Y-%m-%d')='$svsd_periodDate'";
		$r_svsdDetails 	= mysqli_query($confinance,$q_svsdDetails) or die(mysql_error());

		$q_svsdDetails  = "UPDATE cashflowheader_svsdbeginend SET svsdse_balanceBeginning='$svsdse_balanceEnding' WHERE svsdse_branchID='$svsd_branchID' 
						and DATE_FORMAT(svsdse_periodDate, '%Y-%m-%d')='$nextDay'";
		$r_svsdDetails 	= mysqli_query($confinance,$q_svsdDetails) or die(mysql_error());

		echo "Successfully Close Transaction";
		$_SESSION['closeTransactionUrl'] = "close";

	}

	if($master_key === 'idModalNewCSFConfirmationRemoveEvent'){

		$svsd_id 	= $_POST["svsd_id"];
		$q_remove 	= "DELETE FROM cashflowheader_svsddetails WHERE svsd_id='$svsd_id'";
		$r_remove 	= mysqli_query($confinance,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}

	include("conn_close.php");
	
 ?>