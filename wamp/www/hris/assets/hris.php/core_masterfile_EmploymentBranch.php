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
	$branch_createdBy 	= $_SESSION['hris_EmpID'];
	$branch_createdAt 	= date('Y/m/d H:i:s');
	$branch_modifiedBy 	= $_SESSION['hris_EmpID'];
	$branch_modifiedAt	= date('Y/m/d H:i:s');

	if($master_key === 'idCompanyBranchList'){

		$idSearchCompanyBranch 	= $_POST['idSearchCompanyBranch'];

		if($config_area === "mgc"){

			$q_counter 	= "SELECT COUNT(*) FROM company as com, branch as bra, brancharea as ba WHERE bra.comp_id=com.comp_id and 
						bra.branch_baID=ba.ba_id and (com.comp_name LIKE '%".$idSearchCompanyBranch."%' or 
						bra.branch_name LIKE '%".$idSearchCompanyBranch."%') order by bra.branch_id asc limit 0,50";

		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_counter 	= "SELECT COUNT(*) FROM company as com, branch as bra, brancharea as ba WHERE bra.comp_id=com.comp_id and 
						bra.branch_baID=ba.ba_id and com.comp_id in ('$selected_id') and (com.comp_name LIKE '%".$idSearchCompanyBranch."%' or 
						bra.branch_name LIKE '%".$idSearchCompanyBranch."%') order by bra.branch_id asc limit 0,50";

		}

		$r_counter 	= mysqli_query($conhris,$q_counter) or die(mysql_error());
		$d_counter 	= mysqli_fetch_row($r_counter);
		$counter 	= $d_counter[0];

		if($counter == 0){
			$height = "225";
		}else if($counter <= 10){
			$height = $counter * 59.1;
		}else{
			$height = "591";
		}

		echo '
			<div class="chat-message-list chat-call-list" data-simplebar style="max-height: '.$height.'px;">
				<ul class="list-unstyled chat-list">
		';

			if($config_area === "mgc"){

				$q_company 	= "SELECT * FROM company as com, branch as bra, brancharea as ba WHERE bra.comp_id=com.comp_id and bra.branch_baID=ba.ba_id 
							and (com.comp_name LIKE '%".$idSearchCompanyBranch."%' or bra.branch_name LIKE '%".$idSearchCompanyBranch."%') 
							order by bra.branch_id asc limit 0,50";
					
			}else if($config_area === "affiliates"){

				$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
				$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
				$d_rcount = mysqli_fetch_row($r_rcount);

				if($d_rcount[0] == 1){

					$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
					$d_sbranch = mysqli_num_rows($r_sbranch);
					if($d_sbranch > 0 ){
						while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
							$get_branchid = $d_sbranch['conreq_compID'];
						}
					}
					$selected_id = $get_branchid;

				}else{

					$get_branchid = '';
					$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
					$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
					$d_sbranch = mysqli_num_rows($r_sbranch);
					if($d_sbranch > 0 ){
						while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
							$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
						}
					}
					$get_branch 	= substr($get_branchid, 1);
					$branchid_array = array_map('intval', explode(',', $get_branch));
					$selected_id 	= implode("','", $branchid_array);

				}

				$q_company 	= "SELECT * FROM company as com, branch as bra, brancharea as ba WHERE bra.comp_id=com.comp_id and bra.branch_baID=ba.ba_id 
							and com.comp_id in ('$selected_id') and (com.comp_name LIKE '%".$idSearchCompanyBranch."%' or 
							bra.branch_name LIKE '%".$idSearchCompanyBranch."%') order by bra.branch_id asc limit 0,50";

			}

			$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
			$d_company	= mysqli_num_rows($r_company);
			if($d_company > 0 ){
				while($d_company = mysqli_fetch_assoc($r_company)) {

					$comp_id 			= $d_company['comp_id'];
					$comp_serial 		= $d_company['comp_serial'];
					$comp_name 			= $d_company['comp_name'];
					$comp_status 		= $d_company['comp_status'];
					$branch_status 		= $d_company['branch_status'];
					$branch_id 			= $d_company['branch_id'];
					$branch_name 		= $d_company['branch_name'];
					$ba_area 			= $d_company['ba_area'];
					$branch_address 	= htmlspecialchars_decode($d_company['branch_address'], ENT_QUOTES);
					$branch_category 	= $d_company['branch_category'];
					$branch_createdBy 	= $d_company['branch_createdBy'];
					$imagesource 		= "../../motormate_hrms/dist/img/temp.png";
					$employeeName 		= "Admin";

					$q_employee = "SELECT * FROM masterfile_employee as me, employmentdesignation as empd, masterfile_position as mpos, 
	                			employmentstatus as emps, branch as br, company as com WHERE me.me_empsID=emps.emps_id and me.me_empwsID<>'0' and 
	                			me.me_empdID<>'0' and me.me_empdID=empd.empd_id and empd.empd_mposID=mpos.mpos_id and empd.empd_branchID=br.branch_id 
	                			and br.comp_id=com.comp_id and EmpID='$branch_createdBy'";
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

					$q_rcount = "SELECT COUNT(*) FROM employmentdesignation WHERE empd_branchID='$branch_id'"; 
					$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
					$d_rcount = mysqli_fetch_row($r_rcount);

		            if($branch_status === "inactive" || $comp_status === "inactive"){

		            	$bgcolor 	= "danger";

		            }else if($branch_status === "active"){

		            	$bgcolor 	= "success";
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
	                                <a href="#'.$branch_id.'" class="p-0"
	                                	id="idEmployee*+*+*'.
	                                	$branch_id.'*+*+*'.
	                                	$comp_name.'*+*+*'.
	                                	$branch_id.'*+*+*'.
	                                	$branch_name.'*+*+*'.
			                            $ba_area.'*+*+*'.
			                            $branch_address.'*+*+*'.
			                            $branch_category.'">
	                                	<p class="fw-medium text-truncate mb-0">'.$branch_name.', '.$ba_area.'</p>
	                                </a>
	                                <div class="text-muted fs-xs text-truncate">'.strtoupper($comp_name).', '.strtoupper($branch_category).'</div>
	                            </div>';

	                            if($configCategory === "superadministrator"){

		                        	echo '

		                        		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $branch_id.'*+*+*'.
					                            strtoupper($comp_name).'*+*+*'.
					                            $branch_status.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $branch_name.'*+*+*'.
					                            $ba_area.'*+*+*'.
					                            $branch_address.'*+*+*'.
					                            $branch_category.'">
				                            	<i class="ri-pencil-line text-info align-bottom me-1"></i>
				                            </a>
				                        </div>
				                        <div data-bs-toggle="tooltip" data-bs-placement="top" title="Remove">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="remove*+*+*'.
					                            $branch_id.'*+*+*'.
					                            strtoupper($comp_name).'*+*+*'.
					                            $branch_status.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $branch_name.'*+*+*'.
					                            $ba_area.'*+*+*'.
					                            $branch_address.'*+*+*'.
					                            $branch_category.'">
				                            	<i class="ri-delete-bin-line text-danger align-bottom me-1"></i>
				                            </a>
				                        </div>

		                        	';

		                        }else{

		                        	echo '

			                    		<div data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
				                            <a href="#" class="d-block text-body p-1 px-2" 
					                            id="edit*+*+*'.
					                            $branch_id.'*+*+*'.
					                            strtoupper($comp_name).'*+*+*'.
					                            $branch_status.'*+*+*'.
					                            $d_rcount[0].'*+*+*'.
					                            $branch_name.'*+*+*'.
					                            $ba_area.'*+*+*'.
					                            $branch_address.'*+*+*'.
					                            $branch_category.'">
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
					<li class="list-group-item border-top border-dashed">
	                    <div>
							<div class="card rounded-0 border-0 shadow-none mb-0">
			                    <div class="card-body text-center p-5">
	                                <div class="spinner-border text-success" role="status">
	                                    <span class="visually-hidden">Loading...</span>
	                                </div>
	                                <div class="mt-4">
	                                    <h5 class="mt-2">" Uh oh, No Search Found "</h5>
	                                    <p class="text-muted mb-0">We did not find any '.$idSearchCompanyBranch.' in the List.</p>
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

	if($master_key === 'idCompany'){

		if($config_area === "mgc"){

			$q_company = "SELECT * FROM company WHERE comp_status='active'";
			
		}else if($config_area === "affiliates"){

			$q_rcount = "SELECT COUNT(*) FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'"; 
			$r_rcount = mysqli_query($conhris,$q_rcount) or die(mysql_error());
			$d_rcount = mysqli_fetch_row($r_rcount);

			if($d_rcount[0] == 1){

				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $d_sbranch['conreq_compID'];
					}
				}
				$selected_id = $get_branchid;

			}else{

				$get_branchid = '';
				$q_sbranch = "SELECT * FROM configuration_request WHERE conreq_EmpID='$hris_EmpID'";
				$r_sbranch = mysqli_query($conhris,$q_sbranch) or die(mysql_error());
				$d_sbranch = mysqli_num_rows($r_sbranch);
				if($d_sbranch > 0 ){
					while($d_sbranch = mysqli_fetch_assoc($r_sbranch)) {
						$get_branchid = $get_branchid.', '.$d_sbranch['conreq_compID'];
					}
				}
				$get_branch 	= substr($get_branchid, 1);
				$branchid_array = array_map('intval', explode(',', $get_branch));
				$selected_id 	= implode("','", $branchid_array);

			}

			$q_company 	= "SELECT * FROM company WHERE comp_id in ('$selected_id') and 
						comp_status='active'";

		}

		$r_company = mysqli_query($conhris,$q_company) or die(mysql_error());
		$d_company = mysqli_num_rows($r_company);
		if($d_company > 0 ){
			while($d_company = mysqli_fetch_assoc($r_company)) {
				echo '<option id="'.$d_company['comp_id'].'">'.strtoupper($d_company['comp_name']).'</option>';
			}
		}else{
			echo '<option id="0">No Available Company</option>';
		}

	}

	if($master_key === 'branch_baID'){

		$q_brancharea 	= "SELECT * FROM brancharea order by ba_id asc";
		$r_brancharea 	= mysqli_query($conhris,$q_brancharea) or die(mysql_error());
		$d_brancharea 	= mysqli_num_rows($r_brancharea);
		if($d_brancharea > 0 ){
			while($d_brancharea = mysqli_fetch_assoc($r_brancharea)) {
				
				$ba_id 		= $d_brancharea['ba_id'];
				$ba_area 	= $d_brancharea['ba_area'];

				echo '<option id="'.$ba_id.'">'.$ba_area.'</option>';

	    	}
		}else{
			echo '<option selected id="0">No Available</option>';
		}

	}

	if($master_key === 'idNewCompanyBranchModalConfirmationEvent'){

		$branch_id 			= $_POST["branch_id"];
		$idCompany 			= $_POST["idCompany"];
		$branch_name 		= $_POST["branch_name"];
		$branch_baID 		= $_POST["branch_baID"];
		$branch_status 		= $_POST["branch_status"];
		$branch_category 	= $_POST["branch_category"];
		$branch_address 	= htmlspecialchars($_POST["branch_address"], ENT_QUOTES);
		$branch_nameTemp 	= strtoupper($_POST["branch_name"]);
		$branch_serial 		= 'bs'.substr(uniqid(), 5, 8);

		if($branch_id == 0){

			$q_branchCount 	= "SELECT COUNT(*) FROM branch WHERE Ucase(branch_name)='$branch_nameTemp' and comp_id='$idCompany'"; 
			$r_branchCount 	= mysqli_query($conhris,$q_branchCount) or die(mysql_error());
			$d_branchCount 	= mysqli_fetch_row($r_branchCount);

			if($d_branchCount[0] == 0){

				$q_inbranch = "INSERT INTO branch VALUES(null,'$branch_serial','$idCompany','$branch_name','$branch_address',
							'$branch_category','$branch_status','$branch_baID','$branch_createdBy','$branch_createdAt',
							'$branch_modifiedBy','$branch_modifiedAt')";
				$r_inbranch = mysqli_query($conhris,$q_inbranch) or die(mysql_error());

				echo "success";

			}else{

				echo "duplicate";

			}

		}else{

			$q_upbranch = "UPDATE branch SET comp_id='$idCompany', branch_name='$branch_name', branch_status='$branch_status', 
						branch_address='$branch_address', branch_category='$branch_category', branch_baID='$branch_baID', 
						branch_modifiedBy='$branch_modifiedBy', branch_modifiedAt='$branch_modifiedAt' WHERE branch_id='$branch_id'";
			$r_upbranch = mysqli_query($conhris,$q_upbranch) or die(mysql_error());

			echo "altered";

		}
	}

	if($master_key === 'idNewCompanyBranchModalConfirmationRemoveEvent'){

		$branch_id 	= $_POST["branch_id"];
		$q_remove 	= "DELETE FROM branch WHERE branch_id='$branch_id'";
		$r_remove 	= mysqli_query($conhris,$q_remove) or die(mysql_error());
		echo "Successfully Deleted!";

	}


	

	include("conn_close.php");
	
 ?>