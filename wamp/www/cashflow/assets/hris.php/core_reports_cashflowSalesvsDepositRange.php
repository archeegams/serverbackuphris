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


		date_default_timezone_set("Asia/Manila");
		$idCompany 		= $_POST['idCompany'];
		$idCompanyName 	= $_POST['idCompanyName'];
		$periodDStart 	= date('Y-m-d', strtotime($_POST['ta_periodStart']));
		$periodDEnd 	= date('Y-m-d', strtotime($_POST['ta_periodEnd']));

		if($idCompany == 0){

			$idCompanyName 	= "";
			$mbranchcounter = 0;
			$height 		= "260";

		}else{

			$q_mbranchcount = "SELECT COUNT(*) FROM masterfile_branch WHERE mbr_compID='$idCompany' and mbr_status='active' order by mbr_id asc"; 
			$r_mbranchcount = mysqli_query($confinance,$q_mbranchcount) or die(mysql_error());
			$d_mbranchcount = mysqli_fetch_row($r_mbranchcount);
			$mbranchcounter = $d_mbranchcount[0];

			if($mbranchcounter == 0){
				$height = "230";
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
                        <div class="card rounded-0 border-bottom border-top border-dashed">
                            <div class="card rounded-0 border-0 shadow-none mb-0">
                                <div class="card-body">
                                    <div class="text-center py-5">
                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
                                        <p class="text-muted mb-0">We did not find any branch in the List.</p>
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


					$branch_id 		= $d_hrisbranch['branch_id'];
					$branch_name 	= $d_hrisbranch['branch_name'];
					$branch_creatBy = $d_hrisbranch['branch_createdBy'];


					$q_mbranch 	= "SELECT * FROM masterfile_branch WHERE mbr_branchID='$branch_id' and mbr_status='active' order by mbr_id asc";
					$r_mbranch 	= mysqli_query($confinance,$q_mbranch) or die(mysql_error());
					$d_mbranch	= mysqli_num_rows($r_mbranch);
					if($d_mbranch > 0 ){
						while($d_mbranch = mysqli_fetch_assoc($r_mbranch)) {

							$totalBankAmount    = 0;
							$ArrayCount 		= 0;

							$q_svsdHeaderCount 	= "SELECT COUNT(*) FROM cashflowheader_svsddetails WHERE svsd_status='confirmed' and 
												svsd_branchID='$branch_id' and 
												(DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd')"; 
							$r_svsdHeaderCount 	= mysqli_query($confinance,$q_svsdHeaderCount) or die(mysql_error());
							$d_svsdHeaderCount 	= mysqli_fetch_row($r_svsdHeaderCount);

							$getcfhBankID       = '';
		                    $q_cfhBankHeader    = "SELECT * FROM masterfile_cashflowheader WHERE mcfh_status='active' and mcfh_groupby IN ('bank') 
		                                        order by mcfh_groupby asc";
		                    $r_cfhBankHeader    = mysqli_query($confinance,$q_cfhBankHeader) or die(mysql_error());
		                    $d_cfhBankHeader    = mysqli_num_rows($r_cfhBankHeader);
		                    if($d_cfhBankHeader > 0 ){
		                        while($d_cfhBankHeader = mysqli_fetch_assoc($r_cfhBankHeader)) {
		                            $getcfhBankID = $getcfhBankID.', '.$d_cfhBankHeader['mcfh_id'];
		                        }
		                    }
		                    $getBankID      = substr($getcfhBankID, 1);
		                    $bankIDArray    = array_map('intval', explode(',', $getBankID));
		                    $bankIDSelected = implode("','", $bankIDArray);


		                    $getBankNameID  = '';
		                    $q_svsddBank    = "SELECT DISTINCT(svsd_mbnID) as svsdBandkID FROM cashflowheader_svsddetails WHERE svsd_branchID='$branch_id' 
		                                    and svsd_mcfhID in ('$bankIDSelected') and 
		                                    DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd' order by svsd_mbnID asc";
		                    $r_svsddBank    = mysqli_query($confinance,$q_svsddBank) or die(mysql_error());
		                    $d_svsddBank    = mysqli_num_rows($r_svsddBank);
		                    if($d_svsddBank > 0 ){
		                        while($d_svsddBank = mysqli_fetch_assoc($r_svsddBank)) {

		                            $svsd_mbnID     = $d_svsddBank['svsdBandkID'];
		                            $getBankNameID  = $getBankNameID.', '.$d_svsddBank['svsdBandkID'];
		                            $q_bankName  = "SELECT * FROM masterfile_bankname WHERE mbn_id='$svsd_mbnID'";
		                            $r_bankName  = mysqli_query($confinance,$q_bankName) or die(mysql_error());
		                            $d_bankName  = mysqli_num_rows($r_bankName);
		                            if($d_bankName > 0 ){
		                                while($d_bankName = mysqli_fetch_assoc($r_bankName)) {

		                                    $mbn_abbreviation   = $d_bankName['mbn_abbreviation'];
		                                    $ArrayCount         = $ArrayCount + 1;

		                                }
		                            }
		                                
		                        }
		                    }

		                    $getBankNID         = substr($getBankNameID, 1);
		                    $BankNIDArray       = array_map('intval', explode(',', $getBankNID));
		                    $BankNIDSelected    = implode("','", $BankNIDArray);

					        if($ArrayCount == 1){

					            $q_svsdAmountTotal  = "SELECT SUM(svsd_amount) FROM cashflowheader_svsddetails WHERE svsd_status='confirmed' and 
					            					svsd_branchID='$branch_id' 
					                                and (DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd') and 
					                                svsd_mbnID='$BankNIDSelected'"; 
					            $r_svsdAmountTotal  = mysqli_query($confinance,$q_svsdAmountTotal) or die(mysql_error());
					            $d_svsdAmountTotal  = mysqli_fetch_row($r_svsdAmountTotal);
					            $svsdAmountTotal    = $d_svsdAmountTotal[0];
					            if($svsdAmountTotal === null || $svsdAmountTotal == 0){}else{
					                $totalBankAmount = $totalBankAmount + $svsdAmountTotal;
					            }

					        }else{

					            $svsd_mbankNameID = explode("','", $BankNIDSelected);

					            for ($i=0; $i < $ArrayCount; $i++) {

					                $svsd_mbnIDSelected = $svsd_mbankNameID[$i];
					                $q_svsdAmountTotal  = "SELECT SUM(svsd_amount) FROM cashflowheader_svsddetails WHERE svsd_status='confirmed' and 
					                					svsd_branchID='$branch_id' 
					                					and (DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd') and 
					                                    svsd_mbnID='$svsd_mbnIDSelected'"; 
					                $r_svsdAmountTotal  = mysqli_query($confinance,$q_svsdAmountTotal) or die(mysql_error());
					                $d_svsdAmountTotal  = mysqli_fetch_row($r_svsdAmountTotal);
					                $svsdAmountTotal    = $d_svsdAmountTotal[0];
					                if($svsdAmountTotal === null || $svsdAmountTotal == 0){}else{
					                    $totalBankAmount = $totalBankAmount + $svsdAmountTotal;
					                }
					            }

					        }

					        $q_svsdPartialDepo  = "SELECT SUM(svsd_amount) FROM cashflowheader_svsddetails WHERE svsd_mcfhID='8' and svsd_status='confirmed' 
					        					and svsd_branchID='$branch_id' and 
					        					(DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$periodDStart' and '$periodDEnd')"; 
					        $r_svsdPartialDepo  = mysqli_query($confinance,$q_svsdPartialDepo) or die(mysql_error());
					        $d_svsdPartialDepo  = mysqli_fetch_row($r_svsdPartialDepo);
					        $svsdPartialDepo    = $d_svsdPartialDepo[0];
				            if($svsdPartialDepo === null || $svsdPartialDepo == 0){}else{
				            	$totalBankAmount = $totalBankAmount + $svsdPartialDepo;
				            }

							$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$branch_creatBy'";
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

							if($d_svsdHeaderCount[0] == 0){
								$tbcolor = "danger";
							}else{
								$tbcolor = "success";
							}

							echo '
							
								<li class="list-group-item list-group-item-'.$tbcolor.'">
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
			                                	<p class="fw-medium text-truncate mb-0"> '.$branch_name.'</p>
		                                	</a>
		                                	<div class="text-dark fs-xs text-truncate">
												<i class="ri-building-4-line align-bottom text-dark"></i> '.$idCompanyName.'
											</div>
										</div>';

			                            echo '

				                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$branch_name.' Total">
					                            <a href="#" class="d-block text-body p-1 px-2" 
					                            	id="viewDetails*+*+*'.
						                            $branch_id.'*+*+*'.
						                            $branch_name.'*+*+*'.
						                            $periodDStart.'*+*+*'.
						                            $periodDEnd.'">
					                            	<i class="ri-funds-line text-'.$tbcolor.' align-bottom me-1"></i> '.number_format($totalBankAmount,2).'
					                            </a>
					                        </div>

				                    	';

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
	                        <div class="card rounded-0 border-bottom border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                    <div class="text-center py-5">
	                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any data in the List.</p>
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


	if($master_key === 'idcashFlowbranchlistViewDetails'){

		$_SESSION['RidCompany'] 		= $_POST["RidCompany"];
		$_SESSION['RidCompanyName'] 	= $_POST["RidCompanyName"];
		$_SESSION['Rbranch_id'] 		= $_POST["Rbranch_id"];
		$_SESSION['Rbranch_name'] 		= $_POST["Rbranch_name"];
		$_SESSION['Rbranch_FirstDay'] 	= date('Y-m-d', strtotime($_POST["Rbranch_FirstDay"]));
		$_SESSION['Rbranch_LastDay'] 	= date('Y-m-d', strtotime($_POST["Rbranch_LastDay"]));
		
	}

	// if($master_key === 'confirmedunLockEvent'){

	// 	$svsdse_id 	= $_POST['svsdse_id'];
	// 	$q_svsdSE 	= "UPDATE cashflowheader_svsdbeginend SET svsdse_status='posted' WHERE svsdse_id='$svsdse_id'";
	// 	$r_svsdSE 	= mysqli_query($confinance,$q_svsdSE) or die(mysql_error());
	// 	echo 'Successfully Altered!';

	// }


	include("conn_close.php");
	
 ?>