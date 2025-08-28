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
	
	if($master_key === 'idcashFlowbranchlist'){

		date_default_timezone_set("Asia/Manila");
		// $idperiodDate 	= date('Y-m-d', strtotime($_POST['idPeriodDate']));
		$listofmasterfilecompany 		= $_POST['listofmasterfilecompany'];
		$listofmasterfilecompanyName 	= $_POST['listofmasterfilecompanyName'];
		$idMonthNum 	= $_POST['idMonthNum'];
		$idYearNum 		= $_POST['idYearNum'];
		$d_svsdSumBDPD 	= 0;
		$getfirstDay 	= date('Y-m-d', strtotime($idYearNum.'-'.$idMonthNum.'-01'));
		$getLastDay 	= date("Y-m-t", strtotime($getfirstDay));
		// echo $getfirstDay.' '.$getLastDay;

		if($listofmasterfilecompany == 0){

			$listofmasterfilecompanyName 	= "";
			$counter 		= 0;
			$height 		= "260";

		}else{

			$q_count 	= "SELECT COUNT(*) FROM branch WHERE comp_id='$listofmasterfilecompany' and branch_status='active' order by branch_name asc"; 
			$r_count 	= mysqli_query($conhris,$q_count) or die(mysql_error());
			$d_count 	= mysqli_fetch_row($r_count);
			$counter 	= $d_count['0'];

			if($counter == 0){
				$height = "260";
			}else if($counter <= 10){
				$height = $counter * 58;
			}else{
				$height = "580";
			}
			
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_hrisbranch 	= "SELECT * FROM branch WHERE comp_id='$listofmasterfilecompany' and branch_status='active' order by branch_name asc";
			$r_hrisbranch 	= mysqli_query($conhris,$q_hrisbranch) or die(mysql_error());
			$d_hrisbranch	= mysqli_num_rows($r_hrisbranch);
			if($d_hrisbranch > 0 ){
				while($d_hrisbranch = mysqli_fetch_assoc($r_hrisbranch)) {

					$branch_id 		= $d_hrisbranch['branch_id'];
					$branch_name 	= $d_hrisbranch['branch_name'];
					$branch_creatBy = $d_hrisbranch['branch_createdBy'];

					$q_svsdCntH 	= "SELECT COUNT(*) FROM cashflowheader_svsddetails WHERE svsd_status='confirmed' and 
									svsd_branchID='$branch_id' and (DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$getfirstDay' and '$getLastDay')"; 
					$r_svsdCntH 	= mysqli_query($confinance,$q_svsdCntH) or die(mysql_error());
					$d_svsdCntH 	= mysqli_fetch_row($r_svsdCntH);

					$q_svsdSumBD 	= "SELECT SUM(svsd_amount) FROM cashflowheader_svsddetails WHERE svsd_mcfhID='1' and svsd_status='confirmed' and 
									svsd_branchID='$branch_id' and (DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$getfirstDay' and '$getLastDay')"; 
					$r_svsdSumBD 	= mysqli_query($confinance,$q_svsdSumBD) or die(mysql_error());
					$d_svsdSumBD 	= mysqli_fetch_row($r_svsdSumBD);

					$q_svsdSumPD 	= "SELECT SUM(svsd_amount) FROM cashflowheader_svsddetails WHERE svsd_mcfhID='8' and svsd_status='confirmed' and 
									svsd_branchID='$branch_id' and (DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$getfirstDay' and '$getLastDay')"; 
					$r_svsdSumPD 	= mysqli_query($confinance,$q_svsdSumPD) or die(mysql_error());
					$d_svsdSumPD 	= mysqli_fetch_row($r_svsdSumPD);

					$d_svsdSumBDPD 	= number_format($d_svsdSumBD[0] + $d_svsdSumPD[0],2);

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

					if($d_svsdCntH[0] == 0){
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
										<i class="ri-building-4-line align-bottom text-dark"></i> '.$listofmasterfilecompanyName.'
									</div>
								</div>';

	                            echo '

		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$branch_name.' Total">
			                            <a href="#" class="d-block text-body p-1 px-2" 
			                            	id="viewDetails*+*+*'.
				                            $branch_id.'*+*+*'.
				                            $branch_name.'*+*+*'.
				                            $getfirstDay.'*+*+*'.
				                            $getLastDay.'">
			                            	<i class="ri-funds-line text-'.$tbcolor.' align-bottom me-1"></i> '.$d_svsdSumBDPD.'
			                            </a>
			                        </div>

		                    	';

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

			

		// echo '#*#*#'.$counter;

	}


	if($master_key === 'idcashFlowbranchlistViewDetails'){

		$_SESSION['Rlistofmasterfilecompany'] 		= $_POST["Rlistofmasterfilecompany"];
		$_SESSION['RlistofmasterfilecompanyName'] 	= $_POST["RlistofmasterfilecompanyName"];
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