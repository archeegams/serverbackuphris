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
	$mcfh_createdBy 	= $_SESSION['hris_EmpID'];
	$mcfh_createdAt 	= date('Y/m/d H:i:s');
	$mcfh_modifiedBy = $_SESSION['hris_EmpID'];
	$mcfh_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idcashFlowlist'){

		$idSearchcashFlow 	= $_POST['idSearchcashFlow'];

		$q_count 	= "SELECT COUNT(*) FROM masterfile_cashflowheader WHERE (mcfh_particular LIKE '%".$idSearchcashFlow."%') 
					order by mcfh_status asc, mcfh_particular asc"; 
		$r_count 	= mysqli_query($confinance,$q_count) or die(mysql_error());
		$d_count 	= mysqli_fetch_row($r_count);
		$counter 	= $d_count[0];

		if($counter == 0){
			$height = "230";
		}else if($counter <= 8){
			$height = $counter * 58;
		}else{
			$height = "464";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			$q_cashFlow = "SELECT * FROM masterfile_cashflowheader WHERE (mcfh_particular LIKE '%".$idSearchcashFlow."%') 
						order by mcfh_status asc, mcfh_groupby asc";
			$r_cashFlow = mysqli_query($confinance,$q_cashFlow) or die(mysql_error());
			$d_cashFlow	= mysqli_num_rows($r_cashFlow);
			if($d_cashFlow > 0 ){
				while($d_cashFlow = mysqli_fetch_assoc($r_cashFlow)) {

					$mcfh_id 			= $d_cashFlow['mcfh_id'];
					$mcfh_serial 		= $d_cashFlow['mcfh_serial'];
					$mcfh_particular 	= $d_cashFlow['mcfh_particular'];
					$mcfh_status 		= $d_cashFlow['mcfh_status'];
					$mcfh_modifiedBy 	= $d_cashFlow['mcfh_modifiedBy'];
					$mcfh_groupby 		= $d_cashFlow['mcfh_groupby'];
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$d_employee = "SELECT * FROM masterfile_employee WHERE EmpID='$mcfh_modifiedBy'";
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
						$EmpName 		= "Error";
						$imagesource 	= "../../motormate_hrms/dist/img/temp.png";
					}

					$q_rcount = "SELECT COUNT(*) FROM masterfile_cashflowheader WHERE mcfh_id='$mcfh_id'"; 
					$r_rcount = mysqli_query($confinance,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($mcfh_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($mcfh_status === "active"){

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
	                                <a href="#'.$mcfh_id.'" 
	                                	id="idEmployee*+*+*'.$mcfh_id.'*+*+*'.$mcfh_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">
	                                	'.$mcfh_particular.'</p>
	                                </a><div class="text-info fs-xs text-truncate"><i class="ri-qr-scan-2-line align-bottom text-info"></i> '.strtoupper($mcfh_serial).', '.strtoupper($mcfh_groupby).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mcfh_id.'*+*+*'.
					                            $mcfh_particular.'*+*+*'.
					                            $mcfh_groupby.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mcfh_status.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mcfh_id.'*+*+*'.
					                            $mcfh_particular.'*+*+*'.
					                            $mcfh_groupby.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mcfh_status.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mcfh_id.'*+*+*'.
					                            $mcfh_particular.'*+*+*'.
					                            $mcfh_groupby.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $mcfh_status.'">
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
	                                        <p class="text-muted mb-0">We did not find any '.$idSearchcashFlow.' in the List.</p>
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

	if($master_key === 'idModelCashFlowHeaderConfirmationEvent'){

		$mcfh_id 			= $_POST["mcfh_id"];
		$mcfh_particular 	= $_POST["mcfh_particular"];
		$mcfh_status 		= $_POST["mcfh_status"];
		$mcfh_particularTemp = strtoupper($_POST["mcfh_particular"]);
		$mcfh_groupby 		= $_POST["mcfh_groupby"];
		$mcfh_serial 		= 'mcfh'.substr(uniqid(), 5, 8);

		if($mcfh_id == 0){

			$q_cashFlowCount = "SELECT COUNT(*) FROM masterfile_cashflowheader WHERE Ucase(mcfh_particular)='$mcfh_particularTemp'"; 
			$r_cashFlowCount = mysqli_query($confinance,$q_cashFlowCount) or die(mysql_error());
			$d_cashFlowCount = mysqli_fetch_row($r_cashFlowCount);

			if($d_cashFlowCount[0] == 0){

				$q_cashFlow 	= "INSERT INTO masterfile_cashflowheader VALUES(null,'$mcfh_serial','$mcfh_particular','$mcfh_groupby',
								'$mcfh_status','$mcfh_createdBy','$mcfh_createdAt','$mcfh_modifiedBy','$mcfh_modifiedAt')";
				$r_cashFlow 	= mysqli_query($confinance,$q_cashFlow) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_cashFlow  	= "UPDATE masterfile_cashflowheader SET mcfh_particular='$mcfh_particular', mcfh_groupby='$mcfh_groupby', 
							mcfh_status='$mcfh_status', mcfh_modifiedBy='$mcfh_modifiedBy', mcfh_modifiedAt='$mcfh_modifiedAt' 
							WHERE mcfh_id='$mcfh_id'";
			$r_cashFlow 	= mysqli_query($confinance,$q_cashFlow) or die(mysql_error());

			echo "altered";

		}
	}


	if($master_key === 'idModelCashFlowHeaderConfirmationRemoveEvent'){

		$mcfh_id 	= $_POST["mcfh_id"];
		$q_remove 	= "DELETE FROM masterfile_cashflowheader WHERE mcfh_id='$mcfh_id'";
		$r_remove 	= mysqli_query($confinance,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>