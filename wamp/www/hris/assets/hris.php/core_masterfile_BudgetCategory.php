<?php 
	
	session_start();
	include("conn_master.php");
	date_default_timezone_set("Asia/Manila");
	$createdAt 		= date('Y/m/d H:i:s');
	$master_key 	= $_POST["master_key"];
	$applicant_id 	= $_SESSION['applicant_id'];
	$config_area 	= $_SESSION['config_area'];
	$hris_EmpID 	= $_SESSION['hris_EmpID'];
	$configCategory = $_SESSION['config_category'];
	$mbc_createdBy 	= $_SESSION['hris_EmpID'];
	$mbc_createdAt 	= date('Y/m/d H:i:s');
	$mbc_modifiedBy = $_SESSION['hris_EmpID'];
	$mbc_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idlistofBudgetCategory'){

		$idSearchBudgetCategory = $_POST['idSearchBudgetCategory'];

		$q_mcounter = "SELECT COUNT(*) FROM masterfile_budgetcategory WHERE (mbc_particular LIKE '%".$idSearchBudgetCategory."%') 
					order by mbc_rank desc, mbc_id asc"; 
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

			$q_assetbudget 	= "SELECT * FROM masterfile_budgetcategory WHERE (mbc_particular LIKE '%".$idSearchBudgetCategory."%') 
							order by mbc_rank asc, mbc_id asc";
			$r_assetbudget 	= mysqli_query($confinance,$q_assetbudget) or die(mysql_error());
			$d_assetbudget	= mysqli_num_rows($r_assetbudget);
			if($d_assetbudget > 0 ){
				while($d_assetbudget = mysqli_fetch_assoc($r_assetbudget)) {

					$mbc_id 			= $d_assetbudget['mbc_id'];
					$mbc_serial 		= $d_assetbudget['mbc_serial'];
					$mbc_description 	= htmlspecialchars_decode($d_assetbudget['mbc_description'], ENT_QUOTES);
					$mbc_particular 	= htmlspecialchars_decode($d_assetbudget['mbc_particular'], ENT_QUOTES);
					if($mbc_description === ""){
						$mbc_description = '';
					}else{
						$mbc_description = $mbc_description;
					}
					$mbc_status 		= $d_assetbudget['mbc_status'];
					$mbc_rank 			= $d_assetbudget['mbc_rank'];
					$mbc_createdBy 		= $d_assetbudget['mbc_createdBy'];
					$employeeName 		= "Admin";
					$imagesource 		= "../assets/images/hris.icon/hris.company.png";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$mbc_createdBy'";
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

					$q_counter = "SELECT COUNT(*) FROM budget_monthallocation WHERE bma_mbcID='$mbc_id'"; 
					$r_counter = mysqli_query($confinance,$q_counter) or die(mysql_error());
					$d_counter = mysqli_fetch_row($r_counter);


					if($mbc_status === "active"){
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
	                                <a href="#'.$mbc_id.'" 
	                                	id="idEmployee*+*+*'.
	                                	$mbc_id.'*+*+*'.
	                                	$mbc_particular.'" class="p-0">
	                                	<p class="fw-medium text-truncate mb-0">'.strtoupper($mbc_particular).'</p>
	                                </a>
	                                <div class="text-info fs-xs text-truncate">• '.strtoupper($mbc_description).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mbc_id.'*+*+*'.
					                            $mbc_particular.'*+*+*'.
					                            $d_counter[0].'*+*+*'.
					                            $mbc_status.'*+*+*'.
					                            $mbc_description.'*+*+*'.
					                            $mbc_rank.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $mbc_id.'*+*+*'.
					                            $mbc_particular.'*+*+*'.
					                            $d_counter[0].'*+*+*'.
					                            $mbc_status.'*+*+*'.
					                            $mbc_description.'*+*+*'.
					                            $mbc_rank.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $mbc_id.'*+*+*'.
					                            $mbc_particular.'*+*+*'.
					                            $d_counter[0].'*+*+*'.
					                            $mbc_status.'*+*+*'.
					                            $mbc_description.'*+*+*'.
					                            $mbc_rank.'">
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
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchBudgetCategory.' in the List.</p>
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

	if($master_key === 'idNewBudgetCategoryModalConfirmationEvent'){

		$mbc_id 			= $_POST["mbc_id"];
		$mbc_description 	= trim(htmlspecialchars($_POST["mbc_description"], ENT_QUOTES));
		$mbc_particular 	= strtoupper(trim(htmlspecialchars($_POST["mbc_particular"], ENT_QUOTES)));
		$mbc_status 		= $_POST["mbc_status"];
		$mbc_rank 			= $_POST["mbc_rank"];
		$mbc_serial 		= 'mbc'.substr(uniqid(), 5, 8);

		if($mbc_id == 0){

			$q_cntassetbudget = "SELECT COUNT(*) FROM masterfile_budgetcategory WHERE Ucase(mbc_particular)='$mbc_particular'"; 
			$r_cntassetbudget = mysqli_query($confinance,$q_cntassetbudget) or die(mysql_error());
			$d_cntassetbudget = mysqli_fetch_row($r_cntassetbudget);

			if($d_cntassetbudget[0] == 0){

				$q_inassetbudget 	= "INSERT INTO masterfile_budgetcategory VALUES(null,'$mbc_serial','$mbc_particular','$mbc_description','$mbc_rank',
									'$mbc_status','$mbc_createdBy','$mbc_createdAt','$mbc_modifiedBy','$mbc_modifiedAt')";
				$r_inassetbudget 	= mysqli_query($confinance,$q_inassetbudget) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upassetbudget  	= "UPDATE masterfile_budgetcategory SET mbc_particular='$mbc_particular', mbc_description='$mbc_description', 
								mbc_rank='$mbc_rank', mbc_status='$mbc_status', mbc_modifiedBy='$mbc_modifiedBy', mbc_modifiedAt='$mbc_modifiedAt' 
								WHERE mbc_id='$mbc_id'";
			$r_upassetbudget 	= mysqli_query($confinance,$q_upassetbudget) or die(mysql_error());
			echo "altered";

		}
	}


	if($master_key === 'idNewBudgetCategoryModalConfirmationRemoveEvent'){

		$mbc_id 			= $_POST["mbc_id"];
		$q_rmassetbudget 	= "DELETE FROM masterfile_budgetcategory WHERE mbc_id='$mbc_id'";
		$r_rmassetbudget 	= mysqli_query($confinance,$q_rmassetbudget) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	include("conn_close.php");
	
 ?>