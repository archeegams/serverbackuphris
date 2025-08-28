<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mpb_createdBy 	= $_SESSION['hris_EmpID'];
	$mpb_createdAt 	= date('Y/m/d H:i:s');
	$mpb_modifiedBy = $_SESSION['hris_EmpID'];
	$mpb_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'listofmasterfilePassbook'){

		$mpassbooksearch = $_POST['mpassbooksearch'];
		$q_mpassbookcnt = "SELECT COUNT(*) FROM masterfile_passbook WHERE (mpb_particular LIKE '%".$mpassbooksearch."%' or 
						mpb_number LIKE '%".$mpassbooksearch."%') order by mpb_status asc, mpb_id desc limit 0,30"; 
		$r_mpassbookcnt = mysqli_query($confinance,$q_mpassbookcnt) or die(mysql_error());
		$d_mpassbookcnt = mysqli_fetch_row($r_mpassbookcnt);
		$mpassbookcount = $d_mpassbookcnt[0];

		if($mpassbookcount == 0){
			$height = "230";
		}else if($mpassbookcount <= 10){
			$height = $mpassbookcount * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_mpassbook 	= "SELECT * FROM masterfile_passbook WHERE (mpb_particular LIKE '%".$mpassbooksearch."%' or 
							mpb_number LIKE '%".$mpassbooksearch."%') order by mpb_status asc, mpb_id desc limit 0,30";
			$r_mpassbook 	= mysqli_query($confinance,$q_mpassbook) or die(mysql_error());
			$d_mpassbook 	= mysqli_num_rows($r_mpassbook);
			if($d_mpassbook > 0 ){
				while($d_mpassbook = mysqli_fetch_assoc($r_mpassbook)) {

					$mpb_id 		= $d_mpassbook['mpb_id'];
					$mpb_serial 	= $d_mpassbook['mpb_serial'];
					$mpb_number 	= $d_mpassbook['mpb_number'];
					$mpb_particular = $d_mpassbook['mpb_particular'];
					$mpb_balance 	= $d_mpassbook['mpb_balance'];
					$mpb_status 	= $d_mpassbook['mpb_status'];
					$mpb_mcompID 	= $d_mpassbook['mpb_mcompID'];
					$mpb_createdBy 	= $d_mpassbook['mpb_createdBy'];
					$mpb_periodDate = date('d M, Y', strtotime($d_mpassbook['mpb_periodDate']));
					$imagesource 	= "../assets/images/hris.icon/hris.company.png";

					$q_cibendingbal = "SELECT * FROM cashinbank_mendingbalance WHERE cibbal_mpbID='$mpb_id' order by cibbal_closedDate asc limit 0,1";
					$r_cibendingbal = mysqli_query($confinance,$q_cibendingbal) or die(mysql_error());
					$d_cibendingbal = mysqli_num_rows($r_cibendingbal);
					if($d_cibendingbal > 0 ){
						while($d_cibendingbal = mysqli_fetch_assoc($r_cibendingbal)) {
							$cibbal_closedDate = 'Beginning Date : '.strtoupper(date('M d, Y', strtotime($d_cibendingbal['cibbal_closedDate'])));
						}
					}else{
						$cibbal_closedDate = "No Beginning Date";
					}

					$q_mcompany = "SELECT * FROM masterfile_company WHERE mcomp_id='$mpb_mcompID'";
					$r_mcompany = mysqli_query($confinance,$q_mcompany) or die(mysql_error());
					$d_mcompany = mysqli_num_rows($r_mcompany);
					if($d_mcompany > 0 ){
						while($d_mcompany = mysqli_fetch_assoc($r_mcompany)) {
							$mcomp_particular = strtoupper($d_mcompany['mcomp_particular']);
						}
					}else{
						$mcomp_particular = "Error";
					}

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mpb_createdBy'";
					$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
					$d_employee = mysqli_num_rows($r_employee);
					if($d_employee > 0 ){
						while($d_employee = mysqli_fetch_assoc($r_employee)) {

							$EmpName 	= $d_employee['FName'].' '.$d_employee['LName'];
							$imgsource 	= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($imgsource)) {
								$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}else{
						$EmpName 		= "Error";
						$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					}

					$q_rcount = "SELECT COUNT(*) FROM cashinbank_transaction WHERE cibt_mpbID='$mpb_id'"; 
					$r_rcount = mysqli_query($confinance,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mpb_status === "inactive"){
		            	$bgcolor 	= "danger";
		            }else if($mpb_status === "active"){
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
	                                <a href="#'.$mpb_id.'" class="p-0"
	                                	id="idEmployee*+*+*'.
	                                	$mpb_id.'*+*+*'.
			                            $mpb_particular.'*+*+*'.
			                            $d_rcount[0].'*+*+*'.
			                            $mpb_status.'*+*+*'.
			                            $mpb_number.'*+*+*'.
			                            $mpb_balance.'*+*+*'.
			                            $mcomp_particular.'*+*+*'.
			                            $mpb_periodDate.'">
	                                	<p class="fw-medium text-truncate mb-0">'.$mpb_particular.', '.$mcomp_particular.'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate"><i class="ri-bank-line align-bottom text-muted"></i> '.$mpb_number.', '.$cibbal_closedDate.'
	                                </div>
	                            </div>';

	                            echo '

	                            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="Beginning Balance">
			                            <a href="#" class="d-block text-body p-1 px-2" 
				                            id="balance*+*+*'.
				                            $mpb_id.'*+*+*'.
				                            $mpb_particular.'*+*+*'.
				                            $d_rcount[0].'*+*+*'.
				                            $mpb_status.'*+*+*'.
				                            $mpb_number.'*+*+*'.
				                            $mpb_balance.'*+*+*'.
				                            $mcomp_particular.'*+*+*'.
			                            	$mpb_periodDate.'">
			                            	<b class="text-dark">'.number_format($mpb_balance,2).'</b>
			                            </a>
			                        </div>

	                            ';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mpb_id.'*+*+*'.
					                            $mpb_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpb_status.'*+*+*'.
					                            $mpb_number.'*+*+*'.
					                            $mpb_balance.'*+*+*'.
				                            	$mcomp_particular.'*+*+*'.
			                            		$mpb_periodDate.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mpb_id.'*+*+*'.
					                            $mpb_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpb_status.'*+*+*'.
					                            $mpb_number.'*+*+*'.
					                            $mpb_balance.'*+*+*'.
				                            	$mcomp_particular.'*+*+*'.
			                            		$mpb_periodDate.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mpb_id.'*+*+*'.
					                            $mpb_particular.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mpb_status.'*+*+*'.
					                            $mpb_number.'*+*+*'.
					                            $mpb_balance.'*+*+*'.
				                            	$mcomp_particular.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>

			                    	';

		                        }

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
	                                        <p class="text-muted mb-0">We did not find any '.$mpassbooksearch.' in the List.</p>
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

	if($master_key === 'idmasterfilepassbookModalConfirmationEvent'){

		$mpb_id 			= $_POST["mpb_id"];
		$mpb_number 		= $_POST["mpb_number"];
		$mpb_particular 	= $_POST["mpb_particular"];
		$mpb_status 		= $_POST["mpb_status"];
		$mpb_balance 		= $_POST["mpb_balance"];
		$mpb_mcompID 		= $_POST["mpb_mcompID"];
		$mpb_periodDate 	= date('Y-m-d', strtotime($_POST["mpb_periodDate"]));
		$mpb_tcode 			= strtoupper($_POST["mpb_number"]);
		$mpb_tparticular 	= strtoupper($_POST["mpb_particular"]);
		$mpb_serial 		= 'mpb'.substr(uniqid(), 5, 8);
		$selectedYear 		= date('Y', strtotime($_POST["mpb_periodDate"]));
		$selectedMonth 		= date('m', strtotime($_POST["mpb_periodDate"]));
		$getpreviousmonth 	= $selectedMonth - 1;
		if($getpreviousmonth == 0){
			$selectedMonth 	= 12;
			$selectedYear 	= $selectedYear - 1;
		}else{
			$selectedMonth 	= $getpreviousmonth;
		}
		$previousLastDate 	= date('Y-m-t', strtotime($selectedYear . '-' . $selectedMonth));

		if($mpb_id == 0){

			$q_mpassbookcnr = "SELECT COUNT(*) FROM masterfile_passbook WHERE Ucase(mpb_particular)='$mpb_tparticular' or 
							Ucase(mpb_number)='$mpb_tcode'"; 
			$r_mpassbookcnr = mysqli_query($confinance,$q_mpassbookcnr) or die(mysql_error());
			$d_mpassbookcnr = mysqli_fetch_row($r_mpassbookcnr);

			if($d_mpassbookcnr[0] == 0){

				$q_inmpassbook 	= "INSERT INTO masterfile_passbook VALUES(null,'$mpb_serial','$mpb_periodDate','$mpb_number','$mpb_particular',
								'$mpb_balance','$mpb_mcompID','$mpb_status','$mpb_createdBy','$mpb_createdAt','$mpb_modifiedBy','$mpb_modifiedAt')";
				$r_inmpassbook 	= mysqli_query($confinance,$q_inmpassbook) or die(mysql_error());
				$cibbal_mpbID 	= mysqli_insert_id($confinance);
				$mpb_serial 	= 'cibbal'.substr(uniqid(), 5, 8);

				$q_inendingbal 	= "INSERT INTO cashinbank_mendingbalance VALUES(null,'$mpb_serial','$cibbal_mpbID','$previousLastDate',
								'$mpb_balance','$mpb_createdBy','$mpb_createdAt','$mpb_modifiedBy','$mpb_modifiedAt')";
				$r_inendingbal 	= mysqli_query($confinance,$q_inendingbal) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_endingbalcnt = "SELECT COUNT(*) FROM cashinbank_mendingbalance WHERE cibbal_mpbID='$mpb_id' and cibbal_closedDate='$previousLastDate'"; 
			$r_endingbalcnt = mysqli_query($confinance,$q_endingbalcnt) or die(mysql_error());
			$d_endingbalcnt = mysqli_fetch_row($r_endingbalcnt);

			$q_upmpassbook 	= "UPDATE masterfile_passbook SET mpb_number='$mpb_number', mpb_periodDate='$mpb_periodDate', 
							mpb_particular='$mpb_particular', mpb_balance='$mpb_balance', mpb_mcompID='$mpb_mcompID', 
							mpb_status='$mpb_status', mpb_modifiedBy='$mpb_modifiedBy', mpb_modifiedAt='$mpb_modifiedAt' 
							WHERE mpb_id='$mpb_id'";
			$r_upmpassbook 	= mysqli_query($confinance,$q_upmpassbook) or die(mysql_error());

			if($d_endingbalcnt[0] == 0){
				$mpb_serial 	= 'cibbal'.substr(uniqid(), 5, 8);
				$q_inendingbal 	= "INSERT INTO cashinbank_mendingbalance VALUES(null,'$mpb_serial','$mpb_id','$previousLastDate',
								'$mpb_balance','$mpb_createdBy','$mpb_createdAt','$mpb_modifiedBy','$mpb_modifiedAt')";
				$r_inendingbal 	= mysqli_query($confinance,$q_inendingbal) or die(mysql_error());
			}else{
				$q_upendingbal 	= "UPDATE cashinbank_mendingbalance SET cibbal_amount='$mpb_balance' WHERE cibbal_mpbID='$mpb_id' and 
								cibbal_closedDate='$previousLastDate'";
				$r_upendingbal 	= mysqli_query($confinance,$q_upendingbal) or die(mysql_error());
			}

			echo "altered";

		}
	}


	if($master_key === 'idmasterfilepassbookModalConfirmationRemoveEvent'){

		$mpb_id 		= $_POST["mpb_id"];
		$q_delmpassbook = "DELETE FROM masterfile_passbook WHERE mpb_id='$mpb_id'";
		$r_delmpassbook = mysqli_query($confinance,$q_delmpassbook) or die(mysql_error());

		$q_delendingbal = "DELETE FROM cashinbank_mendingbalance WHERE cibbal_mpbID='$mpb_id'";
		$r_delendingbal = mysqli_query($confinance,$q_delendingbal) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>