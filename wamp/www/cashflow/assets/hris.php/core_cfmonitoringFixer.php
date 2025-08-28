<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	// $config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configCategory 	= $_SESSION['config_category'];
	$svsd_createdBy 	= $_SESSION['hris_EmpID'];
	$svsd_createdAt 	= date('Y/m/d H:i:s');
	$svsd_modifiedBy 	= $_SESSION['hris_EmpID'];
	$svsd_modifiedAt	= date('Y/m/d H:i:s');
	$svsd_branchID 		= $_SESSION['branch_id'];
	$svsd_periodDate 	= date('Y-m-d');
	$svsd_todayDate 	= date('Y-m-d');
	$closeTransactionUrl 	= $_SESSION['closeTransactionUrl'];
	
	if($master_key === 'idcashFlowbranchlist'){

		// DATE_FORMAT(svsd_periodDate, '%Y-%m-%d')='$svsd_periodDate'
		$idperiodDate 	= date('Y-m-d', strtotime($_POST['idPeriodDate']));
		$idCompany 		= $_POST['idCompany'];
		$idCompanyName 	= $_POST['idCompanyName'];
		$d_svsdSumBDPD 	= 0;

		if($idCompany == 0){

			$idCompanyName 	= "";
			$mbranchcounter = 0;
			$height 		= "280";

		}else{

			// $q_mbranchcount 	= "SELECT COUNT(*) FROM branch WHERE comp_id='$idCompany' and branch_status='active' order by branch_name asc"; 
			// $r_mbranchcount 	= mysqli_query($conhris,$q_mbranchcount) or die(mysql_error());
			// $d_mbranchcount 	= mysqli_fetch_row($r_mbranchcount);


			$q_mbranchcount = "SELECT COUNT(*) FROM masterfile_branch WHERE mbr_compID='$idCompany' and mbr_status='active' order by mbr_id asc"; 
			$r_mbranchcount = mysqli_query($confinance,$q_mbranchcount) or die(mysql_error());
			$d_mbranchcount = mysqli_fetch_row($r_mbranchcount);
			$mbranchcounter = $d_mbranchcount[0];

			if($mbranchcounter == 0){
				$height = "280";
			}else if($mbranchcounter <= 10){
				$height = $mbranchcounter * 58;
			}else{
				$height = "585";
			}
			
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';


		if($mbranchcounter == 0){

			echo '
				<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
                    <div>
                        <div class="card rounded-0 border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                	<div class="text-center p-5">
			                            <div class="ri-search-eye-line text-primary display-5" role="status">
			                                <span class="visually-hidden disable-5">Loading...</span>
			                            </div>
			                            <div class="mt-2">
			                                <h5 class="mt-2" id="searchresultName">" Uh oh, No Search Found "</h5>
                                        	<p class="text-muted mb-0">We did not find any branch in the List.</p>
			                            </div>
			                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
	    	';

		}else{

			$q_hrisbranch 	= "SELECT * FROM branch WHERE comp_id='$idCompany' and branch_status='active' order by branch_name asc";
			$r_hrisbranch 	= mysqli_query($conhris,$q_hrisbranch) or die(mysql_error());
			$d_hrisbranch	= mysqli_num_rows($r_hrisbranch);
			if($d_hrisbranch > 0 ){
				while($d_hrisbranch = mysqli_fetch_assoc($r_hrisbranch)) {
					
					$branch_id  	= $d_hrisbranch['branch_id'];
					$branch_name 	= $d_hrisbranch['branch_name'];

					$q_mbranch 	= "SELECT * FROM masterfile_branch WHERE mbr_branchID='$branch_id' and mbr_status='active' order by mbr_id asc";
					$r_mbranch 	= mysqli_query($confinance,$q_mbranch) or die(mysql_error());
					$d_mbranch	= mysqli_num_rows($r_mbranch);
					if($d_mbranch > 0 ){
						while($d_mbranch = mysqli_fetch_assoc($r_mbranch)) {

							$q_balCount = "SELECT COUNT(*), svsdse_balanceEnding FROM cashflowheader_svsdbeginend WHERE svsdse_branchID='$branch_id' and 
										DATE_FORMAT(svsdse_periodDate, '%Y-%m-%d')='$idperiodDate'"; 
							$r_balCount = mysqli_query($confinance,$q_balCount) or die(mysql_error());
							$d_balCount = mysqli_fetch_row($r_balCount);

							if($d_balCount[0] == 0){
								$d_svsdSumBDPD 	= number_format(0,2);
							}else{

								$d_svsdSumBDPD 	= number_format($d_balCount[1],2);

							}

							$q_cfhsvsdBegEn = "SELECT * FROM cashflowheader_svsdbeginend WHERE svsdse_branchID='$branch_id' and 
											DATE_FORMAT(svsdse_periodDate, '%Y-%m-%d')='$idperiodDate'";
							$r_cfhsvsdBegEn = mysqli_query($confinance,$q_cfhsvsdBegEn) or die(mysql_error());
							$d_cfhsvsdBegEn	= mysqli_num_rows($r_cfhsvsdBegEn);
							if($d_cfhsvsdBegEn > 0 ){
								while($d_cfhsvsdBegEn = mysqli_fetch_assoc($r_cfhsvsdBegEn)) {
									$svsdse_id 					= $d_cfhsvsdBegEn['svsdse_id'];
									$svsdse_balanceBeginning 	= $d_cfhsvsdBegEn['svsdse_balanceBeginning'];
									$svsdse_balanceEnding 		= $d_cfhsvsdBegEn['svsdse_balanceEnding'];
									$svsdse_status 				= $d_cfhsvsdBegEn['svsdse_status'];
									$svsdse_postedBy 			= $d_cfhsvsdBegEn['svsdse_postedBy'];
									$svsdse_postedAt 			= strtoupper(date('YMd H:iA', strtotime($d_cfhsvsdBegEn['svsdse_postedAt'])));
								}
							}else{
								$svsdse_id 					= 0;
								$svsdse_balanceBeginning 	= 0;
								$svsdse_balanceEnding 		= 0;
								$svsdse_status 				= "pending";
								$svsdse_postedBy 			= 0;
								$svsdse_postedAt 			= "Unknown";

							}

							if($svsdse_balanceBeginning == 0){
								$svsdseDetails = "No Transaction";
							}else{
								$svsdseDetails 	= "Beginning : ".number_format($svsdse_balanceBeginning,2)." Ending : ".
												number_format($svsdse_balanceEnding,2);
							}

							if($svsdse_status === "posted" || $svsdse_balanceBeginning != 0){
								$bgcolor 	= "success";
							}else if($svsdse_status === "confirmed"){
								$bgcolor 	= "info";
							}else{
								$svsdse_status = "pending";
								$bgcolor 	= "danger";
							}

							$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$svsdse_postedBy'";
							$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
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
								$EmpName 		= "No Information";
								$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
							}

							if($svsd_todayDate === $idperiodDate){

								$q_svsdCnt 	= "SELECT COUNT(*) FROM cashflowheader_svsdbeginend WHERE svsdse_branchID='$branch_id' and 
											DATE_FORMAT(svsdse_periodDate, '%Y-%m-%d')='$idperiodDate'"; 
								$r_svsdCnt 	= mysqli_query($confinance,$q_svsdCnt) or die(mysql_error());
								$d_svsdCnt 	= mysqli_fetch_row($r_svsdCnt);
								$getTotal 	= $d_svsdCnt[0];

								if($getTotal == 0){
									$getRemark = "closeTrans";
								}else{
									$getRemark = "openTrans";
								}

							}else{
								$getRemark = "openTrans";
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
			                                <a href="#'.$branch_id.'" class="p-0">
			                                	<p class="fw-medium text-truncate mb-0">'.$branch_name.' • '.$idCompanyName.'</p>
			                                </a>';

			                                if($svsdse_balanceBeginning == 0){
												echo '
													<div class="text-info fs-xs text-truncate">
														<i class="ri-qr-scan-2-line align-bottom text-info"></i> No Beginning
													</div>
												';

											}else{

												echo '
													<div class="text-dark fs-xs text-truncate">
														<i class="ri-qr-scan-2-line align-bottom text-secondary"></i> Beginning : '.
														number_format($svsdse_balanceBeginning,2).' •  Ending : '.number_format($svsdse_balanceEnding,2).'
													</div>
												';

											}
			                                
			                            echo '</div>';

			                            if($configCategory === "superadministrator" || $configCategory === "financesupervisor"){

			                            	echo '

					                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$branch_name.' Open Transaction">
						                            <a href="#" class="d-block text-body p-1 px-2" 
						                            	id="pending*+*+*'.
							                            $branch_id.'*+*+*'.
							                            $svsdse_id.'*+*+*'.
							                            $svsdse_balanceBeginning.'*+*+*'.
							                            $svsdse_balanceEnding.'*+*+*'.
							                            $branch_name.'*+*+*'.
							                            $getRemark.'">
						                            	<i class="ri-lock-unlock-line text-info align-bottom me-1"></i> '.$d_svsdSumBDPD.'
						                            </a>
						                        </div>

					                    	';

			                            	// if($svsdse_status === "confirmed"){

											// 	echo '

						                    // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$branch_name.' Lock Transaction">
							                //             <a href="#" class="d-block text-body p-1 px-2" 
							                //             	id="unlock*+*+*'.
								            //                 $branch_id.'*+*+*'.
								            //                 $svsdse_id.'*+*+*'.
								            //                 $svsdse_balanceBeginning.'*+*+*'.
								            //                 $svsdse_balanceEnding.'*+*+*'.
								            //                 $branch_name.'*+*+*'.
								            //                 $getRemark.'">
							                //             	<i class="ri-lock-line text-info align-bottom me-1"></i> '.$d_svsdSumBDPD.'
							                //             </a>
							                //         </div>

						                    // 	';

											// }else{


											// 	echo '

						                    // 		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$branch_name.' Open Transaction">
							                //             <a href="#" class="d-block text-body p-1 px-2" 
							                //             	id="pending*+*+*'.
								            //                 $branch_id.'*+*+*'.
								            //                 $svsdse_id.'*+*+*'.
								            //                 $svsdse_balanceBeginning.'*+*+*'.
								            //                 $svsdse_balanceEnding.'*+*+*'.
								            //                 $branch_name.'*+*+*'.
								            //                 $getRemark.'">
							                //             	<i class="ri-lock-unlock-line text-info align-bottom me-1"></i> '.$d_svsdSumBDPD.'
							                //             </a>
							                //         </div>

						                    // 	';

											// }

			                            	

			                            }else{

			                            	if($svsdse_status === "posted"){

												echo '

						                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$branch_name.' Confirmation">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="posted*+*+*'.
								                            $branch_id.'*+*+*'.
								                            $svsdse_id.'*+*+*'.
								                            $svsdse_balanceBeginning.'*+*+*'.
								                            $svsdse_balanceEnding.'*+*+*'.
								                            $branch_name.'*+*+*'.
								                            $getRemark.'">
							                            	<i class="ri-lock-unlock-line text-success align-bottom me-1"></i> '.$d_svsdSumBDPD.'
							                            </a>
							                        </div>

						                    	';

											}else if($svsdse_status === "confirmed"){

												echo '

						                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$branch_name.' Ending Balance">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="confirmed*+*+*'.
								                            $branch_id.'*+*+*'.
								                            $svsdse_id.'*+*+*'.
								                            $svsdse_balanceBeginning.'*+*+*'.
								                            $svsdse_balanceEnding.'*+*+*'.
								                            $branch_name.'*+*+*'.
								                            $getRemark.'">
							                            	<i class="ri-lock-2-line text-info align-bottom me-1"></i> '.$d_svsdSumBDPD.'
							                            </a>
							                        </div>

						                    	';

											}else{
												
												if($svsdse_balanceBeginning == 0){
													$title = "No Beginning";
												}else{
													$title = "Confirmation";
												}

												echo '

						                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$branch_name.' '.$title.'">
							                            <a href="#" class="d-block text-body p-1 px-2" 
							                            	id="pending*+*+*'.
								                            $branch_id.'*+*+*'.
								                            $svsdse_id.'*+*+*'.
								                            $svsdse_balanceBeginning.'*+*+*'.
								                            $svsdse_balanceEnding.'*+*+*'.
								                            $branch_name.'*+*+*'.
								                            $getRemark.'">
							                            	<i class="ri-stack-line text-danger align-bottom me-1"></i> '.$d_svsdSumBDPD.'
							                            </a>
							                        </div>

						                    	';

											}


			                            }

				                            
			                            

			                        echo'</div>
			                    </li>

							';
							
						}

					}

				}
			}else{
				
				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                    <div class="text-center p-5">
				                            <div class="ri-search-eye-line text-primary display-5" role="status">
				                                <span class="visually-hidden disable-5">Loading...</span>
				                            </div>
				                            <div class="mt-2">
				                                <h5 class="mt-2" id="searchresultName">" Uh oh, No Search Found "</h5>
	                                        	<p class="text-muted mb-0">We did not find any branch in the List.</p>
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

			

			

		// echo '#*#*#'.$mbranchcounter;

	}


	if($master_key === 'idcashFlowbranchlistPending'){

		$_SESSION['idPeriodDate'] 				= $_POST["idPeriodDate"];
		$_SESSION['idCompany'] 					= $_POST["idCompany"];
		$_SESSION['idCompanyName'] 				= $_POST["idCompanyName"];
		$_SESSION['branch_id'] 					= $_POST["branch_id"];
		$_SESSION['svsdse_id'] 					= $_POST["svsdse_id"];
		$_SESSION['svsdse_balanceBeginning'] 	= $_POST["svsdse_balanceBeginning"];
		$_SESSION['svsdse_balanceEnding'] 		= $_POST["svsdse_balanceEnding"];
		$_SESSION['branch_name'] 				= $_POST["branch_name"];
		
	}


	if($master_key === 'idNotification'){

		
		echo $_SESSION['closeTransactionUrl'];
		if($_SESSION['closeTransactionUrl'] === "close"){
			$_SESSION['closeTransactionUrl'] = "open";
		}


	}

	if($master_key === 'confirmedunLockEvent'){

		$svsdse_id 	= $_POST['svsdse_id'];
		$q_svsdSE 	= "UPDATE cashflowheader_svsdbeginend SET svsdse_status='posted' WHERE svsdse_id='$svsdse_id'";
		$r_svsdSE 	= mysqli_query($confinance,$q_svsdSE) or die(mysql_error());
		echo 'Successfully Altered!';

	}


	include("conn_close.php");
	
 ?>