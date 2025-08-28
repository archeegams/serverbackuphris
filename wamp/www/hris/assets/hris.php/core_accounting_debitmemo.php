<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$datenowtime	= date('Y/m/d H:i:s');
	$datenow 		= date('Y-m-d');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$hris_yearhired = $_SESSION['hris_yearhired'];
	$hris_empstatus = $_SESSION['hris_empstatus'];
	$dbm_createdBy 	= $_SESSION['hris_EmpID'];
	$dbm_createdAt	= date('Y/m/d H:i:s');
	$dbm_modifiedBy = $_SESSION['hris_EmpID'];
	$dbm_modifiedAt	= date('Y/m/d H:i:s');
	$configCategory = $_SESSION['config_category'];

	if($master_key === 'showlistofmasterfiledebitmemo'){

		$EmpID 			= $_POST["EmpID"];
		$EmpAppID 		= $_POST["EmpAppID"];
		$idTodayYear 	= $_POST["idTodayYear"];

		$q_ddebitmemo 	= "SELECT COUNT(*) FROM deduction_debitmemo WHERE DATE_FORMAT(dbm_periodDate,'%Y')='$idTodayYear' and 
						dbm_EmpID='$EmpID' order by dbm_periodDate desc"; 
		$r_ddebitmemo 	= mysqli_query($conhris,$q_ddebitmemo) or die(mysql_error());
		$d_ddebitmemo 	= mysqli_fetch_row($r_ddebitmemo);
		$debitmemocount = $d_ddebitmemo[0];

		if($debitmemocount == 0){
			$height = "262";
		}else if($debitmemocount <= 3){
			$height = $debitmemocount * 95;
		}else{
			$height = "285";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-group list-group-flush">
		';

			$q_ddebitmemo 	= "SELECT * FROM deduction_debitmemo WHERE DATE_FORMAT(dbm_periodDate,'%Y')='$idTodayYear' and dbm_EmpID='$EmpID' 
							order by dbm_periodDate desc";
	        $r_ddebitmemo   = mysqli_query($conhris,$q_ddebitmemo) or die(mysql_error());
	        $d_ddebitmemo  	= mysqli_num_rows($r_ddebitmemo);
	        if($d_ddebitmemo > 0 ){
	            while($d_ddebitmemo = mysqli_fetch_assoc($r_ddebitmemo)) {

	                $dbm_id 			= $d_ddebitmemo['dbm_id'];
	                $dbm_serial 		= strtoupper($d_ddebitmemo['dbm_serial']);
	                $dbm_EmpID 			= $d_ddebitmemo['dbm_EmpID'];
	                $dbm_branchID 		= $d_ddebitmemo['dbm_branchID'];
	                $dbm_periodDateExt 	= date('F d, Y', strtotime($d_ddebitmemo['dbm_periodDate']));
	                $dbm_periodDate 	= date('d M, Y', strtotime($d_ddebitmemo['dbm_periodDate']));
	                $dbm_memoNumber 	= strtoupper($d_ddebitmemo['dbm_memoNumber']);
	                $dbm_particular 	= htmlspecialchars_decode($d_ddebitmemo['dbm_particular'], ENT_QUOTES);
	                $dbm_amount 		= $d_ddebitmemo['dbm_amount'];
	                $dbm_status 		= $d_ddebitmemo['dbm_status'];
	                $dbm_createdBy 		= $d_ddebitmemo['dbm_createdBy'];
	                $imagesource 		= "../../motormate_hrms/dist/img/temp.png";

	                $q_memployee = "SELECT * FROM masterfile_employee WHERE EmpID='$dbm_createdBy'";
					$r_memployee = mysqli_query($conhris,$q_memployee) or die(mysql_error());
					$d_memployee = mysqli_num_rows($r_memployee);
					if($d_memployee > 0 ){
						while($d_memployee = mysqli_fetch_assoc($r_memployee)) {

							if($d_memployee['MName'] === ""){
								$memployeeName = $d_memployee['FName'].' '.$d_memployee['LName'];
							}else{
								$memployeeName = $d_memployee['FName'].' '.substr($d_memployee['MName'],0,1).'. '.$d_memployee['LName'];
							}
							$memployeeName 	= str_replace("-", " - ", $memployeeName);
						    $memployeeName 	= ucwords(strtolower($memployeeName));
						    $memployeeName 	= str_replace(" - ", "-", $memployeeName);

							if($d_memployee['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_memployee['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_memployee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_memployee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$totaldeducted 	= 0;
					$totalbalance 	= 0;
					$q_ddforinout 	= "SELECT * FROM deduction_forinout WHERE dfo_mdfoID='13' and dfo_linkID='$dbm_id'";
					$r_ddforinout 	= mysqli_query($conhris,$q_ddforinout) or die(mysql_error());
					$d_ddforinout 	= mysqli_num_rows($r_ddforinout);
					if($d_ddforinout > 0 ){
						while($d_ddforinout = mysqli_fetch_assoc($r_ddforinout)) {
							$dfo_id 		= $d_ddforinout['dfo_id'];
							$dfo_balance 	= $d_ddforinout['dfo_balance'];
							$q_pyddforinout = "SELECT * FROM payroll_deductionsinout WHERE pout_dfoID='$dfo_id'";
							$r_pyddforinout = mysqli_query($conhris,$q_pyddforinout) or die(mysql_error());
							$d_pyddforinout = mysqli_num_rows($r_pyddforinout);
							if($d_pyddforinout > 0 ){
								while($d_pyddforinout = mysqli_fetch_assoc($r_pyddforinout)) {
									$pout_deducted 	= round($d_pyddforinout['pout_deducted'],2);
									$totaldeducted 	= $totaldeducted + $pout_deducted;
								}
							}
						}
					}else{
						$dfo_id 	= 0;
					}
					$totalbalance = $dbm_amount - $totaldeducted;

					if($dbm_status === "ongoing"){
						$bgcolor = "success";
					}else{
						$bgcolor = "danger";
					}

					echo '

						<li class="list-group-item border-top border-dashed">
	                        <div>
	                            <div class="d-flex align-items-start">
	                                <div class="flex-grow-1">
	                                    <div class="badge bg-'.$bgcolor.' bg-gradient mb-2">
	                                    	<i class="mdi mdi-star"></i> '.$dbm_serial.' : DEBIT#'.$dbm_memoNumber.'
	                                    </div>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <p class="text-secondary fs-sm">MDate : '.strtoupper($dbm_periodDate).'</p>
	                                </div>
	                            </div>

	                            <div class="d-flex align-items-start">

	                            	<div class="chat-user-img flex-shrink-0 me-3">
		                                <div class="avatar-xs">
								            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$memployeeName.'">
								                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
								            </div>
		                                </div>
		                            </div>
	                                
	                                <div class="flex-grow-1 text-muted">
	                                    <h5 class="fs-md mb-0">Particular : '.$dbm_particular.'</h5>
	                                    <p class="mb-0">Deduction: <b class="text-dark">'.number_format($dbm_amount,2).'</b></p>
	                                </div>
	                                <div class="flex-shrink-0">
	                                    <div class="hstack gap-3">';

	                                    	if($dbm_status === "ongoing"){

	                                    		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Balance">
									                    <a href="#" class="text-dark"
									                    	id="print*+*+*'.
									                    	$dbm_id.'*+*+*'.
									                    	$dbm_memoNumber.'*+*+*'.
									                    	$dbm_particular.'*+*+*'.
									                    	$dbm_periodDate.'*+*+*'.
									                    	$dbm_amount.'*+*+*'.
									                    	$dfo_id.'">
									                    	<b class="text-dark me-3">'.number_format($totalbalance,2).'</b>
									                    	<i class="ri-printer-line text-success align-bottom"></i>
									                    </a>
									                </div>
			                                	';

	                                    	}

		                                	if($dbm_status === "pending"){

		                                		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
									                    <a href="#" 
									                    	id="edit*+*+*'.
									                    	$dbm_id.'*+*+*'.
									                    	$dbm_memoNumber.'*+*+*'.
									                    	$dbm_particular.'*+*+*'.
									                    	$dbm_periodDate.'*+*+*'.
									                    	$dbm_amount.'*+*+*'.
									                    	$dfo_id.'">
									                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';
		                                		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
									                    <a href="#" 
									                    	id="remove*+*+*'.
									                    	$dbm_id.'*+*+*'.
									                    	$dbm_memoNumber.'*+*+*'.
									                    	$dbm_particular.'*+*+*'.
									                    	$dbm_periodDate.'*+*+*'.
									                    	$dbm_amount.'*+*+*'.
									                    	$dfo_id.'">
									                    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';

		                                	}else if($configCategory === "superadministrator"){

		                                    	echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
									                    <a href="#" 
									                    	id="edit*+*+*'.
									                    	$dbm_id.'*+*+*'.
									                    	$dbm_memoNumber.'*+*+*'.
									                    	$dbm_particular.'*+*+*'.
									                    	$dbm_periodDate.'*+*+*'.
									                    	$dbm_amount.'*+*+*'.
									                    	$dfo_id.'">
									                    	<i class="ri-pencil-line text-info align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';
		                                		echo '
			                                		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Force Remove">
									                    <a href="#" 
									                    	id="remove*+*+*'.
									                    	$dbm_id.'*+*+*'.
									                    	$dbm_memoNumber.'*+*+*'.
									                    	$dbm_particular.'*+*+*'.
									                    	$dbm_periodDate.'*+*+*'.
									                    	$dbm_amount.'*+*+*'.
									                    	$dfo_id.'">
									                    	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
									                    </a>
									                </div>
			                                	';

			                                }

	                                    echo '
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </li>

					';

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
				                                <h5 class="mt-2">" Hooray ! "</h5>
	                                        	<p class="text-muted mb-0">
	                                        		we did not find any debit memo in year <b class="text-dark">'.$idTodayYear.'.</b>
	                                        	</p>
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

	if($master_key === 'idAcctgDebitMemoModalConfirmationEvent'){
		
		$dbm_id 		= $_POST["dbm_id"];
		$dbm_EmpID 		= $_POST["dbm_EmpID"];
		$dbm_branchID 	= $_POST["dbm_branchID"];
		$dbm_periodDate = date("Y-m-d", strtotime($_POST["dbm_periodDate"]));
		$dbm_memoNumber = $_POST["dbm_memoNumber"];
		$dbm_particular = htmlspecialchars($_POST["dbm_particular"], ENT_QUOTES);
		$dbm_amount 	= $_POST["dbm_amount"];
		$dbm_serial 	= 'dbm'.substr(uniqid(), 5, 8);
		
		if($dbm_id == 0){

			$q_ddebitmemo = "SELECT COUNT(*) FROM deduction_debitmemo WHERE dbm_memoNumber='$dbm_memoNumber'"; 
			$r_ddebitmemo = mysqli_query($conhris,$q_ddebitmemo) or die(mysql_error());
			$d_ddebitmemo = mysqli_fetch_row($r_ddebitmemo);

			if($d_ddebitmemo[0] == 0){
				$q_indebitmemo 	= "INSERT INTO deduction_debitmemo VALUES(null,'$dbm_serial','$dbm_EmpID','$dbm_branchID','$dbm_periodDate',
								'$dbm_memoNumber','$dbm_particular','$dbm_amount','pending','$dbm_createdBy','$dbm_createdAt',
								'$dbm_modifiedBy','$dbm_modifiedAt')";
				$r_indebitmemo 	= mysqli_query($conhris,$q_indebitmemo) or die(mysql_error());
				echo "success";

			}else{
				echo "duplicate";
			}

		}else{

			$q_ddebitmemo = "SELECT COUNT(*) FROM deduction_debitmemo WHERE dbm_id='$dbm_id' and dbm_status='ongoing'"; 
			$r_ddebitmemo = mysqli_query($conhris,$q_ddebitmemo) or die(mysql_error());
			$d_ddebitmemo = mysqli_fetch_row($r_ddebitmemo);
			if($d_ddebitmemo[0] == 0){
				$q_updebitmemo 	= "UPDATE deduction_debitmemo SET dbm_periodDate='$dbm_periodDate', dbm_amount='$dbm_amount', 
								dbm_particular='$dbm_particular', dbm_modifiedBy='$dbm_modifiedBy', dbm_modifiedAt='$dbm_modifiedAt' 
								WHERE dbm_id='$dbm_id'";
				$r_updebitmemo 	= mysqli_query($conhris,$q_updebitmemo) or die(mysql_error());
				echo "altered";
			}else{
				echo "alteredpayroll";
			}

		}
	}

	if($master_key === 'idAcctgDebitMemoModalRemoveEvent'){

		$dbm_id 		= $_POST["dbm_id"];
		$q_ddebitmemo 	= "SELECT COUNT(*) FROM deduction_debitmemo WHERE dbm_id='$dbm_id' and dbm_status='ongoing'"; 
		$r_ddebitmemo 	= mysqli_query($conhris,$q_ddebitmemo) or die(mysql_error());
		$d_ddebitmemo 	= mysqli_fetch_row($r_ddebitmemo);
		if($d_ddebitmemo[0] == 0){
			$q_delddebitmemo 	= "DELETE FROM deduction_debitmemo WHERE dbm_id='$dbm_id'";
			$r_delddebitmemo 	= mysqli_query($conhris,$q_delddebitmemo) or die(mysql_error());
			echo "success";
		}else{
			echo "alteredpayroll";
		}
		

	}

	if($master_key === 'showlistofmasterfiledebitmemoprint'){

		$_SESSION['lpdbm_id'] 				=  $_POST["dbm_id"];
		$_SESSION['lpdbm_periodDate'] 		=  strtoupper(date('d M, Y', strtotime($_POST["dbm_periodDate"])));
		$_SESSION['lpdbm_amount'] 			=  $_POST["dbm_amount"];
		$_SESSION['lpdbm_particular'] 		=  $_POST["dbm_particular"];
		$_SESSION['lpdbm_EmpIDFirst'] 		=  $_POST["dbm_EmpIDFirst"];
		$_SESSION['lpmemployeeNameFirst'] 	=  $_POST["memployeeNameFirst"];
		$_SESSION['lpdbm_EmpIDSecond'] 		=  $_POST["dbm_EmpIDSecond"];
		$_SESSION['lpmemployeeNameSecond'] 	=  $_POST["memployeeNameSecond"];
		$_SESSION['lpdbm_memoNumber'] 		=  $_POST["dbm_memoNumber"];
		$_SESSION['lpdbm_EmpID'] 			=  $_POST["dbm_EmpID"];
		$_SESSION['lpcompName'] 			=  $_POST["compName"];
		$_SESSION['lpidEmpFullName'] 		=  $_POST["idEmpFullName"];
		$_SESSION['lpdbm_amountWrd'] 		=  $_POST["dbm_amountWrd"];
		$_SESSION['lpdbm_particularWrd'] 	=  $_POST["dbm_particularWrd"];
		$_SESSION['lpdbm_periodDateExt'] 	=  strtoupper($_POST["dbm_periodDateExt"]);
		$_SESSION['lpcurrentAddress'] 		=  strtoupper($_POST["currentAddress"]);
		
		echo "Successfully Printable!";

	}

	include("conn_close.php");
	
 ?>