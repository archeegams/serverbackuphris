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

	if($master_key === 'listofcashinbankTransaction'){

		$totalwithdrawal 		= 0;
		$totaldeposited 		= 0;
		$overalltotalamount 	= 0;
		$cibtransactionsearch 	= $_POST['cibtransactionsearch'];
		$cibt_periodDateStart 	= date("Y-m-d",strtotime($_POST['cibt_periodDateStart']));
		$cibt_periodDateEnd 	= date("Y-m-d",strtotime($_POST['cibt_periodDateEnd']));
		$mpbID 					= $_POST['mpbID'];
		$mpbtID 				= $_POST['mpbtID'];
		$mpbcID 				= $_POST['mpbcID'];
		$mpbscID 				= $_POST['mpbscID'];

		if($mpbID != 0 && $mpbtID != 0 && $mpbcID != 0 && $mpbscID != 0){

			$q_cibtransactioncnt = "SELECT COUNT(*) FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and cibt_mpbtID='$mpbtID' and 
								cibt_mpbcID='$mpbcID' and cibt_mpbscID='$mpbscID' and 
								(cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
								(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
								order by cibt_periodDate asc, cibt_id asc";
			$r_cibtransactioncnt = mysqli_query($confinance,$q_cibtransactioncnt) or die(mysql_error());
			$d_cibtransactioncnt = mysqli_fetch_row($r_cibtransactioncnt);
			$cibtransactioncount = $d_cibtransactioncnt[0];

		}else if($mpbID != 0 && $mpbtID != 0 && $mpbcID != 0){

			$q_cibtransactioncnt = "SELECT COUNT(*) FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and cibt_mpbtID='$mpbtID' and 
								cibt_mpbcID='$mpbcID' and (cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
								(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
								order by cibt_periodDate asc, cibt_id asc";
			$r_cibtransactioncnt = mysqli_query($confinance,$q_cibtransactioncnt) or die(mysql_error());
			$d_cibtransactioncnt = mysqli_fetch_row($r_cibtransactioncnt);
			$cibtransactioncount = $d_cibtransactioncnt[0];

		}else if($mpbID != 0 && $mpbtID == 0 && $mpbcID != 0 && $mpbscID == 0){

			$q_cibtransactioncnt = "SELECT COUNT(*) FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and 
								cibt_mpbcID='$mpbcID' and (cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
								(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
								order by cibt_periodDate asc, cibt_id asc";
			$r_cibtransactioncnt = mysqli_query($confinance,$q_cibtransactioncnt) or die(mysql_error());
			$d_cibtransactioncnt = mysqli_fetch_row($r_cibtransactioncnt);
			$cibtransactioncount = $d_cibtransactioncnt[0];

		}else if($mpbID != 0 && $mpbtID == 0 && $mpbcID != 0 && $mpbscID != 0){

			$q_cibtransactioncnt = "SELECT COUNT(*) FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and 
								cibt_mpbcID='$mpbcID' and cibt_mpbscID='$mpbscID' and 
								(cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
								(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
								order by cibt_periodDate asc, cibt_id asc";
			$r_cibtransactioncnt = mysqli_query($confinance,$q_cibtransactioncnt) or die(mysql_error());
			$d_cibtransactioncnt = mysqli_fetch_row($r_cibtransactioncnt);
			$cibtransactioncount = $d_cibtransactioncnt[0];

		}else if($mpbID != 0 && $mpbtID == 0 && $mpbcID == 0 && $mpbscID == 0){

			$q_cibtransactioncnt = "SELECT COUNT(*) FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and 
								(cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
								(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
								order by cibt_periodDate asc, cibt_id asc";
			$r_cibtransactioncnt = mysqli_query($confinance,$q_cibtransactioncnt) or die(mysql_error());
			$d_cibtransactioncnt = mysqli_fetch_row($r_cibtransactioncnt);
			$cibtransactioncount = $d_cibtransactioncnt[0];

		}else if($mpbID != 0 && $mpbtID != 0){

			$q_cibtransactioncnt = "SELECT COUNT(*) FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and cibt_mpbtID='$mpbtID' and 
								(cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
								(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
								order by cibt_periodDate asc, cibt_id asc";
			$r_cibtransactioncnt = mysqli_query($confinance,$q_cibtransactioncnt) or die(mysql_error());
			$d_cibtransactioncnt = mysqli_fetch_row($r_cibtransactioncnt);
			$cibtransactioncount = $d_cibtransactioncnt[0];

		}else{

			$cibtransactioncount = 0;

		}
			

		if($cibtransactioncount == 0){
			$height = "230";
		}else if($cibtransactioncount <= 10){
			$height = $cibtransactioncount * 58.5;
		}else{
			$height = "585";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($cibtransactioncount == 0){

				if($cibtransactionsearch === ""){
					$cibtransactionsearch = "_blank";
				}

				echo '

					<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">
	                    <div>
	                        <div class="card rounded-0 border-bottom border-top border-dashed">
	                            <div class="card rounded-0 border-0 shadow-none mb-0">
	                                <div class="card-body">
	                                    <div class="text-center py-5">
	                                        <i class="ph-magnifying-glass fs-1 text-primary"></i>
	                                        <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                        <p class="text-muted mb-0">We did not find any <b class="text-dark">'.$cibtransactionsearch.'</b> in the List.</p>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>

				';

			}else{

				if($mpbID != 0 && $mpbtID != 0 && $mpbcID != 0 && $mpbscID != 0){

					$q_cibtransaction = "SELECT * FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and cibt_mpbtID='$mpbtID' 
									and cibt_mpbcID='$mpbcID' and cibt_mpbscID='$mpbscID' and 
									(cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
									(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
									order by cibt_periodDate asc, cibt_id asc";

				}else if($mpbID != 0 && $mpbtID != 0 && $mpbcID != 0){

					$q_cibtransaction = "SELECT * FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and cibt_mpbtID='$mpbtID' and 
									cibt_mpbcID='$mpbcID' and (cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
									(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
									order by cibt_periodDate asc, cibt_id asc";

				}else if($mpbID != 0 && $mpbtID == 0 && $mpbcID != 0 && $mpbscID == 0){

					$q_cibtransaction = "SELECT * FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and cibt_mpbcID='$mpbcID' and 
									(cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
									(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
									order by cibt_periodDate asc, cibt_id asc";

				}else if($mpbID != 0 && $mpbtID == 0 && $mpbcID != 0 && $mpbscID != 0){

					$q_cibtransaction = "SELECT * FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and 
									cibt_mpbcID='$mpbcID' and cibt_mpbscID='$mpbscID' and 
									(cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
									(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
									order by cibt_periodDate asc, cibt_id asc";

				}else if($mpbID != 0 && $mpbtID == 0 && $mpbcID == 0 && $mpbscID == 0){

					$q_cibtransaction = "SELECT * FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and 
									(cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
									(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
									order by cibt_periodDate asc, cibt_id asc";

				}else if($mpbID != 0 && $mpbtID != 0){

					$q_cibtransaction = "SELECT * FROM cashinbank_transaction WHERE cibt_mpbID='$mpbID' and cibt_mpbtID='$mpbtID' and 
									(cibt_periodDate between '$cibt_periodDateStart' and '$cibt_periodDateEnd') and 
									(cibt_particular LIKE '%".$cibtransactionsearch."%' or cibt_particular LIKE '%".$cibtransactionsearch."%') 
									order by cibt_periodDate asc, cibt_id asc";
				}
				$r_cibtransaction 	= mysqli_query($confinance,$q_cibtransaction) or die(mysql_error());
				$d_cibtransaction	= mysqli_num_rows($r_cibtransaction);
				if($d_cibtransaction > 0 ){
					while($d_cibtransaction = mysqli_fetch_assoc($r_cibtransaction)) {

						$cibt_id 			= $d_cibtransaction['cibt_id'];
						$cibt_serial 		= $d_cibtransaction['cibt_serial'];
						$cibt_periodDate 	= date('d M, Y', strtotime($d_cibtransaction['cibt_periodDate']));
						$cibt_mpbID 		= $d_cibtransaction['cibt_mpbID'];
						$cibt_mpbtID 		= $d_cibtransaction['cibt_mpbtID'];
						$cibt_mpbcID 		= $d_cibtransaction['cibt_mpbcID'];
						$cibt_mpbscID 		= $d_cibtransaction['cibt_mpbscID'];

						$cibt_particular 	= htmlspecialchars_decode($d_cibtransaction['cibt_particular'], ENT_QUOTES);
						$cibt_amount 		= $d_cibtransaction['cibt_amount'];
						$cibt_createdBy 	= $d_cibtransaction['cibt_createdBy'];
						$cibt_createdAt 	= strtoupper(date('M d, Y h:iA', strtotime($d_cibtransaction['cibt_createdAt'])));
						$imagesource 		= "../assets/images/hris.icon/hris.company.png";

						$q_mpbType = "SELECT * FROM masterfile_passbooktype WHERE mpbt_id='$cibt_mpbtID'";
						$r_mpbType = mysqli_query($confinance,$q_mpbType) or die(mysql_error());
						$d_mpbType = mysqli_num_rows($r_mpbType);
						if($d_mpbType > 0 ){
							while($d_mpbType = mysqli_fetch_assoc($r_mpbType)) {
								$mpbt_particular = strtoupper($d_mpbType['mpbt_particular']);
							}
						}else{
							$mpbt_particular = "Error";
						}

						$q_mpbSubcategory 	= "SELECT * FROM masterfile_passbooksubcategory WHERE mpbsc_id='$cibt_mpbscID'";
						$r_mpbSubcategory 	= mysqli_query($confinance,$q_mpbSubcategory) or die(mysql_error());
						$d_mpbSubcategory 	= mysqli_num_rows($r_mpbSubcategory);
						if($d_mpbSubcategory > 0 ){
							while($d_mpbSubcategory = mysqli_fetch_assoc($r_mpbSubcategory)) {
								$mpbsc_particular = htmlspecialchars_decode($d_mpbSubcategory['mpbsc_particular'], ENT_QUOTES);
							}
						}else{
							$mpbsc_particular = "Error";
						}

						$q_mpbpassbook = "SELECT * FROM masterfile_passbook WHERE mpb_id='$cibt_mpbID'";
						$r_mpbpassbook = mysqli_query($confinance,$q_mpbpassbook) or die(mysql_error());
						$d_mpbpassbook = mysqli_num_rows($r_mpbpassbook);
						if($d_mpbpassbook > 0 ){
							while($d_mpbpassbook = mysqli_fetch_assoc($r_mpbpassbook)) {
								$mpb_number 	= strtoupper($d_mpbpassbook['mpb_number']);
								$mpb_particular = strtoupper($d_mpbpassbook['mpb_particular']);
								$numparticular 	= trim(strtoupper($d_mpbpassbook['mpb_number']).', '.strtoupper($d_mpbpassbook['mpb_particular']));
							}
						}else{
							$mpb_number 	= "Error";
							$mpb_particular = "Error";
							$numparticular 	= "Error";;
						}

						$q_mpbCategory = "SELECT * FROM masterfile_passbookcategory WHERE mpbc_id='$cibt_mpbcID'";
						$r_mpbCategory = mysqli_query($confinance,$q_mpbCategory) or die(mysql_error());
						$d_mpbCategory = mysqli_num_rows($r_mpbCategory);
						if($d_mpbCategory > 0 ){
							while($d_mpbCategory = mysqli_fetch_assoc($r_mpbCategory)) {
								$mpbc_particular = strtoupper($d_mpbCategory['mpbc_particular']);
							}
						}else{
							$mpbc_particular = "Error";
						}

						$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$cibt_createdBy'";
						$r_employee = mysqli_query($conhris,$d_employee) or die(mysql_error());
						$d_employee = mysqli_num_rows($r_employee);
						if($d_employee > 0 ){
							while($d_employee = mysqli_fetch_assoc($r_employee)) {

								if($d_employee['MName'] === ""){
									$employeeName = $d_employee['FName'].' '.$d_employee['LName'];
								}else{
									$employeeName = $d_employee['FName'].' '.substr($d_employee['MName'],0,1).'. '.$d_employee['LName'];
								}
								$employeeName 	= str_replace("-", " - ", $employeeName);
							    $employeeName 	= ucwords(strtolower($employeeName));
							    $employeeName 	= str_replace(" - ", "-", $employeeName);
								$imgsource 	= "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
								if (@getimagesize($imgsource)) {
									$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
								}else{
									$imagesource = "../../motormate_hrms/dist/img/temp.png";
								}

							}
						}else{
							$employeeName 	= "Error";
							$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
						}

						// $q_rcount = "SELECT COUNT(*) FROM cashinbank_transaction WHERE cibt_id='$cibt_id'"; 
						// $r_rcount = mysqli_query($confinance,$q_rcount) or die(mysql_error());
						// $d_rcount = mysqli_fetch_row($r_rcount);

			            if($cibt_mpbtID == 2){
			            	$bgcolor 	= "danger";
			            	$totalwithdrawal = $totalwithdrawal + $cibt_amount;
			            }else if($cibt_mpbtID == 1){
			            	$bgcolor 	= "success";
			            	$totaldeposited = $totaldeposited + $cibt_amount;
			            }

						echo '
						
							<li class="list-group-item list-group-item-'.$bgcolor.'">
		                        <div class="d-flex align-items-center">
		                            <div class="chat-user-img flex-shrink-0 me-2">
		                                <div class="avatar-xs">
								            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
								                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
								            </div>
		                                </div>
		                            </div>
		                            <div class="flex-grow-1 overflow-hidden">
		                                <a href="#'.$cibt_id.'" class="p-0">
		                                	<p class="fw-medium text-truncate mb-0">'.$mpbt_particular.': '.$mpbsc_particular.', '.strtoupper($cibt_periodDate).'</p>
		                                </a>';

		                            if($cibt_particular === ""){
		                            	echo '
		                            		<div class="text-secondary fs-xs text-truncate"><i class="ri-bank-line align-bottom text-'.$bgcolor.'"></i> '.$mpb_number.', '.$mpb_particular.', '.$cibt_createdAt.'
		                            		</div>
		                            	';
		                            }else{
		                            	echo '
		                            		<div class="text-secondary fs-xs text-truncate"><i class="ri-bank-line align-bottom text-'.$bgcolor.'"></i> '.$mpb_number.', '.$mpb_particular.', Particular : '.$cibt_particular.', '.$cibt_createdAt.'
		                            		</div>
		                            	';
		                            }
		                            echo '</div>';

		                            echo '

		                            	<div data-bs-toggle="tooltip" data-bs-placement="top" title="'.$mpbt_particular.' AMOUNT">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="amount*+*+*'.
					                            $cibt_id.'*+*+*'.
					                            $cibt_particular.'*+*+*'.
					                            $mpbt_particular.'*+*+*'.
					                            $mpbsc_particular.'*+*+*'.
					                            $numparticular.'*+*+*'.
					                            $mpbc_particular.'*+*+*'.
					                            $cibt_periodDate.'*+*+*'.
					                            $cibt_amount.'">
					                            '.number_format($cibt_amount,2).'
				                            </a>
				                        </div>
		                            ';

		                            if($configCategory === "superadministrator"){

			                        	echo '

			                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="edit*+*+*'.
						                            $cibt_id.'*+*+*'.
						                            $cibt_particular.'*+*+*'.
						                            $mpbt_particular.'*+*+*'.
						                            $mpbsc_particular.'*+*+*'.
						                            $numparticular.'*+*+*'.
						                            $mpbc_particular.'*+*+*'.
						                            $cibt_periodDate.'*+*+*'.
						                            $cibt_amount.'">
					                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
					                            </a>
					                        </div>
					                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
					                            <a href="#" class="d-block text-body p-1 px-2" 
						                            id="remove*+*+*'.
						                            $cibt_id.'*+*+*'.
						                            $cibt_particular.'*+*+*'.
						                            $mpbt_particular.'*+*+*'.
						                            $mpbsc_particular.'*+*+*'.
						                            $numparticular.'*+*+*'.
						                            $mpbc_particular.'*+*+*'.
						                            $cibt_periodDate.'*+*+*'.
						                            $cibt_amount.'">
					                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
					                            </a>
					                        </div>

			                        	';

			                        }else{

			                        	if($configCategory != "auditor"){

			                        		echo '

					                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
						                            <a href="#" class="d-block text-body p-1 px-2" 
							                            id="edit*+*+*'.
							                            $cibt_id.'*+*+*'.
							                            $cibt_particular.'*+*+*'.
							                            $mpbt_particular.'*+*+*'.
							                            $mpbsc_particular.'*+*+*'.
							                            $numparticular.'*+*+*'.
							                            $mpbc_particular.'*+*+*'.
							                            $cibt_periodDate.'*+*+*'.
							                            $cibt_amount.'">
						                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
						                            </a>
						                        </div>

					                    	';

			                        	}

			                        }

		                        echo'
		                        </div>
		                    </li>

						';
						
					}

				}

				$overalltotalamount = $totaldeposited - $totalwithdrawal;

			}

		echo '
        		</ul>
        	</div>
        ';

        echo '#*#*#'.number_format($overalltotalamount,2);

	}

	if($master_key === 'idmasterfilepassbookModalConfirmationEvent'){

		$cibt_id 			= $_POST["cibt_id"];
		$cibt_mpbtID 		= $_POST["cibt_mpbtID"];
		$cibt_mpbcID 		= $_POST["cibt_mpbcID"];
		$cibt_mpbscID 		= $_POST["cibt_mpbscID"];
		$cibt_mpbID 		= $_POST["cibt_mpbID"];
		$cibt_periodDate 	= date('Y-m-d', strtotime($_POST["cibt_periodDate"]));
		$cibt_amount 		= strtoupper($_POST["cibt_amount"]);
		$cibt_particular 	= trim(htmlspecialchars($_POST["cibt_particular"], ENT_QUOTES));
		$cibt_serial 		= 'cibt'.substr(uniqid(), 5, 8);
		
		if($cibt_id == 0){

			$q_cibtransactioncnt 	= "SELECT COUNT(*) FROM cashinbank_transaction WHERE Ucase(cibt_particular)='$cibt_particular' and 
									cibt_amount='$cibt_amount' and cibt_mpbtID='$cibt_mpbtID' and cibt_mpbcID='$cibt_mpbcID' and 
									cibt_mpbscID='$cibt_mpbscID' and cibt_periodDate='$cibt_periodDate' and cibt_mpbID='$cibt_mpbID'"; 
			$r_cibtransactioncnt 	= mysqli_query($confinance,$q_cibtransactioncnt) or die(mysql_error());
			$d_cibtransactioncnt 	= mysqli_fetch_row($r_cibtransactioncnt);

			if($d_cibtransactioncnt[0] == 0){

				$q_incibtransaction = "INSERT INTO cashinbank_transaction VALUES(null,'$cibt_serial','$cibt_periodDate','$cibt_mpbID',
									'$cibt_mpbtID','$cibt_mpbcID','$cibt_mpbscID','$cibt_particular','$cibt_amount','active','$cibt_createdBy',
									'$cibt_createdAt','$cibt_modifiedBy','$cibt_modifiedAt')";
				$r_incibtransaction = mysqli_query($confinance,$q_incibtransaction) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upcibtransaction = "UPDATE cashinbank_transaction SET cibt_mpbscID='$cibt_mpbscID', cibt_mpbcID='$cibt_mpbcID',  
								cibt_mpbtID='$cibt_mpbtID', cibt_mpbscID='$cibt_mpbscID', cibt_particular='$cibt_particular', 
								cibt_periodDate='$cibt_periodDate', cibt_amount='$cibt_amount', cibt_modifiedBy='$cibt_modifiedBy', 
								cibt_modifiedAt='$cibt_modifiedAt', cibt_mpbID='$cibt_mpbID' WHERE cibt_id='$cibt_id'";
			$r_upcibtransaction = mysqli_query($confinance,$q_upcibtransaction) or die(mysql_error());
			echo "altered";

		}
	}


	if($master_key === 'idmasterfilepassbookModalConfirmationRemoveEvent'){

		$cibt_id 			= $_POST["cibt_id"];
		$q_delcibtransaction = "DELETE FROM cashinbank_transaction WHERE cibt_id='$cibt_id'";
		$r_delcibtransaction = mysqli_query($confinance,$q_delcibtransaction) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>