<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 			= date('Y/m/d H:i:s');
	$master_key 		= $_POST["master_key"];
	$applicant_id 		= $_SESSION['applicant_id'];
	$config_area 		= $_SESSION['config_area'];
	$hris_EmpID 		= $_SESSION['hris_EmpID'];
	$configCategory 	= $_SESSION['config_category'];
	$dbm_createdBy 	= $_SESSION['hris_EmpID'];
	$dbm_createdAt 	= date('Y/m/d H:i:s');
	$dbm_modifiedBy 	= $_SESSION['hris_EmpID'];
	$dbm_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'showlistofmasterfiledebitmemo'){

		$searchdmnumber = htmlspecialchars($_POST["searchdmnumber"], ENT_QUOTES);

		$q_dbitmemocnt 	= "SELECT COUNT(*) FROM deduction_debitmemo WHERE (dbm_memoNumber LIKE '%".$searchdmnumber."%' || 
						dbm_particular LIKE '%".$searchdmnumber."%') and dbm_status='pending' order by dbm_id desc limit 0,30";
		$r_dbitmemocnt 	= mysqli_query($conhris,$q_dbitmemocnt) or die(mysql_error());
		$d_dbitmemocnt 	= mysqli_fetch_row($r_dbitmemocnt);
		$dbitmemocount 	= $d_dbitmemocnt[0];

		if($dbitmemocount == 0){
			$height = "262";
		}else if($dbitmemocount <= 10){
			$height = $dbitmemocount * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_dbitmemo = "SELECT * FROM deduction_debitmemo WHERE (dbm_memoNumber LIKE '%".$searchdmnumber."%' || 
						dbm_particular LIKE '%".$searchdmnumber."%') and dbm_status='pending' order by dbm_id desc limit 0,30";
			$r_dbitmemo = mysqli_query($conhris,$q_dbitmemo) or die(mysql_error());
			$d_dbitmemo	= mysqli_num_rows($r_dbitmemo);
			if($d_dbitmemo > 0 ){
				while($d_dbitmemo = mysqli_fetch_assoc($r_dbitmemo)) {

					$dbm_id 		= $d_dbitmemo['dbm_id'];
					$dbm_serial 	= $d_dbitmemo['dbm_serial'];
					$dbm_EmpID 		= $d_dbitmemo['dbm_EmpID'];
					$dbm_branchID 	= $d_dbitmemo['dbm_branchID'];
					$dbm_periodDate = strtoupper(date('M d, Y', strtotime($d_dbitmemo['dbm_periodDate'])));
					$dbm_memoNumber = $d_dbitmemo['dbm_memoNumber'];
					$dbm_particular = htmlspecialchars_decode($d_dbitmemo['dbm_particular'], ENT_QUOTES);
					$dbm_amount 	= $d_dbitmemo['dbm_amount'];
					$dbm_status 	= $d_dbitmemo['dbm_status'];
					$employeeName 	= "Admin";
					$imagesource 	= "../../motormate_hrms/dist/img/temp.png";

					$q_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$dbm_EmpID'";
					$r_employee = mysqli_query($conhris,$q_employee) or die(mysql_error());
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

							if($d_employee['CallSign'] === '*'){
								$CallSign 	= '';
							}else{
								$CallSign 	= ' ('.strtoupper($d_employee['CallSign']).')';
							}

							$src = "http://127.0.0.1/motormate_hrms/".$d_employee['me_imageLink'];
							if (@getimagesize($src)) {
								$imagesource = "../../motormate_hrms/".$d_employee['me_imageLink'];
							}else{
								$imagesource = "../../motormate_hrms/dist/img/temp.png";
							}

						}
					}

					$q_ddforinout = "SELECT * FROM deduction_forinout WHERE dfo_linkID='$dbm_id' and dfo_mdfoID='13'";
					$r_ddforinout = mysqli_query($conhris,$q_ddforinout) or die(mysql_error());
					$d_ddforinout = mysqli_num_rows($r_ddforinout);
					if($d_ddforinout > 0 ){
						while($d_ddforinout = mysqli_fetch_assoc($r_ddforinout)) {
							$dfo_id = $d_ddforinout['dfo_id'];
						}
					}else{
						$dfo_id = 0;
					}


					echo '

						<li class="list-group-item list-group-item-success">
	                        <div class="d-flex align-items-center">
	                        	<div class="chat-user-img flex-shrink-0 me-2">
	                                <div class="avatar-xs">
							            <div class="avatar-xs" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$employeeName.'">
							                <img src="'.$imagesource.'" alt="" class="rounded-circle header-profile-user">
							            </div>
	                                </div>
	                            </div>
	                            <div class="flex-grow-1 overflow-hidden">
	                                <a href="#'.$dbm_memoNumber.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($employeeName).', DBM#'.$dbm_memoNumber.'</p>
	                                </a>
	                                <div class="text-dark fs-xs text-truncate">'.$dbm_periodDate.' • '.$dbm_particular.'</div>
	                            </div>
	                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="Amount">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="amount*+*+*">
		                            	'.number_format($dbm_amount,2).'
		                            </a>
		                        </div>
	                            <div data-bs-toggle="tooltip" data-bs-placement="top" title="Transmit to Deduction">
		                            <a href="#" class="d-block text-body p-1 px-2" 
			                            id="transfer*+*+*'.
			                            $dbm_id.'*+*+*'.
			                            $dbm_memoNumber.'*+*+*'.
			                            $dbm_particular.'*+*+*'.
			                            round($dbm_amount,2).'*+*+*'.
			                            $dbm_periodDate.'*+*+*'.
			                            $dbm_EmpID.'*+*+*'.
			                            $employeeName.'*+*+*'.
			                            $dfo_id.'">
		                            	<i class="ri-share-forward-line text-danger align-bottom me-1"></i>
		                            </a>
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
				                                <h5 class="mt-2" id="searchresultName">" Hooray ! "</h5>
	                                        	<p class="text-muted mb-0">we did not find any <b class="text-dark">_'.$searchdmnumber.'</b> in the List.</p>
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

	if($master_key === 'modaldebitmemoconfirmationEvent'){
		
		$dfo_id 			= $_POST["dfo_id"];
		$dfo_EmpID 			= $_POST["dfo_EmpID"];
		$dfo_linkID 		= $_POST["dfo_linkID"];
		$dfo_mdfoID 		= $_POST["dfo_mdfoID"];
		$dfo_periodDate 	= date("Y-m-d", strtotime($_POST["dfo_periodDate"]));
		$dfo_startedDate 	= date("Y-m-d", strtotime($_POST["dfo_startedDate"]));
		$dfo_endedDate 		= date("Y-m-d", strtotime($_POST["dfo_endedDate"]));
		$dfo_particular 	= htmlspecialchars($_POST["dfo_particular"], ENT_QUOTES);
		$dfo_totalTerm 		= $_POST["dfo_totalTerm"];
		$dfo_totalAmount 	= $_POST["dfo_totalAmount"];
		$dfo_totalDeduct 	= $_POST["dfo_totalDeduct"];
		$dfo_serial 		= 'dbm'.substr(uniqid(), 5, 8);
		
		if($dfo_id == 0){

			$q_ddforout = "SELECT COUNT(*) FROM deduction_forinout WHERE dfo_mdfoID='$dfo_mdfoID' and dfo_totalAmount='$dfo_totalAmount' 
						and dfo_totalDeduct='$dfo_totalDeduct' and dfo_totalTerm='$dfo_totalTerm' and dfo_linkID='$dfo_linkID'"; 
			$r_ddforout = mysqli_query($conhris,$q_ddforout) or die(mysql_error());
			$d_ddforout = mysqli_fetch_row($r_ddforout);

			if($d_ddforout[0] == 0){
				$q_imddforout 	= "INSERT INTO deduction_forinout VALUES(null,'$dfo_serial','$dfo_EmpID','$dfo_mdfoID','$dfo_linkID','$dfo_periodDate',
								'$dfo_startedDate','$dfo_endedDate','$dfo_particular','$dfo_totalTerm','$dfo_totalAmount','$dfo_totalDeduct',
								'$dfo_totalAmount','ongoing','$dbm_createdBy','$dbm_createdAt','$dbm_modifiedBy','$dbm_modifiedAt')";
				$r_imddforout 	= mysqli_query($conhris,$q_imddforout) or die(mysql_error());
				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upddforout 	= "UPDATE deduction_forinout SET dfo_mdfoID='$dfo_mdfoID', dfo_linkID='$dfo_linkID', dfo_periodDate='$dfo_periodDate', 
							dfo_startedDate='$dfo_startedDate', dfo_endedDate='$dfo_endedDate', dfo_particular='$dfo_particular', 
							dfo_totalTerm='$dfo_totalTerm', dfo_totalAmount='$dfo_totalAmount', dfo_totalDeduct='$dfo_totalDeduct', 
							dfo_modifiedBy='$dbm_modifiedBy', dfo_modifiedAt='$dbm_modifiedAt' WHERE dfo_id ='$dfo_id'";
			$r_upddforout 	= mysqli_query($conhris,$q_upddforout) or die(mysql_error());
			echo "altered";

		}

		$q_updebitmemo 	= "UPDATE deduction_debitmemo SET dbm_status='ongoing', dbm_modifiedBy='$dbm_modifiedBy', dbm_modifiedAt='$dbm_modifiedAt' 
						WHERE dbm_id='$dfo_linkID'";
		$r_updebitmemo 	= mysqli_query($conhris,$q_updebitmemo) or die(mysql_error());
	}

	include("conn_close.php");
	
 ?>