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

		$idSearchTransaction = $_POST['idSearchTransaction'];

		$q_mtransactioncnt 	= "SELECT COUNT(*) FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_paid as tp WHERE 
							mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and (mt.trans_serial LIKE '%".$idSearchTransaction."%' or 
							mcu.mcu_name LIKE '%".$idSearchTransaction."%' or mt.trans_id LIKE '%".$idSearchTransaction."%' or 
							tp.tp_number LIKE '%".$idSearchTransaction."%') order by mt.trans_ending desc limit 0,15";
		$r_mtransactioncnt 	= mysqli_query($mgcservice,$q_mtransactioncnt) or die(mysql_error());
		$d_mtransactioncnt 	= mysqli_fetch_row($r_mtransactioncnt);
		$mtranscounter 		= $d_mtransactioncnt[0];
		if($mtranscounter == 0){
			$height = "230";
		}else if($mtranscounter <= 10){
			$height = $mtranscounter * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_mtransaction = "SELECT * FROM masterfile_transaction as mt, masterfile_customer as mcu, transaction_paid as tp WHERE 
							mt.trans_mcuID=mcu.mcu_id and mt.trans_id=tp.tp_mttransID and (mt.trans_serial LIKE '%".$idSearchTransaction."%' or 
							mcu.mcu_name LIKE '%".$idSearchTransaction."%' or mt.trans_id LIKE '%".$idSearchTransaction."%'  or 
							tp.tp_number LIKE '%".$idSearchTransaction."%') order by mt.trans_ending desc limit 0,15";
			$r_mtransaction = mysqli_query($mgcservice,$q_mtransaction) or die(mysql_error());
			$d_mtransaction	= mysqli_num_rows($r_mtransaction);
			if($d_mtransaction > 0 ){
				while($d_mtransaction = mysqli_fetch_assoc($r_mtransaction)) {

					$trans_id 			= $d_mtransaction['trans_id'];
					$trans_idmro		= str_pad($trans_id, 9, '0', STR_PAD_LEFT);
					$trans_serial 		= $d_mtransaction['trans_serial'];
					$mcu_name 			= $d_mtransaction['mcu_name'];
					$trans_mcuPN 		= $d_mtransaction['trans_mcuPN'];
					$trans_mileage 		= $d_mtransaction['trans_mileage'];
					$trans_mpnID 		= $d_mtransaction['trans_mpnID'];
					$trans_mumID 		= $d_mtransaction['trans_mumID'];
					$trans_status 		= $d_mtransaction['trans_status'];
					$tp_number 			= $d_mtransaction['tp_number'];
					$trans_duration 	= date('h:i:s', strtotime($d_mtransaction['trans_duration']));
					$createdPeriod 		= date('M-d-Y', strtotime($d_mtransaction['trans_createdAt']));
					$createdTime 		= date('h:iA', strtotime($d_mtransaction['trans_createdAt']));
					$trans_createdBy 	= $d_mtransaction['trans_createdBy'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$trans_createdBy'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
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

						$EmpName 		= "Error";
						$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					}
					
					$q_rcount = "SELECT COUNT(*) FROM transaction_details WHERE td_mtID='$trans_id' and td_status='active'"; 
					$r_rcount = mysqli_query($mgcservice,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

					echo '
					
						<li class="list-group-item list-group-item-success">
	                        <div class="d-flex align-items-center">
	                            <div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="Receptionist: '.$EmpName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$trans_id.'" 
	                                	id="idDetails*+*+*'.
	                                	$trans_id.'" 
	                                	class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">MRO'.
	                                		strtoupper($trans_idmro).' • '.strtoupper($mcu_name).'
	                                	</p>
	                                </a>
	                                <div class="text-dark fs-xs text-truncate"><i class="ri-e-bike-line align-bottom text-success me-1"></i>'.strtoupper($createdPeriod).', '.strtoupper($createdTime).' 
	                                </div>
	                            </div>';

	                            echo '
		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Receipt Number">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="receiptNumber*+*+*'.
				                            $trans_id.'">
                        					'.$tp_number.'
			                            </a>
			                        </div>
		                    	';

				            	echo '
		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print Details">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="print*+*+*'.
				                            $trans_id.'">
                        					<i class="ri-printer-line text-success align-bottom me-1"></i>
			                            </a>
			                        </div>

		                    	';
		                    	echo '
		                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Print POS">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="printpos*+*+*'.
				                            $trans_id.'">
                        					<i class="ri-printer-line text-primary align-bottom me-1"></i>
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
	                                        <div class="spinner-border text-success" role="status">
	                                            <span class="visually-hidden">Loading...</span>
	                                        </div>
	                                        <div class="mt-4">
	                                            <h5 class="mt-2">" Uh oh, No Search Found "</h5>
		                                        <p class="text-muted mb-0">We did not find any '.$idSearchTransaction.' in the List.</p>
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


	if($master_key === 'mroTransactionlistPrint'){

		$_SESSION['printtrans_id'] 	= $_POST['mroTransID'];

	}

	if($master_key === 'mroTransactionlist_printPos'){

		$_SESSION['orderSlipTransID'] 	= $_POST['mroTransID'];
	}

	include("conn_close.php");
	
 ?>