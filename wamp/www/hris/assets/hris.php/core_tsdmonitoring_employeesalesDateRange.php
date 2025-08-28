<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	// $config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$config_category 	= $_SESSION['config_category'];
	$trans_createdBy 	= $_SESSION['hris_EmpID'];
	$trans_createdAt 	= date('Y/m/d H:i:s');
	$trans_modifiedBy 	= $_SESSION['hris_EmpID'];
	$trans_modifiedAt	= date('Y/m/d H:i:s');



	if($master_key === 'mroTransactionlist'){

		$periodDStart 	= date('Y-m-d', strtotime($_POST['ta_periodStart']));
		$periodDEnd 	= date('Y-m-d', strtotime($_POST['ta_periodEnd']));
		$overTotal 		= 0;

		$q_countActive 	= "SELECT COUNT(*) FROM masterfile_employee WHERE me_status='active' order by me_EmpName asc"; 
		$r_countActive 	= mysqli_query($mgcservice,$q_countActive) or die(mysql_error());
		$d_countActive 	= mysqli_fetch_row($r_countActive);
		$TcountActive 	= $d_countActive[0];

		if($TcountActive == 0){
			$height = "230";
		}else if($TcountActive <= 9){
			$height = $TcountActive * 58.5;
		}else{
			$height = "527";
		}


		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_employee = "SELECT * FROM masterfile_employee WHERE me_status='active' order by me_EmpName asc";
			$r_employee = mysqli_query($mgcservice,$q_employee) or die(mysql_error());
			$d_employee	= mysqli_num_rows($r_employee);
			if($d_employee > 0 ){
				while($d_employee = mysqli_fetch_assoc($r_employee)) {

					$me_id 		= $d_employee['me_id'];
					$getName 	= strtoupper($d_employee['me_EmpName']);
					$me_EmpID 	= $d_employee['me_EmpID'];
					$me_mecID 	= $d_employee['me_mecID'];
					$me_target 	= $d_employee['me_target'];
					$me_status 	= $d_employee['me_status'];

					$q_mempcategory 	= "SELECT * FROM masterfile_employeecategory WHERE mec_id='$me_mecID'";
					$r_mempcategory 	= mysqli_query($mgcservice,$q_mempcategory) or die(mysql_error());
					$d_mempcategory 	= mysqli_num_rows($r_mempcategory);
					if($d_mempcategory > 0 ){
						while($d_mempcategory = mysqli_fetch_assoc($r_mempcategory)) {
							$mec_particular = strtoupper($d_mempcategory['mec_particular']);
				    	}
					}else{
						$mec_particular = "UNKNOWN";
					}

					$q_emphris = "SELECT * FROM masterfile_employee WHERE EmpID='$me_EmpID'";
					$r_emphris = mysqli_query($conhris,$q_emphris) or die(mysql_error());
					$d_emphris = mysqli_num_rows($r_emphris);
					if($d_emphris > 0 ){
						while($d_emphris = mysqli_fetch_assoc($r_emphris)) {

							$LName 			= htmlspecialchars_decode($d_emphris['LName'], ENT_QUOTES);
							$FName 			= htmlspecialchars_decode($d_emphris['FName'], ENT_QUOTES);
							$MName 			= htmlspecialchars_decode($d_emphris['MName'], ENT_QUOTES);
							$EmployeeName 	= $LName.', '.$FName.' '.$MName;
							$EmpName 		= strtoupper($EmployeeName);
							$src = "http://127.0.0.1/motormate_hrms/".$d_emphris['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_emphris['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}else{
						$EmpName 		= $getName;
						$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					}

					if($me_status === "active"){
						$bgcolor = "info";
					}else{
						$bgcolor = "danger";
					}

					$totalAmount 	= 0;
					$q_mtransactiondetails 	= "SELECT * FROM transaction_details as td, masterfile_transaction as mt, transaction_paid as tp 
											WHERE td.td_mtID=mt.trans_id and td.td_mtID=tp.tp_mttransID and td_status='active' 
                							and td.td_EmpID='$me_EmpID' and 
                							(DATE_FORMAT(tp.tp_tenderAt, '%Y-%m-%d') BETWEEN '$periodDStart' and '$periodDEnd') 
                							order by tp.tp_tenderAt asc";
					$r_mtransactiondetails 	= mysqli_query($mgcservice,$q_mtransactiondetails) or die(mysql_error());
					$d_mtransactiondetails	= mysqli_num_rows($r_mtransactiondetails);
					if($d_mtransactiondetails > 0 ){
						while($d_mtransactiondetails = mysqli_fetch_assoc($r_mtransactiondetails)) {

							$td_id 			= $d_mtransactiondetails['td_id'];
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

					$overTotal = $overTotal + $totalAmount;

					echo '

						<li class="list-group-item list-group-item-'.$bgcolor.'">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
	                                    <img src="'.$imagesource.'" class="rounded-circle header-profile-user" alt="">
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$me_EmpID.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$EmpName.'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate"><i class="ri-settings-2-line align-bottom text-success"></i> '.$mec_particular.'</div>
	                           	</div>
	                           	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Amount">
			                        <a href="#" class="d-block text-body p-1 px-2" 
			                            id="amount*+*+*'.
			                            $me_EmpID.'*+*+*'.
			                            $periodDStart.'*+*+*'.
			                            $periodDEnd.'*+*+*'.
			                            $EmpName.'">
			        					'.number_format($totalAmount,2).'
			                        </a>
			                    </div>';
			                    if($totalAmount != 0){
			                    	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Details">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="print*+*+*'.
					                            $me_EmpID.'*+*+*'.
					                            $periodDStart.'*+*+*'.
					                            $periodDEnd.'*+*+*'.
			                            		$EmpName.'">
			                					<i class="ri-printer-line text-success align-bottom me-1"></i>
				                            </a>
				                        </div>
			                    	';
			                    }
	                        echo'
	                        </div>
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
				                            <div class="spinner-border text-success" role="status">
				                                <span class="visually-hidden">Loading...</span>
				                            </div>
				                            <div class="mt-4">
				                                <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        	<p class="text-muted mb-0">We did not find any <code> no </code> Employee in the List.</p>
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

        $imagesource 	= "../../motormate_hrms/dist/img/temp.png";

        echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: 59px;">
				<ul class="list-unstyled chat-list">
		';

	        echo '
					
				<li class="list-group-item list-group-item-primary">
	                <div class="d-flex align-items-center">
	                    <div class="chat-user-img flex-shrink-0 me-2">
                            <div class="avatar-xs">
					            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="">
					                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
					            </div>
                            </div>
                        </div>
	                    <div class="flex-grow-1 overflow-hidden">
	                        <a href="#" 
	                        	id="idEmployee*+*+*" class="p-0">
	                        	<p class="fw-medium text-truncate mb-0">TOTAL</p>
	                        </a>
	                    </div>
	                    <div data-bs-toggle="tooltip" data-bs-placement="top" title="Total Amount">
	                        <a href="#" class="d-block text-body p-1 px-2" 
	                            id="amount*+*+*0*+*+*'.
	                            $periodDStart.'*+*+*'.
	                            $periodDEnd.'*+*+*ALL EMPLOYEE MECHANIC">
	        					'.number_format($overTotal,2).'
	                        </a>
	                    </div>';
	                    if($overTotal != 0){
	                    	echo '

	                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Details">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="print*+*+*0*+*+*'.
			                            $periodDStart.'*+*+*'.
			                            $periodDEnd.'*+*+*ALL EMPLOYEE MECHANIC">
	                					<i class="ri-printer-line text-success align-bottom me-1"></i>
		                            </a>
		                        </div>
	                    	';
	                    }
	                echo '</div>
	        	</li>

			';

		echo '
        		</ul>
        	</div>
        ';
	}


	if($master_key === 'mroTransactionlistPrint'){

		$_SESSION['printmroTransEmpID'] 	= $_POST['mroTransEmpID'];
		$_SESSION['printmroperiodStart'] 	= $_POST['mroperiodStart'];
		$_SESSION['printmroperiodEnd'] 		= $_POST['mroperiodEnd'];
		$_SESSION['printmroTransName'] 		= $_POST['mroTransName'];
		
	}

	include("conn_close.php");
	
 ?>