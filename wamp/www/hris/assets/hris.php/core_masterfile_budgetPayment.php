<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configcategory = $_SESSION['config_category'];
	$mby_createdBy 	= $_SESSION['hris_EmpID'];
	$mby_createdAt 	= date('Y/m/d H:i:s');
	$mby_modifiedBy = $_SESSION['hris_EmpID'];
	$mby_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idlistofBudgetPayment'){

		$idSearchBudgetPayment = $_POST['idSearchBudgetPayment'];

		$q_mcounter = "SELECT COUNT(*) FROM masterfile_budgetpayment WHERE (mby_particular LIKE '%".$idSearchBudgetPayment."%') order by mby_id asc"; 
		$r_mcounter = mysqli_query($confinance,$q_mcounter) or die(mysql_error());
		$d_mcounter = mysqli_fetch_row($r_mcounter);
		$mncounter 	= $d_mcounter[0];

		if($mncounter == 0){
			$height = "225";
		}else if($mncounter <= 10){
			$height = $mncounter * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_budgetpayment 	= "SELECT * FROM masterfile_budgetpayment WHERE (mby_particular LIKE '%".$idSearchBudgetPayment."%') order by mby_id asc";
			$r_budgetpayment 	= mysqli_query($confinance,$q_budgetpayment) or die(mysql_error());
			$d_budgetpayment	= mysqli_num_rows($r_budgetpayment);
			if($d_budgetpayment > 0 ){
				while($d_budgetpayment = mysqli_fetch_assoc($r_budgetpayment)) {

					$mby_id 			= $d_budgetpayment['mby_id'];
					$mby_serial 		= strtoupper($d_budgetpayment['mby_serial']);
					$mby_particular 	= htmlspecialchars_decode($d_budgetpayment['mby_particular'], ENT_QUOTES);
					$mby_status 		= $d_budgetpayment['mby_status'];
					$mby_createdBy 		= $d_budgetpayment['mby_createdBy'];
					$employeeName 		= "Admin";
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mby_createdBy'";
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

					$q_counter = "SELECT COUNT(*) FROM budget_monthallocation WHERE bma_mbyID='$mby_id'"; 
					$r_counter = mysqli_query($confinance,$q_counter) or die(mysql_error());
					$d_counter = mysqli_fetch_row($r_counter);


					if($mby_status === "active"){
						$textcolor = "success";
					}else{
						$textcolor = "danger";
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
	                                <a href="#'.$mby_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mby_id.'*+*+*'.
	                                	$mby_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($mby_particular).'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">'.strtoupper($mby_serial).'</div>
	                            </div>';

	                            if($configcategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mby_id.'*+*+*'.
					                            $mby_particular.'*+*+*'.
					                            $d_counter[0].'*+*+*'.
					                            $mby_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mby_id.'*+*+*'.
					                            $mby_particular.'*+*+*'.
					                            $d_counter[0].'*+*+*'.
					                            $mby_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mby_id.'*+*+*'.
					                            $mby_particular.'*+*+*'.
					                            $d_counter[0].'*+*+*'.
					                            $mby_status.'">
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
					<li class="list-group-item border-bottom border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchBudgetPayment.' in the List.</p>
	                                </div>
	                            </div>
					        </div>
					    </div>
	                </li>

				';

			}

		echo '
        		</ul>
        	</div>
        ';

	}

	if($master_key === 'idNewBudgetPaymentModalConfirmationEvent'){

		$mby_id 		= $_POST["mby_id"];
		$mby_particular = strtoupper(trim(htmlspecialchars($_POST["mby_particular"], ENT_QUOTES)));
		$mby_status 	= $_POST["mby_status"];
		$mby_serial 	= 'mby'.substr(uniqid(), 5, 8);

		if($mby_id == 0){

			$q_cntbudgetpayment = "SELECT COUNT(*) FROM masterfile_budgetpayment WHERE Ucase(mby_particular)='$mby_particular'"; 
			$r_cntbudgetpayment = mysqli_query($confinance,$q_cntbudgetpayment) or die(mysql_error());
			$d_cntbudgetpayment = mysqli_fetch_row($r_cntbudgetpayment);

			if($d_cntbudgetpayment[0] == 0){

				$q_inbudgetpayment 	= "INSERT INTO masterfile_budgetpayment VALUES(null,'$mby_serial','$mby_particular','$mby_status',
									'$mby_createdBy','$mby_createdAt','$mby_modifiedBy','$mby_modifiedAt')";
				$r_inbudgetpayment 	= mysqli_query($confinance,$q_inbudgetpayment) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upbudgetpayment  = "UPDATE masterfile_budgetpayment SET mby_particular='$mby_particular', mby_status='$mby_status', 
								mby_modifiedBy='$mby_modifiedBy', mby_modifiedAt='$mby_modifiedAt' WHERE mby_id='$mby_id'";
			$r_upbudgetpayment 	= mysqli_query($confinance,$q_upbudgetpayment) or die(mysql_error());
			echo "altered";

		}
	}


	if($master_key === 'idNewBudgetPaymentModalConfirmationRemoveEvent'){

		$mby_id 			= $_POST["mby_id"];
		$q_rmbudgetpayment 	= "DELETE FROM masterfile_budgetpayment WHERE mby_id='$mby_id'";
		$r_rmbudgetpayment 	= mysqli_query($confinance,$q_rmbudgetpayment) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>